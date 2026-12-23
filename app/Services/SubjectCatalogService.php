<?php

namespace App\Services;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SubjectCatalogService
{
    public static function parseGradeLevel(?string $text): ?int
    {
        $raw = strtoupper(trim((string) $text));
        if ($raw === '') {
            return null;
        }
        if (preg_match('/\b(XII|12)\b/', $raw)) {
            return 12;
        }
        if (preg_match('/\b(XI|11)\b/', $raw)) {
            return 11;
        }
        if (preg_match('/\b(X|10)\b/', $raw)) {
            return 10;
        }
        return null;
    }

    public static function gradeNumberToRoman(int $grade): string
    {
        return match ($grade) {
            12 => 'XII',
            11 => 'XI',
            default => 'X',
        };
    }

    public function isStudentUser(?Authenticatable $user): bool
    {
        if (!$user) {
            return false;
        }
        $directRole = strtolower(trim((string) ($user->role ?? '')));
        if (in_array($directRole, ['student', 'siswa', 'murid'], true)) {
            return true;
        }
        if (Schema::hasTable('role_user') && Schema::hasTable('roles')) {
            $roleNames = DB::table('role_user')
                ->join('roles', 'roles.id', '=', 'role_user.role_id')
                ->where('role_user.user_id', $user->id)
                ->pluck('roles.name')
                ->map(fn ($n) => strtolower(trim((string) $n)))
                ->all();
            foreach ($roleNames as $rn) {
                if (in_array($rn, ['siswa', 'student', 'murid'], true)) {
                    return true;
                }
            }
        }
        return false;
    }

    /**
     * Ambil konteks jurusan & tingkat kelas siswa yang sedang login.
     */
    public function getStudentAccessContext(?Authenticatable $user): ?array
    {
        if (!$this->isStudentUser($user)) {
            return null;
        }

        if (!Schema::hasTable('student_enrollments') || !Schema::hasTable('class_groups')) {
            return [
                'user_id' => $user->id,
                'grade_level' => 10,
                'grade_roman' => 'X',
                'major_id' => null,
                'major_code' => null,
                'major_name' => null,
                'class_name' => null,
            ];
        }

        $enrollment = DB::table('student_enrollments as se')
            ->join('class_groups as cg', 'cg.id', '=', 'se.class_group_id')
            ->leftJoin('grade_levels as gl', 'gl.id', '=', 'cg.grade_level_id')
            ->leftJoin('concentrations as c', 'c.id', '=', 'cg.concentration_id')
            ->where('se.student_user_id', $user->id)
            ->orderByRaw("CASE WHEN se.status = 'active' THEN 0 ELSE 1 END")
            ->orderByDesc('se.id')
            ->select(
                'cg.id as class_id',
                'cg.name as class_name',
                'cg.concentration_id',
                'gl.code as grade_code',
                'gl.sort_order as grade_sort',
                'c.code as major_code',
                'c.name as major_name'
            )
            ->first();

        if (!$enrollment) {
            return [
                'user_id' => $user->id,
                'grade_level' => 10,
                'grade_roman' => 'X',
                'major_id' => null,
                'major_code' => null,
                'major_name' => null,
                'class_name' => null,
            ];
        }

        $gradeNum = self::parseGradeLevel($enrollment->grade_code ?: $enrollment->class_name)
            ?? match ((int) ($enrollment->grade_sort ?? 1)) {
                3 => 12,
                2 => 11,
                default => 10,
            };

        return [
            'user_id' => $user->id,
            'class_id' => (int) $enrollment->class_id,
            'class_name' => $enrollment->class_name,
            'grade_level' => $gradeNum,
            'grade_roman' => self::gradeNumberToRoman($gradeNum),
            'major_id' => $enrollment->concentration_id ? (int) $enrollment->concentration_id : null,
            'major_code' => $enrollment->major_code ? strtoupper(trim((string) $enrollment->major_code)) : null,
            'major_name' => $enrollment->major_name ?: $enrollment->major_code,
        ];
    }

    /**
     * Evaluasi 2 syarat akses siswa:
     * 1) Jurusan sesuai ATAU kategori Umum
     * 2) Tingkat kelas kumulatif (item.grade_level <= student.grade_level)
     */
    public function evaluateAccess(array $item, ?Authenticatable $user, ?array $studentCtx = null): array
    {
        if (!$user) {
            return [
                'can_access' => false,
                'access_state' => 'guest',
                'is_review' => false,
                'lock_label' => null,
                'lock_tooltip' => null,
            ];
        }

        if (!$this->isStudentUser($user)) {
            return [
                'can_access' => true,
                'access_state' => 'staff',
                'is_review' => false,
                'lock_label' => null,
                'lock_tooltip' => null,
            ];
        }

        $ctx = $studentCtx ?? $this->getStudentAccessContext($user);
        $isGeneral = (bool) ($item['is_general'] ?? false);
        $itemMajorId = isset($item['major_id']) ? (int) $item['major_id'] : null;
        $itemMajorCode = strtoupper(trim((string) ($item['major_code'] ?? '')));
        $itemMajorName = trim((string) ($item['major_name'] ?? $itemMajorCode ?: 'Jurusan Tertentu'));
        $itemGrade = (int) ($item['grade_level'] ?? 10);
        $itemGradeRoman = self::gradeNumberToRoman($itemGrade);

        $studentMajorId = $ctx['major_id'] ?? null;
        $studentMajorCode = strtoupper(trim((string) ($ctx['major_code'] ?? '')));
        $studentGrade = (int) ($ctx['grade_level'] ?? 10);

        $majorMatches = $isGeneral
            || ($itemMajorId !== null && $studentMajorId !== null && $itemMajorId === $studentMajorId)
            || ($itemMajorCode !== '' && $studentMajorCode !== '' && strcasecmp($itemMajorCode, $studentMajorCode) === 0);

        if (!$majorMatches) {
            $badge = $itemMajorCode !== '' ? $itemMajorCode : $itemMajorName;
            return [
                'can_access' => false,
                'access_state' => 'locked_major',
                'is_review' => false,
                'lock_label' => "Khusus {$badge}",
                'lock_tooltip' => "Akses terkunci. Mata pelajaran ini khusus untuk jurusan {$itemMajorName}.",
            ];
        }

        if ($itemGrade > $studentGrade) {
            return [
                'can_access' => false,
                'access_state' => 'locked_grade',
                'is_review' => false,
                'lock_label' => "Khusus Kelas {$itemGradeRoman}",
                'lock_tooltip' => "Materi ini baru terbuka saat kamu berada di kelas {$itemGradeRoman}.",
            ];
        }

        return [
            'can_access' => true,
            'access_state' => 'allowed',
            'is_review' => $itemGrade < $studentGrade,
            'lock_label' => null,
            'lock_tooltip' => null,
        ];
    }

    /**
     * Bangun katalog Mata Pelajaran dinamis dari database untuk Landing Page.
     */
    public function buildPublicCatalog(?Authenticatable $user = null): array
    {
        $studentCtx = $this->getStudentAccessContext($user);
        $now = Carbon::now(config('app.timezone', 'Asia/Jakarta'));

        $concentrations = Schema::hasTable('concentrations')
            ? DB::table('concentrations')->where('is_active', 1)->orderBy('id')->get()
            : collect();
        $concByCode = [];
        $concById = [];
        foreach ($concentrations as $c) {
            $code = strtoupper(trim((string) $c->code));
            $concByCode[$code] = $c;
            $concById[(int) $c->id] = $c;
        }

        // Ambil slot jadwal per subject untuk tahu guru pengampu + kelas + jurusan + tingkat
        $schedulesBySubject = collect();
        if (Schema::hasTable('class_schedules') && Schema::hasTable('class_groups')) {
            $schedulesBySubject = DB::table('class_schedules as cs')
                ->join('class_groups as cg', 'cg.id', '=', 'cs.class_id')
                ->leftJoin('grade_levels as gl', 'gl.id', '=', 'cg.grade_level_id')
                ->leftJoin('concentrations as c', 'c.id', '=', 'cg.concentration_id')
                ->leftJoin('users as u', 'u.id', '=', 'cs.teacher_id')
                ->select(
                    'cs.subject_id',
                    'cg.id as class_id',
                    'cg.name as class_name',
                    'cg.concentration_id',
                    'gl.code as grade_code',
                    'gl.sort_order as grade_sort',
                    'c.code as major_code',
                    'c.name as major_name',
                    'u.id as teacher_id',
                    'u.name as teacher_name'
                )
                ->get()
                ->groupBy('subject_id');
        }

        // Ambil semua pembelajaran terbit (teacher_courses)
        $publishedCourses = collect();
        if (Schema::hasTable('teacher_courses')) {
            $publishedCourses = DB::table('teacher_courses as tc')
                ->leftJoin('users as u', 'u.id', '=', 'tc.teacher_user_id')
                ->whereNull('tc.deleted_at')
                ->where('tc.status', 'Terbit')
                ->select('tc.*', 'u.name as teacher_name')
                ->orderByDesc('tc.updated_at')
                ->get();
        }

        // Ambil jadwal rilis (pembelajaran_kelas) agar materi terjadwal di masa depan belum dihitung terbit
        $releasesByCourseId = collect();
        if (Schema::hasTable('pembelajaran_kelas')) {
            $releasesByCourseId = DB::table('pembelajaran_kelas')
                ->where('status', 'Terbit')
                ->get()
                ->groupBy('teacher_course_id');
        }

        // Ambil kuis aktif dari tabel quizzes
        $quizzesList = Schema::hasTable('quizzes')
            ? DB::table('quizzes')->get()
            : collect();

        $catalogItems = [];
        $matchedCourseIds = [];

        // 1. Proses setiap mata pelajaran aktif di tabel `subjects`
        $subjects = Schema::hasTable('subjects')
            ? DB::table('subjects')->where('is_active', 1)->orderByDesc('updated_at')->get()
            : collect();

        foreach ($subjects as $sub) {
            $subScheds = $schedulesBySubject->get($sub->id, collect());
            $deptCode = strtoupper(trim((string) ($sub->department_code ?: 'ALL')));
            $catRaw = trim((string) ($sub->category ?: 'Umum'));
            $isGeneral = ($deptCode === 'ALL' || strcasecmp($catRaw, 'Umum') === 0 || stripos($catRaw, 'Ismuba') !== false);

            $majorObj = (!$isGeneral && isset($concByCode[$deptCode])) ? $concByCode[$deptCode] : null;
            if (!$majorObj && !$isGeneral && $subScheds->isNotEmpty()) {
                $firstWithConc = $subScheds->first(fn ($s) => !empty($s->concentration_id));
                if ($firstWithConc && isset($concById[(int) $firstWithConc->concentration_id])) {
                    $majorObj = $concById[(int) $firstWithConc->concentration_id];
                }
            }

            // Tentukan tingkat kelas (10, 11, 12)
            $gradeLevel = isset($sub->grade_level) && $sub->grade_level
                ? (self::parseGradeLevel((string) $sub->grade_level) ?? (int) $sub->grade_level)
                : self::parseGradeLevel($sub->name);
            if (!$gradeLevel && $subScheds->isNotEmpty()) {
                $grades = $subScheds->map(fn ($s) => self::parseGradeLevel($s->grade_code ?: $s->class_name))->filter();
                if ($grades->isNotEmpty()) {
                    $gradeLevel = (int) $grades->min();
                }
            }
            $gradeLevel = $gradeLevel ?: 10;

            // Kumpulkan nama guru pengampu
            $teacherNames = $subScheds->pluck('teacher_name')->filter()->unique()->values()->all();

            // Cocokkan teacher_courses terbit ke mata pelajaran ini (berdasarkan judul/kode/guru)
            $materiCount = 0;
            $quizCount = 0;
            $latestUpdatedAt = $sub->updated_at ? Carbon::parse($sub->updated_at) : $now->copy()->subDays(30);
            $primarySlug = Str::slug($sub->name);

            foreach ($publishedCourses as $tc) {
                $tcTitle = strtolower(trim((string) $tc->judul));
                $subNameLow = strtolower(trim((string) $sub->name));
                $subCodeLow = strtolower(trim((string) $sub->code));
                $tcTarget = strtoupper(trim((string) $tc->kelas_target));
                $tcMajorCode = $this->extractMajorCodeFromTarget($tcTarget, array_keys($concByCode));

                $matchesName = $subNameLow !== '' && (str_contains($tcTitle, $subNameLow) || ($subCodeLow !== '' && str_contains($tcTitle, $subCodeLow)));
                $matchesTeacherClass = false;
                if (!$matchesName && $subScheds->isNotEmpty()) {
                    $matchesTeacherClass = $subScheds->contains(function ($s) use ($tc, $tcTarget) {
                        return (int) $s->teacher_id === (int) $tc->teacher_user_id
                            && ($tcTarget === '' || strtoupper(trim((string) $s->class_name)) === $tcTarget);
                    });
                }

                if ($matchesName || $matchesTeacherClass) {
                    if (!$this->isCourseReleased($tc->id, $releasesByCourseId, $now)) {
                        continue;
                    }
                    $matchedCourseIds[$tc->id] = true;
                    $counts = $this->countCourseItems($tc->modules_json);
                    $materiCount += $counts['materi'];
                    $quizCount += $counts['kuis'];
                    if (!empty($tc->teacher_name) && !in_array($tc->teacher_name, $teacherNames, true)) {
                        $teacherNames[] = $tc->teacher_name;
                    }
                    $tcUpdated = $tc->updated_at ? Carbon::parse($tc->updated_at) : null;
                    if ($tcUpdated && $tcUpdated->gt($latestUpdatedAt)) {
                        $latestUpdatedAt = $tcUpdated;
                    }
                    $primarySlug = Str::slug($tc->judul) ?: $primarySlug;
                }
            }

            // Tambahkan kuis dari tabel `quizzes` yang cocok dengan slug/judul mapel
            $extraQuizzes = $quizzesList->filter(function ($q) use ($primarySlug, $sub) {
                $qs = strtolower(trim((string) ($q->course_slug ?? '')));
                $qt = strtolower(trim((string) ($q->course_title ?? '')));
                $sn = strtolower(trim((string) $sub->name));
                return $qs === $primarySlug || ($sn !== '' && str_contains($qt, $sn));
            })->count();
            $quizCount = max($quizCount, $extraQuizzes);

            $majorCode = $isGeneral ? 'Umum' : ($majorObj->code ?? $deptCode);
            $majorName = $isGeneral ? 'Umum' : ($majorObj->name ?? $majorCode);
            $gradeRoman = self::gradeNumberToRoman($gradeLevel);

            $item = [
                'id' => 'sub-' . $sub->id,
                'subject_id' => (int) $sub->id,
                'slug' => $primarySlug,
                'title' => $sub->name,
                'code' => $sub->code,
                'category' => $isGeneral ? 'Umum' : $majorCode,
                'category_label' => $isGeneral ? 'Umum' : "{$majorCode} • Kelas {$gradeRoman}",
                'is_general' => $isGeneral,
                'major_id' => $majorObj ? (int) $majorObj->id : null,
                'major_code' => $majorCode,
                'major_name' => $majorName,
                'grade_level' => $gradeLevel,
                'grade_roman' => $gradeRoman,
                'teacher' => count($teacherNames) > 0 ? ('Pengampu: ' . implode(', ', $teacherNames)) : 'Pengampu: Tim Guru SMK Mutuharjo',
                'materials_count' => $materiCount,
                'quizzes_count' => $quizCount,
                'stats' => "{$materiCount} Materi · {$quizCount} Kuis",
                'color' => $this->badgeColorForCategory($isGeneral ? 'Umum' : $majorCode),
                'updated_at_ts' => $latestUpdatedAt->timestamp,
                'is_new' => ($materiCount + $quizCount) > 0 && $latestUpdatedAt->gt($now->copy()->subDays(7)),
                'action_url' => '/siswa/belajar/' . $primarySlug,
            ];
            $item['access'] = $this->evaluateAccess($item, $user, $studentCtx);
            $catalogItems[] = $item;
        }

        // 2. Sertakan teacher_courses terbit yang belum tergabung ke mapel mana pun
        foreach ($publishedCourses as $tc) {
            if (isset($matchedCourseIds[$tc->id])) {
                continue;
            }
            if (!$this->isCourseReleased($tc->id, $releasesByCourseId, $now)) {
                continue;
            }
            $tcTarget = strtoupper(trim((string) $tc->kelas_target));
            $tcMajorCode = $this->extractMajorCodeFromTarget($tcTarget, array_keys($concByCode));
            $majorObj = ($tcMajorCode && isset($concByCode[$tcMajorCode])) ? $concByCode[$tcMajorCode] : null;
            $isGeneral = !$majorObj;
            $gradeLevel = self::parseGradeLevel($tcTarget ?: $tc->judul) ?? 10;
            $gradeRoman = self::gradeNumberToRoman($gradeLevel);
            $counts = $this->countCourseItems($tc->modules_json);
            $slug = Str::slug($tc->judul) ?: ('course-' . $tc->id);
            $extraQuizzes = $quizzesList->where('course_slug', $slug)->count();
            $quizCount = max($counts['kuis'], $extraQuizzes);
            $updated = $tc->updated_at ? Carbon::parse($tc->updated_at) : $now;

            $majorCode = $isGeneral ? 'Umum' : $majorObj->code;
            $majorName = $isGeneral ? 'Umum' : $majorObj->name;

            $item = [
                'id' => 'tc-' . $tc->id,
                'teacher_course_id' => (int) $tc->id,
                'slug' => $slug,
                'title' => $tc->judul,
                'code' => 'MODUL',
                'category' => $isGeneral ? 'Umum' : $majorCode,
                'category_label' => $isGeneral ? "Umum • Kelas {$gradeRoman}" : "{$majorCode} • Kelas {$gradeRoman}",
                'is_general' => $isGeneral,
                'major_id' => $majorObj ? (int) $majorObj->id : null,
                'major_code' => $majorCode,
                'major_name' => $majorName,
                'grade_level' => $gradeLevel,
                'grade_roman' => $gradeRoman,
                'teacher' => 'Pengampu: ' . ($tc->teacher_name ?: 'Guru SMK Mutuharjo'),
                'materials_count' => $counts['materi'],
                'quizzes_count' => $quizCount,
                'stats' => "{$counts['materi']} Materi · {$quizCount} Kuis",
                'color' => $this->badgeColorForCategory($isGeneral ? 'Umum' : $majorCode),
                'updated_at_ts' => $updated->timestamp,
                'is_new' => $updated->gt($now->copy()->subDays(7)),
                'action_url' => '/siswa/belajar/' . $slug,
            ];
            $item['access'] = $this->evaluateAccess($item, $user, $studentCtx);
            $catalogItems[] = $item;
        }

        // Urutkan terbaru dulu (mapel/pembelajaran dengan konten & update terbaru tampil di atas)
        usort($catalogItems, function ($a, $b) {
            $aHasContent = ($a['materials_count'] + $a['quizzes_count']) > 0 ? 1 : 0;
            $bHasContent = ($b['materials_count'] + $b['quizzes_count']) > 0 ? 1 : 0;
            if ($aHasContent !== $bHasContent) {
                return $bHasContent <=> $aHasContent;
            }
            return ($b['updated_at_ts'] ?? 0) <=> ($a['updated_at_ts'] ?? 0);
        });

        $categories = array_values(array_unique(array_merge(
            ['Semua', 'Umum'],
            $concentrations->pluck('code')->map(fn ($c) => strtoupper(trim((string) $c)))->all()
        )));

        return [
            'courses' => $catalogItems,
            'categories' => $categories,
            'student' => $studentCtx,
        ];
    }

    /**
     * Validasi sisi server saat siswa membuka ruang belajar (/siswa/belajar/{modul} atau /siswa/kelas/{id}).
     * Mengembalikan null jika diizinkan, atau array ['code' => 403, 'message' => '...'] jika ditolak.
     */
    public function validateStudentRoomAccess(Authenticatable $user, string $slugOrId): ?array
    {
        $studentCtx = $this->getStudentAccessContext($user);
        if (!$studentCtx) {
            return null; // bukan siswa
        }

        $catalog = $this->buildPublicCatalog($user);
        $needle = strtolower(trim($slugOrId));

        foreach ($catalog['courses'] as $item) {
            $matchSlug = strtolower((string) ($item['slug'] ?? '')) === $needle;
            $matchSubId = isset($item['subject_id']) && (string) $item['subject_id'] === $needle;
            $matchTcId = isset($item['teacher_course_id']) && (string) $item['teacher_course_id'] === $needle;
            if ($matchSlug || $matchSubId || $matchTcId) {
                if (!($item['access']['can_access'] ?? false)) {
                    return [
                        'code' => 403,
                        'message' => $item['access']['lock_tooltip'] ?? 'Akses terkunci untuk jurusan atau tingkat kelas Anda.',
                    ];
                }
                return null;
            }
        }

        return null;
    }

    private function isCourseReleased(int $courseId, $releasesByCourseId, Carbon $now): bool
    {
        $releases = $releasesByCourseId->get($courseId, collect());
        if ($releases->isEmpty()) {
            return true;
        }
        return $releases->contains(function ($r) use ($now) {
            if (empty($r->available_from)) {
                return true;
            }
            return Carbon::parse($r->available_from)->lte($now);
        });
    }

    private function countCourseItems(?string $modulesJson): array
    {
        $materi = 0;
        $kuis = 0;
        $decoded = $modulesJson ? json_decode($modulesJson, true) : null;
        if (!is_array($decoded)) {
            return ['materi' => 0, 'kuis' => 0];
        }
        foreach ($decoded as $mod) {
            foreach (($mod['lessons'] ?? []) as $les) {
                if (!empty($les['isHidden'])) {
                    continue;
                }
                $type = strtolower(trim((string) ($les['type'] ?? 'materi')));
                if ($type === 'kuis' || $type === 'quiz') {
                    $kuis++;
                } else {
                    $materi++;
                }
            }
        }
        return ['materi' => $materi, 'kuis' => $kuis];
    }

    private function extractMajorCodeFromTarget(string $target, array $knownCodes): ?string
    {
        foreach ($knownCodes as $code) {
            if ($code !== '' && preg_match('/\b' . preg_quote($code, '/') . '\b/i', $target)) {
                return strtoupper($code);
            }
        }
        return null;
    }

    private function badgeColorForCategory(string $cat): string
    {
        return match (strtoupper($cat)) {
            'RPL', 'PPLG' => 'bg-blue-50 text-blue-700',
            'TJKT', 'TKJ' => 'bg-purple-50 text-purple-700',
            'TE', 'TEI' => 'bg-emerald-50 text-emerald-700',
            'TO', 'TKR' => 'bg-amber-50 text-amber-700',
            'TP' => 'bg-rose-50 text-rose-700',
            'TM' => 'bg-indigo-50 text-indigo-700',
            default => 'bg-slate-100 text-slate-700',
        };
    }
}
