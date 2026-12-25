<?php

namespace App\Http\Controllers;

use App\Data\AnnouncementData;
use App\Data\NewsData;
use App\Data\ProjectData;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $siteProfile = [
            'hero_title' => 'Institut Informatika',
            'hero_tagline' => 'Mencetak talenta teknologi yang unggul dalam rekayasa perangkat lunak, kecerdasan buatan, dan inovasi digital bagi Indonesia.',
            'welcome_name' => 'Prof. Dr. Hendra Wijaya, M.Kom.',
            'welcome_message' => 'Selamat datang di Institut Informatika. Kami berkomitmen menghadirkan pendidikan komputasi yang memadukan landasan teori yang kuat dengan praktik rekayasa nyata, agar setiap lulusan mampu menjawab tantangan transformasi digital secara beretika dan berdampak.',
            'vision' => 'Menjadi perguruan tinggi teknologi informasi rujukan di Indonesia yang unggul dalam riset terapan, inovasi perangkat lunak, dan pengembangan kecerdasan buatan pada tahun 2035.',
            'mission' => "Menyelenggarakan pendidikan informatika berbasis proyek dan standar industri global.\nMengembangkan riset komputasi terapan yang memecahkan persoalan masyarakat Indonesia.\nMembangun ekosistem kolaborasi antara mahasiswa, dosen, dan mitra teknologi nasional.",
            'hero_image_path' => 'images/hero-kampus.png',
            'welcome_position' => 'Rektor Institut Informatika',
            'welcome_image_path' => 'images/sambutan-rektor.png',
        ];

        $studyPrograms = [
            [
                'id' => 1,
                'name' => 'Teknik Informatika',
                'level' => 'S1',
                'accreditation' => 'Akreditasi Unggul',
                'description' => 'Fokus pada rekayasa perangkat lunak, arsitektur sistem terdistribusi, dan keamanan jaringan.',
            ],
            [
                'id' => 2,
                'name' => 'Sistem Informasi',
                'level' => 'S1',
                'accreditation' => 'Akreditasi Unggul',
                'description' => 'Mengintegrasikan tata kelola teknologi informasi, analitik proses bisnis, dan sistem perusahaan.',
            ],
            [
                'id' => 3,
                'name' => 'Sains Data & Kecerdasan Buatan',
                'level' => 'S1',
                'accreditation' => 'Akreditasi Baik Sekali',
                'description' => 'Mendalami pembelajaran mesin, pemrosesan bahasa alami, dan analitik data skala besar.',
            ],
        ];

        $facilities = [
            [
                'id' => 1,
                'name' => 'Laboratorium AI & Komputasi',
                'description' => 'Stasiun kerja GPU khusus untuk pelatihan model dan riset visi komputer.',
                'image_path' => 'images/fasilitas-lab-ai.png',
            ],
            [
                'id' => 2,
                'name' => 'Perpustakaan Digital',
                'description' => 'Akses jurnal ilmiah internasional dan ruang baca tenang berkecepatan tinggi.',
                'image_path' => 'images/fasilitas-perpustakaan.png',
            ],
            [
                'id' => 3,
                'name' => 'Inkubator Startup',
                'description' => 'Ruang kerja kolaboratif untuk pengembangan produk digital lintas tim.',
                'image_path' => 'images/fasilitas-inkubator.png',
            ],
            [
                'id' => 4,
                'name' => 'Pusat Data & Jaringan',
                'description' => 'Infrastruktur praktikum komputasi awan dan simulasi keamanan siber.',
                'image_path' => 'images/fasilitas-pusat-data.png',
            ],
        ];

        $projects = array_slice(ProjectData::published(), 0, 6);
        $news = array_slice(NewsData::published(), 0, 3);
        $announcements = array_slice(AnnouncementData::published(), 0, 3);

        return view('public.home', [
            'siteProfile' => $siteProfile,
            'studyPrograms' => $studyPrograms,
            'facilities' => $facilities,
            'projects' => $projects,
            'news' => $news,
            'announcements' => $announcements,
        ]);
    }
}
