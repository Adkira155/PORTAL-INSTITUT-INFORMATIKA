# Prompt Backend untuk OpenCode (Absen 14)

Jalankan setelah prompt frontend selesai, **satu per satu**. Setelah tiap prompt: uji, baca penjelasan agen, commit.
Sebelum mulai, buat database `uas_absen14` di Laragon dan atur `DB_CONNECTION=mysql` di `.env` (isi sendiri, jangan minta agen membacanya).

## B1. Migration, model, seeder
```
Baca AGENTS.md dan docs/PRD.md bagian 7 dan 8. Buat migration, model, relasi, factory, dan seeder
untuk users (kolom role), news, announcements, student_projects, tags, project_tag,
study_programs, facilities, dan site_profiles.
StudentProject dan Tag berelasi belongsToMany lewat project_tag (primary key gabungan, cascadeOnDelete).
Akun admin dan editor di seeder mengambil email dan password dari environment lewat file config,
dan seeder harus gagal dengan pesan jelas bila kosong. Tambahkan nama variabelnya ke .env.example
tanpa nilai. Migration harus jalan di MySQL dan PostgreSQL. Jelaskan setiap relasi.
```

## B2. Login dan role
```
Buat login dan logout manual (tanpa starter kit): validasi server, throttle 5 per menit,
regenerate session, pesan galat bahasa Indonesia. Semua route /admin memakai middleware auth.
Buat middleware role: /admin/pengguna, /admin/program-studi, /admin/fasilitas, dan /admin/profil
hanya untuk admin; editor mendapat 403. Sembunyikan juga menunya untuk editor.
Jelaskan beda autentikasi dan otorisasi memakai kode ini.
```

## B3. CRUD berita dan pengumuman
```
Buat CRUD admin berita dan pengumuman: resource controller, Form Request sesuai PRD bagian 8,
paginasi 10, slug unik (-2, -3) yang tidak berubah saat judul diedit, status draft/published,
unggah gambar berita lewat Storage memakai disk default, hapus file lama saat diganti atau dihapus,
konfirmasi sebelum hapus. Buat logika slug sekali saja agar bisa dipakai ulang.
```

## B4. Modul khusus: portofolio proyek dan tag
```
Buat CRUD tag dan CRUD student_projects sesuai PRD. Form proyek memilih 1 sampai 5 tag
(checkbox), disimpan dengan sync() di dalam transaksi database. Saat validasi gagal,
pilihan tag tetap tercentang. Gunakan eager loading di daftar.
Jelaskan attach, detach, dan sync, serta isi tabel project_tag setelah menyimpan contoh.
```

## B5. Modul admin lainnya
```
Buat CRUD pengguna, program studi, dan fasilitas, serta form ubah site_profiles (satu baris).
Admin tidak boleh menghapus akunnya sendiri. Pengguna yang masih punya konten tidak boleh dihapus.
Password kosong saat edit berarti tidak diubah.
```

## B6. Halaman publik dari database
```
Ganti semua data contoh di halaman publik dengan query Eloquent. Hanya status published;
draft harus 404. /proyek?tag=slug memfilter dengan whereHas, paginasi 9 dengan withQueryString().
Berita paginasi 6, pengumuman 10. Dashboard menampilkan jumlah asli. Cegah N+1.
```

## B7. Feature test
```
Buat feature test dengan RefreshDatabase, minimal:
1. editor mendapat 403 pada /admin/pengguna (GET dan POST);
2. tamu diarahkan ke /login saat membuka /admin;
3. editor bisa membuat proyek dengan 2 tag dan baris project_tag tersimpan;
4. filter ?tag= hanya menampilkan proyek bertag itu;
5. proyek draft menghasilkan 404 di publik;
6. dua judul sama menghasilkan slug berbeda;
7. validasi menolak proyek tanpa tag.
Pastikan test memakai database terpisah, bukan database MySQL saya. Jalankan php artisan test.
```

## B8. Pemahaman
```
Jelaskan alur lengkap "editor menambah proyek": route, middleware, Form Request, controller,
model, tabel. Beri 8 pertanyaan demo beserta jawaban dengan menunjuk file dan baris.
```
