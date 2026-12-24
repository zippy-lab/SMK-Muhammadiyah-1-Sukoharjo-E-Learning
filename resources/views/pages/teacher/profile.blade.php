<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Profil Guru - SMK Mutuharjo E-Learning</title>
    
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
    <!-- Error Catcher -->
    <script>
        window.onerror = function(msg, url, lineNo, columnNo, error) {
            console.error('Captured window.onerror:', { msg, url, lineNo, columnNo, error });
            var errDiv = document.getElementById('debug-error-box');
            if (!errDiv) {
                errDiv = document.createElement('div');
                errDiv.id = 'debug-error-box';
                errDiv.style.cssText = 'position:fixed;top:10px;left:10px;right:10px;z-index:999999;background:#fee2e2;border:2px solid #ef4444;color:#991b1b;padding:16px;border-radius:12px;font-family:monospace;font-size:13px;white-space:pre-wrap;box-shadow:0 10px 15px -3px rgba(0,0,0,0.1);max-height:80vh;overflow:auto;';
                document.body.prepend(errDiv);
            }
            errDiv.innerHTML = '<h3 style="margin:0 0 8px 0;font-weight:bold;color:#b91c1c;">⚠️ Terdeteksi Error JavaScript / Kompilasi:</h3>' + 
                '<div><strong>Pesan:</strong> ' + msg + '</div>' +
                '<div><strong>Lokasi:</strong> ' + url + ':' + lineNo + ':' + columnNo + '</div>' +
                (error && error.stack ? '<pre style="margin-top:8px;font-size:11px;background:#fef2f2;padding:8px;border-radius:6px;overflow:auto;">' + error.stack + '</pre>' : '');
            return false;
        };
    </script>
    <!-- React 18 & Babel UMD with crossorigin -->
    <script crossorigin src="https://unpkg.com/react@18/umd/react.development.js"></script>
    <script crossorigin src="https://unpkg.com/react-dom@18/umd/react-dom.development.js"></script>
    <script crossorigin src="https://unpkg.com/@babel/standalone/babel.min.js"></script>
    @include('partials.animations')
</head>
<body class="bg-slate-50 font-sans antialiased text-slate-800 min-h-screen">
    <div id="root"></div>

    <script>
        window.__APP_ROUTES__ = {
            home: {!! json_encode(route('home')) !!},
            teacherDashboard: {!! json_encode(route('guru.dashboard')) !!},
            teacherPortal: {!! json_encode(route('guru.portal')) !!},
            teacherSchedule: {!! json_encode(route('guru.schedule')) !!},
            teacherHomeroom: {!! json_encode(route('guru.homeroom')) !!},
            teacherProfile: {!! json_encode(route('guru.profil')) !!},
            logout: {!! json_encode(route('logout')) !!}
        };

        @php
            $__authUser = Auth::user();
            $__tId = Auth::id();
            $__tScheds = ($__tId && \Illuminate\Support\Facades\Schema::hasTable('class_schedules'))
                ? \Illuminate\Support\Facades\DB::table('class_schedules as cs')
                    ->leftJoin('subjects as s', 's.id', '=', 'cs.subject_id')
                    ->leftJoin('class_groups as cg', 'cg.id', '=', 'cs.class_id')
                    ->where('cs.teacher_id', $__tId)
                    ->select('cs.id', 'cs.class_id', 'cs.day_of_week', 'cs.start_time', 'cs.end_time', 's.name as subject_name', 'cg.name as class_name')
                    ->orderByRaw("FIELD(cs.day_of_week, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu')")
                    ->orderBy('cs.start_time')
                    ->get()
                : collect();
            $__tSubjects = $__tScheds->pluck('subject_name')->filter()->unique()->values()->all();
            $__tClasses = $__tScheds->pluck('class_name')->filter()->unique()->values()->all();
            $__tClassCount = $__tScheds->pluck('class_id')->filter()->unique()->count();
            $__tSessionCount = $__tScheds->count();
            $__tMinutes = $__tScheds->sum(function ($r) {
                if (empty($r->start_time) || empty($r->end_time)) return 0;
                $s = strtotime('1970-01-01 ' . $r->start_time);
                $e = strtotime('1970-01-01 ' . $r->end_time);
                return ($s && $e && $e > $s) ? (int) round(($e - $s) / 60) : 0;
            });
            $__tHoursLabel = $__tSessionCount > 0
                ? ($__tMinutes > 0 ? round($__tMinutes / 60, 1) . ' Jam/Minggu (' . $__tSessionCount . ' Sesi)' : $__tSessionCount . ' Sesi/Minggu')
                : '0 Jam/Minggu';

            $__homeroomNames = ($__tId && \Illuminate\Support\Facades\Schema::hasTable('class_group_homeroom_assignments'))
                ? \Illuminate\Support\Facades\DB::table('class_group_homeroom_assignments as h')
                    ->join('class_groups as cg', 'cg.id', '=', 'h.class_group_id')
                    ->where('h.teacher_user_id', $__tId)
                    ->whereNull('h.ends_on')
                    ->pluck('cg.name')
                    ->filter()
                    ->unique()
                    ->values()
                    ->all()
                : [];

            $__tProfile = ($__tId && \Illuminate\Support\Facades\Schema::hasTable('teacher_profiles'))
                ? \Illuminate\Support\Facades\DB::table('teacher_profiles')->where('user_id', $__tId)->first()
                : null;
            $__tGenderRaw = strtoupper(trim((string) ($__authUser->gender ?? '')));
            $__tGenderLabel = $__tGenderRaw === 'P' || str_contains(strtolower($__tGenderRaw), 'perempuan') ? 'Perempuan' : 'Laki-laki';
        @endphp

        window.__AUTH_TEACHER__ = {
            name: {!! json_encode($__authUser ? $__authUser->name : 'Guru SMK Mutuharjo') !!},
            username: {!! json_encode($__authUser ? ($__authUser->username ?? 'guru') : 'guru') !!},
            email: {!! json_encode($__authUser ? ($__authUser->email ?? '-') : '-') !!},
            phone: {!! json_encode($__authUser->phone ?? '-') !!},
            gender: {!! json_encode($__tGenderLabel) !!},
            position: {!! json_encode($__tProfile->display_title ?? (count($__tSubjects) > 0 ? 'Guru ' . implode(', ', $__tSubjects) : 'Guru Pengampu')) !!},
            schoolName: 'SMK Muhammadiyah 1 Sukoharjo',
            registeredDate: {!! json_encode($__authUser && $__authUser->created_at ? \Illuminate\Support\Carbon::parse($__authUser->created_at)->translatedFormat('d F Y') : '-') !!},
            subject: {!! json_encode(count($__tSubjects) > 0 ? implode(', ', $__tSubjects) : 'Belum ada penugasan mapel') !!},
            homeroomClass: {!! json_encode(count($__homeroomNames) > 0 ? implode(', ', $__homeroomNames) : 'Bukan Wali Kelas') !!},
            totalClasses: {!! json_encode((string) $__tClassCount) !!},
            totalTeachingHours: {!! json_encode($__tHoursLabel) !!},
            teachingRoom: {!! json_encode(count($__tClasses) > 0 ? implode(', ', $__tClasses) : '-') !!},
            teachingStatus: {!! json_encode($__tSessionCount > 0 ? 'Aktif' : 'Belum Ada Jadwal') !!},
            lastPasswordChange: '-',
            avatarStorageKey: {!! json_encode(Auth::check() ? ('smk_mutuharjo_avatar_v2_user_' . Auth::id()) : 'smk_mutuharjo_avatar_v2') !!}
        };

        @php
            $__tScheduleRows = $__tScheds->map(function ($r) {
                $st = $r->start_time ? substr((string) $r->start_time, 0, 5) : '07:00';
                $et = $r->end_time ? substr((string) $r->end_time, 0, 5) : '08:30';
                $clsName = $r->class_name ?: '-';
                return [
                    'id' => (int) $r->id,
                    'day' => ucfirst(strtolower(trim((string) ($r->day_of_week ?: 'Senin')))),
                    'time' => str_replace(':', '.', $st) . ' - ' . str_replace(':', '.', $et),
                    'subject' => $r->subject_name ?: 'Mata Pelajaran',
                    'class' => $clsName,
                    'room' => 'Ruang ' . $clsName,
                    'status' => 'Aktif',
                ];
            })->values()->all();
            $__hrs = intdiv((int) $__tMinutes, 60);
            $__mins = (int) $__tMinutes % 60;
            $__totalHoursText = $__tSessionCount > 0
                ? ($__hrs > 0 ? ($__mins > 0 ? "{$__hrs} Jam {$__mins} Menit" : "{$__hrs} Jam") : "{$__mins} Menit")
                : '0 Jam';
        @endphp
        window.__TEACHER_SCHEDULES__ = {!! json_encode($__tScheduleRows) !!};
        window.__TEACHER_SCHEDULE_STATS__ = {
            totalSchedules: {{ (int) $__tSessionCount }},
            totalClasses: {{ (int) $__tClassCount }},
            totalHoursText: {!! json_encode($__totalHoursText) !!}
        };
    </script>

    @verbatim
    <script type="text/babel">
const { useState, useRef, useEffect, useMemo, useCallback } = React;

const MotionCard = window.MotionCard || (({ children, className = '', ...props }) => (
  <div className={className} {...props}>{children}</div>
));

const AnimatedHeading = window.AnimatedHeading || (({ text = '', as = 'h2', className = '', ...props }) => {
  const Comp = as;
  return <Comp className={className} {...props}>{text}</Comp>;
});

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
  User: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
    </svg>
  ),
  Users: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
    </svg>
  ),
  StarGroup: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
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
  BarChart: ({ className = "w-4 h-4 text-blue-600" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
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
  Layers: ({ className = "w-4 h-4 text-blue-600" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" />
    </svg>
  ),
  Clock: ({ className = "w-4 h-4 text-blue-600" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <circle cx="12" cy="12" r="10" />
      <path strokeLinecap="round" strokeLinejoin="round" d="M12 6v6l4 2" />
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
  Megaphone: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
    </svg>
  ),
  Folder: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
    </svg>
  ),
  Search: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
    </svg>
  ),
  Eye: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
      <path strokeLinecap="round" strokeLinejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
    </svg>
  ),
  Note: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
    </svg>
  ),
  Filter: ({ className = "w-4 h-4" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
    </svg>
  )
};

// DATA SISWA KELAS WALI
const HOMEROOM_STUDENTS = [
  { id: 1, nisn: '0123456789', name: 'Ahmad Rafa Alfarizi', gender: 'Laki-laki', status: 'Aktif', attendance: '98%', note: 'Siswa aktif, ketua kelas perwalian periode 2026/2027.' },
  { id: 2, nisn: '0123456790', name: 'Aisyah Nur Fadila', gender: 'Perempuan', status: 'Aktif', attendance: '100%', note: 'Juara 1 LKS Web Technologies tingkat Kabupaten Sukoharjo.' },
  { id: 3, nisn: '0123456791', name: 'Dimas Putra Pratama', gender: 'Laki-laki', status: 'Aktif', attendance: '95%', note: 'Perlu sedikit motivasi tambahan pada mata pelajaran logika pemrograman.' },
  { id: 4, nisn: '0123456792', name: 'Nadira Salma Azzahra', gender: 'Perempuan', status: 'Aktif', attendance: '97%', note: 'Sangat teliti dalam pembuatan desain antarmuka Figma dan UI/UX.' },
  { id: 5, nisn: '0123456793', name: 'Rizky Aditya Maulana', gender: 'Laki-laki', status: 'Aktif', attendance: '94%', note: 'Portofolio backend Laravel sudah tersusun dengan rapi di repository Git.' }
];

function TeacherProfileApp() {
  const teacher = window.__AUTH_TEACHER__ || {};
  const routes = window.__APP_ROUTES__ || {};

  // TAB MENU UTAMA: default 'profil' (Kelas Wali dipindahkan ke Dashboard Guru)
  const [mainTab, setMainTab] = useState('profil');

  const [profile, setProfile] = useState({
    name: teacher.name || 'Bpk. Hendra Gunawan',
    username: teacher.username || 'hendra_gunawan',
    email: teacher.email || 'hendra.gunawan@smkmuh1-skh.sch.id',
    phone: teacher.phone || '0812 3456 7890',
    gender: teacher.gender || 'Laki-laki',
    position: teacher.position || 'Guru Pemrograman Web Dasar',
    schoolName: teacher.schoolName || 'SMK Muhammadiyah 1 Sukoharjo',
    registeredDate: teacher.registeredDate || '12 Juli 2025',
    subject: teacher.subject || 'Pemrograman Web Dasar',
    homeroomClass: teacher.homeroomClass || 'XI PPLG 1',
    totalClasses: teacher.totalClasses || '3',
    totalTeachingHours: teacher.totalTeachingHours || '24 Jam/Minggu',
    teachingRoom: teacher.teachingRoom || 'Lab Komputer 2',
    teachingStatus: teacher.teachingStatus || 'Aktif',
    lastPasswordChange: teacher.lastPasswordChange || '10 Agustus 2025, 14:30 WIB',
    avatarUrl: null
  });

  // State Sub-Tab Kelas Wali
  const [homeroomSubTab, setHomeroomSubTab] = useState('students');
  const [homeroomSearch, setHomeroomSearch] = useState('');
  const [homeroomFilterGender, setHomeroomFilterGender] = useState('Semua');
  const [isFilterDropdownOpen, setIsFilterDropdownOpen] = useState(false);

  // State Presensi Harian Wali Kelas (Terhubung Database student_attendances)
  const [waliAttDate, setWaliAttDate] = useState(() => new Date().toISOString().slice(0, 10));
  const [waliAttClassId, setWaliAttClassId] = useState(null);
  const [waliAttRows, setWaliAttRows] = useState([]);
  const [waliAttLoading, setWaliAttLoading] = useState(false);
  const [waliAttSaving, setWaliAttSaving] = useState(false);

  const loadWaliAttendance = useCallback((targetDate) => {
    setWaliAttLoading(true);
    fetch(`/guru/presensi?source_type=wali_kelas&date=${encodeURIComponent(targetDate || waliAttDate)}`, {
      headers: { Accept: 'application/json' },
    })
      .then((r) => r.json())
      .then((res) => {
        if (res?.success) {
          setWaliAttClassId(res.class_group_id || null);
          setWaliAttRows(Array.isArray(res.students) ? res.students : []);
        }
      })
      .catch(() => {})
      .finally(() => setWaliAttLoading(false));
  }, [waliAttDate]);

  useEffect(() => {
    if (mainTab === 'kelas-wali' && homeroomSubTab === 'attendance') {
      loadWaliAttendance(waliAttDate);
    }
  }, [mainTab, homeroomSubTab, waliAttDate, loadWaliAttendance]);

  const handleSaveWaliAttendance = async () => {
    if (!waliAttRows.length) return;
    setWaliAttSaving(true);
    try {
      const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
      const res = await fetch('/guru/presensi/simpan', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          Accept: 'application/json',
          'X-CSRF-TOKEN': csrf,
        },
        body: JSON.stringify({
          source_type: 'wali_kelas',
          attendance_date: waliAttDate,
          class_group_id: waliAttClassId,
          records: waliAttRows.map((r) => ({
            student_user_id: r.student_user_id,
            status: r.status,
          })),
        }),
      });
      const data = await res.json();
      if (data?.success) {
        setWaliAttRows((prev) => prev.map((r) => ({ ...r, saved: true })));
        showToast(data.message || 'Presensi harian wali kelas berhasil disimpan.');
      }
    } finally {
      setWaliAttSaving(false);
    }
  };

  // Modals State
  const [isEditProfileOpen, setIsEditProfileOpen] = useState(false);
  const [isEditPasswordOpen, setIsEditPasswordOpen] = useState(false);
  const [isAnnouncementModalOpen, setIsAnnouncementModalOpen] = useState(false);
  const [selectedStudentDetail, setSelectedStudentDetail] = useState(null);
  const [selectedStudentNote, setSelectedStudentNote] = useState(null);
  const [noteContent, setNoteContent] = useState('');

  // Teacher Avatar Customization State (synced via localStorage & gender)
  const isTeacherFemale = profile.gender === 'Perempuan';
  const avatarStorageKey = teacher.avatarStorageKey || 'smk_mutuharjo_avatar_v2';
  const defaultTeacherAvatar = isTeacherFemale
    ? { base: 'guru-cewe', hair: 'hijab-khaki', expr: 'senyum', glasses: 'none' }
    : { base: 'guru-cowo', hair: 'belah-samping', expr: 'senyum', glasses: 'none' };

  const femaleBaseUrl = '/assets/avatars/guru-cewe/Avatar guru Indonesia tanpa hijab.png';
  const femaleExprStyle = { width: '17%', left: '41.5%', top: '7.1%', maxWidth: 'none', height: 'auto' };
  const femaleHijabUrl = '/assets/avatars/guru-cewe/asset jilbab guru/Hijab Khaki Chibi dengan Lipatan Lembut.png';
  const femaleHijabStyle = { width: '41.5%', left: '29.2%', top: '-1.5%', maxWidth: 'none', height: '53.5%' };

  const teacherHairMap = isTeacherFemale ? {
    'hijab-khaki': femaleHijabUrl,
  } : {
    'belah-samping': '/assets/avatars/guru-cowo/rambut/Rambut belah samping klasik hitam-1.png',
    'crew-cut': '/assets/avatars/guru-cowo/rambut/Rambut crew cut hitam bertekstur-2.png',
    'quiff': '/assets/avatars/guru-cowo/rambut/Rambut quiff pendek cokelat gelap-3.png',
    'bergelombang': '/assets/avatars/guru-cowo/rambut/Rambut bergelombang sapuan samping beruban-4.png',
  };
  const teacherHairOptions = isTeacherFemale ? [
    { id: 'hijab-khaki', label: 'Hijab Khaki' },
  ] : [
    { id: 'belah-samping', label: 'Belah Samping' },
    { id: 'crew-cut', label: 'Crew Cut' },
    { id: 'quiff', label: 'Quiff Pendek' },
    { id: 'bergelombang', label: 'Sapuan Samping' },
  ];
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
  const teacherExprMap = isTeacherFemale ? {
    'senyum': '/assets/avatars/guru-cewe/asset wajah guru cewe/ekspresi-ibu-muda-senyum.png',
    'tertawa': '/assets/avatars/guru-cewe/asset wajah guru cewe/ekspresi-ibu-muda-tertawa.png',
  } : {
    'senyum': '/assets/avatars/guru-cowo/ekspresi/ekspresi-guru-senyum.png',
    'tertawa': '/assets/avatars/guru-cowo/ekspresi/ekspresi-guru-tertawa.png',
    'kaget': '/assets/avatars/guru-cowo/ekspresi/ekspresi-guru-kaget.png',
    'serius': '/assets/avatars/guru-cowo/ekspresi/ekspresi-guru-serius.png',
  };
  const teacherExprOptions = isTeacherFemale ? [
    { id: 'senyum', label: 'Senyum' },
    { id: 'tertawa', label: 'Tertawa' },
  ] : [
    { id: 'senyum', label: 'Senyum' },
    { id: 'tertawa', label: 'Tertawa' },
    { id: 'kaget', label: 'Kaget' },
    { id: 'serius', label: 'Serius' },
  ];
  const teacherGlassesMap = {
    'none': null,
    'bulat-hitam': '/assets/avatars/cowo/kacamata/kacamata-bulat-hitam.png',
    'kotak-abu': '/assets/avatars/cowo/kacamata/kacamata-kotak-abu.png',
    'kotak-amber': '/assets/avatars/cowo/kacamata/kacamata-kotak-amber.png',
    'oval-biru': '/assets/avatars/cowo/kacamata/kacamata-oval-biru.png',
  };
  const [avatarState, setAvatarState] = useState(() => {
    try {
      const saved = JSON.parse(localStorage.getItem(avatarStorageKey) || 'null');
      if (saved && typeof saved === 'object') {
        return {
          base: isTeacherFemale ? 'guru-cewe' : 'guru-cowo',
          hair: teacherHairMap[saved.hair] ? saved.hair : defaultTeacherAvatar.hair,
          expr: teacherExprMap[saved.expr] ? saved.expr : defaultTeacherAvatar.expr,
          glasses: (saved.glasses && (saved.glasses === 'none' || teacherGlassesMap[saved.glasses])) ? saved.glasses : 'none',
        };
      }
    } catch (e) {}
    return defaultTeacherAvatar;
  });
  const [isAvatarModalOpen, setIsAvatarModalOpen] = useState(false);
  const [draftAvatar, setDraftAvatar] = useState(avatarState);
  const [avatarTab, setAvatarTab] = useState('hair');

  useEffect(() => {
    if (isAvatarModalOpen) {
      document.documentElement.style.overflow = 'hidden';
      document.body.style.overflow = 'hidden';
      if (window.__GLOBAL_LENIS__ && typeof window.__GLOBAL_LENIS__.stop === 'function') {
        window.__GLOBAL_LENIS__.stop();
      }
    } else {
      document.documentElement.style.overflow = '';
      document.body.style.overflow = '';
      if (window.__GLOBAL_LENIS__ && typeof window.__GLOBAL_LENIS__.start === 'function') {
        window.__GLOBAL_LENIS__.start();
      }
    }
    return () => {
      document.documentElement.style.overflow = '';
      document.body.style.overflow = '';
      if (window.__GLOBAL_LENIS__ && typeof window.__GLOBAL_LENIS__.start === 'function') {
        window.__GLOBAL_LENIS__.start();
      }
    };
  }, [isAvatarModalOpen]);

  const openAvatarModal = () => {
    setDraftAvatar(avatarState);
    setAvatarTab(isTeacherFemale ? 'expr' : 'hair');
    setIsAvatarModalOpen(true);
  };
  const saveAvatarCustomization = () => {
    setAvatarState(draftAvatar);
    try {
      localStorage.setItem(avatarStorageKey, JSON.stringify(draftAvatar));
    } catch (e) {}
    setIsAvatarModalOpen(false);
    showToast('Avatar guru berhasil diperbarui!');
  };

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
  const filterDropdownRef = useRef(null);

  useEffect(() => {
    const handleClickOutside = (e) => {
      if (dropdownRef.current && !dropdownRef.current.contains(e.target)) {
        setUserDropdownOpen(false);
      }
      if (filterDropdownRef.current && !filterDropdownRef.current.contains(e.target)) {
        setIsFilterDropdownOpen(false);
      }
    };
    document.addEventListener('mousedown', handleClickOutside);
    return () => document.removeEventListener('mousedown', handleClickOutside);
  }, []);

  const showToast = (msg) => {
    setToastMessage(msg);
    setTimeout(() => setToastMessage(null), 3500);
  };

  // State & Data Jadwal Mengajar (Terhubung langsung ke jadwal Admin Sekolah / class_schedules)
  const [selectedSemester, setSelectedSemester] = useState("ganjil_2026_2027");
  const [selectedDay, setSelectedDay] = useState("Semua");
  const DAYS_LIST = ["Senin", "Selasa", "Rabu", "Kamis", "Jumat"];
  const currentSemesterSchedules = Array.isArray(window.__TEACHER_SCHEDULES__) ? window.__TEACHER_SCHEDULES__ : [];
  const scheduleStats = window.__TEACHER_SCHEDULE_STATS__ || {
    totalSchedules: currentSemesterSchedules.length,
    totalClasses: new Set(currentSemesterSchedules.map(s => s.class)).size,
    totalHoursText: '0 Jam'
  };
  const filteredTableSchedules = (!selectedDay || selectedDay === "Semua")
    ? currentSemesterSchedules
    : currentSemesterSchedules.filter(item => item.day.toLowerCase() === selectedDay.toLowerCase());

  // Fungsi pergantian tab menu utama dengan sinkronisasi scroll & animasi
  const switchTab = (tabName) => {
    setMainTab(tabName);
    
    // Sinkronisasi scroll ke atas secara instan
    if (window.__GLOBAL_LENIS__) {
      window.__GLOBAL_LENIS__.scrollTo(0, { immediate: true });
    } else {
      window.scrollTo({ top: 0, behavior: 'instant' });
    }

    // Refresh ScrollTrigger agar animasi pada panel baru sinkron sempurna
    setTimeout(() => {
      if (typeof window.ScrollTrigger !== 'undefined') {
        window.ScrollTrigger.refresh();
      }
    }, 60);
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
      position: editFormData.position,
      subject: editFormData.subject,
      homeroomClass: editFormData.homeroomClass,
      totalClasses: editFormData.totalClasses,
      totalTeachingHours: editFormData.totalTeachingHours,
      teachingRoom: editFormData.teachingRoom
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

  const handleSaveStudentNote = (e) => {
    e.preventDefault();
    if (selectedStudentNote) {
      selectedStudentNote.note = noteContent;
      showToast(`Catatan untuk ${selectedStudentNote.name} berhasil disimpan!`);
      setSelectedStudentNote(null);
      setNoteContent('');
    }
  };

  const handlePublishAnnouncement = (e) => {
    e.preventDefault();
    setIsAnnouncementModalOpen(false);
    showToast('Pengumuman kelas perwalian berhasil dikirimkan!');
  };

  const getInitials = (fullName) => {
    if (!fullName) return 'HG';
    const clean = fullName.replace(/^(Bpk\.|Ibu\.|Dr\.|Drs\.|Ir\.)\s*/i, '').trim();
    const parts = clean.split(/\s+/);
    if (parts.length >= 2) {
      return (parts[0][0] + parts[1][0]).toUpperCase();
    }
    return clean.substring(0, 2).toUpperCase() || 'HG';
  };

  // Filter siswa kelas perwalian
  const filteredStudents = useMemo(() => {
    return HOMEROOM_STUDENTS.filter(s => {
      const matchSearch = s.name.toLowerCase().includes(homeroomSearch.toLowerCase()) || s.nisn.includes(homeroomSearch);
      const matchGender = homeroomFilterGender === 'Semua' || s.gender === homeroomFilterGender;
      return matchSearch && matchGender;
    });
  }, [homeroomSearch, homeroomFilterGender]);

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

      {/* Main Container Layout: 2-Kolom Sejajar Horizontal di Desktop (>= 1024px) */}
      <div className="max-w-7xl mx-auto w-full flex flex-col lg:flex-row gap-6 items-start flex-1">

        {/* ========================================================= */}
        {/* 1. SIDEBAR KIRI (TETAP DIAM, SATU KOMPONEN STATIS)        */}
        {/* ========================================================= */}
        <aside className="w-full lg:w-64 shrink-0 bg-white rounded-3xl border border-slate-200 p-5 flex flex-col gap-5 shadow-sm lg:sticky lg:top-6 lg:h-[calc(100vh-3rem)] lg:overflow-y-auto">
          
          {/* Tombol atas: Kembali ke Dashboard */}
          <a
            href={routes.teacherDashboard || '/guru/dashboard'}
            className="w-full bg-blue-600 hover:bg-blue-700 text-white rounded-xl py-2.5 px-4 flex items-center justify-center gap-2 text-sm font-semibold transition shadow-sm shadow-blue-500/20 cursor-pointer"
          >
            <Icons.ArrowLeft className="w-4 h-4 text-white" />
            <span>Kembali ke Dashboard</span>
          </a>

          {/* Navigasi Menu Utama */}
          <div className="flex flex-col gap-2">
            <span className="text-[11px] font-bold uppercase tracking-wider text-slate-400 px-3">
              MENU UTAMA
            </span>
            <nav className="flex flex-col gap-1 text-sm font-medium">
              
              {/* 1. Profil (TAB TRIGGER TANPA RELOAD) */}
              <button
                type="button"
                onClick={() => switchTab('profil')}
                className={`w-full text-left rounded-xl px-4 py-2.5 flex items-center gap-3 transition-colors cursor-pointer ${
                  mainTab === 'profil'
                    ? 'bg-blue-50 text-blue-600 font-semibold border-l-4 border-blue-600 shadow-2xs'
                    : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium'
                }`}
              >
                <Icons.User className={`w-4 h-4 ${mainTab === 'profil' ? 'text-blue-600' : 'text-slate-400'}`} />
                <span>Profil</span>
              </button>

              {/* 5. Jadwal Mengajar (TAB TRIGGER TANPA RELOAD) */}
              <button
                type="button"
                onClick={() => switchTab('jadwal-mengajar')}
                className={`w-full text-left rounded-xl px-4 py-2.5 flex items-center gap-3 transition-colors cursor-pointer ${
                  mainTab === 'jadwal-mengajar'
                    ? 'bg-blue-600 text-white font-bold shadow-md shadow-blue-500/20'
                    : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'
                }`}
              >
                <Icons.Calendar className={`w-4 h-4 ${mainTab === 'jadwal-mengajar' ? 'text-white' : 'text-slate-400'}`} />
                <span>Jadwal Mengajar</span>
              </button>

            </nav>
          </div>

        </aside>

        {/* ========================================================= */}
        {/* 2. AREA KONTEN UTAMA (<main>)                              */}
        {/* ========================================================= */}
        <main className="flex-1 flex flex-col gap-6 w-full min-w-0">

          {/* ======================================================= */}
          {/* PANEL A: PROFIL GURU (#panel-profil)                   */}
          {/* ======================================================= */}
          <div id="panel-profil" className={mainTab === 'profil' ? 'flex flex-col gap-6 w-full' : 'hidden'}>
            
            {/* HERO BANNER ATAS PROFIL */}
            <div className="bg-gradient-to-br from-white via-[#eff6ff] to-[#dbeafe] border border-blue-200/80 text-slate-900 rounded-3xl p-4 sm:p-6 lg:px-7 flex flex-col lg:flex-row justify-between items-center gap-4 lg:gap-6 shadow-sm relative">
              {/* Clipped Decorative Background */}
              <div className="absolute inset-0 rounded-3xl overflow-hidden pointer-events-none">
                <div className="absolute -top-12 right-12 w-36 h-36 rounded-full border-[10px] border-blue-200/45"></div>
                <div className="absolute -bottom-16 right-44 w-44 h-44 rounded-full bg-blue-200/35"></div>
                <div className="absolute -bottom-10 left-10 w-28 h-28 rounded-full border-[8px] border-blue-200/30"></div>
              </div>

              <div className="z-10 flex-1 min-w-0 w-full">
                <div className="flex items-center justify-between gap-3 mb-2.5 flex-wrap">
                  <span className="bg-blue-100/80 border border-blue-200 text-blue-700 text-xs font-bold px-3 py-1 rounded-full inline-flex items-center gap-1.5">
                    <span className="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>E-Learning SMK Mutuharjo</span>
                  </span>

                  <div className="flex items-center gap-2.5 z-20">
                    <button
                      type="button"
                      title="Notifikasi"
                      onClick={() => showToast('Anda memiliki 3 notifikasi akademik baru')}
                      className="bg-white/90 hover:bg-white border border-blue-200/80 p-2 rounded-full relative transition cursor-pointer shadow-2xs"
                    >
                      <Icons.Bell className="w-4 h-4 text-slate-600" />
                      <span className="absolute -top-1 -right-1 bg-rose-500 text-white text-[10px] font-bold w-4 h-4 rounded-full flex items-center justify-center border-2 border-white shadow-xs">
                        3
                      </span>
                    </button>

                    {/* Dropdown Mini Profil */}
                    <div className="relative" ref={dropdownRef}>
                      <button
                        type="button"
                        onClick={() => setUserDropdownOpen(!userDropdownOpen)}
                        className="flex items-center gap-2 bg-white/90 hover:bg-white border border-blue-200/80 py-1 px-2.5 rounded-2xl cursor-pointer transition text-slate-700 shadow-2xs"
                      >
                        <div className="w-7 h-7 rounded-full bg-blue-600 text-white font-extrabold text-xs flex items-center justify-center shadow-xs">
                          {getInitials(profile.name)}
                        </div>
                        <span className="text-xs font-bold hidden sm:inline">{profile.name}</span>
                        <Icons.ChevronDown className={`w-3.5 h-3.5 text-slate-400 transition-transform ${userDropdownOpen ? 'rotate-180' : ''}`} />
                      </button>

                      {userDropdownOpen && (
                        <div className="absolute right-0 top-full mt-2 w-56 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-50 text-slate-800 animate-in fade-in duration-150">
                      <div className="px-4 py-2 border-b border-slate-100">
                        <p className="text-xs font-bold text-slate-900 truncate">{profile.name}</p>
                        <p className="text-[10px] text-slate-400 font-mono">@{profile.username}</p>
                      </div>
                      <button
                        type="button"
                        onClick={() => { switchTab('profil'); setUserDropdownOpen(false); }}
                        className="w-full text-left flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-blue-600 bg-blue-50/70"
                      >
                        <Icons.User className="w-4 h-4 text-blue-600" />
                        <span>Profil Saya</span>
                      </button>
                      <button
                        type="button"
                        onClick={() => { switchTab('kelas-wali'); setUserDropdownOpen(false); }}
                        className="w-full text-left flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-slate-700 hover:text-blue-600 hover:bg-blue-50/50"
                      >
                        <Icons.BookOpen className="w-4 h-4 text-slate-400" />
                        <span>Kelas Wali</span>
                      </button>
                    </div>
                  )}
                    </div>
                  </div>
                </div>

                <AnimatedHeading
                  as="h1"
                  text="Profil Guru"
                  className="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900 block"
                />
                <p className="text-xs sm:text-sm text-slate-600 mt-1 max-w-lg leading-relaxed">
                  Kelola informasi akun, kelas perwalian, dan jadwal mengajar Anda di E-Learning SMK Mutuharjo.
                </p>
              </div>

              {/* Right Visual: Teacher Owl Mascot + Matching Academic Scene Elements */}
              <div className="relative z-10 flex items-center justify-center shrink-0">
                <div className="w-32 h-32 sm:w-40 sm:h-40 relative flex items-center justify-center">
                  <div className="absolute inset-2 rounded-full bg-white/75 pointer-events-none shadow-inner"></div>
                  <div className="absolute inset-4 rounded-full border border-blue-300/60 border-dashed pointer-events-none"></div>

                  {/* Sparkle Stars */}
                  <svg className="absolute -left-2 top-3 w-5 h-5 text-amber-400 pointer-events-none animate-pulse" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2L14.2 9.8L22 12L14.2 14.2L12 22L9.8 14.2L2 12L9.8 9.8L12 2Z"/>
                  </svg>
                  <svg className="absolute right-0 top-2 w-3.5 h-3.5 text-blue-500/75 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2L14.2 9.8L22 12L14.2 14.2L12 22L9.8 14.2L2 12L9.8 9.8L12 2Z"/>
                  </svg>

                  {/* Floating Mini Cards Matching Owl's Pen & Checklist */}
                  <div className="absolute -left-4 bottom-6 z-20 w-8 h-8 rounded-xl bg-white/95 border border-amber-200 shadow-sm flex items-center justify-center -rotate-12 pointer-events-none">
                    <svg className="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                      <path strokeLinecap="round" strokeLinejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                    </svg>
                  </div>
                  <div className="absolute -right-3 bottom-7 z-20 w-8 h-8 rounded-xl bg-white/95 border border-indigo-200 shadow-sm flex items-center justify-center rotate-12 pointer-events-none">
                    <svg className="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                      <path strokeLinecap="round" strokeLinejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                    </svg>
                  </div>

                  <img
                    src="/images/owl-hero-guru.png"
                    alt="Maskot Guru SMK Mutuharjo"
                    className="relative z-10 w-full h-full object-contain drop-shadow-[0_12px_18px_rgba(37,99,235,0.22)] select-none pointer-events-none hover:scale-105 transition-transform duration-300"
                  />
                </div>
              </div>
            </div>

            {/* BARIS RINGKASAN PROFIL & AKUN */}
            <div className="grid grid-cols-1 lg:grid-cols-12 gap-5">
              
              {/* Kartu Kiri: Ringkasan Profil Guru */}
              <MotionCard delay={0.05} hoverable={false} className="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col sm:flex-row items-center sm:items-start gap-5">
                <div className="relative shrink-0">
                  <div className="w-24 h-24 rounded-full bg-[#cbe5fd] border-2 border-white shadow-md flex items-center justify-center overflow-hidden ring-1 ring-slate-200 relative">
                    {profile.avatarUrl ? (
                      <img src={profile.avatarUrl} alt="Avatar Guru" className="w-full h-full object-cover" />
                    ) : isTeacherFemale ? (
                      <div className="relative w-full h-full pointer-events-none select-none" style={{ transform: 'scale(2.45)', transformOrigin: '50% 3%' }}>
                        <img src={femaleBaseUrl} alt="Avatar Guru Perempuan" className="absolute inset-0 z-10 w-full h-full object-contain" />
                        <img src={teacherExprMap[avatarState.expr] || teacherExprMap.senyum} alt="" className="absolute z-20 object-contain" style={femaleExprStyle} />
                        <img src={femaleHijabUrl} alt="" className="absolute z-30 object-fill" style={femaleHijabStyle} />
                      </div>
                    ) : (
                      <div className="relative w-full h-full pointer-events-none select-none" style={{ transform: 'scale(1.95)', transformOrigin: '50% 0%' }}>
                        <img src="/assets/avatars/guru-cowo/base.png" alt="Avatar Guru" className="absolute z-10 object-contain" style={{ width: '68%', left: '16.35%', top: '3%', maxWidth: 'none', height: 'auto' }} />
                        <img src={teacherExprMap[avatarState.expr] || teacherExprMap.senyum} alt="" className="absolute z-20 object-contain" style={teacherExprStyleMap[avatarState.expr] || teacherExprStyleMap.senyum} />
                        <img src={teacherHairMap[avatarState.hair] || teacherHairMap['belah-samping']} alt="" className="absolute z-30 object-contain" style={teacherHairStyleMap[avatarState.hair] || teacherHairStyleMap['belah-samping']} />
                        {avatarState.glasses && avatarState.glasses !== 'none' && teacherGlassesMap[avatarState.glasses] && (
                          <img src={teacherGlassesMap[avatarState.glasses]} alt="" className="absolute z-40 object-contain" style={{ width: '31%', left: '34.5%', top: '12.2%' }} />
                        )}
                      </div>
                    )}
                  </div>
                  <button
                    type="button"
                    onClick={openAvatarModal}
                    title="Edit Avatar Guru"
                    className="absolute bottom-0 right-0 w-8 h-8 rounded-full bg-blue-600 hover:bg-blue-700 border-2 border-white text-white flex items-center justify-center shadow-md cursor-pointer transition hover:scale-110 active:scale-95"
                  >
                    <Icons.Pencil className="w-3.5 h-3.5 text-white" />
                  </button>
                  <input
                    type="file"
                    ref={photoInputRef}
                    accept="image/*"
                    onChange={handlePhotoUpload}
                    className="hidden"
                  />
                </div>

                <div className="flex flex-col text-center sm:text-left flex-1 min-w-0">
                  <div className="flex items-center justify-center sm:justify-start gap-2.5 flex-wrap">
                    <h2 className="text-xl font-bold text-slate-900">{profile.name}</h2>
                    <span className="bg-blue-50 text-blue-600 text-xs font-semibold px-2.5 py-1 rounded-full flex items-center gap-1 border border-blue-100">
                      <Icons.User className="w-3.5 h-3.5 text-blue-600" />
                      <span>Guru</span>
                    </span>
                  </div>

                  <div className="text-sm text-slate-600 space-y-1.5 mt-2">
                    <div className="flex items-center justify-center sm:justify-start gap-2 truncate">
                      <Icons.Mail className="w-4 h-4 text-slate-400 shrink-0" />
                      <span className="truncate">{profile.email}</span>
                    </div>
                    <div className="flex items-center justify-center sm:justify-start gap-2 truncate">
                      <Icons.Building className="w-4 h-4 text-slate-400 shrink-0" />
                      <span className="truncate">{profile.schoolName}</span>
                    </div>
                    <div className="flex items-center justify-center sm:justify-start gap-2">
                      <Icons.Calendar className="w-4 h-4 text-slate-400 shrink-0" />
                      <span>Terdaftar sejak {profile.registeredDate}</span>
                    </div>
                  </div>
                </div>
              </MotionCard>

              {/* Kartu Kanan: Ringkasan Akun */}
              <MotionCard delay={0.08} hoverable={false} className="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col justify-between">
                <div>
                  <div className="flex items-center gap-2 mb-4">
                    <Icons.BarChart className="w-4 h-4 text-blue-600" />
                    <span className="text-sm font-bold text-slate-900">Ringkasan Akun</span>
                  </div>

                  <div className="bg-blue-50/50 border border-blue-100 rounded-xl p-4 grid grid-cols-3 divide-x divide-slate-200 text-center">
                    <div className="px-2 flex flex-col items-center">
                      <div className="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mb-1.5">
                        <Icons.Users className="w-4 h-4 text-blue-600" />
                      </div>
                      <span className="text-lg font-extrabold text-slate-900 leading-tight">3</span>
                      <span className="text-[11px] font-medium text-slate-500 mt-0.5">Kelas Diampu</span>
                    </div>
                    <div className="px-2 flex flex-col items-center">
                      <div className="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mb-1.5">
                        <Icons.GraduationCap className="w-4 h-4 text-blue-600" />
                      </div>
                      <span className="text-lg font-extrabold text-slate-900 leading-tight">108</span>
                      <span className="text-[11px] font-medium text-slate-500 mt-0.5">Total Siswa</span>
                    </div>
                    <div className="px-2 flex flex-col items-center">
                      <div className="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mb-1.5">
                        <Icons.BookOpen className="w-4 h-4 text-blue-600" />
                      </div>
                      <span className="text-lg font-extrabold text-slate-900 leading-tight">14</span>
                      <span className="text-[11px] font-medium text-slate-500 mt-0.5">Materi Aktif</span>
                    </div>
                  </div>
                </div>
              </MotionCard>

            </div>

            {/* INFORMASI MENGAJAR */}
            <div className="grid grid-cols-1 gap-5">
              {/* Kartu Informasi Mengajar */}
              <MotionCard delay={0.15} hoverable={false} className="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col justify-between">
                <div>
                  <div className="flex items-center gap-2 pb-4 border-b border-slate-100">
                    <div className="w-7 h-7 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                      <Icons.BookOpen className="w-4 h-4 text-blue-600" />
                    </div>
                    <AnimatedHeading as="h3" text="Informasi Mengajar" className="font-bold text-slate-900 text-sm" />
                  </div>

                  <div className="divide-y divide-slate-100 text-sm">
                    <div className="py-3 flex justify-between items-center gap-4">
                      <span className="text-slate-500">Mata Pelajaran</span>
                      <span className="font-semibold text-slate-900 text-right">{profile.subject}</span>
                    </div>
                    <div className="py-3 flex justify-between items-center gap-4">
                      <span className="text-slate-500">Wali Kelas</span>
                      <span className="font-semibold text-slate-900 text-right">{profile.homeroomClass}</span>
                    </div>
                    <div className="py-3 flex justify-between items-center gap-4">
                      <span className="text-slate-500">Total Kelas</span>
                      <span className="font-semibold text-slate-900 text-right">{profile.totalClasses}</span>
                    </div>
                    <div className="py-3 flex justify-between items-center gap-4">
                      <span className="text-slate-500">Total Jam Mengajar</span>
                      <span className="font-semibold text-slate-900 text-right">{profile.totalTeachingHours}</span>
                    </div>
                    <div className="py-3 flex justify-between items-center gap-4">
                      <span className="text-slate-500">Ruang Mengajar</span>
                      <span className="font-semibold text-slate-900 text-right">{profile.teachingRoom}</span>
                    </div>
                    <div className="py-3 flex justify-between items-center gap-4">
                      <span className="text-slate-500">Status</span>
                      <span className="bg-emerald-50 text-emerald-600 px-2.5 py-0.5 rounded-full text-xs font-semibold">
                        ✓ {profile.teachingStatus}
                      </span>
                    </div>
                  </div>
                </div>
              </MotionCard>

            </div>

            {/* KARTU KEAMANAN AKUN */}
            <MotionCard delay={0.2} hoverable={false} className="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
              <div className="flex items-center gap-2 pb-4 border-b border-slate-100">
                <div className="w-7 h-7 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                  <Icons.Shield className="w-4 h-4 text-blue-600" />
                </div>
                <AnimatedHeading as="h3" text="Keamanan Akun" className="font-bold text-slate-900 text-sm" />
              </div>

              <div className="grid grid-cols-1 md:grid-cols-2 gap-6 md:divide-x md:divide-slate-100 mt-4 items-center">
                <div className="flex items-center gap-3.5">
                  <div className="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center shrink-0">
                    <Icons.Lock className="w-5 h-5 text-slate-500" />
                  </div>
                  <div>
                    <h4 className="font-bold text-slate-900 text-sm">Username & Kata Sandi</h4>
                    <p className="text-xs text-slate-500 mt-0.5 leading-relaxed">
                      Dikelola sepenuhnya oleh Admin SMK Muhammadiyah 1 Sukoharjo. Hubungi Admin apabila mengalami kendala akun.
                    </p>
                  </div>
                </div>

                <div className="md:pl-6 flex items-center gap-3">
                  <div className="w-10 h-10 rounded-full bg-emerald-50 flex items-center justify-center shrink-0">
                    <Icons.Shield className="w-5 h-5 text-emerald-600" />
                  </div>
                  <div>
                    <div className="flex items-center gap-2">
                      <h4 className="font-bold text-slate-900 text-sm">Verifikasi Akun</h4>
                      <span className="bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold px-2 py-0.5 rounded-full">
                        ✓ Aktif
                      </span>
                    </div>
                    <p className="text-xs text-slate-500 mt-0.5">
                      Akun Anda telah terverifikasi dengan aman.
                    </p>
                  </div>
                </div>
              </div>
            </MotionCard>

          </div>

          {/* ======================================================= */}
          {/* PANEL B: KELAS WALI (#panel-kelas-wali)                */}
          {/* ======================================================= */}
          <div id="panel-kelas-wali" className={mainTab === 'kelas-wali' ? 'flex flex-col gap-6 w-full' : 'hidden'}>
            
            {/* HERO BANNER KELAS WALI */}
            <div className="bg-gradient-to-br from-white via-[#eef5ff] to-[#e0e7ff] border border-blue-200/80 text-slate-900 rounded-3xl px-6 sm:px-8 py-6 flex flex-col md:flex-row justify-between items-center gap-6 shadow-sm relative overflow-hidden">
              {/* Subtle Geometric Rings Matching Mascot Palette */}
              <div className="absolute -top-12 right-16 w-36 h-36 rounded-full border-[10px] border-blue-200/50 pointer-events-none"></div>
              <div className="absolute -bottom-16 right-40 w-44 h-44 rounded-full bg-indigo-200/35 pointer-events-none"></div>

              <div className="relative z-10 flex-1 w-full">
                <span className="bg-blue-100/85 border border-blue-200 text-blue-700 text-[11px] font-bold px-3 py-1 rounded-full inline-block mb-2.5">
                  Profil Guru &gt; Kelas Wali
                </span>
                <AnimatedHeading
                  as="h1"
                  text="Kelas Wali"
                  className="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900 block"
                />
                <p className="text-xs sm:text-sm text-slate-600 mt-1.5 max-w-md leading-relaxed">
                  Kelola data siswa, absensi harian, agenda perwalian, dan komunikasi kelas Anda.
                </p>

                <div className="flex flex-wrap items-center gap-2.5 mt-4">
                  <button
                    type="button"
                    title="Notifikasi"
                    onClick={() => showToast('Anda memiliki 1 agenda perwalian aktif hari ini')}
                    className="bg-white/90 hover:bg-white border border-blue-200/80 p-2 rounded-xl relative transition cursor-pointer shadow-2xs"
                  >
                    <Icons.Bell className="w-4 h-4 text-blue-600" />
                    <span className="absolute -top-1 -right-1 bg-rose-500 text-white text-[10px] font-bold w-4 h-4 rounded-full flex items-center justify-center border-2 border-white shadow-xs">
                      1
                    </span>
                  </button>

                  <div className="flex items-center gap-2.5 bg-white/90 border border-blue-200/80 py-1.5 px-3 rounded-2xl text-left shadow-2xs">
                    <div className="w-7 h-7 rounded-full bg-blue-600 text-white font-extrabold text-[11px] flex items-center justify-center shadow-xs shrink-0">
                      {getInitials(profile.name)}
                    </div>
                    <div className="flex flex-col">
                      <span className="text-xs font-bold text-slate-800 leading-tight">{profile.name}</span>
                      <span className="text-[10px] text-slate-500 leading-tight">Guru &amp; Wali Kelas</span>
                    </div>
                  </div>
                </div>
              </div>

              {/* Right Visual: Wali Kelas Owl Mascot + Matching Attendance, Calendar & Chat Elements */}
              <div className="relative z-10 flex items-center justify-center shrink-0 sm:mr-4">
                <div className="w-36 h-36 sm:w-44 sm:h-44 relative flex items-center justify-center">
                  <div className="absolute inset-2 rounded-full bg-white/80 pointer-events-none shadow-inner"></div>
                  <div className="absolute inset-4 rounded-full border border-indigo-300/60 border-dashed pointer-events-none"></div>

                  {/* Sparkle Stars */}
                  <svg className="absolute -left-2 top-3 w-5 h-5 text-amber-400 pointer-events-none animate-pulse" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2L14.2 9.8L22 12L14.2 14.2L12 22L9.8 14.2L2 12L9.8 9.8L12 2Z"/>
                  </svg>
                  <svg className="absolute right-0 top-2 w-3.5 h-3.5 text-indigo-500/75 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2L14.2 9.8L22 12L14.2 14.2L12 22L9.8 14.2L2 12L9.8 9.8L12 2Z"/>
                  </svg>

                  {/* Floating Attendance Checklist Badge (Matching Owl's Checklist Book) */}
                  <div className="absolute -left-5 bottom-7 z-20 w-8 h-8 rounded-xl bg-white/95 border border-emerald-200 shadow-sm flex items-center justify-center -rotate-12 pointer-events-none">
                    <svg className="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" strokeWidth="2.5" viewBox="0 0 24 24">
                      <path strokeLinecap="round" strokeLinejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                  </div>

                  {/* Floating Calendar & Chat Mini Badge (Matching Owl's Calendar & Chat Bubbles) */}
                  <div className="absolute -right-4 top-8 z-20 w-8 h-8 rounded-xl bg-white/95 border border-purple-200 shadow-sm flex items-center justify-center rotate-12 pointer-events-none">
                    <svg className="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                      <path strokeLinecap="round" strokeLinejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                  </div>
                  <div className="absolute -right-3 bottom-5 z-20 w-8 h-8 rounded-xl bg-white/95 border border-blue-200 shadow-sm flex items-center justify-center -rotate-6 pointer-events-none">
                    <svg className="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                      <path strokeLinecap="round" strokeLinejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                  </div>

                  <img
                    src="/images/owl-wali-kelas.png"
                    alt="Maskot Wali Kelas SMK Mutuharjo"
                    className="relative z-10 w-full h-full object-contain drop-shadow-[0_12px_18px_rgba(37,99,235,0.22)] select-none pointer-events-none hover:scale-105 transition-transform duration-300"
                  />
                </div>
              </div>
            </div>

            {/* KARTU RINGKASAN KELAS WALI (FULL WIDTH) */}
            <MotionCard delay={0.05} hoverable={false} className="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-sm flex flex-col xl:flex-row items-start xl:items-center justify-between gap-6">
              
              {/* Sisi Kiri: Identitas Kelas & Metadata */}
              <div className="flex items-start gap-4 sm:gap-5 w-full xl:w-auto min-w-0">
                <div className="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-blue-50 border border-blue-100 shrink-0 flex items-center justify-center">
                  <svg className="w-9 h-9 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={1.8}>
                    <path strokeLinecap="round" strokeLinejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                  </svg>
                </div>

                <div className="flex flex-col min-w-0">
                  <div className="flex items-center gap-2.5 flex-wrap">
                    <h2 className="text-xl font-extrabold tracking-tight text-slate-900">XI PPLG 1</h2>
                    <span className="bg-blue-50 text-blue-700 border border-blue-200/80 text-[11px] font-bold px-2.5 py-0.5 rounded-full inline-flex items-center gap-1.5">
                      <svg className="w-3 h-3 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                      </svg>
                      <span>Kelas Wali</span>
                    </span>
                  </div>

                  <div className="text-xs text-slate-600 flex flex-wrap items-center gap-x-4 gap-y-1.5 mt-2.5">
                    <span className="inline-flex items-center gap-1.5 whitespace-nowrap">
                      <Icons.Users className="w-3.5 h-3.5 text-slate-400 shrink-0" />
                      <span>32 Siswa (17 L / 15 P)</span>
                    </span>
                    <span className="inline-flex items-center gap-1.5 whitespace-nowrap">
                      <Icons.Calendar className="w-3.5 h-3.5 text-slate-400 shrink-0" />
                      <span>TA 2026/2027</span>
                    </span>
                    <span className="inline-flex items-center gap-1.5 whitespace-nowrap">
                      <Icons.User className="w-3.5 h-3.5 text-slate-400 shrink-0" />
                      <span>Wali: <strong className="text-slate-800">{profile.name}</strong></span>
                    </span>
                  </div>
                </div>
              </div>

              {/* Sisi Kanan: Aksi Cepat (1 Primer + 3 Sekunder) */}
              <div className="grid grid-cols-2 sm:grid-cols-4 gap-2.5 w-full xl:w-auto shrink-0">
                <button
                  type="button"
                  onClick={() => setIsAnnouncementModalOpen(true)}
                  className="bg-blue-600 hover:bg-blue-700 text-white rounded-xl px-4 py-3 flex flex-col items-center justify-center gap-1.5 transition cursor-pointer text-center shadow-xs"
                >
                  <Icons.Megaphone className="w-4 h-4 text-white" />
                  <span className="text-xs font-bold leading-tight whitespace-nowrap">Buat Pengumuman</span>
                </button>

                <button
                  type="button"
                  onClick={() => setHomeroomSubTab('students')}
                  className="bg-slate-50 hover:bg-blue-50/70 text-slate-700 hover:text-blue-700 border border-slate-200/80 hover:border-blue-200 rounded-xl px-4 py-3 flex flex-col items-center justify-center gap-1.5 transition cursor-pointer text-center"
                >
                  <Icons.Users className="w-4 h-4 text-slate-500" />
                  <span className="text-xs font-semibold leading-tight whitespace-nowrap">Kelola Siswa</span>
                </button>

                <button
                  type="button"
                  onClick={() => setHomeroomSubTab('attendance')}
                  className="bg-slate-50 hover:bg-blue-50/70 text-slate-700 hover:text-blue-700 border border-slate-200/80 hover:border-blue-200 rounded-xl px-4 py-3 flex flex-col items-center justify-center gap-1.5 transition cursor-pointer text-center"
                >
                  <Icons.BarChart className="w-4 h-4 text-slate-500" />
                  <span className="text-xs font-semibold leading-tight whitespace-nowrap">Rekap Kelas</span>
                </button>

                <button
                  type="button"
                  onClick={() => showToast('Membuka arsip dokumen & berkas kelas XI PPLG 1')}
                  className="bg-slate-50 hover:bg-blue-50/70 text-slate-700 hover:text-blue-700 border border-slate-200/80 hover:border-blue-200 rounded-xl px-4 py-3 flex flex-col items-center justify-center gap-1.5 transition cursor-pointer text-center"
                >
                  <Icons.Folder className="w-4 h-4 text-slate-500" />
                  <span className="text-xs font-semibold leading-tight whitespace-nowrap">Dokumen Kelas</span>
                </button>
              </div>

            </MotionCard>

            {/* EMPAT KARTU STATISTIK KELAS */}
            <div className="grid grid-cols-2 lg:grid-cols-4 gap-4">
              <MotionCard delay={0.08} hoverable={false} className="bg-white border border-slate-200 rounded-2xl p-4 flex items-center gap-3.5 shadow-2xs">
                <div className="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                  <Icons.Users className="w-5 h-5 text-blue-600" />
                </div>
                <div className="flex flex-col min-w-0">
                  <span className="text-xl font-extrabold text-slate-900 leading-tight tabular-nums">32</span>
                  <span className="text-xs font-medium text-slate-500 mt-0.5 truncate">Total Siswa</span>
                </div>
              </MotionCard>

              <MotionCard delay={0.11} hoverable={false} className="bg-white border border-slate-200 rounded-2xl p-4 flex items-center gap-3.5 shadow-2xs">
                <div className="w-11 h-11 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center shrink-0">
                  <Icons.User className="w-5 h-5 text-slate-600" />
                </div>
                <div className="flex flex-col min-w-0">
                  <span className="text-xl font-extrabold text-slate-900 leading-tight tabular-nums">17</span>
                  <span className="text-xs font-medium text-slate-500 mt-0.5 truncate">Siswa Laki-laki</span>
                </div>
              </MotionCard>

              <MotionCard delay={0.14} hoverable={false} className="bg-white border border-slate-200 rounded-2xl p-4 flex items-center gap-3.5 shadow-2xs">
                <div className="w-11 h-11 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center shrink-0">
                  <Icons.User className="w-5 h-5 text-slate-600" />
                </div>
                <div className="flex flex-col min-w-0">
                  <span className="text-xl font-extrabold text-slate-900 leading-tight tabular-nums">15</span>
                  <span className="text-xs font-medium text-slate-500 mt-0.5 truncate">Siswa Perempuan</span>
                </div>
              </MotionCard>

              <MotionCard delay={0.17} hoverable={false} className="bg-white border border-slate-200 rounded-2xl p-4 flex items-center gap-3.5 shadow-2xs">
                <div className="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                  <Icons.GraduationCap className="w-5 h-5 text-emerald-600" />
                </div>
                <div className="flex flex-col min-w-0">
                  <span className="text-xl font-extrabold text-slate-900 leading-tight tabular-nums">96%</span>
                  <span className="text-xs font-medium text-slate-500 mt-0.5 truncate">Kehadiran Rata-rata</span>
                </div>
              </MotionCard>
            </div>

            {/* KARTU TABEL & TAB UTAMA */}
            <MotionCard delay={0.2} hoverable={false} className="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex flex-col">
              
              <div className="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 pb-4 border-b border-slate-100">
                <div className="flex flex-wrap items-center gap-2">
                  <button
                    type="button"
                    onClick={() => setHomeroomSubTab('students')}
                    className={`px-4 py-2 rounded-xl text-xs font-semibold transition cursor-pointer ${
                      homeroomSubTab === 'students'
                        ? 'bg-blue-600 text-white shadow-sm'
                        : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50'
                    }`}
                  >
                    Daftar Siswa
                  </button>
                  <button
                    type="button"
                    onClick={() => setHomeroomSubTab('attendance')}
                    className={`px-4 py-2 rounded-xl text-xs font-semibold transition cursor-pointer ${
                      homeroomSubTab === 'attendance'
                        ? 'bg-blue-600 text-white shadow-sm'
                        : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50'
                    }`}
                  >
                    Rekap Kehadiran
                  </button>
                  <button
                    type="button"
                    onClick={() => setHomeroomSubTab('notes')}
                    className={`px-4 py-2 rounded-xl text-xs font-semibold transition cursor-pointer ${
                      homeroomSubTab === 'notes'
                        ? 'bg-blue-600 text-white shadow-sm'
                        : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50'
                    }`}
                  >
                    Catatan Wali Kelas
                  </button>
                  <button
                    type="button"
                    onClick={() => setHomeroomSubTab('counseling')}
                    className={`px-4 py-2 rounded-xl text-xs font-semibold transition cursor-pointer ${
                      homeroomSubTab === 'counseling'
                        ? 'bg-blue-600 text-white shadow-sm'
                        : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50'
                    }`}
                  >
                    Bimbingan & Konseling
                  </button>
                </div>

                <div className="flex items-center gap-2.5 w-full lg:w-auto">
                  <div className="relative flex-1 lg:w-60">
                    <Icons.Search className="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" />
                    <input
                      type="text"
                      value={homeroomSearch}
                      onChange={(e) => setHomeroomSearch(e.target.value)}
                      placeholder="Cari nama siswa..."
                      className="w-full pl-9 pr-3.5 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-blue-600 bg-slate-50/50"
                    />
                    {homeroomSearch && (
                      <button
                        type="button"
                        onClick={() => setHomeroomSearch('')}
                        className="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600"
                      >
                        <Icons.X className="w-3.5 h-3.5" />
                      </button>
                    )}
                  </div>

                  <div className="relative" ref={filterDropdownRef}>
                    <button
                      type="button"
                      onClick={() => setIsFilterDropdownOpen(!isFilterDropdownOpen)}
                      className="border border-slate-200 hover:bg-slate-50 text-slate-700 px-3.5 py-2 rounded-xl text-xs font-semibold flex items-center gap-2 transition cursor-pointer shrink-0"
                    >
                      <Icons.Filter className="w-3.5 h-3.5 text-slate-500" />
                      <span>Filter</span>
                    </button>

                    {isFilterDropdownOpen && (
                      <div className="absolute right-0 top-full mt-2 w-52 bg-white rounded-2xl shadow-xl border border-slate-100 p-3.5 z-50 text-slate-800 animate-in fade-in duration-150">
                        <label className="text-[11px] font-bold text-slate-500 uppercase block mb-1">Jenis Kelamin</label>
                        <select
                          value={homeroomFilterGender}
                          onChange={(e) => setHomeroomFilterGender(e.target.value)}
                          className="w-full text-xs p-2 rounded-lg border border-slate-200 outline-none focus:border-blue-600"
                        >
                          <option value="Semua">Semua Jenis Kelamin</option>
                          <option value="Laki-laki">Laki-laki</option>
                          <option value="Perempuan">Perempuan</option>
                        </select>
                      </div>
                    )}
                  </div>
                </div>
              </div>

              {/* ISI SUB-TAB 1: DAFTAR SISWA */}
              {homeroomSubTab === 'students' && (
                <div className="mt-4">
                  <div className="overflow-x-auto">
                    <table className="w-full text-left border-collapse">
                      <thead>
                        <tr className="bg-blue-50/60 text-slate-700 text-xs font-bold rounded-xl">
                          <th className="py-3 px-4 rounded-l-xl w-14">No</th>
                          <th className="py-3 px-4">NISN</th>
                          <th className="py-3 px-4">Nama Siswa</th>
                          <th className="py-3 px-4">Jenis Kelamin</th>
                          <th className="py-3 px-4">Status</th>
                          <th className="py-3 px-4 rounded-r-xl text-center">Aksi</th>
                        </tr>
                      </thead>
                      <tbody className="divide-y divide-slate-100 text-sm">
                        {filteredStudents.length > 0 ? (
                          filteredStudents.map((student, idx) => (
                            <tr key={student.id} className="hover:bg-slate-50/70 transition-colors">
                              <td className="py-3.5 px-4 text-xs font-semibold text-slate-500">{idx + 1}</td>
                              <td className="py-3.5 px-4 font-mono text-xs font-semibold text-slate-600">{student.nisn}</td>
                              <td className="py-3.5 px-4 font-bold text-slate-900">
                                <div className="flex items-center gap-3">
                                  <div className="w-8 h-8 rounded-full bg-blue-100 text-blue-700 font-bold text-xs flex items-center justify-center shrink-0">
                                    {student.name.charAt(0)}
                                  </div>
                                  <span>{student.name}</span>
                                </div>
                              </td>
                              <td className="py-3.5 px-4 text-xs text-slate-600">
                                <div className="flex items-center gap-1.5 font-medium">
                                  <span className={student.gender === 'Laki-laki' ? 'text-blue-600 font-bold' : 'text-pink-600 font-bold'}>
                                    {student.gender === 'Laki-laki' ? '♂' : '♀'}
                                  </span>
                                  <span>{student.gender}</span>
                                </div>
                              </td>
                              <td className="py-3.5 px-4">
                                <span className="bg-emerald-50 text-emerald-600 px-2.5 py-1 rounded-full text-xs font-semibold inline-flex items-center gap-1">
                                  ✓ {student.status}
                                </span>
                              </td>
                              <td className="py-3.5 px-4">
                                <div className="flex items-center justify-center gap-2">
                                  <button
                                    type="button"
                                    onClick={() => setSelectedStudentDetail(student)}
                                    title="Lihat Detail Siswa"
                                    className="w-8 h-8 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-600 flex items-center justify-center transition cursor-pointer"
                                  >
                                    <Icons.Eye className="w-4 h-4 text-blue-600" />
                                  </button>
                                  <button
                                    type="button"
                                    onClick={() => {
                                      setSelectedStudentNote(student);
                                      setNoteContent(student.note || '');
                                    }}
                                    title="Tambah Catatan Wali Kelas"
                                    className="w-8 h-8 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-700 flex items-center justify-center transition cursor-pointer"
                                  >
                                    <Icons.Note className="w-4 h-4 text-amber-600" />
                                  </button>
                                </div>
                              </td>
                            </tr>
                          ))
                        ) : (
                          <tr>
                            <td colSpan="6" className="py-8 text-center text-slate-400 text-xs italic">
                              Tidak ditemukan siswa dengan filter atau pencarian "{homeroomSearch}".
                            </td>
                          </tr>
                        )}
                      </tbody>
                    </table>
                  </div>

                  {/* Pagination */}
                  <div className="flex flex-col sm:flex-row justify-between items-center gap-3 pt-4 border-t border-slate-100 mt-2 text-xs text-slate-500 font-medium">
                    <span>Menampilkan 1–5 dari 32 siswa</span>
                    <div className="flex items-center gap-1">
                      <button type="button" className="w-7 h-7 rounded-lg border border-slate-200 flex items-center justify-center hover:bg-slate-100 cursor-pointer">&lt;</button>
                      <button type="button" className="w-7 h-7 rounded-lg bg-blue-600 text-white font-bold flex items-center justify-center shadow-xs">1</button>
                      <button type="button" className="w-7 h-7 rounded-lg border border-slate-200 flex items-center justify-center hover:bg-slate-100 cursor-pointer">2</button>
                      <button type="button" className="w-7 h-7 rounded-lg border border-slate-200 flex items-center justify-center hover:bg-slate-100 cursor-pointer">3</button>
                      <button type="button" className="w-7 h-7 rounded-lg border border-slate-200 flex items-center justify-center hover:bg-slate-100 cursor-pointer">4</button>
                      <button type="button" className="w-7 h-7 rounded-lg border border-slate-200 flex items-center justify-center hover:bg-slate-100 cursor-pointer">5</button>
                      <span className="px-1 text-slate-400">...</span>
                      <button type="button" className="w-7 h-7 rounded-lg border border-slate-200 flex items-center justify-center hover:bg-slate-100 cursor-pointer">7</button>
                      <button type="button" className="w-7 h-7 rounded-lg border border-slate-200 flex items-center justify-center hover:bg-slate-100 cursor-pointer">&gt;</button>
                    </div>
                  </div>
                </div>
              )}

              {/* ISI SUB-TAB 2: PRESENSI HARIAN WALI KELAS & REKAP KEHADIRAN */}
              {homeroomSubTab === 'attendance' && (() => {
                const wTotal = Math.max(1, waliAttRows.length);
                const wHadir = waliAttRows.filter((r) => r.status === 'hadir').length;
                const wIzinSakit = waliAttRows.filter((r) => r.status === 'izin' || r.status === 'sakit').length;
                const wAlpa = waliAttRows.filter((r) => r.status === 'alpa').length;
                const wRate = waliAttRows.length ? Math.round((wHadir / wTotal) * 1000) / 10 : 0;

                return (
                  <div className="mt-4 space-y-4">
                    <div className="grid grid-cols-1 sm:grid-cols-3 gap-4">
                      <div className="bg-emerald-50/70 border border-emerald-100 rounded-xl p-4 text-center">
                        <span className="text-xs text-emerald-700 font-bold">Hadir Hari Ini</span>
                        <p className="text-2xl font-extrabold text-emerald-800 mt-1">{wRate}% ({wHadir})</p>
                      </div>
                      <div className="bg-amber-50/70 border border-amber-100 rounded-xl p-4 text-center">
                        <span className="text-xs text-amber-700 font-bold">Izin / Sakit</span>
                        <p className="text-2xl font-extrabold text-amber-800 mt-1">{wIzinSakit} Siswa</p>
                      </div>
                      <div className="bg-rose-50/70 border border-rose-100 rounded-xl p-4 text-center">
                        <span className="text-xs text-rose-700 font-bold">Tanpa Keterangan (Alpa)</span>
                        <p className="text-2xl font-extrabold text-rose-800 mt-1">{wAlpa}</p>
                      </div>
                    </div>

                    <div className="bg-white border border-slate-200 rounded-2xl p-4 space-y-3">
                      <div className="flex flex-wrap items-center justify-between gap-3">
                        <div>
                          <h4 className="text-sm font-bold text-slate-900">Input Presensi Harian Wali Kelas</h4>
                          <p className="text-xs text-slate-500">Data tersimpan langsung ke database dan sinkron ke Ringkasan Kehadiran Siswa.</p>
                        </div>
                        <div className="flex items-center gap-2">
                          <input
                            type="date"
                            value={waliAttDate}
                            onChange={(e) => setWaliAttDate(e.target.value)}
                            className="px-3 py-1.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700"
                          />
                          <button
                            type="button"
                            onClick={handleSaveWaliAttendance}
                            disabled={waliAttSaving || waliAttLoading || !waliAttRows.length}
                            className="px-4 py-1.5 rounded-xl bg-blue-600 hover:bg-blue-700 disabled:opacity-50 text-white text-xs font-bold transition cursor-pointer"
                          >
                            {waliAttSaving ? 'Menyimpan...' : 'Simpan Presensi'}
                          </button>
                        </div>
                      </div>

                      {waliAttLoading ? (
                        <div className="py-6 text-center text-xs text-slate-400">Memuat daftar siswa kelas perwalian...</div>
                      ) : waliAttRows.length === 0 ? (
                        <div className="py-6 text-center text-xs text-slate-400">Belum ada siswa aktif terdaftar di kelas perwalian.</div>
                      ) : (
                        <div className="divide-y divide-slate-100">
                          {waliAttRows.map((row) => (
                            <div key={row.student_user_id} className="py-2.5 flex items-center justify-between gap-3">
                              <div className="min-w-0">
                                <p className="text-xs font-bold text-slate-900 truncate">{row.name}</p>
                                <p className="text-[11px] text-slate-400">NISN: {row.nisn || '-'} &bull; {row.saved ? 'Tersimpan' : 'Belum disimpan'}</p>
                              </div>
                              <div className="flex gap-1 shrink-0">
                                {[
                                  { k: 'hadir', l: 'H', cls: 'bg-emerald-600 text-white' },
                                  { k: 'izin', l: 'I', cls: 'bg-blue-600 text-white' },
                                  { k: 'sakit', l: 'S', cls: 'bg-amber-500 text-white' },
                                  { k: 'alpa', l: 'A', cls: 'bg-rose-600 text-white' },
                                ].map((b) => (
                                  <button
                                    key={b.k}
                                    type="button"
                                    onClick={() => setWaliAttRows((prev) => prev.map((x) => x.student_user_id === row.student_user_id ? { ...x, status: b.k } : x))}
                                    className={`w-8 h-8 rounded-lg text-xs font-bold transition cursor-pointer ${
                                      row.status === b.k ? b.cls : 'bg-slate-100 text-slate-500 hover:bg-slate-200'
                                    }`}
                                  >
                                    {b.l}
                                  </button>
                                ))}
                              </div>
                            </div>
                          ))}
                        </div>
                      )}
                    </div>
                  </div>
                );
              })()}

              {/* ISI SUB-TAB 3: CATATAN WALI KELAS */}
              {homeroomSubTab === 'notes' && (
                <div className="mt-4 space-y-3">
                  {HOMEROOM_STUDENTS.map(s => (
                    <div key={s.id} className="bg-slate-50/80 border border-slate-200 rounded-xl p-4 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                      <div className="flex items-center gap-3">
                        <div className="w-8 h-8 rounded-full bg-blue-100 text-blue-700 font-bold text-xs flex items-center justify-center shrink-0">
                          {s.name.charAt(0)}
                        </div>
                        <div>
                          <p className="font-bold text-slate-900 text-xs">{s.name}</p>
                          <p className="text-xs text-slate-600 mt-0.5">{s.note || 'Belum ada catatan pembinaan khusus.'}</p>
                        </div>
                      </div>
                      <button
                        type="button"
                        onClick={() => {
                          setSelectedStudentNote(s);
                          setNoteContent(s.note || '');
                        }}
                        className="border border-blue-200 text-blue-600 hover:bg-blue-50 rounded-lg px-3 py-1.5 text-xs font-semibold transition cursor-pointer self-end sm:self-auto"
                      >
                        Sunting Catatan
                      </button>
                    </div>
                  ))}
                </div>
              )}

              {/* ISI SUB-TAB 4: BIMBINGAN & KONSELING */}
              {homeroomSubTab === 'counseling' && (
                <div className="mt-4 bg-blue-50/60 border border-blue-100 rounded-xl p-5 text-center space-y-2">
                  <div className="w-12 h-12 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mx-auto mb-2">
                    <Icons.StarGroup className="w-6 h-6 text-blue-600" />
                  </div>
                  <h4 className="font-bold text-slate-900 text-sm">Pusat Koordinasi BK & Wali Kelas</h4>
                  <p className="text-xs text-slate-600 max-w-md mx-auto">
                    Seluruh catatan perkembangan karakter, kedisiplinan, dan konsultasi karir industri siswa kelas XI PPLG 1 tersinkronisasi langsung dengan Guru Bimbingan Konseling.
                  </p>
                  <div className="pt-2">
                    <button
                      type="button"
                      onClick={() => showToast('Membuka formulir rujukan bimbingan konseling')}
                      className="bg-blue-600 hover:bg-blue-700 text-white rounded-xl px-4 py-2 text-xs font-bold transition shadow-sm cursor-pointer"
                    >
                      Ajukan Rujukan Konseling Siswa
                    </button>
                  </div>
                </div>
              )}

            </MotionCard>

          </div>

          {/* ======================================================= */}
          {/* PANEL C: JADWAL MENGAJAR (#panel-jadwal-mengajar)       */}
          {/* ======================================================= */}
          <div id="panel-jadwal-mengajar" className={mainTab === 'jadwal-mengajar' ? 'flex flex-col gap-6 w-full' : 'hidden'}>

            {/* HERO BANNER JADWAL MENGAJAR */}
            <div className="bg-gradient-to-br from-white via-[#eff6ff] to-[#f3e8ff] border border-blue-200/80 text-slate-900 rounded-3xl p-4 sm:p-6 lg:px-8 flex flex-col lg:flex-row justify-between items-center gap-4 lg:gap-8 shadow-sm relative overflow-hidden">
              {/* Subtle Geometric Rings Matching Schedule Owl Palette */}
              <div className="absolute -top-12 right-16 w-36 h-36 rounded-full border-[10px] border-purple-200/50 pointer-events-none"></div>
              <div className="absolute -bottom-16 right-40 w-44 h-44 rounded-full bg-blue-200/35 pointer-events-none"></div>

              <div className="relative z-10 flex-1 w-full">
                <span className="bg-blue-100/85 border border-blue-200 text-blue-700 text-[11px] font-bold px-3 py-1 rounded-full inline-block mb-2.5">
                  Profil Guru &gt; Jadwal Mengajar
                </span>
                <AnimatedHeading
                  as="h1"
                  text="Jadwal Mengajar"
                  className="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900 block"
                />
                <p className="text-xs sm:text-sm text-slate-600 mt-1.5 max-w-md leading-relaxed">
                  Atur dan pantau jadwal mengajar serta kelas yang Anda ampu di E-Learning SMK Mutuharjo.
                </p>

                <div className="inline-flex items-center gap-2.5 bg-white/90 border border-blue-200/80 py-1.5 px-3 rounded-2xl text-left shadow-2xs mt-4">
                  <div className="w-7 h-7 rounded-full bg-blue-600 text-white font-extrabold text-[11px] flex items-center justify-center shadow-xs shrink-0">
                    {getInitials(profile.name)}
                  </div>
                  <div className="flex flex-col">
                    <span className="text-xs font-bold text-slate-800 leading-tight">{profile.name}</span>
                    <span className="text-[10px] text-slate-500 leading-tight">Guru Pengampu</span>
                  </div>
                </div>
              </div>

              {/* Right Visual: Schedule Owl Mascot + Matching Clock, Calendar & Board Elements */}
              <div className="relative z-10 flex items-center justify-center shrink-0 sm:mr-4">
                <div className="w-36 h-36 sm:w-44 sm:h-44 relative flex items-center justify-center">
                  <div className="absolute inset-2 rounded-full bg-white/80 pointer-events-none shadow-inner"></div>
                  <div className="absolute inset-4 rounded-full border border-purple-300/60 border-dashed pointer-events-none"></div>

                  {/* Sparkle Stars */}
                  <svg className="absolute -left-2 top-3 w-5 h-5 text-amber-400 pointer-events-none animate-pulse" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2L14.2 9.8L22 12L14.2 14.2L12 22L9.8 14.2L2 12L9.8 9.8L12 2Z"/>
                  </svg>
                  <svg className="absolute right-0 top-2 w-3.5 h-3.5 text-purple-500/75 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2L14.2 9.8L22 12L14.2 14.2L12 22L9.8 14.2L2 12L9.8 9.8L12 2Z"/>
                  </svg>

                  {/* Floating Clock Badge (Matching Owl's Clock) */}
                  <div className="absolute -left-5 bottom-7 z-20 w-8 h-8 rounded-xl bg-white/95 border border-amber-200 shadow-sm flex items-center justify-center -rotate-12 pointer-events-none">
                    <Icons.Clock className="w-4 h-4 text-amber-500" />
                  </div>

                  {/* Floating Calendar Badge (Matching Owl's Calendar) */}
                  <div className="absolute -right-4 top-8 z-20 w-8 h-8 rounded-xl bg-white/95 border border-purple-200 shadow-sm flex items-center justify-center rotate-12 pointer-events-none">
                    <Icons.Calendar className="w-4 h-4 text-purple-600" />
                  </div>

                  {/* Floating Classroom Board Badge (Matching Owl's Chalkboard) */}
                  <div className="absolute -right-3 bottom-5 z-20 w-8 h-8 rounded-xl bg-white/95 border border-blue-200 shadow-sm flex items-center justify-center -rotate-6 pointer-events-none">
                    <svg className="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                      <path strokeLinecap="round" strokeLinejoin="round" d="M8 13v-1m4 1v-3m4 3V8M5 21h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    </svg>
                  </div>

                  <img
                    src="/images/owl-jadwal-mengajar.png"
                    alt="Maskot Jadwal Mengajar SMK Mutuharjo"
                    className="relative z-10 w-full h-full object-contain drop-shadow-[0_12px_18px_rgba(37,99,235,0.22)] select-none pointer-events-none hover:scale-105 transition-transform duration-300"
                  />
                </div>
              </div>
            </div>

            {/* 3 KARTU STATISTIK JADWAL */}
            <div className="grid grid-cols-1 md:grid-cols-3 gap-5">
              <MotionCard delay={0.05} hoverable={false} className="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex items-center gap-4">
                <div className="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                  <Icons.Calendar className="w-6 h-6 text-blue-600" />
                </div>
                <div className="flex flex-col">
                  <span className="text-xs text-slate-500 font-medium">Total Jadwal Minggu Ini</span>
                  <span className="text-xl font-bold text-slate-900 mt-0.5">{currentSemesterSchedules.length} Jadwal</span>
                </div>
              </MotionCard>

              <MotionCard delay={0.08} hoverable={false} className="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex items-center gap-4">
                <div className="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                  <Icons.Layers className="w-6 h-6 text-blue-600" />
                </div>
                <div className="flex flex-col">
                  <span className="text-xs text-slate-500 font-medium">Total Kelas Diampu</span>
                  <span className="text-xl font-bold text-slate-900 mt-0.5">{scheduleStats.totalClasses} Kelas</span>
                </div>
              </MotionCard>

              <MotionCard delay={0.11} hoverable={false} className="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex items-center gap-4">
                <div className="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                  <Icons.Clock className="w-6 h-6 text-blue-600" />
                </div>
                <div className="flex flex-col">
                  <span className="text-xs text-slate-500 font-medium">Total Jam Mengajar</span>
                  <span className="text-xl font-bold text-slate-900 mt-0.5">{scheduleStats.totalHoursText}</span>
                </div>
              </MotionCard>
            </div>

            {/* FILTER HARI & SEMESTER */}
            <MotionCard delay={0.14} hoverable={false} className="bg-white rounded-2xl border border-slate-200 px-5 py-3.5 shadow-sm flex flex-col xl:flex-row justify-between items-start xl:items-center gap-4">
              <div className="flex flex-wrap items-center gap-2">
                <div className="flex items-center gap-2 mr-1">
                  <Icons.Calendar className="w-4 h-4 text-blue-600" />
                  <span className="text-sm font-semibold text-slate-800">Pilih Hari</span>
                </div>
                <button
                  type="button"
                  onClick={() => setSelectedDay("Semua")}
                  className={`px-3.5 py-1.5 rounded-full text-xs font-semibold transition cursor-pointer ${
                    selectedDay === "Semua"
                      ? 'bg-blue-600 text-white shadow-sm'
                      : 'bg-slate-50 hover:bg-blue-50 text-slate-600 border border-slate-200/70'
                  }`}
                >
                  Semua
                </button>
                {DAYS_LIST.map((day) => (
                  <button
                    key={day}
                    type="button"
                    onClick={() => setSelectedDay(day)}
                    className={`px-3.5 py-1.5 rounded-full text-xs font-semibold transition cursor-pointer ${
                      selectedDay === day
                        ? 'bg-blue-600 text-white shadow-sm'
                        : 'bg-slate-50 hover:bg-blue-50 text-slate-600 border border-slate-200/70'
                    }`}
                  >
                    {day}
                  </button>
                ))}
              </div>

              <div className="w-full xl:w-auto xl:border-l xl:border-slate-200 xl:pl-5 flex flex-wrap items-center gap-3">
                <div className="flex items-center gap-1.5">
                  <Icons.GraduationCap className="w-4 h-4 text-blue-600" />
                  <span className="text-xs font-semibold text-slate-600">Semester</span>
                </div>
                <select
                  value={selectedSemester}
                  onChange={(e) => setSelectedSemester(e.target.value)}
                  className="bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2 text-xs font-semibold text-slate-800 outline-none focus:border-blue-600 cursor-pointer"
                >
                  <option value="ganjil_2025_2026">Semester Ganjil 2025/2026</option>
                  <option value="genap_2025_2026">Semester Genap 2025/2026</option>
                  <option value="ganjil_2026_2027">Semester Ganjil 2026/2027</option>
                </select>
              </div>
            </MotionCard>

            {/* TABEL JADWAL MENGAJAR MINGGU INI */}
            <MotionCard delay={0.17} hoverable={false} className="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col">
              <div className="flex items-center justify-between mb-4">
                <div className="flex items-center gap-2">
                  <Icons.Calendar className="w-4 h-4 text-blue-600" />
                  <span className="text-base font-bold text-slate-900">Jadwal Mengajar Minggu Ini</span>
                </div>
                {selectedDay && selectedDay !== "Semua" && (
                  <span className="text-xs font-medium text-slate-500 bg-slate-100 px-2.5 py-1 rounded-lg">
                    Menampilkan hari: <strong className="text-slate-800">{selectedDay}</strong>
                  </span>
                )}
              </div>

              <div className="overflow-x-auto">
                <table className="w-full text-left border-collapse">
                  <thead>
                    <tr className="bg-blue-50/70 text-slate-700 text-xs font-bold">
                      <th className="py-3 px-4 rounded-l-xl">Hari</th>
                      <th className="py-3 px-4">Waktu</th>
                      <th className="py-3 px-4">Mata Pelajaran</th>
                      <th className="py-3 px-4">Kelas</th>
                      <th className="py-3 px-4">Ruang</th>
                      <th className="py-3 px-4">Status</th>
                      <th className="py-3 px-4 rounded-r-xl text-right">Aksi</th>
                    </tr>
                  </thead>
                  <tbody className="divide-y divide-slate-100 text-sm">
                    {filteredTableSchedules.length > 0 ? (
                      filteredTableSchedules.map((row) => (
                        <tr key={row.id} className="hover:bg-slate-50/70 transition-colors">
                          <td className="py-3.5 px-4 font-semibold text-slate-900">
                            <div className="flex items-center gap-2">
                              <Icons.Calendar className="w-3.5 h-3.5 text-blue-500 shrink-0" />
                              <span>{row.day}</span>
                            </div>
                          </td>
                          <td className="py-3.5 px-4 text-slate-600 tabular-nums">
                            <div className="flex items-center gap-1.5">
                              <Icons.Clock className="w-3.5 h-3.5 text-slate-400 shrink-0" />
                              <span>{row.time}</span>
                            </div>
                          </td>
                          <td className="py-3.5 px-4 font-semibold text-slate-800">{row.subject}</td>
                          <td className="py-3.5 px-4">
                            <span className="bg-blue-50 text-blue-600 px-2.5 py-1 rounded-lg text-xs font-semibold inline-block">{row.class}</span>
                          </td>
                          <td className="py-3.5 px-4 text-slate-600">{row.room}</td>
                          <td className="py-3.5 px-4">
                            <span className="bg-emerald-50 text-emerald-600 px-2.5 py-1 rounded-full text-xs font-semibold inline-flex items-center gap-1">
                              ✓ {row.status}
                            </span>
                          </td>
                          <td className="py-3.5 px-4 text-right whitespace-nowrap">
                            <a
                              href={`/guru/jadwal-mengajar/${row.id}/ajukan-pengganti`}
                              className="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-blue-50 hover:bg-blue-600 text-blue-700 hover:text-white border border-blue-200/80 text-xs font-bold transition-colors"
                            >
                              Ajukan Jadwal Pengganti
                            </a>
                          </td>
                        </tr>
                      ))
                    ) : (
                      <tr>
                        <td colSpan="7" className="py-8 text-center text-slate-400 text-xs italic">
                          Tidak ada jadwal mengajar pada hari {selectedDay}.
                        </td>
                      </tr>
                    )}
                  </tbody>
                </table>
              </div>
            </MotionCard>

          </div>

          {/* Footer */}
          <footer className="text-center text-xs text-slate-400 py-4">
            © 2026 E-Learning SMK Mutuharjo • SMK Muhammadiyah 1 Sukoharjo
          </footer>

        </main>

      </div>

      {/* ========================================================= */}
      {/* MODAL 1: UBAH PROFIL GURU                                 */}
      {/* ========================================================= */}
      {isEditProfileOpen && (
        <div className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4" data-lenis-prevent="true">
          <div className="bg-white rounded-3xl border border-slate-200 max-w-lg w-full p-6 shadow-2xl animate-in zoom-in-95 duration-150 overflow-y-auto max-h-[90vh]">
            <div className="flex items-center justify-between pb-4 border-b border-slate-100">
              <h3 className="text-base font-bold text-slate-900">Ubah Profil Guru</h3>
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
                  <label className="text-xs font-bold text-slate-700 block mb-1">Username</label>
                  <input
                    type="text"
                    required
                    value={editFormData.username}
                    onChange={(e) => setEditFormData({ ...editFormData, username: e.target.value })}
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
                <label className="text-xs font-bold text-slate-700 block mb-1">Email Sekolah</label>
                <input
                  type="email"
                  required
                  value={editFormData.email}
                  onChange={(e) => setEditFormData({ ...editFormData, email: e.target.value })}
                  className="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-blue-600 bg-slate-50/50"
                />
              </div>

              <div className="grid grid-cols-2 gap-3">
                <div>
                  <label className="text-xs font-bold text-slate-700 block mb-1">Mata Pelajaran</label>
                  <input
                    type="text"
                    value={editFormData.subject}
                    onChange={(e) => setEditFormData({ ...editFormData, subject: e.target.value })}
                    className="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-blue-600 bg-slate-50/50"
                  />
                </div>
                <div>
                  <label className="text-xs font-bold text-slate-700 block mb-1">Wali Kelas</label>
                  <input
                    type="text"
                    value={editFormData.homeroomClass}
                    onChange={(e) => setEditFormData({ ...editFormData, homeroomClass: e.target.value })}
                    className="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-blue-600 bg-slate-50/50"
                  />
                </div>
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

      {/* ========================================================= */}
      {/* MODAL 3: BUAT PENGUMUMAN KELAS WALI                       */}
      {/* ========================================================= */}
      {isAnnouncementModalOpen && (
        <div className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4" data-lenis-prevent="true">
          <div className="bg-white rounded-3xl border border-slate-200 max-w-lg w-full p-6 shadow-2xl animate-in zoom-in-95 duration-150">
            <div className="flex items-center justify-between pb-4 border-b border-slate-100">
              <div className="flex items-center gap-2">
                <Icons.Megaphone className="w-4 h-4 text-blue-600" />
                <h3 className="text-base font-bold text-slate-900">Buat Pengumuman Kelas XI PPLG 1</h3>
              </div>
              <button
                type="button"
                onClick={() => setIsAnnouncementModalOpen(false)}
                className="w-8 h-8 rounded-full hover:bg-slate-100 flex items-center justify-center transition cursor-pointer"
              >
                <Icons.X className="w-4 h-4 text-slate-500" />
              </button>
            </div>

            <form onSubmit={handlePublishAnnouncement} className="flex flex-col gap-4 mt-4">
              <div>
                <label className="text-xs font-bold text-slate-700 block mb-1">Judul Pengumuman</label>
                <input
                  type="text"
                  required
                  placeholder="Misal: Persiapan Pelaksanaan Penilaian Akhir Semester"
                  className="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-blue-600 bg-slate-50/50"
                />
              </div>

              <div>
                <label className="text-xs font-bold text-slate-700 block mb-1">Target Penerima</label>
                <select className="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-blue-600 bg-slate-50/50">
                  <option>Seluruh Siswa & Wali Murid XI PPLG 1</option>
                  <option>Khusus Siswa XI PPLG 1</option>
                  <option>Khusus Wali Murid XI PPLG 1</option>
                </select>
              </div>

              <div>
                <label className="text-xs font-bold text-slate-700 block mb-1">Isi Pesan Pengumuman</label>
                <textarea
                  rows="4"
                  required
                  placeholder="Tuliskan isi pesan pengumuman kelas perwalian..."
                  className="w-full text-xs p-3.5 rounded-xl border border-slate-200 focus:outline-none focus:border-blue-600 bg-slate-50/50"
                ></textarea>
              </div>

              <div className="flex items-center justify-end gap-2.5 pt-4 border-t border-slate-100 mt-2">
                <button
                  type="button"
                  onClick={() => setIsAnnouncementModalOpen(false)}
                  className="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 transition cursor-pointer"
                >
                  Batal
                </button>
                <button
                  type="submit"
                  className="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold transition shadow-sm shadow-blue-500/20 cursor-pointer"
                >
                  Kirim Pengumuman
                </button>
              </div>
            </form>
          </div>
        </div>
      )}

      {/* ========================================================= */}
      {/* MODAL 4: DETAIL SISWA                                     */}
      {/* ========================================================= */}
      {selectedStudentDetail && (
        <div className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4" data-lenis-prevent="true">
          <div className="bg-white rounded-3xl border border-slate-200 max-w-md w-full p-6 shadow-2xl animate-in zoom-in-95 duration-150">
            <div className="flex items-center justify-between pb-3 border-b border-slate-100">
              <h3 className="text-base font-bold text-slate-900">Biodata Siswa Perwalian</h3>
              <button
                type="button"
                onClick={() => setSelectedStudentDetail(null)}
                className="w-8 h-8 rounded-full hover:bg-slate-100 flex items-center justify-center transition cursor-pointer"
              >
                <Icons.X className="w-4 h-4 text-slate-500" />
              </button>
            </div>

            <div className="mt-4 flex flex-col items-center text-center">
              <div className="w-16 h-16 rounded-full bg-blue-100 text-blue-700 font-extrabold text-xl flex items-center justify-center shadow-xs">
                {selectedStudentDetail.name.charAt(0)}
              </div>
              <h4 className="font-bold text-slate-900 text-base mt-2">{selectedStudentDetail.name}</h4>
              <p className="font-mono text-xs text-slate-500">NISN: {selectedStudentDetail.nisn}</p>
            </div>

            <div className="mt-4 divide-y divide-slate-100 text-xs text-slate-600 border-t border-slate-100">
              <div className="py-2.5 flex justify-between">
                <span>Kelas</span>
                <span className="font-bold text-slate-900">XI PPLG 1</span>
              </div>
              <div className="py-2.5 flex justify-between">
                <span>Jenis Kelamin</span>
                <span className="font-bold text-slate-900">{selectedStudentDetail.gender}</span>
              </div>
              <div className="py-2.5 flex justify-between">
                <span>Tingkat Kehadiran</span>
                <span className="font-bold text-emerald-600">{selectedStudentDetail.attendance}</span>
              </div>
              <div className="py-2.5 flex justify-between">
                <span>Status Keaktifan</span>
                <span className="font-bold text-emerald-600">✓ Aktif</span>
              </div>
            </div>

            <div className="mt-5 flex justify-end">
              <button
                type="button"
                onClick={() => setSelectedStudentDetail(null)}
                className="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold transition shadow-sm cursor-pointer"
              >
                Tutup
              </button>
            </div>
          </div>
        </div>
      )}

      {/* ========================================================= */}
      {/* MODAL 5: CATATAN WALI KELAS                               */}
      {/* ========================================================= */}
      {selectedStudentNote && (
        <div className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4" data-lenis-prevent="true">
          <div className="bg-white rounded-3xl border border-slate-200 max-w-md w-full p-6 shadow-2xl animate-in zoom-in-95 duration-150">
            <div className="flex items-center justify-between pb-3 border-b border-slate-100">
              <h3 className="text-base font-bold text-slate-900">Catatan Wali Kelas</h3>
              <button
                type="button"
                onClick={() => setSelectedStudentNote(null)}
                className="w-8 h-8 rounded-full hover:bg-slate-100 flex items-center justify-center transition cursor-pointer"
              >
                <Icons.X className="w-4 h-4 text-slate-500" />
              </button>
            </div>

            <form onSubmit={handleSaveStudentNote} className="flex flex-col gap-4 mt-4">
              <div>
                <label className="text-xs font-bold text-slate-700 block mb-1">Nama Siswa</label>
                <p className="text-xs font-bold text-blue-700 bg-blue-50/70 p-2.5 rounded-xl border border-blue-100">
                  {selectedStudentNote.name} ({selectedStudentNote.nisn})
                </p>
              </div>

              <div>
                <label className="text-xs font-bold text-slate-700 block mb-1">Isi Catatan Pembimbingan</label>
                <textarea
                  rows="4"
                  required
                  value={noteContent}
                  onChange={(e) => setNoteContent(e.target.value)}
                  placeholder="Tuliskan catatan akademik, kedisiplinan, atau catatan apresiasi untuk siswa ini..."
                  className="w-full text-xs p-3.5 rounded-xl border border-slate-200 focus:outline-none focus:border-blue-600 bg-slate-50/50"
                ></textarea>
              </div>

              <div className="flex items-center justify-end gap-2.5 pt-4 border-t border-slate-100 mt-2">
                <button
                  type="button"
                  onClick={() => setSelectedStudentNote(null)}
                  className="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 transition cursor-pointer"
                >
                  Batal
                </button>
                <button
                  type="submit"
                  className="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold transition shadow-sm cursor-pointer"
                >
                  Simpan Catatan
                </button>
              </div>
            </form>
          </div>
        </div>
      )}

      {/* ========================================================= */}
      {/* MODAL 5: EDIT AVATAR GURU (RAMBUT, EKSPRESI, KACAMATA)    */}
      {/* ========================================================= */}
      {isAvatarModalOpen && (
        <div
          onClick={(e) => { if (e.target === e.currentTarget) setIsAvatarModalOpen(false); }}
          className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4"
        >
          <div className="w-full max-w-[440px] bg-white rounded-[2rem] shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">
            {/* Header */}
            <div className="px-6 py-4 flex items-center justify-between border-b border-slate-100 shrink-0">
              <button
                type="button"
                onClick={() => setIsAvatarModalOpen(false)}
                className="p-2 -ml-2 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-full transition cursor-pointer"
                title="Tutup"
              >
                <Icons.X className="w-5 h-5" />
              </button>
              <h3 className="text-base font-extrabold text-slate-800 tracking-tight">Edit Avatar</h3>
              <button
                type="button"
                onClick={saveAvatarCustomization}
                className="text-sm font-extrabold text-sky-500 hover:text-sky-600 px-2 py-1 rounded-lg hover:bg-sky-50 transition cursor-pointer uppercase tracking-wide"
              >
                SELESAI
              </button>
            </div>

            {/* Live Preview Stage */}
            <div className="w-full h-56 sm:h-64 bg-gradient-to-b from-[#dbeafe] to-[#bfdbfe] relative overflow-hidden flex items-center justify-center shrink-0">
              {isTeacherFemale ? (
                <div className="relative w-56 h-56 sm:w-64 sm:h-64 pointer-events-none select-none" style={{ transform: 'scale(2.45)', transformOrigin: '50% 3%' }}>
                  <img src={femaleBaseUrl} alt="Base Avatar Guru Perempuan" className="absolute inset-0 z-10 w-full h-full object-contain" />
                  <img src={teacherExprMap[draftAvatar.expr] || teacherExprMap.senyum} alt="Ekspresi Avatar" className="absolute z-20 object-contain" style={femaleExprStyle} />
                  <img src={femaleHijabUrl} alt="Hijab Avatar" className="absolute z-30 object-fill" style={femaleHijabStyle} />
                </div>
              ) : (
                <div className="relative w-56 h-56 sm:w-64 sm:h-64 pointer-events-none select-none" style={{ transform: 'scale(1.95)', transformOrigin: '50% 0%' }}>
                  <img src="/assets/avatars/guru-cowo/base.png" alt="Base Avatar" className="absolute z-10 object-contain" style={{ width: '68%', left: '16.35%', top: '3%', maxWidth: 'none', height: 'auto' }} />
                  <img src={teacherExprMap[draftAvatar.expr] || teacherExprMap.senyum} alt="Ekspresi Avatar" className="absolute z-20 object-contain" style={teacherExprStyleMap[draftAvatar.expr] || teacherExprStyleMap.senyum} />
                  <img src={teacherHairMap[draftAvatar.hair] || teacherHairMap['belah-samping']} alt="Rambut Avatar" className="absolute z-30 object-contain" style={teacherHairStyleMap[draftAvatar.hair] || teacherHairStyleMap['belah-samping']} />
                  {draftAvatar.glasses && draftAvatar.glasses !== 'none' && teacherGlassesMap[draftAvatar.glasses] && (
                    <img src={teacherGlassesMap[draftAvatar.glasses]} alt="Kacamata Avatar" className="absolute z-40 object-contain" style={{ width: '31%', left: '34.5%', top: '12.2%' }} />
                  )}
                </div>
              )}

              <div className="absolute bottom-3 left-3 right-3 flex items-center justify-between pointer-events-none">
                <span className="px-2.5 py-1 rounded-full bg-white/85 backdrop-blur-sm text-slate-700 text-[11px] font-bold shadow-xs border border-white">
                  Role: Guru
                </span>
                <span className="px-2.5 py-1 rounded-full bg-white/85 backdrop-blur-sm text-slate-700 text-[11px] font-bold shadow-xs border border-white">
                  Gender: {profile.gender}
                </span>
              </div>
            </div>

            {/* Category Tabs */}
            <div className={`grid ${isTeacherFemale ? 'grid-cols-1' : 'grid-cols-3'} border-b border-slate-200 bg-white shrink-0`}>
              {!isTeacherFemale && (
                <button
                  type="button"
                  onClick={() => setAvatarTab('hair')}
                  className={`py-3 flex flex-col items-center justify-center gap-1 border-b-[3px] transition cursor-pointer ${
                    avatarTab === 'hair' ? 'border-sky-500 text-sky-500' : 'border-transparent text-slate-400 hover:text-slate-600'
                  }`}
                >
                  <svg className="w-6 h-6" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                    <path strokeLinecap="round" strokeLinejoin="round" d="M6 12a6 6 0 0 1 12 0c0-3-2-5.5-4.5-6.5-.5 1.5-2 2.5-4 2.5C7.5 8 6 9.8 6 12Z" />
                    <path strokeLinecap="round" strokeLinejoin="round" d="M7 13.5v1a5 5 0 0 0 10 0v-1" />
                  </svg>
                  <span className="text-[10px] font-bold">Rambut</span>
                </button>
              )}
              <button
                type="button"
                onClick={() => setAvatarTab('expr')}
                className={`py-3 flex flex-col items-center justify-center gap-1 border-b-[3px] transition cursor-pointer ${
                  avatarTab === 'expr' ? 'border-sky-500 text-sky-500' : 'border-transparent text-slate-400 hover:text-slate-600'
                }`}
              >
                <svg className="w-6 h-6" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                  <circle cx="12" cy="12" r="9" />
                  <path strokeLinecap="round" strokeLinejoin="round" d="M9 10h.01M15 10h.01M8.5 14.5a4.5 4.5 0 007 0" />
                </svg>
                <span className="text-[10px] font-bold">Ekspresi</span>
              </button>
              {!isTeacherFemale && (
                <button
                  type="button"
                  onClick={() => setAvatarTab('glasses')}
                  className={`py-3 flex flex-col items-center justify-center gap-1 border-b-[3px] transition cursor-pointer ${
                    avatarTab === 'glasses' ? 'border-sky-500 text-sky-500' : 'border-transparent text-slate-400 hover:text-slate-600'
                  }`}
                >
                  <svg className="w-6 h-6" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                    <circle cx="7" cy="13" r="3.5" />
                    <circle cx="17" cy="13" r="3.5" />
                    <path strokeLinecap="round" strokeLinejoin="round" d="M10.5 13h3M3.5 13H2m20 0h-1.5" />
                  </svg>
                  <span className="text-[10px] font-bold">Kacamata</span>
                </button>
              )}
            </div>

            {/* Option Panels */}
            <div data-lenis-prevent className="p-5 overflow-y-auto overscroll-contain flex-1 bg-slate-50/50 space-y-4">
              {avatarTab === 'hair' && (
                <div className="space-y-3">
                  <h4 className="text-xs font-extrabold text-slate-700 uppercase tracking-wider">{isTeacherFemale ? 'Styling Hijab' : 'Styling Rambut'}</h4>
                  <div className={`grid ${isTeacherFemale ? 'grid-cols-2' : 'grid-cols-3'} gap-3`}>
                    {teacherHairOptions.map((opt) => (
                      <button
                        key={opt.id}
                        type="button"
                        onClick={() => setDraftAvatar((prev) => ({ ...prev, hair: opt.id }))}
                        className={`flex flex-col items-center justify-center p-3 rounded-2xl border-2 font-bold text-xs transition-all cursor-pointer text-center gap-1.5 select-none ${
                          draftAvatar.hair === opt.id
                            ? 'border-sky-400 bg-sky-50 text-sky-700'
                            : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50'
                        }`}
                      >
                        <div className="w-16 h-16 overflow-hidden mx-auto flex items-center justify-center">
                          <img
                            src={teacherHairMap[opt.id]}
                            alt={opt.label}
                            className="w-full h-full object-contain pointer-events-none"
                            style={isTeacherFemale ? { transform: 'scale(2.8)', transformOrigin: '50% 10%' } : undefined}
                          />
                        </div>
                        <span>{opt.label}</span>
                      </button>
                    ))}
                  </div>
                </div>
              )}

              {avatarTab === 'expr' && (
                <div className="space-y-3">
                  <h4 className="text-xs font-extrabold text-slate-700 uppercase tracking-wider">Ekspresi Wajah</h4>
                  <div className="grid grid-cols-2 gap-3">
                    {teacherExprOptions.map((opt) => (
                      <button
                        key={opt.id}
                        type="button"
                        onClick={() => setDraftAvatar((prev) => ({ ...prev, expr: opt.id }))}
                        className={`flex flex-col items-center justify-center p-3 rounded-2xl border-2 font-bold text-xs transition-all cursor-pointer text-center gap-1.5 select-none ${
                          draftAvatar.expr === opt.id
                            ? 'border-sky-400 bg-sky-50 text-sky-700'
                            : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50'
                        }`}
                      >
                        <div className="w-16 h-16 overflow-hidden mx-auto flex items-center justify-center">
                          <img
                            src={teacherExprMap[opt.id]}
                            alt={opt.label}
                            className="w-full h-full object-contain pointer-events-none"
                          />
                        </div>
                        <span>{opt.label}</span>
                      </button>
                    ))}
                  </div>
                </div>
              )}

              {avatarTab === 'glasses' && (
                <div className="space-y-3">
                  <h4 className="text-xs font-extrabold text-slate-700 uppercase tracking-wider">Aksesoris Kacamata</h4>
                  <div className="grid grid-cols-3 gap-3">
                    <button
                      type="button"
                      onClick={() => setDraftAvatar((prev) => ({ ...prev, glasses: 'none' }))}
                      className={`flex flex-col items-center justify-center p-3 rounded-2xl border-2 font-bold text-xs transition-all cursor-pointer text-center gap-1.5 select-none ${
                        (!draftAvatar.glasses || draftAvatar.glasses === 'none')
                          ? 'border-sky-400 bg-sky-50 text-sky-700'
                          : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50'
                      }`}
                    >
                      <div className="w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center text-slate-400">
                        <svg className="w-6 h-6" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                          <path strokeLinecap="round" strokeLinejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                        </svg>
                      </div>
                      <span>Tanpa Kacamata</span>
                    </button>
                    {[
                      { id: 'bulat-hitam', label: 'Bulat Hitam' },
                      { id: 'kotak-abu', label: 'Kotak Abu' },
                      { id: 'kotak-amber', label: 'Kotak Amber' },
                      { id: 'oval-biru', label: 'Oval Biru' },
                    ].map((opt) => (
                      <button
                        key={opt.id}
                        type="button"
                        onClick={() => setDraftAvatar((prev) => ({ ...prev, glasses: opt.id }))}
                        className={`flex flex-col items-center justify-center p-3 rounded-2xl border-2 font-bold text-xs transition-all cursor-pointer text-center gap-1.5 select-none ${
                          draftAvatar.glasses === opt.id
                            ? 'border-sky-400 bg-sky-50 text-sky-700'
                            : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50'
                        }`}
                      >
                        <img src={teacherGlassesMap[opt.id]} alt={opt.label} className="w-16 h-16 object-contain mx-auto pointer-events-none" />
                        <span>{opt.label}</span>
                      </button>
                    ))}
                  </div>
                </div>
              )}
            </div>

            {/* Footer Locked Notice */}
            <div className="px-5 py-3 bg-amber-50/80 border-t border-amber-100 flex items-center gap-2 text-[11px] text-amber-800 shrink-0">
              <svg className="w-4 h-4 text-amber-500 shrink-0" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                <path strokeLinecap="round" strokeLinejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
              </svg>
              <span><strong className="font-bold">Akun Resmi Sekolah:</strong> Role &amp; Gender dikunci sesuai data Dapodik.</span>
            </div>
          </div>
        </div>
      )}

    </div>
  );
}

try {
  const rootElement = document.getElementById('root');
  if (rootElement) {
    const root = ReactDOM.createRoot(rootElement);
    root.render(<TeacherProfileApp />);
  }
} catch (err) {
  console.error("Gagal me-render TeacherProfileApp:", err);
  var errDiv = document.getElementById('debug-error-box');
  if (!errDiv) {
    errDiv = document.createElement('div');
    errDiv.id = 'debug-error-box';
    errDiv.style.cssText = 'position:fixed;top:10px;left:10px;right:10px;z-index:999999;background:#fee2e2;border:2px solid #ef4444;color:#991b1b;padding:16px;border-radius:12px;font-family:monospace;font-size:13px;white-space:pre-wrap;';
    document.body.prepend(errDiv);
  }
  errDiv.innerHTML = '<h3 style="margin:0 0 8px 0;font-weight:bold;">⚠️ Gagal Render React:</h3><div>' + err.message + '</div><pre style="margin-top:8px;font-size:11px;">' + err.stack + '</pre>';
}
    </script>
    @endverbatim
</body>
</html>