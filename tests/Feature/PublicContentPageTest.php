<?php

namespace Tests\Feature;

use Tests\TestCase;

class PublicContentPageTest extends TestCase
{
    public function test_halaman_profil_menampilkan_sambutan_visi_dan_misi(): void
    {
        $this->get('/profil')
            ->assertOk()
            ->assertSee('Profil Fakultas Teknik')
            ->assertSee('SAMBUTAN DEKAN')
            ->assertSee('Prof. Dr. Ir. Bambang Kusumo, M.T.')
            ->assertSee('VISI 2035')
            ->assertSee('MISI STRATEGIS')
            ->assertSee('Pimpinan Fakultas Teknik');
    }

    public function test_daftar_dan_detail_berita_dapat_difilter_serta_terpaginasi(): void
    {
        $this->get('/berita')
            ->assertOk()
            ->assertSee('Berita Fakultas Teknik')
            ->assertSee('Tim Mobil Listrik Fakultas Teknik Raih Juara I Nasional')
            ->assertSee('Halaman 1 dari 2');

        $this->get('/berita?page=2')
            ->assertOk()
            ->assertSee('Halaman 2 dari 2')
            ->assertDontSee('Tim Mobil Listrik Fakultas Teknik Raih Juara I Nasional');

        $this->get('/berita?kategori=riset')
            ->assertOk()
            ->assertSee('Peresmian Pusat Riset Sensor IoT dan Kota Cerdas')
            ->assertDontSee('Tim Mobil Listrik Fakultas Teknik Raih Juara I Nasional');

        $this->get('/berita?q=yudisium')
            ->assertOk()
            ->assertSee('Berita tidak ditemukan');

        $this->get('/berita/tim-mobil-listrik-raih-juara-i-nasional')
            ->assertOk()
            ->assertSee('Garuda-EV4')
            ->assertSee('Berita Terkait');

        $this->get('/berita/slug-tidak-ada')->assertNotFound();
    }

    public function test_daftar_dan_detail_pengumuman_terpaginasi(): void
    {
        $this->get('/pengumuman')
            ->assertOk()
            ->assertSee('Pengumuman Akademik')
            ->assertSee('Jadwal Pendaftaran Yudisium Periode Januari 2027')
            ->assertSee('Halaman 1 dari 2');

        $this->get('/pengumuman?page=2')
            ->assertOk()
            ->assertSee('Halaman 2 dari 2')
            ->assertDontSee('Jadwal Pendaftaran Yudisium Periode Januari 2027');

        $this->get('/pengumuman/jadwal-pendaftaran-yudisium-januari-2027')
            ->assertOk()
            ->assertSee('Persyaratan Berkas:')
            ->assertSee('Transkrip nilai sementara');

        $this->get('/pengumuman/slug-tidak-ada')->assertNotFound();
    }

    public function test_daftar_dan_detail_program_studi_menampilkan_lab_terkait(): void
    {
        $this->get('/program-studi')
            ->assertOk()
            ->assertSee('Program Studi Fakultas Teknik')
            ->assertSee('Teknik Informatika')
            ->assertSee('Arsitektur');

        $this->get('/program-studi?filter=unggul')
            ->assertOk()
            ->assertSee('Teknik Informatika')
            ->assertDontSee('Teknik Industri');

        $this->get('/program-studi?q=geoteknik')
            ->assertOk()
            ->assertSee('Teknik Sipil')
            ->assertDontSee('Teknik Informatika');

        $this->get('/program-studi/teknik-elektro')
            ->assertOk()
            ->assertSee('Program Studi Teknik Elektro')
            ->assertSee('Sarjana (S1)')
            ->assertSee('Akreditasi Unggul')
            ->assertSee('Struktur Mata Kuliah Inti')
            ->assertSee('Laboratorium Pendukung')
            ->assertSee('Lab Sistem Kendali &amp; Robotika', false);

        $this->get('/program-studi/slug-tidak-ada')->assertNotFound();
    }

    public function test_halaman_fasilitas_menampilkan_daftar_fasilitas(): void
    {
        $this->get('/fasilitas')
            ->assertOk()
            ->assertSee('Fasilitas Kampus')
            ->assertSee('Gedung Kuliah Terpadu')
            ->assertSee('Perpustakaan Digital Teknik')
            ->assertSee('Auditorium Rekayasa')
            ->assertSee('Pusat Karir &amp; Inkubator Bisnis', false);
    }
}
