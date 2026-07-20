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
        ]);

        $response->assertRedirect(route('public.jobs.apply.success', $job));

        $this->assertDatabaseHas('candidates', ['email' => 'alice@example.com']);
        $this->assertDatabaseHas('applications', ['job_posting_id' => $job->id]);
        $this->assertDatabaseHas('cvs', ['original_filename' => 'cv.pdf']);
        $this->assertEquals(1, Application::count());
    }
}
