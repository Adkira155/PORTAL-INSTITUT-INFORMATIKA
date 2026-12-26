<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $facilities = [
            [
                'name' => 'Laboratorium AI & Komputasi',
                'description' => 'Stasiun kerja GPU khusus untuk pelatihan model dan riset visi komputer.',
                'image_path' => 'images/fasilitas-lab-ai.png',
            ],
            [
                'name' => 'Perpustakaan Digital',
                'description' => 'Akses jurnal ilmiah internasional dan ruang baca tenang berkecepatan tinggi.',
                'image_path' => 'images/fasilitas-perpustakaan.png',
            ],
            [
                'name' => 'Inkubator Startup',
                'description' => 'Ruang kerja kolaboratif untuk pengembangan produk digital lintas tim.',
                'image_path' => 'images/fasilitas-inkubator.png',
            ],
            [
                'name' => 'Pusat Data & Jaringan',
                'description' => 'Infrastruktur praktikum komputasi awan dan simulasi keamanan siber.',
                'image_path' => 'images/fasilitas-pusat-data.png',
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::query()->updateOrCreate(
                ['name' => $facility['name']],
                [
                    'description' => $facility['description'],
                    'image_path' => $facility['image_path'],
                ]
            );
        }
    }
}
