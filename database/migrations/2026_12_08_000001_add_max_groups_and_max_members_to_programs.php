<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('programs', function (Blueprint $table) {
            if (!Schema::hasColumn('programs', 'max_groups')) {
                $table->integer('max_groups')->default(1)->after('type');
            }
            if (!Schema::hasColumn('programs', 'max_members')) {
                $table->integer('max_members')->default(1)->after('max_groups');
            }
        });

        // Backfill existing programs so max_members matches existing max_participants
        DB::table('programs')->update([
            'max_groups' => 1,
            'max_members' => DB::raw('max_participants'),
        ]);

        Schema::table('program_registrations', function (Blueprint $table) {
            if (!Schema::hasColumn('program_registrations', 'team_number')) {
                $table->integer('team_number')->default(1)->after('member_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('programs', function (Blueprint $table) {
            $columns = array_filter(['max_groups', 'max_members'], fn ($col) => Schema::hasColumn('programs', $col));
            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });

        Schema::table('program_registrations', function (Blueprint $table) {
            if (Schema::hasColumn('program_registrations', 'team_number')) {
                $table->dropColumn('team_number');
            }
        });
    }
};
