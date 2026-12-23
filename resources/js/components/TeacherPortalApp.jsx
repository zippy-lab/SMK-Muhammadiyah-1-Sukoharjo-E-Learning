import React, { useState } from 'react';

// =========================================================
// RAW INLINE SVG COMPONENTS (Zero External Dependencies)
// =========================================================
const Icons = {
  GraduationCap: ({ className = "w-6 h-6 text-white" }) => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
      <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
      <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
    </svg>
  ),
  Bell: ({ className = "w-5 h-5 text-slate-600" }) => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
      <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
      <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
    </svg>
  ),
  Home: ({ className = "w-4 h-4 text-slate-400" }) => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
      <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
      <polyline points="9 22 9 12 15 12 15 22"></polyline>
    </svg>
  ),
  BookOpen: ({ className = "w-4 h-4 text-blue-600" }) => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
      <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
      <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
    </svg>
  ),
  Calendar: ({ className = "w-4 h-4 text-slate-400" }) => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
      <rect width="18" height="18" x="3" y="4" rx="2" ry="2"></rect>
      <line x1="16" x2="16" y1="2" y2="6"></line>
      <line x1="8" x2="8" y1="2" y2="6"></line>
      <line x1="3" x2="21" y1="10" y2="10"></line>
    </svg>
  ),
  Settings: ({ className = "w-4 h-4 text-slate-400" }) => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
      <circle cx="12" cy="12" r="3"></circle>
      <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
    </svg>
  ),
  Search: ({ className = "w-4 h-4 text-slate-400" }) => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
      <circle cx="11" cy="11" r="8"></circle>
      <line x1="21" x2="16.65" y1="21" y2="16.65"></line>
    </svg>
  ),
  ArrowLeft: ({ className = "w-3.5 h-3.5 text-slate-500" }) => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
      <line x1="19" x2="5" y1="12" y2="12"></line>
      <polyline points="12 19 5 12 12 5"></polyline>
    </svg>
  ),
  ArrowRight: ({ className = "w-4 h-4" }) => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
      <line x1="5" x2="19" y1="12" y2="12"></line>
      <polyline points="12 5 19 12 12 19"></polyline>
    </svg>
  ),
  Plus: ({ className = "w-4 h-4" }) => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="3" strokeLinecap="round" strokeLinejoin="round" className={className}>
      <line x1="12" x2="12" y1="5" y2="19"></line>
      <line x1="5" x2="19" y1="12" y2="12"></line>
    </svg>
  ),
  Users: ({ className = "w-4 h-4 text-blue-500" }) => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
      <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
      <circle cx="9" cy="7" r="4"></circle>
      <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
      <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
    </svg>
  ),
  Clock: ({ className = "w-4 h-4 text-emerald-500" }) => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
      <circle cx="12" cy="12" r="10"></circle>
      <polyline points="12 6 12 12 16 14"></polyline>
    </svg>
  ),
  MapPin: ({ className = "w-4 h-4 text-purple-500" }) => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
      <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"></path>
      <circle cx="12" cy="10" r="3"></circle>
    </svg>
  ),
  FileText: ({ className = "w-4 h-4 text-amber-500" }) => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
      <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"></path>
      <path d="M14 2v4a2 2 0 0 0 2 2h4"></path>
      <path d="M10 9H8"></path>
      <path d="M16 13H8"></path>
      <path d="M16 17H8"></path>
    </svg>
  ),
  TrendingUp: ({ className = "w-5 h-5 text-emerald-600" }) => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
      <polyline points="22 7 13.5 15.5 8.5 10.5 2 17"></polyline>
      <polyline points="16 7 22 7 22 13"></polyline>
    </svg>
  ),
  CheckCircle2: ({ className = "w-4 h-4 text-emerald-600" }) => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
      <circle cx="12" cy="12" r="10"></circle>
      <path d="m9 12 2 2 4-4"></path>
    </svg>
  ),
  Video: ({ className = "w-3.5 h-3.5" }) => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
      <path d="m22 8-6 4 6 4V8Z"></path>
      <rect width="14" height="12" x="2" y="6" rx="2" ry="2"></rect>
    </svg>
  ),
  Link: ({ className = "w-3.5 h-3.5" }) => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
      <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path>
      <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path>
    </svg>
  ),
  Eye: ({ className = "w-3.5 h-3.5" }) => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
      <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path>
      <circle cx="12" cy="12" r="3"></circle>
    </svg>
  ),
  Edit3: ({ className = "w-3.5 h-3.5" }) => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
      <path d="M12 20h9"></path>
      <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"></path>
    </svg>
  ),
  Trash2: ({ className = "w-3.5 h-3.5" }) => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
      <path d="M3 6h18"></path>
      <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"></path>
      <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"></path>
      <line x1="10" x2="10" y1="11" y2="17"></line>
      <line x1="14" x2="14" y1="11" y2="17"></line>
    </svg>
  ),
  Sparkles: ({ className = "w-3.5 h-3.5 text-amber-300" }) => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
      <path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"></path>
    </svg>
  ),
  HelpCircle: ({ className = "w-4 h-4 text-slate-600" }) => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
      <circle cx="12" cy="12" r="10"></circle>
      <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
      <path d="M12 17h.01"></path>
    </svg>
  ),
  ChevronRight: ({ className = "w-4 h-4 text-slate-400" }) => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
      <polyline points="9 18 15 12 9 6"></polyline>
    </svg>
  ),
  ClipboardList: ({ className = "w-4 h-4 text-slate-400" }) => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
      <rect width="8" height="4" x="8" y="2" rx="1" ry="1"></rect>
      <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path>
      <path d="M12 11h4"></path>
      <path d="M12 16h4"></path>
      <path d="M8 11h.01"></path>
      <path d="M8 16h.01"></path>
    </svg>
  ),
  Award: ({ className = "w-4 h-4 text-slate-400" }) => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
      <circle cx="12" cy="8" r="6"></circle>
      <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"></path>
    </svg>
  ),
  Database: ({ className = "w-4 h-4 text-slate-400" }) => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
      <ellipse cx="12" cy="5" rx="9" ry="3"></ellipse>
      <path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"></path>
      <path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"></path>
    </svg>
  ),
  Info: ({ className = "w-4 h-4 text-blue-600" }) => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
      <circle cx="12" cy="12" r="10"></circle>
      <path d="M12 16v-4"></path>
      <path d="M12 8h.01"></path>
    </svg>
  )
};

export default function TeacherPortalApp() {
  const [currentView, setCurrentView] = useState('dashboard');
  const [selectedClass, setSelectedClass] = useState({
    code: 'X RPL 1',
    name: 'Pemrograman Web Dasar',
    major: 'Rekayasa Perangkat Lunak',
    status: 'Aktif Semester Genap'
  });
  const [moduleFilter, setModuleFilter] = useState('all');
  const [searchQuery, setSearchQuery] = useState('');

  const classList = [
    {
      id: 1,
      code: 'X RPL 1',
      name: 'Pemrograman Web Dasar',
      major: 'Rekayasa Perangkat Lunak',
      badge: 'Aktif Semester Genap',
      badgeColor: 'bg-emerald-50 text-emerald-700 border-emerald-200',
      students: 36,
      schedule: 'Senin 07.30 - 10.00',
      room: 'Lab Komputer 02',
      modulesCount: 5,
    },
    {
      id: 2,
      code: 'XI TKJ 2',
      name: 'Administrasi Server Jaringan',
      major: 'Teknik Komputer & Jaringan',
      badge: 'Aktif Semester Genap',
      badgeColor: 'bg-emerald-50 text-emerald-700 border-emerald-200',
      students: 34,
      schedule: 'Selasa 08.00 - 11.30',
      room: 'Lab Cisco & Jaringan',
      modulesCount: 4,
    },
    {
      id: 3,
      code: 'XII RPL 2',
      name: 'Pemrograman Berorientasi Objek',
      major: 'Rekayasa Perangkat Lunak',
      badge: 'Persiapan UKK',
      badgeColor: 'bg-emerald-50 text-emerald-700 border-emerald-200',
      students: 35,
      schedule: 'Rabu 09.30 - 12.00',
      room: 'Lab Software Engin...',
      modulesCount: 8,
    },
    {
      id: 4,
      code: 'X DKV 1',
      name: 'Dasar Desain Grafis & UI',
      major: 'Desain Komunikasi Visual',
      badge: 'Aktif Semester Genap',
      badgeColor: 'bg-emerald-50 text-emerald-700 border-emerald-200',
      students: 36,
      schedule: 'Kamis 07.30 - 10.00',
      room: 'Studio Multimedia',
      modulesCount: 3,
    }
  ];

  const modulesData = [
    {
      id: 1,
      type: 'pdf',
      formatLabel: 'Format: PDF & Slide PPT',
      formatBadgeColor: 'bg-amber-100/70 text-amber-900 border-amber-200',
      uploadDate: '12 Jan 2025',
      author: 'Bpk. Hendra Gunawan',
      title: 'Bab 1: Pengenalan HTML5 & Struktur Semantik Dokumen Web',
      description: 'Pengantar dasar HTML5, struktur dasar dokumen, tag semantik (header, nav, main, footer), dan hierarki elemen web untuk standar industri pengembang website modern.',
      attachment: 'Modul_01_HTML5_Dasar.pdf (4.2 MB)',
      statsText: '36/36 Siswa mengunduh (100%)'
    },
    {
      id: 2,
      type: 'video',
      formatLabel: 'Format: Video & Panduan Lab',
      formatBadgeColor: 'bg-purple-100/70 text-purple-900 border-purple-200',
      uploadDate: '19 Jan 2025',
      author: 'Bpk. Hendra Gunawan',
      title: 'Bab 2: Desain Web Modern & Tata Letak CSS Flexbox',
      description: 'Penerapan konsep flex-direction, justify-content, align-items, flex-wrap dalam membangun navigation bar dan grid kartu responsif dengan studi kasus riil.',
      attachment: 'Video_Tutorial_Flexbox.mp4 (45 Menit)',
      statsText: '34/36 Siswa selesai menonton (94%)'
    },
    {
      id: 3,
      type: 'link',
      formatLabel: 'Format: Link Repositori & Live Demo',
      formatBadgeColor: 'bg-emerald-100/70 text-emerald-900 border-emerald-200',
      uploadDate: '26 Jan 2025',
      author: 'Bpk. Hendra Gunawan',
      title: 'Bab 3: Responsive Web Design & Latihan Proyek Mini UI',
      description: 'Studi kasus pembuatan landing page profil sekolah SMK dengan media queries mobile-first dan aset grafis siap pakai sesuai spesifikasi industri frontend web.',
      attachment: 'github.com/smk-mutuharjo/mini-project-web',
      statsText: '31/36 Siswa submit tugas (86%)'
    }
  ];

  const filteredModules = modulesData.filter(m => {
    if (moduleFilter === 'pdf') return m.type === 'pdf';
    if (moduleFilter === 'video') return m.type === 'video';
    if (moduleFilter === 'link') return m.type === 'link';
    return true;
  });

  const handleEnterClass = (cls) => {
    setSelectedClass(cls);
    setCurrentView('class_detail');
    window.scrollTo({ top: 0, behavior: 'smooth' });
  };

  const handleBackToDashboard = () => {
    setCurrentView('dashboard');
    window.scrollTo({ top: 0, behavior: 'smooth' });
  };

  return (
    <div className="min-h-screen bg-slate-50 text-slate-800 font-sans antialiased flex flex-col md:flex-row">

      {/* ========================================================= */}
      {/* 1. LEFT SIDEBAR                                           */}
      {/* ========================================================= */}
      <aside className="w-full md:w-72 bg-white border-r border-slate-100 flex flex-col justify-between shrink-0 min-h-screen p-5 md:sticky md:top-0 md:h-screen overflow-y-auto">
        <div className="flex flex-col gap-6">

          {/* Logo Header */}
          <div className="flex items-center gap-3 px-1">
            <img src="/images/logo-smk-mutuharjo.png" alt="Logo SMK Muhammadiyah 1 Sukoharjo" className="w-10 h-10 object-contain shrink-0" />
            <div>
              <h1 className="font-extrabold text-slate-900 text-base tracking-tight leading-tight">SMK Mutuharjo</h1>
              <p className="text-[11px] font-semibold text-blue-600 uppercase tracking-wider">Teacher Portal</p>
            </div>
          </div>

          {/* DYNAMIC SIDEBAR MENU */}
          {currentView === 'dashboard' ? (
            <div className="flex flex-col gap-1.5">
              <span className="text-[10px] font-bold tracking-wider text-slate-400 uppercase px-3 mb-1">
                Navigasi Utama
              </span>

              <button type="button" className="w-full flex items-center gap-3 px-3.5 py-3 rounded-2xl text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition-colors text-sm font-semibold cursor-pointer">
                <Icons.Home className="w-4 h-4 text-slate-400" />
                <span>Beranda</span>
              </button>

              <button type="button" className="w-full flex items-center justify-between px-3.5 py-3 rounded-2xl bg-blue-50 text-blue-700 font-bold text-sm shadow-xs border border-blue-100/60 cursor-pointer">
                <div className="flex items-center gap-3">
                  <Icons.BookOpen className="w-4 h-4 text-blue-600" />
                  <span>Kelas Saya</span>
                </div>
                <span className="w-2 h-2 rounded-full bg-blue-600"></span>
              </button>

              <button type="button" className="w-full flex items-center gap-3 px-3.5 py-3 rounded-2xl text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition-colors text-sm font-semibold cursor-pointer">
                <Icons.Calendar className="w-4 h-4 text-slate-400" />
                <span>Jadwal Mengajar</span>
              </button>

              <button type="button" className="w-full flex items-center gap-3 px-3.5 py-3 rounded-2xl text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition-colors text-sm font-semibold cursor-pointer">
                <Icons.Settings className="w-4 h-4 text-slate-400" />
                <span>Pengaturan</span>
              </button>
            </div>
          ) : (
            /* VIEW 2 SIDEBAR NAVIGATION (CLASS CONTEXT) */
            <div className="flex flex-col gap-4">
              <button
                type="button"
                onClick={handleBackToDashboard}
                className="w-full flex items-center justify-center gap-2 px-3 py-2.5 rounded-2xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold transition-all shadow-2xs hover:border-slate-300 cursor-pointer group"
              >
                <Icons.ArrowLeft className="w-3.5 h-3.5 text-slate-500 group-hover:-translate-x-0.5 transition-transform" />
                <span>Kembali ke Dashboard</span>
              </button>

              <div className="bg-slate-50 border border-slate-100 rounded-2xl p-3.5">
                <div className="flex items-center justify-between mb-1.5">
                  <span className="px-2 py-0.5 text-[10px] font-extrabold bg-blue-50 text-blue-700 rounded-md border border-blue-100">
                    {selectedClass.code}
                  </span>
                  <span className="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md">
                    Aktif Genap
                  </span>
                </div>
                <h3 className="font-extrabold text-xs text-slate-900 leading-tight">
                  {selectedClass.name}
                </h3>
                <p className="text-[10px] text-slate-400 mt-0.5">{selectedClass.major}</p>
              </div>

              <div className="flex flex-col gap-1">
                <button type="button" className="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-2xl bg-blue-600 text-white font-bold text-xs shadow-md shadow-blue-500/20 cursor-pointer">
                  <Icons.BookOpen className="w-4 h-4 text-white" />
                  <span>Modul & Materi</span>
                </button>
                <button type="button" className="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition-colors text-xs font-semibold cursor-pointer">
                  <Icons.ClipboardList className="w-4 h-4 text-slate-400" />
                  <span>Tugas</span>
                </button>
                <button type="button" className="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition-colors text-xs font-semibold cursor-pointer">
                  <Icons.Award className="w-4 h-4 text-slate-400" />
                  <span>Nilai</span>
                </button>
                <button type="button" className="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition-colors text-xs font-semibold cursor-pointer">
                  <Icons.Calendar className="w-4 h-4 text-slate-400" />
                  <span>Absensi</span>
                </button>
                <button type="button" className="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition-colors text-xs font-semibold cursor-pointer">
                  <Icons.Database className="w-4 h-4 text-slate-400" />
                  <span>Bank Soal</span>
                </button>
                <button type="button" className="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition-colors text-xs font-semibold cursor-pointer">
                  <Icons.Settings className="w-4 h-4 text-slate-400" />
                  <span>Pengaturan Kelas</span>
                </button>
              </div>
            </div>
          )}
        </div>

        {/* Sidebar Bottom Cards (Pusat Bantuan & Profil Bpk. Hendra) */}
        <div className="flex flex-col gap-3 mt-6 pt-4 border-t border-slate-100">
          <div className="bg-slate-50 hover:bg-slate-100/80 border border-slate-100 rounded-2xl p-3 flex items-center justify-between transition-colors cursor-pointer">
            <div className="flex items-center gap-2.5">
              <div className="w-8 h-8 rounded-xl bg-white text-slate-600 flex items-center justify-center border border-slate-200/80">
                <Icons.HelpCircle className="w-4 h-4 text-slate-600" />
              </div>
              <div className="text-left">
                <p className="text-xs font-bold text-slate-800 leading-tight">Pusat Bantuan</p>
                <p className="text-[10px] text-slate-400">Panduan & Dukungan IT</p>
              </div>
            </div>
            <Icons.ChevronRight className="w-4 h-4 text-slate-400" />
          </div>
        </div>
      </aside>

      {/* ========================================================= */}
      {/* 2. MAIN CONTENT AREA                                      */}
      {/* ========================================================= */}
      <main className="flex-1 p-4 md:p-8 overflow-y-auto">

        {/* ================= VIEW 1: GLOBAL DASHBOARD ================= */}
        {currentView === 'dashboard' ? (
          <div className="max-w-6xl mx-auto space-y-7">

            {/* Header */}
            <header className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
              <nav className="flex items-center gap-2 text-xs font-medium text-slate-400">
                <span className="text-slate-500">Portal Guru</span>
                <span className="text-slate-300">/</span>
                <span className="font-bold text-blue-600">Daftar Kelas</span>
              </nav>

              <div className="flex items-center gap-3">
                <div className="relative w-64 md:w-72">
                  <div className="absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none">
                    <Icons.Search className="w-4 h-4 text-slate-400" />
                  </div>
                  <input
                    type="text"
                    value={searchQuery}
                    onChange={(e) => setSearchQuery(e.target.value)}
                    placeholder="Cari kelas, siswa, materi..."
                    className="w-full pl-10 pr-4 py-2 bg-white border border-slate-200 rounded-full text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition-all shadow-2xs"
                  />
                </div>

                {/* Notification Bell (Exact requested inline SVG) */}
                <button className="relative p-2 bg-white rounded-full border border-slate-200 hover:bg-slate-50 flex items-center justify-center cursor-pointer shadow-2xs" title="Notifikasi">
                  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className="w-5 h-5 text-slate-600">
                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                    <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                  </svg>
                  <span className="absolute top-0 right-0 h-2.5 w-2.5 bg-red-500 rounded-full border-2 border-white"></span>
                </button>

                <div className="flex items-center gap-2 pl-2 border-l border-slate-200">
                  <div className="w-9 h-9 rounded-full bg-blue-600 text-white font-bold text-xs flex items-center justify-center shadow-xs">
                    HG
                  </div>
                  <div className="hidden lg:block text-left">
                    <p className="text-xs font-bold text-slate-800 leading-tight">Hendra Gunawan</p>
                    <p className="text-[10px] text-slate-400">Guru Pengampu</p>
                  </div>
                </div>
              </div>
            </header>

            {/* Blue Hero Greeting Banner */}
            <div className="relative bg-gradient-to-r from-blue-600 via-blue-700 to-indigo-700 rounded-[2rem] p-6 md:p-8 text-white shadow-xl shadow-blue-600/10 overflow-hidden">
              <div className="absolute top-0 right-0 -mt-10 -mr-10 w-64 h-64 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>
              <div className="absolute bottom-0 right-1/4 -mb-12 w-48 h-48 bg-blue-400/20 rounded-full blur-xl pointer-events-none"></div>

              <div className="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                <div className="max-w-xl">
                  <div className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 backdrop-blur-md text-blue-100 text-[11px] font-bold mb-3 border border-white/20">
                    <Icons.Sparkles className="w-3.5 h-3.5 text-amber-300" />
                    <span>Semester Genap TP 2024/2025</span>
                  </div>
                  <h2 className="text-2xl md:text-3xl font-extrabold tracking-tight mb-2">
                    Selamat Datang, Pak Hendra!
                  </h2>
                  <p className="text-blue-100 text-xs md:text-sm leading-relaxed">
                    Kelola ruang kelas, unggah materi modul terbaru, dan pantau kemajuan belajar siswa SMK Mutuharjo secara interaktif.
                  </p>
                </div>

                <div className="grid grid-cols-2 sm:grid-cols-3 gap-3 self-stretch lg:self-center">
                  <div className="bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl p-3.5 text-center flex flex-col justify-center">
                    <span className="text-2xl md:text-3xl font-black">4</span>
                    <span className="text-[10px] font-bold text-blue-100 uppercase tracking-wider mt-0.5">Total Kelas</span>
                  </div>
                  <div className="bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl p-3.5 text-center flex flex-col justify-center">
                    <span className="text-2xl md:text-3xl font-black">141</span>
                    <span className="text-[10px] font-bold text-blue-100 uppercase tracking-wider mt-0.5">Total Siswa</span>
                  </div>
                  <div className="col-span-2 sm:col-span-1 bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl p-3.5 text-center flex flex-col justify-center">
                    <span className="text-2xl md:text-3xl font-black">95%</span>
                    <span className="text-[10px] font-bold text-blue-100 uppercase tracking-wider mt-0.5">Presensi Rata2</span>
                  </div>
                </div>
              </div>
            </div>

            {/* Section Header */}
            <div className="flex items-center justify-between">
              <div>
                <h3 className="text-lg font-extrabold text-slate-900 tracking-tight">Daftar Kelas yang Diampu</h3>
                <p className="text-xs text-slate-500 mt-0.5">Pilih salah satu kelas di bawah untuk membuka modul pembelajaran, tugas, dan nilai.</p>
              </div>
            </div>

            {/* 2x2 Grid of Class Cards */}
            <div className="grid grid-cols-1 md:grid-cols-2 gap-5">
              {classList.map((cls) => (
                <div
                  key={cls.id}
                  className="bg-white rounded-[2rem] p-6 border border-slate-100 shadow-sm hover:shadow-md transition-all flex flex-col justify-between group"
                >
                  <div>
                    <div className="flex items-center justify-between mb-4">
                      <div className="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center font-bold text-sm shadow-xs">
                        <Icons.BookOpen className="w-6 h-6 text-blue-600" />
                      </div>
                      <div className="flex items-center gap-2">
                        <span className="px-2.5 py-1 text-xs font-bold rounded-lg bg-blue-50 text-blue-700 border border-blue-200/60">
                          {cls.code}
                        </span>
                        <span className={`px-2.5 py-1 text-[11px] font-bold rounded-lg border ${cls.badgeColor}`}>
                          {cls.badge}
                        </span>
                      </div>
                    </div>

                    <h4 className="text-lg font-extrabold text-slate-900 leading-snug line-clamp-1 group-hover:text-blue-600 transition-colors">
                      {cls.name}
                    </h4>
                    <p className="text-xs text-slate-400 mt-1 mb-5">
                      Jurusan: <span className="font-semibold text-slate-600">{cls.major}</span>
                    </p>

                    <div className="grid grid-cols-2 gap-2.5 mb-6">
                      <div className="bg-slate-50 border border-slate-100/80 rounded-2xl p-2.5 flex items-center gap-3">
                        <div className="w-8 h-8 rounded-xl bg-white text-slate-600 flex items-center justify-center border border-slate-100 shadow-2xs">
                          <Icons.Users className="w-4 h-4 text-blue-500" />
                        </div>
                        <div>
                          <p className="text-[10px] text-slate-400">Total Siswa</p>
                          <p className="text-xs font-bold text-slate-800">{cls.students} Siswa</p>
                        </div>
                      </div>

                      <div className="bg-slate-50 border border-slate-100/80 rounded-2xl p-2.5 flex items-center gap-3">
                        <div className="w-8 h-8 rounded-xl bg-white text-slate-600 flex items-center justify-center border border-slate-100 shadow-2xs">
                          <Icons.Clock className="w-4 h-4 text-emerald-500" />
                        </div>
                        <div>
                          <p className="text-[10px] text-slate-400">Jadwal Kelas</p>
                          <p className="text-xs font-bold text-slate-800 truncate max-w-[95px]">{cls.schedule.split(' ')[0]}</p>
                        </div>
                      </div>

                      <div className="bg-slate-50 border border-slate-100/80 rounded-2xl p-2.5 flex items-center gap-3">
                        <div className="w-8 h-8 rounded-xl bg-white text-slate-600 flex items-center justify-center border border-slate-100 shadow-2xs">
                          <Icons.MapPin className="w-4 h-4 text-purple-500" />
                        </div>
                        <div>
                          <p className="text-[10px] text-slate-400">Ruangan</p>
                          <p className="text-xs font-bold text-slate-800 truncate max-w-[95px]">{cls.room}</p>
                        </div>
                      </div>

                      <div className="bg-slate-50 border border-slate-100/80 rounded-2xl p-2.5 flex items-center gap-3">
                        <div className="w-8 h-8 rounded-xl bg-white text-slate-600 flex items-center justify-center border border-slate-100 shadow-2xs">
                          <Icons.FileText className="w-4 h-4 text-amber-500" />
                        </div>
                        <div>
                          <p className="text-[10px] text-slate-400">Materi Terbit</p>
                          <p className="text-xs font-bold text-slate-800">{cls.modulesCount} Modul</p>
                        </div>
                      </div>
                    </div>
                  </div>

                  {/* 3D Duolingo Blue Button: Masuk Kelas */}
                  <button
                    type="button"
                    onClick={() => handleEnterClass(cls)}
                    className="w-full py-3 rounded-2xl border-2 border-b-[4px] border-blue-700 bg-blue-600 hover:bg-blue-700 active:border-b-2 active:translate-y-[2px] text-white text-xs font-bold transition-all flex items-center justify-center gap-2 cursor-pointer shadow-md shadow-blue-500/20"
                  >
                    <span>Masuk Kelas</span>
                    <Icons.ArrowRight className="w-4 h-4 text-white" />
                  </button>
                </div>
              ))}
            </div>

          </div>
        ) : (
          /* ================= VIEW 2: CLASS DETAIL DASHBOARD ================= */
          <div className="max-w-6xl mx-auto space-y-7">

            {/* Breadcrumb Header */}
            <header className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
              <nav className="flex items-center gap-2 text-xs font-medium text-slate-400 flex-wrap">
                <button onClick={handleBackToDashboard} className="hover:text-slate-700 transition cursor-pointer">
                  Portal Guru
                </button>
                <span className="text-slate-300">/</span>
                <button onClick={handleBackToDashboard} className="hover:text-slate-700 transition cursor-pointer">
                  Kelas Saya
                </button>
                <span className="text-slate-300">/</span>
                <span className="text-slate-600 font-semibold">{selectedClass.code} - {selectedClass.name}</span>
                <span className="text-slate-300">/</span>
                <span className="font-bold text-blue-600">Modul & Materi</span>
              </nav>

              <div className="flex items-center gap-3">
                <div className="relative w-64 md:w-72">
                  <div className="absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none">
                    <Icons.Search className="w-4 h-4 text-slate-400" />
                  </div>
                  <input
                    type="text"
                    placeholder="Cari judul materi, bab, dokumen..."
                    className="w-full pl-10 pr-4 py-2 bg-white border border-slate-200 rounded-full text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition-all shadow-2xs"
                  />
                </div>

                {/* Notification Bell (Exact requested inline SVG) */}
                <button className="relative p-2 bg-white rounded-full border border-slate-200 hover:bg-slate-50 flex items-center justify-center cursor-pointer shadow-2xs" title="Notifikasi">
                  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className="w-5 h-5 text-slate-600">
                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                    <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                  </svg>
                  <span className="absolute top-0 right-0 h-2.5 w-2.5 bg-red-500 rounded-full border-2 border-white"></span>
                </button>

                <div className="flex items-center gap-2 pl-2 border-l border-slate-200">
                  <div className="w-9 h-9 rounded-full bg-blue-600 text-white font-bold text-xs flex items-center justify-center shadow-xs">
                    HG
                  </div>
                  <div className="hidden lg:block text-left">
                    <p className="text-xs font-bold text-slate-800 leading-tight">Hendra Gunawan</p>
                    <p className="text-[10px] text-slate-400">Guru Pengampu</p>
                  </div>
                </div>
              </div>
            </header>

            {/* Top Action Area: Class Title & Prominent Green Add Button */}
            <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white rounded-[2rem] p-6 border border-slate-100 shadow-sm">
              <div>
                <div className="flex items-center gap-2 mb-1">
                  <span className="px-2.5 py-0.5 text-[11px] font-bold rounded-md bg-blue-50 text-blue-700">
                    {selectedClass.major}
                  </span>
                  <span className="text-slate-300">•</span>
                  <span className="text-xs font-bold text-slate-500">Kelas {selectedClass.code}</span>
                </div>
                <h2 className="text-2xl font-black text-slate-900 tracking-tight">
                  {selectedClass.code} - {selectedClass.name}
                </h2>
                <p className="text-xs text-slate-400 mt-0.5">
                  Materi & Modul Pembelajaran Semester Genap TP 2024/2025
                </p>
              </div>

              <button
                type="button"
                className="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl border-2 border-b-[4px] border-emerald-700 bg-emerald-600 hover:bg-emerald-700 active:border-b-2 active:translate-y-[2px] text-white text-xs font-extrabold shadow-md shadow-emerald-600/20 transition-all cursor-pointer whitespace-nowrap self-start sm:self-center"
              >
                <Icons.Plus className="w-4 h-4 text-white" />
                <span>Tambah Materi / Modul Baru</span>
              </button>
            </div>

            {/* Stats Row: 4 Summary Cards */}
            <div className="grid grid-cols-2 lg:grid-cols-4 gap-4">
              <div className="bg-white rounded-2xl p-4 border border-slate-100 shadow-sm flex items-center gap-3.5">
                <div className="w-11 h-11 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center border border-blue-100 shrink-0">
                  <Icons.FileText className="w-5 h-5 text-blue-600" />
                </div>
                <div>
                  <p className="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Publikasi</p>
                  <p className="text-base font-black text-slate-900">3 Modul Terbit</p>
                </div>
              </div>

              <div className="bg-white rounded-2xl p-4 border border-slate-100 shadow-sm flex items-center gap-3.5">
                <div className="w-11 h-11 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center border border-purple-100 shrink-0">
                  <Icons.Users className="w-5 h-5 text-purple-600" />
                </div>
                <div>
                  <p className="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Keaktifan Peserta</p>
                  <p className="text-base font-black text-slate-900">36 Siswa Terdaftar</p>
                </div>
              </div>

              <div className="bg-white rounded-2xl p-4 border border-slate-100 shadow-sm flex items-center gap-3.5">
                <div className="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center border border-emerald-100 shrink-0">
                  <Icons.TrendingUp className="w-5 h-5 text-emerald-600" />
                </div>
                <div>
                  <p className="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Pemahaman Siswa</p>
                  <p className="text-base font-black text-slate-900">92% Rata-rata</p>
                </div>
              </div>

              <div className="bg-white rounded-2xl p-4 border border-slate-100 shadow-sm flex items-center gap-3.5">
                <div className="w-11 h-11 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center border border-amber-100 shrink-0">
                  <Icons.Clock className="w-5 h-5 text-amber-600" />
                </div>
                <div>
                  <p className="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Jadwal Tatap Muka</p>
                  <p className="text-base font-black text-slate-900">Senin 07.30 - 10.00</p>
                  <p className="text-[10px] text-slate-400">Lab Komputer 02</p>
                </div>
              </div>
            </div>

            {/* Filter Tabs */}
            <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pt-2">
              <div className="inline-flex p-1 bg-white border border-slate-200/80 rounded-2xl shadow-2xs gap-1">
                <button
                  type="button"
                  onClick={() => setModuleFilter('all')}
                  className={`px-4 py-2 rounded-xl text-xs font-bold transition-all cursor-pointer ${moduleFilter === 'all'
                    ? 'bg-blue-600 text-white shadow-xs'
                    : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50'
                    }`}
                >
                  Semua Format
                </button>
                <button
                  type="button"
                  onClick={() => setModuleFilter('pdf')}
                  className={`px-4 py-2 rounded-xl text-xs font-bold transition-all cursor-pointer ${moduleFilter === 'pdf'
                    ? 'bg-blue-600 text-white shadow-xs'
                    : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50'
                    }`}
                >
                  Dokumen PDF
                </button>
                <button
                  type="button"
                  onClick={() => setModuleFilter('video')}
                  className={`px-4 py-2 rounded-xl text-xs font-bold transition-all cursor-pointer ${moduleFilter === 'video'
                    ? 'bg-blue-600 text-white shadow-xs'
                    : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50'
                    }`}
                >
                  Video Tutorial
                </button>
                <button
                  type="button"
                  onClick={() => setModuleFilter('link')}
                  className={`px-4 py-2 rounded-xl text-xs font-bold transition-all cursor-pointer ${moduleFilter === 'link'
                    ? 'bg-blue-600 text-white shadow-xs'
                    : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50'
                    }`}
                >
                  Link Referensi
                </button>
              </div>

              <div className="text-xs text-slate-400 font-medium">
                Menampilkan <span className="font-bold text-slate-700">{filteredModules.length}</span> Modul Kurikulum Terbit
              </div>
            </div>

            {/* Section Header */}
            <div>
              <h3 className="text-lg font-extrabold text-slate-900 tracking-tight flex items-center gap-2">
                <span>Kartu Materi yang Sudah Diajarkan</span>
                <span className="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
              </h3>
            </div>

            {/* Vertical List of Module Cards */}
            <div className="space-y-4">
              {filteredModules.map((module) => (
                <div
                  key={module.id}
                  className="bg-white rounded-[2rem] p-6 border border-slate-100 shadow-sm hover:shadow-md transition-all flex flex-col lg:flex-row lg:items-start lg:justify-between gap-5"
                >
                  <div className="flex-1 space-y-3">
                    <div className="flex items-center gap-2.5 flex-wrap">
                      <span className={`inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold border ${module.formatBadgeColor}`}>
                        {module.type === 'pdf' && <Icons.FileText className="w-3.5 h-3.5 text-amber-600" />}
                        {module.type === 'video' && <Icons.Video className="w-3.5 h-3.5 text-purple-600" />}
                        {module.type === 'link' && <Icons.Link className="w-3.5 h-3.5 text-emerald-600" />}
                        <span>{module.formatLabel}</span>
                      </span>
                      <span className="text-slate-300">•</span>
                      <span className="text-xs text-slate-400">Diupload {module.uploadDate}</span>
                      <span className="text-slate-300">•</span>
                      <span className="text-xs text-slate-500 font-medium">Oleh {module.author}</span>
                    </div>

                    <h4 className="text-lg font-extrabold text-slate-900 leading-snug">
                      {module.title}
                    </h4>
                    <p className="text-xs text-slate-500 leading-relaxed max-w-3xl">
                      {module.description}
                    </p>

                    <div className="flex items-center gap-4 pt-2 flex-wrap text-xs">
                      <div className="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-50 border border-slate-200/80 font-mono text-slate-700 font-semibold text-[11px]">
                        {module.type === 'pdf' && <Icons.FileText className="w-3.5 h-3.5 text-rose-500" />}
                        {module.type === 'video' && <Icons.Video className="w-3.5 h-3.5 text-purple-500" />}
                        {module.type === 'link' && <Icons.Link className="w-3.5 h-3.5 text-emerald-500" />}
                        <span>{module.attachment}</span>
                      </div>

                      <div className="flex items-center gap-1.5 text-emerald-600 font-bold text-xs">
                        <Icons.CheckCircle2 className="w-4 h-4 text-emerald-600" />
                        <span>{module.statsText}</span>
                      </div>
                    </div>
                  </div>

                  <div className="flex items-center lg:flex-col gap-2 shrink-0 pt-2 lg:pt-0">
                    <button
                      type="button"
                      className="flex-1 lg:w-32 py-2.5 px-4 rounded-xl border-2 border-b-[4px] border-blue-700 bg-blue-600 hover:bg-blue-700 active:border-b-2 active:translate-y-[2px] text-white text-xs font-bold transition-all flex items-center justify-center gap-1.5 cursor-pointer shadow-xs"
                    >
                      <Icons.Eye className="w-3.5 h-3.5 text-white" />
                      <span>Lihat Materi</span>
                    </button>

                    <button
                      type="button"
                      className="flex-1 lg:w-32 py-2 px-4 rounded-xl border-2 border-b-[3px] border-slate-200 bg-white hover:bg-slate-50 active:border-b-2 active:translate-y-[1px] text-slate-700 text-xs font-bold transition-all flex items-center justify-center gap-1.5 cursor-pointer"
                    >
                      <Icons.Edit3 className="w-3.5 h-3.5 text-slate-500" />
                      <span>Edit</span>
                    </button>

                    <button
                      type="button"
                      className="flex-1 lg:w-32 py-2 px-4 rounded-xl border-2 border-b-[3px] border-rose-200 bg-rose-50/50 hover:bg-rose-100/60 active:border-b-2 active:translate-y-[1px] text-rose-700 text-xs font-bold transition-all flex items-center justify-center gap-1.5 cursor-pointer"
                    >
                      <Icons.Trash2 className="w-3.5 h-3.5 text-rose-600" />
                      <span>Hapus</span>
                    </button>
                  </div>
                </div>
              ))}
            </div>

            {/* Footer Note */}
            <div className="bg-blue-50 border border-blue-100 rounded-2xl p-4 flex items-center gap-3 text-xs text-blue-900">
              <Icons.Info className="w-4 h-4 text-blue-600 shrink-0" />
              <p>
                <strong className="font-bold">Panduan Modul Belajar Digital:</strong> Format materi yang diunggah otomatis disinkronkan ke aplikasi siswa SMK Mutuharjo Mobile. Pastikan melampirkan petunjuk pengerjaan jobsheet dan batas waktu pengumpulan tugas pada masing-masing topik.
              </p>
            </div>

          </div>
        )}

      </main>

    </div>
  );
}
