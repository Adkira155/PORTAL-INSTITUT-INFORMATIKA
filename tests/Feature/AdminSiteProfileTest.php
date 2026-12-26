<?php

namespace Tests\Feature;

use App\Models\SiteProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSiteProfileTest extends TestCase
{
    use RefreshDatabase;

    private function validPayload(array $overrides = []): array
    {
        return [
            'hero_title' => 'Institut Informatika Nusantara',
            'hero_tagline' => 'Mencetak talenta teknologi yang unggul dan beretika.',
            'welcome_name' => 'Dr. Sari Puspita, M.Kom.',
            'welcome_message' => 'Selamat datang di Institut Informatika Nusantara.',
            'vision' => 'Menjadi rujukan pendidikan informatika di Indonesia.',
            'mission' => "Menyelenggarakan pendidikan berbasis proyek.\nMengembangkan riset terapan.",
            ...$overrides,
        ];
    }

    public function test_tamu_diarahkan_ke_login_dari_profil_institut(): void
    {
        $this->get(route('admin.profil.edit'))->assertRedirect(route('login'));
        $this->put(route('admin.profil.update'), $this->validPayload())->assertRedirect(route('login'));
    }

    public function test_editor_mendapat_403_di_profil_institut(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->get(route('admin.profil.edit'))->assertForbidden();
        $this->actingAs($editor)
            ->put(route('admin.profil.update'), $this->validPayload())
            ->assertForbidden();

        $this->assertDatabaseCount('site_profiles', 0);
    }

    public function test_admin_dapat_mengisi_profil_saat_tabel_masih_kosong(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('admin.profil.edit'))
            ->assertOk()
            ->assertSee('Ubah Profil Institut');

        $this->actingAs($admin)
            ->put(route('admin.profil.update'), $this->validPayload())
            ->assertRedirect(route('admin.profil.edit'))
            ->assertSessionHas('status', 'Profil institut berhasil diperbarui.');

        $this->assertDatabaseCount('site_profiles', 1);
        $this->assertDatabaseHas('site_profiles', [
            'hero_title' => 'Institut Informatika Nusantara',
            'welcome_name' => 'Dr. Sari Puspita, M.Kom.',
        ]);
    }

    public function test_admin_mengubah_profil_tanpa_menambah_baris_baru(): void
    {
        $admin = User::factory()->admin()->create();
        $profile = SiteProfile::factory()->create([
            'hero_title' => 'Judul Lama',
        ]);

        $this->actingAs($admin)
            ->put(route('admin.profil.update'), $this->validPayload())
            ->assertRedirect(route('admin.profil.edit'))
            ->assertSessionHas('status', 'Profil institut berhasil diperbarui.');

        $profile->refresh();

        $this->assertDatabaseCount('site_profiles', 1);
        $this->assertSame($profile->id, SiteProfile::query()->firstOrFail()->id);
        $this->assertSame('Institut Informatika Nusantara', $profile->hero_title);
        $this->assertSame('Menjadi rujukan pendidikan informatika di Indonesia.', $profile->vision);
    }

    public function test_validasi_profil_institut_memakai_pesan_bahasa_indonesia(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from(route('admin.profil.edit'))
            ->put(route('admin.profil.update'), [
                'hero_title' => '',
                'hero_tagline' => '',
                'welcome_name' => '',
                'welcome_message' => '',
                'vision' => '',
                'mission' => '',
            ])
            ->assertRedirect(route('admin.profil.edit'))
            ->assertSessionHasErrors([
                'hero_title' => 'Judul hero wajib diisi.',
                'hero_tagline' => 'Tagline hero wajib diisi.',
                'welcome_name' => 'Nama penyambut wajib diisi.',
                'welcome_message' => 'Pesan sambutan wajib diisi.',
                'vision' => 'Visi wajib diisi.',
                'mission' => 'Misi wajib diisi.',
            ]);

        $this->actingAs($admin)
            ->from(route('admin.profil.edit'))
            ->put(route('admin.profil.update'), $this->validPayload([
                'hero_title' => str_repeat('A', 151),
                'hero_tagline' => str_repeat('B', 256),
                'welcome_name' => str_repeat('C', 151),
            ]))
            ->assertSessionHasErrors([
                'hero_title' => 'Judul hero maksimal 150 karakter.',
                'hero_tagline' => 'Tagline hero maksimal 255 karakter.',
                'welcome_name' => 'Nama penyambut maksimal 150 karakter.',
            ]);

        $this->assertDatabaseCount('site_profiles', 0);
    }

    public function test_form_menampilkan_data_profil_yang_sudah_ada(): void
    {
        $admin = User::factory()->admin()->create();
        $profile = SiteProfile::factory()->create([
            'hero_title' => 'Judul Hero Tersimpan',
            'welcome_name' => 'Nama Penyambut Tersimpan',
        ]);

        $this->actingAs($admin)->get(route('admin.profil.edit'))
            ->assertOk()
            ->assertSee('Judul Hero Tersimpan')
            ->assertSee('Nama Penyambut Tersimpan')
            ->assertSee($profile->vision);
    }
}
