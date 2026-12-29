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
        Schema::table('programs', function (Blueprint $table) {
            if (!Schema::hasColumn('programs', 'result_qr_code')) {
                $table->string('result_qr_code', 64)->nullable()->unique()->after('status');
            }
            if (!Schema::hasColumn('programs', 'result_qr_generated_at')) {
                $table->timestamp('result_qr_generated_at')->nullable()->after('result_qr_code');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('programs', function (Blueprint $table) {
            if (Schema::hasColumn('programs', 'result_qr_generated_at')) {
                $table->dropColumn('result_qr_generated_at');
            }
            if (Schema::hasColumn('programs', 'result_qr_code')) {
                $table->dropUnique('programs_result_qr_code_unique');
                $table->dropColumn('result_qr_code');
            }
        });
    }
};

