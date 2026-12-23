import React, { useState } from 'react';
import { 
  Pencil, 
  X, 
  Lock, 
  Sparkles, 
  Check, 
  User
} from 'lucide-react';

export default function StudentDashboard() {
  // ================= 1. STATE MANAGEMENT =================
  const [hair, setHair] = useState('cepak'); // 'layer' | 'undercut' | 'samping' | 'cepak'
  const [mouth, setMouth] = useState('fokus'); // 'senyum' | 'ceria' | 'fokus'
  const [accessory, setAccessory] = useState('bulat'); // 'none' | 'kotak' | 'bulat'
  const [posture, setPosture] = useState('standar'); // 'standar' | 'tegap' | 'ramping'
  const [showEditModal, setShowEditModal] = useState(false);

  // Student info state
  const [studentInfo] = useState({
    name: 'Rizky Pratama',
    nisn: '0081234567',
    academicYear: '2026/2027',
    homeroomTeacher: 'Budi, S.Kom',
    attendanceNo: '12',
    class: 'X RPL 1',
    role: 'Siswa',
    gender: 'Laki-laki'
  });

  // Hair style mapping to specific generated asset
  const getHairAssetUrl = () => {
    switch(hair) {
      case 'cepak':
        return '/assets/avatars/generated/hair_cepak.png';
      case 'undercut':
        return '/assets/avatars/generated/hair_undercut.png';
      case 'samping':
        return '/assets/avatars/generated/hair_samping.png';
      case 'layer':
      default:
        return '/assets/avatars/generated/hair_layer.png';
    }
  };

  // Duolingo-style 3D Button Class Generator
  const getDuolingoBtnClass = (isActive) => {
    const base = "border-2 border-b-[4px] hover:bg-slate-50 active:border-b-2 active:translate-y-[2px] transition-all flex flex-col items-center justify-center p-3.5 rounded-2xl cursor-pointer text-center gap-1.5 select-none font-bold text-xs";
    if (isActive) {
      return `${base} border-blue-500 bg-blue-50 text-blue-700 shadow-sm`;
    }
    return `${base} border-slate-200 bg-white text-slate-600 hover:border-slate-300`;
  };

  // Dynamic Scale & Transform for Posture
  const getPostureStyle = () => {
    if (posture === 'tegap') return { transform: 'scale(1.06) translateY(-4px)' };
    if (posture === 'ramping') return { transform: 'scale(0.95) translateY(4px)' };
    return { transform: 'scale(1.0) translateY(0px)' };
  };

  // Render Layered Custom Mascot Avatar (512x512 Coordinate Accuracy)
  const renderAvatarGraphic = () => {
    const currentHairImg = getHairAssetUrl();

    return (
      <div 
        className="w-full h-full relative flex items-center justify-center overflow-hidden transition-transform duration-200"
        style={getPostureStyle()}
      >
        {/* Layer 1: Base Character with Selected Hair Style */}
        <img 
          src={currentHairImg} 
          alt="SMK Mutuharjo Mascot" 
          className="w-full h-full object-cover scale-110 object-top select-none pointer-events-none"
        />

        {/* Layer 2: Dynamic Facial Expression & Eyewear Overlay (Exact 512x512 Coordinate Matching) */}
        <div className="absolute inset-0 pointer-events-none flex items-center justify-center">
          <svg viewBox="0 0 512 512" className="w-full h-full">
            
            {/* EKSPRESI: CERIA & TAWA (Mulut terbuka lebar tertawa gembira + rona pipi) */}
            {mouth === 'ceria' && (
              <g>
                {/* Menutup senyum standar */}
                <ellipse cx="256" cy="280" rx="30" ry="14" fill="#fac8ad" />
                {/* Mulut tawa gembira dengan gigi putih & lidah */}
                <path d="M236 274 Q256 304 276 274 Z" fill="#b91c1c" stroke="#331c18" strokeWidth="4" strokeLinejoin="round" />
                <path d="M242 276 Q256 286 270 276" fill="#ffffff" />
                {/* Blush cheeks */}
                <ellipse cx="188" cy="272" rx="16" ry="9" fill="#fb7185" opacity="0.5" />
                <ellipse cx="324" cy="272" rx="16" ry="9" fill="#fb7185" opacity="0.5" />
              </g>
            )}

            {/* EKSPRESI: FOKUS BELAJAR (Mulut datar fokus & alis konsentrasi) */}
            {mouth === 'fokus' && (
              <g>
                {/* Menutup senyum standar */}
                <ellipse cx="256" cy="280" rx="28" ry="12" fill="#fac8ad" />
                {/* Garis mulut fokus lurus/sedikit melengkung serius */}
                <path d="M240 281 L272 281" stroke="#331c18" strokeWidth="4.5" strokeLinecap="round" />
                {/* Alis fokus konsentrasi */}
                <path d="M198 200 Q220 205 242 195" stroke="#2c1c17" strokeWidth="6" strokeLinecap="round" fill="none" />
                <path d="M314 200 Q292 205 270 195" stroke="#2c1c17" strokeWidth="6" strokeLinecap="round" fill="none" />
              </g>
            )}

            {/* EKSPRESI: SENYUM RAMAH (Bibir melengkung ramah natural) */}
            {mouth === 'senyum' && (
              <g>
                <ellipse cx="256" cy="280" rx="28" ry="12" fill="#fac8ad" />
                <path d="M240 278 Q256 294 272 278" stroke="#331c18" strokeWidth="4.5" strokeLinecap="round" fill="none" />
              </g>
            )}

            {/* AKSESORIS: KACAMATA KOTAK */}
            {accessory === 'kotak' && (
              <g>
                <rect x="175" y="205" width="68" height="52" rx="10" stroke="#1e293b" strokeWidth="7" fill="rgba(255,255,255,0.2)" />
                <rect x="269" y="205" width="68" height="52" rx="10" stroke="#1e293b" strokeWidth="7" fill="rgba(255,255,255,0.2)" />
                <path d="M243 230 Q256 224 269 230" stroke="#1e293b" strokeWidth="7" strokeLinecap="round" fill="none" />
                <line x1="175" y1="228" x2="148" y2="222" stroke="#1e293b" strokeWidth="6" strokeLinecap="round" />
                <line x1="337" y1="228" x2="364" y2="222" stroke="#1e293b" strokeWidth="6" strokeLinecap="round" />
                {/* Pantulan kaca */}
                <line x1="190" y1="215" x2="215" y2="215" stroke="rgba(255,255,255,0.85)" strokeWidth="3.5" strokeLinecap="round" />
                <line x1="284" y1="215" x2="309" y2="215" stroke="rgba(255,255,255,0.85)" strokeWidth="3.5" strokeLinecap="round" />
              </g>
            )}

            {/* AKSESORIS: KACAMATA BULAT (Persis Gambar 2) */}
            {accessory === 'bulat' && (
              <g>
                <circle cx="210" cy="232" r="35" stroke="#0f172a" strokeWidth="7.5" fill="rgba(255,255,255,0.2)" />
                <circle cx="302" cy="232" r="35" stroke="#0f172a" strokeWidth="7.5" fill="rgba(255,255,255,0.2)" />
                <path d="M245 230 Q256 222 267 230" stroke="#0f172a" strokeWidth="7.5" strokeLinecap="round" fill="none" />
                <line x1="175" y1="230" x2="148" y2="222" stroke="#0f172a" strokeWidth="6" strokeLinecap="round" />
                <line x1="337" y1="230" x2="364" y2="222" stroke="#0f172a" strokeWidth="6" strokeLinecap="round" />
                {/* Pantulan kilau kaca bulat */}
                <path d="M192 216 Q208 206 222 220" stroke="rgba(255,255,255,0.9)" strokeWidth="3.5" strokeLinecap="round" fill="none" />
                <path d="M284 216 Q300 206 314 220" stroke="rgba(255,255,255,0.9)" strokeWidth="3.5" strokeLinecap="round" fill="none" />
              </g>
            )}

          </svg>
        </div>
      </div>
    );
  };

  return (
    <div className="w-full max-w-7xl mx-auto p-4 md:p-6 lg:p-8 font-sans antialiased text-slate-800">
      
      {/* ================= HERO SECTION (BANNER & PROFILE CARD ROW) ================= */}
      <div className="flex flex-col lg:flex-row gap-6 items-stretch mb-8">
        
        {/* ----- LEFT: COMPACT BLUE HERO BANNER ----- */}
        <div className="flex-1 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-[2rem] p-8 relative overflow-hidden flex flex-col justify-between shadow-sm min-h-[220px] max-h-[300px]">
          <div className="absolute -top-12 -right-12 w-48 h-48 rounded-full bg-white/10 pointer-events-none" />
          <div className="absolute -bottom-16 right-16 w-40 h-40 rounded-full bg-white/10 pointer-events-none" />
          <div className="absolute top-1/2 -right-6 w-24 h-24 rounded-full bg-white/5 pointer-events-none" />

          <div className="relative z-10 my-auto">
            <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 text-white text-xs font-semibold mb-3">
              <Sparkles className="w-3.5 h-3.5 text-blue-200" />
              <span>Portal Pembelajaran SMK Mutuharjo</span>
            </div>
            <h1 className="text-3xl md:text-4xl font-extrabold text-white mb-2 flex items-center gap-2">
              <span>Hi, {studentInfo.name.split(' ')[0]}</span>
              <span className="text-3xl">👋</span>
            </h1>
            <p className="text-blue-100 text-sm md:text-base leading-relaxed max-w-md">
              Selamat datang kembali! Mari lanjutkan pembelajaranmu hari ini dan raih prestasimu.
            </p>
          </div>

          <div className="relative z-10 flex items-center gap-2 text-xs text-blue-200 font-medium">
            <span className="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
            <span>Status Siswa: Aktif (Semester Ganjil)</span>
          </div>
        </div>

        {/* ----- RIGHT: COMPACT PROFILE CARD (VERTICAL STACK) ----- */}
        <div className="w-full lg:w-80 bg-white rounded-[2rem] shadow-sm p-6 flex flex-col items-center justify-between border border-slate-100 flex-shrink-0">
          
          {/* Avatar Area with Circular Wrapper & Edit Overlay */}
          <div className="relative mb-2">
            <div className="w-24 h-24 relative group rounded-full overflow-hidden border-4 border-white shadow-md bg-[#bfdbfe] flex-shrink-0 ring-2 ring-slate-100">
              {renderAvatarGraphic()}
            </div>
            
            <button
              type="button"
              onClick={() => setShowEditModal(true)}
              className="absolute bottom-0 right-0 z-10 w-7 h-7 rounded-full bg-blue-600 hover:bg-blue-700 active:scale-95 text-white shadow-md flex items-center justify-center transition border-2 border-white cursor-pointer"
              title="Edit Avatar Karakter"
              aria-label="Edit Avatar"
            >
              <Pencil className="w-3.5 h-3.5" />
            </button>
          </div>

          {/* Name & NISN */}
          <div className="text-center flex flex-col items-center w-full mb-3">
            <h2 className="text-lg font-bold text-slate-900 tracking-tight leading-tight">
              {studentInfo.name}
            </h2>
            <p className="text-xs text-slate-500 mt-0.5">
              NISN: <span className="font-semibold text-slate-700">{studentInfo.nisn}</span>
            </p>
          </div>

          {/* Info Grid (Tahun Ajaran & Wali Kelas) */}
          <div className="w-full grid grid-cols-2 gap-3 text-center border-t border-b border-slate-100 py-3 mb-3">
            <div className="flex flex-col">
              <span className="text-[11px] text-slate-400">Tahun Ajaran</span>
              <span className="font-semibold text-xs text-slate-800">{studentInfo.academicYear}</span>
            </div>
            <div className="flex flex-col">
              <span className="text-[11px] text-slate-400">Wali Kelas</span>
              <span className="font-semibold text-xs text-slate-800 truncate" title={studentInfo.homeroomTeacher}>
                {studentInfo.homeroomTeacher}
              </span>
            </div>
          </div>

          {/* Bottom Blue Box (No. Absen & Kelas) */}
          <div className="w-full bg-blue-600 rounded-2xl p-3 grid grid-cols-2 gap-2 text-white text-center shadow-inner">
            <div className="border-r border-blue-500/50 flex flex-col">
              <span className="text-[10px] text-blue-200">No. Absen</span>
              <span className="font-bold text-base">{studentInfo.attendanceNo}</span>
            </div>
            <div className="flex flex-col">
              <span className="text-[10px] text-blue-200">Kelas</span>
              <span className="font-bold text-base">{studentInfo.class}</span>
            </div>
          </div>

        </div>

      </div>

      {/* ================= 3. EDIT AVATAR MODAL ================= */}
      {showEditModal && (
        <div className="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4 font-sans antialiased">
          
          <div className="bg-white rounded-[2rem] shadow-2xl w-full max-w-4xl flex flex-col md:flex-row overflow-hidden max-h-[92vh] border border-slate-100 animate-in fade-in zoom-in-95 duration-150">
            
            {/* LEFT COLUMN: LIVE PREVIEW & LOCKED INFO */}
            <div className="w-full md:w-1/2 bg-slate-50 p-6 md:p-8 flex flex-col items-center justify-between border-b md:border-b-0 md:border-r border-slate-100 relative">
              <div className="w-full flex flex-col items-center">
                <div className="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-slate-200/80 text-slate-600 text-xs font-bold mb-6">
                  Live Preview Avatar
                </div>

                {/* Circular Avatar Preview (Official 2D Mascot with dynamic hair, expression, glasses) */}
                <div className="w-52 h-52 rounded-full border-4 border-white shadow-xl overflow-hidden mb-6 flex items-center justify-center bg-[#cbe5fd] ring-4 ring-slate-100">
                  {renderAvatarGraphic()}
                </div>

                {/* Locked Badges */}
                <div className="flex flex-wrap items-center justify-center gap-2.5 w-full">
                  <span className="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-slate-200/90 border border-slate-300 text-slate-700 text-xs font-semibold shadow-xs">
                    <Lock className="w-3 h-3 text-slate-500" />
                    Role: {studentInfo.role}
                  </span>
                  <span className="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-slate-200/90 border border-slate-300 text-slate-700 text-xs font-semibold shadow-xs">
                    <Lock className="w-3 h-3 text-slate-500" />
                    Gender: {studentInfo.gender}
                  </span>
                </div>
              </div>

              {/* Locked System Notice Box */}
              <div className="w-full mt-6 bg-amber-50/90 border border-amber-200 rounded-2xl p-3.5 text-amber-800 text-xs flex items-start gap-2.5 shadow-xs">
                <span className="text-amber-600 font-bold shrink-0 text-sm">ⓘ</span>
                <p className="leading-snug text-left">
                  <strong className="font-bold">Akun Resmi Sekolah:</strong> Role dan Gender dikunci sesuai data Dapodik dan tidak dapat diganti.
                </p>
              </div>
            </div>

            {/* RIGHT COLUMN: CUSTOMIZATION OPTIONS PANEL */}
            <div className="w-full md:w-1/2 p-6 md:p-8 overflow-y-auto flex flex-col justify-between max-h-[85vh] md:max-h-[92vh]">
              <div>
                <div className="flex items-start justify-between mb-6">
                  <div>
                    <h3 className="text-xl font-extrabold text-slate-900 tracking-tight">Sesuaikan Karakter Avatar</h3>
                    <p className="text-xs text-slate-500 mt-1">Kustomisasi gaya rambut, aksesoris, ekspresi, dan postur Anda</p>
                  </div>
                  <button
                    type="button"
                    onClick={() => setShowEditModal(false)}
                    className="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center transition-colors cursor-pointer"
                    aria-label="Tutup Modal"
                  >
                    <X className="w-4 h-4" />
                  </button>
                </div>

                <div className="space-y-6">
                  
                  {/* CATEGORY 1: STYLING RAMBUT */}
                  <div>
                    <label className="text-xs font-bold text-slate-800 uppercase tracking-wider mb-2.5 block">
                      STYLING RAMBUT (PELAJAR LAKI-LAKI)
                    </label>
                    <div className="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                      <button
                        type="button"
                        onClick={() => setHair('layer')}
                        className={getDuolingoBtnClass(hair === 'layer')}
                      >
                        <div className="w-8 h-8 rounded-full overflow-hidden bg-slate-100">
                          <img src="/assets/avatars/generated/hair_layer.png" alt="Layer" className="w-full h-full object-cover scale-150 object-top" />
                        </div>
                        <span>Layer Alami</span>
                      </button>

                      <button
                        type="button"
                        onClick={() => setHair('undercut')}
                        className={getDuolingoBtnClass(hair === 'undercut')}
                      >
                        <div className="w-8 h-8 rounded-full overflow-hidden bg-slate-100">
                          <img src="/assets/avatars/generated/hair_undercut.png" alt="Undercut" className="w-full h-full object-cover scale-150 object-top" />
                        </div>
                        <span>Undercut Rapi</span>
                      </button>

                      <button
                        type="button"
                        onClick={() => setHair('samping')}
                        className={getDuolingoBtnClass(hair === 'samping')}
                      >
                        <div className="w-8 h-8 rounded-full overflow-hidden bg-slate-100">
                          <img src="/assets/avatars/generated/hair_samping.png" alt="Samping" className="w-full h-full object-cover scale-150 object-top" />
                        </div>
                        <span>Belah Samping</span>
                      </button>

                      <button
                        type="button"
                        onClick={() => setHair('cepak')}
                        className={getDuolingoBtnClass(hair === 'cepak')}
                      >
                        <div className="w-8 h-8 rounded-full overflow-hidden bg-slate-100">
                          <img src="/assets/avatars/generated/hair_cepak.png" alt="Cepak" className="w-full h-full object-cover scale-150 object-top" />
                        </div>
                        <span>Cepak Standar</span>
                      </button>
                    </div>
                  </div>

                  {/* CATEGORY 2: EKSPRESI WAJAH */}
                  <div>
                    <label className="text-xs font-bold text-slate-800 uppercase tracking-wider mb-2.5 block">
                      EKSPRESI WAJAH
                    </label>
                    <div className="grid grid-cols-3 gap-2.5">
                      <button
                        type="button"
                        onClick={() => setMouth('senyum')}
                        className={getDuolingoBtnClass(mouth === 'senyum')}
                      >
                        <span className="text-2xl">🙂</span>
                        <span>Senyum Ramah</span>
                      </button>

                      <button
                        type="button"
                        onClick={() => setMouth('ceria')}
                        className={getDuolingoBtnClass(mouth === 'ceria')}
                      >
                        <span className="text-2xl">😄</span>
                        <span>Ceria & Tawa</span>
                      </button>

                      <button
                        type="button"
                        onClick={() => setMouth('fokus')}
                        className={getDuolingoBtnClass(mouth === 'fokus')}
                      >
                        <span className="text-2xl">🧐</span>
                        <span>Fokus Belajar</span>
                      </button>
                    </div>
                  </div>

                  {/* CATEGORY 3: AKSESORIS WAJAH */}
                  <div>
                    <label className="text-xs font-bold text-slate-800 uppercase tracking-wider mb-2.5 block">
                      AKSESORIS WAJAH
                    </label>
                    <div className="grid grid-cols-3 gap-2.5">
                      <button
                        type="button"
                        onClick={() => setAccessory('none')}
                        className={getDuolingoBtnClass(accessory === 'none')}
                      >
                        <span className="text-2xl">🚫</span>
                        <span>Tanpa Kacamata</span>
                      </button>

                      <button
                        type="button"
                        onClick={() => setAccessory('kotak')}
                        className={getDuolingoBtnClass(accessory === 'kotak')}
                      >
                        <span className="text-2xl">👓</span>
                        <span>Kacamata Kotak</span>
                      </button>

                      <button
                        type="button"
                        onClick={() => setAccessory('bulat')}
                        className={getDuolingoBtnClass(accessory === 'bulat')}
                      >
                        <span className="text-2xl">🕶️</span>
                        <span>Kacamata Bulat</span>
                      </button>
                    </div>
                  </div>

                  {/* CATEGORY 4: POSTUR TUBUH */}
                  <div>
                    <label className="text-xs font-bold text-slate-800 uppercase tracking-wider mb-2.5 block">
                      POSTUR TUBUH (SERAGAM SMK MUTUHARJO)
                    </label>
                    <div className="grid grid-cols-3 gap-2.5">
                      <button
                        type="button"
                        onClick={() => setPosture('standar')}
                        className={getDuolingoBtnClass(posture === 'standar')}
                      >
                        <span className="text-2xl">🧍</span>
                        <span>Standar Pelajar</span>
                      </button>

                      <button
                        type="button"
                        onClick={() => setPosture('tegap')}
                        className={getDuolingoBtnClass(posture === 'tegap')}
                      >
                        <span className="text-2xl">🕴️</span>
                        <span>Tegap & Rapi</span>
                      </button>

                      <button
                        type="button"
                        onClick={() => setPosture('ramping')}
                        className={getDuolingoBtnClass(posture === 'ramping')}
                      >
                        <span className="text-2xl">🚶</span>
                        <span>Ramping</span>
                      </button>
                    </div>
                  </div>

                </div>
              </div>

              {/* Action Footer */}
              <div className="pt-6 mt-6 border-t border-slate-100 flex items-center justify-end gap-3">
                <button
                  type="button"
                  onClick={() => setShowEditModal(false)}
                  className="px-5 py-2.5 rounded-full border border-slate-200 text-slate-600 hover:bg-slate-50 font-bold text-xs cursor-pointer transition-all"
                >
                  Batal
                </button>
                <button
                  type="button"
                  onClick={() => setShowEditModal(false)}
                  className="px-6 py-2.5 rounded-full bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs cursor-pointer transition-all flex items-center gap-1.5 shadow-md shadow-blue-500/20"
                >
                  <Check className="w-4 h-4" />
                  Simpan Avatar
                </button>
              </div>

            </div>

          </div>

        </div>
      )}

    </div>
  );
}
