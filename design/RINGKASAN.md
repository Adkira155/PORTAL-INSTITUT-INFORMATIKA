---
name: "Institut Informatika — Sistem Desain Akademik"
description: "Sistem desain modern, bersih, dan akademis untuk situs web publik Institut Informatika di Indonesia."
---

## Overview

Sistem desain **Institut Informatika** dirancang untuk mencerminkan identitas kampus teknologi terkemuka di Indonesia: modern, bersih, akademis, dan tidak ramai. Antarmuka mengutamakan keterbacaan tinggi, hierarki informasi yang tenang, ruang napas yang lega, serta aksesibilitas sentuh yang nyaman di desktop maupun perangkat seluler.

Gaya visual memadukan **Minimalism** dan **Corporate / Modern**: latar belakang terang yang bersih (`#F8FAFC`), kartu putih dengan sudut `12px` dan bayangan tipis, tipografi **Inter** yang presisi, serta aksen biru tua akademik (`#1E3A8A`) dan kuning amber (`#F59E0B`) yang digunakan secara terukur.

---

## Colors

Palet warna mempertahankan warna identitas yang ditetapkan: biru tua `#1E3A8A` sebagai warna utama, kuning amber `#F59E0B` sebagai aksen, latar `#F8FAFC`, dan teks `#0F172A`. Seluruh pasangan warna latar dan teks memenuhi rasio kontras minimum WCAG AA (4.5:1).

- **Biru Tua (`primary`, `#1E3A8A`):** Digunakan untuk tombol utama, tautan aktif, dan penekanan identitas kampus. Dipasangkan dengan teks putih (`on-primary`, `#FFFFFF`).
- **Kuning Amber (`accent`, `#F59E0B`):** Digunakan hemat untuk sorotan penting, lencana kategori, dan indikator aksen. Selalu dipasangkan dengan teks gelap (`on-accent`, `#0F172A`) agar kontras tetap tinggi.
- **Permukaan & Teks (`surface`, `#F8FAFC` / `surface-card`, `#FFFFFF`):** Latar halaman menggunakan `#F8FAFC` dengan kartu putih bersih `#FFFFFF` dan teks utama `#0F172A`.

```yaml
colors:
  primary: "#1E3A8A"
  primary-hover: "#05297A"
  on-primary: "#FFFFFF"
  primary-container: "#EFF0FF"
  on-primary-container: "#05297A"
  accent: "#F59E0B"
  on-accent: "#0F172A"
  accent-container: "#FFEEDE"
  on-accent-container: "#472A00"
  surface: "#F8FAFC"
  surface-card: "#FFFFFF"
  surface-subtle: "#EEF0FF"
  on-surface: "#0F172A"
  on-surface-muted: "#3F465C"
  outline: "#CBD5E1"
  outline-subtle: "#E2E8F0"
  success: "#15803D"
  on-success: "#FFFFFF"
  error: "#BA1A1A"
  on-error: "#FFFFFF"
```

---

## Typography

Seluruh antarmuka menggunakan keluarga huruf **Inter** untuk menjaga kesatuan visual, keterbacaan angka (`tabular-nums`), serta kejelasan teks antarmuka dalam bahasa Indonesia. Setiap ukuran judul di atas `32px` memiliki varian `-mobile` agar tetap proporsional pada layar kecil.

```yaml
typography:
  display-lg:
    fontFamily: "Inter"
    fontSize: 44px
    fontWeight: 700
    lineHeight: 52px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Inter"
    fontSize: 30px
    fontWeight: 700
    lineHeight: 38px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Inter"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 40px
    letterSpacing: -0.25px
  headline-md:
    fontFamily: "Inter"
    fontSize: 24px
    fontWeight: 600
    lineHeight: 32px
    letterSpacing: -0.2px
  title-lg:
    fontFamily: "Inter"
    fontSize: 20px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: 0px
  title-md:
    fontFamily: "Inter"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Inter"
    fontSize: 18px
    fontWeight: 400
    lineHeight: 28px
    letterSpacing: 0px
  body-md:
    fontFamily: "Inter"
    fontSize: 15px
    fontWeight: 400
    lineHeight: 24px
    letterSpacing: 0px
  body-sm:
    fontFamily: "Inter"
    fontSize: 13px
    fontWeight: 400
    lineHeight: 20px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Inter"
    fontSize: 15px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0px
  label-md:
    fontFamily: "Inter"
    fontSize: 13px
    fontWeight: 500
    lineHeight: 18px
    letterSpacing: 0.1px
  label-sm:
    fontFamily: "Inter"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.2px
```

---

## Layout & Spacing

Tata letak menggunakan **Fixed-Max-Width Grid** (maksimal `1200px` terpusat) pada layar desktop dengan 12 kolom dan celah `24px`, serta **Fluid Grid** satu kolom pada perangkat seluler dengan margin tepi `16px–24px`. Skala jarak berbasis kelipatan `4px` dan `8px`. Seluruh tombol dan elemen interaktif wajib memiliki tinggi sentuh minimal `44px`.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section-sm: 48px
  section-lg: 72px
  touch-min: 44px
```

---

## Elevation & Depth

Hierarki visual dibentuk melalui perbedaan warna permukaan (`#F8FAFC` untuk latar halaman dan `#FFFFFF` untuk kartu), garis tepi halus (`1px solid #E2E8F0`), serta bayangan tipis (`0 1px 3px rgba(15, 23, 42, 0.06), 0 4px 12px rgba(15, 23, 42, 0.04)`). Hindari bayangan tebal atau efek kaca buram yang berlebihan agar tampilan tetap tenang dan akademis.

---

## Shapes

Sudut membulat diterapkan secara konsisten: kartu menggunakan radius `12px` (`rounded-md`), tombol dan kolom input menggunakan `8px` (`rounded`), serta lencana kategori menggunakan `9999px` (`rounded-full`) atau `6px`.

```yaml
rounded:
  sm: 6px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  full: 9999px
```

---

## Motion & Micro-interaction

Transisi berlangsung cepat dan halus tanpa animasi dekoratif yang mengganggu fokus membaca. Perubahan warna atau elevasi pada tombol dan kartu menggunakan durasi `150ms`.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 220ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
```

---

## Voice & Content Strategy

- **Nada suara:** Akademis, modern, jelas, dan bersahabat. Gunakan kalimat aktif yang langsung pada inti informasi; hindari jargon berlebihan atau klaim hiperbolis.
- **Bahasa & Kapitalisasi:** Seluruh teks antarmuka dalam bahasa Indonesia. Gunakan *Title Case* untuk judul halaman, nama program studi, dan item menu utama (`Beranda`, `Profil`, `Galeri Proyek`, `Berita`, `Pengumuman`, `Masuk`). Gunakan *Sentence case* untuk paragraf dan deskripsi kartu.
- **Label Tombol:** Gunakan kata kerja yang jelas (`Jelajahi Program Studi`, `Lihat Semua Proyek`, `Baca Pengumuman`, `Masuk`).
- **Format Tanggal & Angka:** Gunakan format tanggal Indonesia (`24 Desember 2026`) dan angka dengan `tabular-nums`.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Typography** → `@components/typography.html` — `typography-display`, `typography-body`, `typography-label`
