<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kehadiran &amp; Jadwal - Portal Wali Murid</title>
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
<body class="bg-slate-50 font-sans antialiased text-slate-800 min-h-screen overflow-x-clip">
    <div class="min-h-screen bg-slate-50 p-4 sm:p-6 md:p-8 flex flex-col">
        <div class="max-w-7xl mx-auto w-full flex flex-col md:flex-row gap-6 items-start flex-1">

            @include('pages.parent.partials.sidebar')

            <main class="flex-1 flex flex-col gap-4 min-w-0 w-full">
                <!-- Header Banner + Tab Pilihan Utama (Tetap saat scroll + fade mask) -->
                <div class="sticky top-0 z-30 -mt-4 sm:-mt-6 md:-mt-8 pointer-events-none">
                    <div class="bg-slate-50 pt-4 sm:pt-6 md:pt-8 pb-1 space-y-4 pointer-events-auto">
                        <div class="bg-gradient-to-r from-blue-50 via-sky-50/70 to-white border border-blue-100/80 rounded-2xl p-5 sm:p-7 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 shadow-xs">
                            <div>
                                <span class="bg-blue-100/80 border border-blue-200/80 text-blue-700 text-[11px] font-bold px-3 py-1 rounded-full inline-block mb-2">
                                    Portal Wali Murid &gt; Kehadiran &amp; Jadwal
                                </span>
                                <h1 class="text-2xl font-extrabold text-slate-900">Kehadiran &amp; Jadwal Pelajaran</h1>
                                <p class="text-sm text-slate-600 mt-1">
                                    Jadwal mingguan dan rekap presensi bulanan untuk <span class="font-bold text-slate-800">{{ $studentName }}</span> ({{ $studentClass }}).
                                </p>
                            </div>
                            <span class="px-3.5 py-1.5 rounded-full bg-white border border-slate-200 text-xs font-bold text-slate-700 shadow-2xs shrink-0">
                                Wali Kelas: {{ $homeroomTeacherName }}
                            </span>
                        </div>

                        <!-- Menu Pilihan: Jadwal | Rekap Kehadiran -->
                        <div class="bg-white rounded-2xl border border-slate-200/80 px-5 sm:px-6 py-3.5 shadow-xs flex flex-wrap items-center justify-between gap-3">
                            <div class="flex flex-wrap items-center gap-2" role="tablist">
                                <button type="button" id="main-tab-jadwal" onclick="switchMainAttTab('jadwal')" class="px-4 py-2 rounded-xl text-xs font-bold transition cursor-pointer bg-blue-600 text-white shadow-xs">
                                    Jadwal Pelajaran
                                </button>
                                <button type="button" id="main-tab-rekap" onclick="switchMainAttTab('rekap')" class="px-4 py-2 rounded-xl text-xs font-bold transition cursor-pointer bg-slate-100 text-slate-600 hover:bg-slate-200/70">
                                    Rekap Kehadiran
                                </button>
                            </div>
                            <span class="text-xs font-medium text-slate-500">
                                Kelas <strong class="text-slate-800">{{ $studentClass }}</strong>
                            </span>
                        </div>
                    </div>
                    <div class="h-4 bg-gradient-to-b from-slate-50 via-slate-50/80 to-transparent"></div>
                </div>

                <!-- Jadwal Pelajaran Mingguan -->
                <section id="att-section-jadwal" class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-xs -mt-2">
                    <div class="pb-4 border-b border-slate-100 mb-4 flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h2 class="text-base font-extrabold text-slate-900">Jadwal Pelajaran Mingguan ({{ $studentClass }})</h2>
                            <p class="text-xs text-slate-500 mt-0.5">Menampilkan jadwal reguler serta badge apabila ada jadwal pengganti yang disetujui.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach ($daysOrder as $dayName)
                            @php $daySlots = $weeklySchedules->get($dayName, collect()); @endphp
                            <div class="rounded-2xl border border-slate-200 bg-slate-50/40 p-4 flex flex-col gap-3">
                                <div class="flex items-center justify-between border-b border-slate-200/80 pb-2">
                                    <h3 class="text-sm font-extrabold text-slate-900">{{ $dayName }}</h3>
                                    <span class="text-[11px] font-bold text-slate-500">{{ $daySlots->count() }} Mapel</span>
                                </div>

                                @if ($daySlots->isEmpty())
                                    <p class="text-xs text-slate-400 py-4 text-center">Belum ada jadwal.</p>
                                @else
                                    <div class="space-y-2.5">
                                        @foreach ($daySlots as $slot)
                                            @php
                                                $reschedule = $approvedReschedules->get($slot->id);
                                                $startShort = substr((string) $slot->start_time, 0, 5);
                                                $endShort = substr((string) $slot->end_time, 0, 5);
                                            @endphp
                                            <div class="p-3 rounded-xl bg-white border border-slate-200/80 space-y-1">
                                                <div class="flex items-center justify-between gap-2">
                                                    <span class="font-mono text-[11px] font-bold text-blue-700 bg-blue-50 px-2 py-0.5 rounded-md">
                                                        {{ $startShort }} - {{ $endShort }}
                                                    </span>
                                                    @if ($reschedule)
                                                        <span class="px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200 text-[10px] font-bold">
                                                            Jadwal Pengganti
                                                        </span>
                                                    @endif
                                                </div>
                                                <div class="text-xs font-bold text-slate-900">{{ $slot->subject_name ?? 'Mata Pelajaran' }}</div>
                                                <div class="text-[11px] text-slate-500">{{ $slot->teacher_name ?? 'Guru Pengampu' }}</div>
                                                @if ($reschedule)
                                                    <div class="text-[10px] text-amber-700 bg-amber-50/70 rounded-lg px-2 py-1 mt-1">
                                                        Pengganti: {{ \Illuminate\Support\Carbon::parse($reschedule->replacement_date)->translatedFormat('d M Y') }}
                                                        ({{ substr((string) $reschedule->replacement_start_time, 0, 5) }} - {{ substr((string) $reschedule->replacement_end_time, 0, 5) }})
                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </section>

                <!-- Rekap Presensi (Harian & Per Mapel) -->
                <section id="att-section-rekap" class="hidden bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-xs space-y-5 -mt-2">
                    <!-- Header + Mode Switcher (Harian | Mapel) + Reset -->
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 pb-4 border-b border-slate-100">
                        <div>
                            <h2 class="text-base font-extrabold text-slate-900">Rekap Presensi Bulanan</h2>
                            <p class="text-xs text-slate-500 mt-0.5">Pantau riwayat kehadiran harian maupun rekap per mata pelajaran.</p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <div class="inline-flex rounded-xl bg-slate-100 p-1">
                                <button type="button" id="att-tab-harian" onclick="switchAttMode('harian')" class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer bg-white text-blue-600 shadow-xs">
                                    Harian
                                </button>
                                <button type="button" id="att-tab-mapel" onclick="switchAttMode('mapel')" class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer text-slate-600 hover:text-slate-900">
                                    Mapel
                                </button>
                            </div>
                            <button type="button" onclick="resetAttFilters()" class="px-3 py-1.5 rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-bold transition cursor-pointer">
                                &times; Reset
                            </button>
                        </div>
                    </div>

                    <!-- Filter Bar: Pilih Bulan, Mata Pelajaran, Cari Guru / Mapel -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label for="att-filter-month" class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Pilih Bulan</label>
                            <select id="att-filter-month" onchange="applyAttFilters()" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Semua Bulan</option>
                                @foreach ($attendanceMonths as $m)
                                    <option value="{{ $m['value'] }}" @selected($selectedMonth === $m['value'])>{{ $m['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="att-filter-subject" class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Mata Pelajaran</label>
                            <select id="att-filter-subject" onchange="applyAttFilters()" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Semua Mapel</option>
                                @foreach ($attendanceSubjects as $subjName)
                                    <option value="{{ $subjName }}">{{ $subjName }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="att-filter-search" class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Cari Guru / Mapel</label>
                            <input id="att-filter-search" type="text" oninput="applyAttFilters()" placeholder="Cari nama guru atau mapel..." class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>

                    <!-- 4 Kartu Rekap Status (Desain tetap bersih seperti gambar 1) -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <div class="p-4 rounded-2xl bg-emerald-50/70 border border-emerald-200/80">
                            <p class="text-xs font-bold text-emerald-700">Hadir</p>
                            <p id="att-count-hadir" class="text-2xl font-extrabold text-emerald-900 mt-1">0</p>
                        </div>
                        <div class="p-4 rounded-2xl bg-blue-50/70 border border-blue-200/80">
                            <p class="text-xs font-bold text-blue-700">Izin</p>
                            <p id="att-count-izin" class="text-2xl font-extrabold text-blue-900 mt-1">0</p>
                        </div>
                        <div class="p-4 rounded-2xl bg-amber-50/70 border border-amber-200/80">
                            <p class="text-xs font-bold text-amber-700">Sakit</p>
                            <p id="att-count-sakit" class="text-2xl font-extrabold text-amber-900 mt-1">0</p>
                        </div>
                        <div class="p-4 rounded-2xl bg-rose-50/70 border border-rose-200/80">
                            <p class="text-xs font-bold text-rose-700">Alpha</p>
                            <p id="att-count-alpha" class="text-2xl font-extrabold text-rose-900 mt-1">0</p>
                        </div>
                    </div>

                    <!-- Panel Harian (Dikelompokkan per Tanggal) -->
                    <div id="att-panel-harian" class="space-y-3"></div>

                    <!-- Panel Rekap Per Mata Pelajaran -->
                    <div id="att-panel-mapel" class="hidden space-y-3">
                        <div class="flex items-center justify-between">
                            <h3 class="text-sm font-extrabold text-slate-900">Rekap Per Mata Pelajaran</h3>
                            <span id="att-mapel-badge" class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-bold">0 Mapel</span>
                        </div>
                        <div class="overflow-x-auto rounded-2xl border border-slate-200/80">
                            <table class="w-full text-left border-collapse text-xs min-w-[620px]">
                                <thead>
                                    <tr class="border-b border-slate-200 bg-slate-50/70 text-slate-500 uppercase text-[10px] tracking-wider">
                                        <th class="py-3 px-3 w-10">#</th>
                                        <th class="py-3 px-3">Mata Pelajaran</th>
                                        <th class="py-3 px-3 text-center">Total</th>
                                        <th class="py-3 px-3 text-center bg-emerald-50/70 text-emerald-700">H</th>
                                        <th class="py-3 px-3 text-center bg-blue-50/70 text-blue-700">I</th>
                                        <th class="py-3 px-3 text-center bg-purple-50/70 text-purple-700">S</th>
                                        <th class="py-3 px-3 text-center bg-rose-50/70 text-rose-700">A</th>
                                        <th class="py-3 px-3 text-center bg-amber-50/70 text-amber-700">B</th>
                                        <th class="py-3 px-3 text-right">% Hadir</th>
                                    </tr>
                                </thead>
                                <tbody id="att-tbody-mapel" class="divide-y divide-slate-100"></tbody>
                            </table>
                        </div>
                    </div>

                    <div id="att-empty-state" class="hidden py-8 text-center">
                        <p class="text-sm font-bold text-slate-700">Belum ada catatan presensi yang sesuai filter.</p>
                        <p class="text-xs text-slate-500 mt-1">Ubah filter bulan/mapel atau klik Reset untuk melihat semua riwayat presensi.</p>
                    </div>
                </section>

                <script>
                    (function () {
                        var ATT_DATA = @json($attendanceItems);
                        var attMode = 'harian';

                        function esc(str) {
                            return String(str ?? '')
                                .replace(/&/g, '&amp;')
                                .replace(/</g, '&lt;')
                                .replace(/>/g, '&gt;')
                                .replace(/"/g, '&quot;');
                        }

                        window.switchAttMode = function (mode) {
                            attMode = mode;
                            var btnH = document.getElementById('att-tab-harian');
                            var btnM = document.getElementById('att-tab-mapel');
                            var panH = document.getElementById('att-panel-harian');
                            var panM = document.getElementById('att-panel-mapel');
                            if (!btnH || !btnM || !panH || !panM) return;

                            if (mode === 'harian') {
                                btnH.className = 'px-3.5 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer bg-white text-blue-600 shadow-xs';
                                btnM.className = 'px-3.5 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer text-slate-600 hover:text-slate-900';
                                panH.classList.remove('hidden');
                                panM.classList.add('hidden');
                            } else {
                                btnM.className = 'px-3.5 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer bg-white text-blue-600 shadow-xs';
                                btnH.className = 'px-3.5 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer text-slate-600 hover:text-slate-900';
                                panM.classList.remove('hidden');
                                panH.classList.add('hidden');
                            }
                        };

                        window.resetAttFilters = function () {
                            var m = document.getElementById('att-filter-month');
                            var s = document.getElementById('att-filter-subject');
                            var q = document.getElementById('att-filter-search');
                            if (m) m.value = '';
                            if (s) s.value = '';
                            if (q) q.value = '';
                            window.switchMainAttTab = function (tab) {
                            var btnJ = document.getElementById('main-tab-jadwal');
                            var btnR = document.getElementById('main-tab-rekap');
                            var secJ = document.getElementById('att-section-jadwal');
                            var secR = document.getElementById('att-section-rekap');
                            if (!btnJ || !btnR || !secJ || !secR) return;

                            if (tab === 'jadwal') {
                                btnJ.className = 'px-4 py-2 rounded-xl text-xs font-bold transition cursor-pointer bg-blue-600 text-white shadow-xs';
                                btnR.className = 'px-4 py-2 rounded-xl text-xs font-bold transition cursor-pointer bg-slate-100 text-slate-600 hover:bg-slate-200/70';
                                secJ.classList.remove('hidden');
                                secR.classList.add('hidden');
                            } else {
                                btnR.className = 'px-4 py-2 rounded-xl text-xs font-bold transition cursor-pointer bg-blue-600 text-white shadow-xs';
                                btnJ.className = 'px-4 py-2 rounded-xl text-xs font-bold transition cursor-pointer bg-slate-100 text-slate-600 hover:bg-slate-200/70';
                                secR.classList.remove('hidden');
                                secJ.classList.add('hidden');
                            }
                        };

                        applyAttFilters();
                        };

                        window.applyAttFilters = function () {
                            var monthVal = (document.getElementById('att-filter-month') || {}).value || '';
                            var subjVal = (document.getElementById('att-filter-subject') || {}).value || '';
                            var searchVal = ((document.getElementById('att-filter-search') || {}).value || '').toLowerCase().trim();

                            var filtered = ATT_DATA.filter(function (item) {
                                if (monthVal && item.month !== monthVal) return false;
                                if (subjVal && item.subject !== subjVal) return false;
                                if (searchVal) {
                                    var hay = (item.subject + ' ' + item.teacher + ' ' + item.note).toLowerCase();
                                    if (hay.indexOf(searchVal) === -1) return false;
                                }
                                return true;
                            });

                            var counts = { hadir: 0, izin: 0, sakit: 0, alpha: 0 };
                            filtered.forEach(function (it) {
                                if (counts[it.status_key] !== undefined) counts[it.status_key]++;
                                else if (it.status_key === 'bolos') counts.alpha++;
                            });

                            document.getElementById('att-count-hadir').textContent = counts.hadir;
                            document.getElementById('att-count-izin').textContent = counts.izin;
                            document.getElementById('att-count-sakit').textContent = counts.sakit;
                            document.getElementById('att-count-alpha').textContent = counts.alpha;

                            var emptyEl = document.getElementById('att-empty-state');
                            var panH = document.getElementById('att-panel-harian');
                            var tbodyM = document.getElementById('att-tbody-mapel');
                            var badgeM = document.getElementById('att-mapel-badge');

                            if (filtered.length === 0) {
                                panH.innerHTML = '';
                                tbodyM.innerHTML = '';
                                badgeM.textContent = '0 Mapel';
                                emptyEl.classList.remove('hidden');
                                return;
                            }
                            emptyEl.classList.add('hidden');

                            // Render Harian (dikelompokkan per tanggal)
                            var byDate = {};
                            var dateOrder = [];
                            filtered.forEach(function (it) {
                                if (!byDate[it.date]) {
                                    byDate[it.date] = { label: it.date_label, items: [], hadir: 0 };
                                    dateOrder.push(it.date);
                                }
                                byDate[it.date].items.push(it);
                                if (it.status_key === 'hadir') byDate[it.date].hadir++;
                            });

                            panH.innerHTML = dateOrder.map(function (dKey) {
                                var grp = byDate[dKey];
                                var rowsHtml = grp.items.map(function (it) {
                                    var stCls = it.status_key === 'hadir'
                                        ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
                                        : it.status_key === 'izin'
                                            ? 'bg-blue-50 text-blue-700 border-blue-200'
                                            : it.status_key === 'sakit'
                                                ? 'bg-amber-50 text-amber-700 border-amber-200'
                                                : 'bg-rose-50 text-rose-700 border-rose-200';

                                    return '<div class="py-3 px-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">' +
                                        '<div class="min-w-0">' +
                                            '<div class="flex flex-wrap items-center gap-2">' +
                                                '<span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-[10px] font-bold">' + esc(it.session_label) + '</span>' +
                                                '<span class="text-xs font-extrabold text-slate-900">' + esc(it.subject) + '</span>' +
                                            '</div>' +
                                            '<p class="text-[11px] text-slate-500 mt-1">Guru: ' + esc(it.teacher) + (it.note ? ' &bull; ' + esc(it.note) : '') + '</p>' +
                                        '</div>' +
                                        '<span class="inline-flex items-center px-2.5 py-1 rounded-full border text-[11px] font-bold self-start sm:self-auto shrink-0 ' + stCls + '">' + esc(it.status) + '</span>' +
                                    '</div>';
                                }).join('');

                                return '<div class="rounded-2xl border border-slate-200/80 overflow-hidden bg-white">' +
                                    '<div class="px-4 py-2.5 bg-slate-50/80 border-b border-slate-100 flex items-center justify-between gap-2">' +
                                        '<span class="text-xs font-extrabold text-slate-800">' + esc(grp.label) + '</span>' +
                                        '<span class="text-[11px] font-bold text-emerald-600">&check; ' + grp.hadir + ' Hadir</span>' +
                                    '</div>' +
                                    '<div class="divide-y divide-slate-100">' + rowsHtml + '</div>' +
                                '</div>';
                            }).join('');

                            // Render Mapel (Rekap Per Mata Pelajaran)
                            var bySubj = {};
                            filtered.forEach(function (it) {
                                if (!bySubj[it.subject]) {
                                    bySubj[it.subject] = { subject: it.subject, teacher: it.teacher, total: 0, h: 0, i: 0, s: 0, a: 0, b: 0 };
                                }
                                var row = bySubj[it.subject];
                                row.total++;
                                if (it.status_key === 'hadir') row.h++;
                                else if (it.status_key === 'izin') row.i++;
                                else if (it.status_key === 'sakit') row.s++;
                                else if (it.status_key === 'bolos') row.b++;
                                else row.a++;
                            });

                            var subjList = Object.values(bySubj).sort(function (a, b) { return a.subject.localeCompare(b.subject); });
                            badgeM.textContent = subjList.length + ' Mapel';

                            tbodyM.innerHTML = subjList.map(function (r, idx) {
                                var pct = r.total > 0 ? Math.round((r.h / r.total) * 100) : 0;
                                return '<tr class="hover:bg-slate-50/70">' +
                                    '<td class="py-3 px-3 font-mono text-slate-400 font-bold">' + (idx + 1) + '</td>' +
                                    '<td class="py-3 px-3"><div class="font-bold text-slate-900">' + esc(r.subject) + '</div><div class="text-[11px] text-slate-500">' + esc(r.teacher) + '</div></td>' +
                                    '<td class="py-3 px-3 text-center font-mono font-bold text-slate-800">' + r.total + '</td>' +
                                    '<td class="py-3 px-3 text-center font-mono font-bold text-emerald-700 bg-emerald-50/40">' + r.h + '</td>' +
                                    '<td class="py-3 px-3 text-center font-mono font-bold text-blue-700 bg-blue-50/40">' + r.i + '</td>' +
                                    '<td class="py-3 px-3 text-center font-mono font-bold text-purple-700 bg-purple-50/40">' + r.s + '</td>' +
                                    '<td class="py-3 px-3 text-center font-mono font-bold text-rose-700 bg-rose-50/40">' + r.a + '</td>' +
                                    '<td class="py-3 px-3 text-center font-mono font-bold text-amber-700 bg-amber-50/40">' + r.b + '</td>' +
                                    '<td class="py-3 px-3 text-right font-mono font-extrabold text-emerald-600">' + pct + '%</td>' +
                                '</tr>';
                            }).join('');
                        };

                        window.switchMainAttTab = function (tab) {
                            var btnJ = document.getElementById('main-tab-jadwal');
                            var btnR = document.getElementById('main-tab-rekap');
                            var secJ = document.getElementById('att-section-jadwal');
                            var secR = document.getElementById('att-section-rekap');
                            if (!btnJ || !btnR || !secJ || !secR) return;

                            if (tab === 'jadwal') {
                                btnJ.className = 'px-4 py-2 rounded-xl text-xs font-bold transition cursor-pointer bg-blue-600 text-white shadow-xs';
                                btnR.className = 'px-4 py-2 rounded-xl text-xs font-bold transition cursor-pointer bg-slate-100 text-slate-600 hover:bg-slate-200/70';
                                secJ.classList.remove('hidden');
                                secR.classList.add('hidden');
                            } else {
                                btnR.className = 'px-4 py-2 rounded-xl text-xs font-bold transition cursor-pointer bg-blue-600 text-white shadow-xs';
                                btnJ.className = 'px-4 py-2 rounded-xl text-xs font-bold transition cursor-pointer bg-slate-100 text-slate-600 hover:bg-slate-200/70';
                                secR.classList.remove('hidden');
                                secJ.classList.add('hidden');
                            }
                        };

                        applyAttFilters();
                    })();
                </script>
            </main>
        </div>
    </div>
</body>
</html>
