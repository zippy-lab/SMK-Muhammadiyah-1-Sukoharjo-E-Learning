<?php

namespace App\Http\Controllers;

use App\Domain\Academic\Models\AcademicYear;
use App\Domain\Academic\Models\Semester;
use App\Domain\Academic\Models\StudentEnrollment;
use App\Domain\Audit\Models\AuditLog;
use App\Domain\Identity\Enums\RoleEnum;
use App\Domain\Identity\Models\User;
use App\Domain\Learning\Models\CourseOffering;
use App\Domain\ParentPortal\Models\ParentStudentLink;
use App\Domain\School\Models\SchoolProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $school = SchoolProfile::current();
        $primaryRole = $user->primaryRole;

        // Current academic context strictly resolved from active database records
        $currentYear = AcademicYear::current();
        $currentSemester = Semester::current();

        // 1. Admin & Super Admin dynamic telemetry
        if ($user->hasRole(RoleEnum::SUPER_ADMIN) || $user->hasRole(RoleEnum::SCHOOL_ADMIN)) {
            $totalUsers = User::count();
            $activeUsers = User::where('is_active', true)->count();
            $inactiveUsers = User::where('is_active', false)->count();

            try {
                $dbVersionRaw = DB::selectOne('SELECT VERSION() as version')->version ?? '8.4.3';
                $dbVersion = 'MySQL ' . explode('-', $dbVersionRaw)[0];
                $dbStatus = 'Terkoneksi';
                $dbHealthy = true;
            } catch (\Exception $e) {
                $dbVersion = 'MySQL Terputus';
                $dbStatus = 'Gagal';
                $dbHealthy = false;
            }

            $auditCount = AuditLog::count();
            $latestAudit = AuditLog::latest('occurred_at')->first();
            $auditHealthy = true;
            $recentAudits = AuditLog::with('actor')->latest('occurred_at')->limit(5)->get();

            return view('pages.dashboard.admin', compact(
                'user',
                'school',
                'primaryRole',
                'currentYear',
                'currentSemester',
                'totalUsers',
                'activeUsers',
                'inactiveUsers',
                'dbVersion',
                'dbStatus',
                'dbHealthy',
                'auditCount',
                'auditHealthy',
                'latestAudit',
                'recentAudits'
            ));
        }

        // 2. School Leadership (Principal, Wakasek, Kaprog)
        if ($user->hasRole([RoleEnum::PRINCIPAL, RoleEnum::CURRICULUM_HEAD, RoleEnum::VOCATIONAL_HEAD])) {
            return view('pages.dashboard.leader', compact('user', 'school', 'primaryRole', 'currentYear', 'currentSemester'));
        }

        // 3. Teacher Workspace (Scoped strictly to authenticated teacher)
        if ($user->hasRole([RoleEnum::TEACHER, RoleEnum::HOMEROOM_TEACHER])) {
            $assignedCourses = CourseOffering::forTeacher($user->id)
                ->with(['classGroup', 'subject'])
                ->withCount('students')
                ->get();

            $courseCount = $assignedCourses->count();
            $totalStudentsTaught = $assignedCourses->sum('students_count');

            return view('pages.dashboard.teacher', compact(
                'user',
                'school',
                'primaryRole',
                'currentYear',
                'currentSemester',
                'assignedCourses',
                'courseCount',
                'totalStudentsTaught'
            ));
        }

        // 4. Student Portal (Scoped strictly to authenticated student)
        if ($user->hasRole(RoleEnum::STUDENT)) {
            $currentEnrollment = StudentEnrollment::where('student_user_id', $user->id)
                ->where('status', 'active')
                ->where('academic_year_id', $currentYear?->id ?? 0)
                ->with(['classGroup.concentration', 'classGroup.gradeLevel'])
                ->first();

            if (! $currentEnrollment) {
                $currentEnrollment = StudentEnrollment::where('student_user_id', $user->id)
                    ->where('status', 'active')
                    ->with(['classGroup.concentration', 'classGroup.gradeLevel'])
                    ->first();
            }

            $enrolledCourses = CourseOffering::forStudent($user->id)
                ->with(['classGroup', 'subject', 'teachers'])
                ->get();

            return view('pages.dashboard.student', compact(
                'user',
                'school',
                'primaryRole',
                'currentYear',
                'currentSemester',
                'currentEnrollment',
                'enrolledCourses'
            ));
        }

        // 5. Parent Portal (Scoped strictly to verified linked students)
        if ($user->hasRole(RoleEnum::PARENT)) {
            // Get all relationship records for this parent
            $allLinks = ParentStudentLink::where('parent_user_id', $user->id)
                ->with(['student.studentProfile'])
                ->get();

            // Approved & active links only
            $approvedLinks = $allLinks->filter(fn ($l) => $l->isApproved());
            $pendingLinks = $allLinks->where('verification_status', 'pending');
            $rejectedLinks = $allLinks->where('verification_status', 'rejected');
            $revokedLinks = $allLinks->filter(fn ($l) => $l->verification_status === 'revoked' || !is_null($l->revoked_at));

            // Determine active child selection
            $selectedStudentId = $request->query('child_id');
            $selectedLink = null;

            if ($approvedLinks->isNotEmpty()) {
                if ($selectedStudentId) {
                    $selectedLink = $approvedLinks->firstWhere('student_user_id', $selectedStudentId) ?? $approvedLinks->first();
                } else {
                    $selectedLink = $approvedLinks->first();
                }
            }

            // If a child is selected and approved, load their real academic data
            $childData = null;
            if ($selectedLink && $selectedLink->student) {
                $studentId = $selectedLink->student_user_id;

                $childEnrollment = StudentEnrollment::where('student_user_id', $studentId)
                    ->where('status', 'active')
                    ->with(['classGroup.concentration', 'classGroup.gradeLevel'])
                    ->first();

                $childCourses = CourseOffering::forStudent($studentId)
                    ->with(['classGroup', 'subject', 'teachers'])
                    ->get();

                $childData = [
                    'student' => $selectedLink->student,
                    'link' => $selectedLink,
                    'enrollment' => $childEnrollment,
                    'courses' => $childCourses,
                ];
            }

            return view('pages.dashboard.parent', compact(
                'user',
                'school',
                'primaryRole',
                'currentYear',
                'currentSemester',
                'allLinks',
                'approvedLinks',
                'pendingLinks',
                'rejectedLinks',
                'revokedLinks',
                'selectedLink',
                'childData'
            ));
        }

        return view('pages.dashboard.general', compact('user', 'school', 'primaryRole', 'currentYear', 'currentSemester'));
    }
}
