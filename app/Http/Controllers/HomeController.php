<?php

namespace App\Http\Controllers;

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

        $news = [
            [
                'id' => 1,
                'user_id' => 1,
                'title' => 'Simposium Nasional Kecerdasan Buatan 2026',
                'slug' => 'simposium-nasional-kecerdasan-buatan-2026',
                'excerpt' => 'Forum peneliti membahas penerapan model bahasa lokal dan tata kelola data sektor publik.',
                'content' => 'Institut Informatika menyelenggarakan Simposium Nasional Kecerdasan Buatan 2026 yang mempertemukan peneliti, dosen, dan praktisi industri untuk membahas penerapan model bahasa lokal serta tata kelola data sektor publik.',
                'image_path' => 'images/berita-simposium.png',
                'status' => 'published',
                'published_at' => '2026-12-20',
            ],
            [
                'id' => 2,
                'user_id' => 1,
                'title' => 'Tim Mahasiswa Raih Juara I Keamanan Siber',
                'slug' => 'tim-mahasiswa-raih-juara-i-keamanan-siber',
                'excerpt' => 'Tiga mahasiswa Teknik Informatika menjuarai kompetisi pertahanan jaringan tingkat nasional.',
                'content' => 'Tiga mahasiswa Teknik Informatika berhasil meraih juara pertama pada kompetisi pertahanan jaringan tingkat nasional setelah melalui babak penyisihan dan final selama tiga hari.',
                'image_path' => 'images/fasilitas-pusat-data.png',
                'status' => 'published',
                'published_at' => '2026-12-14',
            ],
            [
                'id' => 3,
                'user_id' => 1,
                'title' => 'Peresmian Inkubator Teknologi Bersama Mitra',
                'slug' => 'peresmian-inkubator-teknologi-bersama-mitra',
                'excerpt' => 'Fasilitas baru mendampingi tim tugas akhir untuk menguji prototipe langsung ke pengguna.',
                'content' => 'Fasilitas inkubator teknologi baru diresmikan bersama mitra industri untuk mendampingi tim tugas akhir menguji prototipe langsung kepada pengguna dan calon mitra.',
                'image_path' => 'images/fasilitas-inkubator.png',
                'status' => 'published',
                'published_at' => '2026-12-08',
            ],
        ];

        $announcements = [
            [
                'id' => 1,
                'user_id' => 1,
                'title' => 'Pembukaan Pendaftaran Mahasiswa Baru Gelombang I Tahun Akademik 2027/2028',
                'slug' => 'pembukaan-pendaftaran-mahasiswa-baru-gelombang-i-2027-2028',
                'content' => 'Pendaftaran mahasiswa baru gelombang I tahun akademik 2027/2028 dibuka mulai 24 Desember 2026 melalui portal penerimaan mahasiswa baru Institut Informatika.',
                'status' => 'published',
                'published_at' => '2026-12-24',
                'is_important' => true,
            ],
            [
                'id' => 2,
                'user_id' => 1,
                'title' => 'Jadwal Ujian Akhir Semester Gasal 2026/2027 dan Unduh Kartu Ujian',
                'slug' => 'jadwal-ujian-akhir-semester-gasal-2026-2027',
                'content' => 'Jadwal Ujian Akhir Semester Gasal 2026/2027 dapat dilihat pada portal akademik. Mahasiswa diimbau mengunduh kartu ujian sebelum ujian pertama dimulai.',
                'status' => 'published',
                'published_at' => '2026-12-18',
                'is_important' => false,
            ],
            [
                'id' => 3,
                'user_id' => 1,
                'title' => 'Batas Akhir Pengumpulan Proposal Tugas Akhir Semester Genap',
                'slug' => 'batas-akhir-pengumpulan-proposal-tugas-akhir-semester-genap',
                'content' => 'Pengumpulan proposal tugas akhir semester genap paling lambat 10 Desember 2026 melalui dosen pembimbing masing-masing.',
                'status' => 'published',
                'published_at' => '2026-12-10',
                'is_important' => false,
            ],
        ];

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
