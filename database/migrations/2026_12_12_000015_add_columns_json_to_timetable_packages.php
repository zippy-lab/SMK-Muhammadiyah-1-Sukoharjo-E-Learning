<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('timetable_packages') && !Schema::hasColumn('timetable_packages', 'columns_json')) {
            Schema::table('timetable_packages', function (Blueprint $table) {
                $table->longText('columns_json')->nullable()->after('notes');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('timetable_packages') && Schema::hasColumn('timetable_packages', 'columns_json')) {
            Schema::table('timetable_packages', function (Blueprint $table) {
                $table->dropColumn('columns_json');
            });
        }
    }
};
