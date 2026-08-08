<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\ApplicationStatus;
use App\Models\Candidate;
use App\Models\JobPosting;
use App\Models\User;
use Database\Seeders\ApplicationStatusSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ApplicationManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $recruiter;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([RolePermissionSeeder::class, ApplicationStatusSeeder::class]);

        $this->recruiter = User::factory()->create();
        $this->recruiter->assignRole('recruteur');
    }

    public function test_recruiter_can_view_applications_list(): void
    {
        $response = $this->actingAs($this->recruiter)->get(route('applications.index'));

        $response->assertOk();
    }

    public function test_recruiter_can_create_application_with_cv(): void
    {
        Storage::fake('local');

        $job = JobPosting::create([
            'title' => 'Test Job',
            'description' => 'Description test',
            'is_open' => true,
        ]);

        $file = UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf');

        $response = $this->actingAs($this->recruiter)->post(route('applications.store'), [
            'first_name' => 'Jean',
            'last_name' => 'Dupont',
            'email' => 'jean@example.com',
            'phone' => '0600000000',
            'skills' => 'PHP, Laravel',
            'job_posting_id' => $job->id,
            'cv' => $file,
        ]);

        $this->assertDatabaseHas('candidates', ['email' => 'jean@example.com']);
        $this->assertDatabaseHas('applications', ['job_posting_id' => $job->id]);
        $this->assertDatabaseHas('cvs', ['original_filename' => 'cv.pdf']);

        $response->assertRedirect();
    }

    public function test_recruiter_can_change_application_status(): void
    {
        $candidate = Candidate::create([
            'first_name' => 'Marie',
            'last_name' => 'Martin',
            'email' => 'marie@example.com',
        ]);

        $job = JobPosting::create([
            'title' => 'Dev',
            'description' => 'Desc',
            'is_open' => true,
        ]);

        $initialStatus = ApplicationStatus::where('slug', 'recue')->first();
        $newStatus = ApplicationStatus::where('slug', 'preselection')->first();

        $application = Application::create([
            'candidate_id' => $candidate->id,
            'job_posting_id' => $job->id,
            'status_id' => $initialStatus->id,
            'assigned_to' => $this->recruiter->id,
            'applied_at' => now(),
        ]);

        $response = $this->actingAs($this->recruiter)->patch(route('applications.status', $application), [
            'status_id' => $newStatus->id,
            'comment' => 'Profil intéressant',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('applications', [
            'id' => $application->id,
            'status_id' => $newStatus->id,
        ]);
        $this->assertDatabaseHas('application_status_histories', [
            'application_id' => $application->id,
            'to_status_id' => $newStatus->id,
        ]);
    }

    public function test_recruiter_can_archive_and_restore_application(): void
    {
        $candidate = Candidate::create([
            'first_name' => 'Paul',
            'last_name' => 'Bernard',
            'email' => 'paul@example.com',
        ]);

        $job = JobPosting::create(['title' => 'RH', 'description' => 'Desc', 'is_open' => true]);
        $status = ApplicationStatus::where('slug', 'recue')->first();

        $application = Application::create([
            'candidate_id' => $candidate->id,
            'job_posting_id' => $job->id,
            'status_id' => $status->id,
            'assigned_to' => $this->recruiter->id,
            'applied_at' => now(),
        ]);

        $this->actingAs($this->recruiter)
            ->post(route('applications.archive', $application))
            ->assertRedirect(route('applications.index'));

        $this->assertNotNull($application->fresh()->archived_at);

        $this->actingAs($this->recruiter)
            ->post(route('archives.restore', $application))
            ->assertRedirect(route('archives.index'));

        $this->assertNull($application->fresh()->archived_at);
    }

    public function test_lecteur_cannot_create_application(): void
    {
        $lecteur = User::factory()->create();
        $lecteur->assignRole('lecteur');

        $this->actingAs($lecteur)
            ->get(route('applications.create'))
            ->assertForbidden();
    }

    public function test_hiring_manager_can_manage_job_postings_and_change_status(): void
    {
        $manager = User::factory()->create();
        $manager->assignRole('manager');

        $this->actingAs($manager)
            ->get(route('job-postings.create'))
            ->assertOk();

        $this->actingAs($manager)
            ->post(route('job-postings.store'), [
                'title' => 'Poste équipe produit',
                'description' => 'Besoin validé par le hiring manager',
                'department' => 'Produit',
                'location' => 'Paris',
                'required_skills' => 'Produit, Agile, Communication',
                'is_open' => true,
            ])
            ->assertRedirect(route('job-postings.index'));

        $this->actingAs($manager)
            ->get(route('applications.create'))
            ->assertForbidden();

        $candidate = Candidate::create([
            'first_name' => 'Sam',
            'last_name' => 'Test',
            'email' => 'sam@example.com',
        ]);
        $job = JobPosting::create(['title' => 'Dev', 'description' => 'Desc', 'is_open' => true]);
        $status = ApplicationStatus::where('slug', 'recue')->firstOrFail();
        $next = ApplicationStatus::where('slug', 'entretien')->firstOrFail();

        $application = Application::create([
            'candidate_id' => $candidate->id,
            'job_posting_id' => $job->id,
            'status_id' => $status->id,
            'assigned_to' => $this->recruiter->id,
            'applied_at' => now(),
        ]);

        $this->actingAs($manager)
            ->patch(route('applications.status', $application), [
                'status_id' => $next->id,
                'comment' => 'Go entretien',
            ])
            ->assertRedirect();

        $this->assertEquals($next->id, $application->fresh()->status_id);

        $this->actingAs($manager)
            ->post(route('applications.notes', $application), [
                'content' => 'Bon fit culturel',
            ])
            ->assertRedirect();
    }
}
