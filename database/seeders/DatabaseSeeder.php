<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\Laboratory;
use App\Models\LabSchedule;
use App\Models\Post;
use App\Models\SiteProfile;
use App\Models\StudyProgram;
use App\Models\User;
use App\Support\SampleContentData;
use App\Support\SampleLabData;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = $this->seedUsers();
        $editor = User::query()->where('email', env('SEED_EDITOR_EMAIL', 'editor@fakultas-teknik.test'))->firstOrFail();

        $this->seedSiteProfile();
        $this->seedStudyPrograms();
        $this->seedFacilities();
        $this->seedNews($admin, $editor);
        $this->seedAnnouncements($admin, $editor);
        $this->seedLaboratoriesAndSchedules();
    }

    private function seedUsers(): User
    {
        $adminPassword = env('SEED_ADMIN_PASSWORD');
        $editorPassword = env('SEED_EDITOR_PASSWORD');

        if (! is_string($adminPassword) || $adminPassword === '' || ! is_string($editorPassword) || $editorPassword === '') {
            throw new RuntimeException('SEED_ADMIN_PASSWORD dan SEED_EDITOR_PASSWORD wajib diisi di .env sebelum menjalankan seeder.');
        }

        $admin = User::query()->updateOrCreate(
            ['email' => env('SEED_ADMIN_EMAIL', 'admin@fakultas-teknik.test')],
            [
                'name' => env('SEED_ADMIN_NAME', 'Administrator Fakultas Teknik'),
                'role' => User::ROLE_ADMIN,
                'password' => Hash::make($adminPassword),
                'email_verified_at' => now(),
            ]
        );

        User::query()->updateOrCreate(
            ['email' => env('SEED_EDITOR_EMAIL', 'editor@fakultas-teknik.test')],
            [
                'name' => env('SEED_EDITOR_NAME', 'Editor Konten'),
                'role' => User::ROLE_EDITOR,
                'password' => Hash::make($editorPassword),
                'email_verified_at' => now(),
            ]
        );

        return $admin;
    }

    private function seedSiteProfile(): void
    {
        $profile = SampleContentData::profile();

        SiteProfile::query()->updateOrCreate(
            ['id' => 1],
            [
                'dean_name' => $profile['dean']['name'],
                'dean_photo' => 'images/dekan_portrait.jpg',
                'greeting' => $profile['dean']['greeting'],
                'vision' => $profile['vision']['statement'],
                'mission' => implode("\n", $profile['missions']),
            ]
        );
    }

    private function seedStudyPrograms(): void
    {
        foreach (SampleContentData::studyPrograms() as $program) {
            StudyProgram::query()->updateOrCreate(
                ['slug' => $program['slug']],
                [
                    'name' => $program['name'],
                    'degree' => $program['degree'],
                    'description' => $program['description'],
                    'image' => null,
                ]
            );
        }
    }

    private function seedFacilities(): void
    {
        foreach (SampleContentData::facilities() as $facility) {
            $image = $this->imagePathFromAsset($facility['image']);

            Facility::query()->updateOrCreate(
                ['slug' => $facility['slug']],
                [
                    'name' => $facility['name'],
                    'description' => $facility['description'],
                    'image' => $image,
                ]
            );
        }
    }

    private function seedNews(User $admin, User $editor): void
    {
        foreach (SampleContentData::news() as $index => $news) {
            $image = $this->imagePathFromAsset($news['image']);

            Post::query()->updateOrCreate(
                ['slug' => $news['slug']],
                [
                    'user_id' => $index % 2 === 0 ? $admin->id : $editor->id,
                    'title' => $news['title'],
                    'excerpt' => $news['excerpt'],
                    'body' => $this->paragraphsToHtml($news['body']),
                    'image' => $image,
                    'published_at' => $news['publishedAt'].' 08:00:00',
                ]
            );
        }
    }

    private function seedAnnouncements(User $admin, User $editor): void
    {
        foreach (SampleContentData::announcements() as $index => $announcement) {
            $body = $this->paragraphsToHtml($announcement['body']);

            if (! empty($announcement['checklist'])) {
                $items = array_map(
                    fn (string $item): string => '<li>'.e($item).'</li>',
                    $announcement['checklist']
                );
                $body .= '<p><strong>Persyaratan:</strong></p><ul>'.implode('', $items).'</ul>';
            }

            Announcement::query()->updateOrCreate(
                ['slug' => $announcement['slug']],
                [
                    'user_id' => $index % 2 === 0 ? $admin->id : $editor->id,
                    'title' => $announcement['title'],
                    'body' => $body,
                    'published_at' => $announcement['publishedAt'].' 08:00:00',
                ]
            );
        }
    }

    private function seedLaboratoriesAndSchedules(): void
    {
        $programs = StudyProgram::query()->pluck('id', 'name');
        $programLabels = SampleLabData::studyPrograms();

        foreach (SampleLabData::laboratories() as $lab) {
            $programName = $programLabels[$lab['program']] ?? $lab['program'];
            $studyProgramId = $programs[$programName] ?? null;

            if ($studyProgramId === null) {
                continue;
            }

            Laboratory::query()->updateOrCreate(
                ['slug' => $lab['slug']],
                [
                    'study_program_id' => $studyProgramId,
                    'name' => $lab['name'],
                    'description' => $lab['description'],
                    'location' => $lab['location'],
                    'head_name' => $lab['head'],
                    'capacity' => $lab['capacity'],
                    'image' => $this->imagePathFromAsset($lab['image']),
                ]
            );
        }

        $laboratories = Laboratory::query()->pluck('id', 'slug');

        foreach (SampleLabData::schedules() as $schedule) {
            $laboratoryId = $laboratories[$schedule['labSlug']] ?? null;

            if ($laboratoryId === null) {
                continue;
            }

            [$startTime, $endTime] = $this->parseTimeRange($schedule['time']);

            LabSchedule::query()->updateOrCreate(
                [
                    'laboratory_id' => $laboratoryId,
                    'date' => $schedule['date'],
                    'start_time' => $startTime,
                    'end_time' => $endTime,
                    'activity' => $schedule['activity'],
                ],
                [
                    'borrower' => $schedule['borrower'],
                    'status' => $schedule['status'],
                ]
            );
        }
    }

    /**
     * @param array<int, string> $paragraphs
     */
    private function paragraphsToHtml(array $paragraphs): string
    {
        return implode('', array_map(
            fn (string $paragraph): string => '<p>'.e($paragraph).'</p>',
            $paragraphs
        ));
    }

    private function imagePathFromAsset(?string $assetUrl): ?string
    {
        if (! is_string($assetUrl) || $assetUrl === '') {
            return null;
        }

        $path = parse_url($assetUrl, PHP_URL_PATH);

        if (! is_string($path) || $path === '') {
            return null;
        }

        return ltrim($path, '/');
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function parseTimeRange(string $time): array
    {
        $normalized = str_replace(['–', '—'], '-', $time);
        $parts = array_map('trim', explode('-', $normalized));
        $start = $this->normalizeTime($parts[0] ?? '08.00');
        $end = $this->normalizeTime(preg_replace('/\s*WIB$/i', '', $parts[1] ?? '10.00') ?? '10.00');

        return [$start, $end];
    }

    private function normalizeTime(string $time): string
    {
        $time = trim(str_replace('.', ':', $time));

        if (preg_match('/^\d{1,2}:\d{2}$/', $time) === 1) {
            return str_pad($time, 5, '0', STR_PAD_LEFT).':00';
        }

        return '08:00:00';
    }
}
