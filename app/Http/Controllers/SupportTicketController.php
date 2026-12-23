<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SupportTicketController extends Controller
{
    private const DANGEROUS_EXTENSIONS = [
        'php', 'php3', 'php4', 'php5', 'phtml', 'phar',
        'exe', 'bat', 'cmd', 'com', 'msi', 'dll', 'scr',
        'sh', 'bash', 'ps1', 'vbs', 'vbe', 'js', 'mjs', 'jse',
        'svg', 'html', 'htm', 'hta', 'jar',
        'zip', 'rar', '7z', 'tar', 'gz',
        'docm', 'xlsm', 'pptm', 'dotm', 'xltm',
    ];

    private function detectRoleKey(int $userId): ?string
    {
        $names = DB::table('role_user')
            ->join('roles', 'roles.id', '=', 'role_user.role_id')
            ->where('role_user.user_id', $userId)
            ->pluck('roles.name')
            ->map(fn ($r) => strtolower(trim((string) $r)))
            ->all();

        if (in_array('siswa', $names, true) || in_array('student', $names, true)) return 'siswa';
        if (in_array('guru', $names, true) || in_array('teacher', $names, true) || in_array('wali kelas', $names, true) || in_array('homeroom_teacher', $names, true)) return 'guru';
        if (in_array('orang tua / wali', $names, true) || in_array('parent', $names, true) || in_array('orang_tua', $names, true) || in_array('wali', $names, true)) return 'wali_murid';
        if (in_array('admin sekolah', $names, true) || in_array('admin', $names, true) || in_array('school_admin', $names, true)) return 'guru';
        return null;
    }

    public function store(Request $request): JsonResponse
    {
        // Tolak eksplisit role tamu anonim
        if (strtolower(trim((string) $request->input('role', ''))) === 'tamu') {
            return response()->json([
                'success' => false,
                'message' => 'Akses tamu anonim tidak diizinkan. Gunakan akun terdaftar atau verifikasi NISN/NIP/Email.',
            ], 422);
        }

        // 1. Rate Limiting: maksimal 2 tiket per 1 jam (3600 detik) per akun / IP address
        $limiterKey = Auth::check()
            ? 'support-ticket:user:' . Auth::id()
            : 'support-ticket:ip:' . $request->ip();

        if (RateLimiter::tooManyAttempts($limiterKey, 2)) {
            $seconds = RateLimiter::availableIn($limiterKey);
            $minutes = max(1, (int) ceil($seconds / 60));
            return response()->json([
                'success' => false,
                'message' => "Batas pengiriman tiket tercapai (maks. 2 tiket per jam). Silakan coba lagi dalam {$minutes} menit.",
            ], 429);
        }

        // 2. Verifikasi identitas pelapor (Wajib terhubung ke users)
        $user = null;
        $verifiedVia = 'session';
        if (Auth::check()) {
            $user = Auth::user();
        } else {
            $identitas = trim((string) ($request->input('identitas') ?? $request->input('email') ?? ''));
            $namaKonfirmasi = trim((string) ($request->input('nama_lengkap') ?? $request->input('nama') ?? ''));

            if ($identitas === '' || $namaKonfirmasi === '') {
                return response()->json([
                    'success' => false,
                    'message' => 'Wajib mengisi NISN / NIP-NBM / Email terdaftar beserta Nama Lengkap untuk verifikasi akun.',
                ], 422);
            }

            // Cek Email
            $user = User::whereRaw('LOWER(email) = ?', [strtolower($identitas)])->first();
            if ($user) {
                $verifiedVia = 'email';
            }

            // Cek NISN Siswa
            if (!$user && Schema::hasTable('student_profiles')) {
                $sp = DB::table('student_profiles')
                    ->where('national_student_number', $identitas)
                    ->orWhere('student_number', $identitas)
                    ->first();
                if ($sp) {
                    $user = User::find($sp->user_id);
                    $verifiedVia = 'nisn';
                }
            }

            // Cek NIP / NBM Guru
            if (!$user && Schema::hasTable('teacher_profiles')) {
                $tpQuery = DB::table('teacher_profiles');
                $cols = Schema::getColumnListing('teacher_profiles');
                $matched = false;
                foreach (['employee_number', 'nip', 'nuptk', 'nbm'] as $col) {
                    if (in_array($col, $cols, true)) {
                        if (!$matched) {
                            $tpQuery->where($col, $identitas);
                            $matched = true;
                        } else {
                            $tpQuery->orWhere($col, $identitas);
                        }
                    }
                }
                if ($matched) {
                    $tp = $tpQuery->first();
                    if ($tp) {
                        $user = User::find($tp->user_id);
                        $verifiedVia = 'nip';
                    }
                }
            }

            // Fallback username match only if exact
            if (!$user) {
                $user = User::whereRaw('LOWER(username) = ?', [strtolower($identitas)])->first();
                if ($user) {
                    $verifiedVia = 'email';
                }
            }

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Identitas NISN/NIP atau email tidak terdaftar pada sistem SMK Muhammadiyah 1 Sukoharjo.',
                ], 422);
            }
        }

        $reporterRole = $this->detectRoleKey((int) $user->id) ?? 'siswa';

        $validated = $request->validate([
            'kategori' => 'required|string|max:100',
            'subjek' => 'required|string|max:200',
            'pesan' => 'required|string|max:2000',
            'attachments' => 'nullable|array|max:3',
            'attachments.*' => 'file|mimes:jpg,jpeg,png,webp,pdf|mimetypes:image/jpeg,image/png,image/webp,application/pdf|max:2048',
        ], [
            'attachments.max' => 'Maksimal hanya 3 berkas lampiran yang diperbolehkan.',
            'attachments.*.file' => 'Berkas lampiran tidak valid.',
            'attachments.*.mimes' => 'Format lampiran hanya diperbolehkan JPG, PNG, WEBP, atau PDF.',
            'attachments.*.mimetypes' => 'Tipe MIME lampiran tidak valid. Hanya gambar JPG/PNG/WEBP dan PDF yang diizinkan.',
            'attachments.*.max' => 'Ukuran setiap berkas lampiran maksimal 2 MB.',
        ]);

        // 3. Validasi keamanan berlapis lampiran
        $storedFiles = [];
        $uploadedFiles = $request->file('attachments', []);
        if (is_array($uploadedFiles)) {
            foreach ($uploadedFiles as $file) {
                $originalName = $file->getClientOriginalName();
                $safeExt = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension());
                if ($safeExt === 'jpeg') $safeExt = 'jpg';

                if (!in_array($safeExt, ['jpg', 'png', 'webp', 'pdf'], true)) {
                    return response()->json(['success' => false, 'message' => "Ekstensi berkas \"{$originalName}\" tidak diizinkan."], 422);
                }

                $nameParts = explode('.', strtolower($originalName));
                if (count($nameParts) > 2) {
                    array_pop($nameParts);
                    foreach ($nameParts as $segment) {
                        if (in_array(trim($segment), self::DANGEROUS_EXTENSIONS, true)) {
                            return response()->json(['success' => false, 'message' => "Berkas \"{$originalName}\" ditolak karena memiliki ekstensi ganda berbahaya."], 422);
                        }
                    }
                }

                $realPath = $file->getRealPath();
                if (!$realPath || !is_file($realPath)) {
                    return response()->json(['success' => false, 'message' => "Berkas \"{$originalName}\" gagal dibaca oleh server."], 422);
                }

                if (in_array($safeExt, ['jpg', 'png', 'webp'], true)) {
                    $imgInfo = @getimagesize($realPath);
                    if ($imgInfo === false || !isset($imgInfo[2]) || !in_array($imgInfo[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)) {
                        return response()->json(['success' => false, 'message' => "Berkas \"{$originalName}\" bukan gambar yang valid atau berpotensi disamarkan."], 422);
                    }
                }

                if ($safeExt === 'pdf') {
                    $rawContent = @file_get_contents($realPath);
                    if ($rawContent === false || !str_starts_with(ltrim($rawContent), '%PDF-')) {
                        return response()->json(['success' => false, 'message' => "Berkas \"{$originalName}\" bukan dokumen PDF yang valid."], 422);
                    }
                    if (preg_match('/\/(?:JavaScript|JS|Launch|OpenAction|EmbeddedFile)\b/i', $rawContent)) {
                        return response()->json(['success' => false, 'message' => "Berkas PDF \"{$originalName}\" ditolak karena mengandung skrip atau aksi otomatis berbahaya."], 422);
                    }
                }

                $safeFilename = Str::uuid()->toString() . '.' . $safeExt;
                $storedPath = $file->storeAs('support-attachments', $safeFilename, 'public');
                $storedFiles[] = [
                    'original_name' => $originalName,
                    'stored_name' => $safeFilename,
                    'path' => $storedPath,
                    'url' => '/storage/' . $storedPath,
                ];
            }
        }

        // 4. Simpan ke database support_tickets + jejak audit IP & User Agent
        $ticketCode = 'TKT-' . now()->year . '-' . mt_rand(10000, 99999);
        $now = now();
        $ticketId = DB::table('support_tickets')->insertGetId([
            'ticket_code' => $ticketCode,
            'user_id' => $user->id,
            'reporter_role' => $reporterRole,
            'verified_via' => $verifiedVia,
            'category' => trim($validated['kategori']),
            'subject' => trim($validated['subjek']),
            'message' => trim($validated['pesan']),
            'attachments_json' => !empty($storedFiles) ? json_encode($storedFiles) : null,
            'status' => 'Diproses',
            'ip_address' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 480),
            'is_spam' => false,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // Hit RateLimiter (1 jam = 3600 detik)
        RateLimiter::hit($limiterKey, 3600);

        // Kirim notifikasi ke Admin Sekolah
        $ticketUrgent = preg_match('/penting|mendesak|urgent|tidak bisa login|terkunci|error/i', $validated['kategori'] . ' ' . $validated['subjek']);
        \App\Services\UserNotificationService::notifyAdmins(
            $ticketUrgent ? 'penting' : 'administrasi',
            "Tiket Bantuan Baru: {$ticketCode}",
            "{$user->name} ({$reporterRole}) mengirim laporan: \"{$validated['subjek']}\"",
            '/admin/dashboard?menu=tiket'
        );

        return response()->json([
            'success' => true,
            'message' => 'Laporan berhasil dikirim ke Admin Sekolah',
            'data' => [
                'id' => $ticketId,
                'ticket_code' => $ticketCode,
                'kategori' => $validated['kategori'],
                'subjek' => $validated['subjek'],
                'pesan' => $validated['pesan'],
                'status' => 'Diproses',
                'tanggal' => $now->format('d M Y, H:i'),
                'lampiran' => count($storedFiles) > 0
                    ? implode(', ', array_map(fn ($f) => $f['original_name'], $storedFiles))
                    : null,
                'attachments' => $storedFiles,
                'balasan' => 'Laporan Anda telah diterima oleh sistem dan sedang diteruskan kepada Admin Sekolah untuk ditindaklanjuti.',
            ],
        ]);
    }

    public function adminIndex(): JsonResponse
    {
        $studentProfiles = Schema::hasTable('student_profiles')
            ? DB::table('student_profiles')->get()->keyBy('user_id')
            : collect();
        $teacherProfiles = Schema::hasTable('teacher_profiles')
            ? DB::table('teacher_profiles')->get()->keyBy('user_id')
            : collect();
        $activeClasses = (Schema::hasTable('student_enrollments') && Schema::hasTable('class_groups'))
            ? DB::table('student_enrollments')
                ->join('class_groups', 'class_groups.id', '=', 'student_enrollments.class_group_id')
                ->where('student_enrollments.status', 'active')
                ->select('student_enrollments.student_user_id', 'class_groups.name as class_name')
                ->get()
                ->keyBy('student_user_id')
            : collect();

        $tickets = DB::table('support_tickets')
            ->join('users', 'users.id', '=', 'support_tickets.user_id')
            ->select(
                'support_tickets.*',
                'users.name as user_name',
                'users.email as user_email',
                'users.username as user_username'
            )
            ->orderBy('support_tickets.is_spam')
            ->orderByDesc('support_tickets.id')
            ->get()
            ->map(function ($t) use ($studentProfiles, $teacherProfiles, $activeClasses) {
                $sp = $studentProfiles->get($t->user_id);
                $tp = $teacherProfiles->get($t->user_id);
                $cls = $activeClasses->get($t->user_id);

                $identityNo = '-';
                if ($t->reporter_role === 'siswa') {
                    $identityNo = $sp?->national_student_number ?: ($sp?->student_number ?: '-');
                } elseif ($t->reporter_role === 'guru') {
                    $identityNo = $tp?->employee_number ?? ($tp?->nip ?? ($tp?->nuptk ?? '-'));
                }

                $attachments = $t->attachments_json ? json_decode((string) $t->attachments_json, true) : [];

                return [
                    'id' => (int) $t->id,
                    'ticket_code' => $t->ticket_code,
                    'user_id' => (int) $t->user_id,
                    'user_name' => $t->user_name,
                    'user_email' => $t->user_email ?: '-',
                    'user_username' => $t->user_username,
                    'reporter_role' => $t->reporter_role,
                    'identity_no' => $identityNo,
                    'class_name' => $cls?->class_name ?? ($t->reporter_role === 'siswa' ? 'Belum diatur' : '-'),
                    'verified_via' => $t->verified_via,
                    'category' => $t->category,
                    'subject' => $t->subject,
                    'message' => $t->message,
                    'attachments' => is_array($attachments) ? $attachments : [],
                    'status' => $t->status,
                    'admin_reply' => $t->admin_reply,
                    'ip_address' => $t->ip_address ?: '-',
                    'user_agent' => $t->user_agent ?: '-',
                    'is_spam' => (bool) $t->is_spam,
                    'created_label' => \Carbon\Carbon::parse($t->created_at)->translatedFormat('d M Y, H:i') . ' WIB',
                ];
            })
            ->values();

        return response()->json([
            'success' => true,
            'summary' => [
                'pending' => $tickets->where('is_spam', false)->where('status', 'Diproses')->count(),
                'done' => $tickets->where('is_spam', false)->where('status', 'Selesai')->count(),
                'spam' => $tickets->where('is_spam', true)->count(),
            ],
            'tickets' => $tickets,
        ]);
    }

    public function adminReply(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'admin_reply' => 'required|string|max:3000',
            'status' => 'required|in:Diproses,Selesai,Diarsipkan',
        ]);

        $ticket = DB::table('support_tickets')->where('id', $id)->first();
        DB::table('support_tickets')->where('id', $id)->update([
            'admin_reply' => trim($validated['admin_reply']),
            'status' => $validated['status'],
            'replied_by' => Auth::id(),
            'replied_at' => now(),
            'updated_at' => now(),
        ]);

        if ($ticket && $ticket->user_id) {
            $replyUrl = match ($ticket->reporter_role ?? 'siswa') {
                'guru' => '/guru/dashboard',
                'wali_murid' => '/wali/profil',
                default => '/hubungi-admin',
            };
            \App\Services\UserNotificationService::notifyUsers(
                [(int) $ticket->user_id],
                $validated['status'] === 'Selesai' ? 'kegiatan_sekolah' : 'administrasi',
                "Balasan Tiket {$ticket->ticket_code}",
                "Admin membalas tiket \"{$ticket->subject}\" (Status: {$validated['status']}).",
                $replyUrl
            );
        }

        return response()->json(['success' => true, 'message' => 'Balasan tiket berhasil disimpan.']);
    }

    public function adminToggleSpam(int $id): JsonResponse
    {
        $t = DB::table('support_tickets')->where('id', $id)->first();
        if (!$t) {
            return response()->json(['success' => false, 'message' => 'Tiket tidak ditemukan.'], 404);
        }
        $next = !$t->is_spam;
        DB::table('support_tickets')->where('id', $id)->update([
            'is_spam' => $next,
            'status' => $next ? 'Diarsipkan' : 'Diproses',
            'updated_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => $next ? 'Tiket ditandai sebagai Spam & diarsipkan.' : 'Tiket dipulihkan dari daftar Spam.',
        ]);
    }

    public function adminDestroy(int $id): JsonResponse
    {
        DB::table('support_tickets')->where('id', $id)->delete();
        return response()->json(['success' => true, 'message' => 'Tiket berhasil dihapus.']);
    }
}
