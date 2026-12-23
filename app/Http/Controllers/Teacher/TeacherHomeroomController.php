<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use ZipArchive;

class TeacherHomeroomController extends Controller
{
    public static function getHomeroomData(?int $teacherUserId): array
    {
        if (!$teacherUserId || !Schema::hasTable('class_group_homeroom_assignments') || !Schema::hasTable('class_groups')) {
            return [
                'isHomeroomTeacher' => false,
                'classes' => [],
            ];
        }

        $assignments = DB::table('class_group_homeroom_assignments as ha')
            ->join('class_groups as cg', 'cg.id', '=', 'ha.class_group_id')
            ->leftJoin('concentrations as con', 'con.id', '=', 'cg.concentration_id')
            ->leftJoin('academic_years as ay', 'ay.id', '=', 'cg.academic_year_id')
            ->where('ha.teacher_user_id', $teacherUserId)
            ->whereNull('ha.ends_on')
            ->select(
                'cg.id',
                'cg.code',
                'cg.name',
                'con.name as major_name',
                'ay.name as academic_year_name'
            )
            ->orderBy('cg.name')
            ->get();

        if ($assignments->isEmpty()) {
            return [
                'isHomeroomTeacher' => false,
                'classes' => [],
            ];
        }

        $activeAcademicYear = Schema::hasTable('academic_years')
            ? (DB::table('academic_years')->where('is_current', 1)->value('name') ?? '2026/2027')
            : '2026/2027';

        $classIds = $assignments->pluck('id')->all();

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
                    'u.username',
                    'sp.national_student_number as nisn',
                    'sp.student_number as nis'
                )
                ->orderBy('u.name')
                ->get()
                ->groupBy('class_group_id')
            : collect();

        $studentIds = $enrollments->flatten(1)->pluck('student_user_id')->unique()->values()->all();

        $attendancesByStudent = (!empty($studentIds) && Schema::hasTable('student_attendances'))
            ? DB::table('student_attendances')
                ->whereIn('student_user_id', $studentIds)
                ->get()
                ->groupBy('student_user_id')
            : collect();

        $progressByStudent = (!empty($studentIds) && Schema::hasTable('student_learning_progress'))
            ? DB::table('student_learning_progress')
                ->whereIn('student_user_id', $studentIds)
                ->get()
                ->groupBy('student_user_id')
            : collect();

        $parentsByStudent = (!empty($studentIds) && Schema::hasTable('parent_student_links'))
            ? DB::table('parent_student_links as psl')
                ->join('users as pu', 'pu.id', '=', 'psl.parent_user_id')
                ->leftJoin('parent_profiles as pp', 'pp.user_id', '=', 'pu.id')
                ->whereIn('psl.student_user_id', $studentIds)
                ->whereNull('psl.revoked_at')
                ->whereNull('pu.deleted_at')
                ->select(
                    'psl.student_user_id',
                    'psl.relationship_label',
                    'pu.name as parent_name',
                    'pp.phone_number as parent_phone'
                )
                ->get()
                ->groupBy('student_user_id')
            : collect();

        $notesByStudent = (!empty($studentIds) && Schema::hasTable('homeroom_notes'))
            ? DB::table('homeroom_notes')
                ->whereIn('class_group_id', $classIds)
                ->whereIn('student_user_id', $studentIds)
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->get()
                ->groupBy('student_user_id')
            : collect();

        $classes = $assignments->map(function ($cls) use (
            $enrollments,
            $attendancesByStudent,
            $progressByStudent,
            $parentsByStudent,
            $notesByStudent,
            $activeAcademicYear
        ) {
            $classStudents = ($enrollments->get($cls->id) ?? collect())->values();
            $attSum = 0;
            $attCounted = 0;

            $students = $classStudents->map(function ($st, $idx) use (
                $attendancesByStudent,
                $progressByStudent,
                $parentsByStudent,
                $notesByStudent,
                &$attSum,
                &$attCounted
            ) {
                $attRecs = $attendancesByStudent->get($st->student_user_id) ?? collect();
                $attTotal = $attRecs->count();
                $attHadir = $attRecs->where('status', 'hadir')->count();
                $attPct = $attTotal > 0 ? round(($attHadir / $attTotal) * 100, 1) : 0;
                if ($attTotal > 0) {
                    $attSum += $attPct;
                    $attCounted++;
                }

                $progRecs = $progressByStudent->get($st->student_user_id) ?? collect();
                $progTotal = $progRecs->count();
                $progDone = $progRecs->where('progress_pct', '>=', 100)->count();
                $avgProgress = $progTotal > 0 ? round($progRecs->avg('progress_pct'), 0) : 0;

                $parentRow = ($parentsByStudent->get($st->student_user_id) ?? collect())->first();
                $stNotes = ($notesByStudent->get($st->student_user_id) ?? collect())->map(fn ($n) => [
                    'id' => (int) $n->id,
                    'category' => $n->category,
                    'note' => $n->note,
                    'created_at' => $n->created_at ? \Carbon\Carbon::parse($n->created_at)->format('d M Y, H:i') : '-',
                ])->values()->all();

                return [
                    'no' => $idx + 1,
                    'id' => (int) $st->student_user_id,
                    'nisn' => $st->nisn ?: ($st->nis ?: '-'),
                    'name' => $st->name,
                    'attendance_hadir' => $attHadir,
                    'attendance_total' => $attTotal,
                    'attendance_pct' => $attPct,
                    'avg_subject_progress' => (int) $avgProgress,
                    'completed_subjects' => $progDone,
                    'total_subjects' => $progTotal,
                    'parent_name' => $parentRow->parent_name ?? null,
                    'parent_phone' => $parentRow->parent_phone ?? null,
                    'parent_relationship' => $parentRow->relationship_label ?? null,
                    'notes' => $stNotes,
                ];
            })->all();

            return [
                'id' => (int) $cls->id,
                'code' => $cls->code ?: $cls->name,
                'name' => $cls->name,
                'major' => $cls->major_name ?: 'Program Keahlian SMK',
                'academic_year' => $cls->academic_year_name ?: $activeAcademicYear,
                'student_count' => count($students),
                'avg_attendance' => $attCounted > 0 ? round($attSum / $attCounted, 1) : 0,
                'students' => $students,
            ];
        })->values()->all();

        return [
            'isHomeroomTeacher' => true,
            'classes' => $classes,
        ];
    }

    public function index(Request $request)
    {
        $homeroom = self::getHomeroomData(Auth::id());
        if (!$homeroom['isHomeroomTeacher']) {
            if ($request->expectsJson()) {
                abort(403, 'Anda tidak ditugaskan sebagai Wali Kelas.');
            }
            return redirect()->route('guru.dashboard');
        }

        return view('pages.teacher-portal-app', [
            'initialView' => 'homeroom',
        ]);
    }

    public function storeNote(Request $request): JsonResponse
    {
        $homeroom = self::getHomeroomData(Auth::id());
        if (!$homeroom['isHomeroomTeacher']) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak. Anda bukan Wali Kelas aktif.'], 403);
        }

        $validated = $request->validate([
            'class_group_id' => 'required|integer',
            'student_user_id' => 'required|integer',
            'category' => 'nullable|string|max:60',
            'note' => 'required|string|max:2000',
        ]);

        $ownsClass = collect($homeroom['classes'])->contains('id', (int) $validated['class_group_id']);
        if (!$ownsClass) {
            return response()->json(['success' => false, 'message' => 'Kelas tidak termasuk dalam perwalian Anda.'], 403);
        }

        $now = now();
        $id = DB::table('homeroom_notes')->insertGetId([
            'class_group_id' => (int) $validated['class_group_id'],
            'student_user_id' => (int) $validated['student_user_id'],
            'teacher_user_id' => Auth::id(),
            'category' => trim((string) ($validated['category'] ?? 'Pembinaan')) ?: 'Pembinaan',
            'note' => trim($validated['note']),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Catatan perwalian berhasil disimpan.',
            'data' => [
                'id' => (int) $id,
                'category' => trim((string) ($validated['category'] ?? 'Pembinaan')) ?: 'Pembinaan',
                'note' => trim($validated['note']),
                'created_at' => $now->format('d M Y, H:i'),
            ],
        ]);
    }

    public function exportLeger(Request $request)
    {
        $homeroom = self::getHomeroomData(Auth::id());
        if (!$homeroom['isHomeroomTeacher']) {
            abort(403, 'Akses ditolak. Anda bukan Wali Kelas aktif.');
        }

        $classId = (int) $request->query('class_id', 0);
        $cls = collect($homeroom['classes'])->firstWhere('id', $classId) ?: ($homeroom['classes'][0] ?? null);
        if (!$cls) {
            abort(404);
        }

        $headers = ['No', 'NISN', 'Nama Siswa', 'Kehadiran (%)', 'Progres Mapel (%)', 'Mapel Tuntas', 'Wali Murid', 'Kontak Wali', 'Catatan Terbaru'];
        $rows = [];
        foreach ($cls['students'] as $st) {
            $latestNote = !empty($st['notes']) ? ($st['notes'][0]['note'] ?? '-') : '-';
            $rows[] = [
                $st['no'],
                $st['nisn'],
                $st['name'],
                $st['attendance_total'] > 0 ? ($st['attendance_pct'] . '% (' . $st['attendance_hadir'] . '/' . $st['attendance_total'] . ')') : 'Belum ada data',
                $st['avg_subject_progress'] . '%',
                $st['completed_subjects'] . '/' . $st['total_subjects'],
                $st['parent_name'] ? ($st['parent_name'] . ($st['parent_relationship'] ? ' (' . $st['parent_relationship'] . ')' : '')) : 'Belum terhubung',
                $st['parent_phone'] ?: '-',
                $latestNote,
            ];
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

        $title = 'Leger Kelas Wali ' . $cls['name'];
        $xmlRows = [
            '<row r="1" ht="24" customHeight="1"><c r="A1" t="inlineStr"><is><t>' . $esc($title . ' — ' . $cls['major']) . '</t></is></c></row>',
            '<row r="2" ht="18" customHeight="1"><c r="A2" t="inlineStr"><is><t>' . $esc('Tahun Ajaran: ' . $cls['academic_year'] . ' • Rata-rata Kehadiran: ' . $cls['avg_attendance'] . '%') . '</t></is></c></row>',
        ];

        $hCells = [];
        foreach ($headers as $i => $h) {
            $hCells[] = '<c r="' . $colLetter($i) . '4" t="inlineStr" s="1"><is><t>' . $esc($h) . '</t></is></c>';
        }
        $xmlRows[] = '<row r="4" ht="26" customHeight="1">' . implode('', $hCells) . '</row>';

        foreach ($rows as $idx => $rowVals) {
            $rNum = $idx + 5;
            $cells = [];
            foreach ($rowVals as $cIdx => $val) {
                $cells[] = '<c r="' . $colLetter($cIdx) . $rNum . '" t="inlineStr" s="2"><is><t>' . $esc((string) $val) . '</t></is></c>';
            }
            $xmlRows[] = '<row r="' . $rNum . '" ht="22" customHeight="1">' . implode('', $cells) . '</row>';
        }

        $colsXml = '<cols>';
        foreach ($headers as $i => $_) {
            $w = in_array($i, [2, 6, 8], true) ? 28 : 18;
            $colsXml .= '<col min="' . ($i + 1) . '" max="' . ($i + 1) . '" width="' . $w . '" customWidth="1"/>';
        }
        $colsXml .= '</cols>';
        $sheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">' . $colsXml . '<sheetData>' . implode('', $xmlRows) . '</sheetData></worksheet>';
        $stylesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><fonts count="2"><font><sz val="10"/><name val="Calibri"/></font><font><b/><sz val="10"/><name val="Calibri"/><color rgb="FFFFFFFF"/></font></fonts><fills count="3"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill><fill><patternFill patternType="solid"><fgColor rgb="FF2563EB"/></patternFill></fill></fills><borders count="2"><border><left/><right/><top/><bottom/></border><border><left style="thin"><color rgb="FFCBD5E1"/></left><right style="thin"><color rgb="FFCBD5E1"/></right><top style="thin"><color rgb="FFCBD5E1"/></top><bottom style="thin"><color rgb="FFCBD5E1"/></bottom></border></borders><cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs><cellXfs count="3"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/><xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf><xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment vertical="center"/></xf></cellXfs></styleSheet>';

        $tmpDir = storage_path('app/private');
        if (!is_dir($tmpDir)) @mkdir($tmpDir, 0775, true);
        $tmpFile = $tmpDir . DIRECTORY_SEPARATOR . 'leger_' . bin2hex(random_bytes(8)) . '.xlsx';
        $zip = new ZipArchive();
        $zip->open($tmpFile, ZipArchive::OVERWRITE | ZipArchive::CREATE);
        $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/><Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/></Types>');
        $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>');
        $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="Leger Kelas" sheetId="1" r:id="rId1"/></sheets></workbook>');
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
