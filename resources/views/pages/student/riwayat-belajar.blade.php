<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Belajar Siswa - SMK Mutuharjo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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
    <script src="https://unpkg.com/react@18/umd/react.production.min.js"></script>
    <script src="https://unpkg.com/react-dom@18/umd/react-dom.production.min.js"></script>
    <script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>
    @php
        $__stuUser = Auth::user();
        $__scheduleCards = [];
        if ($__stuUser && \Illuminate\Support\Facades\Schema::hasTable('student_enrollments') && \Illuminate\Support\Facades\Schema::hasTable('class_schedules')) {
            $__activeClassId = \Illuminate\Support\Facades\DB::table('student_enrollments')
                ->where('student_user_id', $__stuUser->id)
                ->where('status', 'active')
                ->value('class_group_id');

            $__progressRows = \Illuminate\Support\Facades\Schema::hasTable('student_learning_progress')
                ? \Illuminate\Support\Facades\DB::table('student_learning_progress')
                    ->where('student_user_id', $__stuUser->id)
                    ->get()
                : collect();

            if ($__activeClassId) {
                $__schedRows = \Illuminate\Support\Facades\DB::table('class_schedules as cs')
                    ->join('subjects as sub', 'sub.id', '=', 'cs.subject_id')
                    ->leftJoin('users as guru', 'guru.id', '=', 'cs.teacher_id')
                    ->where('cs.class_id', $__activeClassId)
                    ->select('sub.id as subject_id', 'sub.code as subject_code', 'sub.name as subject_name', 'sub.category as subject_category', 'guru.name as teacher_name')
                    ->orderBy('sub.name')
                    ->get()
                    ->groupBy('subject_id');

                foreach ($__schedRows as $__subjId => $__group) {
                    $__first = $__group->first();
                    $__teacherName = $__group->pluck('teacher_name')->filter()->first() ?: 'Guru Pengampu';
                    $__subjName = $__first->subject_name ?? 'Mata Pelajaran';
                    $__slug = \Illuminate\Support\Str::slug($__subjName);

                    $__prog = $__progressRows->first(function ($p) use ($__slug, $__subjName) {
                        return strtolower((string) $p->course_slug) === strtolower($__slug)
                            || strtolower(trim((string) $p->course_title)) === strtolower(trim($__subjName));
                    });

                    $__completed = $__prog ? (int) $__prog->completed_count : 0;
                    $__total = $__prog ? (int) max(1, $__prog->total_modules) : 0;
                    $__pct = $__prog ? (int) min(100, max(0, $__prog->progress_pct)) : 0;
                    $__isDone = $__pct >= 100;

                    $__scheduleCards[] = [
                        'id' => (int) $__subjId,
                        'slug' => $__slug,
                        'category' => $__first->subject_category ?: 'Umum',
                        'status' => $__isDone ? 'Selesai' : ($__pct > 0 ? 'Sedang Dipelajari' : 'Belum Dimulai'),
                        'title' => $__subjName,
                        'teacher' => $__teacherName,
                        'timeLabel' => ($__prog && !empty($__prog->last_opened_at))
                            ? 'Terakhir dibuka: ' . \Illuminate\Support\Carbon::parse($__prog->last_opened_at)->translatedFormat('d M, H:i') . ' WIB'
                            : 'Sesuai Jadwal Pelajaran Aktif',
                        'lastTopic' => ($__prog && !empty($__prog->last_lesson_title))
                            ? $__prog->last_lesson_title
                            : 'Belum ada materi dibuka',
                        'lastLessonId' => $__prog->last_lesson_id ?? null,
                        'progressCompleted' => $__completed,
                        'progressTotal' => $__total,
                        'progressPercent' => $__pct,
                        'isCompleted' => $__isDone,
                    ];
                }
            }
        }
    @endphp
    <script>
        window.__ALL_COURSES__ = @json(\App\Support\LearningDummyData::getAllCourses());
        window.__INITIAL_LEARNING_CARDS__ = @json($__scheduleCards);
    </script>
    @include('partials.animations')
</head>
<body class="bg-slate-50 font-sans antialiased text-slate-800">
    <div id="root"></div>

    @verbatim
    <script type="text/babel">
const { useState, useEffect, useRef } = React;

// =========================================================
// RAW INLINE SVG ICONS (Zero External Icon Library Dependencies)
// =========================================================
const Icons = {
  GraduationCap: ({ className = "w-5 h-5 text-white" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
      <path strokeLinecap="round" strokeLinejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
    </svg>
  ),
  ArrowLeft: ({ className = "w-3.5 h-3.5 inline mr-1" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2.5}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
    </svg>
  ),
  ArrowRight: ({ className = "w-3.5 h-3.5 inline ml-1" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2.5}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
    </svg>
  ),
  Search: ({ className = "w-4 h-4 text-slate-400" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
    </svg>
  ),
  Clock: ({ className = "w-3.5 h-3.5 text-slate-400 shrink-0" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
    </svg>
  ),
  CheckCircle: ({ className = "w-3.5 h-3.5 text-emerald-600 shrink-0" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2.5}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
    </svg>
  ),
  Star: ({ className = "w-3.5 h-3.5 text-amber-500 fill-amber-500 inline" }) => (
    <svg className={className} viewBox="0 0 24 24" stroke="currentColor" strokeWidth={1}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z" />
    </svg>
  ),
  BookOpen: ({ className = "w-4 h-4 text-blue-600" }) => (
    <svg className={className} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
    </svg>
  ),
  Check: ({ className = "w-4 h-4 text-emerald-600" }) => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5" strokeLinecap="round" strokeLinejoin="round" className={className}>
      <polyline points="20 6 9 17 4 12"></polyline>
    </svg>
  ),
  Lock: ({ className = "w-3.5 h-3.5 text-slate-400" }) => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
      <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
      <path d="M7 11V7a5 5 0 0 1 10 0v4" />
    </svg>
  ),
  Download: ({ className = "w-4 h-4" }) => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
      <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
      <polyline points="7 10 12 15 17 10" />
      <line x1="12" y1="15" x2="12" y2="3" />
    </svg>
  )
};

// Data mata pelajaran sesuai jadwal pelajaran aktif siswa
const INITIAL_LEARNING_CARDS = Array.isArray(window.__INITIAL_LEARNING_CARDS__) ? window.__INITIAL_LEARNING_CARDS__ : [];

// Fallback comprehensive courses catalog if not loaded from backend
const FALLBACK_COURSES = {
  'dasar-database': {
    title: 'Dasar-Dasar Database Kelas X',
    teacher: 'Bpk. Hendra Gunawan',
    modules: [
      {
        title: 'Modul 1 • Pengenalan RDBMS & SQL Dasar',
        lessons: [
          { id: 'db-1-1', title: 'Konsep Basis Data Relasional & MariaDB', duration: '20 Menit', type: 'materi', summary: 'Mengenal relasi tabel, primary key, dan foreign key.', content: '<p class="text-sm text-slate-700 leading-relaxed mb-4">Basis Data Relasional adalah kumpulan item data dengan hubungan yang telah ditentukan sebelumnya. Data diorganisasikan sebagai himpunan tabel dengan kolom dan baris.</p><div class="p-4 bg-slate-900 text-teal-400 font-mono text-xs rounded-xl mb-4"><code>CREATE TABLE siswa (<br/>&nbsp;&nbsp;nisn VARCHAR(10) PRIMARY KEY,<br/>&nbsp;&nbsp;nama VARCHAR(100) NOT NULL,<br/>&nbsp;&nbsp;kelas VARCHAR(20)<br/>);</code></div><p class="text-sm text-slate-700 leading-relaxed">Tabel ini menjamin integritas referensial dan mencegah duplikasi data (anomali) di dalam sistem e-learning SMK Mutuharjo.</p>' },
          { id: 'db-1-2', title: 'Data Definition Language (DDL): CREATE & ALTER', duration: '25 Menit', type: 'materi', summary: 'Praktik sintaks DDL pada terminal dan GUI database.', content: '<p class="text-sm text-slate-700 leading-relaxed mb-4">DDL digunakan untuk membangun struktur skema database. Perintah utama mencakup CREATE DATABASE, CREATE TABLE, ALTER TABLE, dan DROP TABLE.</p><div class="p-4 bg-slate-900 text-amber-300 font-mono text-xs rounded-xl mb-4"><code>ALTER TABLE siswa ADD COLUMN tgl_lahir DATE;</code></div><p class="text-sm text-slate-700 leading-relaxed">Pastikan tipe data sesuai dengan domain nilai yang akan disimpan agar efisiensi index tetap optimal.</p>' }
        ]
      },
      {
        title: 'Modul 2 • Normalisasi Tabel & Relasi',
        lessons: [
          { id: 'db-2-1', title: 'Aturan Bentuk Normal Pertama (1NF) & 2NF', duration: '25 Menit', type: 'materi', summary: 'Aturan nilai atomik dan dependensi fungsional penuh.', content: '<p class="text-sm text-slate-700 leading-relaxed mb-4"><strong>Bentuk Normal Pertama (1NF):</strong> Setiap atribut harus bernilai atomik (tidak boleh ada repeating group atau multi-valued attribute).</p><div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-4 text-xs text-blue-900"><p class="font-bold mb-1">Kaidah 2NF:</p><p>Sebuah relasi memenuhi 2NF jika dan hanya jika sudah memenuhi 1NF dan setiap atribut non-primer bergantung penuh pada primary key (tidak ada ketergantungan parsial).</p></div><p class="text-sm text-slate-700 leading-relaxed">Melalui 2NF, tabel yang menyimpan relasi antara siswa, mata pelajaran, dan nilai ujian dipecah ke entitas transaksi yang presisi.</p>' },
          { id: 'db-2-2', title: 'Normalisasi 3NF & Boyce-Codd (BCNF)', duration: '30 Menit', type: 'materi', summary: 'Menghilangkan ketergantungan transitif antar kolom.', content: '<p class="text-sm text-slate-700 leading-relaxed mb-4">3NF meniadakan ketergantungan transitif. Artinya, jika kolom A menentukan B, dan B menentukan C, maka kolom C harus dipindahkan ke tabel tersendiri.</p><p class="text-sm text-slate-700 leading-relaxed">Hasil normalisasi 3NF menjamin kemudahan pemeliharaan database tanpa anomali update atau delete.</p>' }
        ]
      }
    ]
  },
  'matematika-terapan': {
    title: 'Matematika Terapan & Logika',
    teacher: 'Dra. Sri Wahyuni, M.Pd',
    modules: [
      {
        title: 'Modul 1 • Logika Matematika & Gerbang Logika',
        lessons: [
          { id: 'm1-1', title: 'Pernyataan dan Nilai Kebenaran', duration: '15 Menit', type: 'materi', summary: 'Definisi proposisi dalam penalaran matematika.', content: '<p class="text-sm text-slate-700 leading-relaxed mb-4">Proposisi adalah kalimat deklaratif yang bernilai benar (True) atau salah (False), tetapi tidak dapat keduanya sekaligus.</p><p class="text-sm text-slate-700 leading-relaxed">Contoh: "SMK Mutuharjo berlokasi di Sukoharjo" adalah proposisi bernilai benar.</p>' },
          { id: 'm1-2', title: 'Operator Logika dan Tabel Kebenaran', duration: '25 Menit', type: 'materi', summary: 'Konjungsi (AND), Disjungsi (OR), Negasi (NOT), dan Implikasi.', content: '<p class="text-sm text-slate-700 leading-relaxed mb-4">Dalam pemrograman, operator logika menentukan jalannya percabangan kode if-else.</p><div class="p-4 bg-slate-900 text-teal-300 font-mono text-xs rounded-xl mb-4"><code>boolean isActive = (isEnrolled && hasPaid);<br/>if (isActive) { allowAccess(); }</code></div><p class="text-sm text-slate-700 leading-relaxed">Tabel kebenaran konjungsi hanya menghasilkan True bila kedua operand bernilai True.</p>' }
        ]
      },
      {
        title: 'Modul 2 • Matriks Komputasi & Aljabar',
        lessons: [
          { id: 'm2-1', title: 'Pengenalan Matriks dan Operasi Perkalian', duration: '20 Menit', type: 'materi', summary: 'Representasi array 2 dimensi dalam pemrosesan grafis.', content: '<p class="text-sm text-slate-700 leading-relaxed mb-4">Matriks adalah susunan skalar dalam baris dan kolom. Pada grafika komputer, transformasi posisi objek (translasi, rotasi, scaling) dihitung menggunakan perkalian matriks 3x3 dan 4x4.</p>' }
        ]
      }
    ]
  },
  'pbo-java': {
    title: 'PBO (Java Dasar)',
    teacher: 'Bpk. Budi Santoso, S.Kom',
    modules: [
      {
        title: 'Modul 1 • Paradigma Objek & Kelas',
        lessons: [
          { id: 'pbo-1-1', title: 'Class (Blueprint) dan Object (Instance)', duration: '25 Menit', type: 'materi', summary: 'Instansiasi objek dengan keyword new pada Java.', content: '<p class="text-sm text-slate-700 leading-relaxed mb-4"><strong>Class</strong> adalah cetak biru (blueprint) yang memuat variabel (atribut) dan method (perilaku). <strong>Object</strong> adalah wujud nyata hasil cetakan.</p><div class="p-4 bg-slate-900 text-amber-300 font-mono text-xs rounded-xl mb-4"><code>public class Siswa {<br/>&nbsp;&nbsp;String nama;<br/>&nbsp;&nbsp;void belajar() { System.out.println("Sedang belajar..."); }<br/>}</code></div>' },
          { id: 'pbo-1-2', title: 'Constructor & Keyword this', duration: '20 Menit', type: 'materi', summary: 'Inisialisasi atribut saat instansiasi objek.', content: '<p class="text-sm text-slate-700 leading-relaxed mb-4">Constructor adalah method khusus yang memiliki nama sama persis dengan nama class dan dijalankan secara otomatis saat keyword <code>new</code> dieksekusi.</p>' }
        ]
      },
      {
        title: 'Modul 2 • Enkapsulasi & Akses Modifier',
        lessons: [
          { id: 'pbo-2-1', title: 'Getter, Setter, dan Private Access', duration: '25 Menit', type: 'materi', summary: 'Melindungi data state objek dari akses ilegal.', content: '<p class="text-sm text-slate-700 leading-relaxed mb-4">Enkapsulasi menyembunyikan detail implementasi data dengan modifier <code>private</code> dan menyediakan akses terkontrol lewat method <code>public getter/setter</code>.</p>' }
        ]
      }
    ]
  },
  'dasar-html': {
    title: 'Dasar-Dasar HTML - Kelas X',
    teacher: 'Bpk. Hendra Gunawan',
    modules: [
      {
        title: 'Modul 1 • Fondasi Dokumen HTML5',
        lessons: [
          { id: 'html-1-1', title: 'Struktur Dokumen & Tag Standar W3C', duration: '20 Menit', type: 'materi', summary: 'DOCTYPE, html, head, meta, dan body.', content: '<p class="text-sm text-slate-700 leading-relaxed mb-4">HTML5 memperkenalkan deklarasi sederhana <code>&lt;!DOCTYPE html&gt;</code> serta tag semantik modern.</p><div class="p-4 bg-slate-900 text-teal-400 font-mono text-xs rounded-xl mb-4"><code>&lt;!DOCTYPE html&gt;<br/>&lt;html lang="id"&gt;<br/>&nbsp;&nbsp;&lt;head&gt;&lt;title&gt;SMK Mutuharjo&lt;/title&gt;&lt;/head&gt;<br/>&nbsp;&nbsp;&lt;body&gt;&lt;h1&gt;Halo Dunia!&lt;/h1&gt;&lt;/body&gt;<br/>&lt;/html&gt;</code></div>' },
          { id: 'html-1-2', title: 'Tag Semantik: header, nav, main, footer', duration: '25 Menit', type: 'materi', summary: 'Membuat tata letak semantik yang terstandar.', content: '<p class="text-sm text-slate-700 leading-relaxed mb-4">Tag semantik memberikan makna struktural bagi browser, search engine, dan pembaca tunanetra (screen reader).</p>' }
        ]
      }
    ]
  },
  'dasar-css': {
    title: 'Dasar-Dasar CSS & Flexbox',
    teacher: 'Bpk. Hendra Gunawan',
    modules: [
      {
        title: 'Modul 1 • Modern CSS Layout & Flexbox',
        lessons: [
          { id: 'css-1-1', title: 'Flex Container & Flex Items', duration: '25 Menit', type: 'materi', summary: 'display: flex, justify-content, dan align-items.', content: '<p class="text-sm text-slate-700 leading-relaxed mb-4">Flexbox memungkinkan penataan elemen responsif satu dimensi baik dalam baris (row) maupun kolom (column).</p><div class="p-4 bg-slate-900 text-blue-300 font-mono text-xs rounded-xl mb-4"><code>.container {<br/>&nbsp;&nbsp;display: flex;<br/>&nbsp;&nbsp;justify-content: space-between;<br/>&nbsp;&nbsp;align-items: center;<br/>}</code></div>' }
        ]
      }
    ]
  },
  'pendidikan-pancasila': {
    title: 'Pendidikan Pancasila',
    teacher: 'Ibu Siti Rahmawati, S.Pd',
    modules: [
      {
        title: 'Modul 1 • Nilai Integritas & Karakter Kebangsaan',
        lessons: [
          { id: 'pancasila-1-1', title: 'Implementasi Gotong Royong di Lingkungan SMK', duration: '20 Menit', type: 'materi', summary: 'Etika bermasyarakat, toleransi, dan gotong royong.', content: '<p class="text-sm text-slate-700 leading-relaxed mb-4">Pancasila sebagai dasar negara dan falsafah hidup bangsa menjadi pedoman perilaku berkarakter di sekolah, bengkel praktik kejuruan, dan dunia industri.</p>' }
        ]
      }
    ]
  }
};

// =========================================================
// COURSE READER COMPONENT (RUANG BELAJAR INTERAKTIF)
// =========================================================
function CourseReader({ courseSlug, initialMode = 'continue', onBack, onCompleteLesson }) {
  const [course, setCourse] = useState(null);
  const [activeLesson, setActiveLesson] = useState(null);
  const [completedLessonIds, setCompletedLessonIds] = useState([]);
  const [isReviewMode, setIsReviewMode] = useState(initialMode === 'review');

  useEffect(() => {
    // 1. Ambil data course dari backend dump atau fallback
    const all = window.__ALL_COURSES__ || {};
    const cData = all[courseSlug] || FALLBACK_COURSES[courseSlug] || FALLBACK_COURSES['dasar-database'];
    setCourse(cData);

    // Ambil daftar lesson yang sudah diselesaikan dari localStorage
    const savedCompletedKey = `mutuharjo_completed_${courseSlug}`;
    let savedCompleted = [];
    try {
      const stored = localStorage.getItem(savedCompletedKey);
      if (stored) savedCompleted = JSON.parse(stored);
    } catch(e) {}

    // Flatten semua lessons
    const flatLessons = [];
    (cData.modules || []).forEach((m, mIdx) => {
      (m.lessons || []).forEach((l, lIdx) => {
        flatLessons.push({ ...l, moduleTitle: m.title, moduleIdx: mIdx, lessonIdx: lIdx });
      });
    });

    // Tentukan active lesson sesuai mode:
    let target = null;
    if (initialMode === 'review') {
      setIsReviewMode(true);
      target = flatLessons[0] || null;
      // Di review mode, tandai semua lesson sebagai centang selesai
      const allIds = flatLessons.map(l => l.id);
      setCompletedLessonIds(allIds);
    } else {
      // Continue mode: cari lesson aktif terakhir
      setIsReviewMode(false);
      // Ambil saved last lesson
      let lastLessonId = null;
      try {
        lastLessonId = localStorage.getItem(`mutuharjo_last_${courseSlug}`);
      } catch(e) {}

      if (lastLessonId) {
        target = flatLessons.find(l => l.id === lastLessonId);
      }
      if (!target) {
        target = flatLessons.find(l => l.status === 'aktif') || flatLessons[0] || null;
      }
      setCompletedLessonIds(savedCompleted);
    }

    setActiveLesson(target);

    // Reset scroll ke atas saat membuka reader
    if (window.__GLOBAL_LENIS__) {
      window.__GLOBAL_LENIS__.scrollTo(0, { immediate: true });
    } else {
      window.scrollTo(0, 0);
    }
    if (typeof ScrollTrigger !== 'undefined') {
      ScrollTrigger.refresh();
    }
  }, [courseSlug, initialMode]);

  if (!course || !activeLesson) {
    return (
      <div className="min-h-screen bg-slate-50 flex items-center justify-center p-6">
        <div className="bg-white rounded-2xl border border-slate-200 p-8 text-center max-w-md shadow-sm">
          <div className="w-12 h-12 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center mx-auto mb-3">
            <Icons.BookOpen className="w-6 h-6 text-blue-600" />
          </div>
          <h3 className="font-bold text-slate-800 text-base">Memuat Ruang Belajar...</h3>
          <p className="text-xs text-slate-500 mt-1 mb-4">Menyiapkan modul dan materi pembelajaran.</p>
          <button
            type="button"
            onClick={onBack}
            className="px-4 py-2 bg-blue-600 text-white rounded-xl text-xs font-semibold hover:bg-blue-700"
          >
            ← Kembali ke Riwayat Belajar
          </button>
        </div>
      </div>
    );
  }

  // Flatten lessons untuk navigasi previous & next
  const allLessons = [];
  (course.modules || []).forEach((m, mIdx) => {
    (m.lessons || []).forEach((l, lIdx) => {
      allLessons.push({ ...l, moduleTitle: m.title, moduleIdx: mIdx, lessonIdx: lIdx });
    });
  });

  const currentIndex = allLessons.findIndex(l => l.id === activeLesson.id);
  const prevLesson = currentIndex > 0 ? allLessons[currentIndex - 1] : null;
  const nextLesson = currentIndex < allLessons.length - 1 ? allLessons[currentIndex + 1] : null;

  const handleSelectLesson = (lesson) => {
    setActiveLesson(lesson);
    try {
      localStorage.setItem(`mutuharjo_last_${courseSlug}`, lesson.id);
    } catch(e) {}
    if (window.__GLOBAL_LENIS__) {
      window.__GLOBAL_LENIS__.scrollTo(0, { immediate: true });
    } else {
      window.scrollTo(0, 0);
    }
  };

  const handleMarkCompleteAndNext = () => {
    const updated = Array.from(new Set([...completedLessonIds, activeLesson.id]));
    setCompletedLessonIds(updated);
    try {
      localStorage.setItem(`mutuharjo_completed_${courseSlug}`, JSON.stringify(updated));
    } catch(e) {}

    // Panggil callback parent untuk sinkronisasi progress kartu
    const isAllDone = (nextLesson === null) || (updated.length >= allLessons.length);
    if (onCompleteLesson) {
      onCompleteLesson(courseSlug, updated.length, allLessons.length, isAllDone, activeLesson.title);
    }

    if (nextLesson) {
      handleSelectLesson(nextLesson);
    } else {
      setIsReviewMode(true);
    }
  };

  const isCurrentLessonDone = completedLessonIds.includes(activeLesson.id) || isReviewMode;

  return (
    <div className="min-h-screen bg-slate-50 text-slate-800 flex flex-col font-sans selection:bg-blue-600 selection:text-white">
      
      {/* Top Header Reader */}
      <header className="h-16 bg-white border-b border-slate-200 px-6 flex justify-between items-center sticky top-0 z-30 shadow-2xs">
        <div className="flex items-center gap-3">
          <button
            type="button"
            onClick={onBack}
            className="bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold px-3.5 py-2 rounded-xl transition-colors flex items-center gap-1.5 cursor-pointer shadow-2xs"
          >
            <Icons.ArrowLeft className="w-3.5 h-3.5" />
            <span>Kembali ke Riwayat Belajar</span>
          </button>
          <div className="h-5 w-px bg-slate-200 hidden sm:block"></div>
          <div>
            <h1 className="text-sm font-extrabold text-slate-900 leading-tight truncate max-w-xs sm:max-w-md">
              {course.title}
            </h1>
            <p className="text-[11px] text-slate-500 font-medium">
              Pengampu: {course.teacher}
            </p>
          </div>
        </div>

        <div className="flex items-center gap-2">
          {isReviewMode ? (
            <span className="bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-bold px-3 py-1 rounded-full flex items-center gap-1.5 shadow-2xs">
              <Icons.Check className="w-3.5 h-3.5 text-emerald-600" />
              <span>Mode Ulasan (Tuntas)</span>
            </span>
          ) : (
            <span className="bg-blue-50 text-blue-700 border border-blue-200 text-[11px] font-bold px-3 py-1 rounded-full flex items-center gap-1.5 shadow-2xs">
              <span className="w-2 h-2 rounded-full bg-blue-600 animate-pulse"></span>
              <span>Sedang Belajar</span>
            </span>
          )}
        </div>
      </header>

      {/* Review Mode Top Banner */}
      {isReviewMode && (
        <div className="bg-emerald-500/10 border-b border-emerald-200 px-6 py-2.5 flex items-center justify-between text-xs text-emerald-800">
          <div className="flex items-center gap-2 font-medium">
            <Icons.CheckCircle className="w-4 h-4 text-emerald-600 shrink-0" />
            <span><strong>Mode Ulasan:</strong> Kamu sudah menuntaskan semua materi pada pembelajaran ini. Bebas membuka kembali materi tanpa mereset status tuntas.</span>
          </div>
          <span className="text-[10px] font-bold bg-white text-emerald-700 px-2.5 py-0.5 rounded-full border border-emerald-200 uppercase font-mono">
            100% SELESAI
          </span>
        </div>
      )}

      {/* Reader Shell */}
      <div className="flex-1 flex flex-col lg:flex-row max-w-7xl w-full mx-auto p-4 sm:p-6 gap-6">
        
        {/* Left Sidebar: Modules & Lessons Navigation */}
        <aside className="w-full lg:w-80 bg-white rounded-2xl border border-slate-200 p-4 shrink-0 self-start shadow-sm flex flex-col gap-4">
          <div className="border-b border-slate-100 pb-3 flex items-center justify-between">
            <div>
              <span className="text-[10px] font-bold text-slate-400 uppercase tracking-wider font-mono">DAFTAR MODUL</span>
              <h2 className="text-xs font-bold text-slate-800 mt-0.5">Struktur Pembelajaran</h2>
            </div>
            <span className="text-[11px] font-semibold text-blue-600 bg-blue-50 px-2 py-0.5 rounded-md">
              {allLessons.length} Materi
            </span>
          </div>

          <div className="flex flex-col gap-4 max-h-[calc(100vh-14rem)] overflow-y-auto pr-1">
            {(course.modules || []).map((mod, mIdx) => (
              <div key={mIdx} className="space-y-1.5">
                <div className="text-xs font-bold text-slate-700 px-2 py-1 bg-slate-50 rounded-lg">
                  {mod.title}
                </div>
                <div className="flex flex-col gap-1 pl-1">
                  {(mod.lessons || []).map((les) => {
                    const isSelected = activeLesson.id === les.id;
                    const isDone = completedLessonIds.includes(les.id) || isReviewMode;
                    return (
                      <button
                        key={les.id}
                        type="button"
                        onClick={() => handleSelectLesson(les)}
                        className={`text-left text-xs p-2.5 rounded-xl transition-all flex items-start gap-2.5 cursor-pointer ${
                          isSelected
                            ? 'bg-blue-600 text-white font-semibold shadow-xs'
                            : 'hover:bg-slate-50 text-slate-700 font-medium'
                        }`}
                      >
                        <div className="mt-0.5 shrink-0">
                          {isDone ? (
                            <span className={`w-4 h-4 rounded-full flex items-center justify-center text-[10px] ${isSelected ? 'bg-white text-blue-600' : 'bg-emerald-100 text-emerald-700'}`}>
                              ✓
                            </span>
                          ) : (
                            <span className={`w-4 h-4 rounded-full border flex items-center justify-center text-[10px] ${isSelected ? 'border-white text-white' : 'border-slate-300 text-slate-400'}`}>
                              •
                            </span>
                          )}
                        </div>
                        <div className="flex-1 min-w-0">
                          <p className="leading-snug truncate">{les.title}</p>
                          <span className={`text-[10px] ${isSelected ? 'text-blue-100' : 'text-slate-400'}`}>
                            {les.duration || '20 Menit'}
                          </span>
                        </div>
                      </button>
                    );
                  })}
                </div>
              </div>
            ))}
          </div>
        </aside>

        {/* Main Content Area */}
        <main className="flex-1 bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm flex flex-col justify-between">
          <div>
            {/* Breadcrumb & Module Tag */}
            <div className="flex items-center gap-2 text-xs text-slate-400 font-medium mb-3">
              <span>{course.title}</span>
              <span>&gt;</span>
              <span className="text-blue-600 font-semibold">{activeLesson.moduleTitle || 'Modul Pembelajaran'}</span>
            </div>

            {/* Lesson Title */}
            <h2 className="text-xl sm:text-2xl font-extrabold text-slate-900 leading-tight mb-2">
              {activeLesson.title}
            </h2>

            <div className="flex items-center gap-4 text-xs text-slate-500 pb-5 border-b border-slate-100 mb-6">
              <span className="flex items-center gap-1.5">
                <Icons.Clock className="w-3.5 h-3.5 text-slate-400" />
                <span>Estimasi: {activeLesson.duration || '20 Menit'}</span>
              </span>
              <span>•</span>
              <span className="flex items-center gap-1.5 text-blue-600 font-medium">
                <Icons.BookOpen className="w-3.5 h-3.5" />
                <span>Materi Bacaan Interaktif</span>
              </span>
            </div>

            {/* Lesson Rich Text / Content */}
            <div className="prose prose-slate max-w-none text-slate-700 text-sm leading-relaxed space-y-4">
              {activeLesson.summary && (
                <div className="bg-slate-50 border-l-4 border-blue-600 p-4 rounded-r-xl text-xs text-slate-600 italic">
                  <strong>Ringkasan Kompetensi:</strong> {activeLesson.summary}
                </div>
              )}

              {activeLesson.content ? (
                <div dangerouslySetInnerHTML={{ __html: activeLesson.content }} />
              ) : (
                <p className="text-sm text-slate-600 leading-relaxed">
                  Materi pembelajaran ini dirancang untuk memberikan pemahaman mendalam tentang konsep dasar dan implementasi praktikum di SMK Mutuharjo. Siswa diharapkan membaca secara seksama setiap sintaks, penjelasan teori, dan alur pemecahan masalah yang disajikan.
                </p>
              )}

              {/* Lampiran Tambahan & Code Snippet Box */}
              <div className="mt-8 pt-6 border-t border-slate-100">
                <h3 className="text-xs font-bold text-slate-900 uppercase tracking-wider mb-3">Lampiran & Bahan Praktikum</h3>
                <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                  <div className="bg-slate-50 border border-slate-200 rounded-xl p-3.5 flex items-center justify-between">
                    <div className="flex items-center gap-3">
                      <div className="w-8 h-8 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-xs">
                        PDF
                      </div>
                      <div>
                        <p className="text-xs font-bold text-slate-800">Modul-Lengkap-{courseSlug}.pdf</p>
                        <span className="text-[10px] text-slate-400">1.4 MB • Versi Revisi 2026</span>
                      </div>
                    </div>
                    <button
                      type="button"
                      onClick={() => alert(`Mengunduh materi ${course.title}`)}
                      className="p-1.5 rounded-lg bg-white border border-slate-200 text-slate-600 hover:text-blue-600 hover:border-blue-300 transition-colors cursor-pointer"
                      title="Unduh Lampiran"
                    >
                      <Icons.Download className="w-4 h-4" />
                    </button>
                  </div>
                  <div className="bg-slate-50 border border-slate-200 rounded-xl p-3.5 flex items-center justify-between">
                    <div className="flex items-center gap-3">
                      <div className="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold text-xs">
                        ZIP
                      </div>
                      <div>
                        <p className="text-xs font-bold text-slate-800">Source-Code-Praktik.zip</p>
                        <span className="text-[10px] text-slate-400">850 KB • Proyek Latihan</span>
                      </div>
                    </div>
                    <button
                      type="button"
                      onClick={() => alert(`Mengunduh source code praktikum ${course.title}`)}
                      className="p-1.5 rounded-lg bg-white border border-slate-200 text-slate-600 hover:text-emerald-600 hover:border-emerald-300 transition-colors cursor-pointer"
                      title="Unduh Source Code"
                    >
                      <Icons.Download className="w-4 h-4" />
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>

          {/* Bottom Action & Pagination Navigation */}
          <div className="mt-12 pt-6 border-t border-slate-100 flex flex-col sm:flex-row justify-between items-center gap-4">
            
            {/* Previous Lesson Button */}
            {prevLesson ? (
              <button
                type="button"
                onClick={() => handleSelectLesson(prevLesson)}
                className="w-full sm:w-auto px-4 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-semibold flex items-center justify-center gap-2 transition-colors cursor-pointer"
              >
                <Icons.ArrowLeft className="w-3.5 h-3.5" />
                <span>Materi Sebelumnya</span>
              </button>
            ) : (
              <div className="hidden sm:block"></div>
            )}

            {/* Complete / Next Lesson Action */}
            <div className="flex items-center gap-3 w-full sm:w-auto justify-end">
              <button
                type="button"
                onClick={handleMarkCompleteAndNext}
                className="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-xs hover:shadow transition-all flex items-center justify-center gap-2 cursor-pointer"
              >
                <span>{nextLesson ? 'Tandai Selesai & Lanjut →' : 'Tandai Selesai Semua Materi ✓'}</span>
              </button>
            </div>

          </div>
        </main>

      </div>

    </div>
  );
}

// =========================================================
// MAIN APP COMPONENT
// =========================================================
function StudentLearningHistoryApp() {
  const [statusFilter, setStatusFilter] = useState('Semua');
  const [searchQuery, setSearchQuery] = useState('');
  
  // State Active View: 'history' (Daftar Riwayat) | 'reader' (Ruang Belajar)
  const [activeView, setActiveView] = useState(() => {
    try {
      const params = new URLSearchParams(window.location.search);
      return params.get('course') ? 'reader' : 'history';
    } catch(e) {
      return 'history';
    }
  });
  const [activeCourseSlug, setActiveCourseSlug] = useState(() => {
    try {
      const params = new URLSearchParams(window.location.search);
      return params.get('course') || 'dasar-database';
    } catch(e) {
      return 'dasar-database';
    }
  });
  const [readerMode, setReaderMode] = useState(() => {
    try {
      const params = new URLSearchParams(window.location.search);
      return params.get('mode') || 'continue'; // 'continue' | 'review'
    } catch(e) {
      return 'continue';
    }
  });

  // Load progress dari jadwal pelajaran aktif siswa
  const [learningCards, setLearningCards] = useState(() => INITIAL_LEARNING_CARDS);

  // Save changes to localStorage
  const saveCards = (updated) => {
    setLearningCards(updated);
    try {
      localStorage.setItem('mutuharjo_learning_cards_state', JSON.stringify(updated));
    } catch(e) {}
  };

  // Buka Ruang Belajar (Course Reader)
  const openCourseReader = (slug, mode = 'continue') => {
    setActiveCourseSlug(slug);
    setReaderMode(mode);
    setActiveView('reader');

    if (window.__GLOBAL_LENIS__) {
      window.__GLOBAL_LENIS__.scrollTo(0, { immediate: true });
    } else {
      window.scrollTo(0, 0);
    }
    if (typeof ScrollTrigger !== 'undefined') {
      ScrollTrigger.refresh();
    }
  };

  // Kembali dari Ruang Belajar ke Riwayat Belajar
  const closeCourseReader = () => {
    setActiveView('history');

    if (window.__GLOBAL_LENIS__) {
      window.__GLOBAL_LENIS__.scrollTo(0, { immediate: true });
    } else {
      window.scrollTo(0, 0);
    }
    if (typeof ScrollTrigger !== 'undefined') {
      ScrollTrigger.refresh();
    }
  };

  // Update Progres Realtime dari CourseReader
  const handleCompleteLesson = (slug, completedCount, totalCount, isAllDone, lessonTitle) => {
    const updated = learningCards.map(item => {
      if (item.slug === slug) {
        const newCompleted = Math.max(item.progressCompleted, completedCount);
        const newTotal = totalCount || item.progressTotal;
        const newPercent = isAllDone ? 100 : Math.min(100, Math.round((newCompleted / newTotal) * 100));
        const completedNow = isAllDone || newPercent >= 100;

        return {
          ...item,
          progressCompleted: newCompleted,
          progressTotal: newTotal,
          progressPercent: newPercent,
          status: completedNow ? 'Selesai' : 'Sedang Dipelajari',
          isCompleted: completedNow,
          timeLabel: 'Terakhir dibuka: Baru saja',
          lastTopic: lessonTitle ? `Modul: ${lessonTitle}` : item.lastTopic
        };
      }
      return item;
    });

    saveCards(updated);
  };

  // Jika sedang membuka Ruang Belajar (CourseReader), tampilkan reader view
  if (activeView === 'reader') {
    return (
      <CourseReader
        courseSlug={activeCourseSlug}
        initialMode={readerMode}
        onBack={closeCourseReader}
        onCompleteLesson={handleCompleteLesson}
      />
    );
  }

  // Filtering Logic
  const filteredCards = learningCards.filter(item => {
    const matchesFilter =
      statusFilter === 'Semua' || item.status === statusFilter;
    const matchesSearch =
      item.title.toLowerCase().includes(searchQuery.toLowerCase()) ||
      item.teacher.toLowerCase().includes(searchQuery.toLowerCase()) ||
      item.category.toLowerCase().includes(searchQuery.toLowerCase());
    return matchesFilter && matchesSearch;
  });

  const countInProgress = learningCards.filter(c => c.status === 'Sedang Dipelajari').length;
  const countCompleted = learningCards.filter(c => c.status === 'Selesai').length;

  return (
    <div className="min-h-screen bg-slate-50 text-slate-800 flex flex-col font-sans selection:bg-blue-600 selection:text-white">
      
      {/* ========================================================= */}
      {/* TOP HEADER BAR (Full Width, Sticky White)                */}
      {/* ========================================================= */}
      <header className="h-16 bg-white border-b border-slate-200 px-6 flex justify-between items-center sticky top-0 z-30 shadow-2xs">
        
        {/* Left Side: Back & Brand */}
        <div className="flex items-center gap-4">
          <a
            href="/siswa/beranda"
            className="bg-slate-50 hover:bg-slate-100 text-slate-700 text-xs font-semibold px-3 py-2 rounded-xl border border-slate-200 transition-colors flex items-center cursor-pointer shadow-2xs"
          >
            <Icons.ArrowLeft />
            <span>Kembali ke Beranda</span>
          </a>

          <div className="h-5 w-px bg-slate-200 hidden sm:block"></div>

          <div className="flex items-center gap-2.5">
            <img src="/images/logo-smk-mutuharjo.png" alt="Logo SMK Muhammadiyah 1 Sukoharjo" className="h-9 w-9 object-contain shrink-0" />
            <div className="flex flex-col">
              <span className="font-extrabold text-sm text-slate-900 leading-tight">SMK Mutuharjo</span>
              <span className="text-[10px] font-bold text-blue-600 tracking-wider uppercase">PORTAL BELAJAR SISWA</span>
            </div>
          </div>
        </div>

        {/* Right Side: Student Identity */}
        <div className="flex items-center gap-3">
          <div className="text-right hidden sm:block">
            <div className="flex items-center justify-end gap-2">
              <span className="font-bold text-slate-900 text-xs">Rizky Pratama</span>
              <span className="bg-teal-50 text-teal-700 border border-teal-200 text-[10px] font-bold px-2 py-0.5 rounded-full">
                X RPL 1
              </span>
            </div>
            <p className="text-[11px] text-slate-500 mt-0.5">
              NISN: 0081234567 • Absen: 12 • TA 2026/2027 • Wali: Budi, S.Kom
            </p>
          </div>
          <div className="h-9 w-9 rounded-full bg-blue-600 text-white font-bold text-xs flex items-center justify-center shadow-xs shrink-0">
            RP
          </div>
        </div>

      </header>

      {/* ========================================================= */}
      {/* MAIN SHELL: Left Sidebar + Right Content                  */}
      {/* ========================================================= */}
      <div className="flex-1 flex flex-col md:flex-row">
        
        {/* 1. LEFT SIDEBAR */}
        <aside className="w-full md:w-56 bg-white border-r border-slate-200 p-4 flex flex-col justify-between shrink-0">
          <div>
            <div className="text-[10px] font-bold text-slate-400 tracking-wider mb-3 px-2 uppercase font-mono">
              MENU SISWA
            </div>
            <nav className="flex flex-col gap-1 text-sm font-medium">
              <a href="/profil" className="px-3 py-2 rounded-lg text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition-colors">
                Profil Saya
              </a>
              <a href="/siswa/portofolio" className="px-3 py-2 rounded-lg text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition-colors">
                Portofolio Belajar
              </a>
              <a href="/siswa/riwayat-belajar" className="bg-blue-600 text-white font-semibold rounded-lg px-3 py-2 shadow-xs transition-colors">
                Riwayat Belajar
              </a>
              <a href="/siswa/jadwal-pelajaran" className="px-3 py-2 rounded-lg text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition-colors">
                Jadwal Pelajaran
              </a>
              <a href="/siswa/tugas-ujian" className="px-3 py-2 rounded-lg text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition-colors flex items-center justify-between">
                <span>Tugas & Ujian</span>
                <span className="bg-amber-100 text-amber-800 text-[10px] font-bold px-1.5 py-0.5 rounded-full">
                  2 Aktif
                </span>
              </a>
              <a href="/siswa/pencapaian-medali" className="px-3 py-2 rounded-lg text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition-colors flex items-center justify-between">
                <span>Pencapaian (Medali)</span>
                <span className="text-amber-500 text-xs font-bold flex items-center gap-0.5">
                  <Icons.Star />
                  <span>3</span>
                </span>
              </a>
            </nav>
          </div>

          <div className="pt-4 border-t border-slate-200 mt-6">
            <a href="/profil" className="px-3 py-2 rounded-lg text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition-colors text-sm font-medium block">
              Pengaturan Akun
            </a>
          </div>
        </aside>

        {/* 2. RIGHT CONTENT AREA */}
        <main className="flex-1 p-6 md:p-8 flex flex-col gap-6 max-w-7xl">
          
          {/* --- A. TOP HERO BANNER --- */}
          <div className="bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 rounded-3xl p-6 sm:p-8 text-white flex flex-col md:flex-row justify-between items-start md:items-center gap-6 shadow-sm relative overflow-hidden">
            
            {/* Background Decorative Rings */}
            <div className="absolute -top-16 -left-16 w-56 h-56 rounded-full bg-white/10 pointer-events-none"></div>
            <div className="absolute -bottom-20 right-20 w-48 h-48 rounded-full bg-white/5 pointer-events-none"></div>

            <div className="relative z-10 max-w-xl">
              <span className="inline-block bg-white/20 backdrop-blur-md text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider mb-3">
                PROGRES BELAJAR SISWA
              </span>
              <h1 className="text-2xl sm:text-3xl font-extrabold text-white leading-tight">Riwayat Belajar</h1>
              <p className="text-xs sm:text-sm text-blue-100 mt-1.5 leading-relaxed">
                Akses kembali seluruh pembelajaran yang sedang berjalan maupun yang sudah kamu selesaikan di SMK Mutuharjo E-Learning.
              </p>
            </div>

            {/* Quick Resume Button */}
            <button
              type="button"
              onClick={() => openCourseReader('dasar-database', 'continue')}
              className="relative z-10 bg-white text-blue-600 hover:bg-blue-50 font-bold text-xs px-5 py-3 rounded-xl shrink-0 shadow-md transition-all cursor-pointer flex items-center gap-1.5 hover:-translate-y-0.5"
            >
              <span>Lanjutkan Belajar Terakhir</span>
              <Icons.ArrowRight />
            </button>
          </div>

          {/* --- B. 3 SUMMARY METRIC CARDS --- */}
          <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
            
            {/* Stat 1 */}
            <div className="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col gap-1 shadow-2xs">
              <span className="text-[10px] font-bold text-slate-400 tracking-wider uppercase font-mono">
                SEDANG DIPELAJARI
              </span>
              <div className="text-2xl font-extrabold text-slate-900 mt-0.5">
                {countInProgress} Pembelajaran
              </div>
              <span className="text-xs text-blue-600 font-medium flex items-center gap-1 mt-1">
                <Icons.BookOpen className="w-3.5 h-3.5 text-blue-600" />
                <span>Terakhir aktif: Hari ini</span>
              </span>
            </div>

            {/* Stat 2 */}
            <div className="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col gap-1 shadow-2xs">
              <span className="text-[10px] font-bold text-slate-400 tracking-wider uppercase font-mono">
                SELESAI DIPELAJARI
              </span>
              <div className="text-2xl font-extrabold text-slate-900 mt-0.5">
                {countCompleted} Pembelajaran
              </div>
              <span className="text-xs text-emerald-600 font-medium flex items-center gap-1 mt-1">
                <Icons.CheckCircle />
                <span>✓ Dapat dibuka ulang kapan saja</span>
              </span>
            </div>

            {/* Stat 3 */}
            <div className="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col gap-1 shadow-2xs">
              <span className="text-[10px] font-bold text-slate-400 tracking-wider uppercase font-mono">
                TOTAL MATERI DIBACA
              </span>
              <div className="text-2xl font-extrabold text-slate-900 mt-0.5">
                {learningCards.reduce((acc, curr) => acc + curr.progressCompleted, 0)} Materi
              </div>
              <span className="text-xs text-slate-500 font-medium flex items-center gap-1 mt-1">
                <Icons.Clock className="w-3.5 h-3.5 text-slate-400" />
                <span>Termasuk praktikum mandiri</span>
              </span>
            </div>

          </div>

          {/* --- C. FILTER TABS & SEARCH BAR --- */}
          <div className="flex flex-col md:flex-row justify-between items-start md:items-center gap-3 pt-1">
            
            {/* Filter Pills */}
            <div className="flex flex-wrap gap-2">
              <button
                type="button"
                onClick={() => setStatusFilter('Semua')}
                className={`rounded-full px-4 py-1.5 text-xs font-semibold shadow-xs transition-colors cursor-pointer ${
                  statusFilter === 'Semua'
                    ? 'bg-blue-600 text-white'
                    : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 font-medium'
                }`}
              >
                Semua ({learningCards.length})
              </button>
              <button
                type="button"
                onClick={() => setStatusFilter('Sedang Dipelajari')}
                className={`rounded-full px-4 py-1.5 text-xs font-semibold shadow-xs transition-colors cursor-pointer ${
                  statusFilter === 'Sedang Dipelajari'
                    ? 'bg-blue-600 text-white'
                    : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 font-medium'
                }`}
              >
                Sedang Dipelajari ({countInProgress})
              </button>
              <button
                type="button"
                onClick={() => setStatusFilter('Selesai')}
                className={`rounded-full px-4 py-1.5 text-xs font-semibold shadow-xs transition-colors cursor-pointer ${
                  statusFilter === 'Selesai'
                    ? 'bg-blue-600 text-white'
                    : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 font-medium'
                }`}
              >
                Selesai ({countCompleted})
              </button>
            </div>

            {/* Search Input */}
            <div className="relative w-full md:w-72">
              <span className="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <Icons.Search />
              </span>
              <input
                type="text"
                value={searchQuery}
                onChange={(e) => setSearchQuery(e.target.value)}
                placeholder="Cari judul pembelajaran atau guru..."
                className="w-full pl-9 pr-4 py-2 bg-white border border-slate-200 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 shadow-2xs"
              />
            </div>

          </div>

          {/* --- D. 3-COLUMN LEARNING HISTORY CARDS GRID --- */}
          {filteredCards.length === 0 ? (
            <div className="bg-white rounded-2xl border border-slate-200 p-12 text-center flex flex-col items-center justify-center">
              <div className="w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center text-slate-400 mb-3">
                <Icons.Search className="w-6 h-6" />
              </div>
              <h3 className="text-sm font-bold text-slate-800">Tidak ada pembelajaran yang cocok</h3>
              <p className="text-xs text-slate-500 mt-1 max-w-sm">
                Coba sesuaikan kata kunci pencarian atau ubah tab filter kategori di atas.
              </p>
            </div>
          ) : (
            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
              {filteredCards.map((item) => (
                <div
                  key={item.id}
                  className="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col justify-between gap-4 hover:shadow-md transition-all"
                >
                  <div className="flex flex-col gap-3">
                    
                    {/* Top Row: Category pill & Status badge */}
                    <div className="flex items-center justify-between gap-2 flex-wrap">
                      <span
                        className={`text-[10px] font-bold px-2 py-0.5 rounded-md ${
                          item.category === 'PPLG'
                            ? 'bg-blue-50 text-blue-600'
                            : 'bg-slate-100 text-slate-600'
                        }`}
                      >
                        {item.category}
                      </span>
                      <span
                        className={`text-[11px] font-semibold px-2.5 py-0.5 rounded-full ${
                          item.isCompleted
                            ? 'bg-emerald-50 text-emerald-700'
                            : 'bg-amber-50 text-amber-700'
                        }`}
                      >
                        {item.isCompleted ? '✓ Selesai' : 'Sedang Dipelajari'}
                      </span>
                    </div>

                    {/* Middle Content */}
                    <div>
                      <h3 className="font-bold text-slate-900 text-base leading-snug">
                        {item.title}
                      </h3>
                      <p className="text-xs text-slate-500 mt-1">
                        Pengampu: <span className="text-slate-700 font-medium">{item.teacher}</span>
                      </p>
                    </div>

                    {/* Last Activity Box */}
                    <div className="bg-slate-50 rounded-xl p-3 border border-slate-100">
                      <div className="flex items-center gap-1.5 text-[11px] text-slate-400">
                        {item.isCompleted ? (
                          <Icons.CheckCircle className="w-3.5 h-3.5 text-emerald-600 shrink-0" />
                        ) : (
                          <Icons.Clock className="w-3.5 h-3.5 text-slate-400 shrink-0" />
                        )}
                        <span>{item.timeLabel}</span>
                      </div>
                      <p className="text-xs font-medium text-slate-700 truncate mt-1">
                        {item.lastTopic}
                      </p>
                    </div>

                    {/* Progress Section */}
                    <div>
                      <div className="flex justify-between text-[11px] font-medium mb-1.5">
                        <span className="text-slate-500">
                          {item.progressCompleted} / {item.progressTotal} Materi
                        </span>
                        <span className={item.isCompleted ? 'text-emerald-600 font-bold' : 'text-blue-600 font-bold'}>
                          {item.progressPercent}%
                        </span>
                      </div>
                      <div className="h-2 bg-slate-100 rounded-full overflow-hidden">
                        <div
                          className={`h-full rounded-full transition-all duration-300 ${
                            item.isCompleted ? 'bg-emerald-500' : 'bg-blue-600'
                          }`}
                          style={{ width: `${item.progressPercent}%` }}
                        ></div>
                      </div>
                    </div>

                  </div>

                  {/* Bottom Action Row */}
                  <div className="pt-3 border-t border-slate-100 flex flex-col gap-2">
                    {item.isCompleted ? (
                      <>
                        <a
                          href={`/sertifikat/${item.slug || 'dasar-html'}`}
                          className="w-full bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold py-2.5 rounded-xl transition-all shadow-xs flex items-center justify-center gap-1.5 cursor-pointer text-center"
                        >
                          <svg xmlns="http://www.w3.org/2000/svg" className="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                          </svg>
                          <span>Lihat Sertifikat</span>
                        </a>
                        <button
                          type="button"
                          onClick={() => openCourseReader(item.slug || 'dasar-html', 'review')}
                          className="w-full bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-xs font-semibold py-2 rounded-xl transition-colors cursor-pointer text-center block"
                        >
                          Buka Kembali Materi
                        </button>
                      </>
                    ) : (
                      <button
                        type="button"
                        onClick={() => openCourseReader(item.slug || 'matematika-terapan', 'continue')}
                        className="w-full bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold py-2.5 rounded-xl transition-all shadow-xs cursor-pointer text-center flex items-center justify-center gap-1.5"
                      >
                        <span>Lanjutkan Belajar</span>
                        <Icons.ArrowRight />
                      </button>
                    )}
                  </div>

                </div>
              ))}
            </div>
          )}

        </main>

      </div>
    </div>
  );
}

const root = ReactDOM.createRoot(document.getElementById('root'));
root.render(<StudentLearningHistoryApp />);
    </script>
    @endverbatim
</body>
</html>
