<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_login_dapat_dibuka(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Masuk')
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false);
    }

    public function test_pengguna_dapat_login_dan_diarahkan_ke_dashboard(): void
    {
        $user = User::factory()->admin()->create(['password' => 'rahasia123']);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'rahasia123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_mencocokkan_email_tanpa_membedakan_kapital(): void
    {
        $user = User::factory()->admin()->create([
            'email' => 'admin@example.com',
            'password' => 'rahasia123',
        ]);

        $this->post('/login', [
            'email' => 'ADMIN@EXAMPLE.COM',
            'password' => 'rahasia123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_session_id_diperbarui_setelah_login(): void
    {
        $user = User::factory()->create(['password' => 'rahasia123']);

        $this->session([]);
        $oldSessionId = $this->app['session']->getId();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'rahasia123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->assertNotSame($oldSessionId, $this->app['session']->getId());
    }

    public function test_login_menolak_email_dan_kata_sandi_kosong_dengan_pesan_indonesia(): void
    {
        $this->from('/login')
            ->post('/login', ['email' => '', 'password' => ''])
            ->assertRedirect('/login')
            ->assertSessionHasErrors([
                'email' => 'Email wajib diisi.',
                'password' => 'Kata sandi wajib diisi.',
            ]);

        $this->assertGuest();
    }

    public function test_login_menolak_format_email_tidak_valid_dengan_pesan_indonesia(): void
    {
        $this->from('/login')
            ->post('/login', ['email' => 'bukan-email', 'password' => 'rahasia123'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors(['email' => 'Format email tidak valid.']);

        $this->assertGuest();
    }

    public function test_login_menolak_kredensial_salah_dengan_pesan_indonesia(): void
    {
        $user = User::factory()->create(['password' => 'rahasia123']);

        $this->from('/login')
            ->post('/login', [
                'email' => $user->email,
                'password' => 'salah-sekali',
            ])
            ->assertRedirect('/login')
            ->assertSessionHasErrors([
                'email' => 'Email atau kata sandi yang Anda masukkan tidak sesuai.',
            ]);

        $this->assertGuest();
    }

    public function test_login_dibatasi_lima_percobaan_per_menit(): void
    {
        $user = User::factory()->create(['password' => 'rahasia123']);

        for ($i = 0; $i < 5; $i++) {
            $this->from('/login')
                ->post('/login', [
                    'email' => $user->email,
                    'password' => 'salah-sekali',
                ])
                ->assertRedirect('/login');
        }

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'rahasia123',
        ])
            ->assertStatus(429)
            ->assertSee('Terlalu banyak percobaan masuk.')
            ->assertSee('Silakan coba lagi dalam satu menit.');

        $this->assertGuest();
    }

    public function test_pengguna_dapat_logout_dan_session_dihapus(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/logout')
            ->assertRedirect(route('login'))
            ->assertSessionHas('status', 'Anda telah keluar.');

        $this->assertGuest();
    }
}
