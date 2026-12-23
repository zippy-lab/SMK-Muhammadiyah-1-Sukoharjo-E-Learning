<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('quizzes')) {
            Schema::create('quizzes', function (Blueprint $table) {
                $table->id();
                $table->string('lesson_key', 120)->nullable()->unique();
                $table->string('course_slug', 120)->nullable();
                $table->string('course_title')->nullable();
                $table->string('module_title')->nullable();
                $table->string('title');
                $table->string('duration', 60)->default('20 Menit');
                $table->unsignedSmallInteger('duration_minutes')->default(20);
                $table->unsignedSmallInteger('kkm')->default(75);
                $table->boolean('shuffle_questions')->default(false);
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }

        if (Schema::hasTable('quiz_questions')) {
            Schema::table('quiz_questions', function (Blueprint $table) {
                if (!Schema::hasColumn('quiz_questions', 'quiz_id')) {
                    $table->foreignId('quiz_id')->nullable()->after('id')->constrained('quizzes')->cascadeOnDelete();
                }
                if (!Schema::hasColumn('quiz_questions', 'options_json')) {
                    $table->longText('options_json')->nullable()->after('question_type');
                }
                if (!Schema::hasColumn('quiz_questions', 'correct_answer')) {
                    $table->string('correct_answer', 20)->nullable()->after('options_json');
                }
                if (!Schema::hasColumn('quiz_questions', 'points')) {
                    $table->unsignedSmallInteger('points')->default(10)->after('max_score');
                }
                if (!Schema::hasColumn('quiz_questions', 'image_url')) {
                    $table->text('image_url')->nullable()->after('points');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('quiz_questions')) {
            Schema::table('quiz_questions', function (Blueprint $table) {
                if (Schema::hasColumn('quiz_questions', 'quiz_id')) {
                    $table->dropConstrainedForeignId('quiz_id');
                }
                foreach (['options_json', 'correct_answer', 'points', 'image_url'] as $col) {
                    if (Schema::hasColumn('quiz_questions', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
        Schema::dropIfExists('quizzes');
    }
};
