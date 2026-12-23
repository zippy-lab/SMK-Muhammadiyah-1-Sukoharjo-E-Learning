<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sesi Kelas Aktif: X RPL 1 — Pemrograman Web | SMK Mutuharjo</title>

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

    <!-- LEFT SIDEBAR (Navigasi Guru) -->
    <aside class="w-64 bg-white border-r border-slate-200 flex flex-col flex-shrink-0 h-full select-none">
        <!-- Top Brand -->
        <div class="p-6 border-b border-slate-100">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-blue-600 flex items-center justify-center text-white shadow-sm shadow-blue-500/20 shrink-0">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 3L1 9l11 6l9-4.91V17h2V9L12 3z M5 13.18v4L12 21l7-3.82v-4L12 17L5 13.18z"/>
                    </svg>
                </div>
                <div class="flex flex-col">
                    <span class="font-extrabold text-slate-800 leading-none">SMK Mutuharjo</span>
                    <span class="text-[9px] font-bold text-slate-400 tracking-widest mt-1">PORTAL GURU</span>
                </div>
            </div>
        </div>

        <!-- Navigation List -->
        <div class="flex-1 overflow-y-auto py-4 px-3 flex flex-col gap-1">
            <a href="{{ route('teacher.dashboard') }}" class="bg-blue-600 text-white rounded-xl px-4 py-3 flex items-center gap-3 font-semibold text-sm shadow-sm transition-all">
                <svg class="w-5 h-5 text-white shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
                <span>Kelas Saya</span>
            </a>

            <a href="{{ route('home') }}" class="text-slate-600 hover:bg-slate-50 hover:text-slate-900 rounded-xl px-4 py-3 flex items-center gap-3 font-medium text-sm transition-colors cursor-pointer">
                <svg class="w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                <span>Beranda</span>
            </a>

            <a href="#" class="text-slate-600 hover:bg-slate-50 hover:text-slate-900 rounded-xl px-4 py-3 flex items-center gap-3 font-medium text-sm transition-colors cursor-pointer">
                <svg class="w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span>Jadwal Mengajar</span>
            </a>

            <a href="#" class="text-slate-600 hover:bg-slate-50 hover:text-slate-900 rounded-xl px-4 py-3 flex items-center gap-3 font-medium text-sm transition-colors cursor-pointer">
                <svg class="w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                </svg>
                <span>Penilaian & Tugas</span>
            </a>

            <a href="#" class="text-slate-600 hover:bg-slate-50 hover:text-slate-900 rounded-xl px-4 py-3 flex items-center gap-3 font-medium text-sm transition-colors cursor-pointer">
                <svg class="w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                <span>Bank Soal</span>
            </a>

            <div class="h-[1px] bg-slate-100 my-2"></div>

            <a href="#" class="text-slate-600 hover:bg-slate-50 hover:text-slate-900 rounded-xl px-4 py-3 flex items-center gap-3 font-medium text-sm transition-colors cursor-pointer">
                <svg class="w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span>Pengaturan</span>
            </a>
        </div>

        <!-- Bottom Help Box -->
        <div class="p-4 mt-auto border-t border-slate-100">
            <div class="bg-blue-50 rounded-xl p-4 flex flex-col items-center text-center">
                <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mb-2 font-bold text-sm">?</div>
                <span class="text-xs font-bold text-slate-700">Pusat Bantuan</span>
                <p class="text-[10px] text-slate-500 mt-1 mb-3">Panduan kurikulum Merdeka & sinkronisasi nilai.</p>
                <button class="text-xs font-semibold text-blue-600 hover:underline">Buka Dokumentasi</button>
            </div>
        </div>
    </aside>

    <!-- MAIN CONTENT AREA -->
    <div class="flex-1 flex flex-col h-full overflow-hidden">
        
        <!-- TOP NAVBAR (Inside Main Content Area) -->
        <header class="h-20 bg-white border-b border-slate-200 flex items-center justify-between px-8 flex-shrink-0 z-10">
            <!-- Search Bar -->
            <div class="relative w-96">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </span>
                <input type="text" placeholder="Cari materi, tugas, atau nama siswa..." class="w-full bg-slate-50 border border-slate-200 rounded-full py-2.5 pl-10 pr-4 text-sm focus:ring-2 focus:ring-blue-600 outline-none placeholder:text-slate-400 transition-all">
            </div>

            <!-- Right Section -->
            <div class="flex items-center gap-6">
                <span class="bg-blue-50 text-blue-700 text-xs font-semibold px-3 py-1.5 rounded-full border border-blue-100">
                    TA 2026/2027 - Semester Ganjil
                </span>

                <button class="relative p-2 text-slate-500 hover:text-slate-700 hover:bg-slate-50 rounded-full transition-colors cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                    <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full ring-2 ring-white"></span>
                </button>

                <div class="flex items-center gap-3 border-l border-slate-200 pl-6 cursor-pointer group">
                    <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-700 font-bold flex items-center justify-center text-sm border-2 border-white shadow-sm ring-1 ring-slate-200">
                        BS
                    </div>
                    <div class="flex flex-col">
                        <span class="text-sm font-bold text-slate-800 group-hover:text-blue-600 transition-colors">Budi Santoso, S.Kom.</span>
                        <span class="text-[10px] text-slate-500">Guru Produktif PPLG</span>
                    </div>
                </div>
            </div>
        </header>

        <!-- SCROLLABLE IN-CLASS VIEW WRAPPER -->
        <div class="flex-1 flex flex-col h-full overflow-y-auto">
            
            <!-- 1. SECONDARY TOP BAR (Breadcrumbs & Session Status) -->
            <div class="w-full bg-white border-b border-slate-200 px-8 py-3 flex justify-between items-center text-xs sticky top-0 z-20 shadow-sm">
                <!-- Left: Breadcrumbs & Green Pulsing Badge -->
                <div class="flex items-center">
                    <nav class="flex items-center gap-1.5 text-slate-500 font-medium">
                        <a href="{{ route('home') }}" class="hover:text-blue-600 transition-colors">Beranda</a>
                        <span>&gt;</span>
                        <a href="{{ route('teacher.dashboard') }}" class="hover:text-blue-600 transition-colors">Kelas Saya</a>
                        <span>&gt;</span>
                        <span class="text-slate-800 font-semibold">X RPL 1 - Pemrograman Web</span>
                    </nav>
                    <span class="ml-3 bg-emerald-100 border border-emerald-200 text-emerald-700 px-2 py-0.5 rounded-full font-bold flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></span>
                        Sedang Berlangsung
                    </span>
                </div>

                <!-- Right: Sisa Waktu & Sync Status -->
                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-1.5 bg-blue-50/80 px-3 py-1.5 rounded-lg border border-blue-100">
                        <svg class="w-4 h-4 text-blue-600 animate-spin-slow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="text-slate-500 font-medium">Sisa Waktu:</span>
                        <span class="text-blue-600 font-bold font-mono text-sm tracking-wide">45:20</span>
                    </div>
                    <div class="flex items-center gap-1.5 text-slate-400" title="Sinkronisasi Data Otomatis Aktif">
                        <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        <span class="text-[11px] text-slate-500">Tersinkron</span>
                    </div>
                </div>
            </div>

            <!-- 2. CLASS HEADER SECTION (White Box) -->
            <section class="bg-white px-8 py-6 border-b border-slate-200">
                <!-- Top Row: Title, Info, and Action Buttons -->
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5">
                    <div>
                        <h1 class="text-3xl font-extrabold text-slate-900 mb-2 tracking-tight">X RPL 1 — Pemrograman Web</h1>
                        <div class="flex flex-wrap items-center gap-4 text-sm text-slate-500 font-medium">
                            <span class="flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                Pertemuan Ke-12 dari 18
                            </span>
                            <span>•</span>
                            <span class="flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                                Ruang Lab Komputer 1
                            </span>
                            <span>•</span>
                            <span class="flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                08.00 - 10.00 WIB (120 Menit)
                            </span>
                        </div>
                    </div>

                    <!-- Right Action Buttons -->
                    <div class="flex items-center gap-3 shrink-0 flex-wrap">
                        <button class="px-4 py-2.5 rounded-xl border border-blue-200 bg-blue-50/50 hover:bg-blue-100 text-blue-700 text-sm font-semibold flex items-center gap-2 shadow-xs transition-colors cursor-pointer">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <span>Mode Proyektor</span>
                        </button>

                        <button class="px-4 py-2.5 rounded-xl border border-blue-200 bg-white hover:bg-slate-50 text-blue-600 text-sm font-semibold flex items-center gap-2 shadow-xs transition-colors cursor-pointer">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                            </svg>
                            <span>Tautan Virtual</span>
                        </button>

                        <button class="bg-rose-600 hover:bg-rose-700 text-white font-bold rounded-xl px-5 py-2.5 shadow-sm shadow-rose-600/20 flex items-center gap-2 text-sm transition-all cursor-pointer">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            <span>Selesaikan Sesi</span>
                        </button>
                    </div>
                </div>

                <!-- Bottom Row: Navigation Tabs -->
                <div class="flex gap-6 mt-6 border-b border-slate-100 overflow-x-auto text-sm">
                    <button class="border-b-2 border-blue-600 text-blue-600 font-bold pb-3 whitespace-nowrap cursor-pointer">
                        Aktivitas & Pertemuan Hari Ini
                    </button>
                    <button class="text-slate-500 font-medium pb-3 hover:text-slate-700 whitespace-nowrap transition-colors cursor-pointer">
                        Presensi Siswa
                    </button>
                    <button class="text-slate-500 font-medium pb-3 hover:text-slate-700 whitespace-nowrap transition-colors cursor-pointer">
                        Materi & Modul
                    </button>
                    <button class="text-slate-500 font-medium pb-3 hover:text-slate-700 whitespace-nowrap transition-colors cursor-pointer">
                        Tugas & Kuis
                    </button>
                    <button class="text-slate-500 font-medium pb-3 hover:text-slate-700 whitespace-nowrap transition-colors cursor-pointer">
                        Diskusi Kelas
                    </button>
                </div>
            </section>

            <!-- 3. MAIN CONTENT GRID (2 Columns) -->
            <div class="p-8 grid grid-cols-1 xl:grid-cols-3 gap-6 bg-slate-50 flex-1">
                
                <!-- 4. LEFT COLUMN (Main Activities - 2 cols wide) -->
                <div class="xl:col-span-2 flex flex-col gap-6">
                    
                    <!-- A. FOKUS MATERI CARD -->
                    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-slate-100">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                                    </svg>
                                </div>
                                <div>
                                    <span class="text-xs font-bold uppercase tracking-wider text-blue-600">Fokus Materi Pembelajaran</span>
                                    <h2 class="text-lg font-bold text-slate-900 mt-0.5">Bab 4: Slicing UI/UX ke HTML & Tailwind CSS</h2>
                                    <p class="text-xs text-slate-500 mt-0.5">Kompetensi Kejuruan: Pemrograman Frontend Responsif & Komponen Reusable</p>
                                </div>
                            </div>

                            <!-- Progress Bar on the Right -->
                            <div class="sm:text-right shrink-0">
                                <div class="flex items-center sm:justify-end gap-2 text-xs font-semibold text-slate-600 mb-1.5">
                                    <span>Target Materi Sesi</span>
                                    <span class="text-blue-600 font-bold">75%</span>
                                </div>
                                <div class="w-36 bg-slate-100 rounded-full h-2.5 overflow-hidden">
                                    <div class="bg-blue-600 h-2.5 rounded-full" style="width: 75%"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="mt-5 flex flex-wrap items-center gap-3">
                            <button class="px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs flex items-center gap-2 shadow-xs transition-colors cursor-pointer">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>Buka Slide Presentasi</span>
                            </button>

                            <button class="px-4 py-2.5 rounded-xl border border-blue-200 bg-blue-50/50 hover:bg-blue-100 text-blue-700 font-semibold text-xs flex items-center gap-2 transition-colors cursor-pointer">
                                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>Mulai Kuis Interaktif</span>
                            </button>

                            <button class="px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs flex items-center gap-2 ml-auto transition-colors cursor-pointer">
                                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                </svg>
                                <span>Unduh Starter Code (.zip)</span>
                            </button>
                        </div>
                    </div>

                    <!-- B. PRESENSI CEPAT CARD -->
                    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
                        <!-- Top Header & Actions -->
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4">
                            <div>
                                <h3 class="text-base font-bold text-slate-900">Presensi Kehadiran Cepat</h3>
                                <p class="text-xs text-slate-500 mt-0.5">Kelola status absensi 36 siswa rombel X RPL 1 secara real-time</p>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <button type="button" id="quickAttAllHadirBtn" class="px-3 py-1.5 rounded-lg border border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 text-xs font-semibold flex items-center gap-1.5 transition-colors cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span>Tandai Semua Hadir</span>
                                </button>
                                <button type="button" id="quickAttSaveBtn" class="px-3 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold flex items-center gap-1.5 transition-colors cursor-pointer shadow-xs">
                                    <span>Simpan Presensi</span>
                                </button>
                            </div>
                        </div>

                        <!-- Summary Row: 4 Colored Boxes -->
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 my-4">
                            <!-- Hadir -->
                            <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200/80 flex items-center justify-between">
                                <div>
                                    <span class="text-[10px] uppercase font-bold text-emerald-700 block tracking-wider">Hadir</span>
                                    <span id="quickAttCountH" class="text-xl font-extrabold text-emerald-800 leading-tight">0</span>
                                </div>
                                <span id="quickAttPctH" class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-xs">0%</span>
                            </div>

                            <!-- Izin -->
                            <div class="p-3.5 rounded-xl bg-blue-50 border border-blue-200/80 flex items-center justify-between">
                                <div>
                                    <span class="text-[10px] uppercase font-bold text-blue-700 block tracking-wider">Izin</span>
                                    <span id="quickAttCountI" class="text-xl font-extrabold text-blue-800 leading-tight">0</span>
                                </div>
                                <span id="quickAttPctI" class="w-8 h-8 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center font-bold text-xs">0%</span>
                            </div>

                            <!-- Sakit -->
                            <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200/80 flex items-center justify-between">
                                <div>
                                    <span class="text-[10px] uppercase font-bold text-amber-700 block tracking-wider">Sakit</span>
                                    <span id="quickAttCountS" class="text-xl font-extrabold text-amber-800 leading-tight">0</span>
                                </div>
                                <span id="quickAttPctS" class="w-8 h-8 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center font-bold text-xs">0%</span>
                            </div>

                            <!-- Alpa -->
                            <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200/80 flex items-center justify-between">
                                <div>
                                    <span class="text-[10px] uppercase font-bold text-rose-700 block tracking-wider">Alpa</span>
                                    <span id="quickAttCountA" class="text-xl font-extrabold text-rose-800 leading-tight">0</span>
                                </div>
                                <span id="quickAttPctA" class="w-8 h-8 rounded-lg bg-rose-100 text-rose-700 flex items-center justify-center font-bold text-xs">0%</span>
                            </div>
                        </div>

                        <!-- Student List: Live DB Rows with H/I/S/A Toggle Group -->
                        <div id="quickAttStudentList" class="divide-y divide-slate-100 mt-2">
                            <div class="py-4 text-center text-xs text-slate-400">Memuat daftar siswa kelas...</div>
                        </div>
                        <p id="quickAttFeedback" class="text-xs font-semibold text-emerald-600 mt-2 hidden"></p>

                        <!-- Footer Link to Full Presensi Table -->
                        <div class="mt-4 pt-3 border-t border-slate-100 text-center">
                            <button class="text-xs font-semibold text-blue-600 hover:text-blue-800 inline-flex items-center gap-1">
                                <span>Lihat Rekap Mingguan</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- C. ALUR KEGIATAN (Timeline Stepper) -->
                    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
                        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                            <div>
                                <h3 class="text-base font-bold text-slate-900">Alur Skenario Pembelajaran</h3>
                                <p class="text-xs text-slate-500 mt-0.5">Sintaks model Project-Based Learning (PjBL) kurikulum Merdeka</p>
                            </div>
                            <span class="text-xs font-semibold text-blue-700 bg-blue-50 px-2.5 py-1 rounded-md border border-blue-100">
                                3 Tahapan Sesi
                            </span>
                        </div>

                        <!-- Vertical Timeline Layout -->
                        <div class="mt-6 relative pl-6 border-l-2 border-slate-200 space-y-6">
                            
                            <!-- Step 1 (Done) -->
                            <div class="relative">
                                <!-- Green Check Icon Indicator -->
                                <div class="absolute -left-[33px] top-0.5 w-6 h-6 rounded-full bg-emerald-500 text-white flex items-center justify-center ring-4 ring-white shadow-xs">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                <div class="bg-slate-50/70 p-4 rounded-xl border border-slate-200/80">
                                    <div class="flex items-center justify-between gap-2">
                                        <h4 class="text-sm font-bold text-slate-800">Fase 1: Pendahuluan & Apersepsi</h4>
                                        <span class="text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">Selesai (20 Menit)</span>
                                    </div>
                                    <p class="text-xs text-slate-500 mt-1">
                                        Review pemahaman Flexbox & Grid CSS, presensi awal siswa, dan pembagian lembar kerja perancangan antarmuka.
                                    </p>
                                </div>
                            </div>

                            <!-- Step 2 (Active - Highlighted with Light Blue Background) -->
                            <div class="relative">
                                <!-- Blue Pulsing Circle Indicator -->
                                <div class="absolute -left-[33px] top-0.5 w-6 h-6 rounded-full bg-blue-600 text-white flex items-center justify-center ring-4 ring-white shadow-sm">
                                    <span class="w-2 h-2 rounded-full bg-white animate-ping"></span>
                                </div>
                                <div class="bg-blue-50/70 p-5 rounded-xl border border-blue-200 shadow-xs">
                                    <div class="flex items-center justify-between gap-2">
                                        <div class="flex items-center gap-2">
                                            <h4 class="text-sm font-extrabold text-blue-900">Fase 2: Praktik Slicing UI</h4>
                                            <span class="text-[10px] font-extrabold text-white bg-blue-600 px-2 py-0.5 rounded-full uppercase tracking-wider animate-pulse">Aktif Sekarang</span>
                                        </div>
                                        <span class="text-xs font-bold text-blue-700 font-mono">08.20 - 09.30 WIB</span>
                                    </div>
                                    <p class="text-xs text-blue-900/80 mt-1.5 leading-relaxed">
                                        Siswa mengimplementasikan desain Figma sistem absensi ke dalam kode HTML & Tailwind CSS di komputer masing-masing secara mandiri atau berkelompok.
                                    </p>
                                    
                                    <!-- Interactive Action Buttons -->
                                    <div class="mt-4 flex flex-wrap items-center gap-2.5 pt-3 border-t border-blue-200/60">
                                        <button class="px-3.5 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold flex items-center gap-2 shadow-xs transition-colors cursor-pointer">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                            </svg>
                                            <span>Panduan Lembar Praktik</span>
                                        </button>
                                        <button class="px-3.5 py-2 rounded-lg border border-blue-300 bg-white hover:bg-blue-50 text-blue-700 text-xs font-semibold flex items-center gap-2 transition-colors cursor-pointer">
                                            <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            <span>Tampilkan Timer di Proyektor</span>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Step 3 (Upcoming) -->
                            <div class="relative">
                                <!-- Gray Circle Indicator -->
                                <div class="absolute -left-[33px] top-0.5 w-6 h-6 rounded-full bg-slate-300 text-white flex items-center justify-center ring-4 ring-white">
                                    <span class="w-2 h-2 rounded-full bg-white"></span>
                                </div>
                                <div class="bg-white p-4 rounded-xl border border-slate-200">
                                    <div class="flex items-center justify-between gap-2">
                                        <h4 class="text-sm font-bold text-slate-600">Fase 3: Code Review & Diskusi Refleksi</h4>
                                        <span class="text-[11px] font-semibold text-slate-400 bg-slate-100 px-2 py-0.5 rounded">Mendatang (30 Menit)</span>
                                    </div>
                                    <p class="text-xs text-slate-400 mt-1">
                                        Evaluasi hasil penulisan kode perwakilan kelompok di layar proyektor utama dan umpan balik konstruktif sebelum penutupan.
                                    </p>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>

                <!-- 5. RIGHT COLUMN (Widgets - 1 col wide) -->
                <div class="xl:col-span-1 flex flex-col gap-6">
                    
                    <!-- A. JURNAL MENGAJAR CARD -->
                    <div class="bg-orange-50/50 rounded-2xl p-6 border border-orange-100 shadow-sm flex flex-col">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                                <h3 class="text-sm font-bold text-slate-800">Jurnal Mengajar Hari Ini</h3>
                            </div>
                            <span class="text-[10px] font-extrabold uppercase tracking-wider bg-amber-100 text-amber-800 px-2 py-0.5 rounded-full border border-amber-200">
                                Wajib Diisi
                            </span>
                        </div>
                        <p class="text-xs text-slate-500 mt-1">Catat ketercapaian TP, kendala lab komputer, atau catatan siswa.</p>

                        <!-- Form Content -->
                        <div class="mt-4 space-y-3">
                            <div>
                                <label class="text-xs font-semibold text-slate-700 block mb-1">Model Pembelajaran</label>
                                <select class="w-full bg-white border border-slate-200 rounded-xl p-2.5 text-xs text-slate-800 font-medium focus:ring-2 focus:ring-blue-600 outline-none cursor-pointer">
                                    <option>Project-Based Learning (PjBL)</option>
                                    <option>Problem-Based Learning (PBL)</option>
                                    <option>Discovery Learning / Eksplorasi</option>
                                    <option>Praktikum Terbimbing</option>
                                </select>
                            </div>

                            <div>
                                <label class="text-xs font-semibold text-slate-700 block mb-1">Catatan Aktivitas & Refleksi Guru</label>
                                <textarea rows="3" placeholder="Contoh: Siswa aktif menyelesaikan navbar dan kartu produk. 2 PC lab perlu update ekstensi Tailwind." class="w-full bg-white border border-slate-200 rounded-xl p-3 text-xs text-slate-800 focus:ring-2 focus:ring-blue-600 outline-none placeholder:text-slate-400"></textarea>
                            </div>

                            <button class="w-full py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs shadow-xs transition-colors flex items-center justify-center gap-1.5 cursor-pointer">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                                </svg>
                                <span>Simpan Jurnal Mengajar</span>
                            </button>
                        </div>
                    </div>

                    <!-- B. PARTISIPASI & PERHATIAN CARD -->
                    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex flex-col">
                        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                            <h3 class="text-sm font-bold text-slate-900">Partisipasi & Perhatian</h3>
                            <span class="text-xs text-slate-400 font-medium">Gamifikasi LMS</span>
                        </div>

                        <!-- Student Quick Gamification Points -->
                        <div class="mt-3 space-y-3">
                            <div class="flex items-center justify-between gap-3 p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-700 font-bold flex items-center justify-center text-xs">RP</div>
                                    <div>
                                        <div class="text-xs font-bold text-slate-800">Rizky Pratama</div>
                                        <div class="text-[10px] text-slate-400">Aktif menjawab pertanyaan Flexbox</div>
                                    </div>
                                </div>
                                <button class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200 text-xs font-bold transition-colors cursor-pointer">
                                    +3 Poin
                                </button>
                            </div>

                            <div class="flex items-center justify-between gap-3 p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-full bg-pink-100 text-pink-700 font-bold flex items-center justify-center text-xs">NP</div>
                                    <div>
                                        <div class="text-xs font-bold text-slate-800">Nadia Putri</div>
                                        <div class="text-[10px] text-slate-400">Aktif berdiskusi materi PPLG</div>
                                    </div>
                                </div>
                                <button class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200 text-xs font-bold transition-colors cursor-pointer">
                                    +2 Poin
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- C. LAMPIRAN & MEDIA CARD -->
                    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex flex-col">
                        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                            <h3 class="text-sm font-bold text-slate-900">Lampiran & Media Cepat</h3>
                            <button class="text-xs text-blue-600 font-semibold hover:underline">+ Unggah</button>
                        </div>

                        <div class="mt-3 space-y-2.5">
                            <!-- File 1 -->
                            <div class="p-2.5 rounded-xl border border-slate-200/80 hover:border-blue-200 hover:bg-blue-50/30 transition-all flex items-center justify-between group">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <div class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center font-bold text-[10px] shrink-0 border border-rose-100">
                                        PDF
                                    </div>
                                    <div class="min-w-0">
                                        <div class="text-xs font-semibold text-slate-800 truncate">Modul_Slicing_Tailwind.pdf</div>
                                        <div class="text-[10px] text-slate-400">2.4 MB • Modul Ajar</div>
                                    </div>
                                </div>
                                <button class="p-1.5 text-slate-400 group-hover:text-blue-600 transition-colors" title="Unduh File">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                    </svg>
                                </button>
                            </div>

                            <!-- File 2 -->
                            <div class="p-2.5 rounded-xl border border-slate-200/80 hover:border-blue-200 hover:bg-blue-50/30 transition-all flex items-center justify-between group">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center font-bold text-[10px] shrink-0 border border-amber-100">
                                        ZIP
                                    </div>
                                    <div class="min-w-0">
                                        <div class="text-xs font-semibold text-slate-800 truncate">Aset_Gambar_Praktik.zip</div>
                                        <div class="text-[10px] text-slate-400">14.8 MB • Gambar & Ikon SVG</div>
                                    </div>
                                </div>
                                <button class="p-1.5 text-slate-400 group-hover:text-blue-600 transition-colors" title="Unduh File">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                    </svg>
                                </button>
                            </div>

                            <!-- File 3 -->
                            <div class="p-2.5 rounded-xl border border-slate-200/80 hover:border-blue-200 hover:bg-blue-50/30 transition-all flex items-center justify-between group">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <div class="w-8 h-8 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center font-bold text-[10px] shrink-0 border border-purple-100">
                                        FIG
                                    </div>
                                    <div class="min-w-0">
                                        <div class="text-xs font-semibold text-slate-800 truncate">Design_System_Elearning.fig</div>
                                        <div class="text-[10px] text-slate-400">Tautan Figma Komponen</div>
                                    </div>
                                </div>
                                <button class="p-1.5 text-slate-400 group-hover:text-blue-600 transition-colors" title="Buka Link Figma">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>

    <script>
        (function () {
            const listEl = document.getElementById('quickAttStudentList');
            const saveBtn = document.getElementById('quickAttSaveBtn');
            const allBtn = document.getElementById('quickAttAllHadirBtn');
            const feedbackEl = document.getElementById('quickAttFeedback');
            if (!listEl) return;

            let rows = [];
            let classGroupId = null;
            let subjectId = null;

            const updateCounters = () => {
                const total = Math.max(1, rows.length);
                const c = { hadir: 0, izin: 0, sakit: 0, alpa: 0 };
                rows.forEach(r => { if (c[r.status] !== undefined) c[r.status]++; });
                document.getElementById('quickAttCountH').textContent = c.hadir;
                document.getElementById('quickAttCountI').textContent = c.izin;
                document.getElementById('quickAttCountS').textContent = c.sakit;
                document.getElementById('quickAttCountA').textContent = c.alpa;
                document.getElementById('quickAttPctH').textContent = Math.round((c.hadir / total) * 100) + '%';
                document.getElementById('quickAttPctI').textContent = Math.round((c.izin / total) * 100) + '%';
                document.getElementById('quickAttPctS').textContent = Math.round((c.sakit / total) * 100) + '%';
                document.getElementById('quickAttPctA').textContent = Math.round((c.alpa / total) * 100) + '%';
            };

            const render = () => {
                updateCounters();
                if (!rows.length) {
                    listEl.innerHTML = '<div class="py-4 text-center text-xs text-slate-400">Belum ada siswa terdaftar di kelas ini.</div>';
                    return;
                }
                const btnMeta = [
                    { key: 'hadir', label: 'H', active: 'bg-emerald-600 text-white shadow-xs', title: 'Hadir' },
                    { key: 'izin', label: 'I', active: 'bg-blue-600 text-white shadow-xs', title: 'Izin' },
                    { key: 'sakit', label: 'S', active: 'bg-amber-500 text-white shadow-xs', title: 'Sakit' },
                    { key: 'alpa', label: 'A', active: 'bg-rose-600 text-white shadow-xs', title: 'Alpa' },
                ];
                listEl.innerHTML = rows.map((r, idx) => {
                    const initials = String(r.name || 'S').split(' ').slice(0, 2).map(p => p[0] || '').join('').toUpperCase();
                    const btns = btnMeta.map(b => {
                        const cls = r.status === b.key
                            ? b.active
                            : 'bg-slate-100 text-slate-500 hover:bg-slate-200';
                        return `<button type="button" data-idx="${idx}" data-st="${b.key}" class="att-btn w-8 h-8 rounded-lg font-bold text-xs transition-colors cursor-pointer ${cls}" title="${b.title}">${b.label}</button>`;
                    }).join('');
                    return `
                        <div class="py-3 flex items-center justify-between gap-4">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-9 h-9 rounded-full bg-blue-100 text-blue-700 font-bold flex items-center justify-center text-xs shrink-0 ring-1 ring-blue-200">${initials}</div>
                                <div class="min-w-0">
                                    <div class="font-bold text-slate-800 text-sm truncate">${r.name}</div>
                                    <div class="text-[11px] text-slate-400">NISN: ${r.nisn || '-'} &bull; ${r.saved ? 'Tersimpan di DB' : 'Belum disimpan'}</div>
                                </div>
                            </div>
                            <div class="flex gap-1 shrink-0">${btns}</div>
                        </div>
                    `;
                }).join('');

                listEl.querySelectorAll('.att-btn').forEach(btn => {
                    btn.addEventListener('click', () => {
                        const i = Number(btn.getAttribute('data-idx'));
                        const st = btn.getAttribute('data-st');
                        if (rows[i]) {
                            rows[i].status = st;
                            render();
                        }
                    });
                });
            };

            fetch('/guru/presensi?source_type=guru_mapel', { headers: { Accept: 'application/json' } })
                .then(r => r.json())
                .then(res => {
                    if (res?.success) {
                        classGroupId = res.class_group_id;
                        subjectId = res.subject_id;
                        rows = Array.isArray(res.students) ? res.students : [];
                        render();
                    }
                })
                .catch(() => {
                    listEl.innerHTML = '<div class="py-4 text-center text-xs text-rose-500">Gagal memuat daftar siswa.</div>';
                });

            if (allBtn) {
                allBtn.addEventListener('click', () => {
                    rows = rows.map(r => ({ ...r, status: 'hadir' }));
                    render();
                });
            }

            if (saveBtn) {
                saveBtn.addEventListener('click', async () => {
                    if (!rows.length) return;
                    saveBtn.disabled = true;
                    saveBtn.textContent = 'Menyimpan...';
                    try {
                        const res = await fetch('/guru/presensi/simpan', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            },
                            body: JSON.stringify({
                                source_type: 'guru_mapel',
                                class_group_id: classGroupId,
                                subject_id: subjectId,
                                records: rows.map(r => ({ student_user_id: r.student_user_id, status: r.status })),
                            }),
                        });
                        const data = await res.json();
                        if (data?.success) {
                            rows = rows.map(r => ({ ...r, saved: true }));
                            render();
                            if (feedbackEl) {
                                feedbackEl.textContent = data.message || 'Presensi berhasil disimpan ke database.';
                                feedbackEl.classList.remove('hidden');
                            }
                        }
                    } finally {
                        saveBtn.disabled = false;
                        saveBtn.textContent = 'Simpan Presensi';
                    }
                });
            }
        })();
    </script>
</body>
</html>

