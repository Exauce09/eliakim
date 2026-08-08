<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\JobPosting;
use App\Models\User;
use Database\Seeders\ApplicationStatusSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([RolePermissionSeeder::class, ApplicationStatusSeeder::class]);
    }

    public function test_public_home_page_is_accessible(): void
    {
        JobPosting::create([
            'title' => 'Développeur',
            'description' => 'Description test',
            'department' => 'IT',
            'location' => 'Paris',
            'is_open' => true,
        ]);

        $response = $this->get(route('public.home'));

        $response->assertOk();
    }

    public function test_public_can_view_open_job_detail(): void
    {
        $job = JobPosting::create([
            'title' => 'Designer',
            'description' => 'Description complète',
            'is_open' => true,
        ]);

        $response = $this->get(route('public.jobs.show', $job));

        $response->assertOk();
    }

    public function test_closed_job_is_not_publicly_visible(): void
    {
        $job = JobPosting::create([
            'title' => 'Fermé',
            'description' => 'Desc',
            'is_open' => false,
        ]);

        $this->get(route('public.jobs.show', $job))->assertNotFound();
    }

    public function test_public_home_page_supports_search_filter(): void
    {
        JobPosting::create(['title' => 'Développeur PHP', 'description' => 'Laravel', 'department' => 'IT', 'is_open' => true]);
        JobPosting::create(['title' => 'Designer UX', 'description' => 'Figma', 'department' => 'Design', 'is_open' => true]);

        $this->get(route('public.home', ['department' => 'IT']))->assertOk();
    }

    public function test_public_can_view_application_form_for_open_job(): void
    {
        $job = JobPosting::create([
            'title' => 'Designer',
            'description' => 'Description complète',
            'is_open' => true,
        ]);

        $this->get(route('public.jobs.apply', $job))->assertOk();
    }

    public function test_public_cannot_apply_to_closed_job(): void
    {
        $job = JobPosting::create([
            'title' => 'Fermé',
            'description' => 'Desc',
            'is_open' => false,
        ]);

        $this->get(route('public.jobs.apply', $job))->assertNotFound();
    }

    public function test_public_can_submit_application_with_cv(): void
    {
        Storage::fake('local');

        $recruiter = User::factory()->create();
        $recruiter->assignRole('recruteur');

        $job = JobPosting::create([
            'title' => 'Développeur',
            'description' => 'Description test',
            'is_open' => true,
        ]);

        $file = UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf');

        $response = $this->post(route('public.jobs.apply.store', $job), [
            'first_name' => 'Alice',
            'last_name' => 'Durand',
            'email' => 'alice@example.com',
            'phone' => '0612345678',
            'skills' => 'Vue.js, Laravel',
            'cv' => $file,
            'consent' => '1',
        ]);

        $response->assertRedirect();
        $this->assertStringContainsString(route('public.jobs.apply.success', $job, absolute: false), parse_url($response->headers->get('Location'), PHP_URL_PATH) ?? '');
        $this->assertNotEmpty(parse_url($response->headers->get('Location'), PHP_URL_QUERY));

        $this->assertDatabaseHas('candidates', ['email' => 'alice@example.com']);
        $this->assertDatabaseHas('applications', ['job_posting_id' => $job->id]);
        $this->assertDatabaseHas('cvs', ['original_filename' => 'cv.pdf']);
        $this->assertEquals(1, Application::count());
        $this->assertNotNull(\App\Models\Candidate::where('email', 'alice@example.com')->first()->consent_at);
    }

    public function test_honeypot_rejects_bot_application_silently(): void
    {
        Storage::fake('local');

        $job = JobPosting::create([
            'title' => 'Développeur',
            'description' => 'Description test',
            'required_skills' => 'Laravel',
            'is_open' => true,
        ]);

        $file = UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf');

        $this->post(route('public.jobs.apply.store', $job), [
            'first_name' => 'Bot',
            'last_name' => 'Spam',
            'email' => 'bot@spam.test',
            'cv' => $file,
            'consent' => '1',
            'website' => 'https://spam.example',
        ])->assertRedirect(route('public.jobs.apply.success', $job));

        $this->assertEquals(0, Application::count());
    }

    public function test_public_application_requires_consent(): void
    {
        Storage::fake('local');

        $job = JobPosting::create([
            'title' => 'Développeur',
            'description' => 'Description test',
            'is_open' => true,
        ]);

        $response = $this->from(route('public.jobs.apply', $job))->post(route('public.jobs.apply.store', $job), [
            'first_name' => 'Alice',
            'last_name' => 'Durand',
            'email' => 'alice@example.com',
            'cv' => UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf'),
        ]);

        $response->assertSessionHasErrors('consent');
        $this->assertEquals(0, Application::count());
    }

    public function test_same_email_reuses_candidate_and_blocks_duplicate_job_application(): void
    {
        Storage::fake('local');

        $recruiter = User::factory()->create();
        $recruiter->assignRole('recruteur');

        $jobA = JobPosting::create(['title' => 'Dev A', 'description' => 'A', 'is_open' => true]);
        $jobB = JobPosting::create(['title' => 'Dev B', 'description' => 'B', 'is_open' => true]);

        $payload = [
            'first_name' => 'Alice',
            'last_name' => 'Durand',
            'email' => 'alice@example.com',
            'skills' => 'Laravel, PHP',
            'consent' => '1',
            'cv' => UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf'),
        ];

        $this->post(route('public.jobs.apply.store', $jobA), $payload)->assertRedirect();
        $this->post(route('public.jobs.apply.store', $jobB), [
            ...$payload,
            'cv' => UploadedFile::fake()->create('cv2.pdf', 100, 'application/pdf'),
        ])->assertRedirect();

        $this->assertEquals(1, \App\Models\Candidate::where('email', 'alice@example.com')->count());
        $this->assertEquals(2, Application::count());

        $this->from(route('public.jobs.apply', $jobA))
            ->post(route('public.jobs.apply.store', $jobA), [
                ...$payload,
                'cv' => UploadedFile::fake()->create('cv3.pdf', 100, 'application/pdf'),
            ])
            ->assertSessionHasErrors('email');

        $this->assertEquals(2, Application::count());
    }

    public function test_privacy_page_is_public(): void
    {
        $this->get(route('public.privacy'))->assertOk();
    }
}
