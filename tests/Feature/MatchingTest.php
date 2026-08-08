<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\ApplicationStatus;
use App\Models\Candidate;
use App\Models\JobPosting;
use App\Models\User;
use App\Services\MatchingService;
use Database\Seeders\ApplicationStatusSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class MatchingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([RolePermissionSeeder::class, ApplicationStatusSeeder::class]);
    }

    public function test_aligned_skills_yield_high_match_score(): void
    {
        $job = JobPosting::create([
            'title' => 'Dev Laravel',
            'description' => 'Poste technique',
            'required_skills' => 'Laravel, Vue, MySQL',
            'is_open' => true,
        ]);

        $candidate = Candidate::create([
            'first_name' => 'Ada',
            'last_name' => 'Lovelace',
            'email' => 'ada@example.com',
            'skills' => 'Laravel, Vue, MySQL, Git',
        ]);

        $result = app(MatchingService::class)->score($job, $candidate);

        $this->assertGreaterThanOrEqual(70, $result['score']);
        $this->assertNotEmpty($result['matched']);
    }

    public function test_unrelated_skills_yield_low_match_score(): void
    {
        $job = JobPosting::create([
            'title' => 'Dev Laravel',
            'description' => 'Poste technique',
            'required_skills' => 'Laravel, Vue, MySQL',
            'is_open' => true,
        ]);

        $candidate = Candidate::create([
            'first_name' => 'Bob',
            'last_name' => 'Sales',
            'email' => 'bob@example.com',
            'skills' => 'Vente, Negociation, Excel',
        ]);

        $result = app(MatchingService::class)->score($job, $candidate);

        $this->assertLessThanOrEqual(30, $result['score']);
        $this->assertNotEmpty($result['missing']);
    }

    public function test_cv_text_is_used_for_matching_score(): void
    {
        $job = JobPosting::create([
            'title' => 'Dev Laravel',
            'description' => 'Poste technique',
            'required_skills' => 'Laravel, Vue, MySQL',
            'is_open' => true,
        ]);

        $candidate = Candidate::create([
            'first_name' => 'Cv',
            'last_name' => 'Reader',
            'email' => 'cv.reader@example.com',
            'skills' => null,
        ]);

        $withoutCv = app(MatchingService::class)->score($job, $candidate);
        $withCv = app(MatchingService::class)->score(
            $job,
            $candidate,
            null,
            'Développeur Laravel Vue.js MySQL depuis 5 ans',
            true,
            'pdf',
        );

        $this->assertLessThanOrEqual(20, $withoutCv['score']);
        $this->assertGreaterThanOrEqual(70, $withCv['score']);
        $this->assertTrue($withCv['cv_parsed']);
        $this->assertSame('pdf', $withCv['cv_source']);
    }

    public function test_apply_to_application_reads_docx_cv(): void
    {
        Storage::fake('local');

        $fixture = base_path('tests/Fixtures/cv-skills.docx');
        $this->assertFileExists($fixture);

        $path = 'cvs/test-skills.docx';
        Storage::disk('local')->put($path, file_get_contents($fixture));

        $job = JobPosting::create([
            'title' => 'Dev',
            'description' => 'Desc',
            'required_skills' => 'Laravel, Vue, MySQL',
            'is_open' => true,
        ]);

        $candidate = Candidate::create([
            'first_name' => 'Doc',
            'last_name' => 'X',
            'email' => 'docx@example.com',
            'skills' => null,
        ]);

        \App\Models\Cv::create([
            'candidate_id' => $candidate->id,
            'original_filename' => 'cv-skills.docx',
            'stored_path' => $path,
            'mime_type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'file_size' => Storage::disk('local')->size($path),
        ]);

        $status = ApplicationStatus::where('slug', 'recue')->firstOrFail();
        $application = Application::create([
            'candidate_id' => $candidate->id,
            'job_posting_id' => $job->id,
            'status_id' => $status->id,
            'applied_at' => now(),
            'tracking_token' => Str::random(48),
        ]);

        $updated = app(MatchingService::class)->applyToApplication($application);

        $this->assertTrue($updated->match_details['cv_parsed'] ?? false);
        $this->assertSame('docx', $updated->match_details['cv_source']);
        $this->assertGreaterThanOrEqual(70, $updated->match_score);
    }

    public function test_apply_to_application_reads_pdf_cv(): void
    {
        Storage::fake('local');

        $fixture = base_path('tests/Fixtures/cv-skills.pdf');
        $this->assertFileExists($fixture);

        $path = 'cvs/test-skills.pdf';
        Storage::disk('local')->put($path, file_get_contents($fixture));

        $job = JobPosting::create([
            'title' => 'Dev',
            'description' => 'Desc',
            'required_skills' => 'Laravel, Vue, MySQL',
            'is_open' => true,
        ]);

        $candidate = Candidate::create([
            'first_name' => 'Pdf',
            'last_name' => 'Reader',
            'email' => 'pdf@example.com',
            'skills' => null,
        ]);

        \App\Models\Cv::create([
            'candidate_id' => $candidate->id,
            'original_filename' => 'cv-skills.pdf',
            'stored_path' => $path,
            'mime_type' => 'application/pdf',
            'file_size' => Storage::disk('local')->size($path),
        ]);

        $status = ApplicationStatus::where('slug', 'recue')->firstOrFail();
        $application = Application::create([
            'candidate_id' => $candidate->id,
            'job_posting_id' => $job->id,
            'status_id' => $status->id,
            'applied_at' => now(),
            'tracking_token' => Str::random(48),
        ]);

        $updated = app(MatchingService::class)->applyToApplication($application);

        $this->assertTrue($updated->match_details['cv_parsed'] ?? false);
        $this->assertSame('pdf', $updated->match_details['cv_source']);
        $this->assertGreaterThanOrEqual(70, $updated->match_score);
    }

    public function test_recalculate_match_route_updates_score(): void
    {
        Storage::fake('local');

        $recruiter = User::factory()->create();
        $recruiter->assignRole('recruteur');

        $job = JobPosting::create([
            'title' => 'Dev',
            'description' => 'Desc',
            'required_skills' => 'Laravel, Vue',
            'is_open' => true,
        ]);
        $candidate = Candidate::create([
            'first_name' => 'Re',
            'last_name' => 'Calc',
            'email' => 'recalc@example.com',
            'skills' => 'Laravel, Vue',
        ]);
        $status = ApplicationStatus::where('slug', 'recue')->firstOrFail();
        $application = Application::create([
            'candidate_id' => $candidate->id,
            'job_posting_id' => $job->id,
            'status_id' => $status->id,
            'applied_at' => now(),
            'tracking_token' => Str::random(48),
            'match_score' => 0,
            'match_details' => ['matched' => [], 'missing' => ['laravel'], 'cv_parsed' => false],
        ]);

        $this->actingAs($recruiter)
            ->post(route('applications.recalculate-match', $application))
            ->assertRedirect();

        $application->refresh();
        $this->assertGreaterThanOrEqual(70, $application->match_score);
    }

    public function test_public_apply_persists_match_score(): void
    {
        Storage::fake('local');

        $recruiter = User::factory()->create();
        $recruiter->assignRole('recruteur');

        $job = JobPosting::create([
            'title' => 'Dev',
            'description' => 'Desc',
            'required_skills' => 'Laravel, PHP',
            'is_open' => true,
        ]);

        $file = UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf');

        $this->post(route('public.jobs.apply.store', $job), [
            'first_name' => 'Alice',
            'last_name' => 'Match',
            'email' => 'alice.match@example.com',
            'skills' => 'Laravel, PHP, Vue',
            'cover_letter' => 'Je connais Laravel.',
            'cv' => $file,
            'consent' => '1',
        ])->assertRedirect();

        $application = Application::first();
        $this->assertNotNull($application->match_score);
        $this->assertGreaterThanOrEqual(50, $application->match_score);
        $this->assertIsArray($application->match_details);
        $this->assertArrayHasKey('matched', $application->match_details);
    }

    public function test_track_payload_hides_match_score(): void
    {
        $job = JobPosting::create(['title' => 'Dev', 'description' => 'Desc', 'is_open' => true]);
        $candidate = Candidate::create(['first_name' => 'A', 'last_name' => 'B', 'email' => 'a@b.com', 'skills' => 'Laravel']);
        $status = ApplicationStatus::where('slug', 'recue')->firstOrFail();
        $token = Str::random(48);

        Application::create([
            'candidate_id' => $candidate->id,
            'job_posting_id' => $job->id,
            'status_id' => $status->id,
            'applied_at' => now(),
            'tracking_token' => $token,
            'match_score' => 88,
            'match_details' => ['matched' => ['laravel'], 'missing' => [], 'computed_at' => now()->toIso8601String()],
        ]);

        $this->get(route('public.track', $token))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Public/Track')
                ->missing('application.match_score')
                ->missing('application.match_details'));
    }

    public function test_admin_settings_shows_local_matching_active(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin)
            ->get(route('admin.settings.index'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->where('aiEnabled', true)
                ->where('aiNote', fn ($note) => str_contains($note, 'lecture du CV'))
                ->has('matchingStats'));
    }
}
