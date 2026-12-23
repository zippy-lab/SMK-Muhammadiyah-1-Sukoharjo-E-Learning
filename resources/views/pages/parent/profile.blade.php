<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Profil Wali Murid - SMK Mutuharjo E-Learning</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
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
    <!-- React 18 & Babel UMD -->
    <script>
        window.addEventListener('error', function(event) {
            console.error('Captured Global Error:', event);
            var errDiv = document.getElementById('debug-error-box');
            if (!errDiv) {
                errDiv = document.createElement('div');
                errDiv.id = 'debug-error-box';
                errDiv.style.cssText = 'position:fixed;top:10px;left:10px;right:10px;z-index:999999;background:#fee2e2;border:2px solid #ef4444;color:#991b1b;padding:16px;border-radius:12px;font-family:monospace;font-size:13px;white-space:pre-wrap;box-shadow:0 10px 15px -3px rgba(0,0,0,0.1);max-height:80vh;overflow:auto;';
                document.body.prepend(errDiv);
            }
            errDiv.innerHTML = '<h3 style="margin:0 0 8px 0;font-weight:bold;color:#b91c1c;">⚠️ Terdeteksi Error JavaScript / Kompilasi:</h3>' + 
                '<div><strong>Pesan:</strong> ' + (event.message || event.error) + '</div>' +
                (event.filename ? '<div><strong>File:</strong> ' + event.filename + ':' + event.lineno + ':' + event.colno + '</div>' : '') +
                (event.error && event.error.stack ? '<pre style="margin-top:8px;font-size:11px;background:#fef2f2;padding:8px;border-radius:6px;overflow:auto;">' + event.error.stack + '</pre>' : '');
        });
    </script>
    <script crossorigin src="https://unpkg.com/react@18/umd/react.development.js"></script>
    <script crossorigin src="https://unpkg.com/react-dom@18/umd/react-dom.development.js"></script>
    <script crossorigin src="https://unpkg.com/@babel/standalone/babel.min.js"></script>
    @include('partials.animations')
</head>
<body class="bg-slate-50 font-sans antialiased text-slate-800 min-h-screen">
    <div id="root"></div>

    @php
        $__pUser = Auth::user();
        $__pId = Auth::id();
        $__linkedStudentRow = null;
        $__childCount = 0;

        if ($__pId && \Illuminate\Support\Facades\Schema::hasTable('parent_student')) {
            $__childCount = (int) \Illuminate\Support\Facades\DB::table('parent_student')
                ->where('parent_id', $__pId)
                ->count();
            $__linkedStudentRow = \Illuminate\Support\Facades\DB::table('parent_student as ps')
                ->join('users as s', 's.id', '=', 'ps.student_id')
                ->leftJoin('student_profiles as sp', 'sp.user_id', '=', 's.id')
                ->leftJoin('student_enrollments as se', function ($j) {
                    $j->on('se.student_user_id', '=', 's.id')->where('se.status', '=', 'active');
                })
                ->leftJoin('class_groups as cg', 'cg.id', '=', 'se.class_group_id')
                ->leftJoin('concentrations as c', 'c.id', '=', 'cg.concentration_id')
                ->where('ps.parent_id', $__pId)
                ->whereNull('s.deleted_at')
                ->select(
                    's.id',
                    's.name',
                    's.gender as user_gender',
                    's.is_active',
                    'sp.national_student_number as nisn',
                    'sp.student_number as nis',
                    'sp.birth_date',
                    'sp.gender as profile_gender',
                    'cg.name as class_name',
                    'c.name as major_name'
                )
                ->first();
        }

        if (!$__linkedStudentRow && $__pId && \Illuminate\Support\Facades\Schema::hasTable('parent_student_links')) {
            $__childCount = max($__childCount, (int) \Illuminate\Support\Facades\DB::table('parent_student_links')
                ->where('parent_user_id', $__pId)
                ->whereNull('revoked_at')
                ->count());
            $__linkedStudentRow = \Illuminate\Support\Facades\DB::table('parent_student_links as psl')
                ->join('users as s', 's.id', '=', 'psl.student_user_id')
                ->leftJoin('student_profiles as sp', 'sp.user_id', '=', 's.id')
                ->leftJoin('student_enrollments as se', function ($j) {
                    $j->on('se.student_user_id', '=', 's.id')->where('se.status', '=', 'active');
                })
                ->leftJoin('class_groups as cg', 'cg.id', '=', 'se.class_group_id')
                ->leftJoin('concentrations as c', 'c.id', '=', 'cg.concentration_id')
                ->where('psl.parent_user_id', $__pId)
                ->whereNull('psl.revoked_at')
                ->whereNull('s.deleted_at')
                ->select(
                    's.id',
                    's.name',
                    's.gender as user_gender',
                    's.is_active',
                    'sp.national_student_number as nisn',
                    'sp.student_number as nis',
                    'sp.birth_date',
                    'sp.gender as profile_gender',
                    'cg.name as class_name',
                    'c.name as major_name'
                )
                ->first();
        }

        $__sGenderRaw = strtoupper(trim((string) ($__linkedStudentRow->profile_gender ?? $__linkedStudentRow->user_gender ?? 'L')));
        $__sIsFemale = ($__sGenderRaw === 'P' || str_contains(strtolower($__sGenderRaw), 'perempuan'));
        $__sBirth = !empty($__linkedStudentRow->birth_date)
            ? \Illuminate\Support\Carbon::parse($__linkedStudentRow->birth_date)->translatedFormat('d F Y')
            : '-';

        $__linkedStudentPayload = [
            'userId' => $__linkedStudentRow ? (int) $__linkedStudentRow->id : null,
            'name' => $__linkedStudentRow->name ?? 'Belum Tertaut',
            'class' => $__linkedStudentRow->class_name ?? 'Belum ada kelas',
            'majorName' => $__linkedStudentRow->major_name ?? 'SMK Mutuharjo',
            'nisn' => ($__linkedStudentRow->nisn ?? $__linkedStudentRow->nis ?? '-'),
            'birthDate' => $__sBirth,
            'gender' => $__linkedStudentRow ? ($__sIsFemale ? 'Perempuan' : 'Laki-laki') : '-',
            'isFemale' => $__sIsFemale,
            'status' => $__linkedStudentRow ? (((int) ($__linkedStudentRow->is_active ?? 1)) === 1 ? 'Aktif' : 'Nonaktif') : '-',
            'attendance' => '96%',
            'averageGrade' => '88,5',
            'childCount' => max(0, $__childCount),
            'avatarStorageKey' => $__linkedStudentRow ? ('smk_mutuharjo_avatar_v2_user_' . $__linkedStudentRow->id) : null,
        ];
    @endphp
    <script>
        window.__APP_ROUTES__ = {
            home: {!! json_encode(route('home')) !!},
            waliDashboard: {!! json_encode(route('wali.dashboard')) !!},
            waliProfile: {!! json_encode(route('wali.profile')) !!},
            logout: {!! json_encode(route('logout')) !!}
        };
        @php
            $__pGenderRaw = strtoupper(trim((string) ($__pUser ? ($__pUser->gender ?? 'L') : 'L')));
            $__pIsFemale = ($__pGenderRaw === 'P' || str_contains(strtolower($__pGenderRaw), 'perempuan') || str_contains(strtolower($__pGenderRaw), 'wanita'));
            $__parentProfileRow = ($__pId && \Illuminate\Support\Facades\Schema::hasTable('parent_profiles'))
                ? \Illuminate\Support\Facades\DB::table('parent_profiles')->where('user_id', $__pId)->first()
                : null;
            $__parentPhone = ($__parentProfileRow && !empty($__parentProfileRow->phone_number)) ? $__parentProfileRow->phone_number : '-';
        @endphp
        window.__AUTH_USER__ = {
            id: {!! json_encode($__pUser ? $__pUser->id : 0) !!},
            name: {!! json_encode($__pUser ? $__pUser->name : 'Wali Murid') !!},
            username: {!! json_encode($__pUser ? ($__pUser->username ?? 'wali') : 'wali') !!},
            email: {!! json_encode($__pUser ? ($__pUser->email ?? '-') : '-') !!},
            phone: {!! json_encode($__parentPhone) !!},
            gender: {!! json_encode($__pIsFemale ? 'Perempuan' : 'Laki-laki') !!},
            isFemale: {!! json_encode($__pIsFemale) !!},
            registeredDate: {!! json_encode($__pUser && $__pUser->created_at ? \Illuminate\Support\Carbon::parse($__pUser->created_at)->translatedFormat('d F Y') : '-') !!},
            role: 'Wali Murid'
        };
        window.__LINKED_STUDENT__ = {!! json_encode($__linkedStudentPayload) !!};
    </script>

    @verbatim
    <script type="text/babel">
const { useState, useEffect, useRef } = React;

// =========================================================
// RAW INLINE SVG ICONS (Zero external icon library)
// =========================================================
const Icons = {
  ArrowLeft: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2.5}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
    </svg>
  ),
  User: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
    </svg>
  ),
  Home: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
    </svg>
  ),
  TrendingUp: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
    </svg>
  ),
  Users: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
    </svg>
  ),
  Calendar: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
    </svg>
  ),
  Megaphone: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
    </svg>
  ),
  Settings: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
      <path strokeLinecap="round" strokeLinejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
    </svg>
  ),
  HelpCircle: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
    </svg>
  ),
  Logout: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
    </svg>
  ),
  Bell: ({ className = "w-5 h-5 text-white" }) => (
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
  Mail: ({ className = "w-4 h-4 text-slate-400" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
    </svg>
  ),
  Phone: ({ className = "w-4 h-4 text-slate-400" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
    </svg>
  ),
  BarChart: ({ className = "w-4 h-4 text-blue-600" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
    </svg>
  ),
  FileText: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
    </svg>
  ),
  Clock: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
    </svg>
  ),
  Eye: ({ className = "w-3.5 h-3.5" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
      <path strokeLinecap="round" strokeLinejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
    </svg>
  ),
  Check: ({ className = "w-3.5 h-3.5" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2.5}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M5 13l4 4L19 7" />
    </svg>
  ),
  X: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M6 18L18 6M6 6l12 12" />
    </svg>
  )
};

// =========================================================
// MINI ILUSTRASI GEDUNG SEKOLAH (SIDEBAR BAWAH)
// =========================================================
function MiniSchoolIllustration() {
  return (
    <svg viewBox="0 0 160 85" fill="none" xmlns="http://www.w3.org/2000/svg" className="w-28 h-auto mx-auto">
      <ellipse cx="80" cy="78" rx="60" ry="6" fill="#BFDBFE" />
      <circle cx="35" cy="70" r="14" fill="#6EE7B7" />
      <circle cx="125" cy="70" r="14" fill="#6EE7B7" />
      {/* Side wings */}
      <rect x="42" y="42" width="30" height="35" rx="2" fill="#FFFFFF" stroke="#93C5FD" strokeWidth="1.5" />
      <rect x="88" y="42" width="30" height="35" rx="2" fill="#FFFFFF" stroke="#93C5FD" strokeWidth="1.5" />
      <polygon points="40,42 74,42 70,35 44,35" fill="#F97316" />
      <polygon points="86,42 120,42 116,35 90,35" fill="#F97316" />
      {/* Center Tower */}
      <rect x="68" y="28" width="24" height="49" rx="2" fill="#FEF3C7" stroke="#FDE68A" strokeWidth="1.5" />
      <polygon points="65,28 95,28 80,14" fill="#EF4444" />
      {/* Clock */}
      <circle cx="80" cy="38" r="5" fill="#FFFFFF" stroke="#F59E0B" strokeWidth="1" />
      <line x1="80" y1="38" x2="80" y2="35" stroke="#1E293B" strokeWidth="1" strokeLinecap="round" />
      <line x1="80" y1="38" x2="83" y2="38" stroke="#1E293B" strokeWidth="1" strokeLinecap="round" />
      {/* Door */}
      <rect x="76" y="65" width="8" height="12" rx="1" fill="#2563EB" />
    </svg>
  );
}

// =========================================================
// KONFIGURASI & KOMPONEN AVATAR WALI MURID (SESUAI GENDER)
// =========================================================
const PARENT_AVATAR_ASSETS = {
  female: {
    base: '/assets/avatars/wali/wanita/Avatar ibu dengan wajah polos-2.png',
    headTitle: 'Model Hijab',
    headOptions: [
      { id: 'hijab-mauve', label: 'Hijab Mauve', src: '/assets/avatars/wali/wanita/asset hijab/Hijab mauve tampak depan dengan jatuhan asimetris-1.png' },
      { id: 'hijab-navy', label: 'Hijab Navy', src: '/assets/avatars/wali/wanita/asset hijab/Hijab navy terisolasi dengan bukaan wajah oval-4.png' },
      { id: 'hijab-sage', label: 'Hijab Sage', src: '/assets/avatars/wali/wanita/asset hijab/Hijab sage tampak depan dengan lubang oval-5.png' },
      { id: 'hijab-taupe', label: 'Hijab Taupe', src: '/assets/avatars/wali/wanita/asset hijab/Hijab taupe dengan drape asimetris-3.png' },
    ],
    exprOptions: [
      { id: 'muda-senyum', label: 'Senyum Muda', src: '/assets/avatars/wali/wanita/ekspresi muda wanita/ekspresi-ibu-muda-senyum.png' },
      { id: 'muda-tertawa', label: 'Tertawa Muda', src: '/assets/avatars/wali/wanita/ekspresi muda wanita/ekspresi-ibu-muda-tertawa.png' },
      { id: 'dewasa-senyum', label: 'Senyum Dewasa', src: '/assets/avatars/wali/wanita/ekspresi tua wanita/ekspresi-ibu-dewasa-senyum.png' },
      { id: 'dewasa-tenang', label: 'Tenang Dewasa', src: '/assets/avatars/wali/wanita/ekspresi tua wanita/ekspresi-ibu-dewasa-tenang.png' },
    ],
  },
  male: {
    base: '/assets/avatars/wali/laki-laki/Ayah chibi berkepala plontos.png',
    headTitle: 'Gaya Rambut',
    headOptions: [
      { id: 'rambut-belah-samping', label: 'Belah Samping', src: '/assets/avatars/wali/laki-laki/rambut muda/rambut-ayah-muda-belah-samping.png' },
      { id: 'rambut-quiff', label: 'Quiff Muda', src: '/assets/avatars/wali/laki-laki/rambut muda/rambut-ayah-muda-quiff.png' },
      { id: 'rambut-sisir-belakang', label: 'Sisir Belakang', src: '/assets/avatars/wali/laki-laki/rambut tua/rambut-ayah-dewasa-sisir-belakang.png' },
      { id: 'rambut-uban-pelipis', label: 'Uban Pelipis', src: '/assets/avatars/wali/laki-laki/rambut tua/rambut-ayah-dewasa-uban-pelipis.png' },
    ],
    exprOptions: [
      { id: 'muda-senyum', label: 'Senyum Muda', src: '/assets/avatars/wali/laki-laki/ekspresi muda/ekspresi-ayah-muda-senyum.png' },
      { id: 'muda-tertawa', label: 'Tertawa Muda', src: '/assets/avatars/wali/laki-laki/ekspresi muda/ekspresi-ayah-muda-tertawa.png' },
      { id: 'dewasa-senyum', label: 'Senyum Dewasa', src: '/assets/avatars/wali/laki-laki/ekspresi tua/ekspresi-ayah-dewasa-senyum.png' },
      { id: 'dewasa-tenang', label: 'Tenang Dewasa', src: '/assets/avatars/wali/laki-laki/ekspresi tua/ekspresi-ayah-dewasa-tenang.png' },
    ],
  },
};

function getDefaultParentAvatar(isFemale) {
  return isFemale
    ? { head: 'hijab-navy', expr: 'muda-senyum' }
    : { head: 'rambut-belah-samping', expr: 'muda-senyum' };
}

function ParentAvatarIllustration({ isFemale = false, avatarConfig = null, rounded = true, className = "w-full h-full" }) {
  const palette = isFemale ? PARENT_AVATAR_ASSETS.female : PARENT_AVATAR_ASSETS.male;
  const cfg = avatarConfig || getDefaultParentAvatar(isFemale);
  const headItem = palette.headOptions.find(o => o.id === cfg.head) || palette.headOptions[0];
  const exprItem = palette.exprOptions.find(o => o.id === cfg.expr) || palette.exprOptions[0];

  return (
    <div className={`relative overflow-hidden ${rounded ? 'rounded-full bg-sky-100' : 'bg-transparent'} pointer-events-none select-none ${className}`}>
      <div
        className="relative w-full h-full"
        style={isFemale ? { transform: 'scale(2.55)', transformOrigin: '49.6% 3%' } : { transform: 'scale(2.35)', transformOrigin: '49.6% 4%' }}
      >
        <img src={palette.base} alt="Base Avatar Wali Murid" className="relative z-10 w-full h-full object-contain" />
        <img
          src={exprItem.src}
          alt="Ekspresi Wali Murid"
          className="absolute z-20 object-contain"
          style={isFemale ? { width: '18%', left: '40.6%', top: '9.2%' } : { width: '19%', left: '40.1%', top: '9.5%' }}
        />
        <img
          src={headItem.src}
          alt="Hijab / Rambut Wali Murid"
          className="absolute z-30 object-contain"
          style={isFemale ? { width: '54%', left: '22.5%', top: '-1%', maxWidth: 'none', height: 'auto' } : { width: '27.5%', left: '35.85%', top: '-1.5%' }}
        />
      </div>
    </div>
  );
}

// =========================================================
// AVATAR SISWA DINAMIS (TERTAUT KE AKUN ANAK)
// =========================================================
function StudentAvatarIllustration({ student, className = "w-full h-full" }) {
  const isFemale = Boolean(student?.isFemale);
  const storageKey = student?.avatarStorageKey || null;

  const getDefaultAvatar = (female) => female
    ? { hair: 'hijab-1', expr: 'senyum', glasses: 'none' }
    : { hair: 'belah-samping', expr: 'senyum', glasses: 'none' };

  const readAvatar = () => {
    const def = getDefaultAvatar(isFemale);
    if (!storageKey) return def;
    try {
      const saved = localStorage.getItem(storageKey);
      if (saved) {
        return { ...def, ...JSON.parse(saved) };
      }
    } catch (e) {}
    return def;
  };

  const [avatar, setAvatar] = useState(readAvatar);

  useEffect(() => {
    setAvatar(readAvatar());
    const sync = () => setAvatar(readAvatar());
    window.addEventListener('storage', sync);
    window.addEventListener('focus', sync);
    return () => {
      window.removeEventListener('storage', sync);
      window.removeEventListener('focus', sync);
    };
  }, [storageKey, isFemale]);

  const hairMap = isFemale ? {
    'hijab-1': '/assets/avatars/cewe/hijab/Figur dasar bersyal dengan bendera-4.png',
    'hijab-2': '/assets/avatars/cewe/hijab/Figur Crisscross terisolasi dengan bendera dan saku-2.png',
    'hijab-3': '/assets/avatars/cewe/hijab/Figur Turki bersyal dengan bendera-1.png',
    'hijab-4': '/assets/avatars/cewe/hijab/Figur Loose bersyal dengan saku tersembunyi-3.png'
  } : {
    'belah-samping': '/assets/avatars/cowo/rambut/rambut-belah-samping.png',
    'belah-tengah': '/assets/avatars/cowo/rambut/rambut-belah-tengah.png',
    'keriting': '/assets/avatars/cowo/rambut/rambut-keriting.png',
    'poni-pendek': '/assets/avatars/cowo/rambut/rambut-poni-pendek.png'
  };

  const exprMap = isFemale ? {
    'senyum': '/assets/avatars/cewe/ekspresi/ekspresi-siswi-senyum.png',
    'tertawa': '/assets/avatars/cewe/ekspresi/ekspresi-siswi-tertawa.png',
    'kaget': '/assets/avatars/cewe/ekspresi/ekspresi-siswi-kaget.png',
    'khawatir': '/assets/avatars/cewe/ekspresi/ekspresi-siswi-khawatir.png'
  } : {
    'senyum': '/assets/avatars/cowo/ekspresi/ekspresi-senyum.png',
    'tertawa': '/assets/avatars/cowo/ekspresi/ekspresi-tertawa.png',
    'kaget': '/assets/avatars/cowo/ekspresi/ekspresi-kaget.png',
    'khawatir': '/assets/avatars/cowo/ekspresi/ekspresi-khawatir.png'
  };

  const glassesMap = isFemale ? {
    'none': null,
    'oval-rosegold': '/assets/avatars/cewe/kacamata/Bingkai kacamata oval rose gold transparan-1.png',
    'bulat-lilac': '/assets/avatars/cewe/kacamata/Kacamata bulat lilac transparan-2.png',
    'cateye-plum': '/assets/avatars/cewe/kacamata/Kacamata cat-eye plum gelap transparan-3.png',
    'pink-transparan': '/assets/avatars/cewe/kacamata/Bingkai kacamata merah muda transparan-4.png'
  } : {
    'none': null,
    'bulat-hitam': '/assets/avatars/cowo/kacamata/kacamata-bulat-hitam.png',
    'kotak-abu': '/assets/avatars/cowo/kacamata/kacamata-kotak-abu.png',
    'kotak-amber': '/assets/avatars/cowo/kacamata/kacamata-kotak-amber.png',
    'oval-biru': '/assets/avatars/cowo/kacamata/kacamata-oval-biru.png'
  };

  return (
    <div className={`relative overflow-hidden rounded-full bg-sky-100 pointer-events-none select-none ${className}`}>
      <div
        className="relative w-full h-full"
        style={isFemale ? { transform: 'scale(1.95)', transformOrigin: '50% 0%' } : { transform: 'scale(1.68)', transformOrigin: '50% 2%' }}
      >
        {!isFemale && (
          <img src="/assets/avatars/cowo/base.png" alt="Avatar Siswa" className="relative z-10 w-full h-full object-contain" />
        )}
        <img
          src={exprMap[avatar.expr] || exprMap.senyum}
          alt=""
          className={isFemale ? 'absolute z-30 object-contain' : 'absolute z-20 object-contain'}
          style={isFemale ? { width: '26.5%', left: '36.8%', top: '14.2%' } : { width: '28%', left: '35.5%', top: '14%' }}
        />
        <img
          src={hairMap[avatar.hair] || (isFemale ? hairMap['hijab-1'] : hairMap['belah-samping'])}
          alt=""
          className={isFemale ? 'absolute z-20 object-contain' : 'absolute z-30 object-contain'}
          style={isFemale ? { width: '68%', left: '16.35%', top: '1%', maxWidth: 'none', height: 'auto' } : { width: '52%', left: avatar.hair === 'keriting' ? '25.5%' : '24%', top: '-12.5%' }}
        />
        {avatar.glasses && avatar.glasses !== 'none' && glassesMap[avatar.glasses] && (
          <img
            src={glassesMap[avatar.glasses]}
            alt=""
            className="absolute z-40 object-contain"
            style={isFemale ? { width: '30.5%', left: '34.85%', top: '10.6%' } : { width: '35%', left: '31.2%', top: '10.2%' }}
          />
        )}
      </div>
    </div>
  );
}

// =========================================================
// MAIN REACT COMPONENT: ParentProfileApp
// =========================================================
function ParentProfileApp() {
  const routes = window.__APP_ROUTES__ || {
    home: '/',
    waliDashboard: '/wali/dashboard',
    waliProfile: '/wali/profile',
    logout: '/logout'
  };

  const fileInputRef = useRef(null);
  const dropdownRef = useRef(null);

  const authUser = window.__AUTH_USER__ || {};
  const linkedStudent = window.__LINKED_STUDENT__ || {};

  // Profile Wali Murid State
  const [profile, setProfile] = useState({
    name: authUser.name || 'Wali Murid',
    username: authUser.username || 'wali',
    email: authUser.email || '-',
    phone: authUser.phone || '-',
    address: '-',
    job: 'Wali Murid',
    registeredDate: authUser.registeredDate || '-',
    avatarUrl: null
  });

  // State Anak (Tertaut dari Database)
  const [studentInfo, setStudentInfo] = useState({
    userId: linkedStudent.userId || null,
    name: linkedStudent.name || 'Belum Tertaut',
    class: linkedStudent.class || 'Belum ada kelas',
    majorName: linkedStudent.majorName || 'SMK Mutuharjo',
    nisn: linkedStudent.nisn || '-',
    birthDate: linkedStudent.birthDate || '-',
    gender: linkedStudent.gender || '-',
    isFemale: Boolean(linkedStudent.isFemale),
    status: linkedStudent.status || '-',
    attendance: linkedStudent.attendance || '96%',
    averageGrade: linkedStudent.averageGrade || '88,5',
    childCount: linkedStudent.childCount ?? 0,
    avatarStorageKey: linkedStudent.avatarStorageKey || null
  });

  // UI Interactive States
  const [activeMenu, setActiveMenu] = useState(() => {
    const p = window.location.pathname || '';
    if (p.includes('/wali/dashboard') || p.includes('/wali/ringkasan')) return 'dashboard';
    return 'profil';
  });
  const [userDropdownOpen, setUserDropdownOpen] = useState(false);
  const [isEditProfileModalOpen, setIsEditProfileModalOpen] = useState(false);
  const [isChildDetailModalOpen, setIsChildDetailModalOpen] = useState(false);
  const [isAvatarModalOpen, setIsAvatarModalOpen] = useState(false);
  const [avatarTab, setAvatarTab] = useState('head');
  const [toastMessage, setToastMessage] = useState(null);

  const parentIsFemale = Boolean(authUser.isFemale);
  const parentAvatarStorageKey = `smk_mutuharjo_parent_avatar_v1_user_${authUser.id || 0}`;
  const [parentAvatarConfig, setParentAvatarConfig] = useState(() => {
    try {
      const saved = localStorage.getItem(parentAvatarStorageKey);
      if (saved) {
        const parsed = JSON.parse(saved);
        if (parsed && parsed.head && parsed.expr) return parsed;
      }
    } catch (e) {}
    return getDefaultParentAvatar(parentIsFemale);
  });
  const [draftAvatarConfig, setDraftAvatarConfig] = useState(parentAvatarConfig);

  const openAvatarEditor = () => {
    setDraftAvatarConfig(parentAvatarConfig);
    setAvatarTab('head');
    setIsAvatarModalOpen(true);
  };

  const saveParentAvatar = () => {
    setParentAvatarConfig(draftAvatarConfig);
    try {
      localStorage.setItem(parentAvatarStorageKey, JSON.stringify(draftAvatarConfig));
    } catch (e) {}
    setIsAvatarModalOpen(false);
    setToastMessage('Avatar wali murid berhasil diperbarui.');
  };

  // Edit Form Data
  const [editForm, setEditForm] = useState({ ...profile });

  // Close dropdown on click outside
  useEffect(() => {
    function handleClickOutside(event) {
      if (dropdownRef.current && !dropdownRef.current.contains(event.target)) {
        setUserDropdownOpen(false);
      }
    }
    document.addEventListener("mousedown", handleClickOutside);
    return () => document.removeEventListener("mousedown", handleClickOutside);
  }, []);

  // Kunci scroll halaman belakang saat modal terbuka
  useEffect(() => {
    const anyModalOpen = isAvatarModalOpen || isEditProfileModalOpen || isChildDetailModalOpen;
    if (anyModalOpen) {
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
  }, [isAvatarModalOpen, isEditProfileModalOpen, isChildDetailModalOpen]);

  const switchParentMenu = (menu) => {
    setActiveMenu(menu);
    setUserDropdownOpen(false);
    try {
      const targetUrl = menu === 'dashboard' ? (routes.waliDashboard || '/wali/dashboard') : (routes.waliProfile || '/wali/profile');
      window.history.replaceState({}, '', targetUrl);
    } catch (err) {}
    window.scrollTo({ top: 0, behavior: 'smooth' });
  };

  const showToast = (msg) => {
    setToastMessage(msg);
    setTimeout(() => setToastMessage(null), 3000);
  };

  const handleOpenEditModal = () => {
    setEditForm({ ...profile });
    setIsEditProfileModalOpen(true);
  };

  const handleSaveProfile = (e) => {
    e.preventDefault();
    setProfile({ ...editForm });
    setIsEditProfileModalOpen(false);
    showToast('Profil Wali Murid berhasil diperbarui!');
  };

  const handleAvatarChange = (e) => {
    const file = e.target.files[0];
    if (file) {
      const url = URL.createObjectURL(file);
      setProfile(prev => ({ ...prev, avatarUrl: url }));
      showToast('Foto profil baru berhasil diunggah!');
    }
  };

  return (
    <div className="min-h-screen bg-slate-50 pt-4 sm:pt-6 md:pt-8 px-4 sm:px-6 md:px-8 pb-3 font-sans flex flex-col selection:bg-blue-600 selection:text-white">

      {/* Toast Notification */}
      {toastMessage && (
        <div className="fixed bottom-6 right-6 z-50 bg-slate-900/95 text-white text-xs font-semibold px-4 py-3 rounded-2xl shadow-2xl flex items-center gap-2.5 border border-slate-700 animate-in fade-in slide-in-from-bottom-4 duration-200">
          <div className="w-5 h-5 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center">
            <Icons.Check className="w-3.5 h-3.5 text-emerald-400" />
          </div>
          <span>{toastMessage}</span>
        </div>
      )}

      {/* Hidden File Input for Avatar */}
      <input
        type="file"
        ref={fileInputRef}
        onChange={handleAvatarChange}
        accept="image/*"
        className="hidden"
      />

      {/* Main Container Layout */}
      <div className="max-w-7xl mx-auto w-full flex flex-col md:flex-row gap-6 items-start flex-1">

        {/* ========================================================= */}
        {/* 1. SIDEBAR KIRI (STICKY & SAMPAI KE BAWAH)                */}
        {/* ========================================================= */}
        <aside className="w-full md:w-64 bg-white rounded-3xl border border-slate-200 p-5 flex flex-col justify-between shadow-xs shrink-0 md:sticky md:top-8 md:h-[calc(100vh-4rem)] overflow-y-auto">
          
          {/* Top Section: Logo + Button + 8 Menus */}
          <div className="flex flex-col">
            {/* Logo Resmi SMK Mutuharjo */}
            <div className="flex items-center gap-3 px-1 pt-1 pb-1">
              <img
                src="/images/logo-smk-mutuharjo.png"
                alt="Logo SMK Mutuharjo"
                className="w-10 h-10 object-contain shrink-0 drop-shadow-xs"
                onError={(e) => {
                  e.target.style.display = 'none';
                  e.target.nextElementSibling.style.display = 'flex';
                }}
              />
              {/* Fallback Icon if logo missing */}
              <div className="w-10 h-10 rounded-xl bg-blue-600 items-center justify-center text-white hidden shrink-0">
                <Icons.Users className="w-5 h-5" />
              </div>
              <div className="min-w-0 text-left">
                <h2 className="text-sm font-extrabold text-slate-900 tracking-tight leading-tight uppercase truncate">SMK MUTUHARJO</h2>
                <p className="text-[11px] text-blue-600 font-semibold leading-tight mt-0.5">E-Learning</p>
              </div>
            </div>

            {/* Tombol "Dashboard" (Halaman Baru) */}
            <a
              href={routes.waliDashboard}
              className="w-full mt-4 rounded-xl py-2.5 px-4 flex items-center justify-center gap-2 text-xs font-semibold shadow-sm transition-all cursor-pointer bg-blue-600 hover:bg-blue-700 text-white shadow-blue-500/20"
            >
              <Icons.Home className="w-4 h-4" />
              <span>Dashboard</span>
            </a>

            {/* Navigasi Utama Sidebar */}
            <div className="flex flex-col gap-1 mt-5">
              <span className="text-[11px] font-bold uppercase tracking-wider text-slate-400 px-3 mb-1">
                MENU UTAMA
              </span>

              <nav className="flex flex-col gap-1 text-sm font-medium">
                {/* Profil Wali Murid */}
                <button
                  type="button"
                  onClick={() => switchParentMenu('profil')}
                  className="w-full text-left rounded-xl px-4 py-2.5 flex items-center gap-3 transition-all cursor-pointer bg-blue-50 text-blue-600 font-semibold border-l-4 border-blue-600 shadow-2xs"
                >
                  <Icons.User className="w-4 h-4 text-blue-600" />
                  <span>Profil</span>
                </button>
              </nav>
            </div>
          </div>

          {/* Bottom Section: Kartu Identitas Sekolah + Tombol Keluar */}
          <div className="flex flex-col mt-5">
            <div className="bg-blue-50/60 border border-blue-100 rounded-2xl p-4 text-center">
              <MiniSchoolIllustration />
              <h4 className="text-xs font-bold text-slate-800 mt-2">SMK Muhammadiyah 1 Sukoharjo</h4>
            </div>

            <div className="border-t border-slate-100 my-3"></div>

            <form method="POST" action={routes.logout} className="m-0">
              <input type="hidden" name="_token" value={document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')} />
              <button
                type="submit"
                className="w-full py-2 text-xs font-semibold text-slate-600 hover:text-red-600 hover:bg-red-50 rounded-xl flex items-center justify-center gap-2 transition cursor-pointer"
              >
                <Icons.Logout className="w-4 h-4 text-slate-400 group-hover:text-red-600" />
                <span>Keluar</span>
              </button>
            </form>
          </div>

        </aside>

        {/* ========================================================= */}
        {/* 2. MAIN CONTENT AREA                                      */}
        {/* ========================================================= */}
        <main className="flex-1 flex flex-col gap-4 min-w-0">

          {/* --- HERO BANNER ATAS (TETAP SAAT SCROLL + FADE MASK) --- */}
          <div className="sticky top-0 z-30 -mt-4 sm:-mt-6 md:-mt-8 pointer-events-none">
            <div className="bg-slate-50 pt-4 sm:pt-6 md:pt-8 pb-1">
              <div className="pointer-events-auto bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 text-white rounded-3xl p-4 sm:p-6 lg:px-7 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 lg:gap-6 shadow-md relative overflow-hidden">
            
            {/* Background Decorative Circles */}
            <div className="absolute -top-16 -right-16 w-48 h-48 rounded-full bg-white/10 pointer-events-none"></div>
            <div className="absolute -bottom-16 right-48 w-40 h-40 rounded-full bg-white/5 pointer-events-none"></div>

            <div className="z-10">
              <span className="bg-white/15 border border-white/25 text-xs font-medium px-3 py-1 rounded-full inline-block mb-2">
                {activeMenu === 'dashboard' ? 'SMK Mutuharjo > Dashboard' : 'SMK Mutuharjo > Profil'}
              </span>
              <h1 className="text-2xl font-bold tracking-tight text-white block">
                {activeMenu === 'dashboard' ? 'Dashboard Wali Murid' : 'Profil Wali Murid'}
              </h1>
              <p className="text-sm text-blue-100 mt-1">
                {activeMenu === 'dashboard'
                  ? 'Pantau perkembangan akademik, kehadiran, dan pengumuman sekolah untuk anak Anda.'
                  : 'Kelola informasi akun dan data keluarga Anda di SMK Mutuharjo E-Learning'}
              </p>
            </div>

            {/* Notification & Mini Profile Dropdown */}
            <div className="flex items-center gap-3 z-10 self-end md:self-auto">
              {/* Notification Bell */}
              <button
                type="button"
                title="1 Notifikasi Baru"
                onClick={() => showToast('1 Pengumuman Baru: Libur Semester Ganjil 2026/2027')}
                className="w-10 h-10 rounded-full bg-white/15 hover:bg-white/25 border border-white/20 flex items-center justify-center transition relative cursor-pointer"
              >
                <Icons.Bell className="w-5 h-5 text-white" />
                <span className="absolute -top-0.5 -right-0.5 w-4 h-4 rounded-full bg-rose-500 text-[10px] font-bold text-white flex items-center justify-center ring-2 ring-blue-600">
                  1
                </span>
              </button>

              {/* Profile Dropdown */}
              <div className="relative" ref={dropdownRef}>
                <button
                  type="button"
                  onClick={() => setUserDropdownOpen(!userDropdownOpen)}
                  className="flex items-center gap-2.5 bg-white/15 hover:bg-white/25 border border-white/25 rounded-full py-1.5 pl-1.5 pr-3 transition cursor-pointer"
                >
                  <div className="w-8 h-8 rounded-full bg-white text-blue-700 font-bold text-xs flex items-center justify-center shadow-xs">
                    PW
                  </div>
                  <span className="text-xs font-bold text-white">{profile.name}</span>
                  <Icons.ChevronDown className={`w-3.5 h-3.5 text-white/80 transition-transform duration-200 ${userDropdownOpen ? 'rotate-180' : ''}`} />
                </button>

                {/* Dropdown Menu */}
                {userDropdownOpen && (
                  <div className="absolute right-0 top-full mt-2 w-52 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-50 animate-in fade-in slide-in-from-top-2 duration-150 text-slate-800">
                    <div className="px-4 py-2 border-b border-slate-100">
                      <p className="text-xs font-bold text-slate-900">{profile.name}</p>
                      <p className="text-[10px] text-slate-400 font-mono">@{profile.username}</p>
                    </div>

                    <button
                      type="button"
                      onClick={() => { setUserDropdownOpen(false); handleOpenEditModal(); }}
                      className="w-full text-left flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-slate-700 hover:text-blue-600 hover:bg-blue-50/70 transition-colors cursor-pointer"
                    >
                      <Icons.User className="w-4 h-4 text-slate-400" />
                      <span>Ubah Profil</span>
                    </button>

                    <a
                      href={routes.waliDashboard}
                      className="w-full text-left flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-slate-700 hover:text-blue-600 hover:bg-blue-50/70 transition-colors cursor-pointer"
                    >
                      <Icons.Home className="w-4 h-4 text-slate-400" />
                      <span>Dashboard Wali</span>
                    </a>

                    <div className="border-t border-slate-100 my-1"></div>

                    <form method="POST" action={routes.logout} className="m-0">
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
            </div>
              </div>
            </div>
            <div className="h-5 bg-gradient-to-b from-slate-50 via-slate-50/80 to-transparent"></div>
          </div>

          {/* --- KARTU RINGKASAN PROFIL & RINGKASAN PANTAUAN (FULL WIDTH) --- */}
          <div className="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6">
            
            {/* Sisi Kiri (Identitas Wali Murid) */}
            <div className="flex items-center gap-5">
              <div className="relative isolate w-24 h-24 rounded-full bg-blue-100 shrink-0 shadow-xs">
                <ParentAvatarIllustration isFemale={parentIsFemale} avatarConfig={parentAvatarConfig} className="w-full h-full" />
                {/* Tombol Pensil Edit Avatar */}
                <button
                  type="button"
                  title="Edit Avatar"
                  onClick={openAvatarEditor}
                  className="absolute bottom-0 right-0 z-40 w-8 h-8 rounded-full bg-white border border-slate-200 text-blue-600 shadow-md flex items-center justify-center hover:bg-blue-50 transition cursor-pointer"
                >
                  <Icons.Pencil className="w-3.5 h-3.5 text-blue-600" />
                </button>
              </div>

              <div>
                <div className="flex items-center gap-2.5">
                  <h2 className="text-xl font-bold text-slate-900 tracking-tight">{profile.name}</h2>
                  <span className="bg-blue-50 text-blue-600 text-xs font-semibold px-2.5 py-1 rounded-full inline-flex items-center gap-1">
                    <Icons.User className="w-3 h-3 text-blue-600" />
                    <span>Wali Murid</span>
                  </span>
                </div>

                <div className="text-sm text-slate-600 space-y-1.5 mt-2.5">
                  <div className="flex items-center gap-2">
                    <Icons.Mail className="w-4 h-4 text-slate-400" />
                    <span>{profile.email}</span>
                  </div>
                  <div className="flex items-center gap-2">
                    <Icons.Phone className="w-4 h-4 text-slate-400" />
                    <span>{profile.phone}</span>
                  </div>
                  <div className="flex items-center gap-2 text-slate-500 text-xs">
                    <Icons.Calendar className="w-4 h-4 text-slate-400" />
                    <span>Terdaftar sejak {profile.registeredDate}</span>
                  </div>
                </div>
              </div>
            </div>

            {/* Sisi Kanan (Kotak Ringkasan Pantauan) */}
            <div className="bg-blue-50/50 border border-blue-100 rounded-2xl p-5 w-full lg:w-auto lg:min-w-[360px] shadow-2xs">
              <div className="flex items-center gap-2 text-sm font-bold text-slate-900 mb-4">
                <Icons.BarChart className="w-4 h-4 text-blue-600" />
                <span>Ringkasan Pantauan</span>
              </div>

              <div className="grid grid-cols-3 divide-x divide-slate-200 text-center">
                {/* 1. Anak Terdaftar */}
                <div className="px-3 flex flex-col items-center">
                  <div className="w-8 h-8 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center mb-1.5">
                    <Icons.Users className="w-4 h-4 text-blue-600" />
                  </div>
                  <span className="text-xl font-extrabold text-slate-900 leading-tight">{studentInfo.childCount}</span>
                  <span className="text-[11px] text-slate-500 font-medium mt-0.5">Anak Terdaftar</span>
                </div>

                {/* 2. Kehadiran */}
                <div className="px-3 flex flex-col items-center">
                  <div className="w-8 h-8 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center mb-1.5">
                    <Icons.Calendar className="w-4 h-4 text-blue-600" />
                  </div>
                  <span className="text-xl font-extrabold text-slate-900 leading-tight">{studentInfo.attendance}</span>
                  <span className="text-[11px] text-slate-500 font-medium mt-0.5">Kehadiran</span>
                </div>

                {/* 3. Rata-rata Nilai */}
                <div className="px-3 flex flex-col items-center">
                  <div className="w-8 h-8 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center mb-1.5">
                    <Icons.FileText className="w-4 h-4 text-blue-600" />
                  </div>
                  <span className="text-xl font-extrabold text-slate-900 leading-tight">{studentInfo.averageGrade}</span>
                  <span className="text-[11px] text-slate-500 font-medium mt-0.5">Rata-rata Nilai</span>
                </div>
              </div>
            </div>

          </div>

          {/* --- DASHBOARD WALI MURID (MENU PINDAHAN DARI SIDEBAR) --- */}
          {activeMenu === 'dashboard' && (
            <div className="space-y-6">
              <div className="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-slate-100 mb-5">
                  <div>
                    <h2 className="text-lg font-extrabold text-slate-900">Menu &amp; Layanan Wali Murid</h2>
                    <p className="text-xs text-slate-500 mt-0.5">Akses cepat pemantauan akademik, kehadiran, dan pengumuman sekolah untuk {studentInfo.name}.</p>
                  </div>
                  <span className="px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-bold self-start sm:self-auto">
                    {studentInfo.class}
                  </span>
                </div>

                <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                  <a
                    href="/wali/pemahaman"
                    className="group p-5 rounded-2xl border border-slate-200 bg-slate-50/50 hover:bg-white hover:border-blue-300 hover:shadow-md transition flex flex-col justify-between gap-3"
                  >
                    <div className="flex items-center gap-3">
                      <div className="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                        <Icons.TrendingUp className="w-5 h-5" />
                      </div>
                      <div>
                        <h3 className="text-sm font-bold text-slate-900 group-hover:text-blue-600 transition">Perkembangan Anak</h3>
                        <p className="text-[11px] text-slate-500">Nilai rata-rata {studentInfo.averageGrade}</p>
                      </div>
                    </div>
                    <span className="text-xs font-bold text-blue-600">Buka Perkembangan →</span>
                  </a>

                  <button
                    type="button"
                    onClick={() => setIsChildDetailModalOpen(true)}
                    className="group text-left p-5 rounded-2xl border border-slate-200 bg-slate-50/50 hover:bg-white hover:border-indigo-300 hover:shadow-md transition flex flex-col justify-between gap-3 cursor-pointer"
                  >
                    <div className="flex items-center gap-3">
                      <div className="w-10 h-10 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center shrink-0">
                        <Icons.Users className="w-5 h-5" />
                      </div>
                      <div>
                        <h3 className="text-sm font-bold text-slate-900 group-hover:text-indigo-600 transition">Anak Saya</h3>
                        <p className="text-[11px] text-slate-500">{studentInfo.name} • {studentInfo.class}</p>
                      </div>
                    </div>
                    <span className="text-xs font-bold text-indigo-600">Lihat Profil Anak →</span>
                  </button>

                  <a
                    href="/wali/kehadiran"
                    className="group p-5 rounded-2xl border border-slate-200 bg-slate-50/50 hover:bg-white hover:border-emerald-300 hover:shadow-md transition flex flex-col justify-between gap-3"
                  >
                    <div className="flex items-center gap-3">
                      <div className="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                        <Icons.Calendar className="w-5 h-5" />
                      </div>
                      <div>
                        <h3 className="text-sm font-bold text-slate-900 group-hover:text-emerald-600 transition">Kehadiran &amp; Jadwal</h3>
                        <p className="text-[11px] text-slate-500">Kehadiran {studentInfo.attendance}</p>
                      </div>
                    </div>
                    <span className="text-xs font-bold text-emerald-600">Lihat Kehadiran →</span>
                  </a>

                  <a
                    href="/wali/ringkasan-detail"
                    className="group p-5 rounded-2xl border border-slate-200 bg-slate-50/50 hover:bg-white hover:border-amber-300 hover:shadow-md transition flex flex-col justify-between gap-3"
                  >
                    <div className="flex items-center gap-3">
                      <div className="w-10 h-10 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                        <Icons.Megaphone className="w-5 h-5" />
                      </div>
                      <div>
                        <h3 className="text-sm font-bold text-slate-900 group-hover:text-amber-600 transition">Pengumuman Sekolah</h3>
                        <p className="text-[11px] text-slate-500">Info resmi &amp; catatan wali kelas</p>
                      </div>
                    </div>
                    <span className="text-xs font-bold text-amber-600">Lihat Pengumuman →</span>
                  </a>

                  <a
                    href="/hubungi-admin"
                    className="group p-5 rounded-2xl border border-slate-200 bg-slate-50/50 hover:bg-white hover:border-slate-300 hover:shadow-md transition flex flex-col justify-between gap-3"
                  >
                    <div className="flex items-center gap-3">
                      <div className="w-10 h-10 rounded-xl bg-slate-200 text-slate-700 flex items-center justify-center shrink-0">
                        <Icons.HelpCircle className="w-5 h-5" />
                      </div>
                      <div>
                        <h3 className="text-sm font-bold text-slate-900 group-hover:text-blue-600 transition">Bantuan</h3>
                        <p className="text-[11px] text-slate-500">Hubungi Admin Sekolah</p>
                      </div>
                    </div>
                    <span className="text-xs font-bold text-slate-700">Buka Bantuan →</span>
                  </a>
                </div>
              </div>
            </div>
          )}

          {/* --- INFORMASI ANAK (TANPA INFORMASI PRIBADI) --- */}
          <div className={activeMenu === 'dashboard' ? 'hidden' : 'grid grid-cols-1 gap-6 items-stretch'}>
            {/* Kartu "Informasi Anak" */}
            <div className="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col justify-between">
              <div>
                <div className="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
                  <div className="flex items-center gap-2.5">
                    <div className="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                      <Icons.Users className="w-4 h-4 text-blue-600" />
                    </div>
                    <h3 className="text-base font-bold text-slate-900">Informasi Anak</h3>
                  </div>

                  <button
                    type="button"
                    onClick={() => setIsChildDetailModalOpen(true)}
                    className="border border-blue-200 text-blue-600 hover:bg-blue-50 rounded-full px-3.5 py-1.5 text-xs font-semibold flex items-center gap-1.5 transition cursor-pointer"
                  >
                    <Icons.Eye className="w-3.5 h-3.5 text-blue-600" />
                    <span>Lihat Detail</span>
                  </button>
                </div>

                {/* Anak Detail Box */}
                <div className="flex flex-col sm:flex-row items-center sm:items-start gap-5 mt-2">
                  {/* Avatar Siswa */}
                  <div className="w-24 h-24 rounded-full bg-blue-100 shrink-0 shadow-xs overflow-hidden">
                    <StudentAvatarIllustration student={studentInfo} className="w-full h-full" />
                  </div>

                  {/* Info Siswa */}
                  <div className="flex-1 w-full">
                    <div className="text-center sm:text-left">
                      <h4 className="text-base font-bold text-slate-900">{studentInfo.name}</h4>
                      <span className="bg-blue-50 text-blue-600 text-xs font-semibold px-2.5 py-0.5 rounded-full inline-block mt-1 mb-2">
                        {studentInfo.class}
                      </span>
                    </div>

                    <div className="divide-y divide-slate-100 text-sm w-full">
                      <div className="py-1.5 flex justify-between items-center text-xs">
                        <span className="text-slate-500 font-medium w-28">NISN</span>
                        <span className="text-slate-400 px-1">:</span>
                        <span className="font-semibold text-slate-800 font-mono flex-1 text-right sm:text-left">{studentInfo.nisn}</span>
                      </div>
                      <div className="py-1.5 flex justify-between items-center text-xs">
                        <span className="text-slate-500 font-medium w-28">Tanggal Lahir</span>
                        <span className="text-slate-400 px-1">:</span>
                        <span className="font-semibold text-slate-800 flex-1 text-right sm:text-left">{studentInfo.birthDate}</span>
                      </div>
                      <div className="py-1.5 flex justify-between items-center text-xs">
                        <span className="text-slate-500 font-medium w-28">Jenis Kelamin</span>
                        <span className="text-slate-400 px-1">:</span>
                        <span className="font-semibold text-slate-800 flex-1 text-right sm:text-left">{studentInfo.gender}</span>
                      </div>
                      <div className="py-1.5 flex justify-between items-center text-xs">
                        <span className="text-slate-500 font-medium w-28">Status</span>
                        <span className="text-slate-400 px-1">:</span>
                        <span className="font-bold text-emerald-600 flex-1 text-right sm:text-left flex items-center gap-1 sm:justify-start justify-end">
                          <span className="w-1.5 h-1.5 rounded-full bg-emerald-500 inline-block"></span>
                          <span>{studentInfo.status}</span>
                        </span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

          </div>

          {/* --- KARTU BAWAH: AKTIVITAS TERBARU --- */}
          <div className="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
            <div className="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
              <div className="flex items-center gap-2.5">
                <div className="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                  <Icons.Clock className="w-4 h-4 text-blue-600" />
                </div>
                <h3 className="text-base font-bold text-slate-900">Aktivitas Terbaru</h3>
              </div>

              <button
                type="button"
                onClick={() => showToast('Membuka seluruh riwayat aktivitas pantauan anak...')}
                className="border border-slate-200 text-slate-600 hover:text-blue-600 hover:bg-slate-50 rounded-full px-3.5 py-1 text-xs font-semibold flex items-center gap-1 transition cursor-pointer"
              >
                <span>Lihat Semua</span>
                <span>&gt;</span>
              </button>
            </div>

            {/* 3 Baris Log Aktivitas */}
            <div className="flex flex-col gap-3">
              {/* Log 1: Melihat Nilai Tugas */}
              <div className="flex items-center justify-between gap-4 p-3 rounded-xl hover:bg-slate-50/70 transition-colors">
                <div className="flex items-center gap-3.5">
                  <div className="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                    <Icons.FileText className="w-5 h-5 text-blue-600" />
                  </div>
                  <div>
                    <h4 className="text-xs font-bold text-slate-800">Melihat nilai tugas: Praktik UI/UX Slicing</h4>
                    <p className="text-[11px] text-slate-400 mt-0.5">21 November 2026, 14:30 WIB</p>
                  </div>
                </div>
                <span className="bg-blue-50 text-blue-600 text-xs font-bold px-3 py-1 rounded-full shrink-0">
                  Nilai: 85
                </span>
              </div>

              {/* Log 2: Membaca Pengumuman */}
              <div className="flex items-center justify-between gap-4 p-3 rounded-xl hover:bg-slate-50/70 transition-colors">
                <div className="flex items-center gap-3.5">
                  <div className="w-10 h-10 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                    <Icons.Megaphone className="w-5 h-5 text-emerald-600" />
                  </div>
                  <div>
                    <h4 className="text-xs font-bold text-slate-800">Membaca pengumuman: Libur Semester Ganjil 2026/2027</h4>
                    <p className="text-[11px] text-slate-400 mt-0.5">21 November 2026, 10:15 WIB</p>
                  </div>
                </div>
                <span className="bg-emerald-50 text-emerald-600 text-xs font-bold px-3 py-1 rounded-full shrink-0">
                  Pengumuman
                </span>
              </div>

              {/* Log 3: Melihat Jadwal Pelajaran */}
              <div className="flex items-center justify-between gap-4 p-3 rounded-xl hover:bg-slate-50/70 transition-colors">
                <div className="flex items-center gap-3.5">
                  <div className="w-10 h-10 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center shrink-0">
                    <Icons.Calendar className="w-5 h-5 text-purple-600" />
                  </div>
                  <div>
                    <h4 className="text-xs font-bold text-slate-800">Melihat jadwal pelajaran</h4>
                    <p className="text-[11px] text-slate-400 mt-0.5">20 November 2026, 08:20 WIB</p>
                  </div>
                </div>
                <span className="bg-purple-50 text-purple-600 text-xs font-bold px-3 py-1 rounded-full shrink-0">
                  Jadwal
                </span>
              </div>
            </div>
          </div>

          {/* --- FOOTER RATA TENGAH --- */}
          <footer className="text-center py-2 text-xs font-medium text-slate-400">
            © 2026 SMK Muhammadiyah 1 Sukoharjo • SMK Mutuharjo E-Learning
          </footer>

        </main>

      </div>

      {/* ========================================================= */}
      {/* MODAL 1: UBAH PROFIL WALI MURID                           */}
      {/* ========================================================= */}
      {isEditProfileModalOpen && (
        <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-xs animate-in fade-in duration-150" data-lenis-prevent="true">
          <div className="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-slate-200 animate-in zoom-in-95 duration-150" data-lenis-prevent="true">
            <div className="flex items-center justify-between pb-4 border-b border-slate-100">
              <div className="flex items-center gap-2">
                <div className="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                  <Icons.Pencil className="w-4 h-4 text-blue-600" />
                </div>
                <h3 className="text-base font-bold text-slate-900">Ubah Informasi Pribadi</h3>
              </div>
              <button
                type="button"
                onClick={() => setIsEditProfileModalOpen(false)}
                className="text-slate-400 hover:text-slate-600 p-1 rounded-lg hover:bg-slate-100 transition cursor-pointer"
              >
                <Icons.X className="w-5 h-5" />
              </button>
            </div>

            <form onSubmit={handleSaveProfile} className="mt-4 flex flex-col gap-3.5">
              <div>
                <label className="text-xs font-bold text-slate-700 block mb-1">Nama Lengkap</label>
                <input
                  type="text"
                  required
                  value={editForm.name}
                  onChange={(e) => setEditForm({ ...editForm, name: e.target.value })}
                  className="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-blue-600 bg-slate-50/50"
                />
              </div>

              <div className="grid grid-cols-2 gap-3">
                <div>
                  <label className="text-xs font-bold text-slate-700 block mb-1">Username</label>
                  <input
                    type="text"
                    required
                    value={editForm.username}
                    onChange={(e) => setEditForm({ ...editForm, username: e.target.value })}
                    className="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-blue-600 bg-slate-50/50"
                  />
                </div>
                <div>
                  <label className="text-xs font-bold text-slate-700 block mb-1">Pekerjaan</label>
                  <input
                    type="text"
                    required
                    value={editForm.job}
                    onChange={(e) => setEditForm({ ...editForm, job: e.target.value })}
                    className="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-blue-600 bg-slate-50/50"
                  />
                </div>
              </div>

              <div className="grid grid-cols-2 gap-3">
                <div>
                  <label className="text-xs font-bold text-slate-700 block mb-1">Email</label>
                  <input
                    type="email"
                    required
                    value={editForm.email}
                    onChange={(e) => setEditForm({ ...editForm, email: e.target.value })}
                    className="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-blue-600 bg-slate-50/50"
                  />
                </div>
                <div>
                  <label className="text-xs font-bold text-slate-700 block mb-1">Nomor Telepon</label>
                  <input
                    type="text"
                    required
                    value={editForm.phone}
                    onChange={(e) => setEditForm({ ...editForm, phone: e.target.value })}
                    className="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-blue-600 bg-slate-50/50"
                  />
                </div>
              </div>

              <div>
                <label className="text-xs font-bold text-slate-700 block mb-1">Alamat Tinggal</label>
                <textarea
                  rows="2"
                  required
                  value={editForm.address}
                  onChange={(e) => setEditForm({ ...editForm, address: e.target.value })}
                  className="w-full text-xs px-3.5 py-2 rounded-xl border border-slate-200 focus:outline-none focus:border-blue-600 bg-slate-50/50"
                ></textarea>
              </div>

              <div className="flex items-center justify-end gap-2.5 pt-4 border-t border-slate-100 mt-2">
                <button
                  type="button"
                  onClick={() => setIsEditProfileModalOpen(false)}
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

      {/* ========================================================= */}
      {/* MODAL 2: DETAIL LENGKAP SISWA (ANDI PRATAMA)              */}
      {/* ========================================================= */}
      {isChildDetailModalOpen && (
        <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-xs animate-in fade-in duration-150" data-lenis-prevent="true">
          <div className="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-slate-200 animate-in zoom-in-95 duration-150" data-lenis-prevent="true">
            <div className="flex items-center justify-between pb-4 border-b border-slate-100">
              <div className="flex items-center gap-2">
                <div className="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                  <Icons.Users className="w-4 h-4 text-blue-600" />
                </div>
                <h3 className="text-base font-bold text-slate-900">Detail Siswa Terdaftar</h3>
              </div>
              <button
                type="button"
                onClick={() => setIsChildDetailModalOpen(false)}
                className="text-slate-400 hover:text-slate-600 p-1 rounded-lg hover:bg-slate-100 transition cursor-pointer"
              >
                <Icons.X className="w-5 h-5" />
              </button>
            </div>

            <div className="mt-4 flex flex-col items-center text-center pb-3">
              <div className="w-20 h-20 rounded-full bg-blue-100 shadow-xs mb-3 overflow-hidden">
                <StudentAvatarIllustration student={studentInfo} className="w-full h-full" />
              </div>
              <h4 className="text-base font-bold text-slate-900">{studentInfo.name}</h4>
              <span className="bg-blue-50 text-blue-600 text-xs font-semibold px-3 py-0.5 rounded-full mt-1">
                {studentInfo.class} • {studentInfo.majorName}
              </span>
            </div>

            <div className="divide-y divide-slate-100 text-xs mt-2 border-t border-b border-slate-100">
              <div className="py-2 flex justify-between">
                <span className="text-slate-500 font-medium">Nomor Induk Siswa Nasional (NISN)</span>
                <span className="font-semibold text-slate-800 font-mono">{studentInfo.nisn}</span>
              </div>
              <div className="py-2 flex justify-between">
                <span className="text-slate-500 font-medium">Tempat, Tanggal Lahir</span>
                <span className="font-semibold text-slate-800">Sukoharjo, {studentInfo.birthDate}</span>
              </div>
              <div className="py-2 flex justify-between">
                <span className="text-slate-500 font-medium">Jenis Kelamin</span>
                <span className="font-semibold text-slate-800">{studentInfo.gender}</span>
              </div>
              <div className="py-2 flex justify-between">
                <span className="text-slate-500 font-medium">Tingkat Kehadiran Semester Ini</span>
                <span className="font-bold text-emerald-600">{studentInfo.attendance} (Sangat Baik)</span>
              </div>
              <div className="py-2 flex justify-between">
                <span className="text-slate-500 font-medium">Rata-rata Nilai Akademik</span>
                <span className="font-bold text-blue-600">{studentInfo.averageGrade} (Predikat A)</span>
              </div>
              <div className="py-2 flex justify-between">
                <span className="text-slate-500 font-medium">Status Siswa</span>
                <span className="font-bold text-emerald-600 flex items-center gap-1">
                  <span className="w-2 h-2 rounded-full bg-emerald-500"></span>
                  <span>Aktif di SMK Mutuharjo</span>
                </span>
              </div>
            </div>

            <div className="flex items-center justify-end gap-2.5 pt-4 mt-2">
              <button
                type="button"
                onClick={() => setIsChildDetailModalOpen(false)}
                className="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold transition shadow-sm shadow-blue-500/20 cursor-pointer"
              >
                Tutup
              </button>
            </div>
          </div>
        </div>
      )}

      {/* ======================================================= */}
      {/* MODAL EDIT AVATAR WALI MURID (SESUAI GENDER ADMIN)      */}
      {/* ======================================================= */}
      {isAvatarModalOpen && (
        <div
          className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4"
          onClick={(e) => e.target === e.currentTarget && setIsAvatarModalOpen(false)}
        >
          <div className="bg-white rounded-3xl max-w-md w-full shadow-2xl border border-slate-200/80 overflow-hidden flex flex-col max-h-[92vh]">
            {/* Top Bar: X | Edit Avatar | SELESAI */}
            <div className="flex items-center justify-between px-5 py-3.5 bg-white border-b border-slate-100 shrink-0">
              <button
                type="button"
                onClick={() => setIsAvatarModalOpen(false)}
                className="w-8 h-8 rounded-full hover:bg-slate-100 text-slate-500 flex items-center justify-center text-base font-semibold cursor-pointer"
                aria-label="Tutup"
              >
                ✕
              </button>
              <h3 className="text-sm font-extrabold text-slate-900">Edit Avatar</h3>
              <button
                type="button"
                onClick={saveParentAvatar}
                className="text-xs font-extrabold uppercase tracking-wide text-blue-600 hover:text-blue-700 cursor-pointer px-1 py-1"
              >
                SELESAI
              </button>
            </div>

            {/* Stage Preview Biru Lembut + Pill Role & Gender */}
            <div className="relative bg-gradient-to-b from-sky-100/80 via-blue-100/70 to-blue-100/95 h-56 flex items-end justify-center overflow-hidden shrink-0">
              <div className="w-52 h-52 translate-y-2">
                <ParentAvatarIllustration isFemale={parentIsFemale} avatarConfig={draftAvatarConfig} rounded={false} className="w-full h-full" />
              </div>

              <span className="absolute bottom-3 left-3.5 px-3 py-1 rounded-full bg-white/95 border border-slate-200/80 text-[11px] font-bold text-slate-800 shadow-xs">
                Role: Wali Murid
              </span>
              <span className="absolute bottom-3 right-3.5 px-3 py-1 rounded-full bg-white/95 border border-slate-200/80 text-[11px] font-bold text-slate-800 shadow-xs">
                Gender: {authUser.gender}
              </span>
            </div>

            {/* Tab Bar: Rambut/Hijab | Ekspresi */}
            <div className="grid grid-cols-2 border-b border-slate-200 bg-white shrink-0">
              <button
                type="button"
                onClick={() => setAvatarTab('head')}
                className={`py-3 flex flex-col items-center justify-center gap-1 text-xs font-bold border-b-2 transition cursor-pointer ${avatarTab === 'head' ? 'border-blue-600 text-blue-600' : 'border-transparent text-slate-500 hover:text-slate-700'}`}
              >
                <svg className="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                  <path strokeLinecap="round" strokeLinejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                <span>{parentIsFemale ? 'Hijab' : 'Rambut'}</span>
              </button>
              <button
                type="button"
                onClick={() => setAvatarTab('expr')}
                className={`py-3 flex flex-col items-center justify-center gap-1 text-xs font-bold border-b-2 transition cursor-pointer ${avatarTab === 'expr' ? 'border-blue-600 text-blue-600' : 'border-transparent text-slate-500 hover:text-slate-700'}`}
              >
                <svg className="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                  <path strokeLinecap="round" strokeLinejoin="round" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>Ekspresi</span>
              </button>
            </div>

            {/* Konten Pilihan Grid 3 Kolom */}
            <div className="p-5 overflow-y-auto space-y-3 bg-white flex-1">
              <div className="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
                {avatarTab === 'head'
                  ? (parentIsFemale ? 'STYLING HIJAB' : 'STYLING RAMBUT')
                  : 'EKSPRESI WAJAH'}
              </div>

              <div className="grid grid-cols-3 gap-3">
                {(avatarTab === 'head'
                  ? (parentIsFemale ? PARENT_AVATAR_ASSETS.female.headOptions : PARENT_AVATAR_ASSETS.male.headOptions)
                  : (parentIsFemale ? PARENT_AVATAR_ASSETS.female.exprOptions : PARENT_AVATAR_ASSETS.male.exprOptions)
                ).map(opt => {
                  const selected = avatarTab === 'head'
                    ? draftAvatarConfig.head === opt.id
                    : draftAvatarConfig.expr === opt.id;
                  return (
                    <button
                      key={opt.id}
                      type="button"
                      onClick={() => setDraftAvatarConfig(prev => avatarTab === 'head' ? { ...prev, head: opt.id } : { ...prev, expr: opt.id })}
                      className={`p-3 rounded-2xl border text-center transition cursor-pointer flex flex-col items-center justify-center gap-2 ${selected ? 'border-sky-500 bg-sky-50/70 ring-1 ring-sky-400' : 'border-slate-200 bg-white hover:bg-slate-50'}`}
                    >
                      <div className="w-12 h-12 flex items-center justify-center">
                        <img src={opt.src} alt={opt.label} className="w-full h-full object-contain" />
                      </div>
                      <div className={`text-[11px] font-bold leading-tight ${selected ? 'text-blue-700' : 'text-slate-700'}`}>
                        {opt.label}
                      </div>
                    </button>
                  );
                })}
              </div>
            </div>

            {/* Footer Lock Banner */}
            <div className="px-5 py-3 bg-amber-50/90 border-t border-amber-100 flex items-center gap-2 text-[11px] text-amber-800 shrink-0">
              <svg className="w-3.5 h-3.5 text-amber-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                <path strokeLinecap="round" strokeLinejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
              </svg>
              <span><strong className="font-bold">Akun Resmi Sekolah:</strong> Role &amp; Gender dikunci sesuai data Admin Sekolah.</span>
            </div>
          </div>
        </div>
      )}

    </div>
  );
}

const root = ReactDOM.createRoot(document.getElementById('root'));
root.render(<ParentProfileApp />);
    </script>
    @endverbatim
</body>
</html>
