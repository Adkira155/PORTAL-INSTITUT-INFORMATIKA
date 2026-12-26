<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_menyimpan_email_dalam_huruf_kecil(): void
    {
        config([
            'seed.admin.email' => 'Admin.Seed@Example.COM',
            'seed.admin.password' => 'rahasia123',
            'seed.editor.email' => 'Editor.Seed@Example.COM',
            'seed.editor.password' => 'rahasia123',
        ]);

        $this->seed(UserSeeder::class);

        $admin = User::query()->where('email', 'admin.seed@example.com')->firstOrFail();
        $editor = User::query()->where('email', 'editor.seed@example.com')->firstOrFail();

        $this->assertSame('admin', $admin->role);
        $this->assertTrue(Hash::check('rahasia123', $admin->password));
        $this->assertSame('editor', $editor->role);
        $this->assertTrue(Hash::check('rahasia123', $editor->password));
        $this->assertDatabaseCount('users', 2);
    }
}
