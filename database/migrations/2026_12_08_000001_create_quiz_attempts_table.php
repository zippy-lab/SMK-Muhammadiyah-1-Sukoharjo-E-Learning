<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('quiz_attempts')) {
            Schema::create('quiz_attempts', function (Blueprint $table) {
                $table->id();
                $table->foreignId('student_user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('student_name')->default('Siswa');
                $table->string('class_name')->default('X RPL 1');
                $table->string('course_slug')->default('umum');
                $table->string('course_title')->default('Pembelajaran');
                $table->string('module_title')->default('Modul Pembelajaran');
                $table->string('quiz_lesson_id')->nullable();
                $table->string('quiz_title')->default('Kuis Evaluasi');
                $table->boolean('is_final_exam')->default(false);
                $table->unsignedSmallInteger('score')->default(0);
                $table->unsignedSmallInteger('passing_score')->default(75);
                $table->boolean('passed')->default(false);
                $table->unsignedSmallInteger('correct_count')->default(0);
                $table->unsignedSmallInteger('total_questions')->default(0);
                $table->longText('items_json')->nullable();
                $table->unsignedSmallInteger('teacher_score')->nullable();
                $table->text('teacher_note')->nullable();
                $table->timestamp('graded_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_attempts');
    }
};
