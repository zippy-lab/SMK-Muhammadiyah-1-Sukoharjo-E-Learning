<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('quiz_questions')) {
            Schema::table('quiz_questions', function (Blueprint $table) {
                if (!Schema::hasColumn('quiz_questions', 'similarity_threshold')) {
                    $table->unsignedInteger('similarity_threshold')->default(70)->after('points');
                }
                if (!Schema::hasColumn('quiz_questions', 'ai_detector_enabled')) {
                    $table->boolean('ai_detector_enabled')->default(true)->after('similarity_threshold');
                }
                if (!Schema::hasColumn('quiz_questions', 'ai_action')) {
                    $table->string('ai_action', 30)->default('warn_review')->after('ai_detector_enabled');
                }
            });
        }

        if (Schema::hasTable('quiz_answers')) {
            Schema::table('quiz_answers', function (Blueprint $table) {
                if (!Schema::hasColumn('quiz_answers', 'typing_duration_seconds')) {
                    $table->unsignedInteger('typing_duration_seconds')->nullable()->after('is_instant_fill');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('quiz_answers')) {
            Schema::table('quiz_answers', function (Blueprint $table) {
                if (Schema::hasColumn('quiz_answers', 'typing_duration_seconds')) {
                    $table->dropColumn('typing_duration_seconds');
                }
            });
        }

        if (Schema::hasTable('quiz_questions')) {
            Schema::table('quiz_questions', function (Blueprint $table) {
                foreach (['ai_action', 'ai_detector_enabled', 'similarity_threshold'] as $col) {
                    if (Schema::hasColumn('quiz_questions', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
