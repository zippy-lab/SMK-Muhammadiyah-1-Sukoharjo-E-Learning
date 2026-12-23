<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('school_announcements')) {
            Schema::create('school_announcements', function (Blueprint $table) {
                $table->id();
                $table->string('title', 180);
                $table->string('category', 60)->default('Akademik');
                $table->text('content');
                $table->string('attachment_path')->nullable();
                $table->string('attachment_name')->nullable();
                $table->json('target_roles'); // allowed: murid, guru, wali_kelas, wali_murid
                $table->json('target_class_ids')->nullable(); // null = all classes
                $table->boolean('is_pinned')->default(false);
                $table->string('status', 20)->default('published'); // published, scheduled, draft
                $table->timestamp('published_at')->nullable();
                $table->timestamp('expires_at')->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();

                $table->index(['status', 'is_pinned', 'published_at'], 'idx_ann_status_pin_pub');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('school_announcements');
    }
};
