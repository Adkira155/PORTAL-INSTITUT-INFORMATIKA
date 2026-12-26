<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use RuntimeException;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedAccount('admin');
        $this->seedAccount('editor');
    }

    private function seedAccount(string $role): void
    {
        $emailVariable = strtoupper($role).'_EMAIL';
        $passwordVariable = strtoupper($role).'_PASSWORD';
        $email = Str::lower(trim((string) config("seed.{$role}.email")));
        $password = (string) config("seed.{$role}.password");

        if ($email === '' || $password === '') {
            throw new RuntimeException(
                "Akun {$role} tidak dapat dibuat: isi {$emailVariable} dan {$passwordVariable} di .env terlebih dahulu."
            );
        }

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException(
                "Akun {$role} gagal dibuat: nilai {$emailVariable} bukan alamat email yang valid."
            );
        }

        if (strlen($password) < 8) {
            throw new RuntimeException(
                "Akun {$role} gagal dibuat: nilai {$passwordVariable} minimal 8 karakter."
            );
        }

        User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => (string) config("seed.{$role}.name"),
                'password' => $password,
                'role' => $role,
            ]
        );
    }
}
