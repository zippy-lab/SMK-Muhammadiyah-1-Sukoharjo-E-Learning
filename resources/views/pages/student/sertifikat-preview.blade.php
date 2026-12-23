<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sertifikat Kompetensi - {{ $certificate->nama_siswa }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- jsPDF for direct PDF compilation -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

    <style>
        @media print {
            html, body {
                background: white !important;
                padding: 0 !important;
                margin: 0 !important;
                width: 100% !important;
                height: 100% !important;
                min-height: 0 !important;
                overflow: hidden !important;
                display: block !important;
            }
            .no-print {
                display: none !important;
            }
            main {
                padding: 0 !important;
                margin: 0 !important;
                width: 100% !important;
                height: 100vh !important;
                overflow: hidden !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
            }
            .print-certificate-wrapper {
                box-shadow: none !important;
                border: none !important;
                padding: 0 !important;
                margin: 0 !important;
                max-width: 100% !important;
                width: 100% !important;
                height: 100vh !important;
                max-height: 100vh !important;
                border-radius: 0 !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }
            .print-certificate-wrapper img {
                width: 100% !important;
                height: 100% !important;
                max-width: 100% !important;
                max-height: 100vh !important;
                object-fit: contain !important;
                border-radius: 0 !important;
            }
            @page {
                size: A4 landscape;
                margin: 0;
            }
        }
    </style>
    @include('partials.animations')
</head>
<body class="bg-gradient-to-br from-slate-100 via-blue-50/40 to-slate-100 min-h-screen text-slate-800 font-sans antialiased flex flex-col justify-between relative overflow-x-clip">

    <!-- Ambient Studio Glow -->
    <div class="no-print pointer-events-none fixed inset-0 overflow-hidden -z-10">
        <div class="absolute -top-32 left-1/4 w-96 h-96 bg-blue-200/35 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-emerald-200/25 rounded-full blur-3xl"></div>
    </div>

    <!-- Top Action Bar (Sticky & Full Width) -->
    <header class="no-print sticky top-0 z-40 w-full bg-white/95 backdrop-blur-md border-b border-slate-200/80 shadow-xs">
        <div class="w-full px-4 sm:px-8 py-3 flex flex-col sm:flex-row items-center justify-between gap-3">
        <div class="flex items-center gap-3 w-full sm:w-auto justify-between sm:justify-start">
            <button
                type="button"
                onclick="(function(){ if (window.history.length > 1 && document.referrer && document.referrer.indexOf(window.location.origin) === 0) { window.history.back(); } else { const p = new URLSearchParams(window.location.search).get('from'); window.location.href = p === 'riwayat' ? '{{ route('profile') }}#riwayat' : '{{ route('profile') }}#portofolio'; } })()"
                class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-bold text-slate-700 hover:text-slate-900 bg-slate-100 hover:bg-slate-200/80 rounded-xl transition cursor-pointer"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>Kembali</span>
            </button>
            <div class="hidden sm:flex items-center gap-2.5 border-l border-slate-200 pl-3">
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    Terverifikasi
                </span>
                <div>
                    <span class="text-[10px] text-slate-400 uppercase tracking-wider font-semibold block leading-none">Kode Sertifikat</span>
                    <span class="text-xs font-mono font-bold text-slate-800">{{ $certificate->kode_sertifikat }}</span>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-2 w-full sm:w-auto justify-end flex-wrap">
            <!-- Kontrol Zoom & Fit Layar -->
            <div class="hidden sm:flex items-center gap-1 bg-slate-100/90 border border-slate-200 rounded-xl px-1.5 py-1 mr-1">
                <button
                    id="btnZoomOut"
                    type="button"
                    title="Perkecil"
                    class="w-7 h-7 rounded-lg hover:bg-white text-slate-600 hover:text-slate-900 flex items-center justify-center font-bold text-sm transition cursor-pointer"
                >
                    &minus;
                </button>
                <button
                    id="btnZoomReset"
                    type="button"
                    title="Reset Zoom 100%"
                    class="px-2 py-1 rounded-lg bg-white text-slate-800 font-mono text-xs font-bold border border-slate-200/80 shadow-2xs min-w-[52px] text-center cursor-pointer"
                >
                    100%
                </button>
                <button
                    id="btnZoomIn"
                    type="button"
                    title="Perbesar"
                    class="w-7 h-7 rounded-lg hover:bg-white text-slate-600 hover:text-slate-900 flex items-center justify-center font-bold text-sm transition cursor-pointer"
                >
                    +
                </button>
                <span class="w-px h-4 bg-slate-300 mx-1"></span>
                <button
                    id="btnFitToggle"
                    type="button"
                    title="Sesuaikan Halaman (Fit to Page)"
                    class="w-7 h-7 rounded-lg hover:bg-white text-slate-600 hover:text-blue-600 flex items-center justify-center transition cursor-pointer"
                >
                    <svg id="iconFitPage" class="w-4 h-4" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                        <rect x="5" y="3" width="14" height="18" rx="2" />
                        <path strokeLinecap="round" strokeLinejoin="round" d="M12 7l-2.5 2.5h5L12 7zm0 10l2.5-2.5h-5L12 17z" />
                    </svg>
                    <svg id="iconFitWidth" class="w-4 h-4 hidden" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                        <rect x="3" y="5" width="18" height="14" rx="2" />
                        <path strokeLinecap="round" strokeLinejoin="round" d="M7 12l2.5-2.5v5L7 12zm10 0l-2.5-2.5v5L17 12z" />
                    </svg>
                </button>
            </div>

            <!-- Unduh PNG Berkualitas Tinggi -->
            <a 
                href="{{ route('siswa.sertifikat.unduh-png', $certificate->kode_sertifikat) }}" 
                download
                class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition shadow-xs flex items-center gap-2 cursor-pointer"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span>Unduh Gambar (PNG)</span>
            </a>

            <!-- Unduh PDF A4 Tajam -->
            <button 
                id="btnDownloadPdf" 
                type="button" 
                class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold transition shadow-xs flex items-center gap-2 cursor-pointer"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span>Unduh Sertifikat (PDF)</span>
            </button>

            <!-- Cetak Langsung -->
            <button 
                onclick="window.print()" 
                type="button" 
                class="px-3 py-2.5 bg-white hover:bg-slate-50 text-slate-700 hover:text-slate-900 rounded-xl text-xs font-semibold transition border border-slate-200 shadow-2xs cursor-pointer hidden md:flex items-center gap-1.5" 
                title="Cetak Langsung"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                <span>Cetak</span>
            </button>
        </div>
        </div>
    </header>

    <!-- Certificate Container (Exact 3:2 Aspect Ratio matching 3072x2048, Full Uncropped) -->
    <main class="w-full flex items-center justify-center flex-1 my-auto py-6 px-4 sm:px-6 overflow-auto">
        <div 
            id="certificateTarget" 
            class="print-certificate-wrapper relative w-full max-w-[1040px] bg-white p-2 sm:p-3 rounded-2xl shadow-[0_20px_50px_-12px_rgba(15,23,42,0.16)] border border-slate-200/90 select-none transition-all duration-200"
        >
            <!-- Layer 1: High-Definition Server Rendered Canvas Image -->
            <img 
                id="certHdImage"
                src="{{ route('siswa.sertifikat.image', $certificate->kode_sertifikat) }}" 
                alt="Sertifikat Resmi SMK Mutuharjo" 
                class="w-full h-auto object-contain block rounded-lg"
            />
        </div>
    </main>

    <!-- Footer Help -->
    <footer class="no-print max-w-[1040px] w-full mx-auto text-center pb-6 px-4 sm:px-6 text-xs text-slate-500 font-medium">
        SMK Muhammadiyah 1 Sukoharjo &copy; {{ date('Y') }} &bull; Sistem Sertifikasi Digital Terpadu E-Learning
    </footer>

    <!-- Export & Zoom Scripts -->
    <script>
        (function initCertZoom() {
            let zoomPct = 100;
            let fitMode = 'page'; // 'page' | 'width' | null
            const target = document.getElementById('certificateTarget');
            const img = document.getElementById('certHdImage');
            const label = document.getElementById('btnZoomReset');
            const btnFitToggle = document.getElementById('btnFitToggle');
            const iconFitPage = document.getElementById('iconFitPage');
            const iconFitWidth = document.getElementById('iconFitWidth');

            const syncToggleIcon = () => {
                const isPageActive = fitMode === 'page';
                if (iconFitPage) iconFitPage.classList.toggle('hidden', isPageActive);
                if (iconFitWidth) iconFitWidth.classList.toggle('hidden', !isPageActive);
                if (btnFitToggle) {
                    btnFitToggle.title = isPageActive
                        ? 'Sesuaikan Lebar Layar (Fit to Width)'
                        : 'Sesuaikan Halaman (Fit to Page)';
                }
            };

            const applyZoom = () => {
                if (!target || !img) return;
                syncToggleIcon();

                if (fitMode === 'page') {
                    const maxH = Math.max(320, window.innerHeight - 160);
                    const maxW = Math.max(320, window.innerWidth - 64);
                    const fitWidth = Math.min(1040, maxW, Math.round(maxH * 1.5));
                    const fitPct = Math.round((fitWidth / 1040) * 100);
                    target.style.maxWidth = `${fitWidth}px`;
                    target.style.width = '100%';
                    if (label) label.textContent = `${fitPct}%`;
                } else if (fitMode === 'width') {
                    const fitWidth = Math.max(320, window.innerWidth - 64);
                    const fitPct = Math.round((fitWidth / 1040) * 100);
                    target.style.maxWidth = `${fitWidth}px`;
                    target.style.width = '100%';
                    if (label) label.textContent = `${fitPct}%`;
                } else {
                    const baseW = 1040;
                    const scaledW = Math.round((baseW * zoomPct) / 100);
                    target.style.maxWidth = `${scaledW}px`;
                    target.style.width = zoomPct > 100 ? `${scaledW}px` : '100%';
                    if (label) label.textContent = `${zoomPct}%`;
                }
            };

            applyZoom();

            document.getElementById('btnZoomOut')?.addEventListener('click', () => {
                fitMode = null;
                zoomPct = Math.max(50, zoomPct - 10);
                applyZoom();
            });
            document.getElementById('btnZoomIn')?.addEventListener('click', () => {
                fitMode = null;
                zoomPct = Math.min(200, zoomPct + 10);
                applyZoom();
            });
            label?.addEventListener('click', () => {
                fitMode = null;
                zoomPct = 100;
                applyZoom();
            });
            btnFitToggle?.addEventListener('click', () => {
                fitMode = fitMode === 'page' ? 'width' : 'page';
                applyZoom();
            });
            window.addEventListener('resize', () => {
                if (fitMode) applyZoom();
            });
        })();

        const filename = "Sertifikat_{{ \Illuminate\Support\Str::slug($certificate->nama_siswa) }}_{{ $certificate->kode_sertifikat }}";
        const hdImageSrc = "{{ route('siswa.sertifikat.image', $certificate->kode_sertifikat) }}";

        // Download High-Definition Vector-aligned PDF
        document.getElementById('btnDownloadPdf').addEventListener('click', async () => {
            const btn = document.getElementById('btnDownloadPdf');
            const originalText = btn.innerHTML;
            btn.innerHTML = '<span>Menyusun Dokumen PDF...</span>';
            btn.disabled = true;

            try {
                // Fetch direct high-res image
                const response = await fetch(hdImageSrc);
                const blob = await response.blob();
                const reader = new FileReader();

                reader.onloadend = function () {
                    const base64data = reader.result;
                    const { jsPDF } = window.jspdf;

                    // Standard A4 Landscape: 297mm x 210mm
                    const pdf = new jsPDF({
                        orientation: 'landscape',
                        unit: 'mm',
                        format: 'a4'
                    });

                    const pdfWidth = pdf.internal.pageSize.getWidth();
                    const pdfHeight = pdf.internal.pageSize.getHeight();

                    // Print full edge-to-edge
                    pdf.addImage(base64data, 'PNG', 0, 0, pdfWidth, pdfHeight, undefined, 'FAST');
                    pdf.save(`${filename}.pdf`);

                    btn.innerHTML = originalText;
                    btn.disabled = false;
                };

                reader.readAsDataURL(blob);
            } catch (err) {
                console.error(err);
                alert('Gagal membuat dokumen PDF.');
                btn.innerHTML = originalText;
                btn.disabled = false;
            }
        });
    </script>
</body>
</html>
