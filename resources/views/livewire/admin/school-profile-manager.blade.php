<div class="space-y-6">
    <div class="rounded-xl bg-white p-6 border border-slate-200 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-5 border-b border-slate-100 gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <h3 class="text-lg font-bold text-slate-900">Konfigurasi Profil Satuan Pendidikan</h3>
                    @if ($verification_status === 'verified')
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            <svg class="w-3.5 h-3.5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            Terverifikasi Resmi
                        </span>
                    @elseif ($verification_status === 'needs_review')
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200" title="Data diubah setelah diverifikasi, membutuhkan verifikasi ulang">
                            <svg class="w-3.5 h-3.5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            Perlu Verifikasi Ulang
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200" title="Data profil belum diverifikasi">
                            <span class="w-2 h-2 rounded-full bg-slate-400"></span>
                            Data Demo / Belum Diverifikasi
                        </span>
                    @endif
                </div>
                <p class="text-xs text-slate-500 mt-1">Identitas formal sekolah untuk kop dokumen resmi, rapor, dan sistem LMS</p>
            </div>
            <div>
                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                    ID Profil: #{{ $profileId }}
                </span>
            </div>
        </div>

        @if ($successMessage)
            <div class="mt-4 rounded-lg bg-emerald-50 p-4 border border-emerald-200 text-sm text-emerald-800 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span>{{ $successMessage }}</span>
                </div>
                <button type="button" wire:click="$set('successMessage', '')" class="text-emerald-700 hover:text-emerald-900 text-xs font-bold">✕</button>
            </div>
        @endif

        @if ($errorMessage)
            <div class="mt-4 rounded-lg bg-rose-50 p-4 border border-rose-200 text-sm text-rose-800 flex items-center justify-between">
                <span>{{ $errorMessage }}</span>
                <button type="button" wire:click="$set('errorMessage', '')" class="text-rose-700 font-bold text-xs">✕</button>
            </div>
        @endif

        <!-- Audit & Verification History Panel -->
        <div class="mt-5 rounded-lg border border-slate-200 bg-slate-50 p-4 text-xs">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                <div>
                    <span class="font-semibold text-slate-700">Status Verifikasi:</span>
                    <span class="ml-1 font-bold text-slate-900 uppercase">{{ $verification_status }}</span>
                    @if ($verified_by_name)
                        <span class="text-slate-500 ml-2">
                            • Diverifikasi oleh <strong>{{ $verified_by_name }}</strong> pada {{ $verified_at_formatted }}
                        </span>
                    @endif
                    @if ($verification_notes)
                        <p class="text-slate-600 mt-1 italic">"{{ $verification_notes }}"</p>
                    @endif
                </div>

                @if (auth()->user()->hasRole('super_admin') || auth()->user()->hasPermission('system.settings.manage'))
                    <div class="flex items-center gap-2">
                        @if ($verification_status !== 'verified')
                            <button type="button" wire:click="verifyProfile"
                                wire:confirm="Apakah Anda yakin data identitas resmi sekolah (NPSN, Nama, Alamat) sudah sesuai dokumen perizinan resmi?"
                                class="inline-flex items-center px-3 py-1.5 rounded-lg bg-emerald-700 text-white font-semibold hover:bg-emerald-800 transition">
                                Verifikasi Resmi Profil
                            </button>
                        @else
                            <button type="button" wire:click="revokeVerification"
                                wire:confirm="Batalkan status verifikasi profil sekolah ini?"
                                class="inline-flex items-center px-3 py-1.5 rounded-lg bg-rose-600 text-white font-semibold hover:bg-rose-700 transition">
                                Cabut Status Verifikasi
                            </button>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <form wire:submit="save" class="mt-6 space-y-5">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <label for="school_name" class="block text-sm font-semibold text-slate-700">Nama Resmi Satuan Pendidikan <span class="text-rose-500">*</span></label>
                    <input type="text" id="school_name" wire:model="school_name"
                        class="mt-1.5 block w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-navy-600 focus:outline-none focus:ring-2 focus:ring-navy-600/20">
                    @error('school_name') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="npsn" class="block text-sm font-semibold text-slate-700">Nomor Pokok Sekolah Nasional (NPSN)</label>
                    <input type="text" id="npsn" wire:model="npsn" placeholder="8 digit angka (contoh: 20312345)"
                        class="mt-1.5 block w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-navy-600 focus:outline-none focus:ring-2 focus:ring-navy-600/20 font-mono">
                    <p class="text-[11px] text-slate-500 mt-1">Identitas nasional resmi Kemendikbudristek (Perubahan data akan mengubah status menjadi Perlu Verifikasi Ulang)</p>
                    @error('npsn') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="school_code" class="block text-sm font-semibold text-slate-700">Kode Internal Sekolah</label>
                    <input type="text" id="school_code" wire:model="school_code" placeholder="Contoh: SMK-MUTU-01"
                        class="mt-1.5 block w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-navy-600 focus:outline-none focus:ring-2 focus:ring-navy-600/20 font-mono">
                    <p class="text-[11px] text-slate-500 mt-1">Kode identifikasi lokal dalam sistem LMS</p>
                    @error('school_code') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="address" class="block text-sm font-semibold text-slate-700">Alamat Lengkap</label>
                    <textarea id="address" wire:model="address" rows="3"
                        class="mt-1.5 block w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-900 focus:border-navy-600 focus:outline-none focus:ring-2 focus:ring-navy-600/20"></textarea>
                    @error('address') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="phone" class="block text-sm font-semibold text-slate-700">Nomor Telepon Kantor</label>
                    <input type="text" id="phone" wire:model="phone"
                        class="mt-1.5 block w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-navy-600 focus:outline-none focus:ring-2 focus:ring-navy-600/20">
                    @error('phone') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700">Alamat Email Resmi</label>
                    <input type="email" id="email" wire:model="email"
                        class="mt-1.5 block w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-navy-600 focus:outline-none focus:ring-2 focus:ring-navy-600/20">
                    @error('email') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="website" class="block text-sm font-semibold text-slate-700">Situs Web Sekolah</label>
                    <input type="url" id="website" wire:model="website" placeholder="https://..."
                        class="mt-1.5 block w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-navy-600 focus:outline-none focus:ring-2 focus:ring-navy-600/20">
                    @error('website') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                <span wire:loading class="text-xs text-slate-500 animate-pulse">Menyimpan perubahan...</span>
                <span wire:loading.remove></span>

                <button type="submit" wire:loading.attr="disabled"
                    class="rounded-lg bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-slate-800 disabled:opacity-50 transition">
                    Simpan Perubahan Profil
                </button>
            </div>
        </form>
    </div>
</div>
