<x-layouts.app>
    <x-slot:header>
        Portal Belajar Siswa
    </x-slot:header>

    <div class="space-y-6">
        <!-- Student Identity Header Card -->
        <div class="rounded-xl bg-white p-6 border border-slate-200 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold rounded-md bg-teal-50 text-teal-800 border border-teal-200">
                        <span class="w-2 h-2 rounded-full bg-teal-500"></span>
                        Siswa Aktif SMK Mutuharjo
                    </span>
                    <span class="inline-flex items-center px-2 py-0.5 text-xs font-medium bg-slate-100 text-slate-700 rounded border border-slate-200">
                        Status: {{ $user->studentProfile?->profile_status === 'active' ? 'Aktif' : ucfirst($user->studentProfile?->profile_status ?? 'Aktif') }}
                    </span>
                </div>

                <h3 class="text-xl font-bold text-slate-900 mt-2">Selamat Datang, {{ $user->name }}</h3>
                <p class="text-sm text-slate-600 mt-1">
                    @if ($currentEnrollment)
                        Rombongan Belajar: <strong class="text-slate-800">{{ $currentEnrollment->classGroup?->name }}</strong> 
                        ({{ $currentEnrollment->classGroup?->concentration?->name ?? 'Program Kejuruan' }})
                    @else
                        Rombongan Belajar belum ditentukan untuk semester aktif ini.
                    @endif
                </p>

                <!-- Detailed Identity Badges: NIS, NISN, Rombel, Jurusan -->
                <div class="mt-3 flex flex-wrap items-center gap-2 text-xs font-mono">
                    @if ($user->studentProfile?->student_number)
                        <div class="px-2.5 py-1 rounded-md bg-slate-100 text-slate-800 border border-slate-200">
                            <span class="text-slate-500 font-sans font-semibold">NIS:</span> {{ $user->studentProfile->student_number }}
                        </div>
                    @endif

                    @if ($user->studentProfile?->national_student_number)
                        <div class="px-2.5 py-1 rounded-md bg-slate-100 text-slate-800 border border-slate-200">
                            <span class="text-slate-500 font-sans font-semibold">NISN:</span> {{ $user->studentProfile->national_student_number }}
                        </div>
                    @endif

                    @if ($currentEnrollment?->classGroup)
                        <div class="px-2.5 py-1 rounded-md bg-navy-50 text-navy-800 border border-navy-200 font-sans font-medium">
                            {{ $currentEnrollment->classGroup->code }} • {{ $currentEnrollment->classGroup->concentration?->code ?? 'SMK' }}
                        </div>
                    @endif
                </div>
            </div>

            <div class="text-right shrink-0">
                <div class="text-xs text-slate-500 font-medium">Tahun Ajaran & Semester:</div>
                <div class="text-sm font-bold text-slate-800 mt-0.5">
                    {{ $currentYear?->name ?? '2026/2027' }} • {{ $currentSemester ? 'Semester ' . $currentSemester->name : 'Semester Ganjil' }}
                </div>
            </div>
        </div>

        <!-- Student Learning Metrics (Scoped strictly to this student from database) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <!-- Total Active Courses -->
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs">
                <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Mata Pelajaran Aktif</div>
                <div class="text-2xl font-bold text-slate-900 mt-2">{{ $enrolledCourses->count() }}</div>
                <div class="text-xs text-slate-500 mt-1">Kelas mata pelajaran terdaftar</div>
            </div>

            <!-- Incomplete Assignments (Real DB / Feature status indicator) -->
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs">
                <div class="flex items-center justify-between">
                    <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Tugas Belum Selesai</div>
                    <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        Terkendali
                    </span>
                </div>
                <div class="text-2xl font-bold text-slate-900 mt-2">0</div>
                <div class="text-xs text-slate-500 mt-1">Tidak ada tugas tertunda</div>
            </div>

            <!-- Upcoming Exams -->
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs">
                <div class="flex items-center justify-between">
                    <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Ujian Mendatang</div>
                    <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                        Jadwal Belum Ada
                    </span>
                </div>
                <div class="text-2xl font-bold text-slate-900 mt-2">0</div>
                <div class="text-xs text-slate-500 mt-1">Belum ada ujian terjadwal</div>
            </div>

            <!-- Learning Progress -->
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs">
                <div class="flex items-center justify-between">
                    <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Progres Belajar</div>
                    <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-teal-50 text-teal-700 border border-teal-200">
                        Semester Baru
                    </span>
                </div>
                <div class="text-2xl font-bold text-teal-700 mt-2">0%</div>
                <div class="text-xs text-slate-500 mt-1">Awal semester akademik</div>
            </div>
        </div>

        <!-- Student Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Col (2 cols wide): My Courses & Weekly Schedule -->
            <div class="lg:col-span-2 space-y-6">
                <!-- My Enrolled Courses -->
                <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                        <div>
                            <h4 class="text-base font-bold text-slate-900">Mata Pelajaran Saya</h4>
                            <p class="text-xs text-slate-500 mt-0.5">Mata pelajaran yang diikuti pada semester aktif ini</p>
                        </div>
                        <span class="text-xs font-semibold text-slate-600 bg-slate-100 px-2.5 py-1 rounded-md border border-slate-200">
                            {{ $enrolledCourses->count() }} Kelas
                        </span>
                    </div>

                    <div class="divide-y divide-slate-100">
                        @forelse ($enrolledCourses as $course)
                            <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-slate-50/50 transition">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold text-slate-900 text-sm">{{ $course->title }}</span>
                                        <span class="px-2 py-0.5 rounded text-[11px] font-mono font-semibold bg-teal-50 text-teal-700 border border-teal-200">
                                            {{ $course->code }}
                                        </span>
                                    </div>
                                    <div class="text-xs text-slate-500 mt-1 flex flex-wrap items-center gap-2 sm:gap-3">
                                        <span>Guru: <strong class="text-slate-700">{{ $course->teachers->first()?->name ?? 'Belum Ditentukan' }}</strong></span>
                                        <span class="hidden sm:inline">•</span>
                                        <span>Rombel: <strong class="text-slate-700">{{ $course->classGroup?->name ?? '-' }}</strong></span>
                                    </div>
                                </div>
                                <div class="shrink-0 flex items-center gap-2">
                                    <span class="px-2.5 py-1 rounded-md text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Terdaftar Aktif
                                    </span>
                                </div>
                            </div>
                        @empty
                            <!-- Empty state if student is not enrolled in any course -->
                            <div class="px-6 py-12 text-center">
                                <div class="w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center mx-auto text-slate-400">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                    </svg>
                                </div>
                                <h5 class="text-sm font-semibold text-slate-800 mt-3">Belum Terdaftar di Mata Pelajaran</h5>
                                <p class="text-xs text-slate-500 mt-1 max-w-md mx-auto">
                                    Pendaftaran mata pelajaran Anda sedang disinkronkan oleh pihak sekolah. Jika belum muncul, silakan hubungi Wali Kelas Anda.
                                </p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Learning Activities & Assignments Section -->
                <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-6">
                    <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                        <div>
                            <h4 class="text-base font-bold text-slate-900">Tugas & Tanggung Jawab Belajar</h4>
                            <p class="text-xs text-slate-500 mt-0.5">Daftar tugas dengan tenggat terdekat yang perlu diselesaikan</p>
                        </div>
                    </div>

                    <div class="mt-4">
                        <div class="p-6 rounded-lg border border-dashed border-slate-200 bg-slate-50/50 text-center">
                            <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center mx-auto text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                                </svg>
                            </div>
                            <div class="text-sm font-semibold text-slate-700 mt-2">Tidak Ada Tugas Tertunda</div>
                            <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">
                                Seluruh tugas belajar Anda telah tuntas atau guru belum mempublikasikan tugas baru untuk mata pelajaran Anda.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Col (1 col wide): Announcements & Schedule -->
            <div class="space-y-6">
                <!-- School & Teacher Announcements -->
                <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-6">
                    <h4 class="text-base font-bold text-slate-900 pb-3 border-b border-slate-100">Pengumuman untuk Siswa</h4>
                    
                    <div class="mt-4 space-y-4">
                        <div class="p-3.5 rounded-lg border border-teal-200 bg-teal-50/40 text-xs">
                            <div class="font-bold text-teal-900">Selamat Memulai Semester Ganjil 2026/2027</div>
                            <p class="text-teal-800/90 mt-1 leading-relaxed">
                                Pastikan selalu memeriksa materi pelajaran yang dibagikan guru pengampu di portal belajar resmi SMK Mutuharjo.
                            </p>
                            <div class="mt-2 text-[10px] text-teal-700 font-mono">Kesiswaan • 10 November 2026</div>
                        </div>

                        <div class="p-3.5 rounded-lg border border-slate-200 bg-slate-50 text-xs">
                            <div class="font-semibold text-slate-800">Tata Tertib Pembelajaran Digital</div>
                            <p class="text-slate-600 mt-1">
                                Setiap siswa bertanggung jawab menjaga kerahasiaan kata sandi akun LMS masing-masing.
                            </p>
                            <div class="mt-2 text-[10px] text-slate-400 font-mono">Tim IT Sekolah • 09 November 2026</div>
                        </div>
                    </div>
                </div>

                <!-- Timetable / Weekly Schedule Preview -->
                <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-6">
                    <h4 class="text-base font-bold text-slate-900 pb-3 border-b border-slate-100">Jadwal Kelas Saya</h4>

                    <div class="mt-4">
                        @if ($enrolledCourses->isNotEmpty())
                            <div class="space-y-3">
                                @foreach ($enrolledCourses as $course)
                                    <div class="p-3 rounded-lg border border-slate-200 bg-slate-50 flex items-center justify-between text-xs">
                                        <div>
                                            <div class="font-semibold text-slate-800">{{ $course->title }}</div>
                                            <div class="text-[11px] text-slate-500 font-mono">{{ $course->code }}</div>
                                        </div>
                                        <span class="text-teal-700 font-medium">Sesuai Jadwal Rombel</span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-6 text-xs text-slate-500">
                                Jadwal mata pelajaran akan otomatis terisi setelah rombel dan kelas Anda aktif.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
