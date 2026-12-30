<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('super_admin', 'group_user', 'stage_admin') NOT NULL DEFAULT 'group_user'");

        Schema::table('program_registrations', function (Blueprint $table) {
            $table->string('stage_code', 16)->nullable()->after('notes');
            $table->timestamp('checked_in_at')->nullable()->after('stage_code');
            $table->index(['program_id', 'stage_code'], 'program_registrations_program_stage_code_idx');
        });
    }

    public function down(): void
    {
        Schema::table('program_registrations', function (Blueprint $table) {
            $table->dropIndex('program_registrations_program_stage_code_idx');
            $table->dropColumn(['stage_code', 'checked_in_at']);
        });

        DB::statement("UPDATE users SET role = 'group_user' WHERE role = 'stage_admin'");
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('super_admin', 'group_user') NOT NULL DEFAULT 'group_user'");
    }
};
