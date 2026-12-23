<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Academic Years
        Schema::create('academic_years', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // e.g. "2026/2027"
            $table->date('starts_on');
            $table->date('ends_on');
            $table->string('status')->default('draft'); // draft, active, closed, archived
            $table->boolean('is_current')->default(false);
            $table->timestamps();
        });

        // 2. Semesters
        Schema::create('semesters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->string('name'); // e.g. "Ganjil", "Genap"
            $table->unsignedTinyInteger('sequence')->default(1); // 1, 2
            $table->date('starts_on');
            $table->date('ends_on');
            $table->string('status')->default('draft'); // draft, active, closed
            $table->timestamps();

            $table->unique(['academic_year_id', 'sequence']);
        });

        // 3. Programs (Keahlian)
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // e.g. "PPLG", "TJKT", "TO"
            $table->string('name'); // e.g. "Pengembangan Perangkat Lunak dan GIM"
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 4. Concentrations (Konsentrasi Keahlian SMK)
        Schema::create('concentrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->constrained('programs')->cascadeOnDelete();
            $table->string('code'); // e.g. "RPL"
            $table->string('name'); // e.g. "Rekayasa Perangkat Lunak"
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['program_id', 'code']);
        });

        // 5. Program Head Assignments (Kaprog)
        Schema::create('program_head_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->constrained('programs')->cascadeOnDelete();
            $table->foreignId('teacher_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('starts_on');
            $table->date('ends_on')->nullable();
            $table->string('status')->default('active'); // active, ended
            $table->timestamps();

            $table->index(['program_id', 'status']);
        });

        // 6. Grade Levels
        Schema::create('grade_levels', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // "X", "XI", "XII"
            $table->string('name'); // "Kelas 10", "Kelas 11", "Kelas 12"
            $table->unsignedTinyInteger('sort_order')->default(1);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 7. Subjects (Mata Pelajaran)
        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // e.g. "PROG-WEB", "MAT-SMK"
            $table->string('name');
            $table->string('category')->default('vocational'); // general, vocational, practical, local, other
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 8. Class Groups (Rombongan Belajar)
        Schema::create('class_groups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->foreignId('grade_level_id')->constrained('grade_levels')->cascadeOnDelete();
            $table->foreignId('concentration_id')->nullable()->constrained('concentrations')->nullOnDelete();
            $table->string('code'); // e.g. "X-RPL-1"
            $table->string('name'); // e.g. "X RPL 1"
            $table->unsignedSmallInteger('capacity')->nullable()->default(36);
            $table->string('status')->default('active'); // active, archived
            $table->timestamps();

            $table->unique(['academic_year_id', 'code']);
            $table->index(['academic_year_id', 'grade_level_id', 'concentration_id'], 'idx_cg_ay_gl_conc');
        });

        // 9. Class Group Homeroom Assignments (Wali Kelas)
        Schema::create('class_group_homeroom_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_group_id')->constrained('class_groups')->cascadeOnDelete();
            $table->foreignId('teacher_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('starts_on');
            $table->date('ends_on')->nullable();
            $table->timestamps();

            $table->index(['class_group_id', 'starts_on', 'ends_on'], 'idx_cgh_cg_dates');
        });

        // 10. Student Enrollments (Pendaftaran Siswa di Rombel per Tahun Ajaran)
        Schema::create('student_enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->foreignId('class_group_id')->constrained('class_groups')->cascadeOnDelete();
            $table->string('status')->default('active'); // active, transferred, completed, withdrawn
            $table->date('enrolled_on')->nullable();
            $table->date('ended_on')->nullable();
            $table->timestamps();

            // Invariant: One official class group assignment per student per academic year
            $table->unique(['student_user_id', 'academic_year_id']);
            $table->index(['class_group_id', 'status']);
        });

        // 11. Student Enrollment Transfers (Riwayat Mutasi/Pindah Rombel)
        Schema::create('student_enrollment_transfers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_enrollment_id')->constrained('student_enrollments')->cascadeOnDelete();
            $table->foreignId('from_class_group_id')->constrained('class_groups')->cascadeOnDelete();
            $table->foreignId('to_class_group_id')->constrained('class_groups')->cascadeOnDelete();
            $table->dateTime('effective_at');
            $table->text('reason');
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_enrollment_transfers');
        Schema::dropIfExists('student_enrollments');
        Schema::dropIfExists('class_group_homeroom_assignments');
        Schema::dropIfExists('class_groups');
        Schema::dropIfExists('subjects');
        Schema::dropIfExists('grade_levels');
        Schema::dropIfExists('program_head_assignments');
        Schema::dropIfExists('concentrations');
        Schema::dropIfExists('programs');
        Schema::dropIfExists('semesters');
        Schema::dropIfExists('academic_years');
    }
};
