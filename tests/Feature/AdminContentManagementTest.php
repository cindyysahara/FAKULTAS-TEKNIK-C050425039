<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminContentManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_diarahkan_ke_login_saat_membuka_crud_berita_dan_pengumuman(): void
    {
        $this->get(route('admin.posts.index'))->assertRedirect('/login');
        $this->get(route('admin.announcements.index'))->assertRedirect('/login');
    }

    public function test_editor_dapat_menambah_berita_dengan_gambar(): void
    {
        config()->set('filesystems.media_disk', 'public');
        Storage::fake('public');

        $editor = User::factory()->editor()->create();

        $response = $this->actingAs($editor)->post(route('admin.posts.store'), [
            'title' => 'Peluncuran Pusat Riset Teknologi Hijau',
            'excerpt' => 'Fakultas Teknik meluncurkan pusat riset baru.',
            'body' => '<p>Fakultas Teknik meluncurkan pusat riset teknologi hijau.</p>',
            'published_at' => '2026-12-20T08:30',
            'image' => $this->uploadedImage('berita-baru.jpg'),
        ]);

        $response->assertRedirect(route('admin.posts.index'));

        $post = Post::query()->where('slug', 'peluncuran-pusat-riset-teknologi-hijau')->first();
        $this->assertNotNull($post);
        $this->assertSame($editor->id, $post->user_id);
        $this->assertSame('2026-12-20 08:30:00', $post->published_at?->format('Y-m-d H:i:s'));
        $this->assertNotNull($post->image);
        Storage::disk('public')->assertExists($post->image);

        $this->actingAs($editor)->get(route('admin.posts.index'))
            ->assertOk()
            ->assertSee('Peluncuran Pusat Riset Teknologi Hijau');
    }

    public function test_editor_dapat_memperbarui_dan_menghapus_berita_dan_pengumuman(): void
    {
        config()->set('filesystems.media_disk', 'public');
        Storage::fake('public');

        $author = User::factory()->admin()->create();
        $editor = User::factory()->editor()->create();

        $oldImage = UploadedFile::fake()->create('lama.jpg', 100, 'image/jpeg')->store('posts', 'public');
        $post = Post::factory()->for($author)->create([
            'title' => 'Berita Awal',
            'slug' => 'berita-awal',
            'image' => $oldImage,
        ]);

        $update = $this->actingAs($editor)->put(route('admin.posts.update', $post), [
            'title' => 'Berita Awal',
            'excerpt' => 'Ringkasan diperbarui editor.',
            'body' => '<p>Isi berita diperbarui.</p>',
            'published_at' => '',
            'image' => $this->uploadedImage('baru.jpg'),
        ]);

        $update->assertRedirect(route('admin.posts.index'));
        $post->refresh();
        $this->assertSame('Berita Awal', $post->title);
        $this->assertSame('berita-awal', $post->slug);
        $this->assertSame($author->id, $post->user_id, 'Penulis asli tidak boleh berubah saat diedit editor lain.');
        $this->assertNull($post->published_at, 'published_at kosong harus menjadi null (draf).');
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($post->image);

        $this->actingAs($editor)->get(route('admin.posts.edit', $post))->assertOk();

        $delete = $this->actingAs($editor)->delete(route('admin.posts.destroy', $post));
        $delete->assertRedirect(route('admin.posts.index'));
        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
        Storage::disk('public')->assertMissing($post->image);

        // Pengumuman
        $this->actingAs($editor)->get(route('admin.announcements.create'))->assertOk();
        $storeAnnouncement = $this->actingAs($editor)->post(route('admin.announcements.store'), [
            'title' => 'Pengumuman Libur Semester Genap',
            'body' => '<p>Libur semester dimulai tanggal 1 Februari.</p>',
            'published_at' => '2026-12-21T10:00',
        ]);

        $storeAnnouncement->assertRedirect(route('admin.announcements.index'));
        $announcement = Announcement::query()->where('slug', 'pengumuman-libur-semester-genap')->first();
        $this->assertNotNull($announcement);
        $this->assertSame($editor->id, $announcement->user_id);

        $this->actingAs($editor)->get(route('admin.announcements.index'))->assertOk();
        $this->actingAs($editor)->get(route('admin.announcements.edit', $announcement))->assertOk();

        $this->actingAs($editor)->put(route('admin.announcements.update', $announcement), [
            'title' => 'Pengumuman Libur Semester Genap Diperbarui',
            'body' => '<p>Jadwal diperbarui.</p>',
            'published_at' => '',
        ])->assertRedirect(route('admin.announcements.index'));

        $announcement->refresh();
        $this->assertSame('pengumuman-libur-semester-genap-diperbarui', $announcement->slug);
        $this->assertNull($announcement->published_at);

        $this->actingAs($editor)->delete(route('admin.announcements.destroy', $announcement))
            ->assertRedirect(route('admin.announcements.index'));
        $this->assertDatabaseMissing('announcements', ['id' => $announcement->id]);
    }

    public function test_admin_dapat_mengelola_berita_dan_pengumuman(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('admin.posts.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.announcements.create'))->assertOk();

        $this->actingAs($admin)->post(route('admin.announcements.store'), [
            'title' => 'Jadwal Kuliah Tamu Teknik',
            'body' => '<p>Kuliah tamu akan dilaksanakan di Aula.</p>',
            'published_at' => '',
        ])->assertRedirect(route('admin.announcements.index'));

        $announcement = Announcement::query()->where('slug', 'jadwal-kuliah-tamu-teknik')->firstOrFail();
        $this->assertSame($admin->id, $announcement->user_id);
        $this->assertNull($announcement->published_at);
    }

    public function test_slug_berita_dan_pengumuman_harus_unik(): void
    {
        $editor = User::factory()->editor()->create();
        Post::factory()->create(['title' => 'Berita Kembar', 'slug' => 'berita-kembar']);
        Announcement::factory()->create(['title' => 'Info Kembar', 'slug' => 'info-kembar']);

        $this->from(route('admin.posts.create'))
            ->actingAs($editor)
            ->post(route('admin.posts.store'), [
                'title' => 'Berita Kembar',
                'excerpt' => 'Ringkasan',
                'body' => 'Isi berita',
                'published_at' => '',
            ])
            ->assertRedirect(route('admin.posts.create'))
            ->assertSessionHasErrors('slug');

        $this->from(route('admin.announcements.create'))
            ->actingAs($editor)
            ->post(route('admin.announcements.store'), [
                'title' => 'Info Kembar',
                'body' => 'Isi pengumuman',
                'published_at' => '',
            ])
            ->assertRedirect(route('admin.announcements.create'))
            ->assertSessionHasErrors('slug');

        $this->assertSame(1, Post::query()->where('slug', 'berita-kembar')->count());
        $this->assertSame(1, Announcement::query()->where('slug', 'info-kembar')->count());
    }

    public function test_validasi_judul_maksimal_150_dan_gambar_harus_valid(): void
    {
        $editor = User::factory()->editor()->create();

        $response = $this->from(route('admin.posts.create'))
            ->actingAs($editor)
            ->post(route('admin.posts.store'), [
                'title' => str_repeat('a', 151),
                'excerpt' => 'Ringkasan',
                'body' => 'Isi berita',
                'published_at' => 'bukan-tanggal',
                'image' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
            ]);

        $response->assertSessionHasErrors(['title', 'published_at', 'image']);
        $this->assertSame(0, Post::query()->count());
    }

    public function test_opsi_hapus_gambar_berita_mengosongkan_kolom_gambar(): void
    {
        config()->set('filesystems.media_disk', 'public');
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $path = UploadedFile::fake()->create('gambar.jpg', 100, 'image/jpeg')->store('posts', 'public');
        $post = Post::factory()->for($admin)->create(['image' => $path]);

        $this->actingAs($admin)->put(route('admin.posts.update', $post), [
            'title' => $post->title,
            'excerpt' => $post->excerpt,
            'body' => $post->body,
            'published_at' => '',
            'remove_image' => '1',
        ])->assertRedirect(route('admin.posts.index'));

        $post->refresh();
        $this->assertNull($post->image);
        Storage::disk('public')->assertMissing($path);
    }

    private function uploadedImage(string $name): UploadedFile
    {
        $source = public_path('images/lab_highlight_1.jpg');
        $target = sys_get_temp_dir().DIRECTORY_SEPARATOR.uniqid('img_', true).'_'.$name;
        copy($source, $target);

        return new UploadedFile($target, $name, 'image/jpeg', null, true);
    }
}
