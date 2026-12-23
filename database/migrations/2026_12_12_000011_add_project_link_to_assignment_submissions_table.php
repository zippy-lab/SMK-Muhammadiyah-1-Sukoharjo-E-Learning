<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('assignment_submissions') && !Schema::hasColumn('assignment_submissions', 'project_link')) {
            Schema::table('assignment_submissions', function (Blueprint $table) {
                $table->text('project_link')->nullable()->after('gdrive_link');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('assignment_submissions') && Schema::hasColumn('assignment_submissions', 'project_link')) {
            Schema::table('assignment_submissions', function (Blueprint $table) {
                $table->dropColumn('project_link');
            });
        }
    }
};
