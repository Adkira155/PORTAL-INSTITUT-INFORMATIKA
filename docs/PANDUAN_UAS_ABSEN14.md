# Panduan UAS Web Absen 14: Institut Informatika

Informasi alat dicek pada 26 Desember 2026. Menu di dashboard bisa berbeda; ikuti yang tampil.

## 1. Persiapan
Perlu: Laragon (PHP 8.3+, Composer, MySQL), Node.js LTS, Git, Antigravity IDE, akun Google, GitHub, Supabase, Vercel.
```
php -v
composer -V
node -v
git --version
```
Di `php.ini` Laragon aktifkan: `pdo_mysql`, `pdo_pgsql`, `pgsql`, `pdo_sqlite`, `fileinfo`.

## 2. Stitch (tugas 3-5)
1. Jalankan `prompt-desain.md`, revisi minimal 2 kali, catat di `revisi-desain.md`.
2. Halaman: beranda, galeri, detail proyek, berita daftar dan detail, login, dashboard. Versi desktop dan mobile.
3. API key: foto profil > Stitch settings > API key > Create key. Simpan di luar folder proyek.

## 3. MCP dan ekspor (tugas 6)
Isi `C:\Users\NAMAMU\.gemini\config\mcp_config.json`:
```json
{ "mcpServers": { "stitch": {
  "serverUrl": "https://stitch.googleapis.com/mcp",
  "headers": { "X-Goog-Api-Key": "KEY_KAMU" } } } }
```
Restart Antigravity, lalu minta: "Tampilkan daftar proyek Stitch saya."
Proyekmu: `projects/16740998951636031594`.
Bila unduhan lewat MCP gagal: di web Stitch pilih semua screen > Export > .zip, ekstrak ke `design/`.
Catat kendala ini di laporan dan tanyakan ke dosen apakah diterima.

## 4. Laravel 13 dan OpenCode (tugas 7)
```
cd C:\laragon\www
composer create-project laravel/laravel uas-web-absen14 "^13.0"
npm install -g @opencode/cli
opencode --version
```
Salin `AGENTS.md`, `docs/`, `design/` ke proyek, lalu:
```
cd uas-web-absen14
npm install
git init
git add .
git status
git commit -m "Awal proyek"
```
`.env` tidak boleh muncul di `git status`. Buat repositori GitHub, lalu jalankan perintah push yang ditampilkan GitHub.

## 5. Frontend (tugas 8)
Terminal 1: `npm run dev`. Terminal 2: `php artisan serve`. Terminal 3: `opencode`, `/connect`, lalu F1-F8.

## 6. Backend (tugas 9)
Buat database `uas_absen14`, atur `.env`, jalankan B1-B8.
```
php artisan migrate --seed
php artisan storage:link
php artisan test
```

## 7. Supabase (tugas 10)
1. Buat proyek (region Singapore). Simpan password database di tempat aman.
2. Matikan Data API di pengaturan proyek (bagian Data API). Screenshot.
3. Klik **Connect** > **Session pooler** (port 5432). Cara ini mendukung jaringan IPv4.
4. Storage: buat bucket **public** bernama `uploads`.
5. Di pengaturan Storage bagian S3, buat access key. Catat endpoint dan region.

## 8. PostgreSQL dan Storage (tugas 11)
Jalankan D1 dan D2. Buat file `.env.production` (sudah diabaikan Git bawaan Laravel, tetap cek `git status`):
```
APP_ENV=production
APP_KEY=
DB_CONNECTION=pgsql
DB_URL=
DB_SSLMODE=require
FILESYSTEM_DISK=s3
AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_DEFAULT_REGION=
AWS_BUCKET=uploads
AWS_ENDPOINT=
AWS_URL=https://REF.supabase.co/storage/v1/object/public/uploads
AWS_USE_PATH_STYLE_ENDPOINT=true
ADMIN_EMAIL=
ADMIN_PASSWORD=
EDITOR_EMAIL=
EDITOR_PASSWORD=
```
Sesuaikan nama variabel akun dengan `.env.example` hasil B1. Isi `APP_KEY` dari `php artisan key:generate --show`.
```
php artisan config:clear
php artisan migrate --seed --env=production
```
Cek tabel di Table Editor. Data yang kamu ketik manual di MySQL tidak ikut pindah, hanya isi seeder.
Unggah ulang gambar lewat admin online.

## 9. Vercel (tugas 12)
1. Jalankan D3 dan D4, commit, push.
2. Di Vercel: Add New > Project > impor repositori.
3. Isi Environment Variables: semua isi `.env.production` kecuali akun seeder, ditambah
   `APP_DEBUG=false`, `APP_URL=https://domainmu.vercel.app`, `SESSION_DRIVER=database`,
   `CACHE_STORE=database`, `LOG_CHANNEL=stderr`.
4. Deploy, lalu redeploy setiap kali environment variable diubah.
5. Uji: halaman publik, filter tag, login admin dan editor, editor 403, unggah gambar, redeploy dan cek gambar masih ada.

**Belum pasti:** aku belum memastikan batasan container di paket gratis Vercel. Bila ditolak, alternatifnya runtime komunitas `vercel-php` (bukan dukungan resmi Vercel).

## Bukti screenshot
| Tugas | Bukti |
|---|---|
| 1-2 | `PRD.md`, `AGENTS.md`, `prompt-desain.md` |
| 3 | Halaman proyek Stitch |
| 4 | Semua halaman, sebelum dan sesudah revisi |
| 5 | API key disamarkan |
| 6 | Daftar proyek lewat MCP, isi `design/` |
| 7 | `opencode --version`, repositori Git |
| 8 | Berkas prompt, tampilan 360 px dan 1366 px |
| 9 | Berkas prompt, hasil `php artisan test` |
| 10 | Dashboard Supabase, Data API nonaktif |
| 11 | Table Editor, hasil `migrate --seed`, bucket Storage |
| 12 | URL Vercel, tautan GitHub (akun uji dikirim terpisah) |

## Video (5-8 menit, unlisted/public)
| Menit | Isi |
|---|---|
| 0:00-0:30 | Nama, NIM, absen, project |
| 0:30-1:00 | PRD dan relasi data |
| 1:00-2:30 | Halaman publik, filter tag, mobile |
| 2:30-4:30 | Admin: CRUD proyek dan tag, unggah gambar, editor 403 |
| 4:30-6:00 | Penjelasan kode, hasil test |
| 6:00-7:00 | Supabase, Vercel, satu kesalahan agen dan perbaikannya |

Jangan menampilkan `.env`, key, atau password saat merekam.

## Pertanyaan demo
| Pertanyaan | Pokok jawaban |
|---|---|
| Kenapa perlu `project_tag`? | Satu proyek banyak tag, satu tag banyak proyek |
| Apa fungsi `sync()`? | Menyamakan isi pivot dengan tag yang dipilih |
| Bagaimana editor ditolak? | Middleware cek role di server, balas 403 |
| Apa itu slug? | Teks URL unik yang dibuat dari judul |
| Apa itu N+1 dan solusinya? | Query berulang per baris; pakai `with()` |
| Validasi di mana? | Form Request di server |
| Kenapa gambar di Supabase Storage? | File di container Vercel tidak permanen |
| Fungsi CSRF? | Mencegah form dikirim dari situs lain |

## Troubleshooting
| Gejala | Periksa |
|---|---|
| `could not find driver` | Ekstensi `pdo_pgsql` / `pdo_mysql` |
| Gagal konek Supabase | Pakai session pooler; username `postgres.REF`; password |
| Tampilan online tanpa CSS | `npm run build` di Dockerfile, trust proxies, `APP_URL` |
| Error 500 online | Vercel Logs, `APP_KEY`, variabel database |
| 419 saat login | `APP_URL`, tabel sessions, cookie |
| Gambar tidak tampil | Bucket public, `AWS_URL` |
| `php artisan serve` gagal | Versi PHP, port dipakai |

## Checklist akhir
- [ ] 12 tugas punya bukti
- [ ] Test lulus; editor 403
- [ ] 360 px dan 1366 px rapi
- [ ] Data API nonaktif; gambar di Storage
- [ ] Tidak ada rahasia di GitHub
- [ ] `libraries.txt` dan diagram relasi ada
- [ ] `Laporan_UAS_WEB_NAMA_NIM.pdf`, video, tautan GitHub, URL Vercel
- [ ] Akun admin uji dikirim terpisah
