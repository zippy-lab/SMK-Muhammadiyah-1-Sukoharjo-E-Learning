<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use ZipArchive;

class TeacherGradeRecapController extends Controller
{
    public static function getTeacherGradeRecapData(?int $teacherUserId): array
    {
        $kkm = 75;
        $semesterName = Schema::hasTable('school_settings')
            ? (DB::table('school_settings')->where('key', 'active_semester')->value('value') ?? 'Genap')
            : 'Genap';
        $semesterLabel = 'Aktif ' . $semesterName;

        if (!$teacherUserId || !Schema::hasTable('class_groups')) {
            return ['kkm' => $kkm, 'cards' => []];
        }

        // 1. Ambil pasangan Kelas + Mapel yang diajar guru dari class_schedules
        $pairs = collect();
        if (Schema::hasTable('class_schedules') && Schema::hasTable('subjects')) {
            $pairs = DB::table('class_schedules as cs')
                ->join('class_groups as cg', 'cg.id', '=', 'cs.class_id')
                ->join('subjects as s', 's.id', '=', 'cs.subject_id')
                ->leftJoin('concentrations as con', 'con.id', '=', 'cg.concentration_id')
                ->where('cs.teacher_id', $teacherUserId)
                ->select(
                    'cg.id as class_id',
                    'cg.name as class_name',
                    'con.name as major_name',
                    's.id as subject_id',
                    's.name as subject_name'
                )
                ->distinct()
                ->orderBy('cg.name')
                ->orderBy('s.name')
                ->get();
        }

        // Fallback: jika belum ada di class_schedules, cek kelas yang punya pembelajaran oleh guru ini
        if ($pairs->isEmpty() && Schema::hasTable('teacher_courses')) {
            $courses = DB::table('teacher_courses')
                ->where('teacher_user_id', $teacherUserId)
                ->whereNull('deleted_at')
                ->get(['id', 'title', 'target_classes_json']);
            $allClasses = DB::table('class_groups as cg')
                ->leftJoin('concentrations as con', 'con.id', '=', 'cg.concentration_id')
                ->select('cg.id as class_id', 'cg.name as class_name', 'con.name as major_name')
                ->get()
                ->keyBy('class_name');

            foreach ($courses as $c) {
                $targets = json_decode((string) ($c->target_classes_json ?? '[]'), true);
                if (!is_array($targets) || empty($targets)) continue;
                foreach ($targets as $clsName) {
                    $cls = $allClasses->get($clsName);
                    if (!$cls) continue;
                    $pairs->push((object) [
                        'class_id' => $cls->class_id,
                        'class_name' => $cls->class_name,
                        'major_name' => $cls->major_name,
                        'subject_id' => 0,
                        'subject_name' => $c->title ?: 'Mata Pelajaran',
                    ]);
                }
            }
            $pairs = $pairs->unique(fn ($p) => $p->class_id . '-' . $p->subject_name)->values();
        }

        if ($pairs->isEmpty()) {
            return ['kkm' => $kkm, 'cards' => []];
        }

        $classIds = $pairs->pluck('class_id')->unique()->values()->all();
        $enrollments = Schema::hasTable('student_enrollments')
            ? DB::table('student_enrollments as se')
                ->join('users as u', 'u.id', '=', 'se.student_user_id')
                ->leftJoin('student_profiles as sp', 'sp.user_id', '=', 'u.id')
                ->whereIn('se.class_group_id', $classIds)
                ->where('se.status', 'active')
                ->whereNull('u.deleted_at')
                ->select(
                    'se.class_group_id',
                    'u.id as student_user_id',
                    'u.name',
                    'sp.national_student_number as nisn',
                    'sp.student_number as nis'
                )
                ->orderBy('u.name')
                ->get()
                ->groupBy('class_group_id')
            : collect();

        $allAssignments = Schema::hasTable('assignments')
            ? DB::table('assignments')->where('created_by', $teacherUserId)->orderBy('id')->get()
            : collect();

        $subsMap = [];
        if (Schema::hasTable('assignment_submissions')) {
            foreach (DB::table('assignment_submissions')->whereNotNull('score')->get() as $s) {
                $subsMap[(int) $s->assignment_id][(int) $s->student_user_id] = (int) $s->score;
            }
        }
        if (Schema::hasTable('submissions')) {
            foreach (DB::table('submissions')->whereNotNull('score')->get() as $s) {
                if (!isset($subsMap[(int) $s->assignment_id][(int) $s->student_user_id])) {
                    $subsMap[(int) $s->assignment_id][(int) $s->student_user_id] = (int) $s->score;
                }
            }
        }

        $allQuizAttempts = Schema::hasTable('quiz_attempts')
            ? DB::table('quiz_attempts')->orderBy('id')->get()
            : collect();

        $teacherCourses = Schema::hasTable('teacher_courses')
            ? DB::table('teacher_courses')
                ->where('teacher_user_id', $teacherUserId)
                ->whereNull('deleted_at')
                ->get()
            : collect();

        $pembelajaranKelas = Schema::hasTable('pembelajaran_kelas')
            ? DB::table('pembelajaran_kelas')->get()
            : collect();

        $teacherQuizzes = Schema::hasTable('quizzes')
            ? DB::table('quizzes')->where('created_by', $teacherUserId)->get()
            : collect();

        $cards = [];
        foreach ($pairs as $p) {
            $classSubjectId = $p->class_id . '-' . ($p->subject_id ?: Str::slug($p->subject_name));
            $className = $p->class_name;
            $normClass = strtoupper(preg_replace('/\s+/', '', (string) $className));
            $subjectNameLower = mb_strtolower(trim((string) $p->subject_name));
            $subjectSlug = Str::slug((string) $p->subject_name);
            $subjectsInSameClassCount = $pairs->where('class_id', $p->class_id)->count();
            $students = ($enrollments->get($p->class_id) ?? collect())->values();

            // Build allowed course slugs & titles strictly for this subject & teacher
            $allowedSlugs = array_filter([$subjectSlug]);
            $allowedTitles = array_filter([$subjectNameLower]);

            foreach ($teacherCourses as $tc) {
                $tcTargetNorm = strtoupper(preg_replace('/\s+/', '', (string) ($tc->kelas_target ?? '')));
                $matchesClass = $tcTargetNorm === '' || str_contains($tcTargetNorm, $normClass);
                if (!$matchesClass) {
                    continue;
                }
                $tcTitleLower = mb_strtolower(trim((string) ($tc->judul ?? '')));
                if ($subjectsInSameClassCount === 1 || ($subjectNameLower !== '' && str_contains($tcTitleLower, $subjectNameLower))) {
                    if ($tcTitleLower !== '') {
                        $allowedTitles[] = $tcTitleLower;
                        $allowedSlugs[] = Str::slug($tcTitleLower);
                    }
                    foreach ($pembelajaranKelas as $pk) {
                        if ((int) ($pk->teacher_course_id ?? 0) === (int) $tc->id || (!empty($tc->client_key) && (string) ($pk->course_client_key ?? '') === (string) $tc->client_key)) {
                            if (!empty($pk->course_slug)) {
                                $allowedSlugs[] = Str::slug((string) $pk->course_slug);
                            }
                            if (!empty($pk->course_title)) {
                                $allowedTitles[] = mb_strtolower(trim((string) $pk->course_title));
                            }
                        }
                    }
                }
            }

            foreach ($pembelajaranKelas as $pk) {
                if ((int) ($pk->created_by ?? 0) !== $teacherUserId) {
                    continue;
                }
                $pkClassNorm = strtoupper(preg_replace('/\s+/', '', (string) ($pk->class_code ?? '')));
                if ($pkClassNorm !== '' && $pkClassNorm !== $normClass) {
                    continue;
                }
                $pkSlug = Str::slug((string) ($pk->course_slug ?? ''));
                $pkTitleLower = mb_strtolower(trim((string) ($pk->course_title ?? '')));
                if ($subjectsInSameClassCount === 1 || $pkSlug === $subjectSlug || ($subjectNameLower !== '' && str_contains($pkTitleLower, $subjectNameLower))) {
                    if ($pkSlug !== '') {
                        $allowedSlugs[] = $pkSlug;
                    }
                    if ($pkTitleLower !== '') {
                        $allowedTitles[] = $pkTitleLower;
                    }
                }
            }

            foreach ($teacherQuizzes as $tq) {
                $tqSlug = Str::slug((string) ($tq->course_slug ?? ''));
                $tqTitleLower = mb_strtolower(trim((string) ($tq->course_title ?? '')));
                if ($subjectsInSameClassCount === 1 || in_array($tqSlug, $allowedSlugs, true) || ($subjectNameLower !== '' && str_contains($tqTitleLower, $subjectNameLower))) {
                    if ($tqSlug !== '') {
                        $allowedSlugs[] = $tqSlug;
                    }
                    if ($tqTitleLower !== '') {
                        $allowedTitles[] = $tqTitleLower;
                    }
                }
            }

            $allowedSlugs = array_values(array_unique(array_filter($allowedSlugs)));
            $allowedTitles = array_values(array_unique(array_filter($allowedTitles)));

            // Filter assignments for this class and subject
            $classTasks = $allAssignments->filter(function ($a) use ($className, $subjectsInSameClassCount, $allowedSlugs) {
                $targets = array_filter(array_map('trim', explode(',', (string) ($a->class_names ?? ''))));
                $classMatch = empty($targets) || in_array($className, $targets, true);
                if (!$classMatch) {
                    return false;
                }
                if ($subjectsInSameClassCount > 1 && !empty($a->course_slug)) {
                    return in_array(Str::slug((string) $a->course_slug), $allowedSlugs, true);
                }
                return true;
            })->values();

            // Filter quiz attempts strictly for this class AND this subject/course
            $classAttempts = $allQuizAttempts->filter(function ($qa) use ($className, $normClass, $allowedSlugs, $allowedTitles, $subjectNameLower) {
                $qaClass = trim((string) ($qa->class_name ?? ''));
                $qaClassNorm = strtoupper(preg_replace('/\s+/', '', $qaClass));
                if ($qaClass !== trim((string) $className) && $qaClassNorm !== $normClass) {
                    return false;
                }
                $qaSlug = Str::slug((string) ($qa->course_slug ?? ''));
                $qaTitleLower = mb_strtolower(trim((string) ($qa->course_title ?? '')));
                if ($qaSlug !== '' && in_array($qaSlug, $allowedSlugs, true)) {
                    return true;
                }
                if ($qaTitleLower !== '' && in_array($qaTitleLower, $allowedTitles, true)) {
                    return true;
                }
                if ($subjectNameLower !== '' && $qaTitleLower !== '' && str_contains($qaTitleLower, $subjectNameLower)) {
                    return true;
                }
                return false;
            });

            // Build unique quiz columns (K1..Kn)
            $quizzes = $classAttempts->groupBy(function ($qa) {
                return ($qa->quiz_lesson_id ?: Str::slug((string) $qa->quiz_title)) . '__' . $qa->quiz_title;
            })->map(function ($group, $key) {
                $first = $group->first();
                return [
                    'key' => $key,
                    'title' => $first->quiz_title ?: 'Kuis',
                    'is_final_exam' => (bool) ($first->is_final_exam ?? false),
                ];
            })->values();

            $taskCols = $classTasks->values()->map(fn ($t, $i) => [
                'id' => (int) $t->id,
                'code' => 'T' . ($i + 1),
                'title' => $t->title ?: ('Tugas ' . ($i + 1)),
            ])->all();

            $quizCols = $quizzes->values()->map(fn ($q, $i) => [
                'key' => $q['key'],
                'code' => 'K' . ($i + 1),
                'title' => $q['title'],
            ])->all();

            $studentRows = [];
            $finalScores = [];
            $passedCount = 0;

            foreach ($students as $idx => $st) {
                $sid = (int) $st->student_user_id;
                $taskScores = [];
                $taskNumeric = [];
                foreach ($taskCols as $tc) {
                    $val = $subsMap[$tc['id']][$sid] ?? null;
                    $taskScores[$tc['code']] = $val;
                    if ($val !== null) $taskNumeric[] = $val;
                }
                $avgTask = !empty($taskNumeric) ? round(array_sum($taskNumeric) / count($taskNumeric), 1) : null;

                $quizScores = [];
                $quizNumeric = [];
                foreach ($quizCols as $qc) {
                    $stAttempts = $classAttempts->filter(function ($qa) use ($sid, $qc) {
                        $k = ($qa->quiz_lesson_id ?: Str::slug((string) $qa->quiz_title)) . '__' . $qa->quiz_title;
                        return (int) $qa->student_user_id === $sid && $k === $qc['key'];
                    });
                    if ($stAttempts->isNotEmpty()) {
                        $best = $stAttempts->map(fn ($qa) => $qa->teacher_score !== null ? (float) $qa->teacher_score : (float) $qa->score)->max();
                        $quizScores[$qc['code']] = round($best, 1);
                        $quizNumeric[] = round($best, 1);
                    } else {
                        $quizScores[$qc['code']] = null;
                    }
                }
                $avgQuiz = !empty($quizNumeric) ? round(array_sum($quizNumeric) / count($quizNumeric), 1) : null;

                $parts = array_filter([$avgTask, $avgQuiz], fn ($v) => $v !== null);
                $finalScore = !empty($parts) ? round(array_sum($parts) / count($parts), 1) : null;
                if ($finalScore !== null) {
                    $finalScores[] = $finalScore;
                    if ($finalScore >= $kkm) $passedCount++;
                }

                $status = $finalScore === null
                    ? 'Belum Dinilai'
                    : ($finalScore >= $kkm ? 'Tuntas' : 'Remedial');

                $studentRows[] = [
                    'no' => $idx + 1,
                    'student_id' => $sid,
                    'nisn' => $st->nisn ?: ($st->nis ?: '-'),
                    'name' => $st->name,
                    'task_scores' => $taskScores,
                    'avg_task' => $avgTask,
                    'quiz_scores' => $quizScores,
                    'avg_quiz' => $avgQuiz,
                    'final_score' => $finalScore,
                    'status' => $status,
                ];
            }

            $avgClassScore = !empty($finalScores) ? round(array_sum($finalScores) / count($finalScores), 1) : 0;
            $passPercent = !empty($finalScores) ? round(($passedCount / count($finalScores)) * 100, 0) : 0;

            $cards[] = [
                'id' => $classSubjectId,
                'class_id' => (int) $p->class_id,
                'class_name' => $className,
                'major_name' => $p->major_name ?: 'Program Keahlian SMK',
                'subject_id' => (int) $p->subject_id,
                'subject_name' => $p->subject_name,
                'semester_label' => $semesterLabel,
                'student_count' => count($studentRows),
                'task_count' => count($taskCols),
                'quiz_count' => count($quizCols),
                'avg_score' => $avgClassScore,
                'pass_percent' => (int) $passPercent,
                'task_columns' => $taskCols,
                'quiz_columns' => $quizCols,
                'students' => $studentRows,
            ];
        }

        return [
            'kkm' => $kkm,
            'cards' => $cards,
        ];
    }

    public function index()
    {
        return view('pages.teacher-portal-app', [
            'initialView' => 'grades',
            'initialClassSubjectId' => null,
        ]);
    }

    public function show(string $classSubjectId)
    {
        return view('pages.teacher-portal-app', [
            'initialView' => 'grades',
            'initialClassSubjectId' => $classSubjectId,
        ]);
    }

    public function exportXlsx(string $classSubjectId)
    {
        $data = self::getTeacherGradeRecapData(Auth::id());
        $card = collect($data['cards'])->firstWhere('id', $classSubjectId);
        abort_if(!$card, 404, 'Rekap nilai kelas tidak ditemukan.');

        $headers = ['No', 'NISN', 'Nama Siswa'];
        foreach ($card['task_columns'] as $tc) {
            $headers[] = $tc['code'] . ' (' . $tc['title'] . ')';
        }
        $headers[] = 'Rata-Rata Tugas';
        foreach ($card['quiz_columns'] as $qc) {
            $headers[] = $qc['code'] . ' (' . $qc['title'] . ')';
        }
        $headers[] = 'Rata-Rata Kuis';
        $headers[] = 'Nilai Akhir';
        $headers[] = 'Status';

        $rows = [];
        foreach ($card['students'] as $st) {
            $row = [$st['no'], $st['nisn'], $st['name']];
            foreach ($card['task_columns'] as $tc) {
                $v = $st['task_scores'][$tc['code']] ?? null;
                $row[] = $v !== null ? $v : '-';
            }
            $row[] = $st['avg_task'] !== null ? $st['avg_task'] : '-';
            foreach ($card['quiz_columns'] as $qc) {
                $v = $st['quiz_scores'][$qc['code']] ?? null;
                $row[] = $v !== null ? $v : '-';
            }
            $row[] = $st['avg_quiz'] !== null ? $st['avg_quiz'] : '-';
            $row[] = $st['final_score'] !== null ? $st['final_score'] : '-';
            $row[] = $st['status'];
            $rows[] = $row;
        }

        $esc = fn ($v) => htmlspecialchars((string) $v, ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $colLetter = function ($idx) {
            $s = '';
            $idx++;
            while ($idx > 0) {
                $m = ($idx - 1) % 26;
                $s = chr(65 + $m) . $s;
                $idx = intdiv($idx - $m - 1, 26);
            }
            return $s;
        };

        $title = 'Leger Nilai ' . $card['class_name'] . ' - ' . $card['subject_name'];
        $xmlRows = [
            '<row r="1" ht="24" customHeight="1"><c r="A1" t="inlineStr"><is><t>' . $esc($title) . '</t></is></c></row>',
            '<row r="2" ht="18" customHeight="1"><c r="A2" t="inlineStr"><is><t>' . $esc('Jurusan: ' . $card['major_name'] . ' • KKM: ' . $data['kkm']) . '</t></is></c></row>',
        ];
        $hCells = [];
        foreach ($headers as $i => $h) {
            $hCells[] = '<c r="' . $colLetter($i) . '4" t="inlineStr" s="1"><is><t>' . $esc($h) . '</t></is></c>';
        }
        $xmlRows[] = '<row r="4" ht="24" customHeight="1">' . implode('', $hCells) . '</row>';

        foreach ($rows as $rIdx => $rVals) {
            $rNum = $rIdx + 5;
            $cells = [];
            foreach ($rVals as $cIdx => $val) {
                $cells[] = '<c r="' . $colLetter($cIdx) . $rNum . '" t="inlineStr" s="2"><is><t>' . $esc((string) $val) . '</t></is></c>';
            }
            $xmlRows[] = '<row r="' . $rNum . '" ht="20" customHeight="1">' . implode('', $cells) . '</row>';
        }

        $colsXml = '<cols>';
        foreach ($headers as $i => $_) {
            $w = $i === 2 ? 28 : 16;
            $colsXml .= '<col min="' . ($i + 1) . '" max="' . ($i + 1) . '" width="' . $w . '" customWidth="1"/>';
        }
        $colsXml .= '</cols>';

        $sheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">' . $colsXml . '<sheetData>' . implode('', $xmlRows) . '</sheetData></worksheet>';
        $stylesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><fonts count="2"><font><sz val="10"/><name val="Calibri"/></font><font><b/><sz val="10"/><name val="Calibri"/><color rgb="FFFFFFFF"/></font></fonts><fills count="3"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill><fill><patternFill patternType="solid"><fgColor rgb="FF2563EB"/></patternFill></fill></fills><borders count="2"><border><left/><right/><top/><bottom/></border><border><left style="thin"><color rgb="FFCBD5E1"/></left><right style="thin"><color rgb="FFCBD5E1"/></right><top style="thin"><color rgb="FFCBD5E1"/></top><bottom style="thin"><color rgb="FFCBD5E1"/></bottom></border></borders><cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs><cellXfs count="3"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/><xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf><xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment vertical="center"/></xf></cellXfs></styleSheet>';

        $tmpDir = storage_path('app/private');
        if (!is_dir($tmpDir)) @mkdir($tmpDir, 0775, true);
        $tmpFile = $tmpDir . DIRECTORY_SEPARATOR . 'nilai_' . bin2hex(random_bytes(8)) . '.xlsx';
        $zip = new ZipArchive();
        $zip->open($tmpFile, ZipArchive::OVERWRITE | ZipArchive::CREATE);
        $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/><Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/></Types>');
        $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>');
        $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="Rekap Nilai" sheetId="1" r:id="rId1"/></sheets></workbook>');
        $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/><Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/></Relationships>');
        $zip->addFromString('xl/styles.xml', $stylesXml);
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheetXml);
        $zip->close();
        $bin = (string) file_get_contents($tmpFile);
        @unlink($tmpFile);

        return response($bin, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . Str::slug($title) . '.xlsx"',
            'Cache-Control' => 'max-age=0',
        ]);
    }
}
