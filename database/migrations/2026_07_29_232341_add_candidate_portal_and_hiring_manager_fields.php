<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->text('cover_letter')->nullable()->after('applied_at');
            $table->string('tracking_token', 64)->nullable()->unique()->after('cover_letter');
        });

        Schema::table('job_postings', function (Blueprint $table) {
            $table->foreignId('hiring_manager_id')->nullable()->after('is_open')->constrained('users')->nullOnDelete();
        });

        // Backfill tracking tokens for existing applications
        DB::table('applications')->whereNull('tracking_token')->orderBy('id')->chunkById(100, function ($rows) {
            foreach ($rows as $row) {
                DB::table('applications')->where('id', $row->id)->update([
                    'tracking_token' => Str::random(48),
                ]);
            }
        });
    }

    public function down(): void
    {
        Schema::table('job_postings', function (Blueprint $table) {
            $table->dropConstrainedForeignId('hiring_manager_id');
        });

        Schema::table('applications', function (Blueprint $table) {
            $table->dropUnique(['tracking_token']);
            $table->dropColumn(['cover_letter', 'tracking_token']);
        });
    }
};
