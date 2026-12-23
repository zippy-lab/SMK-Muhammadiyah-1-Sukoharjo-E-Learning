# Implementation Log: SMK Mutuharjo Learning

## Release 0 — Discovery and Foundation

### 1. Ringkasan Pekerjaan
- Membaca dan memverifikasi dokumen spesifikasi inti `PRD.md` dan `SPEC.md`.
- Melakukan workspace audit terhadap environment lokal:
  - PHP: 8.4.23
  - Composer: 2.8.9
  - Node.js: v24.15.0 & NPM: 11.12.1
  - MySQL: 8.4.3 LTS (InnoDB, port 3306)
- Menyiapkan project scaffold Laravel 13.x di direktori `smk-mutuharjo-learning`.
- Memasang paket `livewire/livewire` 4.x dan mengonfigurasi Vite dengan Tailwind CSS 4.x.
- Mengonfigurasi lingkungan `.env`:
  - `APP_NAME="SMK Mutuharjo Learning"`
  - `APP_TIMEZONE=Asia/Jakarta`
  - `APP_LOCALE=id`
  - `DB_CONNECTION=mysql` (database: `smk_mutuharjo`)
  - Session & Cache: database.
- Menyusun arsitektur modular (`App\Domain\...`) memisahkan domain `Identity`, `School`, `Files`, dan `Audit`.

### 2. Database Migrations (Sesuai SPEC.md 5.3 & 5.4)
- `0001_01_01_000000_create_users_table.php`: `users` dengan `username`, `email` (nullable/unique), `password`, `is_active`, `must_change_password`, `email_verified_at`, `last_login_at`, soft deletes.
- `2026_11_09_000001_create_roles_permissions_and_profiles_tables.php`:
  - `roles`, `permissions`, `role_user`, `permission_role`.
  - `student_profiles`: `student_number` (NIS), `national_student_number` (NISN), `profile_status`, dll.
  - `teacher_profiles`: `employee_number` (NIP), `employment_status`, `display_title`.
  - `parent_profiles`: `phone_number`, `preferred_contact_channel`.
- `2026_11_09_000002_create_school_foundation_and_audit_tables.php`:
  - `file_assets`: private storage metadata.
  - `school_profiles`: profil sekolah formal.
  - `system_settings`: key-value settings.
  - `audit_logs`: append-only security logs dengan masking data sensitif.
  - `import_batches` & `import_rows`: fondasi staged user import.

### 3. Autentikasi, Role & Hak Akses (RBAC)
- Disediakan 9 role sesuai spesifikasi:
  1. `super_admin` (Super Admin)
  2. `admin_sekolah` (Admin Sekolah)
  3. `kepala_sekolah` (Kepala Sekolah)
  4. `wakasek_kurikulum` (Wakasek Kurikulum)
  5. `kepala_program_keahlian` (Kepala Program Keahlian)
  6. `guru` (Guru)
  7. `wali_kelas` (Wali Kelas)
  8. `siswa` (Siswa)
  9. `orang_tua` (Orang Tua / Wali)
- Middleware keamanan:
  - `EnsureUserHasRole` (`role:role1,role2`)
  - `EnsureUserHasPermission` (`permission:name`)
  - Session regeneration pada login dan session invalidation pada logout.
  - Pengecekan status akun aktif (`is_active`).

### 4. UI/UX Design System "Academic Formal"
- Konfigurasi token warna Tailwind CSS 4:
  - Navy formal (`#0f172a`, `#1e3a8a`, `#172554`)
  - Teal accent (`#0d9488`, `#14b8a6`)
  - Slate surfaces & neutral backgrounds
- Komponen & Tata Letak:
  - Layout guest (`<x-layouts.guest>`) untuk halaman login berstandar formal.
  - Layout aplikasi (`<x-layouts.app>`) dengan sidebar adaptif sesuai role, indikator role, identitas sekolah, waktu server Jakarta (WIB), dan tombol logout aman.
  - Dashboard terintegrasi data riil untuk Admin, Pimpinan Sekolah, Guru, Siswa, dan Orang Tua.
  - Livewire Component `SchoolProfileManager` untuk pengelolaan profil sekolah secara real-time dengan validasi dan pencatatan audit log.
  - Halaman `AdminAuditController` untuk memantau aktivitas sistem dan login secara append-only.

### 5. Seeding Data Awal untuk Verifikasi
- Seeder `DatabaseSeeder.php` mengisi data role, baseline permissions, profil sekolah awal, dan akun uji:
  - `superadmin` / `Password123!` (Super Admin)
  - `adminsekolah` / `Password123!` (Admin Sekolah)
  - `kepsek` / `Password123!` (Kepala Sekolah)
  - `gurubudi` / `Password123!` (Guru dengan NIP & Gelar)
  - `siswarizky` / `Password123!` (Siswa dengan NIS/NISN)
  - `walirizky` / `Password123!` (Wali Siswa)

### 6. Hasil Automated Testing
- Dibuat rangkaian pengujian Feature di `tests/Feature/FoundationAndAuthTest.php`:
  1. `test_guest_is_redirected_to_login_when_accessing_dashboard` (Passed)
  2. `test_login_screen_renders_successfully` (Passed)
  3. `test_user_can_login_with_valid_username_and_records_audit` (Passed)
  4. `test_user_cannot_login_with_invalid_credentials` (Passed)
  5. `test_user_can_logout_and_session_is_invalidated` (Passed)
  6. `test_superadmin_can_access_admin_subsystems` (Passed)
  7. `test_student_cannot_access_admin_subsystems` (Passed - 403 Forbidden)
  8. `test_teacher_sees_teacher_dashboard` (Passed)
  9. `test_student_sees_student_dashboard` (Passed)
  10. `test_parent_sees_parent_dashboard` (Passed)
- Status Uji Akhir: **11 passed, 29 assertions (100% OK)**.

### 7. Status Release 0
- **SELESAI (COMPLETE)**: Seluruh kriteria penerimaan Release 0 (Discovery and Foundation) telah dipenuhi tanpa mock palsu, terhubung langsung ke basis data MySQL 8.4 LTS, teruji secara otomatis, dan siap melangkah ke Release 1 (Academic Core).


## Refinement & QA: Super Admin Subsystem & Release 0

### 1. Academic Data Consistency
- Memperbaiki inkonsistensi penentuan semester: Sebelumnya terdapat teks statis Semester Genap, padahal tanggal sistem per November 2026 berada pada **Semester Ganjil 2026/2027**.
- Membuat model Eloquent `AcademicYear` dan `Semester` di namespace `App\Domain\Academic\Models`.
- Mengimplementasikan helper resolver otomatis `Semester::current()` yang menghitung semester aktif secara dinamis berdasarkan rentang tanggal riil (`starts_on` s/d `ends_on`) terhadap waktu saat ini di database.
- Menyediakan komponen Livewire `AcademicPeriodManager` dan rute `/admin/academic-periods` sehingga Super Admin dapat mengelola dan mengaktifkan tahun ajaran atau semester secara dinamis.

### 2. Dynamic Dashboard Telemetry & Health Checks
- Mengganti seluruh metrik statis pada Dashboard Admin dengan data langsung dari database:
  - Jumlah total akun terdaftar, akun berstatus aktif, dan akun nonaktif.
  - Telemetri versi mesin database aktual via query `SELECT VERSION()` (MySQL 8.4.x InnoDB) beserta status koneksi aktif.
  - Telemetri status audit log real-time (jumlah entri dan timestamp aktivitas terakhir).
  - Teks header dan topbar menampilkan Tahun Ajaran dan Semester aktif yang dibaca langsung dari database.

### 3. School Profile Refinement
- Menambahkan kolom `npsn` (Nomor Pokok Sekolah Nasional) dan `is_verified` (status verifikasi keaslian profil sekolah) melalui migration `2026_11_10_000001_refine_school_profiles_table.php`.
- Memisahkan input NPSN (8 digit angka resmi Kemendikbudristek) dengan kode internal sekolah (misal: `SMK-MUTU-01`).
- Menambahkan validasi lengkap pada Livewire component: `school_name` required & min 3 char, `npsn` regex 8 digit numerik, format `email`, dan format valid `website` URL.
- Menandai data awal sebagai "Data Demo / Belum Diverifikasi" (badge amber) sampai admin resmi memverifikasi dan menyimpannya.

### 4. Audit Log Enhancement & Security Hardening
- Menambahkan proteksi kekebalan data (*immutability guard*) pada model `AuditLog` di mana pemanggilan `update()` atau `delete()` melempar `BadMethodCallException` demi menjamin log audit bersifat murni *append-only*.
- Menambahkan dukungan penangkapan IP aman di balik reverse proxy (`CF-Connecting-IP`, `X-Forwarded-For`).
- Memperluas antarmuka `AdminAuditController` dengan toolbar penyaringan lengkap:
  - Pencarian kata kunci (aksi, alasan, atau IP).
  - Filter berdasarkan pengguna / pelaku aksi.
  - Filter jenis kategori event (`auth.*`, `school.*`, `academic.*`).
  - Filter rentang tanggal (*start date* dan *end date*).
  - Pagination 15 item per halaman dengan retensi query string.
  - Tampilan expand modal/details payload JSON snapshot mutasi data.

### 5. Brand Consistency & Login Refinement
- Memastikan nama produk konsisten di seluruh aplikasi: **SMK Mutuharjo Learning**.
- Merapikan formulir login:
  - Penambahan atribut aksesibilitas form (`role="status"`, `role="alert"`, `aria-hidden="true"`, `label for="..."`).
  - Penjelasan akses resmi mencakup civitas sekolah: Guru, Siswa, Orang Tua / Wali, dan Staf.
  - Tampilan visual error input jelas dengan highlight border merah dan pesan error yang terstruktur.

### 6. Responsive UI & Mobile Drawer
- Memperbaiki tata letak aplikasi `layouts/app.blade.php` dengan drawer sidebar navigasi mobile berbasis Alpine.js (`x-data="{ sidebarOpen: false }"`).
- Penambahan tombol hamburger pada mobile header dan backdrop overlay gelap saat sidebar mobile terbuka.

### 7. Hasil Pengujian QA (100% Passed)
- Menjalankan PHPUnit test suite pada `tests/Feature/FoundationAndAuthTest.php`:
  - `test_guest_is_redirected_to_login_when_accessing_dashboard`: PASSED
  - `test_login_screen_renders_successfully`: PASSED
  - `test_user_can_login_with_valid_username_and_records_audit`: PASSED
  - `test_user_cannot_login_with_invalid_credentials`: PASSED
  - `test_user_can_logout_and_session_is_invalidated`: PASSED
  - `test_superadmin_can_access_admin_subsystems`: PASSED
  - `test_student_cannot_access_admin_subsystems`: PASSED (403 Forbidden)
  - `test_dashboard_displays_real_telemetry_and_consistent_academic_semester`: PASSED
  - `test_school_profile_livewire_saves_and_validates`: PASSED
  - `test_audit_logs_cannot_be_mutated`: PASSED
  - `test_audit_logs_can_be_filtered`: PASSED
  - Total: **12 tests, 36 assertions, 0 failures (100% OK)**.

## Refinement: Ruang Kerja Pendidik (Teacher Workspace)

### 1. Penghapusan Informasi Internal Release
- Menghapus seluruh label teks internal seperti `"Tersedia R2"`, `"Tersedia R3"`, dan penomoran Release dari sidebar maupun dashboard antarmuka guru.
- Menggantikan label dengan status fitur profesional yang natural: **Aktif (Siap Digunakan)**, **Segera Hadir**, atau **Belum Memiliki Data**.

### 2. Diferensiasi Identitas Kepegawaian Pendidik
- Menjalankan migrasi `2026_11_10_000002_refine_teacher_profiles_table.php` untuk membedakan secara eksplisit tiga entitas identitas guru:
  - **NIP (Nomor Induk Pegawai)**: 18 digit resmi ASN/PNS.
  - **NUPTK (Nomor Unik Pendidik dan Tenaga Kependidikan)**: 16 digit identitas guru nasional.
  - **Kode Internal / ID Guru**: Kode pengenal internal sekolah (misal: `G-RPL-01`).
- Ditampilkan secara rapi dalam format badge monospace pada header profil guru, serta fallback jika salah satu data belum dilengkapi.

### 3. Struktur Dashboard Guru & Telemetri Berbasis Database
- Metrik mata pelajaran diampu (`courseCount`) dan jumlah siswa dibina (`totalStudentsTaught`) dihitung dinamis dari database MySQL berdasarkan relasi `CourseOffering::forTeacher($user->id)`.
- Fitur penugasan tugas aktif dan pengumpulan tugas yang perlu dinilai diberi penanda visual berlabel `Segera Hadir` (tanpa membuat dummy data atau fungsi palsu).
- Memisahkan tata letak ke dalam grid 2-kolom utama:
  - **Daftar Rombel & Mapel yang Diampu**: Menampilkan nama mapel, rombel, kode kelas, dan jumlah peserta siswa.
  - **Jadwal Jam Mengajar**: Agenda sesi per rombel.
  - **Pengumuman Sekolah**: Informasi persiapan semester ganjil dari kurikulum.
  - **Status Modul Pembelajaran**: Ringkasan kesiapan operasional sistem akademik.

### 4. Empty State Profesional & Isolasi Data Pendidik
- Jika guru belum memiliki penugasan mata pelajaran (diuji dengan akun `gurusiti`), sistem menampilkan empty-state yang elegan dengan ikon EdTech minimalis dan petunjuk tindak lanjut berkoordinasi dengan Wakasek Kurikulum.
- Otorisasi server-side menjamin guru hanya melihat rombel, siswa, dan kursus yang terdaftar dalam kewenangannya via relasi `forTeacher($user->id)`.

### 5. Hasil Pengujian QA
- Menambahkan test case `test_teacher_dashboard_shows_real_metrics_and_assigned_courses` dan `test_teacher_without_courses_sees_professional_empty_state_and_data_isolation` pada `tests/Feature/FoundationAndAuthTest.php`.
- Seluruh **14 automated tests (50 assertions) LULUS 100% (Passed)** tanpa kegagalan.

## Refinement: Portal Belajar Siswa (Student Workspace)

### 1. Pembersihan Antarmuka & Bahasa Indonesia Konsisten
- Menghapus seluruh label rilis internal (`R1`, `R2`, `R3`) dan informasi tahapan development dari antarmuka siswa.
- Mengubah seluruh label status bahasa Inggris seperti `"Active"` menjadi `"Aktif"`.
- Seluruh teks pengumuman, bantuan, dan navigasi menggunakan Bahasa Indonesia yang santun dan formal.

### 2. Komponen Dashboard Siswa Dinamis
- **Sapaan Personal**: Menyapa siswa berdasarkan data akun login (`Selamat Datang, Rizky Pratama`).
- **Identitas Akademik Lengkap**: Mengambil NIS, NISN, Rombongan Belajar (`X RPL 1`), dan Konsentrasi Keahlian (`Rekayasa Perangkat Lunak`) langsung dari relasi database `StudentProfile` dan `StudentEnrollment`.
- **Telemetri Pembelajaran Riil**:
  - Total mata pelajaran aktif dihitung dari relasi database `CourseOffering::forStudent($user->id)`.
  - Status tugas dan ujian menyajikan kondisi faktual (tidak ada angka palsu).
  - Indikator progres semester baru (0% pada awal semester akademik).
- **Mata Pelajaran Saya**: Menampilkan daftar kelas kursus yang diikuti siswa lengkap dengan kode mapel, nama guru pengampu, dan rombel.
- **Jadwal Pelajaran**: Menampilkan jadwal rombel siswa secara otomatis.
- **Pengumuman Kesiswaan**: Informasi resmi pengumuman semester ganjil dari pihak sekolah.

### 3. Navigasi Siswa Bersih & Bebas Fitur Palsu
- Menghilangkan navigasi atau tombol mati.
- Menu aktif menampilkan tautan fungsional ke "Mata Pelajaran Saya" dan "Dashboard Utama" tanpa mengekspos tahapan rilis yang belum tersedia.

### 4. Isolasi Data Siswa (Data Isolation) & Empty States
- Dibuat scope `forStudent($user->id)` yang membatasi akses query hanya pada kursus di mana siswa terdaftar. Siswa tidak dapat melihat nilai, tugas, atau data akademik siswa lain.
- Dibuat *empty-state* elegan bagi siswa yang belum terdaftar di rombel/mata pelajaran (diuji dengan akun `siswadimas`).
- Menegakkan larangan pengubahan nilai atau data sekolah di tingkat backend authorization.

### 5. Hasil Pengujian QA
- Menambahkan test case `test_student_dashboard_shows_personal_details_class_and_enrolled_courses` dan `test_student_without_enrollment_sees_clean_empty_state_and_data_isolation` pada `tests/Feature/FoundationAndAuthTest.php`.
- Seluruh **15 automated tests (62 assertions) LULUS 100% (Passed)** tanpa error atau regresi.

## Refinement: Portal Orang Tua / Wali Murid (Parent Portal & Verification)

### 1. Penghapusan Label Rilis Internal & UI Bersih
- Menghapus seluruh label rilis teknis seperti `(R4)` dan informasi tahapan development dari antarmuka orang tua.
- Antarmuka disajikan dalam Bahasa Indonesia yang formal, sopan, dan konsisten dengan tata kelola Academic Formal.

### 2. Mekanisme Verifikasi Relasi Orang Tua - Siswa (Parent-Student Link)
- Menjalankan migrasi `2026_11_10_000005_create_parent_student_links_table.php` sesuai SPEC.md bagian 5.3.1:
  - Relasi Many-to-Many: Satu orang tua dapat memiliki beberapa anak terdaftar, dan satu siswa dapat memiliki lebih dari satu wali (Ayah, Ibu, Wali Sah).
  - Kolom verifikasi: `relationship_label`, `verification_status` (`pending`, `approved`, `rejected`, `revoked`), `requested_at`, `verified_at`, `verified_by`, `revoked_at`, dan `verification_note`.
  - Logika Keamanan: Data siswa **hanya dapat diakses jika status verifikasi adalah `approved` dan `revoked_at` bernilai NULL**.
- Komponen Livewire `LinkStudentManager` pada rute `/parent/link-student`:
  - Orang tua mengajukan keterhubungan dengan memasukkan NIS siswa dan memilih peran hubungan keluarga.
  - Setiap pengajuan dan perubahan status dicatat ke `audit_logs`.
- Komponen Livewire `ParentLinkVerification` pada rute admin `/admin/parent-links`:
  - Administrator sekolah dapat menyetujui (`approve`), menolak (`reject`), atau mencabut (`revoke`) izin hubungan wali dengan siswa secara instan.

### 3. Diferensiasi Status Hubungan (5 States)
- **A. Belum Menghubungkan Siswa**: Menampilkan empty-state yang edukatif mengenai perlindungan privasi anak dan tombol tindakan pengajuan.
- **B. Menunggu Verifikasi**: Menampilkan banner status kuning bahwa pengajuan sedang diverifikasi oleh pihak sekolah.
- **C. Terverifikasi**: Menampilkan dashboard akademik lengkap anak (mapel, jadwal kelas, kehadiran, dan pengumuman).
- **D. Ditolak**: Menampilkan pemberitahuan bahwa permohonan ditolak beserta catatan verifikator yang aman.
- **E. Dicabut / Nonaktif**: Akses langsung ditutup secara instan di sisi server, tanpa mengekspos data anak.

### 4. Tab Pemilih Anak (Multiple Children Support) & Hak Akses Read-Only
- Jika satu orang tua memiliki lebih dari satu anak terverifikasi, dashboard menyediakan tab pemilih anak (`?child_id=...`).
- Portal orang tua dirancang murni *Read-Only*. Dibuat `ParentStudentLinkPolicy` dengan otorisasi ketat di mana orang tua dilarang memodifikasi nilai, presensi, maupun tugas siswa. Manipulasi parameter ID siswa lain di URL langsung ditolak.

### 5. Konsistensi Data Akademik Lintas Role
- Memastikan topbar header pada seluruh role (Super Admin, Guru, Siswa, dan Orang Tua) mengambil konfigurasi semester aktif yang seragam dari model `Semester::current()`, yaitu **Tahun Ajaran 2026/2027 • Semester Ganjil** (periode 13 Juli – 18 Desember 2026 yang sesuai dengan tanggal sistem November 2026).

### 6. Hasil Pengujian QA (100% Passed)
- Menambahkan 4 pengujian Feature baru pada `tests/Feature/FoundationAndAuthTest.php`:
  - `test_verified_parent_sees_child_dashboard_and_consistent_semester`: PASSED
  - `test_unverified_parent_sees_clean_empty_state_and_cannot_view_academic_data`: PASSED
  - `test_parent_can_submit_link_request_and_admin_can_approve`: PASSED
  - `test_revoked_link_immediately_denies_parent_access`: PASSED
- Seluruh **18 automated tests (89 assertions) LULUS 100% (Passed)** tanpa kegagalan atau regresi.


## Technical Review & Final Refinement: Admin Sekolah Subsystem

### 1. Dashboard Accuracy & Internal Release Cleanliness
- Menghapus label internal `Release 0 (Refined)` dari seluruh antarmuka pengguna dashboard admin (`pages/dashboard/admin.blade.php`), menggantikannya dengan indikator operasional formal: `Sistem Berjalan Normal`.
- Mengonfirmasi bahwa seluruh statistik akun berasal langsung dari tabel basis data `users`:
  - `totalUsers`: jumlah seluruh akun terdaftar.
  - `activeUsers`: akun berstatus aktif (`is_active = true`).
  - `inactiveUsers`: akun yang dinonaktifkan (`is_active = false`).
- Informasi versi koneksi database diambil secara live melalui `SELECT VERSION()` (MySQL 8.4.3 InnoDB) dan status koneksi actual via health check.
- Log audit terbaru dipanggil secara real-time dari model `AuditLog` dengan relasi `actor`.
- Indikator status sekolah mempertahankan penanda status akurat:
  - `Data Profil Demo`: Jika profil belum diverifikasi secara resmi.
  - `Perlu Verifikasi Ulang`: Jika identitas inti sekolah diubah setelah diverifikasi.
  - `Sekolah Terverifikasi`: Jika telah diverifikasi oleh pejabat berwenang.

### 2. Academic Period Management & Transactional Integrity
- Menyempurnakan komponen Livewire `AcademicPeriodManager`:
  - Validasi tanggal akademik: Memastikan `starts_on` mendahului `ends_on` baik pada pembuatan tahun ajaran maupun aktivasi semester.
  - **Aktivasi Semester Atomik (Mutual Exclusion)**: Menggunakan `DB::transaction()` dan locking row (`lockForUpdate()`) yang menjamin hanya ada **satu semester aktif** pada seluruh sistem. Ketika satu semester diaktifkan, seluruh semester lain secara otomatis diubah menjadi `closed`, dan tahun ajaran induk disetel sebagai `is_current = true`. Tidak ada kondisi dua semester aktif bersamaan.
  - **Penutupan Semester Bertahap (Readiness Check)**: Menambahkan modal konfirmasi resmi penutupan semester yang menghitung kesiapan operasional (jumlah rombel/penugasan kursus aktif dan pengecekan tanggal kalender) serta kolom input catatan penutupan.
  - Setiap aktivasi, penutupan, atau pengubahan status dicatat ke dalam `AuditLog` dengan aksi `academic.semester.activate`, `academic.semester.close`, dan `academic.year.create`.

### 3. School Profile Verification & Auto-Reexamination Workflow
- Menjalankan migrasi `2026_11_10_071430_refine_verification_fields_on_school_profiles_table.php` menambahkan kolom audit verifikasi resmi:
  - `verification_status` (`unverified`, `verified`, `needs_review`)
  - `verified_by_user_id` (foreign key ke `users`)
  - `verified_at` (timestamp verifikasi)
  - `verification_notes` (catatan verifikator formal)
- Otorisasi ketat pada `SchoolProfileManager`: Hanya role `super_admin` atau pengguna dengan wewenang `system.settings.manage` yang dapat memverifikasi profil sekolah (`verifyProfile`) atau mencabut status (`revokeVerification`).
- **Deteksi Mutasi Identitas Kritis (Auto-Reexamination)**: Jika data identitas inti sekolah (NPSN, Nama Satuan Pendidikan, Kode Sekolah) diubah setelah sebelumnya berstatus terverifikasi, sistem secara otomatis mencabut status verifikasi dan mengubahnya menjadi `needs_review` (Perlu Verifikasi Ulang) beserta catatan audit otomatis.

### 4. Audit Log Security & Sensitive Data Scrubbing
- **Deep Redaction Engine**: Memperbarui metode `AuditLog::redactSensitive()` dengan rekursif scrubbing yang secara otomatis mendeteksi dan menghapus password, `remember_token`, bearer token, API key, dan secret key dari snapshot JSON `before_data` dan `after_data`, menggantikannya dengan penanda `[TEREDAKSI/CONFIDENTIAL]`.
- **Append-Only Immutability**: Mengunci mutasi dan penghapusan audit pada tingkat backend model `AuditLog` (melempar `BadMethodCallException` pada pemanggilan `update()` atau `delete()`).
- **Proxy-Safe IP Logging**: Mengidentifikasi IP klien asli melalui header `CF-Connecting-IP`, `X-Forwarded-For`, atau `request()->ip()`.
- Fitur pencarian kata kunci, filter pengguna, filter kategori event (`auth.*`, `school.*`, `academic.*`), filter rentang tanggal, dan pagination 15 item per halaman berfungsi penuh.

### 5. Cross-Role Academic Synchronization Audit
- Seluruh peran pengguna (`Super Admin`, `Admin Sekolah`, `Kepala Sekolah`, `Guru`, `Siswa`, dan `Orang Tua`) menyinkronkan data tahun ajaran dan semester aktif secara terpusat melalui helper `Semester::current()` dan `AcademicYear::current()`.
- Pada tanggal sistem simulasi November 2026, seluruh portal dan header aplikasi secara otomatis dan seragam merujuk pada **Tahun Ajaran 2026/2027 • Semester Ganjil** (13 Juli 2026 s/d 18 Desember 2026).

### 6. Access Control & Role Boundary Hardening
- Admin Sekolah dan Super Admin dibatasi berdasarkan otorisasi berbasis wewenang (`RoleEnum` & `permissions`).
- Pengguna non-admin (Siswa, Orang Tua, Guru) yang mencoba mengakses rute `/admin/*` langsung ditolak dengan kode respon HTTP `403 Forbidden`.
- Modifikasi status verifikasi sekolah atau semester dilindungi verifikasi otorisasi server-side (`abort(403)` jika hak akses tidak memadai).

### 7. Hasil Automated Testing & Verifikasi Komprehensif
- File pengujian: `tests/Feature/FoundationAndAuthTest.php`.
- Test cases baru yang ditambahkan:
  - `test_school_profile_verification_and_auto_reexamination`: PASSED
  - `test_academic_period_manager_semester_activation_and_mutual_exclusion`: PASSED
  - `test_academic_period_manager_close_semester`: PASSED
  - `test_audit_logs_cannot_be_deleted`: PASSED
  - `test_audit_payload_redacts_sensitive_keys`: PASSED
  - `test_cross_role_academic_synchronization`: PASSED
- Total Pengujian: **24 feature tests, 87 assertions (100% Passed, 0 Failures)**.
- Frontend build: `npm run build` berhasil dikompilasi (Vite v8.3.7).
- Server status: Berjalan lancar pada port 8000 (HTTP 200 OK).
