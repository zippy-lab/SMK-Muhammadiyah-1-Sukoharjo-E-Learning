import React, { useState } from 'react';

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
  Search: ({ className = "w-4 h-4 text-slate-400" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
    </svg>
  ),
  Clock: ({ className = "w-3.5 h-3.5 text-slate-400 shrink-0" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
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
  ),
  BookOpen: ({ className = "w-4 h-4 text-blue-600" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
    </svg>
  )
};

export default function StudentLearningHistoryApp() {
  const [statusFilter, setStatusFilter] = useState('Semua');
  const [searchQuery, setSearchQuery] = useState('');

  // 6 Realistic Learning History Cards
  const learningCards = [
    {
      id: 1,
      category: 'PPLG',
      status: 'Sedang Dipelajari',
      title: 'Dasar-Dasar Database Kelas X',
      teacher: 'Bpk. Hendra Gunawan',
      timeLabel: 'Terakhir dibuka: Hari ini, 08:15',
      lastTopic: 'Modul 2: Normalisasi Tabel',
      progressCompleted: 13,
      progressTotal: 20,
      progressPercent: 65,
      isCompleted: false
    },
    {
      id: 2,
      category: 'Mapel Umum',
      status: 'Sedang Dipelajari',
      title: 'Matematika Terapan & Logika',
      teacher: 'Dra. Sri Wahyuni, M.Pd',
      timeLabel: 'Terakhir dibuka: Kemarin, 14:20',
      lastTopic: 'Modul 1: Operator Logika',
      progressCompleted: 4,
      progressTotal: 6,
      progressPercent: 67,
      isCompleted: false
    },
    {
      id: 3,
      category: 'PPLG',
      status: 'Sedang Dipelajari',
      title: 'PBO (Java Dasar)',
      teacher: 'Bpk. Budi Santoso, S.Kom',
      timeLabel: 'Terakhir dibuka: 2 hari lalu',
      lastTopic: 'Modul 3: Class & Object',
      progressCompleted: 6,
      progressTotal: 12,
      progressPercent: 50,
      isCompleted: false
    },
    {
      id: 4,
      category: 'PPLG',
      status: 'Selesai',
      title: 'Dasar-Dasar HTML - Kelas X',
      teacher: 'Bpk. Hendra Gunawan',
      timeLabel: 'Selesai pada: 10 Nov 2026',
      lastTopic: 'Semua 15 Materi & 2 Kuis tuntas',
      progressCompleted: 15,
      progressTotal: 15,
      progressPercent: 100,
      isCompleted: true
    },
    {
      id: 5,
      category: 'PPLG',
      status: 'Selesai',
      title: 'Dasar-Dasar CSS & Flexbox',
      teacher: 'Bpk. Hendra Gunawan',
      timeLabel: 'Selesai pada: 14 Nov 2026',
      lastTopic: 'Semua 12 Materi & 3 Kuis tuntas',
      progressCompleted: 12,
      progressTotal: 12,
      progressPercent: 100,
      isCompleted: true
    },
    {
      id: 6,
      category: 'Mapel Umum',
      status: 'Selesai',
      title: 'Pendidikan Pancasila',
      teacher: 'Ibu Siti Rahmawati, S.Pd',
      timeLabel: 'Selesai pada: 05 Nov 2026',
      lastTopic: 'Semua 10 Materi & 1 Kuis tuntas',
      progressCompleted: 10,
      progressTotal: 10,
      progressPercent: 100,
      isCompleted: true
    }
  ];

  // Filtering Logic
  const filteredCards = learningCards.filter(item => {
    const matchesFilter =
      statusFilter === 'Semua' || item.status === statusFilter;
    const matchesSearch =
      item.title.toLowerCase().includes(searchQuery.toLowerCase()) ||
      item.teacher.toLowerCase().includes(searchQuery.toLowerCase()) ||
      item.category.toLowerCase().includes(searchQuery.toLowerCase());
    return matchesFilter && matchesSearch;
  });

  const countInProgress = learningCards.filter(c => c.status === 'Sedang Dipelajari').length;
  const countCompleted = learningCards.filter(c => c.status === 'Selesai').length;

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
            <div className="bg-blue-600 h-9 w-9 rounded-xl flex items-center justify-center shadow-xs">
              <Icons.GraduationCap className="w-5 h-5 text-white" />
            </div>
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
              <span className="bg-teal-50 text-teal-700 border border-teal-200 text-[10px] font-bold px-2 py-0.5 rounded-full">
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
      <div className="flex-1 flex flex-col md:flex-row">
        
        {/* 1. LEFT SIDEBAR */}
        <aside className="w-full md:w-56 bg-white border-r border-slate-200 p-4 flex flex-col justify-between shrink-0">
          <div>
            <div className="text-[10px] font-bold text-slate-400 tracking-wider mb-3 px-2 uppercase">
              MENU SISWA
            </div>
            <nav className="flex flex-col gap-1 text-sm font-medium">
              <a href="/profil" className="px-3 py-2 rounded-lg text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition-colors">
                Profil Saya
              </a>
              <a href="/profil#portofolio" className="px-3 py-2 rounded-lg text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition-colors">
                Portofolio Belajar
              </a>
              <a href="/siswa/riwayat-belajar" className="bg-blue-600 text-white font-semibold rounded-lg px-3 py-2 shadow-xs transition-colors">
                Riwayat Belajar
              </a>
              <a href="/siswa/beranda" className="px-3 py-2 rounded-lg text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition-colors">
                Jadwal Pelajaran
              </a>
              <a href="#tugas" className="px-3 py-2 rounded-lg text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition-colors flex items-center justify-between">
                <span>Tugas & Ujian</span>
                <span className="bg-amber-100 text-amber-700 text-[10px] font-bold px-2 py-0.5 rounded-full">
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
        <main className="flex-1 bg-slate-50 p-6 md:p-8 flex flex-col gap-6 overflow-y-auto">
          
          {/* --- A. PAGE HEADER & QUICK RESUME BANNER --- */}
          <div className="flex flex-col gap-4">
            <div>
              <h1 className="text-2xl font-bold text-slate-900">Riwayat Belajar</h1>
              <p className="text-xs text-slate-500 mt-1">
                Akses kembali seluruh pembelajaran yang sedang berjalan maupun yang sudah kamu selesaikan.
              </p>
            </div>

            {/* Quick Resume Banner */}
            <div className="bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-3xl p-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 shadow-sm relative overflow-hidden">
              <div className="relative z-10">
                <span className="bg-white/15 text-[10px] font-bold tracking-wider uppercase px-3 py-1 rounded-full inline-block mb-2">
                  TERAKHIR DIBUKA • HARI INI, 08:15 WIB
                </span>
                <h2 className="text-2xl font-bold mb-1">
                  Dasar-Dasar Database Kelas X
                </h2>
                <p className="text-xs text-blue-100">
                  Terakhir di: <span className="font-semibold text-white">Modul 2 • Normalisasi Tabel & Relasi</span> (13 dari 20 Materi selesai)
                </p>
              </div>
              <button
                type="button"
                className="relative z-10 bg-white text-blue-600 hover:bg-blue-50 font-semibold text-xs px-5 py-3 rounded-xl shrink-0 shadow-xs transition-colors cursor-pointer flex items-center gap-1.5"
              >
                <span>Lanjutkan Belajar</span>
                <Icons.ArrowRight />
              </button>

              {/* Background ambient circle */}
              <div className="absolute right-0 top-0 -mt-8 -mr-8 w-64 h-64 rounded-full bg-white/10 blur-2xl pointer-events-none"></div>
            </div>
          </div>

          {/* --- B. 3-COLUMN SUMMARY STATS ROW --- */}
          <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
            
            {/* Stat 1 */}
            <div className="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col gap-1 shadow-2xs">
              <span className="text-[10px] font-bold text-slate-400 tracking-wider uppercase font-mono">
                SEDANG DIPELAJARI
              </span>
              <div className="text-2xl font-extrabold text-slate-900 mt-0.5">
                3 Pembelajaran
              </div>
              <span className="text-xs text-blue-600 font-medium flex items-center gap-1 mt-1">
                <Icons.BookOpen className="w-3.5 h-3.5 text-blue-600" />
                <span>Aktif semester ini</span>
              </span>
            </div>

            {/* Stat 2 */}
            <div className="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col gap-1 shadow-2xs">
              <span className="text-[10px] font-bold text-slate-400 tracking-wider uppercase font-mono">
                SELESAI DIPELAJARI
              </span>
              <div className="text-2xl font-extrabold text-slate-900 mt-0.5">
                3 Pembelajaran
              </div>
              <span className="text-xs text-emerald-600 font-medium flex items-center gap-1 mt-1">
                <Icons.CheckCircle />
                <span>✓ Dapat dibuka ulang kapan saja</span>
              </span>
            </div>

            {/* Stat 3 */}
            <div className="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col gap-1 shadow-2xs">
              <span className="text-[10px] font-bold text-slate-400 tracking-wider uppercase font-mono">
                TOTAL MATERI DIBACA
              </span>
              <div className="text-2xl font-extrabold text-slate-900 mt-0.5">
                68 Materi
              </div>
              <span className="text-xs text-slate-500 font-medium flex items-center gap-1 mt-1">
                <Icons.Clock className="w-3.5 h-3.5 text-slate-400" />
                <span>Termasuk 8 kuis & praktikum</span>
              </span>
            </div>

          </div>

          {/* --- C. FILTER TABS & SEARCH BAR --- */}
          <div className="flex flex-col md:flex-row justify-between items-start md:items-center gap-3 pt-1">
            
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
                Semua ({learningCards.length})
              </button>
              <button
                type="button"
                onClick={() => setStatusFilter('Sedang Dipelajari')}
                className={`rounded-full px-4 py-1.5 text-xs font-semibold shadow-xs transition-colors cursor-pointer ${
                  statusFilter === 'Sedang Dipelajari'
                    ? 'bg-blue-600 text-white'
                    : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 font-medium'
                }`}
              >
                Sedang Dipelajari ({countInProgress})
              </button>
              <button
                type="button"
                onClick={() => setStatusFilter('Selesai')}
                className={`rounded-full px-4 py-1.5 text-xs font-semibold shadow-xs transition-colors cursor-pointer ${
                  statusFilter === 'Selesai'
                    ? 'bg-blue-600 text-white'
                    : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 font-medium'
                }`}
              >
                Selesai ({countCompleted})
              </button>
            </div>

            {/* Search Input */}
            <div className="relative w-full md:w-72">
              <span className="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <Icons.Search />
              </span>
              <input
                type="text"
                value={searchQuery}
                onChange={(e) => setSearchQuery(e.target.value)}
                placeholder="Cari judul pembelajaran atau guru..."
                className="w-full pl-9 pr-4 py-2 bg-white border border-slate-200 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 shadow-2xs"
              />
            </div>

          </div>

          {/* --- D. 3-COLUMN LEARNING HISTORY CARDS GRID --- */}
          {filteredCards.length === 0 ? (
            <div className="bg-white rounded-2xl border border-slate-200 p-12 text-center flex flex-col items-center justify-center">
              <div className="w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center text-slate-400 mb-3">
                <Icons.Search className="w-6 h-6" />
              </div>
              <h3 className="text-sm font-bold text-slate-800">Tidak ada pembelajaran yang cocok</h3>
              <p className="text-xs text-slate-500 mt-1 max-w-sm">
                Coba sesuaikan kata kunci pencarian atau ubah tab filter kategori di atas.
              </p>
            </div>
          ) : (
            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
              {filteredCards.map((item) => (
                <div
                  key={item.id}
                  className="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col justify-between gap-4 hover:shadow-md transition-shadow"
                >
                  <div className="flex flex-col gap-3">
                    
                    {/* Top Row: Category pill & Status badge */}
                    <div className="flex items-center justify-between gap-2 flex-wrap">
                      <span
                        className={`text-[10px] font-bold px-2 py-0.5 rounded-md ${
                          item.category === 'PPLG'
                            ? 'bg-blue-50 text-blue-600'
                            : 'bg-slate-100 text-slate-600'
                        }`}
                      >
                        {item.category}
                      </span>
                      <span
                        className={`text-[11px] font-semibold px-2.5 py-0.5 rounded-full ${
                          item.isCompleted
                            ? 'bg-emerald-50 text-emerald-700'
                            : 'bg-amber-50 text-amber-700'
                        }`}
                      >
                        {item.isCompleted ? '✓ Selesai' : 'Sedang Dipelajari'}
                      </span>
                    </div>

                    {/* Middle Content */}
                    <div>
                      <h3 className="font-bold text-slate-900 text-base leading-snug">
                        {item.title}
                      </h3>
                      <p className="text-xs text-slate-500 mt-1">
                        Pengampu: <span className="text-slate-700 font-medium">{item.teacher}</span>
                      </p>
                    </div>

                    {/* Last Activity Box */}
                    <div className="bg-slate-50 rounded-xl p-3 border border-slate-100">
                      <div className="flex items-center gap-1.5 text-[11px] text-slate-400">
                        {item.isCompleted ? (
                          <Icons.CheckCircle className="w-3.5 h-3.5 text-emerald-600 shrink-0" />
                        ) : (
                          <Icons.Clock className="w-3.5 h-3.5 text-slate-400 shrink-0" />
                        )}
                        <span>{item.timeLabel}</span>
                      </div>
                      <p className="text-xs font-medium text-slate-700 truncate mt-1">
                        {item.lastTopic}
                      </p>
                    </div>

                    {/* Progress Section */}
                    <div>
                      <div className="flex justify-between text-[11px] font-medium mb-1.5">
                        <span className="text-slate-500">
                          {item.progressCompleted} / {item.progressTotal} Materi
                        </span>
                        <span className={item.isCompleted ? 'text-emerald-600 font-bold' : 'text-blue-600 font-bold'}>
                          {item.progressPercent}%
                        </span>
                      </div>
                      <div className="h-2 bg-slate-100 rounded-full overflow-hidden">
                        <div
                          className={`h-full rounded-full transition-all duration-300 ${
                            item.isCompleted ? 'bg-emerald-500' : 'bg-blue-600'
                          }`}
                          style={{ width: `${item.progressPercent}%` }}
                        ></div>
                      </div>
                    </div>

                  </div>

                  {/* Bottom Action Row */}
                  <div className="pt-3 border-t border-slate-100">
                    {item.isCompleted ? (
                      <button
                        type="button"
                        className="w-full bg-white hover:bg-blue-50 border border-blue-200 text-blue-600 text-xs font-semibold py-2.5 rounded-xl transition-colors cursor-pointer text-center"
                      >
                        Buka Kembali Materi
                      </button>
                    ) : (
                      <button
                        type="button"
                        className="w-full bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold py-2.5 rounded-xl transition-all shadow-xs cursor-pointer text-center flex items-center justify-center gap-1.5"
                      >
                        <span>Lanjutkan Belajar</span>
                        <Icons.ArrowRight />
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
