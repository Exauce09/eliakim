<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->unsignedTinyInteger('match_score')->nullable()->after('tracking_token');
            $table->json('match_details')->nullable()->after('match_score');
        });

        Schema::table('job_postings', function (Blueprint $table) {
            $table->text('required_skills')->nullable()->after('location');
        });
    }

    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropColumn(['match_score', 'match_details']);
        });

        Schema::table('job_postings', function (Blueprint $table) {
            $table->dropColumn('required_skills');
        });
    }
};
