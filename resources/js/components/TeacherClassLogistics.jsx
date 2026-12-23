import React, { useState } from 'react';

// === RAW INLINE SVGs (Zero external libraries) ===
const RawIcons = {
    GraduationCap: () => (
        <svg className="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
            <path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z" />
        </svg>
    ),
    ArrowLeft: () => (
        <svg className="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
            <path strokeLinecap="round" strokeLinejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
    ),
    BookOpen: () => (
        <svg className="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
            <path strokeLinecap="round" strokeLinejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
        </svg>
    ),
    ClipboardList: () => (
        <svg className="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
            <path strokeLinecap="round" strokeLinejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
        </svg>
    ),
    Award: () => (
        <svg className="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
            <path strokeLinecap="round" strokeLinejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
        </svg>
    ),
    Calendar: () => (
        <svg className="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
            <path strokeLinecap="round" strokeLinejoin="round" d="M8 7V3m8 7V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
        </svg>
    ),
    Database: () => (
        <svg className="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
            <ellipse cx="12" cy="5" rx="9" ry="3" />
            <path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3" />
            <path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5" />
        </svg>
    ),
    Settings: () => (
        <svg className="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
            <path strokeLinecap="round" strokeLinejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
            <path strokeLinecap="round" strokeLinejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
        </svg>
    ),
    Plus: () => (
        <svg className="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2.5}>
            <path strokeLinecap="round" strokeLinejoin="round" d="M12 4v16m8-8H4" />
        </svg>
    ),
    Search: () => (
        <svg className="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
            <path strokeLinecap="round" strokeLinejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg>
    ),
    Check: () => (
        <svg className="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={3}>
            <path strokeLinecap="round" strokeLinejoin="round" d="M5 13l4 4L19 7" />
        </svg>
    )
};

export default function TeacherClassLogistics({ onBackToDashboard }) {
    // Navigation state toggling between logistics views: 'jadwal' | 'pengaturan' | 'bank'
    const [activeMenu, setActiveMenu] = useState('jadwal');

    // State for Settings Form
    const [className, setClassName] = useState('X RPL 1 - Pemrograman Web Dasar');
    const [kkm, setKkm] = useState('75');
    const [tugasWeight, setTugasWeight] = useState('40');
    const [kuisWeight, setKuisWeight] = useState('60');
    const [lockSequential, setLockSequential] = useState(true);
    const [showDiscussion, setShowDiscussion] = useState(true);
    const [allowRetake, setAllowRetake] = useState(false);
    const [savedNotification, setSavedNotification] = useState(false);

    // Schedule sample data
    const scheduleData = [
        {
            day: 'Senin',
            title: 'Pemrograman Web Dasar',
            details: 'X RPL 1 · Lab Komputer 02 · 07.30 - 10.00'
        },
        {
            day: 'Selasa',
            title: 'Administrasi Server Jaringan',
            details: 'XI TKJ 2 · Lab Cisco & Jaringan · 08.00 - 11.30'
        },
        {
            day: 'Rabu',
            title: 'Pemrograman Berorientasi Objek',
            details: 'XII RPL 2 · Lab RPL & Software · 07.30 - 11.00'
        },
        {
            day: 'Kamis',
            title: 'Dasar Desain Grafis & UI',
            details: 'X DKV 1 · Studio Multimedia · 08.00 - 10.30'
        }
    ];

    // Bank Soal sample data
    const bankQuestions = [
        {
            id: 1,
            title: 'Kuis Modul 1: HTML5 & Struktur Semantik',
            details: '5 soal · Pilihan ganda · Dipakai di 2 kelas'
        },
        {
            id: 2,
            title: 'Kuis Modul 2: CSS Flexbox',
            details: '5 soal · Pilihan ganda · Dipakai di 1 kelas'
        },
        {
            id: 3,
            title: 'Ulangan Tengah Semester',
            details: '20 soal · Pilihan ganda & esai · Belum dipakai'
        }
    ];

    const handleSaveSettings = (e) => {
        e.preventDefault();
        setSavedNotification(true);
        setTimeout(() => setSavedNotification(false), 3000);
    };

    return (
        <div className="min-h-screen bg-slate-50 flex flex-col lg:flex-row font-sans text-slate-800 antialiased">
            {/* ================= LEFT SIDEBAR ================= */}
            <aside className="w-full lg:w-72 bg-white border-r border-slate-200/80 p-5 flex flex-col justify-between shrink-0">
                <div className="space-y-6">
                    {/* Brand */}
                    <div className="flex items-center gap-3 px-1">
                        <img src="/images/logo-smk-mutuharjo.png" alt="Logo SMK Muhammadiyah 1 Sukoharjo" className="w-10 h-10 object-contain shrink-0" />
                        <div>
                            <h2 className="font-black text-sm tracking-tight text-slate-900 leading-none">SMK Mutuharjo</h2>
                            <p className="text-[10px] font-bold text-blue-600 tracking-wider uppercase mt-1">Teacher Portal</p>
                        </div>
                    </div>

                    {/* Back Button */}
                    <button
                        type="button"
                        onClick={onBackToDashboard}
                        className="w-full flex items-center justify-center gap-2 px-3 py-2.5 rounded-2xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold transition-all shadow-2xs hover:border-slate-300 cursor-pointer group"
                    >
                        <RawIcons.ArrowLeft />
                        <span>Kembali ke Dashboard</span>
                    </button>

                    {/* Class Context Card */}
                    <div className="bg-slate-50 border border-slate-100 rounded-2xl p-3.5">
                        <span className="px-2 py-0.5 text-[10px] font-extrabold bg-blue-50 text-blue-700 rounded-md border border-blue-100">
                            X RPL 1
                        </span>
                        <h3 className="font-extrabold text-xs text-slate-900 leading-tight mt-1.5">
                            Pemrograman Web Dasar
                        </h3>
                        <p className="text-[10px] text-slate-400 mt-0.5">Rekayasa Perangkat Lunak</p>
                    </div>

                    {/* Navigation Items */}
                    <nav className="flex flex-col gap-1.5">
                        {/* Inactive Standard Menus */}
                        <button
                            type="button"
                            onClick={() => setActiveMenu('pembelajaran')}
                            className={`w-full flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-semibold text-xs transition-colors cursor-pointer ${activeMenu === 'pembelajaran'
                                ? 'bg-blue-600 text-white font-bold shadow-md shadow-blue-500/20'
                                : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50'
                                }`}
                        >
                            <RawIcons.BookOpen />
                            <span>Pembelajaran</span>
                        </button>

                        <button
                            type="button"
                            onClick={() => setActiveMenu('tugas')}
                            className={`w-full flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-semibold text-xs transition-colors cursor-pointer ${activeMenu === 'tugas'
                                ? 'bg-blue-600 text-white font-bold shadow-md shadow-blue-500/20'
                                : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50'
                                }`}
                        >
                            <RawIcons.ClipboardList />
                            <span>Tugas</span>
                        </button>

                        <button
                            type="button"
                            onClick={() => setActiveMenu('nilai')}
                            className={`w-full flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-semibold text-xs transition-colors cursor-pointer ${activeMenu === 'nilai'
                                ? 'bg-blue-600 text-white font-bold shadow-md shadow-blue-500/20'
                                : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50'
                                }`}
                        >
                            <RawIcons.Award />
                            <span>Nilai</span>
                        </button>

                        {/* Interactive Logistics States */}
                        <button
                            type="button"
                            onClick={() => setActiveMenu('jadwal')}
                            className={`w-full flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-semibold text-xs transition-all cursor-pointer ${activeMenu === 'jadwal'
                                ? 'bg-blue-600 text-white font-bold shadow-md shadow-blue-500/20'
                                : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50'
                                }`}
                        >
                            <RawIcons.Calendar />
                            <span>Jadwal Mengajar</span>
                        </button>

                        <button
                            type="button"
                            onClick={() => setActiveMenu('bank')}
                            className={`w-full flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-semibold text-xs transition-all cursor-pointer ${activeMenu === 'bank'
                                ? 'bg-blue-600 text-white font-bold shadow-md shadow-blue-500/20'
                                : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50'
                                }`}
                        >
                            <RawIcons.Database />
                            <span>Bank Soal</span>
                        </button>

                        <button
                            type="button"
                            onClick={() => setActiveMenu('pengaturan')}
                            className={`w-full flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-semibold text-xs transition-all cursor-pointer ${activeMenu === 'pengaturan'
                                ? 'bg-blue-600 text-white font-bold shadow-md shadow-blue-500/20'
                                : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50'
                                }`}
                        >
                            <RawIcons.Settings />
                            <span>Pengaturan Kelas</span>
                        </button>
                    </nav>
                </div>
            </aside>

            {/* ================= MAIN CONTENT AREA ================= */}
            <main className="flex-1 p-6 md:p-8 overflow-y-auto">
                <div className="max-w-5xl mx-auto space-y-6">

                    {/* TOP BREADCRUMB & SEARCH BAR */}
                    <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <nav className="flex items-center gap-2 text-xs font-medium text-slate-400 flex-wrap">
                            <button onClick={onBackToDashboard} className="hover:text-slate-700 transition cursor-pointer">Portal Guru</button>
                            <span>/</span>
                            <span>Kelas Saya</span>
                            <span>/</span>
                            <span className="text-slate-700 font-semibold">X RPL 1</span>
                            <span>/</span>
                            <span className="font-bold text-blue-600 capitalize">
                                {activeMenu === 'jadwal' ? 'Jadwal Mengajar' : activeMenu === 'pengaturan' ? 'Pengaturan Kelas' : activeMenu === 'bank' ? 'Bank Soal' : activeMenu}
                            </span>
                        </nav>

                        <div className="flex items-center gap-3">
                            <div className="relative w-64">
                                <div className="absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400">
                                    <RawIcons.Search />
                                </div>
                                <input
                                    type="text"
                                    placeholder="Cari kelas, siswa, materi..."
                                    className="w-full pl-10 pr-4 py-2 bg-white border border-slate-200 rounded-full text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition-all shadow-2xs"
                                />
                            </div>

                            <div className="flex items-center gap-2 pl-2 border-l border-slate-200">
                                <div className="w-8 h-8 rounded-full bg-blue-600 text-white font-bold text-xs flex items-center justify-center">
                                    HG
                                </div>
                                <div className="hidden sm:block text-left">
                                    <p className="text-xs font-bold text-slate-800 leading-tight">Hendra Gunawan</p>
                                    <p className="text-[10px] text-slate-400">Guru Pengampu</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {/* ================= VIEW 1: JADWAL MENGAJAR ================= */}
                    {activeMenu === 'jadwal' && (
                        <div className="space-y-6">
                            {/* Header */}
                            <div className="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
                                <h1 className="text-2xl font-black text-slate-900 tracking-tight">Jadwal Mengajar</h1>
                                <p className="text-xs text-slate-500 mt-1">
                                    Jadwal tatap muka semua kelas yang kamu ampu.
                                </p>
                            </div>

                            {/* Schedule Cards List */}
                            <div className="flex flex-col gap-4">
                                {scheduleData.map((item, idx) => (
                                    <div
                                        key={idx}
                                        className="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition-all flex flex-col md:flex-row md:items-center justify-between gap-4"
                                    >
                                        <div className="flex items-center gap-5">
                                            {/* Left Badge */}
                                            <div className="bg-blue-50 text-blue-600 font-extrabold text-sm px-6 py-2.5 rounded-xl border border-blue-100 text-center min-w-[100px] shrink-0">
                                                {item.day}
                                            </div>

                                            {/* Middle Content */}
                                            <div>
                                                <h3 className="font-bold text-lg text-slate-900 leading-tight">
                                                    {item.title}
                                                </h3>
                                                <p className="text-sm text-slate-500 mt-1 font-medium">
                                                    {item.details}
                                                </p>
                                            </div>
                                        </div>

                                        {/* Right Actions */}
                                        <div className="flex items-center gap-3 self-end md:self-auto shrink-0">
                                            <button
                                                type="button"
                                                className="px-4 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-xs font-bold text-slate-700 transition cursor-pointer shadow-2xs"
                                            >
                                                Siapkan Pembelajaran
                                            </button>
                                            <button
                                                type="button"
                                                className="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition shadow-sm shadow-blue-500/20 cursor-pointer"
                                            >
                                                Masuk Kelas
                                            </button>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>
                    )}

                    {/* ================= VIEW 2: PENGATURAN KELAS ================= */}
                    {activeMenu === 'pengaturan' && (
                        <div className="space-y-6">
                            {/* Header */}
                            <div className="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
                                <h1 className="text-2xl font-black text-slate-900 tracking-tight">Pengaturan Kelas</h1>
                                <p className="text-xs text-slate-500 mt-1">
                                    Atur penilaian dan aturan belajar untuk kelas ini.
                                </p>
                            </div>

                            {/* Settings Form Card */}
                            <form onSubmit={handleSaveSettings} className="bg-white p-8 rounded-2xl border border-slate-200 flex flex-col gap-6 max-w-3xl shadow-sm">
                                {savedNotification && (
                                    <div className="p-3.5 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold rounded-xl flex items-center gap-2">
                                        <span className="w-2 h-2 rounded-full bg-emerald-500"></span>
                                        <span>Perubahan pengaturan kelas berhasil disimpan!</span>
                                    </div>
                                )}

                                <div>
                                    <label className="block text-xs font-bold text-slate-700 mb-1.5">
                                        Nama kelas
                                    </label>
                                    <input
                                        type="text"
                                        value={className}
                                        onChange={(e) => setClassName(e.target.value)}
                                        className="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-900 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                                    />
                                </div>

                                <div>
                                    <label className="block text-xs font-bold text-slate-700 mb-1.5">
                                        Batas nilai lulus (KKM)
                                    </label>
                                    <input
                                        type="number"
                                        value={kkm}
                                        onChange={(e) => setKkm(e.target.value)}
                                        className="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-900 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                                    />
                                </div>

                                <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label className="block text-xs font-bold text-slate-700 mb-1.5">
                                            Bobot tugas (%)
                                        </label>
                                        <input
                                            type="number"
                                            value={tugasWeight}
                                            onChange={(e) => setTugasWeight(e.target.value)}
                                            className="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-900 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                                        />
                                    </div>
                                    <div>
                                        <label className="block text-xs font-bold text-slate-700 mb-1.5">
                                            Bobot kuis (%)
                                        </label>
                                        <input
                                            type="number"
                                            value={kuisWeight}
                                            onChange={(e) => setKuisWeight(e.target.value)}
                                            className="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-900 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                                        />
                                    </div>
                                </div>

                                {/* Checkbox List */}
                                <div className="space-y-3 pt-2">
                                    <label className="flex items-center gap-3 p-3.5 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer transition">
                                        <input
                                            type="checkbox"
                                            checked={lockSequential}
                                            onChange={(e) => setLockSequential(e.target.checked)}
                                            className="w-4 h-4 rounded text-blue-600 focus:ring-blue-500"
                                        />
                                        <span className="text-xs font-bold text-slate-800">
                                            Kunci modul berurutan (materi berikutnya terbuka setelah selesai)
                                        </span>
                                    </label>

                                    <label className="flex items-center gap-3 p-3.5 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer transition">
                                        <input
                                            type="checkbox"
                                            checked={showDiscussion}
                                            onChange={(e) => setShowDiscussion(e.target.checked)}
                                            className="w-4 h-4 rounded text-blue-600 focus:ring-blue-500"
                                        />
                                        <span className="text-xs font-bold text-slate-800">
                                            Tampilkan pembahasan jawaban setelah kuis selesai
                                        </span>
                                    </label>

                                    <label className="flex items-center gap-3 p-3.5 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer transition">
                                        <input
                                            type="checkbox"
                                            checked={allowRetake}
                                            onChange={(e) => setAllowRetake(e.target.checked)}
                                            className="w-4 h-4 rounded text-blue-600 focus:ring-blue-500"
                                        />
                                        <span className="text-xs font-bold text-slate-800">
                                            Izinkan siswa mengulang kuis
                                        </span>
                                    </label>
                                </div>

                                <div className="pt-2">
                                    <button
                                        type="submit"
                                        className="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl transition shadow-sm shadow-blue-500/20 cursor-pointer"
                                    >
                                        Simpan Perubahan
                                    </button>
                                </div>
                            </form>
                        </div>
                    )}

                    {/* ================= VIEW 3: BANK SOAL ================= */}
                    {activeMenu === 'bank' && (
                        <div className="space-y-6">
                            {/* Header */}
                            <div className="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                <div>
                                    <h1 className="text-2xl font-black text-slate-900 tracking-tight">Bank Soal</h1>
                                    <p className="text-xs text-slate-500 mt-1">
                                        Simpan soal sekali, pakai ulang di kuis kelas mana pun.
                                    </p>
                                </div>

                                <button
                                    type="button"
                                    className="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition shadow-xs cursor-pointer self-start sm:self-center"
                                >
                                    <RawIcons.Plus />
                                    <span>Buat Soal Baru</span>
                                </button>
                            </div>

                            {/* Question Bank Cards List */}
                            <div className="flex flex-col gap-4">
                                {bankQuestions.map((q) => (
                                    <div
                                        key={q.id}
                                        className="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition-all flex flex-col sm:flex-row sm:items-center justify-between gap-4"
                                    >
                                        <div>
                                            <h3 className="font-bold text-lg text-slate-900 leading-tight">
                                                {q.title}
                                            </h3>
                                            <p className="text-sm text-slate-500 mt-1 font-medium">
                                                {q.details}
                                            </p>
                                        </div>

                                        <div className="flex items-center gap-2.5 self-end sm:self-auto shrink-0">
                                            <button
                                                type="button"
                                                className="px-4 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-xs font-bold text-slate-700 transition cursor-pointer shadow-2xs"
                                            >
                                                Edit
                                            </button>
                                            <button
                                                type="button"
                                                className="px-4 py-2 rounded-xl border border-blue-200 text-blue-600 hover:bg-blue-50 text-xs font-bold transition cursor-pointer"
                                            >
                                                Pakai di Kelas Lain
                                            </button>
                                            <button
                                                type="button"
                                                className="px-5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition shadow-sm shadow-blue-500/20 cursor-pointer"
                                            >
                                                Jadikan Kuis
                                            </button>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>
                    )}

                    {/* Fallback for Pembelajaran / Tugas / Nilai if clicked from sidebar */}
                    {(activeMenu === 'pembelajaran' || activeMenu === 'tugas' || activeMenu === 'nilai') && (
                        <div className="bg-white rounded-2xl p-8 border border-slate-200/80 shadow-sm text-center space-y-4">
                            <div className="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center mx-auto">
                                <RawIcons.BookOpen />
                            </div>
                            <h2 className="text-lg font-extrabold text-slate-900 capitalize">Menu {activeMenu}</h2>
                            <p className="text-xs text-slate-500 max-w-md mx-auto">
                                Tampilan terpadu modul kurikulum, penugasan, dan penilaian kelas X RPL 1.
                            </p>
                            <button
                                type="button"
                                onClick={() => setActiveMenu('jadwal')}
                                className="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold shadow-xs cursor-pointer"
                            >
                                Kembali ke Jadwal Mengajar
                            </button>
                        </div>
                    )}

                </div>
            </main>
        </div>
    );
}
