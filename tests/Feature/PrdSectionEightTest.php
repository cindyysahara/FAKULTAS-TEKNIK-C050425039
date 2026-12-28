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
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * Feature test kriteria selesai PRD bagian 8 (beserta aturan pendukung di bagian 2–6).
 */
class PrdSectionEightTest extends TestCase
{
    use RefreshDatabase;

    /** @var array<int, string> */
    private array $tempFiles = [];

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake();
    }

    protected function tearDown(): void
    {
        foreach ($this->tempFiles as $file) {
            if (is_file($file)) {
                @unlink($file);
            }
        }

        parent::tearDown();
    }

    public function test_prd8_1_editor_mendapat_403_pada_manajemen_pengguna(): void
    {
        $editor = User::factory()->editor()->create([
            'password' => 'rahasia-editor-123',
        ]);
        $target = User::factory()->editor()->create([
            'name' => 'Editor Sasaran Tetap',
        ]);

        $this->post('/login', [
            'email' => $editor->email,
            'password' => 'rahasia-editor-123',
        ])->assertRedirect('/admin');
        $this->assertAuthenticatedAs($editor);

        $this->get(route('admin.users.index'))->assertForbidden();
        $this->get(route('admin.users.create'))->assertForbidden();
        $this->get(route('admin.users.edit', $target))->assertForbidden();

        $this->post(route('admin.users.store'), [
            'name' => 'Pengguna Tidak Sah',
            'email' => 'tidak-sah@example.test',
            'role' => User::ROLE_ADMIN,
            'password' => 'rahasia12345',
            'password_confirmation' => 'rahasia12345',
        ])->assertForbidden();
        $this->assertDatabaseMissing('users', ['email' => 'tidak-sah@example.test']);

        $this->put(route('admin.users.update', $target), [
            'name' => 'Nama Diretas',
            'email' => $target->email,
            'role' => User::ROLE_ADMIN,
        ])->assertForbidden();
        $this->assertSame('Editor Sasaran Tetap', $target->refresh()->name);

        $this->delete(route('admin.users.destroy', $target))->assertForbidden();
        $this->assertDatabaseHas('users', ['id' => $target->id]);

        // Admin tetap dapat membuka manajemen pengguna.
        $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.users.index'))
            ->assertOk();
    }

    public function test_prd8_2_tamu_diarahkan_ke_login_saat_membuka_admin(): void
    {
        $this->get('/admin')->assertRedirect('/login');

        $adminUrls = [
            route('admin.dashboard'),
            route('admin.posts.index'),
            route('admin.announcements.index'),
            route('admin.laboratories.index'),
            route('admin.lab-schedules.index'),
            route('admin.study-programs.index'),
            route('admin.facilities.index'),
            route('admin.users.index'),
            route('admin.site-profile.edit'),
        ];

        foreach ($adminUrls as $url) {
            $this->get($url)->assertRedirect('/login');
        }

        $this->assertGuest();
        $this->get('/login')->assertOk();
    }

    public function test_prd8_3_admin_dapat_menambah_laboratorium(): void
    {
        $admin = User::factory()->admin()->create([
            'password' => 'rahasia-admin-123',
        ]);
        $program = StudyProgram::factory()->create([
            'name' => 'S1 Teknik Elektro PRD',
            'slug' => 's1-teknik-elektro-prd',
            'degree' => 'S1',
        ]);

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'rahasia-admin-123',
        ])->assertRedirect('/admin');
        $this->assertAuthenticatedAs($admin);

        $this->get(route('admin.laboratories.create'))->assertOk();

        $response = $this->post(route('admin.laboratories.store'), [
            'study_program_id' => $program->id,
            'name' => 'Laboratorium Sistem Tenaga Listrik',
            'description' => 'Laboratorium praktikum dan riset sistem tenaga listrik.',
            'location' => 'Gedung Teknik B, Lantai 2',
            'head_name' => 'Dr. Ir. Kepala Laboratorium, M.T.',
            'capacity' => 30,
            'image' => $this->imageUpload('jpg'),
        ]);

        $response->assertRedirect(route('admin.laboratories.index'))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status');

        $lab = Laboratory::query()->where('slug', 'laboratorium-sistem-tenaga-listrik')->first();
        $this->assertNotNull($lab);
        $this->assertSame($program->id, $lab->study_program_id);
        $this->assertSame(30, $lab->capacity);
        $this->assertSame('Dr. Ir. Kepala Laboratorium, M.T.', $lab->head_name);
        $this->assertNotNull($lab->image);
        Storage::assertExists($lab->image);

        $this->get(route('admin.laboratories.index'))
            ->assertOk()
            ->assertSee('Laboratorium Sistem Tenaga Listrik');
        $this->get('/laboratorium')
            ->assertOk()
            ->assertSee('Laboratorium Sistem Tenaga Listrik');
    }

    public function test_prd8_4_jadwal_bentrok_ditolak(): void
    {
        $admin = User::factory()->admin()->create();
        $lab = Laboratory::factory()->create(['name' => 'Lab Bentrok Utama']);
        $otherLab = Laboratory::factory()->create(['name' => 'Lab Lain Gedung Berbeda']);

        $this->actingAs($admin)->post(route('admin.lab-schedules.store'), [
            'laboratory_id' => $lab->id,
            'activity' => 'Praktikum Sistem Digital',
            'borrower' => 'Ir. Dosen Pengampu',
            'date' => '2027-03-10',
            'start_time' => '08:00',
            'end_time' => '10:00',
            'status' => LabSchedule::STATUS_TERJADWAL,
        ])->assertRedirect(route('admin.lab-schedules.index'));

        $this->assertSame(1, LabSchedule::query()->count());

        $overlappingRanges = [
            ['09:00', '11:00'], // tumpang tindih sebagian
            ['08:30', '09:30'], // berada di dalam jadwal lain
            ['07:00', '11:00'], // melingkupi jadwal lain
            ['08:00', '10:00'], // identik
        ];

        foreach ($overlappingRanges as [$start, $end]) {
            $this->from(route('admin.lab-schedules.create'))
                ->actingAs($admin)
                ->post(route('admin.lab-schedules.store'), [
                    'laboratory_id' => $lab->id,
                    'activity' => "Kegiatan Bentrok {$start}-{$end}",
                    'borrower' => 'Dosen Lain',
                    'date' => '2027-03-10',
                    'start_time' => $start,
                    'end_time' => $end,
                    'status' => LabSchedule::STATUS_TERJADWAL,
                ])
                ->assertRedirect(route('admin.lab-schedules.create'))
                ->assertSessionHasErrors('start_time');
        }

        // Status selesai juga bukan status batal sehingga tetap memblokir bentrok.
        $this->actingAs($admin)->post(route('admin.lab-schedules.store'), [
            'laboratory_id' => $lab->id,
            'activity' => 'Kegiatan Selesai yang Bentrok',
            'borrower' => 'Dosen Selesai',
            'date' => '2027-03-10',
            'start_time' => '09:00',
            'end_time' => '10:30',
            'status' => LabSchedule::STATUS_SELESAI,
        ])->assertSessionHasErrors('start_time');

        // Jadwal dengan status batal diabaikan dalam pengecekan bentrok (PRD bagian 6).
        $this->actingAs($admin)->post(route('admin.lab-schedules.store'), [
            'laboratory_id' => $lab->id,
            'activity' => 'Jadwal Batal Yang Bentrok',
            'borrower' => 'Dosen Batal',
            'date' => '2027-03-10',
            'start_time' => '09:00',
            'end_time' => '10:00',
            'status' => LabSchedule::STATUS_BATAL,
        ])->assertRedirect(route('admin.lab-schedules.index'));

        // Lab berbeda atau tanggal berbeda tidak dianggap bentrok.
        $this->actingAs($admin)->post(route('admin.lab-schedules.store'), [
            'laboratory_id' => $otherLab->id,
            'activity' => 'Kegiatan di Lab Lain Jam Sama',
            'borrower' => 'Dosen Lab Lain',
            'date' => '2027-03-10',
            'start_time' => '09:00',
            'end_time' => '10:00',
            'status' => LabSchedule::STATUS_TERJADWAL,
        ])->assertSessionHasNoErrors();

        $this->actingAs($admin)->post(route('admin.lab-schedules.store'), [
            'laboratory_id' => $lab->id,
            'activity' => 'Kegiatan di Tanggal Lain Jam Sama',
            'borrower' => 'Dosen Tanggal Lain',
            'date' => '2027-03-11',
            'start_time' => '09:00',
            'end_time' => '10:00',
            'status' => LabSchedule::STATUS_TERJADWAL,
        ])->assertSessionHasNoErrors();

        $this->assertSame(4, LabSchedule::query()->count());
        $this->assertSame(1, LabSchedule::query()->where('activity', 'Praktikum Sistem Digital')->count());
    }

    public function test_prd8_5_halaman_publik_laboratorium_dapat_dibuka(): void
    {
        $program = StudyProgram::factory()->create([
            'name' => 'S1 Teknik Informatika Publik',
            'slug' => 's1-teknik-informatika-publik',
        ]);
        $otherProgram = StudyProgram::factory()->create([
            'name' => 'S1 Teknik Sipil Publik',
            'slug' => 's1-teknik-sipil-publik',
        ]);

        $lab = Laboratory::factory()->for($program)->create([
            'name' => 'Laboratorium Jaringan dan Keamanan Siber',
            'slug' => 'laboratorium-jaringan-dan-keamanan-siber',
            'description' => 'Deskripsi detail laboratorium jaringan dari database.',
            'location' => 'Gedung C Lantai 3 Ruang 301',
            'head_name' => 'Dr. Kepala Laboratorium Siber',
            'capacity' => 36,
            'image' => 'laboratories/lab-siber.jpg',
        ]);

        $otherLab = Laboratory::factory()->for($otherProgram)->create([
            'name' => 'Laboratorium Beton dan Struktur',
            'slug' => 'laboratorium-beton-dan-struktur',
        ]);

        LabSchedule::factory()->for($lab)->create([
            'activity' => 'Praktikum Konfigurasi Router Cisco',
            'borrower' => 'Ir. Dosen Jaringan',
            'date' => '2027-04-12',
            'start_time' => '08:00:00',
            'end_time' => '10:00:00',
            'status' => LabSchedule::STATUS_TERJADWAL,
        ]);
        LabSchedule::factory()->for($otherLab)->create([
            'activity' => 'Praktikum Uji Tekan Beton',
        ]);

        // Pengunjung (tanpa login) dapat membuka direktori dan detail laboratorium.
        $this->get('/laboratorium')
            ->assertOk()
            ->assertSee('Laboratorium Jaringan dan Keamanan Siber')
            ->assertSee('Laboratorium Beton dan Struktur')
            ->assertSee('Gedung C Lantai 3 Ruang 301')
            ->assertSee(route('laboratorium.show', $lab->slug));

        $this->get('/laboratorium?prodi=s1-teknik-informatika-publik')
            ->assertOk()
            ->assertSee('Laboratorium Jaringan dan Keamanan Siber')
            ->assertDontSee('Laboratorium Beton dan Struktur');

        $detail = $this->get('/laboratorium/'.$lab->slug);
        $detail->assertOk()
            ->assertSee('Laboratorium Jaringan dan Keamanan Siber')
            ->assertSee('Deskripsi detail laboratorium jaringan dari database.')
            ->assertSee('Gedung C Lantai 3 Ruang 301')
            ->assertSee('Dr. Kepala Laboratorium Siber')
            ->assertSee('36 Mahasiswa')
            ->assertSee(MediaUrl::url('laboratories/lab-siber.jpg'))
            ->assertSee('Praktikum Konfigurasi Router Cisco')
            ->assertSee('08.00 - 10.00 WIB')
            ->assertDontSee('Praktikum Uji Tekan Beton');

        $this->get('/laboratorium/slug-laboratorium-tidak-terdaftar')->assertNotFound();
    }

    public function test_prd8_6_editor_dapat_menambah_berita(): void
    {
        $editor = User::factory()->editor()->create([
            'password' => 'rahasia-editor-123',
        ]);

        $this->post('/login', [
            'email' => $editor->email,
            'password' => 'rahasia-editor-123',
        ])->assertRedirect('/admin');
        $this->assertAuthenticatedAs($editor);

        $this->get(route('admin.posts.create'))->assertOk();

        $response = $this->post(route('admin.posts.store'), [
            'title' => 'Tim Robotika FT Juara Kompetisi Nasional 2026',
            'excerpt' => 'Tim robotika Fakultas Teknik meraih juara pertama tingkat nasional.',
            'body' => '<p>Prestasi membanggakan diraih tim robotika Fakultas Teknik.</p>',
            'published_at' => '2026-12-01T09:30',
            'image' => $this->imageUpload('png'),
        ]);

        $response->assertRedirect(route('admin.posts.index'))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status');

        $post = Post::query()->where('slug', 'tim-robotika-ft-juara-kompetisi-nasional-2026')->first();
        $this->assertNotNull($post);
        $this->assertSame($editor->id, $post->user_id);
        $this->assertSame('2026-12-01 09:30', $post->published_at?->format('Y-m-d H:i'));
        $this->assertNotNull($post->image);
        Storage::assertExists($post->image);

        $this->get(route('admin.posts.index'))
            ->assertOk()
            ->assertSee('Tim Robotika FT Juara Kompetisi Nasional 2026');
        $this->get('/berita')
            ->assertOk()
            ->assertSee('Tim Robotika FT Juara Kompetisi Nasional 2026');
        $this->get('/berita/'.$post->slug)
            ->assertOk()
            ->assertSee('Prestasi membanggakan diraih tim robotika Fakultas Teknik.');
    }

    public function test_prd8_semua_halaman_publik_berjalan_dan_memiliki_penanda_responsif(): void
    {
        SiteProfile::factory()->create([
            'dean_name' => 'Prof. Dekan Pengujian Responsif',
            'vision' => 'Visi unggul menuju fakultas teknik terdepan.',
            'mission' => 'Misi pertama pengajaran.'."\n".'Misi kedua penelitian.',
        ]);
        $program = StudyProgram::factory()->create(['name' => 'S1 Program Studi Uji', 'slug' => 's1-program-studi-uji']);
        $lab = Laboratory::factory()->for($program)->create([
            'name' => 'Laboratorium Uji Tampilan Responsif',
            'slug' => 'laboratorium-uji-tampilan-responsif',
        ]);
        LabSchedule::factory()->for($lab)->create();
        Facility::factory()->create(['name' => 'Aula Fakultas Uji Responsif']);
        $post = Post::factory()->for(User::factory())->published()->create([
            'title' => 'Berita Publik Uji Responsif',
            'slug' => 'berita-publik-uji-responsif',
        ]);
        $announcement = Announcement::factory()->for(User::factory())->published()->create([
            'title' => 'Pengumuman Publik Uji Responsif',
            'slug' => 'pengumuman-publik-uji-responsif',
        ]);

        $urls = [
            '/',
            '/profil',
            '/program-studi',
            '/program-studi/'.$program->slug,
            '/fasilitas',
            '/berita',
            '/berita/'.$post->slug,
            '/pengumuman',
            '/pengumuman/'.$announcement->slug,
            '/laboratorium',
            '/laboratorium/'.$lab->slug,
            '/jadwal-lab',
        ];

        foreach ($urls as $url) {
            $response = $this->get($url)->assertOk();
            $html = (string) $response->getContent();

            // Viewport standar mobile agar lebar 360 px dirender sebagai mobile layout.
            $this->assertStringContainsString(
                '<meta name="viewport" content="width=device-width, initial-scale=1">',
                $html,
                "Meta viewport tidak ditemukan pada {$url}"
            );

            // Mobile-first Tailwind: terdapat kelas breakpoint layar lebar (1366 px masuk breakpoint lg).
            $this->assertStringContainsString('lg:', $html, "Breakpoint layar lebar tidak ditemukan pada {$url}");

            // Tidak ada elemen yang dipaksa selebar layar tetap dalam px inline style.
            $this->assertDoesNotMatchRegularExpression('/style="[^"]*width:\s*\d{3,}px/', $html);
        }
    }

    public function test_prd8_login_dan_dua_role_berfungsi_sesuai_matriks_hak_akses(): void
    {
        // PRD bagian 2: tidak ada registrasi publik.
        $this->get('/register')->assertNotFound();

        $admin = User::factory()->admin()->create(['password' => 'kata-sandi-admin-1']);
        $editor = User::factory()->editor()->create(['password' => 'kata-sandi-editor-1']);

        // Login sebagai editor: hanya modul berita & pengumuman yang boleh dikelola.
        $this->post('/login', ['email' => $editor->email, 'password' => 'kata-sandi-editor-1'])
            ->assertRedirect('/admin');
        $this->assertAuthenticatedAs($editor);

        $this->get(route('admin.dashboard'))->assertOk();
        $this->get(route('admin.posts.index'))->assertOk();
        $this->get(route('admin.announcements.index'))->assertOk();

        $editorForbiddenUrls = [
            ['GET', route('admin.laboratories.index')],
            ['GET', route('admin.laboratories.create')],
            ['POST', route('admin.laboratories.store')],
            ['GET', route('admin.lab-schedules.index')],
            ['GET', route('admin.lab-schedules.create')],
            ['POST', route('admin.lab-schedules.store')],
            ['GET', route('admin.study-programs.index')],
            ['POST', route('admin.study-programs.store')],
            ['GET', route('admin.facilities.index')],
            ['POST', route('admin.facilities.store')],
            ['GET', route('admin.site-profile.edit')],
            ['PUT', route('admin.site-profile.update')],
        ];

        foreach ($editorForbiddenUrls as [$method, $url]) {
            $this->call($method, $url)->assertForbidden();
        }

        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();

        // Login sebagai admin: seluruh modul admin dapat dibuka.
        $this->post('/login', ['email' => $admin->email, 'password' => 'kata-sandi-admin-1'])
            ->assertRedirect('/admin');
        $this->assertAuthenticatedAs($admin);

        foreach ([
            route('admin.dashboard'),
            route('admin.posts.index'),
            route('admin.announcements.index'),
            route('admin.laboratories.index'),
            route('admin.lab-schedules.index'),
            route('admin.study-programs.index'),
            route('admin.facilities.index'),
            route('admin.users.index'),
            route('admin.site-profile.edit'),
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_prd8_crud_laboratorium_dan_lab_schedules_berfungsi_lengkap(): void
    {
        $admin = User::factory()->admin()->create();
        $program = StudyProgram::factory()->create();

        // C: Laboratorium
        $this->actingAs($admin)->post(route('admin.laboratories.store'), [
            'study_program_id' => $program->id,
            'name' => 'Lab CRUD Lengkap Terpadu',
            'description' => 'Deskripsi awal laboratorium.',
            'location' => 'Gedung D Lantai 1',
            'head_name' => 'Dr. Kepala CRUD',
            'capacity' => 25,
            'image' => $this->imageUpload('jpg'),
        ])->assertRedirect(route('admin.laboratories.index'));

        $lab = Laboratory::query()->where('slug', 'lab-crud-lengkap-terpadu')->firstOrFail();

        // R: Laboratorium
        $this->actingAs($admin)->get(route('admin.laboratories.index'))->assertOk()->assertSee('Lab CRUD Lengkap Terpadu');
        $this->actingAs($admin)->get(route('admin.laboratories.edit', $lab))->assertOk();

        // U: Laboratorium
        $this->actingAs($admin)->put(route('admin.laboratories.update', $lab), [
            'study_program_id' => $program->id,
            'name' => 'Lab CRUD Lengkap Terbarui',
            'description' => 'Deskripsi laboratorium sudah diperbarui.',
            'location' => 'Gedung D Lantai 3',
            'head_name' => 'Dr. Kepala CRUD Baru',
            'capacity' => 28,
        ])->assertRedirect(route('admin.laboratories.index'));

        $lab->refresh();
        $this->assertSame('Lab CRUD Lengkap Terbarui', $lab->name);
        $this->assertSame('lab-crud-lengkap-terbarui', $lab->slug);
        $this->assertSame(28, $lab->capacity);

        // C: Jadwal lab
        $this->actingAs($admin)->get(route('admin.lab-schedules.create'))->assertOk();
        $this->actingAs($admin)->post(route('admin.lab-schedules.store'), [
            'laboratory_id' => $lab->id,
            'activity' => 'Praktikum CRUD Awal',
            'borrower' => 'Dosen CRUD Awal',
            'date' => '2027-05-20',
            'start_time' => '08:00',
            'end_time' => '10:00',
            'status' => LabSchedule::STATUS_TERJADWAL,
        ])->assertRedirect(route('admin.lab-schedules.index'));

        $schedule = LabSchedule::query()->where('activity', 'Praktikum CRUD Awal')->firstOrFail();

        // R: Jadwal lab
        $this->actingAs($admin)->get(route('admin.lab-schedules.index'))
            ->assertOk()
            ->assertSee('Praktikum CRUD Awal')
            ->assertSee("onsubmit=\"return confirm('Hapus jadwal ini?');\"", false);
        $this->actingAs($admin)->get(route('admin.lab-schedules.edit', $schedule))->assertOk();

        // U: Jadwal lab
        $this->actingAs($admin)->put(route('admin.lab-schedules.update', $schedule), [
            'laboratory_id' => $lab->id,
            'activity' => 'Praktikum CRUD Diperbarui',
            'borrower' => 'Dosen CRUD Baru',
            'date' => '2027-05-21',
            'start_time' => '13:00',
            'end_time' => '15:00',
            'status' => LabSchedule::STATUS_SELESAI,
        ])->assertRedirect(route('admin.lab-schedules.index'));

        $schedule->refresh();
        $this->assertSame('Praktikum CRUD Diperbarui', $schedule->activity);
        $this->assertSame('2027-05-21', $schedule->date?->toDateString());
        $this->assertSame(LabSchedule::STATUS_SELESAI, $schedule->status);

        // D: Jadwal lab satu per satu
        $extraSchedule = LabSchedule::factory()->for($lab)->create(['date' => '2027-05-22']);
        $this->actingAs($admin)->delete(route('admin.lab-schedules.destroy', $schedule))
            ->assertRedirect(route('admin.lab-schedules.index'));
        $this->assertDatabaseMissing('lab_schedules', ['id' => $schedule->id]);
        $this->assertDatabaseHas('lab_schedules', ['id' => $extraSchedule->id]);

        // D: Menghapus lab ikut menghapus jadwalnya (PRD bagian 6) dan membersihkan gambar.
        $labImage = $lab->image;
        $this->assertNotNull($labImage);
        Storage::assertExists($labImage);

        $this->actingAs($admin)->delete(route('admin.laboratories.destroy', $lab))
            ->assertRedirect(route('admin.laboratories.index'));
        $this->assertDatabaseMissing('laboratories', ['id' => $lab->id]);
        $this->assertDatabaseMissing('lab_schedules', ['id' => $extraSchedule->id]);
        Storage::assertMissing($labImage);
    }

    public function test_prd8_validasi_judul_nama_dan_gambar_berjalan_di_server(): void
    {
        $editor = User::factory()->editor()->create();
        $admin = User::factory()->admin()->create();
        $program = StudyProgram::factory()->create();

        // Judul/nama wajib dan maksimal 150 karakter di setiap modul ber-slug.
        $modules = [
            'posts' => [
                'user' => $editor,
                'store' => route('admin.posts.store'),
                'field' => 'title',
                'payload' => ['excerpt' => 'Ringkasan valid', 'body' => 'Isi berita valid'],
            ],
            'announcements' => [
                'user' => $editor,
                'store' => route('admin.announcements.store'),
                'field' => 'title',
                'payload' => ['body' => 'Isi pengumuman valid'],
            ],
            'study_programs' => [
                'user' => $admin,
                'store' => route('admin.study-programs.store'),
                'field' => 'name',
                'payload' => ['degree' => 'S1', 'description' => 'Deskripsi prodi valid'],
            ],
            'facilities' => [
                'user' => $admin,
                'store' => route('admin.facilities.store'),
                'field' => 'name',
                'payload' => ['description' => 'Deskripsi fasilitas valid'],
            ],
            'laboratories' => [
                'user' => $admin,
                'store' => route('admin.laboratories.store'),
                'field' => 'name',
                'payload' => [
                    'study_program_id' => $program->id,
                    'description' => 'Deskripsi lab valid',
                    'location' => 'Gedung E',
                    'head_name' => 'Dr. Kepala Lab',
                    'capacity' => 20,
                ],
            ],
        ];

        foreach ($modules as $module => $config) {
            $base = array_merge($config['payload'], [$config['field'] => 'Nama Valid '.$module]);

            // Kosong wajib ditolak.
            $this->actingAs($config['user'])
                ->post($config['store'], array_merge($base, [$config['field'] => '']))
                ->assertSessionHasErrors($config['field']);

            // 151 karakter ditolak.
            $this->actingAs($config['user'])
                ->post($config['store'], array_merge($base, [$config['field'] => str_repeat('a', 151)]))
                ->assertSessionHasErrors($config['field']);

            // Tepat 150 karakter diterima.
            $exactName = 'Uji-'.$module.'-'.str_repeat('b', 150 - strlen('Uji-'.$module.'-'));
            $this->actingAs($config['user'])
                ->post($config['store'], array_merge($base, [$config['field'] => $exactName]))
                ->assertSessionHasNoErrors();
        }

        // Gambar: jpg, png, webp diterima.
        $this->actingAs($admin);
        foreach (['jpg', 'png', 'webp'] as $format) {
            $response = $this->post(route('admin.facilities.store'), [
                'name' => 'Fasilitas Format '.$format,
                'description' => 'Menguji format gambar '.$format,
                'image' => $this->imageUpload($format),
            ]);
            $response->assertSessionHasNoErrors();

            $facility = Facility::query()->where('name', 'Fasilitas Format '.$format)->firstOrFail();
            $this->assertNotNull($facility->image);
            Storage::assertExists($facility->image);
        }

        // Gambar: gif, pdf, dan ukuran > 2 MB ditolak.
        $this->post(route('admin.facilities.store'), [
            'name' => 'Fasilitas Format GIF',
            'description' => 'GIF tidak diizinkan sesuai PRD.',
            'image' => $this->imageUpload('gif'),
        ])->assertSessionHasErrors('image');

        $pdfPath = $this->createTempFile("%PDF-1.4\n1 0 obj\n<<>>\nendobj\ntrailer\n<<>>\n%%EOF\n");
        $this->post(route('admin.facilities.store'), [
            'name' => 'Fasilitas Format PDF',
            'description' => 'PDF bukan gambar.',
            'image' => new UploadedFile($pdfPath, 'dokumen.pdf', 'application/pdf', null, true),
        ])->assertSessionHasErrors('image');

        $this->post(route('admin.facilities.store'), [
            'name' => 'Fasilitas Gambar Oversize',
            'description' => 'Ukuran lebih dari 2 MB.',
            'image' => $this->imageUpload('jpg', 2 * 1024 * 1024),
        ])->assertSessionHasErrors('image');

        $this->assertDatabaseMissing('facilities', ['name' => 'Fasilitas Format GIF']);
        $this->assertDatabaseMissing('facilities', ['name' => 'Fasilitas Format PDF']);
        $this->assertDatabaseMissing('facilities', ['name' => 'Fasilitas Gambar Oversize']);
    }

    public function test_prd8_validasi_kapasitas_waktu_selesai_dan_status_jadwal_berjalan(): void
    {
        $admin = User::factory()->admin()->create();
        $program = StudyProgram::factory()->create();

        $labPayload = [
            'study_program_id' => $program->id,
            'name' => 'Lab Validasi Kapasitas',
            'description' => 'Deskripsi laboratorium kapasitas.',
            'location' => 'Gedung F',
            'head_name' => 'Dr. Kepala Kapasitas',
            'capacity' => 20,
        ];

        foreach ([0, -5, '2.5', 'banyak'] as $invalidCapacity) {
            $this->actingAs($admin)->post(route('admin.laboratories.store'), array_merge($labPayload, [
                'capacity' => $invalidCapacity,
            ]))->assertSessionHasErrors('capacity');
        }

        $this->actingAs($admin)->post(route('admin.laboratories.store'), array_merge($labPayload, [
            'capacity' => 1,
        ]))->assertSessionHasNoErrors();

        $lab = Laboratory::query()->where('slug', 'lab-validasi-kapasitas')->firstOrFail();
        $schedulePayload = [
            'laboratory_id' => $lab->id,
            'activity' => 'Praktikum Validasi Waktu',
            'borrower' => 'Dosen Validasi',
            'date' => '2027-06-15',
            'start_time' => '09:00',
            'end_time' => '11:00',
            'status' => LabSchedule::STATUS_TERJADWAL,
        ];

        // end_time sama dengan start_time ditolak.
        $this->actingAs($admin)->post(route('admin.lab-schedules.store'), array_merge($schedulePayload, [
            'end_time' => '09:00',
        ]))->assertSessionHasErrors('end_time');

        // end_time sebelum start_time ditolak.
        $this->actingAs($admin)->post(route('admin.lab-schedules.store'), array_merge($schedulePayload, [
            'end_time' => '08:30',
        ]))->assertSessionHasErrors('end_time');

        // Status di luar tiga nilai PRD ditolak.
        $this->actingAs($admin)->post(route('admin.lab-schedules.store'), array_merge($schedulePayload, [
            'status' => 'disetujui',
        ]))->assertSessionHasErrors('status');

        // Kegiatan dan peminjam maksimal 150 karakter.
        $this->actingAs($admin)->post(route('admin.lab-schedules.store'), array_merge($schedulePayload, [
            'activity' => str_repeat('k', 151),
        ]))->assertSessionHasErrors('activity');
        $this->actingAs($admin)->post(route('admin.lab-schedules.store'), array_merge($schedulePayload, [
            'borrower' => str_repeat('p', 151),
        ]))->assertSessionHasErrors('borrower');

        $this->assertSame(0, LabSchedule::query()->count());

        // Berlaku juga saat memperbarui jadwal.
        $schedule = LabSchedule::factory()->for($lab)->create([
            'date' => '2027-06-16',
            'start_time' => '09:00:00',
            'end_time' => '11:00:00',
        ]);
        $this->actingAs($admin)->put(route('admin.lab-schedules.update', $schedule), array_merge($schedulePayload, [
            'date' => '2027-06-16',
            'start_time' => '14:00',
            'end_time' => '13:00',
        ]))->assertSessionHasErrors('end_time');
    }

    public function test_prd8_slug_dibuat_otomatis_dan_unik(): void
    {
        $editor = User::factory()->editor()->create();
        $admin = User::factory()->admin()->create();
        $program = StudyProgram::factory()->create();

        $cases = [
            'posts' => [
                'model' => Post::class,
                'user' => $editor,
                'store' => route('admin.posts.store'),
                'updateRoute' => 'admin.posts.update',
                'field' => 'title',
                'name' => 'Prestasi Mahasiswa Teknik',
                'collision' => 'Prestasi Mahasiswa Teknik!!!',
                'payload' => ['excerpt' => 'Ringkasan unik', 'body' => 'Isi berita unik'],
            ],
            'announcements' => [
                'model' => Announcement::class,
                'user' => $editor,
                'store' => route('admin.announcements.store'),
                'updateRoute' => 'admin.announcements.update',
                'field' => 'title',
                'name' => 'Pengumuman Jadwal Kuliah',
                'collision' => 'Pengumuman Jadwal Kuliah?',
                'payload' => ['body' => 'Isi pengumuman unik'],
            ],
            'study-programs' => [
                'model' => StudyProgram::class,
                'user' => $admin,
                'store' => route('admin.study-programs.store'),
                'updateRoute' => 'admin.study-programs.update',
                'field' => 'name',
                'name' => 'Program Studi Robotika',
                'collision' => 'Program Studi Robotika!!',
                'payload' => ['degree' => 'S1', 'description' => 'Deskripsi prodi'],
            ],
            'facilities' => [
                'model' => Facility::class,
                'user' => $admin,
                'store' => route('admin.facilities.store'),
                'updateRoute' => 'admin.facilities.update',
                'field' => 'name',
                'name' => 'Gedung Kuliah Bersama',
                'collision' => 'Gedung Kuliah Bersama...',
                'payload' => ['description' => 'Deskripsi fasilitas'],
            ],
            'laboratories' => [
                'model' => Laboratory::class,
                'user' => $admin,
                'store' => route('admin.laboratories.store'),
                'updateRoute' => 'admin.laboratories.update',
                'field' => 'name',
                'name' => 'Lab Material Maju',
                'collision' => 'Lab Material Maju??',
                'payload' => [
                    'study_program_id' => $program->id,
                    'description' => 'Deskripsi lab',
                    'location' => 'Gedung G',
                    'head_name' => 'Dr. Kepala Lab Material',
                    'capacity' => 24,
                ],
            ],
        ];

        foreach ($cases as $label => $case) {
            $expectedSlug = Str::slug($case['name']);
            $base = array_merge($case['payload'], [$case['field'] => $case['name']]);

            $this->actingAs($case['user'])
                ->post($case['store'], $base)
                ->assertSessionHasNoErrors();

            $modelClass = $case['model'];
            $record = $modelClass::query()->where('slug', $expectedSlug)->firstOrFail();
            $this->assertSame($expectedSlug, $record->slug, "Slug otomatis salah pada {$label}");

            // Nama sedikit berbeda namun menghasilkan slug sama harus ditolak karena slug unik.
            $this->actingAs($case['user'])
                ->post($case['store'], array_merge($base, [$case['field'] => $case['collision']]))
                ->assertSessionHasErrors('slug');

            $this->assertSame(1, $modelClass::query()->where('slug', $expectedSlug)->count(), "Slug duplikat tersimpan pada {$label}");

            // Update data tanpa mengganti nama tidak boleh terkena error slug unik terhadap dirinya sendiri.
            $updateUrl = route($case['updateRoute'], $record);
            $this->actingAs($case['user'])
                ->put($updateUrl, $base)
                ->assertSessionHasNoErrors();
        }
    }

    public function test_prd8_jadwal_yang_bersentuhan_di_batas_waktu_tidak_bentrok(): void
    {
        $admin = User::factory()->admin()->create();
        $lab = Laboratory::factory()->create();

        $storeSchedule = fn (string $activity, string $start, string $end, string $date = '2027-07-20', string $status = LabSchedule::STATUS_TERJADWAL) => $this
            ->actingAs($admin)
            ->post(route('admin.lab-schedules.store'), [
                'laboratory_id' => $lab->id,
                'activity' => $activity,
                'borrower' => 'Peminjam '.$activity,
                'date' => $date,
                'start_time' => $start,
                'end_time' => $end,
                'status' => $status,
            ]);

        // Simpan lewat form (input type=time bernilai HH:MM).
        $storeSchedule('Sesi Pagi', '08:00', '10:00')->assertSessionHasNoErrors();

        // Mulai tepat ketika sesi pagi berakhir (10:00) dan berakhir tepat ketika sesi pagi mulai (08:00).
        $storeSchedule('Sesi Menjelang Siang', '10:00', '12:00')->assertSessionHasNoErrors();
        $storeSchedule('Sesi Sebelum Pagi', '06:00', '08:00')->assertSessionHasNoErrors();

        // Meskipun satu menit bersinggungan harus ditolak.
        $storeSchedule('Sesi Tumpang Tindih Satu Menit', '09:59', '12:30')->assertSessionHasErrors('start_time');

        // Data jadwal lain yang tersimpan dengan format HH:MM:SS juga tetap konsisten.
        LabSchedule::factory()->for($lab)->create([
            'activity' => 'Sesi Sore Data Lama',
            'date' => '2027-07-20',
            'start_time' => '14:00:00',
            'end_time' => '16:00:00',
            'status' => LabSchedule::STATUS_TERJADWAL,
        ]);
        $storeSchedule('Sesi Setelah Sore', '16:00', '17:30')->assertSessionHasNoErrors();

        // Update yang tumpang tindih dengan jadwal lain tetap ditolak.
        $pagi = LabSchedule::query()->where('activity', 'Sesi Pagi')->firstOrFail();
        $this->actingAs($admin)->put(route('admin.lab-schedules.update', $pagi), [
            'laboratory_id' => $lab->id,
            'activity' => 'Sesi Pagi',
            'borrower' => 'Peminjam Sesi Pagi',
            'date' => '2027-07-20',
            'start_time' => '06:00',
            'end_time' => '10:00',
            'status' => LabSchedule::STATUS_TERJADWAL,
        ])->assertSessionHasErrors('start_time'); // 06:00-10:00 bertemu Sesi Sebelum Pagi 06:00-08:00

        // Update jadwal sendiri ke posisi bersentuhan dengan dua jadwal lain tidak dianggap bentrok (diri sendiri diabaikan).
        $this->actingAs($admin)->put(route('admin.lab-schedules.update', $pagi), [
            'laboratory_id' => $lab->id,
            'activity' => 'Sesi Pagi',
            'borrower' => 'Peminjam Sesi Pagi',
            'date' => '2027-07-20',
            'start_time' => '08:00',
            'end_time' => '10:00',
            'status' => LabSchedule::STATUS_TERJADWAL,
        ])->assertSessionHasNoErrors();
    }

    public function test_prd8_paginasi_berjalan_pada_daftar_admin_dan_publik(): void
    {
        $admin = User::factory()->admin()->create();
        $author = User::factory()->editor()->create();
        $program = StudyProgram::factory()->create();
        $lab = Laboratory::factory()->for($program)->create();

        User::factory()->count(12)->editor()->create();
        Post::factory()->count(12)->for($author)->create(['published_at' => '2026-12-01 08:00:00']);
        Announcement::factory()->count(12)->for($author)->create(['published_at' => '2026-12-01 08:00:00']);

        for ($i = 1; $i <= 12; $i++) {
            Facility::factory()->create(['name' => "Fasilitas Paginasi {$i}", 'slug' => "fasilitas-paginasi-{$i}"]);
            StudyProgram::factory()->create(['name' => "Prodi Paginasi {$i}", 'slug' => "prodi-paginasi-{$i}"]);
            Laboratory::factory()->for($program)->create(['name' => "Lab Paginasi {$i}", 'slug' => "lab-paginasi-{$i}"]);
            LabSchedule::factory()->for($lab)->create([
                'date' => '2027-08-10',
                'start_time' => sprintf('%02d:00:00', $i + 6),
                'end_time' => sprintf('%02d:30:00', $i + 6),
            ]);
        }

        // 12 data tambahan (plus admin & author sudah ada) -> minimal 2 halaman.
        $adminCases = [
            [route('admin.posts.index'), 'posts', Post::count()],
            [route('admin.announcements.index'), 'announcements', Announcement::count()],
            [route('admin.study-programs.index'), 'programs', StudyProgram::count()],
            [route('admin.facilities.index'), 'facilities', Facility::count()],
            [route('admin.laboratories.index'), 'laboratories', Laboratory::count()],
            [route('admin.lab-schedules.index'), 'schedules', LabSchedule::count()],
            [route('admin.users.index'), 'users', User::count()],
        ];

        foreach ($adminCases as [$url, $viewKey, $total]) {
            $pageOne = $this->actingAs($admin)->get($url)->assertOk();
            $paginatorOne = $pageOne->viewData($viewKey);
            $this->assertNotNull($paginatorOne, "Paginator {$viewKey} tidak dikirim ke view {$url}");
            $this->assertSame($total, $paginatorOne->total());
            $this->assertGreaterThan(1, $paginatorOne->lastPage());
            $this->assertCount(10, $paginatorOne->items());

            $nextUrl = $paginatorOne->nextPageUrl();
            $this->assertNotNull($nextUrl);
            $pageOne->assertSee($nextUrl, false);

            $pageTwo = $this->actingAs($admin)->get($nextUrl)->assertOk();
            $paginatorTwo = $pageTwo->viewData($viewKey);
            $this->assertSame(2, $paginatorTwo->currentPage());
            $this->assertCount($total - 10, $paginatorTwo->items());
        }

        // Paginasi halaman publik (tanpa login) juga berfungsi dan mempertahankan query string filter.
        $publicUrls = [
            route('laboratorium.index', ['q' => 'Lab']),
            route('jadwal-lab.index'),
            route('berita.index'),
            route('pengumuman.index'),
            route('fasilitas.index'),
            route('program-studi.index'),
        ];

        foreach ($publicUrls as $url) {
            $pageOne = $this->get($url)->assertOk();
            $paginatorOne = $pageOne->viewData('paginator');
            $this->assertNotNull($paginatorOne, "Paginator publik tidak ditemukan pada {$url}");
            $this->assertGreaterThan(1, $paginatorOne->lastPage(), "Halaman publik {$url} seharusnya memiliki lebih dari 1 halaman");

            $nextUrl = $paginatorOne->nextPageUrl();
            $this->assertNotNull($nextUrl);
            $pageOne->assertSee($nextUrl);

            $pageTwo = $this->get($nextUrl)->assertOk();
            $paginatorTwo = $pageTwo->viewData('paginator');
            $this->assertSame(2, $paginatorTwo->currentPage());
            $this->assertSame($paginatorOne->total(), $paginatorTwo->total());
        }
    }

    public function test_prd8_unggahan_dan_pratinjau_gambar_mengikuti_disk_default(): void
    {
        $admin = User::factory()->admin()->create();
        $program = StudyProgram::factory()->create();

        // Tampilan gambar publik dan pratinjau admin mengikuti disk default (FILESYSTEM_DISK).
        config()->set('filesystems.default', 's3');
        config()->set('filesystems.disks.s3.url', 'https://cdn.example.test/uploads');

        $this->assertSame(
            'https://cdn.example.test/uploads/posts/contoh.jpg',
            MediaUrl::url('posts/contoh.jpg')
        );

        $existing = Laboratory::factory()->for($program)->create([
            'name' => 'Lab Pratinjau Disk Default',
            'image' => 'laboratories/contoh.jpg',
        ]);
        $this->actingAs($admin)
            ->get(route('admin.laboratories.edit', $existing))
            ->assertOk()
            ->assertSee('https://cdn.example.test/uploads/laboratories/contoh.jpg');

        // Unggahan baru ditulis ke disk default, bukan ke disk "public" yang ditulis langsung.
        Storage::fake('s3');

        $this->actingAs($admin)->post(route('admin.laboratories.store'), [
            'study_program_id' => $program->id,
            'name' => 'Lab Unggahan Disk Default',
            'description' => 'Uji unggahan mengikuti FILESYSTEM_DISK.',
            'location' => 'Gedung H',
            'head_name' => 'Dr. Kepala Disk Default',
            'capacity' => 20,
            'image' => $this->imageUpload('jpg'),
        ])->assertRedirect(route('admin.laboratories.index'));

        $lab = Laboratory::query()->where('slug', 'lab-unggahan-disk-default')->firstOrFail();
        $this->assertNotNull($lab->image);
        Storage::assertExists($lab->image);
        Storage::disk('public')->assertMissing($lab->image);
    }

    /**
     * Membuat UploadedFile gambar valid tanpa membutuhkan ekstensi GD.
     */
    private function imageUpload(string $format, int $extraBytes = 0): UploadedFile
    {
        $fileName = 'unggahan-'.uniqid('', true).'.'.$format;

        if ($format === 'jpg' || $format === 'jpeg') {
            $target = $this->createTempFile(file_get_contents(public_path('images/lab_highlight_1.jpg')) ?: '');
            if ($extraBytes > 0) {
                file_put_contents($target, str_repeat('x', $extraBytes), FILE_APPEND);
            }

            return new UploadedFile($target, $fileName, 'image/jpeg', null, true);
        }

        if ($format === 'png') {
            $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');
            $target = $this->createTempFile($png === false ? '' : $png);

            return new UploadedFile($target, $fileName, 'image/png', null, true);
        }

        if ($format === 'webp') {
            $webp = hex2bin('524946461e0000005745425056503820120000001005fe9f9f0102020147f600000000');
            $target = $this->createTempFile($webp === false ? '' : $webp);

            return new UploadedFile($target, $fileName, 'image/webp', null, true);
        }

        $gif = base64_decode('R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7');
        $target = $this->createTempFile($gif === false ? '' : $gif);

        return new UploadedFile($target, $fileName, 'image/gif', null, true);
    }

    private function createTempFile(string $content): string
    {
        $path = tempnam(sys_get_temp_dir(), 'prd8_');
        if ($path === false) {
            throw new \RuntimeException('Gagal membuat file sementara untuk pengujian.');
        }

        file_put_contents($path, $content);
        $this->tempFiles[] = $path;

        return $path;
    }
}
