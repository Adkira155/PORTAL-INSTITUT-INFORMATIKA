# Prompt Desain untuk Google Stitch

## Cara pakai
1. Proyek Stitch yang dipakai: `projects/16740998951636031594` (https://stitch.withgoogle.com).
2. Kirim **Prompt 0** lebih dulu, lalu Prompt 1 sampai 6 **satu per satu**.
3. Buat versi desktop, lalu minta versi mobile untuk halaman yang sama (lihat bagian akhir).
4. Screenshot setiap hasil **sebelum** direvisi. Ini bahan `docs/revisi-desain.md`.

## Prompt 0: arahan desain
```
Rancang website untuk "Institut Informatika", kampus teknologi di Indonesia.
Semua teks antarmuka dalam bahasa Indonesia.
Gaya: modern, bersih, akademis, tidak ramai.
Warna: biru tua #1E3A8A (utama), kuning amber #F59E0B (aksen), latar #F8FAFC, teks #0F172A.
Font: Inter. Sudut kartu 12px, bayangan tipis.
Pastikan kontras teks cukup dan tombol mudah disentuh (tinggi minimal 44px).
Header publik: logo teks, menu Beranda, Profil, Galeri Proyek, Berita, Pengumuman, tombol Masuk.
Di mobile menu menjadi tombol hamburger. Footer sederhana berisi alamat dan kontak contoh.
Gunakan header, footer, kartu, dan tombol yang sama di semua halaman.
```

## Prompt 1: beranda
```
Buat halaman Beranda desktop. Isi: hero berisi nama institut, satu kalimat tagline,
dan tombol "Lihat Proyek Mahasiswa"; bagian "Sambutan" (foto placeholder, nama pimpinan,
teks singkat); bagian "Visi dan Misi"; bagian "Program Studi" berupa 3 kartu;
bagian "Fasilitas" berupa 4 kartu bergambar; bagian "Proyek Terbaru" berupa 6 kartu
(gambar, judul, nama mahasiswa, chip tag); bagian "Berita Terbaru" 3 kartu;
bagian "Pengumuman" berupa daftar 3 baris dengan tanggal; lalu footer.
```

## Prompt 2: galeri proyek
```
Buat halaman "Galeri Proyek Mahasiswa". Di atas ada judul dan deretan chip filter tag:
Semua, Web, Mobile, AI, IoT, Data, Game. Chip aktif berwarna biru tua.
Di bawahnya grid kartu 3 kolom (gambar 16:9, judul, nama mahasiswa, tahun, chip tag),
9 kartu per halaman, dan paginasi. Sertakan contoh keadaan kosong:
"Belum ada proyek dengan tag ini".
```

## Prompt 3: detail proyek
```
Buat halaman Detail Proyek: tautan "Kembali ke Galeri", gambar besar, judul,
chip tag, panel info (nama mahasiswa, NIM, tahun), deskripsi beberapa paragraf,
tombol "Lihat Repositori" dan "Buka Demo".
```

## Prompt 4: daftar dan detail berita
```
Buat dua halaman. (1) Daftar Berita: kartu horizontal berisi gambar, judul, tanggal,
ringkasan, dengan paginasi 6 per halaman. (2) Detail Berita: judul, tanggal, penulis,
gambar utama, isi artikel dengan lebar baca nyaman (maksimal sekitar 70 karakter per baris).
```

## Prompt 5: login
```
Buat halaman Login: kartu di tengah layar berisi input Email, Kata Sandi,
tombol "Masuk", dan contoh pesan galat di bawah input. Tanpa tautan daftar akun.
```

## Prompt 6: dashboard admin
```
Buat Dashboard Admin dengan sidebar: Dashboard, Berita, Pengumuman,
Portofolio Proyek, Tag, Program Studi, Fasilitas,
Profil Institut, Pengguna, Keluar. Konten: 4 kartu statistik
(Proyek, Berita, Pengumuman, Tag) dan tabel "Proyek Terbaru" dengan kolom
Judul, Mahasiswa, Tag, Status, Aksi (Ubah, Hapus), serta tombol "Tambah Proyek".
Di mobile, sidebar menjadi drawer dan tabel bisa digeser horizontal di dalam kartunya.
```

## Versi mobile (ulangi per halaman)
```
Buat versi mobile lebar 360px dari halaman [NAMA HALAMAN] ini.
Satu kolom, tanpa scroll horizontal pada halaman, chip tag boleh turun baris.
```

## Ekspor
Simpan hasil akhir dengan nama berikut. Cara ekspor lewat MCP ada di panduan (tahap berikutnya).

```
design/
  beranda/           desktop.html, mobile.html, desktop.png, mobile.png
  galeri-proyek/
  detail-proyek/
  berita-daftar/
  berita-detail/
  login/
  dashboard-admin/
  DESIGN.md          (aturan warna, font, komponen, bila tersedia)
```
