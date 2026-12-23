<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Services\CertificateService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CertificateController extends Controller
{
    protected CertificateService $certificateService;

    public function __construct(CertificateService $certificateService)
    {
        $this->certificateService = $certificateService;
    }

    /**
     * Find or auto-issue certificate
     */
    protected function findCertificate($code): ?Certificate
    {
        $certificate = Certificate::where('kode_sertifikat', $code)->first();

        if (!$certificate && Auth::check()) {
            $user = Auth::user();
            $certificate = Certificate::where('user_id', $user->id)
                ->where('course_id', $code)
                ->first();

            if (!$certificate && \Illuminate\Support\Facades\Schema::hasTable('student_learning_progress')) {
                $progress = \Illuminate\Support\Facades\DB::table('student_learning_progress')
                    ->where('student_user_id', $user->id)
                    ->where('course_slug', $code)
                    ->where('progress_pct', '>=', 100)
                    ->first();
                if ($progress) {
                    $courseTitle = $progress->course_title ?: (\App\Support\LearningDummyData::getCourse($code)['title'] ?? $code);
                    $certificate = $this->certificateService->issueCertificate(
                        $user,
                        $code,
                        $courseTitle,
                        $progress->created_at ? \Carbon\Carbon::parse($progress->created_at) : null,
                        $progress->updated_at ? \Carbon\Carbon::parse($progress->updated_at) : null
                    );
                }
            }

            if (!$certificate && in_array($code, ['dasar-html', 'dasar-css', 'pendidikan-pancasila'])) {
                $titles = [
                    'dasar-html' => 'Dasar-Dasar HTML - Kelas X',
                    'dasar-css' => 'Dasar-Dasar CSS & Flexbox',
                    'pendidikan-pancasila' => 'Pendidikan Pancasila',
                ];
                $title = $titles[$code] ?? 'Pembelajaran Kejuruan';
                $certificate = $this->certificateService->issueCertificate($user, $code, $title);
            }
        }

        if ($certificate && Auth::check() && $certificate->user_id === Auth::id() && $certificate->nama_siswa !== Auth::user()->name) {
            $certificate->update(['nama_siswa' => Auth::user()->name]);
        }

        return $certificate;
    }

    /**
     * Show preview of certificate by certificate code or course id
     */
    public function show(Request $request, $code)
    {
        $certificate = $this->findCertificate($code);

        if (!$certificate) {
            abort(404, 'Sertifikat tidak ditemukan.');
        }

        return view('pages.student.sertifikat-preview', compact('certificate'));
    }

    /**
     * Public verification endpoint by unique certificate code
     */
    public function verify(Request $request, $code)
    {
        $certificate = Certificate::where('kode_sertifikat', $code)->first();

        if (!$certificate) {
            if ($request->expectsJson()) {
                return response()->json(['verified' => false, 'message' => 'Sertifikat tidak ditemukan.'], 404);
            }
            abort(404, 'Sertifikat tidak ditemukan.');
        }

        if ($request->expectsJson()) {
            return response()->json([
                'verified' => true,
                'kode_sertifikat' => $certificate->kode_sertifikat,
                'nama_siswa' => $certificate->nama_siswa,
                'judul_pembelajaran' => $certificate->judul_pembelajaran,
                'tanggal_mulai' => $certificate->tanggal_mulai,
                'tanggal_selesai' => $certificate->tanggal_selesai,
            ]);
        }

        return view('pages.student.sertifikat-preview', compact('certificate'));
    }

    /**
     * Download crisp server-rendered PNG image
     */
    public function downloadPng(Request $request, $code)
    {
        $certificate = $this->findCertificate($code);

        if (!$certificate) {
            abort(404, 'Sertifikat tidak ditemukan.');
        }

        $imageStream = $this->certificateService->renderImage($certificate);
        $filename = 'Sertifikat_' . Str::slug($certificate->nama_siswa) . '_' . $certificate->kode_sertifikat . '.png';

        return response($imageStream, 200, [
            'Content-Type' => 'image/png',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    /**
     * Direct image stream for canvas / embedding
     */
    public function image(Request $request, $code)
    {
        $certificate = $this->findCertificate($code);

        if (!$certificate) {
            abort(404, 'Sertifikat tidak ditemukan.');
        }

        $imageStream = $this->certificateService->renderImage($certificate);

        return response($imageStream, 200, [
            'Content-Type' => 'image/png',
            'Cache-Control' => 'no-cache, private',
        ]);
    }

    /**
     * Auto generate/issue certificate when course is 100% completed
     */
    public function issue(Request $request)
    {
        $request->validate([
            'course_id' => 'required|string',
            'judul_pembelajaran' => 'required|string',
        ]);

        $user = Auth::user();
        if (!$user) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $certificate = $this->certificateService->issueCertificate(
            $user,
            $request->input('course_id'),
            $request->input('judul_pembelajaran')
        );

        return response()->json([
            'success' => true,
            'message' => 'Sertifikat berhasil diterbitkan!',
            'certificate' => $certificate,
            'preview_url' => route('siswa.sertifikat.lihat', $certificate->kode_sertifikat),
        ]);
    }

    /**
     * Get list of certificates for logged in user (JSON)
     */
    public function list()
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json([]);
        }

        $defaultCompleted = [
            ['id' => 'dasar-html', 'title' => 'Dasar-Dasar HTML - Kelas X'],
            ['id' => 'dasar-css', 'title' => 'Dasar-Dasar CSS & Flexbox'],
        ];

        foreach ($defaultCompleted as $c) {
            $this->certificateService->issueCertificate($user, $c['id'], $c['title']);
        }

        $certificates = Certificate::where('user_id', $user->id)
            ->orderBy('id', 'desc')
            ->get();

        return response()->json($certificates);
    }
}
