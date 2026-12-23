<?php

namespace Database\Seeders;

use App\Domain\Academic\Models\AcademicYear;
use App\Domain\Academic\Models\ClassGroup;
use App\Domain\Academic\Models\Concentration;
use App\Domain\Academic\Models\GradeLevel;
use App\Domain\Academic\Models\Program;
use App\Domain\Academic\Models\Semester;
use App\Domain\Academic\Models\StudentEnrollment;
use App\Domain\Academic\Models\Subject;
use App\Domain\Identity\Enums\RoleEnum;
use App\Domain\Identity\Models\Permission;
use App\Domain\Identity\Models\Role;
use App\Domain\Identity\Models\User;
use App\Domain\Identity\Models\StudentProfile;
use App\Domain\Identity\Models\TeacherProfile;
use App\Domain\Identity\Models\ParentProfile;
use App\Domain\Learning\Models\CourseOffering;
use App\Domain\ParentPortal\Models\ParentStudentLink;
use App\Domain\School\Models\SchoolProfile;
use App\Domain\School\Models\SystemSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Roles
        $roles = [
            RoleEnum::SUPER_ADMIN->value => 'Super Admin',
            RoleEnum::SCHOOL_ADMIN->value => 'Admin Sekolah',
            RoleEnum::PRINCIPAL->value => 'Kepala Sekolah',
            RoleEnum::CURRICULUM_HEAD->value => 'Wakasek Kurikulum',
            RoleEnum::VOCATIONAL_HEAD->value => 'Kepala Program Keahlian',
            RoleEnum::TEACHER->value => 'Guru',
            RoleEnum::HOMEROOM_TEACHER->value => 'Wali Kelas',
            RoleEnum::STUDENT->value => 'Siswa',
            RoleEnum::PARENT->value => 'Orang Tua / Wali',
        ];

        $roleModels = [];
        foreach ($roles as $key => $name) {
            $roleModels[$key] = Role::firstOrCreate(['key' => $key], [
                'name' => $name,
                'description' => 'Peran pengguna ' . $name . ' SMK Mutuharjo',
            ]);
        }

        // 2. Seed Baseline Permissions
        $permissions = [
            'users.view' => 'Melihat daftar pengguna',
            'users.create' => 'Membuat akun pengguna baru',
            'users.update' => 'Memperbarui data akun pengguna',
            'users.deactivate' => 'Menonaktifkan akun pengguna',
            'academic.manage' => 'Mengelola tahun ajaran dan semester',
            'academic.view' => 'Melihat struktur akademik',
            'programs.manage' => 'Mengelola program keahlian',
            'classes.manage' => 'Mengelola rombongan belajar',
            'subjects.manage' => 'Mengelola mata pelajaran',
            'course.view' => 'Melihat tawaran kursus / mapel',
            'course.create' => 'Membuat tawaran kursus baru',
            'course.update' => 'Memperbarui konfigurasi kursus',
            'course.publish' => 'Mempublikasikan kursus',
            'lesson.manage' => 'Mengelola materi pembelajaran',
            'lesson.publish' => 'Mempublikasikan materi pembelajaran',
            'assignment.manage' => 'Mengelola tugas',
            'assignment.submit' => 'Mengumpulkan tugas siswa',
            'assignment.grade' => 'Menilai tugas siswa',
            'quiz.manage' => 'Mengelola bank soal dan ujian',
            'quiz.start' => 'Mengerjakan kuis / ujian',
            'quiz.answer' => 'Menjawab soal ujian',
            'quiz.review' => 'Meninjau hasil ujian',
            'quiz.release' => 'Merilis nilai ujian',
            'attendance.view' => 'Melihat absensi',
            'attendance.record' => 'Mencatat absensi harian',
            'attendance.correct' => 'Mengoreksi data absensi',
            'grades.view' => 'Melihat buku nilai',
            'grades.manage' => 'Menginput dan mengelola nilai',
            'grades.release' => 'Merilis nilai akhir ke siswa/wali',
            'parent_link.request' => 'Mengajukan relasi orang tua siswa',
            'parent_link.approve' => 'Menyetujui relasi orang tua siswa',
            'parent_link.revoke' => 'Mencabut relasi orang tua siswa',
            'reports.view' => 'Melihat laporan akademik',
            'reports.export' => 'Mengekspor laporan akademik',
            'announcements.manage' => 'Mengelola pengumuman sekolah',
            'notifications.view' => 'Melihat notifikasi sistem',
            'system.settings.manage' => 'Mengelola pengaturan sistem sekolah',
            'audit.view' => 'Melihat riwayat log audit',
        ];

        $permissionModels = [];
        foreach ($permissions as $key => $name) {
            $permissionModels[$key] = Permission::firstOrCreate(['key' => $key], [
                'name' => $name,
            ]);
        }

        // Assign Permissions to Roles
        $adminRole = $roleModels[RoleEnum::SCHOOL_ADMIN->value];
        $adminRole->permissions()->sync(array_values(array_map(fn($p) => $p->id, $permissionModels)));

        $teacherRole = $roleModels[RoleEnum::TEACHER->value];
        $teacherRole->permissions()->sync([
            $permissionModels['academic.view']->id,
            $permissionModels['course.view']->id,
            $permissionModels['lesson.manage']->id,
            $permissionModels['lesson.publish']->id,
            $permissionModels['assignment.manage']->id,
            $permissionModels['assignment.grade']->id,
            $permissionModels['quiz.manage']->id,
            $permissionModels['quiz.review']->id,
            $permissionModels['attendance.view']->id,
            $permissionModels['attendance.record']->id,
            $permissionModels['grades.view']->id,
            $permissionModels['grades.manage']->id,
            $permissionModels['notifications.view']->id,
        ]);

        $studentRole = $roleModels[RoleEnum::STUDENT->value];
        $studentRole->permissions()->sync([
            $permissionModels['course.view']->id,
            $permissionModels['assignment.submit']->id,
            $permissionModels['quiz.start']->id,
            $permissionModels['quiz.answer']->id,
            $permissionModels['attendance.view']->id,
            $permissionModels['grades.view']->id,
            $permissionModels['notifications.view']->id,
        ]);

        $parentRole = $roleModels[RoleEnum::PARENT->value];
        $parentRole->permissions()->sync([
            $permissionModels['attendance.view']->id,
            $permissionModels['grades.view']->id,
            $permissionModels['notifications.view']->id,
            $permissionModels['parent_link.request']->id,
        ]);

        // 3. School Profile Baseline
        SchoolProfile::firstOrCreate(['id' => 1], [
            'school_name' => 'SMK Mutuharjo',
            'school_code' => 'SMK-MUTU-01',
            'npsn' => '20312345',
            'address' => 'Jl. Pendidikan Kejuruan No. 45, Mutuharjo',
            'phone' => '(0271) 7890123',
            'email' => 'info@smkmutuharjo.sch.id',
            'website' => 'https://smkmutuharjo.sch.id',
            'is_verified' => false,
        ]);

        // 4. Base System Settings
        SystemSetting::set('academic_year_active', '2026/2027', 'Tahun Ajaran Aktif');
        SystemSetting::set('timezone', 'Asia/Jakarta', 'Timezone resmi sistem');

        // 5. Seed Real Academic Year & Semesters (Resolves November 2026 -> Semester Ganjil 2026/2027)
        $year2026 = AcademicYear::firstOrCreate(['name' => '2026/2027'], [
            'starts_on' => '2026-07-13',
            'ends_on' => '2027-06-25',
            'status' => 'active',
            'is_current' => true,
        ]);

        $semGanjil = Semester::firstOrCreate([
            'academic_year_id' => $year2026->id,
            'sequence' => 1,
        ], [
            'name' => 'Ganjil',
            'starts_on' => '2026-07-13',
            'ends_on' => '2026-12-18',
            'status' => 'active',
        ]);

        Semester::firstOrCreate([
            'academic_year_id' => $year2026->id,
            'sequence' => 2,
        ], [
            'name' => 'Genap',
            'starts_on' => '2027-01-04',
            'ends_on' => '2027-06-25',
            'status' => 'draft',
        ]);

        // 6. Seed Academic Vocational Structure (Program, Concentration, Grade, Subject, Class)
        $programPplg = Program::firstOrCreate(['code' => 'PPLG'], [
            'name' => 'Pengembangan Perangkat Lunak dan GIM',
            'description' => 'Program Keahlian PPLG',
            'is_active' => true,
        ]);

        $concRpl = Concentration::firstOrCreate(['program_id' => $programPplg->id, 'code' => 'RPL'], [
            'name' => 'Rekayasa Perangkat Lunak',
            'description' => 'Konsentrasi Keahlian RPL',
            'is_active' => true,
        ]);

        $grade10 = GradeLevel::firstOrCreate(['code' => 'X'], [
            'name' => 'Kelas X (Sepuluh)',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $subjectPemweb = Subject::firstOrCreate(['code' => 'PPLG-WEB'], [
            'name' => 'Pemrograman Web & Perangkat Bergerak',
            'category' => 'vocational',
            'is_active' => true,
        ]);

        $classX_Rpl1 = ClassGroup::firstOrCreate([
            'academic_year_id' => $year2026->id,
            'code' => 'X-RPL-1',
        ], [
            'grade_level_id' => $grade10->id,
            'concentration_id' => $concRpl->id,
            'name' => 'X RPL 1',
            'capacity' => 36,
            'status' => 'active',
        ]);

        // 7. Seed Baseline Users for Testing and Acceptance
        $defaultPassword = Hash::make('Password123!');

        // Super Admin
        $superAdmin = User::firstOrCreate(['username' => 'superadmin'], [
            'name' => 'Super Administrator',
            'email' => 'superadmin@smkmutuharjo.sch.id',
            'password' => $defaultPassword,
            'is_active' => true,
        ]);
        $superAdmin->roles()->syncWithoutDetaching([$roleModels[RoleEnum::SUPER_ADMIN->value]->id]);

        // School Admin
        $schoolAdmin = User::firstOrCreate(['username' => 'adminsekolah'], [
            'name' => 'Administrator Sekolah',
            'email' => 'admin@smkmutuharjo.sch.id',
            'password' => $defaultPassword,
            'is_active' => true,
        ]);
        $schoolAdmin->roles()->syncWithoutDetaching([$roleModels[RoleEnum::SCHOOL_ADMIN->value]->id]);

        // Kepala Sekolah
        $principal = User::firstOrCreate(['username' => 'kepsek'], [
            'name' => 'Drs. H. Mulyono, M.Pd.',
            'email' => 'kepsek@smkmutuharjo.sch.id',
            'password' => $defaultPassword,
            'is_active' => true,
        ]);
        $principal->roles()->syncWithoutDetaching([$roleModels[RoleEnum::PRINCIPAL->value]->id]);

        // Guru Budi (Pendidik RPL)
        $teacherBudi = User::firstOrCreate(['username' => 'gurubudi'], [
            'name' => 'Budi Santoso, S.Kom.',
            'email' => 'budi.santoso@smkmutuharjo.sch.id',
            'password' => $defaultPassword,
            'is_active' => true,
        ]);
        $teacherBudi->roles()->syncWithoutDetaching([$roleModels[RoleEnum::TEACHER->value]->id]);
        TeacherProfile::updateOrCreate(['user_id' => $teacherBudi->id], [
            'employee_number' => '198501012010011005',
            'nuptk' => '4234763665200023',
            'internal_code' => 'G-RPL-01',
            'employment_status' => 'tetap',
            'display_title' => 'Guru Kejuruan Rekayasa Perangkat Lunak',
        ]);

        // Guru Siti
        $teacherSiti = User::firstOrCreate(['username' => 'gurusiti'], [
            'name' => 'Siti Aminah, S.Pd.',
            'email' => 'siti.aminah@smkmutuharjo.sch.id',
            'password' => $defaultPassword,
            'is_active' => true,
        ]);
        $teacherSiti->roles()->syncWithoutDetaching([$roleModels[RoleEnum::TEACHER->value]->id]);
        TeacherProfile::updateOrCreate(['user_id' => $teacherSiti->id], [
            'employee_number' => '199002152015022001',
            'employment_status' => 'tetap',
            'display_title' => 'Guru Umum Bahasa Indonesia',
        ]);

        // Siswa Rizky
        $studentRizky = User::firstOrCreate(['username' => 'siswarizky'], [
            'name' => 'Rizky Pratama',
            'email' => 'rizky@siswa.smkmutuharjo.sch.id',
            'password' => $defaultPassword,
            'is_active' => true,
        ]);
        $studentRizky->roles()->syncWithoutDetaching([$roleModels[RoleEnum::STUDENT->value]->id]);
        StudentProfile::updateOrCreate(['user_id' => $studentRizky->id], [
            'student_number' => '20261001',
            'national_student_number' => '0081234567',
            'birth_date' => '2009-05-14',
            'gender' => 'L',
            'enrollment_date' => '2026-07-15',
            'profile_status' => 'active',
        ]);

        StudentEnrollment::updateOrCreate([
            'student_user_id' => $studentRizky->id,
            'academic_year_id' => $year2026->id,
        ], [
            'class_group_id' => $classX_Rpl1->id,
            'status' => 'active',
            'enrolled_on' => '2026-07-15',
        ]);

        // Siswa Maya
        $studentMaya = User::firstOrCreate(['username' => 'siswamaya'], [
            'name' => 'Maya Anggraini',
            'email' => 'maya@siswa.smkmutuharjo.sch.id',
            'password' => $defaultPassword,
            'is_active' => true,
        ]);
        $studentMaya->roles()->syncWithoutDetaching([$roleModels[RoleEnum::STUDENT->value]->id]);
        StudentProfile::updateOrCreate(['user_id' => $studentMaya->id], [
            'student_number' => '20261002',
            'national_student_number' => '0087654321',
            'birth_date' => '2009-08-20',
            'gender' => 'P',
            'enrollment_date' => '2026-07-15',
            'profile_status' => 'active',
        ]);

        StudentEnrollment::updateOrCreate([
            'student_user_id' => $studentMaya->id,
            'academic_year_id' => $year2026->id,
        ], [
            'class_group_id' => $classX_Rpl1->id,
            'status' => 'active',
            'enrolled_on' => '2026-07-15',
        ]);

        // Siswa Dimas (Siswa tanpa rombel)
        $studentDimas = User::firstOrCreate(['username' => 'siswadimas'], [
            'name' => 'Dimas Saputra',
            'email' => 'dimas@siswa.smkmutuharjo.sch.id',
            'password' => $defaultPassword,
            'is_active' => true,
        ]);
        $studentDimas->roles()->syncWithoutDetaching([$roleModels[RoleEnum::STUDENT->value]->id]);
        StudentProfile::updateOrCreate(['user_id' => $studentDimas->id], [
            'student_number' => '20261099',
            'national_student_number' => '0089998877',
            'birth_date' => '2009-11-12',
            'gender' => 'L',
            'enrollment_date' => '2026-07-15',
            'profile_status' => 'active',
        ]);

        // Orang Tua Bambang (Wali dari Rizky Pratama - Status: Approved)
        $parentBambang = User::firstOrCreate(['username' => 'walirizky'], [
            'name' => 'Bambang Pratama',
            'email' => 'bambang.pratama@gmail.com',
            'password' => $defaultPassword,
            'is_active' => true,
        ]);
        $parentBambang->roles()->syncWithoutDetaching([$roleModels[RoleEnum::PARENT->value]->id]);
        ParentProfile::updateOrCreate(['user_id' => $parentBambang->id], [
            'phone_number' => '081234567890',
            'preferred_contact_channel' => 'whatsapp',
        ]);

        // Link verified Bambang -> Rizky
        ParentStudentLink::updateOrCreate([
            'parent_user_id' => $parentBambang->id,
            'student_user_id' => $studentRizky->id,
        ], [
            'relationship_label' => 'Ayah',
            'verification_status' => 'approved',
            'requested_at' => now()->subDays(5),
            'verified_at' => now()->subDays(4),
            'verified_by' => $superAdmin->id,
            'verification_note' => 'Dokumen Kartu Keluarga terverifikasi resmi oleh Tata Usaha',
        ]);

        // Orang Tua Hendra (Wali baru tanpa siswa terverifikasi untuk uji Empty State & Pengajuan)
        $parentHendra = User::firstOrCreate(['username' => 'walihendra'], [
            'name' => 'Hendra Wijaya',
            'email' => 'hendra.wijaya@gmail.com',
            'password' => $defaultPassword,
            'is_active' => true,
        ]);
        $parentHendra->roles()->syncWithoutDetaching([$roleModels[RoleEnum::PARENT->value]->id]);
        ParentProfile::updateOrCreate(['user_id' => $parentHendra->id], [
            'phone_number' => '081298765432',
            'preferred_contact_channel' => 'whatsapp',
        ]);

        // Course Offerings
        $courseWeb = CourseOffering::firstOrCreate([
            'academic_year_id' => $year2026->id,
            'semester_id' => $semGanjil->id,
            'class_group_id' => $classX_Rpl1->id,
            'subject_id' => $subjectPemweb->id,
            'code' => 'WEB-X-RPL-1',
        ], [
            'title' => 'Pemrograman Web X RPL 1',
            'description' => 'Mata pelajaran kejuruan pemrograman web dasar dan frontend HTML/CSS/JS',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $courseWeb->teachers()->syncWithoutDetaching([
            $teacherBudi->id => ['is_primary' => true, 'assigned_by' => $superAdmin->id, 'assigned_at' => now()],
        ]);

        $courseWeb->students()->syncWithoutDetaching([
            $studentRizky->id => ['enrollment_source' => 'academic_sync', 'status' => 'active'],
            $studentMaya->id => ['enrollment_source' => 'academic_sync', 'status' => 'active'],
        ]);
    }
}
