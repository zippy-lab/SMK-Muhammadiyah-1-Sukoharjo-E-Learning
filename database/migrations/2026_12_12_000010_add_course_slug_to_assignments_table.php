<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('assignments') && !Schema::hasColumn('assignments', 'course_slug')) {
            Schema::table('assignments', function (Blueprint $table) {
                $table->string('course_slug', 160)->nullable()->index()->after('title');
            });

            DB::table('assignments')
                ->where('title', 'like', '%Logika & Matriks%')
                ->update(['course_slug' => 'matematika-terapan']);
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('assignments') && Schema::hasColumn('assignments', 'course_slug')) {
            Schema::table('assignments', function (Blueprint $table) {
                $table->dropColumn('course_slug');
            });
        }
    }
};
