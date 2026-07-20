<?php

namespace App\Services;

use App\Models\Application;
use App\Models\Candidate;
use App\Models\Cv;

class ArchiveService
{
    public function archiveApplication(Application $application): void
    {
        $application->update(['archived_at' => now()]);

        $application->candidate->cvs()->update(['is_archived' => true]);
    }

    public function restoreApplication(Application $application): void
    {
        $application->update(['archived_at' => null]);

        $application->candidate->update(['is_archived' => false]);
        $application->candidate->cvs()->update(['is_archived' => false]);
    }

    public function archiveCandidate(Candidate $candidate): void
    {
        $candidate->update(['is_archived' => true]);
        $candidate->cvs()->update(['is_archived' => true]);
        $candidate->applications()->active()->update(['archived_at' => now()]);
    }

    public function restoreCandidate(Candidate $candidate): void
    {
        $candidate->update(['is_archived' => false]);
        $candidate->cvs()->update(['is_archived' => false]);
    }

    public function archiveCv(Cv $cv): void
    {
        $cv->update(['is_archived' => true]);
    }
}
