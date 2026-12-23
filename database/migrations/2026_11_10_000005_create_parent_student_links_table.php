<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parent_student_links', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('student_user_id')->constrained('users')->cascadeOnDelete();
            $table->string('relationship_label')->default('Orang Tua'); // Ayah, Ibu, Wali, Orang Tua
            $table->string('verification_status')->default('pending'); // pending, approved, rejected, revoked
            $table->timestamp('requested_at')->useCurrent();
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('revoked_at')->nullable();
            $table->text('verification_note')->nullable();
            $table->timestamps();

            $table->unique(['parent_user_id', 'student_user_id'], 'uq_parent_student');
            $table->index(['student_user_id', 'verification_status'], 'idx_psl_student_status');
            $table->index(['parent_user_id', 'verification_status'], 'idx_psl_parent_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parent_student_links');
    }
};

