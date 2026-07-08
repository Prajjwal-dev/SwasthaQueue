<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            if (!Schema::hasColumn('appointments', 'serving_started_at')) {
                $table->timestamp('serving_started_at')->nullable()->after('status');
            }

            if (!Schema::hasColumn('appointments', 'serving_ended_at')) {
                $table->timestamp('serving_ended_at')->nullable()->after('serving_started_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            if (Schema::hasColumn('appointments', 'serving_started_at')) {
                $table->dropColumn('serving_started_at');
            }

            if (Schema::hasColumn('appointments', 'serving_ended_at')) {
                $table->dropColumn('serving_ended_at');
            }
        });
    }
};
