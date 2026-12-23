<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Course Offerings (Tawaran Kursus / Kelas Mapel per Semester & Rombel)
        Schema::create('course_offerings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->foreignId('semester_id')->constrained('semesters')->cascadeOnDelete();
            $table->foreignId('class_group_id')->constrained('class_groups')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
            $table->string('code'); // Unique per academic context
            $table->string('title');
            $table->text('description')->nullable();
            $table->foreignId('cover_file_id')->nullable()->constrained('file_assets')->nullOnDelete();
            $table->string('status')->default('draft'); // draft, published, archived, closed
            $table->timestamp('published_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();

            $table->unique(['academic_year_id', 'semester_id', 'class_group_id', 'subject_id', 'code'], 'uq_co_full_context');
            $table->index(['academic_year_id', 'semester_id', 'class_group_id', 'status'], 'idx_co_search');
        });

        // 2. Course Offering Teachers (Guru Pengampu Kursus)
        Schema::create('course_offering_teachers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_offering_id')->constrained('course_offerings')->cascadeOnDelete();
            $table->foreignId('teacher_user_id')->constrained('users')->cascadeOnDelete();
            $table->boolean('is_primary')->default(true);
            $table->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('assigned_at')->useCurrent();
            $table->timestamps();

            $table->unique(['course_offering_id', 'teacher_user_id'], 'uq_cot_offering_teacher');
        });

        // 3. Course Enrollments (Peserta Siswa di Kursus)
        Schema::create('course_enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_offering_id')->constrained('course_offerings')->cascadeOnDelete();
            $table->foreignId('student_user_id')->constrained('users')->cascadeOnDelete();
            $table->string('enrollment_source')->default('academic_sync'); // academic_sync, manual_admin, transfer
            $table->string('status')->default('active'); // active, withdrawn, completed
            $table->timestamp('enrolled_at')->useCurrent();
            $table->timestamp('ended_at')->nullable();
            $table->timestamps();

            $table->unique(['course_offering_id', 'student_user_id']);
            $table->index(['student_user_id', 'status']);
            $table->index(['course_offering_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_enrollments');
        Schema::dropIfExists('course_offering_teachers');
        Schema::dropIfExists('course_offerings');
    }
};
