<?php

namespace App\Services;

use App\Models\Application;
use App\Models\ApplicationStatus;
use App\Models\ApplicationStatusHistory;
use App\Models\Candidate;
use App\Models\JobPosting;
use App\Models\User;
use App\Notifications\ApplicationReceivedNotification;
use App\Notifications\ApplicationStatusChangedNotification;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ApplicationService
{
    public function __construct(
        private CvStorageService $cvStorageService,
        private MatchingService $matchingService,
    ) {}

    public function submitApplication(
        JobPosting $jobPosting,
        array $candidateData,
        UploadedFile $cv,
        ?User $submittedBy = null,
        ?User $assignee = null,
    ): Application {
        $application = DB::transaction(function () use ($jobPosting, $candidateData, $cv, $submittedBy, $assignee) {
            $email = strtolower(trim($candidateData['email']));

            $candidate = Candidate::query()->where('email', $email)->first();

            if ($candidate) {
                $candidate->update([
                    'first_name' => $candidateData['first_name'],
                    'last_name' => $candidateData['last_name'],
                    'phone' => $candidateData['phone'] ?? $candidate->phone,
                    'skills' => $candidateData['skills'] ?? $candidate->skills,
                    'is_archived' => false,
                    'consent_at' => $candidateData['consent_at'] ?? now(),
                    'retention_until' => now()->addMonths(config('eliakim.cv_retention_months', 24)),
                ]);
            } else {
                $candidate = Candidate::create([
                    'first_name' => $candidateData['first_name'],
                    'last_name' => $candidateData['last_name'],
                    'email' => $email,
                    'phone' => $candidateData['phone'] ?? null,
                    'skills' => $candidateData['skills'] ?? null,
                    'consent_at' => $candidateData['consent_at'] ?? now(),
                    'retention_until' => now()->addMonths(config('eliakim.cv_retention_months', 24)),
                ]);
            }

            $alreadyApplied = Application::query()
                ->where('candidate_id', $candidate->id)
                ->where('job_posting_id', $jobPosting->id)
                ->exists();

            if ($alreadyApplied) {
                throw ValidationException::withMessages([
                    'email' => 'Vous avez déjà candidaté à cette offre avec cet email.',
                ]);
            }

            $this->cvStorageService->store($cv, $candidate->id);

            $initialStatus = ApplicationStatus::where('slug', 'recue')->firstOrFail();
            $assignee ??= $submittedBy ?? User::role(['admin', 'recruteur'])->orderBy('id')->first();

            $application = Application::create([
                'candidate_id' => $candidate->id,
                'job_posting_id' => $jobPosting->id,
                'status_id' => $initialStatus->id,
                'assigned_to' => $assignee?->id,
                'applied_at' => now(),
                'cover_letter' => $candidateData['cover_letter'] ?? null,
                'tracking_token' => Str::random(48),
                'tracking_code' => $this->generateTrackingCode(),
            ]);

            ApplicationStatusHistory::create([
                'application_id' => $application->id,
                'from_status_id' => null,
                'to_status_id' => $application->status_id,
                'changed_by' => $submittedBy?->id,
                'comment' => $submittedBy
                    ? 'Candidature créée'
                    : 'Candidature soumise via le site public',
            ]);

            $application->setRelation('candidate', $candidate);
            $application->setRelation('jobPosting', $jobPosting);
            $this->matchingService->applyToApplication($application);

            return $application->fresh(['candidate', 'jobPosting', 'status', 'assignee']) ?? $application;
        });

        try {
            $this->notifyNewApplication($application);
        } catch (\Throwable $e) {
            report($e);
        }

        return $application;
    }

    public function changeStatus(
        Application $application,
        ApplicationStatus $newStatus,
        User $user,
        ?string $comment = null,
        ?string $startDate = null,
    ): Application {
        return DB::transaction(function () use ($application, $newStatus, $user, $comment, $startDate) {
            $oldStatusId = $application->status_id;

            $payload = ['status_id' => $newStatus->id];

            if ($newStatus->slug === 'embauche' && $startDate) {
                $payload['start_date'] = $startDate;
            }

            if ($newStatus->slug !== 'embauche') {
                // Keep existing start_date if moving away, or clear — keep it for history
            }

            $application->update($payload);

            ApplicationStatusHistory::create([
                'application_id' => $application->id,
                'from_status_id' => $oldStatusId,
                'to_status_id' => $newStatus->id,
                'changed_by' => $user->id,
                'comment' => $comment,
            ]);

            $application->load(['candidate', 'jobPosting', 'status', 'assignee']);

            if ($application->assignee) {
                $application->assignee->notify(new ApplicationStatusChangedNotification($application, $newStatus));
            }

            return $application;
        });
    }

    public function updateStartDate(Application $application, ?string $startDate): Application
    {
        $application->update(['start_date' => $startDate]);

        return $application->fresh();
    }

    public function notifyNewApplication(Application $application): void
    {
        $application->load(['candidate', 'jobPosting', 'assignee']);

        if ($application->assignee) {
            $application->assignee->notify(new ApplicationReceivedNotification($application));
        }
    }

    public function generateTrackingCode(): string
    {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

        do {
            $code = '';
            for ($i = 0; $i < 8; $i++) {
                $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
            }
        } while (Application::where('tracking_code', $code)->exists());

        return $code;
    }

    public static function normalizeTrackingCode(string $input): string
    {
        return strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $input) ?? '');
    }
}
