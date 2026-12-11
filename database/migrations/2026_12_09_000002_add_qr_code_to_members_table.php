<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('members', function (Blueprint $table) {
            if (!Schema::hasColumn('members', 'qr_code')) {
                $table->string('qr_code', 64)->nullable()->unique()->after('chest_number');
            }
            if (!Schema::hasColumn('members', 'qr_generated_at')) {
                $table->timestamp('qr_generated_at')->nullable()->after('qr_code');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            if (Schema::hasColumn('members', 'qr_generated_at')) {
                $table->dropColumn('qr_generated_at');
            }
            if (Schema::hasColumn('members', 'qr_code')) {
                $table->dropUnique('members_qr_code_unique');
                $table->dropColumn('qr_code');
            }
        });
    }
};
