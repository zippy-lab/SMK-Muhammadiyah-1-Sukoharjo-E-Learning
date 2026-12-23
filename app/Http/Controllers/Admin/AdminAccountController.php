<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class AdminAccountController extends Controller
{
    private function encryptPassword(string $plain): string
    {
        return Crypt::encryptString($plain);
    }

    private function decryptPassword(?string $cipher): ?string
    {
        if (!$cipher) return null;
        try {
            return Crypt::decryptString($cipher);
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function index(): JsonResponse
    {
        $hasStudentProfiles = Schema::hasTable('student_profiles');
        $hasTeacherProfiles = Schema::hasTable('teacher_profiles');
        $hasParentProfiles = Schema::hasTable('parent_profiles');
        $hasParentStudent = Schema::hasTable('parent_student');
        $hasEnrollments = Schema::hasTable('student_enrollments') && Schema::hasTable('class_groups');

        $roleRows = DB::table('role_user')
            ->join('roles', 'roles.id', '=', 'role_user.role_id')
            ->select('role_user.user_id', 'roles.name as role_name')
            ->get()
            ->groupBy('user_id');

        $studentProfiles = $hasStudentProfiles
            ? DB::table('student_profiles')->get()->keyBy('user_id')
            : collect();
        $teacherProfiles = $hasTeacherProfiles
            ? DB::table('teacher_profiles')->get()->keyBy('user_id')
            : collect();
        $parentProfiles = $hasParentProfiles
            ? DB::table('parent_profiles')->get()->keyBy('user_id')
            : collect();

        $studentClasses = collect();
        $classesList = [];
        if ($hasEnrollments) {
            $studentClasses = DB::table('student_enrollments')
                ->join('class_groups', 'class_groups.id', '=', 'student_enrollments.class_group_id')
                ->where('student_enrollments.status', 'active')
                ->select('student_enrollments.student_user_id', 'class_groups.id as class_group_id', 'class_groups.name as class_name')
                ->get()
                ->keyBy('student_user_id');

            $classesList = DB::table('class_groups')
                ->orderBy('name')
                ->select('id', 'name')
                ->get()
                ->map(fn ($c) => ['id' => (int) $c->id, 'name' => $c->name])
                ->values()
                ->toArray();
        }

        $pivotRows = $hasParentStudent ? DB::table('parent_student')->get() : collect();
        $allUsers = User::orderBy('name')->get();
        $usersById = $allUsers->keyBy('id');

        $linksByParent = $pivotRows->groupBy('parent_id');
        $linksByStudent = $pivotRows->groupBy('student_id');

        $students = [];
        $teachers = [];
        $parents = [];

        foreach ($allUsers as $u) {
            $roles = ($roleRows->get($u->id) ?? collect())->pluck('role_name')->map(fn ($r) => strtolower($r))->toArray();

            $isStudent = in_array('student', $roles, true) || in_array('siswa', $roles, true);
            $isTeacher = in_array('teacher', $roles, true) || in_array('homeroom_teacher', $roles, true) || in_array('guru', $roles, true) || in_array('wali_kelas', $roles, true) || in_array('wali kelas', $roles, true);
            $isParent = in_array('parent', $roles, true) || in_array('orang_tua', $roles, true) || in_array('wali', $roles, true) || in_array('orang tua / wali', $roles, true);

            if ($isStudent) {
                $sp = $studentProfiles->get($u->id);
                $clsRow = $studentClasses->get($u->id);
                $cls = $clsRow?->class_name ?? 'Belum ada kelas';
                $clsId = $clsRow?->class_group_id ? (int) $clsRow->class_group_id : null;
                $linkedParents = ($linksByStudent->get($u->id) ?? collect())->map(function ($lnk) use ($usersById) {
                    $pu = $usersById->get($lnk->parent_id);
                    if (!$pu) return null;
                    return [
                        'id' => (int) $pu->id,
                        'name' => $pu->name,
                        'username' => $pu->username,
                        'relationship' => $lnk->relationship ?: 'Wali',
                    ];
                })->filter()->values()->toArray();

                $students[] = [
                    'id' => (int) $u->id,
                    'role_group' => 'siswa',
                    'name' => $u->name,
                    'gender' => $u->gender ?? ($sp?->gender ?? 'L'),
                    'username' => $u->username,
                    'email' => $u->email,
                    'is_active' => (bool) $u->is_active,
                    'plain_password' => $this->decryptPassword($u->account_password_encrypted ?? null),
                    'nisn' => $sp?->national_student_number ?: ($sp?->student_number ?: '-'),
                    'class_group_id' => $clsId,
                    'class_name' => $cls,
                    'linked_parents' => $linkedParents,
                ];
            }

            if ($isTeacher) {
                $tp = $teacherProfiles->get($u->id);
                $teachers[] = [
                    'id' => (int) $u->id,
                    'role_group' => 'guru',
                    'name' => $u->name,
                    'gender' => $u->gender ?? 'L',
                    'username' => $u->username,
                    'email' => $u->email,
                    'is_active' => (bool) $u->is_active,
                    'plain_password' => $this->decryptPassword($u->account_password_encrypted ?? null),
                    'nip' => $tp?->employee_number ?: ($tp?->nuptk ?: '-'),
                    'internal_code' => $tp?->internal_code ?: '',
                    'display_title' => $tp?->display_title ?: 'Guru Pengampu',
                ];
            }

            if ($isParent) {
                $pp = $parentProfiles->get($u->id);
                $linkedStudents = ($linksByParent->get($u->id) ?? collect())->map(function ($lnk) use ($usersById, $studentProfiles, $studentClasses) {
                    $su = $usersById->get($lnk->student_id);
                    if (!$su) return null;
                    $sp = $studentProfiles->get($su->id);
                    return [
                        'id' => (int) $su->id,
                        'name' => $su->name,
                        'username' => $su->username,
                        'nisn' => $sp?->national_student_number ?: ($sp?->student_number ?: '-'),
                        'class_name' => $studentClasses->get($su->id)?->class_name ?? 'Belum ada kelas',
                        'relationship' => $lnk->relationship ?: 'Wali',
                    ];
                })->filter()->values()->toArray();

                $parents[] = [
                    'id' => (int) $u->id,
                    'role_group' => 'wali',
                    'name' => $u->name,
                    'gender' => $u->gender ?? 'L',
                    'username' => $u->username,
                    'email' => $u->email,
                    'is_active' => (bool) $u->is_active,
                    'plain_password' => $this->decryptPassword($u->account_password_encrypted ?? null),
                    'phone' => $pp?->phone_number ?: '-',
                    'relationship' => $linkedStudents[0]['relationship'] ?? 'Wali',
                    'linked_students' => $linkedStudents,
                ];
            }
        }

        return response()->json([
            'success' => true,
            'siswa' => $students,
            'guru' => $teachers,
            'wali' => $parents,
            'classes' => $classesList,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'role_group' => 'required|in:siswa,guru,wali',
            'name' => 'required|string|max:150',
            'gender' => 'nullable|in:L,P',
            'username' => 'required|string|max:100|unique:users,username',
            'email' => 'nullable|email|max:150|unique:users,email',
            'password' => 'required|string|min:6|max:100',
            'nisn' => ['nullable', 'string', 'max:50', Rule::unique('student_profiles', 'national_student_number')],
            'class_group_id' => 'nullable|required_if:role_group,siswa|integer|exists:class_groups,id',
            'nip' => ['nullable', 'string', 'max:50', Rule::unique('teacher_profiles', 'employee_number')],
            'internal_code' => ['nullable', 'string', 'max:50', Rule::unique('teacher_profiles', 'internal_code')],
            'display_title' => 'nullable|string|max:150',
            'phone' => 'nullable|string|max:30',
            'relationship' => 'nullable|string|max:50',
            'linked_student_ids' => 'nullable|array',
            'linked_student_ids.*' => 'integer|exists:users,id',
            'linked_parent_ids' => 'nullable|array',
            'linked_parent_ids.*' => 'integer|exists:users,id',
        ], [
            'class_group_id.required_if' => 'Pilih kelas siswa terlebih dahulu. Jika kelas belum tersedia, buat kelas di menu Manajemen Kelas & Jurusan.',
            'class_group_id.exists' => 'Kelas yang dipilih tidak ditemukan di Manajemen Kelas.',
            'nip.unique' => 'NIP / NBM sudah digunakan oleh akun guru lain.',
            'internal_code.unique' => 'Kode Guru sudah digunakan oleh akun guru lain.',
            'nisn.unique' => 'NISN sudah digunakan oleh akun siswa lain.',
        ]);

        $email = $validated['email'] ?: ($validated['username'] . '@smkmutuharjo.sch.id');
        $gender = $validated['gender'] ?? 'L';
        $user = User::create([
            'name' => $validated['name'],
            'gender' => $gender,
            'username' => $validated['username'],
            'email' => $email,
            'password' => Hash::make($validated['password']),
            'account_password_encrypted' => $this->encryptPassword($validated['password']),
            'is_active' => true,
        ]);

        $roleNameMap = [
            'siswa' => ['Siswa', 'student', 'siswa'],
            'guru' => ['Guru', 'teacher', 'guru'],
            'wali' => ['Orang Tua / Wali', 'parent', 'orang_tua', 'wali'],
        ];
        $roleRow = DB::table('roles')->whereIn('name', $roleNameMap[$validated['role_group']])->first();
        if ($roleRow) {
            DB::table('role_user')->updateOrInsert(['user_id' => $user->id, 'role_id' => $roleRow->id]);
        }

        if ($validated['role_group'] === 'siswa' && Schema::hasTable('student_profiles')) {
            DB::table('student_profiles')->updateOrInsert(
                ['user_id' => $user->id],
                [
                    'student_number' => $validated['nisn'] ?: ('NIS-' . $user->id),
                    'national_student_number' => $validated['nisn'] ?: null,
                    'gender' => $gender,
                    'profile_status' => 'active',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
            if ($request->filled('class_group_id')) {
                $this->syncStudentClass($user->id, (int) $validated['class_group_id']);
            }
            if ($request->has('linked_parent_ids')) {
                $this->syncStudentParents($user->id, $validated['linked_parent_ids'] ?? [], $validated['relationship'] ?? 'Wali');
            }
        } elseif ($validated['role_group'] === 'guru' && Schema::hasTable('teacher_profiles')) {
            DB::table('teacher_profiles')->updateOrInsert(
                ['user_id' => $user->id],
                [
                    'employee_number' => $validated['nip'] ?: null,
                    'internal_code' => !empty($validated['internal_code']) ? strtoupper(trim($validated['internal_code'])) : null,
                    'display_title' => !empty($validated['display_title']) ? trim($validated['display_title']) : null,
                    'employment_status' => 'active',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        } elseif ($validated['role_group'] === 'wali') {
            if (Schema::hasTable('parent_profiles')) {
                DB::table('parent_profiles')->updateOrInsert(
                    ['user_id' => $user->id],
                    [
                        'phone_number' => $validated['phone'] ?: null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
            if ($request->has('linked_student_ids')) {
                $this->syncParentStudents($user->id, $validated['linked_student_ids'] ?? [], $validated['relationship'] ?? 'Wali');
            }
        }

        return response()->json([
            'success' => true,
            'message' => "Akun \"{$user->name}\" berhasil dibuat.",
            'user_id' => $user->id,
        ]);
    }

    public function update(Request $request, User $user): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'gender' => 'nullable|in:L,P',
            'username' => ['required', 'string', 'max:100', Rule::unique('users', 'username')->ignore($user->id)],
            'email' => ['nullable', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => 'nullable|string|min:6|max:100',
            'role_group' => 'nullable|in:siswa,guru,wali',
            'nisn' => ['nullable', 'string', 'max:50', Rule::unique('student_profiles', 'national_student_number')->ignore($user->id, 'user_id')],
            'nip' => ['nullable', 'string', 'max:50', Rule::unique('teacher_profiles', 'employee_number')->ignore($user->id, 'user_id')],
            'internal_code' => ['nullable', 'string', 'max:50', Rule::unique('teacher_profiles', 'internal_code')->ignore($user->id, 'user_id')],
            'display_title' => 'nullable|string|max:150',
            'phone' => 'nullable|string|max:30',
            'class_group_id' => 'nullable|integer|exists:class_groups,id',
            'relationship' => 'nullable|string|max:50',
            'linked_student_ids' => 'nullable|array',
            'linked_student_ids.*' => 'integer|exists:users,id',
            'linked_parent_ids' => 'nullable|array',
            'linked_parent_ids.*' => 'integer|exists:users,id',
        ], [
            'nip.unique' => 'NIP / NBM sudah digunakan oleh akun guru lain.',
            'internal_code.unique' => 'Kode Guru sudah digunakan oleh akun guru lain.',
            'nisn.unique' => 'NISN sudah digunakan oleh akun siswa lain.',
        ]);

        $updateData = [
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'] ?? $user->email,
        ];
        if (!empty($validated['gender'])) {
            $updateData['gender'] = $validated['gender'];
        }
        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
            $updateData['account_password_encrypted'] = $this->encryptPassword($validated['password']);
        }
        $user->update($updateData);

        $roleGroup = $validated['role_group'] ?? null;
        $isSiswaRole = $roleGroup === 'siswa' || ($roleGroup === null && $request->filled('nisn'));
        $isGuruRole = $roleGroup === 'guru' || ($roleGroup === null && ($request->filled('nip') || $request->filled('internal_code') || $request->filled('display_title')));

        if ($isSiswaRole && ($request->has('nisn') || !empty($validated['gender'])) && Schema::hasTable('student_profiles')) {
            $spExisting = DB::table('student_profiles')->where('user_id', $user->id)->first();
            if ($spExisting) {
                $spUpdate = ['updated_at' => now()];
                if ($request->has('nisn')) {
                    $spUpdate['national_student_number'] = $validated['nisn'] ?: null;
                }
                if (!empty($validated['gender'])) {
                    $spUpdate['gender'] = $validated['gender'];
                }
                DB::table('student_profiles')
                    ->where('user_id', $user->id)
                    ->update($spUpdate);
            } elseif (!empty($validated['nisn']) || !empty($validated['gender'])) {
                DB::table('student_profiles')->insert([
                    'user_id' => $user->id,
                    'student_number' => ($validated['nisn'] ?? null) ?: $user->username,
                    'national_student_number' => $validated['nisn'] ?? null,
                    'gender' => $validated['gender'] ?? 'L',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        if ($isGuruRole && ($request->has('nip') || $request->has('internal_code') || $request->has('display_title')) && Schema::hasTable('teacher_profiles')) {
            $tpExisting = DB::table('teacher_profiles')->where('user_id', $user->id)->first();
            $tpData = [
                'updated_at' => now(),
            ];
            if ($request->has('nip')) {
                $tpData['employee_number'] = $validated['nip'] ?: null;
            }
            if ($request->has('internal_code')) {
                $tpData['internal_code'] = !empty($validated['internal_code']) ? strtoupper(trim($validated['internal_code'])) : null;
            }
            if ($request->has('display_title')) {
                $tpData['display_title'] = !empty($validated['display_title']) ? trim($validated['display_title']) : null;
            }
            if ($tpExisting) {
                DB::table('teacher_profiles')->where('user_id', $user->id)->update($tpData);
            } else {
                $tpData['user_id'] = $user->id;
                $tpData['employment_status'] = 'active';
                $tpData['created_at'] = now();
                DB::table('teacher_profiles')->insert($tpData);
            }
        }

        if (($roleGroup === 'wali' || ($roleGroup === null && $request->filled('phone'))) && $request->has('phone') && Schema::hasTable('parent_profiles')) {
            $ppExisting = DB::table('parent_profiles')->where('user_id', $user->id)->first();
            if ($ppExisting) {
                DB::table('parent_profiles')
                    ->where('user_id', $user->id)
                    ->update([
                        'phone_number' => $validated['phone'] ?: null,
                        'updated_at' => now(),
                    ]);
            } elseif (!empty($validated['phone'])) {
                DB::table('parent_profiles')->insert([
                    'user_id' => $user->id,
                    'phone_number' => $validated['phone'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        if ($isSiswaRole && $request->has('class_group_id')) {
            $classId = !empty($validated['class_group_id']) ? (int) $validated['class_group_id'] : null;
            $this->syncStudentClass($user->id, $classId);
        }

        if ($request->has('linked_student_ids')) {
            $this->syncParentStudents($user->id, $validated['linked_student_ids'] ?? [], $validated['relationship'] ?? 'Wali');
        }
        if ($request->has('linked_parent_ids')) {
            $this->syncStudentParents($user->id, $validated['linked_parent_ids'] ?? [], $validated['relationship'] ?? 'Wali');
        }

        return response()->json([
            'success' => true,
            'message' => "Akun \"{$user->name}\" berhasil diperbarui.",
        ]);
    }

    public function destroy(Request $request, User $user): JsonResponse
    {
        if ($request->user() && (int) $request->user()->id === (int) $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak dapat menghapus akun yang sedang digunakan.',
            ], 422);
        }

        $name = $user->name;
        DB::transaction(function () use ($user) {
            if (Schema::hasTable('role_user')) {
                DB::table('role_user')->where('user_id', $user->id)->delete();
            }
            if (Schema::hasTable('parent_student')) {
                DB::table('parent_student')->where('parent_id', $user->id)->orWhere('student_id', $user->id)->delete();
            }
            if (Schema::hasTable('student_enrollments')) {
                DB::table('student_enrollments')->where('student_user_id', $user->id)->delete();
            }
            if (Schema::hasTable('class_group_homeroom_assignments')) {
                DB::table('class_group_homeroom_assignments')->where('teacher_user_id', $user->id)->delete();
            }
            if (Schema::hasTable('student_profiles')) {
                DB::table('student_profiles')->where('user_id', $user->id)->delete();
            }
            if (Schema::hasTable('teacher_profiles')) {
                DB::table('teacher_profiles')->where('user_id', $user->id)->delete();
            }
            if (Schema::hasTable('parent_profiles')) {
                DB::table('parent_profiles')->where('user_id', $user->id)->delete();
            }
            $user->delete();
        });

        return response()->json([
            'success' => true,
            'message' => "Akun \"{$name}\" berhasil dihapus.",
        ]);
    }

    private function syncStudentClass(int $studentUserId, ?int $classGroupId): void
    {
        if (!Schema::hasTable('student_enrollments') || !Schema::hasTable('class_groups')) {
            return;
        }

        if ($classGroupId === null) {
            DB::table('student_enrollments')
                ->where('student_user_id', $studentUserId)
                ->where('status', 'active')
                ->update([
                    'status' => 'inactive',
                    'ended_on' => now()->toDateString(),
                    'updated_at' => now(),
                ]);
            return;
        }

        $cls = DB::table('class_groups')->where('id', $classGroupId)->first();
        if (!$cls) {
            return;
        }

        $academicYearId = $cls->academic_year_id ?? (DB::table('academic_years')->where('is_active', true)->value('id') ?? 1);
        $now = now();

        // Gunakan updateOrInsert karena ada unique constraint (student_user_id, academic_year_id)
        $existing = DB::table('student_enrollments')
            ->where('student_user_id', $studentUserId)
            ->where('academic_year_id', $academicYearId)
            ->first();

        if ($existing) {
            DB::table('student_enrollments')
                ->where('id', $existing->id)
                ->update([
                    'class_group_id' => $classGroupId,
                    'status' => 'active',
                    'ended_on' => null,
                    'updated_at' => $now,
                ]);
        } else {
            DB::table('student_enrollments')->insert([
                'student_user_id' => $studentUserId,
                'academic_year_id' => $academicYearId,
                'class_group_id' => $classGroupId,
                'status' => 'active',
                'enrolled_on' => $now->toDateString(),
                'ended_on' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function resetPassword(Request $request, User $user): JsonResponse
    {
        $validated = $request->validate([
            'password' => 'required|string|min:6|max:100',
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
            'account_password_encrypted' => $this->encryptPassword($validated['password']),
        ]);

        return response()->json([
            'success' => true,
            'message' => "Kata sandi untuk \"{$user->name}\" berhasil direset.",
        ]);
    }

    public function toggleActive(User $user): JsonResponse
    {
        if (Auth::id() === $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak dapat menonaktifkan akun Anda sendiri.',
            ], 422);
        }

        $newState = !$user->is_active;
        $user->update(['is_active' => $newState]);

        return response()->json([
            'success' => true,
            'is_active' => $newState,
            'message' => "Akun \"{$user->name}\" kini " . ($newState ? 'Aktif' : 'Nonaktif') . '.',
        ]);
    }

    private function syncParentStudents(int $parentId, array $studentIds, string $relationship = 'Wali'): void
    {
        if (!Schema::hasTable('parent_student')) return;

        $studentIds = array_values(array_unique(array_map('intval', $studentIds)));
        DB::table('parent_student')
            ->where('parent_id', $parentId)
            ->when(!empty($studentIds), fn ($q) => $q->whereNotIn('student_id', $studentIds))
            ->delete();
        if (empty($studentIds)) {
            DB::table('parent_student')->where('parent_id', $parentId)->delete();
        }

        $now = now();
        foreach ($studentIds as $sid) {
            DB::table('parent_student')->updateOrInsert(
                ['parent_id' => $parentId, 'student_id' => $sid],
                ['relationship' => $relationship, 'updated_at' => $now, 'created_at' => $now]
            );
        }
    }

    private function syncStudentParents(int $studentId, array $parentIds, string $relationship = 'Wali'): void
    {
        if (!Schema::hasTable('parent_student')) return;

        $parentIds = array_values(array_unique(array_map('intval', $parentIds)));
        DB::table('parent_student')
            ->where('student_id', $studentId)
            ->when(!empty($parentIds), fn ($q) => $q->whereNotIn('parent_id', $parentIds))
            ->delete();
        if (empty($parentIds)) {
            DB::table('parent_student')->where('student_id', $studentId)->delete();
        }

        $now = now();
        foreach ($parentIds as $pid) {
            DB::table('parent_student')->updateOrInsert(
                ['parent_id' => $pid, 'student_id' => $studentId],
                ['relationship' => $relationship, 'updated_at' => $now, 'created_at' => $now]
            );
        }
    }

    public function downloadTemplate(Request $request)
    {
        $role = in_array($request->query('role'), ['siswa', 'guru', 'wali'], true) ? $request->query('role') : 'siswa';
        $activeClasses = Schema::hasTable('class_groups')
            ? DB::table('class_groups')->orderBy('name')->pluck('name')->all()
            : [];
        $sampleClass = $activeClasses[0] ?? 'X RPL 1';
        $sampleClass2 = $activeClasses[1] ?? $sampleClass;

        $templates = [
            'siswa' => [
                'filename' => 'template-impor-siswa.xlsx',
                'headers' => ['nama_lengkap', 'jenis_kelamin', 'nisn', 'username', 'email', 'kelas', 'password_awal'],
                'widths' => [28, 16, 16, 20, 34, 16, 18],
                'rows' => [
                    ['Ahmad Fauzi', 'L', '0089991111', 'siswaahmad', 'ahmad@siswa.smkmutuharjo.sch.id', $sampleClass, 'Mutu12345'],
                    ['Siti Aminah', 'P', '0089992222', 'siswasiti', 'siti@siswa.smkmutuharjo.sch.id', $sampleClass2, 'Mutu12345'],
                ],
                'guide' => [
                    ['Kolom', 'Wajib', 'Keterangan'],
                    ['nama_lengkap', 'Ya', 'Nama lengkap siswa sesuai data sekolah.'],
                    ['jenis_kelamin', 'Ya', 'Isi L untuk Laki-laki atau P untuk Perempuan (menentukan avatar siswa).'],
                    ['nisn', 'Ya', 'NISN unik siswa (format teks/angka, jangan duplikat).'],
                    ['username', 'Ya', 'Username login unik tanpa spasi (huruf kecil disarankan).'],
                    ['email', 'Opsional', 'Email aktif siswa. Kosongkan jika belum ada.'],
                    ['kelas', 'Ya', 'Harus sesuai dengan nama kelas di Manajemen Kelas: ' . (count($activeClasses) > 0 ? implode(', ', $activeClasses) : '(Belum ada kelas — buat dulu di Manajemen Kelas)')],
                    ['password_awal', 'Opsional', 'Minimal 6 karakter. Tersimpan terenkripsi untuk cetak kartu login. Jika dikosongkan akan dibuatkan otomatis.'],
                ],
            ],
            'guru' => [
                'filename' => 'template-impor-guru.xlsx',
                'headers' => ['nama_lengkap', 'jenis_kelamin', 'kode_guru', 'nip', 'jabatan', 'username', 'email', 'password_awal'],
                'widths' => [30, 16, 16, 22, 24, 20, 34, 18],
                'rows' => [
                    ['Drs. Joko Susilo', 'L', 'GR001', '198001012005011001', 'Guru Pengampu', 'gurujoko', 'joko@guru.smkmutuharjo.sch.id', 'Mutu12345'],
                ],
                'guide' => [
                    ['Kolom', 'Wajib', 'Keterangan'],
                    ['nama_lengkap', 'Ya', 'Nama lengkap guru beserta gelar jika ada.'],
                    ['jenis_kelamin', 'Ya', 'Isi L untuk Laki-laki atau P untuk Perempuan (menentukan avatar guru).'],
                    ['kode_guru', 'Opsional', 'Kode unik guru untuk referensi penjadwalan pelajaran (contoh: GR001 / G-RPL-01).'],
                    ['nip', 'Opsional', 'NIP/NBM guru (format teks/angka).'],
                    ['jabatan', 'Opsional', 'Jabatan atau mapel pengampu (contoh: Guru Pengampu / Guru RPL).'],
                    ['username', 'Ya', 'Username login unik tanpa spasi.'],
                    ['email', 'Opsional', 'Email resmi guru.'],
                    ['password_awal', 'Opsional', 'Minimal 6 karakter. Tersimpan terenkripsi untuk cetak kartu login. Jika dikosongkan akan dibuatkan otomatis.'],
                ],
            ],
            'wali' => [
                'filename' => 'template-impor-wali.xlsx',
                'headers' => ['nama_lengkap', 'jenis_kelamin', 'no_hp', 'username', 'email', 'nisn_anak', 'password_awal'],
                'widths' => [28, 16, 18, 20, 34, 28, 18],
                'rows' => [
                    ['Slamet Riyadi', 'L', '081234567890', 'walislamet', 'slamet@wali.smkmutuharjo.sch.id', '0081234567, 0089991111', 'Mutu12345'],
                ],
                'guide' => [
                    ['Kolom', 'Wajib', 'Keterangan'],
                    ['nama_lengkap', 'Ya', 'Nama lengkap orang tua / wali murid.'],
                    ['jenis_kelamin', 'Ya', 'Isi L untuk Laki-laki atau P untuk Perempuan (menentukan avatar wali murid).'],
                    ['no_hp', 'Opsional', 'Nomor HP / WhatsApp aktif wali murid.'],
                    ['username', 'Ya', 'Username login unik tanpa spasi.'],
                    ['email', 'Opsional', 'Email aktif wali murid.'],
                    ['nisn_anak', 'Opsional', 'NISN siswa yang tertaut. Jika lebih dari satu anak, pisahkan dengan tanda koma.'],
                    ['password_awal', 'Opsional', 'Minimal 6 karakter. Tersimpan terenkripsi untuk cetak kartu login. Jika dikosongkan akan dibuatkan otomatis.'],
                ],
            ],
        ];

        $cfg = $templates[$role];
        $filename = $cfg['filename'];

        if (!class_exists(\ZipArchive::class)) {
            $csvName = "template-impor-{$role}.csv";
            return response()->streamDownload(function () use ($cfg) {
                $out = fopen('php://output', 'w');
                fwrite($out, "\xEF\xBB\xBF");
                fputcsv($out, $cfg['headers']);
                foreach ($cfg['rows'] as $row) {
                    fputcsv($out, $row);
                }
                fclose($out);
            }, $csvName, [
                'Content-Type' => 'text/csv; charset=UTF-8',
            ]);
        }

        $xlsxBinary = $this->buildAccountTemplateXlsx($cfg['headers'], $cfg['rows'], $cfg['widths'], $cfg['guide']);

        return response($xlsxBinary, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Content-Length' => strlen($xlsxBinary),
            'Cache-Control' => 'max-age=0',
        ]);
    }

    private function buildAccountTemplateXlsx(array $headers, array $rows, array $widths, array $guideRows): string
    {
        $esc = fn (string $v): string => htmlspecialchars($v, ENT_XML1 | ENT_COMPAT, 'UTF-8');
        $colLetter = function (int $idx): string {
            $letter = '';
            $n = $idx;
            while ($n >= 0) {
                $letter = chr(($n % 26) + 65) . $letter;
                $n = intdiv($n, 26) - 1;
            }
            return $letter;
        };

        $buildSheetXml = function (array $allRows, array $colWidths, bool $hasHeaderStyle = true) use ($esc, $colLetter): string {
            $colsXml = '<cols>';
            foreach ($colWidths as $i => $w) {
                $colNum = $i + 1;
                $colsXml .= '<col min="' . $colNum . '" max="' . $colNum . '" width="' . $w . '" customWidth="1"/>';
            }
            $colsXml .= '</cols>';

            $rowsXml = '';
            foreach ($allRows as $rIdx => $row) {
                $rNum = $rIdx + 1;
                $ht = $rIdx === 0 ? '28' : '22';
                $rowsXml .= '<row r="' . $rNum . '" ht="' . $ht . '" customHeight="1">';
                foreach ($row as $cIdx => $val) {
                    $ref = $colLetter($cIdx) . $rNum;
                    $style = ($hasHeaderStyle && $rIdx === 0) ? '1' : (($rIdx % 2 === 0) ? '3' : '2');
                    $rowsXml .= '<c r="' . $ref . '" t="inlineStr" s="' . $style . '"><is><t>' . $esc((string) $val) . '</t></is></c>';
                }
                $rowsXml .= '</row>';
            }

            return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
                . $colsXml
                . '<sheetData>' . $rowsXml . '</sheetData>'
                . '</worksheet>';
        };

        $sheet1Xml = $buildSheetXml(array_merge([$headers], $rows), $widths, true);
        $sheet2Xml = $buildSheetXml($guideRows, [20, 12, 72], true);

        $stylesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="2">'
            . '<font><sz val="11"/><name val="Calibri"/><color rgb="FF1E293B"/></font>'
            . '<font><b/><sz val="11"/><name val="Calibri"/><color rgb="FFFFFFFF"/></font>'
            . '</fonts>'
            . '<fills count="4">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF1D4ED8"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFF8FAFC"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="2">'
            . '<border><left/><right/><top/><bottom/><diagonal/></border>'
            . '<border>'
            . '<left style="thin"><color rgb="FFCBD5E1"/></left>'
            . '<right style="thin"><color rgb="FFCBD5E1"/></right>'
            . '<top style="thin"><color rgb="FFCBD5E1"/></top>'
            . '<bottom style="thin"><color rgb="FFCBD5E1"/></bottom>'
            . '<diagonal/>'
            . '</border>'
            . '</borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="4">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment vertical="center" horizontal="left" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="3" borderId="1" xfId="0" applyFill="1" applyBorder="1" applyAlignment="1"><alignment vertical="center" wrapText="1"/></xf>'
            . '</cellXfs>'
            . '</styleSheet>';

        $contentTypesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet2.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '</Types>';

        $relsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';

        $workbookXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets>'
            . '<sheet name="Data Akun" sheetId="1" r:id="rId1"/>'
            . '<sheet name="Panduan Pengisian" sheetId="2" r:id="rId2"/>'
            . '</sheets>'
            . '</workbook>';

        $workbookRelsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet2.xml"/>'
            . '<Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';

        $tmpDir = storage_path('app/temp');
        if (!is_dir($tmpDir)) {
            mkdir($tmpDir, 0775, true);
        }
        $tmpFile = $tmpDir . DIRECTORY_SEPARATOR . 'tpl_acc_' . uniqid('', true) . '.xlsx';
        $zip = new \ZipArchive();
        $zip->open($tmpFile, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        $zip->addFromString('[Content_Types].xml', $contentTypesXml);
        $zip->addFromString('_rels/.rels', $relsXml);
        $zip->addFromString('xl/workbook.xml', $workbookXml);
        $zip->addFromString('xl/_rels/workbook.xml.rels', $workbookRelsXml);
        $zip->addFromString('xl/styles.xml', $stylesXml);
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheet1Xml);
        $zip->addFromString('xl/worksheets/sheet2.xml', $sheet2Xml);
        $zip->close();

        $binary = (string) file_get_contents($tmpFile);
        @unlink($tmpFile);
        return $binary;
    }

    public function printCards(Request $request)
    {
        $role = in_array($request->query('role'), ['siswa', 'guru', 'wali'], true) ? $request->query('role') : 'siswa';
        $classId = $request->query('class_id');
        $major = strtoupper(trim((string) $request->query('major', '')));
        $all = $this->index()->getData(true);
        $list = $all[$role] ?? [];
        $selectedClassName = null;

        if ($role === 'siswa') {
            if ($major !== '' && $major !== 'ALL') {
                $list = array_values(array_filter($list, function ($u) use ($major) {
                    return str_contains(strtoupper((string) ($u['class_name'] ?? '')), $major);
                }));
            }
            if (!empty($classId) && $classId !== 'all') {
                $list = array_values(array_filter($list, fn ($u) => (int) ($u['class_group_id'] ?? 0) === (int) $classId));
                $selectedClassName = DB::table('class_groups')->where('id', (int) $classId)->value('name');
            }
        }

        $settings = Schema::hasTable('school_settings')
            ? DB::table('school_settings')->pluck('value', 'key')->toArray()
            : [];

        $roleLabel = match ($role) {
            'guru' => 'Guru',
            'wali' => 'Wali Murid',
            default => 'Siswa',
        };

        return view('pages.admin.print-account-cards', [
            'role' => $role,
            'roleLabel' => $roleLabel,
            'selectedClassId' => $classId ?: 'all',
            'selectedClassName' => $selectedClassName,
            'classes' => $all['classes'] ?? [],
            'accounts' => array_values($list),
            'loginUrl' => url('/login'),
            'schoolName' => $settings['school_name'] ?? 'SMK Muhammadiyah 1 Sukoharjo',
            'logoUrl' => $settings['logo_url'] ?? '/images/logo-smk-mutuharjo.png',
        ]);
    }

    public function export(Request $request)
    {
        $role = in_array($request->query('role'), ['siswa', 'guru', 'wali'], true) ? $request->query('role') : 'siswa';
        $statusFilter = $request->query('status', 'all');
        $q = strtolower(trim((string) $request->query('q', '')));

        $all = $this->index()->getData(true);
        $list = $all[$role] ?? [];

        $filtered = array_filter($list, function ($u) use ($statusFilter, $q) {
            if ($statusFilter === 'active' && !$u['is_active']) return false;
            if ($statusFilter === 'inactive' && $u['is_active']) return false;
            if ($q !== '') {
                $hay = strtolower(implode(' ', array_filter([
                    $u['name'] ?? '',
                    $u['username'] ?? '',
                    $u['email'] ?? '',
                    $u['nisn'] ?? '',
                    $u['nip'] ?? '',
                    $u['internal_code'] ?? '',
                    $u['phone'] ?? '',
                    $u['class_name'] ?? '',
                ])));
                if (!str_contains($hay, $q)) return false;
            }
            return true;
        });

        $rows = [];
        if ($role === 'siswa') {
            $sheetTitle = 'Data Akun Siswa';
            $headers = ['No', 'Nama Lengkap', 'Jenis Kelamin', 'NISN', 'Kelas', 'Username', 'Password', 'Email', 'Status Akun', 'Wali Murid Terhubung'];
            $widths = [7, 28, 16, 16, 14, 18, 18, 34, 14, 30];
            $no = 1;
            foreach ($filtered as $u) {
                $parentsText = implode(', ', array_map(fn ($p) => $p['name'], $u['linked_parents'] ?? []));
                $rows[] = [
                    (string) ($no++),
                    (string) ($u['name'] ?? ''),
                    ($u['gender'] ?? 'L') === 'P' ? 'Perempuan (P)' : 'Laki-laki (L)',
                    (string) ($u['nisn'] ?? '-'),
                    (string) ($u['class_name'] ?? 'Belum ada kelas'),
                    (string) ($u['username'] ?? ''),
                    (string) ($u['plain_password'] ?? '(Belum tercatat)'),
                    (string) ($u['email'] ?? ''),
                    !empty($u['is_active']) ? 'Aktif' : 'Nonaktif',
                    $parentsText ?: '-',
                ];
            }
        } elseif ($role === 'guru') {
            $sheetTitle = 'Data Akun Guru';
            $headers = ['No', 'Nama Lengkap', 'Jenis Kelamin', 'Kode Guru', 'NIP', 'Username', 'Password', 'Email', 'Jabatan', 'Status Akun'];
            $widths = [7, 30, 16, 14, 22, 18, 18, 34, 32, 14];
            $no = 1;
            foreach ($filtered as $u) {
                $rows[] = [
                    (string) ($no++),
                    (string) ($u['name'] ?? ''),
                    ($u['gender'] ?? 'L') === 'P' ? 'Perempuan (P)' : 'Laki-laki (L)',
                    (string) (($u['internal_code'] ?? '') ?: '-'),
                    (string) ($u['nip'] ?? '-'),
                    (string) ($u['username'] ?? ''),
                    (string) ($u['plain_password'] ?? '(Belum tercatat)'),
                    (string) ($u['email'] ?? ''),
                    (string) ($u['display_title'] ?? 'Guru Pengampu'),
                    !empty($u['is_active']) ? 'Aktif' : 'Nonaktif',
                ];
            }
        } else {
            $sheetTitle = 'Data Akun Wali Murid';
            $headers = ['No', 'Nama Lengkap', 'Jenis Kelamin', 'Username', 'Password', 'Email', 'No. HP', 'Status Akun', 'Nama Siswa Terhubung'];
            $widths = [7, 28, 16, 18, 18, 34, 18, 14, 34];
            $no = 1;
            foreach ($filtered as $u) {
                $studentsText = implode(', ', array_map(fn ($s) => $s['name'] . ' (' . $s['class_name'] . ')', $u['linked_students'] ?? []));
                $rows[] = [
                    (string) ($no++),
                    (string) ($u['name'] ?? ''),
                    ($u['gender'] ?? 'L') === 'P' ? 'Perempuan (P)' : 'Laki-laki (L)',
                    (string) ($u['username'] ?? ''),
                    (string) ($u['plain_password'] ?? '(Belum tercatat)'),
                    (string) ($u['email'] ?? ''),
                    (string) ($u['phone'] ?? '-'),
                    !empty($u['is_active']) ? 'Aktif' : 'Nonaktif',
                    $studentsText ?: '-',
                ];
            }
        }

        $filename = "ekspor-akun-{$role}-" . now()->format('Ymd-His') . '.xlsx';
        $xlsxBinary = \App\Services\SimpleXlsxExporter::build($sheetTitle, $headers, $rows, $widths);

        return response($xlsxBinary, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Content-Length' => strlen($xlsxBinary),
            'Cache-Control' => 'max-age=0',
        ]);
    }

    public function previewImport(Request $request): JsonResponse
    {
        $request->validate([
            'role' => 'required|in:siswa,guru,wali',
            'file' => 'required|file|mimes:csv,txt,xlsx,xls|max:5120',
        ], [
            'file.mimes' => 'Format berkas harus berupa .xlsx, .xls, atau .csv.',
            'file.max' => 'Ukuran file maksimal adalah 5 MB.',
        ]);

        $role = $request->input('role');
        $file = $request->file('file');
        $ext = strtolower($file->getClientOriginalExtension());
        $rows = $ext === 'xlsx'
            ? $this->parseXlsxRows($file->getRealPath())
            : $this->parseCsvRows($file->getRealPath());

        if (count($rows) < 2) {
            return response()->json([
                'success' => false,
                'message' => 'Berkas kosong atau tidak memiliki baris data di bawah header.',
            ], 422);
        }

        $header = array_map(fn ($h) => strtolower(trim(preg_replace('/^\xEF\xBB\xBF/', '', (string) $h))), $rows[0]);
        $dataRows = array_slice($rows, 1);
        $parsedRows = [];

        foreach ($dataRows as $idx => $raw) {
            $lineNo = $idx + 2;
            if (count(array_filter($raw, fn ($c) => trim((string) $c) !== '')) === 0) {
                continue;
            }
            $assoc = ['line' => $lineNo];
            foreach ($header as $colIdx => $colName) {
                $assoc[$colName] = trim((string) ($raw[$colIdx] ?? ''));
            }
            $parsedRows[] = $assoc;
        }

        if (empty($parsedRows)) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada baris data yang dapat diproses di bawah header.',
            ], 422);
        }

        $validation = \App\Services\AdminImportValidator::validateAccountRows($role, $parsedRows);

        return response()->json([
            'success' => true,
            'has_errors' => count($validation['invalid_rows']) > 0,
            'total_rows' => count($validation['valid_rows']) + count($validation['invalid_rows']),
            'valid_count' => count($validation['valid_rows']),
            'invalid_count' => count($validation['invalid_rows']),
            'valid_rows' => $validation['valid_rows'],
            'invalid_rows' => $validation['invalid_rows'],
            'errors' => $validation['errors'],
        ]);
    }

    public function executeImport(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'role' => 'required|in:siswa,guru,wali',
            'rows' => 'required|array|min:1',
        ]);

        $role = $validated['role'];
        $roleNameMap = [
            'siswa' => ['Siswa', 'student', 'siswa'],
            'guru' => ['Guru', 'teacher', 'guru'],
            'wali' => ['Orang Tua / Wali', 'parent', 'orang_tua', 'wali'],
        ];
        $roleRow = DB::table('roles')->whereIn('name', $roleNameMap[$role])->first();

        DB::beginTransaction();
        try {
            $validation = \App\Services\AdminImportValidator::validateAccountRows($role, $validated['rows']);
            if (count($validation['invalid_rows']) > 0 || empty($validation['valid_rows'])) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Impor dibatalkan (All-or-Nothing). Perbaiki kesalahan pada data berikut sebelum mengimpor:',
                    'errors' => $validation['errors'],
                    'invalid_rows' => $validation['invalid_rows'],
                ], 422);
            }

            $importedCount = 0;
            $linkedCount = 0;
            $now = now();

            foreach ($validation['valid_rows'] as $row) {
                $username = $row['username'];
                $name = $row['name'];
                $email = $row['email'];
                $password = $row['password'];
                $gender = $row['gender'];

                $user = User::create([
                    'name' => $name,
                    'gender' => $gender,
                    'username' => $username,
                    'email' => $email,
                    'password' => Hash::make($password),
                    'account_password_encrypted' => $this->encryptPassword($password),
                    'is_active' => true,
                ]);

                if ($roleRow) {
                    DB::table('role_user')->updateOrInsert(['user_id' => $user->id, 'role_id' => $roleRow->id]);
                }

                if ($role === 'siswa' && Schema::hasTable('student_profiles')) {
                    $nisn = $row['nisn'];
                    DB::table('student_profiles')->updateOrInsert(
                        ['user_id' => $user->id],
                        [
                            'student_number' => $nisn ?: ('NIS-' . $user->id),
                            'national_student_number' => $nisn ?: null,
                            'gender' => $gender,
                            'profile_status' => 'active',
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]
                    );
                    $this->syncStudentClass($user->id, (int) $row['class_group_id']);
                } elseif ($role === 'guru' && Schema::hasTable('teacher_profiles')) {
                    $nip = $row['nip'];
                    $kodeGuru = $row['kode_guru'] ?? '';
                    $jabatan = $row['jabatan'];
                    DB::table('teacher_profiles')->updateOrInsert(
                        ['user_id' => $user->id],
                        [
                            'employee_number' => $nip ?: null,
                            'internal_code' => $kodeGuru !== '' ? strtoupper(trim($kodeGuru)) : null,
                            'display_title' => $jabatan ?: 'Guru Pengampu',
                            'employment_status' => 'active',
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]
                    );
                } elseif ($role === 'wali') {
                    if (Schema::hasTable('parent_profiles')) {
                        $noHp = $row['no_hp'];
                        DB::table('parent_profiles')->updateOrInsert(
                            ['user_id' => $user->id],
                            [
                                'phone_number' => $noHp ?: null,
                                'created_at' => $now,
                                'updated_at' => $now,
                            ]
                        );
                    }
                    $nisnAnakRaw = $row['nisn_anak'];
                    if ($nisnAnakRaw !== '' && Schema::hasTable('student_profiles') && Schema::hasTable('parent_student')) {
                        $nisns = array_filter(array_map('trim', explode(',', $nisnAnakRaw)));
                        foreach ($nisns as $childNisn) {
                            $studentUserId = DB::table('student_profiles')
                                ->where('national_student_number', $childNisn)
                                ->orWhere('student_number', $childNisn)
                                ->value('user_id');
                            if (!$studentUserId) {
                                throw new \RuntimeException("NISN anak '{$childNisn}' tidak ditemukan di data siswa.");
                            }
                            DB::table('parent_student')->updateOrInsert(
                                ['parent_id' => $user->id, 'student_id' => $studentUserId],
                                ['relationship' => 'Wali', 'created_at' => $now, 'updated_at' => $now]
                            );
                            $linkedCount++;
                        }
                    }
                }

                $importedCount++;
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'imported_count' => $importedCount,
                'linked_count' => $linkedCount,
                'message' => "Berhasil mengimpor {$importedCount} akun {$role}" . ($linkedCount > 0 ? " dan menautkan {$linkedCount} relasi anak." : '.'),
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Impor dibatalkan karena terjadi kesalahan: ' . $e->getMessage(),
                'errors' => [$e->getMessage()],
            ], 422);
        }
    }

    private function parseCsvRows(string $path): array
    {
        $rows = [];
        $handle = fopen($path, 'r');
        if (!$handle) return $rows;
        $firstLine = fgets($handle);
        $delim = ($firstLine !== false && substr_count($firstLine, ';') > substr_count($firstLine, ',')) ? ';' : ',';
        rewind($handle);
        while (($data = fgetcsv($handle, 0, $delim)) !== false) {
            $rows[] = $data;
        }
        fclose($handle);
        return $rows;
    }

    private function parseXlsxRows(string $path): array
    {
        $rows = [];
        if (!class_exists(\ZipArchive::class)) {
            return $this->parseCsvRows($path);
        }
        $zip = new \ZipArchive();
        if ($zip->open($path) !== true) {
            return $rows;
        }
        $sharedStrings = [];
        $ssXml = $zip->getFromName('xl/sharedStrings.xml');
        if ($ssXml !== false) {
            $xml = @simplexml_load_string($ssXml);
            if ($xml && isset($xml->si)) {
                foreach ($xml->si as $si) {
                    $sharedStrings[] = isset($si->t) ? (string) $si->t : implode('', array_map(fn ($r) => (string) $r->t, iterator_to_array($si->r ?? [])));
                }
            }
        }
        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        if ($sheetXml !== false) {
            $xml = @simplexml_load_string($sheetXml);
            if ($xml && isset($xml->sheetData->row)) {
                foreach ($xml->sheetData->row as $rowNode) {
                    $rowArr = [];
                    $maxIdx = -1;
                    foreach ($rowNode->c as $c) {
                        $cellRef = (string) ($c['r'] ?? '');
                        $colIdx = count($rowArr);
                        if (preg_match('/^([A-Z]+)\d+$/i', $cellRef, $m)) {
                            $letters = strtoupper($m[1]);
                            $idx = 0;
                            for ($i = 0, $len = strlen($letters); $i < $len; $i++) {
                                $idx = $idx * 26 + (ord($letters[$i]) - 64);
                            }
                            $colIdx = $idx - 1;
                        }
                        $type = (string) ($c['t'] ?? '');
                        $val = (string) ($c->v ?? '');
                        if ($type === 's' && isset($sharedStrings[(int) $val])) {
                            $val = $sharedStrings[(int) $val];
                        } elseif ($type === 'inlineStr' && isset($c->is->t)) {
                            $val = (string) $c->is->t;
                        }
                        $rowArr[$colIdx] = $val;
                        if ($colIdx > $maxIdx) {
                            $maxIdx = $colIdx;
                        }
                    }
                    $dense = [];
                    for ($i = 0; $i <= $maxIdx; $i++) {
                        $dense[$i] = $rowArr[$i] ?? '';
                    }
                    $rows[] = $dense;
                }
            }
        }
        $zip->close();
        return $rows;
    }
}
