<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Jadwal Mengajar - SMK Mutuharjo E-Learning</title>

    <!-- Google Fonts: Plus Jakarta Sans & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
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

    <!-- Error Catcher -->
    <script>
        window.onerror = function(msg, url, lineNo, columnNo, error) {
            console.error('Captured window.onerror:', { msg, url, lineNo, columnNo, error });
            var errDiv = document.getElementById('debug-error-box');
            if (!errDiv) {
                errDiv = document.createElement('div');
                errDiv.id = 'debug-error-box';
                errDiv.style.cssText = 'position:fixed;top:10px;left:10px;right:10px;z-index:999999;background:#fee2e2;border:2px solid #ef4444;color:#991b1b;padding:16px;border-radius:12px;font-family:monospace;font-size:13px;white-space:pre-wrap;box-shadow:0 10px 15px -3px rgba(0,0,0,0.1);max-height:80vh;overflow:auto;';
                document.body.prepend(errDiv);
            }
            errDiv.innerHTML = '<h3 style="margin:0 0 8px 0;font-weight:bold;color:#b91c1c;">⚠️ Terdeteksi Error JavaScript / Kompilasi:</h3>' + 
                '<div><strong>Pesan:</strong> ' + msg + '</div>' +
                '<div><strong>Lokasi:</strong> ' + url + ':' + lineNo + ':' + columnNo + '</div>' +
                (error && error.stack ? '<pre style="margin-top:8px;font-size:11px;background:#fef2f2;padding:8px;border-radius:6px;overflow:auto;">' + error.stack + '</pre>' : '');
            return false;
        };
    </script>

    <!-- React 18 & Babel UMD with crossorigin -->
    <script crossorigin src="https://unpkg.com/react@18/umd/react.development.js"></script>
    <script crossorigin src="https://unpkg.com/react-dom@18/umd/react-dom.development.js"></script>
    <script crossorigin src="https://unpkg.com/@babel/standalone/babel.min.js"></script>
    @include('partials.animations')
</head>
<body class="bg-slate-50 font-sans antialiased text-slate-800 min-h-screen">
    <div id="root"></div>

    <script>
        window.__APP_ROUTES__ = {
            home: {!! json_encode(route('home')) !!},
            teacherDashboard: {!! json_encode(route('guru.dashboard')) !!},
            teacherPortal: {!! json_encode(route('guru.portal')) !!},
            teacherSchedule: {!! json_encode(route('guru.schedule')) !!},
            teacherHomeroom: {!! json_encode(route('guru.homeroom')) !!},
            teacherProfile: {!! json_encode(route('guru.profil')) !!},
            logout: {!! json_encode(route('logout')) !!}
        };

        window.__AUTH_TEACHER__ = {
            name: {!! json_encode(Auth::check() ? Auth::user()->name : 'Bpk. Hendra Gunawan') !!},
            username: {!! json_encode(Auth::check() ? (Auth::user()->username ?? 'hendra_gunawan') : 'hendra_gunawan') !!},
            email: {!! json_encode(Auth::check() ? Auth::user()->email : 'hendra.gunawan@smkmuh1-skh.sch.id') !!}
        };
    </script>

    @verbatim
    <script type="text/babel">
const { useState, useRef, useEffect, useMemo } = React;

const MotionCard = window.MotionCard || (({ children, className = '', ...props }) => (
  <div className={className} {...props}>{children}</div>
));

const AnimatedHeading = window.AnimatedHeading || (({ text = '', as = 'h2', className = '', ...props }) => {
  const Comp = as;
  return <Comp className={className} {...props}>{text}</Comp>;
});

// =========================================================
// RAW INLINE SVG ICONS (Zero External Icon Dependencies)
// =========================================================
const Icons = {
  ArrowLeft: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2.5}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
    </svg>
  ),
  Home: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
    </svg>
  ),
  User: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
    </svg>
  ),
  Users: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
    </svg>
  ),
  BookOpen: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
    </svg>
  ),
  Calendar: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
    </svg>
  ),
  Clock: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
    </svg>
  ),
  Layers: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
    </svg>
  ),
  GraduationCap: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
      <path strokeLinecap="round" strokeLinejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
    </svg>
  ),
  Bell: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
    </svg>
  ),
  ChevronDown: ({ className = "w-3.5 h-3.5" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M19 9l-7 7-7-7" />
    </svg>
  ),
  Monitor: ({ className = "w-3.5 h-3.5" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
    </svg>
  ),
  Info: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
    </svg>
  ),
  Megaphone: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
    </svg>
  ),
  Check: ({ className = "w-3.5 h-3.5" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2.5}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M5 13l4 4L19 7" />
    </svg>
  )
};

// DATA JADWAL MENGAJAR BERDASARKAN SEMESTER
const SCHEDULE_DATABASE = {
  "ganjil_2025_2026": [
    { id: 1, day: "Senin", time: "07.00 - 08.30", subject: "Pemrograman Web Dasar", class: "XI PPLG 1", room: "Lab Komputer 2", status: "Aktif", dateFormatted: "Senin, 14 Juli 2025" },
    { id: 2, day: "Senin", time: "10.00 - 11.30", subject: "Dasar UI/UX", class: "XI PPLG 2", room: "Lab Komputer 1", status: "Aktif", dateFormatted: "Senin, 14 Juli 2025" },
    { id: 3, day: "Selasa", time: "08.00 - 09.30", subject: "Pemrograman Web Dasar", class: "X PPLG 1", room: "Lab Komputer 2", status: "Aktif", dateFormatted: "Selasa, 15 Juli 2025" },
    { id: 4, day: "Rabu", time: "09.45 - 11.15", subject: "Kelas Wali", class: "XI PPLG 1", room: "Ruang Kelas XI PPLG 1", status: "Aktif", dateFormatted: "Rabu, 16 Juli 2025" },
    { id: 5, day: "Kamis", time: "07.00 - 08.30", subject: "Basis Data Dasar", class: "X PPLG 2", room: "Lab Komputer 1", status: "Aktif", dateFormatted: "Kamis, 17 Juli 2025" },
    { id: 6, day: "Jumat", time: "08.00 - 09.00", subject: "Bimbingan Tugas", class: "XI PPLG 1", room: "Ruang Multimedia", status: "Aktif", dateFormatted: "Jumat, 18 Juli 2025" }
  ],
  "genap_2025_2026": [
    { id: 101, day: "Senin", time: "07.30 - 09.00", subject: "Pemrograman Web Lanjut", class: "XI PPLG 1", room: "Lab Komputer 2", status: "Aktif", dateFormatted: "Senin, 5 Januari 2026" },
    { id: 102, day: "Senin", time: "10.15 - 11.45", subject: "Framework Laravel", class: "XII PPLG 1", room: "Lab Komputer 3", status: "Aktif", dateFormatted: "Senin, 5 Januari 2026" },
    { id: 103, day: "Selasa", time: "08.00 - 09.30", subject: "Pemrograman Web Lanjut", class: "XI PPLG 2", room: "Lab Komputer 2", status: "Aktif", dateFormatted: "Selasa, 6 Januari 2026" },
    { id: 104, day: "Rabu", time: "09.45 - 11.15", subject: "Kelas Wali", class: "XI PPLG 1", room: "Ruang Kelas XI PPLG 1", status: "Aktif", dateFormatted: "Rabu, 7 Januari 2026" },
    { id: 105, day: "Kamis", time: "08.00 - 09.30", subject: "Proyek Kolaborasi Tim", class: "XI PPLG 1", room: "Lab Multimedia", status: "Aktif", dateFormatted: "Kamis, 8 Januari 2026" },
    { id: 106, day: "Jumat", time: "08.00 - 09.30", subject: "Persiapan Uji Kompetensi", class: "XII PPLG 1", room: "Lab Komputer 1", status: "Aktif", dateFormatted: "Jumat, 9 Januari 2026" }
  ],
  "ganjil_2026_2027": [
    { id: 201, day: "Senin", time: "07.00 - 08.30", subject: "Pemrograman Web Dasar", class: "XI PPLG 1", room: "Lab Komputer 2", status: "Aktif", dateFormatted: "Senin, 13 Juli 2026" },
    { id: 202, day: "Senin", time: "10.00 - 11.30", subject: "Dasar UI/UX", class: "XI PPLG 2", room: "Lab Komputer 1", status: "Aktif", dateFormatted: "Senin, 13 Juli 2026" },
    { id: 203, day: "Selasa", time: "08.00 - 09.30", subject: "Pemrograman Web Dasar", class: "X PPLG 1", room: "Lab Komputer 2", status: "Aktif", dateFormatted: "Selasa, 14 Juli 2026" },
    { id: 204, day: "Rabu", time: "09.45 - 11.15", subject: "Kelas Wali", class: "XI PPLG 1", room: "Ruang Kelas XI PPLG 1", status: "Aktif", dateFormatted: "Rabu, 15 Juli 2026" },
    { id: 205, day: "Kamis", time: "07.00 - 08.30", subject: "Basis Data & SQL", class: "X PPLG 2", room: "Lab Komputer 1", status: "Aktif", dateFormatted: "Kamis, 16 Juli 2026" },
    { id: 206, day: "Jumat", time: "08.00 - 09.00", subject: "Bimbingan Portofolio", class: "XI PPLG 1", room: "Ruang Multimedia", status: "Aktif", dateFormatted: "Jumat, 17 Juli 2026" }
  ]
};

const DAYS_LIST = ["Senin", "Selasa", "Rabu", "Kamis", "Jumat"];

function TeacherScheduleApp() {
  const teacher = window.__AUTH_TEACHER__ || {};
  const routes = window.__APP_ROUTES__ || {};

  const [selectedSemester, setSelectedSemester] = useState("ganjil_2025_2026");
  const [selectedDay, setSelectedDay] = useState("Senin"); // Default ke 'Senin' atau null/'Semua'
  const [userDropdownOpen, setUserDropdownOpen] = useState(false);
  const dropdownRef = useRef(null);

  useEffect(() => {
    const handleClickOutside = (e) => {
      if (dropdownRef.current && !dropdownRef.current.contains(e.target)) {
        setUserDropdownOpen(false);
      }
    };
    document.addEventListener('mousedown', handleClickOutside);
    return () => document.removeEventListener('mousedown', handleClickOutside);
  }, []);

  const getInitials = (fullName) => {
    if (!fullName) return 'HG';
    const clean = fullName.replace(/^(Bpk\.|Ibu\.|Dr\.|Drs\.|Ir\.)\s*/i, '').trim();
    const parts = clean.split(/\s+/);
    if (parts.length >= 2) {
      return (parts[0][0] + parts[1][0]).toUpperCase();
    }
    return clean.substring(0, 2).toUpperCase() || 'HG';
  };

  // Seluruh jadwal untuk semester terpilih
  const currentSemesterSchedules = useMemo(() => {
    return SCHEDULE_DATABASE[selectedSemester] || [];
  }, [selectedSemester]);

  // Jadwal yang difilter untuk tabel (jika 'Semua', tampilkan semua jadwal)
  const filteredTableSchedules = useMemo(() => {
    if (!selectedDay || selectedDay === "Semua") {
      return currentSemesterSchedules;
    }
    return currentSemesterSchedules.filter(item => item.day.toLowerCase() === selectedDay.toLowerCase());
  }, [currentSemesterSchedules, selectedDay]);

  // Agenda hari yang dipilih untuk kartu "Agenda Hari Ini"
  const agendaDayName = selectedDay && selectedDay !== "Semua" ? selectedDay : "Senin";
  const agendaSchedules = useMemo(() => {
    return currentSemesterSchedules.filter(item => item.day.toLowerCase() === agendaDayName.toLowerCase());
  }, [currentSemesterSchedules, agendaDayName]);

  const agendaDateFormatted = agendaSchedules.length > 0 
    ? agendaSchedules[0].dateFormatted 
    : `${agendaDayName}, Pekan Pembelajaran`;

  return (
    <div className="min-h-screen bg-slate-50 p-4 sm:p-6 md:p-8 font-sans flex flex-col justify-between">
      
      {/* Container Induk Flex 2 Kolom Sejajar Horizontal di Desktop (>= 1024px) */}
      <div className="max-w-7xl mx-auto w-full flex flex-col lg:flex-row gap-6 items-start flex-1">

        {/* ========================================================= */}
        {/* 2. SIDEBAR KIRI (Identik 100% dengan Halaman Profil Guru) */}
        {/* ========================================================= */}
        <aside className="w-full lg:w-64 shrink-0 bg-white rounded-3xl border border-slate-200 p-5 flex flex-col gap-5 shadow-sm lg:sticky lg:top-6 lg:h-[calc(100vh-3rem)] lg:overflow-y-auto">
          
          {/* Tombol atas solid biru: Kembali ke Beranda */}
          <a
            href={routes.home || '/'}
            className="w-full bg-blue-600 hover:bg-blue-700 text-white rounded-xl py-2.5 px-4 flex items-center justify-center gap-2 text-sm font-semibold transition shadow-sm shadow-blue-500/20 cursor-pointer"
          >
            <Icons.ArrowLeft className="w-4 h-4 text-white" />
            <span>Kembali ke Beranda</span>
          </a>

          {/* Navigasi Menu Utama */}
          <div className="flex flex-col gap-2">
            <span className="text-[11px] font-bold uppercase tracking-wider text-slate-400 px-3">
              MENU UTAMA
            </span>
            <nav className="flex flex-col gap-1 text-sm font-medium">
              {/* 1. Profil */}
              <a
                href={routes.teacherProfile || '/guru/profil'}
                className="w-full text-left text-slate-600 hover:bg-slate-50 hover:text-slate-900 rounded-xl px-4 py-2.5 flex items-center gap-3 transition-colors cursor-pointer"
              >
                <Icons.User className="w-4 h-4 text-slate-400" />
                <span>Profil</span>
              </a>

              {/* 2. Dashboard */}
              <a
                href={routes.teacherDashboard || '/guru/dashboard'}
                className="w-full text-left text-slate-600 hover:bg-slate-50 hover:text-slate-900 rounded-xl px-4 py-2.5 flex items-center gap-3 transition-colors cursor-pointer"
              >
                <Icons.Home className="w-4 h-4 text-slate-400" />
                <span>Dashboard</span>
              </a>

              {/* 4. Kelas Wali */}
              <a
                href={routes.teacherHomeroom || '/guru/kelas-wali'}
                className="w-full text-left text-slate-600 hover:bg-slate-50 hover:text-slate-900 rounded-xl px-4 py-2.5 flex items-center gap-3 transition-colors cursor-pointer"
              >
                <Icons.BookOpen className="w-4 h-4 text-slate-400" />
                <span>Kelas Wali</span>
              </a>

              {/* 5. Jadwal Mengajar (AKTIF) */}
              <a
                href={routes.teacherSchedule || '/guru/jadwal-mengajar'}
                className="w-full text-left bg-blue-50 text-blue-600 font-semibold rounded-xl px-4 py-2.5 flex items-center gap-3 border-l-4 border-blue-600 shadow-2xs transition-colors cursor-pointer"
              >
                <Icons.Calendar className="w-4 h-4 text-blue-600" />
                <span>Jadwal Mengajar</span>
              </a>
            </nav>
          </div>

        </aside>

        {/* ========================================================= */}
        {/* KONTEN UTAMA                                              */}
        {/* ========================================================= */}
        <main className="flex-1 flex flex-col gap-6 w-full min-w-0">

          {/* ======================================================= */}
          {/* 3. HERO BANNER ATAS                                     */}
          {/* ======================================================= */}
          <div className="bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 text-white rounded-3xl px-7 py-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 shadow-sm relative overflow-hidden">
            <div className="absolute -top-16 -right-16 w-48 h-48 rounded-full bg-white/10 pointer-events-none"></div>
            <div className="absolute -bottom-16 right-48 w-40 h-40 rounded-full bg-white/5 pointer-events-none"></div>

            <div className="z-10">
              <span className="bg-white/15 border border-white/25 text-xs font-medium px-3 py-1 rounded-full inline-block mb-2">
                E-Learning SMK Mutuharjo
              </span>
              <AnimatedHeading
                as="h1"
                text="Jadwal Mengajar"
                className="text-2xl font-bold tracking-tight text-white block"
              />
              <p className="text-sm text-blue-100 mt-1">
                Lihat jadwal mengajar dan kelas yang Anda ampu di E-Learning SMK Mutuharjo
              </p>
            </div>

            <div className="flex items-center gap-3 z-10 self-end md:self-auto">
              {/* Notifikasi Lonceng */}
              <button
                type="button"
                title="Notifikasi"
                className="bg-white/15 hover:bg-white/25 p-2.5 rounded-full relative transition cursor-pointer"
              >
                <Icons.Bell className="w-4 h-4 text-white" />
                <span className="absolute -top-1 -right-1 bg-rose-500 text-white text-[10px] font-bold w-4 h-4 rounded-full flex items-center justify-center border-2 border-indigo-600 shadow-xs">
                  3
                </span>
              </button>

              {/* Pill Mini Profil */}
              <div className="relative" ref={dropdownRef}>
                <button
                  type="button"
                  onClick={() => setUserDropdownOpen(!userDropdownOpen)}
                  className="flex items-center gap-2 bg-white/10 hover:bg-white/20 border border-white/20 py-1.5 px-3 rounded-2xl cursor-pointer transition text-white"
                >
                  <div className="w-7 h-7 rounded-full bg-white text-blue-700 font-extrabold text-xs flex items-center justify-center shadow-xs">
                    {getInitials(teacher.name)}
                  </div>
                  <span className="text-xs font-bold hidden sm:inline">{teacher.name || 'Bpk. Hendra Gunawan'}</span>
                  <Icons.ChevronDown className={`w-3.5 h-3.5 text-white/80 transition-transform ${userDropdownOpen ? 'rotate-180' : ''}`} />
                </button>

                {userDropdownOpen && (
                  <div className="absolute right-0 top-full mt-2 w-56 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-50 text-slate-800 animate-in fade-in duration-150">
                    <div className="px-4 py-2 border-b border-slate-100">
                      <p className="text-xs font-bold text-slate-900 truncate">{teacher.name || 'Bpk. Hendra Gunawan'}</p>
                      <p className="text-[10px] text-slate-400 font-mono">@{teacher.username || 'hendra_gunawan'}</p>
                    </div>
                    <a
                      href={routes.teacherProfile || '/guru/profil'}
                      className="flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-slate-700 hover:text-blue-600 hover:bg-blue-50/50"
                    >
                      <Icons.User className="w-4 h-4 text-slate-400" />
                      <span>Profil Saya</span>
                    </a>
                    <a
                      href={routes.teacherDashboard || '/guru/dashboard'}
                      className="flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-slate-700 hover:text-blue-600 hover:bg-blue-50/50"
                    >
                      <Icons.Home className="w-4 h-4 text-slate-400" />
                      <span>Dashboard Guru</span>
                    </a>
                  </div>
                )}
              </div>
            </div>
          </div>

          {/* ======================================================= */}
          {/* 4. TIGA KARTU STATISTIK                                 */}
          {/* ======================================================= */}
          <div className="grid grid-cols-1 md:grid-cols-3 gap-5">
            
            {/* Kartu 1: Total Jadwal Minggu Ini */}
            <MotionCard delay={0.05} hoverable={false} className="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex items-center gap-4">
              <div className="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                <Icons.Calendar className="w-6 h-6 text-blue-600" />
              </div>
              <div className="flex flex-col">
                <span className="text-xs text-slate-500 font-medium">Total Jadwal Minggu Ini</span>
                <span className="text-xl font-bold text-slate-900 mt-0.5">6 Jadwal</span>
              </div>
            </MotionCard>

            {/* Kartu 2: Total Kelas Diampu */}
            <MotionCard delay={0.08} hoverable={false} className="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex items-center gap-4">
              <div className="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                <Icons.Layers className="w-6 h-6 text-blue-600" />
              </div>
              <div className="flex flex-col">
                <span className="text-xs text-slate-500 font-medium">Total Kelas Diampu</span>
                <span className="text-xl font-bold text-slate-900 mt-0.5">3 Kelas</span>
              </div>
            </MotionCard>

            {/* Kartu 3: Total Jam Mengajar */}
            <MotionCard delay={0.11} hoverable={false} className="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex items-center gap-4">
              <div className="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                <Icons.Clock className="w-6 h-6 text-blue-600" />
              </div>
              <div className="flex flex-col">
                <span className="text-xs text-slate-500 font-medium">Total Jam Mengajar</span>
                <span className="text-xl font-bold text-slate-900 mt-0.5">7 Jam 30 Menit</span>
              </div>
            </MotionCard>

          </div>

          {/* ======================================================= */}
          {/* 5. BARIS FILTER HARI & SEMESTER                        */}
          {/* ======================================================= */}
          <MotionCard delay={0.14} hoverable={false} className="bg-white rounded-2xl border border-slate-200 px-5 py-3.5 shadow-sm flex flex-col xl:flex-row justify-between items-start xl:items-center gap-4">
            
            {/* Sisi Kiri: Pilih Hari */}
            <div className="flex flex-wrap items-center gap-2.5">
              <div className="flex items-center gap-2 mr-1">
                <Icons.Calendar className="w-4 h-4 text-blue-600" />
                <span className="text-sm font-semibold text-slate-800">Pilih Hari</span>
              </div>

              {/* Tombol 'Semua' */}
              <button
                type="button"
                onClick={() => setSelectedDay("Semua")}
                className={`px-3.5 py-1.5 rounded-full text-xs font-semibold transition cursor-pointer ${
                  selectedDay === "Semua"
                    ? 'bg-blue-600 text-white shadow-sm'
                    : 'bg-slate-50 hover:bg-blue-50 text-slate-600 border border-slate-200/70'
                }`}
              >
                Semua
              </button>

              {/* Daftar Tombol Hari */}
              {DAYS_LIST.map((day) => {
                const isActive = selectedDay === day;
                return (
                  <button
                    key={day}
                    type="button"
                    onClick={() => setSelectedDay(day)}
                    className={`px-3.5 py-1.5 rounded-full text-xs font-semibold transition cursor-pointer ${
                      isActive
                        ? 'bg-blue-600 text-white shadow-sm'
                        : 'bg-slate-50 hover:bg-blue-50 text-slate-600 border border-slate-200/70'
                    }`}
                  >
                    {day}
                  </button>
                );
              })}
            </div>

            {/* Sisi Kanan: Semester / Tahun Ajaran */}
            <div className="w-full xl:w-auto xl:border-l xl:border-slate-200 xl:pl-5 flex flex-wrap items-center gap-3">
              <div className="flex items-center gap-1.5">
                <Icons.GraduationCap className="w-4 h-4 text-blue-600" />
                <span className="text-xs font-semibold text-slate-600">Semester / Tahun Ajaran</span>
              </div>
              <select
                value={selectedSemester}
                onChange={(e) => setSelectedSemester(e.target.value)}
                className="bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2 text-xs font-semibold text-slate-800 outline-none focus:border-blue-600 cursor-pointer"
              >
                <option value="ganjil_2025_2026">Semester Ganjil 2025/2026</option>
                <option value="genap_2025_2026">Semester Genap 2025/2026</option>
                <option value="ganjil_2026_2027">Semester Ganjil 2026/2027</option>
              </select>
            </div>

          </MotionCard>

          {/* ======================================================= */}
          {/* 6. TABEL "JADWAL MENGAJAR MINGGU INI"                  */}
          {/* ======================================================= */}
          <MotionCard delay={0.17} hoverable={false} className="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col">
            <div className="flex items-center justify-between mb-4">
              <div className="flex items-center gap-2">
                <Icons.Calendar className="w-4 h-4 text-blue-600" />
                <span className="text-base font-bold text-slate-900">Jadwal Mengajar Minggu Ini</span>
              </div>
              {selectedDay && selectedDay !== "Semua" && (
                <span className="text-xs font-medium text-slate-500 bg-slate-100 px-2.5 py-1 rounded-lg">
                  Menampilkan hari: <strong className="text-slate-800">{selectedDay}</strong>
                </span>
              )}
            </div>

            <div className="overflow-x-auto">
              <table className="w-full text-left border-collapse">
                <thead>
                  <tr className="bg-blue-50/70 text-slate-700 text-xs font-bold rounded-xl">
                    <th className="py-3 px-4 rounded-l-xl">Hari</th>
                    <th className="py-3 px-4">Waktu</th>
                    <th className="py-3 px-4">Mata Pelajaran</th>
                    <th className="py-3 px-4">Kelas</th>
                    <th className="py-3 px-4">Ruang</th>
                    <th className="py-3 px-4 rounded-r-xl">Status</th>
                  </tr>
                </thead>
                <tbody className="divide-y divide-slate-100 text-sm">
                  {filteredTableSchedules.length > 0 ? (
                    filteredTableSchedules.map((row) => (
                      <tr key={row.id} className="hover:bg-slate-50/70 transition-colors">
                        <td className="py-3.5 px-4 font-semibold text-slate-900">
                          <div className="flex items-center gap-2">
                            <Icons.Calendar className="w-3.5 h-3.5 text-blue-500 shrink-0" />
                            <span>{row.day}</span>
                          </div>
                        </td>
                        <td className="py-3.5 px-4 text-slate-600">
                          <div className="flex items-center gap-1.5">
                            <Icons.Clock className="w-3.5 h-3.5 text-slate-400 shrink-0" />
                            <span>{row.time}</span>
                          </div>
                        </td>
                        <td className="py-3.5 px-4 font-semibold text-slate-800">
                          {row.subject}
                        </td>
                        <td className="py-3.5 px-4">
                          <span className="bg-blue-50 text-blue-600 px-2.5 py-1 rounded-lg text-xs font-semibold inline-block">
                            {row.class}
                          </span>
                        </td>
                        <td className="py-3.5 px-4 text-slate-600">
                          {row.room}
                        </td>
                        <td className="py-3.5 px-4">
                          <span className="bg-emerald-50 text-emerald-600 px-2.5 py-1 rounded-full text-xs font-semibold inline-flex items-center gap-1">
                            ✓ {row.status}
                          </span>
                        </td>
                      </tr>
                    ))
                  ) : (
                    <tr>
                      <td colSpan="6" className="py-8 text-center text-slate-400 text-xs italic">
                        Tidak ada jadwal mengajar pada hari {selectedDay} untuk semester yang dipilih.
                      </td>
                    </tr>
                  )}
                </tbody>
              </table>
            </div>
          </MotionCard>

          {/* ======================================================= */}
          {/* 7. BARIS BAWAH: AGENDA HARI INI & KETERANGAN           */}
          {/* ======================================================= */}
          <div className="grid grid-cols-1 lg:grid-cols-12 gap-5">
            
            {/* Kolom Kiri (7 Kolom): Kartu "Agenda Hari Ini" */}
            <MotionCard delay={0.2} hoverable={false} className="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col justify-between">
              <div>
                <div className="flex items-center justify-between pb-3 border-b border-slate-100">
                  <div className="flex items-center gap-2">
                    <Icons.Calendar className="w-4 h-4 text-blue-600" />
                    <span className="text-base font-bold text-slate-900">Agenda Hari Ini</span>
                  </div>
                  <div className="bg-blue-50/70 border border-blue-100 text-blue-700 text-xs font-semibold px-3 py-1.5 rounded-xl flex items-center gap-1.5">
                    <Icons.Calendar className="w-3.5 h-3.5 text-blue-600" />
                    <span>{agendaDateFormatted}</span>
                  </div>
                </div>

                <div className="space-y-3 mt-4">
                  {agendaSchedules.length > 0 ? (
                    agendaSchedules.map((item) => (
                      <div
                        key={item.id}
                        className="bg-slate-50/70 border border-slate-200/80 border-l-4 border-l-blue-600 rounded-xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4"
                      >
                        <div className="flex items-center gap-2 text-slate-900 font-bold whitespace-nowrap">
                          <Icons.Clock className="w-4 h-4 text-blue-600 shrink-0" />
                          <span>{item.time}</span>
                        </div>

                        <div className="flex flex-col sm:text-right">
                          <span className="font-bold text-slate-900 text-sm">{item.subject}</span>
                          <div className="flex items-center sm:justify-end gap-3 text-xs text-slate-500 mt-1">
                            <span className="flex items-center gap-1">
                              <Icons.User className="w-3.5 h-3.5 text-slate-400" />
                              {item.class}
                            </span>
                            <span className="text-slate-300">•</span>
                            <span className="flex items-center gap-1">
                              <Icons.Monitor className="w-3.5 h-3.5 text-slate-400" />
                              {item.room}
                            </span>
                          </div>
                        </div>
                      </div>
                    ))
                  ) : (
                    <div className="py-8 text-center text-slate-400 text-xs italic bg-slate-50/50 rounded-xl border border-dashed border-slate-200">
                      Tidak ada jadwal mengajar pada hari {agendaDayName}.
                    </div>
                  )}
                </div>
              </div>
            </MotionCard>

            {/* Kolom Kanan (5 Kolom): Kartu "Keterangan" */}
            <MotionCard delay={0.23} hoverable={false} className="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col justify-between">
              <div>
                <div className="flex items-center gap-2 mb-4">
                  <Icons.Info className="w-4 h-4 text-blue-600" />
                  <span className="text-base font-bold text-slate-900">Keterangan</span>
                </div>

                <div className="space-y-3 text-xs">
                  <div className="flex items-center gap-3">
                    <span className="bg-emerald-50 text-emerald-600 px-2.5 py-1 rounded-full font-semibold shrink-0">
                      ✓ Aktif
                    </span>
                    <span className="text-slate-600">Jadwal berjalan sesuai rencana.</span>
                  </div>

                  <div className="flex items-center gap-3">
                    <span className="bg-amber-50 text-amber-600 px-2.5 py-1 rounded-full font-semibold shrink-0">
                      🕒 Menunggu
                    </span>
                    <span className="text-slate-600">Jadwal belum dimulai.</span>
                  </div>

                  <div className="flex items-center gap-3">
                    <span className="bg-rose-50 text-rose-600 px-2.5 py-1 rounded-full font-semibold shrink-0">
                      ✕ Dibatalkan
                    </span>
                    <span className="text-slate-600">Jadwal dibatalkan / tidak dilaksanakan.</span>
                  </div>
                </div>

                {/* Kotak Catatan Biru Lembut */}
                <div className="bg-blue-50/70 border border-blue-100 rounded-xl p-3.5 mt-5 flex items-start gap-3">
                  <div className="text-blue-600 shrink-0 mt-0.5">
                    <Icons.Megaphone className="w-4 h-4 text-blue-600" />
                  </div>
                  <p className="text-xs text-slate-700 leading-relaxed">
                    Pastikan hadir 10 menit sebelum kelas dimulai dan siapkan materi pembelajaran dengan baik.
                  </p>
                </div>
              </div>
            </MotionCard>

          </div>

          {/* Footer */}
          <footer className="text-center text-xs text-slate-400 py-4">
            © 2026 E-Learning SMK Mutuharjo • SMK Muhammadiyah 1 Sukoharjo
          </footer>

        </main>

      </div>

    </div>
  );
}

try {
  const rootElement = document.getElementById('root');
  if (rootElement) {
    const root = ReactDOM.createRoot(rootElement);
    root.render(<TeacherScheduleApp />);
  }
} catch (err) {
  console.error("Gagal me-render TeacherScheduleApp:", err);
  var errDiv = document.getElementById('debug-error-box');
  if (!errDiv) {
    errDiv = document.createElement('div');
    errDiv.id = 'debug-error-box';
    errDiv.style.cssText = 'position:fixed;top:10px;left:10px;right:10px;z-index:999999;background:#fee2e2;border:2px solid #ef4444;color:#991b1b;padding:16px;border-radius:12px;font-family:monospace;font-size:13px;white-space:pre-wrap;';
    document.body.prepend(errDiv);
  }
  errDiv.innerHTML = '<h3 style="margin:0 0 8px 0;font-weight:bold;">⚠️ Gagal Render React:</h3><div>' + err.message + '</div><pre style="margin-top:8px;font-size:11px;">' + err.stack + '</pre>';
}
    </script>
    @endverbatim
</body>
</html>
