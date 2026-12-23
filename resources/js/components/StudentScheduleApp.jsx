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
  Clock: ({ className = "w-3.5 h-3.5 text-blue-100 shrink-0" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
    </svg>
  ),
  MapPin: ({ className = "w-3.5 h-3.5 text-slate-400 shrink-0" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
      <path strokeLinecap="round" strokeLinejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
    </svg>
  ),
  Calendar: ({ className = "w-4 h-4 text-white shrink-0" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
    </svg>
  ),
  Star: ({ className = "w-3.5 h-3.5 text-amber-500 fill-amber-500 inline" }) => (
    <svg className={className} viewBox="0 0 24 24" stroke="currentColor" strokeWidth={1}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z" />
    </svg>
  )
};

export default function StudentScheduleApp() {
  const [selectedDay, setSelectedDay] = useState('Semua');

  // Today's classes (Kamis, 19 November 2026)
  const todayClasses = [
    {
      id: 'today-1',
      time: '07.30 - 09.30 WIB',
      status: 'Selesai',
      statusClass: 'bg-white/20 text-white',
      title: 'Dasar-Dasar Database',
      room: 'Lab Komputer 02',
      teacher: 'Bpk. Hendra Gunawan'
    },
    {
      id: 'today-2',
      time: '10.00 - 12.00 WIB',
      status: 'Sedang Berlangsung',
      statusClass: 'bg-emerald-400 text-slate-900 font-bold',
      title: 'Pemrograman Web Dasar',
      room: 'Lab Komputer 02',
      teacher: 'Bpk. Hendra Gunawan'
    },
    {
      id: 'today-3',
      time: '13.00 - 15.00 WIB',
      status: 'Berikutnya',
      statusClass: 'bg-amber-300 text-slate-900 font-bold',
      title: 'Bahasa Inggris',
      room: 'Ruang Teori X-2',
      teacher: 'Ibu Rina Kusuma, S.Pd'
    }
  ];

  // Full Weekly Schedule (Senin - Jumat)
  const weeklySchedule = [
    {
      day: 'Senin',
      isToday: false,
      classes: [
        {
          time: '07.30 - 09.30 WIB',
          subject: 'Matematika Terapan & Logika',
          teacher: 'Dra. Sri Wahyuni, M.Pd',
          room: 'Ruang Teori X-2',
          category: 'Mapel Umum'
        },
        {
          time: '10.00 - 12.00 WIB',
          subject: 'Pemrograman Web Dasar',
          teacher: 'Bpk. Hendra Gunawan',
          room: 'Lab Komputer 02',
          category: 'PPLG'
        },
        {
          time: '13.00 - 15.00 WIB',
          subject: 'Pendidikan Pancasila',
          teacher: 'Ibu Siti Rahmawati, S.Pd',
          room: 'Ruang Teori X-2',
          category: 'Mapel Umum'
        }
      ]
    },
    {
      day: 'Selasa',
      isToday: false,
      classes: [
        {
          time: '07.30 - 10.00 WIB',
          subject: 'PBO (Java Dasar)',
          teacher: 'Bpk. Budi Santoso, S.Kom',
          room: 'Lab Komputer 03',
          category: 'PPLG'
        },
        {
          time: '10.15 - 12.15 WIB',
          subject: 'Bahasa Indonesia',
          teacher: 'Bpk. Agus Pratama, S.Pd',
          room: 'Ruang Teori X-2',
          category: 'Mapel Umum'
        },
        {
          time: '13.00 - 15.00 WIB',
          subject: 'Informatika & Jaringan Dasar',
          teacher: 'Bpk. Hendra Gunawan',
          room: 'Lab Cisco & Jaringan',
          category: 'PPLG'
        }
      ]
    },
    {
      day: 'Rabu',
      isToday: false,
      classes: [
        {
          time: '07.30 - 10.00 WIB',
          subject: 'Dasar Desain Grafis & UI',
          teacher: 'Ibu Nadia Putri, S.Ds',
          room: 'Studio Multimedia 01',
          category: 'PPLG'
        },
        {
          time: '10.15 - 12.15 WIB',
          subject: 'Pendidikan Agama Islam',
          teacher: 'Bpk. Ahmad Fauzi, S.Ag',
          room: 'Ruang Teori X-2',
          category: 'Mapel Umum'
        },
        {
          time: '13.00 - 15.00 WIB',
          subject: 'PJOK',
          teacher: 'Bpk. Dedi Kurniawan, S.Pd',
          room: 'Lapangan Utama',
          category: 'Mapel Umum'
        }
      ]
    },
    {
      day: 'Kamis',
      isToday: true,
      classes: [
        {
          time: '07.30 - 09.30 WIB',
          subject: 'Dasar-Dasar Database',
          teacher: 'Bpk. Hendra Gunawan',
          room: 'Lab Komputer 02',
          category: 'PPLG'
        },
        {
          time: '10.00 - 12.00 WIB',
          subject: 'Pemrograman Web Dasar',
          teacher: 'Bpk. Hendra Gunawan',
          room: 'Lab Komputer 02',
          category: 'PPLG'
        },
        {
          time: '13.00 - 15.00 WIB',
          subject: 'Bahasa Inggris',
          teacher: 'Ibu Rina Kusuma, S.Pd',
          room: 'Ruang Teori X-2',
          category: 'Mapel Umum'
        }
      ]
    },
    {
      day: 'Jumat',
      isToday: false,
      classes: [
        {
          time: '07.30 - 09.30 WIB',
          subject: 'Projek IPAS',
          teacher: 'Ibu Dewi Lestari, S.Si',
          room: 'Ruang Teori X-2',
          category: 'Mapel Umum'
        },
        {
          time: '09.45 - 11.30 WIB',
          subject: 'Bimbingan Praktikum PPLG',
          teacher: 'Bpk. Hendra Gunawan',
          room: 'Lab Komputer 02',
          category: 'PPLG'
        }
      ]
    }
  ];

  const daysList = ['Semua', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];

  const filteredDays =
    selectedDay === 'Semua'
      ? weeklySchedule
      : weeklySchedule.filter(item => item.day === selectedDay);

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
              <a href="/profil#riwayat" className="px-3 py-2 rounded-lg text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition-colors">
                Riwayat Belajar
              </a>
              <a href="/siswa/jadwal-pelajaran" className="bg-blue-600 text-white font-semibold rounded-lg px-3 py-2 shadow-xs transition-colors">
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
        <main className="flex-1 bg-slate-50 p-6 md:p-8 flex flex-col gap-8 overflow-y-auto">
          
          {/* ========================================================= */}
          {/* SECTION 1: JADWAL HARI INI (TOP INFO HIGHLIGHT)           */}
          {/* ========================================================= */}
          <div className="bg-gradient-to-r from-blue-600 via-indigo-600 to-blue-700 text-white rounded-3xl p-6 shadow-sm flex flex-col gap-5 relative overflow-hidden">
            
            {/* Header Row */}
            <div className="flex flex-col md:flex-row justify-between items-start md:items-center gap-2 relative z-10">
              <div>
                <span className="bg-white/15 text-[10px] font-bold tracking-wider uppercase px-3 py-1 rounded-full inline-block mb-2">
                  JADWAL HARI INI
                </span>
                <h1 className="text-2xl font-bold">
                  Kamis, 19 November 2026
                </h1>
              </div>
              <div className="bg-white/10 border border-white/20 px-4 py-2 rounded-xl text-xs font-medium backdrop-blur-xs">
                3 Mata Pelajaran • 07.30 - 15.00 WIB
              </div>
            </div>

            {/* Today's Classes Grid */}
            <div className="grid grid-cols-1 md:grid-cols-3 gap-4 relative z-10">
              {todayClasses.map(cls => (
                <div
                  key={cls.id}
                  className="bg-white/10 backdrop-blur-sm border border-white/20 rounded-2xl p-4 flex flex-col gap-2 hover:bg-white/15 transition-colors"
                >
                  <div className="flex items-center justify-between gap-2">
                    <span className="text-xs font-semibold text-blue-100 flex items-center gap-1.5 font-mono">
                      <Icons.Clock />
                      <span>{cls.time}</span>
                    </span>
                    <span className={`text-[10px] px-2.5 py-0.5 rounded-full ${cls.statusClass}`}>
                      {cls.status}
                    </span>
                  </div>
                  <h3 className="text-base font-bold text-white mt-1 leading-snug">
                    {cls.title}
                  </h3>
                  <p className="text-xs text-blue-100">
                    {cls.room} • {cls.teacher}
                  </p>
                </div>
              ))}
            </div>

            {/* Background decorative glow */}
            <div className="absolute right-0 top-0 -mt-10 -mr-10 w-80 h-80 rounded-full bg-white/10 blur-3xl pointer-events-none"></div>
          </div>

          {/* ========================================================= */}
          {/* SECTION 2: JADWAL PELAJARAN MINGGUAN (SENIN - JUMAT)      */}
          {/* ========================================================= */}
          <div className="flex flex-col gap-5">
            
            {/* Header Row & Day Filter Pills */}
            <div className="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
              <div>
                <h2 className="text-xl font-bold text-slate-900">
                  Jadwal Pelajaran Mingguan
                </h2>
                <p className="text-xs text-slate-500 mt-0.5">
                  Daftar lengkap jadwal tatap muka Senin s/d Jumat • Kelas X RPL 1.
                </p>
              </div>

              {/* Day Filter Pills */}
              <div className="flex flex-wrap gap-2">
                {daysList.map(day => (
                  <button
                    key={day}
                    type="button"
                    onClick={() => setSelectedDay(day)}
                    className={`rounded-full px-4 py-1.5 text-xs font-semibold shadow-xs transition-colors cursor-pointer ${
                      selectedDay === day
                        ? 'bg-blue-600 text-white'
                        : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 font-medium'
                    }`}
                  >
                    {day}
                  </button>
                ))}
              </div>
            </div>

            {/* Weekly Schedule Day Cards */}
            <div className="flex flex-col gap-5">
              {filteredDays.map(daySchedule => (
                <div
                  key={daySchedule.day}
                  className={`bg-white rounded-2xl overflow-hidden transition-all ${
                    daySchedule.isToday
                      ? 'border-2 border-blue-500 shadow-sm'
                      : 'border border-slate-200'
                  }`}
                >
                  {/* Day Card Header */}
                  <div className="px-6 py-4 bg-slate-50/70 border-b border-slate-100 flex justify-between items-center">
                    <div className="flex items-center">
                      <span className="text-base font-bold text-slate-900">
                        {daySchedule.day}
                      </span>
                      {daySchedule.isToday && (
                        <span className="bg-blue-600 text-white text-[10px] font-bold px-2.5 py-0.5 rounded-full ml-2">
                          Hari Ini
                        </span>
                      )}
                    </div>
                    <span className="text-xs text-slate-500 font-medium">
                      {daySchedule.classes.length} Mata Pelajaran
                    </span>
                  </div>

                  {/* Class Rows inside Day Card */}
                  <div className="divide-y divide-slate-100">
                    {daySchedule.classes.map((item, idx) => (
                      <div
                        key={idx}
                        className="px-6 py-4 flex flex-col md:flex-row md:items-center justify-between gap-3 hover:bg-slate-50/50 transition-colors"
                      >
                        {/* Left: Time pill & Subject/Teacher */}
                        <div className="flex items-center gap-4">
                          <span className="bg-blue-50 text-blue-700 font-semibold text-xs px-3 py-1.5 rounded-xl w-36 text-center shrink-0 font-mono">
                            {item.time}
                          </span>
                          <div>
                            <h4 className="text-sm font-bold text-slate-900 leading-snug">
                              {item.subject}
                            </h4>
                            <p className="text-xs text-slate-500 mt-0.5">
                              {item.teacher}
                            </p>
                          </div>
                        </div>

                        {/* Right: Room badge & Category pill */}
                        <div className="flex items-center gap-3">
                          <span className="text-xs text-slate-600 flex items-center gap-1.5">
                            <Icons.MapPin />
                            <span>{item.room}</span>
                          </span>
                          <span
                            className={`text-[11px] font-semibold px-2.5 py-0.5 rounded-full ${
                              item.category === 'PPLG'
                                ? 'bg-blue-50 text-blue-600'
                                : 'bg-slate-100 text-slate-600'
                            }`}
                          >
                            {item.category}
                          </span>
                        </div>
                      </div>
                    ))}
                  </div>

                </div>
              ))}
            </div>

          </div>

        </main>

      </div>
    </div>
  );
}
