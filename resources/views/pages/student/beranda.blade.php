<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Beranda Siswa - SMK Mutuharjo Learning</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    @include('partials.animations')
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
</head>
<body class="min-h-screen w-full bg-slate-50 font-sans text-slate-800 antialiased flex flex-col selection:bg-blue-600 selection:text-white">

    <!-- TOP NAVBAR -->
    <header class="h-16 sm:h-20 bg-white/95 backdrop-blur-sm border-b border-slate-200 px-4 sm:px-6 lg:px-10 flex items-center justify-between gap-3 sticky top-0 z-40">
        <!-- Left: Kembali ke Web Action -->
        <div class="flex items-center shrink-0">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 sm:gap-2 px-3 sm:px-3.5 py-2 text-xs font-semibold text-slate-600 hover:text-blue-600 bg-slate-100 hover:bg-blue-50 border border-slate-200 hover:border-blue-200 rounded-xl transition-all shadow-2xs" title="Kembali ke Beranda Depan">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span class="font-bold hidden sm:inline">Kembali ke Web</span>
            </a>
        </div>

        <!-- Middle Quick Info: Tanggal, Kelas, Jam -->
        <div class="hidden xl:flex items-center gap-2 text-xs font-semibold">
            <span id="navDateBadge" class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 border border-slate-200 flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-slate-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span id="navDateText">{{ now()->timezone('Asia/Jakarta')->translatedFormat('l, d F Y') }}</span>
            </span>
            @php
                $berandaSchedule = \App\Http\Controllers\StudentScheduleController::getForStudent(auth()->id());
            @endphp
            <span id="navMajorBadge" class="px-3 py-1 rounded-full bg-blue-50 text-blue-700 border border-blue-200">
                Kelas: {{ $berandaSchedule['class_name'] }}
            </span>
            <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center gap-1.5 font-sans tabular-nums">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                <span id="navClockText">--:-- WIB</span>
            </span>
        </div>

        <!-- Right: Notification Bell & Profile -->
        <div class="flex items-center gap-2.5 sm:gap-3">
            <!-- Notification Bell -->
            <div id="berandaNotifContainer" class="relative flex items-center">
                <button
                    type="button"
                    id="berandaNotifBtn"
                    onclick="toggleBerandaNotif()"
                    class="w-9 h-9 rounded-full flex items-center justify-center transition-colors focus:outline-none shrink-0 cursor-pointer relative border text-slate-600 bg-slate-50 border-slate-200/80 hover:text-blue-600 hover:bg-blue-50 hover:border-blue-200"
                    title="Notifikasi Admin Sekolah"
                    aria-label="Notifikasi Admin Sekolah"
                >
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                    <span id="berandaNotifBadge" class="hidden absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-rose-500 text-[10px] font-bold text-white flex items-center justify-center ring-2 ring-white">0</span>
                </button>

                <div id="berandaNotifDropdown" class="hidden absolute right-0 top-full mt-2.5 w-[calc(100vw-2rem)] sm:w-96 bg-white rounded-2xl shadow-2xl border border-slate-200/80 overflow-hidden z-50">
                    <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between bg-slate-50/70">
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-extrabold text-slate-900">Notifikasi Sekolah</span>
                            <span id="berandaNotifNewPill" class="hidden px-1.5 py-0.5 rounded-full bg-rose-100 text-rose-700 text-[10px] font-bold"></span>
                        </div>
                        <button
                            type="button"
                            id="berandaNotifMarkAllBtn"
                            onclick="window.SmkNotifications && window.SmkNotifications.markAllRead()"
                            class="hidden text-[11px] font-bold text-blue-600 hover:text-blue-700 cursor-pointer"
                        >
                            Tandai dibaca
                        </button>
                    </div>
                    <div id="berandaNotifList" class="max-h-[360px] overflow-y-auto p-2.5 space-y-2">
                        <div class="py-10 text-center text-xs text-slate-400">
                            Memuat notifikasi...
                        </div>
                    </div>
                </div>
            </div>

            @php
                $berandaAvatarGender = (Auth::check() && (
                    Auth::user()->gender === 'P' ||
                    optional(Auth::user()->studentProfile)->gender === 'P' ||
                    optional(Auth::user()->teacherProfile)->gender === 'P'
                )) ? 'cewe' : 'cowo';
                $berandaAvatarKey = Auth::check() ? ('smk_mutuharjo_avatar_v2_user_' . Auth::id()) : 'smk_mutuharjo_avatar_v2';
            @endphp
            <div id="berandaUserMenuContainer" class="relative flex items-center pl-2.5 sm:pl-3 border-l border-slate-200">
                <button type="button" id="berandaUserMenuBtn" onclick="toggleBerandaUserMenu()" class="flex items-center justify-center rounded-full p-0 hover:ring-2 hover:ring-blue-200 transition-all cursor-pointer select-none shrink-0" title="{{ Auth::check() ? Auth::user()->name : 'Siswa' }} • Menu Akun" aria-label="Menu Profil">
                    <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-full overflow-hidden bg-[#cbe5fd] shadow-xs border-2 border-white ring-1 ring-slate-200 transition shrink-0">
                        <div class="relative w-full h-full pointer-events-none select-none" style="{{ $berandaAvatarGender === 'cewe' ? 'transform: scale(1.95); transform-origin: 50% 0%;' : 'transform: scale(1.68); transform-origin: 50% 2%;' }}">
                            <img id="berandaNavBase" src="{{ $berandaAvatarGender === 'cewe' ? '/assets/avatars/cewe/base.png' : '/assets/avatars/cowo/base.png' }}" alt="Avatar" class="{{ $berandaAvatarGender === 'cewe' ? 'hidden' : 'relative z-10 w-full h-full object-contain' }}" />
                            <img id="berandaNavExpr" src="{{ $berandaAvatarGender === 'cewe' ? '/assets/avatars/cewe/ekspresi/ekspresi-siswi-senyum.png' : '/assets/avatars/cowo/ekspresi/ekspresi-senyum.png' }}" alt="" class="absolute {{ $berandaAvatarGender === 'cewe' ? 'z-30' : 'z-20' }} object-contain" style="{{ $berandaAvatarGender === 'cewe' ? 'width: 26.5%; left: 36.8%; top: 14.2%;' : 'width: 28%; left: 35.5%; top: 14%;' }}" />
                            <img id="berandaNavHair" src="{{ $berandaAvatarGender === 'cewe' ? '/assets/avatars/cewe/hijab/Figur dasar bersyal dengan bendera-4.png' : '/assets/avatars/cowo/rambut/rambut-belah-samping.png' }}" alt="" class="absolute {{ $berandaAvatarGender === 'cewe' ? 'z-20' : 'z-30' }} object-contain" style="{{ $berandaAvatarGender === 'cewe' ? 'width: 68%; left: 16.35%; top: 1%; max-width: none; height: auto;' : 'width: 52%; left: 24%; top: -12.5%;' }}" />
                            <img id="berandaNavGlasses" src="{{ $berandaAvatarGender === 'cewe' ? '/assets/avatars/cewe/kacamata/Bingkai kacamata oval rose gold transparan-1.png' : '/assets/avatars/cowo/kacamata/kacamata-bulat-hitam.png' }}" alt="" class="absolute z-40 object-contain hidden" style="{{ $berandaAvatarGender === 'cewe' ? 'width: 30.5%; left: 34.85%; top: 10.6%;' : 'width: 35%; left: 31.2%; top: 10.2%;' }}" />
                        </div>
                    </div>
                </button>

                <!-- Dropdown Menu (Landing Page Style) -->
                <div id="berandaUserDropdown" class="hidden absolute right-0 top-full mt-2 w-56 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-50">
                    <div class="px-4 py-2.5 border-b border-slate-100 mb-1 flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-full overflow-hidden bg-[#cbe5fd] ring-1 ring-slate-200 shrink-0">
                            <div class="relative w-full h-full pointer-events-none select-none" style="{{ $berandaAvatarGender === 'cewe' ? 'transform: scale(1.95); transform-origin: 50% 0%;' : 'transform: scale(1.68); transform-origin: 50% 2%;' }}">
                                <img src="{{ $berandaAvatarGender === 'cewe' ? '/assets/avatars/cewe/base.png' : '/assets/avatars/cowo/base.png' }}" alt="Avatar" class="{{ $berandaAvatarGender === 'cewe' ? 'hidden' : 'relative z-10 w-full h-full object-contain' }}" />
                                <img id="berandaDropdownExpr" src="{{ $berandaAvatarGender === 'cewe' ? '/assets/avatars/cewe/ekspresi/ekspresi-siswi-senyum.png' : '/assets/avatars/cowo/ekspresi/ekspresi-senyum.png' }}" alt="" class="absolute {{ $berandaAvatarGender === 'cewe' ? 'z-30' : 'z-20' }} object-contain" style="{{ $berandaAvatarGender === 'cewe' ? 'width: 26.5%; left: 36.8%; top: 14.2%;' : 'width: 28%; left: 35.5%; top: 14%;' }}" />
                                <img id="berandaDropdownHair" src="{{ $berandaAvatarGender === 'cewe' ? '/assets/avatars/cewe/hijab/Figur dasar bersyal dengan bendera-4.png' : '/assets/avatars/cowo/rambut/rambut-belah-samping.png' }}" alt="" class="absolute {{ $berandaAvatarGender === 'cewe' ? 'z-20' : 'z-30' }} object-contain" style="{{ $berandaAvatarGender === 'cewe' ? 'width: 68%; left: 16.35%; top: 1%; max-width: none; height: auto;' : 'width: 52%; left: 24%; top: -12.5%;' }}" />
                                <img id="berandaDropdownGlasses" src="{{ $berandaAvatarGender === 'cewe' ? '/assets/avatars/cewe/kacamata/Bingkai kacamata oval rose gold transparan-1.png' : '/assets/avatars/cowo/kacamata/kacamata-bulat-hitam.png' }}" alt="" class="absolute z-40 object-contain hidden" style="{{ $berandaAvatarGender === 'cewe' ? 'width: 30.5%; left: 34.85%; top: 10.6%;' : 'width: 35%; left: 31.2%; top: 10.2%;' }}" />
                            </div>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-slate-900 truncate">{{ Auth::check() ? Auth::user()->name : 'Siswa' }}</p>
                            <p class="text-[10px] text-slate-400 truncate font-mono">{{ '@' . (Auth::check() ? (Auth::user()->username ?: 'siswa') : 'siswa') }}</p>
                        </div>
                    </div>

                    <a href="{{ route('profile') }}" class="flex items-center gap-3 px-4 py-2.5 text-xs font-semibold text-slate-700 hover:text-blue-600 hover:bg-blue-50/70 transition-colors">
                        <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <span>Profil Saya</span>
                    </a>

                    <a href="{{ route('siswa.beranda') }}" class="flex items-center gap-3 px-4 py-2.5 text-xs font-semibold text-slate-700 hover:text-blue-600 hover:bg-blue-50/70 transition-colors">
                        <svg class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                        </svg>
                        <div class="flex items-center gap-1.5">
                            <span>Dashboard Saya</span>
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        </div>
                    </a>

                    <div class="my-1 border-t border-slate-100"></div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left flex items-center gap-3 px-4 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50 transition-colors cursor-pointer">
                            <svg class="w-4 h-4 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <!-- MAIN CONTAINER -->
    <main class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-4">

        <!-- 1. SMART DYNAMIC HERO SECTION (Solidified Theme Engine) -->
        <section id="dynamicHero" class="w-full rounded-[2rem] sm:rounded-[3rem] p-5 sm:p-8 lg:p-12 mb-8 sm:mb-10 relative overflow-hidden flex flex-col lg:flex-row items-center justify-between gap-6 shadow-sm transition-all duration-500">
            
            <!-- DECORATION CONTAINER (Injected dynamically) -->
            <div id="heroDecorations" class="absolute inset-0 pointer-events-none overflow-hidden select-none">
                <!-- Dynamic background SVGs -->
            </div>

            <!-- Dynamic Text Content Container -->
            <div id="heroTextContainer" class="z-10 relative max-w-xl text-left">
                <!-- Badge Kategori -->
                <div id="heroBadge" class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold mb-3">
                    <span id="heroBadgeDot" class="w-2 h-2 rounded-full animate-pulse"></span>
                    <span id="heroBadgeText">Sesi Mapel Umum Sedang Aktif</span>
                </div>

                <!-- Title & Desc -->
                <h1 id="heroTitle" class="text-3xl md:text-4xl font-extrabold mb-4 z-10 relative tracking-tight">
                    Fokus & Eksplorasi 📚
                </h1>
                <p id="heroDesc" class="z-10 max-w-lg relative text-sm md:text-base leading-relaxed">
                    Kelas mata pelajaran umum sedang berlangsung. Mari pelajari wawasan baru hari ini dengan semangat.
                </p>

                <!-- Meta Status Chips -->
                <div class="mt-6 flex flex-wrap items-center gap-4 text-xs font-medium" id="heroMetaWrapper">
                    <span class="flex items-center gap-1.5" id="heroTimeMeta">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Jam Ke: 1 - 2 (07:30 - 09:00 WIB)
                    </span>
                    <span>•</span>
                    <span id="heroRoomMeta" class="flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                        Ruang Kelas Teori X
                    </span>
                </div>
            </div>

            <!-- Hero Action Card / Quick Widget -->
            <div id="heroSideCard" class="mt-6 md:mt-0 z-10 relative rounded-3xl p-6 border text-white flex flex-col gap-3.5 min-w-[280px] text-left shadow-lg">
                <div class="flex items-center justify-between text-xs font-semibold">
                    <span id="heroSideLabel" class="uppercase tracking-wider text-[10px]">Materi Aktif</span>
                    <span id="heroSideStatusBadge" class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold">Tatap Muka</span>
                </div>
                <div id="heroCardTopic" class="font-extrabold text-base leading-snug">
                    Matematika Terapan & Logika
                </div>
                <div class="text-[11px] flex items-center justify-between" id="heroCardTeacherWrapper">
                    <span id="heroCardTeacher">Pengampu: <strong>Dra. Sri Wahyuni, M.Pd</strong></span>
                </div>
                <a href="{{ route('siswa.kuis.mulai', ['kuis' => 'matematika-terapan']) }}" id="heroCardBtn" class="w-full mt-1 font-bold py-2.5 px-4 rounded-xl text-xs text-center transition-all shadow-sm flex items-center justify-center gap-1.5">
                    <span>Buka Ruang Belajar & Kuis</span>
                    <span>&rarr;</span>
                </a>
            </div>

        </section>


        <!-- 2. COURSE CARDS GRID (Sistem Buka-Tutup Otomatis Waktu: Khusus Hari Ini Saja) -->
        <section id="jadwal-kelas" class="w-full mb-4">
            <!-- Section Header -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
                <div>
                    <h2 class="text-xl font-extrabold text-slate-900">Jadwal Kelas Hari Ini</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Sistem gerbang otomatis membuka tautan ruang belajar sesuai jadwal jam pelajaran aktif hari ini.</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-xs font-bold text-slate-400">Jam Sistem:</span>
                    <span id="systemClockBadge" class="px-3 py-1 bg-white rounded-xl border border-slate-200 text-xs font-sans font-bold text-blue-600 shadow-2xs tabular-nums">
                        --:-- WIB
                    </span>
                </div>
            </div>

            <!-- Grid Wrapper: 3 Cards for TODAY's schedule (Chronological Order: Past -> Active -> Future) -->
            <div id="cardsGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                <!-- CARD 1 (Left Column) - PAST / COMPLETED (Jam ke-1: Selesai Tadi Pagi Hari Ini) -->
                <div class="bg-white rounded-[2rem] p-6 border border-slate-200 shadow-sm hover:shadow-md transition-all flex flex-col">
                    <!-- Badge: MATERI TERSEDIA -->
                    <div class="mb-4">
                        <span class="bg-blue-50 text-blue-600 text-[10px] font-extrabold px-3 py-1.5 rounded-full w-max flex items-center gap-1.5 border border-blue-100">
                            <svg class="w-3 h-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            MATERI TERSEDIA
                        </span>
                    </div>

                    <!-- Title & Time (Selesai tadi pagi hari ini) -->
                    <h3 class="text-xl font-bold text-slate-800 mb-1 leading-snug">Pendidikan Pancasila</h3>
                    <p class="text-sm font-semibold text-slate-500 mb-4 font-mono">06:30 - 07:15 WIB (Selesai)</p>
                    
                    <p class="text-xs text-slate-500 mb-4 line-clamp-2">
                        Pembelajaran nilai-nilai luhur Pancasila, konstitusi negara, dan implementasi norma sosial di lingkungan sekolah.
                    </p>

                    <!-- Teacher / Room Info -->
                    <div class="mt-auto pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 rounded-full bg-indigo-100 text-indigo-700 font-bold flex items-center justify-center text-[10px]">
                                SH
                            </div>
                            <span class="text-slate-600 font-medium">Siti Rahmawati, S.Pd</span>
                        </div>
                        <span class="text-[11px] font-semibold text-slate-400">Ruang Teori X-1</span>
                    </div>

                    <!-- Action: Review Materi & Tugas -->
                    <a href="{{ route('siswa.belajar', ['modul' => 'pendidikan-pancasila']) }}" class="w-full mt-4 bg-white border border-blue-200 text-blue-600 hover:bg-blue-50 font-bold py-3.5 rounded-xl transition-all shadow-xs cursor-pointer text-center block">
                        Review Materi & Tugas
                    </a>
                </div>


                <!-- CARD 2 (Middle Column) - PRESENT / ACTIVE (Jam ke-2 & 3: Sedang Berlangsung - Matches Hero Banner Context) -->
                <div id="cardActive" class="bg-white rounded-[2rem] p-6 border-2 border-blue-500 shadow-xl relative overflow-hidden flex flex-col transform hover:-translate-y-1 transition-all">
                    <!-- Subtle Glow Effect -->
                    <div class="absolute -top-12 -right-12 w-28 h-28 bg-blue-100 rounded-full blur-2xl pointer-events-none"></div>

                    <!-- Badge: KELAS DIBUKA -->
                    <div class="mb-4">
                        <span class="bg-emerald-100 border border-emerald-200 text-emerald-700 text-[10px] font-extrabold px-3 py-1.5 rounded-full flex items-center gap-2 w-max shadow-sm">
                            <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
                            KELAS DIBUKA
                        </span>
                    </div>

                    <!-- Title & Time -->
                    <h3 id="activeCardTitle" class="text-xl font-bold text-slate-900 mb-1 leading-snug">Matematika Terapan</h3>
                    <p class="text-sm font-bold text-blue-600 mb-4 font-mono">07:30 - 09:00 WIB</p>
                    
                    <p id="activeCardDesc" class="text-xs text-slate-500 mb-4 line-clamp-2">
                        Kalkulus diferensial, pemodelan vektor linier, dan logika matriks komputasi.
                    </p>

                    <!-- Teacher / Room Info -->
                    <div class="mt-auto pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                        <div class="flex items-center gap-2">
                            <div id="activeTeacherAvatar" class="w-7 h-7 rounded-full bg-blue-100 text-blue-700 font-bold flex items-center justify-center text-[10px]">
                                SW
                            </div>
                            <span id="activeTeacherName" class="text-slate-600 font-medium">Dra. Sri Wahyuni, M.Pd</span>
                        </div>
                        <span id="activeRoomName" class="text-[11px] font-semibold text-slate-400">Ruang Teori X-2</span>
                    </div>

                    <!-- Action: Masuk Ruang Belajar -->
                    <a id="activeCardBtn" href="{{ route('siswa.belajar', ['modul' => 'matematika-terapan']) }}" class="w-full mt-4 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 rounded-xl transition-all shadow-md flex items-center justify-center gap-2 cursor-pointer">
                        <span>Masuk Ruang Belajar</span>
                    </a>
                </div>


                <!-- CARD 3 (Right Column) - FUTURE / LOCKED (Jam ke-4: Akan Datang / Terkunci) -->
                <div class="bg-slate-50/80 rounded-[2rem] p-6 border border-slate-200 relative flex flex-col overflow-hidden">
                    <!-- Faint Lock SVG in Background / Top Right -->
                    <div class="absolute top-4 right-4 text-slate-200 pointer-events-none select-none">
                        <svg class="w-20 h-20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>

                    <!-- Badge: TERKUNCI -->
                    <div class="mb-4 relative z-10">
                        <span class="bg-slate-200 text-slate-500 text-[10px] font-extrabold px-3 py-1.5 rounded-full flex items-center gap-1.5 w-max">
                            <svg class="w-3 h-3 text-slate-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                            </svg>
                            TERKUNCI
                        </span>
                    </div>

                    <!-- Title & Time -->
                    <h3 id="lockedCardTitle" class="text-xl font-bold text-slate-400 mb-1 leading-snug relative z-10">Bahasa Inggris Kejuruan</h3>
                    <p class="text-sm font-semibold text-slate-400 mb-4 font-mono relative z-10">10:15 - 11:45 WIB</p>
                    
                    <p id="lockedCardDesc" class="text-xs text-slate-400 mb-4 line-clamp-2 relative z-10">
                        Penyusunan Technical Documentation, CV Profesional, dan Simulasi Interview Kerja.
                    </p>

                    <!-- Teacher / Room Info -->
                    <div class="mt-auto pt-4 border-t border-slate-100 flex items-center justify-between text-xs relative z-10">
                        <div class="flex items-center gap-2">
                            <div id="lockedTeacherAvatar" class="w-7 h-7 rounded-full bg-slate-200 text-slate-400 font-bold flex items-center justify-center text-[10px]">
                                IP
                            </div>
                            <span id="lockedTeacherName" class="text-slate-400 font-medium">Indah Permata, S.Pd</span>
                        </div>
                        <span id="lockedRoomName" class="text-[11px] font-semibold text-slate-400">Ruang Bahasa</span>
                    </div>

                    <!-- Action: Terbuka dalam 1j 15m (Disabled) -->
                    <button disabled class="w-full mt-4 bg-slate-200 text-slate-400 font-bold py-3.5 rounded-xl cursor-not-allowed flex items-center justify-center gap-1.5 select-none relative z-10">
                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        <span>Terbuka dalam 1j 15m</span>
                    </button>
                </div>

            </div>

            <!-- Note: Past Days automatically moved to History -->
            <p class="text-xs text-slate-400 mt-6 text-center">
                Jadwal hari sebelumnya secara otomatis dipindahkan ke menu <a href="{{ route('profile') }}#riwayat" class="text-blue-600 font-semibold hover:underline">Riwayat Pembelajaran</a>.
            </p>
        </section>

        @php
            $publishedReleases = collect();
            if (\Illuminate\Support\Facades\Schema::hasTable('pembelajaran_kelas')) {
                $publishedReleases = \App\Domain\Learning\Models\PembelajaranKelas::whereIn('status', ['Terbit', 'Terjadwal'])
                    ->orderBy('available_from', 'asc')
                    ->get();
            }
        @endphp

        @if(session('error'))
            <div class="mb-6 p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-800 text-xs font-semibold flex items-center gap-2.5">
                <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if($publishedReleases->isNotEmpty())
        <section id="pembelajaran-terjadwal" class="w-full mb-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
                <div>
                    <h2 class="text-xl font-extrabold text-slate-900">Materi &amp; Pembelajaran Kelas</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Terbuka otomatis sesuai jadwal kelas dan tetap dapat diakses seterusnya untuk mengulang materi.</p>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($publishedReleases as $rel)
                    @php
                        $isUnlocked = $rel->isUnlocked();
                        $openAtText = $rel->available_from
                            ? $rel->available_from->timezone(config('app.timezone', 'Asia/Jakarta'))->translatedFormat('l, d M Y • H.i') . ' WIB'
                            : ($rel->schedule_label ?: 'Sekarang');
                    @endphp
                    @if($isUnlocked)
                        <div class="bg-white rounded-[2rem] p-6 border border-slate-200 hover:border-blue-300 shadow-sm hover:shadow-md transition-all flex flex-col">
                            <div class="mb-4 flex items-center justify-between gap-2">
                                <span class="bg-emerald-50 text-emerald-700 text-[10px] font-extrabold px-3 py-1 rounded-full border border-emerald-200 flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    AKTIF
                                </span>
                                <span class="text-[10px] font-bold px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 border border-blue-100">{{ $rel->class_code }}</span>
                            </div>
                            <h3 class="text-lg font-extrabold text-slate-900 mb-1.5 leading-snug">{{ $rel->course_title }}</h3>
                            <p class="text-xs text-slate-500 mb-5">Dibuka sejak {{ $openAtText }} &bull; Akses terbuka seterusnya</p>
                            <a href="{{ route('siswa.belajar', ['modul' => $rel->course_slug ?: $rel->course_client_key]) }}" class="mt-auto w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl text-xs transition-all shadow-sm flex items-center justify-center gap-2">
                                <span>Mulai Belajar</span>
                                <span>&rarr;</span>
                            </a>
                        </div>
                    @else
                        <div class="bg-slate-50/90 rounded-[2rem] p-6 border border-slate-200 relative flex flex-col overflow-hidden">
                            <div class="absolute top-4 right-4 text-slate-200 pointer-events-none select-none">
                                <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                            <div class="mb-4 flex items-center justify-between gap-2 relative z-10">
                                <span class="bg-amber-50 text-amber-700 text-[10px] font-extrabold px-3 py-1 rounded-full border border-amber-200 flex items-center gap-1.5">
                                    <svg class="w-3 h-3 text-amber-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/></svg>
                                    TERJADWAL &bull; DIBUKA {{ strtoupper($rel->schedule_label ?: $openAtText) }}
                                </span>
                                <span class="text-[10px] font-bold px-2.5 py-1 rounded-full bg-slate-200/80 text-slate-600">{{ $rel->class_code }}</span>
                            </div>
                            <h3 class="text-lg font-bold text-slate-500 mb-1.5 leading-snug relative z-10">{{ $rel->course_title }}</h3>
                            <p class="text-xs text-slate-400 mb-5 relative z-10">Materi akan terbuka otomatis sesuai jadwal pelajaran dan tetap dapat diakses seterusnya.</p>
                            <button disabled class="mt-auto w-full bg-slate-200 text-slate-500 font-bold py-3 px-3 rounded-xl text-xs cursor-not-allowed flex items-center justify-center gap-1.5 select-none relative z-10">
                                <svg class="w-3.5 h-3.5 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                <span>Materi akan terbuka otomatis pada {{ $openAtText }}</span>
                            </button>
                        </div>
                    @endif
                @endforeach
            </div>
        </section>
        @endif

    </main>

    <!-- FOOTER -->
    <footer class="w-full bg-white border-t border-slate-200 py-5 px-4 sm:px-6 lg:px-10 text-xs text-slate-400">
        <div class="w-full flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
            <div class="inline-flex items-center gap-2.5 text-left shrink-0">
                <img
                    src="{{ asset('images/logo-smk-mutuharjo.png') }}"
                    alt="Logo SMK Muhammadiyah 1 Sukoharjo"
                    class="w-8 h-8 object-contain shrink-0"
                />
                <div class="flex flex-col">
                    <span class="font-extrabold text-slate-900 leading-none text-sm">SMK Mutuharjo</span>
                    <span class="text-[10px] font-bold text-blue-600 tracking-wider mt-1 uppercase">Portal Belajar Siswa</span>
                </div>
            </div>
            <span class="sm:pr-28 text-left sm:text-right">&copy; 2026 SMK Mutuharjo Learning. Portal Pembelajaran Terpadu Satuan Pendidikan.</span>
        </div>
    </footer>

    <!-- 3. COLLAPSIBLE TESTING PANEL (Floating Bottom-Right Pill + Popover) -->
    <div class="fixed bottom-4 right-4 z-50 flex flex-col items-end gap-2">
        <div id="testingPanelBody" class="hidden bg-white/95 backdrop-blur-md border border-slate-200 rounded-3xl p-4 shadow-2xl flex-col gap-3 w-72 ring-1 ring-black/5">
            <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                    <span class="text-xs font-extrabold text-slate-900 uppercase tracking-wide">Testing Panel</span>
                </div>
                <button type="button" onclick="toggleTestingPanel(false)" class="w-6 h-6 rounded-full hover:bg-slate-100 text-slate-400 hover:text-slate-700 flex items-center justify-center text-sm font-bold cursor-pointer" aria-label="Tutup Simulator">&times;</button>
            </div>

            <!-- 1. Toggle subjectCategory: 'umum' / 'jurusan' -->
            <div>
                <label class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block mb-1.5">Kategori Mata Pelajaran</label>
                <div class="grid grid-cols-2 gap-1.5 bg-slate-100 p-1 rounded-xl text-xs font-bold">
                    <button id="toggleBtnJurusan" onclick="updateSubjectCategory('jurusan')" class="py-1.5 rounded-lg text-slate-600 hover:text-slate-900 transition-all cursor-pointer">
                        Jurusan
                    </button>
                    <button id="toggleBtnUmum" onclick="updateSubjectCategory('umum')" class="py-1.5 rounded-lg bg-blue-600 text-white shadow-xs transition-all cursor-pointer">
                        Umum
                    </button>
                </div>
            </div>

            <!-- 2. Dropdown studentMajor: 'PPLG', 'TKJ', 'Otomotif' -->
            <div id="majorSelectGroup" class="opacity-40 pointer-events-none transition-opacity">
                <label class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block mb-1.5">Jurusan / Konsentrasi Siswa</label>
                <select id="selectStudentMajor" onchange="updateStudentMajor(this.value)" class="w-full bg-slate-50 border border-slate-200 rounded-xl py-2 px-3 text-xs text-slate-800 font-bold focus:ring-2 focus:ring-blue-600 outline-none cursor-pointer">
                    <option value="PPLG">PPLG (Rekayasa Perangkat Lunak)</option>
                    <option value="TKJ">TKJ (Teknik Komputer &amp; Jaringan)</option>
                    <option value="Otomotif">Otomotif (Teknik Kendaraan Ringan)</option>
                </select>
            </div>
        </div>

        <button type="button" id="testingPanelToggle" onclick="toggleTestingPanel()" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full bg-white/95 hover:bg-blue-50 border border-slate-200 hover:border-blue-300 text-slate-700 hover:text-blue-700 text-xs font-bold shadow-lg backdrop-blur-md transition-all cursor-pointer">
            <svg class="w-3.5 h-3.5 text-blue-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
            </svg>
            <span>Simulator</span>
        </button>
    </div>

    <!-- SOLIDIFIED REACT-STYLE DYNAMIC ENGINE -->
    <script>
        // State defaults matching the image initially: subjectCategory = 'umum'
        let subjectCategory = 'umum';
        let studentMajor = 'PPLG';

        // Major configuration dictionary
        const majorConfigs = {
            'PPLG': {
                title: 'Waktunya Ngoding!',
                heroCardTopic: 'Pemrograman Web & Frontend',
                heroCardTeacher: 'Budi Santoso, S.Kom',
                heroRoom: 'Lab Komputer RPL 1',
                activeCard: {
                    title: 'Pemrograman Web',
                    desc: 'Konsep Responsive Web Design & Praktik Slicing UI Komponen dengan Tailwind CSS.',
                    teacher: 'Budi Santoso, S.Kom',
                    room: 'Lab Komputer 1',
                    avatar: 'BS'
                },
                lockedCard: {
                    title: 'Basis Data & SQL',
                    desc: 'Materi DDL & Relasi Tabel Antara Entitas Siswa dan Nilai pada Basis Data MySQL.',
                    teacher: 'Haryanto, M.Kom',
                    room: 'Lab Software 2',
                    avatar: 'HY'
                },
                badgeText: 'Sesi Kejuruan PPLG Sedang Aktif',
                ornamentsHtml: `
                    <!-- Brackets { } -->
                    <span class="absolute -top-6 left-12 text-white/10 font-mono text-8xl md:text-9xl font-black">{</span>
                    <span class="absolute -bottom-10 right-16 text-white/10 font-mono text-8xl md:text-9xl font-black">}</span>
                    <!-- Tags < > -->
                    <span class="absolute top-8 right-1/3 text-white/10 font-mono text-5xl md:text-6xl font-bold">&lt;/&gt;</span>
                    <span class="absolute bottom-6 left-1/4 text-white/10 font-mono text-4xl md:text-5xl font-bold">&lt;div&gt;</span>
                    <!-- Database SVG -->
                    <div class="absolute right-8 top-10 text-white/10">
                        <svg class="w-28 h-28" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4" />
                        </svg>
                    </div>
                `
            },
            'TKJ': {
                title: 'Waktunya Praktik Jaringan!',
                heroCardTopic: 'Administrasi Infrastruktur Jaringan',
                heroCardTeacher: 'Dedi Kurniawan, S.Kom',
                heroRoom: 'Lab Jaringan & Fiber Optik',
                activeCard: {
                    title: 'Administrasi Jaringan Komputer',
                    desc: 'Konfigurasi Routing MikroTik OSPF, VLAN Trunking, dan Manajemen Bandwidth Queue.',
                    teacher: 'Dedi Kurniawan, S.Kom',
                    room: 'Lab Cisco & Jaringan',
                    avatar: 'DK'
                },
                lockedCard: {
                    title: 'Keamanan Jaringan & Server',
                    desc: 'Penerapan Firewall IPTables, IDS/IPS Snort, dan Konfigurasi SSL Reverse Proxy.',
                    teacher: 'Ahmad Fauzi, M.Kom',
                    room: 'Server Room TKJ',
                    avatar: 'AF'
                },
                badgeText: 'Sesi Kejuruan TKJ Sedang Aktif',
                ornamentsHtml: `
                    <!-- Network Nodes SVG -->
                    <div class="absolute -top-6 right-16 text-white/10">
                        <svg class="w-36 h-36" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <!-- Server Rack SVG -->
                    <div class="absolute -bottom-8 left-12 text-white/10">
                        <svg class="w-32 h-32" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2" />
                        </svg>
                    </div>
                    <!-- Plug / Cables -->
                    <span class="absolute top-10 left-1/4 text-white/10 font-mono text-6xl font-black">⚡</span>
                `
            },
            'Otomotif': {
                title: 'Fokus Praktik Mesin!',
                heroCardTopic: 'Kelistrikan & Mesin Otomotif',
                heroCardTeacher: 'Joko Purnomo, S.T.',
                heroRoom: 'Bengkel Otomotif TKR',
                activeCard: {
                    title: 'Kelistrikan & Mesin Otomotif',
                    desc: 'Praktikum diagnosa sistem EFI, penyetelan katup injeksi, dan pembacaan scanner OBD-II.',
                    teacher: 'Joko Purnomo, S.T.',
                    room: 'Bengkel Otomotif TKR',
                    avatar: 'JP'
                },
                lockedCard: {
                    title: 'Sistem Pemindah Tenaga (Chassis)',
                    desc: 'Pemeriksaan kopling manual, transmisi sinkromes, dan mekanisme diferensial gardan.',
                    teacher: 'Bambang Irawan, S.Pd',
                    room: 'Lab Ototronik',
                    avatar: 'BI'
                },
                badgeText: 'Sesi Kejuruan Otomotif Sedang Aktif',
                ornamentsHtml: `
                    <!-- Gear SVG -->
                    <div class="absolute -top-8 right-12 text-white/10">
                        <svg class="w-36 h-36" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <!-- Wrench SVG -->
                    <div class="absolute -bottom-8 left-16 text-white/10">
                        <svg class="w-32 h-32" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z" />
                        </svg>
                    </div>
                `
            }
        };

        function renderApp() {
            const hero = document.getElementById('dynamicHero');
            const heroDeco = document.getElementById('heroDecorations');
            const heroBadge = document.getElementById('heroBadge');
            const heroBadgeDot = document.getElementById('heroBadgeDot');
            const heroBadgeText = document.getElementById('heroBadgeText');
            const heroTitle = document.getElementById('heroTitle');
            const heroDesc = document.getElementById('heroDesc');
            const heroMetaWrapper = document.getElementById('heroMetaWrapper');
            const heroRoomMeta = document.getElementById('heroRoomMeta');

            const heroSideCard = document.getElementById('heroSideCard');
            const heroSideLabel = document.getElementById('heroSideLabel');
            const heroCardTopic = document.getElementById('heroCardTopic');
            const heroCardTeacher = document.getElementById('heroCardTeacher');
            const heroCardBtn = document.getElementById('heroCardBtn');

            const activeCardTitle = document.getElementById('activeCardTitle');
            const activeCardDesc = document.getElementById('activeCardDesc');
            const activeTeacherAvatar = document.getElementById('activeTeacherAvatar');
            const activeTeacherName = document.getElementById('activeTeacherName');
            const activeRoomName = document.getElementById('activeRoomName');

            const lockedCardTitle = document.getElementById('lockedCardTitle');
            const lockedCardDesc = document.getElementById('lockedCardDesc');
            const lockedTeacherAvatar = document.getElementById('lockedTeacherAvatar');
            const lockedTeacherName = document.getElementById('lockedTeacherName');
            const lockedRoomName = document.getElementById('lockedRoomName');

            const navMajorBadge = document.getElementById('navMajorBadge');
            const navStudentSub = document.getElementById('navStudentSub');

            if (subjectCategory === 'umum') {
                // CLEAN BLUE-WHITE THEME matching Profil & Hubungi Admin
                hero.className = "w-full rounded-[2rem] p-6 sm:p-8 lg:p-10 mb-10 relative overflow-hidden flex flex-col lg:flex-row items-center justify-between gap-6 bg-gradient-to-br from-white via-[#eff6ff] to-[#dbeafe] border border-blue-200/70 text-slate-900 shadow-sm transition-all duration-500";
                
                heroBadge.className = "inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-blue-100/80 text-blue-700 border border-blue-200 mb-3";
                heroBadgeDot.className = "w-2 h-2 rounded-full bg-emerald-500 animate-pulse";
                heroBadgeText.innerText = "Sesi Mapel Umum Sedang Aktif";

                heroTitle.className = "text-2xl sm:text-3xl md:text-4xl font-extrabold mb-3 z-10 relative text-slate-900 tracking-tight";
                heroTitle.innerText = 'Fokus & Eksplorasi';
                
                heroDesc.className = "text-slate-600 z-10 max-w-lg relative text-sm md:text-base leading-relaxed";
                heroDesc.innerText = 'Kelas mata pelajaran umum sedang berlangsung. Mari pelajari wawasan baru hari ini dengan semangat.';

                heroMetaWrapper.className = "mt-5 flex flex-wrap items-center gap-3 sm:gap-4 text-xs font-semibold text-slate-600";
                heroRoomMeta.innerHTML = `
                    <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                    Ruang Kelas Teori X
                `;

                heroSideCard.className = "w-full lg:w-auto mt-2 lg:mt-0 z-10 relative rounded-3xl p-5 sm:p-6 border border-blue-200/80 bg-white/95 text-slate-900 flex flex-col gap-3 min-w-[270px] sm:min-w-[300px] text-left shadow-md";
                const heroSideStatusBadge = document.getElementById('heroSideStatusBadge');
                if (heroSideStatusBadge) heroSideStatusBadge.className = "px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold";
                heroSideLabel.className = "uppercase tracking-wider text-[10px] font-bold text-blue-600";
                heroCardTopic.innerText = "Matematika Terapan & Logika";
                heroCardTeacher.innerHTML = `<span class="text-slate-500">Pengampu:</span> <strong class="text-slate-800">Dra. Sri Wahyuni, M.Pd</strong>`;
                heroCardBtn.className = "w-full mt-1 font-bold py-2.5 px-4 rounded-xl text-xs text-center transition-all shadow-sm bg-blue-600 text-white hover:bg-blue-700 flex items-center justify-center gap-1.5";
                heroCardBtn.href = "/siswa/belajar/matematika-terapan";

                // Clean geometric rings & subtle academic accent
                heroDeco.innerHTML = `
                    <div class="absolute -top-12 right-12 w-36 h-36 rounded-full border-[10px] border-blue-200/45 pointer-events-none"></div>
                    <div class="absolute -bottom-16 right-28 w-44 h-44 rounded-full bg-blue-200/35 pointer-events-none"></div>
                    <div class="absolute -bottom-10 left-10 w-28 h-28 rounded-full border-[8px] border-blue-200/30 pointer-events-none"></div>
                `;

                // Update Course Cards strictly to match UMUM context
                if (activeCardTitle) activeCardTitle.innerText = "Matematika Terapan";
                if (activeCardDesc) activeCardDesc.innerText = "Kalkulus diferensial, pemodelan vektor linier, dan logika matriks komputasi.";
                if (activeTeacherAvatar) activeTeacherAvatar.innerText = "SW";
                if (activeTeacherName) activeTeacherName.innerText = "Dra. Sri Wahyuni, M.Pd";
                if (activeRoomName) activeRoomName.innerText = "Ruang Teori X-2";
                if (document.getElementById('activeCardBtn')) {
                    document.getElementById('activeCardBtn').href = "/siswa/belajar/matematika-terapan";
                }

                if (lockedCardTitle) lockedCardTitle.innerText = "Bahasa Inggris Kejuruan";
                if (lockedCardDesc) lockedCardDesc.innerText = "Penyusunan Technical Documentation, CV Profesional, dan Simulasi Interview Kerja.";
                if (lockedTeacherAvatar) lockedTeacherAvatar.innerText = "IP";
                if (lockedTeacherName) lockedTeacherName.innerText = "Indah Permata, S.Pd";
                if (lockedRoomName) lockedRoomName.innerText = "Ruang Bahasa";

            } else {
                // JURUSAN: DARK TECH THEME bg-slate-900
                hero.className = "w-full rounded-[2rem] p-6 sm:p-8 lg:p-10 mb-10 relative overflow-hidden flex flex-col lg:flex-row items-center justify-between gap-6 shadow-sm bg-gradient-to-br from-slate-900 via-[#0f172a] to-[#1e293b] border border-slate-700/80 text-white transition-all duration-500";
                
                const config = majorConfigs[studentMajor] || majorConfigs['PPLG'];

                heroBadge.className = "inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-white/10 text-slate-200 border border-white/20 mb-3";
                heroBadgeDot.className = "w-2 h-2 rounded-full bg-emerald-400 animate-pulse";
                heroBadgeText.innerText = config.badgeText;

                heroTitle.className = "text-3xl md:text-4xl font-extrabold mb-4 z-10 relative text-white tracking-tight";
                heroTitle.innerHTML = config.title;
                
                heroDesc.className = "text-slate-300 z-10 max-w-lg relative text-sm md:text-base leading-relaxed";
                heroDesc.innerHTML = 'Sesi kelas produktif sedang berlangsung. Terapkan teori menjadi keahlian nyata hari ini.';

                heroMetaWrapper.className = "mt-6 flex flex-wrap items-center gap-4 text-xs font-medium text-slate-300";
                heroRoomMeta.innerHTML = `
                    <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                    ${config.heroRoom}
                `;

                heroSideCard.className = "w-full lg:w-auto mt-2 lg:mt-0 z-10 relative rounded-3xl p-5 sm:p-6 border border-white/20 bg-white/10 backdrop-blur-md text-white flex flex-col gap-3 min-w-[270px] sm:min-w-[300px] text-left shadow-lg";
                const heroSideStatusBadge = document.getElementById('heroSideStatusBadge');
                if (heroSideStatusBadge) heroSideStatusBadge.className = "px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 text-[10px] font-bold";
                heroSideLabel.className = "uppercase tracking-wider text-[10px] text-slate-300";
                heroCardTopic.innerText = config.heroCardTopic;
                heroCardTeacher.innerHTML = `Pengampu: <strong>${config.heroCardTeacher}</strong>`;
                heroCardBtn.className = "w-full mt-1 font-bold py-2.5 px-4 rounded-xl text-xs text-center transition-all shadow-sm bg-white text-slate-900 hover:bg-blue-50";
                heroCardBtn.href = studentMajor === 'PPLG' ? '/siswa/belajar/dasar-database' : '/siswa/belajar/matematika-terapan';

                heroDeco.innerHTML = config.ornamentsHtml;

                // Update Course Cards strictly to match selected JURUSAN context
                if (activeCardTitle) activeCardTitle.innerText = config.activeCard.title;
                if (activeCardDesc) activeCardDesc.innerText = config.activeCard.desc;
                if (activeTeacherAvatar) activeTeacherAvatar.innerText = config.activeCard.avatar;
                if (activeTeacherName) activeTeacherName.innerText = config.activeCard.teacher;
                if (activeRoomName) activeRoomName.innerText = config.activeCard.room;
                if (document.getElementById('activeCardBtn')) {
                    document.getElementById('activeCardBtn').href = studentMajor === 'PPLG' ? '/siswa/belajar/dasar-database' : '/siswa/belajar/matematika-terapan';
                }

                if (lockedCardTitle) lockedCardTitle.innerText = config.lockedCard.title;
                if (lockedCardDesc) lockedCardDesc.innerText = config.lockedCard.desc;
                if (lockedTeacherAvatar) lockedTeacherAvatar.innerText = config.lockedCard.avatar;
                if (lockedTeacherName) lockedTeacherName.innerText = config.lockedCard.teacher;
                if (lockedRoomName) lockedRoomName.innerText = config.lockedCard.room;

                if (navMajorBadge && !window.__manualSimOverride) navMajorBadge.innerText = `Kelas: ${(window.__STUDENT_SCHEDULE__ && window.__STUDENT_SCHEDULE__.class_name) || 'X RPL 1'}`;
                if (navStudentSub && !window.__manualSimOverride) navStudentSub.innerText = `Kelas ${(window.__STUDENT_SCHEDULE__ && window.__STUDENT_SCHEDULE__.class_name) || 'X RPL 1'}`;
            }
        }

        function updateSubjectCategory(category, isManual = true) {
            if (isManual) window.__manualSimOverride = true;
            subjectCategory = category;
            const btnJurusan = document.getElementById('toggleBtnJurusan');
            const btnUmum = document.getElementById('toggleBtnUmum');
            const majorGroup = document.getElementById('majorSelectGroup');

            if (category === 'jurusan') {
                btnJurusan.className = "py-1.5 rounded-lg bg-blue-600 text-white shadow-xs transition-all cursor-pointer";
                btnUmum.className = "py-1.5 rounded-lg text-slate-600 hover:text-slate-900 transition-all cursor-pointer";
                majorGroup.classList.remove('opacity-40', 'pointer-events-none');
            } else {
                btnJurusan.className = "py-1.5 rounded-lg text-slate-600 hover:text-slate-900 transition-all cursor-pointer";
                btnUmum.className = "py-1.5 rounded-lg bg-blue-600 text-white shadow-xs transition-all cursor-pointer";
                majorGroup.classList.add('opacity-40', 'pointer-events-none');
            }

            renderApp();
            if (isManual) {
                renderDailyScheduleCards();
            }
        }

        function toggleTestingPanel(forceState) {
            const body = document.getElementById('testingPanelBody');
            if (!body) return;
            const isHidden = body.classList.contains('hidden');
            const show = typeof forceState === 'boolean' ? forceState : isHidden;
            body.classList.toggle('hidden', !show);
            body.classList.toggle('flex', show);
        }

        function updateStudentMajor(major) {
            studentMajor = major;
            renderApp();
            if (category === 'umum') {
                renderDailyScheduleCards();
            }
        }

        // Jadwal harian resmi Senin - Jumat (terhubung langsung dengan Paket Jadwal Kelas Siswa di DB)
        window.__STUDENT_SCHEDULE__ = @json($berandaSchedule);
        const WEEKLY_SCHEDULE = (() => {
            const out = {};
            const days = (window.__STUDENT_SCHEDULE__ && Array.isArray(window.__STUDENT_SCHEDULE__.days)) ? window.__STUDENT_SCHEDULE__.days : [];
            days.forEach((d) => {
                out[d.day] = (Array.isArray(d.classes) ? d.classes : []).map((c) => {
                    const initials = String(c.teacher || 'GP')
                        .split(/\s+/)
                        .filter(Boolean)
                        .slice(0, 2)
                        .map((w) => w.charAt(0).toUpperCase())
                        .join('') || 'GP';
                    return {
                        time: c.time,
                        subject: c.subject,
                        desc: c.is_custom
                            ? `Kegiatan rutin kelas ${window.__STUDENT_SCHEDULE__?.class_name || ''} bersama ${c.teacher}.`
                            : `Pembelajaran ${c.subject} bersama ${c.teacher}.`,
                        teacher: c.teacher,
                        initials,
                        room: c.room,
                        slug: c.slug,
                        category: c.category,
                        is_custom: Boolean(c.is_custom),
                    };
                });
            });
            return out;
        })();

        function parseTimeRangeMins(str) {
            const m = String(str || '').match(/(\d{1,2})[.:](\d{2})\s*-\s*(\d{1,2})[.:](\d{2})/);
            if (!m) return null;
            return {
                start: parseInt(m[1], 10) * 60 + parseInt(m[2], 10),
                end: parseInt(m[3], 10) * 60 + parseInt(m[4], 10)
            };
        }

        function formatRemainingLabel(diffMins) {
            if (diffMins <= 0) return 'Segera dibuka';
            const h = Math.floor(diffMins / 60);
            const m = diffMins % 60;
            if (h > 0 && m > 0) return `Terbuka dalam ${h}j ${m}m`;
            if (h > 0) return `Terbuka dalam ${h}j`;
            return `Terbuka dalam ${m}m`;
        }

        function renderDailyScheduleCards() {
            const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const now = new Date();
            const todayName = days[now.getDay()];
            const nowMins = now.getHours() * 60 + now.getMinutes();

            const grid = document.getElementById('cardsGrid');
            const sysClock = document.getElementById('systemClockBadge');
            if (sysClock) {
                const hh = String(now.getHours()).padStart(2, '0');
                const mm = String(now.getMinutes()).padStart(2, '0');
                const sesi = now.getHours() < 12 ? 'Sesi Pagi' : (now.getHours() < 15 ? 'Sesi Siang' : 'Sesi Sore');
                sysClock.textContent = `${hh}:${mm} WIB (${sesi})`;
            }

            if (!grid) return;

            const todayItems = WEEKLY_SCHEDULE[todayName] || [];
            try {
                const dateKey = `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}-${String(now.getDate()).padStart(2, '0')}`;
                const learningOnlyItems = todayItems.filter(it => !it.is_custom);
                localStorage.setItem('smk_mutuharjo_daily_schedule_v1', JSON.stringify({
                    dateKey,
                    dayName: todayName,
                    items: learningOnlyItems
                }));
            } catch (e) {}

            if (todayItems.length === 0) {
                grid.className = 'grid grid-cols-1 gap-6';
                grid.innerHTML = `
                    <div class="bg-white rounded-[2rem] p-8 border border-slate-200 shadow-sm flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                        <div>
                            <span class="bg-blue-50 text-blue-600 text-[10px] font-extrabold px-3 py-1 rounded-full border border-blue-100 uppercase tracking-wider">Hari Libur (${todayName})</span>
                            <h3 class="text-xl font-bold text-slate-900 mt-3">Tidak Ada Jadwal Kelas Hari Ini</h3>
                            <p class="text-xs text-slate-500 mt-1">Gunakan waktu luangmu untuk mengulang materi atau mengecek tugas di menu Profil Siswa.</p>
                        </div>
                        <a href="{{ route('profile') }}#jadwal" class="px-5 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition shadow-sm shrink-0">
                            Lihat Jadwal Mingguan &rarr;
                        </a>
                    </div>
                `;
                return;
            }

            grid.className = todayItems.length === 2
                ? 'grid grid-cols-1 md:grid-cols-2 gap-6'
                : 'grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6';

            if (!window.__manualSimOverride && todayItems.length > 0) {
                const academicItems = todayItems.filter(it => !it.is_custom);
                const pool = academicItems.length > 0 ? academicItems : todayItems;
                const activeHeroItem = pool.find(it => {
                    const rg = parseTimeRangeMins(it.time);
                    return rg && nowMins >= rg.start && nowMins < rg.end;
                }) || pool.find(it => {
                    const rg = parseTimeRangeMins(it.time);
                    return rg && nowMins < rg.start;
                }) || pool[0];

                const hTopic = document.getElementById('heroCardTopic');
                const hTeacher = document.getElementById('heroCardTeacher');
                const hBtn = document.getElementById('heroCardBtn');
                const hRoom = document.getElementById('heroRoomMeta');
                if (hTopic) hTopic.innerText = activeHeroItem.subject;
                if (hTeacher) hTeacher.innerHTML = `<span class="text-slate-400">Pengampu:</span> <strong>${activeHeroItem.teacher}</strong>`;
                if (hBtn) {
                    if (activeHeroItem.is_custom) {
                        hBtn.removeAttribute('href');
                        hBtn.innerText = 'Kegiatan Tatap Muka Langsung';
                        hBtn.className = 'w-full mt-1 font-bold py-2.5 px-4 rounded-xl text-xs text-center bg-white/10 text-slate-300 border border-white/15 cursor-default';
                    } else {
                        hBtn.href = `/siswa/belajar/${activeHeroItem.slug}`;
                    }
                }
                if (hRoom) {
                    hRoom.innerHTML = `<svg class="w-4 h-4 text-blue-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg> ${activeHeroItem.room}`;
                }
            }

            grid.innerHTML = todayItems.map(item => {
                const range = parseTimeRangeMins(item.time);
                let state = 'upcoming';
                if (range) {
                    if (nowMins >= range.end) state = 'done';
                    else if (nowMins >= range.start && nowMins < range.end) state = 'active';
                }

                const isKejuruan = item.category && item.category.includes('Kejuruan');
                const categoryPill = `<span class="text-[10px] font-bold px-2.5 py-1 rounded-full ${isKejuruan ? 'bg-indigo-50 text-indigo-600 border border-indigo-100' : 'bg-slate-100 text-slate-600 border border-slate-200/70'}">${item.category || 'Mapel'}</span>`;
                const watermarkSvg = isKejuruan
                    ? `<svg class="w-24 h-24" fill="none" stroke="currentColor" stroke-width="1.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>`
                    : `<svg class="w-24 h-24" fill="none" stroke="currentColor" stroke-width="1.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>`;

                if (item.is_custom) {
                    const statusText = state === 'active' ? 'SEDANG BERLANGSUNG' : (state === 'done' ? 'SELESAI' : 'TERJADWAL');
                    const statusCls = state === 'active'
                        ? 'bg-emerald-100 border-emerald-200 text-emerald-700'
                        : (state === 'done' ? 'bg-slate-100 border-slate-200 text-slate-600' : 'bg-amber-50 border-amber-200 text-amber-700');
                    return `
                        <div class="bg-gradient-to-br from-white via-white to-slate-50/80 rounded-[2rem] p-6 border ${state === 'active' ? 'border-emerald-300 shadow-sm' : 'border-slate-200'} relative overflow-hidden flex flex-col">
                            <div class="mb-4 flex items-center justify-between gap-2 relative z-10">
                                <span class="${statusCls} border text-[10px] font-extrabold px-3 py-1 rounded-full">
                                    ${statusText}
                                </span>
                                <span class="text-[10px] font-bold px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 border border-amber-200/80">Kegiatan Rutin Sekolah</span>
                            </div>
                            <h3 class="text-xl font-extrabold text-slate-900 mb-1.5 leading-snug relative z-10">${item.subject}</h3>
                            <p class="text-xs font-semibold text-slate-500 mb-3 font-sans tabular-nums flex items-center gap-1.5 relative z-10">
                                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>${item.time}</span>
                            </p>
                            <p class="text-xs text-slate-600 mb-5 leading-relaxed relative z-10">${item.desc}</p>
                            <div class="mt-auto pt-4 border-t border-slate-100 flex items-center justify-between gap-2 text-xs relative z-10">
                                <div class="flex items-center gap-2 min-w-0">
                                    <div class="w-7 h-7 rounded-full bg-amber-100 text-amber-700 font-bold flex items-center justify-center text-[10px] ring-2 ring-white shrink-0">${item.initials}</div>
                                    <span class="text-slate-700 font-semibold truncate">${item.teacher}</span>
                                </div>
                                <span class="text-[11px] font-semibold text-slate-500 bg-slate-100/80 px-2.5 py-0.5 rounded-lg shrink-0">${item.room}</span>
                            </div>
                            <div class="w-full mt-4 bg-slate-100/90 border border-slate-200/80 text-slate-600 font-semibold text-xs py-3 px-4 rounded-xl text-center relative z-10">
                                Dilaksanakan tatap muka langsung di sekolah (tanpa ruang belajar online)
                            </div>
                        </div>
                    `;
                }

                if (state === 'active') {
                    return `
                        <div class="bg-gradient-to-br from-white via-white to-blue-50/70 rounded-[2rem] p-6 border-2 border-blue-500 shadow-[0_14px_30px_-10px_rgba(37,99,235,0.22)] relative overflow-hidden flex flex-col hover:-translate-y-0.5 transition-all">
                            <div class="absolute -top-6 -right-6 w-32 h-32 rounded-full bg-blue-100/70 pointer-events-none"></div>
                            <div class="absolute top-3 right-3 text-blue-200/70 pointer-events-none select-none">${watermarkSvg}</div>
                            <div class="mb-4 flex items-center justify-between gap-2 relative z-10">
                                <span class="bg-emerald-100 border border-emerald-200 text-emerald-700 text-[10px] font-extrabold px-3 py-1 rounded-full flex items-center gap-1.5 shadow-2xs">
                                    <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
                                    KELAS DIBUKA
                                </span>
                                ${categoryPill}
                            </div>
                            <h3 class="text-xl font-extrabold text-slate-900 mb-1.5 leading-snug relative z-10">${item.subject}</h3>
                            <p class="text-xs font-bold text-blue-600 mb-3 font-sans tabular-nums flex items-center gap-1.5 relative z-10">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>${item.time}</span>
                            </p>
                            <p class="text-xs text-slate-600 mb-5 line-clamp-2 leading-relaxed relative z-10">${item.desc}</p>
                            <div class="mt-auto pt-4 border-t border-slate-100 flex items-center justify-between gap-2 text-xs relative z-10">
                                <div class="flex items-center gap-2 min-w-0">
                                    <div class="w-7 h-7 rounded-full bg-blue-100 text-blue-700 font-bold flex items-center justify-center text-[10px] ring-2 ring-white shrink-0">${item.initials}</div>
                                    <span class="text-slate-700 font-semibold truncate">${item.teacher}</span>
                                </div>
                                <span class="text-[11px] font-semibold text-slate-500 bg-slate-100/80 px-2.5 py-0.5 rounded-lg shrink-0">${item.room}</span>
                            </div>
                            <a href="/siswa/belajar/${item.slug}" class="w-full mt-4 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 rounded-xl transition-all shadow-md shadow-blue-600/20 flex items-center justify-center gap-2 cursor-pointer relative z-10">
                                <span>Masuk Ruang Belajar</span>
                            </a>
                        </div>
                    `;
                }

                if (state === 'done') {
                    return `
                        <div class="bg-gradient-to-br from-white via-white to-sky-50/50 rounded-[2rem] p-6 border border-slate-200/90 hover:border-blue-300 shadow-[0_6px_20px_-8px_rgba(15,23,42,0.08)] hover:shadow-[0_14px_28px_-10px_rgba(37,99,235,0.16)] relative overflow-hidden flex flex-col hover:-translate-y-0.5 transition-all group">
                            <div class="absolute -top-8 -right-8 w-28 h-28 rounded-full bg-blue-50/90 pointer-events-none"></div>
                            <div class="absolute top-3 right-3 text-slate-200/65 group-hover:text-blue-200/70 transition-colors pointer-events-none select-none">${watermarkSvg}</div>
                            <div class="mb-4 flex items-center justify-between gap-2 relative z-10">
                                <span class="bg-blue-50 text-blue-700 text-[10px] font-extrabold px-3 py-1 rounded-full flex items-center gap-1.5 border border-blue-200/70">
                                    <svg class="w-3 h-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                    </svg>
                                    MATERI TERSEDIA
                                </span>
                                ${categoryPill}
                            </div>
                            <h3 class="text-xl font-extrabold text-slate-900 group-hover:text-blue-700 transition-colors mb-1.5 leading-snug relative z-10">${item.subject}</h3>
                            <p class="text-xs font-semibold text-slate-500 mb-3 font-sans tabular-nums flex items-center gap-1.5 relative z-10">
                                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>${item.time} &bull; Selesai</span>
                            </p>
                            <p class="text-xs text-slate-600 mb-5 line-clamp-2 leading-relaxed relative z-10">${item.desc}</p>
                            <div class="mt-auto pt-4 border-t border-slate-100 flex items-center justify-between gap-2 text-xs relative z-10">
                                <div class="flex items-center gap-2 min-w-0">
                                    <div class="w-7 h-7 rounded-full bg-indigo-100 text-indigo-700 font-bold flex items-center justify-center text-[10px] ring-2 ring-white shrink-0">${item.initials}</div>
                                    <span class="text-slate-700 font-semibold truncate">${item.teacher}</span>
                                </div>
                                <span class="text-[11px] font-semibold text-slate-500 bg-slate-100/80 px-2.5 py-0.5 rounded-lg shrink-0">${item.room}</span>
                            </div>
                            <a href="/siswa/belajar/${item.slug}" class="w-full mt-4 bg-white border border-blue-200 text-blue-600 hover:bg-blue-600 hover:text-white hover:border-blue-600 font-bold py-3.5 rounded-xl transition-all shadow-2xs cursor-pointer flex items-center justify-center gap-1.5 relative z-10">
                                <span>Review Materi &amp; Tugas</span>
                                <span>&rarr;</span>
                            </a>
                        </div>
                    `;
                }

                const waitText = range ? formatRemainingLabel(range.start - nowMins) : 'Segera dibuka';
                const startHm = item.time ? item.time.split('-')[0].trim() : '';
                return `
                    <div class="bg-slate-50/80 rounded-[2rem] p-6 border border-slate-200 relative flex flex-col overflow-hidden">
                        <div class="absolute top-4 right-4 text-slate-200 pointer-events-none select-none">
                            <svg class="w-20 h-20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <div class="mb-4 relative z-10">
                            <span class="bg-slate-200 text-slate-600 text-[10px] font-extrabold px-3 py-1.5 rounded-full flex items-center gap-1.5 w-max">
                                <svg class="w-3 h-3 text-slate-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                                </svg>
                                TERJADWAL &bull; ${waitText.toUpperCase()}
                            </span>
                        </div>
                        <h3 class="text-xl font-bold text-slate-500 mb-1 leading-snug relative z-10">${item.subject}</h3>
                        <p class="text-sm font-semibold text-slate-400 mb-4 font-sans tabular-nums relative z-10">${item.time}</p>
                        <p class="text-xs text-slate-400 mb-4 line-clamp-2 relative z-10">${item.desc}</p>
                        <div class="mt-auto pt-4 border-t border-slate-100 flex items-center justify-between text-xs relative z-10">
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 rounded-full bg-slate-200 text-slate-400 font-bold flex items-center justify-center text-[10px]">${item.initials}</div>
                                <span class="text-slate-400 font-medium">${item.teacher}</span>
                            </div>
                            <span class="text-[11px] font-semibold text-slate-400">${item.room}</span>
                        </div>
                        <button disabled class="w-full mt-4 bg-slate-200/90 text-slate-500 font-bold py-3.5 px-3 rounded-xl cursor-not-allowed flex items-center justify-center gap-1.5 select-none relative z-10 text-xs text-center">
                            <svg class="w-3.5 h-3.5 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                            <span>Terbuka pukul ${startHm ? startHm + ' WIB' : 'sesuai jadwal'}</span>
                        </button>
                    </div>
                `;
            }).join('');

            // Sync hero theme & card with today's active/latest class
            if (todayItems.length > 0) {
                const activeItem = todayItems.find(it => {
                    const r = parseTimeRangeMins(it.time);
                    return r && nowMins >= r.start && nowMins < r.end;
                }) || todayItems.find(it => {
                    const r = parseTimeRangeMins(it.time);
                    return r && nowMins < r.start;
                }) || todayItems[todayItems.length - 1];

                if (!window.__manualSimOverride && activeItem) {
                    const targetCat = (activeItem.category && activeItem.category.includes('Kejuruan')) ? 'jurusan' : 'umum';
                    if (subjectCategory !== targetCat) {
                        updateSubjectCategory(targetCat, false);
                    }
                }

                const isJurusanHero = subjectCategory === 'jurusan';
                const heroTopic = document.getElementById('heroCardTopic');
                const heroTeacher = document.getElementById('heroCardTeacher');
                const heroBtn = document.getElementById('heroCardBtn');
                const heroTimeMeta = document.getElementById('heroTimeMeta');
                const heroRoomMeta = document.getElementById('heroRoomMeta');
                if (heroTopic) heroTopic.innerText = activeItem.subject;
                if (heroTeacher) {
                    heroTeacher.innerHTML = isJurusanHero
                        ? `Pengampu: <strong>${activeItem.teacher}</strong>`
                        : `<span class="text-slate-500">Pengampu:</span> <strong class="text-slate-800">${activeItem.teacher}</strong>`;
                }
                if (heroBtn) heroBtn.href = `/siswa/belajar/${activeItem.slug}`;
                if (heroTimeMeta) {
                    heroTimeMeta.innerHTML = `<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg> ${todayName} (${activeItem.time})`;
                }
                if (heroRoomMeta) {
                    heroRoomMeta.innerHTML = `<svg class="w-4 h-4 ${isJurusanHero ? 'text-blue-400' : 'text-blue-600'} shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg> ${activeItem.room}`;
                }
            }
        }

        // Initialize state
        renderApp();
        renderDailyScheduleCards();
        setInterval(renderDailyScheduleCards, 30000);

        (function initNavbarDateTime() {
            const wibDateFmt = new Intl.DateTimeFormat('id-ID', {
                timeZone: 'Asia/Jakarta',
                weekday: 'long',
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            });
            const wibTimeFmt = new Intl.DateTimeFormat('id-ID', {
                timeZone: 'Asia/Jakarta',
                hour: '2-digit',
                minute: '2-digit',
                hour12: false
            });
            function tick() {
                const now = new Date();
                const dateEl = document.getElementById('navDateText');
                const clockEl = document.getElementById('navClockText');
                const sysClockEl = document.getElementById('systemClockBadge');
                const formattedTime = wibTimeFmt.format(now).replace('.', ':');
                if (dateEl) {
                    dateEl.textContent = wibDateFmt.format(now);
                }
                if (clockEl) {
                    clockEl.textContent = `${formattedTime} WIB`;
                }
                if (sysClockEl) {
                    const hr = Number(formattedTime.split(':')[0]);
                    const sesi = hr < 12 ? 'Sesi Pagi' : hr < 15 ? 'Sesi Siang' : 'Sesi Sore';
                    sysClockEl.textContent = `${formattedTime} WIB (${sesi})`;
                }
            }
            tick();
            setInterval(tick, 1000);
        })();

        (function syncNavAvatar() {
            const isFemale = @json($berandaAvatarGender === 'cewe');
            const storageKey = @json($berandaAvatarKey);
            const hairMap = isFemale ? {
                'hijab-1': '/assets/avatars/cewe/hijab/Figur dasar bersyal dengan bendera-4.png',
                'hijab-2': '/assets/avatars/cewe/hijab/Figur Crisscross terisolasi dengan bendera dan saku-2.png',
                'hijab-3': '/assets/avatars/cewe/hijab/Figur Turki bersyal dengan bendera-1.png',
                'hijab-4': '/assets/avatars/cewe/hijab/Figur Loose bersyal dengan saku tersembunyi-3.png'
            } : {
                'belah-samping': '/assets/avatars/cowo/rambut/rambut-belah-samping.png',
                'belah-tengah': '/assets/avatars/cowo/rambut/rambut-belah-tengah.png',
                'keriting': '/assets/avatars/cowo/rambut/rambut-keriting.png',
                'poni-pendek': '/assets/avatars/cowo/rambut/rambut-poni-pendek.png'
            };
            const exprMap = isFemale ? {
                'senyum': '/assets/avatars/cewe/ekspresi/ekspresi-siswi-senyum.png',
                'tertawa': '/assets/avatars/cewe/ekspresi/ekspresi-siswi-tertawa.png',
                'kaget': '/assets/avatars/cewe/ekspresi/ekspresi-siswi-kaget.png',
                'khawatir': '/assets/avatars/cewe/ekspresi/ekspresi-siswi-khawatir.png'
            } : {
                'senyum': '/assets/avatars/cowo/ekspresi/ekspresi-senyum.png',
                'tertawa': '/assets/avatars/cowo/ekspresi/ekspresi-tertawa.png',
                'kaget': '/assets/avatars/cowo/ekspresi/ekspresi-kaget.png',
                'khawatir': '/assets/avatars/cowo/ekspresi/ekspresi-khawatir.png'
            };
            const glassesMap = isFemale ? {
                'none': null,
                'oval-rosegold': '/assets/avatars/cewe/kacamata/Bingkai kacamata oval rose gold transparan-1.png',
                'bulat-lilac': '/assets/avatars/cewe/kacamata/Kacamata bulat lilac transparan-2.png',
                'cateye-plum': '/assets/avatars/cewe/kacamata/Kacamata cat-eye plum gelap transparan-3.png',
                'pink-transparan': '/assets/avatars/cewe/kacamata/Bingkai kacamata merah muda transparan-4.png'
            } : {
                'none': null,
                'bulat-hitam': '/assets/avatars/cowo/kacamata/kacamata-bulat-hitam.png',
                'kotak-abu': '/assets/avatars/cowo/kacamata/kacamata-kotak-abu.png',
                'kotak-amber': '/assets/avatars/cowo/kacamata/kacamata-kotak-amber.png',
                'oval-biru': '/assets/avatars/cowo/kacamata/kacamata-oval-biru.png'
            };
            try {
                const saved = JSON.parse(localStorage.getItem(storageKey) || 'null');
                if (!saved) return;
                const exprEls = [document.getElementById('berandaNavExpr'), document.getElementById('berandaDropdownExpr')];
                const hairEls = [document.getElementById('berandaNavHair'), document.getElementById('berandaDropdownHair')];
                const glassesEls = [document.getElementById('berandaNavGlasses'), document.getElementById('berandaDropdownGlasses')];
                exprEls.forEach(function (el) {
                    if (el && exprMap[saved.expr]) el.src = exprMap[saved.expr];
                });
                hairEls.forEach(function (el) {
                    if (el && hairMap[saved.hair]) {
                        el.src = hairMap[saved.hair];
                        if (!isFemale) {
                            el.style.left = saved.hair === 'keriting' ? '25.5%' : '24%';
                        }
                    }
                });
                glassesEls.forEach(function (el) {
                    if (!el) return;
                    if (saved.glasses && saved.glasses !== 'none' && glassesMap[saved.glasses]) {
                        el.src = glassesMap[saved.glasses];
                        el.classList.remove('hidden');
                    } else {
                        el.classList.add('hidden');
                    }
                });
            } catch (e) {}
        })();
    </script>

    @include('partials.notification-bell-script')
    <script>
        (function () {
            const container = document.getElementById('berandaNotifContainer');
            const btn = document.getElementById('berandaNotifBtn');
            const dropdown = document.getElementById('berandaNotifDropdown');
            const badge = document.getElementById('berandaNotifBadge');
            const newPill = document.getElementById('berandaNotifNewPill');
            const markAllBtn = document.getElementById('berandaNotifMarkAllBtn');
            const listEl = document.getElementById('berandaNotifList');

            function esc(str) {
                return String(str || '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;');
            }

            window.toggleBerandaNotif = function () {
                if (!dropdown || !btn) return;
                const willOpen = dropdown.classList.contains('hidden');
                if (willOpen) {
                    const userDrop = document.getElementById('berandaUserDropdown');
                    if (userDrop) userDrop.classList.add('hidden');
                }
                dropdown.classList.toggle('hidden', !willOpen);
                btn.classList.toggle('text-blue-600', willOpen);
                btn.classList.toggle('bg-blue-50', willOpen);
                btn.classList.toggle('border-blue-200', willOpen);
                btn.classList.toggle('text-slate-600', !willOpen);
                btn.classList.toggle('bg-slate-50', !willOpen);
                btn.classList.toggle('border-slate-200/80', !willOpen);
            };

            window.toggleBerandaUserMenu = function () {
                const userDrop = document.getElementById('berandaUserDropdown');
                if (!userDrop) return;
                const willOpen = userDrop.classList.contains('hidden');
                if (willOpen && dropdown && !dropdown.classList.contains('hidden')) {
                    window.toggleBerandaNotif();
                }
                userDrop.classList.toggle('hidden', !willOpen);
            };

            document.addEventListener('mousedown', function (e) {
                if (container && dropdown && !dropdown.classList.contains('hidden') && !container.contains(e.target)) {
                    window.toggleBerandaNotif();
                }
                const userContainer = document.getElementById('berandaUserMenuContainer');
                const userDrop = document.getElementById('berandaUserDropdown');
                if (userContainer && userDrop && !userDrop.classList.contains('hidden') && !userContainer.contains(e.target)) {
                    userDrop.classList.add('hidden');
                }
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    if (dropdown && !dropdown.classList.contains('hidden')) {
                        window.toggleBerandaNotif();
                    }
                    const userDrop = document.getElementById('berandaUserDropdown');
                    if (userDrop && !userDrop.classList.contains('hidden')) {
                        userDrop.classList.add('hidden');
                    }
                }
            });

            function render(state) {
                const unread = Number(state?.unread_count || 0);
                const items = Array.isArray(state?.items) ? state.items : [];

                if (badge) {
                    if (unread > 0) {
                        badge.textContent = unread > 9 ? '9+' : String(unread);
                        badge.classList.remove('hidden');
                    } else {
                        badge.classList.add('hidden');
                    }
                }
                if (newPill) {
                    if (unread > 0) {
                        newPill.textContent = unread + ' baru';
                        newPill.classList.remove('hidden');
                    } else {
                        newPill.classList.add('hidden');
                    }
                }
                if (markAllBtn) {
                    markAllBtn.classList.toggle('hidden', unread <= 0);
                }
                if (!listEl) return;

                if (items.length === 0) {
                    listEl.innerHTML = '<div class="py-10 text-center text-xs text-slate-400">Belum ada notifikasi dari Admin Sekolah.</div>';
                    return;
                }

                listEl.innerHTML = items.map(function (it) {
                    const cat = it.category || 'akademik';
                    const catCls = 'smk-notif-' + cat;
                    const catColor = cat === 'kegiatan_sekolah' ? '#22C55E' : (cat === 'administrasi' ? '#F59E0B' : (cat === 'penting' ? '#EF4444' : '#0EA5E9'));
                    const readCls = it.is_read ? 'border-slate-100 opacity-75' : 'border-blue-200/80 shadow-2xs';
                    return (
                        '<button type="button" data-notif-id="' + esc(it.id) + '" class="w-full text-left rounded-xl p-3 border transition cursor-pointer ' + catCls + ' ' + readCls + '">' +
                            '<div class="flex items-center justify-between gap-2 mb-1">' +
                                '<span class="text-[10px] font-extrabold uppercase tracking-wider" style="color:' + catColor + '">' + esc(it.category_label || 'Pengumuman') + '</span>' +
                                '<span class="text-[10px] text-slate-400">' + esc(it.time_ago || '') + '</span>' +
                            '</div>' +
                            '<p class="text-xs font-bold text-slate-900 leading-snug">' + esc(it.title) + '</p>' +
                            (it.body ? '<p class="text-[11px] text-slate-600 mt-1 line-clamp-2 leading-relaxed">' + esc(it.body) + '</p>' : '') +
                        '</button>'
                    );
                }).join('');

                listEl.querySelectorAll('button[data-notif-id]').forEach(function (el) {
                    el.addEventListener('click', function () {
                        const id = Number(el.getAttribute('data-notif-id'));
                        if (window.SmkNotifications && id) {
                            window.SmkNotifications.markRead(id);
                        }
                    });
                });
            }

            if (window.SmkNotifications && typeof window.SmkNotifications.subscribe === 'function') {
                window.SmkNotifications.subscribe(render);
            }
        })();
    </script>

</body>
</html>
