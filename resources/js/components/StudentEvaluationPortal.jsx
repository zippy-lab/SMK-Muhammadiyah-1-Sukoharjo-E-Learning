import React, { useState, useEffect } from 'react';

/**
 * SMK Mutuharjo E-Learning - Student Evaluation & Quiz Portal
 * 4 Screens: 'study' | 'quiz' | 'result' | 'review'
 * Adheres strictly to slate-50 background, rounded-2xl to rounded-[2rem] cards,
 * high-contrast typography, and 100% RAW INLINE SVGs for all icons.
 */

// 100% RAW INLINE SVGs
const Icons = {
    Toga: ({ className = "w-5 h-5 text-white" }) => (
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
            <path d="M22 10v6M2 10l10-5 10 5-10 5z" />
            <path d="M6 12v5c3 3 9 3 12 0v-5" />
        </svg>
    ),
    ArrowLeft: ({ className = "w-4 h-4" }) => (
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
            <line x1="19" y1="12" x2="5" y2="12"></line>
            <polyline points="12 19 5 12 12 5"></polyline>
        </svg>
    ),
    ArrowRight: ({ className = "w-4 h-4" }) => (
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
            <line x1="5" y1="12" x2="19" y2="12"></line>
            <polyline points="12 5 19 12 12 19"></polyline>
        </svg>
    ),
    Check: ({ className = "w-4 h-4 text-emerald-600" }) => (
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5" strokeLinecap="round" strokeLinejoin="round" className={className}>
            <polyline points="20 6 9 17 4 12"></polyline>
        </svg>
    ),
    Lock: ({ className = "w-3.5 h-3.5 text-slate-400" }) => (
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
            <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
            <path d="M7 11V7a5 5 0 0 1 10 0v4" />
        </svg>
    ),
    Timer: ({ className = "w-4 h-4 text-blue-600" }) => (
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
            <circle cx="12" cy="12" r="10"></circle>
            <polyline points="12 6 12 12 16 14"></polyline>
        </svg>
    ),
    RotateCcw: ({ className = "w-4 h-4" }) => (
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
            <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"></path>
            <path d="M3 3v5h5"></path>
        </svg>
    ),
    BookOpen: ({ className = "w-4 h-4" }) => (
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
            <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
            <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
        </svg>
    )
};

export default function StudentEvaluationPortal() {
    const [currentScreen, setCurrentScreen] = useState('study'); // 'study' | 'quiz' | 'result' | 'review'
    const [currentQuestionIndex, setCurrentQuestionIndex] = useState(1); // 0-based: 1 corresponds to Soal 2
    const [reviewFilter, setReviewFilter] = useState('all'); // 'all' | 'correct' | 'wrong'
    const [answers, setAnswers] = useState({
        0: 'Salah',
        1: 'Semua siswa tidak membawa laptop', // Wrong answer as shown in design
        2: '11',
        3: '¬p ∨ q',
        4: 'p dan q keduanya salah'
    });

    const questionsData = [
        {
            id: 1,
            num: 1,
            question: "Jika p benar dan q salah, nilai kebenaran p ∧ q adalah...",
            options: [
                "Benar",
                "Salah",
                "Ragu-ragu",
                "Tidak dapat ditentukan"
            ],
            correctAnswer: "Salah",
            userAnswer: answers[0] || "Salah",
            isCorrect: true,
            explanation: "Konjungsi (p ∧ q) hanya bernilai benar jika kedua pernyataan p dan q benar. Karena q salah, maka nilai kebenarannya adalah Salah."
        },
        {
            id: 2,
            num: 2,
            question: 'Negasi dari pernyataan "Semua siswa membawa laptop" adalah...',
            options: [
                "Semua siswa tidak membawa laptop",
                "Ada siswa yang tidak membawa laptop",
                "Tidak ada siswa yang membawa laptop",
                "Ada siswa yang membawa laptop"
            ],
            correctAnswer: "Ada siswa yang tidak membawa laptop",
            userAnswer: answers[1] || "Semua siswa tidak membawa laptop",
            isCorrect: false, // matches the design image where score is 80 (4 correct, 1 wrong)
            explanation: 'Negasi dari "semua" adalah "ada yang tidak". Jadi cukup satu siswa yang tidak membawa laptop untuk membuat pernyataan awal menjadi salah.'
        },
        {
            id: 3,
            num: 3,
            question: "Bilangan biner 1011 sama dengan bilangan desimal...",
            options: [
                "9",
                "10",
                "11",
                "13"
            ],
            correctAnswer: "11",
            userAnswer: answers[2] || "11",
            isCorrect: true,
            explanation: "Konversi: (1 × 2³) + (0 × 2²) + (1 × 2¹) + (1 × 2⁰) = 8 + 0 + 2 + 1 = 11."
        },
        {
            id: 4,
            num: 4,
            question: "Pernyataan p → q ekuivalen dengan...",
            options: [
                "¬p ∨ q",
                "p ∧ ¬q",
                "¬p ∧ ¬q",
                "p ∨ ¬q"
            ],
            correctAnswer: "¬p ∨ q",
            userAnswer: answers[3] || "¬p ∨ q",
            isCorrect: true,
            explanation: "Berdasarkan hukum implikasi logika matematika, p → q memiliki tabel kebenaran yang persis sama dengan ¬p ∨ q."
        },
        {
            id: 5,
            num: 5,
            question: "Disjungsi p ∨ q bernilai salah jika...",
            options: [
                "p benar dan q salah",
                "p salah dan q benar",
                "p dan q keduanya salah",
                "p dan q keduanya benar"
            ],
            correctAnswer: "p dan q keduanya salah",
            userAnswer: answers[4] || "p dan q keduanya salah",
            isCorrect: true,
            explanation: "Disjungsi (p ∨ q) hanya bernilai salah jika kedua proposisi pembentuknya bernilai salah sekaligus."
        }
    ];

    const currentQ = questionsData[currentQuestionIndex];

    const handleOptionSelect = (optionText) => {
        setAnswers(prev => ({
            ...prev,
            [currentQuestionIndex]: optionText
        }));
    };

    const handleNextQuestion = () => {
        if (currentQuestionIndex < questionsData.length - 1) {
            setCurrentQuestionIndex(prev => prev + 1);
        } else {
            setCurrentScreen('result');
        }
    };

    const handlePrevQuestion = () => {
        if (currentQuestionIndex > 0) {
            setCurrentQuestionIndex(prev => prev - 1);
        }
    };

    const filteredQuestions = questionsData.filter(q => {
        if (reviewFilter === 'correct') return q.isCorrect;
        if (reviewFilter === 'wrong') return !q.isCorrect;
        return true;
    });

    return (
        <div className="min-h-screen bg-slate-50 text-slate-800 font-sans antialiased flex flex-col selection:bg-blue-100">
            
            {/* ================= SHARED HEADER ================= */}
            <header className="h-14 bg-white border-b border-slate-100 px-4 md:px-8 flex justify-between items-center shadow-xs sticky top-0 z-30">
                <div className="flex items-center gap-3">
                    <div className="w-8 h-8 rounded-xl bg-blue-600 flex items-center justify-center text-white shadow-sm shadow-blue-500/20">
                        <Icons.Toga className="w-5 h-5 text-white" />
                    </div>
                    <div>
                        <h1 className="font-extrabold text-slate-900 text-sm leading-none tracking-tight">SMK Mutuharjo</h1>
                        <p className="text-[10px] font-bold text-blue-600 tracking-wider uppercase mt-0.5">Portal Belajar Siswa</p>
                    </div>
                </div>

                <div className="flex items-center gap-3">
                    <a 
                        href="/siswa/beranda"
                        className="px-3 py-1.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition cursor-pointer"
                    >
                        Kembali ke Jadwal
                    </a>
                    <div className="w-8 h-8 rounded-full bg-blue-100 text-blue-700 font-bold text-xs flex items-center justify-center border border-blue-200 shadow-2xs">
                        RP
                    </div>
                </div>
            </header>

            {/* MAIN CONTENT AREA */}
            <main className="flex-1 max-w-6xl w-full mx-auto p-4 md:p-8">

                {/* ================= SCREEN 1: STUDY VIEW ('study') ================= */}
                {currentScreen === 'study' && (
                    <div className="space-y-6">
                        
                        {/* Top Hero Blue Banner */}
                        <div className="bg-gradient-to-r from-blue-600 via-blue-700 to-indigo-700 text-white rounded-[2rem] p-6 md:p-8 shadow-xl shadow-blue-600/10">
                            <div className="flex flex-col md:flex-row md:items-center justify-between gap-6">
                                <div>
                                    <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 backdrop-blur-md text-[11px] font-extrabold tracking-wider text-blue-100 uppercase mb-3">
                                        Kelas Dibuka • Mapel Umum
                                    </div>
                                    <h2 className="text-2xl md:text-3xl font-extrabold tracking-tight mb-2">
                                        Matematika Terapan & Logika
                                    </h2>
                                    <p className="text-xs md:text-sm text-blue-100 font-medium">
                                        Pengampu: Dra. Sri Wahyuni, M.Pd • Jam Ke 1-2 (07:30 - 09:00 WIB) • Ruang Teori X-2
                                    </p>
                                </div>

                                <div className="bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-4 shrink-0 min-w-[240px]">
                                    <div className="flex justify-between items-center text-xs font-bold mb-2">
                                        <span className="text-blue-100">Progres belajar:</span>
                                        <span className="text-white">1 dari 6 bagian selesai</span>
                                    </div>
                                    <div className="w-full bg-white/20 h-2 rounded-full overflow-hidden">
                                        <div className="bg-white h-full rounded-full transition-all duration-500" style={{ width: '16.6%' }}></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {/* Two Column Content: Left Sidebar Accordion + Right Module Content Panel */}
                        <div className="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                            
                            {/* Left Sidebar Card */}
                            <div className="lg:col-span-4 bg-white rounded-[2rem] p-5 border border-slate-100 shadow-sm space-y-6">
                                
                                {/* MODUL 1 */}
                                <div>
                                    <h3 className="text-xs font-black text-slate-400 uppercase tracking-wider mb-3">
                                        Modul 1 • Logika Matematika
                                    </h3>
                                    <div className="space-y-1.5">
                                        <div className="flex items-center justify-between p-3 rounded-2xl bg-slate-50 border border-slate-100 text-xs font-bold text-slate-700">
                                            <span>Pernyataan dan nilai kebenaran</span>
                                            <span className="px-2 py-0.5 rounded-lg bg-emerald-50 text-emerald-700 text-[10px] font-extrabold border border-emerald-200">
                                                Selesai
                                            </span>
                                        </div>

                                        <div className="flex items-center justify-between p-3 rounded-2xl bg-blue-50/80 border border-blue-200/80 text-xs font-bold text-blue-800 shadow-2xs">
                                            <span>Operator logika</span>
                                            <span className="px-2 py-0.5 rounded-lg bg-blue-100 text-blue-700 text-[10px] font-extrabold border border-blue-200">
                                                Dibuka
                                            </span>
                                        </div>

                                        <div 
                                            onClick={() => setCurrentScreen('quiz')}
                                            className="flex items-center justify-between p-3 rounded-2xl hover:bg-slate-50 transition border border-transparent hover:border-slate-100 text-xs font-semibold text-slate-600 cursor-pointer"
                                        >
                                            <span>Kuis Modul 1</span>
                                            <span className="text-[10px] text-slate-400 font-bold bg-slate-100 px-2 py-0.5 rounded-md">
                                                5 soal
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                {/* MODUL 2 */}
                                <div className="pt-2 border-t border-slate-100">
                                    <h3 className="text-xs font-black text-slate-400 uppercase tracking-wider mb-3">
                                        Modul 2 • Matriks Komputasi
                                    </h3>
                                    <div className="space-y-1.5 opacity-60">
                                        <div className="flex items-center justify-between p-3 rounded-2xl bg-slate-50 text-xs font-semibold text-slate-500">
                                            <span>Pengenalan matriks</span>
                                            <span className="flex items-center gap-1 text-[10px] font-bold text-slate-400">
                                                <Icons.Lock className="w-3 h-3 text-slate-400" />
                                                <span>Terkunci</span>
                                            </span>
                                        </div>
                                        <div className="flex items-center justify-between p-3 rounded-2xl bg-slate-50 text-xs font-semibold text-slate-500">
                                            <span>Operasi matriks</span>
                                            <span className="flex items-center gap-1 text-[10px] font-bold text-slate-400">
                                                <Icons.Lock className="w-3 h-3 text-slate-400" />
                                                <span>Terkunci</span>
                                            </span>
                                        </div>
                                        <div className="flex items-center justify-between p-3 rounded-2xl bg-slate-50 text-xs font-semibold text-slate-500">
                                            <span>Kuis Modul 2</span>
                                            <span className="flex items-center gap-1 text-[10px] font-bold text-slate-400">
                                                <Icons.Lock className="w-3 h-3 text-slate-400" />
                                                <span>Terkunci</span>
                                            </span>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            {/* Right Module Content Panel */}
                            <div className="lg:col-span-8 bg-white rounded-[2rem] p-6 md:p-8 border border-slate-100 shadow-sm space-y-6">
                                <div>
                                    <span className="text-xs font-bold text-slate-400 block mb-1">Modul 1 • Logika Matematika</span>
                                    <h2 className="text-2xl md:text-3xl font-black text-slate-900 tracking-tight">
                                        Operator Logika dan Tabel Kebenaran
                                    </h2>
                                </div>

                                <p className="text-sm text-slate-600 leading-relaxed">
                                    Operator logika menggabungkan dua pernyataan menjadi pernyataan baru. Konjungsi (dan) hanya bernilai benar jika kedua pernyataan benar. Gunakan tabel kebenaran untuk memeriksa semua kemungkinan nilainya.
                                </p>

                                {/* Structured HTML Table */}
                                <div className="border border-slate-200/80 rounded-2xl overflow-hidden shadow-2xs">
                                    <table className="w-full text-center text-xs md:text-sm border-collapse">
                                        <thead>
                                            <tr className="bg-slate-50 border-b border-slate-200/80 text-slate-700 font-bold">
                                                <th className="py-3 px-4 border-r border-slate-200/80">p</th>
                                                <th className="py-3 px-4 border-r border-slate-200/80">q</th>
                                                <th className="py-3 px-4 border-r border-slate-200/80">p ∧ q</th>
                                                <th className="py-3 px-4">p ∨ q</th>
                                            </tr>
                                        </thead>
                                        <tbody className="divide-y divide-slate-100 font-semibold text-slate-700">
                                            <tr className="hover:bg-slate-50/60 transition">
                                                <td className="py-3 px-4 border-r border-slate-100">B</td>
                                                <td className="py-3 px-4 border-r border-slate-100">B</td>
                                                <td className="py-3 px-4 border-r border-slate-100 text-blue-600 font-bold">B</td>
                                                <td className="py-3 px-4 text-emerald-600 font-bold">B</td>
                                            </tr>
                                            <tr className="hover:bg-slate-50/60 transition">
                                                <td className="py-3 px-4 border-r border-slate-100">B</td>
                                                <td className="py-3 px-4 border-r border-slate-100">S</td>
                                                <td className="py-3 px-4 border-r border-slate-100 text-rose-600 font-bold">S</td>
                                                <td className="py-3 px-4 text-emerald-600 font-bold">B</td>
                                            </tr>
                                            <tr className="hover:bg-slate-50/60 transition">
                                                <td className="py-3 px-4 border-r border-slate-100">S</td>
                                                <td className="py-3 px-4 border-r border-slate-100">B</td>
                                                <td className="py-3 px-4 border-r border-slate-100 text-rose-600 font-bold">S</td>
                                                <td className="py-3 px-4 text-emerald-600 font-bold">B</td>
                                            </tr>
                                            <tr className="hover:bg-slate-50/60 transition">
                                                <td className="py-3 px-4 border-r border-slate-100">S</td>
                                                <td className="py-3 px-4 border-r border-slate-100">S</td>
                                                <td className="py-3 px-4 border-r border-slate-100 text-rose-600 font-bold">S</td>
                                                <td className="py-3 px-4 text-rose-600 font-bold">S</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                {/* Previous / Next Buttons */}
                                <div className="flex items-center justify-between pt-4 border-t border-slate-100">
                                    <button 
                                        type="button" 
                                        className="px-5 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold transition shadow-2xs cursor-pointer"
                                    >
                                        Sebelumnya
                                    </button>
                                    <button 
                                        type="button" 
                                        onClick={() => setCurrentScreen('quiz')}
                                        className="px-6 py-2.5 rounded-xl border-2 border-b-[4px] border-blue-700 bg-blue-600 hover:bg-blue-700 active:border-b-2 active:translate-y-[2px] text-white text-xs font-bold transition shadow-md shadow-blue-500/20 cursor-pointer"
                                    >
                                        Selanjutnya
                                    </button>
                                </div>
                            </div>

                        </div>

                        {/* Bottom Highlighted Container: Kuis Modul 1 Launch Banner */}
                        <div className="bg-white rounded-[2rem] p-6 border-2 border-blue-500/30 shadow-md shadow-blue-500/5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div>
                                <h3 className="text-base font-extrabold text-slate-900 tracking-tight">
                                    Kuis Modul 1: Logika Matematika
                                </h3>
                                <p className="text-xs text-slate-500 mt-1">
                                    5 soal pilihan ganda • 10 menit • selesaikan materi untuk membuka kuis
                                </p>
                            </div>
                            <button
                                type="button"
                                onClick={() => {
                                    setCurrentQuestionIndex(1); // load Question 2 as active per screenshot
                                    setCurrentScreen('quiz');
                                }}
                                className="px-7 py-3 rounded-2xl border-2 border-b-[4px] border-blue-700 bg-blue-600 hover:bg-blue-700 active:border-b-2 active:translate-y-[2px] text-white text-xs font-black transition shadow-md shadow-blue-500/20 cursor-pointer whitespace-nowrap self-start sm:self-center"
                            >
                                Mulai Kuis
                            </button>
                        </div>

                    </div>
                )}

                {/* ================= SCREEN 2: QUIZ VIEW ('quiz') ================= */}
                {currentScreen === 'quiz' && (
                    <div className="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                        
                        {/* Main Left Column: Question Card */}
                        <div className="lg:col-span-8 bg-white rounded-[2rem] p-6 md:p-8 border border-slate-100 shadow-sm space-y-6">
                            
                            {/* Top Header: Question count + Countdown Timer */}
                            <div className="flex items-center justify-between">
                                <span className="text-xs font-bold text-slate-400">
                                    Kuis Modul 1 • Soal {currentQ.num} dari {questionsData.length}
                                </span>
                                <div className="flex items-center gap-1.5 text-xs font-black text-slate-900">
                                    <Icons.Timer className="w-4 h-4 text-blue-600" />
                                    <span>Sisa waktu 08:42</span>
                                </div>
                            </div>

                            {/* Question Progress Bar */}
                            <div className="w-full bg-slate-100 h-1.5 rounded-full overflow-hidden">
                                <div 
                                    className="bg-blue-600 h-full rounded-full transition-all duration-300"
                                    style={{ width: `${(currentQ.num / questionsData.length) * 100}%` }}
                                ></div>
                            </div>

                            {/* Question Title */}
                            <h2 className="text-xl md:text-2xl font-black text-slate-900 tracking-tight leading-snug">
                                {currentQ.question}
                            </h2>

                            {/* 4 Clickable Option Rows */}
                            <div className="space-y-3 pt-2">
                                {currentQ.options.map((option, idx) => {
                                    const isSelected = answers[currentQuestionIndex] === option;
                                    return (
                                        <div
                                            key={idx}
                                            onClick={() => handleOptionSelect(option)}
                                            className={`p-4 rounded-2xl border transition-all flex items-center gap-3.5 cursor-pointer ${
                                                isSelected
                                                    ? 'border-blue-600 bg-blue-50/40 text-blue-900 shadow-xs'
                                                    : 'border-slate-200/90 bg-white hover:bg-slate-50 text-slate-700'
                                            }`}
                                        >
                                            {/* Radio Circle */}
                                            <div className={`w-5 h-5 rounded-full border flex items-center justify-center shrink-0 ${
                                                isSelected
                                                    ? 'border-blue-600 bg-white'
                                                    : 'border-slate-300 bg-white'
                                            }`}>
                                                {isSelected && (
                                                    <div className="w-2.5 h-2.5 rounded-full bg-blue-600"></div>
                                                )}
                                            </div>
                                            <span className="text-xs md:text-sm font-bold leading-normal">
                                                {option}
                                            </span>
                                        </div>
                                    );
                                })}
                            </div>

                            {/* Navigation Buttons: Sebelumnya + Simpan dan lanjut */}
                            <div className="flex items-center justify-between pt-6 border-t border-slate-100">
                                <button
                                    type="button"
                                    onClick={handlePrevQuestion}
                                    disabled={currentQuestionIndex === 0}
                                    className="px-5 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 disabled:opacity-40 disabled:pointer-events-none text-slate-700 text-xs font-bold transition shadow-2xs cursor-pointer"
                                >
                                    Sebelumnya
                                </button>
                                <button
                                    type="button"
                                    onClick={handleNextQuestion}
                                    className="px-6 py-2.5 rounded-xl border-2 border-b-[4px] border-blue-700 bg-blue-600 hover:bg-blue-700 active:border-b-2 active:translate-y-[2px] text-white text-xs font-bold transition shadow-md shadow-blue-500/20 cursor-pointer"
                                >
                                    Simpan dan lanjut
                                </button>
                            </div>

                        </div>

                        {/* Smaller Right Column: Question Number Grid Selector */}
                        <div className="lg:col-span-4 bg-white rounded-[2rem] p-6 border border-slate-100 shadow-sm space-y-6">
                            <h3 className="text-xs font-bold text-slate-700 tracking-tight">
                                Daftar soal
                            </h3>

                            {/* Grid 1-5 item cells indicating state */}
                            <div className="grid grid-cols-4 gap-2.5">
                                {questionsData.map((q, idx) => {
                                    // 1: answered (Green)
                                    // 2: current (Blue border/active)
                                    // 3-5: unanswered (White border)
                                    const isCurrent = idx === currentQuestionIndex;
                                    const isAnswered = answers[idx] !== undefined && !isCurrent;

                                    return (
                                        <button
                                            key={q.id}
                                            type="button"
                                            onClick={() => setCurrentQuestionIndex(idx)}
                                            className={`h-11 rounded-xl text-xs font-extrabold flex items-center justify-center transition-all cursor-pointer ${
                                                isCurrent 
                                                    ? 'border-2 border-blue-600 text-blue-600 bg-white shadow-xs'
                                                    : isAnswered
                                                        ? 'bg-emerald-700 text-white shadow-2xs'
                                                        : 'border border-slate-200 bg-white text-slate-700 hover:bg-slate-50'
                                            }`}
                                        >
                                            {q.num}
                                        </button>
                                    );
                                })}
                            </div>

                            {/* Descriptive Legends */}
                            <div className="space-y-1.5 text-[11px] text-slate-500 font-medium pt-2 border-t border-slate-100">
                                <p><span className="font-bold text-slate-700">Hijau:</span> sudah dijawab</p>
                                <p><span className="font-bold text-slate-700">Biru:</span> sedang dikerjakan</p>
                                <p><span className="font-bold text-slate-700">Abu-abu:</span> belum dijawab</p>
                            </div>

                            {/* Finish Button */}
                            <button
                                type="button"
                                onClick={() => setCurrentScreen('result')}
                                className="w-full py-3 rounded-2xl border-2 border-blue-600 hover:bg-blue-50 text-blue-600 text-xs font-bold transition shadow-2xs cursor-pointer text-center"
                            >
                                Selesai dan kumpulkan
                            </button>
                        </div>

                    </div>
                )}

                {/* ================= SCREEN 3: RESULT VIEW ('result') ================= */}
                {currentScreen === 'result' && (
                    <div className="max-w-2xl mx-auto">
                        <div className="bg-white rounded-[2rem] p-8 md:p-12 border border-slate-100 shadow-sm text-center flex flex-col items-center">
                            
                            <span className="text-xs font-bold text-slate-400 mb-2">
                                Kuis Modul 1 • Logika Matematika
                            </span>
                            <h2 className="text-2xl md:text-3xl font-black text-slate-900 tracking-tight mb-8">
                                Kuis selesai!
                            </h2>

                            {/* Large Score Circular Visualization */}
                            <div className="relative w-44 h-44 flex items-center justify-center mb-5">
                                <svg className="w-full h-full -rotate-90 transform" viewBox="0 0 120 120">
                                    {/* Background Track */}
                                    <circle
                                        cx="60"
                                        cy="60"
                                        r="48"
                                        stroke="#e2e8f0"
                                        strokeWidth="10"
                                        fill="transparent"
                                    />
                                    {/* Green Score Stroke (80% = circumference 2 * PI * 48 = 301.59 -> dash 241.27) */}
                                    <circle
                                        cx="60"
                                        cy="60"
                                        r="48"
                                        stroke="#047857"
                                        strokeWidth="10"
                                        strokeDasharray="301.59"
                                        strokeDashoffset="60.32"
                                        strokeLinecap="round"
                                        fill="transparent"
                                        className="transition-all duration-1000 ease-out"
                                    />
                                </svg>
                                
                                <div className="absolute inset-0 flex flex-col items-center justify-center">
                                    <span className="text-4xl font-black text-slate-900 leading-none">80</span>
                                    <span className="text-xs font-bold text-slate-400 mt-1">dari 100</span>
                                </div>
                            </div>

                            {/* Subscript Pill Badge */}
                            <div className="inline-flex items-center px-3.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-extrabold border border-emerald-200 mb-8">
                                Lulus • batas nilai 75
                            </div>

                            {/* Statistics Grid: 3 Pill Cards */}
                            <div className="grid grid-cols-1 sm:grid-cols-3 gap-3 w-full mb-8">
                                <div className="bg-emerald-50/70 border border-emerald-100/80 rounded-2xl p-4 text-center">
                                    <span className="text-2xl font-black text-emerald-700 block">4</span>
                                    <span className="text-xs font-bold text-slate-600 mt-0.5 block">Jawaban benar</span>
                                </div>
                                <div className="bg-rose-50/70 border border-rose-100/80 rounded-2xl p-4 text-center">
                                    <span className="text-2xl font-black text-rose-700 block">1</span>
                                    <span className="text-xs font-bold text-slate-600 mt-0.5 block">Jawaban salah</span>
                                </div>
                                <div className="bg-slate-50 border border-slate-100 rounded-2xl p-4 text-center">
                                    <span className="text-2xl font-black text-slate-800 block">06:12</span>
                                    <span className="text-xs font-bold text-slate-600 mt-0.5 block">Waktu pengerjaan</span>
                                </div>
                            </div>

                            {/* Action Buttons */}
                            <div className="flex flex-col sm:flex-row items-center gap-3 w-full sm:w-auto">
                                <button
                                    type="button"
                                    onClick={() => setCurrentScreen('review')}
                                    className="w-full sm:w-auto px-7 py-3 rounded-2xl border-2 border-b-[4px] border-blue-700 bg-blue-600 hover:bg-blue-700 active:border-b-2 active:translate-y-[2px] text-white text-xs font-extrabold transition shadow-md shadow-blue-500/20 cursor-pointer"
                                >
                                    Lihat Pembahasan
                                </button>
                                <button
                                    type="button"
                                    onClick={() => {
                                        setCurrentQuestionIndex(0);
                                        setCurrentScreen('quiz');
                                    }}
                                    className="w-full sm:w-auto px-7 py-3 rounded-2xl border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-extrabold transition shadow-2xs cursor-pointer"
                                >
                                    Ulangi Kuis
                                </button>
                            </div>

                            {/* Back Link to Study */}
                            <button
                                type="button"
                                onClick={() => setCurrentScreen('study')}
                                className="text-xs font-bold text-blue-600 hover:text-blue-700 hover:underline mt-6 cursor-pointer"
                            >
                                Kembali ke Ruang Belajar
                            </button>

                        </div>
                    </div>
                )}

                {/* ================= SCREEN 4: REVIEW VIEW ('review') ================= */}
                {currentScreen === 'review' && (
                    <div className="max-w-4xl mx-auto space-y-6">
                        
                        {/* Header Area */}
                        <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div>
                                <h2 className="text-2xl md:text-3xl font-black text-slate-900 tracking-tight">
                                    Pembahasan Kuis Modul 1
                                </h2>
                                <p className="text-xs text-slate-500 mt-1 font-medium">
                                    Nilai 80 • 4 benar • 1 salah
                                </p>
                            </div>
                            <button
                                type="button"
                                onClick={() => setCurrentScreen('result')}
                                className="px-5 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold transition shadow-2xs cursor-pointer self-start sm:self-center"
                            >
                                Kembali ke Hasil
                            </button>
                        </div>

                        {/* Filter Tab Group */}
                        <div className="flex items-center gap-2">
                            <button
                                type="button"
                                onClick={() => setReviewFilter('all')}
                                className={`px-4 py-2 rounded-xl text-xs font-extrabold transition cursor-pointer ${
                                    reviewFilter === 'all'
                                        ? 'bg-blue-600 text-white shadow-xs'
                                        : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50'
                                }`}
                            >
                                Semua (5)
                            </button>
                            <button
                                type="button"
                                onClick={() => setReviewFilter('correct')}
                                className={`px-4 py-2 rounded-xl text-xs font-extrabold transition cursor-pointer ${
                                    reviewFilter === 'correct'
                                        ? 'bg-blue-600 text-white shadow-xs'
                                        : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50'
                                }`}
                            >
                                Benar (4)
                            </button>
                            <button
                                type="button"
                                onClick={() => setReviewFilter('wrong')}
                                className={`px-4 py-2 rounded-xl text-xs font-extrabold transition cursor-pointer ${
                                    reviewFilter === 'wrong'
                                        ? 'bg-blue-600 text-white shadow-xs'
                                        : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50'
                                }`}
                            >
                                Salah (1)
                            </button>
                        </div>

                        {/* Discussion Cards List */}
                        <div className="space-y-4">
                            {filteredQuestions.map((item) => {
                                if (item.isCorrect) {
                                    // Correct Answer Card
                                    return (
                                        <div 
                                            key={item.id}
                                            className="bg-white rounded-[1.75rem] p-6 border border-slate-100 shadow-sm space-y-2.5"
                                        >
                                            <div className="flex items-center gap-2.5">
                                                <span className="font-extrabold text-sm text-slate-900">
                                                    Soal {item.num}
                                                </span>
                                                <span className="px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 text-[10px] font-extrabold border border-emerald-200">
                                                    Benar
                                                </span>
                                            </div>
                                            <p className="text-sm font-bold text-slate-800">
                                                {item.question}
                                            </p>
                                            <p className="text-xs text-slate-500 font-semibold">
                                                Jawabanmu: <span className="text-slate-700">{item.userAnswer}</span>
                                            </p>
                                        </div>
                                    );
                                } else {
                                    // Incorrect Answer Highlighted Card
                                    return (
                                        <div 
                                            key={item.id}
                                            className="bg-white rounded-[1.75rem] p-6 border-2 border-rose-300 bg-rose-50/10 shadow-sm space-y-3.5"
                                        >
                                            <div className="flex items-center gap-2.5">
                                                <span className="font-extrabold text-sm text-slate-900">
                                                    Soal {item.num}
                                                </span>
                                                <span className="px-2 py-0.5 rounded-md bg-rose-50 text-rose-700 text-[10px] font-extrabold border border-rose-200">
                                                    Salah
                                                </span>
                                            </div>

                                            <p className="text-sm font-bold text-slate-800">
                                                {item.question}
                                            </p>

                                            {/* Wrong Answer Alert Banner */}
                                            <div className="bg-rose-50 border border-rose-200/80 rounded-xl p-3 text-xs text-rose-900 font-medium">
                                                <span className="font-bold">Jawabanmu (salah):</span> {item.userAnswer}
                                            </div>

                                            {/* Correct Answer Alert Banner */}
                                            <div className="bg-emerald-50 border border-emerald-200/80 rounded-xl p-3 text-xs text-emerald-900 font-medium">
                                                <span className="font-bold">Jawaban benar:</span> {item.correctAnswer}
                                            </div>

                                            {/* Discussion explanation */}
                                            <div className="bg-slate-50 border border-slate-100 rounded-xl p-3.5 text-xs text-slate-600 leading-relaxed font-normal">
                                                <strong className="font-bold text-slate-800">Pembahasan:</strong> {item.explanation}
                                            </div>
                                        </div>
                                    );
                                }
                            })}
                        </div>

                    </div>
                )}

            </main>

        </div>
    );
}
