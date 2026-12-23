<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Guru - Portal Pendidik SMK Mutuharjo</title>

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

    <!-- 1. LEFT SIDEBAR (Navigasi Guru) -->
    <aside class="w-64 bg-white border-r border-slate-200 flex flex-col flex-shrink-0 h-full select-none">
        <!-- Top Brand -->
        <div class="p-6 border-b border-slate-100">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-blue-600 flex items-center justify-center text-white shadow-sm shadow-blue-500/20 shrink-0">
                    <!-- Blue Cap SVG Icon -->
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

        <!-- Navigation List: Exactly 3 items with vertical gap-2 spacing -->
        <div class="py-4 px-3 flex flex-col gap-2">
            <!-- Item 1: Kelas Saya (Active) -->
            <a href="#" class="bg-blue-600 text-white rounded-xl px-4 py-3 flex items-center gap-3 font-semibold text-sm shadow-sm transition-all">
                <svg class="w-5 h-5 text-white shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
                <span>Kelas Saya</span>
            </a>

            <!-- Item 2: Jadwal Mengajar (Inactive) -->
            <a href="#" class="text-slate-600 hover:bg-slate-50 hover:text-slate-900 rounded-xl px-4 py-3 flex items-center gap-3 font-medium text-sm transition-colors cursor-pointer">
                <svg class="w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span>Jadwal Mengajar</span>
            </a>

            <!-- Item 3: Pengaturan (Inactive) -->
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

    <!-- 2. MAIN CONTENT AREA -->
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
                <!-- Semester Badge -->
                <span class="bg-blue-50 text-blue-700 text-xs font-semibold px-3 py-1.5 rounded-full border border-blue-100">
                    TA 2026/2027 - Semester Ganjil
                </span>

                <!-- Notification Bell Icon (with red dot) -->
                <button class="relative p-2 text-slate-500 hover:text-slate-700 hover:bg-slate-50 rounded-full transition-colors cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                    <!-- Red Indicator Dot -->
                    <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full ring-2 ring-white"></span>
                </button>

                <!-- Teacher Profile -->
                <div class="flex items-center gap-3 border-l border-slate-200 pl-6 cursor-pointer group">
                    <div class="w-10 h-10 rounded-full bg-[#cbe5fd] overflow-hidden border-2 border-white shadow-sm ring-1 ring-slate-200 relative shrink-0">
                        <div class="relative w-full h-full pointer-events-none select-none" style="transform: scale(1.95); transform-origin: 50% 0%;">
                            <img src="/assets/avatars/guru-cowo/base.png" alt="Avatar Guru" class="absolute z-10 object-contain" style="width: 68%; left: 16.35%; top: 3%; max-width: none; height: auto;" />
                            <img src="/assets/avatars/guru-cowo/ekspresi/ekspresi-guru-senyum.png" alt="" class="absolute z-20 object-contain" style="width: 28%; left: 35.45%; top: 15%;" />
                            <img src="/assets/avatars/guru-cowo/rambut/Rambut belah samping klasik hitam-1.png" alt="" class="absolute z-30 object-contain" style="width: 52%; left: 24.15%; top: -5.4%;" />
                        </div>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-sm font-bold text-slate-800 group-hover:text-blue-600 transition-colors">Budi Santoso, S.Kom.</span>
                        <span class="text-[10px] text-slate-500">Guru Produktif PPLG</span>
                    </div>
                </div>
            </div>
        </header>

        <!-- MAIN SCROLLABLE CONTENT -->
        <main class="flex-1 overflow-y-auto p-8">
            
            <!-- A. PAGE HEADER -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-6 border-b border-slate-200/60">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900">Daftar Kelas yang Diampu</h1>
                    <p class="text-sm text-slate-500 mt-1">Kelola aktivitas pembelajaran, materi, tugas, dan presensi untuk rombel aktif semester ini.</p>
                </div>
                <div class="flex items-center gap-3 shrink-0">
                    <!-- Ekspor Button (Outline) -->
                    <button class="px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-sm font-semibold flex items-center gap-2 shadow-xs transition-colors cursor-pointer">
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        <span>Ekspor Presensi & Nilai</span>
                    </button>
                    <!-- Buat Kelas Baru (Solid Blue) -->
                    <button class="px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold flex items-center gap-2 shadow-sm shadow-blue-500/20 transition-all cursor-pointer">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Buat Kelas Baru</span>
                    </button>
                </div>
            </div>

            <!-- B. STATISTIC CARDS (4 Cards) -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mt-6">
                <!-- Card 1: Total Kelas Aktif -->
                <div class="bg-white rounded-2xl p-5 border border-slate-200 flex items-center gap-4 shadow-sm hover:border-slate-300 transition-all">
                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                    <div class="flex flex-col justify-center">
                        <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Total Kelas Aktif</span>
                        <div class="flex items-baseline gap-1 mt-1">
                            <span class="text-2xl font-extrabold text-slate-900 leading-none">6</span>
                            <span class="text-xs font-medium text-slate-500">Rombel</span>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Total Siswa Terdaftar -->
                <div class="bg-white rounded-2xl p-5 border border-slate-200 flex items-center gap-4 shadow-sm hover:border-slate-300 transition-all">
                    <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <div class="flex flex-col justify-center">
                        <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Total Siswa Terdaftar</span>
                        <div class="flex items-baseline gap-1 mt-1">
                            <span class="text-2xl font-extrabold text-slate-900 leading-none">214</span>
                            <span class="text-xs font-medium text-slate-500">Siswa</span>
                        </div>
                    </div>
                </div>

                <!-- Card 3: Perlu Diperiksa -->
                <div class="bg-white rounded-2xl p-5 border border-slate-200 flex items-center gap-4 shadow-sm hover:border-slate-300 transition-all">
                    <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                        </svg>
                    </div>
                    <div class="flex flex-col justify-center">
                        <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Perlu Diperiksa</span>
                        <div class="flex items-baseline gap-1 mt-1">
                            <span class="text-2xl font-extrabold text-amber-600 leading-none">18</span>
                            <span class="text-xs font-medium text-slate-500">Tugas Siswa</span>
                        </div>
                    </div>
                </div>

                <!-- Card 4: Jadwal Terdekat -->
                <div class="bg-white rounded-2xl p-5 border border-slate-200 flex items-center gap-4 shadow-sm hover:border-slate-300 transition-all">
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="flex flex-col justify-center">
                        <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Jadwal Terdekat</span>
                        <div class="flex items-baseline gap-1.5 mt-1">
                            <span class="text-lg font-extrabold text-slate-900 leading-none">X RPL 1</span>
                            <span class="text-xs font-semibold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-100">08:00 WIB</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- C. FILTER & TABS BAR -->
            <div class="flex flex-col md:flex-row items-center justify-between gap-4 mt-8 mb-6">
                <!-- Left Tabs -->
                <div class="flex items-center gap-1.5 bg-slate-100/80 p-1 rounded-2xl border border-slate-200/60 text-xs font-semibold shrink-0">
                    <button class="bg-blue-600 text-white px-3.5 py-2 rounded-xl shadow-xs transition-all cursor-pointer">
                        Semua Kelas (6)
                    </button>
                    <button class="text-slate-600 hover:text-slate-900 px-3.5 py-2 rounded-xl hover:bg-white/60 transition-colors cursor-pointer">
                        Jadwal Hari Ini (2)
                    </button>
                    <button class="text-slate-600 hover:text-slate-900 px-3.5 py-2 rounded-xl hover:bg-white/60 transition-colors cursor-pointer">
                        Kelas Aktif
                    </button>
                    <button class="text-slate-600 hover:text-slate-900 px-3.5 py-2 rounded-xl hover:bg-white/60 transition-colors cursor-pointer">
                        Arsip
                    </button>
                </div>

                <!-- Right Filters & Mini Search -->
                <div class="flex flex-wrap items-center gap-3 w-full md:w-auto">
                    <!-- Search Classes Input -->
                    <div class="relative flex-1 md:w-56">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </span>
                        <input type="text" placeholder="Filter nama kelas..." class="w-full bg-white border border-slate-200 rounded-xl py-2 pl-9 pr-3 text-xs focus:ring-2 focus:ring-blue-600 outline-none placeholder:text-slate-400 transition-all font-medium text-slate-700">
                    </div>

                    <!-- Dropdown: Tingkat -->
                    <select class="bg-white border border-slate-200 rounded-xl py-2 px-3 text-xs text-slate-700 font-medium focus:ring-2 focus:ring-blue-600 outline-none cursor-pointer">
                        <option>Semua Tingkat</option>
                        <option>Kelas X (Sepuluh)</option>
                        <option>Kelas XI (Sebelas)</option>
                        <option>Kelas XII (Duabelas)</option>
                    </select>

                    <!-- Dropdown: Mapel -->
                    <select class="bg-white border border-slate-200 rounded-xl py-2 px-3 text-xs text-slate-700 font-medium focus:ring-2 focus:ring-blue-600 outline-none cursor-pointer">
                        <option>Semua Mapel</option>
                        <option>Pemrograman Web</option>
                        <option>Basis Data Relasional</option>
                        <option>Pemrograman Berorientasi Objek</option>
                    </select>
                </div>
            </div>

            <!-- D. CLASS CARDS GRID (Core Content) -->
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

                <!-- SAMPLE CARD 1: Pemrograman Web (X RPL 1) -->
                <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden flex flex-col hover:border-blue-300 hover:shadow-md transition-all">
                    <!-- Top Status Banner -->
                    <div class="bg-emerald-50 px-5 py-2.5 flex justify-between items-center text-xs border-b border-emerald-100">
                        <span class="inline-flex items-center gap-1.5 font-bold text-emerald-700">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            Sedang Berlangsung
                        </span>
                        <span class="text-emerald-700/80 font-medium text-[11px]">Lab Software 2</span>
                    </div>

                    <!-- Card Body -->
                    <div class="p-6 flex flex-col flex-1">
                        <!-- Class Tag & Code -->
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="px-2.5 py-1 rounded-lg text-xs font-extrabold bg-blue-50 text-blue-700 border border-blue-100">
                                X RPL 1
                            </span>
                            <span class="text-[11px] font-mono text-slate-400 font-semibold">WEB-X-RPL-1</span>
                        </div>

                        <!-- Class Subject Title -->
                        <h3 class="text-lg font-bold text-slate-900 group-hover:text-blue-600 leading-snug line-clamp-2">
                            Pemrograman Web & Perangkat Bergerak
                        </h3>
                        <p class="text-xs text-slate-500 mt-1 line-clamp-2">
                            Dasar frontend HTML5, modern CSS3 (Tailwind CSS), JavaScript modern, dan integrasi API dasar.
                        </p>

                        <!-- Key Metrics & Info -->
                        <div class="grid grid-cols-3 gap-2 py-4 my-4 border-y border-slate-100 text-center">
                            <div>
                                <span class="text-[10px] uppercase font-bold text-slate-400 block">Siswa</span>
                                <span class="text-sm font-bold text-slate-800 mt-0.5 block">36</span>
                            </div>
                            <div class="border-x border-slate-100">
                                <span class="text-[10px] uppercase font-bold text-slate-400 block">Modul</span>
                                <span class="text-sm font-bold text-slate-800 mt-0.5 block">12 Bab</span>
                            </div>
                            <div>
                                <span class="text-[10px] uppercase font-bold text-slate-400 block">Tugas</span>
                                <span class="text-sm font-bold text-amber-600 mt-0.5 block">4 Aktif</span>
                            </div>
                        </div>

                        <!-- Progress Bar & Completion -->
                        <div>
                            <div class="flex justify-between items-center text-xs font-semibold mb-1.5">
                                <span class="text-slate-600">Progres Pembelajaran</span>
                                <span class="text-blue-600">68%</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                                <div class="bg-blue-600 h-2 rounded-full" style="width: 68%"></div>
                            </div>
                        </div>

                        <!-- Bottom Footer Actions -->
                        <div class="mt-6 pt-4 border-t border-slate-100 grid grid-cols-2 gap-3 w-full">
                            <a href="#" class="w-full py-2.5 px-3 bg-slate-50 hover:bg-blue-50 text-slate-700 hover:text-blue-700 font-semibold text-xs rounded-xl border border-slate-200 hover:border-blue-200 transition-colors text-center flex items-center justify-center">
                                Kelola Nilai & Absen
                            </a>
                            <a href="{{ route('teacher.active-session') }}" class="w-full py-2.5 px-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs rounded-xl shadow-xs transition-colors text-center flex items-center justify-center gap-1.5">
                                <span>Masuk Kelas</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- SAMPLE CARD 2: Basis Data Relasional (XI RPL 2) -->
                <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden flex flex-col hover:border-blue-300 hover:shadow-md transition-all">
                    <!-- Top Status Banner -->
                    <div class="bg-blue-50 px-5 py-2.5 flex justify-between items-center text-xs border-b border-blue-100">
                        <span class="inline-flex items-center gap-1.5 font-bold text-blue-700">
                            <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                            Jadwal Hari Ini: 10:15 WIB
                        </span>
                        <span class="text-blue-700/80 font-medium text-[11px]">Lab Komputer 3</span>
                    </div>

                    <!-- Card Body -->
                    <div class="p-6 flex flex-col flex-1">
                        <!-- Class Tag & Code -->
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="px-2.5 py-1 rounded-lg text-xs font-extrabold bg-blue-50 text-blue-700 border border-blue-100">
                                XI RPL 2
                            </span>
                            <span class="text-[11px] font-mono text-slate-400 font-semibold">BD-XI-RPL-2</span>
                        </div>

                        <!-- Class Subject Title -->
                        <h3 class="text-lg font-bold text-slate-900 group-hover:text-blue-600 leading-snug line-clamp-2">
                            Basis Data & Desain Relasional (SQL)
                        </h3>
                        <p class="text-xs text-slate-500 mt-1 line-clamp-2">
                            DDL, DML, normalisasi tabel 1NF-3NF, indexing query performa tinggi, dan perancangan ERD.
                        </p>

                        <!-- Key Metrics & Info -->
                        <div class="grid grid-cols-3 gap-2 py-4 my-4 border-y border-slate-100 text-center">
                            <div>
                                <span class="text-[10px] uppercase font-bold text-slate-400 block">Siswa</span>
                                <span class="text-sm font-bold text-slate-800 mt-0.5 block">35</span>
                            </div>
                            <div class="border-x border-slate-100">
                                <span class="text-[10px] uppercase font-bold text-slate-400 block">Modul</span>
                                <span class="text-sm font-bold text-slate-800 mt-0.5 block">10 Bab</span>
                            </div>
                            <div>
                                <span class="text-[10px] uppercase font-bold text-slate-400 block">Tugas</span>
                                <span class="text-sm font-bold text-slate-800 mt-0.5 block">2 Aktif</span>
                            </div>
                        </div>

                        <!-- Progress Bar & Completion -->
                        <div>
                            <div class="flex justify-between items-center text-xs font-semibold mb-1.5">
                                <span class="text-slate-600">Progres Pembelajaran</span>
                                <span class="text-blue-600">82%</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                                <div class="bg-blue-600 h-2 rounded-full" style="width: 82%"></div>
                            </div>
                        </div>

                        <!-- Bottom Footer Actions -->
                        <div class="mt-6 pt-4 border-t border-slate-100 grid grid-cols-2 gap-3 w-full">
                            <a href="#" class="w-full py-2.5 px-3 bg-slate-50 hover:bg-blue-50 text-slate-700 hover:text-blue-700 font-semibold text-xs rounded-xl border border-slate-200 hover:border-blue-200 transition-colors text-center flex items-center justify-center">
                                Kelola Nilai & Absen
                            </a>
                            <a href="{{ route('teacher.active-session') }}" class="w-full py-2.5 px-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs rounded-xl shadow-xs transition-colors text-center flex items-center justify-center gap-1.5">
                                <span>Masuk Kelas</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- SAMPLE CARD 3: Pemrograman Berorientasi Objek (XII RPL 1) -->
                <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden flex flex-col hover:border-blue-300 hover:shadow-md transition-all">
                    <!-- Top Status Banner -->
                    <div class="bg-slate-100 px-5 py-2.5 flex justify-between items-center text-xs border-b border-slate-200/80">
                        <span class="inline-flex items-center gap-1.5 font-bold text-slate-600">
                            <span class="w-2 h-2 rounded-full bg-slate-400"></span>
                            Jadwal Besok: Kamis, 07:15 WIB
                        </span>
                        <span class="text-slate-500 font-medium text-[11px]">Lab Hardware & IoT</span>
                    </div>

                    <!-- Card Body -->
                    <div class="p-6 flex flex-col flex-1">
                        <!-- Class Tag & Code -->
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="px-2.5 py-1 rounded-lg text-xs font-extrabold bg-blue-50 text-blue-700 border border-blue-100">
                                XII RPL 1
                            </span>
                            <span class="text-[11px] font-mono text-slate-400 font-semibold">PBO-XII-RPL-1</span>
                        </div>

                        <!-- Class Subject Title -->
                        <h3 class="text-lg font-bold text-slate-900 group-hover:text-blue-600 leading-snug line-clamp-2">
                            Pemrograman Berorientasi Objek (OOP & Java)
                        </h3>
                        <p class="text-xs text-slate-500 mt-1 line-clamp-2">
                            Konsep Class, Inheritance, Polymorphism, Abstraction, serta implementasi Design Patterns & Clean Code.
                        </p>

                        <!-- Key Metrics & Info -->
                        <div class="grid grid-cols-3 gap-2 py-4 my-4 border-y border-slate-100 text-center">
                            <div>
                                <span class="text-[10px] uppercase font-bold text-slate-400 block">Siswa</span>
                                <span class="text-sm font-bold text-slate-800 mt-0.5 block">36</span>
                            </div>
                            <div class="border-x border-slate-100">
                                <span class="text-[10px] uppercase font-bold text-slate-400 block">Modul</span>
                                <span class="text-sm font-bold text-slate-800 mt-0.5 block">14 Bab</span>
                            </div>
                            <div>
                                <span class="text-[10px] uppercase font-bold text-slate-400 block">Tugas</span>
                                <span class="text-sm font-bold text-slate-800 mt-0.5 block">1 Aktif</span>
                            </div>
                        </div>

                        <!-- Progress Bar & Completion -->
                        <div>
                            <div class="flex justify-between items-center text-xs font-semibold mb-1.5">
                                <span class="text-slate-600">Progres Pembelajaran</span>
                                <span class="text-blue-600">54%</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                                <div class="bg-blue-600 h-2 rounded-full" style="width: 54%"></div>
                            </div>
                        </div>

                        <!-- Bottom Footer Actions -->
                        <div class="mt-6 pt-4 border-t border-slate-100 grid grid-cols-2 gap-3 w-full">
                            <a href="#" class="w-full py-2.5 px-3 bg-slate-50 hover:bg-blue-50 text-slate-700 hover:text-blue-700 font-semibold text-xs rounded-xl border border-slate-200 hover:border-blue-200 transition-colors text-center flex items-center justify-center">
                                Kelola Nilai & Absen
                            </a>
                            <a href="{{ route('teacher.active-session') }}" class="w-full py-2.5 px-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs rounded-xl shadow-xs transition-colors text-center flex items-center justify-center gap-1.5">
                                <span>Masuk Kelas</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

            </div>

        </main>
    </div>

</body>
</html>
