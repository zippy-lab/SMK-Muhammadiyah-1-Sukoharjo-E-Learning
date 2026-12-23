<?php

namespace App\Http\Controllers\Teacher;

use App\Domain\Learning\Models\PembelajaranKelas;
use App\Domain\Learning\Models\TeacherCourse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Teacher\SaveCoursePublishRequest;
use App\Services\TeacherScheduleDateService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

class TeacherCoursePublishController extends Controller
{
    public function save(SaveCoursePublishRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $userId = auth()->id();
        $clientKey = trim($validated['client_key']);
        $slug = Str::slug($validated['judul']) ?: $clientKey;
        $classes = $validated['classes'] ?? [];
        $targetText = count($classes) > 0
            ? implode(', ', array_map(fn ($c) => $c['code'], $classes))
            : 'Belum ada kelas';

        $course = TeacherCourse::withTrashed()
            ->where('client_key', $clientKey)
            ->when($userId, fn ($q) => $q->where(fn ($sub) => $sub->where('teacher_user_id', $userId)->orWhereNull('teacher_user_id')))
            ->first();

        $modules = $validated['modules'] ?? ($course?->modules_json ?? []);
        $modulCount = $validated['modul_count'] ?? (is_array($modules) ? count($modules) : 0);
        $itemCount = $validated['item_count'] ?? 0;

        if ($course) {
            $course->update([
                'judul' => $validated['judul'],
                'deskripsi' => $validated['deskripsi'] ?? '',
                'status' => $validated['status'],
                'kelas_target' => $targetText,
                'total_siswa' => $validated['total_siswa'] ?? 0,
                'modul_count' => $modulCount,
                'item_count' => $itemCount,
                'modules_json' => is_array($modules) ? $modules : [],
            ]);
        } else {
            $course = TeacherCourse::create([
                'teacher_user_id' => $userId,
                'client_key' => $clientKey,
                'judul' => $validated['judul'],
                'deskripsi' => $validated['deskripsi'] ?? '',
                'status' => $validated['status'],
                'kelas_target' => $targetText,
                'total_siswa' => $validated['total_siswa'] ?? 0,
                'modul_count' => $modulCount,
                'item_count' => $itemCount,
                'modules_json' => is_array($modules) ? $modules : [],
                'trash_retention_days' => 7,
            ]);
        }

        // Sinkronkan pivot pembelajaran_kelas
        $selectedCodes = array_map(fn ($c) => $c['code'], $classes);
        PembelajaranKelas::where('course_client_key', $clientKey)
            ->when(!empty($selectedCodes), fn ($q) => $q->whereNotIn('class_code', $selectedCodes))
            ->delete();

        if (empty($selectedCodes)) {
            PembelajaranKelas::where('course_client_key', $clientKey)->delete();
        }

        $savedReleases = [];
        $releaseMode = $validated['release_mode'];
        $sessionIndex = (int) ($validated['schedule_session_index'] ?? 0);
        $tz = config('app.timezone', 'Asia/Jakarta');
        $teacherDatesByClass = $userId ? TeacherScheduleDateService::getScheduleDatesForTeacher($userId) : [];

        foreach ($classes as $cls) {
            $code = $cls['code'];
            $availableFrom = null;
            $scheduleLabel = $cls['schedule_label'] ?? null;

            $selectedDate = $cls['selected_date'] ?? ($validated['selected_date'] ?? null);
            if (!$selectedDate && !empty($cls['available_from'])) {
                $selectedDate = substr((string) $cls['available_from'], 0, 10);
            }

            if ($selectedDate && $userId) {
                $matched = TeacherScheduleDateService::validateDateForTeacher(
                    $userId,
                    $code,
                    (string) $selectedDate,
                    $cls['start_time'] ?? null
                );
                if ($matched) {
                    $availableFrom = $matched['available_from'];
                    $scheduleLabel = $matched['schedule_label'];
                }
            }

            if (!$availableFrom) {
                $classDates = $teacherDatesByClass[$code] ?? [];
                if (!empty($classDates)) {
                    $picked = $classDates[$sessionIndex] ?? $classDates[0];
                    $availableFrom = Carbon::parse($picked['available_from'], $tz);
                    $scheduleLabel = $picked['short_label'];
                } else {
                    $resolved = PembelajaranKelas::resolveNextScheduleForClass($code, null, $sessionIndex);
                    $availableFrom = $resolved['available_from'];
                    $scheduleLabel = $scheduleLabel ?: $resolved['schedule_label'];
                }
            }

            $effectiveStatus = $validated['status'] === 'Draf'
                ? 'Draf'
                : ($availableFrom->greaterThan(now($tz)) ? 'Terjadwal' : 'Terbit');

            $record = PembelajaranKelas::updateOrCreate(
                [
                    'course_client_key' => $clientKey,
                    'class_code' => $code,
                ],
                [
                    'teacher_course_id' => $course->id,
                    'course_slug' => $slug,
                    'course_title' => $validated['judul'],
                    'status' => $effectiveStatus,
                    'release_mode' => 'schedule',
                    'available_from' => $availableFrom,
                    'schedule_label' => $scheduleLabel,
                    'created_by' => $userId,
                ]
            );

            $savedReleases[] = [
                'class_code' => $record->class_code,
                'status' => $record->status,
                'release_mode' => $record->release_mode,
                'available_from' => $record->available_from?->toIso8601String(),
                'schedule_label' => $record->schedule_label,
                'is_unlocked' => $record->isUnlocked(),
            ];
        }

        return response()->json([
            'success' => true,
            'message' => 'Pengaturan penerbitan & jadwal akses berhasil disimpan.',
            'releases' => $savedReleases,
        ]);
    }
}
