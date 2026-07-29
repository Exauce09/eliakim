<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Normalize emails and keep the oldest candidate per email before unique index.
        $duplicates = DB::table('candidates')
            ->select('email', DB::raw('MIN(id) as keep_id'))
            ->groupBy('email')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        foreach ($duplicates as $dup) {
            $ids = DB::table('candidates')
                ->where('email', $dup->email)
                ->where('id', '!=', $dup->keep_id)
                ->pluck('id');

            foreach ($ids as $oldId) {
                DB::table('applications')
                    ->where('candidate_id', $oldId)
                    ->update(['candidate_id' => $dup->keep_id]);

                DB::table('cvs')
                    ->where('candidate_id', $oldId)
                    ->update(['candidate_id' => $dup->keep_id]);

                DB::table('candidates')->where('id', $oldId)->delete();
            }
        }

        // Drop conflicting applications after merge (same candidate + job).
        $conflicts = DB::table('applications')
            ->select('candidate_id', 'job_posting_id', DB::raw('MIN(id) as keep_id'))
            ->groupBy('candidate_id', 'job_posting_id')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        foreach ($conflicts as $conflict) {
            DB::table('applications')
                ->where('candidate_id', $conflict->candidate_id)
                ->where('job_posting_id', $conflict->job_posting_id)
                ->where('id', '!=', $conflict->keep_id)
                ->delete();
        }

        Schema::table('candidates', function (Blueprint $table) {
            $table->timestamp('consent_at')->nullable()->after('skills');
            $table->timestamp('retention_until')->nullable()->after('consent_at');
            $table->unique('email');
        });
    }

    public function down(): void
    {
        Schema::table('candidates', function (Blueprint $table) {
            $table->dropUnique(['email']);
            $table->dropColumn(['consent_at', 'retention_until']);
        });
    }
};
