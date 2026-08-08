<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\ApplicationNote;
use App\Models\ApplicationStatus;
use App\Models\ApplicationStatusHistory;
use App\Models\Candidate;
use App\Models\Cv;
use App\Models\JobPosting;
use App\Models\User;
use App\Services\ApplicationService;
use App\Services\MatchingService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        if (Application::exists()) {
            return;
        }

        $recruteur = User::where('email', 'recruteur@example.com')->firstOrFail();
        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $manager = User::where('email', 'manager@example.com')->firstOrFail();

        $statuses = ApplicationStatus::all()->keyBy('slug');

        $jobs = $this->seedJobPostings($manager);
        $candidates = $this->seedCandidates();

        $this->seedApplications($jobs, $candidates, $statuses, $recruteur, $admin);

        $matching = app(MatchingService::class);
        Application::query()->with(['candidate', 'jobPosting'])->each(
            fn (Application $application) => $matching->applyToApplication($application)
        );
    }

    /** @return array<string, JobPosting> */
    private function seedJobPostings(User $manager): array
    {
        $definitions = [
            'fullstack' => [
                'title' => 'Développeur Full Stack',
                'description' => "Rejoignez notre équipe technique pour concevoir et maintenir nos applications web.\n\nProfil recherché :\n- 3+ ans d'expérience PHP/Laravel et Vue.js\n- Bonnes pratiques (tests, CI/CD, revue de code)\n- Esprit d'équipe et curiosité technique\n\nNous offrons : télétravail partiel, mutuelle, budget formation.",
                'department' => 'Technique',
                'location' => 'Paris',
                'required_skills' => 'Laravel, Vue.js, PHP, MySQL, Git',
                'is_open' => true,
            ],
            'recruteur' => [
                'title' => 'Chargé(e) de recrutement',
                'description' => "Vous accompagnez les managers dans leurs recrutements de A à Z : sourcing, entretiens, suivi candidats.\n\nCompétences clés : conduite d'entretien, outils ATS, sens du relationnel, rigueur administrative.",
                'department' => 'Ressources Humaines',
                'location' => 'Lyon',
                'required_skills' => 'Recrutement, ATS, Sourcing, Entretien',
                'is_open' => true,
            ],
            'designer' => [
                'title' => 'Designer UX/UI',
                'description' => "Créez des interfaces intuitives pour nos produits RH et nos sites carrière.\n\nStack : Figma, design system, prototypage, tests utilisateurs.\nVous collaborez étroitement avec l'équipe produit et développement.",
                'department' => 'Design',
                'location' => 'Paris',
                'required_skills' => 'Figma, UX, UI, Design System, Prototypage',
                'is_open' => true,
            ],
            'chef_projet' => [
                'title' => 'Chef de projet digital',
                'description' => "Pilotez les projets digitaux de l'entreprise (refonte site, outils internes, intégrations).\n\nExpérience en gestion de projet agile, coordination multi-équipes, reporting direction.",
                'department' => 'Technique',
                'location' => 'Lyon',
                'required_skills' => 'Agile, Gestion de projet, Coordination, Reporting',
                'is_open' => true,
            ],
            'data_analyst' => [
                'title' => 'Data Analyst',
                'description' => "Analysez nos données recrutement et RH pour aider à la prise de décision.\n\nSQL, Python, visualisation (Chart.js, Power BI), reporting mensuel aux équipes direction.",
                'department' => 'Data',
                'location' => 'Paris',
                'required_skills' => 'SQL, Python, Power BI, Reporting',
                'is_open' => true,
            ],
            'marketing' => [
                'title' => 'Responsable marketing',
                'description' => "Définissez et déployez la stratégie marketing de la marque employeur ELIAKIM.\n\nSEO, réseaux sociaux, campagnes d'acquisition candidats, partenariats écoles.",
                'department' => 'Marketing',
                'location' => 'Paris',
                'required_skills' => 'SEO, Marketing, Réseaux sociaux, Acquisition',
                'is_open' => true,
            ],
            'stage_dev' => [
                'title' => 'Stagiaire développement web',
                'description' => "Stage de 6 mois au sein de l'équipe technique.\n\nVous participerez au développement de fonctionnalités sur notre plateforme Laravel/Vue sous la supervision d'un mentor.",
                'department' => 'Technique',
                'location' => 'Lyon',
                'required_skills' => 'Laravel, Vue.js, HTML, CSS',
                'is_open' => true,
            ],
            'commercial' => [
                'title' => 'Directeur commercial',
                'description' => 'Poste pourvu — cette offre est conservée à titre de référence interne.',
                'department' => 'Commercial',
                'location' => 'Paris',
                'required_skills' => 'Vente, Management, Negotiation',
                'is_open' => false,
            ],
        ];

        $managerJobs = ['fullstack', 'chef_projet', 'designer', 'stage_dev'];

        $jobs = [];
        foreach ($definitions as $key => $data) {
            if (in_array($key, $managerJobs, true)) {
                $data['hiring_manager_id'] = $manager->id;
            }
            $jobs[$key] = JobPosting::create($data);
        }

        return $jobs;
    }

    /** @return array<string, Candidate> */
    private function seedCandidates(): array
    {
        $definitions = [
            'alice' => ['first_name' => 'Alice', 'last_name' => 'Durand', 'email' => 'alice.durand@email.com', 'phone' => '0612345678', 'skills' => 'Laravel, Vue.js, PostgreSQL, Docker'],
            'thomas' => ['first_name' => 'Thomas', 'last_name' => 'Bernard', 'email' => 'thomas.bernard@email.com', 'phone' => '0623456789', 'skills' => 'PHP, Symfony, React, AWS'],
            'sophie' => ['first_name' => 'Sophie', 'last_name' => 'Martin', 'email' => 'sophie.martin@email.com', 'phone' => '0634567890', 'skills' => 'Figma, UX Research, Design System, Prototypage'],
            'karim' => ['first_name' => 'Karim', 'last_name' => 'Benali', 'email' => 'karim.benali@email.com', 'phone' => '0645678901', 'skills' => 'Recrutement IT, ATS, Sourcing, Entretien comportemental'],
            'claire' => ['first_name' => 'Claire', 'last_name' => 'Dubois', 'email' => 'claire.dubois@email.com', 'phone' => '0656789012', 'skills' => 'UI Design, Illustration, Accessibilité WCAG'],
            'lucas' => ['first_name' => 'Lucas', 'last_name' => 'Petit', 'email' => 'lucas.petit@email.com', 'phone' => '0667890123', 'skills' => 'Gestion de projet Agile, Scrum, Jira, Communication'],
            'emma' => ['first_name' => 'Emma', 'last_name' => 'Roux', 'email' => 'emma.roux@email.com', 'phone' => '0678901234', 'skills' => 'SQL, Python, Pandas, Power BI, Statistiques'],
            'nicolas' => ['first_name' => 'Nicolas', 'last_name' => 'Moreau', 'email' => 'nicolas.moreau@email.com', 'phone' => '0689012345', 'skills' => 'SEO, Google Ads, Content marketing, Analytics'],
            'julie' => ['first_name' => 'Julie', 'last_name' => 'Lambert', 'email' => 'julie.lambert@email.com', 'phone' => '0690123456', 'skills' => 'Laravel junior, Vue.js, Git, Motivation'],
            'antoine' => ['first_name' => 'Antoine', 'last_name' => 'Girard', 'email' => 'antoine.girard@email.com', 'phone' => '0601234567', 'skills' => 'Node.js, TypeScript, Vue.js, CI/CD'],
            'fatima' => ['first_name' => 'Fatima', 'last_name' => 'El Amrani', 'email' => 'fatima.elamrani@email.com', 'phone' => '0611223344', 'skills' => 'RH, Paie, Droit social, Recrutement'],
            'pierre' => ['first_name' => 'Pierre', 'last_name' => 'Lefevre', 'email' => 'pierre.lefevre@email.com', 'phone' => '0622334455', 'skills' => 'Java, Spring Boot, Microservices'],
            'camille' => ['first_name' => 'Camille', 'last_name' => 'Bonnet', 'email' => 'camille.bonnet@email.com', 'phone' => '0633445566', 'skills' => 'Product Design, User Testing, Wireframing'],
            'hugo' => ['first_name' => 'Hugo', 'last_name' => 'Faure', 'email' => 'hugo.faure@email.com', 'phone' => '0644556677', 'skills' => 'DevOps, Kubernetes, Terraform, Linux'],
            'lea' => ['first_name' => 'Léa', 'last_name' => 'Chevalier', 'email' => 'lea.chevalier@email.com', 'phone' => '0655667788', 'skills' => 'Communication, Rédaction, Marque employeur'],
            'maxime' => ['first_name' => 'Maxime', 'last_name' => 'Renard', 'email' => 'maxime.renard@email.com', 'phone' => '0666778899', 'skills' => 'Excel avancé, Tableau, Reporting RH'],
            'sarah' => ['first_name' => 'Sarah', 'last_name' => 'Nguyen', 'email' => 'sarah.nguyen@email.com', 'phone' => '0677889900', 'skills' => 'Full Stack, Laravel, Inertia, Tailwind CSS'],
            'david' => ['first_name' => 'David', 'last_name' => 'Mercier', 'email' => 'david.mercier@email.com', 'phone' => '0688990011', 'skills' => 'Candidature archivée — profil intéressant pour plus tard'],
        ];

        $candidates = [];
        foreach ($definitions as $key => $data) {
            $candidate = Candidate::create([
                ...$data,
                'consent_at' => now()->subMonths(rand(1, 6)),
                'retention_until' => now()->addMonths(24),
            ]);
            $this->createDemoCv($candidate);
            $candidates[$key] = $candidate;
        }

        Cv::where('candidate_id', $candidates['david']->id)->update(['is_archived' => true]);
        $candidates['david']->update(['is_archived' => true]);

        return $candidates;
    }

    /**
     * @param  array<string, JobPosting>  $jobs
     * @param  array<string, Candidate>  $candidates
     * @param  \Illuminate\Support\Collection<string, ApplicationStatus>  $statuses
     */
    private function seedApplications(
        array $jobs,
        array $candidates,
        $statuses,
        User $recruteur,
        User $admin,
    ): void {
        $scenarios = [
            ['candidate' => 'alice', 'job' => 'fullstack', 'status' => 'entretien', 'monthsAgo' => 2, 'notes' => ['Profil très solide, entretien technique prévu jeudi.']],
            ['candidate' => 'thomas', 'job' => 'fullstack', 'status' => 'preselection', 'monthsAgo' => 1],
            ['candidate' => 'sarah', 'job' => 'fullstack', 'status' => 'offre', 'monthsAgo' => 3, 'notes' => ['Proposition salariale envoyée, en attente de réponse.']],
            ['candidate' => 'antoine', 'job' => 'chef_projet', 'status' => 'recue', 'monthsAgo' => 0],
            ['candidate' => 'lucas', 'job' => 'chef_projet', 'status' => 'entretien', 'monthsAgo' => 1, 'notes' => ['Bon fit culturel, à recroiser avec le CTO.']],
            ['candidate' => 'sophie', 'job' => 'designer', 'status' => 'embauche', 'monthsAgo' => 4, 'notes' => ['Embauche confirmée — démarrage le mois prochain.']],
            ['candidate' => 'claire', 'job' => 'designer', 'status' => 'preselection', 'monthsAgo' => 1],
            ['candidate' => 'camille', 'job' => 'designer', 'status' => 'recue', 'monthsAgo' => 0],
            ['candidate' => 'karim', 'job' => 'recruteur', 'status' => 'entretien', 'monthsAgo' => 2],
            ['candidate' => 'fatima', 'job' => 'recruteur', 'status' => 'recue', 'monthsAgo' => 0],
            ['candidate' => 'emma', 'job' => 'data_analyst', 'status' => 'offre', 'monthsAgo' => 2],
            ['candidate' => 'maxime', 'job' => 'data_analyst', 'status' => 'preselection', 'monthsAgo' => 3],
            ['candidate' => 'nicolas', 'job' => 'marketing', 'status' => 'embauche', 'monthsAgo' => 5],
            ['candidate' => 'lea', 'job' => 'marketing', 'status' => 'recue', 'monthsAgo' => 1],
            ['candidate' => 'julie', 'job' => 'stage_dev', 'status' => 'preselection', 'monthsAgo' => 0],
            ['candidate' => 'hugo', 'job' => 'fullstack', 'status' => 'refuse', 'monthsAgo' => 4],
            ['candidate' => 'pierre', 'job' => 'fullstack', 'status' => 'refuse', 'monthsAgo' => 3],
            ['candidate' => 'david', 'job' => 'commercial', 'status' => 'refuse', 'monthsAgo' => 6, 'archived' => true],
        ];

        $progression = [
            'recue' => ['recue'],
            'preselection' => ['recue', 'preselection'],
            'entretien' => ['recue', 'preselection', 'entretien'],
            'offre' => ['recue', 'preselection', 'entretien', 'offre'],
            'embauche' => ['recue', 'preselection', 'entretien', 'offre', 'embauche'],
            'refuse' => ['recue', 'preselection', 'refuse'],
        ];

        foreach ($scenarios as $scenario) {
            $appliedAt = now()->subMonths($scenario['monthsAgo'])->subDays(rand(0, 20));

            $application = Application::create([
                'candidate_id' => $candidates[$scenario['candidate']]->id,
                'job_posting_id' => $jobs[$scenario['job']]->id,
                'status_id' => $statuses[$scenario['status']]->id,
                'assigned_to' => $recruteur->id,
                'applied_at' => $appliedAt,
                'cover_letter' => "Madame, Monsieur,\n\nJe souhaite candidater au poste de {$jobs[$scenario['job']]->title}. Mon parcours correspond au profil recherché.",
                'tracking_token' => Str::random(48),
                'tracking_code' => app(ApplicationService::class)->generateTrackingCode(),
                'archived_at' => ! empty($scenario['archived']) ? now()->subMonth() : null,
            ]);

            $previousStatusId = null;
            $stepDate = $appliedAt->copy();

            foreach ($progression[$scenario['status']] as $index => $slug) {
                ApplicationStatusHistory::create([
                    'application_id' => $application->id,
                    'from_status_id' => $previousStatusId,
                    'to_status_id' => $statuses[$slug]->id,
                    'changed_by' => $index === 0 ? null : $recruteur->id,
                    'comment' => $index === 0 ? 'Candidature reçue via le site public' : null,
                    'created_at' => $stepDate,
                    'updated_at' => $stepDate,
                ]);

                $previousStatusId = $statuses[$slug]->id;
                $stepDate = $stepDate->copy()->addDays(rand(2, 8));
            }

            foreach ($scenario['notes'] ?? [] as $content) {
                ApplicationNote::create([
                    'application_id' => $application->id,
                    'user_id' => $recruteur->id,
                    'content' => $content,
                    'created_at' => $appliedAt->copy()->addDays(rand(5, 15)),
                ]);
            }
        }

        ApplicationNote::create([
            'application_id' => Application::whereHas('candidate', fn ($q) => $q->where('email', 'sophie.martin@email.com'))->first()->id,
            'user_id' => $admin->id,
            'content' => 'Validation direction obtenue pour cette embauche.',
        ]);
    }

    private function createDemoCv(Candidate $candidate): Cv
    {
        $filename = Str::uuid().'.pdf';
        $path = 'cvs/'.$filename;

        Storage::disk('local')->put($path, $this->minimalPdfContent($candidate));

        return Cv::create([
            'candidate_id' => $candidate->id,
            'original_filename' => 'CV_'.$candidate->last_name.'_'.$candidate->first_name.'.pdf',
            'stored_path' => $path,
            'mime_type' => 'application/pdf',
            'file_size' => Storage::disk('local')->size($path),
        ]);
    }

    private function minimalPdfContent(Candidate $candidate): string
    {
        $name = $candidate->full_name;

        return "%PDF-1.4\n1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj\n2 0 obj<</Type/Pages/Kids[3 0 R]/Count 1>>endobj\n3 0 obj<</Type/Page/MediaBox[0 0 612 792]/Parent 2 0 R/Contents 4 0 R>>endobj\n4 0 obj<</Length 44>>stream\nBT /F1 24 Tf 100 700 Td (CV Demo - {$name}) Tj ET\nendstream\nendobj\nxref\n0 5\n0000000000 65535 f \n0000000009 00000 n \n0000000052 00000 n \n0000000101 00000 n \n0000000206 00000 n \ntrailer<</Size 5/Root 1 0 R>>\nstartxref\n300\n%%EOF";
    }
}
