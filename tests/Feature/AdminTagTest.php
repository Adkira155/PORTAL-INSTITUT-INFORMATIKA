<?php

namespace Tests\Feature;

use App\Models\StudentProject;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTagTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_diarahkan_ke_login_dari_kelola_tag(): void
    {
        $this->get(route('admin.tag.index'))->assertRedirect(route('login'));
        $this->get(route('admin.tag.create'))->assertRedirect(route('login'));
    }

    public function test_editor_dapat_membuka_daftar_tag_dengan_paginasi_sepuluh(): void
    {
        $editor = User::factory()->editor()->create();
        Tag::factory()->count(12)->create();

        $response = $this->actingAs($editor)->get(route('admin.tag.index'));

        $response->assertOk();
        $response->assertSee('Kelola Tag');
        $response->assertSee('Tambah Tag');
        $response->assertSee('Menampilkan 1–10 dari 12 tag');
        $response->assertSee(route('admin.tag.create'), false);
        $response->assertViewHas('tags', function ($tags): bool {
            return $tags->perPage() === 10
                && $tags->total() === 12
                && $tags->count() === 10;
        });
    }

    public function test_tag_dapat_dibuat_dengan_slug_unik_dan_slug_tidak_berubah_saat_diedit(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->post(route('admin.tag.store'), ['name' => 'AI ML'])
            ->assertRedirect(route('admin.tag.index'))
            ->assertSessionHas('status', 'Tag berhasil ditambahkan.');

        $this->actingAs($editor)->post(route('admin.tag.store'), ['name' => 'AI-ML']);

        $first = Tag::query()->where('name', 'AI ML')->firstOrFail();
        $second = Tag::query()->where('name', 'AI-ML')->firstOrFail();

        $this->assertSame('ai-ml', $first->slug);
        $this->assertSame('ai-ml-2', $second->slug);

        $this->actingAs($editor)
            ->put(route('admin.tag.update', $first), ['name' => 'Artificial Intelligence'])
            ->assertRedirect(route('admin.tag.index'))
            ->assertSessionHas('status', 'Tag berhasil diperbarui.');

        $first->refresh();

        $this->assertSame('Artificial Intelligence', $first->name);
        $this->assertSame('ai-ml', $first->slug);
    }

    public function test_validasi_tag_memakai_pesan_bahasa_indonesia(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->from(route('admin.tag.create'))
            ->post(route('admin.tag.store'), ['name' => ''])
            ->assertRedirect(route('admin.tag.create'))
            ->assertSessionHasErrors(['name' => 'Nama tag wajib diisi.']);

        $this->actingAs($editor)
            ->from(route('admin.tag.create'))
            ->post(route('admin.tag.store'), ['name' => str_repeat('A', 31)])
            ->assertSessionHasErrors(['name' => 'Nama tag maksimal 30 karakter.']);

        Tag::factory()->create(['name' => 'Web']);

        $this->actingAs($editor)
            ->from(route('admin.tag.create'))
            ->post(route('admin.tag.store'), ['name' => 'Web'])
            ->assertSessionHasErrors(['name' => 'Nama tag sudah digunakan.']);

        $this->assertDatabaseCount('tags', 1);
    }

    public function test_nama_tag_unik_tanpa_membedakan_kapital_dan_mengabaikan_dirinya_sendiri(): void
    {
        $editor = User::factory()->editor()->create();
        $web = Tag::factory()->create(['name' => 'Web']);
        $mobile = Tag::factory()->create(['name' => 'Mobile']);

        $this->actingAs($editor)
            ->from(route('admin.tag.create'))
            ->post(route('admin.tag.store'), ['name' => 'WEB'])
            ->assertRedirect(route('admin.tag.create'))
            ->assertSessionHasErrors(['name' => 'Nama tag sudah digunakan.']);

        $this->actingAs($editor)
            ->from(route('admin.tag.edit', $mobile))
            ->put(route('admin.tag.update', $mobile), ['name' => 'web'])
            ->assertSessionHasErrors(['name' => 'Nama tag sudah digunakan.']);

        $this->actingAs($editor)
            ->put(route('admin.tag.update', $web), ['name' => 'WEB'])
            ->assertRedirect(route('admin.tag.index'))
            ->assertSessionHasNoErrors();

        $this->assertSame('WEB', $web->fresh()->name);
        $this->assertDatabaseCount('tags', 2);
    }

    public function test_tag_dapat_dihapus_dengan_konfirmasi_dan_melepas_pivot_tanpa_menghapus_proyek(): void
    {
        $editor = User::factory()->editor()->create();
        $tag = Tag::factory()->create(['name' => 'Web']);
        $project = StudentProject::factory()->for($editor)->create();
        $project->tags()->attach($tag->id);

        $this->actingAs($editor)->get(route('admin.tag.index'))
            ->assertOk()
            ->assertSee('Yakin ingin menghapus tag ini?', false)
            ->assertSee(route('admin.tag.destroy', $tag), false);

        $this->actingAs($editor)
            ->delete(route('admin.tag.destroy', $tag))
            ->assertRedirect(route('admin.tag.index'))
            ->assertSessionHas('status', 'Tag berhasil dihapus.');

        $this->assertDatabaseMissing('tags', ['id' => $tag->id]);
        $this->assertDatabaseMissing('project_tag', [
            'student_project_id' => $project->id,
            'tag_id' => $tag->id,
        ]);
        $this->assertDatabaseHas('student_projects', ['id' => $project->id]);
    }

    public function test_halaman_tambah_dan_ubah_tag_ditampilkan(): void
    {
        $editor = User::factory()->editor()->create();
        $tag = Tag::factory()->create(['name' => 'Mobile']);

        $this->actingAs($editor)->get(route('admin.tag.create'))
            ->assertOk()
            ->assertSee('Tambah Tag');

        $this->actingAs($editor)->get(route('admin.tag.edit', $tag))
            ->assertOk()
            ->assertSee('Ubah Tag')
            ->assertSee('Mobile')
            ->assertSee('Simpan Perubahan');
    }
}
