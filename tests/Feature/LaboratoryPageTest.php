<?php

namespace Tests\Feature;

use Tests\TestCase;

class LaboratoryPageTest extends TestCase
{
    public function test_direktori_laboratorium_dapat_dibuka_dan_terpaginasi(): void
    {
        $response = $this->get('/laboratorium');

        $response->assertOk()
            ->assertSee('Direktori Laboratorium')
            ->assertSee('Menampilkan 6 dari 18 laboratorium aktif')
            ->assertSee('Halaman 1 dari 3')
            ->assertSee('Lab Sistem Kendali &amp; Robotika', false)
            ->assertSee('Cari Laboratorium');

        $this->get('/laboratorium?page=2')
            ->assertOk()
            ->assertSee('Halaman 2 dari 3')
            ->assertDontSee('Lab Sistem Kendali &amp; Robotika', false);
    }

    public function test_direktori_laboratorium_dapat_dicari_dan_difilter_prodi(): void
    {
        $this->get('/laboratorium?q=robotika')
            ->assertOk()
            ->assertSee('Lab Sistem Kendali &amp; Robotika', false)
            ->assertDontSee('Studio Perancangan &amp; BIM', false);

        $this->get('/laboratorium?prodi=Teknik+Sipil')
            ->assertOk()
            ->assertSee('Lab Struktur &amp; Uji Material', false)
            ->assertSee('Lab Geoteknik &amp; Fondasi', false)
            ->assertDontSee('Lab Jaringan &amp; Komputasi Awan', false);

        $this->get('/laboratorium?q=tidak-ada-lab-ini')
            ->assertOk()
            ->assertSee('Laboratorium tidak ditemukan');
    }

    public function test_detail_laboratorium_menampilkan_informasi_dan_jadwal(): void
    {
        $this->get('/laboratorium/lab-sistem-kendali-dan-robotika')
            ->assertOk()
            ->assertSee('Lab Sistem Kendali &amp; Robotika', false)
            ->assertSee('Deskripsi Laboratorium')
            ->assertSee('Dr. Eng. Hendra Wijaya, M.T.')
            ->assertSee('Gedung A, Lantai 2 (Ruang A-204)')
            ->assertSee('Perangkat &amp; Fasilitas Utama', false)
            ->assertSee('Praktikum Sistem Kendali Digital (Kelas A)');

        $this->get('/laboratorium/slug-yang-tidak-ada')->assertNotFound();
    }

    public function test_jadwal_pinjam_dapat_difilter_lab_dan_tanggal_tanpa_form_pengajuan(): void
    {
        $response = $this->get('/jadwal-lab');

        $response->assertOk()
            ->assertSee('Jadwal Pinjam Laboratorium')
            ->assertSee('Filter Laboratorium')
            ->assertSee('Filter Tanggal')
            ->assertSee('Praktikum Keamanan Jaringan &amp; Firewall', false)
            ->assertDontSee('Ajukan Peminjaman');

        $this->get('/jadwal-lab?lab=lab-struktur-dan-uji-material')
            ->assertOk()
            ->assertSee('Pengujian Kuat Tekan Beton Mutu Tinggi')
            ->assertDontSee('Praktikum Keamanan Jaringan &amp; Firewall', false);

        $this->get('/jadwal-lab?date=2026-12-24')
            ->assertOk()
            ->assertSee('Kalibrasi Sensor LiDAR Autonomous Rover')
            ->assertDontSee('Pengujian Kuat Tekan Beton Mutu Tinggi');

        $this->get('/jadwal-lab?date=2026-12-01')
            ->assertOk()
            ->assertSee('Belum ada jadwal');
    }
}
