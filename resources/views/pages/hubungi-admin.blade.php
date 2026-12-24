<!DOCTYPE html>
<html lang="id" class="bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Hubungi Admin - SMK Mutuharjo E-Learning</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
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

    <!-- React 18 & Babel UMD -->
    <script crossorigin src="https://unpkg.com/react@18/umd/react.production.min.js"></script>
    <script crossorigin src="https://unpkg.com/react-dom@18/umd/react-dom.production.min.js"></script>
    <script crossorigin src="https://unpkg.com/@babel/standalone/babel.min.js"></script>

    @include('partials.animations')
    <style>
        html, body {
            height: auto !important;
            overflow: visible !important;
        }
    </style>
</head>
<body class="bg-slate-50 font-sans antialiased text-slate-800 min-h-screen">
    <div id="root"></div>

    <script>
        window.__APP_ROUTES__ = {
            home: {!! json_encode(route('home')) !!},
            login: {!! json_encode(route('login')) !!},
            logout: {!! json_encode(route('logout')) !!},
            storeReport: {!! json_encode(route('bantuan.hubungi-admin.store')) !!},
            profile: {!! json_encode(
                Auth::check()
                    ? (Auth::user()->hasRole([\App\Domain\Identity\Enums\RoleEnum::SUPER_ADMIN, \App\Domain\Identity\Enums\RoleEnum::SCHOOL_ADMIN, 'super_admin', 'school_admin']) ? route('admin.profile')
                        : (Auth::user()->hasRole([\App\Domain\Identity\Enums\RoleEnum::TEACHER, \App\Domain\Identity\Enums\RoleEnum::HOMEROOM_TEACHER, 'teacher', 'homeroom_teacher', 'guru', 'wali_kelas']) ? route('guru.profil')
                        : (Auth::user()->hasRole([\App\Domain\Identity\Enums\RoleEnum::PARENT, 'parent', 'orang_tua', 'wali']) ? route('wali.profile')
                        : (Auth::user()->hasRole([\App\Domain\Identity\Enums\RoleEnum::PRINCIPAL, 'principal']) ? route('principal.dashboard')
                        : route('profile')))))
                    : route('login')
            ) !!},
            dashboardUrl: {!! json_encode(
                Auth::check()
                    ? (Auth::user()->hasRole([\App\Domain\Identity\Enums\RoleEnum::STUDENT, 'siswa']) ? route('siswa.beranda')
                        : (Auth::user()->hasRole([\App\Domain\Identity\Enums\RoleEnum::TEACHER, \App\Domain\Identity\Enums\RoleEnum::HOMEROOM_TEACHER, 'teacher', 'homeroom_teacher', 'guru', 'wali_kelas']) ? route('guru.dashboard')
                        : (Auth::user()->hasRole([\App\Domain\Identity\Enums\RoleEnum::SUPER_ADMIN, \App\Domain\Identity\Enums\RoleEnum::SCHOOL_ADMIN, 'super_admin', 'school_admin']) ? route('admin.dashboard')
                        : (Auth::user()->hasRole([\App\Domain\Identity\Enums\RoleEnum::PARENT, 'parent', 'orang_tua', 'wali']) ? route('wali.dashboard')
                        : (Auth::user()->hasRole([\App\Domain\Identity\Enums\RoleEnum::PRINCIPAL, 'principal']) ? route('principal.dashboard')
                        : route('home'))))))
                    : route('login')
            ) !!}
        };

        window.__AUTH_USER__ = {
            isLoggedIn: {{ Auth::check() ? 'true' : 'false' }},
            isTeacher: {{ Auth::check() && Auth::user()->hasRole([\App\Domain\Identity\Enums\RoleEnum::TEACHER, \App\Domain\Identity\Enums\RoleEnum::HOMEROOM_TEACHER, 'teacher', 'homeroom_teacher', 'guru', 'wali_kelas']) ? 'true' : 'false' }},
            name: {!! json_encode(Auth::check() ? (Auth::user()->name ?? 'Siswa') : 'Siswa') !!},
            username: {!! json_encode(Auth::check() ? (Auth::user()->username ?? 'siswa') : 'siswa') !!},
            role: {!! json_encode(Auth::check() && Auth::user()->roles->first() ? Auth::user()->roles->first()->name : 'Siswa') !!},
            avatarGender: {!! json_encode(
                (Auth::check() && (
                    Auth::user()->gender === 'P' ||
                    optional(Auth::user()->studentProfile)->gender === 'P' ||
                    optional(Auth::user()->teacherProfile)->gender === 'P'
                )) ? 'cewe' : 'cowo'
            ) !!},
            avatarStorageKey: {!! json_encode(Auth::check() ? ('smk_mutuharjo_avatar_v2_user_' . Auth::id()) : 'smk_mutuharjo_avatar_v2') !!}
        };
    </script>

    @verbatim
    <script type="text/babel">
const { useState, useRef, useEffect } = React;

const MotionCard = window.MotionCard || (({ children, className = '', ...props }) => (
  <div className={className} {...props}>{children}</div>
));

const AnimatedHeading = window.AnimatedHeading || (({ text = '', as = 'h2', className = '', ...props }) => {
  const Comp = as;
  return <Comp className={className} {...props}>{text}</Comp>;
});

// =========================================================
// RAW INLINE SVG ICONS (Zero External Icon Library)
// =========================================================
const Icons = {
  ArrowLeft: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2.2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
    </svg>
  ),
  ChevronDown: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M19 9l-7 7-7-7" />
    </svg>
  ),
  ChevronRight: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M9 5l7 7-7 7" />
    </svg>
  ),
  PaperPlane: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
    </svg>
  ),
  PaperClip: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
    </svg>
  ),
  DocumentText: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
    </svg>
  ),
  Check: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2.5}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M5 13l4 4L19 7" />
    </svg>
  ),
  UserCircle: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
    </svg>
  ),
  Home: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
    </svg>
  ),
  Logout: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
    </svg>
  )
};

// =========================================================
// MASKOT BURUNG HANTU 3D BERTOGA (CRISP VECTOR INLINE SVG)
// =========================================================
function OwlSupportMascot() {
  return (
    <svg viewBox="0 0 320 205" fill="none" xmlns="http://www.w3.org/2000/svg" className="w-64 sm:w-72 h-auto shrink-0 select-none pointer-events-none">
      <defs>
        <radialGradient id="owlHeadGrad" cx="45%" cy="35%" r="65%">
          <stop offset="0%" stopColor="#8AA7FA" />
          <stop offset="65%" stopColor="#6284EB" />
          <stop offset="100%" stopColor="#4665D1" />
        </radialGradient>
        <radialGradient id="owlFaceGrad" cx="50%" cy="40%" r="60%">
          <stop offset="0%" stopColor="#FFF7F0" />
          <stop offset="75%" stopColor="#FCE7D6" />
          <stop offset="100%" stopColor="#F3CEB6" />
        </radialGradient>
        <linearGradient id="gownGrad" x1="0" y1="0" x2="1" y2="1">
          <stop offset="0%" stopColor="#4A5A8C" />
          <stop offset="60%" stopColor="#35426D" />
          <stop offset="100%" stopColor="#252F52" />
        </linearGradient>
        <linearGradient id="capGrad" x1="0" y1="0" x2="1" y2="1">
          <stop offset="0%" stopColor="#586797" />
          <stop offset="100%" stopColor="#2D3759" />
        </linearGradient>
        <linearGradient id="bubbleGrad" x1="0" y1="0" x2="0" y2="1">
          <stop offset="0%" stopColor="#5291FF" />
          <stop offset="100%" stopColor="#1D5CE0" />
        </linearGradient>
        <linearGradient id="tasselGrad" x1="0" y1="0" x2="0" y2="1">
          <stop offset="0%" stopColor="#FDE047" />
          <stop offset="100%" stopColor="#EAB308" />
        </linearGradient>
      </defs>

      {/* Soft Translucent Circle Backdrop */}
      <circle cx="195" cy="110" r="82" fill="#BFDBFE" fillOpacity="0.35" />

      {/* Left Light Blue Leaves */}
      <g opacity="0.85">
        <path d="M112 198 C108 175, 100 155, 90 138" stroke="#7EB8FA" strokeWidth="2.5" strokeLinecap="round" />
        <ellipse cx="90" cy="138" rx="6" ry="12" transform="rotate(-22 90 138)" fill="#93C5FD" />
        <ellipse cx="107" cy="152" rx="6" ry="12" transform="rotate(35 107 152)" fill="#7EB8FA" />
        <ellipse cx="93" cy="166" rx="6" ry="11" transform="rotate(-40 93 166)" fill="#93C5FD" />
        <ellipse cx="114" cy="176" rx="6" ry="11" transform="rotate(32 114 176)" fill="#93C5FD" />
      </g>

      {/* Right Light Blue Leaves */}
      <g opacity="0.85">
        <path d="M272 198 C275 168, 282 142, 294 116" stroke="#7EB8FA" strokeWidth="2.5" strokeLinecap="round" />
        <ellipse cx="294" cy="116" rx="6.5" ry="13" transform="rotate(20 294 116)" fill="#93C5FD" />
        <ellipse cx="274" cy="132" rx="6.5" ry="12.5" transform="rotate(-35 274 132)" fill="#7EB8FA" />
        <ellipse cx="293" cy="148" rx="6.5" ry="12.5" transform="rotate(38 293 148)" fill="#93C5FD" />
        <ellipse cx="271" cy="164" rx="6" ry="11.5" transform="rotate(-35 271 164)" fill="#93C5FD" />
        <ellipse cx="288" cy="178" rx="6" ry="11" transform="rotate(35 288 178)" fill="#7EB8FA" />
      </g>

      {/* 3D Blue Speech Bubble (Left) */}
      <g>
        <rect x="28" y="62" width="66" height="44" rx="20" fill="url(#bubbleGrad)" />
        <path d="M74 103 L88 112 L84 96 Z" fill="#1D5CE0" />
        {/* Gloss highlight */}
        <path d="M40 68 H78" stroke="#93C5FD" strokeWidth="2.5" strokeLinecap="round" strokeOpacity="0.6" />
        {/* Three White Dots */}
        <circle cx="48" cy="84" r="4.2" fill="#FFFFFF" />
        <circle cx="61" cy="84" r="4.2" fill="#FFFFFF" />
        <circle cx="74" cy="84" r="4.2" fill="#FFFFFF" />
      </g>

      {/* Ground Shadow */}
      <ellipse cx="195" cy="193" rx="46" ry="7" fill="#64748B" fillOpacity="0.16" />

      {/* Orange Feet */}
      <g>
        <ellipse cx="174" cy="187" rx="13" ry="6" fill="#F59E0B" />
        <ellipse cx="168" cy="187" rx="4" ry="5" fill="#FBBF24" />
        <ellipse cx="174" cy="188" rx="4" ry="5" fill="#FBBF24" />
        <ellipse cx="180" cy="187" rx="4" ry="5" fill="#FBBF24" />

        <ellipse cx="216" cy="187" rx="13" ry="6" fill="#F59E0B" />
        <ellipse cx="210" cy="187" rx="4" ry="5" fill="#FBBF24" />
        <ellipse cx="216" cy="188" rx="4" ry="5" fill="#FBBF24" />
        <ellipse cx="222" cy="187" rx="4" ry="5" fill="#FBBF24" />
      </g>

      {/* Right Wing Pointing Left Toward Speech Bubble */}
      <path d="M150 138 C132 136, 114 126, 106 116 C103 112, 108 107, 116 110 C124 113, 138 118, 152 124 Z" fill="url(#owlHeadGrad)" />
      <path d="M110 113 C118 114, 128 118, 136 122" stroke="#93C5FD" strokeWidth="1.5" strokeLinecap="round" strokeOpacity="0.6" />

      {/* Graduation Gown Body */}
      <path d="M152 118 C144 138, 138 164, 146 182 C164 188, 226 188, 244 182 C252 164, 246 138, 238 118 Z" fill="url(#gownGrad)" />

      {/* Gown Royal Blue V-Collar & Front Stole */}
      <path d="M160 118 L195 148 L230 118 L220 114 L195 136 L170 114 Z" fill="#3B82F6" />
      <rect x="188" y="140" width="6" height="44" rx="2" fill="#2563EB" />
      <rect x="196" y="140" width="6" height="44" rx="2" fill="#3B82F6" />

      {/* Gown Sleeves & Tucked Left Wing */}
      <path d="M234 124 C248 134, 255 150, 248 162 C241 167, 226 164, 222 152 Z" fill="#2E3A63" />
      <path d="M225 144 C216 146, 212 157, 218 164 C224 170, 236 167, 237 156 C238 148, 232 143, 225 144 Z" fill="url(#owlHeadGrad)" />

      {/* Owl Head */}
      {/* Cute Ear Tufts */}
      <path d="M148 56 L142 39 L160 47 Z" fill="#5A7CE6" />
      <path d="M242 56 L248 39 L230 47 Z" fill="#5A7CE6" />
      {/* Main Round Head */}
      <ellipse cx="195" cy="84" rx="52" ry="44" fill="url(#owlHeadGrad)" />

      {/* Heart-Shaped Cream Face */}
      <path d="M195 62 C180 46, 152 54, 152 82 C152 108, 174 120, 195 120 C216 120, 238 108, 238 82 C238 54, 210 46, 195 62 Z" fill="url(#owlFaceGrad)" />

      {/* Soft Rosy Cheeks */}
      <ellipse cx="163" cy="96" rx="7" ry="4" fill="#FDA4AF" fillOpacity="0.45" />
      <ellipse cx="227" cy="96" rx="7" ry="4" fill="#FDA4AF" fillOpacity="0.45" />

      {/* Big Glossy Eyes */}
      <g>
        {/* Left Eye */}
        <circle cx="173" cy="82" r="14" fill="#FFFFFF" />
        <circle cx="174" cy="82" r="11" fill="#1E2952" />
        <circle cx="170" cy="77" r="3.8" fill="#FFFFFF" />
        <circle cx="179" cy="86" r="1.8" fill="#FFFFFF" fillOpacity="0.7" />
        {/* Right Eye */}
        <circle cx="217" cy="82" r="14" fill="#FFFFFF" />
        <circle cx="216" cy="82" r="11" fill="#1E2952" />
        <circle cx="212" cy="77" r="3.8" fill="#FFFFFF" />
        <circle cx="221" cy="86" r="1.8" fill="#FFFFFF" fillOpacity="0.7" />
      </g>

      {/* Cute Open Orange Beak */}
      <path d="M189 86 Q195 82 201 86 L195 99 Z" fill="#F97316" />
      <path d="M191 88 Q195 85 199 88 L195 96 Z" fill="#EA580C" />
      <path d="M192 92 Q195 96 198 92" stroke="#FB7185" strokeWidth="1.5" strokeLinecap="round" fill="none" />

      {/* Graduation Cap */}
      <g>
        {/* Cap Skull Base */}
        <path d="M158 46 C158 34, 232 34, 232 46 L228 56 C210 62, 180 62, 162 56 Z" fill="#2D3759" />
        {/* Cap Top Board */}
        <polygon points="195,12 246,31 195,48 144,31" fill="url(#capGrad)" stroke="#64748B" strokeOpacity="0.3" strokeWidth="1" />
        {/* Center Button */}
        <ellipse cx="195" cy="30" rx="4.5" ry="2.5" fill="#FACC15" />
        {/* Gold Tassel */}
        <path d="M195 30 Q228 32 232 48 L232 62" stroke="#FACC15" strokeWidth="3" strokeLinecap="round" fill="none" />
        <path d="M227 62 L237 62 L239 76 C235 78, 229 78, 225 76 Z" fill="url(#tasselGrad)" />
      </g>
    </svg>
  );
}

// =========================================================
// DATA AWAL RIWAYAT LAPORAN
// =========================================================
const INITIAL_REPORTS = [
  {
    id: 1,
    kategori: 'Tidak Bisa Membuka Materi',
    subjek: 'Tidak bisa membuka materi',
    pesan: 'Saat saya mencoba membuka modul PDF Pemrograman Web Pertemuan 4, halaman hanya menampilkan loading terus menerus dan file tidak terbuka.',
    tanggal: '20 Jan 2025, 10:24',
    status: 'Diproses',
    lampiran: 'screenshot-error-materi.png',
    balasan: 'Laporan Anda sedang diperiksa oleh tim IT / Admin Sekolah. Kami sedang mengecek izin akses berkas pada modul tersebut.'
  },
  {
    id: 2,
    kategori: 'Kendala Akun & Login',
    subjek: 'Kendala masuk akun',
    pesan: 'Saya lupa kata sandi akun siswa dan saat mencoba login muncul pesan kredensial tidak valid.',
    tanggal: '15 Jan 2025, 14:08',
    status: 'Selesai',
    lampiran: null,
    balasan: 'Password akun Anda telah di-reset oleh Admin Sekolah. Silakan login kembali menggunakan kata sandi sementara yang dikirim ke wali kelas Anda.'
  }
];

function HubungiAdminApp() {
  const routes = window.__APP_ROUTES__ || {};
  const authUser = window.__AUTH_USER__ || { isLoggedIn: false, name: 'Siswa', username: 'siswa', role: 'Siswa' };
  const isFemaleAvatar = authUser.avatarGender === 'cewe';
  const isFemaleTeacherAvatar = Boolean(authUser.isTeacher && isFemaleAvatar);
  const isMaleTeacherAvatar = Boolean(authUser.isTeacher && !isFemaleAvatar);
  const avatarStorageKey = authUser.avatarStorageKey || 'smk_mutuharjo_avatar_v2';

  const [savedAvatar, setSavedAvatar] = useState(() => {
    try {
      return JSON.parse(localStorage.getItem(avatarStorageKey) || 'null') || {};
    } catch (e) {
      return {};
    }
  });

  const avatarHairMap = isFemaleAvatar ? {
    'hijab-1': '/assets/avatars/cewe/hijab/Figur dasar bersyal dengan bendera-4.png',
    'hijab-2': '/assets/avatars/cewe/hijab/Figur Crisscross terisolasi dengan bendera dan saku-2.png',
    'hijab-3': '/assets/avatars/cewe/hijab/Figur Turki bersyal dengan bendera-1.png',
    'hijab-4': '/assets/avatars/cewe/hijab/Figur Loose bersyal dengan saku tersembunyi-3.png',
  } : isMaleTeacherAvatar ? {
    'belah-samping': '/assets/avatars/guru-cowo/rambut/Rambut belah samping klasik hitam-1.png',
    'crew-cut': '/assets/avatars/guru-cowo/rambut/Rambut crew cut hitam bertekstur-2.png',
    'quiff': '/assets/avatars/guru-cowo/rambut/Rambut quiff pendek cokelat gelap-3.png',
    'bergelombang': '/assets/avatars/guru-cowo/rambut/Rambut bergelombang sapuan samping beruban-4.png',
  } : {
    'belah-samping': '/assets/avatars/cowo/rambut/rambut-belah-samping.png',
    'belah-tengah': '/assets/avatars/cowo/rambut/rambut-belah-tengah.png',
    'keriting': '/assets/avatars/cowo/rambut/rambut-keriting.png',
    'poni-pendek': '/assets/avatars/cowo/rambut/rambut-poni-pendek.png',
  };
  const avatarExprMap = isFemaleTeacherAvatar ? {
    'senyum': '/assets/avatars/guru-cewe/asset wajah guru cewe/ekspresi-ibu-muda-senyum.png',
    'tertawa': '/assets/avatars/guru-cewe/asset wajah guru cewe/ekspresi-ibu-muda-tertawa.png',
  } : isFemaleAvatar ? {
    'senyum': '/assets/avatars/cewe/ekspresi/ekspresi-siswi-senyum.png',
    'tertawa': '/assets/avatars/cewe/ekspresi/ekspresi-siswi-tertawa.png',
    'kaget': '/assets/avatars/cewe/ekspresi/ekspresi-siswi-kaget.png',
    'khawatir': '/assets/avatars/cewe/ekspresi/ekspresi-siswi-khawatir.png',
  } : isMaleTeacherAvatar ? {
    'senyum': '/assets/avatars/guru-cowo/ekspresi/ekspresi-guru-senyum.png',
    'tertawa': '/assets/avatars/guru-cowo/ekspresi/ekspresi-guru-tertawa.png',
    'kaget': '/assets/avatars/guru-cowo/ekspresi/ekspresi-guru-kaget.png',
    'serius': '/assets/avatars/guru-cowo/ekspresi/ekspresi-guru-serius.png',
  } : {
    'senyum': '/assets/avatars/cowo/ekspresi/ekspresi-senyum.png',
    'tertawa': '/assets/avatars/cowo/ekspresi/ekspresi-tertawa.png',
    'kaget': '/assets/avatars/cowo/ekspresi/ekspresi-kaget.png',
    'khawatir': '/assets/avatars/cowo/ekspresi/ekspresi-khawatir.png',
  };
  const avatarGlassesMap = isFemaleAvatar ? {
    'oval-rosegold': '/assets/avatars/cewe/kacamata/Bingkai kacamata oval rose gold transparan-1.png',
    'bulat-lilac': '/assets/avatars/cewe/kacamata/Kacamata bulat lilac transparan-2.png',
    'cateye-plum': '/assets/avatars/cewe/kacamata/Kacamata cat-eye plum gelap transparan-3.png',
    'pink-transparan': '/assets/avatars/cewe/kacamata/Bingkai kacamata merah muda transparan-4.png',
  } : {
    'bulat-hitam': '/assets/avatars/cowo/kacamata/kacamata-bulat-hitam.png',
    'kotak-abu': '/assets/avatars/cowo/kacamata/kacamata-kotak-abu.png',
    'kotak-amber': '/assets/avatars/cowo/kacamata/kacamata-kotak-amber.png',
    'oval-biru': '/assets/avatars/cowo/kacamata/kacamata-oval-biru.png',
  };

  const teacherHairStyleMap = {
    'belah-samping': { width: '52%', left: '24.15%', top: '-5.4%' },
    'crew-cut': { width: '46.8%', left: '26.6%', top: '-1.8%' },
    'quiff': { width: '62%', left: '19.05%', top: '-2.2%' },
    'bergelombang': { width: '55.5%', left: '22.3%', top: '-0.6%' },
  };
  const teacherExprStyleMap = {
    'senyum': { width: '28%', left: '35.45%', top: '15%' },
    'tertawa': { width: '28%', left: '36.72%', top: '15%' },
    'kaget': { width: '28%', left: '36.72%', top: '16.8%' },
    'serius': { width: '28%', left: '35.45%', top: '16.2%' },
  };
  const avatarBaseSrc = isFemaleAvatar ? '/assets/avatars/cewe/base.png' : isMaleTeacherAvatar ? '/assets/avatars/guru-cowo/base.png' : '/assets/avatars/cowo/base.png';
  const avatarExprSrc = avatarExprMap[savedAvatar.expr] || avatarExprMap['senyum'];
  const avatarHairSrc = avatarHairMap[savedAvatar.hair] || (isFemaleAvatar ? avatarHairMap['hijab-1'] : avatarHairMap['belah-samping']);
  const avatarHairStyle = isFemaleAvatar
    ? { width: '68%', left: '16.35%', top: '1%', maxWidth: 'none', height: 'auto' }
    : isMaleTeacherAvatar
    ? (teacherHairStyleMap[savedAvatar.hair] || teacherHairStyleMap['belah-samping'])
    : { width: '52%', left: savedAvatar.hair === 'keriting' ? '25.5%' : '24%', top: '-12.5%', filter: 'drop-shadow(0 2px 3px rgba(0,0,0,0.18))' };
  const avatarExprStyle = isFemaleAvatar
    ? { width: '26.5%', left: '36.8%', top: '14.2%' }
    : isMaleTeacherAvatar
    ? (teacherExprStyleMap[savedAvatar.expr] || teacherExprStyleMap['senyum'])
    : { width: '28%', left: '35.5%', top: '14%' };
  const avatarGlassesStyle = isFemaleAvatar
    ? { width: '30.5%', left: '34.85%', top: '10.6%' }
    : isMaleTeacherAvatar
    ? { width: '31%', left: '34.5%', top: '12.2%' }
    : { width: '35%', left: '31.2%', top: '10.2%', filter: 'drop-shadow(0 1px 2px rgba(0,0,0,0.22))' };
  const avatarGlassesSrc = (savedAvatar.glasses && savedAvatar.glasses !== 'none') ? avatarGlassesMap[savedAvatar.glasses] : null;

  const [kategori, setKategori] = useState('');
  const [identitas, setIdentitas] = useState('');
  const [namaLengkap, setNamaLengkap] = useState('');
  const [kategoriDropdownOpen, setKategoriDropdownOpen] = useState(false);
  const [subjek, setSubjek] = useState('');
  const [pesan, setPesan] = useState('');
  const [attachments, setAttachments] = useState([]);
  const [attachmentError, setAttachmentError] = useState(null);
  const [isSubmitting, setIsSubmitting] = useState(false);

  const [reports, setReports] = useState(INITIAL_REPORTS);
  const [selectedReport, setSelectedReport] = useState(null);
  const [dropdownOpen, setDropdownOpen] = useState(false);
  const [toastMessage, setToastMessage] = useState(null);
  const [formError, setFormError] = useState(null);

  const fileInputRef = useRef(null);
  const dropdownRef = useRef(null);
  const kategoriDropdownRef = useRef(null);

  const CATEGORY_OPTIONS = [
    'Kendala Akun & Login',
    'Tidak Bisa Membuka Materi',
    'Masalah Pengumpulan Tugas',
    'Error / Bug Sistem',
    'Lainnya',
  ];

  useEffect(() => {
    const handleOutsideAndEsc = (e) => {
      if (e.type === 'keydown' && e.key === 'Escape') {
        setKategoriDropdownOpen(false);
        return;
      }
      if (e.type === 'mousedown' && kategoriDropdownRef.current && !kategoriDropdownRef.current.contains(e.target)) {
        setKategoriDropdownOpen(false);
      }
    };
    document.addEventListener('mousedown', handleOutsideAndEsc);
    document.addEventListener('keydown', handleOutsideAndEsc);
    return () => {
      document.removeEventListener('mousedown', handleOutsideAndEsc);
      document.removeEventListener('keydown', handleOutsideAndEsc);
    };
  }, []);

  useEffect(() => {
    // Nonaktifkan Lenis wheel interception di halaman ini agar pinch-zoom & scroll native selalu mulus
    if (window.__GLOBAL_LENIS__ && typeof window.__GLOBAL_LENIS__.destroy === 'function') {
      window.__GLOBAL_LENIS__.destroy();
      window.__GLOBAL_LENIS__ = null;
    }

    const syncScroll = () => {
      if (typeof window.ScrollTrigger !== 'undefined') {
        window.ScrollTrigger.refresh();
      }
    };

    const timer = setTimeout(syncScroll, 100);
    window.addEventListener('resize', syncScroll);

    const handleClickOutside = (e) => {
      if (dropdownRef.current && !dropdownRef.current.contains(e.target)) {
        setDropdownOpen(false);
      }
    };
    document.addEventListener('mousedown', handleClickOutside);
    return () => {
      clearTimeout(timer);
      window.removeEventListener('resize', syncScroll);
      document.removeEventListener('mousedown', handleClickOutside);
    };
  }, []);

  const showToast = (msg) => {
    setToastMessage(msg);
    setTimeout(() => setToastMessage(null), 4000);
  };

  const getInitials = (name) => {
    if (!name) return 'S';
    const parts = name.trim().split(/\s+/);
    if (parts.length >= 2) return (parts[0][0] + parts[1][0]).toUpperCase();
    return name.substring(0, 2).toUpperCase();
  };

  const ALLOWED_EXTS = ['jpg', 'jpeg', 'png', 'webp', 'pdf'];
  const ALLOWED_MIMES = ['image/jpeg', 'image/png', 'image/webp', 'application/pdf'];
  const DANGEROUS_SEGMENTS = ['php', 'php3', 'php4', 'php5', 'phtml', 'phar', 'exe', 'bat', 'cmd', 'com', 'msi', 'dll', 'scr', 'sh', 'bash', 'ps1', 'vbs', 'vbe', 'js', 'mjs', 'jse', 'svg', 'html', 'htm', 'hta', 'jar', 'zip', 'rar', '7z', 'tar', 'gz', 'docm', 'xlsm', 'pptm', 'dotm', 'xltm'];
  const MAX_FILE_SIZE_BYTES = 2 * 1024 * 1024;
  const MAX_ATTACHMENTS = 3;

  const handleFileChange = (e) => {
    setAttachmentError(null);
    const selectedFiles = Array.from(e.target.files || []);
    if (selectedFiles.length === 0) return;

    if (attachments.length + selectedFiles.length > MAX_ATTACHMENTS) {
      setAttachmentError(`Maksimal ${MAX_ATTACHMENTS} berkas lampiran yang dapat diunggah.`);
      if (fileInputRef.current) fileInputRef.current.value = '';
      return;
    }

    const validToAdd = [];
    for (const file of selectedFiles) {
      const fileNameLower = file.name.toLowerCase();
      const parts = fileNameLower.split('.');
      const ext = parts.length > 1 ? parts[parts.length - 1] : '';

      if (!ALLOWED_EXTS.includes(ext) || (file.type && !ALLOWED_MIMES.includes(file.type))) {
        setAttachmentError(`Berkas "${file.name}" ditolak. Hanya format JPG, PNG, WEBP, atau PDF yang diizinkan.`);
        if (fileInputRef.current) fileInputRef.current.value = '';
        return;
      }

      if (parts.length > 2) {
        const innerSegments = parts.slice(0, -1);
        if (innerSegments.some((seg) => DANGEROUS_SEGMENTS.includes(seg.trim()))) {
          setAttachmentError(`Berkas "${file.name}" ditolak karena terindikasi ekstensi ganda berbahaya.`);
          if (fileInputRef.current) fileInputRef.current.value = '';
          return;
        }
      }

      if (file.size > MAX_FILE_SIZE_BYTES) {
        setAttachmentError(`Berkas "${file.name}" melebihi batas maksimal 2 MB per file.`);
        if (fileInputRef.current) fileInputRef.current.value = '';
        return;
      }

      validToAdd.push(file);
    }

    setAttachments((prev) => [...prev, ...validToAdd]);
    if (fileInputRef.current) fileInputRef.current.value = '';
  };

  const handleRemoveAttachment = (indexToRemove) => {
    setAttachmentError(null);
    setAttachments((prev) => prev.filter((_, idx) => idx !== indexToRemove));
    if (fileInputRef.current) fileInputRef.current.value = '';
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    setFormError(null);

    if (!authUser.isLoggedIn) {
      if (!identitas.trim() || !namaLengkap.trim()) {
        setFormError('Wajib mengisi NISN / NIP-NBM / Email terdaftar beserta Nama Lengkap untuk verifikasi akun.');
        return;
      }
    }
    if (!kategori) {
      setFormError('Silakan pilih kategori kendala terlebih dahulu.');
      return;
    }
    if (!subjek.trim()) {
      setFormError('Subjek laporan wajib diisi.');
      return;
    }
    if (!pesan.trim()) {
      setFormError('Silakan ceritakan kendala yang Anda alami pada kolom pesan.');
      return;
    }

    setIsSubmitting(true);

    const now = new Date();
    const formattedDate = now.toLocaleDateString('id-ID', {
      day: '2-digit',
      month: 'short',
      year: 'numeric'
    }) + ', ' + now.toLocaleTimeString('id-ID', {
      hour: '2-digit',
      minute: '2-digit'
    }).replace('.', ':');

    try {
      const formData = new FormData();
      if (!authUser.isLoggedIn) {
        formData.append('identitas', identitas.trim());
        formData.append('nama_lengkap', namaLengkap.trim());
      }
      formData.append('kategori', kategori);
      formData.append('subjek', subjek.trim());
      formData.append('pesan', pesan.trim());
      attachments.forEach((file) => {
        formData.append('attachments[]', file);
      });

      const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

      const res = await fetch(routes.storeReport || '/hubungi-admin', {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': csrfToken,
          'Accept': 'application/json'
        },
        body: formData
      });

      const json = await res.json().catch(() => null);

      if (!res.ok) {
        const firstErr = json?.errors ? Object.values(json.errors).flat()[0] : null;
        setFormError(firstErr || json?.message || 'Gagal mengirim laporan. Periksa kembali isian dan lampiran Anda.');
        setIsSubmitting(false);
        return;
      }

      let newItem = {
        id: Date.now(),
        kategori,
        subjek: subjek.trim(),
        pesan: pesan.trim(),
        tanggal: formattedDate,
        status: 'Diproses',
        lampiran: attachments.length > 0 ? attachments.map((f) => f.name).join(', ') : null,
        balasan: 'Laporan Anda telah diterima oleh sistem dan sedang diteruskan kepada Admin Sekolah untuk ditindaklanjuti.'
      };

      if (json?.data) {
        newItem = { ...newItem, ...json.data };
      }

      setReports((prev) => [newItem, ...prev]);
      setKategori('');
      setSubjek('');
      setPesan('');
      setAttachments([]);
      setAttachmentError(null);
      if (fileInputRef.current) fileInputRef.current.value = '';
      showToast('Laporan berhasil dikirim ke Admin Sekolah');
    } catch (err) {
      setFormError('Terjadi kesalahan jaringan saat mengirim laporan. Silakan coba lagi.');
    } finally {
      setIsSubmitting(false);
    }
  };

  return (
    <div className="min-h-screen bg-slate-50 flex flex-col overflow-x-hidden">

      {/* Toast Notification */}
      {toastMessage && (
        <div className="fixed bottom-6 right-6 z-50 bg-slate-900/95 text-white text-xs font-semibold px-4 py-3 rounded-2xl shadow-2xl flex items-center gap-2.5 border border-slate-700">
          <div className="w-5 h-5 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center shrink-0">
            <Icons.Check className="w-3.5 h-3.5 text-emerald-400" />
          </div>
          <span>{toastMessage}</span>
        </div>
      )}

      {/* ========================================================= */}
      {/* 1. TOP HEADER / NAVBAR (TANPA SIDEBAR)                    */}
      {/* ========================================================= */}
      <header className="bg-white border-b border-slate-200 sticky top-0 z-30">
        <div className="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
          
          {/* Kiri: Tombol Outline Biru "Kembali" */}
          <button
            type="button"
            onClick={() => {
              const ref = document.referrer || '';
              try {
                const refUrl = ref ? new URL(ref) : null;
                if (refUrl && refUrl.origin === window.location.origin && refUrl.pathname !== window.location.pathname) {
                  if (window.history.length > 1) {
                    window.history.back();
                    return;
                  }
                  window.location.href = ref;
                  return;
                }
              } catch (e) {}
              if (window.history.length > 1) {
                window.history.back();
                return;
              }
              window.location.href = routes.home || '/';
            }}
            className="border border-blue-600 text-blue-600 hover:bg-blue-50 rounded-xl px-4 py-2 text-sm font-semibold flex items-center gap-2 transition cursor-pointer"
          >
            <Icons.ArrowLeft className="w-4 h-4" />
            <span>Kembali</span>
          </button>

          {/* Kanan: Dropdown Profil User atau Tombol Login */}
          {authUser.isLoggedIn ? (
            <div className="relative" ref={dropdownRef}>
              <button
                type="button"
                onClick={() => setDropdownOpen(!dropdownOpen)}
                title={authUser.name || 'Siswa'}
                aria-label="Menu Profil"
                className="flex items-center justify-center rounded-full p-0.5 hover:ring-2 hover:ring-blue-200 transition cursor-pointer"
              >
                <div className="w-10 h-10 rounded-full overflow-hidden border-2 border-white shadow-sm bg-[#cbe5fd] ring-1 ring-slate-200 shrink-0 relative">
                  {isFemaleTeacherAvatar ? (
                    <div className="relative w-full h-full pointer-events-none select-none" style={{ transform: 'scale(2.45)', transformOrigin: '50% 3%' }}>
                      <img src="/assets/avatars/guru-cewe/Avatar guru Indonesia tanpa hijab.png" alt="Avatar" className="absolute inset-0 z-10 w-full h-full object-contain" />
                      <img src={avatarExprSrc} alt="Ekspresi" className="absolute z-20 object-contain" style={{ width: '17%', left: '41.5%', top: '7.1%', maxWidth: 'none', height: 'auto' }} />
                      <img src="/assets/avatars/guru-cewe/asset jilbab guru/Hijab Khaki Chibi dengan Lipatan Lembut.png" alt="Hijab" className="absolute z-30 object-fill" style={{ width: '41.5%', left: '29.2%', top: '-1.5%', maxWidth: 'none', height: '53.5%' }} />
                    </div>
                  ) : (
                    <div className="relative w-full h-full pointer-events-none select-none" style={(isFemaleAvatar || isMaleTeacherAvatar) ? { transform: 'scale(1.95)', transformOrigin: '50% 0%' } : { transform: 'scale(1.68)', transformOrigin: '50% 2%' }}>
                      {!isFemaleAvatar && <img src={avatarBaseSrc} alt="Avatar" className={isMaleTeacherAvatar ? 'absolute z-10 object-contain' : 'relative z-10 w-full h-full object-contain'} style={isMaleTeacherAvatar ? { width: '68%', left: '16.35%', top: '3%', maxWidth: 'none', height: 'auto' } : undefined} />}
                      <img src={avatarExprSrc} alt="Ekspresi" className={isFemaleAvatar ? 'absolute z-30 object-contain' : 'absolute z-20 object-contain'} style={avatarExprStyle} />
                      <img src={avatarHairSrc} alt="Rambut" className={isFemaleAvatar ? 'absolute z-20 object-contain' : 'absolute z-30 object-contain'} style={avatarHairStyle} />
                      {avatarGlassesSrc && (
                        <img src={avatarGlassesSrc} alt="Kacamata" className="absolute z-40 object-contain" style={avatarGlassesStyle} />
                      )}
                    </div>
                  )}
                </div>
              </button>

              {dropdownOpen && (
                <div className="absolute right-0 top-full mt-2 w-52 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-50">
                  <div className="px-4 py-2 border-b border-slate-100">
                    <p className="text-xs font-bold text-slate-900 truncate">{authUser.name}</p>
                    <p className="text-[11px] text-slate-400 truncate">{authUser.role}</p>
                  </div>
                  <a
                    href={routes.profile || '/profil'}
                    className="flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-slate-700 hover:text-blue-600 hover:bg-blue-50/70 transition-colors"
                  >
                    <Icons.UserCircle className="w-4 h-4 text-slate-400" />
                    <span>Profil Saya</span>
                  </a>
                  <a
                    href={routes.dashboardUrl || '/'}
                    className="flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-slate-700 hover:text-blue-600 hover:bg-blue-50/70 transition-colors"
                  >
                    <Icons.Home className="w-4 h-4 text-slate-400" />
                    <span>Dashboard Saya</span>
                  </a>
                  <div className="border-t border-slate-100 my-1"></div>
                  <form method="POST" action={routes.logout || '/logout'} className="m-0">
                    <input type="hidden" name="_token" value={document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')} />
                    <button
                      type="submit"
                      className="w-full text-left flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50/70 transition-colors cursor-pointer"
                    >
                      <Icons.Logout className="w-4 h-4 text-rose-500" />
                      <span>Keluar</span>
                    </button>
                  </form>
                </div>
              )}
            </div>
          ) : (
            <a
              href={routes.login || '/login'}
              className="bg-blue-600 hover:bg-blue-700 text-white rounded-xl px-5 py-2 text-sm font-semibold transition shadow-xs shadow-blue-500/20 cursor-pointer"
            >
              Login
            </a>
          )}
        </div>
      </header>

      {/* ========================================================= */}
      {/* 2. HERO BANNER ATAS (CLEAN BLUE-WHITE + SUPPORT OWL)      */}
      {/* ========================================================= */}
      <div className="max-w-6xl mx-auto px-4 sm:px-6 mt-6 w-full">
        <div className="bg-gradient-to-br from-white via-[#eff6ff] to-[#dbeafe] border border-blue-200/70 rounded-3xl px-6 py-7 sm:px-8 sm:py-8 flex flex-col md:flex-row items-center justify-between gap-6 relative overflow-hidden shadow-sm min-h-[210px] transform-gpu">
          {/* Subtle Clean Geometric Rings */}
          <div className="absolute -top-12 right-12 w-36 h-36 rounded-full border-[10px] border-blue-200/50 pointer-events-none"></div>
          <div className="absolute -bottom-16 right-28 w-44 h-44 rounded-full bg-blue-200/35 pointer-events-none"></div>

          {/* Kiri */}
          <div className="relative z-10 text-center md:text-left max-w-xl">
            <AnimatedHeading
              as="h1"
              text="Hubungi Admin"
              className="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight block"
            />
            <p className="text-sm sm:text-base text-slate-600 mt-2.5 leading-relaxed">
              Butuh bantuan menggunakan e-learning? Kirim laporan ke admin sekolah.
            </p>
            <div className="mt-4 inline-flex items-center gap-2 text-xs font-semibold text-blue-700 bg-white/85 border border-blue-200/80 px-3.5 py-1.5 rounded-full shadow-2xs">
              <span className="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
              <span>Respon cepat di jam kerja sekolah</span>
            </div>
          </div>

          {/* Kanan: Maskot Burung Hantu Gelembung Pesan + Elemen Pendukung */}
          <div className="relative z-10 flex items-center justify-center shrink-0">
            <div className="w-48 h-48 sm:w-56 sm:h-56 relative flex items-center justify-center">
              <div className="absolute inset-4 rounded-full bg-white/75 shadow-inner pointer-events-none"></div>
              <div className="absolute inset-6 rounded-full border border-blue-300/60 border-dashed pointer-events-none"></div>

              {/* Curved Message Arc */}
              <svg className="absolute -top-1 left-4 w-28 h-10 text-blue-400/60 pointer-events-none" viewBox="0 0 96 40" fill="none">
                <path d="M12 30 Q48 6 84 18" stroke="currentColor" strokeWidth="2.2" strokeLinecap="round" strokeDasharray="5 5" />
              </svg>

              {/* Floating Chat Bubble Badge (Top Right) */}
              <div className="absolute -right-1 top-6 z-20 w-9 h-9 rounded-xl bg-white/95 border border-blue-100 shadow-sm flex items-center justify-center rotate-12 pointer-events-none">
                <svg className="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" strokeWidth="2.2" viewBox="0 0 24 24">
                  <path strokeLinecap="round" strokeLinejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                </svg>
              </div>

              {/* Floating Mail / Ticket Badge (Bottom Left) */}
              <div className="absolute -left-1 bottom-7 z-20 w-8 h-8 rounded-xl bg-amber-50 border border-amber-200 shadow-sm flex items-center justify-center -rotate-12 pointer-events-none">
                <svg className="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                  <path strokeLinecap="round" strokeLinejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
              </div>

              {/* Sparkle Stars */}
              <svg className="absolute left-2 top-6 w-4 h-4 text-amber-400 pointer-events-none animate-pulse" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 2L14.2 9.8L22 12L14.2 14.2L12 22L9.8 14.2L2 12L9.8 9.8L12 2Z" />
              </svg>
              <svg className="absolute right-1 bottom-6 w-3.5 h-3.5 text-blue-500/75 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 2L14.2 9.8L22 12L14.2 14.2L12 22L9.8 14.2L2 12L9.8 9.8L12 2Z" />
              </svg>

              <img
                src="/images/owl-hero-admin.png"
                alt="Maskot Burung Hantu 3D Hubungi Admin"
                decoding="async"
                className="relative z-10 w-full h-full object-contain scale-[1.18] drop-shadow-[0_12px_18px_rgba(37,99,235,0.2)] select-none pointer-events-none hover:scale-[1.22] transition-transform duration-300 transform-gpu"
              />
            </div>
          </div>
        </div>
      </div>

      {/* ========================================================= */}
      {/* 3. KONTEN UTAMA 2 KOLOM                                   */}
      {/* ========================================================= */}
      <main className="max-w-6xl mx-auto px-4 sm:px-6 grid grid-cols-1 lg:grid-cols-12 gap-6 mt-6 pb-12 w-full">

        {/* Kolom Kiri (lg:col-span-7): Kirim Permintaan Bantuan */}
        <MotionCard delay={0.05} hoverable={false} className="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
          <div className="flex items-center gap-3">
            <div className="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
              <svg className="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                <path strokeLinecap="round" strokeLinejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
              </svg>
            </div>
            <AnimatedHeading
              as="h2"
              text="Kirim Permintaan Bantuan"
              className="text-lg font-bold text-slate-900"
            />
          </div>

          {formError && (
            <div className="mt-4 bg-rose-50 border border-rose-200 text-rose-700 text-xs font-medium px-4 py-2.5 rounded-xl">
              {formError}
            </div>
          )}

          <form onSubmit={handleSubmit} className="space-y-4 mt-5">
            {!authUser.isLoggedIn && (
              <div className="p-4 rounded-2xl bg-amber-50/70 border border-amber-200 space-y-3">
                <div>
                  <p className="text-xs font-extrabold text-amber-900">Verifikasi Identitas Terdaftar (Wajib)</p>
                  <p className="text-[11px] text-amber-800/90 mt-0.5">
                    Laporan anonim tidak diizinkan. Masukkan NISN (Siswa), NIP/NBM (Guru), atau Email terdaftar beserta Nama Lengkap Anda.
                  </p>
                </div>
                <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                  <div>
                    <label className="text-xs font-bold text-slate-700 block mb-1">NISN / NIP-NBM / Email Terdaftar *</label>
                    <input
                      type="text"
                      required
                      value={identitas}
                      onChange={(e) => setIdentitas(e.target.value)}
                      placeholder="Contoh: 0081234567 atau email sekolah"
                      className="w-full px-3.5 py-2.5 rounded-xl border border-amber-300 bg-white text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                    />
                  </div>
                  <div>
                    <label className="text-xs font-bold text-slate-700 block mb-1">Konfirmasi Nama Lengkap *</label>
                    <input
                      type="text"
                      required
                      value={namaLengkap}
                      onChange={(e) => setNamaLengkap(e.target.value)}
                      placeholder="Nama lengkap sesuai akun"
                      className="w-full px-3.5 py-2.5 rounded-xl border border-amber-300 bg-white text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                    />
                  </div>
                </div>
              </div>
            )}

            {/* 1. Kategori */}
            <div ref={kategoriDropdownRef}>
              <label htmlFor="kategoriTrigger" className="block text-sm font-bold text-slate-800 mb-1.5">
                Kategori
              </label>
              <input type="hidden" name="kategori" value={kategori} required />
              <div className="relative">
                <button
                  id="kategoriTrigger"
                  type="button"
                  aria-haspopup="listbox"
                  aria-expanded={kategoriDropdownOpen}
                  onClick={() => setKategoriDropdownOpen((prev) => !prev)}
                  className={`w-full px-4 py-3 rounded-2xl bg-white border shadow-xs flex items-center justify-between gap-3 transition-all cursor-pointer text-left text-sm font-medium ${
                    kategoriDropdownOpen
                      ? 'border-blue-500 ring-4 ring-blue-500/10'
                      : 'border-slate-200 hover:border-blue-400'
                  }`}
                >
                  <span className={`truncate ${kategori ? 'text-slate-800' : 'text-slate-400'}`}>
                    {kategori || 'Pilih kategori'}
                  </span>
                  <Icons.ChevronDown
                    className={`w-4 h-4 text-slate-500 shrink-0 transition-transform duration-200 ${
                      kategoriDropdownOpen ? 'rotate-180 text-blue-600' : ''
                    }`}
                  />
                </button>

                {kategoriDropdownOpen && (
                  <div
                    role="listbox"
                    className="absolute left-0 right-0 mt-2 z-40 bg-white/95 backdrop-blur-md rounded-2xl border border-slate-200/90 shadow-xl shadow-slate-900/10 p-1.5 space-y-1 origin-top transition-all duration-150"
                  >
                    {CATEGORY_OPTIONS.map((opt) => {
                      const isSelected = kategori === opt;
                      return (
                        <button
                          key={opt}
                          type="button"
                          role="option"
                          aria-selected={isSelected}
                          onClick={() => {
                            setKategori(opt);
                            setKategoriDropdownOpen(false);
                            setFormError(null);
                          }}
                          className={`w-full rounded-xl px-4 py-2.5 text-sm flex items-center justify-between cursor-pointer transition text-left ${
                            isSelected
                              ? 'bg-blue-50/80 text-blue-700 font-bold'
                              : 'font-semibold text-slate-800 hover:bg-slate-50'
                          }`}
                        >
                          <span className="truncate">{opt}</span>
                          {isSelected && (
                            <svg className="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" strokeWidth="2.5" viewBox="0 0 24 24">
                              <path strokeLinecap="round" strokeLinejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                          )}
                        </button>
                      );
                    })}
                  </div>
                )}
              </div>
            </div>

            {/* 2. Subjek */}
            <div>
              <label htmlFor="subjek" className="block text-sm font-bold text-slate-800 mb-1.5">
                Subjek
              </label>
              <input
                id="subjek"
                type="text"
                value={subjek}
                onChange={(e) => setSubjek(e.target.value)}
                placeholder="Contoh: Tidak bisa membuka materi"
                className="w-full bg-white border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 transition"
              />
            </div>

            {/* 3. Pesan */}
            <div>
              <label htmlFor="pesan" className="block text-sm font-bold text-slate-800 mb-1.5">
                Pesan
              </label>
              <textarea
                id="pesan"
                rows="4"
                value={pesan}
                onChange={(e) => setPesan(e.target.value)}
                placeholder="Ceritakan kendala yang kamu alami"
                className="w-full bg-white border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 transition resize-y"
              ></textarea>
            </div>

            {/* 4. Lampiran */}
            <div>
              <input
                ref={fileInputRef}
                type="file"
                multiple
                accept=".jpg,.jpeg,.png,.webp,.pdf"
                className="hidden"
                onChange={handleFileChange}
              />
              <div className="flex flex-wrap items-center gap-3">
                <button
                  type="button"
                  disabled={attachments.length >= MAX_ATTACHMENTS}
                  onClick={() => fileInputRef.current?.click()}
                  className="border border-blue-500 text-blue-600 hover:bg-blue-50 disabled:opacity-50 disabled:cursor-not-allowed rounded-xl px-4 py-2 text-sm font-semibold inline-flex items-center gap-2 transition cursor-pointer"
                >
                  <Icons.PaperClip className="w-4 h-4 text-blue-600" />
                  <span>Tambah lampiran</span>
                  <span className="text-slate-400 font-normal">(opsional)</span>
                </button>
              </div>
              <p className="text-[11px] text-slate-500 mt-1.5">
                Format: JPG, PNG, WEBP, atau PDF &bull; Maks. 2 MB per file (maks. 3 lampiran)
              </p>

              {attachmentError && (
                <div className="mt-2.5 flex items-center gap-2 px-3 py-2 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-medium" role="alert">
                  <svg className="w-4 h-4 text-rose-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fillRule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clipRule="evenodd"/>
                  </svg>
                  <span className="flex-1">{attachmentError}</span>
                </div>
              )}

              {attachments.length > 0 && (
                <div className="mt-3 space-y-2">
                  {attachments.map((file, idx) => {
                    const ext = (file.name.split('.').pop() || '').toUpperCase();
                    const sizeKb = (file.size / 1024).toFixed(0);
                    return (
                      <div key={`${file.name}-${idx}`} className="flex items-center justify-between gap-3 px-3 py-2 rounded-xl bg-slate-50 border border-slate-200/80 text-xs">
                        <div className="flex items-center gap-2.5 min-w-0">
                          <span className={`px-2 py-0.5 rounded-md text-[10px] font-bold shrink-0 ${ext === 'PDF' ? 'bg-rose-100 text-rose-700' : 'bg-blue-100 text-blue-700'}`}>
                            {ext}
                          </span>
                          <span className="font-semibold text-slate-800 truncate">{file.name}</span>
                          <span className="text-slate-400 shrink-0">{sizeKb} KB</span>
                        </div>
                        <button
                          type="button"
                          onClick={() => handleRemoveAttachment(idx)}
                          className="w-6 h-6 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 flex items-center justify-center font-bold transition cursor-pointer shrink-0"
                          title="Hapus lampiran"
                        >
                          &times;
                        </button>
                      </div>
                    );
                  })}
                </div>
              )}
            </div>

            {/* 5. Tombol Kirim */}
            <div className="pt-1">
              <button
                type="submit"
                disabled={isSubmitting}
                className="bg-blue-600 hover:bg-blue-700 disabled:opacity-60 text-white rounded-xl px-6 py-2.5 text-sm font-semibold inline-flex items-center gap-2 shadow-sm transition cursor-pointer"
              >
                <span>{isSubmitting ? 'Mengirim...' : 'Kirim Pesan'}</span>
                <svg className="w-4 h-4 text-white" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                  <path strokeLinecap="round" strokeLinejoin="round" d="M22 2L11 13" />
                  <path strokeLinecap="round" strokeLinejoin="round" d="M22 2l-7 20-4-9-9-4 20-7z" />
                </svg>
              </button>
            </div>
          </form>
        </MotionCard>

        {/* Kolom Kanan (lg:col-span-5): Riwayat Laporan */}
        <MotionCard delay={0.12} hoverable={false} className="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm h-full">
          <div className="flex items-center gap-3">
            <div className="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
              <Icons.DocumentText className="w-5 h-5 text-blue-600" />
            </div>
            <AnimatedHeading
              as="h2"
              text="Riwayat Laporan"
              className="text-lg font-bold text-slate-900"
            />
          </div>

          <div className="space-y-3 mt-5">
            {reports.map((item) => (
              <button
                key={item.id}
                type="button"
                onClick={() => setSelectedReport(item)}
                className="w-full text-left border border-slate-200 hover:border-blue-300 hover:bg-slate-50/70 rounded-2xl p-4 flex items-center justify-between gap-3 transition cursor-pointer group"
              >
                <div className="min-w-0 flex-1">
                  <h3 className="text-sm font-bold text-slate-900 truncate group-hover:text-blue-700 transition-colors">
                    {item.subjek}
                  </h3>
                  <p className="text-xs text-slate-500 mt-1">
                    Diajukan: {item.tanggal}
                  </p>
                </div>

                <div className="flex items-center gap-2.5 shrink-0">
                  {item.status === 'Diproses' ? (
                    <span className="bg-blue-100 text-blue-700 text-xs font-semibold px-3 py-1 rounded-lg">
                      Diproses
                    </span>
                  ) : (
                    <span className="bg-emerald-100 text-emerald-700 text-xs font-semibold px-3 py-1 rounded-lg">
                      Selesai
                    </span>
                  )}
                  <Icons.ChevronRight className="w-4 h-4 text-slate-400 group-hover:text-blue-600 transition-colors" />
                </div>
              </button>
            ))}
          </div>
        </MotionCard>

      </main>

      {/* ========================================================= */}
      {/* MODAL DETAIL LAPORAN                                      */}
      {/* ========================================================= */}
      {selectedReport && (
        <div
          data-lenis-prevent="true"
          className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4"
          onClick={() => setSelectedReport(null)}
        >
          <div
            className="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-slate-200"
            onClick={(e) => e.stopPropagation()}
          >
            <div className="flex justify-between items-start gap-3 pb-3 border-b border-slate-100">
              <div>
                <span className="inline-block text-[11px] font-semibold text-blue-700 bg-blue-50 px-2.5 py-0.5 rounded-md mb-1.5">
                  {selectedReport.kategori}
                </span>
                <h3 className="text-base font-bold text-slate-900">
                  {selectedReport.subjek}
                </h3>
                <p className="text-xs text-slate-400 mt-0.5">
                  Diajukan: {selectedReport.tanggal}
                </p>
              </div>
              <button
                type="button"
                onClick={() => setSelectedReport(null)}
                className="text-slate-400 hover:text-slate-600 text-xl leading-none cursor-pointer"
              >
                &times;
              </button>
            </div>

            <div className="space-y-4 mt-4 text-sm">
              <div className="flex items-center justify-between">
                <span className="text-xs font-semibold text-slate-500">Status Laporan</span>
                {selectedReport.status === 'Diproses' ? (
                  <span className="bg-blue-100 text-blue-700 text-xs font-semibold px-3 py-1 rounded-lg">
                    Diproses
                  </span>
                ) : (
                  <span className="bg-emerald-100 text-emerald-700 text-xs font-semibold px-3 py-1 rounded-lg">
                    Selesai
                  </span>
                )}
              </div>

              <div>
                <span className="text-xs font-bold text-slate-700 block mb-1">Isi Pesan</span>
                <div className="bg-slate-50 border border-slate-200 rounded-xl p-3.5 text-xs text-slate-700 leading-relaxed">
                  {selectedReport.pesan}
                </div>
              </div>

              {selectedReport.lampiran && (
                <div className="flex items-center gap-2 text-xs text-slate-600 bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2">
                  <Icons.PaperClip className="w-4 h-4 text-blue-600 shrink-0" />
                  <span className="font-medium truncate">Lampiran: {selectedReport.lampiran}</span>
                </div>
              )}

              <div>
                <span className="text-xs font-bold text-slate-700 block mb-1">Balasan Admin Sekolah</span>
                <div className="bg-blue-50/70 border border-blue-100 rounded-xl p-3.5 text-xs text-slate-700 leading-relaxed">
                  {selectedReport.balasan}
                </div>
              </div>
            </div>

            <div className="flex justify-end pt-4 mt-4 border-t border-slate-100">
              <button
                type="button"
                onClick={() => setSelectedReport(null)}
                className="bg-blue-600 hover:bg-blue-700 text-white rounded-xl px-5 py-2 text-xs font-semibold transition cursor-pointer"
              >
                Tutup
              </button>
            </div>
          </div>
        </div>
      )}

    </div>
  );
}

const root = ReactDOM.createRoot(document.getElementById('root'));
root.render(<HubungiAdminApp />);
    </script>
    @endverbatim
</body>
</html>
