<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('user_notifications')) {
            Schema::create('user_notifications', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->string('category', 32)->default('akademik'); // akademik | kegiatan_sekolah | administrasi | penting
                $table->string('title', 180);
                $table->text('message');
                $table->string('action_url', 500)->nullable();
                $table->timestamp('read_at')->nullable();
                $table->timestamps();

                $table->index(['user_id', 'read_at'], 'user_notif_user_read_idx');
                $table->index(['user_id', 'created_at'], 'user_notif_user_created_idx');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('user_notifications');
    }
};
