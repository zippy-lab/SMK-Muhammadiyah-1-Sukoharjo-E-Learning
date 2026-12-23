<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StudentAssignmentSubmissionController extends Controller
{
    private const MAX_FILES = 5;

    /**
     * Tambah 1 atau beberapa file ke draf pengumpulan tugas (maksimal 5 file, 10 MB/file, tanpa ZIP).
     */
    public function uploadDraftFile(Request $request, int $tugas): JsonResponse
    {
        $user = Auth::user();
        $sub = $this->getOrCreateSubmission($tugas, $user);

        if (in_array($sub->status, ['submitted', 'approved'], true)) {
            return response()->json([
                'ok' => false,
                'message' => 'Tugas sedang terkunci (' . $sub->status . '). Anda tidak dapat menambah file hingga guru selesai memeriksa.',
            ], 403);
        }

        $uploadedFiles = [];
        if ($request->hasFile('files')) {
            $uploadedFiles = is_array($request->file('files')) ? $request->file('files') : [$request->file('files')];
        } elseif ($request->hasFile('file')) {
            $uploadedFiles = [$request->file('file')];
        }

        if (empty($uploadedFiles)) {
            return response()->json([
                'ok' => false,
                'message' => 'Silakan pilih minimal 1 file untuk diunggah.',
            ], 422);
        }

        $request->validate([
            'file' => 'nullable|file|mimes:pdf,docx,pptx,xlsx,jpg,jpeg,png|max:10240',
            'files.*' => 'nullable|file|mimes:pdf,docx,pptx,xlsx,jpg,jpeg,png|max:10240',
        ], [
            'file.mimes' => 'Format file tidak didukung. Gunakan PDF, DOCX, PPTX, XLSX, JPG, atau PNG.',
            'file.max' => 'Ukuran file maksimal 10 MB per file.',
            'files.*.mimes' => 'Format file tidak didukung. Gunakan PDF, DOCX, PPTX, XLSX, JPG, atau PNG.',
            'files.*.max' => 'Ukuran setiap file maksimal 10 MB.',
        ]);

        $existingCount = DB::table('assignment_submission_files')
            ->where('assignment_submission_id', $sub->id)
            ->count();

        if ($existingCount + count($uploadedFiles) > self::MAX_FILES) {
            return response()->json([
                'ok' => false,
                'message' => 'Maksimal hanya ' . self::MAX_FILES . ' file lampiran per tugas (saat ini sudah ada ' . $existingCount . ' file).',
            ], 422);
        }

        $now = now();
        foreach ($uploadedFiles as $file) {
            if (!$file || !$file->isValid()) {
                continue;
            }
            $ext = strtolower($file->getClientOriginalExtension() ?: 'bin');
            $uuidName = Str::uuid()->toString() . '.' . $ext;
            $storedPath = Storage::disk('local')->putFileAs('assignment_submissions/' . $sub->id, $file, $uuidName);

            DB::table('assignment_submission_files')->insert([
                'assignment_submission_id' => $sub->id,
                'file_path' => $storedPath,
                'original_name' => $file->getClientOriginalName(),
                'file_size' => (int) ($file->getSize() ?: 0),
                'mime_type' => $file->getMimeType() ?: $file->getClientMimeType(),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        if ($request->has('gdrive_link') || $request->has('project_link') || $request->has('student_note')) {
            $metaErr = $this->validateGdriveLink($request->input('gdrive_link'));
            if ($metaErr) {
                return response()->json(['ok' => false, 'message' => $metaErr], 422);
            }
            $projErr = $this->validateProjectLink($request->input('project_link'));
            if ($projErr) {
                return response()->json(['ok' => false, 'message' => $projErr], 422);
            }
            DB::table('assignment_submissions')->where('id', $sub->id)->update([
                'gdrive_link' => $request->has('gdrive_link') ? ($this->normalizeOptional($request->input('gdrive_link')) ?? $sub->gdrive_link) : $sub->gdrive_link,
                'project_link' => $request->has('project_link') ? ($this->normalizeOptional($request->input('project_link')) ?? $sub->project_link) : $sub->project_link,
                'student_note' => $request->has('student_note') ? $this->normalizeOptional($request->input('student_note')) : $sub->student_note,
                'updated_at' => $now,
            ]);
        }

        return response()->json([
            'ok' => true,
            'message' => 'File berhasil ditambahkan ke daftar lampiran.',
            'submission' => $this->formatSubmission($sub->id),
        ]);
    }

    /**
     * Hapus 1 file lampiran dari draf (ditolak jika status submitted atau approved).
     */
    public function deleteDraftFile(int $tugas, int $fileId): JsonResponse
    {
        $user = Auth::user();
        $sub = DB::table('assignment_submissions')
            ->where('assignment_id', $tugas)
            ->where('student_user_id', $user?->id)
            ->first();

        if (!$sub) {
            return response()->json(['ok' => false, 'message' => 'Data pengumpulan tidak ditemukan.'], 404);
        }

        if (in_array($sub->status, ['submitted', 'approved'], true)) {
            return response()->json([
                'ok' => false,
                'message' => 'Tugas sedang terkunci (' . $sub->status . '). File tidak dapat dihapus.',
            ], 403);
        }

        $fileRow = DB::table('assignment_submission_files')
            ->where('id', $fileId)
            ->where('assignment_submission_id', $sub->id)
            ->first();

        if (!$fileRow) {
            return response()->json(['ok' => false, 'message' => 'File tidak ditemukan.'], 404);
        }

        if ($fileRow->file_path && Storage::disk('local')->exists($fileRow->file_path)) {
            Storage::disk('local')->delete($fileRow->file_path);
        }

        DB::table('assignment_submission_files')->where('id', $fileRow->id)->delete();

        return response()->json([
            'ok' => true,
            'message' => 'File berhasil dihapus dari daftar lampiran.',
            'submission' => $this->formatSubmission($sub->id),
        ]);
    }

    /**
     * Simpan link Google Drive / catatan sebagai draf sebelum konfirmasi.
     */
    public function saveDraftMeta(Request $request, int $tugas): JsonResponse
    {
        $user = Auth::user();
        $sub = $this->getOrCreateSubmission($tugas, $user);

        if (in_array($sub->status, ['submitted', 'approved'], true)) {
            return response()->json([
                'ok' => false,
                'message' => 'Tugas sedang terkunci dan tidak dapat diubah.',
            ], 403);
        }

        $gdrive = $this->normalizeOptional($request->input('gdrive_link'));
        $metaErr = $this->validateGdriveLink($gdrive);
        if ($metaErr) {
            return response()->json(['ok' => false, 'message' => $metaErr], 422);
        }

        $projectLink = $this->normalizeOptional($request->input('project_link'));
        $projErr = $this->validateProjectLink($projectLink);
        if ($projErr) {
            return response()->json(['ok' => false, 'message' => $projErr], 422);
        }

        $note = $this->normalizeOptional($request->input('student_note'));
        DB::table('assignment_submissions')->where('id', $sub->id)->update([
            'gdrive_link' => $gdrive,
            'project_link' => $projectLink,
            'student_note' => $note,
            'updated_at' => now(),
        ]);

        return response()->json([
            'ok' => true,
            'submission' => $this->formatSubmission($sub->id),
        ]);
    }

    /**
     * Konfirmasi & kumpulkan tugas: mengunci status menjadi 'submitted'.
     */
    public function confirmSubmit(Request $request, int $tugas): JsonResponse
    {
        $user = Auth::user();
        $sub = $this->getOrCreateSubmission($tugas, $user);

        if (in_array($sub->status, ['submitted', 'approved'], true)) {
            return response()->json([
                'ok' => false,
                'message' => 'Tugas sudah dikumpulkan dan sedang terkunci.',
            ], 403);
        }

        $gdrive = $request->has('gdrive_link')
            ? $this->normalizeOptional($request->input('gdrive_link'))
            : $sub->gdrive_link;
        $metaErr = $this->validateGdriveLink($gdrive);
        if ($metaErr) {
            return response()->json(['ok' => false, 'message' => $metaErr], 422);
        }

        $projectLink = $request->has('project_link')
            ? $this->normalizeOptional($request->input('project_link'))
            : ($sub->project_link ?? null);
        $projErr = $this->validateProjectLink($projectLink);
        if ($projErr) {
            return response()->json(['ok' => false, 'message' => $projErr], 422);
        }

        $note = $request->has('student_note')
            ? $this->normalizeOptional($request->input('student_note'))
            : ($request->has('note') ? $this->normalizeOptional($request->input('note')) : $sub->student_note);

        $files = DB::table('assignment_submission_files')
            ->where('assignment_submission_id', $sub->id)
            ->get();

        if ($files->isEmpty() && empty($gdrive) && empty($projectLink)) {
            return response()->json([
                'ok' => false,
                'message' => 'Unggah minimal 1 file, tempel link Google Drive, atau masukkan link project terlebih dahulu sebelum mengonfirmasi.',
            ], 422);
        }

        $now = now();
        $assignmentRow = DB::table('assignments')->where('id', $tugas)->first(['due_date', 'allow_late_submission']);
        $isLate = false;
        $lateMinutes = 0;
        if ($assignmentRow && !empty($assignmentRow->due_date)) {
            $due = \Carbon\Carbon::parse($assignmentRow->due_date);
            if ($now->gt($due)) {
                $isLate = true;
                $lateMinutes = (int) $due->diffInMinutes($now);
            }
        }

        DB::table('assignment_submissions')->where('id', $sub->id)->update([
            'status' => 'submitted',
            'is_late' => $isLate,
            'late_minutes' => $lateMinutes,
            'gdrive_link' => $gdrive,
            'project_link' => $projectLink,
            'student_note' => $note,
            'teacher_feedback' => null,
            'score' => null,
            'submitted_at' => $now,
            'reviewed_at' => null,
            'updated_at' => $now,
        ]);

        // Sinkronkan ke tabel submissions agar Portal Guru langsung melihat status terbaru
        $firstFile = $files->first();
        $fileNameLabel = $firstFile
            ? ($files->count() > 1 ? $firstFile->original_name . ' (+' . ($files->count() - 1) . ' file)' : $firstFile->original_name)
            : ($gdrive ? 'Link Google Drive' : ($projectLink ? 'Link Project' : null));
        $fileUrlLabel = $firstFile
            ? route('tugas.file.serve', ['fileId' => $firstFile->id], false)
            : ($gdrive ?: $projectLink);

        $legacyPayload = [
            'assignment_id' => (int) $tugas,
            'student_user_id' => $user?->id,
            'student_name' => $sub->student_name,
            'class_name' => $sub->class_name,
            'answer_text' => $note ?: ($projectLink ? 'Link Project: ' . $projectLink : ($gdrive ? 'Link Drive: ' . $gdrive : '-')),
            'file_name' => $fileNameLabel,
            'file_url' => $fileUrlLabel,
            'submitted_at' => $now,
            'is_late' => 0,
            'score' => null,
            'teacher_feedback' => null,
            'graded_at' => null,
            'updated_at' => $now,
        ];

        $legacy = DB::table('submissions')
            ->where('assignment_id', (int) $tugas)
            ->where('student_user_id', $user?->id)
            ->first();

        if ($legacy) {
            DB::table('submissions')->where('id', $legacy->id)->update($legacyPayload);
        } else {
            $legacyPayload['created_at'] = $now;
            DB::table('submissions')->insert($legacyPayload);
        }

        return response()->json([
            'ok' => true,
            'message' => 'Tugas berhasil dikonfirmasi dan dikumpulkan! Menunggu pemeriksaan guru.',
            'submission' => $this->formatSubmission($sub->id),
        ]);
    }

    /**
     * Unduh / preview aman file lampiran dari storage privat.
     */
    public function servePrivateFile(int $fileId): StreamedResponse
    {
        $user = Auth::user();
        if (!$user) {
            abort(403);
        }

        $fileRow = DB::table('assignment_submission_files')->where('id', $fileId)->first();
        if (!$fileRow) {
            abort(404);
        }

        $sub = DB::table('assignment_submissions')->where('id', $fileRow->assignment_submission_id)->first();
        if (!$sub) {
            abort(404);
        }

        $isOwner = (int) $sub->student_user_id === (int) $user->id;
        $isTeacherOrAdmin = DB::table('role_user as ru')
            ->join('roles as r', 'r.id', '=', 'ru.role_id')
            ->where('ru.user_id', $user->id)
            ->whereIn('r.name', ['teacher', 'admin', 'superadmin', 'super_admin', 'principal'])
            ->exists();

        if (!$isOwner && !$isTeacherOrAdmin) {
            abort(403, 'Anda tidak memiliki akses ke berkas ini.');
        }

        if (!Storage::disk('local')->exists($fileRow->file_path)) {
            abort(404, 'Berkas tidak ditemukan di penyimpanan.');
        }

        return Storage::disk('local')->response($fileRow->file_path, $fileRow->original_name);
    }

    private function getOrCreateSubmission(int $tugas, $user): object
    {
        $existing = DB::table('assignment_submissions')
            ->where('assignment_id', $tugas)
            ->where('student_user_id', $user?->id)
            ->first();

        if ($existing) {
            return $existing;
        }

        $className = 'X RPL 1';
        if ($user) {
            $enroll = DB::table('student_enrollments as se')
                ->join('class_groups as cg', 'cg.id', '=', 'se.class_group_id')
                ->where('se.student_user_id', $user->id)
                ->where('se.status', 'active')
                ->select('cg.name')
                ->first();
            if ($enroll && $enroll->name) {
                $className = $enroll->name;
            }
        }

        $now = now();
        $id = DB::table('assignment_submissions')->insertGetId([
            'assignment_id' => $tugas,
            'student_user_id' => $user?->id,
            'student_name' => $user?->name ?? 'Siswa',
            'class_name' => $className,
            'status' => 'draft',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return DB::table('assignment_submissions')->where('id', $id)->first();
    }

    private function formatSubmission(int $submissionId): ?array
    {
        $sub = DB::table('assignment_submissions')->where('id', $submissionId)->first();
        if (!$sub) {
            return null;
        }

        $files = DB::table('assignment_submission_files')
            ->where('assignment_submission_id', $sub->id)
            ->orderBy('id')
            ->get()
            ->map(fn ($f) => [
                'id' => (int) $f->id,
                'original_name' => $f->original_name,
                'file_size' => (int) $f->file_size,
                'mime_type' => $f->mime_type,
                'download_url' => route('tugas.file.serve', ['fileId' => $f->id], false),
            ])
            ->values()
            ->toArray();

        return [
            'id' => (int) $sub->id,
            'assignment_id' => (int) $sub->assignment_id,
            'status' => $sub->status,
            'is_late' => (bool) ($sub->is_late ?? false),
            'late_minutes' => (int) ($sub->late_minutes ?? 0),
            'gdrive_link' => $sub->gdrive_link ?? '',
            'project_link' => $sub->project_link ?? '',
            'student_note' => $sub->student_note ?? '',
            'teacher_feedback' => $sub->teacher_feedback ?? '',
            'score' => $sub->score !== null ? (int) $sub->score : null,
            'submitted_at' => $sub->submitted_at ? \Carbon\Carbon::parse($sub->submitted_at)->format('d M Y, H:i') : null,
            'reviewed_at' => $sub->reviewed_at ? \Carbon\Carbon::parse($sub->reviewed_at)->format('d M Y, H:i') : null,
            'files' => $files,
        ];
    }

    private function validateGdriveLink(?string $url): ?string
    {
        $trimmed = trim((string) $url);
        if ($trimmed === '') {
            return null;
        }

        if (!filter_var($trimmed, FILTER_VALIDATE_URL)) {
            return 'Format link Google Drive tidak valid. Pastikan diawali dengan https://';
        }

        $host = strtolower((string) parse_url($trimmed, PHP_URL_HOST));
        $allowedHosts = ['drive.google.com', 'docs.google.com'];
        if (!in_array($host, $allowedHosts, true)) {
            return 'Link eksternal hanya diizinkan dari domain drive.google.com atau docs.google.com.';
        }

        return null;
    }

    private function validateProjectLink(?string $url): ?string
    {
        $trimmed = trim((string) $url);
        if ($trimmed === '') {
            return null;
        }

        if (!filter_var($trimmed, FILTER_VALIDATE_URL)) {
            return 'Format link project tidak valid. Pastikan diawali dengan https://';
        }

        $scheme = strtolower((string) parse_url($trimmed, PHP_URL_SCHEME));
        if (!in_array($scheme, ['http', 'https'], true)) {
            return 'Link project harus menggunakan protokol http:// atau https://';
        }

        return null;
    }

    private function normalizeOptional(?string $val): ?string
    {
        $trimmed = trim((string) $val);
        return $trimmed === '' ? null : $trimmed;
    }
}
