<?php

namespace Tests\Feature;

use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminNewsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['filesystems.default' => 'local']);
        Storage::fake('local');
    }

    public function test_tamu_diarahkan_ke_login_dari_kelola_berita(): void
    {
        $this->get(route('admin.berita.index'))->assertRedirect(route('login'));
        $this->get(route('admin.berita.create'))->assertRedirect(route('login'));
    }

    public function test_editor_dapat_membuka_daftar_berita_dengan_paginasi_sepuluh(): void
    {
        $editor = User::factory()->editor()->create();
        News::factory()->count(12)->for($editor)->create();

        $response = $this->actingAs($editor)->get(route('admin.berita.index'));

        $response->assertOk();
        $response->assertSee('Kelola Berita');
        $response->assertSee('Tambah Berita');
        $response->assertSee('Menampilkan 1–10 dari 12 berita');
        $response->assertSee(route('admin.berita.create'), false);
        $response->assertViewHas('news', function ($news): bool {
            return $news->perPage() === 10
                && $news->total() === 12
                && $news->count() === 10;
        });
    }

    public function test_berita_dapat_dibuat_dengan_gambar_di_disk_default(): void
    {
        $editor = User::factory()->editor()->create();
        $image = UploadedFile::fake()->image('berita.jpg', 800, 450)->size(600);

        $response = $this->actingAs($editor)->post(route('admin.berita.store'), [
            'title' => 'Berita Baru Kampus',
            'excerpt' => 'Ringkasan singkat berita baru kampus.',
            'content' => 'Isi berita baru kampus yang panjangnya lebih dari dua puluh karakter.',
            'status' => 'published',
            'image' => $image,
        ]);

        $response->assertRedirect(route('admin.berita.index'));
        $response->assertSessionHas('status', 'Berita berhasil ditambahkan.');

        $news = News::query()->firstOrFail();

        $this->assertSame('Berita Baru Kampus', $news->title);
        $this->assertSame('berita-baru-kampus', $news->slug);
        $this->assertSame($editor->id, $news->user_id);
        $this->assertSame('published', $news->status);
        $this->assertNotNull($news->published_at);
        $this->assertNotNull($news->image_path);
        $this->assertStringStartsWith('news/', $news->image_path);
        Storage::disk('local')->assertExists($news->image_path);
    }

    public function test_gambar_berita_hasil_unggahan_tampil_di_daftar_berita(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->post(route('admin.berita.store'), [
            'title' => 'Berita Bergambar di Daftar',
            'excerpt' => 'Ringkasan berita bergambar untuk daftar.',
            'content' => 'Isi berita bergambar yang panjangnya lebih dari dua puluh karakter.',
            'status' => 'published',
            'image' => UploadedFile::fake()->image('berita.jpg', 800, 450)->size(600),
        ])->assertRedirect(route('admin.berita.index'));

        $news = News::query()->firstOrFail();
        $imageUrl = Storage::disk('local')->url($news->image_path);

        $this->get(route('berita.index'))
            ->assertOk()
            ->assertSee('src="'.$imageUrl.'"', false)
            ->assertDontSee('src="'.asset($news->image_path).'"', false);
    }

    public function test_slug_berita_unik_memakai_akhiran_dan_tidak_berubah_saat_diedit(): void
    {
        $editor = User::factory()->editor()->create();

        $payload = [
            'title' => 'Berita Penting',
            'excerpt' => 'Ringkasan berita penting.',
            'content' => 'Isi berita penting yang panjangnya lebih dari dua puluh karakter.',
            'status' => 'draft',
        ];

        $this->actingAs($editor)->post(route('admin.berita.store'), $payload);
        $this->actingAs($editor)->post(route('admin.berita.store'), $payload);
        $this->actingAs($editor)->post(route('admin.berita.store'), $payload);

        $this->assertEqualsCanonicalizing(
            ['berita-penting', 'berita-penting-2', 'berita-penting-3'],
            News::query()->pluck('slug')->all()
        );

        $first = News::query()->where('slug', 'berita-penting')->firstOrFail();

        $this->actingAs($editor)->put(route('admin.berita.update', $first), [
            ...$payload,
            'title' => 'Judul Berita Sudah Diubah',
            'status' => 'published',
        ])->assertRedirect(route('admin.berita.index'));

        $first->refresh();

        $this->assertSame('Judul Berita Sudah Diubah', $first->title);
        $this->assertSame('berita-penting', $first->slug);
        $this->assertSame('published', $first->status);
        $this->assertNotNull($first->published_at);
    }

    public function test_validasi_berita_memakai_pesan_bahasa_indonesia(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->from(route('admin.berita.create'))
            ->post(route('admin.berita.store'), [
                'title' => '',
                'excerpt' => '',
                'content' => '',
                'status' => '',
            ])
            ->assertRedirect(route('admin.berita.create'))
            ->assertSessionHasErrors([
                'title' => 'Judul wajib diisi.',
                'excerpt' => 'Ringkasan wajib diisi.',
                'content' => 'Isi berita wajib diisi.',
                'status' => 'Status wajib dipilih.',
            ]);

        $this->actingAs($editor)
            ->from(route('admin.berita.create'))
            ->post(route('admin.berita.store'), [
                'title' => str_repeat('A', 151),
                'excerpt' => str_repeat('B', 256),
                'content' => 'Pendek',
                'status' => 'arsip',
            ])
            ->assertSessionHasErrors([
                'title' => 'Judul maksimal 150 karakter.',
                'excerpt' => 'Ringkasan maksimal 255 karakter.',
                'content' => 'Isi berita minimal 20 karakter.',
                'status' => 'Status harus Draft atau Terbit.',
            ]);

        $this->assertDatabaseCount('news', 0);
    }

    public function test_gambar_berita_dibatasi_format_dan_ukuran(): void
    {
        $editor = User::factory()->editor()->create();

        $base = [
            'title' => 'Berita Bergambar',
            'excerpt' => 'Ringkasan berita bergambar.',
            'content' => 'Isi berita bergambar yang panjangnya lebih dari dua puluh karakter.',
            'status' => 'draft',
        ];

        $this->actingAs($editor)
            ->from(route('admin.berita.create'))
            ->post(route('admin.berita.store'), [
                ...$base,
                'image' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
            ])
            ->assertSessionHasErrors(['image' => 'Gambar harus berupa gambar yang valid.']);

        $this->actingAs($editor)
            ->from(route('admin.berita.create'))
            ->post(route('admin.berita.store'), [
                ...$base,
                'image' => UploadedFile::fake()->image('besar.jpg', 800, 450)->size(3000),
            ])
            ->assertSessionHasErrors(['image' => 'Ukuran gambar maksimal 2 MB.']);

        $this->assertDatabaseCount('news', 0);
    }

    public function test_status_draft_tidak_mengisi_published_at_dan_terbit_mengisinya(): void
    {
        $editor = User::factory()->editor()->create();

        $payload = [
            'title' => 'Berita Draft',
            'excerpt' => 'Ringkasan berita draft.',
            'content' => 'Isi berita draft yang panjangnya lebih dari dua puluh karakter.',
            'status' => 'draft',
        ];

        $this->actingAs($editor)->post(route('admin.berita.store'), $payload);

        $news = News::query()->firstOrFail();
        $this->assertSame('draft', $news->status);
        $this->assertNull($news->published_at);

        $this->actingAs($editor)->put(route('admin.berita.update', $news), [
            ...$payload,
            'status' => 'published',
        ]);

        $news->refresh();
        $this->assertSame('published', $news->status);
        $this->assertNotNull($news->published_at);

        $this->actingAs($editor)->put(route('admin.berita.update', $news), [
            ...$payload,
            'status' => 'draft',
        ]);

        $news->refresh();
        $this->assertSame('draft', $news->status);
        $this->assertNull($news->published_at);
    }

    public function test_gambar_lama_dihapus_saat_diganti_dan_saat_berita_dihapus(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->post(route('admin.berita.store'), [
            'title' => 'Berita Dengan Gambar',
            'excerpt' => 'Ringkasan berita dengan gambar.',
            'content' => 'Isi berita dengan gambar yang panjangnya lebih dari dua puluh karakter.',
            'status' => 'published',
            'image' => UploadedFile::fake()->image('lama.jpg', 800, 450),
        ]);

        $news = News::query()->firstOrFail();
        $oldPath = $news->image_path;
        Storage::disk('local')->assertExists($oldPath);

        $this->actingAs($editor)->put(route('admin.berita.update', $news), [
            'title' => $news->title,
            'excerpt' => $news->excerpt,
            'content' => $news->content,
            'status' => 'published',
            'image' => UploadedFile::fake()->image('baru.jpg', 800, 450),
        ])->assertRedirect(route('admin.berita.index'));

        $news->refresh();
        $newPath = $news->image_path;

        $this->assertNotSame($oldPath, $newPath);
        Storage::disk('local')->assertMissing($oldPath);
        Storage::disk('local')->assertExists($newPath);

        $this->actingAs($editor)->get(route('admin.berita.index'))
            ->assertOk()
            ->assertSee('Yakin ingin menghapus berita ini?', false)
            ->assertSee(route('admin.berita.destroy', $news), false);

        $this->actingAs($editor)
            ->delete(route('admin.berita.destroy', $news))
            ->assertRedirect(route('admin.berita.index'))
            ->assertSessionHas('status', 'Berita berhasil dihapus.');

        $this->assertDatabaseMissing('news', ['id' => $news->id]);
        Storage::disk('local')->assertMissing($newPath);
    }

    public function test_halaman_tambah_dan_ubah_berita_ditampilkan(): void
    {
        $editor = User::factory()->editor()->create();
        $news = News::factory()->for($editor)->create([
            'title' => 'Berita Lama',
            'status' => 'published',
        ]);

        $this->actingAs($editor)->get(route('admin.berita.create'))
            ->assertOk()
            ->assertSee('Tambah Berita')
            ->assertSee('name="image"', false);

        $this->actingAs($editor)->get(route('admin.berita.edit', $news))
            ->assertOk()
            ->assertSee('Ubah Berita')
            ->assertSee('Berita Lama')
            ->assertSee('Simpan Perubahan');
    }
}
