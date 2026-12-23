<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('timetable_packages')) {
            Schema::create('timetable_packages', function (Blueprint $table) {
                $table->id();
                $table->string('name', 120);
                $table->string('semester_label', 120)->default('Semester Gasal Tahun Ajaran 2026/2027');
                $table->date('effective_date')->nullable();
                $table->text('notes')->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('timetable_slots')) {
            Schema::create('timetable_slots', function (Blueprint $table) {
                $table->id();
                $table->foreignId('package_id')->constrained('timetable_packages')->cascadeOnDelete();
                $table->string('day_of_week', 20);
                $table->unsignedTinyInteger('start_period');
                $table->unsignedTinyInteger('end_period');
                $table->time('start_time');
                $table->time('end_time');
                $table->unsignedBigInteger('subject_id')->nullable();
                $table->string('custom_label', 120)->nullable();
                $table->unsignedBigInteger('teacher_id')->nullable();
                $table->string('teacher_code', 32)->nullable();
                $table->timestamps();
                $table->index(['package_id', 'day_of_week', 'start_period'], 'idx_timetable_pkg_day_period');
            });
        }

        if (Schema::hasTable('class_groups') && !Schema::hasColumn('class_groups', 'timetable_package_id')) {
            Schema::table('class_groups', function (Blueprint $table) {
                $table->unsignedBigInteger('timetable_package_id')->nullable()->after('status');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('class_groups') && Schema::hasColumn('class_groups', 'timetable_package_id')) {
            Schema::table('class_groups', function (Blueprint $table) {
                $table->dropColumn('timetable_package_id');
            });
        }

        Schema::dropIfExists('timetable_slots');
        Schema::dropIfExists('timetable_packages');
    }
};
