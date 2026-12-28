---
name: "Fakultas Teknik Portal"
description: "Sistem desain modern, bersih, dan akademik untuk portal web resmi Fakultas Teknik dengan fokus pada keterbacaan, struktur teratur, dan aksen teknologi."
---

## Overview

Sistem desain **Fakultas Teknik Portal** dirancang untuk menghadirkan pengalaman web akademik yang modern, bersih, kredibel, dan mudah dinavigasi oleh mahasiswa, dosen, peneliti, serta mitra industri. Karakter visualnya memadukan wibawa institusi pendidikan tinggi dengan presisi rekayasa melalui kontras tegas antara warna navy gelap pada bagian struktural (navbar, hero, footer) dan latar belakang terang yang lapang untuk konten berita, profil, serta jadwal laboratorium.

## Colors

Palet warna menggunakan **Navy Gelap** (`#0B1426`) sebagai fondasi utama yang dipasangkan dengan teks **Putih Kebiruan** (`#E8F0FE`) di atas permukaan gelap. Untuk konten utama, latar belakang terang (`#F8FAFC`) menjaga keterbacaan maksimal. Aksen **Cyan Terang** (`#22D3EE`) menandai elemen teknologi, tautan interaktif di atas permukaan gelap, dan penanda aktif, sedangkan aksen **Kuning** (`#FACC15`) digunakan secara terukur untuk sorotan utama, lencana status penting, dan panggilan aksi (CTA) prioritas tinggi.

- **Warna Merek Utama:** `navy-gelap` (`#0B1426`), `putih-kebiruan` (`#E8F0FE`), `cyan-terang` (`#22D3EE`), `kuning` (`#FACC15`), dan `latar` (`#F8FAFC`).
- **Warna Status Fungsional:** Terpisah dari palet merek untuk menandakan status jadwal laboratorium (Terjadwal, Selesai, Batal) secara jelas dan aksesibel.

```yaml
colors:
  navy-gelap: "#0B1426"
  putih-kebiruan: "#E8F0FE"
  cyan-terang: "#22D3EE"
  on-cyan-terang: "#0B1426"
  kuning: "#FACC15"
  on-kuning: "#0B1426"
  latar: "#F8FAFC"
  success: "#15803D"
  on-success: "#FFFFFF"
  success-container: "#DCFCE7"
  on-success-container: "#14532D"
  info: "#0369A1"
  on-info: "#FFFFFF"
  info-container: "#E0F2FE"
  on-info-container: "#0C4A6E"
  warning: "#B45309"
  on-warning: "#FFFFFF"
  warning-container: "#FEF3C7"
  on-warning-container: "#78350F"
  light:
    primary: "#0B1426"
    on-primary: "#E8F0FE"
    primary-container: "#131B2E"
    on-primary-container: "#E8F0FE"
    secondary: "#006877"
    on-secondary: "#FFFFFF"
    secondary-container: "#D4F7FF"
    on-secondary-container: "#00363E"
    tertiary: "#735C00"
    on-tertiary: "#FFFFFF"
    tertiary-container: "#FFF0CA"
    on-tertiary-container: "#3C2F00"
    error: "#BA1A1A"
    on-error: "#FFFFFF"
    error-container: "#FFDAD6"
    on-error-container: "#93000A"
    background: "#F8FAFC"
    on-background: "#0B1426"
    surface: "#F8FAFC"
    surface-dim: "#E2E8F0"
    surface-bright: "#FFFFFF"
    surface-container-lowest: "#FFFFFF"
    surface-container-low: "#F1F5F9"
    surface-container: "#E2E8F0"
    surface-container-high: "#CBD5E1"
    surface-container-highest: "#94A3B8"
    on-surface: "#0B1426"
    surface-variant: "#E2E8F0"
    on-surface-variant: "#475569"
    outline: "#64748B"
    outline-variant: "#CBD5E1"
    inverse-surface: "#0B1426"
    inverse-on-surface: "#E8F0FE"
    inverse-primary: "#22D3EE"
    shadow: "#0B1426"
    scrim: "#0B1426"
```

## Typography

Seluruh antarmuka menggunakan keluarga huruf **Inter** untuk menjaga kejelasan geometris, keterbacaan angka pada tabel jadwal (`tabular-nums`), serta konsistensi antara judul akademik dan teks paragraf panjang. Skala tipografi menyediakan pasangan `-mobile` untuk seluruh judul di atas `32px` agar proporsional pada layar 360–390 px.

```yaml
typography:
  display-lg:
    fontFamily: "Inter"
    fontSize: 48px
    fontWeight: 700
    lineHeight: 56px
    letterSpacing: -0.75px
  display-lg-mobile:
    fontFamily: "Inter"
    fontSize: 30px
    fontWeight: 700
    lineHeight: 38px
    letterSpacing: -0.5px
  headline-lg:
    fontFamily: "Inter"
    fontSize: 36px
    fontWeight: 700
    lineHeight: 44px
    letterSpacing: -0.5px
  headline-lg-mobile:
    fontFamily: "Inter"
    fontSize: 24px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: -0.25px
  headline-md:
    fontFamily: "Inter"
    fontSize: 28px
    fontWeight: 600
    lineHeight: 36px
    letterSpacing: -0.25px
  headline-sm:
    fontFamily: "Inter"
    fontSize: 22px
    fontWeight: 600
    lineHeight: 30px
    letterSpacing: 0px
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
  title-sm:
    fontFamily: "Inter"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.1px
  body-lg:
    fontFamily: "Inter"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
    letterSpacing: 0px
  body-md:
    fontFamily: "Inter"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0px
  body-sm:
    fontFamily: "Inter"
    fontSize: 12px
    fontWeight: 400
    lineHeight: 18px
    letterSpacing: 0.1px
  label-lg:
    fontFamily: "Inter"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.1px
  label-md:
    fontFamily: "Inter"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.25px
  label-sm:
    fontFamily: "Inter"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 14px
    letterSpacing: 0.4px
```

## Layout & Spacing

Tata letak desktop menggunakan **Fixed-Max-Width Grid** (`1280px` konten di dalam viewport `1366px`) dengan 12 kolom dan celah `24px`, sedangkan tampilan mobile (`360px`–`390px`) menggunakan **Fluid Grid** 1 kolom dengan margin sisi `16px`. Skala spasi berbasis kelipatan `4px` dan `8px` menjaga ritme vertikal antarbagian tetap lega dan terstruktur.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section-sm: 40px
  section: 64px
  page-margin: 24px
```

## Elevation & Depth

Hierarki kedalaman mengandalkan **Tonal Layers** dan **Low-Contrast Outlines** (`outline-variant` `#CBD5E1`) tanpa bayangan berat. Kartu berada di permukaan putih bersih (`surface-container-lowest`) di atas latar `#F8FAFC` (`latar`), dengan garis tepi tipis `1px` untuk memisahkan elemen data tanpa menciptakan kebisingan visual.

## Shapes

Bahasa bentuk bersifat presisi dan terukur, mencerminkan karakter teknik. Sudut membulat sedang (`8px` untuk tombol/input, `12px` untuk kartu konten, `16px` untuk wadah fitur utama) memberikan kesan modern tanpa terasa terlalu kasual, sementara lencana status dan pil filter menggunakan radius penuh (`9999px`).

```yaml
rounded:
  sm: 4px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  xl: 24px
  full: 9999px
```

## Motion & Micro-interaction

Animasi bersifat cepat, fungsional, dan tidak mengganggu konsentrasi membaca. Perubahan status hover tombol atau tautan berlangsung seketika (`120ms`), sementara pembukaan menu mobile atau panel filter menggunakan kurva deselerasi halus (`220ms`). Sistem menghormati `prefers-reduced-motion` dan hanya menganimasikan `opacity`, `transform`, dan warna.

```yaml
motion:
  state-change:
    duration: 120ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 220ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 150ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

- **Nada Bahasa:** Formal-akademik namun tetap ramah, lugas, dan informatif dalam Bahasa Indonesia baku. Hindari istilah pemasaran berlebihan.
- **Kapitalisasi:** Gunakan *Title Case* untuk nama menu navigasi, judul program studi, dan nama laboratorium; gunakan *Sentence case* untuk kalimat pengantar, isi berita, dan deskripsi fasilitas.
- **Label Aksi:** Gunakan frasa kata kerja yang jelas tujuannya (contoh: `Lihat Jadwal Lab`, `Jelajahi Program Studi`, `Baca Selengkapnya`), bukan label generik seperti `Klik di sini` atau `OK`.
- **Format Tanggal & Angka:** Gunakan format tanggal Indonesia (`27 Desember 2026`), waktu 24 jam (`08.00–10.30 WIB`), dan kelas `tabular-nums` untuk seluruh kapasitas laboratorium serta jadwal.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Table** → `@components/table.html` — `table-standard`, `table-interactive`, `table-selectable`
