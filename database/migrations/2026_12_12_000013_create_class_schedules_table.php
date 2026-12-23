<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('class_schedules')) {
            Schema::create('class_schedules', function (Blueprint $table) {
                $table->id();
                $table->foreignId('class_id')->nullable()->constrained('class_groups')->nullOnDelete();
                $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
                $table->foreignId('teacher_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('day_of_week', 20)->index(); // Senin - Sabtu
                $table->time('start_time');
                $table->time('end_time');
                $table->timestamps();
            });
        }

        $now = now();
        $yearId = Schema::hasTable('academic_years')
            ? (DB::table('academic_years')->where('is_current', 1)->value('id') ?? DB::table('academic_years')->value('id'))
            : null;

        // Ensure Grade Levels X, XI, XII
        if (Schema::hasTable('grade_levels')) {
            $grades = [
                ['code' => 'X', 'name' => 'Kelas X (Sepuluh)', 'sort_order' => 1],
                ['code' => 'XI', 'name' => 'Kelas XI (Sebelas)', 'sort_order' => 2],
                ['code' => 'XII', 'name' => 'Kelas XII (Dua Belas)', 'sort_order' => 3],
            ];
            foreach ($grades as $g) {
                DB::table('grade_levels')->updateOrInsert(
                    ['code' => $g['code']],
                    ['name' => $g['name'], 'sort_order' => $g['sort_order'], 'is_active' => 1, 'updated_at' => $now, 'created_at' => $now]
                );
            }
        }

        // Ensure Programs & Concentrations (RPL, TJKT, TE, TP, TO, TM)
        $concList = [
            ['prog_code' => 'PPLG', 'prog_name' => 'Pengembangan Perangkat Lunak dan GIM', 'code' => 'RPL', 'name' => 'Rekayasa Perangkat Lunak'],
            ['prog_code' => 'TJKT', 'prog_name' => 'Teknik Jaringan Komputer dan Telekomunikasi', 'code' => 'TJKT', 'name' => 'Teknik Komputer & Jaringan'],
            ['prog_code' => 'TE', 'prog_name' => 'Teknik Elektronika', 'code' => 'TE', 'name' => 'Teknik Elektronika Industri'],
            ['prog_code' => 'TP', 'prog_name' => 'Teknik Mesin', 'code' => 'TP', 'name' => 'Teknik Pemesinan'],
            ['prog_code' => 'TO', 'prog_name' => 'Teknik Otomotif', 'code' => 'TO', 'name' => 'Teknik Kendaraan Ringan'],
            ['prog_code' => 'TM', 'prog_name' => 'Teknik Mekatronika', 'code' => 'TM', 'name' => 'Teknik Mekatronika'],
        ];

        $concIds = [];
        if (Schema::hasTable('programs') && Schema::hasTable('concentrations')) {
            foreach ($concList as $c) {
                $progId = DB::table('programs')->where('code', $c['prog_code'])->value('id');
                if (!$progId) {
                    $progId = DB::table('programs')->insertGetId([
                        'code' => $c['prog_code'],
                        'name' => $c['prog_name'],
                        'description' => 'Program Keahlian ' . $c['prog_code'],
                        'is_active' => 1,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
                $cid = DB::table('concentrations')->where('code', $c['code'])->value('id');
                if (!$cid) {
                    $cid = DB::table('concentrations')->insertGetId([
                        'program_id' => $progId,
                        'code' => $c['code'],
                        'name' => $c['name'],
                        'description' => 'Konsentrasi Keahlian ' . $c['code'],
                        'is_active' => 1,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
                $concIds[$c['code']] = $cid;
            }
        }

        // Seed starter Class X groups if only X RPL 1 exists
        if ($yearId && Schema::hasTable('class_groups') && Schema::hasTable('grade_levels')) {
            $gradeX = DB::table('grade_levels')->where('code', 'X')->value('id');
            foreach (['RPL', 'TJKT', 'TE', 'TP', 'TO', 'TM'] as $code) {
                $clsName = "X {$code} 1";
                $clsCode = "X-{$code}-1";
                if (!DB::table('class_groups')->where('code', $clsCode)->exists() && isset($concIds[$code])) {
                    DB::table('class_groups')->insert([
                        'academic_year_id' => $yearId,
                        'grade_level_id' => $gradeX,
                        'concentration_id' => $concIds[$code],
                        'code' => $clsCode,
                        'name' => $clsName,
                        'capacity' => 36,
                        'status' => 'active',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }
        }

        // Seed starter class schedules if empty
        if (Schema::hasTable('class_schedules') && DB::table('class_schedules')->count() === 0 && Schema::hasTable('subjects')) {
            $rplClassId = DB::table('class_groups')->where('code', 'X-RPL-1')->value('id');
            $subjects = DB::table('subjects')->orderBy('id')->get();
            $teacherId = DB::table('role_user')
                ->join('roles', 'roles.id', '=', 'role_user.role_id')
                ->whereIn('roles.name', ['Guru', 'Wali Kelas', 'teacher'])
                ->value('role_user.user_id');

            if ($subjects->count() > 0 && $rplClassId) {
                $s1 = $subjects[0]->id;
                $s2 = $subjects[1]->id ?? $subjects[0]->id;
                DB::table('class_schedules')->insert([
                    ['class_id' => $rplClassId, 'subject_id' => $s1, 'teacher_id' => $teacherId, 'day_of_week' => 'Senin', 'start_time' => '07:30:00', 'end_time' => '10:00:00', 'created_at' => $now, 'updated_at' => $now],
                    ['class_id' => $rplClassId, 'subject_id' => $s2, 'teacher_id' => $teacherId, 'day_of_week' => 'Rabu', 'start_time' => '09:30:00', 'end_time' => '12:00:00', 'created_at' => $now, 'updated_at' => $now],
                    ['class_id' => null, 'subject_id' => $s1, 'teacher_id' => $teacherId, 'day_of_week' => 'Selasa', 'start_time' => '08:00:00', 'end_time' => '10:30:00', 'created_at' => $now, 'updated_at' => $now],
                    ['class_id' => null, 'subject_id' => $s2, 'teacher_id' => $teacherId, 'day_of_week' => 'Kamis', 'start_time' => '07:30:00', 'end_time' => '09:30:00', 'created_at' => $now, 'updated_at' => $now],
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('class_schedules');
    }
};
