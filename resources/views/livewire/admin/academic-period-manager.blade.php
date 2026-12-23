<div class="space-y-6">
    <div class="rounded-xl bg-white p-6 border border-slate-200 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-5 border-b border-slate-100 gap-3">
            <div>
                <h3 class="text-lg font-bold text-slate-900">Pengaturan Periode Akademik</h3>
                <p class="text-xs text-slate-500 mt-1">Konfigurasi resmi tahun ajaran dan semester aktif berbasis database transactions</p>
            </div>
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md text-xs font-semibold bg-teal-50 text-teal-800 border border-teal-200">
                    <span class="w-2 h-2 rounded-full bg-teal-500 animate-pulse"></span>
                    Tahun Aktif: {{ \App\Domain\Academic\Models\AcademicYear::current()?->name ?? 'Belum Ditentukan' }}
                </span>
            </div>
        </div>

        @if ($successMessage)
            <div class="mt-4 rounded-lg bg-emerald-50 p-4 border border-emerald-200 text-sm text-emerald-800 flex items-center justify-between">
                <span>{{ $successMessage }}</span>
                <button type="button" wire:click="$set('successMessage', '')" class="text-emerald-700 font-bold text-xs">✕</button>
            </div>
        @endif

        @if ($errorMessage)
            <div class="mt-4 rounded-lg bg-rose-50 p-4 border border-rose-200 text-sm text-rose-800 flex items-center justify-between">
                <span>{{ $errorMessage }}</span>
                <button type="button" wire:click="$set('errorMessage', '')" class="text-rose-700 font-bold text-xs">✕</button>
            </div>
        @endif

        <!-- List Academic Years -->
        <div class="mt-6 space-y-6">
            @forelse ($academicYears as $year)
                <div class="p-5 rounded-xl border {{ $year->is_current ? 'border-navy-600 bg-navy-50/20 ring-1 ring-navy-600/20' : 'border-slate-200 bg-white' }}">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-3">
                            <h4 class="text-base font-bold text-slate-900">Tahun Ajaran {{ $year->name }}</h4>
                            @if ($year->is_current)
                                <span class="px-2 py-0.5 rounded text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                    Sedang Aktif
                                </span>
                            @endif
                            <span class="text-xs text-slate-500 font-mono">
                                ({{ $year->starts_on->format('d M Y') }} s/d {{ $year->ends_on->format('d M Y') }})
                            </span>
                        </div>

                        <div>
                            @if (! $year->is_current)
                                <button type="button" wire:click="setCurrentYear({{ $year->id }})"
                                    class="text-xs font-semibold px-3 py-1.5 rounded-lg bg-slate-900 text-white hover:bg-slate-800 transition">
                                    Jadikan Tahun Aktif
                                </button>
                            @endif
                        </div>
                    </div>

                    <!-- Semesters List -->
                    <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach ($year->semesters as $semester)
                            @php
                                $today = now()->setTimezone('Asia/Jakarta')->toDateString();
                                $isWithinDate = $today >= $semester->starts_on->toDateString() && $today <= $semester->ends_on->toDateString();
                            @endphp
                            <div class="p-4 rounded-lg border {{ $semester->status === 'active' ? 'border-teal-300 bg-teal-50/40 shadow-xs' : 'border-slate-200 bg-slate-50/60' }}">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="text-sm font-bold text-slate-900">Semester {{ $semester->name }} (Urutan {{ $semester->sequence }})</div>
                                        <div class="text-xs text-slate-500 font-mono mt-0.5">
                                            {{ $semester->starts_on->format('d M Y') }} - {{ $semester->ends_on->format('d M Y') }}
                                        </div>
                                    </div>
                                    <span class="px-2.5 py-0.5 rounded text-[11px] font-semibold uppercase {{ $semester->status === 'active' ? 'bg-teal-100 text-teal-800 border border-teal-200' : ($semester->status === 'closed' ? 'bg-slate-200 text-slate-700' : 'bg-amber-100 text-amber-800') }}">
                                        {{ $semester->status === 'active' ? 'Aktif' : ($semester->status === 'closed' ? 'Ditutup' : 'Dijadwalkan') }}
                                    </span>
                                </div>

                                <div class="mt-3 pt-3 border-t border-slate-200/60 flex items-center justify-between text-xs">
                                    <span class="text-slate-500">
                                        @if ($isWithinDate)
                                            <span class="text-emerald-700 font-medium">✓ Tanggal hari ini sesuai</span>
                                        @else
                                            <span class="text-slate-400">Di luar rentang hari ini</span>
                                        @endif
                                    </span>

                                    <div class="flex items-center gap-2">
                                        @if ($semester->status !== 'active')
                                            <button type="button" wire:click="activateSemester({{ $semester->id }})"
                                                wire:confirm="Aktifkan Semester {{ $semester->name }}? Sistem akan secara otomatis menonaktifkan semester lain yang sedang aktif untuk mencegah benturan data."
                                                class="px-2.5 py-1 rounded bg-teal-700 text-white text-xs font-semibold hover:bg-teal-800 transition">
                                                Aktifkan Semester
                                            </button>
                                        @else
                                            <button type="button" wire:click="initiateCloseSemester({{ $semester->id }})"
                                                class="px-2.5 py-1 rounded bg-rose-50 text-rose-700 border border-rose-200 text-xs font-semibold hover:bg-rose-100 transition">
                                                Tutup Semester...
                                            </button>
                                        @endif

                                        @if ($semester->status === 'closed')
                                            <button type="button" wire:click="setSemesterDraft({{ $semester->id }})"
                                                class="text-xs text-slate-500 hover:text-slate-700 font-semibold underline">
                                                Kembalikan ke Draft
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="text-center py-8 text-sm text-slate-500">
                    Belum ada data tahun ajaran.
                </div>
            @endforelse
        </div>

        <!-- Create Academic Year Form -->
        <div class="mt-8 pt-6 border-t border-slate-200">
            <h4 class="text-sm font-bold text-slate-900">Tambah Tahun Ajaran Baru</h4>
            <p class="text-xs text-slate-500 mt-0.5">Sistem akan secara otomatis menyusun kerangka semester Ganjil dan Genap</p>

            <form wire:submit="createAcademicYear" class="mt-4 grid grid-cols-1 sm:grid-cols-4 gap-4 items-end">
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Nama Tahun Ajaran</label>
                    <input type="text" wire:model="new_year_name" placeholder="2027/2028"
                        class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 focus:border-navy-600 focus:outline-none">
                    @error('new_year_name') <span class="text-[11px] text-rose-600 mt-0.5 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700">Tanggal Mulai</label>
                    <input type="date" wire:model="new_year_start"
                        class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 focus:border-navy-600 focus:outline-none">
                    @error('new_year_start') <span class="text-[11px] text-rose-600 mt-0.5 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700">Tanggal Selesai</label>
                    <input type="date" wire:model="new_year_end"
                        class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 focus:border-navy-600 focus:outline-none">
                    @error('new_year_end') <span class="text-[11px] text-rose-600 mt-0.5 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <button type="submit"
                        class="w-full rounded-lg bg-slate-900 px-4 py-2 text-xs font-semibold text-white hover:bg-slate-800 transition">
                        Tambah Tahun Ajaran
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Konfirmasi Penutupan Semester & Readiness Check -->
    @if ($confirmCloseSemesterId)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
            <div class="w-full max-w-lg rounded-xl bg-white p-6 shadow-xl border border-slate-200 space-y-4">
                <div class="flex items-center gap-3 text-rose-600">
                    <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <h3 class="text-base font-bold text-slate-900">Konfirmasi Penutupan Semester</h3>
                </div>

                <div class="rounded-lg bg-amber-50 p-3.5 border border-amber-200 text-xs text-amber-900 space-y-1">
                    <div class="font-bold">Pemeriksaan Kelayakan Penutupan Semester:</div>
                    <div>• Semester: <strong>{{ $closingReadiness['semester_name'] }}</strong> ({{ $closingReadiness['academic_year'] }})</div>
                    <div>• Tanggal Berakhir: <strong>{{ $closingReadiness['ends_on'] }}</strong> ({{ $closingReadiness['is_past_end_date'] ? 'Periode kalender telah terlewati' : 'Periode kalender masih berjalan' }})</div>
                    <div>• Mata Pelajaran / Kelas Terdaftar: <strong>{{ $closingReadiness['course_count'] }} penugasan</strong></div>
                </div>

                <p class="text-xs text-slate-600">
                    Menutup semester akan membekukan pengisian nilai dan absensi baru pada periode ini. Tindakan ini akan dicatat ke dalam audit log sekolah.
                </p>

                <div>
                    <label class="block text-xs font-semibold text-slate-700">Catatan Penutupan Semester (Opsional)</label>
                    <input type="text" wire:model="closingNotes" placeholder="Contoh: Rapat kelulusan dan pembagian rapor telah selesai."
                        class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 focus:outline-none focus:border-navy-600">
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                    <button type="button" wire:click="cancelCloseSemester"
                        class="px-3.5 py-2 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                        Batal
                    </button>
                    <button type="button" wire:click="confirmCloseSemester"
                        class="px-4 py-2 rounded-lg bg-rose-600 text-xs font-semibold text-white hover:bg-rose-700 transition">
                        Konfirmasi Tutup Semester
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
