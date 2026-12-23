<?php

namespace App\Support;

class LearningDummyData
{
    /**
     * Dapatkan semua data paket pembelajaran lengkap beserta materi & kuis
     */
    public static function getAllCourses(): array
    {
        return [
            'matematika-terapan' => [
                'id' => 'matematika-terapan',
                'title' => 'Matematika Terapan & Logika',
                'category' => 'Mapel Umum',
                'teacher' => 'Dra. Sri Wahyuni, M.Pd',
                'teacher_initial' => 'SW',
                'room' => 'Ruang Teori X-2',
                'schedule' => '07:30 - 09:00 WIB',
                'session' => 'Jam Ke: 1 - 2 (Pagi)',
                'badge' => 'Sesi Mapel Umum Sedang Aktif',
                'description' => 'Mempelajari logika matematika, tabel kebenaran, aljabar biner, dan penerapan matriks komputasi dalam algoritma pemrograman.',
                'progressPercent' => 67,
                'progressText' => '4 dari 6 bagian selesai',
                'modules' => [
                    [
                        'id' => 'modul-1',
                        'title' => 'Modul 1 • Logika Matematika',
                        'lessons' => [
                            [
                                'id' => 'm1-1',
                                'title' => 'Pernyataan dan Nilai Kebenaran',
                                'status' => 'selesai', // selesai, aktif, terkunci
                                'duration' => '15 Menit',
                                'type' => 'materi',
                                'summary' => 'Konsep dasar proposisi, pernyataan tunggal dan majemuk dalam matematika terapan.',
                                'content' => '<p class="text-sm text-slate-600 leading-relaxed">Dalam matematika dan logika pemrograman, <strong>pernyataan (proposisi)</strong> adalah kalimat deklaratif yang bernilai <em>Benar (True)</em> atau <em>Salah (False)</em>, tetapi tidak bisa keduanya sekaligus.</p><div class="bg-blue-50/70 p-4 rounded-xl border border-blue-100 text-xs text-blue-900 mt-3 font-medium">Contoh: "8 adalah bilangan genap" (Benar). Kalimat perintah atau tanya bukanlah proposisi logika.</div>'
                            ],
                            [
                                'id' => 'm1-2',
                                'title' => 'Operator Logika dan Tabel Kebenaran',
                                'status' => 'aktif',
                                'duration' => '25 Menit',
                                'type' => 'materi',
                                'summary' => 'Operator logika konjungsi, disjungsi, implikasi, dan biimplikasi.',
                                'content' => '<p class="text-sm text-slate-600 leading-relaxed">Operator logika menggabungkan dua pernyataan menjadi pernyataan baru. Konjungsi (dan) hanya bernilai benar jika kedua pernyataan benar. Gunakan tabel kebenaran untuk memeriksa semua kemungkinan nilainya.</p><div class="border border-slate-200/80 rounded-2xl overflow-hidden shadow-2xs mt-4"><table class="w-full text-center text-xs md:text-sm border-collapse"><thead><tr class="bg-slate-50 border-b border-slate-200/80 text-slate-700 font-bold"><th class="py-3 px-4 border-r border-slate-200/80">p</th><th class="py-3 px-4 border-r border-slate-200/80">q</th><th class="py-3 px-4 border-r border-slate-200/80">p ∧ q</th><th class="py-3 px-4">p ∨ q</th></tr></thead><tbody class="divide-y divide-slate-100 font-semibold text-slate-700"><tr class="hover:bg-slate-50/60 transition"><td class="py-3 px-4 border-r border-slate-100">B</td><td class="py-3 px-4 border-r border-slate-100">B</td><td class="py-3 px-4 border-r border-slate-100 text-blue-600 font-bold">B</td><td class="py-3 px-4 text-emerald-600 font-bold">B</td></tr><tr class="hover:bg-slate-50/60 transition"><td class="py-3 px-4 border-r border-slate-100">B</td><td class="py-3 px-4 border-r border-slate-100">S</td><td class="py-3 px-4 border-r border-slate-100 text-rose-600 font-bold">S</td><td class="py-3 px-4 text-emerald-600 font-bold">B</td></tr><tr class="hover:bg-slate-50/60 transition"><td class="py-3 px-4 border-r border-slate-100">S</td><td class="py-3 px-4 border-r border-slate-100">B</td><td class="py-3 px-4 border-r border-slate-100 text-rose-600 font-bold">S</td><td class="py-3 px-4 text-emerald-600 font-bold">B</td></tr><tr class="hover:bg-slate-50/60 transition"><td class="py-3 px-4 border-r border-slate-100">S</td><td class="py-3 px-4 border-r border-slate-100">S</td><td class="py-3 px-4 border-r border-slate-100 text-rose-600 font-bold">S</td><td class="py-3 px-4 text-rose-600 font-bold">S</td></tr></tbody></table></div>'
                            ],
                            [
                                'id' => 'kuis-1',
                                'title' => 'Kuis Modul 1: Logika Matematika',
                                'status' => 'aktif',
                                'duration' => '10 Menit',
                                'type' => 'kuis',
                                'questionsCount' => 5
                            ]
                        ]
                    ],
                    [
                        'id' => 'modul-2',
                        'title' => 'Modul 2 • Matriks Komputasi',
                        'lessons' => [
                            [
                                'id' => 'm2-1',
                                'title' => 'Pengenalan Matriks dan Ordo',
                                'status' => 'terkunci',
                                'duration' => '20 Menit',
                                'type' => 'materi',
                                'summary' => 'Struktur baris, kolom, dan representasi array 2 dimensi.',
                                'content' => '<p class="text-sm text-slate-600">Materi pengenalan matriks dan hubungannya dengan array 2 dimensi dalam pemrograman komputer.</p>'
                            ],
                            [
                                'id' => 'm2-2',
                                'title' => 'Operasi Penjumlahan & Perkalian Matriks',
                                'status' => 'terkunci',
                                'duration' => '30 Menit',
                                'type' => 'materi',
                                'summary' => 'Algoritma perkalian matriks dot product.',
                                'content' => '<p class="text-sm text-slate-600">Perhitungan perkalian skalar dan matriks baris x kolom.</p>'
                            ],
                            [
                                'id' => 'kuis-2',
                                'title' => 'Kuis Modul 2: Matriks',
                                'status' => 'terkunci',
                                'duration' => '15 Menit',
                                'type' => 'kuis',
                                'questionsCount' => 5
                            ]
                        ]
                    ]
                ],
                'quiz' => [
                    'title' => 'Kuis Modul 1: Logika Matematika & Aljabar',
                    'timeLimit' => '10 Menit',
                    'passingScore' => 75,
                    'questions' => [
                        [
                            'id' => 1,
                            'num' => 1,
                            'question' => 'Jika p benar dan q salah, nilai kebenaran p ∧ q (konjungsi) adalah...',
                            'options' => ['Benar', 'Salah', 'Ragu-ragu', 'Tidak dapat ditentukan'],
                            'correctAnswer' => 'Salah',
                            'explanation' => 'Konjungsi (p ∧ q) bernilai Benar jika kedua variabel benar. Karena q Salah, maka p ∧ q bernilai Salah.'
                        ],
                        [
                            'id' => 2,
                            'num' => 2,
                            'question' => 'Negasi dari pernyataan "Semua siswa membawa laptop" adalah...',
                            'options' => [
                                'Semua siswa tidak membawa laptop',
                                'Ada siswa yang tidak membawa laptop',
                                'Tidak ada siswa yang membawa laptop',
                                'Ada siswa yang membawa laptop'
                            ],
                            'correctAnswer' => 'Ada siswa yang tidak membawa laptop',
                            'explanation' => 'Negasi dari proposisi kuantor universal ("Semua A") adalah kuantor eksistensial ("Ada/Beberapa bukan A").'
                        ],
                        [
                            'id' => 3,
                            'num' => 3,
                            'question' => 'Bilangan biner 1011 jika dikonversikan ke sistem desimal adalah...',
                            'options' => ['9', '10', '11', '13'],
                            'correctAnswer' => '11',
                            'explanation' => '(1 × 2³) + (0 × 2²) + (1 × 2¹) + (1 × 2⁰) = 8 + 0 + 2 + 1 = 11.'
                        ],
                        [
                            'id' => 4,
                            'num' => 4,
                            'question' => 'Pernyataan implikasi p → q memiliki nilai kebenaran yang ekuivalen dengan...',
                            'options' => ['¬p ∨ q', 'p ∧ ¬q', '¬p ∧ ¬q', 'p ∨ ¬q'],
                            'correctAnswer' => '¬p ∨ q',
                            'explanation' => 'Hukum ekuivalensi implikasi membuktikan bahwa p → q sama nilainya dengan ¬p ∨ q.'
                        ],
                        [
                            'id' => 5,
                            'num' => 5,
                            'question' => 'Disjungsi (p ∨ q) hanya bernilai SALAH apabila...',
                            'options' => [
                                'p benar dan q salah',
                                'p salah dan q benar',
                                'p dan q keduanya salah',
                                'p dan q keduanya benar'
                            ],
                            'correctAnswer' => 'p dan q keduanya salah',
                            'explanation' => 'Disjungsi (p atau q) bernilai benar jika minimal ada satu variabel bernilai benar. Bernilai salah hanya bila keduanya salah.'
                        ]
                    ]
                ]
            ],

            'dasar-database' => [
                'id' => 'dasar-database',
                'title' => 'Dasar-Dasar Database Kelas X',
                'category' => 'PPLG',
                'teacher' => 'Bpk. Hendra Gunawan, S.Kom.',
                'teacher_initial' => 'HG',
                'room' => 'Lab Komputer RPL 1',
                'schedule' => '07:30 - 10:00 WIB',
                'session' => 'Jam Ke: 1 - 3 (Praktik)',
                'badge' => 'Sesi Kejuruan PPLG Sedang Aktif',
                'description' => 'Mengenal basis data relasional MySQL/MariaDB, pemodelan ERD, DDL, DML, relasi tabel, dan kunci utama (Primary Key).',
                'progressPercent' => 65,
                'progressText' => '13 dari 20 materi selesai',
                'modules' => [
                    [
                        'id' => 'modul-1',
                        'title' => 'Modul 1 • Pengenalan RDBMS & SQL Dasar',
                        'lessons' => [
                            [
                                'id' => 'db-1-1',
                                'title' => 'Konsep Dasar Database & Sistem Relasional',
                                'status' => 'selesai',
                                'duration' => '20 Menit',
                                'type' => 'materi',
                                'summary' => 'Perbedaan penyimpanan flat file vs Database Relasional (RDBMS).',
                                'content' => '<p class="text-sm text-slate-600 leading-relaxed"><strong>Basis Data (Database)</strong> adalah kumpulan data yang terorganisir secara sistematis sehingga mudah diakses, dikelola, dan diperbarui. RDBMS seperti MySQL menggunakan tabel dengan kolom (atribut) dan baris (rekord).</p><div class="bg-blue-50/70 p-4 rounded-xl border border-blue-100 text-xs text-blue-900 mt-3 font-medium">Karakteristik penting RDBMS: ACID (Atomicity, Consistency, Isolation, Durability) menjamin integritas data transaksi.</div>'
                            ],
                            [
                                'id' => 'db-1-2',
                                'title' => 'DDL: CREATE TABLE, ALTER & DROP',
                                'status' => 'selesai',
                                'duration' => '30 Menit',
                                'type' => 'materi',
                                'summary' => 'Sintaks mendefinisikan tabel dan struktur kolom basis data.',
                                'content' => '<p class="text-sm text-slate-600 leading-relaxed">Data Definition Language (DDL) digunakan untuk membangun struktur database.</p><pre class="bg-slate-900 text-emerald-400 p-4 rounded-xl text-xs font-mono mt-3 overflow-x-auto">CREATE TABLE siswa (
    nisn VARCHAR(10) PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    kelas VARCHAR(10)
);</pre>'
                            ],
                            [
                                'id' => 'kuis-db-1',
                                'title' => 'Kuis Modul 1: Dasar Database & DDL',
                                'status' => 'selesai',
                                'duration' => '10 Menit',
                                'type' => 'kuis',
                                'questionsCount' => 5
                            ]
                        ]
                    ],
                    [
                        'id' => 'modul-2',
                        'title' => 'Modul 2 • Normalisasi Tabel & Relasi',
                        'lessons' => [
                            [
                                'id' => 'db-2-1',
                                'title' => 'Aturan Bentuk Normal Pertama (1NF) & 2NF',
                                'status' => 'aktif',
                                'duration' => '25 Menit',
                                'type' => 'materi',
                                'summary' => 'Mencegah redundansi data dan inkonsistensi tabel.',
                                'content' => '<p class="text-sm text-slate-600 leading-relaxed"><strong>Normalisasi</strong> adalah proses mengorganisasi kolom dan tabel dalam database relasional untuk meminimalkan duplikasi data (redundansi). Syarat 1NF: setiap kolom hanya memiliki nilai tunggal (atomic value).</p>'
                            ],
                            [
                                'id' => 'db-2-2',
                                'title' => 'Koneksi Foreign Key & Relasi One-to-Many',
                                'status' => 'aktif',
                                'duration' => '30 Menit',
                                'type' => 'materi',
                                'summary' => 'Menghubungkan tabel induk dan tabel anak.',
                                'content' => '<p class="text-sm text-slate-600">Foreign key memastikan integritas referensial antar tabel relasional.</p>'
                            ],
                            [
                                'id' => 'kuis-db-2',
                                'title' => 'Kuis Modul 2: Normalisasi & Relasi',
                                'status' => 'aktif',
                                'duration' => '10 Menit',
                                'type' => 'kuis',
                                'questionsCount' => 5
                            ]
                        ]
                    ]
                ],
                'quiz' => [
                    'title' => 'Kuis: Dasar Database & Normalisasi',
                    'timeLimit' => '10 Menit',
                    'passingScore' => 75,
                    'questions' => [
                        [
                            'id' => 1,
                            'num' => 1,
                            'question' => 'Kunci utama yang digunakan untuk mengidentifikasi baris data secara unik dalam sebuah tabel disebut...',
                            'options' => ['Foreign Key', 'Primary Key', 'Candidate Key', 'Composite Key'],
                            'correctAnswer' => 'Primary Key',
                            'explanation' => 'Primary Key adalah kolom unik yang nilainya tidak boleh duplikat dan tidak boleh NULL pada sebuah tabel database.'
                        ],
                        [
                            'id' => 2,
                            'num' => 2,
                            'question' => 'Perintah SQL manakah yang termasuk ke dalam kategori Data Definition Language (DDL)?',
                            'options' => ['SELECT', 'INSERT', 'CREATE', 'UPDATE'],
                            'correctAnswer' => 'CREATE',
                            'explanation' => 'CREATE, ALTER, dan DROP termasuk perintah DDL untuk mengelola skema/struktur tabel.'
                        ],
                        [
                            'id' => 3,
                            'num' => 3,
                            'question' => 'Syarat utama sebuah tabel memenuhi Bentuk Normal Pertama (1NF) adalah...',
                            'options' => [
                                'Memiliki relasi many-to-many',
                                'Setiap kolom berisi nilai tunggal (atomic value)',
                                'Semua kolom non-key bergantung pada foreign key',
                                'Tidak memiliki primary key'
                            ],
                            'correctAnswer' => 'Setiap kolom berisi nilai tunggal (atomic value)',
                            'explanation' => '1NF melarang adanya multi-value atau repeating groups dalam satu sel kolom.'
                        ],
                        [
                            'id' => 4,
                            'num' => 4,
                            'question' => 'Perintah SQL untuk menambahkan kolom baru ke dalam tabel yang sudah ada adalah...',
                            'options' => ['ALTER TABLE ADD COLUMN', 'UPDATE TABLE ADD', 'MODIFY TABLE NEW', 'INSERT COLUMN INTO'],
                            'correctAnswer' => 'ALTER TABLE ADD COLUMN',
                            'explanation' => 'Sintaks resmi DDL: ALTER TABLE nama_tabel ADD COLUMN nama_kolom tipe_data;'
                        ],
                        [
                            'id' => 5,
                            'num' => 5,
                            'question' => 'Klausa SQL yang digunakan untuk menghubungkan dua tabel berdasarkan kolom relasi kunci adalah...',
                            'options' => ['GROUP BY', 'JOIN', 'ORDER BY', 'HAVING'],
                            'correctAnswer' => 'JOIN',
                            'explanation' => 'Klausa JOIN (INNER JOIN, LEFT JOIN, dsb) mengombinasikan baris dari dua tabel berdasarkan relasi foreign key.'
                        ]
                    ]
                ]
            ],

            'dasar-html' => [
                'id' => 'dasar-html',
                'title' => 'Dasar-Dasar HTML - Kelas X',
                'category' => 'PPLG',
                'teacher' => 'Bpk. Hendra Gunawan, S.Kom.',
                'teacher_initial' => 'HG',
                'room' => 'Lab Komputer RPL 1',
                'schedule' => 'Senin 07:30 - 10:00 WIB',
                'session' => 'Kelas Tuntas (100%)',
                'badge' => 'Pembelajaran Selesai • Bersertifikat',
                'description' => 'Membangun struktur semantik halaman website standar W3C, hierarki dokumen web, formulir input, dan integrasi multimedia.',
                'progressPercent' => 100,
                'progressText' => 'Semua 15 Materi & 2 Kuis tuntas (100%)',
                'modules' => [
                    [
                        'id' => 'modul-html-1',
                        'title' => 'Modul 1 • Fondasi Dokumen HTML5',
                        'lessons' => [
                            [
                                'id' => 'html-1-1',
                                'title' => 'Struktur Dokumen & Tag Standar',
                                'status' => 'selesai',
                                'duration' => '20 Menit',
                                'type' => 'materi',
                                'summary' => 'DOCTYPE, html, head, meta, dan body.',
                                'content' => '<p class="text-sm text-slate-600 leading-relaxed">HTML (HyperText Markup Language) adalah bahasa markup standar untuk membuat halaman web. HTML5 memperkenalkan tag semantik yang ramah mesin pencari (SEO) dan pembaca layar (Accessibility).</p>'
                            ],
                            [
                                'id' => 'html-1-2',
                                'title' => 'Tag Semantik: header, nav, main, article, footer',
                                'status' => 'selesai',
                                'duration' => '25 Menit',
                                'type' => 'materi',
                                'summary' => 'Membuat tata letak semantik yang terstandar.',
                                'content' => '<p class="text-sm text-slate-600 leading-relaxed">Hindari penggunaan tag div berlebihan tanpa makna semantik.</p>'
                            ],
                            [
                                'id' => 'kuis-html-1',
                                'title' => 'Kuis: Sintaks Dasar HTML5',
                                'status' => 'selesai',
                                'duration' => '10 Menit',
                                'type' => 'kuis',
                                'questionsCount' => 5
                            ]
                        ]
                    ]
                ],
                'quiz' => [
                    'title' => 'Kuis Kompetensi: Dasar-Dasar HTML5',
                    'timeLimit' => '10 Menit',
                    'passingScore' => 75,
                    'questions' => [
                        [
                            'id' => 1,
                            'num' => 1,
                            'question' => 'Tag semantik HTML5 yang paling tepat untuk membungkus navigasi utama tautan menu adalah...',
                            'options' => ['<menu>', '<nav>', '<navigation>', '<header>'],
                            'correctAnswer' => '<nav>',
                            'explanation' => 'Tag <nav> secara spesifik didefinisikan dalam standar HTML5 untuk mengelompokkan link navigasi situs.'
                        ],
                        [
                            'id' => 2,
                            'num' => 2,
                            'question' => 'Deklarasi wajib di baris pertama dokumen HTML5 untuk memberitahu browser versi standar web adalah...',
                            'options' => ['<!DOCTYPE html>', '<doctype html5>', '<html version="5">', '<?xml version="1.0"?>'],
                            'correctAnswer' => '<!DOCTYPE html>',
                            'explanation' => '<!DOCTYPE html> adalah deklarasi DTD standar untuk HTML5.'
                        ],
                        [
                            'id' => 3,
                            'num' => 3,
                            'question' => 'Atribut tag <img> yang wajib disertakan untuk aksesibilitas teks pengganti gambar adalah...',
                            'options' => ['title', 'alt', 'src', 'desc'],
                            'correctAnswer' => 'alt',
                            'explanation' => 'Atribut alt (alternative text) dibacakan oleh screen reader bagi tunanetra dan muncul saat gambar gagal dimuat.'
                        ],
                        [
                            'id' => 4,
                            'num' => 4,
                            'question' => 'Elemen input manakah yang digunakan untuk memilih satu opsi dari beberapa pilihan eksklusif?',
                            'options' => ['type="checkbox"', 'type="radio"', 'type="select"', 'type="button"'],
                            'correctAnswer' => 'type="radio"',
                            'explanation' => 'Radio button hanya memperbolehkan pemilihan satu nilai dalam satu grup (name yang sama).'
                        ],
                        [
                            'id' => 5,
                            'num' => 5,
                            'question' => 'Tag yang tepat untuk membuat tautan hyperlink menuju halaman lain adalah...',
                            'options' => ['<link>', '<a>', '<href>', '<url>'],
                            'correctAnswer' => '<a>',
                            'explanation' => 'Tag <a> (anchor) dengan atribut href digunakan untuk membuat tautan web.'
                        ]
                    ]
                ]
            ],

            'dasar-css' => [
                'id' => 'dasar-css',
                'title' => 'Dasar-Dasar CSS & Flexbox',
                'category' => 'PPLG',
                'teacher' => 'Bpk. Hendra Gunawan, S.Kom.',
                'teacher_initial' => 'HG',
                'room' => 'Lab Komputer RPL 1',
                'schedule' => 'Rabu 08:00 - 11:30 WIB',
                'session' => 'Kelas Tuntas (100%)',
                'badge' => 'Pembelajaran Selesai • Bersertifikat',
                'description' => 'Menguasai CSS Box Model, Selector, Flexbox layouting, responsive media queries, dan modern utility classes.',
                'progressPercent' => 100,
                'progressText' => 'Semua 12 Materi & 3 Kuis tuntas (100%)',
                'modules' => [
                    [
                        'id' => 'modul-css-1',
                        'title' => 'Modul 1 • Modern CSS Layout & Flexbox',
                        'lessons' => [
                            [
                                'id' => 'css-1-1',
                                'title' => 'Flex Container & Flex Items',
                                'status' => 'selesai',
                                'duration' => '25 Menit',
                                'type' => 'materi',
                                'summary' => 'display: flex, justify-content, dan align-items.',
                                'content' => '<p class="text-sm text-slate-600 leading-relaxed">Flexbox (Flexible Box Layout) dirancang untuk membagikan ruang dan menyelaraskan item dalam container secara fleksibel bahkan ketika ukuran item belum diketahui.</p>'
                            ],
                            [
                                'id' => 'kuis-css-1',
                                'title' => 'Kuis: CSS Box Model & Flexbox',
                                'status' => 'selesai',
                                'duration' => '10 Menit',
                                'type' => 'kuis',
                                'questionsCount' => 5
                            ]
                        ]
                    ]
                ],
                'quiz' => [
                    'title' => 'Kuis Kompetensi: CSS3 & Flexbox Architecture',
                    'timeLimit' => '10 Menit',
                    'passingScore' => 75,
                    'questions' => [
                        [
                            'id' => 1,
                            'num' => 1,
                            'question' => 'Properti CSS Flexbox yang digunakan untuk mengatur perataan elemen sepanjang sumbu utama (main axis) adalah...',
                            'options' => ['align-items', 'justify-content', 'align-content', 'flex-direction'],
                            'correctAnswer' => 'justify-content',
                            'explanation' => 'justify-content meratakan elemen sepanjang main-axis (horizontal secara default).'
                        ],
                        [
                            'id' => 2,
                            'num' => 2,
                            'question' => 'Dalam model Box Model CSS, ruang kosong di dalam batas (border) yang mengelilingi konten disebut...',
                            'options' => ['Margin', 'Padding', 'Outline', 'Border'],
                            'correctAnswer' => 'Padding',
                            'explanation' => 'Padding adalah jarak antara isi (konten) dengan batas tepi (border).'
                        ],
                        [
                            'id' => 3,
                            'num' => 3,
                            'question' => 'Nilai flex-direction yang mengatur susunan item vertikal dari atas ke bawah adalah...',
                            'options' => ['row', 'column', 'vertical', 'row-reverse'],
                            'correctAnswer' => 'column',
                            'explanation' => 'flex-direction: column mengubah sumbu utama menjadi vertikal dari atas ke bawah.'
                        ],
                        [
                            'id' => 4,
                            'num' => 4,
                            'question' => 'Properti CSS untuk mencegah flex items menyusut lebih kecil dari ukuran aslinya adalah...',
                            'options' => ['flex-shrink: 0', 'flex-grow: 1', 'flex-basis: auto', 'display: block'],
                            'correctAnswer' => 'flex-shrink: 0',
                            'explanation' => 'flex-shrink: 0 melarang item diperkecil saat ruang container menyempit.'
                        ],
                        [
                            'id' => 5,
                            'num' => 5,
                            'question' => 'Fitur CSS yang digunakan untuk menerapkan gaya khusus hanya pada layar perangkat berukuran kecil (mobile) adalah...',
                            'options' => ['CSS Grid', 'Media Query (@media)', 'Keyframes', 'Pseudo-element'],
                            'correctAnswer' => 'Media Query (@media)',
                            'explanation' => '@media screen and (max-width: ...) memungkinkan desain antarmuka responsif.'
                        ]
                    ]
                ]
            ],

            'pbo-java' => [
                'id' => 'pbo-java',
                'title' => 'PBO (Pemrograman Berorientasi Objek)',
                'category' => 'PPLG',
                'teacher' => 'Bpk. Budi Santoso, S.Kom.',
                'teacher_initial' => 'BS',
                'room' => 'Lab Software 2',
                'schedule' => 'Kamis 07:30 - 11:00 WIB',
                'session' => 'Jam Ke: 1 - 4',
                'badge' => 'Sesi Kejuruan PPLG',
                'description' => 'Konsep paradigma OOP: Class, Object, Encapsulation, Inheritance, Polymorphism, dan Abstraction pada Java.',
                'progressPercent' => 50,
                'progressText' => '6 dari 12 materi selesai',
                'modules' => [
                    [
                        'id' => 'pbo-1',
                        'title' => 'Modul 1 • Paradigma Objek & Kelas',
                        'lessons' => [
                            [
                                'id' => 'pbo-1-1',
                                'title' => 'Perbedaan Class (Blueprint) dan Object (Instance)',
                                'status' => 'selesai',
                                'duration' => '25 Menit',
                                'type' => 'materi',
                                'summary' => 'Instansiasi objek dengan keyword new.',
                                'content' => '<p class="text-sm text-slate-600 leading-relaxed"><strong>Class</strong> adalah cetak biru (blueprint) atau templat yang mendefinisikan variabel (atribut) dan metode (perilaku). <strong>Object</strong> adalah wujud nyata hasil instansiasi dari class tersebut.</p>'
                            ],
                            [
                                'id' => 'kuis-pbo-1',
                                'title' => 'Kuis: Dasar-Dasar Class & Object',
                                'status' => 'aktif',
                                'duration' => '10 Menit',
                                'type' => 'kuis',
                                'questionsCount' => 5
                            ]
                        ]
                    ]
                ],
                'quiz' => [
                    'title' => 'Kuis: Prinsip Pemrograman Berorientasi Objek',
                    'timeLimit' => '10 Menit',
                    'passingScore' => 75,
                    'questions' => [
                        [
                            'id' => 1,
                            'num' => 1,
                            'question' => 'Keyword Java yang digunakan untuk membuat instance baru dari sebuah Class adalah...',
                            'options' => ['class', 'new', 'create', 'instanceof'],
                            'correctAnswer' => 'new',
                            'explanation' => 'Sintaks: Siswa s = new Siswa(); kata kunci new mengalokasikan memori untuk objek baru.'
                        ],
                        [
                            'id' => 2,
                            'num' => 2,
                            'question' => 'Prinsip OOP yang membungkus data (atribut) dan metode ke dalam satu unit serta membatasi akses langsung dari luar disebut...',
                            'options' => ['Inheritance', 'Polymorphism', 'Encapsulation', 'Abstraction'],
                            'correctAnswer' => 'Encapsulation',
                            'explanation' => 'Enkapsulasi melindungi data dengan access modifier private dan menyediakannya via Getter/Setter.'
                        ],
                        [
                            'id' => 3,
                            'num' => 3,
                            'question' => 'Keyword yang digunakan pada Java agar sebuah class mewarisi atribut dan metode class induk adalah...',
                            'options' => ['implements', 'extends', 'inherits', 'super'],
                            'correctAnswer' => 'extends',
                            'explanation' => 'Keyword extends mendeklarasikan pewarisan (inheritance) antar class di Java.'
                        ],
                        [
                            'id' => 4,
                            'num' => 4,
                            'question' => 'Method khusus yang memiliki nama sama persis dengan nama class dan dieksekusi otomatis saat objek diciptakan adalah...',
                            'options' => ['Constructor', 'Destructor', 'Getter', 'Void'],
                            'correctAnswer' => 'Constructor',
                            'explanation' => 'Constructor bertugas menginisialisasi nilai awal variabel instansi saat objek dibuat.'
                        ],
                        [
                            'id' => 5,
                            'num' => 5,
                            'question' => 'Kemampuan sebuah method memiliki banyak bentuk implementasi berbeda pada subclass disebut...',
                            'options' => ['Overloading', 'Polymorphism', 'Encapsulation', 'Instantiation'],
                            'correctAnswer' => 'Polymorphism',
                            'explanation' => 'Polimorfisme (banyak bentuk) memungkinkan pemanggilan method yang dioverride sesuai tipe objek runtime.'
                        ]
                    ]
                ]
            ],

            'pendidikan-pancasila' => [
                'id' => 'pendidikan-pancasila',
                'title' => 'Pendidikan Pancasila',
                'category' => 'Mapel Umum',
                'teacher' => 'Ibu Siti Rahmawati, S.Pd',
                'teacher_initial' => 'SR',
                'room' => 'Ruang Teori X-1',
                'schedule' => '06:30 - 07:15 WIB',
                'session' => 'Kelas Tuntas (100%)',
                'badge' => 'Pembelajaran Selesai • Bersertifikat',
                'description' => 'Penguatan karakter kebangsaan, implementasi sila-sila Pancasila, konstitusi UUD 1945, dan nilai integritas di era digital.',
                'progressPercent' => 100,
                'progressText' => 'Semua 10 Materi & 1 Kuis tuntas (100%)',
                'modules' => [
                    [
                        'id' => 'pancasila-1',
                        'title' => 'Modul 1 • Nilai Integritas & Konstitusi',
                        'lessons' => [
                            [
                                'id' => 'pan-1-1',
                                'title' => 'Implementasi Sila Pancasila dalam Kehidupan Siswa',
                                'status' => 'selesai',
                                'duration' => '20 Menit',
                                'type' => 'materi',
                                'summary' => 'Etika bermasyarakat, toleransi, dan gotong royong.',
                                'content' => '<p class="text-sm text-slate-600 leading-relaxed">Pancasila sebagai dasar negara dan pandangan hidup bangsa Indonesia menjadi pedoman dalam bertutur kata, bersikap jujur, dan bergotong royong di sekolah.</p>'
                            ],
                            [
                                'id' => 'kuis-pancasila-1',
                                'title' => 'Kuis: Nilai Kebangsaan & Integritas',
                                'status' => 'selesai',
                                'duration' => '10 Menit',
                                'type' => 'kuis',
                                'questionsCount' => 5
                            ]
                        ]
                    ]
                ],
                'quiz' => [
                    'title' => 'Kuis Evaluasi: Nilai-Nilai Pancasila',
                    'timeLimit' => '10 Menit',
                    'passingScore' => 75,
                    'questions' => [
                        [
                            'id' => 1,
                            'num' => 1,
                            'question' => 'Sikap menghargai perbedaan keyakinan dan toleransi antar umat beragama merupakan pengamalan sila ke...',
                            'options' => ['Pertama', 'Kedua', 'Ketiga', 'Kelima'],
                            'correctAnswer' => 'Pertama',
                            'explanation' => 'Sila Pertama: Ketuhanan Yang Maha Esa menjamin kemerdekaan beragama dan toleransi ibadah.'
                        ],
                        [
                            'id' => 2,
                            'num' => 2,
                            'question' => 'Musyawarah untuk mufakat dalam mengambil keputusan bersama di lingkungan sekolah mencerminkan sila ke...',
                            'options' => ['Kedua', 'Ketiga', 'Keempat', 'Kelima'],
                            'correctAnswer' => 'Keempat',
                            'explanation' => 'Sila Keempat mengedepankan permusyawaratan perwakilan dan demokrasi kekeluargaan.'
                        ],
                        [
                            'id' => 3,
                            'num' => 3,
                            'question' => 'Prinsip tidak membeda-bedakan teman berdasarkan suku, ras, atau golongan mencerminkan pengamalan sila ke...',
                            'options' => ['Kedua', 'Ketiga', 'Keempat', 'Kelima'],
                            'correctAnswer' => 'Ketiga',
                            'explanation' => 'Sila Ketiga: Persatuan Indonesia menekankan keutuhan bangsa di atas perbedaan identitas.'
                        ],
                        [
                            'id' => 4,
                            'num' => 4,
                            'question' => 'Kedudukan Pancasila sebagai sumber dari segala sumber hukum di Indonesia berarti...',
                            'options' => [
                                'Pancasila dapat diubah oleh undang-undang biasa',
                                'Semua peraturan perundang-undangan tidak boleh bertentangan dengan Pancasila',
                                'Pancasila hanya berlaku untuk aparat negara',
                                'Pancasila menggantikan fungsi undang-undang'
                            ],
                            'correctAnswer' => 'Semua peraturan perundang-undangan tidak boleh bertentangan dengan Pancasila',
                            'explanation' => 'Pancasila adalah norma dasar (grundnorm) tertinggi dalam tertib hukum nasional.'
                        ],
                        [
                            'id' => 5,
                            'num' => 5,
                            'question' => 'Gotong royong membersihkan ruang kelas dan laboratorium sekolah adalah contoh nyata nilai Pancasila yang menumbuhkan...',
                            'options' => ['Individualisme', 'Solidaritas & Tanggung Jawab Sosial', 'Kompetisi', 'Eksklusivitas'],
                            'correctAnswer' => 'Solidaritas & Tanggung Jawab Sosial',
                            'explanation' => 'Gotong royong menumbuhkan empati, kebersamaan, dan kepedulian lingkungan belajar.'
                        ]
                    ]
                ]
            ],
            'bahasa-indonesia' => [
                'id' => 'bahasa-indonesia',
                'slug' => 'bahasa-indonesia',
                'title' => 'Bahasa Indonesia',
                'category' => 'Mapel Umum',
                'teacher' => 'Bpk. Agus Pratama, S.Pd',
                'teacher_initial' => 'AP',
                'room' => 'Ruang Teori X-2',
                'schedule' => '10.15 - 12.15 WIB',
                'session' => 'Jam Ke: 3 - 4',
                'badge' => 'Sesi Mapel Umum',
                'description' => 'Analisis teks laporan hasil observasi, argumentasi ilmiah, dan kaidah ejaan bahasa Indonesia yang disempurnakan (EYD V).',
                'modules' => [
                    [
                        'id' => 'bi-m1',
                        'title' => 'Modul 1 • Teks Laporan Hasil Observasi',
                        'lessons' => [
                            [
                                'id' => 'bi-1-1',
                                'title' => 'Pengertian & Struktur Teks LHO',
                                'status' => 'aktif',
                                'duration' => '20 Menit',
                                'type' => 'materi',
                                'summary' => 'Memahami ciri objektif, faktual, serta tiga struktur utama Teks Laporan Hasil Observasi.',
                                'content' => '<p><strong>Teks Laporan Hasil Observasi (LHO)</strong> adalah teks yang menyajikan informasi umum mengenai suatu objek berdasarkan fakta hasil pengamatan langsung.</p><h3>Struktur Teks LHO</h3><ul><li><strong>Pernyataan Umum / Klasifikasi</strong>: berisi definisi dan pengelompokan objek secara umum.</li><li><strong>Deskripsi Bagian</strong>: menjelaskan rincian bagian, ciri fisik, atau komponen objek yang diamati.</li><li><strong>Deskripsi Manfaat / Simpulan</strong>: memaparkan kegunaan atau fungsi objek dalam kehidupan sehari-hari.</li></ul><div class="bg-blue-50/70 p-4 rounded-xl border border-blue-100 mt-4"><strong>Ciri Bahasa:</strong> Menggunakan kalimat definisi (<em>adalah, merupakan</em>), kata baku, dan tidak memuat opini pribadi penulis.</div>'
                            ],
                            [
                                'id' => 'bi-1-2',
                                'title' => 'Kaidah Kebahasaan & EYD V',
                                'status' => 'aktif',
                                'duration' => '20 Menit',
                                'type' => 'materi',
                                'summary' => 'Penggunaan kata baku, imbuhan, frasa nomina, dan tanda baca sesuai EYD Edisi V.',
                                'content' => '<p>Penulisan laporan ilmiah dan tugas sekolah wajib mengikuti pedoman <strong>Ejaan yang Disempurnakan (EYD) Edisi V</strong> agar pesan tersampaikan dengan jelas dan baku.</p><h3>Poin Penting Kebahasaan</h3><ul><li><strong>Kata Baku</strong>: gunakan <em>analisis</em> (bukan analisa), <em>aktivitas</em> (bukan aktifitas), dan <em>praktik</em> (bukan praktek).</li><li><strong>Penulisan Kata Depan</strong>: <em>di</em> sebagai kata depan ditulis terpisah (<em>di sekolah, di laboratorium</em>), sedangkan sebagai awalan ditulis serangkai (<em>ditulis, diamati</em>).</li><li><strong>Kalimat Efektif</strong>: hemat kata, logis, dan memiliki struktur Subjek-Predikat yang jelas.</li></ul>'
                            ],
                            [
                                'id' => 'bi-kuis-1',
                                'title' => 'Kuis Modul 1: Teks LHO & EYD V',
                                'status' => 'aktif',
                                'duration' => '10 Menit',
                                'type' => 'kuis',
                                'questions' => [
                                    [
                                        'id' => 1,
                                        'type' => 'mcq',
                                        'question' => 'Bagian teks LHO yang berisi definisi umum dan klasifikasi objek disebut...',
                                        'options' => ['Pernyataan Umum', 'Deskripsi Bagian', 'Orientasi', 'Koda'],
                                        'correctAnswer' => 'Pernyataan Umum',
                                        'explanation' => 'Pernyataan umum memuat pembuka berupa definisi dan pengelompokan objek yang diamati.'
                                    ],
                                    [
                                        'id' => 2,
                                        'type' => 'mcq',
                                        'question' => 'Manakah penulisan kata baku yang tepat sesuai EYD V?',
                                        'options' => ['Praktek dan aktifitas', 'Praktik dan aktivitas', 'Analisa dan sistim', 'Resiko dan ijasah'],
                                        'correctAnswer' => 'Praktik dan aktivitas',
                                        'explanation' => 'Bentuk baku dalam KBBI adalah praktik dan aktivitas.'
                                    ],
                                    [
                                        'id' => 3,
                                        'type' => 'mcq',
                                        'question' => 'Penulisan kata depan "di" yang benar terdapat pada kalimat...',
                                        'options' => ['Siswa belajar diruang kelas.', 'Buku itu diletakkan di meja guru.', 'Laporan itu di tulis oleh Ani.', 'Mereka berkumpul dilapangan.'],
                                        'correctAnswer' => 'Buku itu diletakkan di meja guru.',
                                        'explanation' => 'Kata depan "di" yang menunjukkan tempat ditulis terpisah (di meja), sedangkan awalan "di-" ditulis serangkai (diletakkan).'
                                    ]
                                ]
                            ]
                        ]
                    ],
                    [
                        'id' => 'bi-m2',
                        'title' => 'Modul 2 • Teks Eksposisi & Argumentasi',
                        'lessons' => [
                            [
                                'id' => 'bi-2-1',
                                'title' => 'Struktur Teks Eksposisi & Fakta-Opini',
                                'status' => 'terkunci',
                                'duration' => '20 Menit',
                                'type' => 'materi',
                                'summary' => 'Membedakan fakta dan opini serta menyusun tesis, argumentasi, dan penegasan ulang.',
                                'content' => '<p><strong>Teks Eksposisi</strong> bertujuan memaparkan gagasan atau pendapat yang diperkuat oleh fakta dan argumen logis agar pembaca memahami sudut pandang penulis.</p><ul><li><strong>Tesis</strong>: pernyataan pendapat utama penulis.</li><li><strong>Argumentasi</strong>: alasan, data, atau bukti yang mendukung tesis.</li><li><strong>Penegasan Ulang</strong>: simpulan akhir yang memperkuat tesis.</li></ul>'
                            ],
                            [
                                'id' => 'bi-kuis-2',
                                'title' => 'Kuis Modul 2: Eksposisi & Argumentasi',
                                'status' => 'terkunci',
                                'duration' => '10 Menit',
                                'type' => 'kuis',
                                'questions' => [
                                    [
                                        'id' => 1,
                                        'type' => 'mcq',
                                        'question' => 'Bagian teks eksposisi yang berisi data dan bukti pendukung pendapat penulis adalah...',
                                        'options' => ['Tesis', 'Argumentasi', 'Abstrak', 'Resolusi'],
                                        'correctAnswer' => 'Argumentasi',
                                        'explanation' => 'Argumentasi menyajikan alasan logis, fakta, dan data untuk memperkuat tesis.'
                                    ],
                                    [
                                        'id' => 2,
                                        'type' => 'mcq',
                                        'question' => 'Pernyataan berikut yang merupakan fakta adalah...',
                                        'options' => ['Bahasa Indonesia adalah pelajaran paling mudah.', 'SMK Mutuharjo memiliki lab komputer untuk praktik siswa.', 'Menurut saya belajar pagi lebih menyenangkan.', 'Teks eksposisi sebaiknya dibuat singkat saja.'],
                                        'correctAnswer' => 'SMK Mutuharjo memiliki lab komputer untuk praktik siswa.',
                                        'explanation' => 'Fakta merupakan hal atau keadaan yang benar-benar ada dan dapat dibuktikan secara objektif.'
                                    ]
                                ]
                            ]
                        ]
                    ]
                ],
                'quiz' => [
                    'title' => 'Evaluasi Bahasa Indonesia',
                    'passingScore' => 75,
                    'questions' => [
                        [
                            'id' => 1,
                            'type' => 'mcq',
                            'question' => 'Bagian teks LHO yang berisi definisi umum dan klasifikasi objek disebut...',
                            'options' => ['Pernyataan Umum', 'Deskripsi Bagian', 'Orientasi', 'Koda'],
                            'correctAnswer' => 'Pernyataan Umum',
                            'explanation' => 'Pernyataan umum memuat definisi dan klasifikasi awal objek observasi.'
                        ],
                        [
                            'id' => 2,
                            'type' => 'mcq',
                            'question' => 'Manakah penulisan kata baku yang tepat sesuai EYD V?',
                            'options' => ['Praktek dan aktifitas', 'Praktik dan aktivitas', 'Analisa dan sistim', 'Resiko dan ijasah'],
                            'correctAnswer' => 'Praktik dan aktivitas',
                            'explanation' => 'Bentuk baku dalam KBBI adalah praktik dan aktivitas.'
                        ]
                    ]
                ]
            ],
            'informatika-jaringan' => [
                'id' => 'informatika-jaringan',
                'slug' => 'informatika-jaringan',
                'title' => 'Informatika & Jaringan Dasar',
                'category' => 'Kejuruan PPLG',
                'teacher' => 'Bpk. Hendra Gunawan',
                'teacher_initial' => 'HG',
                'room' => 'Lab Cisco & Jaringan',
                'schedule' => '13.00 - 15.00 WIB',
                'description' => 'Topologi jaringan komputer, pengalamatan IPv4, dan pengenalan routing dasar.',
                'modules' => [
                    [
                        'id' => 'ij-m1',
                        'title' => 'Modul 1 • Topologi & Perangkat Jaringan',
                        'lessons' => [
                            [
                                'id' => 'ij-1-1',
                                'title' => 'Mengenal Topologi Star, Bus, dan Mesh',
                                'status' => 'aktif',
                                'duration' => '20 Menit',
                                'type' => 'materi',
                                'summary' => 'Perbandingan topologi jaringan komputer yang umum digunakan di sekolah dan industri.',
                                'content' => '<p><strong>Topologi jaringan</strong> adalah tata letak fisik maupun logis bagaimana komputer dan perangkat saling terhubung.</p><ul><li><strong>Star</strong>: semua perangkat terhubung ke switch/hub pusat; paling mudah dikelola dan jika satu kabel putus, perangkat lain tetap berjalan.</li><li><strong>Bus</strong>: menggunakan satu kabel utama sebagai jalur bersama.</li><li><strong>Mesh</strong>: setiap node saling terhubung langsung untuk keandalan tinggi.</li></ul>'
                            ],
                            [
                                'id' => 'ij-1-2',
                                'title' => 'Dasar Pengalamatan IPv4 & Subnet Mask',
                                'status' => 'aktif',
                                'duration' => '25 Menit',
                                'type' => 'materi',
                                'summary' => 'Memahami struktur 32-bit IPv4, kelas IP, dan fungsi subnet mask.',
                                'content' => '<p>Alamat <strong>IPv4</strong> terdiri dari 32 bit yang dibagi menjadi 4 oktet (misalnya <code>192.168.1.10</code>). Subnet mask seperti <code>255.255.255.0</code> (/24) memisahkan bagian Network ID dan Host ID.</p>'
                            ],
                            [
                                'id' => 'ij-kuis-1',
                                'title' => 'Kuis Modul 1: Jaringan Dasar',
                                'status' => 'aktif',
                                'duration' => '10 Menit',
                                'type' => 'kuis',
                                'questions' => [
                                    [
                                        'id' => 1,
                                        'type' => 'mcq',
                                        'question' => 'Topologi jaringan yang menggunakan switch sebagai titik pusat koneksi adalah...',
                                        'options' => ['Topologi Star', 'Topologi Bus', 'Topologi Ring', 'Topologi Daisy Chain'],
                                        'correctAnswer' => 'Topologi Star',
                                        'explanation' => 'Topologi Star menghubungkan setiap klien ke satu switch atau hub pusat.'
                                    ],
                                    [
                                        'id' => 2,
                                        'type' => 'mcq',
                                        'question' => 'Berapa jumlah bit pada alamat IPv4?',
                                        'options' => ['16 bit', '32 bit', '64 bit', '128 bit'],
                                        'correctAnswer' => '32 bit',
                                        'explanation' => 'IPv4 tersusun atas 4 oktet × 8 bit = 32 bit.'
                                    ]
                                ]
                            ]
                        ]
                    ]
                ],
                'quiz' => [
                    'title' => 'Evaluasi Informatika & Jaringan Dasar',
                    'passingScore' => 75,
                    'questions' => [
                        [
                            'id' => 1,
                            'type' => 'mcq',
                            'question' => 'Topologi jaringan yang menggunakan switch sebagai titik pusat koneksi adalah...',
                            'options' => ['Topologi Star', 'Topologi Bus', 'Topologi Ring', 'Topologi Daisy Chain'],
                            'correctAnswer' => 'Topologi Star',
                            'explanation' => 'Topologi Star menghubungkan setiap klien ke satu switch atau hub pusat.'
                        ]
                    ]
                ]
            ],
            'pemrograman-web-dasar' => [
                'id' => 'pemrograman-web-dasar',
                'slug' => 'pemrograman-web-dasar',
                'title' => 'Pemrograman Web Dasar',
                'category' => 'Kejuruan PPLG',
                'teacher' => 'Bpk. Hendra Gunawan',
                'teacher_initial' => 'HG',
                'room' => 'Lab Komputer 02',
                'schedule' => '10.00 - 12.00 WIB',
                'description' => 'Konsep Responsive Web Design, HTML5 semantik, CSS Grid/Flexbox, dan interaksi DOM.',
                'modules' => [
                    [
                        'id' => 'pwd-m1',
                        'title' => 'Modul 1 • HTML Semantik & CSS Layout',
                        'lessons' => [
                            [
                                'id' => 'pwd-1-1',
                                'title' => 'Struktur HTML5 Semantik',
                                'status' => 'aktif',
                                'duration' => '20 Menit',
                                'type' => 'materi',
                                'summary' => 'Penggunaan tag header, nav, main, section, dan footer untuk aksesibilitas dan SEO.',
                                'content' => '<p>Tag semantik seperti <code>&lt;header&gt;</code>, <code>&lt;main&gt;</code>, <code>&lt;article&gt;</code>, dan <code>&lt;footer&gt;</code> memberi makna jelas pada struktur halaman web.</p>'
                            ],
                            [
                                'id' => 'pwd-kuis-1',
                                'title' => 'Kuis Modul 1: Web Dasar',
                                'status' => 'aktif',
                                'duration' => '10 Menit',
                                'type' => 'kuis',
                                'questions' => [
                                    [
                                        'id' => 1,
                                        'type' => 'mcq',
                                        'question' => 'Properti CSS yang digunakan untuk mengaktifkan tata letak Flexbox adalah...',
                                        'options' => ['display: flex', 'position: flex', 'float: flex', 'align: flex'],
                                        'correctAnswer' => 'display: flex',
                                        'explanation' => 'Flexbox diaktifkan dengan mendeklarasikan display: flex pada container.'
                                    ]
                                ]
                            ]
                        ]
                    ]
                ],
                'quiz' => [
                    'title' => 'Evaluasi Pemrograman Web Dasar',
                    'passingScore' => 75,
                    'questions' => [
                        [
                            'id' => 1,
                            'type' => 'mcq',
                            'question' => 'Properti CSS yang digunakan untuk mengaktifkan tata letak Flexbox adalah...',
                            'options' => ['display: flex', 'position: flex', 'float: flex', 'align: flex'],
                            'correctAnswer' => 'display: flex',
                            'explanation' => 'Flexbox diaktifkan dengan mendeklarasikan display: flex pada container.'
                        ]
                    ]
                ]
            ],
            'desain-grafis-ui' => [
                'id' => 'desain-grafis-ui',
                'slug' => 'desain-grafis-ui',
                'title' => 'Dasar Desain Grafis & UI',
                'category' => 'Kejuruan PPLG',
                'teacher' => 'Ibu Nadia Putri, S.Ds',
                'teacher_initial' => 'NP',
                'room' => 'Studio Multimedia 01',
                'schedule' => '07.30 - 10.00 WIB',
                'description' => 'Prinsip tipografi, hierarki visual, warna, dan pembuatan wireframe antarmuka.',
                'modules' => [
                    [
                        'id' => 'dg-m1',
                        'title' => 'Modul 1 • Prinsip Tata Letak & UI',
                        'lessons' => [
                            [
                                'id' => 'dg-1-1',
                                'title' => 'Hierarki Visual & Tipografi',
                                'status' => 'aktif',
                                'duration' => '20 Menit',
                                'type' => 'materi',
                                'summary' => 'Mengatur kontras, ukuran huruf, dan spasi agar antarmuka mudah dipindai pengguna.',
                                'content' => '<p><strong>Hierarki visual</strong> memandu mata pengguna dari elemen terpenting (judul dan tombol aksi utama) menuju detail pendukung melalui kontras ukuran, bobot huruf, dan warna.</p>'
                            ],
                            [
                                'id' => 'dg-kuis-1',
                                'title' => 'Kuis Modul 1: Desain Grafis & UI',
                                'status' => 'aktif',
                                'duration' => '10 Menit',
                                'type' => 'kuis',
                                'questions' => [
                                    [
                                        'id' => 1,
                                        'type' => 'mcq',
                                        'question' => 'Rancangan kerangka dasar tata letak antarmuka sebelum diberi warna dan detail visual disebut...',
                                        'options' => ['Wireframe', 'Render 3D', 'Rasterisasi', 'Kompresi'],
                                        'correctAnswer' => 'Wireframe',
                                        'explanation' => 'Wireframe adalah sketsa struktur tata letak UI berketelitian rendah sebelum tahap visual akhir.'
                                    ]
                                ]
                            ]
                        ]
                    ]
                ]
            ],
            'pendidikan-agama-islam' => [
                'id' => 'pendidikan-agama-islam',
                'slug' => 'pendidikan-agama-islam',
                'title' => 'Pendidikan Agama Islam',
                'category' => 'Mapel Umum',
                'teacher' => 'Bpk. Ahmad Fauzi, S.Ag',
                'teacher_initial' => 'AF',
                'room' => 'Ruang Teori X-2',
                'schedule' => '10.15 - 12.15 WIB',
                'description' => 'Pembinaan akhlak mulia, etika pergaulan pelajar, dan kajian ayat tematik.',
                'modules' => [
                    [
                        'id' => 'pai-m1',
                        'title' => 'Modul 1 • Akhlak Mulia & Etika Pelajar',
                        'lessons' => [
                            [
                                'id' => 'pai-1-1',
                                'title' => 'Kejujuran & Amanah dalam Menuntut Ilmu',
                                'status' => 'aktif',
                                'duration' => '20 Menit',
                                'type' => 'materi',
                                'summary' => 'Meneladani sifat siddiq dan amanah dalam kehidupan sekolah dan dunia kerja.',
                                'content' => '<p>Kejujuran (<em>siddiq</em>) dan dapat dipercaya (<em>amanah</em>) merupakan fondasi utama akhlak seorang pelajar dalam mengerjakan tugas, ujian, maupun berinteraksi dengan guru dan teman.</p>'
                            ],
                            [
                                'id' => 'pai-kuis-1',
                                'title' => 'Kuis Modul 1: Akhlak Mulia',
                                'status' => 'aktif',
                                'duration' => '10 Menit',
                                'type' => 'kuis',
                                'questions' => [
                                    [
                                        'id' => 1,
                                        'type' => 'mcq',
                                        'question' => 'Sikap menjaga kepercayaan yang diberikan orang lain dengan penuh tanggung jawab disebut...',
                                        'options' => ['Amanah', 'Riya', 'Takabur', 'Ghibah'],
                                        'correctAnswer' => 'Amanah',
                                        'explanation' => 'Amanah berarti dapat dipercaya dan menunaikan tanggung jawab dengan jujur.'
                                    ]
                                ]
                            ]
                        ]
                    ]
                ]
            ],
            'pjok' => [
                'id' => 'pjok',
                'slug' => 'pjok',
                'title' => 'PJOK',
                'category' => 'Mapel Umum',
                'teacher' => 'Bpk. Dedi Kurniawan, S.Pd',
                'teacher_initial' => 'DK',
                'room' => 'Lapangan Utama',
                'schedule' => '13.00 - 15.00 WIB',
                'description' => 'Latihan kebugaran jasmani, teknik dasar permainan bola besar, dan sportivitas.',
                'modules' => [
                    [
                        'id' => 'pjok-m1',
                        'title' => 'Modul 1 • Kebugaran Jasmani',
                        'lessons' => [
                            [
                                'id' => 'pjok-1-1',
                                'title' => 'Komponen Kebugaran Jasmani',
                                'status' => 'aktif',
                                'duration' => '20 Menit',
                                'type' => 'materi',
                                'summary' => 'Mengenal daya tahan, kekuatan, kelenturan, kecepatan, dan kelincahan.',
                                'content' => '<p><strong>Kebugaran jasmani</strong> adalah kemampuan tubuh melakukan aktivitas fisik sehari-hari tanpa mengalami kelelahan yang berarti.</p>'
                            ],
                            [
                                'id' => 'pjok-kuis-1',
                                'title' => 'Kuis Modul 1: Kebugaran Jasmani',
                                'status' => 'aktif',
                                'duration' => '10 Menit',
                                'type' => 'kuis',
                                'questions' => [
                                    [
                                        'id' => 1,
                                        'type' => 'mcq',
                                        'question' => 'Latihan lari jarak jauh dengan kecepatan stabil bertujuan utama meningkatkan...',
                                        'options' => ['Daya tahan jantung dan paru-paru', 'Kelenturan sendi', 'Keseimbangan statis', 'Reaksi sesaat'],
                                        'correctAnswer' => 'Daya tahan jantung dan paru-paru',
                                        'explanation' => 'Lari aerobik melatih ketahanan kardiorespirasi.'
                                    ]
                                ]
                            ]
                        ]
                    ]
                ]
            ],
            'bahasa-inggris' => [
                'id' => 'bahasa-inggris',
                'slug' => 'bahasa-inggris',
                'title' => 'Bahasa Inggris',
                'category' => 'Mapel Umum',
                'teacher' => 'Ibu Rina Kusuma, S.Pd',
                'teacher_initial' => 'RK',
                'room' => 'Ruang Teori X-2',
                'schedule' => '13.00 - 15.00 WIB',
                'description' => 'Technical reading comprehension, professional communication, dan vocabulary.',
                'modules' => [
                    [
                        'id' => 'ing-m1',
                        'title' => 'Modul 1 • Professional Communication',
                        'lessons' => [
                            [
                                'id' => 'ing-1-1',
                                'title' => 'Describing Technical Procedures',
                                'status' => 'aktif',
                                'duration' => '20 Menit',
                                'type' => 'materi',
                                'summary' => 'Menggunakan imperative verbs dan sequence connectors dalam teks prosedur teknis.',
                                'content' => '<p>In technical documentation, we use <strong>imperative verbs</strong> (e.g., <em>Click, Open, Configure</em>) and sequence markers (<em>First, Next, Finally</em>) to give clear instructions.</p>'
                            ],
                            [
                                'id' => 'ing-kuis-1',
                                'title' => 'Quiz Module 1: Procedure Text',
                                'status' => 'aktif',
                                'duration' => '10 Menit',
                                'type' => 'kuis',
                                'questions' => [
                                    [
                                        'id' => 1,
                                        'type' => 'mcq',
                                        'question' => 'Which word is a sequence connector commonly used in a procedure text?',
                                        'options' => ['Finally', 'Because', 'Although', 'However'],
                                        'correctAnswer' => 'Finally',
                                        'explanation' => '"Finally" indicates the last step in a sequence of instructions.'
                                    ]
                                ]
                            ]
                        ]
                    ]
                ]
            ],
            'projek-ipas' => [
                'id' => 'projek-ipas',
                'slug' => 'projek-ipas',
                'title' => 'Projek IPAS',
                'category' => 'Mapel Umum',
                'teacher' => 'Ibu Dewi Lestari, S.Si',
                'teacher_initial' => 'DL',
                'room' => 'Ruang Teori X-2',
                'schedule' => '07.30 - 09.30 WIB',
                'description' => 'Eksperimen sains terapan, analisis fenomena alam, dan proyek ekologi sekolah.',
                'modules' => [
                    [
                        'id' => 'ipas-m1',
                        'title' => 'Modul 1 • Makhluk Hidup & Lingkungannya',
                        'lessons' => [
                            [
                                'id' => 'ipas-1-1',
                                'title' => 'Interaksi Komponen Biotik & Abiotik',
                                'status' => 'aktif',
                                'duration' => '20 Menit',
                                'type' => 'materi',
                                'summary' => 'Memahami hubungan timbal balik antara organisme hidup dan faktor fisik lingkungan.',
                                'content' => '<p>Ekosistem tersusun atas <strong>komponen biotik</strong> (makhluk hidup) dan <strong>komponen abiotik</strong> (air, cahaya matahari, suhu, tanah) yang saling memengaruhi.</p>'
                            ],
                            [
                                'id' => 'ipas-kuis-1',
                                'title' => 'Kuis Modul 1: Ekosistem',
                                'status' => 'aktif',
                                'duration' => '10 Menit',
                                'type' => 'kuis',
                                'questions' => [
                                    [
                                        'id' => 1,
                                        'type' => 'mcq',
                                        'question' => 'Berikut ini yang termasuk komponen abiotik dalam ekosistem adalah...',
                                        'options' => ['Suhu dan cahaya matahari', 'Jamur dan bakteri', 'Tumbuhan hijau', 'Serangga penyerbuk'],
                                        'correctAnswer' => 'Suhu dan cahaya matahari',
                                        'explanation' => 'Komponen abiotik adalah unsur tak hidup seperti suhu, cahaya, air, dan mineral.'
                                    ]
                                ]
                            ]
                        ]
                    ]
                ]
            ],
            'bimbingan-praktikum-pplg' => [
                'id' => 'bimbingan-praktikum-pplg',
                'slug' => 'bimbingan-praktikum-pplg',
                'title' => 'Bimbingan Praktikum PPLG',
                'category' => 'Kejuruan PPLG',
                'teacher' => 'Bpk. Hendra Gunawan',
                'teacher_initial' => 'HG',
                'room' => 'Lab Komputer 02',
                'schedule' => '09.45 - 11.30 WIB',
                'description' => 'Pendampingan praktik pemrograman, review kode, dan konsultasi proyek mini.',
                'modules' => [
                    [
                        'id' => 'bp-m1',
                        'title' => 'Modul 1 • Clean Code & Debugging',
                        'lessons' => [
                            [
                                'id' => 'bp-1-1',
                                'title' => 'Teknik Membaca Error & Debugging Terstruktur',
                                'status' => 'aktif',
                                'duration' => '20 Menit',
                                'type' => 'materi',
                                'summary' => 'Langkah sistematis menemukan sumber bug menggunakan stack trace dan console log.',
                                'content' => '<p>Saat terjadi error, baca pesan kesalahan dan nomor baris pada <em>stack trace</em> terlebih dahulu sebelum mengubah kode secara acak.</p>'
                            ],
                            [
                                'id' => 'bp-kuis-1',
                                'title' => 'Kuis Modul 1: Praktikum PPLG',
                                'status' => 'aktif',
                                'duration' => '10 Menit',
                                'type' => 'kuis',
                                'questions' => [
                                    [
                                        'id' => 1,
                                        'type' => 'mcq',
                                        'question' => 'Langkah awal paling efektif saat menemukan error pada aplikasi web adalah...',
                                        'options' => ['Memeriksa pesan error & baris pada console/log', 'Menghapus seluruh file proyek', 'Mengganti nama folder proyek', 'Mematikan komputer'],
                                        'correctAnswer' => 'Memeriksa pesan error & baris pada console/log',
                                        'explanation' => 'Pesan error dan stack trace menunjukkan lokasi dan penyebab kegagalan kode secara langsung.'
                                    ]
                                ]
                            ]
                        ]
                    ]
                ]
            ]
        ];
    }

    /**
     * Dapatkan detail satu pembelajaran berdasarkan ID (atau slug)
     */
    public static function getCourse(string $courseId): ?array
    {
        $courses = self::getAllCourses();

        // Normalisasi slug/id
        $normalizedId = strtolower(trim($courseId));
        $normalizedId = str_replace(['_', ' '], '-', $normalizedId);

        if (isset($courses[$normalizedId])) {
            $found = $courses[$normalizedId];
            $found['slug'] = $found['slug'] ?? $normalizedId;
            return $found;
        }

        // Cari berdasarkan kemiripan judul atau keyword
        foreach ($courses as $key => $course) {
            if (str_contains($key, $normalizedId) || str_contains($normalizedId, $key)) {
                $course['slug'] = $course['slug'] ?? $key;
                return $course;
            }
        }

        // Jika tidak ada di katalog dummy maupun database guru, kembalikan ruang belajar kosong sesuai mapel (jangan arahkan ke Matematika)
        $subjectName = ucwords(str_replace('-', ' ', $normalizedId));
        $subjectCat = 'Mata Pelajaran';
        $teacherName = 'Guru Pengampu';
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('subjects')) {
                $matchedSubject = \Illuminate\Support\Facades\DB::table('subjects')->get()->first(function ($s) use ($normalizedId) {
                    return \Illuminate\Support\Str::slug((string) $s->name) === $normalizedId;
                });
                if ($matchedSubject) {
                    $subjectName = $matchedSubject->name;
                    $subjectCat = $matchedSubject->category ?: 'Mata Pelajaran';
                    if (\Illuminate\Support\Facades\Schema::hasTable('class_schedules')) {
                        $tName = \Illuminate\Support\Facades\DB::table('class_schedules as cs')
                            ->join('users as u', 'u.id', '=', 'cs.teacher_id')
                            ->where('cs.subject_id', $matchedSubject->id)
                            ->value('u.name');
                        if ($tName) {
                            $teacherName = $tName;
                        }
                    }
                }
            }
        } catch (\Throwable $e) {
            // Abaikan error query opsional
        }

        return [
            'id' => $normalizedId,
            'slug' => $normalizedId,
            'title' => $subjectName,
            'category' => $subjectCat,
            'teacher' => $teacherName,
            'teacher_initial' => mb_strtoupper(mb_substr($teacherName, 0, 2)),
            'room' => 'Ruang Belajar Kelas',
            'schedule' => '-',
            'session' => '-',
            'badge' => $subjectCat,
            'description' => "Belum ada materi pembelajaran yang diterbitkan untuk {$subjectName}.",
            'progressPercent' => 0,
            'progressText' => '0 dari 0 bagian selesai',
            'isEmptyCourse' => true,
            'modules' => [],
        ];
    }
}
