<?php

namespace App\Livewire\Admin;

use App\Domain\Audit\Models\AuditLog;
use App\Domain\School\Models\SchoolProfile;
use Livewire\Component;

class SchoolProfileManager extends Component
{
    public int $profileId;
    public string $school_name = '';
    public ?string $school_code = '';
    public ?string $npsn = '';
    public ?string $address = '';
    public ?string $phone = '';
    public ?string $email = '';
    public ?string $website = '';
    public bool $is_verified = false;
    public string $verification_status = 'unverified';
    public ?string $verified_by_name = null;
    public ?string $verified_at_formatted = null;
    public ?string $verification_notes = '';

    // Action input for reviewing verification
    public string $action_verification_notes = '';

    public string $successMessage = '';
    public string $errorMessage = '';

    protected function rules(): array
    {
        return [
            'school_name' => ['required', 'string', 'min:3', 'max:255'],
            'school_code' => ['nullable', 'string', 'max:50'],
            'npsn' => ['nullable', 'string', 'regex:/^[0-9]{8}$/'],
            'address' => ['nullable', 'string', 'max:500'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
        ];
    }

    protected function messages(): array
    {
        return [
            'school_name.required' => 'Nama resmi satuan pendidikan wajib diisi.',
            'school_name.min' => 'Nama sekolah minimal 3 karakter.',
            'npsn.regex' => 'NPSN harus berupa 8 digit angka.',
            'email.email' => 'Format email sekolah tidak valid.',
            'website.url' => 'Format situs web harus diawali dengan http:// atau https://.',
        ];
    }

    public function mount(): void
    {
        $this->loadProfile();
    }

    public function loadProfile(): void
    {
        $profile = SchoolProfile::with('verifiedBy')->first() ?? SchoolProfile::create([
            'school_name' => 'SMK Mutuharjo',
            'is_verified' => false,
            'verification_status' => 'unverified',
        ]);

        $this->profileId = $profile->id;
        $this->school_name = $profile->school_name;
        $this->school_code = $profile->school_code ?? '';
        $this->npsn = $profile->npsn ?? '';
        $this->address = $profile->address ?? '';
        $this->phone = $profile->phone ?? '';
        $this->email = $profile->email ?? '';
        $this->website = $profile->website ?? '';
        $this->is_verified = (bool) $profile->is_verified;
        $this->verification_status = $profile->verification_status ?? ($profile->is_verified ? 'verified' : 'unverified');
        $this->verified_by_name = $profile->verifiedBy?->name;
        $this->verified_at_formatted = $profile->verified_at?->translatedFormat('d F Y H:i');
        $this->verification_notes = $profile->verification_notes ?? '';
    }

    public function save(): void
    {
        $user = auth()->user();
        if (! $user->hasPermission('system.settings.manage') && ! $user->hasRole('super_admin')) {
            abort(403, 'Akses ditolak: Anda tidak memiliki wewenang untuk mengubah data profil sekolah.');
        }

        $validated = $this->validate();

        $profile = SchoolProfile::findOrFail($this->profileId);
        $before = $profile->toArray();

        // Check if critical identification fields were altered on a previously verified profile
        $criticalChanged = (
            $profile->is_verified &&
            (
                $profile->school_name !== $validated['school_name'] ||
                $profile->npsn !== $validated['npsn'] ||
                $profile->school_code !== $validated['school_code']
            )
        );

        if ($criticalChanged) {
            $validated['is_verified'] = false;
            $validated['verification_status'] = 'needs_review';
            $validated['verification_notes'] = 'Identitas inti sekolah diubah pada ' . now()->translatedFormat('d M Y H:i') . ' oleh ' . $user->name . '. Memerlukan verifikasi ulang.';
        }

        $profile->update($validated);

        AuditLog::log(
            'school.profile.update',
            $profile,
            $before,
            $profile->toArray(),
            $criticalChanged
                ? 'Pembaruan profil sekolah mengubah identitas inti; status verifikasi ditinjau ulang (needs_review).'
                : 'Pembaruan profil operasional sekolah oleh pengguna: ' . $user->name
        );

        $this->loadProfile();

        $this->successMessage = $criticalChanged
            ? 'Profil berhasil disimpan. Karena terdapat perubahan data identitas inti (NPSN/Nama), status verifikasi diubah menjadi "Perlu Verifikasi Ulang".'
            : 'Profil sekolah berhasil disimpan dan diperbarui.';
    }

    public function verifyProfile(): void
    {
        $user = auth()->user();
        // Only Super Admin or authorized official can verify
        if (! $user->hasRole('super_admin') && ! $user->hasPermission('system.settings.manage')) {
            abort(403, 'Hanya administrator atau pihak berwenang yang dapat memverifikasi profil sekolah.');
        }

        $profile = SchoolProfile::findOrFail($this->profileId);
        $before = $profile->toArray();

        $notes = trim($this->action_verification_notes) ?: 'Diverifikasi secara formal sesuai dokumen perizinan dan database Dapodik/Kemendikbudristek.';

        $profile->update([
            'is_verified' => true,
            'verification_status' => 'verified',
            'verified_by_user_id' => $user->id,
            'verified_at' => now(),
            'verification_notes' => $notes,
        ]);

        AuditLog::log(
            'school.profile.verify',
            $profile,
            $before,
            $profile->toArray(),
            'Profil sekolah diverifikasi resmi oleh ' . $user->name . ': ' . $notes
        );

        $this->action_verification_notes = '';
        $this->loadProfile();
        $this->successMessage = 'Profil sekolah berhasil dinyatakan Terverifikasi Resmi.';
    }

    public function revokeVerification(): void
    {
        $user = auth()->user();
        if (! $user->hasRole('super_admin') && ! $user->hasPermission('system.settings.manage')) {
            abort(403, 'Akses ditolak.');
        }

        $profile = SchoolProfile::findOrFail($this->profileId);
        $before = $profile->toArray();

        $reason = trim($this->action_verification_notes) ?: 'Status verifikasi dicabut untuk peninjauan berkas.';

        $profile->update([
            'is_verified' => false,
            'verification_status' => 'unverified',
            'verification_notes' => $reason,
        ]);

        AuditLog::log(
            'school.profile.revoke_verification',
            $profile,
            $before,
            $profile->toArray(),
            'Status verifikasi profil sekolah dicabut: ' . $reason
        );

        $this->action_verification_notes = '';
        $this->loadProfile();
        $this->successMessage = 'Status verifikasi profil sekolah telah dibatalkan.';
    }

    public function render()
    {
        return view('livewire.admin.school-profile-manager');
    }
}
