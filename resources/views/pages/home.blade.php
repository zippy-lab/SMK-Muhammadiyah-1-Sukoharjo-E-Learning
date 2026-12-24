<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SMK Mutuharjo Learning — Portal Layanan Digital Terpadu</title>
    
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
                    },
                    colors: {
                        navy: {
                            800: '#1e3a8a',
                            900: '#0f172a',
                            950: '#020617',
                        }
                    },
                    keyframes: {
                        marquee: {
                            '0%': { transform: 'translateX(0)' },
                            '100%': { transform: 'translateX(-50%)' },
                        }
                    },
                    animation: {
                        marquee: 'marquee 30s linear infinite',
                    }
                }
            }
        }
    </script>

    <!-- React, ReactDOM, Babel for Single-Page Dynamic Body Switching -->
    <script src="https://unpkg.com/react@18/umd/react.production.min.js"></script>
    <script src="https://unpkg.com/react-dom@18/umd/react-dom.production.min.js"></script>
    <script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>
    @include('partials.animations')
    @vite(['resources/js/app.js'])

    <style>
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        @keyframes marqueeSeamless {
            0% { transform: translateX(0); }
            100% { transform: translateX(-100%); }
        }

        .marquee-group {
            display: flex;
            align-items: center;
            justify-content: space-around;
            gap: 2rem;
            min-width: 100%;
            flex-shrink: 0;
            padding-right: 2rem;
            animation: marqueeSeamless 22s linear infinite;
        }

        .marquee-container:hover .marquee-group {
            animation-play-state: paused;
        }

        @keyframes owlPeekSlide {
            0% {
                transform: translateX(-15%);
            }
            70% {
                transform: translateX(-93%);
            }
            100% {
                transform: translateX(-88%);
            }
        }

        @keyframes owlGentleBob {
            0%, 100% {
                transform: scaleX(-1) translateY(0px) rotate(0deg);
            }
            50% {
                transform: scaleX(-1) translateY(-5px) rotate(2.5deg);
            }
        }

        @keyframes owlPeekSlideMobile {
            0% {
                transform: translateY(25%);
            }
            70% {
                transform: translateY(-62%);
            }
            100% {
                transform: translateY(-56%);
            }
        }

        @keyframes owlGentleBobMobile {
            0%, 100% {
                transform: translateY(0px) rotate(0deg);
            }
            50% {
                transform: translateY(-5px) rotate(2deg);
            }
        }

        .owl-peek-wrapper {
            transform: translateX(-88%);
            animation: owlPeekSlide 0.9s cubic-bezier(0.22, 1, 0.36, 1) 0.2s both;
        }

        @media (max-width: 767px) {
            .owl-peek-wrapper {
                left: auto !important;
                right: 1.25rem !important;
                top: 0 !important;
                transform: translateY(-56%);
                animation: owlPeekSlideMobile 0.9s cubic-bezier(0.22, 1, 0.36, 1) 0.2s both;
            }
        }

        .owl-peek-bob {
            transform: scaleX(-1);
            transform-origin: center bottom;
            animation: owlGentleBob 2.8s ease-in-out infinite;
        }

        .owl-peek-bob-mobile {
            transform-origin: center bottom;
            animation: owlGentleBobMobile 2.8s ease-in-out infinite;
        }

        @media (prefers-reduced-motion: reduce) {
            .owl-peek-wrapper,
            .owl-peek-bob,
            .owl-peek-bob-mobile {
                animation: none;
            }
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen relative flex flex-col font-sans selection:bg-blue-600 selection:text-white"
      data-auth-check="{{ Auth::check() ? 'true' : 'false' }}"
      data-user-name="{{ Auth::check() ? Auth::user()->name : '' }}"
      data-user-role="{{ Auth::check() && Auth::user()->roles->first() ? Auth::user()->roles->first()->key : '' }}">

    <div id="appRoot"></div>

    <script>
        window.__ROUTES__ = {
            login: {!! json_encode(route('login')) !!},
            logout: {!! json_encode(route('logout')) !!},
            home: {!! json_encode(route('home')) !!},
            profile: {!! json_encode(
                Auth::check()
                    ? (Auth::user()->hasRole([\App\Domain\Identity\Enums\RoleEnum::SUPER_ADMIN, \App\Domain\Identity\Enums\RoleEnum::SCHOOL_ADMIN, 'super_admin', 'school_admin']) ? route('admin.profile')
                        : (Auth::user()->hasRole([\App\Domain\Identity\Enums\RoleEnum::TEACHER, \App\Domain\Identity\Enums\RoleEnum::HOMEROOM_TEACHER, 'teacher', 'homeroom_teacher', 'guru', 'wali_kelas']) ? route('guru.profil')
                        : (Auth::user()->hasRole([\App\Domain\Identity\Enums\RoleEnum::PARENT, 'parent', 'orang_tua', 'wali']) ? route('wali.profile')
                        : (Auth::user()->hasRole([\App\Domain\Identity\Enums\RoleEnum::PRINCIPAL, 'principal']) ? route('principal.dashboard')
                        : route('profile')))))
                    : route('login')
            ) !!}
        };

        window.__AUTH_USER__ = {
            isLoggedIn: {{ Auth::check() ? 'true' : 'false' }},
            id: {{ Auth::check() ? Auth::id() : 'null' }},
            name: {!! json_encode(Auth::check() ? Auth::user()->name : null) !!},
            username: {!! json_encode(Auth::check() ? Auth::user()->username : null) !!},
            avatarGender: {!! json_encode(
                (Auth::check() && (
                    Auth::user()->gender === 'P' ||
                    optional(Auth::user()->studentProfile)->gender === 'P' ||
                    optional(Auth::user()->teacherProfile)->gender === 'P'
                )) ? 'cewe' : 'cowo'
            ) !!},
            avatarStorageKey: {!! json_encode(Auth::check() ? ('smk_mutuharjo_avatar_v2_user_' . Auth::id()) : 'smk_mutuharjo_avatar_v2') !!},
            role: {!! json_encode(Auth::check() && Auth::user()->roles->first() ? Auth::user()->roles->first()->key : null) !!},
            isTeacher: {{ Auth::check() && Auth::user()->hasRole([\App\Domain\Identity\Enums\RoleEnum::TEACHER, \App\Domain\Identity\Enums\RoleEnum::HOMEROOM_TEACHER, 'guru', 'wali_kelas']) ? 'true' : 'false' }},
            dashboardLabel: {!! json_encode(
                Auth::check() && Auth::user()->hasRole([\App\Domain\Identity\Enums\RoleEnum::TEACHER, \App\Domain\Identity\Enums\RoleEnum::HOMEROOM_TEACHER, 'guru', 'wali_kelas'])
                    ? 'Dashboard Guru'
                    : 'Dashboard Saya'
            ) !!},
            dashboardUrl: {!! json_encode(
                Auth::check()
                    ? (Auth::user()->hasRole([\App\Domain\Identity\Enums\RoleEnum::STUDENT, 'siswa']) ? route('siswa.beranda')
                        : (Auth::user()->hasRole([\App\Domain\Identity\Enums\RoleEnum::TEACHER, \App\Domain\Identity\Enums\RoleEnum::HOMEROOM_TEACHER, 'guru', 'wali_kelas']) ? route('guru.dashboard')
                        : (Auth::user()->hasRole([\App\Domain\Identity\Enums\RoleEnum::PARENT, 'orang_tua', 'wali']) ? route('wali.profile')
                        : (Auth::user()->hasRole([\App\Domain\Identity\Enums\RoleEnum::SUPER_ADMIN, \App\Domain\Identity\Enums\RoleEnum::SCHOOL_ADMIN]) ? route('admin.dashboard')
                        : (Auth::user()->hasRole(\App\Domain\Identity\Enums\RoleEnum::PRINCIPAL) ? route('principal.dashboard') : route('home'))))))
                    : route('login')
            ) !!}
        };

        @php
            $__schoolSettingsMap = [];
            try {
                if (\Illuminate\Support\Facades\Schema::hasTable('school_settings')) {
                    $__schoolSettingsMap = \Illuminate\Support\Facades\DB::table('school_settings')
                        ->whereIn('key', ['school_name', 'npsn', 'address', 'email', 'phone', 'logo_url'])
                        ->pluck('value', 'key')
                        ->toArray();
                }
            } catch (\Throwable $e) {}
            $__schoolSettingsPayload = [
                'school_name' => $__schoolSettingsMap['school_name'] ?? 'SMK Muhammadiyah 1 Sukoharjo',
                'npsn' => $__schoolSettingsMap['npsn'] ?? '20310435',
                'address' => !empty($__schoolSettingsMap['address']) ? $__schoolSettingsMap['address'] : 'Jl. Anggrek No.2, Denokan, Jetis, Kec. Sukoharjo, Kabupaten Sukoharjo, Jawa Tengah 57511',
                'email' => !empty($__schoolSettingsMap['email']) ? $__schoolSettingsMap['email'] : 'smkmuh_skh@yahoo.co.id',
                'phone' => !empty($__schoolSettingsMap['phone']) ? $__schoolSettingsMap['phone'] : '0271-593187',
                'logo_url' => !empty($__schoolSettingsMap['logo_url']) ? $__schoolSettingsMap['logo_url'] : '/images/logo-smk-mutuharjo.png',
            ];
        @endphp
        window.__SCHOOL_SETTINGS__ = {!! json_encode($__schoolSettingsPayload) !!};
        @php
            $__publicCatalogPayload = app(\App\Services\SubjectCatalogService::class)->buildPublicCatalog(auth()->user());
        @endphp
        window.__PUBLIC_CATALOG__ = {!! json_encode($__publicCatalogPayload) !!};
    </script>

@verbatim
    <script type="text/babel">
        const { useState, useEffect, useRef } = React;

        // AnimatedHeading & MotionCard Component Definition in Babel Scope
        function AnimatedHeading({ text = '', as: Comp = 'h2', className = '', delay = 0, ...props }) {
            const headingRef = useRef(null);

            useEffect(() => {
                if (!headingRef.current || !text) return;
                if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

                const words = headingRef.current.querySelectorAll('.word-inner');
                if (words.length === 0) return;

                if (typeof gsap !== 'undefined') {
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
                }
            }, [text, delay]);

            const words = text ? text.split(' ') : [];
            const isInline = Comp === 'span';
            const defaultDisplay = isInline ? 'inline-block' : 'block';

            return (
                <Comp ref={headingRef} className={`${defaultDisplay} leading-tight select-text ${className}`} {...props}>
                    {words.map((w, i) => (
                        <span key={`${w}-${i}`} className="inline-block overflow-hidden align-top mr-[0.28em] pb-[0.08em]">
                            <span className="word-inner inline-block will-change-transform">{w}</span>
                        </span>
                    ))}
                </Comp>
            );
        }

        function MotionCard({ children, className = '', delay = 0, hoverable = true, onClick, ...props }) {
            const cardRef = useRef(null);

            useEffect(() => {
                if (!cardRef.current) return;
                if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

                if (typeof gsap !== 'undefined') {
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
                }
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

        // RAW INLINE SVG COMPONENTS
        const Icons = {
            GraduationCap: ({ className = "w-5 h-5" }) => (
                <svg className={className} fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M12 14l9-5-9-5-9 5 9 5z" />
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                </svg>
            ),
            Search: ({ className = "w-4 h-4" }) => (
                <svg className={className} fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            ),
            Book: ({ className = "w-5 h-5 text-blue-600" }) => (
                <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                    <path strokeLinecap="round" strokeLinejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            ),
            ArrowRight: ({ className = "w-4 h-4 ml-1 inline" }) => (
                <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                    <path strokeLinecap="round" strokeLinejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            ),
            ChevronDown: ({ className = "w-4 h-4" }) => (
                <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                    <path strokeLinecap="round" strokeLinejoin="round" d="M19 9l-7 7-7-7" />
                </svg>
            ),
            Building: ({ className = "w-5 h-5 text-blue-600" }) => (
                <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                    <path strokeLinecap="round" strokeLinejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
            ),
            Compass: ({ className = "w-5 h-5 text-blue-600" }) => (
                <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                    <path strokeLinecap="round" strokeLinejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                </svg>
            ),
            Target: ({ className = "w-5 h-5 text-blue-600" }) => (
                <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                    <circle cx="12" cy="12" r="9" strokeLinecap="round" strokeLinejoin="round" />
                    <circle cx="12" cy="12" r="5" strokeLinecap="round" strokeLinejoin="round" />
                    <circle cx="12" cy="12" r="1" fill="currentColor" />
                </svg>
            ),
            Briefcase: ({ className = "w-5 h-5 text-blue-600" }) => (
                <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                    <path strokeLinecap="round" strokeLinejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
            ),
            PhoneCall: ({ className = "w-5 h-5 text-blue-600" }) => (
                <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                    <path strokeLinecap="round" strokeLinejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                </svg>
            )
        };

        function HomePage() {
            // State for page view: 'beranda' | 'mapel' | 'profil' | 'berita' | 'panduan'
            // Auth state from server
            const authUser = window.__AUTH_USER__ || { isLoggedIn: false };
            const appRoutes = window.__ROUTES__ || { login: '/login', logout: '/logout', home: '/', profile: '/profil' };
            const schoolSettings = window.__SCHOOL_SETTINGS__ || {
                school_name: 'SMK Muhammadiyah 1 Sukoharjo',
                address: 'Jl. Anggrek No.2, Denokan, Jetis, Kec. Sukoharjo, Kabupaten Sukoharjo, Jawa Tengah 57511',
                email: 'smkmuh_skh@yahoo.co.id',
                phone: '0271-593187',
            };
            const schoolPhoneHref = 'tel:' + String(schoolSettings.phone || '0271-593187').replace(/[^0-9+]/g, '');
            const isFemaleAvatar = authUser.avatarGender === 'cewe';
            const isFemaleTeacherAvatar = Boolean(authUser.isTeacher && isFemaleAvatar);
            const isMaleTeacherAvatar = Boolean(authUser.isTeacher && !isFemaleAvatar);
            const avatarStorageKey = authUser.avatarStorageKey || 'smk_mutuharjo_avatar_v2';
            const getSavedAvatar = () => {
                const defaults = isFemaleTeacherAvatar
                    ? { base: 'guru-cewe', hair: 'hijab-khaki', expr: 'senyum', glasses: 'none' }
                    : isFemaleAvatar
                    ? { base: 'cewe', hair: 'hijab-1', expr: 'senyum', glasses: 'none' }
                    : isMaleTeacherAvatar
                    ? { base: 'guru-cowo', hair: 'belah-samping', expr: 'senyum', glasses: 'none' }
                    : { base: 'cowo', hair: 'belah-samping', expr: 'senyum', glasses: 'none' };
                try {
                    const saved = JSON.parse(localStorage.getItem(avatarStorageKey) || 'null');
                    if (saved && typeof saved === 'object') return { ...defaults, ...saved, base: isFemaleTeacherAvatar ? 'guru-cewe' : isFemaleAvatar ? 'cewe' : isMaleTeacherAvatar ? 'guru-cowo' : 'cowo' };
                } catch (e) {}
                return defaults;
            };
            const [userAvatar, setUserAvatar] = useState(getSavedAvatar);
            useEffect(() => {
                const syncAvatar = () => setUserAvatar(getSavedAvatar());
                window.addEventListener('storage', syncAvatar);
                window.addEventListener('focus', syncAvatar);
                return () => {
                    window.removeEventListener('storage', syncAvatar);
                    window.removeEventListener('focus', syncAvatar);
                };
            }, []);
            const avatarHairMap = isFemaleAvatar ? {
                'hijab-1': '/assets/avatars/cewe/hijab/Figur dasar bersyal dengan bendera-4.png',
                'hijab-2': '/assets/avatars/cewe/hijab/Figur Crisscross terisolasi dengan bendera dan saku-2.png',
                'hijab-3': '/assets/avatars/cewe/hijab/Figur Turki bersyal dengan bendera-1.png',
                'hijab-4': '/assets/avatars/cewe/hijab/Figur Loose bersyal dengan saku tersembunyi-3.png'
            } : isMaleTeacherAvatar ? {
                'belah-samping': '/assets/avatars/guru-cowo/rambut/Rambut belah samping klasik hitam-1.png',
                'crew-cut': '/assets/avatars/guru-cowo/rambut/Rambut crew cut hitam bertekstur-2.png',
                'quiff': '/assets/avatars/guru-cowo/rambut/Rambut quiff pendek cokelat gelap-3.png',
                'bergelombang': '/assets/avatars/guru-cowo/rambut/Rambut bergelombang sapuan samping beruban-4.png'
            } : {
                'belah-samping': '/assets/avatars/cowo/rambut/rambut-belah-samping.png',
                'belah-tengah': '/assets/avatars/cowo/rambut/rambut-belah-tengah.png',
                'keriting': '/assets/avatars/cowo/rambut/rambut-keriting.png',
                'poni-pendek': '/assets/avatars/cowo/rambut/rambut-poni-pendek.png'
            };
            const avatarExprMap = isFemaleTeacherAvatar ? {
                'senyum': '/assets/avatars/guru-cewe/asset wajah guru cewe/ekspresi-ibu-muda-senyum.png',
                'tertawa': '/assets/avatars/guru-cewe/asset wajah guru cewe/ekspresi-ibu-muda-tertawa.png'
            } : isFemaleAvatar ? {
                'senyum': '/assets/avatars/cewe/ekspresi/ekspresi-siswi-senyum.png',
                'tertawa': '/assets/avatars/cewe/ekspresi/ekspresi-siswi-tertawa.png',
                'kaget': '/assets/avatars/cewe/ekspresi/ekspresi-siswi-kaget.png',
                'khawatir': '/assets/avatars/cewe/ekspresi/ekspresi-siswi-khawatir.png'
            } : isMaleTeacherAvatar ? {
                'senyum': '/assets/avatars/guru-cowo/ekspresi/ekspresi-guru-senyum.png',
                'tertawa': '/assets/avatars/guru-cowo/ekspresi/ekspresi-guru-tertawa.png',
                'kaget': '/assets/avatars/guru-cowo/ekspresi/ekspresi-guru-kaget.png',
                'serius': '/assets/avatars/guru-cowo/ekspresi/ekspresi-guru-serius.png'
            } : {
                'senyum': '/assets/avatars/cowo/ekspresi/ekspresi-senyum.png',
                'tertawa': '/assets/avatars/cowo/ekspresi/ekspresi-tertawa.png',
                'kaget': '/assets/avatars/cowo/ekspresi/ekspresi-kaget.png',
                'khawatir': '/assets/avatars/cowo/ekspresi/ekspresi-khawatir.png'
            };
            const avatarGlassesMap = isFemaleAvatar ? {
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
            const teacherHairStyleMap = {
                'belah-samping': { width: '52%', left: '24.15%', top: '-5.4%' },
                'crew-cut': { width: '46.8%', left: '26.6%', top: '-1.8%' },
                'quiff': { width: '62%', left: '19.05%', top: '-2.2%' },
                'bergelombang': { width: '55.5%', left: '22.3%', top: '-0.6%' }
            };
            const teacherExprStyleMap = {
                'senyum': { width: '28%', left: '35.45%', top: '15%' },
                'tertawa': { width: '28%', left: '36.72%', top: '15%' },
                'kaget': { width: '28%', left: '36.72%', top: '16.8%' },
                'serius': { width: '28%', left: '35.45%', top: '16.2%' }
            };
            const renderUserAvatarLayers = () => {
                if (isFemaleTeacherAvatar) {
                    return (
                        <div className="relative w-full h-full pointer-events-none select-none" style={{ transform: 'scale(2.45)', transformOrigin: '50% 3%' }}>
                            <img src="/assets/avatars/guru-cewe/Avatar guru Indonesia tanpa hijab.png" alt="Avatar" className="absolute inset-0 z-10 w-full h-full object-contain" />
                            <img src={avatarExprMap[userAvatar.expr] || avatarExprMap.senyum} alt="" className="absolute z-20 object-contain" style={{ width: '17%', left: '41.5%', top: '7.1%', maxWidth: 'none', height: 'auto' }} />
                            <img src="/assets/avatars/guru-cewe/asset jilbab guru/Hijab Khaki Chibi dengan Lipatan Lembut.png" alt="" className="absolute z-30 object-fill" style={{ width: '41.5%', left: '29.2%', top: '-1.5%', maxWidth: 'none', height: '53.5%' }} />
                        </div>
                    );
                }
                return (
                    <div className="relative w-full h-full pointer-events-none select-none" style={(isFemaleAvatar || isMaleTeacherAvatar) ? { transform: 'scale(1.95)', transformOrigin: '50% 0%' } : { transform: 'scale(1.68)', transformOrigin: '50% 2%' }}>
                        {!isFemaleAvatar && (
                            <img src={isMaleTeacherAvatar ? '/assets/avatars/guru-cowo/base.png' : '/assets/avatars/cowo/base.png'} alt="Avatar" className={isMaleTeacherAvatar ? 'absolute z-10 object-contain' : 'relative z-10 w-full h-full object-contain'} style={isMaleTeacherAvatar ? { width: '68%', left: '16.35%', top: '3%', maxWidth: 'none', height: 'auto' } : undefined} />
                        )}
                        <img src={avatarExprMap[userAvatar.expr] || avatarExprMap.senyum} alt="" className={isFemaleAvatar ? 'absolute z-30 object-contain' : 'absolute z-20 object-contain'} style={isFemaleAvatar ? { width: '26.5%', left: '36.8%', top: '14.2%' } : isMaleTeacherAvatar ? (teacherExprStyleMap[userAvatar.expr] || teacherExprStyleMap.senyum) : { width: '28%', left: '35.5%', top: '14%' }} />
                        <img src={avatarHairMap[userAvatar.hair] || (isFemaleAvatar ? avatarHairMap['hijab-1'] : avatarHairMap['belah-samping'])} alt="" className={isFemaleAvatar ? 'absolute z-20 object-contain' : 'absolute z-30 object-contain'} style={isFemaleAvatar ? { width: '68%', left: '16.35%', top: '1%', maxWidth: 'none', height: 'auto' } : isMaleTeacherAvatar ? (teacherHairStyleMap[userAvatar.hair] || teacherHairStyleMap['belah-samping']) : { width: '52%', left: userAvatar.hair === 'keriting' ? '25.5%' : '24%', top: '-12.5%' }} />
                        {userAvatar.glasses && userAvatar.glasses !== 'none' && avatarGlassesMap[userAvatar.glasses] && (
                            <img src={avatarGlassesMap[userAvatar.glasses]} alt="" className="absolute z-40 object-contain" style={isFemaleAvatar ? { width: '30.5%', left: '34.85%', top: '10.6%' } : isMaleTeacherAvatar ? { width: '31%', left: '34.5%', top: '12.2%' } : { width: '35%', left: '31.2%', top: '10.2%' }} />
                        )}
                    </div>
                );
            };
            const getInitialView = () => {
                const p = window.location.pathname;
                if (p.includes('mata-pelajaran')) return 'mapel';
                if (p.includes('profil-sekolah')) return 'profil';
                if (p.includes('berita')) return 'berita';
                if (p.includes('panduan')) return 'panduan';
                const searchParams = new URLSearchParams(window.location.search);
                const page = searchParams.get('page');
                if (['beranda', 'mapel', 'profil', 'berita', 'panduan'].includes(page)) return page;
                return 'beranda';
            };

            const [activeNav, setActiveNav] = useState(getInitialView());
            const [mobileMenuOpen, setMobileMenuOpen] = useState(false);
            const [userDropdownOpen, setUserDropdownOpen] = useState(false);
            const [notifOpen, setNotifOpen] = useState(false);
            const [notifState, setNotifState] = useState({ unread_count: 0, items: [] });

            // Subscribe to global Admin Sekolah notifications
            useEffect(() => {
                if (!authUser.isLoggedIn) return;
                let unsub = null;
                if (window.SmkNotifications && typeof window.SmkNotifications.subscribe === 'function') {
                    unsub = window.SmkNotifications.subscribe(setNotifState);
                } else {
                    fetch('/pengumuman/feed', { headers: { Accept: 'application/json' } })
                        .then((r) => (r.ok ? r.json() : null))
                        .then((json) => {
                            if (json && json.success) {
                                setNotifState({
                                    unread_count: Number(json.unread_count || 0),
                                    items: Array.isArray(json.items) ? json.items : []
                                });
                            }
                        })
                        .catch(() => {});
                }
                return () => { if (typeof unsub === 'function') unsub(); };
            }, []);

            // Close user & notification dropdowns on outside click
            useEffect(() => {
                const handleClickOutside = (e) => {
                    if (!e.target.closest('#userMenuContainer')) {
                        setUserDropdownOpen(false);
                    }
                    if (!e.target.closest('#homeNotifContainer')) {
                        setNotifOpen(false);
                    }
                };
                window.addEventListener('click', handleClickOutside);
                return () => window.removeEventListener('click', handleClickOutside);
            }, []);

            // Data for Mapel (dinamis dari database + akses berjenjang + pagination)
            const [mapelFilter, setMapelFilter] = useState('Semua');
            const [mapelSearch, setMapelSearch] = useState('');
            const [mapelPage, setMapelPage] = useState(1);
            const COURSES_PER_PAGE = 9;
            const [catalogData, setCatalogData] = useState(() => window.__PUBLIC_CATALOG__ || { courses: [], categories: ['Semua', 'Umum'], student: null });

            useEffect(() => {
                if (activeNav !== 'mapel') return;
                fetch('/api/public/mata-pelajaran', { headers: { Accept: 'application/json' } })
                    .then((r) => (r.ok ? r.json() : null))
                    .then((json) => {
                        if (json && Array.isArray(json.courses)) {
                            setCatalogData(json);
                        }
                    })
                    .catch(() => {});
            }, [activeNav]);

            useEffect(() => {
                setMapelPage(1);
            }, [mapelFilter, mapelSearch]);

            const courses = Array.isArray(catalogData.courses) ? catalogData.courses : [];
            const catalogCategories = Array.isArray(catalogData.categories) && catalogData.categories.length > 0
                ? catalogData.categories
                : ['Semua', 'Umum'];
            const filteredCourses = courses.filter(c => {
                const matchCat = mapelFilter === 'Semua'
                    || String(c.category || '').toUpperCase() === String(mapelFilter).toUpperCase()
                    || String(c.major_code || '').toUpperCase() === String(mapelFilter).toUpperCase();
                const q = mapelSearch.toLowerCase();
                const matchSearch = String(c.title || '').toLowerCase().includes(q)
                    || String(c.teacher || '').toLowerCase().includes(q)
                    || String(c.category_label || '').toLowerCase().includes(q);
                return matchCat && matchSearch;
            });
            const totalMapelPages = Math.max(1, Math.ceil(filteredCourses.length / COURSES_PER_PAGE));
            const safeMapelPage = Math.min(mapelPage, totalMapelPages);
            const mapelStartIdx = (safeMapelPage - 1) * COURSES_PER_PAGE;
            const paginatedCourses = filteredCourses.slice(mapelStartIdx, mapelStartIdx + COURSES_PER_PAGE);
            const handleMapelPageChange = (nextPage) => {
                const clamped = Math.max(1, Math.min(totalMapelPages, nextPage));
                setMapelPage(clamped);
                window.scrollTo({ top: 0, behavior: 'smooth' });
            };

            // Data for Berita
            const [beritaFilter, setBeritaFilter] = useState('Semua');
            const newsArticles = [
                { id: 1, tag: 'Berita', date: '[TANGGAL]', title: '[JUDUL BERITA 1]', summary: '[RINGKASAN SINGKAT]' },
                { id: 2, tag: 'Kegiatan', date: '[TANGGAL]', title: '[JUDUL BERITA 2]', summary: '[RINGKASAN SINGKAT]' },
                { id: 3, tag: 'Prestasi', date: '[TANGGAL]', title: '[JUDUL BERITA 3]', summary: '[RINGKASAN SINGKAT]' },
                { id: 4, tag: 'Pengumuman', date: '[TANGGAL]', title: '[JUDUL BERITA 4]', summary: '[RINGKASAN SINGKAT]' },
                { id: 5, tag: 'Kegiatan', date: '[TANGGAL]', title: '[JUDUL BERITA 5]', summary: '[RINGKASAN SINGKAT]' },
                { id: 6, tag: 'Berita', date: '[TANGGAL]', title: '[JUDUL BERITA 6]', summary: '[RINGKASAN SINGKAT]' }
            ];
            const filteredNews = newsArticles.filter(item => {
                if (beritaFilter === 'Semua') return true;
                return item.tag.toLowerCase() === beritaFilter.toLowerCase();
            });

            // FAQ Accordion
            const [openFaq, setOpenFaq] = useState(null);

            const handleNav = (target) => {
                setActiveNav(target);
                setMobileMenuOpen(false);
                window.scrollTo({ top: 0, behavior: 'smooth' });
            };

            return (
                <div className="relative z-10 flex flex-col min-h-screen overflow-x-hidden pt-[60px] sm:pt-[74px] pb-24 lg:pb-0">
                    
                    {/* ================= 1. HEADER (TETAP SAAT SCROLL) ================= */}
                    <header className="fixed top-0 inset-x-0 w-full bg-white/90 backdrop-blur-md z-50 px-3.5 sm:px-6 lg:px-8 py-2.5 sm:py-4 border-b border-slate-100 shadow-2xs flex items-center justify-between gap-2 sm:gap-3">
                        
                        {/* Left: Logo */}
                        <div className="flex items-center gap-1.5 sm:gap-2 shrink-0 z-10">
                            <button onClick={() => handleNav('beranda')} className="flex items-center gap-1.5 sm:gap-2 group cursor-pointer text-left">
                                <img
                                    src="/images/logo-smk-mutuharjo.png"
                                    alt="Logo SMK Muhammadiyah 1 Sukoharjo"
                                    className="w-8 h-8 sm:w-10 sm:h-10 object-contain group-hover:scale-105 transition-transform duration-200 shrink-0"
                                />
                                <div className="flex flex-col">
                                    <span className="text-sm sm:text-lg font-bold text-slate-900 leading-tight whitespace-nowrap">SMK Mutuharjo</span>
                                    <span className="text-[8.5px] sm:text-[10px] font-medium text-slate-400 tracking-wider uppercase whitespace-nowrap">Learning System</span>
                                </div>
                            </button>
                        </div>

                        {/* Center: Menu Links (Desktop lg+) */}
                        <div className="hidden lg:flex lg:absolute lg:left-1/2 lg:-translate-x-1/2 items-center gap-6 xl:gap-8 z-10">
                            <button
                                type="button"
                                onClick={() => handleNav('beranda')}
                                className={`text-sm whitespace-nowrap transition-colors cursor-pointer ${
                                    activeNav === 'beranda' ? 'font-bold text-blue-600' : 'font-medium text-slate-600 hover:text-blue-600'
                                }`}
                            >
                                Beranda
                            </button>
                            <button
                                type="button"
                                onClick={() => handleNav('mapel')}
                                className={`text-sm whitespace-nowrap transition-colors cursor-pointer ${
                                    activeNav === 'mapel' ? 'font-bold text-blue-600' : 'font-medium text-slate-600 hover:text-blue-600'
                                }`}
                            >
                                Mata Pelajaran
                            </button>
                            <button
                                type="button"
                                onClick={() => handleNav('profil')}
                                className={`text-sm whitespace-nowrap transition-colors cursor-pointer ${
                                    activeNav === 'profil' ? 'font-bold text-blue-600' : 'font-medium text-slate-600 hover:text-blue-600'
                                }`}
                            >
                                Profil Sekolah
                            </button>
                            <button
                                type="button"
                                onClick={() => handleNav('berita')}
                                className={`text-sm whitespace-nowrap transition-colors cursor-pointer ${
                                    activeNav === 'berita' ? 'font-bold text-blue-600' : 'font-medium text-slate-600 hover:text-blue-600'
                                }`}
                            >
                                Berita & Kegiatan
                            </button>
                        </div>

                        {/* Right: Notification Bell & Login/Profile Button */}
                        <div className="flex items-center gap-2 sm:gap-3 lg:gap-4 relative z-10 shrink-0">
                            <div id="homeNotifContainer" className="relative flex items-center">
                                <button
                                    type="button"
                                    onClick={() => setNotifOpen(!notifOpen)}
                                    className={`w-9 h-9 rounded-full flex items-center justify-center transition-colors focus:outline-none shrink-0 cursor-pointer relative border ${
                                        notifOpen ? 'text-blue-600 bg-blue-50 border-blue-200' : 'text-slate-600 bg-slate-50 border-slate-200/80 hover:text-blue-600 hover:bg-blue-50 hover:border-blue-200'
                                    }`}
                                    title="Notifikasi Admin Sekolah"
                                    aria-label="Notifikasi Admin Sekolah"
                                >
                                    <svg className="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth="2">
                                        <path strokeLinecap="round" strokeLinejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                    </svg>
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
                                                <span className="text-xs font-extrabold text-slate-900">Notifikasi Sekolah</span>
                                                {notifState.unread_count > 0 && (
                                                    <span className="px-1.5 py-0.5 rounded-full bg-rose-100 text-rose-700 text-[10px] font-bold">
                                                        {notifState.unread_count} baru
                                                    </span>
                                                )}
                                            </div>
                                            {notifState.unread_count > 0 && window.SmkNotifications && (
                                                <button
                                                    type="button"
                                                    onClick={() => window.SmkNotifications.markAllRead()}
                                                    className="text-[11px] font-bold text-blue-600 hover:text-blue-700 cursor-pointer"
                                                >
                                                    Tandai dibaca
                                                </button>
                                            )}
                                        </div>
                                        <div className="max-h-[360px] overflow-y-auto p-2.5 space-y-2">
                                            {!authUser.isLoggedIn ? (
                                                <div className="py-8 px-4 text-center space-y-2.5">
                                                    <p className="text-xs text-slate-500">Masuk ke akun Anda untuk menerima notifikasi langsung dari Admin Sekolah.</p>
                                                    <a href={appRoutes.login} className="inline-block px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold">
                                                        Masuk Sekarang
                                                    </a>
                                                </div>
                                            ) : notifState.items.length === 0 ? (
                                                <div className="py-10 text-center text-xs text-slate-400">
                                                    Belum ada notifikasi dari Admin Sekolah.
                                                </div>
                                            ) : notifState.items.map((it) => {
                                                const catCls = `smk-notif-${it.category || 'akademik'}`;
                                                const catColor = it.category === 'kegiatan_sekolah' ? '#22C55E' : it.category === 'administrasi' ? '#F59E0B' : it.category === 'penting' ? '#EF4444' : '#0EA5E9';
                                                return (
                                                    <button
                                                        key={it.id}
                                                        type="button"
                                                        onClick={() => window.SmkNotifications && window.SmkNotifications.markRead(it.id)}
                                                        className={`w-full text-left rounded-xl p-3 border transition cursor-pointer ${catCls} ${it.is_read ? 'border-slate-100 opacity-75' : 'border-blue-200/80 shadow-2xs'}`}
                                                    >
                                                        <div className="flex items-center justify-between gap-2 mb-1">
                                                            <span className="text-[10px] font-extrabold uppercase tracking-wider" style={ { color: catColor } }>
                                                                {it.category_label || 'Pengumuman'}
                                                            </span>
                                                            <span className="text-[10px] text-slate-400">{it.time_ago || ''}</span>
                                                        </div>
                                                        <p className="text-xs font-bold text-slate-900 leading-snug">{it.title}</p>
                                                        {it.body && (
                                                            <p className="text-[11px] text-slate-600 mt-1 line-clamp-2 leading-relaxed">{it.body}</p>
                                                        )}
                                                    </button>
                                                );
                                            })}
                                        </div>
                                    </div>
                                )}
                            </div>

                            {authUser.isLoggedIn ? (
                                <div id="userMenuContainer" className="flex items-center gap-2 sm:gap-3">
                                    {authUser.isTeacher && (
                                        <a
                                            href={authUser.dashboardUrl}
                                            className="hidden sm:inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs px-4 py-2 rounded-full shadow-sm shadow-blue-500/20 transition-all hover:shadow hover:-translate-y-0.5 cursor-pointer"
                                        >
                                            <svg className="w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                                            </svg>
                                            <span>Dashboard Guru</span>
                                        </a>
                                    )}
                                    <div className="relative flex items-center">
                                    <button
                                        type="button"
                                        onClick={() => setUserDropdownOpen(!userDropdownOpen)}
                                        title={authUser.name || 'Profil'}
                                        aria-label="Menu Profil"
                                        className="flex items-center justify-center rounded-full p-0 hover:ring-2 hover:ring-blue-200 transition-all cursor-pointer select-none shrink-0"
                                    >
                                        <div className="w-8 h-8 sm:w-9 sm:h-9 rounded-full overflow-hidden bg-[#cbe5fd] shadow-sm ring-2 ring-white relative">
                                            {renderUserAvatarLayers()}
                                        </div>
                                    </button>

                                    {/* Dropdown Menu */}
                                    {userDropdownOpen && (
                                        <div className="absolute right-0 top-full mt-2 w-56 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-50 animate-in fade-in slide-in-from-top-2 duration-150">
                                            <div className="px-4 py-2.5 border-b border-slate-100 mb-1 flex items-center gap-2.5">
                                                <div className="w-9 h-9 rounded-full overflow-hidden bg-[#cbe5fd] ring-1 ring-slate-200 shrink-0">
                                                    {renderUserAvatarLayers()}
                                                </div>
                                                <div className="min-w-0">
                                                    <p className="text-xs font-bold text-slate-900 truncate">{authUser.name}</p>
                                                    <p className="text-[10px] text-slate-400 truncate font-mono">@{authUser.username || 'user'}</p>
                                                </div>
                                            </div>

                                        {/* Pilihan 1: Profil */}
                                        <a
                                            href={appRoutes.profile}
                                            className="flex items-center gap-3 px-4 py-2.5 text-xs font-semibold text-slate-700 hover:text-blue-600 hover:bg-blue-50/70 transition-colors"
                                        >
                                            <svg className="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                            </svg>
                                            <span>Profil Saya</span>
                                        </a>

                                        {/* Pilihan 2: Dashboard Saya (Menuju Ruang Belajar Sesuai Role) */}
                                        <a
                                            href={authUser.dashboardUrl}
                                            className="flex items-center gap-3 px-4 py-2.5 text-xs font-semibold text-slate-700 hover:text-blue-600 hover:bg-blue-50/70 transition-colors"
                                        >
                                            <svg className="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                                            </svg>
                                            <div className="flex items-center gap-1.5">
                                                <span>{authUser.dashboardLabel || "Dashboard Saya"}</span>
                                                <span className="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            </div>
                                        </a>

                                        <div className="my-1 border-t border-slate-100"></div>

                                        {/* Pilihan 3: Logout / Keluar */}
                                        <form method="POST" action={appRoutes.logout}>
                                            <input type="hidden" name="_token" value={document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''} />
                                            <button
                                                type="submit"
                                                className="w-full text-left flex items-center gap-3 px-4 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50 transition-colors cursor-pointer"
                                            >
                                                <svg className="w-4 h-4 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                                </svg>
                                                <span>Keluar</span>
                                            </button>
                                        </form>
                                    </div>
                                )}
                                </div>
                            </div>
                        ) : (
                            <a
                                href={appRoutes.login}
                                className="bg-blue-600 hover:bg-blue-700 text-white font-medium text-xs px-5 py-2.5 rounded-full shadow-sm shadow-blue-500/20 transition-all hover:shadow hover:-translate-y-0.5 whitespace-nowrap"
                            >
                                Login
                            </a>
                        )}

                        </div>

                    </header>

                    {/* Mobile & Tablet Floating Curved-Notch Bottom Nav Bar (< lg) */}
                    {(() => {
                        const mobileNavItems = [
                            {
                                id: 'beranda',
                                label: 'Beranda',
                                title: 'Beranda',
                                icon: (cls) => (
                                    <svg className={cls} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth="2">
                                        <path strokeLinecap="round" strokeLinejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                    </svg>
                                ),
                            },
                            {
                                id: 'mapel',
                                label: 'Mapel',
                                title: 'Mata Pelajaran',
                                icon: (cls) => (
                                    <svg className={cls} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth="2">
                                        <path strokeLinecap="round" strokeLinejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                ),
                            },
                            {
                                id: 'profil',
                                label: 'Profil',
                                title: 'Profil Sekolah',
                                icon: (cls) => (
                                    <svg className={cls} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth="2">
                                        <path strokeLinecap="round" strokeLinejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                ),
                            },
                            {
                                id: 'berita',
                                label: 'Berita',
                                title: 'Berita & Kegiatan',
                                icon: (cls) => (
                                    <svg className={cls} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth="2">
                                        <path strokeLinecap="round" strokeLinejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                                    </svg>
                                ),
                            },
                        ];
                        const activeIdx = Math.max(0, mobileNavItems.findIndex((item) => item.id === activeNav));
                        return (
                            <nav aria-label="Navigasi Utama Mobile" className="fixed bottom-3 inset-x-3 sm:inset-x-6 z-50 lg:hidden select-none">
                                <div className="relative h-16 max-w-md mx-auto">
                                    {/* Subtle Upward Crest Above Active Item */}
                                    <div
                                        className="absolute -top-2.5 z-10 w-[84px] h-3 pointer-events-none transition-all duration-300 ease-out"
                                        style={ { left: `calc(${(activeIdx + 0.5) * 25}% - 42px)` } }
                                    >
                                        <svg className="w-full h-full drop-shadow-[0_-3px_6px_rgba(15,23,42,0.06)]" viewBox="0 0 84 12" preserveAspectRatio="none" aria-hidden="true">
                                            <path d="M0,12 C20,12 26,0 42,0 C58,0 64,12 84,12 Z" fill="#ffffff" />
                                        </svg>
                                    </div>

                                    {/* Detached Floating Pill Backdrop */}
                                    <div className="relative z-20 grid grid-cols-4 h-16 rounded-full bg-white border border-slate-100 shadow-[0_10px_28px_rgba(15,23,42,0.14)] px-2">
                                        {mobileNavItems.map((item) => {
                                            const isActive = item.id === activeNav;
                                            return (
                                                <button
                                                    key={item.id}
                                                    type="button"
                                                    onClick={() => handleNav(item.id)}
                                                    title={item.title}
                                                    aria-label={item.title}
                                                    aria-current={isActive ? 'page' : undefined}
                                                    className="flex flex-col items-center justify-center gap-0.5 cursor-pointer focus:outline-none"
                                                >
                                                    {isActive ? (
                                                        <>
                                                            <span className="w-9 h-9 -mt-2 rounded-full bg-blue-600 text-white shadow-md shadow-blue-600/30 flex items-center justify-center transition-all duration-300">
                                                                {item.icon('w-4 h-4')}
                                                            </span>
                                                            <span className="text-[10px] font-bold text-blue-600 tracking-tight leading-none">
                                                                {item.label}
                                                            </span>
                                                        </>
                                                    ) : (
                                                        <>
                                                            <span className="w-9 h-7 flex items-center justify-center text-slate-400 hover:text-slate-600 transition-colors">
                                                                {item.icon('w-5 h-5')}
                                                            </span>
                                                            <span className="text-[10px] font-medium text-slate-400 tracking-tight leading-none">
                                                                {item.label}
                                                            </span>
                                                        </>
                                                    )}
                                                </button>
                                            );
                                        })}
                                    </div>
                                </div>
                            </nav>
                        );
                    })()}

                    {/* ================= 2. DYNAMIC BODY (CUKUP BODY SAJA YANG BERUBAH) ================= */}
                    <main className="flex-1">

                        {/* ================= VIEW A: BERANDA ORIGINAL ================= */}
                        {activeNav === 'beranda' && (
                            <div>
                                {/* Hero Section */}
                                <section class="w-full">
                                    <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 sm:pt-10 pb-12 sm:pb-16 grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-16 lg:gap-24 xl:gap-28 items-center">
                                        
                                        <div class="text-left flex flex-col items-start">
                                            <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-blue-50 border border-blue-200 mb-6">
                                                <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                                                <span class="text-xs font-bold text-blue-700 tracking-wider uppercase font-mono">
                                                    SISTEM PEMBELAJARAN DIGITAL
                                                </span>
                                            </div>

                                            <h1 class="text-2xl sm:text-3xl md:text-4xl xl:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight">
                                                <AnimatedHeading text="Selamat Datang di" as="span" /> <br />
                                                <span class="text-blue-600">
                                                    <AnimatedHeading text="E-Learning SMK Muhammadiyah 1 Sukoharjo" as="span" delay={0.15} />
                                                </span>
                                            </h1>

                                            <p class="text-base text-slate-600 mt-4 leading-relaxed max-w-xl">
                                                Sistem pembelajaran digital terintegrasi untuk mendukung kegiatan belajar mengajar interaktif, modern, dan mempersiapkan generasi unggul siap kerja.
                                            </p>

                                            {/* CTA Buttons: Mulai Belajar & Panduan E-Learning */}
                                            <div class="mt-6 flex flex-wrap sm:flex-nowrap items-center gap-3 lg:gap-4">
                                                <a href={authUser.isLoggedIn ? authUser.dashboardUrl : appRoutes.login} 
                                                   class="whitespace-nowrap bg-blue-600 hover:bg-blue-700 text-white font-bold px-5 lg:px-8 py-3 text-sm lg:text-base rounded-full inline-block shadow-lg shadow-blue-500/30 transition-all duration-300 hover:-translate-y-1 hover:scale-105 hover:shadow-xl hover:shadow-blue-500/40 active:scale-95">
                                                    {authUser.isLoggedIn ? "Masuk Ruang Belajar" : "Mulai Belajar"}
                                                </a>
                                                <button
                                                    type="button"
                                                    onClick={() => handleNav('panduan')}
                                                    class="whitespace-nowrap bg-white hover:bg-slate-50 text-slate-700 font-semibold px-5 lg:px-6 py-3 text-sm lg:text-base rounded-full inline-block border border-slate-200 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:scale-105 hover:shadow-md active:scale-95 cursor-pointer"
                                                >
                                                    Panduan E-Learning
                                                </button>
                                            </div>

                                            {/* Quick Stats (mobile & desktop; on tablet moved below building card) */}
                                            <div class="grid md:hidden lg:grid grid-cols-3 gap-3 sm:gap-6 pt-6 sm:pt-10 mt-8 sm:mt-10 border-t border-slate-200 w-full max-w-md">
                                                <div>
                                                    <div class="text-xl sm:text-2xl font-extrabold text-slate-900">100%</div>
                                                    <div class="text-[11px] sm:text-xs text-slate-500 font-medium">Digital Terpadu</div>
                                                </div>
                                                <div>
                                                    <div class="text-xl sm:text-2xl font-extrabold text-slate-900">24/7</div>
                                                    <div class="text-[11px] sm:text-xs text-slate-500 font-medium">Akses Belajar</div>
                                                </div>
                                                <div>
                                                    <div class="text-xl sm:text-2xl font-extrabold text-blue-600">Modern</div>
                                                    <div class="text-[11px] sm:text-xs text-slate-500 font-medium">Kurikulum Merdeka</div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="w-full flex flex-col items-center justify-center md:self-start md:mt-4 lg:self-center lg:mt-0">
                                            <div class="relative w-full group mt-16 md:mt-0">
                                                <div className="pointer-events-none select-none absolute left-0 top-8 md:top-6 lg:top-8 xl:top-12 z-0 w-24 md:w-20 lg:w-24 xl:w-32 owl-peek-wrapper">
                                                    <img
                                                        src="/images/owl-peeking-wave.png"
                                                        alt="Maskot Burung Hantu SMK Mutuharjo"
                                                        className="hidden md:block w-full h-auto drop-shadow-lg owl-peek-bob"
                                                    />
                                                    <img
                                                        src="/images/owl-mobile-wave.png"
                                                        alt="Maskot Burung Hantu SMK Mutuharjo"
                                                        className="block md:hidden w-full h-auto drop-shadow-lg owl-peek-bob-mobile"
                                                    />
                                                </div>
                                                <div class="relative z-10 w-full aspect-[4/3] md:aspect-[16/10] rounded-[2rem] shadow-2xl overflow-hidden border border-slate-100 bg-white">
                                                    <img src="/images/school-illustration.png" 
                                                         alt="Gedung SMK Muhammadiyah 1 Sukoharjo" 
                                                         class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105"
                                                         onError={(e) => { e.target.src = '/images/gedung-smk.png'; }} />

                                                <div class="absolute top-6 left-6 bg-white/90 backdrop-blur-md px-4 py-2 rounded-full shadow-sm border border-white flex items-center gap-2">
                                                    <span class="w-2 h-2 rounded-full bg-blue-500 animate-pulse"></span>
                                                    <span class="text-xs font-semibold text-slate-800 tracking-wide">Gedung Utama</span>
                                                </div>
                                                </div>
                                            </div>

                                            {/* Tablet-only: Quick Stats moved below Building Card */}
                                            <div className="hidden md:grid lg:hidden grid-cols-3 gap-6 pt-8 mt-8 border-t border-slate-200 w-full">
                                                <div>
                                                    <div className="text-2xl font-extrabold text-slate-900">100%</div>
                                                    <div className="text-xs text-slate-500 font-medium">Digital Terpadu</div>
                                                </div>
                                                <div>
                                                    <div className="text-2xl font-extrabold text-slate-900">24/7</div>
                                                    <div className="text-xs text-slate-500 font-medium">Akses Belajar</div>
                                                </div>
                                                <div>
                                                    <div className="text-2xl font-extrabold text-blue-600">Modern</div>
                                                    <div className="text-xs text-slate-500 font-medium">Kurikulum Merdeka</div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </section>

                                {/* Features Section */}
                                <section class="w-full py-12">
                                    <div class="max-w-7xl mx-auto">
                                        <div class="text-center max-w-2xl mx-auto mb-10 px-4 sm:px-6 lg:px-8 flex flex-col items-center">
                                            <span class="block text-xs font-bold text-blue-600 uppercase tracking-widest font-mono mb-2">Fitur Unggulan</span>
                                            <AnimatedHeading text="Layanan Digital Pembelajaran" as="h2" className="text-2xl sm:text-3xl font-extrabold text-slate-900 block w-full" />
                                            <p class="text-sm text-slate-500 mt-2">Didesain khusus untuk mempermudah akses pendidikan vokasi secara terpadu.</p>
                                        </div>

                                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 md:gap-6 lg:gap-8 px-4 sm:px-6 lg:px-8">
                                            <MotionCard delay={0} className="bg-white rounded-[2rem] p-6 lg:p-8 border border-slate-100 shadow-sm cursor-default transition-all duration-300 hover:-translate-y-2 hover:shadow-xl flex flex-col justify-between">
                                                <div>
                                                    <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center mb-5 lg:mb-6">
                                                        <Icons.Book className="w-6 h-6 text-blue-600" />
                                                    </div>
                                                    <h3 class="text-lg font-bold text-slate-900">Materi Pembelajaran</h3>
                                                    <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                                                        Akses berbagai materi pembelajaran sesuai mata pelajaran dan program keahlian secara praktis dan terstruktur.
                                                    </p>
                                                </div>
                                                <div className="mt-6 pt-4 border-t border-slate-100">
                                                    <button
                                                        type="button"
                                                        onClick={() => handleNav('mapel')}
                                                        className="inline-flex items-center justify-center gap-2 rounded-full px-5 py-2.5 text-sm font-semibold transition-all duration-300 cursor-pointer bg-blue-600 hover:bg-blue-700 text-white shadow-sm hover:-translate-y-1 hover:scale-105 hover:shadow-lg hover:shadow-blue-600/25 active:scale-95"
                                                    >
                                                        <span>Buka Materi</span>
                                                        <Icons.ArrowRight />
                                                    </button>
                                                </div>
                                            </MotionCard>

                                            <MotionCard delay={0.1} className="bg-white rounded-[2rem] p-6 lg:p-8 border border-slate-100 shadow-sm cursor-default transition-all duration-300 hover:-translate-y-2 hover:shadow-xl flex flex-col justify-between">
                                                <div>
                                                    <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center mb-5 lg:mb-6">
                                                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                                                        </svg>
                                                    </div>
                                                    <h3 class="text-lg font-bold text-slate-900">Berita & Informasi</h3>
                                                    <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                                                        Dapatkan update terbaru seputar pengumuman sekolah, agenda ujian, prestasi, serta agenda akademik lainnya.
                                                    </p>
                                                </div>
                                                <div className="mt-6 pt-4 border-t border-slate-100">
                                                    <button
                                                        type="button"
                                                        onClick={() => handleNav('berita')}
                                                        className="inline-flex items-center justify-center gap-2 rounded-full px-5 py-2.5 text-sm font-semibold transition-all duration-300 cursor-pointer bg-indigo-600 hover:bg-indigo-700 text-white shadow-sm hover:-translate-y-1 hover:scale-105 hover:shadow-lg hover:shadow-indigo-600/25 active:scale-95"
                                                    >
                                                        <span>Lihat Berita</span>
                                                        <Icons.ArrowRight />
                                                    </button>
                                                </div>
                                            </MotionCard>

                                            <MotionCard delay={0.2} className="md:col-span-2 lg:col-span-1 bg-white rounded-[2rem] p-6 lg:p-8 border border-slate-100 shadow-sm cursor-default transition-all duration-300 hover:-translate-y-2 hover:shadow-xl flex flex-col md:flex-row md:items-center lg:flex-col lg:items-stretch justify-between md:gap-8 lg:gap-0">
                                                <div>
                                                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-5 lg:mb-6">
                                                        <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                                        </svg>
                                                    </div>
                                                    <h3 class="text-lg font-bold text-slate-900">Profil Sekolah</h3>
                                                    <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                                                        Kenali lebih dekat SMK Muhammadiyah 1 Sukoharjo, visi, misi, fasilitas praktikum, dan 6 program keahlian unggulan.
                                                    </p>
                                                </div>
                                                <div className="mt-6 pt-4 border-t border-slate-100 md:mt-0 md:pt-0 md:border-t-0 md:shrink-0 lg:mt-6 lg:pt-4 lg:border-t">
                                                    <button
                                                        type="button"
                                                        onClick={() => handleNav('profil')}
                                                        className="inline-flex items-center justify-center gap-2 rounded-full px-5 py-2.5 text-sm font-semibold transition-all duration-300 cursor-pointer bg-emerald-600 hover:bg-emerald-700 text-white shadow-sm hover:-translate-y-1 hover:scale-105 hover:shadow-lg hover:shadow-emerald-600/25 active:scale-95"
                                                    >
                                                        <span>Pelajari Profil</span>
                                                        <Icons.ArrowRight />
                                                    </button>
                                                </div>
                                            </MotionCard>
                                        </div>
                                    </div>
                                </section>

                                {/* Program Keahlian Unggulan (Marquee Logos) - Persis Desain Asli, Hanya di Beranda */}
                                <section id="programs" className="w-full py-10 sm:py-14 lg:py-16 bg-white border-t border-slate-200 mt-8 sm:mt-12 overflow-hidden">
                                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-6 sm:mb-8 text-center flex flex-col items-center">
                                        <span className="block text-xs font-bold text-blue-600 uppercase tracking-widest font-mono mb-2">Kejuruan Unggulan</span>
                                        <AnimatedHeading text="Program Keahlian Unggulan" as="h2" className="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight block w-full" />
                                    </div>

                                    {/* Wrapper with Fade-Out Gradient Masks on Left & Right Edges */}
                                    <div className="overflow-hidden flex relative w-full py-4 sm:py-6 marquee-container [mask-image:linear-gradient(to_right,transparent,black_8%,black_92%,transparent)]">
                                        
                                        {/* Seamless Two-Group Infinite Marquee with Larger Logos */}
                                        <div className="marquee-group">
                                            <img src="/assets/logo-rpl.png" alt="Logo RPL" className="h-16 sm:h-20 md:h-24 lg:h-28 w-auto object-contain mix-blend-multiply contrast-105 brightness-105 bg-transparent border-0 shadow-none dark:mix-blend-normal dark:bg-white/95 dark:rounded-2xl dark:p-2 transition-transform duration-300 hover:scale-110 cursor-pointer" />
                                            <img src="/assets/logo-tei.png" alt="Logo TEI" className="h-16 sm:h-20 md:h-24 lg:h-28 w-auto object-contain mix-blend-multiply contrast-105 brightness-105 bg-transparent border-0 shadow-none dark:mix-blend-normal dark:bg-white/95 dark:rounded-2xl dark:p-2 transition-transform duration-300 hover:scale-110 cursor-pointer" />
                                            <img src="/assets/logo-tkj.png" alt="Logo TKJ" className="h-16 sm:h-20 md:h-24 lg:h-28 w-auto object-contain mix-blend-multiply contrast-105 brightness-105 bg-transparent border-0 shadow-none dark:mix-blend-normal dark:bg-white/95 dark:rounded-2xl dark:p-2 transition-transform duration-300 hover:scale-110 cursor-pointer" />
                                            <img src="/assets/logo-tkr.png" alt="Logo TKR Yamaha" className="h-16 sm:h-20 md:h-24 lg:h-28 w-auto object-contain mix-blend-multiply contrast-105 brightness-105 bg-transparent border-0 shadow-none dark:mix-blend-normal dark:bg-white/95 dark:rounded-2xl dark:p-2 transition-transform duration-300 hover:scale-110 cursor-pointer" />
                                            <img src="/assets/logo-to.png" alt="Logo Automotive Dept" className="h-16 sm:h-20 md:h-24 lg:h-28 w-auto object-contain mix-blend-multiply contrast-105 brightness-105 bg-transparent border-0 shadow-none dark:mix-blend-normal dark:bg-white/95 dark:rounded-2xl dark:p-2 transition-transform duration-300 hover:scale-110 cursor-pointer" />
                                            <img src="/assets/logo-tp.png" alt="Logo Pemesinan" className="h-16 sm:h-20 md:h-24 lg:h-28 w-auto object-contain mix-blend-multiply contrast-105 brightness-105 bg-transparent border-0 shadow-none dark:mix-blend-normal dark:bg-white/95 dark:rounded-2xl dark:p-2 transition-transform duration-300 hover:scale-110 cursor-pointer" />
                                        </div>

                                        <div className="marquee-group" aria-hidden="true">
                                            <img src="/assets/logo-rpl.png" alt="Logo RPL" className="h-16 sm:h-20 md:h-24 lg:h-28 w-auto object-contain mix-blend-multiply contrast-105 brightness-105 bg-transparent border-0 shadow-none dark:mix-blend-normal dark:bg-white/95 dark:rounded-2xl dark:p-2 transition-transform duration-300 hover:scale-110 cursor-pointer" />
                                            <img src="/assets/logo-tei.png" alt="Logo TEI" className="h-16 sm:h-20 md:h-24 lg:h-28 w-auto object-contain mix-blend-multiply contrast-105 brightness-105 bg-transparent border-0 shadow-none dark:mix-blend-normal dark:bg-white/95 dark:rounded-2xl dark:p-2 transition-transform duration-300 hover:scale-110 cursor-pointer" />
                                            <img src="/assets/logo-tkj.png" alt="Logo TKJ" className="h-16 sm:h-20 md:h-24 lg:h-28 w-auto object-contain mix-blend-multiply contrast-105 brightness-105 bg-transparent border-0 shadow-none dark:mix-blend-normal dark:bg-white/95 dark:rounded-2xl dark:p-2 transition-transform duration-300 hover:scale-110 cursor-pointer" />
                                            <img src="/assets/logo-tkr.png" alt="Logo TKR Yamaha" className="h-16 sm:h-20 md:h-24 lg:h-28 w-auto object-contain mix-blend-multiply contrast-105 brightness-105 bg-transparent border-0 shadow-none dark:mix-blend-normal dark:bg-white/95 dark:rounded-2xl dark:p-2 transition-transform duration-300 hover:scale-110 cursor-pointer" />
                                            <img src="/assets/logo-to.png" alt="Logo Automotive Dept" className="h-16 sm:h-20 md:h-24 lg:h-28 w-auto object-contain mix-blend-multiply contrast-105 brightness-105 bg-transparent border-0 shadow-none dark:mix-blend-normal dark:bg-white/95 dark:rounded-2xl dark:p-2 transition-transform duration-300 hover:scale-110 cursor-pointer" />
                                            <img src="/assets/logo-tp.png" alt="Logo Pemesinan" className="h-16 sm:h-20 md:h-24 lg:h-28 w-auto object-contain mix-blend-multiply contrast-105 brightness-105 bg-transparent border-0 shadow-none dark:mix-blend-normal dark:bg-white/95 dark:rounded-2xl dark:p-2 transition-transform duration-300 hover:scale-110 cursor-pointer" />
                                        </div>

                                    </div>
                                </section>
                            </div>
                        )}

                        {/* ================= VIEW B: MATA PELAJARAN (BODY VIEW) ================= */}
                        {activeNav === 'mapel' && (
                            <div className="max-w-6xl mx-auto py-8 sm:py-10 lg:py-12 px-4 sm:px-6 space-y-6 sm:space-y-8">
                                <div>
                                    <span className="text-[11px] font-extrabold text-blue-600 tracking-wider uppercase">DAFTAR MATA PELAJARAN</span>
                                    <h1 className="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight mt-1">Mata Pelajaran</h1>
                                    <p className="text-sm text-slate-500 mt-1">
                                        Temukan pembelajaran sesuai jurusan dan kelas. Masuk dengan akunmu untuk membuka materi dan kuis.
                                    </p>
                                </div>

                                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                    <div className="flex items-center gap-1.5 flex-wrap">
                                        {catalogCategories.map((cat) => (
                                            <button
                                                key={cat}
                                                type="button"
                                                onClick={() => setMapelFilter(cat)}
                                                className={`px-4 py-2 rounded-xl text-xs font-bold transition-all cursor-pointer ${
                                                    mapelFilter === cat
                                                        ? 'bg-blue-600 text-white shadow-xs'
                                                        : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50'
                                                }`}
                                            >
                                                {cat}
                                            </button>
                                        ))}
                                    </div>

                                    <div className="relative w-full sm:w-72">
                                        <div className="absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400">
                                            <Icons.Search />
                                        </div>
                                        <input
                                            type="text"
                                            value={mapelSearch}
                                            onChange={(e) => setMapelSearch(e.target.value)}
                                            placeholder="Cari mata pelajaran"
                                            className="w-full pl-10 pr-4 py-2 bg-white border border-slate-200 rounded-full text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                                        />
                                    </div>
                                </div>

                                {filteredCourses.length === 0 ? (
                                    <div className="bg-white rounded-2xl p-10 border border-dashed border-slate-300 text-center">
                                        <p className="text-sm font-bold text-slate-700">Belum ada mata pelajaran yang sesuai.</p>
                                        <p className="text-xs text-slate-500 mt-1">Coba pilih filter jurusan lain atau ubah kata kunci pencarian.</p>
                                    </div>
                                ) : (
                                    <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                        {paginatedCourses.map((c, idx) => {
                                            const access = c.access || { access_state: authUser.isLoggedIn ? 'allowed' : 'guest', can_access: authUser.isLoggedIn };
                                            return (
                                                <MotionCard
                                                    key={c.id}
                                                    delay={idx * 0.04}
                                                    className="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm flex flex-col justify-between gap-4"
                                                >
                                                    <div className="space-y-3">
                                                        <div className="flex items-center justify-between gap-2">
                                                            <div className="flex items-center gap-2">
                                                                <div className="w-9 h-9 rounded-xl bg-blue-50 flex items-center justify-center shrink-0">
                                                                    <Icons.Book />
                                                                </div>
                                                                {c.is_new && (
                                                                    <span className="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                                        Terbaru
                                                                    </span>
                                                                )}
                                                            </div>
                                                            <span className={`px-2.5 py-0.5 rounded-md text-[10px] font-bold shrink-0 ${c.color}`}>
                                                                {c.category_label || c.category}
                                                            </span>
                                                        </div>
                                                        <div>
                                                            <h3 className="font-extrabold text-base text-slate-900 leading-snug">
                                                                {c.title}
                                                            </h3>
                                                            {access.is_review && (
                                                                <span className="inline-block mt-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-sky-50 text-sky-700 border border-sky-200">
                                                                    Ulangi Materi Kelas {c.grade_roman || 'X'}
                                                                </span>
                                                            )}
                                                        </div>
                                                        <p className="text-xs text-slate-500 font-medium">
                                                            {c.teacher}
                                                        </p>
                                                        <p className="text-xs text-slate-400 font-medium">
                                                            {c.stats}
                                                        </p>
                                                    </div>

                                                    {access.access_state === 'guest' ? (
                                                        <a
                                                            href="/login"
                                                            className="w-full py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl text-center transition shadow-xs shadow-blue-500/20 cursor-pointer"
                                                        >
                                                            Masuk untuk Belajar
                                                        </a>
                                                    ) : access.can_access ? (
                                                        <a
                                                            href={c.action_url || `/siswa/belajar/${c.slug}`}
                                                            className="w-full py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl text-center transition shadow-xs shadow-blue-500/20 cursor-pointer"
                                                        >
                                                            Buka Pelajaran
                                                        </a>
                                                    ) : (
                                                        <div className="space-y-1.5">
                                                            <button
                                                                type="button"
                                                                disabled
                                                                title={access.lock_tooltip || 'Akses terkunci'}
                                                                className="w-full py-2.5 px-3 bg-slate-100 text-slate-500 border border-slate-200 text-xs font-bold rounded-xl text-center cursor-not-allowed inline-flex items-center justify-center gap-1.5"
                                                            >
                                                                <svg className="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth="2.2">
                                                                    <path strokeLinecap="round" strokeLinejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                                                </svg>
                                                                <span>{access.lock_label || 'Terkunci'}</span>
                                                            </button>
                                                            {access.lock_tooltip && (
                                                                <p className="text-[11px] text-slate-400 leading-snug text-center">
                                                                    {access.lock_tooltip}
                                                                </p>
                                                            )}
                                                        </div>
                                                    )}
                                                </MotionCard>
                                            );
                                        })}
                                    </div>
                                )}

                                {totalMapelPages > 1 && (
                                    <div className="flex flex-col sm:flex-row items-center justify-between gap-3 pt-4 border-t border-slate-200/80">
                                        <p className="text-xs text-slate-500 font-medium">
                                            Menampilkan <span className="font-bold text-slate-800">{mapelStartIdx + 1}</span>–<span className="font-bold text-slate-800">{Math.min(mapelStartIdx + COURSES_PER_PAGE, filteredCourses.length)}</span> dari <span className="font-bold text-slate-800">{filteredCourses.length}</span> mata pelajaran
                                        </p>
                                        <div className="flex flex-wrap items-center justify-center gap-1.5">
                                            <button
                                                type="button"
                                                onClick={() => handleMapelPageChange(safeMapelPage - 1)}
                                                disabled={safeMapelPage === 1}
                                                className="px-3 py-1.5 rounded-xl text-xs font-bold border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer transition"
                                            >
                                                ‹ Sebelumnya
                                            </button>
                                            {(() => {
                                                const pageNums = [];
                                                for (let p = 1; p <= totalMapelPages; p++) {
                                                    if (p === 1 || p === totalMapelPages || Math.abs(p - safeMapelPage) <= 1) {
                                                        pageNums.push(p);
                                                    } else if (pageNums[pageNums.length - 1] !== '...') {
                                                        pageNums.push('...');
                                                    }
                                                }
                                                return pageNums.map((p, i) =>
                                                    p === '...' ? (
                                                        <span key={`dots-${i}`} className="px-2 text-xs text-slate-400 font-bold">…</span>
                                                    ) : (
                                                        <button
                                                            key={p}
                                                            type="button"
                                                            onClick={() => handleMapelPageChange(p)}
                                                            className={`min-w-[34px] h-[34px] px-2.5 rounded-xl text-xs font-bold transition cursor-pointer ${
                                                                safeMapelPage === p
                                                                    ? 'bg-blue-600 text-white shadow-xs shadow-blue-500/20'
                                                                    : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50'
                                                            }`}
                                                        >
                                                            {p}
                                                        </button>
                                                    )
                                                );
                                            })()}
                                            <button
                                                type="button"
                                                onClick={() => handleMapelPageChange(safeMapelPage + 1)}
                                                disabled={safeMapelPage === totalMapelPages}
                                                className="px-3 py-1.5 rounded-xl text-xs font-bold border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer transition"
                                            >
                                                Berikutnya ›
                                            </button>
                                        </div>
                                    </div>
                                )}
                            </div>
                        )}

                        {/* ================= VIEW C: PROFIL SEKOLAH (BODY VIEW) ================= */}
                        {activeNav === 'profil' && (
                            <div className="max-w-6xl mx-auto py-8 sm:py-10 lg:py-12 px-4 sm:px-6 space-y-8 sm:space-y-12">
                                <div className="text-center flex flex-col items-center">
                                    <span className="text-[11px] font-extrabold text-blue-600 tracking-wider uppercase">PROFIL SEKOLAH</span>
                                    <h1 className="text-2xl sm:text-3xl md:text-4xl font-black text-slate-900 tracking-tight mt-1">SMK Muhammadiyah 1 Sukoharjo</h1>
                                    <p className="text-sm md:text-base text-slate-500 mt-2 max-w-3xl mx-auto leading-relaxed">
                                        Sekolah menengah kejuruan yang mempersiapkan generasi unggul siap kerja.
                                    </p>
                                </div>

                                <div className="grid grid-cols-1 md:grid-cols-2 gap-6 items-stretch">
                                    <div className="bg-white rounded-2xl p-5 sm:p-6 lg:p-8 border border-slate-200/80 shadow-sm flex flex-col justify-center">
                                        <h2 className="text-xl font-extrabold text-slate-900 mb-4 flex items-center gap-2.5">
                                            <span className="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                                                <Icons.Building className="w-4 h-4 text-blue-600" />
                                            </span>
                                            Sekilas Sekolah
                                        </h2>
                                        <p className="text-sm text-slate-600 leading-relaxed text-justify mb-3">
                                            SMK Muhammadiyah 1 Sukoharjo berdiri sejak tahun 1993 dengan ijin operasional dari dinas pendidikan dan kebudayaan provinsi Jawa Tengah NO. 946/103-1/1993 tanggal 7 November 1993. Sekolah terletak di kawasan tengah kota Sukoharjo yang strategis tepatnya di selatan alun-alun kota Sukoharjo (Jalan Anggrek no 2 Sukoharjo) sehingga mudah dijangkau transportasi dari segala penjuru.
                                        </p>
                                        <p className="text-sm text-slate-600 leading-relaxed text-justify">
                                            Sejak berdiri sampai sekarang kepemimpinan SMK Muhammadiyah 1 Sukoharjo telah mengalami 8 kali peralihan estafeta. Pertama Drs. Qosim, Kedua H. Moenawir, BA, Ketiga Ahmad Sigit Riswanto, M.Pd, Ke-empat Drs. H Taqwim, BBA, S.Pd, ke-enam Drs. Tulus Sutoyo, M.Pd, ke-tujuh Drs. Mustajab, M.Pd, dan ke-8 saat ini dipimpin oleh Drs. Bambang Sahana, M.Pd.
                                        </p>
                                    </div>
                                    <div className="bg-slate-100 rounded-2xl overflow-hidden border border-slate-200 shadow-sm flex items-center justify-center relative min-h-[220px] sm:min-h-[280px] lg:min-h-[320px] group">
                                        <img 
                                            src="/images/gedung-smk.png" 
                                            alt="Gedung SMK Muhammadiyah 1 Sukoharjo" 
                                            className="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500"
                                            onError={(e) => {
                                                e.target.onerror = null;
                                                e.target.src = '/images/school-illustration.png';
                                            }}
                                        />
                                        <div className="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-6">
                                            <span className="text-white font-semibold text-sm drop-shadow">Gedung Kampus SMK Muhammadiyah 1 Sukoharjo</span>
                                        </div>
                                    </div>
                                </div>

                                <div className="grid grid-cols-3 gap-3 sm:gap-5">
                                    <div className="bg-white rounded-2xl p-4 sm:p-6 border border-slate-200/80 shadow-sm text-center">
                                        <h3 className="text-lg sm:text-2xl font-black text-blue-600">100%</h3>
                                        <p className="text-[11px] sm:text-xs font-semibold text-slate-500 mt-1">Digital Terpadu</p>
                                    </div>
                                    <div className="bg-white rounded-2xl p-4 sm:p-6 border border-slate-200/80 shadow-sm text-center">
                                        <h3 className="text-lg sm:text-2xl font-black text-blue-600">24/7</h3>
                                        <p className="text-[11px] sm:text-xs font-semibold text-slate-500 mt-1">Akses Belajar</p>
                                    </div>
                                    <div className="bg-white rounded-2xl p-4 sm:p-6 border border-slate-200/80 shadow-sm text-center">
                                        <h3 className="text-lg sm:text-2xl font-black text-blue-600">Modern</h3>
                                        <p className="text-[11px] sm:text-xs font-semibold text-slate-500 mt-1">Kurikulum Merdeka</p>
                                    </div>
                                </div>

                                <div className="grid grid-cols-1 md:grid-cols-2 gap-6 items-stretch">
                                    <div className="bg-white rounded-2xl p-5 sm:p-6 lg:p-8 border border-slate-200/80 shadow-sm flex flex-col">
                                        <h3 className="text-lg font-extrabold text-slate-900 mb-3 flex items-center gap-2.5">
                                            <span className="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                                                <Icons.Compass className="w-4 h-4 text-blue-600" />
                                            </span>
                                            Visi
                                        </h3>
                                        <p className="text-sm font-medium text-slate-700 leading-relaxed bg-blue-50/60 p-4 rounded-xl border border-blue-100 flex-1 flex items-center">
                                            "Terwujudnya Sekolah Unggul Dan Berdaya Saing Berdasarkan Iman dan Taqwa."
                                        </p>
                                    </div>
                                    <div className="bg-white rounded-2xl p-5 sm:p-6 lg:p-8 border border-slate-200/80 shadow-sm flex flex-col">
                                        <h3 className="text-lg font-extrabold text-slate-900 mb-3 flex items-center gap-2.5">
                                            <span className="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                                                <Icons.Target className="w-4 h-4 text-blue-600" />
                                            </span>
                                            Misi
                                        </h3>
                                        <ol className="space-y-2.5 text-xs sm:text-sm text-slate-600 leading-relaxed list-none pl-0">
                                            <li className="flex items-start gap-2.5">
                                                <span className="w-5 h-5 rounded-full bg-blue-100 text-blue-700 text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">1</span>
                                                <span>Mengembangkan kemampuan peserta didik sesuai minat dan bakat</span>
                                            </li>
                                            <li className="flex items-start gap-2.5">
                                                <span className="w-5 h-5 rounded-full bg-blue-100 text-blue-700 text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">2</span>
                                                <span>Menumbuhkan karakter melalui pembiasaan nilai-nilai Al-Islam dan Kemuhammadiyahan</span>
                                            </li>
                                            <li className="flex items-start gap-2.5">
                                                <span className="w-5 h-5 rounded-full bg-blue-100 text-blue-700 text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">3</span>
                                                <span>Menguatkan pendidikan ketarunaan</span>
                                            </li>
                                            <li className="flex items-start gap-2.5">
                                                <span className="w-5 h-5 rounded-full bg-blue-100 text-blue-700 text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">4</span>
                                                <span>Menerapkan budaya industri di lingkungan sekolah</span>
                                            </li>
                                            <li className="flex items-start gap-2.5">
                                                <span className="w-5 h-5 rounded-full bg-blue-100 text-blue-700 text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">5</span>
                                                <span>Menerapkan pembelajaran <em>active learning</em> dan berbasis industri</span>
                                            </li>
                                            <li className="flex items-start gap-2.5">
                                                <span className="w-5 h-5 rounded-full bg-blue-100 text-blue-700 text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">6</span>
                                                <span>Melaksanakan uji kompetensi melalui industri dan atau lembaga sertifikasi profesi</span>
                                            </li>
                                            <li className="flex items-start gap-2.5">
                                                <span className="w-5 h-5 rounded-full bg-blue-100 text-blue-700 text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">7</span>
                                                <span>Membangun sumberdaya manusia yang mandiri, profesional dan berdaya saing</span>
                                            </li>
                                            <li className="flex items-start gap-2.5">
                                                <span className="w-5 h-5 rounded-full bg-blue-100 text-blue-700 text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">8</span>
                                                <span>Menerapkan sistem manajemen mutu dan pelayanan prima secara konsisten dan berkelanjutan</span>
                                            </li>
                                        </ol>
                                    </div>
                                </div>

                                <div className="space-y-6">
                                    <div className="flex items-center justify-between">
                                        <div>
                                            <h2 className="text-xl font-extrabold text-slate-900 tracking-tight flex items-center gap-2.5">
                                                <span className="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                                                    <Icons.Briefcase className="w-4 h-4 text-blue-600" />
                                                </span>
                                                Program Keahlian
                                            </h2>
                                            <p className="text-xs text-slate-500 mt-1">Konsentrasi keahlian unggulan berstandar industri nasional dan internasional.</p>
                                        </div>
                                    </div>

                                    <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                                        {/* 1. RPL */}
                                        <div className="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm hover:shadow-md transition flex flex-col justify-between group hover:border-blue-300">
                                            <div>
                                                <div className="flex items-center justify-between mb-4">
                                                    <span className="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-blue-50 text-blue-700">RPL (PPLG)</span>
                                                    <img src="/assets/logo-rpl.png" alt="RPL" className="w-9 h-9 object-contain mix-blend-multiply contrast-105 brightness-105 bg-transparent border-0 shadow-none dark:mix-blend-normal dark:bg-white/95 dark:rounded-lg dark:p-1 group-hover:scale-110 transition-transform" onError={(e) => { e.target.style.display = 'none'; }} />
                                                </div>
                                                <h4 className="text-base font-bold text-slate-900">Rekayasa Perangkat Lunak</h4>
                                                <p className="text-xs text-slate-600 mt-2 leading-relaxed text-justify">
                                                    Bekerjasama dengan <strong>PT. Git Solution (Amikom Jogja)</strong> menjadi pembuat aplikasi di android dan berkesempatan bekerja di bidang digital, programmer, enterpreneur, serta studi lanjut.
                                                </p>
                                            </div>
                                            <div className="mt-4 pt-3 border-t border-slate-100 flex items-center text-[11px] font-semibold text-blue-600">
                                                Mitra: PT. Git Solution
                                            </div>
                                        </div>

                                        {/* 2. TKJ */}
                                        <div className="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm hover:shadow-md transition flex flex-col justify-between group hover:border-blue-300">
                                            <div>
                                                <div className="flex items-center justify-between mb-4">
                                                    <span className="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-blue-50 text-blue-700">TKJ (TJKT)</span>
                                                    <img src="/assets/logo-tkj.png" alt="TKJ" className="w-9 h-9 object-contain mix-blend-multiply contrast-105 brightness-105 bg-transparent border-0 shadow-none dark:mix-blend-normal dark:bg-white/95 dark:rounded-lg dark:p-1 group-hover:scale-110 transition-transform" onError={(e) => { e.target.style.display = 'none'; }} />
                                                </div>
                                                <h4 className="text-base font-bold text-slate-900">Teknik Komputer dan Jaringan</h4>
                                                <p className="text-xs text-slate-600 mt-2 leading-relaxed text-justify">
                                                    Bekerjasama dengan <strong>PT. Mitra Akses Globalindo</strong> untuk memfasilitasi praktik dan berkesempatan bekerja di bidang IT, operator, teknisi, pertambangan, manufaktur serta studi lanjut.
                                                </p>
                                            </div>
                                            <div className="mt-4 pt-3 border-t border-slate-100 flex items-center text-[11px] font-semibold text-blue-600">
                                                Mitra: PT. Mitra Akses Globalindo
                                            </div>
                                        </div>

                                        {/* 3. TEI */}
                                        <div className="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm hover:shadow-md transition flex flex-col justify-between group hover:border-blue-300">
                                            <div>
                                                <div className="flex items-center justify-between mb-4">
                                                    <span className="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-blue-50 text-blue-700">TEI</span>
                                                    <img src="/assets/logo-tei.png" alt="TEI" className="w-9 h-9 object-contain mix-blend-multiply contrast-105 brightness-105 bg-transparent border-0 shadow-none dark:mix-blend-normal dark:bg-white/95 dark:rounded-lg dark:p-1 group-hover:scale-110 transition-transform" onError={(e) => { e.target.style.display = 'none'; }} />
                                                </div>
                                                <h4 className="text-base font-bold text-slate-900">Teknik Elektronika Industri</h4>
                                                <p className="text-xs text-slate-600 mt-2 leading-relaxed text-justify">
                                                    Menyiapkan siswa yang handal untuk berkesempatan dan bekerja di bidang Otomasi, elektronika, pertambangan, manufacture serta studi lanjut.
                                                </p>
                                            </div>
                                            <div className="mt-4 pt-3 border-t border-slate-100 flex items-center text-[11px] font-semibold text-blue-600">
                                                Fokus: Otomasi & Manufaktur
                                            </div>
                                        </div>

                                        {/* 4. TKR */}
                                        <div className="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm hover:shadow-md transition flex flex-col justify-between group hover:border-blue-300">
                                            <div>
                                                <div className="flex items-center justify-between mb-4">
                                                    <span className="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-blue-50 text-blue-700">TKR</span>
                                                    <img src="/assets/logo-tkr.png" alt="TKR" className="w-9 h-9 object-contain mix-blend-multiply contrast-105 brightness-105 bg-transparent border-0 shadow-none dark:mix-blend-normal dark:bg-white/95 dark:rounded-lg dark:p-1 group-hover:scale-110 transition-transform" onError={(e) => { e.target.style.display = 'none'; }} />
                                                </div>
                                                <h4 className="text-base font-bold text-slate-900">Teknik Kendaraan Ringan</h4>
                                                <p className="text-xs text-slate-600 mt-2 leading-relaxed text-justify">
                                                    Belajar sesuai budaya di <strong>PT. Daihatsu</strong> dan berkesempatan kerja di bidang otomotif, pertambangan, perkebunan dan manufakture, serta studi lanjut.
                                                </p>
                                            </div>
                                            <div className="mt-4 pt-3 border-t border-slate-100 flex items-center text-[11px] font-semibold text-blue-600">
                                                Mitra: PT. Daihatsu
                                            </div>
                                        </div>

                                        {/* 5. TO */}
                                        <div className="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm hover:shadow-md transition flex flex-col justify-between group hover:border-blue-300">
                                            <div>
                                                <div className="flex items-center justify-between mb-4">
                                                    <span className="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-blue-50 text-blue-700">TO</span>
                                                    <img src="/assets/logo-to.png" alt="TO" className="w-9 h-9 object-contain mix-blend-multiply contrast-105 brightness-105 bg-transparent border-0 shadow-none dark:mix-blend-normal dark:bg-white/95 dark:rounded-lg dark:p-1 group-hover:scale-110 transition-transform" onError={(e) => { e.target.style.display = 'none'; }} />
                                                </div>
                                                <h4 className="text-base font-bold text-slate-900">Teknik Otomotif</h4>
                                                <p className="text-xs text-slate-600 mt-2 leading-relaxed text-justify">
                                                    Belajar dan Praktik kerja di bengkel resmi service Yamaha, dan berkesempatan kerja atau studi lanjut di <strong>Yamaha Indonesia Manufakture (YIM)</strong> maupun di perusahaan lainnya.
                                                </p>
                                            </div>
                                            <div className="mt-4 pt-3 border-t border-slate-100 flex items-center text-[11px] font-semibold text-blue-600">
                                                Mitra: Bengkel Resmi Service Yamaha & YIM
                                            </div>
                                        </div>

                                        {/* 6. TP */}
                                        <div className="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm hover:shadow-md transition flex flex-col justify-between group hover:border-blue-300">
                                            <div>
                                                <div className="flex items-center justify-between mb-4">
                                                    <span className="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-blue-50 text-blue-700">TP</span>
                                                    <img src="/assets/logo-tp.png" alt="TP" className="w-9 h-9 object-contain mix-blend-multiply contrast-105 brightness-105 bg-transparent border-0 shadow-none dark:mix-blend-normal dark:bg-white/95 dark:rounded-lg dark:p-1 group-hover:scale-110 transition-transform" onError={(e) => { e.target.style.display = 'none'; }} />
                                                </div>
                                                <h4 className="text-base font-bold text-slate-900">Teknik Pemesinan</h4>
                                                <p className="text-xs text-slate-600 mt-2 leading-relaxed text-justify">
                                                    Pembelajaran dengan sistem <em>Teaching Factory</em> (1 siswa 1 alat) dengan produksi sesuai dengan permintaan mitra industri yang berkesempatan perekrutan.
                                                </p>
                                            </div>
                                            <div className="mt-4 pt-3 border-t border-slate-100 flex items-center text-[11px] font-semibold text-blue-600">
                                                Metode: Teaching Factory (1 Siswa 1 Alat)
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div className="bg-white rounded-2xl p-5 sm:p-6 lg:p-8 border border-slate-200/80 shadow-sm">
                                    <h3 className="text-lg font-extrabold text-slate-900 mb-6 flex items-center gap-2.5">
                                        <span className="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                                            <Icons.PhoneCall className="w-4 h-4 text-blue-600" />
                                        </span>
                                        Kontak
                                    </h3>
                                    <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 text-xs">
                                        <div>
                                            <p className="font-bold text-slate-400 uppercase tracking-wider mb-1">Alamat</p>
                                            <p className="text-slate-800 font-medium">{schoolSettings.address}</p>
                                        </div>
                                        <div>
                                            <p className="font-bold text-slate-400 uppercase tracking-wider mb-1">Telepon</p>
                                            <p className="text-slate-800 font-medium">{schoolSettings.phone}</p>
                                        </div>
                                        <div>
                                            <p className="font-bold text-slate-400 uppercase tracking-wider mb-1">Email</p>
                                            <p className="text-slate-800 font-medium">{schoolSettings.email}</p>
                                        </div>
                                        <div>
                                            <p className="font-bold text-slate-400 uppercase tracking-wider mb-1">Jam Layanan</p>
                                            <p className="text-slate-800 font-medium">Senin - Jumat: 07.00 - 15.30 WIB</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        )}

                        {/* ================= VIEW D: BERITA & KEGIATAN (BODY VIEW) ================= */}
                        {activeNav === 'berita' && (
                            <div className="max-w-6xl mx-auto py-8 sm:py-10 lg:py-12 px-4 sm:px-6 space-y-6 sm:space-y-8">
                                <div className="text-center flex flex-col items-center">
                                    <span className="text-[11px] font-extrabold text-blue-600 tracking-wider uppercase">BERITA & KEGIATAN</span>
                                    <h1 className="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight mt-1">Berita & Kegiatan</h1>
                                    <p className="text-sm text-slate-500 mt-1 max-w-2xl mx-auto">
                                        Kabar terbaru, kegiatan sekolah, dan pengumuman penting untuk siswa dan guru.
                                    </p>
                                </div>

                                <div className="flex items-center justify-center gap-2 flex-wrap">
                                    {['Semua', 'Berita', 'Kegiatan', 'Prestasi', 'Pengumuman'].map((tab) => (
                                        <button
                                            key={tab}
                                            type="button"
                                            onClick={() => setBeritaFilter(tab)}
                                            className={`px-4 py-2 rounded-xl text-xs font-bold transition cursor-pointer ${
                                                beritaFilter === tab
                                                    ? 'bg-blue-600 text-white shadow-xs'
                                                    : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50'
                                            }`}
                                        >
                                            {tab}
                                        </button>
                                    ))}
                                </div>

                                <div className="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden grid grid-cols-1 md:grid-cols-2">
                                    <div className="bg-blue-100/70 border-b md:border-b-0 md:border-r border-blue-200 p-8 flex items-center justify-center font-bold text-sm text-blue-600/70 min-h-[220px]">
                                        [FOTO BERITA UTAMA]
                                    </div>
                                    <div className="p-5 sm:p-6 lg:p-8 flex flex-col justify-center space-y-3">
                                        <div className="flex items-center gap-2">
                                            <span className="px-2.5 py-0.5 rounded-md text-[10px] font-bold bg-blue-50 text-blue-700">Berita</span>
                                            <span className="text-xs text-slate-400">[TANGGAL]</span>
                                        </div>
                                        <h2 className="text-xl md:text-2xl font-black text-slate-900 leading-tight">[JUDUL BERITA UTAMA]</h2>
                                        <p className="text-xs text-slate-500 leading-relaxed">[RINGKASAN SINGKAT BERITA UTAMA]</p>
                                        <div className="pt-2">
                                            <button type="button" className="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow-xs cursor-pointer">
                                                Baca Selengkapnya
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                    {filteredNews.map((article, idx) => (
                                        <MotionCard
                                            key={article.id}
                                            delay={idx * 0.05}
                                            className="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col cursor-pointer"
                                        >
                                            <div className="bg-blue-100/70 h-44 flex items-center justify-center text-blue-600/70 font-bold text-xs tracking-wider">
                                                [FOTO]
                                            </div>
                                            <div className="p-6 flex-1 flex flex-col justify-between space-y-4">
                                                <div className="space-y-2">
                                                    <div className="flex items-center gap-2">
                                                        <span className="px-2 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-blue-700">{article.tag}</span>
                                                        <span className="text-[11px] text-slate-400">{article.date}</span>
                                                    </div>
                                                    <h3 className="font-bold text-base text-slate-900 leading-snug line-clamp-2">{article.title}</h3>
                                                    <p className="text-xs text-slate-500 line-clamp-2 leading-relaxed">{article.summary}</p>
                                                </div>

                                                <button type="button" className="text-blue-600 hover:text-blue-800 text-xs font-bold flex items-center self-start cursor-pointer">
                                                    Baca selengkapnya <Icons.ArrowRight />
                                                </button>
                                            </div>
                                        </MotionCard>
                                    ))}
                                </div>

                                <div className="flex flex-wrap items-center justify-center gap-1.5 pt-4">
                                    <button type="button" className="px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">Sebelumnya</button>
                                    <button type="button" className="px-3 py-1.5 rounded-lg bg-blue-600 text-white text-xs font-bold">1</button>
                                    <button type="button" className="px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">2</button>
                                    <button type="button" className="px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">3</button>
                                    <button type="button" className="px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">Selanjutnya</button>
                                </div>
                            </div>
                        )}

                        {/* ================= VIEW E: PANDUAN PORTAL (BODY VIEW) ================= */}
                        {activeNav === 'panduan' && (
                            <div className="max-w-6xl mx-auto py-8 sm:py-10 lg:py-12 px-4 sm:px-6 space-y-8 sm:space-y-10">
                                <div>
                                    <span className="text-[11px] font-extrabold text-blue-600 tracking-wider uppercase">PANDUAN E-LEARNING</span>
                                    <h1 className="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight mt-1">Panduan E-Learning</h1>
                                    <p className="text-sm text-slate-500 mt-1">
                                        Langkah singkat memakai E-Learning pembelajaran untuk siswa dan guru.
                                    </p>
                                </div>

                                <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    {/* Siswa */}
                                    <div className="bg-white rounded-2xl p-5 sm:p-6 lg:p-8 border border-slate-200/80 shadow-sm space-y-6">
                                        <h2 className="text-lg font-extrabold text-slate-900">Untuk Siswa</h2>
                                        <div className="space-y-5">
                                            <div className="flex items-start gap-4">
                                                <div className="w-7 h-7 rounded-full bg-blue-600 text-white font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">1</div>
                                                <div>
                                                    <h4 className="text-xs font-bold text-slate-900">Login</h4>
                                                    <p className="text-xs text-slate-500 mt-0.5">Masuk dengan akun siswa dari sekolah.</p>
                                                </div>
                                            </div>

                                            <div className="flex items-start gap-4">
                                                <div className="w-7 h-7 rounded-full bg-blue-600 text-white font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">2</div>
                                                <div>
                                                    <h4 className="text-xs font-bold text-slate-900">Pilih kelas hari ini</h4>
                                                    <p className="text-xs text-slate-500 mt-0.5">Di jadwal kelas hari ini, klik Masuk Ruang Belajar saat kelas dibuka.</p>
                                                </div>
                                            </div>

                                            <div className="flex items-start gap-4">
                                                <div className="w-7 h-7 rounded-full bg-blue-600 text-white font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">3</div>
                                                <div>
                                                    <h4 className="text-xs font-bold text-slate-900">Pelajari materi</h4>
                                                    <p className="text-xs text-slate-500 mt-0.5">Buka modul secara berurutan dan selesaikan tiap materi.</p>
                                                </div>
                                            </div>

                                            <div className="flex items-start gap-4">
                                                <div className="w-7 h-7 rounded-full bg-blue-600 text-white font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">4</div>
                                                <div>
                                                    <h4 className="text-xs font-bold text-slate-900">Kerjakan kuis</h4>
                                                    <p className="text-xs text-slate-500 mt-0.5">Selesaikan kuis, lihat nilai, lalu buka pembahasan untuk melihat jawaban yang benar.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {/* Guru */}
                                    <div className="bg-white rounded-2xl p-5 sm:p-6 lg:p-8 border border-slate-200/80 shadow-sm space-y-6">
                                        <h2 className="text-lg font-extrabold text-slate-900">Untuk Guru</h2>
                                        <div className="space-y-5">
                                            <div className="flex items-start gap-4">
                                                <div className="w-7 h-7 rounded-full bg-blue-600 text-white font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">1</div>
                                                <div>
                                                    <h4 className="text-xs font-bold text-slate-900">Login</h4>
                                                    <p className="text-xs text-slate-500 mt-0.5">Masuk dengan akun guru.</p>
                                                </div>
                                            </div>

                                            <div className="flex items-start gap-4">
                                                <div className="w-7 h-7 rounded-full bg-blue-600 text-white font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">2</div>
                                                <div>
                                                    <h4 className="text-xs font-bold text-slate-900">Buat pembelajaran</h4>
                                                    <p className="text-xs text-slate-500 mt-0.5">Isi judul dan deskripsi singkat.</p>
                                                </div>
                                            </div>

                                            <div className="flex items-start gap-4">
                                                <div className="w-7 h-7 rounded-full bg-blue-600 text-white font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">3</div>
                                                <div>
                                                    <h4 className="text-xs font-bold text-slate-900">Susun modul</h4>
                                                    <p className="text-xs text-slate-500 mt-0.5">Tambah modul, lalu isi dengan materi dan kuis.</p>
                                                </div>
                                            </div>

                                            <div className="flex items-start gap-4">
                                                <div className="w-7 h-7 rounded-full bg-blue-600 text-white font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">4</div>
                                                <div>
                                                    <h4 className="text-xs font-bold text-slate-900">Terbitkan ke banyak kelas</h4>
                                                    <p className="text-xs text-slate-500 mt-0.5">Pilih kelas yang diampu, tanpa membuat ulang.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div className="space-y-4">
                                    <h2 className="text-lg font-extrabold text-slate-900">Pertanyaan Umum</h2>
                                    <div className="space-y-3">
                                        {[
                                            { q: 'Lupa kata sandi?', a: 'Hubungi wali kelas atau Tim Administrator IT SMK Mutuharjo melalui menu kontak untuk mereset kata sandi akun E-Learning Anda.' },
                                            { q: 'Kelas belum bisa dibuka?', a: 'Kelas akan dibuka otomatis oleh guru pengampu saat jam pelajaran dimulai sesuai jadwal resmi kalender akademik.' },
                                            { q: 'Nilai kuis belum muncul?', a: 'Pastikan Anda telah menekan tombol "Selesai dan kumpulkan". Nilai akan langsung dikalkulasikan dan tersimpan ke rekap penilaian guru.' }
                                        ].map((faq, idx) => (
                                            <div
                                                key={idx}
                                                onClick={() => setOpenFaq(openFaq === idx ? null : idx)}
                                                className="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs cursor-pointer hover:border-slate-300 transition"
                                            >
                                                <div className="flex items-center justify-between">
                                                    <h4 className="text-xs font-bold text-slate-800">{faq.q}</h4>
                                                    <div className={`transition-transform duration-200 ${openFaq === idx ? 'rotate-180' : ''}`}>
                                                        <Icons.ChevronDown />
                                                    </div>
                                                </div>
                                                {openFaq === idx && (
                                                    <p className="text-xs text-slate-500 mt-2.5 pt-2 border-t border-slate-100 leading-relaxed">
                                                        {faq.a}
                                                    </p>
                                                )}
                                            </div>
                                        ))}
                                    </div>
                                </div>

                                <div className="bg-blue-50/90 border border-blue-100 rounded-2xl p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                    <div>
                                        <h3 className="text-sm font-extrabold text-blue-900">Butuh bantuan?</h3>
                                        <p className="text-xs text-blue-700 mt-0.5">Hubungi admin E-Learning</p>
                                    </div>
                                    <a
                                        href="/hubungi-admin"
                                        className="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl transition shadow-xs shadow-blue-500/20 cursor-pointer self-start sm:self-center inline-block"
                                    >
                                        Hubungi Admin
                                    </a>
                                </div>
                            </div>
                        )}

                    </main>

                    {/* ================= 3. FOOTER (KONSISTEN / TETAP SAMA PERSIS) ================= */}
                    <footer className="mt-auto p-2 sm:p-4 md:p-6 lg:p-8">
                        <div className="relative w-full rounded-2xl lg:rounded-[2rem] bg-gradient-to-r from-blue-50 via-slate-50 to-blue-100/40 border border-blue-100/80 shadow-lg overflow-hidden p-4 sm:p-6 md:p-8 lg:p-12">
                            
                            <div className="w-full">
                                <h3 className="text-sm sm:text-lg md:text-xl lg:text-2xl font-bold text-slate-900 mb-2.5 sm:mb-4 md:mb-5 lg:mb-6 leading-snug">
                                    Dapatkan informasi terbaru mengenai materi, tugas, dan kegiatan pembelajaran.
                                </h3>
                            </div>

                            <hr className="border-blue-200/60 mb-3 sm:mb-6 md:mb-7 lg:mb-10" />

                            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-6 lg:gap-8 mb-4 sm:mb-8 lg:mb-12">
                                
                                <div>
                                    <h4 className="text-[11px] sm:text-sm lg:text-base font-bold text-slate-900 mb-1.5 sm:mb-3 lg:mb-4 flex items-center gap-2 uppercase sm:normal-case tracking-wider sm:tracking-normal">
                                        <span>Hubungi Kami</span>
                                    </h4>
                                    <ul className="space-y-1.5 sm:space-y-2.5 lg:space-y-3.5 text-[11px] sm:text-xs lg:text-sm text-slate-600">
                                        <li className="flex items-center gap-2 sm:gap-3">
                                            <span className="p-1 sm:p-1.5 rounded-lg bg-blue-100/70 text-blue-600 shrink-0">
                                                <svg className="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                                </svg>
                                            </span>
                                            <a href={schoolPhoneHref} className="hover:text-blue-600 transition-colors font-medium">
                                                {schoolSettings.phone}
                                            </a>
                                        </li>
                                        <li className="flex items-start gap-2 sm:gap-3">
                                            <span className="p-1 sm:p-1.5 rounded-lg bg-blue-100/70 text-blue-600 shrink-0">
                                                <svg className="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                                </svg>
                                            </span>
                                            <div className="flex flex-col gap-0.5">
                                                <a href={'mailto:' + schoolSettings.email} className="hover:text-blue-600 transition-colors font-medium">
                                                    {schoolSettings.email}
                                                </a>
                                                {schoolSettings.email !== 'skh.smkmuh1@gmail.com' && (
                                                    <a href="mailto:skh.smkmuh1@gmail.com" className="hover:text-blue-600 transition-colors font-medium">
                                                        skh.smkmuh1@gmail.com
                                                    </a>
                                                )}
                                            </div>
                                        </li>
                                        <li className="flex items-start gap-2 sm:gap-3">
                                            <span className="p-1 sm:p-1.5 rounded-lg bg-blue-100/70 text-blue-600 shrink-0">
                                                <svg className="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                </svg>
                                            </span>
                                            <span className="text-slate-600 leading-snug font-medium">
                                                {schoolSettings.address}
                                            </span>
                                        </li>
                                    </ul>
                                </div>

                                <div>
                                    <h4 className="text-[11px] sm:text-sm lg:text-base font-bold text-slate-900 mb-1.5 sm:mb-3 lg:mb-4 uppercase sm:normal-case tracking-wider sm:tracking-normal">Bantuan</h4>
                                    <ul className="grid grid-cols-2 sm:block gap-1.5 sm:space-y-2.5 lg:space-y-3 text-[11px] sm:text-xs lg:text-sm text-slate-600">
                                        <li>
                                            <button 
                                                type="button"
                                                onClick={() => handleNav('panduan')} 
                                                className="hover:text-blue-600 transition-colors inline-flex items-center gap-2 sm:gap-2.5 group cursor-pointer text-left"
                                            >
                                                <span className="p-1 sm:p-1.5 rounded-lg bg-blue-100/70 text-blue-600 group-hover:scale-110 transition-transform shrink-0">
                                                    <svg className="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                </span>
                                                <span className="font-medium">Pertanyaan Umum (FAQ)</span>
                                            </button>
                                        </li>
                                        <li>
                                            <a 
                                                href="/hubungi-admin" 
                                                className="hover:text-blue-600 transition-colors inline-flex items-center gap-2 sm:gap-2.5 group"
                                            >
                                                <span className="p-1 sm:p-1.5 rounded-lg bg-blue-100/70 text-blue-600 group-hover:scale-110 transition-transform shrink-0">
                                                    <svg className="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M3 18v-6a9 9 0 0118 0v6" />
                                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M21 19a2 2 0 01-2 2h-1a2 2 0 01-2-2v-3a2 2 0 012-2h3v5zM3 19a2 2 0 002 2h1a2 2 0 002-2v-3a2 2 0 00-2-2H3v5z" />
                                                    </svg>
                                                </span>
                                                <span className="font-medium">Hubungi Admin</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>

                                <div>
                                    <h4 className="text-[11px] sm:text-sm lg:text-base font-bold text-slate-900 mb-1.5 sm:mb-3 lg:mb-4 uppercase sm:normal-case tracking-wider sm:tracking-normal">Program Keahlian</h4>
                                    <ul className="grid grid-cols-2 sm:block gap-x-2.5 gap-y-1 sm:space-y-1.5 lg:space-y-2 text-[10.5px] sm:text-xs lg:text-sm text-slate-600">
                                        <li><span className="hover:text-blue-600 transition-colors">Rekayasa Perangkat Lunak (PPLG)</span></li>
                                        <li><span className="hover:text-blue-600 transition-colors">Teknik Komputer & Jaringan (TJKT)</span></li>
                                        <li><span className="hover:text-blue-600 transition-colors">Teknik Elektronika Industri (TEI)</span></li>
                                        <li><span className="hover:text-blue-600 transition-colors">Teknik Kendaraan Ringan (TKR)</span></li>
                                        <li><span className="hover:text-blue-600 transition-colors">Teknik Otomotif (TO)</span></li>
                                        <li><span className="hover:text-blue-600 transition-colors">Teknik Pemesinan (TP)</span></li>
                                    </ul>
                                </div>

                                <div>
                                    <h4 className="text-[11px] sm:text-sm lg:text-base font-bold text-slate-900 mb-1.5 sm:mb-3 lg:mb-4 uppercase sm:normal-case tracking-wider sm:tracking-normal">Media Sosial</h4>
                                    <ul className="flex flex-wrap gap-x-3.5 gap-y-2 sm:block sm:space-y-2.5 lg:space-y-3.5 text-[11px] sm:text-xs lg:text-sm text-slate-600">
                                        <li>
                                            <a href="https://facebook.com/smkmutuharjo" target="_blank" rel="noopener noreferrer" className="flex items-center gap-2 sm:gap-3 text-xs sm:text-sm text-slate-600 hover:text-blue-600 transition-colors group">
                                                <span className="w-6 h-6 sm:w-8 sm:h-8 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">
                                                    <svg className="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="currentColor" viewBox="0 0 24 24">
                                                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                                    </svg>
                                                </span>
                                                <div className="flex flex-col">
                                                    <span>Facebook</span>
                                                    <span className="text-[10px] sm:text-xs text-slate-400 group-hover:text-blue-500">SMK Mutuharjo</span>
                                                </div>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="https://www.instagram.com/smk.mutuharjo/" target="_blank" rel="noopener noreferrer" className="flex items-center gap-2 sm:gap-3 text-xs sm:text-sm text-slate-600 hover:text-pink-600 transition-colors group">
                                                <span className="w-6 h-6 sm:w-8 sm:h-8 rounded-lg bg-pink-100 text-pink-600 flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">
                                                    <svg className="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="currentColor" viewBox="0 0 24 24">
                                                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                                                    </svg>
                                                </span>
                                                <div className="flex flex-col">
                                                    <span>Instagram</span>
                                                    <span className="text-[10px] sm:text-xs text-slate-400 group-hover:text-pink-500">@smk.mutuharjo</span>
                                                </div>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="https://www.tiktok.com/@smkmutuharjo" target="_blank" rel="noopener noreferrer" className="flex items-center gap-2 sm:gap-3 text-xs sm:text-sm text-slate-600 hover:text-black transition-colors group">
                                                <span className="w-6 h-6 sm:w-8 sm:h-8 rounded-lg bg-slate-900 text-white flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">
                                                    <svg className="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="currentColor" viewBox="0 0 24 24">
                                                        <path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.24 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/>
                                                    </svg>
                                                </span>
                                                <div className="flex flex-col">
                                                    <span>TikTok</span>
                                                    <span className="text-[10px] sm:text-xs text-slate-400 group-hover:text-slate-800">@smkmutuharjo</span>
                                                </div>
                                            </a>
                                        </li>
                                    </ul>
                                </div>

                            </div>

                            <hr className="border-blue-200/60 mb-3 sm:mb-5 lg:mb-8" />

                            <div className="flex flex-row justify-between items-center gap-2 sm:gap-4 md:gap-6">
                                <div className="flex flex-row items-center gap-1.5 sm:gap-3 text-left min-w-0">
                                    <img
                                        src="/images/logo-smk-mutuharjo.png"
                                        alt="Logo SMK Muhammadiyah 1 Sukoharjo"
                                        className="w-7 h-7 sm:w-9 sm:h-9 lg:w-10 lg:h-10 object-contain shrink-0"
                                    />
                                    <div className="min-w-0">
                                        <div className="flex items-center gap-1 sm:gap-2">
                                            <span className="text-[10.5px] sm:text-sm lg:text-base font-extrabold text-slate-900 tracking-tight whitespace-nowrap">SMK Mutuharjo</span>
                                            <span className="px-1 sm:px-2 py-0.5 rounded-full text-[7.5px] sm:text-[10px] font-bold bg-blue-100 text-blue-700 font-mono whitespace-nowrap">
                                                NPSN 20310439
                                            </span>
                                        </div>
                                        <p className="text-[8.5px] sm:text-xs text-slate-500 font-medium leading-tight truncate">SMK Muhammadiyah 1 Sukoharjo</p>
                                    </div>
                                </div>

                                <div className="text-right shrink-0 max-w-[46%] sm:max-w-none">
                                    <p className="text-[8.5px] sm:text-xs font-semibold text-slate-700 leading-tight">
                                        &copy; 2026 SMK Muhammadiyah 1 Sukoharjo. All rights reserved.
                                    </p>
                                    <p className="text-[8px] sm:text-[11px] text-blue-600 font-medium mt-0.5 tracking-wide leading-tight">
                                        Portal Terpadu Generasi Berkarakter
                                    </p>
                                </div>
                            </div>

                        </div>
                    </footer>

                </div>
            );
        }

        const root = ReactDOM.createRoot(document.getElementById('appRoot'));
        root.render(<HomePage />);
    </script>
@endverbatim
@auth
    @include('partials.notification-bell-script')
@endauth
</body>
</html>
