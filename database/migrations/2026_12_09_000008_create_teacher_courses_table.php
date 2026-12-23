<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('teacher_courses')) {
            Schema::create('teacher_courses', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('teacher_user_id')->nullable()->index();
                $table->string('client_key', 120)->nullable()->index();
                $table->string('judul');
                $table->text('deskripsi')->nullable();
                $table->string('status', 30)->default('Terbit');
                $table->string('kelas_target')->nullable();
                $table->unsignedInteger('total_siswa')->default(0);
                $table->unsignedInteger('modul_count')->default(0);
                $table->unsignedInteger('item_count')->default(0);
                $table->longText('modules_json')->nullable();
                $table->unsignedInteger('trash_retention_days')->default(7);
                $table->softDeletes();
                $table->timestamps();
            });
        }

        if (Schema::hasTable('teacher_profiles') && !Schema::hasColumn('teacher_profiles', 'trash_retention_days')) {
            Schema::table('teacher_profiles', function (Blueprint $table) {
                $table->unsignedInteger('trash_retention_days')->default(7);
            });
        }

        if (Schema::hasTable('course_offerings') && !Schema::hasColumn('course_offerings', 'deleted_at')) {
            Schema::table('course_offerings', function (Blueprint $table) {
                $table->softDeletes();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('teacher_courses');

        if (Schema::hasTable('teacher_profiles') && Schema::hasColumn('teacher_profiles', 'trash_retention_days')) {
            Schema::table('teacher_profiles', function (Blueprint $table) {
                $table->dropColumn('trash_retention_days');
            });
        }

        if (Schema::hasTable('course_offerings') && Schema::hasColumn('course_offerings', 'deleted_at')) {
            Schema::table('course_offerings', function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }
    }
};
