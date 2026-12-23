<x-layouts.app>
    <x-slot:header>
        Dashboard Administrasi Sekolah
    </x-slot:header>

    <div class="space-y-6">
        <!-- Welcome Card -->
        <div class="rounded-xl bg-white p-6 border border-slate-200 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-semibold rounded-md {{ $dbHealthy ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-rose-50 text-rose-800 border border-rose-200' }}">
                        <span class="w-2 h-2 rounded-full {{ $dbHealthy ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                        {{ $dbHealthy ? 'Sistem Berjalan Normal' : 'Koneksi Basis Data Terganggu' }}
                    </span>
                    @if ($school?->verification_status === 'verified')
                        <span class="inline-flex items-center px-2 py-0.5 text-xs font-medium bg-emerald-50 text-emerald-700 rounded border border-emerald-200">
                            Sekolah Terverifikasi
                        </span>
                    @elseif ($school?->verification_status === 'needs_review')
                        <span class="inline-flex items-center px-2 py-0.5 text-xs font-medium bg-amber-50 text-amber-800 rounded border border-amber-200">
                            Perlu Verifikasi Ulang
                        </span>
                    @else
                        <span class="inline-flex items-center px-2 py-0.5 text-xs font-medium bg-slate-100 text-slate-700 rounded border border-slate-200">
                            Data Profil Demo
                        </span>
                    @endif
                </div>

                <h3 class="text-xl font-bold text-slate-900 mt-2">Selamat Datang, {{ $user->name }}</h3>
                <p class="text-sm text-slate-600 mt-1">
                    Anda bertindak sebagai <strong class="text-slate-800">{{ $primaryRole?->name }}</strong> di portal LMS resmi {{ $school?->school_name ?? 'SMK Mutuharjo' }}.
                </p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.academic-periods') }}"
                    class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-xs hover:bg-slate-50 transition">
                    Kelola Semester
                </a>
                <a href="{{ route('admin.school-profile') }}"
                    class="inline-flex items-center gap-1.5 rounded-lg bg-slate-900 px-4 py-2 text-xs font-semibold text-white shadow-xs hover:bg-slate-800 transition">
                    Kelola Profil Sekolah
                </a>
            </div>
        </div>

        <!-- Dynamic Metrics Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <!-- Account Telemetry -->
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs">
                <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Akun Terdaftar</div>
                <div class="text-2xl font-bold text-slate-900 mt-2">{{ $totalUsers }}</div>
                <div class="flex items-center gap-2 text-xs mt-1.5 font-medium">
                    <span class="text-emerald-700">✓ {{ $activeUsers }} Aktif</span>
                    <span class="text-slate-300">•</span>
                    <span class="{{ $inactiveUsers > 0 ? 'text-rose-600' : 'text-slate-500' }}">{{ $inactiveUsers }} Nonaktif</span>
                </div>
            </div>

            <!-- Academic Period Telemetry -->
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs">
                <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Tahun Akademik & Semester</div>
                <div class="text-2xl font-bold text-slate-900 mt-2 font-mono">
                    {{ $currentYear?->name ?? 'Belum Diatur' }}
                </div>
                <div class="text-xs text-slate-600 mt-1.5 font-medium flex items-center gap-1">
                    <span class="w-2 h-2 rounded-full bg-teal-500"></span>
                    Semester {{ $currentSemester?->name ?? 'Tidak Ada Aktif' }}
                    @if ($currentSemester)
                        <span class="text-slate-400 font-mono text-[11px]">({{ $currentSemester->starts_on->format('d/m') }} - {{ $currentSemester->ends_on->format('d/m/y') }})</span>
                    @endif
                </div>
            </div>

            <!-- Database Engine Status -->
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs">
                <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Koneksi Basis Data</div>
                <div class="text-2xl font-bold text-slate-900 mt-2 flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full {{ $dbHealthy ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                    <span class="truncate">{{ $dbVersion }}</span>
                </div>
                <div class="text-xs {{ $dbHealthy ? 'text-emerald-700' : 'text-rose-600' }} mt-1.5 font-medium">
                    Status: {{ $dbStatus }}
                </div>
            </div>

            <!-- Audit Trail Telemetry -->
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs">
                <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Audit Security Log</div>
                <div class="text-2xl font-bold text-slate-900 mt-2 font-mono">{{ $auditCount }}</div>
                <div class="text-xs text-slate-500 mt-1.5 flex items-center justify-between">
                    <span>Terakhir: {{ $latestAudit ? $latestAudit->occurred_at->diffForHumans() : 'Belum Ada' }}</span>
                    <a href="{{ route('admin.audit-logs') }}" class="text-teal-700 hover:text-teal-900 font-semibold underline">Lihat</a>
                </div>
            </div>
        </div>

        <!-- Recent Audit Log Table -->
        <div class="rounded-xl bg-white border border-slate-200 shadow-xs overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h4 class="text-base font-bold text-slate-900">Aktivitas Audit Keamanan Terbaru</h4>
                    <p class="text-xs text-slate-500 mt-0.5">Catatan audit penting yang terjadi di sistem LMS SMK Mutuharjo</p>
                </div>
                <a href="{{ route('admin.audit-logs') }}" class="text-xs font-semibold text-navy-700 hover:text-navy-900">
                    Buka Riwayat Lengkap →
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50/75 border-b border-slate-200 text-slate-500 font-semibold uppercase tracking-wider">
                            <th class="py-3 px-4">Waktu</th>
                            <th class="py-3 px-4">Pengguna (Aktor)</th>
                            <th class="py-3 px-4">Aksi / Event</th>
                            <th class="py-3 px-4">IP Address</th>
                            <th class="py-3 px-4">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-normal">
                        @forelse ($recentAudits as $log)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="py-3 px-4 font-mono text-slate-600 whitespace-nowrap">
                                    {{ $log->occurred_at->timezone('Asia/Jakarta')->format('d M Y H:i:s') }}
                                </td>
                                <td class="py-3 px-4 font-medium text-slate-900">
                                    {{ $log->actor?->name ?? 'Sistem / Anonim' }}
                                </td>
                                <td class="py-3 px-4">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded font-mono text-[11px] font-semibold bg-slate-100 text-slate-800">
                                        {{ $log->action }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 font-mono text-slate-600">
                                    {{ $log->ip_address }}
                                </td>
                                <td class="py-3 px-4 text-slate-600 max-w-md truncate">
                                    {{ $log->reason ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-6 text-center text-slate-400">
                                    Belum ada catatan aktivitas audit.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.app>
