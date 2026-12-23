import React, { useState } from 'react';

// === RAW INLINE SVGs (Zero external libraries) ===
const RawIcons = {
    ArrowLeft: () => (
        <svg className="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
            <path strokeLinecap="round" strokeLinejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
    ),
    Plus: () => (
        <svg className="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2.5}>
            <path strokeLinecap="round" strokeLinejoin="round" d="M12 4v16m8-8H4" />
        </svg>
    ),
    Edit: () => (
        <svg className="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
            <path strokeLinecap="round" strokeLinejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
        </svg>
    ),
    Trash: () => (
        <svg className="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
            <path strokeLinecap="round" strokeLinejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
        </svg>
    ),
    Eye: () => (
        <svg className="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
            <path strokeLinecap="round" strokeLinejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            <path strokeLinecap="round" strokeLinejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
        </svg>
    ),
    EyeOff: () => (
        <svg className="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
            <path strokeLinecap="round" strokeLinejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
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
    Download: () => (
        <svg className="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
            <path strokeLinecap="round" strokeLinejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
        </svg>
    ),
    Search: () => (
        <svg className="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
            <path strokeLinecap="round" strokeLinejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg>
    ),
    ChevronDown: () => (
        <svg className="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
            <path strokeLinecap="round" strokeLinejoin="round" d="M19 9l-7 7-7-7" />
        </svg>
    ),
    Check: () => (
        <svg className="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2.5}>
            <path strokeLinecap="round" strokeLinejoin="round" d="M5 13l4 4L19 7" />
        </svg>
    ),
    GraduationCap: () => (
        <svg className="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
            <path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z" />
        </svg>
    ),
    Folder: () => (
        <svg className="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
            <path strokeLinecap="round" strokeLinejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
        </svg>
    ),
    FileText: () => (
        <svg className="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
            <path strokeLinecap="round" strokeLinejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
        </svg>
    ),
    HelpCircle: () => (
        <svg className="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
            <path strokeLinecap="round" strokeLinejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
    )
};

export default function TeacherClassManagement({ onBackToDashboard, onNavigateSchedule }) {
    // Navigation State
    const [activeMenu, setActiveMenu] = useState('pembelajaran'); // 'pembelajaran' | 'tugas' | 'nilai' | 'jadwal' | 'bank_soal' | 'pengaturan'
    
    // Sub-tab State for Pembelajaran
    const [pembelajaranTab, setPembelajaranTab] = useState('kurikulum'); // 'ringkasan' | 'kurikulum' | 'pengaturan'
    
    // Sub-view State for Kuis Editing
    const [kuisSubView, setKuisSubView] = useState(null); // null | 'edit_kuis'
    const [kuisTab, setKuisTab] = useState('pengaturan'); // 'ringkasan' | 'soal' | 'pengaturan'

    // Form states
    const [judulPembelajaran, setJudulPembelajaran] = useState('Dasar-Dasar Database Kelas X');
    const [deskripsiSingkat, setDeskripsiSingkat] = useState('Mengenal database, tabel, kolom, baris, dan tipe data sebagai dasar menyimpan data aplikasi.');
    const [module1Desc, setModule1Desc] = useState('Kenapa Butuh Database? Mempelajari definisi data, DBMS, relasional database, dan pemodelan dasar.');
    
    // Sample items for Module 1
    const [moduleItems, setModuleItems] = useState([
        { id: 1, type: 'materi', label: 'Materi', title: 'Pengenalan & Mengapa Butuh Database' },
        { id: 2, type: 'materi', label: 'Materi', title: 'KONSEP DASAR DATABASE & TABEL' },
        { id: 3, type: 'materi', label: 'Materi', title: 'TIPE DATA: VARCHAR, INT, DATE & BOOLEAN' },
        { id: 4, type: 'materi', label: 'Materi', title: 'PRIMARY KEY & FOREIGN KEY' },
        { id: 5, type: 'kuis', label: 'Kuis', title: 'Kuis: Dasar Database (5 soal)' },
    ]);

    // Nilai table data
    const studentGrades = [
        { id: 1, name: 'Rizky Pratama', nis: '24.1101', t1: 90, t2: 85, kuis: 80, avg: 85, status: 'Tuntas' },
        { id: 2, name: 'Nadia Putri', nis: '24.1102', t1: 88, t2: 90, kuis: 85, avg: 88, status: 'Tuntas' },
    ];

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

                    {/* Active Class Card Context */}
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
                            Pemrograman Web Dasar
                        </h3>
                        <p className="text-[10px] text-slate-400 mt-0.5">Rekayasa Perangkat Lunak</p>
                    </div>

                    {/* Navigation Menu List */}
                    <nav className="flex flex-col gap-1.5">
                        <button
                            type="button"
                            onClick={() => { setActiveMenu('pembelajaran'); setKuisSubView(null); }}
                            className={`w-full flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-bold text-xs transition-all cursor-pointer ${
                                activeMenu === 'pembelajaran'
                                    ? 'bg-blue-600 text-white shadow-md shadow-blue-500/20'
                                    : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50 font-semibold'
                            }`}
                        >
                            <RawIcons.BookOpen />
                            <span>Pembelajaran</span>
                        </button>

                        <button
                            type="button"
                            onClick={() => { setActiveMenu('tugas'); setKuisSubView(null); }}
                            className={`w-full flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-bold text-xs transition-all cursor-pointer ${
                                activeMenu === 'tugas'
                                    ? 'bg-blue-600 text-white shadow-md shadow-blue-500/20'
                                    : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50 font-semibold'
                            }`}
                        >
                            <RawIcons.ClipboardList />
                            <span>Tugas</span>
                        </button>

                        <button
                            type="button"
                            onClick={() => { setActiveMenu('nilai'); setKuisSubView(null); }}
                            className={`w-full flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-bold text-xs transition-all cursor-pointer ${
                                activeMenu === 'nilai'
                                    ? 'bg-blue-600 text-white shadow-md shadow-blue-500/20'
                                    : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50 font-semibold'
                            }`}
                        >
                            <RawIcons.Award />
                            <span>Nilai</span>
                        </button>

                        <button
                            type="button"
                            onClick={() => {
                                if (onNavigateSchedule) onNavigateSchedule();
                                else setActiveMenu('jadwal');
                            }}
                            className={`w-full flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-bold text-xs transition-all cursor-pointer ${
                                activeMenu === 'jadwal'
                                    ? 'bg-blue-600 text-white shadow-md shadow-blue-500/20'
                                    : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50 font-semibold'
                            }`}
                        >
                            <RawIcons.Calendar />
                            <span>Jadwal Mengajar</span>
                        </button>

                        <button
                            type="button"
                            onClick={() => { setActiveMenu('bank_soal'); setKuisSubView(null); }}
                            className={`w-full flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-bold text-xs transition-all cursor-pointer ${
                                activeMenu === 'bank_soal'
                                    ? 'bg-blue-600 text-white shadow-md shadow-blue-500/20'
                                    : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50 font-semibold'
                            }`}
                        >
                            <RawIcons.Database />
                            <span>Bank Soal</span>
                        </button>

                        <button
                            type="button"
                            onClick={() => { setActiveMenu('pengaturan'); setKuisSubView(null); }}
                            className={`w-full flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-bold text-xs transition-all cursor-pointer ${
                                activeMenu === 'pengaturan'
                                    ? 'bg-blue-600 text-white shadow-md shadow-blue-500/20'
                                    : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50 font-semibold'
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
                <div className="max-w-6xl mx-auto space-y-6">

                    {/* TOP BREADCRUMB & HEADER BAR */}
                    <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <nav className="flex items-center gap-2 text-xs font-medium text-slate-400 flex-wrap">
                            <button onClick={onBackToDashboard} className="hover:text-slate-700 transition cursor-pointer">Portal Guru</button>
                            <span>/</span>
                            <span>Kelas Saya</span>
                            <span>/</span>
                            <span className="font-semibold text-slate-700">X RPL 1</span>
                            <span>/</span>
                            <span className="font-bold text-blue-600 capitalize">
                                {activeMenu === 'pembelajaran' ? 'Pembelajaran' : activeMenu === 'tugas' ? 'Tugas' : activeMenu === 'nilai' ? 'Nilai' : activeMenu}
                            </span>
                            {activeMenu === 'pembelajaran' && (
                                <>
                                    <span>/</span>
                                    <span className="text-slate-600">{judulPembelajaran}</span>
                                    <span>/</span>
                                    <span className="text-blue-600 font-bold capitalize">{kuisSubView ? 'Edit Kuis' : pembelajaranTab}</span>
                                </>
                            )}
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

                    {/* ================= VIEW 1: PEMBELAJARAN ================= */}
                    {activeMenu === 'pembelajaran' && !kuisSubView && (
                        <div className="space-y-6">
                            {/* Class Title Header */}
                            <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                <div>
                                    <div className="flex items-center gap-3">
                                        <h1 className="text-2xl font-black text-slate-900 tracking-tight">{judulPembelajaran}</h1>
                                        <span className="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                            Terbit
                                        </span>
                                    </div>
                                    <p className="text-xs text-slate-500 mt-1">
                                        Pembelajaran • tayang di <span className="font-semibold text-slate-700">X RPL 1, XII RPL 2</span>
                                    </p>
                                </div>

                                <div className="flex items-center gap-2.5">
                                    <button 
                                        type="button" 
                                        className="px-4 py-2 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-xs font-bold transition shadow-2xs cursor-pointer"
                                    >
                                        Pratinjau
                                    </button>
                                    <button 
                                        type="button" 
                                        className="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold transition shadow-sm shadow-blue-500/20 cursor-pointer"
                                    >
                                        Perbarui
                                    </button>
                                </div>
                            </div>

                            {/* Sub-Tabs: Ringkasan, Kurikulum, Pengaturan */}
                            <div className="flex items-center gap-8 border-b border-slate-200 text-sm font-bold">
                                <button
                                    type="button"
                                    onClick={() => setPembelajaranTab('ringkasan')}
                                    className={`pb-3 transition-colors cursor-pointer ${
                                        pembelajaranTab === 'ringkasan'
                                            ? 'text-blue-600 border-b-2 border-blue-600'
                                            : 'text-slate-500 hover:text-slate-800'
                                    }`}
                                >
                                    Ringkasan
                                </button>
                                <button
                                    type="button"
                                    onClick={() => setPembelajaranTab('kurikulum')}
                                    className={`pb-3 transition-colors cursor-pointer ${
                                        pembelajaranTab === 'kurikulum'
                                            ? 'text-blue-600 border-b-2 border-blue-600'
                                            : 'text-slate-500 hover:text-slate-800'
                                    }`}
                                >
                                    Kurikulum
                                </button>
                                <button
                                    type="button"
                                    onClick={() => setPembelajaranTab('pengaturan')}
                                    className={`pb-3 transition-colors cursor-pointer ${
                                        pembelajaranTab === 'pengaturan'
                                            ? 'text-blue-600 border-b-2 border-blue-600'
                                            : 'text-slate-500 hover:text-slate-800'
                                    }`}
                                >
                                    Pengaturan
                                </button>
                            </div>

                            {/* TAB 1: RINGKASAN */}
                            {pembelajaranTab === 'ringkasan' && (
                                <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                                    <div className="lg:col-span-2 bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-4">
                                        <div>
                                            <label className="block text-xs font-bold text-slate-700 mb-1">Judul pembelajaran</label>
                                            <input
                                                type="text"
                                                value={judulPembelajaran}
                                                onChange={(e) => setJudulPembelajaran(e.target.value)}
                                                className="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                                            />
                                        </div>

                                        <div>
                                            <label className="block text-xs font-bold text-slate-700 mb-1">Deskripsi singkat</label>
                                            <textarea
                                                rows={4}
                                                value={deskripsiSingkat}
                                                onChange={(e) => setDeskripsiSingkat(e.target.value)}
                                                className="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                                            />
                                            <p className="text-[11px] text-slate-400 mt-1">Cukup judul dan deskripsi singkat. Isi materi dan kuis dibuat di tab Kurikulum.</p>
                                        </div>
                                    </div>

                                    {/* Sidebar Penerbitan */}
                                    <div className="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-4">
                                        <h3 className="font-bold text-sm text-slate-900">Penerbitan</h3>
                                        <p className="text-xs text-slate-500">Pilih kelas yang menerima pembelajaran ini. Tidak perlu dibuat ulang.</p>

                                        <div>
                                            <label className="block text-xs font-bold text-slate-700 mb-1">Status</label>
                                            <select className="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold">
                                                <option>Terbit</option>
                                                <option>Draf</option>
                                            </select>
                                        </div>

                                        <div className="space-y-2 pt-2">
                                            <label className="flex items-center gap-2 p-2.5 rounded-xl border border-blue-200 bg-blue-50/50 cursor-pointer">
                                                <input type="checkbox" defaultChecked className="rounded text-blue-600 focus:ring-blue-500" />
                                                <div className="text-xs">
                                                    <p className="font-bold text-slate-900">X RPL 1 • Pemrograman Web Dasar</p>
                                                    <p className="text-[10px] text-slate-500">36 siswa</p>
                                                </div>
                                            </label>

                                            <label className="flex items-center gap-2 p-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer">
                                                <input type="checkbox" className="rounded text-blue-600 focus:ring-blue-500" />
                                                <div className="text-xs">
                                                    <p className="font-bold text-slate-900">XI TKJ 2 • Administrasi Server Jaringan</p>
                                                    <p className="text-[10px] text-slate-500">34 siswa</p>
                                                </div>
                                            </label>

                                            <label className="flex items-center gap-2 p-2.5 rounded-xl border border-blue-200 bg-blue-50/50 cursor-pointer">
                                                <input type="checkbox" defaultChecked className="rounded text-blue-600 focus:ring-blue-500" />
                                                <div className="text-xs">
                                                    <p className="font-bold text-slate-900">XII RPL 2 • Pemrograman Berorientasi Objek</p>
                                                    <p className="text-[10px] text-slate-500">35 siswa</p>
                                                </div>
                                            </label>

                                            <label className="flex items-center gap-2 p-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer">
                                                <input type="checkbox" className="rounded text-blue-600 focus:ring-blue-500" />
                                                <div className="text-xs">
                                                    <p className="font-bold text-slate-900">X DKV 1 • Dasar Desain Grafis & UI</p>
                                                    <p className="text-[10px] text-slate-500">36 siswa</p>
                                                </div>
                                            </label>
                                        </div>

                                        <div className="p-3 bg-blue-50 text-blue-700 rounded-xl text-xs font-semibold text-center">
                                            Tayang untuk 71 siswa di 2 kelas
                                        </div>

                                        <button type="button" className="w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl transition shadow-xs cursor-pointer">
                                            Simpan Penerbitan
                                        </button>
                                    </div>
                                </div>
                            )}

                            {/* TAB 2: KURIKULUM (MODULE BUILDER) */}
                            {pembelajaranTab === 'kurikulum' && (
                                <div className="space-y-6">
                                    {/* Top Action bar */}
                                    <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white p-4 rounded-2xl border border-slate-200/80 shadow-2xs">
                                        <p className="text-xs text-slate-600 font-medium">
                                            Susun modul, lalu isi tiap modul dengan materi teks, video, dokumen tugas, atau kuis pilihan ganda.
                                        </p>
                                        <button 
                                            type="button"
                                            className="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition shadow-xs cursor-pointer shrink-0"
                                        >
                                            <RawIcons.Plus />
                                            <span>Tambah Modul</span>
                                        </button>
                                    </div>

                                    {/* MODULE BUILDER CARD 1: Modul 1: Pengenalan Database */}
                                    <div className="bg-white rounded-2xl border-2 border-blue-200 shadow-sm overflow-hidden">
                                        {/* Module Header */}
                                        <div className="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                            <div className="flex items-center gap-3">
                                                <h3 className="text-base font-extrabold text-slate-900">Modul 1: Pengenalan Database</h3>
                                                <span className="px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-600">
                                                    {moduleItems.length} Item
                                                </span>
                                            </div>

                                            <div className="flex items-center gap-2">
                                                <button type="button" className="px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 text-xs font-bold text-slate-700 cursor-pointer">
                                                    Ubah Nama
                                                </button>
                                                <button type="button" className="px-3 py-1.5 rounded-lg border border-rose-200 text-rose-600 hover:bg-rose-50 text-xs font-bold cursor-pointer">
                                                    Hapus Modul
                                                </button>
                                            </div>
                                        </div>

                                        {/* Module Description Textarea */}
                                        <div className="px-5 pt-4">
                                            <textarea
                                                rows={2}
                                                value={module1Desc}
                                                onChange={(e) => setModule1Desc(e.target.value)}
                                                className="w-full p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700 focus:outline-none focus:border-blue-500 focus:bg-white transition"
                                                placeholder="Deskripsi singkat modul..."
                                            />
                                        </div>

                                        {/* List of Module Items */}
                                        <div className="divide-y divide-slate-100 p-5 pt-3">
                                            {moduleItems.map((item, idx) => (
                                                <div key={item.id} className="py-3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 group hover:bg-slate-50/60 -mx-3 px-3 rounded-xl transition">
                                                    <div className="flex items-center gap-3">
                                                        <span className="text-xs font-mono font-bold text-slate-400 w-4">{idx + 1}.</span>
                                                        <span className={`px-2.5 py-0.5 rounded-md text-[11px] font-bold ${
                                                            item.type === 'materi'
                                                                ? 'bg-blue-50 text-blue-700 border border-blue-100'
                                                                : 'bg-purple-50 text-purple-700 border border-purple-100'
                                                        }`}>
                                                            {item.label}
                                                        </span>
                                                        <span className="text-xs font-bold text-slate-800">{item.title}</span>
                                                    </div>

                                                    <div className="flex items-center gap-2 self-end sm:self-auto opacity-90 group-hover:opacity-100 transition-opacity">
                                                        <button 
                                                            type="button" 
                                                            className="px-2.5 py-1 text-slate-500 hover:text-slate-800 text-[11px] font-semibold rounded hover:bg-slate-100 cursor-pointer flex items-center gap-1"
                                                        >
                                                            <RawIcons.EyeOff />
                                                            <span>Sembunyikan</span>
                                                        </button>
                                                        <button 
                                                            type="button" 
                                                            onClick={() => {
                                                                if (item.type === 'kuis') {
                                                                    setKuisSubView('edit_kuis');
                                                                }
                                                            }}
                                                            className="px-2.5 py-1 text-blue-600 hover:text-blue-800 text-[11px] font-bold rounded hover:bg-blue-50 cursor-pointer flex items-center gap-1"
                                                        >
                                                            <RawIcons.Edit />
                                                            <span>Edit</span>
                                                        </button>
                                                        <button 
                                                            type="button" 
                                                            className="px-2.5 py-1 text-rose-500 hover:text-rose-700 text-[11px] font-semibold rounded hover:bg-rose-50 cursor-pointer flex items-center gap-1"
                                                        >
                                                            <RawIcons.Trash />
                                                            <span>Hapus</span>
                                                        </button>
                                                    </div>
                                                </div>
                                            ))}
                                        </div>

                                        {/* Footer Actions of Modul 1 */}
                                        <div className="p-4 bg-slate-50 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                            <div className="flex items-center gap-2">
                                                <button
                                                    type="button"
                                                    className="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition shadow-xs cursor-pointer"
                                                >
                                                    <RawIcons.Plus />
                                                    <span>Tambah Materi</span>
                                                </button>
                                                <button
                                                    type="button"
                                                    onClick={() => setKuisSubView('edit_kuis')}
                                                    className="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-purple-300 bg-white hover:bg-purple-50 text-purple-700 text-xs font-bold transition cursor-pointer"
                                                >
                                                    <RawIcons.Plus />
                                                    <span>Tambah Kuis</span>
                                                </button>
                                            </div>

                                            <button
                                                type="button"
                                                className="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-100 text-slate-700 text-xs font-bold transition cursor-pointer"
                                            >
                                                <RawIcons.Folder />
                                                <span>Ambil dari Bank Konten</span>
                                            </button>
                                        </div>
                                    </div>

                                    {/* MODULE CARD 2 (Collapsed): Modul 2: Membuat Database */}
                                    <div className="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex items-center justify-between">
                                        <div className="flex items-center gap-3">
                                            <h3 className="text-sm font-bold text-slate-800">Modul 2: Membuat Database & Tabel Relasional</h3>
                                            <span className="px-2 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-500">
                                                3 Item
                                            </span>
                                        </div>

                                        <button type="button" className="px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 text-xs font-bold text-slate-700 cursor-pointer flex items-center gap-1">
                                            <span>Buka Modul</span>
                                            <RawIcons.ChevronDown />
                                        </button>
                                    </div>
                                </div>
                            )}

                            {/* TAB 3: PENGATURAN */}
                            {pembelajaranTab === 'pengaturan' && (
                                <div className="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-4">
                                    <h3 className="font-bold text-base text-slate-900">Pengaturan Pembelajaran</h3>
                                    <p className="text-xs text-slate-500">Kelola akses, urutan materi, dan visibilitas untuk siswa.</p>
                                    <div className="space-y-3 pt-2">
                                        <label className="flex items-center gap-3 p-3 rounded-xl border border-slate-200 cursor-pointer">
                                            <input type="checkbox" defaultChecked className="rounded text-blue-600 focus:ring-blue-500" />
                                            <div>
                                                <p className="text-xs font-bold text-slate-800">Buka akses modul secara bertahap (Prerequisite)</p>
                                                <p className="text-[11px] text-slate-400">Siswa wajib menyelesaikan modul sebelumnya sebelum membuka modul selanjutnya.</p>
                                            </div>
                                        </label>
                                        <label className="flex items-center gap-3 p-3 rounded-xl border border-slate-200 cursor-pointer">
                                            <input type="checkbox" defaultChecked className="rounded text-blue-600 focus:ring-blue-500" />
                                            <div>
                                                <p className="text-xs font-bold text-slate-800">Kirim notifikasi otomatis ke siswa saat modul baru terbit</p>
                                                <p className="text-[11px] text-slate-400">Notifikasi akan muncul di dashboard portal belajar siswa.</p>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                            )}
                        </div>
                    )}

                    {/* ================= EDIT KUIS SUB-VIEW ================= */}
                    {activeMenu === 'pembelajaran' && kuisSubView === 'edit_kuis' && (
                        <div className="space-y-6">
                            {/* Kuis Header */}
                            <div className="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm flex items-center justify-between">
                                <div className="flex items-center gap-3">
                                    <h2 className="text-xl font-black text-slate-900">Edit Kuis</h2>
                                    <span className="px-2 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                        Draf
                                    </span>
                                    <span className="text-xs text-slate-400 font-medium">Modul 1: Pengenalan Database</span>
                                </div>

                                <button
                                    type="button"
                                    onClick={() => setKuisSubView(null)}
                                    className="px-4 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-xs font-bold text-slate-700 cursor-pointer"
                                >
                                    Tutup
                                </button>
                            </div>

                            {/* Kuis Tabs: Ringkasan, Soal, Pengaturan */}
                            <div className="inline-flex p-1 bg-slate-100/80 rounded-2xl gap-1">
                                <button
                                    type="button"
                                    onClick={() => setKuisTab('ringkasan')}
                                    className={`px-4 py-2 rounded-xl text-xs font-bold transition-all cursor-pointer ${
                                        kuisTab === 'ringkasan' ? 'bg-white text-blue-600 shadow-xs' : 'text-slate-600 hover:text-slate-900'
                                    }`}
                                >
                                    Ringkasan
                                </button>
                                <button
                                    type="button"
                                    onClick={() => setKuisTab('soal')}
                                    className={`px-4 py-2 rounded-xl text-xs font-bold transition-all cursor-pointer ${
                                        kuisTab === 'soal' ? 'bg-white text-blue-600 shadow-xs' : 'text-slate-600 hover:text-slate-900'
                                    }`}
                                >
                                    Soal
                                </button>
                                <button
                                    type="button"
                                    onClick={() => setKuisTab('pengaturan')}
                                    className={`px-4 py-2 rounded-xl text-xs font-bold transition-all cursor-pointer ${
                                        kuisTab === 'pengaturan' ? 'bg-white text-blue-600 shadow-xs' : 'text-slate-600 hover:text-slate-900'
                                    }`}
                                >
                                    Pengaturan
                                </button>
                            </div>

                            {/* KUIS TAB 1: RINGKASAN */}
                            {kuisTab === 'ringkasan' && (
                                <div className="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-4">
                                    <div>
                                        <label className="block text-xs font-bold text-slate-700 mb-1">Judul kuis</label>
                                        <input
                                            type="text"
                                            defaultValue="Kuis: Dasar Database"
                                            className="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-blue-500"
                                        />
                                    </div>
                                    <div>
                                        <label className="block text-xs font-bold text-slate-700 mb-1">Modul</label>
                                        <select className="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold">
                                            <option>Modul 1: Pengenalan Database</option>
                                            <option>Modul 2: Membuat Database & Tabel</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label className="block text-xs font-bold text-slate-700 mb-1">Deskripsi singkat</label>
                                        <textarea
                                            rows={3}
                                            defaultValue="Kuis untuk mengecek pemahaman tentang konsep dasar database."
                                            className="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-blue-500"
                                        />
                                    </div>
                                    <div>
                                        <label className="block text-xs font-bold text-slate-700 mb-1">Petunjuk pengerjaan untuk siswa</label>
                                        <textarea
                                            rows={3}
                                            placeholder="Contoh: Pilih satu jawaban yang paling tepat."
                                            className="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-blue-500"
                                        />
                                    </div>
                                </div>
                            )}

                            {/* KUIS TAB 2: SOAL */}
                            {kuisTab === 'soal' && (
                                <div className="space-y-4">
                                    <div className="flex items-center justify-between">
                                        <h3 className="font-bold text-base text-slate-900">Daftar Soal</h3>
                                        <span className="text-xs text-slate-500 font-semibold">5 Soal • Total 5 Poin</span>
                                    </div>

                                    {/* Question 1 Expanded Card */}
                                    <div className="bg-white rounded-2xl border-2 border-blue-200 p-6 shadow-sm space-y-4">
                                        <div className="flex items-center justify-between">
                                            <div className="flex items-center gap-2">
                                                <h4 className="font-extrabold text-sm text-slate-900">Soal 1: Apa kepanjangan DBMS?</h4>
                                                <span className="px-2 py-0.5 rounded text-[11px] font-bold bg-blue-50 text-blue-700">Pilihan Ganda (1 jawaban)</span>
                                            </div>
                                            <button type="button" className="text-xs font-bold text-rose-600 hover:bg-rose-50 px-2 py-1 rounded cursor-pointer">
                                                Hapus Soal
                                            </button>
                                        </div>

                                        {/* Editor Area */}
                                        <div>
                                            <label className="block text-xs font-bold text-slate-700 mb-1">Pertanyaan</label>
                                            <div className="border border-slate-200 rounded-xl overflow-hidden">
                                                <div className="bg-slate-50 p-2 border-b border-slate-200 flex items-center gap-2 text-xs font-semibold">
                                                    <button type="button" className="px-2 py-1 bg-white border border-slate-200 rounded shadow-2xs">Tambah Gambar</button>
                                                    <span className="text-slate-300">|</span>
                                                    <button type="button" className="px-1.5 py-0.5 font-bold hover:bg-slate-200 rounded">B</button>
                                                    <button type="button" className="px-1.5 py-0.5 italic hover:bg-slate-200 rounded">I</button>
                                                    <button type="button" className="px-1.5 py-0.5 underline hover:bg-slate-200 rounded">U</button>
                                                    <button type="button" className="px-2 py-0.5 hover:bg-slate-200 rounded">Daftar</button>
                                                    <button type="button" className="px-2 py-0.5 hover:bg-slate-200 rounded">Tautan</button>
                                                </div>
                                                <textarea
                                                    rows={2}
                                                    defaultValue="Apa kepanjangan DBMS?"
                                                    className="w-full p-3 text-sm focus:outline-none"
                                                />
                                            </div>
                                        </div>

                                        {/* Options */}
                                        <div className="space-y-2">
                                            <div className="flex items-center justify-between">
                                                <label className="text-xs font-bold text-slate-700">Atur Jawaban</label>
                                                <span className="text-[11px] text-slate-400">Pilih satu jawaban benar</span>
                                            </div>

                                            <div className="space-y-2">
                                                <div className="flex items-center gap-2">
                                                    <input type="text" defaultValue="Database Management System" className="flex-1 px-3 py-2 rounded-xl border border-slate-200 text-xs font-medium" />
                                                    <label className="flex items-center gap-1.5 px-3 py-2 rounded-xl border border-blue-200 bg-blue-50/60 text-xs font-bold text-blue-700 cursor-pointer">
                                                        <input type="radio" name="ans1" defaultChecked className="text-blue-600 focus:ring-blue-500" />
                                                        <span>Jawaban benar</span>
                                                    </label>
                                                    <button type="button" className="px-2 py-2 text-rose-500 text-xs hover:bg-rose-50 rounded-lg">Hapus</button>
                                                </div>

                                                <div className="flex items-center gap-2">
                                                    <input type="text" defaultValue="Data Base Main System" className="flex-1 px-3 py-2 rounded-xl border border-slate-200 text-xs font-medium" />
                                                    <label className="flex items-center gap-1.5 px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 cursor-pointer">
                                                        <input type="radio" name="ans1" className="text-blue-600 focus:ring-blue-500" />
                                                        <span>Jawaban benar</span>
                                                    </label>
                                                    <button type="button" className="px-2 py-2 text-rose-500 text-xs hover:bg-rose-50 rounded-lg">Hapus</button>
                                                </div>

                                                <div className="flex items-center gap-2">
                                                    <input type="text" defaultValue="Digital Basic Management System" className="flex-1 px-3 py-2 rounded-xl border border-slate-200 text-xs font-medium" />
                                                    <label className="flex items-center gap-1.5 px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 cursor-pointer">
                                                        <input type="radio" name="ans1" className="text-blue-600 focus:ring-blue-500" />
                                                        <span>Jawaban benar</span>
                                                    </label>
                                                    <button type="button" className="px-2 py-2 text-rose-500 text-xs hover:bg-rose-50 rounded-lg">Hapus</button>
                                                </div>

                                                <div className="flex items-center gap-2">
                                                    <input type="text" defaultValue="Data Backup Management Solution" className="flex-1 px-3 py-2 rounded-xl border border-slate-200 text-xs font-medium" />
                                                    <label className="flex items-center gap-1.5 px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 cursor-pointer">
                                                        <input type="radio" name="ans1" className="text-blue-600 focus:ring-blue-500" />
                                                        <span>Jawaban benar</span>
                                                    </label>
                                                    <button type="button" className="px-2 py-2 text-rose-500 text-xs hover:bg-rose-50 rounded-lg">Hapus</button>
                                                </div>
                                            </div>
                                        </div>

                                        {/* Pembahasan */}
                                        <div>
                                            <label className="block text-xs font-bold text-slate-700 mb-1">Pembahasan</label>
                                            <textarea
                                                rows={2}
                                                defaultValue="DBMS adalah singkatan dari Database Management System, yaitu perangkat lunak untuk mengelola database seperti MySQL."
                                                className="w-full p-3 rounded-xl border border-slate-200 text-xs text-slate-700 focus:outline-none"
                                            />
                                            <p className="text-[10px] text-slate-400 mt-0.5">Tampil di halaman pembahasan setelah siswa selesai mengerjakan kuis.</p>
                                        </div>
                                    </div>

                                    {/* Question 2-5 Collapsed Cards */}
                                    <div className="bg-white rounded-2xl border border-slate-200 p-4 flex items-center justify-between">
                                        <div className="flex items-center gap-3">
                                            <span className="font-bold text-xs text-slate-800">Soal 2: MySQL termasuk salah satu DBMS.</span>
                                            <span className="px-2 py-0.5 rounded text-[10px] font-bold bg-purple-50 text-purple-700">Benar / Salah</span>
                                        </div>
                                        <button type="button" className="px-3 py-1 rounded-lg border border-slate-200 text-xs font-bold hover:bg-slate-50">Buka</button>
                                    </div>

                                    <div className="bg-white rounded-2xl border border-slate-200 p-4 flex items-center justify-between">
                                        <div className="flex items-center gap-3">
                                            <span className="font-bold text-xs text-slate-800">Soal 3: Pilih semua yang termasuk DBMS.</span>
                                            <span className="px-2 py-0.5 rounded text-[10px] font-bold bg-purple-50 text-purple-700">Pilihan Ganda (lebih dari 1 jawaban)</span>
                                        </div>
                                        <button type="button" className="px-3 py-1 rounded-lg border border-slate-200 text-xs font-bold hover:bg-slate-50">Buka</button>
                                    </div>

                                    <div className="bg-white rounded-2xl border border-slate-200 p-4 flex items-center justify-between">
                                        <div className="flex items-center gap-3">
                                            <span className="font-bold text-xs text-slate-800">Soal 4: Perintah SQL untuk menampilkan data adalah ___</span>
                                            <span className="px-2 py-0.5 rounded text-[10px] font-bold bg-purple-50 text-purple-700">Isian Singkat</span>
                                        </div>
                                        <button type="button" className="px-3 py-1 rounded-lg border border-slate-200 text-xs font-bold hover:bg-slate-50">Buka</button>
                                    </div>

                                    <div className="bg-white rounded-2xl border border-slate-200 p-4 flex items-center justify-between">
                                        <div className="flex items-center gap-3">
                                            <span className="font-bold text-xs text-slate-800">Soal 5: [TULIS SOAL 5]</span>
                                            <span className="px-2 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-blue-700">Pilihan Ganda</span>
                                        </div>
                                        <button type="button" className="px-3 py-1 rounded-lg border border-slate-200 text-xs font-bold hover:bg-slate-50">Buka</button>
                                    </div>

                                    {/* Add question toolbar */}
                                    <div className="bg-white rounded-2xl border border-slate-200 p-4 flex flex-col sm:flex-row items-center gap-3">
                                        <input type="text" placeholder="Tulis soal baru..." className="flex-1 px-3 py-2 rounded-xl border border-slate-200 text-xs" />
                                        <select className="px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold">
                                            <option>Pilihan Ganda (1 jawaban)</option>
                                            <option>Pilihan Ganda (banyak jawaban)</option>
                                            <option>Benar / Salah</option>
                                            <option>Isian Singkat</option>
                                        </select>
                                        <button type="button" className="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold shrink-0">
                                            + Tambah Soal
                                        </button>
                                        <button type="button" className="px-4 py-2 border border-slate-200 hover:bg-slate-50 rounded-xl text-xs font-bold shrink-0">
                                            Ambil dari Bank Soal
                                        </button>
                                    </div>
                                </div>
                            )}

                            {/* KUIS TAB 3: PENGATURAN */}
                            {kuisTab === 'pengaturan' && (
                                <div className="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-6">
                                    <div className="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                        <div>
                                            <label className="block text-xs font-bold text-slate-700 mb-1">Durasi (menit)</label>
                                            <input type="number" defaultValue={10} className="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold" />
                                        </div>
                                        <div>
                                            <label className="block text-xs font-bold text-slate-700 mb-1">Batas nilai lulus (KKM)</label>
                                            <input type="number" defaultValue={75} className="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold" />
                                        </div>
                                        <div>
                                            <label className="block text-xs font-bold text-slate-700 mb-1">Jumlah percobaan</label>
                                            <input type="number" defaultValue={1} className="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold" />
                                        </div>
                                    </div>

                                    <div className="space-y-3">
                                        <label className="flex items-center gap-3 p-3.5 rounded-xl border border-slate-200 cursor-pointer">
                                            <input type="checkbox" defaultChecked className="rounded text-blue-600 focus:ring-blue-500 w-4 h-4" />
                                            <span className="text-xs font-bold text-slate-800">Acak urutan soal</span>
                                        </label>

                                        <label className="flex items-center gap-3 p-3.5 rounded-xl border border-slate-200 cursor-pointer">
                                            <input type="checkbox" defaultChecked className="rounded text-blue-600 focus:ring-blue-500 w-4 h-4" />
                                            <span className="text-xs font-bold text-slate-800">Acak urutan opsi jawaban</span>
                                        </label>

                                        <label className="flex items-center gap-3 p-3.5 rounded-xl border border-slate-200 cursor-pointer">
                                            <input type="checkbox" defaultChecked className="rounded text-blue-600 focus:ring-blue-500 w-4 h-4" />
                                            <span className="text-xs font-bold text-slate-800">Tampilkan nilai setelah kuis selesai</span>
                                        </label>

                                        <label className="flex items-center gap-3 p-3.5 rounded-xl border border-slate-200 cursor-pointer">
                                            <input type="checkbox" defaultChecked className="rounded text-blue-600 focus:ring-blue-500 w-4 h-4" />
                                            <span className="text-xs font-bold text-slate-800">Tampilkan pembahasan dan jawaban benar setelah kuis selesai</span>
                                        </label>

                                        <label className="flex items-center gap-3 p-3.5 rounded-xl border border-slate-200 cursor-pointer">
                                            <input type="checkbox" className="rounded text-blue-600 focus:ring-blue-500 w-4 h-4" />
                                            <span className="text-xs font-bold text-slate-800">Izinkan siswa mengulang kuis</span>
                                        </label>
                                    </div>

                                    <div className="p-3.5 bg-blue-50 text-blue-800 rounded-xl text-xs font-medium">
                                        Kuis tayang otomatis di kelas yang dipilih pada pembelajaran ini: <span className="font-bold">X RPL 1, XII RPL 2</span>
                                    </div>
                                </div>
                            )}

                            {/* Kuis Bottom Action Bar */}
                            <div className="flex items-center justify-between pt-4">
                                <button type="button" className="px-4 py-2 border border-rose-200 text-rose-600 hover:bg-rose-50 text-xs font-bold rounded-xl cursor-pointer">
                                    Hapus Kuis
                                </button>
                                <div className="flex items-center gap-2">
                                    <button 
                                        type="button" 
                                        onClick={() => setKuisSubView(null)}
                                        className="px-4 py-2 border border-slate-200 hover:bg-slate-50 text-xs font-bold text-slate-700 rounded-xl cursor-pointer"
                                    >
                                        Batal
                                    </button>
                                    <button type="button" className="px-4 py-2 bg-blue-50 text-blue-700 hover:bg-blue-100 text-xs font-bold rounded-xl cursor-pointer">
                                        Simpan Draf
                                    </button>
                                    <button 
                                        type="button" 
                                        onClick={() => setKuisSubView(null)}
                                        className="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl cursor-pointer shadow-xs"
                                    >
                                        Perbarui
                                    </button>
                                </div>
                            </div>
                        </div>
                    )}

                    {/* ================= VIEW 2: TUGAS ================= */}
                    {activeMenu === 'tugas' && (
                        <div className="space-y-6">
                            {/* Header */}
                            <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                <div>
                                    <h1 className="text-2xl font-black text-slate-900 tracking-tight">Tugas</h1>
                                    <p className="text-xs text-slate-500 mt-1">
                                        Buat tugas sekali, terbitkan ke kelas yang kamu ampu. Pantau progres pengumpulan dan beri nilai siswa.
                                    </p>
                                </div>

                                <button
                                    type="button"
                                    className="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition shadow-xs cursor-pointer self-start sm:self-center"
                                >
                                    <RawIcons.Plus />
                                    <span>Buat Tugas</span>
                                </button>
                            </div>

                            {/* Task Cards List */}
                            <div className="flex flex-col gap-4">
                                {/* Task Card 1 */}
                                <div className="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col gap-4">
                                    <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                                        <div className="flex items-center gap-2 flex-wrap">
                                            <span className="px-2.5 py-0.5 rounded-md text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                                X RPL 1
                                            </span>
                                            <span className="px-2.5 py-0.5 rounded-md text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                                XII RPL 2
                                            </span>
                                            <span className="text-slate-300">•</span>
                                            <span className="text-xs font-semibold text-slate-500">Tenggat 24 Jan 2025</span>
                                        </div>
                                    </div>

                                    <div>
                                        <h3 className="text-base font-extrabold text-slate-900 leading-tight">
                                            Tugas 1: Halaman Profil HTML5
                                        </h3>
                                        <p className="text-xs text-slate-500 mt-1">
                                            Terkumpul <span className="font-bold text-slate-800">60</span> dari 71 siswa
                                        </p>
                                    </div>

                                    {/* Progress bar */}
                                    <div className="w-full bg-slate-100 h-2.5 rounded-full overflow-hidden">
                                        <div className="bg-blue-600 h-full rounded-full" style={{ width: '84.5%' }}></div>
                                    </div>

                                    {/* Action Row */}
                                    <div className="flex items-center justify-end gap-2 pt-1">
                                        <button type="button" className="px-3.5 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-xs font-bold text-slate-700 cursor-pointer">
                                            Edit
                                        </button>
                                        <button type="button" className="px-3.5 py-2 rounded-xl border border-blue-200 text-blue-600 hover:bg-blue-50 text-xs font-bold cursor-pointer">
                                            Terbitkan ke Kelas Lain
                                        </button>
                                        <button type="button" className="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-xs cursor-pointer">
                                            Periksa Tugas
                                        </button>
                                    </div>
                                </div>

                                {/* Task Card 2 */}
                                <div className="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col gap-4">
                                    <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                                        <div className="flex items-center gap-2 flex-wrap">
                                            <span className="px-2.5 py-0.5 rounded-md text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                                X RPL 1
                                            </span>
                                            <span className="text-slate-300">•</span>
                                            <span className="text-xs font-semibold text-slate-500">Tenggat 31 Jan 2025</span>
                                        </div>
                                    </div>

                                    <div>
                                        <h3 className="text-base font-extrabold text-slate-900 leading-tight">
                                            Tugas 2: Navbar Responsif dengan Flexbox
                                        </h3>
                                        <p className="text-xs text-slate-500 mt-1">
                                            Terkumpul <span className="font-bold text-slate-800">28</span> dari 36 siswa
                                        </p>
                                    </div>

                                    {/* Progress bar */}
                                    <div className="w-full bg-slate-100 h-2.5 rounded-full overflow-hidden">
                                        <div className="bg-blue-600 h-full rounded-full" style={{ width: '77.7%' }}></div>
                                    </div>

                                    {/* Action Row */}
                                    <div className="flex items-center justify-end gap-2 pt-1">
                                        <button type="button" className="px-3.5 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-xs font-bold text-slate-700 cursor-pointer">
                                            Edit
                                        </button>
                                        <button type="button" className="px-3.5 py-2 rounded-xl border border-blue-200 text-blue-600 hover:bg-blue-50 text-xs font-bold cursor-pointer">
                                            Terbitkan ke Kelas Lain
                                        </button>
                                        <button type="button" className="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-xs cursor-pointer">
                                            Periksa Tugas
                                        </button>
                                    </div>
                                </div>

                                {/* Task Card 3 (Draf) */}
                                <div className="bg-white p-6 rounded-2xl border border-dashed border-slate-300 shadow-2xs flex flex-col gap-4">
                                    <div className="flex items-center justify-between">
                                        <div className="flex items-center gap-2">
                                            <span className="px-2 py-0.5 rounded text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                                Draf
                                            </span>
                                            <span className="text-xs text-slate-400">Belum diterbitkan</span>
                                        </div>
                                    </div>

                                    <div>
                                        <h3 className="text-base font-extrabold text-slate-700 leading-tight">
                                            Tugas 3: [JUDUL TUGAS]
                                        </h3>
                                        <p className="text-xs text-slate-400 mt-1">
                                            Terkumpul 0 dari 36 siswa
                                        </p>
                                    </div>

                                    <div className="flex items-center justify-end gap-2 pt-1">
                                        <button type="button" className="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-xs cursor-pointer">
                                            Lanjutkan Edit
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    )}

                    {/* ================= VIEW 3: NILAI ================= */}
                    {activeMenu === 'nilai' && (
                        <div className="space-y-6">
                            {/* Header */}
                            <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                <div>
                                    <h1 className="text-2xl font-black text-slate-900 tracking-tight">Nilai</h1>
                                    <p className="text-xs text-slate-500 mt-1">
                                        Rekap tugas dan kuis. Batas lulus (KKM) <span className="font-bold text-slate-800">75</span>. Nilai di bawah KKM otomatis ditandai untuk remedial.
                                    </p>
                                </div>

                                <div className="flex items-center gap-3">
                                    <select className="px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-xs font-bold text-slate-700 shadow-2xs">
                                        <option>X RPL 1 - Pemrograman Web Dasar</option>
                                        <option>XII RPL 2 - PBO</option>
                                    </select>

                                    <button
                                        type="button"
                                        className="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold transition shadow-2xs cursor-pointer"
                                    >
                                        <RawIcons.Download />
                                        <span>Ekspor Nilai</span>
                                    </button>
                                </div>
                            </div>

                            {/* Grade Table Card */}
                            <div className="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                                <div className="overflow-x-auto">
                                    <table className="w-full text-left border-collapse">
                                        <thead>
                                            <tr className="bg-slate-50 border-b border-slate-200 text-slate-600 text-[11px] uppercase tracking-wider font-extrabold">
                                                <th className="py-3.5 px-5">Nama Siswa</th>
                                                <th className="py-3.5 px-4 text-center">Tugas 1</th>
                                                <th className="py-3.5 px-4 text-center">Tugas 2</th>
                                                <th className="py-3.5 px-4 text-center">Kuis Modul 1</th>
                                                <th className="py-3.5 px-4 text-center">Rata-rata</th>
                                                <th className="py-3.5 px-4 text-center">Status</th>
                                                <th className="py-3.5 px-5 text-right">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody className="divide-y divide-slate-100 text-xs">
                                            {studentGrades.map((student) => (
                                                <tr key={student.id} className="hover:bg-slate-50/70 transition">
                                                    <td className="py-4 px-5">
                                                        <p className="font-bold text-slate-900 leading-tight">{student.name}</p>
                                                        <p className="text-[10px] text-slate-400 mt-0.5 font-mono">NIS. {student.nis}</p>
                                                    </td>
                                                    <td className="py-4 px-4 text-center font-semibold text-slate-700">{student.t1}</td>
                                                    <td className="py-4 px-4 text-center font-semibold text-slate-700">{student.t2}</td>
                                                    <td className="py-4 px-4 text-center font-semibold text-slate-700">{student.kuis}</td>
                                                    <td className="py-4 px-4 text-center font-extrabold text-sm text-slate-900">{student.avg}</td>
                                                    <td className="py-4 px-4 text-center">
                                                        <span className={`inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-bold ${
                                                            student.status === 'Tuntas'
                                                                ? 'bg-emerald-50 text-emerald-700 border border-emerald-200'
                                                                : 'bg-amber-50 text-amber-700 border border-amber-200'
                                                        }`}>
                                                            {student.status}
                                                        </span>
                                                    </td>
                                                    <td className="py-4 px-5 text-right">
                                                        <button type="button" className="text-blue-600 hover:text-blue-800 font-bold text-xs hover:underline cursor-pointer">
                                                            Lihat Jawaban
                                                        </button>
                                                    </td>
                                                </tr>
                                            ))}
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    )}

                    {/* Fallback for other sidebar menus */}
                    {(activeMenu === 'jadwal' || activeMenu === 'bank_soal' || activeMenu === 'pengaturan') && (
                        <div className="bg-white rounded-2xl p-8 border border-slate-200/80 shadow-sm text-center space-y-4">
                            <div className="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center mx-auto">
                                <RawIcons.BookOpen />
                            </div>
                            <h2 className="text-lg font-extrabold text-slate-900 capitalize">Menu {activeMenu.replace('_', ' ')}</h2>
                            <p className="text-xs text-slate-500 max-w-md mx-auto">
                                Halaman modul terintegrasi untuk kelas X RPL 1. Anda dapat kembali ke menu Pembelajaran untuk mengelola modul kurikulum.
                            </p>
                            <button
                                type="button"
                                onClick={() => setActiveMenu('pembelajaran')}
                                className="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold shadow-xs cursor-pointer"
                            >
                                Buka Pembelajaran
                            </button>
                        </div>
                    )}

                </div>
            </main>
        </div>
    );
}
