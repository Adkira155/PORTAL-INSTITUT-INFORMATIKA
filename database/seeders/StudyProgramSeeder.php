<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class StudyProgramSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            [
                'name' => 'Teknik Informatika',
                'level' => 'S1',
                'description' => 'Fokus pada rekayasa perangkat lunak, arsitektur sistem terdistribusi, dan keamanan jaringan.',
            ],
            [
                'name' => 'Sistem Informasi',
                'level' => 'S1',
                'description' => 'Mengintegrasikan tata kelola teknologi informasi, analitik proses bisnis, dan sistem perusahaan.',
            ],
            [
                'name' => 'Sains Data & Kecerdasan Buatan',
                'level' => 'S1',
                'description' => 'Mendalami pembelajaran mesin, pemrosesan bahasa alami, dan analitik data skala besar.',
            ],
        ];

        foreach ($programs as $program) {
            StudyProgram::query()->updateOrCreate(
                ['name' => $program['name']],
                [
                    'level' => $program['level'],
                    'description' => $program['description'],
                ]
            );
        }
    }
}
