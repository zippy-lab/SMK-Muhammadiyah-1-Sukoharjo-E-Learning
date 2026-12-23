<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('assignment_submissions') && !Schema::hasColumn('assignment_submissions', 'review_checklist_json')) {
            Schema::table('assignment_submissions', function (Blueprint $table) {
                $table->longText('review_checklist_json')->nullable()->after('teacher_feedback');
            });
        }
        if (Schema::hasTable('submissions') && !Schema::hasColumn('submissions', 'review_checklist_json')) {
            Schema::table('submissions', function (Blueprint $table) {
                $table->longText('review_checklist_json')->nullable()->after('teacher_feedback');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('assignment_submissions') && Schema::hasColumn('assignment_submissions', 'review_checklist_json')) {
            Schema::table('assignment_submissions', function (Blueprint $table) {
                $table->dropColumn('review_checklist_json');
            });
        }
        if (Schema::hasTable('submissions') && Schema::hasColumn('submissions', 'review_checklist_json')) {
            Schema::table('submissions', function (Blueprint $table) {
                $table->dropColumn('review_checklist_json');
            });
        }
    }
};

