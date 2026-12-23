<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('support_tickets')) {
            Schema::create('support_tickets', function (Blueprint $table) {
                $table->id();
                $table->string('ticket_code', 32)->unique();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('reporter_role', 32); // siswa, guru, wali_murid (NO tamu!)
                $table->string('verified_via', 32)->default('session'); // session, nisn, nip, email
                $table->string('category', 100);
                $table->string('subject', 200);
                $table->text('message');
                $table->json('attachments_json')->nullable();
                $table->string('status', 32)->default('Diproses'); // Diproses, Selesai, Diarsipkan
                $table->text('admin_reply')->nullable();
                $table->string('ip_address', 64)->nullable();
                $table->string('user_agent', 500)->nullable();
                $table->boolean('is_spam')->default(false);
                $table->unsignedBigInteger('replied_by')->nullable();
                $table->timestamp('replied_at')->nullable();
                $table->timestamps();

                $table->index(['is_spam', 'status', 'created_at'], 'idx_tickets_spam_status');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('support_tickets');
    }
};
