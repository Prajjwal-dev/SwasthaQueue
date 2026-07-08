<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Make users.email nullable to allow phone-only registrations
        DB::statement("ALTER TABLE `users` MODIFY `email` VARCHAR(255) NULL;");
    }

    public function down(): void
    {
        // Revert to not null (may fail if null emails exist)
        DB::statement("ALTER TABLE `users` MODIFY `email` VARCHAR(255) NOT NULL;");
    }
};
