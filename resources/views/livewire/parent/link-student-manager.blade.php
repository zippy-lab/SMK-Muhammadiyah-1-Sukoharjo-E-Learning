<div class="space-y-6">
    <!-- Form Pengajuan Keterhubungan Anak -->
    <div class="rounded-xl bg-white p-6 border border-slate-200 shadow-xs">
        <h3 class="text-base font-bold text-slate-900 pb-3 border-b border-slate-100">
            Formulir Pengajuan Keterhubungan Siswa
        </h3>
        <p class="text-xs text-slate-500 mt-2 leading-relaxed">
            Demi melindungi privasi dan keamanan data anak didik, setiap akun orang tua wajib mengajukan verifikasi kepada pihak sekolah dengan memasukkan NIS siswa yang sah.
        </p>

        @if ($successMessage)
            <div class="mt-4 rounded-lg bg-emerald-50 p-4 border border-emerald-200 text-xs text-emerald-800 flex items-center justify-between">
                <span>{{ $successMessage }}</span>
                <button type="button" wire:click="$set('successMessage', '')" class="text-emerald-700 font-bold">✕</button>
            </div>
        @endif

        @if ($errorMessage)
            <div class="mt-4 rounded-lg bg-rose-50 p-4 border border-rose-200 text-xs text-rose-800 flex items-center justify-between">
                <span>{{ $errorMessage }}</span>
                <button type="button" wire:click="$set('errorMessage', '')" class="text-rose-700 font-bold">✕</button>
            </div>
        @endif

        <form wire:submit="submitRequest" class="mt-5 space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="student_number" class="block text-xs font-semibold text-slate-700 mb-1">
                        Nomor Induk Siswa (NIS) <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="student_number" wire:model="student_number" placeholder="Contoh: 20261001"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 focus:outline-none focus:border-navy-600 font-mono">
                    @error('student_number') <span class="text-[11px] text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="relationship_label" class="block text-xs font-semibold text-slate-700 mb-1">
                        Hubungan Keluarga <span class="text-rose-500">*</span>
                    </label>
                    <select id="relationship_label" wire:model="relationship_label"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 focus:outline-none focus:border-navy-600">
                        <option value="Ayah">Ayah Kandung</option>
                        <option value="Ibu">Ibu Kandung</option>
                        <option value="Wali">Wali yang Sah</option>
                        <option value="Keluarga">Keluarga / Kerabat Dekat</option>
                    </select>
                    @error('relationship_label') <span class="text-[11px] text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="note" class="block text-xs font-semibold text-slate-700 mb-1">
                        Catatan Tambahan untuk Petugas Verifikator (Opsional)
                    </label>
                    <input type="text" id="note" wire:model="note" placeholder="Contoh: Lampiran berkas Kartu Keluarga sudah diserahkan ke TU"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 focus:outline-none focus:border-navy-600">
                </div>
            </div>

            <div class="pt-3 flex justify-end">
                <button type="submit" wire:loading.attr="disabled"
                    class="rounded-lg bg-slate-900 px-4 py-2 text-xs font-semibold text-white hover:bg-slate-800 disabled:opacity-50 transition">
                    <span wire:loading.remove>Kirim Permohonan Hubungan</span>
                    <span wire:loading>Memproses...</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Riwayat Pengajuan & Daftar Status Verifikasi -->
    <div class="rounded-xl bg-white p-6 border border-slate-200 shadow-xs">
        <h4 class="text-sm font-bold text-slate-900 pb-3 border-b border-slate-100">
            Daftar Pengajuan & Status Verifikasi Anak
        </h4>

        <div class="mt-4 divide-y divide-slate-100">
            @forelse ($links as $link)
                <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-slate-900">{{ $link->student?->name }}</span>
                            <span class="px-2 py-0.5 rounded text-[11px] font-mono bg-slate-100 text-slate-700 border border-slate-200">
                                NIS: {{ $link->student?->studentProfile?->student_number ?? '-' }}
                            </span>
                            <span class="text-slate-500 font-medium">Sebagai {{ $link->relationship_label }}</span>
                        </div>
                        <div class="text-[11px] text-slate-500 mt-1">
                            Diajukan: {{ $link->requested_at?->setTimezone('Asia/Jakarta')->format('d M Y H:i') }} WIB
                            @if ($link->verification_note)
                                • <span class="italic text-slate-600">"{{ $link->verification_note }}"</span>
                            @endif
                        </div>
                    </div>

                    <div class="shrink-0 flex items-center gap-2">
                        @if ($link->verification_status === 'approved' && is_null($link->revoked_at))
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                <svg class="w-3.5 h-3.5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                Terverifikasi Aktif
                            </span>
                        @elseif ($link->verification_status === 'pending')
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                                <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                                Menunggu Verifikasi Sekolah
                            </span>
                        @elseif ($link->verification_status === 'rejected')
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                Ditolak oleh Administrator
                            </span>
                        @elseif ($link->verification_status === 'revoked' || !is_null($link->revoked_at))
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                                Hubungan Dicabut / Nonaktif
                            </span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="py-6 text-center text-xs text-slate-500">
                    Belum ada pengajuan keterhubungan anak yang dikirimkan.
                </div>
            @endforelse
        </div>
    </div>
</div>

