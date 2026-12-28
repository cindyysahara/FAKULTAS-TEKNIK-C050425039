<?php

namespace Tests\Feature;

use App\Models\Laboratory;
use App\Models\LabSchedule;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminLaboratoryManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_admin_laboratorium_menampilkan_navigasi_dan_tombol_tambah(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.laboratories.index'))
            ->assertOk()
            ->assertSee('aria-label="Menu admin"', false)
            ->assertSee('Tambah Laboratorium')
            ->assertSee(route('admin.laboratories.create'), false)
            ->assertSee('Keluar');
    }

    public function test_gagal_unggah_gambar_laboratorium_ditangani_sebagai_validasi(): void
    {
        $admin = User::factory()->admin()->create();
        $program = StudyProgram::factory()->create();

        $fakeDisk = \Mockery::mock(\Illuminate\Contracts\Filesystem\Filesystem::class);
        $fakeDisk->shouldReceive('putFileAs')->once()->andReturn(false);
        Storage::shouldReceive('disk')->with(null)->andReturn($fakeDisk);

        $response = $this->from(route('admin.laboratories.create'))
            ->actingAs($admin)
            ->post(route('admin.laboratories.store'), [
                'study_program_id' => $program->id,
                'name' => 'Lab Gagal Upload',
                'description' => 'Deskripsi lab.',
                'location' => 'Gedung A',
                'head_name' => 'Kepala Lab',
                'capacity' => 20,
                'image' => $this->uploadedImage('gagal.jpg'),
            ]);

        $response->assertRedirect(route('admin.laboratories.create'));
        $response->assertSessionHasErrors('image');
        $this->assertDatabaseMissing('laboratories', ['slug' => 'lab-gagal-upload']);
    }

    public function test_admin_dapat_menghapus_foto_laboratorium_saat_ubah(): void
    {
        Storage::fake();

        $admin = User::factory()->admin()->create();
        $program = StudyProgram::factory()->create();
        $oldImage = UploadedFile::fake()->create('hapus.jpg', 20, 'image/jpeg')->store('laboratories');
        $laboratory = Laboratory::factory()->for($program)->create([
            'name' => 'Lab Hapus Foto',
            'slug' => 'lab-hapus-foto',
            'image' => $oldImage,
        ]);

        $response = $this->actingAs($admin)->put(route('admin.laboratories.update', $laboratory), [
            'study_program_id' => $program->id,
            'name' => 'Lab Hapus Foto',
            'description' => 'Deskripsi tetap.',
            'location' => 'Gedung B',
            'head_name' => 'Kepala Lab',
            'capacity' => 24,
            'remove_image' => 1,
        ]);

        $response->assertRedirect(route('admin.laboratories.index'));
        $this->assertNull($laboratory->refresh()->image);
        Storage::assertMissing($oldImage);
    }

    public function test_editor_tidak_bisa_mengakses_crud_laboratorium(): void
    {
        $editor = User::factory()->editor()->create();
        $program = StudyProgram::factory()->create();

        $this->actingAs($editor)->get(route('admin.laboratories.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.laboratories.create'))->assertForbidden();
        $this->actingAs($editor)->post(route('admin.laboratories.store'), [
            'study_program_id' => $program->id,
            'name' => 'Lab Editor',
            'description' => 'Desk',
            'location' => 'Gedung A',
            'head_name' => 'Kepala',
            'capacity' => 20,
        ])->assertForbidden();
    }

    public function test_admin_dapat_menambah_laboratorium_dengan_gambar(): void
    {
        Storage::fake();

        $admin = User::factory()->admin()->create();
        $program = StudyProgram::factory()->create(['name' => 'S1 Teknik Elektro']);

        $response = $this->actingAs($admin)->post(route('admin.laboratories.store'), [
            'study_program_id' => $program->id,
            'name' => 'Lab Robotika Cerdas',
            'description' => 'Laboratorium untuk praktikum robotika.',
            'location' => 'Gedung A, Lantai 2',
            'head_name' => 'Dr. Eng. Hendra Wijaya, M.T.',
            'capacity' => 32,
            'image' => $this->uploadedImage('robotika.jpg'),
        ]);

        $response->assertRedirect(route('admin.laboratories.index'));

        $laboratory = Laboratory::query()->where('slug', 'lab-robotika-cerdas')->first();
        $this->assertNotNull($laboratory);
        $this->assertSame('Lab Robotika Cerdas', $laboratory->name);
        $this->assertSame($program->id, $laboratory->study_program_id);
        $this->assertNotNull($laboratory->image);
        Storage::assertExists($laboratory->image);
    }

    public function test_slug_laboratorium_harus_unik(): void
    {
        $admin = User::factory()->admin()->create();
        $program = StudyProgram::factory()->create();
        Laboratory::factory()->for($program)->create(['name' => 'Lab Jaringan', 'slug' => 'lab-jaringan']);

        $response = $this->from(route('admin.laboratories.create'))
            ->actingAs($admin)
            ->post(route('admin.laboratories.store'), [
                'study_program_id' => $program->id,
                'name' => 'Lab Jaringan',
                'description' => 'Desk',
                'location' => 'Gedung B',
                'head_name' => 'Kepala',
                'capacity' => 20,
            ]);

        $response->assertRedirect(route('admin.laboratories.create'));
        $response->assertSessionHasErrors('slug');
        $this->assertSame(1, Laboratory::query()->where('slug', 'lab-jaringan')->count());
    }

    public function test_admin_dapat_memperbarui_dan_menghapus_laboratorium(): void
    {
        Storage::fake();

        $admin = User::factory()->admin()->create();
        $program = StudyProgram::factory()->create();
        $otherProgram = StudyProgram::factory()->create(['name' => 'S1 Teknik Mesin']);
        $oldImage = UploadedFile::fake()->create('lama.jpg', 20, 'image/jpeg')->store('laboratories');
        $laboratory = Laboratory::factory()->for($program)->create([
            'name' => 'Lab Lama',
            'slug' => 'lab-lama',
            'image' => $oldImage,
        ]);

        $update = $this->actingAs($admin)->put(route('admin.laboratories.update', $laboratory), [
            'study_program_id' => $otherProgram->id,
            'name' => 'Lab Baru',
            'description' => 'Deskripsi baru',
            'location' => 'Gedung D',
            'head_name' => 'Kepala Baru',
            'capacity' => 40,
            'image' => $this->uploadedImage('baru.jpg'),
        ]);

        $update->assertRedirect(route('admin.laboratories.index'));
        $laboratory->refresh();
        $this->assertSame('lab-baru', $laboratory->slug);
        $this->assertSame($otherProgram->id, $laboratory->study_program_id);
        Storage::assertMissing($oldImage);
        Storage::assertExists($laboratory->image);

        $delete = $this->actingAs($admin)->delete(route('admin.laboratories.destroy', $laboratory));
        $delete->assertRedirect(route('admin.laboratories.index'));
        $this->assertDatabaseMissing('laboratories', ['id' => $laboratory->id]);
    }

    public function test_jadwal_bentrok_ditolak_dan_status_batal_diabaikan(): void
    {
        $admin = User::factory()->admin()->create();
        $laboratory = Laboratory::factory()->create();

        LabSchedule::factory()->for($laboratory)->create([
            'date' => '2026-12-28',
            'start_time' => '08:00:00',
            'end_time' => '10:00:00',
            'status' => LabSchedule::STATUS_TERJADWAL,
        ]);

        $conflict = $this->from(route('admin.lab-schedules.create'))
            ->actingAs($admin)
            ->post(route('admin.lab-schedules.store'), [
                'laboratory_id' => $laboratory->id,
                'activity' => 'Praktikum bentrok',
                'borrower' => 'Dosen A',
                'date' => '2026-12-28',
                'start_time' => '09:00',
                'end_time' => '11:00',
                'status' => LabSchedule::STATUS_TERJADWAL,
            ]);

        $conflict->assertRedirect(route('admin.lab-schedules.create'));
        $conflict->assertSessionHasErrors('start_time');

        $cancelled = $this->actingAs($admin)->post(route('admin.lab-schedules.store'), [
            'laboratory_id' => $laboratory->id,
            'activity' => 'Jadwal batal',
            'borrower' => 'Dosen B',
            'date' => '2026-12-28',
            'start_time' => '09:00',
            'end_time' => '11:00',
            'status' => LabSchedule::STATUS_BATAL,
        ]);

        $cancelled->assertRedirect(route('admin.lab-schedules.index'));
        $this->assertDatabaseHas('lab_schedules', [
            'laboratory_id' => $laboratory->id,
            'activity' => 'Jadwal batal',
            'status' => LabSchedule::STATUS_BATAL,
        ]);
    }

    public function test_jadwal_tidak_bentrok_dengan_jadwal_batal_yang_ada(): void
    {
        $admin = User::factory()->admin()->create();
        $laboratory = Laboratory::factory()->create();

        LabSchedule::factory()->for($laboratory)->create([
            'date' => '2026-12-28',
            'start_time' => '08:00:00',
            'end_time' => '10:00:00',
            'status' => LabSchedule::STATUS_BATAL,
        ]);

        $response = $this->actingAs($admin)->post(route('admin.lab-schedules.store'), [
            'laboratory_id' => $laboratory->id,
            'activity' => 'Jadwal baru',
            'borrower' => 'Dosen C',
            'date' => '2026-12-28',
            'start_time' => '09:00',
            'end_time' => '11:00',
            'status' => LabSchedule::STATUS_TERJADWAL,
        ]);

        $response->assertRedirect(route('admin.lab-schedules.index'));
        $this->assertDatabaseHas('lab_schedules', ['activity' => 'Jadwal baru']);
    }

    public function test_update_jadwal_mengabaikan_diri_sendiri_saat_cek_bentrok(): void
    {
        $admin = User::factory()->admin()->create();
        $laboratory = Laboratory::factory()->create();
        $schedule = LabSchedule::factory()->for($laboratory)->create([
            'date' => '2026-12-28',
            'start_time' => '08:00:00',
            'end_time' => '10:00:00',
            'status' => LabSchedule::STATUS_TERJADWAL,
        ]);

        $response = $this->actingAs($admin)->put(route('admin.lab-schedules.update', $schedule), [
            'laboratory_id' => $laboratory->id,
            'activity' => 'Praktikum diperbarui',
            'borrower' => 'Dosen A',
            'date' => '2026-12-28',
            'start_time' => '08:00',
            'end_time' => '10:30',
            'status' => LabSchedule::STATUS_TERJADWAL,
        ]);

        $response->assertRedirect(route('admin.lab-schedules.index'));
        $schedule->refresh();
        $this->assertSame('Praktikum diperbarui', $schedule->activity);
        $this->assertStringStartsWith('10:30', (string) $schedule->end_time);
    }

    private function uploadedImage(string $name): UploadedFile
    {
        $source = public_path('images/lab_highlight_1.jpg');
        $target = sys_get_temp_dir().DIRECTORY_SEPARATOR.$name;
        copy($source, $target);

        return new UploadedFile($target, $name, 'image/jpeg', null, true);
    }
}
