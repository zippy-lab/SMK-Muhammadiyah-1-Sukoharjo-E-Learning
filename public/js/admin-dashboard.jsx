const { useState, useEffect, useRef, useMemo } = React;

// Inisialisasi GSAP ScrollTrigger
if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
  gsap.registerPlugin(ScrollTrigger);
}

// 1. KOMPONEN ANIMATED HEADING (GSAP per kata mulus tanpa stuck)
function AnimatedHeading({ text = '', as = 'h2', className = '', delay = 0, ...props }) {
  const headingRef = useRef(null);
  const Comp = as;

  useEffect(() => {
    if (!headingRef.current || !text || typeof gsap === 'undefined') return;
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const words = headingRef.current.querySelectorAll('.word-inner');
    if (words.length === 0) return;

    gsap.fromTo(
      words,
      { yPercent: 100, opacity: 0, rotateZ: 2 },
      {
        yPercent: 0,
        opacity: 1,
        rotateZ: 0,
        duration: 0.6,
        delay: delay,
        ease: 'power3.out',
        stagger: 0.05
      }
    );
  }, [text, delay]);

  const words = text ? text.split(' ') : [];

  return (
    <Comp ref={headingRef} className={`inline-block leading-tight select-text ${className}`} {...props}>
      {words.map((w, i) => (
        <span key={`${w}-${i}`} className="inline-block overflow-hidden align-top mr-[0.28em] pb-[0.08em]">
          <span className="word-inner inline-block will-change-transform">{w}</span>
        </span>
      ))}
    </Comp>
  );
}

// 2. KOMPONEN MOTION CARD (Mulus, langsung tampil, dan interaktif)
function MotionCard({ children, className = '', delay = 0, hoverable = true, onClick, ...props }) {
  const cardRef = useRef(null);

  useEffect(() => {
    if (!cardRef.current || typeof gsap === 'undefined') return;
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    gsap.fromTo(
      cardRef.current,
      { opacity: 0, y: 16 },
      {
        opacity: 1,
        y: 0,
        duration: 0.45,
        delay: delay,
        ease: 'power2.out'
      }
    );
  }, [delay]);

  return (
    <div
      ref={cardRef}
      className={`${className} ${
        hoverable
          ? 'transition-all duration-200 ease-out hover:-translate-y-1 hover:shadow-md active:scale-[0.99]'
          : ''
      }`}
      onClick={onClick}
      {...props}
    >
      {children}
    </div>
  );
}

// =========================================================
// RAW INLINE SVG ICONS (Zero external icon library)
// =========================================================
const Icons = {
  // Arrow Left
  ArrowLeft: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2.5}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
    </svg>
  ),
  // Home
  Home: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
    </svg>
  ),
  // Users (Manajemen Siswa)
  Users: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
    </svg>
  ),
  // Academic Cap (Manajemen Guru)
  GraduationCap: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
      <path strokeLinecap="round" strokeLinejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
    </svg>
  ),
  // Grid 4 Kotak (Manajemen Kelas)
  Grid: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
    </svg>
  ),
  // BookOpen (Manajemen Mata Pelajaran / Materi)
  BookOpen: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
    </svg>
  ),
  // Clipboard (Manajemen Tugas)
  ClipboardList: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
    </svg>
  ),
  // Megaphone (Pengumuman Sekolah)
  Megaphone: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
    </svg>
  ),
  // Bar Chart (Laporan)
  BarChart: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
    </svg>
  ),
  // Settings (Pengaturan Sistem)
  Settings: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
      <path strokeLinecap="round" strokeLinejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
    </svg>
  ),
  // Bell
  Bell: ({ className = "w-5 h-5 text-slate-600" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
    </svg>
  ),
  // Chevron Down
  ChevronDown: ({ className = "w-4 h-4 text-slate-400" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M19 9l-7 7-7-7" />
    </svg>
  ),
  // Calendar
  Calendar: ({ className = "w-4 h-4 text-slate-700" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
    </svg>
  ),
  // Trending Up
  TrendingUp: ({ className = "w-4 h-4 text-blue-600" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
    </svg>
  ),
  // Flash / Zap (Akses Cepat)
  Zap: ({ className = "w-4 h-4 text-blue-600" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
    </svg>
  ),
  // User Circle
  UserCircle: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
    </svg>
  ),
  // File Text (Laporan)
  FileText: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
    </svg>
  ),
  // Check
  Check: ({ className = "w-3.5 h-3.5" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2.5}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M5 13l4 4L19 7" />
    </svg>
  ),
  // Plus
  Plus: ({ className = "w-3.5 h-3.5" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2.5}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M12 4v16m8-8H4" />
    </svg>
  ),
  // Eye (Detail)
  Eye: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
      <path strokeLinecap="round" strokeLinejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
    </svg>
  ),
  // Pencil (Edit)
  Pencil: ({ className = "w-3.5 h-3.5" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
    </svg>
  ),
  // Trash (Delete)
  Trash: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
    </svg>
  ),
  // Search
  Search: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
    </svg>
  ),
  // Filter
  Filter: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
    </svg>
  ),
  // Upload
  Upload: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
    </svg>
  ),
  // Download
  Download: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
    </svg>
  ),
  // Award (Kelulusan)
  Award: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M12 15v2m-6 4l6-2 6 2v-4a6 6 0 10-12 0v4z" />
    </svg>
  )
};

// =========================================================
// SVG ILUSTRASI GEDUNG SEKOLAH
// =========================================================
function SchoolBuildingIllustration({ className = "w-full h-auto" }) {
  return (
    <svg viewBox="0 0 380 200" fill="none" xmlns="http://www.w3.org/2000/svg" className={className}>
      <circle cx="80" cy="180" r="45" fill="#3B82F6" fillOpacity="0.4" />
      <circle cx="110" cy="170" r="50" fill="#2563EB" fillOpacity="0.5" />
      <circle cx="280" cy="170" r="50" fill="#2563EB" fillOpacity="0.5" />
      <circle cx="310" cy="180" r="45" fill="#3B82F6" fillOpacity="0.4" />
      <ellipse cx="65" cy="55" rx="30" ry="12" fill="#FFFFFF" fillOpacity="0.6" />
      <ellipse cx="80" cy="50" rx="20" ry="14" fill="#FFFFFF" fillOpacity="0.7" />
      <ellipse cx="320" cy="45" rx="28" ry="11" fill="#FFFFFF" fillOpacity="0.6" />
      <ellipse cx="335" cy="40" rx="18" ry="13" fill="#FFFFFF" fillOpacity="0.7" />
      <rect x="20" y="185" width="340" height="15" rx="7.5" fill="#1E40AF" fillOpacity="0.3" />
      <rect x="75" y="105" width="85" height="80" rx="4" fill="#F8FAFC" stroke="#CBD5E1" strokeWidth="2" />
      <rect x="220" y="105" width="85" height="80" rx="4" fill="#F8FAFC" stroke="#CBD5E1" strokeWidth="2" />
      <polygon points="70,105 165,105 155,90 80,90" fill="#EA580C" />
      <polygon points="215,105 310,105 300,90 225,90" fill="#EA580C" />
      <rect x="85" y="115" width="16" height="20" rx="2" fill="#93C5FD" stroke="#3B82F6" strokeWidth="1" />
      <rect x="110" y="115" width="16" height="20" rx="2" fill="#93C5FD" stroke="#3B82F6" strokeWidth="1" />
      <rect x="135" y="115" width="16" height="20" rx="2" fill="#93C5FD" stroke="#3B82F6" strokeWidth="1" />
      <rect x="85" y="145" width="16" height="20" rx="2" fill="#93C5FD" stroke="#3B82F6" strokeWidth="1" />
      <rect x="110" y="145" width="16" height="20" rx="2" fill="#93C5FD" stroke="#3B82F6" strokeWidth="1" />
      <rect x="135" y="145" width="16" height="20" rx="2" fill="#93C5FD" stroke="#3B82F6" strokeWidth="1" />
      <rect x="230" y="115" width="16" height="20" rx="2" fill="#93C5FD" stroke="#3B82F6" strokeWidth="1" />
      <rect x="255" y="115" width="16" height="20" rx="2" fill="#93C5FD" stroke="#3B82F6" strokeWidth="1" />
      <rect x="280" y="115" width="16" height="20" rx="2" fill="#93C5FD" stroke="#3B82F6" strokeWidth="1" />
      <rect x="230" y="145" width="16" height="20" rx="2" fill="#93C5FD" stroke="#3B82F6" strokeWidth="1" />
      <rect x="255" y="145" width="16" height="20" rx="2" fill="#93C5FD" stroke="#3B82F6" strokeWidth="1" />
      <rect x="280" y="145" width="16" height="20" rx="2" fill="#93C5FD" stroke="#3B82F6" strokeWidth="1" />
      <rect x="150" y="70" width="80" height="115" rx="4" fill="#FEF3C7" stroke="#FDE68A" strokeWidth="2" />
      <polygon points="142,70 238,70 190,40" fill="#DC2626" />
      <circle cx="190" cy="95" r="14" fill="#FFFFFF" stroke="#F59E0B" strokeWidth="2" />
      <line x1="190" y1="95" x2="190" y2="87" stroke="#1E293B" strokeWidth="2" strokeLinecap="round" />
      <line x1="190" y1="95" x2="197" y2="95" stroke="#1E293B" strokeWidth="2" strokeLinecap="round" />
      <rect x="162" y="120" width="18" height="22" rx="2" fill="#93C5FD" stroke="#2563EB" strokeWidth="1" />
      <rect x="200" y="120" width="18" height="22" rx="2" fill="#93C5FD" stroke="#2563EB" strokeWidth="1" />
      <path d="M176 185 V156 Q190 150 204 156 V185 Z" fill="#2563EB" />
      <line x1="190" y1="153" x2="190" y2="185" stroke="#93C5FD" strokeWidth="1.5" />
      <rect x="170" y="185" width="40" height="3" fill="#CBD5E1" />
      <rect x="166" y="188" width="48" height="3" fill="#94A3B8" />
      <path d="M52 185 L52 165 C45 165 42 155 47 148 C42 140 48 130 57 132 C62 125 74 126 76 135 C83 138 84 148 78 155 C82 162 76 165 72 165 L72 185 Z" fill="#10B981" />
      <rect x="60" y="172" width="4" height="13" fill="#78350F" />
      <path d="M308 185 L308 165 C301 165 298 155 303 148 C298 140 304 130 313 132 C318 125 330 126 332 135 C339 138 340 148 334 155 C338 162 332 165 328 165 L328 185 Z" fill="#10B981" />
      <rect x="316" y="172" width="4" height="13" fill="#78350F" />
    </svg>
  );
}

// Modern Custom Select Dropdown (Menggantikan native <select> agar elegan & membulat)
function ModernSelect({ value, onChange, options = [], placeholder = 'Pilih...', className = '' }) {
  const [open, setOpen] = useState(false);
  const wrapRef = useRef(null);

  useEffect(() => {
    if (!open) return;
    const onDocClick = (e) => {
      if (wrapRef.current && !wrapRef.current.contains(e.target)) setOpen(false);
    };
    const onKeyDown = (e) => {
      if (e.key === 'Escape') setOpen(false);
    };
    document.addEventListener('mousedown', onDocClick);
    document.addEventListener('keydown', onKeyDown);
    return () => {
      document.removeEventListener('mousedown', onDocClick);
      document.removeEventListener('keydown', onKeyDown);
    };
  }, [open]);

  const selected = options.find((opt) => String(opt.value) === String(value));

  return (
    <div ref={wrapRef} className={`relative ${className}`}>
      <button
        type="button"
        onClick={() => setOpen((v) => !v)}
        className={`w-full flex items-center justify-between gap-2 px-3.5 py-2 rounded-xl border text-xs font-semibold bg-white transition-all cursor-pointer shadow-2xs ${
          open
            ? 'border-blue-500 ring-2 ring-blue-100 text-blue-700'
            : 'border-slate-200 hover:border-blue-300 text-slate-800'
        }`}
      >
        <span className="truncate">{selected ? selected.label : placeholder}</span>
        <svg
          className={`w-3.5 h-3.5 shrink-0 text-slate-400 transition-transform duration-200 ${open ? 'rotate-180 text-blue-600' : ''}`}
          fill="none"
          stroke="currentColor"
          strokeWidth="2.4"
          viewBox="0 0 24 24"
        >
          <path strokeLinecap="round" strokeLinejoin="round" d="M19 9l-7 7-7-7" />
        </svg>
      </button>

      {open && (
        <div className="smk-thin-scroll absolute left-0 right-0 top-full mt-1.5 min-w-[160px] max-h-60 overflow-y-auto bg-white rounded-2xl border border-slate-200/90 shadow-xl shadow-slate-900/10 p-1.5 z-50">
          {options.length === 0 ? (
            <div className="px-3 py-2 text-[11px] text-slate-400 text-center">Tidak ada pilihan</div>
          ) : options.map((opt) => {
            const isActive = String(opt.value) === String(value);
            return (
              <button
                key={String(opt.value)}
                type="button"
                onClick={() => {
                  onChange(opt.value);
                  setOpen(false);
                }}
                className={`w-full text-left flex items-center justify-between gap-2 px-3 py-2 rounded-xl text-xs font-semibold transition-colors cursor-pointer ${
                  isActive
                    ? 'bg-blue-50 text-blue-700'
                    : 'text-slate-700 hover:bg-slate-50 hover:text-slate-900'
                }`}
              >
                <span className="truncate">{opt.label}</span>
                {isActive && (
                  <svg className="w-3.5 h-3.5 shrink-0 text-blue-600" fill="none" stroke="currentColor" strokeWidth="2.6" viewBox="0 0 24 24">
                    <path strokeLinecap="round" strokeLinejoin="round" d="M5 13l4 4L19 7" />
                  </svg>
                )}
              </button>
            );
          })}
        </div>
      )}
    </div>
  );
}

// Mini Ilustrasi Kartu Sekolah (Sidebar Bawah)
function MiniSchoolIllustration() {
  return (
    <svg viewBox="0 0 160 85" fill="none" xmlns="http://www.w3.org/2000/svg" className="w-28 h-auto mx-auto">
      <ellipse cx="80" cy="78" rx="60" ry="6" fill="#BFDBFE" />
      <circle cx="35" cy="70" r="14" fill="#6EE7B7" />
      <circle cx="125" cy="70" r="14" fill="#6EE7B7" />
      <rect x="42" y="42" width="30" height="35" rx="2" fill="#FFFFFF" stroke="#93C5FD" strokeWidth="1.5" />
      <rect x="88" y="42" width="30" height="35" rx="2" fill="#FFFFFF" stroke="#93C5FD" strokeWidth="1.5" />
      <polygon points="40,42 74,42 70,35 44,35" fill="#F97316" />
      <polygon points="86,42 120,42 116,35 90,35" fill="#F97316" />
      <rect x="68" y="28" width="24" height="49" rx="2" fill="#FEF3C7" stroke="#FDE68A" strokeWidth="1.5" />
      <polygon points="65,28 95,28 80,14" fill="#EF4444" />
      <circle cx="80" cy="38" r="5" fill="#FFFFFF" stroke="#F59E0B" strokeWidth="1" />
      <line x1="80" y1="38" x2="80" y2="35" stroke="#1E293B" strokeWidth="1" strokeLinecap="round" />
      <line x1="80" y1="38" x2="83" y2="38" stroke="#1E293B" strokeWidth="1" strokeLinecap="round" />
      <rect x="76" y="65" width="8" height="12" rx="1" fill="#2563EB" />
    </svg>
  );
}

// =========================================================
// DATA AWAL SISWA (FALLBACK DARI DATABASE)
// =========================================================
const INITIAL_STUDENTS = [
  { id: 1, no: 1, nis: '20261001', nisn: '0081234567', name: 'Rizky Pratama', className: 'X RPL 1', gender: 'Laki-laki', status: 'Aktif', avatarColor: 'bg-blue-100 text-blue-700' },
  { id: 2, no: 2, nis: '20261002', nisn: '0081234568', name: 'Nadia Putri', className: 'X RPL 1', gender: 'Perempuan', status: 'Aktif', avatarColor: 'bg-pink-100 text-pink-700' }
];

// =========================================================
// MAIN REACT COMPONENT: SchoolAdminDashboardApp
// =========================================================
function SchoolAdminDashboardApp() {
  const routes = window.__APP_ROUTES__ || {
    home: '/',
    adminProfile: '/admin/profile',
    adminDashboard: '/admin/dashboard',
    logout: '/logout'
  };
  const authUser = window.__AUTH_USER__ || {
    name: 'Admin Sekolah',
    username: 'adminsekolah',
    role: 'Admin Sekolah'
  };

  // State Menu: baca query param ?menu=... atau fallback localStorage agar tetap di halaman terakhir saat refresh
  const VALID_ADMIN_MENUS = ['dashboard', 'akun', 'kelas', 'mapel', 'jadwal', 'pengumuman', 'tiket', 'laporan', 'pengaturan'];
  const [activeMenu, setActiveMenu] = useState(() => {
    try {
      if (window.__INITIAL_CLASS_SLUG__ || /^\/admin\/kelas\/[^/]+$/.test(window.location.pathname)) {
        return 'kelas';
      }
      const params = new URLSearchParams(window.location.search);
      const m = params.get('menu');
      if (m && VALID_ADMIN_MENUS.includes(m)) {
        return m;
      }
      const saved = window.localStorage.getItem('smk_admin_active_menu');
      if (saved && VALID_ADMIN_MENUS.includes(saved)) {
        return saved;
      }
      return 'dashboard';
    } catch (e) {
      return 'dashboard';
    }
  });

  const [userDropdownOpen, setUserDropdownOpen] = useState(false);
  const [filterPeriod, setFilterPeriod] = useState('30 Hari Terakhir');
  const [hoveredDataPoint, setHoveredDataPoint] = useState(null);
  const [toastMessage, setToastMessage] = useState(null);

  // State Manajemen Akun (Siswa, Guru, Wali Murid + Relasi parent_student)
  const [accountTab, setAccountTab] = useState('siswa'); // 'siswa' | 'guru' | 'wali'
  const [accountSearch, setAccountSearch] = useState('');
  const [accountStatusFilter, setAccountStatusFilter] = useState('all'); // 'all' | 'active' | 'inactive'
  const [accountsData, setAccountsData] = useState({ siswa: [], guru: [], wali: [] });
  const [accountsLoading, setAccountsLoading] = useState(false);
  const [accountModal, setAccountModal] = useState(null); // { mode: 'add' | 'edit', role_group, user? }
  const [accountForm, setAccountForm] = useState({
    name: '',
    gender: 'L',
    username: '',
    email: '',
    password: '',
    nisn: '',
    nip: '',
    phone: '',
    relationship: 'Wali',
    linked_student_ids: [],
    linked_parent_ids: [],
  });
  const [linkSearchQuery, setLinkSearchQuery] = useState('');
  const [accountSaving, setAccountSaving] = useState(false);
  const [accountFormError, setAccountFormError] = useState('');
  const [showCurrentPwd, setShowCurrentPwd] = useState(false);
  const [printCardModalOpen, setPrintCardModalOpen] = useState(false);
  const [printCardClassId, setPrintCardClassId] = useState('all');
  const [printCardMajor, setPrintCardMajor] = useState('all');
  const [printCardSearch, setPrintCardSearch] = useState('');
  const [resetPwdModal, setResetPwdModal] = useState(null); // user object
  const [resetPwdValue, setResetPwdValue] = useState('');
  const [resetPwdSaving, setResetPwdSaving] = useState(false);

  // State Modal Impor / Ekspor Data Akun
  const [importAccModalOpen, setImportAccModalOpen] = useState(false);

  // State Modal Impor / Ekspor Data Kelas & Jurusan
  const [importClassModalOpen, setImportClassModalOpen] = useState(false);
  const [importClassFile, setImportClassFile] = useState(null);
  const [importClassPreview, setImportClassPreview] = useState(null);
  const [importClassLoading, setImportClassLoading] = useState(false);
  const [importClassExecuting, setImportClassExecuting] = useState(false);
  const [importClassError, setImportClassError] = useState('');
  const [isDraggingClassFile, setIsDraggingClassFile] = useState(false);

  // State Manajemen Kelas & Jurusan + Jadwal Pelajaran
  const SCHOOL_PERIODS = [
    { no: 1, start: '07:00', end: '07:40' },
    { no: 2, start: '07:40', end: '08:20' },
    { no: 3, start: '08:20', end: '09:00' },
    { no: 4, start: '09:00', end: '09:40' },
    { no: 5, start: '10:00', end: '10:35' },
    { no: 6, start: '10:35', end: '11:10' },
    { no: 7, start: '12:30', end: '13:05' },
    { no: 8, start: '13:05', end: '13:40' },
    { no: 9, start: '13:40', end: '14:15' },
    { no: 10, start: '14:15', end: '15:00' },
    { no: 11, start: '15:30', end: '15:45' },
    { no: 12, start: '15:45', end: '16:00' },
    { no: 13, start: '16:00', end: '16:30' },
  ];
  const TIMETABLE_DAYS = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
  const ROUTINE_ACTIVITIES = ['Temu Wali', 'Pembiasaan', 'Upacara Bendera', 'Literasi / Tadarus', 'Proyek P5', 'Ekstrakurikuler'];
  const DEFAULT_TIMETABLE_COLUMNS = [
    { id: 'p-1', type: 'period', label: '1', start: '07:00', end: '07:40' },
    { id: 'p-2', type: 'period', label: '2', start: '07:40', end: '08:20' },
    { id: 'p-3', type: 'period', label: '3', start: '08:20', end: '09:00' },
    { id: 'p-4', type: 'period', label: '4', start: '09:00', end: '09:40' },
    { id: 'b-1', type: 'break', label: 'ISTIRAHAT 1', start: '09:40', end: '10:00' },
    { id: 'p-5', type: 'period', label: '5', start: '10:00', end: '10:35' },
    { id: 'p-6', type: 'period', label: '6', start: '10:35', end: '11:10' },
    { id: 'b-2', type: 'break', label: 'ISTIRAHAT 2 (MBG & SHOLAT DHUHUR)', start: '11:10', end: '12:30' },
    { id: 'p-7', type: 'period', label: '7', start: '12:30', end: '13:05' },
    { id: 'p-8', type: 'period', label: '8', start: '13:05', end: '13:40' },
    { id: 'p-9', type: 'period', label: '9', start: '13:40', end: '14:15' },
    { id: 'p-10', type: 'period', label: '10', start: '14:15', end: '15:00' },
    { id: 'b-3', type: 'break', label: 'ISTIRAHAT 3 (SHOLAT ASHAR)', start: '15:00', end: '15:30' },
    { id: 'p-11', type: 'period', label: '11', start: '15:30', end: '15:45' },
    { id: 'p-12', type: 'period', label: '12', start: '15:45', end: '16:00' },
    { id: 'p-13', type: 'period', label: '13', start: '16:00', end: '16:30' },
  ];
  const sortColumnsChrono = (cols) =>
    [...(cols || [])].sort((a, b) => String(a.start || '').localeCompare(String(b.start || '')));
  const getPeriodColumns = (cols) => sortColumnsChrono(cols).filter((c) => c.type === 'period');
  const calcPeriodRangeTime = (sp, ep) => {
    const p1 = SCHOOL_PERIODS.find((p) => p.no === Number(sp));
    const p2 = SCHOOL_PERIODS.find((p) => p.no === Number(ep));
    if (!p1 || !p2) return '-';
    return `${p1.start}–${p2.end}`;
  };

  const [clsData, setClsData] = useState({
    classes: [],
    teachers: [],
    all_students: [],
    subjects: [],
    grade_levels: [],
    concentrations: [],
    academic_year: '2026/2027',
    schedules: [],
    timetable_packages: [],
  });
  const [clsLoading, setClsLoading] = useState(false);
  const [clsGradeFilter, setClsGradeFilter] = useState('all');
  const [clsMajorFilter, setClsMajorFilter] = useState('all');
  const [clsSearch, setClsSearch] = useState('');

  const [jadwalSubTab, setJadwalSubTab] = useState('paket');
  const [rescheduleData, setRescheduleData] = useState({ pending_count: 0, requests: [] });
  const [rescheduleAdminNotes, setRescheduleAdminNotes] = useState({});

  const loadRescheduleRequests = async () => {
    try {
      const res = await fetch('/admin/jadwal-pengganti', { headers: { Accept: 'application/json' } });
      if (!res.ok) return;
      const json = await res.json();
      if (json && json.success) {
        setRescheduleData({
          pending_count: Number(json.pending_count || 0),
          requests: Array.isArray(json.requests) ? json.requests : [],
        });
      }
    } catch (err) {
      console.error(err);
    }
  };

  useEffect(() => {
    if (activeMenu === 'jadwal') {
      loadRescheduleRequests();
    }
  }, [activeMenu]);

  const handleReviewReschedule = async (id, action) => {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const note = rescheduleAdminNotes[id] || '';
    const endpoint = action === 'approve' ? `/admin/jadwal-pengganti/${id}/setujui` : `/admin/jadwal-pengganti/${id}/tolak`;
    try {
      const res = await fetch(endpoint, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrf },
        body: JSON.stringify({ admin_note: note }),
      });
      const json = await res.json().catch(() => ({}));
      if (!res.ok || !json.success) {
        handleNotify(json?.message || 'Gagal memproses pengajuan.');
        return;
      }
      handleNotify(json.message);
      loadRescheduleRequests();
    } catch (err) {
      handleNotify('Terjadi kesalahan jaringan.');
    }
  };
  const [confirmModal, setConfirmModal] = useState(null); // { title, message, confirmLabel, busy, onConfirm }
  const openConfirmModal = ({ title, message, confirmLabel = 'Ya, Hapus', onConfirm }) => {
    setConfirmModal({ title, message, confirmLabel, busy: false, onConfirm });
  };
  const [activeClassId, setActiveClassId] = useState(null);
  const [classModalTab, setClassModalTab] = useState('wali'); // 'wali' | 'siswa' | 'jadwal'
  const [addClassModalOpen, setAddClassModalOpen] = useState(false);
  const [newClassForm, setNewClassForm] = useState({ grade_level_id: '', concentration_id: '', name: '', capacity: 36, homeroom_teacher_id: '' });
  const [addStudentToClassOpen, setAddStudentToClassOpen] = useState(false);
  const [classStudentSearch, setClassStudentSearch] = useState('');
  const [selectedStudentIdsForClass, setSelectedStudentIdsForClass] = useState([]);
  const [pickScheduleModalOpen, setPickScheduleModalOpen] = useState(false);
  const [selectedScheduleIdsForClass, setSelectedScheduleIdsForClass] = useState([]);

  // State Paket Jadwal Kelas (All-Days Matrix Editor) — dipersist ke localStorage agar refresh tetap di modal ini
  const PKG_BUILDER_STORAGE_KEY = 'smk_admin_pkg_builder_state';
  const loadSavedPkgBuilderState = () => {
    try {
      const raw = window.localStorage.getItem(PKG_BUILDER_STORAGE_KEY);
      if (!raw) return null;
      const parsed = JSON.parse(raw);
      return parsed && typeof parsed === 'object' ? parsed : null;
    } catch (e) {
      return null;
    }
  };
  const [selectedPackageId, setSelectedPackageId] = useState(null);
  const [pkgBuilderOpen, setPkgBuilderOpen] = useState(() => Boolean(loadSavedPkgBuilderState()?.open));
  const [pkgBuilderFullscreen, setPkgBuilderFullscreen] = useState(() => Boolean(loadSavedPkgBuilderState()?.fullscreen));
  const [pkgBuilderEditingId, setPkgBuilderEditingId] = useState(() => loadSavedPkgBuilderState()?.editingId ?? null);
  const [pkgBuilderError, setPkgBuilderError] = useState('');
  const [pkgSaving, setPkgSaving] = useState(false);
  const [pkgBuilderForm, setPkgBuilderForm] = useState(() => {
    const saved = loadSavedPkgBuilderState()?.form;
    if (saved && typeof saved === 'object') {
      return {
        name: saved.name || '',
        semester_label: saved.semester_label || 'Semester Gasal Tahun Ajaran 2026/2027',
        effective_date: saved.effective_date || '2026-08-17',
        notes: saved.notes ?? 'Jadwal berlaku efektif sejak tanggal mulai berlaku. Seluruh siswa wajib hadir tepat waktu sebelum Jam ke-1 dimulai.',
        columns: Array.isArray(saved.columns) && saved.columns.length > 0 ? saved.columns : DEFAULT_TIMETABLE_COLUMNS,
        slots: Array.isArray(saved.slots) ? saved.slots : [],
      };
    }
    return {
      name: '',
      semester_label: 'Semester Gasal Tahun Ajaran 2026/2027',
      effective_date: '2026-08-17',
      notes: 'Jadwal berlaku efektif sejak tanggal mulai berlaku. Seluruh siswa wajib hadir tepat waktu sebelum Jam ke-1 dimulai.',
      columns: DEFAULT_TIMETABLE_COLUMNS,
      slots: [],
    };
  });

  useEffect(() => {
    try {
      if (pkgBuilderOpen) {
        window.localStorage.setItem(PKG_BUILDER_STORAGE_KEY, JSON.stringify({
          open: true,
          fullscreen: pkgBuilderFullscreen,
          editingId: pkgBuilderEditingId,
          form: pkgBuilderForm,
        }));
      } else {
        window.localStorage.removeItem(PKG_BUILDER_STORAGE_KEY);
      }
    } catch (e) {}
  }, [pkgBuilderOpen, pkgBuilderFullscreen, pkgBuilderEditingId, pkgBuilderForm]);
  // Popover/Modal tambah & edit kolom jam pelajaran / istirahat
  const [colModal, setColModal] = useState(null); // { mode: 'add'|'edit', type: 'period'|'break', id?, label, start, end, afterPeriodIdx? }
  // Popover/Modal tambah & edit sel mata pelajaran langsung di matriks
  const [cellModal, setCellModal] = useState(null); // { mode: 'add'|'edit', uid?, day_of_week, start_period, end_period, subject_key, custom_text, teacher_id, teacher_code }
  const [cellSubjDropdownOpen, setCellSubjDropdownOpen] = useState(false);
  const cellSubjDropdownRef = useRef(null);
  const cellCustomInputRef = useRef(null);
  const [editingSlot, setEditingSlot] = useState(null);

  useEffect(() => {
    if (!cellSubjDropdownOpen) return;
    const onOutside = (ev) => {
      if (cellSubjDropdownRef.current && !cellSubjDropdownRef.current.contains(ev.target)) {
        setCellSubjDropdownOpen(false);
      }
    };
    const onKey = (ev) => {
      if (ev.key === 'Escape') setCellSubjDropdownOpen(false);
    };
    document.addEventListener('mousedown', onOutside);
    document.addEventListener('keydown', onKey);
    return () => {
      document.removeEventListener('mousedown', onOutside);
      document.removeEventListener('keydown', onKey);
    };
  }, [cellSubjDropdownOpen]);
  const [applyPkgClassId, setApplyPkgClassId] = useState(null);
  const [selectedApplyPkgId, setSelectedApplyPkgId] = useState('');

  // State Halaman Detail Kelas Penuh (/admin/kelas/{slug})
  const [detailClassSlug, setDetailClassSlug] = useState(() => {
    try {
      if (window.__INITIAL_CLASS_SLUG__) return String(window.__INITIAL_CLASS_SLUG__);
      const m = window.location.pathname.match(/^\/admin\/kelas\/([^/]+)$/);
      return m && !['data', 'tambah'].includes(m[1]) ? decodeURIComponent(m[1]) : null;
    } catch (e) {
      return null;
    }
  });
  const [detailStudentSearch, setDetailStudentSearch] = useState('');
  const [checkedDetailStudentIds, setCheckedDetailStudentIds] = useState([]);
  const [moveStudentsModal, setMoveStudentsModal] = useState(null); // { studentIds: [], targetClassId: '' }
  const [editClassModalOpen, setEditClassModalOpen] = useState(false);
  const [editClassForm, setEditClassForm] = useState({ name: '', capacity: 36, grade_level_id: '', concentration_id: '' });
  const [homeroomModalOpen, setHomeroomModalOpen] = useState(false);

  const detailClassObj = useMemo(() => {
    if (!detailClassSlug) return null;
    return (clsData.classes || []).find(
      (c) => String(c.slug || '').toLowerCase() === String(detailClassSlug).toLowerCase()
    ) || null;
  }, [clsData.classes, detailClassSlug]);

  const openClassDetailPage = (cls) => {
    if (!cls) return;
    const slug = cls.slug || String(cls.name || '').toLowerCase().replace(/[^a-z0-9]+/g, '-');
    setDetailClassSlug(slug);
    setDetailStudentSearch('');
    setCheckedDetailStudentIds([]);
    setActiveMenu('kelas');
    try {
      window.history.pushState({}, '', `/admin/kelas/${slug}`);
    } catch (e) {}
    if (window.__GLOBAL_LENIS__) window.__GLOBAL_LENIS__.scrollTo(0, { immediate: true });
    else window.scrollTo({ top: 0, behavior: 'instant' });
  };

  const closeClassDetailPage = () => {
    setDetailClassSlug(null);
    setCheckedDetailStudentIds([]);
    setActiveMenu('kelas');
    try {
      window.history.pushState({}, '', '/admin/dashboard?menu=kelas');
    } catch (e) {}
    if (window.__GLOBAL_LENIS__) window.__GLOBAL_LENIS__.scrollTo(0, { immediate: true });
    else window.scrollTo({ top: 0, behavior: 'instant' });
  };

  const handleUpdateClassInfo = async (e) => {
    e.preventDefault();
    if (!detailClassObj) return;
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const res = await fetch(`/admin/kelas/${detailClassObj.id}/update`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrf },
      body: JSON.stringify(editClassForm),
    });
    const json = await res.json().catch(() => ({}));
    if (!res.ok || !json.success) { handleNotify(json?.message || 'Gagal memperbarui info kelas.'); return; }
    setEditClassModalOpen(false);
    if (json.slug) {
      setDetailClassSlug(json.slug);
      try { window.history.replaceState({}, '', `/admin/kelas/${json.slug}`); } catch (err) {}
    }
    handleNotify(json.message);
    loadClassScheduleData();
  };

  const handleExecuteMoveStudents = async () => {
    if (!detailClassObj || !moveStudentsModal || !moveStudentsModal.targetClassId || moveStudentsModal.studentIds.length === 0) return;
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const res = await fetch(`/admin/kelas/${detailClassObj.id}/siswa/pindah`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrf },
      body: JSON.stringify({
        student_ids: moveStudentsModal.studentIds,
        target_class_id: Number(moveStudentsModal.targetClassId),
      }),
    });
    const json = await res.json().catch(() => ({}));
    if (!res.ok || !json.success) { handleNotify(json?.message || 'Gagal memindahkan siswa.'); return; }
    setMoveStudentsModal(null);
    setCheckedDetailStudentIds([]);
    handleNotify(json.message);
    loadClassScheduleData();
  };

  const handleRemoveDetailStudent = async (studentId) => {
    if (!detailClassObj) return;
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const res = await fetch(`/admin/kelas/${detailClassObj.id}/siswa/keluarkan`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrf },
      body: JSON.stringify({ student_id: studentId }),
    });
    const json = await res.json().catch(() => ({}));
    setCheckedDetailStudentIds((prev) => prev.filter((id) => id !== studentId));
    handleNotify(json?.message || 'Siswa dikeluarkan dari kelas.');
    loadClassScheduleData();
  };

  // State Modal Impor Jadwal ke Editor Matriks
  const [schedImportOpen, setSchedImportOpen] = useState(false);
  const [schedImportFile, setSchedImportFile] = useState(null);
  const [schedImportPreview, setSchedImportPreview] = useState(null);
  const [schedImportLoading, setSchedImportLoading] = useState(false);
  const [schedImportError, setSchedImportError] = useState('');
  const [schedImportErrors, setSchedImportErrors] = useState([]);

  const handleOpenSchedImport = () => {
    setSchedImportFile(null);
    setSchedImportPreview(null);
    setSchedImportError('');
    setSchedImportLoading(false);
    setSchedImportOpen(true);
  };

  const handlePreviewTimetableImport = async (file) => {
    if (!file) return;
    setSchedImportError('');
    setSchedImportPreview(null);
    const ext = String(file.name || '').split('.').pop().toLowerCase();
    if (!['xlsx', 'xls', 'csv'].includes(ext)) {
      setSchedImportError('Format file tidak didukung. Gunakan .xlsx, .xls, atau .csv.');
      return;
    }
    if (file.size > 5 * 1024 * 1024) {
      setSchedImportError('Ukuran file melebihi batas maksimal 5 MB.');
      return;
    }
    setSchedImportFile(file);
    setSchedImportLoading(true);
    try {
      const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
      const fd = new FormData();
      fd.append('file', file);
      const res = await fetch('/admin/jadwal/import/preview', {
        method: 'POST',
        headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrf },
        body: fd,
      });
      const json = await res.json().catch(() => ({}));
      if (!res.ok || !json.success) {
        setSchedImportError(json?.message || 'Gagal membaca isi berkas jadwal.');
        setSchedImportErrors(Array.isArray(json?.errors) ? json.errors : []);
        return;
      }
      setSchedImportErrors([]);
      setSchedImportPreview(json);
    } catch (err) {
      setSchedImportError('Terjadi kesalahan jaringan saat membaca file jadwal.');
    } finally {
      setSchedImportLoading(false);
    }
  };

  const handleApplyTimetableImport = () => {
    if (!schedImportPreview) return;
    const importedCols = sortColumnsChrono(schedImportPreview.columns || []);
    const importedSlots = Array.isArray(schedImportPreview.slots) ? schedImportPreview.slots : [];
    if (!pkgBuilderOpen) {
      setPkgBuilderError('');
      setPkgBuilderFullscreen(false);
      setPkgBuilderEditingId(null);
      setPkgBuilderForm({
        name: 'Paket Jadwal Impor',
        semester_label: `Semester Gasal Tahun Ajaran ${clsData.academic_year || '2026/2027'}`,
        effective_date: '2026-08-17',
        notes: 'Jadwal berlaku efektif sesuai tanggal mulai. Seluruh siswa wajib hadir sebelum Jam ke-1 dimulai.',
        columns: importedCols,
        slots: importedSlots,
      });
      setPkgBuilderOpen(true);
    } else {
      setPkgBuilderForm((prev) => ({
        ...prev,
        columns: importedCols,
        slots: importedSlots,
      }));
    }
    setSchedImportOpen(false);
    handleNotify(`Berhasil memuat ${schedImportPreview.summary?.lesson_count || 0} sesi & ${schedImportPreview.summary?.break_count || 0} istirahat ke matriks.`);
  };

  const handleExportCurrentEditorCsv = () => {
    if (pkgBuilderEditingId) {
      window.location.href = `/admin/jadwal/${pkgBuilderEditingId}/export`;
      return;
    }
    const cols = sortColumnsChrono(pkgBuilderForm.columns || []);
    const pCols = getPeriodColumns(cols);
    const esc = (v) => `"${String(v ?? '').replace(/"/g, '""')}"`;
    const lines = ['tipe,hari,label_jam,jam_mulai,jam_selesai,mata_pelajaran,guru_pengampu'];
    cols.forEach((c) => {
      if (c.type === 'break') {
        lines.push(['istirahat', '', c.label, c.start, c.end, '', ''].map(esc).join(','));
      }
    });
    TIMETABLE_DAYS.forEach((day) => {
      const dSlots = (pkgBuilderForm.slots || []).filter((s) => s.day_of_week === day);
      pCols.forEach((p, idx) => {
        const pNo = idx + 1;
        const hit = dSlots.find((s) => pNo >= Number(s.start_period) && pNo <= Number(s.end_period));
        if (!hit) return;
        lines.push([
          'pelajaran',
          day,
          p.label,
          p.start,
          p.end,
          hit.subject_label || hit.custom_label || '',
          hit.teacher_name || hit.teacher_code || '',
        ].map(esc).join(','));
      });
    });
    const blob = new Blob(['\uFEFF' + lines.join('\r\n')], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `${(pkgBuilderForm.name || 'jadwal-kelas').toLowerCase().replace(/[^a-z0-9]+/g, '-')}.csv`;
    a.click();
    URL.revokeObjectURL(url);
  };

  // State Jadwal Pelajaran (Legacy filter state retained)
  const [schedDayFilter, setSchedDayFilter] = useState('Semua');
  const [schedClassFilter, setSchedClassFilter] = useState('all');
  const [addScheduleModalOpen, setAddScheduleModalOpen] = useState(false);
  const [newScheduleForm, setNewScheduleForm] = useState({ class_id: '', subject_id: '', teacher_id: '', day_of_week: 'Senin', start_time: '07:30', end_time: '09:00' });

  const loadClassScheduleData = async (focusPackageId = null) => {
    setClsLoading(true);
    try {
      const res = await fetch('/admin/kelas/data', { headers: { Accept: 'application/json' } });
      if (!res.ok) throw new Error('Gagal memuat data kelas dan jadwal.');
      const json = await res.json();
      const pkgs = Array.isArray(json.timetable_packages) ? json.timetable_packages : [];
      setClsData({
        classes: Array.isArray(json.classes) ? json.classes : [],
        teachers: Array.isArray(json.teachers) ? json.teachers : [],
        all_students: Array.isArray(json.all_students) ? json.all_students : [],
        subjects: Array.isArray(json.subjects) ? json.subjects : [],
        grade_levels: Array.isArray(json.grade_levels) ? json.grade_levels : [],
        concentrations: Array.isArray(json.concentrations) ? json.concentrations : [],
        academic_year: json.academic_year || '2026/2027',
        schedules: Array.isArray(json.schedules) ? json.schedules : [],
        timetable_packages: pkgs,
      });
      if (focusPackageId) {
        setSelectedPackageId(focusPackageId);
      } else if (pkgs.length > 0) {
        setSelectedPackageId((prev) => (prev && pkgs.some((p) => p.id === prev) ? prev : pkgs[0].id));
      } else {
        setSelectedPackageId(null);
      }
    } catch (err) {
      console.error(err);
    } finally {
      setClsLoading(false);
    }
  };

  useEffect(() => {
    if (activeMenu === 'kelas' || activeMenu === 'jadwal') {
      loadClassScheduleData();
    }
  }, [activeMenu]);

  const activeClassObj = useMemo(
    () => (clsData.classes || []).find((c) => c.id === activeClassId) || null,
    [clsData.classes, activeClassId]
  );

  const filteredClasses = useMemo(() => {
    const q = clsSearch.trim().toLowerCase();
    return (clsData.classes || []).filter((c) => {
      if (clsGradeFilter !== 'all' && c.grade_code !== clsGradeFilter) return false;
      if (clsMajorFilter !== 'all' && c.concentration_code !== clsMajorFilter) return false;
      if (!q) return true;
      return [c.name, c.concentration_name, c.concentration_code, c.homeroom_teacher_name]
        .filter(Boolean)
        .some((v) => String(v).toLowerCase().includes(q));
    });
  }, [clsData.classes, clsGradeFilter, clsMajorFilter, clsSearch]);

  const filteredSchedules = useMemo(() => {
    return (clsData.schedules || []).filter((s) => {
      if (schedDayFilter !== 'Semua' && s.day_of_week !== schedDayFilter) return false;
      if (schedClassFilter === 'template' && s.class_id !== null) return false;
      if (schedClassFilter !== 'all' && schedClassFilter !== 'template' && String(s.class_id) !== String(schedClassFilter)) return false;
      return true;
    });
  }, [clsData.schedules, schedDayFilter, schedClassFilter]);

  const handleNotify = (msg) => {
    setToastMessage(msg);
    setTimeout(() => setToastMessage(null), 3500);
  };

  const handleCreateClass = async (e) => {
    e.preventDefault();
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const res = await fetch('/admin/kelas/tambah', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrf },
      body: JSON.stringify(newClassForm),
    });
    const json = await res.json().catch(() => ({}));
    if (!res.ok || !json.success) { handleNotify(json?.message || 'Gagal menambah kelas.'); return; }
    setAddClassModalOpen(false);
    setNewClassForm({ grade_level_id: '', concentration_id: '', name: '', capacity: 36, homeroom_teacher_id: '' });
    handleNotify(json.message);
    loadClassScheduleData();
  };

  const handleSetHomeroom = async (classId, teacherId) => {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const res = await fetch(`/admin/kelas/${classId}/wali`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrf },
      body: JSON.stringify({ teacher_id: teacherId || null }),
    });
    const json = await res.json().catch(() => ({}));
    handleNotify(json?.message || 'Wali kelas diperbarui.');
    loadClassScheduleData();
  };

  const handleAddStudentsToClass = async () => {
    if (!activeClassObj || selectedStudentIdsForClass.length === 0) return;
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const res = await fetch(`/admin/kelas/${activeClassObj.id}/siswa/tambah`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrf },
      body: JSON.stringify({ student_ids: selectedStudentIdsForClass }),
    });
    const json = await res.json().catch(() => ({}));
    setAddStudentToClassOpen(false);
    setSelectedStudentIdsForClass([]);
    setClassStudentSearch('');
    handleNotify(json?.message || 'Siswa ditambahkan ke kelas.');
    loadClassScheduleData();
  };

  const handleRemoveStudentFromClass = async (studentId) => {
    if (!activeClassObj) return;
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const res = await fetch(`/admin/kelas/${activeClassObj.id}/siswa/keluarkan`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrf },
      body: JSON.stringify({ student_id: studentId }),
    });
    const json = await res.json().catch(() => ({}));
    handleNotify(json?.message || 'Siswa dikeluarkan dari kelas.');
    loadClassScheduleData();
  };

  const handleCreateSchedule = async (e) => {
    e.preventDefault();
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const res = await fetch('/admin/jadwal/tambah', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrf },
      body: JSON.stringify(newScheduleForm),
    });
    const json = await res.json().catch(() => ({}));
    if (!res.ok || !json.success) { handleNotify(json?.message || 'Gagal menambah jadwal.'); return; }
    setAddScheduleModalOpen(false);
    setNewScheduleForm({ class_id: '', subject_id: '', teacher_id: '', day_of_week: 'Senin', start_time: '07:30', end_time: '09:00' });
    handleNotify(json.message);
    loadClassScheduleData();
  };

  const handleAttachSchedulesToClass = async () => {
    if (!activeClassObj || selectedScheduleIdsForClass.length === 0) return;
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const res = await fetch(`/admin/kelas/${activeClassObj.id}/jadwal/tautkan`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrf },
      body: JSON.stringify({ schedule_ids: selectedScheduleIdsForClass }),
    });
    const json = await res.json().catch(() => ({}));
    setPickScheduleModalOpen(false);
    setSelectedScheduleIdsForClass([]);
    handleNotify(json?.message || 'Jadwal ditambahkan ke kelas.');
    loadClassScheduleData();
  };

  const handleDeleteSchedule = async (scheduleId) => {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const res = await fetch(`/admin/jadwal/${scheduleId}`, {
      method: 'DELETE',
      headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrf },
    });
    const json = await res.json().catch(() => ({}));
    handleNotify(json?.message || 'Jadwal dihapus.');
    loadClassScheduleData();
  };

  // --- Helpers & Handlers: Builder Paket Jadwal Kelas ---
  const selectedPackageObj = useMemo(
    () => (clsData.timetable_packages || []).find((p) => p.id === selectedPackageId) || (clsData.timetable_packages || [])[0] || null,
    [clsData.timetable_packages, selectedPackageId]
  );

  const applyPkgClassObj = useMemo(
    () => (clsData.classes || []).find((c) => c.id === applyPkgClassId) || null,
    [clsData.classes, applyPkgClassId]
  );

  const openPkgBuilder = () => {
    setPkgBuilderError('');
    setPkgBuilderFullscreen(false);
    setPkgBuilderEditingId(null);
    setPkgBuilderForm({
      name: '',
      semester_label: `Semester Gasal Tahun Ajaran ${clsData.academic_year || '2026/2027'}`,
      effective_date: '2026-08-17',
      notes: 'Jadwal berlaku efektif sesuai tanggal mulai. Seluruh siswa wajib hadir sebelum Jam ke-1 dimulai.',
      columns: DEFAULT_TIMETABLE_COLUMNS.map((c) => ({ ...c })),
      slots: [],
    });
    setPkgBuilderOpen(true);
  };

  const openPkgEditorForPackage = (pkg) => {
    if (!pkg) return;
    setPkgBuilderError('');
    setPkgBuilderFullscreen(false);
    setPkgBuilderEditingId(pkg.id);
    const cols = Array.isArray(pkg.columns) && pkg.columns.length > 0
      ? sortColumnsChrono(pkg.columns.map((c) => ({ ...c })))
      : DEFAULT_TIMETABLE_COLUMNS.map((c) => ({ ...c }));
    const mappedSlots = (pkg.slots || []).map((sl) => ({
      uid: `slot-${sl.id}-${Math.random().toString(36).slice(2, 5)}`,
      day_of_week: sl.day_of_week,
      start_period: Number(sl.start_period),
      end_period: Number(sl.end_period),
      subject_id: sl.subject_id ? Number(sl.subject_id) : null,
      custom_label: sl.custom_label || '',
      subject_label: sl.subject_label || sl.custom_label || 'Kegiatan',
      teacher_id: sl.teacher_id ? Number(sl.teacher_id) : null,
      teacher_name: sl.teacher_name || '',
      teacher_code: sl.teacher_code || '',
    }));
    setPkgBuilderForm({
      name: pkg.name || '',
      semester_label: pkg.semester_label || `Semester Gasal Tahun Ajaran ${clsData.academic_year || '2026/2027'}`,
      effective_date: pkg.effective_date || '2026-08-17',
      notes: pkg.notes || '',
      columns: cols,
      slots: mappedSlots,
    });
    setPkgBuilderOpen(true);
  };

  // --- Kelola Kolom Jam Pelajaran & Istirahat Kustom ---
  const openAddPeriodModal = () => {
    const sorted = sortColumnsChrono(pkgBuilderForm.columns);
    const last = sorted[sorted.length - 1];
    const pCount = getPeriodColumns(sorted).length;
    setColModal({
      mode: 'add',
      type: 'period',
      label: String(pCount + 1),
      start: last ? last.end : '07:00',
      end: last ? (() => {
        const [h, m] = String(last.end).split(':').map(Number);
        const tot = (h * 60 + m + 40) % (24 * 60);
        return `${String(Math.floor(tot / 60)).padStart(2, '0')}:${String(tot % 60).padStart(2, '0')}`;
      })() : '07:40',
    });
  };

  const openAddBreakModal = () => {
    const periods = getPeriodColumns(pkgBuilderForm.columns);
    const afterCol = periods[Math.min(3, Math.max(0, periods.length - 1))];
    const breakCount = (pkgBuilderForm.columns || []).filter((c) => c.type === 'break').length;
    const defStart = afterCol ? afterCol.end : '09:40';
    const [h, m] = String(defStart).split(':').map(Number);
    const tot = (h * 60 + m + 20) % (24 * 60);
    setColModal({
      mode: 'add',
      type: 'break',
      label: `ISTIRAHAT ${breakCount + 1}`,
      start: defStart,
      end: `${String(Math.floor(tot / 60)).padStart(2, '0')}:${String(tot % 60).padStart(2, '0')}`,
      afterPeriodId: afterCol?.id || '',
    });
  };

  const openEditColumnModal = (col) => {
    setColModal({ mode: 'edit', type: col.type, id: col.id, label: col.label, start: col.start, end: col.end });
  };

  const handleSaveColModal = (e) => {
    e.preventDefault();
    if (!colModal || !colModal.label.trim() || !colModal.start || !colModal.end) return;
    if (colModal.end <= colModal.start) {
      handleNotify('Jam selesai harus lebih besar dari jam mulai.');
      return;
    }
    setPkgBuilderForm((prev) => {
      let nextCols;
      if (colModal.mode === 'add') {
        nextCols = [
          ...prev.columns,
          {
            id: `${colModal.type === 'break' ? 'b' : 'p'}-${Date.now()}-${Math.random().toString(36).slice(2, 5)}`,
            type: colModal.type,
            label: colModal.label.trim(),
            start: colModal.start,
            end: colModal.end,
          },
        ];
      } else {
        nextCols = prev.columns.map((c) =>
          c.id === colModal.id
            ? { ...c, label: colModal.label.trim(), start: colModal.start, end: colModal.end }
            : c
        );
      }
      return { ...prev, columns: sortColumnsChrono(nextCols) };
    });
    setColModal(null);
  };

  const handleDeleteColumn = (col) => {
    const periods = getPeriodColumns(pkgBuilderForm.columns);
    if (col.type === 'period' && periods.length <= 1) {
      handleNotify('Minimal harus ada 1 kolom jam pelajaran.');
      return;
    }
    const delPeriodIdx = col.type === 'period' ? periods.findIndex((p) => p.id === col.id) + 1 : -1;
    setPkgBuilderForm((prev) => {
      const nextCols = prev.columns.filter((c) => c.id !== col.id);
      let nextSlots = prev.slots;
      if (delPeriodIdx > 0) {
        nextSlots = prev.slots
          .filter((sl) => !(sl.start_period === delPeriodIdx && sl.end_period === delPeriodIdx))
          .map((sl) => {
            if (sl.end_period < delPeriodIdx) return sl;
            if (sl.start_period > delPeriodIdx) return { ...sl, start_period: sl.start_period - 1, end_period: sl.end_period - 1 };
            return { ...sl, end_period: Math.max(sl.start_period, sl.end_period - 1) };
          });
      }
      return { ...prev, columns: sortColumnsChrono(nextCols), slots: nextSlots };
    });
  };

  // --- Pengisian Sel Mata Pelajaran Langsung di Matriks ---
  const openCellAddModal = (day, pIdx) => {
    setPkgBuilderError('');
    setCellSubjDropdownOpen(false);
    setCellShowAllTeachers(false);
    setCellModal({
      mode: 'add',
      day_of_week: day,
      start_period: pIdx,
      end_period: pIdx,
      subject_key: clsData.subjects[0] ? `subj:${clsData.subjects[0].id}` : 'custom:Temu Wali',
      custom_text: '',
      teacher_id: clsData.teachers[0]?.id ? String(clsData.teachers[0].id) : '',
      teacher_code: '',
    });
  };

  const openCellEditModal = (slot, mergedInfo = null) => {
    setPkgBuilderError('');
    setCellSubjDropdownOpen(false);
    setCellShowAllTeachers(false);
    const isRoutine = ROUTINE_ACTIVITIES.includes(slot.custom_label);
    const sp = mergedInfo ? Number(mergedInfo.start_period) : Number(slot.start_period);
    const ep = mergedInfo ? Number(mergedInfo.end_period) : Number(slot.end_period);
    const mergedUids = mergedInfo && Array.isArray(mergedInfo.mergedUids) && mergedInfo.mergedUids.length > 0
      ? mergedInfo.mergedUids
      : [slot.uid];
    setCellModal({
      mode: 'edit',
      uid: slot.uid,
      mergedUids,
      day_of_week: slot.day_of_week,
      start_period: sp,
      end_period: ep,
      subject_key: slot.subject_id
        ? `subj:${slot.subject_id}`
        : (isRoutine ? `custom:${slot.custom_label}` : 'custom:__free__'),
      custom_text: (!slot.subject_id && !isRoutine) ? (slot.custom_label || '') : '',
      teacher_id: slot.teacher_id ? String(slot.teacher_id) : '',
      teacher_code: slot.teacher_code || '',
    });
  };

  const handleSaveCellModal = (e) => {
    e.preventDefault();
    if (!cellModal) return;
    const sp = Number(cellModal.start_period);
    const ep = Number(cellModal.end_period);
    if (ep < sp) {
      handleNotify('Rentang kolom jam tidak valid.');
      return;
    }

    const editUids = cellModal.mode === 'edit'
      ? (Array.isArray(cellModal.mergedUids) && cellModal.mergedUids.length > 0 ? cellModal.mergedUids : [cellModal.uid])
      : [];

    // Check overlap on the same day (ignoring all merged slots currently being edited)
    const conflict = (pkgBuilderForm.slots || []).find(
      (s) =>
        s.day_of_week === cellModal.day_of_week &&
        !editUids.includes(s.uid) &&
        sp <= Number(s.end_period) &&
        ep >= Number(s.start_period)
    );
    if (conflict) {
      handleNotify(`Bentrok dengan "${conflict.subject_label}" di hari ${cellModal.day_of_week} (Jam ke-${conflict.start_period}–${conflict.end_period}).`);
      return;
    }

    const key = String(cellModal.subject_key || '');
    const isSubj = key.startsWith('subj:');
    const subject_id = isSubj ? Number(key.slice(5)) : null;
    const subjObj = subject_id ? clsData.subjects.find((sb) => Number(sb.id) === subject_id) : null;
    const custom_label = !isSubj
      ? (key === 'custom:__free__' ? (cellModal.custom_text || '').trim() : key.replace(/^custom:/, '').trim())
      : '';
    if (!subject_id && !custom_label) {
      handleNotify('Mata pelajaran atau nama kegiatan wajib diisi.');
      return;
    }
    const tchObj = cellModal.teacher_id ? clsData.teachers.find((t) => String(t.id) === String(cellModal.teacher_id)) : null;

    const slotPayload = {
      uid: cellModal.mode === 'edit' ? cellModal.uid : `sl-${Date.now()}-${Math.random().toString(36).slice(2, 6)}`,
      day_of_week: cellModal.day_of_week,
      start_period: sp,
      end_period: ep,
      subject_id,
      custom_label,
      subject_label: subjObj ? subjObj.name : custom_label,
      teacher_id: tchObj ? Number(tchObj.id) : null,
      teacher_name: tchObj ? tchObj.name : '',
      teacher_code: (cellModal.teacher_code || '').trim().toUpperCase(),
    };

    setPkgBuilderForm((prev) => ({
      ...prev,
      slots: cellModal.mode === 'edit'
        ? [...prev.slots.filter((s) => !editUids.includes(s.uid)), slotPayload]
        : [...prev.slots, slotPayload],
    }));
    setCellModal(null);
  };

  const handleDeleteCellSlot = () => {
    if (!cellModal || cellModal.mode !== 'edit') return;
    const editUids = Array.isArray(cellModal.mergedUids) && cellModal.mergedUids.length > 0
      ? cellModal.mergedUids
      : [cellModal.uid];
    setPkgBuilderForm((prev) => ({
      ...prev,
      slots: prev.slots.filter((s) => !editUids.includes(s.uid)),
    }));
    setCellModal(null);
  };

  const handleSaveTimetablePackage = async (e) => {
    e.preventDefault();
    setPkgBuilderError('');
    if (!pkgBuilderForm.name.trim()) {
      setPkgBuilderError('Nama / Label Paket Jadwal Kelas wajib diisi.');
      return;
    }
    if ((pkgBuilderForm.slots || []).length === 0) {
      setPkgBuilderError('Isi minimal 1 sesi pelajaran pada tabel matriks Senin–Jumat sebelum menyimpan.');
      return;
    }

    const sortedCols = sortColumnsChrono(pkgBuilderForm.columns);
    const periodCols = getPeriodColumns(sortedCols);
    const payloadSlots = (pkgBuilderForm.slots || []).map((s) => ({
      day_of_week: s.day_of_week,
      start_period: Number(s.start_period),
      end_period: Number(s.end_period),
      start_time: periodCols[Number(s.start_period) - 1]?.start || '07:00',
      end_time: periodCols[Number(s.end_period) - 1]?.end || '07:40',
      subject_id: s.subject_id || null,
      custom_label: s.custom_label || null,
      teacher_id: s.teacher_id || null,
      teacher_code: s.teacher_code || null,
    }));

    setPkgSaving(true);
    try {
      const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
      const url = pkgBuilderEditingId
        ? `/admin/jadwal/paket/${pkgBuilderEditingId}/update`
        : '/admin/jadwal/paket/tambah';
      const res = await fetch(url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrf },
        body: JSON.stringify({
          name: pkgBuilderForm.name.trim(),
          semester_label: pkgBuilderForm.semester_label.trim(),
          effective_date: pkgBuilderForm.effective_date || '2026-08-17',
          notes: pkgBuilderForm.notes || '',
          columns: sortedCols,
          slots: payloadSlots,
        }),
      });
      const json = await res.json().catch(() => ({}));
      if (!res.ok || !json.success) {
        setPkgBuilderError(json?.message || 'Gagal menyimpan paket jadwal.');
        return;
      }
      setPkgBuilderOpen(false);
      handleNotify(json.message);
      await loadClassScheduleData(json.package_id);
    } catch (err) {
      setPkgBuilderError('Terjadi kesalahan jaringan saat menyimpan paket jadwal.');
    } finally {
      setPkgSaving(false);
    }
  };

  /**
   * Auto-merge adjacent period columns (not separated by a break column)
   * when both have the exact same subject (subject_id / subject_label)
   * AND the exact same teacher (teacher_id / teacher_name / teacher_code).
   */
  const mergeAdjacentLessons = (cols, daySlots) => {
    const sorted = sortColumnsChrono(cols);
    let pCounter = 0;
    const indexed = sorted.map((c) => {
      if (c.type === 'period') {
        pCounter += 1;
        return { ...c, pIdx: pCounter };
      }
      return { ...c, pIdx: null };
    });

    const getIdentityKeys = (slot) => ({
      subjectKey: slot.subject_id
        ? `sid:${slot.subject_id}`
        : `sname:${String(slot.subject_label || slot.custom_label || '').trim().toLowerCase()}`,
      teacherKey: slot.teacher_id
        ? `tid:${slot.teacher_id}`
        : `tname:${String(slot.teacher_code || slot.teacher_name || '').trim().toLowerCase()}`,
    });

    const merged = [];
    for (const col of indexed) {
      if (col.type === 'break') {
        merged.push({ kind: 'break', col });
        continue;
      }

      const slot = daySlots.find(
        (s) => col.pIdx >= Number(s.start_period) && col.pIdx <= Number(s.end_period)
      );
      if (!slot) {
        merged.push({ kind: 'empty', col, pIdx: col.pIdx });
        continue;
      }

      const { subjectKey, teacherKey } = getIdentityKeys(slot);
      const prev = merged[merged.length - 1];
      if (
        prev &&
        prev.kind === 'lesson' &&
        prev.subjectKey === subjectKey &&
        prev.teacherKey === teacherKey
      ) {
        prev.span += 1;
        prev.end_period = Math.max(prev.end_period, col.pIdx);
        const uid = slot.uid || slot.id;
        if (!prev.mergedUids.includes(uid)) {
          prev.mergedUids.push(uid);
          prev.mergedSlots.push(slot);
        }
      } else {
        merged.push({
          kind: 'lesson',
          col,
          span: 1,
          slot,
          start_period: col.pIdx,
          end_period: col.pIdx,
          subjectKey,
          teacherKey,
          mergedUids: [slot.uid || slot.id],
          mergedSlots: [slot],
        });
      }
    }
    return merged;
  };

  // Render full row cells for any dynamic columns array (used for both Saved Matrix View & Interactive Editor)
  const renderDynamicMatrixRowCells = (cols, day, dayIdx, daySlots, interactive, fitWidth = false) => {
    const items = mergeAdjacentLessons(cols, daySlots);
    const out = [];

    for (const item of items) {
      if (item.kind === 'break') {
        if (dayIdx === 0) {
          out.push(
            <td
              key={`brk-${item.col.id}`}
              rowSpan={5}
              className={`border border-amber-300 bg-amber-50 text-amber-900 font-extrabold text-center align-middle select-none ${fitWidth ? 'px-0.5 w-[30px]' : 'px-1 min-w-[30px]'}`}
            >
              <div style={ { writingMode: 'vertical-rl', transform: 'rotate(180deg)' } } className={`mx-auto tracking-wider uppercase leading-tight py-1 ${fitWidth ? 'text-[8px]' : 'text-[9px]'}`}>
                {item.col.label} ({item.col.start}–{item.col.end})
              </div>
            </td>
          );
        }
        continue;
      }

      if (item.kind === 'lesson') {
        const slot = item.slot;
        out.push(
          <td
            key={`sl-${item.col.id}-${slot.uid || slot.id}`}
            colSpan={item.span}
            onClick={() => {
              if (interactive) {
                openCellEditModal(slot, {
                  start_period: item.start_period,
                  end_period: item.end_period,
                  mergedUids: item.mergedUids,
                });
              } else {
                setEditingSlot({
                  id: slot.id,
                  day_of_week: slot.day_of_week,
                  start_period: item.start_period,
                  end_period: item.end_period,
                  subject_key: slot.subject_id ? `subj:${slot.subject_id}` : `custom:${slot.custom_label || slot.subject_label}`,
                  teacher_id: slot.teacher_id ? String(slot.teacher_id) : '',
                  teacher_code: slot.teacher_code || '',
                });
              }
            }}
            title={`Klik untuk mengedit sesi (Jam ke-${item.start_period}${item.end_period > item.start_period ? ` s.d. ke-${item.end_period}` : ''})`}
            className={`border border-blue-200 bg-blue-50/70 hover:bg-blue-100/80 transition cursor-pointer align-middle overflow-hidden ${fitWidth ? 'p-1' : 'p-1.5 min-w-[78px]'}`}
          >
            <div className={`flex flex-col justify-between ${fitWidth ? 'min-h-[58px]' : 'min-h-[54px]'}`}>
              <p className={`font-bold text-slate-900 leading-tight text-center my-auto break-words ${fitWidth ? 'text-[9px] px-0' : 'text-[10px] px-0.5'}`}>
                {slot.subject_label}
              </p>
              {(slot.teacher_code || slot.teacher_name) && (
                <span className={`font-mono font-bold text-blue-700 text-right leading-none mt-1 truncate ${fitWidth ? 'text-[8px]' : 'text-[9px]'}`}>
                  {slot.teacher_code || slot.teacher_name}
                </span>
              )}
            </div>
          </td>
        );
        continue;
      }

      // Empty cell
      out.push(
        <td key={`emp-${day}-${item.col.id}`} className={`border border-slate-200 bg-white text-center align-middle ${fitWidth ? 'p-0.5 h-[66px]' : 'min-w-[76px] h-[62px] p-1'}`}>
          {interactive && (
            <button
              type="button"
              onClick={() => openCellAddModal(day, item.pIdx)}
              title={`Tambah sesi ${day} Jam ke-${item.pIdx}`}
              className={`w-full h-full rounded-lg border border-dashed border-slate-200 hover:border-blue-400 hover:bg-blue-50/50 text-slate-400 hover:text-blue-600 font-bold transition cursor-pointer ${fitWidth ? 'min-h-[54px] text-[9px] leading-tight' : 'min-h-[48px] text-[10px]'}`}
            >
              {fitWidth ? '+ Tambah' : '+ Tambah'}
            </button>
          )}
        </td>
      );
    }
    return out;
  };

  const handleUpdateSlotQuick = async (e) => {
    e.preventDefault();
    if (!editingSlot) return;
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const key = String(editingSlot.subject_key || '');
    const isSubj = key.startsWith('subj:');
    const res = await fetch(`/admin/jadwal/paket/slot/${editingSlot.id}/update`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrf },
      body: JSON.stringify({
        subject_id: isSubj ? Number(key.slice(5)) : null,
        custom_label: !isSubj ? key.replace(/^custom:/, '').trim() : null,
        teacher_id: editingSlot.teacher_id ? Number(editingSlot.teacher_id) : null,
        teacher_code: editingSlot.teacher_code ? String(editingSlot.teacher_code).trim().toUpperCase() : null,
      }),
    });
    const json = await res.json().catch(() => ({}));
    if (!res.ok || !json.success) { handleNotify(json?.message || 'Gagal memperbarui sesi.'); return; }
    setEditingSlot(null);
    handleNotify(json.message);
    loadClassScheduleData(selectedPackageObj?.id || null);
  };

  const handleDeleteTimetablePackage = (pkgId, pkgName) => {
    openConfirmModal({
      title: 'Hapus Paket Jadwal?',
      message: `Hapus paket jadwal "${pkgName}"? Kelas yang menggunakan paket ini akan dilepas tautannya.`,
      onConfirm: async () => {
        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const res = await fetch(`/admin/jadwal/paket/${pkgId}`, {
          method: 'DELETE',
          headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrf },
        });
        const json = await res.json().catch(() => ({}));
        handleNotify(json?.message || 'Paket jadwal dihapus.');
        loadClassScheduleData();
      },
    });
  };

  const handleApplyPackageToClass = async () => {
    if (!applyPkgClassObj || !selectedApplyPkgId) return;
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const res = await fetch(`/admin/kelas/${applyPkgClassObj.id}/jadwal/terapkan-paket`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrf },
      body: JSON.stringify({ package_id: Number(selectedApplyPkgId) }),
    });
    const json = await res.json().catch(() => ({}));
    if (!res.ok || !json.success) { handleNotify(json?.message || 'Gagal menerapkan jadwal ke kelas.'); return; }
    setApplyPkgClassId(null);
    setSelectedApplyPkgId('');
    handleNotify(json.message);
    loadClassScheduleData();
  };

  // Render cells for a segment of periods [fromP..toP] on a given day with colSpan merging
  const renderMatrixSegmentCells = (daySlots, fromP, toP) => {
    const cells = [];
    let p = fromP;
    while (p <= toP) {
      const slot = daySlots.find((s) => p >= Number(s.start_period) && p <= Number(s.end_period));
      if (slot) {
        const spanEnd = Math.min(toP, Number(slot.end_period));
        const span = spanEnd - p + 1;
        cells.push(
          <td
            key={`${slot.id}-${p}`}
            colSpan={span}
            onClick={() =>
              setEditingSlot({
                id: slot.id,
                day_of_week: slot.day_of_week,
                start_period: slot.start_period,
                end_period: slot.end_period,
                subject_key: slot.subject_id ? `subj:${slot.subject_id}` : `custom:${slot.custom_label || slot.subject_label}`,
                teacher_id: slot.teacher_id ? String(slot.teacher_id) : '',
                teacher_code: slot.teacher_code || '',
              })
            }
            title="Klik untuk edit cepat sesi ini"
            className="border border-slate-300 bg-blue-50/50 hover:bg-blue-100/70 transition cursor-pointer p-1.5 align-middle relative min-w-[68px]"
          >
            <div className="flex flex-col justify-between min-h-[54px]">
              <p className="font-bold text-slate-900 text-[10px] leading-tight text-center my-auto px-0.5">
                {slot.subject_label}
              </p>
              {(slot.teacher_code || slot.teacher_name) && (
                <span className="text-[9px] font-mono font-bold text-blue-700 text-right leading-none mt-1">
                  {slot.teacher_code || slot.teacher_name}
                </span>
              )}
            </div>
          </td>
        );
        p = spanEnd + 1;
      } else {
        cells.push(
          <td key={`empty-${p}`} className="border border-slate-200 bg-white min-w-[44px] h-[62px]" />
        );
        p += 1;
      }
    }
    return cells;
  };
  const [importAccFile, setImportAccFile] = useState(null);
  const [importAccPreview, setImportAccPreview] = useState(null);
  const [importAccLoading, setImportAccLoading] = useState(false);
  const [importAccExecuting, setImportAccExecuting] = useState(false);
  const [importAccError, setImportAccError] = useState('');
  const [isDraggingAccFile, setIsDraggingAccFile] = useState(false);

  const accountRoleLabel = accountTab === 'siswa' ? 'Siswa' : accountTab === 'guru' ? 'Guru' : 'Wali Murid';

  const handleExportAccounts = () => {
    const params = new URLSearchParams({
      role: accountTab,
      status: accountStatusFilter,
      q: accountSearch.trim(),
    });
    window.location.href = `/admin/akun/export?${params.toString()}`;
  };

  const openImportAccModal = () => {
    setImportAccFile(null);
    setImportAccPreview(null);
    setImportAccError('');
    setImportAccModalOpen(true);
  };

  const handleSelectAccImportFile = async (file) => {
    setImportAccError('');
    setImportAccPreview(null);
    if (!file) {
      setImportAccFile(null);
      return;
    }
    const ext = (file.name.split('.').pop() || '').toLowerCase();
    if (!['xlsx', 'xls', 'csv'].includes(ext)) {
      setImportAccError('Format berkas tidak didukung. Gunakan file .xlsx, .xls, atau .csv.');
      return;
    }
    if (file.size > 5 * 1024 * 1024) {
      setImportAccError('Ukuran file terlalu besar. Batas maksimal adalah 5 MB.');
      return;
    }
    setImportAccFile(file);
    setImportAccLoading(true);
    try {
      const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
      const fd = new FormData();
      fd.append('role', accountTab);
      fd.append('file', file);
      const res = await fetch('/admin/akun/import/preview', {
        method: 'POST',
        headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrf },
        body: fd,
      });
      const json = await res.json().catch(() => ({}));
      if (!res.ok || !json.success) {
        setImportAccError(json?.message || 'Gagal membaca atau memvalidasi berkas impor.');
        return;
      }
      setImportAccPreview(json);
    } catch (err) {
      setImportAccError('Terjadi kesalahan jaringan saat memproses berkas.');
    } finally {
      setImportAccLoading(false);
    }
  };

  const handleExecuteAccountImport = async () => {
    if (!importAccPreview || !Array.isArray(importAccPreview.valid_rows) || importAccPreview.valid_rows.length === 0) return;
    setImportAccExecuting(true);
    setImportAccError('');
    try {
      const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
      const res = await fetch('/admin/akun/import/execute', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrf },
        body: JSON.stringify({ role: accountTab, rows: importAccPreview.valid_rows }),
      });
      const json = await res.json().catch(() => ({}));
      if (!res.ok || !json.success) {
        setImportAccError(json?.message || 'Gagal menjalankan impor akun.');
        return;
      }
      setImportAccModalOpen(false);
      setImportAccFile(null);
      setImportAccPreview(null);
      setToastMessage(json.message);
      setTimeout(() => setToastMessage(null), 4500);
      loadAccountsData();
    } catch (err) {
      setImportAccError('Terjadi kesalahan jaringan saat mengimpor akun.');
    } finally {
      setImportAccExecuting(false);
    }
  };

  const openImportClassModal = () => {
    setImportClassFile(null);
    setImportClassPreview(null);
    setImportClassError('');
    setImportClassModalOpen(true);
  };

  const handleSelectClassImportFile = async (file) => {
    setImportClassError('');
    setImportClassPreview(null);
    if (!file) {
      setImportClassFile(null);
      return;
    }
    const ext = (file.name.split('.').pop() || '').toLowerCase();
    if (!['xlsx', 'xls', 'csv'].includes(ext)) {
      setImportClassError('Format berkas tidak didukung. Gunakan file .xlsx atau .csv.');
      return;
    }
    if (file.size > 5 * 1024 * 1024) {
      setImportClassError('Ukuran file terlalu besar. Batas maksimal adalah 5 MB.');
      return;
    }
    setImportClassFile(file);
    setImportClassLoading(true);
    try {
      const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
      const fd = new FormData();
      fd.append('file', file);
      const res = await fetch('/admin/kelas/import/preview', {
        method: 'POST',
        headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrf },
        body: fd,
      });
      const json = await res.json().catch(() => ({}));
      if (!res.ok || !json.success) {
        setImportClassError(json?.message || 'Gagal membaca atau memvalidasi berkas impor kelas.');
        return;
      }
      setImportClassPreview(json);
    } catch (err) {
      setImportClassError('Terjadi kesalahan jaringan saat memproses berkas.');
    } finally {
      setImportClassLoading(false);
    }
  };

  const handleExecuteClassImport = async () => {
    if (!importClassPreview || !Array.isArray(importClassPreview.valid_rows) || importClassPreview.valid_rows.length === 0) return;
    setImportClassExecuting(true);
    setImportClassError('');
    try {
      const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
      const res = await fetch('/admin/kelas/import/execute', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrf },
        body: JSON.stringify({ rows: importClassPreview.valid_rows }),
      });
      const json = await res.json().catch(() => ({}));
      if (!res.ok || !json.success) {
        const errDetails = Array.isArray(json?.errors) && json.errors.length > 0 ? '\n• ' + json.errors.join('\n• ') : '';
        setImportClassError((json?.message || 'Gagal menjalankan impor kelas.') + errDetails);
        return;
      }
      setImportClassModalOpen(false);
      setImportClassFile(null);
      setImportClassPreview(null);
      setToastMessage(json.message);
      setTimeout(() => setToastMessage(null), 4500);
      loadClassScheduleData();
    } catch (err) {
      setImportClassError('Terjadi kesalahan jaringan saat mengimpor kelas.');
    } finally {
      setImportClassExecuting(false);
    }
  };

  const loadAccountsData = async () => {
    setAccountsLoading(true);
    try {
      const res = await fetch('/admin/akun/data', { headers: { Accept: 'application/json' } });
      if (!res.ok) throw new Error('Gagal memuat data akun.');
      const json = await res.json();
      setAccountsData({
        siswa: Array.isArray(json.siswa) ? json.siswa : [],
        guru: Array.isArray(json.guru) ? json.guru : [],
        wali: Array.isArray(json.wali) ? json.wali : [],
        classes: Array.isArray(json.classes) ? json.classes : [],
      });
    } catch (err) {
      console.error(err);
    } finally {
      setAccountsLoading(false);
    }
  };

  useEffect(() => {
    if (activeMenu === 'akun') {
      loadAccountsData();
    }
  }, [activeMenu]);

  const [selectedAccountIds, setSelectedAccountIds] = useState([]);
  const [bulkDeletingAccounts, setBulkDeletingAccounts] = useState(false);
  const [bulkDeleteConfirmOpen, setBulkDeleteConfirmOpen] = useState(false);

  useEffect(() => {
    setSelectedAccountIds([]);
    setBulkDeleteConfirmOpen(false);
  }, [accountTab]);

  const filteredAccounts = useMemo(() => {
    const list = accountsData[accountTab] || [];
    const q = accountSearch.trim().toLowerCase();
    const filtered = list.filter((u) => {
      if (accountStatusFilter === 'active' && !u.is_active) return false;
      if (accountStatusFilter === 'inactive' && u.is_active) return false;
      if (!q) return true;
      const linkedTexts = Array.isArray(u.linked_students)
        ? u.linked_students.flatMap((st) => [st?.name, st?.class_name])
        : [];
      return [u.name, u.username, u.email, u.nisn, u.nip, u.internal_code, u.phone, u.class_name, ...linkedTexts]
        .filter(Boolean)
        .some((v) => String(v).toLowerCase().includes(q));
    });
    if (accountTab === 'siswa') {
      return [...filtered].sort((a, b) => {
        const aHasClass = Boolean(a.class_group_id);
        const bHasClass = Boolean(b.class_group_id);
        if (aHasClass !== bHasClass) return aHasClass ? -1 : 1;
        const aCls = String(a.class_name || '');
        const bCls = String(b.class_name || '');
        const clsCmp = aCls.localeCompare(bCls, 'id', { numeric: true, sensitivity: 'base' });
        if (clsCmp !== 0) return clsCmp;
        return String(a.name || '').localeCompare(String(b.name || ''), 'id', { sensitivity: 'base' });
      });
    }
    if (accountTab === 'wali') {
      const getWaliSortKey = (w) => {
        const linked = Array.isArray(w.linked_students) ? w.linked_students : [];
        if (linked.length === 0) return { tier: 2, cls: '', studentName: '', waliName: String(w.name || '') };
        const sortedLinked = [...linked].sort((x, y) => {
          const xHas = Boolean(x?.class_name && x.class_name !== 'Belum ada kelas');
          const yHas = Boolean(y?.class_name && y.class_name !== 'Belum ada kelas');
          if (xHas !== yHas) return xHas ? -1 : 1;
          return String(x?.class_name || '').localeCompare(String(y?.class_name || ''), 'id', { numeric: true, sensitivity: 'base' });
        });
        const first = sortedLinked[0];
        const hasValidClass = Boolean(first?.class_name && first.class_name !== 'Belum ada kelas');
        return {
          tier: hasValidClass ? 0 : 1,
          cls: String(first?.class_name || ''),
          studentName: String(first?.name || ''),
          waliName: String(w.name || ''),
        };
      };
      return [...filtered].sort((a, b) => {
        const ka = getWaliSortKey(a);
        const kb = getWaliSortKey(b);
        if (ka.tier !== kb.tier) return ka.tier - kb.tier;
        const clsCmp = ka.cls.localeCompare(kb.cls, 'id', { numeric: true, sensitivity: 'base' });
        if (clsCmp !== 0) return clsCmp;
        const stCmp = ka.studentName.localeCompare(kb.studentName, 'id', { sensitivity: 'base' });
        if (stCmp !== 0) return stCmp;
        return ka.waliName.localeCompare(kb.waliName, 'id', { sensitivity: 'base' });
      });
    }
    return filtered;
  }, [accountsData, accountTab, accountSearch, accountStatusFilter]);

  const allFilteredAccountsSelected = filteredAccounts.length > 0 && filteredAccounts.every((u) => selectedAccountIds.includes(u.id));
  const someFilteredAccountsSelected = selectedAccountIds.length > 0 && !allFilteredAccountsSelected;

  const toggleSelectAccount = (id) => {
    setSelectedAccountIds((prev) => prev.includes(id) ? prev.filter((x) => x !== id) : [...prev, id]);
  };

  const toggleSelectAllAccounts = () => {
    if (allFilteredAccountsSelected) {
      setSelectedAccountIds([]);
    } else {
      setSelectedAccountIds(filteredAccounts.map((u) => u.id));
    }
  };

  const handleBulkDeleteAccounts = async () => {
    if (selectedAccountIds.length === 0) return;
    setBulkDeletingAccounts(true);
    try {
      const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
      await Promise.all(
        selectedAccountIds.map((id) =>
          fetch(`/admin/akun/${id}`, {
            method: 'DELETE',
            headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrf },
          })
        )
      );
      const count = selectedAccountIds.length;
      setSelectedAccountIds([]);
      setBulkDeleteConfirmOpen(false);
      setToastMessage(`${count} akun berhasil dihapus.`);
      setTimeout(() => setToastMessage(null), 4000);
      loadAccountsData();
    } catch (err) {
      setToastMessage('Gagal menghapus beberapa akun.');
      setTimeout(() => setToastMessage(null), 4000);
    } finally {
      setBulkDeletingAccounts(false);
    }
  };

  const openAddAccountModal = () => {
    setAccountFormError('');
    setLinkSearchQuery('');
    setAccountForm({
      name: '',
      gender: 'L',
      username: '',
      email: '',
      password: '',
      nisn: '',
      class_group_id: '',
      nip: '',
      internal_code: '',
      display_title: '',
      phone: '',
      relationship: 'Wali',
      linked_student_ids: [],
      linked_parent_ids: [],
    });
    setAccountModal({ mode: 'add', role_group: accountTab });
  };

  const openEditAccountModal = (userObj) => {
    setAccountFormError('');
    setShowCurrentPwd(false);
    setLinkSearchQuery('');
    setAccountForm({
      name: userObj.name || '',
      gender: userObj.gender === 'P' ? 'P' : 'L',
      username: userObj.username || '',
      email: userObj.email || '',
      password: '',
      nisn: userObj.nisn && userObj.nisn !== '-' ? userObj.nisn : '',
      class_group_id: userObj.class_group_id ? String(userObj.class_group_id) : '',
      nip: userObj.nip && userObj.nip !== '-' ? userObj.nip : '',
      internal_code: userObj.internal_code || '',
      display_title: userObj.display_title && userObj.display_title !== 'Guru Pengampu' ? userObj.display_title : (userObj.display_title || ''),
      phone: userObj.phone && userObj.phone !== '-' ? userObj.phone : '',
      relationship: userObj.relationship || 'Wali',
      linked_student_ids: Array.isArray(userObj.linked_students) ? userObj.linked_students.map((s) => s.id) : [],
      linked_parent_ids: Array.isArray(userObj.linked_parents) ? userObj.linked_parents.map((p) => p.id) : [],
    });
    setAccountModal({ mode: 'edit', role_group: userObj.role_group, user: userObj });
  };

  const handleSaveAccount = async (e) => {
    e.preventDefault();
    setAccountFormError('');
    if (accountModal.role_group === 'siswa' && !accountForm.class_group_id) {
      setAccountFormError('Pilih kelas siswa terlebih dahulu. Jika kelas belum tersedia, buat kelas di menu Manajemen Kelas & Jurusan.');
      return;
    }
    setAccountSaving(true);
    try {
      const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
      const isAdd = accountModal.mode === 'add';
      const url = isAdd ? '/admin/akun/tambah' : `/admin/akun/${accountModal.user.id}/update`;
      const payload = {
        ...accountForm,
        role_group: accountModal.role_group,
      };
      const res = await fetch(url, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          Accept: 'application/json',
          'X-CSRF-TOKEN': csrf,
        },
        body: JSON.stringify(payload),
      });
      const json = await res.json().catch(() => ({}));
      if (!res.ok || !json.success) {
        const firstErr = json?.errors ? Object.values(json.errors).flat()[0] : null;
        setAccountFormError(firstErr || json?.message || 'Gagal menyimpan data akun.');
        return;
      }
      setAccountModal(null);
      setToastMessage(json.message || 'Akun berhasil disimpan.');
      setTimeout(() => setToastMessage(null), 3500);
      loadAccountsData();
    } catch (err) {
      setAccountFormError('Terjadi kesalahan jaringan.');
    } finally {
      setAccountSaving(false);
    }
  };

  const handleToggleAccountActive = async (userObj) => {
    try {
      const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
      const res = await fetch(`/admin/akun/${userObj.id}/toggle-active`, {
        method: 'POST',
        headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrf },
      });
      const json = await res.json().catch(() => ({}));
      if (!res.ok || !json.success) {
        setToastMessage(json?.message || 'Gagal mengubah status akun.');
        setTimeout(() => setToastMessage(null), 3500);
        return;
      }
      setToastMessage(json.message);
      setTimeout(() => setToastMessage(null), 3500);
      loadAccountsData();
    } catch (err) {
      console.error(err);
    }
  };

  const handleDeleteAccount = (userObj) => {
    openConfirmModal({
      title: 'Hapus Akun Pengguna?',
      message: `Yakin ingin menghapus akun "${userObj.name}" secara permanen? Tindakan ini tidak dapat dibatalkan.`,
      onConfirm: async () => {
        try {
          const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
          const res = await fetch(`/admin/akun/${userObj.id}`, {
            method: 'DELETE',
            headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrf },
          });
          const json = await res.json().catch(() => ({}));
          if (!res.ok || !json.success) {
            setToastMessage(json?.message || 'Gagal menghapus akun.');
            setTimeout(() => setToastMessage(null), 3500);
            return;
          }
          setToastMessage(json.message || 'Akun berhasil dihapus.');
          setTimeout(() => setToastMessage(null), 3500);
          loadAccountsData();
        } catch (err) {
          console.error(err);
        }
      },
    });
  };

  const generateTempPassword = () => {
    const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz23456789';
    let pwd = 'Mutu';
    for (let i = 0; i < 6; i++) pwd += chars[Math.floor(Math.random() * chars.length)];
    setResetPwdValue(pwd);
  };

  const handleSaveResetPassword = async (e) => {
    e.preventDefault();
    if (!resetPwdModal || resetPwdValue.trim().length < 6) return;
    setResetPwdSaving(true);
    try {
      const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
      const res = await fetch(`/admin/akun/${resetPwdModal.id}/reset-password`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          Accept: 'application/json',
          'X-CSRF-TOKEN': csrf,
        },
        body: JSON.stringify({ password: resetPwdValue.trim() }),
      });
      const json = await res.json().catch(() => ({}));
      if (!res.ok || !json.success) {
        setToastMessage(json?.message || 'Gagal mereset kata sandi.');
        setTimeout(() => setToastMessage(null), 3500);
        return;
      }
      setResetPwdModal(null);
      setResetPwdValue('');
      setToastMessage(json.message);
      setTimeout(() => setToastMessage(null), 4000);
    } finally {
      setResetPwdSaving(false);
    }
  };

  // State Manajemen Siswa
  const [studentTab, setStudentTab] = useState('daftar'); // 'daftar' | 'import-export' | 'kenaikan' | 'kelulusan'
  const [studentSearch, setStudentSearch] = useState('');
  const [filterClass, setFilterClass] = useState('Semua');
  const [filterGender, setFilterGender] = useState('Semua');
  const [filterStatus, setFilterStatus] = useState('Semua');
  const [isFilterOpen, setIsFilterOpen] = useState(false);
  const [isBulkActionOpen, setIsBulkActionOpen] = useState(false);
  const [selectedStudentIds, setSelectedStudentIds] = useState([]);
  
  // Data siswa
  const [students, setStudents] = useState(INITIAL_STUDENTS);

  // Modals state
  const [isAddModalOpen, setIsAddModalOpen] = useState(false);
  const [isDetailModalOpen, setIsDetailModalOpen] = useState(false);
  const [isEditModalOpen, setIsEditModalOpen] = useState(false);
  const [isDeleteModalOpen, setIsDeleteModalOpen] = useState(false);
  const [isImportModalOpen, setIsImportModalOpen] = useState(false);
  const [importStudentFile, setImportStudentFile] = useState(null);
  const [importStudentError, setImportStudentError] = useState(null);
  const [isImportingStudents, setIsImportingStudents] = useState(false);
  const [activeStudent, setActiveStudent] = useState(null);

  // State Mata Pelajaran & Penugasan Guru
  const [mapelData, setMapelData] = useState({
    academic_year: '2026/2027',
    summary: { active_subjects: 0, total_assignments: 0, unassigned_teachers: 0 },
    subjects: [],
    teachers: [],
    classes: [],
  });
  const [mapelLoading, setMapelLoading] = useState(false);
  const [mapelTab, setMapelTab] = useState('subjects'); // 'subjects' | 'assignments'
  const [mapelSearch, setMapelSearch] = useState('');
  const [mapelCatFilter, setMapelCatFilter] = useState('all');
  const [subjectModal, setSubjectModal] = useState(null); // { mode: 'add'|'edit', id?, code, name, category, department_code, is_active, teacher_ids: [] }
  const [subjectTeacherSearch, setSubjectTeacherSearch] = useState('');
  const [cellShowAllTeachers, setCellShowAllTeachers] = useState(false);
  const [assignmentModal, setAssignmentModal] = useState(null); // { teacher_id, subject_id, class_ids: [], semester: 'Gasal' }
  const [importMapelOpen, setImportMapelOpen] = useState(false);
  const [importMapelErrors, setImportMapelErrors] = useState([]);

  // State Pengumuman Sekolah (Role & Kelas saja — tanpa target perorangan)
  const ANN_ROLE_OPTIONS = [
    { key: 'murid', label: 'Murid', desc: 'Siswa aktif' },
    { key: 'guru', label: 'Guru', desc: 'Seluruh guru mata pelajaran' },
    { key: 'wali_kelas', label: 'Wali Kelas', desc: 'Khusus guru wali kelas terdaftar' },
    { key: 'wali_murid', label: 'Wali Murid', desc: 'Orang tua / wali siswa' },
  ];
  const ANN_ROLE_LABELS = { murid: 'Murid', guru: 'Guru', wali_kelas: 'Wali Kelas', wali_murid: 'Wali Murid' };
  const [annData, setAnnData] = useState({ summary: { published: 0, scheduled: 0, draft: 0 }, announcements: [], classes: [] });
  const [annLoading, setAnnLoading] = useState(false);
  const [annRoleFilter, setAnnRoleFilter] = useState('all');
  const [annClassFilter, setAnnClassFilter] = useState('all');
  const [annCatFilter, setAnnCatFilter] = useState('all');
  const [annSearch, setAnnSearch] = useState('');
  const [annModal, setAnnModal] = useState(null);
  const [annClassSearch, setAnnClassSearch] = useState('');
  const [annSaving, setAnnSaving] = useState(false);
  const [previewAnn, setPreviewAnn] = useState(null);
  const [attachmentViewer, setAttachmentViewer] = useState(null); // { url, name, isPdf }

  // State Tiket Bantuan Admin (Terverifikasi & Anti-Spam)
  const [tiketData, setTiketData] = useState({ summary: { pending: 0, done: 0, spam: 0 }, tickets: [] });
  const [tiketLoading, setTiketLoading] = useState(false);
  const [tiketFilter, setTiketFilter] = useState('pending'); // 'pending' | 'done' | 'spam' | 'all'
  const [selectedTiketId, setSelectedTiketId] = useState(null);
  const [tiketReplyText, setTiketReplyText] = useState('');
  const [tiketReplyStatus, setTiketReplyStatus] = useState('Selesai');

  // State Laporan & Rekap Akademik & Presensi
  const [reportTab, setReportTab] = useState('attendance');
  const [reportFilters, setReportFilters] = useState({
    academic_year: '2026/2027',
    semester: 'Gasal',
    class_id: '',
    subject_id: '',
    date_from: '',
    date_to: '',
  });
  const [reportData, setReportData] = useState({
    meta: { academic_year: '2026/2027', semester: 'Gasal', selected_class_name: '-', selected_subject_name: '-', teacher_name: 'Belum diatur', total_sessions: 0 },
    summary: { avg_attendance: 0, total_sessions_materials: 0, avg_submission_rate: 0, avg_grade: 0 },
    filters: { classes: [], subjects: [] },
    tabs: { attendance: [], teacher_activity: [], grades: [], class_participation: [], tickets: [] },
  });
  const [reportLoading, setReportLoading] = useState(false);

  // State Pengaturan Sekolah (Operasional — Tanpa Konfigurasi Server/DB)
  const [schoolSettings, setSchoolSettings] = useState({
    school_name: 'SMK Muhammadiyah 1 Sukoharjo',
    npsn: '20310435',
    address: '',
    email: '',
    phone: '',
    principal_name: '',
    principal_nip: '',
    logo_url: '/images/logo-smk-mutuharjo.png',
    academic_year: '2026/2027',
    semester: 'Gasal',
    semester_start_date: '2026-08-17',
    kkm_default: 75,
    min_attendance_percent: 75,
  });
  const [schoolAudit, setSchoolAudit] = useState({ updated_by: '-', updated_at: '-' });
  const [schoolLogoFile, setSchoolLogoFile] = useState(null);
  const [schoolLogoPreview, setSchoolLogoPreview] = useState(null);
  const [schoolSaving, setSchoolSaving] = useState(false);

  const loadSchoolSettings = async () => {
    try {
      const res = await fetch('/admin/pengaturan/data', { headers: { Accept: 'application/json' } });
      if (!res.ok) return;
      const json = await res.json();
      if (json.settings) setSchoolSettings(json.settings);
      if (json.audit) setSchoolAudit(json.audit);
    } catch (err) {
      console.error(err);
    }
  };

  useEffect(() => {
    if (activeMenu === 'pengaturan') {
      loadSchoolSettings();
    }
  }, [activeMenu]);

  const handleSaveSchoolSettings = async (e) => {
    e.preventDefault();
    setSchoolSaving(true);
    try {
      const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
      const fd = new FormData();
      Object.entries(schoolSettings).forEach(([k, v]) => {
        if (k !== 'logo_url') fd.append(k, v ?? '');
      });
      if (schoolLogoFile) fd.append('logo', schoolLogoFile);

      const res = await fetch('/admin/pengaturan/simpan', {
        method: 'POST',
        headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrf },
        body: fd,
      });
      const json = await res.json().catch(() => ({}));
      if (!res.ok || !json.success) {
        handleNotify(json?.message || 'Gagal menyimpan pengaturan sekolah.');
        return;
      }
      setSchoolLogoFile(null);
      setSchoolLogoPreview(null);
      handleNotify(json.message);
      loadSchoolSettings();
    } catch (err) {
      handleNotify('Terjadi kesalahan jaringan.');
    } finally {
      setSchoolSaving(false);
    }
  };

  const loadReports = async (overrideFilters = null) => {
    const f = overrideFilters || reportFilters;
    setReportLoading(true);
    try {
      const qs = new URLSearchParams();
      if (f.academic_year) qs.set('academic_year', f.academic_year);
      if (f.semester) qs.set('semester', f.semester);
      if (f.class_id) qs.set('class_id', f.class_id);
      if (f.subject_id) qs.set('subject_id', f.subject_id);
      if (f.date_from) qs.set('date_from', f.date_from);
      if (f.date_to) qs.set('date_to', f.date_to);
      const res = await fetch('/admin/laporan/data?' + qs.toString(), { headers: { Accept: 'application/json' } });
      if (!res.ok) throw new Error('Gagal memuat laporan.');
      const json = await res.json();
      setReportData({
        meta: json.meta || {},
        summary: json.summary || { avg_attendance: 0, total_sessions_materials: 0, avg_submission_rate: 0, avg_grade: 0 },
        filters: json.filters || { classes: [], subjects: [] },
        tabs: json.tabs || { attendance: [], teacher_activity: [], grades: [], class_participation: [], tickets: [] },
      });
    } catch (err) {
      console.error(err);
    } finally {
      setReportLoading(false);
    }
  };

  useEffect(() => {
    if (activeMenu === 'laporan') {
      loadReports();
    }
  }, [activeMenu]);

  const buildReportExportUrl = () => {
    const qs = new URLSearchParams({
      tab: reportTab,
      academic_year: reportFilters.academic_year || '2026/2027',
      semester: reportFilters.semester || 'Gasal',
    });
    if (reportFilters.class_id) qs.set('class_id', reportFilters.class_id);
    if (reportFilters.subject_id) qs.set('subject_id', reportFilters.subject_id);
    if (reportFilters.date_from) qs.set('date_from', reportFilters.date_from);
    if (reportFilters.date_to) qs.set('date_to', reportFilters.date_to);
    return '/admin/laporan/export?' + qs.toString();
  };

  const loadTickets = async () => {
    setTiketLoading(true);
    try {
      const res = await fetch('/admin/tiket/data', { headers: { Accept: 'application/json' } });
      if (!res.ok) throw new Error('Gagal memuat tiket bantuan.');
      const json = await res.json();
      setTiketData({
        summary: json.summary || { pending: 0, done: 0, spam: 0 },
        tickets: Array.isArray(json.tickets) ? json.tickets : [],
      });
    } catch (err) {
      console.error(err);
    } finally {
      setTiketLoading(false);
    }
  };

  useEffect(() => {
    if (activeMenu === 'tiket') {
      loadTickets();
    }
  }, [activeMenu]);

  const handleReplyTicket = async (e) => {
    e.preventDefault();
    if (!selectedTiketId || !tiketReplyText.trim()) return;
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const res = await fetch(`/admin/tiket/${selectedTiketId}/balas`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrf },
      body: JSON.stringify({ admin_reply: tiketReplyText.trim(), status: tiketReplyStatus }),
    });
    const json = await res.json().catch(() => ({}));
    handleNotify(json?.message || 'Balasan tersimpan.');
    setTiketReplyText('');
    loadTickets();
  };

  const handleToggleSpamTicket = async (id) => {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const res = await fetch(`/admin/tiket/${id}/spam`, {
      method: 'POST',
      headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrf },
    });
    const json = await res.json().catch(() => ({}));
    handleNotify(json?.message || 'Status spam diperbarui.');
    loadTickets();
  };

  const openAttachmentViewer = (url, name) => {
    if (!url) return;
    const isPdf = /\.pdf(\?|$)/i.test(String(name || url));
    setAttachmentViewer({ url, name: name || 'Lampiran Surat Edaran', isPdf });
  };

  const loadAnnouncements = async () => {
    setAnnLoading(true);
    try {
      const res = await fetch('/admin/pengumuman/data', { headers: { Accept: 'application/json' } });
      if (!res.ok) throw new Error('Gagal memuat pengumuman.');
      const json = await res.json();
      setAnnData({
        summary: json.summary || { published: 0, scheduled: 0, draft: 0 },
        announcements: Array.isArray(json.announcements) ? json.announcements : [],
        classes: Array.isArray(json.classes) ? json.classes : [],
      });
    } catch (err) {
      console.error(err);
    } finally {
      setAnnLoading(false);
    }
  };

  useEffect(() => {
    if (activeMenu === 'pengumuman') {
      loadAnnouncements();
    }
  }, [activeMenu]);

  const handleSaveAnnouncement = async (e) => {
    e.preventDefault();
    if (!annModal) return;
    if (!annModal.title.trim() || !annModal.content.trim()) {
      handleNotify('Judul dan isi pengumuman wajib diisi.');
      return;
    }
    if ((annModal.target_roles || []).length === 0) {
      handleNotify('Pilih minimal 1 role penerima pengumuman.');
      return;
    }
    setAnnSaving(true);
    try {
      const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
      const fd = new FormData();
      fd.append('title', annModal.title.trim());
      fd.append('category', annModal.category);
      fd.append('content', annModal.content.trim());
      fd.append('target_roles', JSON.stringify(annModal.target_roles));
      fd.append('target_class_ids', annModal.class_scope === 'specific' ? JSON.stringify(annModal.target_class_ids || []) : 'null');
      fd.append('is_pinned', annModal.is_pinned ? '1' : '0');
      fd.append('status', annModal.status);
      if (annModal.status === 'scheduled' && annModal.published_at) fd.append('published_at', annModal.published_at);
      if (annModal.expires_at) fd.append('expires_at', annModal.expires_at);
      if (annModal.attachment_file) fd.append('attachment', annModal.attachment_file);

      const url = annModal.mode === 'edit' ? `/admin/pengumuman/${annModal.id}/update` : '/admin/pengumuman/tambah';
      const res = await fetch(url, {
        method: 'POST',
        headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrf },
        body: fd,
      });
      const json = await res.json().catch(() => ({}));
      if (!res.ok || !json.success) {
        handleNotify(json?.message || 'Gagal menyimpan pengumuman.');
        return;
      }
      setAnnModal(null);
      handleNotify(json.message);
      loadAnnouncements();
    } catch (err) {
      handleNotify('Terjadi kesalahan jaringan.');
    } finally {
      setAnnSaving(false);
    }
  };

  const handleTogglePinAnnouncement = async (id) => {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const res = await fetch(`/admin/pengumuman/${id}/toggle-pin`, {
      method: 'POST',
      headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrf },
    });
    const json = await res.json().catch(() => ({}));
    handleNotify(json?.message || 'Status sematan diperbarui.');
    loadAnnouncements();
  };

  const handleDeleteAnnouncement = (id, title) => {
    openConfirmModal({
      title: 'Hapus Pengumuman?',
      message: `Hapus pengumuman "${title}"? Pengumuman ini akan dihapus dari seluruh portal pengguna.`,
      onConfirm: async () => {
        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const res = await fetch(`/admin/pengumuman/${id}`, {
          method: 'DELETE',
          headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrf },
        });
        const json = await res.json().catch(() => ({}));
        handleNotify(json?.message || 'Pengumuman dihapus.');
        loadAnnouncements();
      },
    });
  };

  const loadMapelData = async () => {
    setMapelLoading(true);
    try {
      const res = await fetch('/admin/mapel/data', { headers: { Accept: 'application/json' } });
      if (!res.ok) throw new Error('Gagal memuat data mata pelajaran.');
      const json = await res.json();
      setMapelData({
        academic_year: json.academic_year || '2026/2027',
        summary: json.summary || { active_subjects: 0, total_assignments: 0, unassigned_teachers: 0 },
        subjects: Array.isArray(json.subjects) ? json.subjects : [],
        teachers: Array.isArray(json.teachers) ? json.teachers : [],
        classes: Array.isArray(json.classes) ? json.classes : [],
      });
    } catch (err) {
      console.error(err);
    } finally {
      setMapelLoading(false);
    }
  };

  useEffect(() => {
    if (activeMenu === 'mapel') {
      loadMapelData();
    }
  }, [activeMenu]);

  const handleSaveSubject = async (e) => {
    e.preventDefault();
    if (!subjectModal) return;
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const url = subjectModal.mode === 'edit' ? `/admin/mapel/${subjectModal.id}/update` : '/admin/mapel/tambah';
    const res = await fetch(url, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrf },
      body: JSON.stringify(subjectModal),
    });
    const json = await res.json().catch(() => ({}));
    if (!res.ok || !json.success) { handleNotify(json?.message || 'Gagal menyimpan mata pelajaran.'); return; }
    setSubjectModal(null);
    handleNotify(json.message);
    loadMapelData();
    loadClassScheduleData();
  };

  const handleToggleSubject = async (subjectId) => {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const res = await fetch(`/admin/mapel/${subjectId}/toggle`, {
      method: 'POST',
      headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrf },
    });
    const json = await res.json().catch(() => ({}));
    handleNotify(json?.message || 'Status mapel diperbarui.');
    loadMapelData();
  };

  const handleDeleteSubject = (subjectId, subjectName) => {
    openConfirmModal({
      title: 'Hapus Mata Pelajaran?',
      message: `Hapus mata pelajaran "${subjectName}"? Penugasan guru terkait juga akan dihapus.`,
      onConfirm: async () => {
        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const res = await fetch(`/admin/mapel/${subjectId}`, {
          method: 'DELETE',
          headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrf },
        });
        const json = await res.json().catch(() => ({}));
        handleNotify(json?.message || 'Mata pelajaran dihapus.');
        loadMapelData();
      },
    });
  };

  const handleSaveAssignment = async (e) => {
    e.preventDefault();
    if (!assignmentModal || !assignmentModal.teacher_id || !assignmentModal.subject_id || (assignmentModal.class_ids || []).length === 0) {
      handleNotify('Pilih guru, mata pelajaran, dan minimal 1 kelas.');
      return;
    }
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const res = await fetch('/admin/penugasan/tambah', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrf },
      body: JSON.stringify({
        teacher_id: Number(assignmentModal.teacher_id),
        subject_id: Number(assignmentModal.subject_id),
        class_ids: assignmentModal.class_ids.map(Number),
        semester: assignmentModal.semester || 'Gasal',
        academic_year: mapelData.academic_year || '2026/2027',
      }),
    });
    const json = await res.json().catch(() => ({}));
    if (!res.ok || !json.success) { handleNotify(json?.message || 'Gagal menyimpan penugasan.'); return; }
    setAssignmentModal(null);
    handleNotify(json.message);
    loadMapelData();
  };

  const handleDeleteAssignment = async (assignmentId) => {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const res = await fetch(`/admin/penugasan/${assignmentId}`, {
      method: 'DELETE',
      headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrf },
    });
    const json = await res.json().catch(() => ({}));
    handleNotify(json?.message || 'Penugasan dihapus.');
    loadMapelData();
  };

  const handleImportMapelFile = async (file) => {
    if (!file) return;
    setImportMapelErrors([]);
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const fd = new FormData();
    fd.append('file', file);
    const res = await fetch('/admin/mapel/import', {
      method: 'POST',
      headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrf },
      body: fd,
    });
    const json = await res.json().catch(() => ({}));
    if (!res.ok || !json.success) {
      if (Array.isArray(json?.errors) && json.errors.length > 0) {
        setImportMapelErrors(json.errors);
      } else {
        setImportMapelErrors([json?.message || 'Gagal mengimpor mata pelajaran.']);
      }
      handleNotify(json?.message || 'Gagal mengimpor mata pelajaran.');
      return;
    }
    setImportMapelOpen(false);
    setImportMapelErrors([]);
    handleNotify(json.message);
    loadMapelData();
  };

  // Kunci scroll halaman belakang setiap kali ada modal yang terbuka
  const hasAnyModalOpen = Boolean(
    accountModal ||
    resetPwdModal ||
    importAccModalOpen ||
    (!detailClassSlug && activeClassId) ||
    addClassModalOpen ||
    addStudentToClassOpen ||
    pickScheduleModalOpen ||
    pkgBuilderOpen ||
    colModal ||
    cellModal ||
    editingSlot ||
    applyPkgClassId ||
    moveStudentsModal ||
    editClassModalOpen ||
    homeroomModalOpen ||
    schedImportOpen ||
    addScheduleModalOpen ||
    isAddModalOpen ||
    isDetailModalOpen ||
    isEditModalOpen ||
    isDeleteModalOpen ||
    isImportModalOpen ||
    subjectModal ||
    assignmentModal ||
    importMapelOpen ||
    annModal ||
    previewAnn ||
    attachmentViewer
  );

  useEffect(() => {
    if (hasAnyModalOpen) {
      document.documentElement.style.overflow = 'hidden';
      document.body.style.overflow = 'hidden';
    } else {
      document.documentElement.style.overflow = '';
      document.body.style.overflow = '';
    }
    return () => {
      document.documentElement.style.overflow = '';
      document.body.style.overflow = '';
    };
  }, [hasAnyModalOpen]);

  const handleImportStudentFileSelect = (file) => {
    setImportStudentError(null);
    if (!file) return;
    const ext = (file.name.split('.').pop() || '').toLowerCase();
    if (!['xlsx', 'xls', 'csv'].includes(ext)) {
      setImportStudentError('Format file tidak didukung. Gunakan file .xlsx, .xls, atau .csv.');
      return;
    }
    if (file.size > 2 * 1024 * 1024) {
      setImportStudentError('Ukuran file terlalu besar. Batas maksimal ukuran file adalah 2 MB.');
      return;
    }
    setImportStudentFile(file);
  };

  const handleImportStudentsSubmit = async (e) => {
    e.preventDefault();
    if (!importStudentFile) {
      setImportStudentError('Silakan pilih file Excel atau CSV terlebih dahulu.');
      return;
    }
    setIsImportingStudents(true);
    setImportStudentError(null);

    try {
      const fd = new FormData();
      fd.append('file', importStudentFile);
      const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
      const res = await fetch('/admin/siswa/import', {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': csrfToken,
          'Accept': 'application/json'
        },
        body: fd
      });
      const json = await res.json();
      if (!res.ok || !json.success) {
        setImportStudentError(json?.message || 'Gagal mengimpor file. Periksa kembali format header kolom Anda.');
        setIsImportingStudents(false);
        return;
      }

      if (Array.isArray(json.students) && json.students.length > 0) {
        setStudents(prev => {
          const startNo = prev.length;
          const mapped = json.students.map((st, idx) => ({
            id: Date.now() + idx,
            no: startNo + idx + 1,
            nis: st.nis,
            nisn: st.nisn,
            name: st.name,
            className: st.className,
            gender: st.gender,
            status: st.status || 'Aktif',
            avatarColor: st.gender === 'Perempuan' ? 'bg-pink-100 text-pink-700' : 'bg-blue-100 text-blue-700'
          }));
          return [...prev, ...mapped];
        });
      }
      setIsImportModalOpen(false);
      setImportStudentFile(null);
      showToast(json.message || 'Data siswa berhasil diimpor!');
    } catch (err) {
      setImportStudentError('Terjadi kesalahan koneksi saat mengimpor data.');
    } finally {
      setIsImportingStudents(false);
    }
  };

  // Form state
  const [formData, setFormData] = useState({
    name: '',
    nis: '',
    nisn: '',
    className: 'XI PPLG 1',
    gender: 'Laki-laki',
    status: 'Aktif'
  });

  const dropdownRef = useRef(null);
  const filterRef = useRef(null);
  const bulkActionRef = useRef(null);
  const notifRef = useRef(null);
  const [mobileSidebarOpen, setMobileSidebarOpen] = useState(false);
  const [notifOpen, setNotifOpen] = useState(false);
  const [notifState, setNotifState] = useState({ unread_count: 0, items: [] });

  useEffect(() => {
    if (window.SmkNotifications && typeof window.SmkNotifications.subscribe === 'function') {
      return window.SmkNotifications.subscribe((next) => {
        setNotifState({ unread_count: next.unread_count || 0, items: Array.isArray(next.items) ? next.items : [] });
      });
    }
  }, []);

  // Close dropdown on click outside
  useEffect(() => {
    function handleClickOutside(event) {
      if (dropdownRef.current && !dropdownRef.current.contains(event.target)) {
        setUserDropdownOpen(false);
      }
      if (filterRef.current && !filterRef.current.contains(event.target)) {
        setIsFilterOpen(false);
      }
      if (bulkActionRef.current && !bulkActionRef.current.contains(event.target)) {
        setIsBulkActionOpen(false);
      }
      if (notifRef.current && !notifRef.current.contains(event.target)) {
        setNotifOpen(false);
      }
    }
    document.addEventListener("mousedown", handleClickOutside);
    return () => document.removeEventListener("mousedown", handleClickOutside);
  }, []);

  const showToast = (msg) => {
    setToastMessage(msg);
    setTimeout(() => setToastMessage(null), 3000);
  };

  // Navigasi switch menu dengan sinkronisasi URL (?menu=...), localStorage, scroll & ScrollTrigger
  const handleSwitchMenu = (menuKey, message) => {
    setActiveMenu(menuKey);
    setMobileSidebarOpen(false);
    if (menuKey !== 'kelas') setDetailClassSlug(null);
    if (menuKey === 'kelas') setDetailClassSlug(null);
    try {
      window.localStorage.setItem('smk_admin_active_menu', menuKey);
      const url = new URL('/admin/dashboard', window.location.origin);
      if (menuKey !== 'dashboard') {
        url.searchParams.set('menu', menuKey);
      }
      window.history.replaceState({}, '', url.pathname + url.search);
    } catch (e) {}
    if (message) showToast(message);
    if (window.__GLOBAL_LENIS__) {
      window.__GLOBAL_LENIS__.scrollTo(0, { immediate: true });
    } else {
      window.scrollTo({ top: 0, behavior: 'instant' });
    }
    setTimeout(() => {
      if (typeof window.ScrollTrigger !== 'undefined') {
        window.ScrollTrigger.refresh();
      }
    }, 60);
  };

  // Switch Sub-Tab Siswa
  const handleSwitchStudentTab = (tabKey) => {
    setStudentTab(tabKey);
    setTimeout(() => {
      if (typeof window.ScrollTrigger !== 'undefined') {
        window.ScrollTrigger.refresh();
      }
    }, 60);
  };

  // Filter Siswa Real-time
  const filteredStudents = useMemo(() => {
    return students.filter(s => {
      const q = studentSearch.toLowerCase();
      const matchSearch = s.name.toLowerCase().includes(q) || s.nis.includes(q) || s.nisn.includes(q) || s.className.toLowerCase().includes(q);
      const matchClass = filterClass === 'Semua' || s.className === filterClass;
      const matchGender = filterGender === 'Semua' || s.gender === filterGender;
      const matchStatus = filterStatus === 'Semua' || s.status === filterStatus;
      return matchSearch && matchClass && matchGender && matchStatus;
    });
  }, [students, studentSearch, filterClass, filterGender, filterStatus]);

  // Checkbox Selection
  const isAllSelected = filteredStudents.length > 0 && selectedStudentIds.length === filteredStudents.length;

  const handleSelectAll = (e) => {
    if (e.target.checked) {
      setSelectedStudentIds(filteredStudents.map(s => s.id));
    } else {
      setSelectedStudentIds([]);
    }
  };

  const handleToggleSelect = (id) => {
    setSelectedStudentIds(prev =>
      prev.includes(id) ? prev.filter(x => x !== id) : [...prev, id]
    );
  };

  // CRUD Handlers
  const handleOpenAdd = () => {
    setFormData({
      name: '',
      nis: '2526' + String(Math.floor(1000 + Math.random() * 9000)),
      nisn: '0123' + String(Math.floor(100000 + Math.random() * 900000)),
      className: 'XI PPLG 1',
      gender: 'Laki-laki',
      status: 'Aktif'
    });
    setIsAddModalOpen(true);
  };

  const handleSaveAdd = (e) => {
    e.preventDefault();
    if (!formData.name.trim()) {
      alert('Nama siswa wajib diisi');
      return;
    }
    const newStudent = {
      id: Date.now(),
      no: students.length + 1,
      nis: formData.nis,
      nisn: formData.nisn,
      name: formData.name,
      className: formData.className,
      gender: formData.gender,
      status: formData.status,
      avatarColor: formData.gender === 'Perempuan' ? 'bg-pink-100 text-pink-700' : 'bg-blue-100 text-blue-700'
    };
    setStudents(prev => [...prev, newStudent]);
    setIsAddModalOpen(false);
    showToast(`Siswa "${newStudent.name}" berhasil ditambahkan!`);
  };

  const handleOpenDetail = (student) => {
    setActiveStudent(student);
    setIsDetailModalOpen(true);
  };

  const handleOpenEdit = (student) => {
    setActiveStudent(student);
    setFormData({
      name: student.name,
      nis: student.nis,
      nisn: student.nisn,
      className: student.className,
      gender: student.gender,
      status: student.status
    });
    setIsEditModalOpen(true);
  };

  const handleSaveEdit = (e) => {
    e.preventDefault();
    if (!activeStudent) return;
    setStudents(prev => prev.map(s => s.id === activeStudent.id ? { ...s, ...formData } : s));
    setIsEditModalOpen(false);
    showToast(`Data siswa "${formData.name}" berhasil diperbarui!`);
  };

  const handleOpenDelete = (student) => {
    setActiveStudent(student);
    setIsDeleteModalOpen(true);
  };

  const handleConfirmDelete = () => {
    if (!activeStudent) return;
    setStudents(prev => prev.filter(s => s.id !== activeStudent.id));
    setSelectedStudentIds(prev => prev.filter(id => id !== activeStudent.id));
    setIsDeleteModalOpen(false);
    showToast(`Data siswa "${activeStudent.name}" berhasil dihapus.`);
  };

  // Bulk Actions
  const handleBulkAction = (actionType) => {
    setIsBulkActionOpen(false);
    if (selectedStudentIds.length === 0) {
      alert('Silakan centang minimal satu siswa terlebih dahulu.');
      return;
    }
    if (actionType === 'delete') {
      if (confirm(`Yakin ingin menghapus ${selectedStudentIds.length} data siswa terpilih?`)) {
        setStudents(prev => prev.filter(s => !selectedStudentIds.includes(s.id)));
        setSelectedStudentIds([]);
        showToast('Data siswa terpilih berhasil dihapus.');
      }
    } else if (actionType === 'activate') {
      setStudents(prev => prev.map(s => selectedStudentIds.includes(s.id) ? { ...s, status: 'Aktif' } : s));
      showToast(`${selectedStudentIds.length} siswa berhasil diaktifkan.`);
    } else if (actionType === 'deactivate') {
      setStudents(prev => prev.map(s => selectedStudentIds.includes(s.id) ? { ...s, status: 'Nonaktif' } : s));
      showToast(`${selectedStudentIds.length} siswa dinonaktifkan.`);
    } else if (actionType === 'move') {
      const targetClass = prompt('Pindahkan ke kelas mana? (contoh: XI PPLG 2):', 'XI PPLG 2');
      if (targetClass) {
        setStudents(prev => prev.map(s => selectedStudentIds.includes(s.id) ? { ...s, className: targetClass } : s));
        showToast(`${selectedStudentIds.length} siswa dipindahkan ke kelas ${targetClass}.`);
      }
    }
  };

  // Format tanggal otomatis Indonesia
  const todayFormatted = new Intl.DateTimeFormat('id-ID', {
    weekday: 'long',
    day: 'numeric',
    month: 'long',
    year: 'numeric'
  }).format(new Date());

  const dbAdminStats = window.__DB_ADMIN_STATS__ || {
    totals: { siswa: 0, guru: 0, wali: 0, kelas: 0 },
    charts: {
      '7 Hari Terakhir': { labels: ['-'], siswa: [0], guru: [0], wali: [0] },
      '30 Hari Terakhir': { labels: ['-'], siswa: [0], guru: [0], wali: [0] },
      'Semester Ini': { labels: ['-'], siswa: [0], guru: [0], wali: [0] },
    }
  };
  const adminTotals = dbAdminStats.totals || { siswa: 0, guru: 0, wali: 0, kelas: 0 };
  const chartDatasets = dbAdminStats.charts || {};
  const currentDataset = chartDatasets[filterPeriod] || chartDatasets['30 Hari Terakhir'] || { labels: ['-'], siswa: [0], guru: [0], wali: [0] };

  // SVG Chart Calculation (Skala Dinamis Sesuai Data Asli Database)
  const chartWidth = 500;
  const chartHeight = 200;
  const paddingLeft = 36;
  const paddingRight = 20;
  const paddingTop = 20;
  const paddingBottom = 30;

  const rawMaxVal = Math.max(
    ...(currentDataset.siswa || [0]),
    ...(currentDataset.guru || [0]),
    ...(currentDataset.wali || [0]),
    0
  );
  const maxVal = Math.max(4, Math.ceil(rawMaxVal / 4) * 4);
  const minVal = 0;
  const yStep = Math.max(1, Math.round(maxVal / 4));
  const yTicks = [0, yStep, yStep * 2, yStep * 3, maxVal];

  const getX = (index, total) => {
    const usableWidth = chartWidth - paddingLeft - paddingRight;
    if (total <= 1) return paddingLeft + usableWidth / 2;
    return paddingLeft + (index / (total - 1)) * usableWidth;
  };

  const getY = (val) => {
    const usableHeight = chartHeight - paddingTop - paddingBottom;
    const ratio = (val - minVal) / (maxVal - minVal);
    return chartHeight - paddingBottom - ratio * usableHeight;
  };

  const siswaPoints = (currentDataset.siswa || []).map((v, i) => `${getX(i, currentDataset.siswa.length)},${getY(v)}`).join(' ');
  const guruPoints = (currentDataset.guru || []).map((v, i) => `${getX(i, currentDataset.guru.length)},${getY(v)}`).join(' ');
  const waliPoints = (currentDataset.wali || []).map((v, i) => `${getX(i, currentDataset.wali.length)},${getY(v)}`).join(' ');

  return (
    <div className="min-h-screen bg-slate-50 p-4 sm:p-6 md:p-8 font-sans flex flex-col justify-between selection:bg-blue-600 selection:text-white">

      {/* Toast Notification */}
      {toastMessage && (
        <div className="fixed bottom-6 right-6 z-[100] bg-slate-900/95 text-white text-xs font-semibold px-4 py-3 rounded-2xl shadow-2xl flex items-center gap-2.5 border border-slate-700 animate-in fade-in slide-in-from-bottom-4 duration-200">
          <div className="w-5 h-5 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center">
            <Icons.Check className="w-3.5 h-3.5 text-emerald-400" />
          </div>
          <span>{toastMessage}</span>
        </div>
      )}

      {/* Main Container Layout: Sidebar Fixed di Desktop (>= 1024px) & Drawer Kiri di Mobile */}
      <div className="w-full flex flex-col lg:flex-row gap-4 lg:gap-6 items-start flex-1">

        {/* Mobile Top Bar dengan Tombol Garis Tiga (Hamburger) */}
        <div className="lg:hidden sticky top-2 z-30 w-full flex items-center justify-between bg-white/95 backdrop-blur-md border border-slate-200/80 rounded-2xl px-3.5 py-2.5 shadow-sm print:hidden">
          <div className="flex items-center gap-2.5">
            <button
              type="button"
              onClick={() => setMobileSidebarOpen(true)}
              aria-label="Buka Menu"
              className="w-10 h-10 rounded-xl bg-slate-50 hover:bg-blue-50 border border-slate-200 hover:border-blue-200 text-slate-700 hover:text-blue-600 flex items-center justify-center transition-colors cursor-pointer shrink-0"
            >
              <svg className="w-5 h-5" fill="none" stroke="currentColor" strokeWidth="2.2" viewBox="0 0 24 24">
                <path strokeLinecap="round" strokeLinejoin="round" d="M4 6h16M4 12h16M4 18h16" />
              </svg>
            </button>
            <img
              src="/images/logo-smk-mutuharjo.png"
              alt="Logo SMK Mutuharjo"
              className="w-8 h-8 object-contain"
              onError={(e) => { e.target.style.display = 'none'; }}
            />
            <div className="flex flex-col leading-tight">
              <span className="text-xs font-extrabold text-slate-900 uppercase tracking-tight">SMK MUTUHARJO</span>
              <span className="text-[10px] font-semibold text-blue-600">Portal Admin Sekolah</span>
            </div>
          </div>
          <a
            href={routes.adminProfile || '/admin/profile'}
            className="w-8 h-8 rounded-full bg-blue-100 text-blue-700 font-bold text-[11px] flex items-center justify-center shrink-0"
            title="Profil Saya"
          >
            AS
          </a>
        </div>

        {/* Backdrop Gelap saat Drawer Mobile Terbuka */}
        {mobileSidebarOpen && (
          <div
            className="lg:hidden fixed inset-0 z-40 bg-slate-900/45 backdrop-blur-[1px] transition-opacity"
            onClick={() => setMobileSidebarOpen(false)}
            aria-hidden="true"
          />
        )}

        {/* ========================================================= */}
        {/* 1. SIDEBAR KIRI ADMIN (Fixed Desktop / Slide Drawer Mobile) */}
        {/* ========================================================= */}
        <aside className={`smk-thin-scroll fixed inset-y-0 left-0 z-50 w-[280px] max-w-[85vw] rounded-r-3xl shadow-2xl border-r border-slate-200 transition-transform duration-300 ease-out ${mobileSidebarOpen ? 'translate-x-0' : '-translate-x-full'} lg:translate-x-0 lg:transition-none lg:w-64 lg:rounded-3xl lg:border lg:shadow-xs lg:fixed lg:top-6 lg:left-6 lg:bottom-6 lg:z-30 shrink-0 bg-white p-5 flex flex-col justify-between overflow-y-auto print:hidden`}>
          
          {/* Bagian Atas: Logo + Tombol + Navigasi */}
          <div className="flex flex-col">
            
            {/* Logo Resmi SMK Mutuharjo + Tombol Tutup Mobile */}
            <div className="flex items-center justify-between gap-2 px-1 pt-1 pb-2">
              <div className="flex items-center gap-3">
                <img
                  src="/images/logo-smk-mutuharjo.png"
                  alt="Logo SMK Mutuharjo"
                  className="w-10 h-10 object-contain drop-shadow-xs"
                  onError={(e) => {
                    e.target.style.display = 'none';
                    if (e.target.nextElementSibling) e.target.nextElementSibling.style.display = 'flex';
                  }}
                />
                <div className="w-10 h-10 rounded-2xl bg-blue-600 items-center justify-center text-white hidden shadow-md shadow-blue-500/25">
                  <Icons.Users className="w-5 h-5" />
                </div>
                <div className="flex flex-col">
                  <span className="text-sm font-extrabold text-slate-900 tracking-tight leading-none uppercase">SMK MUTUHARJO</span>
                  <span className="text-[11px] font-medium text-blue-600 mt-1">E-Learning</span>
                </div>
              </div>
              <button
                type="button"
                onClick={() => setMobileSidebarOpen(false)}
                aria-label="Tutup Menu"
                className="lg:hidden w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-500 hover:text-slate-700 flex items-center justify-center transition-colors cursor-pointer shrink-0"
              >
                <svg className="w-4 h-4" fill="none" stroke="currentColor" strokeWidth="2.2" viewBox="0 0 24 24">
                  <path strokeLinecap="round" strokeLinejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
              </button>
            </div>

            {/* Tombol "Profil Saya" -> mengarah ke '/admin/profile' */}
            <a
              href={routes.adminProfile || '/admin/profile'}
              className="w-full mt-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl py-2.5 px-4 flex items-center justify-center gap-2 text-xs font-semibold shadow-sm shadow-blue-500/20 transition-all cursor-pointer"
            >
              <svg className="w-3.5 h-3.5" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                <path strokeLinecap="round" strokeLinejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
              </svg>
              <span>Profil Saya</span>
            </a>

            {/* Navigasi Menu */}
            <div className="flex flex-col gap-1 mt-4">
              <span className="text-[11px] font-bold uppercase tracking-wider text-slate-400 px-3 mb-1">
                MENU UTAMA
              </span>
              
              <nav className="flex flex-col gap-1 text-xs font-medium">
                {/* 1. Dashboard */}
                <button
                  type="button"
                  onClick={() => handleSwitchMenu('dashboard')}
                  className={`w-full text-left rounded-xl px-3.5 py-2.5 flex items-center gap-2.5 transition-all cursor-pointer ${
                    activeMenu === 'dashboard'
                      ? 'bg-blue-50 text-blue-600 font-semibold border-l-4 border-blue-600 shadow-2xs'
                      : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'
                  }`}
                >
                  <Icons.Home className={`w-4 h-4 ${activeMenu === 'dashboard' ? 'text-blue-600' : 'text-slate-400'}`} />
                  <span>Dashboard</span>
                </button>

                {/* 2. Manajemen Akun (Siswa, Guru, Wali Murid) */}
                <button
                  type="button"
                  onClick={() => handleSwitchMenu('akun', 'Membuka Manajemen Akun...')}
                  className={`w-full text-left rounded-xl px-3.5 py-2.5 flex items-center gap-2.5 transition-all cursor-pointer ${
                    activeMenu === 'akun'
                      ? 'bg-blue-50 text-blue-600 font-semibold border-l-4 border-blue-600 shadow-2xs'
                      : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'
                  }`}
                >
                  <Icons.Users className={`w-4 h-4 ${activeMenu === 'akun' ? 'text-blue-600' : 'text-slate-400'}`} />
                  <span>Manajemen Akun</span>
                </button>

                {/* 3. Manajemen Kelas & Jurusan */}
                <button
                  type="button"
                  onClick={() => handleSwitchMenu('kelas', 'Membuka Manajemen Kelas & Jurusan...')}
                  className={`w-full text-left rounded-xl px-2.5 py-2.5 flex items-center gap-2 border-l-4 transition-all cursor-pointer ${
                    activeMenu === 'kelas'
                      ? 'bg-blue-50 text-blue-600 font-semibold border-blue-600 shadow-2xs'
                      : 'text-slate-600 border-transparent hover:bg-slate-50 hover:text-slate-900'
                  }`}
                >
                  <Icons.Grid className={`w-4 h-4 shrink-0 ${activeMenu === 'kelas' ? 'text-blue-600' : 'text-slate-400'}`} />
                  <span className="whitespace-nowrap text-[12px]">Manajemen Kelas &amp; Jurusan</span>
                </button>

                {/* 4. Mata Pelajaran & Penugasan */}
                <button
                  type="button"
                  onClick={() => handleSwitchMenu('mapel', 'Membuka Mata Pelajaran...')}
                  className={`w-full text-left rounded-xl px-3.5 py-2.5 flex items-center gap-2.5 transition-all cursor-pointer ${
                    activeMenu === 'mapel'
                      ? 'bg-blue-50 text-blue-600 font-semibold border-l-4 border-blue-600 shadow-2xs'
                      : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'
                  }`}
                >
                  <Icons.BookOpen className={`w-4 h-4 ${activeMenu === 'mapel' ? 'text-blue-600' : 'text-slate-400'}`} />
                  <span>Mata Pelajaran</span>
                </button>

                {/* 5. Jadwal Pelajaran */}
                <button
                  type="button"
                  onClick={() => handleSwitchMenu('jadwal', 'Membuka Jadwal Pelajaran...')}
                  className={`w-full text-left rounded-xl px-3.5 py-2.5 flex items-center gap-2.5 transition-all cursor-pointer ${
                    activeMenu === 'jadwal'
                      ? 'bg-blue-50 text-blue-600 font-semibold border-l-4 border-blue-600 shadow-2xs'
                      : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'
                  }`}
                >
                  <svg className={`w-4 h-4 ${activeMenu === 'jadwal' ? 'text-blue-600' : 'text-slate-400'}`} fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                    <path strokeLinecap="round" strokeLinejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                  </svg>
                  <span>Jadwal Pelajaran</span>
                </button>

                {/* 6. Pengumuman Sekolah */}
                <button
                  type="button"
                  onClick={() => handleSwitchMenu('pengumuman', 'Membuka Pengumuman Sekolah...')}
                  className={`w-full text-left rounded-xl px-3.5 py-2.5 flex items-center gap-2.5 transition-all cursor-pointer ${
                    activeMenu === 'pengumuman'
                      ? 'bg-blue-50 text-blue-600 font-semibold border-l-4 border-blue-600 shadow-2xs'
                      : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'
                  }`}
                >
                  <svg className={`w-4 h-4 ${activeMenu === 'pengumuman' ? 'text-blue-600' : 'text-slate-400'}`} fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                    <path strokeLinecap="round" strokeLinejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                  </svg>
                  <span>Pengumuman Sekolah</span>
                </button>

                {/* 7. Tiket Bantuan */}
                <button
                  type="button"
                  onClick={() => handleSwitchMenu('tiket', 'Membuka Tiket Bantuan...')}
                  className={`w-full text-left rounded-xl px-3.5 py-2.5 flex items-center gap-2.5 transition-all cursor-pointer ${
                    activeMenu === 'tiket'
                      ? 'bg-blue-50 text-blue-600 font-semibold border-l-4 border-blue-600 shadow-2xs'
                      : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'
                  }`}
                >
                  <svg className={`w-4 h-4 ${activeMenu === 'tiket' ? 'text-blue-600' : 'text-slate-400'}`} fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                    <path strokeLinecap="round" strokeLinejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                  </svg>
                  <span>Tiket Bantuan</span>
                </button>

                {/* 8. Laporan & Rekap */}
                <button
                  type="button"
                  onClick={() => handleSwitchMenu('laporan', 'Membuka Laporan & Rekap...')}
                  className={`w-full text-left rounded-xl px-3.5 py-2.5 flex items-center gap-2.5 transition-all cursor-pointer ${
                    activeMenu === 'laporan'
                      ? 'bg-blue-50 text-blue-600 font-semibold border-l-4 border-blue-600 shadow-2xs'
                      : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'
                  }`}
                >
                  <Icons.BarChart className={`w-4 h-4 ${activeMenu === 'laporan' ? 'text-blue-600' : 'text-slate-400'}`} />
                  <span>Laporan &amp; Rekap</span>
                </button>

                {/* 9. Pengaturan Sistem */}
                <button
                  type="button"
                  onClick={() => handleSwitchMenu('pengaturan', 'Membuka Pengaturan Sekolah...')}
                  className={`w-full text-left rounded-xl px-3.5 py-2.5 flex items-center gap-2.5 transition-all cursor-pointer ${
                    activeMenu === 'pengaturan'
                      ? 'bg-blue-50 text-blue-600 font-semibold border-l-4 border-blue-600 shadow-2xs'
                      : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'
                  }`}
                >
                  <Icons.Settings className={`w-4 h-4 ${activeMenu === 'pengaturan' ? 'text-blue-600' : 'text-slate-400'}`} />
                  <span>Pengaturan Sekolah</span>
                </button>
              </nav>
            </div>
          </div>

          {/* Bottom of Sidebar: Kartu Identitas & Gedung Sekolah */}
          <div className="relative shrink-0 overflow-hidden bg-gradient-to-b from-sky-100/80 via-blue-50/70 to-amber-50/60 border border-blue-200/80 rounded-2xl px-2.5 pt-2 pb-2.5 text-center mt-3 shadow-xs">
            {/* Elemen langit: cahaya matahari emas & awan lembut */}
            <div className="pointer-events-none absolute -top-4 -right-4 w-12 h-12 rounded-full bg-amber-300/35 blur-md"></div>
            <div className="pointer-events-none absolute top-2 right-2.5 w-3 h-3 rounded-full bg-gradient-to-br from-amber-300 to-yellow-500 shadow-[0_0_8px_rgba(251,191,36,0.55)]"></div>
            <div className="pointer-events-none absolute top-2.5 left-2 w-6 h-2 rounded-full bg-white/80 blur-[0.5px]"></div>
            <div className="pointer-events-none absolute top-1.5 left-3.5 w-3 h-2.5 rounded-full bg-white/80 blur-[0.5px]"></div>
            <div className="pointer-events-none absolute top-4 right-7 w-4 h-1.5 rounded-full bg-white/70"></div>

            {/* Ilustrasi Gedung Sekolah 3D */}
            <div className="relative z-10 -mt-1">
              {/* Bayangan & hamparan rumput hijau selaras dengan semak gedung */}
              <div className="pointer-events-none absolute inset-x-6 bottom-0 h-2 rounded-full bg-gradient-to-r from-lime-500/25 via-emerald-500/30 to-lime-500/25 blur-[2px]"></div>
              <img
                src="/media/gedung-sekolah-sidebar"
                alt="Gedung SMK Muhammadiyah 1 Sukoharjo"
                className="relative z-10 w-full max-w-[110px] h-auto mx-auto object-contain drop-shadow-[0_4px_8px_rgba(29,78,216,0.2)] hover:scale-[1.03] transition-transform duration-300 select-none"
              />
            </div>

            {/* Garis aksen biru & kuning selaras warna atap dan lis gedung */}
            <div className="relative z-10 flex items-center justify-center gap-1 mt-1 mb-1">
              <span className="h-0.5 w-3 rounded-full bg-amber-400"></span>
              <span className="h-0.5 w-6 rounded-full bg-blue-600"></span>
              <span className="h-0.5 w-3 rounded-full bg-amber-400"></span>
            </div>

            <h4 className="relative z-10 text-[10.5px] font-extrabold text-blue-950 leading-tight">
              SMK Muhammadiyah 1 Sukoharjo
            </h4>
            <p className="relative z-10 text-[9px] font-semibold text-blue-700/80 mt-0.5">
              Kampus Utama &bull; Portal Admin
            </p>
          </div>

        </aside>

        {/* ========================================================= */}
        {/* 2. MAIN CONTENT AREA (<main>)                              */}
        {/* ========================================================= */}
        <main className="flex-1 flex flex-col gap-6 min-w-0 w-full lg:ml-[17.5rem] print:ml-0">

          {/* ======================================================= */}
          {/* PANEL B: DASHBOARD UTAMA ADMIN                          */}
          {/* ======================================================= */}
          {activeMenu === 'dashboard' && (
            <div id="panel-dashboard-utama" className="flex flex-col gap-6 w-full animate-in fade-in duration-200">
              
              {/* TOP HEADER BAR (Fixed di Desktop + Masking Solid Atas agar Konten Berakhir Tepat di Header) */}
              <div className="lg:fixed lg:top-0 lg:left-[19.5rem] lg:right-0 lg:z-30 lg:bg-slate-50 lg:pt-6 lg:pb-0 lg:pr-8">
                <header className="flex flex-wrap justify-between items-center gap-3 bg-white border border-slate-200/80 rounded-2xl px-4 sm:px-5 py-2.5 shadow-sm">
                  <div>
                    <h1 className="text-lg sm:text-xl font-bold text-slate-900 tracking-tight leading-tight">Dashboard</h1>
                    <p className="text-[11px] sm:text-xs text-slate-500">Selamat datang di SMK Mutuharjo E-Learning, Admin Sekolah!</p>
                  </div>

                  {/* Right: Notification Bell & Profile Dropdown */}
                  <div className="flex items-center gap-3">
                    <div className="relative" ref={notifRef}>
                      <button
                        type="button"
                        title="Notifikasi"
                        onClick={() => setNotifOpen(!notifOpen)}
                        className="w-9 h-9 rounded-full bg-slate-50 border border-slate-200 flex items-center justify-center hover:bg-blue-50 hover:border-blue-200 transition relative cursor-pointer"
                      >
                        <Icons.Bell className="w-4 h-4 text-slate-600" />
                        {notifState.unread_count > 0 && (
                          <span className="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-rose-500 text-[10px] font-bold text-white flex items-center justify-center ring-2 ring-white">
                            {notifState.unread_count > 9 ? '9+' : notifState.unread_count}
                          </span>
                        )}
                      </button>

                      {notifOpen && (
                        <div className="absolute right-0 top-full mt-2.5 w-[calc(100vw-2rem)] sm:w-96 bg-white rounded-2xl shadow-2xl border border-slate-200/80 overflow-hidden z-50">
                          <div className="px-4 py-3 border-b border-slate-100 flex items-center justify-between bg-slate-50/70">
                            <div className="flex items-center gap-2">
                              <span className="text-xs font-extrabold text-slate-900">Notifikasi</span>
                              {notifState.unread_count > 0 && (
                                <span className="px-1.5 py-0.5 rounded-full bg-rose-100 text-rose-700 text-[10px] font-bold">
                                  {notifState.unread_count} belum dibaca
                                </span>
                              )}
                            </div>
                            {notifState.unread_count > 0 && (
                              <button
                                type="button"
                                onClick={() => window.SmkNotifications && window.SmkNotifications.markAllRead()}
                                className="text-[11px] font-bold text-blue-600 hover:text-blue-700 cursor-pointer"
                              >
                                Tandai semua dibaca
                              </button>
                            )}
                          </div>
                          <div className="smk-thin-scroll max-h-[380px] overflow-y-auto p-2.5 space-y-2">
                            {notifState.items.length === 0 ? (
                              <div className="py-10 text-center text-xs text-slate-400">
                                Belum ada notifikasi untuk Anda.
                              </div>
                            ) : notifState.items.map((it) => {
                              const catCls = `smk-notif-${it.category || 'akademik'}`;
                              const catColor = it.category === 'kegiatan_sekolah' ? '#22C55E' : it.category === 'administrasi' ? '#F59E0B' : it.category === 'penting' ? '#EF4444' : '#0EA5E9';
                              const catLabel = it.category_label || 'Akademik';
                              return (
                                <button
                                  key={it.id}
                                  type="button"
                                  onClick={() => {
                                    setNotifOpen(false);
                                    if (window.SmkNotifications) window.SmkNotifications.markRead(it.id, true);
                                  }}
                                  className={`w-full text-left smk-notif-card ${catCls} ${it.is_read ? 'opacity-70' : 'ring-1 ring-slate-200/70'}`}
                                  style={ { padding: '11px 12px', borderRadius: '14px' } }
                                >
                                  <div className="w-9 h-9 rounded-xl bg-white border border-slate-100 shadow-2xs flex items-center justify-center shrink-0">
                                    {it.category === 'kegiatan_sekolah' ? (
                                      <svg className="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="#22C55E" strokeWidth="2.2"><circle cx="12" cy="12" r="9"/><path strokeLinecap="round" strokeLinejoin="round" d="M8.5 12.5l2.3 2.3 4.7-5"/></svg>
                                    ) : it.category === 'administrasi' ? (
                                      <svg className="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="#F59E0B" strokeWidth="2.2"><path strokeLinecap="round" strokeLinejoin="round" d="M10.3 3.9L1.8 18a2 2 0 001.7 3h17a2 2 0 001.7-3L13.7 3.9a2 2 0 00-3.4 0z"/><line x1="12" y1="9" x2="12" y2="13"/><circle cx="12" cy="16.5" r="0.6" fill="#F59E0B"/></svg>
                                    ) : it.category === 'penting' ? (
                                      <svg className="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="#EF4444" strokeWidth="2.2"><circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12" y2="12.5"/><circle cx="12" cy="16" r="0.6" fill="#EF4444"/></svg>
                                    ) : (
                                      <svg className="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="#0EA5E9" strokeWidth="2.2"><circle cx="12" cy="12" r="9"/><line x1="12" y1="11" x2="12" y2="16"/><circle cx="12" cy="8" r="0.6" fill="#0EA5E9"/></svg>
                                    )}
                                  </div>
                                  <div className="min-w-0 flex-1">
                                    <div className="flex items-center justify-between gap-2">
                                      <span className="text-[9.5px] font-extrabold uppercase tracking-wider" style={ { color: catColor } }>{catLabel}</span>
                                      <span className="text-[10px] text-slate-400 shrink-0">{it.time_label}</span>
                                    </div>
                                    <p className={`text-xs ${it.is_read ? 'font-semibold text-slate-700' : 'font-extrabold text-slate-900'} leading-snug mt-0.5`}>{it.title}</p>
                                    <p className="text-[11px] text-slate-500 line-clamp-2 mt-0.5">{it.message}</p>
                                  </div>
                                  {!it.is_read && <span className="w-2 h-2 rounded-full bg-blue-600 shrink-0 mt-1.5"></span>}
                                </button>
                              );
                            })}
                          </div>
                        </div>
                      )}
                    </div>

                    <div className="relative" ref={dropdownRef}>
                      <button
                        type="button"
                        onClick={() => setUserDropdownOpen(!userDropdownOpen)}
                        className="flex items-center gap-2 bg-slate-50 border border-slate-200 hover:bg-white hover:border-blue-200 rounded-full py-1 pl-1 pr-2.5 transition cursor-pointer"
                      >
                        <div className="w-7 h-7 rounded-full bg-blue-100 text-blue-700 font-bold text-[11px] flex items-center justify-center">
                          AS
                        </div>
                        <span className="text-xs font-bold text-slate-800">Admin Sekolah</span>
                        <Icons.ChevronDown className={`w-3.5 h-3.5 transition-transform duration-200 ${userDropdownOpen ? 'rotate-180' : ''}`} />
                      </button>

                      {userDropdownOpen && (
                        <div className="absolute right-0 top-full mt-2 w-52 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-50 animate-in fade-in slide-in-from-top-2 duration-150">
                          <div className="px-4 py-2 border-b border-slate-100">
                            <p className="text-xs font-bold text-slate-900">{authUser.name}</p>
                            <p className="text-[10px] text-slate-400 font-mono">@{authUser.username}</p>
                          </div>
                          <a
                            href={routes.adminProfile}
                            className="flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-slate-700 hover:text-blue-600 hover:bg-blue-50/70 transition-colors cursor-pointer"
                          >
                            <Icons.UserCircle className="w-4 h-4 text-slate-400" />
                            <span>Profil Admin</span>
                          </a>
                          <button
                            type="button"
                            onClick={() => { setUserDropdownOpen(false); handleSwitchMenu('dashboard'); }}
                            className="w-full text-left flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-blue-600 bg-blue-50/50 transition-colors cursor-pointer"
                          >
                            <Icons.Home className="w-4 h-4 text-blue-600" />
                            <span>Dashboard Utama</span>
                          </button>
                          <div className="border-t border-slate-100 my-1"></div>
                          <form method="POST" action={routes.logout} className="m-0">
                            <input type="hidden" name="_token" value={document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')} />
                            <button
                              type="submit"
                              className="w-full text-left flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50/70 transition-colors cursor-pointer"
                            >
                              <Icons.ArrowLeft className="w-4 h-4 text-rose-500 rotate-180" />
                              <span>Keluar</span>
                            </button>
                          </form>
                        </div>
                      )}
                    </div>
                  </div>
                </header>
              </div>
              {/* Spacer agar konten dimulai tepat di bawah header fixed */}
              <div className="hidden lg:block h-[62px] shrink-0" aria-hidden="true"></div>

              {/* HERO BANNER DASHBOARD (Biru Putih selaras dengan hero banner lainnya) */}
              <div className="relative overflow-hidden shrink-0 bg-gradient-to-br from-white via-[#eff6ff] to-[#dbeafe] text-slate-900 rounded-3xl p-4 sm:p-6 lg:px-7 lg:py-4 lg:min-h-[188px] flex flex-col lg:flex-row justify-between items-center gap-4 lg:gap-6 shadow-sm border border-blue-200/70">
                {/* Clean Geometric Accents selaras dengan hero banner biru-putih */}
                <div className="absolute -top-10 right-10 w-28 h-28 rounded-full border-[10px] border-blue-200/50 pointer-events-none"></div>
                <div className="absolute -top-6 right-52 w-20 h-20 rounded-full border-[8px] border-blue-200/40 pointer-events-none"></div>
                <div className="absolute -bottom-14 right-20 w-44 h-44 rounded-full bg-blue-200/35 pointer-events-none"></div>
                <div className="absolute -bottom-20 -left-16 w-56 h-56 rounded-full bg-sky-200/25 blur-2xl pointer-events-none"></div>

                {/* Subtle Blue Dot Grid Pattern */}
                <svg className="absolute inset-0 w-full h-full opacity-[0.18] pointer-events-none" xmlns="http://www.w3.org/2000/svg">
                  <defs>
                    <pattern id="adminHeroDots" width="24" height="24" patternUnits="userSpaceOnUse">
                      <circle cx="2" cy="2" r="1.2" fill="#93c5fd" />
                    </pattern>
                  </defs>
                  <rect width="100%" height="100%" fill="url(#adminHeroDots)" />
                </svg>

                {/* Decorative Sparkles matching mascot gold & blue */}
                <svg className="hidden md:block absolute top-6 right-[340px] w-5 h-5 text-amber-400 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                  <path d="M12 2l2.2 6.8L21 11l-6.8 2.2L12 20l-2.2-6.8L3 11l6.8-2.2L12 2z" />
                </svg>
                <svg className="hidden md:block absolute bottom-7 right-[360px] w-3.5 h-3.5 text-blue-400/80 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                  <path d="M12 2l2.2 6.8L21 11l-6.8 2.2L12 20l-2.2-6.8L3 11l6.8-2.2L12 2z" />
                </svg>

                <div className="z-10 flex-1 space-y-2">
                  <div className="inline-flex items-center gap-2 px-2.5 py-0.5 rounded-full bg-blue-100/80 border border-blue-200/80 text-blue-700 text-[10.5px] font-bold tracking-wide">
                    <span className="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span>
                    <span>Panel Kendali Admin Sekolah</span>
                  </div>

                  <div>
                    <AnimatedHeading
                      as="h2"
                      text="Halo, Admin Sekolah!"
                      className="text-xl md:text-2xl font-extrabold tracking-tight text-slate-900 block"
                    />
                    <p className="text-xs sm:text-[13px] text-slate-600 mt-0.5 max-w-lg leading-relaxed">
                      Semoga hari ini produktif untuk mengelola akun, kelas, jadwal, dan laporan sekolah secara terpadu.
                    </p>
                  </div>

                  <div className="flex flex-wrap items-center gap-2 pt-0.5">
                    <div className="bg-white text-slate-800 border border-blue-100 text-[11px] font-bold px-3.5 py-1.5 rounded-full inline-flex items-center gap-1.5 shadow-xs">
                      <Icons.Calendar className="w-3.5 h-3.5 text-blue-600" />
                      <span>{todayFormatted}</span>
                    </div>
                    <div className="bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-semibold px-3 py-1.5 rounded-full inline-flex items-center gap-1.5">
                      <svg className="w-3 h-3 text-emerald-500" fill="none" stroke="currentColor" strokeWidth="2.5" viewBox="0 0 24 24">
                        <path strokeLinecap="round" strokeLinejoin="round" d="M5 13l4 4L19 7" />
                      </svg>
                      <span>Sistem Terintegrasi</span>
                    </div>
                  </div>
                </div>

                {/* Maskot Burung Hantu Admin Sekolah */}
                <div className="relative w-full md:w-[235px] max-w-[235px] md:mr-10 shrink-0 z-10 flex items-center justify-center">
                  <div className="absolute inset-x-6 bottom-0.5 h-5 rounded-full bg-blue-900/15 blur-lg pointer-events-none"></div>
                  <img
                    src="/media/maskot-admin-sekolah"
                    alt="Maskot Burung Hantu Admin Sekolah"
                    className="relative z-10 w-full h-auto max-h-[164px] object-contain drop-shadow-[0_10px_18px_rgba(30,64,175,0.2)] hover:scale-[1.03] transition-transform duration-300 select-none pointer-events-none"
                  />
                </div>
              </div>

              {/* TIGA KARTU STATISTIK DASHBOARD */}
              <div className="grid grid-cols-1 md:grid-cols-3 gap-5">
                <MotionCard delay={0} hoverable={true} className="bg-blue-50/60 border border-blue-100 rounded-2xl p-5 shadow-xs flex items-center justify-between cursor-pointer" onClick={() => { setAccountTab('siswa'); handleSwitchMenu('akun'); }}>
                  <div className="flex flex-col">
                    <span className="text-xs font-medium text-slate-500">Total Siswa</span>
                    <span className="text-2xl font-extrabold text-slate-900 mt-0.5">{adminTotals.siswa}</span>
                    <span className="text-[11px] text-blue-600 font-semibold mt-1">Kelola Akun Siswa &rarr;</span>
                  </div>
                  <div className="w-12 h-12 rounded-2xl bg-blue-100 text-blue-600 flex items-center justify-center">
                    <Icons.Users className="w-6 h-6 text-blue-600" />
                  </div>
                </MotionCard>

                <MotionCard delay={0.07} hoverable={true} className="bg-emerald-50/60 border border-emerald-100 rounded-2xl p-5 shadow-xs flex items-center justify-between cursor-pointer" onClick={() => { setAccountTab('guru'); handleSwitchMenu('akun'); }}>
                  <div className="flex flex-col">
                    <span className="text-xs font-medium text-slate-500">Total Guru</span>
                    <span className="text-2xl font-extrabold text-slate-900 mt-0.5">{adminTotals.guru}</span>
                    <span className="text-[11px] text-emerald-600 font-semibold mt-1">Kelola Akun Guru &rarr;</span>
                  </div>
                  <div className="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center">
                    <Icons.GraduationCap className="w-6 h-6 text-emerald-600" />
                  </div>
                </MotionCard>

                <MotionCard delay={0.14} hoverable={true} className="bg-purple-50/60 border border-purple-100 rounded-2xl p-5 shadow-xs flex items-center justify-between cursor-pointer" onClick={() => handleSwitchMenu('kelas')}>
                  <div className="flex flex-col">
                    <span className="text-xs font-medium text-slate-500">Total Kelas</span>
                    <span className="text-2xl font-extrabold text-slate-900 mt-0.5">{adminTotals.kelas}</span>
                    <span className="text-[11px] text-purple-600 font-semibold mt-1">Rombel Terdaftar &rarr;</span>
                  </div>
                  <div className="w-12 h-12 rounded-2xl bg-purple-100 text-purple-600 flex items-center justify-center">
                    <Icons.Grid className="w-6 h-6 text-purple-600" />
                  </div>
                </MotionCard>
              </div>

              {/* BARIS TENGAH: AKTIVITAS TERBARU & GRAFIK STATISTIK */}
              <div className="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
                
                {/* Aktivitas Terbaru */}
                <MotionCard delay={0.2} hoverable={false} className="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col justify-between">
                  <div>
                    <div className="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
                      <div className="flex items-center gap-2.5">
                        <div className="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                          <Icons.TrendingUp className="w-4 h-4 text-blue-600" />
                        </div>
                        <AnimatedHeading as="h3" text="Aktivitas Terbaru" className="text-base font-bold text-slate-900" />
                      </div>
                      <span className="text-xs font-semibold text-slate-400">Live Update</span>
                    </div>

                    <div className="flex flex-col gap-3.5">
                      <div className="flex items-start gap-3.5 p-3 rounded-xl hover:bg-slate-50 transition border border-transparent hover:border-slate-100">
                        <div className="w-9 h-9 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center shrink-0 font-bold text-xs">
                          <Icons.FileText className="w-4 h-4 text-blue-600" />
                        </div>
                        <div className="flex-1 min-w-0">
                          <h4 className="text-xs font-bold text-slate-800">Modul Baru Ditambahkan</h4>
                          <p className="text-[11px] text-slate-500 mt-0.5">Bpk. Hendra Gunawan menambahkan materi pada Pemrograman Web Dasar</p>
                        </div>
                        <span className="text-[10px] text-slate-400 font-medium shrink-0">10 mnt lalu</span>
                      </div>

                      <div className="flex items-start gap-3.5 p-3 rounded-xl hover:bg-slate-50 transition border border-transparent hover:border-slate-100">
                        <div className="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0 font-bold text-xs">
                          <Icons.Check className="w-4 h-4 text-emerald-600" />
                        </div>
                        <div className="flex-1 min-w-0">
                          <h4 className="text-xs font-bold text-slate-800">Penilaian Tugas Selesai</h4>
                          <p className="text-[11px] text-slate-500 mt-0.5">Ibu Siti Aminah menyelesaikan penilaian Tugas 2 Relasi Database (XI PPLG 1)</p>
                        </div>
                        <span className="text-[10px] text-slate-400 font-medium shrink-0">45 mnt lalu</span>
                      </div>

                      <div className="flex items-start gap-3.5 p-3 rounded-xl hover:bg-slate-50 transition border border-transparent hover:border-slate-100">
                        <div className="w-9 h-9 rounded-xl bg-purple-100 text-purple-600 flex items-center justify-center shrink-0 font-bold text-xs">
                          <Icons.Users className="w-4 h-4 text-purple-600" />
                        </div>
                        <div className="flex-1 min-w-0">
                          <h4 className="text-xs font-bold text-slate-800">Akun Siswa Baru</h4>
                          <p className="text-[11px] text-slate-500 mt-0.5">Siswa baru terdaftar: Muhammad Rafa Alfarizi (X TEI 1)</p>
                        </div>
                        <span className="text-[10px] text-slate-400 font-medium shrink-0">2 jam lalu</span>
                      </div>
                    </div>
                  </div>
                </MotionCard>

                {/* Grafik Statistik */}
                <MotionCard delay={0.25} hoverable={false} className="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col justify-between">
                  <div>
                    <div className="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
                      <div className="flex items-center gap-2.5">
                        <div className="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                          <Icons.BarChart className="w-4 h-4 text-blue-600" />
                        </div>
                        <AnimatedHeading as="h3" text="Statistik Pengguna" className="text-base font-bold text-slate-900" />
                      </div>
                      <ModernSelect
                        value={filterPeriod}
                        onChange={(val) => setFilterPeriod(val)}
                        className="w-40"
                        options={[
                          { value: '7 Hari Terakhir', label: '7 Hari Terakhir' },
                          { value: '30 Hari Terakhir', label: '30 Hari Terakhir' },
                          { value: 'Semester Ini', label: 'Semester Ini' },
                        ]}
                      />
                    </div>

                    <div className="relative w-full overflow-hidden">
                      <div className="flex items-center justify-end gap-4 text-xs font-semibold mb-2 flex-wrap">
                        <div className="flex items-center gap-1.5">
                          <span className="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                          <span className="text-slate-700">Siswa ({adminTotals.siswa})</span>
                        </div>
                        <div className="flex items-center gap-1.5">
                          <span className="w-2.5 h-2.5 rounded-full bg-purple-600"></span>
                          <span className="text-slate-700">Guru ({adminTotals.guru})</span>
                        </div>
                        <div className="flex items-center gap-1.5">
                          <span className="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                          <span className="text-slate-700">Wali Murid ({adminTotals.wali})</span>
                        </div>
                      </div>

                      <svg viewBox={`0 0 ${chartWidth} ${chartHeight}`} className="w-full h-44 overflow-visible">
                        {yTicks.map((val) => {
                          const y = getY(val);
                          return (
                            <g key={val}>
                              <line x1={paddingLeft} y1={y} x2={chartWidth - paddingRight} y2={y} stroke="#E2E8F0" strokeDasharray="3 3" />
                              <text x={paddingLeft - 8} y={y + 3} textAnchor="end" fontSize="9" fill="#94A3B8" fontWeight="600">{val}</text>
                            </g>
                          );
                        })}

                        {(currentDataset.labels || []).map((lbl, idx) => {
                          const x = getX(idx, currentDataset.labels.length);
                          return (
                            <text key={`lbl-${idx}`} x={x} y={chartHeight - 8} textAnchor="middle" fontSize="9" fill="#94A3B8" fontWeight="600">
                              {lbl}
                            </text>
                          );
                        })}

                        <polyline fill="none" stroke="#2563EB" strokeWidth="3" strokeLinecap="round" strokeLinejoin="round" points={siswaPoints} />
                        <polyline fill="none" stroke="#9333EA" strokeWidth="2.5" strokeLinecap="round" strokeLinejoin="round" points={guruPoints} />
                        <polyline fill="none" stroke="#10B981" strokeWidth="2.5" strokeLinecap="round" strokeLinejoin="round" points={waliPoints} />

                        {(currentDataset.siswa || []).map((val, idx) => {
                          const x = getX(idx, currentDataset.siswa.length);
                          const y = getY(val);
                          return (
                            <circle
                              key={`s-${idx}`}
                              cx={x}
                              cy={y}
                              r="4.5"
                              fill="#2563EB"
                              stroke="#FFFFFF"
                              strokeWidth="2"
                              className="cursor-pointer transition-transform hover:scale-125"
                              onMouseEnter={() => setHoveredDataPoint({ type: 'Siswa', val, x, y, label: currentDataset.labels[idx] })}
                              onMouseLeave={() => setHoveredDataPoint(null)}
                            />
                          );
                        })}

                        {(currentDataset.guru || []).map((val, idx) => {
                          const x = getX(idx, currentDataset.guru.length);
                          const y = getY(val);
                          return (
                            <circle
                              key={`g-${idx}`}
                              cx={x}
                              cy={y}
                              r="4"
                              fill="#9333EA"
                              stroke="#FFFFFF"
                              strokeWidth="2"
                              className="cursor-pointer transition-transform hover:scale-125"
                              onMouseEnter={() => setHoveredDataPoint({ type: 'Guru', val, x, y, label: currentDataset.labels[idx] })}
                              onMouseLeave={() => setHoveredDataPoint(null)}
                            />
                          );
                        })}

                        {(currentDataset.wali || []).map((val, idx) => {
                          const x = getX(idx, currentDataset.wali.length);
                          const y = getY(val);
                          return (
                            <circle
                              key={`w-${idx}`}
                              cx={x}
                              cy={y}
                              r="4"
                              fill="#10B981"
                              stroke="#FFFFFF"
                              strokeWidth="2"
                              className="cursor-pointer transition-transform hover:scale-125"
                              onMouseEnter={() => setHoveredDataPoint({ type: 'Wali Murid', val, x, y, label: currentDataset.labels[idx] })}
                              onMouseLeave={() => setHoveredDataPoint(null)}
                            />
                          );
                        })}
                      </svg>

                      {hoveredDataPoint && (
                        <div
                          className="absolute z-30 pointer-events-none bg-slate-900 text-white text-[10px] font-bold py-1 px-2.5 rounded-lg shadow-lg -translate-x-1/2 -translate-y-full"
                          style={ {
                            left: `${(hoveredDataPoint.x / chartWidth) * 100}%`,
                            top: `${(hoveredDataPoint.y / chartHeight) * 100 - 8}%`
                          } }
                        >
                          {hoveredDataPoint.type}: {hoveredDataPoint.val} ({hoveredDataPoint.label})
                        </div>
                      )}
                    </div>
                  </div>
                </MotionCard>
              </div>

              {/* BARIS BAWAH: PENGUMUMAN & AKSES CEPAT */}
              <div className="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
                
                {/* Pengumuman Sekolah */}
                <MotionCard delay={0.3} hoverable={false} className="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col justify-between">
                  <div>
                    <div className="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
                      <div className="flex items-center gap-2.5">
                        <div className="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                          <Icons.Megaphone className="w-4 h-4 text-blue-600" />
                        </div>
                        <AnimatedHeading as="h3" text="Pengumuman Sekolah" className="text-base font-bold text-slate-900" />
                      </div>
                      <button
                        type="button"
                        onClick={() => showToast('Membuka Manajemen Pengumuman Sekolah...')}
                        className="text-xs font-bold text-blue-600 hover:text-blue-700 flex items-center gap-1 cursor-pointer"
                      >
                        <span>Lihat Semua</span>
                        <span>&rarr;</span>
                      </button>
                    </div>

                    <div className="bg-blue-50/50 border border-blue-100 rounded-2xl p-5 flex items-start gap-4">
                      <div className="w-12 h-12 rounded-2xl bg-blue-600 text-white flex items-center justify-center shrink-0 shadow-sm shadow-blue-500/20">
                        <Icons.Megaphone className="w-6 h-6 text-white" />
                      </div>
                      <div className="flex-1">
                        <h4 className="text-sm font-bold text-slate-900">Libur Semester Ganjil 2026/2027</h4>
                        <p className="text-xs text-slate-600 mt-1 leading-relaxed">
                          Diberitahukan kepada seluruh siswa, guru, dan tenaga kependidikan bahwa kegiatan belajar mengajar akan libur mulai 23 Desember 2026 sampai 3 Januari 2027.
                        </p>
                        <div className="flex items-center gap-2 text-[11px] font-semibold text-slate-400 mt-3">
                          <Icons.Calendar className="w-3.5 h-3.5 text-slate-400" />
                          <span>21 November 2026</span>
                        </div>
                      </div>
                    </div>
                  </div>
                </MotionCard>

                {/* Akses Cepat */}
                <MotionCard delay={0.35} hoverable={false} className="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col justify-between">
                  <div>
                    <div className="flex items-center gap-2.5 pb-4 border-b border-slate-100 mb-4">
                      <div className="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                        <Icons.Zap className="w-4 h-4 text-blue-600" />
                      </div>
                      <AnimatedHeading as="h3" text="Akses Cepat" className="text-base font-bold text-slate-900" />
                    </div>

                    <div className="grid grid-cols-2 sm:grid-cols-4 gap-3">
                      <button
                        type="button"
                        onClick={() => { setAccountTab('siswa'); handleSwitchMenu('akun', 'Membuka Manajemen Akun...'); }}
                        className="bg-blue-50/60 hover:bg-blue-100/60 border border-blue-100 rounded-2xl p-4 flex flex-col items-center justify-center gap-2.5 transition text-center group cursor-pointer"
                      >
                        <div className="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 group-hover:scale-110 flex items-center justify-center transition-transform">
                          <Icons.Users className="w-5 h-5 text-blue-600" />
                        </div>
                        <span className="text-xs font-bold text-slate-700">Kelola Akun</span>
                      </button>

                      <button
                        type="button"
                        onClick={() => handleSwitchMenu('jadwal', 'Membuka Jadwal Pelajaran...')}
                        className="bg-purple-50/60 hover:bg-purple-100/60 border border-purple-100 rounded-2xl p-4 flex flex-col items-center justify-center gap-2.5 transition text-center group cursor-pointer"
                      >
                        <div className="w-10 h-10 rounded-xl bg-purple-100 text-purple-600 group-hover:scale-110 flex items-center justify-center transition-transform">
                          <Icons.Calendar className="w-5 h-5 text-purple-600" />
                        </div>
                        <span className="text-xs font-bold text-slate-700">Jadwal Pelajaran</span>
                      </button>

                      <button
                        type="button"
                        onClick={() => handleSwitchMenu('kelas', 'Membuka Manajemen Kelas & Jurusan...')}
                        className="bg-emerald-50/60 hover:bg-emerald-100/60 border border-emerald-100 rounded-2xl p-4 flex flex-col items-center justify-center gap-2.5 transition text-center group cursor-pointer"
                      >
                        <div className="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 group-hover:scale-110 flex items-center justify-center transition-transform">
                          <Icons.Grid className="w-5 h-5 text-emerald-600" />
                        </div>
                        <span className="text-xs font-bold text-slate-700">Kelola Kelas</span>
                      </button>

                      <button
                        type="button"
                        onClick={() => handleSwitchMenu('laporan', 'Membuka Laporan & Rekap...')}
                        className="bg-amber-50/60 hover:bg-amber-100/60 border border-amber-100 rounded-2xl p-4 flex flex-col items-center justify-center gap-2.5 transition text-center group cursor-pointer"
                      >
                        <div className="w-10 h-10 rounded-xl bg-amber-100 text-amber-600 group-hover:scale-110 flex items-center justify-center transition-transform">
                          <Icons.FileText className="w-5 h-5 text-amber-600" />
                        </div>
                        <span className="text-xs font-bold text-slate-700">Lihat Laporan</span>
                      </button>
                    </div>
                  </div>
                </MotionCard>
              </div>

            </div>
          )}

          {/* ======================================================= */}
          {/* PANEL MANAJEMEN AKUN (SISWA, GURU, WALI MURID)          */}
          {/* ======================================================= */}
          {activeMenu === 'akun' && (
            <div className="flex flex-col gap-5 w-full lg:h-[calc(100vh-4rem)] lg:overflow-hidden">
              <div className="relative overflow-hidden shrink-0 bg-gradient-to-br from-white via-[#eff6ff] to-[#dbeafe] text-slate-900 rounded-3xl p-4 sm:p-6 lg:px-7 lg:py-4 lg:min-h-[188px] flex flex-col lg:flex-row justify-between items-center gap-4 lg:gap-6 shadow-sm border border-blue-200/70">
                {/* Elemen dekoratif selaras palet maskot (Biru Siswa, Kuning Guru, Ungu Wali Murid) */}
                <div className="pointer-events-none absolute -top-12 right-14 w-32 h-32 rounded-full border-[10px] border-blue-200/50"></div>
                <div className="pointer-events-none absolute -bottom-14 right-44 w-36 h-36 rounded-full bg-purple-200/30 blur-xl"></div>
                <div className="pointer-events-none absolute -top-10 left-1/3 w-36 h-36 rounded-full bg-amber-200/25 blur-2xl"></div>
                <svg className="pointer-events-none absolute inset-0 w-full h-full opacity-[0.2]" xmlns="http://www.w3.org/2000/svg">
                  <defs>
                    <pattern id="akunHeroDots" width="24" height="24" patternUnits="userSpaceOnUse">
                      <circle cx="2" cy="2" r="1.2" fill="#93c5fd" />
                    </pattern>
                  </defs>
                  <rect width="100%" height="100%" fill="url(#akunHeroDots)" />
                </svg>
                {/* Sparkles */}
                <svg className="hidden md:block pointer-events-none absolute top-5 right-[270px] w-4 h-4 text-amber-400" viewBox="0 0 24 24" fill="currentColor">
                  <path d="M12 2l2.2 6.8L21 11l-6.8 2.2L12 20l-2.2-6.8L3 11l6.8-2.2L12 2z" />
                </svg>
                <svg className="hidden md:block pointer-events-none absolute bottom-5 right-[290px] w-3 h-3 text-purple-400/80" viewBox="0 0 24 24" fill="currentColor">
                  <path d="M12 2l2.2 6.8L21 11l-6.8 2.2L12 20l-2.2-6.8L3 11l6.8-2.2L12 2z" />
                </svg>

                <div className="relative z-10 flex-1 min-w-0">
                  <div className="flex flex-wrap items-center gap-2 mb-2">
                    <span className="inline-flex items-center gap-1.5 bg-blue-100/80 border border-blue-200/80 text-[11px] font-bold px-3 py-1 rounded-full text-blue-700">
                      <span className="w-2 h-2 rounded-full bg-amber-400"></span>
                      Manajemen Terpusat
                    </span>
                    <span className="hidden sm:inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full bg-blue-50 text-blue-600 border border-blue-200/70">Siswa</span>
                    <span className="hidden sm:inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200/70">Guru</span>
                    <span className="hidden sm:inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full bg-purple-50 text-purple-700 border border-purple-200/70">Wali Murid</span>
                  </div>
                  <h2 className="text-2xl font-extrabold tracking-tight text-slate-900">Manajemen Akun</h2>
                  <p className="text-xs text-slate-600 mt-1 max-w-xl">Kelola akun Siswa, Guru, dan Wali Murid beserta relasi orang tua–anak.</p>

                  {(accountTab === 'siswa' || accountTab === 'wali') && (
                    <div className="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-amber-50/90 border border-amber-200/80 text-xs font-medium text-amber-800 mt-3">
                      <svg className="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" strokeWidth="2.2" viewBox="0 0 24 24">
                        <path strokeLinecap="round" strokeLinejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                      </svg>
                      {accountTab === 'siswa' ? (
                        <span>
                          Pastikan sudah membuat kelas di{' '}
                          <button
                            type="button"
                            onClick={() => handleSwitchMenu('kelas', 'Membuka Manajemen Kelas & Jurusan...')}
                            className="underline decoration-amber-600/60 underline-offset-2 font-bold text-amber-900 hover:text-amber-700 cursor-pointer"
                          >
                            Manajemen Kelas &amp; Jurusan
                          </button>{' '}
                          sebelum menginput data siswa di Manajemen Akun.
                        </span>
                      ) : (
                        <span>
                          Pastikan sudah menginput{' '}
                          <button
                            type="button"
                            onClick={() => setAccountTab('siswa')}
                            className="underline decoration-amber-600/60 underline-offset-2 font-bold text-amber-900 hover:text-amber-700 cursor-pointer"
                          >
                            data siswa
                          </button>{' '}
                          sebelum menginput data wali murid.
                        </span>
                      )}
                    </div>
                  )}

                  <div className="grid grid-cols-2 sm:flex sm:flex-wrap sm:items-center gap-2 sm:gap-2.5 mt-3.5">
                    <button
                      type="button"
                      onClick={() => { setPrintCardClassId('all'); setPrintCardModalOpen(true); }}
                      className="w-full sm:w-auto bg-white hover:bg-blue-50 text-slate-700 hover:text-blue-700 border border-slate-200 hover:border-blue-200 rounded-xl px-3 sm:px-4 py-2 text-[11px] sm:text-xs font-bold transition inline-flex items-center justify-center gap-1.5 shadow-2xs cursor-pointer whitespace-nowrap"
                    >
                      <svg className="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" strokeWidth="2.2" viewBox="0 0 24 24">
                        <path strokeLinecap="round" strokeLinejoin="round" d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2M6 14h12v8H6v-8z" />
                      </svg>
                      <span>Cetak Kartu Login</span>
                    </button>
                    <button
                      type="button"
                      onClick={handleExportAccounts}
                      className="w-full sm:w-auto bg-white hover:bg-blue-50 text-slate-700 hover:text-blue-700 border border-slate-200 hover:border-blue-200 rounded-xl px-3 sm:px-4 py-2 text-[11px] sm:text-xs font-bold transition cursor-pointer inline-flex items-center justify-center gap-1.5 shadow-2xs whitespace-nowrap"
                    >
                      <svg className="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" strokeWidth="2.2" viewBox="0 0 24 24">
                        <path strokeLinecap="round" strokeLinejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                      </svg>
                      <span>Ekspor Data</span>
                    </button>
                    <button
                      type="button"
                      onClick={openImportAccModal}
                      className="w-full sm:w-auto bg-white hover:bg-blue-50 text-slate-700 hover:text-blue-700 border border-slate-200 hover:border-blue-200 rounded-xl px-3 sm:px-4 py-2 text-[11px] sm:text-xs font-bold transition cursor-pointer inline-flex items-center justify-center gap-1.5 shadow-2xs whitespace-nowrap"
                    >
                      <svg className="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" strokeWidth="2.2" viewBox="0 0 24 24">
                        <path strokeLinecap="round" strokeLinejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                      </svg>
                      <span>Impor Data</span>
                    </button>
                    <a
                      href={`/admin/akun/template?role=${accountTab}`}
                      className="w-full sm:w-auto bg-white hover:bg-blue-50 text-slate-700 hover:text-blue-700 border border-slate-200 hover:border-blue-200 rounded-xl px-3 sm:px-4 py-2 text-[11px] sm:text-xs font-bold transition inline-flex items-center justify-center gap-1.5 shadow-2xs whitespace-nowrap"
                    >
                      <svg className="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" strokeWidth="2.2" viewBox="0 0 24 24">
                        <path strokeLinecap="round" strokeLinejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                      </svg>
                      <span>Template (.xlsx)</span>
                    </a>
                    <button
                      type="button"
                      onClick={openAddAccountModal}
                      className="col-span-2 w-full sm:w-auto px-4 py-2.5 sm:py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-sm shadow-blue-600/20 transition cursor-pointer shrink-0 inline-flex items-center justify-center whitespace-nowrap"
                    >
                      + Tambah Akun {accountRoleLabel}
                    </button>
                  </div>
                </div>

                {/* Maskot Manajemen Akun (Burung Hantu Biru Berkedip) */}
                <div className="relative z-10 w-full md:w-[190px] xl:w-[225px] max-w-[225px] md:mr-2 xl:mr-20 shrink-0 flex items-center justify-center">
                  <div className="pointer-events-none absolute inset-x-5 bottom-0 h-5 rounded-full bg-blue-900/15 blur-lg"></div>
                  <img
                    src="/media/maskot-manajemen-akun?v=2"
                    alt="Maskot Manajemen Akun Burung Hantu"
                    className="relative z-10 w-full h-auto max-h-[164px] object-contain drop-shadow-[0_10px_18px_rgba(30,64,175,0.18)] hover:scale-[1.03] transition-transform duration-300 select-none pointer-events-none"
                  />
                </div>
              </div>

              {/* Tabs & Filters */}
              <div className="shrink-0 bg-white rounded-2xl border border-slate-200 p-4 shadow-xs flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                <div className="inline-flex items-center gap-1.5 bg-slate-100 p-1 rounded-xl w-max">
                  {[
                    { key: 'siswa', label: 'Siswa', count: accountsData.siswa.length },
                    { key: 'guru', label: 'Guru', count: accountsData.guru.length },
                    { key: 'wali', label: 'Wali Murid', count: accountsData.wali.length },
                  ].map((tab) => (
                    <button
                      key={tab.key}
                      type="button"
                      onClick={() => setAccountTab(tab.key)}
                      className={`px-3.5 py-2 rounded-lg text-xs font-bold transition cursor-pointer flex items-center gap-2 ${
                        accountTab === tab.key
                          ? 'bg-white text-blue-600 shadow-2xs'
                          : 'text-slate-600 hover:text-slate-900'
                      }`}
                    >
                      <span>{tab.label}</span>
                      <span className={`px-1.5 py-0.5 rounded-md text-[10px] ${
                        accountTab === tab.key ? 'bg-blue-50 text-blue-700' : 'bg-slate-200 text-slate-600'
                      }`}>{tab.count}</span>
                    </button>
                  ))}
                </div>

                <div className="flex flex-wrap items-center gap-2.5">
                  <input
                    type="text"
                    value={accountSearch}
                    onChange={(e) => setAccountSearch(e.target.value)}
                    placeholder="Cari nama, username, NISN/NIP..."
                    className="w-full sm:w-64 px-3.5 py-2 rounded-xl border border-slate-200 text-xs text-slate-800 focus:outline-none focus:border-blue-500"
                  />
                  <ModernSelect
                    value={accountStatusFilter}
                    onChange={(val) => setAccountStatusFilter(val)}
                    className="w-40"
                    options={[
                      { value: 'all', label: 'Semua Status' },
                      { value: 'active', label: 'Aktif' },
                      { value: 'inactive', label: 'Nonaktif' },
                    ]}
                  />
                </div>
              </div>

              {/* Bulk Selection Bar */}
              {selectedAccountIds.length > 0 && (
                <div className="shrink-0 bg-blue-50/90 border border-blue-200 rounded-2xl px-4 py-2.5 flex flex-wrap items-center justify-between gap-2.5 text-xs">
                  <div className="flex items-center gap-2">
                    <span className="inline-flex items-center justify-center px-2.5 py-0.5 rounded-full bg-blue-600 text-white font-bold text-[11px]">
                      {selectedAccountIds.length}
                    </span>
                    <span className="font-bold text-slate-800">akun dipilih</span>
                  </div>
                  <div className="flex items-center gap-2">
                    <button
                      type="button"
                      onClick={() => { setSelectedAccountIds([]); setBulkDeleteConfirmOpen(false); }}
                      className="px-3 py-1.5 rounded-xl bg-white hover:bg-slate-100 border border-slate-200 text-slate-700 font-bold cursor-pointer transition"
                    >
                      Batal Pilih
                    </button>
                    {!bulkDeleteConfirmOpen ? (
                      <button
                        type="button"
                        onClick={() => setBulkDeleteConfirmOpen(true)}
                        className="px-3.5 py-1.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold cursor-pointer transition"
                      >
                        Hapus Terpilih
                      </button>
                    ) : (
                      <div className="flex items-center gap-1.5">
                        <button
                          type="button"
                          disabled={bulkDeletingAccounts}
                          onClick={handleBulkDeleteAccounts}
                          className="px-3.5 py-1.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold cursor-pointer disabled:opacity-50 transition"
                        >
                          {bulkDeletingAccounts ? 'Menghapus...' : `Ya, Hapus (${selectedAccountIds.length})`}
                        </button>
                        <button
                          type="button"
                          disabled={bulkDeletingAccounts}
                          onClick={() => setBulkDeleteConfirmOpen(false)}
                          className="px-2.5 py-1.5 rounded-xl bg-white border border-slate-200 text-slate-600 font-bold cursor-pointer"
                        >
                          Batal
                        </button>
                      </div>
                    )}
                  </div>
                </div>
              )}

              {/* Accounts Table */}
              <div className="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden flex flex-col lg:min-h-0">
                <div className="smk-thin-scroll overflow-x-auto lg:overflow-y-auto lg:min-h-0">
                  <table className="w-full text-left border-collapse text-xs">
                    <thead className="lg:sticky lg:top-0 lg:z-10 bg-slate-50 shadow-[0_1px_0_0_#e2e8f0]">
                      <tr className="bg-slate-50 border-b border-slate-200 text-[11px] uppercase tracking-wider text-slate-500 font-bold">
                        <th className="pl-4 pr-2 py-3.5 w-10 text-center">
                          <button
                            type="button"
                            onClick={toggleSelectAllAccounts}
                            title={allFilteredAccountsSelected ? 'Batal pilih semua' : 'Pilih semua'}
                            aria-label="Pilih semua akun"
                            className={`w-[18px] h-[18px] rounded-md border-[1.5px] inline-flex items-center justify-center transition cursor-pointer align-middle ${
                              allFilteredAccountsSelected || someFilteredAccountsSelected
                                ? 'bg-blue-600 border-blue-600 text-white shadow-2xs'
                                : 'bg-white border-slate-300 hover:border-blue-400'
                            }`}
                          >
                            {allFilteredAccountsSelected && (
                              <svg className="w-3 h-3" fill="none" stroke="currentColor" strokeWidth="3" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" d="M5 13l4 4L19 7" />
                              </svg>
                            )}
                            {someFilteredAccountsSelected && (
                              <svg className="w-3 h-3" fill="none" stroke="currentColor" strokeWidth="3" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" d="M5 12h14" />
                              </svg>
                            )}
                          </button>
                        </th>
                        <th className="px-2 py-3.5 w-10 text-center">No</th>
                        <th className="px-4 py-3.5">Nama &amp; Email</th>
                        <th className="px-4 py-3.5">Username</th>
                        <th className="px-4 py-3.5 text-center">Jenis Kelamin</th>
                        {accountTab === 'guru' && (
                          <th className="px-4 py-3.5 text-center">Kode Guru</th>
                        )}
                        <th className="px-4 py-3.5">{accountTab === 'siswa' ? 'NISN / Kelas' : accountTab === 'guru' ? 'NIP / Jabatan' : 'No. HP'}</th>
                        {accountTab !== 'guru' && (
                          <th className="px-4 py-3.5">{accountTab === 'wali' ? 'Siswa Terhubung' : 'Wali Murid Terhubung'}</th>
                        )}
                        <th className="px-4 py-3.5 text-center">Status</th>
                        <th className="px-5 py-3.5 text-center">Aksi</th>
                      </tr>
                    </thead>
                    <tbody className="divide-y divide-slate-100">
                      {accountsLoading ? (
                        <tr><td colSpan={9} className="px-5 py-10 text-center text-slate-400">Memuat data akun...</td></tr>
                      ) : filteredAccounts.length === 0 ? (
                        <tr><td colSpan={9} className="px-5 py-10 text-center text-slate-400">Tidak ada akun yang cocok dengan pencarian/filter.</td></tr>
                      ) : filteredAccounts.map((u, idx) => {
                        const isSelected = selectedAccountIds.includes(u.id);
                        return (
                        <tr key={u.id} className={`transition ${isSelected ? 'bg-blue-50/45' : 'hover:bg-slate-50/70'}`}>
                          <td className="pl-4 pr-2 py-3.5 text-center">
                            <button
                              type="button"
                              onClick={() => toggleSelectAccount(u.id)}
                              aria-label={`Pilih ${u.name}`}
                              className={`w-[18px] h-[18px] rounded-md border-[1.5px] inline-flex items-center justify-center transition cursor-pointer align-middle ${
                                isSelected
                                  ? 'bg-blue-600 border-blue-600 text-white shadow-2xs'
                                  : 'bg-white border-slate-300 hover:border-blue-400'
                              }`}
                            >
                              {isSelected && (
                                <svg className="w-3 h-3" fill="none" stroke="currentColor" strokeWidth="3" viewBox="0 0 24 24">
                                  <path strokeLinecap="round" strokeLinejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                              )}
                            </button>
                          </td>
                          <td className="px-2 py-3.5 text-center font-semibold text-slate-500 tabular-nums">{idx + 1}</td>
                          <td className="px-4 py-3.5">
                            <p className="font-bold text-slate-900">{u.name}</p>
                            <p className="text-[11px] text-slate-500">{u.email}</p>
                          </td>
                          <td className="px-4 py-3.5 font-mono text-slate-700 font-semibold">{u.username}</td>
                          <td className="px-4 py-3.5 text-center">
                            <span className={`inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold ${
                              u.gender === 'P'
                                ? 'bg-pink-50 text-pink-700 border border-pink-200/70'
                                : 'bg-sky-50 text-sky-700 border border-sky-200/70'
                            }`}>
                              {u.gender === 'P' ? 'Perempuan' : 'Laki-laki'}
                            </span>
                          </td>
                          {accountTab === 'guru' && (
                            <td className="px-4 py-3.5 text-center">
                              {u.internal_code ? (
                                <span className="inline-flex items-center px-2.5 py-0.5 rounded-md bg-indigo-50 text-indigo-700 font-mono text-[11px] font-bold border border-indigo-200/70">
                                  {u.internal_code}
                                </span>
                              ) : (
                                <span className="text-slate-400 text-[11px]">-</span>
                              )}
                            </td>
                          )}
                          <td className="px-4 py-3.5">
                            {accountTab === 'siswa' && (
                              <div>
                                <p className="font-mono text-slate-700">{u.nisn}</p>
                                <span className={`inline-block mt-0.5 px-2 py-0.5 rounded-md text-[10px] font-bold ${
                                  u.class_group_id
                                    ? 'bg-blue-50 text-blue-700'
                                    : 'bg-slate-100 text-slate-500 italic'
                                }`}>{u.class_name}</span>
                              </div>
                            )}
                            {accountTab === 'guru' && (
                              <div>
                                <p className="font-mono text-slate-700">{u.nip}</p>
                                <p className="text-[11px] text-slate-500">{u.display_title}</p>
                              </div>
                            )}
                            {accountTab === 'wali' && <span className="text-slate-700">{u.phone}</span>}
                          </td>
                          {accountTab !== 'guru' && (
                            <td className="px-4 py-3.5">
                              <div className="flex flex-wrap gap-1.5">
                                {accountTab === 'wali' ? (
                                  (u.linked_students || []).length > 0 ? u.linked_students.map((st) => (
                                    <span key={st.id} className="px-2 py-0.5 rounded-lg bg-indigo-50 text-indigo-700 border border-indigo-100 text-[10px] font-bold">
                                      {st.name} • {st.class_name}
                                    </span>
                                  )) : <span className="text-slate-400 text-[11px]">Belum tertaut</span>
                                ) : (
                                  (u.linked_parents || []).length > 0 ? u.linked_parents.map((pr) => (
                                    <span key={pr.id} className="px-2 py-0.5 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-100 text-[10px] font-bold">
                                      {pr.name} ({pr.relationship})
                                    </span>
                                  )) : <span className="text-slate-400 text-[11px]">Belum tertaut</span>
                                )}
                              </div>
                            </td>
                          )}
                          <td className="px-4 py-3.5 text-center">
                            <button
                              type="button"
                              onClick={() => handleToggleAccountActive(u)}
                              title="Klik untuk ubah status Aktif/Nonaktif"
                              className={`inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold border transition cursor-pointer ${
                                u.is_active
                                  ? 'bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-emerald-100'
                                  : 'bg-rose-50 text-rose-700 border-rose-200 hover:bg-rose-100'
                              }`}
                            >
                              <span className={`w-1.5 h-1.5 rounded-full ${u.is_active ? 'bg-emerald-500' : 'bg-rose-500'}`}></span>
                              <span>{u.is_active ? 'Aktif' : 'Nonaktif'}</span>
                            </button>
                          </td>
                          <td className="px-5 py-3.5 text-center whitespace-nowrap">
                            <div className="inline-flex items-center justify-center gap-1.5">
                              <button
                                type="button"
                                onClick={() => openEditAccountModal(u)}
                                title="Edit Akun"
                                aria-label="Edit Akun"
                                className="w-8 h-8 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 inline-flex items-center justify-center transition cursor-pointer"
                              >
                                <svg className="w-4 h-4" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                  <path strokeLinecap="round" strokeLinejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" />
                                  <path strokeLinecap="round" strokeLinejoin="round" d="M19.5 7.125L16.862 4.487" />
                                </svg>
                              </button>
                              <button
                                type="button"
                                onClick={() => handleDeleteAccount(u)}
                                title="Hapus Akun"
                                aria-label="Hapus Akun"
                                className="w-8 h-8 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 inline-flex items-center justify-center transition cursor-pointer"
                              >
                                <Icons.Trash className="w-4 h-4" />
                              </button>
                            </div>
                          </td>
                        </tr>
                        );
                      })}
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          )}

          {/* ======================================================= */}
          {/* PANEL MANAJEMEN KELAS & JURUSAN                         */}
          {/* ======================================================= */}
          {activeMenu === 'kelas' && !detailClassSlug && (
            <div className="flex flex-col gap-5 w-full lg:h-[calc(100vh-4rem)] lg:overflow-hidden">
              <div className="relative overflow-hidden shrink-0 bg-gradient-to-br from-white via-[#eff6ff] to-[#dbeafe] text-slate-900 rounded-3xl p-4 sm:p-6 lg:px-7 lg:py-4 lg:min-h-[188px] flex flex-col lg:flex-row justify-between items-center gap-4 lg:gap-6 shadow-sm border border-blue-200/70">
                {/* Elemen dekoratif selaras palet maskot kelas vokasi (Biru, Kuning, Ungu, Krem) */}
                <div className="pointer-events-none absolute -top-12 right-14 w-32 h-32 rounded-full border-[10px] border-blue-200/50"></div>
                <div className="pointer-events-none absolute -bottom-14 right-44 w-36 h-36 rounded-full bg-purple-200/30 blur-xl"></div>
                <div className="pointer-events-none absolute -top-10 left-1/3 w-36 h-36 rounded-full bg-amber-200/25 blur-2xl"></div>
                <svg className="pointer-events-none absolute inset-0 w-full h-full opacity-[0.2]" xmlns="http://www.w3.org/2000/svg">
                  <defs>
                    <pattern id="kelasHeroDots" width="24" height="24" patternUnits="userSpaceOnUse">
                      <circle cx="2" cy="2" r="1.2" fill="#93c5fd" />
                    </pattern>
                  </defs>
                  <rect width="100%" height="100%" fill="url(#kelasHeroDots)" />
                </svg>
                {/* Sparkles */}
                <svg className="hidden md:block pointer-events-none absolute top-5 right-[270px] w-4 h-4 text-amber-400" viewBox="0 0 24 24" fill="currentColor">
                  <path d="M12 2l2.2 6.8L21 11l-6.8 2.2L12 20l-2.2-6.8L3 11l6.8-2.2L12 2z" />
                </svg>
                <svg className="hidden md:block pointer-events-none absolute bottom-5 right-[290px] w-3 h-3 text-purple-400/80" viewBox="0 0 24 24" fill="currentColor">
                  <path d="M12 2l2.2 6.8L21 11l-6.8 2.2L12 20l-2.2-6.8L3 11l6.8-2.2L12 2z" />
                </svg>

                <div className="relative z-10 flex-1 min-w-0">
                  <div className="flex flex-wrap items-center gap-2 mb-2">
                    <span className="inline-flex items-center gap-1.5 bg-blue-100/80 border border-blue-200/80 text-[11px] font-bold px-3 py-1 rounded-full text-blue-700">
                      <span className="w-2 h-2 rounded-full bg-amber-400"></span>
                      SMK Mutuharjo E-Learning • {clsData.academic_year}
                    </span>
                    <span className="hidden sm:inline-flex items-center text-[10px] font-bold px-2 py-0.5 rounded-full bg-blue-50 text-blue-600 border border-blue-200/70">Rombel</span>
                    <span className="hidden sm:inline-flex items-center text-[10px] font-bold px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200/70">Wali Kelas</span>
                    <span className="hidden sm:inline-flex items-center text-[10px] font-bold px-2 py-0.5 rounded-full bg-purple-50 text-purple-700 border border-purple-200/70">Jadwal</span>
                  </div>
                  <h2 className="text-xl md:text-2xl font-extrabold tracking-tight text-slate-900">Manajemen Kelas &amp; Jurusan</h2>
                  <p className="text-xs text-slate-600 mt-1 max-w-xl">Kelola rombel, wali kelas, anggota siswa, dan tautkan jadwal pelajaran mingguan.</p>

                  <div className="flex flex-wrap items-center gap-2 sm:gap-2.5 mt-3.5">
                    <a
                      href="/admin/kelas/ekspor"
                      className="bg-white hover:bg-blue-50 text-slate-700 hover:text-blue-700 border border-slate-200 hover:border-blue-200 rounded-xl px-3 sm:px-4 py-2 text-[11px] sm:text-xs font-bold transition inline-flex items-center justify-center gap-1.5 shadow-2xs whitespace-nowrap"
                    >
                      <svg className="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" strokeWidth="2.2" viewBox="0 0 24 24">
                        <path strokeLinecap="round" strokeLinejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                      </svg>
                      <span>Ekspor Data</span>
                    </a>
                    <a
                      href="/admin/kelas/template"
                      className="bg-white hover:bg-amber-50 text-slate-700 hover:text-amber-700 border border-slate-200 hover:border-amber-200 rounded-xl px-3 sm:px-4 py-2 text-[11px] sm:text-xs font-bold transition inline-flex items-center justify-center gap-1.5 shadow-2xs whitespace-nowrap"
                    >
                      <svg className="w-3.5 h-3.5 shrink-0 text-amber-600" fill="none" stroke="currentColor" strokeWidth="2.2" viewBox="0 0 24 24">
                        <path strokeLinecap="round" strokeLinejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                      </svg>
                      <span>Template (.xlsx)</span>
                    </a>
                    <button
                      type="button"
                      onClick={openImportClassModal}
                      className="bg-white hover:bg-blue-50 text-slate-700 hover:text-blue-700 border border-slate-200 hover:border-blue-200 rounded-xl px-3 sm:px-4 py-2 text-[11px] sm:text-xs font-bold transition cursor-pointer inline-flex items-center justify-center gap-1.5 shadow-2xs whitespace-nowrap"
                    >
                      <svg className="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" strokeWidth="2.2" viewBox="0 0 24 24">
                        <path strokeLinecap="round" strokeLinejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                      </svg>
                      <span>Impor Data</span>
                    </button>
                    <button
                      type="button"
                      onClick={() => {
                        setNewClassForm({
                          grade_level_id: clsData.grade_levels[0]?.id || '',
                          concentration_id: clsData.concentrations[0]?.id || '',
                          name: '',
                          capacity: 36,
                          homeroom_teacher_id: '',
                        });
                        setAddClassModalOpen(true);
                      }}
                      className="w-full sm:w-auto px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-sm shadow-blue-600/20 transition cursor-pointer shrink-0 text-center"
                    >
                      + Tambah Kelas Baru
                    </button>
                  </div>
                </div>

                {/* Maskot Manajemen Kelas Vokasi */}
                <div className="relative z-10 w-full md:w-[225px] max-w-[225px] md:mr-24 shrink-0 flex items-center justify-center">
                  <div className="pointer-events-none absolute inset-x-5 bottom-0 h-5 rounded-full bg-blue-900/15 blur-lg"></div>
                  <img
                    src="/media/maskot-manajemen-kelas"
                    alt="Maskot Manajemen Kelas & Jurusan Vokasi"
                    className="relative z-10 w-full h-auto max-h-[164px] object-contain drop-shadow-[0_10px_18px_rgba(30,64,175,0.18)] hover:scale-[1.03] transition-transform duration-300 select-none pointer-events-none"
                  />
                </div>
              </div>

              {/* Filter Bar */}
              <div className="relative z-20 shrink-0 bg-white rounded-2xl border border-slate-200 p-4 shadow-xs flex flex-wrap items-center justify-between gap-3">
                <div className="flex flex-wrap items-center gap-2">
                  <ModernSelect
                    value={clsGradeFilter}
                    onChange={(val) => setClsGradeFilter(val)}
                    className="w-36"
                    options={[
                      { value: 'all', label: 'Semua Tingkat' },
                      { value: 'X', label: 'Kelas X' },
                      { value: 'XI', label: 'Kelas XI' },
                      { value: 'XII', label: 'Kelas XII' },
                    ]}
                  />
                  <ModernSelect
                    value={clsMajorFilter}
                    onChange={(val) => setClsMajorFilter(val)}
                    className="w-40"
                    options={[
                      { value: 'all', label: 'Semua Jurusan' },
                      ...['RPL', 'TJKT', 'TE', 'TP', 'TO', 'TM'].map((m) => ({ value: m, label: m })),
                    ]}
                  />
                </div>
                <input
                  type="text"
                  value={clsSearch}
                  onChange={(e) => setClsSearch(e.target.value)}
                  placeholder="Cari kelas atau wali kelas..."
                  className="w-full sm:w-64 px-3.5 py-2 rounded-xl border border-slate-200 text-xs text-slate-800"
                />
              </div>

              {/* Grid Kartu Kelas (Scrollable Area) */}
              <div className="smk-thin-scroll lg:flex-1 lg:min-h-0 lg:overflow-y-auto pr-1 pb-2">
                {clsLoading ? (
                  <div className="bg-white rounded-2xl border border-slate-200 p-10 text-center text-xs text-slate-400">Memuat data kelas...</div>
                ) : filteredClasses.length === 0 ? (
                  <div className="bg-white rounded-2xl border border-slate-200 p-10 text-center text-xs text-slate-400">Tidak ada kelas yang cocok dengan filter.</div>
                ) : (
                  <div className="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
                  {filteredClasses.map((cls) => (
                    <div key={cls.id} className="bg-white rounded-2xl border border-slate-200 hover:border-blue-300 shadow-xs hover:shadow-md transition-all p-5 flex flex-col gap-4">
                      <div className="flex items-start justify-between gap-2">
                        <div>
                          <div className="flex items-center gap-2">
                            <h3 className="text-lg font-extrabold text-slate-900">{cls.name}</h3>
                            <span className="px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 border border-blue-100 text-[10px] font-bold">{cls.concentration_code}</span>
                          </div>
                          <p className="text-[11px] text-slate-500 mt-0.5">{cls.concentration_name}</p>
                        </div>
                        <span className="px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 text-[10px] font-bold shrink-0">{cls.academic_year}</span>
                      </div>

                      <div className="p-3 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between gap-2 text-xs">
                        <div className="min-w-0">
                          <p className="text-[10px] font-bold uppercase tracking-wider text-slate-400">Wali Kelas</p>
                          <p className="font-bold text-slate-800 truncate">{cls.homeroom_teacher_name || 'Belum diatur'}</p>
                        </div>
                        <button
                          type="button"
                          onClick={() => openClassDetailPage(cls)}
                          className="px-2.5 py-1.5 rounded-lg bg-white border border-slate-200 text-blue-600 hover:bg-blue-50 font-bold text-[11px] shrink-0 cursor-pointer"
                        >
                          Atur Wali Kelas
                        </button>
                      </div>

                      <div className="grid grid-cols-2 gap-2.5 text-center text-xs">
                        <div className="p-2.5 rounded-xl bg-blue-50/60 border border-blue-100">
                          <p className="text-[10px] font-bold text-blue-600 uppercase">Anggota</p>
                          <p className="font-extrabold text-slate-900 mt-0.5">{cls.student_count} Siswa</p>
                        </div>
                        <div className="p-2.5 rounded-xl bg-emerald-50/60 border border-emerald-100">
                          <p className="text-[10px] font-bold text-emerald-700 uppercase">Jadwal</p>
                          <p className="font-extrabold text-slate-900 mt-0.5 truncate" title={cls.timetable_package_name || ''}>
                            {cls.timetable_package_name ? `${cls.schedule_count} Sesi` : `${cls.schedule_count} Sesi`}
                          </p>
                        </div>
                      </div>

                      {cls.timetable_package_name && (
                        <div className="px-3 py-1.5 rounded-lg bg-indigo-50 border border-indigo-100 text-[10px] font-bold text-indigo-700 truncate">
                          Paket: {cls.timetable_package_name}
                        </div>
                      )}

                      <div className="mt-auto">
                        <button
                          type="button"
                          onClick={() => openClassDetailPage(cls)}
                          className="w-full py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs transition cursor-pointer"
                        >
                          Kelola Kelas
                        </button>
                      </div>
                    </div>
                  ))}
                  </div>
                )}
              </div>
            </div>
          )}

          {/* ======================================================= */}
          {/* HALAMAN DETAIL KELAS PENUH (/admin/kelas/{slug})        */}
          {/* ======================================================= */}
          {activeMenu === 'kelas' && detailClassSlug && (() => {
            if (clsLoading && !detailClassObj) {
              return (
                <div className="bg-white rounded-3xl border border-slate-200 p-12 text-center text-xs text-slate-400">
                  Memuat detail kelas...
                </div>
              );
            }
            if (!detailClassObj) {
              return (
                <div className="bg-white rounded-3xl border border-slate-200 p-12 text-center space-y-3 text-xs">
                  <p className="text-base font-extrabold text-slate-800">Kelas tidak ditemukan</p>
                  <button type="button" onClick={closeClassDetailPage} className="px-4 py-2 rounded-xl bg-blue-600 text-white font-bold cursor-pointer">
                    ← Kembali ke Daftar Kelas
                  </button>
                </div>
              );
            }

            const clsStudents = (detailClassObj.students || []).filter((st) => {
              const q = detailStudentSearch.trim().toLowerCase();
              if (!q) return true;
              return [st.name, st.nisn, st.username, st.email]
                .filter(Boolean)
                .some((v) => String(v).toLowerCase().includes(q));
            });
            const allChecked = clsStudents.length > 0 && clsStudents.every((s) => checkedDetailStudentIds.includes(s.id));
            const activePkg = detailClassObj.timetable_package || null;
            const pkgCols = activePkg
              ? sortColumnsChrono(Array.isArray(activePkg.columns) && activePkg.columns.length > 0 ? activePkg.columns : DEFAULT_TIMETABLE_COLUMNS)
              : [];

            return (
              <div className="flex flex-col gap-5 w-full">
                {/* 1. Header Halaman Detail Kelas */}
                <div className="bg-gradient-to-br from-[#0b1b3f] via-[#12337d] to-[#1d4ed8] text-white rounded-3xl px-7 py-6 shadow-sm space-y-4 print:hidden">
                  <button
                    type="button"
                    onClick={closeClassDetailPage}
                    className="inline-flex items-center gap-1.5 text-xs font-extrabold text-blue-700 bg-white hover:bg-blue-50 px-3.5 py-2 rounded-xl shadow-xs transition cursor-pointer"
                  >
                    ← Kembali ke Daftar Kelas
                  </button>
                  <div className="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div>
                      <div className="flex flex-wrap items-center gap-2 mb-1.5">
                        <span className="px-2.5 py-0.5 rounded-full bg-white/15 border border-white/25 text-[11px] font-bold text-blue-50">
                          {detailClassObj.concentration_name}
                        </span>
                        <span className="px-2.5 py-0.5 rounded-full bg-emerald-400/20 border border-emerald-300/30 text-[11px] font-bold text-emerald-100">
                          TA {detailClassObj.academic_year}
                        </span>
                      </div>
                      <h2 className="text-2xl sm:text-3xl font-extrabold tracking-tight">
                        Kelola Kelas {detailClassObj.name}
                      </h2>
                    </div>
                    <button
                      type="button"
                      onClick={() => {
                        setEditClassForm({
                          name: detailClassObj.name || '',
                          capacity: detailClassObj.capacity || 36,
                          grade_level_id: detailClassObj.grade_level_id || '',
                          concentration_id: detailClassObj.concentration_id || '',
                        });
                        setEditClassModalOpen(true);
                      }}
                      className="px-4 py-2.5 rounded-xl bg-white text-blue-700 hover:bg-blue-50 font-bold text-xs shadow-sm transition cursor-pointer shrink-0"
                    >
                      Edit Info Kelas
                    </button>
                  </div>
                </div>

                {/* 3 Kartu Ringkasan Sejajar */}
                <div className="grid grid-cols-1 md:grid-cols-3 gap-4 print:hidden">
                  {/* Kartu Wali Kelas */}
                  <div className="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs flex flex-col justify-between gap-3">
                    <div>
                      <p className="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Wali Kelas</p>
                      <p className="text-base font-extrabold text-slate-900 mt-1 truncate">
                        {detailClassObj.homeroom_teacher_name || 'Belum diatur'}
                      </p>
                      <p className="text-[11px] text-slate-500 font-mono mt-0.5">
                        NIP/NBM: {detailClassObj.homeroom_teacher_nip || '-'}
                      </p>
                    </div>
                    <button
                      type="button"
                      onClick={() => setHomeroomModalOpen(true)}
                      className="self-start px-3.5 py-2 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 text-xs font-bold transition cursor-pointer"
                    >
                      Ganti Wali Kelas
                    </button>
                  </div>

                  {/* Kartu Anggota Kelas */}
                  <div className="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs flex flex-col justify-between gap-3">
                    <div>
                      <p className="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Anggota Kelas</p>
                      <p className="text-2xl font-extrabold text-slate-900 mt-1">
                        {detailClassObj.student_count} <span className="text-sm font-bold text-slate-500">Siswa</span>
                      </p>
                      <p className="text-[11px] text-slate-500 mt-0.5">
                        Kapasitas rombel: {detailClassObj.capacity} siswa
                      </p>
                    </div>
                  </div>

                  {/* Kartu Jadwal Pelajaran Aktif */}
                  <div className="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs flex flex-col justify-between gap-3">
                    <div>
                      <p className="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Jadwal Pelajaran Aktif</p>
                      <p className={`text-base font-extrabold mt-1 truncate ${activePkg ? 'text-slate-900' : 'text-amber-600'}`}>
                        {activePkg ? activePkg.name : 'Belum diatur'}
                      </p>
                      <p className="text-[11px] text-slate-500 mt-0.5">
                        {activePkg ? `${activePkg.slot_count} sesi • ${(activePkg.days_filled || []).length} hari` : 'Pilih paket jadwal dari menu Jadwal Pelajaran'}
                      </p>
                    </div>
                  </div>
                </div>

                {/* 2. Daftar Siswa Kelas (Tabel Lengkap & Aksi Massal) */}
                <div className="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 space-y-4 print:hidden">
                  <div className="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-3">
                    <div>
                      <h3 className="text-base font-extrabold text-slate-900">Daftar Siswa {detailClassObj.name}</h3>
                      <p className="text-[11px] text-slate-500">Centang siswa untuk aksi massal pindah kelas, atau kelola per baris.</p>
                    </div>
                    <div className="flex flex-wrap items-center gap-2 w-full lg:w-auto">
                      <input
                        type="text"
                        value={detailStudentSearch}
                        onChange={(e) => setDetailStudentSearch(e.target.value)}
                        placeholder="Cari Nama / NISN / Username..."
                        className="flex-1 lg:w-56 px-3.5 py-2 rounded-xl border border-slate-200 text-xs text-slate-800"
                      />
                      <button
                        type="button"
                        onClick={() => {
                          setActiveClassId(detailClassObj.id);
                          setSelectedStudentIdsForClass([]);
                          setClassStudentSearch('');
                          setAddStudentToClassOpen(true);
                        }}
                        className="px-3.5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold cursor-pointer shrink-0"
                      >
                        + Tambah Siswa ke Kelas
                      </button>
                      <button
                        type="button"
                        onClick={() => {
                          setDetailClassSlug(null);
                          setAccountTab('siswa');
                          handleSwitchMenu('akun', 'Membuka Manajemen Akun Siswa...');
                          setTimeout(() => setImportAccModalOpen(true), 180);
                        }}
                        className="bg-white hover:bg-blue-50 text-slate-700 hover:text-blue-700 border border-slate-200 hover:border-blue-200 rounded-xl px-4 py-2 text-xs font-bold transition cursor-pointer inline-flex items-center gap-1.5 shadow-2xs shrink-0"
                      >
                        <svg className="w-3.5 h-3.5" fill="none" stroke="currentColor" strokeWidth="2.2" viewBox="0 0 24 24">
                          <path strokeLinecap="round" strokeLinejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                        </svg>
                        <span>Impor Siswa (.xlsx)</span>
                      </button>
                      <a
                        href={`/admin/akun/cetak-kartu?role=siswa&class_id=${detailClassObj.id}`}
                        className="bg-white hover:bg-blue-50 text-slate-700 hover:text-blue-700 border border-slate-200 hover:border-blue-200 rounded-xl px-3.5 py-2 text-xs font-bold transition inline-flex items-center gap-1.5 shadow-2xs shrink-0"
                      >
                        <svg className="w-3.5 h-3.5" fill="none" stroke="currentColor" strokeWidth="2.2" viewBox="0 0 24 24">
                          <path strokeLinecap="round" strokeLinejoin="round" d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2M6 14h12v8H6v-8z" />
                        </svg>
                        <span>Cetak Kartu Akun</span>
                      </a>
                    </div>
                  </div>

                  {/* Bar Aksi Massal */}
                  {checkedDetailStudentIds.length > 0 && (
                    <div className="p-3 rounded-xl bg-blue-50 border border-blue-200 flex flex-wrap items-center justify-between gap-2 text-xs">
                      <p className="font-bold text-blue-800">
                        {checkedDetailStudentIds.length} siswa dipilih
                      </p>
                      <div className="flex items-center gap-2">
                        <button
                          type="button"
                          onClick={() => {
                            const other = (clsData.classes || []).find((c) => c.id !== detailClassObj.id);
                            setMoveStudentsModal({
                              studentIds: [...checkedDetailStudentIds],
                              targetClassId: other ? String(other.id) : '',
                            });
                          }}
                          className="px-3.5 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-bold cursor-pointer"
                        >
                          Pindah Kelas Terpilih
                        </button>
                        <button
                          type="button"
                          onClick={() => setCheckedDetailStudentIds([])}
                          className="px-3 py-1.5 rounded-lg bg-white border border-blue-200 text-blue-700 font-bold cursor-pointer"
                        >
                          Batal Pilih
                        </button>
                      </div>
                    </div>
                  )}

                  <div className="smk-thin-scroll overflow-x-auto border border-slate-200 rounded-2xl">
                    <table className="w-full text-left border-collapse text-xs min-w-[760px]">
                      <thead>
                        <tr className="bg-slate-50 border-b border-slate-200 text-[10px] uppercase tracking-wider text-slate-500 font-bold">
                          <th className="px-4 py-3 w-10">
                            <input
                              type="checkbox"
                              checked={allChecked}
                              onChange={() =>
                                setCheckedDetailStudentIds(
                                  allChecked ? [] : clsStudents.map((s) => s.id)
                                )
                              }
                            />
                          </th>
                          <th className="px-3 py-3 w-12 text-center">No</th>
                          <th className="px-4 py-3">Nama Lengkap &amp; Email</th>
                          <th className="px-3 py-3 w-[130px]">NISN</th>
                          <th className="px-3 py-3 w-[130px]">Username</th>
                          <th className="px-3 py-3">Wali Murid Terhubung</th>
                          <th className="px-4 py-3 text-center w-[190px]">Aksi</th>
                        </tr>
                      </thead>
                      <tbody className="divide-y divide-slate-100">
                        {clsStudents.length === 0 ? (
                          <tr>
                            <td colSpan={7} className="px-4 py-10 text-center text-slate-400">
                              Belum ada siswa di kelas {detailClassObj.name}.
                            </td>
                          </tr>
                        ) : clsStudents.map((st, idx) => {
                          const checked = checkedDetailStudentIds.includes(st.id);
                          const parents = Array.isArray(st.parents) ? st.parents : [];
                          return (
                            <tr key={st.id} className={`hover:bg-slate-50/70 ${checked ? 'bg-blue-50/40' : ''}`}>
                              <td className="px-4 py-3">
                                <input
                                  type="checkbox"
                                  checked={checked}
                                  onChange={() =>
                                    setCheckedDetailStudentIds((prev) =>
                                      checked ? prev.filter((id) => id !== st.id) : [...prev, st.id]
                                    )
                                  }
                                />
                              </td>
                              <td className="px-3 py-3 text-center text-slate-500 font-semibold">{idx + 1}</td>
                              <td className="px-4 py-3">
                                <p className="font-bold text-slate-900">{st.name}</p>
                                <p className="text-[11px] text-slate-500">{st.email || '-'}</p>
                              </td>
                              <td className="px-3 py-3 font-mono text-slate-700">{st.nisn}</td>
                              <td className="px-3 py-3 font-mono text-slate-700">{st.username}</td>
                              <td className="px-3 py-3">
                                {parents.length > 0 ? (
                                  <div className="flex flex-wrap gap-1">
                                    {parents.map((pn, pi) => (
                                      <span key={pi} className="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold">
                                        {pn}
                                      </span>
                                    ))}
                                  </div>
                                ) : (
                                  <span className="text-[11px] text-slate-400 italic">Belum tertaut</span>
                                )}
                              </td>
                              <td className="px-4 py-3.5 text-center">
                                <div className="inline-flex items-center justify-center gap-1.5">
                                  <button
                                    type="button"
                                    onClick={() => {
                                      const other = (clsData.classes || []).find((c) => c.id !== detailClassObj.id);
                                      setMoveStudentsModal({
                                        studentIds: [st.id],
                                        targetClassId: other ? String(other.id) : '',
                                      });
                                    }}
                                    className="px-2.5 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 font-bold text-[11px] cursor-pointer"
                                  >
                                    Pindah Kelas
                                  </button>
                                  <button
                                    type="button"
                                    onClick={() => handleRemoveDetailStudent(st.id)}
                                    className="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-[11px] cursor-pointer"
                                  >
                                    Keluarkan
                                  </button>
                                </div>
                              </td>
                            </tr>
                          );
                        })}
                      </tbody>
                    </table>
                  </div>
                </div>

                {/* 3. Matriks Jadwal Pelajaran Mingguan Kelas */}
                <div className="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 space-y-4">
                  <div className="flex flex-col md:flex-row justify-between items-start md:items-center gap-3">
                    <div>
                      <h3 className="text-base font-extrabold text-slate-900">
                        Jadwal Pelajaran Mingguan Kelas {detailClassObj.name}
                      </h3>
                      <p className="text-[11px] text-slate-500">
                        {activePkg
                          ? `${activePkg.name} • ${activePkg.semester_label}${activePkg.effective_date ? ` • Mulai ${activePkg.effective_date}` : ''}`
                          : 'Belum ada paket jadwal yang diterapkan pada kelas ini.'}
                      </p>
                    </div>
                    <div className="flex flex-wrap items-center gap-2 print:hidden">
                      {activePkg && (
                        <>
                          <button
                            type="button"
                            onClick={() => window.print()}
                            className="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold cursor-pointer"
                          >
                            Cetak Jadwal
                          </button>
                          <button
                            type="button"
                            onClick={() => {
                              setDetailClassSlug(null);
                              handleSwitchMenu('jadwal');
                              setTimeout(() => openPkgEditorForPackage(activePkg), 150);
                            }}
                            className="px-3.5 py-2 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 text-xs font-bold cursor-pointer"
                          >
                            Edit di Jadwal Pelajaran
                          </button>
                        </>
                      )}
                      <button
                        type="button"
                        onClick={() => {
                          setApplyPkgClassId(detailClassObj.id);
                          setSelectedApplyPkgId(detailClassObj.timetable_package_id ? String(detailClassObj.timetable_package_id) : (clsData.timetable_packages[0]?.id ? String(clsData.timetable_packages[0].id) : ''));
                        }}
                        className="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold cursor-pointer"
                      >
                        Atur / Ganti Paket Jadwal
                      </button>
                    </div>
                  </div>

                  {!activePkg ? (
                    <div className="border border-dashed border-slate-300 rounded-2xl p-10 text-center space-y-2 text-xs">
                      <p className="font-bold text-slate-700">Belum ada jadwal diterapkan pada {detailClassObj.name}</p>
                      <p className="text-slate-500">Klik <b>Atur / Ganti Paket Jadwal</b> untuk memilih paket dari menu Jadwal Pelajaran.</p>
                    </div>
                  ) : (
                    <div className="smk-thin-scroll overflow-x-auto border border-slate-200 rounded-2xl pb-1">
                      <table className="w-full table-fixed border-collapse text-[10px]">
                        <colgroup>
                          <col style={ { width: '58px' } } />
                          {pkgCols.map((col) => (
                            <col
                              key={`cg-${col.id}`}
                              style={col.type === 'break' ? { width: '28px' } : undefined}
                            />
                          ))}
                        </colgroup>
                        <thead>
                          <tr className="bg-blue-600 text-white">
                            <th className="border border-blue-500 px-1 py-2 font-extrabold uppercase tracking-wider w-[56px] text-[9px]">HARI</th>
                            {pkgCols.map((col) => (
                              <th
                                key={col.id}
                                className={`border px-0.5 py-1.5 text-center ${col.type === 'break' ? 'bg-amber-600 border-amber-500 w-[28px]' : 'border-blue-500'}`}
                              >
                                {col.type === 'break' ? (
                                  <div className="text-[8px] font-extrabold leading-tight">IST</div>
                                ) : (
                                  <>
                                    <div className="font-extrabold text-[9px] truncate">Jam {col.label}</div>
                                    <div className="text-[8px] text-blue-100 font-mono tracking-tighter truncate">{col.start}–{col.end}</div>
                                  </>
                                )}
                              </th>
                            ))}
                          </tr>
                        </thead>
                        <tbody>
                          {TIMETABLE_DAYS.map((day, dayIdx) => {
                            const daySlots = (activePkg.slots || []).filter((s) => s.day_of_week === day);
                            return (
                              <tr key={day}>
                                <td className="border border-slate-300 bg-slate-100 font-extrabold text-slate-800 px-1 py-2 text-center uppercase text-[9px]">
                                  {day}
                                </td>
                                {renderDynamicMatrixRowCells(pkgCols, day, dayIdx, daySlots, false, true)}
                              </tr>
                            );
                          })}
                        </tbody>
                      </table>
                    </div>
                  )}
                </div>
              </div>
            );
          })()}

          {/* ======================================================= */}
          {/* PANEL JADWAL PELAJARAN (GENERATOR PAKET MATRIKS)        */}
          {/* ======================================================= */}
          {activeMenu === 'jadwal' && (
            <div className="flex flex-col gap-5 w-full lg:h-[calc(100vh-4rem)] lg:overflow-hidden">
              <div className="relative overflow-hidden shrink-0 bg-gradient-to-br from-white via-[#eff6ff] to-[#dbeafe] text-slate-900 rounded-3xl p-4 sm:p-6 lg:px-7 lg:py-4 lg:min-h-[188px] flex flex-col lg:flex-row justify-between items-center gap-4 lg:gap-6 shadow-sm border border-blue-200/70 print:hidden">
                {/* Elemen dekoratif selaras palet maskot jadwal (Biru, Kuning, Ungu, Krem) */}
                <div className="pointer-events-none absolute -top-12 right-16 w-32 h-32 rounded-full border-[10px] border-blue-200/50"></div>
                <div className="pointer-events-none absolute -bottom-14 right-48 w-36 h-36 rounded-full bg-purple-200/30 blur-xl"></div>
                <div className="pointer-events-none absolute -top-10 left-1/3 w-36 h-36 rounded-full bg-amber-200/25 blur-2xl"></div>
                <svg className="pointer-events-none absolute inset-0 w-full h-full opacity-[0.2]" xmlns="http://www.w3.org/2000/svg">
                  <defs>
                    <pattern id="jadwalHeroDots" width="24" height="24" patternUnits="userSpaceOnUse">
                      <circle cx="2" cy="2" r="1.2" fill="#93c5fd" />
                    </pattern>
                  </defs>
                  <rect width="100%" height="100%" fill="url(#jadwalHeroDots)" />
                </svg>
                {/* Sparkles */}
                <svg className="hidden md:block pointer-events-none absolute top-5 right-[360px] w-4 h-4 text-amber-400" viewBox="0 0 24 24" fill="currentColor">
                  <path d="M12 2l2.2 6.8L21 11l-6.8 2.2L12 20l-2.2-6.8L3 11l6.8-2.2L12 2z" />
                </svg>
                <svg className="hidden md:block pointer-events-none absolute bottom-5 right-[380px] w-3 h-3 text-purple-400/80" viewBox="0 0 24 24" fill="currentColor">
                  <path d="M12 2l2.2 6.8L21 11l-6.8 2.2L12 20l-2.2-6.8L3 11l6.8-2.2L12 2z" />
                </svg>

                <div className="relative z-10 flex-1 min-w-0">
                  <div className="flex flex-wrap items-center gap-2 mb-2">
                    <span className="inline-flex items-center gap-1.5 bg-blue-100/80 border border-blue-200/80 text-[11px] font-bold px-3 py-1 rounded-full text-blue-700">
                      <span className="w-2 h-2 rounded-full bg-amber-400"></span>
                      Generator Paket Jadwal Mingguan
                    </span>
                    <span className="hidden sm:inline-flex items-center text-[10px] font-bold px-2 py-0.5 rounded-full bg-blue-50 text-blue-600 border border-blue-200/70">Senin–Jumat</span>
                    <span className="hidden sm:inline-flex items-center text-[10px] font-bold px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200/70">Auto-Merge</span>
                    <span className="hidden sm:inline-flex items-center text-[10px] font-bold px-2 py-0.5 rounded-full bg-purple-50 text-purple-700 border border-purple-200/70">Sinkron Kelas</span>
                  </div>
                  <h2 className="text-xl md:text-2xl font-extrabold tracking-tight text-slate-900">Jadwal Pelajaran</h2>
                  <p className="text-xs text-slate-600 mt-1 max-w-xl">Susun paket jadwal Senin–Jumat, generate matriks otomatis, lalu terapkan manual di menu Manajemen Kelas &amp; Jurusan.</p>

                  <div className="inline-flex items-start sm:items-center gap-2 px-3.5 py-2 rounded-xl bg-amber-50/90 border border-amber-200/80 text-xs font-medium text-amber-800 mt-3">
                    <svg className="w-4 h-4 text-amber-600 shrink-0 mt-0.5 sm:mt-0" fill="none" stroke="currentColor" strokeWidth="2.2" viewBox="0 0 24 24">
                      <path strokeLinecap="round" strokeLinejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <span>
                      Pastikan sudah membuat daftar{' '}
                      <button
                        type="button"
                        onClick={() => handleSwitchMenu('mapel', 'Membuka Mata Pelajaran...')}
                        className="underline decoration-amber-600/60 underline-offset-2 font-bold text-amber-900 hover:text-amber-700 cursor-pointer"
                      >
                        Mata Pelajaran
                      </button>{' '}
                      beserta guru pengampunya sebelum menyusun paket Jadwal Pelajaran.
                    </span>
                  </div>

                  <div className="mt-3.5 flex flex-wrap items-center gap-2 sm:gap-2.5">
                    <button
                      type="button"
                      onClick={openPkgBuilder}
                      className="w-full sm:w-auto px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-sm shadow-blue-600/20 transition cursor-pointer shrink-0 flex items-center justify-center gap-1.5"
                    >
                      + Tambah Jadwal Kelas
                    </button>
                    <button
                      type="button"
                      onClick={handleOpenSchedImport}
                      className="px-3.5 py-2 rounded-xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 font-bold text-xs shadow-xs transition cursor-pointer shrink-0 flex items-center gap-1.5"
                    >
                      <svg className="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" strokeWidth="2.2" viewBox="0 0 24 24">
                        <path strokeLinecap="round" strokeLinejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                      </svg>
                      Impor
                    </button>
                    <a
                      href="/admin/jadwal/export-all"
                      className="px-3.5 py-2 rounded-xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 font-bold text-xs shadow-xs transition cursor-pointer shrink-0 flex items-center gap-1.5"
                    >
                      <svg className="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" strokeWidth="2.2" viewBox="0 0 24 24">
                        <path strokeLinecap="round" strokeLinejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                      </svg>
                      Ekspor (.xlsx)
                    </a>
                    <a
                      href="/admin/jadwal/template"
                      className="px-3.5 py-2 rounded-xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 font-bold text-xs shadow-xs transition cursor-pointer shrink-0 flex items-center gap-1.5"
                    >
                      <svg className="w-3.5 h-3.5 text-amber-600" fill="none" stroke="currentColor" strokeWidth="2.2" viewBox="0 0 24 24">
                        <path strokeLinecap="round" strokeLinejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                      </svg>
                      Template (.xlsx)
                    </a>
                  </div>
                </div>

                {/* Maskot Jadwal Pelajaran */}
                <div className="relative z-10 w-full md:w-[320px] max-w-[320px] md:-my-2 md:mr-10 shrink-0 flex items-center justify-center">
                  <div className="pointer-events-none absolute inset-x-8 bottom-1 h-5 rounded-full bg-blue-900/15 blur-lg"></div>
                  <img
                    src="/media/maskot-jadwal-pelajaran"
                    alt="Maskot Burung Hantu Menyusun Jadwal Pelajaran"
                    className="relative z-10 w-full h-auto max-h-[164px] object-contain drop-shadow-[0_10px_18px_rgba(30,64,175,0.18)] hover:scale-[1.03] transition-transform duration-300 select-none pointer-events-none"
                  />
                </div>
              </div>

              {/* Sub-tab Jadwal Pelajaran: Master Paket vs Pengajuan Jadwal Pengganti */}
              <div className="flex flex-col gap-3 lg:flex-1 lg:min-h-0">
                <div className="shrink-0 flex flex-wrap items-center justify-between gap-2 px-1">
                  <div className="flex flex-wrap items-center gap-2">
                    <button
                      type="button"
                      onClick={() => setJadwalSubTab('paket')}
                      className={`px-3.5 py-2 rounded-xl text-xs font-extrabold transition cursor-pointer ${
                        jadwalSubTab === 'paket'
                          ? 'bg-blue-600 text-white shadow-xs'
                          : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50'
                      }`}
                    >
                      Master Paket Jadwal ({(clsData.timetable_packages || []).length})
                    </button>
                    <button
                      type="button"
                      onClick={() => setJadwalSubTab('pengganti')}
                      className={`px-3.5 py-2 rounded-xl text-xs font-extrabold transition cursor-pointer inline-flex items-center gap-2 ${
                        jadwalSubTab === 'pengganti'
                          ? 'bg-blue-600 text-white shadow-xs'
                          : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50'
                      }`}
                    >
                      <span>Pengajuan Jadwal Pengganti</span>
                      {rescheduleData.pending_count > 0 && (
                        <span className={`px-2 py-0.5 rounded-full text-[10px] font-extrabold ${
                          jadwalSubTab === 'pengganti' ? 'bg-white text-blue-700' : 'bg-amber-100 text-amber-800 border border-amber-200'
                        }`}>
                          {rescheduleData.pending_count}
                        </span>
                      )}
                    </button>
                  </div>
                  <p className="text-[11px] text-slate-500">
                    {jadwalSubTab === 'paket' ? 'Klik kartu untuk membuka & mengedit matriks jadwal' : 'Setujui atau tolak pengajuan jadwal pengganti dari guru'}
                  </p>
                </div>

                {jadwalSubTab === 'pengganti' ? (
                  <div className="smk-thin-scroll lg:flex-1 lg:min-h-0 lg:overflow-y-auto pr-1 pb-2 space-y-3">
                    {rescheduleData.requests.length === 0 ? (
                      <div className="bg-white rounded-2xl border border-dashed border-slate-300 p-10 text-center">
                        <p className="text-sm font-bold text-slate-700">Belum ada pengajuan jadwal pengganti.</p>
                        <p className="text-xs text-slate-500 mt-1">Pengajuan dari portal Guru akan muncul di sini untuk ditinjau Admin.</p>
                      </div>
                    ) : (
                      rescheduleData.requests.map((req) => {
                        const statusBadge = req.status === 'approved'
                          ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
                          : req.status === 'rejected'
                            ? 'bg-rose-50 text-rose-700 border-rose-200'
                            : 'bg-amber-50 text-amber-800 border-amber-200';
                        const statusText = req.status === 'approved' ? 'Disetujui' : req.status === 'rejected' ? 'Ditolak' : 'Menunggu';
                        return (
                          <div key={req.id} className="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 shadow-2xs space-y-3">
                            <div className="flex flex-col sm:flex-row sm:items-start justify-between gap-2">
                              <div>
                                <div className="flex flex-wrap items-center gap-2">
                                  <span className="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                    {req.class_name} • {req.subject_name}
                                  </span>
                                  <span className="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700">
                                    {req.reason_category}
                                  </span>
                                </div>
                                <h4 className="text-sm font-extrabold text-slate-900 mt-1.5">{req.teacher_name}</h4>
                              </div>
                              <span className={`px-2.5 py-1 rounded-full text-[11px] font-bold border shrink-0 self-start ${statusBadge}`}>
                                {statusText}
                              </span>
                            </div>

                            <div className="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs bg-slate-50 rounded-xl p-3 border border-slate-100">
                              <div>
                                <p className="text-[10px] font-bold uppercase text-slate-400">Jadwal Asli</p>
                                <p className="font-bold text-slate-700 mt-0.5">{req.original_date} • {req.original_time} WIB</p>
                              </div>
                              <div>
                                <p className="text-[10px] font-bold uppercase text-slate-400">Pengganti Diajukan</p>
                                <p className="font-bold text-blue-700 mt-0.5">{req.replacement_date} • {req.replacement_time} WIB</p>
                              </div>
                            </div>

                            {req.notes && (
                              <p className="text-xs text-slate-600 bg-slate-50/70 rounded-xl px-3 py-2 border border-slate-100">
                                <span className="font-bold text-slate-700">Catatan Guru:</span> {req.notes}
                              </p>
                            )}

                            {Array.isArray(req.conflicts) && req.conflicts.length > 0 && (
                              <div className="rounded-xl bg-amber-50 border border-amber-200 px-3 py-2 text-[11px] text-amber-800 space-y-0.5">
                                <p className="font-bold">Peringatan Bentrok:</p>
                                {req.conflicts.map((c, idx) => (
                                  <p key={idx}>• {c}</p>
                                ))}
                              </div>
                            )}

                            {req.status === 'pending' ? (
                              <div className="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 pt-2 border-t border-slate-100">
                                <input
                                  type="text"
                                  value={rescheduleAdminNotes[req.id] || ''}
                                  onChange={(e) => setRescheduleAdminNotes((prev) => ({ ...prev, [req.id]: e.target.value }))}
                                  placeholder="Catatan admin (opsional)..."
                                  className="flex-1 px-3 py-2 rounded-xl border border-slate-200 text-xs text-slate-800"
                                />
                                <div className="flex items-center gap-2 shrink-0">
                                  <button
                                    type="button"
                                    onClick={() => handleReviewReschedule(req.id, 'approve')}
                                    className="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold cursor-pointer transition"
                                  >
                                    Setujui
                                  </button>
                                  <button
                                    type="button"
                                    onClick={() => handleReviewReschedule(req.id, 'reject')}
                                    className="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold cursor-pointer transition"
                                  >
                                    Tolak
                                  </button>
                                </div>
                              </div>
                            ) : (
                              req.admin_note && (
                                <p className="text-[11px] text-slate-500 pt-1 border-t border-slate-100">
                                  <span className="font-bold text-slate-700">Catatan Admin:</span> {req.admin_note}
                                </p>
                              )
                            )}
                          </div>
                        );
                      })
                    )}
                  </div>
                ) : (
                <div className="smk-thin-scroll lg:flex-1 lg:min-h-0 lg:overflow-y-auto pr-1 pb-2">
                {(clsData.timetable_packages || []).length === 0 ? (
                  <div className="bg-white rounded-2xl border border-dashed border-slate-300 p-10 text-center">
                    <p className="text-sm font-bold text-slate-700">Belum ada paket jadwal kelas.</p>
                    <p className="text-xs text-slate-500 mt-1">Klik tombol <b>+ Tambah Jadwal Kelas</b> untuk menyusun jadwal Senin–Jumat.</p>
                  </div>
                ) : (
                  <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    {clsData.timetable_packages.map((pkg) => {
                      const appliedCount = (pkg.applied_classes || []).length;
                      const cardTitle = /^jadwal\b/i.test(String(pkg.name || '').trim())
                        ? pkg.name
                        : `Jadwal Kelas ${pkg.name}`;
                      return (
                        <div
                          key={pkg.id}
                          onClick={() => openPkgEditorForPackage(pkg)}
                          className="group bg-white rounded-2xl border border-slate-200 hover:border-blue-400 shadow-xs hover:shadow-md transition-all p-4 flex flex-col gap-3 cursor-pointer"
                        >
                          <div className="flex items-start justify-between gap-2">
                            <div className="min-w-0">
                              <h3 className="text-sm font-extrabold text-slate-900 group-hover:text-blue-700 transition truncate" title={cardTitle}>
                                {cardTitle}
                              </h3>
                              <p className="text-[11px] text-slate-500 truncate mt-0.5">{pkg.semester_label}</p>
                            </div>
                            <span className={`px-2 py-0.5 rounded-full text-[10px] font-bold shrink-0 ${
                              appliedCount > 0
                                ? 'bg-emerald-50 text-emerald-700 border border-emerald-200'
                                : 'bg-amber-50 text-amber-700 border border-amber-200'
                            }`}>
                              {appliedCount > 0 ? `${appliedCount} kelas` : 'Belum terpasang'}
                            </span>
                          </div>

                          <div className="flex flex-wrap items-center gap-2 text-[11px] text-slate-600">
                            <span className="px-2 py-0.5 rounded-lg bg-slate-100 font-semibold">
                              {pkg.slot_count} sesi • {(pkg.days_filled || []).length} hari
                            </span>
                            {pkg.effective_date && (
                              <span className="text-[10px] text-slate-400">
                                Berlaku {pkg.effective_date}
                              </span>
                            )}
                          </div>

                          {(pkg.applied_classes || []).length > 0 && (
                            <div className="flex flex-wrap gap-1">
                              {pkg.applied_classes.map((ac) => (
                                <span key={ac.id} className="px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 text-[10px] font-bold">
                                  {ac.name}
                                </span>
                              ))}
                            </div>
                          )}

                          <div
                            className="mt-auto pt-3 border-t border-slate-100 flex items-center justify-between gap-2"
                            onClick={(e) => e.stopPropagation()}
                          >
                            <button
                              type="button"
                              onClick={() => openPkgEditorForPackage(pkg)}
                              className="flex-1 py-2 px-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-[11px] font-bold transition cursor-pointer"
                            >
                              Buka / Edit Jadwal
                            </button>
                            <button
                              type="button"
                              onClick={() => handleDeleteTimetablePackage(pkg.id, pkg.name)}
                              title="Hapus paket jadwal"
                              aria-label="Hapus paket jadwal"
                              className="w-9 h-9 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center shrink-0 transition cursor-pointer"
                            >
                              <Icons.Trash className="w-4 h-4" />
                            </button>
                          </div>
                        </div>
                      );
                    })}
                  </div>
                )}
                </div>
                )}
              </div>
            </div>
          )}

          {/* ======================================================= */}
          {/* PANEL MATA PELAJARAN & PENUGASAN GURU                   */}
          {/* ======================================================= */}
          {activeMenu === 'mapel' && (() => {
            const filteredSubjects = (mapelData.subjects || []).filter((s) => {
              if (mapelCatFilter !== 'all' && s.category !== mapelCatFilter) return false;
              const q = mapelSearch.trim().toLowerCase();
              if (!q) return true;
              return [s.code, s.name, s.category, s.department_code].filter(Boolean).some((v) => String(v).toLowerCase().includes(q));
            });

            return (
              <div className="flex flex-col gap-5 w-full lg:h-[calc(100vh-4rem)] lg:overflow-hidden">
                {/* Header Banner */}
                <div className="relative overflow-hidden shrink-0 bg-gradient-to-br from-white via-[#eff6ff] to-[#dbeafe] text-slate-900 rounded-3xl p-4 sm:p-6 lg:px-7 lg:py-4 lg:min-h-[188px] flex flex-col lg:flex-row justify-between items-center gap-4 lg:gap-6 shadow-sm border border-blue-200/70">
                  {/* Elemen dekoratif selaras palet maskot pendidikan (Biru, Kuning, Ungu, Krem) */}
                  <div className="pointer-events-none absolute -top-12 right-16 w-32 h-32 rounded-full border-[10px] border-blue-200/50"></div>
                  <div className="pointer-events-none absolute -bottom-14 right-48 w-36 h-36 rounded-full bg-purple-200/30 blur-xl"></div>
                  <div className="pointer-events-none absolute -top-10 left-1/3 w-36 h-36 rounded-full bg-amber-200/25 blur-2xl"></div>
                  <svg className="pointer-events-none absolute inset-0 w-full h-full opacity-[0.2]" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                      <pattern id="mapelHeroDots" width="24" height="24" patternUnits="userSpaceOnUse">
                        <circle cx="2" cy="2" r="1.2" fill="#93c5fd" />
                      </pattern>
                    </defs>
                    <rect width="100%" height="100%" fill="url(#mapelHeroDots)" />
                  </svg>
                  {/* Sparkles */}
                  <svg className="hidden md:block pointer-events-none absolute top-5 right-[320px] w-4 h-4 text-amber-400" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2l2.2 6.8L21 11l-6.8 2.2L12 20l-2.2-6.8L3 11l6.8-2.2L12 2z" />
                  </svg>
                  <svg className="hidden md:block pointer-events-none absolute bottom-5 right-[335px] w-3 h-3 text-purple-400/80" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2l2.2 6.8L21 11l-6.8 2.2L12 20l-2.2-6.8L3 11l6.8-2.2L12 2z" />
                  </svg>

                  <div className="relative z-10 flex-1 min-w-0">
                    <div className="flex flex-wrap items-center gap-2 mb-2">
                      <span className="inline-flex items-center gap-1.5 bg-blue-100/80 border border-blue-200/80 text-[11px] font-bold px-3 py-1 rounded-full text-blue-700">
                        <span className="w-2 h-2 rounded-full bg-amber-400"></span>
                        SMK Mutuharjo E-Learning • TA {mapelData.academic_year}
                      </span>
                      <span className="hidden sm:inline-flex items-center text-[10px] font-bold px-2 py-0.5 rounded-full bg-blue-50 text-blue-600 border border-blue-200/70">Umum</span>
                      <span className="hidden sm:inline-flex items-center text-[10px] font-bold px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200/70">Kejuruan</span>
                      <span className="hidden sm:inline-flex items-center text-[10px] font-bold px-2 py-0.5 rounded-full bg-purple-50 text-purple-700 border border-purple-200/70">Ismuba</span>
                    </div>
                    <h2 className="text-xl md:text-2xl font-extrabold tracking-tight text-slate-900">Mata Pelajaran</h2>
                    <p className="text-xs text-slate-600 mt-1 max-w-xl">Master daftar mata pelajaran sekolah. Penugasan guru ke kelas otomatis tersinkron dari paket Jadwal Pelajaran yang diterapkan di Manajemen Kelas.</p>

                    <div className="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-amber-50/90 border border-amber-200/80 text-xs font-medium text-amber-800 mt-3">
                      <svg className="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" strokeWidth="2.2" viewBox="0 0 24 24">
                        <path strokeLinecap="round" strokeLinejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                      </svg>
                      <span>
                        Pastikan sudah membuat akun guru di{' '}
                        <button
                          type="button"
                          onClick={() => {
                            setAccountTab('guru');
                            handleSwitchMenu('akun', 'Membuka Manajemen Akun...');
                          }}
                          className="underline decoration-amber-600/60 underline-offset-2 font-bold text-amber-900 hover:text-amber-700 cursor-pointer"
                        >
                          Manajemen Akun
                        </button>{' '}
                        sebelum menautkan guru pengampu pada mata pelajaran.
                      </span>
                    </div>

                    <div className="mt-3.5">
                      <button
                        type="button"
                        onClick={() => {
                          setSubjectTeacherSearch('');
                          setSubjectModal({
                            mode: 'add',
                            code: '',
                            name: '',
                            category: 'Kejuruan',
                            department_code: 'ALL',
                            is_active: true,
                            teacher_ids: [],
                          });
                        }}
                        className="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-sm shadow-blue-600/20 transition cursor-pointer shrink-0"
                      >
                        + Tambah Mata Pelajaran
                      </button>
                    </div>
                  </div>

                  {/* Maskot Mata Pelajaran */}
                  <div className="relative z-10 w-full md:w-[460px] max-w-[460px] md:-my-6 md:mr-2 shrink-0 flex items-center justify-center">
                    <div className="pointer-events-none absolute inset-x-10 bottom-3 h-5 rounded-full bg-blue-900/15 blur-lg"></div>
                    <img
                      src="/media/maskot-mata-pelajaran"
                      alt="Maskot Burung Hantu Mata Pelajaran"
                      className="relative z-10 w-full h-auto max-h-[164px] object-contain md:scale-110 drop-shadow-[0_10px_18px_rgba(30,64,175,0.18)] hover:scale-[1.13] transition-transform duration-300 select-none pointer-events-none"
                    />
                  </div>
                </div>

                {/* Daftar Master Mata Pelajaran */}
                <div className="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 flex flex-col gap-4 lg:flex-1 lg:min-h-0">
                  <div className="shrink-0 p-3 rounded-xl bg-blue-50/70 border border-blue-100 text-[11px] text-blue-800 font-medium">
                    Tidak perlu input penugasan guru secara terpisah — setiap guru yang tercantum pada paket <b>Jadwal Pelajaran</b> yang diterapkan ke kelas di menu <b>Manajemen Kelas &amp; Jurusan</b> otomatis terhubung ke portal Guru (<b>Kelas Saya</b> &amp; <b>Jadwal Mengajar</b>).
                  </div>
                    <div className="shrink-0 flex flex-wrap items-center justify-between gap-2.5">
                      <div className="flex flex-wrap items-center gap-2">
                        <input
                          type="text"
                          value={mapelSearch}
                          onChange={(e) => setMapelSearch(e.target.value)}
                          placeholder="Cari kode atau nama mapel..."
                          className="w-56 px-3.5 py-2 rounded-xl border border-slate-200 text-xs text-slate-800"
                        />
                        <ModernSelect
                          value={mapelCatFilter}
                          onChange={(val) => setMapelCatFilter(val)}
                          className="w-48"
                          options={[
                            { value: 'all', label: 'Semua Kategori' },
                            { value: 'Umum', label: 'Umum' },
                            { value: 'Kejuruan', label: 'Kejuruan' },
                            { value: 'Ismuba / Muatan Lokal', label: 'Ismuba / Muatan Lokal' },
                          ]}
                        />
                      </div>
                      <div className="flex flex-wrap items-center gap-2">
                        <a
                          href="/admin/mapel/template"
                          className="bg-white hover:bg-amber-50 text-slate-700 hover:text-amber-700 border border-slate-200 hover:border-amber-200 rounded-xl px-4 py-2 text-xs font-bold transition inline-flex items-center gap-1.5 shadow-2xs"
                        >
                          <svg className="w-3.5 h-3.5 text-amber-600" fill="none" stroke="currentColor" strokeWidth="2.2" viewBox="0 0 24 24">
                            <path strokeLinecap="round" strokeLinejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                          </svg>
                          <span>Template (.xlsx)</span>
                        </a>
                        <a
                          href="/admin/mapel/export"
                          className="bg-white hover:bg-blue-50 text-slate-700 hover:text-blue-700 border border-slate-200 hover:border-blue-200 rounded-xl px-4 py-2 text-xs font-bold transition inline-flex items-center gap-1.5 shadow-2xs"
                        >
                          <svg className="w-3.5 h-3.5" fill="none" stroke="currentColor" strokeWidth="2.2" viewBox="0 0 24 24">
                            <path strokeLinecap="round" strokeLinejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                          </svg>
                          <span>Ekspor Data</span>
                        </a>
                        <button
                          type="button"
                          onClick={() => { setImportMapelErrors([]); setImportMapelOpen(true); }}
                          className="bg-white hover:bg-blue-50 text-slate-700 hover:text-blue-700 border border-slate-200 hover:border-blue-200 rounded-xl px-4 py-2 text-xs font-bold transition cursor-pointer inline-flex items-center gap-1.5 shadow-2xs"
                        >
                          <svg className="w-3.5 h-3.5" fill="none" stroke="currentColor" strokeWidth="2.2" viewBox="0 0 24 24">
                            <path strokeLinecap="round" strokeLinejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                          </svg>
                          <span>Impor Data</span>
                        </button>
                      </div>
                    </div>

                    <div className="smk-thin-scroll overflow-x-auto lg:overflow-y-auto lg:min-h-0 border border-slate-200 rounded-2xl">
                      <table className="w-full text-left border-collapse text-xs min-w-[780px]">
                        <thead className="lg:sticky lg:top-0 lg:z-10 bg-slate-50 shadow-[0_1px_0_0_#e2e8f0]">
                          <tr className="bg-slate-50 border-b border-slate-200 text-[10px] uppercase tracking-wider text-slate-500 font-bold">
                            <th className="px-4 py-3.5 w-[115px]">Kode Mapel</th>
                            <th className="px-4 py-3.5">Nama Mata Pelajaran</th>
                            <th className="px-3 py-3.5 text-center w-[120px]">Kategori</th>
                            <th className="px-3 py-3.5 text-center w-[120px]">Konsentrasi</th>
                            <th className="px-3 py-3.5 text-center w-[220px]">Guru Pengampu</th>
                            <th className="px-3 py-3.5 text-center w-[100px]">Status</th>
                            <th className="px-4 py-3.5 text-center w-[130px]">Aksi</th>
                          </tr>
                        </thead>
                        <tbody className="divide-y divide-slate-100">
                          {mapelLoading ? (
                            <tr><td colSpan={7} className="px-4 py-10 text-center text-slate-400">Memuat data mata pelajaran...</td></tr>
                          ) : filteredSubjects.length === 0 ? (
                            <tr><td colSpan={7} className="px-4 py-10 text-center text-slate-400">Belum ada mata pelajaran yang cocok.</td></tr>
                          ) : filteredSubjects.map((sb) => (
                            <tr key={sb.id} className="hover:bg-slate-50/70 transition-colors">
                              <td className="px-4 py-3.5 font-mono font-bold text-blue-700 whitespace-nowrap">{sb.code}</td>
                              <td className="px-4 py-3.5 font-bold text-slate-900">{sb.name}</td>
                              <td className="px-3 py-3.5 text-center">
                                <span className="inline-block px-2.5 py-0.5 rounded-md bg-slate-100 text-slate-700 text-[10px] font-bold">{sb.category}</span>
                              </td>
                              <td className="px-3 py-3.5 text-center font-mono text-slate-600 font-semibold">{sb.department_code || 'ALL'}</td>
                              <td className="px-3 py-3">
                                {(sb.teachers || []).length > 0 ? (
                                  <div className="flex flex-wrap gap-1 justify-center">
                                    {sb.teachers.map((tc) => (
                                      <span key={tc.id} className="px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 border border-blue-200 text-[10px] font-bold">
                                        {tc.name}
                                      </span>
                                    ))}
                                  </div>
                                ) : (
                                  <div className="text-center text-[10px] text-slate-400 italic">Belum ditautkan</div>
                                )}
                              </td>
                              <td className="px-3 py-3 text-center">
                                <button
                                  type="button"
                                  onClick={() => handleToggleSubject(sb.id)}
                                  className={`px-2.5 py-1 rounded-full text-[10px] font-bold border cursor-pointer ${
                                    sb.is_active ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-rose-50 text-rose-700 border-rose-200'
                                  }`}
                                >
                                  {sb.is_active ? 'Aktif' : 'Nonaktif'}
                                </button>
                              </td>
                              <td className="px-4 py-3.5 text-center">
                                <div className="inline-flex items-center justify-center gap-1.5">
                                  <button
                                    type="button"
                                    onClick={() => {
                                      setSubjectTeacherSearch('');
                                      setSubjectModal({
                                        mode: 'edit',
                                        ...sb,
                                        teacher_ids: Array.isArray(sb.teacher_ids) ? [...sb.teacher_ids] : [],
                                      });
                                    }}
                                    title="Edit Mata Pelajaran"
                                    aria-label="Edit Mata Pelajaran"
                                    className="w-8 h-8 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 inline-flex items-center justify-center transition cursor-pointer"
                                  >
                                    <svg className="w-4 h-4" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                      <path strokeLinecap="round" strokeLinejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" />
                                      <path strokeLinecap="round" strokeLinejoin="round" d="M19.5 7.125L16.862 4.487" />
                                    </svg>
                                  </button>
                                  <button
                                    type="button"
                                    onClick={() => handleDeleteSubject(sb.id, sb.name)}
                                    title="Hapus Mata Pelajaran"
                                    aria-label="Hapus Mata Pelajaran"
                                    className="w-8 h-8 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 inline-flex items-center justify-center transition cursor-pointer"
                                  >
                                    <Icons.Trash className="w-4 h-4" />
                                  </button>
                                </div>
                              </td>
                            </tr>
                          ))}
                        </tbody>
                      </table>
                    </div>
                </div>
              </div>
            );
          })()}

          {/* ======================================================= */}
          {/* PANEL PENGUMUMAN SEKOLAH (ROLE & KELAS)                 */}
          {/* ======================================================= */}
          {activeMenu === 'pengumuman' && (() => {
            const filteredAnns = (annData.announcements || []).filter((a) => {
              if (annRoleFilter !== 'all' && !(a.target_roles || []).includes(annRoleFilter)) return false;
              if (annCatFilter !== 'all' && a.category !== annCatFilter) return false;
              if (annClassFilter !== 'all') {
                if (a.target_class_ids !== null && !a.target_class_ids.includes(Number(annClassFilter))) return false;
              }
              const q = annSearch.trim().toLowerCase();
              if (!q) return true;
              return [a.title, a.content, a.category].filter(Boolean).some((v) => String(v).toLowerCase().includes(q));
            });

            const statusBadge = (st) => {
              if (st === 'published') return <span className="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold">Tayang</span>;
              if (st === 'scheduled') return <span className="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200 text-[10px] font-bold">Terjadwal</span>;
              return <span className="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 border border-slate-200 text-[10px] font-bold">Draf</span>;
            };

            return (
              <div className="flex flex-col gap-5 w-full lg:h-[calc(100vh-4rem)] lg:overflow-hidden">
                {/* Header */}
                <div className="relative overflow-hidden shrink-0 bg-gradient-to-br from-white via-[#eff6ff] to-[#dbeafe] text-slate-900 rounded-3xl p-4 sm:p-6 lg:px-7 lg:py-4 lg:min-h-[188px] flex flex-col lg:flex-row justify-between items-center gap-4 lg:gap-6 shadow-sm border border-blue-200/70">
                  {/* Elemen dekoratif selaras palet maskot pengumuman (Biru, Kuning, Ungu, Krem) */}
                  <div className="pointer-events-none absolute -top-12 right-16 w-32 h-32 rounded-full border-[10px] border-blue-200/50"></div>
                  <div className="pointer-events-none absolute -bottom-14 right-48 w-36 h-36 rounded-full bg-purple-200/30 blur-xl"></div>
                  <div className="pointer-events-none absolute -top-10 left-1/3 w-36 h-36 rounded-full bg-amber-200/25 blur-2xl"></div>
                  <svg className="pointer-events-none absolute inset-0 w-full h-full opacity-[0.2]" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                      <pattern id="annHeroDots" width="24" height="24" patternUnits="userSpaceOnUse">
                        <circle cx="2" cy="2" r="1.2" fill="#93c5fd" />
                      </pattern>
                    </defs>
                    <rect width="100%" height="100%" fill="url(#annHeroDots)" />
                  </svg>
                  {/* Sparkles */}
                  <svg className="hidden md:block pointer-events-none absolute top-5 right-[340px] w-4 h-4 text-amber-400" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2l2.2 6.8L21 11l-6.8 2.2L12 20l-2.2-6.8L3 11l6.8-2.2L12 2z" />
                  </svg>
                  <svg className="hidden md:block pointer-events-none absolute bottom-5 right-[360px] w-3 h-3 text-purple-400/80" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2l2.2 6.8L21 11l-6.8 2.2L12 20l-2.2-6.8L3 11l6.8-2.2L12 2z" />
                  </svg>

                  <div className="relative z-10 flex-1 min-w-0">
                    <div className="flex flex-wrap items-center gap-2 mb-2">
                      <span className="inline-flex items-center gap-1.5 bg-blue-100/80 border border-blue-200/80 text-[11px] font-bold px-3 py-1 rounded-full text-blue-700">
                        <span className="w-2 h-2 rounded-full bg-amber-400"></span>
                        Komunikasi Resmi Sekolah
                      </span>
                      <span className="hidden sm:inline-flex items-center text-[10px] font-bold px-2 py-0.5 rounded-full bg-blue-50 text-blue-600 border border-blue-200/70">Role &amp; Kelas</span>
                      <span className="hidden sm:inline-flex items-center text-[10px] font-bold px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200/70">Notifikasi Otomatis</span>
                      <span className="hidden sm:inline-flex items-center text-[10px] font-bold px-2 py-0.5 rounded-full bg-purple-50 text-purple-700 border border-purple-200/70">Edaran</span>
                    </div>
                    <h2 className="text-xl md:text-2xl font-extrabold tracking-tight text-slate-900">Pengumuman Sekolah</h2>
                    <p className="text-xs text-slate-600 mt-1 max-w-xl">Ditujukan khusus ke kelompok role dan kelas (tidak dapat dikirim ke akun perorangan).</p>

                    <div className="mt-3.5">
                      <button
                        type="button"
                        onClick={() => {
                          setAnnClassSearch('');
                          setAnnModal({
                            mode: 'add',
                            title: '',
                            category: 'Akademik',
                            content: '',
                            target_roles: [],
                            class_scope: 'all',
                            target_class_ids: [],
                            is_pinned: false,
                            status: 'published',
                            published_at: '',
                            expires_at: '',
                            attachment_file: null,
                          });
                        }}
                        className="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-sm shadow-blue-600/20 transition cursor-pointer shrink-0"
                      >
                        + Buat Pengumuman
                      </button>
                    </div>
                  </div>

                  {/* Maskot Pengumuman Sekolah */}
                  <div className="relative z-10 w-full md:w-[270px] max-w-[270px] md:-my-2 md:mr-14 shrink-0 flex items-center justify-center">
                    <div className="pointer-events-none absolute inset-x-8 bottom-0 h-5 rounded-full bg-blue-900/15 blur-lg"></div>
                    <img
                      src="/media/maskot-pengumuman-sekolah"
                      alt="Maskot Burung Hantu Pengumuman Sekolah"
                      className="relative z-10 w-full h-auto max-h-[164px] object-contain drop-shadow-[0_10px_18px_rgba(30,64,175,0.18)] hover:scale-[1.03] transition-transform duration-300 select-none pointer-events-none"
                    />
                  </div>
                </div>

                {/* 3 Kartu Ringkasan */}
                <div className="shrink-0 grid grid-cols-1 md:grid-cols-3 gap-4">
                  <div className="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                    <p className="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Pengumuman Aktif</p>
                    <p className="text-2xl font-extrabold text-emerald-600 mt-1">{annData.summary?.published ?? 0}</p>
                  </div>
                  <div className="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                    <p className="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Terjadwal</p>
                    <p className="text-2xl font-extrabold text-amber-600 mt-1">{annData.summary?.scheduled ?? 0}</p>
                  </div>
                  <div className="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                    <p className="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Draf</p>
                    <p className="text-2xl font-extrabold text-slate-700 mt-1">{annData.summary?.draft ?? 0}</p>
                  </div>
                </div>

                {/* Filter Bar */}
                <div className="relative z-20 shrink-0 bg-white rounded-2xl border border-slate-200 p-4 shadow-xs flex flex-wrap items-center justify-between gap-2.5 text-xs">
                  <div className="flex flex-wrap items-center gap-2">
                    <ModernSelect
                      value={annRoleFilter}
                      onChange={(val) => setAnnRoleFilter(val)}
                      className="w-36"
                      options={[
                        { value: 'all', label: 'Semua Role' },
                        { value: 'murid', label: 'Murid' },
                        { value: 'guru', label: 'Guru' },
                        { value: 'wali_kelas', label: 'Wali Kelas' },
                        { value: 'wali_murid', label: 'Wali Murid' },
                      ]}
                    />
                    <ModernSelect
                      value={annClassFilter}
                      onChange={(val) => setAnnClassFilter(val)}
                      className="w-40"
                      options={[
                        { value: 'all', label: 'Semua Kelas' },
                        ...(annData.classes || []).map((c) => ({ value: c.id, label: c.name })),
                      ]}
                    />
                    <ModernSelect
                      value={annCatFilter}
                      onChange={(val) => setAnnCatFilter(val)}
                      className="w-44"
                      options={[
                        { value: 'all', label: 'Semua Kategori' },
                        { value: 'Akademik', label: 'Akademik' },
                        { value: 'Kegiatan Sekolah', label: 'Kegiatan Sekolah' },
                        { value: 'Administrasi', label: 'Administrasi' },
                        { value: 'Penting', label: 'Penting' },
                      ]}
                    />
                  </div>
                  <input
                    type="text"
                    value={annSearch}
                    onChange={(e) => setAnnSearch(e.target.value)}
                    placeholder="Cari judul atau isi..."
                    className="w-full sm:w-56 px-3.5 py-2 rounded-xl border border-slate-200 text-slate-800"
                  />
                </div>

                {/* Daftar Pengumuman */}
                <div className="smk-thin-scroll space-y-3 lg:flex-1 lg:min-h-0 lg:overflow-y-auto pr-1 pb-2">
                  {annLoading ? (
                    <div className="bg-white rounded-2xl border border-slate-200 p-10 text-center text-xs text-slate-400">Memuat pengumuman...</div>
                  ) : filteredAnns.length === 0 ? (
                    <div className="bg-white rounded-2xl border border-dashed border-slate-300 p-10 text-center text-xs text-slate-500">
                      Belum ada pengumuman yang cocok dengan filter.
                    </div>
                  ) : filteredAnns.map((a) => (
                    <div key={a.id} className={`bg-white rounded-2xl border p-5 shadow-xs space-y-3 ${a.is_pinned ? 'border-blue-300 ring-1 ring-blue-100' : 'border-slate-200'}`}>
                      <div className="flex flex-col md:flex-row justify-between items-start gap-3">
                        <div className="space-y-1.5 min-w-0 flex-1">
                          <div className="flex flex-wrap items-center gap-2">
                            {a.is_pinned && (
                              <span className="px-2 py-0.5 rounded-full bg-blue-600 text-white text-[10px] font-bold">Disematkan</span>
                            )}
                            <span className="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 text-[10px] font-bold">{a.category}</span>
                            {statusBadge(a.status)}
                          </div>
                          <h3 className="text-base font-extrabold text-slate-900">{a.title}</h3>
                          <p className="text-xs text-slate-600 line-clamp-2">{a.content}</p>
                          {a.attachment_url && (
                            <button
                              type="button"
                              onClick={() => openAttachmentViewer(a.attachment_url, a.attachment_name)}
                              className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 text-[11px] font-bold transition cursor-pointer mt-1"
                            >
                              <svg className="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" strokeWidth="2.2" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                              </svg>
                              <span className="truncate max-w-[260px]">{a.attachment_name || 'Lihat Surat Edaran'}</span>
                            </button>
                          )}
                        </div>
                        <div className="flex flex-wrap items-center gap-1.5 shrink-0 text-[11px]">
                          <button type="button" onClick={() => setPreviewAnn(a)} className="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold cursor-pointer">Pratinjau</button>
                          <button
                            type="button"
                            onClick={() => {
                              setAnnClassSearch('');
                              setAnnModal({
                                mode: 'edit',
                                id: a.id,
                                title: a.title,
                                category: a.category,
                                content: a.content,
                                target_roles: Array.isArray(a.target_roles) ? [...a.target_roles] : [],
                                class_scope: a.target_class_ids && a.target_class_ids.length > 0 ? 'specific' : 'all',
                                target_class_ids: a.target_class_ids ? [...a.target_class_ids] : [],
                                is_pinned: Boolean(a.is_pinned),
                                status: a.status,
                                published_at: a.published_at || '',
                                expires_at: a.expires_at || '',
                                attachment_file: null,
                              });
                            }}
                            className="px-3 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 font-bold cursor-pointer"
                          >
                            Edit
                          </button>
                          <button type="button" onClick={() => handleTogglePinAnnouncement(a.id)} className="px-3 py-1.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-700 font-bold cursor-pointer">
                            {a.is_pinned ? 'Lepas' : 'Sematkan'}
                          </button>
                          <button type="button" onClick={() => handleDeleteAnnouncement(a.id, a.title)} className="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold cursor-pointer">
                            Hapus
                          </button>
                        </div>
                      </div>

                      <div className="pt-2.5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-[11px]">
                        <div className="flex flex-wrap items-center gap-1.5">
                          {(a.target_roles || []).map((r) => (
                            <span key={r} className="px-2 py-0.5 rounded-full bg-indigo-50 text-indigo-700 border border-indigo-100 text-[10px] font-bold">
                              {ANN_ROLE_LABELS[r] || r}
                            </span>
                          ))}
                          <span className="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-100 text-[10px] font-bold">
                            {a.target_class_ids && a.target_class_ids.length > 0
                              ? `Khusus: ${(a.target_class_names || []).join(', ')}`
                              : 'Semua Kelas'}
                          </span>
                        </div>
                        <p className="text-slate-400">
                          {a.published_label} • Oleh <b className="text-slate-600">{a.creator_name}</b>
                        </p>
                      </div>
                    </div>
                  ))}
                </div>
              </div>
            );
          })()}

          {/* ======================================================= */}
          {/* PANEL TIKET BANTUAN (TERVERIFIKASI & ANTI-SPAM)         */}
          {/* ======================================================= */}
          {activeMenu === 'tiket' && (() => {
            const list = (tiketData.tickets || []).filter((t) => {
              if (tiketFilter === 'spam') return t.is_spam;
              if (tiketFilter === 'pending') return !t.is_spam && t.status === 'Diproses';
              if (tiketFilter === 'done') return !t.is_spam && t.status === 'Selesai';
              return true;
            });
            const activeTicket = (tiketData.tickets || []).find((t) => t.id === selectedTiketId) || list[0] || null;
            const roleBadgeLabel = { siswa: 'Siswa', guru: 'Guru', wali_murid: 'Wali Murid' };

            return (
              <div className="flex flex-col gap-5 w-full lg:h-[calc(100vh-4rem)] lg:overflow-hidden">
                <div className="relative overflow-hidden shrink-0 bg-gradient-to-br from-white via-[#eff6ff] to-[#dbeafe] text-slate-900 rounded-3xl p-4 sm:p-6 lg:px-7 lg:py-4 lg:min-h-[188px] flex flex-col lg:flex-row justify-between items-center gap-4 lg:gap-6 shadow-sm border border-blue-200/70">
                  {/* Elemen dekoratif selaras palet maskot tiket bantuan (Biru, Kuning/Emas, Krem) */}
                  <div className="pointer-events-none absolute -top-12 right-16 w-32 h-32 rounded-full border-[10px] border-blue-200/50"></div>
                  <div className="pointer-events-none absolute -bottom-14 right-48 w-36 h-36 rounded-full bg-sky-200/30 blur-xl"></div>
                  <div className="pointer-events-none absolute -top-10 left-1/3 w-36 h-36 rounded-full bg-amber-200/25 blur-2xl"></div>
                  <svg className="pointer-events-none absolute inset-0 w-full h-full opacity-[0.2]" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                      <pattern id="tiketHeroDots" width="24" height="24" patternUnits="userSpaceOnUse">
                        <circle cx="2" cy="2" r="1.2" fill="#93c5fd" />
                      </pattern>
                    </defs>
                    <rect width="100%" height="100%" fill="url(#tiketHeroDots)" />
                  </svg>
                  {/* Sparkles */}
                  <svg className="hidden md:block pointer-events-none absolute top-5 right-[340px] w-4 h-4 text-amber-400" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2l2.2 6.8L21 11l-6.8 2.2L12 20l-2.2-6.8L3 11l6.8-2.2L12 2z" />
                  </svg>
                  <svg className="hidden md:block pointer-events-none absolute bottom-5 right-[360px] w-3 h-3 text-blue-400/80" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2l2.2 6.8L21 11l-6.8 2.2L12 20l-2.2-6.8L3 11l6.8-2.2L12 2z" />
                  </svg>

                  <div className="relative z-10 flex-1 min-w-0">
                    <div className="flex flex-wrap items-center gap-2 mb-2">
                      <span className="inline-flex items-center gap-1.5 bg-blue-100/80 border border-blue-200/80 text-[11px] font-bold px-3 py-1 rounded-full text-blue-700">
                        <span className="w-2 h-2 rounded-full bg-amber-400"></span>
                        Keamanan &amp; Verifikasi Identitas Pelapor
                      </span>
                      <span className="hidden sm:inline-flex items-center text-[10px] font-bold px-2 py-0.5 rounded-full bg-blue-50 text-blue-600 border border-blue-200/70">Terverifikasi</span>
                      <span className="hidden sm:inline-flex items-center text-[10px] font-bold px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200/70">Rate Limit</span>
                    </div>
                    <h2 className="text-xl md:text-2xl font-extrabold tracking-tight text-slate-900">Tiket Bantuan</h2>
                    <p className="text-xs text-slate-600 mt-1 max-w-xl">Seluruh tiket wajib terhubung ke akun terdaftar dengan jejak audit IP, perangkat, dan batas 2 tiket/jam.</p>
                  </div>

                  {/* Maskot Tiket Bantuan */}
                  <div className="relative z-10 w-full md:w-[270px] max-w-[270px] md:-my-2 md:mr-14 shrink-0 flex items-center justify-center">
                    <div className="pointer-events-none absolute inset-x-8 bottom-0 h-5 rounded-full bg-blue-900/15 blur-lg"></div>
                    <img
                      src="/media/maskot-tiket-bantuan"
                      alt="Maskot Burung Hantu Tiket Bantuan"
                      className="relative z-10 w-full h-auto max-h-[164px] object-contain drop-shadow-[0_10px_18px_rgba(30,64,175,0.18)] hover:scale-[1.03] transition-transform duration-300 select-none pointer-events-none"
                    />
                  </div>
                </div>

                <div className="shrink-0 grid grid-cols-1 md:grid-cols-3 gap-4">
                  <div className="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                    <p className="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Menunggu / Diproses</p>
                    <p className="text-2xl font-extrabold text-amber-600 mt-1">{tiketData.summary?.pending ?? 0}</p>
                  </div>
                  <div className="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                    <p className="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Selesai</p>
                    <p className="text-2xl font-extrabold text-emerald-600 mt-1">{tiketData.summary?.done ?? 0}</p>
                  </div>
                  <div className="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                    <p className="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Ditandai Spam</p>
                    <p className="text-2xl font-extrabold text-rose-600 mt-1">{tiketData.summary?.spam ?? 0}</p>
                  </div>
                </div>

                <div className="shrink-0 inline-flex bg-white border border-slate-200 p-1 rounded-2xl shadow-2xs self-start gap-1 text-xs">
                  {[
                    { key: 'pending', label: `Diproses (${tiketData.summary?.pending ?? 0})` },
                    { key: 'done', label: `Selesai (${tiketData.summary?.done ?? 0})` },
                    { key: 'spam', label: `Spam (${tiketData.summary?.spam ?? 0})` },
                    { key: 'all', label: 'Semua' },
                  ].map((tb) => (
                    <button
                      key={tb.key}
                      type="button"
                      onClick={() => setTiketFilter(tb.key)}
                      className={`px-3.5 py-2 rounded-xl font-bold transition cursor-pointer ${
                        tiketFilter === tb.key ? 'bg-blue-600 text-white' : 'text-slate-600 hover:bg-slate-50'
                      }`}
                    >
                      {tb.label}
                    </button>
                  ))}
                </div>

                <div className="smk-thin-scroll lg:flex-1 lg:min-h-0 lg:overflow-y-auto pr-1 pb-2">
                {tiketLoading ? (
                  <div className="bg-white rounded-2xl border border-slate-200 p-10 text-center text-xs text-slate-400">Memuat tiket bantuan...</div>
                ) : list.length === 0 ? (
                  <div className="bg-white rounded-2xl border border-dashed border-slate-300 p-10 text-center text-xs text-slate-500">
                    Tidak ada tiket bantuan pada filter ini.
                  </div>
                ) : (
                  <div className="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
                    {/* List Tiket */}
                    <div className="lg:col-span-5 space-y-2.5">
                      {list.map((t) => {
                        const isSel = activeTicket?.id === t.id;
                        return (
                          <button
                            key={t.id}
                            type="button"
                            onClick={() => {
                              setSelectedTiketId(t.id);
                              setTiketReplyText(t.admin_reply || '');
                              setTiketReplyStatus(t.status === 'Diproses' ? 'Selesai' : t.status);
                            }}
                            className={`w-full text-left p-4 rounded-2xl border transition cursor-pointer space-y-1.5 ${
                              isSel ? 'bg-blue-50 border-blue-400 shadow-xs' : 'bg-white border-slate-200 hover:border-blue-200'
                            }`}
                          >
                            <div className="flex items-center justify-between gap-2">
                              <span className="text-[10px] font-mono font-bold text-slate-500">{t.ticket_code}</span>
                              {t.is_spam ? (
                                <span className="px-2 py-0.5 rounded-full bg-rose-100 text-rose-700 text-[9px] font-bold">SPAM</span>
                              ) : (
                                <span className={`px-2 py-0.5 rounded-full text-[9px] font-bold ${t.status === 'Selesai' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700'}`}>
                                  {t.status}
                                </span>
                              )}
                            </div>
                            <p className="text-xs font-extrabold text-slate-900 truncate">{t.subject}</p>
                            <p className="text-[11px] text-slate-600 truncate">{t.user_name} • {roleBadgeLabel[t.reporter_role] || t.reporter_role}</p>
                          </button>
                        );
                      })}
                    </div>

                    {/* Panel Detail Tiket */}
                    {activeTicket && (
                      <div className="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-4 text-xs">
                        <div className="flex flex-wrap items-start justify-between gap-3 border-b border-slate-100 pb-3">
                          <div>
                            <div className="flex flex-wrap items-center gap-1.5 mb-1">
                              <span className="px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-mono text-[10px] font-bold">{activeTicket.ticket_code}</span>
                              <span className="px-2 py-0.5 rounded bg-blue-50 text-blue-700 text-[10px] font-bold">{activeTicket.category}</span>
                              {activeTicket.verified_via === 'session' ? (
                                <span className="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold">
                                  Sesi Login
                                </span>
                              ) : (
                                <span className="px-2 py-0.5 rounded-full bg-amber-50 text-amber-800 border border-amber-200 text-[10px] font-bold">
                                  Terverifikasi via {String(activeTicket.verified_via).toUpperCase()} (Belum Login)
                                </span>
                              )}
                            </div>
                            <h3 className="text-base font-extrabold text-slate-900">{activeTicket.subject}</h3>
                            <p className="text-[11px] text-slate-400">{activeTicket.created_label}</p>
                          </div>
                          <button
                            type="button"
                            onClick={() => handleToggleSpamTicket(activeTicket.id)}
                            className={`px-3 py-1.5 rounded-xl font-bold text-[11px] cursor-pointer ${
                              activeTicket.is_spam
                                ? 'bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200'
                                : 'bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200'
                            }`}
                          >
                            {activeTicket.is_spam ? 'Pulihkan dari Spam' : 'Tandai Spam / Arsipkan'}
                          </button>
                        </div>

                        {/* Profil Pelapor + Jejak Audit */}
                        <div className="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 grid grid-cols-2 sm:grid-cols-3 gap-2.5 text-[11px]">
                          <div><span className="text-slate-400 block text-[10px] font-bold">Nama</span><b className="text-slate-800">{activeTicket.user_name}</b></div>
                          <div><span className="text-slate-400 block text-[10px] font-bold">Role</span><b className="text-slate-800">{roleBadgeLabel[activeTicket.reporter_role] || activeTicket.reporter_role}</b></div>
                          <div><span className="text-slate-400 block text-[10px] font-bold">NISN / NIP</span><b className="font-mono text-slate-800">{activeTicket.identity_no}</b></div>
                          <div><span className="text-slate-400 block text-[10px] font-bold">Kelas</span><b className="text-slate-800">{activeTicket.class_name}</b></div>
                          <div className="col-span-2"><span className="text-slate-400 block text-[10px] font-bold">Email</span><b className="text-slate-800 truncate block">{activeTicket.user_email}</b></div>
                          <div className="col-span-2 sm:col-span-3 pt-2 border-t border-slate-200/70 text-[10px] text-slate-500 font-mono truncate">
                            IP: {activeTicket.ip_address} • Perangkat: {activeTicket.user_agent}
                          </div>
                        </div>

                        {/* Pesan & Lampiran */}
                        <div className="space-y-2">
                          <p className="font-bold text-slate-700">Isi Laporan:</p>
                          <p className="text-slate-700 whitespace-pre-line leading-relaxed p-3.5 rounded-xl bg-slate-50 border border-slate-100">{activeTicket.message}</p>
                          {(activeTicket.attachments || []).length > 0 && (
                            <div className="flex flex-wrap gap-1.5">
                              {activeTicket.attachments.map((att, idx) => (
                                <button
                                  key={idx}
                                  type="button"
                                  onClick={() => openAttachmentViewer(att.url, att.original_name)}
                                  className="px-3 py-1.5 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 text-[11px] font-bold cursor-pointer"
                                >
                                  📎 {att.original_name}
                                </button>
                              ))}
                            </div>
                          )}
                        </div>

                        {/* Form Balas Admin */}
                        <form onSubmit={handleReplyTicket} className="pt-3 border-t border-slate-100 space-y-2.5">
                          <label className="font-bold text-slate-700 block">Balasan Admin Sekolah</label>
                          <textarea
                            required
                            rows={3}
                            value={tiketReplyText}
                            onChange={(e) => setTiketReplyText(e.target.value)}
                            placeholder="Tulis tanggapan atau tindak lanjut..."
                            className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white"
                          />
                          <div className="flex flex-wrap items-center justify-between gap-2">
                            <ModernSelect
                              value={tiketReplyStatus}
                              onChange={(val) => setTiketReplyStatus(val)}
                              className="w-36"
                              options={[
                                { value: 'Diproses', label: 'Diproses' },
                                { value: 'Selesai', label: 'Selesai' },
                                { value: 'Diarsipkan', label: 'Diarsipkan' },
                              ]}
                            />
                            <button type="submit" className="px-5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold cursor-pointer">
                              Kirim Balasan
                            </button>
                          </div>
                        </form>
                      </div>
                    )}
                  </div>
                )}
                </div>
              </div>
            );
          })()}

          {/* ======================================================= */}
          {/* PANEL LAPORAN & REKAP AKADEMIK & PRESENSI               */}
          {/* ======================================================= */}
          {activeMenu === 'laporan' && (() => {
            const updateRepFilter = (patch) => {
              const next = { ...reportFilters, ...patch };
              setReportFilters(next);
              loadReports(next);
            };
            const attBadge = (lbl) => {
              if (lbl === 'Aman') return <span className="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold">Aman</span>;
              if (lbl === 'Perlu Perhatian') return <span className="px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200 text-[10px] font-bold">Perlu Perhatian</span>;
              if (lbl === 'Peringatan / Kurang') return <span className="px-2 py-0.5 rounded-full bg-rose-50 text-rose-700 border border-rose-200 text-[10px] font-bold">Peringatan</span>;
              return <span className="px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[10px] font-bold">{lbl}</span>;
            };
            const gradeBadge = (lbl) => {
              if (lbl === 'Tuntas') return <span className="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold">Tuntas</span>;
              if (lbl === 'Perlu Remedial') return <span className="px-2 py-0.5 rounded-full bg-rose-50 text-rose-700 border border-rose-200 text-[10px] font-bold">Perlu Remedial</span>;
              return <span className="px-2 py-0.5 rounded-full bg-slate-100 text-slate-500 text-[10px] font-bold">{lbl}</span>;
            };
            const tabItems = [
              { key: 'attendance', label: 'Presensi Mapel' },
              { key: 'teacher_activity', label: 'KBM & Guru' },
              { key: 'grades', label: 'Nilai & Ketuntasan' },
              { key: 'class_participation', label: 'Partisipasi Kelas' },
              { key: 'tickets', label: 'Tiket Bantuan' },
            ];

            return (
              <div className="flex flex-col gap-5 w-full lg:h-[calc(100vh-4rem)] lg:overflow-hidden print:h-auto print:overflow-visible">
                {/* Kop Resmi Khusus Cetak PDF */}
                <div className="hidden print:block border-b-2 border-slate-900 pb-3 mb-2 text-center">
                  <h1 className="text-lg font-extrabold uppercase">SMK Muhammadiyah 1 Sukoharjo</h1>
                  <p className="text-xs">Laporan &amp; Rekapitulasi Akademik • TA {reportData.meta?.academic_year} • Semester {reportData.meta?.semester}</p>
                  <p className="text-xs font-bold mt-1">
                    Kelas: {reportData.meta?.selected_class_name} • Mapel: {reportData.meta?.selected_subject_name}
                  </p>
                </div>

                {/* Header Banner */}
                <div className="relative overflow-hidden shrink-0 bg-gradient-to-br from-white via-[#eff6ff] to-[#dbeafe] text-slate-900 rounded-3xl p-4 sm:p-6 lg:px-7 lg:py-4 lg:min-h-[188px] flex flex-col lg:flex-row justify-between items-center gap-4 lg:gap-6 shadow-sm border border-blue-200/70 print:hidden">
                  {/* Elemen dekoratif selaras palet maskot laporan & rekap (Biru, Kuning/Emas, Hijau, Krem) */}
                  <div className="pointer-events-none absolute -top-12 right-16 w-32 h-32 rounded-full border-[10px] border-blue-200/50"></div>
                  <div className="pointer-events-none absolute -bottom-14 right-48 w-36 h-36 rounded-full bg-emerald-200/30 blur-xl"></div>
                  <div className="pointer-events-none absolute -top-10 left-1/3 w-36 h-36 rounded-full bg-amber-200/25 blur-2xl"></div>
                  <svg className="pointer-events-none absolute inset-0 w-full h-full opacity-[0.2]" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                      <pattern id="laporanHeroDots" width="24" height="24" patternUnits="userSpaceOnUse">
                        <circle cx="2" cy="2" r="1.2" fill="#93c5fd" />
                      </pattern>
                    </defs>
                    <rect width="100%" height="100%" fill="url(#laporanHeroDots)" />
                  </svg>
                  {/* Sparkles */}
                  <svg className="hidden md:block pointer-events-none absolute top-5 right-[330px] w-4 h-4 text-amber-400" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2l2.2 6.8L21 11l-6.8 2.2L12 20l-2.2-6.8L3 11l6.8-2.2L12 2z" />
                  </svg>
                  <svg className="hidden md:block pointer-events-none absolute bottom-5 right-[350px] w-3 h-3 text-emerald-500/80" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2l2.2 6.8L21 11l-6.8 2.2L12 20l-2.2-6.8L3 11l6.8-2.2L12 2z" />
                  </svg>

                  <div className="relative z-10 flex-1 min-w-0">
                    <div className="flex flex-wrap items-center gap-2 mb-2">
                      <span className="inline-flex items-center gap-1.5 bg-blue-100/80 border border-blue-200/80 text-[11px] font-bold px-3 py-1 rounded-full text-blue-700">
                        <span className="w-2 h-2 rounded-full bg-emerald-500"></span>
                        Real-Time Database • TA {reportData.meta?.academic_year}
                      </span>
                      <span className="hidden sm:inline-flex items-center text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200/70">Presensi</span>
                      <span className="hidden sm:inline-flex items-center text-[10px] font-bold px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200/70">Nilai</span>
                    </div>
                    <h2 className="text-xl md:text-2xl font-extrabold tracking-tight text-slate-900">Laporan &amp; Rekap</h2>
                    <p className="text-xs text-slate-600 mt-1 max-w-xl">Pantau rekapitulasi presensi per mata pelajaran, kegiatan belajar mengajar, nilai siswa, dan ekspor dokumen resmi SMK Muhammadiyah 1 Sukoharjo.</p>

                    <div className="flex flex-wrap items-center gap-2 mt-3.5">
                      <a
                        href={buildReportExportUrl()}
                        className="bg-white hover:bg-blue-50 text-slate-700 hover:text-blue-700 border border-slate-200 hover:border-blue-200 rounded-xl px-4 py-2 text-xs font-bold transition inline-flex items-center gap-1.5 shadow-2xs"
                      >
                        <svg className="w-3.5 h-3.5" fill="none" stroke="currentColor" strokeWidth="2.2" viewBox="0 0 24 24">
                          <path strokeLinecap="round" strokeLinejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        <span>Ekspor Data</span>
                      </a>
                      <button
                        type="button"
                        onClick={() => window.print()}
                        className="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-sm shadow-blue-600/20 transition cursor-pointer"
                      >
                        Cetak / Simpan PDF
                      </button>
                    </div>
                  </div>

                  {/* Maskot Laporan & Rekap */}
                  <div className="relative z-10 w-full md:w-[250px] max-w-[250px] md:-my-2 md:mr-14 shrink-0 flex items-center justify-center">
                    <div className="pointer-events-none absolute inset-x-8 bottom-0 h-5 rounded-full bg-blue-900/15 blur-lg"></div>
                    <img
                      src="/media/maskot-laporan-rekap"
                      alt="Maskot Burung Hantu Laporan & Rekap"
                      className="relative z-10 w-full h-auto max-h-[164px] object-contain drop-shadow-[0_10px_18px_rgba(30,64,175,0.18)] hover:scale-[1.03] transition-transform duration-300 select-none pointer-events-none"
                    />
                  </div>
                </div>

                {/* Bar Filter Global */}
                <div className="relative z-20 shrink-0 bg-white rounded-2xl border border-slate-200 p-4 shadow-xs grid grid-cols-2 md:grid-cols-6 gap-2.5 text-xs print:hidden">
                  <ModernSelect
                    value={reportFilters.academic_year}
                    onChange={(val) => updateRepFilter({ academic_year: val })}
                    options={[
                      { value: '2026/2027', label: 'TA 2026/2027' },
                      { value: '2025/2026', label: 'TA 2025/2026' },
                    ]}
                  />
                  <ModernSelect
                    value={reportFilters.semester}
                    onChange={(val) => updateRepFilter({ semester: val })}
                    options={[
                      { value: 'Gasal', label: 'Semester Gasal' },
                      { value: 'Genap', label: 'Semester Genap' },
                    ]}
                  />
                  <ModernSelect
                    value={reportFilters.class_id || (reportData.meta?.selected_class_id || '')}
                    onChange={(val) => updateRepFilter({ class_id: val })}
                    placeholder="Pilih Kelas"
                    options={(reportData.filters?.classes || []).map((c) => ({ value: c.id, label: c.name }))}
                  />
                  <ModernSelect
                    value={reportFilters.subject_id || (reportData.meta?.selected_subject_id || '')}
                    onChange={(val) => updateRepFilter({ subject_id: val })}
                    placeholder="Pilih Mapel"
                    options={(reportData.filters?.subjects || []).map((s) => ({ value: s.id, label: s.name }))}
                  />
                  <input type="date" value={reportFilters.date_from} onChange={(e) => updateRepFilter({ date_from: e.target.value })} className="px-3 py-2 rounded-xl border border-slate-200 bg-white hover:border-blue-300 focus:border-blue-500 focus:outline-none transition" />
                  <input type="date" value={reportFilters.date_to} onChange={(e) => updateRepFilter({ date_to: e.target.value })} className="px-3 py-2 rounded-xl border border-slate-200 bg-white hover:border-blue-300 focus:border-blue-500 focus:outline-none transition" />
                </div>

                {/* 4 Kartu Ringkasan Eksekutif */}
                <div className="shrink-0 grid grid-cols-2 lg:grid-cols-4 gap-4 print:hidden">
                  <div className="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
                    <p className="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Rata-Rata Kehadiran</p>
                    <p className="text-2xl font-extrabold text-emerald-600 mt-1">{reportData.summary?.avg_attendance ?? 0}%</p>
                  </div>
                  <div className="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
                    <p className="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Pertemuan &amp; Materi</p>
                    <p className="text-2xl font-extrabold text-blue-700 mt-1">{reportData.summary?.total_sessions_materials ?? 0}</p>
                  </div>
                  <div className="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
                    <p className="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Pengumpulan Tugas</p>
                    <p className="text-2xl font-extrabold text-indigo-600 mt-1">{reportData.summary?.avg_submission_rate ?? 0}%</p>
                  </div>
                  <div className="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
                    <p className="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Rata-Rata Nilai</p>
                    <p className="text-2xl font-extrabold text-amber-600 mt-1">{reportData.summary?.avg_grade ?? 0}</p>
                  </div>
                </div>

                {/* Navigasi 5 Tab */}
                <div className="shrink-0 flex flex-wrap bg-white border border-slate-200 p-1 rounded-2xl shadow-2xs gap-1 print:hidden">
                  {tabItems.map((tb) => (
                    <button
                      key={tb.key}
                      type="button"
                      onClick={() => setReportTab(tb.key)}
                      className={`px-3.5 py-2 rounded-xl text-xs font-bold transition cursor-pointer ${
                        reportTab === tb.key ? 'bg-blue-600 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50'
                      }`}
                    >
                      {tb.label}
                    </button>
                  ))}
                </div>

                {/* Konten Tab Aktif */}
                <div className="smk-thin-scroll bg-white rounded-2xl border border-slate-200 shadow-xs p-5 space-y-4 lg:flex-1 lg:min-h-0 lg:overflow-y-auto print:overflow-visible print:max-h-none">
                  {reportTab === 'attendance' && (
                    <div className="p-3 rounded-xl bg-blue-50/70 border border-blue-100 text-xs flex flex-wrap justify-between gap-2">
                      <span><b>Kelas:</b> {reportData.meta?.selected_class_name} • <b>Mapel:</b> {reportData.meta?.selected_subject_name}</span>
                      <span><b>Guru Pengampu:</b> {reportData.meta?.teacher_name} • <b>Slot Jadwal:</b> {reportData.meta?.total_sessions ?? 0}</span>
                    </div>
                  )}

                  {reportLoading ? (
                    <div className="p-10 text-center text-xs text-slate-400">Memuat data laporan...</div>
                  ) : (
                    <div className="smk-thin-scroll overflow-x-auto border border-slate-200 rounded-2xl">
                      {reportTab === 'attendance' && (
                        <table className="w-full text-left border-collapse text-xs min-w-[720px]">
                          <thead>
                            <tr className="bg-slate-50 border-b border-slate-200 text-[10px] uppercase text-slate-500 font-bold">
                              <th className="px-3 py-3">No</th>
                              <th className="px-3 py-3">NISN</th>
                              <th className="px-4 py-3">Nama Siswa</th>
                              <th className="px-3 py-3 text-center">Pertemuan</th>
                              <th className="px-3 py-3 text-center">H</th>
                              <th className="px-3 py-3 text-center">S</th>
                              <th className="px-3 py-3 text-center">I</th>
                              <th className="px-3 py-3 text-center">A</th>
                              <th className="px-3 py-3 text-center">%</th>
                              <th className="px-3 py-3 text-center">Status</th>
                            </tr>
                          </thead>
                          <tbody className="divide-y divide-slate-100">
                            {(reportData.tabs?.attendance || []).length === 0 ? (
                              <tr><td colSpan={10} className="px-4 py-8 text-center text-slate-400">Belum ada siswa terdaftar pada kelas ini.</td></tr>
                            ) : reportData.tabs.attendance.map((r) => (
                              <tr key={r.student_id} className="hover:bg-slate-50/60">
                                <td className="px-3 py-2.5">{r.no}</td>
                                <td className="px-3 py-2.5 font-mono">{r.nisn}</td>
                                <td className="px-4 py-2.5 font-bold text-slate-900">{r.name}</td>
                                <td className="px-3 py-2.5 text-center">{r.total_sessions}</td>
                                <td className="px-3 py-2.5 text-center font-bold text-emerald-700">{r.hadir}</td>
                                <td className="px-3 py-2.5 text-center font-bold text-blue-600">{r.sakit}</td>
                                <td className="px-3 py-2.5 text-center font-bold text-amber-600">{r.izin}</td>
                                <td className="px-3 py-2.5 text-center font-bold text-rose-600">{r.alpa}</td>
                                <td className="px-3 py-2.5 text-center font-mono">{r.percent}%</td>
                                <td className="px-3 py-2.5 text-center">{attBadge(r.status_label)}</td>
                              </tr>
                            ))}
                          </tbody>
                        </table>
                      )}

                      {reportTab === 'teacher_activity' && (
                        <table className="w-full text-left border-collapse text-xs min-w-[740px]">
                          <thead>
                            <tr className="bg-slate-50 border-b border-slate-200 text-[10px] uppercase text-slate-500 font-bold">
                              <th className="px-4 py-3">Nama Guru &amp; NIP</th>
                              <th className="px-3 py-3 text-center">Kelas Diajar</th>
                              <th className="px-3 py-3 text-center">Slot Jadwal</th>
                              <th className="px-3 py-3 text-center">Materi Terbit</th>
                              <th className="px-3 py-3 text-center">Tugas Dibuat</th>
                              <th className="px-3 py-3 text-center">Belum Dikoreksi</th>
                              <th className="px-3 py-3 text-center">Status</th>
                            </tr>
                          </thead>
                          <tbody className="divide-y divide-slate-100">
                            {(reportData.tabs?.teacher_activity || []).map((t) => (
                              <tr key={t.id} className="hover:bg-slate-50/60">
                                <td className="px-4 py-2.5"><p className="font-bold text-slate-900">{t.name}</p><p className="text-[10px] font-mono text-slate-400">NIP: {t.nip}</p></td>
                                <td className="px-3 py-2.5 text-center font-bold">{t.class_count}</td>
                                <td className="px-3 py-2.5 text-center">{t.sessions_filled}</td>
                                <td className="px-3 py-2.5 text-center">{t.materials_published}</td>
                                <td className="px-3 py-2.5 text-center">{t.tasks_created}</td>
                                <td className="px-3 py-2.5 text-center font-bold text-rose-600">{t.ungraded}</td>
                                <td className="px-3 py-2.5 text-center">
                                  <span className={`px-2 py-0.5 rounded-full text-[10px] font-bold ${t.status === 'Aktif' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-500'}`}>{t.status}</span>
                                </td>
                              </tr>
                            ))}
                          </tbody>
                        </table>
                      )}

                      {reportTab === 'grades' && (
                        <table className="w-full text-left border-collapse text-xs min-w-[680px]">
                          <thead>
                            <tr className="bg-slate-50 border-b border-slate-200 text-[10px] uppercase text-slate-500 font-bold">
                              <th className="px-3 py-3">No</th>
                              <th className="px-3 py-3">NISN</th>
                              <th className="px-4 py-3">Nama Siswa</th>
                              <th className="px-3 py-3 text-center">Rata-Rata Tugas</th>
                              <th className="px-3 py-3 text-center">Rata-Rata Kuis</th>
                              <th className="px-3 py-3 text-center">Nilai Akhir</th>
                              <th className="px-3 py-3 text-center">Status</th>
                            </tr>
                          </thead>
                          <tbody className="divide-y divide-slate-100">
                            {(reportData.tabs?.grades || []).length === 0 ? (
                              <tr><td colSpan={7} className="px-4 py-8 text-center text-slate-400">Belum ada data nilai siswa untuk kelas ini.</td></tr>
                            ) : reportData.tabs.grades.map((g) => (
                              <tr key={g.no} className="hover:bg-slate-50/60">
                                <td className="px-3 py-2.5">{g.no}</td>
                                <td className="px-3 py-2.5 font-mono">{g.nisn}</td>
                                <td className="px-4 py-2.5 font-bold text-slate-900">{g.name}</td>
                                <td className="px-3 py-2.5 text-center font-mono">{g.avg_assignment}</td>
                                <td className="px-3 py-2.5 text-center font-mono">{g.avg_quiz}</td>
                                <td className="px-3 py-2.5 text-center font-extrabold text-blue-700">{g.final_score}</td>
                                <td className="px-3 py-2.5 text-center">{gradeBadge(g.status_label)}</td>
                              </tr>
                            ))}
                          </tbody>
                        </table>
                      )}

                      {reportTab === 'class_participation' && (
                        <table className="w-full text-left border-collapse text-xs min-w-[700px]">
                          <thead>
                            <tr className="bg-slate-50 border-b border-slate-200 text-[10px] uppercase text-slate-500 font-bold">
                              <th className="px-4 py-3">Nama Kelas</th>
                              <th className="px-4 py-3">Wali Kelas</th>
                              <th className="px-3 py-3 text-center">Siswa</th>
                              <th className="px-3 py-3 text-center">Kehadiran</th>
                              <th className="px-3 py-3 text-center">Tepat Waktu</th>
                              <th className="px-3 py-3 text-center">Terlambat</th>
                              <th className="px-3 py-3 text-center">Belum Kumpul</th>
                            </tr>
                          </thead>
                          <tbody className="divide-y divide-slate-100">
                            {(reportData.tabs?.class_participation || []).map((c) => (
                              <tr key={c.id} className="hover:bg-slate-50/60">
                                <td className="px-4 py-2.5 font-bold text-slate-900">{c.name}</td>
                                <td className="px-4 py-2.5 text-slate-700">{c.homeroom_teacher}</td>
                                <td className="px-3 py-2.5 text-center font-bold">{c.student_count}</td>
                                <td className="px-3 py-2.5 text-center">{c.avg_attendance}%</td>
                                <td className="px-3 py-2.5 text-center font-bold text-emerald-700">{c.on_time}</td>
                                <td className="px-3 py-2.5 text-center font-bold text-amber-600">{c.late}</td>
                                <td className="px-3 py-2.5 text-center font-bold text-rose-600">{c.missing}</td>
                              </tr>
                            ))}
                          </tbody>
                        </table>
                      )}

                      {reportTab === 'tickets' && (
                        <table className="w-full text-left border-collapse text-xs min-w-[640px]">
                          <thead>
                            <tr className="bg-slate-50 border-b border-slate-200 text-[10px] uppercase text-slate-500 font-bold">
                              <th className="px-4 py-3">Kategori Tiket</th>
                              <th className="px-3 py-3 text-center">Total</th>
                              <th className="px-3 py-3 text-center">Selesai</th>
                              <th className="px-3 py-3 text-center">Diproses</th>
                              <th className="px-3 py-3 text-center">Spam</th>
                              <th className="px-3 py-3 text-center">Rata-Rata Respons (Jam)</th>
                            </tr>
                          </thead>
                          <tbody className="divide-y divide-slate-100">
                            {(reportData.tabs?.tickets || []).length === 0 ? (
                              <tr><td colSpan={6} className="px-4 py-8 text-center text-slate-400">Belum ada data tiket bantuan masuk.</td></tr>
                            ) : reportData.tabs.tickets.map((tk) => (
                              <tr key={tk.category} className="hover:bg-slate-50/60">
                                <td className="px-4 py-2.5 font-bold text-slate-900">{tk.category}</td>
                                <td className="px-3 py-2.5 text-center font-bold">{tk.total}</td>
                                <td className="px-3 py-2.5 text-center text-emerald-700 font-bold">{tk.resolved}</td>
                                <td className="px-3 py-2.5 text-center text-amber-600 font-bold">{tk.pending}</td>
                                <td className="px-3 py-2.5 text-center text-rose-600 font-bold">{tk.spam}</td>
                                <td className="px-3 py-2.5 text-center font-mono">{tk.avg_response_hours} jam</td>
                              </tr>
                            ))}
                          </tbody>
                        </table>
                      )}
                    </div>
                  )}

                  {/* Kolom Tanda Tangan Resmi Khusus Cetak PDF */}
                  <div className="hidden print:grid grid-cols-3 gap-6 pt-10 text-center text-xs">
                    <div>
                      <p>Mengetahui,</p>
                      <p className="font-bold">Kepala Sekolah</p>
                      <div className="h-16" />
                      <p className="font-bold underline">( ................................ )</p>
                    </div>
                    <div>
                      <p>Sukoharjo, ........................</p>
                      <p className="font-bold">Waka Kurikulum</p>
                      <div className="h-16" />
                      <p className="font-bold underline">( ................................ )</p>
                    </div>
                    <div>
                      <p>&nbsp;</p>
                      <p className="font-bold">Guru Mata Pelajaran</p>
                      <div className="h-16" />
                      <p className="font-bold underline">{reportData.meta?.teacher_name || '( ................................ )'}</p>
                    </div>
                  </div>
                </div>
              </div>
            );
          })()}

          {/* ======================================================= */}
          {/* PANEL PENGATURAN SEKOLAH (OPERASIONAL)                  */}
          {/* ======================================================= */}
          {activeMenu === 'pengaturan' && (
            <form onSubmit={handleSaveSchoolSettings} className="flex flex-col gap-5 w-full text-xs lg:h-[calc(100vh-4rem)] lg:overflow-hidden">
              {/* Header */}
              <div className="relative overflow-hidden shrink-0 bg-gradient-to-br from-white via-[#eff6ff] to-[#dbeafe] text-slate-900 rounded-3xl p-4 sm:p-6 lg:px-7 lg:py-4 lg:min-h-[188px] flex flex-col lg:flex-row justify-between items-center gap-4 lg:gap-6 shadow-sm border border-blue-200/70">
                {/* Elemen dekoratif selaras palet maskot pengaturan sekolah (Biru, Kuning/Emas, Ungu, Hijau) */}
                <div className="pointer-events-none absolute -top-12 right-16 w-32 h-32 rounded-full border-[10px] border-blue-200/50"></div>
                <div className="pointer-events-none absolute -bottom-14 right-48 w-36 h-36 rounded-full bg-purple-200/30 blur-xl"></div>
                <div className="pointer-events-none absolute -top-10 left-1/3 w-36 h-36 rounded-full bg-emerald-200/25 blur-2xl"></div>
                <svg className="pointer-events-none absolute inset-0 w-full h-full opacity-[0.2]" xmlns="http://www.w3.org/2000/svg">
                  <defs>
                    <pattern id="pengaturanHeroDots" width="24" height="24" patternUnits="userSpaceOnUse">
                      <circle cx="2" cy="2" r="1.2" fill="#93c5fd" />
                    </pattern>
                  </defs>
                  <rect width="100%" height="100%" fill="url(#pengaturanHeroDots)" />
                </svg>
                {/* Sparkles */}
                <svg className="hidden md:block pointer-events-none absolute top-5 right-[330px] w-4 h-4 text-amber-400" viewBox="0 0 24 24" fill="currentColor">
                  <path d="M12 2l2.2 6.8L21 11l-6.8 2.2L12 20l-2.2-6.8L3 11l6.8-2.2L12 2z" />
                </svg>
                <svg className="hidden md:block pointer-events-none absolute bottom-5 right-[350px] w-3 h-3 text-purple-400/80" viewBox="0 0 24 24" fill="currentColor">
                  <path d="M12 2l2.2 6.8L21 11l-6.8 2.2L12 20l-2.2-6.8L3 11l6.8-2.2L12 2z" />
                </svg>

                <div className="relative z-10 flex-1 min-w-0">
                  <div className="flex flex-wrap items-center gap-2 mb-2">
                    <span className="inline-flex items-center gap-1.5 bg-blue-100/80 border border-blue-200/80 text-[11px] font-bold px-3 py-1 rounded-full text-blue-700">
                      <span className="w-2 h-2 rounded-full bg-amber-400"></span>
                      Admin Sekolah • Operator / Tata Usaha / Kurikulum
                    </span>
                    <span className="hidden sm:inline-flex items-center text-[10px] font-bold px-2 py-0.5 rounded-full bg-purple-50 text-purple-700 border border-purple-200/70">Kalender</span>
                    <span className="hidden sm:inline-flex items-center text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200/70">Standar KKM</span>
                  </div>
                  <h2 className="text-xl md:text-2xl font-extrabold tracking-tight text-slate-900">Pengaturan Sekolah</h2>
                  <p className="text-xs text-slate-600 mt-1 max-w-xl">Kelola identitas kop dokumen resmi, kalender semester aktif, serta standar KKM dan kehadiran sekolah.</p>
                </div>

                {/* Maskot Pengaturan Sekolah */}
                <div className="relative z-10 w-full md:w-[250px] max-w-[250px] md:-my-2 md:mr-14 shrink-0 flex items-center justify-center">
                  <div className="pointer-events-none absolute inset-x-8 bottom-0 h-5 rounded-full bg-blue-900/15 blur-lg"></div>
                  <img
                    src="/media/maskot-pengaturan-sekolah"
                    alt="Maskot Burung Hantu Pengaturan Sekolah"
                    className="relative z-10 w-full h-auto max-h-[164px] object-contain drop-shadow-[0_10px_18px_rgba(30,64,175,0.18)] hover:scale-[1.03] transition-transform duration-300 select-none pointer-events-none"
                  />
                </div>
              </div>

              <div className="smk-thin-scroll flex flex-col gap-5 lg:flex-1 lg:min-h-0 lg:overflow-y-auto pr-1 pb-2">
              {/* Bagian 1: Identitas & Kop Dokumen Sekolah */}
              <div className="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 space-y-5">
                <div>
                  <h3 className="text-base font-extrabold text-slate-900">1. Identitas &amp; Kop Dokumen Sekolah</h3>
                  <p className="text-[11px] text-slate-500">Otomatis dipakai pada kop Cetak Jadwal (PDF), Laporan &amp; Rekap (PDF), dan Sertifikat Kelulusan Siswa.</p>
                </div>

                {/* Pratinjau Kop Surat Langsung */}
                <div className="p-4 rounded-2xl bg-slate-50 border border-slate-200 flex items-center gap-4">
                  <img
                    src={schoolLogoPreview || schoolSettings.logo_url || '/images/logo-smk-mutuharjo.png'}
                    alt="Logo Sekolah"
                    className="w-16 h-16 object-contain rounded-xl bg-white border border-slate-200 p-1 shrink-0"
                  />
                  <div className="min-w-0">
                    <p className="text-[10px] font-bold uppercase tracking-wider text-blue-600">Pratinjau Kop Surat Resmi</p>
                    <p className="text-base font-extrabold text-slate-900 uppercase truncate">{schoolSettings.school_name || 'SMK Muhammadiyah 1 Sukoharjo'}</p>
                    <p className="text-[11px] text-slate-600 truncate">
                      {schoolSettings.address || 'Alamat sekolah belum diisi'}
                    </p>
                    <p className="text-[10px] text-slate-500 truncate">
                      NPSN: {schoolSettings.npsn || '-'} • Telp: {schoolSettings.phone || '-'} • Email: {schoolSettings.email || '-'}
                    </p>
                  </div>
                </div>

                <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <div>
                    <label className="font-bold text-slate-700 block mb-1">Nama Sekolah *</label>
                    <input type="text" required value={schoolSettings.school_name} onChange={(e) => setSchoolSettings((p) => ({ ...p, school_name: e.target.value }))} className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 font-semibold" />
                  </div>
                  <div>
                    <label className="font-bold text-slate-700 block mb-1">NPSN</label>
                    <input type="text" value={schoolSettings.npsn} onChange={(e) => setSchoolSettings((p) => ({ ...p, npsn: e.target.value }))} className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 font-mono" />
                  </div>
                  <div className="md:col-span-2">
                    <label className="font-bold text-slate-700 block mb-1">Alamat Lengkap</label>
                    <input type="text" value={schoolSettings.address} onChange={(e) => setSchoolSettings((p) => ({ ...p, address: e.target.value }))} className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200" />
                  </div>
                  <div>
                    <label className="font-bold text-slate-700 block mb-1">Email Resmi</label>
                    <input type="email" value={schoolSettings.email} onChange={(e) => setSchoolSettings((p) => ({ ...p, email: e.target.value }))} className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200" />
                  </div>
                  <div>
                    <label className="font-bold text-slate-700 block mb-1">Telepon Resmi</label>
                    <input type="text" value={schoolSettings.phone} onChange={(e) => setSchoolSettings((p) => ({ ...p, phone: e.target.value }))} className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200" />
                  </div>
                  <div>
                    <label className="font-bold text-slate-700 block mb-1">Nama Kepala Sekolah &amp; Gelar</label>
                    <input type="text" value={schoolSettings.principal_name} onChange={(e) => setSchoolSettings((p) => ({ ...p, principal_name: e.target.value }))} placeholder="Contoh: Drs. H. Ahmad, M.Pd." className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200" />
                  </div>
                  <div>
                    <label className="font-bold text-slate-700 block mb-1">NIP / NBM Kepala Sekolah</label>
                    <input type="text" value={schoolSettings.principal_nip} onChange={(e) => setSchoolSettings((p) => ({ ...p, principal_nip: e.target.value }))} className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 font-mono" />
                  </div>
                  <div className="md:col-span-2">
                    <label className="font-bold text-slate-700 block mb-1">Unggah Logo Sekolah (Opsional, JPG/PNG/WEBP, Maks. 2 MB)</label>
                    <input
                      type="file"
                      accept=".jpg,.jpeg,.png,.webp"
                      onChange={(e) => {
                        const f = e.target.files?.[0] || null;
                        setSchoolLogoFile(f);
                        setSchoolLogoPreview(f ? URL.createObjectURL(f) : null);
                      }}
                      className="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white text-[11px]"
                    />
                  </div>
                </div>
              </div>

              {/* Bagian 2: Kalender Akademik & Semester Aktif */}
              <div className="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 space-y-4">
                <div>
                  <h3 className="text-base font-extrabold text-slate-900">2. Kalender Akademik &amp; Semester Aktif</h3>
                  <p className="text-[11px] text-slate-500">Menjadi filter default otomatis pada menu Manajemen Kelas, Jadwal Pelajaran, dan Laporan &amp; Rekap.</p>
                </div>
                <div className="shrink-0 grid grid-cols-1 md:grid-cols-3 gap-4">
                  <div>
                    <label className="font-bold text-slate-700 block mb-1">Tahun Ajaran Aktif *</label>
                    <input type="text" required value={schoolSettings.academic_year} onChange={(e) => setSchoolSettings((p) => ({ ...p, academic_year: e.target.value }))} placeholder="2026/2027" className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 font-semibold" />
                  </div>
                  <div>
                    <label className="font-bold text-slate-700 block mb-1">Semester Aktif *</label>
                    <ModernSelect
                      value={schoolSettings.semester}
                      onChange={(val) => setSchoolSettings((p) => ({ ...p, semester: val }))}
                      options={[
                        { value: 'Gasal', label: 'Gasal' },
                        { value: 'Genap', label: 'Genap' },
                      ]}
                    />
                  </div>
                  <div>
                    <label className="font-bold text-slate-700 block mb-1">Tanggal Mulai Efektif Semester</label>
                    <input type="date" value={schoolSettings.semester_start_date} onChange={(e) => setSchoolSettings((p) => ({ ...p, semester_start_date: e.target.value }))} className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200" />
                  </div>
                </div>
              </div>

              {/* Bagian 3: Standar Ketuntasan & Kehadiran Sekolah */}
              <div className="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 space-y-4">
                <div>
                  <h3 className="text-base font-extrabold text-slate-900">3. Standar Ketuntasan &amp; Kehadiran Sekolah</h3>
                  <p className="text-[11px] text-slate-500">Menjadi acuan otomatis badge status Tuntas / Remedial dan peringatan kehadiran di menu Laporan &amp; Rekap.</p>
                </div>
                <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <div>
                    <label className="font-bold text-slate-700 block mb-1">Nilai KKM Standar Sekolah (1–100) *</label>
                    <input type="number" min={1} max={100} required value={schoolSettings.kkm_default} onChange={(e) => setSchoolSettings((p) => ({ ...p, kkm_default: Number(e.target.value) }))} className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 font-extrabold text-blue-700" />
                  </div>
                  <div>
                    <label className="font-bold text-slate-700 block mb-1">Batas Minimal Kehadiran (%) *</label>
                    <input type="number" min={1} max={100} required value={schoolSettings.min_attendance_percent} onChange={(e) => setSchoolSettings((p) => ({ ...p, min_attendance_percent: Number(e.target.value) }))} className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 font-extrabold text-emerald-700" />
                  </div>
                </div>
              </div>

              {/* Bar Simpan & Audit Trail */}
              <div className="bg-white rounded-2xl border border-slate-200 shadow-xs px-6 py-4 flex flex-wrap items-center justify-between gap-3">
                <p className="text-[11px] text-slate-500">
                  Terakhir diperbarui oleh <b className="text-slate-700">{schoolAudit.updated_by}</b> • {schoolAudit.updated_at}
                </p>
                <button
                  type="submit"
                  disabled={schoolSaving}
                  className="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold shadow-xs cursor-pointer disabled:opacity-60"
                >
                  {schoolSaving ? 'Menyimpan...' : 'Simpan Pengaturan Sekolah'}
                </button>
              </div>
              </div>
            </form>
          )}

        </main>

      </div>

      {/* ================= MODAL: CETAK KARTU LOGIN (LEBAR + GRID SEMUA KARTU) ================= */}
      {printCardModalOpen && (() => {
        const allClasses = (accountsData.classes && accountsData.classes.length > 0)
          ? accountsData.classes
          : (clsData.classes || []).map((c) => ({ id: c.id, name: c.name }));
        const majorFilteredClasses = (printCardMajor === 'all')
          ? allClasses
          : allClasses.filter((c) => String(c.name || '').toUpperCase().includes(printCardMajor));
        const roleList = accountsData[accountTab] || [];
        const q = printCardSearch.trim().toLowerCase();
        const matchedAccounts = roleList.filter((u) => {
          if (accountTab === 'siswa') {
            if (printCardMajor !== 'all' && !String(u.class_name || '').toUpperCase().includes(printCardMajor)) {
              return false;
            }
            if (printCardClassId !== 'all' && String(u.class_group_id || '') !== String(printCardClassId)) {
              return false;
            }
          }
          if (q) {
            return [u.name, u.username, u.nisn, u.nip, u.class_name].filter(Boolean).some((v) => String(v).toLowerCase().includes(q));
          }
          return true;
        });

        const selectedClsName = printCardClassId === 'all'
          ? (printCardMajor === 'all' ? 'Semua Kelas' : `Jurusan ${printCardMajor}`)
          : (allClasses.find((c) => String(c.id) === String(printCardClassId))?.name || 'Kelas Terpilih');
        const params = new URLSearchParams({ role: accountTab });
        if (accountTab === 'siswa') {
          if (printCardMajor !== 'all') params.set('major', printCardMajor);
          if (printCardClassId !== 'all') params.set('class_id', printCardClassId);
        }
        const printHref = `/admin/akun/cetak-kartu?${params.toString()}`;

        return (
          <div className="fixed inset-0 z-[70] bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-5">
            <div className="bg-white rounded-3xl max-w-6xl w-full max-h-[92vh] p-5 sm:p-6 shadow-2xl border border-slate-100 flex flex-col gap-4 text-xs overflow-hidden">
              {/* Header Fixed */}
              <div className="shrink-0 flex items-start justify-between gap-3">
                <div>
                  <p className="text-[10px] font-bold uppercase tracking-wider text-blue-600">Lembar Cetak A4 • 8 Kartu / Halaman</p>
                  <h3 className="text-lg sm:text-xl font-extrabold text-slate-900">
                    Cetak Kartu Login {accountTab === 'guru' ? 'Guru' : accountTab === 'wali' ? 'Wali Murid' : 'Siswa'}
                  </h3>
                </div>
                <button
                  type="button"
                  onClick={() => setPrintCardModalOpen(false)}
                  className="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center cursor-pointer shrink-0"
                >
                  &times;
                </button>
              </div>

              {/* Filter Bar: Jurusan, Kelas, Cari & Jumlah */}
              <div className="relative z-20 shrink-0 bg-slate-50 border border-slate-200 rounded-2xl p-3.5 flex flex-wrap items-end justify-between gap-3">
                <div className="flex flex-wrap items-end gap-2.5 flex-1 min-w-[260px]">
                  {accountTab === 'siswa' && (
                    <>
                      <div className="w-40">
                        <label className="font-bold text-slate-600 text-[10px] uppercase tracking-wider block mb-1">Jurusan</label>
                        <ModernSelect
                          value={printCardMajor}
                          onChange={(val) => {
                            setPrintCardMajor(String(val));
                            setPrintCardClassId('all');
                          }}
                          options={[
                            { value: 'all', label: 'Semua Jurusan' },
                            ...['RPL', 'TJKT', 'TE', 'TP', 'TO', 'TM'].map((m) => ({ value: m, label: m })),
                          ]}
                        />
                      </div>
                      <div className="w-44">
                        <label className="font-bold text-slate-600 text-[10px] uppercase tracking-wider block mb-1">Kelas</label>
                        <ModernSelect
                          value={printCardClassId}
                          onChange={(val) => setPrintCardClassId(String(val))}
                          options={[
                            { value: 'all', label: 'Semua Kelas' },
                            ...majorFilteredClasses.map((c) => ({ value: String(c.id), label: c.name })),
                          ]}
                        />
                      </div>
                    </>
                  )}
                  <div className="flex-1 min-w-[200px]">
                    <label className="font-bold text-slate-600 text-[10px] uppercase tracking-wider block mb-1">Cari Akun</label>
                    <input
                      type="text"
                      value={printCardSearch}
                      onChange={(e) => setPrintCardSearch(e.target.value)}
                      placeholder="Cari nama, NISN/NIP, atau username..."
                      className="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-xs text-slate-800 focus:border-blue-500 focus:outline-none"
                    />
                  </div>
                </div>

                <div className="px-3.5 py-2 rounded-xl bg-blue-50 border border-blue-100 text-blue-800 font-bold whitespace-nowrap">
                  {matchedAccounts.length} kartu • {selectedClsName}
                </div>
              </div>

              {/* Area Scrollable Grid Kartu */}
              <div className="smk-thin-scroll flex-1 min-h-0 overflow-y-auto bg-slate-100/70 border border-slate-200 rounded-2xl p-4">
                {matchedAccounts.length === 0 ? (
                  <div className="bg-white border border-dashed border-slate-300 rounded-2xl p-12 text-center text-slate-500 space-y-1">
                    <p className="font-bold text-slate-700 text-sm">Tidak ada kartu yang cocok dengan filter</p>
                    <p className="text-xs">Coba ubah filter jurusan, kelas, atau kata kunci pencarian.</p>
                  </div>
                ) : (
                  <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                    {matchedAccounts.map((acc) => (
                      <div
                        key={acc.id}
                        className="relative w-full overflow-hidden rounded-xl border border-slate-200 shadow-sm bg-white"
                        style={ { aspectRatio: '1580 / 995', containerType: 'inline-size' } }
                      >
                        <img
                          src={accountTab === 'guru' ? '/media/template-kartu-login-guru' : accountTab === 'wali' ? '/media/template-kartu-login-wali' : '/media/template-kartu-login'}
                          alt={`Kartu Login ${acc.name}`}
                          className="w-full h-full object-cover select-none pointer-events-none"
                        />
                        {accountTab === 'siswa' ? (
                          <>
                            <span className="absolute left-[29.0%] right-[30.5%] top-[43.60%] -translate-y-1/2 font-bold text-[#0b1e4d] leading-[1.35] py-[0.15cqw] truncate" style={ { fontSize: '2.55cqw' } }>
                              {acc.nisn || '-'}
                            </span>
                            <span className="absolute left-[29.0%] right-[30.5%] top-[50.20%] -translate-y-1/2 font-bold text-[#0b1e4d] leading-[1.35] py-[0.15cqw] truncate" style={ { fontSize: '2.55cqw' } }>
                              {acc.name}
                            </span>
                            <span className="absolute left-[29.0%] right-[30.5%] top-[56.90%] -translate-y-1/2 font-bold text-[#0b1e4d] leading-[1.35] py-[0.15cqw] truncate" style={ { fontSize: '2.55cqw' } }>
                              {acc.class_name || '-'}
                            </span>
                            <span className="absolute left-[29.0%] right-[30.5%] top-[63.60%] -translate-y-1/2 font-semibold text-blue-800 leading-[1.35] py-[0.15cqw] truncate" style={ { fontSize: '2.25cqw' } }>
                              {window.location.origin}/login
                            </span>
                            <span className="absolute left-[29.0%] right-[30.5%] top-[70.30%] -translate-y-1/2 font-bold text-[#0b1e4d] leading-[1.35] py-[0.15cqw] truncate" style={ { fontSize: '2.55cqw' } }>
                              {acc.username}
                            </span>
                            <span className="absolute left-[29.0%] right-[30.5%] top-[76.80%] -translate-y-1/2 font-mono font-bold text-blue-700 leading-[1.35] py-[0.15cqw] truncate" style={ { fontSize: '2.50cqw' } }>
                              {acc.plain_password || '(Belum tercatat)'}
                            </span>
                          </>
                        ) : (
                          <>
                            <span className="absolute left-[29.0%] right-[30.5%] top-[46.80%] -translate-y-1/2 font-bold text-[#0b1e4d] leading-[1.35] py-[0.15cqw] truncate" style={ { fontSize: '2.55cqw' } }>
                              {acc.name}
                            </span>
                            <span className="absolute left-[29.0%] right-[30.5%] top-[54.50%] -translate-y-1/2 font-semibold text-blue-800 leading-[1.35] py-[0.15cqw] truncate" style={ { fontSize: '2.25cqw' } }>
                              {window.location.origin}/login
                            </span>
                            <span className="absolute left-[29.0%] right-[30.5%] top-[62.35%] -translate-y-1/2 font-bold text-[#0b1e4d] leading-[1.35] py-[0.15cqw] truncate" style={ { fontSize: '2.55cqw' } }>
                              {acc.username}
                            </span>
                            <span className="absolute left-[29.0%] right-[30.5%] top-[69.85%] -translate-y-1/2 font-mono font-bold text-blue-700 leading-[1.35] py-[0.15cqw] truncate" style={ { fontSize: '2.50cqw' } }>
                              {acc.plain_password || '(Belum tercatat)'}
                            </span>
                          </>
                        )}
                        <div className="absolute left-[81.5%] top-[41.5%] -translate-x-1/2 w-[21%] aspect-square rounded-md bg-white border border-slate-200 flex items-center justify-center text-slate-400 font-bold" style={ { fontSize: '2.1cqw' } }>
                          QR Code
                        </div>
                      </div>
                    ))}
                  </div>
                )}
              </div>

              {/* Footer Fixed */}
              <div className="shrink-0 flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-slate-100">
                <p className="text-[11px] text-slate-500">
                  QR Code asli otomatis dibuat pada lembar cetak PDF (grid 2×4 = 8 kartu/halaman A4).
                </p>
                <div className="flex items-center gap-2">
                  <button
                    type="button"
                    onClick={() => setPrintCardModalOpen(false)}
                    className="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold cursor-pointer"
                  >
                    Tutup
                  </button>
                  <a
                    href={printHref}
                    className={`px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold shadow-sm inline-flex items-center gap-1.5 ${matchedAccounts.length === 0 ? 'opacity-50 pointer-events-none' : ''}`}
                  >
                    <svg className="w-3.5 h-3.5" fill="none" stroke="currentColor" strokeWidth="2.2" viewBox="0 0 24 24">
                      <path strokeLinecap="round" strokeLinejoin="round" d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2M6 14h12v8H6v-8z" />
                    </svg>
                    <span>Buat &amp; Cetak Kartu ({matchedAccounts.length})</span>
                  </a>
                </div>
              </div>
            </div>
          </div>
        );
      })()}

      {/* ================= MODAL: TAMBAH / EDIT AKUN (+ RELASI WALI MURID ↔ SISWA) ================= */}
      {accountModal && (
        <div className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto">
          <div className="bg-white rounded-3xl max-w-xl w-full p-6 shadow-2xl border border-slate-100 my-8">
            <div className="flex items-center justify-between border-b border-slate-100 pb-3.5 mb-4">
              <div>
                <p className="text-[10px] font-bold uppercase tracking-wider text-blue-600">
                  {accountModal.mode === 'add' ? 'Tambah Akun Baru' : 'Edit Akun'}
                </p>
                <h3 className="text-base font-extrabold text-slate-900">
                  {accountModal.role_group === 'siswa' ? 'Akun Siswa' : accountModal.role_group === 'guru' ? 'Akun Guru' : 'Akun Wali Murid'}
                </h3>
              </div>
              <button type="button" onClick={() => setAccountModal(null)} className="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center cursor-pointer">×</button>
            </div>

            <form onSubmit={handleSaveAccount} className="space-y-3.5 text-xs">
              {accountFormError && (
                <div className="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 font-semibold">{accountFormError}</div>
              )}
              <div className="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div className="sm:col-span-2">
                  <label className="font-bold text-slate-700 block mb-1">Nama Lengkap *</label>
                  <input type="text" required value={accountForm.name} onChange={(e) => setAccountForm({ ...accountForm, name: e.target.value })} className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-slate-800" />
                </div>
                <div>
                  <label className="font-bold text-slate-700 block mb-1">Jenis Kelamin *</label>
                  <select
                    value={accountForm.gender || 'L'}
                    onChange={(e) => setAccountForm({ ...accountForm, gender: e.target.value })}
                    className="w-full px-3 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-800 font-semibold"
                  >
                    <option value="L">Laki-laki (L)</option>
                    <option value="P">Perempuan (P)</option>
                  </select>
                </div>
              </div>
              <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                  <label className="font-bold text-slate-700 block mb-1">Username *</label>
                  <input type="text" required value={accountForm.username} onChange={(e) => setAccountForm({ ...accountForm, username: e.target.value })} className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 font-mono text-slate-800" />
                </div>
                <div>
                  <label className="font-bold text-slate-700 block mb-1">Email</label>
                  <input type="email" value={accountForm.email} onChange={(e) => setAccountForm({ ...accountForm, email: e.target.value })} className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-slate-800" />
                </div>
              </div>
              {accountModal.role_group === 'siswa' && (
                <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                  <div>
                    <label className="font-bold text-slate-700 block mb-1">NISN</label>
                    <input
                      type="text"
                      value={accountForm.nisn}
                      onChange={(e) => setAccountForm({ ...accountForm, nisn: e.target.value })}
                      placeholder="Contoh: 0081234567"
                      className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 font-mono text-slate-800"
                    />
                  </div>
                  <div>
                    <label className="font-bold text-slate-700 block mb-1">Kelas *</label>
                    {(() => {
                      const clsOptions = (accountsData.classes && accountsData.classes.length > 0)
                        ? accountsData.classes
                        : (clsData.classes || []).map((c) => ({ id: c.id, name: c.name }));
                      if (clsOptions.length === 0) {
                        return (
                          <div className="px-3 py-2.5 rounded-xl border border-amber-200 bg-amber-50/80 text-[11px] text-amber-800 flex items-center justify-between gap-2">
                            <span className="font-medium">Belum ada kelas. Buat kelas dulu.</span>
                            <button
                              type="button"
                              onClick={() => {
                                setAccountModal(null);
                                handleSwitchMenu('kelas', 'Membuka Manajemen Kelas & Jurusan...');
                              }}
                              className="px-2 py-1 rounded-lg bg-amber-600 hover:bg-amber-700 text-white text-[10px] font-bold shrink-0 cursor-pointer"
                            >
                              Buat Kelas &rarr;
                            </button>
                          </div>
                        );
                      }
                      return (
                        <ModernSelect
                          value={accountForm.class_group_id || ''}
                          onChange={(val) => setAccountForm({ ...accountForm, class_group_id: val })}
                          placeholder="-- Pilih Kelas --"
                          options={clsOptions.map((c) => ({
                            value: String(c.id),
                            label: c.name,
                          }))}
                        />
                      );
                    })()}
                  </div>
                </div>
              )}
              {accountModal.role_group === 'guru' && (
                <div className="grid grid-cols-1 sm:grid-cols-3 gap-3">
                  <div>
                    <label className="font-bold text-slate-700 block mb-1">Kode Guru</label>
                    <input
                      type="text"
                      value={accountForm.internal_code || ''}
                      onChange={(e) => setAccountForm({ ...accountForm, internal_code: e.target.value.toUpperCase() })}
                      placeholder="Contoh: GR001"
                      className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 font-mono uppercase text-slate-800"
                    />
                  </div>
                  <div>
                    <label className="font-bold text-slate-700 block mb-1">NIP / NBM</label>
                    <input
                      type="text"
                      value={accountForm.nip || ''}
                      onChange={(e) => setAccountForm({ ...accountForm, nip: e.target.value })}
                      placeholder="Contoh: 198804152011011003"
                      className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 font-mono text-slate-800"
                    />
                  </div>
                  <div>
                    <label className="font-bold text-slate-700 block mb-1">Jabatan</label>
                    <input
                      type="text"
                      value={accountForm.display_title || ''}
                      onChange={(e) => setAccountForm({ ...accountForm, display_title: e.target.value })}
                      placeholder="Contoh: Guru Produktif RPL"
                      className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-slate-800"
                    />
                  </div>
                </div>
              )}
              {accountModal.role_group === 'wali' && (
                <div>
                  <label className="font-bold text-slate-700 block mb-1">No. HP / WhatsApp</label>
                  <input
                    type="text"
                    value={accountForm.phone || ''}
                    onChange={(e) => setAccountForm({ ...accountForm, phone: e.target.value })}
                    placeholder="Contoh: 081234567890"
                    className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 font-mono text-slate-800"
                  />
                </div>
              )}
              {accountModal.mode === 'edit' && (
                <div>
                  <label className="font-bold text-slate-700 block mb-1">Kata Sandi Sekarang</label>
                  {accountModal.user?.plain_password ? (
                    <div className="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 flex items-center justify-between gap-2">
                      <span className="font-mono font-bold text-slate-800 text-xs tracking-wide truncate select-all">
                        {showCurrentPwd ? accountModal.user.plain_password : '••••••••••••'}
                      </span>
                      <div className="flex items-center gap-1.5 shrink-0">
                        <button
                          type="button"
                          onClick={() => setShowCurrentPwd((v) => !v)}
                          title={showCurrentPwd ? 'Sembunyikan' : 'Lihat Kata Sandi'}
                          className="p-1.5 rounded-lg bg-white hover:bg-blue-50 border border-slate-200 text-slate-600 hover:text-blue-700 cursor-pointer transition"
                        >
                          {showCurrentPwd ? (
                            <svg className="w-3.5 h-3.5" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                              <path strokeLinecap="round" strokeLinejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                            </svg>
                          ) : (
                            <svg className="w-3.5 h-3.5" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                              <path strokeLinecap="round" strokeLinejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                              <path strokeLinecap="round" strokeLinejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                          )}
                        </button>
                        <button
                          type="button"
                          onClick={() => {
                            try {
                              navigator.clipboard.writeText(accountModal.user.plain_password);
                              showToast('Kata sandi disalin ke clipboard!');
                            } catch (err) {}
                          }}
                          className="px-2.5 py-1 rounded-lg bg-white hover:bg-blue-50 border border-slate-200 text-slate-700 hover:text-blue-700 text-[10px] font-bold cursor-pointer transition"
                        >
                          Salin
                        </button>
                      </div>
                    </div>
                  ) : (
                    <div className="w-full px-3.5 py-2.5 rounded-xl border border-amber-200 bg-amber-50/70 flex flex-wrap items-center justify-between gap-2">
                      <span className="text-[11px] font-medium text-amber-800">
                        Akun lama belum memiliki catatan sandi terenkripsi.
                      </span>
                      <button
                        type="button"
                        onClick={() => {
                          const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz23456789';
                          let pwd = 'Mutu';
                          for (let i = 0; i < 6; i++) pwd += chars[Math.floor(Math.random() * chars.length)];
                          setAccountForm((prev) => ({ ...prev, password: pwd }));
                          showToast('Password baru dibuat di kolom bawah. Klik Simpan Akun.');
                        }}
                        className="px-2.5 py-1 rounded-lg bg-amber-600 hover:bg-amber-700 text-white text-[10px] font-bold cursor-pointer shrink-0"
                      >
                        Generate Password Baru
                      </button>
                    </div>
                  )}
                  <p className="text-[10px] text-slate-400 mt-1">Tersimpan terenkripsi AES-256 dan hanya dapat dilihat oleh Admin Sekolah untuk cetak kartu login.</p>
                </div>
              )}

              <div>
                <label className="font-bold text-slate-700 block mb-1">
                  {accountModal.mode === 'add' ? 'Kata Sandi Awal *' : 'Kata Sandi Baru (Opsional)'}
                </label>
                <div className="flex items-center gap-2">
                  <input
                    type="text"
                    required={accountModal.mode === 'add'}
                    minLength={6}
                    value={accountForm.password}
                    onChange={(e) => setAccountForm({ ...accountForm, password: e.target.value })}
                    placeholder={accountModal.mode === 'add' ? 'Minimal 6 karakter' : 'Kosongkan jika tidak ingin mengubah kata sandi'}
                    className="flex-1 px-3.5 py-2.5 rounded-xl border border-slate-200 font-mono text-slate-800"
                  />
                  <button
                    type="button"
                    onClick={() => {
                      const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz23456789';
                      let pwd = 'Mutu';
                      for (let i = 0; i < 6; i++) pwd += chars[Math.floor(Math.random() * chars.length)];
                      setAccountForm((prev) => ({ ...prev, password: pwd }));
                    }}
                    className="px-3 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold shrink-0 cursor-pointer"
                  >
                    Generate
                  </button>
                </div>
              </div>

              {/* Searchable Multi-Select: Wali Murid -> Pilih Siswa / Anak Terhubung */}
              {accountModal.role_group === 'wali' && (
                <div className="pt-2 border-t border-slate-100 space-y-2">
                  <div className="flex items-center justify-between gap-2">
                    <label className="font-bold text-slate-700">Pilih Siswa / Anak Terhubung</label>
                    <select value={accountForm.relationship} onChange={(e) => setAccountForm({ ...accountForm, relationship: e.target.value })} className="px-2.5 py-1 rounded-lg border border-slate-200 bg-white text-[11px] font-semibold">
                      <option value="Ayah">Ayah</option>
                      <option value="Ibu">Ibu</option>
                      <option value="Wali">Wali</option>
                    </select>
                  </div>
                  {accountForm.linked_student_ids.length > 0 && (
                    <div className="flex flex-wrap gap-1.5">
                      {accountForm.linked_student_ids.map((sid) => {
                        const st = accountsData.siswa.find((x) => x.id === sid);
                        if (!st) return null;
                        return (
                          <span key={sid} className="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-blue-50 text-blue-700 border border-blue-200 text-[11px] font-bold">
                            <span>{st.name} • {st.class_name}</span>
                            <button type="button" onClick={() => setAccountForm((prev) => ({ ...prev, linked_student_ids: prev.linked_student_ids.filter((id) => id !== sid) }))} className="text-blue-500 hover:text-rose-600 cursor-pointer">×</button>
                          </span>
                        );
                      })}
                    </div>
                  )}
                  <input
                    type="text"
                    value={linkSearchQuery}
                    onChange={(e) => setLinkSearchQuery(e.target.value)}
                    placeholder="Cari siswa berdasarkan nama, NISN, atau kelas..."
                    className="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs"
                  />
                  <div className="max-h-40 overflow-y-auto border border-slate-200 rounded-xl divide-y divide-slate-100">
                    {accountsData.siswa
                      .filter((st) => {
                        const q = linkSearchQuery.trim().toLowerCase();
                        if (!q) return true;
                        return [st.name, st.nisn, st.class_name].filter(Boolean).some((v) => String(v).toLowerCase().includes(q));
                      })
                      .map((st) => {
                        const checked = accountForm.linked_student_ids.includes(st.id);
                        return (
                          <label key={st.id} className={`flex items-center gap-2.5 px-3 py-2 cursor-pointer transition ${checked ? 'bg-blue-50/70' : 'hover:bg-slate-50'}`}>
                            <input
                              type="checkbox"
                              checked={checked}
                              onChange={() => setAccountForm((prev) => ({
                                ...prev,
                                linked_student_ids: checked
                                  ? prev.linked_student_ids.filter((id) => id !== st.id)
                                  : [...prev.linked_student_ids, st.id],
                              }))}
                              className="rounded text-blue-600 cursor-pointer"
                            />
                            <div className="min-w-0">
                              <p className="font-bold text-slate-800 truncate">{st.name} <span className="text-blue-600">• {st.class_name}</span></p>
                              <p className="text-[10px] text-slate-500 font-mono">NISN: {st.nisn}</p>
                            </div>
                          </label>
                        );
                      })}
                  </div>
                </div>
              )}

              {/* Searchable Multi-Select: Siswa -> Wali Murid Terhubung */}
              {accountModal.role_group === 'siswa' && (
                <div className="pt-2 border-t border-slate-100 space-y-2">
                  <label className="font-bold text-slate-700 block">Wali Murid Terhubung</label>
                  {accountForm.linked_parent_ids.length > 0 && (
                    <div className="flex flex-wrap gap-1.5">
                      {accountForm.linked_parent_ids.map((pid) => {
                        const pr = accountsData.wali.find((x) => x.id === pid);
                        if (!pr) return null;
                        return (
                          <span key={pid} className="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-bold">
                            <span>{pr.name}</span>
                            <button type="button" onClick={() => setAccountForm((prev) => ({ ...prev, linked_parent_ids: prev.linked_parent_ids.filter((id) => id !== pid) }))} className="text-emerald-600 hover:text-rose-600 cursor-pointer">×</button>
                          </span>
                        );
                      })}
                    </div>
                  )}
                  <input
                    type="text"
                    value={linkSearchQuery}
                    onChange={(e) => setLinkSearchQuery(e.target.value)}
                    placeholder="Cari nama atau username wali murid..."
                    className="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs"
                  />
                  <div className="max-h-36 overflow-y-auto border border-slate-200 rounded-xl divide-y divide-slate-100">
                    {accountsData.wali
                      .filter((pr) => {
                        const q = linkSearchQuery.trim().toLowerCase();
                        if (!q) return true;
                        return [pr.name, pr.username, pr.phone].filter(Boolean).some((v) => String(v).toLowerCase().includes(q));
                      })
                      .map((pr) => {
                        const checked = accountForm.linked_parent_ids.includes(pr.id);
                        return (
                          <label key={pr.id} className={`flex items-center gap-2.5 px-3 py-2 cursor-pointer transition ${checked ? 'bg-emerald-50/70' : 'hover:bg-slate-50'}`}>
                            <input
                              type="checkbox"
                              checked={checked}
                              onChange={() => setAccountForm((prev) => ({
                                ...prev,
                                linked_parent_ids: checked
                                  ? prev.linked_parent_ids.filter((id) => id !== pr.id)
                                  : [...prev.linked_parent_ids, pr.id],
                              }))}
                              className="rounded text-emerald-600 cursor-pointer"
                            />
                            <div>
                              <p className="font-bold text-slate-800">{pr.name}</p>
                              <p className="text-[10px] text-slate-500 font-mono">{pr.username}</p>
                            </div>
                          </label>
                        );
                      })}
                  </div>
                </div>
              )}

              <div className="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-100">
                <button type="button" onClick={() => setAccountModal(null)} className="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold cursor-pointer">Batal</button>
                <button type="submit" disabled={accountSaving} className="px-5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold shadow-xs cursor-pointer disabled:opacity-50">
                  {accountSaving ? 'Menyimpan...' : 'Simpan Akun'}
                </button>
              </div>
            </form>
          </div>
        </div>
      )}

      {/* ================= MODAL: RESET KATA SANDI CEPAT ================= */}
      {resetPwdModal && (
        <div className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
          <div className="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100">
            <div className="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
              <div>
                <p className="text-[10px] font-bold uppercase tracking-wider text-amber-600">Reset Kata Sandi</p>
                <h3 className="text-base font-extrabold text-slate-900">{resetPwdModal.name}</h3>
              </div>
              <button type="button" onClick={() => setResetPwdModal(null)} className="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center cursor-pointer">×</button>
            </div>
            <form onSubmit={handleSaveResetPassword} className="space-y-4 text-xs">
              <div>
                <label className="font-bold text-slate-700 block mb-1">Kata Sandi Baru *</label>
                <div className="flex items-center gap-2">
                  <input type="text" required minLength={6} value={resetPwdValue} onChange={(e) => setResetPwdValue(e.target.value)} placeholder="Minimal 6 karakter" className="flex-1 px-3.5 py-2.5 rounded-xl border border-slate-200 font-mono text-slate-800" />
                  <button type="button" onClick={generateTempPassword} className="px-3 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold shrink-0 cursor-pointer">
                    Generate
                  </button>
                </div>
              </div>
              <div className="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                <button type="button" onClick={() => setResetPwdModal(null)} className="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold cursor-pointer">Batal</button>
                <button type="submit" disabled={resetPwdSaving} className="px-5 py-2 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold cursor-pointer disabled:opacity-50">
                  {resetPwdSaving ? 'Menyimpan...' : 'Simpan Sandi Baru'}
                </button>
              </div>
            </form>
          </div>
        </div>
      )}

      {/* ================= MODAL: IMPOR DATA AKUN MASSAL (3 LANGKAH) ================= */}
      {importAccModalOpen && (
        <div className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto">
          <div className="bg-white rounded-3xl max-w-2xl w-full p-6 shadow-2xl border border-slate-100 my-8 space-y-5 text-xs">
            <div className="flex items-center justify-between border-b border-slate-100 pb-3.5">
              <div>
                <p className="text-[10px] font-bold uppercase tracking-wider text-blue-600">Impor Massal • {accountRoleLabel}</p>
                <h3 className="text-base font-extrabold text-slate-900">Impor Data Akun {accountRoleLabel}</h3>
              </div>
              <button type="button" onClick={() => !importAccExecuting && setImportAccModalOpen(false)} className="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center cursor-pointer">×</button>
            </div>

            {importAccError && (
              <div className="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 font-semibold">{importAccError}</div>
            )}

            {/* Langkah 1: Unduh Template Resmi */}
            <div className="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
              <div>
                <p className="font-bold text-slate-800">Langkah 1 — Unduh Template Resmi</p>
                <p className="text-[11px] text-slate-500 mt-0.5 font-mono">
                  {accountTab === 'siswa' && 'Kolom: nama_lengkap, jenis_kelamin, nisn, username, email, kelas, password_awal'}
                  {accountTab === 'guru' && 'Kolom: nama_lengkap, jenis_kelamin, nip, jabatan, username, email, password_awal'}
                  {accountTab === 'wali' && 'Kolom: nama_lengkap, jenis_kelamin, no_hp, username, email, nisn_anak (pisah koma), password_awal'}
                </p>
              </div>
              <a
                href={`/admin/akun/template?role=${accountTab}`}
                className="px-3.5 py-2 rounded-xl bg-white border border-blue-200 text-blue-700 hover:bg-blue-50 font-bold shrink-0 text-center transition"
              >
                Unduh Template (.xlsx)
              </a>
            </div>

            {/* Langkah 2: Unggah Berkas */}
            <div className="space-y-2">
              <p className="font-bold text-slate-800">Langkah 2 — Unggah Berkas (.xlsx, .xls, .csv)</p>
              <div
                onDragOver={(e) => { e.preventDefault(); setIsDraggingAccFile(true); }}
                onDragLeave={(e) => { e.preventDefault(); setIsDraggingAccFile(false); }}
                onDrop={(e) => {
                  e.preventDefault();
                  setIsDraggingAccFile(false);
                  if (e.dataTransfer.files?.[0]) handleSelectAccImportFile(e.dataTransfer.files[0]);
                }}
                className={`rounded-2xl border-2 border-dashed p-5 text-center transition ${
                  isDraggingAccFile ? 'border-blue-500 bg-blue-50/70' : 'border-slate-300 bg-slate-50/60 hover:border-blue-400'
                }`}
              >
                <label className="cursor-pointer block">
                  <input
                    type="file"
                    accept=".xlsx,.xls,.csv"
                    className="hidden"
                    onChange={(e) => handleSelectAccImportFile(e.target.files?.[0] || null)}
                  />
                  {importAccLoading ? (
                    <p className="font-bold text-blue-600">Memvalidasi isi berkas...</p>
                  ) : importAccFile ? (
                    <p className="font-bold text-emerald-700">{importAccFile.name} ({(importAccFile.size / 1024).toFixed(1)} KB) • Klik untuk ganti file</p>
                  ) : (
                    <>
                      <p className="font-bold text-slate-800">Seret &amp; lepas file di sini, atau klik untuk memilih</p>
                      <p className="text-[11px] text-slate-500 mt-1">Format didukung: .xlsx, .xls, .csv • Maks. 5 MB</p>
                    </>
                  )}
                </label>
              </div>
            </div>

            {/* Langkah 3: Ringkasan Validasi */}
            {importAccPreview && (
              <div className="space-y-3 pt-1">
                <p className="font-bold text-slate-800">Langkah 3 — Ringkasan Validasi</p>
                <div className="grid grid-cols-3 gap-2.5 text-center">
                  <div className="p-3 rounded-xl bg-slate-50 border border-slate-200">
                    <p className="text-[10px] font-bold text-slate-500 uppercase">Total Baris</p>
                    <p className="text-lg font-extrabold text-slate-900">{importAccPreview.total_rows}</p>
                  </div>
                  <div className="p-3 rounded-xl bg-emerald-50 border border-emerald-200">
                    <p className="text-[10px] font-bold text-emerald-700 uppercase">Siap Diimpor</p>
                    <p className="text-lg font-extrabold text-emerald-700">{importAccPreview.valid_count}</p>
                  </div>
                  <div className="p-3 rounded-xl bg-rose-50 border border-rose-200">
                    <p className="text-[10px] font-bold text-rose-700 uppercase">Gagal / Duplikat</p>
                    <p className="text-lg font-extrabold text-rose-700">{importAccPreview.invalid_count}</p>
                  </div>
                </div>

                {Array.isArray(importAccPreview.invalid_rows) && importAccPreview.invalid_rows.length > 0 && (
                  <div className="rounded-xl border border-rose-200 bg-rose-50/70 p-3 space-y-2">
                    <p className="text-[11px] font-extrabold text-rose-800">
                      Impor Ditolak (All-or-Nothing) — Perbaiki seluruh kesalahan berikut di file Excel:
                    </p>
                    <ul className="max-h-40 overflow-y-auto space-y-1 text-[11px] text-rose-700 list-disc pl-4 pr-1">
                      {(Array.isArray(importAccPreview.errors) && importAccPreview.errors.length > 0
                        ? importAccPreview.errors
                        : importAccPreview.invalid_rows.map((inv) => `Baris ${inv.line} (${inv.name || inv.username}): ${inv.reason}`)
                      ).map((err, i) => (
                        <li key={i}>{err}</li>
                      ))}
                    </ul>
                  </div>
                )}
              </div>
            )}

            <div className="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-100">
              <button type="button" disabled={importAccExecuting} onClick={() => setImportAccModalOpen(false)} className="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold cursor-pointer">
                Tutup
              </button>
              <button
                type="button"
                disabled={importAccExecuting || !importAccPreview || importAccPreview.valid_count === 0 || (importAccPreview.invalid_count || 0) > 0}
                onClick={handleExecuteAccountImport}
                className="px-5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold shadow-xs cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
              >
                {importAccExecuting ? 'Mengimpor...' : `Mulai Impor Akun${importAccPreview ? ` (${importAccPreview.valid_count})` : ''}`}
              </button>
            </div>
          </div>
        </div>
      )}

      {/* ================= MODAL: IMPOR DATA KELAS & JURUSAN MASSAL (3 LANGKAH) ================= */}
      {importClassModalOpen && (
        <div className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto">
          <div className="bg-white rounded-3xl max-w-2xl w-full p-6 shadow-2xl border border-slate-100 my-8 space-y-5 text-xs">
            <div className="flex items-center justify-between border-b border-slate-100 pb-3.5">
              <div>
                <p className="text-[10px] font-bold uppercase tracking-wider text-blue-600">Impor Massal • Rombel Sekolah</p>
                <h3 className="text-base font-extrabold text-slate-900">Impor Data Kelas &amp; Jurusan</h3>
              </div>
              <button type="button" onClick={() => !importClassExecuting && setImportClassModalOpen(false)} className="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center cursor-pointer">×</button>
            </div>

            {importClassError && (
              <div className="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 font-semibold whitespace-pre-line">{importClassError}</div>
            )}

            {/* Langkah 1: Unduh Template Resmi */}
            <div className="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
              <div>
                <p className="font-bold text-slate-800">Langkah 1 — Unduh Template Resmi</p>
                <p className="text-[11px] text-slate-500 mt-0.5 font-mono">
                  Kolom: nama_kelas, tingkat (X/XI/XII), jurusan (RPL/TJKT/TE/TP/TO/TM), kapasitas, wali_kelas
                </p>
              </div>
              <a
                href="/admin/kelas/template"
                className="px-3.5 py-2 rounded-xl bg-white border border-blue-200 text-blue-700 hover:bg-blue-50 font-bold shrink-0 text-center transition"
              >
                Unduh Template (.xlsx)
              </a>
            </div>

            {/* Langkah 2: Unggah Berkas */}
            <div className="space-y-2">
              <p className="font-bold text-slate-800">Langkah 2 — Unggah Berkas (.xlsx, .csv)</p>
              <div
                onDragOver={(e) => { e.preventDefault(); setIsDraggingClassFile(true); }}
                onDragLeave={(e) => { e.preventDefault(); setIsDraggingClassFile(false); }}
                onDrop={(e) => {
                  e.preventDefault();
                  setIsDraggingClassFile(false);
                  if (e.dataTransfer.files?.[0]) handleSelectClassImportFile(e.dataTransfer.files[0]);
                }}
                className={`rounded-2xl border-2 border-dashed p-5 text-center transition ${
                  isDraggingClassFile ? 'border-blue-500 bg-blue-50/70' : 'border-slate-300 bg-slate-50/60 hover:border-blue-400'
                }`}
              >
                <label className="cursor-pointer block">
                  <input
                    type="file"
                    accept=".xlsx,.xls,.csv"
                    className="hidden"
                    onChange={(e) => handleSelectClassImportFile(e.target.files?.[0] || null)}
                  />
                  {importClassLoading ? (
                    <p className="font-bold text-blue-600">Memvalidasi isi berkas...</p>
                  ) : importClassFile ? (
                    <p className="font-bold text-emerald-700">{importClassFile.name} ({(importClassFile.size / 1024).toFixed(1)} KB) • Klik untuk ganti file</p>
                  ) : (
                    <>
                      <p className="font-bold text-slate-800">Seret &amp; lepas file di sini, atau klik untuk memilih</p>
                      <p className="text-[11px] text-slate-500 mt-1">Format didukung: .xlsx, .csv • Maks. 5 MB</p>
                    </>
                  )}
                </label>
              </div>
            </div>

            {/* Langkah 3: Ringkasan Validasi */}
            {importClassPreview && (
              <div className="space-y-3 pt-1">
                <p className="font-bold text-slate-800">Langkah 3 — Ringkasan Validasi</p>
                <div className="grid grid-cols-3 gap-2.5 text-center">
                  <div className="p-3 rounded-xl bg-slate-50 border border-slate-200">
                    <p className="text-[10px] font-bold text-slate-500 uppercase">Total Baris</p>
                    <p className="text-lg font-extrabold text-slate-900">{importClassPreview.total_rows}</p>
                  </div>
                  <div className="p-3 rounded-xl bg-emerald-50 border border-emerald-200">
                    <p className="text-[10px] font-bold text-emerald-700 uppercase">Siap Diimpor</p>
                    <p className="text-lg font-extrabold text-emerald-700">{importClassPreview.valid_count}</p>
                  </div>
                  <div className="p-3 rounded-xl bg-rose-50 border border-rose-200">
                    <p className="text-[10px] font-bold text-rose-700 uppercase">Bermasalah</p>
                    <p className="text-lg font-extrabold text-rose-700">{importClassPreview.invalid_count}</p>
                  </div>
                </div>

                {Array.isArray(importClassPreview.valid_rows) && importClassPreview.valid_rows.length > 0 && (
                  <div className="rounded-xl border border-emerald-200 overflow-x-auto max-h-44">
                    <table className="w-full text-left text-[11px]">
                      <thead className="bg-emerald-50 text-emerald-800 font-bold">
                        <tr>
                          <th className="px-3 py-2">Baris</th>
                          <th className="px-3 py-2">Nama Kelas</th>
                          <th className="px-3 py-2">Tingkat</th>
                          <th className="px-3 py-2">Jurusan</th>
                          <th className="px-3 py-2">Wali Kelas</th>
                        </tr>
                      </thead>
                      <tbody className="divide-y divide-emerald-100">
                        {importClassPreview.valid_rows.map((r) => (
                          <tr key={r.line}>
                            <td className="px-3 py-1.5">{r.line}</td>
                            <td className="px-3 py-1.5 font-bold text-slate-800">{r.name}</td>
                            <td className="px-3 py-1.5">{r.tingkat}</td>
                            <td className="px-3 py-1.5">{r.jurusan}</td>
                            <td className="px-3 py-1.5">{r.wali_kelas}</td>
                          </tr>
                        ))}
                      </tbody>
                    </table>
                  </div>
                )}

                {Array.isArray(importClassPreview.invalid_rows) && importClassPreview.invalid_rows.length > 0 && (
                  <div className="rounded-xl border border-rose-200 bg-rose-50/70 p-3 space-y-2">
                    <p className="text-[11px] font-extrabold text-rose-800">
                      Impor Ditolak (All-or-Nothing) — Perbaiki seluruh kesalahan berikut di file Excel:
                    </p>
                    <ul className="max-h-40 overflow-y-auto space-y-1 text-[11px] text-rose-700 list-disc pl-4 pr-1">
                      {(Array.isArray(importClassPreview.errors) && importClassPreview.errors.length > 0
                        ? importClassPreview.errors
                        : importClassPreview.invalid_rows.map((r) => `Baris ${r.line} (${r.name}): ${r.reason}`)
                      ).map((err, i) => (
                        <li key={i}>{err}</li>
                      ))}
                    </ul>
                  </div>
                )}
              </div>
            )}

            <div className="flex justify-end gap-2 pt-2 border-t border-slate-100">
              <button type="button" onClick={() => setImportClassModalOpen(false)} disabled={importClassExecuting} className="px-4 py-2 rounded-xl border border-slate-200 font-bold text-slate-600 cursor-pointer">
                Batal
              </button>
              <button
                type="button"
                disabled={importClassExecuting || !importClassPreview || (importClassPreview.valid_count || 0) === 0 || (importClassPreview.invalid_count || 0) > 0}
                onClick={handleExecuteClassImport}
                className="px-5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 disabled:bg-slate-300 disabled:cursor-not-allowed text-white font-bold cursor-pointer transition"
              >
                {importClassExecuting ? 'Mengimpor...' : `Impor ${importClassPreview?.valid_count || 0} Kelas Sekarang`}
              </button>
            </div>
          </div>
        </div>
      )}

      {/* ================= MODAL: KELOLA KELAS (WALI, SISWA, JADWAL) ================= */}
      {activeClassObj && (
        <div className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto">
          <div className="bg-white rounded-3xl max-w-3xl w-full p-6 shadow-2xl border border-slate-100 my-8 space-y-5 text-xs">
            <div className="flex items-center justify-between border-b border-slate-100 pb-3.5">
              <div>
                <p className="text-[10px] font-bold uppercase tracking-wider text-blue-600">{activeClassObj.concentration_name} • {activeClassObj.academic_year}</p>
                <h3 className="text-lg font-extrabold text-slate-900">Kelola Kelas {activeClassObj.name}</h3>
              </div>
              <button type="button" onClick={() => setActiveClassId(null)} className="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center cursor-pointer">×</button>
            </div>

            <div className="inline-flex bg-slate-100 p-1 rounded-xl gap-1">
              {[
                { key: 'wali', label: 'Wali Kelas' },
                { key: 'siswa', label: `Daftar Siswa (${activeClassObj.student_count})` },
                { key: 'jadwal', label: `Jadwal Pelajaran (${activeClassObj.schedule_count})` },
              ].map((t) => (
                <button
                  key={t.key}
                  type="button"
                  onClick={() => setClassModalTab(t.key)}
                  className={`px-3.5 py-2 rounded-lg font-bold transition cursor-pointer ${
                    classModalTab === t.key ? 'bg-white text-blue-600 shadow-2xs' : 'text-slate-600 hover:text-slate-900'
                  }`}
                >
                  {t.label}
                </button>
              ))}
            </div>

            {classModalTab === 'wali' && (
              <div className="space-y-3 p-4 rounded-2xl bg-slate-50 border border-slate-200/80">
                <label className="font-bold text-slate-800 block">Tetapkan Wali Kelas untuk {activeClassObj.name}</label>
                <ModernSelect
                  value={activeClassObj.homeroom_teacher_id ? String(activeClassObj.homeroom_teacher_id) : ''}
                  onChange={(val) => handleSetHomeroom(activeClassObj.id, val)}
                  placeholder="-- Belum Ditetapkan --"
                  className="w-full"
                  options={[
                    { value: '', label: '-- Belum Ditetapkan --' },
                    ...clsData.teachers.map((t) => ({ value: String(t.id), label: `${t.name} (${t.username})` })),
                  ]}
                />
                <p className="text-[11px] text-slate-500">Perubahan wali kelas langsung tersimpan ke database.</p>
              </div>
            )}

            {classModalTab === 'siswa' && (
              <div className="space-y-3">
                <div className="flex items-center justify-between gap-2">
                  <p className="font-bold text-slate-800">Daftar Siswa Terdaftar</p>
                  <button type="button" onClick={() => { setSelectedStudentIdsForClass([]); setClassStudentSearch(''); setAddStudentToClassOpen(true); }} className="px-3 py-1.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold cursor-pointer">
                    + Tambah Siswa ke Kelas
                  </button>
                </div>
                <div className="max-h-60 overflow-y-auto border border-slate-200 rounded-2xl">
                  <table className="w-full text-left text-xs">
                    <thead className="bg-slate-50 border-b border-slate-200 text-[10px] uppercase text-slate-500 font-bold">
                      <tr>
                        <th className="px-4 py-2.5">Nama Lengkap</th>
                        <th className="px-3 py-2.5">NISN</th>
                        <th className="px-3 py-2.5">Username</th>
                        <th className="px-4 py-2.5 text-right">Aksi</th>
                      </tr>
                    </thead>
                    <tbody className="divide-y divide-slate-100">
                      {(activeClassObj.students || []).length === 0 ? (
                        <tr><td colSpan={4} className="px-4 py-6 text-center text-slate-400">Belum ada siswa di kelas ini.</td></tr>
                      ) : activeClassObj.students.map((st) => (
                        <tr key={st.id}>
                          <td className="px-4 py-2.5 font-bold text-slate-800">{st.name}</td>
                          <td className="px-3 py-2.5 font-mono text-slate-600">{st.nisn}</td>
                          <td className="px-3 py-2.5 font-mono text-slate-600">{st.username}</td>
                          <td className="px-4 py-2.5 text-right">
                            <button type="button" onClick={() => handleRemoveStudentFromClass(st.id)} className="px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold cursor-pointer">Keluarkan</button>
                          </td>
                        </tr>
                      ))}
                    </tbody>
                  </table>
                </div>
              </div>
            )}

            {classModalTab === 'jadwal' && (
              <div className="space-y-3">
                <div className="flex flex-wrap items-center justify-between gap-2">
                  <div>
                    <p className="font-bold text-slate-800">Jadwal Pelajaran Mingguan Kelas</p>
                    {activeClassObj.timetable_package_name && (
                      <p className="text-[11px] text-indigo-700 font-semibold">Paket aktif: {activeClassObj.timetable_package_name}</p>
                    )}
                  </div>
                  <div className="flex flex-wrap items-center gap-2">
                    <button
                      type="button"
                      onClick={() => {
                        setApplyPkgClassId(activeClassObj.id);
                        setSelectedApplyPkgId(activeClassObj.timetable_package_id ? String(activeClassObj.timetable_package_id) : (clsData.timetable_packages[0]?.id ? String(clsData.timetable_packages[0].id) : ''));
                      }}
                      className="px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold cursor-pointer"
                    >
                      Atur Jadwal
                    </button>
                  </div>
                </div>
                <div className="max-h-64 overflow-y-auto space-y-2">
                  {(activeClassObj.schedules || []).length === 0 ? (
                    <div className="p-6 text-center text-slate-400 border border-dashed border-slate-300 rounded-2xl">Belum ada jadwal tertaut pada kelas ini.</div>
                  ) : ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'].map((day) => {
                    const dayItems = (activeClassObj.schedules || []).filter((s) => s.day_of_week === day);
                    if (dayItems.length === 0) return null;
                    return (
                      <div key={day} className="p-3 rounded-xl bg-slate-50 border border-slate-200/80 space-y-1.5">
                        <p className="font-extrabold text-slate-800 text-[11px] uppercase tracking-wider">{day}</p>
                        {dayItems.map((it) => (
                          <div key={it.id} className="flex items-center justify-between gap-2 bg-white p-2.5 rounded-lg border border-slate-100">
                            <div>
                              <p className="font-bold text-slate-900">{it.subject_name}</p>
                              <p className="text-[11px] text-slate-500">{it.start_time} – {it.end_time} WIB • {it.teacher_name}</p>
                            </div>
                            <button type="button" onClick={() => handleDeleteSchedule(it.id)} className="px-2 py-1 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 font-bold text-[10px] cursor-pointer">Hapus</button>
                          </div>
                        ))}
                      </div>
                    );
                  })}
                </div>
              </div>
            )}

            <div className="flex justify-end pt-3 border-t border-slate-100">
              <button type="button" onClick={() => setActiveClassId(null)} className="px-5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold cursor-pointer">Tutup</button>
            </div>
          </div>
        </div>
      )}

      {/* ================= MODAL: TAMBAH KELAS BARU ================= */}
      {addClassModalOpen && (
        <div className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
          <div className="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 text-xs">
            <h3 className="text-base font-extrabold text-slate-900 mb-4">Tambah Kelas Baru</h3>
            <form onSubmit={handleCreateClass} className="space-y-3">
              <div className="grid grid-cols-2 gap-3">
                <div>
                  <label className="font-bold text-slate-700 block mb-1">Tingkat *</label>
                  <select required value={newClassForm.grade_level_id} onChange={(e) => setNewClassForm({ ...newClassForm, grade_level_id: e.target.value })} className="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white">
                    {clsData.grade_levels.map((g) => <option key={g.id} value={g.id}>{g.name}</option>)}
                  </select>
                </div>
                <div>
                  <label className="font-bold text-slate-700 block mb-1">Jurusan *</label>
                  <select required value={newClassForm.concentration_id} onChange={(e) => setNewClassForm({ ...newClassForm, concentration_id: e.target.value })} className="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white">
                    {clsData.concentrations.map((c) => <option key={c.id} value={c.id}>{c.code}</option>)}
                  </select>
                </div>
              </div>
              <div className="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div className="sm:col-span-2">
                  <label className="font-bold text-slate-700 block mb-1">Nama Kelas *</label>
                  <input type="text" required value={newClassForm.name} onChange={(e) => setNewClassForm({ ...newClassForm, name: e.target.value })} placeholder="Contoh: XI RPL 2" className="w-full px-3.5 py-2 rounded-xl border border-slate-200" />
                </div>
                <div>
                  <label className="font-bold text-slate-700 block mb-1">Kapasitas *</label>
                  <input type="number" min={1} max={60} required value={newClassForm.capacity} onChange={(e) => setNewClassForm({ ...newClassForm, capacity: e.target.value === '' ? '' : Number(e.target.value) })} placeholder="36" className="w-full px-3.5 py-2 rounded-xl border border-slate-200" />
                </div>
              </div>
              <div>
                <label className="font-bold text-slate-700 block mb-1">Wali Kelas (Opsional)</label>
                <select value={newClassForm.homeroom_teacher_id} onChange={(e) => setNewClassForm({ ...newClassForm, homeroom_teacher_id: e.target.value })} className="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white">
                  <option value="">-- Pilih Guru --</option>
                  {clsData.teachers.map((t) => <option key={t.id} value={t.id}>{t.name}</option>)}
                </select>
              </div>
              <div className="flex justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onClick={() => setAddClassModalOpen(false)} className="px-4 py-2 rounded-xl bg-slate-100 font-bold cursor-pointer">Batal</button>
                <button type="submit" className="px-5 py-2 rounded-xl bg-blue-600 text-white font-bold cursor-pointer">Simpan Kelas</button>
              </div>
            </form>
          </div>
        </div>
      )}

      {/* ================= MODAL: TAMBAH SISWA KE KELAS ================= */}
      {addStudentToClassOpen && activeClassObj && (() => {
        const sourceStudents = (clsData.all_students && clsData.all_students.length > 0)
          ? clsData.all_students
          : (accountsData.siswa || []).map((s) => ({
              id: s.id,
              name: s.name,
              nisn: s.nisn || '-',
              class_id: s.class_group_id || null,
              class_name: s.class_name || null,
            }));

        const q = classStudentSearch.trim().toLowerCase();
        const availableStudents = sourceStudents
          .filter((st) => String(st.class_id || '') !== String(activeClassObj.id))
          .filter((st) => {
            if (!q) return true;
            return [st.name, st.nisn, st.class_name].filter(Boolean).some((v) => String(v).toLowerCase().includes(q));
          });

        const allVisibleSelected = availableStudents.length > 0 && availableStudents.every((st) => selectedStudentIdsForClass.includes(st.id));

        return (
        <div className="fixed inset-0 z-[60] bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
          <div className="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 space-y-3 text-xs">
            <div className="flex items-start justify-between gap-2">
              <div>
                <h3 className="text-base font-extrabold text-slate-900">Tambah Siswa ke {activeClassObj.name}</h3>
                <p className="text-[11px] text-slate-500 mt-0.5">Centang satu atau beberapa siswa dari Manajemen Akun.</p>
              </div>
              <button
                type="button"
                onClick={() => setAddStudentToClassOpen(false)}
                className="w-7 h-7 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center cursor-pointer shrink-0"
              >
                &times;
              </button>
            </div>

            <div className="flex items-center gap-2">
              <input
                type="text"
                value={classStudentSearch}
                onChange={(e) => setClassStudentSearch(e.target.value)}
                placeholder="Cari nama, NISN, atau kelas..."
                className="flex-1 px-3 py-2 rounded-xl border border-slate-200 focus:border-blue-500 focus:outline-none"
              />
              {availableStudents.length > 0 && (
                <button
                  type="button"
                  onClick={() => {
                    if (allVisibleSelected) {
                      const visIds = new Set(availableStudents.map((s) => s.id));
                      setSelectedStudentIdsForClass((prev) => prev.filter((id) => !visIds.has(id)));
                    } else {
                      const merged = new Set([...selectedStudentIdsForClass, ...availableStudents.map((s) => s.id)]);
                      setSelectedStudentIdsForClass(Array.from(merged));
                    }
                  }}
                  className="px-3 py-2 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 font-bold text-[11px] shrink-0 cursor-pointer"
                >
                  {allVisibleSelected ? 'Batal Semua' : 'Pilih Semua'}
                </button>
              )}
            </div>

            <div className="smk-thin-scroll max-h-64 overflow-y-auto border border-slate-200 rounded-xl divide-y divide-slate-100">
              {availableStudents.length === 0 ? (
                <div className="px-4 py-8 text-center text-slate-400 space-y-1">
                  <p className="font-bold text-slate-600">Tidak ada siswa lain yang tersedia</p>
                  <p className="text-[11px]">
                    {q
                      ? `Tidak ada siswa yang cocok dengan "${classStudentSearch}".`
                      : `Semua akun siswa sudah terdaftar di ${activeClassObj.name}. Tambah akun siswa baru di menu Manajemen Akun.`}
                  </p>
                </div>
              ) : availableStudents.map((st) => {
                const checked = selectedStudentIdsForClass.includes(st.id);
                return (
                  <label
                    key={st.id}
                    className={`flex items-center gap-3 px-3.5 py-2.5 cursor-pointer transition ${
                      checked ? 'bg-blue-50/70' : 'hover:bg-slate-50'
                    }`}
                  >
                    <input
                      type="checkbox"
                      checked={checked}
                      onChange={() => setSelectedStudentIdsForClass((prev) => checked ? prev.filter((id) => id !== st.id) : [...prev, st.id])}
                      className="w-4 h-4 rounded border-slate-300 text-blue-600 accent-blue-600 shrink-0 cursor-pointer"
                    />
                    <div className="min-w-0 flex-1">
                      <p className="font-bold text-slate-800 truncate">{st.name}</p>
                      <p className="text-[10px] text-slate-500 font-mono">
                        {st.nisn || '-'} &bull;{' '}
                        <span className={st.class_name && st.class_name !== 'Belum ada kelas' ? 'text-blue-600 font-semibold font-sans' : 'text-slate-400 italic font-sans'}>
                          {st.class_name || 'Belum punya kelas'}
                        </span>
                      </p>
                    </div>
                  </label>
                );
              })}
            </div>

            <div className="flex justify-end gap-2 pt-2 border-t border-slate-100">
              <button type="button" onClick={() => setAddStudentToClassOpen(false)} className="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 font-bold cursor-pointer">Batal</button>
              <button type="button" disabled={selectedStudentIdsForClass.length === 0} onClick={handleAddStudentsToClass} className="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold cursor-pointer disabled:opacity-50">Tambahkan ({selectedStudentIdsForClass.length})</button>
            </div>
          </div>
        </div>
        );
      })()}

      {/* ================= MODAL: PILIH DARI JADWAL PELAJARAN ================= */}
      {pickScheduleModalOpen && activeClassObj && (
        <div className="fixed inset-0 z-[60] bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
          <div className="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-slate-100 space-y-3 text-xs">
            <h3 className="text-base font-extrabold text-slate-900">Pilih Jadwal untuk {activeClassObj.name}</h3>
            <div className="max-h-60 overflow-y-auto border border-slate-200 rounded-xl divide-y divide-slate-100">
              {clsData.schedules.filter((s) => s.class_id !== activeClassObj.id).map((sc) => {
                const checked = selectedScheduleIdsForClass.includes(sc.id);
                return (
                  <label key={sc.id} className="flex items-center gap-2.5 px-3 py-2.5 cursor-pointer hover:bg-slate-50">
                    <input type="checkbox" checked={checked} onChange={() => setSelectedScheduleIdsForClass((prev) => checked ? prev.filter((id) => id !== sc.id) : [...prev, sc.id])} />
                    <div>
                      <p className="font-bold text-slate-900">{sc.day_of_week} • {sc.start_time}–{sc.end_time} WIB — {sc.subject_name}</p>
                      <p className="text-[10px] text-slate-500">{sc.teacher_name} • {sc.class_name || 'Template'}</p>
                    </div>
                  </label>
                );
              })}
            </div>
            <div className="flex justify-end gap-2 pt-2 border-t border-slate-100">
              <button type="button" onClick={() => setPickScheduleModalOpen(false)} className="px-4 py-2 rounded-xl bg-slate-100 font-bold cursor-pointer">Batal</button>
              <button type="button" disabled={selectedScheduleIdsForClass.length === 0} onClick={handleAttachSchedulesToClass} className="px-4 py-2 rounded-xl bg-emerald-600 text-white font-bold cursor-pointer disabled:opacity-50">Tambahkan ({selectedScheduleIdsForClass.length})</button>
            </div>
          </div>
        </div>
      )}

      {/* ================= MODAL: BUAT JADWAL PELAJARAN ================= */}
      {addScheduleModalOpen && (
        <div className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
          <div className="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 text-xs">
            <h3 className="text-base font-extrabold text-slate-900 mb-4">Buat Jadwal Pelajaran</h3>
            <form onSubmit={handleCreateSchedule} className="space-y-3">
              <div>
                <label className="font-bold text-slate-700 block mb-1">Hari *</label>
                <select value={newScheduleForm.day_of_week} onChange={(e) => setNewScheduleForm({ ...newScheduleForm, day_of_week: e.target.value })} className="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white">
                  {['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'].map((d) => <option key={d} value={d}>{d}</option>)}
                </select>
              </div>
              <div className="grid grid-cols-2 gap-3">
                <div>
                  <label className="font-bold text-slate-700 block mb-1">Jam Mulai *</label>
                  <input type="time" required value={newScheduleForm.start_time} onChange={(e) => setNewScheduleForm({ ...newScheduleForm, start_time: e.target.value })} className="w-full px-3 py-2 rounded-xl border border-slate-200" />
                </div>
                <div>
                  <label className="font-bold text-slate-700 block mb-1">Jam Selesai *</label>
                  <input type="time" required value={newScheduleForm.end_time} onChange={(e) => setNewScheduleForm({ ...newScheduleForm, end_time: e.target.value })} className="w-full px-3 py-2 rounded-xl border border-slate-200" />
                </div>
              </div>
              <div>
                <label className="font-bold text-slate-700 block mb-1">Mata Pelajaran *</label>
                <select required value={newScheduleForm.subject_id} onChange={(e) => setNewScheduleForm({ ...newScheduleForm, subject_id: e.target.value })} className="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white">
                  {clsData.subjects.map((sb) => <option key={sb.id} value={sb.id}>{sb.name}</option>)}
                </select>
              </div>
              <div>
                <label className="font-bold text-slate-700 block mb-1">Guru Pengampu</label>
                <select value={newScheduleForm.teacher_id} onChange={(e) => setNewScheduleForm({ ...newScheduleForm, teacher_id: e.target.value })} className="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white">
                  <option value="">-- Belum Diatur --</option>
                  {clsData.teachers.map((t) => <option key={t.id} value={t.id}>{t.name}</option>)}
                </select>
              </div>
              <div>
                <label className="font-bold text-slate-700 block mb-1">Kelas (Opsional — kosongkan untuk Template)</label>
                <select value={newScheduleForm.class_id} onChange={(e) => setNewScheduleForm({ ...newScheduleForm, class_id: e.target.value })} className="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white">
                  <option value="">Simpan sebagai Template</option>
                  {clsData.classes.map((c) => <option key={c.id} value={c.id}>{c.name}</option>)}
                </select>
              </div>
              <div className="flex justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onClick={() => setAddScheduleModalOpen(false)} className="px-4 py-2 rounded-xl bg-slate-100 font-bold cursor-pointer">Batal</button>
                <button type="submit" className="px-5 py-2 rounded-xl bg-blue-600 text-white font-bold cursor-pointer">Simpan Jadwal</button>
              </div>
            </form>
          </div>
        </div>
      )}

      {/* ================= MODAL: EDITOR MATRIKS JADWAL MINGGUAN LANGSUNG (ALL-DAYS GRID) ================= */}
      {pkgBuilderOpen && (() => {
        const editorCols = sortColumnsChrono(pkgBuilderForm.columns || []);
        const editorPeriods = getPeriodColumns(editorCols);
        return (
          <div data-lenis-prevent="true" className={`fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center overflow-y-auto transition-all ${pkgBuilderFullscreen ? 'p-0' : 'p-2 sm:p-4'}`}>
            <div className={`bg-white flex flex-col overflow-hidden shadow-2xl text-xs transition-all duration-200 ${pkgBuilderFullscreen ? 'w-screen h-screen max-w-none max-h-none rounded-none border-0' : 'rounded-3xl w-full max-w-[97vw] xl:max-w-[1440px] max-h-[94vh] border border-slate-100 my-auto'}`}>
              {/* Sticky Header */}
              <div className="px-6 py-4 border-b border-slate-100 flex items-center justify-between shrink-0 bg-gradient-to-r from-slate-50 to-blue-50/50">
                <div>
                  <p className="text-[10px] font-bold uppercase tracking-wider text-blue-600">Editor Matriks Jadwal Mingguan Langsung</p>
                  <h3 className="text-lg font-extrabold text-slate-900">
                    {pkgBuilderEditingId ? `Edit Paket: ${pkgBuilderForm.name || 'Jadwal Kelas'}` : 'Tambah Jadwal Kelas'}
                  </h3>
                </div>
                <div className="flex items-center gap-2">
                  <button
                    type="button"
                    onClick={() => setPkgBuilderFullscreen((prev) => !prev)}
                    title={pkgBuilderFullscreen ? 'Perkecil tampilan' : 'Perbesar layar penuh'}
                    className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white border border-slate-200 hover:bg-blue-50 hover:border-blue-300 hover:text-blue-700 text-slate-700 font-bold text-[11px] transition cursor-pointer"
                  >
                    {pkgBuilderFullscreen ? (
                      <>
                        <svg className="w-3.5 h-3.5" fill="none" stroke="currentColor" strokeWidth="2.2" viewBox="0 0 24 24">
                          <path strokeLinecap="round" strokeLinejoin="round" d="M9 9V4H4m11 5V4h5M9 15v5H4m11-5v5h5" />
                        </svg>
                        <span>Perkecil</span>
                      </>
                    ) : (
                      <>
                        <svg className="w-3.5 h-3.5" fill="none" stroke="currentColor" strokeWidth="2.2" viewBox="0 0 24 24">
                          <path strokeLinecap="round" strokeLinejoin="round" d="M4 9V4h5m11 5V4h-5M4 15v5h5m11-5v5h-5" />
                        </svg>
                        <span>Layar Penuh</span>
                      </>
                    )}
                  </button>
                  <button type="button" onClick={() => { setPkgBuilderFullscreen(false); setPkgBuilderOpen(false); }} className="w-8 h-8 rounded-full bg-white border border-slate-200 hover:bg-slate-100 text-slate-600 flex items-center justify-center text-base cursor-pointer">×</button>
                </div>
              </div>

              <form onSubmit={handleSaveTimetablePackage} className="flex flex-col flex-1 min-h-0">
                <div data-lenis-prevent="true" className="smk-thin-scroll flex-1 overflow-y-auto overscroll-contain p-5 space-y-4">
                  {pkgBuilderError && (
                    <div className="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 font-semibold">
                      {pkgBuilderError}
                    </div>
                  )}

                  {/* Identitas Paket & Catatan */}
                  <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3 p-4 rounded-2xl bg-slate-50 border border-slate-200/80">
                    <div>
                      <label className="font-bold text-slate-700 block mb-1">Nama / Label Paket Jadwal Kelas *</label>
                      <input
                        type="text"
                        required
                        value={pkgBuilderForm.name}
                        onChange={(e) => setPkgBuilderForm((prev) => ({ ...prev, name: e.target.value }))}
                        placeholder="Contoh: Jadwal XII RPL 1 - Gasal"
                        className="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white text-slate-800 font-semibold"
                      />
                    </div>
                    <div>
                      <label className="font-bold text-slate-700 block mb-1">Semester &amp; Tahun Ajaran</label>
                      <input
                        type="text"
                        value={pkgBuilderForm.semester_label}
                        onChange={(e) => setPkgBuilderForm((prev) => ({ ...prev, semester_label: e.target.value }))}
                        className="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white text-slate-800"
                      />
                    </div>
                    <div>
                      <label className="font-bold text-slate-700 block mb-1">Tanggal Mulai Berlaku</label>
                      <input
                        type="date"
                        value={pkgBuilderForm.effective_date}
                        onChange={(e) => setPkgBuilderForm((prev) => ({ ...prev, effective_date: e.target.value }))}
                        className="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white text-slate-800"
                      />
                    </div>
                    <div>
                      <label className="font-bold text-slate-700 block mb-1">Catatan Kaki Jadwal (Opsional)</label>
                      <input
                        type="text"
                        value={pkgBuilderForm.notes}
                        onChange={(e) => setPkgBuilderForm((prev) => ({ ...prev, notes: e.target.value }))}
                        placeholder="Catatan tambahan..."
                        className="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white text-slate-700"
                      />
                    </div>
                  </div>

                  {/* Toolbar Kustomisasi Kolom Jam & Istirahat + Impor/Ekspor/Template */}
                  <div className="flex flex-wrap items-center justify-between gap-2">
                    <div className="flex flex-wrap items-center gap-2">
                      <button
                        type="button"
                        onClick={openAddPeriodModal}
                        className="px-3.5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold shadow-xs cursor-pointer"
                      >
                        + Tambah Jam Pelajaran
                      </button>
                      <button
                        type="button"
                        onClick={openAddBreakModal}
                        className="px-3.5 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold shadow-xs cursor-pointer"
                      >
                        + Tambah Jam Istirahat
                      </button>
                    </div>
                    <div className="flex flex-wrap items-center gap-2">
                      <a
                        href="/admin/jadwal/template"
                        className="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-200 font-bold transition inline-flex items-center gap-1.5"
                      >
                        <svg className="w-3.5 h-3.5" fill="none" stroke="currentColor" strokeWidth="2.2" viewBox="0 0 24 24">
                          <path strokeLinecap="round" strokeLinejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3" />
                        </svg>
                        <span>Unduh Template</span>
                      </a>
                      <button
                        type="button"
                        onClick={handleOpenSchedImport}
                        className="bg-white hover:bg-blue-50 text-slate-700 hover:text-blue-700 border border-slate-200 hover:border-blue-200 rounded-xl px-3.5 py-2 text-xs font-bold transition inline-flex items-center gap-1.5 cursor-pointer shadow-2xs"
                      >
                        <svg className="w-3.5 h-3.5" fill="none" stroke="currentColor" strokeWidth="2.2" viewBox="0 0 24 24">
                          <path strokeLinecap="round" strokeLinejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                        </svg>
                        <span>Impor Jadwal</span>
                      </button>
                      <button
                        type="button"
                        onClick={handleExportCurrentEditorCsv}
                        className="bg-white hover:bg-blue-50 text-slate-700 hover:text-blue-700 border border-slate-200 hover:border-blue-200 rounded-xl px-3.5 py-2 text-xs font-bold transition inline-flex items-center gap-1.5 cursor-pointer shadow-2xs"
                      >
                        <svg className="w-3.5 h-3.5" fill="none" stroke="currentColor" strokeWidth="2.2" viewBox="0 0 24 24">
                          <path strokeLinecap="round" strokeLinejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        <span>Ekspor Jadwal</span>
                      </button>
                    </div>
                  </div>
                  <p className="text-[11px] text-slate-500 -mt-2">
                    {editorPeriods.length} kolom jam pelajaran • {editorCols.length - editorPeriods.length} kolom istirahat • Klik header kolom untuk edit/hapus jam
                  </p>

                  {/* Tabel Matriks Senin–Jumat Langsung */}
                  <div
                    data-lenis-prevent="true"
                    onWheel={(e) => {
                      const el = e.currentTarget;
                      if (el.scrollWidth > el.clientWidth && Math.abs(e.deltaY) > Math.abs(e.deltaX)) {
                        const atStart = el.scrollLeft <= 0 && e.deltaY < 0;
                        const atEnd = el.scrollLeft + el.clientWidth >= el.scrollWidth - 1 && e.deltaY > 0;
                        if (!atStart && !atEnd) {
                          e.preventDefault();
                          e.stopPropagation();
                          el.scrollLeft += e.deltaY;
                        }
                      }
                    }}
                    className="smk-thin-scroll border border-slate-200 rounded-2xl overflow-x-auto overflow-y-hidden overscroll-x-contain pb-1"
                  >
                    <table className={`w-full border-collapse text-[10px] ${pkgBuilderFullscreen ? 'table-fixed' : 'min-w-[920px]'}`}>
                      <thead>
                        <tr className="bg-blue-600 text-white">
                          <th className={`border border-blue-500 font-extrabold uppercase tracking-wider sticky left-0 z-10 bg-blue-600 ${pkgBuilderFullscreen ? 'w-[58px] px-1 py-2 text-[9px]' : 'w-[84px] px-3 py-2.5'}`}>
                            HARI
                          </th>
                          {editorCols.map((col) => (
                            <th
                              key={col.id}
                              className={`border text-center align-top ${
                                col.type === 'break'
                                  ? `bg-amber-600 border-amber-500 ${pkgBuilderFullscreen ? 'w-[34px] px-0.5 py-1' : 'min-w-[54px] px-1.5 py-1.5'}`
                                  : `border-blue-500 ${pkgBuilderFullscreen ? 'px-0.5 py-1' : 'min-w-[92px] px-1.5 py-1.5'}`
                              }`}
                            >
                              {col.type === 'break' && pkgBuilderFullscreen ? (
                                <div className="flex flex-col items-center gap-0.5">
                                  <span className="font-extrabold text-[8px] leading-none">IST</span>
                                  <div className="flex items-center gap-0.5">
                                    <button type="button" onClick={() => openEditColumnModal(col)} title={`Edit ${col.label}`} className="px-0.5 rounded bg-white/15 hover:bg-white/30 text-[8px] leading-tight cursor-pointer">✎</button>
                                    <button type="button" onClick={() => handleDeleteColumn(col)} title={`Hapus ${col.label}`} className="px-0.5 rounded bg-rose-500/80 hover:bg-rose-600 text-[8px] leading-tight cursor-pointer">×</button>
                                  </div>
                                </div>
                              ) : (
                                <>
                                  <div className="flex items-center justify-center gap-0.5 mb-0.5">
                                    <span className={`font-extrabold truncate ${pkgBuilderFullscreen ? 'text-[9px]' : 'max-w-[80px]'}`}>
                                      {col.type === 'break' ? col.label.split(' ')[0] : `Jam ${col.label}`}
                                    </span>
                                    <button
                                      type="button"
                                      onClick={() => openEditColumnModal(col)}
                                      title="Edit waktu kolom"
                                      className="px-0.5 rounded bg-white/15 hover:bg-white/30 text-[8px] leading-tight cursor-pointer"
                                    >
                                      ✎
                                    </button>
                                    <button
                                      type="button"
                                      onClick={() => handleDeleteColumn(col)}
                                      title="Hapus kolom"
                                      className="px-0.5 rounded bg-rose-500/70 hover:bg-rose-600 text-[8px] leading-tight cursor-pointer"
                                    >
                                      ×
                                    </button>
                                  </div>
                                  <div className={`font-mono ${pkgBuilderFullscreen ? 'text-[8px] tracking-tighter' : 'text-[9px]'} ${col.type === 'break' ? 'text-amber-100' : 'text-blue-100'}`}>
                                    {col.start}–{col.end}
                                  </div>
                                </>
                              )}
                            </th>
                          ))}
                        </tr>
                      </thead>
                      <tbody>
                        {TIMETABLE_DAYS.map((day, dayIdx) => {
                          const daySlots = (pkgBuilderForm.slots || []).filter((s) => s.day_of_week === day);
                          return (
                            <tr key={day}>
                              <td className={`border border-slate-300 bg-slate-100 font-extrabold text-slate-800 text-center uppercase sticky left-0 z-10 ${pkgBuilderFullscreen ? 'px-1 py-2 text-[9px]' : 'px-2.5 py-2'}`}>
                                {day}
                              </td>
                              {renderDynamicMatrixRowCells(editorCols, day, dayIdx, daySlots, true, pkgBuilderFullscreen)}
                            </tr>
                          );
                        })}
                      </tbody>
                    </table>
                  </div>
                </div>

                {/* Sticky Footer */}
                <div className="px-6 py-4 border-t border-slate-100 bg-slate-50 flex flex-wrap justify-between items-center gap-3 shrink-0">
                  <p className="text-[11px] text-slate-500">
                    Total: <b>{(pkgBuilderForm.slots || []).length}</b> sesi terisi • Tersimpan sebagai Master Paket Jadwal (belum terpasang otomatis ke kelas mana pun).
                  </p>
                  <div className="flex items-center gap-2">
                    <button type="button" onClick={() => { setPkgBuilderFullscreen(false); setPkgBuilderOpen(false); }} className="px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-slate-700 font-bold cursor-pointer">
                      Batal
                    </button>
                    <button type="submit" disabled={pkgSaving} className="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold shadow-xs cursor-pointer disabled:opacity-60">
                      {pkgSaving ? 'Menyimpan...' : 'Simpan & Generate Jadwal'}
                    </button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        );
      })()}

      {/* ================= MODAL: TAMBAH / EDIT KOLOM JAM PELAJARAN ATAU ISTIRAHAT ================= */}
      {colModal && (
        <div className="fixed inset-0 z-[70] bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
          <div className="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 text-xs">
            <h3 className="text-base font-extrabold text-slate-900 mb-1">
              {colModal.mode === 'add'
                ? (colModal.type === 'break' ? 'Tambah Jam Istirahat' : 'Tambah Jam Pelajaran')
                : (colModal.type === 'break' ? 'Edit Jam Istirahat' : 'Edit Jam Pelajaran')}
            </h3>
            <p className="text-[11px] text-slate-500 mb-4">Urutan kolom header otomatis diurutkan berdasarkan jam mulai dari kiri ke kanan.</p>
            <form onSubmit={handleSaveColModal} className="space-y-3">
              <div>
                <label className="font-bold text-slate-700 block mb-1">
                  {colModal.type === 'break' ? 'Nama Istirahat *' : 'Nomor / Label Jam *'}
                </label>
                <input
                  type="text"
                  required
                  value={colModal.label}
                  onChange={(e) => setColModal((prev) => ({ ...prev, label: e.target.value }))}
                  placeholder={colModal.type === 'break' ? 'Contoh: ISTIRAHAT 2 (MBG & SHOLAT DHUHUR)' : 'Contoh: 14'}
                  className="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white font-semibold"
                />
              </div>

              {colModal.type === 'break' && colModal.mode === 'add' && (
                <div>
                  <label className="font-bold text-slate-700 block mb-1">Posisi Setelah Kolom Jam (Opsional)</label>
                  <select
                    value={colModal.afterPeriodId || ''}
                    onChange={(e) => {
                      const p = getPeriodColumns(pkgBuilderForm.columns).find((x) => x.id === e.target.value);
                      if (p) {
                        const [h, m] = String(p.end).split(':').map(Number);
                        const tot = (h * 60 + m + 20) % (24 * 60);
                        setColModal((prev) => ({
                          ...prev,
                          afterPeriodId: p.id,
                          start: p.end,
                          end: `${String(Math.floor(tot / 60)).padStart(2, '0')}:${String(tot % 60).padStart(2, '0')}`,
                        }));
                      } else {
                        setColModal((prev) => ({ ...prev, afterPeriodId: '' }));
                      }
                    }}
                    className="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white"
                  >
                    <option value="">-- Atur Jam Mulai Manual --</option>
                    {getPeriodColumns(pkgBuilderForm.columns).map((p) => (
                      <option key={p.id} value={p.id}>Setelah Jam {p.label} (selesai {p.end})</option>
                    ))}
                  </select>
                </div>
              )}

              <div className="grid grid-cols-2 gap-3">
                <div>
                  <label className="font-bold text-slate-700 block mb-1">Jam Mulai *</label>
                  <input
                    type="time"
                    required
                    value={colModal.start}
                    onChange={(e) => setColModal((prev) => ({ ...prev, start: e.target.value }))}
                    className="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white font-mono"
                  />
                </div>
                <div>
                  <label className="font-bold text-slate-700 block mb-1">Jam Selesai *</label>
                  <input
                    type="time"
                    required
                    value={colModal.end}
                    onChange={(e) => setColModal((prev) => ({ ...prev, end: e.target.value }))}
                    className="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white font-mono"
                  />
                </div>
              </div>

              <div className="flex justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onClick={() => setColModal(null)} className="px-4 py-2 rounded-xl bg-slate-100 font-bold cursor-pointer">Batal</button>
                <button type="submit" className={`px-5 py-2 rounded-xl text-white font-bold cursor-pointer ${colModal.type === 'break' ? 'bg-amber-600 hover:bg-amber-700' : 'bg-blue-600 hover:bg-blue-700'}`}>
                  Simpan Kolom
                </button>
              </div>
            </form>
          </div>
        </div>
      )}

      {/* ================= MODAL: ISI / EDIT SEL MATA PELAJARAN DI MATRIKS ================= */}
      {cellModal && (() => {
        const periods = getPeriodColumns(pkgBuilderForm.columns);
        const startCol = periods[Number(cellModal.start_period) - 1];
        const endCol = periods[Number(cellModal.end_period) - 1];
        return (
          <div data-lenis-prevent="true" className="fixed inset-0 z-[70] bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
            <div className="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 text-xs">
              <h3 className="text-base font-extrabold text-slate-900">
                {cellModal.mode === 'add' ? 'Tambah Sesi Pelajaran' : 'Edit Sesi Pelajaran'}
              </h3>
              <p className="text-[11px] text-slate-500 mb-4">
                Hari <b>{cellModal.day_of_week}</b> • {startCol ? `${startCol.start}` : ''}–{endCol ? `${endCol.end}` : ''} WIB
              </p>
              <form onSubmit={handleSaveCellModal} className="space-y-3">
                <div className="grid grid-cols-2 gap-3">
                  <div>
                    <label className="font-bold text-slate-700 block mb-1">Dari Kolom Jam</label>
                    <select
                      value={cellModal.start_period}
                      onChange={(e) => {
                        const sp = Number(e.target.value);
                        setCellModal((prev) => ({
                          ...prev,
                          start_period: sp,
                          end_period: Number(prev.end_period) < sp ? sp : Number(prev.end_period),
                        }));
                      }}
                      className="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white font-semibold"
                    >
                      {periods.map((p, idx) => (
                        <option key={p.id} value={idx + 1}>Jam {p.label} ({p.start})</option>
                      ))}
                    </select>
                  </div>
                  <div>
                    <label className="font-bold text-slate-700 block mb-1">Sampai Kolom Jam</label>
                    <select
                      value={cellModal.end_period}
                      onChange={(e) => setCellModal((prev) => ({ ...prev, end_period: Number(e.target.value) }))}
                      className="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white font-semibold"
                    >
                      {periods.map((p, idx) => (
                        idx + 1 >= Number(cellModal.start_period) ? (
                          <option key={p.id} value={idx + 1}>Jam {p.label} ({p.end})</option>
                        ) : null
                      ))}
                    </select>
                  </div>
                </div>

                {/* Custom Dropdown: Mata Pelajaran / Kegiatan */}
                {(() => {
                  const sk = String(cellModal.subject_key || '');
                  const selectedLabel = sk === 'custom:__free__'
                    ? (cellModal.custom_text?.trim() || 'Lainnya (Ketik Sendiri)...')
                    : sk.startsWith('subj:')
                      ? (clsData.subjects.find((sb) => `subj:${sb.id}` === sk)?.name || 'Pilih Mata Pelajaran')
                      : (sk.replace(/^custom:/, '') || 'Pilih Kegiatan');
                  const selectOption = (key) => {
                    setCellShowAllTeachers(false);
                    setCellModal((prev) => {
                      let nextTeacherId = prev.teacher_id;
                      if (key.startsWith('subj:')) {
                        const subjObj = (clsData.subjects || []).find((sb) => `subj:${sb.id}` === key);
                        const linkedTeachers = Array.isArray(subjObj?.teachers) ? subjObj.teachers : [];
                        const stillValid = linkedTeachers.some((t) => String(t.id) === String(prev.teacher_id));
                        if (!stillValid) {
                          nextTeacherId = linkedTeachers.length === 1 ? String(linkedTeachers[0].id) : '';
                        }
                      }
                      return {
                        ...prev,
                        subject_key: key,
                        teacher_id: nextTeacherId,
                      };
                    });
                    setCellSubjDropdownOpen(false);
                    if (key === 'custom:__free__') {
                      setTimeout(() => cellCustomInputRef.current?.focus(), 40);
                    }
                  };
                  return (
                    <div className="relative" ref={cellSubjDropdownRef}>
                      <label className="font-bold text-slate-700 block mb-1">Mata Pelajaran / Kegiatan *</label>
                      <button
                        type="button"
                        onClick={() => setCellSubjDropdownOpen((o) => !o)}
                        className={`w-full px-3.5 py-2.5 rounded-2xl bg-white border flex items-center justify-between gap-2 text-left transition-all cursor-pointer ${
                          cellSubjDropdownOpen
                            ? 'border-blue-500 ring-4 ring-blue-500/10'
                            : 'border-slate-200 hover:border-blue-400 shadow-2xs'
                        }`}
                      >
                        <span className={`font-semibold truncate ${sk === 'custom:__free__' && !cellModal.custom_text?.trim() ? 'text-blue-600' : 'text-slate-800'}`}>
                          {selectedLabel}
                        </span>
                        <svg
                          className={`w-4 h-4 text-slate-400 shrink-0 transition-transform duration-200 ${cellSubjDropdownOpen ? 'rotate-180 text-blue-600' : ''}`}
                          fill="none"
                          stroke="currentColor"
                          strokeWidth="2.2"
                          viewBox="0 0 24 24"
                        >
                          <path strokeLinecap="round" strokeLinejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                      </button>

                      {cellSubjDropdownOpen && (
                        <div
                          data-lenis-prevent="true"
                          onWheel={(e) => e.stopPropagation()}
                          className="smk-thin-scroll absolute left-0 right-0 mt-2 z-50 bg-white/95 backdrop-blur-md rounded-2xl border border-slate-200/90 shadow-xl shadow-slate-900/10 p-2 pr-1.5 max-h-60 overflow-y-auto overscroll-contain space-y-2"
                        >
                          <div>
                            <p className="px-2.5 py-1 text-[10px] font-extrabold uppercase tracking-wider text-blue-600">Mata Pelajaran</p>
                            <div className="space-y-0.5">
                              {clsData.subjects.length === 0 ? (
                                <p className="px-3 py-1.5 text-[11px] text-slate-400">Belum ada mata pelajaran.</p>
                              ) : clsData.subjects.map((sb) => {
                                const key = `subj:${sb.id}`;
                                const active = sk === key;
                                return (
                                  <button
                                    key={key}
                                    type="button"
                                    onClick={() => selectOption(key)}
                                    className={`w-full px-3 py-2 rounded-xl flex items-center justify-between gap-2 text-left text-xs transition cursor-pointer ${
                                      active ? 'bg-blue-50 text-blue-700 font-bold' : 'text-slate-700 hover:bg-slate-50 font-medium'
                                    }`}
                                  >
                                    <span className="truncate">{sb.name}</span>
                                    {active && (
                                      <svg className="w-3.5 h-3.5 text-blue-600 shrink-0" fill="none" stroke="currentColor" strokeWidth="2.8" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" d="M5 13l4 4L19 7" />
                                      </svg>
                                    )}
                                  </button>
                                );
                              })}
                            </div>
                          </div>

                          <div className="border-t border-slate-100 pt-2">
                            <p className="px-2.5 py-1 text-[10px] font-extrabold uppercase tracking-wider text-emerald-600">Kegiatan Rutin Sekolah</p>
                            <div className="grid grid-cols-2 gap-1">
                              {ROUTINE_ACTIVITIES.map((act) => {
                                const key = `custom:${act}`;
                                const active = sk === key;
                                return (
                                  <button
                                    key={key}
                                    type="button"
                                    onClick={() => selectOption(key)}
                                    className={`px-3 py-2 rounded-xl flex items-center justify-between gap-1 text-left text-xs transition cursor-pointer ${
                                      active ? 'bg-emerald-50 text-emerald-700 font-bold' : 'text-slate-700 hover:bg-slate-50 font-medium'
                                    }`}
                                  >
                                    <span className="truncate">{act}</span>
                                    {active && (
                                      <svg className="w-3 h-3 text-emerald-600 shrink-0" fill="none" stroke="currentColor" strokeWidth="2.8" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" d="M5 13l4 4L19 7" />
                                      </svg>
                                    )}
                                  </button>
                                );
                              })}
                            </div>
                          </div>

                          <div className="border-t border-slate-100 pt-2">
                            <button
                              type="button"
                              onClick={() => selectOption('custom:__free__')}
                              className={`w-full px-3 py-2.5 rounded-xl flex items-center justify-between gap-2 text-left text-xs font-bold transition cursor-pointer ${
                                sk === 'custom:__free__'
                                  ? 'bg-blue-600 text-white shadow-xs'
                                  : 'bg-slate-50 hover:bg-blue-50 text-blue-700 border border-dashed border-blue-200'
                              }`}
                            >
                              <span>✎ Lainnya (Ketik Sendiri)...</span>
                              {sk === 'custom:__free__' && (
                                <svg className="w-3.5 h-3.5 text-white shrink-0" fill="none" stroke="currentColor" strokeWidth="2.8" viewBox="0 0 24 24">
                                  <path strokeLinecap="round" strokeLinejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                              )}
                            </button>
                          </div>
                        </div>
                      )}
                    </div>
                  );
                })()}

                {cellModal.subject_key === 'custom:__free__' && (
                  <div className="p-3 rounded-2xl bg-blue-50/60 border border-blue-200/80 space-y-1.5">
                    <label className="font-bold text-blue-800 block text-[11px]">Ketik Nama Kegiatan / Mata Pelajaran *</label>
                    <input
                      ref={cellCustomInputRef}
                      type="text"
                      required
                      autoFocus
                      value={cellModal.custom_text || ''}
                      onChange={(e) => setCellModal((prev) => ({ ...prev, custom_text: e.target.value }))}
                      placeholder="Contoh: Bimbingan Konseling, Bahasa Jawa..."
                      className="w-full px-3.5 py-2.5 rounded-xl border border-blue-300 bg-white text-slate-800 font-semibold focus:outline-none focus:ring-4 focus:ring-blue-500/15"
                    />
                  </div>
                )}

                {(() => {
                  const sk = String(cellModal.subject_key || '');
                  const isSubjSelected = sk.startsWith('subj:');
                  const selectedSubjObj = isSubjSelected
                    ? (clsData.subjects || []).find((sb) => `subj:${sb.id}` === sk) || null
                    : null;
                  const linkedTeachers = Array.isArray(selectedSubjObj?.teachers) ? selectedSubjObj.teachers : [];
                  const useFiltered = isSubjSelected && !cellShowAllTeachers && linkedTeachers.length > 0;
                  const teacherOptions = isSubjSelected && !cellShowAllTeachers
                    ? linkedTeachers
                    : (clsData.teachers || []);

                  return (
                    <div className="space-y-2">
                      <div className="grid grid-cols-3 gap-2">
                        <div className="col-span-2">
                          <label className="font-bold text-slate-700 block mb-1">
                            Guru Pengampu {useFiltered && <span className="text-[10px] font-semibold text-blue-600">({linkedTeachers.length} pengampu mapel)</span>}
                          </label>
                          <select
                            value={cellModal.teacher_id}
                            onChange={(e) => setCellModal((prev) => ({ ...prev, teacher_id: e.target.value }))}
                            className="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white"
                          >
                            <option value="">-- Tanpa Guru / Rutin --</option>
                            {teacherOptions.map((t) => (
                              <option key={t.id} value={t.id}>{t.name}</option>
                            ))}
                          </select>
                        </div>
                        <div>
                          <label className="font-bold text-slate-700 block mb-1">Kode Guru</label>
                          <input
                            type="text"
                            maxLength={10}
                            value={cellModal.teacher_code || ''}
                            onChange={(e) => setCellModal((prev) => ({ ...prev, teacher_code: e.target.value.toUpperCase() }))}
                            placeholder="GR1"
                            className="w-full px-2.5 py-2 rounded-xl border border-slate-200 font-mono text-center"
                          />
                        </div>
                      </div>

                      {isSubjSelected && linkedTeachers.length === 0 && !cellShowAllTeachers && (
                        <div className="p-2.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-[10px] flex flex-wrap items-center justify-between gap-2">
                          <span>Belum ada guru yang ditautkan ke mapel ini di menu <b>Mata Pelajaran</b>.</span>
                          <div className="flex items-center gap-2 shrink-0">
                            <button
                              type="button"
                              onClick={() => setCellShowAllTeachers(true)}
                              className="underline font-bold text-amber-900 cursor-pointer"
                            >
                              Tampilkan semua guru
                            </button>
                            <button
                              type="button"
                              onClick={() => {
                                setCellModal(null);
                                setPkgBuilderOpen(false);
                                handleSwitchMenu('mapel');
                              }}
                              className="px-2 py-0.5 rounded bg-amber-200/70 hover:bg-amber-200 font-bold text-amber-900 cursor-pointer"
                            >
                              Atur Mapel →
                            </button>
                          </div>
                        </div>
                      )}
                    </div>
                  );
                })()}

                <div className="flex items-center justify-between gap-2 pt-3 border-t border-slate-100">
                  <div>
                    {cellModal.mode === 'edit' && (
                      <button type="button" onClick={handleDeleteCellSlot} className="px-3.5 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold cursor-pointer">
                        Hapus Sesi
                      </button>
                    )}
                  </div>
                  <div className="flex items-center gap-2">
                    <button type="button" onClick={() => setCellModal(null)} className="px-4 py-2 rounded-xl bg-slate-100 font-bold cursor-pointer">Batal</button>
                    <button type="submit" className="px-5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold cursor-pointer">Simpan Sesi</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        );
      })()}

      {/* ================= MODAL: QUICK EDIT SEL MATRIKS ================= */}
      {editingSlot && (
        <div className="fixed inset-0 z-[60] bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
          <div className="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 text-xs">
            <h3 className="text-base font-extrabold text-slate-900">Edit Cepat Sesi</h3>
            <p className="text-[11px] text-slate-500 mb-4">{editingSlot.day_of_week} • Jam ke-{editingSlot.start_period} s.d. {editingSlot.end_period} ({calcPeriodRangeTime(editingSlot.start_period, editingSlot.end_period)})</p>
            <form onSubmit={handleUpdateSlotQuick} className="space-y-3">
              <div>
                <label className="font-bold text-slate-700 block mb-1">Mata Pelajaran / Kegiatan</label>
                <select
                  value={editingSlot.subject_key}
                  onChange={(e) => setEditingSlot((prev) => ({ ...prev, subject_key: e.target.value }))}
                  className="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white font-semibold"
                >
                  <optgroup label="Mata Pelajaran">
                    {clsData.subjects.map((sb) => <option key={sb.id} value={`subj:${sb.id}`}>{sb.name}</option>)}
                  </optgroup>
                  <optgroup label="Kegiatan Rutin">
                    {ROUTINE_ACTIVITIES.map((act) => <option key={act} value={`custom:${act}`}>{act}</option>)}
                  </optgroup>
                </select>
              </div>
              <div className="grid grid-cols-3 gap-2">
                <div className="col-span-2">
                  <label className="font-bold text-slate-700 block mb-1">Guru Pengampu</label>
                  <select
                    value={editingSlot.teacher_id}
                    onChange={(e) => setEditingSlot((prev) => ({ ...prev, teacher_id: e.target.value }))}
                    className="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white"
                  >
                    <option value="">-- Tanpa Guru --</option>
                    {clsData.teachers.map((t) => <option key={t.id} value={t.id}>{t.name}</option>)}
                  </select>
                </div>
                <div>
                  <label className="font-bold text-slate-700 block mb-1">Kode</label>
                  <input
                    type="text"
                    maxLength={10}
                    value={editingSlot.teacher_code || ''}
                    onChange={(e) => setEditingSlot((prev) => ({ ...prev, teacher_code: e.target.value.toUpperCase() }))}
                    className="w-full px-2.5 py-2 rounded-xl border border-slate-200 font-mono text-center"
                  />
                </div>
              </div>
              <div className="flex justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onClick={() => setEditingSlot(null)} className="px-4 py-2 rounded-xl bg-slate-100 font-bold cursor-pointer">Batal</button>
                <button type="submit" className="px-5 py-2 rounded-xl bg-blue-600 text-white font-bold cursor-pointer">Simpan Perubahan</button>
              </div>
            </form>
          </div>
        </div>
      )}

      {/* ================= MODAL: IMPOR JADWAL EXCEL / CSV KE MATRIKS ================= */}
      {schedImportOpen && (
        <div data-lenis-prevent="true" className="fixed inset-0 z-[75] bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
          <div className="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-slate-100 space-y-4 text-xs">
            <div className="flex items-start justify-between gap-2 border-b border-slate-100 pb-3">
              <div>
                <p className="text-[10px] font-bold uppercase tracking-wider text-indigo-600">Impor Otomatis ke Matriks</p>
                <h3 className="text-lg font-extrabold text-slate-900">Impor Jadwal (Excel / CSV)</h3>
              </div>
              <button type="button" onClick={() => setSchedImportOpen(false)} className="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center cursor-pointer">×</button>
            </div>

            <div className="p-3 rounded-2xl bg-slate-50 border border-slate-200/80 text-[11px] text-slate-600 flex flex-wrap items-center justify-between gap-2">
              <span>Format Excel 5 Kolom (<code className="font-mono text-slate-800 font-bold">.xlsx</code>): <code className="font-mono text-slate-800 font-bold">hari | jam_pelajaran | waktu | mata_pelajaran | kode_guru</code></span>
              <a href="/admin/jadwal/template" className="text-blue-600 hover:underline font-bold shrink-0">Unduh Template .xlsx →</a>
            </div>

            {schedImportError && (
              <div className="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 space-y-1.5">
                <p className="font-extrabold">{schedImportError}</p>
                {schedImportErrors.length > 0 && (
                  <ul className="max-h-40 overflow-y-auto space-y-1 list-disc pl-4 pr-1 text-[11px] font-medium text-rose-700">
                    {schedImportErrors.map((err, i) => <li key={i}>{err}</li>)}
                  </ul>
                )}
              </div>
            )}

            <label className="block border-2 border-dashed border-slate-300 hover:border-indigo-400 hover:bg-indigo-50/30 rounded-2xl p-6 text-center transition cursor-pointer">
              <input
                type="file"
                accept=".xlsx,.xls,.csv"
                className="hidden"
                onChange={(e) => handlePreviewTimetableImport(e.target.files?.[0] || null)}
              />
              <p className="font-extrabold text-slate-800 text-sm">
                {schedImportLoading ? 'Membaca berkas...' : (schedImportFile ? schedImportFile.name : 'Klik untuk memilih berkas jadwal')}
              </p>
              <p className="text-[11px] text-slate-500 mt-1">Mendukung .xlsx, .xls, atau .csv • Maksimal 5 MB</p>
            </label>

            {schedImportPreview && (
              <div className="space-y-2.5 p-4 rounded-2xl bg-emerald-50/70 border border-emerald-200">
                <p className="font-extrabold text-emerald-800">Hasil Pratinjau Berkas Siap Diterapkan</p>
                <div className="grid grid-cols-3 gap-2 text-center">
                  <div className="p-2 rounded-xl bg-white border border-emerald-100">
                    <p className="text-[10px] font-bold text-slate-500">Kolom Jam</p>
                    <p className="text-base font-extrabold text-blue-700">{schedImportPreview.summary?.period_count ?? 0}</p>
                  </div>
                  <div className="p-2 rounded-xl bg-white border border-emerald-100">
                    <p className="text-[10px] font-bold text-slate-500">Istirahat</p>
                    <p className="text-base font-extrabold text-amber-600">{schedImportPreview.summary?.break_count ?? 0}</p>
                  </div>
                  <div className="p-2 rounded-xl bg-white border border-emerald-100">
                    <p className="text-[10px] font-bold text-slate-500">Sesi Pelajaran</p>
                    <p className="text-base font-extrabold text-emerald-700">{schedImportPreview.summary?.lesson_count ?? 0}</p>
                  </div>
                </div>
                {(schedImportPreview.warnings || []).length > 0 && (
                  <div className="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-[11px] space-y-1.5">
                    <p className="font-extrabold">Impor Ditolak (All-or-Nothing) — Perbaiki seluruh kesalahan berikut di file Excel:</p>
                    <ul className="max-h-40 overflow-y-auto space-y-1 list-disc pl-4 pr-1 text-rose-700">
                      {schedImportPreview.warnings.map((w, i) => <li key={i}>{w}</li>)}
                    </ul>
                  </div>
                )}
                <p className="text-[10px] text-emerald-700">
                  Jam berurutan dengan mata pelajaran &amp; guru yang sama otomatis digabung (colSpan) saat diterapkan ke matriks.
                </p>
              </div>
            )}

            <div className="flex justify-end gap-2 pt-3 border-t border-slate-100">
              <button type="button" onClick={() => setSchedImportOpen(false)} className="px-4 py-2 rounded-xl bg-slate-100 font-bold cursor-pointer">Batal</button>
              <button
                type="button"
                disabled={!schedImportPreview || schedImportLoading || (schedImportPreview.warnings || []).length > 0}
                onClick={handleApplyTimetableImport}
                className="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
              >
                Terapkan ke Matriks
              </button>
            </div>
          </div>
        </div>
      )}

      {/* ================= MODAL: EDIT INFO KELAS ================= */}
      {editClassModalOpen && detailClassObj && (
        <div data-lenis-prevent="true" className="fixed inset-0 z-[70] bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
          <div className="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 text-xs">
            <h3 className="text-base font-extrabold text-slate-900 mb-4">Edit Info Kelas {detailClassObj.name}</h3>
            <form onSubmit={handleUpdateClassInfo} className="space-y-3">
              <div className="grid grid-cols-2 gap-3">
                <div>
                  <label className="font-bold text-slate-700 block mb-1">Tingkat *</label>
                  <select required value={editClassForm.grade_level_id} onChange={(e) => setEditClassForm((p) => ({ ...p, grade_level_id: e.target.value }))} className="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white">
                    {clsData.grade_levels.map((g) => <option key={g.id} value={g.id}>{g.name}</option>)}
                  </select>
                </div>
                <div>
                  <label className="font-bold text-slate-700 block mb-1">Jurusan *</label>
                  <select required value={editClassForm.concentration_id} onChange={(e) => setEditClassForm((p) => ({ ...p, concentration_id: e.target.value }))} className="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white">
                    {clsData.concentrations.map((c) => <option key={c.id} value={c.id}>{c.code}</option>)}
                  </select>
                </div>
              </div>
              <div className="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div className="sm:col-span-2">
                  <label className="font-bold text-slate-700 block mb-1">Nama Kelas *</label>
                  <input type="text" required value={editClassForm.name} onChange={(e) => setEditClassForm((p) => ({ ...p, name: e.target.value }))} className="w-full px-3.5 py-2 rounded-xl border border-slate-200" />
                </div>
                <div>
                  <label className="font-bold text-slate-700 block mb-1">Kapasitas *</label>
                  <input type="number" min={1} max={60} required value={editClassForm.capacity} onChange={(e) => setEditClassForm((p) => ({ ...p, capacity: Number(e.target.value) || 36 }))} className="w-full px-3.5 py-2 rounded-xl border border-slate-200" />
                </div>
              </div>
              <div className="flex justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onClick={() => setEditClassModalOpen(false)} className="px-4 py-2 rounded-xl bg-slate-100 font-bold cursor-pointer">Batal</button>
                <button type="submit" className="px-5 py-2 rounded-xl bg-blue-600 text-white font-bold cursor-pointer">Simpan Perubahan</button>
              </div>
            </form>
          </div>
        </div>
      )}

      {/* ================= MODAL: GANTI WALI KELAS ================= */}
      {homeroomModalOpen && detailClassObj && (
        <div data-lenis-prevent="true" className="fixed inset-0 z-[70] bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
          <div className="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 space-y-4 text-xs">
            <div>
              <p className="text-[10px] font-bold uppercase tracking-wider text-blue-600">Penetapan Wali Kelas</p>
              <h3 className="text-base font-extrabold text-slate-900">Ganti Wali Kelas {detailClassObj.name}</h3>
            </div>
            <div>
              <label className="font-bold text-slate-700 block mb-1.5">Pilih Guru Aktif</label>
              <ModernSelect
                value={detailClassObj.homeroom_teacher_id ? String(detailClassObj.homeroom_teacher_id) : ''}
                onChange={(val) => {
                  handleSetHomeroom(detailClassObj.id, val);
                  setHomeroomModalOpen(false);
                }}
                placeholder="-- Belum Ditetapkan --"
                className="w-full"
                options={[
                  { value: '', label: '-- Belum Ditetapkan --' },
                  ...clsData.teachers.map((t) => ({ value: String(t.id), label: `${t.name} (${t.username})` })),
                ]}
              />
            </div>
            <div className="flex justify-end pt-2 border-t border-slate-100">
              <button type="button" onClick={() => setHomeroomModalOpen(false)} className="px-4 py-2 rounded-xl bg-slate-100 font-bold cursor-pointer">Tutup</button>
            </div>
          </div>
        </div>
      )}

      {/* ================= MODAL: PINDAH KELAS (SATUAN / MASSAL) ================= */}
      {moveStudentsModal && detailClassObj && (
        <div data-lenis-prevent="true" className="fixed inset-0 z-[70] bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
          <div className="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 space-y-4 text-xs">
            <div>
              <p className="text-[10px] font-bold uppercase tracking-wider text-blue-600">Mutasi Rombel</p>
              <h3 className="text-base font-extrabold text-slate-900">Pindahkan {moveStudentsModal.studentIds.length} Siswa</h3>
              <p className="text-[11px] text-slate-500 mt-0.5">Dari kelas <b>{detailClassObj.name}</b> ke kelas tujuan:</p>
            </div>
            <div>
              <label className="font-bold text-slate-700 block mb-1.5">Kelas Tujuan *</label>
              <ModernSelect
                value={moveStudentsModal.targetClassId ? String(moveStudentsModal.targetClassId) : ''}
                onChange={(val) => setMoveStudentsModal((p) => ({ ...p, targetClassId: val }))}
                placeholder="-- Pilih Kelas Tujuan --"
                className="w-full"
                options={[
                  { value: '', label: '-- Pilih Kelas Tujuan --' },
                  ...clsData.classes
                    .filter((c) => c.id !== detailClassObj.id)
                    .map((c) => ({ value: String(c.id), label: `${c.name} (${c.student_count}/${c.capacity})` })),
                ]}
              />
            </div>
            <div className="flex justify-end gap-2 pt-2 border-t border-slate-100">
              <button type="button" onClick={() => setMoveStudentsModal(null)} className="px-4 py-2 rounded-xl bg-slate-100 font-bold cursor-pointer">Batal</button>
              <button
                type="button"
                onClick={handleExecuteMoveStudents}
                disabled={!moveStudentsModal.targetClassId}
                className="px-5 py-2 rounded-xl bg-blue-600 text-white font-bold cursor-pointer disabled:opacity-50"
              >
                Pindahkan Sekarang
              </button>
            </div>
          </div>
        </div>
      )}

      {/* ================= MODAL: TAMBAH / EDIT MATA PELAJARAN ================= */}
      {subjectModal && (
        <div className="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
          <div className="bg-white rounded-3xl border border-slate-200 shadow-2xl w-[calc(100vw-1.5rem)] sm:w-full sm:max-w-lg p-4 sm:p-6 max-h-[88vh] overflow-y-auto">
            <div className="flex items-center justify-between mb-4">
              <h3 className="text-base font-extrabold text-slate-900">
                {subjectModal.mode === 'edit' ? 'Edit Mata Pelajaran' : 'Tambah Mata Pelajaran'}
              </h3>
              <button type="button" onClick={() => setSubjectModal(null)} className="w-8 h-8 rounded-full hover:bg-slate-100 text-slate-500 font-bold cursor-pointer">✕</button>
            </div>
            <form onSubmit={handleSaveSubject} className="space-y-3 text-xs">
              <div className="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                  <label className="block font-bold text-slate-700 mb-1">Kode Mapel *</label>
                  <input type="text" required value={subjectModal.code} onChange={(e) => setSubjectModal((p) => ({ ...p, code: e.target.value.toUpperCase() }))} placeholder="MTK-X" className="w-full px-3 py-2 rounded-xl border border-slate-200" />
                </div>
                <div className="sm:col-span-2">
                  <label className="block font-bold text-slate-700 mb-1">Nama Mata Pelajaran *</label>
                  <input type="text" required value={subjectModal.name} onChange={(e) => setSubjectModal((p) => ({ ...p, name: e.target.value }))} placeholder="Matematika" className="w-full px-3 py-2 rounded-xl border border-slate-200" />
                </div>
              </div>
              <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                  <label className="block font-bold text-slate-700 mb-1">Kategori</label>
                  <select value={subjectModal.category} onChange={(e) => setSubjectModal((p) => ({ ...p, category: e.target.value }))} className="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white">
                    <option value="Umum">Umum</option>
                    <option value="Kejuruan">Kejuruan</option>
                    <option value="Ismuba / Muatan Lokal">Ismuba / Muatan Lokal</option>
                  </select>
                </div>
                <div>
                  <label className="block font-bold text-slate-700 mb-1">Konsentrasi Keahlian</label>
                  <select value={subjectModal.department_code} onChange={(e) => setSubjectModal((p) => ({ ...p, department_code: e.target.value }))} className="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white">
                    <option value="ALL">ALL (Semua Jurusan)</option>
                    {(clsData.concentrations || []).map((c) => <option key={c.id} value={c.code}>{c.code} — {c.name}</option>)}
                  </select>
                </div>
              </div>
              <div>
                <label className="block font-bold text-slate-700 mb-1">Guru Pengampu (Opsional)</label>
                <div className="max-h-40 overflow-y-auto border border-slate-200 rounded-xl divide-y divide-slate-100">
                  {(mapelData.teachers || []).map((t) => {
                    const tids = subjectModal.teacher_ids || [];
                    const checked = tids.includes(t.id);
                    return (
                      <label key={t.id} className={`flex items-center gap-2.5 px-3 py-2 cursor-pointer transition ${checked ? 'bg-blue-50/70' : 'hover:bg-slate-50'}`}>
                        <input
                          type="checkbox"
                          checked={checked}
                          onChange={() =>
                            setSubjectModal((p) => ({
                              ...p,
                              teacher_ids: checked
                                ? (p.teacher_ids || []).filter((id) => id !== t.id)
                                : [...(p.teacher_ids || []), t.id],
                            }))
                          }
                        />
                        <div className="min-w-0">
                          <p className="font-bold text-slate-800 truncate">{t.name}</p>
                          <p className="text-[10px] text-slate-500 font-mono">@{t.username}</p>
                        </div>
                      </label>
                    );
                  })}
                </div>
              </div>
              <div className="flex justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onClick={() => setSubjectModal(null)} className="px-4 py-2 rounded-xl bg-slate-100 font-bold cursor-pointer">Batal</button>
                <button type="submit" className="px-5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold cursor-pointer">Simpan Mapel</button>
              </div>
            </form>
          </div>
        </div>
      )}

      {/* ================= MODAL: ATUR PENUGASAN GURU KE KELAS ================= */}
      {assignmentModal && (
        <div className="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
          <div className="bg-white rounded-3xl border border-slate-200 shadow-2xl w-[calc(100vw-1.5rem)] sm:w-full sm:max-w-lg p-4 sm:p-6 max-h-[88vh] overflow-y-auto">
            <div className="flex items-center justify-between mb-4">
              <h3 className="text-base font-extrabold text-slate-900">Atur Penugasan Guru ke Kelas</h3>
              <button type="button" onClick={() => setAssignmentModal(null)} className="w-8 h-8 rounded-full hover:bg-slate-100 text-slate-500 font-bold cursor-pointer">✕</button>
            </div>
            <form onSubmit={handleSaveAssignment} className="space-y-4 text-xs">
              <div>
                <label className="block font-bold text-slate-700 mb-1">Guru Pengampu *</label>
                <select value={assignmentModal.teacher_id || ''} onChange={(e) => setAssignmentModal((p) => ({ ...p, teacher_id: e.target.value }))} className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200" required>
                  <option value="">-- Pilih Guru --</option>
                  {(mapelData.teachers || []).map((t) => <option key={t.id} value={t.id}>{t.name} ({t.internal_code || t.username})</option>)}
                </select>
              </div>
              <div>
                <label className="block font-bold text-slate-700 mb-1">Mata Pelajaran *</label>
                <select value={assignmentModal.subject_id || ''} onChange={(e) => setAssignmentModal((p) => ({ ...p, subject_id: e.target.value }))} className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200" required>
                  <option value="">-- Pilih Mata Pelajaran --</option>
                  {(mapelData.subjects || []).map((s) => <option key={s.id} value={s.id}>[{s.code}] {s.name}</option>)}
                </select>
              </div>
              <div>
                <label className="block font-bold text-slate-700 mb-1">Semester</label>
                <select value={assignmentModal.semester || 'Gasal'} onChange={(e) => setAssignmentModal((p) => ({ ...p, semester: e.target.value }))} className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200">
                  <option value="Gasal">Gasal</option>
                  <option value="Genap">Genap</option>
                </select>
              </div>
              <div>
                <label className="block font-bold text-slate-700 mb-1">Pilih Kelas ({(assignmentModal.class_ids || []).length} dipilih) *</label>
                <div className="max-h-44 overflow-y-auto border border-slate-200 rounded-xl p-2 space-y-1 bg-slate-50/40">
                  {(mapelData.classes || []).map((c) => {
                    const checked = (assignmentModal.class_ids || []).includes(c.id);
                    return (
                      <label key={c.id} className={`flex items-center gap-2.5 p-2 rounded-lg cursor-pointer transition ${checked ? 'bg-blue-50 border border-blue-200' : 'hover:bg-white border border-transparent'}`}>
                        <input type="checkbox" checked={checked} onChange={() => setAssignmentModal((p) => ({ ...p, class_ids: checked ? (p.class_ids || []).filter((id) => id !== c.id) : [...(p.class_ids || []), c.id] }))} />
                        <span className="font-bold text-slate-800">{c.name}</span>
                        <span className="text-[10px] text-slate-500">{c.concentration_code || ''}</span>
                      </label>
                    );
                  })}
                </div>
              </div>
              <div className="flex justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onClick={() => setAssignmentModal(null)} className="px-4 py-2 rounded-xl bg-slate-100 font-bold cursor-pointer">Batal</button>
                <button type="submit" className="px-5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold cursor-pointer">Simpan Penugasan</button>
              </div>
            </form>
          </div>
        </div>
      )}

      {/* ================= MODAL: IMPOR MATA PELAJARAN ================= */}
      {importMapelOpen && (
        <div className="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
          <div className="bg-white rounded-3xl border border-slate-200 shadow-2xl w-[calc(100vw-1.5rem)] sm:w-full sm:max-w-lg p-4 sm:p-6 max-h-[88vh] overflow-y-auto">
            <div className="flex items-center justify-between mb-4">
              <div>
                <h3 className="text-base font-extrabold text-slate-900">Impor Mata Pelajaran</h3>
                <p className="text-[11px] text-slate-500">Unggah file Excel (.xlsx/.xls) atau CSV sesuai template resmi.</p>
              </div>
              <button type="button" onClick={() => { setImportMapelOpen(false); setImportMapelErrors([]); }} className="w-8 h-8 rounded-full hover:bg-slate-100 text-slate-500 font-bold cursor-pointer">✕</button>
            </div>
            <div className="space-y-3 text-xs">
              <div className="bg-blue-50/70 border border-blue-200 rounded-2xl p-3 flex items-center justify-between gap-3">
                <span className="text-[11px] text-blue-900 font-medium">Unduh template kolom: <b>kode_mapel</b>, <b>nama_mata_pelajaran</b>, <b>kategori</b>, <b>konsentrasi</b>.</span>
                <a href="/admin/mapel/template" className="px-3 py-1.5 rounded-xl bg-white border border-blue-200 text-blue-700 font-bold shrink-0 hover:bg-blue-50 transition">Template (.xlsx)</a>
              </div>
              <label className="block border-2 border-dashed border-slate-300 hover:border-blue-400 rounded-2xl p-6 text-center cursor-pointer transition bg-slate-50/60">
                <input type="file" accept=".xlsx,.xls,.csv" className="hidden" onChange={(e) => { const f = e.target.files?.[0]; if (f) handleImportMapelFile(f); e.target.value = ''; }} />
                <p className="font-bold text-slate-700">Klik untuk memilih file (.xlsx / .csv)</p>
                <p className="text-[11px] text-slate-500 mt-1">Validasi All-or-Nothing: seluruh baris akan diperiksa sebelum disimpan.</p>
              </label>
              {importMapelErrors.length > 0 && (
                <div className="bg-rose-50 border border-rose-200 rounded-2xl p-3 max-h-44 overflow-y-auto">
                  <p className="font-bold text-rose-800 mb-1.5">Ditemukan kesalahan pada file:</p>
                  <ul className="list-disc pl-4 space-y-1 text-[11px] text-rose-700">
                    {importMapelErrors.map((err, idx) => <li key={idx}>{err}</li>)}
                  </ul>
                </div>
              )}
            </div>
            <div className="flex justify-end gap-2 pt-4 mt-4 border-t border-slate-100">
              <button type="button" onClick={() => { setImportMapelOpen(false); setImportMapelErrors([]); }} className="px-4 py-2 rounded-xl bg-slate-100 font-bold text-xs cursor-pointer">Tutup</button>
            </div>
          </div>
        </div>
      )}

      {/* ================= MODAL: BUAT / EDIT PENGUMUMAN ================= */}
      {annModal && (
        <div className="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
          <div className="bg-white rounded-3xl border border-slate-200 shadow-2xl w-[calc(100vw-1.5rem)] sm:w-full sm:max-w-2xl p-4 sm:p-6 max-h-[88vh] overflow-y-auto">
            <div className="flex items-center justify-between mb-4">
              <h3 className="text-base font-extrabold text-slate-900">{annModal.mode === 'edit' ? 'Edit Pengumuman' : 'Buat Pengumuman Baru'}</h3>
              <button type="button" onClick={() => setAnnModal(null)} className="w-8 h-8 rounded-full hover:bg-slate-100 text-slate-500 font-bold cursor-pointer">✕</button>
            </div>
            <form onSubmit={handleSaveAnnouncement} className="space-y-4 text-xs">
              <div className="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div className="sm:col-span-2">
                  <label className="block font-bold text-slate-700 mb-1">Judul Pengumuman *</label>
                  <input type="text" value={annModal.title} onChange={(e) => setAnnModal((p) => ({ ...p, title: e.target.value }))} placeholder="Contoh: Jadwal Penilaian Akhir Semester Gasal" className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200" required />
                </div>
                <div>
                  <label className="block font-bold text-slate-700 mb-1">Kategori</label>
                  <select value={annModal.category} onChange={(e) => setAnnModal((p) => ({ ...p, category: e.target.value }))} className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200">
                    <option value="Akademik">Akademik</option>
                    <option value="Kesiswaan">Kesiswaan</option>
                    <option value="Umum">Umum</option>
                    <option value="Darurat">Darurat</option>
                  </select>
                </div>
              </div>
              <div>
                <label className="block font-bold text-slate-700 mb-1">Isi Pengumuman *</label>
                <textarea rows={4} value={annModal.content} onChange={(e) => setAnnModal((p) => ({ ...p, content: e.target.value }))} placeholder="Tulis isi pengumuman resmi sekolah..." className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200" required />
              </div>
              <div>
                <label className="block font-bold text-slate-700 mb-1.5">Target Penerima *</label>
                <div className="flex flex-wrap gap-2">
                  {[
                    { id: 'murid', label: 'Siswa' },
                    { id: 'guru', label: 'Guru' },
                    { id: 'wali_kelas', label: 'Wali Kelas' },
                    { id: 'wali_murid', label: 'Wali Murid' },
                  ].map((r) => {
                    const active = (annModal.target_roles || []).includes(r.id);
                    return (
                      <button key={r.id} type="button" onClick={() => setAnnModal((p) => ({ ...p, target_roles: active ? (p.target_roles || []).filter((x) => x !== r.id) : [...(p.target_roles || []), r.id] }))} className={`px-3 py-1.5 rounded-xl border font-bold cursor-pointer transition ${active ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50'}`}>
                        {r.label}
                      </button>
                    );
                  })}
                </div>
              </div>
              <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                  <label className="block font-bold text-slate-700 mb-1">Status Terbit</label>
                  <select value={annModal.status} onChange={(e) => setAnnModal((p) => ({ ...p, status: e.target.value }))} className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200">
                    <option value="published">Terbit Sekarang</option>
                    <option value="scheduled">Terjadwal</option>
                    <option value="draft">Simpan sebagai Draft</option>
                  </select>
                </div>
                <div>
                  <label className="block font-bold text-slate-700 mb-1">Lampiran Surat Edaran (Opsional)</label>
                  <input type="file" accept=".pdf,.jpg,.jpeg,.png" onChange={(e) => setAnnModal((p) => ({ ...p, attachment_file: e.target.files?.[0] || null }))} className="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50" />
                </div>
              </div>
              <div className="flex items-center justify-between pt-3 border-t border-slate-100">
                <label className="inline-flex items-center gap-2 cursor-pointer font-bold text-slate-700">
                  <input type="checkbox" checked={Boolean(annModal.is_pinned)} onChange={(e) => setAnnModal((p) => ({ ...p, is_pinned: e.target.checked }))} />
                  Sematkan di bagian atas (Pinned)
                </label>
                <div className="flex gap-2">
                  <button type="button" onClick={() => setAnnModal(null)} className="px-4 py-2 rounded-xl bg-slate-100 font-bold cursor-pointer">Batal</button>
                  <button type="submit" className="px-5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold cursor-pointer">Simpan Pengumuman</button>
                </div>
              </div>
            </form>
          </div>
        </div>
      )}

      {/* ================= MODAL: PREVIEW PENGUMUMAN ================= */}
      {previewAnn && (
        <div className="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
          <div className="bg-white rounded-3xl border border-slate-200 shadow-2xl w-[calc(100vw-1.5rem)] sm:w-full sm:max-w-xl p-4 sm:p-6 max-h-[88vh] overflow-y-auto">
            <div className="flex items-start justify-between gap-3 mb-3">
              <div>
                <span className="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200 mb-1.5">{previewAnn.category || 'Umum'}</span>
                <h3 className="text-base font-extrabold text-slate-900">{previewAnn.title}</h3>
              </div>
              <button type="button" onClick={() => setPreviewAnn(null)} className="w-8 h-8 rounded-full hover:bg-slate-100 text-slate-500 font-bold cursor-pointer shrink-0">✕</button>
            </div>
            <div className="text-xs text-slate-700 whitespace-pre-line leading-relaxed bg-slate-50 rounded-2xl p-4 border border-slate-100">{previewAnn.content}</div>
            <div className="flex justify-end gap-2 mt-4 pt-3 border-t border-slate-100">
              {previewAnn.attachment_url && (
                <button type="button" onClick={() => openAttachmentViewer(previewAnn.attachment_url, previewAnn.attachment_name)} className="px-4 py-2 rounded-xl bg-blue-50 text-blue-700 font-bold text-xs cursor-pointer">Lihat Lampiran</button>
              )}
              <button type="button" onClick={() => setPreviewAnn(null)} className="px-4 py-2 rounded-xl bg-slate-100 font-bold text-xs cursor-pointer">Tutup</button>
            </div>
          </div>
        </div>
      )}

      {/* ================= MODAL: VIEWER LAMPIRAN ================= */}
      {attachmentViewer && (
        <div className="fixed inset-0 z-[60] bg-slate-900/70 backdrop-blur-xs flex items-center justify-center p-4">
          <div className="bg-white rounded-3xl border border-slate-200 shadow-2xl w-[calc(100vw-1.5rem)] sm:w-full sm:max-w-3xl p-4 sm:p-6 max-h-[90vh] flex flex-col">
            <div className="flex items-center justify-between mb-3">
              <h3 className="text-sm font-extrabold text-slate-900 truncate">{attachmentViewer.name}</h3>
              <button type="button" onClick={() => setAttachmentViewer(null)} className="w-8 h-8 rounded-full hover:bg-slate-100 text-slate-500 font-bold cursor-pointer shrink-0">✕</button>
            </div>
            <div className="flex-1 min-h-[360px] bg-slate-100 rounded-2xl overflow-hidden flex items-center justify-center">
              {attachmentViewer.isPdf ? (
                <iframe src={attachmentViewer.url} title={attachmentViewer.name} className="w-full h-[70vh] border-0" />
              ) : (
                <img src={attachmentViewer.url} alt={attachmentViewer.name} className="max-w-full max-h-[70vh] object-contain" />
              )}
            </div>
          </div>
        </div>
      )}

    </div>
  );
}

const root = ReactDOM.createRoot(document.getElementById('root'));
root.render(<SchoolAdminDashboardApp />);
