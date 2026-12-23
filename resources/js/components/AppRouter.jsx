import React, { useState } from 'react';

export default function AppRouter({ LandingPage, StudentDashboard }) {
  // 1. REACT STATE SETUP
  const [isLoggedIn, setIsLoggedIn] = useState(false);
  const [currentView, setCurrentView] = useState('landing'); // 'landing' | 'dashboard'
  const [showLoginModal, setShowLoginModal] = useState(false);

  // Form field mock states
  const [identifier, setIdentifier] = useState('54210984 / rizky.pratama@smk.mutuharjo.sch.id');
  const [password, setPassword] = useState('••••••••••••');

  // Handle Login submission
  const handleLoginSubmit = (e) => {
    e.preventDefault();
    setIsLoggedIn(true);
    setShowLoginModal(false);
    setCurrentView('dashboard');
  };

  // Handle Logout
  const handleLogout = () => {
    setIsLoggedIn(false);
    setCurrentView('landing');
  };

  return (
    <div className="relative min-h-screen bg-slate-50 antialiased font-sans">
      
      {/* ========================================================================= */}
      {/* 2. LOGIN MODAL COMPONENT (Render conditionally if showLoginModal is true) */}
      {/* ========================================================================= */}
      {showLoginModal && (
        <div className="fixed inset-0 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center z-[100] p-4 transition-all">
          <div className="bg-white rounded-[2rem] p-8 w-full max-w-md shadow-2xl relative border border-slate-100 flex flex-col">
            
            {/* Close Button (X) */}
            <button
              type="button"
              onClick={() => setShowLoginModal(false)}
              className="absolute top-6 right-6 w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-400 hover:text-slate-600 flex items-center justify-center transition-all cursor-pointer"
              aria-label="Tutup"
            >
              <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>

            {/* Modal Brand & Header */}
            <div className="flex flex-col items-center text-center mb-6">
              <div className="w-12 h-12 rounded-2xl bg-blue-600 text-white flex items-center justify-center font-black text-xl shadow-lg shadow-blue-500/25 mb-3">
                M
              </div>
              <h2 className="text-2xl font-extrabold text-slate-900 tracking-tight">Login Siswa SIMUSA</h2>
              <p className="text-xs text-slate-500 mt-1">Masukkan kredensial akun siswa SMK Mutuharjo Anda</p>
            </div>

            {/* Login Form */}
            <form onSubmit={handleLoginSubmit} className="space-y-4">
              <div>
                <label className="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                  Email atau NISN
                </label>
                <input
                  type="text"
                  value={identifier}
                  onChange={(e) => setIdentifier(e.target.value)}
                  required
                  placeholder="Contoh: 0078912345 atau nama@siswa.id"
                  className="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-xs font-medium text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                />
              </div>

              <div>
                <div className="flex justify-between items-center mb-1.5">
                  <label className="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                    Kata Sandi (Password)
                  </label>
                  <a href="#forgot" onClick={(e) => e.preventDefault()} className="text-[11px] font-semibold text-blue-600 hover:underline">
                    Lupa Password?
                  </a>
                </div>
                <input
                  type="password"
                  value={password}
                  onChange={(e) => setPassword(e.target.value)}
                  required
                  placeholder="••••••••••••"
                  className="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-xs font-medium text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                />
              </div>

              {/* Action Button: Login & Masuk Beranda */}
              <button
                type="submit"
                className="w-full mt-2 bg-blue-600 hover:bg-blue-700 active:scale-[0.99] text-white font-bold py-3.5 px-4 rounded-xl shadow-lg shadow-blue-600/20 flex items-center justify-center gap-2 transition-all cursor-pointer text-sm"
              >
                <span>Login &amp; Masuk Beranda</span>
                <span>&rarr;</span>
              </button>
            </form>

            <div className="mt-6 pt-4 border-t border-slate-100 text-center">
              <span className="text-xs text-slate-400">
                Belum memiliki akses? <span className="text-blue-600 font-semibold cursor-pointer">Hubungi Administrator Sekolah</span>
              </span>
            </div>
          </div>
        </div>
      )}

      {/* ========================================================================= */}
      {/* 3. MAIN RENDER LOGIC                                                      */}
      {/* ========================================================================= */}
      {currentView === 'landing' && (
        <LandingPage
          isLoggedIn={isLoggedIn}
          onLoginClick={() => setShowLoginModal(true)}
          onStartLearning={() => setCurrentView('dashboard')}
        />
      )}

      {currentView === 'dashboard' && (
        <StudentDashboard
          onLogout={handleLogout}
        />
      )}

    </div>
  );
}

