<?php

namespace App\Livewire\Admin;

use App\Domain\Audit\Models\AuditLog;
use App\Domain\ParentPortal\Models\ParentStudentLink;
use Livewire\Component;

class ParentLinkVerification extends Component
{
    public string $actionNote = '';
    public string $successMessage = '';

    public function approve(int $linkId): void
    {
        if (! auth()->user()->hasRole('super_admin') && ! auth()->user()->hasRole('admin_sekolah') && ! auth()->user()->hasPermission('parent_link.approve')) {
            abort(403);
        }

        $link = ParentStudentLink::findOrFail($linkId);
        $before = $link->toArray();

        $link->update([
            'verification_status' => 'approved',
            'verified_at' => now(),
            'verified_by' => auth()->id(),
            'revoked_at' => null,
            'verification_note' => $this->actionNote ?: 'Disetujui oleh Administrator Sekolah',
        ]);

        AuditLog::log('parent_link.approve', $link, $before, $link->toArray(), 'Menyetujui keterhubungan orang tua dengan siswa');

        $this->successMessage = 'Keterhubungan wali dengan siswa berhasil disetujui.';
        $this->actionNote = '';
    }

    public function reject(int $linkId): void
    {
        if (! auth()->user()->hasRole('super_admin') && ! auth()->user()->hasRole('admin_sekolah') && ! auth()->user()->hasPermission('parent_link.approve')) {
            abort(403);
        }

        $link = ParentStudentLink::findOrFail($linkId);
        $before = $link->toArray();

        $link->update([
            'verification_status' => 'rejected',
            'verified_at' => now(),
            'verified_by' => auth()->id(),
            'verification_note' => $this->actionNote ?: 'Ditolak: Data atau bukti hubungan keluarga tidak valid',
        ]);

        AuditLog::log('parent_link.reject', $link, $before, $link->toArray(), 'Menolak keterhubungan orang tua dengan siswa');

        $this->successMessage = 'Pengajuan keterhubungan orang tua ditolak.';
        $this->actionNote = '';
    }

    public function revoke(int $linkId): void
    {
        if (! auth()->user()->hasRole('super_admin') && ! auth()->user()->hasRole('admin_sekolah') && ! auth()->user()->hasPermission('parent_link.revoke')) {
            abort(403);
        }

        $link = ParentStudentLink::findOrFail($linkId);
        $before = $link->toArray();

        $link->update([
            'verification_status' => 'revoked',
            'revoked_at' => now(),
            'verification_note' => $this->actionNote ?: 'Dicabut atas instruksi sekolah atau perubahan status perwalian',
        ]);

        AuditLog::log('parent_link.revoke', $link, $before, $link->toArray(), 'Mencabut hak akses orang tua terhadap siswa');

        $this->successMessage = 'Keterhubungan orang tua berhasil dicabut. Hak akses siswa langsung dihentikan.';
        $this->actionNote = '';
    }

    public function render()
    {
        $links = ParentStudentLink::with(['parent', 'student.studentProfile', 'verifier'])
            ->latest('requested_at')
            ->get();

        return view('livewire.admin.parent-link-verification', compact('links'));
    }
}

