# PRD: Website Institut Informatika

UAS Pemrograman Web, project nomor 14 (absen 14). Versi 1.0, 24 Desember 2026. Deadline: 29 Desember 2026 (Edlink).

> Sudah dicocokkan dengan berkas soal `Soal_UAS_WEB_3C_TI.docx`.

## 1. Tujuan
Website resmi Institut Informatika yang menampilkan berita, pengumuman, dan **portofolio proyek mahasiswa dengan tag**, dilengkapi panel admin untuk mengelola konten.

## 2. Teknologi
Laravel 13 (PHP 8.3+), Blade, Tailwind CSS, Alpine.js. MySQL di lokal; PostgreSQL (Supabase), Supabase Storage, dan Vercel untuk online.

## 3. Pengguna
| Peran | Keterangan |
|---|---|
| Pengunjung | Melihat konten terbit tanpa login |
| Editor | Mengelola berita, pengumuman, portofolio proyek, dan tag |
| Admin | Semua modul, termasuk manajemen pengguna |

Tidak ada registrasi publik. Akun dibuat oleh admin atau seeder.

## 4. Fitur publik
| Kode | Halaman | URL | Isi |
|---|---|---|---|
| P1 | Beranda | `/` | Hero, sambutan, visi-misi, program studi, fasilitas, 6 proyek terbaru, 3 berita terbaru, 3 pengumuman terbaru, footer |
| P2 | Galeri proyek | `/proyek` | Kartu proyek, filter `?tag=slug-tag`, paginasi 9 |
| P3 | Detail proyek | `/proyek/{slug}` | Gambar, deskripsi, nama mahasiswa, NIM, tahun, tag, tautan repo/demo |
| P4 | Daftar berita | `/berita` | Paginasi 6 |
| P5 | Detail berita | `/berita/{slug}` | Judul, tanggal, penulis, gambar, isi |
| P6 | Pengumuman | `/pengumuman`, `/pengumuman/{slug}` | Daftar (paginasi 10) dan detail |

Hanya konten berstatus `published` yang tampil. Konten `draft` menghasilkan 404.

## 5. Fitur admin
| Kode | Fitur |
|---|---|
| A1 | Login dan logout (`/login`), dibatasi 5 percobaan per menit |
| A2 | Dashboard: jumlah proyek, berita, pengumuman, tag |
| A3 | CRUD berita |
| A4 | CRUD pengumuman |
| A5 | CRUD portofolio proyek, termasuk unggah gambar dan pilih banyak tag |
| A6 | CRUD tag |
| A7 | CRUD pengguna (khusus admin) |
| A8 | CRUD program studi (khusus admin) |
| A9 | CRUD fasilitas, termasuk unggah gambar (khusus admin) |
| A10 | Ubah profil institut: hero, sambutan, visi, misi (khusus admin) |

Semua daftar admin memakai paginasi 10. Hapus data selalu meminta konfirmasi.

## 6. Hak akses
| Modul | Pengunjung | Editor | Admin |
|---|---|---|---|
| Halaman publik | Ya | Ya | Ya |
| Dashboard | Ke login | Ya | Ya |
| Berita, pengumuman | Ke login | Ya | Ya |
| Portofolio proyek, tag | Ke login | Ya | Ya |
| Manajemen pengguna | Ke login | **403** | Ya |
| Program studi, fasilitas, profil institut | Ke login | **403** | Ya |

Pembatasan dilakukan di server (middleware), bukan hanya menyembunyikan menu. Admin tidak boleh menghapus akunnya sendiri.

## 7. Data
Relasi utama: `student_projects` **banyak-ke-banyak** `tags` lewat `project_tag`.

| Tabel | Kolom |
|---|---|
| users | id, name, email (unik), password, role (`admin`/`editor`), timestamps |
| news | id, user_id (FK), title, slug (unik), excerpt, content, image_path, status, published_at, timestamps |
| announcements | id, user_id (FK), title, slug (unik), content, status, published_at, timestamps |
| student_projects | id, user_id (FK), title, slug (unik), student_name, student_nim, year, description, image_path, repo_url, demo_url, status, published_at, timestamps |
| tags | id, name (unik), slug (unik), timestamps |
| project_tag | student_project_id (FK), tag_id (FK); primary key gabungan |

| study_programs | id, name (unik), level (`D3`/`D4`/`S1`/`S2`), description, timestamps |
| facilities | id, name, description, image_path, timestamps |
| site_profiles | id, hero_title, hero_tagline, welcome_name, welcome_message, vision, mission, timestamps (hanya satu baris) |

Menghapus proyek atau tag ikut menghapus baris pivotnya (`cascadeOnDelete`). Pengguna yang masih memiliki konten tidak boleh dihapus.

## 8. Aturan validasi (di server)
| Data | Field | Aturan |
|---|---|---|
| Login | email, password | wajib; email berformat benar |
| Pengguna | name | wajib, maks 100 |
| | email | wajib, email, unik (kecuali dirinya), maks 150 |
| | password | wajib saat tambah, opsional saat ubah, min 8, dikonfirmasi |
| | role | wajib, `admin` atau `editor` |
| Berita | title | wajib, maks 150 |
| | excerpt | wajib, maks 255 |
| | content | wajib, min 20 |
| | image | opsional, jpg/jpeg/png/webp, maks 2 MB |
| | status | wajib, `draft` atau `published` |
| Pengumuman | title, content, status | sama seperti berita |
| Proyek | title | wajib, maks 150 |
| | student_name | wajib, maks 100 |
| | student_nim | wajib, maks 20, huruf/angka/titik/strip |
| | year | wajib, bilangan bulat, 2000 sampai tahun berjalan |
| | description | wajib, min 20 |
| | image | wajib saat tambah, jpg/jpeg/png/webp, maks 2 MB |
| | repo_url, demo_url | opsional, URL http/https, maks 255 |
| | tags | wajib, array, minimal 1, maksimal 5, tiap id harus ada di `tags` |
| | status | wajib, `draft` atau `published` |
| Tag | name | wajib, maks 30, unik |

| Data | Field | Aturan |
|---|---|---|
| Program studi | name | wajib, maks 100, unik |
| | level | wajib, `D3`, `D4`, `S1`, atau `S2` |
| | description | wajib |
| Fasilitas | name | wajib, maks 100 |
| | description | wajib |
| | image | opsional, jpg/jpeg/png/webp, maks 2 MB |
| Profil | hero_title, welcome_name | wajib, maks 150 |
| | hero_tagline | wajib, maks 255 |
| | welcome_message, vision, mission | wajib |

**Slug:** dibuat otomatis dari judul/nama. Bila sudah dipakai, diberi akhiran `-2`, `-3`, dan seterusnya. Slug tidak berubah saat judul diedit agar tautan lama tetap hidup.

## 9. Kebutuhan nonfungsional
- Rapi di lebar 360 px dan 1366 px, tanpa scroll horizontal.
- Proteksi CSRF, password di-hash, output di-escape dengan `{{ }}`.
- `.env`, API key, dan password tidak pernah di-commit.
- Akun admin uji dikirim terpisah, tidak ditulis di repositori.

## 10. Di luar cakupan
Registrasi publik, komentar, reset password lewat email, editor teks kaya, multibahasa.

## 11. Kriteria selesai
- [ ] Semua fitur P1 sampai P6 dan A1 sampai A10 berjalan di lokal dan online.
- [ ] Editor mendapat 403 di `/admin/pengguna`.
- [ ] Filter tag benar dan tetap terbawa saat pindah halaman.
- [ ] Slug unik; konten draft tidak bisa diakses publik.
- [ ] Minimal 5 feature test lulus.
- [ ] Tampilan lolos cek di 360 px dan 1366 px.
- [ ] Gambar tetap ada setelah redeploy (tersimpan di Supabase Storage).
- [ ] Data API Supabase nonaktif.
- [ ] Tidak ada rahasia di riwayat Git.
- [ ] `libraries.txt` dan diagram relasi data tersedia di repositori.
- [ ] Folder `docs/` berisi PRD, prompt, dan tangkapan layar.
- [ ] Laporan `Laporan_UAS_WEB_NAMA_NIM.pdf`, video YouTube 5 sampai 8 menit (unlisted/public), dan tautan GitHub dikumpulkan di Edlink.
