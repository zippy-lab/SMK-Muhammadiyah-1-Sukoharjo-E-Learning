<?php

use App\Domain\Identity\Enums\RoleEnum;
use App\Http\Controllers\Admin\AdminAuditController;
use App\Http\Controllers\Auth\AuthenticationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - SMK Mutuharjo Learning
|--------------------------------------------------------------------------
*/

// =========================================================================
// A. HALAMAN PUBLIK (Akses Tamu & Pengguna Login)
// =========================================================================
Route::get('/', function () {
    if (auth()->check() && in_array(auth()->user()->role, ['teacher', 'guru'], true)) {
        return redirect('/guru/dashboard');
    }
    return view('pages.home');
})->name('home');
Route::view('/home', 'pages.home');

Route::get('/images/owl-wali-kelas.png', function () {
    $path = base_path('asset/asset maskot/Burung hantu wali kelas ceria.png');
    abort_unless(file_exists($path), 404);
    return response()->file($path);
});

Route::get('/images/owl-jadwal-mengajar.png', function () {
    $path = base_path('asset/asset maskot/Burung hantu guru mengatur jadwal mengajar.png');
    abort_unless(file_exists($path), 404);
    return response()->file($path);
});

Route::get('/images/owl-kelas-saya.png', function () {
    $path = base_path('asset/asset maskot/Burung hantu guru e-learning.png');
    abort_unless(file_exists($path), 404);
    return response()->file($path);
});

Route::view('/mata-pelajaran', 'pages.home')->name('publik.mapel');
Route::get('/api/public/mata-pelajaran', function () {
    return response()->json(app(\App\Services\SubjectCatalogService::class)->buildPublicCatalog(auth()->user()));
})->name('publik.mapel.data');
Route::view('/profil-sekolah', 'pages.home')->name('publik.profil');
Route::view('/berita', 'pages.home')->name('publik.berita');
Route::get('/berita/{slug}', function ($slug) {
    return view('pages.home', ['slug' => $slug]);
})->name('publik.berita.detail');

Route::view('/panduan', 'pages.home')->name('publik.panduan');
Route::view('/hubungi-admin', 'pages.hubungi-admin')->name('bantuan.hubungi-admin');
Route::post('/hubungi-admin', [\App\Http\Controllers\SupportTicketController::class, 'store'])->name('bantuan.hubungi-admin.store');

// Tautan publik portofolio & verifikasi sertifikat siswa
Route::get('/verifikasi/sertifikat/{code}', [\App\Http\Controllers\CertificateController::class, 'verify'])->name('certificate.verify');
Route::get('/portofolio/{nisn}', function ($nisn) {
    return view('pages.student.portofolio', ['nisn' => $nisn]);
})->name('publik.portofolio');

// Kompatibilitas alias route publik terdahulu
Route::view('/portal', 'pages.home')->name('public.portal');
Route::view('/berita-kegiatan', 'pages.home')->name('public.berita');
Route::view('/panduan-portal', 'pages.home')->name('public.panduan');
Route::get('/riwayat-belajar', function() { return redirect('/profil#riwayat'); })->name('public.riwayat-belajar');
Route::get('/belajar/{modul}', function ($modul) {
    $course = \App\Support\LearningDummyData::getCourse($modul);
    return view('pages.student.evaluation-portal', [
        'kuis' => $modul,
        'course' => $course,
        'initialScreen' => 'study'
    ]);
});


// =========================================================================
// B. AUTENTIKASI
// =========================================================================
Route::get('/login', [AuthenticationController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthenticationController::class, 'login'])->name('login.post');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticationController::class, 'logout'])->name('logout');
});


// =========================================================================
// C. PORTAL SISWA (prefix: siswa, name: siswa., middleware: auth, role:siswa)
Route::middleware(['auth'])->get('/pengumuman/feed', [\App\Http\Controllers\AnnouncementFeedController::class, 'index'])->name('pengumuman.feed');

// =========================================================================
Route::middleware(['auth', 'role:siswa'])
    ->prefix('siswa')
    ->name('siswa.')
    ->group(function () {
        Route::view('/dashboard', 'pages.profile')->name('dashboard');
        Route::get('/portofolio', function() { return redirect('/profil#portofolio'); })->name('portofolio');
        Route::get('/riwayat', function() { return redirect('/profil#riwayat'); })->name('riwayat');
        Route::get('/jadwal', function() { return redirect('/profil#jadwal'); })->name('jadwal');
        Route::get('/tugas-ujian', function() { return redirect('/profil#tugas'); })->name('tugas');
        Route::view('/tugas-detail', 'pages.student.tugas-detail')->name('tugas.detail');
        Route::view('/tugas-praktik-uiux', 'pages.student.tugas-detail')->name('tugas.praktik');
        Route::get('/pencapaian', function() { return redirect('/profil#medali'); })->name('medali');
        Route::get('/pengaturan', function() { return redirect('/profil#pengaturan'); })->name('pengaturan');

        // Belajar modul & Pembelajaran aktif
        Route::get('/kelas/{id}', function ($id) {
            if (\Illuminate\Support\Facades\Auth::check()) {
                $denied = app(\App\Services\SubjectCatalogService::class)->validateStudentRoomAccess(\Illuminate\Support\Facades\Auth::user(), (string) $id);
                if ($denied) {
                    abort(403, $denied['message']);
                }
            }
            return redirect()->route('siswa.belajar', ['modul' => $id]);
        })->name('kelas.show');

        Route::get('/belajar/{modul?}', function ($modul = null) {
            $modul = $modul ?? request()->query('modul', 'dasar-database');
            if (\Illuminate\Support\Facades\Auth::check()) {
                $denied = app(\App\Services\SubjectCatalogService::class)->validateStudentRoomAccess(\Illuminate\Support\Facades\Auth::user(), (string) $modul);
                if ($denied) {
                    abort(403, $denied['message']);
                }
            }
            if (\Illuminate\Support\Facades\Schema::hasTable('pembelajaran_kelas')) {
                $release = \App\Domain\Learning\Models\PembelajaranKelas::where('course_slug', $modul)
                    ->where('status', 'Terbit')
                    ->orderBy('available_from', 'asc')
                    ->first();
                if ($release && !$release->isUnlocked()) {
                    $openText = $release->available_from
                        ? $release->available_from->timezone(config('app.timezone', 'Asia/Jakarta'))->translatedFormat('l, d M Y • H.i') . ' WIB'
                        : ($release->schedule_label ?: 'sesuai jadwal');
                    return redirect()->route('siswa.beranda')->with('error', "Materi \"{$release->course_title}\" masih terkunci. Akan terbuka otomatis pada {$openText}.");
                }
            }
            $course = \App\Support\LearningDummyData::getCourse($modul);
            if (\Illuminate\Support\Facades\Auth::check() && \Illuminate\Support\Facades\Schema::hasTable('student_learning_progress')) {
                $nowTs = now();
                $existingProg = \Illuminate\Support\Facades\DB::table('student_learning_progress')
                    ->where('student_user_id', \Illuminate\Support\Facades\Auth::id())
                    ->where('course_slug', $modul)
                    ->first();
                if ($existingProg) {
                    if ((int) ($existingProg->progress_pct ?? 0) < 100) {
                        \Illuminate\Support\Facades\DB::table('student_learning_progress')
                            ->where('id', $existingProg->id)
                            ->update([
                                'last_accessed_at' => $nowTs,
                                'last_opened_at' => $nowTs,
                                'updated_at' => $nowTs,
                            ]);
                    }
                } else {
                    \Illuminate\Support\Facades\DB::table('student_learning_progress')->insert([
                        'student_user_id' => \Illuminate\Support\Facades\Auth::id(),
                        'course_slug' => $modul,
                        'course_title' => $course['title'] ?? $modul,
                        'teacher' => $course['instructor']['name'] ?? '',
                        'category' => $course['category'] ?? 'Pembelajaran',
                        'completed_count' => 0,
                        'total_modules' => max(1, count($course['modules'] ?? [])),
                        'progress_pct' => 0,
                        'last_accessed_at' => $nowTs,
                        'last_opened_at' => $nowTs,
                        'created_at' => $nowTs,
                        'updated_at' => $nowTs,
                    ]);
                }
            }
            return view('pages.student.evaluation-portal', [
                'kuis' => $modul,
                'course' => $course,
                'initialScreen' => 'study'
            ]);
        })->name('belajar');

        // Pengumpulan tugas multi-file + state machine (draft -> submitted -> approved / rejected)
        Route::post('/tugas/{tugas}/draft-file', [\App\Http\Controllers\StudentAssignmentSubmissionController::class, 'uploadDraftFile'])->name('tugas.draft.upload');
        Route::delete('/tugas/{tugas}/draft-file/{fileId}', [\App\Http\Controllers\StudentAssignmentSubmissionController::class, 'deleteDraftFile'])->name('tugas.draft.delete');
        Route::post('/tugas/{tugas}/simpan-meta', [\App\Http\Controllers\StudentAssignmentSubmissionController::class, 'saveDraftMeta'])->name('tugas.meta.save');
        Route::post('/tugas/{tugas}/kumpulkan', [\App\Http\Controllers\StudentAssignmentSubmissionController::class, 'confirmSubmit'])->name('tugas.kumpulkan');

        // Memulai kuis
        Route::get('/kuis/{kuis}', function ($kuis) {
            if (\Illuminate\Support\Facades\Schema::hasTable('pembelajaran_kelas')) {
                $release = \App\Domain\Learning\Models\PembelajaranKelas::where('course_slug', $kuis)
                    ->where('status', 'Terbit')
                    ->orderBy('available_from', 'asc')
                    ->first();
                if ($release && !$release->isUnlocked()) {
                    $openText = $release->available_from
                        ? $release->available_from->timezone(config('app.timezone', 'Asia/Jakarta'))->translatedFormat('l, d M Y • H.i') . ' WIB'
                        : ($release->schedule_label ?: 'sesuai jadwal');
                    return redirect()->route('siswa.beranda')->with('error', "Kuis pada \"{$release->course_title}\" masih terkunci. Akan terbuka otomatis pada {$openText}.");
                }
            }
            $course = \App\Support\LearningDummyData::getCourse($kuis);
            return view('pages.student.evaluation-portal', [
                'kuis' => $kuis,
                'course' => $course,
                'initialScreen' => request()->query('mode') === 'quiz' ? 'quiz' : 'study'
            ]);
        })->name('kuis.mulai');
        Route::post('/kuis/uraian/kumpulkan', [\App\Http\Controllers\QuizSmartAssistantController::class, 'submitEssayQuiz'])->name('kuis.uraian.kumpulkan');
        Route::post('/kuis/kumpulkan', [\App\Http\Controllers\QuizSmartAssistantController::class, 'submitQuizAttempt'])->name('kuis.kumpulkan');
        Route::get('/riwayat-belajar/data', [\App\Http\Controllers\QuizSmartAssistantController::class, 'getLearningProgress'])->name('riwayat.data');
        Route::post('/riwayat-belajar/sinkron', [\App\Http\Controllers\QuizSmartAssistantController::class, 'syncLearningProgress'])->name('riwayat.sinkron');
        Route::get('/presensi/ringkasan', [\App\Http\Controllers\StudentAttendanceController::class, 'studentSummaryJson'])->name('presensi.ringkasan');
        Route::post('/kuis/attempt/simpan', [\App\Http\Controllers\QuizSmartAssistantController::class, 'recordQuizAttempt'])->name('kuis.attempt.simpan');

        // Sertifikat Otomatis
        Route::get('/sertifikat/daftar', [\App\Http\Controllers\CertificateController::class, 'list'])->name('sertifikat.list');
        Route::post('/sertifikat/terbitkan', [\App\Http\Controllers\CertificateController::class, 'issue'])->name('sertifikat.issue');
        Route::get('/sertifikat/{code}/unduh-png', [\App\Http\Controllers\CertificateController::class, 'downloadPng'])->name('sertifikat.unduh-png');
        Route::get('/sertifikat/{code}/image', [\App\Http\Controllers\CertificateController::class, 'image'])->name('sertifikat.image');
        Route::get('/sertifikat/{code}', [\App\Http\Controllers\CertificateController::class, 'show'])->name('sertifikat.lihat');

        // Kompatibilitas alias rute siswa sebelumnya
        Route::view('/beranda', 'pages.student.beranda')->name('beranda');
        Route::view('/riwayat-belajar', 'pages.student.riwayat-belajar');
        Route::get('/sertifikat/{slug}', function ($slug) {
            return redirect()->route('siswa.riwayat');
        });
        Route::get('/jadwal-pelajaran', function() { return redirect('/profil#jadwal'); });
        Route::get('/pencapaian-medali', function() { return redirect('/profil#medali'); });
        Route::view('/prototype-flow', 'pages.student.prototype-flow');
        Route::view('/interactive-flow', 'pages.student.interactive-flow');
        Route::view('/portal-flow', 'pages.student.portal-flow');
        Route::view('/evaluasi', 'pages.student.evaluation-portal')->name('evaluation');
    });

// Alias kompatibilitas global untuk route('student.evaluation')
Route::view('/siswa/evaluasi', 'pages.student.evaluation-portal')->name('student.evaluation');


// =========================================================================
// D. PORTAL GURU (prefix: guru, name: guru., middleware: auth, role:guru)
// =========================================================================
Route::middleware(['auth', 'role:guru'])
    ->prefix('guru')
    ->name('guru.')
    ->group(function () {
        Route::view('/dashboard', 'pages.teacher-portal-app')->name('dashboard');
        Route::view('/portal', 'pages.teacher-portal-app')->name('portal');
        Route::view('/jadwal-mengajar', 'pages.teacher-schedule-app')->name('schedule');
        Route::get('/jadwal-mengajar/pengajuan-saya', [\App\Http\Controllers\Teacher\TeacherRescheduleController::class, 'myRequests'])->name('schedule.reschedule.my');
        Route::post('/jadwal-mengajar/cek-bentrok', [\App\Http\Controllers\Teacher\TeacherRescheduleController::class, 'checkConflict'])->name('schedule.reschedule.check');
        Route::get('/jadwal-mengajar/{schedule}/ajukan-pengganti', [\App\Http\Controllers\Teacher\TeacherRescheduleController::class, 'create'])->name('schedule.reschedule.create');
        Route::post('/jadwal-mengajar/{schedule}/ajukan-pengganti', [\App\Http\Controllers\Teacher\TeacherRescheduleController::class, 'store'])->name('schedule.reschedule.store');
        Route::get('/kelas-wali', [\App\Http\Controllers\Teacher\TeacherHomeroomController::class, 'index'])->name('homeroom');
        Route::post('/kelas-wali/catatan', [\App\Http\Controllers\Teacher\TeacherHomeroomController::class, 'storeNote'])->name('homeroom.note');
        Route::get('/kelas-wali/ekspor-leger', [\App\Http\Controllers\Teacher\TeacherHomeroomController::class, 'exportLeger'])->name('homeroom.export');
        Route::get('/nilai', [\App\Http\Controllers\Teacher\TeacherGradeRecapController::class, 'index'])->name('nilai.index');
        Route::get('/nilai/{classSubjectId}/ekspor', [\App\Http\Controllers\Teacher\TeacherGradeRecapController::class, 'exportXlsx'])->name('nilai.export');
        Route::get('/nilai/{classSubjectId}', [\App\Http\Controllers\Teacher\TeacherGradeRecapController::class, 'show'])->name('nilai.show');
        Route::get('/profil', function () {
            $user = auth()->user()->loadMissing(['teacherProfile', 'roles']);
            return view('pages.teacher.profile', compact('user'));
        })->name('profil');
        Route::get('/profile', function () {
            return redirect()->route('guru.profil');
        });

        // Subgroup kelas/{kelas}
        Route::prefix('kelas/{kelas}')
            ->name('kelas.')
            ->group(function () {
                Route::get('/pembelajaran', function ($kelas) {
                    return view('pages.teacher-portal-app', ['kelas' => $kelas, 'tab' => 'pembelajaran']);
                })->name('pembelajaran');

                Route::get('/tugas', function ($kelas) {
                    return view('pages.teacher-portal-app', ['kelas' => $kelas, 'tab' => 'tugas']);
                })->name('tugas');

                Route::get('/nilai', function ($kelas) {
                    return view('pages.teacher-portal-app', ['kelas' => $kelas, 'tab' => 'nilai']);
                })->name('nilai');

                Route::get('/nilai/ekspor', function ($kelas) {
                    return response()->json(['message' => "Ekspor nilai kelas {$kelas}"]);
                })->name('nilai.ekspor');

                Route::get('/jadwal', function ($kelas) {
                    return view('pages.teacher-schedule-app', ['kelas' => $kelas]);
                })->name('jadwal');

                Route::get('/bank-soal', function ($kelas) {
                    return view('pages.teacher-portal-app', ['kelas' => $kelas, 'tab' => 'bank-soal']);
                })->name('bank-soal');

                Route::get('/pengaturan', function ($kelas) {
                    return view('pages.teacher-portal-app', ['kelas' => $kelas, 'tab' => 'pengaturan']);
                })->name('pengaturan');

                Route::put('/pengaturan', function ($kelas) {
                    return back()->with('success', "Pengaturan kelas {$kelas} berhasil disimpan!");
                })->name('pengaturan.update');
            });

        Route::view('/kelas/sesi-aktif', 'pages.teacher.active-session')->name('active-session');

        // Tugas, Smart Asisten & Penilaian Guru
        Route::post('/tugas', [\App\Http\Controllers\Teacher\AssignmentController::class, 'store'])->name('tugas.store');
        Route::put('/tugas/{assignment}', [\App\Http\Controllers\Teacher\AssignmentController::class, 'update'])->name('tugas.update');
        Route::post('/tugas/cek-kecocokan', [\App\Http\Controllers\Teacher\AssignmentController::class, 'analyzeSimilarity'])->name('tugas.cek-kecocokan');
        Route::post('/pengumpulan/{submission}/nilai', [\App\Http\Controllers\Teacher\AssignmentController::class, 'gradeSubmission'])->name('pengumpulan.nilai');
        Route::post('/kuis/soal', [\App\Http\Controllers\QuizSmartAssistantController::class, 'storeQuestion'])->name('kuis.soal.store');
        Route::post('/kuis/builder/simpan', [\App\Http\Controllers\QuizSmartAssistantController::class, 'saveQuizBuilder'])->name('kuis.builder.simpan');
        Route::post('/kuis/jawaban/{answer}/nilai', [\App\Http\Controllers\QuizSmartAssistantController::class, 'gradeAnswer'])->name('kuis.jawaban.nilai');
        Route::post('/kuis/attempt/{attempt}/nilai', [\App\Http\Controllers\QuizSmartAssistantController::class, 'gradeQuizAttempt'])->name('kuis.attempt.nilai');
        Route::post('/pembelajaran/sampah', [\App\Http\Controllers\Teacher\TeacherCourseTrashController::class, 'trash'])->name('pembelajaran.sampah');
        Route::post('/pembelajaran/pulihkan', [\App\Http\Controllers\Teacher\TeacherCourseTrashController::class, 'restore'])->name('pembelajaran.pulihkan');
        Route::get('/api/kelas-dan-jadwal', [\App\Http\Controllers\Teacher\TeacherClassController::class, 'index'])->name('api.kelas-jadwal');
        Route::post('/pembelajaran/hapus-permanen', [\App\Http\Controllers\Teacher\TeacherCourseTrashController::class, 'forceDelete'])->name('pembelajaran.hapus-permanen');
        Route::post('/pembelajaran/kosongkan-sampah', [\App\Http\Controllers\Teacher\TeacherCourseTrashController::class, 'emptyTrash'])->name('pembelajaran.kosongkan-sampah');
        Route::post('/pembelajaran/retensi', [\App\Http\Controllers\Teacher\TeacherCourseTrashController::class, 'updateRetention'])->name('pembelajaran.retensi');
        Route::post('/pembelajaran/penerbitan', [\App\Http\Controllers\Teacher\TeacherCoursePublishController::class, 'save'])->name('pembelajaran.penerbitan');
        Route::get('/presensi', [\App\Http\Controllers\StudentAttendanceController::class, 'getForTeacher'])->name('presensi.index');
        Route::post('/presensi/simpan', [\App\Http\Controllers\StudentAttendanceController::class, 'storeForTeacher'])->name('presensi.simpan');
    });

Route::middleware('auth')->get('/tugas-file/{fileId}', [\App\Http\Controllers\StudentAssignmentSubmissionController::class, 'servePrivateFile'])->name('tugas.file.serve');

// Fitur Impor & Ekspor Pembelajaran untuk Guru (PDF, Excel, Word)
Route::post('/guru/pembelajaran/impor', [\App\Http\Controllers\LearningImportExportController::class, 'import'])->name('guru.pembelajaran.impor');
Route::get('/guru/pembelajaran/ekspor', [\App\Http\Controllers\LearningImportExportController::class, 'export'])->name('guru.pembelajaran.ekspor');
Route::get('/guru/pembelajaran/template', [\App\Http\Controllers\LearningImportExportController::class, 'downloadTemplate'])->name('guru.pembelajaran.template');
Route::get('/guru/pembelajaran/template-word', [\App\Http\Controllers\LearningImportExportController::class, 'downloadWordTemplate'])->name('guru.pembelajaran.template.word');
Route::get('/guru/pembelajaran/template-excel', [\App\Http\Controllers\LearningImportExportController::class, 'downloadExcelTemplate'])->name('guru.pembelajaran.template.excel');
Route::get('/import-template/{type}', [\App\Http\Controllers\ImportTemplateController::class, 'download'])->name('import.template');
Route::post('/admin/siswa/import', [\App\Http\Controllers\ImportTemplateController::class, 'importStudents'])->name('admin.siswa.import');
Route::post('/guru/media/upload', [\App\Http\Controllers\MediaUploadController::class, 'upload'])->name('guru.media.upload');


// =========================================================================
// E. PORTAL WALI MURID (prefix: wali, name: wali., middleware: auth, role:wali)
// =========================================================================
Route::middleware(['auth', 'role:wali'])
    ->prefix('wali')
    ->name('wali.')
    ->group(function () {
        Route::get('/ringkasan', [\App\Http\Controllers\ParentPortalController::class, 'dashboard'])->name('ringkasan');
        Route::get('/dashboard', [\App\Http\Controllers\ParentPortalController::class, 'dashboard'])->name('dashboard');
        Route::get('/nilai-progres', [\App\Http\Controllers\ParentPortalController::class, 'grades'])->name('nilai');
        Route::get('/kehadiran-jadwal', [\App\Http\Controllers\ParentPortalController::class, 'attendanceSchedule'])->name('jadwal-kehadiran');
        Route::get('/pengumuman', [\App\Http\Controllers\ParentPortalController::class, 'announcements'])->name('pengumuman');
        Route::get('/bantuan', [\App\Http\Controllers\ParentPortalController::class, 'help'])->name('bantuan');
        Route::post('/bantuan', [\App\Http\Controllers\ParentPortalController::class, 'storeHelpTicket'])->name('bantuan.store');
        Route::view('/profile', 'pages.parent.profile')->name('profile');
        Route::view('/profil', 'pages.parent.profile');
        Route::get('/laporan/unduh', function () {
            return response()->json(['message' => 'Mengunduh Laporan Bulanan (PDF)...']);
        })->name('laporan.unduh');
    });


// =========================================================================
// RUTE LAINNYA & ADMINISTRASI (Super Admin / Admin Sekolah / Kepsek)
// =========================================================================
Route::get('/media/maskot-admin-sekolah', function () {
    $path = base_path('asset/asset maskot/Maskot burung hantu admin sekolah.png');
    abort_unless(is_file($path), 404);
    return response()->file($path, ['Cache-Control' => 'public, max-age=86400']);
})->name('media.maskot-admin-sekolah');

Route::get('/media/gedung-sekolah-sidebar', function () {
    $path = base_path('asset/asset maskot/Gedung sekolah tanpa bendera.png');
    abort_unless(is_file($path), 404);
    return response()->file($path, ['Cache-Control' => 'public, max-age=86400']);
})->name('media.gedung-sekolah-sidebar');

Route::get('/media/maskot-manajemen-akun', function () {
    $path = base_path('asset/asset maskot/Burung hantu biru dengan mata berkedip.png');
    abort_unless(is_file($path), 404);
    return response()->file($path, ['Cache-Control' => 'public, max-age=86400']);
})->name('media.maskot-manajemen-akun');

Route::get('/media/maskot-manajemen-kelas', function () {
    $path = base_path('asset/asset maskot/Maskot burung hantu kelas vokasi.png');
    abort_unless(is_file($path), 404);
    return response()->file($path, ['Cache-Control' => 'public, max-age=86400']);
})->name('media.maskot-manajemen-kelas');

Route::get('/media/maskot-mata-pelajaran', function () {
    $path = base_path('asset/asset maskot/Burung hantu belajar dengan ikon pendidikan.png');
    abort_unless(is_file($path), 404);
    return response()->file($path, ['Cache-Control' => 'public, max-age=86400']);
})->name('media.maskot-mata-pelajaran');

Route::get('/media/maskot-jadwal-pelajaran', function () {
    $path = base_path('asset/asset maskot/Burung Hantu Menyusun Jadwal Pelajaran.png');
    abort_unless(is_file($path), 404);
    return response()->file($path, ['Cache-Control' => 'public, max-age=86400']);
})->name('media.maskot-jadwal-pelajaran');

Route::get('/media/maskot-pengumuman-sekolah', function () {
    $path = base_path('asset/asset maskot/Burung hantu menyerukan pengumuman sekolah.png');
    abort_unless(is_file($path), 404);
    return response()->file($path, ['Cache-Control' => 'public, max-age=86400']);
})->name('media.maskot-pengumuman-sekolah');

Route::get('/media/maskot-tiket-bantuan', function () {
    $path = base_path('asset/asset maskot/Burung Hantu Bantuan E-Learning-3.png');
    abort_unless(is_file($path), 404);
    return response()->file($path, ['Cache-Control' => 'public, max-age=86400']);
})->name('media.maskot-tiket-bantuan');

Route::get('/media/maskot-laporan-rekap', function () {
    $path = base_path('asset/asset maskot/Burung Hantu Laporan dan Rekap-2.png');
    abort_unless(is_file($path), 404);
    return response()->file($path, ['Cache-Control' => 'public, max-age=86400']);
})->name('media.maskot-laporan-rekap');

Route::get('/media/maskot-profil-wali-murid', function () {
    $path = base_path('asset/asset hero banner wali murid/Stiker burung hantu dan kartu keluarga.png');
    abort_unless(is_file($path), 404);
    return response()->file($path, ['Cache-Control' => 'public, max-age=86400']);
})->name('media.maskot-profil-wali-murid');

Route::get('/media/maskot-pengaturan-sekolah', function () {
    $path = base_path('asset/asset maskot/Burung Hantu Mengatur Sekolah-1.png');
    abort_unless(is_file($path), 404);
    return response()->file($path, ['Cache-Control' => 'public, max-age=86400']);
})->name('media.maskot-pengaturan-sekolah');

Route::get('/media/template-kartu-login', function () {
    $path = base_path('asset/kartu login/Kartu login sekolah dengan maskot burung hantu.png');
    abort_unless(is_file($path), 404);
    return response()->file($path, ['Cache-Control' => 'public, max-age=86400']);
})->name('media.template-kartu-login');

Route::get('/media/template-kartu-login-guru', function () {
    $path = base_path('asset/kartu login/Kartu login guru SMK Mutuharjo.png');
    abort_unless(is_file($path), 404);
    return response()->file($path, ['Cache-Control' => 'public, max-age=86400']);
})->name('media.template-kartu-login-guru');

Route::get('/media/template-kartu-login-wali', function () {
    $path = base_path('asset/kartu login/Kartu login Wali Murid.png');
    abort_unless(is_file($path), 404);
    return response()->file($path, ['Cache-Control' => 'public, max-age=86400']);
})->name('media.template-kartu-login-wali');

Route::view('/profil', 'pages.profile')->name('profile');
Route::view('/profile', 'pages.profile');

Route::middleware('auth')->group(function () {
    // Notifikasi Lonceng & Floating Notification Card (Semua Portal)
    Route::get('/api/notifications', [\App\Http\Controllers\UserNotificationController::class, 'index'])->name('notifications.index');
    Route::post('/api/notifications/read-all', [\App\Http\Controllers\UserNotificationController::class, 'markAllRead'])->name('notifications.read-all');
    Route::post('/api/notifications/{id}/read', [\App\Http\Controllers\UserNotificationController::class, 'markRead'])->whereNumber('id')->name('notifications.read');

    // Admin Subsystem
    Route::middleware(['role:' . RoleEnum::SUPER_ADMIN->value . ',' . RoleEnum::SCHOOL_ADMIN->value])
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::view('/dashboard', 'pages.admin.dashboard')->name('dashboard');
            Route::get('/akun/data', [\App\Http\Controllers\Admin\AdminAccountController::class, 'index'])->name('akun.data');
            Route::get('/akun/template', [\App\Http\Controllers\Admin\AdminAccountController::class, 'downloadTemplate'])->name('akun.template');
            Route::get('/akun/export', [\App\Http\Controllers\Admin\AdminAccountController::class, 'export'])->name('akun.export');
            Route::get('/akun/cetak-kartu', [\App\Http\Controllers\Admin\AdminAccountController::class, 'printCards'])->name('akun.print-cards');
            Route::post('/akun/import/preview', [\App\Http\Controllers\Admin\AdminAccountController::class, 'previewImport'])->name('akun.import.preview');
            Route::post('/akun/import/execute', [\App\Http\Controllers\Admin\AdminAccountController::class, 'executeImport'])->name('akun.import.execute');
            Route::post('/akun/tambah', [\App\Http\Controllers\Admin\AdminAccountController::class, 'store'])->name('akun.tambah');
            Route::post('/akun/{user}/update', [\App\Http\Controllers\Admin\AdminAccountController::class, 'update'])->name('akun.update');
            Route::post('/akun/{user}/reset-password', [\App\Http\Controllers\Admin\AdminAccountController::class, 'resetPassword'])->name('akun.reset-password');
            Route::post('/akun/{user}/toggle-active', [\App\Http\Controllers\Admin\AdminAccountController::class, 'toggleActive'])->name('akun.toggle-active');
            Route::delete('/akun/{user}', [\App\Http\Controllers\Admin\AdminAccountController::class, 'destroy'])->name('akun.destroy');
            Route::get('/pengaturan/data', [\App\Http\Controllers\Admin\AdminSchoolSettingController::class, 'index'])->name('pengaturan.data');
            Route::post('/pengaturan/simpan', [\App\Http\Controllers\Admin\AdminSchoolSettingController::class, 'update'])->name('pengaturan.simpan');
            Route::get('/laporan/data', [\App\Http\Controllers\Admin\AdminReportController::class, 'index'])->name('laporan.data');
            Route::get('/laporan/export', [\App\Http\Controllers\Admin\AdminReportController::class, 'exportXlsx'])->name('laporan.export');
            Route::get('/tiket/data', [\App\Http\Controllers\SupportTicketController::class, 'adminIndex'])->name('tiket.data');
            Route::post('/tiket/{id}/balas', [\App\Http\Controllers\SupportTicketController::class, 'adminReply'])->name('tiket.balas');
            Route::post('/tiket/{id}/spam', [\App\Http\Controllers\SupportTicketController::class, 'adminToggleSpam'])->name('tiket.spam');
            Route::delete('/tiket/{id}', [\App\Http\Controllers\SupportTicketController::class, 'adminDestroy'])->name('tiket.hapus');
            Route::get('/pengumuman/data', [\App\Http\Controllers\Admin\AdminAnnouncementController::class, 'index'])->name('pengumuman.data');
            Route::post('/pengumuman/tambah', [\App\Http\Controllers\Admin\AdminAnnouncementController::class, 'store'])->name('pengumuman.tambah');
            Route::post('/pengumuman/{id}/update', [\App\Http\Controllers\Admin\AdminAnnouncementController::class, 'update'])->name('pengumuman.update');
            Route::post('/pengumuman/{id}/toggle-pin', [\App\Http\Controllers\Admin\AdminAnnouncementController::class, 'togglePin'])->name('pengumuman.toggle-pin');
            Route::delete('/pengumuman/{id}', [\App\Http\Controllers\Admin\AdminAnnouncementController::class, 'destroy'])->name('pengumuman.hapus');
            Route::get('/mapel/data', [\App\Http\Controllers\Admin\AdminSubjectAssignmentController::class, 'index'])->name('mapel.data');
            Route::get('/mapel/template', [\App\Http\Controllers\Admin\AdminSubjectAssignmentController::class, 'downloadSubjectTemplate'])->name('mapel.template');
            Route::get('/mapel/export', [\App\Http\Controllers\Admin\AdminSubjectAssignmentController::class, 'exportSubjectsXlsx'])->name('mapel.export');
            Route::post('/mapel/import', [\App\Http\Controllers\Admin\AdminSubjectAssignmentController::class, 'importSubjects'])->name('mapel.import');
            Route::post('/mapel/tambah', [\App\Http\Controllers\Admin\AdminSubjectAssignmentController::class, 'storeSubject'])->name('mapel.tambah');
            Route::post('/mapel/{subjectId}/update', [\App\Http\Controllers\Admin\AdminSubjectAssignmentController::class, 'updateSubject'])->name('mapel.update');
            Route::post('/mapel/{subjectId}/toggle', [\App\Http\Controllers\Admin\AdminSubjectAssignmentController::class, 'toggleSubject'])->name('mapel.toggle');
            Route::delete('/mapel/{subjectId}', [\App\Http\Controllers\Admin\AdminSubjectAssignmentController::class, 'deleteSubject'])->name('mapel.hapus');
            Route::post('/penugasan/tambah', [\App\Http\Controllers\Admin\AdminSubjectAssignmentController::class, 'storeAssignment'])->name('penugasan.tambah');
            Route::delete('/penugasan/{assignmentId}', [\App\Http\Controllers\Admin\AdminSubjectAssignmentController::class, 'deleteAssignment'])->name('penugasan.hapus');
            Route::get('/kelas/data', [\App\Http\Controllers\Admin\AdminClassScheduleController::class, 'index'])->name('kelas.data');
            Route::get('/kelas/template', [\App\Http\Controllers\Admin\AdminClassScheduleController::class, 'downloadClassTemplate'])->name('kelas.template');
            Route::get('/kelas/ekspor', [\App\Http\Controllers\Admin\AdminClassScheduleController::class, 'exportClasses'])->name('kelas.export');
            Route::post('/kelas/import/preview', [\App\Http\Controllers\Admin\AdminClassScheduleController::class, 'previewClassImport'])->name('kelas.import.preview');
            Route::post('/kelas/import/execute', [\App\Http\Controllers\Admin\AdminClassScheduleController::class, 'executeClassImport'])->name('kelas.import.execute');
            Route::post('/kelas/tambah', [\App\Http\Controllers\Admin\AdminClassScheduleController::class, 'storeClass'])->name('kelas.tambah');
            Route::post('/kelas/{classId}/wali', [\App\Http\Controllers\Admin\AdminClassScheduleController::class, 'setHomeroomTeacher'])->name('kelas.wali');
            Route::post('/kelas/{classId}/siswa/tambah', [\App\Http\Controllers\Admin\AdminClassScheduleController::class, 'addStudents'])->name('kelas.siswa.tambah');
            Route::post('/kelas/{classId}/siswa/keluarkan', [\App\Http\Controllers\Admin\AdminClassScheduleController::class, 'removeStudent'])->name('kelas.siswa.keluarkan');
            Route::post('/kelas/{classId}/jadwal/tautkan', [\App\Http\Controllers\Admin\AdminClassScheduleController::class, 'assignSchedulesToClass'])->name('kelas.jadwal.tautkan');
            Route::post('/kelas/{classId}/jadwal/terapkan-paket', [\App\Http\Controllers\Admin\AdminClassScheduleController::class, 'applyPackageToClass'])->name('kelas.jadwal.terapkan-paket');
            Route::post('/kelas/{classId}/update', [\App\Http\Controllers\Admin\AdminClassScheduleController::class, 'updateClass'])->name('kelas.update');
            Route::post('/kelas/{classId}/siswa/pindah', [\App\Http\Controllers\Admin\AdminClassScheduleController::class, 'moveStudents'])->name('kelas.siswa.pindah');
            Route::get('/kelas/{slug}', function (string $slug) {
                return view('pages.admin.dashboard', ['initialClassSlug' => $slug]);
            })->name('kelas.detail');
            Route::post('/jadwal/tambah', [\App\Http\Controllers\Admin\AdminClassScheduleController::class, 'storeSchedule'])->name('jadwal.tambah');
            Route::get('/jadwal/template', [\App\Http\Controllers\Admin\AdminClassScheduleController::class, 'downloadTimetableTemplate'])->name('jadwal.template');
            Route::get('/jadwal/export-all', [\App\Http\Controllers\Admin\AdminClassScheduleController::class, 'exportAllTimetablesXlsx'])->name('jadwal.export_all');
            Route::get('/jadwal-pengganti', [\App\Http\Controllers\Admin\AdminRescheduleController::class, 'index'])->name('jadwal.reschedule.index');
            Route::post('/jadwal-pengganti/{id}/setujui', [\App\Http\Controllers\Admin\AdminRescheduleController::class, 'approve'])->name('jadwal.reschedule.approve');
            Route::post('/jadwal-pengganti/{id}/tolak', [\App\Http\Controllers\Admin\AdminRescheduleController::class, 'reject'])->name('jadwal.reschedule.reject');
            Route::post('/jadwal/import/preview', [\App\Http\Controllers\Admin\AdminClassScheduleController::class, 'previewTimetableImport'])->name('jadwal.import.preview');
            Route::get('/jadwal/{packageId}/export', [\App\Http\Controllers\Admin\AdminClassScheduleController::class, 'exportTimetablePackageRowsCsv'])->name('jadwal.export');
            Route::delete('/jadwal/{scheduleId}', [\App\Http\Controllers\Admin\AdminClassScheduleController::class, 'deleteSchedule'])->name('jadwal.hapus');
            Route::post('/jadwal/paket/tambah', [\App\Http\Controllers\Admin\AdminClassScheduleController::class, 'storeTimetablePackage'])->name('jadwal.paket.tambah');
            Route::post('/jadwal/paket/{packageId}/update', [\App\Http\Controllers\Admin\AdminClassScheduleController::class, 'updateTimetablePackage'])->name('jadwal.paket.update');
            Route::post('/jadwal/paket/slot/{slotId}/update', [\App\Http\Controllers\Admin\AdminClassScheduleController::class, 'updateTimetableSlot'])->name('jadwal.paket.slot.update');
            Route::delete('/jadwal/paket/{packageId}', [\App\Http\Controllers\Admin\AdminClassScheduleController::class, 'deleteTimetablePackage'])->name('jadwal.paket.hapus');
            Route::get('/jadwal/paket/{packageId}/export', [\App\Http\Controllers\Admin\AdminClassScheduleController::class, 'exportTimetablePackageCsv'])->name('jadwal.paket.export');
            Route::get('/siswa', function () {
                return redirect()->route('admin.dashboard', ['menu' => 'siswa']);
            })->name('siswa');
            Route::view('/profile', 'pages.admin.profile')->name('profile');
        Route::view('/profil', 'pages.admin.profile');
        Route::view('/school-profile', 'pages.admin.school-profile')->name('school-profile');
            Route::view('/academic-periods', 'pages.admin.academic-periods')->name('academic-periods');
            Route::view('/parent-links', 'pages.admin.parent-links')->name('parent-links');
            Route::get('/audit-logs', [AdminAuditController::class, 'index'])->name('audit-logs');
        });

    // Principal Subsystem
    Route::middleware(['role:' . RoleEnum::PRINCIPAL->value])
        ->prefix('kepsek')
        ->name('principal.')
        ->group(function () {
            Route::view('/dashboard', 'pages.principal.dashboard')->name('dashboard');
        });

    // Superadmin Dashboard
    Route::middleware(['role:' . RoleEnum::SUPER_ADMIN->value])
        ->prefix('superadmin')
        ->name('superadmin.')
        ->group(function () {
            Route::view('/dashboard', 'pages.superadmin.dashboard')->name('dashboard');
        });
});
