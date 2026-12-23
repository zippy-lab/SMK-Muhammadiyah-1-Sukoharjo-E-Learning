<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use ZipArchive;

class AdminSubjectAssignmentController extends Controller
{
    public function index(): JsonResponse
    {
        $academicYear = DB::table('academic_years')->where('is_current', 1)->value('name') ?? '2026/2027';

        $teacherIds = DB::table('role_user')
            ->join('roles', 'roles.id', '=', 'role_user.role_id')
            ->whereIn('roles.name', ['Guru', 'Wali Kelas', 'teacher', 'homeroom_teacher', 'guru', 'wali_kelas'])
            ->pluck('role_user.user_id')->unique()->values();

        $teachersRaw = User::whereIn('id', $teacherIds)
            ->where('is_active', 1)
            ->orderBy('name')
            ->get(['id', 'name', 'username', 'email']);

        $classes = DB::table('class_groups')
            ->leftJoin('concentrations', 'concentrations.id', '=', 'class_groups.concentration_id')
            ->select('class_groups.id', 'class_groups.name', 'concentrations.code as concentration_code')
            ->orderBy('class_groups.name')
            ->get();

        $assignmentsRaw = Schema::hasTable('teaching_assignments')
            ? DB::table('teaching_assignments')
                ->join('users', 'users.id', '=', 'teaching_assignments.teacher_id')
                ->join('subjects', 'subjects.id', '=', 'teaching_assignments.subject_id')
                ->join('class_groups', 'class_groups.id', '=', 'teaching_assignments.class_id')
                ->select(
                    'teaching_assignments.*',
                    'users.name as teacher_name',
                    'subjects.name as subject_name',
                    'subjects.code as subject_code',
                    'class_groups.name as class_name'
                )
                ->orderBy('users.name')
                ->orderBy('class_groups.name')
                ->get()
            : collect();

        $teacherCountBySubject = $assignmentsRaw
            ->groupBy('subject_id')
            ->map(fn ($g) => $g->pluck('teacher_id')->unique()->count());

        $subjectTeachersMap = Schema::hasTable('subject_teacher')
            ? DB::table('subject_teacher')
                ->join('users', 'users.id', '=', 'subject_teacher.teacher_id')
                ->where('users.is_active', 1)
                ->select('subject_teacher.subject_id', 'users.id', 'users.name', 'users.username')
                ->orderBy('users.name')
                ->get()
                ->groupBy('subject_id')
            : collect();

        $normalizeCategory = function (?string $cat): string {
            $c = strtolower(trim((string) $cat));
            if (in_array($c, ['umum', 'general', 'normative', 'adaptif'], true)) return 'Umum';
            if (in_array($c, ['ismuba / muatan lokal', 'ismuba', 'muatan lokal', 'local', 'mulok'], true)) return 'Ismuba / Muatan Lokal';
            return 'Kejuruan';
        };

        $subjects = DB::table('subjects')
            ->orderBy('name')
            ->get()
            ->map(function ($s) use ($subjectTeachersMap, $teacherCountBySubject, $normalizeCategory) {
                $linked = ($subjectTeachersMap->get($s->id) ?? collect())->map(fn ($t) => [
                    'id' => (int) $t->id,
                    'name' => $t->name,
                    'username' => $t->username,
                ])->values();

                return [
                    'id' => (int) $s->id,
                    'code' => $s->code,
                    'name' => $s->name,
                    'category' => $normalizeCategory($s->category),
                    'department_code' => $s->department_code ?? 'ALL',
                    'description' => $s->description,
                    'is_active' => (bool) $s->is_active,
                    'teacher_ids' => $linked->pluck('id')->values(),
                    'teachers' => $linked,
                    'teacher_count' => $linked->count() ?: (int) ($teacherCountBySubject->get($s->id) ?? 0),
                ];
            })
            ->values();

        $assignmentsByTeacher = $assignmentsRaw->groupBy('teacher_id');
        $teachers = $teachersRaw->map(function ($t) use ($assignmentsByTeacher) {
            $tList = ($assignmentsByTeacher->get($t->id) ?? collect())->map(fn ($a) => [
                'id' => (int) $a->id,
                'subject_id' => (int) $a->subject_id,
                'subject_code' => $a->subject_code,
                'subject_name' => $a->subject_name,
                'class_id' => (int) $a->class_id,
                'class_name' => $a->class_name,
                'academic_year' => $a->academic_year,
                'semester' => $a->semester,
            ])->values();

            return [
                'id' => (int) $t->id,
                'name' => $t->name,
                'username' => $t->username,
                'email' => $t->email,
                'assignment_count' => $tList->count(),
                'assignments' => $tList,
            ];
        })->values();

        $unassignedTeachers = $teachers->where('assignment_count', 0)->count();

        return response()->json([
            'success' => true,
            'academic_year' => $academicYear,
            'summary' => [
                'active_subjects' => $subjects->where('is_active', true)->count(),
                'total_assignments' => $assignmentsRaw->count(),
                'unassigned_teachers' => $unassignedTeachers,
            ],
            'subjects' => $subjects,
            'teachers' => $teachers,
            'classes' => $classes,
        ]);
    }

    private function syncSubjectTeachers(int $subjectId, array $teacherIds): void
    {
        if (!Schema::hasTable('subject_teacher')) return;
        DB::table('subject_teacher')->where('subject_id', $subjectId)->delete();
        $now = now();
        $rows = [];
        foreach (array_unique(array_map('intval', $teacherIds)) as $tid) {
            if ($tid <= 0) continue;
            $rows[] = [
                'subject_id' => $subjectId,
                'teacher_id' => $tid,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        if (!empty($rows)) {
            DB::table('subject_teacher')->insert($rows);
        }
    }

    public function storeSubject(Request $request): JsonResponse
    {
        $rawCat = strtolower(trim((string) $request->input('category', 'Kejuruan')));
        if (in_array($rawCat, ['umum', 'general', 'normative', 'adaptif'], true)) $normCat = 'Umum';
        elseif (in_array($rawCat, ['ismuba / muatan lokal', 'ismuba', 'muatan lokal', 'local', 'mulok'], true)) $normCat = 'Ismuba / Muatan Lokal';
        else $normCat = 'Kejuruan';
        $request->merge(['category' => $normCat]);

        $validated = $request->validate([
            'code' => 'required|string|max:32|unique:subjects,code',
            'name' => 'required|string|max:120',
            'category' => 'required|in:Umum,Kejuruan,Ismuba / Muatan Lokal',
            'department_code' => 'nullable|string|max:32',
            'is_active' => 'nullable|boolean',
            'teacher_ids' => 'nullable|array',
            'teacher_ids.*' => 'integer|exists:users,id',
        ], [
            'code.unique' => 'Kode mata pelajaran sudah digunakan.',
            'category.in' => 'Pilih kategori: Umum, Kejuruan, atau Ismuba / Muatan Lokal.',
        ]);

        $now = now();
        $subjectId = DB::table('subjects')->insertGetId([
            'code' => strtoupper(trim($validated['code'])),
            'name' => trim($validated['name']),
            'category' => $validated['category'],
            'department_code' => strtoupper(trim($validated['department_code'] ?? 'ALL')) ?: 'ALL',
            'is_active' => $request->boolean('is_active', true),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $this->syncSubjectTeachers($subjectId, $validated['teacher_ids'] ?? []);

        return response()->json(['success' => true, 'message' => "Mata pelajaran \"{$validated['name']}\" berhasil ditambahkan."]);
    }

    public function updateSubject(Request $request, int $subjectId): JsonResponse
    {
        $rawCat = strtolower(trim((string) $request->input('category', 'Kejuruan')));
        if (in_array($rawCat, ['umum', 'general', 'normative', 'adaptif'], true)) $normCat = 'Umum';
        elseif (in_array($rawCat, ['ismuba / muatan lokal', 'ismuba', 'muatan lokal', 'local', 'mulok'], true)) $normCat = 'Ismuba / Muatan Lokal';
        else $normCat = 'Kejuruan';
        $request->merge(['category' => $normCat]);

        $validated = $request->validate([
            'code' => "required|string|max:32|unique:subjects,code,{$subjectId}",
            'name' => 'required|string|max:120',
            'category' => 'required|in:Umum,Kejuruan,Ismuba / Muatan Lokal',
            'department_code' => 'nullable|string|max:32',
            'is_active' => 'nullable|boolean',
            'teacher_ids' => 'nullable|array',
            'teacher_ids.*' => 'integer|exists:users,id',
        ], [
            'code.unique' => 'Kode mata pelajaran sudah digunakan.',
            'category.in' => 'Pilih kategori: Umum, Kejuruan, atau Ismuba / Muatan Lokal.',
        ]);

        DB::table('subjects')->where('id', $subjectId)->update([
            'code' => strtoupper(trim($validated['code'])),
            'name' => trim($validated['name']),
            'category' => $validated['category'],
            'department_code' => strtoupper(trim($validated['department_code'] ?? 'ALL')) ?: 'ALL',
            'is_active' => $request->boolean('is_active', true),
            'updated_at' => now(),
        ]);

        $this->syncSubjectTeachers($subjectId, $validated['teacher_ids'] ?? []);

        return response()->json(['success' => true, 'message' => "Mata pelajaran \"{$validated['name']}\" berhasil diperbarui."]);
    }

    public function toggleSubject(int $subjectId): JsonResponse
    {
        $s = DB::table('subjects')->where('id', $subjectId)->first();
        if (!$s) return response()->json(['success' => false, 'message' => 'Mapel tidak ditemukan.'], 404);
        $next = !$s->is_active;
        DB::table('subjects')->where('id', $subjectId)->update(['is_active' => $next, 'updated_at' => now()]);
        return response()->json(['success' => true, 'message' => $next ? 'Mata pelajaran diaktifkan.' : 'Mata pelajaran dinonaktifkan.']);
    }

    public function deleteSubject(int $subjectId): JsonResponse
    {
        DB::table('subjects')->where('id', $subjectId)->delete();
        return response()->json(['success' => true, 'message' => 'Mata pelajaran berhasil dihapus.']);
    }

    public function storeAssignment(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'teacher_id' => 'required|integer|exists:users,id',
            'subject_id' => 'required|integer|exists:subjects,id',
            'class_ids' => 'required|array|min:1',
            'class_ids.*' => 'integer|exists:class_groups,id',
            'academic_year' => 'nullable|string|max:20',
            'semester' => 'nullable|in:Gasal,Genap',
        ]);

        $year = $validated['academic_year'] ?? (DB::table('academic_years')->where('is_current', 1)->value('name') ?? '2026/2027');
        $semester = $validated['semester'] ?? 'Gasal';
        $now = now();

        $added = 0;
        foreach ($validated['class_ids'] as $cid) {
            DB::table('teaching_assignments')->updateOrInsert(
                [
                    'teacher_id' => (int) $validated['teacher_id'],
                    'subject_id' => (int) $validated['subject_id'],
                    'class_id' => (int) $cid,
                    'academic_year' => $year,
                    'semester' => $semester,
                ],
                ['updated_at' => $now, 'created_at' => $now]
            );
            $added++;
        }

        return response()->json([
            'success' => true,
            'message' => "Penugasan guru berhasil disimpan untuk {$added} kelas.",
        ]);
    }

    public function deleteAssignment(int $assignmentId): JsonResponse
    {
        DB::table('teaching_assignments')->where('id', $assignmentId)->delete();
        return response()->json(['success' => true, 'message' => 'Penugasan guru berhasil dihapus.']);
    }

    public function exportSubjectsXlsx()
    {
        $subjects = DB::table('subjects')->orderBy('name')->get();
        $esc = fn (string $t) => htmlspecialchars($t, ENT_XML1 | ENT_COMPAT, 'UTF-8');

        $rows = [];
        $headers = ['Kode Mapel', 'Nama Mata Pelajaran', 'Kategori', 'Konsentrasi Keahlian', 'Status'];
        $hCells = [];
        foreach ($headers as $i => $h) {
            $col = chr(65 + $i);
            $hCells[] = '<c r="' . $col . '1" t="inlineStr" s="1"><is><t>' . $esc($h) . '</t></is></c>';
        }
        $rows[] = '<row r="1" ht="28" customHeight="1">' . implode('', $hCells) . '</row>';

        foreach ($subjects as $idx => $s) {
            $r = $idx + 2;
            $vals = [$s->code, $s->name, $s->category ?: 'Kejuruan', $s->department_code ?? 'ALL', $s->is_active ? 'Aktif' : 'Nonaktif'];
            $cells = [];
            foreach ($vals as $i => $v) {
                $col = chr(65 + $i);
                $cells[] = '<c r="' . $col . $r . '" t="inlineStr" s="2"><is><t>' . $esc((string) $v) . '</t></is></c>';
            }
            $rows[] = '<row r="' . $r . '" ht="22" customHeight="1">' . implode('', $cells) . '</row>';
        }

        $sheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<cols><col min="1" max="1" width="16" customWidth="1"/><col min="2" max="2" width="40" customWidth="1"/><col min="3" max="3" width="24" customWidth="1"/><col min="4" max="4" width="20" customWidth="1"/><col min="5" max="5" width="14" customWidth="1"/></cols>'
            . '<sheetData>' . implode('', $rows) . '</sheetData></worksheet>';

        $stylesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="2"><font><sz val="10"/><name val="Calibri"/></font><font><b/><sz val="10"/><name val="Calibri"/><color rgb="FFFFFFFF"/></font></fonts>'
            . '<fills count="3"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill><fill><patternFill patternType="solid"><fgColor rgb="FF2563EB"/></patternFill></fill></fills>'
            . '<borders count="2"><border><left/><right/><top/><bottom/></border><border><left style="thin"><color rgb="FFCBD5E1"/></left><right style="thin"><color rgb="FFCBD5E1"/></right><top style="thin"><color rgb="FFCBD5E1"/></top><bottom style="thin"><color rgb="FFCBD5E1"/></bottom></border></borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="3"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment vertical="center"/></xf></cellXfs></styleSheet>';

        $tmpDir = storage_path('app/private');
        if (!is_dir($tmpDir)) @mkdir($tmpDir, 0775, true);
        $tmpFile = $tmpDir . DIRECTORY_SEPARATOR . 'mapel_' . bin2hex(random_bytes(8)) . '.xlsx';
        $zip = new ZipArchive();
        $zip->open($tmpFile, ZipArchive::OVERWRITE | ZipArchive::CREATE);
        $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/><Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/></Types>');
        $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>');
        $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="Daftar Mapel" sheetId="1" r:id="rId1"/></sheets></workbook>');
        $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/><Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/></Relationships>');
        $zip->addFromString('xl/styles.xml', $stylesXml);
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheetXml);
        $zip->close();
        $bin = (string) file_get_contents($tmpFile);
        @unlink($tmpFile);

        return response($bin, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="daftar-mata-pelajaran-smk-mutuharjo.xlsx"',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    public function downloadSubjectTemplate()
    {
        $sampleDept = 'ALL';
        if (\Illuminate\Support\Facades\Schema::hasTable('concentrations')) {
            $firstDept = DB::table('concentrations')->orderBy('id')->value('code');
            if ($firstDept) {
                $sampleDept = strtoupper(trim((string) $firstDept));
            }
        }

        $headers = ['kode_mapel', 'nama_mata_pelajaran', 'kategori', 'konsentrasi'];
        $rows = [
            ['MTK-X', 'Matematika', 'Umum', 'ALL'],
            ['KK-1', 'Konsentrasi Keahlian 1', 'Kejuruan', $sampleDept],
            ['ISMB-1', 'Ismuba 1', 'Ismuba / Muatan Lokal', 'ALL'],
        ];
        $widths = [16, 36, 26, 18];

        $xlsx = \App\Services\SimpleXlsxExporter::build('Template Mapel', $headers, $rows, $widths);

        return response($xlsx, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="template-mata-pelajaran-smk-mutuharjo.xlsx"',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    public function importSubjects(Request $request): JsonResponse
    {
        $request->validate(['file' => 'required|file|mimes:csv,txt,xlsx,xls|max:5120']);
        $file = $request->file('file');
        $ext = strtolower($file->getClientOriginalExtension());
        $rows = [];

        if ($ext === 'csv' || $ext === 'txt') {
            $raw = preg_replace('/^\xEF\xBB\xBF/', '', (string) file_get_contents($file->getRealPath()));
            $first = strtok($raw, "\r\n") ?: '';
            $delim = substr_count($first, ';') > substr_count($first, ',') ? ';' : ',';
            $fh = fopen('php://memory', 'r+');
            fwrite($fh, $raw);
            rewind($fh);
            while (($d = fgetcsv($fh, 0, $delim)) !== false) {
                if (count(array_filter($d, fn ($v) => trim((string) $v) !== '')) > 0) $rows[] = array_map('trim', $d);
            }
            fclose($fh);
        } elseif ($ext === 'xlsx' && class_exists(ZipArchive::class)) {
            $zip = new ZipArchive();
            if ($zip->open($file->getRealPath()) === true) {
                $shared = [];
                if ($ss = $zip->getFromName('xl/sharedStrings.xml')) {
                    if ($sx = @simplexml_load_string($ss)) {
                        foreach ($sx->si as $si) {
                            $t = isset($si->t) ? (string) $si->t : '';
                            if ($t === '' && isset($si->r)) foreach ($si->r as $r) $t .= (string) $r->t;
                            $shared[] = trim($t);
                        }
                    }
                }
                if ($sxml = $zip->getFromName('xl/worksheets/sheet1.xml')) {
                    if ($sx = @simplexml_load_string($sxml)) {
                        foreach ($sx->sheetData->row as $row) {
                            $rArr = [];
                            foreach ($row->c as $c) {
                                $type = (string) ($c['t'] ?? '');
                                $val = (string) ($c->v ?? '');
                                if ($type === 's') $val = $shared[(int) $val] ?? '';
                                elseif ($type === 'inlineStr') $val = (string) ($c->is->t ?? '');
                                $rArr[] = trim($val);
                            }
                            if (count(array_filter($rArr, fn ($v) => $v !== '')) > 0) $rows[] = $rArr;
                        }
                    }
                }
                $zip->close();
            }
        }

        if (count($rows) < 2) {
            return response()->json(['success' => false, 'message' => 'File kosong atau tidak memiliki baris data.'], 422);
        }

        $validation = \App\Services\AdminImportValidator::validateSubjectRows(array_slice($rows, 1));
        if (!empty($validation['errors']) || empty($validation['valid_rows'])) {
            return response()->json([
                'success' => false,
                'message' => 'Impor mata pelajaran dibatalkan (All-or-Nothing). Perbaiki kesalahan berikut:',
                'errors' => $validation['errors'],
            ], 422);
        }

        DB::beginTransaction();
        try {
            $now = now();
            $imported = 0;
            foreach ($validation['valid_rows'] as $row) {
                DB::table('subjects')->updateOrInsert(
                    ['code' => $row['code']],
                    [
                        'name' => $row['name'],
                        'category' => $row['category'],
                        'department_code' => $row['department_code'],
                        'is_active' => 1,
                        'updated_at' => $now,
                        'created_at' => $now,
                    ]
                );
                $imported++;
            }

            DB::commit();
            return response()->json(['success' => true, 'message' => "{$imported} mata pelajaran berhasil diimpor."]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Impor mata pelajaran dibatalkan karena kesalahan: ' . $e->getMessage(),
                'errors' => [$e->getMessage()],
            ], 422);
        }
    }
}
