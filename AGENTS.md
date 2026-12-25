# AGENTS.md

Aturan untuk agen AI (OpenCode, Antigravity) di proyek ini. Baca `docs/PRD.md` sebelum mengerjakan apa pun. Bila ada yang bertentangan atau belum jelas, **tanyakan dulu**.

## Proyek
Website Institut Informatika dengan fitur dasar portal (hero, sambutan, berita, pengumuman, visi-misi, program studi, fasilitas, footer) dan modul khusus portofolio proyek mahasiswa bertag. Pemilik proyek adalah mahasiswa semester 3 yang harus bisa menjelaskan seluruh kode saat demo.

## Stack
- Laravel 13, PHP 8.3+
- Blade, Tailwind CSS (lewat Vite), Alpine.js
- Lokal: MySQL (Laragon, Windows). Online: PostgreSQL Supabase, Supabase Storage, Vercel
- Jangan menambah React, Vue, Livewire, Inertia, atau paket lain tanpa persetujuan

## Struktur
- `design/`: hasil ekspor Stitch (acuan tampilan, jangan diubah)
- `docs/`: PRD dan prompt
- `resources/views/layouts`, `components`, `public`, `admin`, `auth`
- `app/Http/Controllers` dan `app/Http/Controllers/Admin`
- `app/Http/Requests`: semua validasi input konten

## Aturan kode
- Ikuti konvensi Laravel: resource controller, Form Request, Eloquent, route bernama.
- Nama tabel, kolom, dan class berbahasa Inggris. Teks antarmuka dan pesan validasi berbahasa Indonesia.
- Query harus portabel antara MySQL dan PostgreSQL: hindari `DB::raw` dan fungsi khusus MySQL. Pencarian teks tidak boleh bergantung pada huruf besar/kecil bawaan MySQL.
- Unggahan file selalu lewat facade `Storage` dengan disk dari konfigurasi, bukan path lokal yang ditulis langsung.
- Gunakan eager loading (`with`) untuk mencegah N+1.
- Peran disimpan di `users.role`. Lindungi route dengan middleware di server.

## Keamanan
- Jangan membaca, menampilkan, atau meng-commit `.env`, API key, token, atau password.
- `.env.example` hanya berisi nama variabel dengan nilai kosong atau contoh palsu.
- Jangan menulis password asli di seeder; ambil dari variabel environment.
- Gunakan `{{ }}`, bukan `{!! !!}`, untuk data dari pengguna.
- Jangan menjalankan `migrate:fresh`, `db:wipe`, atau perintah penghapus lain tanpa izin.

## Tampilan
- Mobile-first. Wajib rapi di 360 px dan 1366 px.
- Setiap input punya label; setiap gambar punya `alt`.

## Cara kerja
1. Kerjakan **satu tahap** dari prompt, jangan melompat ke tahap berikutnya.
2. Sebelum menulis kode, sebutkan rencana dan daftar file yang akan diubah.
3. Setelah selesai, jelaskan dalam bahasa Indonesia sederhana: fungsi tiap file, alur request, dan 3 pertanyaan yang mungkin ditanyakan dosen beserta jawabannya.
4. Sebutkan perintah untuk menguji hasilnya.
5. Jangan commit atau push tanpa diminta.

## Perintah umum
```
php artisan serve
npm run dev
php artisan migrate
php artisan test
```
