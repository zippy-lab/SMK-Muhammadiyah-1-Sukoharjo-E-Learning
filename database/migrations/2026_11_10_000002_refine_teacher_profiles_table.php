<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('teacher_profiles', function (Blueprint $table) {
            $table->string('nuptk', 20)->nullable()->unique()->after('employee_number'); // NUPTK (16 digit)
            $table->string('internal_code', 30)->nullable()->unique()->after('nuptk'); // Kode guru internal (misal: G-001)
        });
    }

    public function down(): void
    {
        Schema::table('teacher_profiles', function (Blueprint $table) {
            $table->dropColumn(['nuptk', 'internal_code']);
        });
    }
};

