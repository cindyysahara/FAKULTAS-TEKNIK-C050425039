# Panduan Tahap 3 sampai 12

Simpan screenshot di docs/screenshots/.

## 3–4. Stitch
Buat proyek di stitch.withgoogle.com, jalankan docs/prompt-desain.md, revisi minimal dua kali.
Bukti: halaman proyek, semua halaman desain, daftar revisi.

## 5. API key
Buat di pengaturan Stitch. Screenshot dengan key disamarkan. Jangan simpan key di repositori.

## 6. MCP
Di Antigravity, buka pengaturan MCP dan tambahkan server Stitch sesuai dokumentasi resmi Stitch.
Minta: "Tampilkan daftar proyek Stitch saya", lalu "Ekspor semua layar ke folder design/".
Bukti: daftar proyek dan isi design/.

## 7. OpenCode dan Laravel (perlu PHP 8.3+, Composer, Node.js, MySQL)
    npm install -g opencode-ai
    opencode --version
    composer create-project laravel/laravel:^13.0 fakultas-teknik
    cd fakultas teknik
    git init
Salin AGENTS.md, docs/, dan design/ ke portal-ft. Atur DB_CONNECTION=mysql di .env, lalu:
    php artisan migrate
    npm install && npm run dev

## 8–9. Frontend dan backend
Jalankan docs/prompt-frontend.md lalu docs/prompt-backend.md. Commit setiap selesai satu prompt.
Bukti: screenshot desktop dan mobile, hasil php artisan test.

## 10. Supabase
Buat proyek, nonaktifkan Data API di pengaturan API. Screenshot dashboard dan status nonaktif.

## 11. PostgreSQL dan Storage
Ambil data koneksi dari tombol Connect (session pooler), set DB_CONNECTION=pgsql, lalu:
    php artisan migrate --seed
Buat bucket publik, aktifkan S3 access keys, lalu:
    composer require league/flysystem-aws-s3-v3
Prompt OpenCode: "Atur disk s3 untuk Supabase Storage dan pindahkan unggahan lama ke bucket."
Bukti: Table Editor, hasil migrate, gambar di bucket.

## 12. Vercel
Prompt OpenCode: "Siapkan deploy Laravel ini ke Vercel memakai runtime komunitas vercel-php versi PHP 8.3 atau lebih baru. Sertakan build aset Vite, log ke stderr, session dan cache di database, serta koneksi pooler Supabase."
Push ke GitHub, import di Vercel, isi Environment Variables (APP_KEY, APP_URL, DB_*, AWS_*), deploy.
Uji publik, login admin dan editor, CRUD, dan upload gambar.

## Pengumpulan
Laporan_UAS_WEB_NAMA_NIM.pdf, video 5–8 menit, link GitHub, URL Vercel. Akun admin uji dikirim terpisah.
