<?php

namespace App\Livewire\Admin;

use App\Domain\Academic\Models\AcademicYear;
use App\Domain\Academic\Models\Semester;
use App\Domain\Audit\Models\AuditLog;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class AcademicPeriodManager extends Component
{
    public $academicYears;
    public ?int $selectedYearId = null;

    // Form inputs for new academic year
    public string $new_year_name = '';
    public string $new_year_start = '';
    public string $new_year_end = '';

    // Form inputs for new semester
    public ?int $create_sem_year_id = null;
    public string $create_sem_name = 'Ganjil';
    public int $create_sem_sequence = 1;
    public string $create_sem_start = '';
    public string $create_sem_end = '';

    // Closing Confirmation modal state
    public ?int $confirmCloseSemesterId = null;
    public ?string $closingNotes = '';
    public array $closingReadiness = [];

    public string $successMessage = '';
    public string $errorMessage = '';

    public function mount(): void
    {
        $this->loadData();
    }

    public function loadData(): void
    {
        $this->academicYears = AcademicYear::with('semesters')->orderByDesc('starts_on')->get();
        if (! $this->selectedYearId && $current = AcademicYear::current()) {
            $this->selectedYearId = $current->id;
        }
    }

    public function setCurrentYear(int $id): void
    {
        $this->authorizeAdmin();

        $year = AcademicYear::findOrFail($id);

        // Date validation: starts_on must be before ends_on
        if (Carbon::parse($year->starts_on)->greaterThanOrEqualTo(Carbon::parse($year->ends_on))) {
            $this->errorMessage = 'Tahun ajaran tidak valid: Tanggal mulai harus lebih awal daripada tanggal akhir.';
            return;
        }

        DB::transaction(function () use ($year) {
            AcademicYear::query()->update(['is_current' => false]);
            $year->update(['is_current' => true, 'status' => 'active']);

            AuditLog::log('academic.year.set_current', $year, null, $year->toArray(), 'Mengaktifkan tahun ajaran aktif: ' . $year->name);
        });

        $this->successMessage = 'Tahun ajaran aktif berhasil disetel ke ' . $year->name . '.';
        $this->errorMessage = '';
        $this->loadData();
    }

    public function activateSemester(int $semesterId): void
    {
        $this->authorizeAdmin();

        $targetSemester = Semester::with('academicYear')->findOrFail($semesterId);

        // Date sanity check
        if (Carbon::parse($targetSemester->starts_on)->greaterThanOrEqualTo(Carbon::parse($targetSemester->ends_on))) {
            $this->errorMessage = 'Periode tanggal semester tidak valid: Tanggal mulai harus mendahului tanggal selesai.';
            return;
        }

        // Database transaction guaranteeing mutual exclusivity of active semesters
        DB::transaction(function () use ($targetSemester) {
            // Lock table row to avoid race condition
            $lockedSemester = Semester::where('id', $targetSemester->id)->lockForUpdate()->first();
            $before = $lockedSemester->toArray();

            // Deactivate all other active semesters across the system or within year
            Semester::where('status', 'active')->where('id', '!=', $lockedSemester->id)->update(['status' => 'closed']);

            // Set target semester to active
            $lockedSemester->update(['status' => 'active']);

            // Also ensure parent academic year is set as current
            AcademicYear::query()->update(['is_current' => false]);
            $lockedSemester->academicYear->update(['is_current' => true, 'status' => 'active']);

            AuditLog::log(
                'academic.semester.activate',
                $lockedSemester,
                $before,
                $lockedSemester->toArray(),
                'Aktivasi Semester ' . $lockedSemester->name . ' (' . $lockedSemester->academicYear->name . ') melalui Atomic DB Transaction'
            );
        });

        $this->successMessage = 'Semester ' . $targetSemester->name . ' berhasil diaktifkan. Semua semester lain dinonaktifkan secara aman.';
        $this->errorMessage = '';
        $this->loadData();
    }

    public function initiateCloseSemester(int $semesterId): void
    {
        $this->authorizeAdmin();

        $semester = Semester::with('academicYear')->findOrFail($semesterId);
        $this->confirmCloseSemesterId = $semesterId;
        $this->closingNotes = '';

        // Calculate completeness readiness check
        // Check real course offerings in this semester
        $courseCount = DB::table('course_offerings')
            ->where('semester_id', $semesterId)
            ->count();

        $this->closingReadiness = [
            'semester_name' => $semester->name,
            'academic_year' => $semester->academicYear->name,
            'course_count' => $courseCount,
            'ends_on' => $semester->ends_on->format('d M Y'),
            'is_past_end_date' => now()->greaterThan($semester->ends_on),
        ];
    }

    public function cancelCloseSemester(): void
    {
        $this->confirmCloseSemesterId = null;
        $this->closingReadiness = [];
        $this->closingNotes = '';
    }

    public function confirmCloseSemester(): void
    {
        $this->authorizeAdmin();

        if (! $this->confirmCloseSemesterId) {
            return;
        }

        $semester = Semester::findOrFail($this->confirmCloseSemesterId);

        DB::transaction(function () use ($semester) {
            $before = $semester->toArray();
            $semester->update(['status' => 'closed']);

            AuditLog::log(
                'academic.semester.close',
                $semester,
                $before,
                $semester->toArray(),
                'Penutupan resmi Semester ' . $semester->name . '. Catatan: ' . ($this->closingNotes ?: 'Penutupan berkala periode akademik.')
            );
        });

        $this->successMessage = 'Semester ' . $semester->name . ' resmi ditutup.';
        $this->errorMessage = '';
        $this->cancelCloseSemester();
        $this->loadData();
    }

    public function setSemesterDraft(int $semesterId): void
    {
        $this->authorizeAdmin();

        $semester = Semester::findOrFail($semesterId);
        $before = $semester->toArray();

        $semester->update(['status' => 'draft']);

        AuditLog::log('academic.semester.draft', $semester, $before, $semester->toArray(), 'Mengubah semester ke status Draft/Terjadwal.');

        $this->successMessage = 'Status semester diubah menjadi Dijadwalkan / Draft.';
        $this->loadData();
    }

    public function createAcademicYear(): void
    {
        $this->authorizeAdmin();

        $this->validate([
            'new_year_name' => ['required', 'string', 'max:20', 'unique:academic_years,name'],
            'new_year_start' => ['required', 'date'],
            'new_year_end' => ['required', 'date', 'after:new_year_start'],
        ], [
            'new_year_name.required' => 'Nama tahun ajaran wajib diisi (contoh: 2027/2028).',
            'new_year_name.unique' => 'Tahun ajaran ini sudah terdaftar.',
            'new_year_end.after' => 'Tanggal akhir harus setelah tanggal mulai.',
        ]);

        $year = AcademicYear::create([
            'name' => $this->new_year_name,
            'starts_on' => $this->new_year_start,
            'ends_on' => $this->new_year_end,
            'status' => 'draft',
            'is_current' => false,
        ]);

        // Automatically prepare Ganjil & Genap draft semesters
        $start = Carbon::parse($this->new_year_start);
        $end = Carbon::parse($this->new_year_end);
        $midDate = $start->copy()->addMonths(5);

        Semester::create([
            'academic_year_id' => $year->id,
            'name' => 'Ganjil',
            'sequence' => 1,
            'starts_on' => $start->toDateString(),
            'ends_on' => $midDate->toDateString(),
            'status' => 'draft',
        ]);

        Semester::create([
            'academic_year_id' => $year->id,
            'name' => 'Genap',
            'sequence' => 2,
            'starts_on' => $midDate->copy()->addDays(14)->toDateString(),
            'ends_on' => $end->toDateString(),
            'status' => 'draft',
        ]);

        AuditLog::log('academic.year.create', $year, null, $year->toArray(), 'Membuat tahun ajaran baru: ' . $year->name);

        $this->reset(['new_year_name', 'new_year_start', 'new_year_end']);
        $this->successMessage = 'Tahun ajaran baru berhasil ditambahkan berserta kerangka semester ganjil dan genap.';
        $this->loadData();
    }

    protected function authorizeAdmin(): void
    {
        $user = auth()->user();
        if (! $user->hasRole('super_admin') && ! $user->hasPermission('academic.manage')) {
            abort(403, 'Akses Ditolak: Anda tidak memiliki permission academic.manage untuk mengelola periode akademik.');
        }
    }

    public function render()
    {
        return view('livewire.admin.academic-period-manager');
    }
}
