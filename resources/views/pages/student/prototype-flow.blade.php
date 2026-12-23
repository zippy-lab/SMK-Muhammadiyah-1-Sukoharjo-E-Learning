<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMUSA E-Learning - Student Flow Prototype</title>
    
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
    
    <!-- Babel Standalone to compile JSX in-browser -->
    <script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>

    <!-- Lucide Icons UMD / Vanilla CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>
    @include('partials.animations')
</head>
<body class="bg-slate-50 text-slate-800 antialiased selection:bg-blue-500 selection:text-white">
    <div id="root"></div>

    <script type="text/babel">
        const { useState, useEffect } = React;

        function App() {
            // 1. REACT STATE SETUP (Simulating Authentication & Routing)
            const [isLoggedIn, setIsLoggedIn] = useState(false);
            const [currentView, setCurrentView] = useState('landing'); // 'landing' | 'dashboard'
            const [showLoginModal, setShowLoginModal] = useState(false);

            const [identifier, setIdentifier] = useState('54210984 / rizky.pratama@smk.mutuharjo.sch.id');
            const [password, setPassword] = useState('••••••••••••');

            const studentData = { 
                name: "Rizky Pratama", 
                major: "PPLG", 
                class: "X RPL 1",
                avatar: "RP"
            };

            // Re-render Lucide icons whenever state changes
            useEffect(() => {
                if (window.lucide) {
                    window.lucide.createIcons();
                }
            });

            const handleLoginSubmit = (e) => {
                e.preventDefault();
                setIsLoggedIn(true);
                setShowLoginModal(false);
                setCurrentView('landing');
            };

            const handleLogout = () => {
                setIsLoggedIn(false);
                setCurrentView('landing');
            };

            return (
                <div className="min-h-screen bg-slate-50 font-sans text-slate-800">
                    
                    {/* ============================================================== */}
                    {/* COMPONENT 1: LOGIN MODAL (The Authentication Gate)             */}
                    {/* ============================================================== */}
                    {showLoginModal && (
                        <div className="fixed inset-0 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center z-50 p-4 transition-all animate-in fade-in">
                            <div className="bg-white rounded-[2rem] p-8 w-full max-w-md shadow-2xl relative border border-slate-100 flex flex-col">
                                
                                {/* Close Button */}
                                <button 
                                    onClick={() => setShowLoginModal(false)}
                                    className="absolute top-6 right-6 p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-full transition-all cursor-pointer"
                                    aria-label="Tutup"
                                >
                                    <i data-lucide="x" className="w-5 h-5"></i>
                                </button>

                                {/* Brand Logo & Header */}
                                <div className="flex flex-col items-center text-center mb-6">
                                    <div className="w-14 h-14 rounded-2xl bg-gradient-to-tr from-blue-600 to-indigo-500 text-white flex items-center justify-center font-black text-2xl shadow-lg shadow-blue-500/25 mb-4">
                                        M
                                    </div>
                                    <h2 className="text-2xl font-extrabold text-slate-900 tracking-tight">Login Siswa SIMUSA</h2>
                                    <p className="text-xs text-slate-500 mt-1 max-w-xs">
                                        Masukkan NISN atau Email terdaftar untuk mengakses sesi belajar SMK Mutuharjo.
                                    </p>
                                </div>

                                {/* Form */}
                                <form onSubmit={handleLoginSubmit} className="space-y-4">
                                    <div>
                                        <label className="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                            Email atau NISN
                                        </label>
                                        <div className="relative">
                                            <input 
                                                type="text" 
                                                value={identifier}
                                                onChange={(e) => setIdentifier(e.target.value)}
                                                required
                                                placeholder="Contoh: 0078912345 atau nama@siswa.id"
                                                className="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-xs font-medium text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all"
                                            />
                                            <i data-lucide="user" className="w-4 h-4 text-slate-400 absolute right-3.5 top-3.5 pointer-events-none"></i>
                                        </div>
                                    </div>

                                    <div>
                                        <div className="flex justify-between items-center mb-1.5">
                                            <label className="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                                                Kata Sandi (Password)
                                            </label>
                                            <a href="#" onClick={(e) => e.preventDefault()} className="text-[11px] font-semibold text-blue-600 hover:underline">
                                                Lupa Password?
                                            </a>
                                        </div>
                                        <div className="relative">
                                            <input 
                                                type="password" 
                                                value={password}
                                                onChange={(e) => setPassword(e.target.value)}
                                                required
                                                placeholder="••••••••••••"
                                                className="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-xs font-medium text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all"
                                            />
                                            <i data-lucide="lock" className="w-4 h-4 text-slate-400 absolute right-3.5 top-3.5 pointer-events-none"></i>
                                        </div>
                                    </div>

                                    <div className="bg-blue-50/70 border border-blue-100 rounded-xl p-3 flex items-start gap-2.5 text-[11px] text-blue-700">
                                        <i data-lucide="shield-check" className="w-4 h-4 text-blue-600 shrink-0 mt-0.5"></i>
                                        <span>Simulasi Mode: Klik tombol di bawah untuk langsung memperoleh autentikasi Session Token.</span>
                                    </div>

                                    <button 
                                        type="submit"
                                        className="w-full bg-blue-600 hover:bg-blue-700 active:scale-[0.99] text-white font-bold py-3.5 px-4 rounded-xl shadow-lg shadow-blue-600/20 flex items-center justify-center gap-2 transition-all cursor-pointer text-sm"
                                    >
                                        <span>Login &amp; Dapatkan Token</span>
                                        <i data-lucide="arrow-right" className="w-4 h-4"></i>
                                    </button>
                                </form>

                                <div className="mt-6 pt-4 border-t border-slate-100 text-center">
                                    <span className="text-xs text-slate-400">
                                        Mengalami kendala akun? <span className="text-blue-600 font-semibold cursor-pointer">Hubungi Lab IT SIMUSA</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    )}

                    {/* ============================================================== */}
                    {/* COMPONENT 2: PUBLIC LANDING PAGE (currentView === 'landing')   */}
                    {/* ============================================================== */}
                    {currentView === 'landing' && (
                        <div className="min-h-screen flex flex-col">
                            {/* Navbar */}
                            <header className="w-full bg-white/95 backdrop-blur-md border-b border-slate-200 sticky top-0 z-40">
                                <div className="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
                                    
                                    {/* Left: Brand */}
                                    <div className="flex items-center gap-3 cursor-pointer" onClick={() => setCurrentView('landing')}>
                                        <div className="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center font-black text-xl shadow-md shadow-blue-500/20">
                                            M
                                        </div>
                                        <div>
                                            <h1 className="text-base font-extrabold text-slate-900 leading-tight tracking-tight">SIMUSA E-Learning</h1>
                                            <p className="text-[10px] text-slate-400 font-bold uppercase tracking-wider">SMK Mutuharjo Surakarta</p>
                                        </div>
                                    </div>

                                    {/* Center Links */}
                                    <nav className="hidden md:flex items-center gap-8 text-xs font-bold text-slate-600">
                                        <a href="#beranda" className="text-blue-600 hover:text-blue-700 transition-colors">Beranda</a>
                                        <a href="#kurikulum" className="hover:text-blue-600 transition-colors">Kurikulum Merdeka</a>
                                        <a href="#jurusan" className="hover:text-blue-600 transition-colors">Konsentrasi Keahlian</a>
                                        <a href="#informasi" className="hover:text-blue-600 transition-colors">Informasi Sekolah</a>
                                    </nav>

                                    {/* Right: Auth-dependent State */}
                                    <div className="flex items-center gap-3">
                                        {!isLoggedIn ? (
                                            <button 
                                                onClick={() => setShowLoginModal(true)}
                                                className="border-2 border-blue-600 text-blue-600 hover:bg-blue-50 font-bold px-5 py-2.5 rounded-xl text-xs transition-all shadow-xs flex items-center gap-2 cursor-pointer"
                                            >
                                                <i data-lucide="user" className="w-4 h-4"></i>
                                                <span>Login</span>
                                            </button>
                                        ) : (
                                            <div className="flex items-center gap-3 bg-slate-50 border border-slate-200 pl-3 pr-2 py-1.5 rounded-2xl">
                                                <div className="flex items-center gap-2.5">
                                                    <div className="w-8 h-8 rounded-full bg-gradient-to-tr from-blue-600 to-indigo-600 text-white font-bold flex items-center justify-center text-xs shadow-xs">
                                                        {studentData.avatar}
                                                    </div>
                                                    <div className="text-left hidden sm:block">
                                                        <div className="text-xs font-bold text-slate-900 leading-none">{studentData.name}</div>
                                                        <div className="text-[10px] font-semibold text-emerald-600 mt-0.5 flex items-center gap-1">
                                                            <span className="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                                            <span>Token Aktif ({studentData.major})</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <button 
                                                    onClick={() => setCurrentView('dashboard')}
                                                    className="ml-2 bg-blue-600 hover:bg-blue-700 text-white font-bold px-4 py-2 rounded-xl text-xs transition-all shadow-md shadow-blue-500/20 flex items-center gap-1.5 cursor-pointer"
                                                >
                                                    <span>Mulai Belajar</span>
                                                    <i data-lucide="arrow-right" className="w-3.5 h-3.5"></i>
                                                </button>

                                                <button 
                                                    onClick={handleLogout}
                                                    title="Keluar / Reset Simulasi"
                                                    className="p-2 text-slate-400 hover:text-rose-600 hover:bg-white rounded-xl transition-all cursor-pointer"
                                                >
                                                    <i data-lucide="log-out" className="w-4 h-4"></i>
                                                </button>
                                            </div>
                                        )}
                                    </div>

                                </div>
                            </header>

                            {/* Public Hero Section */}
                            <main className="flex-1 max-w-7xl mx-auto px-6 py-12 md:py-16 w-full flex flex-col justify-center">
                                <div className="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                                    
                                    {/* Left Info */}
                                    <div className="lg:col-span-7 space-y-6">
                                        <div className="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-blue-50 border border-blue-200 text-blue-700 text-xs font-extrabold tracking-wide">
                                            <i data-lucide="sparkles" className="w-3.5 h-3.5 text-blue-600"></i>
                                            <span>PLATFORM PEMBELAJARAN DIGITAL SMK TERPADU</span>
                                        </div>

                                        <h1 className="text-4xl md:text-5xl lg:text-6xl font-black text-slate-900 tracking-tight leading-[1.15]">
                                            Platform Pembelajaran Terpadu <span className="text-blue-600">SMK Mutuharjo</span>
                                        </h1>

                                        <p className="text-slate-600 text-base md:text-lg leading-relaxed max-w-2xl">
                                            Akses ruang belajar digital, materi kejuruan interaktif, modul ajar kurikulum merdeka, presensi real-time, serta pantauan tugas terstruktur dalam satu ekosistem cerdas.
                                        </p>

                                        {/* Status Callout Box */}
                                        {isLoggedIn ? (
                                            <div className="p-5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center justify-between shadow-xs">
                                                <div className="flex items-center gap-3">
                                                    <div className="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center font-bold">
                                                        <i data-lucide="check-circle-2" className="w-6 h-6"></i>
                                                    </div>
                                                    <div>
                                                        <div className="text-xs font-bold uppercase tracking-wider text-emerald-600">Sesi Terautentikasi</div>
                                                        <div className="text-sm font-extrabold text-emerald-950">
                                                            Selamat datang kembali, {studentData.name} ({studentData.class})
                                                        </div>
                                                    </div>
                                                </div>
                                                <button 
                                                    onClick={() => setCurrentView('dashboard')}
                                                    className="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-4 py-2 rounded-xl text-xs shadow-md transition-all flex items-center gap-1.5 cursor-pointer"
                                                >
                                                    <span>Buka Dashboard</span>
                                                    <i data-lucide="arrow-right" className="w-3.5 h-3.5"></i>
                                                </button>
                                            </div>
                                        ) : (
                                            <div className="p-5 rounded-2xl bg-slate-100 border border-slate-200 text-slate-700 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                                <div className="flex items-center gap-3">
                                                    <div className="w-10 h-10 rounded-xl bg-slate-200 text-slate-600 flex items-center justify-center font-bold">
                                                        <i data-lucide="lock" className="w-5 h-5"></i>
                                                    </div>
                                                    <div>
                                                        <div className="text-xs font-bold uppercase tracking-wider text-slate-500">Akses Terkunci</div>
                                                        <div className="text-sm font-semibold text-slate-800">
                                                            Silakan login terlebih dahulu untuk mengakses jadwal &amp; ruang kelas hari ini.
                                                        </div>
                                                    </div>
                                                </div>
                                                <button 
                                                    onClick={() => setShowLoginModal(true)}
                                                    className="bg-blue-600 hover:bg-blue-700 text-white font-bold px-5 py-2.5 rounded-xl text-xs shadow-md shadow-blue-500/20 transition-all flex items-center justify-center gap-2 cursor-pointer shrink-0"
                                                >
                                                    <i data-lucide="user" className="w-4 h-4"></i>
                                                    <span>Masuk Sekarang</span>
                                                </button>
                                            </div>
                                        )}

                                        {/* Features Badges */}
                                        <div className="pt-2 flex flex-wrap items-center gap-3 text-xs font-bold text-slate-500">
                                            <span className="flex items-center gap-1.5 bg-white border border-slate-200 px-3 py-1.5 rounded-xl">
                                                <i data-lucide="check-circle-2" className="w-3.5 h-3.5 text-blue-600"></i> Presensi Real-Time
                                            </span>
                                            <span className="flex items-center gap-1.5 bg-white border border-slate-200 px-3 py-1.5 rounded-xl">
                                                <i data-lucide="check-circle-2" className="w-3.5 h-3.5 text-blue-600"></i> Modul &amp; Job Sheet Praktik
                                            </span>
                                            <span className="flex items-center gap-1.5 bg-white border border-slate-200 px-3 py-1.5 rounded-xl">
                                                <i data-lucide="check-circle-2" className="w-3.5 h-3.5 text-blue-600"></i> Ruang Kelas Kronologis
                                            </span>
                                        </div>
                                    </div>

                                    {/* Right Graphic Card */}
                                    <div className="lg:col-span-5 flex justify-center">
                                        <div className="relative w-full max-w-md">
                                            <div className="absolute -top-10 -left-10 w-48 h-48 bg-blue-200 rounded-full blur-3xl opacity-60"></div>
                                            <div className="absolute -bottom-10 -right-10 w-48 h-48 bg-indigo-200 rounded-full blur-3xl opacity-60"></div>

                                            <div className="relative bg-white rounded-[2.5rem] p-7 border border-slate-200 shadow-xl space-y-5">
                                                <div className="flex items-center justify-between pb-4 border-b border-slate-100">
                                                    <div className="flex items-center gap-2.5">
                                                        <div className="w-3 h-3 rounded-full bg-rose-400"></div>
                                                        <div className="w-3 h-3 rounded-full bg-amber-400"></div>
                                                        <div className="w-3 h-3 rounded-full bg-emerald-400"></div>
                                                        <span className="text-xs font-bold text-slate-400 ml-2">SIMUSA Live Telemetry</span>
                                                    </div>
                                                    <span className="text-[10px] bg-blue-50 text-blue-600 font-extrabold px-2.5 py-1 rounded-full">v2.4 LTS</span>
                                                </div>

                                                <div className="space-y-3">
                                                    <div className="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-between">
                                                        <div className="flex items-center gap-3">
                                                            <div className="w-8 h-8 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center font-bold text-xs">
                                                                <i data-lucide="code-2" className="w-4 h-4"></i>
                                                            </div>
                                                            <div>
                                                                <div className="text-xs font-bold text-slate-800">PPLG - Rekayasa Perangkat Lunak</div>
                                                                <div className="text-[10px] text-slate-400">Lab Komputer 1 &bull; Sedang Berlangsung</div>
                                                            </div>
                                                        </div>
                                                        <span className="text-[10px] font-bold text-emerald-600 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded-md">
                                                            Dibuka
                                                        </span>
                                                    </div>

                                                    <div className="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-between">
                                                        <div className="flex items-center gap-3">
                                                            <div className="w-8 h-8 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center font-bold text-xs">
                                                                <i data-lucide="layers" className="w-4 h-4"></i>
                                                            </div>
                                                            <div>
                                                                <div className="text-xs font-bold text-slate-800">TJKT - Jaringan Komputer</div>
                                                                <div className="text-[10px] text-slate-400">Lab Cisco Network &bull; Jam 10:15 WIB</div>
                                                            </div>
                                                        </div>
                                                        <span className="text-[10px] font-bold text-slate-500 bg-slate-200 px-2 py-0.5 rounded-md">
                                                            Terkunci
                                                        </span>
                                                    </div>
                                                </div>

                                                <div className="pt-2">
                                                    <div className="bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-2xl p-4 flex items-center justify-between shadow-md">
                                                        <div>
                                                            <div className="text-[10px] uppercase font-bold text-blue-200">Siswa Aktif Hari Ini</div>
                                                            <div className="text-lg font-black tracking-tight">1,248 / 1,280 Siswa</div>
                                                        </div>
                                                        <span className="text-xs bg-white/20 px-2.5 py-1 rounded-lg font-bold">97.5% Hadir</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </main>

                            <footer className="w-full bg-white border-t border-slate-200 py-6 text-center text-xs text-slate-400">
                                &copy; 2026 SMK Mutuharjo Surakarta &bull; SIMUSA E-Learning Learning Management System
                            </footer>
                        </div>
                    )}

                    {/* ============================================================== */}
                    {/* COMPONENT 3: STUDENT DASHBOARD (currentView === 'dashboard')   */}
                    {/* ============================================================== */}
                    {currentView === 'dashboard' && (
                        <div className="min-h-screen bg-slate-50 flex">
                            
                            {/* ---------------------------------------------------------- */}
                            {/* A. FULL-HEIGHT LEFT SIDEBAR (Fixed Height Fix)            */}
                            {/* ---------------------------------------------------------- */}
                            <aside className="w-64 bg-white border-r border-slate-200 flex flex-col h-screen sticky top-0 shrink-0 z-30 select-none">
                                
                                {/* Top Brand Logo */}
                                <div className="p-6 border-b border-slate-100 flex items-center justify-between">
                                    <div className="flex items-center gap-3">
                                        <div className="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center font-black text-xl shadow-md shadow-blue-500/20">
                                            M
                                        </div>
                                        <div>
                                            <h2 className="text-sm font-extrabold text-slate-900 leading-tight">SMK Mutuharjo</h2>
                                            <p className="text-[10px] text-blue-600 font-bold uppercase tracking-wider">PORTAL SISWA</p>
                                        </div>
                                    </div>
                                </div>

                                {/* Menu Items */}
                                <div className="flex-1 py-6 px-4 space-y-1.5 overflow-y-auto">
                                    <div className="text-[10px] font-bold text-slate-400 uppercase tracking-widest px-3 mb-2">
                                        Menu Utama
                                    </div>

                                    {/* Active Menu: Beranda */}
                                    <button className="w-full flex items-center gap-3 px-3.5 py-3 rounded-2xl bg-blue-600 text-white font-bold text-xs shadow-md shadow-blue-600/20 transition-all text-left cursor-pointer">
                                        <i data-lucide="home" className="w-4 h-4"></i>
                                        <span>Beranda Belajar</span>
                                    </button>

                                    <button className="w-full flex items-center gap-3 px-3.5 py-3 rounded-2xl text-slate-600 hover:text-slate-900 hover:bg-slate-100 font-semibold text-xs transition-all text-left cursor-pointer">
                                        <i data-lucide="calendar" className="w-4 h-4 text-slate-400"></i>
                                        <span>Jadwal Pelajaran</span>
                                    </button>

                                    <button className="w-full flex items-center justify-between px-3.5 py-3 rounded-2xl text-slate-600 hover:text-slate-900 hover:bg-slate-100 font-semibold text-xs transition-all text-left cursor-pointer">
                                        <div className="flex items-center gap-3">
                                            <i data-lucide="check-square" className="w-4 h-4 text-slate-400"></i>
                                            <span>Tugas &amp; Proyek</span>
                                        </div>
                                        <span className="bg-amber-100 text-amber-700 text-[10px] font-bold px-1.5 py-0.5 rounded-full">2</span>
                                    </button>

                                    <button className="w-full flex items-center gap-3 px-3.5 py-3 rounded-2xl text-slate-600 hover:text-slate-900 hover:bg-slate-100 font-semibold text-xs transition-all text-left cursor-pointer">
                                        <i data-lucide="book-open" className="w-4 h-4 text-slate-400"></i>
                                        <span>Materi &amp; Jobsheet</span>
                                    </button>

                                    <button className="w-full flex items-center gap-3 px-3.5 py-3 rounded-2xl text-slate-600 hover:text-slate-900 hover:bg-slate-100 font-semibold text-xs transition-all text-left cursor-pointer">
                                        <i data-lucide="award" className="w-4 h-4 text-slate-400"></i>
                                        <span>Nilai &amp; Rapor Mutu</span>
                                    </button>

                                    {/* Sub-section */}
                                    <div className="text-[10px] font-bold text-slate-400 uppercase tracking-widest px-3 mt-6 mb-2">
                                        Akses Navigasi
                                    </div>

                                    <button 
                                        onClick={() => setCurrentView('landing')}
                                        className="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-slate-600 hover:text-blue-600 hover:bg-blue-50 text-xs font-semibold transition-all text-left cursor-pointer"
                                    >
                                        <span>Halaman Publik</span>
                                        <i data-lucide="chevron-right" className="w-3.5 h-3.5 text-slate-400"></i>
                                    </button>
                                </div>

                                {/* Bottom: Settings button pushed to the very bottom */}
                                <div className="mt-auto p-4 border-t border-slate-100 space-y-2">
                                    <button className="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 hover:text-slate-900 hover:bg-slate-100 font-semibold text-xs transition-all text-left cursor-pointer">
                                        <i data-lucide="settings" className="w-4 h-4 text-slate-400"></i>
                                        <span>Pengaturan Akun</span>
                                    </button>

                                    <button 
                                        onClick={handleLogout}
                                        className="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-rose-600 hover:bg-rose-50 font-bold text-xs transition-all text-left cursor-pointer"
                                    >
                                        <i data-lucide="log-out" className="w-4 h-4"></i>
                                        <span>Keluar (Logout)</span>
                                    </button>
                                </div>
                            </aside>

                            {/* ---------------------------------------------------------- */}
                            {/* B. MAIN CONTENT AREA                                       */}
                            {/* ---------------------------------------------------------- */}
                            <div className="flex-1 flex flex-col h-screen overflow-y-auto">
                                
                                {/* Top Navbar */}
                                <header className="h-20 bg-white border-b border-slate-200 px-8 flex items-center justify-between shrink-0 sticky top-0 z-20">
                                    
                                    {/* Search Bar */}
                                    <div className="relative w-80">
                                        <i data-lucide="search" className="w-4 h-4 text-slate-400 absolute left-3.5 top-3"></i>
                                        <input 
                                            type="text" 
                                            placeholder="Cari materi, jadwal, guru, tugas..." 
                                            className="w-full bg-slate-50 border border-slate-200 rounded-xl py-2 pl-10 pr-4 text-xs font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition-all"
                                        />
                                    </div>

                                    {/* Profile & Notifications */}
                                    <div className="flex items-center gap-4">
                                        <button 
                                            onClick={() => setCurrentView('landing')}
                                            className="text-xs font-bold text-blue-600 hover:bg-blue-50 px-3 py-1.5 rounded-lg border border-blue-200 hidden sm:block cursor-pointer"
                                        >
                                            &larr; Halaman Depan
                                        </button>

                                        <button className="p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-xl relative transition-all cursor-pointer">
                                            <i data-lucide="bell" className="w-5 h-5"></i>
                                            <span className="w-2 h-2 bg-rose-500 rounded-full absolute top-2 right-2 ring-2 ring-white"></span>
                                        </button>

                                        <div className="h-8 w-px bg-slate-200"></div>

                                        <div className="flex items-center gap-3 pl-1">
                                            <div className="w-9 h-9 rounded-full bg-gradient-to-tr from-blue-600 to-indigo-600 text-white font-extrabold flex items-center justify-center text-xs shadow-xs">
                                                {studentData.avatar}
                                            </div>
                                            <div className="text-left hidden md:block">
                                                <div className="text-xs font-bold text-slate-900 leading-tight">{studentData.name}</div>
                                                <div className="text-[10px] font-semibold text-slate-400">{studentData.class} &bull; {studentData.major}</div>
                                            </div>
                                        </div>
                                    </div>
                                </header>

                                {/* Scrollable Dashboard Content */}
                                <div className="p-8 space-y-8 max-w-7xl w-full mx-auto">
                                    
                                    {/* DYNAMIC HERO BANNER (PPLG Tech Theme: bg-slate-900 text-white with code SVGs) */}
                                    <div className="w-full rounded-[2.5rem] p-8 md:p-12 relative overflow-hidden flex flex-col md:flex-row items-center justify-between shadow-xl bg-slate-900 text-white">
                                        
                                        {/* Code-related SVG Ornaments */}
                                        <div className="absolute -top-8 -left-8 text-white/5 font-mono text-9xl font-black select-none pointer-events-none">
                                            &#123;
                                        </div>
                                        <div className="absolute -bottom-10 right-24 text-white/5 font-mono text-9xl font-black select-none pointer-events-none">
                                            &#125;
                                        </div>
                                        <div className="absolute top-6 right-1/4 text-white/5 font-mono text-6xl font-bold select-none pointer-events-none">
                                            &lt;/&gt;
                                        </div>
                                        <div className="absolute bottom-6 left-1/3 text-white/5 font-mono text-5xl font-bold select-none pointer-events-none">
                                            &lt;div&gt;
                                        </div>
                                        
                                        {/* Left Hero Content */}
                                        <div className="z-10 relative max-w-xl space-y-3">
                                            <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-white/10 text-emerald-400 border border-white/20">
                                                <span className="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                                <span>Sesi Praktik Lab PPLG Sedang Berlangsung</span>
                                            </div>

                                            <h1 className="text-3xl md:text-4xl font-extrabold text-white tracking-tight">
                                                Waktunya Ngoding, {studentData.name}! 💻
                                            </h1>

                                            <p className="text-slate-300 text-xs md:text-sm leading-relaxed">
                                                Sesi kelas produktif Pengembangan Perangkat Lunak &amp; Gim sedang aktif. Selesaikan modul responsive UI Tailwind dan kirimkan commit kode kamu hari ini.
                                            </p>

                                            <div className="pt-2 flex items-center gap-4 text-xs text-slate-300 font-medium">
                                                <span className="flex items-center gap-1.5">
                                                    <i data-lucide="clock" className="w-4 h-4 text-blue-400"></i> Jam ke 2 &ndash; 3 (07:30 - 09:00 WIB)
                                                </span>
                                                <span>&bull;</span>
                                                <span>Ruang: <strong>Lab Komputer 1 RPL</strong></span>
                                            </div>
                                        </div>

                                        {/* Right Highlight Box */}
                                        <div className="mt-8 md:mt-0 z-10 relative rounded-3xl p-6 border border-white/20 bg-white/10 backdrop-blur-md text-white flex flex-col gap-3 min-w-[280px] shadow-lg">
                                            <span className="uppercase tracking-widest text-[10px] text-blue-200 font-bold">Materi Aktif</span>
                                            <div>
                                                <h4 className="text-base font-extrabold text-white">Pemrograman Web &amp; Frontend</h4>
                                                <p className="text-xs text-slate-300">Pengampu: <strong>Budi Santoso, S.Kom</strong></p>
                                            </div>
                                            <button 
                                                onClick={() => alert("Mengalihkan ke Ruang Belajar Pemrograman Web...")}
                                                className="w-full mt-2 bg-blue-600 hover:bg-blue-500 text-white font-bold py-2.5 px-4 rounded-xl text-xs text-center transition-all shadow-md flex items-center justify-center gap-1.5 cursor-pointer"
                                            >
                                                <span>Masuk Sesi Sekarang</span>
                                                <i data-lucide="arrow-right" className="w-3.5 h-3.5"></i>
                                            </button>
                                        </div>
                                    </div>

                                    {/* SECTION: CHRONOLOGICAL COURSE CARDS (Jadwal Hari Ini) */}
                                    <div className="space-y-4">
                                        <div className="flex items-center justify-between">
                                            <div>
                                                <h3 className="text-xl font-extrabold text-slate-900 tracking-tight">Jadwal Kelas Hari Ini</h3>
                                                <p className="text-xs text-slate-500">Urutan kronologis sesi pelajaran dari pagi hingga siang hari.</p>
                                            </div>
                                            <span className="text-xs font-mono font-bold bg-white border border-slate-200 px-3 py-1.5 rounded-xl text-slate-600 shadow-2xs">
                                                Kamis, 12 Nov 2026
                                            </span>
                                        </div>

                                        {/* Grid Wrapper */}
                                        <div className="grid grid-cols-1 md:grid-cols-3 gap-6">

                                            {/* --------------------------------------------------------- */}
                                            {/* CARD 1 (Past / Left Column): Pendidikan Pancasila          */}
                                            {/* --------------------------------------------------------- */}
                                            <div className="bg-white rounded-[2rem] p-6 border border-slate-200 shadow-sm hover:shadow-md transition-all flex flex-col">
                                                <div className="mb-4">
                                                    <span className="bg-blue-50 text-blue-600 text-[10px] font-extrabold px-3 py-1.5 rounded-full w-max flex items-center gap-1.5 border border-blue-100">
                                                        <i data-lucide="check-circle-2" className="w-3 h-3 text-blue-600"></i>
                                                        MATERI TERSEDIA
                                                    </span>
                                                </div>

                                                <h4 className="text-xl font-bold text-slate-800 mb-1 leading-snug">Pendidikan Pancasila</h4>
                                                <p className="text-sm font-semibold text-slate-500 mb-3 font-mono">06:30 - 07:15 WIB</p>
                                                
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

                                            {/* --------------------------------------------------------- */}
                                            {/* CARD 2 (Active / Middle Column): Pemrograman Web           */}
                                            {/* --------------------------------------------------------- */}
                                            <div className="bg-white rounded-[2rem] p-6 border-2 border-blue-500 shadow-xl relative overflow-hidden flex flex-col transform hover:-translate-y-1 transition-all">
                                                {/* Subtle Glow */}
                                                <div className="absolute -top-12 -right-12 w-28 h-28 bg-blue-100 rounded-full blur-2xl pointer-events-none"></div>

                                                <div className="mb-4">
                                                    <span className="bg-emerald-100 border border-emerald-200 text-emerald-700 text-[10px] font-extrabold px-3 py-1.5 rounded-full flex items-center gap-2 w-max shadow-xs">
                                                        <span className="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
                                                        KELAS DIBUKA
                                                    </span>
                                                </div>

                                                <h4 className="text-xl font-bold text-slate-900 mb-1 leading-snug">Pemrograman Web</h4>
                                                <p className="text-sm font-bold text-blue-600 mb-3 font-mono">07:30 - 09:00 WIB</p>
                                                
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
                                                    <i data-lucide="arrow-right" className="w-4 h-4"></i>
                                                </button>
                                            </div>

                                            {/* --------------------------------------------------------- */}
                                            {/* CARD 3 (Future / Right Column): Basis Data & SQL           */}
                                            {/* --------------------------------------------------------- */}
                                            <div className="bg-slate-50/80 rounded-[2rem] p-6 border border-slate-200 relative flex flex-col overflow-hidden">
                                                {/* Background Faint Lock Icon */}
                                                <div className="absolute top-4 right-4 text-slate-200 pointer-events-none select-none">
                                                    <i data-lucide="lock" className="w-20 h-20"></i>
                                                </div>

                                                <div className="mb-4 relative z-10">
                                                    <span className="bg-slate-200 text-slate-500 text-[10px] font-extrabold px-3 py-1.5 rounded-full flex items-center gap-1.5 w-max">
                                                        <i data-lucide="lock" className="w-3 h-3 text-slate-500"></i>
                                                        TERKUNCI
                                                    </span>
                                                </div>

                                                <h4 className="text-xl font-bold text-slate-400 mb-1 leading-snug relative z-10">Basis Data &amp; SQL</h4>
                                                <p className="text-sm font-semibold text-slate-400 mb-3 font-mono relative z-10">10:15 - 11:45 WIB</p>
                                                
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
                                                    <i data-lucide="lock" className="w-3.5 h-3.5 text-slate-400"></i>
                                                    <span>Terbuka nanti</span>
                                                </button>
                                            </div>

                                        </div>

                                        {/* Sub-note */}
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

