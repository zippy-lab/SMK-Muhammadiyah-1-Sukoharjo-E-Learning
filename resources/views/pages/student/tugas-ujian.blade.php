<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas & Ujian Siswa - SMK Mutuharjo</title>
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
// RAW INLINE SVG ICONS (Zero External Icon Library Dependencies)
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
  ArrowRight: ({ className = "w-3.5 h-3.5 inline ml-1" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2.5}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
    </svg>
  ),
  Clock: ({ className = "w-3.5 h-3.5 text-slate-400 shrink-0" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
    </svg>
  ),
  Calendar: ({ className = "w-3.5 h-3.5 text-slate-400 shrink-0" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
    </svg>
  ),
  Lock: ({ className = "w-3.5 h-3.5 text-slate-400 shrink-0" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
    </svg>
  ),
  CheckCircle: ({ className = "w-3.5 h-3.5 text-emerald-600 shrink-0" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2.5}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
    </svg>
  ),
  Star: ({ className = "w-3.5 h-3.5 text-amber-500 fill-amber-500 inline" }) => (
    <svg className={className} viewBox="0 0 24 24" stroke="currentColor" strokeWidth={1}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z" />
    </svg>
  )
};

function StudentTasksExamsApp() {
  const [typeFilter, setTypeFilter] = useState('Semua');
  const [statusFilter, setStatusFilter] = useState('Semua');

  // 5 Realistic Items
  const items = [
    {
      id: 1,
      type: 'Tugas',
      subject: 'Pemrograman Web Dasar',
      title: 'Praktik UI/UX Slicing',
      teacher: 'Bpk. Hendra Gunawan',
      meta: 'Tenggat: 21 Nov 2026, 23:59 WIB',
      status: 'Aktif',
      isLocked: false,
      badge: {
        label: 'Tenggat H-2',
        className: 'bg-red-50 text-red-600'
      },
      actionType: 'submit_tugas',
      actionLabel: 'Kumpulkan Tugas →'
    },
    {
      id: 2,
      type: 'Ujian & Kuis',
      subject: 'Dasar-Dasar Database',
      title: 'Kuis Modul 2: Normalisasi & Query SQL',
      teacher: 'Bpk. Hendra Gunawan',
      meta: '10 Soal Pilihan Ganda • Durasi 15 Menit • KKM 75',
      status: 'Aktif',
      isLocked: false,
      badge: {
        label: 'Siap Dikerjakan',
        className: 'bg-amber-50 text-amber-700'
      },
      actionType: 'start_quiz',
      actionLabel: 'Mulai Kuis →'
    },
    {
      id: 3,
      type: 'Ujian & Kuis',
      subject: 'Pemrograman Web Dasar',
      title: 'Ujian Tengah Semester (UTS) Pemrograman Web',
      teacher: 'Bpk. Hendra Gunawan',
      meta: '30 Soal • 60 Menit • Dibuka: 25 Nov 2026, 08:00 WIB',
      status: 'Aktif',
      isLocked: true,
      badge: {
        label: 'Terkunci',
        className: 'bg-slate-100 text-slate-500'
      },
      actionType: 'locked',
      actionLabel: 'Terkunci'
    },
    {
      id: 4,
      type: 'Tugas',
      subject: 'Pemrograman Web Dasar',
      title: 'Halaman Profil Sekolah Responsif HTML5',
      teacher: 'Bpk. Hendra Gunawan',
      meta: 'Dikumpulkan: 14 Nov 2026',
      status: 'Selesai',
      isLocked: false,
      badge: {
        label: '✓ Tuntas • Nilai 95',
        className: 'bg-emerald-50 text-emerald-700'
      },
      actionType: 'view_detail',
      actionLabel: 'Lihat Detail & Nilai'
    },
    {
      id: 5,
      type: 'Ujian & Kuis',
      subject: 'Matematika Terapan & Logika',
      title: 'Kuis Modul 1: Logika Matematika',
      teacher: 'Dra. Sri Wahyuni, M.Pd',
      meta: 'Selesai: 18 Nov 2026 • 4/5 Benar',
      status: 'Selesai',
      isLocked: false,
      badge: {
        label: '✓ Lulus • Nilai 80',
        className: 'bg-emerald-50 text-emerald-700'
      },
      actionType: 'view_review',
      actionLabel: 'Lihat Pembahasan'
    }
  ];

  // Filtering Logic
  const filteredItems = items.filter(item => {
    const matchesType = typeFilter === 'Semua' || item.type === typeFilter;
    const matchesStatus = statusFilter === 'Semua' || item.status === statusFilter;
    return matchesType && matchesStatus;
  });

  const countTugas = items.filter(i => i.type === 'Tugas').length;
  const countUjian = items.filter(i => i.type === 'Ujian & Kuis').length;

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
              <a href="/siswa/tugas-ujian" className="bg-blue-600 text-white font-semibold rounded-lg px-3 py-2 shadow-xs transition-colors flex items-center justify-between">
                <span>Tugas & Ujian</span>
                <span className="bg-white/20 text-white text-[10px] font-bold px-2 py-0.5 rounded-full">
                  2 Aktif
                </span>
              </a>
              <a href="#pencapaian" className="px-3 py-2 rounded-lg text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition-colors flex items-center justify-between">
                <span>Pencapaian (Medali)</span>
                <span className="flex items-center gap-1 text-xs font-bold text-slate-700">
                  <Icons.Star />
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
          
          {/* --- A. HERO HIGHLIGHT BANNER (DEADLINE TERDEKAT) --- */}
          <div className="bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 text-white rounded-3xl p-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 shadow-sm relative overflow-hidden">
            <div className="relative z-10">
              <span className="bg-amber-400/20 border border-amber-300/40 text-amber-200 text-[10px] font-bold tracking-wider uppercase px-3 py-1 rounded-full inline-block mb-2">
                TENGGAT TERDEKAT • H-2
              </span>
              <h1 className="text-2xl font-bold mb-1">
                Praktik UI/UX Slicing — Pemrograman Web Dasar
              </h1>
              <p className="text-xs md:text-sm text-blue-100">
                Batas pengumpulan: Sabtu, 21 November 2026 pukul 23:59 WIB • Pengampu: Bpk. Hendra Gunawan
              </p>
            </div>
            <button
              type="button"
              className="relative z-10 bg-white hover:bg-blue-50 text-blue-600 font-semibold text-xs px-5 py-3 rounded-xl shrink-0 shadow-sm transition-colors cursor-pointer flex items-center gap-1.5"
            >
              <span>Kumpulkan Tugas</span>
              <Icons.ArrowRight />
            </button>

            {/* Ambient Background Glow */}
            <div className="absolute right-0 top-0 -mt-10 -mr-10 w-72 h-72 rounded-full bg-white/10 blur-2xl pointer-events-none"></div>
          </div>

          {/* --- B. 3-COLUMN SUMMARY STATS ROW --- */}
          <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
            
            {/* Card 1 */}
            <div className="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col gap-1 shadow-2xs">
              <span className="text-[10px] font-bold text-slate-400 tracking-wider uppercase font-mono">
                MENUNGGU DIKERJAKAN
              </span>
              <div className="text-2xl font-extrabold text-slate-900 mt-0.5">
                2 Aktif
              </div>
              <span className="text-xs text-amber-600 font-medium mt-1">
                1 Tugas & 1 Kuis siap dikerjakan
              </span>
            </div>

            {/* Card 2 */}
            <div className="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col gap-1 shadow-2xs">
              <span className="text-[10px] font-bold text-slate-400 tracking-wider uppercase font-mono">
                TERJADWAL / TERKUNCI
              </span>
              <div className="text-2xl font-extrabold text-slate-900 mt-0.5">
                1 Ujian
              </div>
              <span className="text-xs text-slate-500 font-medium mt-1">
                UTS dibuka 25 Nov 2026
              </span>
            </div>

            {/* Card 3 */}
            <div className="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col gap-1 shadow-2xs">
              <span className="text-[10px] font-bold text-slate-400 tracking-wider uppercase font-mono">
                SELESAI & DINILAI
              </span>
              <div className="text-2xl font-extrabold text-slate-900 mt-0.5">
                2 Selesai
              </div>
              <span className="text-xs text-emerald-600 font-medium flex items-center gap-1 mt-1">
                <Icons.CheckCircle />
                <span>✓ Semua lulus KKM (Rata-rata 87.5)</span>
              </span>
            </div>

          </div>

          {/* --- C. FILTER BAR (TYPE TABS + STATUS FILTER) --- */}
          <div className="flex flex-col md:flex-row justify-between items-start md:items-center gap-3 pt-1">
            
            {/* Left: Type Filter Pills */}
            <div className="flex flex-wrap gap-2">
              <button
                type="button"
                onClick={() => setTypeFilter('Semua')}
                className={`rounded-full px-4 py-1.5 text-xs font-semibold shadow-xs transition-colors cursor-pointer ${
                  typeFilter === 'Semua'
                    ? 'bg-blue-600 text-white'
                    : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 font-medium'
                }`}
              >
                Semua ({items.length})
              </button>
              <button
                type="button"
                onClick={() => setTypeFilter('Tugas')}
                className={`rounded-full px-4 py-1.5 text-xs font-semibold shadow-xs transition-colors cursor-pointer ${
                  typeFilter === 'Tugas'
                    ? 'bg-blue-600 text-white'
                    : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 font-medium'
                }`}
              >
                Tugas ({countTugas})
              </button>
              <button
                type="button"
                onClick={() => setTypeFilter('Ujian & Kuis')}
                className={`rounded-full px-4 py-1.5 text-xs font-semibold shadow-xs transition-colors cursor-pointer ${
                  typeFilter === 'Ujian & Kuis'
                    ? 'bg-blue-600 text-white'
                    : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 font-medium'
                }`}
              >
                Ujian & Kuis ({countUjian})
              </button>
            </div>

            {/* Right: Status Segmented Control */}
            <div className="bg-white border border-slate-200 p-1 rounded-xl flex gap-1 text-xs">
              {['Semua', 'Aktif', 'Selesai'].map((status) => (
                <button
                  key={status}
                  type="button"
                  onClick={() => setStatusFilter(status)}
                  className={`px-3 py-1 rounded-lg font-medium transition-colors cursor-pointer ${
                    statusFilter === status
                      ? 'bg-slate-900 text-white font-semibold shadow-2xs'
                      : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50'
                  }`}
                >
                  {status}
                </button>
              ))}
            </div>

          </div>

          {/* --- D. VERTICAL TASK & EXAM CARDS LIST --- */}
          {filteredItems.length === 0 ? (
            <div className="bg-white rounded-2xl border border-slate-200 p-12 text-center flex flex-col items-center justify-center">
              <div className="w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center text-slate-400 mb-3">
                <Icons.CheckCircle className="w-6 h-6" />
              </div>
              <h3 className="text-sm font-bold text-slate-800">Tidak ada tugas atau ujian yang sesuai</h3>
              <p className="text-xs text-slate-500 mt-1 max-w-sm">
                Coba ubah opsi filter tipe atau status di atas untuk melihat tugas lainnya.
              </p>
            </div>
          ) : (
            <div className="flex flex-col gap-4">
              {filteredItems.map((item) => (
                <div
                  key={item.id}
                  className="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 hover:shadow-md transition-shadow"
                >
                  {/* Left Content */}
                  <div className="flex flex-col gap-2">
                    
                    {/* Top Badges Row */}
                    <div className="flex flex-wrap items-center gap-2">
                      <span
                        className={`text-[10px] font-bold px-2 py-0.5 rounded-md ${
                          item.type === 'Tugas'
                            ? 'bg-blue-50 text-blue-600'
                            : 'bg-purple-50 text-purple-600'
                        }`}
                      >
                        {item.type}
                      </span>
                      <span className="text-[11px] font-medium bg-slate-100 text-slate-600 px-2.5 py-0.5 rounded-md">
                        {item.subject}
                      </span>
                      <span className={`text-[11px] font-semibold px-2.5 py-0.5 rounded-full ${item.badge.className}`}>
                        {item.badge.label}
                      </span>
                    </div>

                    {/* Title */}
                    <h3 className="text-base font-bold text-slate-900 leading-snug">
                      {item.title}
                    </h3>

                    {/* Meta Details */}
                    <div className="text-xs text-slate-500 flex flex-wrap items-center gap-3">
                      <span>Pengampu: <span className="text-slate-700 font-medium">{item.teacher}</span></span>
                      <span>•</span>
                      <span className="flex items-center gap-1.5">
                        <Icons.Clock />
                        <span>{item.meta}</span>
                      </span>
                    </div>

                  </div>

                  {/* Right Action Area */}
                  <div className="flex items-center gap-2 shrink-0 w-full md:w-auto">
                    {item.actionType === 'submit_tugas' && (
                      <a
                        href="/siswa/tugas-detail"
                        className="w-full md:w-auto bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-4 py-2.5 rounded-xl shadow-xs transition-all cursor-pointer flex items-center justify-center gap-1.5"
                      >
                        <span>{item.actionLabel}</span>
                      </a>
                    )}
                    {item.actionType === 'start_quiz' && (
                      <button
                        type="button"
                        className="w-full md:w-auto bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-4 py-2.5 rounded-xl shadow-xs transition-all cursor-pointer flex items-center justify-center gap-1.5"
                      >
                        <span>{item.actionLabel}</span>
                      </button>
                    )}
                    {item.actionType === 'locked' && (
                      <button
                        type="button"
                        disabled
                        className="w-full md:w-auto bg-slate-100 text-slate-400 text-xs font-semibold px-4 py-2.5 rounded-xl cursor-not-allowed flex items-center justify-center gap-1.5"
                      >
                        <Icons.Lock />
                        <span>{item.actionLabel}</span>
                      </button>
                    )}
                    {(item.actionType === 'view_detail' || item.actionType === 'view_review') && (
                      <button
                        type="button"
                        className="w-full md:w-auto bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 text-xs font-semibold px-4 py-2.5 rounded-xl transition-colors cursor-pointer text-center"
                      >
                        {item.actionLabel}
                      </button>
                    )}
                  </div>

                </div>
              ))}
            </div>
          )}

        </main>

      </div>
    </div>
  );
}


        const root = ReactDOM.createRoot(document.getElementById('root'));
        root.render(<StudentTasksExamsApp />);
    </script>
    @endverbatim
</body>
</html>