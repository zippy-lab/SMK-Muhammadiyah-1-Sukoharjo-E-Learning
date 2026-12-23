<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('schedule_reschedule_requests')) {
            return;
        }

        Schema::create('schedule_reschedule_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_schedule_id')->constrained('class_schedules')->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedBigInteger('class_id');
            $table->unsignedBigInteger('subject_id')->nullable();

            $table->date('original_date');
            $table->time('original_start_time');
            $table->time('original_end_time');

            $table->date('replacement_date');
            $table->time('replacement_start_time');
            $table->time('replacement_end_time');

            $table->string('reason_category', 100);
            $table->text('notes')->nullable();

            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('admin_note')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            $table->index(['teacher_id', 'status']);
            $table->index(['class_id', 'replacement_date', 'status'], 'srr_class_rep_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedule_reschedule_requests');
    }
};
