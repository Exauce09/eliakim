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
use Illuminate\Support\Str;
use Tests\TestCase;

class ActorSpacesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([RolePermissionSeeder::class, ApplicationStatusSeeder::class]);
    }

    public function test_candidate_can_track_application_with_token(): void
    {
        $job = JobPosting::create(['title' => 'Dev', 'description' => 'Desc', 'is_open' => true]);
        $candidate = Candidate::create(['first_name' => 'A', 'last_name' => 'B', 'email' => 'a@b.com']);
        $status = ApplicationStatus::where('slug', 'recue')->firstOrFail();
        $token = Str::random(48);

        Application::create([
            'candidate_id' => $candidate->id,
            'job_posting_id' => $job->id,
            'status_id' => $status->id,
            'applied_at' => now(),
            'cover_letter' => 'Motivée.',
            'tracking_token' => $token,
        ]);

        $this->get(route('public.track', $token))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Public/Track')
                ->where('application.cover_letter', 'Motivée.')
                ->where('application.status.slug', 'recue'));
    }

    public function test_public_apply_stores_cover_letter_and_tracking_token(): void
    {
        Storage::fake('local');

        $job = JobPosting::create(['title' => 'Dev', 'description' => 'Desc', 'is_open' => true]);
        $file = UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf');

        $response = $this->post(route('public.jobs.apply.store', $job), [
            'first_name' => 'Alice',
            'last_name' => 'Test',
            'email' => 'alice.track@example.com',
            'skills' => 'Laravel',
            'cover_letter' => 'Je postule avec motivation.',
            'cv' => $file,
            'consent' => '1',
        ]);

        $response->assertRedirect();
        $this->assertStringContainsString('/merci', $response->headers->get('Location'));

        $application = Application::first();
        $this->assertNotNull($application);
        $this->assertEquals('Je postule avec motivation.', $application->cover_letter);
        $this->assertNotEmpty($application->tracking_token);
        $this->assertNotEmpty($application->tracking_code);
        $this->assertSame(8, strlen($application->tracking_code));
        $response->assertSessionHas('tracking_token', $application->tracking_token);
        $response->assertSessionHas('tracking_code', $application->tracking_code);
    }

    public function test_candidate_can_lookup_tracking_code(): void
    {
        $job = JobPosting::create(['title' => 'Dev', 'description' => 'Desc', 'is_open' => true]);
        $candidate = Candidate::create(['first_name' => 'A', 'last_name' => 'B', 'email' => 'code@b.com']);
        $status = ApplicationStatus::where('slug', 'recue')->firstOrFail();
        $token = Str::random(48);

        Application::create([
            'candidate_id' => $candidate->id,
            'job_posting_id' => $job->id,
            'status_id' => $status->id,
            'applied_at' => now(),
            'tracking_token' => $token,
            'tracking_code' => 'AB12CD34',
        ]);

        $this->get(route('public.track.form'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page->component('Public/TrackLookup'));

        $this->post(route('public.track.lookup'), ['code' => 'ab12-cd34'])
            ->assertRedirect(route('public.track', $token));

        $this->post(route('public.track.lookup'), ['code' => 'WRONG999'])
            ->assertSessionHasErrors('code');
    }

    public function test_recruiter_can_view_pipeline(): void
    {
        $recruiter = User::factory()->create();
        $recruiter->assignRole('recruteur');

        $this->actingAs($recruiter)
            ->get(route('pipeline.index'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page->component('Pipeline/Index'));
    }

    public function test_manager_can_view_mes_recrutements(): void
    {
        $manager = User::factory()->create();
        $manager->assignRole('manager');

        JobPosting::create([
            'title' => 'Poste HM',
            'description' => 'Desc',
            'is_open' => true,
            'hiring_manager_id' => $manager->id,
        ]);

        $this->actingAs($manager)
            ->get(route('manager.index'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page->component('Manager/Index'));
    }

    public function test_admin_can_view_settings_console(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin)
            ->get(route('admin.settings.index'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Admin/Settings')
                ->where('aiEnabled', true)
                ->where('aiNote', fn ($v) => str_contains($v, 'Matching local'))
                ->has('matchingStats'));
    }

    public function test_lecteur_cannot_access_admin_settings(): void
    {
        $lecteur = User::factory()->create();
        $lecteur->assignRole('lecteur');

        $this->actingAs($lecteur)
            ->get(route('admin.settings.index'))
            ->assertForbidden();
    }

    public function test_manager_login_redirects_to_mes_recrutements(): void
    {
        $manager = User::factory()->create();
        $manager->assignRole('manager');

        $this->post(route('login'), [
            'email' => $manager->email,
            'password' => 'password',
        ])->assertRedirect(route('manager.index', absolute: false));
    }

    public function test_rh_login_redirects_to_dashboard(): void
    {
        $rh = User::factory()->create();
        $rh->assignRole('recruteur');

        $this->post(route('login'), [
            'email' => $rh->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_admin_login_redirects_to_dashboard(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->post(route('login'), [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_manager_shared_nav_and_role_label(): void
    {
        $manager = User::factory()->create();
        $manager->assignRole('manager');

        $this->actingAs($manager)
            ->get(route('manager.index'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->where('auth.user.role_label', 'Manager')
                ->where('auth.user.home_route', 'manager.index')
                ->where('auth.user.nav.manager', true)
                ->where('auth.user.nav.applications', true)
                ->where('auth.user.nav.job_postings', true)
                ->where('auth.user.nav.candidates', true)
                ->where('auth.user.nav.dashboard', false)
                ->where('auth.user.nav.pipeline', false)
                ->where('auth.user.nav.archives', false)
                ->where('auth.user.nav.admin', false));
    }

    public function test_rh_shared_nav_and_role_label(): void
    {
        $rh = User::factory()->create();
        $rh->assignRole('recruteur');

        $this->actingAs($rh)
            ->get(route('pipeline.index'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->where('auth.user.role_label', 'RH')
                ->where('auth.user.home_route', 'dashboard')
                ->where('auth.user.nav.dashboard', true)
                ->where('auth.user.nav.pipeline', true)
                ->where('auth.user.nav.applications', true)
                ->where('auth.user.nav.job_postings', true)
                ->where('auth.user.nav.candidates', true)
                ->where('auth.user.nav.archives', true)
                ->where('auth.user.nav.manager', false)
                ->where('auth.user.nav.admin', false));
    }

    public function test_admin_shared_nav_and_role_label(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin)
            ->get(route('admin.settings.index'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->where('auth.user.role_label', 'Admin')
                ->where('auth.user.home_route', 'dashboard')
                ->where('auth.user.nav.dashboard', true)
                ->where('auth.user.nav.pipeline', true)
                ->where('auth.user.nav.manager', true)
                ->where('auth.user.nav.admin', true)
                ->where('roles.0.label', 'Admin (personne qui recrute)')
                ->where('roles.1.label', 'RH')
                ->where('roles.2.label', 'Manager'));
    }
}
