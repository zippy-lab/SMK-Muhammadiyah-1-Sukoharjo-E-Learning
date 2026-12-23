<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('subjects') && !Schema::hasColumn('subjects', 'department_code')) {
            Schema::table('subjects', function (Blueprint $table) {
                $table->string('department_code', 32)->default('ALL')->after('category');
            });
        }

        if (!Schema::hasTable('teaching_assignments')) {
            Schema::create('teaching_assignments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
                $table->foreignId('class_id')->constrained('class_groups')->cascadeOnDelete();
                $table->string('academic_year', 20)->default('2026/2027');
                $table->string('semester', 16)->default('Gasal');
                $table->timestamps();

                $table->unique(
                    ['teacher_id', 'subject_id', 'class_id', 'academic_year', 'semester'],
                    'uniq_teaching_assignment'
                );
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('teaching_assignments');

        if (Schema::hasTable('subjects') && Schema::hasColumn('subjects', 'department_code')) {
            Schema::table('subjects', function (Blueprint $table) {
                $table->dropColumn('department_code');
            });
        }
    }
};
