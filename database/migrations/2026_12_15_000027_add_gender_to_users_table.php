<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('users')) {
            return;
        }

        if (!Schema::hasColumn('users', 'gender')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('gender', 2)->nullable()->after('name');
            });
        }

        // Backfill from student_profiles.gender where available
        if (Schema::hasTable('student_profiles') && Schema::hasColumn('student_profiles', 'gender')) {
            $profiles = DB::table('student_profiles')
                ->whereIn('gender', ['L', 'P'])
                ->get(['user_id', 'gender']);
            foreach ($profiles as $p) {
                DB::table('users')
                    ->where('id', $p->user_id)
                    ->whereNull('gender')
                    ->update(['gender' => $p->gender]);
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('users') && Schema::hasColumn('users', 'gender')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('gender');
            });
        }
    }
};
