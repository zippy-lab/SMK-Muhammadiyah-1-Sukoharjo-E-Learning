<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminAnnouncementController extends Controller
{
    public const ALLOWED_ROLES = ['murid', 'guru', 'wali_kelas', 'wali_murid'];
    public const ALLOWED_CATEGORIES = ['Akademik', 'Kegiatan Sekolah', 'Administrasi', 'Penting'];

    public function index(): JsonResponse
    {
        $classes = DB::table('class_groups')
            ->leftJoin('grade_levels', 'grade_levels.id', '=', 'class_groups.grade_level_id')
            ->leftJoin('concentrations', 'concentrations.id', '=', 'class_groups.concentration_id')
            ->select(
                'class_groups.id',
                'class_groups.name',
                'grade_levels.code as grade_code',
                'concentrations.code as concentration_code'
            )
            ->orderBy('grade_levels.sort_order')
            ->orderBy('class_groups.name')
            ->get();

        $classNamesById = $classes->pluck('name', 'id');

        $rows = DB::table('school_announcements')
            ->leftJoin('users', 'users.id', '=', 'school_announcements.created_by')
            ->select('school_announcements.*', 'users.name as creator_name')
            ->orderByDesc('school_announcements.is_pinned')
            ->orderByDesc('school_announcements.published_at')
            ->orderByDesc('school_announcements.id')
            ->get()
            ->map(function ($a) use ($classNamesById) {
                $roles = json_decode((string) $a->target_roles, true);
                $roles = is_array($roles) ? array_values($roles) : [];
                $classIds = $a->target_class_ids !== null ? json_decode((string) $a->target_class_ids, true) : null;
                $classIds = is_array($classIds) ? array_values(array_map('intval', $classIds)) : null;

                $classNames = $classIds
                    ? array_values(array_filter(array_map(fn ($id) => $classNamesById->get($id), $classIds)))
                    : [];

                // Auto-promote scheduled -> published when time has passed
                $status = $a->status;
                if ($status === 'scheduled' && $a->published_at && now()->gte(\Carbon\Carbon::parse($a->published_at))) {
                    $status = 'published';
                }

                return [
                    'id' => (int) $a->id,
                    'title' => $a->title,
                    'category' => $a->category,
                    'content' => $a->content,
                    'attachment_url' => $a->attachment_path ? Storage::disk('public')->url($a->attachment_path) : null,
                    'attachment_name' => $a->attachment_name,
                    'target_roles' => $roles,
                    'target_class_ids' => $classIds,
                    'target_class_names' => $classNames,
                    'is_pinned' => (bool) $a->is_pinned,
                    'status' => $status,
                    'published_at' => $a->published_at ? \Carbon\Carbon::parse($a->published_at)->format('Y-m-d\TH:i') : null,
                    'published_label' => $a->published_at ? \Carbon\Carbon::parse($a->published_at)->translatedFormat('d M Y, H:i') . ' WIB' : '-',
                    'expires_at' => $a->expires_at ? \Carbon\Carbon::parse($a->expires_at)->format('Y-m-d\TH:i') : null,
                    'creator_name' => $a->creator_name ?? 'Admin Sekolah',
                    'created_at' => $a->created_at,
                ];
            })
            ->values();

        return response()->json([
            'success' => true,
            'summary' => [
                'published' => $rows->where('status', 'published')->count(),
                'scheduled' => $rows->where('status', 'scheduled')->count(),
                'draft' => $rows->where('status', 'draft')->count(),
            ],
            'announcements' => $rows,
            'classes' => $classes,
        ]);
    }

    private function validatePayload(Request $request): array
    {
        // Strictly reject any attempt to target individual users
        if ($request->has('target_user_ids') || $request->has('user_ids') || $request->has('recipient_id')) {
            abort(422, 'Pengumuman tidak dapat dikirim ke akun perorangan.');
        }

        // Normalize JSON-encoded arrays from multipart/form-data
        if (is_string($request->input('target_roles'))) {
            $request->merge(['target_roles' => json_decode($request->input('target_roles'), true) ?? []]);
        }
        if (is_string($request->input('target_class_ids'))) {
            $raw = $request->input('target_class_ids');
            $request->merge(['target_class_ids' => ($raw === '' || $raw === 'null') ? null : (json_decode($raw, true) ?? null)]);
        }

        return $request->validate([
            'title' => 'required|string|max:180',
            'category' => 'required|in:' . implode(',', self::ALLOWED_CATEGORIES),
            'content' => 'required|string|max:10000',
            'target_roles' => 'required|array|min:1',
            'target_roles.*' => 'string|in:' . implode(',', self::ALLOWED_ROLES),
            'target_class_ids' => 'nullable|array',
            'target_class_ids.*' => 'integer|exists:class_groups,id',
            'is_pinned' => 'nullable|boolean',
            'status' => 'required|in:published,scheduled,draft',
            'published_at' => 'nullable|date',
            'expires_at' => 'nullable|date',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:2048',
        ], [
            'target_roles.required' => 'Pilih minimal 1 role penerima pengumuman.',
            'target_roles.min' => 'Pilih minimal 1 role penerima pengumuman.',
            'target_roles.*.in' => 'Role penerima tidak valid (hanya murid, guru, wali_kelas, wali_murid).',
            'target_class_ids.*.exists' => 'Salah satu kelas yang dipilih tidak ditemukan.',
        ]);
    }

    private function handleAttachment(Request $request, ?string $existingPath = null, ?string $existingName = null): array
    {
        if (!$request->hasFile('attachment')) {
            return [$existingPath, $existingName];
        }
        $file = $request->file('attachment');
        $ext = strtolower($file->getClientOriginalExtension());
        $filename = Str::uuid() . '.' . $ext;
        $path = $file->storeAs('announcement-attachments', $filename, 'public');
        return [$path, $file->getClientOriginalName()];
    }

    public function store(Request $request): JsonResponse
    {
        $v = $this->validatePayload($request);
        [$attPath, $attName] = $this->handleAttachment($request);

        $roles = array_values(array_unique($v['target_roles']));
        $needsClassScope = in_array('murid', $roles, true) || in_array('wali_murid', $roles, true) || in_array('wali_kelas', $roles, true);
        $classIds = ($needsClassScope && !empty($v['target_class_ids']))
            ? array_values(array_unique(array_map('intval', $v['target_class_ids'])))
            : null;

        $status = $v['status'];
        $publishedAt = null;
        if ($status === 'published') {
            $publishedAt = now();
        } elseif ($status === 'scheduled') {
            $publishedAt = !empty($v['published_at']) ? \Carbon\Carbon::parse($v['published_at']) : now()->addHour();
        }

        $now = now();
        DB::table('school_announcements')->insert([
            'title' => trim($v['title']),
            'category' => $v['category'],
            'content' => trim($v['content']),
            'attachment_path' => $attPath,
            'attachment_name' => $attName,
            'target_roles' => json_encode($roles),
            'target_class_ids' => $classIds !== null ? json_encode($classIds) : null,
            'is_pinned' => $request->boolean('is_pinned', false),
            'status' => $status,
            'published_at' => $publishedAt,
            'expires_at' => !empty($v['expires_at']) ? \Carbon\Carbon::parse($v['expires_at']) : null,
            'created_by' => Auth::id(),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        if ($status === 'published') {
            \App\Services\UserNotificationService::notifyAnnouncementAudience(
                trim($v['title']),
                trim($v['content']),
                $v['category'],
                $roles,
                $classIds
            );
        }

        return response()->json(['success' => true, 'message' => 'Pengumuman sekolah berhasil disimpan.']);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $existing = DB::table('school_announcements')->where('id', $id)->first();
        if (!$existing) {
            return response()->json(['success' => false, 'message' => 'Pengumuman tidak ditemukan.'], 404);
        }

        $v = $this->validatePayload($request);
        [$attPath, $attName] = $this->handleAttachment($request, $existing->attachment_path, $existing->attachment_name);

        $roles = array_values(array_unique($v['target_roles']));
        $needsClassScope = in_array('murid', $roles, true) || in_array('wali_murid', $roles, true) || in_array('wali_kelas', $roles, true);
        $classIds = ($needsClassScope && !empty($v['target_class_ids']))
            ? array_values(array_unique(array_map('intval', $v['target_class_ids'])))
            : null;

        $status = $v['status'];
        $publishedAt = $existing->published_at;
        if ($status === 'published') {
            $publishedAt = $existing->published_at ?: now();
        } elseif ($status === 'scheduled') {
            $publishedAt = !empty($v['published_at']) ? \Carbon\Carbon::parse($v['published_at']) : now()->addHour();
        } elseif ($status === 'draft') {
            $publishedAt = null;
        }

        DB::table('school_announcements')->where('id', $id)->update([
            'title' => trim($v['title']),
            'category' => $v['category'],
            'content' => trim($v['content']),
            'attachment_path' => $attPath,
            'attachment_name' => $attName,
            'target_roles' => json_encode($roles),
            'target_class_ids' => $classIds !== null ? json_encode($classIds) : null,
            'is_pinned' => $request->boolean('is_pinned', false),
            'status' => $status,
            'published_at' => $publishedAt,
            'expires_at' => !empty($v['expires_at']) ? \Carbon\Carbon::parse($v['expires_at']) : null,
            'updated_at' => now(),
        ]);

        if ($status === 'published' && $existing->status !== 'published') {
            \App\Services\UserNotificationService::notifyAnnouncementAudience(
                trim($v['title']),
                trim($v['content']),
                $v['category'],
                $roles,
                $classIds
            );
        }

        return response()->json(['success' => true, 'message' => 'Pengumuman sekolah berhasil diperbarui.']);
    }

    public function togglePin(int $id): JsonResponse
    {
        $existing = DB::table('school_announcements')->where('id', $id)->first();
        if (!$existing) {
            return response()->json(['success' => false, 'message' => 'Pengumuman tidak ditemukan.'], 404);
        }
        $next = !$existing->is_pinned;
        DB::table('school_announcements')->where('id', $id)->update(['is_pinned' => $next, 'updated_at' => now()]);
        return response()->json(['success' => true, 'message' => $next ? 'Pengumuman disematkan di atas dashboard.' : 'Sematan pengumuman dilepas.']);
    }

    public function destroy(int $id): JsonResponse
    {
        DB::table('school_announcements')->where('id', $id)->delete();
        return response()->json(['success' => true, 'message' => 'Pengumuman berhasil dihapus.']);
    }
}
