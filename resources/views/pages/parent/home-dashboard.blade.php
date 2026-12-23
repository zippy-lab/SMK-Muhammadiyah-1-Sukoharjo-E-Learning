<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Wali Murid - SMK Mutuharjo E-Learning</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    }
                }
            }
        }
    </script>
</head>
@php
    $categoryBadgeMap = [
        'Akademik' => 'bg-blue-50 text-blue-700 border-blue-200',
        'Kegiatan Sekolah' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'Administrasi' => 'bg-amber-50 text-amber-700 border-amber-200',
        'Penting' => 'bg-rose-50 text-rose-700 border-rose-200',
    ];
@endphp
<body class="bg-slate-50 font-sans antialiased text-slate-800 min-h-screen overflow-x-clip">
    <div class="min-h-screen bg-slate-50 p-4 sm:p-6 md:p-8 flex flex-col">
        <div class="max-w-7xl mx-auto w-full flex flex-col md:flex-row gap-6 items-start flex-1">

            @include('pages.parent.partials.sidebar')

            <!-- MAIN CONTENT AREA -->
            <main class="flex-1 flex flex-col gap-5 min-w-0 w-full">
                <!-- Hero Banner Terang (Sticky + fade mask) -->
                <div class="sticky top-0 z-30 -mt-4 sm:-mt-6 md:-mt-8 pointer-events-none">
                    <div class="bg-slate-50 pt-4 sm:pt-6 md:pt-8 pb-1">
                        <div class="pointer-events-auto relative bg-gradient-to-r from-blue-50 via-sky-50/70 to-white border border-blue-100/80 rounded-2xl p-5 sm:p-7 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-5 shadow-xs overflow-hidden">
                            <div class="z-10 space-y-2 max-w-2xl">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="bg-blue-100/80 border border-blue-200/80 text-blue-700 text-[11px] font-bold px-3 py-1 rounded-full inline-block">
                                        SMK Mutuharjo &gt; Dashboard
                                    </span>
                                    <a href="{{ route('wali.profile') }}" class="inline-flex items-center gap-2 bg-white hover:bg-slate-50 border border-slate-200 rounded-full py-1 pl-1.5 pr-3 transition shadow-2xs">
                                        <span class="w-5 h-5 rounded-full bg-blue-600 text-white font-bold text-[10px] flex items-center justify-center">{{ $initials }}</span>
                                        <span class="text-xs font-bold text-slate-700">{{ $parentName }}</span>
                                    </a>
                                </div>
                                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">Dashboard Wali Murid</h1>
                                <p class="text-sm text-slate-600 leading-relaxed">
                                    Pantau perkembangan akademik, kehadiran harian, dan pengumuman resmi sekolah untuk <span class="font-bold text-slate-800">{{ $studentName }}</span>.
                                </p>
                            </div>

                            <div class="flex items-center gap-4 z-10 self-center lg:self-auto shrink-0">
                                <img src="{{ url('/images/owl-wali-kelas.png') }}" alt="Maskot Burung Hantu SMK Mutuharjo" class="w-24 h-24 sm:w-28 sm:h-28 object-contain drop-shadow-sm">
                            </div>
                        </div>
                    </div>
                    <div class="h-5 bg-gradient-to-b from-slate-50 via-slate-50/80 to-transparent"></div>
                </div>

                <!-- 3 Kartu Metrik Utama -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs flex items-center gap-4">
                        <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500 font-medium">Anak Terdaftar</p>
                            <p class="text-xl font-extrabold text-slate-900">{{ $childCount }}</p>
                        </div>
                    </div>
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs flex items-center gap-4">
                        <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500 font-medium">Persentase Kehadiran</p>
                            <p class="text-xl font-extrabold text-slate-900">{{ $attendanceRateDisplay }}</p>
                        </div>
                    </div>
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs flex items-center gap-4">
                        <div class="w-11 h-11 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500 font-medium">Rata-Rata Nilai</p>
                            <p class="text-xl font-extrabold text-slate-900">{{ $averageScoreDisplay }}</p>
                        </div>
                    </div>
                </div>

                <!-- Kartu Profil Anak -->
                <div class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-4 min-w-0">
                        <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 font-extrabold text-base flex items-center justify-center shrink-0 border border-blue-100">
                            {{ $studentInitials }}
                        </div>
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="text-base font-extrabold text-slate-900 truncate">{{ $studentName }}</h2>
                                <span class="px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-700 text-[11px] font-bold">{{ $studentClass }}</span>
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full border text-[11px] font-bold {{ $todayAttendanceBadgeClass }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $todayAttendanceDotClass }}"></span>
                                    {{ $todayAttendanceStatus }}
                                </span>
                            </div>
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-500 mt-1.5">
                                <span>NISN: <span class="font-mono font-semibold text-slate-700">{{ $studentNisn }}</span></span>
                                <span class="text-slate-300">&bull;</span>
                                <span>Wali Kelas: <span class="font-semibold text-slate-700">{{ $homeroomTeacherName }}</span></span>
                            </div>
                        </div>
                    </div>
                    <button type="button" onclick="document.getElementById('childDetailModal').classList.remove('hidden')" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-bold transition cursor-pointer shrink-0">
                        <span>Lihat Detail</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                </div>

                <!-- Grid 2 Kolom Konten Utama -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-1">
                    <!-- Kolom Kiri (2/3 lebar) -->
                    <div class="lg:col-span-2 flex flex-col gap-6">
                        <!-- Kartu Jadwal & Presensi Hari Ini -->
                        <section id="jadwal-presensi-hari-ini" class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-xs">
                            <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-slate-100">
                                <div>
                                    <h3 class="text-base font-extrabold text-slate-900">Jadwal &amp; Presensi Hari Ini</h3>
                                    <p class="text-xs text-slate-500 mt-0.5">{{ $todayDateFormatted }} &bull; Kelas {{ $studentClass }}</p>
                                </div>
                                <a href="{{ route('wali.jadwal-kehadiran') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700">
                                    Jadwal Lengkap &rarr;
                                </a>
                            </div>

                            @if ($todaySchedules->isEmpty())
                                <div class="py-8 text-center">
                                    <p class="text-sm font-bold text-slate-700">Tidak ada jadwal pelajaran untuk hari {{ $todayDayName }}.</p>
                                    <p class="text-xs text-slate-500 mt-1">Jadwal aktif akan tampil otomatis sesuai pengaturan jadwal kelas {{ $studentClass }}.</p>
                                </div>
                            @else
                                <div class="divide-y divide-slate-100 mt-2">
                                    @foreach ($todaySchedules as $slot)
                                        @php
                                            $slotStatusRaw = $todaySubjectStatuses[(int) ($slot->subject_id ?? 0)] ?? null;
                                            if (in_array($slotStatusRaw, ['hadir', 'present', 'h'], true)) {
                                                $slotBadge = ['label' => 'Hadir', 'cls' => 'bg-emerald-50 text-emerald-700 border-emerald-200'];
                                            } elseif (in_array($slotStatusRaw, ['izin', 'sakit', 'excused', 'i', 's'], true)) {
                                                $slotBadge = ['label' => 'Izin', 'cls' => 'bg-amber-50 text-amber-700 border-amber-200'];
                                            } elseif ($todayAttendanceStatus === 'Hadir Hari Ini') {
                                                $slotBadge = ['label' => 'Hadir', 'cls' => 'bg-emerald-50 text-emerald-700 border-emerald-200'];
                                            } elseif ($todayAttendanceStatus === 'Izin') {
                                                $slotBadge = ['label' => 'Izin', 'cls' => 'bg-amber-50 text-amber-700 border-amber-200'];
                                            } else {
                                                $slotBadge = ['label' => 'Belum Presensi', 'cls' => 'bg-slate-100 text-slate-600 border-slate-200'];
                                            }
                                            $startShort = substr((string) $slot->start_time, 0, 5);
                                            $endShort = substr((string) $slot->end_time, 0, 5);
                                        @endphp
                                        <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                                            <div class="flex items-start sm:items-center gap-3 min-w-0">
                                                <span class="font-mono text-xs font-bold text-blue-700 bg-blue-50 border border-blue-100 px-2.5 py-1 rounded-lg shrink-0">
                                                    {{ $startShort }} - {{ $endShort }}
                                                </span>
                                                <div class="min-w-0">
                                                    <div class="text-sm font-bold text-slate-900 truncate">{{ $slot->subject_name ?? 'Mata Pelajaran' }}</div>
                                                    <div class="text-xs text-slate-500 truncate">{{ $slot->teacher_name ?? 'Guru Pengampu' }}</div>
                                                </div>
                                            </div>
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full border text-[11px] font-bold self-start sm:self-auto shrink-0 {{ $slotBadge['cls'] }}">
                                                {{ $slotBadge['label'] }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </section>

                        <!-- Kartu Nilai & Tugas Terbaru -->
                        <section id="nilai-tugas-terbaru" class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-xs">
                            <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-slate-100">
                                <div>
                                    <h3 class="text-base font-extrabold text-slate-900">Nilai &amp; Tugas Terbaru</h3>
                                    <p class="text-xs text-slate-500 mt-0.5">Aktivitas kuis, penilaian, dan tenggat tugas terbaru {{ $studentName }}.</p>
                                </div>
                                <a href="{{ route('wali.nilai') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700">
                                    Nilai &amp; Progres &rarr;
                                </a>
                            </div>

                            @if ($recentActivities->isEmpty())
                                <div class="py-8 text-center">
                                    <p class="text-sm font-bold text-slate-700">Belum ada aktivitas nilai atau tugas terbaru.</p>
                                    <p class="text-xs text-slate-500 mt-1">Riwayat nilai kuis dan pengumpulan tugas siswa akan otomatis tampil di sini.</p>
                                </div>
                            @else
                                <div class="divide-y divide-slate-100 mt-2">
                                    @foreach ($recentActivities as $act)
                                        <div class="py-3.5 flex items-center justify-between gap-3">
                                            <div class="min-w-0">
                                                <div class="flex items-center gap-2">
                                                    <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 text-[10px] font-bold uppercase">{{ $act->type }}</span>
                                                    <span class="text-sm font-bold text-slate-900 truncate">{{ $act->title }}</span>
                                                </div>
                                                <p class="text-xs text-slate-500 mt-1 truncate">{{ $act->subtitle }}</p>
                                            </div>
                                            <div class="flex items-center gap-2.5 shrink-0">
                                                @if ($act->score !== null)
                                                    <span class="font-mono text-sm font-extrabold text-slate-900">{{ $act->score }}</span>
                                                @endif
                                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold {{ $act->status_class }}">
                                                    {{ $act->status_label }}
                                                </span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </section>
                    </div>

                    <!-- Kolom Kanan (1/3 lebar) -->
                    <div class="lg:col-span-1 flex flex-col gap-6">
                        <!-- Kartu Pengumuman Sekolah Terbaru -->
                        <section id="pengumuman-sekolah-terbaru" class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-xs">
                            <div class="flex items-center justify-between gap-2 pb-4 border-b border-slate-100">
                                <h3 class="text-base font-extrabold text-slate-900">Pengumuman Sekolah Terbaru</h3>
                                <a href="{{ route('wali.pengumuman') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700 shrink-0">
                                    Lihat Semua &rarr;
                                </a>
                            </div>

                            @if ($latestAnnouncements->isEmpty())
                                <div class="py-8 text-center">
                                    <p class="text-xs font-bold text-slate-700">Belum ada pengumuman terbaru.</p>
                                    <p class="text-[11px] text-slate-500 mt-1">Pengumuman resmi dari sekolah untuk Wali Murid akan muncul di sini.</p>
                                </div>
                            @else
                                <div class="space-y-3 mt-4">
                                    @foreach ($latestAnnouncements as $ann)
                                        @php
                                            $cat = $ann->category ?? 'Akademik';
                                            $catClass = $categoryBadgeMap[$cat] ?? 'bg-slate-100 text-slate-700 border-slate-200';
                                            $pubDate = !empty($ann->published_at) ? \Illuminate\Support\Carbon::parse($ann->published_at)->translatedFormat('d M Y') : \Illuminate\Support\Carbon::parse($ann->created_at)->translatedFormat('d M Y');
                                        @endphp
                                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 space-y-1.5">
                                            <div class="flex items-center justify-between gap-2">
                                                <span class="px-2 py-0.5 rounded-full border text-[10px] font-bold {{ $catClass }}">{{ $cat }}</span>
                                                <span class="text-[11px] text-slate-400">{{ $pubDate }}</span>
                                            </div>
                                            <h4 class="text-xs font-extrabold text-slate-900 leading-snug">{{ $ann->title }}</h4>
                                            <p class="text-[11px] text-slate-600 line-clamp-2">{{ \Illuminate\Support\Str::limit(strip_tags((string) $ann->content), 95) }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </section>

                        <!-- Kartu Mini Wali Kelas -->
                        <section class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Wali Kelas {{ $studentClass }}</p>
                                    <h3 class="text-sm font-extrabold text-slate-900 truncate">{{ $homeroomTeacherName }}</h3>
                                </div>
                            </div>
                            <p class="text-xs text-slate-500 leading-relaxed">
                                Butuh koordinasi terkait kehadiran atau perkembangan belajar {{ $studentName }}?
                            </p>
                            <a href="{{ route('wali.bantuan') }}" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-xs transition">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>Hubungi Sekolah / Bantuan</span>
                            </a>
                        </section>
                    </div>
                </div>
                <!-- Modal Detail Anak -->
                <div id="childDetailModal" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4" onclick="if (event.target === this) this.classList.add('hidden')">
                    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 space-y-4">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                            <h3 class="text-base font-extrabold text-slate-900">Detail Data Anak</h3>
                            <button type="button" onclick="document.getElementById('childDetailModal').classList.add('hidden')" class="w-8 h-8 rounded-full hover:bg-slate-100 text-slate-500 font-bold cursor-pointer">✕</button>
                        </div>
                        <div class="divide-y divide-slate-100 text-xs">
                            <div class="py-2 flex justify-between"><span class="text-slate-500">Nama Lengkap</span><span class="font-bold text-slate-900">{{ $studentName }}</span></div>
                            <div class="py-2 flex justify-between"><span class="text-slate-500">Kelas</span><span class="font-bold text-blue-600">{{ $studentClass }}</span></div>
                            <div class="py-2 flex justify-between"><span class="text-slate-500">Wali Kelas</span><span class="font-bold text-slate-800">{{ $homeroomTeacherName }}</span></div>
                            <div class="py-2 flex justify-between"><span class="text-slate-500">Status Hari Ini</span><span class="font-bold text-slate-800">{{ $todayAttendanceStatus }}</span></div>
                            <div class="py-2 flex justify-between"><span class="text-slate-500">NISN</span><span class="font-mono font-bold text-slate-800">{{ $studentNisn }}</span></div>
                            <div class="py-2 flex justify-between"><span class="text-slate-500">Tanggal Lahir</span><span class="font-semibold text-slate-800">{{ $studentBirth }}</span></div>
                            <div class="py-2 flex justify-between"><span class="text-slate-500">Jenis Kelamin</span><span class="font-semibold text-slate-800">{{ $studentGender }}</span></div>
                        </div>
                        <div class="flex justify-end pt-2">
                            <button type="button" onclick="document.getElementById('childDetailModal').classList.add('hidden')" class="px-5 py-2 rounded-xl bg-blue-600 text-white text-xs font-bold cursor-pointer">Tutup</button>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
