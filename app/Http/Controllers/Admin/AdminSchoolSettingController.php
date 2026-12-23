<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminSchoolSettingController extends Controller
{
    public function index(): JsonResponse
    {
        $rows = DB::table('school_settings')->get();
        $map = [];
        $latest = null;
        foreach ($rows as $r) {
            $map[$r->key] = $r->value;
            if ($r->updated_at && (!$latest || $r->updated_at > $latest->updated_at)) {
                $latest = $r;
            }
        }

        $updatedByName = null;
        if ($latest && $latest->updated_by) {
            $updatedByName = DB::table('users')->where('id', $latest->updated_by)->value('name');
        }

        return response()->json([
            'success' => true,
            'settings' => [
                'school_name' => $map['school_name'] ?? 'SMK Muhammadiyah 1 Sukoharjo',
                'npsn' => $map['npsn'] ?? '',
                'address' => $map['address'] ?? '',
                'email' => $map['email'] ?? '',
                'phone' => $map['phone'] ?? '',
                'principal_name' => $map['principal_name'] ?? '',
                'principal_nip' => $map['principal_nip'] ?? '',
                'logo_url' => $map['logo_url'] ?? '/images/logo-smk-mutuharjo.png',
                'academic_year' => $map['academic_year'] ?? '2026/2027',
                'semester' => $map['semester'] ?? 'Gasal',
                'semester_start_date' => $map['semester_start_date'] ?? '2026-08-17',
                'kkm_default' => (int) ($map['kkm_default'] ?? 75),
                'min_attendance_percent' => (int) ($map['min_attendance_percent'] ?? 75),
            ],
            'audit' => [
                'updated_by' => $updatedByName ?? 'Sistem Default',
                'updated_at' => $latest && $latest->updated_at
                    ? \Carbon\Carbon::parse($latest->updated_at)->translatedFormat('d M Y, H:i') . ' WIB'
                    : '-',
            ],
        ]);
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'school_name' => 'required|string|max:150',
            'npsn' => 'nullable|string|max:32',
            'address' => 'nullable|string|max:300',
            'email' => 'nullable|email|max:120',
            'phone' => 'nullable|string|max:40',
            'principal_name' => 'nullable|string|max:120',
            'principal_nip' => 'nullable|string|max:50',
            'academic_year' => 'required|string|max:20',
            'semester' => 'required|in:Gasal,Genap',
            'semester_start_date' => 'nullable|date',
            'kkm_default' => 'required|integer|min:1|max:100',
            'min_attendance_percent' => 'required|integer|min:1|max:100',
            'logo' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $groups = [
            'school_name' => 'identity',
            'npsn' => 'identity',
            'address' => 'identity',
            'email' => 'identity',
            'phone' => 'identity',
            'principal_name' => 'identity',
            'principal_nip' => 'identity',
            'academic_year' => 'calendar',
            'semester' => 'calendar',
            'semester_start_date' => 'calendar',
            'kkm_default' => 'academic',
            'min_attendance_percent' => 'academic',
        ];

        $now = now();
        $adminId = Auth::id();

        foreach ($groups as $key => $group) {
            DB::table('school_settings')->updateOrInsert(
                ['key' => $key],
                [
                    'value' => isset($validated[$key]) ? (string) $validated[$key] : '',
                    'group' => $group,
                    'updated_by' => $adminId,
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );
        }

        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $ext = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension());
            if ($ext === 'jpeg') $ext = 'jpg';
            $filename = 'logo-' . Str::uuid() . '.' . $ext;
            $path = $file->storeAs('school-branding', $filename, 'public');
            $logoUrl = Storage::disk('public')->url($path);

            DB::table('school_settings')->updateOrInsert(
                ['key' => 'logo_url'],
                [
                    'value' => $logoUrl,
                    'group' => 'identity',
                    'updated_by' => $adminId,
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Pengaturan sekolah berhasil disimpan.',
        ]);
    }
}
