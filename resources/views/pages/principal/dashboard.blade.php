<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Kepala Sekolah - Eksekutif SMK Mutuharjo</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    @include('partials.animations')
</head>
<body class="h-screen w-full flex bg-slate-50 overflow-hidden font-sans text-slate-800 antialiased">

    <!-- 1. LEFT SIDEBAR (Menu Eksekutif) -->
    <aside class="w-64 bg-white border-r border-slate-200 flex flex-col flex-shrink-0 h-full overflow-y-auto select-none">
        <!-- Brand Header: Logo + SMK Mutuharjo & PORTAL KEPSEK -->
        <div class="p-6 border-b border-slate-100 flex-shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-blue-600 flex items-center justify-center text-white shadow-sm shadow-blue-500/20 shrink-0">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 3L1 9l11 6l9-4.91V17h2V9L12 3z M5 13.18v4L12 21l7-3.82v-4L12 17L5 13.18z"/>
                    </svg>
                </div>
                <div class="flex flex-col">
                    <span class="font-extrabold text-slate-800 leading-none">SMK Mutuharjo</span>
                    <span class="text-[9px] font-bold text-slate-400 tracking-widest mt-1 uppercase">Portal Kepsek</span>
                </div>
            </div>
        </div>

        <!-- Menu Section: Menu Kepemimpinan -->
        <div class="flex-1 py-2 flex flex-col gap-1">
            <h4 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest px-6 mt-6 mb-2">Menu Kepemimpinan</h4>
            
            <div class="px-3 flex flex-col gap-1">
                <!-- Active Item: Ringkasan Eksekutif (Solid Blue bg) -->
                <a href="#" class="bg-blue-600 text-white rounded-xl px-4 py-3 flex items-center gap-3 font-semibold text-sm shadow-sm transition-all">
                    <svg class="w-5 h-5 text-white shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    <span>Ringkasan Eksekutif</span>
                </a>

                <!-- Supervisi Akademik & Kinerja -->
                <a href="#" class="text-slate-600 hover:bg-slate-50 hover:text-slate-900 rounded-xl px-4 py-3 flex items-center gap-3 font-medium text-sm transition-colors cursor-pointer">
                    <svg class="w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                    </svg>
                    <span>Supervisi Akademik & Kinerja</span>
                </a>

                <!-- Rapor Mutu Sekolah -->
                <a href="#" class="text-slate-600 hover:bg-slate-50 hover:text-slate-900 rounded-xl px-4 py-3 flex items-center gap-3 font-medium text-sm transition-colors cursor-pointer">
                    <svg class="w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" />
                    </svg>
                    <span>Rapor Mutu Sekolah</span>
                </a>

                <!-- Anggaran & Dana BOS -->
                <a href="#" class="text-slate-600 hover:bg-slate-50 hover:text-slate-900 rounded-xl px-4 py-3 flex items-center gap-3 font-medium text-sm transition-colors cursor-pointer">
                    <svg class="w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Anggaran & Dana BOS</span>
                </a>

                <!-- Prestasi & Kesiswaan -->
                <a href="#" class="text-slate-600 hover:bg-slate-50 hover:text-slate-900 rounded-xl px-4 py-3 flex items-center gap-3 font-medium text-sm transition-colors cursor-pointer">
                    <svg class="w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                    </svg>
                    <span>Prestasi & Kesiswaan</span>
                </a>

                <!-- Sarana, Prasarana & Aset -->
                <a href="#" class="text-slate-600 hover:bg-slate-50 hover:text-slate-900 rounded-xl px-4 py-3 flex items-center gap-3 font-medium text-sm transition-colors cursor-pointer">
                    <svg class="w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                    <span>Sarana, Prasarana & Aset</span>
                </a>

                <!-- Persetujuan & Disposisi (with red notification badge) -->
                <a href="#" class="text-slate-600 hover:bg-slate-50 hover:text-slate-900 rounded-xl px-4 py-3 flex items-center justify-between font-medium text-sm transition-colors cursor-pointer">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>Persetujuan & Disposisi</span>
                    </div>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-rose-50 text-rose-700 border border-rose-200">
                        4 Baru
                    </span>
                </a>

                <!-- Pengaturan Institusi -->
                <a href="#" class="text-slate-600 hover:bg-slate-50 hover:text-slate-900 rounded-xl px-4 py-3 flex items-center gap-3 font-medium text-sm transition-colors cursor-pointer">
                    <svg class="w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span>Pengaturan Institusi</span>
                </a>

                <div class="h-[1px] bg-slate-100 my-2"></div>

                <!-- Kembali ke Beranda -->
                <a href="{{ route('home') }}" class="text-slate-600 hover:bg-slate-50 hover:text-slate-900 rounded-xl px-4 py-3 flex items-center gap-3 font-medium text-sm transition-colors cursor-pointer">
                    <svg class="w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span>Kembali ke Beranda</span>
                </a>
            </div>
        </div>

        <!-- Bottom Widget: Status Sistem "Semua Terhubung (99.9%)" -->
        <div class="p-4 mt-auto border-t border-slate-100 flex-shrink-0">
            <div class="bg-blue-50/70 border border-blue-200/80 rounded-2xl p-3.5 flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 ring-4 ring-emerald-100 animate-pulse"></span>
                    <div>
                        <span class="text-xs font-bold text-slate-800 block leading-tight">Semua Terhubung</span>
                        <span class="text-[10px] text-blue-700 font-medium">Uptime Sistem 99.9%</span>
                    </div>
                </div>
                <span class="text-[10px] font-bold text-blue-700 bg-white px-2 py-0.5 rounded border border-blue-100 shadow-xs">
                    Aktif
                </span>
            </div>
        </div>
    </aside>

    <!-- 2. MAIN CONTENT AREA -->
    <div class="flex-1 flex flex-col h-full overflow-hidden">
        
        <!-- TOP NAVBAR -->
        <header class="h-20 bg-white border-b border-slate-200 flex items-center justify-between px-8 flex-shrink-0 sticky top-0 z-20">
            <!-- Left: Global Search + Status badges -->
            <div class="flex items-center gap-4">
                <div class="relative w-80 lg:w-96">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </span>
                    <input type="text" placeholder="Pencarian dokumen, disposisi, guru, atau program kerja..." class="w-full bg-slate-50 border border-slate-200 rounded-full py-2.5 pl-10 pr-4 text-xs focus:ring-2 focus:ring-blue-600 outline-none placeholder:text-slate-400 transition-all">
                </div>

                <div class="hidden xl:flex items-center gap-2">
                    <span class="bg-blue-50 text-blue-700 text-xs font-semibold px-3 py-1.5 rounded-full border border-blue-100">
                        TA 2026/2027 Semester Ganjil
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        Dapodik Aktif
                    </span>
                </div>
            </div>

            <!-- Right: Notifications & Profile -->
            <div class="flex items-center gap-5">
                <button class="relative p-2 text-slate-400 hover:text-slate-700 hover:bg-slate-50 rounded-full transition-colors cursor-pointer" title="Pemberitahuan">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                    <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-rose-500 rounded-full ring-2 ring-white"></span>
                </button>

                <!-- Profile: Drs. H. Bambang Sudarsono, M.Pd. - Kepala Sekolah -->
                <div class="flex items-center gap-3 border-l border-slate-200 pl-5 cursor-pointer group">
                    <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-700 font-bold flex items-center justify-center text-sm border-2 border-white shadow-sm ring-1 ring-slate-200">
                        BS
                    </div>
                    <div class="flex flex-col">
                        <span class="text-sm font-bold text-slate-800 group-hover:text-blue-600 transition-colors">Drs. H. Bambang Sudarsono, M.Pd.</span>
                        <span class="text-[10px] text-slate-500 font-medium">Kepala Sekolah SMK Mutuharjo</span>
                    </div>
                </div>
            </div>
        </header>

        <!-- 3. MAIN CONTENT (Scrollable Area) -->
        <main class="flex-1 overflow-y-auto p-6 lg:p-8 bg-slate-50 flex flex-col gap-6">

            <!-- 4. EXECUTIVE GREETING BANNER (Top) -->
            <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                <!-- Left: Date tag, Title, Quote -->
                <div class="max-w-2xl">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200 uppercase tracking-wide">
                            Ruang Kerja Pimpinan
                        </span>
                        <span class="text-xs text-slate-400">Kamis, 12 November 2026</span>
                    </div>
                    <h1 class="text-2xl lg:text-3xl font-extrabold text-slate-900 tracking-tight">
                        Selamat Datang, Drs. H. Bambang Sudarsono, M.Pd.
                    </h1>
                    <p class="text-xs lg:text-sm text-slate-500 mt-2 leading-relaxed italic">
                        "Kepemimpinan pendidikan yang transformatif berfokus pada kualitas pembelajaran, keteladanan karakter, serta kesiapan lulusan SMK menyongsong era industri 5.0."
                    </p>
                </div>

                <!-- Right (Action Buttons) -->
                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    <!-- Disposisi Berkas (Red with badge) -->
                    <button class="px-4 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold flex items-center gap-2 shadow-sm shadow-rose-500/20 transition-all cursor-pointer">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>Disposisi Berkas</span>
                        <span class="px-2 py-0.5 bg-white text-rose-700 text-[10px] font-black rounded-full">
                            4 Pending
                        </span>
                    </button>

                    <!-- Unduh Laporan (PDF) -->
                    <button class="px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold flex items-center gap-2 shadow-xs transition-colors cursor-pointer">
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>Unduh Laporan (PDF)</span>
                    </button>

                    <!-- Sinkronisasi e-Rapor (Blue) -->
                    <button class="px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold flex items-center gap-2 shadow-sm shadow-blue-500/20 transition-all cursor-pointer">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        <span>Sinkronisasi e-Rapor</span>
                    </button>
                </div>
            </div>

            <!-- 5. EXECUTIVE KPI CARDS (Row of 4) -->
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
                <!-- KPI 1: Mutu Rapor Pendidikan -->
                <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm flex flex-col justify-between hover:border-slate-300 transition-all">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Mutu Rapor Pendidikan</span>
                        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="flex items-baseline gap-2">
                            <span class="text-3xl font-extrabold text-slate-900 leading-none">89.4</span>
                            <span class="text-xs text-slate-400 font-bold">/ 100</span>
                            <span class="ml-auto text-xs font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-200">Sangat Baik</span>
                        </div>
                        <div class="mt-2 text-[11px] text-slate-500 flex items-center gap-1.5">
                            <span class="text-emerald-600 font-bold">▲ Naik +4.2 Poin</span>
                            <span>dari evaluasi tahun lalu</span>
                        </div>
                    </div>
                </div>

                <!-- KPI 2: Supervisi Kinerja GTK -->
                <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm flex flex-col justify-between hover:border-slate-300 transition-all">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Supervisi Kinerja GTK</span>
                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="flex items-baseline gap-2">
                            <span class="text-3xl font-extrabold text-slate-900 leading-none">92.6%</span>
                            <span class="ml-auto text-xs font-bold text-blue-700 bg-blue-50 px-2 py-0.5 rounded-md border border-blue-200">Tersupervisi</span>
                        </div>
                        <div class="mt-2 text-[11px] text-slate-500">
                            <span class="font-bold text-slate-800">42 dari 45 Guru</span> telah tuntas dinilai di kelas
                        </div>
                    </div>
                </div>

                <!-- KPI 3: Serapan Dana BOS Tahap I -->
                <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm flex flex-col justify-between hover:border-slate-300 transition-all">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Serapan Dana BOS Tahap I</span>
                        <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="flex items-baseline gap-2">
                            <span class="text-2xl lg:text-3xl font-extrabold text-slate-900 leading-none">Rp 842,5 Jt</span>
                            <span class="ml-auto text-xs font-bold text-indigo-700 bg-indigo-50 px-2 py-0.5 rounded-md border border-indigo-200">73.2% Terap</span>
                        </div>
                        <div class="mt-2 text-[11px] text-slate-500">
                            Sisa Pagu RKAS: <strong class="text-slate-800">Rp 308,5 Jt</strong> (Aman)
                        </div>
                    </div>
                </div>

                <!-- KPI 4: Presensi & Kehadiran -->
                <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm flex flex-col justify-between hover:border-slate-300 transition-all">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Presensi & Kehadiran</span>
                        <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="flex items-baseline gap-2">
                            <span class="text-3xl font-extrabold text-slate-900 leading-none">98.1%</span>
                            <span class="ml-auto text-xs font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-200">Rata-rata</span>
                        </div>
                        <div class="mt-2 text-[11px] text-slate-500">
                            Siswa: <strong class="text-slate-700">98.2%</strong> • Guru: <strong class="text-slate-700">97.8%</strong>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 6. MAIN ASYMMETRICAL GRID (2 Cols Left vs 1 Col Right) -->
            <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

                <!-- 7. LEFT COLUMN (xl:col-span-2, flex flex-col gap-6) -->
                <div class="xl:col-span-2 flex flex-col gap-6">

                    <!-- A. SUPERVISI AKADEMIK & KINERJA PEMBELAJARAN GTK -->
                    <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm">
                        <!-- Header with Semester Filter Dropdown -->
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-slate-100 gap-3">
                            <div>
                                <h3 class="text-base font-bold text-slate-900">Supervisi Akademik & Kinerja Pembelajaran GTK</h3>
                                <p class="text-xs text-slate-500 mt-0.5">Penilaian modul ajar, asesmen kelas, dan observasi tatap muka</p>
                            </div>
                            <select class="bg-slate-50 border border-slate-200 rounded-xl py-2 px-3 text-xs text-slate-700 font-semibold focus:ring-2 focus:ring-blue-600 outline-none cursor-pointer">
                                <option>Semester Ganjil 2026/2027</option>
                                <option>Semester Genap 2025/2026</option>
                            </select>
                        </div>

                        <!-- Horizontal Multi-Color Progress Bar Showing Distribution -->
                        <div class="mt-5 p-4 rounded-2xl bg-slate-50 border border-slate-200/80">
                            <div class="flex items-center justify-between text-xs font-semibold mb-2">
                                <span class="text-slate-700 font-bold">Distribusi Kinerja Pendidik (45 Guru)</span>
                                <span class="text-slate-500 text-[11px]">93.3% Kategori Baik & Sangat Baik</span>
                            </div>
                            <div class="w-full h-3 rounded-full overflow-hidden flex bg-slate-200">
                                <div class="bg-blue-600 h-full" style="width: 60%" title="Sangat Baik (27 Guru)"></div>
                                <div class="bg-emerald-500 h-full" style="width: 33.3%" title="Baik (15 Guru)"></div>
                                <div class="bg-amber-400 h-full" style="width: 6.7%" title="Perlu Pembinaan (3 Guru)"></div>
                            </div>
                            <div class="mt-3 flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-600 font-medium">
                                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span> Sangat Baik: 27 Guru (60%)</span>
                                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span> Baik: 15 Guru (33.3%)</span>
                                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span> Perlu Pembinaan: 3 Guru (6.7%)</span>
                            </div>
                        </div>

                        <!-- List of 4 Teachers -->
                        <div class="divide-y divide-slate-100 mt-4">
                            <!-- Teacher 1: Budi Santoso, S.Kom. -->
                            <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-slate-50/50 rounded-xl px-2 transition-colors">
                                <div class="flex items-center gap-3.5">
                                    <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-700 font-bold flex items-center justify-center text-xs shrink-0">
                                        BS
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span class="font-bold text-slate-900 text-sm">Budi Santoso, S.Kom.</span>
                                            <span class="px-2 py-0.5 rounded text-[10px] font-extrabold bg-blue-50 text-blue-700 border border-blue-200">
                                                Skor: 94.8
                                            </span>
                                        </div>
                                        <p class="text-xs text-slate-500 mt-0.5">Guru Produktif PPLG • Materi: Slicing UI & Tailwind CSS di Lab 1</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 shrink-0 self-start sm:self-auto">
                                    <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Tervalidasi KS ✓
                                    </span>
                                </div>
                            </div>

                            <!-- Teacher 2: Siti Aminah, S.Pd. -->
                            <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-slate-50/50 rounded-xl px-2 transition-colors">
                                <div class="flex items-center gap-3.5">
                                    <div class="w-10 h-10 rounded-xl bg-indigo-100 text-indigo-700 font-bold flex items-center justify-center text-xs shrink-0">
                                        SA
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span class="font-bold text-slate-900 text-sm">Siti Aminah, S.Pd.</span>
                                            <span class="px-2 py-0.5 rounded text-[10px] font-extrabold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                                Skor: 91.2
                                            </span>
                                        </div>
                                        <p class="text-xs text-slate-500 mt-0.5">Guru Umum Bahasa Indonesia • Modul Teks Laporan Ilmiah Kejuruan</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 shrink-0 self-start sm:self-auto">
                                    <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Tervalidasi KS ✓
                                    </span>
                                </div>
                            </div>

                            <!-- Teacher 3: Haryanto, M.Kom. -->
                            <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-slate-50/50 rounded-xl px-2 transition-colors">
                                <div class="flex items-center gap-3.5">
                                    <div class="w-10 h-10 rounded-xl bg-teal-100 text-teal-700 font-bold flex items-center justify-center text-xs shrink-0">
                                        HY
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span class="font-bold text-slate-900 text-sm">Haryanto, M.Kom.</span>
                                            <span class="px-2 py-0.5 rounded text-[10px] font-extrabold bg-teal-50 text-teal-700 border border-teal-200">
                                                Skor: 88.5
                                            </span>
                                        </div>
                                        <p class="text-xs text-slate-500 mt-0.5">Guru Produktif PPLG • Praktikum Basis Data Relasional SQL</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 shrink-0 self-start sm:self-auto">
                                    <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Tervalidasi KS ✓
                                    </span>
                                </div>
                            </div>

                            <!-- Teacher 4: Joko Purnomo, S.T. (Perlu Pembinaan) -->
                            <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-slate-50/50 rounded-xl px-2 transition-colors">
                                <div class="flex items-center gap-3.5">
                                    <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 font-bold flex items-center justify-center text-xs shrink-0">
                                        JP
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span class="font-bold text-slate-900 text-sm">Joko Purnomo, S.T.</span>
                                            <span class="px-2 py-0.5 rounded text-[10px] font-extrabold bg-amber-50 text-amber-700 border border-amber-200">
                                                Skor: 74.2
                                            </span>
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                                Perlu Coaching
                                            </span>
                                        </div>
                                        <p class="text-xs text-slate-500 mt-0.5">Guru Kejuruan Teknik Otomotif • Perlu penguatan modul ajar digital</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 shrink-0 self-start sm:self-auto">
                                    <button class="px-3 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs shadow-xs transition-colors cursor-pointer">
                                        Tindaklanjuti
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- B. REALISASI ANGGARAN PROGRAM PRIORITAS (RKAS) -->
                    <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm">
                        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                            <div>
                                <h3 class="text-base font-bold text-slate-900">Realisasi Anggaran Program Prioritas (RKAS)</h3>
                                <p class="text-xs text-slate-500 mt-0.5">Monitoring penyerapan anggaran satuan pendidikan per pos belanja kegiatan</p>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                BOS Reguler Tahap I
                            </span>
                        </div>

                        <!-- 4 Budget Items with Progress Bar -->
                        <div class="space-y-4 mt-5">
                            <!-- Item 1: Perpustakaan Digital & Buku Kurikulum -->
                            <div>
                                <div class="flex justify-between items-center text-xs font-semibold mb-1">
                                    <span class="text-slate-800 font-bold">1. Perpustakaan Digital & Pengadaan Modul Kurikulum Merdeka</span>
                                    <div class="text-right">
                                        <span class="text-slate-900 font-bold">Rp 65.000.000</span>
                                        <span class="text-blue-600 font-mono ml-2">(92.8% Terserap)</span>
                                    </div>
                                </div>
                                <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden">
                                    <div class="bg-blue-600 h-2.5 rounded-full" style="width: 92.8%"></div>
                                </div>
                            </div>

                            <!-- Item 2: Peningkatan Kompetensi Guru (Workshop & Sertifikasi) -->
                            <div>
                                <div class="flex justify-between items-center text-xs font-semibold mb-1">
                                    <span class="text-slate-800 font-bold">2. Peningkatan Kompetensi Guru & Sertifikasi Industri BNSP</span>
                                    <div class="text-right">
                                        <span class="text-slate-900 font-bold">Rp 120.000.000</span>
                                        <span class="text-emerald-600 font-mono ml-2">(85.0% Terserap)</span>
                                    </div>
                                </div>
                                <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden">
                                    <div class="bg-emerald-500 h-2.5 rounded-full" style="width: 85%"></div>
                                </div>
                            </div>

                            <!-- Item 3: Infrastruktur Lab Komputer & Jaringan Fiber -->
                            <div>
                                <div class="flex justify-between items-center text-xs font-semibold mb-1">
                                    <span class="text-slate-800 font-bold">3. Pemeliharaan Infrastruktur Lab Komputer, Fiber Optik & Server CBT</span>
                                    <div class="text-right">
                                        <span class="text-slate-900 font-bold">Rp 210.000.000</span>
                                        <span class="text-indigo-600 font-mono ml-2">(71.4% Terserap)</span>
                                    </div>
                                </div>
                                <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden">
                                    <div class="bg-indigo-600 h-2.5 rounded-full" style="width: 71.4%"></div>
                                </div>
                            </div>

                            <!-- Item 4: Operasional Rutin Sekolah & KBM Kejuruan -->
                            <div>
                                <div class="flex justify-between items-center text-xs font-semibold mb-1">
                                    <span class="text-slate-800 font-bold">4. Operasional Rutin Sekolah, Alat Bahan Praktik & KBM Kejuruan</span>
                                    <div class="text-right">
                                        <span class="text-slate-900 font-bold">Rp 447.500.000</span>
                                        <span class="text-amber-600 font-mono ml-2">(68.2% Terserap)</span>
                                    </div>
                                </div>
                                <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden">
                                    <div class="bg-amber-500 h-2.5 rounded-full" style="width: 68.2%"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- C. SOROTAN CAPAIAN MUTU & KEUNGGULAN INSTITUSI (Bottom Row) -->
                    <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm">
                        <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
                            <h3 class="text-base font-bold text-slate-900">Sorotan Capaian Mutu & Keunggulan Institusi</h3>
                            <span class="text-xs font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full border border-emerald-200">
                                Tahun Berjalan 2026
                            </span>
                        </div>

                        <!-- 3 Small Columns Inside this Card -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <!-- Col 1: Tingkat Nasional -->
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 flex flex-col justify-between">
                                <div>
                                    <span class="text-[10px] uppercase font-bold text-blue-600 tracking-wider block">Tingkat Nasional</span>
                                    <h4 class="text-sm font-extrabold text-slate-900 mt-1">Juara 2 LKS Web Technologies</h4>
                                    <p class="text-xs text-slate-500 mt-1">Lomba Kompetensi Siswa SMK Nasional Kemendikbudristek.</p>
                                </div>
                                <span class="mt-3 text-[11px] font-bold text-blue-700">Prestasi Kejuruan PPLG</span>
                            </div>

                            <!-- Col 2: Tingkat Internasional -->
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 flex flex-col justify-between">
                                <div>
                                    <span class="text-[10px] uppercase font-bold text-emerald-600 tracking-wider block">Tingkat Internasional</span>
                                    <h4 class="text-sm font-extrabold text-slate-900 mt-1">Medali Emas IT Software</h4>
                                    <p class="text-xs text-slate-500 mt-1">Southeast Asian Vocational Skill Contest 2026.</p>
                                </div>
                                <span class="mt-3 text-[11px] font-bold text-emerald-700">Kemitraan ASEAN Skills</span>
                            </div>

                            <!-- Col 3: Akreditasi -->
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 flex flex-col justify-between">
                                <div>
                                    <span class="text-[10px] uppercase font-bold text-indigo-600 tracking-wider block">Akreditasi BAN-SM</span>
                                    <h4 class="text-sm font-extrabold text-slate-900 mt-1">Peringkat A Unggul (96)</h4>
                                    <p class="text-xs text-slate-500 mt-1">Masa berlaku legalitas akreditasi institusi hingga 2030.</p>
                                </div>
                                <span class="mt-3 text-[11px] font-bold text-indigo-700">Audit Mutu Tuntas</span>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- 8. RIGHT COLUMN (xl:col-span-1, flex flex-col gap-6) -->
                <div class="xl:col-span-1 flex flex-col gap-6">

                    <!-- A. MEJA DISPOSISI KS (Crucial Panel) -->
                    <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm flex flex-col gap-4">
                        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                            <div class="flex items-center gap-2">
                                <h3 class="text-sm font-bold text-slate-900">Meja Disposisi KS</h3>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-rose-50 text-rose-700 border border-rose-200">
                                    4 Berkas
                                </span>
                            </div>
                            <button class="text-xs text-blue-600 font-semibold hover:underline">Lihat Semua</button>
                        </div>

                        <!-- 3 Pending Approval Cards -->
                        <!-- Card 1: Pengadaan Alat Praktikum Lab IoT -->
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 flex flex-col gap-2.5">
                            <div class="flex items-center justify-between">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200">
                                    Nota Dinas RKAS
                                </span>
                                <span class="text-[10px] text-slate-400 font-mono">Hari ini, 08:30</span>
                            </div>
                            <div>
                                <h4 class="text-xs font-bold text-slate-900">Pengadaan Alat Praktikum Sensor & Mikrokontroler IoT</h4>
                                <p class="text-[11px] text-slate-500 mt-0.5">Pengirim: Wakasek Sarpras (Drs. Heru Santoso) • Estimasi: Rp 18.500.000</p>
                            </div>
                            <div class="flex items-center gap-2 pt-1 border-t border-slate-200/60">
                                <button class="flex-1 py-1.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs rounded-xl shadow-xs transition-colors cursor-pointer text-center">
                                    Setujui & TTD
                                </button>
                                <button class="flex-1 py-1.5 bg-white hover:bg-slate-100 text-slate-700 font-semibold text-xs rounded-xl border border-slate-200 transition-colors cursor-pointer text-center">
                                    Buat Disposisi
                                </button>
                            </div>
                        </div>

                        <!-- Card 2: SK Panitia Sumatif Akhir Semester -->
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 flex flex-col gap-2.5">
                            <div class="flex items-center justify-between">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-blue-800 border border-blue-200">
                                    SK Kepala Sekolah
                                </span>
                                <span class="text-[10px] text-slate-400 font-mono">Kemarin, 14:15</span>
                            </div>
                            <div>
                                <h4 class="text-xs font-bold text-slate-900">SK Panitia Sumatif Akhir Semester (SAS) Ganjil 2026/2027</h4>
                                <p class="text-[11px] text-slate-500 mt-0.5">Pengirim: Wakasek Kurikulum (Dra. Sulastri) • 36 Tenaga Terlibat</p>
                            </div>
                            <div class="flex items-center gap-2 pt-1 border-t border-slate-200/60">
                                <button class="flex-1 py-1.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs rounded-xl shadow-xs transition-colors cursor-pointer text-center">
                                    Setujui & TTD
                                </button>
                                <button class="flex-1 py-1.5 bg-white hover:bg-slate-100 text-slate-700 font-semibold text-xs rounded-xl border border-slate-200 transition-colors cursor-pointer text-center">
                                    Buat Disposisi
                                </button>
                            </div>
                        </div>

                        <!-- Card 3: Permohonan Cuti Sakit Guru Kejuruan -->
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 flex flex-col gap-2.5">
                            <div class="flex items-center justify-between">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-rose-50 text-rose-800 border border-rose-200">
                                    Kepegawaian TU
                                </span>
                                <span class="text-[10px] text-slate-400 font-mono">Kemarin, 11:20</span>
                            </div>
                            <div>
                                <h4 class="text-xs font-bold text-slate-900">Permohonan Izin Cuti Pemulihan Pasca Operasi (4 Hari)</h4>
                                <p class="text-[11px] text-slate-500 mt-0.5">Pengirim: Tri Wahyudi, S.Pd. (Guru TKR) • Surat Dokter RS Terlampir</p>
                            </div>
                            <div class="flex items-center gap-2 pt-1 border-t border-slate-200/60">
                                <button class="flex-1 py-1.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs rounded-xl shadow-xs transition-colors cursor-pointer text-center">
                                    Setujui & TTD
                                </button>
                                <button class="flex-1 py-1.5 bg-white hover:bg-slate-100 text-slate-700 font-semibold text-xs rounded-xl border border-slate-200 transition-colors cursor-pointer text-center">
                                    Buat Disposisi
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- B. AGENDA PIMPINAN -->
                    <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm flex flex-col">
                        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                            <h3 class="text-sm font-bold text-slate-900">Agenda Pimpinan</h3>
                            <span class="text-[11px] font-semibold text-slate-400">Jadwal Kepsek</span>
                        </div>

                        <div class="mt-4 space-y-3">
                            <!-- Agenda 1: Today 10:00 -->
                            <div class="p-3 rounded-2xl bg-blue-50/50 border border-blue-100 flex items-center gap-3">
                                <div class="w-14 h-12 rounded-xl bg-blue-600 text-white flex flex-col items-center justify-center shrink-0">
                                    <span class="text-[9px] uppercase font-bold tracking-wider leading-none">HARI INI</span>
                                    <span class="text-xs font-extrabold mt-0.5">10:00</span>
                                </div>
                                <div class="min-w-0">
                                    <h4 class="text-xs font-bold text-slate-900 truncate">Rapat Koordinasi MKKS SMK</h4>
                                    <p class="text-[11px] text-slate-500">Ruang Rapat Cabang Dinas Pendidikan Wilayah</p>
                                </div>
                            </div>

                            <!-- Agenda 2: Today 13:30 -->
                            <div class="p-3 rounded-2xl bg-slate-50 border border-slate-200/80 flex items-center gap-3">
                                <div class="w-14 h-12 rounded-xl bg-slate-800 text-white flex flex-col items-center justify-center shrink-0">
                                    <span class="text-[9px] uppercase font-bold tracking-wider leading-none">HARI INI</span>
                                    <span class="text-xs font-extrabold mt-0.5">13:30</span>
                                </div>
                                <div class="min-w-0">
                                    <h4 class="text-xs font-bold text-slate-900 truncate">Kunjungan Verifikasi MoU Industri</h4>
                                    <p class="text-[11px] text-slate-500">PT Telkom Indonesia Divisi Regional Enterprise</p>
                                </div>
                            </div>

                            <!-- Agenda 3: Tomorrow 08:30 -->
                            <div class="p-3 rounded-2xl bg-slate-50 border border-slate-200/80 flex items-center gap-3">
                                <div class="w-14 h-12 rounded-xl bg-slate-200 text-slate-700 flex flex-col items-center justify-center shrink-0">
                                    <span class="text-[9px] uppercase font-bold tracking-wider leading-none">BESOK</span>
                                    <span class="text-xs font-extrabold mt-0.5">08:30</span>
                                </div>
                                <div class="min-w-0">
                                    <h4 class="text-xs font-bold text-slate-900 truncate">Observasi Supervisi Kelas Produktif</h4>
                                    <p class="text-[11px] text-slate-500">Rombel XI Rekayasa Perangkat Lunak 2</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- C. SUARA TERBUKA SEKOLAH (Feedback/Aduan) -->
                    <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm flex flex-col">
                        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                            <h3 class="text-sm font-bold text-slate-900">Suara Terbuka Sekolah</h3>
                            <span class="text-[10px] font-bold text-slate-400 uppercase">Aspirasi & Masukan</span>
                        </div>

                        <!-- Snippets of 2 Recent Feedback Messages -->
                        <div class="mt-4 space-y-3">
                            <!-- Feedback 1: Wali Murid -->
                            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 text-xs">
                                <div class="flex items-center justify-between mb-1">
                                    <span class="font-bold text-slate-800">Wali Murid (Kelas X RPL 1)</span>
                                    <span class="text-[10px] text-slate-400 font-mono">Kemarin</span>
                                </div>
                                <p class="text-slate-600 leading-relaxed text-[11px]">
                                    "Aplikasi e-learning dan notifikasi presensi RFID gerbang sangat membantu kami orang tua memantau kepulangan anak secara transparan."
                                </p>
                            </div>

                            <!-- Feedback 2: Siswa Anonim -->
                            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 text-xs">
                                <div class="flex items-center justify-between mb-1">
                                    <span class="font-bold text-slate-800">Siswa (Kelas XI TJKT)</span>
                                    <span class="text-[10px] text-slate-400 font-mono">2 hari lalu</span>
                                </div>
                                <p class="text-slate-600 leading-relaxed text-[11px]">
                                    "Mohon penambahan bandwidth wifi pada lab komputer sayap barat agar instalasi library npm dan repositori kode praktikum lebih cepat."
                                </p>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

        </main>

    </div>

</body>
</html>

