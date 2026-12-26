# Website Institut Informatika

Portal institusi dengan modul khusus **portofolio proyek mahasiswa bertag**.

UAS Praktik Web, Semester III Teknik Informatika. Dosen: Arifin Noor Asyikin.

| Nama | NIM | No. absen / project |
|---|---|---|
| Trista | C030325054 | 14 |

**Demo online: https://institut-informatika-14.vercel.app/


## Fitur

**Publik**
- Beranda: hero, sambutan, visi-misi, program studi, fasilitas, proyek, berita, pengumuman
- Galeri proyek dengan filter tag dan halaman detail
- Daftar dan detail berita serta pengumuman

**Admin**
- Login dan dashboard
- CRUD berita, pengumuman, portofolio proyek, dan tag
- CRUD pengguna, program studi, fasilitas, serta profil institut (khusus admin)

## Hak akses
| Modul | Admin | Editor |
|---|---|---|
| Berita, pengumuman, proyek, tag | Ya | Ya |
| Pengguna, program studi, fasilitas, profil | Ya | Tidak (403) |

## Teknologi
- Laravel 13 (PHP 8.3+), Blade
- Tailwind CSS 4, Alpine.js 3, Vite
- MySQL (lokal)
- Target online: PostgreSQL dan Storage di Supabase, hosting di Vercel

## Relasi data
```mermaid
erDiagram
    users ||--o{ news : menulis
    users ||--o{ announcements : menulis
    users ||--o{ student_projects : menginput
    student_projects ||--o{ project_tag : memiliki
    tags ||--o{ project_tag : dipakai
```
Tabel lain: `study_programs`, `facilities`, dan `site_profiles`.

## Menjalankan di lokal
Perlu PHP 8.3+, Composer, Node.js, dan MySQL (misalnya lewat Laragon).

```bash
git clone URL_REPOSITORI
cd NAMA_FOLDER
composer install
npm install
copy .env.example .env
php artisan key:generate
```

Buat database `uas_absen14`, lalu di `.env`:
- atur `DB_CONNECTION=mysql` beserta variabel `DB_` lainnya;
- atur `FILESYSTEM_DISK=public`;
- isi email dan password akun admin dan editor pada variabel yang tersedia di `.env.example`.

```bash
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

Buka http://127.0.0.1:8000. Login ada di `/login`.

## Pengujian
```bash
php artisan test
```
Test memakai SQLite di memori, sehingga data MySQL tidak tersentuh.

## Struktur penting
| Folder | Isi |
|---|---|
| `app/Http/Controllers` | Controller publik dan admin |
| `app/Http/Requests` | Validasi input |
| `resources/views` | Tampilan Blade |
| `database` | Migration, factory, seeder |
| `tests/Feature` | Feature test |
| `design` | Ekspor desain Google Stitch |
| `docs` | PRD, prompt, dan panduan |

## Alat bantu
Google Stitch (desain), Antigravity IDE (MCP Stitch), dan OpenCode (agen AI), sesuai ketentuan soal.

## Keamanan
`.env`, API key, dan password tidak disimpan di repositori. Akun admin uji dikirim terpisah.