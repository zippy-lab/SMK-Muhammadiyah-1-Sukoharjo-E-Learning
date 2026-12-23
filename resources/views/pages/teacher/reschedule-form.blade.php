<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Ajukan Jadwal Pengganti - SMK Mutuharjo E-Learning</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'] }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased min-h-screen overflow-x-hidden">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 py-6 space-y-6">
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-xs font-semibold text-slate-500">
            <a href="/guru/jadwal-mengajar" class="inline-flex items-center gap-1.5 text-blue-600 hover:text-blue-700 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" strokeWidth="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
                <span>Jadwal Mengajar</span>
            </a>
            <span class="text-slate-400">&gt;</span>
            <span class="text-slate-800 font-bold">Ajukan Jadwal Pengganti</span>
        </nav>

        <!-- Header -->
        <div class="bg-white rounded-3xl border border-slate-200/80 p-5 sm:p-6 shadow-xs space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-blue-50 text-blue-700 border border-blue-200/70">
                        {{ $schedule->class_name ?? '-' }} • {{ $schedule->subject_name ?? '-' }}
                    </span>
                    <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-2">Ajukan Jadwal Pengganti</h1>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">
                        Pilih tanggal dan jam pengganti baru. Sistem otomatis memeriksa bentrok jadwal kelas maupun jadwal mengajar Anda.
                    </p>
                </div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold shrink-0 self-start">
                    1 Sesi Tatap Muka
                </span>
            </div>

            <!-- Kartu Ringkasan Jadwal Asli (Read-Only) -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 bg-slate-50/90 border border-slate-200/80 rounded-2xl p-4 text-xs">
                <div>
                    <p class="text-[10px] uppercase tracking-wider font-bold text-slate-400">Guru Pengampu</p>
                    <p class="font-bold text-slate-800 mt-0.5">{{ $schedule->teacher_name ?? $teacher->name }}</p>
                </div>
                <div>
                    <p class="text-[10px] uppercase tracking-wider font-bold text-slate-400">Kelas &amp; Mata Pelajaran</p>
                    <p class="font-bold text-slate-800 mt-0.5">{{ $schedule->class_name ?? '-' }} • {{ $schedule->subject_name ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-[10px] uppercase tracking-wider font-bold text-slate-400">Hari &amp; Jam Reguler</p>
                    <p class="font-bold text-blue-700 mt-0.5">
                        {{ $schedule->day_of_week }}, {{ substr((string) $schedule->start_time, 0, 5) }} - {{ substr((string) $schedule->end_time, 0, 5) }} WIB
                    </p>
                </div>
            </div>
        </div>

        <!-- Alert Toast Inline -->
        <div id="form-feedback" class="hidden rounded-2xl px-4 py-3 text-xs font-semibold border"></div>

        <!-- Form Pengajuan -->
        <form id="reschedule-form" class="bg-white rounded-3xl border border-slate-200/80 p-5 sm:p-6 shadow-xs space-y-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div>
                    <label for="original_date" class="block font-bold text-slate-700 mb-1.5">Tanggal Pertemuan yang Diganti *</label>
                    <input
                        id="original_date"
                        name="original_date"
                        type="date"
                        value="{{ $defaultOriginalDate }}"
                        required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-800 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    />
                </div>
                <div>
                    <label for="replacement_date" class="block font-bold text-slate-700 mb-1.5">Tanggal Pengganti Baru *</label>
                    <input
                        id="replacement_date"
                        name="replacement_date"
                        type="date"
                        value="{{ $defaultReplacementDate }}"
                        required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-slate-800 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    />
                </div>
                <div>
                    <label for="replacement_start_time" class="block font-bold text-slate-700 mb-1.5">Jam Mulai Pengganti *</label>
                    <input
                        id="replacement_start_time"
                        name="replacement_start_time"
                        type="time"
                        value="{{ substr((string) $schedule->start_time, 0, 5) }}"
                        required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-slate-800 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    />
                </div>
                <div>
                    <label for="replacement_end_time" class="block font-bold text-slate-700 mb-1.5">Jam Selesai Pengganti *</label>
                    <input
                        id="replacement_end_time"
                        name="replacement_end_time"
                        type="time"
                        value="{{ substr((string) $schedule->end_time, 0, 5) }}"
                        required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-slate-800 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    />
                </div>
            </div>

            <!-- Validasi Bentrok Real-Time -->
            <div id="conflict-box" class="hidden rounded-2xl border border-amber-200 bg-amber-50/90 px-4 py-3 text-xs text-amber-900 space-y-1">
                <div class="flex items-center gap-2 font-bold text-amber-800">
                    <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" strokeWidth="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <span>Terdeteksi Bentrok Jadwal</span>
                </div>
                <ul id="conflict-list" class="list-disc pl-5 space-y-0.5 text-[11px] text-amber-800"></ul>
            </div>

            <!-- Kategori Alasan -->
            <div class="text-xs">
                <label class="block font-bold text-slate-700 mb-2">Kategori Alasan *</label>
                <div class="flex flex-wrap gap-2">
                    @foreach ($reasonCategories as $idx => $cat)
                        <label class="cursor-pointer">
                            <input type="radio" name="reason_category" value="{{ $cat }}" class="peer sr-only" {{ $idx === 0 ? 'checked' : '' }} />
                            <span class="inline-flex items-center px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-slate-700 font-semibold transition peer-checked:bg-blue-600 peer-checked:text-white peer-checked:border-blue-600 hover:bg-slate-50">
                                {{ $cat }}
                            </span>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Catatan -->
            <div class="text-xs">
                <label for="notes" class="block font-bold text-slate-700 mb-1.5">Catatan untuk Admin / Siswa (Opsional)</label>
                <textarea
                    id="notes"
                    name="notes"
                    rows="3"
                    placeholder="Contoh: Materi lanjutan praktikum atau arahan tugas mandiri untuk siswa..."
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-slate-800 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                ></textarea>
            </div>

            <!-- Tombol Aksi -->
            <div class="flex flex-col-reverse sm:flex-row sm:items-center justify-end gap-2.5 pt-3 border-t border-slate-100">
                <a
                    href="/guru/jadwal-mengajar"
                    class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold text-center transition"
                >
                    Batal
                </a>
                <button
                    id="submit-btn"
                    type="submit"
                    class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 disabled:bg-slate-300 disabled:cursor-not-allowed text-white text-xs font-bold shadow-sm shadow-blue-600/20 transition cursor-pointer"
                >
                    Kirim Pengajuan
                </button>
            </div>
        </form>

        <!-- Riwayat Pengajuan Saya -->
        <div class="bg-white rounded-3xl border border-slate-200/80 p-5 sm:p-6 shadow-xs space-y-4">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">Riwayat Pengajuan Saya</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Pantau status persetujuan Admin Sekolah dan catatan tindak lanjut.</p>
                </div>
            </div>

            <div class="w-full overflow-x-auto rounded-xl border border-slate-200/80">
                <table class="w-full text-left border-collapse text-xs min-w-[680px]">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-[10px] uppercase tracking-wider text-slate-500 font-bold">
                            <th class="px-4 py-3">Kelas &amp; Mapel</th>
                            <th class="px-4 py-3">Jadwal Asli</th>
                            <th class="px-4 py-3">Jadwal Pengganti</th>
                            <th class="px-4 py-3">Alasan</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3">Catatan Admin</th>
                        </tr>
                    </thead>
                    <tbody id="history-tbody" class="divide-y divide-slate-100">
                        @forelse ($history as $item)
                            @php
                                $badgeClass = match ($item['status']) {
                                    'approved' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'rejected' => 'bg-rose-50 text-rose-700 border-rose-200',
                                    default => 'bg-amber-50 text-amber-800 border-amber-200',
                                };
                                $statusLabel = match ($item['status']) {
                                    'approved' => 'Disetujui',
                                    'rejected' => 'Ditolak',
                                    default => 'Menunggu',
                                };
                            @endphp
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-4 py-3 font-bold text-slate-800">{{ $item['class_name'] }} • {{ $item['subject_name'] }}</td>
                                <td class="px-4 py-3 text-slate-600 tabular-nums">{{ $item['original_date'] }}<br><span class="text-[11px] text-slate-400">{{ $item['original_time'] }} WIB</span></td>
                                <td class="px-4 py-3 text-slate-800 font-semibold tabular-nums">{{ $item['replacement_date'] }}<br><span class="text-[11px] text-blue-600">{{ $item['replacement_time'] }} WIB</span></td>
                                <td class="px-4 py-3 text-slate-600">{{ $item['reason_category'] }}</td>
                                <td class="px-4 py-3 text-center">
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $badgeClass }}">{{ $statusLabel }}</span>
                                </td>
                                <td class="px-4 py-3 text-slate-600">{{ $item['admin_note'] ?: '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-slate-400">Belum ada pengajuan jadwal pengganti.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const scheduleId = {{ (int) $schedule->id }};
            const repDate = document.getElementById('replacement_date');
            const repStart = document.getElementById('replacement_start_time');
            const repEnd = document.getElementById('replacement_end_time');
            const conflictBox = document.getElementById('conflict-box');
            const conflictList = document.getElementById('conflict-list');
            const submitBtn = document.getElementById('submit-btn');
            const form = document.getElementById('reschedule-form');
            const feedback = document.getElementById('form-feedback');
            const historyTbody = document.getElementById('history-tbody');

            let hasConflict = false;
            let conflictTimer = null;

            const esc = (v) => String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');

            async function runConflictCheck() {
                if (!repDate.value || !repStart.value || !repEnd.value) return;
                try {
                    const res = await fetch('/guru/jadwal-mengajar/cek-bentrok', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrf },
                        body: JSON.stringify({
                            class_schedule_id: scheduleId,
                            replacement_date: repDate.value,
                            replacement_start_time: repStart.value,
                            replacement_end_time: repEnd.value,
                        }),
                    });
                    const json = await res.json();
                    hasConflict = Boolean(json.conflict);
                    if (hasConflict && Array.isArray(json.messages) && json.messages.length > 0) {
                        conflictList.innerHTML = json.messages.map((m) => `<li>${esc(m)}</li>`).join('');
                        conflictBox.classList.remove('hidden');
                    } else {
                        conflictList.innerHTML = '';
                        conflictBox.classList.add('hidden');
                    }
                    submitBtn.disabled = hasConflict;
                } catch (err) {
                    console.error(err);
                }
            }

            [repDate, repStart, repEnd].forEach((el) => {
                el.addEventListener('change', () => {
                    clearTimeout(conflictTimer);
                    conflictTimer = setTimeout(runConflictCheck, 150);
                });
            });
            runConflictCheck();

            function renderHistory(rows) {
                if (!Array.isArray(rows) || rows.length === 0) {
                    historyTbody.innerHTML = '<tr><td colspan="6" class="px-4 py-8 text-center text-slate-400">Belum ada pengajuan jadwal pengganti.</td></tr>';
                    return;
                }
                historyTbody.innerHTML = rows.map((item) => {
                    const badge = item.status === 'approved'
                        ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
                        : item.status === 'rejected'
                            ? 'bg-rose-50 text-rose-700 border-rose-200'
                            : 'bg-amber-50 text-amber-800 border-amber-200';
                    const label = item.status === 'approved' ? 'Disetujui' : item.status === 'rejected' ? 'Ditolak' : 'Menunggu';
                    return `
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3 font-bold text-slate-800">${esc(item.class_name)} • ${esc(item.subject_name)}</td>
                            <td class="px-4 py-3 text-slate-600 tabular-nums">${esc(item.original_date)}<br><span class="text-[11px] text-slate-400">${esc(item.original_time)} WIB</span></td>
                            <td class="px-4 py-3 text-slate-800 font-semibold tabular-nums">${esc(item.replacement_date)}<br><span class="text-[11px] text-blue-600">${esc(item.replacement_time)} WIB</span></td>
                            <td class="px-4 py-3 text-slate-600">${esc(item.reason_category)}</td>
                            <td class="px-4 py-3 text-center"><span class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-bold border ${badge}">${label}</span></td>
                            <td class="px-4 py-3 text-slate-600">${esc(item.admin_note || '-')}</td>
                        </tr>
                    `;
                }).join('');
            }

            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                if (hasConflict) return;
                submitBtn.disabled = true;
                submitBtn.textContent = 'Mengirim...';
                feedback.classList.add('hidden');

                const fd = new FormData(form);
                try {
                    const res = await fetch(`/guru/jadwal-mengajar/${scheduleId}/ajukan-pengganti`, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrf },
                        body: JSON.stringify({
                            original_date: fd.get('original_date'),
                            replacement_date: fd.get('replacement_date'),
                            replacement_start_time: fd.get('replacement_start_time'),
                            replacement_end_time: fd.get('replacement_end_time'),
                            reason_category: fd.get('reason_category'),
                            notes: fd.get('notes'),
                        }),
                    });
                    const json = await res.json();
                    if (!res.ok || !json.success) {
                        feedback.className = 'rounded-2xl px-4 py-3 text-xs font-semibold border bg-rose-50 border-rose-200 text-rose-800';
                        feedback.textContent = json.message || 'Gagal mengirim pengajuan.';
                        feedback.classList.remove('hidden');
                        return;
                    }
                    feedback.className = 'rounded-2xl px-4 py-3 text-xs font-semibold border bg-emerald-50 border-emerald-200 text-emerald-800';
                    feedback.textContent = json.message;
                    feedback.classList.remove('hidden');
                    if (Array.isArray(json.history)) {
                        renderHistory(json.history);
                    }
                } catch (err) {
                    feedback.className = 'rounded-2xl px-4 py-3 text-xs font-semibold border bg-rose-50 border-rose-200 text-rose-800';
                    feedback.textContent = 'Terjadi kesalahan jaringan.';
                    feedback.classList.remove('hidden');
                } finally {
                    submitBtn.disabled = hasConflict;
                    submitBtn.textContent = 'Kirim Pengajuan';
                }
            });
        })();
    </script>
</body>
</html>
