<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAnnouncementTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_diarahkan_ke_login_dari_kelola_pengumuman(): void
    {
        $this->get(route('admin.pengumuman.index'))->assertRedirect(route('login'));
        $this->get(route('admin.pengumuman.create'))->assertRedirect(route('login'));
    }

    public function test_editor_dapat_membuka_daftar_pengumuman_dengan_paginasi_sepuluh(): void
    {
        $editor = User::factory()->editor()->create();
        Announcement::factory()->count(12)->for($editor)->create();

        $response = $this->actingAs($editor)->get(route('admin.pengumuman.index'));

        $response->assertOk();
        $response->assertSee('Kelola Pengumuman');
        $response->assertSee('Tambah Pengumuman');
        $response->assertSee('Menampilkan 1–10 dari 12 pengumuman');
        $response->assertSee(route('admin.pengumuman.create'), false);
        $response->assertViewHas('announcements', function ($announcements): bool {
            return $announcements->perPage() === 10
                && $announcements->total() === 12
                && $announcements->count() === 10;
        });
    }

    public function test_pengumuman_dapat_dibuat_diperbarui_dan_status_mengatur_published_at(): void
    {
        $editor = User::factory()->editor()->create();

        $payload = [
            'title' => 'Pengumuman Baru',
            'content' => 'Isi pengumuman baru yang panjangnya lebih dari dua puluh karakter.',
            'status' => 'draft',
        ];

        $response = $this->actingAs($editor)->post(route('admin.pengumuman.store'), $payload);

        $response->assertRedirect(route('admin.pengumuman.index'));
        $response->assertSessionHas('status', 'Pengumuman berhasil ditambahkan.');

        $announcement = Announcement::query()->firstOrFail();

        $this->assertSame('Pengumuman Baru', $announcement->title);
        $this->assertSame('pengumuman-baru', $announcement->slug);
        $this->assertSame($editor->id, $announcement->user_id);
        $this->assertSame('draft', $announcement->status);
        $this->assertNull($announcement->published_at);

        $this->actingAs($editor)->put(route('admin.pengumuman.update', $announcement), [
            ...$payload,
            'status' => 'published',
        ])->assertRedirect(route('admin.pengumuman.index'))
            ->assertSessionHas('status', 'Pengumuman berhasil diperbarui.');

        $announcement->refresh();
        $this->assertSame('published', $announcement->status);
        $this->assertNotNull($announcement->published_at);

        $this->actingAs($editor)->put(route('admin.pengumuman.update', $announcement), [
            ...$payload,
            'status' => 'draft',
        ]);

        $announcement->refresh();
        $this->assertSame('draft', $announcement->status);
        $this->assertNull($announcement->published_at);
    }

    public function test_slug_pengumuman_unik_dan_tidak_berubah_saat_judul_diedit(): void
    {
        $editor = User::factory()->editor()->create();

        $payload = [
            'title' => 'Pengumuman Penting',
            'content' => 'Isi pengumuman penting yang panjangnya lebih dari dua puluh karakter.',
            'status' => 'published',
        ];

        $this->actingAs($editor)->post(route('admin.pengumuman.store'), $payload);
        $this->actingAs($editor)->post(route('admin.pengumuman.store'), $payload);
        $this->actingAs($editor)->post(route('admin.pengumuman.store'), $payload);

        $this->assertEqualsCanonicalizing(
            ['pengumuman-penting', 'pengumuman-penting-2', 'pengumuman-penting-3'],
            Announcement::query()->pluck('slug')->all()
        );

        $first = Announcement::query()->where('slug', 'pengumuman-penting')->firstOrFail();

        $this->actingAs($editor)->put(route('admin.pengumuman.update', $first), [
            ...$payload,
            'title' => 'Judul Pengumuman Sudah Diubah',
        ])->assertRedirect(route('admin.pengumuman.index'));

        $first->refresh();

        $this->assertSame('Judul Pengumuman Sudah Diubah', $first->title);
        $this->assertSame('pengumuman-penting', $first->slug);
    }

    public function test_validasi_pengumuman_memakai_pesan_bahasa_indonesia(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->from(route('admin.pengumuman.create'))
            ->post(route('admin.pengumuman.store'), [
                'title' => '',
                'content' => '',
                'status' => '',
            ])
            ->assertRedirect(route('admin.pengumuman.create'))
            ->assertSessionHasErrors([
                'title' => 'Judul wajib diisi.',
                'content' => 'Isi pengumuman wajib diisi.',
                'status' => 'Status wajib dipilih.',
            ]);

        $this->actingAs($editor)
            ->from(route('admin.pengumuman.create'))
            ->post(route('admin.pengumuman.store'), [
                'title' => str_repeat('A', 151),
                'content' => 'Pendek',
                'status' => 'arsip',
            ])
            ->assertSessionHasErrors([
                'title' => 'Judul maksimal 150 karakter.',
                'content' => 'Isi pengumuman minimal 20 karakter.',
                'status' => 'Status harus Draft atau Terbit.',
            ]);

        $this->assertDatabaseCount('announcements', 0);
    }

    public function test_pengumuman_dapat_dihapus_dengan_konfirmasi(): void
    {
        $editor = User::factory()->editor()->create();
        $announcement = Announcement::factory()->for($editor)->create();

        $this->actingAs($editor)->get(route('admin.pengumuman.index'))
            ->assertOk()
            ->assertSee('Yakin ingin menghapus pengumuman ini?', false)
            ->assertSee(route('admin.pengumuman.destroy', $announcement), false);

        $this->actingAs($editor)
            ->delete(route('admin.pengumuman.destroy', $announcement))
            ->assertRedirect(route('admin.pengumuman.index'))
            ->assertSessionHas('status', 'Pengumuman berhasil dihapus.');

        $this->assertDatabaseMissing('announcements', ['id' => $announcement->id]);
    }

    public function test_halaman_tambah_dan_ubah_pengumuman_ditampilkan(): void
    {
        $editor = User::factory()->editor()->create();
        $announcement = Announcement::factory()->for($editor)->create([
            'title' => 'Pengumuman Lama',
            'status' => 'published',
        ]);

        $this->actingAs($editor)->get(route('admin.pengumuman.create'))
            ->assertOk()
            ->assertSee('Tambah Pengumuman');

        $this->actingAs($editor)->get(route('admin.pengumuman.edit', $announcement))
            ->assertOk()
            ->assertSee('Ubah Pengumuman')
            ->assertSee('Pengumuman Lama')
            ->assertSee('Simpan Perubahan');
    }
}
