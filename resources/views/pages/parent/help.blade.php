<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Bantuan &amp; Kontak Sekolah - Portal Wali Murid</title>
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

            <main class="flex-1 flex flex-col gap-6 min-w-0 w-full">
                <!-- Header Banner (Tetap saat scroll + fade mask) -->
                <div class="sticky top-0 z-30 -mt-4 sm:-mt-6 md:-mt-8 pointer-events-none">
                    <div class="bg-slate-50 pt-4 sm:pt-6 md:pt-8 pb-1">
                        <div class="pointer-events-auto bg-gradient-to-r from-blue-50 via-sky-50/70 to-white border border-blue-100/80 rounded-2xl p-5 sm:p-7 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 shadow-xs">
                            <div>
                                <span class="bg-blue-100/80 border border-blue-200/80 text-blue-700 text-[11px] font-bold px-3 py-1 rounded-full inline-block mb-2">
                                    Portal Wali Murid &gt; Bantuan
                                </span>
                                <h1 class="text-2xl font-extrabold text-slate-900">Bantuan &amp; Kontak Wali Kelas</h1>
                                <p class="text-sm text-slate-600 mt-1">
                                    Kirim pesan ke Admin Sekolah atau lihat informasi kontak Wali Kelas untuk <span class="font-bold text-slate-800">{{ $studentName }}</span> ({{ $studentClass }}).
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="h-5 bg-gradient-to-b from-slate-50 via-slate-50/80 to-transparent"></div>
                </div>

                @if (session('success'))
                    <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-5 py-3.5 text-xs font-bold text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Form Tiket Bantuan -->
                    <section class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-xs">
                        <h2 class="text-base font-extrabold text-slate-900 pb-3 border-b border-slate-100 mb-4">Kirim Pesan ke Admin Sekolah</h2>
                        <form method="POST" action="{{ route('wali.bantuan.store') }}" class="space-y-4">
                            @csrf
                            <div>
                                <label for="category" class="block text-xs font-bold text-slate-700 mb-1.5">Kategori Bantuan</label>
                                <select id="category" name="category" required class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-xs font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="Akademik & Nilai">Akademik &amp; Nilai</option>
                                    <option value="Presensi & Jadwal">Presensi &amp; Jadwal</option>
                                    <option value="Akun & Tautan Anak">Akun &amp; Tautan Anak</option>
                                    <option value="Administrasi Sekolah">Administrasi Sekolah</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                            <div>
                                <label for="subject" class="block text-xs font-bold text-slate-700 mb-1.5">Subjek / Judul Pesan</label>
                                <input id="subject" type="text" name="subject" required maxlength="180" placeholder="Contoh: Konfirmasi izin sakit anak" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label for="message" class="block text-xs font-bold text-slate-700 mb-1.5">Isi Pesan</label>
                                <textarea id="message" name="message" rows="4" required maxlength="2000" placeholder="Tuliskan pertanyaan atau kendala Anda secara jelas..." class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                            </div>
                            <button type="submit" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-xs transition cursor-pointer">
                                Kirim Pesan Bantuan
                            </button>
                        </form>
                    </section>

                    <!-- Informasi Kontak Wali Kelas -->
                    <section class="lg:col-span-1 flex flex-col gap-6">
                        <div class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-xs space-y-4">
                            <h2 class="text-base font-extrabold text-slate-900 pb-3 border-b border-slate-100">Kontak Wali Kelas</h2>
                            <div class="space-y-2 text-xs">
                                <div class="flex justify-between gap-2">
                                    <span class="text-slate-500">Kelas Anak</span>
                                    <span class="font-bold text-blue-600">{{ $studentClass }}</span>
                                </div>
                                <div class="flex justify-between gap-2">
                                    <span class="text-slate-500">Wali Kelas</span>
                                    <span class="font-bold text-slate-900 text-right">{{ $homeroomTeacherName }}</span>
                                </div>
                                @if (!empty($homeroomTeacherEmail))
                                    <div class="flex justify-between gap-2">
                                        <span class="text-slate-500">Email</span>
                                        <span class="font-mono font-semibold text-slate-700 text-right">{{ $homeroomTeacherEmail }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Riwayat Tiket Saya -->
                        <div class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-xs space-y-3">
                            <h2 class="text-sm font-extrabold text-slate-900 pb-2 border-b border-slate-100">Riwayat Tiket Terakhir</h2>
                            @if ($tickets->isEmpty())
                                <p class="text-xs text-slate-500 py-3">Belum ada tiket bantuan yang dikirim.</p>
                            @else
                                <div class="space-y-2.5">
                                    @foreach ($tickets->take(5) as $t)
                                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80 space-y-1">
                                            <div class="flex items-center justify-between gap-2">
                                                <span class="font-mono text-[10px] font-bold text-slate-500">{{ $t->ticket_code }}</span>
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $t->status === 'closed' || $t->status === 'replied' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                                    {{ ucfirst($t->status) }}
                                                </span>
                                            </div>
                                            <div class="text-xs font-bold text-slate-800 truncate">{{ $t->subject }}</div>
                                            @if (!empty($t->admin_reply))
                                                <p class="text-[11px] text-emerald-700 bg-emerald-50 rounded-lg p-2 mt-1">Balasan Admin: {{ $t->admin_reply }}</p>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </section>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
