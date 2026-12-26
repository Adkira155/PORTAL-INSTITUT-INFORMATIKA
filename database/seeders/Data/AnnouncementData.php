<?php

namespace Database\Seeders\Data;

class AnnouncementData
{
    public static function all(): array
    {
        return [
            [
                'id' => 1,
                'user_id' => 1,
                'title' => 'Pembukaan Pendaftaran Mahasiswa Baru Gelombang I Tahun Akademik 2027/2028',
                'slug' => 'pembukaan-pendaftaran-mahasiswa-baru-gelombang-i-2027-2028',
                'content' => "Pendaftaran mahasiswa baru gelombang I tahun akademik 2027/2028 dibuka mulai 24 Desember 2026 melalui portal penerimaan mahasiswa baru Institut Informatika.\n\nCalon mahasiswa dapat memilih program studi Teknik Informatika, Sistem Informasi, atau Sains Data & Kecerdasan Buatan. Pastikan seluruh dokumen persyaratan diunggah sebelum batas akhir gelombang I pada 31 Januari 2027.",
                'status' => 'published',
                'published_at' => '2026-12-24',
                'is_important' => true,
            ],
            [
                'id' => 2,
                'user_id' => 1,
                'title' => 'Jadwal Ujian Akhir Semester Gasal 2026/2027 dan Unduh Kartu Ujian',
                'slug' => 'jadwal-ujian-akhir-semester-gasal-2026-2027',
                'content' => "Jadwal Ujian Akhir Semester Gasal 2026/2027 dapat dilihat pada portal akademik. Mahasiswa diimbau mengunduh kartu ujian sebelum ujian pertama dimulai.\n\nUjian dilaksanakan mulai 11 Januari 2027 sesuai jadwal masing-masing mata kuliah. Mahasiswa wajib membawa kartu ujian dan kartu tanda mahasiswa selama ujian berlangsung.",
                'status' => 'published',
                'published_at' => '2026-12-18',
                'is_important' => false,
            ],
            [
                'id' => 3,
                'user_id' => 1,
                'title' => 'Batas Akhir Pengumpulan Proposal Tugas Akhir Semester Genap',
                'slug' => 'batas-akhir-pengumpulan-proposal-tugas-akhir-semester-genap',
                'content' => "Pengumpulan proposal tugas akhir semester genap paling lambat 10 Desember 2026 melalui dosen pembimbing masing-masing.\n\nProposal yang telah disetujui pembimbing agar diunggah ke portal akademik dalam format PDF. Keterlambatan pengumpulan akan memengaruhi jadwal seminar proposal.",
                'status' => 'published',
                'published_at' => '2026-12-10',
                'is_important' => false,
            ],
            [
                'id' => 4,
                'user_id' => 1,
                'title' => 'Pengisian Kuesioner Evaluasi Pembelajaran Semester Gasal',
                'slug' => 'pengisian-kuesioner-evaluasi-pembelajaran-semester-gasal',
                'content' => "Seluruh mahasiswa diimbau mengisi kuesioner evaluasi pembelajaran semester gasal melalui portal akademik paling lambat 9 Januari 2027.\n\nMasukan yang diberikan bersifat anonim dan digunakan untuk meningkatkan kualitas penyelenggaraan perkuliahan. Pengisian kuesioner menjadi salah satu syarat melihat nilai akhir semester.",
                'status' => 'published',
                'published_at' => '2026-12-05',
                'is_important' => true,
            ],
            [
                'id' => 5,
                'user_id' => 1,
                'title' => 'Libur Akademik dan Jadwal Layanan Administrasi Akhir Tahun',
                'slug' => 'libur-akademik-dan-jadwal-layanan-administrasi-akhir-tahun',
                'content' => "Kegiatan akademik dan layanan administrasi kampus diliburkan mulai 31 Desember 2026 hingga 1 Januari 2027 dalam rangka akhir tahun.\n\nLayanan administrasi kembali dibuka pada 2 Januari 2027 dengan jam operasional pukul 08.00 sampai 15.00 WIB. Layanan daring melalui portal akademik tetap dapat diakses selama masa libur.",
                'status' => 'published',
                'published_at' => '2026-12-01',
                'is_important' => false,
            ],
            [
                'id' => 6,
                'user_id' => 1,
                'title' => 'Pendaftaran Kegiatan Praktikum Semester Genap 2026/2027',
                'slug' => 'pendaftaran-kegiatan-praktikum-semester-genap-2026-2027',
                'content' => "Pendaftaran kegiatan praktikum semester genap 2026/2027 dibuka mulai 5 Januari 2027 melalui portal akademik.\n\nMahasiswa diharapkan memeriksa prasyarat mata kuliah praktikum sebelum mendaftar. Jadwal pembagian kelompok dan laboratorium akan diumumkan setelah masa pendaftaran ditutup.",
                'status' => 'published',
                'published_at' => '2026-11-24',
                'is_important' => false,
            ],
            [
                'id' => 7,
                'user_id' => 1,
                'title' => 'Pembukaan Pendaftaran Beasiswa Prestasi Mahasiswa',
                'slug' => 'pembukaan-pendaftaran-beasiswa-prestasi-mahasiswa',
                'content' => "Pendaftaran Beasiswa Prestasi Mahasiswa tahun akademik 2026/2027 dibuka mulai 1 Desember 2026 hingga 20 Desember 2026.\n\nPendaftar wajib melampirkan transkrip nilai, sertifikat prestasi, dan surat rekomendasi dari program studi. Seleksi dilakukan berdasarkan prestasi akademik dan nonakademik.",
                'status' => 'published',
                'published_at' => '2026-11-18',
                'is_important' => false,
            ],
            [
                'id' => 8,
                'user_id' => 1,
                'title' => 'Jadwal Wisuda Periode I Tahun 2027',
                'slug' => 'jadwal-wisuda-periode-i-tahun-2027',
                'content' => "Wisuda Periode I Tahun 2027 akan dilaksanakan pada 20 Februari 2027 di Auditorium Utama Institut Informatika.\n\nCalon wisudawan diimbau menyelesaikan seluruh administrasi dan verifikasi berkas paling lambat 31 Januari 2027. Informasi teknis gladi resik akan disampaikan melalui portal akademik.",
                'status' => 'published',
                'published_at' => '2026-11-11',
                'is_important' => false,
            ],
            [
                'id' => 9,
                'user_id' => 1,
                'title' => 'Pemeliharaan Sistem Portal Akademik',
                'slug' => 'pemeliharaan-sistem-portal-akademik',
                'content' => "Portal akademik akan menjalani pemeliharaan sistem pada 15 November 2026 pukul 22.00 sampai 23 November 2026 pukul 06.00 WIB.\n\nSelama masa pemeliharaan, mahasiswa dan dosen tidak dapat mengakses layanan portal akademik. Kami mohon maaf atas ketidaknyamanan yang timbul dan terima kasih atas perhatiannya.",
                'status' => 'published',
                'published_at' => '2026-11-04',
                'is_important' => true,
            ],
            [
                'id' => 10,
                'user_id' => 1,
                'title' => 'Pendaftaran Seminar Proposal Tugas Akhir',
                'slug' => 'pendaftaran-seminar-proposal-tugas-akhir',
                'content' => "Pendaftaran seminar proposal tugas akhir semester gasal dibuka mulai 20 Oktober 2026 melalui dosen pembimbing.\n\nMahasiswa wajib telah menyelesaikan minimal 120 satuan kredit semester dan memperoleh persetujuan proposal dari dosen pembimbing sebelum mendaftar. Jadwal seminar akan diumumkan secara bertahap.",
                'status' => 'published',
                'published_at' => '2026-10-28',
                'is_important' => false,
            ],
            [
                'id' => 11,
                'user_id' => 1,
                'title' => 'Penerimaan Anggota Baru Organisasi Kemahasiswaan',
                'slug' => 'penerimaan-anggota-baru-organisasi-kemahasiswaan',
                'content' => "Penerimaan anggota baru organisasi kemahasiswaan tingkat program studi dan institut dibuka mulai 14 Oktober 2026 hingga 25 Oktober 2026.\n\nMahasiswa dapat mendaftar melalui tautan yang tersedia di papan informasi kemahasiswaan. Kegiatan seleksi dan wawancara akan dilaksanakan pada pekan berikutnya.",
                'status' => 'published',
                'published_at' => '2026-10-21',
                'is_important' => false,
            ],
            [
                'id' => 12,
                'user_id' => 1,
                'title' => 'Perubahan Jam Layanan Perpustakaan Selama Ujian Akhir',
                'slug' => 'perubahan-jam-layanan-perpustakaan-selama-ujian-akhir',
                'content' => "Selama periode ujian akhir semester, Perpustakaan Digital memperpanjang jam layanan hingga pukul 21.00 WIB pada hari kerja.\n\nLayanan pada hari Sabtu dibuka pukul 09.00 sampai 15.00 WIB, sedangkan hari Minggu dan hari libur nasional tetap tutup. Ruang diskusi dapat dipesan melalui meja layanan perpustakaan.",
                'status' => 'published',
                'published_at' => '2026-10-14',
                'is_important' => false,
            ],
        ];
    }

    public static function published(): array
    {
        return array_values(array_filter(
            self::all(),
            fn (array $announcement) => $announcement['status'] === 'published'
        ));
    }

    public static function findPublishedBySlug(string $slug): ?array
    {
        foreach (self::published() as $announcement) {
            if ($announcement['slug'] === $slug) {
                return $announcement;
            }
        }

        return null;
    }
}
