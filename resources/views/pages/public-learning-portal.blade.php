<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SMK Mutuharjo Learning Portal</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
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

    <!-- React, ReactDOM, Babel (Zero External Library Dependencies) -->
    <script src="https://unpkg.com/react@18/umd/react.production.min.js"></script>
    <script src="https://unpkg.com/react-dom@18/umd/react-dom.production.min.js"></script>
    <script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>
    @include('partials.animations')
</head>
<body class="bg-slate-50 font-sans antialiased text-slate-800">
    <div id="root"></div>

@verbatim
    <script type="text/babel">
        const { useState, useEffect } = React;

        // RAW INLINE SVG COMPONENTS
        const RawIcons = {
            GraduationCap: () => (
                <svg className="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                    <path strokeLinecap="round" strokeLinejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
                    <path strokeLinecap="round" strokeLinejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                    <path strokeLinecap="round" strokeLinejoin="round" d="M12 14v7" />
                </svg>
            ),
            Search: () => (
                <svg className="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                    <path strokeLinecap="round" strokeLinejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            ),
            Book: () => (
                <svg className="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                    <path strokeLinecap="round" strokeLinejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            ),
            ArrowRight: () => (
                <svg className="w-4 h-4 ml-1 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                    <path strokeLinecap="round" strokeLinejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            ),
            ChevronDown: () => (
                <svg className="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                    <path strokeLinecap="round" strokeLinejoin="round" d="M19 9l-7 7-7-7" />
                </svg>
            )
        };

        function PublicPortalApp() {
            // Determine initial page from URL path or query
            const getInitialPage = () => {
                const path = window.location.pathname;
                if (path.includes('mata-pelajaran')) return 'mapel';
                if (path.includes('berita-kegiatan')) return 'berita';
                if (path.includes('panduan-portal')) return 'panduan';
                if (path.includes('profil-sekolah')) return 'profil';
                const params = new URLSearchParams(window.location.search);
                const pageParam = params.get('page');
                if (pageParam && ['profil', 'mapel', 'berita', 'panduan'].includes(pageParam)) {
                    return pageParam;
                }
                return 'profil';
            };

            // Navigation state: 'profil' | 'mapel' | 'berita' | 'panduan'
            const [activePage, setActivePage] = useState(getInitialPage());

            // Filters
            const [mapelFilter, setMapelFilter] = useState('Semua');
            const [mapelSearch, setMapelSearch] = useState('');
            const [beritaFilter, setBeritaFilter] = useState('Semua');

            // FAQ state
            const [openFaq, setOpenFaq] = useState(null);

            const toggleFaq = (idx) => {
                setOpenFaq(openFaq === idx ? null : idx);
            };

            const courses = [
                {
                    id: 1,
                    title: 'Dasar-Dasar Database Kelas X',
                    category: 'PPLG',
                    teacher: 'Pengampu: Bpk. Hendra Gunawan',
                    stats: '35 Materi · 0 Kuis',
                    color: 'bg-blue-50 text-blue-700'
                },
                {
                    id: 2,
                    title: 'Dasar-Dasar CSS - Kelas X',
                    category: 'PPLG',
                    teacher: 'Pengampu: Bpk. Hendra Gunawan',
                    stats: '24 Materi · 3 Kuis',
                    color: 'bg-blue-50 text-blue-700'
                },
                {
                    id: 3,
                    title: 'Dasar-Dasar HTML - Kelas X',
                    category: 'PPLG',
                    teacher: 'Pengampu: Bpk. Hendra Gunawan',
                    stats: '[JML] Materi · [JML] Kuis',
                    color: 'bg-blue-50 text-blue-700'
                },
                {
                    id: 4,
                    title: 'Matematika Terapan & Logika',
                    category: 'Umum',
                    teacher: 'Pengampu: Dra. Sri Wahyuni, M.Pd',
                    stats: '[JML] Materi · [JML] Kuis',
                    color: 'bg-slate-100 text-slate-700'
                },
                {
                    id: 5,
                    title: 'Pendidikan Pancasila',
                    category: 'Umum',
                    teacher: 'Pengampu: Siti Rahmawati, S.Pd',
                    stats: '[JML] Materi · [JML] Kuis',
                    color: 'bg-slate-100 text-slate-700'
                },
                {
                    id: 6,
                    title: 'Administrasi Server Jaringan',
                    category: 'TJKT',
                    teacher: 'Pengampu: Bpk. Hendra Gunawan',
                    stats: '[JML] Materi · [JML] Kuis',
                    color: 'bg-purple-50 text-purple-700'
                }
            ];

            const filteredCourses = courses.filter(c => {
                const matchesCat = mapelFilter === 'Semua' || c.category === mapelFilter;
                const matchesSearch = c.title.toLowerCase().includes(mapelSearch.toLowerCase()) || c.teacher.toLowerCase().includes(mapelSearch.toLowerCase());
                return matchesCat && matchesSearch;
            });

            const newsArticles = [
                {
                    id: 1,
                    tag: 'Berita',
                    date: '[TANGGAL]',
                    title: '[JUDUL BERITA 1]',
                    summary: '[RINGKASAN SINGKAT]',
                },
                {
                    id: 2,
                    tag: 'Kegiatan',
                    date: '[TANGGAL]',
                    title: '[JUDUL BERITA 2]',
                    summary: '[RINGKASAN SINGKAT]',
                },
                {
                    id: 3,
                    tag: 'Prestasi',
                    date: '[TANGGAL]',
                    title: '[JUDUL BERITA 3]',
                    summary: '[RINGKASAN SINGKAT]',
                },
                {
                    id: 4,
                    tag: 'Pengumuman',
                    date: '[TANGGAL]',
                    title: '[JUDUL BERITA 4]',
                    summary: '[RINGKASAN SINGKAT]',
                },
                {
                    id: 5,
                    tag: 'Kegiatan',
                    date: '[TANGGAL]',
                    title: '[JUDUL BERITA 5]',
                    summary: '[RINGKASAN SINGKAT]',
                },
                {
                    id: 6,
                    tag: 'Berita',
                    date: '[TANGGAL]',
                    title: '[JUDUL BERITA 6]',
                    summary: '[RINGKASAN SINGKAT]',
                }
            ];

            const filteredNews = newsArticles.filter(item => {
                if (beritaFilter === 'Semua') return true;
                return item.tag.toLowerCase() === beritaFilter.toLowerCase();
            });

            return (
                <div className="min-h-screen bg-slate-50 flex flex-col font-sans text-slate-800 antialiased selection:bg-blue-600 selection:text-white">
                    
                    {/* ================= SHARED HEADER ================= */}
                    <header className="bg-white/95 backdrop-blur-md border-b border-slate-100 shadow-2xs flex justify-between items-center px-8 py-4 sticky top-0 z-50">
                        {/* Left: Brand */}
                        <a 
                            href="/"
                            className="flex items-center gap-3 cursor-pointer group"
                        >
                            <div className="w-10 h-10 rounded-2xl bg-blue-600 text-white flex items-center justify-center shadow-md shadow-blue-500/20 group-hover:scale-105 transition-transform">
                                <RawIcons.GraduationCap />
                            </div>
                            <div>
                                <h2 className="font-black text-sm tracking-tight text-slate-900 leading-tight">SMK Mutuharjo</h2>
                                <p className="text-[10px] font-bold text-blue-600 tracking-wider uppercase">LEARNING PORTAL</p>
                            </div>
                        </a>

                        {/* Center: Nav links */}
                        <nav className="hidden md:flex items-center gap-8">
                            <a
                                href="/"
                                className="text-sm font-medium text-slate-600 hover:text-slate-900 transition-colors"
                            >
                                Beranda
                            </a>
                            <button
                                type="button"
                                onClick={() => setActivePage('mapel')}
                                className={`text-sm transition-colors cursor-pointer ${
                                    activePage === 'mapel' ? 'font-bold text-blue-600' : 'font-medium text-slate-600 hover:text-slate-900'
                                }`}
                            >
                                Mata Pelajaran
                            </button>
                            <button
                                type="button"
                                onClick={() => setActivePage('profil')}
                                className={`text-sm transition-colors cursor-pointer ${
                                    activePage === 'profil' ? 'font-bold text-blue-600' : 'font-medium text-slate-600 hover:text-slate-900'
                                }`}
                            >
                                Profil Sekolah
                            </button>
                            <button
                                type="button"
                                onClick={() => setActivePage('berita')}
                                className={`text-sm transition-colors cursor-pointer ${
                                    activePage === 'berita' ? 'font-bold text-blue-600' : 'font-medium text-slate-600 hover:text-slate-900'
                                }`}
                            >
                                Berita & Kegiatan
                            </button>
                        </nav>

                        {/* Right: Search & Login */}
                        <div className="flex items-center gap-3">
                            <button 
                                type="button"
                                onClick={() => setActivePage('mapel')}
                                className="p-2 text-slate-500 hover:text-slate-800 hover:bg-slate-50 rounded-full transition cursor-pointer"
                                title="Cari"
                            >
                                <RawIcons.Search />
                            </button>
                            <a
                                href="/login"
                                className="px-5 py-2 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white text-xs font-bold rounded-xl shadow-xs shadow-blue-500/20 transition-all cursor-pointer"
                            >
                                Login
                            </a>
                        </div>
                    </header>

                    {/* Mobile Navigation bar */}
                    <div className="md:hidden bg-white border-b border-slate-100 px-4 py-2 flex items-center justify-around text-xs font-semibold overflow-x-auto gap-2">
                        <a href="/" className="px-3 py-1.5 rounded-lg whitespace-nowrap text-slate-600">Beranda</a>
                        <button
                            onClick={() => setActivePage('mapel')}
                            className={`px-3 py-1.5 rounded-lg whitespace-nowrap ${activePage === 'mapel' ? 'bg-blue-50 text-blue-600 font-bold' : 'text-slate-600'}`}
                        >
                            Mata Pelajaran
                        </button>
                        <button
                            onClick={() => setActivePage('profil')}
                            className={`px-3 py-1.5 rounded-lg whitespace-nowrap ${activePage === 'profil' ? 'bg-blue-50 text-blue-600 font-bold' : 'text-slate-600'}`}
                        >
                            Profil
                        </button>
                        <button
                            onClick={() => setActivePage('berita')}
                            className={`px-3 py-1.5 rounded-lg whitespace-nowrap ${activePage === 'berita' ? 'bg-blue-50 text-blue-600 font-bold' : 'text-slate-600'}`}
                        >
                            Berita
                        </button>
                        <button
                            onClick={() => setActivePage('panduan')}
                            className={`px-3 py-1.5 rounded-lg whitespace-nowrap ${activePage === 'panduan' ? 'bg-blue-50 text-blue-600 font-bold' : 'text-slate-600'}`}
                        >
                            Panduan
                        </button>
                    </div>

                    {/* ================= MAIN CONTENT ================= */}
                    <main className="flex-1">

                        {/* ================= VIEW 1: PROFIL SEKOLAH ================= */}
                        {activePage === 'profil' && (
                            <div className="max-w-6xl mx-auto py-12 px-6 space-y-12">
                                <div>
                                    <span className="text-[11px] font-extrabold text-blue-600 tracking-wider uppercase">PROFIL SEKOLAH</span>
                                    <h1 className="text-3xl md:text-4xl font-black text-slate-900 tracking-tight mt-1">SMK Muhammadiyah 1 Sukoharjo</h1>
                                    <p className="text-sm md:text-base text-slate-500 mt-2 max-w-3xl leading-relaxed">
                                        Sekolah menengah kejuruan yang mempersiapkan generasi unggul siap kerja.
                                    </p>
                                </div>

                                {/* Section 1: Sekilas */}
                                <div className="grid grid-cols-1 md:grid-cols-2 gap-6 items-stretch">
                                    <div className="bg-white rounded-2xl p-8 border border-slate-200/80 shadow-sm flex flex-col justify-center">
                                        <h2 className="text-lg font-extrabold text-slate-900 mb-3">Sekilas Sekolah</h2>
                                        <p className="text-xs md:text-sm text-slate-600 leading-relaxed">
                                            [PARAGRAF PROFIL SEKOLAH: sejarah singkat, akreditasi, dan keunggulan]
                                        </p>
                                    </div>
                                    <div className="bg-blue-100/70 border-2 border-dashed border-blue-200 rounded-2xl p-8 flex items-center justify-center text-blue-600/70 font-bold text-sm tracking-wider min-h-[200px]">
                                        [FOTO GEDUNG SEKOLAH]
                                    </div>
                                </div>

                                {/* Section 2: Highlights */}
                                <div className="grid grid-cols-1 sm:grid-cols-3 gap-5">
                                    <div className="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm text-center">
                                        <h3 className="text-2xl font-black text-blue-600">100%</h3>
                                        <p className="text-xs font-semibold text-slate-500 mt-1">Digital Terpadu</p>
                                    </div>
                                    <div className="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm text-center">
                                        <h3 className="text-2xl font-black text-blue-600">24/7</h3>
                                        <p className="text-xs font-semibold text-slate-500 mt-1">Akses Belajar</p>
                                    </div>
                                    <div className="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm text-center">
                                        <h3 className="text-2xl font-black text-blue-600">Modern</h3>
                                        <p className="text-xs font-semibold text-slate-500 mt-1">Kurikulum Merdeka</p>
                                    </div>
                                </div>

                                {/* Section 3: Visi / Misi */}
                                <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div className="bg-white rounded-2xl p-8 border border-slate-200/80 shadow-sm">
                                        <h3 className="text-lg font-extrabold text-slate-900 mb-3">Visi</h3>
                                        <p className="text-xs md:text-sm text-slate-600 leading-relaxed">[ISI VISI SEKOLAH]</p>
                                    </div>
                                    <div className="bg-white rounded-2xl p-8 border border-slate-200/80 shadow-sm">
                                        <h3 className="text-lg font-extrabold text-slate-900 mb-3">Misi</h3>
                                        <p className="text-xs md:text-sm text-slate-600 leading-relaxed">[ISI MISI SEKOLAH]</p>
                                    </div>
                                </div>

                                {/* Section 4: Program Keahlian */}
                                <div className="space-y-5">
                                    <h2 className="text-xl font-extrabold text-slate-900 tracking-tight">Program Keahlian</h2>
                                    <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                                        <div className="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm hover:shadow-md transition">
                                            <span className="px-2.5 py-0.5 rounded-md text-[10px] font-bold bg-blue-50 text-blue-700">PPLG</span>
                                            <h4 className="text-base font-bold text-slate-900 mt-2">Rekayasa Perangkat Lunak</h4>
                                            <p className="text-xs text-slate-500 mt-1">[DESKRIPSI SINGKAT PROGRAM KEAHLIAN]</p>
                                        </div>
                                        <div className="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm hover:shadow-md transition">
                                            <span className="px-2.5 py-0.5 rounded-md text-[10px] font-bold bg-blue-50 text-blue-700">TJKT</span>
                                            <h4 className="text-base font-bold text-slate-900 mt-2">[NAMA PROGRAM]</h4>
                                            <p className="text-xs text-slate-500 mt-1">[DESKRIPSI SINGKAT PROGRAM KEAHLIAN]</p>
                                        </div>
                                        <div className="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm hover:shadow-md transition">
                                            <span className="px-2.5 py-0.5 rounded-md text-[10px] font-bold bg-blue-50 text-blue-700">TEI</span>
                                            <h4 className="text-base font-bold text-slate-900 mt-2">[NAMA PROGRAM]</h4>
                                            <p className="text-xs text-slate-500 mt-1">[DESKRIPSI SINGKAT PROGRAM KEAHLIAN]</p>
                                        </div>
                                        <div className="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm hover:shadow-md transition">
                                            <span className="px-2.5 py-0.5 rounded-md text-[10px] font-bold bg-blue-50 text-blue-700">TKR</span>
                                            <h4 className="text-base font-bold text-slate-900 mt-2">[NAMA PROGRAM]</h4>
                                            <p className="text-xs text-slate-500 mt-1">[DESKRIPSI SINGKAT PROGRAM KEAHLIAN]</p>
                                        </div>
                                        <div className="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm hover:shadow-md transition">
                                            <span className="px-2.5 py-0.5 rounded-md text-[10px] font-bold bg-blue-50 text-blue-700">TO</span>
                                            <h4 className="text-base font-bold text-slate-900 mt-2">[NAMA PROGRAM]</h4>
                                            <p className="text-xs text-slate-500 mt-1">[DESKRIPSI SINGKAT PROGRAM KEAHLIAN]</p>
                                        </div>
                                        <div className="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm hover:shadow-md transition">
                                            <span className="px-2.5 py-0.5 rounded-md text-[10px] font-bold bg-blue-50 text-blue-700">TP</span>
                                            <h4 className="text-base font-bold text-slate-900 mt-2">[NAMA PROGRAM]</h4>
                                            <p className="text-xs text-slate-500 mt-1">[DESKRIPSI SINGKAT PROGRAM KEAHLIAN]</p>
                                        </div>
                                    </div>
                                </div>

                                {/* Section 5: Kontak */}
                                <div className="bg-white rounded-2xl p-8 border border-slate-200/80 shadow-sm">
                                    <h3 className="text-lg font-extrabold text-slate-900 mb-6">Kontak</h3>
                                    <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 text-xs">
                                        <div>
                                            <p className="font-bold text-slate-400 uppercase tracking-wider mb-1">Alamat</p>
                                            <p className="text-slate-800 font-medium">[ALAMAT SEKOLAH]</p>
                                        </div>
                                        <div>
                                            <p className="font-bold text-slate-400 uppercase tracking-wider mb-1">Telepon</p>
                                            <p className="text-slate-800 font-medium">[NOMOR TELEPON]</p>
                                        </div>
                                        <div>
                                            <p className="font-bold text-slate-400 uppercase tracking-wider mb-1">Email</p>
                                            <p className="text-slate-800 font-medium">[EMAIL SEKOLAH]</p>
                                        </div>
                                        <div>
                                            <p className="font-bold text-slate-400 uppercase tracking-wider mb-1">Jam Layanan</p>
                                            <p className="text-slate-800 font-medium">[JAM LAYANAN]</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        )}

                        {/* ================= VIEW 2: MATA PELAJARAN ================= */}
                        {activePage === 'mapel' && (
                            <div className="max-w-6xl mx-auto py-12 px-6 space-y-8">
                                <div>
                                    <span className="text-[11px] font-extrabold text-blue-600 tracking-wider uppercase">DAFTAR MATA PELAJARAN</span>
                                    <h1 className="text-3xl font-black text-slate-900 tracking-tight mt-1">Mata Pelajaran</h1>
                                    <p className="text-sm text-slate-500 mt-1">
                                        Temukan pembelajaran sesuai jurusan dan kelas. Masuk dengan akunmu untuk membuka materi dan kuis.
                                    </p>
                                </div>

                                {/* Filter Bar */}
                                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                    <div className="flex items-center gap-1.5 flex-wrap">
                                        {['Semua', 'Umum', 'PPLG', 'TJKT', 'TEI', 'TKR', 'TO', 'TP'].map((cat) => (
                                            <button
                                                key={cat}
                                                type="button"
                                                onClick={() => setMapelFilter(cat)}
                                                className={`px-4 py-2 rounded-xl text-xs font-bold transition-all cursor-pointer ${
                                                    mapelFilter === cat
                                                        ? 'bg-blue-600 text-white shadow-xs'
                                                        : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50'
                                                }`}
                                            >
                                                {cat}
                                            </button>
                                        ))}
                                    </div>

                                    <div className="relative w-full sm:w-72">
                                        <div className="absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none">
                                            <RawIcons.Search />
                                        </div>
                                        <input
                                            type="text"
                                            value={mapelSearch}
                                            onChange={(e) => setMapelSearch(e.target.value)}
                                            placeholder="Cari mata pelajaran"
                                            className="w-full pl-10 pr-4 py-2 bg-white border border-slate-200 rounded-full text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                                        />
                                    </div>
                                </div>

                                {/* Course Grid */}
                                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                    {filteredCourses.map((c) => (
                                        <div
                                            key={c.id}
                                            className="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm hover:shadow-md transition-all flex flex-col justify-between gap-4"
                                        >
                                            <div className="space-y-3">
                                                <div className="flex items-center justify-between">
                                                    <div className="w-9 h-9 rounded-xl bg-blue-50 flex items-center justify-center">
                                                        <RawIcons.Book />
                                                    </div>
                                                    <span className={`px-2.5 py-0.5 rounded-md text-[10px] font-bold ${c.color}`}>
                                                        {c.category}
                                                    </span>
                                                </div>
                                                <h3 className="font-extrabold text-base text-slate-900 leading-snug">
                                                    {c.title}
                                                </h3>
                                                <p className="text-xs text-slate-500 font-medium">
                                                    {c.teacher}
                                                </p>
                                                <p className="text-xs text-slate-400 font-medium">
                                                    {c.stats}
                                                </p>
                                            </div>

                                            <a
                                                href="/login"
                                                className="w-full py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl text-center transition shadow-xs shadow-blue-500/20 cursor-pointer"
                                            >
                                                Masuk untuk Belajar
                                            </a>
                                        </div>
                                    ))}
                                </div>
                            </div>
                        )}

                        {/* ================= VIEW 3: BERITA & KEGIATAN ================= */}
                        {activePage === 'berita' && (
                            <div className="max-w-6xl mx-auto py-12 px-6 space-y-8">
                                <div>
                                    <span className="text-[11px] font-extrabold text-blue-600 tracking-wider uppercase">BERITA & KEGIATAN</span>
                                    <h1 className="text-3xl font-black text-slate-900 tracking-tight mt-1">Berita & Kegiatan</h1>
                                    <p className="text-sm text-slate-500 mt-1">
                                        Kabar terbaru, kegiatan sekolah, dan pengumuman penting untuk siswa dan guru.
                                    </p>
                                </div>

                                {/* Filter Tabs */}
                                <div className="flex items-center gap-2 flex-wrap">
                                    {['Semua', 'Berita', 'Kegiatan', 'Prestasi', 'Pengumuman'].map((tab) => (
                                        <button
                                            key={tab}
                                            type="button"
                                            onClick={() => setBeritaFilter(tab)}
                                            className={`px-4 py-2 rounded-xl text-xs font-bold transition cursor-pointer ${
                                                beritaFilter === tab
                                                    ? 'bg-blue-600 text-white shadow-xs'
                                                    : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50'
                                            }`}
                                        >
                                            {tab}
                                        </button>
                                    ))}
                                </div>

                                {/* Featured Article */}
                                <div className="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden grid grid-cols-1 md:grid-cols-2">
                                    <div className="bg-blue-100/70 border-b md:border-b-0 md:border-r border-blue-200 p-8 flex items-center justify-center font-bold text-sm text-blue-600/70 min-h-[220px]">
                                        [FOTO BERITA UTAMA]
                                    </div>
                                    <div className="p-8 flex flex-col justify-center space-y-3">
                                        <div className="flex items-center gap-2">
                                            <span className="px-2.5 py-0.5 rounded-md text-[10px] font-bold bg-blue-50 text-blue-700">Berita</span>
                                            <span className="text-xs text-slate-400">[TANGGAL]</span>
                                        </div>
                                        <h2 className="text-xl md:text-2xl font-black text-slate-900 leading-tight">[JUDUL BERITA UTAMA]</h2>
                                        <p className="text-xs text-slate-500 leading-relaxed">[RINGKASAN SINGKAT BERITA UTAMA]</p>
                                        <div className="pt-2">
                                            <button type="button" className="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow-xs cursor-pointer">
                                                Baca Selengkapnya
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                {/* News Grid (3 Columns) */}
                                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                    {filteredNews.map((article) => (
                                        <div
                                            key={article.id}
                                            className="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col hover:shadow-md transition"
                                        >
                                            <div className="bg-blue-100/70 h-44 flex items-center justify-center text-blue-600/70 font-bold text-xs tracking-wider">
                                                [FOTO]
                                            </div>
                                            <div className="p-6 flex-1 flex flex-col justify-between space-y-4">
                                                <div className="space-y-2">
                                                    <div className="flex items-center gap-2">
                                                        <span className="px-2 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-blue-700">{article.tag}</span>
                                                        <span className="text-[11px] text-slate-400">{article.date}</span>
                                                    </div>
                                                    <h3 className="font-bold text-base text-slate-900 leading-snug line-clamp-2">{article.title}</h3>
                                                    <p className="text-xs text-slate-500 line-clamp-2 leading-relaxed">{article.summary}</p>
                                                </div>

                                                <button type="button" className="text-blue-600 hover:text-blue-800 text-xs font-bold flex items-center self-start cursor-pointer">
                                                    Baca selengkapnya <RawIcons.ArrowRight />
                                                </button>
                                            </div>
                                        </div>
                                    ))}
                                </div>

                                {/* Pagination */}
                                <div className="flex items-center justify-center gap-1.5 pt-4">
                                    <button type="button" className="px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">Sebelumnya</button>
                                    <button type="button" className="px-3 py-1.5 rounded-lg bg-blue-600 text-white text-xs font-bold">1</button>
                                    <button type="button" className="px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">2</button>
                                    <button type="button" className="px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">3</button>
                                    <button type="button" className="px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">Selanjutnya</button>
                                </div>
                            </div>
                        )}

                        {/* ================= VIEW 4: PANDUAN PORTAL ================= */}
                        {activePage === 'panduan' && (
                            <div className="max-w-6xl mx-auto py-12 px-6 space-y-10">
                                <div>
                                    <span className="text-[11px] font-extrabold text-blue-600 tracking-wider uppercase">PANDUAN PORTAL</span>
                                    <h1 className="text-3xl font-black text-slate-900 tracking-tight mt-1">Panduan Portal</h1>
                                    <p className="text-sm text-slate-500 mt-1">
                                        Langkah singkat memakai portal pembelajaran untuk siswa dan guru.
                                    </p>
                                </div>

                                {/* Steps Grid: 2 Columns */}
                                <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    {/* Card Untuk Siswa */}
                                    <div className="bg-white rounded-2xl p-8 border border-slate-200/80 shadow-sm space-y-6">
                                        <h2 className="text-lg font-extrabold text-slate-900">Untuk Siswa</h2>
                                        <div className="space-y-5">
                                            <div className="flex items-start gap-4">
                                                <div className="w-7 h-7 rounded-full bg-blue-600 text-white font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">1</div>
                                                <div>
                                                    <h4 className="text-xs font-bold text-slate-900">Login</h4>
                                                    <p className="text-xs text-slate-500 mt-0.5">Masuk dengan akun siswa dari sekolah.</p>
                                                </div>
                                            </div>

                                            <div className="flex items-start gap-4">
                                                <div className="w-7 h-7 rounded-full bg-blue-600 text-white font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">2</div>
                                                <div>
                                                    <h4 className="text-xs font-bold text-slate-900">Pilih kelas hari ini</h4>
                                                    <p className="text-xs text-slate-500 mt-0.5">Di jadwal kelas hari ini, klik Masuk Ruang Belajar saat kelas dibuka.</p>
                                                </div>
                                            </div>

                                            <div className="flex items-start gap-4">
                                                <div className="w-7 h-7 rounded-full bg-blue-600 text-white font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">3</div>
                                                <div>
                                                    <h4 className="text-xs font-bold text-slate-900">Pelajari materi</h4>
                                                    <p className="text-xs text-slate-500 mt-0.5">Buka modul secara berurutan dan selesaikan tiap materi.</p>
                                                </div>
                                            </div>

                                            <div className="flex items-start gap-4">
                                                <div className="w-7 h-7 rounded-full bg-blue-600 text-white font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">4</div>
                                                <div>
                                                    <h4 className="text-xs font-bold text-slate-900">Kerjakan kuis</h4>
                                                    <p className="text-xs text-slate-500 mt-0.5">Selesaikan kuis, lihat nilai, lalu buka pembahasan untuk melihat jawaban yang benar.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {/* Card Untuk Guru */}
                                    <div className="bg-white rounded-2xl p-8 border border-slate-200/80 shadow-sm space-y-6">
                                        <h2 className="text-lg font-extrabold text-slate-900">Untuk Guru</h2>
                                        <div className="space-y-5">
                                            <div className="flex items-start gap-4">
                                                <div className="w-7 h-7 rounded-full bg-blue-600 text-white font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">1</div>
                                                <div>
                                                    <h4 className="text-xs font-bold text-slate-900">Login</h4>
                                                    <p className="text-xs text-slate-500 mt-0.5">Masuk dengan akun guru.</p>
                                                </div>
                                            </div>

                                            <div className="flex items-start gap-4">
                                                <div className="w-7 h-7 rounded-full bg-blue-600 text-white font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">2</div>
                                                <div>
                                                    <h4 className="text-xs font-bold text-slate-900">Buat pembelajaran</h4>
                                                    <p className="text-xs text-slate-500 mt-0.5">Isi judul dan deskripsi singkat.</p>
                                                </div>
                                            </div>

                                            <div className="flex items-start gap-4">
                                                <div className="w-7 h-7 rounded-full bg-blue-600 text-white font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">3</div>
                                                <div>
                                                    <h4 className="text-xs font-bold text-slate-900">Susun modul</h4>
                                                    <p className="text-xs text-slate-500 mt-0.5">Tambah modul, lalu isi dengan materi dan kuis.</p>
                                                </div>
                                            </div>

                                            <div className="flex items-start gap-4">
                                                <div className="w-7 h-7 rounded-full bg-blue-600 text-white font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">4</div>
                                                <div>
                                                    <h4 className="text-xs font-bold text-slate-900">Terbitkan ke banyak kelas</h4>
                                                    <p className="text-xs text-slate-500 mt-0.5">Pilih kelas yang diampu, tanpa membuat ulang.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {/* FAQ Section */}
                                <div className="space-y-4">
                                    <h2 className="text-lg font-extrabold text-slate-900">Pertanyaan Umum</h2>
                                    <div className="space-y-3">
                                        {[
                                            { q: 'Lupa kata sandi?', a: 'Hubungi wali kelas atau Tim Administrator IT SMK Mutuharjo melalui menu kontak untuk mereset kata sandi akun portal Anda.' },
                                            { q: 'Kelas belum bisa dibuka?', a: 'Kelas akan dibuka otomatis oleh guru pengampu saat jam pelajaran dimulai sesuai jadwal resmi kalender akademik.' },
                                            { q: 'Nilai kuis belum muncul?', a: 'Pastikan Anda telah menekan tombol "Selesai dan kumpulkan". Nilai akan langsung dikalkulasikan dan tersimpan ke rekap penilaian guru.' }
                                        ].map((faq, idx) => (
                                            <div
                                                key={idx}
                                                onClick={() => toggleFaq(idx)}
                                                className="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs cursor-pointer hover:border-slate-300 transition"
                                            >
                                                <div className="flex items-center justify-between">
                                                    <h4 className="text-xs font-bold text-slate-800">{faq.q}</h4>
                                                    <div className={`transition-transform duration-200 ${openFaq === idx ? 'rotate-180' : ''}`}>
                                                        <RawIcons.ChevronDown />
                                                    </div>
                                                </div>
                                                {openFaq === idx && (
                                                    <p className="text-xs text-slate-500 mt-2.5 pt-2 border-t border-slate-100 leading-relaxed">
                                                        {faq.a}
                                                    </p>
                                                )}
                                            </div>
                                        ))}
                                    </div>
                                </div>

                                {/* Help Banner */}
                                <div className="bg-blue-50/90 border border-blue-100 rounded-2xl p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                    <div>
                                        <h3 className="text-sm font-extrabold text-blue-900">Butuh bantuan?</h3>
                                        <p className="text-xs text-blue-700 mt-0.5">Hubungi admin portal: [KONTAK ADMIN PORTAL]</p>
                                    </div>
                                    <a
                                        href="/hubungi-admin"
                                        className="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl transition shadow-xs shadow-blue-500/20 cursor-pointer self-start sm:self-center inline-block"
                                    >
                                        Hubungi Admin
                                    </a>
                                </div>
                            </div>
                        )}

                    </main>

                    {/* ================= SHARED FOOTER ================= */}
                    <footer className="py-8 text-center text-xs md:text-sm text-slate-500 border-t border-slate-200/70 bg-white">
                        © 2026 SMK Mutuharjo Learning. Portal Pembelajaran Terpadu Satuan Pendidikan.
                    </footer>
                </div>
            );
        }

        const root = ReactDOM.createRoot(document.getElementById('root'));
        root.render(<PublicPortalApp />);
    </script>
@endverbatim
</body>
</html>

