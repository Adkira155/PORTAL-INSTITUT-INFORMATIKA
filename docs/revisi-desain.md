# Revisi Desain Stitch

> **Penting:** baris di bawah adalah **contoh rencana revisi**, belum terjadi. Setelah melihat hasil Stitch, pertahankan hanya yang benar-benar kamu lakukan, sesuaikan dengan masalah nyata, lalu isi hasilnya. Minimal 2 revisi.

## Tabel revisi
| No | Halaman | Masalah yang ditemukan | Perubahan yang diminta | Hasil | Screenshot sebelum / sesudah | Status |
|---|---|---|---|---|---|---|
| 1 | Galeri proyek | (contoh) Chip filter aktif kurang terlihat dan memakan tempat di mobile | Chip aktif solid; chip turun baris | [isi] | `rev1-sebelum.png` / `rev1-sesudah.png` | [isi] |
| 2 | Dashboard admin | (contoh) Tabel terpotong di 360 px | Tabel digeser di dalam kartu; sidebar jadi drawer | [isi] | `rev2-sebelum.png` / `rev2-sesudah.png` | [isi] |
| 3 | Detail proyek | (contoh, cadangan) Info mahasiswa tenggelam di bawah deskripsi | Panel info di samping (desktop) dan di atas deskripsi (mobile) | [isi] | `rev3-sebelum.png` / `rev3-sesudah.png` | [isi] |

## Prompt revisi

### Revisi 1
```
Pada halaman Galeri Proyek, buat chip tag yang aktif berlatar solid #1E3A8A dengan teks putih,
chip tidak aktif hanya bergaris tepi. Di lebar 360px chip turun ke baris berikutnya,
tinggi minimal 44px. Jangan ubah bagian lain.
```

### Revisi 2
```
Pada Dashboard Admin versi mobile 360px, ubah sidebar menjadi drawer yang dibuka lewat
tombol hamburger. Tabel "Proyek Terbaru" harus bisa digeser horizontal di dalam kartunya
tanpa membuat halaman ikut bergeser. Pertahankan warna dan font.
```

### Revisi 3
```
Pada Detail Proyek, pindahkan info nama mahasiswa, NIM, tahun, dan tag ke panel
di kanan untuk desktop. Di mobile, panel tampil di atas deskripsi. Jangan ubah header dan footer.
```

## Format prompt bila masalahmu berbeda
```
Pada halaman [nama], [masalah yang terlihat]. Ubah menjadi [hasil yang diinginkan].
Berlaku untuk lebar [360px / desktop]. Jangan ubah [bagian yang sudah baik].
```
