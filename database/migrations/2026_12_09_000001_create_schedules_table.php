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
        if (!Schema::hasTable('schedules')) {
            Schema::create('schedules', function (Blueprint $table) {
                $table->id();
                $table->foreignId('program_id')->nullable()->constrained('programs')->nullOnDelete();
                $table->string('title')->nullable();
                $table->enum('stage_type', ['stage', 'non_stage'])->default('stage');
                $table->date('schedule_date');
                $table->time('start_time');
                $table->time('end_time')->nullable();
                $table->string('venue')->nullable();
                $table->enum('status', ['scheduled', 'ongoing', 'completed', 'postponed', 'cancelled'])->default('scheduled');
                $table->text('notes')->nullable();
                $table->boolean('is_published')->default(true);
                $table->timestamps();

                $table->index(['stage_type', 'schedule_date', 'start_time'], 'schedules_type_date_time_idx');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
