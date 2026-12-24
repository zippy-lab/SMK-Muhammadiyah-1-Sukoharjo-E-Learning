<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class AdminImportValidator
{
    public static function formatRowError(int $lineNo, string $identity, string $message): string
    {
        $id = trim($identity);
        return $id !== '' && $id !== '-'
            ? "Baris {$lineNo} ({$id}): {$message}"
            : "Baris {$lineNo}: {$message}";
    }

    public static function formatMatrixError(string $day, string $periodLabel, int $excelRowNo, string $message): string
    {
        return "{$day}, {$periodLabel} (Baris {$excelRowNo}): {$message}";
    }

    /**
     * Validate account import rows (siswa, guru, wali) against master tables.
     *
     * @param string $role 'siswa'|'guru'|'wali'
     * @param array<int, array<string, mixed>> $rows Normalized associative rows (each with optional 'line')
     * @return array{valid_rows: array, invalid_rows: array, errors: array<int, string>}
     */
    public static function validateAccountRows(string $role, array $rows): array
    {
        $existingUsernames = User::pluck('username')->map(fn ($v) => strtolower(trim((string) $v)))->flip();
        $existingEmails = User::pluck('email')->map(fn ($v) => strtolower(trim((string) $v)))->flip();
        $existingNisns = Schema::hasTable('student_profiles')
            ? DB::table('student_profiles')->whereNotNull('national_student_number')->pluck('national_student_number')->map(fn ($v) => strtolower(trim((string) $v)))->flip()
            : collect();
        $existingNips = Schema::hasTable('teacher_profiles')
            ? DB::table('teacher_profiles')->whereNotNull('employee_number')->pluck('employee_number')->map(fn ($v) => strtolower(trim((string) $v)))->flip()
            : collect();
        $existingTeacherCodes = Schema::hasTable('teacher_profiles')
            ? DB::table('teacher_profiles')->whereNotNull('internal_code')->pluck('internal_code')->map(fn ($v) => strtolower(trim((string) $v)))->flip()
            : collect();

        $classMap = [];
        if (Schema::hasTable('class_groups')) {
            foreach (DB::table('class_groups')->select('id', 'name', 'code')->get() as $cg) {
                $nKey = strtolower(preg_replace('/\s+/', ' ', trim((string) $cg->name)));
                $cKey = strtolower(trim((string) $cg->code));
                if ($nKey !== '') {
                    $classMap[$nKey] = ['id' => (int) $cg->id, 'name' => (string) $cg->name];
                }
                if ($cKey !== '') {
                    $classMap[$cKey] = ['id' => (int) $cg->id, 'name' => (string) $cg->name];
                }
            }
        }

        $studentByNisn = [];
        if ($role === 'wali' && Schema::hasTable('student_profiles')) {
            foreach (DB::table('student_profiles')->select('user_id', 'national_student_number', 'student_number')->get() as $sp) {
                $n1 = strtolower(trim((string) ($sp->national_student_number ?? '')));
                $n2 = strtolower(trim((string) ($sp->student_number ?? '')));
                if ($n1 !== '') $studentByNisn[$n1] = (int) $sp->user_id;
                if ($n2 !== '') $studentByNisn[$n2] = (int) $sp->user_id;
            }
        }

        $seenUsernames = [];
        $seenEmails = [];
        $seenNisns = [];
        $seenNips = [];
        $seenTeacherCodes = [];
        $validRows = [];
        $invalidRows = [];
        $allErrors = [];

        foreach ($rows as $idx => $r) {
            $lineNo = (int) ($r['line'] ?? ($idx + 2));
            $name = trim((string) ($r['name'] ?? ($r['nama_lengkap'] ?? ($r['nama'] ?? ''))));
            $genderRaw = strtoupper(trim((string) ($r['gender'] ?? ($r['jenis_kelamin'] ?? 'L'))));
            $gender = ($genderRaw === 'P' || str_starts_with($genderRaw, 'PEREMPUAN') || $genderRaw === 'WANITA') ? 'P' : 'L';
            $username = strtolower(trim((string) ($r['username'] ?? '')));
            $email = trim((string) ($r['email'] ?? ''));
            if ($email === '' && $username !== '') {
                $email = $username . '@smkmutuharjo.sch.id';
            }
            $emailLower = strtolower($email);
            $password = trim((string) ($r['password'] ?? ($r['password_awal'] ?? 'Mutu12345')));
            $nisn = trim((string) ($r['nisn'] ?? ''));
            $nip = trim((string) ($r['nip'] ?? ''));
            $kodeGuru = strtoupper(trim((string) ($r['kode_guru'] ?? ($r['internal_code'] ?? ''))));
            $jabatan = trim((string) ($r['jabatan'] ?? ''));
            $noHp = trim((string) ($r['no_hp'] ?? ($r['phone'] ?? '')));
            $kelasRaw = trim((string) ($r['kelas'] ?? ''));
            $nisnAnakRaw = trim((string) ($r['nisn_anak'] ?? ''));

            $rowErrors = [];
            if ($name === '') {
                $rowErrors[] = 'Nama lengkap wajib diisi.';
            }
            if ($username === '') {
                $rowErrors[] = 'Username wajib diisi.';
            } elseif ($existingUsernames->has($username) || isset($seenUsernames[$username])) {
                $rowErrors[] = "Username '{$username}' sudah terdaftar atau duplikat.";
            }

            if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $rowErrors[] = "Format email '{$email}' tidak valid.";
            } elseif ($existingEmails->has($emailLower) || isset($seenEmails[$emailLower])) {
                $rowErrors[] = "Email '{$email}' sudah terdaftar atau duplikat.";
            }

            if (strlen($password) < 6) {
                $rowErrors[] = 'Password minimal 6 karakter.';
            }

            $resolvedClassId = null;
            $resolvedClassName = '';
            if ($role === 'siswa') {
                if ($nisn !== '') {
                    $nisnLower = strtolower($nisn);
                    if ($existingNisns->has($nisnLower) || isset($seenNisns[$nisnLower])) {
                        $rowErrors[] = "NISN '{$nisn}' sudah terdaftar atau duplikat.";
                    }
                }
                if ($kelasRaw === '') {
                    $rowErrors[] = 'Kolom kelas wajib diisi dan harus terdaftar di Manajemen Kelas.';
                } else {
                    $kelasKey = strtolower(preg_replace('/\s+/', ' ', $kelasRaw));
                    $matchedClass = $classMap[$kelasKey] ?? null;
                    if (!$matchedClass) {
                        $rowErrors[] = "Kelas '{$kelasRaw}' tidak sesuai dengan daftar kelas di sistem.";
                    } else {
                        $resolvedClassId = $matchedClass['id'];
                        $resolvedClassName = $matchedClass['name'];
                    }
                }
            } elseif ($role === 'guru') {
                if ($nip !== '') {
                    $nipLower = strtolower($nip);
                    if ($existingNips->has($nipLower) || isset($seenNips[$nipLower])) {
                        $rowErrors[] = "NIP '{$nip}' sudah terdaftar atau duplikat.";
                    }
                }
                if ($kodeGuru !== '') {
                    $kgLower = strtolower($kodeGuru);
                    if ($existingTeacherCodes->has($kgLower) || isset($seenTeacherCodes[$kgLower])) {
                        $rowErrors[] = "Kode Guru '{$kodeGuru}' sudah terdaftar atau duplikat.";
                    }
                }
            } elseif ($role === 'wali') {
                if ($nisnAnakRaw !== '') {
                    $childTokens = array_filter(array_map('trim', explode(',', $nisnAnakRaw)));
                    foreach ($childTokens as $cn) {
                        if (!isset($studentByNisn[strtolower($cn)])) {
                            $rowErrors[] = "NISN anak '{$cn}' tidak ditemukan di data siswa.";
                        }
                    }
                }
            }

            if (!empty($rowErrors)) {
                $reason = implode(' ', $rowErrors);
                $invalidRows[] = [
                    'line' => $lineNo,
                    'name' => $name ?: '-',
                    'username' => $username ?: '-',
                    'reason' => $reason,
                ];
                foreach ($rowErrors as $re) {
                    $allErrors[] = self::formatRowError($lineNo, $name ?: $username, $re);
                }
            } else {
                $seenUsernames[$username] = true;
                $seenEmails[$emailLower] = true;
                if ($role === 'siswa' && $nisn !== '') {
                    $seenNisns[strtolower($nisn)] = true;
                }
                if ($role === 'guru' && $nip !== '') {
                    $seenNips[strtolower($nip)] = true;
                }
                if ($role === 'guru' && $kodeGuru !== '') {
                    $seenTeacherCodes[strtolower($kodeGuru)] = true;
                }
                $validRows[] = [
                    'line' => $lineNo,
                    'name' => $name,
                    'gender' => $gender,
                    'username' => $username,
                    'email' => $email,
                    'password' => $password,
                    'nisn' => $nisn,
                    'nip' => $nip,
                    'kode_guru' => $kodeGuru,
                    'jabatan' => $jabatan,
                    'no_hp' => $noHp,
                    'kelas' => $resolvedClassName ?: $kelasRaw,
                    'class_group_id' => $resolvedClassId,
                    'nisn_anak' => $nisnAnakRaw,
                ];
            }
        }

        return [
            'valid_rows' => $validRows,
            'invalid_rows' => $invalidRows,
            'errors' => $allErrors,
        ];
    }

    /**
     * Validate class import rows against grade_levels, concentrations, class_groups, and teachers.
     */
    public static function validateClassRows(array $rows): array
    {
        $grades = DB::table('grade_levels')->get();
        $majors = DB::table('concentrations')->get();
        $existingCodes = DB::table('class_groups')->pluck('code')->map(fn ($c) => strtoupper((string) $c))->flip();

        $teacherIds = DB::table('role_user')
            ->join('roles', 'roles.id', '=', 'role_user.role_id')
            ->whereIn('roles.name', ['Guru', 'Wali Kelas', 'teacher', 'homeroom_teacher', 'guru', 'wali_kelas'])
            ->pluck('role_user.user_id')->unique()->values();
        $teachers = DB::table('users as u')
            ->leftJoin('teacher_profiles as tp', 'tp.user_id', '=', 'u.id')
            ->whereIn('u.id', $teacherIds)
            ->where('u.is_active', 1)
            ->select('u.id', 'u.name', 'u.username', 'tp.internal_code')
            ->get();

        $validRows = [];
        $invalidRows = [];
        $allErrors = [];
        $seenCodes = [];

        foreach ($rows as $idx => $r) {
            $lineNo = (int) ($r['line'] ?? ($idx + 2));
            $name = trim((string) ($r['name'] ?? ($r['nama_kelas'] ?? ($r['kelas'] ?? ''))));
            $tingkatRaw = trim((string) ($r['tingkat'] ?? ($r['grade'] ?? '')));
            $jurusanRaw = trim((string) ($r['jurusan'] ?? ($r['concentration'] ?? '')));
            if (str_contains($jurusanRaw, ' — ')) {
                $jurusanRaw = trim(explode(' — ', $jurusanRaw, 2)[0]);
            }
            $kapasitasRaw = (int) ($r['capacity'] ?? ($r['kapasitas'] ?? 36));
            $capacity = ($kapasitasRaw >= 1 && $kapasitasRaw <= 60) ? $kapasitasRaw : 36;
            $waliRaw = trim((string) ($r['wali_kelas'] ?? ($r['wali'] ?? '')));
            if (strcasecmp($waliRaw, 'Belum diatur') === 0) {
                $waliRaw = '';
            }

            $rowErrors = [];
            if ($name === '') {
                $rowErrors[] = 'Nama kelas wajib diisi.';
            }
            $code = strtoupper(Str::slug($name));
            if ($code !== '' && ($existingCodes->has($code) || isset($seenCodes[$code]))) {
                $rowErrors[] = "Kelas '{$name}' sudah terdaftar atau duplikat.";
            }

            $gradeObj = $grades->first(function ($g) use ($tingkatRaw) {
                $t = strtolower(trim($tingkatRaw));
                return $t !== '' && (strtolower((string) $g->code) === $t || strtolower((string) $g->name) === $t || str_contains(strtolower((string) $g->name), "kelas {$t}"));
            });
            if (!$gradeObj) {
                $rowErrors[] = "Tingkat '{$tingkatRaw}' tidak sesuai dengan daftar tingkat di sistem.";
            }

            $majorObj = $majors->first(function ($m) use ($jurusanRaw) {
                $j = strtolower(trim($jurusanRaw));
                return $j !== '' && (strtolower((string) $m->code) === $j || strtolower((string) $m->name) === $j);
            });
            if (!$majorObj) {
                $rowErrors[] = "Jurusan '{$jurusanRaw}' tidak sesuai dengan daftar jurusan di sistem.";
            }

            $waliObj = null;
            if ($waliRaw !== '') {
                $waliObj = $teachers->first(function ($t) use ($waliRaw) {
                    $w = strtolower(trim($waliRaw));
                    return strtolower((string) ($t->internal_code ?? '')) === $w
                        || strtolower((string) $t->username) === $w
                        || strtolower((string) $t->name) === $w;
                });
                if (!$waliObj) {
                    $rowErrors[] = "Wali kelas '{$waliRaw}' tidak ditemukan di data guru aktif.";
                }
            }

            if (!empty($rowErrors)) {
                $reason = implode(' ', $rowErrors);
                $invalidRows[] = [
                    'line' => $lineNo,
                    'name' => $name ?: '-',
                    'tingkat' => $tingkatRaw ?: '-',
                    'jurusan' => $jurusanRaw ?: '-',
                    'reason' => $reason,
                ];
                foreach ($rowErrors as $re) {
                    $allErrors[] = self::formatRowError($lineNo, $name, $re);
                }
            } else {
                $seenCodes[$code] = true;
                $validRows[] = [
                    'line' => $lineNo,
                    'name' => $name,
                    'code' => $code,
                    'grade_level_id' => (int) $gradeObj->id,
                    'tingkat' => $gradeObj->code,
                    'concentration_id' => (int) $majorObj->id,
                    'jurusan' => $majorObj->code . ' — ' . $majorObj->name,
                    'capacity' => $capacity,
                    'homeroom_teacher_id' => $waliObj ? (int) $waliObj->id : null,
                    'wali_kelas' => $waliObj ? $waliObj->name : 'Belum diatur',
                ];
            }
        }

        return [
            'valid_rows' => $validRows,
            'invalid_rows' => $invalidRows,
            'errors' => $allErrors,
        ];
    }

    /**
     * Validate subject import rows against categories, concentrations, and uniqueness.
     */
    public static function validateSubjectRows(array $rows): array
    {
        $validCategories = ['Umum', 'Kejuruan', 'Ismuba / Muatan Lokal'];
        $validDepts = ['ALL'];
        if (Schema::hasTable('concentrations')) {
            foreach (DB::table('concentrations')->pluck('code') as $c) {
                $validDepts[] = strtoupper(trim((string) $c));
            }
        }

        $seenCodes = [];
        $validRows = [];
        $errors = [];

        foreach ($rows as $idx => $r) {
            $lineNo = $idx + 2;
            $code = strtoupper(trim((string) ($r[0] ?? '')));
            $name = trim((string) ($r[1] ?? ''));
            $catRaw = trim((string) ($r[2] ?? 'Kejuruan'));
            $deptRaw = strtoupper(trim((string) ($r[3] ?? 'ALL'))) ?: 'ALL';

            $rowErrors = [];
            if ($code === '') {
                $rowErrors[] = 'Kode mata pelajaran wajib diisi.';
            } elseif (isset($seenCodes[$code])) {
                $rowErrors[] = "Kode mata pelajaran '{$code}' duplikat di dalam file.";
            }
            if ($name === '') {
                $rowErrors[] = 'Nama mata pelajaran wajib diisi.';
            }
            $matchedCat = null;
            foreach ($validCategories as $vc) {
                if (strcasecmp($vc, $catRaw) === 0) {
                    $matchedCat = $vc;
                    break;
                }
            }
            if (!$matchedCat) {
                $rowErrors[] = "Kategori '{$catRaw}' tidak valid (gunakan: Umum, Kejuruan, atau Ismuba / Muatan Lokal).";
            }
            if (!in_array($deptRaw, $validDepts, true)) {
                $rowErrors[] = "Jurusan '{$deptRaw}' tidak ditemukan di daftar jurusan sistem.";
            }

            if (!empty($rowErrors)) {
                foreach ($rowErrors as $re) {
                    $errors[] = self::formatRowError($lineNo, $name ?: $code, $re);
                }
            } else {
                $seenCodes[$code] = true;
                $validRows[] = [
                    'line' => $lineNo,
                    'code' => $code,
                    'name' => $name,
                    'category' => $matchedCat,
                    'department_code' => $deptRaw,
                ];
            }
        }

        return [
            'valid_rows' => $validRows,
            'errors' => $errors,
        ];
    }

    /**
     * Validate flat 5-column tabular timetable rows:
     * hari, jam_pelajaran, waktu, mata_pelajaran, kode_guru.
     *
     * @param array<int, array<string, mixed>> $rows Each item has 'line', 'hari', 'jam_pelajaran', 'waktu', 'mata_pelajaran', 'kode_guru'
     * @return array{valid_rows: array, errors: array<int, string>}
     */
    public static function validateTabularTimetableRows(array $rows): array
    {
        $validDays = [
            'senin' => 'Senin',
            'selasa' => 'Selasa',
            'rabu' => 'Rabu',
            'kamis' => 'Kamis',
            'jumat' => 'Jumat',
            'sabtu' => 'Sabtu',
        ];

        $subjects = DB::table('subjects')->where('is_active', 1)->get(['id', 'code', 'name']);

        $teacherIds = DB::table('role_user')
            ->join('roles', 'roles.id', '=', 'role_user.role_id')
            ->whereIn('roles.name', ['Guru', 'Wali Kelas', 'teacher', 'homeroom_teacher', 'guru', 'wali_kelas'])
            ->pluck('role_user.user_id')->unique()->values();
        $teachers = DB::table('users as u')
            ->leftJoin('teacher_profiles as tp', 'tp.user_id', '=', 'u.id')
            ->whereIn('u.id', $teacherIds)
            ->where('u.is_active', 1)
            ->select('u.id', 'u.name', 'u.username', 'tp.internal_code')
            ->get();

        $validRows = [];
        $errors = [];

        foreach ($rows as $idx => $r) {
            $lineNo = (int) ($r['line'] ?? ($idx + 2));
            $hariRaw = trim((string) ($r['hari'] ?? ''));
            $jamRaw = trim((string) ($r['jam_pelajaran'] ?? ''));
            $waktuRaw = trim((string) ($r['waktu'] ?? ''));
            $mapelRaw = trim((string) ($r['kode_mapel'] ?? ($r['mata_pelajaran'] ?? '')));
            $kodeGuruRaw = trim((string) ($r['kode_guru'] ?? ''));

            $rowErrors = [];

            $hari = $validDays[strtolower($hariRaw)] ?? null;
            if (!$hari) {
                $rowErrors[] = "Hari '{$hariRaw}' tidak valid (gunakan Senin–Sabtu).";
            }

            if ($jamRaw === '' || !preg_match('/^\d+$/', $jamRaw) || (int) $jamRaw < 1) {
                $rowErrors[] = "Jam pelajaran '{$jamRaw}' harus berupa angka urutan jam yang valid (1, 2, 3, dst.).";
            }
            $periodNo = (int) $jamRaw;

            $startTime = '';
            $endTime = '';
            if (!preg_match('/^\s*(\d{1,2})[:.](\d{2})\s*[-–—]\s*(\d{1,2})[:.](\d{2})\s*$/', $waktuRaw, $tm)) {
                $rowErrors[] = "Format waktu '{$waktuRaw}' tidak valid, gunakan format HH:mm - HH:mm.";
            } else {
                $sh = (int) $tm[1];
                $sm = (int) $tm[2];
                $eh = (int) $tm[3];
                $em = (int) $tm[4];
                if ($sh > 23 || $sm > 59 || $eh > 23 || $em > 59) {
                    $rowErrors[] = "Format waktu '{$waktuRaw}' tidak valid (jam/menit di luar batas).";
                } else {
                    $startTime = sprintf('%02d:%02d', $sh, $sm);
                    $endTime = sprintf('%02d:%02d', $eh, $em);
                    if ($startTime >= $endTime) {
                        $rowErrors[] = "Waktu '{$waktuRaw}' tidak valid (jam mulai harus lebih kecil dari jam selesai).";
                    }
                }
            }

            $subjMatch = $mapelRaw !== ''
                ? $subjects->first(function ($s) use ($mapelRaw) {
                    $code = trim((string) ($s->code ?? ''));
                    $name = trim((string) ($s->name ?? ''));
                    return ($code !== '' && strcasecmp($code, $mapelRaw) === 0)
                        || ($name !== '' && strcasecmp($name, $mapelRaw) === 0);
                })
                : null;
            if ($mapelRaw === '') {
                $rowErrors[] = 'Kolom kode_mapel wajib diisi.';
            } elseif (!$subjMatch) {
                $rowErrors[] = "Kode Mapel '{$mapelRaw}' tidak ditemukan di data mata pelajaran.";
            }

            $tchMatch = null;
            if ($kodeGuruRaw === '') {
                $rowErrors[] = 'Kolom kode_guru wajib diisi.';
            } else {
                $tchMatch = $teachers->first(function ($t) use ($kodeGuruRaw) {
                    $c1 = trim((string) ($t->internal_code ?? ''));
                    $c2 = trim((string) ($t->username ?? ''));
                    return ($c1 !== '' && strcasecmp($c1, $kodeGuruRaw) === 0)
                        || ($c2 !== '' && strcasecmp($c2, $kodeGuruRaw) === 0);
                });
                if (!$tchMatch) {
                    $rowErrors[] = "Kode Guru '{$kodeGuruRaw}' tidak ditemukan di data guru.";
                }
            }

            if (!empty($rowErrors)) {
                foreach ($rowErrors as $re) {
                    $errors[] = "Baris {$lineNo}: {$re}";
                }
            } else {
                $validRows[] = [
                    'line' => $lineNo,
                    'hari' => $hari,
                    'jam_pelajaran' => $periodNo,
                    'start_time' => $startTime,
                    'end_time' => $endTime,
                    'subject_id' => (int) $subjMatch->id,
                    'subject_name' => (string) $subjMatch->name,
                    'teacher_id' => (int) $tchMatch->id,
                    'teacher_name' => (string) $tchMatch->name,
                    'teacher_code' => trim((string) ($tchMatch->internal_code ?: $tchMatch->username)),
                ];
            }
        }

        return [
            'valid_rows' => $validRows,
            'errors' => $errors,
        ];
    }
}
