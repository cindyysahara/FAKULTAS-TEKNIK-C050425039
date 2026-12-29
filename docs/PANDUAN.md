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
Catatan: seeder mewajibkan SEED_ADMIN_PASSWORD dan SEED_EDITOR_PASSWORD diisi di `.env` sebelum perintah di atas dijalankan.

Buat bucket **publik** di Supabase Storage, aktifkan S3 access keys (Storage > Settings > S3 Connection), lalu pastikan `league/flysystem-aws-s3-v3` terpasang (sudah ada di `composer.json`). Contoh konfigurasi `.env` untuk Supabase Storage:
    FILESYSTEM_DISK=s3
    AWS_ACCESS_KEY_ID=<access-key-id-dari-supabase>
    AWS_SECRET_ACCESS_KEY=<secret-access-key-dari-supabase>
    AWS_DEFAULT_REGION=<region-proyek-contoh-ap-northeast-1>
    AWS_BUCKET=<nama-bucket-publik>
    AWS_ENDPOINT=https://<project-ref>.storage.supabase.co/storage/v1/s3
    AWS_URL=https://<project-ref>.supabase.co/storage/v1/object/public/<nama-bucket>
    AWS_USE_PATH_STYLE_ENDPOINT=true
`AWS_ENDPOINT` dipakai untuk API S3 (upload/hapus) sedangkan `AWS_URL` dipakai untuk URL publik gambar di browser — keduanya berbeda dan wajib diisi. `AWS_USE_PATH_STYLE_ENDPOINT` harus `true` untuk Supabase Storage. Jangan jalankan `storage:link` di produksi karena gambar tidak disimpan di filesystem lokal kontainer.
Bukti: Table Editor, hasil migrate, gambar di bucket.

## 12. Vercel
Aplikasi memakai `Dockerfile.vercel` (FrankenPHP PHP 8.4 + build Vite) yang dirujuk oleh `vercel.json` dan `APP_TIMEZONE=Asia/Jakarta` sudah diset di image.

Push ke GitHub, import di Vercel (Framework Preset: Other / Container), lalu isi Environment Variables (berlaku untuk Production, dan Preview bila dipakai):
- `APP_NAME="Portal Fakultas Teknik"`
- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_KEY=<hasil-php-artisan-key:generate--show>`
- `APP_URL=https://<nama-proyek>.vercel.app` (HTTPS)
- `APP_TIMEZONE=Asia/Jakarta`
- `DB_CONNECTION=pgsql`, `DB_HOST=<host-session-pooler-supabase>`, `DB_PORT=5432`, `DB_DATABASE=postgres`, `DB_USERNAME=<user-pooler>`, `DB_PASSWORD=<password-db>`, `DB_SSLMODE=require`
- `SESSION_DRIVER=database`, `CACHE_STORE=database`, `QUEUE_CONNECTION=sync`
- `LOG_CHANNEL=stderr` (wajib agar error Laravel tampil di Runtime Logs Vercel, bukan tertulis ke file `storage/logs/laravel.log` di kontainer yang hilang saat redeploy)
- `FILESYSTEM_DISK=s3` dan variabel `AWS_BUCKET`, `AWS_DEFAULT_REGION`, `AWS_ENDPOINT`, `AWS_URL`, `AWS_USE_PATH_STYLE_ENDPOINT` pada bagian 11 (nilai sama persis dengan yang sudah diuji lokal).
- Kredensial S3 di Vercel **wajib** memakai nama `S3_ACCESS_KEY_ID`, `S3_SECRET_ACCESS_KEY` (dan opsional `S3_DEFAULT_REGION`), bukan `AWS_ACCESS_KEY_ID`/`AWS_SECRET_ACCESS_KEY`. Alasannya: runtime Vercel Functions mengelola dan menimpa `AWS_ACCESS_KEY_ID`/`AWS_SECRET_ACCESS_KEY` di environment proses dengan nilai internal Vercel yang tidak berisi kredensial S3 kita (terdokumentasi di Vercel Docs > Environment Variables > Reserved environment variables), sehingga AWS SDK tidak menerima kredensial dan gagal timeout ke metadata `169.254.169.254`. Aplikasi tetap fallback ke `AWS_ACCESS_KEY_ID`/`AWS_SECRET_ACCESS_KEY` bila `S3_*` tidak diisi, jadi `.env` lokal tetap memakai `AWS_*` seperti bagian 11. Simpan ketiga variabel `S3_*` sebagai **Secret** (atau Config bila ingin mudah dicek ulang).

Perubahan Environment Variables di Vercel tidak berlaku pada container yang sudah berjalan. Setelah mengubah nilai env S3 di dashboard Vercel, jalankan redeploy production (`vercel redeploy <deployment-url> --environment production` atau tombol **Redeploy** di tab Deployments) baru uji upload kembali.

Setelah deploy pertama selesai, jalankan migrasi secara manual dari komputer yang mengarah ke database Supabase (Dockerfile sengaja tidak menjalankan migrasi otomatis saat container start):
    php artisan migrate --force
Jangan pernah menjalankan `migrate:fresh` pada database online. Jika database online masih kosong dan perlu diisi data awal, isi `SEED_ADMIN_PASSWORD` dan `SEED_EDITOR_PASSWORD` di `.env` lokal (yang mengarah ke Supabase) lalu jalankan `php artisan db:seed --force` dengan hati-hati.

Uji publik, login admin dan editor, CRUD, dan upload gambar (cek gambar tampil di halaman publik dan tersimpan di bucket Supabase).

## Pengumpulan
Laporan_UAS_WEB_NAMA_NIM.pdf, video 5–8 menit, link GitHub, URL Vercel. Akun admin uji dikirim terpisah.
