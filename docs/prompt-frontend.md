# Prompt Frontend untuk OpenCode

Jalankan **berurutan, satu prompt per langkah**. Sebelum mulai, pastikan `AGENTS.md`, `docs/`, dan `design/` ada di folder proyek. Setelah tiap prompt: cek di browser, baca penjelasan agen, lalu commit.

Di tahap ini data masih contoh (dummy). Database dikerjakan di tahap backend.

## F1. Baca dan rencanakan (tanpa kode)
```
Baca AGENTS.md, docs/PRD.md, dan semua isi folder design/.
Jangan menulis kode dulu. Buat daftar: halaman yang ada di design/, halaman di PRD yang
belum punya desain, warna dan font yang dipakai, komponen yang berulang,
dan rencana struktur view Blade. Tanyakan bila ada yang tidak jelas.
```

## F2. Fondasi dan layout
```
Siapkan Tailwind lewat Vite (cek dulu versi yang terpasang) dan pasang Alpine.js lewat npm.
Pindahkan warna dan font dari design/ ke konfigurasi tema. Jangan memakai Tailwind CDN.
Buat layout publik di resources/views/layouts/public.blade.php beserta komponen header
(menu hamburger dengan Alpine) dan footer sesuai design/.
Jangan kerjakan halaman lain dulu. Jelaskan file yang dibuat.
```

## F3. Beranda
```
Buat halaman beranda (route "/") sesuai design/: hero, sambutan, visi-misi, program studi,
fasilitas, proyek terbaru, berita terbaru, pengumuman.
Buat komponen Blade yang bisa dipakai ulang untuk kartu proyek, kartu berita, dan chip tag.
Data contoh disiapkan di controller, bukan ditulis berulang di view.
```

## F4. Galeri dan detail proyek
```
Buat /proyek dan /proyek/{slug} sesuai design/, memakai komponen kartu yang sudah ada
dan data contoh. Chip filter berupa tautan ?tag=slug dengan penanda chip aktif.
Sertakan keadaan kosong. Route harus bernama. Slug yang tidak ada menghasilkan 404.
```

## F5. Berita dan pengumuman
```
Buat /berita, /berita/{slug}, /pengumuman, dan /pengumuman/{slug} dengan data contoh.
Ikuti desain berita di design/; halaman pengumuman memakai gaya yang sama tanpa gambar.
```

## F6. Login dan kerangka admin (tampilan saja)
```
Buat tampilan /login dan layout admin (sidebar, drawer di mobile dengan Alpine) serta
dashboard sesuai design/. Belum ada autentikasi: itu tahap backend.
Tandai dengan komentar bahwa route admin belum dilindungi.
```

## F7. Uji tampilan
```
Periksa semua halaman untuk lebar 360px dan 1366px. Daftar dulu masalahnya (scroll
horizontal, teks terpotong, tombol terlalu kecil, gambar tanpa alt), baru perbaiki.
Jangan mengubah desain yang sudah sesuai.
```

## F8. Pemahaman
```
Jelaskan untuk mahasiswa semester 3: alur dari URL ke route, controller, lalu view;
cara kerja @extends atau komponen Blade; dan cara kerja x-data pada menu mobile.
Beri 5 pertanyaan demo beserta jawabannya dengan menunjuk file dan baris.
```

## Bila hasilnya salah
```
Pada halaman [nama] di lebar [ukuran], [yang terjadi]. Seharusnya [yang diharapkan]
seperti di design/[folder]. Jelaskan penyebabnya sebelum memperbaiki.
```
Simpan contoh kesalahan agen dan perbaikannya. Rubrik menilai ini saat demo.
