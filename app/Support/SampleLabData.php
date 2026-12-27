<?php

namespace App\Support;

/**
 * Data contoh sementara untuk direktori laboratorium, detail lab, dan jadwal pinjam.
 * Akan diganti dengan query database setelah modul CRUD laboratorium tersedia.
 */
class SampleLabData
{
    /**
     * @return array<string, string>
     */
    public static function studyPrograms(): array
    {
        return [
            'Teknik Elektro' => 'S1 Teknik Elektro',
            'Teknik Informatika' => 'S1 Teknik Informatika',
            'Teknik Sipil' => 'S1 Teknik Sipil',
            'Teknik Mesin' => 'S1 Teknik Mesin',
            'Teknik Industri' => 'S1 Teknik Industri',
            'Arsitektur' => 'S1 Arsitektur',
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function laboratories(): array
    {
        $images = [
            'lab_highlight_1.jpg',
            'lab_highlight_2.jpg',
            'lab_highlight_3.jpg',
            'lab_4.jpg',
            'lab_5.jpg',
            'lab_6.jpg',
        ];

        $labs = [
            [
                'slug' => 'lab-sistem-kendali-dan-robotika',
                'name' => 'Lab Sistem Kendali & Robotika',
                'program' => 'Teknik Elektro',
                'location' => 'Gedung A, Lantai 2 (Ruang A-204)',
                'head' => 'Dr. Eng. Hendra Wijaya, M.T.',
                'technician' => 'Rizky Pratama, A.Md.T.',
                'capacity' => 32,
                'hours' => 'Senin–Jumat, 07.30–17.00 WIB',
                'description' => 'Laboratorium Sistem Kendali & Robotika mendukung kegiatan praktikum, penelitian tugas akhir, dan pengembangan sistem otomasi industri. Fasilitas ini dilengkapi lengan robotik 6-DOF, unit PLC modular, osiloskop digital, serta perangkat lunak simulasi kendali real-time.',
                'equipment' => [
                    '4 Unit Lengan Robotik 6-DOF',
                    '16 Meja Kerja PLC & Mikrokontroler',
                    'Osiloskop Digital & Logic Analyzer',
                    'Jaringan Lab Terisolasi & Proyektor',
                ],
                'adminNote' => 'Peminjaman ruang di luar jadwal kuliah dikelola langsung melalui administrasi laboratorium di Gedung A Ruang A-201.',
            ],
            [
                'slug' => 'lab-jaringan-dan-komputasi-awan',
                'name' => 'Lab Jaringan & Komputasi Awan',
                'program' => 'Teknik Informatika',
                'location' => 'Gedung B, Lantai 3 (Ruang B-301)',
                'head' => 'Ir. Ratna Sari Dewi, M.Kom.',
                'technician' => 'Dimas Prakoso, S.Kom.',
                'capacity' => 40,
                'hours' => 'Senin–Jumat, 08.00–17.00 WIB',
                'description' => 'Laboratorium Jaringan & Komputasi Awan menyediakan lingkungan praktikum administrasi sistem, keamanan jaringan, dan penerapan infrastruktur cloud. Ruang ini dilengkapi rack server virtualisasi, perangkat routing dan switching, serta koneksi internet berkecepatan tinggi.',
                'equipment' => [
                    '24 Workstation Virtualisasi',
                    'Rack Server & Storage SAN',
                    'Perangkat Router, Switch & Firewall',
                    'Simulator Jaringan & Panel Kabel Terstruktur',
                ],
                'adminNote' => 'Penggunaan rack server untuk kegiatan riset perlu koordinasi dengan laboran minimal 2 hari sebelumnya.',
            ],
            [
                'slug' => 'lab-struktur-dan-uji-material',
                'name' => 'Lab Struktur & Uji Material',
                'program' => 'Teknik Sipil',
                'location' => 'Gedung C, Lantai 1 (Ruang C-102)',
                'head' => 'Dr. Ir. Agus Santoso, M.T.',
                'technician' => 'Surya Negara, A.Md.T.',
                'capacity' => 28,
                'hours' => 'Senin–Jumat, 07.30–16.30 WIB',
                'description' => 'Laboratorium Struktur & Uji Material melayani praktikum mekanika material, pengujian beton dan baja, serta analisis struktur bangunan. Dilengkapi mesin uji tekan hidraulik, alat uji tarik universal, dan perangkat pemantauan deformasi digital.',
                'equipment' => [
                    'Mesin Uji Tekan Beton 2.000 kN',
                    'Universal Testing Machine (UTM)',
                    'Cetakan Spesimen & Alat Uji Agregat',
                    'Sistem Akuisisi Data Regangan',
                ],
                'adminNote' => 'Pengujian material dengan beban berat wajib didampingi laboran dan menggunakan alat pelindung diri.',
            ],
            [
                'slug' => 'lab-konversi-energi-dan-termal',
                'name' => 'Lab Konversi Energi & Termal',
                'program' => 'Teknik Mesin',
                'location' => 'Gedung D, Lantai 1 (Ruang D-105)',
                'head' => 'Prof. Dr. Budi Hartono, M.Eng.',
                'technician' => 'Arif Setiawan, A.Md.T.',
                'capacity' => 24,
                'hours' => 'Senin–Jumat, 08.00–17.00 WIB',
                'description' => 'Laboratorium Konversi Energi & Termal digunakan untuk praktikum termodinamika, perpindahan panas, dan pengujian mesin serta turbin mikro. Tersedia rig uji pembakaran, kalorimeter, dan sistem instrumentasi suhu terkomputerisasi.',
                'equipment' => [
                    'Rig Uji Turbin Mikro & Generator',
                    'Kalorimeter & Heat Exchanger Set',
                    'Mesin Uji Efisiensi Pembakaran',
                    'Logger Suhu & Tekanan Digital',
                ],
                'adminNote' => 'Kegiatan yang melibatkan pembakaran hanya dapat dilakukan pada slot jadwal dengan pengawasan teknisi.',
            ],
            [
                'slug' => 'lab-ergonomi-dan-sistem-produksi',
                'name' => 'Lab Ergonomi & Sistem Produksi',
                'program' => 'Teknik Industri',
                'location' => 'Gedung E, Lantai 2 (Ruang E-201)',
                'head' => 'Dr. Siti Aminah, S.T., M.T.',
                'technician' => 'Nadia Putri, S.T.',
                'capacity' => 30,
                'hours' => 'Senin–Jumat, 08.00–16.30 WIB',
                'description' => 'Laboratorium Ergonomi & Sistem Produksi mendukung praktikum analisis lini produksi, antropometri, dan simulasi tata letak fasilitas. Dilengkapi model lini perakitan modular, perangkat pengukur postur kerja, dan perangkat lunak simulasi sistem.',
                'equipment' => [
                    'Lini Perakitan Modular & Konveyor',
                    'Perangkat Antropometri & Pengukur Postur',
                    'Stasiun Kerja Ergonomi Adjustable',
                    'Lisensi Simulasi Manufaktur & Time Study',
                ],
                'adminNote' => 'Simulasi lini produksi skala penuh memerlukan pengaturan ulang tata letak bersama laboran.',
            ],
            [
                'slug' => 'studio-perancangan-dan-bim',
                'name' => 'Studio Perancangan & BIM',
                'program' => 'Arsitektur',
                'location' => 'Gedung F, Lantai 3 (Ruang F-302)',
                'head' => 'Ar. Rina Kusuma, M.Ars.',
                'technician' => 'Bagus Prasetyo, S.Ars.',
                'capacity' => 36,
                'hours' => 'Senin–Sabtu, 08.00–18.00 WIB',
                'description' => 'Studio Perancangan & BIM menjadi ruang kerja kolaboratif untuk perancangan arsitektur, pemodelan informasi bangunan, dan presentasi proyek. Tersedia workstation grafis, papan presentasi, dan plotter format besar.',
                'equipment' => [
                    '18 Workstation Grafis & Lisensi BIM',
                    'Meja Studio Kolaboratif & Papan Kritik',
                    'Plotter A0 & Pemindai Dokumen Teknis',
                    'Proyektor Presentasi & Layar Interaktif',
                ],
                'adminNote' => 'Studio dapat digunakan untuk kritik desain kelas dengan menghubungi admin ruang terlebih dahulu.',
            ],
            [
                'slug' => 'lab-sistem-tenaga-listrik',
                'name' => 'Lab Sistem Tenaga Listrik',
                'program' => 'Teknik Elektro',
                'location' => 'Gedung A, Lantai 1 (Ruang A-108)',
                'head' => 'Prof. Dr. Ir. Sugeng Riyadi, M.T.',
                'technician' => 'Yoga Mahendra, A.Md.T.',
                'capacity' => 26,
                'hours' => 'Senin–Jumat, 08.00–17.00 WIB',
                'description' => 'Laboratorium Sistem Tenaga Listrik menyediakan fasilitas praktikum distribusi tenaga, proteksi relay, dan analisis kualitas daya pada sistem mikrogrid.',
                'equipment' => [
                    'Panel Distribusi & Proteksi Relay',
                    'Simulator Mikrogrid & Energi Terbarukan',
                    'Analyzer Kualitas Daya Tiga Fasa',
                    'Trafo Uji & Beban Resistif',
                ],
                'adminNote' => 'Praktikum tegangan tinggi hanya berlangsung di area berpagar dengan pengawasan penuh.',
            ],
            [
                'slug' => 'lab-elektronika-dan-telekomunikasi',
                'name' => 'Lab Elektronika & Telekomunikasi',
                'program' => 'Teknik Elektro',
                'location' => 'Gedung A, Lantai 3 (Ruang A-310)',
                'head' => 'Dr. Ir. Lestari Wulandari, M.T.',
                'technician' => 'Fajar Ramadhan, A.Md.T.',
                'capacity' => 30,
                'hours' => 'Senin–Jumat, 08.00–17.00 WIB',
                'description' => 'Laboratorium Elektronika & Telekomunikasi mendukung perancangan rangkaian analog-digital, pemrosesan sinyal, dan eksperimen komunikasi nirkabel.',
                'equipment' => [
                    'Stasiun Solder & Laboratorium PCB',
                    'Generator Sinyal & Spectrum Analyzer',
                    'Kit Modulasi Analog & Digital',
                    'Oscilloscope Digital 4 Kanal',
                ],
                'adminNote' => 'Bahan habis pakai untuk fabrikasi PCB dicatat pada buku pemakaian laboratorium.',
            ],
            [
                'slug' => 'lab-kecerdasan-buatan-dan-visi-komputer',
                'name' => 'Lab Kecerdasan Buatan & Visi Komputer',
                'program' => 'Teknik Informatika',
                'location' => 'Gedung B, Lantai 2 (Ruang B-208)',
                'head' => 'Dr. Andi Nugroho, M.Kom.',
                'technician' => 'Rendy Kurniawan, S.Kom.',
                'capacity' => 32,
                'hours' => 'Senin–Jumat, 08.00–18.00 WIB',
                'description' => 'Laboratorium Kecerdasan Buatan & Visi Komputer menyediakan komputasi GPU untuk pelatihan model pembelajaran mesin, deteksi objek, dan analisis citra medis maupun industri.',
                'equipment' => [
                    'Klaster GPU untuk Pelatihan Model',
                    'Kamera Industri & Sensor Depth',
                    'Stasiun Anotasi Dataset Citra',
                    'Penyimpanan Data Riset Terpisah',
                ],
                'adminNote' => 'Alokasi GPU untuk pelatihan panjang dijadwalkan melalui laboran sesuai kuota harian.',
            ],
            [
                'slug' => 'lab-rekayasa-perangkat-lunak',
                'name' => 'Lab Rekayasa Perangkat Lunak',
                'program' => 'Teknik Informatika',
                'location' => 'Gedung B, Lantai 1 (Ruang B-104)',
                'head' => 'Ir. Dewi Anggraini, M.Kom.',
                'technician' => 'Taufik Hidayat, S.Kom.',
                'capacity' => 36,
                'hours' => 'Senin–Jumat, 08.00–17.00 WIB',
                'description' => 'Laboratorium Rekayasa Perangkat Lunak digunakan untuk praktikum pengembangan perangkat lunak berbasis tim, pengujian otomatis, dan manajemen versi kolaboratif.',
                'equipment' => [
                    '36 Workstation Pengembangan',
                    'Server CI/CD & Repository Internal',
                    'Papan Kolaborasi Agile & Layar Demo',
                    'Lisensi Alat Pengujian Otomatis',
                ],
                'adminNote' => 'Proyek kelompok disimpan pada repository internal dan dihapus setelah masa perkuliahan berakhir.',
            ],
            [
                'slug' => 'lab-geoteknik-dan-fondasi',
                'name' => 'Lab Geoteknik & Fondasi',
                'program' => 'Teknik Sipil',
                'location' => 'Gedung C, Lantai 1 (Ruang C-106)',
                'head' => 'Dr. Ir. Made Sudana, M.T.',
                'technician' => 'Hendra Gunawan, A.Md.T.',
                'capacity' => 24,
                'hours' => 'Senin–Jumat, 07.30–16.30 WIB',
                'description' => 'Laboratorium Geoteknik & Fondasi melayani pengujian sifat fisik dan mekanik tanah serta pemodelan daya dukung pondasi untuk proyek infrastruktur.',
                'equipment' => [
                    'Alat Uji Direct Shear & Triaxial',
                    'Consolidation & Proctor Test Set',
                    'Alat Pengeboran Sampel Tanah',
                    'Perangkat Pemantauan Pemadatan',
                ],
                'adminNote' => 'Sampel tanah wajib diberi label proyek dan tanggal pengambilan sebelum pengujian.',
            ],
            [
                'slug' => 'lab-hidraulika-dan-lingkungan',
                'name' => 'Lab Hidraulika & Lingkungan',
                'program' => 'Teknik Sipil',
                'location' => 'Gedung C, Lantai 2 (Ruang C-205)',
                'head' => 'Dr. Ir. Putu Ariyanti, M.T.',
                'technician' => 'Wahyu Saputra, A.Md.T.',
                'capacity' => 26,
                'hours' => 'Senin–Jumat, 08.00–16.30 WIB',
                'description' => 'Laboratorium Hidraulika & Lingkungan mendukung praktikum aliran fluida, analisis hidrologi, dan pengujian kualitas air limbah.',
                'equipment' => [
                    'Flume Uji Aliran Terbuka & Venturi',
                    'Rig Uji Pompa & Turbulensi',
                    'Peralatan Analisis Kualitas Air',
                    'Sensor Debit & Level Otomatis',
                ],
                'adminNote' => 'Penggunaan flume memerlukan pengecekan sistem resirkulasi air bersama teknisi.',
            ],
            [
                'slug' => 'lab-manufaktur-presisi',
                'name' => 'Lab Manufaktur Presisi',
                'program' => 'Teknik Mesin',
                'location' => 'Gedung D, Lantai 1 (Ruang D-110)',
                'head' => 'Ir. Hardyanto, M.Eng.',
                'technician' => 'Eko Purnomo, A.Md.T.',
                'capacity' => 22,
                'hours' => 'Senin–Jumat, 08.00–17.00 WIB',
                'description' => 'Laboratorium Manufaktur Presisi menyediakan fasilitas permesinan CNC, fabrikasi aditif, dan metrologi untuk pembuatan prototipe komponen rekayasa.',
                'equipment' => [
                    'Mesin CNC 5-Axis & Milling',
                    'Printer 3D Industri & Scanner 3D',
                    'Mesin Bubut Presisi & EDM',
                    'Coordinate Measuring Machine (CMM)',
                ],
                'adminNote' => 'Seluruh praktikum permesinan wajib menggunakan kacamata pelindung dan sepatu safety.',
            ],
            [
                'slug' => 'lab-material-dan-metalurgi',
                'name' => 'Lab Material & Metalurgi',
                'program' => 'Teknik Mesin',
                'location' => 'Gedung D, Lantai 2 (Ruang D-206)',
                'head' => 'Dr. Ir. Sri Wahyuni, M.T.',
                'technician' => 'Agus Pambudi, A.Md.T.',
                'capacity' => 24,
                'hours' => 'Senin–Jumat, 08.00–17.00 WIB',
                'description' => 'Laboratorium Material & Metalurgi digunakan untuk analisis struktur mikro, perlakuan panas logam, dan pengujian kekerasan serta ketangguhan material.',
                'equipment' => [
                    'Mikroskop Metalografi & Polisher',
                    'Dapur Perlakuan Panas & Quench',
                    'Mesin Uji Kekerasan Rockwell & Vickers',
                    'Peralatan Uji Impact Charpy',
                ],
                'adminNote' => 'Dapur perlakuan panas hanya dioperasikan oleh teknisi laboratorium.',
            ],
            [
                'slug' => 'lab-sistem-produksi-dan-rantai-pasok',
                'name' => 'Lab Sistem Produksi & Rantai Pasok',
                'program' => 'Teknik Industri',
                'location' => 'Gedung E, Lantai 1 (Ruang E-103)',
                'head' => 'Dr. Ir. Kevin Hartono, M.T.',
                'technician' => 'Intan Permata, S.T.',
                'capacity' => 30,
                'hours' => 'Senin–Jumat, 08.00–16.30 WIB',
                'description' => 'Laboratorium Sistem Produksi & Rantai Pasok fokus pada perencanaan produksi, optimasi persediaan, dan simulasi logistik industrial.',
                'equipment' => [
                    'Simulator Rantai Pasok & Permintaan',
                    'Perangkat Perencanaan Kapasitas (MRP)',
                    'Model Kanban & Lini Lean',
                    'Terminal Optimasi Route Pengiriman',
                ],
                'adminNote' => 'Sesi simulasi kelompok dibatasi maksimal dua kelas per hari.',
            ],
            [
                'slug' => 'lab-manajemen-mutu-dan-statistik',
                'name' => 'Lab Manajemen Mutu & Statistik',
                'program' => 'Teknik Industri',
                'location' => 'Gedung E, Lantai 2 (Ruang E-207)',
                'head' => 'Dr. Ratna Puspitasari, M.T.',
                'technician' => 'Raka Mahendra, S.T.',
                'capacity' => 28,
                'hours' => 'Senin–Jumat, 08.00–16.30 WIB',
                'description' => 'Laboratorium Manajemen Mutu & Statistik mendukung praktikum kendali mutu statistik, perancangan eksperimen, dan analisis reliabilitas produk.',
                'equipment' => [
                    'Workstation Analisis Statistik & R',
                    'Kit Simulasi Sampling & Inspeksi',
                    'Peralatan Uji Reliabilitas Komponen',
                    'Papan Visual Management & SPC',
                ],
                'adminNote' => 'Data hasil praktikum diekspor melalui jaringan internal fakultas.',
            ],
            [
                'slug' => 'lab-perancangan-arsitektur-tropis',
                'name' => 'Lab Perancangan Arsitektur Tropis',
                'program' => 'Arsitektur',
                'location' => 'Gedung F, Lantai 2 (Ruang F-204)',
                'head' => 'Ar. Dhani Pratama, M.Ars.',
                'technician' => 'Sekar Ayu, S.Ars.',
                'capacity' => 32,
                'hours' => 'Senin–Sabtu, 08.00–18.00 WIB',
                'description' => 'Laboratorium Perancangan Arsitektur Tropis menyediakan perangkat pemodelan iklim mikro, simulasi pencahayaan alami, dan pengujian performa termal bangunan.',
                'equipment' => [
                    'Stasiun Simulasi Iklim & Radiasi',
                    'Lysimeter & Sensor Suhu Ruang',
                    'Workstation Pemodelan Energi Bangunan',
                    'Material Bank Arsitektur Tropis',
                ],
                'adminNote' => 'Pengambilan data lapangan memerlukan surat izin ruang dari koordinator studio.',
            ],
            [
                'slug' => 'lab-modeling-bangunan-dan-tata-kota',
                'name' => 'Lab Pemodelan Bangunan & Tata Kota',
                'program' => 'Arsitektur',
                'location' => 'Gedung F, Lantai 3 (Ruang F-306)',
                'head' => 'Ar. Maya Lestari, M.Ars.',
                'technician' => 'Galih Pratama, S.Ars.',
                'capacity' => 30,
                'hours' => 'Senin–Sabtu, 08.00–18.00 WIB',
                'description' => 'Laboratorium Pemodelan Bangunan & Tata Kota mendukung analisis spasial perkotaan, pemodelan tata guna lahan, dan visualisasi lingkungan binaan berbasis SIG.',
                'equipment' => [
                    'Workstation SIG & Pemodelan 3D Kota',
                    'Printer Maket & Pemotong Laser',
                    'Layar Proyeksi Multi-Panel',
                    'Dataset Citra Satelit & Peta Topografi',
                ],
                'adminNote' => 'Pemotong laser hanya dapat digunakan setelah pelatihan keselamatan singkat.',
            ],
        ];

        return array_map(function (array $lab, int $index) use ($images): array {
            $lab['programLabel'] = static::studyPrograms()[$lab['program']];
            $lab['image'] = asset('images/'.$images[$index % count($images)]);
            $lab['imageAlt'] = $lab['name'].' — Fakultas Teknik';
            $lab['searchText'] = strtolower(
                $lab['name'].' '.$lab['program'].' '.$lab['location'].' '.$lab['head']
            );

            return $lab;
        }, $labs, array_keys($labs));
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function findBySlug(string $slug): ?array
    {
        foreach (static::laboratories() as $lab) {
            if ($lab['slug'] === $slug) {
                return $lab;
            }
        }

        return null;
    }

    /**
     * @return array<int, array<string, string>>
     */
    public static function schedules(): array
    {
        $raw = [
            ['lab-sistem-kendali-dan-robotika', '2026-12-28', '08.00–10.30 WIB', 'Praktikum Sistem Kendali Digital (Kelas A)', 'Dr. Eng. Hendra Wijaya, M.T.', 'terjadwal'],
            ['lab-jaringan-dan-komputasi-awan', '2026-12-28', '10.30–13.00 WIB', 'Praktikum Keamanan Jaringan & Firewall', 'Ir. Ratna Sari Dewi, M.Kom.', 'terjadwal'],
            ['lab-sistem-kendali-dan-robotika', '2026-12-28', '13.00–15.30 WIB', 'Uji Kinematika Lengan Robotik — Tim KRI', 'Fajar Nugroho, S.T., M.T.', 'terjadwal'],
            ['lab-struktur-dan-uji-material', '2026-12-27', '09.00–12.00 WIB', 'Pengujian Kuat Tekan Beton Mutu Tinggi', 'Dr. Ir. Agus Santoso, M.T.', 'selesai'],
            ['lab-konversi-energi-dan-termal', '2026-12-27', '13.30–16.00 WIB', 'Praktikum Termodinamika & Turbin Mikro', 'Prof. Dr. Budi Hartono, M.Eng.', 'selesai'],
            ['lab-ergonomi-dan-sistem-produksi', '2026-12-26', '10.00–12.00 WIB', 'Simulasi Lini Perakitan & Antropometri', 'Dr. Siti Aminah, S.T., M.T.', 'selesai'],
            ['lab-sistem-kendali-dan-robotika', '2026-12-26', '09.00–11.30 WIB', 'Praktikum Otomasi PLC Industri (Kelas B)', 'Ir. Dedi Kurniawan, M.Eng.', 'selesai'],
            ['studio-perancangan-dan-bim', '2026-12-26', '13.00–16.00 WIB', 'Kritik Desain Studio BIM semester VII', 'Ar. Rina Kusuma, M.Ars.', 'selesai'],
            ['lab-kecerdasan-buatan-dan-visi-komputer', '2026-12-25', '08.30–12.00 WIB', 'Pelatihan Model Deteksi Objek Citra Satelit', 'Dr. Andi Nugroho, M.Kom.', 'selesai'],
            ['lab-sistem-tenaga-listrik', '2026-12-25', '13.00–15.30 WIB', 'Praktikum Proteksi Relay & Gangguan', 'Prof. Dr. Ir. Sugeng Riyadi, M.T.', 'selesai'],
            ['lab-sistem-kendali-dan-robotika', '2026-12-24', '14.00–16.00 WIB', 'Kalibrasi Sensor LiDAR Autonomous Rover', 'Bima Sakti, S.T.', 'batal'],
            ['lab-manufaktur-presisi', '2026-12-24', '08.00–11.00 WIB', 'Fabrikasi Prototipe Rangka Mobil Listrik', 'Ir. Hardyanto, M.Eng.', 'selesai'],
            ['lab-geoteknik-dan-fondasi', '2026-12-23', '09.00–12.00 WIB', 'Uji Triaxial Tanah Lempung Kampus', 'Dr. Ir. Made Sudana, M.T.', 'selesai'],
            ['lab-hidraulika-dan-lingkungan', '2026-12-23', '13.00–15.30 WIB', 'Pengujian Debit Saluran Irigasi Mini', 'Dr. Ir. Putu Ariyanti, M.T.', 'selesai'],
            ['lab-rekayasa-perangkat-lunak', '2026-12-22', '10.00–12.30 WIB', 'Simulasi Sprint & Pengujian Otomatis', 'Ir. Dewi Anggraini, M.Kom.', 'selesai'],
            ['lab-material-dan-metalurgi', '2026-12-22', '13.30–16.00 WIB', 'Analisis Struktur Mikro Baja Paduan', 'Dr. Ir. Sri Wahyuni, M.T.', 'selesai'],
            ['lab-sistem-produksi-dan-rantai-pasok', '2026-12-21', '08.30–11.00 WIB', 'Simulasi Distribusi Rantai Pasok Regional', 'Dr. Ir. Kevin Hartono, M.T.', 'selesai'],
            ['lab-perancangan-arsitektur-tropis', '2026-12-21', '13.00–16.30 WIB', 'Pengukuran Kenyamanan Termal Paviliun', 'Ar. Dhani Pratama, M.Ars.', 'batal'],
            ['lab-jaringan-dan-komputasi-awan', '2026-12-29', '09.00–11.30 WIB', 'Praktikum Orkestrasi Kontainer & Cloud', 'Ir. Ratna Sari Dewi, M.Kom.', 'terjadwal'],
            ['lab-struktur-dan-uji-material', '2026-12-29', '13.00–15.30 WIB', 'Uji Bending Balok Beton Pratekan', 'Dr. Ir. Agus Santoso, M.T.', 'terjadwal'],
            ['lab-elektronika-dan-telekomunikasi', '2026-12-30', '08.30–11.30 WIB', 'Praktikum Modulasi Digital & Software Radio', 'Dr. Ir. Lestari Wulandari, M.T.', 'terjadwal'],
        ];

        $labs = [];
        foreach (static::laboratories() as $lab) {
            $labs[$lab['slug']] = $lab['name'];
        }

        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        return array_map(function (array $row) use ($labs, $months): array {
            [$labSlug, $date, $time, $activity, $borrower, $status] = $row;
            [, $month, $day] = explode('-', $date);

            return [
                'labSlug' => $labSlug,
                'labName' => $labs[$labSlug],
                'date' => $date,
                'dateLabel' => (int) $day.' '.$months[(int) $month - 1].' '.$date[0].$date[1].$date[2].$date[3],
                'time' => $time,
                'activity' => $activity,
                'borrower' => $borrower,
                'status' => $status,
            ];
        }, $raw);
    }

    /**
     * @return array<int, array<string, string>>
     */
    public static function schedulesForLab(string $slug): array
    {
        return array_values(array_filter(
            static::schedules(),
            fn (array $schedule): bool => $schedule['labSlug'] === $slug
        ));
    }
}
