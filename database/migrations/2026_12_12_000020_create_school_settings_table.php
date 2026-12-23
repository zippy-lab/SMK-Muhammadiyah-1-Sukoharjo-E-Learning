<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('school_settings')) {
            Schema::create('school_settings', function (Blueprint $table) {
                $table->id();
                $table->string('key', 100)->unique();
                $table->text('value')->nullable();
                $table->string('group', 40)->default('identity');
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();
            });
        }

        $now = now();
        $defaults = [
            ['key' => 'school_name', 'value' => 'SMK Muhammadiyah 1 Sukoharjo', 'group' => 'identity'],
            ['key' => 'npsn', 'value' => '20310435', 'group' => 'identity'],
            ['key' => 'address', 'value' => 'Jl. Anggrek No.2, Denokan, Jetis, Kec. Sukoharjo, Kabupaten Sukoharjo, Jawa Tengah 57511', 'group' => 'identity'],
            ['key' => 'email', 'value' => 'smkmuh_skh@yahoo.co.id', 'group' => 'identity'],
            ['key' => 'phone', 'value' => '0271-593187', 'group' => 'identity'],
            ['key' => 'principal_name', 'value' => '', 'group' => 'identity'],
            ['key' => 'principal_nip', 'value' => '', 'group' => 'identity'],
            ['key' => 'logo_url', 'value' => '/images/logo-smk-mutuharjo.png', 'group' => 'identity'],
            ['key' => 'academic_year', 'value' => '2026/2027', 'group' => 'calendar'],
            ['key' => 'semester', 'value' => 'Gasal', 'group' => 'calendar'],
            ['key' => 'semester_start_date', 'value' => '2026-08-17', 'group' => 'calendar'],
            ['key' => 'kkm_default', 'value' => '75', 'group' => 'academic'],
            ['key' => 'min_attendance_percent', 'value' => '75', 'group' => 'academic'],
        ];

        foreach ($defaults as $d) {
            DB::table('school_settings')->insertOrIgnore([
                'key' => $d['key'],
                'value' => $d['value'],
                'group' => $d['group'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('school_settings');
    }
};
