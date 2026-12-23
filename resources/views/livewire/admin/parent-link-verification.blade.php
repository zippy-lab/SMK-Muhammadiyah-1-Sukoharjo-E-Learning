<div class="space-y-6">
    <div class="rounded-xl bg-white p-6 border border-slate-200 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-slate-100 gap-3">
            <div>
                <h3 class="text-lg font-bold text-slate-900">Verifikasi Keterhubungan Orang Tua & Siswa</h3>
                <p class="text-xs text-slate-500 mt-0.5">Hanya hubungan terverifikasi resmi yang berhak mengakses data akademik anak</p>
            </div>
            <span class="text-xs font-semibold px-3 py-1 rounded-md bg-slate-100 text-slate-700 border border-slate-200">
                Total: {{ $links->count() }} Permohonan
            </span>
        </div>

        @if ($successMessage)
            <div class="mt-4 rounded-lg bg-emerald-50 p-4 border border-emerald-200 text-xs text-emerald-800 flex items-center justify-between">
                <span>{{ $successMessage }}</span>
                <button type="button" wire:click="$set('successMessage', '')" class="text-emerald-700 font-bold">✕</button>
            </div>
        @endif

        <div class="mt-5 overflow-x-auto rounded-lg border border-slate-200">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="bg-slate-100/80 text-slate-700 font-semibold border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">Nama Wali Murid</th>
                        <th class="px-4 py-3">Hubungan</th>
                        <th class="px-4 py-3">Siswa Dituju (NIS)</th>
                        <th class="px-4 py-3">Waktu Diajukan</th>
                        <th class="px-4 py-3">Status Verifikasi</th>
                        <th class="px-4 py-3 text-right">Aksi Administrator</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($links as $link)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="font-bold text-slate-900">{{ $link->parent?->name }}</div>
                                <div class="text-[11px] text-slate-400 font-mono">{{ $link->parent?->username }} • {{ $link->parent?->parentProfile?->phone_number ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap font-medium text-slate-700">
                                {{ $link->relationship_label }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="font-semibold text-slate-900">{{ $link->student?->name }}</div>
                                <div class="text-[11px] text-slate-500 font-mono">NIS: {{ $link->student?->studentProfile?->student_number ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap font-mono text-slate-500">
                                {{ $link->requested_at?->setTimezone('Asia/Jakarta')->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                @if ($link->verification_status === 'approved' && is_null($link->revoked_at))
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        ✓ Terverifikasi Resmi
                                    </span>
                                @elseif ($link->verification_status === 'pending')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                                        Menunggu Persetujuan
                                    </span>
                                @elseif ($link->verification_status === 'rejected')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                        Ditolak
                                    </span>
                                @elseif ($link->verification_status === 'revoked' || !is_null($link->revoked_at))
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                                        Dicabut / Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-right space-x-1.5">
                                @if ($link->verification_status === 'pending')
                                    <button type="button" wire:click="approve({{ $link->id }})"
                                        class="px-2.5 py-1 rounded bg-emerald-600 text-white font-semibold hover:bg-emerald-700 transition">
                                        Setujui
                                    </button>
                                    <button type="button" wire:click="reject({{ $link->id }})"
                                        class="px-2.5 py-1 rounded bg-rose-600 text-white font-semibold hover:bg-rose-700 transition">
                                        Tolak
                                    </button>
                                @elseif ($link->verification_status === 'approved' && is_null($link->revoked_at))
                                    <button type="button" wire:click="revoke({{ $link->id }})"
                                        class="px-2.5 py-1 rounded border border-rose-300 text-rose-700 font-semibold hover:bg-rose-50 transition">
                                        Cabut Akses
                                    </button>
                                @else
                                    <button type="button" wire:click="approve({{ $link->id }})"
                                        class="px-2.5 py-1 rounded border border-slate-300 text-slate-700 font-semibold hover:bg-slate-50 transition">
                                        Pulihkan
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-slate-400">
                                Belum ada data pengajuan relasi orang tua siswa.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

