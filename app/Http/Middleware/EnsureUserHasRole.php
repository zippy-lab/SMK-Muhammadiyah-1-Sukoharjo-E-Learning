<?php

namespace App\Http\Middleware;

use App\Domain\Identity\Enums\RoleEnum;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (! $user->is_active) {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'login_id' => 'Akun Anda dinonaktifkan. Silakan hubungi administrator.',
            ]);
        }

        // Super admin bypasses all role checks
        if ($user->hasRole(RoleEnum::SUPER_ADMIN)) {
            return $next($request);
        }

        // Map simplified role names ('siswa', 'guru', 'wali') to domain role keys
        $roleMapping = [
            'siswa' => [RoleEnum::STUDENT->value, 'siswa'],
            'guru' => [RoleEnum::TEACHER->value, RoleEnum::HOMEROOM_TEACHER->value, 'guru', 'wali_kelas'],
            'wali' => [RoleEnum::PARENT->value, 'orang_tua', 'wali'],
            'admin' => [RoleEnum::SCHOOL_ADMIN->value, RoleEnum::SUPER_ADMIN->value, 'admin_sekolah', 'super_admin'],
        ];

        foreach ($roles as $role) {
            $allowedKeys = $roleMapping[$role] ?? [$role];
            foreach ($allowedKeys as $key) {
                if ($user->hasRole($key)) {
                    return $next($request);
                }
            }
        }

        abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
    }
}

