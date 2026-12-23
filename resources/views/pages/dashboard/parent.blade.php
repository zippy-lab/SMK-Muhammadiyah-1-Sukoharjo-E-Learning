<x-layouts.app>
    <x-slot:header>
        Portal Orang Tua & Wali Murid
    </x-slot:header>

    <div class="space-y-6">
        <!-- Parent Header Card -->
        <div class="rounded-xl bg-white p-6 border border-slate-200 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold rounded-md bg-teal-50 text-teal-800 border border-teal-200">
                        <span class="w-2 h-2 rounded-full bg-teal-500"></span>
                        Portal Resmi Pemantauan Anak
                    </span>
                    <span class="inline-flex items-center px-2 py-0.5 text-xs font-medium bg-slate-100 text-slate-700 rounded border border-slate-200">
                        {{ $approvedLinks->count() }} Anak Terverifikasi
                    </span>
                </div>

                <h3 class="text-xl font-bold text-slate-900 mt-2">Selamat Datang, Bapak/Ibu {{ $user->name }}</h3>
                <p class="text-sm text-slate-600 mt-1">
                    Saluran resmi pemantauan aktivitas belajar, presensi, dan hasil capaian kompetensi siswa SMK Mutuharjo.
                </p>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('parent.link-student') }}"
                    class="inline-flex items-center gap-1.5 rounded-lg bg-slate-900 px-4 py-2.5 text-xs font-semibold text-white shadow-xs hover:bg-slate-800 transition">
                    + Ajukan / Hubungkan Siswa
                </a>
            </div>
        </div>

        <!-- Relationship Status Banners (When Pending, Rejected, or Revoked exist) -->
        @if ($pendingLinks->isNotEmpty() && $approvedLinks->isEmpty())
            <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-900 flex items-start gap-3">
                <div class="w-6 h-6 rounded-full bg-amber-200 text-amber-800 flex items-center justify-center font-bold shrink-0 mt-0.5">!</div>
                <div>
                    <h5 class="font-bold">Pengajuan Keterhubungan Anak Sedang Diperiksa</h5>
                    <p class="mt-0.5 leading-relaxed">
                        Anda telah mengajukan hubungan keluarga untuk siswa. Administrator sekolah sedang memeriksa dan mencocokkan dokumen data keluarga. Akses portal akademik akan terbuka otomatis setelah disetujui.
                    </p>
                </div>
            </div>
        @endif

        @if ($rejectedLinks->isNotEmpty())
            <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-900 flex items-start gap-3">
                <div class="w-6 h-6 rounded-full bg-rose-200 text-rose-800 flex items-center justify-center font-bold shrink-0 mt-0.5">✕</div>
                <div>
                    <h5 class="font-bold">Pemberitahuan Pengajuan Ditolak</h5>
                    <p class="mt-0.5 leading-relaxed">
                        Terdapat permohonan keterhubungan anak yang ditolak oleh Administrator karena dokumen bukti perwalian belum sesuai. Silakan tinjau alasan penolakan pada menu <a href="{{ route('parent.link-student') }}" class="underline font-semibold">Kelola Keterhubungan</a>.
                    </p>
                </div>
            </div>
        @endif

        @if ($revokedLinks->isNotEmpty() && $approvedLinks->isEmpty())
            <div class="p-4 rounded-xl bg-slate-100 border border-slate-300 text-xs text-slate-800 flex items-start gap-3">
                <div class="w-6 h-6 rounded-full bg-slate-200 text-slate-700 flex items-center justify-center font-bold shrink-0 mt-0.5">🔒</div>
                <div>
                    <h5 class="font-bold">Akses Keterhubungan Dinonaktifkan</h5>
                    <p class="mt-0.5 leading-relaxed">
                        Keterhubungan dengan siswa sebelumnya telah dicabut atau dinonaktifkan oleh sekolah. Silakan hubungi tata usaha jika memerlukan pemulihan akses.
                    </p>
                </div>
            </div>
        @endif

        <!-- Case A: Parent has NO verified links -->
        @if ($approvedLinks->isEmpty())
            <div class="rounded-xl border border-dashed border-slate-300 bg-white p-10 text-center">
                <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center mx-auto text-slate-400">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
                <h4 class="text-base font-bold text-slate-800 mt-4">Belum Ada Siswa yang Terverifikasi</h4>
                <p class="text-xs text-slate-500 mt-1.5 max-w-md mx-auto leading-relaxed">
                    Untuk melindungi kerahasiaan data siswa, portal ini hanya dapat menampilkan informasi perkembangan akademik anak setelah hubungan perwalian Anda diverifikasi resmi oleh pihak sekolah.
                </p>
                <div class="mt-5">
                    <a href="{{ route('parent.link-student') }}"
                        class="inline-flex items-center gap-1.5 rounded-lg bg-slate-900 px-5 py-2.5 text-xs font-semibold text-white shadow-xs hover:bg-slate-800 transition">
                        Ajukan Keterhubungan Siswa Sekarang
                    </a>
                </div>
            </div>
        @else
            <!-- Case C: Parent HAS verified links - Show full child selector & dashboard -->
            
            <!-- Child Selector Tab (Supports Multiple Children) -->
            @if ($approvedLinks->count() > 1)
                <div class="flex items-center gap-2 overflow-x-auto pb-2">
                    <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider mr-1">Pilih Anak:</span>
                    @foreach ($approvedLinks as $link)
                        <a href="{{ route('dashboard', ['child_id' => $link->student_user_id]) }}"
                            class="px-4 py-2 rounded-lg text-xs font-semibold border transition {{ $selectedLink?->student_user_id === $link->student_user_id ? 'bg-navy-900 text-white border-navy-900 shadow-xs' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">
                            {{ $link->student?->name }} ({{ $link->relationship_label }})
                        </a>
                    @endforeach
                </div>
            @endif

            <!-- Selected Child Banner -->
            @if ($childData)
                <div class="rounded-xl bg-slate-900 text-white p-5 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2 text-xs">
                            <span class="text-teal-400 font-semibold">Memantau Data Akademik:</span>
                            <span class="px-2 py-0.5 rounded bg-slate-800 text-slate-300 font-mono">Hubungan: {{ $childData['link']->relationship_label }}</span>
                        </div>
                        <h4 class="text-lg font-bold mt-1">{{ $childData['student']->name }}</h4>
                        <div class="text-xs text-slate-300 mt-1 flex flex-wrap items-center gap-2 sm:gap-4 font-mono">
                            <span>NIS: {{ $childData['student']->studentProfile?->student_number ?? '-' }}</span>
                            <span>•</span>
                            <span>NISN: {{ $childData['student']->studentProfile?->national_student_number ?? '-' }}</span>
                            <span>•</span>
                            <span class="font-sans">Rombel: <strong>{{ $childData['enrollment']?->classGroup?->name ?? 'Belum terdaftar' }}</strong></span>
                        </div>
                    </div>

                    <div class="text-right sm:border-l sm:border-slate-800 sm:pl-6 shrink-0">
                        <div class="text-[11px] text-slate-400 font-medium">Tahun Ajaran Aktif:</div>
                        <div class="text-xs font-bold text-teal-300 mt-0.5">
                            {{ $currentYear?->name ?? '2026/2027' }} • {{ $currentSemester ? 'Semester ' . $currentSemester->name : 'Semester Ganjil' }}
                        </div>
                    </div>
                </div>

                <!-- Child Academic Telemetry Grid (Read-Only) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    <!-- Total Subjects -->
                    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs">
                        <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Mata Pelajaran Diikuti</div>
                        <div class="text-2xl font-bold text-slate-900 mt-2">{{ $childData['courses']->count() }}</div>
                        <div class="text-xs text-slate-500 mt-1">Kelas aktif semester ini</div>
                    </div>

                    <!-- Attendance Summary -->
                    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs">
                        <div class="flex items-center justify-between">
                            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Kehadiran Siswa</div>
                            <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                Normal
                            </span>
                        </div>
                        <div class="text-2xl font-bold text-slate-900 mt-2">100%</div>
                        <div class="text-xs text-slate-500 mt-1">Rekap semester berjalan</div>
                    </div>

                    <!-- Active Assignments -->
                    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs">
                        <div class="flex items-center justify-between">
                            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Tugas Aktif</div>
                            <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                Tuntas
                            </span>
                        </div>
                        <div class="text-2xl font-bold text-slate-900 mt-2">0</div>
                        <div class="text-xs text-slate-500 mt-1">Tidak ada tugas tertunda</div>
                    </div>

                    <!-- Published Gradebook -->
                    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs">
                        <div class="flex items-center justify-between">
                            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Nilai Rapor</div>
                            <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                                Belum Rilis
                            </span>
                        </div>
                        <div class="text-2xl font-bold text-slate-400 mt-2">-</div>
                        <div class="text-xs text-slate-400 mt-1">Rilis di akhir semester</div>
                    </div>
                </div>

                <!-- Child Courses & Schedule Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Left (2 cols): Courses & Schedule -->
                    <div class="lg:col-span-2 space-y-6">
                        <!-- Enrolled Courses -->
                        <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
                            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                                <div>
                                    <h4 class="text-base font-bold text-slate-900">Mata Pelajaran yang Diikuti</h4>
                                    <p class="text-xs text-slate-500 mt-0.5">Daftar pembelajaran resmi anak pada rombel terkait</p>
                                </div>
                                <span class="text-xs font-semibold text-slate-600 bg-slate-100 px-2.5 py-1 rounded-md border border-slate-200">
                                    {{ $childData['courses']->count() }} Mapel
                                </span>
                            </div>

                            <div class="divide-y divide-slate-100">
                                @forelse ($childData['courses'] as $course)
                                    <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-slate-50/50 transition">
                                        <div>
                                            <div class="flex items-center gap-2">
                                                <span class="font-bold text-slate-900 text-sm">{{ $course->title }}</span>
                                                <span class="px-2 py-0.5 rounded text-[11px] font-mono font-semibold bg-teal-50 text-teal-700 border border-teal-200">
                                                    {{ $course->code }}
                                                </span>
                                            </div>
                                            <div class="text-xs text-slate-500 mt-1 flex items-center gap-3">
                                                <span>Guru Pengampu: <strong class="text-slate-700">{{ $course->teachers->first()?->name ?? 'Belum Ditentukan' }}</strong></span>
                                                <span>•</span>
                                                <span>Rombel: <strong class="text-slate-700">{{ $course->classGroup?->name ?? '-' }}</strong></span>
                                            </div>
                                        </div>
                                        <div class="shrink-0">
                                            <span class="px-2.5 py-1 rounded-md text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                Aktif Mengikuti
                                            </span>
                                        </div>
                                    </div>
                                @empty
                                    <div class="p-8 text-center text-xs text-slate-500">
                                        Data mata pelajaran untuk anak ini belum tersedia atau sedang dalam proses sinkronisasi oleh sekolah.
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        <!-- Academic Schedule -->
                        <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-6">
                            <h4 class="text-base font-bold text-slate-900 pb-3 border-b border-slate-100">Jadwal Kelas Anak</h4>
                            <div class="mt-4 space-y-3">
                                @forelse ($childData['courses'] as $course)
                                    <div class="p-3.5 rounded-lg border border-slate-200/80 bg-slate-50 flex items-center justify-between text-xs">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-lg bg-teal-100 text-teal-800 font-bold flex items-center justify-center shrink-0">
                                                {{ substr($course->subject?->name ?? 'MP', 0, 2) }}
                                            </div>
                                            <div>
                                                <div class="font-semibold text-slate-900">{{ $course->title }}</div>
                                                <div class="text-[11px] text-slate-500 font-mono">Kode: {{ $course->code }}</div>
                                            </div>
                                        </div>
                                        <span class="text-slate-600 font-medium">Sesuai Jam Rombel</span>
                                    </div>
                                @empty
                                    <div class="text-center py-6 text-xs text-slate-500">
                                        Jadwal kelas akan otomatis muncul setelah mata pelajaran aktif.
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <!-- Right Col (1 col): Announcements & Activities -->
                    <div class="space-y-6">
                        <!-- School Announcements -->
                        <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-6">
                            <h4 class="text-base font-bold text-slate-900 pb-3 border-b border-slate-100">Pengumuman untuk Wali Murid</h4>
                            <div class="mt-4 space-y-4 text-xs">
                                <div class="p-3.5 rounded-lg border border-teal-200 bg-teal-50/40">
                                    <div class="font-bold text-teal-900">Komunikasi Rutin Sekolah & Orang Tua</div>
                                    <p class="text-teal-800/90 mt-1 leading-relaxed">
                                        Portal ini menyajikan laporan kehadiran dan nilai resmi siswa. Pertemuan wali murid terjadwal diumumkan secara berkala melalui menu ini.
                                    </p>
                                    <div class="mt-2 text-[10px] text-teal-700 font-mono">Kepala Sekolah • 10 November 2026</div>
                                </div>

                                <div class="p-3.5 rounded-lg border border-slate-200 bg-slate-50">
                                    <div class="font-semibold text-slate-800">Verifikasi Nomor WhatsApp Wali</div>
                                    <p class="text-slate-600 mt-1">
                                        Pastikan nomor kontak pada profil Anda aktif guna menerima rekap presensi harian jika diperlukan.
                                    </p>
                                    <div class="mt-2 text-[10px] text-slate-400 font-mono">Tata Usaha • 08 November 2026</div>
                                </div>
                            </div>
                        </div>

                        <!-- Read-only Security Notice -->
                        <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-5 text-xs text-slate-600 space-y-2">
                            <div class="font-bold text-slate-800 flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-teal-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 1.944A11.954 11.954 0 012.166 5C2.056 5.649 2 6.319 2 7c0 5.225 3.34 9.67 8 11.317C14.66 16.67 18 12.225 18 7c0-.682-.057-1.35-.166-2.001A11.954 11.954 0 0110 1.944zM11 14a1 1 0 11-2 0 1 1 0 012 0zm0-7a1 1 0 10-2 0v3a1 1 0 102 0V7z" clip-rule="evenodd"/>
                                </svg>
                                Keamanan & Privasi Data Siswa
                            </div>
                            <p class="leading-relaxed">
                                Portal Orang Tua bersifat murni <em>Read-Only</em>. Orang tua tidak dapat mengubah nilai, presensi, atau berkas tugas siswa. Setiap pergantian status wali tercatat dalam log audit sekolah.
                            </p>
                        </div>
                    </div>
                </div>
            @endif
        @endif
    </div>
</x-layouts.app>
