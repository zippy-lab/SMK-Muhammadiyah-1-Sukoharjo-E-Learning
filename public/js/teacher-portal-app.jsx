const { useState, useEffect, useRef } = React;
const { Icons, RichTextEditor, defaultInitialCourses, StructureGuideModal } = window;

function TeacherHeaderAvatar() {
    let saved = {};
    try {
        const key = window.__AUTH_TEACHER__?.avatarStorageKey || 'smk_mutuharjo_avatar_v2';
        saved = JSON.parse(localStorage.getItem(key) || 'null') || {};
    } catch (e) { }
    const isFemale = Boolean(window.__AUTH_TEACHER__?.isFemale || window.__AUTH_TEACHER__?.gender === 'P' || saved.base === 'guru-cewe');
    if (isFemale) {
        const femaleExprMap = {
            'senyum': '/assets/avatars/guru-cewe/asset wajah guru cewe/ekspresi-ibu-muda-senyum.png',
            'tertawa': '/assets/avatars/guru-cewe/asset wajah guru cewe/ekspresi-ibu-muda-tertawa.png',
        };
        const exprSrc = femaleExprMap[saved.expr] || femaleExprMap.senyum;
        return (
            <div className="w-9 h-9 rounded-full bg-[#cbe5fd] overflow-hidden shadow-xs border-2 border-white ring-1 ring-slate-200 relative shrink-0">
                <div className="relative w-full h-full pointer-events-none select-none" style={{ transform: 'scale(2.45)', transformOrigin: '50% 3%' }}>
                    <img src="/assets/avatars/guru-cewe/Avatar guru Indonesia tanpa hijab.png" alt="Avatar Guru" className="absolute inset-0 z-10 w-full h-full object-contain" />
                    <img src={exprSrc} alt="" className="absolute z-20 object-contain" style={{ width: '17%', left: '41.5%', top: '7.1%', maxWidth: 'none', height: 'auto' }} />
                    <img src="/assets/avatars/guru-cewe/asset jilbab guru/Hijab Khaki Chibi dengan Lipatan Lembut.png" alt="" className="absolute z-30 object-fill" style={{ width: '41.5%', left: '29.2%', top: '-1.5%', maxWidth: 'none', height: '53.5%' }} />
                </div>
            </div>
        );
    }
    const base = 'guru-cowo';
    const hairMap = {
        'belah-samping': '/assets/avatars/guru-cowo/rambut/Rambut belah samping klasik hitam-1.png',
        'crew-cut': '/assets/avatars/guru-cowo/rambut/Rambut crew cut hitam bertekstur-2.png',
        'quiff': '/assets/avatars/guru-cowo/rambut/Rambut quiff pendek cokelat gelap-3.png',
        'bergelombang': '/assets/avatars/guru-cowo/rambut/Rambut bergelombang sapuan samping beruban-4.png',
    };
    const hairStyleMap = {
        'belah-samping': { width: '52%', left: '24.15%', top: '-5.4%' },
        'crew-cut': { width: '46.8%', left: '26.6%', top: '-1.8%' },
        'quiff': { width: '62%', left: '19.05%', top: '-2.2%' },
        'bergelombang': { width: '55.5%', left: '22.3%', top: '-0.6%' },
    };
    const exprMap = {
        'senyum': '/assets/avatars/guru-cowo/ekspresi/ekspresi-guru-senyum.png',
        'tertawa': '/assets/avatars/guru-cowo/ekspresi/ekspresi-guru-tertawa.png',
        'kaget': '/assets/avatars/guru-cowo/ekspresi/ekspresi-guru-kaget.png',
        'serius': '/assets/avatars/guru-cowo/ekspresi/ekspresi-guru-serius.png',
    };
    const exprStyleMap = {
        'senyum': { width: '28%', left: '35.45%', top: '15%' },
        'tertawa': { width: '28%', left: '36.72%', top: '15%' },
        'kaget': { width: '28%', left: '36.72%', top: '16.8%' },
        'serius': { width: '28%', left: '35.45%', top: '16.2%' },
    };
    const glassesMap = {
        'bulat-hitam': '/assets/avatars/cowo/kacamata/kacamata-bulat-hitam.png',
        'kotak-abu': '/assets/avatars/cowo/kacamata/kacamata-kotak-abu.png',
        'kotak-amber': '/assets/avatars/cowo/kacamata/kacamata-kotak-amber.png',
        'oval-biru': '/assets/avatars/cowo/kacamata/kacamata-oval-biru.png',
    };
    const hairKey = hairMap[saved.hair] ? saved.hair : 'belah-samping';
    const exprKey = exprMap[saved.expr] ? saved.expr : 'senyum';
    const glassesSrc = saved.glasses && saved.glasses !== 'none' ? glassesMap[saved.glasses] : null;
    return (
        <div className="w-9 h-9 rounded-full bg-[#cbe5fd] overflow-hidden shadow-xs border-2 border-white ring-1 ring-slate-200 relative shrink-0">
            <div className="relative w-full h-full pointer-events-none select-none" style={{ transform: 'scale(1.95)', transformOrigin: '50% 0%' }}>
                <img src={`/assets/avatars/${base}/base.png`} alt="Avatar Guru" className="absolute z-10 object-contain" style={{ width: '68%', left: '16.35%', top: '3%', maxWidth: 'none', height: 'auto' }} />
                <img src={exprMap[exprKey]} alt="" className="absolute z-20 object-contain" style={exprStyleMap[exprKey]} />
                <img src={hairMap[hairKey]} alt="" className="absolute z-30 object-contain" style={hairStyleMap[hairKey]} />
                {glassesSrc && <img src={glassesSrc} alt="" className="absolute z-40 object-contain" style={{ width: '31%', left: '34.5%', top: '12.2%' }} />}
            </div>
        </div>
    );
}

function TeacherPortalApp() {
    const teacherNavStorageKey = 'smk_mutuharjo_teacher_portal_nav_v1';
    const readSavedTeacherNav = () => {
        try {
            const raw = localStorage.getItem(teacherNavStorageKey);
            return raw ? JSON.parse(raw) : {};
        } catch (e) {
            return {};
        }
    };
    const initialTeacherNav = readSavedTeacherNav();

    const homeroomInit = (window.__DB_HOMEROOM_DATA__ && typeof window.__DB_HOMEROOM_DATA__ === 'object')
        ? window.__DB_HOMEROOM_DATA__
        : { isHomeroomTeacher: false, classes: [] };
    const isHomeroomTeacher = Boolean(homeroomInit.isHomeroomTeacher && Array.isArray(homeroomInit.classes) && homeroomInit.classes.length > 0);
    const [homeroomClasses, setHomeroomClasses] = useState(Array.isArray(homeroomInit.classes) ? homeroomInit.classes : []);
    const [selectedHomeroomClassId, setSelectedHomeroomClassId] = useState(
        Array.isArray(homeroomInit.classes) && homeroomInit.classes.length > 0 ? homeroomInit.classes[0].id : null
    );
    const [homeroomNoteModal, setHomeroomNoteModal] = useState(null);
    const [isSavingHomeroomNote, setIsSavingHomeroomNote] = useState(false);
    const [homeroomSubTab, setHomeroomSubTab] = useState('students');
    const [homeroomSearch, setHomeroomSearch] = useState('');

    // State Rekap Nilai 2-Tahap
    const gradeRecapInit = (window.__DB_TEACHER_GRADE_RECAP__ && typeof window.__DB_TEACHER_GRADE_RECAP__ === 'object')
        ? window.__DB_TEACHER_GRADE_RECAP__
        : { kkm: 75, cards: [] };
    const gradeRecapCards = Array.isArray(gradeRecapInit.cards) ? gradeRecapInit.cards : [];
    const gradeKkm = Number(gradeRecapInit.kkm || 75);
    const [selectedGradeCardId, setSelectedGradeCardId] = useState(window.__INITIAL_TEACHER_CLASS_SUBJECT_ID__ || null);
    const [gradeRecapTab, setGradeRecapTab] = useState('all'); // 'all' | 'tasks' | 'quizzes'
    const [gradeSearchQuery, setGradeSearchQuery] = useState('');
    const [gradeStatusFilter, setGradeStatusFilter] = useState('Semua');

    // View states: 'dashboard' | 'class_detail' | 'schedule' | 'grades' | 'homeroom' | 'settings'
    const resolvedInitialView = window.__INITIAL_TEACHER_VIEW__ === 'grades'
        ? 'grades'
        : (window.__INITIAL_TEACHER_VIEW__ === 'homeroom' && isHomeroomTeacher)
            ? 'homeroom'
            : ((initialTeacherNav.currentView === 'homeroom' && !isHomeroomTeacher) ? 'dashboard' : (initialTeacherNav.currentView || 'dashboard'));
    const [currentView, setCurrentView] = useState(resolvedInitialView);
    const [classActiveMenu, setClassActiveMenu] = useState(initialTeacherNav.classActiveMenu || 'pembelajaran'); // 'pembelajaran' | 'tugas' | 'nilai' | 'penilaian_kuis' | 'presensi' | 'jadwal' | 'bank_soal' | 'pengaturan'
    const [mobileSidebarOpen, setMobileSidebarOpen] = useState(false);
    const [showCoursePreviewModal, setShowCoursePreviewModal] = useState(false);
    const [previewLessonId, setPreviewLessonId] = useState(null);

    useEffect(() => {
        setMobileSidebarOpen(false);
    }, [currentView, classActiveMenu]);

    // =========================================================
    // STATE & HELPER: PENILAIAN KUIS SISWA (REAL DB)
    // =========================================================
    const [quizAttempts, setQuizAttempts] = useState(() => (Array.isArray(window.__DB_QUIZ_ATTEMPTS__) ? window.__DB_QUIZ_ATTEMPTS__ : []));
    const [quizEssayAnswers, setQuizEssayAnswers] = useState(() => (Array.isArray(window.__DB_QUIZ_ESSAY_ANSWERS__) ? window.__DB_QUIZ_ESSAY_ANSWERS__ : []));
    const [activeEssayAnswer, setActiveEssayAnswer] = useState(null);
    const [essayGradeForm, setEssayGradeForm] = useState({ finalScore: '', teacherNote: '' });
    const [isSavingEssayGrade, setIsSavingEssayGrade] = useState(false);

    const openEssayAnswerDetail = (ans) => {
        setActiveEssayAnswer(ans);
        setEssayGradeForm({
            finalScore: ans.finalScore !== null && ans.finalScore !== undefined ? String(ans.finalScore) : String(ans.autoScore ?? 0),
            teacherNote: ans.teacherNote || '',
        });
    };

    const handleSaveEssayAnswerGradeFromTab = async (e) => {
        e.preventDefault();
        if (!activeEssayAnswer) return;
        const parsed = parseInt(essayGradeForm.finalScore, 10);
        if (isNaN(parsed) || parsed < 0 || parsed > 100) {
            showToast('Nilai harus berupa angka 0 - 100.', 'error');
            return;
        }
        setIsSavingEssayGrade(true);
        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const res = await fetch(`/guru/kuis/jawaban/${activeEssayAnswer.id}/nilai`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    final_score: parsed,
                    teacher_note: essayGradeForm.teacherNote || ''
                })
            });
            const json = await res.json();
            if (!res.ok || !json.success) {
                showToast(json.message || 'Gagal menyimpan nilai jawaban.', 'error');
                setIsSavingEssayGrade(false);
                return;
            }
            setQuizEssayAnswers((prev) => prev.map((item) => item.id === activeEssayAnswer.id ? {
                ...item,
                finalScore: parsed,
                teacherNote: essayGradeForm.teacherNote || ''
            } : item));
            setActiveEssayAnswer(null);
            showToast(`Nilai jawaban ${activeEssayAnswer.studentName} (${parsed}) berhasil disimpan!`);
        } catch (err) {
            showToast('Terjadi kesalahan jaringan saat menyimpan nilai.', 'error');
        } finally {
            setIsSavingEssayGrade(false);
        }
    };
    const [quizAttemptSearch, setQuizAttemptSearch] = useState('');
    const [quizFilterPembelajaran, setQuizFilterPembelajaran] = useState('all');
    const [quizFilterModul, setQuizFilterModul] = useState('all');
    const [quizFilterStatus, setQuizFilterStatus] = useState('all');
    const [activeQuizAttempt, setActiveQuizAttempt] = useState(null);
    const [quizAttemptGradeForm, setQuizAttemptGradeForm] = useState({ teacherScore: '', teacherNote: '' });
    const [isSavingQuizAttemptGrade, setIsSavingQuizAttemptGrade] = useState(false);

    const openQuizAttemptDetail = (attempt) => {
        setActiveQuizAttempt(attempt);
        setQuizAttemptGradeForm({
            teacherScore: attempt.teacherScore !== null && attempt.teacherScore !== undefined ? String(attempt.teacherScore) : String(attempt.score ?? 0),
            teacherNote: attempt.teacherNote || '',
        });
    };

    const handleSaveQuizAttemptGrade = async (e) => {
        e.preventDefault();
        if (!activeQuizAttempt) return;
        const parsed = parseInt(quizAttemptGradeForm.teacherScore, 10);
        if (isNaN(parsed) || parsed < 0 || parsed > 100) {
            showToast('Nilai harus berupa angka 0 - 100.', 'error');
            return;
        }
        setIsSavingQuizAttemptGrade(true);
        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const res = await fetch(`/guru/kuis/attempt/${activeQuizAttempt.id}/nilai`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    teacher_score: parsed,
                    teacher_note: quizAttemptGradeForm.teacherNote || ''
                })
            });
            const json = await res.json();
            if (!res.ok || !json.success) {
                showToast(json.message || 'Gagal menyimpan nilai kuis.', 'error');
                setIsSavingQuizAttemptGrade(false);
                return;
            }
            const updatedPassed = Boolean(json.data?.passed ?? (parsed >= (activeQuizAttempt.passingScore || 75)));
            const updatedGradedAt = json.data?.graded_at || 'Baru saja';
            setQuizAttempts((prev) => prev.map((item) => item.id === activeQuizAttempt.id ? {
                ...item,
                teacherScore: parsed,
                teacherNote: quizAttemptGradeForm.teacherNote || '',
                passed: updatedPassed,
                gradedAt: updatedGradedAt
            } : item));
            setActiveQuizAttempt((prev) => prev ? {
                ...prev,
                teacherScore: parsed,
                teacherNote: quizAttemptGradeForm.teacherNote || '',
                passed: updatedPassed,
                gradedAt: updatedGradedAt
            } : null);
            showToast(`Nilai kuis ${activeQuizAttempt.studentName} (${parsed}) berhasil disimpan!`);
        } catch (err) {
            showToast('Terjadi kesalahan jaringan saat menyimpan nilai kuis.', 'error');
        } finally {
            setIsSavingQuizAttemptGrade(false);
        }
    };

    // Pembelajaran view modes: 'list' | 'detail'
    const [pembelajaranViewMode, setPembelajaranViewMode] = useState('list');
    const [selectedPembelajaranId, setSelectedPembelajaranId] = useState(1);
    const [pembelajaranSubTab, setPembelajaranSubTab] = useState('ringkasan'); // 'ringkasan' | 'kurikulum' | 'pengaturan'
    const [kuisEditorState, setKuisEditorState] = useState(null); // null | 'edit_kuis'
    const [kuisSubTab, setKuisSubTab] = useState('pengaturan'); // 'ringkasan' | 'soal' | 'pengaturan'

    // =========================================================
    // STATE & HELPER: PRESENSI SISWA & PENGAJUAN JADWAL PENGGANTI
    // =========================================================
    const [presensiSchedule, setPresensiSchedule] = useState(null);
    const [presensiDraft, setPresensiDraft] = useState([]);
    const [attendanceRecords, setAttendanceRecords] = useState({});
    const [substituteModalOpen, setSubstituteModalOpen] = useState(false);
    const [substituteForm, setSubstituteForm] = useState({
        scheduleId: 1,
        replacementDay: 'Jumat',
        replacementDate: new Date().toISOString().slice(0, 10),
        replacementTime: '08.00 - 10.15 WIB',
        replacementRoom: 'Lab Komputer 02 (Gedung D Lt. 2)',
        reason: ''
    });
    const [substituteRequests, setSubstituteRequests] = useState({});
    const [scheduleToast, setScheduleToast] = useState(null);

    const showScheduleToast = (msg) => {
        setScheduleToast(msg);
        setTimeout(() => {
            setScheduleToast((prev) => (prev === msg ? null : prev));
        }, 3500);
    };

    const defaultStudentsSeed = [
        { nis: '240101', name: 'Ahmad Fauzan Pratama' },
        { nis: '240102', name: 'Aisyah Putri Rahmawati' },
        { nis: '240103', name: 'Bagas Adriansyah' },
        { nis: '240104', name: 'Citra Dewi Lestari' },
        { nis: '240105', name: 'Dimas Saputra Nugroho' },
        { nis: '240106', name: 'Eka Nurul Hidayah' },
        { nis: '240107', name: 'Fajar Ramadhan' },
        { nis: '240108', name: 'Gita Purnama Sari' }
    ];

    const [classPresensiDate, setClassPresensiDate] = useState(new Date().toISOString().slice(0, 10));
    const [classPresensiSession, setClassPresensiSession] = useState('Pertemuan 1');
    const [classPresensiSearch, setClassPresensiSearch] = useState('');
    const [classPresensiRecords, setClassPresensiRecords] = useState({});
    const [classPresensiSavedKeys, setClassPresensiSavedKeys] = useState({});

    const openPresensiModal = (item) => {
        const existing = attendanceRecords[item.id];
        setPresensiDraft(
            existing
                ? existing.map((row) => ({ ...row }))
                : defaultStudentsSeed.map((s) => ({ ...s, status: 'Hadir' }))
        );
        setPresensiSchedule(item);
    };

    const handleSavePresensi = (e) => {
        e.preventDefault();
        if (!presensiSchedule) return;
        setAttendanceRecords((prev) => ({
            ...prev,
            [presensiSchedule.id]: presensiDraft
        }));
        const hadirCount = presensiDraft.filter((r) => r.status === 'Hadir').length;
        showScheduleToast(`Presensi ${presensiSchedule.classCode} (${hadirCount}/${presensiDraft.length} Hadir) berhasil disimpan.`);
        setPresensiSchedule(null);
    };

    const openSubstituteModal = (item = null) => {
        const target = item || scheduleList[0];
        setSubstituteForm({
            scheduleId: target.id,
            replacementDay: target.day === 'Jumat' ? 'Senin' : 'Jumat',
            replacementDate: new Date().toISOString().slice(0, 10),
            replacementTime: target.time,
            replacementRoom: target.room,
            reason: ''
        });
        setSubstituteModalOpen(true);
    };

    const handleSubmitSubstitute = (e) => {
        e.preventDefault();
        const target = scheduleList.find((s) => s.id === Number(substituteForm.scheduleId));
        setSubstituteRequests((prev) => ({
            ...prev,
            [substituteForm.scheduleId]: {
                ...substituteForm,
                submittedAt: new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })
            }
        }));
        showScheduleToast(
            `Pengajuan jadwal pengganti ${target ? target.classCode : ''} ke ${substituteForm.replacementDay} (${substituteForm.replacementTime}) berhasil dikirim.`
        );
        setSubstituteModalOpen(false);
    };

    // =========================================================
    // STATE & HELPER: TUGAS, PENGUMPULAN & SMART ASISTEN
    // =========================================================
    const computeSmartSimilarity = (studentAnswer, answerKey) => {
        const normalize = (str) => (str || '')
            .toLowerCase()
            .replace(/[^\p{L}\p{N}\s]+/gu, ' ')
            .replace(/\s+/g, ' ')
            .trim();

        const normStudent = normalize(studentAnswer);
        const normKey = normalize(answerKey);
        if (!normStudent || !normKey) return 0;

        const keyWords = Array.from(new Set(normKey.split(' ').filter((w) => w.length >= 2)));
        let matched = 0;
        keyWords.forEach((w) => {
            if (normStudent.includes(w)) matched++;
        });
        const keywordScore = keyWords.length > 0 ? (matched / keyWords.length) * 100 : 0;

        // Dice coefficient bigram similarity untuk kemiripan kalimat
        const getBigrams = (s) => {
            const b = [];
            for (let i = 0; i < s.length - 1; i++) b.push(s.slice(i, i + 2));
            return b;
        };
        const bg1 = getBigrams(normStudent);
        const bg2 = getBigrams(normKey);
        let intersection = 0;
        const copyBg2 = [...bg2];
        bg1.forEach((g) => {
            const idx = copyBg2.indexOf(g);
            if (idx !== -1) {
                intersection++;
                copyBg2.splice(idx, 1);
            }
        });
        const textScore = (bg1.length + bg2.length) > 0 ? ((2 * intersection) / (bg1.length + bg2.length)) * 100 : 0;

        const combined = Math.round(keywordScore * 0.65 + textScore * 0.35);
        return Math.max(0, Math.min(100, combined));
    };

    const [teacherAssignments, setTeacherAssignments] = useState(() =>
        Array.isArray(window.__DB_TEACHER_ASSIGNMENTS__) ? window.__DB_TEACHER_ASSIGNMENTS__ : []
    );

    // Modals & Editor State untuk Tugas & Smart Asisten (3 Tab: Tugas | Instruksi Tugas | Pengaturan)
    const [assignmentModalOpen, setAssignmentModalOpen] = useState(false);
    const [assignmentEditorTab, setAssignmentEditorTab] = useState('tugas'); // 'tugas' | 'instruksi' | 'pengaturan'
    const [assignmentSaving, setAssignmentSaving] = useState(false);
    const [editingAssignmentId, setEditingAssignmentId] = useState(null);
    const defaultTaskInstructions = {
        pengantar: '',
        ketentuan: '',
        kriteria: '',
        tips: '',
        referensi: '',
        penilaian: '',
        lainnya: '',
    };
    const [assignmentForm, setAssignmentForm] = useState({
        title: '',
        selectedClasses: ['X RPL 1'],
        dueDateIso: '',
        allowLateSubmission: true,
        description: '',
        answerKey: '',
        status: 'draft',
        instructions: { ...defaultTaskInstructions },
    });

    const [submissionsModalAssignmentId, setSubmissionsModalAssignmentId] = useState(null);
    const [gradingSubmission, setGradingSubmission] = useState(null);
    const [gradingScoreInput, setGradingScoreInput] = useState('');
    const [gradingFeedbackInput, setGradingFeedbackInput] = useState('');
    const [isSavingGrade, setIsSavingGrade] = useState(false);

    const activeSubmissionsAssignment = teacherAssignments.find((a) => a.id === submissionsModalAssignmentId) || null;

    const openCreateAssignmentModal = () => {
        const activeClassCode = selectedClass?.code || (classList[0]?.code || 'X RPL 1');
        setEditingAssignmentId(null);
        setAssignmentEditorTab('tugas');
        setAssignmentForm({
            title: '',
            selectedClasses: [activeClassCode],
            dueDateIso: '',
            allowLateSubmission: true,
            description: '',
            answerKey: '',
            status: 'draft',
            instructions: { ...defaultTaskInstructions },
        });
        setAssignmentModalOpen(true);
    };

    const openEditAssignmentModal = (task) => {
        const activeClassCode = selectedClass?.code || (classList[0]?.code || 'X RPL 1');
        setEditingAssignmentId(task.id);
        setAssignmentEditorTab('tugas');
        setAssignmentForm({
            title: task.title || '',
            selectedClasses: Array.isArray(task.classes) && task.classes.length ? [...task.classes] : [activeClassCode],
            dueDateIso: task.dueDateIso || '',
            allowLateSubmission: task.allowLateSubmission !== undefined ? Boolean(task.allowLateSubmission) : true,
            description: task.description || '',
            answerKey: task.answerKey || '',
            status: task.status || 'published',
            instructions: {
                ...defaultTaskInstructions,
                ...(task.instructions || {}),
            },
        });
        setAssignmentModalOpen(true);
    };

    const handleSaveAssignment = async (e) => {
        if (e && typeof e.preventDefault === 'function') e.preventDefault();
        if (!assignmentForm.title.trim()) {
            setAssignmentEditorTab('tugas');
            showToast('Judul tugas wajib diisi!', 'error');
            return;
        }
        const instr = assignmentForm.instructions || {};
        if (!String(instr.pengantar || '').trim() || !String(instr.ketentuan || '').trim()) {
            setAssignmentEditorTab('instruksi');
            showToast('Instruksi Tugas (Pengantar & Ketentuan Tugas) wajib diisi sebagai panduan siswa!', 'error');
            return;
        }
        const targetClasses = (assignmentForm.selectedClasses || []).length
            ? assignmentForm.selectedClasses
            : [selectedClass?.code || 'X RPL 1'];

        setAssignmentSaving(true);
        try {
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const isEdit = Boolean(editingAssignmentId);
            const url = isEdit ? `/guru/tugas/${editingAssignmentId}` : '/guru/tugas';
            const res = await fetch(url, {
                method: isEdit ? 'PUT' : 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
                body: JSON.stringify({
                    title: assignmentForm.title.trim(),
                    description: assignmentForm.description,
                    class_names: targetClasses.join(', '),
                    due_date: assignmentForm.dueDateIso || null,
                    answer_key: assignmentForm.answerKey,
                    status: assignmentForm.status,
                    allow_late_submission: Boolean(assignmentForm.allowLateSubmission),
                    instructions: instr,
                }),
            });
            const json = await res.json().catch(() => ({}));
            if (!res.ok || !json?.success) {
                const firstErr = json?.errors ? Object.values(json.errors).flat()[0] : null;
                showToast(firstErr || json?.message || 'Gagal menyimpan tugas.', 'error');
                return;
            }
            const saved = json.assignment || {};
            const formattedDue = assignmentForm.dueDateIso
                ? assignmentForm.dueDateIso.replace('T', ', ')
                : '-';

            if (isEdit) {
                setTeacherAssignments((prev) => prev.map((t) =>
                    t.id === editingAssignmentId
                        ? {
                            ...t,
                            title: assignmentForm.title.trim(),
                            classes: targetClasses,
                            dueDate: formattedDue,
                            dueDateIso: assignmentForm.dueDateIso,
                            allowLateSubmission: Boolean(assignmentForm.allowLateSubmission),
                            description: assignmentForm.description,
                            answerKey: assignmentForm.answerKey,
                            status: assignmentForm.status,
                            instructions: { ...instr },
                        }
                        : t
                ));
                showToast('Tugas & Instruksi Tugas berhasil diperbarui!');
            } else {
                const newTask = {
                    id: saved.id || Date.now(),
                    title: assignmentForm.title.trim(),
                    classes: targetClasses,
                    dueDate: formattedDue,
                    dueDateIso: assignmentForm.dueDateIso,
                    allowLateSubmission: Boolean(assignmentForm.allowLateSubmission),
                    description: assignmentForm.description,
                    answerKey: assignmentForm.answerKey,
                    instructions: { ...instr },
                    onTimeRate: 100,
                    totalStudents: 0,
                    status: assignmentForm.status,
                    submissions: [],
                };
                setTeacherAssignments((prev) => [newTask, ...prev]);
                showToast('Tugas baru berhasil disimpan!');
            }
            setAssignmentModalOpen(false);
        } catch (err) {
            showToast('Terjadi kesalahan jaringan saat menyimpan tugas.', 'error');
        } finally {
            setAssignmentSaving(false);
        }
    };

    const DEFAULT_TASK_CHECKLIST = [
        'Mengerjakan tugas sesuai instruksi yang diberikan guru',
        'Struktur proyek atau dokumen tersusun rapi dan lengkap',
        'Mengumpulkan hasil pekerjaan tepat waktu',
    ];
    const [gradingReviewStatus, setGradingReviewStatus] = useState('approved');
    const [gradingChecklist, setGradingChecklist] = useState([true, true, true]);

    const openGradingModal = (sub) => {
        setGradingSubmission(sub);
        setGradingScoreInput(sub.score !== null && sub.score !== undefined ? String(sub.score) : '');
        setGradingFeedbackInput(sub.teacherFeedback || '');
        setGradingReviewStatus(sub.submissionStatus === 'rejected' ? 'rejected' : 'approved');
        setGradingChecklist(
            Array.isArray(sub.reviewChecklist) && sub.reviewChecklist.length === 3
                ? sub.reviewChecklist.map(Boolean)
                : [true, true, true]
        );
    };

    const handleSaveGrade = async (e) => {
        e.preventDefault();
        if (!gradingSubmission || !activeSubmissionsAssignment) return;

        let numericScore = null;
        if (gradingReviewStatus === 'approved') {
            numericScore = parseInt(gradingScoreInput, 10);
            if (isNaN(numericScore) || numericScore < 0 || numericScore > 100) {
                showToast('Nilai wajib diisi dengan angka antara 0 sampai 100.', 'error');
                return;
            }
        } else {
            if (gradingFeedbackInput.trim().length < 5) {
                showToast('Catatan revisi / alasan penolakan wajib diisi minimal 5 karakter.', 'error');
                return;
            }
        }

        setIsSavingGrade(true);
        const similarityPct = computeSmartSimilarity(gradingSubmission.answerText, activeSubmissionsAssignment.answerKey);

        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const res = await fetch(`/guru/pengumpulan/${gradingSubmission.id}/nilai`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    decision: gradingReviewStatus,
                    score: numericScore,
                    checklist: gradingReviewStatus === 'approved' ? gradingChecklist : null,
                    similarity_percentage: similarityPct,
                    teacher_feedback: gradingFeedbackInput.trim() || null
                })
            });
            const json = await res.json();
            if (!res.ok || !json.success) {
                showToast(json.message || 'Gagal menyimpan hasil review.', 'error');
                setIsSavingGrade(false);
                return;
            }
        } catch (err) {
            // Tetap perbarui UI secara optimistik
        }

        const nowStr = new Date().toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' }) + ', ' + new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
        setTeacherAssignments((prev) => prev.map((t) => {
            if (t.id !== activeSubmissionsAssignment.id) return t;
            return {
                ...t,
                submissions: t.submissions.map((s) =>
                    s.id === gradingSubmission.id
                        ? {
                            ...s,
                            score: numericScore,
                            submissionStatus: gradingReviewStatus,
                            reviewChecklist: gradingReviewStatus === 'approved' ? gradingChecklist : null,
                            teacherFeedback: gradingFeedbackInput.trim(),
                            gradedAt: nowStr
                        }
                        : s
                )
            };
        }));

        setIsSavingGrade(false);
        setGradingSubmission(null);
        showToast(
            gradingReviewStatus === 'approved'
                ? `Nilai (${numericScore}) & Review untuk ${gradingSubmission.studentName} berhasil disimpan!`
                : `Permintaan revisi untuk ${gradingSubmission.studentName} berhasil dikirim!`
        );
    };

    // =========================================================
    // STATE & HELPER: SMART ASISTEN QUIZ URAIAN (GURU)
    // =========================================================
    const [quizEssayQuestions, setQuizEssayQuestions] = useState([
        {
            id: 501,
            questionText: 'Jelaskan perbedaan fungsi Primary Key dan Foreign Key dalam perancangan basis data relasional!',
            answerKey: 'Primary Key mengidentifikasi setiap baris secara unik dalam satu tabel dan tidak boleh bernilai NULL, sedangkan Foreign Key menghubungkan satu tabel dengan Primary Key pada tabel lain untuk menjaga integritas referensial.',
            maxScore: 20
        }
    ]);

    const [essayQuestionModalOpen, setEssayQuestionModalOpen] = useState(false);
    const [essayQuestionForm, setEssayQuestionForm] = useState({
        questionText: '',
        answerKey: '',
        maxScore: 20
    });

    const [quizSubmissions, setQuizSubmissions] = useState([
        {
            id: 901,
            studentName: 'Ahmad Rafa Alfarizi',
            className: 'X RPL 1',
            submittedAt: '25 Nov 2026, 09:12',
            answers: [
                {
                    id: 1001,
                    questionId: 501,
                    questionText: 'Jelaskan perbedaan fungsi Primary Key dan Foreign Key dalam perancangan basis data relasional!',
                    answerKey: 'Primary Key mengidentifikasi setiap baris secara unik dalam satu tabel dan tidak boleh bernilai NULL, sedangkan Foreign Key menghubungkan satu tabel dengan Primary Key pada tabel lain untuk menjaga integritas referensial.',
                    maxScore: 20,
                    studentAnswer: 'Primary Key digunakan untuk menandai baris secara unik di satu tabel agar tidak ganda dan tidak boleh NULL. Sedangkan Foreign Key dipakai untuk menghubungkan tabel tersebut ke Primary Key tabel lain demi menjaga integritas referensial.',
                    similarityPercentage: 86,
                    isAiGenerated: false,
                    aiConfidence: 10,
                    aiReason: 'Ketikan manual wajar tanpa indikasi paste atau pola AI.',
                    pasteCount: 0,
                    isInstantFill: false,
                    autoScore: 17,
                    finalScore: 17,
                    teacherNote: ''
                }
            ]
        },
        {
            id: 902,
            studentName: 'Dimas Putra Pratama',
            className: 'X RPL 1',
            submittedAt: '25 Nov 2026, 09:18',
            answers: [
                {
                    id: 1002,
                    questionId: 501,
                    questionText: 'Jelaskan perbedaan fungsi Primary Key dan Foreign Key dalam perancangan basis data relasional!',
                    answerKey: 'Primary Key mengidentifikasi setiap baris secara unik dalam satu tabel dan tidak boleh bernilai NULL, sedangkan Foreign Key menghubungkan satu tabel dengan Primary Key pada tabel lain untuk menjaga integritas referensial.',
                    maxScore: 20,
                    studentAnswer: 'Secara umum, perbedaan antara **Primary Key** dan **Foreign Key** dalam basis data relasional adalah sebagai berikut:\n1. **Primary Key**: Kolom unik yang mengidentifikasi setiap baris.\n2. **Foreign Key**: Kolom penghubung antar tabel.\nKesimpulannya, keduanya sangat penting untuk menjaga integritas data.',
                    similarityPercentage: 74,
                    isAiGenerated: true,
                    aiConfidence: 90,
                    aiReason: 'Pengisian teks panjang instan (< 2 detik) & Terdeteksi aksi paste (1x) & Pola bahasa formal khas AI & Format markdown/bullet list khas output AI',
                    pasteCount: 1,
                    isInstantFill: true,
                    autoScore: 0,
                    finalScore: 0,
                    teacherNote: 'Terdeteksi menyalin langsung dari AI. Silakan kerjakan ulang dengan bahasa sendiri.'
                }
            ]
        }
    ]);

    const [selectedQuizSubmissionId, setSelectedQuizSubmissionId] = useState(null);
    const activeQuizSubmission = quizSubmissions.find((s) => s.id === selectedQuizSubmissionId) || null;

    const handleAddEssayQuestion = async (e) => {
        e.preventDefault();
        if (!essayQuestionForm.questionText.trim() || !essayQuestionForm.answerKey.trim()) {
            showToast('Pertanyaan dan Kunci Jawaban wajib diisi untuk soal Uraian!', 'error');
            return;
        }
        const maxPts = parseInt(essayQuestionForm.maxScore, 10) || 20;

        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            await fetch('/guru/kuis/soal', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    quiz_title: 'Kuis: Dasar Database',
                    question_text: essayQuestionForm.questionText.trim(),
                    question_type: 'essay',
                    answer_key: essayQuestionForm.answerKey.trim(),
                    max_score: maxPts
                })
            });
        } catch (err) {
            // Optimistic update
        }

        setQuizEssayQuestions((prev) => [
            ...prev,
            {
                id: Date.now(),
                questionText: essayQuestionForm.questionText.trim(),
                answerKey: essayQuestionForm.answerKey.trim(),
                maxScore: maxPts
            }
        ]);
        setEssayQuestionForm({ questionText: '', answerKey: '', maxScore: 20 });
        setEssayQuestionModalOpen(false);
        showToast('Soal Uraian & Kunci Jawaban Smart Asisten berhasil ditambahkan!');
    };

    const handleSaveQuizAnswerGrade = async (submissionId, answerId, newScore, newNote) => {
        const parsedScore = parseInt(newScore, 10);
        if (isNaN(parsedScore) || parsedScore < 0 || parsedScore > 100) {
            showToast('Nilai harus berupa angka antara 0 - 100.', 'error');
            return;
        }

        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            await fetch(`/guru/kuis/jawaban/${answerId}/nilai`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    final_score: parsedScore,
                    teacher_note: newNote || ''
                })
            });
        } catch (err) {
            // Optimistic UI update
        }

        setQuizSubmissions((prev) => prev.map((sub) => {
            if (sub.id !== submissionId) return sub;
            return {
                ...sub,
                answers: sub.answers.map((ans) =>
                    ans.id === answerId
                        ? { ...ans, finalScore: parsedScore, teacherNote: newNote }
                        : ans
                )
            };
        }));

        showToast(`Nilai (${parsedScore}) berhasil disimpan!`);
    };

    // Default Mock Modules  auto-migration modul)
    const [daftarPembelajaran, setDaftarPembelajaran] = useState(() => {
        try {
            const saved = localStorage.getItem('smk_guru_daftar_pembelajaran');
            if (saved) {
                const parsed = JSON.parse(saved);
                if (Array.isArray(parsed) && parsed.length > 0) {
                    // Cek jika item belum punya field modules, lengkapi dari defaultInitialCourses
                    return parsed.map(p => {
                        if (!p.modules || !Array.isArray(p.modules) || p.modules.length === 0) {
                            const matchDefault = defaultInitialCourses.find(d => d.id === p.id || d.judul === p.judul);
                            if (matchDefault && Array.isArray(matchDefault.modules)) {
                                return {
                                    ...p,
                                    modules: matchDefault.modules,
                                    modulCount: matchDefault.modulCount,
                                    itemCount: matchDefault.itemCount
                                };
                            }
                        }
                        return p;
                    });
                }
            }
        } catch (e) {
            console.error('Gagal membaca localStorage smk_guru_daftar_pembelajaran:', e);
        }
        return defaultInitialCourses;
    });

    // Sinkronisasi otomatis ke localStorage saat daftarPembelajaran berubah
    useEffect(() => {
        try {
            localStorage.setItem('smk_guru_daftar_pembelajaran', JSON.stringify(daftarPembelajaran));
        } catch (e) {
            console.error('Gagal menyimpan ke localStorage smk_guru_daftar_pembelajaran:', e);
        }
    }, [daftarPembelajaran]);

    // State Tempat Sampah (Soft Delete) & Retensi Otomatis
    const [pembelajaranTrashTab, setPembelajaranTrashTab] = useState('active'); // 'active' | 'trash'
    const [trashRetentionDays, setTrashRetentionDays] = useState(() => {
        try {
            const saved = localStorage.getItem('smk_guru_trash_retention_days');
            const parsed = Number(saved);
            if ([3, 7, 14, 30].includes(parsed)) return parsed;
        } catch (e) { }
        const fromDb = Number(window.__TEACHER_TRASH_RETENTION_DAYS__);
        return [3, 7, 14, 30].includes(fromDb) ? fromDb : 7;
    });
    const [trashedPembelajaran, setTrashedPembelajaran] = useState(() => {
        try {
            const saved = localStorage.getItem('smk_guru_trashed_pembelajaran');
            if (saved) {
                const parsed = JSON.parse(saved);
                if (Array.isArray(parsed)) return parsed;
            }
        } catch (e) { }
        return [];
    });
    const [confirmTrashCourse, setConfirmTrashCourse] = useState(null);
    const [confirmPermanentDeleteCourse, setConfirmPermanentDeleteCourse] = useState(null);
    const [confirmEmptyTrashOpen, setConfirmEmptyTrashOpen] = useState(false);

    useEffect(() => {
        const nowMs = Date.now();
        const maxAgeMs = trashRetentionDays * 86400000;
        setTrashedPembelajaran((prev) => {
            const kept = prev.filter((item) => {
                const delMs = Number(item.deletedAtMs || nowMs);
                return (nowMs - delMs) < maxAgeMs;
            });
            return kept.length !== prev.length ? kept : prev;
        });
    }, [trashRetentionDays]);

    useEffect(() => {
        try {
            localStorage.setItem('smk_guru_trashed_pembelajaran', JSON.stringify(trashedPembelajaran));
        } catch (e) { }
    }, [trashedPembelajaran]);

    const formatTrashDateLabel = (ms) => {
        try {
            return new Date(ms).toLocaleDateString('id-ID', {
                day: '2-digit',
                month: 'short',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        } catch (e) {
            return 'Baru saja';
        }
    };

    const getTrashRemainingDays = (deletedAtMs) => {
        const elapsedDays = (Date.now() - Number(deletedAtMs || Date.now())) / 86400000;
        return Math.max(0, Math.ceil(trashRetentionDays - elapsedDays));
    };

    const handleChangeTrashRetention = async (newDays) => {
        const days = Number(newDays) || 7;
        setTrashRetentionDays(days);
        try { localStorage.setItem('smk_guru_trash_retention_days', String(days)); } catch (e) { }
        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            await fetch('/guru/pembelajaran/retensi', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                body: JSON.stringify({ retention_days: days })
            });
        } catch (e) { }
        showToast(`Masa simpan Tempat Sampah diatur menjadi ${days} hari.`);
    };

    const handleMoveCourseToTrash = async (item) => {
        if (!item) return;
        const nowMs = Date.now();
        const trashedItem = {
            ...item,
            deletedAtMs: nowMs,
            deletedAtLabel: formatTrashDateLabel(nowMs),
        };
        setDaftarPembelajaran((prev) => prev.filter((p) => p.id !== item.id));
        setTrashedPembelajaran((prev) => [trashedItem, ...prev.filter((p) => p.id !== item.id)]);
        setConfirmTrashCourse(null);
        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            await fetch('/guru/pembelajaran/sampah', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                body: JSON.stringify({
                    client_key: String(item.id),
                    judul: item.judul,
                    deskripsi: item.deskripsi || '',
                    status: item.status || 'Terbit',
                    kelas_target: item.kelasTarget || '',
                    total_siswa: Number(item.totalSiswa || 0),
                    modules: Array.isArray(item.modules) ? item.modules : []
                })
            });
        } catch (e) { }
        showToast(`"${item.judul}" dipindahkan ke Tempat Sampah.`);
    };

    const handleRestoreCourseFromTrash = async (item) => {
        if (!item) return;
        const { deletedAtMs, deletedAtLabel, ...restored } = item;
        setTrashedPembelajaran((prev) => prev.filter((p) => p.id !== item.id));
        setDaftarPembelajaran((prev) => [restored, ...prev.filter((p) => p.id !== item.id)]);
        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            await fetch('/guru/pembelajaran/pulihkan', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                body: JSON.stringify({ client_key: String(item.id), judul: item.judul })
            });
        } catch (e) { }
        showToast(`"${item.judul}" berhasil dipulihkan ke Pembelajaran Aktif!`);
    };

    const handlePermanentDeleteCourse = async (item) => {
        if (!item) return;
        setTrashedPembelajaran((prev) => prev.filter((p) => p.id !== item.id));
        setConfirmPermanentDeleteCourse(null);
        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            await fetch('/guru/pembelajaran/hapus-permanen', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                body: JSON.stringify({ client_key: String(item.id), judul: item.judul })
            });
        } catch (e) { }
        showToast(`"${item.judul}" dihapus permanen.`);
    };

    const handleEmptyTrashCourses = async () => {
        setTrashedPembelajaran([]);
        setConfirmEmptyTrashOpen(false);
        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            await fetch('/guru/pembelajaran/kosongkan-sampah', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                body: JSON.stringify({})
            });
        } catch (e) { }
        showToast('Tempat Sampah berhasil dikosongkan.');
    };

    const activePembelajaran = daftarPembelajaran.find((p) => p.id === selectedPembelajaranId) || null;

    const [settingsCategory, setSettingsCategory] = useState('mengajar');
    const [portalSettings, setPortalSettings] = useState(() => {
        try {
            const saved = localStorage.getItem('smk_guru_portal_settings');
            if (saved) {
                const parsed = JSON.parse(saved);
                if (parsed && typeof parsed === 'object') {
                    return { defaultKkm: 75, lateTolerance: 15, ...parsed };
                }
            }
        } catch (e) { }
        return { defaultKkm: 75, lateTolerance: 15 };
    });

    const handleSavePortalSettings = (e) => {
        if (e && typeof e.preventDefault === 'function') e.preventDefault();
        try {
            localStorage.setItem('smk_guru_portal_settings', JSON.stringify(portalSettings));
        } catch (err) { }
        showToast('Pengaturan portal guru berhasil disimpan!');
    };

    const handleResetPortalSettings = () => {
        const defaults = { defaultKkm: 75, lateTolerance: 15 };
        setPortalSettings(defaults);
        try {
            localStorage.setItem('smk_guru_portal_settings', JSON.stringify(defaults));
        } catch (err) { }
        showToast('Pengaturan portal dikembalikan ke default.');
    };

    // Editable state for learning module
    const [judulPembelajaran, setJudulPembelajaran] = useState('Dasar-Dasar Database Kelas X');
    const [deskripsiSingkat, setDeskripsiSingkat] = useState('Mengenal database, tabel, kolom, baris, dan tipe data sebagai dasar menyimpan data aplikasi.');
    const [statusPembelajaran, setStatusPembelajaran] = useState('Terbit');
    const [selectedPublishClasses, setSelectedPublishClasses] = useState(['X RPL 1', 'XII RPL 2']);
    const [modul1Desc, setModul1Desc] = useState('');
    const [currentModulesList, setCurrentModulesList] = useState(() => {
        return (daftarPembelajaran[0] && daftarPembelajaran[0].modules) ? daftarPembelajaran[0].modules : [];
    });

    // State Kurikulum Interaktif
    const [expandedModuleIds, setExpandedModuleIds] = useState(() => {
        const initialMod = (daftarPembelajaran[0] && daftarPembelajaran[0].modules && daftarPembelajaran[0].modules[0]) ? [daftarPembelajaran[0].modules[0].id] : [];
        return initialMod;
    });
    const [editingModuleId, setEditingModuleId] = useState(null);
    const [editingModuleTitle, setEditingModuleTitle] = useState('');

    // Modal Tambah Modul
    const [showAddModuleModal, setShowAddModuleModal] = useState(false);
    const [newModuleTitle, setNewModuleTitle] = useState('');

    // Modal Materi
    const [materiModalState, setMateriModalState] = useState(null);
    const [isMateriFullscreen, setIsMateriFullscreen] = useState(false); // null | { mode: 'add'|'edit', moduleId, item }
    const [materiForm, setMateriForm] = useState({ title: '', duration: '15 Menit', content: '' });

    // Modal Kuis
    const [kuisModalState, setKuisModalState] = useState(null); // null | { mode: 'add'|'edit', moduleId, item }
    const [kuisForm, setKuisForm] = useState({
        title: '',
        duration: '20 Menit',
        kkm: 75,
        questions: [
            { id: 1, question: '', optionA: '', optionB: '', optionC: '', optionD: '', answer: 'A' }
        ]
    });

    // Toast Notifikasi
    const [curriculumToast, setCurriculumToast] = useState(null); // null | { message: string, type: 'success'|'error' }
    const showToast = (message, type = 'success') => {
        setCurriculumToast({ message, type });
        setTimeout(() => {
            setCurriculumToast(null);
        }, 3200);
    };

    // Helper: Toggle expand/collapse modul
    const toggleModuleExpand = (modId) => {
        setExpandedModuleIds(prev =>
            prev.includes(modId) ? prev.filter(id => id !== modId) : [...prev, modId]
        );
    };

    // Helper sinkronisasi currentModulesList ke daftarPembelajaran aktif
    const syncModulesToCourse = (newModules) => {
        setCurrentModulesList(newModules);
        const totalItems = newModules.reduce((acc, m) => acc + (m.lessons ? m.lessons.length : 0), 0);
        setDaftarPembelajaran(prev => prev.map(p => {
            if (p.id === selectedPembelajaranId) {
                return {
                    ...p,
                    modulCount: newModules.length,
                    itemCount: totalItems,
                    modules: newModules,
                    updatedAt: 'Baru saja'
                };
            }
            return p;
        }));
    };

    // Aksi 1: Tambah Modul
    const handleSaveNewModule = (e) => {
        if (e) e.preventDefault();
        if (!newModuleTitle.trim()) {
            alert('Judul modul tidak boleh kosong.');
            return;
        }
        const nextNum = (currentModulesList.length + 1);
        const newModId = 'mod-' + selectedPembelajaranId + '-' + Date.now();
        const newMod = {
            id: newModId,
            title: newModuleTitle.startsWith('Modul ') ? newModuleTitle.trim() : (`Modul ${nextNum}: ` + newModuleTitle.trim()),
            description: '',
            lessons: []
        };
        const updated = [...currentModulesList, newMod];
        syncModulesToCourse(updated);
        setExpandedModuleIds(prev => [...prev, newModId]);
        setNewModuleTitle('');
        setShowAddModuleModal(false);
        showToast(`Modul "${newMod.title}" berhasil ditambahkan!`);
    };

    // Aksi 2: Ubah Nama Modul
    const handleStartEditModule = (mod, e) => {
        if (e) e.stopPropagation();
        setEditingModuleId(mod.id);
        setEditingModuleTitle(mod.title);
    };

    const handleSaveEditModule = (modId, e) => {
        if (e) e.stopPropagation();
        if (!editingModuleTitle.trim()) {
            alert('Nama modul tidak boleh kosong.');
            return;
        }
        const updated = currentModulesList.map(m => m.id === modId ? { ...m, title: editingModuleTitle.trim() } : m);
        syncModulesToCourse(updated);
        setEditingModuleId(null);
        setEditingModuleTitle('');
        showToast('Nama modul berhasil diperbarui!');
    };

    const handleCancelEditModule = (e) => {
        if (e) e.stopPropagation();
        setEditingModuleId(null);
        setEditingModuleTitle('');
    };

    // Aksi 3: Hapus Modul
    const handleDeleteModule = (mod, e) => {
        if (e) e.stopPropagation();
        if (!window.confirm(`Hapus "${mod.title}" beserta seluruh materi & kuis di dalamnya?`)) {
            return;
        }
        const filtered = currentModulesList.filter(m => m.id !== mod.id);
        // Re-index judul modul jika berformat "Modul X:"
        const reindexed = filtered.map((m, idx) => {
            const newTitle = m.title.replace(/^Modul\s+\d+\s*:\s*/i, `Modul ${idx + 1}: `);
            return { ...m, title: newTitle };
        });
        syncModulesToCourse(reindexed);
        setExpandedModuleIds(prev => prev.filter(id => id !== mod.id));
        showToast('Modul berhasil dihapus!');
    };

    // Aksi 4: Buka Modal Tambah/Edit Materi
    const handleOpenAddMateri = (moduleId, e) => {
        if (e) e.stopPropagation();
        setMateriForm({ title: '', duration: '15 Menit', content: '' });
        setMateriModalState({ mode: 'add', moduleId });
    };

    const handleOpenEditMateri = (moduleId, item, e) => {
        if (e) e.stopPropagation();
        setMateriForm({
            title: item.title || '',
            duration: item.duration || '15 Menit',
            content: item.content || ''
        });
        setMateriModalState({ mode: 'edit', moduleId, item });
    };

    const handleSaveMateri = (e) => {
        if (e) e.preventDefault();
        if (!materiForm.title.trim()) {
            alert('Judul materi tidak boleh kosong.');
            return;
        }
        const { mode, moduleId, item } = materiModalState;
        let updated = [...currentModulesList];

        if (mode === 'add') {
            const newItem = {
                id: 'les-' + Date.now(),
                title: materiForm.title.trim(),
                type: 'materi',
                duration: materiForm.duration.trim() || '15 Menit',
                content: materiForm.content.trim(),
                isHidden: false
            };
            updated = updated.map(m => m.id === moduleId ? { ...m, lessons: [...(m.lessons || []), newItem] } : m);
            showToast(`Materi "${newItem.title}" berhasil ditambahkan!`);
        } else {
            updated = updated.map(m => {
                if (m.id === moduleId) {
                    return {
                        ...m,
                        lessons: (m.lessons || []).map(l => l.id === item.id ? {
                            ...l,
                            title: materiForm.title.trim(),
                            duration: materiForm.duration.trim() || l.duration,
                            content: materiForm.content.trim()
                        } : l)
                    };
                }
                return m;
            });
            showToast('Materi berhasil diperbarui!');
        }

        syncModulesToCourse(updated);
        setMateriModalState(null);
    };

    // Aksi 5: Buka Modal Tambah/Edit Kuis (2-Tahap Quiz Builder)
    const [kuisModalStep, setKuisModalStep] = useState('settings'); // 'settings' | 'questions'
    const [isKuisModalExpanded, setIsKuisModalExpanded] = useState(false);
    const [isSavingKuisBuilder, setIsSavingKuisBuilder] = useState(false);
    const kuisCsvInputRef = useRef(null);

    const normalizeQuizQuestions = (rawList) => {
        if (!Array.isArray(rawList) || rawList.length === 0) {
            return [
                {
                    id: Date.now(),
                    question_type: 'multiple_choice',
                    question_text: '',
                    options: ['', '', '', ''],
                    correct_answer: 'A',
                    answer_key: '',
                    points: 10,
                    similarity_threshold: 70,
                    ai_detector_enabled: true,
                    ai_action: 'warn_review',
                    image_url: ''
                }
            ];
        }
        return rawList.map((q, idx) => {
            const qType = q.question_type || (q.type === 'essay' ? 'essay' : 'multiple_choice');
            const opts = Array.isArray(q.options) && q.options.length > 0
                ? q.options
                : [q.optionA || '', q.optionB || '', q.optionC || '', q.optionD || ''];
            return {
                id: q.id || (Date.now() + idx),
                question_type: qType === 'mcq' ? 'multiple_choice' : qType,
                question_text: q.question_text ?? q.question ?? '',
                options: opts.length >= 4 ? opts : [...opts, ...Array(4 - opts.length).fill('')],
                correct_answer: String(q.correct_answer || q.answer || 'A').toUpperCase(),
                answer_key: q.answer_key || q.answerKey || '',
                points: Number(q.points ?? q.maxScore ?? 10),
                similarity_threshold: Number(q.similarity_threshold ?? 70),
                ai_detector_enabled: q.ai_detector_enabled !== undefined ? Boolean(q.ai_detector_enabled) : true,
                ai_action: q.ai_action || 'warn_review',
                image_url: q.image_url || ''
            };
        });
    };

    const handleOpenAddKuis = (moduleId, e) => {
        if (e) e.stopPropagation();
        setKuisForm({
            lessonKey: 'les-' + Date.now(),
            title: '',
            duration: '20 Menit',
            kkm: 75,
            shuffleQuestions: false,
            allowRetake: false,
            maxAttempts: '3',
            gradingMethod: 'highest',
            questions: normalizeQuizQuestions([])
        });
        setKuisModalStep('settings');
        setIsKuisModalExpanded(false);
        setKuisModalState({ mode: 'add', moduleId });
    };

    const handleOpenEditKuis = (moduleId, item, e, initialStep = 'settings') => {
        if (e) e.stopPropagation();
        const dbQuiz = (window.__DB_QUIZZES__ && window.__DB_QUIZZES__[item.id]) || null;
        setKuisForm({
            lessonKey: item.id,
            title: dbQuiz?.title || item.title || '',
            duration: dbQuiz?.duration || item.duration || '20 Menit',
            kkm: dbQuiz?.kkm ?? item.kkm ?? 75,
            shuffleQuestions: Boolean(dbQuiz?.shuffleQuestions ?? item.shuffleQuestions),
            allowRetake: Boolean(dbQuiz?.allowRetake ?? item.allowRetake ?? false),
            maxAttempts: (dbQuiz?.allowRetake ?? item.allowRetake)
                ? ((dbQuiz?.maxAttempts === null || item.maxAttempts === null) ? 'unlimited' : String(dbQuiz?.maxAttempts ?? item.maxAttempts ?? 3))
                : '3',
            gradingMethod: dbQuiz?.gradingMethod || item.gradingMethod || 'highest',
            questions: normalizeQuizQuestions(dbQuiz?.questions?.length ? dbQuiz.questions : item.questions)
        });
        setKuisModalStep(initialStep);
        setIsKuisModalExpanded(false);
        setKuisModalState({ mode: 'edit', moduleId, item });
    };

    const handleAddKuisQuestion = () => {
        setKuisForm((prev) => ({
            ...prev,
            questions: [
                ...(prev.questions || []),
                {
                    id: Date.now() + Math.floor(Math.random() * 1000),
                    question_type: 'multiple_choice',
                    question_text: '',
                    options: ['', '', '', ''],
                    correct_answer: 'A',
                    answer_key: '',
                    points: 10,
                    image_url: ''
                }
            ]
        }));
    };

    const handleDuplicateKuisQuestion = (qIndex) => {
        setKuisForm((prev) => {
            const target = prev.questions[qIndex];
            if (!target) return prev;
            const copy = {
                ...target,
                id: Date.now() + Math.floor(Math.random() * 1000),
                options: Array.isArray(target.options) ? [...target.options] : ['', '', '', '']
            };
            const next = [...prev.questions];
            next.splice(qIndex + 1, 0, copy);
            return { ...prev, questions: next };
        });
    };

    const handleRemoveKuisQuestion = (qIndex) => {
        if ((kuisForm.questions || []).length <= 1) {
            showToast('Kuis harus memiliki minimal 1 soal.', 'error');
            return;
        }
        setKuisForm((prev) => ({
            ...prev,
            questions: prev.questions.filter((_, idx) => idx !== qIndex)
        }));
    };

    const handleImportKuisCsv = (e) => {
        const file = e.target.files?.[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = (ev) => {
            const text = String(ev.target?.result || '');
            const rows = text.split(/\r?\n/).map(r => r.trim()).filter(Boolean);
            const imported = [];
            rows.forEach((line, rIdx) => {
                const cols = line.split(/[,;]/).map(c => c.replace(/^"|"$/g, '').trim());
                if (rIdx === 0 && /pertanyaan|question/i.test(cols.join(' '))) return;
                if (cols.length < 2) return;
                const isEssay = /essay|esai|uraian/i.test(cols[0]);
                if (isEssay) {
                    imported.push({
                        id: Date.now() + rIdx,
                        question_type: 'essay',
                        question_text: cols[1] || '',
                        options: ['', '', '', ''],
                        correct_answer: 'A',
                        answer_key: cols[7] || cols[2] || '',
                        points: parseInt(cols[8] || '20', 10) || 20,
                        image_url: cols[9] || ''
                    });
                } else {
                    const opts = [cols[2] || '', cols[3] || '', cols[4] || '', cols[5] || ''];
                    if (cols[6]) opts.push(cols[6]);
                    imported.push({
                        id: Date.now() + rIdx,
                        question_type: 'multiple_choice',
                        question_text: cols[1] || '',
                        options: opts,
                        correct_answer: (cols[7] || 'A').toUpperCase(),
                        answer_key: '',
                        points: parseInt(cols[8] || '10', 10) || 10,
                        image_url: cols[9] || ''
                    });
                }
            });
            if (imported.length === 0) {
                showToast('Tidak ada baris soal valid ditemukan di file CSV.', 'error');
                return;
            }
            setKuisForm((prev) => ({
                ...prev,
                questions: [...(prev.questions || []).filter(q => q.question_text.trim() !== ''), ...imported]
            }));
            showToast(`${imported.length} soal berhasil diimpor dari CSV!`);
        };
        reader.readAsText(file);
        e.target.value = '';
    };

    const handleSaveKuis = async (e, goToStep = null) => {
        if (e) e.preventDefault();
        if (!kuisForm.title.trim()) {
            showToast('Judul kuis tidak boleh kosong.', 'error');
            return;
        }
        const { mode, moduleId, item } = kuisModalState;
        const lessonId = mode === 'add' ? (kuisForm.lessonKey || ('les-' + Date.now())) : item.id;
        const cleanQuestions = (kuisForm.questions || []).filter(q => (q.question_text || '').trim() !== '');

        if (goToStep === 'questions') {
            setKuisModalStep('questions');
            return;
        }

        setIsSavingKuisBuilder(true);
        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const modObj = currentModulesList.find(m => m.id === moduleId);
            const res = await fetch('/guru/kuis/builder/simpan', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    lesson_key: lessonId,
                    course_title: activePembelajaran?.judul || '',
                    module_title: modObj?.title || '',
                    title: kuisForm.title.trim(),
                    duration: kuisForm.duration.trim() || '20 Menit',
                    kkm: Number(kuisForm.kkm) || 75,
                    shuffle_questions: Boolean(kuisForm.shuffleQuestions),
                    allow_retake: Boolean(kuisForm.allowRetake),
                    max_attempts: kuisForm.allowRetake
                        ? (kuisForm.maxAttempts === 'unlimited' ? null : Number(kuisForm.maxAttempts || 3))
                        : 1,
                    grading_method: kuisForm.allowRetake ? (kuisForm.gradingMethod || 'highest') : 'highest',
                    questions: cleanQuestions
                })
            });
            const json = await res.json();
            if (res.ok && json.success && window.__DB_QUIZZES__) {
                window.__DB_QUIZZES__[lessonId] = {
                    id: json.quiz.id,
                    lessonKey: lessonId,
                    title: json.quiz.title,
                    duration: json.quiz.duration,
                    durationMinutes: json.quiz.duration_minutes,
                    kkm: json.quiz.kkm,
                    shuffleQuestions: Boolean(json.quiz.shuffle_questions),
                    allowRetake: Boolean(json.quiz.allow_retake),
                    maxAttempts: json.quiz.max_attempts,
                    gradingMethod: json.quiz.grading_method || 'highest',
                    questions: cleanQuestions
                };
            }
        } catch (err) { }
        setIsSavingKuisBuilder(false);

        let updated = [...currentModulesList];
        if (mode === 'add') {
            const newItem = {
                id: lessonId,
                title: kuisForm.title.trim(),
                type: 'kuis',
                duration: kuisForm.duration.trim() || '20 Menit',
                kkm: Number(kuisForm.kkm) || 75,
                shuffleQuestions: Boolean(kuisForm.shuffleQuestions),
                questions: cleanQuestions,
                isHidden: false
            };
            updated = updated.map(m => m.id === moduleId ? { ...m, lessons: [...(m.lessons || []), newItem] } : m);
            showToast(`Kuis "${newItem.title}" & ${cleanQuestions.length} soal berhasil disimpan!`);
        } else {
            updated = updated.map(m => {
                if (m.id === moduleId) {
                    return {
                        ...m,
                        lessons: (m.lessons || []).map(l => l.id === item.id ? {
                            ...l,
                            title: kuisForm.title.trim(),
                            duration: kuisForm.duration.trim() || l.duration,
                            kkm: Number(kuisForm.kkm) || 75,
                            shuffleQuestions: Boolean(kuisForm.shuffleQuestions),
                            questions: cleanQuestions
                        } : l)
                    };
                }
                return m;
            });
            showToast(`Kuis & ${cleanQuestions.length} soal berhasil diperbarui!`);
        }

        syncModulesToCourse(updated);
        setKuisModalState(null);
    };

    // Aksi 6: Hapus Item (Materi/Kuis)
    const handleDeleteItem = (moduleId, item, e) => {
        if (e) e.stopPropagation();
        if (!window.confirm(`Hapus ${item.type === 'kuis' ? 'kuis' : 'materi'} "${item.title}"?`)) {
            return;
        }
        const updated = currentModulesList.map(m => {
            if (m.id === moduleId) {
                return {
                    ...m,
                    lessons: (m.lessons || []).filter(l => l.id !== item.id)
                };
            }
            return m;
        });
        syncModulesToCourse(updated);
        showToast(`${item.type === 'kuis' ? 'Kuis' : 'Materi'} berhasil dihapus!`);
    };

    // Aksi 7: Toggle Visibilitas (Sembunyikan / Tampilkan)
    const handleToggleHideItem = (moduleId, item, e) => {
        if (e) e.stopPropagation();
        const newStatus = !item.isHidden;
        const updated = currentModulesList.map(m => {
            if (m.id === moduleId) {
                return {
                    ...m,
                    lessons: (m.lessons || []).map(l => l.id === item.id ? { ...l, isHidden: newStatus } : l)
                };
            }
            return m;
        });
        syncModulesToCourse(updated);
        showToast(`Item "${item.title}" ${newStatus ? 'disembunyikan dari siswa' : 'ditampilkan kembali'}!`);
    };

    // State Modal Impor & Ekspor Dokumen (PDF, Excel, Word)
    const [showImportModal, setShowImportModal] = useState(false);
    const [showExportModal, setShowExportModal] = useState(false);
    const [showStructureGuideModal, setShowStructureGuideModal] = useState(false);
    const [structureGuideTab, setStructureGuideTab] = useState('word_pdf'); // 'word_pdf' | 'excel_csv'
    const [guideCopied, setGuideCopied] = useState(false);

    const sampleWordGuideText = `JUDUL: Pemrograman Web Dasar - Kelas X
DESKRIPSI: Pengenalan struktur HTML5, blok kode semantik, gambar ilustrasi, dan tabel perbandingan elemen.
KELAS: X RPL 1, X RPL 2

MODUL: Modul 1 - Pengenalan HTML5
MATERI: Struktur Dasar Dokumen HTML
DURASI: 20 Menit
ISI: HTML5 menggunakan elemen semantik agar struktur halaman mudah dibaca oleh browser dan mesin pencari.

[Sisipkan Gambar Langsung di Sini via Menu Insert → Pictures di Word]
Keterangan Gambar: Ilustrasi struktur layout semantik HTML5

[CODE: html]
<header>
  <h1>Portal Belajar SMK</h1>
  <nav><a href="#materi">Materi</a></nav>
</header>
<main>Konten Utama</main>
[/CODE]

[TABEL]
Elemen | Fungsi Utama | Contoh Penggunaan
header | Kepala halaman/bagian | Logo dan judul situs
nav | Daftar tautan navigasi | Menu utama
main | Konten inti halaman | Artikel atau modul belajar
[/TABEL]

KUIS: Kuis 1 - Pemahaman HTML5
DURASI: 15 Menit
SOAL: Perhatikan diagram struktur halaman di bawah ini. Tag semantik yang membungkus konten inti halaman adalah...
[Sisipkan Gambar Soal di Sini via Menu Insert → Pictures di Word]
A. <section>
B. <main>
C. <aside>
D. <footer>
KUNCI: B
POIN: 10

SOAL: Jelaskan perbedaan fungsi tag <header> dan <nav> pada struktur HTML5!
TIPE: ESAI
POIN: 20
KUNCI: <header> digunakan untuk bagian kepala halaman/artikel (logo, judul), sedangkan <nav> khusus untuk menampung tautan navigasi utama.`;

    const handleCopyWordGuide = () => {
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(sampleWordGuideText).then(() => {
                setGuideCopied(true);
                setTimeout(() => setGuideCopied(false), 2000);
            }).catch(() => { });
        }
        showToast('Contoh teks format Word/PDF berhasil disalin!');
    };

    const handleDownloadCsvTemplate = () => {
        const rows = [
            ['MODUL', 'TIPE', 'JUDUL_ITEM', 'DURASI', 'ISI_ATAU_PERTANYAAN', 'KODE_PROGRAM', 'TABEL_DATA', 'OPSI_A', 'OPSI_B', 'OPSI_C', 'OPSI_D', 'KUNCI_JAWABAN', 'POIN'],
            ['Modul 1 - Pengenalan HTML5', 'MATERI', 'Struktur Dasar HTML5', '20 Menit', 'HTML5 menyediakan tag semantik seperti header, nav, main, dan footer. (Untuk Excel .xlsx, sisipkan gambar langsung pada baris ini via Insert -> Pictures)', '<header><h1>Judul</h1></header>', 'Elemen|Fungsi;<header>|Kepala halaman;<main>|Konten utama', '', '', '', '', '', ''],
            ['Modul 1 - Pengenalan HTML5', 'KUIS_PG', 'Kuis 1 - HTML5', '15 Menit', 'Tag semantik untuk membungkus konten utama halaman adalah...', '', '', '<section>', '<main>', '<aside>', '<footer>', 'B', '10'],
            ['Modul 1 - Pengenalan HTML5', 'KUIS_ESAI', 'Kuis 1 - HTML5', '15 Menit', 'Jelaskan perbedaan fungsi tag <header> dan <nav> pada HTML5!', '', '', '', '', '', '', 'header untuk bagian kepala halaman/judul, sedangkan nav untuk daftar tautan navigasi.', '20']
        ];
        const csvContent = '\uFEFF' + rows.map(r => r.map(cell => `"${String(cell).replace(/"/g, '""')}"`).join(',')).join('\n');
        const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'template-pembelajaran-lengkap.csv';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);
        showToast('Template CSV/Excel lengkap berhasil diunduh!');
    };

    const handleDownloadDocTemplate = () => {
        const blob = new Blob([sampleWordGuideText], { type: 'text/plain;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'contoh-format-word-pembelajaran.txt';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);
        showToast('Contoh format Word (.txt) lengkap berhasil diunduh!');
    };
    const [importFile, setImportFile] = useState(null);
    const [importStatus, setImportStatus] = useState('Terbit');
    const [isDraggingImport, setIsDraggingImport] = useState(false);
    const [isImporting, setIsImporting] = useState(false);
    const [importError, setImportError] = useState(null);
    const [importSuccess, setImportSuccess] = useState(null);

    const handleSelectImportFile = (file) => {
        setImportError(null);
        setImportSuccess(null);
        if (!file) {
            setImportFile(null);
            return;
        }
        const ext = (file.name.split('.').pop() || '').toLowerCase();
        if (!['pdf', 'docx', 'doc', 'xlsx', 'xls', 'csv'].includes(ext)) {
            setImportError('Format berkas tidak didukung. Gunakan PDF (.pdf), Word (.docx), atau Excel (.xlsx, .xls, .csv).');
            return;
        }
        if (file.size > 2 * 1024 * 1024) {
            setImportError('Ukuran file terlalu besar. Batas maksimal ukuran file adalah 2 MB.');
            return;
        }
        setImportFile(file);
    };

    const openImportModal = () => {
        setImportError(null);
        setImportSuccess(null);
        setImportStatus('Terbit');
        setShowImportModal(true);
    };

    // Fungsi untuk membuka pembelajaran yang sudah ada
    const handleOpenPembelajaran = (item) => {
        try {
            setSelectedPembelajaranId(item.id);
            setJudulPembelajaran(item.judul || 'Pembelajaran');
            setDeskripsiSingkat(item.deskripsi || '');
            setStatusPembelajaran(item.status || 'Terbit');
            const validPublishCodes = ['X RPL 1', 'XI TKJ 2', 'XII RPL 2', 'X DKV 1'];
            const parsedPublishClasses = (item.kelasTarget || '')
                .split(',')
                .map((c) => c.trim())
                .filter((c) => validPublishCodes.includes(c));
            setSelectedPublishClasses(parsedPublishClasses);
            setPublishReleaseMode('schedule');
            setPublishScheduleSessionIdx(item.scheduleSessionIndex || 0);
            setPublishCustomAvailableFrom('');
            const initDates = {};
            if (Array.isArray(item.classReleases)) {
                item.classReleases.forEach((rel) => {
                    if (rel && rel.code && (rel.selected_date || rel.available_from)) {
                        initDates[rel.code] = rel.selected_date || String(rel.available_from).slice(0, 10);
                    }
                });
            }
            setPublishScheduleDateByClass(initDates);

            // Fallback jika item.modules belum ada dari data localStorage lama
            let courseMods = Array.isArray(item.modules) ? item.modules : null;
            if (!courseMods || courseMods.length === 0) {
                const fallbackFound = defaultInitialCourses.find(d => d.id === item.id || d.judul === item.judul);
                if (fallbackFound && Array.isArray(fallbackFound.modules)) {
                    courseMods = fallbackFound.modules;
                } else {
                    courseMods = [];
                }
            }

            setCurrentModulesList(courseMods);

            // Pastikan expandedModuleIds selalu array
            if (courseMods.length > 0 && courseMods[0] && courseMods[0].id) {
                setExpandedModuleIds([courseMods[0].id]);
            } else {
                setExpandedModuleIds([]);
            }
            setEditingModuleId(null);
            setPembelajaranSubTab('kurikulum');
            setPembelajaranViewMode('detail');
        } catch (err) {
            console.error('Error in handleOpenPembelajaran:', err);
            alert('Terjadi kesalahan saat membuka modul: ' + err.message);
        }
    };

    // Fungsi untuk menangani impor file (PDF, Excel, Word)
    const handleFileImportSubmit = async (e) => {
        e.preventDefault();
        if (!importFile) {
            setImportError('Silakan pilih berkas PDF, Excel (.xlsx, .xls, .csv), atau Word terlebih dahulu.');
            return;
        }
        if (importFile.size > 2 * 1024 * 1024) {
            setImportError('Ukuran file terlalu besar. Batas maksimal ukuran file adalah 2 MB.');
            return;
        }

        setIsImporting(true);
        setImportError(null);
        setImportSuccess(null);

        const formData = new FormData();
        formData.append('file', importFile);
        if (selectedClass?.code) {
            formData.append('kelas_target', selectedClass.code);
        }
        formData.append('status', importStatus || 'Terbit');

        try {
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            const response = await fetch('/guru/pembelajaran/impor', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': token || '',
                    'Accept': 'application/json'
                },
                body: formData
            });

            const data = await response.json();
            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Gagal mengimpor berkas pembelajaran.');
            }

            const newCourse = data.course;
            const newId = Date.now();
            const parsedMods = Array.isArray(newCourse.modules) ? newCourse.modules : [];
            const totalItems = parsedMods.reduce((acc, m) => acc + ((m.lessons || []).length), 0);
            const formattedCourse = {
                id: newId,
                slug: newCourse.slug || ('pembelajaran-' + newId),
                judul: newCourse.title || newCourse.judul || 'Pembelajaran Impor',
                deskripsi: newCourse.deskripsi || newCourse.description || '',
                status: newCourse.status || importStatus || 'Terbit',
                kelasTarget: newCourse.kelasTarget || selectedClass?.code || 'X RPL 1',
                totalSiswa: 36,
                modulCount: parsedMods.length,
                itemCount: newCourse.itemCount || totalItems,
                updatedAt: 'Baru saja diimpor',
                modules: parsedMods,
                quiz: newCourse.quiz || null
            };

            setDaftarPembelajaran(prev => [formattedCourse, ...prev]);
            setSelectedPembelajaranId(newId);
            setJudulPembelajaran(formattedCourse.judul);
            setDeskripsiSingkat(formattedCourse.deskripsi);
            setStatusPembelajaran(formattedCourse.status);
            setCurrentModulesList(formattedCourse.modules);
            setExpandedModuleIds(formattedCourse.modules[0]?.id ? [formattedCourse.modules[0].id] : []);
            setImportSuccess(`Sukses! Pembelajaran "${formattedCourse.judul}" dengan ${formattedCourse.modulCount} modul dan ${formattedCourse.itemCount} materi/kuis berhasil dibuat otomatis.`);

            setTimeout(() => {
                setShowImportModal(false);
                setImportFile(null);
                setImportSuccess(null);
                setPembelajaranViewMode('detail');
                setPembelajaranSubTab('kurikulum');
            }, 1200);

        } catch (err) {
            setImportError(err.message || 'Terjadi kesalahan saat memproses berkas.');
        } finally {
            setIsImporting(false);
        }
    };

    // Fungsi untuk menambah pembelajaran baru
    const handleTambahPembelajaran = () => {
        const newId = Date.now();
        const initialMod = {
            id: 'mod-' + newId + '-1',
            title: 'Modul 1: Pendahuluan',
            description: '',
            lessons: []
        };
        const newPembelajaran = {
            id: newId,
            judul: 'Pembelajaran Baru Tanpa Judul',
            deskripsi: '',
            status: 'Draf',
            kelasTarget: 'X RPL 1',
            totalSiswa: 36,
            modulCount: 1,
            itemCount: 0,
            updatedAt: 'Hari ini',
            modules: [initialMod]
        };
        setDaftarPembelajaran([newPembelajaran, ...daftarPembelajaran]);
        setSelectedPembelajaranId(newId);
        setJudulPembelajaran(newPembelajaran.judul);
        setDeskripsiSingkat('');
        setStatusPembelajaran('Draf');
        setCurrentModulesList([initialMod]);
        setExpandedModuleIds([initialMod.id]);
        setPembelajaranSubTab('ringkasan');
        setPembelajaranViewMode('detail');
        showToast('Pembelajaran baru berhasil dibuat!');
    };

    // Class Settings Form state
    const [settingsClassName, setSettingsClassName] = useState('X RPL 1 - Pemrograman Web Dasar');
    const [settingsKkm, setSettingsKkm] = useState('75');
    const [settingsTugasWeight, setSettingsTugasWeight] = useState('40');
    const [settingsKuisWeight, setSettingsKuisWeight] = useState('60');
    const [settingsLockSeq, setSettingsLockSeq] = useState(true);
    const [settingsShowDiscussion, setSettingsShowDiscussion] = useState(true);
    const [settingsAllowRetake, setSettingsAllowRetake] = useState(false);
    const [settingsSavedAlert, setSettingsSavedAlert] = useState(false);

    const [selectedClass, setSelectedClass] = useState(
        initialTeacherNav.selectedClass || {
            code: 'X RPL 1',
            name: 'Pemrograman Web Dasar',
            major: 'Rekayasa Perangkat Lunak',
            status: 'Aktif Semester Genap'
        }
    );
    const [moduleFilter, setModuleFilter] = useState('all');
    const [searchQuery, setSearchQuery] = useState('');
    const [selectedDay, setSelectedDay] = useState(initialTeacherNav.selectedDay || 'Semua');

    useEffect(() => {
        try {
            localStorage.setItem(teacherNavStorageKey, JSON.stringify({
                currentView,
                classActiveMenu,
                selectedClass,
                selectedDay
            }));
        } catch (e) { }
    }, [currentView, classActiveMenu, selectedClass, selectedDay]);

    useEffect(() => {
        if (currentView !== 'class_detail' || classActiveMenu !== 'presensi') return;
        const currentClassCode = selectedClass?.code || 'X RPL 1';
        const recordKey = `${currentClassCode}__${classPresensiDate}__${classPresensiSession}`;
        const url = `/guru/presensi?source_type=guru_mapel&date=${encodeURIComponent(classPresensiDate)}&class_name=${encodeURIComponent(currentClassCode)}&subject_name=${encodeURIComponent(selectedClass?.name || '')}`;
        let cancelled = false;
        fetch(url, { headers: { Accept: 'application/json' } })
            .then((r) => (r.ok ? r.json() : null))
            .then((json) => {
                if (cancelled || !json?.success || !Array.isArray(json.students) || json.students.length === 0) return;
                const cap = (s) => (s ? s.charAt(0).toUpperCase() + s.slice(1).toLowerCase() : 'Hadir');
                const anySaved = json.students.some((st) => st.saved);
                setClassPresensiRecords((prev) => ({
                    ...prev,
                    [recordKey]: json.students.map((st) => ({
                        user_id: st.student_user_id,
                        nis: st.nisn || st.username || String(st.student_user_id),
                        name: st.name,
                        status: st.saved ? cap(st.status) : '',
                        note: st.note || ''
                    }))
                }));
                if (anySaved) {
                    setClassPresensiSavedKeys((prev) => ({ ...prev, [recordKey]: true }));
                }
            })
            .catch(() => {});
        return () => { cancelled = true; };
    }, [currentView, classActiveMenu, classPresensiDate, classPresensiSession, selectedClass]);

    const getDbStudentCount = (classCode) =>
        (Array.isArray(window.__DB_STUDENTS__) ? window.__DB_STUDENTS__ : []).filter(
            (s) => s.class_name === classCode
        ).length;

    const publishClassOptions = [
        { code: 'X RPL 1', name: 'Pemrograman Web Dasar', students: getDbStudentCount('X RPL 1') || 36 },
        { code: 'XI TKJ 2', name: 'Administrasi Server Jaringan', students: getDbStudentCount('XI TKJ 2') || 34 },
        { code: 'XII RPL 2', name: 'Pemrograman Berorientasi Objek', students: getDbStudentCount('XII RPL 2') || 35 },
        { code: 'X DKV 1', name: 'Dasar Desain Grafis & UI', students: getDbStudentCount('X DKV 1') || 36 },
    ];
    const selectedPublishClassObjects = publishClassOptions.filter((c) => selectedPublishClasses.includes(c.code));
    const selectedPublishCount = selectedPublishClassObjects.length;
    const selectedPublishTotalStudents = selectedPublishClassObjects.reduce((sum, c) => sum + c.students, 0);

    const togglePublishClass = (code) => {
        setSelectedPublishClasses((prev) => {
            const validPrev = prev.filter((c) => publishClassOptions.some((opt) => opt.code === c));
            return validPrev.includes(code) ? validPrev.filter((c) => c !== code) : [...validPrev, code];
        });
    };

    const [publishReleaseMode, setPublishReleaseMode] = useState('schedule');
    const [publishScheduleSessionIdx, setPublishScheduleSessionIdx] = useState(0);
    const [publishCustomAvailableFrom, setPublishCustomAvailableFrom] = useState('');
    const [publishScheduleDateByClass, setPublishScheduleDateByClass] = useState({});
    const [scheduleCalendarMonth, setScheduleCalendarMonth] = useState(() => {
        const d = new Date();
        return { year: d.getFullYear(), month: d.getMonth() };
    });
    const [isSavingPenerbitan, setIsSavingPenerbitan] = useState(false);

    const teacherScheduleDatesMap = (window.__DB_TEACHER_SCHEDULE_DATES__ && typeof window.__DB_TEACHER_SCHEDULE_DATES__ === 'object')
        ? window.__DB_TEACHER_SCHEDULE_DATES__
        : {};

    const getScheduleDateOptionsForClass = (classCode) => {
        const list = teacherScheduleDatesMap[classCode];
        if (Array.isArray(list) && list.length > 0) return list;
        return [];
    };

    const getSelectedScheduleSlotForClass = (classCode) => {
        const opts = getScheduleDateOptionsForClass(classCode);
        if (opts.length === 0) return null;
        const pickedDate = publishScheduleDateByClass[classCode];
        return opts.find((o) => o.date === pickedDate) || opts[0];
    };

    const classScheduleMap = {
        'X RPL 1': [
            { dayIndex: 1, dayName: 'Senin', start: '07:30', end: '10:00', shortLabel: 'Senin, 07.30 WIB' },
            { dayIndex: 3, dayName: 'Rabu', start: '09:30', end: '12:00', shortLabel: 'Rabu, 09.30 WIB' },
        ],
        'XI TKJ 2': [
            { dayIndex: 2, dayName: 'Selasa', start: '08:00', end: '11:30', shortLabel: 'Selasa, 08.00 WIB' },
        ],
        'XII RPL 2': [
            { dayIndex: 3, dayName: 'Rabu', start: '09:30', end: '12:00', shortLabel: 'Rabu, 09.30 WIB' },
        ],
        'X DKV 1': [
            { dayIndex: 4, dayName: 'Kamis', start: '07:30', end: '10:00', shortLabel: 'Kamis, 07.30 WIB' },
        ],
    };

    const formatIndoDateTime = (dateObj) => {
        if (!dateObj || isNaN(dateObj.getTime())) return 'Sesuai jadwal';
        const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        const dName = days[dateObj.getDay()];
        const dd = String(dateObj.getDate()).padStart(2, '0');
        const mm = months[dateObj.getMonth()];
        const yy = dateObj.getFullYear();
        const hh = String(dateObj.getHours()).padStart(2, '0');
        const mi = String(dateObj.getMinutes()).padStart(2, '0');
        return `${dName}, ${dd} ${mm} ${yy} • ${hh}.${mi} WIB`;
    };

    const getWeeklySessionsForClass = (classCode) => {
        const slots = classScheduleMap[classCode] || classScheduleMap['X RPL 1'];
        const now = new Date();
        const currentDay = now.getDay() === 0 ? 7 : now.getDay(); // 1=Mon..7=Sun

        return slots.map((cfg) => {
            const daysAhead = (cfg.dayIndex - currentDay + 7) % 7;
            const [sh, sm] = cfg.start.split(':').map(Number);
            const [eh, em] = cfg.end.split(':').map(Number);

            const candidate = new Date(now);
            candidate.setDate(now.getDate() + daysAhead);
            candidate.setHours(sh, sm, 0, 0);

            const candidateEnd = new Date(candidate);
            candidateEnd.setHours(eh, em, 0, 0);

            if (daysAhead === 0 && now > candidateEnd) {
                candidate.setDate(candidate.getDate() + 7);
            }

            return {
                availableFromIso: candidate.toISOString(),
                shortLabel: cfg.shortLabel,
                fullLabel: formatIndoDateTime(candidate),
                timestamp: candidate.getTime(),
            };
        }).sort((a, b) => a.timestamp - b.timestamp);
    };

    const getNextScheduleForClass = (classCode, sessionIdx = publishScheduleSessionIdx) => {
        const sessions = getWeeklySessionsForClass(classCode);
        return sessions[sessionIdx] || sessions[0];
    };

    const handleSavePenerbitan = async () => {
        const targetCodes = selectedPublishClassObjects.map((c) => c.code);
        const targetText = targetCodes.length > 0
            ? targetCodes.join(', ')
            : 'Belum ada kelas';

        const releaseEntries = selectedPublishClassObjects.map((c) => {
            const slot = getSelectedScheduleSlotForClass(c.code);
            if (slot) {
                return {
                    code: c.code,
                    release_mode: 'schedule',
                    selected_date: slot.date,
                    start_time: slot.start_time,
                    available_from: slot.available_from,
                    schedule_label: slot.short_label,
                };
            }
            const resolved = getNextScheduleForClass(c.code);
            return {
                code: c.code,
                release_mode: 'schedule',
                available_from: resolved.availableFromIso,
                schedule_label: resolved.shortLabel,
            };
        });

        setDaftarPembelajaran((prev) =>
            prev.map((p) =>
                p.id === selectedPembelajaranId
                    ? {
                        ...p,
                        judul: judulPembelajaran.trim() || p.judul,
                        deskripsi: deskripsiSingkat.trim(),
                        status: statusPembelajaran,
                        kelasTarget: targetText,
                        totalSiswa: selectedPublishTotalStudents,
                        releaseMode: 'schedule',
                        scheduleSessionIndex: publishScheduleSessionIdx,
                        customAvailableFrom: '',
                        classReleases: releaseEntries,
                        updatedAt: 'Baru saja',
                    }
                    : p
            )
        );

        const currentCourse = daftarPembelajaran.find((p) => p.id === selectedPembelajaranId);
        setIsSavingPenerbitan(true);
        let saveFailedMessage = null;
        try {
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            const res = await fetch('/guru/pembelajaran/penerbitan', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token || '',
                },
                body: JSON.stringify({
                    client_key: String(currentCourse?.slug || currentCourse?.id || selectedPembelajaranId),
                    judul: judulPembelajaran.trim() || currentCourse?.judul || 'Pembelajaran',
                    deskripsi: deskripsiSingkat.trim(),
                    status: statusPembelajaran,
                    release_mode: 'schedule',
                    schedule_session_index: publishScheduleSessionIdx,
                    custom_available_from: null,
                    classes: releaseEntries,
                    total_siswa: selectedPublishTotalStudents,
                    modul_count: (currentModulesList || []).length,
                    item_count: (currentModulesList || []).reduce((acc, m) => acc + ((m.lessons || []).length), 0),
                    modules: currentModulesList || [],
                }),
            });
            if (!res.ok) {
                const errData = await res.json().catch(() => ({}));
                const firstErr = errData?.errors ? Object.values(errData.errors).flat()[0] : null;
                saveFailedMessage = firstErr || errData?.message || 'Tanggal rilis tidak valid dengan jadwal mengajar Anda.';
            }
        } catch (err) {
            console.warn('Sinkronisasi penerbitan ke server gagal:', err);
        } finally {
            setIsSavingPenerbitan(false);
        }

        if (saveFailedMessage) {
            showToast(saveFailedMessage, 'error');
            return;
        }

        if (statusPembelajaran === 'Draf') {
            showToast('Pembelajaran disimpan sebagai Draf.');
        } else if (selectedPublishCount === 0) {
            showToast('Penerbitan disimpan, namun belum ada kelas yang dipilih.', 'error');
        } else {
            showToast(`Penerbitan disimpan! Jadwal akses aktif untuk ${selectedPublishCount} kelas.`);
        }
    };

    const [classList, setClassList] = useState([]);
    const [classListLoading, setClassListLoading] = useState(true);

    useEffect(() => {
        setClassListLoading(true);
        fetch('/guru/api/kelas-dan-jadwal', { headers: { Accept: 'application/json' } })
            .then((r) => r.json())
            .then((res) => {
                if (res?.success && Array.isArray(res.classes)) {
                    const mapped = res.classes.map((c) => {
                        const subjNames = Array.isArray(c.subjects) ? c.subjects.map((s) => s.name).join(', ') : 'Mata Pelajaran';
                        return {
                            id: c.id,
                            code: c.name,
                            name: subjNames || c.name,
                            major: c.concentration_name || c.concentration_code || 'Kejuruan',
                            badge: 'Aktif',
                            badgeColor: 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            students: Number(c.student_count || 0),
                            schedule: c.schedule_label || 'Sesuai Jadwal',
                            room: `Kelas ${c.name}`,
                            modulesCount: Number(c.modules_count || 0),
                            manage_url: c.manage_url,
                        };
                    });
                    setClassList(mapped);
                }
            })
            .catch(() => {})
            .finally(() => setClassListLoading(false));
    }, []);

    const modulesData = [
        {
            id: 1,
            type: 'pdf',
            formatLabel: 'Format: PDF & Slide PPT',
            formatBadgeColor: 'bg-amber-100/70 text-amber-900 border-amber-200',
            uploadDate: '12 Jan 2025',
            author: 'Bpk. Hendra Gunawan',
            title: 'Bab 1: Pengenalan HTML5 & Struktur Semantik Dokumen Web',
            description: 'Pengantar dasar HTML5, struktur dasar dokumen, tag semantik (header, nav, main, footer), dan hierarki elemen web untuk standar industri pengembang website modern.',
            attachment: 'Modul_01_HTML5_Dasar.pdf (4.2 MB)',
            statsText: '36/36 Siswa mengunduh (100%)'
        },
        {
            id: 2,
            type: 'video',
            formatLabel: 'Format: Video & Panduan Lab',
            formatBadgeColor: 'bg-purple-100/70 text-purple-900 border-purple-200',
            uploadDate: '19 Jan 2025',
            author: 'Bpk. Hendra Gunawan',
            title: 'Bab 2: Desain Web Modern & Tata Letak CSS Flexbox',
            description: 'Penerapan konsep flex-direction, justify-content, align-items, flex-wrap dalam membangun navigation bar dan grid kartu responsif dengan studi kasus riil.',
            attachment: 'Video_Tutorial_Flexbox.mp4 (45 Menit)',
            statsText: '34/36 Siswa selesai menonton (94%)'
        },
        {
            id: 3,
            type: 'link',
            formatLabel: 'Format: Link Repositori & Live Demo',
            formatBadgeColor: 'bg-emerald-100/70 text-emerald-900 border-emerald-200',
            uploadDate: '26 Jan 2025',
            author: 'Bpk. Hendra Gunawan',
            title: 'Bab 3: Responsive Web Design & Latihan Proyek Mini UI',
            description: 'Studi kasus pembuatan landing page profil sekolah SMK dengan media queries mobile-first dan aset grafis siap pakai sesuai spesifikasi industri frontend web.',
            attachment: 'github.com/smk-mutuharjo/mini-project-web',
            statsText: '31/36 Siswa submit tugas (86%)'
        }
    ];

    const scheduleList = Array.isArray(window.__DB_TEACHER_SCHEDULES__)
        ? window.__DB_TEACHER_SCHEDULES__
        : [];

    const dayTabs = [
        { id: 'Semua', label: 'Semua Hari', count: scheduleList.length },
        { id: 'Senin', label: 'Senin', count: scheduleList.filter((s) => s.day === 'Senin').length },
        { id: 'Selasa', label: 'Selasa', count: scheduleList.filter((s) => s.day === 'Selasa').length },
        { id: 'Rabu', label: 'Rabu', count: scheduleList.filter((s) => s.day === 'Rabu').length },
        { id: 'Kamis', label: 'Kamis', count: scheduleList.filter((s) => s.day === 'Kamis').length },
        { id: 'Jumat', label: 'Jumat', count: scheduleList.filter((s) => s.day === 'Jumat').length }
    ];

    const filteredModules = modulesData.filter(m => {
        if (moduleFilter === 'pdf') return m.type === 'pdf';
        if (moduleFilter === 'video') return m.type === 'video';
        if (moduleFilter === 'link') return m.type === 'link';
        return true;
    });

    const todayDayName = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'][new Date().getDay()];

    const dayOrder = { Senin: 1, Selasa: 2, Rabu: 3, Kamis: 4, Jumat: 5, Sabtu: 6, Minggu: 7 };

    const filteredSchedule = scheduleList
        .filter(item => {
            if (selectedDay === 'Semua') return true;
            return item.day === selectedDay;
        })
        .sort((a, b) => {
            const orderDiff = (dayOrder[a.day] || 99) - (dayOrder[b.day] || 99);
            if (orderDiff !== 0) return orderDiff;
            return a.time.localeCompare(b.time);
        });

    const groupedScheduleByDay = filteredSchedule.reduce((acc, item) => {
        const existing = acc.find(group => group.day === item.day);
        if (existing) {
            existing.items.push(item);
        } else {
            acc.push({ day: item.day, items: [item] });
        }
        return acc;
    }, []);

    useEffect(() => {
        const timer = setTimeout(() => {
            if (window.__GLOBAL_LENIS__ && typeof window.__GLOBAL_LENIS__.resize === 'function') {
                window.__GLOBAL_LENIS__.resize();
            }
        }, 60);
        return () => clearTimeout(timer);
    }, [currentView, selectedDay, filteredSchedule.length]);

    const handleEnterClass = (cls) => {
        setSelectedClass(cls);
        setClassActiveMenu('pembelajaran');
        setPembelajaranViewMode('list');
        setCurrentView('class_detail');
        window.scrollTo({ top: 0, behavior: 'smooth' });
    };

    const handleBackToDashboard = () => {
        setCurrentView('dashboard');
        setMobileSidebarOpen(false);
        window.scrollTo({ top: 0, behavior: 'smooth' });
    };

    const renderGradeRecapView = () => {
        const activeCard = selectedGradeCardId
            ? gradeRecapCards.find((c) => String(c.id) === String(selectedGradeCardId)) || null
            : null;

        if (!activeCard) {
            return (
                <div className="w-full min-w-0 max-w-6xl mx-auto space-y-6 pb-12">
                    <div className="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-4 border-b border-slate-200/80">
                        <div>
                            <nav className="flex items-center gap-2 text-xs font-medium text-slate-400 mb-1.5">
                                <button type="button" onClick={() => setCurrentView('dashboard')} className="hover:text-slate-700 cursor-pointer">
                                    Portal Guru
                                </button>
                                <span>/</span>
                                <span className="text-blue-600 font-semibold">Nilai</span>
                            </nav>
                            <h1 className="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Rekap Nilai &amp; Evaluasi</h1>
                            <p className="text-xs sm:text-sm text-slate-500 mt-1 max-w-2xl">
                                Pilih kartu kelas dan mata pelajaran yang Anda ampu untuk melihat leger nilai tugas, kuis, dan rata-rata ketuntasan siswa.
                            </p>
                        </div>
                    </div>

                    {gradeRecapCards.length === 0 ? (
                        <div className="bg-white rounded-2xl border border-dashed border-slate-300 p-10 text-center space-y-2">
                            <p className="text-sm font-bold text-slate-700">Belum Ada Kelas &amp; Mata Pelajaran Terdaftar</p>
                            <p className="text-xs text-slate-500">Pastikan penugasan jadwal mengajar Anda sudah diatur oleh Admin Sekolah.</p>
                        </div>
                    ) : (
                        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                            {gradeRecapCards.map((card) => (
                                <div
                                    key={card.id}
                                    onClick={() => {
                                        setSelectedGradeCardId(card.id);
                                        setGradeRecapTab('all');
                                        setGradeSearchQuery('');
                                        setGradeStatusFilter('Semua');
                                    }}
                                    className="bg-white rounded-2xl border border-slate-200/80 hover:border-blue-300 hover:shadow-md transition p-6 cursor-pointer flex flex-col justify-between"
                                >
                                    <div>
                                        <div className="flex items-center justify-between gap-2 mb-3">
                                            <span className="px-2.5 py-1 rounded-lg bg-blue-50 text-blue-700 border border-blue-100 text-[11px] font-extrabold">
                                                {card.class_name}
                                            </span>
                                            <span className="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-100 text-[11px] font-bold">
                                                {card.semester_label}
                                            </span>
                                        </div>
                                        <h3 className="text-lg font-bold text-slate-900 leading-snug">{card.subject_name}</h3>
                                        <p className="text-xs text-slate-500 mt-0.5">{card.major_name}</p>

                                        <div className="grid grid-cols-3 gap-2 my-4">
                                            <div className="rounded-xl bg-slate-50 border border-slate-100 p-2.5 text-center">
                                                <p className="text-[10px] font-bold uppercase text-slate-400">Siswa</p>
                                                <p className="text-xs font-extrabold text-slate-800 mt-0.5">{card.student_count} Siswa</p>
                                            </div>
                                            <div className="rounded-xl bg-slate-50 border border-slate-100 p-2.5 text-center">
                                                <p className="text-[10px] font-bold uppercase text-slate-400">Tugas &amp; Kuis</p>
                                                <p className="text-[11px] font-extrabold text-slate-800 mt-0.5">{card.task_count} Tugas • {card.quiz_count} Kuis</p>
                                            </div>
                                            <div className="rounded-xl bg-slate-50 border border-slate-100 p-2.5 text-center">
                                                <p className="text-[10px] font-bold uppercase text-slate-400">Rata-Rata</p>
                                                <p className="text-xs font-extrabold text-emerald-600 mt-0.5">
                                                    {card.avg_score} <span className="text-[10px] text-slate-400 font-semibold">({card.pass_percent}%)</span>
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    <button
                                        type="button"
                                        className="w-full py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm transition cursor-pointer"
                                    >
                                        Buka Rekap Nilai &rarr;
                                    </button>
                                </div>
                            ))}
                        </div>
                    )}
                </div>
            );
        }

        const taskCols = Array.isArray(activeCard.task_columns) ? activeCard.task_columns : [];
        const quizCols = Array.isArray(activeCard.quiz_columns) ? activeCard.quiz_columns : [];
        const studentsRows = (Array.isArray(activeCard.students) ? activeCard.students : []).filter((st) => {
            const q = gradeSearchQuery.trim().toLowerCase();
            if (q && !(st.name || '').toLowerCase().includes(q) && !(st.nisn || '').toLowerCase().includes(q)) {
                return false;
            }
            if (gradeStatusFilter !== 'Semua' && st.status !== gradeStatusFilter) {
                return false;
            }
            return true;
        });

        const badgeForStatus = (status) => {
            if (status === 'Tuntas') {
                return <span className="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Tuntas</span>;
            }
            if (status === 'Remedial') {
                return <span className="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">Remedial</span>;
            }
            return <span className="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-500 border border-slate-200">Belum Dinilai</span>;
        };

        return (
            <div className="w-full min-w-0 max-w-6xl mx-auto space-y-6 pb-12">
                {/* Top Bar */}
                <div className="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-4 border-b border-slate-200/80">
                    <div className="space-y-1.5">
                        <button
                            type="button"
                            onClick={() => setSelectedGradeCardId(null)}
                            className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold shadow-2xs cursor-pointer transition"
                        >
                            <span>&larr; Ganti Kelas</span>
                        </button>
                        <h1 className="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                            Leger Nilai — {activeCard.class_name} ({activeCard.subject_name})
                        </h1>
                        <p className="text-xs text-slate-500">
                            {activeCard.major_name} &bull; Batas Lulus (KKM): <strong className="text-slate-800">{gradeKkm}</strong> &bull; Rata-rata Kelas: <strong className="text-emerald-600">{activeCard.avg_score}</strong>
                        </p>
                    </div>

                    <div className="flex flex-wrap items-center gap-2.5">
                        <select
                            value={activeCard.id}
                            onChange={(e) => setSelectedGradeCardId(e.target.value)}
                            className="px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-xs font-bold text-slate-700 shadow-2xs"
                        >
                            {gradeRecapCards.map((c) => (
                                <option key={c.id} value={c.id}>{c.class_name} - {c.subject_name}</option>
                            ))}
                        </select>
                        <a
                            href={`/guru/nilai/${encodeURIComponent(activeCard.id)}/ekspor`}
                            className="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition shadow-xs whitespace-nowrap"
                        >
                            <Icons.Download className="w-3.5 h-3.5 text-white" />
                            <span>Ekspor Nilai (.xlsx)</span>
                        </a>
                    </div>
                </div>

                {/* 3 Filter Tabs + Search & Status Filter */}
                <div className="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                    <div className="inline-flex flex-wrap p-1 bg-white border border-slate-200/80 rounded-2xl shadow-2xs gap-1">
                        {[
                            { id: 'all', label: 'Semua (Leger Akhir)' },
                            { id: 'tasks', label: `Rekap Nilai Tugas (${taskCols.length})` },
                            { id: 'quizzes', label: `Rekap Nilai Kuis (${quizCols.length})` }
                        ].map((t) => (
                            <button
                                key={t.id}
                                type="button"
                                onClick={() => setGradeRecapTab(t.id)}
                                className={`px-3.5 py-2 rounded-xl text-xs font-bold transition cursor-pointer ${gradeRecapTab === t.id
                                    ? 'bg-blue-600 text-white shadow-xs'
                                    : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50'
                                    }`}
                            >
                                {t.label}
                            </button>
                        ))}
                    </div>

                    <div className="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                        <div className="relative w-full sm:w-64">
                            <div className="absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none">
                                <Icons.Search className="w-3.5 h-3.5 text-slate-400" />
                            </div>
                            <input
                                type="text"
                                value={gradeSearchQuery}
                                onChange={(e) => setGradeSearchQuery(e.target.value)}
                                placeholder="Cari nama atau NISN siswa..."
                                className="w-full pl-9 pr-3 py-2 bg-white border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:border-blue-500"
                            />
                        </div>
                        <select
                            value={gradeStatusFilter}
                            onChange={(e) => setGradeStatusFilter(e.target.value)}
                            className="px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs font-bold text-slate-700"
                        >
                            <option value="Semua">Semua Status</option>
                            <option value="Tuntas">Tuntas (&ge; {gradeKkm})</option>
                            <option value="Remedial">Remedial (&lt; {gradeKkm})</option>
                        </select>
                    </div>
                </div>

                {/* Table with Sticky Left & Right Columns */}
                <div className="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden w-full min-w-0">
                    <div className="w-full overflow-x-auto">
                        <table className="w-full min-w-[680px] text-left border-collapse text-xs">
                            <thead>
                                <tr className="bg-slate-50 border-b border-slate-200 text-slate-600 text-[11px] uppercase tracking-wider font-extrabold">
                                    <th className="py-3.5 px-3 w-12 text-center sticky left-0 z-20 bg-slate-50 border-r border-slate-200/70">No</th>
                                    <th className="py-3.5 px-4">NISN</th>
                                    <th className="py-3.5 px-4 sticky left-12 z-20 bg-slate-50 border-r border-slate-200/70 min-w-[170px]">Nama Siswa</th>

                                    {gradeRecapTab === 'all' && (
                                        <>
                                            <th className="py-3.5 px-4 text-center">Rata-Rata Tugas</th>
                                            <th className="py-3.5 px-4 text-center">Rata-Rata Kuis</th>
                                            <th className="py-3.5 px-4 text-center sticky right-28 z-20 bg-slate-50 border-l border-slate-200/70">Nilai Akhir</th>
                                        </>
                                    )}

                                    {gradeRecapTab === 'tasks' && (
                                        <>
                                            {taskCols.map((tc) => (
                                                <th key={tc.id} title={tc.title} className="py-3.5 px-3 text-center cursor-help whitespace-nowrap">
                                                    <span className="underline decoration-dotted decoration-slate-400">{tc.code}</span>
                                                </th>
                                            ))}
                                            <th className="py-3.5 px-4 text-center sticky right-28 z-20 bg-slate-50 border-l border-slate-200/70">Rata-Rata Tugas</th>
                                        </>
                                    )}

                                    {gradeRecapTab === 'quizzes' && (
                                        <>
                                            {quizCols.map((qc) => (
                                                <th key={qc.key} title={qc.title} className="py-3.5 px-3 text-center cursor-help whitespace-nowrap">
                                                    <span className="underline decoration-dotted decoration-slate-400">{qc.code}</span>
                                                </th>
                                            ))}
                                            <th className="py-3.5 px-4 text-center sticky right-28 z-20 bg-slate-50 border-l border-slate-200/70">Rata-Rata Kuis</th>
                                        </>
                                    )}

                                    <th className="py-3.5 px-4 text-center w-28 sticky right-0 z-20 bg-slate-50 border-l border-slate-200/70">Status</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-100">
                                {studentsRows.length === 0 ? (
                                    <tr>
                                        <td colSpan={10} className="py-10 text-center text-slate-400">
                                            Tidak ada data siswa yang cocok dengan filter.
                                        </td>
                                    </tr>
                                ) : studentsRows.map((st) => (
                                    <tr key={st.student_id} className="hover:bg-slate-50/80 transition group">
                                        <td className="py-3.5 px-3 text-center font-semibold text-slate-500 sticky left-0 z-10 bg-white group-hover:bg-slate-50 border-r border-slate-100">{st.no}</td>
                                        <td className="py-3.5 px-4 font-mono text-slate-600 whitespace-nowrap">{st.nisn}</td>
                                        <td className="py-3.5 px-4 font-bold text-slate-900 sticky left-12 z-10 bg-white group-hover:bg-slate-50 border-r border-slate-100 whitespace-nowrap">{st.name}</td>

                                        {gradeRecapTab === 'all' && (
                                            <>
                                                <td className="py-3.5 px-4 text-center font-semibold text-slate-700">{st.avg_task ?? '-'}</td>
                                                <td className="py-3.5 px-4 text-center font-semibold text-slate-700">{st.avg_quiz ?? '-'}</td>
                                                <td className="py-3.5 px-4 text-center font-extrabold text-sm text-slate-900 sticky right-28 z-10 bg-white group-hover:bg-slate-50 border-l border-slate-100">
                                                    {st.final_score ?? '-'}
                                                </td>
                                            </>
                                        )}

                                        {gradeRecapTab === 'tasks' && (
                                            <>
                                                {taskCols.map((tc) => {
                                                    const v = st.task_scores?.[tc.code] ?? null;
                                                    return (
                                                        <td key={tc.id} title={tc.title} className={`py-3.5 px-3 text-center font-semibold ${v !== null && v < gradeKkm ? 'text-rose-600' : 'text-slate-700'}`}>
                                                            {v ?? '-'}
                                                        </td>
                                                    );
                                                })}
                                                <td className="py-3.5 px-4 text-center font-extrabold text-sm text-slate-900 sticky right-28 z-10 bg-white group-hover:bg-slate-50 border-l border-slate-100">
                                                    {st.avg_task ?? '-'}
                                                </td>
                                            </>
                                        )}

                                        {gradeRecapTab === 'quizzes' && (
                                            <>
                                                {quizCols.map((qc) => {
                                                    const v = st.quiz_scores?.[qc.code] ?? null;
                                                    return (
                                                        <td key={qc.key} title={qc.title} className={`py-3.5 px-3 text-center font-semibold ${v !== null && v < gradeKkm ? 'text-rose-600' : 'text-slate-700'}`}>
                                                            {v ?? '-'}
                                                        </td>
                                                    );
                                                })}
                                                <td className="py-3.5 px-4 text-center font-extrabold text-sm text-slate-900 sticky right-28 z-10 bg-white group-hover:bg-slate-50 border-l border-slate-100">
                                                    {st.avg_quiz ?? '-'}
                                                </td>
                                            </>
                                        )}

                                        <td className="py-3.5 px-4 text-center sticky right-0 z-10 bg-white group-hover:bg-slate-50 border-l border-slate-100">
                                            {badgeForStatus(st.status)}
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        );
    };

    return (
        <div className="min-h-screen bg-slate-50 text-slate-800 font-sans antialiased flex flex-col lg:flex-row lg:p-5 lg:gap-6">

            {/* MOBILE / TABLET TOP BAR (HAMBURGER MENU) */}
            <header className="lg:hidden sticky top-0 z-30 bg-white/95 backdrop-blur-md border-b border-slate-100 px-4 py-3 flex items-center justify-between gap-3">
                <div className="flex items-center gap-2.5 min-w-0 select-none">
                    <img src="/images/logo-smk-mutuharjo.png" alt="Logo SMK Muhammadiyah 1 Sukoharjo" className="w-8 h-8 object-contain shrink-0" />
                    <div className="min-w-0">
                        <h1 className="font-extrabold text-slate-900 text-sm tracking-tight leading-tight truncate">SMK Mutuharjo</h1>
                        <p className="text-[10px] font-semibold text-blue-600 uppercase tracking-wider truncate">Teacher Portal</p>
                    </div>
                </div>
                <button
                    type="button"
                    onClick={() => setMobileSidebarOpen(true)}
                    className="p-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 cursor-pointer shrink-0 transition-colors"
                    aria-label="Buka Menu Navigasi"
                >
                    <svg className="w-5 h-5" fill="none" stroke="currentColor" strokeWidth="2.2" viewBox="0 0 24 24">
                        <path strokeLinecap="round" strokeLinejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </header>

            {/* BACKDROP FOR MOBILE DRAWER */}
            {mobileSidebarOpen && (
                <div
                    onClick={() => setMobileSidebarOpen(false)}
                    className="fixed inset-0 z-40 bg-slate-900/40 backdrop-blur-[1px] lg:hidden"
                />
            )}

            {/* 1. LEFT SIDEBAR (FLOATING ROUNDED CARD SEPERTI ADMIN) */}
            <aside className={`fixed inset-y-0 left-0 z-50 w-72 lg:w-64 max-w-[85vw] bg-white border-r lg:border border-slate-200/80 lg:rounded-3xl lg:shadow-xs flex flex-col justify-between shrink-0 p-4 sm:p-5 overflow-y-auto [scrollbar-width:none] [&::-webkit-scrollbar]:hidden transition-transform duration-200 ease-out lg:sticky lg:top-5 lg:self-start lg:h-[calc(100vh-2.5rem)] lg:inset-y-auto lg:left-auto lg:translate-x-0 ${mobileSidebarOpen ? 'translate-x-0 shadow-2xl' : '-translate-x-full'}`}>
                <div className="flex flex-col gap-4">

                    {/* Logo Header */}
                    <div className="flex items-center justify-between gap-2 px-1">
                        <div className="flex items-center gap-3 min-w-0 select-none">
                            <img src="/images/logo-smk-mutuharjo.png" alt="Logo SMK Muhammadiyah 1 Sukoharjo" className="w-10 h-10 object-contain shrink-0" />
                            <div className="min-w-0">
                                <h1 className="font-extrabold text-slate-900 text-base tracking-tight leading-tight truncate">SMK Mutuharjo</h1>
                                <p className="text-[11px] font-semibold text-blue-600 uppercase tracking-wider truncate">Teacher Portal</p>
                            </div>
                        </div>
                        <button
                            type="button"
                            onClick={() => setMobileSidebarOpen(false)}
                            className="lg:hidden p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 cursor-pointer shrink-0"
                            aria-label="Tutup Menu"
                        >
                            <svg className="w-5 h-5" fill="none" stroke="currentColor" strokeWidth="2.2" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    {/* DYNAMIC SIDEBAR MENU */}
                    {currentView === 'class_detail' ? (
                        <div className="flex flex-col gap-3">
                            <button
                                type="button"
                                onClick={handleBackToDashboard}
                                className="w-full flex items-center justify-center gap-2 px-3 py-2.5 rounded-2xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold transition-all shadow-2xs hover:border-slate-300 cursor-pointer group"
                            >
                                <Icons.ArrowLeft className="w-3.5 h-3.5 text-slate-500 group-hover:-translate-x-0.5 transition-transform" />
                                <span>Kembali ke Dashboard</span>
                            </button>

                            <div className="bg-slate-50 border border-slate-100 rounded-2xl p-3.5">
                                <div className="flex items-center justify-between mb-1.5">
                                    <span className="px-2 py-0.5 text-[10px] font-extrabold bg-blue-50 text-blue-700 rounded-md border border-blue-100">
                                        {selectedClass.code}
                                    </span>
                                    <span className="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md">
                                        Aktif Genap
                                    </span>
                                </div>
                                <h3 className="font-extrabold text-xs text-slate-900 leading-tight">
                                    {selectedClass.name}
                                </h3>
                                <p className="text-[10px] text-slate-400 mt-0.5">{selectedClass.major}</p>
                            </div>

                            <div className="flex flex-col gap-1">
                                <button
                                    type="button"
                                    onClick={() => {
                                        setClassActiveMenu('pembelajaran');
                                        setPembelajaranViewMode('list');
                                        setKuisEditorState(null);
                                    }}
                                    className={`w-full flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-bold text-xs transition-all cursor-pointer ${classActiveMenu === 'pembelajaran'
                                        ? 'bg-blue-600 text-white shadow-md shadow-blue-500/20'
                                        : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50 font-semibold'
                                        }`}
                                >
                                    <Icons.BookOpen className="w-4 h-4" />
                                    <span>Pembelajaran</span>
                                </button>
                                <button
                                    type="button"
                                    onClick={() => {
                                        setClassActiveMenu('tugas');
                                        setKuisEditorState(null);
                                    }}
                                    className={`w-full flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-bold text-xs transition-all cursor-pointer ${classActiveMenu === 'tugas'
                                        ? 'bg-blue-600 text-white shadow-md shadow-blue-500/20'
                                        : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50 font-semibold'
                                        }`}
                                >
                                    <Icons.ClipboardList className="w-4 h-4" />
                                    <span>Tugas</span>
                                </button>
                                <button
                                    type="button"
                                    onClick={() => {
                                        setClassActiveMenu('nilai');
                                        setKuisEditorState(null);
                                    }}
                                    className={`w-full flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-bold text-xs transition-all cursor-pointer ${classActiveMenu === 'nilai'
                                        ? 'bg-blue-600 text-white shadow-md shadow-blue-500/20'
                                        : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50 font-semibold'
                                        }`}
                                >
                                    <Icons.Award className="w-4 h-4" />
                                    <span>Nilai</span>
                                </button>

                                {/* PENILAIAN KUIS SISWA */}
                                <button
                                    type="button"
                                    onClick={() => {
                                        setClassActiveMenu('penilaian_kuis');
                                        setKuisEditorState(null);
                                    }}
                                    className={`w-full flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-bold text-xs transition-all cursor-pointer ${classActiveMenu === 'penilaian_kuis'
                                        ? 'bg-blue-600 text-white shadow-md shadow-blue-500/20'
                                        : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50 font-semibold'
                                        }`}
                                >
                                    <svg className="w-4 h-4 shrink-0" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>Penilaian Kuis</span>
                                </button>

                                {/* PRESENSI SISWA DALAM KELAS */}
                                <button
                                    type="button"
                                    onClick={() => {
                                        setClassActiveMenu('presensi');
                                        setKuisEditorState(null);
                                    }}
                                    className={`w-full flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-bold text-xs transition-all cursor-pointer ${classActiveMenu === 'presensi'
                                        ? 'bg-blue-600 text-white shadow-md shadow-blue-500/20'
                                        : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50 font-semibold'
                                        }`}
                                >
                                    <Icons.CheckCircle2 className="w-4 h-4" />
                                    <span>Presensi Siswa</span>
                                </button>

                                {/* JADWAL MENGAJAR DALAM KELAS */}
                                <button
                                    type="button"
                                    onClick={() => {
                                        setClassActiveMenu('jadwal');
                                        setKuisEditorState(null);
                                    }}
                                    className={`w-full flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-bold text-xs transition-all cursor-pointer ${classActiveMenu === 'jadwal'
                                        ? 'bg-blue-600 text-white shadow-md shadow-blue-500/20'
                                        : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50 font-semibold'
                                        }`}
                                >
                                    <Icons.Calendar className="w-4 h-4" />
                                    <span>Jadwal Mengajar</span>
                                </button>

                                <button
                                    type="button"
                                    onClick={() => {
                                        setClassActiveMenu('bank_soal');
                                        setKuisEditorState(null);
                                    }}
                                    className={`w-full flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-bold text-xs transition-all cursor-pointer ${classActiveMenu === 'bank_soal'
                                        ? 'bg-blue-600 text-white shadow-md shadow-blue-500/20'
                                        : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50 font-semibold'
                                        }`}
                                >
                                    <Icons.Database className="w-4 h-4" />
                                    <span>Bank Soal</span>
                                </button>
                                <button
                                    type="button"
                                    onClick={() => {
                                        setClassActiveMenu('pengaturan');
                                        setKuisEditorState(null);
                                    }}
                                    className={`w-full flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-bold text-xs transition-all cursor-pointer ${classActiveMenu === 'pengaturan'
                                        ? 'bg-blue-600 text-white shadow-md shadow-blue-500/20'
                                        : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50 font-semibold'
                                        }`}
                                >
                                    <Icons.Settings className="w-4 h-4" />
                                    <span>Pengaturan Kelas</span>
                                </button>
                            </div>
                        </div>
                    ) : (
                        /* DEFAULT DASHBOARD & SCHEDULE SIDEBAR */
                        <div className="flex flex-col gap-1">
                            <a
                                href="/guru/profil"
                                className="w-full mb-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl py-2.5 px-4 flex items-center justify-center gap-2 text-xs font-semibold shadow-sm shadow-blue-500/20 transition-all cursor-pointer"
                                title="Buka Profil Saya"
                            >
                                <Icons.User className="w-4 h-4 text-white" />
                                <span>Profil Saya</span>
                            </a>

                            <span className="text-[10px] font-bold tracking-wider text-slate-400 uppercase px-3 mb-1">
                                MENU UTAMA
                            </span>

                            <button
                                type="button"
                                onClick={() => {
                                    setCurrentView('dashboard');
                                    setMobileSidebarOpen(false);
                                    window.scrollTo({ top: 0, behavior: 'smooth' });
                                }}
                                className={`w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs transition-all cursor-pointer ${currentView === 'dashboard'
                                    ? 'bg-blue-50 text-blue-600 font-bold border-l-4 border-blue-600 shadow-2xs'
                                    : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50 font-semibold'
                                    }`}
                            >
                                <div className="flex items-center gap-3">
                                    <Icons.BookOpen className={`w-4 h-4 ${currentView === 'dashboard' ? 'text-blue-600' : 'text-slate-400'}`} />
                                    <span>Kelas Saya</span>
                                </div>
                            </button>

                            {/* JADWAL MENGAJAR BUTTON (SIDEBAR UTAMA) */}
                            <button
                                type="button"
                                onClick={() => {
                                    setCurrentView('schedule');
                                    setMobileSidebarOpen(false);
                                    window.scrollTo({ top: 0, behavior: 'smooth' });
                                }}
                                className={`w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs transition-all cursor-pointer ${currentView === 'schedule'
                                    ? 'bg-blue-50 text-blue-600 font-bold border-l-4 border-blue-600 shadow-2xs'
                                    : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50 font-semibold'
                                    }`}
                            >
                                <div className="flex items-center gap-3">
                                    <Icons.Calendar className={`w-4 h-4 ${currentView === 'schedule' ? 'text-blue-600' : 'text-slate-400'}`} />
                                    <span>Jadwal Mengajar</span>
                                </div>
                            </button>

                            <button
                                type="button"
                                onClick={() => {
                                    setCurrentView('grades');
                                    setSelectedGradeCardId(null);
                                    setMobileSidebarOpen(false);
                                    window.scrollTo({ top: 0, behavior: 'smooth' });
                                }}
                                className={`w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs transition-all cursor-pointer ${currentView === 'grades'
                                    ? 'bg-blue-50 text-blue-600 font-bold border-l-4 border-blue-600 shadow-2xs'
                                    : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50 font-semibold'
                                    }`}
                            >
                                <div className="flex items-center gap-3">
                                    <Icons.Award className={`w-4 h-4 ${currentView === 'grades' ? 'text-blue-600' : 'text-slate-400'}`} />
                                    <span>Nilai</span>
                                </div>
                            </button>

                            {isHomeroomTeacher && (
                                <button
                                    type="button"
                                    onClick={() => {
                                        setCurrentView('homeroom');
                                        setMobileSidebarOpen(false);
                                        window.scrollTo({ top: 0, behavior: 'smooth' });
                                    }}
                                    className={`w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs transition-all cursor-pointer ${currentView === 'homeroom'
                                        ? 'bg-blue-50 text-blue-600 font-bold border-l-4 border-blue-600 shadow-2xs'
                                        : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50 font-semibold'
                                        }`}
                                >
                                    <div className="flex items-center gap-3 min-w-0">
                                        <Icons.Users className={`w-4 h-4 shrink-0 ${currentView === 'homeroom' ? 'text-blue-600' : 'text-slate-400'}`} />
                                        <span className="truncate">Kelas Wali</span>
                                    </div>
                                    <span className="px-2 py-0.5 rounded-md text-[10px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200 shrink-0">
                                        {homeroomClasses[0]?.name || 'Wali'}
                                    </span>
                                </button>
                            )}

                            <button
                                type="button"
                                onClick={() => {
                                    setCurrentView('settings');
                                    setMobileSidebarOpen(false);
                                    window.scrollTo({ top: 0, behavior: 'smooth' });
                                }}
                                className={`w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs transition-all cursor-pointer ${currentView === 'settings'
                                    ? 'bg-blue-50 text-blue-600 font-bold border-l-4 border-blue-600 shadow-2xs'
                                    : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50 font-semibold'
                                    }`}
                            >
                                <div className="flex items-center gap-3">
                                    <Icons.Settings className={`w-4 h-4 ${currentView === 'settings' ? 'text-blue-600' : 'text-slate-400'}`} />
                                    <span>Pengaturan</span>
                                </div>
                            </button>

                            <form method="POST" action="/logout" className="w-full">
                                <input type="hidden" name="_token" value={document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''} />
                                <button
                                    type="submit"
                                    className="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-rose-600 hover:bg-rose-50 transition-colors text-xs font-semibold cursor-pointer mt-1"
                                >
                                    <Icons.LogOut className="w-4 h-4 text-rose-500" />
                                    <span>Keluar Akun</span>
                                </button>
                            </form>
                        </div>
                    )}
                </div>

                {/* Sidebar Bottom Card (Identitas Sekolah seperti Admin) */}
                <div className="mt-5 pt-3 border-t border-slate-100">
                    <div className="bg-gradient-to-b from-sky-50/90 via-blue-50/60 to-white border border-blue-100 rounded-2xl p-4 text-center">
                        <svg className="w-20 h-14 mx-auto" viewBox="0 0 120 84" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <ellipse cx="60" cy="74" rx="46" ry="6" fill="#BBF7D0" />
                            <rect x="20" y="34" width="80" height="38" rx="4" fill="#FEF3C7" stroke="#F59E0B" strokeWidth="1.5" />
                            <path d="M16 36L60 14L104 36H16Z" fill="#2563EB" />
                            <rect x="46" y="46" width="28" height="26" rx="2" fill="#FFFFFF" stroke="#93C5FD" strokeWidth="1.5" />
                            <rect x="54" y="54" width="12" height="18" rx="1.5" fill="#3B82F6" />
                            <rect x="27" y="44" width="12" height="10" rx="1.5" fill="#BFDBFE" />
                            <rect x="81" y="44" width="12" height="10" rx="1.5" fill="#BFDBFE" />
                            <circle cx="60" cy="27" r="4" fill="#FDE047" />
                        </svg>
                        <h4 className="text-xs font-extrabold text-slate-900 mt-1.5 leading-tight">SMK Muhammadiyah 1 Sukoharjo</h4>
                        <p className="text-[10px] font-semibold text-blue-600 mt-0.5">Kampus Utama • Portal Guru</p>
                    </div>
                </div>
            </aside>

            {/* 2. MAIN CONTENT AREA */}
            <main className="flex-1 min-w-0 p-4 md:p-6 lg:p-2">

                {/* ================= VIEW 1: GLOBAL DASHBOARD ================= */}
                {currentView === 'dashboard' ? (
                    <div className="max-w-6xl mx-auto space-y-7">

                        {/* Header */}
                        <header className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                            <nav className="flex items-center gap-2 text-xs font-medium text-slate-400">
                                <span className="text-slate-500">Portal Guru</span>
                                <span className="text-slate-300">/</span>
                                <span className="font-bold text-blue-600">Daftar Kelas</span>
                            </nav>

                            <div className="flex items-center gap-3">
                                <div className="relative w-64 md:w-72">
                                    <div className="absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none">
                                        <Icons.Search className="w-4 h-4 text-slate-400" />
                                    </div>
                                    <input
                                        type="text"
                                        value={searchQuery}
                                        onChange={(e) => setSearchQuery(e.target.value)}
                                        placeholder="Cari kelas, siswa, materi..."
                                        className="w-full pl-10 pr-4 py-2 bg-white border border-slate-200 rounded-full text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition-all shadow-2xs"
                                    />
                                </div>

                                <a href="/guru/profil" className="flex items-center gap-2 pl-2 border-l border-slate-200 hover:opacity-80 transition-opacity cursor-pointer" title="Buka Profil Guru">
                                    <TeacherHeaderAvatar />
                                    <div className="hidden lg:block text-left">
                                        <p className="text-xs font-bold text-slate-800 leading-tight">{(window.__AUTH_TEACHER__?.name) || 'Bpk. Budi Santoso, S.Kom.'}</p>
                                    </div>
                                </a>
                            </div>
                        </header>

                        {/* Clean Blue-White Hero Greeting Banner + E-Learning Owl Mascot */}
                        <div className="relative bg-gradient-to-br from-white via-[#eff6ff] to-[#dbeafe] border border-blue-200/80 rounded-[2rem] p-6 md:p-8 text-slate-900 shadow-sm overflow-hidden">
                            {/* Subtle Geometric Rings */}
                            <div className="absolute -top-12 right-16 w-40 h-40 rounded-full border-[10px] border-blue-200/50 pointer-events-none"></div>
                            <div className="absolute -bottom-16 right-44 w-48 h-48 rounded-full bg-blue-200/35 pointer-events-none"></div>

                            <div className="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                                <div className="max-w-xl flex-1">
                                    <div className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-100/85 text-blue-700 text-[11px] font-bold mb-3 border border-blue-200">
                                        <Icons.Sparkles className="w-3.5 h-3.5 text-amber-500" />
                                        <span>Semester Genap TP 2024/2025</span>
                                    </div>
                                    <h2 className="text-2xl md:text-3xl font-extrabold tracking-tight text-slate-900 mb-2">
                                        Selamat Datang, {(() => {
                                            const raw = String(window.__AUTH_TEACHER__?.name || 'Budi Santoso').replace(/^(Bpk\.|Ibu\.|Ibu|Pak|Dr\.|Drs\.|Ir\.)\s*/i, '').trim();
                                            const first = raw.split(/\s+/)[0] || 'Guru';
                                            const isFemale = Boolean(window.__AUTH_TEACHER__?.isFemale);
                                            return `${isFemale ? 'Bu' : 'Pak'} ${first}`;
                                        })()}!
                                    </h2>
                                    <p className="text-slate-600 text-xs md:text-sm leading-relaxed mb-5">
                                        Kelola ruang kelas, unggah materi modul terbaru, dan pantau kemajuan belajar siswa SMK Mutuharjo secara interaktif.
                                    </p>

                                    <div className="grid grid-cols-3 gap-2.5 sm:gap-3 max-w-md">
                                        <div className="bg-white/90 border border-blue-200/70 rounded-2xl p-3 text-center flex flex-col justify-center shadow-2xs">
                                            <span className="text-xl md:text-2xl font-black text-slate-900 tabular-nums">{classList.length}</span>
                                            <span className="text-[10px] font-bold text-slate-500 uppercase tracking-wider mt-0.5">Total Kelas</span>
                                        </div>
                                        <div className="bg-white/90 border border-blue-200/70 rounded-2xl p-3 text-center flex flex-col justify-center shadow-2xs">
                                            <span className="text-xl md:text-2xl font-black text-slate-900 tabular-nums">{classList.reduce((acc, c) => acc + Number(c.students || 0), 0)}</span>
                                            <span className="text-[10px] font-bold text-slate-500 uppercase tracking-wider mt-0.5">Total Siswa</span>
                                        </div>
                                        <div className="bg-white/90 border border-blue-200/70 rounded-2xl p-3 text-center flex flex-col justify-center shadow-2xs">
                                            <span className="text-xl md:text-2xl font-black text-emerald-600 tabular-nums">95%</span>
                                            <span className="text-[10px] font-bold text-slate-500 uppercase tracking-wider mt-0.5">Presensi Rata-rata</span>
                                        </div>
                                    </div>
                                </div>

                                {/* Right Visual: E-Learning Teacher Owl Mascot + Matching Upload, Video & Chart Elements */}
                                <div className="relative z-10 flex items-center justify-center shrink-0 lg:mr-4">
                                    <div className="w-40 h-40 sm:w-48 sm:h-48 relative flex items-center justify-center">
                                        <div className="absolute inset-2 rounded-full bg-white/80 pointer-events-none shadow-inner"></div>
                                        <div className="absolute inset-4 rounded-full border border-blue-300/60 border-dashed pointer-events-none"></div>

                                        {/* Sparkle Stars */}
                                        <svg className="absolute -left-2 top-4 w-5 h-5 text-amber-400 pointer-events-none animate-pulse" viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M12 2L14.2 9.8L22 12L14.2 14.2L12 22L9.8 14.2L2 12L9.8 9.8L12 2Z" />
                                        </svg>
                                        <svg className="absolute right-0 top-3 w-3.5 h-3.5 text-blue-500/75 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M12 2L14.2 9.8L22 12L14.2 14.2L12 22L9.8 14.2L2 12L9.8 9.8L12 2Z" />
                                        </svg>

                                        {/* Floating Upload Material Badge */}
                                        <div className="absolute -right-4 top-8 z-20 w-8 h-8 rounded-xl bg-white/95 border border-blue-200 shadow-sm flex items-center justify-center rotate-12 pointer-events-none">
                                            <svg className="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" strokeWidth="2.2" viewBox="0 0 24 24">
                                                <path strokeLinecap="round" strokeLinejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5-5m0 0l5 5m-5-5v12" />
                                            </svg>
                                        </div>

                                        {/* Floating Video Module Folder Badge */}
                                        <div className="absolute -left-5 bottom-8 z-20 w-8 h-8 rounded-xl bg-white/95 border border-indigo-200 shadow-sm flex items-center justify-center -rotate-12 pointer-events-none">
                                            <svg className="w-4 h-4 text-indigo-600" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M8 5v14l11-7z" />
                                            </svg>
                                        </div>

                                        {/* Floating Progress Analytics Badge */}
                                        <div className="absolute -right-3 bottom-6 z-20 w-8 h-8 rounded-xl bg-white/95 border border-emerald-200 shadow-sm flex items-center justify-center -rotate-6 pointer-events-none">
                                            <svg className="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" strokeWidth="2.2" viewBox="0 0 24 24">
                                                <path strokeLinecap="round" strokeLinejoin="round" d="M3 3v18h18M7 16l4-4 3 3 5-6" />
                                            </svg>
                                        </div>

                                        <img
                                            src="/images/owl-kelas-saya.png"
                                            alt="Maskot Guru E-Learning SMK Mutuharjo"
                                            className="relative z-10 w-full h-full object-contain drop-shadow-[0_12px_18px_rgba(37,99,235,0.22)] select-none pointer-events-none hover:scale-105 transition-transform duration-300"
                                        />
                                    </div>
                                </div>
                            </div>
                        </div>

                        {isHomeroomTeacher && homeroomClasses.length > 0 && (
                            <div className="bg-gradient-to-r from-emerald-50 via-white to-blue-50/70 border border-emerald-200/80 rounded-3xl p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-xs">
                                <div className="flex items-start sm:items-center gap-4">
                                    <div className="w-12 h-12 rounded-2xl bg-emerald-600 text-white flex items-center justify-center shrink-0 shadow-sm">
                                        <Icons.Users className="w-6 h-6 text-white" />
                                    </div>
                                    <div>
                                        <div className="flex items-center gap-2 flex-wrap">
                                            <span className="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-extrabold uppercase tracking-wider">
                                                Wali Kelas Aktif
                                            </span>
                                            <span className="text-xs font-semibold text-slate-500">
                                                {homeroomClasses[0].academic_year}
                                            </span>
                                        </div>
                                        <h3 className="text-base sm:text-lg font-extrabold text-slate-900 mt-1">
                                            Kelas Perwalian Anda: {homeroomClasses.map((c) => c.name).join(', ')}
                                        </h3>
                                        <p className="text-xs text-slate-600 mt-0.5">
                                            {homeroomClasses[0].major} • {homeroomClasses[0].student_count} Siswa Terdaftar • Rata-rata Kehadiran {homeroomClasses[0].avg_attendance}%
                                        </p>
                                    </div>
                                </div>
                                <button
                                    type="button"
                                    onClick={() => {
                                        setCurrentView('homeroom');
                                        window.scrollTo({ top: 0, behavior: 'smooth' });
                                    }}
                                    className="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-xs transition cursor-pointer shrink-0 inline-flex items-center justify-center gap-2"
                                >
                                    <span>Buka Kelas Wali</span>
                                    <Icons.ArrowRight className="w-4 h-4 text-white" />
                                </button>
                            </div>
                        )}

                        {/* Section Header */}
                        <div className="flex items-center justify-between">
                            <div>
                                <h3 className="text-lg font-extrabold text-slate-900 tracking-tight">Daftar Kelas yang Diampu</h3>
                                <p className="text-xs text-slate-500 mt-0.5">Pilih salah satu kelas di bawah untuk membuka modul pembelajaran, tugas, dan nilai.</p>
                            </div>
                        </div>

                        {/* 2x2 Grid of Class Cards */}
                        {classListLoading ? (
                            <div className="bg-white rounded-3xl p-8 border border-slate-100 text-center text-xs text-slate-400">
                                Memuat daftar kelas yang Anda ampu...
                            </div>
                        ) : classList.length === 0 ? (
                            <div className="bg-white rounded-3xl p-8 border border-slate-200 text-center">
                                <p className="text-sm font-bold text-slate-800">Belum Ada Kelas yang Diampu</p>
                                <p className="text-xs text-slate-500 mt-1">Admin sekolah belum menugaskan jadwal pelajaran untuk akun Anda.</p>
                            </div>
                        ) : (
                        <div className="grid grid-cols-1 md:grid-cols-2 gap-5">
                            {classList.map((cls) => (
                                <div
                                    key={cls.id}
                                    className="bg-white rounded-[2rem] p-6 border border-slate-100 shadow-sm hover:shadow-md transition-all flex flex-col justify-between group"
                                >
                                    <div>
                                        <div className="flex items-center justify-between gap-3 mb-5">
                                            <div className="flex items-center gap-3.5 min-w-0">
                                                <div className="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center font-bold text-sm shadow-xs shrink-0">
                                                    <Icons.BookOpen className="w-6 h-6 text-blue-600" />
                                                </div>
                                                <div className="min-w-0">
                                                    <h4 className="text-lg font-extrabold text-slate-900 leading-snug line-clamp-1 group-hover:text-blue-600 transition-colors">
                                                        {cls.code}
                                                    </h4>
                                                    <p className="text-xs text-slate-400 mt-0.5 truncate">
                                                        Jurusan: <span className="font-semibold text-slate-600">{cls.major}</span>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>

                                        <div className="grid grid-cols-2 gap-2.5 mb-6">
                                            <div className="bg-slate-50 border border-slate-100/80 rounded-2xl p-2.5 flex items-center gap-3">
                                                <div className="w-8 h-8 rounded-xl bg-white text-slate-600 flex items-center justify-center border border-slate-100 shadow-2xs">
                                                    <Icons.Users className="w-4 h-4 text-blue-500" />
                                                </div>
                                                <div>
                                                    <p className="text-[10px] text-slate-400">Total Siswa</p>
                                                    <p className="text-xs font-bold text-slate-800">{cls.students} Siswa</p>
                                                </div>
                                            </div>

                                            <div className="bg-slate-50 border border-slate-100/80 rounded-2xl p-2.5 flex items-center gap-3">
                                                <div className="w-8 h-8 rounded-xl bg-white text-slate-600 flex items-center justify-center border border-slate-100 shadow-2xs">
                                                    <Icons.Clock className="w-4 h-4 text-emerald-500" />
                                                </div>
                                                <div>
                                                    <p className="text-[10px] text-slate-400">Jadwal Kelas</p>
                                                    <p className="text-xs font-bold text-slate-800 truncate max-w-[95px]">{cls.schedule.split(' ')[0]}</p>
                                                </div>
                                            </div>

                                            <div className="bg-slate-50 border border-slate-100/80 rounded-2xl p-2.5 flex items-center gap-3">
                                                <div className="w-8 h-8 rounded-xl bg-white text-slate-600 flex items-center justify-center border border-slate-100 shadow-2xs">
                                                    <Icons.MapPin className="w-4 h-4 text-purple-500" />
                                                </div>
                                                <div>
                                                    <p className="text-[10px] text-slate-400">Ruangan</p>
                                                    <p className="text-xs font-bold text-slate-800 truncate max-w-[95px]">{cls.room}</p>
                                                </div>
                                            </div>

                                            <div className="bg-slate-50 border border-slate-100/80 rounded-2xl p-2.5 flex items-center gap-3">
                                                <div className="w-8 h-8 rounded-xl bg-white text-slate-600 flex items-center justify-center border border-slate-100 shadow-2xs">
                                                    <Icons.FileText className="w-4 h-4 text-amber-500" />
                                                </div>
                                                <div>
                                                    <p className="text-[10px] text-slate-400">Materi Terbit</p>
                                                    <p className="text-xs font-bold text-slate-800">{cls.modulesCount} Modul</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {/* Action Button: Masuk Kelas */}
                                    <button
                                        type="button"
                                        onClick={() => handleEnterClass(cls)}
                                        className="w-full py-3 rounded-2xl border-2 border-b-[4px] border-blue-700 bg-blue-600 hover:bg-blue-700 active:border-b-2 active:translate-y-[2px] text-white text-xs font-bold transition-all flex items-center justify-center gap-2 cursor-pointer shadow-md shadow-blue-500/20"
                                    >
                                        <span>Masuk Kelas</span>
                                        <Icons.ArrowRight className="w-4 h-4 text-white" />
                                    </button>
                                </div>
                            ))}
                        </div>
                        )}

                    </div>
                ) : currentView === 'class_detail' ? (
                    /* ================= VIEW 2: CLASS DETAIL & MULTI-TAB CLASS MANAGEMENT ================= */
                    <div className="max-w-6xl mx-auto space-y-6">

                        {/* Breadcrumb Header */}
                        <header className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                            <nav className="flex items-center gap-2 text-xs font-medium text-slate-400 flex-wrap">
                                <button
                                    onClick={handleBackToDashboard}
                                    className="hover:text-slate-700 transition cursor-pointer"
                                >
                                    Portal Guru
                                </button>
                                <span className="text-slate-300">/</span>
                                <button
                                    onClick={handleBackToDashboard}
                                    className="hover:text-slate-700 transition cursor-pointer"
                                >
                                    Kelas Saya
                                </button>
                                <span className="text-slate-300">/</span>
                                <span className="text-slate-700 font-semibold">{selectedClass.code}</span>
                                <span className="text-slate-300">/</span>
                                <span className="font-bold text-blue-600 capitalize">
                                    {classActiveMenu === 'pembelajaran' ? 'Pembelajaran' : classActiveMenu === 'tugas' ? 'Tugas' : classActiveMenu === 'nilai' ? 'Nilai' : classActiveMenu === 'penilaian_kuis' ? 'Penilaian Kuis' : classActiveMenu === 'presensi' ? 'Presensi Siswa' : classActiveMenu}
                                </span>
                                {classActiveMenu === 'pembelajaran' && (
                                    <>
                                        {pembelajaranViewMode === 'detail' && (
                                            <>
                                                <span className="text-slate-300">/</span>
                                                <span className="text-slate-600 font-medium">{judulPembelajaran}</span>
                                                <span className="text-slate-300">/</span>
                                                <span className="text-blue-600 font-bold capitalize">
                                                    {kuisEditorState ? 'Edit Kuis' : pembelajaranSubTab}
                                                </span>
                                            </>
                                        )}
                                    </>
                                )}
                            </nav>

                            <div className="flex items-center gap-3">
                                <div className="relative w-64 md:w-72">
                                    <div className="absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none">
                                        <Icons.Search className="w-4 h-4 text-slate-400" />
                                    </div>
                                    <input
                                        type="text"
                                        placeholder="Cari kelas, siswa, materi..."
                                        className="w-full pl-10 pr-4 py-2 bg-white border border-slate-200 rounded-full text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition-all shadow-2xs"
                                    />
                                </div>

                                <a href="/guru/profil" title="Buka Profil Guru" className="flex items-center gap-2 pl-2 border-l border-slate-200 hover:opacity-85 transition-opacity">
                                    <TeacherHeaderAvatar />
                                    <div className="hidden lg:block text-left">
                                        <p className="text-xs font-bold text-slate-800 leading-tight">{(window.__AUTH_TEACHER__?.name) || 'Bpk. Budi Santoso, S.Kom.'}</p>
                                    </div>
                                </a>
                            </div>
                        </header>

                        {/* ================= TAB 1: PEMBELAJARAN ================= */}
                        {classActiveMenu === 'pembelajaran' && !kuisEditorState && pembelajaranViewMode === 'list' && (
                            <div className="space-y-6">
                                {/* Header List Pembelajaran */}
                                <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                    <div>
                                        <div className="flex items-center gap-3">
                                            <h1 className="text-2xl font-black text-slate-900 tracking-tight">Daftar Pembelajaran</h1>
                                            <span className="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-blue-100 text-blue-800 border border-blue-200">
                                                {daftarPembelajaran.length} Pembelajaran
                                            </span>
                                        </div>
                                        <p className="text-xs text-slate-500 mt-1">
                                            Kelola materi, kurikulum, dan paket pembelajaran untuk kelas <span className="font-semibold text-slate-700">{selectedClass.code}</span>
                                        </p>
                                    </div>

                                    <div className="flex flex-wrap items-center gap-2">
                                        {/* Tombol Panduan Struktur Dokumen */}
                                        <button
                                            type="button"
                                            onClick={() => setShowStructureGuideModal(true)}
                                            className="px-3.5 py-2.5 bg-white border border-slate-200 hover:border-slate-300 hover:bg-slate-50 text-slate-700 rounded-xl text-xs font-bold transition shadow-2xs flex items-center gap-1.5 cursor-pointer"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" className="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            <span>Tata Cara Struktur File</span>
                                        </button>

                                        {/* Tombol Impor File (PDF / Excel / Word) */}
                                        <button
                                            type="button"
                                            onClick={openImportModal}
                                            className="px-3.5 py-2.5 bg-emerald-50 border border-emerald-200 hover:bg-emerald-100/80 text-emerald-800 rounded-xl text-xs font-bold transition shadow-2xs flex items-center gap-1.5 cursor-pointer"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" className="w-4 h-4 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                            </svg>
                                            <span>Impor File (PDF/Excel/Word)</span>
                                        </button>

                                        {/* Tombol Ekspor File */}
                                        <button
                                            type="button"
                                            onClick={() => setShowExportModal(true)}
                                            className="px-3.5 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-xs font-bold transition shadow-2xs flex items-center gap-1.5 cursor-pointer"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" className="w-4 h-4 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                            </svg>
                                            <span>Ekspor</span>
                                        </button>

                                        <button
                                            type="button"
                                            onClick={handleTambahPembelajaran}
                                            className="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold transition shadow-sm shadow-blue-500/20 flex items-center gap-2 cursor-pointer"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" className="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2.5" d="M12 4v16m8-8H4" />
                                            </svg>
                                            Tambah Pembelajaran
                                        </button>
                                    </div>
                                </div>

                                {/* Bar Tab Aktif vs Tempat Sampah & Pengaturan Retensi */}
                                <div className="flex flex-col md:flex-row md:items-center justify-between gap-3 bg-white p-2.5 rounded-2xl border border-slate-200/80 shadow-2xs">
                                    <div className="flex items-center gap-1.5 bg-slate-100/80 p-1 rounded-xl w-fit">
                                        <button
                                            type="button"
                                            onClick={() => setPembelajaranTrashTab('active')}
                                            className={`px-3.5 py-2 rounded-lg text-xs font-bold transition flex items-center gap-2 cursor-pointer ${pembelajaranTrashTab === 'active'
                                                ? 'bg-white text-blue-600 shadow-2xs'
                                                : 'text-slate-600 hover:text-slate-900'
                                                }`}
                                        >
                                            <span>Pembelajaran Aktif</span>
                                            <span className={`px-2 py-0.5 rounded-full text-[10px] font-extrabold ${pembelajaranTrashTab === 'active' ? 'bg-blue-100 text-blue-700' : 'bg-slate-200 text-slate-600'
                                                }`}>
                                                {daftarPembelajaran.length}
                                            </span>
                                        </button>
                                        <button
                                            type="button"
                                            onClick={() => setPembelajaranTrashTab('trash')}
                                            className={`px-3.5 py-2 rounded-lg text-xs font-bold transition flex items-center gap-2 cursor-pointer ${pembelajaranTrashTab === 'trash'
                                                ? 'bg-white text-rose-600 shadow-2xs'
                                                : 'text-slate-600 hover:text-slate-900'
                                                }`}
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" className="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth="2">
                                                <path strokeLinecap="round" strokeLinejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                            <span>Tempat Sampah</span>
                                            <span className={`px-2 py-0.5 rounded-full text-[10px] font-extrabold ${trashedPembelajaran.length > 0
                                                ? 'bg-rose-100 text-rose-700'
                                                : 'bg-slate-200 text-slate-600'
                                                }`}>
                                                {trashedPembelajaran.length}
                                            </span>
                                        </button>
                                    </div>

                                    {pembelajaranTrashTab === 'trash' && (
                                        <div className="flex flex-wrap items-center gap-2.5 px-1">
                                            <div className="flex items-center gap-2 text-xs">
                                                <span className="text-slate-500 font-semibold">Hapus otomatis setelah:</span>
                                                <select
                                                    value={trashRetentionDays}
                                                    onChange={(e) => handleChangeTrashRetention(e.target.value)}
                                                    className="px-3 py-1.5 rounded-xl border border-slate-200 bg-slate-50 text-xs font-bold text-slate-800 focus:outline-none focus:border-blue-500 cursor-pointer"
                                                >
                                                    <option value={3}>3 Hari</option>
                                                    <option value={7}>7 Hari (Default)</option>
                                                    <option value={14}>14 Hari</option>
                                                    <option value={30}>30 Hari</option>
                                                </select>
                                            </div>
                                            {trashedPembelajaran.length > 0 && (
                                                <button
                                                    type="button"
                                                    onClick={() => setConfirmEmptyTrashOpen(true)}
                                                    className="px-3.5 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white border border-rose-200 text-xs font-bold transition cursor-pointer"
                                                >
                                                    Kosongkan Sampah
                                                </button>
                                            )}
                                        </div>
                                    )}
                                </div>

                                {/* Grid Cards Pembelajaran Aktif vs Tempat Sampah */}
                                {pembelajaranTrashTab === 'active' ? (
                                    <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                                        {daftarPembelajaran.map((item) => (
                                            <div
                                                key={item.id}
                                                className="bg-white rounded-2xl border border-slate-200/90 shadow-xs hover:shadow-md transition-all duration-200 p-5 flex flex-col justify-between group"
                                            >
                                                <div>
                                                    <div className="flex items-center justify-between gap-2 mb-3">
                                                        <span className={`px-2.5 py-0.5 rounded-full text-[10px] font-bold border ${item.status === 'Terbit'
                                                            ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
                                                            : 'bg-amber-50 text-amber-700 border-amber-200'
                                                            }`}>
                                                            {item.status}
                                                        </span>
                                                        <span className="text-[11px] text-slate-400 font-medium">
                                                            Diperbarui {item.updatedAt}
                                                        </span>
                                                    </div>

                                                    <h3 className="font-bold text-base text-slate-900 group-hover:text-blue-600 transition-colors line-clamp-1 mb-1.5">
                                                        {item.judul}
                                                    </h3>
                                                    <p className="text-xs text-slate-500 line-clamp-2 leading-relaxed mb-4">
                                                        {item.deskripsi || 'Belum ada deskripsi singkat untuk pembelajaran ini.'}
                                                    </p>

                                                    <div className="flex flex-wrap items-center gap-2 text-[11px] text-slate-600 mb-4 pt-3 border-t border-slate-100">
                                                        <span className="inline-flex items-center gap-1 bg-slate-50 px-2 py-1 rounded-lg border border-slate-100 font-medium">
                                                            <svg xmlns="http://www.w3.org/2000/svg" className="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                                            </svg>
                                                            {item.modulCount} Modul
                                                        </span>
                                                        <span className="inline-flex items-center gap-1 bg-slate-50 px-2 py-1 rounded-lg border border-slate-100 font-medium">
                                                            <svg xmlns="http://www.w3.org/2000/svg" className="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                            </svg>
                                                            {item.itemCount} Materi & Kuis
                                                        </span>
                                                    </div>
                                                </div>

                                                <div className="pt-2 flex items-center justify-between gap-2 border-t border-slate-100">
                                                    <span className="text-[11px] font-semibold text-slate-500 truncate">
                                                        Target: <strong className="text-slate-700">{item.kelasTarget}</strong>
                                                    </span>
                                                    <div className="flex items-center gap-1.5 shrink-0">
                                                        <button
                                                            type="button"
                                                            onClick={() => setConfirmTrashCourse(item)}
                                                            title="Pindahkan ke Sampah"
                                                            aria-label="Pindahkan ke Sampah"
                                                            className="text-slate-400 hover:text-rose-600 hover:bg-rose-50 p-2 rounded-xl transition cursor-pointer"
                                                        >
                                                            <svg xmlns="http://www.w3.org/2000/svg" className="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth="2">
                                                                <path strokeLinecap="round" strokeLinejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                            </svg>
                                                        </button>
                                                        <button
                                                            type="button"
                                                            onClick={() => handleOpenPembelajaran(item)}
                                                            className="px-3 py-1.5 bg-blue-50 hover:bg-blue-600 text-blue-700 hover:text-white rounded-lg text-xs font-bold transition flex items-center gap-1.5 cursor-pointer"
                                                        >
                                                            <span>Kelola Modul</span>
                                                            <svg xmlns="http://www.w3.org/2000/svg" className="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M9 5l7 7-7 7" />
                                                            </svg>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        ))}
                                    </div>
                                ) : trashedPembelajaran.length === 0 ? (
                                    <div className="bg-white rounded-2xl border border-dashed border-slate-200 p-12 text-center space-y-2">
                                        <div className="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto">
                                            <svg xmlns="http://www.w3.org/2000/svg" className="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth="2">
                                                <path strokeLinecap="round" strokeLinejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </div>
                                        <p className="text-sm font-bold text-slate-700">Tempat Sampah Kosong</p>
                                        <p className="text-xs text-slate-500">Pembelajaran yang dihapus sementara akan disimpan di sini selama {trashRetentionDays} hari sebelum dihapus permanen.</p>
                                    </div>
                                ) : (
                                    <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                                        {trashedPembelajaran.map((item) => {
                                            const daysLeft = getTrashRemainingDays(item.deletedAtMs);
                                            return (
                                                <div
                                                    key={item.id}
                                                    className="bg-white rounded-2xl border border-rose-200/80 shadow-xs p-5 flex flex-col justify-between space-y-4"
                                                >
                                                    <div>
                                                        <div className="flex items-center justify-between gap-2 mb-3 flex-wrap">
                                                            <span className="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                                                {daysLeft > 0 ? `Akan dihapus permanen dalam ${daysLeft} hari lagi` : 'Segera dihapus permanen'}
                                                            </span>
                                                        </div>
                                                        <h3 className="font-bold text-base text-slate-900 line-clamp-1 mb-1">
                                                            {item.judul}
                                                        </h3>
                                                        <p className="text-xs text-slate-500 line-clamp-2 leading-relaxed mb-3">
                                                            {item.deskripsi || 'Belum ada deskripsi singkat.'}
                                                        </p>
                                                        <p className="text-[11px] font-medium text-slate-400">
                                                            Dihapus pada {item.deletedAtLabel || 'Baru saja'}
                                                        </p>
                                                    </div>

                                                    <div className="pt-3 border-t border-slate-100 grid grid-cols-2 gap-2">
                                                        <button
                                                            type="button"
                                                            onClick={() => handleRestoreCourseFromTrash(item)}
                                                            className="px-3 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white text-xs font-bold transition cursor-pointer text-center"
                                                        >
                                                            Pulihkan
                                                        </button>
                                                        <button
                                                            type="button"
                                                            onClick={() => setConfirmPermanentDeleteCourse(item)}
                                                            className="px-3 py-2 rounded-xl bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white text-xs font-bold transition cursor-pointer text-center"
                                                        >
                                                            Hapus Permanen
                                                        </button>
                                                    </div>
                                                </div>
                                            );
                                        })}
                                    </div>
                                )}
                            </div>
                        )}

                        {/* ================= TAB 1: PEMBELAJARAN DETAIL (RINGKASAN, KURIKULUM, PENGATURAN) ================= */}
                        {classActiveMenu === 'pembelajaran' && !kuisEditorState && pembelajaranViewMode === 'detail' && (
                            <div className="space-y-6">
                                {/* Tombol Kembali ke Daftar Pembelajaran */}
                                <div>
                                    <button
                                        type="button"
                                        onClick={() => setPembelajaranViewMode('list')}
                                        className="inline-flex items-center gap-2 text-xs font-bold text-slate-500 hover:text-blue-600 bg-white border border-slate-200 hover:border-blue-200 px-3 py-1.5 rounded-lg shadow-2xs transition cursor-pointer"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg" className="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                        </svg>
                                        <span>Kembali ke Daftar Pembelajaran</span>
                                    </button>
                                </div>

                                {/* Header: Title with status pill & action buttons */}
                                <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                    <div>
                                        <div className="flex items-center gap-3">
                                            <h1 className="text-2xl font-black text-slate-900 tracking-tight">{judulPembelajaran}</h1>
                                            <span className={`px-2.5 py-0.5 rounded-full text-[11px] font-bold border ${statusPembelajaran === 'Terbit'
                                                ? 'bg-emerald-100 text-emerald-800 border-emerald-200'
                                                : 'bg-amber-100 text-amber-800 border-amber-200'
                                                }`}>
                                                {statusPembelajaran}
                                            </span>
                                        </div>
                                        <p className="text-xs text-slate-500 mt-1">
                                            Pembelajaran • tayang di <span className="font-semibold text-slate-700">{selectedClass.code}</span>
                                        </p>
                                    </div>

                                    <div className="flex items-center gap-2.5">
                                        <button
                                            type="button"
                                            onClick={() => {
                                                const totalItems = currentModulesList.reduce((acc, m) => acc + (m.lessons ? m.lessons.length : 0), 0);
                                                setDaftarPembelajaran(prev => prev.map(p => p.id === selectedPembelajaranId ? {
                                                    ...p,
                                                    judul: judulPembelajaran,
                                                    deskripsi: deskripsiSingkat,
                                                    status: statusPembelajaran,
                                                    modulCount: currentModulesList.length,
                                                    itemCount: totalItems,
                                                    modules: currentModulesList,
                                                    updatedAt: 'Baru saja'
                                                } : p));
                                                showToast('Perubahan kurikulum berhasil disimpan!');
                                            }}
                                            className="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold transition shadow-sm shadow-blue-500/20 cursor-pointer flex items-center gap-1.5"
                                        >
                                            <Icons.Check className="w-3.5 h-3.5 text-white" />
                                            <span>Simpan / Perbarui</span>
                                        </button>
                                    </div>
                                </div>

                                {/* Sub-tabs: Ringkasan, Kurikulum, Pengaturan */}
                                <div className="flex items-center gap-8 border-b border-slate-200 text-sm font-bold">
                                    <button
                                        type="button"
                                        onClick={() => setPembelajaranSubTab('ringkasan')}
                                        className={`pb-3 transition-colors cursor-pointer ${pembelajaranSubTab === 'ringkasan'
                                            ? 'text-blue-600 border-b-2 border-blue-600'
                                            : 'text-slate-500 hover:text-slate-800'
                                            }`}
                                    >
                                        Ringkasan
                                    </button>
                                    <button
                                        type="button"
                                        onClick={() => setPembelajaranSubTab('kurikulum')}
                                        className={`pb-3 transition-colors cursor-pointer ${pembelajaranSubTab === 'kurikulum'
                                            ? 'text-blue-600 border-b-2 border-blue-600'
                                            : 'text-slate-500 hover:text-slate-800'
                                            }`}
                                    >
                                        Kurikulum
                                    </button>
                                    <button
                                        type="button"
                                        onClick={() => setPembelajaranSubTab('pengaturan')}
                                        className={`pb-3 transition-colors cursor-pointer ${pembelajaranSubTab === 'pengaturan'
                                            ? 'text-blue-600 border-b-2 border-blue-600'
                                            : 'text-slate-500 hover:text-slate-800'
                                            }`}
                                    >
                                        Pengaturan
                                    </button>
                                </div>

                                {/* SUB-VIEW 1: RINGKASAN */}
                                {pembelajaranSubTab === 'ringkasan' && (
                                    <div className="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:items-start">
                                        <div className="lg:col-span-2 bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-4">
                                            <div>
                                                <label className="block text-xs font-bold text-slate-700 mb-1">Judul pembelajaran</label>
                                                <input
                                                    type="text"
                                                    value={judulPembelajaran}
                                                    onChange={(e) => setJudulPembelajaran(e.target.value)}
                                                    className="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                                                />
                                            </div>

                                            <div>
                                                <label className="block text-xs font-bold text-slate-700 mb-1">Deskripsi singkat</label>
                                                <textarea
                                                    rows={4}
                                                    value={deskripsiSingkat}
                                                    onChange={(e) => setDeskripsiSingkat(e.target.value)}
                                                    className="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                                                />
                                                <p className="text-[11px] text-slate-400 mt-1">Cukup judul dan deskripsi singkat. Isi materi dan kuis dibuat di tab Kurikulum.</p>
                                            </div>
                                        </div>

                                        {/* Sidebar Penerbitan */}
                                        <div data-lenis-prevent="true" className="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-4 max-h-[calc(100vh-14rem)] overflow-y-auto overscroll-contain teacher-modal-scroll">
                                            <h3 className="font-bold text-sm text-slate-900">Penerbitan</h3>
                                            <p className="text-xs text-slate-500">Pilih kelas yang menerima pembelajaran ini. Tidak perlu dibuat ulang.</p>

                                            <div>
                                                <label className="block text-xs font-bold text-slate-700 mb-1">Status</label>
                                                <select
                                                    value={statusPembelajaran}
                                                    onChange={(e) => setStatusPembelajaran(e.target.value)}
                                                    className="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-800 bg-white focus:outline-none focus:border-blue-500"
                                                >
                                                    <option value="Terbit">Terbit</option>
                                                    <option value="Draf">Draf</option>
                                                </select>
                                            </div>

                                            {statusPembelajaran === 'Terbit' && (
                                                <div className="pt-2 space-y-3 border-t border-slate-100">
                                                    <div className="flex items-center justify-between gap-2">
                                                        <label className="block text-xs font-bold text-slate-700">Jadwal Penerbitan Pembelajaran</label>
                                                        <span className="px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 text-[10px] font-bold border border-blue-200/80">Sesuai Jadwal Guru</span>
                                                    </div>

                                                    {selectedPublishClassObjects.length === 0 ? (
                                                        <div className="p-3 rounded-xl bg-amber-50 border border-amber-200 text-[11px] font-medium text-amber-800">
                                                            Pilih minimal satu kelas di bawah untuk menampilkan tanggal mengajar Anda.
                                                        </div>
                                                    ) : (
                                                        selectedPublishClassObjects.map((clsObj) => {
                                                            const dateOpts = getScheduleDateOptionsForClass(clsObj.code);
                                                            const activeSlot = getSelectedScheduleSlotForClass(clsObj.code);
                                                            const currentKey = String(daftarPembelajaran.find((p) => p.id === selectedPembelajaranId)?.slug || selectedPembelajaranId || '');
                                                            const calYear = scheduleCalendarMonth.year;
                                                            const calMonth = scheduleCalendarMonth.month;
                                                            const firstDayOfMonth = new Date(calYear, calMonth, 1);
                                                            const startOffset = (firstDayOfMonth.getDay() + 6) % 7; // Mon=0..Sun=6
                                                            const daysInMonth = new Date(calYear, calMonth + 1, 0).getDate();
                                                            const monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                                                            const optByDate = {};
                                                            dateOpts.forEach((o) => {
                                                                if (!optByDate[o.date]) optByDate[o.date] = o;
                                                            });

                                                            return (
                                                                <div key={clsObj.code} className="p-3 rounded-xl border border-blue-200/80 bg-blue-50/40 space-y-2.5">
                                                                    <div className="flex items-center justify-between">
                                                                        <span className="text-[11px] font-extrabold text-slate-900">Kelas {clsObj.code}</span>
                                                                        {activeSlot && activeSlot.is_used && !(activeSlot.used_by_keys || []).includes(currentKey) && (
                                                                            <span className="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-bold">Sudah ada materi</span>
                                                                        )}
                                                                    </div>

                                                                    {dateOpts.length === 0 ? (
                                                                        <p className="text-[11px] text-amber-700 font-medium">
                                                                            Belum ada slot jadwal mengajar terdaftar untuk kelas {clsObj.code}. Menggunakan jadwal terdekat kelas.
                                                                        </p>
                                                                    ) : (
                                                                        <>
                                                                            {/* Pilihan Cepat Daftar Tanggal Mengajar */}
                                                                            <select
                                                                                value={activeSlot ? activeSlot.date : ''}
                                                                                onChange={(e) => setPublishScheduleDateByClass((prev) => ({ ...prev, [clsObj.code]: e.target.value }))}
                                                                                className="w-full px-2.5 py-2 rounded-lg border border-blue-200 text-xs font-semibold text-slate-800 bg-white focus:outline-none focus:border-blue-500"
                                                                            >
                                                                                {dateOpts.map((opt) => {
                                                                                    const otherUsed = opt.is_used && !(opt.used_by_keys || []).includes(currentKey);
                                                                                    return (
                                                                                        <option key={`${opt.date}-${opt.start_time}`} value={opt.date}>
                                                                                            {opt.display_label}{otherUsed ? ' • Sudah ada materi' : ''}
                                                                                        </option>
                                                                                    );
                                                                                })}
                                                                            </select>

                                                                            {/* Kalender Mini dengan Tanggal Terkunci */}
                                                                            <div className="bg-white rounded-xl border border-slate-200/90 p-2.5">
                                                                                <div className="flex items-center justify-between mb-2">
                                                                                    <button
                                                                                        type="button"
                                                                                        onClick={() => setScheduleCalendarMonth((m) => m.month === 0 ? { year: m.year - 1, month: 11 } : { year: m.year, month: m.month - 1 })}
                                                                                        className="px-2 py-0.5 rounded-md text-xs font-bold text-slate-600 hover:bg-slate-100 cursor-pointer"
                                                                                    >
                                                                                        &lsaquo;
                                                                                    </button>
                                                                                    <span className="text-[11px] font-extrabold text-slate-800">
                                                                                        {monthNames[calMonth]} {calYear}
                                                                                    </span>
                                                                                    <button
                                                                                        type="button"
                                                                                        onClick={() => setScheduleCalendarMonth((m) => m.month === 11 ? { year: m.year + 1, month: 0 } : { year: m.year, month: m.month + 1 })}
                                                                                        className="px-2 py-0.5 rounded-md text-xs font-bold text-slate-600 hover:bg-slate-100 cursor-pointer"
                                                                                    >
                                                                                        &rsaquo;
                                                                                    </button>
                                                                                </div>
                                                                                <div className="grid grid-cols-7 gap-1 text-center text-[10px] font-bold text-slate-400 mb-1">
                                                                                    <span>Sn</span><span>Sl</span><span>Rb</span><span>Km</span><span>Jm</span><span>Sb</span><span>Mg</span>
                                                                                </div>
                                                                                <div className="grid grid-cols-7 gap-1">
                                                                                    {Array.from({ length: startOffset }).map((_, i) => (
                                                                                        <div key={`pad-${i}`} className="h-7" />
                                                                                    ))}
                                                                                    {Array.from({ length: daysInMonth }).map((_, i) => {
                                                                                        const dayNum = i + 1;
                                                                                        const dateStr = `${calYear}-${String(calMonth + 1).padStart(2, '0')}-${String(dayNum).padStart(2, '0')}`;
                                                                                        const slot = optByDate[dateStr];
                                                                                        const isSelected = activeSlot && activeSlot.date === dateStr;
                                                                                        const isOtherUsed = slot && slot.is_used && !(slot.used_by_keys || []).includes(currentKey);
                                                                                        return (
                                                                                            <button
                                                                                                key={dateStr}
                                                                                                type="button"
                                                                                                disabled={!slot}
                                                                                                onClick={() => slot && setPublishScheduleDateByClass((prev) => ({ ...prev, [clsObj.code]: dateStr }))}
                                                                                                title={slot ? slot.display_label : 'Bukan hari mengajar Anda'}
                                                                                                className={`h-7 rounded-lg text-[11px] font-bold relative flex items-center justify-center transition ${
                                                                                                    isSelected
                                                                                                        ? 'bg-blue-600 text-white shadow-xs cursor-pointer'
                                                                                                        : slot
                                                                                                            ? 'bg-blue-50 text-blue-700 hover:bg-blue-100 border border-blue-200 cursor-pointer'
                                                                                                            : 'text-slate-300 bg-slate-50/60 cursor-not-allowed'
                                                                                                }`}
                                                                                            >
                                                                                                {dayNum}
                                                                                                {isOtherUsed && !isSelected && (
                                                                                                    <span className="absolute bottom-0.5 right-0.5 w-1.5 h-1.5 rounded-full bg-amber-500" />
                                                                                                )}
                                                                                            </button>
                                                                                        );
                                                                                    })}
                                                                                </div>
                                                                            </div>

                                                                            {/* Info Terkunci Read-Only */}
                                                                            {activeSlot && (
                                                                                <div className="p-2.5 rounded-lg bg-white border border-blue-200 text-[11px] text-slate-700 leading-relaxed">
                                                                                    Materi akan otomatis diterbitkan pada <span className="font-bold text-blue-700">{activeSlot.day_name}, {activeSlot.date_label}</span> pukul <span className="font-bold text-blue-700">{activeSlot.start_time} WIB</span>.
                                                                                </div>
                                                                            )}
                                                                        </>
                                                                    )}
                                                                </div>
                                                            );
                                                        })
                                                    )}
                                                </div>
                                            )}

                                            <div className="space-y-2 pt-2 border-t border-slate-100">
                                                {publishClassOptions.map((cls) => {
                                                    const isChecked = selectedPublishClasses.includes(cls.code);
                                                    return (
                                                        <label
                                                            key={cls.code}
                                                            className={`flex items-center gap-2.5 p-2.5 rounded-xl border cursor-pointer transition ${isChecked
                                                                ? 'border-blue-200 bg-blue-50/50'
                                                                : 'border-slate-200 hover:bg-slate-50'
                                                                }`}
                                                        >
                                                            <input
                                                                type="checkbox"
                                                                checked={isChecked}
                                                                onChange={() => togglePublishClass(cls.code)}
                                                                className="rounded text-blue-600 focus:ring-blue-500 cursor-pointer"
                                                            />
                                                            <div className="text-xs">
                                                                <p className="font-bold text-slate-900">{cls.code}</p>
                                                                <p className="text-[10px] text-slate-500">{cls.students} siswa</p>
                                                            </div>
                                                        </label>
                                                    );
                                                })}
                                            </div>

                                            {statusPembelajaran === 'Terbit' && selectedPublishClassObjects.length > 0 && (
                                                <div className="p-2.5 rounded-xl bg-slate-50 border border-slate-200/80 space-y-1">
                                                    <p className="text-[10px] font-bold uppercase tracking-wider text-slate-400">Ringkasan Jadwal Rilis</p>
                                                    {selectedPublishClassObjects.map((c) => {
                                                        const slot = getSelectedScheduleSlotForClass(c.code);
                                                        const relText = slot
                                                            ? slot.short_label
                                                            : getNextScheduleForClass(c.code).fullLabel;
                                                        return (
                                                            <div key={c.code} className="flex items-center justify-between gap-2 text-[11px]">
                                                                <span className="font-bold text-slate-700">{c.code}</span>
                                                                <span className="text-blue-700 font-semibold text-right truncate">{relText}</span>
                                                            </div>
                                                        );
                                                    })}
                                                </div>
                                            )}

                                            <div className={`p-3 rounded-xl text-xs font-semibold text-center ${statusPembelajaran === 'Draf'
                                                ? 'bg-amber-50 text-amber-700'
                                                : selectedPublishCount === 0
                                                    ? 'bg-slate-100 text-slate-600'
                                                    : 'bg-blue-50 text-blue-700'
                                                }`}>
                                                {statusPembelajaran === 'Draf'
                                                    ? `Status Draf • ${selectedPublishCount} kelas terpilih (belum tayang)`
                                                    : selectedPublishCount === 0
                                                        ? 'Pilih minimal 1 kelas untuk menayangkan'
                                                        : `Tayang untuk ${selectedPublishTotalStudents} siswa di ${selectedPublishCount} kelas`}
                                            </div>

                                            <button
                                                type="button"
                                                disabled={isSavingPenerbitan}
                                                onClick={handleSavePenerbitan}
                                                className="w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl transition shadow-xs cursor-pointer disabled:opacity-60"
                                            >
                                                {isSavingPenerbitan ? 'Menyimpan Penerbitan...' : 'Simpan Penerbitan'}
                                            </button>
                                        </div>
                                    </div>
                                )}

                                {/* SUB-VIEW 2: KURIKULUM (MODULE BUILDER) */}
                                {pembelajaranSubTab === 'kurikulum' && (
                                    <div className="space-y-6">
                                        {/* Top Action bar */}
                                        <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white p-4 rounded-2xl border border-slate-200/80 shadow-2xs">
                                            <div>
                                                <h3 className="text-sm font-extrabold text-slate-800">Struktur Kurikulum & Pembelajaran</h3>
                                                <p className="text-xs text-slate-500 font-medium mt-0.5">
                                                    Susun modul, materi bacaan, dan kuis interaktif untuk siswa di kelas ini.
                                                </p>
                                            </div>
                                            <button
                                                type="button"
                                                onClick={() => {
                                                    setNewModuleTitle('');
                                                    setShowAddModuleModal(true);
                                                }}
                                                className="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition shadow-xs cursor-pointer shrink-0"
                                            >
                                                <Icons.Plus className="w-4 h-4 text-white" />
                                                <span>Tambah Modul</span>
                                            </button>
                                        </div>

                                        {/* MODULE BUILDER LIST */}
                                        {(currentModulesList && currentModulesList.length > 0) ? (
                                            currentModulesList.map((mod, mIdx) => {
                                                if (!mod) return null;
                                                const isExpanded = Array.isArray(expandedModuleIds) && mod.id && expandedModuleIds.includes(mod.id);
                                                const isEditing = editingModuleId === mod.id;
                                                const lessons = Array.isArray(mod.lessons) ? mod.lessons : [];

                                                return (
                                                    <div
                                                        key={mod.id || mIdx}
                                                        className="bg-white rounded-2xl border-2 border-blue-200 shadow-sm overflow-hidden mb-5 transition-all"
                                                    >
                                                        {/* Module Header */}
                                                        <div
                                                            onClick={() => toggleModuleExpand(mod.id)}
                                                            className="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-gradient-to-r from-blue-50/40 via-white to-white cursor-pointer select-none"
                                                        >
                                                            <div className="flex items-center gap-3 flex-1">
                                                                <span className="w-8 h-8 rounded-xl bg-blue-100 text-blue-700 font-bold text-xs flex items-center justify-center shrink-0">
                                                                    {mIdx + 1}
                                                                </span>

                                                                {isEditing ? (
                                                                    <div
                                                                        onClick={(e) => e.stopPropagation()}
                                                                        className="flex items-center gap-2 flex-1 max-w-md"
                                                                    >
                                                                        <input
                                                                            type="text"
                                                                            value={editingModuleTitle}
                                                                            onChange={(e) => setEditingModuleTitle(e.target.value)}
                                                                            className="w-full px-3 py-1.5 text-sm font-bold border border-blue-400 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500/20 bg-white"
                                                                            placeholder="Nama modul..."
                                                                            autoFocus
                                                                        />
                                                                        <button
                                                                            type="button"
                                                                            onClick={(e) => handleSaveEditModule(mod.id, e)}
                                                                            className="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-bold transition shrink-0 cursor-pointer"
                                                                        >
                                                                            Simpan
                                                                        </button>
                                                                        <button
                                                                            type="button"
                                                                            onClick={(e) => handleCancelEditModule(e)}
                                                                            className="px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-lg text-xs font-bold transition shrink-0 cursor-pointer"
                                                                        >
                                                                            Batal
                                                                        </button>
                                                                    </div>
                                                                ) : (
                                                                    <div className="flex items-center gap-2.5 flex-wrap">
                                                                        <h3 className="text-base font-extrabold text-slate-900">{mod.title}</h3>
                                                                        <span className="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-100/70 text-blue-700">
                                                                            {lessons.length} Item
                                                                        </span>
                                                                    </div>
                                                                )}
                                                            </div>

                                                            {/* Action buttons on header */}
                                                            <div className="flex items-center gap-2 shrink-0" onClick={(e) => e.stopPropagation()}>
                                                                {!isEditing && (
                                                                    <button
                                                                        type="button"
                                                                        onClick={(e) => handleStartEditModule(mod, e)}
                                                                        className="px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-100 text-xs font-bold text-slate-700 transition cursor-pointer"
                                                                    >
                                                                        Ubah Nama
                                                                    </button>
                                                                )}
                                                                <button
                                                                    type="button"
                                                                    onClick={(e) => handleDeleteModule(mod, e)}
                                                                    className="px-3 py-1.5 rounded-lg border border-rose-200 text-rose-600 hover:bg-rose-50 text-xs font-bold transition cursor-pointer"
                                                                >
                                                                    Hapus Modul
                                                                </button>
                                                                <button
                                                                    type="button"
                                                                    onClick={() => toggleModuleExpand(mod.id)}
                                                                    className="px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-100 text-xs font-bold text-slate-700 transition flex items-center gap-1.5 cursor-pointer"
                                                                >
                                                                    <span>{isExpanded ? 'Tutup Modul' : 'Buka Modul'}</span>
                                                                    {isExpanded ? (
                                                                        <Icons.ChevronUp className="w-3.5 h-3.5 text-slate-500" />
                                                                    ) : (
                                                                        <Icons.ChevronDown className="w-3.5 h-3.5 text-slate-500" />
                                                                    )}
                                                                </button>
                                                            </div>
                                                        </div>

                                                        {/* Module Body (Visible only when expanded) */}
                                                        {isExpanded && (
                                                            <div className="border-t border-slate-100">
                                                                {/* Description box */}
                                                                {mod.description && (
                                                                    <div className="px-5 pt-4">
                                                                        <p className="p-3 rounded-xl bg-slate-50 border border-slate-200/80 text-xs text-slate-600 italic">
                                                                            {mod.description}
                                                                        </p>
                                                                    </div>
                                                                )}

                                                                {/* List of Lessons / Quizzes */}
                                                                <div className="divide-y divide-slate-100 p-5 pt-3">
                                                                    {lessons.length > 0 ? (
                                                                        lessons.map((les, lIdx) => (
                                                                            <div
                                                                                key={les.id || lIdx}
                                                                                className={`py-3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 group hover:bg-slate-50/70 -mx-3 px-3 rounded-xl transition ${les.isHidden ? 'opacity-60 bg-slate-50/40' : ''
                                                                                    }`}
                                                                            >
                                                                                <div className="flex items-center gap-3">
                                                                                    <span className="text-xs font-mono font-bold text-slate-400 w-5">{lIdx + 1}.</span>
                                                                                    <span className={`px-2.5 py-0.5 rounded-md text-[11px] font-bold ${les.type === 'kuis'
                                                                                        ? 'bg-purple-50 text-purple-700 border border-purple-200'
                                                                                        : 'bg-blue-50 text-blue-700 border border-blue-200'
                                                                                        }`}>
                                                                                        {les.type === 'kuis' ? 'Kuis' : 'Materi'}
                                                                                    </span>
                                                                                    <span className="text-xs font-bold text-slate-800">{les.title}</span>
                                                                                    {les.duration && (
                                                                                        <span className="text-[10px] text-slate-400 font-medium">• {les.duration}</span>
                                                                                    )}
                                                                                    {les.type === 'kuis' && (() => {
                                                                                        const dbQ = window.__DB_QUIZZES__?.[les.id];
                                                                                        const qCnt = dbQ?.questions?.length ?? (Array.isArray(les.questions) ? les.questions.length : 0);
                                                                                        return (
                                                                                            <span className="px-2 py-0.5 rounded-md bg-purple-50 text-purple-700 border border-purple-200/80 text-[10px] font-bold">
                                                                                                {qCnt} Soal
                                                                                            </span>
                                                                                        );
                                                                                    })()}
                                                                                    {les.isHidden && (
                                                                                        <span className="px-2 py-0.5 rounded-md text-[10px] font-semibold bg-slate-200 text-slate-600">
                                                                                            Tersembunyi
                                                                                        </span>
                                                                                    )}
                                                                                </div>
                                                                                <div className="flex items-center gap-2 self-end sm:self-auto shrink-0">
                                                                                    <button
                                                                                        type="button"
                                                                                        onClick={(e) => handleToggleHideItem(mod.id, les, e)}
                                                                                        className="px-2.5 py-1 text-slate-500 hover:text-slate-800 text-[11px] font-semibold rounded hover:bg-slate-100 cursor-pointer transition"
                                                                                    >
                                                                                        {les.isHidden ? 'Tampilkan' : 'Sembunyikan'}
                                                                                    </button>
                                                                                    {les.type === 'kuis' && (
                                                                                        <button
                                                                                            type="button"
                                                                                            onClick={(e) => handleOpenEditKuis(mod.id, les, e, 'questions')}
                                                                                            className="px-2.5 py-1 text-purple-700 bg-purple-50 hover:bg-purple-100 border border-purple-200 text-[11px] font-bold rounded-lg cursor-pointer transition"
                                                                                        >
                                                                                            Kelola Soal
                                                                                        </button>
                                                                                    )}
                                                                                    <button
                                                                                        type="button"
                                                                                        onClick={(e) => {
                                                                                            if (les.type === 'kuis') {
                                                                                                handleOpenEditKuis(mod.id, les, e, 'settings');
                                                                                            } else {
                                                                                                handleOpenEditMateri(mod.id, les, e);
                                                                                            }
                                                                                        }}
                                                                                        className="px-2.5 py-1 text-blue-600 hover:text-blue-800 text-[11px] font-bold rounded hover:bg-blue-50 cursor-pointer transition"
                                                                                    >
                                                                                        Edit
                                                                                    </button>
                                                                                    <button
                                                                                        type="button"
                                                                                        onClick={(e) => handleDeleteItem(mod.id, les, e)}
                                                                                        className="px-2.5 py-1 text-rose-500 hover:text-rose-700 text-[11px] font-semibold rounded hover:bg-rose-50 cursor-pointer transition"
                                                                                    >
                                                                                        Hapus
                                                                                    </button>
                                                                                </div>
                                                                            </div>
                                                                        ))
                                                                    ) : (
                                                                        <div className="py-6 text-center text-xs text-slate-400">
                                                                            Belum ada materi atau kuis di modul ini. Silakan tambahkan menggunakan tombol di bawah.
                                                                        </div>
                                                                    )}
                                                                </div>

                                                                {/* Module Action Footer */}
                                                                <div className="p-4 bg-slate-50/70 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
                                                                    <div className="flex items-center gap-2">
                                                                        <button
                                                                            type="button"
                                                                            onClick={(e) => handleOpenAddMateri(mod.id, e)}
                                                                            className="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition shadow-xs cursor-pointer"
                                                                        >
                                                                            <Icons.Plus className="w-3.5 h-3.5 text-white" />
                                                                            <span>Tambah Materi</span>
                                                                        </button>
                                                                        <button
                                                                            type="button"
                                                                            onClick={(e) => handleOpenAddKuis(mod.id, e)}
                                                                            className="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-purple-300 bg-white hover:bg-purple-50 text-purple-700 text-xs font-bold transition cursor-pointer"
                                                                        >
                                                                            <Icons.Plus className="w-3.5 h-3.5 text-purple-600" />
                                                                            <span>Tambah Kuis</span>
                                                                        </button>
                                                                    </div>

                                                                    <span className="text-[11px] text-slate-400 font-medium">
                                                                        Status: <strong className="text-slate-600">{lessons.filter(l => !l.isHidden).length} aktif</strong>, {lessons.filter(l => l.isHidden).length} tersembunyi
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        )}
                                                    </div>
                                                );
                                            })
                                        ) : (
                                            <div className="bg-white rounded-2xl border-2 border-dashed border-slate-200 p-12 text-center">
                                                <div className="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center mx-auto mb-3">
                                                    <Icons.BookOpen className="w-6 h-6" />
                                                </div>
                                                <h4 className="text-sm font-bold text-slate-800">Belum Ada Modul Kurikulum</h4>
                                                <p className="text-xs text-slate-500 mt-1 max-w-sm mx-auto">
                                                    Mulai buat modul pertama untuk pembelajaran ini atau impor dari file PDF/Excel kurikulum.
                                                </p>
                                                <button
                                                    type="button"
                                                    onClick={() => {
                                                        setNewModuleTitle('');
                                                        setShowAddModuleModal(true);
                                                    }}
                                                    className="mt-4 inline-flex items-center gap-2 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow-xs cursor-pointer transition"
                                                >
                                                    <Icons.Plus className="w-4 h-4 text-white" />
                                                    <span>Tambah Modul Sekarang</span>
                                                </button>
                                            </div>
                                        )}
                                    </div>
                                )}

                                {/* SUB-VIEW 3: PENGATURAN */}
                                {pembelajaranSubTab === 'pengaturan' && (
                                    <div className="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-4">
                                        <h3 className="font-bold text-base text-slate-900">Pengaturan Pembelajaran</h3>
                                        <p className="text-xs text-slate-500">Kelola akses, urutan materi, dan visibilitas untuk siswa.</p>
                                        <div className="space-y-3 pt-2">
                                            <label className="flex items-center gap-3 p-3.5 rounded-xl border border-slate-200 cursor-pointer">
                                                <input type="checkbox" defaultChecked className="rounded text-blue-600 focus:ring-blue-500 w-4 h-4" />
                                                <div>
                                                    <p className="text-xs font-bold text-slate-800">Buka akses modul secara bertahap (Prerequisite)</p>
                                                    <p className="text-[11px] text-slate-400">Siswa wajib menyelesaikan modul sebelumnya sebelum membuka modul selanjutnya.</p>
                                                </div>
                                            </label>
                                            <label className="flex items-center gap-3 p-3.5 rounded-xl border border-slate-200 cursor-pointer">
                                                <input type="checkbox" defaultChecked className="rounded text-blue-600 focus:ring-blue-500 w-4 h-4" />
                                                <div>
                                                    <p className="text-xs font-bold text-slate-800">Kirim notifikasi otomatis ke siswa saat modul baru terbit</p>
                                                    <p className="text-[11px] text-slate-400">Notifikasi akan muncul di dashboard portal belajar siswa.</p>
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                )}
                            </div>
                        )}

                        {/* ================= EDIT KUIS SUB-VIEW ================= */}
                        {classActiveMenu === 'pembelajaran' && kuisEditorState === 'edit_kuis' && (
                            <div className="space-y-6">
                                <div className="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm flex items-center justify-between">
                                    <div className="flex items-center gap-3">
                                        <h2 className="text-xl font-black text-slate-900">Edit Kuis</h2>
                                        <span className="px-2 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                            Draf
                                        </span>
                                        <span className="text-xs text-slate-400 font-medium">Modul 1: Pengenalan Database</span>
                                    </div>

                                    <button
                                        type="button"
                                        onClick={() => setKuisEditorState(null)}
                                        className="px-4 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-xs font-bold text-slate-700 cursor-pointer"
                                    >
                                        Tutup
                                    </button>
                                </div>

                                <div className="inline-flex p-1 bg-slate-100/80 rounded-2xl gap-1">
                                    <button
                                        type="button"
                                        onClick={() => setKuisSubTab('ringkasan')}
                                        className={`px-4 py-2 rounded-xl text-xs font-bold transition-all cursor-pointer ${kuisSubTab === 'ringkasan' ? 'bg-white text-blue-600 shadow-xs' : 'text-slate-600 hover:text-slate-900'
                                            }`}
                                    >
                                        Ringkasan
                                    </button>
                                    <button
                                        type="button"
                                        onClick={() => setKuisSubTab('soal')}
                                        className={`px-4 py-2 rounded-xl text-xs font-bold transition-all cursor-pointer ${kuisSubTab === 'soal' ? 'bg-white text-blue-600 shadow-xs' : 'text-slate-600 hover:text-slate-900'
                                            }`}
                                    >
                                        Soal
                                    </button>
                                    <button
                                        type="button"
                                        onClick={() => setKuisSubTab('pengaturan')}
                                        className={`px-4 py-2 rounded-xl text-xs font-bold transition-all cursor-pointer ${kuisSubTab === 'pengaturan' ? 'bg-white text-blue-600 shadow-xs' : 'text-slate-600 hover:text-slate-900'
                                            }`}
                                    >
                                        Pengaturan
                                    </button>
                                    <button
                                        type="button"
                                        onClick={() => setKuisSubTab('hasil')}
                                        className={`px-4 py-2 rounded-xl text-xs font-bold transition-all cursor-pointer inline-flex items-center gap-1.5 ${kuisSubTab === 'hasil' ? 'bg-white text-blue-600 shadow-xs' : 'text-slate-600 hover:text-slate-900'
                                            }`}
                                    >
                                        <span>Hasil Pengumpulan</span>
                                        <span className="px-1.5 py-0.5 rounded-md bg-blue-100 text-blue-700 text-[10px] font-extrabold">
                                            {quizSubmissions.length}
                                        </span>
                                    </button>
                                </div>

                                {kuisSubTab === 'ringkasan' && (
                                    <div className="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-4">
                                        <div>
                                            <label className="block text-xs font-bold text-slate-700 mb-1">Judul kuis</label>
                                            <input
                                                type="text"
                                                defaultValue="Kuis: Dasar Database"
                                                className="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-blue-500"
                                            />
                                        </div>
                                        <div>
                                            <label className="block text-xs font-bold text-slate-700 mb-1">Modul</label>
                                            <select className="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold">
                                                <option>Modul 1: Pengenalan Database</option>
                                                <option>Modul 2: Membuat Database & Tabel</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label className="block text-xs font-bold text-slate-700 mb-1">Deskripsi singkat</label>
                                            <textarea
                                                rows={3}
                                                defaultValue="Kuis untuk mengecek pemahaman tentang konsep dasar database."
                                                className="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-blue-500"
                                            />
                                        </div>
                                        <div>
                                            <label className="block text-xs font-bold text-slate-700 mb-1">Petunjuk pengerjaan untuk siswa</label>
                                            <textarea
                                                rows={3}
                                                placeholder="Contoh: Pilih satu jawaban yang paling tepat."
                                                className="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-blue-500"
                                            />
                                        </div>
                                    </div>
                                )}

                                {kuisSubTab === 'soal' && (
                                    <div className="space-y-4">
                                        <div className="flex flex-wrap items-center justify-between gap-3">
                                            <div>
                                                <h3 className="font-bold text-base text-slate-900">Daftar Soal</h3>
                                                <span className="text-xs text-slate-500 font-semibold">
                                                    5 Soal PG + {quizEssayQuestions.length} Soal Uraian (Smart Asisten)
                                                </span>
                                            </div>
                                            <button
                                                type="button"
                                                onClick={() => setEssayQuestionModalOpen(true)}
                                                className="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold shadow-xs cursor-pointer inline-flex items-center gap-1.5"
                                            >
                                                <Icons.Plus className="w-3.5 h-3.5 text-white" />
                                                <span>Tambah Soal Uraian (Smart Asisten)</span>
                                            </button>
                                        </div>

                                        {/* Daftar Soal Uraian dengan Kunci Jawaban & Bobot Poin */}
                                        {quizEssayQuestions.map((eq, eqIdx) => (
                                            <div key={eq.id} className="bg-white rounded-2xl border-2 border-indigo-200 p-5 shadow-sm space-y-3">
                                                <div className="flex items-center justify-between gap-2 flex-wrap">
                                                    <div className="flex items-center gap-2">
                                                        <span className="px-2.5 py-0.5 rounded-md text-[11px] font-bold bg-indigo-600 text-white">
                                                            Uraian #{eqIdx + 1}
                                                        </span>
                                                        <span className="px-2.5 py-0.5 rounded-md text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                            Bobot Maksimal: {eq.maxScore} Poin
                                                        </span>
                                                    </div>
                                                    <span className="text-[11px] font-bold text-indigo-700 bg-indigo-50 px-2.5 py-1 rounded-lg">
                                                        Smart Asisten + Deteksi AI Aktif
                                                    </span>
                                                </div>
                                                <p className="text-sm font-bold text-slate-900">{eq.questionText}</p>
                                                <div className="bg-indigo-50/50 border border-indigo-100 rounded-xl p-3">
                                                    <span className="text-[11px] font-extrabold text-indigo-900 block mb-1">Kunci Jawaban Guru:</span>
                                                    <p className="text-xs text-slate-700 leading-relaxed">{eq.answerKey}</p>
                                                </div>
                                            </div>
                                        ))}

                                        <div className="bg-white rounded-2xl border-2 border-blue-200 p-6 shadow-sm space-y-4">
                                            <div className="flex items-center justify-between">
                                                <div className="flex items-center gap-2">
                                                    <h4 className="font-extrabold text-sm text-slate-900">Soal 1: Apa kepanjangan DBMS?</h4>
                                                    <span className="px-2 py-0.5 rounded text-[11px] font-bold bg-blue-50 text-blue-700">Pilihan Ganda (1 jawaban)</span>
                                                </div>
                                                <button type="button" className="text-xs font-bold text-rose-600 hover:bg-rose-50 px-2 py-1 rounded cursor-pointer">
                                                    Hapus Soal
                                                </button>
                                            </div>

                                            <div>
                                                <label className="block text-xs font-bold text-slate-700 mb-1">Pertanyaan</label>
                                                <div className="border border-slate-200 rounded-xl overflow-hidden">
                                                    <div className="bg-slate-50 p-2 border-b border-slate-200 flex items-center gap-2 text-xs font-semibold">
                                                        <button type="button" className="px-2 py-1 bg-white border border-slate-200 rounded shadow-2xs">Tambah Gambar</button>
                                                        <span className="text-slate-300">|</span>
                                                        <span className="font-bold px-1.5 py-0.5">B</span>
                                                        <span className="italic px-1.5 py-0.5">I</span>
                                                        <span className="underline px-1.5 py-0.5">U</span>
                                                        <span className="px-2 py-0.5">Daftar</span>
                                                        <span className="px-2 py-0.5">Tautan</span>
                                                    </div>
                                                    <textarea
                                                        rows={2}
                                                        defaultValue="Apa kepanjangan DBMS?"
                                                        className="w-full p-3 text-sm focus:outline-none"
                                                    />
                                                </div>
                                            </div>

                                            <div className="space-y-2">
                                                <label className="text-xs font-bold text-slate-700">Atur Jawaban</label>
                                                <div className="space-y-2">
                                                    <div className="flex items-center gap-2">
                                                        <input type="text" defaultValue="Database Management System" className="flex-1 px-3 py-2 rounded-xl border border-slate-200 text-xs font-medium" />
                                                        <label className="flex items-center gap-1.5 px-3 py-2 rounded-xl border border-blue-200 bg-blue-50/60 text-xs font-bold text-blue-700 cursor-pointer">
                                                            <input type="radio" name="ans1" defaultChecked className="text-blue-600 focus:ring-blue-500" />
                                                            <span>Jawaban benar</span>
                                                        </label>
                                                    </div>
                                                    <div className="flex items-center gap-2">
                                                        <input type="text" defaultValue="Data Base Main System" className="flex-1 px-3 py-2 rounded-xl border border-slate-200 text-xs font-medium" />
                                                        <label className="flex items-center gap-1.5 px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 cursor-pointer">
                                                            <input type="radio" name="ans1" className="text-blue-600 focus:ring-blue-500" />
                                                            <span>Jawaban benar</span>
                                                        </label>
                                                    </div>
                                                    <div className="flex items-center gap-2">
                                                        <input type="text" defaultValue="Digital Basic Management System" className="flex-1 px-3 py-2 rounded-xl border border-slate-200 text-xs font-medium" />
                                                        <label className="flex items-center gap-1.5 px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 cursor-pointer">
                                                            <input type="radio" name="ans1" className="text-blue-600 focus:ring-blue-500" />
                                                            <span>Jawaban benar</span>
                                                        </label>
                                                    </div>
                                                    <div className="flex items-center gap-2">
                                                        <input type="text" defaultValue="Data Backup Management Solution" className="flex-1 px-3 py-2 rounded-xl border border-slate-200 text-xs font-medium" />
                                                        <label className="flex items-center gap-1.5 px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 cursor-pointer">
                                                            <input type="radio" name="ans1" className="text-blue-600 focus:ring-blue-500" />
                                                            <span>Jawaban benar</span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>

                                            <div>
                                                <label className="block text-xs font-bold text-slate-700 mb-1">Pembahasan</label>
                                                <textarea
                                                    rows={2}
                                                    defaultValue="DBMS adalah singkatan dari Database Management System, yaitu perangkat lunak untuk mengelola database seperti MySQL."
                                                    className="w-full p-3 rounded-xl border border-slate-200 text-xs text-slate-700 focus:outline-none"
                                                />
                                            </div>
                                        </div>

                                        {/* Collapsed Questions 2 - 5 */}
                                        <div className="bg-white rounded-2xl border border-slate-200 p-4 flex items-center justify-between">
                                            <div className="flex items-center gap-3">
                                                <span className="font-bold text-xs text-slate-800">Soal 2: MySQL termasuk salah satu DBMS.</span>
                                                <span className="px-2 py-0.5 rounded text-[10px] font-bold bg-purple-50 text-purple-700">Benar / Salah</span>
                                            </div>
                                            <button type="button" className="px-3 py-1 rounded-lg border border-slate-200 text-xs font-bold hover:bg-slate-50">Buka</button>
                                        </div>

                                        <div className="bg-white rounded-2xl border border-slate-200 p-4 flex items-center justify-between">
                                            <div className="flex items-center gap-3">
                                                <span className="font-bold text-xs text-slate-800">Soal 3: Pilih semua yang termasuk DBMS.</span>
                                                <span className="px-2 py-0.5 rounded text-[10px] font-bold bg-purple-50 text-purple-700">Pilihan Ganda (lebih dari 1 jawaban)</span>
                                            </div>
                                            <button type="button" className="px-3 py-1 rounded-lg border border-slate-200 text-xs font-bold hover:bg-slate-50">Buka</button>
                                        </div>

                                        <div className="bg-white rounded-2xl border border-slate-200 p-4 flex items-center justify-between">
                                            <div className="flex items-center gap-3">
                                                <span className="font-bold text-xs text-slate-800">Soal 4: Perintah SQL untuk menampilkan data adalah ___</span>
                                                <span className="px-2 py-0.5 rounded text-[10px] font-bold bg-purple-50 text-purple-700">Isian Singkat</span>
                                            </div>
                                            <button type="button" className="px-3 py-1 rounded-lg border border-slate-200 text-xs font-bold hover:bg-slate-50">Buka</button>
                                        </div>

                                        <div className="bg-white rounded-2xl border border-slate-200 p-4 flex items-center justify-between">
                                            <div className="flex items-center gap-3">
                                                <span className="font-bold text-xs text-slate-800">Soal 5: [TULIS SOAL 5]</span>
                                                <span className="px-2 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-blue-700">Pilihan Ganda</span>
                                            </div>
                                            <button type="button" className="px-3 py-1 rounded-lg border border-slate-200 text-xs font-bold hover:bg-slate-50">Buka</button>
                                        </div>
                                    </div>
                                )}

                                {kuisSubTab === 'pengaturan' && (
                                    <div className="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-6">
                                        <div className="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                            <div>
                                                <label className="block text-xs font-bold text-slate-700 mb-1">Durasi (menit)</label>
                                                <input type="number" defaultValue={10} className="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold" />
                                            </div>
                                            <div>
                                                <label className="block text-xs font-bold text-slate-700 mb-1">Batas nilai lulus (KKM)</label>
                                                <input type="number" defaultValue={75} className="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold" />
                                            </div>
                                            <div>
                                                <label className="block text-xs font-bold text-slate-700 mb-1">Jumlah percobaan</label>
                                                <input type="number" defaultValue={1} className="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold" />
                                            </div>
                                        </div>

                                        <div className="space-y-3">
                                            <label className="flex items-center gap-3 p-3.5 rounded-xl border border-slate-200 cursor-pointer">
                                                <input type="checkbox" defaultChecked className="rounded text-blue-600 focus:ring-blue-500 w-4 h-4" />
                                                <span className="text-xs font-bold text-slate-800">Acak urutan soal</span>
                                            </label>

                                            <label className="flex items-center gap-3 p-3.5 rounded-xl border border-slate-200 cursor-pointer">
                                                <input type="checkbox" defaultChecked className="rounded text-blue-600 focus:ring-blue-500 w-4 h-4" />
                                                <span className="text-xs font-bold text-slate-800">Acak urutan opsi jawaban</span>
                                            </label>

                                            <label className="flex items-center gap-3 p-3.5 rounded-xl border border-slate-200 cursor-pointer">
                                                <input type="checkbox" defaultChecked className="rounded text-blue-600 focus:ring-blue-500 w-4 h-4" />
                                                <span className="text-xs font-bold text-slate-800">Tampilkan nilai setelah kuis selesai</span>
                                            </label>

                                            <label className="flex items-center gap-3 p-3.5 rounded-xl border border-slate-200 cursor-pointer">
                                                <input type="checkbox" defaultChecked className="rounded text-blue-600 focus:ring-blue-500 w-4 h-4" />
                                                <span className="text-xs font-bold text-slate-800">Tampilkan pembahasan dan jawaban benar setelah kuis selesai</span>
                                            </label>

                                            <label className="flex items-center gap-3 p-3.5 rounded-xl border border-slate-200 cursor-pointer">
                                                <input type="checkbox" className="rounded text-blue-600 focus:ring-blue-500 w-4 h-4" />
                                                <span className="text-xs font-bold text-slate-800">Izinkan siswa mengulang kuis</span>
                                            </label>
                                        </div>

                                        <div className="p-3.5 bg-blue-50 text-blue-800 rounded-xl text-xs font-medium">
                                            Kuis tayang otomatis di kelas yang dipilih pada pembelajaran ini: <span className="font-bold">X RPL 1, XII RPL 2</span>
                                        </div>
                                    </div>
                                )}

                                {kuisSubTab === 'hasil' && (
                                    <div className="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-4">
                                        <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-slate-100">
                                            <div>
                                                <h3 className="text-base font-extrabold text-slate-900">Hasil Pengumpulan Quiz Uraian</h3>
                                                <p className="text-xs text-slate-500 mt-0.5">
                                                    Smart Asisten otomatis mencocokkan kunci jawaban dan mendeteksi indikasi jawaban AI (otomatis 0 poin).
                                                </p>
                                            </div>
                                        </div>

                                        <div className="overflow-x-auto border border-slate-200 rounded-2xl">
                                            <table className="w-full text-left border-collapse">
                                                <thead>
                                                    <tr className="bg-slate-50 text-slate-700 text-xs font-bold border-b border-slate-200">
                                                        <th className="py-3 px-4">Nama Siswa</th>
                                                        <th className="py-3 px-3">Kelas</th>
                                                        <th className="py-3 px-4">Waktu Kumpul</th>
                                                        <th className="py-3 px-3 text-center">Total Nilai</th>
                                                        <th className="py-3 px-4">Status Keaslian (Smart Asisten)</th>
                                                        <th className="py-3 px-4 text-center">Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody className="divide-y divide-slate-100 text-xs">
                                                    {quizSubmissions.map((sub) => {
                                                        const totalScore = sub.answers.reduce((acc, a) => acc + (a.finalScore ?? a.autoScore ?? 0), 0);
                                                        const aiCount = sub.answers.filter((a) => a.isAiGenerated).length;

                                                        return (
                                                            <tr key={sub.id} className="hover:bg-slate-50/70">
                                                                <td className="py-3.5 px-4 font-bold text-slate-900">{sub.studentName}</td>
                                                                <td className="py-3.5 px-3">
                                                                    <span className="px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 font-semibold text-[11px]">{sub.className}</span>
                                                                </td>
                                                                <td className="py-3.5 px-4 text-slate-600">{sub.submittedAt}</td>
                                                                <td className="py-3.5 px-3 text-center">
                                                                    <span className="inline-block px-2.5 py-1 rounded-lg bg-slate-900 text-white font-extrabold">
                                                                        {totalScore}
                                                                    </span>
                                                                </td>
                                                                <td className="py-3.5 px-4">
                                                                    {aiCount > 0 ? (
                                                                        <span className="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-rose-100 text-rose-700 border border-rose-200 font-bold text-[11px]">
                                                                            <span>⚠</span>
                                                                            <span>{aiCount} Soal Terindikasi AI</span>
                                                                        </span>
                                                                    ) : (
                                                                        <span className="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-700 border border-emerald-200 font-bold text-[11px]">
                                                                            <span>✓</span>
                                                                            <span>Asli Siswa</span>
                                                                        </span>
                                                                    )}
                                                                </td>
                                                                <td className="py-3.5 px-4 text-center">
                                                                    <button
                                                                        type="button"
                                                                        onClick={() => setSelectedQuizSubmissionId(sub.id)}
                                                                        className="px-3.5 py-1.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs cursor-pointer shadow-2xs"
                                                                    >
                                                                        Periksa Jawaban
                                                                    </button>
                                                                </td>
                                                            </tr>
                                                        );
                                                    })}
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                )}

                                <div className="flex items-center justify-between pt-4">
                                    <button type="button" className="px-4 py-2 border border-rose-200 text-rose-600 hover:bg-rose-50 text-xs font-bold rounded-xl cursor-pointer">
                                        Hapus Kuis
                                    </button>
                                    <div className="flex items-center gap-2">
                                        <button
                                            type="button"
                                            onClick={() => setKuisEditorState(null)}
                                            className="px-4 py-2 border border-slate-200 hover:bg-slate-50 text-xs font-bold text-slate-700 rounded-xl cursor-pointer"
                                        >
                                            Batal
                                        </button>
                                        <button type="button" className="px-4 py-2 bg-blue-50 text-blue-700 hover:bg-blue-100 text-xs font-bold rounded-xl cursor-pointer">
                                            Simpan Draf
                                        </button>
                                        <button
                                            type="button"
                                            onClick={() => setKuisEditorState(null)}
                                            className="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl cursor-pointer shadow-xs"
                                        >
                                            Perbarui
                                        </button>
                                    </div>
                                </div>
                            </div>
                        )}

                        {/* ================= TAB 2: TUGAS ================= */}
                        {classActiveMenu === 'tugas' && assignmentModalOpen && (
                            <div className="space-y-6">
                                {/* Top Bar Editor Tugas (Persis Layout Pembelajaran) */}
                                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                    <div className="space-y-2">
                                        <button
                                            type="button"
                                            onClick={() => setAssignmentModalOpen(false)}
                                            className="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-xs font-bold text-slate-700 cursor-pointer shadow-2xs"
                                        >
                                            <Icons.ArrowLeft className="w-3.5 h-3.5" />
                                            <span>Kembali ke Daftar Tugas</span>
                                        </button>
                                        <div className="flex items-center gap-2.5 flex-wrap">
                                            <h1 className="text-2xl font-black text-slate-900 tracking-tight">
                                                {assignmentForm.title.trim() || 'Tugas Baru Tanpa Judul'}
                                            </h1>
                                            <span className={`px-2.5 py-0.5 rounded-full text-[11px] font-bold border ${
                                                assignmentForm.status === 'published'
                                                    ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
                                                    : 'bg-amber-50 text-amber-700 border-amber-200'
                                            }`}>
                                                {assignmentForm.status === 'published' ? 'Terbit' : 'Draf'}
                                            </span>
                                        </div>
                                        <p className="text-xs text-slate-500">
                                            Tugas &bull; tayang di {(assignmentForm.selectedClasses || []).join(', ') || (selectedClass?.code || 'X RPL 1')}
                                        </p>
                                    </div>

                                    <button
                                        type="button"
                                        onClick={handleSaveAssignment}
                                        disabled={assignmentSaving}
                                        className="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 disabled:opacity-50 text-white text-xs font-bold shadow-sm shadow-blue-600/20 cursor-pointer self-start sm:self-center"
                                    >
                                        <span>{assignmentSaving ? 'Menyimpan...' : '✓ Simpan / Perbarui'}</span>
                                    </button>
                                </div>

                                {/* 3 Tabs: Tugas | Instruksi Tugas | Pengaturan */}
                                <div className="border-b border-slate-200 flex items-center gap-6 text-xs font-bold">
                                    {[
                                        { key: 'tugas', label: 'Tugas' },
                                        { key: 'instruksi', label: 'Instruksi Tugas *' },
                                        { key: 'pengaturan', label: 'Pengaturan' },
                                    ].map((tb) => (
                                        <button
                                            key={tb.key}
                                            type="button"
                                            onClick={() => setAssignmentEditorTab(tb.key)}
                                            className={`pb-3 border-b-2 transition cursor-pointer ${
                                                assignmentEditorTab === tb.key
                                                    ? 'border-blue-600 text-blue-600'
                                                    : 'border-transparent text-slate-500 hover:text-slate-800'
                                            }`}
                                        >
                                            {tb.label}
                                        </button>
                                    ))}
                                </div>

                                {/* TAB 1: TUGAS (Judul Tugas + Penerbitan) */}
                                {assignmentEditorTab === 'tugas' && (
                                    <div className="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
                                        <div className="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs space-y-4 text-xs">
                                            <div>
                                                <label className="block font-bold text-slate-700 mb-1.5">Judul tugas *</label>
                                                <input
                                                    type="text"
                                                    value={assignmentForm.title}
                                                    onChange={(e) => setAssignmentForm((p) => ({ ...p, title: e.target.value }))}
                                                    placeholder="Contoh: Proyek Mini Aplikasi Pengelolaan Data Siswa"
                                                    className="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-slate-900 font-semibold focus:outline-none focus:border-blue-500"
                                                />
                                            </div>
                                            <div>
                                                <label className="block font-bold text-slate-700 mb-1.5">Deskripsi singkat</label>
                                                <textarea
                                                    rows={4}
                                                    value={assignmentForm.description}
                                                    onChange={(e) => setAssignmentForm((p) => ({ ...p, description: e.target.value }))}
                                                    placeholder="Ringkasan tujuan dan ruang lingkup tugas ini..."
                                                    className="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-slate-800 focus:outline-none focus:border-blue-500"
                                                />
                                            </div>
                                            <div>
                                                <label className="block font-bold text-slate-700 mb-1.5">Kunci Jawaban / Rubrik Penilaian (Opsional)</label>
                                                <textarea
                                                    rows={3}
                                                    value={assignmentForm.answerKey}
                                                    onChange={(e) => setAssignmentForm((p) => ({ ...p, answerKey: e.target.value }))}
                                                    placeholder="Kata kunci penilaian untuk membantu koreksi cepat..."
                                                    className="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-slate-800 focus:outline-none focus:border-blue-500"
                                                />
                                            </div>
                                            <p className="text-[11px] text-slate-400">
                                                Cukup judul dan deskripsi singkat. Panduan lengkap tugas wajib diisi di tab <strong>Instruksi Tugas</strong>.
                                            </p>
                                        </div>

                                        {/* Right Panel: Penerbitan */}
                                        <div className="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs space-y-4 text-xs">
                                            <div>
                                                <h3 className="text-sm font-extrabold text-slate-900">Penerbitan</h3>
                                                <p className="text-[11px] text-slate-500 mt-1">Pilih kelas yang menerima tugas ini. Tidak perlu dibuat ulang.</p>
                                            </div>
                                            <div>
                                                <label className="block font-bold text-slate-700 mb-1">Status</label>
                                                <select
                                                    value={assignmentForm.status}
                                                    onChange={(e) => setAssignmentForm((p) => ({ ...p, status: e.target.value }))}
                                                    className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 font-semibold text-slate-800 bg-white"
                                                >
                                                    <option value="draft">Draf</option>
                                                    <option value="published">Terbit (Aktif ke Siswa)</option>
                                                </select>
                                            </div>
                                            <div className="space-y-2">
                                                {(classList.length ? classList : [{ id: 1, code: selectedClass?.code || 'X RPL 1', students: 0 }]).map((cls) => {
                                                    const checked = (assignmentForm.selectedClasses || []).includes(cls.code);
                                                    return (
                                                        <label key={cls.id} className={`flex items-center gap-3 p-3 rounded-xl border cursor-pointer transition ${
                                                            checked ? 'border-blue-500 bg-blue-50/40' : 'border-slate-200 hover:bg-slate-50'
                                                        }`}>
                                                            <input
                                                                type="checkbox"
                                                                checked={checked}
                                                                onChange={(e) => {
                                                                    setAssignmentForm((p) => {
                                                                        const cur = p.selectedClasses || [];
                                                                        const next = e.target.checked
                                                                            ? [...new Set([...cur, cls.code])]
                                                                            : cur.filter((x) => x !== cls.code);
                                                                        return { ...p, selectedClasses: next };
                                                                    });
                                                                }}
                                                                className="rounded text-blue-600"
                                                            />
                                                            <div>
                                                                <p className="font-bold text-slate-900">{cls.code}</p>
                                                                <p className="text-[11px] text-slate-500">{cls.students || 0} siswa</p>
                                                            </div>
                                                        </label>
                                                    );
                                                })}
                                            </div>
                                            <div className="p-3 rounded-xl bg-amber-50/80 border border-amber-200 text-amber-800 font-semibold text-[11px] text-center">
                                                Status {assignmentForm.status === 'published' ? 'Terbit' : 'Draf'} &bull; {(assignmentForm.selectedClasses || []).length} kelas terpilih
                                            </div>
                                            <button
                                                type="button"
                                                onClick={handleSaveAssignment}
                                                disabled={assignmentSaving}
                                                className="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 disabled:opacity-50 text-white font-bold transition cursor-pointer"
                                            >
                                                {assignmentSaving ? 'Menyimpan...' : 'Simpan Tugas'}
                                            </button>
                                        </div>
                                    </div>
                                )}

                                {/* TAB 2: INSTRUKSI TUGAS (Wajib diisi oleh guru untuk panduan siswa) */}
                                {assignmentEditorTab === 'instruksi' && (
                                    <div className="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs space-y-5 text-xs">
                                        <div className="p-3.5 rounded-xl bg-blue-50 border border-blue-200/80 text-blue-800 flex items-start gap-2.5">
                                            <span className="font-extrabold">Info Wajib:</span>
                                            <span>Isi panduan lengkap di bawah ini agar siswa memahami langkah pengerjaan, kriteria, dan ketentuan penilaian tugas dengan jelas.</span>
                                        </div>

                                        {[
                                            { key: 'pengantar', label: 'Pengantar *', required: true, rows: 3, placeholder: 'Jelaskan latar belakang tugas dan kompetensi yang ingin dicapai siswa...' },
                                            { key: 'ketentuan', label: 'Ketentuan Tugas *', required: true, rows: 4, placeholder: 'Tuliskan aturan wajib, format file yang dikumpulkan, dan batasan pengerjaan...' },
                                            { key: 'kriteria', label: 'Kriteria', required: false, rows: 3, placeholder: 'Daftar kriteria agar tugas dinyatakan tuntas / diterima...' },
                                            { key: 'tips', label: 'Tips & Trik', required: false, rows: 3, placeholder: 'Saran praktis atau langkah kerja yang memudahkan siswa...' },
                                            { key: 'referensi', label: 'Referensi', required: false, rows: 2, placeholder: 'Tautan dokumentasi, modul, atau bahan bacaan pendukung...' },
                                            { key: 'penilaian', label: 'Ketentuan Penilaian', required: false, rows: 3, placeholder: 'Bobot penilaian, skor KKM, serta aturan penyesuaian nilai jika terlambat...' },
                                            { key: 'lainnya', label: 'Lainnya', required: false, rows: 2, placeholder: 'Catatan tambahan lain untuk siswa (opsional)...' },
                                        ].map((sec) => (
                                            <div key={sec.key}>
                                                <label className="block font-bold text-slate-800 mb-1.5">{sec.label}</label>
                                                <textarea
                                                    rows={sec.rows}
                                                    required={sec.required}
                                                    value={(assignmentForm.instructions || {})[sec.key] || ''}
                                                    onChange={(e) => {
                                                        const v = e.target.value;
                                                        setAssignmentForm((p) => ({
                                                            ...p,
                                                            instructions: { ...(p.instructions || {}), [sec.key]: v },
                                                        }));
                                                    }}
                                                    placeholder={sec.placeholder}
                                                    className="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-slate-800 focus:outline-none focus:border-blue-500"
                                                />
                                            </div>
                                        ))}
                                    </div>
                                )}

                                {/* TAB 3: PENGATURAN (Tenggat Waktu & Kebijakan Terlambat) */}
                                {assignmentEditorTab === 'pengaturan' && (
                                    <div className="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs space-y-5 text-xs max-w-3xl">
                                        <div>
                                            <h3 className="text-sm font-extrabold text-slate-900">Pengaturan Tenggat Waktu &amp; Pengumpulan</h3>
                                            <p className="text-[11px] text-slate-500 mt-0.5">Atur batas waktu pengumpulan tugas beserta penandaan otomatis bagi siswa yang mengumpulkan terlambat.</p>
                                        </div>

                                        <div>
                                            <label className="block font-bold text-slate-700 mb-1.5">Tenggat Waktu Pengumpulan</label>
                                            <input
                                                type="datetime-local"
                                                value={assignmentForm.dueDateIso || ''}
                                                onChange={(e) => setAssignmentForm((p) => ({ ...p, dueDateIso: e.target.value }))}
                                                className="w-full sm:w-80 px-4 py-2.5 rounded-xl border border-slate-200 font-semibold text-slate-800"
                                            />
                                        </div>

                                        <label className="flex items-start gap-3 p-4 rounded-2xl border border-blue-200 bg-blue-50/50 cursor-pointer">
                                            <input
                                                type="checkbox"
                                                checked={Boolean(assignmentForm.allowLateSubmission)}
                                                onChange={(e) => setAssignmentForm((p) => ({ ...p, allowLateSubmission: e.target.checked }))}
                                                className="mt-0.5 rounded text-blue-600"
                                            />
                                            <div className="space-y-1">
                                                <p className="font-bold text-slate-900">Izinkan pengumpulan kapan saja (dengan penyesuaian nilai jika melewati tenggat)</p>
                                                <p className="text-[11px] text-slate-600 leading-relaxed">
                                                    Siswa tetap dapat mengumpulkan tugasnya setelah tenggat waktu dan guru masih dapat menerima/menilainya. Namun sistem akan memberi tanda <strong>Terlambat (Melewati Tenggat)</strong> agar guru dapat melakukan penyesuaian nilai, dan persentase pengumpulan tugas tepat waktu akan berkurang.
                                                </p>
                                            </div>
                                        </label>
                                    </div>
                                )}
                            </div>
                        )}

                        {classActiveMenu === 'tugas' && !assignmentModalOpen && (
                            <div className="space-y-6">
                                <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                    <div>
                                        <h1 className="text-2xl font-black text-slate-900 tracking-tight">Tugas</h1>
                                        <p className="text-xs text-slate-500 mt-1">
                                            Buat tugas sekali, pantau pengumpulan berkas siswa, periksa langsung, dan beri nilai.
                                        </p>
                                    </div>

                                    <button
                                        type="button"
                                        onClick={openCreateAssignmentModal}
                                        className="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition shadow-xs cursor-pointer self-start sm:self-center"
                                    >
                                        <Icons.Plus className="w-4 h-4 text-white" />
                                        <span>Buat Tugas</span>
                                    </button>
                                </div>

                                <div className="flex flex-col gap-4">
                                    {(() => {
                                        const currentClassCode = selectedClass?.code || 'X RPL 1';
                                        const classTasks = teacherAssignments.filter((task) =>
                                            !task.classes || task.classes.length === 0 || task.classes.includes(currentClassCode)
                                        );
                                        const classStudentTotal = getDbStudentCount(currentClassCode);

                                        if (classTasks.length === 0) {
                                            return (
                                                <div className="bg-white rounded-2xl p-8 border border-slate-200 text-center space-y-2">
                                                    <p className="text-sm font-bold text-slate-800">
                                                        Belum ada tugas untuk kelas {currentClassCode}.
                                                    </p>
                                                    <p className="text-xs text-slate-500">
                                                        Klik tombol Buat Tugas di atas untuk menambahkan tugas baru.
                                                    </p>
                                                </div>
                                            );
                                        }

                                        return classTasks.map((task) => {
                                            const classSubs = (task.submissions || []).filter((s) => !s.className || s.className === currentClassCode);
                                            const submittedCount = classSubs.length;
                                            const onTimeCount = classSubs.filter((s) => !s.isLate).length;
                                            const onTimePct = submittedCount > 0 ? Math.round((onTimeCount / submittedCount) * 100) : 100;
                                            const totalTarget = Math.max(classStudentTotal, submittedCount, 1);
                                            const progressPct = classStudentTotal === 0 && submittedCount === 0
                                                ? 0
                                                : Math.min(100, Math.round((submittedCount / totalTarget) * 100));

                                            return (
                                                <div key={task.id} className={`bg-white p-6 rounded-2xl border ${task.status === 'draft' ? 'border-dashed border-slate-300' : 'border-slate-200/80 shadow-sm'} flex flex-col gap-4`}>
                                                    <div className="flex items-center justify-between gap-2 flex-wrap">
                                                        <div className="flex items-center gap-2 flex-wrap">
                                                            {task.status === 'draft' ? (
                                                                <>
                                                                    <span className="px-2.5 py-0.5 rounded-md text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                                                        Draf
                                                                    </span>
                                                                    <span className="text-xs text-slate-400">Belum diterbitkan</span>
                                                                </>
                                                            ) : (
                                                                <>
                                                                    {(task.classes || []).map((cls) => (
                                                                        <span key={cls} className="px-2.5 py-0.5 rounded-md text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                                                            {cls}
                                                                        </span>
                                                                    ))}
                                                                    <span className="text-slate-300">•</span>
                                                                    <span className="text-xs font-semibold text-slate-500">Tenggat {task.dueDate}</span>
                                                                </>
                                                            )}
                                                        </div>
                                                    </div>

                                                    <div>
                                                        <h3 className="text-base font-extrabold text-slate-900 leading-tight">
                                                            {task.title}
                                                        </h3>
                                                        <p className="text-xs text-slate-500 mt-1 flex flex-wrap items-center gap-2">
                                                            <span>Terkumpul <span className="font-bold text-slate-800">{submittedCount}</span> dari {classStudentTotal} siswa</span>
                                                            {submittedCount > 0 && (
                                                                <span className={`px-2 py-0.5 rounded-full text-[10px] font-bold ${
                                                                    onTimePct >= 80 ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700'
                                                                }`}>
                                                                    Tepat Waktu: {onTimePct}%
                                                                </span>
                                                            )}
                                                        </p>
                                                    </div>

                                                    <div className="w-full bg-slate-100 h-2.5 rounded-full overflow-hidden">
                                                        <div className="bg-blue-600 h-full rounded-full transition-all duration-300" style={{ width: `${progressPct}%` }}></div>
                                                    </div>

                                                    <div className="flex flex-wrap items-center justify-end gap-2 pt-1">
                                                        <button
                                                            type="button"
                                                            onClick={() => openEditAssignmentModal(task)}
                                                            className="px-3.5 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-xs font-bold text-slate-700 cursor-pointer"
                                                        >
                                                            {task.status === 'draft' ? 'Lanjutkan Edit' : 'Edit & Kunci Jawaban'}
                                                        </button>
                                                        <button
                                                            type="button"
                                                            onClick={() => setSubmissionsModalAssignmentId(task.id)}
                                                            className="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-xs cursor-pointer inline-flex items-center gap-1.5"
                                                        >
                                                            <span>Cek Tugas Siswa ({submittedCount})</span>
                                                        </button>
                                                    </div>
                                                </div>
                                            );
                                        });
                                    })()}
                                </div>
                            </div>
                        )}

                        {/* ================= TAB 3: NILAI ================= */}
                        {classActiveMenu === 'nilai' && renderGradeRecapView()}

                        {/* ================= TAB: PENILAIAN KUIS SISWA ================= */}
                        {classActiveMenu === 'penilaian_kuis' && (() => {
                            const currentClassCode = selectedClass?.code || 'X RPL 1';
                            const classAttempts = quizAttempts.filter((a) => a.className === currentClassCode);

                            // 1. Kumpulkan semua kuis dari Pembelajaran & Modul yang ditargetkan untuk kelas ini
                            const cardsMap = new Map();
                            const normalizeKey = (cTitle, mTitle, qTitle) =>
                                `${String(cTitle || '').trim().toLowerCase()}__${String(mTitle || '').trim().toLowerCase()}__${String(qTitle || '').trim().toLowerCase()}`;

                            (Array.isArray(daftarPembelajaran) ? daftarPembelajaran : []).forEach((course) => {
                                const targetText = String(course.kelasTarget || '');
                                const matchesClass = !targetText || targetText.split(',').map((s) => s.trim()).includes(currentClassCode);
                                if (!matchesClass) return;

                                (Array.isArray(course.modules) ? course.modules : []).forEach((mod) => {
                                    (Array.isArray(mod.lessons) ? mod.lessons : []).forEach((les) => {
                                        if (les.type !== 'kuis') return;
                                        const key = normalizeKey(course.judul, mod.title, les.title);
                                        if (!cardsMap.has(key)) {
                                            cardsMap.set(key, {
                                                key,
                                                courseTitle: course.judul || 'Pembelajaran',
                                                moduleTitle: mod.title || 'Modul',
                                                quizTitle: les.title || 'Kuis',
                                                kkm: Number(les.kkm || 75),
                                                courseStatus: course.status || 'Terbit',
                                                isFinalExam: Boolean(les.isFinalExam),
                                                attempts: [],
                                            });
                                        }
                                    });
                                });
                            });

                            // 2. Gabungkan hasil pengerjaan siswa dari DB ke card pembelajaran & modul yang sesuai
                            classAttempts.forEach((a) => {
                                const key = normalizeKey(a.courseTitle, a.moduleTitle, a.quizTitle);
                                if (!cardsMap.has(key)) {
                                    cardsMap.set(key, {
                                        key,
                                        courseTitle: a.courseTitle || 'Pembelajaran',
                                        moduleTitle: a.moduleTitle || 'Modul',
                                        quizTitle: a.quizTitle || 'Kuis Evaluasi',
                                        kkm: Number(a.passingScore || 75),
                                        courseStatus: 'Terbit',
                                        isFinalExam: Boolean(a.isFinalExam),
                                        attempts: [],
                                    });
                                }
                                cardsMap.get(key).attempts.push(a);
                            });

                            const allQuizCards = Array.from(cardsMap.values());
                            const pembelajaranOptions = Array.from(new Set(allQuizCards.map((c) => c.courseTitle).filter(Boolean)));
                            const modulSource = quizFilterPembelajaran === 'all'
                                ? allQuizCards
                                : allQuizCards.filter((c) => c.courseTitle === quizFilterPembelajaran);
                            const modulOptions = Array.from(new Set(modulSource.map((c) => c.moduleTitle).filter(Boolean)));

                            const qSearch = quizAttemptSearch.trim().toLowerCase();
                            const filteredCards = allQuizCards
                                .map((card) => {
                                    const matchPembelajaran = quizFilterPembelajaran === 'all' || card.courseTitle === quizFilterPembelajaran;
                                    const matchModul = quizFilterModul === 'all' || card.moduleTitle === quizFilterModul;
                                    if (!matchPembelajaran || !matchModul) return null;

                                    const cardMetaMatch = !qSearch
                                        || card.courseTitle.toLowerCase().includes(qSearch)
                                        || card.moduleTitle.toLowerCase().includes(qSearch)
                                        || card.quizTitle.toLowerCase().includes(qSearch);

                                    const filteredCardAttempts = card.attempts.filter((a) => {
                                        const matchStudent = !qSearch || cardMetaMatch || (a.studentName || '').toLowerCase().includes(qSearch);
                                        const effectiveScore = a.teacherScore !== null && a.teacherScore !== undefined ? a.teacherScore : a.score;
                                        const isPassed = effectiveScore >= (a.passingScore || card.kkm || 75);
                                        const matchStatus = quizFilterStatus === 'all'
                                            || (quizFilterStatus === 'lulus' && isPassed)
                                            || (quizFilterStatus === 'belum' && !isPassed);
                                        return matchStudent && matchStatus;
                                    });

                                    if (qSearch && !cardMetaMatch && filteredCardAttempts.length === 0) return null;
                                    if (quizFilterStatus !== 'all' && filteredCardAttempts.length === 0) return null;

                                    return { ...card, filteredAttempts: filteredCardAttempts };
                                })
                                .filter(Boolean);

                            const totalAttemptsCount = classAttempts.length;
                            const avgScore = totalAttemptsCount > 0
                                ? Math.round(classAttempts.reduce((acc, a) => acc + (a.teacherScore ?? a.score ?? 0), 0) / totalAttemptsCount)
                                : 0;
                            const passedCount = classAttempts.filter((a) => (a.teacherScore ?? a.score ?? 0) >= (a.passingScore || 75)).length;
                            const failedCount = totalAttemptsCount - passedCount;

                            return (
                                <div className="space-y-6">
                                    <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                        <div>
                                            <div className="flex items-center gap-2.5 flex-wrap">
                                                <h1 className="text-2xl font-black text-slate-900 tracking-tight">Penilaian Kuis</h1>
                                                <span className="px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-700 border border-blue-200 text-xs font-extrabold">
                                                    {currentClassCode}
                                                </span>
                                            </div>
                                            <p className="text-xs text-slate-500 mt-1">
                                                Daftar kuis per <span className="font-bold text-slate-700">Pembelajaran</span> dan <span className="font-bold text-slate-700">Modul</span> beserta data siswa yang sudah mengerjakannya.
                                            </p>
                                        </div>
                                    </div>

                                    {/* KPI Ringkasan */}
                                    <div className="grid grid-cols-2 lg:grid-cols-4 gap-3.5">
                                        <div className="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-2xs">
                                            <p className="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Kuis Aktif</p>
                                            <p className="text-2xl font-black text-slate-900 mt-1">{allQuizCards.length}</p>
                                        </div>
                                        <div className="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-2xs">
                                            <p className="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Pengerjaan</p>
                                            <p className="text-2xl font-black text-blue-600 mt-1">{totalAttemptsCount}</p>
                                        </div>
                                        <div className="bg-white rounded-2xl border border-emerald-200/80 p-4 shadow-2xs">
                                            <p className="text-[11px] font-bold text-emerald-700 uppercase tracking-wider">Lulus KKM (≥ 75)</p>
                                            <p className="text-2xl font-black text-emerald-600 mt-1">{passedCount}</p>
                                        </div>
                                        <div className="bg-white rounded-2xl border border-rose-200/80 p-4 shadow-2xs">
                                            <p className="text-[11px] font-bold text-rose-700 uppercase tracking-wider">Rata-rata / Belum Lulus</p>
                                            <p className="text-2xl font-black text-slate-900 mt-1">
                                                {avgScore} <span className="text-xs font-bold text-rose-600">({failedCount} belum)</span>
                                            </p>
                                        </div>
                                    </div>

                                    {/* Filter Bar */}
                                    <div className="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-2xs grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                                        <div>
                                            <label className="block text-[11px] font-bold text-slate-500 mb-1">Cari Siswa / Kuis / Modul</label>
                                            <input
                                                type="text"
                                                value={quizAttemptSearch}
                                                onChange={(e) => setQuizAttemptSearch(e.target.value)}
                                                placeholder="Nama siswa, pembelajaran, atau kuis..."
                                                className="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500"
                                            />
                                        </div>
                                        <div>
                                            <label className="block text-[11px] font-bold text-slate-500 mb-1">Pembelajaran</label>
                                            <select
                                                value={quizFilterPembelajaran}
                                                onChange={(e) => {
                                                    setQuizFilterPembelajaran(e.target.value);
                                                    setQuizFilterModul('all');
                                                }}
                                                className="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                                            >
                                                <option value="all">Semua Pembelajaran</option>
                                                {pembelajaranOptions.map((p) => (
                                                    <option key={p} value={p}>{p}</option>
                                                ))}
                                            </select>
                                        </div>
                                        <div>
                                            <label className="block text-[11px] font-bold text-slate-500 mb-1">Modul</label>
                                            <select
                                                value={quizFilterModul}
                                                onChange={(e) => setQuizFilterModul(e.target.value)}
                                                className="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                                            >
                                                <option value="all">Semua Modul</option>
                                                {modulOptions.map((m) => (
                                                    <option key={m} value={m}>{m}</option>
                                                ))}
                                            </select>
                                        </div>
                                        <div>
                                            <label className="block text-[11px] font-bold text-slate-500 mb-1">Status Kelulusan</label>
                                            <select
                                                value={quizFilterStatus}
                                                onChange={(e) => setQuizFilterStatus(e.target.value)}
                                                className="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                                            >
                                                <option value="all">Semua Status</option>
                                                <option value="lulus">Lulus KKM</option>
                                                <option value="belum">Belum Lulus</option>
                                            </select>
                                        </div>
                                    </div>

                                    {/* Daftar Card Kuis per Pembelajaran & Modul */}
                                    {filteredCards.length === 0 ? (
                                        <div className="bg-white rounded-2xl border border-slate-200/80 shadow-sm py-14 px-6 text-center">
                                            <div className="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                                                <svg className="w-6 h-6" fill="none" stroke="currentColor" strokeWidth="1.8" viewBox="0 0 24 24">
                                                    <path strokeLinecap="round" strokeLinejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            </div>
                                            <p className="text-sm font-bold text-slate-800">Tidak ada kuis yang cocok dengan filter untuk kelas {currentClassCode}</p>
                                            <p className="text-xs text-slate-500 mt-1 max-w-md mx-auto">
                                                Tambahkan kuis pada menu Pembelajaran & Modul atau ubah filter pencarian di atas.
                                            </p>
                                        </div>
                                    ) : (
                                        <div className="space-y-5">
                                            {filteredCards.map((card) => {
                                                const cardAvg = card.filteredAttempts.length > 0
                                                    ? Math.round(card.filteredAttempts.reduce((acc, a) => acc + (a.teacherScore ?? a.score ?? 0), 0) / card.filteredAttempts.length)
                                                    : 0;
                                                const cardPassed = card.filteredAttempts.filter((a) => (a.teacherScore ?? a.score ?? 0) >= (a.passingScore || card.kkm || 75)).length;

                                                return (
                                                    <div key={card.key} className="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                                                        {/* Header Card: Pembelajaran + Modul + Judul Kuis */}
                                                        <div className="p-5 bg-slate-50/70 border-b border-slate-200/80 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                                                            <div className="space-y-1.5">
                                                                <div className="flex items-center gap-2 flex-wrap">
                                                                    <span className="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-blue-600 text-white text-[11px] font-extrabold shadow-2xs">
                                                                        <span>Pembelajaran:</span>
                                                                        <span>{card.courseTitle}</span>
                                                                    </span>
                                                                    <span className="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-700 border border-indigo-200 text-[11px] font-bold">
                                                                        <span>{card.moduleTitle}</span>
                                                                    </span>
                                                                    {card.isFinalExam && (
                                                                        <span className="px-2 py-0.5 rounded-md bg-amber-50 text-amber-700 border border-amber-200 text-[10px] font-extrabold">
                                                                            Ujian Akhir
                                                                        </span>
                                                                    )}
                                                                </div>
                                                                <h3 className="text-base font-black text-slate-900">{card.quizTitle}</h3>
                                                                <p className="text-[11px] text-slate-500 font-medium">
                                                                    KKM <span className="font-bold text-slate-700">{card.kkm}</span> · Status Pembelajaran: <span className="font-bold text-slate-700">{card.courseStatus}</span>
                                                                </p>
                                                            </div>

                                                            <div className="flex items-center gap-2.5 flex-wrap shrink-0">
                                                                <div className="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-center min-w-[90px]">
                                                                    <p className="text-[10px] font-bold text-slate-400 uppercase">Mengerjakan</p>
                                                                    <p className="text-sm font-black text-slate-900">{card.filteredAttempts.length} Siswa</p>
                                                                </div>
                                                                <div className="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-center min-w-[85px]">
                                                                    <p className="text-[10px] font-bold text-slate-400 uppercase">Rata-rata</p>
                                                                    <p className="text-sm font-black text-blue-600">{cardAvg}</p>
                                                                </div>
                                                                <div className="px-3.5 py-2 rounded-xl bg-emerald-50/70 border border-emerald-200 text-center min-w-[85px]">
                                                                    <p className="text-[10px] font-bold text-emerald-700 uppercase">Lulus KKM</p>
                                                                    <p className="text-sm font-black text-emerald-700">{cardPassed}</p>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        {/* Isi Card: Data Siswa yang Sudah Mengerjakan */}
                                                        {card.filteredAttempts.length === 0 ? (
                                                            <div className="py-7 px-5 text-center text-xs text-slate-500">
                                                                Belum ada siswa di kelas <span className="font-bold text-slate-700">{currentClassCode}</span> yang mengerjakan kuis ini.
                                                            </div>
                                                        ) : (
                                                            <div className="overflow-x-auto">
                                                                <table className="w-full text-left border-collapse">
                                                                    <thead>
                                                                        <tr className="bg-white border-b border-slate-200 text-slate-500 text-[11px] uppercase tracking-wider font-extrabold">
                                                                            <th className="py-3 px-5">Nama Siswa</th>
                                                                            <th className="py-3 px-4 text-center">Benar / Soal</th>
                                                                            <th className="py-3 px-4 text-center">Nilai</th>
                                                                            <th className="py-3 px-4 text-center">Status</th>
                                                                            <th className="py-3 px-4">Waktu Mengerjakan</th>
                                                                            <th className="py-3 px-5 text-right">Aksi</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody className="divide-y divide-slate-100 text-xs">
                                                                        {card.filteredAttempts.map((a) => {
                                                                            const effectiveScore = a.teacherScore !== null && a.teacherScore !== undefined ? a.teacherScore : a.score;
                                                                            const isPassed = effectiveScore >= (a.passingScore || card.kkm || 75);
                                                                            return (
                                                                                <tr key={a.id} className="hover:bg-slate-50/70 transition">
                                                                                    <td className="py-3.5 px-5 font-bold text-slate-900">
                                                                                        {a.studentName}
                                                                                    </td>
                                                                                    <td className="py-3.5 px-4 text-center font-semibold text-slate-700">
                                                                                        {a.correctCount} / {a.totalQuestions}
                                                                                    </td>
                                                                                    <td className="py-3.5 px-4 text-center">
                                                                                        <span className={`inline-block px-2.5 py-1 rounded-lg font-extrabold text-sm ${isPassed ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700'
                                                                                            }`}>
                                                                                            {effectiveScore}
                                                                                        </span>
                                                                                        {a.teacherScore !== null && a.teacherScore !== undefined && (
                                                                                            <span className="block text-[10px] text-slate-400 font-semibold mt-0.5">Dinilai Guru</span>
                                                                                        )}
                                                                                    </td>
                                                                                    <td className="py-3.5 px-4 text-center">
                                                                                        <span className={`inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-bold border ${isPassed
                                                                                            ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
                                                                                            : 'bg-rose-50 text-rose-700 border-rose-200'
                                                                                            }`}>
                                                                                            {isPassed ? 'Lulus' : 'Belum Lulus'}
                                                                                        </span>
                                                                                    </td>
                                                                                    <td className="py-3.5 px-4 text-slate-500 text-[11px] whitespace-nowrap">
                                                                                        {a.submittedAt}
                                                                                    </td>
                                                                                    <td className="py-3.5 px-5 text-right">
                                                                                        <button
                                                                                            type="button"
                                                                                            onClick={() => openQuizAttemptDetail(a)}
                                                                                            className="px-3 py-1.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs cursor-pointer shadow-2xs"
                                                                                        >
                                                                                            Detail & Nilai
                                                                                        </button>
                                                                                    </td>
                                                                                </tr>
                                                                            );
                                                                        })}
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        )}
                                                    </div>
                                                );
                                            })}
                                        </div>
                                    )}

                                    {/* Card Kuis Uraian / Jawaban Siswa dari Database (quiz_answers) */}
                                    {(() => {
                                        const classEssayRows = quizEssayAnswers.filter((row) => {
                                            const matchClass = row.className === currentClassCode;
                                            const matchSearch = !qSearch
                                                || (row.studentName || '').toLowerCase().includes(qSearch)
                                                || (row.quizTitle || '').toLowerCase().includes(qSearch)
                                                || (row.questionText || '').toLowerCase().includes(qSearch);
                                            return matchClass && matchSearch;
                                        });
                                        if (classEssayRows.length === 0) return null;
                                        return (
                                            <div className="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                                                <div className="p-5 bg-slate-50/70 border-b border-slate-200/80 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                                    <div>
                                                        <div className="flex items-center gap-2 flex-wrap mb-1">
                                                            <span className="inline-flex items-center px-2.5 py-1 rounded-lg bg-purple-600 text-white text-[11px] font-extrabold">
                                                                Kuis Uraian (Database)
                                                            </span>
                                                            <span className="inline-flex items-center px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-[11px] font-bold">
                                                                {currentClassCode}
                                                            </span>
                                                        </div>
                                                        <h3 className="text-base font-black text-slate-900">Jawaban Kuis Uraian Siswa</h3>
                                                    </div>
                                                    <div className="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-center">
                                                        <p className="text-[10px] font-bold text-slate-400 uppercase">Total Jawaban</p>
                                                        <p className="text-sm font-black text-slate-900">{classEssayRows.length} Data</p>
                                                    </div>
                                                </div>
                                                <div className="overflow-x-auto">
                                                    <table className="w-full text-left border-collapse">
                                                        <thead>
                                                            <tr className="bg-white border-b border-slate-200 text-slate-500 text-[11px] uppercase tracking-wider font-extrabold">
                                                                <th className="py-3 px-5">Nama Siswa</th>
                                                                <th className="py-3 px-4">Kuis</th>
                                                                <th className="py-3 px-4 text-center">Skor</th>
                                                                <th className="py-3 px-4">Keaslian</th>
                                                                <th className="py-3 px-4">Waktu Mengerjakan</th>
                                                                <th className="py-3 px-5 text-right">Aksi</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody className="divide-y divide-slate-100 text-xs">
                                                            {classEssayRows.map((row) => {
                                                                const scoreVal = row.finalScore !== null && row.finalScore !== undefined ? row.finalScore : row.autoScore;
                                                                return (
                                                                    <tr key={row.id} className="hover:bg-slate-50/70 transition">
                                                                        <td className="py-3.5 px-5 font-bold text-slate-900">{row.studentName}</td>
                                                                        <td className="py-3.5 px-4 font-semibold text-slate-700">{row.quizTitle}</td>
                                                                        <td className="py-3.5 px-4 text-center">
                                                                            <span className="inline-block px-2.5 py-1 rounded-lg bg-slate-900 text-white font-extrabold">
                                                                                {scoreVal}
                                                                            </span>
                                                                        </td>
                                                                        <td className="py-3.5 px-4">
                                                                            {row.isAiGenerated ? (
                                                                                <span className="inline-flex px-2 py-0.5 rounded-md bg-rose-50 text-rose-700 border border-rose-200 text-[11px] font-bold">
                                                                                    Terindikasi AI ({row.aiConfidence}%)
                                                                                </span>
                                                                            ) : (
                                                                                <span className="inline-flex px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-bold">
                                                                                    Asli Siswa
                                                                                </span>
                                                                            )}
                                                                        </td>
                                                                        <td className="py-3.5 px-4 text-slate-500 text-[11px] whitespace-nowrap">{row.submittedAt}</td>
                                                                        <td className="py-3.5 px-5 text-right">
                                                                            <button
                                                                                type="button"
                                                                                onClick={() => openEssayAnswerDetail(row)}
                                                                                className="px-3 py-1.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs cursor-pointer shadow-2xs"
                                                                            >
                                                                                Detail & Nilai
                                                                            </button>
                                                                        </td>
                                                                    </tr>
                                                                );
                                                            })}
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        );
                                    })()}
                                </div>
                            );
                        })()}

                        {/* ================= TAB: PRESENSI SISWA DALAM KELAS ================= */}
                        {classActiveMenu === 'presensi' && (() => {
                            const currentClassCode = selectedClass?.code || 'X RPL 1';
                            const classStudents = (Array.isArray(window.__DB_STUDENTS__) ? window.__DB_STUDENTS__ : []).filter(
                                (s) => s.class_name === currentClassCode
                            );
                            const recordKey = `${currentClassCode}__${classPresensiDate}__${classPresensiSession}`;
                            const currentRows = classPresensiRecords[recordKey] || classStudents.map((s) => ({
                                user_id: s.user_id,
                                nis: s.nis || s.username || String(s.user_id),
                                name: s.name,
                                status: '',
                                note: ''
                            }));
                            const isSaved = Boolean(classPresensiSavedKeys[recordKey]);
                            const filteredRows = currentRows.filter((row) =>
                                row.name.toLowerCase().includes(classPresensiSearch.toLowerCase()) ||
                                row.nis.toLowerCase().includes(classPresensiSearch.toLowerCase())
                            );

                            const updateStudentRow = (nis, patch) => {
                                setClassPresensiRecords((prev) => {
                                    const base = prev[recordKey] || classStudents.map((s) => ({
                                        user_id: s.user_id,
                                        nis: s.nis || s.username || String(s.user_id),
                                        name: s.name,
                                        status: '',
                                        note: ''
                                    }));
                                    return {
                                        ...prev,
                                        [recordKey]: base.map((r) => (r.nis === nis ? { ...r, ...patch } : r))
                                    };
                                });
                            };

                            const markAllHadir = () => {
                                setClassPresensiRecords((prev) => {
                                    const base = prev[recordKey] || classStudents.map((s) => ({
                                        user_id: s.user_id,
                                        nis: s.nis || s.username || String(s.user_id),
                                        name: s.name,
                                        status: '',
                                        note: ''
                                    }));
                                    return {
                                        ...prev,
                                        [recordKey]: base.map((r) => ({ ...r, status: 'Hadir' }))
                                    };
                                });
                            };

                            const saveClassPresensi = async (e) => {
                                e.preventDefault();
                                if (currentRows.some((r) => !r.status)) {
                                    showScheduleToast('Mohon pilih status kehadiran untuk semua siswa terlebih dahulu (atau klik Hadir Semua).');
                                    return;
                                }
                                setClassPresensiRecords((prev) => ({
                                    ...prev,
                                    [recordKey]: currentRows
                                }));
                                const hadirCount = currentRows.filter((r) => r.status === 'Hadir').length;
                                const validRecords = currentRows
                                    .filter((r) => Number(r.user_id) > 0)
                                    .map((r) => ({
                                        student_user_id: Number(r.user_id),
                                        status: String(r.status || 'Hadir').toLowerCase(),
                                        note: r.note || ''
                                    }));

                                if (validRecords.length > 0) {
                                    try {
                                        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                                        const res = await fetch('/guru/presensi/simpan', {
                                            method: 'POST',
                                            headers: {
                                                'Content-Type': 'application/json',
                                                'Accept': 'application/json',
                                                'X-CSRF-TOKEN': csrfToken
                                            },
                                            body: JSON.stringify({
                                                source_type: 'guru_mapel',
                                                attendance_date: classPresensiDate,
                                                class_name: currentClassCode,
                                                subject_name: selectedClass?.name || '',
                                                session_label: classPresensiSession,
                                                records: validRecords
                                            })
                                        });
                                        const json = await res.json();
                                        if (!res.ok || !json.success) {
                                            showScheduleToast(json.message || 'Gagal menyimpan presensi ke database.');
                                            return;
                                        }
                                    } catch (err) {
                                        showScheduleToast('Terjadi kesalahan jaringan saat menyimpan presensi.');
                                        return;
                                    }
                                }

                                setClassPresensiSavedKeys((prev) => ({
                                    ...prev,
                                    [recordKey]: true
                                }));
                                showScheduleToast(`Presensi ${currentClassCode} (${classPresensiSession}) tersimpan: ${hadirCount}/${currentRows.length} siswa hadir.`);
                            };

                            const hadirCount = currentRows.filter((r) => r.status === 'Hadir').length;
                            const izinCount = currentRows.filter((r) => r.status === 'Izin').length;
                            const sakitCount = currentRows.filter((r) => r.status === 'Sakit').length;
                            const alpaCount = currentRows.filter((r) => r.status === 'Alpa').length;

                            return (
                                <form onSubmit={saveClassPresensi} className="space-y-6">
                                    {/* Header */}
                                    <div className="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                                        <div>
                                            <div className="flex items-center gap-2.5 flex-wrap">
                                                <h1 className="text-2xl font-black text-slate-900 tracking-tight">
                                                    Presensi Siswa — {currentClassCode}
                                                </h1>
                                                {isSaved && (
                                                    <span className="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-bold">
                                                        Tersimpan
                                                    </span>
                                                )}
                                            </div>
                                            <p className="text-xs text-slate-500 mt-1">
                                                Catat kehadiran siswa untuk kelas {currentClassCode} ({selectedClass?.name || 'Mata Pelajaran'}).
                                            </p>
                                        </div>

                                        <div className="flex items-center gap-2.5 flex-wrap">
                                            <input
                                                type="date"
                                                value={classPresensiDate}
                                                onChange={(e) => setClassPresensiDate(e.target.value)}
                                                className="bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs font-semibold text-slate-700 focus:outline-none focus:border-blue-500"
                                            />
                                            <select
                                                value={classPresensiSession}
                                                onChange={(e) => setClassPresensiSession(e.target.value)}
                                                className="bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs font-semibold text-slate-700 focus:outline-none focus:border-blue-500"
                                            >
                                                {Array.from({ length: 8 }, (_, idx) => `Pertemuan ${idx + 1}`).map((p) => (
                                                    <option key={p} value={p}>{p}</option>
                                                ))}
                                            </select>
                                            <button
                                                type="button"
                                                onClick={markAllHadir}
                                                className="px-3.5 py-2 rounded-xl border border-emerald-200 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-bold transition cursor-pointer"
                                            >
                                                Hadir Semua
                                            </button>
                                            <button
                                                type="submit"
                                                className="px-5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition shadow-xs cursor-pointer"
                                            >
                                                Simpan Presensi
                                            </button>
                                        </div>
                                    </div>

                                    {/* Summary & Search */}
                                    <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                        <div className="flex items-center gap-2 flex-wrap text-xs">
                                            <span className="px-3 py-1.5 rounded-xl bg-white border border-slate-200 text-slate-700 font-bold tabular-nums">
                                                Total: {currentRows.length}
                                            </span>
                                            <span className="px-3 py-1.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 font-bold tabular-nums">
                                                Hadir: {hadirCount}
                                            </span>
                                            <span className="px-3 py-1.5 rounded-xl bg-blue-50 border border-blue-200 text-blue-700 font-bold tabular-nums">
                                                Izin: {izinCount}
                                            </span>
                                            <span className="px-3 py-1.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-700 font-bold tabular-nums">
                                                Sakit: {sakitCount}
                                            </span>
                                            <span className="px-3 py-1.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 font-bold tabular-nums">
                                                Alpa: {alpaCount}
                                            </span>
                                        </div>

                                        <div className="relative w-full sm:w-64">
                                            <div className="absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none">
                                                <Icons.Search className="w-3.5 h-3.5 text-slate-400" />
                                            </div>
                                            <input
                                                type="text"
                                                value={classPresensiSearch}
                                                onChange={(e) => setClassPresensiSearch(e.target.value)}
                                                placeholder="Cari nama atau NIS siswa..."
                                                className="w-full pl-9 pr-3.5 py-2 bg-white border border-slate-200 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:border-blue-500"
                                            />
                                        </div>
                                    </div>

                                    {/* Student List */}
                                    <div className="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden divide-y divide-slate-100">
                                        {filteredRows.length > 0 ? filteredRows.map((student, idx) => (
                                            <div key={student.nis} className="p-4 sm:px-6 flex flex-col lg:flex-row lg:items-center justify-between gap-4 hover:bg-slate-50/60 transition-colors">
                                                <div className="min-w-0 flex-1">
                                                    <p className="text-sm font-bold text-slate-900 truncate">
                                                        {idx + 1}. {student.name}
                                                    </p>
                                                    <p className="text-xs text-slate-400 font-mono mt-0.5">NIS: {student.nis}</p>
                                                </div>

                                                <div className="flex flex-col sm:flex-row sm:items-center gap-3 shrink-0">
                                                    <div className="flex items-center gap-1.5">
                                                        {['Hadir', 'Izin', 'Sakit', 'Alpa'].map((st) => {
                                                            const active = student.status === st;
                                                            const colorCls = active
                                                                ? st === 'Hadir'
                                                                    ? 'bg-emerald-600 text-white border-emerald-600'
                                                                    : st === 'Izin'
                                                                        ? 'bg-blue-600 text-white border-blue-600'
                                                                        : st === 'Sakit'
                                                                            ? 'bg-amber-500 text-white border-amber-500'
                                                                            : 'bg-rose-600 text-white border-rose-600'
                                                                : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50';
                                                            return (
                                                                <button
                                                                    key={st}
                                                                    type="button"
                                                                    onClick={() => updateStudentRow(student.nis, { status: st })}
                                                                    className={`px-3 py-1.5 rounded-lg border text-xs font-bold transition cursor-pointer ${colorCls}`}
                                                                >
                                                                    {st}
                                                                </button>
                                                            );
                                                        })}
                                                    </div>

                                                    <input
                                                        type="text"
                                                        value={student.note || ''}
                                                        onChange={(e) => updateStudentRow(student.nis, { note: e.target.value })}
                                                        placeholder="Catatan (opsional)..."
                                                        className="w-full sm:w-44 bg-slate-50 border border-slate-200 rounded-lg px-3 py-1.5 text-xs text-slate-700 placeholder-slate-400 focus:outline-none focus:border-blue-500 focus:bg-white"
                                                    />
                                                </div>
                                            </div>
                                        )) : (
                                            <div className="p-8 text-center text-xs text-slate-500">
                                                {classStudents.length === 0
                                                    ? `Belum ada siswa terdaftar untuk kelas ${currentClassCode} di database.`
                                                    : `Tidak ada siswa yang cocok dengan pencarian "${classPresensiSearch}".`}
                                            </div>
                                        )}
                                    </div>
                                </form>
                            );
                        })()}

                        {/* ================= TAB 4: JADWAL MENGAJAR (LOGISTICS) ================= */}
                        {classActiveMenu === 'jadwal' && (() => {
                            const currentClassCode = selectedClass?.code || 'X RPL 1';
                            const classSchedules = scheduleList
                                .filter((s) => s.classCode === currentClassCode)
                                .sort((a, b) => (dayOrder[a.day] || 99) - (dayOrder[b.day] || 99));

                            return (
                                <div className="space-y-6">
                                    <div className="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                        <div>
                                            <h1 className="text-2xl font-black text-slate-900 tracking-tight">
                                                Jadwal Mengajar — {currentClassCode}
                                            </h1>
                                            <p className="text-xs text-slate-500 mt-1">
                                                Jadwal tatap muka khusus kelas {currentClassCode} ({selectedClass?.name || 'Mata Pelajaran'}).
                                            </p>
                                        </div>
                                        <button
                                            type="button"
                                            onClick={() => openSubstituteModal(classSchedules[0] || scheduleList[0])}
                                            className="px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold text-slate-700 transition cursor-pointer self-start sm:self-auto"
                                        >
                                            Ajukan Jadwal Pengganti
                                        </button>
                                    </div>

                                    {classSchedules.length > 0 ? (
                                        <div className="flex flex-col gap-4">
                                            {classSchedules.map((item) => (
                                                <div
                                                    key={item.id}
                                                    className="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition-all flex flex-col md:flex-row md:items-center justify-between gap-4"
                                                >
                                                    <div className="flex items-center gap-5">
                                                        <div className="bg-blue-50 text-blue-600 font-extrabold text-sm px-6 py-2.5 rounded-xl border border-blue-100 text-center min-w-[100px] shrink-0">
                                                            {item.day}
                                                        </div>
                                                        <div>
                                                            <h3 className="font-bold text-lg text-slate-900 leading-tight">
                                                                {selectedClass?.name || item.subjectName}
                                                            </h3>
                                                            <p className="text-sm text-slate-500 mt-1 font-medium">
                                                                {item.classCode} · {item.room} · {item.time}
                                                            </p>
                                                        </div>
                                                    </div>
                                                    <div className="flex items-center gap-3 self-end md:self-auto shrink-0">
                                                        <button
                                                            type="button"
                                                            onClick={() => openSubstituteModal(item)}
                                                            className="px-4 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-xs font-bold text-slate-700 transition cursor-pointer shadow-2xs"
                                                        >
                                                            Ajukan Jadwal Pengganti
                                                        </button>
                                                        <button
                                                            type="button"
                                                            onClick={() => setClassActiveMenu('pembelajaran')}
                                                            className="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition shadow-sm shadow-blue-500/20 cursor-pointer"
                                                        >
                                                            Buka Pembelajaran
                                                        </button>
                                                    </div>
                                                </div>
                                            ))}
                                        </div>
                                    ) : (
                                        <div className="bg-white rounded-2xl p-8 border border-slate-200 text-center space-y-2">
                                            <p className="text-sm font-bold text-slate-800">
                                                Belum ada jadwal khusus untuk kelas {currentClassCode}.
                                            </p>
                                            <p className="text-xs text-slate-500">
                                                Jadwal kelas {currentClassCode} akan muncul di sini setelah ditambahkan ke kalender akademik.
                                            </p>
                                        </div>
                                    )}
                                </div>
                            );
                        })()}

                        {/* ================= TAB 5: BANK SOAL ================= */}
                        {classActiveMenu === 'bank_soal' && (
                            <div className="space-y-6">
                                <div className="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                    <div>
                                        <h1 className="text-2xl font-black text-slate-900 tracking-tight">Bank Soal</h1>
                                        <p className="text-xs text-slate-500 mt-1">
                                            Simpan soal sekali, pakai ulang di kuis kelas mana pun.
                                        </p>
                                    </div>

                                    <button
                                        type="button"
                                        className="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition shadow-xs cursor-pointer self-start sm:self-center"
                                    >
                                        <Icons.Plus className="w-4 h-4 text-white" />
                                        <span>Buat Soal Baru</span>
                                    </button>
                                </div>

                                <div className="flex flex-col gap-4">
                                    {/* Card 1 */}
                                    <div className="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition-all flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                        <div>
                                            <h3 className="font-bold text-lg text-slate-900 leading-tight">
                                                Kuis Modul 1: HTML5 & Struktur Semantik
                                            </h3>
                                            <p className="text-sm text-slate-500 mt-1 font-medium">
                                                5 soal · Pilihan ganda · Dipakai di 2 kelas
                                            </p>
                                        </div>

                                        <div className="flex items-center gap-2.5 self-end sm:self-auto shrink-0">
                                            <button type="button" className="px-4 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-xs font-bold text-slate-700 transition cursor-pointer shadow-2xs">
                                                Edit
                                            </button>
                                            <button type="button" className="px-4 py-2 rounded-xl border border-blue-200 text-blue-600 hover:bg-blue-50 text-xs font-bold transition cursor-pointer">
                                                Pakai di Kelas Lain
                                            </button>
                                            <button type="button" onClick={() => { setClassActiveMenu('pembelajaran'); setKuisEditorState('edit_kuis'); }} className="px-5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition shadow-sm shadow-blue-500/20 cursor-pointer">
                                                Jadikan Kuis
                                            </button>
                                        </div>
                                    </div>

                                    {/* Card 2 */}
                                    <div className="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition-all flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                        <div>
                                            <h3 className="font-bold text-lg text-slate-900 leading-tight">
                                                Kuis Modul 2: CSS Flexbox
                                            </h3>
                                            <p className="text-sm text-slate-500 mt-1 font-medium">
                                                [JML] soal · Pilihan ganda · Dipakai di 1 kelas
                                            </p>
                                        </div>

                                        <div className="flex items-center gap-2.5 self-end sm:self-auto shrink-0">
                                            <button type="button" className="px-4 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-xs font-bold text-slate-700 transition cursor-pointer shadow-2xs">
                                                Edit
                                            </button>
                                            <button type="button" className="px-4 py-2 rounded-xl border border-blue-200 text-blue-600 hover:bg-blue-50 text-xs font-bold transition cursor-pointer">
                                                Pakai di Kelas Lain
                                            </button>
                                            <button type="button" onClick={() => { setClassActiveMenu('pembelajaran'); setKuisEditorState('edit_kuis'); }} className="px-5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition shadow-sm shadow-blue-500/20 cursor-pointer">
                                                Jadikan Kuis
                                            </button>
                                        </div>
                                    </div>

                                    {/* Card 3 */}
                                    <div className="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition-all flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                        <div>
                                            <h3 className="font-bold text-lg text-slate-900 leading-tight">
                                                Ulangan Tengah Semester
                                            </h3>
                                            <p className="text-sm text-slate-500 mt-1 font-medium">
                                                [JML] soal · Pilihan ganda & esai · Belum dipakai
                                            </p>
                                        </div>

                                        <div className="flex items-center gap-2.5 self-end sm:self-auto shrink-0">
                                            <button type="button" className="px-4 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-xs font-bold text-slate-700 transition cursor-pointer shadow-2xs">
                                                Edit
                                            </button>
                                            <button type="button" className="px-4 py-2 rounded-xl border border-blue-200 text-blue-600 hover:bg-blue-50 text-xs font-bold transition cursor-pointer">
                                                Pakai di Kelas Lain
                                            </button>
                                            <button type="button" onClick={() => { setClassActiveMenu('pembelajaran'); setKuisEditorState('edit_kuis'); }} className="px-5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition shadow-sm shadow-blue-500/20 cursor-pointer">
                                                Jadikan Kuis
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        )}

                        {/* ================= TAB 6: PENGATURAN KELAS ================= */}
                        {classActiveMenu === 'pengaturan' && (
                            <div className="space-y-6">
                                <div className="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
                                    <h1 className="text-2xl font-black text-slate-900 tracking-tight">Pengaturan Kelas</h1>
                                    <p className="text-xs text-slate-500 mt-1">
                                        Atur penilaian dan aturan belajar untuk kelas ini.
                                    </p>
                                </div>

                                <form
                                    onSubmit={(e) => {
                                        e.preventDefault();
                                        setSettingsSavedAlert(true);
                                        setTimeout(() => setSettingsSavedAlert(false), 3000);
                                    }}
                                    className="bg-white p-8 rounded-2xl border border-slate-200 flex flex-col gap-6 max-w-3xl shadow-sm"
                                >
                                    {settingsSavedAlert && (
                                        <div className="p-3.5 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold rounded-xl flex items-center gap-2">
                                            <span className="w-2 h-2 rounded-full bg-emerald-500"></span>
                                            <span>Perubahan pengaturan kelas berhasil disimpan!</span>
                                        </div>
                                    )}

                                    <div>
                                        <label className="block text-xs font-bold text-slate-700 mb-1.5">
                                            Nama kelas
                                        </label>
                                        <input
                                            type="text"
                                            value={settingsClassName}
                                            onChange={(e) => setSettingsClassName(e.target.value)}
                                            className="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-900 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                                        />
                                    </div>

                                    <div>
                                        <label className="block text-xs font-bold text-slate-700 mb-1.5">
                                            Batas nilai lulus (KKM)
                                        </label>
                                        <input
                                            type="number"
                                            value={settingsKkm}
                                            onChange={(e) => setSettingsKkm(e.target.value)}
                                            className="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-900 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                                        />
                                    </div>

                                    <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <div>
                                            <label className="block text-xs font-bold text-slate-700 mb-1.5">
                                                Bobot tugas (%)
                                            </label>
                                            <input
                                                type="number"
                                                value={settingsTugasWeight}
                                                onChange={(e) => setSettingsTugasWeight(e.target.value)}
                                                className="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-900 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                                            />
                                        </div>
                                        <div>
                                            <label className="block text-xs font-bold text-slate-700 mb-1.5">
                                                Bobot kuis (%)
                                            </label>
                                            <input
                                                type="number"
                                                value={settingsKuisWeight}
                                                onChange={(e) => setSettingsKuisWeight(e.target.value)}
                                                className="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-900 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                                            />
                                        </div>
                                    </div>

                                    {/* Checkbox List */}
                                    <div className="space-y-3 pt-2">
                                        <label className="flex items-center gap-3 p-3.5 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer transition">
                                            <input
                                                type="checkbox"
                                                checked={settingsLockSeq}
                                                onChange={(e) => setSettingsLockSeq(e.target.checked)}
                                                className="w-4 h-4 rounded text-blue-600 focus:ring-blue-500"
                                            />
                                            <span className="text-xs font-bold text-slate-800">
                                                Kunci modul berurutan (materi berikutnya terbuka setelah selesai)
                                            </span>
                                        </label>

                                        <label className="flex items-center gap-3 p-3.5 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer transition">
                                            <input
                                                type="checkbox"
                                                checked={settingsShowDiscussion}
                                                onChange={(e) => setSettingsShowDiscussion(e.target.checked)}
                                                className="w-4 h-4 rounded text-blue-600 focus:ring-blue-500"
                                            />
                                            <span className="text-xs font-bold text-slate-800">
                                                Tampilkan pembahasan jawaban setelah kuis selesai
                                            </span>
                                        </label>

                                        <label className="flex items-center gap-3 p-3.5 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer transition">
                                            <input
                                                type="checkbox"
                                                checked={settingsAllowRetake}
                                                onChange={(e) => setSettingsAllowRetake(e.target.checked)}
                                                className="w-4 h-4 rounded text-blue-600 focus:ring-blue-500"
                                            />
                                            <span className="text-xs font-bold text-slate-800">
                                                Izinkan siswa mengulang kuis
                                            </span>
                                        </label>
                                    </div>

                                    <div className="pt-2">
                                        <button
                                            type="submit"
                                            className="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl transition shadow-sm shadow-blue-500/20 cursor-pointer"
                                        >
                                            Simpan Perubahan
                                        </button>
                                    </div>
                                </form>
                            </div>
                        )}

                    </div>
                ) : currentView === 'schedule' ? (
                    /* ================= VIEW 3: JADWAL MENGAJAR GURU (FULL INTEGRATED) ================= */
                    <div className="max-w-6xl mx-auto space-y-6">

                        {/* 1. Breadcrumbs & Title Area */}
                        <div className="flex flex-col gap-2">
                            <nav className="text-xs text-slate-500 flex items-center gap-1.5 flex-wrap">
                                <button onClick={handleBackToDashboard} className="hover:text-slate-700 cursor-pointer">Portal Guru</button>
                                <span className="text-slate-300">/</span>
                                <span className="hover:text-slate-700 cursor-pointer">Kalender Akademik</span>
                                <span className="text-slate-300">/</span>
                                <span className="font-bold text-blue-600">Jadwal Mengajar Semester Genap 2024/2025</span>
                            </nav>

                            <div className="flex flex-col md:flex-row md:items-center justify-between gap-4 mt-1">
                                <div>
                                    <div className="flex items-center gap-3 flex-wrap">
                                        <h1 className="text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight">
                                            Jadwal Mengajar Guru
                                        </h1>
                                        <span className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span className="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                            Minggu Ke-8 Berjalan
                                        </span>
                                    </div>
                                    <p className="text-xs sm:text-sm text-slate-500 mt-1.5 max-w-2xl">
                                        Pantau agenda tatap muka mingguan, alokasi laboratorium praktikum, serta koordinasi bimbingan UKK & sertifikasi.
                                    </p>
                                </div>

                                <div className="flex items-center gap-2.5 shrink-0 flex-wrap">
                                    <button
                                        type="button"
                                        onClick={() => openSubstituteModal(null)}
                                        className="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition shadow-xs cursor-pointer"
                                    >
                                        <span>Ajukan Jadwal Pengganti</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        {/* 2. Jadwal Hari Ini Banner */}
                        {(() => {
                            const todaySchedules = scheduleList.filter(item => item.day === todayDayName);
                            const todayDateLabel = new Date().toLocaleDateString('id-ID', {
                                weekday: 'long',
                                day: 'numeric',
                                month: 'long',
                                year: 'numeric'
                            });

                            if (todaySchedules.length === 0) {
                                return (
                                    <div className="bg-gradient-to-r from-slate-50 via-white to-blue-50/50 border border-slate-200/90 text-slate-900 rounded-2xl p-5 sm:p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-5 shadow-2xs">
                                        <div className="space-y-1.5 max-w-3xl">
                                            <div className="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-700 border border-slate-200 text-[11px] font-bold tracking-wide uppercase">
                                                <Icons.Calendar className="w-3.5 h-3.5 text-slate-500" />
                                                <span>Jadwal Hari Ini • {todayDateLabel}</span>
                                            </div>
                                            <h3 className="text-base md:text-lg font-bold tracking-tight text-slate-900">
                                                Tidak Ada Jadwal Tatap Muka Hari {todayDayName}
                                            </h3>
                                            <p className="text-xs md:text-sm text-slate-600 leading-relaxed">
                                                Tidak ada sesi kelas terjadwal untuk hari ini. Anda dapat meninjau jadwal mingguan atau menyiapkan materi ajar.
                                            </p>
                                        </div>
                                        <div className="flex items-center gap-2.5 shrink-0 flex-wrap">
                                            <button
                                                type="button"
                                                onClick={() => setSelectedDay('Semua')}
                                                className="px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition shadow-xs cursor-pointer"
                                            >
                                                Lihat Semua Jadwal
                                            </button>
                                        </div>
                                    </div>
                                );
                            }

                            return (
                                <div className="bg-gradient-to-r from-blue-50/90 via-white to-indigo-50/70 border border-blue-200/80 text-slate-900 rounded-2xl p-5 sm:p-6 space-y-4 shadow-2xs">
                                    <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                        <div className="flex items-center gap-2 flex-wrap">
                                            <div className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-600 text-white text-[11px] font-bold tracking-wide uppercase shadow-2xs">
                                                <Icons.Calendar className="w-3.5 h-3.5 text-white" />
                                                <span>Jadwal Hari Ini • {todayDateLabel}</span>
                                            </div>
                                            <span className="inline-flex items-center px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-bold">
                                                {todaySchedules.length} Sesi Terjadwal
                                            </span>
                                        </div>
                                    </div>

                                    <div className="grid grid-cols-1 gap-3">
                                        {todaySchedules.map((item) => (
                                            <div
                                                key={`today-${item.id}`}
                                                className="bg-white/95 rounded-xl p-4 border border-blue-100 flex flex-col lg:flex-row lg:items-center justify-between gap-4 shadow-2xs"
                                            >
                                                <div className="flex flex-col sm:flex-row sm:items-center gap-3 min-w-0">
                                                    <div className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-100 text-slate-800 text-xs font-bold tabular-nums whitespace-nowrap self-start sm:self-auto">
                                                        <Icons.Clock className="w-3.5 h-3.5 text-blue-600" />
                                                        <span>{item.time}</span>
                                                    </div>
                                                    <div className="min-w-0 space-y-1">
                                                        <div className="flex items-center gap-2 flex-wrap">
                                                            <span className={`px-2.5 py-0.5 rounded-md text-[11px] font-extrabold ${item.badgeBg}`}>
                                                                {item.classCode}
                                                            </span>
                                                            <span className="text-xs font-bold text-blue-700 bg-blue-50 px-2 py-0.5 rounded-md">
                                                                {item.sessionName}
                                                            </span>
                                                        </div>
                                                        <h3 className="text-sm sm:text-base font-bold text-slate-900 truncate">
                                                            {item.major}
                                                        </h3>
                                                        <p className="text-xs text-slate-500 inline-flex items-center gap-1.5 truncate">
                                                            <Icons.MapPin className="w-3.5 h-3.5 text-slate-400 shrink-0" />
                                                            <span>{item.room}</span>
                                                        </p>
                                                    </div>
                                                </div>

                                                <div className="flex items-center gap-2 shrink-0 flex-wrap">
                                                    <button
                                                        type="button"
                                                        onClick={() => openSubstituteModal(item)}
                                                        className="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition shadow-xs cursor-pointer"
                                                    >
                                                        {item.secondaryBtnText}
                                                    </button>
                                                </div>
                                            </div>
                                        ))}
                                    </div>
                                </div>
                            );
                        })()}

                        {/* 3. Stats Grid (Dinamis Sesuai Data Jadwal & Aksi Guru) */}
                        {(() => {
                            const totalJp = scheduleList.reduce((sum, s) => sum + (parseInt(s.duration, 10) || 0), 0);
                            const todaySessions = scheduleList.filter((s) => s.day === todayDayName);
                            const savedPresensiCount = Object.keys(attendanceRecords).length;
                            const substituteCount = Object.keys(substituteRequests).length;
                            const uniqueClassesCount = new Set(scheduleList.map((s) => s.classCode)).size;

                            return (
                                <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                                    <div className="bg-white rounded-2xl p-5 border border-slate-200/80 flex flex-col justify-between gap-3 shadow-2xs">
                                        <div className="flex items-center justify-between">
                                            <span className="text-[10px] font-bold uppercase tracking-wider text-slate-400">BEBAN MENGAJAR</span>
                                            <div className="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                                                <Icons.Clock className="w-4 h-4 text-blue-600" />
                                            </div>
                                        </div>
                                        <p className="text-2xl font-extrabold text-slate-900 tracking-tight tabular-nums">
                                            {totalJp} <span className="text-xs font-semibold text-slate-500">JP / Minggu</span>
                                        </p>
                                        <div className="flex items-center justify-between text-[11px] text-slate-500 pt-2 border-t border-slate-100">
                                            <span>Total Kelas</span>
                                            <span className="font-semibold text-slate-700 tabular-nums">{uniqueClassesCount} Kelas • {scheduleList.length} Sesi</span>
                                        </div>
                                    </div>

                                    <div className="bg-white rounded-2xl p-5 border border-slate-200/80 flex flex-col justify-between gap-3 shadow-2xs">
                                        <div className="flex items-center justify-between">
                                            <span className="text-[10px] font-bold uppercase tracking-wider text-slate-400">SESI HARI INI</span>
                                            <div className="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                                                <Icons.Calendar className="w-4 h-4 text-emerald-600" />
                                            </div>
                                        </div>
                                        <p className="text-2xl font-extrabold text-slate-900 tracking-tight tabular-nums">
                                            {todaySessions.length} <span className="text-xs font-semibold text-emerald-600">Sesi ({todayDayName})</span>
                                        </p>
                                        <div className="flex items-center gap-1.5 text-[11px] text-emerald-700 font-medium pt-2 border-t border-slate-100">
                                            <span className="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                                            <span className="truncate">
                                                {todaySessions.length > 0
                                                    ? `${todaySessions[0].classCode} • ${todaySessions[0].time}`
                                                    : 'Tidak ada sesi tatap muka'}
                                            </span>
                                        </div>
                                    </div>

                                    <div className="bg-white rounded-2xl p-5 border border-slate-200/80 flex flex-col justify-between gap-3 shadow-2xs">
                                        <div className="flex items-center justify-between">
                                            <span className="text-[10px] font-bold uppercase tracking-wider text-slate-400">HARI AKTIF MENGAJAR</span>
                                            <div className="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                                                <Icons.Calendar className="w-4 h-4 text-indigo-600" />
                                            </div>
                                        </div>
                                        <p className="text-2xl font-extrabold text-slate-900 tracking-tight tabular-nums">
                                            {new Set(scheduleList.map((s) => s.day)).size} <span className="text-xs font-semibold text-slate-500">Hari / Minggu</span>
                                        </p>
                                        <div className="flex items-center justify-between text-[11px] text-slate-500 pt-2 border-t border-slate-100">
                                            <span>Rentang Hari</span>
                                            <span className="font-semibold text-indigo-700">Senin – Jumat</span>
                                        </div>
                                    </div>

                                    <div className="bg-white rounded-2xl p-5 border border-slate-200/80 flex flex-col justify-between gap-3 shadow-2xs">
                                        <div className="flex items-center justify-between">
                                            <span className="text-[10px] font-bold uppercase tracking-wider text-slate-400">JADWAL PENGGANTI</span>
                                            <div className="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                                                <Icons.FileCheck className="w-4 h-4 text-amber-600" />
                                            </div>
                                        </div>
                                        <p className="text-2xl font-extrabold text-slate-900 tracking-tight tabular-nums">
                                            {substituteCount} <span className="text-xs font-semibold text-slate-500">Pengajuan</span>
                                        </p>
                                        <div className="flex items-center justify-between text-[11px] text-slate-500 pt-2 border-t border-slate-100">
                                            <span>Waka Kurikulum</span>
                                            <span className="font-semibold text-slate-700">
                                                {substituteCount > 0 ? 'Terkirim' : 'Tidak Ada'}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            );
                        })()}

                        {/* 4. Filter Tabs */}
                        <div className="flex items-center justify-between flex-wrap gap-4 pt-1">
                            <div className="inline-flex p-1 bg-white border border-slate-200/80 rounded-2xl shadow-2xs gap-1 overflow-x-auto max-w-full">
                                {dayTabs.map((tab) => {
                                    const isActive = selectedDay === tab.id;
                                    return (
                                        <button
                                            key={tab.id}
                                            type="button"
                                            onClick={() => setSelectedDay(tab.id)}
                                            className={`px-4 py-2 rounded-xl text-xs font-bold transition-all cursor-pointer whitespace-nowrap flex items-center gap-1.5 ${isActive
                                                ? 'bg-blue-600 text-white shadow-xs'
                                                : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50'
                                                }`}
                                        >
                                            <span>{tab.label}</span>
                                        </button>
                                    );
                                })}
                            </div>

                            <div className="text-xs text-slate-500 font-medium">
                                Menampilkan <span className="font-bold text-slate-800 tabular-nums">{filteredSchedule.length}</span> Sesi Tatap Muka Terjadwal
                            </div>
                        </div>

                        {/* 5. Schedule List (Grouped & Ordered by Day) */}
                        <div className="flex flex-col gap-4">
                            {groupedScheduleByDay.length === 0 ? (
                                <div className="bg-white rounded-2xl border border-dashed border-slate-300 p-10 text-center space-y-2 shadow-2xs">
                                    <p className="text-sm font-bold text-slate-700">Belum Ada Jadwal Mengajar Terdaftar</p>
                                    <p className="text-xs text-slate-500 max-w-md mx-auto">
                                        Penugasan mengajar Anda pada menu Jadwal Pelajaran sekolah belum tersedia atau tidak ada sesi pada hari yang dipilih.
                                    </p>
                                </div>
                            ) : groupedScheduleByDay.map(({ day, items }) => {
                                const isTodayDay = day === todayDayName;
                                return (
                                    <div
                                        key={day}
                                        className={`bg-white rounded-2xl border shadow-2xs hover:shadow-md transition-all overflow-hidden ${isTodayDay
                                            ? 'border-blue-300 ring-1 ring-blue-100 hover:border-blue-400'
                                            : 'border-slate-200/80 hover:border-blue-200'
                                            }`}
                                    >
                                        {/* Day Group Header */}
                                        <div className={`px-5 py-3 border-b flex items-center justify-between gap-3 ${isTodayDay
                                            ? 'bg-blue-50/70 border-blue-100'
                                            : 'bg-slate-50/80 border-slate-100'
                                            }`}>
                                            <div className="flex items-center gap-2.5">
                                                <span className="text-xs sm:text-sm font-extrabold text-slate-900 uppercase tracking-wider">{day}</span>
                                                {isTodayDay && (
                                                    <span className="text-[10px] font-bold text-white bg-blue-600 px-2.5 py-0.5 rounded-full">
                                                        Hari Ini
                                                    </span>
                                                )}
                                            </div>
                                            <span className="text-[11px] font-bold text-slate-500 tabular-nums">
                                                {items.length} Sesi Tatap Muka
                                            </span>
                                        </div>

                                        {/* Sessions inside this Day */}
                                        <div className="divide-y divide-slate-100">
                                            {items.map((item) => (
                                                <div
                                                    key={item.id}
                                                    className="p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-5"
                                                >
                                                    <div className="lg:w-64 shrink-0 flex flex-col justify-center border-b lg:border-b-0 lg:border-r border-slate-100 pb-4 lg:pb-0 pr-0 lg:pr-5">
                                                        <div className="flex items-center gap-2 mb-2 flex-wrap">
                                                            <span className="text-[11px] font-bold text-blue-600 bg-blue-50 px-2.5 py-0.5 rounded-md">
                                                                {item.sessionName}
                                                            </span>
                                                            <span className="text-[10px] font-semibold text-blue-700 bg-blue-50 px-2 py-0.5 rounded-md whitespace-nowrap">
                                                                {item.tagType}
                                                            </span>
                                                        </div>

                                                        <div className="flex flex-wrap items-center gap-1.5">
                                                            <span className="text-xs font-bold text-slate-700 bg-slate-100 px-2.5 py-1 rounded-lg font-sans tabular-nums whitespace-nowrap">
                                                                {item.time}
                                                            </span>
                                                        </div>

                                                        <p className="text-[11px] text-slate-400 font-medium mt-2">
                                                            Durasi: {item.duration}
                                                        </p>
                                                    </div>

                                                    <div className="flex-1 min-w-0 space-y-1.5">
                                                        <div className="flex items-center gap-2 flex-wrap">
                                                            <span className={`px-2.5 py-0.5 rounded-md text-xs font-extrabold ${item.badgeBg}`}>
                                                                {item.classCode}
                                                            </span>
                                                        </div>

                                                        <h3 className="text-base md:text-lg font-extrabold text-slate-900 leading-snug">
                                                            {item.major}
                                                        </h3>

                                                        <div className="flex items-center gap-1.5 text-xs text-slate-600 pt-0.5">
                                                            <Icons.MapPin className="w-3.5 h-3.5 text-slate-400 shrink-0" />
                                                            <span>{item.room}</span>
                                                        </div>
                                                    </div>

                                                    <div className="flex items-center gap-2.5 shrink-0 pt-2 lg:pt-0 flex-wrap">
                                                        {substituteRequests[item.id] && (
                                                            <span className="text-[10px] font-bold text-amber-700 bg-amber-50 border border-amber-200 px-2.5 py-1 rounded-full">
                                                                Pengganti Diajukan
                                                            </span>
                                                        )}
                                                        <button
                                                            type="button"
                                                            onClick={() => openSubstituteModal(item)}
                                                            className="px-4 py-2.5 rounded-xl border-2 border-b-[3px] border-slate-200 bg-white hover:bg-slate-50 active:border-b-2 active:translate-y-[1px] text-slate-700 text-xs font-bold transition-all flex items-center justify-center gap-1.5 cursor-pointer shadow-2xs"
                                                        >
                                                            <span>{item.secondaryBtnText}</span>
                                                        </button>
                                                    </div>
                                                </div>
                                            ))}
                                        </div>
                                    </div>
                                );
                            })}
                        </div>

                        {/* Bottom Notes */}
                        <div className="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2">
                            <div className="bg-white rounded-2xl p-4 border border-slate-100 flex items-start gap-3">
                                <div className="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                                    <Icons.Calendar className="w-4 h-4 text-blue-600" />
                                </div>
                                <div>
                                    <h4 className="text-xs font-bold text-slate-800">Jadwal Hari Ini Otomatis</h4>
                                    <p className="text-[11px] text-slate-400 mt-0.5 leading-relaxed">
                                        Sesi mengajar hari ini tampil langsung di bagian atas beserta daftar jadwal mingguan yang terurut per hari.
                                    </p>
                                </div>
                            </div>

                            <div className="bg-white rounded-2xl p-4 border border-slate-100 flex items-start gap-3">
                                <div className="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                                    <Icons.CheckCircle2 className="w-4 h-4 text-emerald-600" />
                                </div>
                                <div>
                                    <h4 className="text-xs font-bold text-slate-800">Jadwal Terurut per Hari</h4>
                                    <p className="text-[11px] text-slate-400 mt-0.5 leading-relaxed">
                                        Sesi di hari yang sama dikelompokkan dalam satu kartu agar jadwal mingguan lebih ringkas dan mudah dipantau.
                                    </p>
                                </div>
                            </div>

                            <div className="bg-white rounded-2xl p-4 border border-slate-100 flex items-start gap-3">
                                <div className="w-8 h-8 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
                                    <Icons.Clock className="w-4 h-4 text-purple-600" />
                                </div>
                                <div>
                                    <h4 className="text-xs font-bold text-slate-800">Ajukan Jadwal Pengganti</h4>
                                    <p className="text-[11px] text-slate-400 mt-0.5 leading-relaxed">
                                        Ajukan perubahan jam mengajar atau pengganti sesi kelas apabila berhalangan hadir pada jadwal tertentu.
                                    </p>
                                </div>
                            </div>
                        </div>

                    </div>
                ) : currentView === 'grades' ? (
                    renderGradeRecapView()
                ) : currentView === 'homeroom' && isHomeroomTeacher ? (() => {
                    const activeHomeroomCls = homeroomClasses.find((c) => Number(c.id) === Number(selectedHomeroomClassId)) || homeroomClasses[0];
                    const teacherDisplayName = (window.__AUTH_TEACHER__ && window.__AUTH_TEACHER__.name) || 'Guru & Wali Kelas';
                    const teacherInitials = teacherDisplayName.split(/\s+/).filter(Boolean).slice(0, 2).map((p) => p[0]).join('').toUpperCase() || 'WK';
                    const studentsList = activeHomeroomCls.students || [];
                    const filteredHomeroomStudents = studentsList.filter((st) => {
                        const q = homeroomSearch.trim().toLowerCase();
                        if (!q) return true;
                        return (st.name || '').toLowerCase().includes(q) || (st.nisn || '').toLowerCase().includes(q);
                    });
                    const connectedParentsCount = studentsList.filter((st) => Boolean(st.parent_name)).length;
                    const avgProgressAll = studentsList.length > 0
                        ? Math.round(studentsList.reduce((sum, st) => sum + Number(st.avg_subject_progress || 0), 0) / studentsList.length)
                        : 0;
                    const allHomeroomNotes = studentsList.flatMap((st) => (st.notes || []).map((n) => ({ ...n, student: st })));
                    const counselingStudents = studentsList.filter((st) =>
                        (st.attendance_total > 0 && st.attendance_pct < 75) ||
                        (st.notes || []).some((n) => n.category === 'Konseling' || n.category === 'Pembinaan')
                    );

                    const handleSaveHomeroomNote = async (e) => {
                        e.preventDefault();
                        if (!homeroomNoteModal?.student || !homeroomNoteModal.note?.trim()) return;
                        setIsSavingHomeroomNote(true);
                        try {
                            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                            const res = await fetch('/guru/kelas-wali/catatan', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': csrfToken
                                },
                                body: JSON.stringify({
                                    class_group_id: activeHomeroomCls.id,
                                    student_user_id: homeroomNoteModal.student.id,
                                    category: homeroomNoteModal.category || 'Pembinaan',
                                    note: homeroomNoteModal.note.trim()
                                })
                            });
                            const json = await res.json();
                            if (res.ok && json.success && json.data) {
                                setHomeroomClasses((prev) => prev.map((cls) => {
                                    if (Number(cls.id) !== Number(activeHomeroomCls.id)) return cls;
                                    return {
                                        ...cls,
                                        students: cls.students.map((st) => {
                                            if (Number(st.id) !== Number(homeroomNoteModal.student.id)) return st;
                                            return { ...st, notes: [json.data, ...(st.notes || [])] };
                                        })
                                    };
                                }));
                                setHomeroomNoteModal((prev) => ({
                                    ...prev,
                                    note: '',
                                    student: {
                                        ...prev.student,
                                        notes: [json.data, ...(prev.student.notes || [])]
                                    }
                                }));
                                showScheduleToast('Catatan perwalian berhasil disimpan.');
                            } else {
                                showScheduleToast(json.message || 'Gagal menyimpan catatan perwalian.');
                            }
                        } catch (err) {
                            showScheduleToast('Terjadi kesalahan jaringan saat menyimpan catatan.');
                        } finally {
                            setIsSavingHomeroomNote(false);
                        }
                    };

                    return (
                        <div className="w-full min-w-0 max-w-6xl mx-auto flex flex-col gap-6 pb-12">
                            {/* HERO BANNER KELAS WALI (DIPINDAHKAN DARI PROFIL GURU) */}
                            <div className="bg-gradient-to-br from-white via-[#eef5ff] to-[#e0e7ff] border border-blue-200/80 text-slate-900 rounded-3xl p-4 sm:p-6 lg:px-8 flex flex-col lg:flex-row justify-between items-center gap-4 lg:gap-8 shadow-sm relative overflow-hidden">
                                <div className="absolute -top-12 right-16 w-36 h-36 rounded-full border-[10px] border-blue-200/50 pointer-events-none"></div>
                                <div className="absolute -bottom-16 right-40 w-44 h-44 rounded-full bg-indigo-200/35 pointer-events-none"></div>

                                <div className="relative z-10 flex-1 w-full">
                                    <span className="bg-blue-100/85 border border-blue-200 text-blue-700 text-[11px] font-bold px-3 py-1 rounded-full inline-block mb-2.5">
                                        Portal Guru &gt; Kelas Wali
                                    </span>
                                    <h1 className="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900 block">
                                        Kelas Wali
                                    </h1>
                                    <p className="text-xs sm:text-sm text-slate-600 mt-1.5 max-w-md leading-relaxed">
                                        Kelola data siswa, absensi, progres belajar, catatan perwalian, dan komunikasi wali murid kelas binaan Anda.
                                    </p>

                                    {homeroomClasses.length > 1 && (
                                        <div className="flex flex-wrap items-center gap-2.5 mt-4">
                                            <select
                                                value={activeHomeroomCls.id}
                                                onChange={(e) => setSelectedHomeroomClassId(Number(e.target.value))}
                                                className="px-3 py-2 rounded-xl border border-blue-200 bg-white/95 text-xs font-bold text-slate-700"
                                            >
                                                {homeroomClasses.map((c) => (
                                                    <option key={c.id} value={c.id}>{c.name}</option>
                                                ))}
                                            </select>
                                        </div>
                                    )}
                                </div>

                                {/* Maskot Burung Hantu Wali Kelas */}
                                <div className="relative z-10 flex items-center justify-center shrink-0 sm:mr-4">
                                    <div className="w-36 h-36 sm:w-44 sm:h-44 relative flex items-center justify-center">
                                        <div className="absolute inset-2 rounded-full bg-white/80 pointer-events-none shadow-inner"></div>
                                        <div className="absolute inset-4 rounded-full border border-indigo-300/60 border-dashed pointer-events-none"></div>
                                        <div className="absolute -left-5 bottom-7 z-20 w-8 h-8 rounded-xl bg-white/95 border border-emerald-200 shadow-sm flex items-center justify-center -rotate-12 pointer-events-none">
                                            <Icons.Check className="w-4 h-4 text-emerald-600" />
                                        </div>
                                        <div className="absolute -right-4 top-8 z-20 w-8 h-8 rounded-xl bg-white/95 border border-purple-200 shadow-sm flex items-center justify-center rotate-12 pointer-events-none">
                                            <Icons.Calendar className="w-4 h-4 text-purple-600" />
                                        </div>
                                        <img
                                            src="/images/owl-wali-kelas.png"
                                            alt="Maskot Wali Kelas SMK Mutuharjo"
                                            className="relative z-10 w-full h-full object-contain drop-shadow-[0_12px_18px_rgba(37,99,235,0.22)] select-none pointer-events-none hover:scale-105 transition-transform duration-300"
                                        />
                                    </div>
                                </div>
                            </div>

                            {/* KARTU RINGKASAN KELAS WALI */}
                            <div className="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-sm flex flex-col xl:flex-row items-start xl:items-center justify-between gap-6">
                                <div className="flex items-start gap-4 sm:gap-5 w-full xl:w-auto min-w-0">
                                    <div className="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-blue-50 border border-blue-100 shrink-0 flex items-center justify-center">
                                        <Icons.BookOpen className="w-9 h-9 text-blue-600" />
                                    </div>
                                    <div className="flex flex-col min-w-0">
                                        <div className="flex items-center gap-2.5 flex-wrap">
                                            <h2 className="text-xl font-extrabold tracking-tight text-slate-900">{activeHomeroomCls.name}</h2>
                                            <span className="bg-blue-50 text-blue-700 border border-blue-200/80 text-[11px] font-bold px-2.5 py-0.5 rounded-full inline-flex items-center gap-1">
                                                <span>★ Kelas Wali</span>
                                            </span>
                                        </div>
                                        <p className="text-xs text-slate-500 mt-0.5">{activeHomeroomCls.major}</p>
                                        <div className="text-xs text-slate-600 flex flex-wrap items-center gap-x-4 gap-y-1.5 mt-2">
                                            <span className="inline-flex items-center gap-1.5 whitespace-nowrap">
                                                <Icons.Users className="w-3.5 h-3.5 text-slate-400 shrink-0" />
                                                <span>{activeHomeroomCls.student_count} Siswa</span>
                                            </span>
                                            <span className="inline-flex items-center gap-1.5 whitespace-nowrap">
                                                <Icons.Calendar className="w-3.5 h-3.5 text-slate-400 shrink-0" />
                                                <span>TA {activeHomeroomCls.academic_year}</span>
                                            </span>
                                            <span className="inline-flex items-center gap-1.5 whitespace-nowrap">
                                                <Icons.User className="w-3.5 h-3.5 text-slate-400 shrink-0" />
                                                <span>Wali: <strong className="text-slate-800">{teacherDisplayName}</strong></span>
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div className="grid grid-cols-2 sm:grid-cols-4 gap-2.5 w-full xl:w-auto shrink-0">
                                    <a
                                        href={`/guru/kelas-wali/ekspor-leger?class_id=${activeHomeroomCls.id}`}
                                        className="bg-blue-600 hover:bg-blue-700 text-white rounded-xl px-4 py-3 flex flex-col items-center justify-center gap-1.5 transition cursor-pointer text-center shadow-xs"
                                    >
                                        <Icons.Download className="w-4 h-4 text-white" />
                                        <span className="text-xs font-bold leading-tight whitespace-nowrap">Ekspor Leger (.xlsx)</span>
                                    </a>
                                    <button
                                        type="button"
                                        onClick={() => setHomeroomSubTab('students')}
                                        className={`rounded-xl px-4 py-3 flex flex-col items-center justify-center gap-1.5 transition cursor-pointer text-center border ${homeroomSubTab === 'students' ? 'bg-blue-50 border-blue-200 text-blue-700' : 'bg-slate-50 hover:bg-slate-100 border-slate-200 text-slate-700'}`}
                                    >
                                        <Icons.Users className="w-4 h-4" />
                                        <span className="text-xs font-bold leading-tight whitespace-nowrap">Kelola Siswa</span>
                                    </button>
                                    <button
                                        type="button"
                                        onClick={() => setHomeroomSubTab('attendance')}
                                        className={`rounded-xl px-4 py-3 flex flex-col items-center justify-center gap-1.5 transition cursor-pointer text-center border ${homeroomSubTab === 'attendance' ? 'bg-blue-50 border-blue-200 text-blue-700' : 'bg-slate-50 hover:bg-slate-100 border-slate-200 text-slate-700'}`}
                                    >
                                        <Icons.CheckCircle2 className="w-4 h-4" />
                                        <span className="text-xs font-bold leading-tight whitespace-nowrap">Rekap Kelas</span>
                                    </button>
                                    <button
                                        type="button"
                                        onClick={() => setHomeroomSubTab('notes')}
                                        className={`rounded-xl px-4 py-3 flex flex-col items-center justify-center gap-1.5 transition cursor-pointer text-center border ${homeroomSubTab === 'notes' ? 'bg-blue-50 border-blue-200 text-blue-700' : 'bg-slate-50 hover:bg-slate-100 border-slate-200 text-slate-700'}`}
                                    >
                                        <Icons.FileText className="w-4 h-4" />
                                        <span className="text-xs font-bold leading-tight whitespace-nowrap">Catatan Wali</span>
                                    </button>
                                </div>
                            </div>

                            {/* 4 KARTU STATISTIK KELAS WALI */}
                            <div className="grid grid-cols-2 lg:grid-cols-4 gap-4">
                                <div className="bg-white rounded-2xl border border-slate-200 p-4 flex items-center gap-3.5 shadow-2xs">
                                    <div className="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                                        <Icons.Users className="w-5 h-5 text-blue-600" />
                                    </div>
                                    <div>
                                        <p className="text-xl font-extrabold text-slate-900 leading-tight">{activeHomeroomCls.student_count}</p>
                                        <p className="text-xs text-slate-500">Total Siswa</p>
                                    </div>
                                </div>
                                <div className="bg-white rounded-2xl border border-slate-200 p-4 flex items-center gap-3.5 shadow-2xs">
                                    <div className="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                                        <Icons.BookOpen className="w-5 h-5 text-indigo-600" />
                                    </div>
                                    <div>
                                        <p className="text-xl font-extrabold text-slate-900 leading-tight">{avgProgressAll}%</p>
                                        <p className="text-xs text-slate-500">Rata-Rata Progres Mapel</p>
                                    </div>
                                </div>
                                <div className="bg-white rounded-2xl border border-slate-200 p-4 flex items-center gap-3.5 shadow-2xs">
                                    <div className="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                                        <Icons.User className="w-5 h-5 text-amber-600" />
                                    </div>
                                    <div>
                                        <p className="text-xl font-extrabold text-slate-900 leading-tight">{connectedParentsCount}/{activeHomeroomCls.student_count}</p>
                                        <p className="text-xs text-slate-500">Wali Murid Terhubung</p>
                                    </div>
                                </div>
                                <div className="bg-white rounded-2xl border border-slate-200 p-4 flex items-center gap-3.5 shadow-2xs">
                                    <div className="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                                        <Icons.CheckCircle2 className="w-5 h-5 text-emerald-600" />
                                    </div>
                                    <div>
                                        <p className="text-xl font-extrabold text-emerald-600 leading-tight">{activeHomeroomCls.avg_attendance}%</p>
                                        <p className="text-xs text-slate-500">Kehadiran Rata-rata</p>
                                    </div>
                                </div>
                            </div>

                            {/* KONTAINER TABEL & SUB-TAB */}
                            <div className="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden w-full min-w-0">
                                <div className="px-5 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <div className="flex items-center gap-1.5 flex-wrap">
                                        {[
                                            { id: 'students', label: 'Daftar Siswa' },
                                            { id: 'attendance', label: 'Rekap Kehadiran' },
                                            { id: 'notes', label: `Catatan Wali Kelas (${allHomeroomNotes.length})` },
                                            { id: 'counseling', label: `Bimbingan & Konseling (${counselingStudents.length})` }
                                        ].map((tab) => (
                                            <button
                                                key={tab.id}
                                                type="button"
                                                onClick={() => setHomeroomSubTab(tab.id)}
                                                className={`px-3.5 py-2 rounded-xl text-xs font-bold transition cursor-pointer ${homeroomSubTab === tab.id
                                                    ? 'bg-blue-600 text-white shadow-xs'
                                                    : 'text-slate-600 hover:bg-slate-100'
                                                    }`}
                                            >
                                                {tab.label}
                                            </button>
                                        ))}
                                    </div>

                                    <div className="relative w-full sm:w-64">
                                        <div className="absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none">
                                            <Icons.Search className="w-3.5 h-3.5 text-slate-400" />
                                        </div>
                                        <input
                                            type="text"
                                            value={homeroomSearch}
                                            onChange={(e) => setHomeroomSearch(e.target.value)}
                                            placeholder="Cari nama atau NISN siswa..."
                                            className="w-full pl-9 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:border-blue-500"
                                        />
                                    </div>
                                </div>

                                {(homeroomSubTab === 'students' || homeroomSubTab === 'attendance') && (
                                    <div className="overflow-x-auto">
                                        <table className="w-full text-left border-collapse">
                                            <thead>
                                                <tr className="bg-slate-50/80 border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                                    <th className="py-3 px-4">No</th>
                                                    <th className="py-3 px-4">NISN</th>
                                                    <th className="py-3 px-4">Nama Siswa</th>
                                                    <th className="py-3 px-4">Kehadiran Total</th>
                                                    <th className="py-3 px-4">Progres Mapel</th>
                                                    <th className="py-3 px-4">Wali Murid Terhubung</th>
                                                    <th className="py-3 px-4 text-right">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody className="divide-y divide-slate-100 text-xs">
                                                {filteredHomeroomStudents.length === 0 ? (
                                                    <tr>
                                                        <td colSpan={7} className="py-10 text-center text-slate-400">
                                                            Belum ada siswa aktif yang cocok di kelas perwalian ini.
                                                        </td>
                                                    </tr>
                                                ) : filteredHomeroomStudents.map((st) => (
                                                    <tr key={st.id} className="hover:bg-slate-50/60 transition-colors">
                                                        <td className="py-3.5 px-4 font-semibold text-slate-500">{st.no}</td>
                                                        <td className="py-3.5 px-4 font-mono text-slate-600">{st.nisn}</td>
                                                        <td className="py-3.5 px-4 font-bold text-slate-900">{st.name}</td>
                                                        <td className="py-3.5 px-4">
                                                            {st.attendance_total > 0 ? (
                                                                <div className="flex items-center gap-2">
                                                                    <span className={`px-2 py-0.5 rounded-md font-bold ${st.attendance_pct >= 75 ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700'}`}>
                                                                        {st.attendance_pct}%
                                                                    </span>
                                                                    <span className="text-[11px] text-slate-400">({st.attendance_hadir}/{st.attendance_total})</span>
                                                                </div>
                                                            ) : (
                                                                <span className="text-slate-400">Belum ada data</span>
                                                            )}
                                                        </td>
                                                        <td className="py-3.5 px-4">
                                                            <div className="flex items-center gap-2">
                                                                <div className="w-20 h-2 bg-slate-100 rounded-full overflow-hidden">
                                                                    <div className="h-full bg-blue-600 rounded-full" style={{ width: `${st.avg_subject_progress}%` }}></div>
                                                                </div>
                                                                <span className="font-bold text-slate-700">{st.avg_subject_progress}%</span>
                                                                <span className="text-[11px] text-slate-400">({st.completed_subjects}/{st.total_subjects})</span>
                                                            </div>
                                                        </td>
                                                        <td className="py-3.5 px-4">
                                                            {st.parent_name ? (
                                                                <div>
                                                                    <p className="font-semibold text-slate-800">
                                                                        {st.parent_name}
                                                                        {st.parent_relationship && (
                                                                            <span className="text-[10px] font-medium text-slate-500 ml-1">({st.parent_relationship})</span>
                                                                        )}
                                                                    </p>
                                                                    <p className="text-[11px] text-slate-500">{st.parent_phone || 'No. HP belum diisi'}</p>
                                                                </div>
                                                            ) : (
                                                                <span className="text-slate-400 italic">Belum terhubung</span>
                                                            )}
                                                        </td>
                                                        <td className="py-3.5 px-4 text-right">
                                                            <button
                                                                type="button"
                                                                onClick={() => setHomeroomNoteModal({ student: st, category: 'Pembinaan', note: '' })}
                                                                className="px-3 py-1.5 rounded-lg border border-blue-200 bg-blue-50 hover:bg-blue-100 text-blue-700 font-bold text-[11px] transition cursor-pointer"
                                                            >
                                                                Catatan Perwalian ({(st.notes || []).length})
                                                            </button>
                                                        </td>
                                                    </tr>
                                                ))}
                                            </tbody>
                                        </table>
                                    </div>
                                )}

                                {homeroomSubTab === 'notes' && (
                                    <div className="p-5 space-y-3">
                                        {allHomeroomNotes.length === 0 ? (
                                            <div className="text-center py-8 text-xs text-slate-400">
                                                Belum ada catatan perwalian. Pilih siswa di tab <b>Daftar Siswa</b> untuk menambahkan catatan.
                                            </div>
                                        ) : allHomeroomNotes.map((n) => (
                                            <div key={n.id} className="p-4 rounded-2xl bg-slate-50 border border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                                <div className="space-y-1">
                                                    <div className="flex items-center gap-2 flex-wrap">
                                                        <span className="font-bold text-slate-900 text-xs">{n.student.name}</span>
                                                        <span className="px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 text-[10px] font-bold">{n.category}</span>
                                                        <span className="text-[11px] text-slate-400">{n.created_at}</span>
                                                    </div>
                                                    <p className="text-xs text-slate-700">{n.note}</p>
                                                </div>
                                                <button
                                                    type="button"
                                                    onClick={() => setHomeroomNoteModal({ student: n.student, category: n.category, note: '' })}
                                                    className="px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-xs font-semibold text-slate-700 shrink-0 cursor-pointer"
                                                >
                                                    Tambah Tindak Lanjut
                                                </button>
                                            </div>
                                        ))}
                                    </div>
                                )}

                                {homeroomSubTab === 'counseling' && (
                                    <div className="p-5 space-y-3">
                                        {counselingStudents.length === 0 ? (
                                            <div className="text-center py-8 text-xs text-emerald-600 font-semibold">
                                                Seluruh siswa perwalian dalam kondisi baik (kehadiran &ge; 75% dan belum ada catatan konseling).
                                            </div>
                                        ) : counselingStudents.map((st) => (
                                            <div key={st.id} className="p-4 rounded-2xl bg-rose-50/50 border border-rose-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                                <div>
                                                    <p className="text-xs font-bold text-slate-900">{st.name} <span className="font-normal text-slate-500">• NISN {st.nisn}</span></p>
                                                    <p className="text-[11px] text-slate-600 mt-0.5">
                                                        Kehadiran: <b>{st.attendance_pct}%</b> • Wali Murid: <b>{st.parent_name || 'Belum terhubung'}</b> ({st.parent_phone || '-'})
                                                    </p>
                                                </div>
                                                <button
                                                    type="button"
                                                    onClick={() => setHomeroomNoteModal({ student: st, category: 'Konseling', note: '' })}
                                                    className="px-3.5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shrink-0 cursor-pointer"
                                                >
                                                    Catat Konseling
                                                </button>
                                            </div>
                                        ))}
                                    </div>
                                )}
                            </div>

                            {/* Modal Catatan Perwalian */}
                            {homeroomNoteModal && (
                                <div className="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
                                    <div className="bg-white rounded-3xl border border-slate-200 max-w-lg w-full p-6 shadow-2xl space-y-4">
                                        <div className="flex items-center justify-between pb-3 border-b border-slate-100">
                                            <div>
                                                <h3 className="text-base font-extrabold text-slate-900">Catatan Perwalian Siswa</h3>
                                                <p className="text-xs text-slate-500">{homeroomNoteModal.student.name} • NISN {homeroomNoteModal.student.nisn}</p>
                                            </div>
                                            <button
                                                type="button"
                                                onClick={() => setHomeroomNoteModal(null)}
                                                className="px-2.5 py-1 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 text-xs font-bold cursor-pointer"
                                            >
                                                Tutup
                                            </button>
                                        </div>

                                        <form onSubmit={handleSaveHomeroomNote} className="space-y-3">
                                            <div className="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                                                <select
                                                    value={homeroomNoteModal.category}
                                                    onChange={(e) => setHomeroomNoteModal((prev) => ({ ...prev, category: e.target.value }))}
                                                    className="px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 bg-slate-50"
                                                >
                                                    <option value="Pembinaan">Pembinaan</option>
                                                    <option value="Kehadiran">Kehadiran</option>
                                                    <option value="Prestasi">Prestasi</option>
                                                    <option value="Konseling">Konseling</option>
                                                </select>
                                                <input
                                                    type="text"
                                                    required
                                                    value={homeroomNoteModal.note}
                                                    onChange={(e) => setHomeroomNoteModal((prev) => ({ ...prev, note: e.target.value }))}
                                                    placeholder="Tulis catatan perkembangan / tindak lanjut..."
                                                    className="sm:col-span-2 px-3 py-2 rounded-xl border border-slate-200 text-xs text-slate-800 focus:outline-none focus:border-blue-500"
                                                />
                                            </div>
                                            <div className="flex justify-end">
                                                <button
                                                    type="submit"
                                                    disabled={isSavingHomeroomNote}
                                                    className="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition cursor-pointer disabled:opacity-60"
                                                >
                                                    {isSavingHomeroomNote ? 'Menyimpan...' : 'Simpan Catatan'}
                                                </button>
                                            </div>
                                        </form>

                                        <div className="border-t border-slate-100 pt-3 max-h-56 overflow-y-auto space-y-2">
                                            {(homeroomNoteModal.student.notes || []).length === 0 ? (
                                                <p className="text-xs text-slate-400 text-center py-4">Belum ada catatan perwalian untuk siswa ini.</p>
                                            ) : (homeroomNoteModal.student.notes || []).map((n) => (
                                                <div key={n.id} className="p-3 rounded-xl bg-slate-50 border border-slate-100 space-y-1">
                                                    <div className="flex items-center justify-between text-[10px]">
                                                        <span className="font-bold text-blue-700 bg-blue-50 px-2 py-0.5 rounded">{n.category}</span>
                                                        <span className="text-slate-400">{n.created_at}</span>
                                                    </div>
                                                    <p className="text-xs text-slate-700 leading-relaxed">{n.note}</p>
                                                </div>
                                            ))}
                                        </div>
                                    </div>
                                </div>
                            )}
                        </div>
                    );
                })() : (
                    /* ================= VIEW 4: PENGATURAN PORTAL GURU ================= */
                    <div className="max-w-5xl mx-auto space-y-6 pb-12">
                        {/* Header */}
                        <div className="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-5 border-b border-slate-200/80">
                            <div>
                                <nav className="flex items-center gap-2 text-xs font-medium text-slate-400 mb-2">
                                    <button
                                        type="button"
                                        onClick={() => setCurrentView('dashboard')}
                                        className="hover:text-slate-700 transition-colors cursor-pointer"
                                    >
                                        Portal Guru
                                    </button>
                                    <span>/</span>
                                    <span className="text-blue-600 font-semibold">Pengaturan</span>
                                </nav>
                                <h1 className="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                                    Pengaturan Portal Guru
                                </h1>
                                <p className="text-xs sm:text-sm text-slate-500 mt-1 max-w-2xl">
                                    Kelola preferensi mengajar, pengingat jadwal kelas, serta tampilan portal Anda.
                                </p>
                            </div>
                            <div className="flex items-center gap-2.5 shrink-0">
                                <button
                                    type="button"
                                    onClick={handleResetPortalSettings}
                                    className="px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition cursor-pointer"
                                >
                                    Reset Default
                                </button>
                                <button
                                    type="button"
                                    onClick={handleSavePortalSettings}
                                    className="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition shadow-xs cursor-pointer"
                                >
                                    Simpan Perubahan
                                </button>
                            </div>
                        </div>

                        <div className="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                            {/* Left Category Navigation */}
                            <nav className="lg:col-span-4 bg-white rounded-2xl border border-slate-200/80 p-2 space-y-1 shadow-2xs">
                                {[
                                    { id: 'mengajar', label: 'Preferensi Mengajar', desc: 'KKM, presensi & aturan materi' },
                                    { id: 'notifikasi', label: 'Notifikasi & Jadwal', desc: 'Pengingat sesi & pengumpulan tugas' },
                                    { id: 'akun', label: 'Akun & Tampilan', desc: 'Identitas guru & kepadatan layar' }
                                ].map((cat) => {
                                    const active = settingsCategory === cat.id;
                                    return (
                                        <button
                                            key={cat.id}
                                            type="button"
                                            onClick={() => setSettingsCategory(cat.id)}
                                            className={`w-full text-left px-3.5 py-3 rounded-xl transition-all cursor-pointer flex items-center justify-between gap-2 ${active
                                                ? 'bg-blue-50 text-blue-700 border border-blue-100'
                                                : 'text-slate-700 hover:bg-slate-50 border border-transparent'
                                                }`}
                                        >
                                            <div className="min-w-0">
                                                <p className={`text-xs font-bold ${active ? 'text-blue-700' : 'text-slate-800'}`}>
                                                    {cat.label}
                                                </p>
                                                <p className={`text-[11px] mt-0.5 truncate ${active ? 'text-blue-600/80' : 'text-slate-400'}`}>
                                                    {cat.desc}
                                                </p>
                                            </div>
                                            {active && <span className="w-2 h-2 rounded-full bg-blue-600 shrink-0"></span>}
                                        </button>
                                    );
                                })}
                            </nav>

                            {/* Right Settings Form */}
                            <form onSubmit={handleSavePortalSettings} className="lg:col-span-8 bg-white rounded-2xl border border-slate-200/80 shadow-2xs divide-y divide-slate-100">
                                {settingsCategory === 'mengajar' && (
                                    <>
                                        <div className="p-6">
                                            <h2 className="text-base font-extrabold text-slate-900">Preferensi Mengajar &amp; Penilaian</h2>
                                            <p className="text-xs text-slate-500 mt-0.5">Nilai standar yang diterapkan saat membuka kelas atau sesi jadwal baru.</p>
                                        </div>

                                        <div className="p-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
                                            <div>
                                                <label className="block text-xs font-bold text-slate-700 mb-1.5">KKM Default Kelas</label>
                                                <input
                                                    type="number"
                                                    min="50"
                                                    max="100"
                                                    value={portalSettings.defaultKkm}
                                                    onChange={(e) => setPortalSettings({ ...portalSettings, defaultKkm: Number(e.target.value) })}
                                                    className="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold text-slate-800 tabular-nums focus:outline-none focus:border-blue-500 focus:bg-white"
                                                />
                                                <p className="text-[11px] text-slate-400 mt-1">Batas nilai minimal ketuntasan siswa (50–100).</p>
                                            </div>

                                            <div>
                                                <label className="block text-xs font-bold text-slate-700 mb-1.5">Toleransi Presensi (Menit)</label>
                                                <input
                                                    type="number"
                                                    min="0"
                                                    max="60"
                                                    value={portalSettings.lateTolerance ?? 15}
                                                    onChange={(e) => setPortalSettings({ ...portalSettings, lateTolerance: Number(e.target.value) })}
                                                    className="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold text-slate-800 tabular-nums focus:outline-none focus:border-blue-500 focus:bg-white"
                                                />
                                                <p className="text-[11px] text-slate-400 mt-1">Batas waktu keterlambatan sebelum ditandai terlambat.</p>
                                            </div>
                                        </div>
                                        <div className="p-6 flex justify-end">
                                            <button
                                                type="submit"
                                                className="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-xs cursor-pointer transition"
                                            >
                                                Simpan Pengaturan
                                            </button>
                                        </div>
                                    </>
                                )}
                            </form>
                        </div>
                    </div>
                )}
            </main>

            <StructureGuideModal
                show={showStructureGuideModal}
                onClose={() => setShowStructureGuideModal(false)}
                onContinueImport={openImportModal}
                structureGuideTab={structureGuideTab}
                setStructureGuideTab={setStructureGuideTab}
                guideCopied={guideCopied}
                handleCopyWordGuide={handleCopyWordGuide}
            />

            {/* ================= MODAL: IMPOR FILE PEMBELAJARAN ================= */}
            {showImportModal && (
                <div className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto">
                    <div className="w-full max-w-xl rounded-3xl bg-white p-6 shadow-2xl border border-slate-100 my-8">
                        <div className="flex items-center justify-between border-b border-slate-100 pb-4 mb-5">
                            <div>
                                <span className="text-[11px] font-bold uppercase tracking-wider text-emerald-600">
                                    IMPOR OTOMATIS &bull; KELAS {selectedClass?.code || 'X RPL 1'}
                                </span>
                                <h3 className="text-lg font-extrabold text-slate-900">Impor Pembelajaran dari Berkas</h3>
                            </div>
                            <button
                                type="button"
                                onClick={() => !isImporting && setShowImportModal(false)}
                                className="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center cursor-pointer"
                            >
                                ✕
                            </button>
                        </div>

                        <form onSubmit={handleFileImportSubmit} className="space-y-4 text-xs">
                            {importError && (
                                <div className="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 font-semibold flex items-start gap-2.5">
                                    <span className="shrink-0 mt-0.5">⚠️</span>
                                    <span>{importError}</span>
                                </div>
                            )}

                            {importSuccess && (
                                <div className="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 font-semibold flex items-start gap-2.5">
                                    <span className="shrink-0 mt-0.5">✅</span>
                                    <span>{importSuccess}</span>
                                </div>
                            )}

                            <div
                                onDragOver={(e) => { e.preventDefault(); setIsDraggingImport(true); }}
                                onDragLeave={(e) => { e.preventDefault(); setIsDraggingImport(false); }}
                                onDrop={(e) => {
                                    e.preventDefault();
                                    setIsDraggingImport(false);
                                    if (e.dataTransfer.files && e.dataTransfer.files[0]) {
                                        handleSelectImportFile(e.dataTransfer.files[0]);
                                    }
                                }}
                                className={`relative rounded-2xl border-2 border-dashed p-6 text-center transition ${isDraggingImport
                                    ? 'border-emerald-500 bg-emerald-50/70'
                                    : importFile
                                        ? 'border-emerald-300 bg-emerald-50/30'
                                        : 'border-slate-300 bg-slate-50/70 hover:border-blue-400 hover:bg-blue-50/30'
                                    }`}
                            >
                                {!importFile ? (
                                    <label className="cursor-pointer block">
                                        <input
                                            type="file"
                                            accept=".pdf,.docx,.xlsx,.xls,.csv"
                                            onChange={(e) => handleSelectImportFile(e.target.files?.[0] || null)}
                                            className="hidden"
                                        />
                                        <div className="w-12 h-12 mx-auto mb-3 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" className="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                            </svg>
                                        </div>
                                        <p className="font-bold text-slate-800 text-sm">Seret &amp; lepas berkas di sini, atau klik untuk memilih</p>
                                        <p className="text-slate-500 mt-1">Mendukung PDF (.pdf), Word (.docx), Excel (.xlsx, .xls, .csv) • Maks. 2 MB</p>
                                    </label>
                                ) : (
                                    <div className="flex items-center justify-between gap-3 text-left bg-white p-3.5 rounded-xl border border-emerald-200 shadow-2xs">
                                        <div className="flex items-center gap-3 min-w-0">
                                            <span className={`shrink-0 px-2.5 py-1.5 rounded-lg text-[11px] font-extrabold uppercase ${importFile.name.toLowerCase().endsWith('.pdf')
                                                ? 'bg-rose-100 text-rose-700'
                                                : importFile.name.toLowerCase().match(/\.(xlsx|xls|csv)$/)
                                                    ? 'bg-emerald-100 text-emerald-700'
                                                    : 'bg-blue-100 text-blue-700'
                                                }`}>
                                                {importFile.name.split('.').pop()?.toUpperCase()}
                                            </span>
                                            <div className="min-w-0">
                                                <p className="font-bold text-slate-800 truncate">{importFile.name}</p>
                                                <p className="text-[11px] text-slate-500">{(importFile.size / 1024).toFixed(1)} KB • Siap diimpor</p>
                                            </div>
                                        </div>
                                        <div className="flex items-center gap-2 shrink-0">
                                            <label className="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold cursor-pointer">
                                                Ganti
                                                <input
                                                    type="file"
                                                    accept=".pdf,.docx,.xlsx,.xls,.csv"
                                                    onChange={(e) => handleSelectImportFile(e.target.files?.[0] || null)}
                                                    className="hidden"
                                                />
                                            </label>
                                            <button
                                                type="button"
                                                onClick={() => setImportFile(null)}
                                                className="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 font-semibold cursor-pointer"
                                            >
                                                Hapus
                                            </button>
                                        </div>
                                    </div>
                                )}
                            </div>

                            <div className="flex items-center justify-between px-1">
                                <button
                                    type="button"
                                    onClick={() => {
                                        setShowImportModal(false);
                                        setShowStructureGuideModal(true);
                                    }}
                                    className="text-blue-600 hover:text-blue-700 font-semibold underline underline-offset-2 cursor-pointer"
                                >
                                    Belum punya formatnya? Lihat Tata Cara Struktur File
                                </button>
                            </div>

                            <div className="pt-1">
                                <label className="block font-bold text-slate-700 mb-1">Status Awal</label>
                                <select
                                    value={importStatus}
                                    onChange={(e) => setImportStatus(e.target.value)}
                                    className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500"
                                >
                                    <option value="Terbit">Terbit (Langsung Aktif)</option>
                                    <option value="Draf">Draf (Simpan Dulu)</option>
                                </select>
                            </div>

                            <div className="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-100">
                                <button
                                    type="button"
                                    disabled={isImporting}
                                    onClick={() => setShowImportModal(false)}
                                    className="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold cursor-pointer disabled:opacity-50"
                                >
                                    Batal
                                </button>
                                <button
                                    type="submit"
                                    disabled={isImporting || !importFile}
                                    className="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold shadow-sm flex items-center gap-2 cursor-pointer disabled:opacity-50"
                                >
                                    {isImporting && (
                                        <span className="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin" />
                                    )}
                                    <span>{isImporting ? 'Memproses Berkas...' : 'Impor & Buat Pembelajaran'}</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            )}

            {/* ================= MODAL: TAMBAH / EDIT MATERI ================= */}
            {materiModalState && (
                <div className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto">
                    <div className="bg-white rounded-3xl max-w-xl w-full p-6 shadow-2xl border border-slate-100 my-8">
                        <div className="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                            <h3 className="text-base font-extrabold text-slate-900">
                                {materiModalState.mode === 'add' ? 'Tambah Materi Baru' : 'Edit Materi'}
                            </h3>
                            <button type="button" onClick={() => setMateriModalState(null)} className="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center cursor-pointer">✕</button>
                        </div>
                        <form onSubmit={handleSaveMateri} className="space-y-4 text-xs">
                            <div>
                                <label className="block font-bold text-slate-700 mb-1">Judul Materi *</label>
                                <input type="text" required value={materiForm.title} onChange={(e) => setMateriForm((p) => ({ ...p, title: e.target.value }))} className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-slate-800" />
                            </div>
                            <div>
                                <label className="block font-bold text-slate-700 mb-1">Estimasi Durasi</label>
                                <input type="text" value={materiForm.duration} onChange={(e) => setMateriForm((p) => ({ ...p, duration: e.target.value }))} className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-slate-800" />
                            </div>
                            <div>
                                <label className="block font-bold text-slate-700 mb-1">Isi Materi / Ringkasan</label>
                                <textarea rows={5} value={materiForm.content} onChange={(e) => setMateriForm((p) => ({ ...p, content: e.target.value }))} className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-slate-800" />
                            </div>
                            <div className="flex justify-end gap-2 pt-3 border-t border-slate-100">
                                <button type="button" onClick={() => setMateriModalState(null)} className="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 font-bold cursor-pointer">Batal</button>
                                <button type="submit" className="px-5 py-2 rounded-xl bg-blue-600 text-white font-bold cursor-pointer">Simpan Materi</button>
                            </div>
                        </form>
                    </div>
                </div>
            )}

            {/* ================= MODAL: TAMBAH / EDIT KUIS (2-TAHAP QUIZ BUILDER) ================= */}
            {kuisModalState && (
                <div data-lenis-prevent="true" className={`fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center ${isKuisModalExpanded ? 'p-2 sm:p-3' : 'p-4'}`}>
                    <div className={`bg-white shadow-2xl border border-slate-200 flex flex-col overflow-hidden transition-all duration-200 ${isKuisModalExpanded
                        ? 'w-[96vw] max-w-none h-[94vh] max-h-none rounded-2xl'
                        : 'w-full max-w-3xl max-h-[88vh] rounded-3xl'
                        }`}>
                        {/* Sticky Header */}
                        <div className="shrink-0 px-7 pt-6 pb-4 border-b border-slate-100 flex items-center justify-between gap-4">
                            <div className="min-w-0">
                                <span className="text-[11px] font-bold uppercase tracking-wider text-blue-600">
                                    {kuisModalStep === 'settings' ? 'Pengaturan Dasar Kuis' : 'Kelola Butir Soal (Quiz Builder)'}
                                </span>
                                <h3 className="text-lg font-extrabold text-slate-900 mt-0.5 truncate">
                                    {kuisModalState.mode === 'add' ? (kuisForm.title || 'Tambah Kuis Baru') : (kuisForm.title || 'Edit Kuis')}
                                </h3>
                            </div>
                            <div className="flex items-center gap-2 shrink-0">
                                <button
                                    type="button"
                                    onClick={() => setIsKuisModalExpanded((v) => !v)}
                                    title={isKuisModalExpanded ? 'Perkecil Tampilan' : 'Perbesar Tampilan'}
                                    aria-label={isKuisModalExpanded ? 'Perkecil Tampilan' : 'Perbesar Tampilan'}
                                    className="w-9 h-9 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center transition cursor-pointer"
                                >
                                    {isKuisModalExpanded ? (
                                        <svg className="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth="2">
                                            <path strokeLinecap="round" strokeLinejoin="round" d="M9 9L4 4m0 0v4m0-4h4m7 5l5-5m0 0v4m0-4h-4m-7 7l-5 5m0 0v-4m0 4h4m7-5l5 5m0 0v-4m0 4h-4" />
                                        </svg>
                                    ) : (
                                        <svg className="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth="2">
                                            <path strokeLinecap="round" strokeLinejoin="round" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" />
                                        </svg>
                                    )}
                                </button>
                                <button
                                    type="button"
                                    onClick={() => setKuisModalState(null)}
                                    title="Tutup Modal"
                                    aria-label="Tutup Modal"
                                    className="w-9 h-9 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center transition cursor-pointer"
                                >
                                    ✕
                                </button>
                            </div>
                        </div>

                        {/* Segmented 2-Column Tab Navigation Bar */}
                        <div className="shrink-0 border-b border-slate-200 bg-slate-50/60 px-7 pt-2">
                            <div className="grid grid-cols-2 gap-2">
                                <button
                                    type="button"
                                    onClick={() => setKuisModalStep('settings')}
                                    className={`flex items-center justify-center gap-2 px-4 py-2.5 text-xs sm:text-sm rounded-t-xl border-b-2 transition cursor-pointer ${kuisModalStep === 'settings'
                                        ? 'bg-white text-blue-600 font-semibold border-blue-600 shadow-2xs'
                                        : 'bg-transparent text-slate-500 font-medium border-transparent hover:text-slate-700 hover:bg-white/60'
                                        }`}
                                >
                                    <svg className="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth="2">
                                        <path strokeLinecap="round" strokeLinejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                                    </svg>
                                    <span>Pengaturan Kuis</span>
                                </button>
                                <button
                                    type="button"
                                    onClick={() => setKuisModalStep('questions')}
                                    className={`flex items-center justify-center gap-2 px-4 py-2.5 text-xs sm:text-sm rounded-t-xl border-b-2 transition cursor-pointer ${kuisModalStep === 'questions'
                                        ? 'bg-white text-blue-600 font-semibold border-blue-600 shadow-2xs'
                                        : 'bg-transparent text-slate-500 font-medium border-transparent hover:text-slate-700 hover:bg-white/60'
                                        }`}
                                >
                                    <svg className="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth="2">
                                        <path strokeLinecap="round" strokeLinejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    <span>Butir Soal &amp; Kunci Jawaban</span>
                                    <span className="px-2 py-0.5 rounded-full text-[11px] font-bold bg-blue-100 text-blue-700">
                                        {(kuisForm.questions || []).length} Soal
                                    </span>
                                </button>
                            </div>
                        </div>

                        {/* Scrollable Body */}
                        <form id="kuisBuilderForm" onSubmit={(e) => handleSaveKuis(e, kuisModalStep === 'settings' ? 'questions' : null)} className="flex-1 overflow-y-auto px-7 py-5 space-y-5 text-xs teacher-modal-scroll">
                            {kuisModalStep === 'settings' ? (
                                <div className="space-y-4">
                                    <div>
                                        <label className="block font-bold text-slate-700 mb-1.5">Judul Kuis <span className="text-rose-500">*</span></label>
                                        <input type="text" required value={kuisForm.title} onChange={(e) => setKuisForm((p) => ({ ...p, title: e.target.value }))} placeholder="Contoh: Kuis 1 – Variabel JavaScript" className="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold text-slate-900 focus:outline-none focus:border-blue-500" />
                                    </div>
                                    <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <div>
                                            <label className="block font-bold text-slate-700 mb-1.5">Durasi</label>
                                            <input type="text" value={kuisForm.duration} onChange={(e) => setKuisForm((p) => ({ ...p, duration: e.target.value }))} placeholder="Contoh: 20 Menit" className="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold text-slate-900 focus:outline-none focus:border-blue-500" />
                                        </div>
                                        <div>
                                            <label className="block font-bold text-slate-700 mb-1.5">KKM (Batas Lulus)</label>
                                            <input type="number" min="0" max="100" value={kuisForm.kkm} onChange={(e) => setKuisForm((p) => ({ ...p, kkm: Number(e.target.value) }))} className="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold text-slate-900 focus:outline-none focus:border-blue-500" />
                                        </div>
                                    </div>
                                    <label className="flex items-center gap-3 p-3.5 rounded-2xl border border-slate-200 bg-slate-50/70 cursor-pointer">
                                        <input
                                            type="checkbox"
                                            checked={Boolean(kuisForm.shuffleQuestions)}
                                            onChange={(e) => setKuisForm((p) => ({ ...p, shuffleQuestions: e.target.checked }))}
                                            className="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                                        />
                                        <div>
                                            <p className="font-bold text-slate-800">Acak Urutan Soal</p>
                                            <p className="text-[11px] text-slate-500">Setiap siswa akan mendapatkan urutan soal yang diacak saat memulai kuis.</p>
                                        </div>
                                    </label>

                                    {/* Aturan Percobaan Pengerjaan */}
                                    <div className="pt-2 space-y-3">
                                        <label className="block font-bold text-slate-700">Aturan Percobaan Pengerjaan</label>
                                        <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                            <button
                                                type="button"
                                                onClick={() => setKuisForm((p) => ({ ...p, allowRetake: false }))}
                                                className={`text-left p-4 rounded-2xl border-2 transition cursor-pointer flex items-start gap-3 ${!kuisForm.allowRetake
                                                    ? 'border-blue-600 bg-blue-50/60 shadow-2xs'
                                                    : 'border-slate-200 bg-white hover:border-slate-300'
                                                    }`}
                                            >
                                                <span className={`mt-0.5 w-4 h-4 rounded-full border-2 shrink-0 transition ${!kuisForm.allowRetake ? 'border-blue-600 bg-blue-600' : 'border-slate-300 bg-white'
                                                    }`} />
                                                <div>
                                                    <p className={`font-bold text-xs sm:text-sm ${!kuisForm.allowRetake ? 'text-blue-900' : 'text-slate-800'}`}>
                                                        Sekali Pengerjaan
                                                            </p>
                                                            <p className="text-[11px] text-slate-500 mt-0.5 leading-relaxed">
                                                                Siswa hanya dapat mengerjakan kuis satu kali dan tidak bisa mengulang.
                                                            </p>
                                                        </div>
                                                    </button>

                                                    <button
                                                        type="button"
                                                        onClick={() => setKuisForm((p) => ({
                                                            ...p,
                                                            allowRetake: true,
                                                            maxAttempts: p.maxAttempts || '3',
                                                            gradingMethod: p.gradingMethod || 'highest'
                                                        }))}
                                                        className={`text-left p-4 rounded-2xl border-2 transition cursor-pointer flex items-start gap-3 ${
                                                            kuisForm.allowRetake
                                                                ? 'border-blue-600 bg-blue-50/60 shadow-2xs'
                                                                : 'border-slate-200 bg-white hover:border-slate-300'
                                                        }`}
                                                    >
                                                        <span className={`mt-0.5 w-4 h-4 rounded-full border-2 shrink-0 transition ${
                                                            kuisForm.allowRetake ? 'border-blue-600 bg-blue-600' : 'border-slate-300 bg-white'
                                                        }`} />
                                                        <div>
                                                            <p className={`font-bold text-xs sm:text-sm ${kuisForm.allowRetake ? 'text-blue-900' : 'text-slate-800'}`}>
                                                                Boleh Pengerjaan Ulang
                                                            </p>
                                                            <p className="text-[11px] text-slate-500 mt-0.5 leading-relaxed">
                                                                Siswa dapat mengulang kuis jika ingin memperbaiki nilai.
                                                            </p>
                                                        </div>
                                                    </button>
                                                </div>

                                                {kuisForm.allowRetake && (
                                                    <div className="grid grid-cols-1 sm:grid-cols-2 gap-3 p-4 rounded-2xl border border-blue-200 bg-blue-50/40 transition-all duration-200">
                                                        <div>
                                                            <label className="block font-bold text-slate-700 mb-1.5">Maksimal Percobaan</label>
                                                            <select
                                                                value={kuisForm.maxAttempts || '3'}
                                                                onChange={(e) => setKuisForm((p) => ({ ...p, maxAttempts: e.target.value }))}
                                                                className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-xs sm:text-sm font-semibold text-slate-900 focus:outline-none focus:border-blue-500"
                                                            >
                                                                <option value="2">2 Kali</option>
                                                                <option value="3">3 Kali</option>
                                                                <option value="5">5 Kali</option>
                                                                <option value="unlimited">Tidak Terbatas (Unlimited)</option>
                                                            </select>
                                                        </div>
                                                        <div>
                                                            <label className="block font-bold text-slate-700 mb-1.5">Pengambilan Nilai Akhir</label>
                                                            <select
                                                                value={kuisForm.gradingMethod || 'highest'}
                                                                onChange={(e) => setKuisForm((p) => ({ ...p, gradingMethod: e.target.value }))}
                                                                className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-xs sm:text-sm font-semibold text-slate-900 focus:outline-none focus:border-blue-500"
                                                            >
                                                                <option value="highest">Nilai Tertinggi (Highest Score)</option>
                                                                <option value="latest">Nilai Terakhir (Latest Attempt)</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                )}
                                            </div>
                                        </div>
                                    ) : (
                                        <div className="space-y-4">
                                            {/* Toolbar Tambah & Import Soal */}
                                            <div className="sticky -top-5 z-20 bg-white pt-5 pb-2 -mt-5">
                                                <div className="flex flex-wrap items-center justify-between gap-3 p-3.5 rounded-2xl bg-slate-50 border border-slate-200 shadow-xs">
                                                    <div className="flex items-center gap-2 flex-wrap">
                                                        <button type="button" onClick={handleAddKuisQuestion} className="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold cursor-pointer transition">
                                                            <span>+ Tambah Soal</span>
                                                        </button>
                                                        <input ref={kuisCsvInputRef} type="file" accept=".csv,.txt" className="hidden" onChange={handleImportKuisCsv} />
                                                        <button type="button" onClick={() => kuisCsvInputRef.current?.click()} className="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-slate-300 hover:bg-slate-100 text-slate-700 font-bold cursor-pointer transition">
                                                            <span>Import Soal (CSV/Excel)</span>
                                                        </button>
                                                    </div>
                                                    <span className="text-[11px] font-bold text-slate-500">
                                                        Total: <strong className="text-slate-900">{(kuisForm.questions || []).length} Soal</strong> · Total Poin: <strong className="text-blue-600">{(kuisForm.questions || []).reduce((acc, q) => acc + Number(q.points || 10), 0)}</strong>
                                                    </span>
                                                </div>
                                            </div>

                                            {/* Daftar Kartu Soal */}
                                            <div className="space-y-4">
                                                {(kuisForm.questions || []).map((q, qIdx) => {
                                                    const isEssay = q.question_type === 'essay';
                                                    const optionLetters = ['A', 'B', 'C', 'D', 'E'];
                                                    const opts = Array.isArray(q.options) ? q.options : ['', '', '', ''];
                                                    return (
                                                        <div key={q.id || qIdx} className="p-5 rounded-2xl border border-slate-200 bg-white shadow-2xs space-y-4">
                                                            {/* Card Top Bar */}
                                                            <div className="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-slate-100">
                                                                <div className="flex items-center gap-2.5 flex-wrap">
                                                                    <span className="px-2.5 py-1 rounded-lg bg-slate-900 text-white font-extrabold text-[11px]">Soal #{qIdx + 1}</span>
                                                                    <select
                                                                        value={q.question_type || 'multiple_choice'}
                                                                        onChange={(e) => setKuisForm((prev) => ({
                                                                            ...prev,
                                                                            questions: prev.questions.map((it, idx) => idx === qIdx ? { ...it, question_type: e.target.value } : it)
                                                                        }))}
                                                                        className="px-3 py-1.5 rounded-xl border border-slate-300 bg-white font-bold text-slate-800 text-xs"
                                                                    >
                                                                        <option value="multiple_choice">Pilihan Ganda</option>
                                                                        <option value="essay">Esai / Uraian</option>
                                                                    </select>
                                                                    <div className="flex items-center gap-1.5">
                                                                        <span className="text-[11px] font-bold text-slate-500">Bobot Poin:</span>
                                                                        <input
                                                                            type="number"
                                                                            min="1"
                                                                            max="100"
                                                                            value={q.points ?? 10}
                                                                            onChange={(e) => setKuisForm((prev) => ({
                                                                                ...prev,
                                                                                questions: prev.questions.map((it, idx) => idx === qIdx ? { ...it, points: Number(e.target.value) || 1 } : it)
                                                                            }))}
                                                                            className="w-16 px-2.5 py-1 rounded-lg border border-slate-300 font-bold text-slate-900 text-center"
                                                                        />
                                                                    </div>
                                                                </div>
                                                                <div className="flex items-center gap-1.5">
                                                                    <button type="button" onClick={() => handleDuplicateKuisQuestion(qIdx)} title="Duplikat soal" className="px-2.5 py-1 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-600 font-bold text-[11px] cursor-pointer">
                                                                        Duplikat
                                                                    </button>
                                                                    <button type="button" onClick={() => handleRemoveKuisQuestion(qIdx)} title="Hapus soal" className="w-7 h-7 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 font-extrabold text-sm flex items-center justify-center cursor-pointer">
                                                                        ×
                                                                    </button>
                                                                </div>
                                                            </div>

                                                            {/* Pertanyaan & Gambar Opsional */}
                                                            <div className="space-y-2.5">
                                                                <label className="block font-bold text-slate-700">Pertanyaan <span className="text-rose-500">*</span></label>
                                                                <textarea
                                                                    rows={2}
                                                                    required
                                                                    value={q.question_text}
                                                                    onChange={(e) => setKuisForm((prev) => ({
                                                                        ...prev,
                                                                        questions: prev.questions.map((it, idx) => idx === qIdx ? { ...it, question_text: e.target.value } : it)
                                                                    }))}
                                                                    placeholder="Tuliskan pertanyaan soal di sini..."
                                                                    className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-slate-900 font-medium focus:outline-none focus:border-blue-500"
                                                                />
                                                                <input
                                                                    type="url"
                                                                    value={q.image_url || ''}
                                                                    onChange={(e) => setKuisForm((prev) => ({
                                                                        ...prev,
                                                                        questions: prev.questions.map((it, idx) => idx === qIdx ? { ...it, image_url: e.target.value } : it)
                                                                    }))}
                                                                    placeholder="URL gambar opsional (diagram / rangkaian / potongan kode)..."
                                                                    className="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-slate-50/70 text-slate-700 text-[11px] focus:outline-none focus:border-blue-500"
                                                                />
                                                            </div>

                                                            {/* Pilihan Ganda vs Esai */}
                                                            {!isEssay ? (
                                                                <div className="space-y-2">
                                                                    <div className="flex items-center justify-between">
                                                                        <label className="font-bold text-slate-700">Opsi Jawaban (Klik huruf di kiri untuk menandai Kunci Jawaban Benar)</label>
                                                                        {opts.length < 5 && (
                                                                            <button
                                                                                type="button"
                                                                                onClick={() => setKuisForm((prev) => ({
                                                                                    ...prev,
                                                                                    questions: prev.questions.map((it, idx) => idx === qIdx ? { ...it, options: [...opts, ''] } : it)
                                                                                }))}
                                                                                className="text-[11px] font-bold text-blue-600 hover:underline cursor-pointer"
                                                                            >
                                                                                + Tambah Opsi E
                                                                            </button>
                                                                        )}
                                                                    </div>
                                                                    <div className="space-y-2">
                                                                        {opts.map((optVal, oIdx) => {
                                                                            const letter = optionLetters[oIdx] || String.fromCharCode(65 + oIdx);
                                                                            const isCorrect = (q.correct_answer || 'A').toUpperCase() === letter;
                                                                            return (
                                                                                <div key={oIdx} className={`flex items-center gap-2.5 p-1.5 rounded-xl border transition ${
                                                                                    isCorrect ? 'border-emerald-400 bg-emerald-50/60' : 'border-slate-200 bg-white'
                                                                                }`}>
                                                                                    <button
                                                                                        type="button"
                                                                                        onClick={() => setKuisForm((prev) => ({
                                                                                            ...prev,
                                                                                            questions: prev.questions.map((it, idx) => idx === qIdx ? { ...it, correct_answer: letter } : it)
                                                                                        }))}
                                                                                        title={`Tandai ${letter} sebagai kunci jawaban benar`}
                                                                                        className={`w-8 h-8 rounded-lg font-extrabold text-xs flex items-center justify-center shrink-0 cursor-pointer transition ${
                                                                                            isCorrect ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'
                                                                                        }`}
                                                                                    >
                                                                                        {letter}
                                                                                    </button>
                                                                                    <input
                                                                                        type="text"
                                                                                        value={optVal}
                                                                                        onChange={(e) => setKuisForm((prev) => ({
                                                                                            ...prev,
                                                                                            questions: prev.questions.map((it, idx) => idx === qIdx ? {
                                                                                                ...it,
                                                                                                options: opts.map((ov, oi) => oi === oIdx ? e.target.value : ov)
                                                                                            } : it)
                                                                                        }))}
                                                                                        placeholder={`Masukkan teks opsi ${letter}...`}
                                                                                        className="flex-1 px-2.5 py-1.5 bg-transparent text-slate-900 font-medium focus:outline-none"
                                                                                    />
                                                                                </div>
                                                                            );
                                                                        })}
                                                                    </div>
                                                                </div>
                                                            ) : (
                                                                <div className="space-y-1.5">
                                                                    <label className="block font-bold text-slate-700">Kunci Jawaban / Rubrik Penilaian (Acuan Guru &amp; Smart Asisten)</label>
                                                                    <textarea
                                                                        rows={3}
                                                                        value={q.answer_key || ''}
                                                                        onChange={(e) => setKuisForm((prev) => ({
                                                                            ...prev,
                                                                            questions: prev.questions.map((it, idx) => idx === qIdx ? { ...it, answer_key: e.target.value } : it)
                                                                        }))}
                                                                        placeholder="Tuliskan poin-poin kunci jawaban esai yang diharapkan..."
                                                                        className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-slate-50/50 text-slate-900 font-medium focus:outline-none focus:border-blue-500"
                                                                    />

                                                                    {/* Panel Konfigurasi Smart Asisten & AI Detector */}
                                                                    <div className="mt-3 bg-indigo-50/60 border border-indigo-200/80 rounded-2xl p-4 space-y-3.5">
                                                                        <div className="flex items-center justify-between gap-2">
                                                                            <span className="text-[11px] font-extrabold uppercase tracking-wider text-indigo-700">
                                                                                Smart Asisten &amp; AI Detector
                                                                            </span>
                                                                            <span className="px-2 py-0.5 rounded-full bg-indigo-100 text-indigo-700 text-[10px] font-bold">
                                                                                Koreksi Otomatis Uraian
                                                                            </span>
                                                                        </div>

                                                                        <div className="grid grid-cols-1 sm:grid-cols-2 gap-3.5 items-start">
                                                                            <div>
                                                                                <div className="flex items-center justify-between mb-1">
                                                                                    <label className="font-bold text-slate-700">Batas Minimal Kemiripan Lulus (%)</label>
                                                                                    <span className="font-extrabold text-indigo-700 tabular-nums">{q.similarity_threshold ?? 70}%</span>
                                                                                </div>
                                                                                <div className="flex items-center gap-2.5">
                                                                                    <input
                                                                                        type="range"
                                                                                        min="50"
                                                                                        max="100"
                                                                                        value={q.similarity_threshold ?? 70}
                                                                                        onChange={(e) => setKuisForm((prev) => ({
                                                                                            ...prev,
                                                                                            questions: prev.questions.map((it, idx) => idx === qIdx ? { ...it, similarity_threshold: Number(e.target.value) } : it)
                                                                                        }))}
                                                                                        className="flex-1 accent-indigo-600 cursor-pointer"
                                                                                    />
                                                                                    <input
                                                                                        type="number"
                                                                                        min="50"
                                                                                        max="100"
                                                                                        value={q.similarity_threshold ?? 70}
                                                                                        onChange={(e) => setKuisForm((prev) => ({
                                                                                            ...prev,
                                                                                            questions: prev.questions.map((it, idx) => idx === qIdx ? { ...it, similarity_threshold: Math.max(50, Math.min(100, Number(e.target.value) || 70)) } : it)
                                                                                        }))}
                                                                                        className="w-16 px-2 py-1 rounded-lg border border-indigo-200 bg-white text-center font-bold text-slate-900 tabular-nums"
                                                                                    />
                                                                                </div>
                                                                                <p className="text-[11px] text-slate-500 mt-1">
                                                                                    Jawaban dengan kemiripan ≥ {q.similarity_threshold ?? 70}% otomatis direkomendasikan lulus penuh oleh Smart Asisten.
                                                                                </p>
                                                                            </div>

                                                                            <div className="space-y-2.5">
                                                                                <label className="flex items-start gap-2.5 p-2.5 rounded-xl bg-white/80 border border-indigo-100 cursor-pointer">
                                                                                    <input
                                                                                        type="checkbox"
                                                                                        checked={q.ai_detector_enabled !== false}
                                                                                        onChange={(e) => setKuisForm((prev) => ({
                                                                                            ...prev,
                                                                                            questions: prev.questions.map((it, idx) => idx === qIdx ? { ...it, ai_detector_enabled: e.target.checked } : it)
                                                                                        }))}
                                                                                        className="mt-0.5 w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
                                                                                    />
                                                                                    <div>
                                                                                        <p className="font-bold text-slate-800">Aktifkan AI Detector</p>
                                                                                        <p className="text-[10px] text-slate-500 leading-snug">
                                                                                            Deteksi salin-tempel (paste), pola bullet/frasa AI, dan pengisian &lt; 3 detik.
                                                                                        </p>
                                                                                    </div>
                                                                                </label>

                                                                                {q.ai_detector_enabled !== false && (
                                                                                    <div>
                                                                                        <label className="block font-bold text-slate-700 mb-1">Aksi Jika Terindikasi AI</label>
                                                                                        <select
                                                                                            value={q.ai_action || 'warn_review'}
                                                                                            onChange={(e) => setKuisForm((prev) => ({
                                                                                                ...prev,
                                                                                                questions: prev.questions.map((it, idx) => idx === qIdx ? { ...it, ai_action: e.target.value } : it)
                                                                                            }))}
                                                                                            className="w-full px-3 py-2 rounded-xl border border-indigo-200 bg-white font-semibold text-slate-800 focus:outline-none focus:border-indigo-500"
                                                                                        >
                                                                                            <option value="warn_review">Tandai Peringatan &amp; Minta Review Guru</option>
                                                                                            <option value="zero_score">Otomatis Beri Skor 0</option>
                                                                                        </select>
                                                                                    </div>
                                                                                )}
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            )}
                                                        </div>
                                                    );
                                                })}
                                            </div>
                                        </div>
                                    )}
                                </form>

                                {/* Sticky Footer */}
                                <div className="shrink-0 px-7 py-4 border-t border-slate-100 bg-slate-50/70 flex flex-wrap items-center justify-between gap-3">
                                    {kuisModalStep === 'settings' ? (
                                        <>
                                            <div className="text-xs text-slate-500 hidden sm:block">
                                                Atur identitas kuis terlebih dahulu atau langsung kelola soal.
                                            </div>
                                            <div className="flex flex-wrap items-center justify-end gap-2.5 ml-auto">
                                                <button type="button" onClick={() => setKuisModalState(null)} className="px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-slate-100 font-bold text-xs cursor-pointer transition">
                                                    Batal
                                                </button>
                                                <button type="button" onClick={(e) => handleSaveKuis(e, null)} disabled={isSavingKuisBuilder} className="px-4 py-2.5 rounded-xl border border-blue-300 bg-white text-blue-600 hover:bg-blue-50 font-bold text-xs cursor-pointer transition disabled:opacity-50">
                                                    {isSavingKuisBuilder ? 'Menyimpan...' : 'Simpan Pengaturan'}
                                                </button>
                                                <button type="submit" form="kuisBuilderForm" disabled={isSavingKuisBuilder} className="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-xs cursor-pointer transition disabled:opacity-50">
                                                    Simpan &amp; Lanjut ke Soal →
                                                </button>
                                            </div>
                                        </>
                                    ) : (
                                        <>
                                            <div className="text-xs font-semibold text-slate-600">
                                                Total: <span className="font-bold text-slate-900">{(kuisForm.questions || []).length} Soal</span>
                                                <span className="mx-2 text-slate-300">•</span>
                                                Total Poin: <span className="font-bold text-blue-600">{(kuisForm.questions || []).reduce((acc, q) => acc + Number(q.points || 0), 0)} Poin</span>
                                            </div>
                                            <div className="flex flex-wrap items-center justify-end gap-2.5">
                                                <button type="button" onClick={() => setKuisModalStep('settings')} className="px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-700 hover:bg-slate-100 font-bold text-xs cursor-pointer transition">
                                                    Kembali ke Pengaturan
                                                </button>
                                                <button type="button" onClick={(e) => handleSaveKuis(e, null)} disabled={isSavingKuisBuilder} className="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-xs cursor-pointer transition disabled:opacity-50">
                                                    {isSavingKuisBuilder ? 'Menyimpan...' : 'Simpan Semua Soal'}
                                                </button>
                                            </div>
                                        </>
                                    )}
                                </div>
                            </div>
                        </div>
                    )}

                    {/* ================= MODAL: PENILAIAN TUGAS SISWA ================= */}
                    {gradingSubmission && (
                        <div data-lenis-prevent="true" className="fixed inset-0 z-[70] bg-slate-900/65 backdrop-blur-xs flex items-center justify-center p-4">
                            <div className="flex flex-col w-full max-w-3xl max-h-[88vh] overflow-hidden rounded-3xl bg-white shadow-2xl border border-slate-200">
                                <div className="shrink-0 px-7 pt-6 pb-4 border-b border-slate-100 flex justify-between items-start gap-4">
                                    <div>
                                        <span className="text-[11px] font-bold uppercase tracking-wider text-blue-600">PENILAIAN TUGAS</span>
                                        <h3 className="text-lg font-extrabold text-slate-900 mt-0.5">
                                            {gradingSubmission.studentName} ({gradingSubmission.className})
                                        </h3>
                                    </div>
                                    <button
                                        type="button"
                                        onClick={() => setGradingSubmission(null)}
                                        aria-label="Tutup modal"
                                        className="w-8 h-8 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 flex items-center justify-center text-xl leading-none cursor-pointer transition"
                                    >
                                        &times;
                                    </button>
                                </div>

                                <form id="gradingSubmissionForm" onSubmit={handleSaveGrade} className="flex-1 overflow-y-auto px-7 py-5 space-y-5 text-xs teacher-modal-scroll">
                                    {Array.isArray(gradingSubmission.files) && gradingSubmission.files.length > 0 ? (
                                        <div className="space-y-2">
                                            <p className="text-[11px] font-bold text-slate-600 uppercase tracking-wider">Berkas Tugas Siswa ({gradingSubmission.files.length} file)</p>
                                            <div className="space-y-2">
                                                {gradingSubmission.files.map((f) => {
                                                    const isImg = /\\.(jpg|jpeg|png|gif|webp)$/i.test(f.originalName || '');
                                                    return (
                                                        <div key={f.id} className="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 flex items-center justify-between gap-3">
                                                            <div className="flex items-center gap-3 min-w-0">
                                                                <span className="w-9 h-9 rounded-xl bg-white border border-slate-200 text-blue-600 flex items-center justify-center shrink-0">
                                                                    {isImg ? (
                                                                        <svg className="w-4 h-4" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                                                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2" />
                                                                            <circle cx="8.5" cy="8.5" r="1.5" />
                                                                            <polyline points="21 15 16 10 5 21" />
                                                                        </svg>
                                                                    ) : (
                                                                        <svg className="w-4 h-4" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                                                            <path strokeLinecap="round" strokeLinejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                                        </svg>
                                                                    )}
                                                                </span>
                                                                <span className="font-bold text-slate-800 truncate">{f.originalName}</span>
                                                            </div>
                                                            <a href={f.downloadUrl} target="_blank" rel="noopener noreferrer" className="px-3.5 py-1.5 rounded-xl bg-white border border-slate-200 text-blue-600 font-bold hover:bg-blue-50 hover:border-blue-200 shrink-0 transition">
                                                                Buka / Preview File
                                                            </a>
                                                        </div>
                                                    );
                                                })}
                                            </div>
                                        </div>
                                    ) : gradingSubmission.fileName && (
                                        <div className="space-y-2">
                                            <p className="text-[11px] font-bold text-slate-600 uppercase tracking-wider">Berkas Tugas Siswa</p>
                                            <div className="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 flex items-center justify-between gap-3">
                                                <div className="flex items-center gap-3 min-w-0">
                                                    <span className="w-9 h-9 rounded-xl bg-white border border-slate-200 text-blue-600 flex items-center justify-center shrink-0">
                                                        <svg className="w-4 h-4" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                                            <path strokeLinecap="round" strokeLinejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                        </svg>
                                                    </span>
                                                    <p className="font-bold text-slate-900 truncate">{gradingSubmission.fileName}</p>
                                                </div>
                                                {gradingSubmission.fileUrl && (
                                                    <a href={gradingSubmission.fileUrl} target="_blank" rel="noopener noreferrer" className="px-3.5 py-1.5 rounded-xl bg-white border border-slate-200 text-blue-600 font-bold hover:bg-blue-50 hover:border-blue-200 shrink-0 transition">
                                                        Buka / Preview File
                                                    </a>
                                                )}
                                            </div>
                                        </div>
                                    )}

                                    {gradingSubmission.gdriveLink && (
                                        <div className="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 flex items-center justify-between gap-3">
                                            <div className="flex items-center gap-3 min-w-0">
                                                <span className="w-9 h-9 rounded-xl bg-white border border-slate-200 text-indigo-600 flex items-center justify-center shrink-0">
                                                    <svg className="w-4 h-4" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                                        <path strokeLinecap="round" strokeLinejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                                                    </svg>
                                                </span>
                                                <div className="min-w-0">
                                                    <p className="text-[11px] font-bold text-indigo-700">Link Google Drive Siswa</p>
                                                    <p className="font-semibold text-slate-800 truncate">{gradingSubmission.gdriveLink}</p>
                                                </div>
                                            </div>
                                            <a href={gradingSubmission.gdriveLink} target="_blank" rel="noopener noreferrer" className="px-3.5 py-1.5 rounded-xl bg-white border border-slate-200 text-indigo-600 font-bold hover:bg-indigo-50 shrink-0 transition">
                                                Buka / Preview File
                                            </a>
                                        </div>
                                    )}

                                    {gradingSubmission.answerText && gradingSubmission.answerText !== '-' && (
                                        <div className="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80">
                                            <p className="font-bold text-slate-700 mb-1">Catatan Siswa</p>
                                            <p className="text-slate-600 leading-relaxed">{gradingSubmission.answerText}</p>
                                        </div>
                                    )}

                                    <div>
                                        <label className="font-bold text-slate-700 block mb-2">Keputusan Review</label>
                                        <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                            <button
                                                type="button"
                                                onClick={() => setGradingReviewStatus('approved')}
                                                className={`py-2.5 px-4 rounded-xl border font-bold text-sm cursor-pointer transition flex items-center justify-center gap-2 ${
                                                    gradingReviewStatus === 'approved' ? 'bg-emerald-600 text-white border-emerald-600 shadow-xs' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50'
                                                }`}
                                            >
                                                <span>✓ Terima Tugas</span>
                                            </button>
                                            <button
                                                type="button"
                                                onClick={() => setGradingReviewStatus('rejected')}
                                                className={`py-2.5 px-4 rounded-xl border font-bold text-sm cursor-pointer transition flex items-center justify-center gap-2 ${
                                                    gradingReviewStatus === 'rejected' ? 'bg-rose-600 text-white border-rose-600 shadow-xs' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50'
                                                }`}
                                            >
                                                <span>✕ Tolak / Perlu Revisi</span>
                                            </button>
                                        </div>
                                    </div>

                                    {gradingReviewStatus === 'approved' ? (
                                        <>
                                            <div className="space-y-2">
                                                <label className="font-bold text-slate-700 block">Checklist Kriteria Tugas</label>
                                                <div className="space-y-2">
                                                    {DEFAULT_TASK_CHECKLIST.map((criterion, cIdx) => {
                                                        const isChecked = Boolean(gradingChecklist[cIdx]);
                                                        return (
                                                            <button
                                                                key={cIdx}
                                                                type="button"
                                                                onClick={() => setGradingChecklist((prev) => prev.map((val, i) => (i === cIdx ? !val : val)))}
                                                                className={`w-full text-left px-4 py-2.5 rounded-xl border flex items-center gap-3 text-sm transition cursor-pointer ${
                                                                    isChecked ? 'bg-emerald-50/70 border-emerald-300 text-slate-900' : 'bg-white border-slate-200 text-slate-600 hover:bg-slate-50'
                                                                }`}
                                                            >
                                                                <span className={`w-5 h-5 rounded-full flex items-center justify-center shrink-0 transition ${isChecked ? 'bg-emerald-500 text-white' : 'bg-slate-200 text-transparent'}`}>
                                                                    <Icons.Check className="w-3 h-3 text-white" />
                                                                </span>
                                                                <span className="font-medium leading-snug">{criterion}</span>
                                                            </button>
                                                        );
                                                    })}
                                                </div>
                                            </div>

                                            <div>
                                                <label className="font-bold text-slate-700 block mb-1.5">Nilai (0 - 100) <span className="text-rose-500">*</span></label>
                                                <input
                                                    type="number"
                                                    min="0"
                                                    max="100"
                                                    required
                                                    value={gradingScoreInput}
                                                    onChange={(e) => setGradingScoreInput(e.target.value)}
                                                    placeholder="Contoh: 90"
                                                    className="w-full max-w-xs bg-white border border-slate-300 rounded-xl px-4 py-2.5 text-sm font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500"
                                                />
                                            </div>

                                            <div>
                                                <label className="font-bold text-slate-700 block mb-1.5">Catatan / Feedback Reviewer untuk Siswa (Opsional)</label>
                                                <textarea
                                                    rows="3"
                                                    value={gradingFeedbackInput}
                                                    onChange={(e) => setGradingFeedbackInput(e.target.value)}
                                                    placeholder={`Halo ${gradingSubmission.studentName}, pekerjaanmu sudah bagus dan sesuai instruksi. Pertahankan!`}
                                                    className="w-full bg-white border border-slate-300 rounded-xl px-4 py-2.5 text-xs font-medium text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500"
                                                ></textarea>
                                            </div>
                                        </>
                                    ) : (
                                        <div>
                                            <label className="font-bold text-rose-700 block mb-1.5">Catatan Revisi / Alasan Penolakan (Wajib Diisi) <span className="text-rose-500">*</span></label>
                                            <textarea
                                                rows="3"
                                                required
                                                minLength={5}
                                                value={gradingFeedbackInput}
                                                onChange={(e) => setGradingFeedbackInput(e.target.value)}
                                                placeholder="Jelaskan bagian mana yang kurang tepat atau perlu diperbaiki oleh siswa sebelum mengumpulkan ulang..."
                                                className="w-full bg-white border border-rose-300 rounded-xl px-4 py-2.5 text-xs font-medium text-slate-900 focus:outline-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500"
                                            ></textarea>
                                        </div>
                                    )}
                                </form>

                                <div className="shrink-0 px-7 py-4 border-t border-slate-100 bg-slate-50/70 flex items-center justify-end gap-3">
                                    <button type="button" onClick={() => setGradingSubmission(null)} className="px-4 py-2.5 rounded-xl border border-slate-200 bg-white font-bold text-xs text-slate-600 hover:bg-slate-50 cursor-pointer transition">
                                        Batal
                                    </button>
                                    <button
                                        type="submit"
                                        form="gradingSubmissionForm"
                                        disabled={isSavingGrade}
                                        className={`px-5 py-2.5 rounded-xl text-white font-bold text-xs shadow-sm cursor-pointer disabled:opacity-50 transition ${
                                            gradingReviewStatus === 'rejected' ? 'bg-rose-600 hover:bg-rose-700' : 'bg-blue-600 hover:bg-blue-700'
                                        }`}
                                    >
                                        {isSavingGrade ? 'Menyimpan...' : gradingReviewStatus === 'rejected' ? 'Tolak & Minta Revisi Siswa' : 'Simpan Nilai & Selesaikan Review'}
                                    </button>
                                </div>
                            </div>
                        </div>
                    )}

                    {/* ================= MODAL: DETAIL & PENILAIAN KUIS SISWA ================= */}
                    {activeQuizAttempt && (
                        <div data-lenis-prevent="true" className="fixed inset-0 z-[65] bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
                            <div className="bg-white rounded-3xl max-w-2xl w-full p-6 shadow-2xl border border-slate-200 max-h-[90vh] flex flex-col">
                                <div className="flex justify-between items-start gap-4 pb-4 border-b border-slate-100">
                                    <div>
                                        <div className="flex items-center gap-2 flex-wrap mb-1.5">
                                            <span className="px-2.5 py-0.5 rounded-md bg-blue-50 text-blue-700 border border-blue-200 text-[11px] font-extrabold">{activeQuizAttempt.courseTitle}</span>
                                            <span className="px-2.5 py-0.5 rounded-md bg-slate-100 text-slate-700 text-[11px] font-bold">{activeQuizAttempt.moduleTitle}</span>
                                        </div>
                                        <h3 className="text-lg font-black text-slate-900">{activeQuizAttempt.quizTitle}</h3>
                                        <p className="text-xs text-slate-500 mt-0.5">Siswa: <span className="font-bold text-slate-800">{activeQuizAttempt.studentName}</span> ({activeQuizAttempt.className}) · {activeQuizAttempt.submittedAt}</p>
                                    </div>
                                    <button type="button" onClick={() => setActiveQuizAttempt(null)} className="p-2 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 cursor-pointer">✕</button>
                                </div>
                                <div className="overflow-y-auto flex-1 py-4 space-y-3">
                                    <form onSubmit={handleSaveQuizAttemptGrade} className="space-y-3 text-xs">
                                        <div className="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                            <div>
                                                <label className="block font-bold text-slate-700 mb-1">Nilai Akhir (0-100)</label>
                                                <input type="number" min="0" max="100" required value={quizAttemptGradeForm.teacherScore} onChange={(e) => setQuizAttemptGradeForm((p) => ({ ...p, teacherScore: e.target.value }))} className="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold text-slate-900" />
                                            </div>
                                            <div className="sm:col-span-2">
                                                <label className="block font-bold text-slate-700 mb-1">Catatan Guru</label>
                                                <input type="text" value={quizAttemptGradeForm.teacherNote} onChange={(e) => setQuizAttemptGradeForm((p) => ({ ...p, teacherNote: e.target.value }))} className="w-full px-3 py-2 rounded-xl border border-slate-200 text-slate-800" />
                                            </div>
                                        </div>
                                        <div className="flex justify-end gap-2 pt-2">
                                            <button type="button" onClick={() => setActiveQuizAttempt(null)} className="px-4 py-2 rounded-xl border border-slate-200 font-bold text-slate-600 cursor-pointer">Tutup</button>
                                            <button type="submit" disabled={isSavingQuizAttemptGrade} className="px-5 py-2 rounded-xl bg-blue-600 text-white font-bold cursor-pointer">{isSavingQuizAttemptGrade ? 'Menyimpan...' : 'Simpan Nilai Kuis'}</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    )}

                    {/* ================= MODAL: DETAIL & NILAI JAWABAN URAIAN ================= */}
                    {activeEssayAnswer && (
                        <div data-lenis-prevent="true" className="fixed inset-0 z-[65] bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
                            <div className="bg-white rounded-3xl max-w-xl w-full p-6 shadow-2xl border border-slate-200 max-h-[90vh] flex flex-col">
                                <div className="flex justify-between items-start gap-4 pb-4 border-b border-slate-100">
                                    <div>
                                        <span className="px-2.5 py-0.5 rounded-md bg-purple-50 text-purple-700 border border-purple-200 text-[11px] font-extrabold">{activeEssayAnswer.quizTitle}</span>
                                        <h3 className="text-lg font-black text-slate-900 mt-1">{activeEssayAnswer.studentName}</h3>
                                        <p className="text-xs text-slate-500">{activeEssayAnswer.className} · {activeEssayAnswer.submittedAt}</p>
                                    </div>
                                    <button type="button" onClick={() => setActiveEssayAnswer(null)} className="p-2 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 cursor-pointer">✕</button>
                                </div>
                                <form onSubmit={handleSaveEssayAnswerGradeFromTab} className="space-y-3.5 pt-4 text-xs overflow-y-auto">
                                    <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div className="p-3.5 rounded-2xl border border-slate-200 bg-white space-y-2">
                                            <div className="flex items-center justify-between gap-2">
                                                <span className="font-bold text-slate-600">Skor Kemiripan Kunci Jawaban</span>
                                                <span className={`font-extrabold tabular-nums ${
                                                    (activeEssayAnswer.similarityPercentage ?? 0) >= (activeEssayAnswer.similarityThreshold ?? 70)
                                                        ? 'text-emerald-600'
                                                        : 'text-amber-600'
                                                }`}>
                                                    {activeEssayAnswer.similarityPercentage ?? 0}% Sesuai Rubrik
                                                </span>
                                            </div>
                                            <div className="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                                                <div
                                                    className={`h-full rounded-full transition-all ${
                                                        (activeEssayAnswer.similarityPercentage ?? 0) >= (activeEssayAnswer.similarityThreshold ?? 70)
                                                            ? 'bg-emerald-500'
                                                            : 'bg-amber-500'
                                                    }`}
                                                    style={{ width: `${Math.min(100, Math.max(0, activeEssayAnswer.similarityPercentage ?? 0))}%` }}
                                                />
                                            </div>
                                            <p className="text-[11px] text-slate-500">
                                                Batas minimal lulus: <strong>{activeEssayAnswer.similarityThreshold ?? 70}%</strong> · Saran skor: <strong className="text-slate-800">{activeEssayAnswer.autoScore ?? 0}/{activeEssayAnswer.maxScore ?? 20}</strong>
                                            </p>
                                        </div>

                                        <div className={`p-3.5 rounded-2xl border space-y-1.5 ${
                                            activeEssayAnswer.isAiGenerated
                                                ? 'border-rose-200 bg-rose-50/70'
                                                : 'border-emerald-200 bg-emerald-50/60'
                                        }`}>
                                            <span className="block font-bold text-slate-600">Status AI Detector</span>
                                            {activeEssayAnswer.isAiGenerated ? (
                                                <span className="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-rose-100 text-rose-700 font-extrabold text-[11px]">
                                                    ⚠ Terindikasi AI • Keyakinan {activeEssayAnswer.aiConfidence ?? 0}%
                                                </span>
                                            ) : (
                                                <span className="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-700 font-extrabold text-[11px]">
                                                    ✓ Ketikan Asli Siswa
                                                </span>
                                            )}
                                            <p className="text-[11px] text-slate-600 leading-snug">
                                                {activeEssayAnswer.isAiGenerated
                                                    ? (activeEssayAnswer.aiReason || 'Terdeteksi paste & pola bahasa AI')
                                                    : (activeEssayAnswer.typingDurationSeconds !== null && activeEssayAnswer.typingDurationSeconds !== undefined
                                                        ? `Durasi mengetik: ${activeEssayAnswer.typingDurationSeconds} detik · Paste: ${activeEssayAnswer.pasteCount ?? 0}x`
                                                        : `Paste terdeteksi: ${activeEssayAnswer.pasteCount ?? 0}x`)}
                                            </p>
                                        </div>
                                    </div>

                                    <div className="p-3.5 rounded-2xl bg-slate-50 border border-slate-200">
                                        <p className="font-bold text-slate-700 mb-1">Jawaban Siswa</p>
                                        <p className="text-slate-800 whitespace-pre-wrap">{activeEssayAnswer.answerText || '(Jawaban kosong)'}</p>
                                    </div>
                                    <div className="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                        <div>
                                            <label className="block font-bold text-slate-700 mb-1">Nilai Akhir (0-100)</label>
                                            <input type="number" min="0" max="100" required value={essayGradeForm.finalScore} onChange={(e) => setEssayGradeForm((p) => ({ ...p, finalScore: e.target.value }))} className="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold text-slate-900" />
                                        </div>
                                        <div className="sm:col-span-2">
                                            <label className="block font-bold text-slate-700 mb-1">Catatan Guru</label>
                                            <input type="text" value={essayGradeForm.teacherNote} onChange={(e) => setEssayGradeForm((p) => ({ ...p, teacherNote: e.target.value }))} className="w-full px-3 py-2 rounded-xl border border-slate-200 text-slate-800" />
                                        </div>
                                    </div>
                                    <div className="flex justify-end gap-2 pt-2">
                                        <button type="button" onClick={() => setActiveEssayAnswer(null)} className="px-4 py-2 rounded-xl border border-slate-200 font-bold text-slate-600 cursor-pointer">Tutup</button>
                                        <button type="submit" disabled={isSavingEssayGrade} className="px-5 py-2 rounded-xl bg-blue-600 text-white font-bold cursor-pointer">{isSavingEssayGrade ? 'Menyimpan...' : 'Simpan Nilai'}</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    )}

                    {/* ================= MODAL: BUAT / EDIT TUGAS ================= */}
                    {assignmentModalOpen && (
                        <div data-lenis-prevent="true" className="fixed inset-0 z-[60] bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
                            <div className="bg-white rounded-3xl max-w-xl w-full p-6 shadow-2xl border border-slate-200 max-h-[90vh] overflow-y-auto">
                                <div className="flex justify-between items-center pb-3 border-b border-slate-100 mb-4">
                                    <h3 className="text-base font-extrabold text-slate-900">{editingAssignmentId ? 'Edit Tugas' : 'Buat Tugas Baru'}</h3>
                                    <button type="button" onClick={() => setAssignmentModalOpen(false)} className="w-8 h-8 rounded-xl text-slate-400 hover:bg-slate-100 cursor-pointer">&times;</button>
                                </div>
                                <form onSubmit={handleSaveAssignment} className="space-y-4 text-xs">
                                    <div>
                                        <label className="block font-bold text-slate-700 mb-1">Judul Tugas *</label>
                                        <input type="text" required value={assignmentForm.title} onChange={(e) => setAssignmentForm((p) => ({ ...p, title: e.target.value }))} className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200" />
                                    </div>
                                    <div className="grid grid-cols-2 gap-3">
                                        <div>
                                            <label className="block font-bold text-slate-700 mb-1">Kelas Target</label>
                                            <input type="text" value={assignmentForm.classesText} onChange={(e) => setAssignmentForm((p) => ({ ...p, classesText: e.target.value }))} className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200" />
                                        </div>
                                        <div>
                                            <label className="block font-bold text-slate-700 mb-1">Batas Waktu</label>
                                            <input type="text" value={assignmentForm.dueDate} onChange={(e) => setAssignmentForm((p) => ({ ...p, dueDate: e.target.value }))} className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200" />
                                        </div>
                                    </div>
                                    <div>
                                        <label className="block font-bold text-slate-700 mb-1">Deskripsi / Instruksi</label>
                                        <textarea rows={3} value={assignmentForm.description} onChange={(e) => setAssignmentForm((p) => ({ ...p, description: e.target.value }))} className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200" />
                                    </div>
                                    <div>
                                        <label className="block font-bold text-slate-700 mb-1">Kunci Jawaban / Rubrik</label>
                                        <textarea rows={3} value={assignmentForm.answerKey} onChange={(e) => setAssignmentForm((p) => ({ ...p, answerKey: e.target.value }))} className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200" />
                                    </div>
                                    <div className="flex justify-end gap-2 pt-2">
                                        <button type="button" onClick={() => setAssignmentModalOpen(false)} className="px-4 py-2 rounded-xl border border-slate-200 font-bold text-slate-600 cursor-pointer">Batal</button>
                                        <button type="submit" className="px-5 py-2 rounded-xl bg-blue-600 text-white font-bold cursor-pointer">Simpan Tugas</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    )}

                    {/* ================= MODAL: PRATINJAU TAMPILAN SISWA ================= */}
                    {showCoursePreviewModal && (() => {
                        var visibleModules = (currentModulesList || []).map((mod) => ({
                            ...mod,
                            visibleLessons: (mod.lessons || []).filter((l) => !l.isHidden),
                        }));
                        var allVisibleLessons = visibleModules.flatMap((m) =>
                            m.visibleLessons.map((l) => ({ ...l, moduleTitle: m.title }))
                        );
                        var activePreviewLesson = allVisibleLessons.find((l) => l.id === previewLessonId) || allVisibleLessons[0] || null;
                        var activeDbQuiz = activePreviewLesson?.type === 'kuis'
                            ? ((window.__DB_QUIZZES__ && window.__DB_QUIZZES__[activePreviewLesson.id]) || null)
                            : null;
                        var previewQuestions = activeDbQuiz?.questions?.length
                            ? activeDbQuiz.questions
                            : (activePreviewLesson?.questions || []);

                        return (
                            <div data-lenis-prevent="true" className="fixed inset-0 z-[75] bg-slate-900/65 backdrop-blur-xs flex items-center justify-center p-3 sm:p-5">
                                <div className="bg-white rounded-3xl w-full max-w-5xl max-h-[90vh] flex flex-col overflow-hidden shadow-2xl border border-slate-200">
                                    <div className="shrink-0 px-6 py-4 border-b border-slate-100 flex items-center justify-between gap-4 bg-slate-50/70">
                                        <div className="min-w-0">
                                            <div className="flex items-center gap-2 flex-wrap">
                                                <span className="px-2 py-0.5 rounded-md bg-blue-100 text-blue-700 text-[10px] font-extrabold uppercase tracking-wider">
                                                    Pratinjau Tampilan Siswa
                                                </span>
                                                <span className={`px-2 py-0.5 rounded-md text-[10px] font-bold ${
                                                    statusPembelajaran === 'Terbit' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700'
                                                }`}>
                                                    {statusPembelajaran}
                                                </span>
                                                {selectedPublishCount > 0 && (
                                                    <span className="text-[11px] font-semibold text-slate-500">
                                                        • {selectedPublishClassObjects.map((c) => c.code).join(', ')}
                                                    </span>
                                                )}
                                            </div>
                                            <h3 className="text-base sm:text-lg font-extrabold text-slate-900 mt-1 truncate">
                                                {judulPembelajaran || 'Pembelajaran'}
                                            </h3>
                                        </div>
                                        <button
                                            type="button"
                                            onClick={() => setShowCoursePreviewModal(false)}
                                            className="w-9 h-9 rounded-xl bg-white border border-slate-200 hover:bg-slate-100 text-slate-600 flex items-center justify-center cursor-pointer shrink-0"
                                        >
                                            ✕
                                        </button>
                                    </div>

                                    <div className="flex-1 overflow-y-auto grid grid-cols-1 lg:grid-cols-12 teacher-modal-scroll">
                                        <div className="lg:col-span-4 border-b lg:border-b-0 lg:border-r border-slate-100 bg-slate-50/40 p-4 space-y-3 overflow-y-auto">
                                            <p className="text-[11px] font-extrabold uppercase tracking-wider text-slate-500 px-1">
                                                Daftar Modul ({visibleModules.length})
                                            </p>
                                            {visibleModules.length === 0 ? (
                                                <p className="text-xs text-slate-400 px-1">Belum ada modul yang ditambahkan.</p>
                                            ) : (
                                                visibleModules.map((mod, mIdx) => (
                                                    <div key={mod.id} className="space-y-1.5">
                                                        <p className="text-xs font-extrabold text-slate-800 px-1">
                                                            {mIdx + 1}. {mod.title}
                                                        </p>
                                                        <div className="space-y-1">
                                                            {mod.visibleLessons.length === 0 ? (
                                                                <p className="text-[11px] text-slate-400 italic px-2">Tidak ada materi/kuis aktif</p>
                                                            ) : (
                                                                mod.visibleLessons.map((les) => {
                                                                    var isActive = activePreviewLesson?.id === les.id;
                                                                    return (
                                                                        <button
                                                                            key={les.id}
                                                                            type="button"
                                                                            onClick={() => setPreviewLessonId(les.id)}
                                                                            className={`w-full text-left px-3 py-2 rounded-xl text-xs transition cursor-pointer flex items-center justify-between gap-2 ${
                                                                                isActive
                                                                                    ? 'bg-blue-600 text-white font-bold shadow-2xs'
                                                                                    : 'bg-white border border-slate-200/80 text-slate-700 hover:border-blue-300 font-medium'
                                                                            }`}
                                                                        >
                                                                            <span className="truncate">{les.title}</span>
                                                                            <span className={`px-1.5 py-0.5 rounded text-[10px] font-bold uppercase shrink-0 ${
                                                                                isActive
                                                                                    ? 'bg-white/20 text-white'
                                                                                    : les.type === 'kuis'
                                                                                    ? 'bg-purple-50 text-purple-700'
                                                                                    : 'bg-blue-50 text-blue-700'
                                                                            }`}>
                                                                                {les.type === 'kuis' ? 'Kuis' : 'Materi'}
                                                                            </span>
                                                                        </button>
                                                                    );
                                                                })
                                                            )}
                                                        </div>
                                                    </div>
                                                ))
                                            )}
                                        </div>

                                        <div className="lg:col-span-8 p-6 space-y-5 overflow-y-auto">
                                            {!activePreviewLesson ? (
                                                <div className="space-y-2 py-8 text-center">
                                                    <p className="text-sm font-bold text-slate-700">{judulPembelajaran || 'Pembelajaran'}</p>
                                                    <p className="text-xs text-slate-500 max-w-md mx-auto">{deskripsiSingkat || 'Belum ada materi atau kuis aktif untuk dipratinjau.'}</p>
                                                </div>
                                            ) : activePreviewLesson.type === 'kuis' ? (
                                                <div className="space-y-4">
                                                    <div className="p-4 rounded-2xl bg-purple-50/70 border border-purple-200/80 space-y-2">
                                                        <div className="flex items-center justify-between gap-2 flex-wrap">
                                                            <span className="text-[11px] font-extrabold uppercase tracking-wider text-purple-700">
                                                                {activePreviewLesson.moduleTitle}
                                                            </span>
                                                            <span className="text-[11px] font-bold text-purple-700">
                                                                Durasi: {activeDbQuiz?.duration || activePreviewLesson.duration || '20 Menit'} • KKM: {activeDbQuiz?.kkm ?? activePreviewLesson.kkm ?? 75}
                                                            </span>
                                                        </div>
                                                        <h4 className="text-lg font-black text-slate-900">{activeDbQuiz?.title || activePreviewLesson.title}</h4>
                                                        <p className="text-xs text-slate-600">
                                                            Jumlah Soal: <strong>{previewQuestions.length} Soal</strong> • Aturan: <strong>{(activeDbQuiz?.allowRetake ?? activePreviewLesson.allowRetake) ? 'Boleh Pengerjaan Ulang' : 'Sekali Pengerjaan'}</strong>
                                                        </p>
                                                    </div>

                                                    {previewQuestions.length === 0 ? (
                                                        <div className="p-6 rounded-2xl border border-dashed border-slate-200 text-center text-xs text-slate-500">
                                                            Belum ada butir soal pada kuis ini. Tambahkan soal melalui tombol <strong>Kelola Soal</strong> di tab Kurikulum.
                                                        </div>
                                                    ) : (
                                                        <div className="space-y-3">
                                                            {previewQuestions.map((pq, pIdx) => {
                                                                var qText = pq.question_text ?? pq.question ?? '';
                                                                var qType = pq.question_type || (pq.type === 'essay' ? 'essay' : 'multiple_choice');
                                                                var opts = Array.isArray(pq.options) ? pq.options.filter(Boolean) : [pq.optionA, pq.optionB, pq.optionC, pq.optionD].filter(Boolean);
                                                                return (
                                                                    <div key={pq.id || pIdx} className="p-4 rounded-2xl border border-slate-200 bg-white space-y-2 text-xs">
                                                                        <div className="flex items-center justify-between gap-2">
                                                                            <span className="font-extrabold text-slate-800">Soal {pIdx + 1}</span>
                                                                            <span className="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 font-bold text-[10px]">
                                                                                {qType === 'essay' ? 'Esai / Uraian' : 'Pilihan Ganda'} • {pq.points ?? pq.maxScore ?? 10} Poin
                                                                            </span>
                                                                        </div>
                                                                        <p className="text-slate-800 font-medium leading-relaxed">{qText}</p>
                                                                        {qType !== 'essay' && opts.length > 0 && (
                                                                            <div className="grid grid-cols-1 sm:grid-cols-2 gap-1.5 pt-1">
                                                                                {opts.map((opt, oIdx) => (
                                                                                    <div key={oIdx} className="px-3 py-1.5 rounded-lg border border-slate-200 bg-slate-50 text-slate-700">
                                                                                        <span className="font-bold mr-1.5">{['A', 'B', 'C', 'D', 'E'][oIdx]}.</span>{opt}
                                                                                    </div>
                                                                                ))}
                                                                            </div>
                                                                        )}
                                                                    </div>
                                                                );
                                                            })}
                                                        </div>
                                                    )}
                                                </div>
                                            ) : (
                                                <div className="space-y-4">
                                                    <div className="border-b border-slate-100 pb-3">
                                                        <span className="text-[11px] font-extrabold uppercase tracking-wider text-blue-600">
                                                            {activePreviewLesson.moduleTitle}
                                                        </span>
                                                        <h4 className="text-xl font-black text-slate-900 mt-1">{activePreviewLesson.title}</h4>
                                                        <span className="inline-block mt-1.5 px-2.5 py-0.5 rounded-md bg-blue-50 text-blue-700 text-[11px] font-bold">
                                                            Estimasi Baca: {activePreviewLesson.duration || '15 Menit'}
                                                        </span>
                                                    </div>
                                                    <div className="prose prose-sm max-w-none text-slate-700 text-xs sm:text-sm leading-relaxed whitespace-pre-wrap">
                                                        {activePreviewLesson.content || 'Belum ada konten bacaan untuk materi ini.'}
                                                    </div>
                                                </div>
                                            )}
                                        </div>
                                    </div>

                                    <div className="shrink-0 px-6 py-3.5 border-t border-slate-100 bg-slate-50/70 flex items-center justify-between gap-3">
                                        <span className="text-[11px] text-slate-500">
                                            Item yang disembunyikan dari siswa tidak ditampilkan pada pratinjau ini.
                                        </span>
                                        <div className="flex items-center gap-2.5">
                                            <a
                                                href="/siswa/evaluasi"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                className="px-4 py-2 rounded-xl border border-blue-200 bg-blue-50 text-blue-700 hover:bg-blue-100 text-xs font-bold transition"
                                            >
                                                Buka Portal Siswa ↗
                                            </a>
                                            <button
                                                type="button"
                                                onClick={() => setShowCoursePreviewModal(false)}
                                                className="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold cursor-pointer transition"
                                            >
                                                Tutup Pratinjau
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        );
                    })()}

                    {/* ================= TOAST NOTIFICATION ================= */}
                    {curriculumToast && (
                        <div className={`fixed bottom-5 right-5 z-[90] px-4 py-3 rounded-2xl shadow-xl border text-xs font-bold flex items-center gap-2 ${
                            curriculumToast.type === 'error' ? 'bg-rose-600 text-white border-rose-500' : 'bg-slate-900 text-white border-slate-700'
                        }`}>
                            <span>{curriculumToast.message}</span>
                        </div>
                    )}
                </div>
            );
        }

        const root = ReactDOM.createRoot(document.getElementById('root'));
        root.render(<TeacherPortalApp />);
