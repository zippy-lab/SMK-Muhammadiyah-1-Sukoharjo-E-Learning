<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Portal Belajar' }} - SMK Mutuharjo Learning</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('partials.animations')
    @livewireStyles
</head>
<body class="h-full text-slate-800 antialiased font-sans" x-data="{ sidebarOpen: false }">
    <div class="min-h-full flex flex-col lg:flex-row">
        <!-- Mobile Sidebar Backdrop -->
        <div x-show="sidebarOpen"
             x-transition:enter="transition-opacity ease-linear duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-linear duration-300"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="sidebarOpen = false"
             class="fixed inset-0 bg-slate-900/80 z-40 lg:hidden" style="display: none;"></div>

        <!-- Sidebar Navigation -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
               class="fixed lg:static inset-y-0 left-0 z-50 w-72 bg-slate-900 border-r border-slate-800 text-slate-200 flex flex-col shrink-0 transition-transform duration-300 ease-in-out">
            <!-- School Brand / Header -->
            <div class="px-6 py-5 border-b border-slate-800/80 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-slate-800 border border-slate-700 flex items-center justify-center text-teal-400 font-bold shadow-inner">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-sm font-bold tracking-tight text-white leading-tight">SMK Mutuharjo</h1>
                        <p class="text-[11px] text-teal-400 font-medium">SMK Mutuharjo Learning</p>
                    </div>
                </div>

                <!-- Close button on Mobile -->
                <button type="button" @click="sidebarOpen = false" class="lg:hidden p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Role Indicator & User Badge -->
            <div class="px-6 py-4 border-b border-slate-800/60 bg-slate-950/40">
                <div class="text-xs text-slate-400 font-medium">Masuk Sebagai:</div>
                <div class="flex items-center justify-between mt-1">
                    <span class="inline-flex items-center rounded-md bg-teal-900/60 border border-teal-500/30 px-2.5 py-0.5 text-xs font-semibold text-teal-300">
                        {{ auth()->user()->roles->first()?->name ?? 'Pengguna' }}
                    </span>
                    <span class="text-[11px] text-slate-400 font-mono">{{ auth()->user()->username }}</span>
                </div>
            </div>

            <!-- Nav Links according to Role -->
            <nav class="flex-1 px-4 py-5 space-y-1.5 overflow-y-auto text-sm font-medium">
                <a href="{{ route('dashboard') }}"
                    class="flex items-center gap-3 px-3 py-2 rounded-lg text-slate-100 {{ request()->routeIs('dashboard') ? 'bg-slate-800/90 border border-slate-700/80 shadow-xs' : 'hover:bg-slate-800/50 text-slate-300' }} transition">
                    <svg class="w-5 h-5 text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span>Dashboard Utama</span>
                </a>

                @if (auth()->user()->hasRole([\App\Domain\Identity\Enums\RoleEnum::SUPER_ADMIN, \App\Domain\Identity\Enums\RoleEnum::SCHOOL_ADMIN]))
                    <div class="pt-4 pb-1 px-3 text-[11px] uppercase tracking-wider font-bold text-slate-500">Administrasi Sekolah</div>
                    
                    <a href="{{ route('admin.academic-periods') }}"
                        class="flex items-center gap-3 px-3 py-2 rounded-lg text-slate-300 hover:text-white {{ request()->routeIs('admin.academic-periods') ? 'bg-slate-800/90 text-white font-semibold' : 'hover:bg-slate-800/60' }} transition">
                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span>Tahun Ajaran & Semester</span>
                    </a>

                    <a href="{{ route('admin.school-profile') }}"
                        class="flex items-center gap-3 px-3 py-2 rounded-lg text-slate-300 hover:text-white {{ request()->routeIs('admin.school-profile') ? 'bg-slate-800/90 text-white font-semibold' : 'hover:bg-slate-800/60' }} transition">
                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        <span>Profil & NPSN Sekolah</span>
                    </a>

                    <a href="{{ route('admin.parent-links') }}"
                        class="flex items-center gap-3 px-3 py-2 rounded-lg text-slate-300 hover:text-white {{ request()->routeIs('admin.parent-links') ? 'bg-slate-800/90 text-white font-semibold' : 'hover:bg-slate-800/60' }} transition">
                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                        <span>Verifikasi Relasi Wali</span>
                    </a>

                    <a href="{{ route('admin.audit-logs') }}"
                        class="flex items-center gap-3 px-3 py-2 rounded-lg text-slate-300 hover:text-white {{ request()->routeIs('admin.audit-logs') ? 'bg-slate-800/90 text-white font-semibold' : 'hover:bg-slate-800/60' }} transition">
                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span>Log Audit Aktivitas</span>
                    </a>
                @endif

                @if (auth()->user()->hasRole([\App\Domain\Identity\Enums\RoleEnum::TEACHER, \App\Domain\Identity\Enums\RoleEnum::HOMEROOM_TEACHER]))
                    <div class="pt-4 pb-1 px-3 text-[11px] uppercase tracking-wider font-bold text-slate-500">Aktivitas Mengajar</div>
                    <div class="px-3 py-2 text-xs text-slate-400 flex items-center justify-between">
                        <span>Materi Pembelajaran</span>
                        <span class="text-[10px] font-semibold bg-slate-800 text-slate-400 px-1.5 py-0.5 rounded">Segera Hadir</span>
                    </div>
                    <div class="px-3 py-2 text-xs text-slate-400 flex items-center justify-between">
                        <span>Penilaian & Tugas</span>
                        <span class="text-[10px] font-semibold bg-slate-800 text-slate-400 px-1.5 py-0.5 rounded">Segera Hadir</span>
                    </div>
                @endif

                @if (auth()->user()->hasRole(\App\Domain\Identity\Enums\RoleEnum::STUDENT))
                    <div class="pt-4 pb-1 px-3 text-[11px] uppercase tracking-wider font-bold text-slate-500">Aktivitas Belajar</div>
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-slate-300 hover:text-white hover:bg-slate-800/60 transition">
                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                        <span>Mata Pelajaran Saya</span>
                    </a>
                @endif

                @if (auth()->user()->hasRole(\App\Domain\Identity\Enums\RoleEnum::PARENT))
                    <div class="pt-4 pb-1 px-3 text-[11px] uppercase tracking-wider font-bold text-slate-500">Menu Orang Tua</div>
                    <a href="{{ route('parent.link-student') }}"
                        class="flex items-center gap-3 px-3 py-2 rounded-lg text-slate-300 hover:text-white {{ request()->routeIs('parent.link-student') ? 'bg-slate-800/90 text-white font-semibold' : 'hover:bg-slate-800/60' }} transition">
                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                        <span>Kelola Keterhubungan Anak</span>
                    </a>
                @endif
            </nav>

            <!-- Bottom User & Logout -->
            <div class="p-4 border-t border-slate-800 bg-slate-950/30">
                <div class="flex items-center justify-between">
                    <div class="truncate pr-2">
                        <div class="text-xs font-semibold text-white truncate">{{ auth()->user()->name }}</div>
                        <div class="text-[11px] text-slate-400 truncate">{{ auth()->user()->email ?? auth()->user()->username }}</div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" title="Keluar dari sesi akun"
                            class="p-2 rounded-lg text-slate-400 hover:text-rose-400 hover:bg-slate-800/80 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Body Content Area -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Topbar Header -->
            <header class="bg-white border-b border-slate-200 px-4 sm:px-6 py-3.5 flex items-center justify-between shadow-xs">
                <div class="flex items-center gap-3">
                    <!-- Mobile Hamburger -->
                    <button type="button" @click="sidebarOpen = true"
                        class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100 focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>

                    <div>
                        <h2 class="text-base sm:text-lg font-bold text-slate-900 leading-tight">
                            {{ $header ?? 'Dashboard' }}
                        </h2>
                        @php
                            $sem = \App\Domain\Academic\Models\Semester::current();
                            $yr = \App\Domain\Academic\Models\AcademicYear::current();
                        @endphp
                        <p class="text-xs text-slate-500 font-medium">
                            @if ($sem && $yr)
                                Tahun Ajaran {{ $yr->name }} • Semester {{ $sem->name }} ({{ $sem->starts_on->format('d/m/Y') }} - {{ $sem->ends_on->format('d/m/Y') }})
                            @else
                                SMK Mutuharjo Learning
                            @endif
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <div class="text-right hidden sm:block">
                        <div class="text-xs font-semibold text-slate-700">{{ now()->setTimezone('Asia/Jakarta')->translatedFormat('l, d F Y') }}</div>
                        <div class="text-[11px] text-slate-500 font-mono">{{ now()->setTimezone('Asia/Jakarta')->format('H:i:s') }} WIB</div>
                    </div>

                    <div class="h-8 w-px bg-slate-200 hidden sm:block"></div>

                    <div class="w-8 h-8 rounded-full bg-slate-900 text-white flex items-center justify-center font-bold text-xs shadow-xs" title="{{ auth()->user()->name }}">
                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                    </div>
                </div>
            </header>

            <!-- Page Main Content Slot -->
            <main class="flex-1 p-4 sm:p-6 md:p-8 overflow-y-auto">
                @if (session('success'))
                    <div class="mb-6 rounded-lg bg-emerald-50 p-4 border border-emerald-200 text-sm text-emerald-800 flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>

    @livewireScripts
</body>
</html>
