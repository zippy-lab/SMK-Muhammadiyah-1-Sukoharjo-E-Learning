<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('assignments')) {
            Schema::create('assignments', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->text('description')->nullable();
                $table->string('class_names')->nullable();
                $table->dateTime('due_date')->nullable();
                $table->text('answer_key')->nullable();
                $table->string('status')->default('published');
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        } else {
            Schema::table('assignments', function (Blueprint $table) {
                if (!Schema::hasColumn('assignments', 'answer_key')) {
                    $table->text('answer_key')->nullable()->after('description');
                }
            });
        }

        if (!Schema::hasTable('submissions')) {
            Schema::create('submissions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('assignment_id')->constrained('assignments')->cascadeOnDelete();
                $table->foreignId('student_user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('student_name');
                $table->string('class_name');
                $table->text('answer_text')->nullable();
                $table->string('file_name')->nullable();
                $table->string('file_url')->nullable();
                $table->dateTime('submitted_at')->nullable();
                $table->boolean('is_late')->default(false);
                $table->unsignedTinyInteger('similarity_percentage')->nullable();
                $table->unsignedTinyInteger('score')->nullable();
                $table->text('teacher_feedback')->nullable();
                $table->dateTime('graded_at')->nullable();
                $table->timestamps();
            });
        } else {
            Schema::table('submissions', function (Blueprint $table) {
                if (!Schema::hasColumn('submissions', 'similarity_percentage')) {
                    $table->unsignedTinyInteger('similarity_percentage')->nullable();
                }
                if (!Schema::hasColumn('submissions', 'score')) {
                    $table->unsignedTinyInteger('score')->nullable();
                }
                if (!Schema::hasColumn('submissions', 'teacher_feedback')) {
                    $table->text('teacher_feedback')->nullable();
                }
                if (!Schema::hasColumn('submissions', 'graded_at')) {
                    $table->dateTime('graded_at')->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('submissions');
        Schema::dropIfExists('assignments');
    }
};
