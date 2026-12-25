<?php

namespace App\Http\Controllers;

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

        $tags = [
            ['id' => 1, 'name' => 'AI', 'slug' => 'ai'],
            ['id' => 2, 'name' => 'IoT', 'slug' => 'iot'],
            ['id' => 3, 'name' => 'Data', 'slug' => 'data'],
            ['id' => 4, 'name' => 'Web', 'slug' => 'web'],
            ['id' => 5, 'name' => 'Mobile', 'slug' => 'mobile'],
            ['id' => 6, 'name' => 'Game', 'slug' => 'game'],
        ];

        $projects = [
            [
                'id' => 1,
                'user_id' => 1,
                'title' => 'Pemantauan Lalu Lintas Cerdas',
                'slug' => 'pemantauan-lalu-lintas-cerdas',
                'student_name' => 'Raka Pratama',
                'student_nim' => '2301001',
                'year' => 2026,
                'description' => 'Sistem pemantauan lalu lintas berbasis visi komputer yang mengklasifikasikan kepadatan kendaraan secara langsung.',
                'image_path' => 'images/proyek-lalu-lintas.png',
                'repo_url' => 'https://github.com/institut-informatika/pemantauan-lalu-lintas-cerdas',
                'demo_url' => null,
                'status' => 'published',
                'published_at' => '2026-12-18',
                'tags' => [$tags[0], $tags[1]],
            ],
            [
                'id' => 2,
                'user_id' => 1,
                'title' => 'Deteksi Hama Lahan Padi',
                'slug' => 'deteksi-hama-lahan-padi',
                'student_name' => 'Siti Rahmawati',
                'student_nim' => '2301002',
                'year' => 2026,
                'description' => 'Alat deteksi hama tanaman padi dengan sensor lapangan dan model klasifikasi citra daun.',
                'image_path' => 'images/proyek-hama-padi.png',
                'repo_url' => 'https://github.com/institut-informatika/deteksi-hama-lahan-padi',
                'demo_url' => null,
                'status' => 'published',
                'published_at' => '2026-12-15',
                'tags' => [$tags[1], $tags[2]],
            ],
            [
                'id' => 3,
                'user_id' => 1,
                'title' => 'Penerjemah Bahasa Isyarat',
                'slug' => 'penerjemah-bahasa-isyarat',
                'student_name' => 'Nadia Kusuma',
                'student_nim' => '2301003',
                'year' => 2026,
                'description' => 'Aplikasi penerjemah bahasa isyarat dua arah menggunakan kamera ponsel dan model pengenalan gerakan.',
                'image_path' => 'images/proyek-bahasa-isyarat.png',
                'repo_url' => 'https://github.com/institut-informatika/penerjemah-bahasa-isyarat',
                'demo_url' => null,
                'status' => 'published',
                'published_at' => '2026-12-12',
                'tags' => [$tags[4], $tags[0]],
            ],
            [
                'id' => 4,
                'user_id' => 1,
                'title' => 'Sistem Penjadwalan Kuliah Otomatis',
                'slug' => 'sistem-penjadwalan-kuliah-otomatis',
                'student_name' => 'Dimas Santoso',
                'student_nim' => '2301004',
                'year' => 2026,
                'description' => 'Platform web penjadwalan mata kuliah otomatis yang mempertimbangkan benturan ruang dan dosen.',
                'image_path' => 'images/proyek-jadwal-kuliah.png',
                'repo_url' => 'https://github.com/institut-informatika/sistem-penjadwalan-kuliah-otomatis',
                'demo_url' => null,
                'status' => 'published',
                'published_at' => '2026-12-10',
                'tags' => [$tags[3]],
            ],
            [
                'id' => 5,
                'user_id' => 1,
                'title' => 'Aplikasi Bus Kampus Terpadu',
                'slug' => 'aplikasi-bus-kampus-terpadu',
                'student_name' => 'Bagas Nugroho',
                'student_nim' => '2301005',
                'year' => 2026,
                'description' => 'Aplikasi pelacakan bus kampus dengan jadwal real-time dan informasi rute terdekat.',
                'image_path' => 'images/proyek-bus-kampus.png',
                'repo_url' => 'https://github.com/institut-informatika/aplikasi-bus-kampus-terpadu',
                'demo_url' => null,
                'status' => 'published',
                'published_at' => '2026-12-08',
                'tags' => [$tags[4]],
            ],
            [
                'id' => 6,
                'user_id' => 1,
                'title' => 'Peta Risiko Banjir Berbasis Data',
                'slug' => 'peta-risiko-banjir-berbasis-data',
                'student_name' => 'Aulia Putri',
                'student_nim' => '2301006',
                'year' => 2026,
                'description' => 'Peta interaktif risiko banjir yang menggabungkan data curah hujan dan elevasi wilayah.',
                'image_path' => 'images/proyek-risiko-banjir.png',
                'repo_url' => 'https://github.com/institut-informatika/peta-risiko-banjir-berbasis-data',
                'demo_url' => null,
                'status' => 'published',
                'published_at' => '2026-12-05',
                'tags' => [$tags[2], $tags[3]],
            ],
        ];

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
