<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pencapaian & Medali Siswa - SMK Mutuharjo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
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
    <script src="https://unpkg.com/react@18/umd/react.production.min.js"></script>
    <script src="https://unpkg.com/react-dom@18/umd/react-dom.production.min.js"></script>
    <script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>
    @include('partials.animations')
    <style>
        .portal-layout-container {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 24px;
            max-width: 1280px;
            width: 100%;
            margin: 0 auto;
            padding: 24px;
            box-sizing: border-box;
        }
        .portal-sidebar-aside {
            width: 100%;
            position: static;
            flex-shrink: 0;
        }
        .portal-main-content {
            flex: 1 1 0%;
            min-width: 0;
            width: 100%;
            overflow-x: clip;
        }
        @media (min-width: 1024px) {
            .portal-layout-container {
                flex-direction: row !important;
            }
            .portal-sidebar-aside {
                width: 260px !important;
                position: sticky !important;
                top: 24px !important;
            }
        }
    </style>
</head>
<body class="bg-slate-50 font-sans antialiased text-slate-800">
    <div id="root"></div>

    @verbatim
    <script type="text/babel">
const { useState } = React;

// =========================================================
// RAW INLINE SVG ICONS & MEDAL ARTWORKS (Zero External Icon Library Dependencies)
// =========================================================
const Icons = {
  GraduationCap: ({ className = "w-5 h-5 text-white" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
      <path strokeLinecap="round" strokeLinejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
    </svg>
  ),
  ArrowLeft: ({ className = "w-3.5 h-3.5 inline mr-1" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2.5}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
    </svg>
  ),
  Star: ({ className = "w-3.5 h-3.5 text-amber-500 fill-amber-500 inline" }) => (
    <svg className={className} viewBox="0 0 24 24" stroke="currentColor" strokeWidth={1}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z" />
    </svg>
  ),
  Trophy: ({ className = "w-8 h-8 text-amber-300" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={1.75}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.504-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.003 0H9.497m5.003 0a7.5 7.5 0 005.25-7.125V5.25A2.25 2.25 0 0017.5 3h-11A2.25 2.25 0 004.25 5.25v2c0 3.393 2.26 6.262 5.25 7.125" />
    </svg>
  ),
  Check: ({ className = "w-3 h-3 text-emerald-600 inline mr-1" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={3}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M5 13l4 4L19 7" />
    </svg>
  ),
  Lock: ({ className = "w-4 h-4 text-slate-400" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
    </svg>
  ),

  // Medal SVG Illustrations
  MedalGold: () => (
    <svg className="w-8 h-8" viewBox="0 0 36 36" fill="none">
      <circle cx="18" cy="20" r="13" fill="#FBBF24" stroke="#D97706" strokeWidth="2" />
      <circle cx="18" cy="20" r="9" fill="#F59E0B" />
      <path d="M18 14L19.8 17.6L23.8 18.2L20.9 21L21.6 25L18 23.1L14.4 25L15.1 21L12.2 18.2L16.2 17.6L18 14Z" fill="#FEF3C7" />
      <path d="M12 3L15 11H21L24 3H19L18 7L17 3H12Z" fill="#3B82F6" />
    </svg>
  ),
  MedalSilver: () => (
    <svg className="w-8 h-8" viewBox="0 0 36 36" fill="none">
      <circle cx="18" cy="20" r="13" fill="#E2E8F0" stroke="#94A3B8" strokeWidth="2" />
      <circle cx="18" cy="20" r="9" fill="#CBD5E1" />
      <path d="M18 14L19.8 17.6L23.8 18.2L20.9 21L21.6 25L18 23.1L14.4 25L15.1 21L12.2 18.2L16.2 17.6L18 14Z" fill="#F8FAFC" />
      <path d="M12 3L15 11H21L24 3H19L18 7L17 3H12Z" fill="#6366F1" />
    </svg>
  ),
  MedalBronze: () => (
    <svg className="w-8 h-8" viewBox="0 0 36 36" fill="none">
      <circle cx="18" cy="20" r="13" fill="#FDBA74" stroke="#C2410C" strokeWidth="2" />
      <circle cx="18" cy="20" r="9" fill="#FB923C" />
      <path d="M18 14L19.8 17.6L23.8 18.2L20.9 21L21.6 25L18 23.1L14.4 25L15.1 21L12.2 18.2L16.2 17.6L18 14Z" fill="#FFF7ED" />
      <path d="M12 3L15 11H21L24 3H19L18 7L17 3H12Z" fill="#EF4444" />
    </svg>
  ),
  MedalBlue: () => (
    <svg className="w-8 h-8" viewBox="0 0 36 36" fill="none">
      <circle cx="18" cy="20" r="13" fill="#BFDBFE" stroke="#2563EB" strokeWidth="2" />
      <circle cx="18" cy="20" r="9" fill="#60A5FA" />
      <path d="M18 14L19.8 17.6L23.8 18.2L20.9 21L21.6 25L18 23.1L14.4 25L15.1 21L12.2 18.2L16.2 17.6L18 14Z" fill="#EFF6FF" />
      <path d="M12 3L15 11H21L24 3H19L18 7L17 3H12Z" fill="#3B82F6" />
    </svg>
  ),
  MedalLock: () => (
    <svg className="w-8 h-8" viewBox="0 0 36 36" fill="none">
      <circle cx="18" cy="20" r="13" fill="#E2E8F0" stroke="#94A3B8" strokeWidth="2" strokeDasharray="3 3" />
      <circle cx="18" cy="20" r="9" fill="#CBD5E1" />
      <path d="M15 18V16C15 14.3431 16.3431 13 18 13C19.6569 13 21 14.3431 21 16V18M13 18H23C23.5523 18 24 18.4477 24 19V24C24 24.5523 23.5523 25 23 25H13C12.4477 25 12 24.5523 12 24V19C12 18.4477 12.4477 18 13 18Z" stroke="#64748B" strokeWidth="2" strokeLinecap="round" />
    </svg>
  )
};

function StudentAchievementsApp() {
  const [statusFilter, setStatusFilter] = useState('Semua');

  // 6 Exact Realistic Medals
  const medals = [
    {
      id: 1,
      title: 'Medali Keaktifan',
      requirement: 'Selesaikan 10 materi pelajaran berturut-turut tanpa absen.',
      xpReward: '+50 XP',
      status: 'Sudah Diraih',
      theme: 'gold',
      dateEarned: 'Diraih 15 Nov 2026',
      iconType: 'gold',
      bgIcon: 'bg-amber-50'
    },
    {
      id: 2,
      title: 'Pengumpul Tepat Waktu',
      requirement: 'Kumpulkan 5 tugas praktikum sebelum tenggat waktu berturut-turut.',
      xpReward: '+40 XP',
      status: 'Sudah Diraih',
      theme: 'silver',
      dateEarned: 'Diraih 14 Nov 2026',
      iconType: 'silver',
      bgIcon: 'bg-slate-100'
    },
    {
      id: 3,
      title: 'Penjelajah HTML5',
      requirement: 'Tuntaskan seluruh modul Dasar-Dasar HTML dengan nilai akhir di atas 85.',
      xpReward: '+30 XP',
      status: 'Sudah Diraih',
      theme: 'bronze',
      dateEarned: 'Diraih 10 Nov 2026',
      iconType: 'bronze',
      bgIcon: 'bg-orange-50'
    },
    {
      id: 4,
      title: 'Master Database SQL',
      requirement: 'Selesaikan semua modul & kuis Dasar-Dasar Database dengan nilai minimal 90.',
      xpReward: '+60 XP',
      status: 'Dalam Proses',
      theme: 'blue',
      progressLabel: '16 / 20 Modul',
      progressPercent: 80,
      iconType: 'blue',
      bgIcon: 'bg-blue-50'
    },
    {
      id: 5,
      title: 'Juara Logika Matematika',
      requirement: 'Lulus 3 kuis Matematika Terapan & Logika dengan nilai minimal 80.',
      xpReward: '+40 XP',
      status: 'Dalam Proses',
      theme: 'blue',
      progressLabel: '2 / 3 Kuis',
      progressPercent: 67,
      iconType: 'blue',
      bgIcon: 'bg-blue-50'
    },
    {
      id: 6,
      title: 'Bintang Capstone PPLG',
      requirement: 'Publikasikan minimal 2 proyek aplikasi terverifikasi ke Portofolio Belajar.',
      xpReward: '+100 XP',
      status: 'Terkunci',
      theme: 'gray',
      progressLabel: '1 / 2 Proyek',
      progressPercent: 50,
      iconType: 'lock',
      bgIcon: 'bg-slate-200'
    }
  ];

  // Filtering Logic
  const filteredMedals = medals.filter(item => {
    if (statusFilter === 'Semua') return true;
    return item.status === statusFilter;
  });

  const countEarned = medals.filter(m => m.status === 'Sudah Diraih').length;
  const countInProgress = medals.filter(m => m.status === 'Dalam Proses').length;
  const countLocked = medals.filter(m => m.status === 'Terkunci').length;

  return (
    <div className="min-h-screen bg-slate-50 text-slate-800 flex flex-col font-sans selection:bg-blue-600 selection:text-white">
      
      {/* ========================================================= */}
      {/* TOP HEADER BAR (Full Width, Sticky White)                */}
      {/* ========================================================= */}
      <header className="h-16 bg-white border-b border-slate-200 px-6 flex justify-between items-center sticky top-0 z-30">
        
        {/* Left Side: Back & Brand */}
        <div className="flex items-center gap-4">
          <a
            href="/siswa/beranda"
            className="bg-slate-50 hover:bg-slate-100 text-slate-700 text-xs font-medium px-3 py-2 rounded-lg border border-slate-200 transition-colors flex items-center"
          >
            <Icons.ArrowLeft />
            <span>Kembali ke Beranda</span>
          </a>

          <div className="h-5 w-px bg-slate-200 hidden sm:block"></div>

          <div className="flex items-center gap-2.5">
            <img src="/images/logo-smk-mutuharjo.png" alt="Logo SMK Muhammadiyah 1 Sukoharjo" className="h-9 w-9 object-contain shrink-0" />
            <div className="flex flex-col">
              <span className="font-extrabold text-sm text-slate-900 leading-tight">SMK Mutuharjo</span>
              <span className="text-[10px] font-bold text-blue-600 tracking-wider uppercase">PORTAL BELAJAR SISWA</span>
            </div>
          </div>
        </div>

        {/* Right Side: Student Identity */}
        <div className="flex items-center gap-3">
          <div className="text-right hidden sm:block">
            <div className="flex items-center justify-end gap-2">
              <span className="font-bold text-slate-900 text-xs">Rizky Pratama</span>
              <span className="bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold px-2 py-0.5 rounded-full">
                X RPL 1
              </span>
            </div>
            <p className="text-[11px] text-slate-500 mt-0.5">
              NISN: 0081234567 • Absen: 12 • TA 2026/2027 • Wali: Budi, S.Kom
            </p>
          </div>
          <div className="h-9 w-9 rounded-full bg-blue-600 text-white font-bold text-xs flex items-center justify-center shadow-xs shrink-0">
            RP
          </div>
        </div>

      </header>

      {/* ========================================================= */}
      {/* MAIN SHELL: Left Sidebar + Right Content                  */}
      {/* ========================================================= */}
      <div className="portal-layout-container flex-1 flex flex-col lg:flex-row items-start gap-6 w-full max-w-7xl mx-auto p-4 md:p-6 overflow-x-clip">
        
        {/* 1. LEFT SIDEBAR */}
        <aside className="portal-sidebar-aside w-full lg:w-64 shrink-0 lg:sticky lg:top-6 z-20 bg-white border border-slate-200 rounded-[2rem] p-4 flex flex-col justify-between shadow-sm">
          <div>
            <div className="text-[10px] font-bold text-slate-400 tracking-wider mb-3 px-2 uppercase font-mono">
              MENU SISWA
            </div>
            <nav className="flex flex-col gap-1 text-sm font-medium">
              <a href="/profil" className="px-3 py-2 rounded-lg text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition-colors">
                Profil Saya
              </a>
              <a href="/profil#portofolio" className="px-3 py-2 rounded-lg text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition-colors">
                Portofolio Belajar
              </a>
              <a href="/profil#riwayat" className="px-3 py-2 rounded-lg text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition-colors">
                Riwayat Belajar
              </a>
              <a href="/profil#jadwal" className="px-3 py-2 rounded-lg text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition-colors">
                Jadwal Pelajaran
              </a>
              <a href="/profil#tugas" className="px-3 py-2 rounded-lg text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition-colors flex items-center justify-between">
                <span>Tugas & Ujian</span>
                <span className="bg-amber-100 text-amber-700 text-[10px] font-bold px-2 py-0.5 rounded-full">
                  2 Aktif
                </span>
              </a>
              <a href="/siswa/pencapaian-medali" className="bg-blue-600 text-white font-semibold rounded-lg px-3 py-2 shadow-xs transition-colors flex items-center justify-between">
                <span>Pencapaian (Medali)</span>
                <span className="bg-white/20 text-white text-xs font-bold px-2 py-0.5 rounded-full flex items-center gap-1">
                  <Icons.Star className="w-3 h-3 text-amber-300 fill-amber-300 inline" />
                  <span>3</span>
                </span>
              </a>
            </nav>
          </div>

          <div className="pt-6 mt-6 border-t border-slate-100">
            <a href="#pengaturan" className="text-xs font-semibold text-slate-700 hover:text-blue-600 mb-3 px-2 block transition-colors">
              Pengaturan Akun
            </a>
            <div className="flex items-center gap-2.5 p-2 rounded-xl bg-slate-50 border border-slate-100">
              <div className="bg-slate-900 text-white h-8 w-8 rounded-full text-xs font-bold flex items-center justify-center shrink-0">
                HG
              </div>
              <div className="flex flex-col min-w-0">
                <span className="text-xs font-bold text-slate-900 truncate">Bpk. Hendra Gunawan</span>
                <span className="text-[10px] text-slate-500 truncate">Koordinator PPLG SMK</span>
              </div>
            </div>
          </div>
        </aside>

        {/* 2. MAIN CONTENT AREA */}
        <main className="portal-main-content flex-1 min-w-0 w-full relative z-10 flex flex-col gap-6">
          
          {/* --- A. HERO LEVEL & XP BANNER --- */}
          <div className="bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 text-white rounded-3xl p-6 md:p-7 flex flex-col md:flex-row justify-between items-start md:items-center gap-6 shadow-sm relative overflow-hidden">
            
            {/* Left Side */}
            <div className="flex-1 relative z-10">
              <span className="bg-amber-400/20 border border-amber-300/40 text-amber-200 text-[10px] font-bold tracking-wider uppercase px-3 py-1 rounded-full inline-block mb-2">
                LEVEL 4 • DEVELOPER MUDA PPLG
              </span>
              <h1 className="text-2xl md:text-3xl font-bold mb-1.5">
                340 XP Terkumpul
              </h1>
              <p className="text-xs md:text-sm text-blue-100 mb-4 max-w-xl leading-relaxed">
                Butuh 160 XP lagi untuk naik ke Level 5 (Calon Engineer Handal). Selesaikan modul dan kuis tepat waktu untuk membuka medali baru!
              </p>
              
              {/* XP Progress Bar */}
              <div className="flex items-center gap-3">
                <div className="h-2.5 w-full max-w-md bg-white/20 rounded-full overflow-hidden">
                  <div className="h-full bg-amber-400 rounded-full" style={{ width: '68%' }}></div>
                </div>
                <span className="text-xs font-bold text-amber-200 font-mono">68%</span>
              </div>
            </div>

            {/* Right Side Glassmorphic Box */}
            <div className="bg-white/10 backdrop-blur-sm border border-white/20 rounded-2xl p-4 flex items-center gap-4 shrink-0 relative z-10">
              <div className="w-12 h-12 rounded-full bg-amber-400/20 border border-amber-300/40 flex items-center justify-center shrink-0">
                <Icons.Trophy />
              </div>
              <div>
                <div className="text-base font-bold text-white">
                  3 Medali Diraih
                </div>
                <div className="text-xs text-blue-100">
                  Peringkat #4 di Kelas X RPL 1
                </div>
              </div>
            </div>

            {/* Ambient Background Glow */}
            <div className="absolute right-0 top-0 -mt-10 -mr-10 w-80 h-80 rounded-full bg-white/10 blur-3xl pointer-events-none"></div>
          </div>

          {/* --- B. 3-COLUMN SUMMARY STATS ROW --- */}
          <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
            
            {/* Card 1 */}
            <div className="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col gap-1 shadow-2xs">
              <span className="text-[10px] font-bold text-slate-400 tracking-wider uppercase font-mono">
                MEDALI TERBUKA
              </span>
              <div className="text-2xl font-extrabold text-slate-900 mt-0.5">
                3 dari 6
              </div>
              <span className="text-xs text-emerald-600 font-medium flex items-center gap-1 mt-1">
                <Icons.Check />
                <span>50% koleksi pencapaian selesai</span>
              </span>
            </div>

            {/* Card 2 */}
            <div className="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col gap-1 shadow-2xs">
              <span className="text-[10px] font-bold text-slate-400 tracking-wider uppercase font-mono">
                TOTAL POIN XP
              </span>
              <div className="text-2xl font-extrabold text-slate-900 mt-0.5">
                340 XP
              </div>
              <span className="text-xs text-blue-600 font-medium mt-1">
                +50 XP diperoleh minggu ini
              </span>
            </div>

            {/* Card 3 */}
            <div className="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col gap-1 shadow-2xs">
              <span className="text-[10px] font-bold text-slate-400 tracking-wider uppercase font-mono">
                STREAK BELAJAR
              </span>
              <div className="text-2xl font-extrabold text-slate-900 mt-0.5">
                12 Hari
              </div>
              <span className="text-xs text-amber-600 font-medium mt-1">
                🔥 Rekor terpanjang: 14 hari
              </span>
            </div>

          </div>

          {/* --- C. FILTER TABS BAR --- */}
          <div className="flex flex-col md:flex-row justify-between items-start md:items-center gap-3 pt-1">
            <div>
              <h2 className="text-lg font-bold text-slate-900">
                Koleksi Lencana & Medali
              </h2>
              <p className="text-xs text-slate-500 mt-0.5">
                Raih medali dari keaktifan belajar, ketepatan tugas, dan nilai evaluasi.
              </p>
            </div>

            {/* Filter Pills */}
            <div className="flex flex-wrap gap-2">
              <button
                type="button"
                onClick={() => setStatusFilter('Semua')}
                className={`rounded-full px-4 py-1.5 text-xs font-semibold shadow-xs transition-colors cursor-pointer ${
                  statusFilter === 'Semua'
                    ? 'bg-blue-600 text-white'
                    : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 font-medium'
                }`}
              >
                Semua ({medals.length})
              </button>
              <button
                type="button"
                onClick={() => setStatusFilter('Sudah Diraih')}
                className={`rounded-full px-4 py-1.5 text-xs font-semibold shadow-xs transition-colors cursor-pointer ${
                  statusFilter === 'Sudah Diraih'
                    ? 'bg-blue-600 text-white'
                    : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 font-medium'
                }`}
              >
                Sudah Diraih ({countEarned})
              </button>
              <button
                type="button"
                onClick={() => setStatusFilter('Dalam Proses')}
                className={`rounded-full px-4 py-1.5 text-xs font-semibold shadow-xs transition-colors cursor-pointer ${
                  statusFilter === 'Dalam Proses'
                    ? 'bg-blue-600 text-white'
                    : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 font-medium'
                }`}
              >
                Dalam Proses ({countInProgress})
              </button>
              <button
                type="button"
                onClick={() => setStatusFilter('Terkunci')}
                className={`rounded-full px-4 py-1.5 text-xs font-semibold shadow-xs transition-colors cursor-pointer ${
                  statusFilter === 'Terkunci'
                    ? 'bg-blue-600 text-white'
                    : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 font-medium'
                }`}
              >
                Terkunci ({countLocked})
              </button>
            </div>
          </div>

          {/* --- D. 3-COLUMN MEDAL CARDS GRID --- */}
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            {filteredMedals.map(item => {
              const isEarned = item.status === 'Sudah Diraih';
              const isInProgress = item.status === 'Dalam Proses';
              const isLocked = item.status === 'Terkunci';

              return (
                <div
                  key={item.id}
                  className={`rounded-2xl p-5 flex flex-col justify-between gap-4 transition-all ${
                    isEarned
                      ? 'bg-white border border-slate-200 hover:shadow-md'
                      : isInProgress
                      ? 'bg-white border border-slate-200'
                      : 'bg-slate-50/80 border border-dashed border-slate-300 opacity-85'
                  }`}
                >
                  {/* Top Row: Medal Icon Container + Status & XP Pill */}
                  <div className="flex items-start justify-between gap-2">
                    <div className={`h-14 w-14 rounded-2xl flex items-center justify-center shrink-0 ${item.bgIcon}`}>
                      {item.iconType === 'gold' && <Icons.MedalGold />}
                      {item.iconType === 'silver' && <Icons.MedalSilver />}
                      {item.iconType === 'bronze' && <Icons.MedalBronze />}
                      {item.iconType === 'blue' && <Icons.MedalBlue />}
                      {item.iconType === 'lock' && <Icons.MedalLock />}
                    </div>

                    <div className="flex flex-col items-end gap-1">
                      {isEarned && (
                        <span className="bg-emerald-50 text-emerald-700 text-[11px] font-semibold px-2.5 py-0.5 rounded-full flex items-center">
                          <Icons.Check />
                          <span>Diraih</span>
                        </span>
                      )}
                      {isInProgress && (
                        <span className="bg-blue-50 text-blue-600 text-[11px] font-semibold px-2.5 py-0.5 rounded-full">
                          Dalam Proses
                        </span>
                      )}
                      {isLocked && (
                        <span className="bg-slate-200 text-slate-600 text-[11px] font-semibold px-2.5 py-0.5 rounded-full flex items-center gap-1">
                          <Icons.Lock className="w-3 h-3 text-slate-500" />
                          <span>Terkunci</span>
                        </span>
                      )}
                      <span className="text-[11px] font-bold text-amber-600 font-mono">
                        {item.xpReward}
                      </span>
                    </div>
                  </div>

                  {/* Middle Content */}
                  <div>
                    <h3 className="font-bold text-slate-900 text-base leading-snug">
                      {item.title}
                    </h3>
                    <p className="text-xs text-slate-500 leading-relaxed mt-1">
                      {item.requirement}
                    </p>
                  </div>

                  {/* Bottom Footer */}
                  <div className="pt-3 border-t border-slate-100">
                    {isEarned && (
                      <div className="flex items-center justify-between text-[11px]">
                        <span className="text-slate-400 font-medium">
                          {item.dateEarned}
                        </span>
                        <span className="text-emerald-600 font-semibold">
                          Tampil di Portofolio
                        </span>
                      </div>
                    )}

                    {isInProgress && (
                      <div>
                        <div className="flex justify-between text-[11px] font-semibold text-slate-700 mb-1.5">
                          <span>{item.progressLabel}</span>
                          <span className="text-blue-600">{item.progressPercent}%</span>
                        </div>
                        <div className="h-2 bg-slate-100 rounded-full overflow-hidden">
                          <div
                            className="h-full bg-blue-600 rounded-full"
                            style={{ width: `${item.progressPercent}%` }}
                          ></div>
                        </div>
                      </div>
                    )}

                    {isLocked && (
                      <div>
                        <div className="flex justify-between text-[11px] font-semibold text-slate-500 mb-1.5">
                          <span>{item.progressLabel}</span>
                          <span>{item.progressPercent}%</span>
                        </div>
                        <div className="h-2 bg-slate-200 rounded-full overflow-hidden">
                          <div
                            className="h-full bg-slate-400 rounded-full"
                            style={{ width: `${item.progressPercent}%` }}
                          ></div>
                        </div>
                      </div>
                    )}
                  </div>

                </div>
              );
            })}
          </div>

        </main>

      </div>
    </div>
  );
}


        const root = ReactDOM.createRoot(document.getElementById('root'));
        root.render(<StudentAchievementsApp />);
    </script>
    @endverbatim
</body>
</html>