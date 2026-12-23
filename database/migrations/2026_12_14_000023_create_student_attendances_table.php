<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('student_attendances')) {
            return;
        }

        Schema::create('student_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('class_group_id')->nullable()->constrained('class_groups')->nullOnDelete();
            $table->foreignId('subject_id')->nullable()->constrained('subjects')->nullOnDelete();
            $table->enum('source_type', ['guru_mapel', 'wali_kelas'])->default('guru_mapel');
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('attendance_date');
            $table->string('session_label', 100)->nullable();
            $table->enum('status', ['hadir', 'izin', 'sakit', 'alpa'])->default('hadir');
            $table->string('note', 255)->nullable();
            $table->string('academic_year', 20)->nullable();
            $table->string('semester', 20)->nullable();
            $table->timestamps();

            $table->index(['student_user_id', 'attendance_date'], 'idx_sa_student_date');
            $table->index(['class_group_id', 'subject_id', 'attendance_date'], 'idx_sa_class_subj_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_attendances');
    }
};
