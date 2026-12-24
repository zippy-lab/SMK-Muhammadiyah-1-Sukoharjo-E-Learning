<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Profil & Akademik Siswa - SMK Mutuharjo Learning</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    @include('partials.animations')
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
    <style>
        html, body {
            overflow-x: hidden;
            overflow-y: visible !important;
            height: auto !important;
        }
        html.avatar-scroll-lock,
        body.avatar-scroll-lock {
            overflow: hidden !important;
            overscroll-behavior: none !important;
        }
        /* KUNCI STRUKTUR 2-KOLOM PORTAL SISWA EKSPLISIT */
        .portal-layout-container {
            position: relative;
            max-width: 1280px;
            width: 100%;
            margin: 0 auto;
            padding: 24px;
            box-sizing: border-box;
        }
        .portal-sidebar-aside {
            width: 100%;
            position: static;
        }
        .portal-main-content {
            width: 100%;
        }
        @media (min-width: 1024px) {
            .portal-layout-container {
                display: flex;
                flex-direction: row;
                align-items: flex-start;
                gap: 24px;
            }
            .portal-sidebar-aside {
                position: fixed !important;
                top: 24px !important;
                left: max(24px, calc((100vw - 1280px) / 2 + 24px)) !important;
                width: 260px !important;
                height: calc(100vh - 48px) !important;
                max-height: calc(100vh - 48px) !important;
                z-index: 40 !important;
                overflow: hidden !important;
            }
            .portal-main-content {
                margin-left: 284px !important; /* 260px width + 24px gap */
                flex: 1 1 0% !important;
                min-width: 0 !important;
                width: calc(100% - 284px) !important;
            }
        }
        /* Sembunyikan scrollbar bawaan browser secara global namun konten tetap dapat di-scroll secara fungsional */
        ::-webkit-scrollbar {
            width: 0px !important;
            height: 0px !important;
            background: transparent !important;
            display: none !important;
        }
        * {
            -ms-overflow-style: none !important;
            scrollbar-width: none !important;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased font-sans">

    <!-- OVERALL SPLIT-SCREEN LAYOUT -->
    <div class="w-full bg-slate-50 flex flex-col items-center">

        <!-- Main Split Container: Expanded to max-w-7xl / 1440px for comfortable fit -->
        <div class="portal-layout-container w-full max-w-7xl mx-auto flex flex-col lg:flex-row items-start gap-4 lg:gap-6 p-4 md:p-6">
            
            <!-- MOBILE TOP BAR (Hamburger 3-baris di kiri + Nama Menu Terpilih) -->
            <div class="w-full lg:hidden bg-white rounded-2xl border border-slate-200 shadow-xs px-3.5 py-2.5 flex items-center justify-between gap-3 sticky top-3 z-30">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button"
                            id="mobileSidebarToggleBtn"
                            onclick="toggleMobileSidebar()"
                            class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-blue-50 text-slate-700 hover:text-blue-600 flex items-center justify-center shrink-0 transition-colors cursor-pointer"
                            aria-label="Buka Menu">
                        <svg id="mobileMenuHamburgerIcon" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg id="mobileMenuCloseIcon" class="w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                    <span id="mobileActiveMenuTitle" class="text-sm font-extrabold text-slate-800 truncate">
                        Profil Saya
                    </span>
                </div>
                <a href="{{ route('home') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700 px-2.5 py-1.5 rounded-lg bg-blue-50 shrink-0">
                    Beranda
                </a>
            </div>

            @php
                $profileStudent = Auth::check() ? Auth::user()->studentProfile : null;
                $profileTeacher = Auth::check() ? Auth::user()->teacherProfile : null;
                $isFemaleAvatar = Auth::check() && (Auth::user()->gender === 'P' || ($profileStudent && $profileStudent->gender === 'P') || ($profileTeacher && $profileTeacher->gender === 'P'));
                $avatarStorageKey = Auth::check() ? ('smk_mutuharjo_avatar_v2_user_' . Auth::id()) : 'smk_mutuharjo_avatar_v2';
            @endphp

            <!-- MOBILE SIDEBAR BACKDROP OVERLAY -->
            <div id="mobileSidebarBackdrop"
                 onclick="toggleMobileSidebar(true)"
                 class="fixed inset-0 bg-slate-900/45 backdrop-blur-[1px] z-40 hidden lg:hidden transition-opacity duration-200"></div>

            <!-- 1. LEFT SIDEBAR (Slide-over Left Drawer on Mobile, Sticky Sidebar on Desktop) -->
            <aside id="studentSidebarAside" class="portal-sidebar-aside hidden lg:flex fixed inset-y-0 left-0 w-[82%] max-w-[300px] z-50 lg:static lg:w-64 lg:max-w-none shrink-0 lg:sticky lg:top-6 lg:z-20 bg-white rounded-r-3xl lg:rounded-[2rem] shadow-2xl lg:shadow-sm border-r lg:border border-slate-200 p-4 flex-col justify-between h-full lg:h-[calc(100vh-3rem)] overflow-y-auto lg:overflow-hidden">
                
                <div>
                    <!-- Mobile Drawer Top Bar & Profile Card (Hanya tampil di HP/Tablet < lg) -->
                    <div class="lg:hidden mb-4">
                        <div class="flex items-center justify-between gap-2 mb-4">
                            <button type="button"
                                    onclick="toggleMobileSidebar(true)"
                                    class="w-8 h-8 rounded-full border border-slate-200 bg-white hover:bg-slate-100 text-slate-600 flex items-center justify-center transition-colors cursor-pointer shrink-0"
                                    aria-label="Tutup Menu">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                            <div class="px-3 py-1 rounded-full bg-slate-900 text-white text-[10px] font-bold flex items-center gap-1.5 shadow-xs">
                                <svg class="w-3 h-3 text-amber-400 fill-amber-400 shrink-0" viewBox="0 0 24 24"><path d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z"/></svg>
                                <span>{{ optional(optional(Auth::user())->studentProfile)->class_name ?? 'XI PPLG 1' }}</span>
                            </div>
                            <a href="{{ url('/hubungi-admin') }}"
                               class="w-8 h-8 rounded-full border border-slate-200 bg-white hover:bg-blue-50 text-slate-600 hover:text-blue-600 flex items-center justify-center transition-colors shrink-0 text-xs font-bold"
                               title="Bantuan">
                                ?
                            </a>
                        </div>

                        <!-- Mobile User Summary Card -->
                        <div class="flex items-center gap-3 mb-3 px-0.5">
                            <div class="w-12 h-12 rounded-2xl overflow-hidden bg-[#cbe5fd] border-2 border-white ring-1 ring-slate-200 shadow-xs shrink-0 relative">
                                <div class="relative w-full h-full pointer-events-none select-none" style="{{ $isFemaleAvatar ? 'transform: scale(1.95); transform-origin: 50% 0%;' : 'transform: scale(1.68); transform-origin: 50% 2%;' }}">
                                    <img src="{{ $isFemaleAvatar ? '/assets/avatars/cewe/base.png' : '/assets/avatars/cowo/base.png' }}"
                                         alt="Avatar"
                                         class="{{ $isFemaleAvatar ? 'hidden' : 'relative z-10 w-full h-full object-contain' }}" />
                                    <img id="drawerAvatarExpr"
                                         src="{{ $isFemaleAvatar ? '/assets/avatars/cewe/ekspresi/ekspresi-siswi-senyum.png' : '/assets/avatars/cowo/ekspresi/ekspresi-senyum.png' }}"
                                         alt="Ekspresi"
                                         class="absolute {{ $isFemaleAvatar ? 'z-30' : 'z-20' }} object-contain"
                                         style="{{ $isFemaleAvatar ? 'width: 26.5%; left: 36.8%; top: 14.2%;' : 'width: 28%; left: 35.5%; top: 14%;' }}" />
                                    <img id="drawerAvatarHair"
                                         src="{{ $isFemaleAvatar ? '/assets/avatars/cewe/hijab/Figur dasar bersyal dengan bendera-4.png' : '/assets/avatars/cowo/rambut/rambut-belah-samping.png' }}"
                                         alt="{{ $isFemaleAvatar ? 'Hijab' : 'Rambut' }}"
                                         class="absolute {{ $isFemaleAvatar ? 'z-20' : 'z-30' }} object-contain"
                                         style="{{ $isFemaleAvatar ? 'width: 68%; left: 16.35%; top: 1%; max-width: none; height: auto;' : 'width: 52%; left: 24%; top: -12.5%;' }}" />
                                    <img id="drawerAvatarGlasses"
                                         src="{{ $isFemaleAvatar ? '/assets/avatars/cewe/kacamata/Bingkai kacamata oval rose gold transparan-1.png' : '/assets/avatars/cowo/kacamata/kacamata-bulat-hitam.png' }}"
                                         alt="Kacamata"
                                         class="absolute z-40 object-contain hidden"
                                         style="{{ $isFemaleAvatar ? 'width: 30.5%; left: 34.85%; top: 10.6%;' : 'width: 35%; left: 31.2%; top: 10.2%;' }}" />
                                </div>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-extrabold text-slate-900 truncate">{{ auth()->user()->name ?? 'Siswa' }}</p>
                                <p class="text-[11px] text-slate-500 font-medium truncate">{{ optional(optional(Auth::user())->studentProfile)->major ?? 'PPLG' }} • Siswa Aktif</p>
                                <button type="button" onclick="toggleMobileSidebar(true); openAvatarModal();" class="text-[11px] font-bold text-amber-600 hover:text-amber-700 mt-0.5 cursor-pointer">
                                    Edit Avatar
                                </button>
                            </div>
                        </div>

                        <!-- Mobile Mini Stats Box -->
                        <div class="grid grid-cols-3 gap-1 rounded-xl border border-slate-200 bg-slate-50/70 px-2 py-2 text-center">
                            <div>
                                <p class="text-xs font-extrabold text-slate-900">96%</p>
                                <p class="text-[9.5px] text-slate-500 font-medium">Kehadiran</p>
                            </div>
                            <div class="border-x border-slate-200">
                                <p class="text-xs font-extrabold text-slate-900">2 Aktif</p>
                                <p class="text-[9.5px] text-slate-500 font-medium">Tugas</p>
                            </div>
                            <div>
                                <p class="text-xs font-extrabold text-slate-900">3</p>
                                <p class="text-[9.5px] text-slate-500 font-medium">Medali</p>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Kembali ke Beranda (Biru Interaktif di dalam Sidebar) -->
                    <a href="{{ route('home') }}" class="group mb-4 lg:mb-5 w-full bg-blue-600 hover:bg-blue-700 active:scale-95 text-white font-semibold text-xs px-4 py-2.5 lg:py-3 rounded-2xl flex items-center justify-center gap-2.5 shadow-sm shadow-blue-500/20 hover:shadow-md hover:shadow-blue-500/30 transition-all duration-200 cursor-pointer">
                        <span class="w-5 h-5 rounded-lg bg-white/20 flex items-center justify-center transition-transform duration-200 group-hover:-translate-x-1">
                            <svg class="w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                        </span>
                        <span>Kembali ke Beranda</span>
                    </a>

                    <h3 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 px-4">
                        Menu Siswa
                    </h3>
                    
                    <div class="flex flex-col gap-2">
                        <!-- "Profil Saya" -->
                        <button type="button" id="btnNavProfil" onclick="switchStudentTab('profil')" class="w-full text-left bg-blue-50 text-blue-700 font-bold rounded-2xl px-4 py-3.5 flex items-center justify-between border-l-4 border-blue-600 cursor-pointer transition-colors">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                <span class="text-sm">Profil Saya</span>
                            </div>
                        </button>

                        <!-- "Portofolio Belajar" -->
                        <button type="button" id="btnNavPortofolio" onclick="switchStudentTab('portofolio')" class="w-full text-left text-slate-600 hover:bg-slate-50 hover:text-slate-900 rounded-2xl px-4 py-3.5 flex items-center justify-between font-medium cursor-pointer transition-colors">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                </svg>
                                <span class="text-sm">Portofolio Belajar</span>
                            </div>
                        </button>

                        <!-- "Riwayat Belajar" -->
                        <button type="button" id="btnNavRiwayat" onclick="switchStudentTab('riwayat')" class="w-full text-left text-slate-600 hover:bg-slate-50 hover:text-slate-900 rounded-2xl px-4 py-3.5 flex items-center justify-between font-medium cursor-pointer transition-colors">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span class="text-sm">Riwayat Belajar</span>
                            </div>
                        </button>

                        <!-- "Jadwal Pelajaran" -->
                        <button type="button" id="btnNavJadwal" onclick="switchStudentTab('jadwal')" class="w-full text-left text-slate-600 hover:bg-slate-50 hover:text-slate-900 rounded-2xl px-4 py-3.5 flex items-center justify-between font-medium cursor-pointer transition-colors">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span class="text-sm">Jadwal Pelajaran</span>
                            </div>
                        </button>

                        @php
                            $sidebarActiveTaskCount = 0;
                            try {
                                if (auth()->check() && \Illuminate\Support\Facades\Schema::hasTable('assignments')) {
                                    $uId = auth()->id();
                                    $enrollClass = \Illuminate\Support\Facades\DB::table('student_enrollments as se')
                                        ->join('class_groups as cg', 'cg.id', '=', 'se.class_group_id')
                                        ->where('se.student_user_id', $uId)
                                        ->where('se.status', 'active')
                                        ->value('cg.name') ?: 'X RPL 1';
                                    $allAssigns = \Illuminate\Support\Facades\DB::table('assignments')
                                        ->where('status', '!=', 'draft')
                                        ->get();
                                    $newSubMap = \Illuminate\Support\Facades\Schema::hasTable('assignment_submissions')
                                        ? \Illuminate\Support\Facades\DB::table('assignment_submissions')->where('student_user_id', $uId)->get()->keyBy('assignment_id')
                                        : collect();
                                    $oldSubMap = \Illuminate\Support\Facades\DB::table('submissions')->where('student_user_id', $uId)->get()->keyBy('assignment_id');
                                    foreach ($allAssigns as $aa) {
                                        $targets = array_values(array_filter(array_map('trim', explode(',', (string) ($aa->class_names ?? '')))));
                                        if (!empty($targets) && !in_array($enrollClass, $targets, true)) continue;
                                        $ns = $newSubMap->get($aa->id);
                                        $os = $oldSubMap->get($aa->id);
                                        $st = $ns ? ($ns->status ?: 'draft') : ($os ? (($os->graded_at || $os->score !== null) ? ((int) ($os->score ?? 100) >= 75 ? 'approved' : 'rejected') : 'submitted') : 'draft');
                                        if (in_array($st, ['draft', 'rejected'], true)) {
                                            $sidebarActiveTaskCount++;
                                        }
                                    }
                                }
                            } catch (\Throwable $e) {
                                $sidebarActiveTaskCount = 0;
                            }
                        @endphp
                        <!-- "Tugas" -->
                        <button type="button" id="btnNavTugas" onclick="switchStudentTab('tugas')" class="w-full text-left text-slate-600 hover:bg-slate-50 hover:text-slate-900 rounded-2xl px-4 py-3.5 flex items-center justify-between font-medium cursor-pointer transition-colors">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                                </svg>
                                <span class="text-sm">Tugas</span>
                            </div>
                            @if($sidebarActiveTaskCount > 0)
                                <span class="bg-amber-100 text-amber-700 text-[10px] font-bold px-2 py-0.5 rounded-full" id="sidebarTugasBadge">
                                    {{ $sidebarActiveTaskCount }} Aktif
                                </span>
                            @endif
                        </button>

                        <!-- "Pencapaian (Medali)" -->
                        <button type="button" id="btnNavMedali" onclick="switchStudentTab('medali')" class="w-full text-left text-slate-600 hover:bg-slate-50 hover:text-slate-900 rounded-2xl px-4 py-3.5 flex items-center justify-between font-medium cursor-pointer transition-colors">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                                </svg>
                                <span class="text-sm">Pencapaian (Medali)</span>
                            </div>
                            <span class="flex items-center gap-1 text-xs font-bold text-slate-700 bg-slate-100 px-2 py-0.5 rounded-full" id="sidebarMedaliBadge">
                                <svg class="w-3.5 h-3.5 text-amber-500 fill-amber-500 inline" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z" /></svg>
                                <span>3</span>
                            </span>
                        </button>
                    </div>
                </div>

                <!-- Bottom Menu Group (Menempel di Bawah) -->
                <div class="pt-3 border-t border-slate-100 mt-4">
                    <!-- "Pengaturan Akun" -->
                    <button type="button" id="btnNavPengaturan" onclick="switchStudentTab('pengaturan')" class="w-full text-left text-slate-600 hover:bg-slate-50 hover:text-slate-900 rounded-2xl px-4 py-3 flex items-center justify-between font-medium transition-colors text-sm cursor-pointer">
                        <span class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span>Pengaturan Akun</span>
                        </span>
                    </button>
                    <form method="POST" action="{{ route('logout') }}" class="lg:hidden mt-1">
                        @csrf
                        <button type="submit" class="w-full text-left text-rose-600 hover:bg-rose-50 rounded-2xl px-4 py-3 flex items-center gap-3 font-semibold transition-colors text-sm cursor-pointer">
                            <svg class="w-5 h-5 text-rose-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>

            </aside>

            <!-- RIGHT MAIN CONTENT: fills remaining space (flex-1 min-w-0 w-full relative z-10) -->
            <main class="portal-main-content flex-1 min-w-0 w-full relative z-10 flex flex-col gap-6">
                <!-- ================= TAB CONTENT 1: PROFIL SAYA ================= -->
                <div id="tabContentProfil" class="w-full min-w-0 max-w-full flex flex-col gap-6" style="display: flex; flex-direction: column; gap: 1.5rem;">
                
                <!-- 1. SPLIT TOP HERO SECTION: GREETING BANNER & DETAILED PROFILE CARD -->
                <div class="flex flex-col xl:flex-row gap-6 mb-2 items-start">
                    
                    <!-- LEFT COLUMN: CLEAN BLUE-WHITE HERO BANNER -->
                    <div class="w-full xl:flex-1 min-w-0 bg-gradient-to-br from-white via-[#eff6ff] to-[#dbeafe] border border-blue-200/70 rounded-2xl sm:rounded-3xl p-4 sm:px-7 sm:py-4 relative overflow-hidden flex flex-col sm:flex-row items-center justify-between gap-3 sm:gap-5 shadow-sm min-h-0 sm:h-[176px]">
                        <!-- Subtle Clean Geometric Accents -->
                        <div class="absolute -top-10 right-10 w-28 h-28 rounded-full border-[10px] border-blue-200/50 pointer-events-none"></div>
                        <div class="absolute -top-6 right-52 w-20 h-20 rounded-full border-[8px] border-blue-200/40 pointer-events-none"></div>
                        <div class="absolute -bottom-14 right-20 w-44 h-44 rounded-full bg-blue-200/35 pointer-events-none"></div>

                        <!-- Left Content: Vertically Centered Greeting & Bottom Status -->
                        <div class="relative z-10 flex flex-col justify-between self-stretch gap-2 sm:gap-3 text-left w-full sm:max-w-md">
                            <div class="my-auto">
                                <h2 class="text-lg sm:text-2xl font-extrabold text-slate-900 mb-1 flex items-center gap-1.5 sm:gap-2 tracking-tight">
                                    <span>Hi, {{ auth()->user()->name ?? 'Rizky' }}</span>
                                    <span class="wave-emoji text-lg sm:text-xl">👋</span>
                                </h2>
                                <p class="text-slate-600 text-xs sm:text-[13px] leading-relaxed">
                                    Selamat datang kembali! Mari lanjutkan pembelajaranmu hari ini dan raih prestasimu.
                                </p>
                            </div>

                            <!-- Bottom Status Pill -->
                            <div class="flex items-center gap-1.5 sm:gap-2 text-[11px] sm:text-xs text-blue-700 font-semibold">
                                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                <span>Status Siswa: Aktif (Semester Ganjil)</span>
                            </div>
                        </div>

                        <!-- Right Visual: Jumping Mascot + Custom Celebratory & Academic Scene Elements -->
                        <div class="relative z-10 flex items-center justify-center shrink-0">
                            <div class="w-24 h-24 sm:w-36 sm:h-36 lg:w-40 lg:h-40 relative flex items-center justify-center">
                                <!-- Soft Spotlight Backdrop Behind Jumping Mascot -->
                                <div class="absolute inset-2 sm:inset-4 rounded-full bg-white/70 pointer-events-none shadow-inner"></div>
                                <div class="absolute inset-4 sm:inset-6 rounded-full border border-blue-300/60 border-dashed pointer-events-none"></div>

                                <!-- Motion / Jump Arcs Beneath Feet -->
                                <svg class="absolute -bottom-1 inset-x-4 sm:inset-x-6 w-20 sm:w-36 h-7 sm:h-10 text-blue-400/70 pointer-events-none" viewBox="0 0 140 40" fill="none">
                                    <path d="M22 14 Q70 34 118 14" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-dasharray="6 6"/>
                                    <path d="M38 24 Q70 38 102 24" stroke="rgba(59,130,246,0.35)" stroke-width="2" stroke-linecap="round"/>
                                </svg>

                                <!-- Celebratory Sparkle Stars -->
                                <svg class="absolute -left-2 sm:-left-3 top-3 sm:top-5 w-4 h-4 sm:w-6 sm:h-6 text-amber-400 drop-shadow-xs pointer-events-none animate-pulse" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 2L14.2 9.8L22 12L14.2 14.2L12 22L9.8 14.2L2 12L9.8 9.8L12 2Z"/>
                                </svg>
                                <svg class="absolute right-0 top-2 sm:top-3 w-3 h-3 sm:w-4 sm:h-4 text-blue-500/70 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 2L14.2 9.8L22 12L14.2 14.2L12 22L9.8 14.2L2 12L9.8 9.8L12 2Z"/>
                                </svg>

                                <!-- Floating Frosted Academic Icons (Book & Trophy/Star) -->
                                <div class="absolute -left-3 sm:-left-5 bottom-5 sm:bottom-8 z-20 w-7 h-7 sm:w-9 sm:h-9 rounded-lg sm:rounded-xl bg-white/90 backdrop-blur-sm border border-blue-100 shadow-sm flex items-center justify-center -rotate-12 pointer-events-none">
                                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                    </svg>
                                </div>
                                <div class="absolute -right-1 sm:-right-2 bottom-6 sm:bottom-10 z-20 w-6 h-6 sm:w-8 sm:h-8 rounded-lg sm:rounded-xl bg-white/90 backdrop-blur-sm border border-amber-200 shadow-sm flex items-center justify-center rotate-12 pointer-events-none">
                                    <svg class="w-3 h-3 sm:w-4 sm:h-4 text-amber-500" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l7.1-1.01L12 2z"/>
                                    </svg>
                                </div>

                                <!-- Confetti Accents -->
                                <span class="absolute left-3 bottom-3 w-2.5 h-1 rounded-full bg-amber-400/80 rotate-45 pointer-events-none"></span>
                                <span class="absolute right-5 top-12 w-2 h-2 rounded-full bg-blue-400/70 pointer-events-none"></span>

                                <!-- Jumping Graduation Owl Mascot -->
                                <img src="/images/owl-hero-jump.png"
                                     alt="Maskot Siswa SMK Mutuharjo"
                                     class="relative z-10 w-full h-full object-contain drop-shadow-[0_12px_18px_rgba(37,99,235,0.2)] select-none pointer-events-none hover:scale-105 transition-transform duration-300" />
                            </div>
                        </div>
                    </div>

                    <!-- RIGHT COLUMN: THE DETAILED PROFILE CARD (COMPACT MATCHING HERO HEIGHT) -->
                    <div class="w-full xl:w-80 bg-white rounded-2xl sm:rounded-3xl shadow-sm p-4 flex flex-col justify-between gap-2.5 border border-slate-100 flex-shrink-0 sm:h-[176px]">
                        
                        <!-- Top Row: Avatar + Identity & Info -->
                        <div class="flex items-center gap-3.5 min-w-0">
                            <!-- Avatar Area with Circular Wrapper & Edit Overlay -->
                            <div class="relative shrink-0">
                                <div class="w-16 h-16 relative group rounded-full overflow-hidden border-2 border-white shadow-sm bg-[#cbe5fd] flex-shrink-0 ring-2 ring-slate-100">
                                    <div id="cardAvatarStage" class="relative w-full h-full pointer-events-none select-none transition-transform duration-200" style="{{ $isFemaleAvatar ? 'transform: scale(1.95); transform-origin: 50% 0%;' : 'transform: scale(1.68); transform-origin: 50% 2%;' }}">
                                        <img id="currentProfileBase"
                                             src="{{ $isFemaleAvatar ? '/assets/avatars/cewe/base.png' : '/assets/avatars/cowo/base.png' }}"
                                             alt="Avatar"
                                             class="{{ $isFemaleAvatar ? 'hidden' : 'relative z-10 w-full h-full object-contain' }}" />
                                        <img id="currentProfileExpr"
                                             src="{{ $isFemaleAvatar ? '/assets/avatars/cewe/ekspresi/ekspresi-siswi-senyum.png' : '/assets/avatars/cowo/ekspresi/ekspresi-senyum.png' }}"
                                             alt="Ekspresi"
                                             class="absolute {{ $isFemaleAvatar ? 'z-30' : 'z-20' }} object-contain transition-opacity duration-200"
                                             style="{{ $isFemaleAvatar ? 'width: 26.5%; left: 36.8%; top: 14.2%;' : 'width: 28%; left: 35.5%; top: 14%;' }}" />
                                        <img id="currentProfileHair"
                                             src="{{ $isFemaleAvatar ? '/assets/avatars/cewe/hijab/Figur dasar bersyal dengan bendera-4.png' : '/assets/avatars/cowo/rambut/rambut-belah-samping.png' }}"
                                             alt="{{ $isFemaleAvatar ? 'Hijab' : 'Rambut' }}"
                                             class="absolute {{ $isFemaleAvatar ? 'z-20' : 'z-30' }} object-contain transition-opacity duration-200"
                                             style="{{ $isFemaleAvatar ? 'width: 68%; left: 16.35%; top: 1%; max-width: none; height: auto;' : 'width: 52%; left: 24%; top: -12.5%; filter: drop-shadow(0 3px 4px rgba(0,0,0,0.18));' }}" />
                                        <img id="currentProfileGlasses"
                                             src="{{ $isFemaleAvatar ? '/assets/avatars/cewe/kacamata/Bingkai kacamata oval rose gold transparan-1.png' : '/assets/avatars/cowo/kacamata/kacamata-bulat-hitam.png' }}"
                                             alt="Kacamata"
                                             class="absolute z-40 object-contain transition-opacity duration-200 hidden"
                                             style="{{ $isFemaleAvatar ? 'width: 30.5%; left: 34.85%; top: 10.6%;' : 'width: 35%; left: 31.2%; top: 10.2%; filter: drop-shadow(0 2px 3px rgba(0,0,0,0.22));' }}" />
                                    </div>
                                </div>
                                
                                <!-- Pencil Edit Overlay Button -->
                                <button type="button" 
                                        onclick="openAvatarModal()" 
                                        class="absolute -bottom-0.5 -right-0.5 z-10 w-6 h-6 rounded-full bg-blue-600 hover:bg-blue-700 text-white flex items-center justify-center shadow-md border-2 border-white transition hover:scale-110 active:scale-95 cursor-pointer" 
                                        title="Edit Avatar">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                    </svg>
                                </button>
                            </div>

                            <!-- Name, NISN & Compact Meta -->
                            <div class="min-w-0 flex-1 flex flex-col gap-1">
                                <div class="min-w-0">
                                    <h2 class="text-sm sm:text-base font-bold text-slate-900 tracking-tight leading-tight truncate">
                                        {{ auth()->user()->name ?? 'Rizky Pratama' }}
                                    </h2>
                                    <p class="text-[11px] text-slate-500">
                                        NISN: <span class="font-semibold text-slate-700">{{ $profileStudent?->national_student_number ?? '0081234567' }}</span>
                                    </p>
                                </div>
                                <div class="grid grid-cols-2 gap-2 pt-1 border-t border-slate-100 text-[10px]">
                                    <div class="flex flex-col min-w-0">
                                        <span class="text-slate-400">Tahun Ajaran</span>
                                        <span class="font-semibold text-slate-800 truncate">2026/2027</span>
                                    </div>
                                    <div class="flex flex-col min-w-0">
                                        <span class="text-slate-400">Wali Kelas</span>
                                        <span class="font-semibold text-slate-800 truncate" title="Budi, S.Kom">Budi, S.Kom</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Bottom Blue Box (No. Absen & Kelas) -->
                        <div class="w-full bg-blue-600 rounded-xl py-2 px-3 grid grid-cols-2 gap-2 text-white text-center shadow-inner">
                            <div class="border-r border-blue-500/50 flex flex-col leading-tight">
                                <span class="text-[9.5px] text-blue-200">No. Absen</span>
                                <span class="font-bold text-sm">12</span>
                            </div>
                            <div class="flex flex-col leading-tight">
                                <span class="text-[9.5px] text-blue-200">Kelas</span>
                                <span class="font-bold text-sm">X RPL 1</span>
                            </div>
                        </div>

                    </div>

                </div>

                <!-- 2. "JADWAL HARI INI" (Today's Classes) -->
                <section>
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                        <h2 class="text-sm font-bold text-slate-800">Jadwal Hari Ini</h2>
                        <span id="profilTodayScheduleDayLabel" class="text-[11px] font-semibold text-blue-600 bg-blue-50 border border-blue-100 px-2.5 py-1 rounded-full">
                            Memuat jadwal...
                        </span>
                    </div>
                    <div id="profilTodayScheduleGrid" class="grid grid-cols-1 sm:grid-cols-[repeat(auto-fit,minmax(220px,1fr))] gap-4 mb-2">
                        
                        <!-- Card 1: Pemrograman Web -->
                        <div class="bg-white rounded-3xl p-5 border border-slate-200 hover:border-blue-300 hover:shadow-md transition-all group cursor-pointer">
                            <div class="h-12 w-full bg-blue-50 rounded-xl mb-4 flex items-center justify-center text-blue-500 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
                                </svg>
                            </div>
                            <h3 class="font-bold text-slate-900 group-hover:text-blue-600 transition-colors">Pemrograman Web</h3>
                            <p class="text-xs text-slate-500 mt-1 flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                08.00 - 10.00 WIB
                            </p>
                            <div class="mt-4 flex items-center gap-2 border-t border-slate-100 pt-3">
                                <div class="w-6 h-6 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center text-[10px] font-bold">B</div>
                                <span class="text-xs font-medium text-slate-700">Budi Santoso, S.Kom</span>
                            </div>
                        </div>

                        <!-- Card 2: Basis Data -->
                        <div class="bg-white rounded-3xl p-5 border border-slate-200 hover:border-blue-300 hover:shadow-md transition-all group cursor-pointer">
                            <div class="h-12 w-full bg-indigo-50 rounded-xl mb-4 flex items-center justify-center text-indigo-500 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/>
                                </svg>
                            </div>
                            <h3 class="font-bold text-slate-900 group-hover:text-blue-600 transition-colors">Basis Data & SQL</h3>
                            <p class="text-xs text-slate-500 mt-1 flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                10.15 - 12.15 WIB
                            </p>
                            <div class="mt-4 flex items-center gap-2 border-t border-slate-100 pt-3">
                                <div class="w-6 h-6 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center text-[10px] font-bold">S</div>
                                <span class="text-xs font-medium text-slate-700">Siti Aminah, S.Pd</span>
                            </div>
                        </div>

                        <!-- Card 3: PBO Java -->
                        <div class="bg-white rounded-3xl p-5 border border-slate-200 hover:border-blue-300 hover:shadow-md transition-all group cursor-pointer">
                            <div class="h-12 w-full bg-cyan-50 rounded-xl mb-4 flex items-center justify-center text-cyan-500 group-hover:bg-cyan-600 group-hover:text-white transition-colors">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                            </div>
                            <h3 class="font-bold text-slate-900 group-hover:text-blue-600 transition-colors">PBO (Java Dasar)</h3>
                            <p class="text-xs text-slate-500 mt-1 flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                13.00 - 15.00 WIB
                            </p>
                            <div class="mt-4 flex items-center gap-2 border-t border-slate-100 pt-3">
                                <div class="w-6 h-6 rounded-full bg-cyan-100 text-cyan-700 flex items-center justify-center text-[10px] font-bold">B</div>
                                <span class="text-xs font-medium text-slate-700">Budi Santoso, S.Kom</span>
                            </div>
                        </div>

                    </div>
                </section>

                <!-- 3. SPLIT BOTTOM SECTION: ATTENDANCE & TASKS -->
                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                    
                    <!-- LEFT COLUMN (Span 2): Ringkasan Kehadiran Semester Ini -->
                    <div class="xl:col-span-2 bg-white rounded-3xl p-6 border border-slate-200 shadow-sm flex flex-col justify-between">
                        <div>
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-6">
                                <h3 class="text-sm font-bold text-slate-800">Ringkasan Kehadiran Semester Ini</h3>
                                <span class="text-[11px] font-semibold text-blue-600 bg-blue-50 px-2.5 py-1 rounded-full shrink-0">
                                    Semester Ganjil 2026/2027
                                </span>
                            </div>

                            <!-- 4 Circular Stats Row -->
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 py-2">
                                
                                <!-- Stat 1: Hadir -->
                                <div class="flex flex-col items-center text-center">
                                    <div class="w-20 h-20 rounded-full border-8 border-emerald-400 flex items-center justify-center text-xl font-extrabold text-slate-800 mb-2 shadow-xs">
                                        46
                                    </div>
                                    <span class="text-[11px] uppercase font-bold text-slate-700">Hadir</span>
                                    <span class="text-[10px] text-emerald-600 font-semibold">95.8% Rate</span>
                                </div>

                                <!-- Stat 2: Izin -->
                                <div class="flex flex-col items-center text-center">
                                    <div class="w-20 h-20 rounded-full border-8 border-blue-400 flex items-center justify-center text-xl font-extrabold text-slate-800 mb-2 shadow-xs">
                                        2
                                    </div>
                                    <span class="text-[11px] uppercase font-bold text-slate-700">Izin</span>
                                    <span class="text-[10px] text-blue-600 font-semibold">Dispensasi</span>
                                </div>

                                <!-- Stat 3: Sakit -->
                                <div class="flex flex-col items-center text-center">
                                    <div class="w-20 h-20 rounded-full border-8 border-amber-400 flex items-center justify-center text-xl font-extrabold text-slate-800 mb-2 shadow-xs">
                                        0
                                    </div>
                                    <span class="text-[11px] uppercase font-bold text-slate-700">Sakit</span>
                                    <span class="text-[10px] text-amber-600 font-semibold">Nihil</span>
                                </div>

                                <!-- Stat 4: Alpa -->
                                <div class="flex flex-col items-center text-center">
                                    <div class="w-20 h-20 rounded-full border-8 border-rose-300 flex items-center justify-center text-xl font-extrabold text-slate-800 mb-2 shadow-xs">
                                        0
                                    </div>
                                    <span class="text-[11px] uppercase font-bold text-slate-700">Alpa</span>
                                    <span class="text-[10px] text-rose-500 font-semibold">Tertib</span>
                                </div>

                            </div>
                        </div>

                        <!-- Micro Summary Footer inside Attendance Box -->
                        <div class="mt-6 pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500">
                            <span>Total Pertemuan Pembelajaran: <strong class="text-slate-800 font-semibold">48 Sesi</strong></span>
                            <span class="text-emerald-600 font-medium flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                Memenuhi Syarat Ujian
                            </span>
                        </div>
                    </div>

                    <!-- RIGHT COLUMN (Span 1): Tugas & Evaluasi Mendatang -->
                    <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-4">
                                <h3 class="text-sm font-bold text-slate-800">Tugas Terdekat</h3>
                                <button type="button" onclick="switchStudentTab('tugas')" class="text-[11px] font-semibold text-blue-600 hover:underline cursor-pointer whitespace-nowrap shrink-0">Lihat Semua</button>
                            </div>

                            <div class="space-y-3">
                                <!-- Task 1 -->
                                <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100 hover:border-blue-200 transition-colors">
                                    <div class="flex items-start justify-between gap-2">
                                        <h4 class="text-xs font-bold text-slate-800">Praktik UI/UX Slicing</h4>
                                        <span class="text-[9px] font-bold text-rose-600 bg-rose-50 px-2 py-0.5 rounded shrink-0">H-2</span>
                                    </div>
                                    <p class="text-[11px] text-slate-500 mt-0.5">Pemrograman Web &bull; Budi S.</p>
                                    <div class="mt-2.5 flex flex-wrap items-center justify-between gap-2 text-[10px] text-slate-400">
                                        <span class="whitespace-nowrap">Tenggat: 15 Nov</span>
                                        <button type="button" onclick="switchStudentTab('tugas')" class="text-blue-600 font-semibold hover:underline cursor-pointer whitespace-nowrap shrink-0">Kirim Tugas &rarr;</button>
                                    </div>
                                </div>

                                <!-- Task 2 -->
                                <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100 hover:border-blue-200 transition-colors">
                                    <div class="flex items-start justify-between gap-2">
                                        <h4 class="text-xs font-bold text-slate-800">Relasi Foreign Key 3NF</h4>
                                        <span class="text-[9px] font-bold text-amber-700 bg-amber-50 px-2 py-0.5 rounded shrink-0">H-5</span>
                                    </div>
                                    <p class="text-[11px] text-slate-500 mt-0.5">Basis Data &bull; Siti Aminah</p>
                                    <div class="mt-2.5 flex flex-wrap items-center justify-between gap-2 text-[10px] text-slate-400">
                                        <span class="whitespace-nowrap">Tenggat: 18 Nov</span>
                                        <button type="button" onclick="switchStudentTab('tugas')" class="text-blue-600 font-semibold hover:underline cursor-pointer whitespace-nowrap shrink-0">Kirim Tugas &rarr;</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Info Footer inside task widget -->
                        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400">
                            <span>Sisa 2 Tugas Aktif</span>
                            <span class="text-slate-600 font-medium">Semester Ganjil</span>
                        </div>
                    </div>

                </div>
                </div> <!-- End tabContentProfil -->


                <!-- ================= TAB CONTENT 2: PORTOFOLIO BELAJAR ================= -->
                <div id="tabContentPortofolio" class="w-full min-w-0 max-w-full hidden flex-col gap-8" style="display: none; flex-direction: column; gap: 2rem;">
                    
                    <!-- A. HERO BANNER (Clean Blue-White + Binder Owl Mascot & Portfolio Elements) -->
                    <div class="bg-gradient-to-br from-white via-[#eff6ff] to-[#dbeafe] border border-blue-200/70 rounded-3xl p-6 sm:p-8 shadow-sm relative overflow-hidden flex flex-col sm:flex-row items-center justify-between gap-6">
                        <!-- Subtle Clean Geometric Rings -->
                        <div class="absolute -top-10 right-12 w-32 h-32 rounded-full border-[10px] border-blue-200/50 pointer-events-none"></div>
                        <div class="absolute -bottom-14 right-28 w-44 h-44 rounded-full bg-blue-200/35 pointer-events-none"></div>

                        <!-- Left Content -->
                        <div class="relative z-10 flex-1 text-left w-full">
                            <span class="bg-blue-100/80 border border-blue-200 text-blue-700 text-[10px] font-bold tracking-wider uppercase px-3 py-1 rounded-full inline-block mb-3">
                                DASHBOARD SISWA PPLG
                            </span>
                            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mb-2 tracking-tight">
                                Hi, {{ auth()->user()->name ?? 'Rizky Pratama' }}
                            </h1>
                            <p class="text-sm text-slate-600 max-w-xl mb-5 leading-relaxed">
                                Kumpulan karya terbaik dan progres belajarmu selama di SMK Mutuharjo. Terus kembangkan keterampilan teknologi untuk masa depan industri.
                            </p>
                            <div class="flex flex-wrap gap-3">
                                <button type="button" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs px-4 py-2.5 rounded-xl shadow-xs transition-colors cursor-pointer">
                                    Lihat Nilai Terverifikasi
                                </button>
                                <button 
                                    type="button" 
                                    id="copyPortfolioLinkBtn"
                                    onclick="copyPortfolioLink()"
                                    class="bg-white hover:bg-blue-50 border border-blue-200 text-blue-700 font-semibold text-xs px-4 py-2.5 rounded-xl transition-colors cursor-pointer flex items-center gap-1.5 shadow-2xs"
                                >
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                    </svg>
                                    <span id="copyPortfolioLinkText">Salin Tautan Portofolio</span>
                                </button>
                            </div>
                        </div>

                        <!-- Right Visual: Binder Owl Mascot + Matching Portfolio Elements -->
                        <div class="relative z-10 flex items-center justify-center shrink-0">
                            <div class="w-40 h-40 sm:w-48 sm:h-48 lg:w-52 lg:h-52 relative flex items-center justify-center">
                                <div class="absolute inset-4 rounded-full bg-white/75 shadow-inner pointer-events-none"></div>
                                <div class="absolute inset-6 rounded-full border border-blue-300/60 border-dashed pointer-events-none"></div>

                                <!-- Floating Progress Chart Mini-Card (Matching Binder) -->
                                <div class="absolute -left-4 top-6 z-20 w-9 h-9 rounded-xl bg-white/95 border border-blue-100 shadow-sm flex items-end justify-center gap-0.5 p-2 -rotate-6 pointer-events-none">
                                    <span class="w-1 h-2 bg-blue-300 rounded-xs"></span>
                                    <span class="w-1 h-3 bg-blue-500 rounded-xs"></span>
                                    <span class="w-1 h-4 bg-blue-600 rounded-xs"></span>
                                </div>

                                <!-- Floating Verified Checkmark Badge (Matching Binder) -->
                                <div class="absolute -left-2 bottom-6 z-20 w-7 h-7 rounded-full bg-emerald-500 text-white shadow-sm border-2 border-white flex items-center justify-center pointer-events-none">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>

                                <!-- Floating Gold Medal/Star Badge (Matching Binder) -->
                                <div class="absolute -right-2 top-8 z-20 w-8 h-8 rounded-xl bg-amber-50 border border-amber-200 shadow-sm flex items-center justify-center rotate-12 pointer-events-none">
                                    <svg class="w-4 h-4 text-amber-500" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l7.1-1.01L12 2z"/>
                                    </svg>
                                </div>

                                <!-- Binder Graduation Owl Mascot -->
                                <img src="/images/owl-hero-binder.png"
                                     alt="Maskot Portofolio Siswa SMK Mutuharjo"
                                     class="relative z-10 w-full h-full object-contain drop-shadow-[0_12px_18px_rgba(37,99,235,0.2)] select-none pointer-events-none hover:scale-105 transition-transform duration-300" />
                            </div>
                        </div>
                    </div>

                    <!-- B. 3-COLUMN SUMMARY STATS ROW -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="bg-white rounded-2xl border border-slate-200 p-6 flex flex-col gap-2 shadow-2xs">
                            <span class="text-[10px] font-bold text-slate-400 tracking-wider uppercase font-sans">
                                MODUL SELESAI
                            </span>
                            <div class="text-2xl font-extrabold text-slate-900 mt-0.5">
                                14 Modul
                            </div>
                            <span class="text-xs text-emerald-600 font-medium flex items-center gap-1 mt-1">
                                <svg class="w-3.5 h-3.5 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                                <span>70% kurikulum selesai</span>
                            </span>
                        </div>

                        <div class="bg-white rounded-2xl border border-slate-200 p-6 flex flex-col gap-2 shadow-2xs">
                            <span class="text-[10px] font-bold text-slate-400 tracking-wider uppercase font-sans">
                                RATA-RATA NILAI
                            </span>
                            <div class="text-2xl font-extrabold text-slate-900 mt-0.5">
                                88.5
                            </div>
                            <span class="text-xs text-emerald-600 font-medium flex items-center gap-1 mt-1">
                                <svg class="w-3.5 h-3.5 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                                <span>Predikat Sangat Baik (A)</span>
                            </span>
                        </div>

                        <div class="bg-white rounded-2xl border border-slate-200 p-6 flex flex-col gap-2 shadow-2xs">
                            <span class="text-[10px] font-bold text-slate-400 tracking-wider uppercase font-sans">
                                PORTOFOLIO TERAKREDITASI
                            </span>
                            <div class="text-2xl font-extrabold text-slate-900 mt-0.5">
                                8 Item
                            </div>
                            <span class="text-xs text-emerald-600 font-medium flex items-center gap-1 mt-1">
                                <svg class="w-3.5 h-3.5 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                                <span>Terverifikasi Guru & LSP</span>
                            </span>
                        </div>
                    </div>

                    <!-- C. PORTFOLIO COLLECTION HEADER & FILTER TABS -->
                    <div class="flex flex-col gap-4 mt-2">
                        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2">
                            <div>
                                <h2 class="text-lg font-bold text-slate-900">
                                    Koleksi Portofolio Siswa
                                </h2>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    Arsip terpadu tugas kejuruan, proyek aplikasi, kuis evaluasi, dan sertifikat kompetensi.
                                </p>
                            </div>
                            <span id="portfolioResultCount" class="text-xs text-slate-500">
                                Menampilkan 8 hasil
                            </span>
                        </div>

                        <!-- Filter Pill Bar -->
                        <div class="flex flex-wrap gap-2.5 pt-2" id="portfolioFilterContainer">
                            <button
                                type="button"
                                onclick="filterPortfolio('Semua')"
                                data-filter="Semua"
                                class="portfolio-filter-btn bg-blue-600 text-white rounded-full px-4 py-1.5 text-xs font-semibold shadow-xs transition-colors cursor-pointer"
                            >
                                Semua
                            </button>
                            <button
                                type="button"
                                onclick="filterPortfolio('Tugas')"
                                data-filter="Tugas"
                                class="portfolio-filter-btn bg-white text-slate-600 border border-slate-200 hover:bg-slate-100 rounded-full px-4 py-1.5 text-xs font-medium transition-colors cursor-pointer"
                            >
                                Tugas (2)
                            </button>
                            <button
                                type="button"
                                onclick="filterPortfolio('Proyek')"
                                data-filter="Proyek"
                                class="portfolio-filter-btn bg-white text-slate-600 border border-slate-200 hover:bg-slate-100 rounded-full px-4 py-1.5 text-xs font-medium transition-colors cursor-pointer"
                            >
                                Proyek (2)
                            </button>
                            <button
                                type="button"
                                onclick="filterPortfolio('Kuis')"
                                data-filter="Kuis"
                                class="portfolio-filter-btn bg-white text-slate-600 border border-slate-200 hover:bg-slate-100 rounded-full px-4 py-1.5 text-xs font-medium transition-colors cursor-pointer"
                            >
                                Kuis (2)
                            </button>
                            <button
                                type="button"
                                onclick="filterPortfolio('Sertifikat')"
                                data-filter="Sertifikat"
                                class="portfolio-filter-btn bg-white text-slate-600 border border-slate-200 hover:bg-slate-100 rounded-full px-4 py-1.5 text-xs font-medium transition-colors cursor-pointer"
                            >
                                Sertifikat (2)
                            </button>
                        </div>
                    </div>

                    <!-- D. 3-COLUMN PORTFOLIO CARDS GRID -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="portfolioGrid">
                        
                        <!-- Item 1: Tugas -->
                        <div class="portfolio-card bg-white rounded-2xl border border-slate-200 p-6 flex flex-col justify-between gap-5 hover:shadow-md transition-shadow" data-category="Tugas">
                            <div class="flex flex-col gap-3">
                                <div class="flex items-center justify-between gap-2 flex-wrap">
                                    <div class="flex items-center gap-1.5">
                                        <span class="bg-blue-50 text-blue-600 text-[10px] font-bold px-2 py-0.5 rounded-md">Tugas</span>
                                        <span class="text-[11px] text-slate-400 font-medium">Pemrograman Web</span>
                                    </div>
                                    <span class="bg-emerald-50 text-emerald-700 text-[11px] font-semibold px-2.5 py-0.5 rounded-full">Nilai 95 • Tuntas</span>
                                </div>
                                <div>
                                    <h3 class="font-bold text-slate-900 text-base leading-snug">Halaman Profil Sekolah Responsif</h3>
                                    <p class="text-xs text-slate-500 leading-relaxed mt-1.5">Implementasi layout modern berbasis CSS Flexbox & Grid dengan navigasi mobile off-canvas.</p>
                                    <div class="flex flex-wrap gap-2 mt-3.5">
                                        <span class="bg-blue-50/70 text-blue-600 text-[10px] font-medium px-2 py-0.5 rounded-md">HTML5</span>
                                        <span class="bg-blue-50/70 text-blue-600 text-[10px] font-medium px-2 py-0.5 rounded-md">Tailwind CSS</span>
                                        <span class="bg-blue-50/70 text-blue-600 text-[10px] font-medium px-2 py-0.5 rounded-md">100% Mobile Ready</span>
                                    </div>
                                </div>
                            </div>
                            <div class="pt-4 border-t border-slate-100 flex flex-col gap-3.5">
                                <span class="text-[11px] text-emerald-600 font-medium flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    <span>✓ Terverifikasi Pengajar</span>
                                </span>
                                <div class="flex items-center gap-2">
                                    <button type="button" class="flex-1 border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs font-semibold px-3 py-2 rounded-xl transition-colors cursor-pointer">Detail</button>
                                    <button type="button" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-3 py-2 rounded-xl transition-all shadow-xs cursor-pointer">Lihat Berkas</button>
                                </div>
                            </div>
                        </div>

                        <!-- Item 2: Tugas -->
                        <div class="portfolio-card bg-white rounded-2xl border border-slate-200 p-6 flex flex-col justify-between gap-5 hover:shadow-md transition-shadow" data-category="Tugas">
                            <div class="flex flex-col gap-3">
                                <div class="flex items-center justify-between gap-2 flex-wrap">
                                    <div class="flex items-center gap-1.5">
                                        <span class="bg-blue-50 text-blue-600 text-[10px] font-bold px-2 py-0.5 rounded-md">Tugas</span>
                                        <span class="text-[11px] text-slate-400 font-medium">Basis Data & SQL</span>
                                    </div>
                                    <span class="bg-emerald-50 text-emerald-700 text-[11px] font-semibold px-2.5 py-0.5 rounded-full">Nilai 92 • Tuntas</span>
                                </div>
                                <div>
                                    <h3 class="font-bold text-slate-900 text-base leading-snug">Perancangan Database Perpustakaan</h3>
                                    <p class="text-xs text-slate-500 leading-relaxed mt-1.5">Skema Entity Relationship Diagram (ERD) lengkap dengan stored procedure, trigger, dan relasi tabel.</p>
                                    <div class="flex flex-wrap gap-2 mt-3.5">
                                        <span class="bg-blue-50/70 text-blue-600 text-[10px] font-medium px-2 py-0.5 rounded-md">MySQL Relational DB</span>
                                        <span class="bg-blue-50/70 text-blue-600 text-[10px] font-medium px-2 py-0.5 rounded-md">3NF Normalized</span>
                                        <span class="bg-blue-50/70 text-blue-600 text-[10px] font-medium px-2 py-0.5 rounded-md">ERD Schema</span>
                                    </div>
                                </div>
                            </div>
                            <div class="pt-4 border-t border-slate-100 flex flex-col gap-3.5">
                                <span class="text-[11px] text-emerald-600 font-medium flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    <span>✓ Terverifikasi Pengajar</span>
                                </span>
                                <div class="flex items-center gap-2">
                                    <button type="button" class="flex-1 border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs font-semibold px-3 py-2 rounded-xl transition-colors cursor-pointer">Detail</button>
                                    <button type="button" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-3 py-2 rounded-xl transition-all shadow-xs cursor-pointer">Lihat Berkas</button>
                                </div>
                            </div>
                        </div>

                        <!-- Item 3: Proyek -->
                        <div class="portfolio-card bg-white rounded-2xl border border-slate-200 p-6 flex flex-col justify-between gap-5 hover:shadow-md transition-shadow" data-category="Proyek">
                            <div class="flex flex-col gap-3">
                                <div class="flex items-center justify-between gap-2 flex-wrap">
                                    <div class="flex items-center gap-1.5">
                                        <span class="bg-purple-50 text-purple-600 text-[10px] font-bold px-2 py-0.5 rounded-md">Proyek</span>
                                        <span class="text-[11px] text-slate-400 font-medium">PPLG Capstone</span>
                                    </div>
                                    <span class="bg-emerald-50 text-emerald-700 text-[11px] font-semibold px-2.5 py-0.5 rounded-full">Nilai 95 • Tuntas</span>
                                </div>
                                <div>
                                    <h3 class="font-bold text-slate-900 text-base leading-snug">Sistem Antrean Puskesmas (KlinikLink)</h3>
                                    <p class="text-xs text-slate-500 leading-relaxed mt-1.5">Aplikasi pemanggilan nomor antrean klinik berbasis web dengan notifikasi realtime.</p>
                                    <div class="flex flex-wrap gap-2 mt-3.5">
                                        <span class="bg-blue-50/70 text-blue-600 text-[10px] font-medium px-2 py-0.5 rounded-md">Laravel 10</span>
                                        <span class="bg-blue-50/70 text-blue-600 text-[10px] font-medium px-2 py-0.5 rounded-md">MySQL</span>
                                        <span class="bg-blue-50/70 text-blue-600 text-[10px] font-medium px-2 py-0.5 rounded-md">WebSocket Broadcast</span>
                                    </div>
                                </div>
                            </div>
                            <div class="pt-4 border-t border-slate-100 flex flex-col gap-3.5">
                                <span class="text-[11px] text-emerald-600 font-medium flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    <span>✓ Terverifikasi Guru & Mitra</span>
                                </span>
                                <div class="flex items-center gap-2">
                                    <button type="button" class="flex-1 border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs font-semibold px-3 py-2 rounded-xl transition-colors cursor-pointer">Detail</button>
                                    <button type="button" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-3 py-2 rounded-xl transition-all shadow-xs cursor-pointer">Demo Proyek</button>
                                </div>
                            </div>
                        </div>

                        <!-- Item 4: Proyek -->
                        <div class="portfolio-card bg-white rounded-2xl border border-slate-200 p-6 flex flex-col justify-between gap-5 hover:shadow-md transition-shadow" data-category="Proyek">
                            <div class="flex flex-col gap-3">
                                <div class="flex items-center justify-between gap-2 flex-wrap">
                                    <div class="flex items-center gap-1.5">
                                        <span class="bg-purple-50 text-purple-600 text-[10px] font-bold px-2 py-0.5 rounded-md">Proyek</span>
                                        <span class="text-[11px] text-slate-400 font-medium">Pemrograman Web</span>
                                    </div>
                                    <span class="bg-emerald-50 text-emerald-700 text-[11px] font-semibold px-2.5 py-0.5 rounded-full">Nilai 90 • Tuntas</span>
                                </div>
                                <div>
                                    <h3 class="font-bold text-slate-900 text-base leading-snug">Portal Manajemen Inventaris Lab PPLG</h3>
                                    <p class="text-xs text-slate-500 leading-relaxed mt-1.5">Sistem pencatatan peminjaman perangkat lab komputer dengan QR code dan laporan otomatis.</p>
                                    <div class="flex flex-wrap gap-2 mt-3.5">
                                        <span class="bg-blue-50/70 text-blue-600 text-[10px] font-medium px-2 py-0.5 rounded-md">Laravel Blade</span>
                                        <span class="bg-blue-50/70 text-blue-600 text-[10px] font-medium px-2 py-0.5 rounded-md">Tailwind CSS</span>
                                        <span class="bg-blue-50/70 text-blue-600 text-[10px] font-medium px-2 py-0.5 rounded-md">CRUD</span>
                                    </div>
                                </div>
                            </div>
                            <div class="pt-4 border-t border-slate-100 flex flex-col gap-3.5">
                                <span class="text-[11px] text-emerald-600 font-medium flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    <span>✓ Terverifikasi Guru</span>
                                </span>
                                <div class="flex items-center gap-2">
                                    <button type="button" class="flex-1 border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs font-semibold px-3 py-2 rounded-xl transition-colors cursor-pointer">Detail</button>
                                    <button type="button" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-3 py-2 rounded-xl transition-all shadow-xs cursor-pointer">Demo Proyek</button>
                                </div>
                            </div>
                        </div>

                        <!-- Item 5: Kuis -->
                        <div class="portfolio-card bg-white rounded-2xl border border-slate-200 p-6 flex flex-col justify-between gap-5 hover:shadow-md transition-shadow" data-category="Kuis">
                            <div class="flex flex-col gap-3">
                                <div class="flex items-center justify-between gap-2 flex-wrap">
                                    <div class="flex items-center gap-1.5">
                                        <span class="bg-amber-50 text-amber-700 text-[10px] font-bold px-2 py-0.5 rounded-md">Kuis</span>
                                        <span class="text-[11px] text-slate-400 font-medium">Logika Matematika</span>
                                    </div>
                                    <span class="bg-emerald-50 text-emerald-700 text-[11px] font-semibold px-2.5 py-0.5 rounded-full">Nilai 80 • Tuntas</span>
                                </div>
                                <div>
                                    <h3 class="font-bold text-slate-900 text-base leading-snug">Kuis Modul 1: Logika & Tabel Kebenaran</h3>
                                    <p class="text-xs text-slate-500 leading-relaxed mt-1.5">Evaluasi pemahaman operator konjungsi, disjungsi, implikasi, dan negasi pernyataan.</p>
                                    <div class="flex flex-wrap gap-2 mt-3.5">
                                        <span class="bg-blue-50/70 text-blue-600 text-[10px] font-medium px-2 py-0.5 rounded-md">5 Soal</span>
                                        <span class="bg-blue-50/70 text-blue-600 text-[10px] font-medium px-2 py-0.5 rounded-md">Pilihan Ganda</span>
                                    </div>
                                </div>
                            </div>
                            <div class="pt-4 border-t border-slate-100 flex flex-col gap-3.5">
                                <span class="text-[11px] text-emerald-600 font-medium flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    <span>✓ Terverifikasi Pengajar</span>
                                </span>
                                <div class="flex items-center gap-2">
                                    <button type="button" class="flex-1 border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs font-semibold px-3 py-2 rounded-xl transition-colors cursor-pointer">Detail</button>
                                    <button type="button" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-3 py-2 rounded-xl transition-all shadow-xs cursor-pointer">Lihat Hasil</button>
                                </div>
                            </div>
                        </div>

                        <!-- Item 6: Kuis -->
                        <div class="portfolio-card bg-white rounded-2xl border border-slate-200 p-6 flex flex-col justify-between gap-5 hover:shadow-md transition-shadow" data-category="Kuis">
                            <div class="flex flex-col gap-3">
                                <div class="flex items-center justify-between gap-2 flex-wrap">
                                    <div class="flex items-center gap-1.5">
                                        <span class="bg-amber-50 text-amber-700 text-[10px] font-bold px-2 py-0.5 rounded-md">Kuis</span>
                                        <span class="text-[11px] text-slate-400 font-medium">Basis Data & SQL</span>
                                    </div>
                                    <span class="bg-emerald-50 text-emerald-700 text-[11px] font-semibold px-2.5 py-0.5 rounded-full">Nilai 88 • Tuntas</span>
                                </div>
                                <div>
                                    <h3 class="font-bold text-slate-900 text-base leading-snug">Kuis Modul 2: Normalisasi & Query SQL</h3>
                                    <p class="text-xs text-slate-500 leading-relaxed mt-1.5">Pengujian kemampuan menulis query SELECT, JOIN, serta penerapan Primary & Foreign Key.</p>
                                    <div class="flex flex-wrap gap-2 mt-3.5">
                                        <span class="bg-blue-50/70 text-blue-600 text-[10px] font-medium px-2 py-0.5 rounded-md">10 Soal</span>
                                        <span class="bg-blue-50/70 text-blue-600 text-[10px] font-medium px-2 py-0.5 rounded-md">Praktik SQL</span>
                                    </div>
                                </div>
                            </div>
                            <div class="pt-4 border-t border-slate-100 flex flex-col gap-3.5">
                                <span class="text-[11px] text-emerald-600 font-medium flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    <span>✓ Terverifikasi Pengajar</span>
                                </span>
                                <div class="flex items-center gap-2">
                                    <button type="button" class="flex-1 border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs font-semibold px-3 py-2 rounded-xl transition-colors cursor-pointer">Detail</button>
                                    <button type="button" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-3 py-2 rounded-xl transition-all shadow-xs cursor-pointer">Lihat Hasil</button>
                                </div>
                            </div>
                        </div>

                        <!-- Item 7: Sertifikat -->
                        <div class="portfolio-card bg-white rounded-2xl border border-slate-200 p-6 flex flex-col justify-between gap-5 hover:shadow-md transition-shadow" data-category="Sertifikat">
                            <div class="flex flex-col gap-3">
                                <div class="flex items-center justify-between gap-2 flex-wrap">
                                    <div class="flex items-center gap-1.5">
                                        <span class="bg-emerald-50 text-emerald-700 text-[10px] font-bold px-2 py-0.5 rounded-md">Sertifikat</span>
                                        <span class="text-[11px] text-slate-400 font-medium">LSP P1 SMK Mutuharjo</span>
                                    </div>
                                    <span class="bg-emerald-50 text-emerald-700 text-[11px] font-semibold px-2.5 py-0.5 rounded-full">Terverifikasi</span>
                                </div>
                                <div>
                                    <h3 class="font-bold text-slate-900 text-base leading-snug">Dasar-Dasar HTML - Kelas X</h3>
                                    <p class="text-xs text-slate-500 leading-relaxed mt-1.5">Dinyatakan kompeten pada materi dasar HTML5, struktur semantik dokumen web, dan praktik formulir.</p>
                                    <div class="flex flex-wrap gap-2 mt-3.5">
                                        <span class="bg-blue-50/70 text-blue-600 text-[10px] font-medium px-2 py-0.5 rounded-md">HTML5</span>
                                        <span class="bg-blue-50/70 text-blue-600 text-[10px] font-medium px-2 py-0.5 rounded-md">Lulus 100%</span>
                                    </div>
                                </div>
                            </div>
                            <div class="pt-4 border-t border-slate-100 flex flex-col gap-3.5">
                                <span class="text-[11px] text-emerald-600 font-medium flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    <span>✓ Terverifikasi Otomatis</span>
                                </span>
                                <div class="flex items-center gap-2">
                                    <button type="button" class="flex-1 border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs font-semibold px-3 py-2 rounded-xl transition-colors cursor-pointer">Detail</button>
                                    <a href="/siswa/sertifikat/dasar-html" class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-3 py-2 rounded-xl transition-all shadow-xs cursor-pointer text-center">Lihat Sertifikat</a>
                                </div>
                            </div>
                        </div>

                        <!-- Item 8: Sertifikat -->
                        <div class="portfolio-card bg-white rounded-2xl border border-slate-200 p-6 flex flex-col justify-between gap-5 hover:shadow-md transition-shadow" data-category="Sertifikat">
                            <div class="flex flex-col gap-3">
                                <div class="flex items-center justify-between gap-2 flex-wrap">
                                    <div class="flex items-center gap-1.5">
                                        <span class="bg-emerald-50 text-emerald-700 text-[10px] font-bold px-2 py-0.5 rounded-md">Sertifikat</span>
                                        <span class="text-[11px] text-slate-400 font-medium">Kurikulum SMK Mutuharjo</span>
                                    </div>
                                    <span class="bg-emerald-50 text-emerald-700 text-[11px] font-semibold px-2.5 py-0.5 rounded-full">Terverifikasi</span>
                                </div>
                                <div>
                                    <h3 class="font-bold text-slate-900 text-base leading-snug">Dasar-Dasar CSS & Flexbox</h3>
                                    <p class="text-xs text-slate-500 leading-relaxed mt-1.5">Kelulusan penuh modul tata letak halaman web responsif dan arsitektur box model.</p>
                                    <div class="flex flex-wrap gap-2 mt-3.5">
                                        <span class="bg-blue-50/70 text-blue-600 text-[10px] font-medium px-2 py-0.5 rounded-md">CSS Flexbox</span>
                                        <span class="bg-blue-50/70 text-blue-600 text-[10px] font-medium px-2 py-0.5 rounded-md">Lulus 100%</span>
                                    </div>
                                </div>
                            </div>
                            <div class="pt-4 border-t border-slate-100 flex flex-col gap-3.5">
                                <span class="text-[11px] text-emerald-600 font-medium flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    <span>✓ Terverifikasi Otomatis</span>
                                </span>
                                <div class="flex items-center gap-2">
                                    <button type="button" class="flex-1 border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs font-semibold px-3 py-2 rounded-xl transition-colors cursor-pointer">Detail</button>
                                    <a href="/siswa/sertifikat/dasar-css" class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-3 py-2 rounded-xl transition-all shadow-xs cursor-pointer text-center">Lihat Sertifikat</a>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>


            <!-- ================= TAB CONTENT 3: RIWAYAT BELAJAR ================= -->
                <div id="tabContentRiwayat" class="w-full min-w-0 max-w-full flex-col gap-8" style="display: none; flex-direction: column; gap: 2rem;">
                    
                    <!-- CONTAINER 1: DAFTAR KARTU RIWAYAT BELAJAR -->
                    <div id="riwayatListView" class="flex flex-col gap-8">
                    
                    <!-- A. PAGE HEADER & QUICK RESUME BANNER -->
                    <div class="flex flex-col gap-4">
                        <div>
                            <h1 class="text-2xl font-bold text-slate-900">Riwayat Belajar</h1>
                            <p class="text-xs text-slate-500 mt-1">
                                Akses kembali seluruh pembelajaran yang sedang berjalan maupun yang sudah kamu selesaikan.
                            </p>
                        </div>

                        <!-- Quick Resume Banner (Clean Blue-White + Books Owl Mascot & Reading Elements) -->
                        <div class="bg-gradient-to-br from-white via-[#eff6ff] to-[#dbeafe] border border-blue-200/70 rounded-3xl p-6 sm:p-8 flex flex-col sm:flex-row justify-between items-center gap-6 shadow-sm relative overflow-hidden">
                            <!-- Subtle Clean Geometric Rings -->
                            <div class="absolute -top-10 right-12 w-32 h-32 rounded-full border-[10px] border-blue-200/50 pointer-events-none"></div>
                            <div class="absolute -bottom-14 right-28 w-44 h-44 rounded-full bg-blue-200/35 pointer-events-none"></div>

                            <!-- Left Content -->
                            <div class="relative z-10 flex-1 text-left w-full">
                                <span id="riwayatBannerBadge" class="bg-blue-100/80 border border-blue-200 text-blue-700 text-[10px] font-bold tracking-wider uppercase px-3 py-1 rounded-full inline-block mb-3">
                                    TERAKHIR DIBUKA &bull; HARI INI
                                </span>
                                <h2 id="riwayatBannerTitle" class="text-xl sm:text-2xl font-extrabold text-slate-900 mb-1.5 tracking-tight">
                                    Dasar-Dasar Database Kelas X
                                </h2>
                                <p id="riwayatBannerDesc" class="text-xs sm:text-sm text-slate-600 mb-4 leading-relaxed">
                                    Memuat progres pembelajaran hari ini...
                                </p>

                                <div class="flex flex-wrap items-center gap-4">
                                    <a
                                        id="riwayatBannerBtn"
                                        href="/siswa/belajar/dasar-database"
                                        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs px-5 py-3 rounded-xl shrink-0 shadow-xs transition-colors cursor-pointer inline-flex items-center gap-1.5"
                                    >
                                        <span id="riwayatBannerBtnText">Lanjutkan Belajar</span>
                                        <svg class="w-3.5 h-3.5 inline ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                        </svg>
                                    </a>
                                </div>
                            </div>

                            <!-- Right Visual: Books Owl Mascot + Matching Reading/Module Elements -->
                            <div class="relative z-10 flex items-center justify-center shrink-0 sm:mr-8 lg:mr-14">
                                <div class="w-40 h-40 sm:w-44 sm:h-44 lg:w-48 lg:h-48 relative flex items-center justify-center">
                                    <div class="absolute inset-4 rounded-full bg-white/75 shadow-inner pointer-events-none"></div>
                                    <div class="absolute inset-6 rounded-full border border-blue-300/60 border-dashed pointer-events-none"></div>

                                    <!-- Floating Bookmark Badge (Matching Books Stack) -->
                                    <div class="absolute -left-6 top-4 z-20 w-8 h-8 rounded-xl bg-white/95 border border-blue-100 shadow-sm flex items-center justify-center -rotate-12 pointer-events-none">
                                        <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M6 2a2 2 0 00-2 2v18l8-4 8 4V4a2 2 0 00-2-2H6z"/>
                                        </svg>
                                    </div>

                                    <!-- Floating Progress Mini Pill (Positioned Clear of Mascot) -->
                                    <div class="absolute -left-20 sm:-left-24 bottom-3 z-20 px-2.5 py-1 rounded-xl bg-white/95 border border-blue-100 shadow-sm flex items-center gap-1.5 pointer-events-none whitespace-nowrap">
                                        <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                                        <span id="riwayatBannerPill" class="text-[10px] font-extrabold text-slate-700">0/6 Materi</span>
                                    </div>

                                    <!-- Floating Sparkle Star -->
                                    <svg class="absolute -right-1 top-5 w-5 h-5 text-amber-400 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 2L14.2 9.8L22 12L14.2 14.2L12 22L9.8 14.2L2 12L9.8 9.8L12 2Z"/>
                                    </svg>

                                    <!-- Books Graduation Owl Mascot -->
                                    <img src="/images/owl-hero-books.png"
                                         alt="Maskot Riwayat Belajar SMK Mutuharjo"
                                         class="relative z-10 w-full h-full object-contain drop-shadow-[0_12px_18px_rgba(37,99,235,0.2)] select-none pointer-events-none hover:scale-105 transition-transform duration-300" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- B. 3-COLUMN SUMMARY STATS ROW -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        
                        <!-- Stat 1 -->
                        <div class="bg-white rounded-2xl border border-slate-200 p-6 flex flex-col gap-2 shadow-2xs">
                            <span class="text-[10px] font-bold text-slate-400 tracking-wider uppercase font-sans">
                                SEDANG DIPELAJARI
                            </span>
                            <div id="riwayatStatOngoing" class="text-2xl font-extrabold text-slate-900 mt-0.5">
                                0 Pembelajaran
                            </div>
                            <span class="text-xs text-blue-600 font-medium flex items-center gap-1 mt-1">
                                <svg class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                                <span>Aktif semester ini</span>
                            </span>
                        </div>

                        <!-- Stat 2 -->
                        <div class="bg-white rounded-2xl border border-slate-200 p-6 flex flex-col gap-2 shadow-2xs">
                            <span class="text-[10px] font-bold text-slate-400 tracking-wider uppercase font-sans">
                                SELESAI DIPELAJARI
                            </span>
                            <div id="riwayatStatCompleted" class="text-2xl font-extrabold text-slate-900 mt-0.5">
                                0 Pembelajaran
                            </div>
                            <span class="text-xs text-emerald-600 font-medium flex items-center gap-1 mt-1">
                                <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>✓ Dapat dibuka ulang kapan saja</span>
                            </span>
                        </div>

                        <!-- Stat 3 -->
                        <div class="bg-white rounded-2xl border border-slate-200 p-6 flex flex-col gap-2 shadow-2xs">
                            <span class="text-[10px] font-bold text-slate-400 tracking-wider uppercase font-sans">
                                TOTAL MATERI DIBACA
                            </span>
                            <div id="riwayatStatTotalRead" class="text-2xl font-extrabold text-slate-900 mt-0.5">
                                0 Materi
                            </div>
                            <span class="text-xs text-slate-500 font-medium flex items-center gap-1 mt-1">
                                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>Termasuk 8 kuis & praktikum</span>
                            </span>
                        </div>

                    </div>

                    <!-- C. FILTER TABS & SEARCH BAR -->
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 pt-1 mt-2">
                        
                        <!-- Filter Pills -->
                        <div class="flex flex-wrap gap-2.5">
                            <button
                                type="button"
                                id="riwayatFilterAll"
                                onclick="filterRiwayat('Semua')"
                                data-filter="Semua"
                                class="riwayat-filter-btn bg-blue-600 text-white rounded-full px-4 py-1.5 text-xs font-semibold shadow-xs transition-colors cursor-pointer"
                            >
                                Semua (0)
                            </button>
                            <button
                                type="button"
                                id="riwayatFilterOngoing"
                                onclick="filterRiwayat('Sedang Dipelajari')"
                                data-filter="Sedang Dipelajari"
                                class="riwayat-filter-btn bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 rounded-full px-4 py-1.5 text-xs font-medium transition-colors cursor-pointer"
                            >
                                Sedang Dipelajari (0)
                            </button>
                            <button
                                type="button"
                                id="riwayatFilterDone"
                                onclick="filterRiwayat('Selesai')"
                                data-filter="Selesai"
                                class="riwayat-filter-btn bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 rounded-full px-4 py-1.5 text-xs font-medium transition-colors cursor-pointer"
                            >
                                Selesai (0)
                            </button>
                        </div>

                        <!-- Search Input -->
                        <div class="relative w-full md:w-72">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </span>
                            <input
                                type="text"
                                id="riwayatSearchInput"
                                oninput="handleRiwayatSearch()"
                                placeholder="Cari judul pembelajaran atau guru..."
                                class="w-full pl-9 pr-4 py-2 bg-white border border-slate-200 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 shadow-2xs"
                            />
                        </div>

                    </div>

                    <!-- D. 3-COLUMN LEARNING HISTORY CARDS GRID -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="riwayatGrid">
                        
                        <!-- Card 1 -->
                        <div class="riwayat-card bg-white rounded-2xl border border-slate-200 p-6 flex flex-col justify-between gap-5 hover:shadow-md transition-shadow" data-status="Sedang Dipelajari" data-title="dasar-dasar database kelas x" data-teacher="bpk. hendra gunawan" data-cat="pplg">
                            <div class="flex flex-col gap-3">
                                <div class="flex items-center justify-between gap-2 flex-wrap">
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-blue-50 text-blue-600">Kejuruan</span>
                                    <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-700">Sedang Dipelajari</span>
                                </div>
                                <div>
                                    <h3 class="font-bold text-slate-900 text-base leading-snug">Dasar-Dasar Database Kelas X</h3>
                                    <p class="text-xs text-slate-500 mt-1">Pengampu: <span class="text-slate-700 font-medium">Bpk. Hendra Gunawan</span></p>
                                </div>
                                <div class="bg-slate-50 rounded-xl p-3 border border-slate-100">
                                    <div class="flex items-center gap-1.5 text-[11px] text-slate-400">
                                        <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                        <span>Terakhir dibuka: Hari ini, 08:15</span>
                                    </div>
                                    <p class="text-xs font-medium text-slate-700 truncate mt-1">Modul 2: Normalisasi Tabel</p>
                                </div>
                                <div>
                                    <div class="flex justify-between text-[11px] font-medium mb-1.5">
                                        <span class="text-slate-500">13 / 20 Materi</span>
                                        <span class="text-blue-600 font-bold">65%</span>
                                    </div>
                                    <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                                        <div class="h-full rounded-full bg-blue-600" style="width: 65%;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="pt-4 border-t border-slate-100">
                                <button type="button" onclick="openInPlaceCourseReader('dasar-database', 'continue')" class="w-full bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold py-2.5 rounded-xl transition-all shadow-xs cursor-pointer text-center flex items-center justify-center gap-1.5">
                                    <span>Lanjutkan Belajar</span>
                                    <svg class="w-3.5 h-3.5 inline ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                                </button>
                            </div>
                        </div>

                        <!-- Card 2 -->
                        <div class="riwayat-card bg-white rounded-2xl border border-slate-200 p-6 flex flex-col justify-between gap-5 hover:shadow-md transition-shadow" data-status="Sedang Dipelajari" data-title="matematika terapan & logika" data-teacher="dra. sri wahyuni, m.pd" data-cat="mapel umum">
                            <div class="flex flex-col gap-3">
                                <div class="flex items-center justify-between gap-2 flex-wrap">
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-slate-100 text-slate-600">Mapel Umum</span>
                                    <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-700">Sedang Dipelajari</span>
                                </div>
                                <div>
                                    <h3 class="font-bold text-slate-900 text-base leading-snug">Matematika Terapan & Logika</h3>
                                    <p class="text-xs text-slate-500 mt-1">Pengampu: <span class="text-slate-700 font-medium">Dra. Sri Wahyuni, M.Pd</span></p>
                                </div>
                                <div class="bg-slate-50 rounded-xl p-3 border border-slate-100">
                                    <div class="flex items-center gap-1.5 text-[11px] text-slate-400">
                                        <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                        <span>Terakhir dibuka: Kemarin, 14:20</span>
                                    </div>
                                    <p class="text-xs font-medium text-slate-700 truncate mt-1">Modul 1: Operator Logika</p>
                                </div>
                                <div>
                                    <div class="flex justify-between text-[11px] font-medium mb-1.5">
                                        <span class="text-slate-500">4 / 6 Bagian</span>
                                        <span class="text-blue-600 font-bold">67%</span>
                                    </div>
                                    <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                                        <div class="h-full rounded-full bg-blue-600" style="width: 67%;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="pt-4 border-t border-slate-100">
                                <button type="button" onclick="openInPlaceCourseReader('matematika-terapan', 'continue')" class="w-full bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold py-2.5 rounded-xl transition-all shadow-xs cursor-pointer text-center flex items-center justify-center gap-1.5">
                                    <span>Lanjutkan Belajar</span>
                                    <svg class="w-3.5 h-3.5 inline ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                                </button>
                            </div>
                        </div>

                        <!-- Card 3 -->
                        <div class="riwayat-card bg-white rounded-2xl border border-slate-200 p-6 flex flex-col justify-between gap-5 hover:shadow-md transition-shadow" data-status="Sedang Dipelajari" data-title="pbo (java dasar)" data-teacher="bpk. budi santoso, s.kom" data-cat="pplg">
                            <div class="flex flex-col gap-3">
                                <div class="flex items-center justify-between gap-2 flex-wrap">
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-blue-50 text-blue-600">Kejuruan</span>
                                    <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-700">Sedang Dipelajari</span>
                                </div>
                                <div>
                                    <h3 class="font-bold text-slate-900 text-base leading-snug">PBO (Java Dasar)</h3>
                                    <p class="text-xs text-slate-500 mt-1">Pengampu: <span class="text-slate-700 font-medium">Bpk. Budi Santoso, S.Kom</span></p>
                                </div>
                                <div class="bg-slate-50 rounded-xl p-3 border border-slate-100">
                                    <div class="flex items-center gap-1.5 text-[11px] text-slate-400">
                                        <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                        <span>Terakhir dibuka: 2 hari lalu</span>
                                    </div>
                                    <p class="text-xs font-medium text-slate-700 truncate mt-1">Modul 3: Class & Object</p>
                                </div>
                                <div>
                                    <div class="flex justify-between text-[11px] font-medium mb-1.5">
                                        <span class="text-slate-500">6 / 12 Materi</span>
                                        <span class="text-blue-600 font-bold">50%</span>
                                    </div>
                                    <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                                        <div class="h-full rounded-full bg-blue-600" style="width: 50%;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="pt-4 border-t border-slate-100">
                                <button type="button" onclick="openInPlaceCourseReader('pbo-java', 'continue')" class="w-full bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold py-2.5 rounded-xl transition-all shadow-xs cursor-pointer text-center flex items-center justify-center gap-1.5">
                                    <span>Lanjutkan Belajar</span>
                                    <svg class="w-3.5 h-3.5 inline ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                                </button>
                            </div>
                        </div>

                        <!-- Card 4 -->
                        <div class="riwayat-card bg-white rounded-2xl border border-slate-200 p-6 flex flex-col justify-between gap-5 hover:shadow-md transition-shadow" data-status="Selesai" data-title="dasar-dasar html - kelas x" data-teacher="bpk. hendra gunawan" data-cat="pplg">
                            <div class="flex flex-col gap-3">
                                <div class="flex items-center justify-between gap-2 flex-wrap">
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-blue-50 text-blue-600">Kejuruan</span>
                                    <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700">✓ Selesai</span>
                                </div>
                                <div>
                                    <h3 class="font-bold text-slate-900 text-base leading-snug">Dasar-Dasar HTML - Kelas X</h3>
                                    <p class="text-xs text-slate-500 mt-1">Pengampu: <span class="text-slate-700 font-medium">Bpk. Hendra Gunawan</span></p>
                                </div>
                                <div class="bg-slate-50 rounded-xl p-3 border border-slate-100">
                                    <div class="flex items-center gap-1.5 text-[11px] text-slate-400">
                                        <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                        <span>Selesai pada: 10 Nov 2026</span>
                                    </div>
                                    <p class="text-xs font-medium text-slate-700 truncate mt-1">Semua 15 Materi & 2 Kuis tuntas</p>
                                </div>
                                <div>
                                    <div class="flex justify-between text-[11px] font-medium mb-1.5">
                                        <span class="text-slate-500">15 / 15 Materi</span>
                                        <span class="text-emerald-600 font-bold">100%</span>
                                    </div>
                                    <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                                        <div class="h-full rounded-full bg-emerald-500" style="width: 100%;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="pt-4 border-t border-slate-100">
                                <button type="button" onclick="openInPlaceCourseReader('dasar-html', 'review')" class="w-full bg-white hover:bg-blue-50 border border-blue-200 text-blue-600 text-xs font-semibold py-2.5 rounded-xl transition-colors cursor-pointer text-center block">
                                    Buka Kembali Materi
                                </button>
                            </div>
                        </div>

                        <!-- Card 5 -->
                        <div class="riwayat-card bg-white rounded-2xl border border-slate-200 p-6 flex flex-col justify-between gap-5 hover:shadow-md transition-shadow" data-status="Selesai" data-title="dasar-dasar css & flexbox" data-teacher="bpk. hendra gunawan" data-cat="pplg">
                            <div class="flex flex-col gap-3">
                                <div class="flex items-center justify-between gap-2 flex-wrap">
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-blue-50 text-blue-600">Kejuruan</span>
                                    <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700">✓ Selesai</span>
                                </div>
                                <div>
                                    <h3 class="font-bold text-slate-900 text-base leading-snug">Dasar-Dasar CSS & Flexbox</h3>
                                    <p class="text-xs text-slate-500 mt-1">Pengampu: <span class="text-slate-700 font-medium">Bpk. Hendra Gunawan</span></p>
                                </div>
                                <div class="bg-slate-50 rounded-xl p-3 border border-slate-100">
                                    <div class="flex items-center gap-1.5 text-[11px] text-slate-400">
                                        <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                        <span>Selesai pada: 14 Nov 2026</span>
                                    </div>
                                    <p class="text-xs font-medium text-slate-700 truncate mt-1">Semua 12 Materi & 3 Kuis tuntas</p>
                                </div>
                                <div>
                                    <div class="flex justify-between text-[11px] font-medium mb-1.5">
                                        <span class="text-slate-500">12 / 12 Materi</span>
                                        <span class="text-emerald-600 font-bold">100%</span>
                                    </div>
                                    <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                                        <div class="h-full rounded-full bg-emerald-500" style="width: 100%;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="pt-4 border-t border-slate-100">
                                <button type="button" onclick="openInPlaceCourseReader('dasar-css', 'review')" class="w-full bg-white hover:bg-blue-50 border border-blue-200 text-blue-600 text-xs font-semibold py-2.5 rounded-xl transition-colors cursor-pointer text-center block">
                                    Buka Kembali Materi
                                </button>
                            </div>
                        </div>

                        <!-- Card 6 -->
                        <div class="riwayat-card bg-white rounded-2xl border border-slate-200 p-6 flex flex-col justify-between gap-5 hover:shadow-md transition-shadow" data-status="Selesai" data-title="pendidikan pancasila" data-teacher="ibu siti rahmawati, s.pd" data-cat="mapel umum">
                            <div class="flex flex-col gap-3">
                                <div class="flex items-center justify-between gap-2 flex-wrap">
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-slate-100 text-slate-600">Mapel Umum</span>
                                    <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700">✓ Selesai</span>
                                </div>
                                <div>
                                    <h3 class="font-bold text-slate-900 text-base leading-snug">Pendidikan Pancasila</h3>
                                    <p class="text-xs text-slate-500 mt-1">Pengampu: <span class="text-slate-700 font-medium">Ibu Siti Rahmawati, S.Pd</span></p>
                                </div>
                                <div class="bg-slate-50 rounded-xl p-3 border border-slate-100">
                                    <div class="flex items-center gap-1.5 text-[11px] text-slate-400">
                                        <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                        <span>Selesai pada: 05 Nov 2026</span>
                                    </div>
                                    <p class="text-xs font-medium text-slate-700 truncate mt-1">Semua 10 Materi & 1 Kuis tuntas</p>
                                </div>
                                <div>
                                    <div class="flex justify-between text-[11px] font-medium mb-1.5">
                                        <span class="text-slate-500">10 / 10 Materi</span>
                                        <span class="text-emerald-600 font-bold">100%</span>
                                    </div>
                                    <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                                        <div class="h-full rounded-full bg-emerald-500" style="width: 100%;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="pt-4 border-t border-slate-100">
                                <button type="button" onclick="openInPlaceCourseReader('pendidikan-pancasila', 'review')" class="w-full bg-white hover:bg-blue-50 border border-blue-200 text-blue-600 text-xs font-semibold py-2.5 rounded-xl transition-colors cursor-pointer text-center block">
                                    Buka Kembali Materi
                                </button>
                            </div>
                        </div>

                    </div>

                    </div>
                    <!-- END OF CONTAINER 1: DAFTAR KARTU RIWAYAT BELAJAR -->

                    <!-- CONTAINER 2: RUANG BELAJAR (COURSE READER IN-PLACE) -->
                    <div id="riwayatReaderView" style="display: none;" class="flex flex-col gap-5">
                        <!-- Reader Top Header & Back Button -->
                        <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-5 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 shadow-2xs">
                            <div class="flex items-center gap-3">
                                <button
                                    type="button"
                                    onclick="closeInPlaceCourseReader()"
                                    class="bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold px-3.5 py-2 rounded-xl transition-colors flex items-center gap-1.5 cursor-pointer shadow-2xs"
                                >
                                    <svg class="w-3.5 h-3.5 inline mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                                    <span>Kembali ke Riwayat Belajar</span>
                                </button>
                                <div class="h-5 w-px bg-slate-200 hidden sm:block"></div>
                                <div>
                                    <h2 id="readerCourseTitle" class="text-base font-extrabold text-slate-900 leading-tight">
                                        Dasar-Dasar Database Kelas X
                                    </h2>
                                    <p id="readerCourseTeacher" class="text-xs text-slate-500 font-medium">
                                        Pengampu: Bpk. Hendra Gunawan
                                    </p>
                                </div>
                            </div>

                            <div id="readerBadgeContainer">
                                <span id="readerActiveBadge" class="bg-blue-50 text-blue-700 border border-blue-200 text-xs font-bold px-3 py-1 rounded-full flex items-center gap-1.5 shadow-2xs">
                                    <span class="w-2 h-2 rounded-full bg-blue-600 animate-pulse"></span>
                                    <span>Sedang Belajar</span>
                                </span>
                            </div>
                        </div>

                        <!-- Review Mode Notice Banner (Optional / Conditional) -->
                        <div id="readerReviewBanner" style="display: none;" class="bg-emerald-500/10 border border-emerald-200 p-4 rounded-2xl flex items-center justify-between text-xs text-emerald-800">
                            <div class="flex items-center gap-2 font-medium">
                                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                <span><strong>Mode Ulasan:</strong> Kamu sudah menuntaskan semua materi pada pembelajaran ini. Bebas membuka kembali materi tanpa mereset status tuntas.</span>
                            </div>
                            <span class="text-[10px] font-bold bg-white text-emerald-700 px-2.5 py-0.5 rounded-full border border-emerald-200 uppercase font-mono">
                                100% SELESAI
                            </span>
                        </div>

                        <!-- Reader Two-Column Content Body -->
                        <div class="flex flex-col lg:flex-row gap-6 items-start">
                            
                            <!-- Sidebar Modul & Daftar Materi -->
                            <div class="w-full lg:w-80 bg-white rounded-2xl border border-slate-200 p-4 shrink-0 shadow-sm flex flex-col gap-4">
                                <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
                                    <div>
                                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider font-mono">DAFTAR MODUL</span>
                                        <h3 class="text-xs font-bold text-slate-800 mt-0.5">Struktur Pembelajaran</h3>
                                    </div>
                                    <span id="readerLessonCountBadge" class="text-[11px] font-semibold text-blue-600 bg-blue-50 px-2 py-0.5 rounded-md">
                                        4 Materi
                                    </span>
                                </div>

                                <div id="readerModulesList" class="flex flex-col gap-4 max-h-[calc(100vh-20rem)] overflow-y-auto pr-1">
                                    <!-- Dynamic Module & Lesson list will be rendered here -->
                                </div>
                            </div>

                            <!-- Main Reader Content Area -->
                            <div class="flex-1 w-full bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm flex flex-col justify-between min-h-[500px]">
                                <div>
                                    <!-- Breadcrumbs -->
                                    <div class="flex items-center gap-2 text-xs text-slate-400 font-medium mb-3">
                                        <span id="readerBreadcrumbCourse">Dasar-Dasar Database Kelas X</span>
                                        <span>&gt;</span>
                                        <span id="readerBreadcrumbModule" class="text-blue-600 font-semibold">Modul 1 • Pengenalan RDBMS</span>
                                    </div>

                                    <!-- Lesson Title -->
                                    <h2 id="readerLessonTitle" class="text-xl sm:text-2xl font-extrabold text-slate-900 leading-tight mb-2">
                                        Konsep Basis Data Relasional & MariaDB
                                    </h2>

                                    <!-- Metadata Row -->
                                    <div class="flex items-center gap-4 text-xs text-slate-500 pb-5 border-b border-slate-100 mb-6">
                                        <span class="flex items-center gap-1.5">
                                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                            <span id="readerLessonDuration">Estimasi: 20 Menit</span>
                                        </span>
                                        <span>•</span>
                                        <span class="flex items-center gap-1.5 text-blue-600 font-medium">
                                            <svg class="w-3.5 h-3.5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                                            <span>Materi Bacaan Interaktif</span>
                                        </span>
                                    </div>

                                    <!-- Lesson Content HTML -->
                                    <div id="readerLessonContent" class="text-slate-700 text-sm leading-relaxed space-y-4">
                                        <!-- Dynamic Lesson Content -->
                                    </div>

                                    <!-- Practical Downloads Box -->
                                    <div class="mt-8 pt-6 border-t border-slate-100">
                                        <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider mb-3">Lampiran & Bahan Praktikum</h3>
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                            <div class="bg-slate-50 border border-slate-200 rounded-xl p-3.5 flex items-center justify-between">
                                                <div class="flex items-center gap-3">
                                                    <div class="w-8 h-8 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-xs">
                                                        PDF
                                                    </div>
                                                    <div>
                                                        <p id="readerDownloadPdfName" class="text-xs font-bold text-slate-800">Modul-Lengkap.pdf</p>
                                                        <span class="text-[10px] text-slate-400">1.4 MB • Versi Revisi 2026</span>
                                                    </div>
                                                </div>
                                                <button
                                                    type="button"
                                                    onclick="showStudentToast('Mengunduh materi pembelajaran (PDF)...')"
                                                    class="p-1.5 rounded-lg bg-white border border-slate-200 text-slate-600 hover:text-blue-600 hover:border-blue-300 transition-colors cursor-pointer"
                                                    title="Unduh Lampiran"
                                                >
                                                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" /><polyline points="7 10 12 15 17 10" /><line x1="12" y1="15" x2="12" y2="3" /></svg>
                                                </button>
                                            </div>
                                            <div class="bg-slate-50 border border-slate-200 rounded-xl p-3.5 flex items-center justify-between">
                                                <div class="flex items-center gap-3">
                                                    <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold text-xs">
                                                        ZIP
                                                    </div>
                                                    <div>
                                                        <p class="text-xs font-bold text-slate-800">Source-Code-Praktik.zip</p>
                                                        <span class="text-[10px] text-slate-400">850 KB • Proyek Latihan</span>
                                                    </div>
                                                </div>
                                                <button
                                                    type="button"
                                                    onclick="showStudentToast('Mengunduh paket source code latihan (ZIP)...')"
                                                    class="p-1.5 rounded-lg bg-white border border-slate-200 text-slate-600 hover:text-emerald-600 hover:border-emerald-300 transition-colors cursor-pointer"
                                                    title="Unduh Source Code"
                                                >
                                                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" /><polyline points="7 10 12 15 17 10" /><line x1="12" y1="15" x2="12" y2="3" /></svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Bottom Action & Navigation Buttons -->
                                <div class="mt-12 pt-6 border-t border-slate-100 flex flex-col sm:flex-row justify-between items-center gap-4">
                                    <button
                                        type="button"
                                        id="readerBtnPrevLesson"
                                        onclick="navigateInPlaceLesson(-1)"
                                        class="w-full sm:w-auto px-4 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-semibold flex items-center justify-center gap-2 transition-colors cursor-pointer"
                                    >
                                        <svg class="w-3.5 h-3.5 inline mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                                        <span>Materi Sebelumnya</span>
                                    </button>

                                    <div class="flex items-center gap-3 w-full sm:w-auto justify-end">
                                        <button
                                            type="button"
                                            id="readerBtnCompleteAndNext"
                                            onclick="markCurrentInPlaceLessonComplete()"
                                            class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-xs hover:shadow transition-all flex items-center justify-center gap-2 cursor-pointer"
                                        >
                                            <span>Tandai Selesai & Lanjut</span>
                                            <svg class="w-3.5 h-3.5 inline ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                                        </button>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <!-- END OF CONTAINER 2: RUANG BELAJAR -->
                </div>


                

                <!-- ================= TAB CONTENT 4: JADWAL PELAJARAN ================= -->
                <div id="tabContentJadwal" class="w-full min-w-0 max-w-full flex-col gap-8" style="display: none; flex-direction: column; gap: 2rem;">
                    
                    <!-- SECTION 1: JADWAL HARI INI (CLEAN BLUE-WHITE + SCHEDULE OWL MASCOT) -->
                    <div class="bg-gradient-to-br from-white via-[#eff6ff] to-[#dbeafe] border border-blue-200/70 rounded-3xl p-5 sm:p-6 shadow-sm flex flex-col lg:flex-row items-center justify-between gap-5 relative overflow-hidden">
                        <!-- Subtle Clean Geometric Rings -->
                        <div class="absolute -top-10 right-12 w-32 h-32 rounded-full border-[10px] border-blue-200/50 pointer-events-none"></div>
                        <div class="absolute -bottom-14 right-28 w-44 h-44 rounded-full bg-blue-200/35 pointer-events-none"></div>

                        <!-- Left Side: Header + Compact Mini List-Cards -->
                        <div class="relative z-10 flex-1 w-full flex flex-col gap-3.5">
                            <!-- Header Row -->
                            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2">
                                <div class="flex flex-wrap items-center gap-2.5">
                                    <span class="bg-blue-100/80 border border-blue-200 text-blue-700 text-[10px] font-bold tracking-wider uppercase px-2.5 py-1 rounded-full">
                                        JADWAL HARI INI
                                    </span>
                                    <h1 id="jadwalTodayDateTitle" class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight">
                                        Kamis, 19 November 2026
                                    </h1>
                                </div>
                                <div id="jadwalTodaySummaryPill" class="bg-white/80 border border-blue-200/70 text-blue-700 px-3 py-1.5 rounded-xl text-[11px] font-semibold shadow-2xs">
                                    7 Mata Pelajaran • 07.00 - 16.15 WIB
                                </div>
                            </div>

                            <!-- Today's Classes Compact Mini List-Cards (Auto-fill for 3-7 Subjects, No Truncation) -->
                            <div id="jadwalTodayCardsGrid" class="flex flex-wrap gap-2">
                                
                                <!-- Class 1 -->
                                <div class="flex-1 min-w-[205px] bg-white/95 border border-blue-100 rounded-xl px-3 py-2 flex flex-col gap-0.5 shadow-2xs hover:border-blue-300 transition-colors">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-[11px] font-medium text-slate-500 tabular-nums whitespace-nowrap">07.00 - 08.15</span>
                                        <span class="text-[9px] px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 font-semibold whitespace-nowrap shrink-0">Selesai</span>
                                    </div>
                                    <h3 class="text-[13px] font-bold text-slate-800 leading-snug" title="Matematika Terapan">Matematika Terapan</h3>
                                    <p class="text-[11px] text-slate-500 leading-tight">Ruang Teori X-1</p>
                                </div>

                                <!-- Class 2 -->
                                <div class="flex-1 min-w-[205px] bg-white/95 border border-blue-100 rounded-xl px-3 py-2 flex flex-col gap-0.5 shadow-2xs hover:border-blue-300 transition-colors">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-[11px] font-medium text-slate-500 tabular-nums whitespace-nowrap">08.15 - 09.30</span>
                                        <span class="text-[9px] px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 font-semibold whitespace-nowrap shrink-0">Selesai</span>
                                    </div>
                                    <h3 class="text-[13px] font-bold text-slate-800 leading-snug" title="Dasar-Dasar Database">Dasar-Dasar Database</h3>
                                    <p class="text-[11px] text-slate-500 leading-tight">Lab Komputer 02</p>
                                </div>

                                <!-- Class 3 (Active) -->
                                <div class="flex-1 min-w-[205px] bg-blue-600 border border-blue-500 rounded-xl px-3 py-2 flex flex-col gap-0.5 shadow-sm">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-[11px] font-medium text-blue-100 tabular-nums whitespace-nowrap">09.45 - 11.15</span>
                                        <span class="text-[9px] px-2 py-0.5 rounded-full bg-emerald-400 text-slate-900 font-bold whitespace-nowrap shrink-0">Berlangsung</span>
                                    </div>
                                    <h3 class="text-[13px] font-bold text-white leading-snug" title="Pemrograman Web Dasar">Pemrograman Web Dasar</h3>
                                    <p class="text-[11px] text-blue-100 leading-tight">Lab Komputer 02</p>
                                </div>

                                <!-- Class 4 -->
                                <div class="flex-1 min-w-[205px] bg-white/95 border border-blue-100 rounded-xl px-3 py-2 flex flex-col gap-0.5 shadow-2xs hover:border-blue-300 transition-colors">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-[11px] font-medium text-slate-500 tabular-nums whitespace-nowrap">11.15 - 12.30</span>
                                        <span class="text-[9px] px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 font-bold whitespace-nowrap shrink-0">Berikutnya</span>
                                    </div>
                                    <h3 class="text-[13px] font-bold text-slate-800 leading-snug" title="Bahasa Indonesia">Bahasa Indonesia</h3>
                                    <p class="text-[11px] text-slate-500 leading-tight">Ruang Teori X-2</p>
                                </div>

                                <!-- Class 5 -->
                                <div class="flex-1 min-w-[205px] bg-white/95 border border-blue-100 rounded-xl px-3 py-2 flex flex-col gap-0.5 shadow-2xs hover:border-blue-300 transition-colors">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-[11px] font-medium text-slate-500 tabular-nums whitespace-nowrap">13.00 - 14.15</span>
                                        <span class="text-[9px] px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 font-bold whitespace-nowrap shrink-0">Berikutnya</span>
                                    </div>
                                    <h3 class="text-[13px] font-bold text-slate-800 leading-snug" title="Bahasa Inggris">Bahasa Inggris</h3>
                                    <p class="text-[11px] text-slate-500 leading-tight">Ruang Teori X-2</p>
                                </div>

                                <!-- Class 6 -->
                                <div class="flex-1 min-w-[205px] bg-white/95 border border-blue-100 rounded-xl px-3 py-2 flex flex-col gap-0.5 shadow-2xs hover:border-blue-300 transition-colors">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-[11px] font-medium text-slate-500 tabular-nums whitespace-nowrap">14.15 - 15.15</span>
                                        <span class="text-[9px] px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 font-bold whitespace-nowrap shrink-0">Berikutnya</span>
                                    </div>
                                    <h3 class="text-[13px] font-bold text-slate-800 leading-snug" title="Pendidikan Pancasila">Pendidikan Pancasila</h3>
                                    <p class="text-[11px] text-slate-500 leading-tight">Ruang Teori X-1</p>
                                </div>

                                <!-- Class 7 -->
                                <div class="flex-1 min-w-[205px] bg-white/95 border border-blue-100 rounded-xl px-3 py-2 flex flex-col gap-0.5 shadow-2xs hover:border-blue-300 transition-colors">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-[11px] font-medium text-slate-500 tabular-nums whitespace-nowrap">15.15 - 16.15</span>
                                        <span class="text-[9px] px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 font-bold whitespace-nowrap shrink-0">Berikutnya</span>
                                    </div>
                                    <h3 class="text-[13px] font-bold text-slate-800 leading-snug" title="Informatika & Jaringan">Informatika &amp; Jaringan</h3>
                                    <p class="text-[11px] text-slate-500 leading-tight">Lab Komputer 01</p>
                                </div>

                            </div>
                        </div>

                        <!-- Right Visual: Schedule & Clock Owl Mascot + Matching Elements -->
                        <div class="relative z-10 flex items-center justify-center shrink-0">
                            <div class="w-36 h-36 sm:w-40 sm:h-40 lg:w-44 lg:h-44 relative flex items-center justify-center">
                                <div class="absolute inset-3 rounded-full bg-white/75 shadow-inner pointer-events-none"></div>
                                <div class="absolute inset-5 rounded-full border border-blue-300/60 border-dashed pointer-events-none"></div>

                                <!-- Jump Arc Beneath Feet -->
                                <svg class="absolute -bottom-1 inset-x-4 w-32 h-8 text-blue-400/60 pointer-events-none" viewBox="0 0 128 32" fill="none">
                                    <path d="M18 12 Q64 28 110 12" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-dasharray="5 5"/>
                                </svg>

                                <!-- Floating Stopwatch Icon (Left Top) -->
                                <div class="absolute -left-2 top-5 z-20 w-8 h-8 rounded-xl bg-amber-50 border border-amber-200 shadow-sm flex items-center justify-center -rotate-12 pointer-events-none">
                                    <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>

                                <!-- Floating Calendar Badge (Right Bottom) -->
                                <div class="absolute -right-2 bottom-6 z-20 w-8 h-8 rounded-xl bg-white/95 border border-blue-100 shadow-sm flex items-center justify-center rotate-12 pointer-events-none">
                                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>

                                <!-- Sparkle Star -->
                                <svg class="absolute right-1 top-3 w-4 h-4 text-amber-400 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 2L14.2 9.8L22 12L14.2 14.2L12 22L9.8 14.2L2 12L9.8 9.8L12 2Z"/>
                                </svg>

                                <!-- Schedule & Clock Owl Mascot -->
                                <img src="/images/owl-hero-schedule.png"
                                     alt="Maskot Jadwal Pelajaran SMK Mutuharjo"
                                     class="relative z-10 w-full h-full object-contain drop-shadow-[0_10px_16px_rgba(37,99,235,0.2)] select-none pointer-events-none hover:scale-105 transition-transform duration-300" />
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 2: JADWAL PELAJARAN MINGGUAN (SENIN - JUMAT) -->
                    <div class="flex flex-col gap-5">
                        
                        @php
                            $studentSchedule = \App\Http\Controllers\StudentScheduleController::getForStudent(auth()->id());
                        @endphp
                        <!-- Header Row & Day Filter Pills -->
                        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4">
                            <div class="min-w-0">
                                <h2 class="text-xl font-bold text-slate-900">
                                    Jadwal Pelajaran Mingguan
                                </h2>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    Daftar lengkap jadwal tatap muka Senin s/d Jumat &bull; Kelas {{ $studentSchedule['class_name'] }}
                                    @if(!empty($studentSchedule['semester_label']))
                                        &bull; {{ $studentSchedule['semester_label'] }}
                                    @endif
                                </p>
                            </div>

                            <!-- Day Filter Pills -->
                            <div class="flex flex-wrap lg:flex-nowrap items-center gap-1.5 shrink-0" id="jadwalFilterContainer">
                                <button
                                    type="button"
                                    onclick="filterJadwalHari('Semua')"
                                    data-day="Semua"
                                    class="jadwal-filter-btn bg-blue-600 text-white rounded-full px-3.5 py-1.5 text-xs font-semibold shadow-xs transition-colors cursor-pointer whitespace-nowrap"
                                >
                                    Semua
                                </button>
                                <button
                                    type="button"
                                    onclick="filterJadwalHari('Senin')"
                                    data-day="Senin"
                                    class="jadwal-filter-btn bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 rounded-full px-3.5 py-1.5 text-xs font-medium transition-colors cursor-pointer whitespace-nowrap"
                                >
                                    Senin
                                </button>
                                <button
                                    type="button"
                                    onclick="filterJadwalHari('Selasa')"
                                    data-day="Selasa"
                                    class="jadwal-filter-btn bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 rounded-full px-3.5 py-1.5 text-xs font-medium transition-colors cursor-pointer whitespace-nowrap"
                                >
                                    Selasa
                                </button>
                                <button
                                    type="button"
                                    onclick="filterJadwalHari('Rabu')"
                                    data-day="Rabu"
                                    class="jadwal-filter-btn bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 rounded-full px-3.5 py-1.5 text-xs font-medium transition-colors cursor-pointer whitespace-nowrap"
                                >
                                    Rabu
                                </button>
                                <button
                                    type="button"
                                    onclick="filterJadwalHari('Kamis')"
                                    data-day="Kamis"
                                    class="jadwal-filter-btn bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 rounded-full px-3.5 py-1.5 text-xs font-medium transition-colors cursor-pointer whitespace-nowrap"
                                >
                                    Kamis
                                </button>
                                <button
                                    type="button"
                                    onclick="filterJadwalHari('Jumat')"
                                    data-day="Jumat"
                                    class="jadwal-filter-btn bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 rounded-full px-3.5 py-1.5 text-xs font-medium transition-colors cursor-pointer whitespace-nowrap"
                                >
                                    Jumat
                                </button>
                            </div>
                        </div>

                        <!-- Weekly Schedule Day Cards (Dinamis dari Paket Jadwal Kelas Siswa) -->
                        <div class="flex flex-col gap-5" id="jadwalCardsContainer">
                            @if(!$studentSchedule['has_schedule'])
                                <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center">
                                    <p class="text-sm font-bold text-slate-800">Jadwal Pelajaran Belum Diterapkan</p>
                                    <p class="text-xs text-slate-500 mt-1">Admin sekolah belum menerapkan paket jadwal untuk kelas {{ $studentSchedule['class_name'] }}.</p>
                                </div>
                            @else
                                @foreach($studentSchedule['days'] as $dayBlock)
                                    <div class="jadwal-day-card bg-white rounded-2xl border border-slate-200 overflow-hidden transition-all" data-day="{{ $dayBlock['day'] }}">
                                        <div class="px-6 py-4 bg-slate-50/70 border-b border-slate-100 flex justify-between items-center">
                                            <span class="text-base font-bold text-slate-900">{{ $dayBlock['day'] }}</span>
                                            <span class="text-xs text-slate-500 font-medium">{{ count($dayBlock['classes']) }} Mata Pelajaran</span>
                                        </div>
                                        <div class="divide-y divide-slate-100">
                                            @forelse($dayBlock['classes'] as $slot)
                                                <div class="px-6 py-4 flex flex-col md:flex-row md:items-center justify-between gap-3 hover:bg-slate-50/50 transition-colors">
                                                    <div class="flex items-center gap-4">
                                                        <span class="bg-blue-50 text-blue-700 font-semibold text-xs px-3 py-1.5 rounded-xl w-36 text-center shrink-0 font-sans tabular-nums">{{ $slot['time'] }}</span>
                                                        <div>
                                                            <div class="flex flex-wrap items-center gap-2">
                                                                <h4 class="text-sm font-bold text-slate-900 leading-snug">{{ $slot['subject'] }}</h4>
                                                                @if(!empty($slot['is_replacement']))
                                                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                                                        Jadwal Pengganti{{ !empty($slot['replacement_date']) ? ' • ' . $slot['replacement_date'] : '' }}
                                                                    </span>
                                                                @endif
                                                            </div>
                                                            <p class="text-xs text-slate-500 mt-0.5">{{ $slot['teacher'] }}</p>
                                                        </div>
                                                    </div>
                                                    <div class="flex items-center gap-3">
                                                        <span class="text-xs text-slate-600 flex items-center gap-1.5">
                                                            <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                                            <span>{{ $slot['room'] }}</span>
                                                        </span>
                                                        <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full {{ $slot['is_custom'] ? 'bg-amber-50 text-amber-700' : 'bg-blue-50 text-blue-600' }}">{{ $slot['category'] }}</span>
                                                    </div>
                                                </div>
                                            @empty
                                                <div class="px-6 py-4 text-xs text-slate-400">Tidak ada jadwal tatap muka pada hari {{ $dayBlock['day'] }}.</div>
                                            @endforelse
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>

                    </div>

                </div>


                <!-- ================= TAB CONTENT 5: TUGAS & UJIAN ================= -->
                <div id="tabContentTugas" class="w-full min-w-0 max-w-full flex-col gap-8" style="display: none; flex-direction: column; gap: 2rem;">
                    
                    @php
                        $studentDbTasks = [];
                        try {
                            if (auth()->check() && \Illuminate\Support\Facades\Schema::hasTable('assignments')) {
                                $uId = auth()->id();
                                $enrollClass = \Illuminate\Support\Facades\DB::table('student_enrollments as se')
                                    ->join('class_groups as cg', 'cg.id', '=', 'se.class_group_id')
                                    ->where('se.student_user_id', $uId)
                                    ->where('se.status', 'active')
                                    ->value('cg.name') ?: 'X RPL 1';

                                $assignRows = \Illuminate\Support\Facades\DB::table('assignments as a')
                                    ->leftJoin('users as u', 'u.id', '=', 'a.created_by')
                                    ->where('a.status', '!=', 'draft')
                                    ->orderBy('a.due_date')
                                    ->select('a.*', 'u.name as teacher_name')
                                    ->get();

                                $newSubMap = \Illuminate\Support\Facades\Schema::hasTable('assignment_submissions')
                                    ? \Illuminate\Support\Facades\DB::table('assignment_submissions')->where('student_user_id', $uId)->get()->keyBy('assignment_id')
                                    : collect();
                                $oldSubMap = \Illuminate\Support\Facades\DB::table('submissions')->where('student_user_id', $uId)->get()->keyBy('assignment_id');

                                foreach ($assignRows as $ar) {
                                    $targets = array_values(array_filter(array_map('trim', explode(',', (string) ($ar->class_names ?? '')))));
                                    if (!empty($targets) && !in_array($enrollClass, $targets, true)) {
                                        continue;
                                    }
                                    $ns = $newSubMap->get($ar->id);
                                    $os = $oldSubMap->get($ar->id);

                                    if ($ns) {
                                        $subStatus = $ns->status ?: 'draft';
                                        $scoreVal = $ns->score !== null ? (int) $ns->score : null;
                                        $subAt = $ns->submitted_at ? \Carbon\Carbon::parse($ns->submitted_at) : null;
                                    } elseif ($os) {
                                        $isGraded = $os->graded_at !== null || $os->score !== null;
                                        $subStatus = $isGraded ? (((int) ($os->score ?? 100) >= 75) ? 'approved' : 'rejected') : 'submitted';
                                        $scoreVal = $os->score !== null ? (int) $os->score : null;
                                        $subAt = $os->submitted_at ? \Carbon\Carbon::parse($os->submitted_at) : null;
                                    } else {
                                        $subStatus = 'draft';
                                        $scoreVal = null;
                                        $subAt = null;
                                    }

                                    $isCompleted = $subStatus === 'approved';
                                    $isReviewing = $subStatus === 'submitted';
                                    $dueCarbon = $ar->due_date ? \Carbon\Carbon::parse($ar->due_date) : null;
                                    $isLate = $dueCarbon && !$subAt && $dueCarbon->isPast();

                                    $studentDbTasks[] = [
                                        'id' => (int) $ar->id,
                                        'title' => $ar->title,
                                        'description' => $ar->description ?: '',
                                        'class_names' => $ar->class_names ?: $enrollClass,
                                        'teacher_name' => $ar->teacher_name ?: 'Guru Pengampu',
                                        'due_label' => $dueCarbon ? $dueCarbon->translatedFormat('d M Y, H:i') . ' WIB' : 'Tidak ada tenggat',
                                        'due_long' => $dueCarbon ? $dueCarbon->translatedFormat('l, d F Y \p\u\k\u\l H:i') . ' WIB' : 'Sesuai jadwal kelas',
                                        'status' => $subStatus,
                                        'is_completed' => $isCompleted,
                                        'is_reviewing' => $isReviewing,
                                        'is_late' => $isLate,
                                        'score' => $scoreVal,
                                        'submitted_label' => $subAt ? $subAt->format('d M Y, H:i') : null,
                                        'filter_status' => $isCompleted ? 'Selesai' : 'Aktif',
                                    ];
                                }
                            }
                        } catch (\Throwable $e) {
                            $studentDbTasks = [];
                        }
                        $activeDbTasksCount = collect($studentDbTasks)->whereIn('status', ['draft', 'rejected'])->count();
                        $reviewDbTasksCount = collect($studentDbTasks)->where('status', 'submitted')->count();
                        $completedDbTasksCount = collect($studentDbTasks)->where('status', 'approved')->count();
                        $lateDbTasksCount = collect($studentDbTasks)->where('is_late', true)->count();
                        $heroDbTask = collect($studentDbTasks)->firstWhere('is_completed', false) ?? ($studentDbTasks[0] ?? null);
                    @endphp

                    <!-- 1. TUGAS LIST VIEW (100% DATA DATABASE) -->
                    <div id="tugasListView" style="display: flex; flex-direction: column; gap: 2rem;">
                    @if($heroDbTask)
                    <!-- A. HERO HIGHLIGHT BANNER -->
                    <div class="bg-gradient-to-br from-white via-[#eff6ff] to-[#dbeafe] border border-blue-200/70 rounded-3xl p-6 sm:p-8 flex flex-col sm:flex-row justify-between items-center gap-6 shadow-sm relative overflow-hidden">
                        <div class="absolute -top-10 right-12 w-32 h-32 rounded-full border-[10px] border-blue-200/50 pointer-events-none"></div>
                        <div class="absolute -bottom-14 right-28 w-44 h-44 rounded-full bg-blue-200/35 pointer-events-none"></div>

                        <div class="relative z-10 flex-1 text-left w-full">
                            <span class="bg-amber-100 border border-amber-200 text-amber-800 text-[10px] font-bold tracking-wider uppercase px-3 py-1 rounded-full inline-block mb-3">
                                {{ $heroDbTask['status'] === 'submitted' ? 'MENUNGGU REVIEW GURU' : ($heroDbTask['status'] === 'approved' ? 'TUGAS SELESAI' : ($heroDbTask['status'] === 'rejected' ? 'PERLU REVISI' : 'TUGAS AKTIF')) }}
                            </span>
                            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 mb-1.5 tracking-tight">
                                {{ $heroDbTask['title'] }}
                            </h1>
                            <p class="text-xs sm:text-sm text-slate-600 mb-5 leading-relaxed">
                                Batas pengumpulan: <span class="font-semibold text-slate-800">{{ $heroDbTask['due_long'] }}</span> &bull; Pengampu: {{ $heroDbTask['teacher_name'] }}
                            </p>
                            <a href="/siswa/belajar/matematika-terapan" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs px-5 py-3 rounded-xl shrink-0 shadow-xs transition-colors cursor-pointer inline-flex items-center gap-1.5">
                                <span>{{ $heroDbTask['status'] === 'submitted' ? 'Lihat Status Pengumpulan' : ($heroDbTask['status'] === 'approved' ? 'Lihat Detail Review' : 'Kumpulkan Tugas') }}</span>
                                <svg class="w-3.5 h-3.5 inline ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </a>
                        </div>

                        <div class="relative z-10 flex items-center justify-center shrink-0">
                            <div class="w-40 h-40 sm:w-44 sm:h-44 lg:w-48 lg:h-48 relative flex items-center justify-center">
                                <div class="absolute inset-4 rounded-full bg-white/75 shadow-inner pointer-events-none"></div>
                                <div class="absolute inset-6 rounded-full border border-blue-300/60 border-dashed pointer-events-none"></div>
                                <img src="/images/owl-hero-tugas.png"
                                     alt="Maskot Tugas & Ujian SMK Mutuharjo"
                                     class="relative z-10 w-full h-full object-contain drop-shadow-[0_12px_18px_rgba(37,99,235,0.2)] select-none pointer-events-none hover:scale-105 transition-transform duration-300" />
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- B. 3-COLUMN SUMMARY STATS ROW -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="bg-white rounded-2xl border border-slate-200 p-6 flex flex-col gap-2 shadow-2xs">
                            <span class="text-[10px] font-bold text-slate-400 tracking-wider uppercase font-sans">
                                MENUNGGU DIKERJAKAN
                            </span>
                            <div class="text-2xl font-extrabold text-slate-900 mt-0.5">
                                {{ $activeDbTasksCount }} Aktif
                            </div>
                            <span class="text-xs text-amber-600 font-medium mt-1">
                                {{ $reviewDbTasksCount > 0 ? $reviewDbTasksCount . ' tugas sedang direview guru' : ($activeDbTasksCount > 0 ? $activeDbTasksCount . ' tugas siap dikumpulkan' : 'Tidak ada tugas tertunda') }}
                            </span>
                        </div>

                        <div class="bg-white rounded-2xl border border-slate-200 p-6 flex flex-col gap-2 shadow-2xs">
                            <span class="text-[10px] font-bold text-slate-400 tracking-wider uppercase font-sans">
                                STATUS KETEPATAN
                            </span>
                            <div class="text-2xl font-extrabold text-slate-900 mt-0.5">
                                {{ $lateDbTasksCount }} Terlambat
                            </div>
                            <span class="text-xs text-slate-500 font-medium mt-1">
                                Semua tenggat tugas terpantau
                            </span>
                        </div>

                        <div class="bg-white rounded-2xl border border-slate-200 p-6 flex flex-col gap-2 shadow-2xs">
                            <span class="text-[10px] font-bold text-slate-400 tracking-wider uppercase font-sans">
                                SELESAI & DINILAI
                            </span>
                            <div class="text-2xl font-extrabold text-slate-900 mt-0.5">
                                {{ $completedDbTasksCount }} Selesai
                            </div>
                            <span class="text-xs text-emerald-600 font-medium flex items-center gap-1 mt-1">
                                <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                <span>{{ $completedDbTasksCount > 0 ? 'Sudah dinilai & diterima guru' : 'Belum ada tugas selesai dinilai' }}</span>
                            </span>
                        </div>
                    </div>

                    <!-- C. FILTER BAR (STATUS FILTER) -->
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 pt-1 mt-2">
                        <div class="flex flex-wrap gap-2.5" id="tugasTypeFilterContainer">
                            <button
                                type="button"
                                onclick="filterTugasType('Semua')"
                                data-type="Semua"
                                class="tugas-type-btn bg-blue-600 text-white rounded-full px-4 py-1.5 text-xs font-semibold shadow-xs transition-colors cursor-pointer"
                            >
                                Semua Tugas ({{ count($studentDbTasks) }})
                            </button>
                        </div>

                        <div class="bg-white border border-slate-200 p-1 rounded-xl flex gap-1 text-xs" id="tugasStatusFilterContainer">
                            <button
                                type="button"
                                onclick="filterTugasStatus('Semua')"
                                data-status="Semua"
                                class="tugas-status-btn bg-slate-900 text-white font-semibold px-3 py-1 rounded-lg transition-colors cursor-pointer shadow-2xs"
                            >
                                Semua
                            </button>
                            <button
                                type="button"
                                onclick="filterTugasStatus('Aktif')"
                                data-status="Aktif"
                                class="tugas-status-btn text-slate-600 hover:text-slate-900 hover:bg-slate-50 font-medium px-3 py-1 rounded-lg transition-colors cursor-pointer"
                            >
                                Aktif
                            </button>
                            <button
                                type="button"
                                onclick="filterTugasStatus('Selesai')"
                                data-status="Selesai"
                                class="tugas-status-btn text-slate-600 hover:text-slate-900 hover:bg-slate-50 font-medium px-3 py-1 rounded-lg transition-colors cursor-pointer"
                            >
                                Selesai
                            </button>
                        </div>
                    </div>

                    <!-- D. VERTICAL TASK CARDS LIST (DARI DATABASE) -->
                    <div class="flex flex-col gap-4" id="tugasCardsContainer">
                        @forelse($studentDbTasks as $tItem)
                            <div class="tugas-item-card bg-white rounded-2xl border border-slate-200 p-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 hover:shadow-md transition-shadow" data-type="Tugas" data-status="{{ $tItem['filter_status'] }}">
                                <div class="flex flex-col gap-2">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-blue-50 text-blue-600">Tugas</span>
                                        <span class="text-[11px] font-medium bg-slate-100 text-slate-600 px-2.5 py-0.5 rounded-md">{{ $tItem['class_names'] }}</span>
                                        @if($tItem['status'] === 'approved')
                                            <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700">✓ Diterima{{ $tItem['score'] !== null ? ' • Nilai ' . $tItem['score'] : '' }}</span>
                                        @elseif($tItem['status'] === 'submitted')
                                            <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-700">Sedang Proses Review</span>
                                        @elseif($tItem['status'] === 'rejected')
                                            <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-rose-50 text-rose-700">Perlu Revisi</span>
                                        @else
                                            <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-600">Belum Dikumpulkan</span>
                                        @endif
                                    </div>
                                    <h3 class="text-base font-bold text-slate-900 leading-snug">{{ $tItem['title'] }}</h3>
                                    <div class="text-xs text-slate-500 flex flex-wrap items-center gap-3">
                                        <span>Pengampu: <span class="text-slate-700 font-medium">{{ $tItem['teacher_name'] }}</span></span>
                                        <span>•</span>
                                        <span class="flex items-center gap-1.5">
                                            <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                            <span>{{ $tItem['submitted_label'] ? 'Dikumpulkan: ' . $tItem['submitted_label'] : 'Tenggat: ' . $tItem['due_label'] }}</span>
                                        </span>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 shrink-0 w-full md:w-auto">
                                    <a href="/siswa/belajar/matematika-terapan" class="w-full md:w-auto {{ $tItem['is_completed'] || $tItem['is_reviewing'] ? 'bg-white hover:bg-slate-50 border border-slate-300 text-slate-700' : 'bg-blue-600 hover:bg-blue-700 text-white shadow-sm' }} font-semibold text-xs px-5 py-2.5 rounded-xl shrink-0 transition-colors cursor-pointer flex items-center justify-center gap-1.5">
                                        <span>{{ $tItem['is_completed'] ? 'Lihat Detail & Nilai' : ($tItem['is_reviewing'] ? 'Lihat Status →' : ($tItem['status'] === 'rejected' ? 'Perbaiki Tugas →' : 'Kumpulkan Tugas →')) }}</span>
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-xs text-slate-500">
                                Belum ada tugas yang diberikan untuk kelas Anda di database.
                            </div>
                        @endforelse
                    </div>

                    </div>


                    <!-- DETAIL VIEW: PENGUMPULAN TUGAS (EXACT IMAGE_64.PNG) -->
                    <div id="tugasDetailView" style="display: none; flex-direction: column; gap: 1.5rem;">
                        
                        <!-- 1. TOP HERO BANNER: PENGUMPULAN TUGAS (CLEAN BLUE-WHITE + UPLOAD OWL MASCOT) -->
                        <div class="bg-gradient-to-br from-white via-[#eff6ff] to-[#dbeafe] border border-blue-200/70 rounded-3xl p-6 sm:p-8 shadow-sm flex flex-col lg:flex-row items-center justify-between gap-6 relative overflow-hidden">
                            <!-- Subtle Clean Geometric Rings -->
                            <div class="absolute -top-12 right-12 w-36 h-36 rounded-full border-[10px] border-blue-200/50 pointer-events-none"></div>
                            <div class="absolute -bottom-14 right-28 w-44 h-44 rounded-full bg-blue-200/35 pointer-events-none"></div>

                            <!-- Left Content -->
                            <div class="relative z-10 flex-1 w-full flex flex-col items-start gap-3">
                                <span class="bg-blue-100/80 border border-blue-200 text-blue-700 text-[10px] font-bold tracking-wider uppercase px-3 py-1 rounded-full inline-block">
                                    PENGAJAR TERDEKAT • H-2
                                </span>

                                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight leading-snug">
                                    Praktik UI/UX Slicing – Pemrograman Web Dasar
                                </h1>

                                <div class="flex flex-wrap items-center gap-x-4 gap-y-2 text-xs text-slate-600">
                                    <span class="flex items-center gap-1.5">
                                        <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                        <span>Batas pengumpulan: <strong class="font-semibold text-slate-800">Sabtu, 21 November 2026 pukul 23.59 WIB</strong></span>
                                    </span>
                                    <span class="flex items-center gap-1.5">
                                        <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                                        <span>Pengampu: <strong class="font-semibold text-slate-800">Bpk. Hendra Gunawan</strong></span>
                                    </span>
                                </div>

                                <div class="pt-1">
                                    <button
                                        type="button"
                                        onclick="backToTaskList()"
                                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white/95 border border-blue-200/80 text-slate-800 hover:bg-blue-50 hover:text-blue-700 text-xs font-bold transition shadow-2xs cursor-pointer"
                                    >
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                                        <span>Kembali ke Daftar Tugas</span>
                                    </button>
                                </div>
                            </div>

                            <!-- Right Visual: Upload Owl Mascot + Matching Elements -->
                            <div class="relative z-10 flex items-center justify-center shrink-0">
                                <div class="w-36 h-36 sm:w-44 sm:h-44 relative flex items-center justify-center">
                                    <div class="absolute inset-3 rounded-full bg-white/75 shadow-inner pointer-events-none"></div>
                                    <div class="absolute inset-5 rounded-full border border-blue-300/60 border-dashed pointer-events-none"></div>

                                    <!-- Upload Trajectory Arc -->
                                    <svg class="absolute -top-1 right-2 w-24 h-12 text-amber-400/70 pointer-events-none" viewBox="0 0 96 48" fill="none">
                                        <path d="M16 40 Q48 10 80 18" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-dasharray="5 5"/>
                                    </svg>

                                    <!-- Floating Cloud Upload Badge (Top Right) -->
                                    <div class="absolute -right-2 top-4 z-20 w-9 h-9 rounded-xl bg-white/95 border border-blue-100 shadow-sm flex items-center justify-center rotate-6 pointer-events-none">
                                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                        </svg>
                                    </div>

                                    <!-- Floating Document Badge (Left Bottom) -->
                                    <div class="absolute -left-2 bottom-6 z-20 w-8 h-8 rounded-xl bg-amber-50 border border-amber-200 shadow-sm flex items-center justify-center -rotate-12 pointer-events-none">
                                        <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                    </div>

                                    <!-- Sparkle Stars -->
                                    <svg class="absolute left-1 top-4 w-4 h-4 text-amber-400 pointer-events-none animate-pulse" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 2L14.2 9.8L22 12L14.2 14.2L12 22L9.8 14.2L2 12L9.8 9.8L12 2Z"/>
                                    </svg>
                                    <svg class="absolute right-0 bottom-4 w-3.5 h-3.5 text-blue-500/75 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 2L14.2 9.8L22 12L14.2 14.2L12 22L9.8 14.2L2 12L9.8 9.8L12 2Z"/>
                                    </svg>

                                    <!-- Upload Owl Mascot -->
                                    <img src="/images/owl-hero-upload.png"
                                         alt="Maskot Pengumpulan Tugas SMK Mutuharjo"
                                         class="relative z-10 w-full h-full object-contain drop-shadow-[0_12px_18px_rgba(37,99,235,0.2)] select-none pointer-events-none hover:scale-105 transition-transform duration-300" />
                                </div>
                            </div>
                        </div>

                        <!-- 2. TWO-COLUMN DETAILS TOP ROW -->
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                            
                            <!-- Left Card: Informasi Tugas (7 cols) -->
                            <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-6 flex flex-col justify-between gap-5 shadow-xs">
                                <div class="flex flex-col gap-3">
                                    <div class="flex items-center gap-2">
                                        <div class="w-7 h-7 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center">
                                            <svg class="w-4 h-4 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                                        </div>
                                        <h2 class="font-bold text-slate-900 text-sm">Informasi Tugas</h2>
                                    </div>

                                    <div>
                                        <h3 class="text-lg font-extrabold text-slate-900">Praktik UI/UX Slicing</h3>
                                        <p class="text-xs text-slate-600 leading-relaxed mt-2">
                                            Lakukan praktik slicing halaman web sesuai dengan desain yang diberikan. Pastikan tampilan responsif dan sesuai dengan ketentuan yang ada.
                                        </p>
                                    </div>
                                </div>

                                <!-- 3-Column Info Strip -->
                                <div class="pt-4 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                                    <div class="flex items-start gap-2.5">
                                        <div class="text-blue-600 mt-0.5">
                                            <svg class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                        </div>
                                        <div>
                                            <span class="text-[10px] text-slate-400 block font-medium">Batas Pengumpulan</span>
                                            <span class="font-bold text-slate-800 leading-tight block mt-0.5">
                                                Sabtu, 21 November 2026<br />23:59 WIB
                                            </span>
                                        </div>
                                    </div>

                                    <div class="flex items-start gap-2.5">
                                        <div class="text-blue-600 mt-0.5">
                                            <svg class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" /></svg>
                                        </div>
                                        <div>
                                            <span class="text-[10px] text-slate-400 block font-medium">Jenis Tugas</span>
                                            <span class="font-bold text-slate-800 block mt-0.5">
                                                Praktik / Project
                                            </span>
                                        </div>
                                    </div>

                                    <div class="flex items-start gap-2.5">
                                        <div class="text-blue-600 mt-0.5">
                                            <svg class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                                        </div>
                                        <div>
                                            <span class="text-[10px] text-slate-400 block font-medium">Pengampu</span>
                                            <span class="font-bold text-slate-800 block mt-0.5">
                                                Bpk. Hendra Gunawan
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Card: Ketentuan Pengumpulan (5 cols) -->
                            <div class="lg:col-span-5 bg-blue-50/50 rounded-2xl border border-blue-100 p-6 flex flex-col gap-4 shadow-xs">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center">
                                        <svg class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    </div>
                                    <h2 class="font-bold text-slate-900 text-sm">Ketentuan Pengumpulan</h2>
                                </div>

                                <ul class="flex flex-col gap-2.5 text-xs text-slate-700 leading-relaxed">
                                    <li class="flex items-start gap-2.5">
                                        <div class="text-blue-600 mt-0.5 shrink-0">
                                            <svg class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                        </div>
                                        <span>Format diizinkan: <strong>PDF, DOC, DOCX, PPT, PPTX, XLS, XLSX, JPG, PNG, ZIP, RAR</strong></span>
                                    </li>
                                    <li class="flex items-start gap-2.5">
                                        <div class="text-blue-600 mt-0.5 shrink-0">
                                            <svg class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                        </div>
                                        <span>Nama file: <strong>NIS_Nama_Tugas</strong></span>
                                    </li>
                                    <li class="flex items-start gap-2.5">
                                        <div class="text-blue-600 mt-0.5 shrink-0">
                                            <svg class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                        </div>
                                        <span>Ukuran file maksimal: <strong>5 MB</strong></span>
                                    </li>
                                    <li class="flex items-start gap-2.5">
                                        <div class="text-blue-600 mt-0.5 shrink-0">
                                            <svg class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                        </div>
                                        <span>Pastikan tugas sesuai instruksi dan dapat terbaca/dibuka dengan baik</span>
                                    </li>
                                </ul>
                            </div>

                        </div>

                        <!-- 3. UNIVERSAL KUMPULKAN TUGAS CARD -->
                        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-7 flex flex-col gap-5 shadow-xs">
                            
                            <!-- Header & Subtitle -->
                            <div class="flex flex-col gap-1">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center">
                                        <svg class="w-4 h-4 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" /></svg>
                                    </div>
                                    <h2 class="font-bold text-slate-900 text-base">Kumpulkan Tugas</h2>
                                </div>
                                <p class="text-xs text-slate-500 leading-relaxed ml-9">
                                    Unggah berkas tugas kamu di bawah ini (bisa berupa dokumen, gambar, proyek, atau rekam kamera langsung). Status pengumpulan akan diperbarui secara otomatis.
                                </p>
                            </div>

                            <!-- Hidden File Inputs -->
                            <input type="file" id="tugasFileInput" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.jpg,.jpeg,.png,.zip,.rar" multiple class="hidden" onchange="handleTaskFileSelected(event)" />
                            <input type="file" id="tugasCameraInput" accept="image/*" capture="environment" class="hidden" onchange="handleTaskFileSelected(event)" />

                            <!-- Dropzone Area -->
                            <div
                                onclick="document.getElementById('tugasFileInput').click()"
                                ondragover="event.preventDefault()"
                                ondrop="handleTaskFileDrop(event)"
                                class="border-2 border-dashed border-slate-200 hover:border-blue-500 hover:bg-blue-50/20 transition-all rounded-2xl p-8 sm:p-10 flex flex-col items-center justify-center text-center cursor-pointer relative gap-2 group"
                            >
                                <div class="w-14 h-14 rounded-full bg-blue-50 group-hover:bg-blue-100 flex items-center justify-center transition-colors">
                                    <svg class="w-7 h-7 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" /></svg>
                                </div>
                                
                                <div class="flex flex-col gap-0.5">
                                    <span class="font-bold text-sm text-slate-900 group-hover:text-blue-600 transition-colors">
                                        Klik untuk mengunggah file
                                    </span>
                                    <span class="text-xs text-slate-500">
                                        atau drag & drop file di sini
                                    </span>
                                </div>

                                <div class="mt-2 bg-slate-50 border border-slate-200 rounded-xl px-4 py-2 text-[11px] text-slate-600 flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-3">
                                    <span>Format diizinkan: <strong class="text-slate-800">PDF, DOCX, PPTX, XLSX, JPG, PNG, ZIP</strong></span>
                                    <span class="hidden sm:inline text-slate-300">|</span>
                                    <span>Ukuran maksimal: <strong class="text-slate-800">5 MB</strong></span>
                                </div>

                                <!-- Camera Button -->
                                <button
                                    type="button"
                                    onclick="event.stopPropagation(); document.getElementById('tugasCameraInput').click();"
                                    class="mt-2 sm:mt-0 sm:absolute sm:bottom-4 sm:right-4 bg-blue-50 hover:bg-blue-100 text-blue-600 border border-blue-200 px-3 py-1.5 rounded-lg flex items-center gap-1.5 text-xs font-semibold shadow-2xs transition-colors cursor-pointer"
                                >
                                    <svg class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                    <span>Ambil Foto / Gambar dari Kamera</span>
                                </button>
                            </div>

                            <!-- Error Alert Box Upload Tugas -->
                            <div id="tugasFileErrorBox" class="hidden bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold px-4 py-3 rounded-xl flex items-center justify-between gap-2">
                                <span id="tugasFileErrorText"></span>
                                <button type="button" onclick="document.getElementById('tugasFileErrorBox').classList.add('hidden')" class="text-rose-500 hover:text-rose-700 font-bold cursor-pointer">&times;</button>
                            </div>

                            <!-- List Berkas Terunggah (Dynamic Container) -->
                            <div id="tugasUploadedFilesList" class="flex flex-col gap-3 pt-2">
                                <!-- File 1: PDF -->
                                <div id="item-tugas-file-1" class="p-3.5 bg-slate-50 border border-slate-200 rounded-xl flex items-center justify-between gap-4 hover:border-slate-300 transition-colors">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-9 h-9 rounded-lg flex items-center justify-center text-[10px] font-mono font-bold shrink-0 bg-red-500 text-white">
                                            PDF
                                        </div>
                                        <div class="flex flex-col min-w-0">
                                            <span class="text-xs font-bold text-slate-900 truncate">NIS12_Tugas_Praktik_Analisis.pdf</span>
                                            <span class="text-[11px] text-slate-500">1.8 MB • Diunggah pada 21 Nov 2026, 20:45</span>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2.5 shrink-0">
                                        <div class="bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs px-2.5 py-1 rounded-lg flex items-center gap-1 font-semibold">
                                            <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                            <span>File Valid</span>
                                        </div>
                                        <button type="button" onclick="removeTaskFileItem('item-tugas-file-1')" class="text-red-500 bg-red-50 hover:bg-red-100 border border-red-200 px-3 py-1 rounded-lg flex items-center gap-1 text-xs font-semibold transition-colors cursor-pointer">
                                            <svg class="w-3.5 h-3.5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                            <span>Hapus</span>
                                        </button>
                                    </div>
                                </div>

                                <!-- File 2: JPG with Miniature Thumbnail Preview -->
                                <div id="item-tugas-file-2" class="p-3.5 bg-slate-50 border border-slate-200 rounded-xl flex items-center justify-between gap-4 hover:border-slate-300 transition-colors">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-9 h-9 rounded-lg flex items-center justify-center text-[10px] font-mono font-bold shrink-0 bg-emerald-600 text-white">
                                            JPG
                                        </div>
                                        <div class="flex flex-col min-w-0">
                                            <span class="text-xs font-bold text-slate-900 truncate">NIS12_Tugas_Sketsa_Seni.jpg</span>
                                            <span class="text-[11px] text-slate-500">4.2 MB • Diunggah pada 21 Nov 2026, 20:48</span>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2.5 shrink-0">
                                        <!-- Thumbnail sketch preview -->
                                        <img src="data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='100' height='75' viewBox='0 0 100 75'><rect width='100' height='75' fill='%23f1f5f9'/><path d='M10 65 L35 30 L55 50 L70 35 L90 65 Z' fill='%2394a3b8'/><circle cx='75' cy='22' r='8' fill='%23cbd5e1'/><path d='M20 60 Q40 45 60 60 T90 60' stroke='%23475569' stroke-width='2' fill='none'/></svg>" alt="Preview Sketsa" class="h-9 w-12 rounded object-cover border border-slate-200" />
                                        
                                        <div class="bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs px-2.5 py-1 rounded-lg flex items-center gap-1 font-semibold">
                                            <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                            <span>File Valid</span>
                                        </div>
                                        <button type="button" onclick="removeTaskFileItem('item-tugas-file-2')" class="text-red-500 bg-red-50 hover:bg-red-100 border border-red-200 px-3 py-1 rounded-lg flex items-center gap-1 text-xs font-semibold transition-colors cursor-pointer">
                                            <svg class="w-3.5 h-3.5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                            <span>Hapus</span>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Tombol Kirim dan Kumpulkan Tugas -->
                            <div class="pt-2">
                                <button
                                    id="btnSubmitTaskAction"
                                    type="button"
                                    onclick="submitTaskFilesAction()"
                                    class="w-full bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-bold py-3.5 rounded-xl flex items-center justify-center gap-2 text-sm shadow-md shadow-blue-500/20 transition-all cursor-pointer"
                                >
                                    <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" /></svg>
                                    <span>Kirim dan Kumpulkan Tugas</span>
                                </button>
                            </div>

                        </div>

                    </div>


                </div>

<!-- ================= TAB CONTENT 6: PENCAPAIAN (MEDALI) ================= -->
                <div id="tabContentMedali" class="w-full min-w-0 max-w-full flex-col gap-8" style="display: none; flex-direction: column; gap: 2rem;">
                    
                    <!-- --- A. HERO LEVEL & XP BANNER (CLEAN BLUE-WHITE + GOLD MEDAL OWL MASCOT) --- -->
                    <div class="bg-gradient-to-br from-white via-[#eff6ff] to-[#dbeafe] border border-blue-200/70 rounded-3xl p-6 sm:p-8 flex flex-col sm:flex-row justify-between items-center gap-6 shadow-sm relative overflow-hidden">
                        <!-- Subtle Clean Geometric Rings -->
                        <div class="absolute -top-10 right-12 w-32 h-32 rounded-full border-[10px] border-blue-200/50 pointer-events-none"></div>
                        <div class="absolute -bottom-14 right-28 w-44 h-44 rounded-full bg-blue-200/35 pointer-events-none"></div>

                        <!-- Left Side -->
                        <div class="flex-1 relative z-10 text-left w-full">
                            <span class="bg-amber-100 border border-amber-200 text-amber-800 text-[10px] font-bold tracking-wider uppercase px-3 py-1 rounded-full inline-block mb-3">
                                LEVEL 4 &bull; DEVELOPER MUDA PPLG
                            </span>
                            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mb-1.5 tracking-tight">
                                340 XP Terkumpul
                            </h1>
                            <p class="text-xs sm:text-sm text-slate-600 mb-4 max-w-xl leading-relaxed">
                                Butuh 160 XP lagi untuk naik ke Level 5 (Calon Engineer Handal). Selesaikan modul dan kuis tepat waktu untuk membuka medali baru!
                            </p>
                            
                            <!-- XP Progress Bar -->
                            <div class="flex items-center gap-3 mb-4 max-w-md">
                                <div class="h-2.5 w-full bg-blue-100 rounded-full overflow-hidden border border-blue-200/60">
                                    <div class="h-full bg-amber-400 rounded-full" style="width: 68%;"></div>
                                </div>
                                <span class="text-xs font-extrabold text-amber-700 tabular-nums">68%</span>
                            </div>

                            <!-- Compact Medal & Rank Chip -->
                            <div class="inline-flex items-center gap-2.5 bg-white/90 border border-blue-100 rounded-xl px-3.5 py-2 shadow-2xs">
                                <span class="w-6 h-6 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.504-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.003 0H9.497m5.003 0a7.5 7.5 0 005.25-7.125V5.25A2.25 2.25 0 0017.5 3h-11A2.25 2.25 0 004.25 5.25v2c0 3.393 2.26 6.262 5.25 7.125" />
                                    </svg>
                                </span>
                                <span class="text-xs font-bold text-slate-800">3 Medali Diraih</span>
                                <span class="text-slate-300">&bull;</span>
                                <span class="text-xs font-medium text-slate-500">Peringkat #4 di Kelas X RPL 1</span>
                            </div>
                        </div>

                        <!-- Right Visual: Gold Medal Owl Mascot + Matching Achievement Elements -->
                        <div class="relative z-10 flex items-center justify-center shrink-0 sm:mr-8 lg:mr-14">
                            <div class="w-40 h-40 sm:w-44 sm:h-44 lg:w-48 lg:h-48 relative flex items-center justify-center">
                                <div class="absolute inset-4 rounded-full bg-white/75 shadow-inner pointer-events-none"></div>
                                <div class="absolute inset-6 rounded-full border border-amber-300/60 border-dashed pointer-events-none"></div>

                                <!-- Floating Trophy Badge (Left Top) -->
                                <div class="absolute -left-3 top-6 z-20 w-8 h-8 rounded-xl bg-amber-50 border border-amber-200 shadow-sm flex items-center justify-center -rotate-12 pointer-events-none">
                                    <svg class="w-4 h-4 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.504-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.003 0H9.497m5.003 0a7.5 7.5 0 005.25-7.125V5.25A2.25 2.25 0 0017.5 3h-11A2.25 2.25 0 004.25 5.25v2c0 3.393 2.26 6.262 5.25 7.125" />
                                    </svg>
                                </div>

                                <!-- Floating XP Pill (Right Bottom) -->
                                <div class="absolute -right-2 bottom-5 z-20 px-2.5 py-1 rounded-xl bg-white/95 border border-blue-100 shadow-sm flex items-center gap-1 pointer-events-none">
                                    <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                                    <span class="text-[10px] font-extrabold text-slate-700">340 XP</span>
                                </div>

                                <!-- Gold Sparkle Stars -->
                                <svg class="absolute -right-1 top-5 w-5 h-5 text-amber-400 pointer-events-none animate-pulse" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 2L14.2 9.8L22 12L14.2 14.2L12 22L9.8 14.2L2 12L9.8 9.8L12 2Z"/>
                                </svg>

                                <!-- Gold Medal Owl Mascot -->
                                <img src="/images/owl-hero-medali.png"
                                     alt="Maskot Pencapaian Siswa SMK Mutuharjo"
                                     class="relative z-10 w-full h-full object-contain drop-shadow-[0_12px_18px_rgba(37,99,235,0.2)] select-none pointer-events-none hover:scale-105 transition-transform duration-300" />
                            </div>
                        </div>
                    </div>

                    <!-- --- B. 3-COLUMN SUMMARY STATS ROW --- -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        
                        <!-- Card 1 -->
                        <div class="bg-white rounded-2xl border border-slate-200 p-6 flex flex-col gap-2 shadow-2xs">
                            <span class="text-[10px] font-bold text-slate-400 tracking-wider uppercase font-sans">
                                MEDALI TERBUKA
                            </span>
                            <div class="text-2xl font-extrabold text-slate-900 mt-0.5">
                                3 dari 6
                            </div>
                            <span class="text-xs text-emerald-600 font-medium flex items-center gap-1 mt-1">
                                <svg class="w-3.5 h-3.5 text-emerald-600 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                <span>50% koleksi pencapaian selesai</span>
                            </span>
                        </div>

                        <!-- Card 2 -->
                        <div class="bg-white rounded-2xl border border-slate-200 p-6 flex flex-col gap-2 shadow-2xs">
                            <span class="text-[10px] font-bold text-slate-400 tracking-wider uppercase font-sans">
                                TOTAL POIN XP
                            </span>
                            <div class="text-2xl font-extrabold text-slate-900 mt-0.5">
                                340 XP
                            </div>
                            <span class="text-xs text-blue-600 font-medium mt-1">
                                +50 XP diperoleh minggu ini
                            </span>
                        </div>

                        <!-- Card 3 -->
                        <div class="bg-white rounded-2xl border border-slate-200 p-6 flex flex-col gap-2 shadow-2xs">
                            <span class="text-[10px] font-bold text-slate-400 tracking-wider uppercase font-sans">
                                STREAK BELAJAR
                            </span>
                            <div class="text-2xl font-extrabold text-slate-900 mt-0.5">
                                12 Hari
                            </div>
                            <span class="text-xs text-amber-600 font-medium mt-1">
                                🔥 Rekor terpanjang: 14 hari
                            </span>
                        </div>

                    </div>

                    <!-- --- C. FILTER TABS BAR --- -->
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 pt-1 mt-2">
                        <div>
                            <h2 class="text-lg font-bold text-slate-900">
                                Koleksi Lencana & Medali
                            </h2>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Raih medali dari keaktifan belajar, ketepatan tugas, dan nilai evaluasi.
                            </p>
                        </div>

                        <!-- Filter Pills -->
                        <div class="flex flex-wrap gap-2.5" id="medaliFilterContainer">
                            <button
                                type="button"
                                onclick="filterMedaliStatus('Semua')"
                                data-status="Semua"
                                class="medali-filter-btn bg-blue-600 text-white rounded-full px-4 py-1.5 text-xs font-semibold shadow-xs transition-colors cursor-pointer"
                            >
                                Semua (6)
                            </button>
                            <button
                                type="button"
                                onclick="filterMedaliStatus('Sudah Diraih')"
                                data-status="Sudah Diraih"
                                class="medali-filter-btn bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 rounded-full px-4 py-1.5 text-xs font-medium transition-colors cursor-pointer"
                            >
                                Sudah Diraih (3)
                            </button>
                            <button
                                type="button"
                                onclick="filterMedaliStatus('Dalam Proses')"
                                data-status="Dalam Proses"
                                class="medali-filter-btn bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 rounded-full px-4 py-1.5 text-xs font-medium transition-colors cursor-pointer"
                            >
                                Dalam Proses (2)
                            </button>
                            <button
                                type="button"
                                onclick="filterMedaliStatus('Terkunci')"
                                data-status="Terkunci"
                                class="medali-filter-btn bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 rounded-full px-4 py-1.5 text-xs font-medium transition-colors cursor-pointer"
                            >
                                Terkunci (1)
                            </button>
                        </div>
                    </div>

                    <!-- --- D. 3-COLUMN MEDAL CARDS GRID --- -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="medaliCardsGrid">
                        
                        <!-- Medal 1: Gold -->
                        <div class="medali-card bg-white rounded-2xl border border-slate-200 p-6 flex flex-col justify-between gap-5 hover:shadow-md transition-shadow" data-status="Sudah Diraih">
                            <div class="flex items-start justify-between gap-2">
                                <div class="h-14 w-14 rounded-2xl flex items-center justify-center shrink-0 bg-amber-50">
                                    <svg class="w-8 h-8" viewBox="0 0 36 36" fill="none">
                                        <circle cx="18" cy="20" r="13" fill="#FBBF24" stroke="#D97706" stroke-width="2" />
                                        <circle cx="18" cy="20" r="9" fill="#F59E0B" />
                                        <path d="M18 14L19.8 17.6L23.8 18.2L20.9 21L21.6 25L18 23.1L14.4 25L15.1 21L12.2 18.2L16.2 17.6L18 14Z" fill="#FEF3C7" />
                                        <path d="M12 3L15 11H21L24 3H19L18 7L17 3H12Z" fill="#3B82F6" />
                                    </svg>
                                </div>
                                <div class="flex flex-col items-end gap-1">
                                    <span class="bg-emerald-50 text-emerald-700 text-[11px] font-semibold px-2.5 py-0.5 rounded-full flex items-center">
                                        <svg class="w-3 h-3 text-emerald-600 inline mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                        <span>Diraih</span>
                                    </span>
                                    <span class="text-[11px] font-bold text-amber-600 font-sans tabular-nums">+50 XP</span>
                                </div>
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-900 text-base leading-snug">Medali Keaktifan</h3>
                                <p class="text-xs text-slate-500 leading-relaxed mt-1">Selesaikan 10 materi pelajaran berturut-turut tanpa absen.</p>
                            </div>
                            <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-[11px]">
                                <span class="text-slate-400 font-medium">Diraih 15 Nov 2026</span>
                                <span class="text-emerald-600 font-semibold">Tampil di Portofolio</span>
                            </div>
                        </div>

                        <!-- Medal 2: Silver -->
                        <div class="medali-card bg-white rounded-2xl border border-slate-200 p-6 flex flex-col justify-between gap-5 hover:shadow-md transition-shadow" data-status="Sudah Diraih">
                            <div class="flex items-start justify-between gap-2">
                                <div class="h-14 w-14 rounded-2xl flex items-center justify-center shrink-0 bg-slate-100">
                                    <svg class="w-8 h-8" viewBox="0 0 36 36" fill="none">
                                        <circle cx="18" cy="20" r="13" fill="#E2E8F0" stroke="#94A3B8" stroke-width="2" />
                                        <circle cx="18" cy="20" r="9" fill="#CBD5E1" />
                                        <path d="M18 14L19.8 17.6L23.8 18.2L20.9 21L21.6 25L18 23.1L14.4 25L15.1 21L12.2 18.2L16.2 17.6L18 14Z" fill="#F8FAFC" />
                                        <path d="M12 3L15 11H21L24 3H19L18 7L17 3H12Z" fill="#6366F1" />
                                    </svg>
                                </div>
                                <div class="flex flex-col items-end gap-1">
                                    <span class="bg-emerald-50 text-emerald-700 text-[11px] font-semibold px-2.5 py-0.5 rounded-full flex items-center">
                                        <svg class="w-3 h-3 text-emerald-600 inline mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                        <span>Diraih</span>
                                    </span>
                                    <span class="text-[11px] font-bold text-amber-600 font-sans tabular-nums">+40 XP</span>
                                </div>
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-900 text-base leading-snug">Pengumpul Tepat Waktu</h3>
                                <p class="text-xs text-slate-500 leading-relaxed mt-1">Kumpulkan 5 tugas praktikum sebelum tenggat waktu berturut-turut.</p>
                            </div>
                            <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-[11px]">
                                <span class="text-slate-400 font-medium">Diraih 14 Nov 2026</span>
                                <span class="text-emerald-600 font-semibold">Tampil di Portofolio</span>
                            </div>
                        </div>

                        <!-- Medal 3: Bronze -->
                        <div class="medali-card bg-white rounded-2xl border border-slate-200 p-6 flex flex-col justify-between gap-5 hover:shadow-md transition-shadow" data-status="Sudah Diraih">
                            <div class="flex items-start justify-between gap-2">
                                <div class="h-14 w-14 rounded-2xl flex items-center justify-center shrink-0 bg-orange-50">
                                    <svg class="w-8 h-8" viewBox="0 0 36 36" fill="none">
                                        <circle cx="18" cy="20" r="13" fill="#FDBA74" stroke="#C2410C" stroke-width="2" />
                                        <circle cx="18" cy="20" r="9" fill="#FB923C" />
                                        <path d="M18 14L19.8 17.6L23.8 18.2L20.9 21L21.6 25L18 23.1L14.4 25L15.1 21L12.2 18.2L16.2 17.6L18 14Z" fill="#FFF7ED" />
                                        <path d="M12 3L15 11H21L24 3H19L18 7L17 3H12Z" fill="#EF4444" />
                                    </svg>
                                </div>
                                <div class="flex flex-col items-end gap-1">
                                    <span class="bg-emerald-50 text-emerald-700 text-[11px] font-semibold px-2.5 py-0.5 rounded-full flex items-center">
                                        <svg class="w-3 h-3 text-emerald-600 inline mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                        <span>Diraih</span>
                                    </span>
                                    <span class="text-[11px] font-bold text-amber-600 font-sans tabular-nums">+30 XP</span>
                                </div>
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-900 text-base leading-snug">Penjelajah HTML5</h3>
                                <p class="text-xs text-slate-500 leading-relaxed mt-1">Tuntaskan seluruh modul Dasar-Dasar HTML dengan nilai akhir di atas 85.</p>
                            </div>
                            <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-[11px]">
                                <span class="text-slate-400 font-medium">Diraih 10 Nov 2026</span>
                                <span class="text-emerald-600 font-semibold">Tampil di Portofolio</span>
                            </div>
                        </div>

                        <!-- Medal 4: Blue In-Progress -->
                        <div class="medali-card bg-white rounded-2xl border border-slate-200 p-6 flex flex-col justify-between gap-5 transition-all" data-status="Dalam Proses">
                            <div class="flex items-start justify-between gap-2">
                                <div class="h-14 w-14 rounded-2xl flex items-center justify-center shrink-0 bg-blue-50">
                                    <svg class="w-8 h-8" viewBox="0 0 36 36" fill="none">
                                        <circle cx="18" cy="20" r="13" fill="#BFDBFE" stroke="#2563EB" stroke-width="2" />
                                        <circle cx="18" cy="20" r="9" fill="#60A5FA" />
                                        <path d="M18 14L19.8 17.6L23.8 18.2L20.9 21L21.6 25L18 23.1L14.4 25L15.1 21L12.2 18.2L16.2 17.6L18 14Z" fill="#EFF6FF" />
                                        <path d="M12 3L15 11H21L24 3H19L18 7L17 3H12Z" fill="#3B82F6" />
                                    </svg>
                                </div>
                                <div class="flex flex-col items-end gap-1">
                                    <span class="bg-blue-50 text-blue-600 text-[11px] font-semibold px-2.5 py-0.5 rounded-full">
                                        Dalam Proses
                                    </span>
                                    <span class="text-[11px] font-bold text-amber-600 font-sans tabular-nums">+60 XP</span>
                                </div>
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-900 text-base leading-snug">Master Database SQL</h3>
                                <p class="text-xs text-slate-500 leading-relaxed mt-1">Selesaikan semua modul & kuis Dasar-Dasar Database dengan nilai minimal 90.</p>
                            </div>
                            <div class="pt-4 border-t border-slate-100">
                                <div class="flex justify-between text-[11px] font-semibold text-slate-700 mb-1.5">
                                    <span>16 / 20 Modul</span>
                                    <span class="text-blue-600">80%</span>
                                </div>
                                <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-blue-600 rounded-full" style="width: 80%;"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Medal 5: Blue In-Progress -->
                        <div class="medali-card bg-white rounded-2xl border border-slate-200 p-6 flex flex-col justify-between gap-5 transition-all" data-status="Dalam Proses">
                            <div class="flex items-start justify-between gap-2">
                                <div class="h-14 w-14 rounded-2xl flex items-center justify-center shrink-0 bg-blue-50">
                                    <svg class="w-8 h-8" viewBox="0 0 36 36" fill="none">
                                        <circle cx="18" cy="20" r="13" fill="#BFDBFE" stroke="#2563EB" stroke-width="2" />
                                        <circle cx="18" cy="20" r="9" fill="#60A5FA" />
                                        <path d="M18 14L19.8 17.6L23.8 18.2L20.9 21L21.6 25L18 23.1L14.4 25L15.1 21L12.2 18.2L16.2 17.6L18 14Z" fill="#EFF6FF" />
                                        <path d="M12 3L15 11H21L24 3H19L18 7L17 3H12Z" fill="#3B82F6" />
                                    </svg>
                                </div>
                                <div class="flex flex-col items-end gap-1">
                                    <span class="bg-blue-50 text-blue-600 text-[11px] font-semibold px-2.5 py-0.5 rounded-full">
                                        Dalam Proses
                                    </span>
                                    <span class="text-[11px] font-bold text-amber-600 font-sans tabular-nums">+40 XP</span>
                                </div>
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-900 text-base leading-snug">Juara Logika Matematika</h3>
                                <p class="text-xs text-slate-500 leading-relaxed mt-1">Lulus 3 kuis Matematika Terapan & Logika dengan nilai minimal 80.</p>
                            </div>
                            <div class="pt-4 border-t border-slate-100">
                                <div class="flex justify-between text-[11px] font-semibold text-slate-700 mb-1.5">
                                    <span>2 / 3 Kuis</span>
                                    <span class="text-blue-600">67%</span>
                                </div>
                                <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-blue-600 rounded-full" style="width: 67%;"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Medal 6: Gray Locked -->
                        <div class="medali-card bg-slate-50/80 rounded-2xl border border-dashed border-slate-300 p-6 flex flex-col justify-between gap-5 opacity-85 transition-all" data-status="Terkunci">
                            <div class="flex items-start justify-between gap-2">
                                <div class="h-14 w-14 rounded-2xl flex items-center justify-center shrink-0 bg-slate-200">
                                    <svg class="w-8 h-8" viewBox="0 0 36 36" fill="none">
                                        <circle cx="18" cy="20" r="13" fill="#E2E8F0" stroke="#94A3B8" stroke-width="2" stroke-dasharray="3 3" />
                                        <circle cx="18" cy="20" r="9" fill="#CBD5E1" />
                                        <path d="M15 18V16C15 14.3431 16.3431 13 18 13C19.6569 13 21 14.3431 21 16V18M13 18H23C23.5523 18 24 18.4477 24 19V24C24 24.5523 23.5523 25 23 25H13C12.4477 25 12 24.5523 12 24V19C12 18.4477 12.4477 18 13 18Z" stroke="#64748B" stroke-width="2" stroke-linecap="round" />
                                    </svg>
                                </div>
                                <div class="flex flex-col items-end gap-1">
                                    <span class="bg-slate-200 text-slate-600 text-[11px] font-semibold px-2.5 py-0.5 rounded-full flex items-center gap-1">
                                        <svg class="w-3 h-3 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                                        <span>Terkunci</span>
                                    </span>
                                    <span class="text-[11px] font-bold text-amber-600 font-sans tabular-nums">+100 XP</span>
                                </div>
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-900 text-base leading-snug">Bintang Capstone PPLG</h3>
                                <p class="text-xs text-slate-500 leading-relaxed mt-1">Publikasikan minimal 2 proyek aplikasi terverifikasi ke Portofolio Belajar.</p>
                            </div>
                            <div class="pt-4 border-t border-slate-100">
                                <div class="flex justify-between text-[11px] font-semibold text-slate-500 mb-1.5">
                                    <span>1 / 2 Proyek</span>
                                    <span>50%</span>
                                </div>
                                <div class="h-2 bg-slate-200 rounded-full overflow-hidden">
                                    <div class="h-full bg-slate-400 rounded-full" style="width: 50%;"></div>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>

                <!-- ================= TAB CONTENT 7: PENGATURAN AKUN ================= -->
                <div id="tabContentPengaturan" class="w-full min-w-0 max-w-full flex-col gap-6" style="display: none; flex-direction: column; gap: 1.5rem;">
                    
                    <section class="bg-gradient-to-br from-white via-[#eff6ff] to-[#dbeafe] border border-blue-200/70 rounded-[2rem] p-5 sm:p-8 lg:p-10 shadow-sm relative overflow-hidden flex flex-col lg:flex-row items-center justify-between gap-6">
                        <!-- Subtle Geometric Accents -->
                        <div class="absolute -top-12 right-12 w-36 h-36 rounded-full border-[10px] border-blue-200/45 pointer-events-none"></div>
                        <div class="absolute -bottom-16 right-24 w-48 h-48 rounded-full bg-blue-200/35 pointer-events-none"></div>

                        <div class="relative z-10 max-w-xl text-center md:text-left">
                            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                                Pengaturan Akun
                            </h1>
                            <p class="mt-3 text-sm sm:text-base text-slate-600 leading-relaxed max-w-[65ch]">
                                Untuk perubahan data, reset kata sandi, atau kendala akun sekolah, silakan hubungi admin.
                            </p>

                            <div class="mt-7">
                                <a href="{{ route('bantuan.hubungi-admin') }}"
                                   class="inline-flex items-center justify-center gap-3 rounded-2xl bg-blue-600 hover:bg-blue-700 active:scale-[0.99] text-white font-bold text-sm sm:text-base px-6 py-3.5 shadow-md shadow-blue-600/20 transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"/>
                                    </svg>
                                    <span>Hubungi Admin</span>
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                                    </svg>
                                </a>
                            </div>
                        </div>

                        <!-- Right Visual: Student Profile Card Owl Mascot + Matching Elements -->
                        <div class="relative z-10 flex items-center justify-center shrink-0">
                            <div class="w-48 h-48 sm:w-52 sm:h-52 relative flex items-center justify-center">
                                <div class="absolute inset-4 rounded-full bg-white/75 shadow-inner pointer-events-none"></div>
                                <div class="absolute inset-6 rounded-full border border-blue-300/60 border-dashed pointer-events-none"></div>

                                <!-- Curved Settings Arc -->
                                <svg class="absolute -top-1 left-4 w-28 h-10 text-blue-400/60 pointer-events-none" viewBox="0 0 96 40" fill="none">
                                    <path d="M12 30 Q48 6 84 18" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-dasharray="5 5"/>
                                </svg>

                                <!-- Floating Gear / Settings Badge (Top Right) -->
                                <div class="absolute -right-1 top-6 z-20 w-9 h-9 rounded-xl bg-white/95 border border-blue-100 shadow-sm flex items-center justify-center rotate-12 pointer-events-none">
                                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </div>

                                <!-- Floating Profile Card / Shield Badge (Bottom Left) -->
                                <div class="absolute -left-1 bottom-7 z-20 w-8 h-8 rounded-xl bg-amber-50 border border-amber-200 shadow-sm flex items-center justify-center -rotate-12 pointer-events-none">
                                    <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/>
                                    </svg>
                                </div>

                                <!-- Sparkle Stars -->
                                <svg class="absolute left-2 top-6 w-4 h-4 text-amber-400 pointer-events-none animate-pulse" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 2L14.2 9.8L22 12L14.2 14.2L12 22L9.8 14.2L2 12L9.8 9.8L12 2Z"/>
                                </svg>
                                <svg class="absolute right-1 bottom-6 w-3.5 h-3.5 text-blue-500/75 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 2L14.2 9.8L22 12L14.2 14.2L12 22L9.8 14.2L2 12L9.8 9.8L12 2Z"/>
                                </svg>

                                <img src="/images/owl-hero-settings.png"
                                     alt="Maskot Pengaturan Akun Siswa SMK Mutuharjo"
                                     class="relative z-10 w-full h-full object-contain scale-[1.18] drop-shadow-[0_12px_18px_rgba(37,99,235,0.2)] select-none pointer-events-none hover:scale-[1.22] transition-transform duration-300" />
                            </div>
                        </div>
                    </section>

                    <!-- Clean Read-Only Scope Note (No Form, No Save Button) -->
                    <section class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-2xs">
                        <h2 class="text-sm font-bold text-slate-900">Layanan Bantuan Akun Siswa</h2>
                        <div class="mt-4 divide-y divide-slate-100 text-sm">
                            <div class="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                                <span class="font-semibold text-slate-800">Perubahan Biodata &amp; NISN</span>
                                <span class="text-slate-500 text-xs sm:text-sm">Diverifikasi oleh Admin Tata Usaha &amp; Operator Sekolah</span>
                            </div>
                            <div class="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                                <span class="font-semibold text-slate-800">Reset Kata Sandi</span>
                                <span class="text-slate-500 text-xs sm:text-sm">Pemulihan akses login portal siswa</span>
                            </div>
                            <div class="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                                <span class="font-semibold text-slate-800">Kendala Akun &amp; Kelas</span>
                                <span class="text-slate-500 text-xs sm:text-sm">Penyesuaian rombel atau status keaktifan semester</span>
                            </div>
                        </div>
                    </section>

                </div>

</main>

        </div>

        <!-- Footer Copyright Note -->
        <p class="text-[11px] text-slate-400 text-center mt-10">
            &copy; 2026 SMK Muhammadiyah 1 Sukoharjo &bull; SIMUSA E-Learning Portal
        </p>

    </div>

    <!-- ================= EDIT AVATAR MODAL (Duolingo-Style Stacked Layout) ================= -->
    <div id="avatarModalOverlay" data-lenis-prevent="true" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-sm p-3 sm:p-4 overscroll-contain animate-in fade-in duration-200">
        <div class="bg-white rounded-[2rem] shadow-2xl w-full max-w-md sm:max-w-lg flex flex-col overflow-hidden max-h-[92vh] border border-slate-100">
            
            <!-- 1. TOP BAR: Close (X), Title, SELESAI -->
            <div class="px-5 py-3.5 bg-white border-b border-slate-100 flex items-center justify-between shrink-0">
                <button type="button"
                        onclick="closeAvatarModal()"
                        class="w-9 h-9 rounded-full hover:bg-slate-100 text-slate-400 hover:text-slate-700 flex items-center justify-center transition cursor-pointer"
                        aria-label="Tutup">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
                <h3 class="text-base font-extrabold text-slate-800 tracking-tight">
                    Edit Avatar
                </h3>
                <button type="button"
                        onclick="saveAvatarCustomization()"
                        class="px-3.5 py-1.5 rounded-xl text-xs font-extrabold tracking-wider uppercase text-sky-600 hover:bg-sky-50 active:scale-95 transition cursor-pointer">
                    Selesai
                </button>
            </div>

            <!-- 2. FULL-WIDTH COLORED AVATAR PREVIEW STAGE -->
            <div id="liveAvatarPreviewContainer" class="w-full h-56 sm:h-64 bg-gradient-to-b from-[#dbeafe] to-[#bfdbfe] relative overflow-hidden flex items-center justify-center shrink-0">
                <div id="liveAvatarStage" class="relative w-56 h-56 sm:w-64 sm:h-64 pointer-events-none select-none transition-transform duration-200" style="{{ $isFemaleAvatar ? 'transform: scale(1.95); transform-origin: 50% 0%;' : 'transform: scale(1.68); transform-origin: 50% 2%;' }}">
                    <!-- Layer 1: Base Karakter (z-10) -->
                    <img id="liveAvatarBase"
                         src="{{ $isFemaleAvatar ? '/assets/avatars/cewe/base.png' : '/assets/avatars/cowo/base.png' }}"
                         alt="Base Avatar"
                         class="{{ $isFemaleAvatar ? 'hidden' : 'relative z-10 w-full h-full object-contain' }}" />
                    <!-- Layer 2: Ekspresi Wajah (z-20 / z-30 untuk cewe) -->
                    <img id="liveAvatarExpr"
                         src="{{ $isFemaleAvatar ? '/assets/avatars/cewe/ekspresi/ekspresi-siswi-senyum.png' : '/assets/avatars/cowo/ekspresi/ekspresi-senyum.png' }}"
                         alt="Ekspresi Avatar"
                         class="absolute {{ $isFemaleAvatar ? 'z-30' : 'z-20' }} object-contain transition-opacity duration-200"
                         style="{{ $isFemaleAvatar ? 'width: 26.5%; left: 36.8%; top: 14.2%;' : 'width: 28%; left: 35.5%; top: 14%;' }}" />
                    <!-- Layer 3: Gaya Rambut / Hijab (z-30 / z-20 untuk cewe) -->
                    <img id="liveAvatarHair"
                         src="{{ $isFemaleAvatar ? '/assets/avatars/cewe/hijab/Figur dasar bersyal dengan bendera-4.png' : '/assets/avatars/cowo/rambut/rambut-belah-samping.png' }}"
                         alt="{{ $isFemaleAvatar ? 'Hijab Avatar' : 'Rambut Avatar' }}"
                         class="absolute {{ $isFemaleAvatar ? 'z-20' : 'z-30' }} object-contain transition-opacity duration-200"
                         style="{{ $isFemaleAvatar ? 'width: 68%; left: 16.35%; top: 1%; max-width: none; height: auto;' : 'width: 52%; left: 24%; top: -12.5%; filter: drop-shadow(0 3px 4px rgba(0,0,0,0.18));' }}" />
                    <!-- Layer 4: Kacamata (z-40) -->
                    <img id="liveAvatarGlasses"
                         src="{{ $isFemaleAvatar ? '/assets/avatars/cewe/kacamata/Bingkai kacamata oval rose gold transparan-1.png' : '/assets/avatars/cowo/kacamata/kacamata-bulat-hitam.png' }}"
                         alt="Kacamata Avatar"
                         class="absolute z-40 object-contain transition-opacity duration-200 hidden"
                         style="{{ $isFemaleAvatar ? 'width: 30.5%; left: 34.85%; top: 10.6%;' : 'width: 35%; left: 31.2%; top: 10.2%; filter: drop-shadow(0 2px 3px rgba(0,0,0,0.22));' }}" />
                </div>

                <!-- Locked Role & Gender Badges -->
                <div class="absolute bottom-3 left-3 right-3 flex items-center justify-between pointer-events-none">
                    <span class="px-2.5 py-1 rounded-full bg-white/85 backdrop-blur-sm text-slate-700 text-[11px] font-bold shadow-xs border border-white">
                        Role: Siswa
                    </span>
                    <span class="px-2.5 py-1 rounded-full bg-white/85 backdrop-blur-sm text-slate-700 text-[11px] font-bold shadow-xs border border-white">
                        Gender: {{ $isFemaleAvatar ? 'Perempuan' : 'Laki-laki' }}
                    </span>
                </div>
            </div>

            <!-- 3. ICON CATEGORY TABS BAR -->
            <div class="grid grid-cols-3 border-b border-slate-200 bg-white shrink-0">
                <button type="button" onclick="switchAvatarTab('hair')" data-avatar-tab="hair" class="avatar-tab-btn py-3 flex flex-col items-center justify-center gap-1 border-b-[3px] border-sky-500 text-sky-500 transition cursor-pointer" title="{{ $isFemaleAvatar ? 'Hijab' : 'Rambut' }}">
                    @if($isFemaleAvatar)
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3a6 6 0 0 0-6 6v4c0 2.5-1 5.5-2 7.5h16c-1-2-2-5-2-7.5V9a6 6 0 0 0-6-6Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.5 10.5c0-2.1 1.6-3.7 3.5-3.7s3.5 1.6 3.5 3.7c0 2.3-1.6 4.2-3.5 4.2s-3.5-1.9-3.5-4.2Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 15.5c2 1.8 4.2 2.5 5 2.5s3-.7 5-2.5" />
                        </svg>
                    @else
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 12a6 6 0 0 1 12 0c0-3-2-5.5-4.5-6.5-.5 1.5-2 2.5-4 2.5C7.5 8 6 9.8 6 12Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 13.5v1a5 5 0 0 0 10 0v-1" />
                        </svg>
                    @endif
                    <span class="text-[10px] font-bold">{{ $isFemaleAvatar ? 'Hijab' : 'Rambut' }}</span>
                </button>
                <button type="button" onclick="switchAvatarTab('expr')" data-avatar-tab="expr" class="avatar-tab-btn py-3 flex flex-col items-center justify-center gap-1 border-b-[3px] border-transparent text-slate-400 hover:text-slate-600 transition cursor-pointer" title="Ekspresi">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="9" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 10h.01M15 10h.01M8.5 14.5a4.5 4.5 0 007 0" />
                    </svg>
                    <span class="text-[10px] font-bold">Ekspresi</span>
                </button>
                <button type="button" onclick="switchAvatarTab('glasses')" data-avatar-tab="glasses" class="avatar-tab-btn py-3 flex flex-col items-center justify-center gap-1 border-b-[3px] border-transparent text-slate-400 hover:text-slate-600 transition cursor-pointer" title="Kacamata">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="7" cy="13" r="3.5" />
                        <circle cx="17" cy="13" r="3.5" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 13h3M3.5 13H2m20 0h-1.5" />
                    </svg>
                    <span class="text-[10px] font-bold">Kacamata</span>
                </button>
            </div>

            <!-- 4. SCROLLABLE OPTION GRID (1 CATEGORY AT A TIME) -->
            <div data-lenis-prevent="true" class="p-5 overflow-y-auto overscroll-contain flex-1 bg-white">
                
                <!-- PANEL 1: RAMBUT / HIJAB -->
                <div id="avatarTabPanel-hair" class="avatar-tab-panel space-y-3">
                    <h4 class="text-xs font-extrabold text-slate-700 uppercase tracking-wider">{{ $isFemaleAvatar ? 'Model Hijab' : 'Styling Rambut' }}</h4>
                    <div class="grid grid-cols-3 gap-3">
                        @if($isFemaleAvatar)
                            <button type="button" onclick="selectOption('hair', 'hijab-1')" data-opt="hair-hijab-1" class="opt-btn active-opt flex flex-col items-center justify-center p-3 rounded-2xl border-2 font-bold text-xs transition-all cursor-pointer text-center gap-1.5 select-none border-sky-400 bg-sky-50 text-sky-700">
                                <img src="/assets/avatars/cewe/hijab/Figur dasar bersyal dengan bendera-4.png" alt="Jilbab Depan" class="w-16 h-16 object-contain mx-auto pointer-events-none" />
                                <span>Jilbab Klasik</span>
                            </button>
                            <button type="button" onclick="selectOption('hair', 'hijab-2')" data-opt="hair-hijab-2" class="opt-btn flex flex-col items-center justify-center p-3 rounded-2xl border-2 font-bold text-xs transition-all cursor-pointer text-center gap-1.5 select-none border-slate-200 bg-white text-slate-600 hover:bg-slate-50">
                                <img src="/assets/avatars/cewe/hijab/Figur Crisscross terisolasi dengan bendera dan saku-2.png" alt="Hijab Silang" class="w-16 h-16 object-contain mx-auto pointer-events-none" />
                                <span>Hijab Silang</span>
                            </button>
                            <button type="button" onclick="selectOption('hair', 'hijab-3')" data-opt="hair-hijab-3" class="opt-btn flex flex-col items-center justify-center p-3 rounded-2xl border-2 font-bold text-xs transition-all cursor-pointer text-center gap-1.5 select-none border-slate-200 bg-white text-slate-600 hover:bg-slate-50">
                                <img src="/assets/avatars/cewe/hijab/Figur Turki bersyal dengan bendera-1.png" alt="Hijab Turki" class="w-16 h-16 object-contain mx-auto pointer-events-none" />
                                <span>Hijab Turki</span>
                            </button>
                            <button type="button" onclick="selectOption('hair', 'hijab-4')" data-opt="hair-hijab-4" class="opt-btn flex flex-col items-center justify-center p-3 rounded-2xl border-2 font-bold text-xs transition-all cursor-pointer text-center gap-1.5 select-none border-slate-200 bg-white text-slate-600 hover:bg-slate-50">
                                <img src="/assets/avatars/cewe/hijab/Figur Loose bersyal dengan saku tersembunyi-3.png" alt="Hijab Longgar" class="w-16 h-16 object-contain mx-auto pointer-events-none" />
                                <span>Hijab Longgar</span>
                            </button>
                        @else
                            <button type="button" onclick="selectOption('hair', 'belah-samping')" data-opt="hair-belah-samping" class="opt-btn active-opt flex flex-col items-center justify-center p-3 rounded-2xl border-2 font-bold text-xs transition-all cursor-pointer text-center gap-1.5 select-none border-sky-400 bg-sky-50 text-sky-700">
                                <img src="/assets/avatars/cowo/rambut/rambut-belah-samping.png" alt="Belah Samping" class="w-16 h-16 object-contain mx-auto pointer-events-none" />
                                <span>Belah Samping</span>
                            </button>
                            <button type="button" onclick="selectOption('hair', 'belah-tengah')" data-opt="hair-belah-tengah" class="opt-btn flex flex-col items-center justify-center p-3 rounded-2xl border-2 font-bold text-xs transition-all cursor-pointer text-center gap-1.5 select-none border-slate-200 bg-white text-slate-600 hover:bg-slate-50">
                                <img src="/assets/avatars/cowo/rambut/rambut-belah-tengah.png" alt="Belah Tengah" class="w-16 h-16 object-contain mx-auto pointer-events-none" />
                                <span>Belah Tengah</span>
                            </button>
                            <button type="button" onclick="selectOption('hair', 'keriting')" data-opt="hair-keriting" class="opt-btn flex flex-col items-center justify-center p-3 rounded-2xl border-2 font-bold text-xs transition-all cursor-pointer text-center gap-1.5 select-none border-slate-200 bg-white text-slate-600 hover:bg-slate-50">
                                <img src="/assets/avatars/cowo/rambut/rambut-keriting.png" alt="Keriting" class="w-16 h-16 object-contain mx-auto pointer-events-none" />
                                <span>Keriting</span>
                            </button>
                            <button type="button" onclick="selectOption('hair', 'poni-pendek')" data-opt="hair-poni-pendek" class="opt-btn flex flex-col items-center justify-center p-3 rounded-2xl border-2 font-bold text-xs transition-all cursor-pointer text-center gap-1.5 select-none border-slate-200 bg-white text-slate-600 hover:bg-slate-50">
                                <img src="/assets/avatars/cowo/rambut/rambut-poni-pendek.png" alt="Poni Pendek" class="w-16 h-16 object-contain mx-auto pointer-events-none" />
                                <span>Poni Pendek</span>
                            </button>
                        @endif
                    </div>
                </div>

                <!-- PANEL 2: EKSPRESI -->
                <div id="avatarTabPanel-expr" class="avatar-tab-panel hidden space-y-3">
                    <h4 class="text-xs font-extrabold text-slate-700 uppercase tracking-wider">Ekspresi Wajah</h4>
                    <div class="grid grid-cols-3 gap-3">
                        <button type="button" onclick="selectOption('expr', 'senyum')" data-opt="expr-senyum" class="opt-btn active-opt flex flex-col items-center justify-center p-3 rounded-2xl border-2 font-bold text-xs transition-all cursor-pointer text-center gap-1.5 select-none border-sky-400 bg-sky-50 text-sky-700">
                            <img src="{{ $isFemaleAvatar ? '/assets/avatars/cewe/ekspresi/ekspresi-siswi-senyum.png' : '/assets/avatars/cowo/ekspresi/ekspresi-senyum.png' }}" alt="Senyum" class="w-16 h-16 object-contain mx-auto pointer-events-none" />
                            <span>Senyum</span>
                        </button>
                        <button type="button" onclick="selectOption('expr', 'tertawa')" data-opt="expr-tertawa" class="opt-btn flex flex-col items-center justify-center p-3 rounded-2xl border-2 font-bold text-xs transition-all cursor-pointer text-center gap-1.5 select-none border-slate-200 bg-white text-slate-600 hover:bg-slate-50">
                            <img src="{{ $isFemaleAvatar ? '/assets/avatars/cewe/ekspresi/ekspresi-siswi-tertawa.png' : '/assets/avatars/cowo/ekspresi/ekspresi-tertawa.png' }}" alt="Tertawa" class="w-16 h-16 object-contain mx-auto pointer-events-none" />
                            <span>Tertawa</span>
                        </button>
                        <button type="button" onclick="selectOption('expr', 'kaget')" data-opt="expr-kaget" class="opt-btn flex flex-col items-center justify-center p-3 rounded-2xl border-2 font-bold text-xs transition-all cursor-pointer text-center gap-1.5 select-none border-slate-200 bg-white text-slate-600 hover:bg-slate-50">
                            <img src="{{ $isFemaleAvatar ? '/assets/avatars/cewe/ekspresi/ekspresi-siswi-kaget.png' : '/assets/avatars/cowo/ekspresi/ekspresi-kaget.png' }}" alt="Kaget" class="w-16 h-16 object-contain mx-auto pointer-events-none" />
                            <span>Kaget</span>
                        </button>
                        <button type="button" onclick="selectOption('expr', 'khawatir')" data-opt="expr-khawatir" class="opt-btn flex flex-col items-center justify-center p-3 rounded-2xl border-2 font-bold text-xs transition-all cursor-pointer text-center gap-1.5 select-none border-slate-200 bg-white text-slate-600 hover:bg-slate-50">
                            <img src="{{ $isFemaleAvatar ? '/assets/avatars/cewe/ekspresi/ekspresi-siswi-khawatir.png' : '/assets/avatars/cowo/ekspresi/ekspresi-khawatir.png' }}" alt="Khawatir" class="w-16 h-16 object-contain mx-auto pointer-events-none" />
                            <span>Khawatir</span>
                        </button>
                    </div>
                </div>

                <!-- PANEL 3: KACAMATA -->
                <div id="avatarTabPanel-glasses" class="avatar-tab-panel hidden space-y-3">
                    <h4 class="text-xs font-extrabold text-slate-700 uppercase tracking-wider">Aksesoris Kacamata</h4>
                    <div class="grid grid-cols-3 gap-3">
                        <button type="button" onclick="selectOption('glasses', 'none')" data-opt="glasses-none" class="opt-btn active-opt flex flex-col items-center justify-center p-3 rounded-2xl border-2 font-bold text-xs transition-all cursor-pointer text-center gap-1.5 select-none border-sky-400 bg-sky-50 text-sky-700">
                            <span class="w-16 h-16 flex items-center justify-center text-slate-400 mx-auto">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                            </span>
                            <span>Tanpa</span>
                        </button>
                        @if($isFemaleAvatar)
                            <button type="button" onclick="selectOption('glasses', 'oval-rosegold')" data-opt="glasses-oval-rosegold" class="opt-btn flex flex-col items-center justify-center p-3 rounded-2xl border-2 font-bold text-xs transition-all cursor-pointer text-center gap-1.5 select-none border-slate-200 bg-white text-slate-600 hover:bg-slate-50">
                                <img src="/assets/avatars/cewe/kacamata/Bingkai kacamata oval rose gold transparan-1.png" alt="Rose Gold" class="w-16 h-16 object-contain mx-auto pointer-events-none" />
                                <span>Rose Gold</span>
                            </button>
                            <button type="button" onclick="selectOption('glasses', 'bulat-lilac')" data-opt="glasses-bulat-lilac" class="opt-btn flex flex-col items-center justify-center p-3 rounded-2xl border-2 font-bold text-xs transition-all cursor-pointer text-center gap-1.5 select-none border-slate-200 bg-white text-slate-600 hover:bg-slate-50">
                                <img src="/assets/avatars/cewe/kacamata/Kacamata bulat lilac transparan-2.png" alt="Bulat Lilac" class="w-16 h-16 object-contain mx-auto pointer-events-none" />
                                <span>Bulat Lilac</span>
                            </button>
                            <button type="button" onclick="selectOption('glasses', 'cateye-plum')" data-opt="glasses-cateye-plum" class="opt-btn flex flex-col items-center justify-center p-3 rounded-2xl border-2 font-bold text-xs transition-all cursor-pointer text-center gap-1.5 select-none border-slate-200 bg-white text-slate-600 hover:bg-slate-50">
                                <img src="/assets/avatars/cewe/kacamata/Kacamata cat-eye plum gelap transparan-3.png" alt="Cat-Eye Plum" class="w-16 h-16 object-contain mx-auto pointer-events-none" />
                                <span>Cat-Eye Plum</span>
                            </button>
                            <button type="button" onclick="selectOption('glasses', 'pink-transparan')" data-opt="glasses-pink-transparan" class="opt-btn flex flex-col items-center justify-center p-3 rounded-2xl border-2 font-bold text-xs transition-all cursor-pointer text-center gap-1.5 select-none border-slate-200 bg-white text-slate-600 hover:bg-slate-50">
                                <img src="/assets/avatars/cewe/kacamata/Bingkai kacamata merah muda transparan-4.png" alt="Merah Muda" class="w-16 h-16 object-contain mx-auto pointer-events-none" />
                                <span>Merah Muda</span>
                            </button>
                        @else
                            <button type="button" onclick="selectOption('glasses', 'bulat-hitam')" data-opt="glasses-bulat-hitam" class="opt-btn flex flex-col items-center justify-center p-3 rounded-2xl border-2 font-bold text-xs transition-all cursor-pointer text-center gap-1.5 select-none border-slate-200 bg-white text-slate-600 hover:bg-slate-50">
                                <img src="/assets/avatars/cowo/kacamata/kacamata-bulat-hitam.png" alt="Bulat Hitam" class="w-16 h-16 object-contain mx-auto pointer-events-none" />
                                <span>Bulat Hitam</span>
                            </button>
                            <button type="button" onclick="selectOption('glasses', 'kotak-abu')" data-opt="glasses-kotak-abu" class="opt-btn flex flex-col items-center justify-center p-3 rounded-2xl border-2 font-bold text-xs transition-all cursor-pointer text-center gap-1.5 select-none border-slate-200 bg-white text-slate-600 hover:bg-slate-50">
                                <img src="/assets/avatars/cowo/kacamata/kacamata-kotak-abu.png" alt="Kotak Abu" class="w-16 h-16 object-contain mx-auto pointer-events-none" />
                                <span>Kotak Abu</span>
                            </button>
                            <button type="button" onclick="selectOption('glasses', 'kotak-amber')" data-opt="glasses-kotak-amber" class="opt-btn flex flex-col items-center justify-center p-3 rounded-2xl border-2 font-bold text-xs transition-all cursor-pointer text-center gap-1.5 select-none border-slate-200 bg-white text-slate-600 hover:bg-slate-50">
                                <img src="/assets/avatars/cowo/kacamata/kacamata-kotak-amber.png" alt="Kotak Amber" class="w-16 h-16 object-contain mx-auto pointer-events-none" />
                                <span>Kotak Amber</span>
                            </button>
                            <button type="button" onclick="selectOption('glasses', 'oval-biru')" data-opt="glasses-oval-biru" class="opt-btn flex flex-col items-center justify-center p-3 rounded-2xl border-2 font-bold text-xs transition-all cursor-pointer text-center gap-1.5 select-none border-slate-200 bg-white text-slate-600 hover:bg-slate-50">
                                <img src="/assets/avatars/cowo/kacamata/kacamata-oval-biru.png" alt="Oval Biru" class="w-16 h-16 object-contain mx-auto pointer-events-none" />
                                <span>Oval Biru</span>
                            </button>
                        @endif
                    </div>
                </div>

            </div>

            <!-- 5. LOCKED DAPODIK NOTICE FOOTER -->
            <div class="px-5 py-3 bg-amber-50/90 border-t border-amber-200/70 text-amber-800 text-[11px] flex items-center gap-2 shrink-0">
                <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
                <p class="leading-snug">
                    <strong class="font-bold">Akun Resmi Sekolah:</strong> Role &amp; Gender dikunci sesuai data Dapodik.
                </p>
            </div>

        </div>
    </div>

    <!-- Modal Interactive Script -->
    <script>
        const isFemaleAvatar = @json($isFemaleAvatar);
        const avatarStorageKey = @json($avatarStorageKey);

        const avatarState = isFemaleAvatar ? {
            base: 'cewe',
            hair: 'hijab-1',
            expr: 'senyum',
            glasses: 'none'
        } : {
            base: 'cowo',
            hair: 'belah-samping',
            expr: 'senyum',
            glasses: 'none'
        };

        const hairMap = isFemaleAvatar ? {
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

        const exprMap = isFemaleAvatar ? {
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

        const glassesMap = isFemaleAvatar ? {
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

        function swapImageWithFade(imgEl, newSrc) {
            if (!imgEl || !newSrc || imgEl.getAttribute('src') === newSrc) return;
            imgEl.classList.add('opacity-0');
            setTimeout(() => {
                imgEl.src = newSrc;
                imgEl.classList.remove('opacity-0');
            }, 120);
        }

        function switchAvatarTab(tab) {
            document.querySelectorAll('.avatar-tab-btn').forEach(btn => {
                const isTarget = btn.getAttribute('data-avatar-tab') === tab;
                btn.classList.toggle('border-sky-500', isTarget);
                btn.classList.toggle('text-sky-500', isTarget);
                btn.classList.toggle('border-transparent', !isTarget);
                btn.classList.toggle('text-slate-400', !isTarget);
            });
            document.querySelectorAll('.avatar-tab-panel').forEach(panel => {
                panel.classList.toggle('hidden', panel.id !== `avatarTabPanel-${tab}`);
            });
        }

        function openAvatarModal() {
            const overlay = document.getElementById('avatarModalOverlay');
            overlay.classList.remove('hidden');
            overlay.classList.add('flex');
            document.documentElement.classList.add('avatar-scroll-lock');
            document.body.classList.add('avatar-scroll-lock');
            if (window.__GLOBAL_LENIS__ && typeof window.__GLOBAL_LENIS__.stop === 'function') {
                window.__GLOBAL_LENIS__.stop();
            }
            switchAvatarTab('hair');
            selectOption('hair', avatarState.hair);
            selectOption('expr', avatarState.expr);
            selectOption('glasses', avatarState.glasses);
        }

        function closeAvatarModal() {
            const overlay = document.getElementById('avatarModalOverlay');
            overlay.classList.remove('flex');
            overlay.classList.add('hidden');
            document.documentElement.classList.remove('avatar-scroll-lock');
            document.body.classList.remove('avatar-scroll-lock');
            if (window.__GLOBAL_LENIS__ && typeof window.__GLOBAL_LENIS__.start === 'function') {
                window.__GLOBAL_LENIS__.start();
            }
        }

        function selectOption(category, val) {
            avatarState[category] = val;
            
            // 1. Update button styling (Duolingo active state toggle with border-sky-400 bg-sky-50)
            document.querySelectorAll(`[data-opt^="${category}-"]`).forEach(el => {
                el.classList.remove('border-sky-400', 'bg-sky-50', 'text-sky-700', 'border-blue-600', 'border-blue-500', 'bg-blue-50', 'text-blue-700', 'shadow-sm');
                el.classList.add('border-slate-200', 'bg-white', 'text-slate-600');
            });

            const activeBtn = document.querySelector(`[data-opt="${category}-${val}"]`);
            if (activeBtn) {
                activeBtn.classList.remove('border-slate-200', 'bg-white', 'text-slate-600');
                activeBtn.classList.add('border-sky-400', 'bg-sky-50', 'text-sky-700');
            }

            // 2. Real-time Hair Layer Change
            if (category === 'hair') {
                const liveHair = document.getElementById('liveAvatarHair');
                if (liveHair && hairMap[val]) {
                    swapImageWithFade(liveHair, hairMap[val]);
                    if (!isFemaleAvatar) {
                        liveHair.style.left = val === 'keriting' ? '25.5%' : '24%';
                    }
                }
            }

            // 3. Real-time Expression Layer Change
            if (category === 'expr') {
                const liveExpr = document.getElementById('liveAvatarExpr');
                if (liveExpr && exprMap[val]) swapImageWithFade(liveExpr, exprMap[val]);
            }

            // 4. Real-time Glasses Layer Change
            if (category === 'glasses') {
                const liveGlasses = document.getElementById('liveAvatarGlasses');
                if (liveGlasses) {
                    if (val === 'none' || !glassesMap[val]) {
                        liveGlasses.classList.add('hidden');
                    } else {
                        liveGlasses.classList.remove('hidden');
                        swapImageWithFade(liveGlasses, glassesMap[val]);
                    }
                }
            }
        }

        
        function toggleMobileSidebar(forceClose = false) {
            const aside = document.getElementById('studentSidebarAside');
            const backdrop = document.getElementById('mobileSidebarBackdrop');
            const hamIcon = document.getElementById('mobileMenuHamburgerIcon');
            const closeIcon = document.getElementById('mobileMenuCloseIcon');
            if (!aside) return;
            const isHidden = aside.classList.contains('hidden');
            const shouldOpen = forceClose ? false : isHidden;
            aside.classList.toggle('hidden', !shouldOpen);
            aside.classList.toggle('flex', shouldOpen);
            if (backdrop) backdrop.classList.toggle('hidden', !shouldOpen);
            if (window.innerWidth < 1024) {
                document.body.classList.toggle('overflow-hidden', shouldOpen);
            }
            if (hamIcon) hamIcon.classList.toggle('hidden', shouldOpen);
            if (closeIcon) closeIcon.classList.toggle('hidden', !shouldOpen);
        }

        // Tab switching logic (Profil Saya <-> Portofolio Belajar <-> Riwayat Belajar <-> Jadwal Pelajaran <-> Tugas & Ujian <-> Pencapaian Medali)
        function switchStudentTab(tab) {
            const tabLabels = {
                'profil': 'Profil Saya',
                'portofolio': 'Portofolio Belajar',
                'riwayat': 'Riwayat Belajar',
                'jadwal': 'Jadwal Pelajaran',
                'tugas': 'Tugas',
                'medali': 'Pencapaian (Medali)',
                'pengaturan': 'Pengaturan Akun'
            };
            const mobileTitleEl = document.getElementById('mobileActiveMenuTitle');
            if (mobileTitleEl) {
                mobileTitleEl.textContent = tabLabels[tab] || 'Profil Saya';
            }
            if (tab === 'riwayat' && typeof renderDynamicRiwayatBelajar === 'function') {
                renderDynamicRiwayatBelajar();
            }
            if (window.innerWidth < 1024) {
                toggleMobileSidebar(true);
            }
            const btnProfil = document.getElementById('btnNavProfil');
            const btnPorto = document.getElementById('btnNavPortofolio');
            const btnRiwayat = document.getElementById('btnNavRiwayat');
            const btnJadwal = document.getElementById('btnNavJadwal');
            const btnTugas = document.getElementById('btnNavTugas');
            const btnMedali = document.getElementById('btnNavMedali');
            const btnPengaturan = document.getElementById('btnNavPengaturan');

            const contentProfil = document.getElementById('tabContentProfil');
            const contentPorto = document.getElementById('tabContentPortofolio');
            const contentRiwayat = document.getElementById('tabContentRiwayat');
            const contentJadwal = document.getElementById('tabContentJadwal');
            const contentTugas = document.getElementById('tabContentTugas');
            const contentMedali = document.getElementById('tabContentMedali');
            const contentPengaturan = document.getElementById('tabContentPengaturan');

            const activeBtnClass = "w-full text-left bg-blue-50 text-blue-700 font-bold rounded-2xl px-4 py-3.5 flex items-center justify-between border-l-4 border-blue-600 cursor-pointer transition-colors";
            const inactiveBtnClass = "w-full text-left text-slate-600 hover:bg-slate-50 hover:text-slate-900 rounded-2xl px-4 py-3.5 flex items-center justify-between font-medium cursor-pointer transition-colors";

            // Hide all tab contents first
            if (contentProfil) contentProfil.style.display = 'none';
            if (contentPorto) contentPorto.style.display = 'none';
            if (contentRiwayat) contentRiwayat.style.display = 'none';
            if (contentJadwal) contentJadwal.style.display = 'none';
            if (contentTugas) contentTugas.style.display = 'none';
            if (contentMedali) contentMedali.style.display = 'none';
            if (contentPengaturan) contentPengaturan.style.display = 'none';

            // Reset all buttons to inactive
            const allBtns = [btnProfil, btnPorto, btnRiwayat, btnJadwal, btnTugas, btnMedali, btnPengaturan];
            allBtns.forEach(btn => {
                if (btn) {
                    btn.className = inactiveBtnClass;
                    const svg = btn.querySelector('svg');
                    if (svg) svg.className = "w-5 h-5 text-slate-400 shrink-0";
                }
            });

            // Activate specific button
            let targetBtn = btnProfil;
            let targetContent = contentProfil;

            if (tab === 'portofolio') {
                targetBtn = btnPorto;
                targetContent = contentPorto;
                if (window.location.hash !== '#portofolio') history.replaceState(null, '', '#portofolio');
            } else if (tab === 'riwayat') {
                targetBtn = btnRiwayat;
                targetContent = contentRiwayat;
                if (window.location.hash !== '#riwayat') history.replaceState(null, '', '#riwayat');
            } else if (tab === 'jadwal') {
                targetBtn = btnJadwal;
                targetContent = contentJadwal;
                if (window.location.hash !== '#jadwal') history.replaceState(null, '', '#jadwal');
            } else if (tab === 'tugas') {
                targetBtn = btnTugas;
                targetContent = contentTugas;
                if (window.location.hash !== '#tugas') history.replaceState(null, '', '#tugas');
            } else if (tab === 'medali') {
                targetBtn = btnMedali;
                targetContent = contentMedali;
                if (window.location.hash !== '#medali') history.replaceState(null, '', '#medali');
            } else if (tab === 'pengaturan') {
                targetBtn = btnPengaturan;
                targetContent = contentPengaturan;
                if (window.location.hash !== '#pengaturan') history.replaceState(null, '', '#pengaturan');
            } else {
                targetBtn = btnProfil;
                targetContent = contentProfil;
                if (window.location.hash !== '#profil' && window.location.hash !== '') history.replaceState(null, '', '#profil');
            }

            if (targetBtn) {
                targetBtn.className = activeBtnClass;
                const svg = targetBtn.querySelector('svg');
                if (svg) svg.className = "w-5 h-5 text-blue-600 shrink-0";
            }
            if (targetContent) {
                targetContent.style.display = 'flex';
            }

            // Scroll main container smoothly to top & refresh Lenis/ScrollTrigger
            const mainContainer = document.querySelector('main');
            if (mainContainer) mainContainer.scrollTop = 0;
            if (window.__GLOBAL_LENIS__) {
                window.__GLOBAL_LENIS__.scrollTo(0, { immediate: true });
            }
            if (typeof ScrollTrigger !== 'undefined') {
                ScrollTrigger.refresh();
            }
        }

        // Riwayat filter & search logic
        let currentRiwayatFilter = 'Semua';

        function filterRiwayat(filterStatus) {
            currentRiwayatFilter = filterStatus;
            const buttons = document.querySelectorAll('.riwayat-filter-btn');
            buttons.forEach(btn => {
                if (btn.getAttribute('data-filter') === filterStatus) {
                    btn.className = "riwayat-filter-btn bg-blue-600 text-white rounded-full px-4 py-1.5 text-xs font-semibold shadow-xs transition-colors cursor-pointer";
                } else {
                    btn.className = "riwayat-filter-btn bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 rounded-full px-4 py-1.5 text-xs font-medium transition-colors cursor-pointer";
                }
            });
            applyRiwayatFiltering();
        }

        function handleRiwayatSearch() {
            applyRiwayatFiltering();
        }

        
        // Filter Jadwal Mingguan by Day
        function filterJadwalHari(day) {
            const buttons = document.querySelectorAll('.jadwal-filter-btn');
            buttons.forEach(btn => {
                if (btn.getAttribute('data-day') === day) {
                    btn.className = "jadwal-filter-btn bg-blue-600 text-white rounded-full px-3.5 py-1.5 text-xs font-semibold shadow-xs transition-colors cursor-pointer whitespace-nowrap";
                } else {
                    btn.className = "jadwal-filter-btn bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 rounded-full px-3.5 py-1.5 text-xs font-medium transition-colors cursor-pointer whitespace-nowrap";
                }
            });

            const cards = document.querySelectorAll('.jadwal-day-card');
            cards.forEach(card => {
                const cardDay = card.getAttribute('data-day');
                if (day === 'Semua' || cardDay === day) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        
        // Filter Tugas & Ujian by Type & Status
        let currentTugasType = 'Semua';
        let currentTugasStatus = 'Semua';

        function filterTugasType(type) {
            currentTugasType = type;
            const buttons = document.querySelectorAll('.tugas-type-btn');
            buttons.forEach(btn => {
                if (btn.getAttribute('data-type') === type) {
                    btn.className = "tugas-type-btn bg-blue-600 text-white rounded-full px-4 py-1.5 text-xs font-semibold shadow-xs transition-colors cursor-pointer";
                } else {
                    btn.className = "tugas-type-btn bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 rounded-full px-4 py-1.5 text-xs font-medium transition-colors cursor-pointer";
                }
            });
            applyTugasFiltering();
        }

        function filterTugasStatus(status) {
            currentTugasStatus = status;
            const buttons = document.querySelectorAll('.tugas-status-btn');
            buttons.forEach(btn => {
                if (btn.getAttribute('data-status') === status) {
                    btn.className = "tugas-status-btn bg-slate-900 text-white font-semibold px-3 py-1 rounded-lg transition-colors cursor-pointer shadow-2xs";
                } else {
                    btn.className = "tugas-status-btn text-slate-600 hover:text-slate-900 hover:bg-slate-50 font-medium px-3 py-1 rounded-lg transition-colors cursor-pointer";
                }
            });
            applyTugasFiltering();
        }

        function applyTugasFiltering() {
            const cards = document.querySelectorAll('.tugas-item-card');
            cards.forEach(card => {
                const cardType = card.getAttribute('data-type');
                const cardStatus = card.getAttribute('data-status');

                const matchesType = (currentTugasType === 'Semua' || cardType === currentTugasType);
                const matchesStatus = (currentTugasStatus === 'Semua' || cardStatus === currentTugasStatus);

                if (matchesType && matchesStatus) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        
        // Filter Pencapaian & Medali
        function filterMedaliStatus(status) {
            const buttons = document.querySelectorAll('.medali-filter-btn');
            buttons.forEach(btn => {
                if (btn.getAttribute('data-status') === status) {
                    btn.className = "medali-filter-btn bg-blue-600 text-white rounded-full px-4 py-1.5 text-xs font-semibold shadow-xs transition-colors cursor-pointer";
                } else {
                    btn.className = "medali-filter-btn bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 rounded-full px-4 py-1.5 text-xs font-medium transition-colors cursor-pointer";
                }
            });

            const cards = document.querySelectorAll('.medali-card');
            cards.forEach(card => {
                const cardStatus = card.getAttribute('data-status');
                if (status === 'Semua' || cardStatus === status) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        function applyRiwayatFiltering() {
            const query = (document.getElementById('riwayatSearchInput')?.value || '').toLowerCase().trim();
            const cards = document.querySelectorAll('.riwayat-card');

            cards.forEach(card => {
                const status = card.getAttribute('data-status');
                const title = card.getAttribute('data-title') || '';
                const teacher = card.getAttribute('data-teacher') || '';
                const cat = card.getAttribute('data-cat') || '';

                const matchesStatus = (currentRiwayatFilter === 'Semua' || status === currentRiwayatFilter);
                const matchesQuery = query === '' || title.includes(query) || teacher.includes(query) || cat.includes(query);

                if (matchesStatus && matchesQuery) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        @php
            $__activeScheduleByDay = ['Senin' => [], 'Selasa' => [], 'Rabu' => [], 'Kamis' => [], 'Jumat' => []];
            $__activeScheduleSubjects = [];
            $__allowedScheduleSlugs = [];
            try {
                if (auth()->check() && \Illuminate\Support\Facades\Schema::hasTable('student_enrollments') && \Illuminate\Support\Facades\Schema::hasTable('class_schedules')) {
                    $__stuClassId = \Illuminate\Support\Facades\DB::table('student_enrollments')
                        ->where('student_user_id', auth()->id())
                        ->where('status', 'active')
                        ->value('class_group_id');

                    if ($__stuClassId) {
                        $__schedRows = \Illuminate\Support\Facades\DB::table('class_schedules as cs')
                            ->join('subjects as sub', 'sub.id', '=', 'cs.subject_id')
                            ->leftJoin('users as guru', 'guru.id', '=', 'cs.teacher_id')
                            ->where('cs.class_id', $__stuClassId)
                            ->select(
                                'cs.day_of_week',
                                'cs.start_time',
                                'cs.end_time',
                                'sub.id as subject_id',
                                'sub.name as subject_name',
                                'sub.category as subject_category',
                                'guru.name as teacher_name'
                            )
                            ->orderBy('cs.start_time')
                            ->get();

                        $__seenSubj = [];
                        foreach ($__schedRows as $__sr) {
                            $__sName = trim((string) ($__sr->subject_name ?? 'Mata Pelajaran'));
                            $__sSlug = \Illuminate\Support\Str::slug($__sName);
                            $__tName = trim((string) ($__sr->teacher_name ?? '')) ?: 'Guru Pengampu';
                            $__sCat = trim((string) ($__sr->subject_category ?? '')) ?: 'Umum';
                            $__timeStr = substr((string) $__sr->start_time, 0, 5) . ' - ' . substr((string) $__sr->end_time, 0, 5) . ' WIB';

                            $__entry = [
                                'time' => $__timeStr,
                                'subject' => $__sName,
                                'desc' => 'Jadwal pelajaran aktif kelas',
                                'teacher' => $__tName,
                                'slug' => $__sSlug,
                                'category' => $__sCat,
                            ];

                            if (isset($__activeScheduleByDay[$__sr->day_of_week])) {
                                $__activeScheduleByDay[$__sr->day_of_week][] = $__entry;
                            }

                            if (!isset($__seenSubj[$__sSlug])) {
                                $__seenSubj[$__sSlug] = $__entry;
                                $__allowedScheduleSlugs[] = $__sSlug;
                            } elseif ($__seenSubj[$__sSlug]['teacher'] === 'Guru Pengampu' && $__tName !== 'Guru Pengampu') {
                                $__seenSubj[$__sSlug]['teacher'] = $__tName;
                            }
                        }
                        $__activeScheduleSubjects = array_values($__seenSubj);
                    }
                }
            } catch (\Throwable $e) {}
        @endphp
        const DAILY_SCHEDULE_SYNC = {!! json_encode($__activeScheduleByDay) !!};
        window.__ACTIVE_SCHEDULE_SUBJECTS__ = {!! json_encode($__activeScheduleSubjects) !!};

        function formatRiwayatTimeLabel(ts) {
            if (!ts) return 'Belum dibuka';
            const d = new Date(ts);
            const now = new Date();
            const hh = String(d.getHours()).padStart(2, '0');
            const mm = String(d.getMinutes()).padStart(2, '0');
            if (d.toDateString() === now.toDateString()) {
                return `Hari ini, ${hh}:${mm} WIB`;
            }
            return `${d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short' })}, ${hh}:${mm} WIB`;
        }

        function escapeRiwayatHtml(str) {
            return String(str || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
        }

        @php
            $dbLearningHistory = [];
            try {
                if (auth()->check() && \Illuminate\Support\Facades\Schema::hasTable('student_learning_progress')) {
                    $dbLearningHistory = \Illuminate\Support\Facades\DB::table('student_learning_progress')
                        ->where('student_user_id', auth()->id())
                        ->get()
                        ->filter(function ($r) use ($__allowedScheduleSlugs) {
                            if (empty($__allowedScheduleSlugs)) return false;
                            $slugMatch = in_array(strtolower((string) $r->course_slug), $__allowedScheduleSlugs, true);
                            $titleSlugMatch = in_array(\Illuminate\Support\Str::slug((string) $r->course_title), $__allowedScheduleSlugs, true);
                            return $slugMatch || $titleSlugMatch;
                        })
                        ->mapWithKeys(function ($r) {
                            return [
                                $r->course_slug => [
                                    'slug' => $r->course_slug,
                                    'title' => $r->course_title,
                                    'teacher' => $r->teacher ?? '',
                                    'category' => $r->category ?? 'Pembelajaran',
                                    'completedCount' => (int) $r->completed_count,
                                    'totalModules' => (int) max(1, $r->total_modules),
                                    'progressPct' => (int) $r->progress_pct,
                                    'lastLessonTitle' => $r->last_lesson_title ?? '',
                                    'lastModuleTitle' => $r->last_module_title ?? '',
                                    'lastOpenedAt' => $r->last_opened_at ? \Carbon\Carbon::parse($r->last_opened_at)->getTimestampMs() : 0,
                                ],
                            ];
                        })
                        ->toArray();
                }
            } catch (\Throwable $e) {
                $dbLearningHistory = [];
            }
        @endphp
        window.__DB_LEARNING_HISTORY__ = {!! json_encode($dbLearningHistory) !!};

        function renderDynamicRiwayatBelajar() {
            const grid = document.getElementById('riwayatGrid');
            if (!grid) return;

            const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const now = new Date();
            const todayName = days[now.getDay()];
            const todayDateKey = `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}-${String(now.getDate()).padStart(2, '0')}`;

            let todayItems = DAILY_SCHEDULE_SYNC[todayName] || [];
            try {
                const savedSched = JSON.parse(localStorage.getItem('smk_mutuharjo_daily_schedule_v1') || 'null');
                if (savedSched && savedSched.dateKey === todayDateKey && Array.isArray(savedSched.items)) {
                    todayItems = savedSched.items;
                }
            } catch (e) {}

            let localHist = {};
            try {
                localHist = JSON.parse(localStorage.getItem('smk_mutuharjo_learning_history_v1') || '{}') || {};
            } catch (e) {}

            const scheduleSubjects = Array.isArray(window.__ACTIVE_SCHEDULE_SUBJECTS__) ? window.__ACTIVE_SCHEDULE_SUBJECTS__ : [];
            const allowedSlugs = new Set(scheduleSubjects.map(s => String(s.slug || '').toLowerCase()).filter(Boolean));

            const dbHist = (window.__DB_LEARNING_HISTORY__ && typeof window.__DB_LEARNING_HISTORY__ === 'object')
                ? window.__DB_LEARNING_HISTORY__
                : {};

            // Gabungkan riwayat belajar dari DB & localStorage hanya untuk mapel pada jadwal aktif
            const histMap = {};
            Object.keys(dbHist).forEach((slug) => {
                if (allowedSlugs.has(String(slug).toLowerCase())) {
                    histMap[slug] = dbHist[slug];
                }
            });
            const toSyncToDb = [];
            Object.keys(localHist).forEach((slug) => {
                if (!allowedSlugs.has(String(slug).toLowerCase())) return;
                const loc = localHist[slug];
                if (!loc || typeof loc !== 'object') return;
                const dbItem = dbHist[slug];
                const locPct = Number(loc.progressPct || 0);
                const dbPct = Number(dbItem?.progressPct || 0);
                const locDone = Number(loc.completedCount || 0);
                const dbDone = Number(dbItem?.completedCount || 0);
                const locTime = Number(loc.lastOpenedAt || 0);
                const dbTime = Number(dbItem?.lastOpenedAt || 0);

                if (!dbItem || locTime >= dbTime) {
                    const useTotal = Math.max(1, Number(loc.totalModules || dbItem?.totalModules || 6));
                    const useDone = Math.min(useTotal, Math.max(0, locDone));
                    const usePct = Math.min(100, Math.round((useDone / useTotal) * 100));
                    histMap[slug] = {
                        ...(dbItem || {}),
                        ...loc,
                        completedCount: useDone,
                        totalModules: useTotal,
                        progressPct: usePct,
                        lastOpenedAt: Math.max(locTime, dbTime),
                    };
                    let lessonProg = {};
                    try {
                        lessonProg = JSON.parse(localStorage.getItem(`smk_mutuharjo_lesson_progress_${slug}`) || '{}') || {};
                    } catch (e) {}
                    toSyncToDb.push({ ...histMap[slug], lessonProgress: lessonProg });
                }
            });

            // Simpan hasil gabungan DB ke localStorage browser ini
            try {
                if (Object.keys(histMap).length > 0) {
                    localStorage.setItem('smk_mutuharjo_learning_history_v1', JSON.stringify(histMap));
                }
            } catch (e) {}

            // Jika browser ini punya riwayat belajar yang belum ada di DB (misal dari Chrome), kirim ke DB
            if (toSyncToDb.length > 0 && !window.__RIWAYAT_DB_SYNCED_ONCE__) {
                window.__RIWAYAT_DB_SYNCED_ONCE__ = true;
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || @json(csrf_token());
                fetch('/siswa/riwayat-belajar/sinkron', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ courses: toSyncToDb })
                }).catch(() => {});
            }

            const items = [];
            const seenSlugs = new Set();

            const buildItem = (slug, baseMeta, isTodaySchedule) => {
                const hist = histMap[slug] || null;
                let completedCount = hist ? Number(hist.completedCount || 0) : 0;
                let totalModules = hist ? Math.max(1, Number(hist.totalModules || 6)) : 6;
                let progressPct = hist ? Number(hist.progressPct || 0) : 0;

                if (!hist) {
                    try {
                        const rawProg = JSON.parse(localStorage.getItem(`smk_mutuharjo_lesson_progress_${slug}`) || 'null');
                        if (rawProg && typeof rawProg === 'object') {
                            const vals = Object.values(rawProg);
                            if (vals.length > 0) {
                                completedCount = vals.filter(v => Number(v) >= 100).length;
                                totalModules = Math.max(6, vals.length);
                                progressPct = Math.round((completedCount / totalModules) * 100);
                            }
                        }
                    } catch (e) {}
                }

                const status = progressPct >= 100 ? 'Selesai' : 'Sedang Dipelajari';
                const notEntered = !hist && progressPct === 0;

                return {
                    slug,
                    title: hist?.title || baseMeta?.subject || slug,
                    teacher: hist?.teacher || baseMeta?.teacher || 'Guru Pengampu',
                    category: hist?.category || baseMeta?.category || 'Pembelajaran',
                    timeSlot: baseMeta?.time || '',
                    isTodaySchedule,
                    notEntered,
                    completedCount,
                    totalModules,
                    progressPct,
                    status,
                    lastLessonTitle: hist?.lastLessonTitle || (notEntered ? 'Belum masuk ruang belajar hari ini' : (baseMeta?.desc || 'Materi Pembelajaran')),
                    lastOpenedAt: Number(hist?.lastOpenedAt || 0),
                    lastAccessedAt: Number(hist?.lastAccessedAt || hist?.lastOpenedAt || 0),
                    completedAt: Number(hist?.completedAt || 0),
                    updatedAt: Number(hist?.updatedAt || 0),
                    createdAt: Number(hist?.createdAt || 0),
                };
            };

            const isRoutineActivityItem = (obj, slug) => {
                if (!obj && !slug) return false;
                if (obj?.is_custom) return true;
                const cat = String(obj?.category || '').toLowerCase();
                if (cat === 'kegiatan kelas' || cat === 'kegiatan rutin sekolah') return true;
                const txt = `${obj?.title || ''} ${obj?.subject || ''} ${slug || ''}`.toLowerCase();
                return ['temu wali', 'temu-wali', 'pembiasaan', 'upacara bendera', 'upacara-bendera', 'literasi', 'tadarus', 'proyek p5', 'proyek-p5', 'ekstrakurikuler']
                    .some((kw) => txt.includes(kw));
            };

            // 1. Masukkan seluruh pembelajaran yang dijadwalkan hari ini (kecuali Temu Wali & kegiatan rutin sekolah)
            todayItems.forEach((sched) => {
                if (!sched?.slug || seenSlugs.has(sched.slug) || isRoutineActivityItem(sched, sched.slug)) return;
                seenSlugs.add(sched.slug);
                items.push(buildItem(sched.slug, sched, true));
            });

            // 2. Masukkan seluruh mata pelajaran lain yang terdaftar di jadwal pelajaran aktif kelas siswa
            scheduleSubjects.forEach((sched) => {
                if (!sched?.slug || seenSlugs.has(sched.slug) || isRoutineActivityItem(sched, sched.slug)) return;
                seenSlugs.add(sched.slug);
                items.push(buildItem(sched.slug, sched, false));
            });

            // 3. Urutkan kartu Riwayat Belajar:
            //    - Belum Selesai (< 100%) selalu di atas, Selesai (== 100%) di bawah
            //    - Kelompok Belum Selesai: Terbaru ke Terlama (lastAccessedAt DESC, lalu updatedAt/createdAt DESC)
            //    - Kelompok Selesai: Terlama ke Terbaru (completedAt ASC, fallback lastAccessedAt ASC)
            items.sort((a, b) => {
                const aDone = a.progressPct >= 100 ? 1 : 0;
                const bDone = b.progressPct >= 100 ? 1 : 0;
                if (aDone !== bDone) return aDone - bDone;

                if (aDone === 0) {
                    const aAccess = a.lastAccessedAt || a.lastOpenedAt || 0;
                    const bAccess = b.lastAccessedAt || b.lastOpenedAt || 0;
                    if (bAccess !== aAccess) return bAccess - aAccess;
                    const aFallback = a.updatedAt || a.createdAt || 0;
                    const bFallback = b.updatedAt || b.createdAt || 0;
                    return bFallback - aFallback;
                }

                const aComp = a.completedAt || a.lastAccessedAt || a.lastOpenedAt || 0;
                const bComp = b.completedAt || b.lastAccessedAt || b.lastOpenedAt || 0;
                return aComp - bComp;
            });

            const ongoingList = items.filter(i => i.status === 'Sedang Dipelajari');
            const doneList = items.filter(i => i.status === 'Selesai');
            const totalReadCount = items.reduce((acc, i) => acc + i.completedCount, 0);

            // Update 3 summary stat cards
            const statOngoing = document.getElementById('riwayatStatOngoing');
            const statCompleted = document.getElementById('riwayatStatCompleted');
            const statTotalRead = document.getElementById('riwayatStatTotalRead');
            if (statOngoing) statOngoing.textContent = `${ongoingList.length} Pembelajaran`;
            if (statCompleted) statCompleted.textContent = `${doneList.length} Pembelajaran`;
            if (statTotalRead) statTotalRead.textContent = `${totalReadCount} Materi`;

            // Update filter pill counts
            const btnAll = document.getElementById('riwayatFilterAll');
            const btnOngoing = document.getElementById('riwayatFilterOngoing');
            const btnDone = document.getElementById('riwayatFilterDone');
            if (btnAll) btnAll.textContent = `Semua (${items.length})`;
            if (btnOngoing) btnOngoing.textContent = `Sedang Dipelajari (${ongoingList.length})`;
            if (btnDone) btnDone.textContent = `Selesai (${doneList.length})`;

            // Update Top Quick Resume Banner
            const latestItem = [...items].sort((a, b) => (b.lastOpenedAt || 0) - (a.lastOpenedAt || 0))[0] || null;
            const bBadge = document.getElementById('riwayatBannerBadge');
            const bTitle = document.getElementById('riwayatBannerTitle');
            const bDesc = document.getElementById('riwayatBannerDesc');
            const bBtn = document.getElementById('riwayatBannerBtn');
            const bBtnText = document.getElementById('riwayatBannerBtnText');
            const bPill = document.getElementById('riwayatBannerPill');

            if (latestItem) {
                if (bBadge) {
                    bBadge.textContent = latestItem.lastOpenedAt
                        ? `TERAKHIR DIBUKA • ${formatRiwayatTimeLabel(latestItem.lastOpenedAt).toUpperCase()}`
                        : `JADWAL HARI INI (${todayName.toUpperCase()}) • BELUM DIKERJAKAN`;
                }
                if (bTitle) bTitle.textContent = latestItem.title;
                if (bDesc) {
                    bDesc.innerHTML = latestItem.notEntered
                        ? `Jadwal hari ini (${escapeRiwayatHtml(latestItem.timeSlot || todayName)}) &bull; <span class="font-semibold text-slate-800">Belum masuk ruang belajar (Progres 0%)</span>`
                        : `Terakhir di: <span class="font-semibold text-slate-800">${escapeRiwayatHtml(latestItem.lastLessonTitle)}</span> (${latestItem.completedCount} dari ${latestItem.totalModules} Materi selesai)`;
                }
                if (bBtn) bBtn.href = `/siswa/belajar/${encodeURIComponent(latestItem.slug)}`;
                if (bBtnText) bBtnText.textContent = latestItem.notEntered ? 'Masuk Ruang Belajar' : (latestItem.progressPct >= 100 ? 'Buka Ulang Materi' : 'Lanjutkan Belajar');
                if (bPill) bPill.textContent = `${latestItem.completedCount}/${latestItem.totalModules} Materi`;
            }

            if (items.length === 0) {
                grid.innerHTML = `
                    <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-8 text-center text-sm text-slate-500">
                        Belum ada jadwal pembelajaran hari ini (${escapeRiwayatHtml(todayName)}) maupun riwayat belajar tersimpan.
                    </div>
                `;
                return;
            }

            grid.innerHTML = items.map((item) => {
                const isDone = item.status === 'Selesai';
                const statusBadgeCls = isDone
                    ? 'bg-emerald-50 text-emerald-700'
                    : item.notEntered
                    ? 'bg-slate-100 text-slate-600'
                    : 'bg-amber-50 text-amber-700';
                const statusBadgeLabel = isDone
                    ? 'Selesai'
                    : item.notEntered
                    ? 'Tidak Masuk • 0%'
                    : 'Sedang Dipelajari';
                const catCls = (String(item.category || '').toLowerCase().includes('kejuruan') || String(item.category || '').toLowerCase().includes('pplg'))
                    ? 'bg-blue-50 text-blue-600'
                    : 'bg-slate-100 text-slate-600';
                const barColor = isDone ? 'bg-emerald-600' : 'bg-blue-600';
                const pctColor = isDone ? 'text-emerald-600' : (item.progressPct > 0 ? 'text-blue-600' : 'text-slate-400');
                const timeText = item.lastOpenedAt
                    ? `Terakhir dibuka: ${formatRiwayatTimeLabel(item.lastOpenedAt)}`
                    : `Jadwal hari ini${item.timeSlot ? ': ' + item.timeSlot : ''}`;
                const btnCls = isDone
                    ? 'w-full bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold py-2.5 rounded-xl transition-all cursor-pointer text-center flex items-center justify-center gap-1.5'
                    : 'w-full bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold py-2.5 rounded-xl transition-all shadow-xs cursor-pointer text-center flex items-center justify-center gap-1.5';
                const ctaLabel = isDone ? 'Buka Ulang Materi' : (item.notEntered ? 'Masuk Ruang Belajar' : 'Lanjutkan Belajar');

                return `
                    <div class="riwayat-card bg-white rounded-2xl border border-slate-200 p-6 flex flex-col justify-between gap-5 hover:shadow-md transition-shadow"
                         data-status="${escapeRiwayatHtml(item.status)}"
                         data-title="${escapeRiwayatHtml(item.title.toLowerCase())}"
                         data-teacher="${escapeRiwayatHtml(item.teacher.toLowerCase())}"
                         data-cat="${escapeRiwayatHtml(item.category.toLowerCase())}">
                        <div class="flex flex-col gap-3">
                            <div class="flex items-center justify-between gap-2 flex-wrap">
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-md ${catCls}">${escapeRiwayatHtml(item.category)}</span>
                                <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full ${statusBadgeCls}">${statusBadgeLabel}</span>
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-900 text-base leading-snug">${escapeRiwayatHtml(item.title)}</h3>
                                <p class="text-xs text-slate-500 mt-1">Pengampu: <span class="text-slate-700 font-medium">${escapeRiwayatHtml(item.teacher)}</span></p>
                            </div>
                            <div class="bg-slate-50 rounded-xl p-3 border border-slate-100">
                                <div class="flex items-center gap-1.5 text-[11px] text-slate-400">
                                    <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    <span>${escapeRiwayatHtml(timeText)}</span>
                                </div>
                                <p class="text-xs font-medium text-slate-700 truncate mt-1">${escapeRiwayatHtml(item.lastLessonTitle)}</p>
                            </div>
                        </div>
                        <div class="flex flex-col gap-4 mt-auto">
                            <div>
                                <div class="flex justify-between text-[11px] font-medium mb-1.5">
                                    <span class="text-slate-500">${item.completedCount} / ${item.totalModules} Materi</span>
                                    <span class="${pctColor} font-bold">${item.progressPct}%</span>
                                </div>
                                <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full rounded-full ${barColor}" style="width: ${item.progressPct}%;"></div>
                                </div>
                            </div>
                            <div class="pt-4 border-t border-slate-100">
                            ${isDone ? `
                                <div class="grid grid-cols-2 gap-2.5">
                                    <a href="/siswa/belajar/${encodeURIComponent(item.slug)}?view=summary" class="w-full bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold py-2.5 px-3 rounded-xl transition-all cursor-pointer text-center flex items-center justify-center">
                                        <span>Ruang Belajar</span>
                                    </a>
                                    <a href="/siswa/sertifikat/${encodeURIComponent(item.slug)}?from=riwayat" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold py-2.5 px-3 rounded-xl transition-all shadow-xs cursor-pointer text-center flex items-center justify-center">
                                        <span>Lihat Sertifikat</span>
                                    </a>
                                </div>
                            ` : `
                                <a href="/siswa/belajar/${encodeURIComponent(item.slug)}" class="${btnCls}">
                                    <span>${ctaLabel}</span>
                                    <svg class="w-3.5 h-3.5 inline ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                                </a>
                            `}
                            </div>
                        </div>
                    </div>
                `;
            }).join('');

            applyRiwayatFiltering();
        }

        document.addEventListener('DOMContentLoaded', () => {
            renderDynamicRiwayatBelajar();
        });

        // Filter Portfolio Cards
        function filterPortfolio(filterCategory) {
            const buttons = document.querySelectorAll('.portfolio-filter-btn');
            buttons.forEach(btn => {
                if (btn.getAttribute('data-filter') === filterCategory) {
                    btn.className = "portfolio-filter-btn bg-blue-600 text-white rounded-full px-4 py-1.5 text-xs font-semibold shadow-xs transition-colors cursor-pointer";
                } else {
                    btn.className = "portfolio-filter-btn bg-white text-slate-600 border border-slate-200 hover:bg-slate-100 rounded-full px-4 py-1.5 text-xs font-medium transition-colors cursor-pointer";
                }
            });

            const cards = document.querySelectorAll('.portfolio-card');
            let visibleCount = 0;
            cards.forEach(card => {
                const cat = card.getAttribute('data-category');
                if (filterCategory === 'Semua' || cat === filterCategory) {
                    card.style.display = 'flex';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            const countEl = document.getElementById('portfolioResultCount');
            if (countEl) {
                countEl.textContent = `Menampilkan ${visibleCount} hasil`;
            }
        }

        // Copy Portfolio Link
        function copyPortfolioLink() {
            navigator.clipboard?.writeText(window.location.href);
            const textEl = document.getElementById('copyPortfolioLinkText');
            if (textEl) {
                textEl.textContent = 'Tautan Disalin!';
                setTimeout(() => {
                    textEl.textContent = 'Salin Tautan Portofolio';
                }, 2200);
            }
        }

        // Check hash on page load and on hash change
        function syncTabFromHash() {
            const h = window.location.hash;
            if (h === '#portofolio') {
                switchStudentTab('portofolio');
            } else if (h === '#riwayat') {
                switchStudentTab('riwayat');
            } else if (h === '#jadwal') {
                switchStudentTab('jadwal');
            } else if (h === '#tugas') {
                switchStudentTab('tugas');
            } else if (h === '#medali' || h === '#pencapaian') {
                switchStudentTab('medali');
            } else if (h === '#pengaturan') {
                switchStudentTab('pengaturan');
            } else if (h === '#profil' || h === '') {
                switchStudentTab('profil');
            }
        }
        window.addEventListener('DOMContentLoaded', syncTabFromHash);
        window.addEventListener('hashchange', syncTabFromHash);

        function applyAvatarToProfileCard() {
            const exprTargets = [document.getElementById('currentProfileExpr'), document.getElementById('drawerAvatarExpr')];
            exprTargets.forEach((el) => {
                if (el && exprMap[avatarState.expr]) el.src = exprMap[avatarState.expr];
            });

            const hairTargets = [document.getElementById('currentProfileHair'), document.getElementById('drawerAvatarHair')];
            hairTargets.forEach((el) => {
                if (el && hairMap[avatarState.hair]) {
                    el.src = hairMap[avatarState.hair];
                    if (!isFemaleAvatar) {
                        el.style.left = avatarState.hair === 'keriting' ? '25.5%' : '24%';
                    }
                }
            });

            const glassesTargets = [document.getElementById('currentProfileGlasses'), document.getElementById('drawerAvatarGlasses')];
            glassesTargets.forEach((el) => {
                if (!el) return;
                if (avatarState.glasses === 'none' || !glassesMap[avatarState.glasses]) {
                    el.classList.add('hidden');
                } else {
                    el.src = glassesMap[avatarState.glasses];
                    el.classList.remove('hidden');
                }
            });
        }

        function saveAvatarCustomization() {
            try {
                localStorage.setItem(avatarStorageKey, JSON.stringify(avatarState));
            } catch (e) {}
            applyAvatarToProfileCard();
            closeAvatarModal();
        }

        window.addEventListener('DOMContentLoaded', function () {
            try {
                const saved = JSON.parse(localStorage.getItem(avatarStorageKey) || 'null');
                if (saved && typeof saved === 'object') {
                    Object.assign(avatarState, saved, { base: isFemaleAvatar ? 'cewe' : 'cowo' });
                }
            } catch (e) {}
            applyAvatarToProfileCard();
        });
    
        // ==========================================
        // TUGAS DETAIL IN-TAB TRANSITION LOGIC
        // ==========================================
        function openTaskDetail(taskTitle) {
            const listView = document.getElementById('tugasListView');
            const detailView = document.getElementById('tugasDetailView');
            if (listView && detailView) {
                listView.style.display = 'none';
                detailView.style.display = 'flex';
                if (window.location.hash !== '#tugas') history.replaceState(null, '', '#tugas');
                const mainContainer = document.querySelector('main');
                if (mainContainer) mainContainer.scrollTop = 0;
            }
        }

        function backToTaskList() {
            const listView = document.getElementById('tugasListView');
            const detailView = document.getElementById('tugasDetailView');
            if (listView && detailView) {
                detailView.style.display = 'none';
                listView.style.display = 'flex';
                const mainContainer = document.querySelector('main');
                if (mainContainer) mainContainer.scrollTop = 0;
            }
        }

        function handleTaskFileSelected(event) {
            const files = Array.from(event.target.files || []);
            if (!files.length) return;

            const allowedExts = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx', 'jpg', 'jpeg', 'png', 'zip', 'rar'];
            const maxBytes = 5 * 1024 * 1024; // 5 MB
            const errorBox = document.getElementById('tugasFileErrorBox');
            const errorText = document.getElementById('tugasFileErrorText');

            if (errorBox) errorBox.classList.add('hidden');

            for (const file of files) {
                const ext = (file.name.split('.').pop() || '').toLowerCase();
                if (!allowedExts.includes(ext)) {
                    if (errorBox && errorText) {
                        errorText.textContent = 'Format file tidak didukung (' + file.name + '). Format diizinkan: PDF, DOC, DOCX, PPT, PPTX, XLS, XLSX, JPG, JPEG, PNG, ZIP, RAR.';
                        errorBox.classList.remove('hidden');
                    }
                    if (event.target && 'value' in event.target) event.target.value = '';
                    return;
                }
                if (file.size > maxBytes) {
                    if (errorBox && errorText) {
                        errorText.textContent = 'File "' + file.name + '" terlalu besar (maksimal 5 MB).';
                        errorBox.classList.remove('hidden');
                    }
                    if (event.target && 'value' in event.target) event.target.value = '';
                    return;
                }
            }

            const listContainer = document.getElementById('tugasUploadedFilesList');
            files.forEach((file, idx) => {
                const ext = file.name.split('.').pop().toLowerCase();
                const isImg = ['jpg', 'jpeg', 'png'].includes(ext);
                const isPdf = ext === 'pdf';
                const fileId = 'item-tugas-' + Date.now() + '-' + idx;

                let sizeStr = (file.size / (1024 * 1024)).toFixed(1) + ' MB';
                if (file.size < 1024 * 1024) sizeStr = (file.size / 1024).toFixed(0) + ' KB';

                const now = new Date();
                const timeStr = 'Diunggah baru saja, ' + now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });

                const badgeBg = isPdf ? 'bg-red-500 text-white' : (isImg ? 'bg-emerald-600 text-white' : 'bg-blue-600 text-white');
                const thumbHtml = isImg ? '<img src="' + URL.createObjectURL(file) + '" class="h-9 w-12 rounded object-cover border border-slate-200" />' : '';

                const itemHtml = document.createElement('div');
                itemHtml.id = fileId;
                itemHtml.className = 'p-3.5 bg-slate-50 border border-slate-200 rounded-xl flex items-center justify-between gap-4 hover:border-slate-300 transition-colors animate-in fade-in duration-200';
                itemHtml.innerHTML = `
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-9 h-9 rounded-lg flex items-center justify-center text-[10px] font-mono font-bold shrink-0 ${badgeBg}">
                            ${ext.toUpperCase()}
                        </div>
                        <div class="flex flex-col min-w-0">
                            <span class="text-xs font-bold text-slate-900 truncate">${file.name}</span>
                            <span class="text-[11px] text-slate-500">${sizeStr} • ${timeStr}</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-2.5 shrink-0">
                        ${thumbHtml}
                        <div class="bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs px-2.5 py-1 rounded-lg flex items-center gap-1 font-semibold">
                            <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                            <span>File Valid</span>
                        </div>
                        <button type="button" onclick="removeTaskFileItem('${fileId}')" class="text-red-500 bg-red-50 hover:bg-red-100 border border-red-200 px-3 py-1 rounded-lg flex items-center gap-1 text-xs font-semibold transition-colors cursor-pointer">
                            <svg class="w-3.5 h-3.5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                            <span>Hapus</span>
                        </button>
                    </div>
                `;
                listContainer.appendChild(itemHtml);
            });

            showStudentToast(files.length + ' berkas berhasil ditambahkan!');
            event.target.value = '';
        }

        function handleTaskFileDrop(event) {
            event.preventDefault();
            if (event.dataTransfer && event.dataTransfer.files && event.dataTransfer.files.length > 0) {
                handleTaskFileSelected({ target: { files: event.dataTransfer.files } });
            }
        }

        function removeTaskFileItem(itemId) {
            const item = document.getElementById(itemId);
            if (item) {
                item.remove();
                showStudentToast('Berkas berhasil dihapus.');
            }
        }

        function submitTaskFilesAction() {
            const list = document.getElementById('tugasUploadedFilesList');
            if (!list || list.children.length === 0) {
                alert('Silakan unggah minimal 1 berkas tugas terlebih dahulu.');
                return;
            }

            const btn = document.getElementById('btnSubmitTaskAction');
            if (btn) {
                btn.innerHTML = '<span>Mengirim Berkas Tugas...</span>';
                btn.disabled = true;

                setTimeout(() => {
                    btn.className = 'w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3.5 rounded-xl flex items-center justify-center gap-2 text-sm shadow-md transition-all cursor-pointer';
                    btn.innerHTML = '<svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg><span>Tugas Berhasil Dikumpulkan (Tersimpan)</span>';
                    btn.disabled = false;
                    showStudentToast('Tugas Praktik UI/UX Slicing berhasil dikirim!');
                }, 900);
            }
        }

        // =========================================================
        // IN-PLACE COURSE READER ENGINE FOR PROFIL SISWA
        // =========================================================
        const IN_PLACE_COURSES = {
            'dasar-database': {
                title: 'Dasar-Dasar Database Kelas X',
                teacher: 'Bpk. Hendra Gunawan',
                downloadPdf: 'Modul-Database-KelasX.pdf',
                modules: [
                    {
                        title: 'Modul 1 • Pengenalan RDBMS & SQL Dasar',
                        lessons: [
                            { id: 'db-1-1', title: 'Konsep Basis Data Relasional & MariaDB', duration: '20 Menit', summary: 'Mengenal relasi tabel, primary key, dan foreign key.', content: '<p class="text-sm text-slate-700 leading-relaxed mb-4">Basis Data Relasional adalah kumpulan item data dengan hubungan yang telah ditentukan sebelumnya. Data diorganisasikan sebagai himpunan tabel dengan kolom dan baris.</p><div class="p-4 bg-slate-900 text-teal-400 font-mono text-xs rounded-xl mb-4"><code>CREATE TABLE siswa (<br/>&nbsp;&nbsp;nisn VARCHAR(10) PRIMARY KEY,<br/>&nbsp;&nbsp;nama VARCHAR(100) NOT NULL,<br/>&nbsp;&nbsp;kelas VARCHAR(20)<br/>);</code></div><p class="text-sm text-slate-700 leading-relaxed">Tabel ini menjamin integritas referensial dan mencegah duplikasi data di dalam sistem e-learning SMK Mutuharjo.</p>' },
                            { id: 'db-1-2', title: 'Data Definition Language (DDL): CREATE & ALTER', duration: '25 Menit', summary: 'Praktik sintaks DDL pada terminal dan GUI database.', content: '<p class="text-sm text-slate-700 leading-relaxed mb-4">DDL digunakan untuk membangun struktur skema database. Perintah utama mencakup CREATE DATABASE, CREATE TABLE, ALTER TABLE, dan DROP TABLE.</p><div class="p-4 bg-slate-900 text-amber-300 font-mono text-xs rounded-xl mb-4"><code>ALTER TABLE siswa ADD COLUMN tgl_lahir DATE;</code></div><p class="text-sm text-slate-700 leading-relaxed">Pastikan tipe data sesuai dengan domain nilai yang akan disimpan agar efisiensi index tetap optimal.</p>' }
                        ]
                    },
                    {
                        title: 'Modul 2 • Normalisasi Tabel & Relasi',
                        lessons: [
                            { id: 'db-2-1', title: 'Aturan Bentuk Normal Pertama (1NF) & 2NF', duration: '25 Menit', summary: 'Aturan nilai atomik dan dependensi fungsional penuh.', content: '<p class="text-sm text-slate-700 leading-relaxed mb-4"><strong>Bentuk Normal Pertama (1NF):</strong> Setiap atribut harus bernilai atomik (tidak boleh ada repeating group atau multi-valued attribute).</p><div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-4 text-xs text-blue-900"><p class="font-bold mb-1">Kaidah 2NF:</p><p>Sebuah relasi memenuhi 2NF jika dan hanya jika sudah memenuhi 1NF dan setiap atribut non-primer bergantung penuh pada primary key.</p></div><p class="text-sm text-slate-700 leading-relaxed">Melalui 2NF, tabel yang menyimpan relasi antara siswa, mata pelajaran, dan nilai ujian dipecah ke entitas transaksi yang presisi.</p>' },
                            { id: 'db-2-2', title: 'Normalisasi 3NF & Boyce-Codd (BCNF)', duration: '30 Menit', summary: 'Menghilangkan ketergantungan transitif antar kolom.', content: '<p class="text-sm text-slate-700 leading-relaxed mb-4">3NF meniadakan ketergantungan transitif. Artinya, jika kolom A menentukan B, dan B menentukan C, maka kolom C harus dipindahkan ke tabel tersendiri.</p><p class="text-sm text-slate-700 leading-relaxed">Hasil normalisasi 3NF menjamin kemudahan pemeliharaan database tanpa anomali update atau delete.</p>' }
                        ]
                    }
                ]
            },
            'matematika-terapan': {
                title: 'Matematika Terapan & Logika',
                teacher: 'Dra. Sri Wahyuni, M.Pd',
                downloadPdf: 'Modul-Matematika-Terapan.pdf',
                modules: [
                    {
                        title: 'Modul 1 • Logika Matematika & Gerbang Logika',
                        lessons: [
                            { id: 'm1-1', title: 'Pernyataan dan Nilai Kebenaran', duration: '15 Menit', summary: 'Definisi proposisi dalam penalaran matematika.', content: '<p class="text-sm text-slate-700 leading-relaxed mb-4">Proposisi adalah kalimat deklaratif yang bernilai benar (True) atau salah (False), tetapi tidak dapat keduanya sekaligus.</p><p class="text-sm text-slate-700 leading-relaxed">Contoh: "SMK Mutuharjo berlokasi di Sukoharjo" adalah proposisi bernilai benar.</p>' },
                            { id: 'm1-2', title: 'Operator Logika dan Tabel Kebenaran', duration: '25 Menit', summary: 'Konjungsi (AND), Disjungsi (OR), Negasi (NOT), dan Implikasi.', content: '<p class="text-sm text-slate-700 leading-relaxed mb-4">Dalam pemrograman, operator logika menentukan jalannya percabangan kode if-else.</p><div class="p-4 bg-slate-900 text-teal-300 font-mono text-xs rounded-xl mb-4"><code>boolean isActive = (isEnrolled && hasPaid);<br/>if (isActive) { allowAccess(); }</code></div><p class="text-sm text-slate-700 leading-relaxed">Tabel kebenaran konjungsi hanya menghasilkan True bila kedua operand bernilai True.</p>' }
                        ]
                    },
                    {
                        title: 'Modul 2 • Matriks Komputasi & Aljabar',
                        lessons: [
                            { id: 'm2-1', title: 'Pengenalan Matriks dan Operasi Perkalian', duration: '20 Menit', summary: 'Representasi array 2 dimensi dalam pemrosesan grafis.', content: '<p class="text-sm text-slate-700 leading-relaxed mb-4">Matriks adalah susunan skalar dalam baris dan kolom. Pada grafika komputer, transformasi posisi objek (translasi, rotasi, scaling) dihitung menggunakan perkalian matriks 3x3 dan 4x4.</p>' }
                        ]
                    }
                ]
            },
            'pbo-java': {
                title: 'PBO (Java Dasar)',
                teacher: 'Bpk. Budi Santoso, S.Kom',
                downloadPdf: 'Modul-PBO-Java-Dasar.pdf',
                modules: [
                    {
                        title: 'Modul 1 • Paradigma Objek & Kelas',
                        lessons: [
                            { id: 'pbo-1-1', title: 'Class (Blueprint) dan Object (Instance)', duration: '25 Menit', summary: 'Instansiasi objek dengan keyword new pada Java.', content: '<p class="text-sm text-slate-700 leading-relaxed mb-4"><strong>Class</strong> adalah cetak biru (blueprint) yang memuat variabel (atribut) dan method (perilaku). <strong>Object</strong> adalah wujud nyata hasil cetakan.</p><div class="p-4 bg-slate-900 text-amber-300 font-mono text-xs rounded-xl mb-4"><code>public class Siswa {<br/>&nbsp;&nbsp;String nama;<br/>&nbsp;&nbsp;void belajar() { System.out.println("Sedang belajar..."); }<br/>}</code></div>' },
                            { id: 'pbo-1-2', title: 'Constructor & Keyword this', duration: '20 Menit', summary: 'Inisialisasi atribut saat instansiasi objek.', content: '<p class="text-sm text-slate-700 leading-relaxed mb-4">Constructor adalah method khusus yang memiliki nama sama persis dengan nama class dan dijalankan secara otomatis saat keyword <code>new</code> dieksekusi.</p>' }
                        ]
                    },
                    {
                        title: 'Modul 2 • Enkapsulasi & Akses Modifier',
                        lessons: [
                            { id: 'pbo-2-1', title: 'Getter, Setter, dan Private Access', duration: '25 Menit', summary: 'Melindungi data state objek dari akses ilegal.', content: '<p class="text-sm text-slate-700 leading-relaxed mb-4">Enkapsulasi menyembunyikan detail implementasi data dengan modifier <code>private</code> dan menyediakan akses terkontrol lewat method <code>public getter/setter</code>.</p>' }
                        ]
                    }
                ]
            },
            'dasar-html': {
                title: 'Dasar-Dasar HTML - Kelas X',
                teacher: 'Bpk. Hendra Gunawan',
                downloadPdf: 'Modul-HTML-Dasar.pdf',
                modules: [
                    {
                        title: 'Modul 1 • Fondasi Dokumen HTML5',
                        lessons: [
                            { id: 'html-1-1', title: 'Struktur Dokumen & Tag Standar W3C', duration: '20 Menit', summary: 'DOCTYPE, html, head, meta, dan body.', content: '<p class="text-sm text-slate-700 leading-relaxed mb-4">HTML5 memperkenalkan deklarasi sederhana <code>&lt;!DOCTYPE html&gt;</code> serta tag semantik modern.</p><div class="p-4 bg-slate-900 text-teal-400 font-mono text-xs rounded-xl mb-4"><code>&lt;!DOCTYPE html&gt;<br/>&lt;html lang="id"&gt;<br/>&nbsp;&nbsp;&lt;head&gt;&lt;title&gt;SMK Mutuharjo&lt;/title&gt;&lt;/head&gt;<br/>&nbsp;&nbsp;&lt;body&gt;&lt;h1&gt;Halo Dunia!&lt;/h1&gt;&lt;/body&gt;<br/>&lt;/html&gt;</code></div>' },
                            { id: 'html-1-2', title: 'Tag Semantik: header, nav, main, footer', duration: '25 Menit', summary: 'Membuat tata letak semantik yang terstandar.', content: '<p class="text-sm text-slate-700 leading-relaxed mb-4">Tag semantik memberikan makna struktural bagi browser, search engine, dan pembaca tunanetra (screen reader).</p>' }
                        ]
                    }
                ]
            },
            'dasar-css': {
                title: 'Dasar-Dasar CSS & Flexbox',
                teacher: 'Bpk. Hendra Gunawan',
                downloadPdf: 'Modul-CSS-Flexbox.pdf',
                modules: [
                    {
                        title: 'Modul 1 • Modern CSS Layout & Flexbox',
                        lessons: [
                            { id: 'css-1-1', title: 'Flex Container & Flex Items', duration: '25 Menit', summary: 'display: flex, justify-content, dan align-items.', content: '<p class="text-sm text-slate-700 leading-relaxed mb-4">Flexbox memungkinkan penataan elemen responsif satu dimensi baik dalam baris (row) maupun kolom (column).</p><div class="p-4 bg-slate-900 text-blue-300 font-mono text-xs rounded-xl mb-4"><code>.container {<br/>&nbsp;&nbsp;display: flex;<br/>&nbsp;&nbsp;justify-content: space-between;<br/>&nbsp;&nbsp;align-items: center;<br/>}</code></div>' }
                        ]
                    }
                ]
            },
            'pendidikan-pancasila': {
                title: 'Pendidikan Pancasila',
                teacher: 'Ibu Siti Rahmawati, S.Pd',
                downloadPdf: 'Modul-Pendidikan-Pancasila.pdf',
                modules: [
                    {
                        title: 'Modul 1 • Nilai Integritas & Karakter Kebangsaan',
                        lessons: [
                            { id: 'pancasila-1-1', title: 'Implementasi Gotong Royong di Lingkungan SMK', duration: '20 Menit', summary: 'Etika bermasyarakat, toleransi, dan gotong royong.', content: '<p class="text-sm text-slate-700 leading-relaxed mb-4">Pancasila sebagai dasar negara dan falsafah hidup bangsa menjadi pedoman perilaku berkarakter di sekolah, bengkel praktik kejuruan, dan dunia industri.</p>' }
                        ]
                    }
                ]
            }
        };

        let currentInPlaceCourseSlug = 'dasar-database';
        let currentInPlaceMode = 'continue'; // 'continue' | 'review'
        let currentInPlaceLessonId = null;
        let currentInPlaceCompletedIds = [];

        function openInPlaceCourseReader(courseSlug, mode = 'continue') {
            currentInPlaceCourseSlug = courseSlug;
            currentInPlaceMode = mode;

            const course = IN_PLACE_COURSES[courseSlug] || IN_PLACE_COURSES['dasar-database'];
            
            // Flatten all lessons
            const flatLessons = [];
            (course.modules || []).forEach((m, mIdx) => {
                (m.lessons || []).forEach((l, lIdx) => {
                    flatLessons.push({ ...l, moduleTitle: m.title, moduleIdx: mIdx, lessonIdx: lIdx });
                });
            });

            // Ambil completed IDs dari localStorage
            const savedKey = `mutuharjo_completed_${courseSlug}`;
            currentInPlaceCompletedIds = [];
            try {
                const stored = localStorage.getItem(savedKey);
                if (stored) currentInPlaceCompletedIds = JSON.parse(stored);
            } catch(e) {}

            if (mode === 'review') {
                currentInPlaceCompletedIds = flatLessons.map(l => l.id);
                currentInPlaceLessonId = flatLessons[0] ? flatLessons[0].id : null;
            } else {
                let savedLast = null;
                try {
                    savedLast = localStorage.getItem(`mutuharjo_last_${courseSlug}`);
                } catch(e) {}
                const found = flatLessons.find(l => l.id === savedLast);
                currentInPlaceLessonId = found ? found.id : (flatLessons[0] ? flatLessons[0].id : null);
            }

            // Tampilkan Reader View, Sembunyikan List View
            const listView = document.getElementById('riwayatListView');
            const readerView = document.getElementById('riwayatReaderView');
            if (listView) listView.style.display = 'none';
            if (readerView) readerView.style.display = 'flex';

            renderInPlaceReaderUI();

            // Scroll mulus ke atas
            const mainContainer = document.querySelector('main');
            if (mainContainer) mainContainer.scrollTop = 0;
            if (window.__GLOBAL_LENIS__) {
                window.__GLOBAL_LENIS__.scrollTo(0, { immediate: true });
            }
        }

        function closeInPlaceCourseReader() {
            const listView = document.getElementById('riwayatListView');
            const readerView = document.getElementById('riwayatReaderView');
            if (readerView) readerView.style.display = 'none';
            if (listView) listView.style.display = 'flex';

            const mainContainer = document.querySelector('main');
            if (mainContainer) mainContainer.scrollTop = 0;
            if (window.__GLOBAL_LENIS__) {
                window.__GLOBAL_LENIS__.scrollTo(0, { immediate: true });
            }
        }

        function renderInPlaceReaderUI() {
            const course = IN_PLACE_COURSES[currentInPlaceCourseSlug] || IN_PLACE_COURSES['dasar-database'];
            
            // Header Info
            const elTitle = document.getElementById('readerCourseTitle');
            const elTeacher = document.getElementById('readerCourseTeacher');
            const elPdfName = document.getElementById('readerDownloadPdfName');
            const elBadgeContainer = document.getElementById('readerBadgeContainer');
            const elReviewBanner = document.getElementById('readerReviewBanner');

            if (elTitle) elTitle.textContent = course.title;
            if (elTeacher) elTeacher.textContent = 'Pengampu: ' + course.teacher;
            if (elPdfName) elPdfName.textContent = course.downloadPdf || 'Modul-Pembelajaran.pdf';

            const isReview = (currentInPlaceMode === 'review');
            if (elReviewBanner) {
                elReviewBanner.style.display = isReview ? 'flex' : 'none';
            }

            if (elBadgeContainer) {
                if (isReview) {
                    elBadgeContainer.innerHTML = `
                        <span class="bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold px-3 py-1 rounded-full flex items-center gap-1.5 shadow-2xs">
                            <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                            <span>Mode Ulasan (Tuntas)</span>
                        </span>
                    `;
                } else {
                    elBadgeContainer.innerHTML = `
                        <span class="bg-blue-50 text-blue-700 border border-blue-200 text-xs font-bold px-3 py-1 rounded-full flex items-center gap-1.5 shadow-2xs">
                            <span class="w-2 h-2 rounded-full bg-blue-600 animate-pulse"></span>
                            <span>Sedang Belajar</span>
                        </span>
                    `;
                }
            }

            // Flatten all lessons
            const allLessons = [];
            (course.modules || []).forEach((m, mIdx) => {
                (m.lessons || []).forEach((l, lIdx) => {
                    allLessons.push({ ...l, moduleTitle: m.title, moduleIdx: mIdx, lessonIdx: lIdx });
                });
            });

            const lessonCountBadge = document.getElementById('readerLessonCountBadge');
            if (lessonCountBadge) lessonCountBadge.textContent = allLessons.length + ' Materi';

            // Active lesson
            let active = allLessons.find(l => l.id === currentInPlaceLessonId) || allLessons[0];
            currentInPlaceLessonId = active.id;

            // Breadcrumb & Main Info
            const elBcCourse = document.getElementById('readerBreadcrumbCourse');
            const elBcMod = document.getElementById('readerBreadcrumbModule');
            const elLessonTitle = document.getElementById('readerLessonTitle');
            const elDuration = document.getElementById('readerLessonDuration');
            const elContent = document.getElementById('readerLessonContent');

            if (elBcCourse) elBcCourse.textContent = course.title;
            if (elBcMod) elBcMod.textContent = active.moduleTitle || 'Modul Pembelajaran';
            if (elLessonTitle) elLessonTitle.textContent = active.title;
            if (elDuration) elDuration.textContent = 'Estimasi: ' + (active.duration || '20 Menit');
            
            if (elContent) {
                let summaryBox = '';
                if (active.summary) {
                    summaryBox = `<div class="bg-slate-50 border-l-4 border-blue-600 p-4 rounded-r-xl text-xs text-slate-600 italic mb-4"><strong>Ringkasan Kompetensi:</strong> ${active.summary}</div>`;
                }
                elContent.innerHTML = summaryBox + (active.content || '<p>Materi sedang dipersiapkan.</p>');
            }

            // Render Modules Sidebar
            const modContainer = document.getElementById('readerModulesList');
            if (modContainer) {
                modContainer.innerHTML = '';
                (course.modules || []).forEach((mod, mIdx) => {
                    const modWrap = document.createElement('div');
                    modWrap.className = 'flex flex-col gap-1.5';
                    
                    const modHeading = document.createElement('div');
                    modHeading.className = 'text-[11px] font-bold text-slate-500 uppercase tracking-wider px-2 py-1';
                    modHeading.textContent = mod.title;
                    modWrap.appendChild(modHeading);

                    (mod.lessons || []).forEach((les) => {
                        const isSelected = (les.id === active.id);
                        const isDone = currentInPlaceCompletedIds.includes(les.id) || isReview;

                        const itemBtn = document.createElement('button');
                        itemBtn.type = 'button';
                        itemBtn.onclick = () => selectInPlaceLesson(les.id);
                        itemBtn.className = `w-full text-left p-2.5 rounded-xl text-xs font-medium transition-all flex items-start gap-2.5 cursor-pointer ${
                            isSelected ? 'bg-blue-600 text-white shadow-xs font-semibold' : 'text-slate-700 hover:bg-slate-100'
                        }`;

                        const iconBadge = isDone
                            ? `<span class="w-4 h-4 rounded-full flex items-center justify-center text-[10px] ${isSelected ? 'bg-white text-blue-600' : 'bg-emerald-100 text-emerald-700'}">✓</span>`
                            : `<span class="w-4 h-4 rounded-full border flex items-center justify-center text-[10px] ${isSelected ? 'border-white text-white' : 'border-slate-300 text-slate-400'}">•</span>`;

                        itemBtn.innerHTML = `
                            <div class="mt-0.5 shrink-0">${iconBadge}</div>
                            <div class="flex-1 min-w-0">
                                <p class="leading-snug truncate">${les.title}</p>
                                <span class="text-[10px] ${isSelected ? 'text-blue-100' : 'text-slate-400'}">${les.duration || '20 Menit'}</span>
                            </div>
                        `;
                        modWrap.appendChild(itemBtn);
                    });

                    modContainer.appendChild(modWrap);
                });
            }

            // Pagination Buttons
            const curIdx = allLessons.findIndex(l => l.id === active.id);
            const btnPrev = document.getElementById('readerBtnPrevLesson');
            const btnNext = document.getElementById('readerBtnCompleteAndNext');

            if (btnPrev) {
                btnPrev.style.visibility = (curIdx > 0) ? 'visible' : 'hidden';
            }

            if (btnNext) {
                if (curIdx >= allLessons.length - 1) {
                    btnNext.innerHTML = `
                        <span>Selesaikan Pembelajaran</span>
                        <svg class="w-3.5 h-3.5 inline ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                    `;
                } else {
                    btnNext.innerHTML = `
                        <span>Tandai Selesai & Lanjut</span>
                        <svg class="w-3.5 h-3.5 inline ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                    `;
                }
            }
        }

        function selectInPlaceLesson(lessonId) {
            currentInPlaceLessonId = lessonId;
            try {
                localStorage.setItem(`mutuharjo_last_${currentInPlaceCourseSlug}`, lessonId);
            } catch(e) {}
            renderInPlaceReaderUI();

            const mainContainer = document.querySelector('main');
            if (mainContainer) mainContainer.scrollTop = 0;
            if (window.__GLOBAL_LENIS__) {
                window.__GLOBAL_LENIS__.scrollTo(0, { immediate: true });
            }
        }

        function navigateInPlaceLesson(delta) {
            const course = IN_PLACE_COURSES[currentInPlaceCourseSlug] || IN_PLACE_COURSES['dasar-database'];
            const allLessons = [];
            (course.modules || []).forEach(m => (m.lessons || []).forEach(l => allLessons.push(l)));

            const curIdx = allLessons.findIndex(l => l.id === currentInPlaceLessonId);
            const targetIdx = curIdx + delta;
            if (targetIdx >= 0 && targetIdx < allLessons.length) {
                selectInPlaceLesson(allLessons[targetIdx].id);
            }
        }

        function markCurrentInPlaceLessonComplete() {
            if (!currentInPlaceCompletedIds.includes(currentInPlaceLessonId)) {
                currentInPlaceCompletedIds.push(currentInPlaceLessonId);
                try {
                    localStorage.setItem(`mutuharjo_completed_${currentInPlaceCourseSlug}`, JSON.stringify(currentInPlaceCompletedIds));
                } catch(e) {}
            }

            const course = IN_PLACE_COURSES[currentInPlaceCourseSlug] || IN_PLACE_COURSES['dasar-database'];
            const allLessons = [];
            (course.modules || []).forEach(m => (m.lessons || []).forEach(l => allLessons.push(l)));

            const curIdx = allLessons.findIndex(l => l.id === currentInPlaceLessonId);
            if (curIdx < allLessons.length - 1) {
                showStudentToast('Materi selesai! Membuka materi berikutnya...');
                selectInPlaceLesson(allLessons[curIdx + 1].id);
            } else {
                currentInPlaceMode = 'review';
                renderInPlaceReaderUI();
                showStudentToast('Selamat! Seluruh materi pembelajaran ini tuntas 100%.');
            }
        }

        function showStudentToast(msg) {
            let toast = document.getElementById('studentGlobalToast');
            if (!toast) {
                toast = document.createElement('div');
                toast.id = 'studentGlobalToast';
                toast.className = 'fixed bottom-6 right-6 z-50 bg-slate-900/95 text-white text-xs font-semibold px-4 py-3 rounded-2xl shadow-2xl flex items-center gap-2.5 border border-slate-700 animate-in fade-in slide-in-from-bottom-4 duration-200';
                document.body.appendChild(toast);
            }
            toast.innerHTML = '<div class="w-5 h-5 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center font-bold">✓</div><span>' + msg + '</span>';
            toast.style.display = 'flex';
            setTimeout(() => {
                if (toast) toast.style.display = 'none';
            }, 3500);
        }

        function escapeScheduleHtml(str) {
            return String(str || '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function parseScheduleTimeRange(timeStr) {
            const match = String(timeStr || '').match(/(\d{1,2})[.:](\d{2})\s*-\s*(\d{1,2})[.:](\d{2})/);
            if (!match) return null;
            return {
                startMins: parseInt(match[1], 10) * 60 + parseInt(match[2], 10),
                endMins: parseInt(match[3], 10) * 60 + parseInt(match[4], 10),
                startLabel: `${match[1].padStart(2, '0')}.${match[2]}`,
                endLabel: `${match[3].padStart(2, '0')}.${match[4]}`
            };
        }

        function syncTodayScheduleFromWeekly() {
            const dayNames = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            const now = new Date();
            const todayName = dayNames[now.getDay()];
            const formattedDate = `${todayName}, ${now.getDate()} ${monthNames[now.getMonth()]} ${now.getFullYear()}`;
            const nowMins = now.getHours() * 60 + now.getMinutes();

            const profilDayLabel = document.getElementById('profilTodayScheduleDayLabel');
            const profilGrid = document.getElementById('profilTodayScheduleGrid');
            const jadwalDateTitle = document.getElementById('jadwalTodayDateTitle');
            const jadwalSummaryPill = document.getElementById('jadwalTodaySummaryPill');
            const jadwalCardsGrid = document.getElementById('jadwalTodayCardsGrid');

            if (profilDayLabel) profilDayLabel.textContent = formattedDate;
            if (jadwalDateTitle) jadwalDateTitle.textContent = formattedDate;

            document.querySelectorAll('#jadwalCardsContainer .jadwal-day-card').forEach(card => {
                const isToday = card.getAttribute('data-day') === todayName;
                card.classList.toggle('border-2', isToday);
                card.classList.toggle('border-blue-500', isToday);
                card.classList.toggle('shadow-sm', isToday);
                card.classList.toggle('border', !isToday);
                card.classList.toggle('border-slate-200', !isToday);
                card.classList.toggle('shadow-2xs', !isToday);

                const existingBadge = card.querySelector('.jadwal-today-badge');
                if (existingBadge) existingBadge.remove();
                if (isToday) {
                    const dayTitleEl = card.querySelector('.px-6.py-4 span.text-base.font-bold');
                    if (dayTitleEl) {
                        const badge = document.createElement('span');
                        badge.className = 'jadwal-today-badge bg-blue-600 text-white text-[10px] font-bold px-2.5 py-0.5 rounded-full ml-2';
                        badge.textContent = 'Hari Ini';
                        dayTitleEl.insertAdjacentElement('afterend', badge);
                    }
                }
            });

            const weeklyCard = document.querySelector(`#jadwalCardsContainer .jadwal-day-card[data-day="${todayName}"]`);
            const items = [];

            if (weeklyCard) {
                const rows = weeklyCard.querySelectorAll('.divide-y > div');
                rows.forEach(row => {
                    const timeEl = row.querySelector('.tabular-nums, .font-mono');
                    const titleEl = row.querySelector('h4');
                    const teacherEl = row.querySelector('p');
                    const roomEl = row.querySelector('span > span');

                    const timeFull = timeEl ? timeEl.textContent.trim() : '';
                    const timeShort = timeFull.replace(/\s*WIB/i, '').trim();
                    const subject = titleEl ? titleEl.textContent.trim() : '';
                    const teacher = teacherEl ? teacherEl.textContent.trim() : '-';
                    const room = roomEl ? roomEl.textContent.trim() : 'Ruang Kelas';
                    const parsed = parseScheduleTimeRange(timeShort);

                    let status = 'Berikutnya';
                    if (parsed) {
                        if (nowMins >= parsed.endMins) status = 'Selesai';
                        else if (nowMins >= parsed.startMins && nowMins < parsed.endMins) status = 'Berlangsung';
                    }

                    if (subject) {
                        items.push({ timeFull, timeShort, subject, teacher, room, parsed, status });
                    }
                });
            }

            // Render Profil Saya -> Jadwal Hari Ini
            if (profilGrid) {
                if (items.length === 0) {
                    profilGrid.innerHTML = `
                        <div onclick="switchStudentTab('jadwal')" class="col-span-full bg-white rounded-3xl p-6 border border-slate-200 hover:border-blue-300 hover:shadow-md transition-all cursor-pointer flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-bold text-slate-900">Tidak Ada Jadwal Pelajaran Hari Ini (${escapeScheduleHtml(todayName)})</h3>
                                    <p class="text-xs text-slate-500 mt-1">Selamat beristirahat! Klik untuk melihat jadwal pelajaran Senin - Jumat.</p>
                                </div>
                            </div>
                            <span class="text-xs font-bold text-blue-600 bg-blue-50 px-3.5 py-2 rounded-xl shrink-0">Lihat Jadwal Mingguan →</span>
                        </div>
                    `;
                } else {
                    const themes = [
                        { avatar: 'bg-blue-100 text-blue-700' },
                        { avatar: 'bg-indigo-100 text-indigo-700' },
                        { avatar: 'bg-cyan-100 text-cyan-700' }
                    ];

                    profilGrid.innerHTML = items.map((item, idx) => {
                        const theme = themes[idx % themes.length];
                        const initial = (item.teacher.replace(/^(Dra\.|Drs\.|Dr\.|H\.|Hj\.)\s*/i, '').trim()[0] || 'G').toUpperCase();
                        const isOngoing = item.status === 'Berlangsung';
                        const badgeClass = isOngoing
                            ? 'bg-emerald-100 text-emerald-700'
                            : (item.status === 'Selesai' ? 'bg-slate-100 text-slate-600' : 'bg-amber-100 text-amber-800');
                        const cardBorder = isOngoing
                            ? 'border-blue-400 ring-2 ring-blue-100'
                            : 'border-slate-200 hover:border-blue-300';

                        return `
                            <div onclick="switchStudentTab('jadwal')" class="bg-white rounded-3xl p-5 border ${cardBorder} hover:shadow-md transition-all group cursor-pointer flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center justify-between gap-2 mb-3">
                                        <span class="text-[11px] font-semibold text-slate-400 tabular-nums">${escapeScheduleHtml(item.timeShort)}</span>
                                        <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full ${badgeClass}">${item.status}</span>
                                    </div>
                                    <h3 class="font-bold text-slate-900 group-hover:text-blue-600 transition-colors leading-snug">${escapeScheduleHtml(item.subject)}</h3>
                                    <p class="text-[11px] text-slate-500 mt-1.5 flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        ${escapeScheduleHtml(item.room)}
                                    </p>
                                </div>
                                <div class="mt-4 flex items-center gap-2 border-t border-slate-100 pt-3">
                                    <div class="w-6 h-6 rounded-full ${theme.avatar} flex items-center justify-center text-[10px] font-bold shrink-0">${escapeScheduleHtml(initial)}</div>
                                    <span class="text-xs font-medium text-slate-700 truncate">${escapeScheduleHtml(item.teacher)}</span>
                                </div>
                            </div>
                        `;
                    }).join('');
                }
            }

            // Render Tab Jadwal Pelajaran -> Hero Jadwal Hari Ini
            if (jadwalSummaryPill) {
                if (items.length === 0) {
                    jadwalSummaryPill.textContent = `Hari Libur (${todayName}) • Tidak Ada KBM`;
                } else {
                    const firstStart = items[0].parsed ? items[0].parsed.startLabel : '07.30';
                    const lastEnd = items[items.length - 1].parsed ? items[items.length - 1].parsed.endLabel : '15.00';
                    jadwalSummaryPill.textContent = `${items.length} Mata Pelajaran • ${firstStart} - ${lastEnd} WIB`;
                }
            }

            if (jadwalCardsGrid) {
                if (items.length === 0) {
                    jadwalCardsGrid.innerHTML = `
                        <div class="w-full bg-white/95 border border-blue-100 rounded-xl px-4 py-3 flex items-center justify-between gap-3">
                            <div>
                                <h3 class="text-[13px] font-bold text-slate-800">Hari Libur (${escapeScheduleHtml(todayName)})</h3>
                                <p class="text-[11px] text-slate-500 mt-0.5">Tidak ada kegiatan belajar mengajar hari ini. Cek jadwal mingguan di bawah.</p>
                            </div>
                        </div>
                    `;
                } else {
                    jadwalCardsGrid.innerHTML = items.map(item => {
                        const isOngoing = item.status === 'Berlangsung';
                        const cardCls = isOngoing
                            ? 'flex-1 min-w-[205px] bg-blue-600 border border-blue-500 rounded-xl px-3 py-2 flex flex-col gap-0.5 shadow-sm'
                            : 'flex-1 min-w-[205px] bg-white/95 border border-blue-100 rounded-xl px-3 py-2 flex flex-col gap-0.5 shadow-2xs hover:border-blue-300 transition-colors';
                        const timeCls = isOngoing ? 'text-[11px] font-medium text-blue-100 tabular-nums whitespace-nowrap' : 'text-[11px] font-medium text-slate-500 tabular-nums whitespace-nowrap';
                        const badgeCls = isOngoing
                            ? 'text-[9px] px-2 py-0.5 rounded-full bg-emerald-400 text-slate-900 font-bold whitespace-nowrap shrink-0'
                            : (item.status === 'Selesai'
                                ? 'text-[9px] px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 font-semibold whitespace-nowrap shrink-0'
                                : 'text-[9px] px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 font-bold whitespace-nowrap shrink-0');
                        const titleCls = isOngoing ? 'text-[13px] font-bold text-white leading-snug' : 'text-[13px] font-bold text-slate-800 leading-snug';
                        const roomCls = isOngoing ? 'text-[11px] text-blue-100 leading-tight' : 'text-[11px] text-slate-500 leading-tight';

                        return `
                            <div class="${cardCls}">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="${timeCls}">${escapeScheduleHtml(item.timeShort)}</span>
                                    <span class="${badgeCls}">${item.status}</span>
                                </div>
                                <h3 class="${titleCls}" title="${escapeScheduleHtml(item.subject)}">${escapeScheduleHtml(item.subject)}</h3>
                                <p class="${roomCls}">${escapeScheduleHtml(item.room)}</p>
                            </div>
                        `;
                    }).join('');
                }
            }
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', syncTodayScheduleFromWeekly);
        } else {
            syncTodayScheduleFromWeekly();
        }

</script>
</body>
</html>
