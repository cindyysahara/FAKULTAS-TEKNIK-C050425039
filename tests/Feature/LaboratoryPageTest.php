<?php

namespace Tests\Feature;

use App\Models\Laboratory;
use App\Models\LabSchedule;
use App\Models\StudyProgram;
use App\Support\MediaUrl;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaboratoryPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_direktori_laboratorium_terpaginasi_dan_membaca_database(): void
    {
        $program = StudyProgram::factory()->create([
            'name' => 'S1 Teknik Sistem Database',
            'slug' => 's1-teknik-sistem-database',
        ]);

        for ($i = 1; $i <= 8; $i++) {
            Laboratory::factory()->for($program)->create([
                'name' => 'Lab Rekayasa Terpadu Nomor '.str_pad((string) $i, 2, '0', STR_PAD_LEFT),
            ]);
        }

        $response = $this->get('/laboratorium');

        $response->assertOk()
            ->assertSee('Direktori Laboratorium')
            ->assertSee('Menampilkan 6 dari 8 laboratorium')
            ->assertSee('Halaman 1 dari 2')
            ->assertSee('Lab Rekayasa Terpadu Nomor 01')
            ->assertSee('Cari Laboratorium');

        $paginator = $response->viewData('paginator');
        $this->assertSame(6, $paginator->count());
        $this->assertSame(8, $paginator->total());
        $response->assertSee($paginator->nextPageUrl());

        $pageTwo = $this->get('/laboratorium?page=2');
        $pageTwo->assertOk()
            ->assertSee('Halaman 2 dari 2')
            ->assertSee('Lab Rekayasa Terpadu Nomor 07');
        $this->assertSame(2, $pageTwo->viewData('paginator')->currentPage());
        $this->assertSame(2, $pageTwo->viewData('paginator')->count());
    }

    public function test_direktori_laboratorium_dapat_dicari_dan_difilter_prodi_slug_dengan_paginasi(): void
    {
        $prodiSipil = StudyProgram::factory()->create([
            'name' => 'S1 Teknik Sipil Terapan',
            'slug' => 's1-teknik-sipil-terapan',
        ]);
        $prodiMesin = StudyProgram::factory()->create([
            'name' => 'S1 Teknik Mesin Produksi',
            'slug' => 's1-teknik-mesin-produksi',
        ]);

        for ($i = 1; $i <= 7; $i++) {
            Laboratory::factory()->for($prodiSipil)->create([
                'name' => "Lab Struktur Sipil {$i}",
                'location' => 'Gedung Sipil Lantai 2',
                'head_name' => 'Dr. Kepala Struktur Sipil',
            ]);
        }

        for ($i = 1; $i <= 2; $i++) {
            Laboratory::factory()->for($prodiMesin)->create([
                'name' => "Lab Termodinamika Mesin {$i}",
                'location' => 'Gedung Mesin Lantai 1',
                'head_name' => 'Ir. Kepala Energi Mesin',
            ]);
        }

        $this->get('/laboratorium?q=struktur+sipil')
            ->assertOk()
            ->assertSee('Lab Struktur Sipil 1')
            ->assertDontSee('Lab Termodinamika Mesin 1');

        // Pencarian juga mencakup lokasi dan nama kepala laboratorium (case-insensitive).
        $this->assertSame(7, $this->get('/laboratorium?q=GEDUNG+SIPIL')->viewData('paginator')->total());
        $this->assertSame(7, $this->get('/laboratorium?q=kepala+struktur')->viewData('paginator')->total());

        $prodiFilter = $this->get('/laboratorium?prodi=s1-teknik-sipil-terapan');
        $prodiFilter->assertOk()
            ->assertSee('Lab Struktur Sipil 1')
            ->assertDontSee('Lab Termodinamika Mesin');
        $this->assertSame(7, $prodiFilter->viewData('paginator')->total());

        $combined = $this->get('/laboratorium?'.http_build_query([
            'prodi' => 's1-teknik-sipil-terapan',
            'q' => 'struktur',
        ]));
        $combined->assertOk()->assertSee('Halaman 1 dari 2');
        $paginator = $combined->viewData('paginator');
        $this->assertSame(7, $paginator->total());
        $this->assertQueryContains($paginator->nextPageUrl(), [
            'prodi' => 's1-teknik-sipil-terapan',
            'q' => 'struktur',
            'page' => '2',
        ]);
        $combined->assertSee($paginator->nextPageUrl());

        $pageTwo = $this->get('/laboratorium?prodi=s1-teknik-sipil-terapan&q=struktur&page=2');
        $pageTwo->assertOk()->assertSee('Halaman 2 dari 2');
        $this->assertSame(2, $pageTwo->viewData('paginator')->currentPage());
        $this->assertSame(1, $pageTwo->viewData('paginator')->count());

        // Slug prodi yang tidak dikenal dikembalikan ke filter semua.
        $unknownProdi = $this->get('/laboratorium?prodi=slug-prodi-ngawur');
        $this->assertSame('all', $unknownProdi->viewData('filters')['prodi']);
        $this->assertSame(9, $unknownProdi->viewData('paginator')->total());

        $this->get('/laboratorium?q=tidak-ada-lab-ini-sama-sekali')
            ->assertOk()
            ->assertSee('Laboratorium tidak ditemukan');
    }

    public function test_detail_laboratorium_menampilkan_data_database_dan_hanya_jadwal_lab_itu(): void
    {
        $program = StudyProgram::factory()->create([
            'name' => 'S1 Rekayasa Otomasi Database',
            'slug' => 's1-rekayasa-otomasi-database',
        ]);
        $otherProgram = StudyProgram::factory()->create();

        $lab = Laboratory::factory()->for($program)->create([
            'name' => 'Lab Otomasi Presisi Database',
            'slug' => 'lab-otomasi-presisi-database',
            'description' => 'Deskripsi laboratorium dari kolom database.',
            'location' => 'Gedung C, Lantai 4 (Ruang C-401)',
            'head_name' => 'Dr. Eng. Kepala Lab Database',
            'capacity' => 28,
            'image' => 'laboratories/foto-lab-unggahan.jpg',
        ]);
        $otherLab = Laboratory::factory()->for($otherProgram)->create([
            'name' => 'Lab Sebelah Berbeda Prodi',
        ]);

        LabSchedule::factory()->for($lab)->create([
            'activity' => 'Praktikum Khusus Lab Otomasi Satu',
            'borrower' => 'Dr. Dosen Pengampu Satu',
            'date' => '2026-09-10',
            'start_time' => '08:00:00',
            'end_time' => '10:00:00',
            'status' => LabSchedule::STATUS_TERJADWAL,
        ]);
        LabSchedule::factory()->for($lab)->create([
            'activity' => 'Praktikum Khusus Lab Otomasi Dua',
            'borrower' => 'Dr. Dosen Pengampu Dua',
            'date' => '2026-09-11',
            'start_time' => '13:00:00',
            'end_time' => '15:00:00',
            'status' => LabSchedule::STATUS_SELESAI,
        ]);
        LabSchedule::factory()->for($otherLab)->create([
            'activity' => 'Kegiatan Rahasia Milik Lab Lain',
        ]);

        $response = $this->get('/laboratorium/lab-otomasi-presisi-database');

        $response->assertOk()
            ->assertSee('Lab Otomasi Presisi Database')
            ->assertSee('S1 Rekayasa Otomasi Database')
            ->assertSee('Deskripsi laboratorium dari kolom database.')
            ->assertSee('Gedung C, Lantai 4 (Ruang C-401)')
            ->assertSee('Dr. Eng. Kepala Lab Database')
            ->assertSee('28 Mahasiswa')
            ->assertSee(MediaUrl::url('laboratories/foto-lab-unggahan.jpg'))
            ->assertSee('Praktikum Khusus Lab Otomasi Satu')
            ->assertSee('Praktikum Khusus Lab Otomasi Dua')
            ->assertSee('Dr. Dosen Pengampu Satu')
            ->assertSee('08.00 - 10.00 WIB')
            ->assertSee('10 September 2026')
            ->assertSee(route('jadwal-lab.index', ['lab' => 'lab-otomasi-presisi-database']))
            ->assertDontSee('Kegiatan Rahasia Milik Lab Lain')
            ->assertDontSee('Lab Sebelah Berbeda Prodi')
            ->assertDontSee('Laboran / Teknisi')
            ->assertDontSee('Jam Operasional');

        $schedules = $response->viewData('schedules');
        $this->assertCount(2, $schedules);
        $this->assertTrue($schedules->every(fn (LabSchedule $item): bool => $item->laboratory_id === $lab->id));

        $this->get('/laboratorium/slug-yang-tidak-ada')->assertNotFound();
    }

    public function test_jadwal_lab_dapat_difilter_lab_dan_tanggal_dengan_paginasi_tanpa_form_pengajuan(): void
    {
        $labA = Laboratory::factory()->create([
            'name' => 'Lab Jadwal Utama A',
            'slug' => 'lab-jadwal-utama-a',
        ]);
        $labB = Laboratory::factory()->create([
            'name' => 'Lab Jadwal Pendukung B',
            'slug' => 'lab-jadwal-pendukung-b',
        ]);

        for ($i = 1; $i <= 10; $i++) {
            LabSchedule::factory()->for($labA)->create([
                'activity' => 'Kegiatan Terjadwal Lab A '.str_pad((string) $i, 2, '0', STR_PAD_LEFT),
                'borrower' => 'Peminjam Lab A '.$i,
                'date' => '2026-10-15',
                'start_time' => str_pad((string) (7 + $i), 2, '0', STR_PAD_LEFT).':00:00',
                'end_time' => str_pad((string) (8 + $i), 2, '0', STR_PAD_LEFT).':00:00',
                'status' => $i === 1 ? LabSchedule::STATUS_BATAL : LabSchedule::STATUS_TERJADWAL,
            ]);
        }

        for ($i = 1; $i <= 2; $i++) {
            LabSchedule::factory()->for($labA)->create([
                'activity' => 'Kegiatan Tanggal Lain Lab A '.$i,
                'date' => '2026-10-16',
            ]);
        }

        for ($i = 1; $i <= 3; $i++) {
            LabSchedule::factory()->for($labB)->create([
                'activity' => 'Kegiatan Milik Lab B '.$i,
                'date' => '2026-10-15',
            ]);
        }

        $index = $this->get('/jadwal-lab');
        $index->assertOk()
            ->assertSee('Jadwal Pinjam Laboratorium')
            ->assertSee('Filter Laboratorium')
            ->assertSee('Filter Tanggal')
            ->assertSee('Halaman 1 dari 2')
            ->assertSee('Batal')
            ->assertSee('Selesai');

        $indexPaginator = $index->viewData('paginator');
        $this->assertSame(15, $indexPaginator->total());
        $this->assertSame(8, $indexPaginator->count());

        // Halaman jadwal hanya menampilkan data, tanpa form pengajuan/peminjaman sama sekali.
        $html = $index->getContent();
        $this->assertIsString($html);
        $this->assertSame(substr_count($html, '<form'), substr_count($html, 'method="GET"'));
        $index->assertDontSee('Ajukan Peminjaman')
            ->assertDontSee('Form Pengajuan')
            ->assertDontSee('name="_token"', false);

        $byLab = $this->get('/jadwal-lab?lab=lab-jadwal-utama-a');
        $byLab->assertOk()
            ->assertSee('Kegiatan Terjadwal Lab A 01')
            ->assertDontSee('Kegiatan Milik Lab B 1');
        $this->assertSame(12, $byLab->viewData('paginator')->total());

        $byDate = $this->get('/jadwal-lab?date=2026-10-15');
        $byDate->assertOk()
            ->assertSee('Kegiatan Terjadwal Lab A 01')
            ->assertDontSee('Kegiatan Tanggal Lain Lab A 1');
        $this->assertSame(13, $byDate->viewData('paginator')->total());

        // Kombinasi filter lab + tanggal: 10 data (8 di halaman 1, 2 di halaman 2).
        $combined = $this->get('/jadwal-lab?lab=lab-jadwal-utama-a&date=2026-10-15');
        $combined->assertOk()->assertSee('Halaman 1 dari 2');
        $combinedPaginator = $combined->viewData('paginator');
        $this->assertSame(10, $combinedPaginator->total());
        $this->assertQueryContains($combinedPaginator->nextPageUrl(), [
            'lab' => 'lab-jadwal-utama-a',
            'date' => '2026-10-15',
            'page' => '2',
        ]);
        $combined->assertSee($combinedPaginator->nextPageUrl());

        $pageTwo = $this->get('/jadwal-lab?lab=lab-jadwal-utama-a&date=2026-10-15&page=2');
        $pageTwo->assertOk()->assertSee('Halaman 2 dari 2');
        $items = $pageTwo->viewData('paginator')->items();
        $this->assertCount(2, $items);
        foreach ($items as $item) {
            $this->assertSame($labA->id, $item->laboratory_id);
            $this->assertSame('2026-10-15', $item->date->toDateString());
        }

        $this->get('/jadwal-lab?date=2026-10-25')
            ->assertOk()
            ->assertSee('Belum ada jadwal');

        // Slug lab yang tidak dikenal dikembalikan ke semua lab.
        $unknownLab = $this->get('/jadwal-lab?lab=slug-lab-palsu');
        $this->assertSame('all', $unknownLab->viewData('filters')['lab']);
        $this->assertSame(15, $unknownLab->viewData('paginator')->total());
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
