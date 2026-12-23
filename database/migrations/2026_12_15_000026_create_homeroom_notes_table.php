<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('homeroom_notes')) {
            return;
        }

        Schema::create('homeroom_notes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('class_group_id')->index();
            $table->unsignedBigInteger('student_user_id')->index();
            $table->unsignedBigInteger('teacher_user_id')->index();
            $table->string('category', 60)->default('Pembinaan');
            $table->text('note');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('homeroom_notes');
    }
};
