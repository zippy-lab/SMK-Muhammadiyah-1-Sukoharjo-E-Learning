
    
const { useState, useRef, useEffect } = React;

// =========================================================
// RAW INLINE SVG ICONS (Zero External Icon Dependencies)
// =========================================================
const Icons = {
  ArrowLeft: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2.5}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
    </svg>
  ),
  Home: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
    </svg>
  ),
  BookOpen: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
    </svg>
  ),
  Calendar: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
    </svg>
  ),
  User: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
    </svg>
  ),
  Bell: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
    </svg>
  ),
  ChevronDown: ({ className = "w-3.5 h-3.5" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M19 9l-7 7-7-7" />
    </svg>
  ),
  Pencil: ({ className = "w-3.5 h-3.5" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
    </svg>
  ),
  Shield: ({ className = "w-3.5 h-3.5" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
    </svg>
  ),
  Mail: ({ className = "w-4 h-4 text-slate-400" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
    </svg>
  ),
  Building: ({ className = "w-4 h-4 text-slate-400" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
    </svg>
  ),
  Users: ({ className = "w-4 h-4 text-blue-600" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
    </svg>
  ),
  GraduationCap: ({ className = "w-4 h-4 text-blue-600" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
      <path strokeLinecap="round" strokeLinejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
    </svg>
  ),
  Lock: ({ className = "w-4 h-4 text-blue-600" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
    </svg>
  ),
  Check: ({ className = "w-3.5 h-3.5 text-white" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2.5}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M5 13l4 4L19 7" />
    </svg>
  ),
  X: ({ className = "w-4 h-4 text-slate-500" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M6 18L18 6M6 6l12 12" />
    </svg>
  ),
  LogOut: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
    </svg>
  )
};

function TeacherProfileApp() {
  const teacher = window.__AUTH_TEACHER__ || {};
  const routes = window.__APP_ROUTES__ || {};

  const [profile, setProfile] = useState({
    name: teacher.name || 'Budi Santoso, S.Kom.',
    username: teacher.username || 'gurubudi',
    email: teacher.email || 'budi.santoso@smkmutuharjo.sch.id',
    phone: teacher.phone || '0812 3456 7890',
    gender: teacher.gender || 'Laki-laki',
    position: teacher.role || 'Guru Produktif PPLG',
    displayTitle: teacher.displayTitle || 'Guru Kejuruan Rekayasa Perangkat Lunak',
    nip: teacher.nip || '198501012010011005',
    nuptk: teacher.nuptk || '4234763665200023',
    internalCode: teacher.internalCode || 'G-RPL-01',
    schoolName: 'SMK Muhammadiyah 1 Sukoharjo',
    academicPeriod: 'Semester Genap TA 2026/2027',
    lastPasswordChange: teacher.lastPasswordChange || '12 Oktober 2026, 10:20 WIB',
    avatarUrl: null
  });

  const [isEditProfileOpen, setIsEditProfileOpen] = useState(false);
  const [isEditPasswordOpen, setIsEditPasswordOpen] = useState(false);
  const [userDropdownOpen, setUserDropdownOpen] = useState(false);
  const [toastMessage, setToastMessage] = useState(null);

  const [editFormData, setEditFormData] = useState({ ...profile });
  const [passwordFormData, setPasswordFormData] = useState({
    oldPassword: '',
    newPassword: '',
    confirmPassword: ''
  });

  const photoInputRef = useRef(null);
  const dropdownRef = useRef(null);

  useEffect(() => {
    const handleClickOutside = (e) => {
      if (dropdownRef.current && !dropdownRef.current.contains(e.target)) {
        setUserDropdownOpen(false);
      }
    };
    document.addEventListener('mousedown', handleClickOutside);
    return () => document.removeEventListener('mousedown', handleClickOutside);
  }, []);

  const showToast = (msg) => {
    setToastMessage(msg);
    setTimeout(() => setToastMessage(null), 3500);
  };

  const handlePhotoUpload = (e) => {
    const file = e.target.files?.[0];
    if (file) {
      const url = URL.createObjectURL(file);
      setProfile(prev => ({ ...prev, avatarUrl: url }));
      showToast('Foto profil guru berhasil diperbarui!');
    }
  };

  const handleSaveProfile = (e) => {
    e.preventDefault();
    setProfile(prev => ({
      ...prev,
      name: editFormData.name,
      username: editFormData.username,
      email: editFormData.email,
      phone: editFormData.phone,
      gender: editFormData.gender,
      displayTitle: editFormData.displayTitle,
      nip: editFormData.nip,
      nuptk: editFormData.nuptk,
      internalCode: editFormData.internalCode
    }));
    setIsEditProfileOpen(false);
    showToast('Profil guru berhasil diperbarui!');
  };

  const handleSavePassword = (e) => {
    e.preventDefault();
    if (passwordFormData.newPassword !== passwordFormData.confirmPassword) {
      alert('Konfirmasi password tidak cocok.');
      return;
    }
    setIsEditPasswordOpen(false);
    setPasswordFormData({ oldPassword: '', newPassword: '', confirmPassword: '' });
    showToast('Password berhasil diperbarui dengan aman!');
  };

  return (
    <div className="min-h-screen bg-slate-50 p-4 sm:p-6 md:p-8 font-sans flex flex-col justify-between">
      
      {/* Toast Notification */}
      {toastMessage && (
        <div className="fixed bottom-6 right-6 z-50 bg-slate-900/95 text-white text-xs font-semibold px-4 py-3 rounded-2xl shadow-2xl flex items-center gap-2.5 border border-slate-700 animate-in fade-in slide-in-from-bottom-4 duration-200">
          <div className="w-5 h-5 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center">
            <Icons.Check className="w-3.5 h-3.5 text-emerald-400" />
          </div>
          <span>{toastMessage}</span>
        </div>
      )}

      {/* Main Container Layout */}
      <div className="max-w-7xl mx-auto w-full flex flex-col md:flex-row gap-6 items-start flex-1">

        {/* ========================================================= */}
        {/* 1. SIDEBAR KIRI GURU                                       */}
        {/* ========================================================= */}
        <aside className="w-full md:w-64 bg-white rounded-3xl border border-slate-200 p-5 flex flex-col justify-between shadow-xs shrink-0 md:sticky md:top-8 md:h-[calc(100vh-4rem)] overflow-y-auto">
          
          <div className="flex flex-col gap-5">
            {/* Tombol Kembali ke Dashboard Guru */}
            <a
              href={routes.teacherDashboard || '/guru/dashboard'}
              className="w-full bg-blue-600 hover:bg-blue-700 text-white rounded-xl py-2.5 px-4 flex items-center justify-center gap-2 text-sm font-semibold transition shadow-sm shadow-blue-500/20 cursor-pointer"
            >
              <Icons.ArrowLeft className="w-4 h-4" />
              <span>Kembali ke Dashboard</span>
            </a>

            <div className="flex flex-col gap-1.5 pt-1">
              <span className="text-[11px] font-bold uppercase tracking-wider text-slate-400 px-3">
                MENU GURU
              </span>
              <nav className="flex flex-col gap-1 text-sm font-medium">
                {/* 1. Beranda Portal Guru */}
                <a
                  href={routes.teacherDashboard || '/guru/dashboard'}
                  className="w-full text-left text-slate-600 hover:bg-slate-50 hover:text-slate-900 rounded-xl px-4 py-2.5 flex items-center gap-3 transition-colors cursor-pointer"
                >
                  <Icons.Home className="w-4 h-4 text-slate-400" />
                  <span>Beranda</span>
                </a>

                {/* 2. Kelas Saya */}
                <a
                  href={routes.teacherPortal || '/guru/portal'}
                  className="w-full text-left text-slate-600 hover:bg-slate-50 hover:text-slate-900 rounded-xl px-4 py-2.5 flex items-center gap-3 transition-colors cursor-pointer"
                >
                  <Icons.BookOpen className="w-4 h-4 text-slate-400" />
                  <span>Kelas Saya</span>
                </a>

                {/* 3. Jadwal Mengajar */}
                <a
                  href={routes.teacherSchedule || '/guru/jadwal-mengajar'}
                  className="w-full text-left text-slate-600 hover:bg-slate-50 hover:text-slate-900 rounded-xl px-4 py-2.5 flex items-center gap-3 transition-colors cursor-pointer"
                >
                  <Icons.Calendar className="w-4 h-4 text-slate-400" />
                  <span>Jadwal Mengajar</span>
                </a>

                {/* 4. Profil Saya (Aktif) */}
                <a
                  href={routes.teacherProfile || '/guru/profil'}
                  className="w-full text-left bg-blue-50 text-blue-600 font-semibold rounded-xl px-4 py-2.5 flex items-center gap-3 border-l-4 border-blue-600 shadow-2xs transition-colors cursor-pointer"
                >
                  <Icons.User className="w-4 h-4 text-blue-600" />
                  <span>Profil Saya</span>
                </a>
              </nav>
            </div>
          </div>

          {/* Bagian Bawah Sidebar: Info Singkat & Logout */}
          <div className="pt-4 border-t border-slate-100 mt-6 flex flex-col gap-2">
            <button
              type="button"
              onClick={() => setIsEditPasswordOpen(true)}
              className="w-full text-left text-slate-600 hover:bg-slate-50 hover:text-slate-900 rounded-xl px-4 py-2.5 flex items-center gap-3 font-medium transition-colors text-sm cursor-pointer"
            >
              <Icons.Lock className="w-4 h-4 text-slate-400 shrink-0" />
              <span>Keamanan Akun</span>
            </button>

            <form method="POST" action={routes.logout} className="m-0">
              <input type="hidden" name="_token" value={document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''} />
              <button
                type="submit"
                className="w-full py-2 text-xs font-semibold text-slate-600 hover:text-red-600 hover:bg-red-50 rounded-xl flex items-center justify-center gap-2 transition cursor-pointer"
              >
                <Icons.LogOut className="w-4 h-4 text-slate-400 group-hover:text-red-600" />
                <span>Keluar Akun</span>
              </button>
            </form>
          </div>

        </aside>

        {/* ========================================================= */}
        {/* 2. MAIN CONTENT AREA                                      */}
        {/* ========================================================= */}
        <main className="flex-1 flex flex-col gap-6 w-full min-w-0">

          {/* --- HERO BANNER ATAS --- */}
          <div className="bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 text-white rounded-3xl px-7 py-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 shadow-sm relative overflow-hidden">
            <div className="absolute -top-16 -right-16 w-48 h-48 rounded-full bg-white/10 pointer-events-none"></div>
            <div className="absolute -bottom-16 right-48 w-40 h-40 rounded-full bg-white/5 pointer-events-none"></div>

            <div className="z-10">
              <span className="bg-white/15 border border-white/25 text-xs font-medium px-3 py-1 rounded-full inline-block mb-2">
                SIMUSA • Portal Pendidik
              </span>
              <AnimatedHeading
                as="h1"
                text="Profil Guru & Tenaga Pendidik"
                className="text-2xl font-bold tracking-tight text-white block"
              />
              <p className="text-sm text-blue-100 mt-1">
                Kelola identitas kepegawaian, kontak komunikasi, dan preferensi akun pendidik Anda
              </p>
            </div>

            <div className="flex items-center gap-3 z-10 self-end md:self-auto">
              <button
                type="button"
                title="Notifikasi"
                onClick={() => showToast('Tidak ada notifikasi baru')}
                className="bg-white/15 hover:bg-white/25 p-2.5 rounded-full relative transition cursor-pointer"
              >
                <Icons.Bell className="w-4 h-4 text-white" />
              </button>

              {/* Dropdown Mini Profil */}
              <div className="relative" ref={dropdownRef}>
                <button
                  type="button"
                  onClick={() => setUserDropdownOpen(!userDropdownOpen)}
                  className="flex items-center gap-2 bg-white/10 hover:bg-white/20 border border-white/20 py-1.5 px-3 rounded-2xl cursor-pointer transition text-white"
                >
                  <div className="w-7 h-7 rounded-full bg-white text-blue-700 font-bold text-xs flex items-center justify-center shadow-xs">
                    {profile.name ? profile.name.charAt(0) : 'G'}
                  </div>
                  <span className="text-xs font-bold hidden sm:inline">{profile.name}</span>
                  <Icons.ChevronDown className={`w-3.5 h-3.5 text-white/80 transition-transform ${userDropdownOpen ? 'rotate-180' : ''}`} />
                </button>

                {userDropdownOpen && (
                  <div className="absolute right-0 top-full mt-2 w-56 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-50 text-slate-800 animate-in fade-in duration-150">
                    <div className="px-4 py-2 border-b border-slate-100">
                      <p className="text-xs font-bold text-slate-900 truncate">{profile.name}</p>
                      <p className="text-[10px] text-slate-400 font-mono">@{profile.username}</p>
                    </div>
                    <a
                      href={routes.teacherProfile || '/guru/profil'}
                      className="flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-blue-600 bg-blue-50/70"
                    >
                      <Icons.User className="w-4 h-4 text-blue-600" />
                      <span>Profil Saya</span>
                    </a>
                    <a
                      href={routes.teacherDashboard || '/guru/dashboard'}
                      className="flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-slate-700 hover:text-blue-600 hover:bg-blue-50/50"
                    >
                      <Icons.Home className="w-4 h-4 text-slate-400" />
                      <span>Dashboard Guru</span>
                    </a>
                  </div>
                )}
              </div>
            </div>
          </div>

          {/* --- 3. KARTU RINGKASAN PROFIL GURU & IDENTITAS --- */}
          <MotionCard delay={0.05} hoverable={false} className="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6">
            
            <div className="flex items-center gap-5">
              <div className="relative">
                <div className="w-24 h-24 rounded-full bg-blue-100 border-2 border-white shadow-md flex items-center justify-center overflow-hidden text-blue-600 font-extrabold text-2xl">
                  {profile.avatarUrl ? (
                    <img src={profile.avatarUrl} alt="Avatar Guru" className="w-full h-full object-cover" />
                  ) : (
                    <span>{profile.name ? profile.name.substring(0, 2).toUpperCase() : 'BS'}</span>
                  )}
                </div>
                <button
                  type="button"
                  onClick={() => photoInputRef.current?.click()}
                  title="Ganti Foto Profil"
                  className="absolute bottom-0 right-0 w-8 h-8 rounded-full bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 flex items-center justify-center shadow-sm cursor-pointer transition"
                >
                  <Icons.Pencil className="w-3.5 h-3.5 text-slate-600" />
                </button>
                <input
                  type="file"
                  ref={photoInputRef}
                  accept="image/*"
                  onChange={handlePhotoUpload}
                  className="hidden"
                />
              </div>

              <div className="flex flex-col">
                <div className="flex items-center gap-2.5 flex-wrap">
                  <h2 className="text-xl font-bold text-slate-900">{profile.name}</h2>
                  <span className="bg-blue-50 text-blue-600 text-xs font-semibold px-2.5 py-1 rounded-full flex items-center gap-1 border border-blue-100">
                    <Icons.Shield className="w-3.5 h-3.5 text-blue-600" />
                    <span>{profile.position}</span>
                  </span>
                </div>

                <div className="text-sm text-slate-600 space-y-1 mt-2">
                  <div className="flex items-center gap-2">
                    <Icons.Mail className="w-4 h-4 text-slate-400" />
                    <span>{profile.email}</span>
                  </div>
                  <div className="flex items-center gap-2">
                    <Icons.Building className="w-4 h-4 text-slate-400" />
                    <span>{profile.schoolName}</span>
                  </div>
                  <div className="flex items-center gap-2">
                    <Icons.Calendar className="w-4 h-4 text-slate-400" />
                    <span>{profile.academicPeriod}</span>
                  </div>
                </div>
              </div>
            </div>

            {/* Sisi Kanan: Tiga Entitas Identitas Kepegawaian Guru */}
            <div className="bg-slate-50/80 border border-slate-200 rounded-2xl p-4.5 w-full lg:w-auto lg:min-w-[340px] flex flex-col gap-2.5">
              <div className="flex items-center justify-between text-xs pb-2 border-b border-slate-200/60 font-semibold text-slate-700">
                <span>Identitas Kepegawaian Resmi</span>
                <span className="text-[10px] bg-emerald-100 text-emerald-800 font-bold px-2 py-0.5 rounded-full">Terverifikasi</span>
              </div>
              <div className="flex items-center justify-between text-xs py-1">
                <span className="text-slate-500 font-medium">NIP (ASN/PNS)</span>
                <span className="font-mono font-bold text-slate-900 bg-white border border-slate-200 px-2.5 py-0.5 rounded-lg text-[11px]">{profile.nip || '-'}</span>
              </div>
              <div className="flex items-center justify-between text-xs py-1">
                <span className="text-slate-500 font-medium">NUPTK Nasional</span>
                <span className="font-mono font-bold text-slate-900 bg-white border border-slate-200 px-2.5 py-0.5 rounded-lg text-[11px]">{profile.nuptk || '-'}</span>
              </div>
              <div className="flex items-center justify-between text-xs py-1">
                <span className="text-slate-500 font-medium">ID Guru Internal</span>
                <span className="font-mono font-bold text-blue-700 bg-blue-50 border border-blue-200 px-2.5 py-0.5 rounded-lg text-[11px]">{profile.internalCode || '-'}</span>
              </div>
            </div>

          </MotionCard>

          {/* --- 4. BARIS DUA KOLOM: INFORMASI PRIBADI & PENUGASAN AKADEMIK --- */}
          <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
            
            {/* Kolom Kiri: Informasi Pribadi */}
            <MotionCard delay={0.1} hoverable={false} className="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col justify-between">
              <div>
                <div className="flex items-center justify-between pb-4 border-b border-slate-100">
                  <div className="flex items-center gap-2">
                    <div className="w-7 h-7 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                      <Icons.User className="w-4 h-4 text-blue-600" />
                    </div>
                    <AnimatedHeading as="h3" text="Informasi Pribadi Guru" className="font-bold text-slate-900 text-sm" />
                  </div>
                  <button
                    type="button"
                    onClick={() => {
                      setEditFormData({ ...profile });
                      setIsEditProfileOpen(true);
                    }}
                    className="border border-blue-200 text-blue-600 hover:bg-blue-50 rounded-full px-3.5 py-1.5 text-xs font-semibold flex items-center gap-1.5 transition cursor-pointer"
                  >
                    <Icons.Pencil className="w-3 h-3 text-blue-600" />
                    <span>Ubah Profil</span>
                  </button>
                </div>

                <div className="divide-y divide-slate-100 text-sm">
                  <div className="py-3 flex justify-between items-center">
                    <span className="text-slate-500">Nama Lengkap & Gelar</span>
                    <span className="font-semibold text-slate-900">{profile.name}</span>
                  </div>
                  <div className="py-3 flex justify-between items-center">
                    <span className="text-slate-500">Username SIMUSA</span>
                    <span className="font-mono text-xs font-semibold text-slate-700 bg-slate-100 px-2 py-0.5 rounded">@{profile.username}</span>
                  </div>
                  <div className="py-3 flex justify-between items-center">
                    <span className="text-slate-500">Email Sekolah</span>
                    <span className="font-semibold text-slate-900">{profile.email}</span>
                  </div>
                  <div className="py-3 flex justify-between items-center">
                    <span className="text-slate-500">Nomor Telepon / WhatsApp</span>
                    <span className="font-semibold text-slate-900">{profile.phone}</span>
                  </div>
                  <div className="py-3 flex justify-between items-center">
                    <span className="text-slate-500">Jenis Kelamin</span>
                    <span className="font-semibold text-slate-900">{profile.gender}</span>
                  </div>
                  <div className="py-3 flex justify-between items-center">
                    <span className="text-slate-500">Gelar Jabatan Pembelajaran</span>
                    <span className="font-semibold text-blue-600">{profile.displayTitle}</span>
                  </div>
                </div>
              </div>
            </MotionCard>

            {/* Kolom Kanan: Informasi Penugasan Sekolah */}
            <MotionCard delay={0.15} hoverable={false} className="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col justify-between">
              <div>
                <div className="flex items-center gap-2 pb-4 border-b border-slate-100">
                  <div className="w-7 h-7 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                    <Icons.Building className="w-4 h-4 text-blue-600" />
                  </div>
                  <AnimatedHeading as="h3" text="Informasi Satuan Pendidikan" className="font-bold text-slate-900 text-sm" />
                </div>

                <div className="divide-y divide-slate-100 text-sm">
                  <div className="py-3 flex justify-between items-center">
                    <span className="text-slate-500">Satuan Pendidikan</span>
                    <span className="font-semibold text-slate-900 text-right">{profile.schoolName}</span>
                  </div>
                  <div className="py-3 flex justify-between items-center">
                    <span className="text-slate-500">Program Keahlian</span>
                    <span className="font-semibold text-slate-900">Pengembangan Perangkat Lunak & Gim (PPLG)</span>
                  </div>
                  <div className="py-3 flex justify-between items-center">
                    <span className="text-slate-500">Tahun Akademik</span>
                    <span className="font-semibold text-slate-900">{profile.academicPeriod}</span>
                  </div>
                  <div className="py-3 flex justify-between items-center">
                    <span className="text-slate-500">Status Kepegawaian</span>
                    <span className="font-bold text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-full text-xs">Pendidik Tetap Yayasan (GTY)</span>
                  </div>
                  <div className="py-3 flex justify-between items-center">
                    <span className="text-slate-500">Alokasi Laboratorium</span>
                    <span className="font-semibold text-slate-900">Lab Komputer 02 (Gedung D Lt. 2)</span>
                  </div>
                </div>
              </div>
            </MotionCard>

          </div>

          {/* --- 5. KARTU KEAMANAN AKUN --- */}
          <MotionCard delay={0.2} hoverable={false} className="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <div className="flex items-center gap-2 pb-4 border-b border-slate-100">
              <div className="w-7 h-7 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                <Icons.Lock className="w-4 h-4 text-blue-600" />
              </div>
              <AnimatedHeading as="h3" text="Keamanan & Kredensial Akun" className="font-bold text-slate-900 text-sm" />
            </div>

            <div className="grid grid-cols-1 md:grid-cols-2 gap-6 md:divide-x md:divide-slate-100 mt-4">
              <div className="flex items-start justify-between gap-4">
                <div className="flex items-start gap-3.5">
                  <div className="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center shrink-0 mt-0.5">
                    <Icons.Lock className="w-5 h-5 text-blue-600" />
                  </div>
                  <div>
                    <h4 className="font-bold text-slate-900 text-sm">Password Akun</h4>
                    <p className="text-xs text-slate-500 mt-0.5">
                      Terakhir diubah: {profile.lastPasswordChange}
                    </p>
                  </div>
                </div>

                <button
                  type="button"
                  onClick={() => setIsEditPasswordOpen(true)}
                  className="border border-blue-200 text-blue-600 hover:bg-blue-50 rounded-xl px-4 py-2 text-xs font-semibold shrink-0 transition cursor-pointer"
                >
                  Ubah Password
                </button>
              </div>

              <div className="md:pl-6 flex items-start gap-3.5">
                <div className="w-10 h-10 rounded-full bg-emerald-50 flex items-center justify-center shrink-0 mt-0.5">
                  <Icons.Shield className="w-5 h-5 text-emerald-600" />
                </div>
                <div>
                  <div className="flex items-center gap-2">
                    <h4 className="font-bold text-slate-900 text-sm">Status Verifikasi Sistem</h4>
                    <span className="bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold px-2 py-0.5 rounded-full">
                      ✓ Aktif
                    </span>
                  </div>
                  <p className="text-xs text-slate-500 mt-0.5">
                    Kredensial Anda terdaftar dan diotentikasi penuh pada gerbang SIMUSA E-Learning.
                  </p>
                </div>
              </div>
            </div>
          </MotionCard>

          <footer className="text-center text-xs text-slate-400 py-4">
            © 2026 SMK Muhammadiyah 1 Sukoharjo • SIMUSA Learning Management System
          </footer>

        </main>

      </div>

      {/* Modal Ubah Profil */}
      {isEditProfileOpen && (
        <div className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
          <div className="bg-white rounded-3xl border border-slate-200 max-w-lg w-full p-6 shadow-2xl animate-in zoom-in-95 duration-150">
            <div className="flex items-center justify-between pb-4 border-b border-slate-100">
              <h3 className="text-base font-bold text-slate-900">Ubah Informasi Pendidik</h3>
              <button
                type="button"
                onClick={() => setIsEditProfileOpen(false)}
                className="w-8 h-8 rounded-full hover:bg-slate-100 flex items-center justify-center transition cursor-pointer"
              >
                <Icons.X className="w-4 h-4 text-slate-500" />
              </button>
            </div>

            <form onSubmit={handleSaveProfile} className="flex flex-col gap-4 mt-4">
              <div>
                <label className="text-xs font-bold text-slate-700 block mb-1">Nama Lengkap & Gelar</label>
                <input
                  type="text"
                  required
                  value={editFormData.name}
                  onChange={(e) => setEditFormData({ ...editFormData, name: e.target.value })}
                  className="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-blue-600 bg-slate-50/50"
                />
              </div>

              <div className="grid grid-cols-2 gap-3">
                <div>
                  <label className="text-xs font-bold text-slate-700 block mb-1">NIP (ASN/PNS)</label>
                  <input
                    type="text"
                    value={editFormData.nip}
                    onChange={(e) => setEditFormData({ ...editFormData, nip: e.target.value })}
                    className="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-blue-600 bg-slate-50/50 font-mono"
                  />
                </div>
                <div>
                  <label className="text-xs font-bold text-slate-700 block mb-1">NUPTK Nasional</label>
                  <input
                    type="text"
                    value={editFormData.nuptk}
                    onChange={(e) => setEditFormData({ ...editFormData, nuptk: e.target.value })}
                    className="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-blue-600 bg-slate-50/50 font-mono"
                  />
                </div>
              </div>

              <div className="grid grid-cols-2 gap-3">
                <div>
                  <label className="text-xs font-bold text-slate-700 block mb-1">ID Guru Internal</label>
                  <input
                    type="text"
                    value={editFormData.internalCode}
                    onChange={(e) => setEditFormData({ ...editFormData, internalCode: e.target.value })}
                    className="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-blue-600 bg-slate-50/50 font-mono"
                  />
                </div>
                <div>
                  <label className="text-xs font-bold text-slate-700 block mb-1">Nomor Telepon</label>
                  <input
                    type="text"
                    value={editFormData.phone}
                    onChange={(e) => setEditFormData({ ...editFormData, phone: e.target.value })}
                    className="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-blue-600 bg-slate-50/50"
                  />
                </div>
              </div>

              <div>
                <label className="text-xs font-bold text-slate-700 block mb-1">Gelar Jabatan Pembelajaran</label>
                <input
                  type="text"
                  value={editFormData.displayTitle}
                  onChange={(e) => setEditFormData({ ...editFormData, displayTitle: e.target.value })}
                  className="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-blue-600 bg-slate-50/50"
                />
              </div>

              <div className="flex items-center justify-end gap-2.5 pt-4 border-t border-slate-100 mt-2">
                <button
                  type="button"
                  onClick={() => setIsEditProfileOpen(false)}
                  className="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 transition cursor-pointer"
                >
                  Batal
                </button>
                <button
                  type="submit"
                  className="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold transition shadow-sm shadow-blue-500/20 cursor-pointer"
                >
                  Simpan Perubahan
                </button>
              </div>
            </form>
          </div>
        </div>
      )}

      {/* Modal Ubah Password */}
      {isEditPasswordOpen && (
        <div className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
          <div className="bg-white rounded-3xl border border-slate-200 max-w-md w-full p-6 shadow-2xl animate-in zoom-in-95 duration-150">
            <div className="flex items-center justify-between pb-4 border-b border-slate-100">
              <h3 className="text-base font-bold text-slate-900">Ubah Password Akun</h3>
              <button
                type="button"
                onClick={() => setIsEditPasswordOpen(false)}
                className="w-8 h-8 rounded-full hover:bg-slate-100 flex items-center justify-center transition cursor-pointer"
              >
                <Icons.X className="w-4 h-4 text-slate-500" />
              </button>
            </div>

            <form onSubmit={handleSavePassword} className="flex flex-col gap-4 mt-4">
              <div>
                <label className="text-xs font-bold text-slate-700 block mb-1">Password Lama</label>
                <input
                  type="password"
                  required
                  placeholder="Masukkan password saat ini"
                  value={passwordFormData.oldPassword}
                  onChange={(e) => setPasswordFormData({ ...passwordFormData, oldPassword: e.target.value })}
                  className="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-blue-600 bg-slate-50/50"
                />
              </div>

              <div>
                <label className="text-xs font-bold text-slate-700 block mb-1">Password Baru</label>
                <input
                  type="password"
                  required
                  placeholder="Minimal 6 karakter"
                  value={passwordFormData.newPassword}
                  onChange={(e) => setPasswordFormData({ ...passwordFormData, newPassword: e.target.value })}
                  className="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-blue-600 bg-slate-50/50"
                />
              </div>

              <div>
                <label className="text-xs font-bold text-slate-700 block mb-1">Konfirmasi Password Baru</label>
                <input
                  type="password"
                  required
                  placeholder="Ketik ulang password baru"
                  value={passwordFormData.confirmPassword}
                  onChange={(e) => setPasswordFormData({ ...passwordFormData, confirmPassword: e.target.value })}
                  className="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-blue-600 bg-slate-50/50"
                />
              </div>

              <div className="flex items-center justify-end gap-2.5 pt-4 border-t border-slate-100 mt-2">
                <button
                  type="button"
                  onClick={() => setIsEditPasswordOpen(false)}
                  className="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 transition cursor-pointer"
                >
                  Batal
                </button>
                <button
                  type="submit"
                  className="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold transition shadow-sm shadow-blue-500/20 cursor-pointer"
                >
                  Perbarui Password
                </button>
              </div>
            </form>
          </div>
        </div>
      )}

    </div>
  );
}

const root = ReactDOM.createRoot(document.getElementById('root'));
root.render(<TeacherProfileApp />);
    
    