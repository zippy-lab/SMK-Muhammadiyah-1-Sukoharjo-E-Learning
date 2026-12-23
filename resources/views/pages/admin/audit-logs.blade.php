<x-layouts.app>
    <x-slot:header>
        Log Audit Aktivitas Sistem
    </x-slot:header>

    <div class="space-y-6">
        <div class="rounded-xl bg-white p-6 border border-slate-200 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-100">
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Jejak Rekam Audit Keamanan</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Seluruh peristiwa login, mutasi profil, dan otentikasi disimpan secara append-only</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        Status: Append-Only Immutable
                    </span>
                    <span class="text-xs text-slate-600 bg-slate-50 px-3 py-1 rounded-lg border border-slate-200">
                        Total Tercatat: <strong class="text-slate-900 font-mono">{{ $auditLogs->total() }}</strong> entri
                    </span>
                </div>
            </div>

            <!-- Filter and Search Toolbar -->
            <form method="GET" action="{{ route('admin.audit-logs') }}" class="mt-4 p-4 rounded-xl bg-slate-50 border border-slate-200/80">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-xs">
                    <div>
                        <label for="search" class="block font-semibold text-slate-700 mb-1">Pencarian Kata Kunci</label>
                        <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Cari aksi, alasan, IP..."
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-slate-800 focus:outline-none focus:border-navy-600">
                    </div>

                    <div>
                        <label for="actor_id" class="block font-semibold text-slate-700 mb-1">Pelaku (Pengguna)</label>
                        <select id="actor_id" name="actor_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-slate-800 focus:outline-none focus:border-navy-600">
                            <option value="">-- Semua Pengguna --</option>
                            @foreach ($users as $u)
                                <option value="{{ $u->id }}" {{ request('actor_id') == $u->id ? 'selected' : '' }}>
                                    {{ $u->name }} ({{ $u->username }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="action_type" class="block font-semibold text-slate-700 mb-1">Jenis Aktivitas (Event)</label>
                        <select id="action_type" name="action_type" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-slate-800 focus:outline-none focus:border-navy-600">
                            <option value="">-- Semua Kategori Event --</option>
                            <option value="auth." {{ request('action_type') == 'auth.' ? 'selected' : '' }}>Autentikasi (auth.*)</option>
                            <option value="school." {{ request('action_type') == 'school.' ? 'selected' : '' }}>Profil Sekolah (school.*)</option>
                            <option value="academic." {{ request('action_type') == 'academic.' ? 'selected' : '' }}>Akademik & Semester (academic.*)</option>
                        </select>
                    </div>

                    <div>
                        <label for="start_date" class="block font-semibold text-slate-700 mb-1">Rentang Tanggal</label>
                        <div class="flex items-center gap-1.5">
                            <input type="date" id="start_date" name="start_date" value="{{ request('start_date') }}" class="w-1/2 rounded-lg border border-slate-300 px-2 py-2 text-slate-800 text-[11px]">
                            <span class="text-slate-400">-</span>
                            <input type="date" id="end_date" name="end_date" value="{{ request('end_date') }}" class="w-1/2 rounded-lg border border-slate-300 px-2 py-2 text-slate-800 text-[11px]">
                        </div>
                    </div>
                </div>

                <div class="mt-3 pt-3 border-t border-slate-200/60 flex items-center justify-between">
                    <a href="{{ route('admin.audit-logs') }}" class="text-xs text-slate-600 hover:text-slate-900 underline">
                        Reset Filter
                    </a>
                    <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-xs font-semibold text-white hover:bg-slate-800 transition">
                        Terapkan Filter
                    </button>
                </div>
            </form>

            <!-- Table of Audits -->
            <div class="mt-5 overflow-x-auto rounded-lg border border-slate-200">
                <table class="w-full text-left text-xs text-slate-700">
                    <thead class="bg-slate-100/80 text-slate-700 font-semibold border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3">Waktu (WIB)</th>
                            <th class="px-4 py-3">Aksi / Event</th>
                            <th class="px-4 py-3">Pelaku (Actor)</th>
                            <th class="px-4 py-3">Alamat IP (Proxy Safe)</th>
                            <th class="px-4 py-3">Keterangan</th>
                            <th class="px-4 py-3">Detail Mutasi Data</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($auditLogs as $log)
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="px-4 py-3 font-mono text-slate-500 whitespace-nowrap">
                                    {{ $log->occurred_at->setTimezone('Asia/Jakarta')->format('d/m/Y H:i:s') }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded font-mono font-semibold bg-slate-100 text-slate-800 border border-slate-200">
                                        {{ $log->action }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="font-medium text-slate-900">{{ $log->actor?->name ?? 'Sistem / Tamu' }}</div>
                                    <div class="text-[11px] text-slate-400 font-mono">{{ $log->actor?->username ?? '-' }}</div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="font-mono text-slate-700">{{ $log->ip_address ?? '127.0.0.1' }}</div>
                                    <div class="text-[10px] text-slate-400 max-w-xs truncate" title="{{ $log->user_agent }}">
                                        {{ $log->user_agent }}
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-slate-600">
                                    {{ $log->reason ?? '-' }}
                                </td>
                                <td class="px-4 py-3 text-slate-500">
                                    @if ($log->after_data)
                                        <details class="cursor-pointer">
                                            <summary class="text-[11px] font-semibold text-navy-600 hover:text-navy-800">Lihat Snapshot JSON</summary>
                                            <div class="mt-1 p-2 bg-slate-900 text-teal-400 rounded text-[10px] font-mono overflow-x-auto max-w-xs">
                                                <pre>{{ json_encode($log->after_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) }}</pre>
                                            </div>
                                        </details>
                                    @else
                                        <span class="text-slate-400 italic">Tidak ada payload</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-slate-400">
                                    Tidak ada data audit log yang sesuai dengan kriteria filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4 pt-3 border-t border-slate-100">
                {{ $auditLogs->links() }}
            </div>
        </div>
    </div>
</x-layouts.app>
