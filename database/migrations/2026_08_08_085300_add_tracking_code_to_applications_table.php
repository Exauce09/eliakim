<?php

use App\Models\Application;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->string('tracking_code', 12)->nullable()->unique()->after('tracking_token');
        });

        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

        Application::query()->whereNull('tracking_code')->orderBy('id')->each(function (Application $app) use ($alphabet) {
            do {
                $code = '';
                for ($i = 0; $i < 8; $i++) {
                    $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
                }
            } while (Application::where('tracking_code', $code)->exists());

            $app->forceFill(['tracking_code' => $code])->saveQuietly();
        });
    }

    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropUnique(['tracking_code']);
            $table->dropColumn('tracking_code');
        });
    }
};
