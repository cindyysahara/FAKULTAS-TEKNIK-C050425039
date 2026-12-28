# PRD Portal Fakultas Teknik

- Penyusun: Cindi Meiska Sahara (C050425039), Project 19
- Mata kuliah: Praktik Web, Sistem Informasi Kota Cerdas, Semester III
- Dosen: Arifin Noor Asyikin

## 1. Latar Belakang dan Tujuan
Informasi fakultas, laboratorium, dan jadwal pemakaiannya perlu tersedia di satu tempat. Portal ini menampilkan profil Fakultas Teknik, direktori laboratorium, dan jadwal pinjam, serta menyediakan panel admin untuk mengelolanya.

## 2. Pengguna dan Hak Akses
| Modul | Pengunjung | Editor | Admin |
|---|---|---|---|
| Halaman publik | Lihat | Lihat | Lihat |
| Berita, Pengumuman | Lihat | CRUD | CRUD |
| Sambutan, Visi-Misi | Lihat | - | Ubah |
| Program Studi, Fasilitas | Lihat | - | CRUD |
| Laboratorium, Jadwal Pinjam | Lihat | - | CRUD |
| Pengguna | - | Ditolak (403) | CRUD |

Tidak ada registrasi publik. Akun dibuat oleh admin atau seeder.

## 3. Fitur Publik
| Halaman | URL | Isi |
|---|---|---|
| Beranda | `/` | Hero, sambutan dekan, berita terbaru, pengumuman, visi-misi, program studi, fasilitas, sorotan laboratorium, footer |
| Berita | `/berita`, `/berita/{slug}` | Daftar berpaginasi dan detail |
| Pengumuman | `/pengumuman`, `/pengumuman/{slug}` | Daftar berpaginasi dan detail |
| Profil | `/profil` | Sambutan, visi, misi |
| Program Studi | `/program-studi`, `/program-studi/{slug}` | Daftar dan detail |
| Fasilitas | `/fasilitas` | Daftar fasilitas |
| Laboratorium | `/laboratorium` | Direktori, pencarian nama, filter program studi, paginasi |
| Detail Lab | `/laboratorium/{slug}` | Deskripsi, lokasi, kepala lab, kapasitas, foto, jadwal lab |
| Jadwal Pinjam | `/jadwal-lab` | Jadwal dengan filter laboratorium dan tanggal, paginasi |

Jadwal pinjam **hanya ditampilkan**. Pengunjung tidak dapat mengajukan peminjaman.

## 4. Fitur Admin (`/admin`)
- Login dan logout.
- Dashboard: jumlah berita, pengumuman, laboratorium, dan jadwal mendatang.
- CRUD sesuai tabel hak akses, dengan paginasi dan unggah gambar.
- Konfirmasi sebelum menghapus.

## 5. Data
| Tabel | Kolom utama |
|---|---|
| users | name, email (unik), password, role (`admin`/`editor`) |
| posts | user_id, title, slug (unik), excerpt, body, image, published_at |
| announcements | user_id, title, slug (unik), body, published_at |
| study_programs | name, slug (unik), degree, description, image |
| facilities | name, slug (unik), description, image |
| site_profiles | dean_name, dean_photo, greeting, vision, mission |
| **laboratories** | study_program_id, name, slug (unik), description, location, head_name, capacity, image |
| **lab_schedules** | laboratory_id, activity, borrower, date, start_time, end_time, status (`terjadwal`/`selesai`/`batal`) |

Relasi:
- Satu program studi memiliki banyak laboratorium.
- Satu laboratorium memiliki banyak jadwal.
- Satu user memiliki banyak berita dan pengumuman.

## 6. Aturan Validasi (di server)
- Judul dan nama wajib diisi, maksimal 150 karakter. Slug dibuat otomatis dan unik.
- Gambar: jpg, jpeg, png, atau webp, maksimal 2 MB.
- Kapasitas: bilangan bulat minimal 1.
- `end_time` harus setelah `start_time`.
- Jadwal pada lab dan tanggal yang sama tidak boleh bentrok (jadwal `batal` diabaikan).
- Program studi yang masih memiliki lab tidak dapat dihapus. Menghapus lab ikut menghapus jadwalnya.
- Berita dan pengumuman tanpa `published_at`, atau bertanggal masa depan, tidak tampil di publik.

## 7. Kebutuhan Non-fungsional
- Laravel 13, Blade, Tailwind CSS, Alpine.js.
- MySQL untuk lokal. Supabase PostgreSQL, Supabase Storage, dan Vercel untuk online. Data API Supabase nonaktif.
- Responsif pada lebar 360 px dan 1366 px.
- CSRF aktif, password di-hash, `.env` tidak diunggah ke GitHub.

## 8. Kriteria Selesai
- [ ] Semua halaman publik berjalan dan rapi di 360 px dan 1366 px.
- [ ] Login dan dua role berfungsi.
- [ ] CRUD semua modul berfungsi, termasuk laboratories dan lab_schedules.
- [ ] Validasi, paginasi, dan slug unik berjalan.
- [ ] Minimal 5 feature test lulus:
  1. Editor mendapat 403 pada manajemen pengguna.
  2. Tamu diarahkan ke login saat membuka `/admin`.
  3. Admin dapat menambah laboratorium.
  4. Jadwal bentrok ditolak.
  5. Halaman publik laboratorium dapat dibuka.
  6. Editor dapat menambah berita.
- [ ] `migrate --seed` berhasil di PostgreSQL.
- [ ] Gambar tersimpan di Supabase Storage.
- [ ] URL Vercel dapat diakses, fitur publik dan admin berfungsi.