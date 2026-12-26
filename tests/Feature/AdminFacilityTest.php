<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminFacilityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['filesystems.default' => 'local']);
        Storage::fake('local');
    }

    public function test_tamu_diarahkan_ke_login_dari_kelola_fasilitas(): void
    {
        $facility = Facility::factory()->create(['image_path' => null]);

        $this->get(route('admin.fasilitas.index'))->assertRedirect(route('login'));
        $this->get(route('admin.fasilitas.create'))->assertRedirect(route('login'));
        $this->post(route('admin.fasilitas.store'), [])->assertRedirect(route('login'));
        $this->put(route('admin.fasilitas.update', $facility), [])->assertRedirect(route('login'));
        $this->delete(route('admin.fasilitas.destroy', $facility))->assertRedirect(route('login'));
    }

    public function test_editor_mendapat_403_di_semua_route_fasilitas(): void
    {
        $editor = User::factory()->editor()->create();
        $facility = Facility::factory()->create(['name' => 'Perpustakaan', 'image_path' => null]);

        $this->actingAs($editor)->get(route('admin.fasilitas.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.fasilitas.create'))->assertForbidden();
        $this->actingAs($editor)->post(route('admin.fasilitas.store'), [
            'name' => 'Aula',
            'description' => 'Aula serbaguna kampus.',
        ])->assertForbidden();
        $this->actingAs($editor)->get(route('admin.fasilitas.edit', $facility))->assertForbidden();
        $this->actingAs($editor)->put(route('admin.fasilitas.update', $facility), [
            'name' => 'Perpustakaan Diubah',
            'description' => 'Deskripsi diubah.',
        ])->assertForbidden();
        $this->actingAs($editor)->delete(route('admin.fasilitas.destroy', $facility))->assertForbidden();

        $this->assertDatabaseHas('facilities', ['id' => $facility->id, 'name' => 'Perpustakaan']);
    }

    public function test_admin_melihat_daftar_fasilitas_dengan_paginasi_sepuluh(): void
    {
        $admin = User::factory()->admin()->create();
        Facility::factory()->count(12)->create();

        $response = $this->actingAs($admin)->get(route('admin.fasilitas.index'));

        $response->assertOk();
        $response->assertSee('Kelola Fasilitas');
        $response->assertSee('Tambah Fasilitas');
        $response->assertSee('Menampilkan 1–10 dari 12 fasilitas');
        $response->assertViewHas('facilities', function ($facilities): bool {
            return $facilities->perPage() === 10
                && $facilities->total() === 12
                && $facilities->count() === 10;
        });
    }

    public function test_admin_dapat_menambah_fasilitas_dengan_atau_tanpa_gambar(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.fasilitas.store'), [
                'name' => 'Laboratorium Jaringan',
                'description' => 'Ruang praktikum jaringan komputer dan keamanan siber.',
                'image' => UploadedFile::fake()->image('lab.jpg', 800, 450)->size(700),
            ])
            ->assertRedirect(route('admin.fasilitas.index'))
            ->assertSessionHas('status', 'Fasilitas berhasil ditambahkan.');

        $withImage = Facility::query()->where('name', 'Laboratorium Jaringan')->firstOrFail();

        $this->assertStringStartsWith('facilities/', $withImage->image_path);
        Storage::disk('local')->assertExists($withImage->image_path);

        $this->actingAs($admin)
            ->post(route('admin.fasilitas.store'), [
                'name' => 'Aula Serbaguna',
                'description' => 'Aula untuk kegiatan akademik dan kemahasiswaan.',
            ])
            ->assertRedirect(route('admin.fasilitas.index'));

        $withoutImage = Facility::query()->where('name', 'Aula Serbaguna')->firstOrFail();

        $this->assertNull($withoutImage->image_path);
    }

    public function test_validasi_fasilitas_memakai_pesan_bahasa_indonesia(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from(route('admin.fasilitas.create'))
            ->post(route('admin.fasilitas.store'), [
                'name' => '',
                'description' => '',
            ])
            ->assertRedirect(route('admin.fasilitas.create'))
            ->assertSessionHasErrors([
                'name' => 'Nama fasilitas wajib diisi.',
                'description' => 'Deskripsi wajib diisi.',
            ]);

        $this->actingAs($admin)
            ->from(route('admin.fasilitas.create'))
            ->post(route('admin.fasilitas.store'), [
                'name' => str_repeat('A', 101),
                'description' => 'Deskripsi valid.',
            ])
            ->assertSessionHasErrors([
                'name' => 'Nama fasilitas maksimal 100 karakter.',
            ]);

        $this->actingAs($admin)
            ->from(route('admin.fasilitas.create'))
            ->post(route('admin.fasilitas.store'), [
                'name' => 'Fasilitas Bergambar',
                'description' => 'Deskripsi valid.',
                'image' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
            ])
            ->assertSessionHasErrors([
                'image' => 'Gambar harus berupa gambar yang valid.',
            ]);

        $this->actingAs($admin)
            ->from(route('admin.fasilitas.create'))
            ->post(route('admin.fasilitas.store'), [
                'name' => 'Fasilitas Bergambar',
                'description' => 'Deskripsi valid.',
                'image' => UploadedFile::fake()->image('besar.jpg', 800, 450)->size(3000),
            ])
            ->assertSessionHasErrors([
                'image' => 'Ukuran gambar maksimal 2 MB.',
            ]);

        $this->assertDatabaseCount('facilities', 0);
    }

    public function test_gambar_lama_dihapus_saat_diganti_dan_saat_fasilitas_dihapus(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.fasilitas.store'), [
            'name' => 'Inkubator Startup',
            'description' => 'Ruang kerja kolaboratif untuk pengembangan produk digital.',
            'image' => UploadedFile::fake()->image('lama.jpg', 800, 450),
        ]);

        $facility = Facility::query()->firstOrFail();
        $oldPath = $facility->image_path;
        Storage::disk('local')->assertExists($oldPath);

        $this->actingAs($admin)
            ->put(route('admin.fasilitas.update', $facility), [
                'name' => 'Inkubator Startup Baru',
                'description' => 'Deskripsi fasilitas yang sudah diperbarui.',
                'image' => UploadedFile::fake()->image('baru.jpg', 800, 450),
            ])
            ->assertRedirect(route('admin.fasilitas.index'))
            ->assertSessionHas('status', 'Fasilitas berhasil diperbarui.');

        $facility->refresh();
        $newPath = $facility->image_path;

        $this->assertSame('Inkubator Startup Baru', $facility->name);
        $this->assertNotSame($oldPath, $newPath);
        Storage::disk('local')->assertMissing($oldPath);
        Storage::disk('local')->assertExists($newPath);

        $this->actingAs($admin)->get(route('admin.fasilitas.index'))
            ->assertOk()
            ->assertSee('Yakin ingin menghapus fasilitas ini?', false)
            ->assertSee(route('admin.fasilitas.destroy', $facility), false);

        $this->actingAs($admin)
            ->delete(route('admin.fasilitas.destroy', $facility))
            ->assertRedirect(route('admin.fasilitas.index'))
            ->assertSessionHas('status', 'Fasilitas berhasil dihapus.');

        $this->assertDatabaseMissing('facilities', ['id' => $facility->id]);
        Storage::disk('local')->assertMissing($newPath);
    }

    public function test_halaman_tambah_dan_ubah_fasilitas_ditampilkan(): void
    {
        $admin = User::factory()->admin()->create();
        $facility = Facility::factory()->create([
            'name' => 'Pusat Data',
            'image_path' => null,
        ]);

        $this->actingAs($admin)->get(route('admin.fasilitas.create'))
            ->assertOk()
            ->assertSee('Tambah Fasilitas');

        $this->actingAs($admin)->get(route('admin.fasilitas.edit', $facility))
            ->assertOk()
            ->assertSee('Ubah Fasilitas')
            ->assertSee('Pusat Data')
            ->assertSee('Simpan Perubahan');
    }
}
