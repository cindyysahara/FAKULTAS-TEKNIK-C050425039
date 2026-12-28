# Prompt Backend (jalankan satu per satu di OpenCode)

## B1: Database
Baca AGENTS.md dan docs/PRD.md. Buat migration, model, relasi, factory, dan seeder untuk semua tabel di PRD bagian 5. Seeder berisi satu admin, satu editor, dan data contoh. Password akun diambil dari .env.

## B2: Login dan role
Buat login dan logout tanpa registrasi, dengan pembatasan percobaan login. Buat middleware role sesuai PRD bagian 2.

## B3: Modul khusus
Buat CRUD admin laboratories dan lab_schedules dengan Form Request. Terapkan slug unik, upload gambar lewat Storage, dan tolak jadwal bentrok (mulai_baru < selesai_lama dan selesai_baru > mulai_lama; status batal diabaikan).

## B4: Modul lain
Buat CRUD berita, pengumuman, program studi, fasilitas, profil fakultas, dan pengguna. Editor hanya berita dan pengumuman.

## B5: Hubungkan halaman publik
Ganti data contoh dengan data database, lengkap dengan paginasi dan filter.

## B6: Test
Buat feature test sesuai PRD bagian 8, lalu jalankan php artisan test dan perbaiki yang gagal.