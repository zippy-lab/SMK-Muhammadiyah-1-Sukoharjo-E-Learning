<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('quizzes')) {
            Schema::table('quizzes', function (Blueprint $table) {
                if (!Schema::hasColumn('quizzes', 'allow_retake')) {
                    $table->boolean('allow_retake')->default(false)->after('shuffle_questions');
                }
                if (!Schema::hasColumn('quizzes', 'max_attempts')) {
                    $table->integer('max_attempts')->nullable()->default(1)->after('allow_retake');
                }
                if (!Schema::hasColumn('quizzes', 'grading_method')) {
                    $table->string('grading_method', 20)->default('highest')->after('max_attempts');
                }
            });
        }

        if (!Schema::hasTable('quiz_attempts')) {
            Schema::create('quiz_attempts', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('quiz_id')->nullable()->index();
                $table->string('lesson_key')->nullable()->index();
                $table->unsignedBigInteger('user_id')->index();
                $table->unsignedInteger('attempt_number')->default(1);
                $table->unsignedInteger('score')->default(0);
                $table->json('answers')->nullable();
                $table->timestamp('submitted_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_attempts');

        if (Schema::hasTable('quizzes')) {
            Schema::table('quizzes', function (Blueprint $table) {
                if (Schema::hasColumn('quizzes', 'grading_method')) {
                    $table->dropColumn('grading_method');
                }
                if (Schema::hasColumn('quizzes', 'max_attempts')) {
                    $table->dropColumn('max_attempts');
                }
                if (Schema::hasColumn('quizzes', 'allow_retake')) {
                    $table->dropColumn('allow_retake');
                }
            });
        }
    }
};
