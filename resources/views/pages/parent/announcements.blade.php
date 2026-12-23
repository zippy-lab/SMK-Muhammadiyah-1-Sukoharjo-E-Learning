<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pengumuman Sekolah - Portal Wali Murid</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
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
</head>
@php
    $categoryBadgeMap = [
        'Akademik' => 'bg-blue-50 text-blue-700 border-blue-200',
        'Kegiatan Sekolah' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'Administrasi' => 'bg-amber-50 text-amber-700 border-amber-200',
        'Penting' => 'bg-rose-50 text-rose-700 border-rose-200',
    ];
@endphp
<body class="bg-slate-50 font-sans antialiased text-slate-800 min-h-screen overflow-x-clip">
    <div class="min-h-screen bg-slate-50 p-4 sm:p-6 md:p-8 flex flex-col">
        <div class="max-w-7xl mx-auto w-full flex flex-col md:flex-row gap-6 items-start flex-1">

            @include('pages.parent.partials.sidebar')

            <main class="flex-1 flex flex-col gap-6 min-w-0 w-full">
                <!-- Header Banner (Tetap saat scroll + fade mask) -->
                <div class="sticky top-0 z-30 -mt-4 sm:-mt-6 md:-mt-8 pointer-events-none">
                    <div class="bg-slate-50 pt-4 sm:pt-6 md:pt-8 pb-1">
                        <div class="pointer-events-auto bg-gradient-to-r from-blue-50 via-sky-50/70 to-white border border-blue-100/80 rounded-2xl p-5 sm:p-7 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 shadow-xs">
                            <div>
                                <span class="bg-blue-100/80 border border-blue-200/80 text-blue-700 text-[11px] font-bold px-3 py-1 rounded-full inline-block mb-2">
                                    Portal Wali Murid &gt; Pengumuman Sekolah
                                </span>
                                <h1 class="text-2xl font-extrabold text-slate-900">Pengumuman Sekolah</h1>
                                <p class="text-sm text-slate-600 mt-1">
                                    Informasi resmi sekolah untuk wali murid dan kelas <span class="font-bold text-slate-800">{{ $studentClass }}</span>.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="h-5 bg-gradient-to-b from-slate-50 via-slate-50/80 to-transparent"></div>
                </div>

                <!-- Filter Kategori -->
                <div class="flex flex-wrap items-center gap-2">
                    @foreach ($allowedCategories as $cat)
                        <a href="{{ route('wali.pengumuman', ['kategori' => $cat]) }}" class="px-4 py-2 rounded-xl text-xs font-bold border transition {{ $selectedCategory === $cat ? 'bg-blue-600 text-white border-blue-600 shadow-xs' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
                            {{ $cat }}
                        </a>
                    @endforeach
                </div>

                <!-- Daftar Pengumuman -->
                <section class="space-y-4">
                    @if ($announcements->isEmpty())
                        <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center shadow-xs">
                            <p class="text-sm font-bold text-slate-700">Belum ada pengumuman pada kategori "{{ $selectedCategory }}".</p>
                            <p class="text-xs text-slate-500 mt-1">Pengumuman yang dipublikasikan oleh Admin Sekolah akan tampil otomatis di halaman ini.</p>
                        </div>
                    @else
                        @foreach ($announcements as $ann)
                            @php
                                $cat = $ann->category ?? 'Akademik';
                                $catClass = $categoryBadgeMap[$cat] ?? 'bg-slate-100 text-slate-700 border-slate-200';
                                $pubDate = !empty($ann->published_at) ? \Illuminate\Support\Carbon::parse($ann->published_at)->translatedFormat('d F Y') : \Illuminate\Support\Carbon::parse($ann->created_at)->translatedFormat('d F Y');
                            @endphp
                            <article class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-xs space-y-3">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex items-center gap-2">
                                        <span class="px-2.5 py-0.5 rounded-full border text-[11px] font-bold {{ $catClass }}">{{ $cat }}</span>
                                        @if (!empty($ann->is_pinned))
                                            <span class="px-2.5 py-0.5 rounded-full bg-indigo-50 text-indigo-700 border border-indigo-200 text-[11px] font-bold">Disematkan</span>
                                        @endif
                                    </div>
                                    <span class="text-xs text-slate-400 font-medium">{{ $pubDate }}</span>
                                </div>
                                <h2 class="text-lg font-extrabold text-slate-900">{{ $ann->title }}</h2>
                                <div class="text-sm text-slate-600 leading-relaxed whitespace-pre-line">{{ strip_tags((string) $ann->content) }}</div>
                            </article>
                        @endforeach
                    @endif
                </section>
            </main>
        </div>
    </div>
</body>
</html>
