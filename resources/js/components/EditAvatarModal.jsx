import React, { useState } from 'react';
import { 
  X, 
  Lock, 
  Sparkles, 
  Check, 
  User
} from 'lucide-react';

export default function EditAvatarModal({ 
  isOpen = true, 
  onClose, 
  onSave,
  studentInfo = { role: 'Siswa', gender: 'Laki-laki', name: 'Rizky Pratama' }
}) {
  // 1. MICAH API COMPATIBLE STATES
  const [hair, setHair] = useState('fonze');
  const [mouth, setMouth] = useState('smile');
  const [accessory, setAccessory] = useState('transparent');
  const [posture, setPosture] = useState('standar');

  if (!isOpen) return null;

  // Dynamic DiceBear "Micah" API URL
  const avatarUrl = `https://api.dicebear.com/7.x/micah/svg?seed=Rizky&hair=${hair}&mouth=${mouth}&glasses=${accessory}&backgroundColor=b6e3f4`;

  // Duolingo-style 3D Button Class Generator
  const getDuolingoBtnClass = (isActive) => {
    const base = "border-2 border-b-4 hover:bg-slate-50 active:border-b-2 active:translate-y-[2px] transition-all flex flex-col items-center justify-center p-3.5 rounded-2xl cursor-pointer text-center gap-2 select-none font-bold text-xs";
    if (isActive) {
      return `${base} border-blue-500 bg-blue-50 text-blue-700 shadow-sm`;
    }
    return `${base} border-slate-200 bg-white text-slate-600 hover:border-slate-300`;
  };

  const handleSave = () => {
    if (onSave) {
      onSave({ hair, mouth, accessory, posture, avatarUrl });
    }
    if (onClose) onClose();
  };

  return (
    <div className="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4 font-sans antialiased">
      
      {/* MODAL WRAPPER */}
      <div className="bg-white rounded-[2rem] shadow-2xl w-full max-w-3xl flex flex-col md:flex-row overflow-hidden max-h-[90vh] border border-slate-100 animate-in fade-in zoom-in-95 duration-150">
        
        {/* ================= LEFT COLUMN: CLEAN PREVIEW PANEL ================= */}
        <div className="w-full md:w-2/5 bg-slate-50 p-6 md:p-8 flex flex-col items-center justify-between border-b md:border-b-0 md:border-r border-slate-100 relative">
          
          <div className="w-full flex flex-col items-center">
            {/* Header Tag */}
            <div className="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-blue-50 border border-blue-200 text-blue-700 text-xs font-bold mb-6">
              <Sparkles className="w-3.5 h-3.5 text-blue-600" />
              Live Preview Avatar
            </div>

            {/* Clean Circular Avatar Preview (No Text Overlays) */}
            <div className="w-44 h-44 rounded-full border-4 border-white shadow-xl overflow-hidden mb-6 flex items-center justify-center bg-[#b6e3f4] ring-4 ring-slate-100">
              <img 
                src={avatarUrl} 
                alt="Live Avatar Preview" 
                className="w-full h-full object-cover select-none"
              />
            </div>

            {/* Locked Status Badges */}
            <div className="flex flex-wrap items-center justify-center gap-2 w-full">
              <span className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white border border-slate-200 text-slate-700 text-xs font-semibold shadow-xs">
                <User className="w-3.5 h-3.5 text-blue-500" />
                Role: {studentInfo.role}
              </span>
              <span className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white border border-slate-200 text-slate-700 text-xs font-semibold shadow-xs">
                Gender: {studentInfo.gender}
              </span>
            </div>

            <p className="text-[11px] text-slate-500 text-center mt-4 flex items-center justify-center gap-1.5 leading-relaxed max-w-[220px]">
              <Lock className="w-3.5 h-3.5 text-slate-400 shrink-0" />
              Role dan Gender dikunci oleh sistem sekolah.
            </p>
          </div>

          {/* Bottom School Indicator */}
          <div className="hidden md:block w-full text-center pt-4 border-t border-slate-200/60 mt-4">
            <span className="text-[10px] text-slate-400 uppercase tracking-widest font-bold">SMK Mutuharjo Learning</span>
          </div>
        </div>

        {/* ================= RIGHT COLUMN: CUSTOMIZATION OPTIONS PANEL ================= */}
        <div className="w-full md:w-3/5 p-6 md:p-8 overflow-y-auto flex flex-col justify-between max-h-[85vh] md:max-h-[90vh]">
          
          {/* Header */}
          <div>
            <div className="flex items-start justify-between mb-6">
              <div>
                <h3 className="text-xl font-extrabold text-slate-900 tracking-tight">Sesuaikan Karakter Avatar</h3>
                <p className="text-xs text-slate-500 mt-1">Kustomisasi gaya rambut, aksesoris, ekspresi, dan postur Anda.</p>
              </div>
              <button
                type="button"
                onClick={onClose}
                className="w-9 h-9 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center transition-colors cursor-pointer"
              >
                <X className="w-5 h-5" />
              </button>
            </div>

            {/* Customization Grids */}
            <div className="space-y-6">
              
              {/* CATEGORY 1: STYLING RAMBUT */}
              <div>
                <label className="text-xs font-bold text-slate-800 uppercase tracking-wider mb-2.5 flex items-center gap-1.5">
                  <span className="w-2 h-2 rounded-full bg-blue-600"></span>
                  Styling Rambut (Pelajar Laki-Laki)
                </label>
                <div className="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                  <button
                    type="button"
                    onClick={() => setHair('fonze')}
                    className={getDuolingoBtnClass(hair === 'fonze')}
                  >
                    <span className="text-2xl">🧑</span>
                    <span>Layer Alami</span>
                  </button>

                  <button
                    type="button"
                    onClick={() => setHair('dougFunny')}
                    className={getDuolingoBtnClass(hair === 'dougFunny')}
                  >
                    <span className="text-2xl">🧑‍🦱</span>
                    <span>Undercut Rapi</span>
                  </button>

                  <button
                    type="button"
                    onClick={() => setHair('mrT')}
                    className={getDuolingoBtnClass(hair === 'mrT')}
                  >
                    <span className="text-2xl">👨</span>
                    <span>Belah Samping</span>
                  </button>

                  <button
                    type="button"
                    onClick={() => setHair('dannyPhantom')}
                    className={getDuolingoBtnClass(hair === 'dannyPhantom')}
                  >
                    <span className="text-2xl">👦</span>
                    <span>Cepak Standar</span>
                  </button>
                </div>
              </div>

              {/* CATEGORY 2: EKSPRESI WAJAH */}
              <div>
                <label className="text-xs font-bold text-slate-800 uppercase tracking-wider mb-2.5 flex items-center gap-1.5">
                  <span className="w-2 h-2 rounded-full bg-blue-600"></span>
                  Ekspresi Wajah
                </label>
                <div className="grid grid-cols-3 gap-2.5">
                  <button
                    type="button"
                    onClick={() => setMouth('smile')}
                    className={getDuolingoBtnClass(mouth === 'smile')}
                  >
                    <span className="text-2xl">🙂</span>
                    <span>Senyum Ramah</span>
                  </button>

                  <button
                    type="button"
                    onClick={() => setMouth('laughing')}
                    className={getDuolingoBtnClass(mouth === 'laughing')}
                  >
                    <span className="text-2xl">😄</span>
                    <span>Ceria & Tawa</span>
                  </button>

                  <button
                    type="button"
                    onClick={() => setMouth('pucker')}
                    className={getDuolingoBtnClass(mouth === 'pucker')}
                  >
                    <span className="text-2xl">🧐</span>
                    <span>Fokus Belajar</span>
                  </button>
                </div>
              </div>

              {/* CATEGORY 3: AKSESORIS WAJAH */}
              <div>
                <label className="text-xs font-bold text-slate-800 uppercase tracking-wider mb-2.5 flex items-center gap-1.5">
                  <span className="w-2 h-2 rounded-full bg-blue-600"></span>
                  Aksesoris Wajah
                </label>
                <div className="grid grid-cols-3 gap-2.5">
                  <button
                    type="button"
                    onClick={() => setAccessory('transparent')}
                    className={getDuolingoBtnClass(accessory === 'transparent')}
                  >
                    <span className="text-2xl">🚫</span>
                    <span>Tanpa Kacamata</span>
                  </button>

                  <button
                    type="button"
                    onClick={() => setAccessory('square')}
                    className={getDuolingoBtnClass(accessory === 'square')}
                  >
                    <span className="text-2xl">👓</span>
                    <span>Kacamata Kotak</span>
                  </button>

                  <button
                    type="button"
                    onClick={() => setAccessory('round')}
                    className={getDuolingoBtnClass(accessory === 'round')}
                  >
                    <span className="text-2xl">🕶️</span>
                    <span>Kacamata Bulat</span>
                  </button>
                </div>
              </div>

              {/* CATEGORY 4: POSTUR TUBUH */}
              <div>
                <label className="text-xs font-bold text-slate-800 uppercase tracking-wider mb-2.5 flex items-center gap-1.5">
                  <span className="w-2 h-2 rounded-full bg-blue-600"></span>
                  Postur Tubuh (Seragam SMK Mutuharjo)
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
              onClick={onClose}
              className="px-5 py-2.5 rounded-2xl border-2 border-b-4 border-slate-200 text-slate-600 hover:bg-slate-50 font-bold text-xs cursor-pointer active:border-b-2 active:translate-y-[2px] transition-all"
            >
              Batal
            </button>
            <button
              type="button"
              onClick={handleSave}
              className="px-6 py-2.5 rounded-2xl border-2 border-b-4 border-blue-700 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs cursor-pointer active:border-b-2 active:translate-y-[2px] transition-all flex items-center gap-1.5 shadow-md shadow-blue-500/20"
            >
              <Check className="w-4 h-4" />
              Simpan Avatar
            </button>
          </div>

        </div>

      </div>

    </div>
  );
}
