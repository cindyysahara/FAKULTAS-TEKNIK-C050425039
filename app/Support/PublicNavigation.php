<?php

namespace App\Support;

class PublicNavigation
{
    /**
     * Sumber tunggal tautan publik untuk navbar dan footer.
     *
     * @return array<int, array{label: string, footerLabel: string, group: string, path: string, pattern: string}>
     */
    public static function items(): array
    {
        return [
            [
                'label' => 'Beranda',
                'footerLabel' => 'Beranda',
                'group' => 'portal',
                'path' => '/',
                'pattern' => '/',
            ],
            [
                'label' => 'Profil',
                'footerLabel' => 'Profil',
                'group' => 'portal',
                'path' => '/profil',
                'pattern' => 'profil*',
            ],
            [
                'label' => 'Program Studi',
                'footerLabel' => 'Program Studi',
                'group' => 'portal',
                'path' => '/program-studi',
                'pattern' => 'program-studi*',
            ],
            [
                'label' => 'Laboratorium',
                'footerLabel' => 'Direktori Laboratorium',
                'group' => 'layanan',
                'path' => '/laboratorium',
                'pattern' => 'laboratorium*',
            ],
            [
                'label' => 'Jadwal Lab',
                'footerLabel' => 'Jadwal Pinjam Lab',
                'group' => 'layanan',
                'path' => '/jadwal-lab',
                'pattern' => 'jadwal-lab*',
            ],
            [
                'label' => 'Berita',
                'footerLabel' => 'Berita Fakultas',
                'group' => 'layanan',
                'path' => '/berita',
                'pattern' => 'berita*',
            ],
            [
                'label' => 'Pengumuman',
                'footerLabel' => 'Pengumuman Akademik',
                'group' => 'layanan',
                'path' => '/pengumuman',
                'pattern' => 'pengumuman*',
            ],
            [
                'label' => 'Fasilitas',
                'footerLabel' => 'Fasilitas',
                'group' => 'portal',
                'path' => '/fasilitas',
                'pattern' => 'fasilitas*',
            ],
        ];
    }
}
