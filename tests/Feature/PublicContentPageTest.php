<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\Laboratory;
use App\Models\LabSchedule;
use App\Models\Post;
use App\Models\SiteProfile;
use App\Models\StudyProgram;
use App\Models\User;
use App\Support\MediaUrl;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicContentPageTest extends TestCase
{
    use RefreshDatabase;

    private User $author;

    protected function setUp(): void
    {
        parent::setUp();

        $this->author = User::factory()->create([
            'name' => 'Penulis Portal Database',
        ]);
    }

    public function test_semua_halaman_publik_aman_dibuka_saat_database_kosong(): void
    {
        $urls = [
            '/',
            '/profil',
            '/berita',
            '/pengumuman',
            '/program-studi',
            '/fasilitas',
            '/laboratorium',
            '/jadwal-lab',
        ];

        foreach ($urls as $url) {
            $this->get($url)->assertOk();
        }

        $this->get('/')->assertSee('Belum ada berita yang diterbitkan.');
    }

    public function test_beranda_mengambil_seluruh_konten_dari_database_bukan_data_contoh(): void
    {
        SiteProfile::factory()->create([
            'dean_name' => 'Prof. Ir. Dekan Database, Ph.D.',
            'dean_photo' => 'images/dekan_portrait.jpg',
            'greeting' => 'Sambutan resmi dari tabel profil database.',
            'vision' => 'Visi fakultas dari database untuk tahun 2045.',
            'mission' => "Misi pertama dari database\nMisi kedua dari database",
        ]);

        $prodiSatu = StudyProgram::factory()->create([
            'name' => 'S1 Rekayasa Basis Data',
            'slug' => 's1-rekayasa-basis-data',
            'degree' => 'S1',
            'description' => 'Program studi unggulan basis data terdistribusi.',
        ]);
        $prodiDua = StudyProgram::factory()->create([
            'name' => 'D3 Teknik Basis Data',
            'slug' => 'd3-teknik-basis-data',
            'degree' => 'D3',
            'description' => 'Program vokasi pengelolaan basis data.',
        ]);

        Laboratory::factory()->for($prodiSatu)->create(['name' => 'Lab Pendukung Prodi Satu A']);
        Laboratory::factory()->for($prodiSatu)->create(['name' => 'Lab Pendukung Prodi Satu B']);
        Laboratory::factory()->for($prodiDua)->create([
            'name' => 'Lab Sorotan Basis Data',
            'location' => 'Gedung Data Lantai 3',
            'head_name' => 'Dr. Kepala Lab Database',
            'capacity' => 32,
        ]);

        Facility::factory()->create(['name' => 'Pusat Data Kampus Database', 'description' => 'Fasilitas pusat data fakultas.']);
        Facility::factory()->create(['name' => 'Ruang Kolaborasi Database']);

        // Berita lama (indeks ke-4 terbaru) tidak boleh ikut tampil di 3 kartu beranda.
        $this->createPost('Berita Database Edisi Keempat Lama', '2026-02-01 08:00:00');
        $this->createPost('Berita Database Edisi Ketiga', '2026-02-03 08:00:00');
        $this->createPost('Berita Database Edisi Kedua', '2026-02-04 08:00:00');
        $this->createPost('Berita Database Edisi Pertama', '2026-02-05 08:00:00');

        Announcement::factory()->create([
            'user_id' => $this->author->id,
            'title' => 'Pengumuman Database Terbaru',
            'body' => '<p>Isi pengumuman database terbaru.</p>',
            'published_at' => '2026-02-05 08:00:00',
        ]);
        Announcement::factory()->draft()->create([
            'user_id' => $this->author->id,
            'title' => 'Pengumuman Draf Tidak Tampil',
        ]);

        LabSchedule::factory()->create([
            'laboratory_id' => Laboratory::query()->firstOrFail()->id,
            'date' => now()->addDays(3)->toDateString(),
            'status' => LabSchedule::STATUS_TERJADWAL,
        ]);

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Prof. Ir. Dekan Database, Ph.D.')
            ->assertSee('Sambutan resmi dari tabel profil database.')
            ->assertSee('Visi fakultas dari database untuk tahun 2045.')
            ->assertSee('Misi pertama dari database')
            ->assertSee('Misi kedua dari database')
            ->assertSee('Berita Database Edisi Pertama')
            ->assertSee('Berita Database Edisi Kedua')
            ->assertSee('Berita Database Edisi Ketiga')
            ->assertDontSee('Berita Database Edisi Keempat Lama')
            ->assertSee('Pengumuman Database Terbaru')
            ->assertDontSee('Pengumuman Draf Tidak Tampil')
            ->assertSee('S1 Rekayasa Basis Data')
            ->assertSee('D3 Teknik Basis Data')
            ->assertSee('Pusat Data Kampus Database')
            ->assertSee('Lab Sorotan Basis Data')
            ->assertSee('Gedung Data Lantai 3')
            ->assertSee('Dr. Kepala Lab Database')
            ->assertSee('Kapasitas: 32 Mahasiswa')
            ->assertSee('Jadwal Lab Mendatang')
            ->assertDontSee('Akreditasi Unggul')
            ->assertDontSee('src=""', false);

        $stats = $response->viewData('heroStats');
        $this->assertSame('2', $stats[0]['value']);
        $this->assertSame('3', $stats[1]['value']);
        $this->assertSame('2', $stats[2]['value']);
        $this->assertSame('1', $stats[3]['value']);
    }

    public function test_konten_berita_dan_pengumuman_belum_terbit_disembunyikan_dan_detailnya_404(): void
    {
        $draftPost = $this->createPost('Berita Draf Belum Terbit', null, 'berita-draf-belum-terbit');
        $futurePost = $this->createPost('Berita Jadwal Tanggal Depan', now()->addDays(4)->format('Y-m-d H:i:s'), 'berita-jadwal-depan');
        $publishedPost = $this->createPost('Berita Sudah Terbit Resmi', '2026-01-10 08:00:00', 'berita-sudah-terbit-resmi');

        $draftAnn = Announcement::factory()->draft()->create([
            'user_id' => $this->author->id,
            'title' => 'Pengumuman Draf Internal',
            'slug' => 'pengumuman-draf-internal',
        ]);
        $futureAnn = Announcement::factory()->create([
            'user_id' => $this->author->id,
            'title' => 'Pengumuman Masa Mendatang',
            'slug' => 'pengumuman-masa-mendatang',
            'published_at' => now()->addWeek(),
        ]);
        $publishedAnn = Announcement::factory()->published()->create([
            'user_id' => $this->author->id,
            'title' => 'Pengumuman Resmi Terbit',
            'slug' => 'pengumuman-resmi-terbit',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Berita Sudah Terbit Resmi')
            ->assertDontSee('Berita Draf Belum Terbit')
            ->assertDontSee('Berita Jadwal Tanggal Depan')
            ->assertSee('Pengumuman Resmi Terbit')
            ->assertDontSee('Pengumuman Draf Internal')
            ->assertDontSee('Pengumuman Masa Mendatang');

        $this->get('/berita')
            ->assertOk()
            ->assertSee('Berita Sudah Terbit Resmi')
            ->assertDontSee('Berita Draf Belum Terbit')
            ->assertDontSee('Berita Jadwal Tanggal Depan');

        $this->get('/berita/'.$publishedPost->slug)->assertOk();
        $this->get('/berita/'.$draftPost->slug)->assertNotFound();
        $this->get('/berita/'.$futurePost->slug)->assertNotFound();

        $this->get('/pengumuman')
            ->assertOk()
            ->assertSee('Pengumuman Resmi Terbit')
            ->assertDontSee('Pengumuman Draf Internal')
            ->assertDontSee('Pengumuman Masa Mendatang');

        $this->get('/pengumuman/'.$publishedAnn->slug)->assertOk();
        $this->get('/pengumuman/'.$draftAnn->slug)->assertNotFound();
        $this->get('/pengumuman/'.$futureAnn->slug)->assertNotFound();
    }

    public function test_berita_dapat_dicari_difilter_tahun_dan_terpaginasi_dengan_query_string(): void
    {
        for ($i = 1; $i <= 8; $i++) {
            $this->createPost("Laporan Robotika Tahun Ini Nomor {$i}", "2026-03-{$this->pad($i + 10)} 09:00:00");
        }

        for ($i = 1; $i <= 2; $i++) {
            $this->createPost("Arsip Robotika Tahun Lalu Nomor {$i}", "2025-11-{$this->pad($i + 5)} 09:00:00");
        }

        for ($i = 1; $i <= 3; $i++) {
            $this->createPost("Pengabdian Masyarakat Desa Nomor {$i}", "2026-01-{$this->pad($i)} 09:00:00");
        }

        // Berita draf dengan kata kunci tidak ikut terhitung di pencarian.
        $this->createPost('Laporan Robotika Draf Rahasia', null);

        $index = $this->get('/berita');
        $index->assertOk()
            ->assertSee('Halaman 1 dari 3')
            ->assertSee('Laporan Robotika Tahun Ini Nomor 8')
            ->assertDontSee('Laporan Robotika Draf Rahasia');

        $this->assertSame(13, $index->viewData('paginator')->total());
        $this->assertSame(6, $index->viewData('paginator')->count());

        $pageTwo = $this->get('/berita?page=2');
        $pageTwo->assertOk()->assertSee('Halaman 2 dari 3');
        $this->assertSame(2, $pageTwo->viewData('paginator')->currentPage());

        // Pencarian tidak peka huruf besar/kecil (LOWER LIKE).
        $search = $this->get('/berita?q=ROBOTIKA');
        $search->assertOk();
        $searchPaginator = $search->viewData('paginator');
        $this->assertSame(10, $searchPaginator->total());
        $this->assertSame(2, $searchPaginator->lastPage());
        $this->assertQueryContains($searchPaginator->nextPageUrl(), ['q' => 'ROBOTIKA', 'page' => '2']);
        $search->assertSee($searchPaginator->nextPageUrl());

        // Filter tahun dan kata kunci bekerja bersamaan serta dibawa ke halaman 2.
        $filtered = $this->get('/berita?'.http_build_query(['q' => 'robotika', 'tahun' => '2025']));
        $filtered->assertOk()
            ->assertSee('Arsip Robotika Tahun Lalu Nomor 1')
            ->assertDontSee('Laporan Robotika Tahun Ini Nomor 1');
        $this->assertSame(2, $filtered->viewData('paginator')->total());
        $this->assertSame(['2026', '2025'], $filtered->viewData('years'));

        $filteredYearNow = $this->get('/berita?'.http_build_query(['q' => 'robotika', 'tahun' => '2026']));
        $paginatorNow = $filteredYearNow->viewData('paginator');
        $this->assertSame(8, $paginatorNow->total());
        $this->assertSame(2, $paginatorNow->lastPage());
        $this->assertQueryContains($paginatorNow->nextPageUrl(), [
            'q' => 'robotika',
            'tahun' => '2026',
            'page' => '2',
        ]);
        $filteredYearNow->assertSee($paginatorNow->nextPageUrl());

        $this->get('/berita?q=robotika&tahun=2026&page=2')
            ->assertOk()
            ->assertSee('Halaman 2 dari 2');

        $this->get('/berita?q=katakunci-tidak-ada')
            ->assertOk()
            ->assertSee('Berita tidak ditemukan');
    }

    public function test_detail_berita_menampilkan_penulis_tanggal_gambar_konten_aman_dan_berita_terkait(): void
    {
        $target = $this->createPost(
            'Peresmian Pusat Data Fakultas',
            '2026-03-05 08:00:00',
            'peresmian-pusat-data-fakultas',
            [
                'body' => '<p onclick="alert(1)">Isi paragraf database yang aman.</p><script>alert("xss")</script><ul><li>Poin kegiatan utama</li></ul>',
                'image' => 'posts/unggahan-pusat-data.jpg',
            ]
        );

        for ($i = 1; $i <= 4; $i++) {
            $this->createPost("Berita Terkait Terbit Nomor {$i}", "2026-02-{$this->pad(20 - $i)} 08:00:00");
        }
        $this->createPost('Berita Terkait Draf Tidak Boleh Ada', null);
        $this->createPost('Berita Terkait Masa Depan Tidak Boleh Ada', now()->addDays(10)->format('Y-m-d H:i:s'));

        $response = $this->get('/berita/'.$target->slug);

        $response->assertOk()
            ->assertSee('Peresmian Pusat Data Fakultas')
            ->assertSee('5 Maret 2026')
            ->assertSee('Penulis Portal Database')
            ->assertSee('Isi paragraf database yang aman.')
            ->assertSee('Poin kegiatan utama')
            ->assertSee(MediaUrl::url('posts/unggahan-pusat-data.jpg'))
            ->assertSee('Berita Terkait')
            ->assertDontSee('src=""', false);

        // Konten berbahaya disanitasi sebelum dirender.
        $response->assertDontSee('<script>alert("xss")</script>', false)
            ->assertDontSee('onclick=', false);

        $related = $response->viewData('relatedNews');
        $this->assertCount(3, $related);
        $this->assertFalse($related->contains('id', $target->id));
        foreach ($related as $relatedItem) {
            $this->assertNotNull($relatedItem->published_at);
            $this->assertTrue($relatedItem->published_at->lte(now()));
        }

        // Path aset bawaan dan fallback gambar null tetap menghasilkan URL valid.
        $assetPost = $this->createPost('Berita Gambar Aset Lokal', '2026-01-02 08:00:00', 'berita-gambar-aset', ['image' => 'images/berita_2.jpg']);
        $this->get('/berita/'.$assetPost->slug)
            ->assertOk()
            ->assertSee(asset('images/berita_2.jpg'));

        $noImagePost = $this->createPost('Berita Tanpa Gambar Sama Sekali', '2026-01-01 08:00:00', 'berita-tanpa-gambar', ['image' => null]);
        $this->get('/berita/'.$noImagePost->slug)
            ->assertOk()
            ->assertDontSee('src=""', false)
            ->assertDontSee('Berita Terkait Draf Tidak Boleh Ada')
            ->assertDontSee('Berita Terkait Masa Depan Tidak Boleh Ada');

        $this->get('/berita/slug-berita-tidak-ada')->assertNotFound();
    }

    public function test_pengumuman_dapat_dicari_dan_terpaginasi_dari_database(): void
    {
        for ($i = 1; $i <= 7; $i++) {
            Announcement::factory()->create([
                'user_id' => $this->author->id,
                'title' => $i === 7 ? 'Jadwal YUDISIUM Periode Utama' : "Pengumuman Yudisium Nomor {$i}",
                'slug' => "pengumuman-yudisium-{$i}",
                'body' => '<p>Informasi resmi jadwal akademik fakultas.</p>',
                'published_at' => "2026-02-{$this->pad(10 + $i)} 08:00:00",
            ]);
        }

        for ($i = 1; $i <= 2; $i++) {
            Announcement::factory()->create([
                'user_id' => $this->author->id,
                'title' => "Pemeliharaan Jaringan Server {$i}",
                'slug' => "pengumuman-pemeliharaan-{$i}",
                'body' => '<p>Perbaikan jaringan gedung.</p>',
                'published_at' => '2026-01-15 08:00:00',
            ]);
        }

        $index = $this->get('/pengumuman');
        $index->assertOk()
            ->assertSee('Pengumuman Akademik')
            ->assertSee('Halaman 1 dari 2')
            ->assertSee('Jadwal YUDISIUM Periode Utama');
        $this->assertSame(9, $index->viewData('paginator')->total());

        $search = $this->get('/pengumuman?q=yudisium');
        $search->assertOk()
            ->assertSee('Halaman 1 dari 2')
            ->assertDontSee('Pemeliharaan Jaringan Server');
        $paginator = $search->viewData('paginator');
        $this->assertSame(7, $paginator->total());
        $this->assertQueryContains($paginator->nextPageUrl(), ['q' => 'yudisium', 'page' => '2']);
        $search->assertSee($paginator->nextPageUrl());

        $this->get('/pengumuman?q=yudisium&page=2')
            ->assertOk()
            ->assertSee('Halaman 2 dari 2');

        $this->get('/pengumuman/pengumuman-yudisium-7')
            ->assertOk()
            ->assertSee('Jadwal YUDISIUM Periode Utama')
            ->assertSee('Informasi resmi jadwal akademik fakultas.')
            ->assertSee('Penulis Portal Database');

        $this->get('/pengumuman/slug-pengumuman-tidak-ada')->assertNotFound();
    }

    public function test_profil_mengambil_sambutan_visi_misi_dan_statistik_dari_database(): void
    {
        $profile = SiteProfile::factory()->create([
            'dean_name' => 'Ir. Dekan Pertama Database, M.T.',
            'dean_photo' => 'profil/foto-dekan-baru.jpg',
            'greeting' => 'Sambutan awal dari database.',
            'vision' => 'Visi awal dari database fakultas.',
            'mission' => "Misi database pertama\nMisi database kedua\nMisi database ketiga",
        ]);

        $programs = collect([
            StudyProgram::factory()->create(['name' => 'S1 Prodi Database Alpha']),
            StudyProgram::factory()->create(['name' => 'S1 Prodi Database Beta']),
            StudyProgram::factory()->create(['name' => 'D3 Prodi Database Gamma', 'degree' => 'D3']),
        ]);

        Laboratory::factory()->for($programs[0])->count(3)->create();
        Laboratory::factory()->for($programs[1])->count(1)->create();
        Facility::factory()->count(2)->create();

        $response = $this->get('/profil');

        $response->assertOk()
            ->assertSee('Ir. Dekan Pertama Database, M.T.')
            ->assertSee('Sambutan awal dari database.')
            ->assertSee('Visi awal dari database fakultas.')
            ->assertSee('Misi database pertama')
            ->assertSee('Misi database kedua')
            ->assertSee('Misi database ketiga')
            ->assertSee('S1 Prodi Database Alpha')
            ->assertSee(MediaUrl::url('profil/foto-dekan-baru.jpg'))
            ->assertDontSee('Wakil Dekan');

        $stats = $response->viewData('stats');
        $this->assertSame(['3', '4', '2'], array_column($stats, 'value'));

        // Perubahan langsung di database langsung tercermin di halaman publik.
        $profile->update(['dean_name' => 'Prof. Dekan Pengganti Database']);
        $this->get('/profil')
            ->assertOk()
            ->assertSee('Prof. Dekan Pengganti Database')
            ->assertDontSee('Ir. Dekan Pertama Database, M.T.');
    }

    public function test_program_studi_dapat_difilter_jenjang_kata_kunci_dan_terpaginasi(): void
    {
        for ($i = 1; $i <= 8; $i++) {
            StudyProgram::factory()->create([
                'name' => "S1 Teknik Komputasi {$i}",
                'slug' => "s1-teknik-komputasi-{$i}",
                'degree' => 'S1',
                'description' => 'Kurikulum rekayasa piranti lunak modern.',
            ]);
        }

        for ($i = 1; $i <= 3; $i++) {
            StudyProgram::factory()->create([
                'name' => "D3 Teknik Terapan {$i}",
                'slug' => "d3-teknik-terapan-{$i}",
                'degree' => 'D3',
                'description' => 'Pendidikan vokasi terapan industri.',
            ]);
        }

        StudyProgram::factory()->create([
            'name' => 'S2 Magister Rekayasa Sistem',
            'slug' => 's2-magister-rekayasa-sistem',
            'degree' => 'S2',
            'description' => 'Program pascasarjana riset sistem.',
        ]);

        $index = $this->get('/program-studi');
        $index->assertOk()
            ->assertSee('Halaman 1 dari 2');
        $this->assertSame(12, $index->viewData('paginator')->total());
        $this->assertSame(6, $index->viewData('paginator')->count());

        $this->get('/program-studi?page=2')
            ->assertOk()
            ->assertSee('Halaman 2 dari 2');

        $degreeFilter = $this->get('/program-studi?filter=D3');
        $degreeFilter->assertOk()
            ->assertSee('D3 Teknik Terapan 1')
            ->assertDontSee('S1 Teknik Komputasi 1');
        $this->assertSame(3, $degreeFilter->viewData('paginator')->total());

        // Filter jenjang tidak peka huruf besar/kecil.
        $this->assertSame(3, $this->get('/program-studi?filter=d3')->viewData('paginator')->total());

        // Kombinasi filter jenjang + pencarian mempertahankan keduanya di URL paginasi.
        $combined = $this->get('/program-studi?'.http_build_query(['filter' => 'S1', 'q' => 'piranti lunak']));
        $combined->assertOk()
            ->assertSee('Halaman 1 dari 2')
            ->assertDontSee('D3 Teknik Terapan');
        $combinedPaginator = $combined->viewData('paginator');
        $this->assertSame(8, $combinedPaginator->total());
        $this->assertQueryContains($combinedPaginator->nextPageUrl(), [
            'filter' => 'S1',
            'q' => 'piranti lunak',
            'page' => '2',
        ]);
        $combined->assertSee($combinedPaginator->nextPageUrl());

        $this->get('/program-studi?'.http_build_query(['filter' => 'S1', 'q' => 'piranti lunak', 'page' => 2]))
            ->assertOk()
            ->assertSee('Halaman 2 dari 2');

        $this->get('/program-studi?q=pascasarjana')
            ->assertOk()
            ->assertSee('S2 Magister Rekayasa Sistem')
            ->assertDontSee('D3 Teknik Terapan');
    }

    public function test_detail_program_studi_menampilkan_data_database_dan_laboratorium_terkait(): void
    {
        $program = StudyProgram::factory()->create([
            'name' => 'S1 Teknik Komputasi Awan',
            'slug' => 's1-teknik-komputasi-awan',
            'degree' => 'S1',
            'description' => 'Deskripsi lengkap prodi komputasi awan dari database.',
            'image' => 'prodi/gambar-prodi.jpg',
        ]);
        $otherProgram = StudyProgram::factory()->create([
            'name' => 'S1 Prodi Tetangga',
            'slug' => 's1-prodi-tetangga',
        ]);

        Laboratory::factory()->for($program)->create(['name' => 'Lab Awan Distribusi Alpha']);
        Laboratory::factory()->for($program)->create(['name' => 'Lab Awan Distribusi Beta']);
        Laboratory::factory()->for($otherProgram)->create(['name' => 'Lab Rahasia Prodi Lain']);

        $response = $this->get('/program-studi/s1-teknik-komputasi-awan');

        $response->assertOk()
            ->assertSee('S1 Teknik Komputasi Awan')
            ->assertSee('Jenjang S1')
            ->assertSee('Deskripsi lengkap prodi komputasi awan dari database.')
            ->assertSee('Lab Awan Distribusi Alpha')
            ->assertSee('Lab Awan Distribusi Beta')
            ->assertSee(route('laboratorium.index', ['prodi' => 's1-teknik-komputasi-awan']))
            ->assertSee(MediaUrl::url('prodi/gambar-prodi.jpg'))
            ->assertDontSee('Lab Rahasia Prodi Lain')
            ->assertDontSee('Akreditasi')
            ->assertDontSee('Struktur Mata Kuliah Inti');

        $this->get('/program-studi/slug-prodi-tidak-ada')->assertNotFound();
    }

    public function test_fasilitas_dapat_dicari_dan_terpaginasi_dari_database(): void
    {
        for ($i = 1; $i <= 7; $i++) {
            Facility::factory()->create([
                'name' => "Studio Kreatif Fasilitas {$i}",
                'slug' => "studio-kreatif-fasilitas-{$i}",
                'description' => 'Ruang belajar kolaboratif mahasiswa.',
                'image' => $i === 1 ? 'fasilitas/studio-unggahan.jpg' : null,
            ]);
        }

        Facility::factory()->create([
            'name' => 'Ruang Server Pusat Fakultas',
            'slug' => 'ruang-server-pusat-fakultas',
            'description' => 'Pusat pengelolaan server dan jaringan.',
        ]);

        $index = $this->get('/fasilitas');
        $index->assertOk()
            ->assertSee('Fasilitas Kampus')
            ->assertSee('Halaman 1 dari 2')
            ->assertSee(MediaUrl::url('fasilitas/studio-unggahan.jpg'))
            ->assertDontSee('src=""', false);
        $this->assertSame(8, $index->viewData('paginator')->total());

        $search = $this->get('/fasilitas?q=studio+kreatif');
        $search->assertOk()
            ->assertSee('Halaman 1 dari 2')
            ->assertDontSee('Ruang Server Pusat Fakultas');
        $paginator = $search->viewData('paginator');
        $this->assertSame(7, $paginator->total());
        $this->assertQueryContains($paginator->nextPageUrl(), ['q' => 'studio kreatif', 'page' => '2']);
        $search->assertSee($paginator->nextPageUrl());

        $this->get('/fasilitas?q=studio+kreatif&page=2')
            ->assertOk()
            ->assertSee('Halaman 2 dari 2');

        $this->get('/fasilitas?q=fasilitas-gaib-xyz')
            ->assertOk()
            ->assertSee('Fasilitas tidak ditemukan');
    }

    public function test_detail_berita_dan_pengumuman_tetap_200_dengan_tag_html_void_dan_fragment_kosong(): void
    {
        $body = '<p>Paragraf pembuka aman.</p><img src="ilustrasi.jpg" onerror="alert(1)"><hr>'
            .'<div><script>alert("xss")</script></div><div></div>'
            .'<p>Paragraf penutup tetap tampil.</p>';

        $post = $this->createPost('Berita Dengan Tag Media', '2026-03-05 08:00:00', 'berita-dengan-tag-media', [
            'body' => $body,
        ]);

        $announcement = Announcement::factory()->create([
            'user_id' => $this->author->id,
            'title' => 'Pengumuman Dengan Tag Media',
            'slug' => 'pengumuman-dengan-tag-media',
            'body' => $body,
            'published_at' => '2026-03-05 08:00:00',
        ]);

        $expectedCleanBody = '<p>Paragraf pembuka aman.</p><p>Paragraf penutup tetap tampil.</p>';
        $this->assertSame($expectedCleanBody, \App\Support\RichText::toHtml($body));

        $this->get('/berita/'.$post->slug)
            ->assertOk()
            ->assertSee($expectedCleanBody, false)
            ->assertSee('Paragraf pembuka aman.')
            ->assertSee('Paragraf penutup tetap tampil.')
            ->assertDontSee('ilustrasi.jpg', false)
            ->assertDontSee('onerror', false);

        $this->get('/pengumuman/'.$announcement->slug)
            ->assertOk()
            ->assertSee($expectedCleanBody, false)
            ->assertSee('Paragraf pembuka aman.')
            ->assertSee('Paragraf penutup tetap tampil.')
            ->assertDontSee('ilustrasi.jpg', false)
            ->assertDontSee('onerror', false);
    }

    public function test_jadwal_mendatang_dan_jadwal_terbit_menggunakan_zona_waktu_wib(): void
    {
        $this->assertSame('Asia/Jakarta', config('app.timezone'));

        // Pukul 01.00 WIB tanggal 30 Desember = pukul 18.00 UTC tanggal 29 Desember.
        \Illuminate\Support\Carbon::setTestNow(\Illuminate\Support\Carbon::parse('2026-12-29 18:00:00', 'UTC'));

        try {
            $lab = Laboratory::factory()->create();
            LabSchedule::factory()->for($lab)->create([
                'date' => '2026-12-29',
                'start_time' => '08:00:00',
                'end_time' => '10:00:00',
                'status' => LabSchedule::STATUS_TERJADWAL,
            ]);
            $todaySchedule = LabSchedule::factory()->for($lab)->create([
                'date' => '2026-12-30',
                'start_time' => '08:00:00',
                'end_time' => '10:00:00',
                'status' => LabSchedule::STATUS_TERJADWAL,
            ]);

            $upcomingIds = LabSchedule::upcoming()->pluck('id');
            $this->assertTrue($upcomingIds->contains($todaySchedule->id), 'Jadwal hari ini (30 Des WIB) harus dihitung sebagai jadwal mendatang.');

            $this->createPost('Berita Terbit Pagi WIB', '2026-12-30 00:30:00', 'berita-terbit-pagi-wib');
            $this->assertTrue(
                Post::published()->where('slug', 'berita-terbit-pagi-wib')->exists(),
                'Berita terjadwal 00.30 WIB harus sudah tayang pukul 01.00 WIB, bukan menunggu UTC.'
            );
        } finally {
            \Illuminate\Support\Carbon::setTestNow();
        }
    }

    /**
     * @param array<string, mixed> $overrides
     */
    private function createPost(string $title, ?string $publishedAt, ?string $slug = null, array $overrides = []): Post
    {
        return Post::factory()->create(array_merge([
            'user_id' => $this->author->id,
            'title' => $title,
            'slug' => $slug ?? str_replace(' ', '-', mb_strtolower($title)).'-'.uniqid(),
            'excerpt' => 'Ringkasan singkat untuk '.$title,
            'body' => '<p>Isi lengkap untuk '.$title.'</p>',
            'published_at' => $publishedAt,
        ], $overrides));
    }

    private function pad(int $number): string
    {
        return str_pad((string) $number, 2, '0', STR_PAD_LEFT);
    }

    /**
     * @param array<string, string> $expected
     */
    private function assertQueryContains(string $url, array $expected): void
    {
        parse_str((string) parse_url($url, PHP_URL_QUERY), $query);

        foreach ($expected as $key => $value) {
            $this->assertSame($value, (string) ($query[$key] ?? ''), "Query string '{$key}' tidak cocok pada URL {$url}");
        }
    }
}
