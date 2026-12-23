<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio Belajar Siswa - SMK Mutuharjo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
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
    <script src="https://unpkg.com/react@18/umd/react.production.min.js"></script>
    <script src="https://unpkg.com/react-dom@18/umd/react-dom.production.min.js"></script>
    <script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>
    @include('partials.animations')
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
  Check: ({ className = "w-3.5 h-3.5 inline mr-1" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2.5}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M5 13l4 4L19 7" />
    </svg>
  ),
  Star: ({ className = "w-3.5 h-3.5 text-amber-500 fill-amber-500 inline" }) => (
    <svg className={className} viewBox="0 0 24 24" stroke="currentColor" strokeWidth={1}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z" />
    </svg>
  ),
  Copy: ({ className = "w-3.5 h-3.5 inline mr-1.5" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
    </svg>
  ),
  ExternalLink: ({ className = "w-3.5 h-3.5 inline ml-1" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
    </svg>
  )
};

function StudentPortfolioApp() {
  const [activeFilter, setActiveFilter] = useState('Semua');
  const [copied, setCopied] = useState(false);

  const handleCopyLink = () => {
    navigator.clipboard?.writeText(window.location.href);
    setCopied(true);
    setTimeout(() => setCopied(false), 2200);
  };

  // 8 Realistic Vocational Portfolio Items
  const portfolioItems = [
    {
      id: 1,
      type: 'Tugas',
      subject: 'Pemrograman Web',
      status: 'Nilai 95 • Tuntas',
      title: 'Halaman Profil Sekolah Responsif',
      description: 'Implementasi layout modern berbasis CSS Flexbox & Grid dengan navigasi mobile off-canvas.',
      tags: ['HTML5', 'Tailwind CSS', '100% Mobile Ready'],
      verification: '✓ Terverifikasi Pengajar',
      btnLabel: 'Lihat Berkas'
    },
    {
      id: 2,
      type: 'Tugas',
      subject: 'Basis Data & SQL',
      status: 'Nilai 92 • Tuntas',
      title: 'Perancangan Database Perpustakaan',
      description: 'Skema Entity Relationship Diagram (ERD) lengkap dengan stored procedure, trigger, dan relasi tabel.',
      tags: ['MySQL Relational DB', '3NF Normalized', 'ERD Schema'],
      verification: '✓ Terverifikasi Pengajar',
      btnLabel: 'Lihat Berkas'
    },
    {
      id: 3,
      type: 'Proyek',
      subject: 'PPLG Capstone',
      status: 'Nilai 95 • Tuntas',
      title: 'Sistem Antrean Puskesmas (KlinikLink)',
      description: 'Aplikasi pemanggilan nomor antrean klinik berbasis web dengan notifikasi realtime.',
      tags: ['Laravel 10', 'MySQL', 'WebSocket Broadcast'],
      verification: '✓ Terverifikasi Guru & Mitra',
      btnLabel: 'Demo Proyek'
    },
    {
      id: 4,
      type: 'Proyek',
      subject: 'Pemrograman Web',
      status: 'Nilai 90 • Tuntas',
      title: 'Portal Manajemen Inventaris Lab PPLG',
      description: 'Sistem pencatatan peminjaman perangkat lab komputer dengan QR code dan laporan otomatis.',
      tags: ['Laravel Blade', 'Tailwind CSS', 'CRUD'],
      verification: '✓ Terverifikasi Guru',
      btnLabel: 'Demo Proyek'
    },
    {
      id: 5,
      type: 'Kuis',
      subject: 'Logika Matematika',
      status: 'Nilai 80 • Tuntas',
      title: 'Kuis Modul 1: Logika & Tabel Kebenaran',
      description: 'Evaluasi pemahaman operator konjungsi, disjungsi, implikasi, dan negasi pernyataan.',
      tags: ['5 Soal', 'Pilihan Ganda'],
      verification: '✓ Terverifikasi Pengajar',
      btnLabel: 'Lihat Hasil'
    },
    {
      id: 6,
      type: 'Kuis',
      subject: 'Basis Data & SQL',
      status: 'Nilai 88 • Tuntas',
      title: 'Kuis Modul 2: Normalisasi & Query SQL',
      description: 'Pengujian kemampuan menulis query SELECT, JOIN, serta penerapan Primary & Foreign Key.',
      tags: ['10 Soal', 'Praktik SQL'],
      verification: '✓ Terverifikasi Pengajar',
      btnLabel: 'Lihat Hasil'
    },
    {
      id: 7,
      type: 'Sertifikat',
      subject: 'LSP P1 SMK Mutuharjo',
      status: 'Terverifikasi',
      title: 'Dasar-Dasar HTML - Kelas X',
      description: 'Dinyatakan kompeten pada materi dasar HTML5, struktur semantik dokumen web, dan praktik formulir.',
      tags: ['HTML5', 'Semantik Web', 'Lulus 100%'],
      verification: '✓ Terverifikasi Otomatis',
      btnLabel: 'Lihat Sertifikat',
      certUrl: '/siswa/sertifikat/dasar-html'
    },
    {
      id: 8,
      type: 'Sertifikat',
      subject: 'Kurikulum SMK Mutuharjo',
      status: 'Terverifikasi',
      title: 'Dasar-Dasar CSS & Flexbox',
      description: 'Kelulusan penuh modul tata letak halaman web responsif dan arsitektur box model.',
      tags: ['CSS Flexbox', 'Responsive UI', 'Lulus 100%'],
      verification: '✓ Terverifikasi Otomatis',
      btnLabel: 'Lihat Sertifikat',
      certUrl: '/siswa/sertifikat/dasar-css'
    }
  ];

  const filteredItems = portfolioItems.filter(item => {
    if (activeFilter === 'Semua') return true;
    return item.type === activeFilter;
  });

  const getCategoryPill = (type) => {
    switch (type) {
      case 'Tugas':
        return 'bg-blue-50 text-blue-600';
      case 'Proyek':
        return 'bg-purple-50 text-purple-600';
      case 'Kuis':
        return 'bg-amber-50 text-amber-700';
      case 'Sertifikat':
        return 'bg-emerald-50 text-emerald-700';
      default:
        return 'bg-slate-100 text-slate-700';
    }
  };

  return (
    <div className="min-h-screen bg-slate-50 text-slate-800 flex flex-col font-sans selection:bg-blue-600 selection:text-white">
      
      {/* ========================================================= */}
      {/* TOP HEADER BAR (Full Width, Sticky White)                */}
      {/* ========================================================= */}
      <header className="h-16 bg-white border-b border-slate-200 px-6 flex justify-between items-center sticky top-0 z-30">
        
        {/* Left Side: Back & Brand */}
        <div className="flex items-center gap-4">
          <a
            href="/profil#portofolio"
            className="bg-slate-50 hover:bg-slate-100 text-slate-700 text-xs font-medium px-3 py-2 rounded-lg border border-slate-200 transition-colors flex items-center"
          >
            <Icons.ArrowLeft />
            <span>Kembali ke Profil Siswa</span>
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
              <a href="#portofolio" className="bg-blue-600 text-white font-semibold rounded-lg px-3 py-2 shadow-xs transition-colors">
                Portofolio Belajar
              </a>
              <a href="#riwayat" className="px-3 py-2 rounded-lg text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition-colors">
                Riwayat Belajar
              </a>
              <a href="#jadwal" className="px-3 py-2 rounded-lg text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition-colors">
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
          
          {/* --- A. HERO BANNER --- */}
          <div className="bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 text-white rounded-3xl p-7 shadow-sm relative overflow-hidden">
            <div className="relative z-10">
              <span className="bg-white/15 text-[10px] font-bold tracking-wider uppercase px-3 py-1 rounded-full inline-block mb-3 border border-white/20">
                DASHBOARD SISWA PPLG
              </span>
              <h1 className="text-3xl font-extrabold mb-2 tracking-tight">
                Hi, Rizky Pratama
              </h1>
              <p className="text-sm text-blue-100 max-w-2xl mb-5 leading-relaxed">
                Kumpulan karya terbaik dan progres belajarmu selama di SMK Mutuharjo. Terus kembangkan keterampilan teknologi untuk masa depan industri.
              </p>
              <div className="flex flex-wrap gap-3">
                <button
                  type="button"
                  className="bg-white hover:bg-slate-50 text-blue-600 font-semibold text-xs px-4 py-2.5 rounded-xl shadow-xs transition-all cursor-pointer"
                >
                  Lihat Nilai Terverifikasi
                </button>
                <button
                  type="button"
                  onClick={handleCopyLink}
                  className="bg-white/10 hover:bg-white/20 border border-white/30 text-white font-semibold text-xs px-4 py-2.5 rounded-xl transition-all flex items-center cursor-pointer"
                >
                  <Icons.Copy />
                  <span>{copied ? 'Tautan Disalin!' : 'Salin Tautan Portofolio'}</span>
                </button>
              </div>
            </div>

            {/* Subtle background glow */}
            <div className="absolute right-0 top-0 -mt-12 -mr-12 w-96 h-96 rounded-full bg-white/10 blur-3xl pointer-events-none"></div>
          </div>

          {/* --- B. 3-COLUMN SUMMARY STATS ROW --- */}
          <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div className="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col gap-1 shadow-2xs">
              <span className="text-[10px] font-bold text-slate-400 tracking-wider uppercase font-mono">
                MODUL SELESAI
              </span>
              <div className="text-2xl font-extrabold text-slate-900 mt-0.5">
                14 Modul
              </div>
              <span className="text-xs text-emerald-600 font-medium flex items-center mt-1">
                <Icons.Check />
                <span>70% kurikulum selesai</span>
              </span>
            </div>

            <div className="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col gap-1 shadow-2xs">
              <span className="text-[10px] font-bold text-slate-400 tracking-wider uppercase font-mono">
                RATA-RATA NILAI
              </span>
              <div className="text-2xl font-extrabold text-slate-900 mt-0.5">
                88.5
              </div>
              <span className="text-xs text-emerald-600 font-medium flex items-center mt-1">
                <Icons.Check />
                <span>Predikat Sangat Baik (A)</span>
              </span>
            </div>

            <div className="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col gap-1 shadow-2xs">
              <span className="text-[10px] font-bold text-slate-400 tracking-wider uppercase font-mono">
                PORTOFOLIO TERAKREDITASI
              </span>
              <div className="text-2xl font-extrabold text-slate-900 mt-0.5">
                8 Item
              </div>
              <span className="text-xs text-emerald-600 font-medium flex items-center mt-1">
                <Icons.Check />
                <span>Terverifikasi Guru & LSP</span>
              </span>
            </div>
          </div>

          {/* --- C. PORTFOLIO COLLECTION HEADER & FILTER TABS --- */}
          <div className="space-y-4">
            <div className="flex flex-col sm:flex-row sm:items-end justify-between gap-2">
              <div>
                <h2 className="text-lg font-bold text-slate-900 tracking-tight">
                  Koleksi Portofolio Siswa
                </h2>
                <p className="text-xs text-slate-500 mt-0.5">
                  Arsip terpadu tugas kejuruan, proyek aplikasi, kuis evaluasi, dan sertifikat kompetensi.
                </p>
              </div>
              <span className="text-xs font-semibold text-slate-500 whitespace-nowrap">
                Menampilkan {filteredItems.length} hasil
              </span>
            </div>

            {/* Filter Pill Bar */}
            <div className="flex flex-wrap gap-2">
              {[
                { key: 'Semua', label: 'Semua' },
                { key: 'Tugas', label: 'Tugas (2)' },
                { key: 'Proyek', label: 'Proyek (2)' },
                { key: 'Kuis', label: 'Kuis (2)' },
                { key: 'Sertifikat', label: 'Sertifikat (2)' }
              ].map((tab) => (
                <button
                  key={tab.key}
                  type="button"
                  onClick={() => setActiveFilter(tab.key)}
                  className={`rounded-full px-4 py-1.5 text-xs transition-all cursor-pointer ${
                    activeFilter === tab.key
                      ? 'bg-blue-600 text-white font-semibold shadow-xs'
                      : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-100 font-medium'
                  }`}
                >
                  {tab.label}
                </button>
              ))}
            </div>
          </div>

          {/* --- D. 3-COLUMN PORTFOLIO CARDS GRID --- */}
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            {filteredItems.map((item) => (
              <div
                key={item.id}
                className="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col justify-between gap-4 hover:shadow-md transition-shadow duration-200"
              >
                {/* Top Meta */}
                <div className="flex items-center justify-between gap-2 flex-wrap">
                  <div className="flex items-center gap-2">
                    <span className={`text-[10px] font-bold px-2 py-0.5 rounded-md ${getCategoryPill(item.type)}`}>
                      {item.type}
                    </span>
                    <span className="text-[11px] text-slate-500 font-medium">
                      {item.subject}
                    </span>
                  </div>
                  <span className="bg-emerald-50 text-emerald-700 text-[11px] font-semibold px-2.5 py-0.5 rounded-full border border-emerald-100">
                    {item.status}
                  </span>
                </div>

                {/* Middle Content */}
                <div className="flex flex-col gap-1.5">
                  <h3 className="font-bold text-slate-900 text-base leading-snug">
                    {item.title}
                  </h3>
                  <p className="text-xs text-slate-500 leading-relaxed">
                    {item.description}
                  </p>
                  
                  {/* Tech / Skill Tags */}
                  <div className="flex flex-wrap gap-1.5 mt-2">
                    {item.tags.map((tag, idx) => (
                      <span
                        key={idx}
                        className="bg-blue-50/70 text-blue-600 text-[10px] font-medium px-2 py-0.5 rounded-md border border-blue-100/60"
                      >
                        {tag}
                      </span>
                    ))}
                  </div>
                </div>

                {/* Bottom Footer */}
                <div className="pt-3 border-t border-slate-100 flex flex-col gap-3">
                  <span className="text-[11px] text-emerald-600 font-medium flex items-center">
                    <Icons.Check />
                    <span>{item.verification}</span>
                  </span>
                  <div className="flex items-center gap-2">
                    <button
                      type="button"
                      className="flex-1 border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs font-semibold px-3 py-2 rounded-xl transition-colors cursor-pointer"
                    >
                      Detail
                    </button>
                    {item.type === 'Sertifikat' && item.certUrl ? (
                      <a
                        href={item.certUrl}
                        className="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-3 py-2 rounded-xl transition-all shadow-xs cursor-pointer text-center"
                      >
                        {item.btnLabel}
                      </a>
                    ) : (
                      <button
                        type="button"
                        className="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-3 py-2 rounded-xl transition-all shadow-xs cursor-pointer"
                      >
                        {item.btnLabel}
                      </button>
                    )}
                  </div>
                </div>
              </div>
            ))}
          </div>

        </main>

      </div>
    </div>
  );
}


        const root = ReactDOM.createRoot(document.getElementById('root'));
        root.render(<StudentPortfolioApp />);
    </script>
    @endverbatim
</body>
</html>