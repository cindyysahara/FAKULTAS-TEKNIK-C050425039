<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\Laboratory;
use App\Models\SiteProfile;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminOrganizationManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_mendapat_403_pada_prodi_fasilitas_dan_profil_fakultas(): void
    {
        $editor = User::factory()->editor()->create();
        $program = StudyProgram::factory()->create();
        $facility = Facility::factory()->create();
        SiteProfile::factory()->create();

        $urls = [
            route('admin.study-programs.index'),
            route('admin.study-programs.create'),
            route('admin.study-programs.edit', $program),
            route('admin.facilities.index'),
            route('admin.facilities.create'),
            route('admin.facilities.edit', $facility),
            route('admin.site-profile.edit'),
        ];

        foreach ($urls as $url) {
            $this->actingAs($editor)->get($url)->assertForbidden();
        }

        $this->actingAs($editor)->post(route('admin.study-programs.store'), [])->assertForbidden();
        $this->actingAs($editor)->put(route('admin.study-programs.update', $program), [])->assertForbidden();
        $this->actingAs($editor)->delete(route('admin.study-programs.destroy', $program))->assertForbidden();

        $this->actingAs($editor)->post(route('admin.facilities.store'), [])->assertForbidden();
        $this->actingAs($editor)->put(route('admin.facilities.update', $facility), [])->assertForbidden();
        $this->actingAs($editor)->delete(route('admin.facilities.destroy', $facility))->assertForbidden();

        $this->actingAs($editor)->put(route('admin.site-profile.update'), [
            'dean_name' => 'Dekan Palsu',
            'greeting' => 'Sambutan',
            'vision' => 'Visi',
            'mission' => 'Misi',
        ])->assertForbidden();
    }

    public function test_admin_dapat_crud_program_studi_dengan_gambar(): void
    {
        config()->set('filesystems.media_disk', 'public');
        Storage::fake('public');

        $admin = User::factory()->admin()->create();

        $store = $this->actingAs($admin)->post(route('admin.study-programs.store'), [
            'name' => 'Teknik Biomedis',
            'degree' => 'S1',
            'description' => 'Program studi yang memadukan teknik dan ilmu kesehatan.',
            'image' => $this->uploadedImage('prodi.jpg'),
        ]);

        $store->assertRedirect(route('admin.study-programs.index'));
        $program = StudyProgram::query()->where('slug', 'teknik-biomedis')->firstOrFail();
        $this->assertNotNull($program->image);
        Storage::disk('public')->assertExists($program->image);

        $this->actingAs($admin)->get(route('admin.study-programs.index'))->assertOk()->assertSee('Teknik Biomedis');
        $this->actingAs($admin)->get(route('admin.study-programs.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.study-programs.edit', $program))->assertOk();

        $oldImage = $program->image;
        $update = $this->actingAs($admin)->put(route('admin.study-programs.update', $program), [
            'name' => 'Teknik Biomedis Terapan',
            'degree' => 'D4',
            'description' => 'Deskripsi diperbarui.',
            'image' => $this->uploadedImage('prodi-baru.jpg'),
        ]);

        $update->assertRedirect(route('admin.study-programs.index'));
        $program->refresh();
        $this->assertSame('teknik-biomedis-terapan', $program->slug);
        $this->assertSame('D4', $program->degree);
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($program->image);

        $newImage = $program->image;
        $delete = $this->actingAs($admin)->delete(route('admin.study-programs.destroy', $program));
        $delete->assertRedirect(route('admin.study-programs.index'));
        $this->assertDatabaseMissing('study_programs', ['id' => $program->id]);
        Storage::disk('public')->assertMissing($newImage);
    }

    public function test_program_studi_yang_masih_memiliki_lab_tidak_dapat_dihapus(): void
    {
        $admin = User::factory()->admin()->create();
        $program = StudyProgram::factory()->create();
        $laboratory = Laboratory::factory()->for($program)->create();

        $response = $this->actingAs($admin)->delete(route('admin.study-programs.destroy', $program));

        $response->assertRedirect(route('admin.study-programs.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('study_programs', ['id' => $program->id]);
        $this->assertDatabaseHas('laboratories', ['id' => $laboratory->id]);

        $laboratory->delete();
        $this->actingAs($admin)->delete(route('admin.study-programs.destroy', $program))
            ->assertRedirect(route('admin.study-programs.index'));
        $this->assertDatabaseMissing('study_programs', ['id' => $program->id]);
    }

    public function test_slug_program_studi_dan_fasilitas_harus_unik(): void
    {
        $admin = User::factory()->admin()->create();
        StudyProgram::factory()->create(['name' => 'Teknik Sipil', 'slug' => 'teknik-sipil']);
        Facility::factory()->create(['name' => 'Aula Utama', 'slug' => 'aula-utama']);

        $this->actingAs($admin)->post(route('admin.study-programs.store'), [
            'name' => 'Teknik Sipil',
            'degree' => 'S1',
            'description' => 'Deskripsi prodi',
        ])->assertSessionHasErrors('slug');

        $this->actingAs($admin)->post(route('admin.facilities.store'), [
            'name' => 'Aula Utama',
            'description' => 'Deskripsi fasilitas',
        ])->assertSessionHasErrors('slug');
    }

    public function test_admin_dapat_crud_fasilitas_dengan_gambar(): void
    {
        config()->set('filesystems.media_disk', 'public');
        Storage::fake('public');

        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('admin.facilities.create'))->assertOk();
        $this->actingAs($admin)->post(route('admin.facilities.store'), [
            'name' => 'Ruang Kreativitas Mahasiswa',
            'description' => 'Ruang diskusi dan kolaborasi mahasiswa.',
            'image' => $this->uploadedImage('fasilitas.jpg'),
        ])->assertRedirect(route('admin.facilities.index'));

        $facility = Facility::query()->where('slug', 'ruang-kreativitas-mahasiswa')->firstOrFail();
        $this->assertNotNull($facility->image);
        Storage::disk('public')->assertExists($facility->image);

        $this->actingAs($admin)->get(route('admin.facilities.index'))->assertOk()->assertSee('Ruang Kreativitas Mahasiswa');
        $this->actingAs($admin)->get(route('admin.facilities.edit', $facility))->assertOk();

        $this->actingAs($admin)->put(route('admin.facilities.update', $facility), [
            'name' => 'Ruang Kreativitas Bersama',
            'description' => 'Deskripsi baru.',
        ])->assertRedirect(route('admin.facilities.index'));

        $facility->refresh();
        $this->assertSame('ruang-kreativitas-bersama', $facility->slug);
        $this->assertNotNull($facility->image, 'Gambar tidak boleh terhapus jika tidak ada unggahan baru atau centang hapus.');

        $this->actingAs($admin)->put(route('admin.facilities.update', $facility), [
            'name' => 'Ruang Kreativitas Bersama',
            'description' => 'Deskripsi baru.',
            'remove_image' => '1',
        ])->assertRedirect(route('admin.facilities.index'));

        $facility->refresh();
        $this->assertNull($facility->image);

        $this->actingAs($admin)->delete(route('admin.facilities.destroy', $facility))
            ->assertRedirect(route('admin.facilities.index'));
        $this->assertDatabaseMissing('facilities', ['id' => $facility->id]);
    }

    public function test_admin_dapat_mengubah_profil_fakultas_tanpa_menggandakan_baris(): void
    {
        config()->set('filesystems.media_disk', 'public');
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $profile = SiteProfile::factory()->create([
            'dean_name' => 'Dekan Lama',
            'dean_photo' => null,
        ]);

        $this->actingAs($admin)->get(route('admin.site-profile.edit'))->assertOk()->assertSee('Dekan Lama');

        $response = $this->actingAs($admin)->put(route('admin.site-profile.update'), [
            'dean_name' => 'Prof. Dr. Ir. Bambang Sutrisno, M.T.',
            'greeting' => 'Selamat datang di Fakultas Teknik.',
            'vision' => 'Menjadi fakultas teknik unggul di Asia Tenggara.',
            'mission' => 'Misi pertama'."\n".'Misi kedua',
            'dean_photo' => $this->uploadedImage('dekan.jpg'),
        ]);

        $response->assertRedirect(route('admin.site-profile.edit'));
        $response->assertSessionHas('status');

        $this->assertSame(1, SiteProfile::query()->count());
        $profile->refresh();
        $this->assertSame('Prof. Dr. Ir. Bambang Sutrisno, M.T.', $profile->dean_name);
        $this->assertSame(2, count($profile->missionLines()));
        $this->assertNotNull($profile->dean_photo);
        Storage::disk('public')->assertExists($profile->dean_photo);

        // Juga berjalan saat tabel profil masih kosong (belum di-seed)
        SiteProfile::query()->delete();
        $this->actingAs($admin)->get(route('admin.site-profile.edit'))->assertOk();
        $this->actingAs($admin)->put(route('admin.site-profile.update'), [
            'dean_name' => 'Dekan Baru',
            'greeting' => 'Sambutan baru',
            'vision' => 'Visi baru',
            'mission' => 'Misi baru',
        ])->assertRedirect(route('admin.site-profile.edit'));

        $this->assertSame(1, SiteProfile::query()->count());
        $this->assertSame('Dekan Baru', SiteProfile::query()->first()->dean_name);
    }

    private function uploadedImage(string $name): UploadedFile
    {
        $source = public_path('images/lab_highlight_1.jpg');
        $target = sys_get_temp_dir().DIRECTORY_SEPARATOR.uniqid('img_', true).'_'.$name;
        copy($source, $target);

        return new UploadedFile($target, $name, 'image/jpeg', null, true);
    }
}
