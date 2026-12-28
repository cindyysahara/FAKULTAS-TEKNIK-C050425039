# Prompt Desain Google Stitch

## Prompt 1: Desain awal
```
Rancang portal web "Fakultas Teknik" berbahasa Indonesia, gaya modern, bersih, dan akademik.
Warna utama navy gelap #0B1426 dengan teks putih kebiruan #E8F0FE, aksen cyan terang #22D3EE, aksen kuning #FACC15, latar #F8FAFC. Font Inter.
Navbar: Beranda, Profil, Program Studi, Laboratorium, Jadwal Lab, Berita, Pengumuman, Fasilitas.
Buat halaman desktop (1366 px) dan mobile (360 px):
1. Beranda: hero, sambutan dekan, 3 berita terbaru, pengumuman, visi-misi, program studi, fasilitas, sorotan laboratorium, footer.
2. Direktori Laboratorium: kolom pencarian, filter program studi, kartu (foto, nama, lokasi, kepala lab, kapasitas), paginasi.
3. Detail Laboratorium: foto, deskripsi, informasi lab, tabel jadwal pinjam.
4. Jadwal Pinjam: filter laboratorium dan tanggal, tabel dengan badge status (terjadwal, selesai, batal). Di mobile menjadi daftar kartu. Tanpa tombol booking.
5. Daftar dan detail Berita, Pengumuman, Program Studi, serta halaman Profil dan Fasilitas.
6. Login admin, dashboard admin dengan sidebar, tabel CRUD, dan form tambah jadwal lab.
```

## Prompt 2: Revisi pertama
```
Perbaiki tampilan mobile 360 px: navbar menjadi menu hamburger, tidak ada scroll horizontal,
tombol minimal 44 px, dan tabel jadwal menjadi kartu. Samakan navbar dan footer di semua halaman.
```

## Prompt 3: Revisi kedua
```
Tingkatkan keterbacaan: perbesar jarak antarbagian, perkuat kontras teks, beri warna badge
yang berbeda untuk tiap status jadwal, dan tambahkan tampilan kosong "Belum ada jadwal"
serta pesan error validasi pada form admin.
```

## Daftar revisi

| No | Halaman | Sebelum | Sesudah |
|---|---|---|---|
| 1 | Semua halaman (mobile) | Navbar penuh dan terlalu padat di 360 px | Navbar menjadi menu hamburger |
| 2 | Jadwal Pinjam (mobile) | Tabel harus digeser ke samping | Jadwal tampil sebagai kartu |
| 3 | Semua halaman (mobile) | Tombol kecil dan sulit ditekan | Tinggi tombol minimal 44 px |
| 4 | Semua halaman | Navbar dan footer belum seragam | Navbar dan footer disamakan |
| 5 | Semua halaman | Jarak antarbagian rapat dan kontras teks lemah | Jarak diperlebar dan kontras diperkuat |
| 6 | Jadwal Pinjam | Status jadwal sulit dibedakan | Tiap status diberi warna badge berbeda |
| 7 | Jadwal Pinjam | Tidak ada tampilan saat data kosong | Muncul pesan "Belum ada jadwal" |
| 8 | Form admin | Pesan kesalahan input belum terlihat | Pesan validasi tampil di form |