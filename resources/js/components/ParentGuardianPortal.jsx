import React, { useState } from 'react';

export default function ParentGuardianPortal() {
  const [activeMenu, setActiveMenu] = useState('ringkasan');
  const [subjectFilter, setSubjectFilter] = useState('Semua');

  // Data 4 Peta Pemahaman Materi Anak
  const subjectsData = [
    {
      id: 1,
      title: 'Pemrograman Web Dasar',
      teacher: 'Bpk. Hendra Gunawan',
      status: 'Sangat Paham',
      progress: '92%',
      scoreLabel: '92% • Nilai 95',
      insight: 'Rizky sangat menguasai struktur HTML5 dan layout CSS Flexbox. Tugas praktik selalu dikumpulkan tepat waktu dengan hasil rapi.'
    },
    {
      id: 2,
      title: 'Dasar-Dasar Database',
      teacher: 'Bpk. Hendra Gunawan',
      status: 'Sangat Paham',
      progress: '88%',
      scoreLabel: '88% • Nilai 90',
      insight: 'Memahami konsep tabel, relasi, dan perancangan ERD dengan baik. Saat ini sedang mempelajari tahap normalisasi database.'
    },
    {
      id: 3,
      title: 'PBO (Java Dasar)',
      teacher: 'Bpk. Budi Santoso, S.Kom',
      status: 'Sangat Paham',
      progress: '85%',
      scoreLabel: '85% • Nilai 88',
      insight: 'Cukup lancar memahami konsep Class & Object. Aktif bertanya saat sesi praktikum di Lab Komputer.'
    },
    {
      id: 4,
      title: 'Matematika Terapan & Logika',
      teacher: 'Dra. Sri Wahyuni, M.Pd',
      status: 'Perlu Pendampingan',
      progress: '72%',
      scoreLabel: '72% • Nilai 80',
      insight: 'Sudah lulus KKM (75), namun masih sempat keliru pada soal negasi pernyataan di Kuis Modul 1. Disarankan mengulang latihan tabel kebenaran di rumah.'
    }
  ];

  const filteredSubjects = subjectsData.filter((item) => {
    if (subjectFilter === 'Semua') return true;
    return item.status === subjectFilter;
  });

  return (
    <div className="min-h-screen bg-slate-50 text-slate-800 antialiased font-sans flex flex-col">
      {/* ================= TOP HEADER BAR ================= */}
      <header className="h-16 bg-white border-b border-slate-200 px-6 flex justify-between items-center sticky top-0 z-30 shadow-xs">
        {/* Left Side */}
        <div className="flex items-center gap-4">
          <a
            href="/"
            className="bg-slate-50 hover:bg-slate-100 text-slate-700 text-xs font-medium px-3.5 py-2 rounded-xl border border-slate-200 transition-colors flex items-center gap-1.5"
          >
            <svg className="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth="2.5">
              <path strokeLinecap="round" strokeLinejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span>Kembali ke Beranda</span>
          </a>

          <div className="h-6 w-px bg-slate-200 hidden sm:block"></div>

          {/* Brand Block */}
          <div className="flex items-center gap-3">
            <div className="bg-blue-600 h-9 w-9 rounded-xl flex items-center justify-center text-white shadow-sm shrink-0">
              {/* Graduation Cap SVG */}
              <svg className="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z" />
              </svg>
            </div>
            <div className="flex flex-col">
              <span className="text-sm font-bold text-slate-900 leading-tight">SMK Mutuharjo</span>
              <span className="text-[10px] font-bold text-blue-600 uppercase tracking-wider">Portal Wali Murid</span>
            </div>
          </div>
        </div>

        {/* Right Side */}
        <div className="flex items-center gap-3">
          <div className="text-right hidden sm:block">
            <div className="flex items-center justify-end gap-2">
              <span className="text-sm font-bold text-slate-900">Bpk. Agus Pratama</span>
              <span className="bg-blue-50 text-blue-600 text-[10px] font-semibold px-2 py-0.5 rounded-full">
                Wali Murid
              </span>
            </div>
            <p className="text-[11px] text-slate-500">
              Orang Tua dari: <span className="font-semibold text-slate-700">Rizky Pratama</span> (X RPL 1 • NISN 0081234567)
            </p>
          </div>

          <div className="h-9 w-9 rounded-full bg-slate-900 text-white font-bold text-xs flex items-center justify-center shadow-xs">
            AP
          </div>
        </div>
      </header>

      {/* ================= MAIN SHELL ================= */}
      <div className="flex-1 flex flex-col md:flex-row w-full max-w-[1600px] mx-auto">
        {/* 1. LEFT SIDEBAR */}
        <aside className="w-full md:w-60 bg-white border-r border-slate-200 min-h-[calc(100vh-4rem)] p-4 flex flex-col justify-between shrink-0">
          <div>
            <div className="text-[10px] font-bold text-slate-400 tracking-wider mb-3 px-2 uppercase">
              MENU WALI MURID
            </div>

            <nav className="flex flex-col gap-1 text-xs font-medium">
              {/* Ringkasan Anak */}
              <button
                type="button"
                onClick={() => setActiveMenu('ringkasan')}
                className={`w-full text-left rounded-xl px-3 py-2.5 flex items-center gap-2.5 transition-all ${
                  activeMenu === 'ringkasan'
                    ? 'bg-blue-600 text-white font-semibold shadow-sm'
                    : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'
                }`}
              >
                <svg className="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth="2">
                  <path strokeLinecap="round" strokeLinejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                </svg>
                <span>Ringkasan Anak</span>
              </button>

              {/* Pemahaman & Nilai */}
              <button
                type="button"
                onClick={() => setActiveMenu('pemahaman')}
                className={`w-full text-left rounded-xl px-3 py-2.5 flex items-center gap-2.5 transition-all ${
                  activeMenu === 'pemahaman'
                    ? 'bg-blue-600 text-white font-semibold shadow-sm'
                    : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'
                }`}
              >
                <svg className="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth="2">
                  <path strokeLinecap="round" strokeLinejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
                <span>Pemahaman & Nilai</span>
              </button>

              {/* Kehadiran & Jadwal */}
              <button
                type="button"
                onClick={() => setActiveMenu('kehadiran')}
                className={`w-full text-left rounded-xl px-3 py-2.5 flex items-center gap-2.5 transition-all ${
                  activeMenu === 'kehadiran'
                    ? 'bg-blue-600 text-white font-semibold shadow-sm'
                    : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'
                }`}
              >
                <svg className="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth="2">
                  <path strokeLinecap="round" strokeLinejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span>Kehadiran & Jadwal</span>
              </button>

              {/* Tugas & Kuis Anak */}
              <button
                type="button"
                onClick={() => setActiveMenu('tugas')}
                className={`w-full text-left rounded-xl px-3 py-2.5 flex items-center justify-between transition-all ${
                  activeMenu === 'tugas'
                    ? 'bg-blue-600 text-white font-semibold shadow-sm'
                    : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'
                }`}
              >
                <div className="flex items-center gap-2.5">
                  <svg className="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth="2">
                    <path strokeLinecap="round" strokeLinejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                  </svg>
                  <span>Tugas & Kuis Anak</span>
                </div>
                <span className={`text-[10px] font-bold px-2 py-0.5 rounded-full ${
                  activeMenu === 'tugas' ? 'bg-white/20 text-white' : 'bg-amber-100 text-amber-700'
                }`}>
                  2 Aktif
                </span>
              </button>

              {/* Catatan Wali Kelas */}
              <button
                type="button"
                onClick={() => setActiveMenu('catatan')}
                className={`w-full text-left rounded-xl px-3 py-2.5 flex items-center justify-between transition-all ${
                  activeMenu === 'catatan'
                    ? 'bg-blue-600 text-white font-semibold shadow-sm'
                    : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'
                }`}
              >
                <div className="flex items-center gap-2.5">
                  <svg className="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth="2">
                    <path strokeLinecap="round" strokeLinejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                  </svg>
                  <span>Catatan Wali Kelas</span>
                </div>
                <span className="h-2 w-2 rounded-full bg-blue-600"></span>
              </button>
            </nav>
          </div>

          {/* Bottom Contact Card */}
          <div className="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 flex flex-col gap-1.5 mt-6">
            <span className="text-[10px] font-bold text-slate-400 uppercase tracking-wider">
              WALI KELAS X RPL 1
            </span>
            <div className="text-xs font-bold text-slate-900 leading-snug">
              Bpk. Budi Santoso, S.Kom
            </div>
            <div className="text-[11px] text-slate-500">
              Respon cepat jam kerja
            </div>
            <a
              href="tel:#"
              className="w-full mt-1.5 bg-white hover:bg-blue-50 border border-blue-200 text-blue-600 text-xs font-semibold py-2 rounded-xl flex items-center justify-center gap-1.5 transition-colors shadow-2xs"
            >
              <svg className="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth="2">
                <path strokeLinecap="round" strokeLinejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
              </svg>
              <span>Hubungi Wali Kelas</span>
            </a>
          </div>
        </aside>

        {/* 2. MAIN CONTENT AREA */}
        <main className="flex-1 bg-slate-50 p-6 md:p-8 flex flex-col gap-6 overflow-y-auto">
          {/* --- A. HERO BANNER --- */}
          <section className="bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 text-white rounded-3xl px-7 py-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-5 shadow-sm h-auto">
            <div className="flex-1">
              <h1 className="text-2xl font-bold mb-1.5">
                Pemantauan Belajar: Rizky Pratama
              </h1>
              <p className="text-xs md:text-sm text-blue-100 leading-relaxed max-w-2xl">
                Kelas X RPL 1 (PPLG) • Rizky aktif menyelesaikan 14 dari 20 modul dengan rata-rata nilai 88.5. Ada 1 mata pelajaran yang disarankan untuk sedikit latihan tambahan.
              </p>
            </div>
            <button
              type="button"
              className="bg-white hover:bg-blue-50 text-blue-600 font-semibold text-xs px-4 py-2.5 rounded-xl flex items-center gap-2 shrink-0 shadow-sm transition-colors cursor-pointer"
            >
              <svg className="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth="2">
                <path strokeLinecap="round" strokeLinejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
              </svg>
              <span>Unduh Laporan Bulanan (PDF)</span>
            </button>
          </section>

          {/* --- B. 4-COLUMN SUMMARY STATS ROW --- */}
          <section className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            {/* Card 1 */}
            <div className="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col gap-1.5 shadow-sm">
              <span className="text-[10px] font-bold uppercase text-slate-400 tracking-wider">
                TINGKAT PEMAHAMAN
              </span>
              <div className="text-2xl font-bold text-slate-900">86%</div>
              <div className="text-xs text-emerald-600 font-medium flex items-center gap-1 mt-0.5">
                <svg className="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth="2.5">
                  <path strokeLinecap="round" strokeLinejoin="round" d="M5 13l4 4L19 7" />
                </svg>
                <span>Paham di 5 dari 6 mapel</span>
              </div>
            </div>

            {/* Card 2 */}
            <div className="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col gap-1.5 shadow-sm">
              <span className="text-[10px] font-bold uppercase text-slate-400 tracking-wider">
                RATA-RATA NILAI
              </span>
              <div className="text-2xl font-bold text-slate-900">88.5</div>
              <div className="text-xs text-emerald-600 font-medium flex items-center gap-1 mt-0.5">
                <svg className="w-3.5 h-3.5 shrink-0 fill-emerald-500 text-emerald-500" viewBox="0 0 20 20">
                  <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                </svg>
                <span>Predikat Sangat Baik (KKM 75)</span>
              </div>
            </div>

            {/* Card 3 */}
            <div className="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col gap-1.5 shadow-sm">
              <span className="text-[10px] font-bold uppercase text-slate-400 tracking-wider">
                KEHADIRAN SEMESTER
              </span>
              <div className="text-2xl font-bold text-slate-900">96%</div>
              <div className="text-xs text-blue-600 font-medium flex items-center gap-1 mt-0.5">
                <svg className="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth="2">
                  <path strokeLinecap="round" strokeLinejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>46 Hadir • 2 Izin • 0 Alpa</span>
              </div>
            </div>

            {/* Card 4 */}
            <div className="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col gap-1.5 shadow-sm">
              <span className="text-[10px] font-bold uppercase text-slate-400 tracking-wider">
                TUGAS & KUIS AKTIF
              </span>
              <div className="text-2xl font-bold text-slate-900">2 Menunggu</div>
              <div className="text-xs text-amber-600 font-medium flex items-center gap-1 mt-0.5">
                <svg className="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth="2">
                  <path strokeLinecap="round" strokeLinejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>1 Tugas tenggat H-2</span>
              </div>
            </div>
          </section>

          {/* --- C. PETA PEMAHAMAN MATERI ANAK --- */}
          <section className="flex flex-col gap-4">
            {/* Header + Segmented Filter Pill */}
            <div className="flex flex-col md:flex-row justify-between items-start md:items-center gap-3">
              <div>
                <h2 className="text-base font-bold text-slate-900">
                  Peta Pemahaman Materi Anak
                </h2>
                <p className="text-xs text-slate-500">
                  Ringkasan seberapa baik Rizky memahami tiap mata pelajaran berdasarkan hasil kuis dan tugas.
                </p>
              </div>

              {/* Segmented Filter Pills */}
              <div className="bg-white border border-slate-200 p-1 rounded-full flex items-center gap-1 shadow-2xs">
                <button
                  type="button"
                  onClick={() => setSubjectFilter('Semua')}
                  className={`rounded-full px-3.5 py-1 text-xs transition-all ${
                    subjectFilter === 'Semua'
                      ? 'bg-blue-600 text-white font-semibold shadow-xs'
                      : 'text-slate-600 hover:bg-slate-100 font-medium'
                  }`}
                >
                  Semua (4)
                </button>
                <button
                  type="button"
                  onClick={() => setSubjectFilter('Sangat Paham')}
                  className={`rounded-full px-3.5 py-1 text-xs transition-all ${
                    subjectFilter === 'Sangat Paham'
                      ? 'bg-blue-600 text-white font-semibold shadow-xs'
                      : 'text-slate-600 hover:bg-slate-100 font-medium'
                  }`}
                >
                  Sangat Paham (3)
                </button>
                <button
                  type="button"
                  onClick={() => setSubjectFilter('Perlu Pendampingan')}
                  className={`rounded-full px-3.5 py-1 text-xs transition-all ${
                    subjectFilter === 'Perlu Pendampingan'
                      ? 'bg-blue-600 text-white font-semibold shadow-xs'
                      : 'text-slate-600 hover:bg-slate-100 font-medium'
                  }`}
                >
                  Perlu Pendampingan (1)
                </button>
              </div>
            </div>

            {/* 2-Column Subject Understanding Grid */}
            <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
              {filteredSubjects.map((item) => {
                const isMastered = item.status === 'Sangat Paham';
                return (
                  <div
                    key={item.id}
                    className="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col gap-3.5 shadow-sm hover:border-slate-300 transition-all"
                  >
                    {/* Top Row */}
                    <div className="flex justify-between items-start gap-2">
                      <div>
                        <h3 className="font-bold text-slate-900 text-base leading-snug">
                          {item.title}
                        </h3>
                        <p className="text-xs text-slate-500 mt-0.5">{item.teacher}</p>
                      </div>

                      {/* Mastery Badge */}
                      <span
                        className={`text-[11px] font-semibold px-2.5 py-0.5 rounded-full shrink-0 border ${
                          isMastered
                            ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
                            : 'bg-amber-50 text-amber-700 border-amber-200'
                        }`}
                      >
                        {item.status}
                      </span>
                    </div>

                    {/* Progress Bar Section */}
                    <div>
                      <div className="flex justify-between text-xs mb-1.5">
                        <span className="text-slate-500 font-medium">Penguasaan Materi</span>
                        <span className="font-bold text-slate-800">{item.scoreLabel}</span>
                      </div>
                      <div className="h-2 w-full bg-slate-100 rounded-full overflow-hidden">
                        <div
                          className={`h-full rounded-full transition-all duration-500 ${
                            isMastered ? 'bg-emerald-500' : 'bg-amber-500'
                          }`}
                          style={{ width: item.progress }}
                        ></div>
                      </div>
                    </div>

                    {/* Parent-Friendly Insight Box */}
                    <div className="bg-slate-50 rounded-xl p-3.5 border border-slate-100 flex items-start gap-2.5 text-xs text-slate-600 leading-relaxed">
                      <svg
                        className="w-4 h-4 text-blue-500 shrink-0 mt-0.5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        strokeWidth="2"
                      >
                        <path
                          strokeLinecap="round"
                          strokeLinejoin="round"
                          d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                        />
                      </svg>
                      <p>{item.insight}</p>
                    </div>
                  </div>
                );
              })}
            </div>
          </section>

          {/* --- D. TWO-COLUMN BOTTOM SECTION --- */}
          <section className="grid grid-cols-1 lg:grid-cols-2 gap-5">
            {/* Left Card: Tugas & Kuis yang Perlu Diingatkan */}
            <div className="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col gap-4 shadow-sm">
              <div className="flex justify-between items-center">
                <div className="flex items-center gap-2.5">
                  <div className="w-8 h-8 rounded-xl bg-amber-50 border border-amber-100 flex items-center justify-center text-amber-600 shrink-0">
                    <svg className="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth="2">
                      <path strokeLinecap="round" strokeLinejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                  </div>
                  <h3 className="font-bold text-slate-900 text-sm">
                    Tugas & Kuis yang Perlu Diingatkan
                  </h3>
                </div>
                <span className="text-xs text-slate-400 font-medium">2 Menunggu</span>
              </div>

              {/* Item 1 */}
              <div className="bg-red-50/40 border border-red-100 rounded-xl p-4 flex flex-col gap-1.5">
                <div className="flex justify-between items-center">
                  <span className="bg-red-100 text-red-700 text-[10px] font-bold px-2 py-0.5 rounded-md">
                    Tenggat: H-2
                  </span>
                  <span className="text-[11px] text-slate-500 font-medium">Tugas Praktikum</span>
                </div>
                <div className="text-sm font-bold text-slate-900 mt-0.5">
                  Praktik UI/UX Slicing (Pemrograman Web)
                </div>
                <div className="text-xs text-slate-500">
                  Batas: Sabtu, 21 Nov 2026, 23:59 WIB • <span className="text-red-600 font-medium">Belum dikumpulkan</span>
                </div>
              </div>

              {/* Item 2 */}
              <div className="bg-slate-50 border border-slate-100 rounded-xl p-4 flex flex-col gap-1.5">
                <div className="flex justify-between items-center">
                  <span className="bg-amber-100 text-amber-700 text-[10px] font-bold px-2 py-0.5 rounded-md">
                    Siap Dikerjakan
                  </span>
                  <span className="text-[11px] text-slate-500 font-medium">Kuis Modul</span>
                </div>
                <div className="text-sm font-bold text-slate-900 mt-0.5">
                  Kuis Modul 2: Normalisasi & Query SQL
                </div>
                <div className="text-xs text-slate-500">
                  Durasi 15 Menit • KKM 75
                </div>
              </div>
            </div>

            {/* Right Card: Catatan Terbaru dari Guru & Wali Kelas */}
            <div className="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col gap-4 shadow-sm">
              <div className="flex justify-between items-center">
                <div className="flex items-center gap-2.5">
                  <div className="w-8 h-8 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center text-blue-600 shrink-0">
                    <svg className="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth="2">
                      <path strokeLinecap="round" strokeLinejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                  </div>
                  <h3 className="font-bold text-slate-900 text-sm">
                    Catatan Terbaru dari Guru & Wali Kelas
                  </h3>
                </div>
                <span className="text-xs text-slate-400 font-medium">Semester Ganjil</span>
              </div>

              {/* Note 1 */}
              <div className="bg-slate-50 border border-slate-100 rounded-xl p-4 flex flex-col gap-2">
                <div className="flex justify-between items-center">
                  <div className="flex items-center gap-2.5">
                    <div className="w-7 h-7 rounded-full bg-blue-600 text-white font-bold text-[10px] flex items-center justify-center">
                      HG
                    </div>
                    <div>
                      <div className="text-xs font-bold text-slate-900 leading-tight">
                        Bpk. Hendra Gunawan
                      </div>
                      <div className="text-[10px] text-slate-500">Guru Produktif PPLG</div>
                    </div>
                  </div>
                  <span className="text-[11px] text-slate-400 font-medium">16 Nov 2026</span>
                </div>
                <p className="text-xs text-slate-600 italic leading-relaxed pl-9">
                  "Proyek halaman profil HTML5 Rizky sangat rapi dan responsif. Pertahankan konsistensi belajarnya di rumah."
                </p>
              </div>

              {/* Note 2 */}
              <div className="bg-slate-50 border border-slate-100 rounded-xl p-4 flex flex-col gap-2">
                <div className="flex justify-between items-center">
                  <div className="flex items-center gap-2.5">
                    <div className="w-7 h-7 rounded-full bg-slate-800 text-white font-bold text-[10px] flex items-center justify-center">
                      BS
                    </div>
                    <div>
                      <div className="text-xs font-bold text-slate-900 leading-tight">
                        Bpk. Budi Santoso, S.Kom
                      </div>
                      <div className="text-[10px] text-slate-500">Wali Kelas X RPL 1</div>
                    </div>
                  </div>
                  <span className="text-[11px] text-slate-400 font-medium">12 Nov 2026</span>
                </div>
                <p className="text-xs text-slate-600 italic leading-relaxed pl-9">
                  "Kehadiran Rizky sangat baik bulan ini. Mohon bantu ingatkan untuk persiapan UTS mulai 25 November mendatang."
                </p>
              </div>
            </div>
          </section>
        </main>
      </div>
    </div>
  );
}
