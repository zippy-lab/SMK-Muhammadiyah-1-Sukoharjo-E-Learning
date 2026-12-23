<?php

namespace Tests\Feature;

use App\Domain\Academic\Models\AcademicYear;
use App\Domain\Academic\Models\Semester;
use App\Domain\Audit\Models\AuditLog;
use App\Domain\Identity\Enums\RoleEnum;
use App\Domain\Identity\Models\User;
use App\Domain\ParentPortal\Models\ParentStudentLink;
use App\Domain\School\Models\SchoolProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class FoundationAndAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_guest_is_redirected_to_login_when_accessing_dashboard(): void
    {
        $response = $this->get('/');
        $response->assertRedirect('/login');
    }

    public function test_login_screen_renders_successfully(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('SMK Mutuharjo Learning');
        $response->assertSee('Nama Pengguna atau Email');
    }

    public function test_user_can_login_with_valid_username_and_records_audit(): void
    {
        $response = $this->post('/login', [
            'login_id' => 'superadmin',
            'password' => 'Password123!',
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticated();

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'auth.login',
        ]);
    }

    public function test_user_cannot_login_with_invalid_credentials(): void
    {
        $response = $this->post('/login', [
            'login_id' => 'superadmin',
            'password' => 'WrongPassword!',
        ]);

        $response->assertSessionHasErrors('login_id');
        $this->assertGuest();
    }

    public function test_inactive_user_cannot_login(): void
    {
        $user = User::where('username', 'siswadimas')->first();
        $user->update(['is_active' => false]);

        $response = $this->post('/login', [
            'login_id' => 'siswadimas',
            'password' => 'Password123!',
        ]);

        $response->assertSessionHasErrors('login_id');
        $this->assertGuest();
    }

    public function test_super_admin_can_access_admin_portal(): void
    {
        $admin = User::where('username', 'superadmin')->first();

        $response = $this->actingAs($admin)->get('/admin/school-profile');
        $response->assertStatus(200);
        $response->assertSee('Konfigurasi Profil Satuan Pendidikan');
    }

    public function test_school_admin_can_access_admin_portal(): void
    {
        $admin = User::where('username', 'adminsekolah')->first();

        $response = $this->actingAs($admin)->get('/admin/school-profile');
        $response->assertStatus(200);
    }

    public function test_student_cannot_access_admin_portal(): void
    {
        $student = User::where('username', 'siswarizky')->first();

        $response = $this->actingAs($student)->get('/admin/school-profile');
        $response->assertStatus(403);
    }

    public function test_teacher_sees_scoped_dashboard(): void
    {
        $teacher = User::where('username', 'gurubudi')->first();

        $response = $this->actingAs($teacher)->get('/');
        $response->assertStatus(200);
        $response->assertSee('Ruang Kerja Pendidik');
        $response->assertSee('Budi Santoso, S.Kom.');
        $response->assertSee('Pemrograman Web X RPL 1');
    }

    public function test_student_sees_enrolled_courses(): void
    {
        $student = User::where('username', 'siswarizky')->first();

        $response = $this->actingAs($student)->get('/');
        $response->assertStatus(200);
        $response->assertSee('Portal Belajar Siswa');
        $response->assertSee('Rizky Pratama');
        $response->assertSee('Pemrograman Web X RPL 1');
    }

    public function test_parent_with_approved_link_sees_child_dashboard(): void
    {
        $parent = User::where('username', 'walirizky')->first();

        $response = $this->actingAs($parent)->get('/');
        $response->assertStatus(200);
        $response->assertSee('Portal Resmi Pemantauan Anak');
        $response->assertSee('Rizky Pratama');
        $response->assertSee('X RPL 1');
    }

    public function test_parent_cannot_view_unverified_student_data(): void
    {
        $parentHendra = User::where('username', 'walihendra')->first();

        $response = $this->actingAs($parentHendra)->get('/');
        $response->assertStatus(200);
        $response->assertSee('Belum Ada Siswa yang Terverifikasi');
        $response->assertDontSee('Pemrograman Web X RPL 1');
    }

    public function test_parent_link_workflow_submission_and_admin_approval(): void
    {
        $parentHendra = User::where('username', 'walihendra')->first();
        $admin = User::where('username', 'superadmin')->first();

        // 1. Parent submits request for student Maya (NIS: 20261002)
        Livewire::actingAs($parentHendra)
            ->test(\App\Livewire\Parent\LinkStudentManager::class)
            ->set('student_number', '20261002')
            ->set('relationship_label', 'Ayah')
            ->set('note', 'Permohonan verifikasi wali Maya')
            ->call('submitRequest')
            ->assertHasNoErrors()
            ->assertSee('Pengajuan hubungan dengan siswa Maya Anggraini berhasil dikirim');

        $this->assertDatabaseHas('parent_student_links', [
            'parent_user_id' => $parentHendra->id,
            'relationship_label' => 'Ayah',
            'verification_status' => 'pending',
        ]);

        $link = ParentStudentLink::where('parent_user_id', $parentHendra->id)->first();

        // 2. Admin approves the request
        Livewire::actingAs($admin)
            ->test(\App\Livewire\Admin\ParentLinkVerification::class)
            ->call('approve', $link->id)
            ->assertSee('Keterhubungan wali dengan siswa berhasil disetujui');

        $link->refresh();
        $this->assertEquals('approved', $link->verification_status);
        $this->assertNotNull($link->verified_at);

        // 3. Parent Hendra now has access to child Maya
        $response = $this->actingAs($parentHendra)->get('/');
        $response->assertStatus(200);
        $response->assertSee('Maya Anggraini');
        $response->assertSee('20261002');
    }

    public function test_revoked_link_immediately_denies_parent_access(): void
    {
        $parentBambang = User::where('username', 'walirizky')->first();
        $admin = User::where('username', 'superadmin')->first();

        $link = ParentStudentLink::where('parent_user_id', $parentBambang->id)->first();

        // Admin revokes link
        Livewire::actingAs($admin)
            ->test(\App\Livewire\Admin\ParentLinkVerification::class)
            ->call('revoke', $link->id)
            ->assertSee('Keterhubungan orang tua berhasil dicabut');

        $link->refresh();
        $this->assertEquals('revoked', $link->verification_status);

        // Parent Bambang now immediately loses access to student data
        $response = $this->actingAs($parentBambang)->get('/');
        $response->assertStatus(200);
        $response->assertSee('Belum Ada Siswa yang Terverifikasi');
        $response->assertDontSee('Pemrograman Web X RPL 1');
    }

    public function test_school_profile_livewire_saves_and_validates(): void
    {
        $admin = User::where('username', 'superadmin')->first();

        Livewire::actingAs($admin)
            ->test(\App\Livewire\Admin\SchoolProfileManager::class)
            ->set('school_name', 'SMK Mutuharjo Utama')
            ->set('npsn', '20399999')
            ->set('school_code', 'SMK-MUTU-02')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSee('Profil sekolah berhasil disimpan dan diperbarui.');

        $this->assertDatabaseHas('school_profiles', [
            'school_name' => 'SMK Mutuharjo Utama',
            'npsn' => '20399999',
        ]);
    }

    public function test_school_profile_verification_and_auto_reexamination(): void
    {
        $admin = User::where('username', 'superadmin')->first();

        // 1. Verify Profile
        Livewire::actingAs($admin)
            ->test(\App\Livewire\Admin\SchoolProfileManager::class)
            ->set('action_verification_notes', 'Diverifikasi dengan SK Izin Operasional Kemendikbud')
            ->call('verifyProfile')
            ->assertSee('Profil sekolah berhasil dinyatakan Terverifikasi Resmi.');

        $this->assertDatabaseHas('school_profiles', [
            'is_verified' => true,
            'verification_status' => 'verified',
            'verified_by_user_id' => $admin->id,
        ]);

        // 2. Changing critical identification (NPSN) triggers review status
        Livewire::actingAs($admin)
            ->test(\App\Livewire\Admin\SchoolProfileManager::class)
            ->set('npsn', '20388888')
            ->call('save')
            ->assertSee('Perlu Verifikasi Ulang');

        $this->assertDatabaseHas('school_profiles', [
            'npsn' => '20388888',
            'is_verified' => false,
            'verification_status' => 'needs_review',
        ]);
    }

    public function test_academic_period_manager_semester_activation_and_mutual_exclusion(): void
    {
        $admin = User::where('username', 'superadmin')->first();
        $year = AcademicYear::where('name', '2026/2027')->first();
        $semGanjil = Semester::where('academic_year_id', $year->id)->where('sequence', 1)->first();
        $semGenap = Semester::where('academic_year_id', $year->id)->where('sequence', 2)->first();

        // Activate Semester Genap
        Livewire::actingAs($admin)
            ->test(\App\Livewire\Admin\AcademicPeriodManager::class)
            ->call('activateSemester', $semGenap->id)
            ->assertSee('Semester Genap berhasil diaktifkan');

        $semGenap->refresh();
        $semGanjil->refresh();

        $this->assertEquals('active', $semGenap->status);
        $this->assertEquals('closed', $semGanjil->status);

        // Assert strictly only ONE active semester exists
        $activeCount = Semester::where('status', 'active')->count();
        $this->assertEquals(1, $activeCount);

        // Assert audit log recorded transaction
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'academic.semester.activate',
            'subject_id' => $semGenap->id,
        ]);
    }

    public function test_academic_period_manager_close_semester(): void
    {
        $admin = User::where('username', 'superadmin')->first();
        $sem = Semester::where('status', 'active')->first();

        Livewire::actingAs($admin)
            ->test(\App\Livewire\Admin\AcademicPeriodManager::class)
            ->call('initiateCloseSemester', $sem->id)
            ->set('closingNotes', 'Penutupan resmi pasca PAT')
            ->call('confirmCloseSemester')
            ->assertSee('resmi ditutup');

        $sem->refresh();
        $this->assertEquals('closed', $sem->status);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'academic.semester.close',
            'subject_id' => $sem->id,
        ]);
    }

    public function test_audit_logs_cannot_be_mutated(): void
    {
        $this->expectException(\BadMethodCallException::class);

        $log = AuditLog::create([
            'action' => 'test.immutable',
            'occurred_at' => now(),
        ]);

        $log->update(['reason' => 'Should fail']);
    }

    public function test_audit_logs_cannot_be_deleted(): void
    {
        $this->expectException(\BadMethodCallException::class);

        $log = AuditLog::create([
            'action' => 'test.immutable.delete',
            'occurred_at' => now(),
        ]);

        $log->delete();
    }

    public function test_audit_payload_redacts_sensitive_keys(): void
    {
        $log = AuditLog::log('user.secret_test', null, [
            'username' => 'testuser',
            'password' => 'secretPlainPassword',
            'remember_token' => 'abc123token',
        ], [
            'username' => 'testuser',
            'password' => 'newSecretPlainPassword',
            'api_token' => 'secretKeyXYZ',
        ], 'Testing redaction');

        $this->assertEquals('[TEREDAKSI/CONFIDENTIAL]', $log->before_data['password']);
        $this->assertEquals('[TEREDAKSI/CONFIDENTIAL]', $log->before_data['remember_token']);
        $this->assertEquals('[TEREDAKSI/CONFIDENTIAL]', $log->after_data['password']);
        $this->assertEquals('[TEREDAKSI/CONFIDENTIAL]', $log->after_data['api_token']);
        $this->assertEquals('testuser', $log->before_data['username']);
    }

    public function test_audit_logs_can_be_filtered(): void
    {
        $admin = User::where('username', 'superadmin')->first();

        AuditLog::log('school.test_event', null, null, null, 'Test audit filter reasoning');

        $response = $this->actingAs($admin)->get('/admin/audit-logs?search=test_event');
        $response->assertStatus(200);
        $response->assertSee('school.test_event');
    }

    public function test_cross_role_academic_synchronization(): void
    {
        $activeYear = AcademicYear::where('is_current', true)->first();
        $activeSemester = Semester::where('status', 'active')->first();

        $this->assertNotNull($activeYear);
        $this->assertNotNull($activeSemester);

        // Test as Principal, Teacher, Student, and Parent
        $usernames = ['kepsek', 'gurubudi', 'siswarizky', 'walirizky'];

        foreach ($usernames as $uname) {
            $user = User::where('username', $uname)->first();
            $response = $this->actingAs($user)->get('/');
            $response->assertStatus(200);

            // All roles receive identical academic year and semester via app header
            $response->assertSee('Tahun Ajaran ' . $activeYear->name);
            $response->assertSee('Semester ' . $activeSemester->name);
        }
    }
}
