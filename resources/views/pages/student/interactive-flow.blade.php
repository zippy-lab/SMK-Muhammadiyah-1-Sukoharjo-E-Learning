<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMK Mutuharjo E-Learning - Portal Belajar</title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- React 18 & ReactDOM CDN -->
    <script src="https://unpkg.com/react@18/umd/react.development.js" crossorigin></script>
    <script src="https://unpkg.com/react-dom@18/umd/react-dom.development.js" crossorigin></script>
    
    <!-- Babel Standalone to compile JSX in browser -->
    <script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>
    @include('partials.animations')
</head>
<body class="bg-slate-50 text-slate-800 antialiased selection:bg-blue-600 selection:text-white">
    <div id="root"></div>

    <script type="text/babel">
        const { useState } = React;

        function App() {
            // 1. APP STATE LOGIC
            const [isLoggedIn, setIsLoggedIn] = useState(false);
            const [studentData, setStudentData] = useState(null);

            const [identifier, setIdentifier] = useState('54210984 / rizky.pratama@smk.mutuharjo.sch.id');
            const [password, setPassword] = useState('••••••••••••');

            const handleLogin = (e) => {
                if (e) e.preventDefault();
                setIsLoggedIn(true);
                setStudentData({
                    name: "Rizky Pratama",
                    class: "X RPL 1",
                    major: "PPLG",
                    avatar: "RP"
                });
            };

            const handleLogout = () => {
                setIsLoggedIn(false);
                setStudentData(null);
            };

            return (
                <div className="font-sans antialiased text-slate-800 bg-slate-50 min-h-screen">
                    
                    {/* ========================================================= */}
                    {/* VIEW 1: APP HOME PAGE & LOGIN (if !isLoggedIn)           */}
                    {/* ========================================================= */}
                    {!isLoggedIn ? (
                        <div className="min-h-screen bg-slate-50 flex items-center justify-center p-6">
                            <div className="w-full max-w-5xl bg-white rounded-[3rem] shadow-2xl overflow-hidden flex flex-col md:flex-row min-h-[600px] border border-slate-100">
                                
                                {/* Left Side (Branding & Abstract Shapes) */}
                                <div className="w-full md:w-1/2 bg-blue-600 p-12 text-white flex flex-col justify-between relative overflow-hidden">
                                    {/* Abstract SVGs in Background */}
                                    <div className="absolute -top-16 -left-16 w-56 h-56 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>
                                    <div className="absolute -bottom-20 -right-20 w-72 h-72 bg-blue-500/40 rounded-full blur-3xl pointer-events-none"></div>
                                    <div className="absolute top-1/3 right-8 text-white/10 pointer-events-none select-none">
                                        <svg className="w-48 h-48" viewBox="0 0 200 200" fill="currentColor">
                                            <path d="M42.7,-62.9C53.9,-54.6,60.8,-40.4,66.4,-25.7C72,-11,76.3,4.2,73.4,18.7C70.5,33.1,60.4,46.8,47.8,56.7C35.2,66.6,20.1,72.7,4.4,70.9C-11.3,69.1,-27.6,59.4,-41.8,48.2C-56,37,-68.1,24.3,-71.4,9.2C-74.7,-5.9,-69.2,-23.5,-59,-36.8C-48.8,-50.1,-33.9,-59.1,-19.3,-64.8C-4.7,-70.5,9.6,-72.9,24.1,-69.1C38.6,-65.3,42.7,-62.9,42.7,-62.9Z" transform="translate(100 100)" />
                                        </svg>
                                    </div>

                                    {/* Logo + SMK Mutuharjo E-Learning */}
                                    <div className="relative z-10 flex items-center gap-3.5">
                                        <div className="w-12 h-12 rounded-2xl bg-white text-blue-600 flex items-center justify-center font-black text-2xl shadow-lg shadow-black/10">
                                            M
                                        </div>
                                        <div>
                                            <h1 className="text-lg font-black tracking-tight leading-tight">SMK Mutuharjo</h1>
                                            <p className="text-[11px] font-bold text-blue-200 uppercase tracking-widest">E-Learning Portal</p>
                                        </div>
                                    </div>

                                    {/* Welcoming Headline & Description */}
                                    <div className="relative z-10 my-10 space-y-4">
                                        <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 text-white text-xs font-bold border border-white/20">
                                            <span className="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                            <span>Tahun Ajaran 2026/2027</span>
                                        </div>
                                        <h2 className="text-3xl md:text-4xl font-extrabold tracking-tight leading-tight">
                                            Selamat Datang di Portal Belajar
                                        </h2>
                                        <p className="text-blue-100 text-sm leading-relaxed max-w-sm">
                                            Akses ruang materi kejuruan, praktikum lab digital, tugas terpadu, dan jadwal pembelajaran harian siswa SMK Mutuharjo.
                                        </p>
                                    </div>

                                    {/* Bottom Info */}
                                    <div className="relative z-10 pt-4 border-t border-white/20 flex items-center justify-between text-xs text-blue-100">
                                        <span>SIMUSA Smart School System</span>
                                        <span className="font-semibold">v2.4 LTS</span>
                                    </div>
                                </div>

                                {/* Right Side (Login Form) */}
                                <div className="w-full md:w-1/2 p-10 md:p-12 flex flex-col justify-center bg-white">
                                    <div className="max-w-md w-full mx-auto space-y-6">
                                        <div>
                                            <h3 className="text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight">Login ke Akun Anda</h3>
                                            <p className="text-xs text-slate-500 mt-1.5">
                                                Gunakan NISN atau Email terdaftar untuk masuk langsung ke beranda pembelajaran siswa.
                                            </p>
                                        </div>

                                        <form onSubmit={handleLogin} className="space-y-4">
                                            <div>
                                                <label className="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                                                    Email / NISN Siswa
                                                </label>
                                                <input 
                                                    type="text" 
                                                    value={identifier}
                                                    onChange={(e) => setIdentifier(e.target.value)}
                                                    required
                                                    placeholder="Contoh: 0078912345 atau nama@siswa.id"
                                                    className="w-full bg-slate-50 border border-slate-200 rounded-2xl py-3.5 px-4 text-xs font-semibold text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all"
                                                />
                                            </div>

                                            <div>
                                                <div className="flex justify-between items-center mb-2">
                                                    <label className="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                                                        Kata Sandi (Password)
                                                    </label>
                                                    <a href="#" onClick={(e) => e.preventDefault()} className="text-[11px] font-bold text-blue-600 hover:underline">
                                                        Lupa Kata Sandi?
                                                    </a>
                                                </div>
                                                <input 
                                                    type="password" 
                                                    value={password}
                                                    onChange={(e) => setPassword(e.target.value)}
                                                    required
                                                    placeholder="••••••••••••"
                                                    className="w-full bg-slate-50 border border-slate-200 rounded-2xl py-3.5 px-4 text-xs font-semibold text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all"
                                                />
                                            </div>

                                            <button 
                                                type="submit"
                                                className="w-full mt-2 bg-blue-600 hover:bg-blue-700 active:scale-[0.99] text-white font-bold py-4 px-6 rounded-2xl shadow-xl shadow-blue-600/25 flex items-center justify-center gap-2 transition-all cursor-pointer text-sm"
                                            >
                                                <span>Masuk ke Beranda</span>
                                                <span className="text-lg">&rarr;</span>
                                            </button>
                                        </form>

                                        <div className="pt-4 border-t border-slate-100 text-center">
                                            <p className="text-xs text-slate-400">
                                                Akun bermasalah? <span className="text-blue-600 font-bold cursor-pointer">Bantuan Tim IT SIMUSA</span>
                                            </p>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    ) : (

                        /* ========================================================= */
                        /* VIEW 2: STUDENT DASHBOARD (if isLoggedIn)                 */
                        /* ========================================================= */
                        <div className="min-h-screen bg-slate-50 flex">
                            
                            {/* Fixed Left Sidebar (h-screen) */}
                            <aside className="w-64 bg-white border-r border-slate-200 flex flex-col h-screen sticky top-0 shrink-0 z-30 select-none">
                                
                                {/* Top Logo */}
                                <div className="p-6 border-b border-slate-100 flex items-center gap-3">
                                    <div className="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center font-black text-xl shadow-md shadow-blue-500/20">
                                        M
                                    </div>
                                    <div>
                                        <h2 className="text-sm font-extrabold text-slate-900 leading-tight">SMK Mutuharjo</h2>
                                        <p className="text-[10px] text-blue-600 font-bold uppercase tracking-wider">PORTAL SISWA</p>
                                    </div>
                                </div>

                                {/* Student Profile */}
                                <div className="p-4 mx-3 my-3 bg-slate-50 border border-slate-200/80 rounded-2xl flex items-center gap-3">
                                    <div className="w-10 h-10 rounded-xl bg-blue-600 text-white font-extrabold flex items-center justify-center text-xs shadow-xs">
                                        {studentData?.avatar || "RP"}
                                    </div>
                                    <div className="overflow-hidden">
                                        <div className="text-xs font-extrabold text-slate-900 truncate">{studentData?.name}</div>
                                        <div className="text-[11px] font-semibold text-blue-600">{studentData?.class} &bull; {studentData?.major}</div>
                                    </div>
                                </div>

                                {/* Navigation Links */}
                                <div className="flex-1 px-4 py-2 space-y-1.5 overflow-y-auto">
                                    <div className="text-[10px] font-bold text-slate-400 uppercase tracking-widest px-3 mb-2">
                                        Menu Utama
                                    </div>

                                    {/* Active Menu: Beranda */}
                                    <button className="w-full flex items-center gap-3 px-3.5 py-3 rounded-2xl bg-blue-600 text-white font-bold text-xs shadow-md shadow-blue-600/20 text-left cursor-pointer">
                                        <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                        </svg>
                                        <span>Beranda Pembelajaran</span>
                                    </button>

                                    <button className="w-full flex items-center gap-3 px-3.5 py-3 rounded-2xl text-slate-600 hover:text-slate-900 hover:bg-slate-100 font-semibold text-xs transition-all text-left cursor-pointer">
                                        <svg className="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        <span>Jadwal Pelajaran</span>
                                    </button>

                                    <button className="w-full flex items-center justify-between px-3.5 py-3 rounded-2xl text-slate-600 hover:text-slate-900 hover:bg-slate-100 font-semibold text-xs transition-all text-left cursor-pointer">
                                        <div className="flex items-center gap-3">
                                            <svg className="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                            </svg>
                                            <span>Tugas &amp; Proyek</span>
                                        </div>
                                        <span className="bg-amber-100 text-amber-700 text-[10px] font-bold px-1.5 py-0.5 rounded-full">2</span>
                                    </button>

                                    <button className="w-full flex items-center gap-3 px-3.5 py-3 rounded-2xl text-slate-600 hover:text-slate-900 hover:bg-slate-100 font-semibold text-xs transition-all text-left cursor-pointer">
                                        <svg className="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                        </svg>
                                        <span>Materi &amp; Jobsheet</span>
                                    </button>
                                </div>

                                {/* Sidebar Bottom (Logout) */}
                                <div className="mt-auto p-4 border-t border-slate-100">
                                    <button 
                                        onClick={handleLogout}
                                        className="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-rose-600 hover:bg-rose-50 font-bold text-xs transition-all text-left cursor-pointer"
                                    >
                                        <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                        </svg>
                                        <span>Keluar (Logout)</span>
                                    </button>
                                </div>
                            </aside>

                            {/* Main Content Area */}
                            <div className="flex-1 h-screen overflow-y-auto flex flex-col">
                                
                                {/* Topbar */}
                                <header className="h-20 bg-white border-b border-slate-200 px-8 flex items-center justify-between shrink-0 sticky top-0 z-20">
                                    <div className="relative w-80">
                                        <svg className="w-4 h-4 text-slate-400 absolute left-3.5 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                        </svg>
                                        <input 
                                            type="text" 
                                            placeholder="Cari materi, jadwal, guru, tugas..." 
                                            className="w-full bg-slate-50 border border-slate-200 rounded-xl py-2 pl-10 pr-4 text-xs font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition-all"
                                        />
                                    </div>

                                    <div className="flex items-center gap-4">
                                        <button className="p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-xl relative transition-all cursor-pointer">
                                            <svg className="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                            </svg>
                                            <span className="w-2 h-2 bg-rose-500 rounded-full absolute top-2 right-2 ring-2 ring-white"></span>
                                        </button>

                                        <div className="h-8 w-px bg-slate-200"></div>

                                        <div className="flex items-center gap-3 pl-1">
                                            <div className="w-9 h-9 rounded-full bg-blue-600 text-white font-extrabold flex items-center justify-center text-xs shadow-xs">
                                                {studentData?.avatar || "RP"}
                                            </div>
                                            <div className="text-left hidden sm:block">
                                                <div className="text-xs font-bold text-slate-900 leading-tight">{studentData?.name}</div>
                                                <div className="text-[10px] font-semibold text-slate-400">{studentData?.class} &bull; {studentData?.major}</div>
                                            </div>
                                        </div>
                                    </div>
                                </header>

                                {/* Content Wrapper */}
                                <div className="p-8 max-w-6xl mx-auto w-full space-y-8">
                                    
                                    {/* DYNAMIC HERO BANNER: PPLG Tech Theme (bg-slate-900 rounded-[3rem] p-10) */}
                                    <div className="bg-slate-900 text-white rounded-[3rem] p-10 mb-8 relative overflow-hidden shadow-xl flex flex-col md:flex-row items-center justify-between">
                                        
                                        {/* Coding Ornaments (brackets, tags) */}
                                        <span className="absolute -top-10 -left-6 text-white/5 font-mono text-9xl font-black select-none pointer-events-none">&#123;</span>
                                        <span className="absolute -bottom-12 right-20 text-white/5 font-mono text-9xl font-black select-none pointer-events-none">&#125;</span>
                                        <span className="absolute top-6 right-1/3 text-white/5 font-mono text-6xl font-bold select-none pointer-events-none">&lt;/&gt;</span>
                                        <span className="absolute bottom-6 left-1/4 text-white/5 font-mono text-5xl font-bold select-none pointer-events-none">&lt;div&gt;</span>

                                        <div className="z-10 relative max-w-xl space-y-3">
                                            <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-white/10 text-emerald-400 border border-white/20">
                                                <span className="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                                <span>Sesi Praktik Lab PPLG Sedang Berlangsung</span>
                                            </div>

                                            <h2 className="text-3xl md:text-4xl font-extrabold text-white tracking-tight">
                                                Waktunya Ngoding, {studentData?.name}! 💻
                                            </h2>

                                            <p className="text-slate-300 text-xs md:text-sm leading-relaxed">
                                                Sesi kelas produktif Pengembangan Perangkat Lunak &amp; Gim sedang aktif. Tuntaskan job sheet modul Tailwind dan lakukan commit tugas hari ini.
                                            </p>

                                            <div className="pt-2 flex items-center gap-4 text-xs text-slate-300 font-medium">
                                                <span>⏰ Jam ke-2 &ndash; 3 (07:30 - 09:00 WIB)</span>
                                                <span>&bull;</span>
                                                <span>Ruang: <strong>Lab Komputer 1 RPL</strong></span>
                                            </div>
                                        </div>

                                        <div className="mt-8 md:mt-0 z-10 relative rounded-3xl p-6 border border-white/20 bg-white/10 backdrop-blur-md text-white flex flex-col gap-3 min-w-[280px] shadow-lg">
                                            <span className="uppercase tracking-widest text-[10px] text-blue-200 font-bold">Materi Aktif</span>
                                            <div>
                                                <h4 className="text-base font-extrabold text-white">Pemrograman Web &amp; Frontend</h4>
                                                <p className="text-xs text-slate-300">Pengampu: <strong>Budi Santoso, S.Kom</strong></p>
                                            </div>
                                            <button 
                                                onClick={() => alert("Memasuki Ruang Praktik Pemrograman Web...")}
                                                className="w-full mt-2 bg-blue-600 hover:bg-blue-500 text-white font-bold py-2.5 px-4 rounded-xl text-xs text-center transition-all shadow-md flex items-center justify-center gap-1.5 cursor-pointer"
                                            >
                                                <span>Masuk Sesi Sekarang</span>
                                                <span>&rarr;</span>
                                            </button>
                                        </div>
                                    </div>

                                    {/* CHRONOLOGICAL COURSE GRID (Jadwal Hari Ini) */}
                                    <div className="space-y-4">
                                        <div className="flex items-center justify-between">
                                            <div>
                                                <h3 className="text-xl font-extrabold text-slate-900 tracking-tight">
                                                    Jadwal Kelas: {studentData?.class}
                                                </h3>
                                                <p className="text-xs text-slate-500">Urutan kronologis sesi pelajaran dari pagi hingga siang hari.</p>
                                            </div>
                                            <span className="text-xs font-mono font-bold bg-white border border-slate-200 px-3 py-1.5 rounded-xl text-slate-600 shadow-2xs">
                                                Kamis, 12 Nov 2026
                                            </span>
                                        </div>

                                        {/* Grid: 3 Chronological Cards */}
                                        <div className="grid grid-cols-1 md:grid-cols-3 gap-6">

                                            {/* Card 1 (Past/Left): Pendidikan Pancasila */}
                                            <div className="bg-white rounded-[2rem] p-6 border border-slate-200 shadow-sm hover:shadow-md transition-all flex flex-col">
                                                <div className="mb-4">
                                                    <span className="bg-blue-50 text-blue-600 text-[10px] font-extrabold px-3 py-1.5 rounded-full w-max flex items-center gap-1.5 border border-blue-100">
                                                        <svg className="w-3 h-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M5 13l4 4L19 7" />
                                                        </svg>
                                                        MATERI TERSEDIA
                                                    </span>
                                                </div>

                                                <h4 className="text-xl font-bold text-slate-800 mb-1 leading-snug">Pendidikan Pancasila</h4>
                                                <p className="text-sm font-semibold text-slate-500 mb-3 font-mono">06:30 - 07:15</p>
                                                
                                                <p className="text-xs text-slate-500 mb-4 line-clamp-2">
                                                    Pembelajaran norma hukum, implementasi etika bermasyarakat, dan nilai kebangsaan.
                                                </p>

                                                <div className="mt-auto pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                                                    <div className="flex items-center gap-2">
                                                        <div className="w-7 h-7 rounded-full bg-indigo-100 text-indigo-700 font-bold flex items-center justify-center text-[10px]">
                                                            SH
                                                        </div>
                                                        <span className="text-slate-600 font-medium">Siti Rahmawati, S.Pd</span>
                                                    </div>
                                                    <span className="text-[11px] font-semibold text-slate-400">Ruang Teori X-1</span>
                                                </div>

                                                <button 
                                                    onClick={() => alert("Membuka review materi Pendidikan Pancasila...")}
                                                    className="w-full mt-4 bg-white border border-blue-200 text-blue-600 hover:bg-blue-50 font-bold py-3.5 rounded-xl transition-all shadow-2xs cursor-pointer text-xs"
                                                >
                                                    Review Materi
                                                </button>
                                            </div>

                                            {/* Card 2 (Active/Middle): Pemrograman Web */}
                                            <div className="bg-white rounded-[2rem] p-6 border-2 border-blue-500 shadow-xl relative overflow-hidden flex flex-col transform hover:-translate-y-1 transition-all">
                                                <div className="absolute -top-12 -right-12 w-28 h-28 bg-blue-100 rounded-full blur-2xl pointer-events-none"></div>

                                                <div className="mb-4">
                                                    <span className="bg-emerald-100 border border-emerald-200 text-emerald-700 text-[10px] font-extrabold px-3 py-1.5 rounded-full flex items-center gap-2 w-max shadow-xs">
                                                        <span className="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
                                                        KELAS DIBUKA
                                                    </span>
                                                </div>

                                                <h4 className="text-xl font-bold text-slate-900 mb-1 leading-snug">Pemrograman Web</h4>
                                                <p className="text-sm font-bold text-blue-600 mb-3 font-mono">07:30 - 09:00</p>
                                                
                                                <p className="text-xs text-slate-500 mb-4 line-clamp-2">
                                                    Slicing desain UI interaktif dengan Tailwind CSS dan manipulasi React state.
                                                </p>

                                                <div className="mt-auto pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                                                    <div className="flex items-center gap-2">
                                                        <div className="w-7 h-7 rounded-full bg-blue-100 text-blue-700 font-bold flex items-center justify-center text-[10px]">
                                                            BS
                                                        </div>
                                                        <span className="text-slate-600 font-medium">Budi Santoso, S.Kom</span>
                                                    </div>
                                                    <span className="text-[11px] font-semibold text-slate-400">Lab Komputer 1</span>
                                                </div>

                                                <button 
                                                    onClick={() => alert("Memasuki Ruang Belajar Pemrograman Web...")}
                                                    className="w-full mt-4 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 rounded-xl transition-all shadow-md flex items-center justify-center gap-2 cursor-pointer text-xs"
                                                >
                                                    <span>Masuk Ruang Belajar</span>
                                                    <span>&rarr;</span>
                                                </button>
                                            </div>

                                            {/* Card 3 (Future/Right): Basis Data & SQL */}
                                            <div className="bg-slate-50/80 rounded-[2rem] p-6 border border-slate-200 relative flex flex-col overflow-hidden">
                                                <div className="absolute top-4 right-4 text-slate-200 pointer-events-none select-none">
                                                    <svg className="w-20 h-20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                                    </svg>
                                                </div>

                                                <div className="mb-4 relative z-10">
                                                    <span className="bg-slate-200 text-slate-500 text-[10px] font-extrabold px-3 py-1.5 rounded-full flex items-center gap-1.5 w-max">
                                                        <svg className="w-3 h-3 text-slate-500" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fillRule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clipRule="evenodd" />
                                                        </svg>
                                                        TERKUNCI
                                                    </span>
                                                </div>

                                                <h4 className="text-xl font-bold text-slate-400 mb-1 leading-snug relative z-10">Basis Data &amp; SQL</h4>
                                                <p className="text-sm font-semibold text-slate-400 mb-3 font-mono relative z-10">10:15 - 11:45</p>
                                                
                                                <p className="text-xs text-slate-400 mb-4 line-clamp-2 relative z-10">
                                                    Perancangan ERD, Relasi Antar Tabel Siswa, dan Praktik Query DDL pada MySQL.
                                                </p>

                                                <div className="mt-auto pt-4 border-t border-slate-100 flex items-center justify-between text-xs relative z-10">
                                                    <div className="flex items-center gap-2">
                                                        <div className="w-7 h-7 rounded-full bg-slate-200 text-slate-400 font-bold flex items-center justify-center text-[10px]">
                                                            HY
                                                        </div>
                                                        <span className="text-slate-400 font-medium">Haryanto, M.Kom</span>
                                                    </div>
                                                    <span className="text-[11px] font-semibold text-slate-400">Lab Software 2</span>
                                                </div>

                                                <button 
                                                    disabled
                                                    className="w-full mt-4 bg-slate-200 text-slate-400 font-bold py-3.5 rounded-xl cursor-not-allowed flex items-center justify-center gap-1.5 select-none relative z-10 text-xs"
                                                >
                                                    <svg className="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                                    </svg>
                                                    <span>Terbuka nanti</span>
                                                </button>
                                            </div>

                                        </div>

                                        <p className="text-xs text-slate-400 text-center pt-2">
                                            Jadwal hari sebelumnya secara otomatis dipindahkan ke menu <a href="#" onClick={(e) => e.preventDefault()} className="text-blue-500 hover:underline">Riwayat Pembelajaran</a>.
                                        </p>
                                    </div>

                                </div>
                            </div>

                        </div>
                    )}

                </div>
            );
        }

        const root = ReactDOM.createRoot(document.getElementById('root'));
        root.render(<App />);
    </script>
</body>
</html>

