<?php

namespace App\Http\Controllers\Auth;

use App\Domain\Audit\Models\AuditLog;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticationController extends Controller
{
    public function showLogin(): View
    {
        return view('pages.auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'login_id' => ['required', 'string'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
        ], [
            'login_id.required' => 'Username atau Email wajib diisi.',
            'login_id.string' => 'Format Username atau Email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.string' => 'Format kata sandi tidak valid.',
        ]);

        // Ensure any previous session (e.g. Admin Sekolah) is cleared before logging into a new account
        if (Auth::check()) {
            Auth::logout();
        }

        $loginField = filter_var($credentials['login_id'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $attemptCredentials = [
            $loginField => trim($credentials['login_id']),
            'password' => $credentials['password'],
            'is_active' => true,
        ];

        if (! Auth::attempt($attemptCredentials, (bool) ($request->remember ?? false))) {
            $existingUser = \App\Models\User::where($loginField, trim($credentials['login_id']))->first();
            $msg = ($existingUser && ! $existingUser->is_active)
                ? 'Username/email atau kata sandi salah, atau akun tidak aktif.'
                : 'Akun tidak ditemukan atau kata sandi salah.';
            throw ValidationException::withMessages([
                'login_id' => $msg,
            ]);
        }

        $request->session()->regenerate();

        $user = Auth::user();
        $user->forceFill([
            'last_login_at' => now(),
        ])->save();

        AuditLog::log('auth.login', $user, null, ['login_field' => $loginField], 'User berhasil melakukan autentikasi sesi');

        // Multi-role redirect after successful login
        // 1. Siswa: diarahkan ke Landing Page (route('home')) terlebih dahulu
        if ($user->hasRole([\App\Domain\Identity\Enums\RoleEnum::STUDENT->value, 'siswa'])) {
            return redirect()->route('home');
        }

        // 2. Guru / Wali Kelas: langsung arahkan ke Dashboard Guru
        if ($user->hasRole([\App\Domain\Identity\Enums\RoleEnum::TEACHER->value, \App\Domain\Identity\Enums\RoleEnum::HOMEROOM_TEACHER->value, 'guru', 'wali_kelas'])) {
            return redirect()->route('guru.dashboard');
        }

        // 3. Wali Murid: langsung arahkan ke Halaman Profil / Portal Wali Murid
        if ($user->hasRole([\App\Domain\Identity\Enums\RoleEnum::PARENT->value, 'orang_tua', 'wali'])) {
            return redirect()->route('wali.profile');
        }

        // 4. Super Admin: langsung arahkan ke Dashboard Super Admin
        if ($user->hasRole([\App\Domain\Identity\Enums\RoleEnum::SUPER_ADMIN->value, 'superadmin', 'super_admin'])) {
            return redirect()->route('superadmin.dashboard');
        }

        // 5. Kepala Sekolah: langsung arahkan ke Dashboard Kepala Sekolah
        if ($user->hasRole([\App\Domain\Identity\Enums\RoleEnum::PRINCIPAL->value, 'kepsek', 'kepala_sekolah'])) {
            return redirect()->route('principal.dashboard');
        }

        // 6. Admin Sekolah / Operator / Default lainnya: langsung arahkan ke Dashboard Admin Sekolah
        if ($user->hasRole([\App\Domain\Identity\Enums\RoleEnum::SCHOOL_ADMIN->value, 'admin', 'admin_sekolah', 'operator'])) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('home');
    }

    public function logout(Request $request): RedirectResponse
    {
        $user = Auth::user();

        if ($user) {
            AuditLog::log('auth.logout', $user, null, null, 'User mengakhiri sesi autentikasi');
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}

