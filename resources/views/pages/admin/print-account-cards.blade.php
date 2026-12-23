<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Kartu Login — {{ $schoolName }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.min.js"></script>
    <style>
        * {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        @page {
            size: A4 portrait;
            margin: 8mm;
        }
        .login-card-sheet {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 290px));
            justify-content: start;
            gap: 12px;
        }
        .login-card {
            position: relative;
            width: 100%;
            aspect-ratio: 1580 / 995;
            overflow: hidden;
            border-radius: 8px;
            background: #ffffff;
            break-inside: avoid;
            page-break-inside: avoid;
            container-type: inline-size;
        }
        .login-card-bg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            pointer-events: none;
            user-select: none;
        }
        .card-val {
            position: absolute;
            left: 29.0%;
            right: 30.5%;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            font-size: 2.55cqw;
            font-weight: 700;
            color: #0b1e4d;
            line-height: 1.35;
            padding: 0.15cqw 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            transform: translateY(-50%);
        }
        .card-val-password {
            color: #0b46b5;
            font-family: 'Consolas', 'Courier New', monospace;
            font-size: 2.50cqw;
            font-weight: 700;
            letter-spacing: 0.02em;
        }
        .card-val-url {
            font-size: 2.25cqw;
            font-weight: 600;
            color: #1e3a8a;
        }
        .card-qr {
            position: absolute;
            left: 81.5%;
            top: 41.5%;
            width: 21%;
            aspect-ratio: 1 / 1;
            transform: translateX(-50%);
            background: #ffffff;
            padding: 1%;
            border-radius: 1.5cqw;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 0 1px rgba(15, 23, 42, 0.08);
        }
        .card-qr svg, .card-qr img {
            width: 100% !important;
            height: 100% !important;
            display: block;
        }
        @media (max-width: 640px) {
            .login-card-sheet { grid-template-columns: 1fr; }
        }
        @media print {
            .no-print { display: none !important; }
            body { background: #ffffff !important; padding: 0 !important; margin: 0 !important; }
            .print-wrap { max-width: none !important; width: 100% !important; }
            .login-card-sheet {
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 4mm !important;
            }
            .login-card {
                box-shadow: none !important;
                outline: 0.5pt dashed #94a3b8;
                outline-offset: 1mm;
            }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-900 font-sans pt-20 pb-8 px-4 sm:px-5">
    <!-- Toolbar Fixed Full-Width Non-Print -->
    <header class="no-print fixed top-0 inset-x-0 z-50 bg-white/95 backdrop-blur-md border-b border-slate-200 shadow-sm px-4 sm:px-6 py-3 flex flex-wrap items-center justify-between gap-3">
        <!-- Kiri: Tombol Kembali + Judul -->
        <div class="flex items-center gap-3 min-w-0">
            <a href="/admin/dashboard?menu=akun" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold inline-flex items-center gap-1.5 shrink-0 transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
                <span>Kembali</span>
            </a>
            <div class="h-6 w-px bg-slate-200 hidden sm:block"></div>
            <div class="min-w-0">
                <h1 class="text-sm font-extrabold text-slate-900 truncate">Cetak Kartu Login {{ $roleLabel }}</h1>
                <p class="text-[11px] text-slate-500 truncate">
                    Total <b>{{ count($accounts) }}</b> kartu siap potong (8 kartu/halaman A4 • QR Code otomatis ke login)
                    @if (!empty($selectedClassName))
                        • Kelas: <b>{{ $selectedClassName }}</b>
                    @endif
                </p>
            </div>
        </div>

        <!-- Kanan: Filter Kelas + Tombol Cetak -->
        <div class="flex flex-wrap items-center gap-2 shrink-0">
            @if ($role === 'siswa' && !empty($classes))
                <select
                    onchange="window.location.href='/admin/akun/cetak-kartu?role=siswa' + (this.value !== 'all' ? '&class_id=' + this.value : '')"
                    class="px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs font-semibold text-slate-700 hover:border-blue-300 focus:border-blue-500 focus:outline-none cursor-pointer"
                >
                    <option value="all" {{ ($selectedClassId ?? 'all') === 'all' ? 'selected' : '' }}>Semua Kelas</option>
                    @foreach ($classes as $cls)
                        <option value="{{ $cls['id'] }}" {{ (string) ($selectedClassId ?? '') === (string) $cls['id'] ? 'selected' : '' }}>
                            {{ $cls['name'] }}
                        </option>
                    @endforeach
                </select>
            @endif
            <button onclick="window.print()" class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-sm inline-flex items-center gap-1.5 cursor-pointer transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2M6 14h12v8H6v-8z" />
                </svg>
                <span>Print / Save as PDF</span>
            </button>
        </div>
    </header>

    <!-- Printable A4 Sheet -->
    <div class="print-wrap w-full">
        @if (count($accounts) === 0)
            <div class="bg-white border border-dashed border-slate-300 rounded-2xl p-10 text-center text-sm text-slate-500">
                Tidak ada akun yang cocok dengan filter cetak kartu.
            </div>
        @else
            <div class="login-card-sheet">
                @foreach ($accounts as $acc)
                    @php
                        $templateUrl = $role === 'guru'
                            ? '/media/template-kartu-login-guru'
                            : ($role === 'wali' ? '/media/template-kartu-login-wali' : '/media/template-kartu-login');
                    @endphp
                    <div class="login-card shadow-md">
                        <img src="{{ $templateUrl }}" alt="Template Kartu Login" class="login-card-bg" />

                        @if ($role === 'siswa')
                            <!-- Data Akun Siswa Presisi Sejajar di Kanan Tanda ':' -->
                            <div class="card-val" style="top: 43.60%;">
                                {{ $acc['nisn'] ?? '-' }}
                            </div>
                            <div class="card-val" style="top: 50.20%;">
                                {{ $acc['name'] }}
                            </div>
                            <div class="card-val" style="top: 56.90%;">
                                {{ $acc['class_name'] ?? '-' }}
                            </div>
                            <div class="card-val card-val-url" style="top: 63.60%;">
                                {{ $loginUrl }}
                            </div>
                            <div class="card-val" style="top: 70.30%;">
                                {{ $acc['username'] }}
                            </div>
                            <div class="card-val card-val-password" style="top: 76.80%;">
                                {{ !empty($acc['plain_password']) ? $acc['plain_password'] : '(Belum tercatat)' }}
                            </div>
                        @else
                            <!-- Data Akun Guru / Wali Murid Presisi Sejajar di Kanan Tanda ':' -->
                            <div class="card-val" style="top: 46.80%;">
                                {{ $acc['name'] }}
                            </div>
                            <div class="card-val card-val-url" style="top: 54.50%;">
                                {{ $loginUrl }}
                            </div>
                            <div class="card-val" style="top: 62.35%;">
                                {{ $acc['username'] }}
                            </div>
                            <div class="card-val card-val-password" style="top: 69.85%;">
                                {{ !empty($acc['plain_password']) ? $acc['plain_password'] : '(Belum tercatat)' }}
                            </div>
                        @endif

                        <!-- QR Code Otomatis di Atas 'SCAN UNTUK LOGIN' -->
                        <div class="card-qr" data-qr-url="{{ $loginUrl }}"></div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <script>
        (function renderAllQrCodes() {
            if (typeof window.qrcode !== 'function') return;
            document.querySelectorAll('.card-qr[data-qr-url]').forEach(function (box) {
                var url = box.getAttribute('data-qr-url') || window.location.origin + '/login';
                var qr = window.qrcode(0, 'M');
                qr.addData(url);
                qr.make();
                box.innerHTML = qr.createSvgTag({ cellSize: 4, margin: 1 });
            });
        })();
    </script>
</body>
</html>
