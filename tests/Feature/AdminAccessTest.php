<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    private const ADMIN_ONLY_URLS = [
        '/admin/pengguna',
        '/admin/program-studi',
        '/admin/fasilitas',
        '/admin/profil',
    ];

    public function test_tamu_diarahkan_ke_login_dari_semua_route_admin(): void
    {
        foreach (['/admin', ...self::ADMIN_ONLY_URLS] as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
    }

    public function test_admin_dapat_membuka_semua_halaman_admin(): void
    {
        $admin = User::factory()->admin()->create();

        foreach (['/admin', ...self::ADMIN_ONLY_URLS] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_editor_dapat_membuka_dashboard_tetapi_ditolak_di_halaman_khusus_admin(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->get('/admin')->assertOk();

        foreach (self::ADMIN_ONLY_URLS as $url) {
            $this->actingAs($editor)->get($url)->assertForbidden();
        }
    }

    public function test_menu_khusus_admin_disembunyikan_untuk_editor(): void
    {
        $editor = User::factory()->editor()->create();

        $response = $this->actingAs($editor)->get('/admin');

        $response->assertOk();
        $response->assertSee(route('admin.dashboard'), false);
        $response->assertDontSee(route('admin.pengguna.index'), false);
        $response->assertDontSee(route('admin.program-studi.index'), false);
        $response->assertDontSee(route('admin.fasilitas.index'), false);
        $response->assertDontSee(route('admin.profil.edit'), false);
    }

    public function test_menu_khusus_admin_tampil_untuk_admin(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get('/admin');

        $response->assertOk();
        $response->assertSee(route('admin.pengguna.index'), false);
        $response->assertSee(route('admin.program-studi.index'), false);
        $response->assertSee(route('admin.fasilitas.index'), false);
        $response->assertSee(route('admin.profil.edit'), false);
    }
}
