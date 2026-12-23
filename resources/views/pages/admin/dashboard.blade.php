<!DOCTYPE html>
<html lang="id" class="bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Admin Sekolah - SMK Mutuharjo E-Learning</title>
    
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
    <script src="https://unpkg.com/react@18/umd/react.production.min.js"></script>
    <script src="https://unpkg.com/react-dom@18/umd/react-dom.production.min.js"></script>
    <script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>
    <script>window.__DISABLE_LENIS__ = true;</script>
    @include('partials.animations')
</head>
<body class="bg-slate-50 font-sans antialiased text-slate-800 min-h-screen">
    <div id="root"></div>

    @php
        $roleRowsStats = \Illuminate\Support\Facades\DB::table('role_user')
            ->join('roles', 'roles.id', '=', 'role_user.role_id')
            ->join('users', 'users.id', '=', 'role_user.user_id')
            ->whereNull('users.deleted_at')
            ->select('users.id', 'users.created_at', 'roles.name as role_name')
            ->get()
            ->groupBy('id');

        $siswaCreated = [];
        $guruCreated = [];
        $waliCreated = [];
        foreach ($roleRowsStats as $uid => $rGroup) {
            $rNames = $rGroup->pluck('role_name')->map(fn ($r) => strtolower($r))->toArray();
            $createdAt = \Carbon\Carbon::parse($rGroup->first()->created_at);
            if (in_array('siswa', $rNames, true) || in_array('student', $rNames, true)) {
                $siswaCreated[] = $createdAt;
            }
            if (in_array('guru', $rNames, true) || in_array('teacher', $rNames, true) || in_array('wali kelas', $rNames, true) || in_array('homeroom_teacher', $rNames, true)) {
                $guruCreated[] = $createdAt;
            }
            if (in_array('orang tua / wali', $rNames, true) || in_array('parent', $rNames, true) || in_array('orang_tua', $rNames, true) || in_array('wali', $rNames, true)) {
                $waliCreated[] = $createdAt;
            }
        }

        $countUpTo = function (array $dates, \Carbon\Carbon $cutoff): int {
            $c = 0;
            foreach ($dates as $d) {
                if ($d->lte($cutoff)) $c++;
            }
            return $c;
        };

        $nowWib = now()->timezone(config('app.timezone', 'Asia/Jakarta'));

        $buildSeries = function (array $points) use ($countUpTo, $siswaCreated, $guruCreated, $waliCreated) {
            $labels = []; $siswa = []; $guru = []; $wali = [];
            foreach ($points as $pt) {
                $labels[] = $pt['label'];
                $siswa[] = $countUpTo($siswaCreated, $pt['cutoff']);
                $guru[] = $countUpTo($guruCreated, $pt['cutoff']);
                $wali[] = $countUpTo($waliCreated, $pt['cutoff']);
            }
            return ['labels' => $labels, 'siswa' => $siswa, 'guru' => $guru, 'wali' => $wali];
        };

        $pts7 = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = $nowWib->copy()->subDays($i)->endOfDay();
            $pts7[] = ['label' => $d->translatedFormat('d M'), 'cutoff' => $d];
        }

        $pts30 = [];
        for ($i = 4; $i >= 0; $i--) {
            $d = $nowWib->copy()->subDays($i * 7)->endOfDay();
            $pts30[] = ['label' => $d->translatedFormat('d M'), 'cutoff' => $d];
        }

        $ptsSem = [];
        for ($i = 5; $i >= 0; $i--) {
            $d = $nowWib->copy()->subMonths($i)->endOfMonth();
            if ($i === 0) $d = $nowWib->copy()->endOfDay();
            $ptsSem[] = ['label' => $d->translatedFormat('M y'), 'cutoff' => $d];
        }

        $adminStatsPayload = [
            'totals' => [
                'siswa' => count($siswaCreated),
                'guru' => count($guruCreated),
                'wali' => count($waliCreated),
                'kelas' => \Illuminate\Support\Facades\Schema::hasTable('class_groups')
                    ? \Illuminate\Support\Facades\DB::table('class_groups')->count()
                    : 0,
            ],
            'charts' => [
                '7 Hari Terakhir' => $buildSeries($pts7),
                '30 Hari Terakhir' => $buildSeries($pts30),
                'Semester Ini' => $buildSeries($ptsSem),
            ],
        ];
    @endphp
    <script>
        window.__DB_ADMIN_STATS__ = {!! json_encode($adminStatsPayload) !!};
        window.__APP_ROUTES__ = {
            home: {!! json_encode(route('home')) !!},
            adminProfile: {!! json_encode(route('admin.profile')) !!},
            adminDashboard: {!! json_encode(route('admin.dashboard')) !!},
            logout: {!! json_encode(route('logout')) !!}
        };
        window.__AUTH_USER__ = {
            name: {!! json_encode(Auth::check() ? Auth::user()->name : 'Admin Sekolah') !!},
            username: {!! json_encode(Auth::check() ? Auth::user()->username : 'adminsekolah') !!},
            role: 'Admin Sekolah'
        };
        window.__INITIAL_CLASS_SLUG__ = {!! json_encode($initialClassSlug ?? null) !!};
    </script>

    <style>
        html, body {
            height: auto;
            min-height: 100%;
            overflow-x: clip;
        }
        .smk-thin-scroll {
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 transparent;
        }
        .smk-thin-scroll::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        .smk-thin-scroll::-webkit-scrollbar-track {
            background: transparent;
            margin: 6px 0;
        }
        .smk-thin-scroll::-webkit-scrollbar-thumb {
            background-color: #cbd5e1;
            border-radius: 9999px;
            border: 1px solid transparent;
            background-clip: content-box;
        }
        .smk-thin-scroll::-webkit-scrollbar-thumb:hover {
            background-color: #94a3b8;
        }
        .smk-thin-scroll::-webkit-scrollbar-button {
            display: none;
            width: 0;
            height: 0;
        }
    </style>

    <script type="text/babel" src="/js/admin-dashboard.jsx?v={{ filemtime(public_path('js/admin-dashboard.jsx')) }}"></script>
</body>
</html>
