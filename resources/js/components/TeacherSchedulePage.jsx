import React, { useState } from 'react';

// =========================================================
// RAW INLINE SVG ICONS (100% Zero External Dependencies)
// =========================================================
const Icons = {
  GraduationCap: ({ className = "w-6 h-6 text-white" }) => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
      <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
      <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
    </svg>
  ),
  Calendar: ({ className = "w-4 h-4" }) => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
      <rect width="18" height="18" x="3" y="4" rx="2" ry="2"></rect>
      <line x1="16" x2="16" y1="2" y2="6"></line>
      <line x1="8" x2="8" y1="2" y2="6"></line>
      <line x1="3" x2="21" y1="10" y2="10"></line>
    </svg>
  ),
  Clock: ({ className = "w-4 h-4" }) => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
      <circle cx="12" cy="12" r="10"></circle>
      <polyline points="12 6 12 12 16 14"></polyline>
    </svg>
  ),
  Users: ({ className = "w-4 h-4" }) => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
      <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
      <circle cx="9" cy="7" r="4"></circle>
      <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
      <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
    </svg>
  ),
  MapPin: ({ className = "w-4 h-4" }) => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
      <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"></path>
      <circle cx="12" cy="10" r="3"></circle>
    </svg>
  ),
  BookOpen: ({ className = "w-4 h-4" }) => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
      <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
      <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
    </svg>
  ),
  CheckCircle2: ({ className = "w-4 h-4" }) => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
      <circle cx="12" cy="12" r="10"></circle>
      <path d="m9 12 2 2 4-4"></path>
    </svg>
  ),
  AlertTriangle: ({ className = "w-4 h-4" }) => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
      <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"></path>
      <line x1="12" x2="12" y1="9" y2="13"></line>
      <line x1="12" x2="12.01" y1="17" y2="17"></line>
    </svg>
  ),
  RefreshCw: ({ className = "w-4 h-4" }) => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
      <path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"></path>
      <path d="M21 3v5h-5"></path>
      <path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"></path>
      <path d="M8 16H3v5"></path>
    </svg>
  ),
  Monitor: ({ className = "w-4 h-4" }) => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
      <rect width="20" height="14" x="2" y="3" rx="2"></rect>
      <line x1="8" x2="16" y1="21" y2="21"></line>
      <line x1="12" x2="12" y1="17" y2="21"></line>
    </svg>
  ),
  FileCheck: ({ className = "w-4 h-4" }) => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
      <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"></path>
      <path d="M14 2v4a2 2 0 0 0 2 2h4"></path>
      <path d="m9 15 2 2 4-4"></path>
    </svg>
  ),
  ArrowLeft: ({ className = "w-3.5 h-3.5 text-slate-500" }) => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
      <line x1="19" x2="5" y1="12" y2="12"></line>
      <polyline points="12 19 5 12 12 5"></polyline>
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
  Settings: ({ className = "w-4 h-4 text-slate-400" }) => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
      <circle cx="12" cy="12" r="3"></circle>
      <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
    </svg>
  )
};

export default function TeacherSchedulePage() {
  const [selectedDay, setSelectedDay] = useState('Semua');

  // Pill filter tabs
  const dayTabs = [
    { id: 'Semua', label: 'Semua Hari', count: null },
    { id: 'Senin', label: 'Senin', count: 2 },
    { id: 'Selasa', label: 'Selasa', count: 1 },
    { id: 'Rabu', label: 'Rabu', count: 1 },
    { id: 'Kamis', label: 'Kamis', count: 1 },
    { id: 'Jumat', label: 'Jumat', count: 1 }
  ];

  // 3 Sample schedule cards
  const scheduleList = [
    {
      id: 1,
      day: 'Senin',
      sessionName: 'Sesi 1',
      time: '07.30 - 10.00 WIB',
      duration: '3 Jam Pelajaran (3 JP)',
      tagType: 'Tatap Muka Praktikum',
      borderColor: 'border-l-blue-600',
      badgeBg: 'bg-blue-600 text-white',
      classCode: 'X RPL 1',
      major: 'Rekayasa Perangkat Lunak',
      subjectCategory: 'Mata Pelajaran Produktif',
      subjectName: 'Pemrograman Web Dasar & CSS Flexbox',
      room: 'Lab Komputer 02 (Gedung D Lt. 2)',
      students: '36 Siswa (36 Hadir, 0 Nihil)',
      currentModule: 'Modul 04 : CSS Flexbox Architecture',
      status: 'active',
      primaryBtnText: 'Presensi Siswa',
      secondaryBtnText: 'Buka Modul'
    },
    {
      id: 2,
      day: 'Senin',
      sessionName: 'Sesi 2',
      time: '10.15 - 12.30 WIB',
      duration: '3 Jam Pelajaran (3 JP)',
      tagType: 'Sesi Berikutnya',
      borderColor: 'border-l-indigo-600',
      badgeBg: 'bg-indigo-600 text-white',
      classCode: 'XI TKJ 2',
      major: 'Teknik Komputer & Jaringan',
      subjectCategory: 'Administrasi Infrastruktur Jaringan',
      subjectName: 'Administrasi Server & Konfigurasi Gateway',
      room: 'Lab Cisco & Infrastruktur Jaringan',
      students: '34 Siswa Terdaftar',
      currentModule: 'Jobsheet 05: Virtual LAN & Trunking',
      status: 'upcoming',
      primaryBtnText: 'Siapkan Sesi Lab',
      secondaryBtnText: 'Jadwal Pengganti'
    },
    {
      id: 3,
      day: 'Rabu',
      sessionName: 'Intensif',
      time: '07.30 - 11.00 WIB',
      duration: '4 Jam Pelajaran (4 JP)',
      tagType: 'Persiapan UKK 2025',
      borderColor: 'border-l-emerald-600',
      badgeBg: 'bg-emerald-700 text-white',
      classCode: 'XII RPL 2',
      major: 'Rekayasa Perangkat Lunak',
      subjectCategory: 'Pemrograman Berorientasi Objek Lanjut',
      subjectName: 'Simulasi Uji Kompetensi Keahlian (UKK)',
      room: 'Lab Software Engineering (Lab RPL)',
      students: '35 Siswa Teruji',
      currentModule: 'Framework: Laravel 11 & MariaDB Database',
      status: 'upcoming',
      primaryBtnText: 'Akses Repository',
      secondaryBtnText: 'Rubrik Penilaian'
    }
  ];

  const filteredSchedule = scheduleList.filter(item => {
    if (selectedDay === 'Semua') return true;
    return item.day === selectedDay;
  });

  return (
    <div className="min-h-screen bg-slate-50 text-slate-800 font-sans antialiased flex flex-col md:flex-row">
      
      {/* ========================================================= */}
      {/* LEFT SIDEBAR (Matching SMK Mutuharjo Teacher Portal)       */}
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

          {/* Context Switcher / Back Button */}
          <button
            type="button"
            onClick={() => window.location.href = '/guru/portal'}
            className="w-full flex items-center justify-center gap-2 px-3 py-2.5 rounded-2xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold transition-all shadow-2xs hover:border-slate-300 cursor-pointer"
          >
            <Icons.ArrowLeft className="w-3.5 h-3.5 text-slate-500" />
            <span>Kembali ke Dashboard</span>
          </button>

          {/* Class Info Box */}
          <div className="bg-slate-50 border border-slate-100 rounded-2xl p-3.5">
            <div className="flex items-center justify-between mb-1.5">
              <span className="px-2 py-0.5 text-[10px] font-extrabold bg-blue-50 text-blue-700 rounded-md border border-blue-100">
                X RPL 1
              </span>
              <span className="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md">
                Aktif Genap
              </span>
            </div>
            <h3 className="font-extrabold text-xs text-slate-900 leading-tight">
              Pemrograman Web
            </h3>
            <p className="text-[10px] text-slate-400 mt-0.5">Rekayasa Perangkat Lunak</p>
          </div>

          {/* Navigation Links */}
          <div className="flex flex-col gap-1">
            <button 
              type="button"
              onClick={() => window.location.href = '/guru/portal'}
              className="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition-colors text-xs font-semibold cursor-pointer"
            >
              <Icons.BookOpen className="w-4 h-4 text-slate-400" />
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

            <button 
              type="button"
              className="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-2xl bg-blue-600 text-white font-bold text-xs shadow-md shadow-blue-500/20 cursor-pointer"
            >
              <Icons.Calendar className="w-4 h-4 text-white" />
              <span>Jadwal Mengajar</span>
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

        {/* Sidebar Bottom Cards */}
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
      {/* MAIN CONTENT CONTAINER                                    */}
      {/* ========================================================= */}
      <main className="flex-1 p-6 md:p-8 flex flex-col gap-6 overflow-y-auto max-w-7xl">
        
        {/* ================= 1. BREADCRUMBS & TITLE ================= */}
        <div className="flex flex-col gap-2">
          <nav className="text-xs text-slate-500 flex items-center gap-1.5 flex-wrap">
            <span className="hover:text-slate-700 cursor-pointer">Portal Guru</span>
            <span className="text-slate-300">/</span>
            <span className="hover:text-slate-700 cursor-pointer">Kalender Akademik</span>
            <span className="text-slate-300">/</span>
            <span className="font-bold text-blue-600">Jadwal Mengajar Semester Genap 2024/2025</span>
          </nav>

          <div className="flex flex-col md:flex-row md:items-start justify-between gap-4 mt-1">
            <div>
              <div className="flex items-center gap-3 flex-wrap">
                <h1 className="text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight">
                  Jadwal Mengajar Guru
                </h1>
                <span className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 shadow-2xs">
                  <span className="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                  Minggu Ke-8 Berjalan
                </span>
              </div>
              <p className="text-xs text-slate-500 mt-1">
                Pantau agenda tatap muka mingguan, alokasi penggunaan laboratorium praktikum, serta koordinasi bimbingan UKK & sertifikasi kejuruan.
              </p>
            </div>

            {/* Action Buttons Right Side */}
            <div className="flex items-center gap-3 shrink-0 flex-wrap">
              <button 
                type="button"
                className="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl border-2 border-b-[3px] border-slate-200 bg-white hover:bg-slate-50 active:border-b-2 active:translate-y-[1px] text-slate-700 text-xs font-bold transition-all shadow-2xs cursor-pointer"
              >
                <Icons.RefreshCw className="w-3.5 h-3.5 text-slate-500" />
                <span>Sinkronisasi Kalender</span>
              </button>

              <button 
                type="button"
                className="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl border-2 border-b-[4px] border-blue-700 bg-blue-600 hover:bg-blue-700 active:border-b-2 active:translate-y-[2px] text-white text-xs font-bold transition-all shadow-md shadow-blue-500/20 cursor-pointer"
              >
                <span>Ajukan Jadwal Pengganti</span>
              </button>
            </div>
          </div>
        </div>

        {/* ================= 2. ALERT BANNER ================= */}
        <div className="bg-slate-900 text-white rounded-2xl p-6 relative overflow-hidden shadow-md border border-slate-800 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
          <div className="absolute top-0 right-0 -mr-12 -mt-12 w-64 h-64 bg-blue-600/10 rounded-full blur-3xl pointer-events-none"></div>

          <div className="space-y-2 max-w-3xl relative z-10">
            <div className="inline-flex items-center gap-2 px-2.5 py-1 rounded-md bg-amber-500/15 text-amber-300 border border-amber-500/25 text-[11px] font-bold tracking-wide uppercase">
              <Icons.AlertTriangle className="w-3.5 h-3.5 text-amber-400" />
              <span>PEMBERITAHUAN LAB • Berlaku s/d 22 Maret 2025</span>
            </div>

            <h3 className="text-lg md:text-xl font-bold tracking-tight text-white">
              Pemeliharaan Jaringan Switch & Router Cisco di Lab Komputer 02
            </h3>

            <p className="text-xs md:text-sm text-slate-300 leading-relaxed">
              Sesi praktikum hari Kamis, jam ke 3-4 dialihkan ke Studio Multimedia 01 untuk isolasi pemasangan switch uplink terkelola. Pastikan siswa telah mengunduh aset lokal sebelum sesi dimulai.
            </p>
          </div>

          <div className="flex items-center gap-3 shrink-0 relative z-10 flex-wrap">
            <button 
              type="button"
              className="px-4 py-2.5 rounded-xl border border-slate-700 hover:bg-slate-800 text-slate-200 text-xs font-bold transition-colors cursor-pointer"
            >
              Detail Inventaris Lab
            </button>
            <button 
              type="button"
              className="px-5 py-2.5 rounded-xl border-2 border-b-[4px] border-blue-700 bg-blue-600 hover:bg-blue-700 active:border-b-2 active:translate-y-[2px] text-white text-xs font-bold transition-all shadow-md shadow-blue-500/25 cursor-pointer"
            >
              Konfirmasi Kehadiran
            </button>
          </div>
        </div>

        {/* ================= 3. STATS GRID (4 Cards) ================= */}
        <div className="grid grid-cols-1 md:grid-cols-4 gap-4">
          <div className="bg-white rounded-2xl p-5 border border-slate-100 flex flex-col gap-2 shadow-sm">
            <div className="flex items-center justify-between">
              <span className="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">BEBAN MENGAJAR</span>
              <div className="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                <Icons.Clock className="w-4 h-4 text-blue-600" />
              </div>
            </div>
            <p className="text-2xl font-black text-slate-900 tracking-tight">28 <span className="text-sm font-semibold text-slate-500">JP / Minggu</span></p>
            <div className="flex items-center justify-between text-[11px] text-slate-400 font-medium pt-1 border-t border-slate-50">
              <span>Target Kurikulum: Memiliki</span>
              <span className="font-semibold text-slate-700">Maks. 32 JP</span>
            </div>
          </div>

          <div className="bg-white rounded-2xl p-5 border border-slate-100 flex flex-col gap-2 shadow-sm">
            <div className="flex items-center justify-between">
              <span className="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">KELAS HARI INI</span>
              <div className="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <Icons.Calendar className="w-4 h-4 text-emerald-600" />
              </div>
            </div>
            <p className="text-2xl font-black text-slate-900 tracking-tight">2 <span className="text-sm font-semibold text-emerald-700 font-bold">Selesai, 1 Berlangsung</span></p>
            <div className="flex items-center gap-1.5 text-[11px] text-emerald-600 font-semibold pt-1 border-t border-slate-50">
              <span className="w-2 h-2 rounded-full bg-emerald-500"></span>
              <span>Sesi berikutnya 10.15 WIB (XI TKJ 2)</span>
            </div>
          </div>

          <div className="bg-white rounded-2xl p-5 border border-slate-100 flex flex-col gap-2 shadow-sm">
            <div className="flex items-center justify-between">
              <span className="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">FASILITAS PRAKTIKUM</span>
              <div className="w-8 h-8 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center">
                <Icons.Monitor className="w-4 h-4 text-purple-600" />
              </div>
            </div>
            <p className="text-lg font-black text-slate-900 tracking-tight">Lab Komputer 02</p>
            <p className="text-[11px] text-slate-400 font-medium">Tk. Lab Cisco Jaringan</p>
            <div className="flex items-center justify-between text-[11px] text-slate-400 font-medium pt-1 border-t border-slate-50">
              <span>Total PC Siap Pakai:</span>
              <span className="font-bold text-purple-700">72 / 72 Unit</span>
            </div>
          </div>

          <div className="bg-white rounded-2xl p-5 border border-slate-100 flex flex-col gap-2 shadow-sm">
            <div className="flex items-center justify-between">
              <span className="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">REALISASI RPP & SILABUS</span>
              <div className="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                <Icons.FileCheck className="w-4 h-4 text-amber-600" />
              </div>
            </div>
            <p className="text-2xl font-black text-slate-900 tracking-tight">100% <span className="text-sm font-semibold text-slate-500">Sesuai Kalender</span></p>
            <div className="flex items-center justify-between text-[11px] text-slate-400 font-medium pt-1 border-t border-slate-50">
              <span>Jurnal Mengajar Terisi:</span>
              <span className="font-bold text-slate-700">8 / 8 Minggu</span>
            </div>
          </div>
        </div>

        {/* ================= 4. FILTER TABS ================= */}
        <div className="flex items-center justify-between flex-wrap gap-4 pt-2">
          <div className="inline-flex p-1 bg-white border border-slate-200/80 rounded-2xl shadow-2xs gap-1 overflow-x-auto max-w-full">
            {dayTabs.map((tab) => {
              const isActive = selectedDay === tab.id;
              return (
                <button
                  key={tab.id}
                  type="button"
                  onClick={() => setSelectedDay(tab.id)}
                  className={`px-4 py-2 rounded-xl text-xs font-bold transition-all cursor-pointer whitespace-nowrap flex items-center gap-1.5 ${
                    isActive 
                      ? 'bg-blue-600 text-white shadow-xs' 
                      : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50'
                  }`}
                >
                  <span>{tab.label}</span>
                  {tab.count !== null && (
                    <span className={`px-1.5 py-0.2 rounded-full text-[10px] font-mono ${
                      isActive ? 'bg-blue-500 text-white' : 'bg-slate-100 text-slate-600'
                    }`}>
                      {tab.count}
                    </span>
                  )}
                </button>
              );
            })}
          </div>

          <div className="text-xs text-slate-400 font-medium">
            Menampilkan <span className="font-bold text-slate-700">{filteredSchedule.length}</span> Sesi Tatap Muka Terjadwal
          </div>
        </div>

        {/* ================= 5. SCHEDULE LIST (Thick Left Border Cards) ================= */}
        <div className="flex flex-col gap-4">
          {filteredSchedule.map((item) => (
            <div
              key={item.id}
              className={`bg-white rounded-2xl p-5 md:p-6 border border-slate-100 shadow-sm hover:shadow-md transition-all flex flex-col lg:flex-row lg:items-center justify-between gap-6 border-l-8 ${item.borderColor}`}
            >
              {/* Left Section (Time & Day) */}
              <div className="lg:w-60 shrink-0 flex flex-col justify-center border-b lg:border-b-0 lg:border-r border-slate-100 pb-4 lg:pb-0 pr-0 lg:pr-6">
                <div className="flex items-center gap-2 mb-1.5">
                  <span className="text-sm font-extrabold text-slate-800 uppercase tracking-wider">{item.day}</span>
                  <span className="text-xs font-black text-blue-600 bg-blue-50 px-2 py-0.5 rounded-md">
                    {item.sessionName}
                  </span>
                </div>

                <div className="flex items-center gap-2">
                  <span className="text-xs font-bold text-slate-700 bg-slate-100 px-2.5 py-1 rounded-lg font-mono">
                    {item.time}
                  </span>
                  <span className="text-[10px] font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded-md">
                    {item.tagType}
                  </span>
                </div>

                <p className="text-[11px] text-slate-400 font-medium mt-2">
                  Durasi: {item.duration}
                </p>
              </div>

              {/* Middle Section (Class Details) */}
              <div className="flex-1 space-y-2">
                <div className="flex items-center gap-2 flex-wrap">
                  <span className={`px-2.5 py-0.5 rounded-md text-xs font-extrabold ${item.badgeBg}`}>
                    {item.classCode}
                  </span>
                  <span className="text-xs font-semibold text-slate-600">{item.major}</span>
                  <span className="text-slate-300">•</span>
                  <span className="text-xs text-slate-400">{item.subjectCategory}</span>
                </div>

                <h3 className="text-base md:text-lg font-extrabold text-slate-900 leading-snug">
                  {item.subjectName}
                </h3>

                {/* Info row with small inline SVGs */}
                <div className="flex items-center gap-3.5 flex-wrap text-xs text-slate-600 pt-1">
                  <div className="inline-flex items-center gap-1.5">
                    <Icons.MapPin className="w-3.5 h-3.5 text-slate-400" />
                    <span>{item.room}</span>
                  </div>

                  <div className="inline-flex items-center gap-1.5">
                    <Icons.Users className="w-3.5 h-3.5 text-slate-400" />
                    <span>{item.students}</span>
                  </div>

                  <div className="inline-flex items-center gap-1.5 text-slate-500 font-medium">
                    <Icons.BookOpen className="w-3.5 h-3.5 text-slate-400" />
                    <span className="truncate max-w-[280px] md:max-w-none">{item.currentModule}</span>
                  </div>
                </div>
              </div>

              {/* Right Section (Action Buttons) */}
              <div className="flex items-center lg:flex-row gap-2.5 shrink-0 pt-2 lg:pt-0">
                {item.status === 'active' ? (
                  <>
                    <button
                      type="button"
                      className="px-4 py-2.5 rounded-xl border-2 border-b-[4px] border-emerald-700 bg-emerald-600 hover:bg-emerald-700 active:border-b-2 active:translate-y-[2px] text-white text-xs font-bold transition-all flex items-center justify-center gap-1.5 cursor-pointer shadow-sm shadow-emerald-600/20"
                    >
                      <Icons.CheckCircle2 className="w-3.5 h-3.5" />
                      <span>{item.primaryBtnText}</span>
                    </button>

                    <button
                      type="button"
                      className="px-4 py-2.5 rounded-xl border-2 border-b-[4px] border-blue-700 bg-blue-600 hover:bg-blue-700 active:border-b-2 active:translate-y-[2px] text-white text-xs font-bold transition-all flex items-center justify-center gap-1.5 cursor-pointer shadow-sm shadow-blue-500/20"
                    >
                      <Icons.BookOpen className="w-3.5 h-3.5" />
                      <span>{item.secondaryBtnText}</span>
                    </button>
                  </>
                ) : (
                  <>
                    <button
                      type="button"
                      className="px-4 py-2.5 rounded-xl border-2 border-b-[3px] border-slate-200 bg-white hover:bg-slate-50 active:border-b-2 active:translate-y-[1px] text-slate-700 text-xs font-bold transition-all flex items-center justify-center gap-1.5 cursor-pointer shadow-2xs"
                    >
                      <span>{item.secondaryBtnText}</span>
                    </button>

                    <button
                      type="button"
                      className="px-4 py-2.5 rounded-xl border-2 border-b-[4px] border-blue-700 bg-blue-600 hover:bg-blue-700 active:border-b-2 active:translate-y-[2px] text-white text-xs font-bold transition-all flex items-center justify-center gap-1.5 cursor-pointer shadow-sm shadow-blue-500/20"
                    >
                      <span>{item.primaryBtnText}</span>
                    </button>
                  </>
                )}
              </div>
            </div>
          ))}
        </div>

        {/* ================= BOTTOM GUIDELINES ================= */}
        <div className="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2">
          <div className="bg-white rounded-2xl p-4 border border-slate-100 flex items-start gap-3">
            <div className="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
              <Icons.Clock className="w-4 h-4 text-blue-600" />
            </div>
            <div>
              <h4 className="text-xs font-bold text-slate-800">Tukar Jam Pelajaran (Inval)</h4>
              <p className="text-[11px] text-slate-400 mt-0.5 leading-relaxed">
                Mengajukan permohonan pertukaran jam mengajar maksimal H-1 kepada Waka Kurikulum SMK Mutuharjo.
              </p>
            </div>
          </div>

          <div className="bg-white rounded-2xl p-4 border border-slate-100 flex items-start gap-3">
            <div className="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
              <Icons.Calendar className="w-4 h-4 text-emerald-600" />
            </div>
            <div>
              <h4 className="text-xs font-bold text-slate-800">Format Jadwal iCal & Google Cal</h4>
              <p className="text-[11px] text-slate-400 mt-0.5 leading-relaxed">
                Otomatis sinkronkan notifikasi jam masuk kelas ke ponsel android/iOS Anda melalui tautan kalender guru.
              </p>
            </div>
          </div>

          <div className="bg-white rounded-2xl p-4 border border-slate-100 flex items-start gap-3">
            <div className="w-8 h-8 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
              <Icons.Monitor className="w-4 h-4 text-purple-600" />
            </div>
            <div>
              <h4 className="text-xs font-bold text-slate-800">Kendala Laboratorium & Jaringan</h4>
              <p className="text-[11px] text-slate-400 mt-0.5 leading-relaxed">
                Hubungi Helpdesk Tim IT SMK Mutuharjo ekstensi 0704 untuk penanganan koneksi LAN & suplai PC.
              </p>
            </div>
          </div>
        </div>

      </main>

    </div>
  );
}
