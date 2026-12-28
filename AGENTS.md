# AGENTS.md

## Proyek
Portal Fakultas Teknik dengan modul Direktori Laboratorium dan Jadwal Pinjam (tampil saja).
Sumber kebenaran: `docs/PRD.md`. Jika instruksi bertentangan atau tidak jelas, tanyakan dulu.

## Stack
Laravel 13, PHP 8.3+, Blade, Tailwind CSS, Alpine.js, MySQL (lokal), PostgreSQL Supabase dan Vercel (online).
Jangan menambah React, Vue, Livewire, atau paket admin panel.

## Konvensi
- Teks antarmuka berbahasa Indonesia. Nama kode, tabel, dan kolom berbahasa Inggris.
- Controller publik di `App\Http\Controllers`, admin di `App\Http\Controllers\Admin`.
- Validasi memakai Form Request. Hak akses memakai middleware atau Policy.
- Query harus jalan di MySQL dan PostgreSQL. Hindari SQL khusus satu database.
- Unggahan memakai facade `Storage` dengan disk dari konfigurasi.
- Gunakan komponen dan layout Blade agar tidak ada kode berulang.

## Desain
Acuan ada di folder `design/`. Mobile first, wajib rapi di 360 px dan 1366 px.

## Cara kerja
1. Kerjakan satu tugas kecil, lalu jelaskan file yang diubah dan alasannya.
2. Jalankan `php artisan test` setelah mengubah backend.
3. Buat commit per fitur.

## Larangan
- Jangan commit `.env`, API key, atau password.
- Jangan menjalankan `migrate:fresh` pada database online tanpa persetujuan.
- Jangan membuat form pengajuan pinjam lab (di luar PRD).