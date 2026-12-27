<?php

namespace App\Support;

/**
 * Data contoh sementara untuk profil, berita, pengumuman, program studi, dan fasilitas.
 * Sumber dasar (berita, pengumuman, prodi, sambutan, visi-misi) diambil dari
 * SampleHomeData agar seluruh halaman publik konsisten; akan diganti query database
 * setelah modul CRUD tersedia.
 */
class SampleContentData
{
    /**
     * @return array<string, mixed>
     */
    public static function profile(): array
    {
        $dean = SampleHomeData::deanGreeting();

        return [
            'dean' => $dean,
            'heroImage' => asset('images/hero_kampus_teknik.jpg'),
            'historyTitle' => 'Mencetak Insinyur Berintegritas dan Berdaya Saing Global',
            'history' => [
                'Didirikan pada tahun 1968, Fakultas Teknik berkembang dari dua jurusan awal menjadi enam program studi terakreditasi unggul. Kami mengedepankan integrasi kurikulum berbasis proyek nyata, riset kolaboratif lintas disiplin, dan pengabdian masyarakat berbasis teknologi tepat guna.',
                'Hingga kini, fakultas terus memperkuat ekosistem laboratorium riset terpadu serta kemitraan strategis dengan industri dan perguruan tinggi global untuk menjawab tantangan transisi energi dan transformasi digital nasional.',
            ],
            'stats' => [
                ['value' => '4.250', 'label' => 'Mahasiswa Aktif'],
                ['value' => '148', 'label' => 'Dosen & Peneliti'],
                ['value' => '18', 'label' => 'Laboratorium Aktif'],
            ],
            'vision' => SampleHomeData::vision(),
            'missions' => SampleHomeData::missions(),
            'leadership' => [
                [
                    'role' => 'Dekan',
                    'name' => $dean['name'],
                    'detail' => $dean['period'],
                    'photo' => $dean['image'],
                ],
                [
                    'role' => 'Wakil Dekan I',
                    'name' => 'Dr. Ratna Dewi Kusuma, M.Sc.',
                    'detail' => 'Bidang Akademik & Kemahasiswaan',
                    'photo' => null,
                ],
                [
                    'role' => 'Wakil Dekan II',
                    'name' => 'Ir. Agus Setiawan, M.T.',
                    'detail' => 'Bidang Keuangan, SDM & Sarpras',
                    'photo' => null,
                ],
                [
                    'role' => 'Wakil Dekan III',
                    'name' => 'Dr. Ahmad Fauzi, M.Eng.',
                    'detail' => 'Bidang Riset, Inovasi & Kerja Sama',
                    'photo' => null,
                ],
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function newsCategories(): array
    {
        return [
            'semua' => 'Semua',
            'prestasi' => 'Prestasi',
            'riset' => 'Riset & Inovasi',
            'kerja-sama' => 'Kerja Sama',
            'akademik' => 'Akademik',
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function news(): array
    {
        $images = [
            'berita_1.jpg' => 'Tim mahasiswa menguji prototipe kendaraan listrik',
            'berita_2.jpg' => 'Peneliti laboratorium elektronika bekerja dengan sensor IoT',
            'berita_3.jpg' => 'Simposium internasional teknik di auditorium fakultas',
        ];

        $defaults = SampleHomeData::news();
        $additional = [
            [
                'slug' => 'kurikulum-berbasis-proyek-2026-diterapkan-enam-program-studi',
                'categoryKey' => 'akademik',
                'category' => 'Akademik',
                'publishedAt' => '2026-12-08',
                'fullDateLabel' => '8 Desember 2026',
                'author' => 'Humas Fakultas Teknik',
                'title' => 'Kurikulum Berbasis Proyek 2026 Resmi Diterapkan di Enam Program Studi',
                'excerpt' => 'Pembelajaran terintegrasi dengan mitra industri diperluas pada seluruh program sarjana mulai semester ganjil mendatang.',
                'body' => [
                    'Fakultas Teknik resmi memberlakukan penyempurnaan kurikulum berbasis proyek pada enam program studi sarjana. Perubahan ini menempatkan proyek rekayasa lintas mata kuliah sebagai inti pembelajaran selama tiga semester berturut-turut.',
                    'Setiap kelompok mahasiswa akan dibimbing bersama dosen dan praktisi industri untuk merancang, menguji, dan mempresentasikan solusi teknis yang dapat langsung diterapkan di lapangan.',
                ],
                'image' => 'hero_kampus_teknik.jpg',
                'imageAlt' => 'Gedung utama Fakultas Teknik Kampus Terpadu',
            ],
            [
                'slug' => 'tim-robotika-otonum-medali-perak-kontes-inovasi-asean',
                'categoryKey' => 'prestasi',
                'category' => 'Prestasi Mahasiswa',
                'publishedAt' => '2026-12-02',
                'fullDateLabel' => '2 Desember 2026',
                'author' => 'Humas Fakultas Teknik',
                'title' => 'Tim Robotika Otonom Meraih Medali Perak pada Kontes Inovasi ASEAN',
                'excerpt' => 'Algoritma navigasi berbasis visi komputer rancangan mahasiswa Teknik Elektro dan Informatika diakui pada kategori robotika cerdas.',
                'body' => [
                    'Tim Robotika Otonom Fakultas Teknik berhasil meraih medali perak pada Kontes Inovasi ASEAN 2026 setelah mengungguli 28 tim dari sepuluh negara peserta.',
                    'Keberhasilan ini merupakan hasil pengembangan bersama di Laboratorium Sistem Kendali & Robotika dan Laboratorium Kecerdasan Buatan & Visi Komputer yang memadukan sensor LiDAR dan pemrosesan citra waktu nyata.',
                ],
                'image' => 'lab_highlight_1.jpg',
                'imageAlt' => 'Laboratorium Sistem Kendali dan Robotika',
            ],
            [
                'slug' => 'studi-material-beton-rendah-karbon-dipublikasikan',
                'categoryKey' => 'riset',
                'category' => 'Riset & Inovasi',
                'publishedAt' => '2026-11-25',
                'fullDateLabel' => '25 November 2026',
                'author' => 'Direktorat Riset Fakultas Teknik',
                'title' => 'Peneliti Fakultas Teknik Publikasikan Studi Material Beton Rendah Karbon',
                'excerpt' => 'Hasil riset komposit geopolimer membuka peluang pengurangan emisi konstruksi hingga 35 persen tanpa menurunkan mutu tekan.',
                'body' => [
                    'Kelompok riset material konstruksi dari Laboratorium Struktur & Uji Material telah mempublikasikan studi komposit beton geopolimer pada jurnal internasional terindeks.',
                    'Pengujian laboratorium menunjukkan kuat tekan yang setara dengan beton konvensional pada umur 28 hari dengan jejak karbon yang jauh lebih rendah.',
                ],
                'image' => 'lab_highlight_3.jpg',
                'imageAlt' => 'Laboratorium Struktur dan Uji Material',
            ],
            [
                'slug' => 'mou-program-magang-bersertifikat-mitra-energi',
                'categoryKey' => 'kerja-sama',
                'category' => 'Kerja Sama',
                'publishedAt' => '2026-11-18',
                'fullDateLabel' => '18 November 2026',
                'author' => 'Humas Fakultas Teknik',
                'title' => 'Penandatanganan MoU Program Magang Bersertifikat dengan Mitra Energi',
                'excerpt' => 'Kesepakatan ini membuka 120 kuota magang tahunan bagi mahasiswa Teknik Elektro, Mesin, dan Industri.',
                'body' => [
                    'Fakultas Teknik dan sejumlah mitra industri energi telah menandatangani nota kesepahaman mengenai program magang bersertifikat serta pendampingan tugas akhir.',
                    'Program ini mencakup pelatihan keselamatan kerja, rotasi di lini operasi, dan evaluasi kompetensi bersama dosen pembimbing lapangan.',
                ],
                'image' => 'berita_3.jpg',
                'imageAlt' => 'Kegiatan kerja sama industri di auditorium fakultas',
            ],
            [
                'slug' => 'pusat-komputasi-tinggi-dibuka-tugas-akhir',
                'categoryKey' => 'akademik',
                'category' => 'Akademik',
                'publishedAt' => '2026-11-10',
                'fullDateLabel' => '10 November 2026',
                'author' => 'Bagian Akademik Fakultas Teknik',
                'title' => 'Pusat Komputasi Tinggi Dibuka untuk Penelitian Tugas Akhir',
                'excerpt' => 'Klaster GPU dan layanan simulasi elemen hingga kini dapat diakses mahasiswa melalui pengajuan kuota laboran.',
                'body' => [
                    'Pusat Komputasi Fakultas Teknik mulai melayani kebutuhan komputasi intensif bagi mahasiswa tugas akhir dan dosen peneliti.',
                    'Layanan ini meliputi pelatihan model pembelajaran mesin, simulasi dinamika fluida, dan analisis struktur elemen hingga dengan alokasi sumber daya terjadwal.',
                ],
                'image' => 'lab_highlight_2.jpg',
                'imageAlt' => 'Laboratorium Jaringan dan Komputasi Awan',
            ],
            [
                'slug' => 'mahasiswa-teknik-sipil-juara-desain-struktur-jembatan-hijau',
                'categoryKey' => 'prestasi',
                'category' => 'Prestasi Mahasiswa',
                'publishedAt' => '2026-11-03',
                'fullDateLabel' => '3 November 2026',
                'author' => 'Humas Fakultas Teknik',
                'title' => 'Mahasiswa Teknik Sipil Raih Juara Desain Struktur Jembatan Hijau',
                'excerpt' => 'Rancangan jembatan pejalan kaki memanfaatkan material daur ulang dan sistem drainase terintegrasi.',
                'body' => [
                    'Tim mahasiswa Teknik Sipil memenangkan kompetisi desain struktur jembatan hijau tingkat nasional dengan mengusung konsep material daur ulang ramah lingkungan.',
                    'Desain tersebut divalidasi menggunakan permodelan struktur di Laboratorium Struktur & Uji Material sebelum dipresentasikan kepada dewan juri.',
                ],
                'image' => 'lab_4.jpg',
                'imageAlt' => 'Kegiatan praktikum dan perancangan di laboratorium fakultas',
            ],
        ];

        $bodies = [
            'tim-mobil-listrik-raih-juara-i-nasional' => [
                'Tim kendaraan listrik lintas program studi dari Fakultas Teknik berhasil meraih Juara I kategori efisiensi energi pada Kompetisi Mobil Listrik Nasional 2026. Prototipe generasi keempat yang diberi nama Garuda-EV4 mencatatkan konsumsi daya terendah di antara 34 tim perguruan tinggi peserta.',
                'Keunggulan utama prototipe ini terletak pada sistem manajemen baterai adaptif dan optimasi kontroler motor yang dikembangkan di Laboratorium Sistem Kendali & Robotika serta Laboratorium Konversi Energi Fakultas Teknik selama delapan bulan terakhir.',
                'Dekan Fakultas Teknik menyampaikan apresiasi atas kerja keras tim mahasiswa dan dosen pembimbing, sekaligus menegaskan dukungan fakultas untuk pengembangan riset kendaraan listrik pada tahun akademik mendatang.',
            ],
            'peresmian-pusat-riset-sensor-iot-dan-kota-cerdas' => [
                'Fakultas Teknik meresmikan Pusat Riset Sensor IoT dan Kota Cerdas sebagai wadah kolaborasi dosen, mahasiswa, dan mitra pemerintah daerah dalam pemantauan lingkungan perkotaan.',
                'Fasilitas ini menyediakan jaringan sensor nirkabel, gerbang data berbasis protokol terbuka, serta dashboard analitik untuk kualitas udara, kebisingan, dan lalu lintas.',
                'Peresmian ditandai dengan uji coba bersama jaringan sensor di koridor kampus yang melibatkan mahasiswa Teknik Elektro dan Teknik Informatika.',
            ],
            'simposium-infrastruktur-berkelanjutan-bersama-mitra-industri' => [
                'Lebih dari 200 akademisi, praktisi, dan perwakilan industri menghadiri Simposium Infrastruktur Berkelanjutan di Auditorium Rekayasa Fakultas Teknik.',
                'Diskusi berfokus pada standar bangunan hijau, material konstruksi rendah karbon, serta penerapan pemodelan informasi bangunan (BIM) untuk siklus hidup infrastruktur.',
                'Simposium menghasilkan kesepakatan kerangka kerja sama riset terapan dan program pengabdian masyarakat di bidang infrastruktur tahan bencana.',
            ],
        ];

        $items = [];
        foreach ($defaults as $index => $item) {
            $items[] = self::buildNewsItem($item + [
                'categoryKey' => ['prestasi', 'riset', 'kerja-sama'][$index],
                'body' => $bodies[$item['slug']],
                'author' => 'Humas Fakultas Teknik',
            ], $images);
        }

        foreach ($additional as $item) {
            $items[] = self::buildNewsItem($item, $images);
        }

        usort($items, fn (array $a, array $b): int => strcmp($b['publishedAt'], $a['publishedAt']));

        return $items;
    }

    /**
     * @param array<string, mixed> $raw
     * @param array<string, string> $images
     * @return array<string, mixed>
     */
    private static function buildNewsItem(array $raw, array $images): array
    {
        $imagePath = parse_url((string) ($raw['image'] ?? ''), PHP_URL_PATH) ?: '';
        $imageFile = basename($imagePath);
        if (! str_contains($imageFile, '.')) {
            $imageFile = 'berita_1.jpg';
        }
        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $longMonths = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $publishedAt = self::normalizePublishedAt($raw);
        [, $month, $day] = explode('-', $publishedAt);
        $year = substr($publishedAt, 0, 4);

        return [
            'slug' => $raw['slug'],
            'title' => $raw['title'],
            'category' => $raw['category'],
            'categoryKey' => $raw['categoryKey'],
            'publishedAt' => $publishedAt,
            'dateLabel' => (int) $day.' '.$months[(int) $month - 1].' '.$year,
            'fullDateLabel' => $raw['fullDateLabel'] ?? ((int) $day.' '.$longMonths[(int) $month - 1].' '.$year),
            'author' => $raw['author'],
            'excerpt' => $raw['excerpt'],
            'body' => $raw['body'],
            'image' => asset('images/'.$imageFile),
            'imageAlt' => $raw['imageAlt'] ?? $images[$imageFile] ?? $raw['title'],
        ];
    }

    /**
     * @param array<string, mixed> $raw
     */
    private static function normalizePublishedAt(array $raw): string
    {
        if (isset($raw['publishedAt'])) {
            return (string) $raw['publishedAt'];
        }

        $monthNumbers = [
            'Jan' => '01', 'Feb' => '02', 'Mar' => '03', 'Apr' => '04',
            'Mei' => '05', 'Jun' => '06', 'Jul' => '07', 'Agu' => '08',
            'Sep' => '09', 'Okt' => '10', 'Nov' => '11', 'Des' => '12',
        ];
        $parts = explode(' ', trim((string) ($raw['date'] ?? '')));
        if (count($parts) !== 3 || ! isset($monthNumbers[$parts[1]])) {
            return '2026-01-01';
        }

        return $parts[2].'-'.$monthNumbers[$parts[1]].'-'.str_pad($parts[0], 2, '0', STR_PAD_LEFT);
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function findNewsBySlug(string $slug): ?array
    {
        foreach (static::news() as $news) {
            if ($news['slug'] === $slug) {
                return $news;
            }
        }

        return null;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function relatedNews(string $slug, int $limit = 3): array
    {
        return array_values(array_slice(
            array_filter(static::news(), fn (array $news): bool => $news['slug'] !== $slug),
            0,
            $limit
        ));
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function announcements(): array
    {
        $defaults = SampleHomeData::announcements();
        $additional = [
            [
                'slug' => 'jadwal-kuliah-dan-ujian-semester-genap-2026-2027',
                'category' => 'Akademik',
                'publishedAt' => '2026-12-05',
                'title' => 'Jadwal Kuliah dan Ujian Semester Genap 2026/2027',
                'excerpt' => 'Perkuliahan dimulai 4 Januari 2027 dengan masa ujian akhir pada 12–23 April 2027.',
                'author' => 'Bagian Akademik Fakultas Teknik',
                'body' => [
                    'Diberitahukan kepada seluruh mahasiswa bahwa perkuliahan Semester Genap 2026/2027 dimulai pada Senin, 4 Januari 2027. Kalender akademik lengkap tersedia melalui panitia akademik masing-masing program studi.',
                    'Masa ujian akhir semester dijadwalkan pada 12–23 April 2027, sedangkan pengisian KRS ditutup paling lambat 15 Januari 2027.',
                ],
                'checklist' => [],
            ],
            [
                'slug' => 'kalibrasi-peralatan-lab-konversi-energi-dan-termal',
                'category' => 'Laboratorium',
                'publishedAt' => '2026-11-28',
                'title' => 'Kalibrasi Peralatan Lab Konversi Energi & Termal',
                'excerpt' => 'Pengujian turbin mikro dihentikan sementara pada 2–3 Desember 2026 untuk kalibrasi logger suhu.',
                'author' => 'Koordinator Laboratorium Fakultas Teknik',
                'body' => [
                    'Laboratorium Konversi Energi & Termal akan melakukan kalibrasi berkala terhadap logger suhu, kalorimeter, dan rig turbin mikro pada 2–3 Desember 2026.',
                    'Seluruh aktivitas praktikum pada ruang D-105 dialihkan ke jadwal pengganti yang diumumkan oleh laboran.',
                ],
                'checklist' => [],
            ],
            [
                'slug' => 'pendaftaran-beasiswa-riset-tugas-akhir-2027',
                'category' => 'Beasiswa',
                'publishedAt' => '2026-11-20',
                'title' => 'Pembukaan Pendaftaran Beasiswa Riset Tugas Akhir 2027',
                'excerpt' => 'Tersedia 25 kuota pendanaan untuk proposal tugas akhir berbasis riset terapan dan teknologi hijau.',
                'author' => 'Bagian Kemahasiswaan Fakultas Teknik',
                'body' => [
                    'Program Beasiswa Riset Tugas Akhir 2027 dibuka bagi mahasiswa aktif semester 7 dengan proposal yang telah disetujui dosen pembimbing.',
                    'Berkas pendaftaran dikirim melalui sekretariat fakultas paling lambat 8 Desember 2026 pukul 16.00 WIB.',
                ],
                'checklist' => [
                    'Formulir pendaftaran yang telah ditandatangani Kaprodi.',
                    'Proposal tugas akhir dan surat persetujuan dosen pembimbing.',
                    'Transkrip nilai resmi tiga semester terakhir.',
                ],
            ],
            [
                'slug' => 'pemutakhiran-data-alumni-dan-tracer-study',
                'category' => 'Akademik',
                'publishedAt' => '2026-11-12',
                'title' => 'Pemutakhiran Data Alumni dan Survei Tracer Study',
                'excerpt' => 'Alumni angkatan 2021–2025 diharapkan mengisi survei penelusuran profil dan kesesuaian kompetensi lulusan.',
                'author' => 'Bagian Akademik Fakultas Teknik',
                'body' => [
                    'Dalam rangka pemenuhan standar akreditasi program studi, fakultas mengundang seluruh alumni angkatan 2021–2025 untuk mengisi survei tracer study secara daring.',
                    'Informasi yang dikumpulkan digunakan untuk mengevaluasi kesesuaian kurikulum dengan kebutuhan industri.',
                ],
                'checklist' => [],
            ],
            [
                'slug' => 'jadwal-pemakaian-laboratorium-semester-genap',
                'category' => 'Laboratorium',
                'publishedAt' => '2026-11-04',
                'title' => 'Pemberlakuan Jadwal Pemakaian Laboratorium Semester Genap',
                'excerpt' => 'Seluruh jadwal praktikum dan peminjaman ruang lab ditampilkan melalui halaman Jadwal Pinjam Lab.',
                'author' => 'Koordinator Laboratorium Fakultas Teknik',
                'body' => [
                    'Jadwal pemakaian laboratorium Semester Genap 2026/2027 telah disusun bersama koordinator program studi dan laboran.',
                    'Mahasiswa dan dosen dapat memeriksa keterisian ruang melalui menu Jadwal Pinjam Lab pada portal ini; pengajuan peminjaman tetap dikelola melalui administrasi laboratorium.',
                ],
                'checklist' => [],
            ],
            [
                'slug' => 'seleksi-asisten-laboratorium-praktikum',
                'category' => 'Beasiswa',
                'publishedAt' => '2026-10-27',
                'title' => 'Seleksi Asisten Laboratorium untuk Kegiatan Praktikum',
                'excerpt' => 'Pendaftaran terbuka bagi mahasiswa semester 5 ke atas dengan komitmen mengikuti pelatihan keselamatan kerja.',
                'author' => 'Bagian Kemahasiswaan Fakultas Teknik',
                'body' => [
                    'Fakultas Teknik membuka seleksi asisten laboratorium untuk mendukung pelaksanaan praktikum pada Semester Genap 2026/2027.',
                    'Pendaftar wajib mengikuti pelatihan keselamatan kerja dan penempatan asisten ditetapkan oleh masing-masing kepala laboratorium.',
                ],
                'checklist' => [],
            ],
        ];

        $firstChecklist = [
            'Transkrip nilai sementara yang telah disahkan oleh Ketua Program Studi.',
            'Surat keterangan bebas pinjam alat laboratorium dan perpustakaan.',
            'Bukti unggah naskah tugas akhir/skripsi pada repositori institusi.',
        ];

        $items = [];
        foreach ($defaults as $index => $item) {
            $items[] = self::buildAnnouncementItem($item + [
                'important' => $index === 0,
                'author' => $index === 0 ? 'Bagian Akademik Fakultas Teknik' : 'Koordinator Laboratorium Fakultas Teknik',
                'body' => $index === 0 ? [
                    'Diberitahukan kepada seluruh mahasiswa tingkat akhir di lingkungan Fakultas Teknik bahwa pendaftaran Yudisium Periode Januari 2027 dibuka mulai 2 Januari hingga 10 Januari 2027 pukul 16.00 WIB.',
                    'Kelengkapan berkas dapat diserahkan melalui sekretariat masing-masing program studi pada jam kerja. Berkas yang tidak lengkap akan dikembalikan untuk diperbaiki paling lambat 12 Januari 2027.',
                ] : [
                    $item['excerpt'],
                    'Seluruh pengguna laboratorium diharapkan menyesuaikan jadwal praktikum dan koordinasi dengan laboran sebelum masa pemeliharaan dimulai.',
                ],
                'checklist' => $index === 0 ? $firstChecklist : [],
            ]);
        }

        foreach ($additional as $item) {
            $items[] = self::buildAnnouncementItem($item + ['important' => false]);
        }

        usort($items, fn (array $a, array $b): int => strcmp($b['publishedAt'], $a['publishedAt']));

        return $items;
    }

    /**
     * @param array<string, mixed> $raw
     * @return array<string, mixed>
     */
    private static function buildAnnouncementItem(array $raw): array
    {
        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $longMonths = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $publishedAt = self::normalizePublishedAt($raw);
        [, $month, $day] = explode('-', $publishedAt);
        $year = substr($publishedAt, 0, 4);

        $badgeClass = 'bg-light-secondary-container text-light-on-secondary-container';
        if ($raw['important'] ?? false) {
            $badgeClass = 'bg-kuning text-on-kuning';
        } elseif ($raw['category'] === 'Laboratorium') {
            $badgeClass = 'bg-info-container text-on-info-container border border-info';
        }

        return [
            'slug' => $raw['slug'],
            'title' => $raw['title'],
            'category' => $raw['category'],
            'important' => (bool) ($raw['important'] ?? false),
            'badgeLabel' => ($raw['important'] ?? false) ? 'Penting' : $raw['category'],
            'badgeClass' => $badgeClass,
            'publishedAt' => $publishedAt,
            'dateLabel' => (int) $day.' '.$months[(int) $month - 1].' '.$year,
            'fullDateLabel' => (int) $day.' '.$longMonths[(int) $month - 1].' '.$year,
            'author' => $raw['author'] ?? 'Bagian Akademik Fakultas Teknik',
            'excerpt' => $raw['excerpt'],
            'body' => $raw['body'],
            'checklist' => $raw['checklist'] ?? [],
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function findAnnouncementBySlug(string $slug): ?array
    {
        foreach (static::announcements() as $announcement) {
            if ($announcement['slug'] === $slug) {
                return $announcement;
            }
        }

        return null;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function studyPrograms(): array
    {
        $details = [
            'teknik-informatika' => [
                'code' => 'TI-01', 'icon' => 'terminal', 'degreeFull' => 'Sarjana Komputer (S.Kom.)',
                'head' => 'Dr. Ir. Hendra Wijaya, M.T.', 'accreditationBody' => 'Unggul (BAN-PT)',
                'accreditationShort' => 'Unggul', 'accreditationBadge' => 'bg-success-container text-on-success-container border border-success',
                'accreditationPeriod' => '2024 – 2029',
                'profile' => 'Program Studi Teknik Informatika menyelenggarakan pendidikan berbasis Outcome-Based Education (OBE) dengan beban studi 144 SKS yang dapat ditempuh dalam 8 semester. Kurikulum dirancang bersama mitra industri teknologi nasional dan internasional.',
                'concentrations' => [
                    ['title' => 'Rekayasa Perangkat Lunak', 'description' => 'Arsitektur cloud, DevOps, dan sistem terdistribusi.'],
                    ['title' => 'Kecerdasan Buatan', 'description' => 'Pembelajaran mesin, visi komputer, dan pemrosesan bahasa.'],
                    ['title' => 'Keamanan Siber', 'description' => 'Kriptografi terapan, forensik digital, dan pertahanan jaringan.'],
                ],
                'courses' => [
                    ['code' => 'TIF-201', 'name' => 'Struktur Data & Algoritma Lanjut', 'semester' => 'Semester 3', 'sks' => 4],
                    ['code' => 'TIF-304', 'name' => 'Sistem Operasi & Komputasi Paralel', 'semester' => 'Semester 5', 'sks' => 3],
                    ['code' => 'TIF-312', 'name' => 'Pembelajaran Mesin & Sains Data', 'semester' => 'Semester 6', 'sks' => 3],
                    ['code' => 'TIF-401', 'name' => 'Proyek Rekayasa Perangkat Lunak', 'semester' => 'Semester 7', 'sks' => 4],
                ],
            ],
            'teknik-elektro' => [
                'code' => 'TE-02', 'icon' => 'bolt', 'degreeFull' => 'Sarjana Teknik (S.T.)',
                'head' => 'Prof. Dr. Ir. Sugeng Riyadi, M.T.', 'accreditationBody' => 'Unggul (IABEE)',
                'accreditationShort' => 'Unggul', 'accreditationBadge' => 'bg-success-container text-on-success-container border border-success',
                'accreditationPeriod' => '2024 – 2029',
                'profile' => 'Program Studi Teknik Elektro memadukan fondasi sistem tenaga, kendali otomatis, dan elektronika terbenam. Mahasiswa dibekali kemampuan perancangan sistem rekayasa berskala laboratorium hingga industri.',
                'concentrations' => [
                    ['title' => 'Sistem Tenaga & Mikrogrid', 'description' => 'Distribusi listrik, proteksi relay, dan energi terbarukan.'],
                    ['title' => 'Kendali & Robotika', 'description' => 'Otomasi PLC, sistem kendali digital, dan robotika industri.'],
                    ['title' => 'Elektronika & Telekomunikasi', 'description' => 'Pemrosesan sinyal, rangkaian terbenam, dan jaringan nirkabel.'],
                ],
                'courses' => [
                    ['code' => 'TEL-205', 'name' => 'Sistem Kendali Digital', 'semester' => 'Semester 4', 'sks' => 3],
                    ['code' => 'TEL-308', 'name' => 'Proteksi Sistem Tenaga Listrik', 'semester' => 'Semester 6', 'sks' => 3],
                    ['code' => 'TEL-315', 'name' => 'Robotika & Otomasi Industri', 'semester' => 'Semester 6', 'sks' => 3],
                    ['code' => 'TEL-402', 'name' => 'Proyek Rekayasa Elektro', 'semester' => 'Semester 7', 'sks' => 4],
                ],
            ],
            'teknik-sipil' => [
                'code' => 'TS-04', 'icon' => 'foundation', 'degreeFull' => 'Sarjana Teknik (S.T.)',
                'head' => 'Dr. Ir. Agus Santoso, M.T.', 'accreditationBody' => 'Unggul (BAN-PT)',
                'accreditationShort' => 'Unggul', 'accreditationBadge' => 'bg-success-container text-on-success-container border border-success',
                'accreditationPeriod' => '2024 – 2029',
                'profile' => 'Program Studi Teknik Sipil menyiapkan insinyur perencana struktur tahan gempa, geoteknik, dan rekayasa sumber daya air melalui praktikum pengujian material serta proyek desain infrastruktur berkelanjutan.',
                'concentrations' => [
                    ['title' => 'Struktur & Material', 'description' => 'Analisis struktur, beton mutu tinggi, dan uji material.'],
                    ['title' => 'Geoteknik & Fondasi', 'description' => 'Sifat tanah, daya dukung pondasi, dan stabilitas lereng.'],
                    ['title' => 'Hidraulika & Lingkungan', 'description' => 'Manajemen sumber daya air dan pengolahan limbah.'],
                ],
                'courses' => [
                    ['code' => 'TSL-204', 'name' => 'Mekanika Material', 'semester' => 'Semester 4', 'sks' => 3],
                    ['code' => 'TSL-306', 'name' => 'Rekayasa Geoteknik', 'semester' => 'Semester 6', 'sks' => 3],
                    ['code' => 'TSL-311', 'name' => 'Struktur Beton Bertulang', 'semester' => 'Semester 6', 'sks' => 4],
                    ['code' => 'TSL-401', 'name' => 'Proyek Perencanaan Struktur', 'semester' => 'Semester 7', 'sks' => 4],
                ],
            ],
            'teknik-mesin' => [
                'code' => 'TM-03', 'icon' => 'precision-manufacturing', 'degreeFull' => 'Sarjana Teknik (S.T.)',
                'head' => 'Prof. Dr. Budi Hartono, M.Eng.', 'accreditationBody' => 'Unggul (BAN-PT)',
                'accreditationShort' => 'Unggul', 'accreditationBadge' => 'bg-success-container text-on-success-container border border-success',
                'accreditationPeriod' => '2024 – 2029',
                'profile' => 'Program Studi Teknik Mesin mendalami konversi energi, desain manufaktur presisi, mekanika fluida, serta rekayasa material logam dan komposit dengan dukungan bengkel dan laboratorium terpadu.',
                'concentrations' => [
                    ['title' => 'Konversi Energi & Termal', 'description' => 'Termodinamika, perpindahan panas, dan mesin turbin.'],
                    ['title' => 'Manufaktur Presisi', 'description' => 'Permesinan CNC, fabrikasi aditif, dan metrologi.'],
                    ['title' => 'Material & Metalurgi', 'description' => 'Perlakuan panas dan analisis struktur mikro logam.'],
                ],
                'courses' => [
                    ['code' => 'TMS-202', 'name' => 'Termodinamika Terapan', 'semester' => 'Semester 4', 'sks' => 3],
                    ['code' => 'TMS-305', 'name' => 'Proses Manufaktur CNC', 'semester' => 'Semester 6', 'sks' => 3],
                    ['code' => 'TMS-310', 'name' => 'Rekayasa Material', 'semester' => 'Semester 6', 'sks' => 3],
                    ['code' => 'TMS-401', 'name' => 'Proyek Desain Mekanis', 'semester' => 'Semester 7', 'sks' => 4],
                ],
            ],
            'teknik-industri' => [
                'code' => 'TIN-05', 'icon' => 'factory', 'degreeFull' => 'Sarjana Teknik (S.T.)',
                'head' => 'Dr. Siti Aminah, S.T., M.T.', 'accreditationBody' => 'Baik Sekali',
                'accreditationShort' => 'Baik Sekali', 'accreditationBadge' => 'bg-info-container text-on-info-container border border-info',
                'accreditationPeriod' => '2023 – 2028',
                'profile' => 'Program Studi Teknik Industri mengintegrasikan sistem produksi, ergonomi, riset operasi, dan optimasi rantai pasok berbasis analitik data untuk meningkatkan efisiensi organisasi manufaktur maupun jasa.',
                'concentrations' => [
                    ['title' => 'Sistem Produksi & Lean', 'description' => 'Perencanaan kapasitas, tata letak, dan lini produksi.'],
                    ['title' => 'Ergonomi & Mutu', 'description' => 'Antropometri, kendali mutu statistik, dan reliabilitas.'],
                    ['title' => 'Rantai Pasok & Logistik', 'description' => 'Optimasi persediaan dan distribusi berbasis data.'],
                ],
                'courses' => [
                    ['code' => 'TIN-206', 'name' => 'Analisis Sistem Produksi', 'semester' => 'Semester 4', 'sks' => 3],
                    ['code' => 'TIN-302', 'name' => 'Ergonomi & Tata Letak Fasilitas', 'semester' => 'Semester 6', 'sks' => 3],
                    ['code' => 'TIN-314', 'name' => 'Manajemen Rantai Pasok', 'semester' => 'Semester 6', 'sks' => 3],
                    ['code' => 'TIN-401', 'name' => 'Proyek Optimasi Sistem', 'semester' => 'Semester 7', 'sks' => 4],
                ],
            ],
            'arsitektur' => [
                'code' => 'TK-06', 'icon' => 'science', 'degreeFull' => 'Sarjana Arsitektur (S.Ars.)',
                'head' => 'Ar. Rina Kusuma, M.Ars.', 'accreditationBody' => 'Unggul (BAN-PT)',
                'accreditationShort' => 'Unggul', 'accreditationBadge' => 'bg-success-container text-on-success-container border border-success',
                'accreditationPeriod' => '2024 – 2029',
                'profile' => 'Program Studi Arsitektur membentuk perancang yang peka terhadap konteks tropis, keberlanjutan, dan teknologi pemodelan informasi bangunan (BIM) melalui studio kritik dan proyek nyata.',
                'concentrations' => [
                    ['title' => 'Perancangan Arsitektur Tropis', 'description' => 'Respons iklim, ventilasi alami, dan kenyamanan termal.'],
                    ['title' => 'Pemodelan BIM', 'description' => 'Kolaborasi desain, dokumentasi, dan simulasi performa.'],
                    ['title' => 'Tata Kota & Lingkungan', 'description' => 'Analisis spasial perkotaan dan perancangan ruang publik.'],
                ],
                'courses' => [
                    ['code' => 'ARS-203', 'name' => 'Studio Perancangan Arsitektur IV', 'semester' => 'Semester 5', 'sks' => 5],
                    ['code' => 'ARS-307', 'name' => 'Teknologi Bangunan Tropis', 'semester' => 'Semester 6', 'sks' => 3],
                    ['code' => 'ARS-312', 'name' => 'Pemodelan Informasi Bangunan', 'semester' => 'Semester 6', 'sks' => 3],
                    ['code' => 'ARS-401', 'name' => 'Tugas Akhir Perancangan', 'semester' => 'Semester 8', 'sks' => 6],
                ],
            ],
        ];

        $labsByProgram = [];
        foreach (SampleLabData::laboratories() as $lab) {
            $labsByProgram[$lab['program']][] = $lab;
        }

        return array_map(function (array $program) use ($details, $labsByProgram): array {
            $detail = $details[$program['slug']];
            $programKey = str_replace('S1 ', '', $program['name']);
            $labs = $labsByProgram[$programKey] ?? [];

            return array_merge($program, $detail, [
                'programKey' => $programKey,
                'degree' => 'S1',
                'credits' => 144,
                'semesters' => 8,
                'laboratories' => $labs,
                'labCount' => count($labs),
                'searchText' => strtolower($program['name'].' '.$program['description'].' '.$detail['code']),
            ]);
        }, SampleHomeData::studyPrograms());
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function findStudyProgramBySlug(string $slug): ?array
    {
        foreach (static::studyPrograms() as $program) {
            if ($program['slug'] === $slug) {
                return $program;
            }
        }

        return null;
    }

    /**
     * @return array<int, array<string, string>>
     */
    public static function facilities(): array
    {
        return [
            [
                'name' => 'Gedung Kuliah Terpadu',
                'slug' => 'gedung-kuliah-terpadu',
                'location' => 'Gedung A • Lantai 1–5',
                'description' => '32 ruang kelas pintar berkapasitas 60–120 mahasiswa yang dilengkapi proyektor laser, audio terintegrasi, dan akses Wi-Fi 6.',
                'image' => asset('images/hero_kampus_teknik.jpg'),
                'imageAlt' => 'Gedung Kuliah Terpadu Fakultas Teknik',
            ],
            [
                'name' => 'Perpustakaan Digital Teknik',
                'slug' => 'perpustakaan-digital-teknik',
                'location' => 'Gedung B • Lantai 2',
                'description' => 'Menyediakan akses penuh ke jurnal internasional IEEE, ScienceDirect, ruang diskusi kedap suara, dan 18.000 koleksi buku teknik.',
                'image' => asset('images/lab_highlight_1.jpg'),
                'imageAlt' => 'Perpustakaan Digital dan Ruang Baca Teknik',
            ],
            [
                'name' => 'Auditorium Rekayasa',
                'slug' => 'auditorium-rekayasa',
                'location' => 'Gedung Utama • Lantai 1',
                'description' => 'Ruang seminar dan konferensi berkapasitas 450 kursi dengan sistem konferensi video untuk simposium nasional dan internasional.',
                'image' => asset('images/berita_3.jpg'),
                'imageAlt' => 'Auditorium Rekayasa Fakultas Teknik',
            ],
            [
                'name' => 'Bengkel Manufaktur & Prototipe',
                'slug' => 'bengkel-manufaktur-dan-prototipe',
                'location' => 'Area Workshop • Blok D',
                'description' => 'Dilengkapi mesin CNC 5-axis, pencetak 3D industri, dan area fabrikasi logam untuk proyek tugas akhir dan tim lomba mahasiswa.',
                'image' => asset('images/lab_highlight_3.jpg'),
                'imageAlt' => 'Bengkel Manufaktur dan Workshop Teknik',
            ],
            [
                'name' => 'Student Co-Working Space',
                'slug' => 'student-co-working-space',
                'location' => 'Gedung C • Lantai 1',
                'description' => 'Area kerja kolaboratif buka 07.00–21.00 WIB dengan bilik diskusi kelompok, papan tulis interaktif, dan stasiun pengisian daya.',
                'image' => asset('images/lab_highlight_2.jpg'),
                'imageAlt' => 'Ruang Co-Working dan Inkubator Mahasiswa',
            ],
            [
                'name' => 'Pusat Karir & Inkubator Bisnis',
                'slug' => 'pusat-karir-dan-inkubator-bisnis',
                'location' => 'Gedung A • Lantai 1',
                'description' => 'Menghubungkan mahasiswa dan alumni dengan mitra industri untuk program magang bersertifikat, rekrutmen, dan hilirisasi paten.',
                'image' => asset('images/lab_4.jpg'),
                'imageAlt' => 'Pusat Layanan Karir dan Inkubator Inovasi',
            ],
        ];
    }
}
