import React, { useState } from 'react';
import { 
  Users, 
  ClipboardCheck, 
  Clock, 
  Search, 
  Download, 
  Plus, 
  ChevronRight, 
  Layers,
  Calendar,
  Settings,
  HelpCircle,
  Bell
} from 'lucide-react';

export default function TeacherDashboard() {
  // Navigation State
  const [activeNav, setActiveNav] = useState('kelas'); // 'kelas' | 'jadwal' | 'pengaturan'
  
  // Filter States
  const [activeTab, setActiveTab] = useState('all');
  const [searchQuery, setSearchQuery] = useState('');
  const [selectedGrade, setSelectedGrade] = useState('all');
  const [selectedSubject, setSelectedSubject] = useState('all');

  // Summary Metrics Data
  const summaryStats = [
    {
      label: 'Total Kelas Aktif',
      value: '6',
      unit: 'Rombel',
      icon: Layers,
      bg: 'bg-blue-50',
      text: 'text-blue-600',
    },
    {
      label: 'Total Siswa Terdaftar',
      value: '214',
      unit: 'Siswa',
      icon: Users,
      bg: 'bg-indigo-50',
      text: 'text-indigo-600',
    },
    {
      label: 'Perlu Diperiksa',
      value: '18',
      unit: 'Tugas Siswa',
      icon: ClipboardCheck,
      bg: 'bg-amber-50',
      text: 'text-amber-600',
      highlight: true,
    },
    {
      label: 'Jadwal Terdekat',
      value: 'X RPL 1',
      unit: '08:00 WIB',
      icon: Clock,
      bg: 'bg-emerald-50',
      text: 'text-emerald-600',
      isSchedule: true,
    },
  ];

  // Class Cards Data
  const classCards = [
    {
      id: 1,
      tag: 'X RPL 1',
      code: 'WEB-X-RPL-1',
      title: 'Pemrograman Web & Perangkat Bergerak Berbasis Framework Modern',
      desc: 'Dasar frontend HTML5, modern CSS3 (Tailwind CSS), JavaScript modern, dan integrasi API dasar.',
      status: 'Sedang Berlangsung',
      statusType: 'live',
      room: 'Lab Software 2',
      studentsCount: 36,
      modulesCount: '12 Bab',
      tasksCount: '4 Aktif',
      progress: 68,
    },
    {
      id: 2,
      tag: 'XI RPL 2',
      code: 'BD-XI-RPL-2',
      title: 'Basis Data & Desain Relasional (SQL & MySQL Engine Optimization)',
      desc: 'DDL, DML, normalisasi tabel 1NF-3NF, indexing query performa tinggi, dan perancangan ERD.',
      status: 'Jadwal Hari Ini: 10:15 WIB',
      statusType: 'today',
      room: 'Lab Komputer 3',
      studentsCount: 35,
      modulesCount: '10 Bab',
      tasksCount: '2 Aktif',
      progress: 82,
    },
    {
      id: 3,
      tag: 'XII RPL 1',
      code: 'PBO-XII-RPL-1',
      title: 'Pemrograman Berorientasi Objek (OOP, Java & Design Patterns)',
      desc: 'Konsep Class, Inheritance, Polymorphism, Abstraction, serta implementasi Design Patterns & Clean Code.',
      status: 'Jadwal Besok: Kamis, 07:15 WIB',
      statusType: 'upcoming',
      room: 'Lab Hardware & IoT',
      studentsCount: 36,
      modulesCount: '14 Bab',
      tasksCount: '1 Aktif',
      progress: 54,
    },
  ];

  return (
    <div className="h-screen w-full flex bg-slate-50 overflow-hidden font-sans text-slate-800 antialiased">
      
      {/* ================= 1. CLEAN & SIMPLIFIED LEFT SIDEBAR ================= */}
      <aside className="w-64 bg-white border-r border-slate-200 flex flex-col flex-shrink-0 h-full select-none">
        
        {/* Brand Header */}
        <div className="p-6 border-b border-slate-100">
          <div className="flex items-center gap-3">
            <div className="w-10 h-10 rounded-xl bg-blue-600 flex items-center justify-center text-white shadow-sm shadow-blue-500/20 shrink-0">
              <svg className="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 3L1 9l11 6l9-4.91V17h2V9L12 3z M5 13.18v4L12 21l7-3.82v-4L12 17L5 13.18z"/>
              </svg>
            </div>
            <div className="flex flex-col">
              <span className="font-extrabold text-slate-800 leading-none">SMK Mutuharjo</span>
              <span className="text-[9px] font-bold text-slate-400 tracking-widest mt-1">PORTAL GURU</span>
            </div>
          </div>
        </div>

        {/* Simplified Navigation List: Exactly 3 items with proper gap-2 spacing */}
        <div className="py-4 px-3 flex flex-col gap-2">
          
          {/* Item 1: Kelas Saya (Active) */}
          <button 
            type="button"
            onClick={() => setActiveNav('kelas')}
            className={`w-full rounded-xl px-4 py-3 flex items-center gap-3 font-semibold text-sm transition-all cursor-pointer ${
              activeNav === 'kelas'
                ? 'bg-blue-600 text-white shadow-sm'
                : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'
            }`}
          >
            <Layers className={`w-5 h-5 shrink-0 ${activeNav === 'kelas' ? 'text-white' : 'text-slate-400'}`} />
            <span>Kelas Saya</span>
          </button>

          {/* Item 2: Jadwal Mengajar */}
          <button 
            type="button"
            onClick={() => setActiveNav('jadwal')}
            className={`w-full rounded-xl px-4 py-3 flex items-center gap-3 font-semibold text-sm transition-all cursor-pointer ${
              activeNav === 'jadwal'
                ? 'bg-blue-600 text-white shadow-sm'
                : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'
            }`}
          >
            <Calendar className={`w-5 h-5 shrink-0 ${activeNav === 'jadwal' ? 'text-white' : 'text-slate-400'}`} />
            <span>Jadwal Mengajar</span>
          </button>

          {/* Item 3: Pengaturan */}
          <button 
            type="button"
            onClick={() => setActiveNav('pengaturan')}
            className={`w-full rounded-xl px-4 py-3 flex items-center gap-3 font-semibold text-sm transition-all cursor-pointer ${
              activeNav === 'pengaturan'
                ? 'bg-blue-600 text-white shadow-sm'
                : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'
            }`}
          >
            <Settings className={`w-5 h-5 shrink-0 ${activeNav === 'pengaturan' ? 'text-white' : 'text-slate-400'}`} />
            <span>Pengaturan</span>
          </button>

        </div>

        {/* Bottom Help Box: Anchored to the bottom using mt-auto */}
        <div className="p-4 mt-auto border-t border-slate-100">
          <div className="bg-blue-50 rounded-xl p-4 flex flex-col items-center text-center">
            <div className="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mb-2 font-bold text-sm">
              <HelpCircle className="w-4 h-4" />
            </div>
            <span className="text-xs font-bold text-slate-700">Pusat Bantuan</span>
            <p className="text-[10px] text-slate-500 mt-1 mb-3">
              Panduan kurikulum Merdeka & sinkronisasi nilai.
            </p>
            <button 
              type="button"
              className="text-xs font-semibold text-blue-600 hover:underline cursor-pointer"
            >
              Buka Dokumentasi
            </button>
          </div>
        </div>

      </aside>

      {/* ================= 2. MAIN CONTENT AREA ================= */}
      <div className="flex-1 flex flex-col h-full overflow-hidden">
        
        {/* Top Navbar */}
        <header className="h-20 bg-white border-b border-slate-200 flex items-center justify-between px-8 flex-shrink-0 z-10">
          <div className="relative w-96">
            <span className="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
              <Search className="w-4 h-4" />
            </span>
            <input 
              type="text" 
              placeholder="Cari materi, tugas, atau nama siswa..." 
              className="w-full bg-slate-50 border border-slate-200 rounded-full py-2.5 pl-10 pr-4 text-sm focus:ring-2 focus:ring-blue-600 outline-none placeholder:text-slate-400 transition-all font-medium text-slate-700"
            />
          </div>

          <div className="flex items-center gap-6">
            <span className="bg-blue-50 text-blue-700 text-xs font-semibold px-3 py-1.5 rounded-full border border-blue-100">
              TA 2026/2027 - Semester Ganjil
            </span>

            <button 
              type="button"
              className="relative p-2 text-slate-500 hover:text-slate-700 hover:bg-slate-50 rounded-full transition-colors cursor-pointer"
            >
              <Bell className="w-5 h-5" />
              <span className="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-rose-500"></span>
            </button>

            <div className="flex items-center gap-3 pl-2 border-l border-slate-200 cursor-pointer group">
              <div className="w-10 h-10 rounded-full bg-slate-100 border border-slate-200 overflow-hidden shrink-0">
                <img 
                  src="/assets/avatars/guru_cowo.jpg" 
                  alt="Avatar Guru" 
                  className="w-full h-full object-cover"
                  onError={(e) => {
                    e.currentTarget.onerror = null;
                    e.currentTarget.src = "https://ui-avatars.com/api/?name=Budi+Santoso&background=bfdbfe&color=1e3a8a&size=150";
                  }}
                />
              </div>
              <div className="flex flex-col">
                <span className="text-sm font-bold text-slate-800 group-hover:text-blue-600 transition-colors">
                  Budi Santoso, S.Kom.
                </span>
                <span className="text-[10px] text-slate-500">Guru Produktif PPLG</span>
              </div>
            </div>
          </div>
        </header>

        {/* Scrollable Main Content */}
        <main className="flex-1 overflow-y-auto p-8">
          
          {/* Header */}
          <div className="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-6 border-b border-slate-200/60">
            <div>
              <h1 className="text-2xl font-bold text-slate-900 tracking-tight">Daftar Kelas yang Diampu</h1>
              <p className="text-sm text-slate-500 mt-1">
                Kelola aktivitas pembelajaran, materi, tugas, dan presensi untuk rombel aktif semester ini.
              </p>
            </div>
            
            <div className="flex items-center gap-3 shrink-0">
              <button 
                type="button"
                className="px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-sm font-semibold flex items-center gap-2 shadow-xs transition-colors cursor-pointer"
              >
                <Download className="w-4 h-4 text-slate-500" />
                <span>Ekspor Presensi & Nilai</span>
              </button>
              
              <button 
                type="button"
                className="px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold flex items-center gap-2 shadow-sm shadow-blue-500/20 transition-all cursor-pointer"
              >
                <Plus className="w-4 h-4 text-white" />
                <span>Buat Kelas Baru</span>
              </button>
            </div>
          </div>

          {/* Summary Stats Cards */}
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mt-6">
            {summaryStats.map((stat, idx) => {
              const IconComponent = stat.icon;
              return (
                <div 
                  key={idx}
                  className="bg-white rounded-2xl p-5 border border-slate-200 flex items-center gap-4 shadow-sm hover:border-slate-300 transition-all"
                >
                  <div className={`w-12 h-12 rounded-xl ${stat.bg} ${stat.text} flex items-center justify-center shrink-0`}>
                    <IconComponent className="w-6 h-6" />
                  </div>

                  <div className="flex flex-col justify-center">
                    <span className="text-xs font-semibold text-slate-400 uppercase tracking-wider block">
                      {stat.label}
                    </span>
                    
                    <div className="flex items-baseline gap-1.5 mt-1">
                      <span className={`text-2xl font-extrabold leading-none ${stat.highlight ? 'text-amber-600' : 'text-slate-900'}`}>
                        {stat.value}
                      </span>
                      
                      {stat.isSchedule ? (
                        <span className="text-xs font-semibold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-100">
                          {stat.unit}
                        </span>
                      ) : (
                        <span className="text-xs font-medium text-slate-500">
                          {stat.unit}
                        </span>
                      )}
                    </div>
                  </div>
                </div>
              );
            })}
          </div>

          {/* Filter & Tabs Bar */}
          <div className="flex flex-col md:flex-row items-center justify-between gap-4 mt-8 mb-6">
            
            {/* Left Tabs */}
            <div className="flex items-center gap-1.5 bg-slate-100/80 p-1 rounded-2xl border border-slate-200/60 text-xs font-semibold shrink-0">
              <button 
                type="button"
                onClick={() => setActiveTab('all')}
                className={`px-3.5 py-2 rounded-xl transition-all cursor-pointer ${
                  activeTab === 'all' 
                    ? 'bg-blue-600 text-white shadow-xs' 
                    : 'text-slate-600 hover:text-slate-900 hover:bg-white/60'
                }`}
              >
                Semua Kelas (6)
              </button>
              
              <button 
                type="button"
                onClick={() => setActiveTab('today')}
                className={`px-3.5 py-2 rounded-xl transition-all cursor-pointer ${
                  activeTab === 'today' 
                    ? 'bg-blue-600 text-white shadow-xs' 
                    : 'text-slate-600 hover:text-slate-900 hover:bg-white/60'
                }`}
              >
                Jadwal Hari Ini (2)
              </button>
              
              <button 
                type="button"
                onClick={() => setActiveTab('active')}
                className={`px-3.5 py-2 rounded-xl transition-all cursor-pointer ${
                  activeTab === 'active' 
                    ? 'bg-blue-600 text-white shadow-xs' 
                    : 'text-slate-600 hover:text-slate-900 hover:bg-white/60'
                }`}
              >
                Kelas Aktif
              </button>
              
              <button 
                type="button"
                onClick={() => setActiveTab('archive')}
                className={`px-3.5 py-2 rounded-xl transition-all cursor-pointer ${
                  activeTab === 'archive' 
                    ? 'bg-blue-600 text-white shadow-xs' 
                    : 'text-slate-600 hover:text-slate-900 hover:bg-white/60'
                }`}
              >
                Arsip
              </button>
            </div>

            {/* Right Filters */}
            <div className="flex flex-wrap items-center gap-3 w-full md:w-auto">
              <div className="relative flex-1 md:w-56">
                <span className="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                  <Search className="w-3.5 h-3.5" />
                </span>
                <input 
                  type="text" 
                  value={searchQuery}
                  onChange={(e) => setSearchQuery(e.target.value)}
                  placeholder="Filter nama kelas..." 
                  className="w-full bg-white border border-slate-200 rounded-xl py-2 pl-9 pr-3 text-xs focus:ring-2 focus:ring-blue-600 outline-none placeholder:text-slate-400 transition-all font-medium text-slate-700"
                />
              </div>

              <select 
                value={selectedGrade}
                onChange={(e) => setSelectedGrade(e.target.value)}
                className="bg-white border border-slate-200 rounded-xl py-2 px-3 text-xs text-slate-700 font-medium focus:ring-2 focus:ring-blue-600 outline-none cursor-pointer"
              >
                <option value="all">Semua Tingkat</option>
                <option value="X">Kelas X (Sepuluh)</option>
                <option value="XI">Kelas XI (Sebelas)</option>
                <option value="XII">Kelas XII (Duabelas)</option>
              </select>

              <select 
                value={selectedSubject}
                onChange={(e) => setSelectedSubject(e.target.value)}
                className="bg-white border border-slate-200 rounded-xl py-2 px-3 text-xs text-slate-700 font-medium focus:ring-2 focus:ring-blue-600 outline-none cursor-pointer"
              >
                <option value="all">Semua Mapel</option>
                <option value="web">Pemrograman Web</option>
                <option value="db">Basis Data Relasional</option>
                <option value="oop">Pemrograman Berorientasi Objek</option>
              </select>
            </div>

          </div>

          {/* Class Cards Grid */}
          <div className="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
            {classCards.map((card) => {
              return (
                <div 
                  key={card.id}
                  className="bg-white rounded-3xl border border-slate-200 overflow-hidden flex flex-col hover:border-blue-300 hover:shadow-md transition-all group"
                >
                  {/* Top Status Banner */}
                  <div className={`px-5 py-2.5 flex justify-between items-center text-xs border-b ${
                    card.statusType === 'live' 
                      ? 'bg-emerald-50 text-emerald-700 border-emerald-100' 
                      : card.statusType === 'today'
                      ? 'bg-blue-50 text-blue-700 border-blue-100'
                      : 'bg-slate-100 text-slate-600 border-slate-200/80'
                  }`}>
                    <span className="inline-flex items-center gap-1.5 font-bold">
                      <span className={`w-2 h-2 rounded-full ${
                        card.statusType === 'live'
                          ? 'bg-emerald-500 animate-pulse'
                          : card.statusType === 'today'
                          ? 'bg-blue-500'
                          : 'bg-slate-400'
                      }`} />
                      {card.status}
                    </span>
                    <span className="font-medium text-[11px] opacity-80">{card.room}</span>
                  </div>

                  {/* Card Body */}
                  <div className="p-6 flex flex-col flex-1 justify-between">
                    <div>
                      {/* Tag & Code */}
                      <div className="flex items-center justify-between gap-2 mb-3">
                        <span className="px-2.5 py-1 rounded-lg text-xs font-extrabold bg-blue-50 text-blue-700 border border-blue-100">
                          {card.tag}
                        </span>
                        <span className="text-[11px] font-mono text-slate-400 font-semibold">
                          {card.code}
                        </span>
                      </div>

                      <h3 className="text-lg font-bold text-slate-900 group-hover:text-blue-600 leading-snug line-clamp-2 transition-colors">
                        {card.title}
                      </h3>

                      <p className="text-xs text-slate-500 mt-1 line-clamp-2 leading-relaxed">
                        {card.desc}
                      </p>

                      {/* Metrics */}
                      <div className="grid grid-cols-3 gap-2 py-4 my-4 border-y border-slate-100 text-center">
                        <div>
                          <span className="text-[10px] uppercase font-bold text-slate-400 block">Siswa</span>
                          <span className="text-sm font-bold text-slate-800 mt-0.5 block">{card.studentsCount}</span>
                        </div>
                        <div className="border-x border-slate-100">
                          <span className="text-[10px] uppercase font-bold text-slate-400 block">Modul</span>
                          <span className="text-sm font-bold text-slate-800 mt-0.5 block">{card.modulesCount}</span>
                        </div>
                        <div>
                          <span className="text-[10px] uppercase font-bold text-slate-400 block">Tugas</span>
                          <span className="text-sm font-bold text-amber-600 mt-0.5 block">{card.tasksCount}</span>
                        </div>
                      </div>

                      {/* Progress Bar */}
                      <div>
                        <div className="flex justify-between items-center text-xs font-semibold mb-1.5">
                          <span className="text-slate-600">Progres Pembelajaran</span>
                          <span className="text-blue-600 font-bold">{card.progress}%</span>
                        </div>
                        <div className="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                          <div 
                            className="bg-blue-600 h-2 rounded-full transition-all duration-300" 
                            style={{ width: `${card.progress}%` }} 
                          />
                        </div>
                      </div>
                    </div>

                    {/* Class Action Buttons: Symmetrical 50:50 grid with py-2.5 */}
                    <div className="mt-6 pt-4 border-t border-slate-100 grid grid-cols-2 gap-3 w-full">
                      <button
                        type="button"
                        className="w-full py-2.5 px-3 bg-slate-50 hover:bg-blue-50 text-slate-700 hover:text-blue-700 font-semibold text-xs rounded-xl border border-slate-200 hover:border-blue-200 transition-colors text-center cursor-pointer flex items-center justify-center"
                      >
                        Kelola Nilai & Absen
                      </button>
                      
                      <button
                        type="button"
                        className="w-full py-2.5 px-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs rounded-xl shadow-xs transition-colors text-center flex items-center justify-center gap-1.5 cursor-pointer"
                      >
                        <span>Masuk Kelas</span>
                        <ChevronRight className="w-3.5 h-3.5" />
                      </button>
                    </div>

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
