<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('student_learning_progress')) {
            return;
        }

        Schema::table('student_learning_progress', function (Blueprint $table) {
            if (!Schema::hasColumn('student_learning_progress', 'last_accessed_at')) {
                $table->timestamp('last_accessed_at')->nullable()->after('last_opened_at');
            }
            if (!Schema::hasColumn('student_learning_progress', 'completed_at')) {
                $table->timestamp('completed_at')->nullable()->after('last_accessed_at');
            }
        });

        // Backfill existing records cleanly
        DB::table('student_learning_progress')
            ->whereNull('last_accessed_at')
            ->whereNotNull('last_opened_at')
            ->update(['last_accessed_at' => DB::raw('last_opened_at')]);

        DB::table('student_learning_progress')
            ->where('progress_pct', '>=', 100)
            ->whereNull('completed_at')
            ->update(['completed_at' => DB::raw('COALESCE(last_opened_at, updated_at, created_at)')]);
    }

    public function down(): void
    {
        if (!Schema::hasTable('student_learning_progress')) {
            return;
        }

        Schema::table('student_learning_progress', function (Blueprint $table) {
            if (Schema::hasColumn('student_learning_progress', 'completed_at')) {
                $table->dropColumn('completed_at');
            }
            if (Schema::hasColumn('student_learning_progress', 'last_accessed_at')) {
                $table->dropColumn('last_accessed_at');
            }
        });
    }
};
