<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('pembelajaran_kelas')) {
            Schema::create('pembelajaran_kelas', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('teacher_course_id')->nullable()->index();
                $table->string('course_client_key', 120)->index();
                $table->string('course_slug', 160)->nullable()->index();
                $table->string('course_title');
                $table->string('class_code', 50)->index();
                $table->string('status', 30)->default('Terbit');
                $table->string('release_mode', 20)->default('schedule'); // schedule | immediate | custom
                $table->timestamp('available_from')->nullable()->index();
                $table->string('schedule_label', 120)->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();

                $table->unique(['course_client_key', 'class_code'], 'uq_pembelajaran_kelas_ctx');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pembelajaran_kelas');
    }
};
