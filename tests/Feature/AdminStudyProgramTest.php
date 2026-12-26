<?php

namespace Tests\Feature;

use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminStudyProgramTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_diarahkan_ke_login_dari_kelola_program_studi(): void
    {
        $program = StudyProgram::factory()->create();

        $this->get(route('admin.program-studi.index'))->assertRedirect(route('login'));
        $this->get(route('admin.program-studi.create'))->assertRedirect(route('login'));
        $this->post(route('admin.program-studi.store'), [])->assertRedirect(route('login'));
        $this->put(route('admin.program-studi.update', $program), [])->assertRedirect(route('login'));
        $this->delete(route('admin.program-studi.destroy', $program))->assertRedirect(route('login'));
    }

    public function test_editor_mendapat_403_di_semua_route_program_studi(): void
    {
        $editor = User::factory()->editor()->create();
        $program = StudyProgram::factory()->create(['name' => 'Sistem Informasi']);

        $this->actingAs($editor)->get(route('admin.program-studi.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.program-studi.create'))->assertForbidden();
        $this->actingAs($editor)->post(route('admin.program-studi.store'), [
            'name' => 'Teknik Komputer',
            'level' => 'D4',
            'description' => 'Program studi baru.',
        ])->assertForbidden();
        $this->actingAs($editor)->get(route('admin.program-studi.edit', $program))->assertForbidden();
        $this->actingAs($editor)->put(route('admin.program-studi.update', $program), [
            'name' => 'Sistem Informasi Diubah',
            'level' => 'S1',
            'description' => 'Deskripsi diubah.',
        ])->assertForbidden();
        $this->actingAs($editor)->delete(route('admin.program-studi.destroy', $program))->assertForbidden();

        $this->assertDatabaseHas('study_programs', ['id' => $program->id, 'name' => 'Sistem Informasi']);
    }

    public function test_admin_melihat_daftar_program_studi_dengan_paginasi_sepuluh(): void
    {
        $admin = User::factory()->admin()->create();
        StudyProgram::factory()->count(12)->create();

        $response = $this->actingAs($admin)->get(route('admin.program-studi.index'));

        $response->assertOk();
        $response->assertSee('Kelola Program Studi');
        $response->assertSee('Tambah Program Studi');
        $response->assertSee('Menampilkan 1–10 dari 12 program studi');
        $response->assertViewHas('programs', function ($programs): bool {
            return $programs->perPage() === 10
                && $programs->total() === 12
                && $programs->count() === 10;
        });
    }

    public function test_admin_dapat_menambah_mengubah_dan_menghapus_program_studi(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.program-studi.store'), [
                'name' => 'Teknik Komputer',
                'level' => 'D4',
                'description' => 'Fokus pada sistem tertanam dan jaringan komputer.',
            ])
            ->assertRedirect(route('admin.program-studi.index'))
            ->assertSessionHas('status', 'Program studi berhasil ditambahkan.');

        $program = StudyProgram::query()->where('name', 'Teknik Komputer')->firstOrFail();

        $this->assertSame('D4', $program->level);

        $this->actingAs($admin)
            ->put(route('admin.program-studi.update', $program), [
                'name' => 'Teknik Komputer Terapan',
                'level' => 'S1',
                'description' => 'Deskripsi yang sudah diperbarui.',
            ])
            ->assertRedirect(route('admin.program-studi.index'))
            ->assertSessionHas('status', 'Program studi berhasil diperbarui.');

        $program->refresh();

        $this->assertSame('Teknik Komputer Terapan', $program->name);
        $this->assertSame('S1', $program->level);
        $this->assertSame('Deskripsi yang sudah diperbarui.', $program->description);

        $this->actingAs($admin)->get(route('admin.program-studi.index'))
            ->assertOk()
            ->assertSee('Yakin ingin menghapus program studi ini?', false)
            ->assertSee(route('admin.program-studi.destroy', $program), false);

        $this->actingAs($admin)
            ->delete(route('admin.program-studi.destroy', $program))
            ->assertRedirect(route('admin.program-studi.index'))
            ->assertSessionHas('status', 'Program studi berhasil dihapus.');

        $this->assertDatabaseMissing('study_programs', ['id' => $program->id]);
    }

    public function test_validasi_program_studi_memakai_pesan_bahasa_indonesia(): void
    {
        $admin = User::factory()->admin()->create();
        $existing = StudyProgram::factory()->create(['name' => 'Teknik Informatika']);

        $this->actingAs($admin)
            ->from(route('admin.program-studi.create'))
            ->post(route('admin.program-studi.store'), [
                'name' => '',
                'level' => '',
                'description' => '',
            ])
            ->assertRedirect(route('admin.program-studi.create'))
            ->assertSessionHasErrors([
                'name' => 'Nama program studi wajib diisi.',
                'level' => 'Jenjang wajib dipilih.',
                'description' => 'Deskripsi wajib diisi.',
            ]);

        $this->actingAs($admin)
            ->from(route('admin.program-studi.create'))
            ->post(route('admin.program-studi.store'), [
                'name' => str_repeat('A', 101),
                'level' => 'S3',
                'description' => 'Deskripsi valid.',
            ])
            ->assertSessionHasErrors([
                'name' => 'Nama program studi maksimal 100 karakter.',
                'level' => 'Jenjang harus D3, D4, S1, atau S2.',
            ]);

        $this->actingAs($admin)
            ->from(route('admin.program-studi.create'))
            ->post(route('admin.program-studi.store'), [
                'name' => 'Teknik Informatika',
                'level' => 'S1',
                'description' => 'Deskripsi valid.',
            ])
            ->assertSessionHasErrors(['name' => 'Nama program studi sudah digunakan.']);

        $this->actingAs($admin)
            ->put(route('admin.program-studi.update', $existing), [
                'name' => 'Teknik Informatika',
                'level' => 'S1',
                'description' => 'Mengubah deskripsi tanpa mengganti nama sendiri.',
            ])
            ->assertRedirect(route('admin.program-studi.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('study_programs', 1);
    }

    public function test_nama_program_studi_unik_tanpa_membedakan_kapital_dan_mengabaikan_dirinya_sendiri(): void
    {
        $admin = User::factory()->admin()->create();
        $ti = StudyProgram::factory()->create(['name' => 'Teknik Informatika']);
        $si = StudyProgram::factory()->create(['name' => 'Sistem Informasi']);

        $this->actingAs($admin)
            ->from(route('admin.program-studi.create'))
            ->post(route('admin.program-studi.store'), [
                'name' => 'TEKNIK INFORMATIKA',
                'level' => 'S1',
                'description' => 'Deskripsi program studi.',
            ])
            ->assertRedirect(route('admin.program-studi.create'))
            ->assertSessionHasErrors(['name' => 'Nama program studi sudah digunakan.']);

        $this->actingAs($admin)
            ->from(route('admin.program-studi.edit', $si))
            ->put(route('admin.program-studi.update', $si), [
                'name' => 'teknik informatika',
                'level' => 'S1',
                'description' => 'Deskripsi program studi.',
            ])
            ->assertSessionHasErrors(['name' => 'Nama program studi sudah digunakan.']);

        $this->actingAs($admin)
            ->put(route('admin.program-studi.update', $ti), [
                'name' => 'TEKNIK INFORMATIKA',
                'level' => 'S1',
                'description' => 'Deskripsi program studi.',
            ])
            ->assertRedirect(route('admin.program-studi.index'))
            ->assertSessionHasNoErrors();

        $this->assertSame('TEKNIK INFORMATIKA', $ti->fresh()->name);
        $this->assertDatabaseCount('study_programs', 2);
    }

    public function test_halaman_tambah_dan_ubah_program_studi_ditampilkan(): void
    {
        $admin = User::factory()->admin()->create();
        $program = StudyProgram::factory()->create(['name' => 'Sains Data']);

        $this->actingAs($admin)->get(route('admin.program-studi.create'))
            ->assertOk()
            ->assertSee('Tambah Program Studi');

        $this->actingAs($admin)->get(route('admin.program-studi.edit', $program))
            ->assertOk()
            ->assertSee('Ubah Program Studi')
            ->assertSee('Sains Data')
            ->assertSee('Simpan Perubahan');
    }
}
