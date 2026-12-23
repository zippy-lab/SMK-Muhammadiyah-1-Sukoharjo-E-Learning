<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Nilai &amp; Progres Anak - Portal Wali Murid</title>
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
<body class="bg-slate-50 font-sans antialiased text-slate-800 min-h-screen md:h-screen md:overflow-hidden overflow-x-clip">
    <div class="min-h-screen md:h-screen bg-slate-50 p-4 sm:p-6 md:p-8 flex flex-col">
        <div class="max-w-7xl mx-auto w-full flex flex-col md:flex-row gap-6 items-start flex-1 md:min-h-0">

            @include('pages.parent.partials.sidebar')

            <main class="flex-1 flex flex-col gap-4 min-w-0 w-full md:h-full md:min-h-0">
                <!-- Header Banner + Tab Toolbar (Tetap di atas) -->
                <div class="shrink-0 space-y-4">
                    <div class="bg-gradient-to-r from-blue-50 via-sky-50/70 to-white border border-blue-100/80 rounded-2xl p-5 sm:p-7 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 shadow-xs">
                        <div>
                            <span class="bg-blue-100/80 border border-blue-200/80 text-blue-700 text-[11px] font-bold px-3 py-1 rounded-full inline-block mb-2">
                                Portal Wali Murid &gt; Nilai &amp; Progres
                            </span>
                            <h1 class="text-2xl font-extrabold text-slate-900">Nilai &amp; Progres Belajar</h1>
                            <p class="text-sm text-slate-600 mt-1">
                                Pantau ringkasan KKM per mata pelajaran, riwayat kuis, dan tugas <span class="font-bold text-slate-800">{{ $studentName }}</span> ({{ $studentClass }}).
                            </p>
                        </div>
                        <span class="px-3.5 py-1.5 rounded-full bg-white border border-slate-200 text-xs font-bold text-slate-700 shadow-2xs shrink-0">
                            NISN: {{ $studentNisn }}
                        </span>
                    </div>

                    <!-- Toolbar Tab + Dropdown Filter Mapel -->
                    <div class="bg-white rounded-2xl border border-slate-200/80 px-5 sm:px-6 py-4 shadow-xs flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                        <div class="flex flex-wrap items-center gap-2" role="tablist">
                            <button type="button" data-tab="ringkasan" onclick="switchGradesTab('ringkasan')" class="grades-tab-btn px-4 py-2 rounded-xl text-xs font-bold transition cursor-pointer bg-blue-600 text-white shadow-xs">
                                Ringkasan per Mapel
                            </button>
                            <button type="button" data-tab="kuis" onclick="switchGradesTab('kuis')" class="grades-tab-btn px-4 py-2 rounded-xl text-xs font-bold transition cursor-pointer bg-slate-100 text-slate-600 hover:bg-slate-200/70">
                                Riwayat Kuis
                            </button>
                            <button type="button" data-tab="tugas" onclick="switchGradesTab('tugas')" class="grades-tab-btn px-4 py-2 rounded-xl text-xs font-bold transition cursor-pointer bg-slate-100 text-slate-600 hover:bg-slate-200/70">
                                Riwayat Tugas
                            </button>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            <label for="subject-filter" class="text-xs font-bold text-slate-500">Filter Mapel:</label>
                            <select id="subject-filter" onchange="onSubjectFilterChange(this.value)" class="rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 cursor-pointer">
                                <option value="">Semua Mata Pelajaran</option>
                                @foreach ($subjectOptions as $subjOpt)
                                    <option value="{{ $subjOpt }}">{{ $subjOpt }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Kontainer Isi Tabel (Scroll internal di sisi kanan kartu + Pagination tetap di bawah) -->
                <section class="bg-white rounded-2xl border border-slate-200/80 shadow-xs flex flex-col flex-1 md:min-h-0 overflow-hidden">

                    <!-- TAB 1: Ringkasan per Mapel -->
                    <div id="tab-panel-ringkasan" class="grades-tab-panel flex-1 md:min-h-0 md:overflow-y-auto px-5 sm:px-6 pb-5 sm:pb-6 overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs min-w-[600px]">
                            <thead class="sticky top-0 z-10 bg-white shadow-[inset_0_-1px_0_#e2e8f0]">
                                <tr class="text-slate-500 uppercase text-[10px] tracking-wider">
                                    <th class="pt-5 pb-3.5 px-3">Mata Pelajaran</th>
                                    <th class="pt-5 pb-3.5 px-3">Progres Materi (%)</th>
                                    <th class="pt-5 pb-3.5 px-3">Rata-Rata Kuis</th>
                                    <th class="pt-5 pb-3.5 px-3">Rata-Rata Tugas</th>
                                    <th class="pt-5 pb-3.5 px-3 text-right">Status</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-ringkasan" class="divide-y divide-slate-100"></tbody>
                        </table>
                        <div id="empty-ringkasan" class="hidden py-10 text-center">
                            <p class="text-sm font-bold text-slate-700">Belum ada ringkasan mata pelajaran.</p>
                            <p class="text-xs text-slate-500 mt-1">Data nilai dan progres materi akan tampil otomatis setelah anak mengikuti pembelajaran.</p>
                        </div>
                    </div>

                    <!-- TAB 2: Riwayat Kuis (Grouped + Pagination 8/halaman) -->
                    <div id="tab-panel-kuis" class="grades-tab-panel hidden flex-1 md:min-h-0 flex flex-col">
                        <div class="flex-1 md:min-h-0 md:overflow-y-auto px-5 sm:px-6 pb-5 sm:pb-6 overflow-x-auto">
                            <table class="w-full text-left border-collapse text-xs min-w-[600px]">
                                <thead class="sticky top-0 z-10 bg-white shadow-[inset_0_-1px_0_#e2e8f0]">
                                    <tr class="text-slate-500 uppercase text-[10px] tracking-wider">
                                        <th class="pt-5 pb-3.5 px-3">Judul Kuis</th>
                                        <th class="pt-5 pb-3.5 px-3">Mata Pelajaran</th>
                                        <th class="pt-5 pb-3.5 px-3">Percobaan</th>
                                        <th class="pt-5 pb-3.5 px-3">Nilai Terbaik</th>
                                        <th class="pt-5 pb-3.5 px-3 text-right">Status</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody-kuis" class="divide-y divide-slate-100"></tbody>
                            </table>
                            <div id="empty-kuis" class="hidden py-10 text-center">
                                <p class="text-sm font-bold text-slate-700">Belum ada riwayat pengerjaan kuis.</p>
                                <p class="text-xs text-slate-500 mt-1">Riwayat nilai kuis akan tampil di sini (dikelompokkan per kuis).</p>
                            </div>
                        </div>
                        <div id="pagination-kuis" class="shrink-0 px-5 sm:px-6 py-3.5 border-t border-slate-100 bg-white flex flex-wrap items-center justify-between gap-3 text-xs"></div>
                    </div>

                    <!-- TAB 3: Riwayat Tugas (Friendly Indonesian + Pagination 8/halaman) -->
                    <div id="tab-panel-tugas" class="grades-tab-panel hidden flex-1 md:min-h-0 flex flex-col">
                        <div class="flex-1 md:min-h-0 md:overflow-y-auto px-5 sm:px-6 pb-5 sm:pb-6 overflow-x-auto">
                            <table class="w-full text-left border-collapse text-xs min-w-[600px]">
                                <thead class="sticky top-0 z-10 bg-white shadow-[inset_0_-1px_0_#e2e8f0]">
                                    <tr class="text-slate-500 uppercase text-[10px] tracking-wider">
                                        <th class="pt-5 pb-3.5 px-3">Judul Tugas</th>
                                        <th class="pt-5 pb-3.5 px-3">Mata Pelajaran &amp; Status</th>
                                        <th class="pt-5 pb-3.5 px-3">Tanggal</th>
                                        <th class="pt-5 pb-3.5 px-3 text-right">Nilai</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody-tugas" class="divide-y divide-slate-100"></tbody>
                            </table>
                            <div id="empty-tugas" class="hidden py-10 text-center">
                                <p class="text-sm font-bold text-slate-700">Belum ada riwayat pengumpulan tugas.</p>
                                <p class="text-xs text-slate-500 mt-1">Tugas yang dikumpulkan oleh siswa akan tampil otomatis di sini.</p>
                            </div>
                        </div>
                        <div id="pagination-tugas" class="shrink-0 px-5 sm:px-6 py-3.5 border-t border-slate-100 bg-white flex flex-wrap items-center justify-between gap-3 text-xs"></div>
                    </div>
                </section>

                <script>
                    (function () {
                        var SUMMARY_DATA = @json($subjectSummaries);
                        var QUIZ_DATA = @json($groupedQuizzes);
                        var TASK_DATA = @json($taskItems);
                        var PER_PAGE = 8;

                        var activeTab = 'ringkasan';
                        var selectedSubject = '';
                        var quizPage = 1;
                        var taskPage = 1;

                        function esc(str) {
                            return String(str ?? '')
                                .replace(/&/g, '&amp;')
                                .replace(/</g, '&lt;')
                                .replace(/>/g, '&gt;')
                                .replace(/"/g, '&quot;');
                        }

                        window.switchGradesTab = function (tab) {
                            activeTab = tab;
                            document.querySelectorAll('.grades-tab-btn').forEach(function (btn) {
                                var isSelected = btn.getAttribute('data-tab') === tab;
                                btn.className = isSelected
                                    ? 'grades-tab-btn px-4 py-2 rounded-xl text-xs font-bold transition cursor-pointer bg-blue-600 text-white shadow-xs'
                                    : 'grades-tab-btn px-4 py-2 rounded-xl text-xs font-bold transition cursor-pointer bg-slate-100 text-slate-600 hover:bg-slate-200/70';
                            });
                            document.querySelectorAll('.grades-tab-panel').forEach(function (panel) {
                                panel.classList.add('hidden');
                            });
                            var activePanel = document.getElementById('tab-panel-' + tab);
                            if (activePanel) activePanel.classList.remove('hidden');
                        };

                        window.onSubjectFilterChange = function (val) {
                            selectedSubject = val;
                            quizPage = 1;
                            taskPage = 1;
                            renderAll();
                        };

                        function renderSummary() {
                            var rows = selectedSubject ? SUMMARY_DATA.filter(function (r) { return r.subject === selectedSubject; }) : SUMMARY_DATA;
                            var tbody = document.getElementById('tbody-ringkasan');
                            var empty = document.getElementById('empty-ringkasan');
                            if (!tbody || !empty) return;

                            if (rows.length === 0) {
                                tbody.innerHTML = '';
                                empty.classList.remove('hidden');
                                return;
                            }
                            empty.classList.add('hidden');

                            tbody.innerHTML = rows.map(function (r) {
                                var pct = r.progress_pct !== null ? r.progress_pct : null;
                                var pctHtml = pct !== null
                                    ? '<div class="flex items-center gap-2.5 max-w-[180px]"><div class="flex-1 h-2 rounded-full bg-slate-200 overflow-hidden"><div class="h-full rounded-full bg-blue-600" style="width:' + pct + '%"></div></div><span class="font-mono font-bold text-slate-700 w-9 text-right">' + pct + '%</span></div>'
                                    : '<span class="text-slate-400">-</span>';

                                var statusBadge = r.status === 'Tuntas'
                                    ? '<span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-bold">Tuntas</span>'
                                    : r.status === 'Remedial'
                                        ? '<span class="px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 border border-amber-200 text-[11px] font-bold">Remedial</span>'
                                        : '<span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 border border-slate-200 text-[11px] font-bold">Belum Dinilai</span>';

                                return '<tr class="hover:bg-slate-50/70">' +
                                    '<td class="py-3.5 px-3 font-bold text-slate-900">' + esc(r.subject) + '</td>' +
                                    '<td class="py-3.5 px-3">' + pctHtml + '</td>' +
                                    '<td class="py-3.5 px-3 font-mono font-bold text-slate-800">' + (r.quiz_avg !== null ? r.quiz_avg : '-') + '</td>' +
                                    '<td class="py-3.5 px-3 font-mono font-bold text-slate-800">' + (r.task_avg !== null ? r.task_avg : '-') + '</td>' +
                                    '<td class="py-3.5 px-3 text-right">' + statusBadge + '</td>' +
                                '</tr>';
                            }).join('');
                        }

                        function buildPagination(containerId, total, page, onPageChangeFn) {
                            var el = document.getElementById(containerId);
                            if (!el) return;
                            if (total === 0) {
                                el.innerHTML = '';
                                return;
                            }
                            var totalPages = Math.max(1, Math.ceil(total / PER_PAGE));
                            var start = (page - 1) * PER_PAGE + 1;
                            var end = Math.min(total, page * PER_PAGE);

                            el.innerHTML =
                                '<span class="text-slate-500 font-medium">Menampilkan <span class="font-bold text-slate-800">' + start + '&ndash;' + end + '</span> dari <span class="font-bold text-slate-800">' + total + '</span> data</span>' +
                                '<div class="flex items-center gap-2">' +
                                    '<button type="button" ' + (page <= 1 ? 'disabled' : '') + ' onclick="' + onPageChangeFn + '(' + (page - 1) + ')" class="px-3 py-1.5 rounded-xl border border-slate-200 font-bold text-xs ' + (page <= 1 ? 'text-slate-300 bg-slate-50 cursor-not-allowed' : 'text-slate-700 bg-white hover:bg-slate-50 cursor-pointer') + '">Sebelumnya</button>' +
                                    '<span class="font-mono text-[11px] font-bold text-slate-600 px-1">Hal ' + page + '/' + totalPages + '</span>' +
                                    '<button type="button" ' + (page >= totalPages ? 'disabled' : '') + ' onclick="' + onPageChangeFn + '(' + (page + 1) + ')" class="px-3 py-1.5 rounded-xl border border-slate-200 font-bold text-xs ' + (page >= totalPages ? 'text-slate-300 bg-slate-50 cursor-not-allowed' : 'text-slate-700 bg-white hover:bg-slate-50 cursor-pointer') + '">Berikutnya</button>' +
                                '</div>';
                        }

                        window.setQuizPage = function (p) {
                            quizPage = p;
                            renderQuizzes();
                        };

                        window.setTaskPage = function (p) {
                            taskPage = p;
                            renderTasks();
                        };

                        function renderQuizzes() {
                            var rows = selectedSubject ? QUIZ_DATA.filter(function (r) { return r.subject === selectedSubject; }) : QUIZ_DATA;
                            var tbody = document.getElementById('tbody-kuis');
                            var empty = document.getElementById('empty-kuis');
                            if (!tbody || !empty) return;

                            if (rows.length === 0) {
                                tbody.innerHTML = '';
                                empty.classList.remove('hidden');
                                buildPagination('pagination-kuis', 0, 1, 'setQuizPage');
                                return;
                            }
                            empty.classList.add('hidden');

                            var slice = rows.slice((quizPage - 1) * PER_PAGE, quizPage * PER_PAGE);
                            tbody.innerHTML = slice.map(function (q) {
                                var statusBadge = q.status === 'Tuntas'
                                    ? '<span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-bold">Tuntas</span>'
                                    : q.status === 'Remedial'
                                        ? '<span class="px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 border border-amber-200 text-[11px] font-bold">Remedial</span>'
                                        : '<span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 border border-slate-200 text-[11px] font-bold">Menunggu Nilai</span>';

                                return '<tr class="hover:bg-slate-50/70">' +
                                    '<td class="py-3.5 px-3"><div class="font-bold text-slate-900">' + esc(q.title) + '</div><div class="text-[11px] text-slate-400 mt-0.5">' + esc(q.date_label) + '</div></td>' +
                                    '<td class="py-3.5 px-3 font-semibold text-slate-700">' + esc(q.subject) + '</td>' +
                                    '<td class="py-3.5 px-3"><span class="px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 border border-blue-100 text-[11px] font-bold">' + q.attempts_count + 'x percobaan</span></td>' +
                                    '<td class="py-3.5 px-3 font-mono text-sm font-extrabold text-slate-900">' + (q.score !== null ? q.score : '-') + '</td>' +
                                    '<td class="py-3.5 px-3 text-right">' + statusBadge + '</td>' +
                                '</tr>';
                            }).join('');

                            buildPagination('pagination-kuis', rows.length, quizPage, 'setQuizPage');
                        }

                        function renderTasks() {
                            var rows = selectedSubject ? TASK_DATA.filter(function (r) { return r.subject === selectedSubject; }) : TASK_DATA;
                            var tbody = document.getElementById('tbody-tugas');
                            var empty = document.getElementById('empty-tugas');
                            if (!tbody || !empty) return;

                            if (rows.length === 0) {
                                tbody.innerHTML = '';
                                empty.classList.remove('hidden');
                                buildPagination('pagination-tugas', 0, 1, 'setTaskPage');
                                return;
                            }
                            empty.classList.add('hidden');

                            var slice = rows.slice((taskPage - 1) * PER_PAGE, taskPage * PER_PAGE);
                            tbody.innerHTML = slice.map(function (t) {
                                var badgeCls = t.badge_tone === 'graded'
                                    ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
                                    : t.badge_tone === 'late'
                                        ? 'bg-amber-50 text-amber-700 border-amber-200'
                                        : 'bg-blue-50 text-blue-700 border-blue-200';

                                return '<tr class="hover:bg-slate-50/70">' +
                                    '<td class="py-3.5 px-3"><div class="font-bold text-slate-900">' + esc(t.title) + '</div>' + (t.feedback ? '<div class="text-[11px] text-slate-500 mt-0.5">Catatan: ' + esc(t.feedback) + '</div>' : '') + '</td>' +
                                    '<td class="py-3.5 px-3"><span class="inline-flex items-center px-2.5 py-1 rounded-full border text-[11px] font-bold ' + badgeCls + '">' + esc(t.subtitle) + '</span></td>' +
                                    '<td class="py-3.5 px-3 text-slate-500 font-medium">' + esc(t.date_label) + '</td>' +
                                    '<td class="py-3.5 px-3 text-right font-mono text-sm font-extrabold text-slate-900">' + (t.score !== null ? t.score : '-') + '</td>' +
                                '</tr>';
                            }).join('');

                            buildPagination('pagination-tugas', rows.length, taskPage, 'setTaskPage');
                        }

                        function renderAll() {
                            renderSummary();
                            renderQuizzes();
                            renderTasks();
                        }

                        renderAll();
                    })();
                </script>
            </main>
        </div>
    </div>
</body>
</html>
