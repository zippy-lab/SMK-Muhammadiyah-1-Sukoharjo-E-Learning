<?php

namespace App\Livewire\Parent;

use App\Domain\Audit\Models\AuditLog;
use App\Domain\Identity\Enums\RoleEnum;
use App\Domain\Identity\Models\StudentProfile;
use App\Domain\Identity\Models\User;
use App\Domain\ParentPortal\Models\ParentStudentLink;
use Livewire\Component;

class LinkStudentManager extends Component
{
    public string $student_number = ''; // NIS siswa
    public string $relationship_label = 'Ayah'; // Ayah, Ibu, Wali
    public string $note = '';

    public string $successMessage = '';
    public string $errorMessage = '';

    protected function rules(): array
    {
        return [
            'student_number' => ['required', 'string'],
            'relationship_label' => ['required', 'in:Ayah,Ibu,Wali,Keluarga'],
            'note' => ['nullable', 'string', 'max:255'],
        ];
    }

    protected function messages(): array
    {
        return [
            'student_number.required' => 'Nomor Induk Siswa (NIS) wajib diisi.',
            'relationship_label.required' => 'Jenis hubungan keluarga wajib dipilih.',
        ];
    }

    public function submitRequest(): void
    {
        $this->errorMessage = '';
        $this->successMessage = '';

        $this->validate();

        $user = auth()->user();

        // 1. Find student by NIS
        $profile = StudentProfile::where('student_number', trim($this->student_number))->first();

        if (! $profile) {
            $this->errorMessage = 'Nomor Induk Siswa (NIS) tidak ditemukan dalam basis data sekolah.';
            return;
        }

        $student = $profile->user;

        // 2. Check if link already exists
        $existing = ParentStudentLink::where('parent_user_id', $user->id)
            ->where('student_user_id', $student->id)
            ->first();

        if ($existing) {
            if ($existing->verification_status === 'approved' && is_null($existing->revoked_at)) {
                $this->errorMessage = 'Anda sudah terhubung dan terverifikasi dengan siswa ini.';
                return;
            }

            if ($existing->verification_status === 'pending') {
                $this->errorMessage = 'Pengajuan hubungan dengan siswa ini sedang menunggu verifikasi Administrator.';
                return;
            }

            // If previously rejected or revoked, allow re-request
            $existing->update([
                'relationship_label' => $this->relationship_label,
                'verification_status' => 'pending',
                'requested_at' => now(),
                'verified_at' => null,
                'verified_by' => null,
                'revoked_at' => null,
                'verification_note' => $this->note ?: 'Pengajuan ulang oleh orang tua',
            ]);

            AuditLog::log('parent.link.re_request', $existing, null, $existing->toArray(), 'Pengajuan ulang verifikasi hubungan anak oleh wali');

            $this->successMessage = 'Pengajuan hubungan berhasil dikirim ulang dan sedang menunggu verifikasi sekolah.';
            $this->reset(['student_number', 'note']);
            $this->dispatch('link-status-updated');
            return;
        }

        // 3. Create new pending link
        $link = ParentStudentLink::create([
            'parent_user_id' => $user->id,
            'student_user_id' => $student->id,
            'relationship_label' => $this->relationship_label,
            'verification_status' => 'pending',
            'requested_at' => now(),
            'verification_note' => $this->note ?: 'Pengajuan mandiri oleh wali murid',
        ]);

        AuditLog::log('parent.link.request', $link, null, $link->toArray(), 'Pengajuan baru verifikasi hubungan siswa oleh wali');

        $this->successMessage = 'Pengajuan hubungan dengan siswa ' . $student->name . ' berhasil dikirim. Administrator sekolah akan memverifikasi dokumen hubungan keluarga Anda.';
        $this->reset(['student_number', 'note']);
        $this->dispatch('link-status-updated');
    }

    public function render()
    {
        $links = ParentStudentLink::where('parent_user_id', auth()->id())
            ->with(['student.studentProfile'])
            ->latest('requested_at')
            ->get();

        return view('livewire.parent.link-student-manager', compact('links'));
    }
}

