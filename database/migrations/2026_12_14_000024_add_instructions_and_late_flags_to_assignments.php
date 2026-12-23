<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('assignments')) {
            Schema::table('assignments', function (Blueprint $table) {
                if (!Schema::hasColumn('assignments', 'instructions_json')) {
                    $table->longText('instructions_json')->nullable()->after('answer_key');
                }
                if (!Schema::hasColumn('assignments', 'allow_late_submission')) {
                    $table->boolean('allow_late_submission')->default(true)->after('instructions_json');
                }
            });
        }

        if (Schema::hasTable('assignment_submissions')) {
            Schema::table('assignment_submissions', function (Blueprint $table) {
                if (!Schema::hasColumn('assignment_submissions', 'is_late')) {
                    $table->boolean('is_late')->default(false)->after('status');
                }
                if (!Schema::hasColumn('assignment_submissions', 'late_minutes')) {
                    $table->unsignedInteger('late_minutes')->default(0)->after('is_late');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('assignments')) {
            Schema::table('assignments', function (Blueprint $table) {
                if (Schema::hasColumn('assignments', 'allow_late_submission')) {
                    $table->dropColumn('allow_late_submission');
                }
                if (Schema::hasColumn('assignments', 'instructions_json')) {
                    $table->dropColumn('instructions_json');
                }
            });
        }
        if (Schema::hasTable('assignment_submissions')) {
            Schema::table('assignment_submissions', function (Blueprint $table) {
                if (Schema::hasColumn('assignment_submissions', 'late_minutes')) {
                    $table->dropColumn('late_minutes');
                }
                if (Schema::hasColumn('assignment_submissions', 'is_late')) {
                    $table->dropColumn('is_late');
                }
            });
        }
    }
};
