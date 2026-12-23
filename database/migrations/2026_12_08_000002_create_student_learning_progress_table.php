<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('student_learning_progress')) {
            Schema::create('student_learning_progress', function (Blueprint $table) {
                $table->id();
                $table->foreignId('student_user_id')->constrained('users')->cascadeOnDelete();
                $table->string('course_slug', 120);
                $table->string('course_title');
                $table->string('teacher')->nullable();
                $table->string('category', 100)->nullable();
                $table->unsignedSmallInteger('completed_count')->default(0);
                $table->unsignedSmallInteger('total_modules')->default(1);
                $table->unsignedTinyInteger('progress_pct')->default(0);
                $table->string('last_lesson_id', 120)->nullable();
                $table->string('last_lesson_title')->nullable();
                $table->string('last_module_title')->nullable();
                $table->longText('lesson_progress_json')->nullable();
                $table->timestamp('last_opened_at')->nullable();
                $table->timestamps();

                $table->unique(['student_user_id', 'course_slug'], 'student_course_progress_unique');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('student_learning_progress');
    }
};
