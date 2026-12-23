<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('quiz_questions')) {
            Schema::create('quiz_questions', function (Blueprint $table) {
                $table->id();
                $table->string('quiz_title')->nullable();
                $table->text('question_text');
                $table->string('question_type')->default('essay'); // mcq | essay
                $table->text('answer_key')->nullable();
                $table->unsignedSmallInteger('max_score')->default(20);
                $table->unsignedSmallInteger('order')->default(1);
                $table->timestamps();
            });
        } else {
            Schema::table('quiz_questions', function (Blueprint $table) {
                if (!Schema::hasColumn('quiz_questions', 'answer_key')) {
                    $table->text('answer_key')->nullable();
                }
                if (!Schema::hasColumn('quiz_questions', 'max_score')) {
                    $table->unsignedSmallInteger('max_score')->default(20);
                }
            });
        }

        if (!Schema::hasTable('quiz_answers')) {
            Schema::create('quiz_answers', function (Blueprint $table) {
                $table->id();
                $table->foreignId('quiz_question_id')->nullable()->constrained('quiz_questions')->nullOnDelete();
                $table->foreignId('student_user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('student_name')->default('Siswa');
                $table->string('class_name')->default('X RPL 1');
                $table->text('answer_text')->nullable();
                $table->unsignedTinyInteger('similarity_percentage')->default(0);
                $table->boolean('is_ai_generated')->default(false);
                $table->unsignedTinyInteger('ai_confidence')->default(0);
                $table->text('ai_reason')->nullable();
                $table->unsignedSmallInteger('paste_count')->default(0);
                $table->boolean('is_instant_fill')->default(false);
                $table->unsignedSmallInteger('auto_score')->default(0);
                $table->unsignedSmallInteger('final_score')->nullable();
                $table->text('teacher_note')->nullable();
                $table->timestamps();
            });
        } else {
            Schema::table('quiz_answers', function (Blueprint $table) {
                if (!Schema::hasColumn('quiz_answers', 'similarity_percentage')) {
                    $table->unsignedTinyInteger('similarity_percentage')->default(0);
                }
                if (!Schema::hasColumn('quiz_answers', 'is_ai_generated')) {
                    $table->boolean('is_ai_generated')->default(false);
                }
                if (!Schema::hasColumn('quiz_answers', 'ai_confidence')) {
                    $table->unsignedTinyInteger('ai_confidence')->default(0);
                }
                if (!Schema::hasColumn('quiz_answers', 'ai_reason')) {
                    $table->text('ai_reason')->nullable();
                }
                if (!Schema::hasColumn('quiz_answers', 'paste_count')) {
                    $table->unsignedSmallInteger('paste_count')->default(0);
                }
                if (!Schema::hasColumn('quiz_answers', 'is_instant_fill')) {
                    $table->boolean('is_instant_fill')->default(false);
                }
                if (!Schema::hasColumn('quiz_answers', 'auto_score')) {
                    $table->unsignedSmallInteger('auto_score')->default(0);
                }
                if (!Schema::hasColumn('quiz_answers', 'final_score')) {
                    $table->unsignedSmallInteger('final_score')->nullable();
                }
                if (!Schema::hasColumn('quiz_answers', 'teacher_note')) {
                    $table->text('teacher_note')->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_answers');
        Schema::dropIfExists('quiz_questions');
    }
};
