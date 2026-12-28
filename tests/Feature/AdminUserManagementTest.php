<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Laboratory;
use App\Models\LabSchedule;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AdminUserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_mendapat_403_pada_manajemen_pengguna(): void
    {
        $editor = User::factory()->editor()->create();
        $target = User::factory()->create();

        $this->actingAs($editor)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.users.create'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.users.edit', $target))->assertForbidden();
        $this->actingAs($editor)->post(route('admin.users.store'), [
            'name' => 'User Baru',
            'email' => 'baru@example.test',
            'role' => User::ROLE_EDITOR,
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertForbidden();
        $this->actingAs($editor)->put(route('admin.users.update', $target), [
            'name' => 'Nama Diubah',
            'email' => $target->email,
            'role' => User::ROLE_ADMIN,
        ])->assertForbidden();
        $this->actingAs($editor)->delete(route('admin.users.destroy', $target))->assertForbidden();
    }

    public function test_admin_dapat_menambah_pengguna_dengan_password_terhash(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('admin.users.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.users.create'))->assertOk();

        $response = $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Editor Baru',
            'email' => 'EDITOR.Baru@Example.test',
            'role' => User::ROLE_EDITOR,
            'password' => 'kata-sandi-kuat',
            'password_confirmation' => 'kata-sandi-kuat',
        ]);

        $response->assertRedirect(route('admin.users.index'));

        $user = User::query()->where('email', 'editor.baru@example.test')->first();
        $this->assertNotNull($user);
        $this->assertSame('Editor Baru', $user->name);
        $this->assertTrue($user->isEditor());
        $this->assertNotSame('kata-sandi-kuat', $user->getRawOriginal('password'));
        $this->assertTrue(Hash::check('kata-sandi-kuat', $user->getRawOriginal('password')));

        // Email duplikat ditolak
        $this->from(route('admin.users.create'))->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Lainnya',
            'email' => 'editor.baru@example.test',
            'role' => User::ROLE_ADMIN,
            'password' => 'kata-sandi-kuat',
            'password_confirmation' => 'kata-sandi-kuat',
        ])->assertRedirect(route('admin.users.create'))
            ->assertSessionHasErrors('email');
    }

    public function test_admin_dapat_memperbarui_pengguna_dan_password_hanya_berubah_jika_diisi(): void
    {
        $admin = User::factory()->admin()->create();
        $target = User::factory()->editor()->create([
            'password' => 'password-lama-123',
        ]);
        $oldHash = $target->getRawOriginal('password');

        $this->actingAs($admin)->get(route('admin.users.edit', $target))->assertOk();

        $this->actingAs($admin)->put(route('admin.users.update', $target), [
            'name' => 'Nama Terbaru',
            'email' => $target->email,
            'role' => User::ROLE_EDITOR,
            'password' => '',
            'password_confirmation' => '',
        ])->assertRedirect(route('admin.users.index'));

        $target->refresh();
        $this->assertSame('Nama Terbaru', $target->name);
        $this->assertSame($oldHash, $target->getRawOriginal('password'));

        $this->actingAs($admin)->put(route('admin.users.update', $target), [
            'name' => 'Nama Terbaru',
            'email' => $target->email,
            'role' => User::ROLE_ADMIN,
            'password' => 'password-baru-456',
            'password_confirmation' => 'password-baru-456',
        ])->assertRedirect(route('admin.users.index'));

        $target->refresh();
        $this->assertTrue($target->isAdmin());
        $this->assertTrue(Hash::check('password-baru-456', $target->getRawOriginal('password')));
    }

    public function test_admin_tidak_dapat_menghapus_akun_sendiri_atau_admin_terakhir(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->delete(route('admin.users.destroy', $admin))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        // Admin tunggal juga tidak bisa menurunkan perannya sendiri
        $this->actingAs($admin)->put(route('admin.users.update', $admin), [
            'name' => $admin->name,
            'email' => $admin->email,
            'role' => User::ROLE_EDITOR,
        ])->assertSessionHas('error');
        $this->assertTrue($admin->refresh()->isAdmin());

        // Setelah ada admin kedua, penghapusan antar-admin diperbolehkan
        $adminDua = User::factory()->admin()->create();
        $this->actingAs($admin)->delete(route('admin.users.destroy', $adminDua))
            ->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseMissing('users', ['id' => $adminDua->id]);
    }

    public function test_menghapus_pengguna_ikut_menghapus_berita_pengumuman_dan_gambar_unggahannya(): void
    {
        config()->set('filesystems.media_disk', 'public');
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $editor = User::factory()->editor()->create();
        $imagePath = UploadedFile::fake()->create('konten.jpg', 50, 'image/jpeg')->store('posts', 'public');

        $post = Post::factory()->for($editor)->create(['image' => $imagePath]);
        $announcement = Announcement::factory()->for($editor)->create();

        $this->actingAs($admin)->delete(route('admin.users.destroy', $editor))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseMissing('users', ['id' => $editor->id]);
        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
        $this->assertDatabaseMissing('announcements', ['id' => $announcement->id]);
        Storage::disk('public')->assertMissing($imagePath);
    }

    public function test_dasbor_menampilkan_statistik_dan_menu_sesuai_peran(): void
    {
        $admin = User::factory()->admin()->create();
        $editor = User::factory()->editor()->create();

        Post::factory()->count(2)->for($admin)->create();
        Announcement::factory()->count(3)->for($editor)->create();
        $laboratory = Laboratory::factory()->create();
        LabSchedule::factory()->count(2)->for($laboratory)->create([
            'status' => LabSchedule::STATUS_TERJADWAL,
            'date' => now()->addDays(3)->toDateString(),
        ]);
        LabSchedule::factory()->for($laboratory)->create([
            'status' => LabSchedule::STATUS_BATAL,
            'date' => now()->addDays(4)->toDateString(),
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));
        $response->assertOk();
        $response->assertViewHas('stats', function (array $stats): bool {
            return $stats['posts'] === 2
                && $stats['announcements'] === 3
                && $stats['laboratories'] === 1
                && $stats['upcomingSchedules'] === 2;
        });
        $response->assertSee(route('admin.users.index'), false);

        $editorResponse = $this->actingAs($editor)->get(route('admin.dashboard'));
        $editorResponse->assertOk();
        $editorResponse->assertSee(route('admin.posts.index'), false);
        $editorResponse->assertDontSee(route('admin.users.index'), false);
        $editorResponse->assertDontSee(route('admin.site-profile.edit'), false);
    }
}
