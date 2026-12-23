<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pengumpulan Tugas - SMK Mutuharjo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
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
const { useState, useRef } = React;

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
  User: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
    </svg>
  ),
  Briefcase: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
    </svg>
  ),
  Clock: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
    </svg>
  ),
  Calendar: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
    </svg>
  ),
  ClipboardList: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
    </svg>
  ),
  Sparkles: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
    </svg>
  ),
  Settings: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
      <path strokeLinecap="round" strokeLinejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
    </svg>
  ),
  Star: ({ className = "w-3.5 h-3.5 text-amber-500 fill-amber-500 inline" }) => (
    <svg className={className} viewBox="0 0 24 24" stroke="currentColor" strokeWidth={1}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z" />
    </svg>
  ),
  BookOpen: ({ className = "w-5 h-5 text-purple-600" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
    </svg>
  ),
  InfoCircle: ({ className = "w-5 h-5 text-blue-600" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
    </svg>
  ),
  CloudUpload: ({ className = "w-10 h-10 text-blue-500" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={1.75}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
    </svg>
  ),
  Camera: ({ className = "w-4 h-4 text-blue-600" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
      <path strokeLinecap="round" strokeLinejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
    </svg>
  ),
  Trash: ({ className = "w-3.5 h-3.5 text-red-500" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
    </svg>
  ),
  Check: ({ className = "w-4 h-4 text-emerald-600" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2.5}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M5 13l4 4L19 7" />
    </svg>
  ),
  PaperAirplane: ({ className = "w-4 h-4 text-white" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
    </svg>
  ),
  Tag: ({ className = "w-4 h-4 text-blue-600" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
    </svg>
  ),
  UserTie: ({ className = "w-4 h-4 text-blue-600" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
    </svg>
  ),
  UploadPurple: ({ className = "w-5 h-5 text-purple-600" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
    </svg>
  )
};

function TaskSubmissionDetailApp() {
  const fileInputRef = useRef(null);
  const cameraInputRef = useRef(null);
  const [toastMessage, setToastMessage] = useState(null);
  const [fileError, setFileError] = useState(null);
  const [isSubmitting, setIsSubmitting] = useState(false);
  const [isSubmittedSuccess, setIsSubmittedSuccess] = useState(false);

  // 2 Pre-loaded realistic files exactly matching image_64.png
  const [submittedFiles, setSubmittedFiles] = useState([
    {
      id: 'file-1',
      name: 'NIS12_Tugas_Praktik_Analisis.pdf',
      size: '1.8 MB',
      uploadTime: 'Diunggah pada 21 Nov 2026, 20:45',
      type: 'pdf',
      status: 'File Valid'
    },
    {
      id: 'file-2',
      name: 'NIS12_Tugas_Sketsa_Seni.jpg',
      size: '4.2 MB',
      uploadTime: 'Diunggah pada 21 Nov 2026, 20:48',
      type: 'jpg',
      status: 'File Valid',
      thumbnail: 'data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="75" viewBox="0 0 100 75"><rect width="100" height="75" fill="%23f1f5f9"/><path d="M10 65 L35 30 L55 50 L70 35 L90 65 Z" fill="%2394a3b8"/><circle cx="75" cy="22" r="8" fill="%23cbd5e1"/><path d="M20 60 Q40 45 60 60 T90 60" stroke="%23475569" stroke-width="2" fill="none"/></svg>'
    }
  ]);

  const showToast = (msg) => {
    setToastMessage(msg);
    setTimeout(() => setToastMessage(null), 3500);
  };

  const ALLOWED_EXTENSIONS = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx', 'jpg', 'jpeg', 'png', 'zip', 'rar'];
  const MAX_FILE_SIZE_BYTES = 5 * 1024 * 1024; // 5 MB

  const handleFileChange = (e) => {
    const files = Array.from(e.target.files || []);
    if (!files.length) return;

    setFileError(null);
    const validFiles = [];

    for (const f of files) {
      const ext = (f.name.split('.').pop() || '').toLowerCase();
      if (!ALLOWED_EXTENSIONS.includes(ext)) {
        setFileError(`Format file tidak didukung (${f.name}). Format diizinkan: PDF, DOC, DOCX, PPT, PPTX, XLS, XLSX, JPG, JPEG, PNG, ZIP, RAR.`);
        if (e.target && 'value' in e.target) e.target.value = '';
        return;
      }
      if (f.size > MAX_FILE_SIZE_BYTES) {
        setFileError(`File "${f.name}" terlalu besar (maksimal 5 MB).`);
        if (e.target && 'value' in e.target) e.target.value = '';
        return;
      }
      validFiles.push(f);
    }

    const newItems = validFiles.map((f, idx) => {
      const ext = f.name.split('.').pop().toLowerCase();
      const isImg = ['jpg', 'jpeg', 'png'].includes(ext);
      const isPdf = ext === 'pdf';

      let sizeStr = (f.size / (1024 * 1024)).toFixed(1) + ' MB';
      if (f.size < 1024 * 1024) {
        sizeStr = (f.size / 1024).toFixed(0) + ' KB';
      }

      const now = new Date();
      const timeStr = `Diunggah pada ${now.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' })}, ${now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })}`;

      return {
        id: 'file-' + Date.now() + '-' + idx,
        name: f.name,
        size: sizeStr,
        uploadTime: timeStr,
        type: isPdf ? 'pdf' : (isImg ? 'jpg' : ext),
        status: 'File Valid',
        thumbnail: isImg ? URL.createObjectURL(f) : null
      };
    });

    setSubmittedFiles(prev => [...prev, ...newItems]);
    showToast(`${newItems.length} berkas berhasil ditambahkan!`);
    e.target.value = '';
  };

  const handleRemoveFile = (id) => {
    setSubmittedFiles(prev => prev.filter(f => f.id !== id));
    showToast('Berkas berhasil dihapus.');
  };

  const handleSubmit = () => {
    if (submittedFiles.length === 0) {
      alert('Silakan unggah minimal 1 berkas tugas terlebih dahulu.');
      return;
    }

    setIsSubmitting(true);
    setTimeout(() => {
      setIsSubmitting(false);
      setIsSubmittedSuccess(true);
      showToast('Tugas Praktik UI/UX Slicing berhasil dikirim dan tersimpan di server!');
    }, 1000);
  };

  return (
    <div className="min-h-screen bg-slate-50 flex flex-col font-sans">
      
      {/* Toast Notification */}
      {toastMessage && (
        <div className="fixed bottom-6 right-6 z-50 bg-slate-900/95 text-white text-xs font-semibold px-4 py-3 rounded-2xl shadow-2xl flex items-center gap-2.5 border border-slate-700 animate-in fade-in slide-in-from-bottom-4 duration-200">
          <div className="w-5 h-5 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center">
            <Icons.Check className="w-3.5 h-3.5 text-emerald-400" />
          </div>
          <span>{toastMessage}</span>
        </div>
      )}

      {/* TOP NAVBAR (SMK MUTUHARJO HEADER) */}
      <header className="h-16 bg-white border-b border-slate-200 px-4 sm:px-8 flex items-center justify-between sticky top-0 z-30">
        
        {/* Left Side: Back & Brand */}
        <div className="flex items-center gap-4">
          <a
            href="/siswa/tugas-ujian"
            className="bg-slate-50 hover:bg-slate-100 text-slate-700 text-xs font-medium px-3 py-2 rounded-lg border border-slate-200 transition-colors flex items-center"
          >
            <Icons.ArrowLeft />
            <span>Kembali ke Beranda</span>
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
              <span className="bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold px-2 py-0.5 rounded-full">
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
        
        {/* 1. LEFT SIDEBAR (Standard Student Portal Layout) */}
        <aside className="w-full md:w-56 bg-white border-r border-slate-200 p-4 flex flex-col justify-between shrink-0">
          <div>
            <div className="text-[10px] font-bold text-slate-400 tracking-wider mb-3 px-2 uppercase">
              MENU SISWA
            </div>
            <nav className="flex flex-col gap-1 text-sm font-medium">
              <a href="/profil" className="px-3 py-2 rounded-lg text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition-colors flex items-center gap-2.5">
                <Icons.User className="w-4 h-4 text-slate-400" />
                <span>Profil Saya</span>
              </a>
              <a href="/profil#portofolio" className="px-3 py-2 rounded-lg text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition-colors flex items-center gap-2.5">
                <Icons.Briefcase className="w-4 h-4 text-slate-400" />
                <span>Portofolio Belajar</span>
              </a>
              <a href="/profil#riwayat" className="px-3 py-2 rounded-lg text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition-colors flex items-center gap-2.5">
                <Icons.Clock className="w-4 h-4 text-slate-400" />
                <span>Riwayat Belajar</span>
              </a>
              <a href="/profil#jadwal" className="px-3 py-2 rounded-lg text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition-colors flex items-center gap-2.5">
                <Icons.Calendar className="w-4 h-4 text-slate-400" />
                <span>Jadwal Pelajaran</span>
              </a>
              <a href="/siswa/tugas-ujian" className="bg-blue-600 text-white font-semibold rounded-lg px-3 py-2 shadow-xs transition-colors flex items-center justify-between">
                <div className="flex items-center gap-2.5">
                  <Icons.ClipboardList className="w-4 h-4 text-white" />
                  <span>Tugas & Ujian</span>
                </div>
                <span className="bg-white/20 text-white text-[10px] font-bold px-2 py-0.5 rounded-full">
                  2 Aktif
                </span>
              </a>
              <a href="/profil#medali" className="px-3 py-2 rounded-lg text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition-colors flex items-center justify-between">
                <div className="flex items-center gap-2.5">
                  <Icons.Sparkles className="w-4 h-4 text-slate-400" />
                  <span>Pencapaian (Medali)</span>
                </div>
                <span className="flex items-center gap-1 text-xs font-bold text-slate-700">
                  <Icons.Star />
                  <span>3</span>
                </span>
              </a>
            </nav>
          </div>

          <div className="pt-6 mt-6 border-t border-slate-100">
            <a href="/profil#pengaturan" className="text-xs font-semibold text-slate-700 hover:text-blue-600 mb-3 px-2 flex items-center gap-2 transition-colors">
              <Icons.Settings className="w-4 h-4 text-slate-400" />
              <span>Pengaturan Akun</span>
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
        <main className="flex-1 bg-slate-50 p-6 md:p-8 flex flex-col gap-6 overflow-y-auto max-w-7xl">
          
          {/* ========================================================= */}
          {/* STICKY TOP HERO BANNER (Matches image_64.png)              */}
          {/* ========================================================= */}
          <div className="bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 text-white rounded-3xl p-6 sm:p-7 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div className="flex flex-col gap-2">
              <div className="inline-block">
                <span className="bg-white/15 text-[10px] font-bold tracking-wider uppercase px-3 py-1 rounded-full border border-white/20 inline-block">
                  PENGAJAR TERDEKAT • H-2
                </span>
              </div>
              <h1 className="text-xl sm:text-2xl font-extrabold tracking-tight">
                Praktik UI/UX Slicing – Pemrograman Web Dasar
              </h1>
              <div className="flex flex-wrap items-center gap-3 text-xs text-white/90">
                <span className="flex items-center gap-1.5">
                  <Icons.Calendar className="w-4 h-4 text-white/80" />
                  <span>Batas pengumpulan: Sabtu, 21 November 2026 pukul 23.59 WIB</span>
                </span>
                <span>•</span>
                <span className="flex items-center gap-1.5">
                  <Icons.User className="w-4 h-4 text-white/80" />
                  <span>Pengampu: Bpk. Hendra Gunawan</span>
                </span>
              </div>
            </div>

            {/* Back Button */}
            <div className="shrink-0">
              <a
                href="/siswa/tugas-ujian"
                className="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-white text-slate-900 hover:bg-slate-100 text-xs font-bold transition shadow-sm cursor-pointer"
              >
                <Icons.ArrowLeft className="w-3.5 h-3.5" />
                <span>Kembali ke Daftar Tugas</span>
              </a>
            </div>
          </div>

          {/* ========================================================= */}
          {/* TWO-COLUMN DETAILS TOP ROW                                */}
          {/* ========================================================= */}
          <div className="grid grid-cols-1 lg:grid-cols-12 gap-6">
            
            {/* Left Card: Informasi Tugas (7 cols) */}
            <div className="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-6 flex flex-col justify-between gap-5 shadow-xs">
              <div className="flex flex-col gap-3">
                <div className="flex items-center gap-2">
                  <div className="w-7 h-7 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center">
                    <Icons.BookOpen className="w-4 h-4 text-purple-600" />
                  </div>
                  <h2 className="font-bold text-slate-900 text-sm">Informasi Tugas</h2>
                </div>

                <div>
                  <h3 className="text-lg font-extrabold text-slate-900">Praktik UI/UX Slicing</h3>
                  <p className="text-xs text-slate-600 leading-relaxed mt-2">
                    Lakukan praktik slicing halaman web sesuai dengan desain yang diberikan. Pastikan tampilan responsif dan sesuai dengan ketentuan yang ada.
                  </p>
                </div>
              </div>

              {/* 3-Column Info Strip */}
              <div className="pt-4 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                <div className="flex items-start gap-2.5">
                  <div className="text-blue-600 mt-0.5">
                    <Icons.Clock className="w-4 h-4 text-blue-600" />
                  </div>
                  <div>
                    <span className="text-[10px] text-slate-400 block font-medium">Batas Pengumpulan</span>
                    <span className="font-bold text-slate-800 leading-tight block mt-0.5">
                      Sabtu, 21 November 2026<br />23:59 WIB
                    </span>
                  </div>
                </div>

                <div className="flex items-start gap-2.5">
                  <div className="text-blue-600 mt-0.5">
                    <Icons.Tag className="w-4 h-4 text-blue-600" />
                  </div>
                  <div>
                    <span className="text-[10px] text-slate-400 block font-medium">Jenis Tugas</span>
                    <span className="font-bold text-slate-800 block mt-0.5">
                      Praktik / Project
                    </span>
                  </div>
                </div>

                <div className="flex items-start gap-2.5">
                  <div className="text-blue-600 mt-0.5">
                    <Icons.UserTie className="w-4 h-4 text-blue-600" />
                  </div>
                  <div>
                    <span className="text-[10px] text-slate-400 block font-medium">Pengampu</span>
                    <span className="font-bold text-slate-800 block mt-0.5">
                      Bpk. Hendra Gunawan
                    </span>
                  </div>
                </div>
              </div>
            </div>

            {/* Right Card: Ketentuan Pengumpulan (5 cols) */}
            <div className="lg:col-span-5 bg-blue-50/50 rounded-2xl border border-blue-100 p-6 flex flex-col gap-4 shadow-xs">
              <div className="flex items-center gap-2">
                <div className="w-7 h-7 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center">
                  <Icons.InfoCircle className="w-4 h-4 text-blue-600" />
                </div>
                <h2 className="font-bold text-slate-900 text-sm">Ketentuan Pengumpulan</h2>
              </div>

              <ul className="flex flex-col gap-2.5 text-xs text-slate-700 leading-relaxed">
                <li className="flex items-start gap-2.5">
                  <div className="text-blue-600 mt-0.5 shrink-0">
                    <Icons.Check className="w-4 h-4 text-blue-600" />
                  </div>
                  <span>Format diizinkan: <strong>PDF, DOC, DOCX, PPT, PPTX, XLS, XLSX, JPG, PNG, ZIP, RAR</strong></span>
                </li>
                <li className="flex items-start gap-2.5">
                  <div className="text-blue-600 mt-0.5 shrink-0">
                    <Icons.Check className="w-4 h-4 text-blue-600" />
                  </div>
                  <span>Nama file: <strong>NIS_Nama_Tugas</strong></span>
                </li>
                <li className="flex items-start gap-2.5">
                  <div className="text-blue-600 mt-0.5 shrink-0">
                    <Icons.Check className="w-4 h-4 text-blue-600" />
                  </div>
                  <span>Ukuran file maksimal: <strong>5 MB</strong></span>
                </li>
                <li className="flex items-start gap-2.5">
                  <div className="text-blue-600 mt-0.5 shrink-0">
                    <Icons.Check className="w-4 h-4 text-blue-600" />
                  </div>
                  <span>Pastikan tugas sesuai instruksi dan dapat terbaca/dibuka dengan baik</span>
                </li>
              </ul>
            </div>

          </div>

          {/* ========================================================= */}
          {/* UNIVERSAL "KUMPULKAN TUGAS" CARD                          */}
          {/* ========================================================= */}
          <div className="bg-white rounded-2xl border border-slate-200 p-6 sm:p-7 flex flex-col gap-5 shadow-xs">
            
            {/* Header & Subtitle */}
            <div className="flex flex-col gap-1">
              <div className="flex items-center gap-2">
                <div className="w-7 h-7 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center">
                  <Icons.UploadPurple className="w-4 h-4 text-purple-600" />
                </div>
                <h2 className="font-bold text-slate-900 text-base">Kumpulkan Tugas</h2>
              </div>
              <p className="text-xs text-slate-500 leading-relaxed ml-9">
                Unggah berkas tugas kamu di bawah ini (bisa berupa dokumen, gambar, proyek, atau rekam kamera langsung). Status pengumpulan akan diperbarui secara otomatis.
              </p>
            </div>

            {/* Hidden Input Elements */}
            <input
              type="file"
              ref={fileInputRef}
              accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.jpg,.jpeg,.png,.zip,.rar"
              onChange={handleFileChange}
              multiple
              className="hidden"
            />
            <input
              type="file"
              ref={cameraInputRef}
              accept="image/*"
              capture="environment"
              onChange={handleFileChange}
              className="hidden"
            />

            {/* Drag & Drop Dropzone Area */}
            <div
              onClick={() => fileInputRef.current?.click()}
              onDragOver={(e) => { e.preventDefault(); e.stopPropagation(); }}
              onDrop={(e) => {
                e.preventDefault();
                e.stopPropagation();
                if (e.dataTransfer.files && e.dataTransfer.files.length > 0) {
                  handleFileChange({ target: { files: e.dataTransfer.files } });
                }
              }}
              className="border-2 border-dashed border-slate-200 hover:border-blue-500 hover:bg-blue-50/20 transition-all rounded-2xl p-8 sm:p-10 flex flex-col items-center justify-center text-center cursor-pointer relative gap-2 group"
            >
              <div className="w-14 h-14 rounded-full bg-blue-50 group-hover:bg-blue-100 flex items-center justify-center transition-colors">
                <Icons.CloudUpload className="w-7 h-7 text-blue-600" />
              </div>
              
              <div className="flex flex-col gap-0.5">
                <span className="font-bold text-sm text-slate-900 group-hover:text-blue-600 transition-colors">
                  Klik untuk mengunggah file
                </span>
                <span className="text-xs text-slate-500">
                  atau drag & drop file di sini
                </span>
              </div>

              <div className="mt-2 bg-slate-50 border border-slate-200 rounded-xl px-4 py-2 text-[11px] text-slate-600 flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-3">
                <span>Format diizinkan: <strong className="text-slate-800">PDF, DOCX, PPTX, XLSX, JPG, PNG, ZIP</strong></span>
                <span className="hidden sm:inline text-slate-300">|</span>
                <span>Ukuran maksimal: <strong className="text-slate-800">5 MB</strong></span>
              </div>

              {/* Bottom Right Camera Quick Action */}
              <button
                type="button"
                onClick={(e) => {
                  e.stopPropagation();
                  cameraInputRef.current?.click();
                }}
                className="mt-2 sm:mt-0 sm:absolute sm:bottom-4 sm:right-4 bg-blue-50 hover:bg-blue-100 text-blue-600 border border-blue-200 px-3 py-1.5 rounded-lg flex items-center gap-1.5 text-xs font-semibold shadow-2xs transition-colors cursor-pointer"
              >
                <Icons.Camera className="w-4 h-4 text-blue-600" />
                <span>Ambil Foto / Gambar dari Kamera</span>
              </button>
            </div>

            {fileError && (
              <div className="bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold px-4 py-3 rounded-xl flex items-center justify-between gap-2">
                <span>{fileError}</span>
                <button type="button" onClick={() => setFileError(null)} className="text-rose-500 hover:text-rose-700 font-bold cursor-pointer">&times;</button>
              </div>
            )}

            {/* LIST OF UPLOADED FILES */}
            {submittedFiles.length > 0 && (
              <div className="flex flex-col gap-3 pt-2">
                {submittedFiles.map((file) => (
                  <div
                    key={file.id}
                    className="p-3.5 bg-slate-50 border border-slate-200 rounded-xl flex items-center justify-between gap-4 hover:border-slate-300 transition-colors"
                  >
                    {/* Left: Icon & Name */}
                    <div className="flex items-center gap-3 min-w-0">
                      {/* File Icon Badge */}
                      <div className={`w-9 h-9 rounded-lg flex items-center justify-center text-[10px] font-mono font-bold shrink-0 ${
                        file.type === 'pdf' ? 'bg-red-500 text-white' : (file.type === 'jpg' || file.type === 'png' ? 'bg-emerald-600 text-white' : 'bg-blue-600 text-white')
                      }`}>
                        {file.type ? file.type.toUpperCase() : 'FILE'}
                      </div>

                      <div className="flex flex-col min-w-0">
                        <span className="text-xs font-bold text-slate-900 truncate">
                          {file.name}
                        </span>
                        <span className="text-[11px] text-slate-500">
                          {file.size} • {file.uploadTime}
                        </span>
                      </div>
                    </div>

                    {/* Right: Thumbnail (if any), Actions & Status */}
                    <div className="flex items-center gap-2.5 shrink-0">
                      {/* Image Thumbnail (matching image_64.png item 2) */}
                      {file.thumbnail && (
                        <img
                          src={file.thumbnail}
                          alt="Thumbnail preview"
                          className="h-9 w-12 rounded object-cover border border-slate-200"
                        />
                      )}

                      {/* File Valid Badge */}
                      <div className="bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs px-2.5 py-1 rounded-lg flex items-center gap-1 font-semibold">
                        <Icons.Check className="w-3.5 h-3.5 text-emerald-600" />
                        <span>File Valid</span>
                      </div>

                      {/* Hapus Button */}
                      <button
                        type="button"
                        onClick={() => handleRemoveFile(file.id)}
                        className="text-red-500 bg-red-50 hover:bg-red-100 border border-red-200 px-3 py-1 rounded-lg flex items-center gap-1 text-xs font-semibold transition-colors cursor-pointer"
                      >
                        <Icons.Trash className="w-3.5 h-3.5 text-red-500" />
                        <span>Hapus</span>
                      </button>
                    </div>
                  </div>
                ))}
              </div>
            )}

            {/* ACTION BUTTON: Submit */}
            <div className="pt-2">
              <button
                type="button"
                onClick={handleSubmit}
                disabled={isSubmitting}
                className={`w-full font-bold py-3.5 rounded-xl flex items-center justify-center gap-2 text-sm shadow-md transition-all cursor-pointer ${
                  isSubmittedSuccess 
                    ? 'bg-emerald-600 hover:bg-emerald-700 text-white'
                    : 'bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white shadow-blue-500/20'
                }`}
              >
                {isSubmitting ? (
                  <span>Mengirim Berkas Tugas...</span>
                ) : isSubmittedSuccess ? (
                  <>
                    <Icons.Check className="w-4 h-4 text-white" />
                    <span>Tugas Berhasil Dikumpulkan (Kirim Ulang jika Perlu)</span>
                  </>
                ) : (
                  <>
                    <Icons.PaperAirplane className="w-4 h-4 text-white" />
                    <span>Kirim dan Kumpulkan Tugas</span>
                  </>
                )}
              </button>
            </div>

          </div>

        </main>

      </div>
    </div>
  );
}

const root = ReactDOM.createRoot(document.getElementById('root'));
root.render(<TaskSubmissionDetailApp />);
    </script>
    @endverbatim
</body>
</html>
