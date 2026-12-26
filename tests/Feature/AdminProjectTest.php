<?php

namespace Tests\Feature;

use App\Models\StudentProject;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProjectTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['filesystems.default' => 'local']);
        Storage::fake('local');
    }

    public function test_tamu_diarahkan_ke_login_dari_kelola_proyek(): void
    {
        $this->get(route('admin.proyek.index'))->assertRedirect(route('login'));
        $this->get(route('admin.proyek.create'))->assertRedirect(route('login'));
    }

    public function test_menu_portofolio_dan_tag_tampil_untuk_editor(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee(route('admin.proyek.index'), false)
            ->assertSee(route('admin.tag.index'), false);
    }

    public function test_editor_dapat_membuka_daftar_proyek_dengan_paginasi_sepuluh_dan_eager_loading(): void
    {
        $editor = User::factory()->editor()->create();
        $tags = Tag::factory()->count(2)->create();
        $projects = StudentProject::factory()->count(12)->for($editor)->create();

        $projects->each(function (StudentProject $project) use ($tags): void {
            $project->tags()->attach($tags->pluck('id')->all());
        });

        $response = $this->actingAs($editor)->get(route('admin.proyek.index'));

        $response->assertOk();
        $response->assertSee('Kelola Portofolio Proyek');
        $response->assertSee('Tambah Proyek');
        $response->assertSee('Menampilkan 1–10 dari 12 proyek');
        $response->assertSee($tags->first()->name);
        $response->assertViewHas('projects', function ($projects): bool {
            $first = $projects->first();

            return $projects->perPage() === 10
                && $projects->total() === 12
                && $projects->count() === 10
                && $first->relationLoaded('tags')
                && $first->relationLoaded('user');
        });
    }

    public function test_editor_dapat_membuat_proyek_dengan_dua_tag_dan_pivot_tersimpan(): void
    {
        $editor = User::factory()->editor()->create();
        $tags = Tag::factory()->count(2)->create();
        $image = UploadedFile::fake()->image('proyek.jpg', 800, 450)->size(700);

        $response = $this->actingAs($editor)->post(route('admin.proyek.store'), [
            'title' => 'Sistem Absensi Wajah',
            'student_name' => 'Raka Pratama',
            'student_nim' => '220102.0048-X',
            'year' => now()->year,
            'description' => 'Sistem absensi berbasis pengenalan wajah untuk kegiatan praktikum kampus.',
            'image' => $image,
            'repo_url' => 'https://github.com/institut-informatika/absensi-wajah',
            'demo_url' => 'https://demo.institutinformatika.ac.id/absensi-wajah',
            'tags' => $tags->pluck('id')->all(),
            'status' => 'published',
        ]);

        $response->assertRedirect(route('admin.proyek.index'));
        $response->assertSessionHas('status', 'Proyek berhasil ditambahkan.');

        $project = StudentProject::query()->firstOrFail();

        $this->assertSame('Sistem Absensi Wajah', $project->title);
        $this->assertSame('sistem-absensi-wajah', $project->slug);
        $this->assertSame($editor->id, $project->user_id);
        $this->assertSame('published', $project->status);
        $this->assertNotNull($project->published_at);
        $this->assertStringStartsWith('projects/', $project->image_path);
        Storage::disk('local')->assertExists($project->image_path);
        $this->assertEqualsCanonicalizing(
            $tags->pluck('id')->all(),
            $project->tags()->pluck('tags.id')->all()
        );

        foreach ($tags as $tag) {
            $this->assertDatabaseHas('project_tag', [
                'student_project_id' => $project->id,
                'tag_id' => $tag->id,
            ]);
        }

        $this->assertDatabaseCount('project_tag', 2);
    }

    public function test_slug_proyek_unik_dan_tidak_berubah_saat_judul_diedit(): void
    {
        $editor = User::factory()->editor()->create();
        $tag = Tag::factory()->create();

        $payload = [
            'title' => 'Proyek Kembar',
            'student_name' => 'Siti Rahmawati',
            'student_nim' => '2201020049',
            'year' => now()->year,
            'description' => 'Deskripsi proyek kembar yang panjangnya lebih dari dua puluh karakter.',
            'tags' => [$tag->id],
            'status' => 'draft',
        ];

        $this->actingAs($editor)->post(route('admin.proyek.store'), [
            ...$payload,
            'image' => UploadedFile::fake()->image('pertama.jpg', 800, 450),
        ]);

        $this->actingAs($editor)->post(route('admin.proyek.store'), [
            ...$payload,
            'image' => UploadedFile::fake()->image('kedua.jpg', 800, 450),
        ]);

        $this->assertEqualsCanonicalizing(
            ['proyek-kembar', 'proyek-kembar-2'],
            StudentProject::query()->pluck('slug')->all()
        );

        $first = StudentProject::query()->where('slug', 'proyek-kembar')->firstOrFail();
        $oldImagePath = $first->image_path;

        $this->actingAs($editor)->put(route('admin.proyek.update', $first), [
            ...$payload,
            'title' => 'Judul Proyek Sudah Diubah',
            'status' => 'published',
        ])->assertRedirect(route('admin.proyek.index'));

        $first->refresh();

        $this->assertSame('Judul Proyek Sudah Diubah', $first->title);
        $this->assertSame('proyek-kembar', $first->slug);
        $this->assertSame($oldImagePath, $first->image_path);
        $this->assertNotNull($first->published_at);
        Storage::disk('local')->assertExists($oldImagePath);
    }

    public function test_update_proyek_menyamakan_tag_dengan_sync(): void
    {
        $editor = User::factory()->editor()->create();
        $tags = Tag::factory()->count(3)->create();

        $this->actingAs($editor)->post(route('admin.proyek.store'), [
            'title' => 'Proyek Sinkron Tag',
            'student_name' => 'Nadia Kusuma',
            'student_nim' => '2201020050',
            'year' => now()->year,
            'description' => 'Deskripsi proyek untuk menguji penyamaan tag saat diperbarui.',
            'image' => UploadedFile::fake()->image('proyek.jpg', 800, 450),
            'tags' => [$tags[0]->id, $tags[1]->id],
            'status' => 'published',
        ]);

        $project = StudentProject::query()->firstOrFail();

        $this->actingAs($editor)->put(route('admin.proyek.update', $project), [
            'title' => $project->title,
            'student_name' => $project->student_name,
            'student_nim' => $project->student_nim,
            'year' => $project->year,
            'description' => $project->description,
            'tags' => [$tags[1]->id, $tags[2]->id],
            'status' => $project->status,
        ])->assertRedirect(route('admin.proyek.index'));

        $this->assertDatabaseMissing('project_tag', [
            'student_project_id' => $project->id,
            'tag_id' => $tags[0]->id,
        ]);
        $this->assertDatabaseHas('project_tag', [
            'student_project_id' => $project->id,
            'tag_id' => $tags[1]->id,
        ]);
        $this->assertDatabaseHas('project_tag', [
            'student_project_id' => $project->id,
            'tag_id' => $tags[2]->id,
        ]);
        $this->assertDatabaseCount('project_tag', 2);
    }

    public function test_validasi_proyek_memakai_pesan_bahasa_indonesia(): void
    {
        $editor = User::factory()->editor()->create();
        $tag = Tag::factory()->create();

        $this->actingAs($editor)
            ->from(route('admin.proyek.create'))
            ->post(route('admin.proyek.store'), [
                'title' => '',
                'student_name' => '',
                'student_nim' => '',
                'year' => '',
                'description' => '',
                'tags' => [],
                'status' => '',
            ])
            ->assertRedirect(route('admin.proyek.create'))
            ->assertSessionHasErrors([
                'title' => 'Judul wajib diisi.',
                'student_name' => 'Nama mahasiswa wajib diisi.',
                'student_nim' => 'NIM wajib diisi.',
                'year' => 'Tahun wajib diisi.',
                'description' => 'Deskripsi wajib diisi.',
                'image' => 'Gambar proyek wajib diunggah.',
                'tags' => 'Pilih minimal 1 tag.',
                'status' => 'Status wajib dipilih.',
            ]);

        $this->actingAs($editor)
            ->from(route('admin.proyek.create'))
            ->post(route('admin.proyek.store'), [
                'title' => str_repeat('A', 151),
                'student_name' => str_repeat('B', 101),
                'student_nim' => 'NIM/2026',
                'year' => 1999,
                'description' => 'Pendek',
                'repo_url' => 'ftp://example.com/repo',
                'demo_url' => 'bukan-url',
                'tags' => [$tag->id],
                'status' => 'arsip',
            ])
            ->assertSessionHasErrors([
                'title' => 'Judul maksimal 150 karakter.',
                'student_name' => 'Nama mahasiswa maksimal 100 karakter.',
                'student_nim' => 'NIM hanya boleh berisi huruf, angka, titik, dan strip.',
                'year' => 'Tahun minimal 2000.',
                'description' => 'Deskripsi minimal 20 karakter.',
                'repo_url' => 'URL repositori harus berupa alamat http atau https yang valid.',
                'demo_url' => 'URL demo harus berupa alamat http atau https yang valid.',
                'status' => 'Status harus Draft atau Terbit.',
            ]);

        $this->actingAs($editor)
            ->from(route('admin.proyek.create'))
            ->post(route('admin.proyek.store'), [
                'title' => 'Proyek Valid',
                'student_name' => 'Mahasiswa Valid',
                'student_nim' => '2201020051',
                'year' => now()->year + 1,
                'description' => 'Deskripsi proyek valid yang panjangnya lebih dari dua puluh karakter.',
                'image' => UploadedFile::fake()->image('proyek.jpg', 800, 450),
                'tags' => [$tag->id],
                'status' => 'draft',
            ])
            ->assertSessionHasErrors([
                'year' => 'Tahun maksimal tahun berjalan ('.now()->year.').',
            ]);

        $this->actingAs($editor)
            ->from(route('admin.proyek.create'))
            ->post(route('admin.proyek.store'), [
                'title' => 'Proyek Tanpa Tag',
                'student_name' => 'Mahasiswa Tanpa Tag',
                'student_nim' => '2201020052',
                'year' => now()->year,
                'description' => 'Deskripsi proyek tanpa tag yang panjangnya lebih dari dua puluh karakter.',
                'image' => UploadedFile::fake()->image('proyek.jpg', 800, 450),
                'tags' => Tag::factory()->count(6)->create()->pluck('id')->all(),
                'status' => 'draft',
            ])
            ->assertSessionHasErrors(['tags' => 'Maksimal 5 tag.']);

        $this->actingAs($editor)
            ->from(route('admin.proyek.create'))
            ->post(route('admin.proyek.store'), [
                'title' => 'Proyek Tag Palsu',
                'student_name' => 'Mahasiswa Tag Palsu',
                'student_nim' => '2201020053',
                'year' => now()->year,
                'description' => 'Deskripsi proyek tag palsu yang panjangnya lebih dari dua puluh karakter.',
                'image' => UploadedFile::fake()->image('proyek.jpg', 800, 450),
                'tags' => [999999],
                'status' => 'draft',
            ])
            ->assertSessionHasErrors(['tags.0' => 'Tag yang dipilih tidak ditemukan.']);

        $this->assertDatabaseCount('student_projects', 0);
    }

    public function test_gambar_proyek_dibatasi_format_dan_ukuran(): void
    {
        $editor = User::factory()->editor()->create();
        $tag = Tag::factory()->create();

        $base = [
            'title' => 'Proyek Bergambar',
            'student_name' => 'Mahasiswa Bergambar',
            'student_nim' => '2201020054',
            'year' => now()->year,
            'description' => 'Deskripsi proyek bergambar yang panjangnya lebih dari dua puluh karakter.',
            'tags' => [$tag->id],
            'status' => 'draft',
        ];

        $this->actingAs($editor)
            ->from(route('admin.proyek.create'))
            ->post(route('admin.proyek.store'), [
                ...$base,
                'image' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
            ])
            ->assertSessionHasErrors(['image' => 'Gambar harus berupa gambar yang valid.']);

        $this->actingAs($editor)
            ->from(route('admin.proyek.create'))
            ->post(route('admin.proyek.store'), [
                ...$base,
                'image' => UploadedFile::fake()->image('besar.jpg', 800, 450)->size(3000),
            ])
            ->assertSessionHasErrors(['image' => 'Ukuran gambar maksimal 2 MB.']);

        $this->assertDatabaseCount('student_projects', 0);
    }

    public function test_pilihan_tag_tetap_tercentang_saat_validasi_gagal(): void
    {
        $editor = User::factory()->editor()->create();
        $tags = Tag::factory()->count(3)->create();

        $this->actingAs($editor)
            ->from(route('admin.proyek.create'))
            ->post(route('admin.proyek.store'), [
                'title' => '',
                'student_name' => 'Mahasiswa Gagal Validasi',
                'student_nim' => '2201020055',
                'year' => now()->year,
                'description' => 'Deskripsi proyek gagal validasi yang panjangnya lebih dari dua puluh karakter.',
                'tags' => [$tags[0]->id, $tags[1]->id],
                'status' => 'draft',
            ])
            ->assertRedirect(route('admin.proyek.create'))
            ->assertSessionHasErrors('title');

        $response = $this->actingAs($editor)->get(route('admin.proyek.create'));

        $response->assertOk();
        $html = $response->getContent();

        foreach ([$tags[0], $tags[1]] as $selectedTag) {
            $this->assertMatchesRegularExpression(
                '/<input[^>]*name="tags\[\]"[^>]*value="'.$selectedTag->id.'"[^>]*checked/s',
                $html
            );
        }

        $this->assertMatchesRegularExpression(
            '/<input(?=[^>]*name="tags\[\]")(?=[^>]*value="'.$tags[2]->id.'")(?![^>]*checked)[^>]*>/s',
            $html
        );
        $response->assertSee('value="Mahasiswa Gagal Validasi"', false);
    }

    public function test_gambar_lama_dihapus_saat_diganti_dan_saat_proyek_dihapus(): void
    {
        $editor = User::factory()->editor()->create();
        $tag = Tag::factory()->create();

        $payload = [
            'title' => 'Proyek Dengan Gambar',
            'student_name' => 'Aulia Putri',
            'student_nim' => '2201020056',
            'year' => now()->year,
            'description' => 'Deskripsi proyek dengan gambar yang panjangnya lebih dari dua puluh karakter.',
            'tags' => [$tag->id],
            'status' => 'published',
        ];

        $this->actingAs($editor)->post(route('admin.proyek.store'), [
            ...$payload,
            'image' => UploadedFile::fake()->image('lama.jpg', 800, 450),
        ]);

        $project = StudentProject::query()->firstOrFail();
        $oldPath = $project->image_path;
        Storage::disk('local')->assertExists($oldPath);

        $this->actingAs($editor)->put(route('admin.proyek.update', $project), [
            ...$payload,
            'status' => 'draft',
            'image' => UploadedFile::fake()->image('baru.jpg', 800, 450),
        ])->assertRedirect(route('admin.proyek.index'));

        $project->refresh();
        $newPath = $project->image_path;

        $this->assertNotSame($oldPath, $newPath);
        Storage::disk('local')->assertMissing($oldPath);
        Storage::disk('local')->assertExists($newPath);
        $this->assertSame('draft', $project->status);
        $this->assertNull($project->published_at);

        $this->actingAs($editor)->get(route('admin.proyek.index'))
            ->assertOk()
            ->assertSee('Yakin ingin menghapus proyek ini?', false)
            ->assertSee(route('admin.proyek.destroy', $project), false);

        $this->actingAs($editor)
            ->delete(route('admin.proyek.destroy', $project))
            ->assertRedirect(route('admin.proyek.index'))
            ->assertSessionHas('status', 'Proyek berhasil dihapus.');

        $this->assertDatabaseMissing('student_projects', ['id' => $project->id]);
        $this->assertDatabaseMissing('project_tag', ['student_project_id' => $project->id]);
        Storage::disk('local')->assertMissing($newPath);
    }

    public function test_halaman_tambah_dan_ubah_proyek_ditampilkan(): void
    {
        $editor = User::factory()->editor()->create();
        $tag = Tag::factory()->create(['name' => 'IoT']);
        $project = StudentProject::factory()->for($editor)->create(['title' => 'Proyek Lama']);
        $project->tags()->attach($tag->id);

        $this->actingAs($editor)->get(route('admin.proyek.create'))
            ->assertOk()
            ->assertSee('Tambah Proyek')
            ->assertSee('name="tags[]"', false)
            ->assertSee('Wajib diunggah');

        $this->actingAs($editor)->get(route('admin.proyek.edit', $project))
            ->assertOk()
            ->assertSee('Ubah Proyek')
            ->assertSee('Proyek Lama')
            ->assertSee('name="tags[]"', false)
            ->assertSee('Simpan Perubahan');
    }
}
