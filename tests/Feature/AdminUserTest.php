<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\News;
use App\Models\StudentProject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminUserTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_diarahkan_ke_login_dari_kelola_pengguna(): void
    {
        $user = User::factory()->editor()->create();

        $this->get(route('admin.pengguna.index'))->assertRedirect(route('login'));
        $this->get(route('admin.pengguna.create'))->assertRedirect(route('login'));
        $this->post(route('admin.pengguna.store'), [])->assertRedirect(route('login'));
        $this->put(route('admin.pengguna.update', $user), [])->assertRedirect(route('login'));
        $this->delete(route('admin.pengguna.destroy', $user))->assertRedirect(route('login'));
    }

    public function test_editor_mendapat_403_di_semua_route_pengguna(): void
    {
        $editor = User::factory()->editor()->create();
        $target = User::factory()->editor()->create();

        $this->actingAs($editor)->get(route('admin.pengguna.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.pengguna.create'))->assertForbidden();
        $this->actingAs($editor)->post(route('admin.pengguna.store'), [
            'name' => 'Pengguna Baru',
            'email' => 'baru@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'role' => 'editor',
        ])->assertForbidden();
        $this->actingAs($editor)->get(route('admin.pengguna.edit', $target))->assertForbidden();
        $this->actingAs($editor)->put(route('admin.pengguna.update', $target), [
            'name' => 'Nama Diubah',
            'email' => $target->email,
            'password' => '',
            'password_confirmation' => '',
            'role' => 'admin',
        ])->assertForbidden();
        $this->actingAs($editor)->delete(route('admin.pengguna.destroy', $target))->assertForbidden();

        $this->assertDatabaseCount('users', 2);
        $this->assertDatabaseHas('users', ['id' => $target->id, 'name' => $target->name, 'role' => 'editor']);
    }

    public function test_admin_melihat_daftar_pengguna_dengan_paginasi_sepuluh(): void
    {
        $admin = User::factory()->admin()->create(['name' => 'Admin Utama']);
        User::factory()->editor()->count(12)->create();

        $response = $this->actingAs($admin)->get(route('admin.pengguna.index'));

        $response->assertOk();
        $response->assertSee('Kelola Pengguna');
        $response->assertSee('Tambah Pengguna');
        $response->assertSee('Menampilkan 1–10 dari 13 pengguna');
        $response->assertSee('Admin Utama');
        $response->assertSee('Anda');
        $response->assertDontSee('action="'.route('admin.pengguna.destroy', $admin).'"', false);
        $response->assertViewHas('users', function ($users): bool {
            return $users->perPage() === 10
                && $users->total() === 13
                && $users->count() === 10
                && array_key_exists('news_count', $users->first()->getAttributes());
        });
    }

    public function test_admin_dapat_menambah_pengguna_dengan_password_ter_hash(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.pengguna.store'), [
                'name' => 'Rina Editor',
                'email' => 'rina@example.com',
                'password' => 'rahasia123',
                'password_confirmation' => 'rahasia123',
                'role' => 'editor',
            ])
            ->assertRedirect(route('admin.pengguna.index'))
            ->assertSessionHas('status', 'Pengguna berhasil ditambahkan.');

        $user = User::query()->where('email', 'rina@example.com')->firstOrFail();

        $this->assertSame('Rina Editor', $user->name);
        $this->assertSame('editor', $user->role);
        $this->assertNotSame('rahasia123', $user->password);
        $this->assertTrue(Hash::check('rahasia123', $user->password));
    }

    public function test_email_pengguna_disimpan_dalam_huruf_kecil_dan_unik_tanpa_membedakan_kapital(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.pengguna.store'), [
            'name' => 'Rina Editor',
            'email' => 'Rina.Editor@Example.COM',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'role' => 'editor',
        ])->assertRedirect(route('admin.pengguna.index'));

        $this->assertDatabaseHas('users', ['email' => 'rina.editor@example.com']);

        $target = User::query()->where('email', 'rina.editor@example.com')->firstOrFail();

        $this->actingAs($admin)->put(route('admin.pengguna.update', $target), [
            'name' => 'Rina Editor',
            'email' => 'RINA.EDITOR@EXAMPLE.COM',
            'password' => '',
            'password_confirmation' => '',
            'role' => 'editor',
        ])->assertRedirect(route('admin.pengguna.index'));

        $this->assertDatabaseHas('users', ['id' => $target->id, 'email' => 'rina.editor@example.com']);

        $this->actingAs($admin)
            ->from(route('admin.pengguna.create'))
            ->post(route('admin.pengguna.store'), [
                'name' => 'Email Ganda',
                'email' => 'RINA.EDITOR@EXAMPLE.COM',
                'password' => 'rahasia123',
                'password_confirmation' => 'rahasia123',
                'role' => 'editor',
            ])
            ->assertRedirect(route('admin.pengguna.create'))
            ->assertSessionHasErrors(['email' => 'Email sudah digunakan.']);
    }

    public function test_password_kosong_saat_edit_tidak_mengubah_password_dan_email_sendiri_diizinkan(): void
    {
        $admin = User::factory()->admin()->create();
        $target = User::factory()->editor()->create([
            'name' => 'Nama Lama',
            'email' => 'target@example.com',
        ]);
        $oldHash = $target->password;

        $this->actingAs($admin)
            ->put(route('admin.pengguna.update', $target), [
                'name' => 'Nama Baru',
                'email' => 'target@example.com',
                'password' => '',
                'password_confirmation' => '',
                'role' => 'editor',
            ])
            ->assertRedirect(route('admin.pengguna.index'))
            ->assertSessionHas('status', 'Pengguna berhasil diperbarui.');

        $target->refresh();

        $this->assertSame('Nama Baru', $target->name);
        $this->assertSame('target@example.com', $target->email);
        $this->assertSame($oldHash, $target->password);

        $this->actingAs($admin)
            ->put(route('admin.pengguna.update', $target), [
                'name' => 'Nama Baru',
                'email' => 'target@example.com',
                'password' => 'passwordbaru',
                'password_confirmation' => 'passwordbaru',
                'role' => 'admin',
            ])
            ->assertRedirect(route('admin.pengguna.index'));

        $target->refresh();

        $this->assertSame('admin', $target->role);
        $this->assertNotSame($oldHash, $target->password);
        $this->assertTrue(Hash::check('passwordbaru', $target->password));
    }

    public function test_validasi_pengguna_memakai_pesan_bahasa_indonesia(): void
    {
        $admin = User::factory()->admin()->create();
        User::factory()->editor()->create(['email' => 'dipakai@example.com']);

        $this->actingAs($admin)
            ->from(route('admin.pengguna.create'))
            ->post(route('admin.pengguna.store'), [
                'name' => '',
                'email' => '',
                'password' => '',
                'password_confirmation' => '',
                'role' => '',
            ])
            ->assertRedirect(route('admin.pengguna.create'))
            ->assertSessionHasErrors([
                'name' => 'Nama wajib diisi.',
                'email' => 'Email wajib diisi.',
                'password' => 'Password wajib diisi.',
                'role' => 'Peran wajib dipilih.',
            ]);

        $this->actingAs($admin)
            ->from(route('admin.pengguna.create'))
            ->post(route('admin.pengguna.store'), [
                'name' => str_repeat('A', 101),
                'email' => 'bukan-email',
                'password' => 'pendek',
                'password_confirmation' => 'beda',
                'role' => 'superadmin',
            ])
            ->assertSessionHasErrors([
                'name' => 'Nama maksimal 100 karakter.',
                'email' => 'Format email tidak valid.',
                'password' => 'Password minimal 8 karakter.',
                'role' => 'Peran harus Admin atau Editor.',
            ]);

        $this->actingAs($admin)
            ->from(route('admin.pengguna.create'))
            ->post(route('admin.pengguna.store'), [
                'name' => 'Email Ganda',
                'email' => 'dipakai@example.com',
                'password' => 'rahasia123',
                'password_confirmation' => 'rahasia123',
                'role' => 'editor',
            ])
            ->assertSessionHasErrors(['email' => 'Email sudah digunakan.']);

        $this->actingAs($admin)
            ->from(route('admin.pengguna.create'))
            ->post(route('admin.pengguna.store'), [
                'name' => 'Password Beda',
                'email' => 'beda@example.com',
                'password' => 'rahasia123',
                'password_confirmation' => 'rahasia456',
                'role' => 'editor',
            ])
            ->assertSessionHasErrors(['password' => 'Konfirmasi password tidak cocok.']);

        $this->assertDatabaseCount('users', 2);
    }

    public function test_admin_tidak_dapat_menghapus_akunnya_sendiri(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->delete(route('admin.pengguna.destroy', $admin))
            ->assertRedirect(route('admin.pengguna.index'))
            ->assertSessionHasErrors(['delete' => 'Anda tidak dapat menghapus akun sendiri.']);

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_pengguna_yang_masih_punya_konten_tidak_dapat_dihapus(): void
    {
        $admin = User::factory()->admin()->create();

        $newsAuthor = User::factory()->editor()->create();
        News::factory()->for($newsAuthor)->create();

        $announcementAuthor = User::factory()->editor()->create();
        Announcement::factory()->for($announcementAuthor)->create();

        $projectAuthor = User::factory()->editor()->create();
        StudentProject::factory()->for($projectAuthor)->create();

        foreach ([$newsAuthor, $announcementAuthor, $projectAuthor] as $author) {
            $this->actingAs($admin)
                ->delete(route('admin.pengguna.destroy', $author))
                ->assertRedirect(route('admin.pengguna.index'))
                ->assertSessionHasErrors(['delete' => 'Pengguna tidak dapat dihapus karena masih memiliki berita, pengumuman, atau proyek.']);

            $this->assertDatabaseHas('users', ['id' => $author->id]);
        }
    }

    public function test_pengguna_tanpa_konten_dapat_dihapus_dengan_konfirmasi(): void
    {
        $admin = User::factory()->admin()->create();
        $target = User::factory()->editor()->create();

        $this->actingAs($admin)->get(route('admin.pengguna.index'))
            ->assertOk()
            ->assertSee('Yakin ingin menghapus pengguna ini?', false)
            ->assertSee(route('admin.pengguna.destroy', $target), false);

        $this->actingAs($admin)
            ->delete(route('admin.pengguna.destroy', $target))
            ->assertRedirect(route('admin.pengguna.index'))
            ->assertSessionHas('status', 'Pengguna berhasil dihapus.');

        $this->assertDatabaseMissing('users', ['id' => $target->id]);
    }

    public function test_halaman_tambah_dan_ubah_pengguna_ditampilkan(): void
    {
        $admin = User::factory()->admin()->create();
        $target = User::factory()->editor()->create([
            'name' => 'Editor Lama',
            'email' => 'editor.lama@example.com',
        ]);

        $this->actingAs($admin)->get(route('admin.pengguna.create'))
            ->assertOk()
            ->assertSee('Tambah Pengguna');

        $this->actingAs($admin)->get(route('admin.pengguna.edit', $target))
            ->assertOk()
            ->assertSee('Ubah Pengguna')
            ->assertSee('Editor Lama')
            ->assertSee('editor.lama@example.com')
            ->assertSee('Kosongkan jika tidak ingin mengubah password.')
            ->assertSee('Simpan Perubahan');
    }
}
