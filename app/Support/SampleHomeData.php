<?php

namespace App\Support;

/**
 * Data contoh sementara untuk halaman beranda sesuai design/beranda/.
 * Akan diganti dengan data dari database setelah modul CRUD tersedia.
 */
class SampleHomeData
{
    public static function heroStats(): array
    {
        return [
            ['value' => '6', 'label' => 'Program Studi', 'accent' => 'text-kuning'],
            ['value' => '18', 'label' => 'Laboratorium Aktif', 'accent' => 'text-cyan-terang'],
            ['value' => '4.250', 'label' => 'Mahasiswa Aktif', 'accent' => 'text-putih-kebiruan'],
            ['value' => '94%', 'label' => 'Prodi Terakreditasi Unggul', 'accent' => 'text-putih-kebiruan'],
        ];
    }

    public static function deanGreeting(): array
    {
        return [
            'title' => 'Kolaborasi Sains, Teknologi, dan Pengabdian Masyarakat',
            'greeting' => 'Selamat datang di portal resmi Fakultas Teknik. Melalui penguatan laboratorium riset terpadu dan kurikulum berbasis proyek nyata, kami berkomitmen mencetak insinyur yang adaptif, beretika, dan siap menjawab tantangan transisi energi serta transformasi digital nasional.',
            'name' => 'Prof. Dr. Ir. Bambang Kusumo, M.T.',
            'period' => 'Dekan Fakultas Teknik • Periode 2024–2028',
            'image' => asset('images/dekan_portrait.jpg'),
        ];
    }

    public static function news(): array
    {
        return [
            [
                'category' => 'Prestasi Mahasiswa',
                'date' => '22 Des 2026',
                'title' => 'Tim Mobil Listrik Fakultas Teknik Raih Juara I Nasional',
                'excerpt' => 'Inovasi sistem manajemen baterai rancangan mahasiswa Teknik Elektro dan Mesin unggul pada kategori efisiensi energi.',
                'image' => asset('images/berita_1.jpg'),
                'imageAlt' => 'Tim mahasiswa menguji prototipe kendaraan listrik',
                'slug' => 'tim-mobil-listrik-raih-juara-i-nasional',
            ],
            [
                'category' => 'Riset & Inovasi',
                'date' => '18 Des 2026',
                'title' => 'Peresmian Pusat Riset Sensor IoT dan Kota Cerdas',
                'excerpt' => 'Fasilitas riset baru mendukung pengujian jaringan sensor nirkabel untuk pemantauan kualitas udara dan lalu lintas perkotaan.',
                'image' => asset('images/berita_2.jpg'),
                'imageAlt' => 'Peneliti laboratorium elektronika bekerja dengan sensor IoT',
                'slug' => 'peresmian-pusat-riset-sensor-iot-dan-kota-cerdas',
            ],
            [
                'category' => 'Kerja Sama',
                'date' => '12 Des 2026',
                'title' => 'Simposium Infrastruktur Berkelanjutan Bersama Mitra Industri',
                'excerpt' => 'Lebih dari 200 akademisi dan praktisi industri membahas standar bangunan hijau serta material konstruksi rendah karbon.',
                'image' => asset('images/berita_3.jpg'),
                'imageAlt' => 'Simposium internasional teknik di auditorium fakultas',
                'slug' => 'simposium-infrastruktur-berkelanjutan-bersama-mitra-industri',
            ],
        ];
    }

    public static function announcements(): array
    {
        return [
            [
                'date' => '26 Des 2026',
                'category' => 'Akademik',
                'title' => 'Jadwal Pendaftaran Yudisium Periode Januari 2027',
                'excerpt' => 'Batas unggah berkas paling lambat 10 Januari 2027 pukul 16.00 WIB.',
                'slug' => 'jadwal-pendaftaran-yudisium-januari-2027',
            ],
            [
                'date' => '21 Des 2026',
                'category' => 'Laboratorium',
                'title' => 'Pemeliharaan Berkala Peralatan Lab Uji Material',
                'excerpt' => 'Layanan pengujian di Gedung C ditutup sementara pada 29–30 Desember 2026.',
                'slug' => 'pemeliharaan-berkala-lab-uji-material',
            ],
            [
                'date' => '15 Des 2026',
                'category' => 'Beasiswa',
                'title' => 'Seleksi Asisten Praktikum Semester Genap 2026/2027',
                'excerpt' => 'Terbuka bagi mahasiswa aktif semester 5 ke atas dengan IPK minimal 3,25.',
                'slug' => 'seleksi-asisten-praktikum-semester-genap',
            ],
        ];
    }

    public static function vision(): array
    {
        return [
            'statement' => 'Menjadi Fakultas Teknik Unggul di Tingkat Asia Tenggara dalam Riset Terapan dan Inovasi Teknologi Berkelanjutan',
            'footnote' => 'Berlandaskan integritas ilmiah, tata kelola modern, dan kemitraan strategis dengan industri serta masyarakat.',
        ];
    }

    public static function missions(): array
    {
        return [
            'Menyelenggarakan pendidikan tinggi keteknikan yang adaptif terhadap perkembangan teknologi industri dan standar kompetensi global.',
            'Mengembangkan penelitian multidisiplin yang menghasilkan publikasi bereputasi, paten, serta solusi rekayasa tepat guna.',
            'Memperkuat ekosistem laboratorium terpadu dan layanan pengabdian masyarakat berbasis inovasi teknologi hijau.',
        ];
    }

    public static function studyPrograms(): array
    {
        return [
            [
                'name' => 'S1 Teknik Informatika',
                'slug' => 'teknik-informatika',
                'accreditation' => 'Akreditasi Unggul',
                'description' => 'Rekayasa perangkat lunak, kecerdasan buatan, keamanan siber, dan sistem terdistribusi.',
                'meta' => '4 Laboratorium • Gelar S.Kom.',
            ],
            [
                'name' => 'S1 Teknik Elektro',
                'slug' => 'teknik-elektro',
                'accreditation' => 'Akreditasi Unggul',
                'description' => 'Sistem tenaga listrik, kendali otomatis, robotika industri, dan elektronika telekomunikasi.',
                'meta' => '4 Laboratorium • Gelar S.T.',
            ],
            [
                'name' => 'S1 Teknik Sipil',
                'slug' => 'teknik-sipil',
                'accreditation' => 'Akreditasi Unggul',
                'description' => 'Rekayasa struktur, geoteknik, manajemen konstruksi, dan infrastruktur transportasi berkelanjutan.',
                'meta' => '3 Laboratorium • Gelar S.T.',
            ],
            [
                'name' => 'S1 Teknik Mesin',
                'slug' => 'teknik-mesin',
                'accreditation' => 'Akreditasi Unggul',
                'description' => 'Konversi energi, desain manufaktur presisi, termodinamika terapan, dan teknik material.',
                'meta' => '3 Laboratorium • Gelar S.T.',
            ],
            [
                'name' => 'S1 Teknik Industri',
                'slug' => 'teknik-industri',
                'accreditation' => 'Akreditasi Baik Sekali',
                'description' => 'Optimasi sistem produksi, rantai pasok digital, ergonomi kerja, dan manajemen mutu.',
                'meta' => '2 Laboratorium • Gelar S.T.',
            ],
            [
                'name' => 'S1 Arsitektur',
                'slug' => 'arsitektur',
                'accreditation' => 'Akreditasi Unggul',
                'description' => 'Perancangan arsitektur tropis, tata kota berkelanjutan, dan teknologi pemodelan bangunan (BIM).',
                'meta' => '2 Studio & Lab • Gelar S.Ars.',
            ],
        ];
    }

    public static function facilities(): array
    {
        return [
            [
                'name' => 'Perpustakaan Teknik',
                'icon' => 'book',
                'description' => 'Koleksi referensi teknik, akses jurnal IEEE & ScienceDirect, serta ruang baca tenang berkapasitas 180 kursi.',
            ],
            [
                'name' => 'Bengkel Manufaktur',
                'icon' => 'manufacturing',
                'description' => 'Dilengkapi mesin CNC 5-axis, printer 3D industri, dan area fabrikasi prototipe mahasiswa.',
            ],
            [
                'name' => 'Pusat Komputasi',
                'icon' => 'computer',
                'description' => 'Klaster server GPU untuk pelatihan model kecerdasan buatan dan simulasi elemen hingga.',
            ],
            [
                'name' => 'Auditorium Utama',
                'icon' => 'auditorium',
                'description' => 'Ruang seminar dan sidang akademik berkapasitas 450 peserta dengan tata suara dan konferensi video.',
            ],
        ];
    }

    public static function featuredLabs(): array
    {
        return [
            [
                'name' => 'Lab Sistem Kendali & Robotika',
                'slug' => 'lab-sistem-kendali-dan-robotika',
                'program' => 'Teknik Elektro',
                'location' => 'Gedung A, Lantai 2 (Ruang A-204)',
                'head' => 'Dr. Eng. Hendra Wijaya, M.T.',
                'capacity' => 32,
                'image' => asset('images/lab_highlight_1.jpg'),
                'imageAlt' => 'Laboratorium Sistem Kendali dan Robotika',
            ],
            [
                'name' => 'Lab Jaringan & Komputasi Awan',
                'slug' => 'lab-jaringan-dan-komputasi-awan',
                'program' => 'Teknik Informatika',
                'location' => 'Gedung B, Lantai 3 (Ruang B-301)',
                'head' => 'Ir. Ratna Sari Dewi, M.Kom.',
                'capacity' => 40,
                'image' => asset('images/lab_highlight_2.jpg'),
                'imageAlt' => 'Laboratorium Jaringan dan Komputasi Awan',
            ],
            [
                'name' => 'Lab Struktur & Uji Material',
                'slug' => 'lab-struktur-dan-uji-material',
                'program' => 'Teknik Sipil',
                'location' => 'Gedung C, Lantai 1 (Ruang C-102)',
                'head' => 'Dr. Ir. Agus Santoso, M.T.',
                'capacity' => 28,
                'image' => asset('images/lab_highlight_3.jpg'),
                'imageAlt' => 'Laboratorium Struktur dan Uji Material',
            ],
        ];
    }
}
