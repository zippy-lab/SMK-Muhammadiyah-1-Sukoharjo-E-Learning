@php
    $activeRoute = Route::currentRouteName();
    $navItems = [
        [
            'label' => 'Dashboard',
            'route' => 'wali.dashboard',
            'active' => in_array($activeRoute, ['wali.dashboard', 'wali.ringkasan'], true),
            'icon_color' => 'text-blue-600',
            'path' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
        ],
        [
            'label' => 'Nilai & Progres',
            'route' => 'wali.nilai',
            'active' => $activeRoute === 'wali.nilai',
            'icon_color' => 'text-indigo-600',
            'path' => 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6',
        ],
        [
            'label' => 'Kehadiran & Jadwal',
            'route' => 'wali.jadwal-kehadiran',
            'active' => $activeRoute === 'wali.jadwal-kehadiran',
            'icon_color' => 'text-emerald-600',
            'path' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
        ],
        [
            'label' => 'Pengumuman Sekolah',
            'route' => 'wali.pengumuman',
            'active' => $activeRoute === 'wali.pengumuman',
            'icon_color' => 'text-amber-600',
            'path' => 'M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z',
        ],
        [
            'label' => 'Bantuan',
            'route' => 'wali.bantuan',
            'active' => $activeRoute === 'wali.bantuan',
            'icon_color' => 'text-slate-500',
            'path' => 'M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        ],
    ];
@endphp

<!-- MOBILE HEADER BAR -->
<div class="w-full flex md:hidden items-center justify-between bg-white rounded-2xl border border-slate-200 px-4 py-3 shadow-xs">
    <div class="flex items-center gap-2.5">
        <img src="{{ asset('images/logo-smk-mutuharjo.png') }}" alt="Logo SMK Mutuharjo" class="w-8 h-8 object-contain shrink-0">
        <div>
            <div class="text-xs font-extrabold text-slate-900 leading-tight">SMK MUTUHARJO</div>
            <div class="text-[10px] font-semibold text-blue-600 leading-tight">Portal Wali Murid</div>
        </div>
    </div>
    <button type="button" onclick="document.getElementById('wali-mobile-drawer').classList.remove('hidden')" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold cursor-pointer">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
        <span>Menu</span>
    </button>
</div>

<!-- DESKTOP SIDEBAR FLOATING CARD -->
<aside class="hidden md:flex w-64 shrink-0 bg-white rounded-3xl border border-slate-200 p-5 shadow-xs flex-col justify-between md:sticky md:top-8 md:h-[calc(100vh-4rem)] overflow-y-auto">
    <div>
        <!-- Logo -->
        <div class="flex items-center gap-3 px-1 pb-5">
            <img src="{{ asset('images/logo-smk-mutuharjo.png') }}" alt="Logo SMK Mutuharjo" class="w-10 h-10 object-contain shrink-0">
            <div>
                <div class="text-sm font-extrabold text-slate-900 tracking-tight leading-tight">SMK MUTUHARJO</div>
                <div class="text-[11px] font-semibold text-blue-600 leading-tight mt-0.5">E-Learning</div>
            </div>
        </div>

        <!-- Top Blue Button: Profil Saya -->
        <a href="{{ route('wali.profile') }}" class="w-full flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-sm transition mb-5">
            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            <span>Profil Saya</span>
        </a>

        <!-- Global Multi-Child Switcher -->
        @if (isset($linkedStudents) && $linkedStudents->count() > 1)
            <form method="GET" action="{{ url()->current() }}" class="mb-5">
                <label for="sidebar-child-switcher" class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 px-1 mb-1.5">Pilih Anak</label>
                <select id="sidebar-child-switcher" name="anak" onchange="this.form.submit()" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 cursor-pointer">
                    @foreach ($linkedStudents as $childItem)
                        <option value="{{ $childItem->id }}" @selected($childItem->id === ($activeStudentId ?? null))>
                            {{ $childItem->name }} ({{ $childItem->class_name ?? '-' }})
                        </option>
                    @endforeach
                </select>
            </form>
        @endif

        <!-- Menu Utama (5 Menu Bersih) -->
        <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400 px-3 mb-2">MENU UTAMA</div>
        <nav class="space-y-1">
            @foreach ($navItems as $item)
                <a href="{{ route($item['route']) }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs transition {{ $item['active'] ? 'bg-blue-50 text-blue-600 font-semibold border-l-4 border-blue-600 shadow-2xs' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                    <svg class="w-4 h-4 shrink-0 {{ $item['active'] ? 'text-blue-600' : $item['icon_color'] }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['path'] }}" />
                    </svg>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>
    </div>

    <div class="pt-4 mt-6 space-y-3">
        <div class="rounded-2xl bg-slate-50 border border-slate-200/80 p-3.5 text-center">
            <div class="text-xs font-extrabold text-slate-800 leading-snug">SMK Muhammadiyah 1<br>Sukoharjo</div>
            <div class="text-[11px] text-slate-500 mt-1">Portal Pemantauan Wali Murid</div>
        </div>

        <form method="POST" action="{{ route('logout') }}" class="m-0">
            @csrf
            <button type="submit" class="w-full flex items-center gap-3 px-3 py-2 rounded-xl text-slate-600 hover:bg-rose-50 hover:text-rose-600 text-xs font-semibold transition cursor-pointer">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</aside>

<!-- MOBILE DRAWER SIDEBAR -->
<div id="wali-mobile-drawer" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs md:hidden" onclick="if (event.target === this) this.classList.add('hidden')">
    <div class="w-72 max-w-[85vw] h-full bg-white p-5 shadow-2xl flex flex-col justify-between overflow-y-auto">
        <div>
            <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
                <div class="flex items-center gap-2.5">
                    <img src="{{ asset('images/logo-smk-mutuharjo.png') }}" alt="Logo SMK Mutuharjo" class="w-9 h-9 object-contain shrink-0">
                    <div>
                        <div class="text-sm font-extrabold text-slate-900 leading-tight">SMK MUTUHARJO</div>
                        <div class="text-[11px] font-semibold text-blue-600 leading-tight">E-Learning</div>
                    </div>
                </div>
                <button type="button" onclick="document.getElementById('wali-mobile-drawer').classList.add('hidden')" class="w-8 h-8 rounded-full hover:bg-slate-100 text-slate-500 font-bold cursor-pointer">✕</button>
            </div>

            <a href="{{ route('wali.profile') }}" class="w-full flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-sm transition mb-4">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                <span>Profil Saya</span>
            </a>

            @if (isset($linkedStudents) && $linkedStudents->count() > 1)
                <form method="GET" action="{{ url()->current() }}" class="mb-4">
                    <label for="mobile-child-switcher" class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 px-1 mb-1.5">Pilih Anak</label>
                    <select id="mobile-child-switcher" name="anak" onchange="this.form.submit()" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-bold text-slate-800">
                        @foreach ($linkedStudents as $childItem)
                            <option value="{{ $childItem->id }}" @selected($childItem->id === ($activeStudentId ?? null))>
                                {{ $childItem->name }} ({{ $childItem->class_name ?? '-' }})
                            </option>
                        @endforeach
                    </select>
                </form>
            @endif

            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400 px-3 mb-2">MENU UTAMA</div>
            <nav class="space-y-1">
                @foreach ($navItems as $item)
                    <a href="{{ route($item['route']) }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs transition {{ $item['active'] ? 'bg-blue-50 text-blue-600 font-semibold border-l-4 border-blue-600 shadow-2xs' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                        <svg class="w-4 h-4 shrink-0 {{ $item['active'] ? 'text-blue-600' : $item['icon_color'] }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['path'] }}" />
                        </svg>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>
        </div>

        <div class="pt-4 mt-6 space-y-3">
            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-3 py-2 rounded-xl text-slate-600 hover:bg-rose-50 hover:text-rose-600 text-xs font-semibold transition cursor-pointer">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    (function () {
        if (window.__WALI_SPA_INIT__) return;
        window.__WALI_SPA_INIT__ = true;

        var cache = (window.__WALI_PAGE_CACHE__ = window.__WALI_PAGE_CACHE__ || {});
        var parser = new DOMParser();

        function normalizeUrl(url) {
            try {
                var u = new URL(url, window.location.origin);
                return u.pathname + u.search;
            } catch (e) {
                return url;
            }
        }

        function updateSidebarActive(targetPath) {
            var cleanPath = targetPath.split('?')[0];
            document.querySelectorAll('aside nav a[href], #wali-mobile-drawer nav a[href]').forEach(function (a) {
                var aPath = normalizeUrl(a.getAttribute('href')).split('?')[0];
                var isMatch = aPath === cleanPath || (cleanPath === '/wali/ringkasan' && aPath === '/wali/dashboard');
                var svg = a.querySelector('svg');
                if (isMatch) {
                    a.className = 'flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs transition bg-blue-50 text-blue-600 font-semibold border-l-4 border-blue-600 shadow-2xs';
                    if (svg) svg.classList.add('text-blue-600');
                } else {
                    a.className = 'flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs transition text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium';
                    if (svg) svg.classList.remove('text-blue-600');
                }
            });
        }

        function applyDocumentHtml(html, targetUrl, pushState) {
            var doc = parser.parseFromString(html, 'text/html');
            var newMain = doc.querySelector('main');
            var curMain = document.querySelector('main');
            if (!newMain || !curMain) {
                window.location.href = targetUrl;
                return;
            }

            document.title = doc.title || document.title;
            document.body.className = doc.body.className;
            var outerWrap = document.querySelector('body > div');
            var newOuterWrap = doc.querySelector('body > div');
            if (outerWrap && newOuterWrap) {
                outerWrap.className = newOuterWrap.className;
            }
            var flexWrap = outerWrap ? outerWrap.firstElementChild : null;
            var newFlexWrap = newOuterWrap ? newOuterWrap.firstElementChild : null;
            if (flexWrap && newFlexWrap) {
                flexWrap.className = newFlexWrap.className;
            }

            curMain.replaceWith(newMain);

            // Execute scripts inside the swapped <main>
            newMain.querySelectorAll('script').forEach(function (oldScript) {
                var s = document.createElement('script');
                s.textContent = oldScript.textContent;
                oldScript.replaceWith(s);
            });

            if (pushState) {
                window.history.pushState({ waliSpa: true }, '', targetUrl);
            }
            updateSidebarActive(targetUrl);
            window.scrollTo({ top: 0, behavior: 'instant' });

            var drawer = document.getElementById('wali-mobile-drawer');
            if (drawer) drawer.classList.add('hidden');
        }

        function fetchPage(url) {
            var key = normalizeUrl(url);
            if (cache[key]) return Promise.resolve(cache[key]);
            return fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin'
            }).then(function (res) {
                if (!res.ok) throw new Error('HTTP ' + res.status);
                return res.text();
            }).then(function (html) {
                cache[key] = html;
                return html;
            });
        }

        function navigateTo(url, pushState) {
            var key = normalizeUrl(url);
            updateSidebarActive(key);
            if (cache[key]) {
                applyDocumentHtml(cache[key], url, pushState);
                return;
            }
            fetchPage(url).then(function (html) {
                applyDocumentHtml(html, url, pushState);
            }).catch(function () {
                window.location.href = url;
            });
        }

        document.addEventListener('click', function (e) {
            var link = e.target.closest('a[href]');
            if (!link || link.target === '_blank' || e.metaKey || e.ctrlKey || e.shiftKey) return;
            var href = link.getAttribute('href');
            if (!href || href.startsWith('#') || href.startsWith('mailto:') || href.startsWith('tel:')) return;

            var u = new URL(href, window.location.origin);
            if (u.origin !== window.location.origin) return;

            var allowed = ['/wali/dashboard', '/wali/ringkasan', '/wali/nilai-progres', '/wali/kehadiran-jadwal', '/wali/pengumuman', '/wali/bantuan'];
            if (allowed.indexOf(u.pathname) === -1) return;

            e.preventDefault();
            navigateTo(u.pathname + u.search, true);
        });

        window.addEventListener('popstate', function () {
            var cur = window.location.pathname + window.location.search;
            navigateTo(cur, false);
        });

        // Cache current page & prefetch all other 4 menu pages silently
        cache[normalizeUrl(window.location.href)] = '<!DOCTYPE html>' + document.documentElement.outerHTML;
        var prefetchUrls = [
            @json(route('wali.dashboard')),
            @json(route('wali.nilai')),
            @json(route('wali.jadwal-kehadiran')),
            @json(route('wali.pengumuman')),
            @json(route('wali.bantuan'))
        ];
        setTimeout(function () {
            prefetchUrls.forEach(function (u) {
                var key = normalizeUrl(u);
                if (!cache[key]) {
                    fetchPage(u).catch(function () {});
                }
            });
        }, 250);
    })();
</script>
