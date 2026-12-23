<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pusat Operasi & Infrastruktur Sistem - SMK Mutuharjo</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    }
                }
            }
        }
    </script>
    @include('partials.animations')
</head>
<body class="h-screen w-full flex bg-slate-50 overflow-hidden font-sans text-slate-800 antialiased text-xs">

    <!-- 1. LEFT SIDEBAR (IT Operations) -->
    <aside class="w-64 bg-white border-r border-slate-200 flex flex-col flex-shrink-0 h-full overflow-y-auto select-none text-sm">
        
        <!-- Brand Header: Logo + SMK Mutuharjo & IT SYSTEM ADMIN -->
        <div class="p-6 border-b border-slate-100 flex-shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-blue-600 flex items-center justify-center text-white shadow-sm shadow-blue-500/20 shrink-0">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 3L1 9l11 6l9-4.91V17h2V9L12 3z M5 13.18v4L12 21l7-3.82v-4L12 17L5 13.18z"/>
                    </svg>
                </div>
                <div class="flex flex-col min-w-0">
                    <span class="font-extrabold text-slate-900 leading-none truncate text-base">SMK Mutuharjo</span>
                    <span class="text-[10px] font-bold text-slate-400 tracking-wider mt-1 uppercase">IT System Admin</span>
                </div>
            </div>
        </div>

        <!-- Navigation Menu Sections -->
        <div class="flex-1 py-4 flex flex-col gap-4">
            
            <!-- SECTION 1: MONITORING SISTEM -->
            <div>
                <h4 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest px-6 mb-2">Monitoring Sistem</h4>
                <div class="px-3 flex flex-col gap-1">
                    <!-- Ringkasan Infrastruktur (Active Blue) -->
                    <a href="#" class="bg-blue-600 text-white rounded-xl px-4 py-2.5 flex items-center gap-3 font-semibold text-xs shadow-xs transition-all">
                        <svg class="w-4 h-4 text-white shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        <span>Ringkasan Infrastruktur</span>
                    </a>

                    <a href="#" class="text-slate-600 hover:bg-slate-50 hover:text-slate-900 rounded-xl px-4 py-2.5 flex items-center gap-3 font-medium text-xs transition-colors cursor-pointer">
                        <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01" />
                        </svg>
                        <span>Kesehatan Server & Database</span>
                    </a>

                    <a href="#" class="text-slate-600 hover:bg-slate-50 hover:text-slate-900 rounded-xl px-4 py-2.5 flex items-center gap-3 font-medium text-xs transition-colors cursor-pointer">
                        <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                        <span>Metrik Jaringan & API</span>
                    </a>
                </div>
            </div>

            <!-- SECTION 2: MANAJEMEN AKSES -->
            <div>
                <h4 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest px-6 mb-2">Manajemen Akses</h4>
                <div class="px-3 flex flex-col gap-1">
                    <a href="#" class="text-slate-600 hover:bg-slate-50 hover:text-slate-900 rounded-xl px-4 py-2.5 flex items-center gap-3 font-medium text-xs transition-colors cursor-pointer">
                        <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        <span>Master Hak Akses (RBAC)</span>
                    </a>

                    <a href="#" class="text-slate-600 hover:bg-slate-50 hover:text-slate-900 rounded-xl px-4 py-2.5 flex items-center gap-3 font-medium text-xs transition-colors cursor-pointer">
                        <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                        <span>Log Audit Pengguna</span>
                    </a>
                </div>
            </div>

            <!-- SECTION 3: INTEGRASI & BACKUP -->
            <div>
                <h4 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest px-6 mb-2">Integrasi & Backup</h4>
                <div class="px-3 flex flex-col gap-1">
                    <a href="#" class="text-slate-600 hover:bg-slate-50 hover:text-slate-900 rounded-xl px-4 py-2.5 flex items-center gap-3 font-medium text-xs transition-colors cursor-pointer">
                        <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                        </svg>
                        <span>Gateway Dapodik Lokal</span>
                    </a>

                    <a href="#" class="text-slate-600 hover:bg-slate-50 hover:text-slate-900 rounded-xl px-4 py-2.5 flex items-center gap-3 font-medium text-xs transition-colors cursor-pointer">
                        <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4" />
                        </svg>
                        <span>Backup & Pemulihan (DR)</span>
                    </a>
                </div>
            </div>

            <!-- SECTION 4: PENGATURAN -->
            <div>
                <h4 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest px-6 mb-2">Pengaturan</h4>
                <div class="px-3 flex flex-col gap-1">
                    <a href="#" class="text-slate-600 hover:bg-slate-50 hover:text-slate-900 rounded-xl px-4 py-2.5 flex items-center gap-3 font-medium text-xs transition-colors cursor-pointer">
                        <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>Konfigurasi Sistem Inti</span>
                    </a>

                    <div class="h-[1px] bg-slate-100 my-1"></div>

                    <a href="{{ route('home') }}" class="text-slate-600 hover:bg-slate-50 hover:text-slate-900 rounded-xl px-4 py-2.5 flex items-center gap-3 font-medium text-xs transition-colors cursor-pointer">
                        <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span>Kembali ke Beranda</span>
                    </a>
                </div>
            </div>

        </div>

        <!-- Bottom Widget: System Health Telemetry (CPU, RAM, Cache) -->
        <div class="p-4 mt-auto border-t border-slate-100 flex-shrink-0 bg-slate-50/70">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Health Telemetry</span>
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
            </div>
            <div class="space-y-1.5 font-mono text-[10px]">
                <div class="flex items-center justify-between">
                    <span class="text-slate-500">CPU Usage</span>
                    <span class="text-blue-700 font-bold">24.2% (16 Cores)</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-slate-500">RAM Allocated</span>
                    <span class="text-emerald-700 font-bold">18.4 / 64 GB</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-slate-500">Redis Cache Hit</span>
                    <span class="text-emerald-700 font-bold">99.4% (0.6ms)</span>
                </div>
            </div>
        </div>
    </aside>

    <!-- 2. MAIN CONTENT AREA -->
    <div class="flex-1 flex flex-col h-full overflow-hidden">
        
        <!-- TOP NAVBAR -->
        <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-6 flex-shrink-0 sticky top-0 z-20">
            <!-- Left: Global Search for Infrastructure & Logs -->
            <div class="flex items-center gap-4">
                <div class="relative w-80 lg:w-96">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </span>
                    <input type="text" placeholder="Cari modul layanan, IP klien, log audit, atau endpoint..." class="w-full bg-slate-50 border border-slate-200 rounded-full py-1.5 pl-8 pr-3 text-xs focus:ring-2 focus:ring-blue-600 outline-none placeholder:text-slate-400 transition-all font-mono">
                </div>
            </div>

            <!-- Middle Badges: Infrastruktur 99.98% & Environment Server Utama -->
            <div class="hidden md:flex items-center gap-2">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    Infrastruktur: 99.98% Normal
                </span>
                <span class="px-2.5 py-1 rounded-full text-[11px] font-mono font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                    Environment: Server Utama (Production)
                </span>
            </div>

            <!-- Right: "Darurat" Button, Notifications, Super Admin Profile -->
            <div class="flex items-center gap-4">
                <!-- Darurat Button -->
                <button class="px-3 py-1.5 rounded-xl border border-rose-300 bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold text-xs flex items-center gap-1.5 transition-colors cursor-pointer shadow-xs">
                    <svg class="w-3.5 h-3.5 text-rose-600 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <span>Prosedur Darurat</span>
                </button>

                <!-- Notifications -->
                <button class="relative p-1.5 text-slate-400 hover:text-slate-700 hover:bg-slate-50 rounded-full transition-colors cursor-pointer" title="Log Insiden">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                    <span class="absolute top-1 right-1 w-1.5 h-1.5 bg-rose-500 rounded-full ring-2 ring-white"></span>
                </button>

                <!-- Super Admin Profile Icon -->
                <div class="flex items-center gap-2.5 border-l border-slate-200 pl-4 cursor-pointer group">
                    <div class="w-8 h-8 rounded-full bg-slate-900 text-white font-bold flex items-center justify-center text-xs shadow-xs font-mono">
                        SA
                    </div>
                    <div class="hidden lg:flex flex-col">
                        <span class="text-xs font-bold text-slate-800 group-hover:text-blue-600 transition-colors">Super Admin IT Ops</span>
                        <span class="text-[9px] text-slate-400 font-mono">sysadmin@smkmutuharjo.sch.id</span>
                    </div>
                </div>
            </div>
        </header>

        <!-- 3. MAIN CONTENT WRAPPER -->
        <main class="flex-1 overflow-y-auto p-6 bg-slate-50 flex flex-col gap-6">

            <!-- 4. HEADER & CRITICAL ACTIONS -->
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-1">
                <div>
                    <div class="flex items-center gap-2 mb-1">
                        <h1 class="text-xl lg:text-2xl font-extrabold text-slate-900 tracking-tight">Pusat Operasi & Infrastruktur Sistem</h1>
                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            Status: Optimal
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 max-w-3xl">
                        Pengawasan telemetri performa server SMK Mutuharjo, database, dan lalu lintas API.
                    </p>
                </div>

                <!-- Action Buttons: Jalankan Auto-Backup, Laporan Sistem, Manajemen Layanan -->
                <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                    <button class="px-3.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs flex items-center gap-1.5 shadow-xs transition-colors cursor-pointer">
                        <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        <span>Jalankan Auto-Backup</span>
                    </button>

                    <button class="px-3.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs flex items-center gap-1.5 shadow-xs transition-colors cursor-pointer">
                        <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>Laporan Sistem</span>
                    </button>

                    <button class="px-3.5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs flex items-center gap-1.5 shadow-sm shadow-blue-500/20 transition-all cursor-pointer">
                        <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>Manajemen Layanan</span>
                    </button>
                </div>
            </div>

            <!-- 5. INFRASTRUCTURE KPI CARDS (Row of 4: Single School Context) -->
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
                
                <!-- KPI 1: Total Pengguna Sistem -->
                <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm flex flex-col justify-between relative overflow-hidden group hover:border-slate-300 transition-all">
                    <div class="absolute -right-3 -bottom-3 text-slate-100 group-hover:text-blue-50 transition-colors pointer-events-none">
                        <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <div class="relative z-10">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Pengguna Sistem</span>
                            <span class="px-2 py-0.5 bg-blue-50 text-blue-700 text-[10px] font-bold rounded border border-blue-100">Akun Terdaftar</span>
                        </div>
                        <div class="mt-3 flex items-baseline gap-2">
                            <span class="text-2xl lg:text-3xl font-extrabold text-slate-900 leading-none">1.124</span>
                            <span class="text-xs font-semibold text-slate-500">Pengguna</span>
                        </div>
                        <div class="mt-2 text-[11px] text-slate-500 flex items-center gap-1.5 font-mono">
                            <span>1.042 Siswa</span>
                            <span>•</span>
                            <span>82 Guru & Staf</span>
                        </div>
                    </div>
                </div>

                <!-- KPI 2: Kesehatan Server Utama -->
                <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm flex flex-col justify-between relative overflow-hidden group hover:border-slate-300 transition-all">
                    <div class="absolute -right-3 -bottom-3 text-slate-100 group-hover:text-emerald-50 transition-colors pointer-events-none">
                        <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2" />
                        </svg>
                    </div>
                    <div class="relative z-10">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Kesehatan Server Utama</span>
                            <span class="px-2 py-0.5 bg-emerald-50 text-emerald-700 text-[10px] font-bold rounded border border-emerald-100">Optimal</span>
                        </div>
                        <div class="mt-3 flex items-baseline gap-2">
                            <span class="text-2xl lg:text-3xl font-extrabold text-slate-900 leading-none">99.98%</span>
                            <span class="text-xs font-semibold text-emerald-600 font-mono">38ms Uptime</span>
                        </div>
                        <div class="mt-2 text-[11px] text-slate-500 font-mono">
                            Local Dedicated Server Baremetal
                        </div>
                    </div>
                </div>

                <!-- KPI 3: Status API Dapodik -->
                <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm flex flex-col justify-between relative overflow-hidden group hover:border-slate-300 transition-all">
                    <div class="absolute -right-3 -bottom-3 text-slate-100 group-hover:text-indigo-50 transition-colors pointer-events-none">
                        <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                        </svg>
                    </div>
                    <div class="relative z-10">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Status API Dapodik</span>
                            <span class="px-2 py-0.5 bg-emerald-50 text-emerald-700 text-[10px] font-bold rounded border border-emerald-100">Terhubung</span>
                        </div>
                        <div class="mt-3 flex items-baseline gap-2">
                            <span class="text-2xl lg:text-3xl font-extrabold text-slate-900 leading-none">Sinkron</span>
                            <span class="text-xs font-semibold text-indigo-700 font-mono">10m Lalu</span>
                        </div>
                        <div class="mt-2 text-[11px] text-slate-500 font-mono">
                            Sinkronisasi Otomatis Tiap 1 Jam
                        </div>
                    </div>
                </div>

                <!-- KPI 4: Keamanan & Firewall -->
                <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm flex flex-col justify-between relative overflow-hidden group hover:border-slate-300 transition-all">
                    <div class="absolute -right-3 -bottom-3 text-slate-100 group-hover:text-purple-50 transition-colors pointer-events-none">
                        <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <div class="relative z-10">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Keamanan & Firewall</span>
                            <span class="px-2 py-0.5 bg-purple-50 text-purple-700 text-[10px] font-bold rounded border border-purple-100">WAF Aktif</span>
                        </div>
                        <div class="mt-3 flex items-baseline gap-2">
                            <span class="text-2xl lg:text-3xl font-extrabold text-slate-900 leading-none font-mono">12.4K</span>
                            <span class="text-xs font-semibold text-slate-500">Req / Jam</span>
                        </div>
                        <div class="mt-2 text-[11px] text-slate-500 font-mono">
                            Memblokir 8 anomali ancaman
                        </div>
                    </div>
                </div>

            </div>

            <!-- 6. MAIN ASYMMETRICAL GRID (2 Cols Left vs 1 Col Right) -->
            <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

                <!-- 7. LEFT COLUMN (xl:col-span-2, flex flex-col gap-6) -->
                <div class="xl:col-span-2 flex flex-col gap-6">

                    <!-- A. STATUS MODUL LAYANAN INTI (Replacing Tenant Table) -->
                    <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm flex flex-col">
                        <!-- Table Header Controls -->
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-100">
                            <div>
                                <h3 class="text-sm font-bold text-slate-900">Status Modul Layanan Aplikasi</h3>
                                <p class="text-[11px] text-slate-500 mt-0.5">Pemantauan beban mikro-layanan internal yang melayani operasional SMK Mutuharjo</p>
                            </div>

                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 text-[10px] font-mono font-bold border border-emerald-200 flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                    Auto Refresh: 30s
                                </span>
                            </div>
                        </div>

                        <!-- Data Table -->
                        <div class="overflow-x-auto mt-2">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="border-b border-slate-100 text-[10px] uppercase font-bold text-slate-400 tracking-wider">
                                        <th class="py-3 px-3">Nama Modul</th>
                                        <th class="py-3 px-3">Versi</th>
                                        <th class="py-3 px-3 text-center">Pengguna Aktif</th>
                                        <th class="py-3 px-3">Penggunaan Memori</th>
                                        <th class="py-3 px-3 text-center">Status</th>
                                        <th class="py-3 px-3 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 text-xs">
                                    <!-- Row 1: E-Learning (LMS) -->
                                    <tr class="hover:bg-slate-50/70 transition-colors">
                                        <td class="py-3 px-3">
                                            <div class="flex items-center gap-2.5">
                                                <div class="w-8 h-8 rounded-lg bg-blue-100 text-blue-700 font-bold flex items-center justify-center text-xs shrink-0 font-mono">
                                                    LMS
                                                </div>
                                                <div>
                                                    <div class="font-bold text-slate-900">E-Learning (LMS Portal)</div>
                                                    <div class="text-[10px] text-slate-400 font-mono">Port: 8000 • Nginx Reverse Proxy</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-3 px-3 font-mono text-[11px] text-slate-600">
                                            v2.4.1-stable
                                        </td>
                                        <td class="py-3 px-3 text-center font-mono">
                                            <span class="font-bold text-slate-800">418</span>
                                            <span class="text-[10px] text-slate-400 block">Siswa & Guru</span>
                                        </td>
                                        <td class="py-3 px-3 font-mono text-[11px]">
                                            <div class="flex items-center gap-2">
                                                <div class="w-16 bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                                    <div class="bg-blue-600 h-1.5 rounded-full" style="width: 44%"></div>
                                                </div>
                                                <span class="text-slate-600">1.8 GB / 4 GB</span>
                                            </div>
                                        </td>
                                        <td class="py-3 px-3 text-center">
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Online
                                            </span>
                                        </td>
                                        <td class="py-3 px-3 text-right">
                                            <button class="px-2 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-[10px] font-semibold transition-colors" title="Restart Service">
                                                Restart
                                            </button>
                                        </td>
                                    </tr>

                                    <!-- Row 2: Ujian Online (CBT) - Yellow Warning -->
                                    <tr class="hover:bg-slate-50/70 transition-colors bg-amber-50/30">
                                        <td class="py-3 px-3">
                                            <div class="flex items-center gap-2.5">
                                                <div class="w-8 h-8 rounded-lg bg-amber-100 text-amber-800 font-bold flex items-center justify-center text-xs shrink-0 font-mono">
                                                    CBT
                                                </div>
                                                <div>
                                                    <div class="font-bold text-slate-900">Ujian Online (CBT Engine)</div>
                                                    <div class="text-[10px] text-slate-400 font-mono">Port: 8080 • Node.js Socket Cluster</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-3 px-3 font-mono text-[11px] text-slate-600">
                                            v3.1.0-cbt
                                        </td>
                                        <td class="py-3 px-3 text-center font-mono">
                                            <span class="font-bold text-slate-800">240</span>
                                            <span class="text-[10px] text-slate-400 block">Sesi Ujian Aktif</span>
                                        </td>
                                        <td class="py-3 px-3 font-mono text-[11px]">
                                            <div class="flex items-center gap-2">
                                                <div class="w-16 bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                                    <div class="bg-amber-500 h-1.5 rounded-full" style="width: 86%"></div>
                                                </div>
                                                <span class="text-amber-700 font-bold">6.9 GB / 8 GB</span>
                                            </div>
                                        </td>
                                        <td class="py-3 px-3 text-center">
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                                <span>⚠</span> Memory High
                                            </span>
                                        </td>
                                        <td class="py-3 px-3 text-right">
                                            <button class="px-2 py-1 bg-amber-600 hover:bg-amber-700 text-white rounded-lg text-[10px] font-bold transition-colors" title="Scale Up Pods">
                                                Alokasi RAM
                                            </button>
                                        </td>
                                    </tr>

                                    <!-- Row 3: Presensi RFID Gateway -->
                                    <tr class="hover:bg-slate-50/70 transition-colors">
                                        <td class="py-3 px-3">
                                            <div class="flex items-center gap-2.5">
                                                <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 font-bold flex items-center justify-center text-xs shrink-0 font-mono">
                                                    RFID
                                                </div>
                                                <div>
                                                    <div class="font-bold text-slate-900">Presensi RFID Gateway</div>
                                                    <div class="text-[10px] text-slate-400 font-mono">Port: 9001 • TCP/MQTT Reader Sync</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-3 px-3 font-mono text-[11px] text-slate-600">
                                            v1.8.4
                                        </td>
                                        <td class="py-3 px-3 text-center font-mono">
                                            <span class="font-bold text-slate-800">4 Reader</span>
                                            <span class="text-[10px] text-slate-400 block">Gerbang Sekolah</span>
                                        </td>
                                        <td class="py-3 px-3 font-mono text-[11px]">
                                            <div class="flex items-center gap-2">
                                                <div class="w-16 bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                                    <div class="bg-emerald-500 h-1.5 rounded-full" style="width: 21%"></div>
                                                </div>
                                                <span class="text-slate-600">420 MB / 2 GB</span>
                                            </div>
                                        </td>
                                        <td class="py-3 px-3 text-center">
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Online
                                            </span>
                                        </td>
                                        <td class="py-3 px-3 text-right">
                                            <button class="px-2 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-[10px] font-semibold transition-colors">
                                                Log Reader
                                            </button>
                                        </td>
                                    </tr>

                                    <!-- Row 4: Administrasi & Keuangan -->
                                    <tr class="hover:bg-slate-50/70 transition-colors">
                                        <td class="py-3 px-3">
                                            <div class="flex items-center gap-2.5">
                                                <div class="w-8 h-8 rounded-lg bg-indigo-100 text-indigo-700 font-bold flex items-center justify-center text-xs shrink-0 font-mono">
                                                    ADM
                                                </div>
                                                <div>
                                                    <div class="font-bold text-slate-900">Administrasi & Keuangan (SIM-TU)</div>
                                                    <div class="text-[10px] text-slate-400 font-mono">Port: 8000/admin • Pembukuan SPP</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-3 px-3 font-mono text-[11px] text-slate-600">
                                            v2.2.0
                                        </td>
                                        <td class="py-3 px-3 text-center font-mono">
                                            <span class="font-bold text-slate-800">18</span>
                                            <span class="text-[10px] text-slate-400 block">Staf TU Aktif</span>
                                        </td>
                                        <td class="py-3 px-3 font-mono text-[11px]">
                                            <div class="flex items-center gap-2">
                                                <div class="w-16 bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                                    <div class="bg-indigo-600 h-1.5 rounded-full" style="width: 32%"></div>
                                                </div>
                                                <span class="text-slate-600">650 MB / 2 GB</span>
                                            </div>
                                        </td>
                                        <td class="py-3 px-3 text-center">
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Online
                                            </span>
                                        </td>
                                        <td class="py-3 px-3 text-right">
                                            <button class="px-2 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-[10px] font-semibold transition-colors">
                                                Restart
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- B. UTILISASI BEBAN SERVER (Server Load) -->
                    <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm">
                        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                            <div>
                                <h3 class="text-sm font-bold text-slate-900">Utilisasi Beban Server Fisik</h3>
                                <p class="text-[11px] text-slate-500 mt-0.5">Alokasi sumber daya pemrosesan server utama, engine database, dan storage dokumen</p>
                            </div>
                            <span class="text-[10px] font-mono text-slate-400">Host: srv-mutuharjo-01.lan</span>
                        </div>

                        <!-- 3 Blocks for Compute, Database, and Storage -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
                            <!-- Block 1: Compute (CPU & RAM Usage) -->
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-xs font-bold text-slate-800">Compute (CPU & RAM)</span>
                                    <span class="text-xs font-bold font-mono text-blue-600">28.7% Load</span>
                                </div>
                                <div class="w-full bg-slate-200 rounded-full h-2 overflow-hidden mb-2">
                                    <div class="bg-blue-600 h-2 rounded-full" style="width: 28.7%"></div>
                                </div>
                                <div class="flex items-center justify-between text-[11px] font-mono text-slate-500">
                                    <span>4 / 16 Core CPU</span>
                                    <span>18.4 / 64 GB RAM</span>
                                </div>
                            </div>

                            <!-- Block 2: Database Storage (PostgreSQL) -->
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-xs font-bold text-slate-800">Database Engine (MySQL/PG)</span>
                                    <span class="text-xs font-bold font-mono text-emerald-600">38.4% Terisi</span>
                                </div>
                                <div class="w-full bg-slate-200 rounded-full h-2 overflow-hidden mb-2">
                                    <div class="bg-emerald-500 h-2 rounded-full" style="width: 38.4%"></div>
                                </div>
                                <div class="flex items-center justify-between text-[11px] font-mono text-slate-500">
                                    <span>38.4 GB / 100 GB</span>
                                    <span>34 Tabel Relasional</span>
                                </div>
                            </div>

                            <!-- Block 3: Penyimpanan Berkas & Media -->
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-xs font-bold text-slate-800">Penyimpanan Berkas (S3/NVMe)</span>
                                    <span class="text-xs font-bold font-mono text-indigo-600">41.2% Terisi</span>
                                </div>
                                <div class="w-full bg-slate-200 rounded-full h-2 overflow-hidden mb-2">
                                    <div class="bg-indigo-600 h-2 rounded-full" style="width: 41.2%"></div>
                                </div>
                                <div class="flex items-center justify-between text-[11px] font-mono text-slate-500">
                                    <span>412 GB / 1 TB NVMe</span>
                                    <span>Tugas & Rapor PDF</span>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- 8. RIGHT COLUMN (xl:col-span-1, flex flex-col gap-6) -->
                <div class="xl:col-span-1 flex flex-col gap-6">

                    <!-- A. PUSAT PERINGATAN SISTEM (Alerts) -->
                    <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm flex flex-col gap-3">
                        <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                            <h3 class="text-sm font-bold text-slate-900">Pusat Peringatan Sistem</h3>
                            <span class="text-[10px] font-mono font-bold text-slate-400">3 Notifikasi</span>
                        </div>

                        <!-- Alert 1: Medium (Storage NVMe Partisi Backup 85%) -->
                        <div class="p-3.5 rounded-2xl bg-amber-50/70 border border-amber-200/90 flex flex-col gap-2">
                            <div class="flex items-center justify-between">
                                <span class="px-2 py-0.5 rounded text-[10px] font-extrabold bg-amber-100 text-amber-800 border border-amber-200">
                                    Medium • Kapasitas
                                </span>
                                <span class="text-[10px] text-slate-400 font-mono">20m lalu</span>
                            </div>
                            <div>
                                <h4 class="text-xs font-bold text-slate-900">Storage Partisi Backup Hampir Penuh (85%)</h4>
                                <p class="text-[11px] text-slate-600 mt-0.5">Arsip snapshot bulanan disarankan dipindahkan ke drive cold external.</p>
                            </div>
                            <div class="pt-1 flex items-center justify-end">
                                <button class="px-2.5 py-1 bg-amber-600 hover:bg-amber-700 text-white font-semibold text-[10px] rounded-lg transition-colors cursor-pointer">
                                    Bersihkan Snapshot Lama
                                </button>
                            </div>
                        </div>

                        <!-- Alert 2: Info (Backup Otomatis Selesai) -->
                        <div class="p-3.5 rounded-2xl bg-emerald-50/70 border border-emerald-200/90 flex flex-col gap-1.5">
                            <div class="flex items-center justify-between">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                    Info • Selesai
                                </span>
                                <span class="text-[10px] text-slate-400 font-mono">03:00 WIB</span>
                            </div>
                            <div>
                                <h4 class="text-xs font-bold text-slate-900">Backup Otomatis Harian Selesai</h4>
                                <p class="text-[11px] text-slate-600 mt-0.5">Database MySQL dan direktori storage terkompresi sukses ke folder cadangan.</p>
                            </div>
                        </div>

                        <!-- Alert 3: Info (Pembaruan Cache Redis) -->
                        <div class="p-3.5 rounded-2xl bg-blue-50/70 border border-blue-200/90 flex flex-col gap-1.5">
                            <div class="flex items-center justify-between">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-blue-100 text-blue-800 border border-blue-200">
                                    Info • Cache
                                </span>
                                <span class="text-[10px] text-slate-400 font-mono">07:00 WIB</span>
                            </div>
                            <div>
                                <h4 class="text-xs font-bold text-slate-900">Pembaruan Cache Redis Sesi Pagi</h4>
                                <p class="text-[11px] text-slate-600 mt-0.5">Pre-warm cache data siswa & jadwal pelajaran selesai sebelum bel masuk.</p>
                            </div>
                        </div>
                    </div>

                    <!-- B. PINTASAN KONTROL IT (Quick Actions) -->
                    <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm flex flex-col">
                        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                            <h3 class="text-sm font-bold text-slate-900">Pintasan Kontrol IT</h3>
                            <span class="text-[10px] font-bold text-blue-600 uppercase">Aksi Cepat</span>
                        </div>

                        <!-- 4 Operational Action Buttons -->
                        <div class="grid grid-cols-2 gap-2.5 mt-4">
                            <!-- Action 1: Bersihkan Cache -->
                            <button class="p-3 rounded-2xl border border-slate-200 bg-slate-50 hover:bg-blue-50 hover:border-blue-200 transition-all text-left group cursor-pointer">
                                <svg class="w-4 h-4 text-blue-600 mb-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                </svg>
                                <span class="text-xs font-bold text-slate-800 block group-hover:text-blue-700">Bersihkan Cache</span>
                                <span class="text-[10px] text-slate-400">Flush Redis & View</span>
                            </button>

                            <!-- Action 2: Sinkron Manual Dapodik -->
                            <button class="p-3 rounded-2xl border border-slate-200 bg-slate-50 hover:bg-emerald-50 hover:border-emerald-200 transition-all text-left group cursor-pointer">
                                <svg class="w-4 h-4 text-emerald-600 mb-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                                </svg>
                                <span class="text-xs font-bold text-slate-800 block group-hover:text-emerald-700">Sinkron Dapodik</span>
                                <span class="text-[10px] text-slate-400">Trigger API Tarik Data</span>
                            </button>

                            <!-- Action 3: Restart Layanan -->
                            <button class="p-3 rounded-2xl border border-slate-200 bg-slate-50 hover:bg-purple-50 hover:border-purple-200 transition-all text-left group cursor-pointer">
                                <svg class="w-4 h-4 text-purple-600 mb-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                </svg>
                                <span class="text-xs font-bold text-slate-800 block group-hover:text-purple-700">Restart Layanan</span>
                                <span class="text-[10px] text-slate-400">Web & Queue Worker</span>
                            </button>

                            <!-- Action 4: Mode Pemeliharaan -->
                            <button class="p-3 rounded-2xl border border-slate-200 bg-slate-50 hover:bg-amber-50 hover:border-amber-200 transition-all text-left group cursor-pointer">
                                <svg class="w-4 h-4 text-amber-600 mb-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                                <span class="text-xs font-bold text-slate-800 block group-hover:text-amber-700">Mode Servis</span>
                                <span class="text-[10px] text-slate-400">Kunci Akses Siswa</span>
                            </button>
                        </div>
                    </div>

                    <!-- C. LOG AUDIT KEAMANAN (Security Log) -->
                    <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm flex flex-col">
                        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                            <div>
                                <h3 class="text-sm font-bold text-slate-900">Log Audit Keamanan</h3>
                                <p class="text-[11px] text-slate-400 mt-0.5">Pelacakan login admin, blokir firewall, dan integritas database</p>
                            </div>
                            <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                        </div>

                        <!-- Vertical Timeline of IT Events -->
                        <div class="mt-4 relative pl-4 border-l-2 border-slate-200 space-y-3.5 font-mono text-[11px]">
                            <!-- Event 1: Admin Login -->
                            <div class="relative">
                                <div class="absolute -left-[23px] top-1 w-3 h-3 rounded-full bg-blue-600 ring-4 ring-white"></div>
                                <div class="font-bold text-slate-800 font-sans">Autentikasi Super Admin Sukses</div>
                                <p class="text-slate-500 font-sans text-[11px]">Login via IP 192.168.1.10 (Lab Komputer 1).</p>
                                <span class="text-[10px] text-slate-400">12m lalu • sysadmin</span>
                            </div>

                            <!-- Event 2: Firewall Blocked IP -->
                            <div class="relative">
                                <div class="absolute -left-[23px] top-1 w-3 h-3 rounded-full bg-rose-500 ring-4 ring-white"></div>
                                <div class="font-bold text-slate-800 font-sans">Firewall Memblokir IP Mencurigakan</div>
                                <p class="text-slate-500 font-sans text-[11px]">Percobaan akses port SSH 22 dari IP publik 103.245.38.12 diblokir otomatis.</p>
                                <span class="text-[10px] text-slate-400">1 jam lalu • WAF Engine</span>
                            </div>

                            <!-- Event 3: Database Backup Success -->
                            <div class="relative">
                                <div class="absolute -left-[23px] top-1 w-3 h-3 rounded-full bg-emerald-500 ring-4 ring-white"></div>
                                <div class="font-bold text-slate-800 font-sans">Cadangan Basis Data Tersimpan</div>
                                <p class="text-slate-500 font-sans text-[11px]">Backup MySQL berhasil di-dump (Ukuran: 384 MB).</p>
                                <span class="text-[10px] text-slate-400">03:00 WIB • Cron Scheduler</span>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

        </main>

    </div>

</body>
</html>
