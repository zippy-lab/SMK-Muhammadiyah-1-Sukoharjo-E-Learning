<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('assignment_submissions')) {
            Schema::create('assignment_submissions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('assignment_id')->constrained('assignments')->cascadeOnDelete();
                $table->foreignId('student_user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('student_name')->default('Siswa');
                $table->string('class_name')->default('X RPL 1');
                $table->string('status', 20)->default('draft'); // draft | submitted | approved | rejected
                $table->text('gdrive_link')->nullable();
                $table->text('student_note')->nullable();
                $table->text('teacher_feedback')->nullable();
                $table->unsignedTinyInteger('score')->nullable();
                $table->timestamp('submitted_at')->nullable();
                $table->timestamp('reviewed_at')->nullable();
                $table->timestamps();

                $table->unique(['assignment_id', 'student_user_id'], 'assign_sub_unique');
            });
        }

        if (!Schema::hasTable('assignment_submission_files')) {
            Schema::create('assignment_submission_files', function (Blueprint $table) {
                $table->id();
                $table->foreignId('assignment_submission_id')
                    ->constrained('assignment_submissions')
                    ->cascadeOnDelete();
                $table->string('file_path');
                $table->string('original_name');
                $table->unsignedBigInteger('file_size')->default(0);
                $table->string('mime_type', 120)->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('assignment_submission_files');
        Schema::dropIfExists('assignment_submissions');
    }
};
