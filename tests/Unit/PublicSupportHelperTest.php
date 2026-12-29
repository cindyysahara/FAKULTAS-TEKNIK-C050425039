<?php

namespace Tests\Unit;

use App\Support\FormatDate;
use App\Support\MediaUrl;
use App\Support\RichText;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicSupportHelperTest extends TestCase
{
    public function test_media_url_mendukung_path_aset_unggahan_url_absolut_dan_fallback(): void
    {
        $this->assertSame(asset('images/berita_1.jpg'), MediaUrl::url('images/berita_1.jpg'));
        $this->assertSame(asset('images/hero_kampus_teknik.jpg'), MediaUrl::url('/images/hero_kampus_teknik.jpg'));
        $this->assertSame(asset('images/dekan_portrait.jpg'), MediaUrl::url(null, 'images/dekan_portrait.jpg'));
        $this->assertSame(asset('images/hero_kampus_teknik.jpg'), MediaUrl::url('   '));
        $this->assertSame('https://cdn.example.test/foto.jpg', MediaUrl::url('https://cdn.example.test/foto.jpg'));

        $diskUrl = Storage::url('posts/unggahan.jpg');
        $this->assertSame($diskUrl, MediaUrl::url('posts/unggahan.jpg'));
    }

    public function test_media_url_mengikuti_disk_default_dari_filesystem_disk(): void
    {
        config()->set('filesystems.default', 's3');
        config()->set('filesystems.disks.s3.url', 'https://cdn.example.test/uploads');

        $this->assertSame(
            'https://cdn.example.test/uploads/posts/unggahan.jpg',
            MediaUrl::url('posts/unggahan.jpg')
        );
        $this->assertSame(Storage::url('posts/unggahan.jpg'), MediaUrl::url('posts/unggahan.jpg'));
    }

    public function test_format_date_menghasilkan_label_tanggal_indonesia(): void
    {
        $date = CarbonImmutable::create(2026, 12, 5, 8, 0, 0);

        $this->assertSame('5 Des 2026', FormatDate::short($date));
        $this->assertSame('5 Desember 2026', FormatDate::long($date));
        $this->assertSame('-', FormatDate::long(null));
        $this->assertSame('08.00 - 10.00 WIB', FormatDate::timeRange('08:00:00', '10:00:00'));
        $this->assertSame('-', FormatDate::timeRange(null, '10:00:00'));
    }

    public function test_rich_text_membersihkan_script_atribut_berbahaya_dan_teks_biasa(): void
    {
        $dirty = '<p onclick="alert(1)" style="color:red">Paragraf <strong>penting</strong></p>'
            .'<script>alert("xss")</script>'
            .'<ul><li onclick="alert(2)">Butir satu</li></ul>'
            .'<iframe src="https://evil.test"></iframe>';

        $clean = RichText::toHtml($dirty);

        $this->assertStringContainsString('<p>Paragraf <strong>penting</strong></p>', $clean);
        $this->assertStringContainsString('<ul><li>Butir satu</li></ul>', $clean);
        $this->assertStringNotContainsString('<script', $clean);
        $this->assertStringNotContainsString('alert(', $clean);
        $this->assertStringNotContainsString('onclick', $clean);
        $this->assertStringNotContainsString('iframe', $clean);

        $plain = RichText::toHtml("Baris pertama\nBaris nilai < 5 & a > 1");
        $this->assertSame('<p>Baris pertama</p><p>Baris nilai &lt; 5 &amp; a &gt; 1</p>', $plain);

        $this->assertSame('Halo dunia...', RichText::excerpt('<p>Halo   dunia yang indah sekali</p>', 10));
    }

    public function test_rich_text_tidak_error_pada_tag_void_kosong_dan_fragment_kosong(): void
    {
        $dirty = '<p>Atas</p><hr><img src="x.jpg" onerror="alert(1)">'
            .'<div></div><div><script>alert(1)</script></div><hr>'
            .'<section><div><p>Paragraf <em>dalam</em> tetap tampil.</p></div></section>'
            .'<a href="javascript:alert(2)">Teks tautan aman</a>';

        $clean = RichText::toHtml($dirty);

        $this->assertSame(
            '<p>Atas</p><p>Paragraf <em>dalam</em> tetap tampil.</p>Teks tautan aman',
            $clean
        );
        $this->assertSame('', RichText::toHtml('<img src="x"><div><svg><circle/></svg></div>'));
        $this->assertSame('', RichText::toHtml('<style>body{display:none}</style>'));
    }
}
