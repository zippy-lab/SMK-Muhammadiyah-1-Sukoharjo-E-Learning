<x-layouts.app>
    <x-slot:header>
        Dashboard Pimpinan & Manajemen Sekolah
    </x-slot:header>

    <div class="space-y-6">
        <div class="rounded-xl bg-white p-6 border border-slate-200 shadow-xs">
            <span class="inline-flex items-center rounded-md bg-navy-50 px-2.5 py-1 text-xs font-semibold text-navy-800 border border-navy-200">
                Akses Pimpinan • {{ $primaryRole?->name }}
            </span>
            <h3 class="text-xl font-bold text-slate-900 mt-2">Selamat Datang, {{ $user->name }}</h3>
            <p class="text-sm text-slate-600 mt-1">
                Portal monitoring capaian kurikulum, pengajaran, dan evaluasi pembelajaran SMK Mutuharjo.
            </p>
        </div>

        <div class="rounded-xl border border-dashed border-slate-300 bg-white p-8 text-center">
            <div class="w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center mx-auto text-slate-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <h4 class="text-sm font-semibold text-slate-800 mt-3">Ringkasan Akademik & Kurikulum</h4>
            <p class="text-xs text-slate-500 mt-1 max-w-md mx-auto">
                Modul agregat rekapitulasi nilai, presensi rombel, dan kinerja mapel kejuruan dijadwalkan aktif pada Release 4 & 5.
            </p>
        </div>
    </div>
</x-layouts.app>

