<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('course_id'); // Identifier pembelajaran, e.g. 'dasar-html', 'dasar-css', dll
            $table->string('nama_siswa');
            $table->string('judul_pembelajaran');
            $table->string('tanggal_mulai');
            $table->string('tanggal_selesai');
            $table->string('kode_sertifikat')->unique();
            $table->timestamps();

            $table->unique(['user_id', 'course_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certificates');
    }
};
