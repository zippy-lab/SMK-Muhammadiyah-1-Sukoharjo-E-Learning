const { useState, useEffect, useRef } = React;

// RAW INLINE SVG COMPONENTS
const Icons = {
    User: ({ className = "w-4 h-4" }) => (
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
            <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
            <circle cx="12" cy="7" r="4"></circle>
        </svg>
    ),
    Check: ({ className = "w-4 h-4 text-emerald-600" }) => (
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5" strokeLinecap="round" strokeLinejoin="round" className={className}>
            <polyline points="20 6 9 17 4 12" />
        </svg>
    ),
    ChevronDown: ({ className = "w-4 h-4 text-slate-500" }) => (
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
            <path d="m6 9 6 6 6-6" />
        </svg>
    ),
    ChevronUp: ({ className = "w-4 h-4 text-slate-500" }) => (
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
            <path d="m18 15-6-6-6 6" />
        </svg>
    ),
    Download: ({ className = "w-3.5 h-3.5 text-slate-600" }) => (
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
            <polyline points="7 10 12 15 17 10" />
            <line x1="12" x2="12" y1="15" y2="3" />
        </svg>
    ),
    GraduationCap: ({ className = "w-6 h-6 text-white" }) => (
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
            <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
            <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
        </svg>
    ),
    Bell: ({ className = "w-5 h-5 text-slate-600" }) => (
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
            <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
        </svg>
    ),
    Home: ({ className = "w-4 h-4 text-slate-400" }) => (
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
            <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
            <polyline points="9 22 9 12 15 12 15 22"></polyline>
        </svg>
    ),
    BookOpen: ({ className = "w-4 h-4 text-blue-600" }) => (
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
            <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
            <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
        </svg>
    ),
    Calendar: ({ className = "w-4 h-4 text-slate-400" }) => (
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
            <rect width="18" height="18" x="3" y="4" rx="2" ry="2"></rect>
            <line x1="16" x2="16" y1="2" y2="6"></line>
            <line x1="8" x2="8" y1="2" y2="6"></line>
            <line x1="3" x2="21" y1="10" y2="10"></line>
        </svg>
    ),
    Settings: ({ className = "w-4 h-4 text-slate-400" }) => (
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
            <circle cx="12" cy="12" r="3"></circle>
            <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
        </svg>
    ),
    Search: ({ className = "w-4 h-4 text-slate-400" }) => (
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
            <circle cx="11" cy="11" r="8"></circle>
            <line x1="21" x2="16.65" y1="21" y2="16.65"></line>
        </svg>
    ),
    ArrowLeft: ({ className = "w-3.5 h-3.5 text-slate-500" }) => (
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
            <line x1="19" x2="5" y1="12" y2="12"></line>
            <polyline points="12 19 5 12 12 5"></polyline>
        </svg>
    ),
    ArrowRight: ({ className = "w-4 h-4" }) => (
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
            <line x1="5" x2="19" y1="12" y2="12"></line>
            <polyline points="12 5 19 12 12 19"></polyline>
        </svg>
    ),
    Plus: ({ className = "w-4 h-4" }) => (
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="3" strokeLinecap="round" strokeLinejoin="round" className={className}>
            <line x1="12" x2="12" y1="5" y2="19"></line>
            <line x1="5" x2="19" y1="12" y2="12"></line>
        </svg>
    ),
    Users: ({ className = "w-4 h-4 text-blue-500" }) => (
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
            <circle cx="9" cy="7" r="4"></circle>
            <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
        </svg>
    ),
    Clock: ({ className = "w-4 h-4 text-emerald-500" }) => (
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
            <circle cx="12" cy="12" r="10"></circle>
            <polyline points="12 6 12 12 16 14"></polyline>
        </svg>
    ),
    MapPin: ({ className = "w-4 h-4 text-purple-500" }) => (
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
            <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"></path>
            <circle cx="12" cy="10" r="3"></circle>
        </svg>
    ),
    FileText: ({ className = "w-4 h-4 text-amber-500" }) => (
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
            <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"></path>
            <path d="M14 2v4a2 2 0 0 0 2 2h4"></path>
            <path d="M10 9H8"></path>
            <path d="M16 13H8"></path>
            <path d="M16 17H8"></path>
        </svg>
    ),
    TrendingUp: ({ className = "w-5 h-5 text-emerald-600" }) => (
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
            <polyline points="22 7 13.5 15.5 8.5 10.5 2 17"></polyline>
            <polyline points="16 7 22 7 22 13"></polyline>
        </svg>
    ),
    CheckCircle2: ({ className = "w-4 h-4 text-emerald-600" }) => (
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
            <circle cx="12" cy="12" r="10"></circle>
            <path d="m9 12 2 2 4-4"></path>
        </svg>
    ),
    Video: ({ className = "w-3.5 h-3.5" }) => (
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
            <path d="m22 8-6 4 6 4V8Z"></path>
            <rect width="14" height="12" x="2" y="6" rx="2" ry="2"></rect>
        </svg>
    ),
    Link: ({ className = "w-3.5 h-3.5" }) => (
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
            <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path>
            <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path>
        </svg>
    ),
    Eye: ({ className = "w-3.5 h-3.5" }) => (
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
            <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path>
            <circle cx="12" cy="12" r="3"></circle>
        </svg>
    ),
    Edit3: ({ className = "w-3.5 h-3.5" }) => (
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
            <path d="M12 20h9"></path>
            <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"></path>
        </svg>
    ),
    Trash2: ({ className = "w-3.5 h-3.5" }) => (
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
            <path d="M3 6h18"></path>
            <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"></path>
            <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"></path>
            <line x1="10" x2="10" y1="11" y2="17"></line>
            <line x1="14" x2="14" y1="11" y2="17"></line>
        </svg>
    ),
    Sparkles: ({ className = "w-3.5 h-3.5 text-amber-300" }) => (
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
            <path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"></path>
        </svg>
    ),
    HelpCircle: ({ className = "w-4 h-4 text-slate-600" }) => (
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
            <circle cx="12" cy="12" r="10"></circle>
            <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
            <path d="M12 17h.01"></path>
        </svg>
    ),
    ChevronRight: ({ className = "w-4 h-4 text-slate-400" }) => (
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
            <polyline points="9 18 15 12 9 6"></polyline>
        </svg>
    ),
    ClipboardList: ({ className = "w-4 h-4 text-slate-400" }) => (
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
            <rect width="8" height="4" x="8" y="2" rx="1" ry="1"></rect>
            <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path>
            <path d="M12 11h4"></path>
            <path d="M12 16h4"></path>
            <path d="M8 11h.01"></path>
            <path d="M8 16h.01"></path>
        </svg>
    ),
    Award: ({ className = "w-4 h-4 text-slate-400" }) => (
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
            <circle cx="12" cy="8" r="6"></circle>
            <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"></path>
        </svg>
    ),
    Database: ({ className = "w-4 h-4 text-slate-400" }) => (
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
            <ellipse cx="12" cy="5" rx="9" ry="3"></ellipse>
            <path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"></path>
            <path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"></path>
        </svg>
    ),
    AlertTriangle: ({ className = "w-4 h-4 text-amber-400" }) => (
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
            <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"></path>
            <line x1="12" x2="12" y1="9" y2="13"></line>
            <line x1="12" x2="12.01" y1="17" y2="17"></line>
        </svg>
    ),
    RefreshCw: ({ className = "w-4 h-4 text-slate-500" }) => (
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
            <path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"></path>
            <path d="M21 3v5h-5"></path>
            <path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"></path>
            <path d="M8 16H3v5"></path>
        </svg>
    ),
    Monitor: ({ className = "w-4 h-4 text-purple-600" }) => (
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
            <rect width="20" height="14" x="2" y="3" rx="2"></rect>
            <line x1="8" x2="16" y1="21" y2="21"></line>
            <line x1="12" x2="12" y1="17" y2="21"></line>
        </svg>
    ),
    FileCheck: ({ className = "w-4 h-4 text-amber-600" }) => (
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
            <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"></path>
            <path d="M14 2v4a2 2 0 0 0 2 2h4"></path>
            <path d="m9 15 2 2 4-4"></path>
        </svg>
    ),
    Info: ({ className = "w-4 h-4 text-blue-600" }) => (
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
            <circle cx="12" cy="12" r="10"></circle>
            <path d="M12 16v-4"></path>
            <path d="M12 8h.01"></path>
        </svg>
    ),
    LogOut: ({ className = "w-4 h-4 text-slate-400" }) => (
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
            <polyline points="16 17 21 12 16 7"></polyline>
            <line x1="21" y1="12" x2="9" y2="12"></line>
        </svg>
    )
};

// RICH TEXT WYSIWYG EDITOR COMPONENT (Visual & Code)
function RichTextEditor({ value, onChange, placeholder = "Tuliskan isi materi pembelajaran...", isFullscreen = false }) {
    const [mode, setMode] = useState('visual'); // 'visual' | 'code'

    // State Modal Sisipkan Media
    const [showMediaModal, setShowMediaModal] = useState(false);
    const [mediaTab, setMediaTab] = useState('upload'); // 'upload' | 'url'

    // Tab 1: Upload dari Perangkat (Gambar & Video)
    const [selectedFile, setSelectedFile] = useState(null);
    const [filePreviewUrl, setFilePreviewUrl] = useState(null);
    const [fileType, setFileType] = useState(null); // 'image' | 'video'
    const [isDragging, setIsDragging] = useState(false);
    const [isUploading, setIsUploading] = useState(false);
    const [uploadError, setUploadError] = useState(null);
    const fileInputRef = useRef(null);

    // Tab 2: Tautan / YouTube
    const [inputUrl, setInputUrl] = useState('');

    // Caption / Keterangan Media
    const [mediaCaption, setMediaCaption] = useState('');

    // Media Selection, Resize (8 Arah / Titik) & Alignment State
    const [selectedMedia, setSelectedMedia] = useState(null); // img | video | iframe | div.aspect-video | figure
    const [mediaBoxRect, setMediaBoxRect] = useState(null); // { top, left, width, height }
    const [mediaToolbarPos, setMediaToolbarPos] = useState(null);
    // State untuk visual text wrapping drag indicator
    const [dropIndicator, setDropIndicator] = useState(null);
    const [floatingDragPreview, setFloatingDragPreview] = useState(null); // { x: number, y: number, src: string, width: number, height: number }
    const [formatStates, setFormatStates] = useState({
        bold: false,
        italic: false,
        underline: false,
        unorderedList: false,
        orderedList: false,
        justifyLeft: false,
        justifyCenter: false,
        justifyRight: false,
        blockquote: false,
        codeBlock: false,
        link: false,
        blockType: '<p>'
    });
    const isDraggingImageRef = useRef(false); // { top, left }
    const isResizingRef = useRef(false);
    const draggedMediaRef = useRef(null);

    // Link Tooltip State
    const [selectedLink, setSelectedLink] = useState(null); // { url, rect: { top, left } }

    const editorRef = useRef(null);
    const editorViewportRef = useRef(null);
    const savedRangeRef = useRef(null);

    // Helper sinkronisasi isi editor ke parent state
    const syncContent = () => {
        if (editorRef.current) {
            onChange(editorRef.current.innerHTML);
        }
    };

    // Simpan posisi kursor terakhir saat mengetik, klik, atau blur
    const saveSelection = () => {
        if (mode !== 'visual') return;
        const sel = window.getSelection();
        if (sel && sel.rangeCount > 0) {
            const range = sel.getRangeAt(0);
            if (editorRef.current && editorRef.current.contains(range.commonAncestorContainer)) {
                savedRangeRef.current = range.cloneRange();
            }
        }
    };

    // Pulihkan posisi kursor terakhir
    const restoreSelection = () => {
        if (savedRangeRef.current && mode === 'visual') {
            const sel = window.getSelection();
            sel.removeAllRanges();
            sel.addRange(savedRangeRef.current);
        }
    };

    // Sync initial value ke contentEditable saat mode visual aktif atau nilai berubah dari luar
    useEffect(() => {
        if (editorRef.current && mode === 'visual') {
            if (editorRef.current.innerHTML !== (value || '')) {
                editorRef.current.innerHTML = value || '';
                attachMediaAndLinkAttributes();
            }
        }
    }, [value, mode]);

    // Jangan revoke blob URL agar media yang disisipkan tidak rusak
    useEffect(() => { }, [filePreviewUrl]);

    // Tambahkan atribut draggable & styling pada semua img/video/figure/iframe di dalam editor
    const attachMediaAndLinkAttributes = () => {
        if (!editorRef.current) return;
        const mediaItems = editorRef.current.querySelectorAll('img, video, iframe, figure');
        mediaItems.forEach(el => {
            el.setAttribute('draggable', 'false');
            el.style.userSelect = 'none';
            el.style.webkitUserDrag = 'none';
            el.style.cursor = 'pointer';
            el.ondragstart = (e) => { e.preventDefault(); return false; };
        });
    };

    // Update posisi overlay & 8 titik handle resize relatif terhadap viewport editor scroll
    const updateSelectionOverlay = (mediaEl) => {
        if (!mediaEl || !editorViewportRef.current) {
            setSelectedMedia(null);
            setMediaBoxRect(null);
            setMediaToolbarPos(null);
            return;
        }
        const viewportRect = editorViewportRef.current.getBoundingClientRect();
        const elRect = mediaEl.getBoundingClientRect();

        // Hitung posisi relatif terhadap editorViewportRef dengan memperhitungkan scroll
        const top = elRect.top - viewportRect.top + editorViewportRef.current.scrollTop;
        const left = elRect.left - viewportRect.left + editorViewportRef.current.scrollLeft;
        const width = elRect.width;
        const height = elRect.height;

        setMediaBoxRect({ top, left, width, height });

        // Letakkan mini toolbar di atas media (tetap di dalam batas atas dan kiri-kanan viewport)
        const toolbarTop = Math.max(editorViewportRef.current.scrollTop + 8, top - 46);
        const toolbarLeft = Math.max(8, Math.min(viewportRect.width - 320, left + (width / 2) - 150));

        setMediaToolbarPos({
            top: toolbarTop,
            left: toolbarLeft
        });
    };

    // Listener scroll di dalam viewport editor untuk menyesuaikan posisi overlay
    const handleEditorScroll = () => {
        if (selectedMedia) {
            updateSelectionOverlay(selectedMedia);
        }
    };

    // Listener klik media (gambar, video, iframe) dan tautan di dalam editor
    const handleEditorClick = (e) => {
        saveSelection();
        const target = e.target;

        // 1. Cek apakah elemen Link
        const linkEl = target.closest('a');
        if (linkEl) {
            if (e.ctrlKey || e.metaKey) {
                e.preventDefault();
                window.open(linkEl.href, '_blank', 'noopener,noreferrer');
                return;
            }

            e.preventDefault();
            if (editorViewportRef.current) {
                const viewportRect = editorViewportRef.current.getBoundingClientRect();
                const linkRect = linkEl.getBoundingClientRect();
                setSelectedLink({
                    element: linkEl,
                    url: linkEl.href,
                    rect: {
                        top: linkRect.bottom - viewportRect.top + editorViewportRef.current.scrollTop + 6,
                        left: Math.max(8, linkRect.left - viewportRect.left + editorViewportRef.current.scrollLeft)
                    }
                });
            }
            setSelectedMedia(null);
            setMediaBoxRect(null);
            setMediaToolbarPos(null);
            return;
        } else {
            setSelectedLink(null);
        }

        // 2. Cek apakah elemen Media (Gambar, Video, YouTube container)
        const mediaEl = target.closest('img') ||
            target.closest('video') ||
            target.closest('iframe') ||
            target.closest('.aspect-video') ||
            (target.tagName === 'FIGURE' ? (target.querySelector('img') || target.querySelector('video') || target.querySelector('iframe') || target) : null);

        if (mediaEl && editorRef.current && editorRef.current.contains(mediaEl)) {
            setSelectedMedia(mediaEl);
            updateSelectionOverlay(mediaEl);
        } else if (!target.closest('.media-interactive-overlay') && !target.closest('.link-interactive-tooltip')) {
            setSelectedMedia(null);
            setMediaBoxRect(null);
            setMediaToolbarPos(null);
        }
    };

    // Auto-Linkify saat tekan Spasi / Enter
    const handleEditorKeyDown = (e) => {
        saveSelection();
        if (e.key === ' ' || e.key === 'Enter') {
            const sel = window.getSelection();
            if (!sel || !sel.rangeCount) return;
            const range = sel.getRangeAt(0);
            const node = range.startContainer;

            if (node && node.nodeType === Node.TEXT_NODE) {
                const text = node.textContent;
                const pos = range.startOffset;
                const textBefore = text.slice(0, pos);
                const match = textBefore.match(/(https?:\/\/[^\s]+)$/);

                if (match) {
                    const rawUrl = match[1];
                    const urlStart = pos - rawUrl.length;

                    const before = text.slice(0, urlStart);
                    const after = text.slice(pos);

                    const span = document.createElement('span');
                    span.innerHTML = `${before}<a href="${rawUrl}" target="_blank" rel="noopener noreferrer" class="text-blue-600 underline hover:text-blue-800 cursor-pointer">${rawUrl}</a>${e.key === ' ' ? ' ' : ''}${after}`;

                    node.parentNode.replaceChild(span, node);

                    const newRange = document.createRange();
                    newRange.setStartAfter(span.querySelector('a') || span);
                    newRange.collapse(true);
                    sel.removeAllRanges();
                    sel.addRange(newRange);

                    syncContent();
                }
            }
        }
    };

    // Drag and drop media di dalam editor untuk memindahkan posisi ke atas/bawah (seperti Microsoft Word)
    const handleEditorDragStart = (e) => {
        const target = e.target;
        const figureOrMedia = target.closest('figure') ||
            (target.tagName === 'IMG' || target.tagName === 'VIDEO' || target.tagName === 'IFRAME' ? target : null);
        if (figureOrMedia) {
            draggedMediaRef.current = figureOrMedia;
            e.dataTransfer.setData('text/plain', 'smk-media');
            e.dataTransfer.effectAllowed = 'move';
            figureOrMedia.style.opacity = '0.35';
        }
    };

    const handleEditorDragOver = (e) => {
        if (!draggedMediaRef.current || !editorViewportRef.current) return;
        e.preventDefault();
        e.dataTransfer.dropEffect = 'move';

        // Hitung posisi garis indikator drop (seperti di Word)
        let range = null;
        if (document.caretRangeFromPoint) {
            range = document.caretRangeFromPoint(e.clientX, e.clientY);
        } else if (e.rangeParent) {
            range = document.createRange();
            range.setStart(e.rangeParent, e.rangeOffset);
            range.collapse(true);
        }

        if (range) {
            const rect = range.getBoundingClientRect();
            const viewportRect = editorViewportRef.current.getBoundingClientRect();
            if (rect.top !== 0 || rect.bottom !== 0) {
                setDropIndicator({
                    top: rect.top - viewportRect.top + editorViewportRef.current.scrollTop,
                    left: Math.max(12, rect.left - viewportRect.left + editorViewportRef.current.scrollLeft),
                    height: Math.max(22, rect.height || 24)
                });
            }
        }
    };

    const handleEditorDragLeave = (e) => {
        if (e.relatedTarget && editorViewportRef.current && !editorViewportRef.current.contains(e.relatedTarget)) {
            setDropIndicator(null);
        }
    };

    const handleEditorDrop = (e) => {
        setDropIndicator(null);
        if (!draggedMediaRef.current || !editorRef.current) return;
        e.preventDefault();

        const draggedNode = draggedMediaRef.current;
        draggedNode.style.opacity = '1';
        draggedMediaRef.current = null;

        // Cari titik kursor/drop point di mana mouse dilepas
        let range = null;
        if (document.caretRangeFromPoint) {
            range = document.caretRangeFromPoint(e.clientX, e.clientY);
        } else if (e.rangeParent) {
            range = document.createRange();
            range.setStart(e.rangeParent, e.rangeOffset);
            range.collapse(true);
        }

        if (range && editorRef.current.contains(range.startContainer)) {
            if (!draggedNode.contains(range.startContainer)) {
                // Masukkan di posisi kursor tepat seperti Microsoft Word
                range.insertNode(draggedNode);
            }
        } else {
            const targetEl = document.elementFromPoint(e.clientX, e.clientY);
            if (targetEl && editorRef.current.contains(targetEl) && targetEl !== draggedNode && !draggedNode.contains(targetEl)) {
                const blockEl = targetEl.closest('p, h1, h2, h3, blockquote, pre, figure') || targetEl;
                if (blockEl && blockEl.parentNode) {
                    blockEl.parentNode.insertBefore(draggedNode, blockEl.nextSibling);
                }
            }
        }

        syncContent();
        setTimeout(() => {
            attachMediaAndLinkAttributes();
            const mediaInDragged = draggedNode.querySelector('img, video, iframe') || draggedNode;
            setSelectedMedia(mediaInDragged);
            updateSelectionOverlay(mediaInDragged);
        }, 50);
    };

    // Resize Drag Handler untuk 8 Titik (nw, n, ne, e, se, s, sw, w)
    const handleResizeMouseDown = (e, direction) => {
        e.preventDefault();
        e.stopPropagation();
        if (!selectedMedia) return;

        isResizingRef.current = true;
        const startWidth = selectedMedia.offsetWidth || selectedMedia.getBoundingClientRect().width;
        const startHeight = selectedMedia.offsetHeight || selectedMedia.getBoundingClientRect().height;
        const startX = e.clientX;
        const startY = e.clientY;
        const aspectRatio = (startWidth && startHeight) ? (startWidth / startHeight) : null;

        const isCorner = ['nw', 'ne', 'se', 'sw'].includes(direction);

        const handleMouseMove = (moveEvent) => {
            if (!isResizingRef.current || !selectedMedia) return;
            const deltaX = moveEvent.clientX - startX;
            const deltaY = moveEvent.clientY - startY;

            let newWidth = startWidth;
            let newHeight = startHeight;

            // Hitung perubahan lebar berdasarkan arah horizontal
            if (direction.includes('e')) {
                newWidth = startWidth + deltaX;
            } else if (direction.includes('w')) {
                newWidth = startWidth - deltaX;
            }

            // Hitung perubahan tinggi berdasarkan arah vertikal
            if (direction.includes('s')) {
                newHeight = startHeight + deltaY;
            } else if (direction.includes('n')) {
                newHeight = startHeight - deltaY;
            }

            // Batasan min-max
            newWidth = Math.max(120, Math.min(1400, Math.round(newWidth)));
            newHeight = Math.max(80, Math.min(1000, Math.round(newHeight)));

            // Jika ditarik dari sudut pojok (corner), pertahankan rasio aspek agar tidak gepeng
            if (isCorner && aspectRatio) {
                newHeight = Math.round(newWidth / aspectRatio);
            }

            // Terapkan ukuran baru ke media
            selectedMedia.style.width = `${newWidth}px`;
            if (isCorner || direction === 'e' || direction === 'w') {
                selectedMedia.style.height = isCorner ? `${newHeight}px` : 'auto';
            } else {
                selectedMedia.style.height = `${newHeight}px`;
            }
            selectedMedia.style.maxWidth = '100%';

            // Jika media berada di dalam figure atau div.aspect-video, sesuaikan juga pembungkusnya
            const parentAspect = selectedMedia.closest('.aspect-video');
            if (parentAspect) {
                parentAspect.style.width = `${newWidth}px`;
                parentAspect.style.maxWidth = '100%';
            }

            updateSelectionOverlay(selectedMedia);
        };

        const handleMouseUp = () => {
            isResizingRef.current = false;
            window.removeEventListener('mousemove', handleMouseMove);
            window.removeEventListener('mouseup', handleMouseUp);
            syncContent();
        };

        window.addEventListener('mousemove', handleMouseMove);
        window.addEventListener('mouseup', handleMouseUp);
    };


    // Handler Pointer Down pada Media: Membedakan Klik Biasa vs Seret Mulus (Threshold 5px) dengan Floating Preview
    const handleMediaPointerDown = (e) => {
        // Hanya tombol kiri mouse
        if (e.button !== 0) return;
        e.preventDefault();
        e.stopPropagation();

        if (!selectedMedia || !editorRef.current || !editorViewportRef.current) return;

        const figure = selectedMedia.closest('figure') || selectedMedia;
        const mediaImgOrVid = figure.querySelector('img, video, iframe') || selectedMedia;

        const startClientX = e.clientX;
        const startClientY = e.clientY;

        let isDragActive = false;
        let currentDropTarget = null;
        let isInsertBefore = false;

        const viewport = editorViewportRef.current;
        const viewportRect = viewport.getBoundingClientRect();
        const figureRect = figure.getBoundingClientRect();

        // Dapatkan preview visual gambar (src gambar atau placeholder)
        const previewSrc = mediaImgOrVid.tagName === 'IMG' ? mediaImgOrVid.src : null;
        const previewWidth = Math.min(220, figureRect.width);
        const previewHeight = Math.min(160, figureRect.height);

        const onPointerMove = (moveEvt) => {
            const deltaX = moveEvt.clientX - startClientX;
            const deltaY = moveEvt.clientY - startClientY;
            const distance = Math.sqrt(deltaX * deltaX + deltaY * deltaY);

            // Threshold 5px: jika gerakan mouse < 5px, dianggap klik biasa (tidak memicu drag)
            if (!isDragActive && distance >= 5) {
                isDragActive = true;
                isDraggingImageRef.current = true;
                document.body.style.userSelect = 'none';
                document.body.style.cursor = 'grabbing';

                // Redupkan gambar asli di dalam editor tanpa mengubah posisinya
                figure.style.opacity = '0.35';
                figure.style.transition = 'opacity 0.15s ease';
            }

            if (isDragActive) {
                moveEvt.preventDefault();

                // Update posisi Floating Preview melayang di luar contentEditable
                setFloatingDragPreview({
                    x: moveEvt.clientX - (previewWidth / 2),
                    y: moveEvt.clientY - (previewHeight / 2),
                    src: previewSrc,
                    width: previewWidth,
                    height: previewHeight,
                    isVideo: mediaImgOrVid.tagName === 'VIDEO'
                });

                // Deteksi Paragraf / Blok Teks target di bawah kursor
                const elUnder = document.elementFromPoint(moveEvt.clientX, moveEvt.clientY);
                if (elUnder && editorRef.current.contains(elUnder) && elUnder !== figure && !figure.contains(elUnder)) {
                    const block = elUnder.closest('p, h1, h2, h3, blockquote, pre, figure') || elUnder;
                    if (block && block.parentNode && block !== figure) {
                        currentDropTarget = block;
                        const bRect = block.getBoundingClientRect();
                        isInsertBefore = moveEvt.clientY < (bRect.top + bRect.height / 2);

                        setDropIndicator({
                            top: (isInsertBefore ? bRect.top : bRect.bottom) - viewportRect.top + viewport.scrollTop,
                            left: bRect.left - viewportRect.left + viewport.scrollLeft,
                            height: 3,
                            width: Math.min(bRect.width, viewportRect.width - 32)
                        });
                    }
                } else {
                    let range = null;
                    if (document.caretRangeFromPoint) {
                        range = document.caretRangeFromPoint(moveEvt.clientX, moveEvt.clientY);
                    }
                    if (range && editorRef.current.contains(range.startContainer) && !figure.contains(range.startContainer)) {
                        const rect = range.getBoundingClientRect();
                        setDropIndicator({
                            top: rect.top - viewportRect.top + viewport.scrollTop,
                            left: Math.max(12, rect.left - viewportRect.left + viewport.scrollLeft),
                            height: Math.max(22, rect.height || 24),
                            width: 0
                        });
                    }
                }
            }
        };

        const cleanUpDrag = (upEvt) => {
            window.removeEventListener('pointermove', onPointerMove);
            window.removeEventListener('pointerup', cleanUpDrag);
            window.removeEventListener('pointercancel', cleanUpDrag);

            document.body.style.userSelect = '';
            document.body.style.cursor = '';

            // Hapus floating preview dan kembalikan opacity gambar asli
            setFloatingDragPreview(null);
            setDropIndicator(null);
            figure.style.opacity = '1';
            figure.style.transition = '';
            isDraggingImageRef.current = false;

            // Jika memang dilakukan drag (jarak >= 5px), terapkan reposisi
            if (isDragActive && upEvt) {
                const editorRect = editorRef.current.getBoundingClientRect();
                const dropX = upEvt.clientX;
                const figureWidth = figure.offsetWidth || 300;
                const rawLeftOffset = dropX - editorRect.left - (figureWidth / 2);
                const editorWidth = editorRect.width;

                figure.style.position = '';
                figure.style.left = '';
                figure.style.top = '';
                figure.style.transform = 'none';
                figure.removeAttribute('data-pos-mode');
                figure.removeAttribute('data-free-pos');
                figure.classList.remove('mx-auto', 'text-center');

                if (dropX < (editorRect.left + editorWidth * 0.5)) {
                    // Float Left dengan offset margin
                    const leftMargin = Math.max(0, Math.min(Math.round(editorWidth - figureWidth - 30), Math.round(rawLeftOffset)));
                    figure.style.float = 'left';
                    figure.style.marginLeft = leftMargin > 10 ? `${leftMargin}px` : '0px';
                    figure.style.marginRight = '20px';
                    figure.style.marginTop = '6px';
                    figure.style.marginBottom = '14px';
                    figure.style.display = 'inline-block';
                    figure.style.textAlign = 'left';
                } else {
                    // Float Right dengan offset margin
                    const rawRightOffset = (editorRect.right - dropX) - (figureWidth / 2);
                    const rightMargin = Math.max(0, Math.min(Math.round(editorWidth - figureWidth - 30), Math.round(rawRightOffset)));
                    figure.style.float = 'right';
                    figure.style.marginRight = rightMargin > 10 ? `${rightMargin}px` : '0px';
                    figure.style.marginLeft = '20px';
                    figure.style.marginTop = '6px';
                    figure.style.marginBottom = '14px';
                    figure.style.display = 'inline-block';
                    figure.style.textAlign = 'right';
                }

                // Pindahkan ke target paragraf (DOM move asli, tanpa kloning!)
                if (currentDropTarget && currentDropTarget.parentNode && currentDropTarget !== figure) {
                    if (isInsertBefore) {
                        currentDropTarget.parentNode.insertBefore(figure, currentDropTarget);
                    } else {
                        currentDropTarget.parentNode.insertBefore(figure, currentDropTarget.nextSibling);
                    }
                }

                syncContent();
            }

            // Selalu perbarui overlay seleksi & toolbar
            setTimeout(() => {
                attachMediaAndLinkAttributes();
                const mediaInFigure = figure.querySelector('img, video, iframe') || figure;
                setSelectedMedia(mediaInFigure);
                updateSelectionOverlay(mediaInFigure);
            }, 50);
        };

        window.addEventListener('pointermove', onPointerMove);
        window.addEventListener('pointerup', cleanUpDrag);
        window.addEventListener('pointercancel', cleanUpDrag);
    };

    // Fungsi Pembantu: Terapkan Text Wrapping Standar (Reset Margin Kustom)
    const applyMediaTextWrap = (figureEl, wrapType) => {
        if (!figureEl) return;
        figureEl.style.position = '';
        figureEl.style.left = '';
        figureEl.style.top = '';
        figureEl.style.transform = 'none';
        figureEl.style.zIndex = '';
        figureEl.removeAttribute('data-pos-mode');
        figureEl.removeAttribute('data-free-pos');

        if (wrapType === 'left') {
            figureEl.style.float = 'left';
            figureEl.style.marginLeft = '0px';
            figureEl.style.marginRight = '20px';
            figureEl.style.marginTop = '6px';
            figureEl.style.marginBottom = '14px';
            figureEl.style.display = 'inline-block';
            figureEl.style.textAlign = 'left';
            figureEl.classList.remove('mx-auto', 'text-center');
        } else if (wrapType === 'right') {
            figureEl.style.float = 'right';
            figureEl.style.marginLeft = '20px';
            figureEl.style.marginRight = '0px';
            figureEl.style.marginTop = '6px';
            figureEl.style.marginBottom = '14px';
            figureEl.style.display = 'inline-block';
            figureEl.style.textAlign = 'right';
            figureEl.classList.remove('mx-auto', 'text-center');
        } else {
            // Center (float: none, display: block, margin: 14px auto)
            figureEl.style.float = 'none';
            figureEl.style.marginLeft = 'auto';
            figureEl.style.marginRight = 'auto';
            figureEl.style.marginTop = '14px';
            figureEl.style.marginBottom = '14px';
            figureEl.style.display = 'block';
            figureEl.style.textAlign = 'center';
            figureEl.classList.add('mx-auto', 'text-center');
        }
    };

    // Geser gambar ke Kiri (Float Left dengan Text Wrap)
    const moveMediaLeft = () => {
        if (!selectedMedia) return;
        const figure = selectedMedia.closest('figure') || selectedMedia;
        applyMediaTextWrap(figure, 'left');
        updateSelectionOverlay(selectedMedia);
        syncContent();
    };

    // Geser gambar ke Kanan (Float Right dengan Text Wrap)
    const moveMediaRight = () => {
        if (!selectedMedia) return;
        const figure = selectedMedia.closest('figure') || selectedMedia;
        applyMediaTextWrap(figure, 'right');
        updateSelectionOverlay(selectedMedia);
        syncContent();
    };

    // Geser gambar ke Atas (Sebelum Paragraf Sebelumnya)
    const moveMediaUp = () => {
        if (!selectedMedia || !editorRef.current) return;
        const figure = selectedMedia.closest('figure') || selectedMedia;
        let prev = figure.previousElementSibling;
        while (prev && prev.nodeType !== 1) {
            prev = prev.previousElementSibling;
        }
        if (prev) {
            figure.parentNode.insertBefore(figure, prev);
            syncContent();
            updateSelectionOverlay(selectedMedia);
        }
    };

    // Geser gambar ke Bawah (Setelah Paragraf Berikutnya)
    const moveMediaDown = () => {
        if (!selectedMedia || !editorRef.current) return;
        const figure = selectedMedia.closest('figure') || selectedMedia;
        let next = figure.nextElementSibling;
        while (next && next.nodeType !== 1) {
            next = next.nextElementSibling;
        }
        if (next) {
            figure.parentNode.insertBefore(figure, next.nextSibling);
            syncContent();
            updateSelectionOverlay(selectedMedia);
        }
    };

    // Set preset ukuran media (25%, 50%, 75%, 100%)
    const setMediaPresetWidth = (percentage) => {
        if (!selectedMedia) return;
        selectedMedia.style.width = percentage;
        selectedMedia.style.height = 'auto';
        selectedMedia.style.maxWidth = '100%';

        const parentAspect = selectedMedia.closest('.aspect-video');
        if (parentAspect) {
            parentAspect.style.width = percentage;
            parentAspect.style.maxWidth = '100%';
        }

        updateSelectionOverlay(selectedMedia);
        syncContent();
    };

    // Perataan (Align) media: Rata Kiri, Tengah, Rata Kanan dengan Text Wrapping
    const setMediaAlignment = (align) => {
        if (!selectedMedia) return;
        const figure = selectedMedia.closest('figure') || selectedMedia;
        applyMediaTextWrap(figure, align);
        updateSelectionOverlay(selectedMedia);
        syncContent();
    };

    // Hapus media yang sedang dipilih
    const deleteSelectedMedia = () => {
        if (!selectedMedia) return;
        const figure = selectedMedia.closest('figure');
        if (figure && editorRef.current.contains(figure)) {
            figure.remove();
        } else {
            selectedMedia.remove();
        }
        setSelectedMedia(null);
        setMediaBoxRect(null);
        setMediaToolbarPos(null);
        syncContent();
    };

    // Hapus link yang sedang dipilih
    const deleteSelectedLink = () => {
        if (!selectedLink || !selectedLink.element) return;
        const linkEl = selectedLink.element;
        const textNode = document.createTextNode(linkEl.textContent);
        linkEl.parentNode.replaceChild(textNode, linkEl);
        setSelectedLink(null);
        syncContent();
    };


    // Perbarui status aktif tombol toolbar (Bold, Italic, Underline, List, Alignment, dll)
    const updateFormatStates = () => {
        if (mode !== 'visual' || !editorRef.current) return;
        try {
            const isBold = document.queryCommandState('bold');
            const isItalic = document.queryCommandState('italic');
            const isUnderline = document.queryCommandState('underline');
            const isUList = document.queryCommandState('insertUnorderedList');
            const isOList = document.queryCommandState('insertOrderedList');
            const isLeft = document.queryCommandState('justifyLeft');
            const isCenter = document.queryCommandState('justifyCenter');
            const isRight = document.queryCommandState('justifyRight');

            // Deteksi blok heading/format saat ini
            let currentBlock = '<p>';
            let inBlockquote = false;
            let inCode = false;
            let inLink = false;

            const sel = window.getSelection();
            if (sel && sel.rangeCount > 0) {
                const node = sel.getRangeAt(0).startContainer;
                const el = node.nodeType === 1 ? node : node.parentElement;
                if (el && editorRef.current.contains(el)) {
                    const heading = el.closest('h1, h2, h3, pre, p, blockquote');
                    if (heading) {
                        const tag = heading.tagName.toLowerCase();
                        if (['h1', 'h2', 'h3', 'pre'].includes(tag)) {
                            currentBlock = '<' + tag + '>';
                        } else if (tag === 'blockquote') {
                            inBlockquote = true;
                        }
                    }
                    if (el.closest('pre, code')) inCode = true;
                    if (el.closest('a')) inLink = true;
                    if (el.closest('blockquote')) inBlockquote = true;
                }
            }

            setFormatStates({
                bold: isBold,
                italic: isItalic,
                underline: isUnderline,
                unorderedList: isUList,
                orderedList: isOList,
                justifyLeft: isLeft,
                justifyCenter: isCenter,
                justifyRight: isRight,
                blockquote: inBlockquote,
                codeBlock: inCode,
                link: inLink,
                blockType: currentBlock
            });
        } catch (e) {
            // Ignore queryCommand errors safely
        }
    };

    // Eksekusi formatting standar
    const exec = (command, val = null) => {
        if (editorRef.current) {
            editorRef.current.focus();
        }
        document.execCommand(command, false, val);
        syncContent();
        setTimeout(updateFormatStates, 20);
    };

    const handleVisualInput = () => {
        saveSelection();
        syncContent();
        attachMediaAndLinkAttributes();
        if (selectedMedia) updateSelectionOverlay(selectedMedia);
    };

    const handleFormatBlock = (tag) => {
        exec('formatBlock', tag);
    };

    // Insert Link Toolbar
    const handleInsertLink = () => {
        const url = window.prompt('Masukkan alamat URL tautan:', 'https://');
        if (url && url.trim()) {
            const sel = window.getSelection();
            const text = sel && sel.toString().trim() ? sel.toString() : url.trim();
            const html = `<a href="${url.trim()}" target="_blank" rel="noopener noreferrer" class="text-blue-600 underline hover:text-blue-800 cursor-pointer">${text}</a>`;
            document.execCommand('insertHTML', false, html);
            syncContent();
        }
    };

    const handleInsertCodeBlock = () => {
        if (editorRef.current) {
            editorRef.current.focus();
        }
        const sampleCode = `<pre class="bg-slate-900 text-emerald-400 p-3 rounded-xl font-mono text-xs my-2 overflow-x-auto select-all"><code>// Tulis kode program di sini\nconst nama = "Siswa SMK Mutuharjo";</code></pre><p><br></p>`;
        document.execCommand('insertHTML', false, sampleCode);
        syncContent();
    };

    // Reset Form Modal Media
    const resetMediaModal = () => {
        setSelectedFile(null);
        setFilePreviewUrl(null);
        setFileType(null);
        setIsDragging(false);
        setIsUploading(false);
        setUploadError(null);
        setInputUrl('');
        setMediaCaption('');
        setShowMediaModal(false);
    };

    // Buka Modal Media dengan menyimpan posisi kursor
    const openMediaModal = () => {
        saveSelection();
        setMediaTab('upload');
        setShowMediaModal(true);
    };

    // Handle Pemilihan File (Gambar & Video)
    const handleFileSelect = (file) => {
        if (!file) return;
        setUploadError(null);

        // Validasi ukuran maks 25MB
        if (file.size > 25 * 1024 * 1024) {
            setUploadError('Ukuran berkas melebihi batas maksimal 25MB.');
            return;
        }

        const mime = file.type;
        if (!mime.startsWith('image/') && !mime.startsWith('video/')) {
            setUploadError('Format tidak didukung. Harap pilih berkas Gambar atau Video.');
            return;
        }

        setSelectedFile(file);
        const isVid = mime.startsWith('video/');
        setFileType(isVid ? 'video' : 'image');

        const objUrl = URL.createObjectURL(file);
        setFilePreviewUrl(objUrl);
    };

    // Drag and Drop handlers media modal
    const handleDragOver = (e) => {
        e.preventDefault();
        setIsDragging(true);
    };
    const handleDragLeave = (e) => {
        e.preventDefault();
        setIsDragging(false);
    };
    const handleDrop = (e) => {
        e.preventDefault();
        setIsDragging(false);
        if (e.dataTransfer.files && e.dataTransfer.files[0]) {
            handleFileSelect(e.dataTransfer.files[0]);
        }
    };

    // Sisipkan Media ke Editor tepat di posisi kursor terakhir user mengetik
    const handleInsertMedia = async (e) => {
        if (e) e.preventDefault();
        setUploadError(null);

        let finalHtmlSnippet = '';
        const captionText = mediaCaption.trim();

        if (mediaTab === 'upload') {
            if (!selectedFile) {
                setUploadError('Silakan pilih berkas Gambar atau Video terlebih dahulu.');
                return;
            }

            setIsUploading(true);
            let uploadedSrc = '';

            // 1. Coba upload ke server
            try {
                const formData = new FormData();
                formData.append('file', selectedFile);
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

                const res = await fetch('/guru/media/upload', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': token || '',
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const resData = await res.json();
                if (res.ok && resData.success && resData.url) {
                    uploadedSrc = resData.url;
                }
            } catch (err) {
                console.warn('Gagal upload ke server, menggunakan penyimpanan lokal:', err);
            }

            // 2. Fallback Base64 Data URL jika backend upload offline
            if (!uploadedSrc) {
                try {
                    if (fileType === 'image') {
                        uploadedSrc = await new Promise((resolve, reject) => {
                            const reader = new FileReader();
                            reader.onload = () => resolve(reader.result);
                            reader.onerror = reject;
                            reader.readAsDataURL(selectedFile);
                        });
                    } else {
                        uploadedSrc = filePreviewUrl;
                    }
                } catch (readErr) {
                    uploadedSrc = filePreviewUrl;
                }
            }

            setIsUploading(false);

            if (fileType === 'image') {
                finalHtmlSnippet = `<figure class="my-4 text-center" draggable="false"><img src="${uploadedSrc}" alt="${captionText || selectedFile.name}" class="w-full max-w-2xl rounded-xl border border-slate-200 mx-auto shadow-sm inline-block" draggable="false" />${captionText ? `<figcaption class="text-xs text-slate-500 mt-1.5 text-center italic">${captionText}</figcaption>` : ''}</figure><p><br></p>`;
            } else {
                finalHtmlSnippet = `<figure class="my-4 text-center" draggable="false"><video controls class="w-full max-w-2xl rounded-xl bg-black mx-auto shadow-md inline-block" draggable="false"><source src="${uploadedSrc}" type="${selectedFile.type || 'video/mp4'}" />Browser Anda tidak mendukung pemutar video HTML5.</video>${captionText ? `<figcaption class="text-xs text-slate-500 mt-1.5 text-center italic">${captionText}</figcaption>` : ''}</figure><p><br></p>`;
            }

        } else {
            const trimmedUrl = inputUrl.trim();
            if (!trimmedUrl) {
                setUploadError('Silakan masukkan tautan Gambar atau URL Video YouTube.');
                return;
            }

            const ytMatch = trimmedUrl.match(/(?:youtu\.be\/|youtube\.com\/(?:embed\/|v\/|watch\?v=|watch\?.+&v=))([\w-]{11})/);
            if (ytMatch && ytMatch[1]) {
                const embedSrc = 'https://www.youtube.com/embed/' + ytMatch[1];
                finalHtmlSnippet = `<figure class="my-4 text-center" draggable="false"><div class="w-full max-w-2xl mx-auto aspect-video rounded-2xl overflow-hidden border border-slate-200 shadow-md bg-black inline-block" draggable="false"><iframe src="${embedSrc}" class="w-full h-full" frameborder="0" allowfullscreen allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"></iframe></div>${captionText ? `<figcaption class="text-xs text-slate-500 mt-1.5 text-center italic">${captionText}</figcaption>` : ''}</figure><p><br></p>`;
            } else {
                finalHtmlSnippet = `<figure class="my-4 text-center" draggable="false"><img src="${trimmedUrl}" alt="${captionText || 'Gambar Materi'}" class="w-full max-w-2xl rounded-xl border border-slate-200 mx-auto shadow-sm inline-block" draggable="false" />${captionText ? `<figcaption class="text-xs text-slate-500 mt-1.5 text-center italic">${captionText}</figcaption>` : ''}</figure><p><br></p>`;
            }
        }

        if (mode === 'visual') {
            if (editorRef.current) {
                editorRef.current.focus();
            }
            // Kembalikan posisi kursor terakhir yang disimpan pengguna
            if (savedRangeRef.current) {
                restoreSelection();
            } else if (editorRef.current) {
                // Jika belum ada kursor, letakkan di akhir dokumen (bukan di atas)
                const sel = window.getSelection();
                const range = document.createRange();
                range.selectNodeContents(editorRef.current);
                range.collapse(false); // false = di ujung akhir konten
                sel.removeAllRanges();
                sel.addRange(range);
            }

            document.execCommand('insertHTML', false, finalHtmlSnippet);
            syncContent();
            setTimeout(attachMediaAndLinkAttributes, 100);
        } else {
            onChange((value || '') + '\n' + finalHtmlSnippet);
        }

        resetMediaModal();
    };

    return (
        <div className={`border border-slate-200 rounded-2xl overflow-hidden bg-white shadow-2xs relative flex flex-col ${isFullscreen ? 'flex-1 min-h-0' : ''}`}>
            {/* Top Bar Editor */}
            <div className="px-3 py-2 bg-slate-50/80 border-b border-slate-200 flex flex-wrap items-center justify-between gap-2 shrink-0">
                {/* Kiri: Tambah Media */}
                <button
                    type="button"
                    onClick={openMediaModal}
                    className="border border-blue-200 bg-white hover:bg-blue-50 text-blue-600 text-xs font-semibold px-3 py-1.5 rounded-lg flex items-center gap-1.5 transition cursor-pointer shadow-2xs"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" className="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span>+ Tambah Media</span>
                </button>

                {/* Kanan: Segmented Toggle Visual / Code */}
                <div className="bg-slate-200/60 p-0.5 rounded-lg flex text-xs font-medium">
                    <button
                        type="button"
                        onClick={() => setMode('visual')}
                        className={`px-3 py-1 rounded-md transition cursor-pointer ${mode === 'visual'
                            ? 'bg-white text-blue-600 font-bold shadow-2xs'
                            : 'text-slate-600 hover:text-slate-900'
                            }`}
                    >
                        Visual
                    </button>
                    <button
                        type="button"
                        onClick={() => setMode('code')}
                        className={`px-3 py-1 rounded-md transition cursor-pointer ${mode === 'code'
                            ? 'bg-white text-blue-600 font-bold shadow-2xs'
                            : 'text-slate-600 hover:text-slate-900'
                            }`}
                    >
                        Code
                    </button>
                </div>
            </div>

            {/* Formatting Toolbar (Hanya aktif di mode Visual) */}
            {mode === 'visual' && (
                <div className="px-3 py-2 bg-white border-b border-slate-200 flex flex-wrap items-center gap-1 text-slate-700 shrink-0">
                    {/* Heading / Style dropdown */}
                    <select
                        value={formatStates.blockType}
                        onChange={(e) => handleFormatBlock(e.target.value)}
                        className={`px-2 py-1 text-xs border rounded-lg font-medium focus:outline-none mr-1 transition-colors ${formatStates.blockType !== '<p>' ? 'bg-blue-50 border-blue-300 text-blue-700 font-bold' : 'bg-white border-slate-200 text-slate-700'}`}
                    >
                        <option value="<p>">Paragraf Normal</option>
                        <option value="<h1>">Judul Utama (H1)</option>
                        <option value="<h2>">Sub Judul (H2)</option>
                        <option value="<h3>">Bagian Kecil (H3)</option>
                        <option value="<pre>">Blok Kode (&lt;pre&gt;)</option>
                    </select>

                    <div className="h-4 w-px bg-slate-200 mx-1"></div>

                    {/* B, I, U */}
                    <button
                        type="button"
                        onClick={() => exec('bold')}
                        title="Tebal (Bold)"
                        className={`w-7 h-7 rounded-lg flex items-center justify-center font-bold text-xs cursor-pointer transition-colors ${formatStates.bold ? 'bg-blue-100 text-blue-700 border border-blue-300 shadow-xs' : 'hover:bg-slate-100 text-slate-700'}`}
                    >
                        B
                    </button>
                    <button
                        type="button"
                        onClick={() => exec('italic')}
                        title="Miring (Italic)"
                        className={`w-7 h-7 rounded-lg flex items-center justify-center italic font-serif text-xs cursor-pointer transition-colors ${formatStates.italic ? 'bg-blue-100 text-blue-700 border border-blue-300 shadow-xs' : 'hover:bg-slate-100 text-slate-700'}`}
                    >
                        I
                    </button>
                    <button
                        type="button"
                        onClick={() => exec('underline')}
                        title="Garis Bawah (Underline)"
                        className={`w-7 h-7 rounded-lg flex items-center justify-center underline text-xs cursor-pointer transition-colors ${formatStates.underline ? 'bg-blue-100 text-blue-700 border border-blue-300 shadow-xs' : 'hover:bg-slate-100 text-slate-700'}`}
                    >
                        U
                    </button>

                    <div className="h-4 w-px bg-slate-200 mx-1"></div>

                    {/* Lists */}
                    <button
                        type="button"
                        onClick={() => exec('insertUnorderedList')}
                        title="Daftar Poin (Bullet List)"
                        className={`w-7 h-7 rounded-lg flex items-center justify-center cursor-pointer transition-colors ${formatStates.unorderedList ? 'bg-blue-100 text-blue-700 border border-blue-300 shadow-xs' : 'hover:bg-slate-100 text-slate-700'}`}
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" className="w-3.5 h-3.5 text-slate-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2">
                            <line x1="8" y1="6" x2="21" y2="6"></line>
                            <line x1="8" y1="12" x2="21" y2="12"></line>
                            <line x1="8" y1="18" x2="21" y2="18"></line>
                            <line x1="3" y1="6" x2="3.01" y2="6"></line>
                            <line x1="3" y1="12" x2="3.01" y2="12"></line>
                            <line x1="3" y1="18" x2="3.01" y2="18"></line>
                        </svg>
                    </button>
                    <button
                        type="button"
                        onClick={() => exec('insertOrderedList')}
                        title="Daftar Angka (Numbered List)"
                        className={`w-7 h-7 rounded-lg flex items-center justify-center cursor-pointer transition-colors ${formatStates.orderedList ? 'bg-blue-100 text-blue-700 border border-blue-300 shadow-xs' : 'hover:bg-slate-100 text-slate-700'}`}
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" className="w-3.5 h-3.5 text-slate-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2">
                            <line x1="10" y1="6" x2="21" y2="6"></line>
                            <line x1="10" y1="12" x2="21" y2="12"></line>
                            <line x1="10" y1="18" x2="21" y2="18"></line>
                            <path d="M4 6h1v4"></path>
                            <path d="M4 10h2"></path>
                        </svg>
                    </button>

                    <div className="h-4 w-px bg-slate-200 mx-1"></div>

                    {/* Alignment */}
                    <button
                        type="button"
                        onClick={() => exec('justifyLeft')}
                        title="Rata Kiri"
                        className={`w-7 h-7 rounded-lg flex items-center justify-center cursor-pointer transition-colors ${formatStates.justifyLeft ? 'bg-blue-100 text-blue-700 border border-blue-300 shadow-xs' : 'hover:bg-slate-100 text-slate-700'}`}
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" className="w-3.5 h-3.5 text-slate-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2">
                            <line x1="17" y1="10" x2="3" y2="10"></line>
                            <line x1="21" y1="6" x2="3" y2="6"></line>
                            <line x1="21" y1="14" x2="3" y2="14"></line>
                            <line x1="17" y1="18" x2="3" y2="18"></line>
                        </svg>
                    </button>
                    <button
                        type="button"
                        onClick={() => exec('justifyCenter')}
                        title="Rata Tengah"
                        className={`w-7 h-7 rounded-lg flex items-center justify-center cursor-pointer transition-colors ${formatStates.justifyCenter ? 'bg-blue-100 text-blue-700 border border-blue-300 shadow-xs' : 'hover:bg-slate-100 text-slate-700'}`}
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" className="w-3.5 h-3.5 text-slate-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2">
                            <line x1="18" y1="10" x2="6" y2="10"></line>
                            <line x1="21" y1="6" x2="3" y2="6"></line>
                            <line x1="21" y1="14" x2="3" y2="14"></line>
                            <line x1="18" y1="18" x2="6" y2="18"></line>
                        </svg>
                    </button>
                    <button
                        type="button"
                        onClick={() => exec('justifyRight')}
                        title="Rata Kanan"
                        className={`w-7 h-7 rounded-lg flex items-center justify-center cursor-pointer transition-colors ${formatStates.justifyRight ? 'bg-blue-100 text-blue-700 border border-blue-300 shadow-xs' : 'hover:bg-slate-100 text-slate-700'}`}
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" className="w-3.5 h-3.5 text-slate-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2">
                            <line x1="21" y1="10" x2="7" y2="10"></line>
                            <line x1="21" y1="6" x2="3" y2="6"></line>
                            <line x1="21" y1="14" x2="3" y2="14"></line>
                            <line x1="21" y1="18" x2="7" y2="18"></line>
                        </svg>
                    </button>

                    <div className="h-4 w-px bg-slate-200 mx-1"></div>

                    {/* Blockquote, Code block, Link, Clear */}
                    <button
                        type="button"
                        onClick={() => handleFormatBlock(formatStates.blockquote ? '<p>' : '<blockquote>')}
                        title="Kutipan (Blockquote)"
                        className={`w-7 h-7 rounded-lg flex items-center justify-center font-serif text-sm cursor-pointer transition-colors ${formatStates.blockquote ? 'bg-blue-100 text-blue-700 border border-blue-300 shadow-xs' : 'hover:bg-slate-100 text-slate-700'}`}
                    >
                        “
                    </button>
                    <button
                        type="button"
                        onClick={handleInsertCodeBlock}
                        title="Sisipkan Blok Kode"
                        className={`px-2 py-1 rounded-lg flex items-center gap-1 text-[11px] font-mono font-bold cursor-pointer transition-colors ${formatStates.codeBlock ? 'bg-blue-100 text-blue-700 border border-blue-300 shadow-xs' : 'hover:bg-slate-100 text-slate-700'}`}
                    >
                        <span>&lt;/&gt;</span>
                    </button>
                    <button
                        type="button"
                        onClick={handleInsertLink}
                        title="Sisipkan Tautan (Link)"
                        className="w-7 h-7 rounded-lg hover:bg-slate-100 flex items-center justify-center cursor-pointer"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" className="w-3.5 h-3.5 text-slate-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2">
                            <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path>
                            <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path>
                        </svg>
                    </button>
                    <button
                        type="button"
                        onClick={() => exec('removeFormat')}
                        title="Hapus Format (Clear Formatting)"
                        className="w-7 h-7 rounded-lg hover:bg-slate-100 flex items-center justify-center text-xs text-rose-500 font-bold cursor-pointer"
                    >
                        Tx
                    </button>
                </div>
            )}

            {/* Area Ketik Editor */}
            <div className={`relative ${isFullscreen ? 'flex-1 min-h-0 flex flex-col' : ''}`}>
                {mode === 'visual' ? (
                    <div
                        ref={editorViewportRef}
                        onScroll={handleEditorScroll}
                        className={`overflow-y-auto relative ${isFullscreen ? 'flex-1 h-full min-h-[350px]' : 'min-h-[260px] max-h-[380px]'}`}
                        style={{ minHeight: isFullscreen ? '350px' : '260px' }}
                    >
                        <div
                            ref={editorRef}
                            contentEditable={true}
                            onInput={handleVisualInput}
                            onBlur={handleVisualInput}
                            onKeyUp={saveSelection}
                            onMouseUp={saveSelection}
                            onClick={handleEditorClick}
                            onKeyDown={handleEditorKeyDown}
                            onDragStart={(e) => { e.preventDefault(); return false; }}
                            onDragOver={(e) => { e.preventDefault(); return false; }}
                            onDragLeave={(e) => { e.preventDefault(); return false; }}
                            onDrop={(e) => { e.preventDefault(); return false; }}
                            className="flow-root p-4 text-sm text-slate-800 leading-relaxed focus:outline-none prose prose-slate max-w-none min-h-full [&_h1]:text-xl [&_h1]:font-black [&_h1]:text-slate-900 [&_h1]:mb-2 [&_h2]:text-lg [&_h2]:font-extrabold [&_h2]:text-slate-800 [&_h2]:mb-2 [&_h3]:text-base [&_h3]:font-bold [&_h3]:text-slate-800 [&_h3]:mb-1 [&_p]:mb-2.5 [&_ul]:list-disc [&_ul]:pl-5 [&_ul]:mb-2.5 [&_ol]:list-decimal [&_ol]:pl-5 [&_ol]:mb-2.5 [&_blockquote]:border-l-4 [&_blockquote]:border-blue-400 [&_blockquote]:pl-3 [&_blockquote]:italic [&_blockquote]:text-slate-600 [&_pre]:bg-slate-900 [&_pre]:text-emerald-400 [&_pre]:p-3 [&_pre]:rounded-xl [&_pre]:font-mono [&_pre]:text-xs [&_pre]:my-2.5 [&_code]:bg-slate-100 [&_code]:px-1.5 [&_code]:py-0.5 [&_code]:rounded [&_code]:text-xs [&_code]:font-mono [&_a]:text-blue-600 [&_a]:underline [&_a]:hover:text-blue-800 [&_img]:rounded-xl [&_img]:transition-all [&_video]:rounded-xl [&_iframe]:rounded-xl [&_figure]:my-4"
                        />

                        {/* Floating Mini-Toolbar Media (Gambar & Video) - Ringkas & Lengkap */}
                        {selectedMedia && mediaToolbarPos && (
                            <div
                                style={{ top: `${mediaToolbarPos.top}px`, left: `${mediaToolbarPos.left}px` }}
                                className="media-interactive-overlay absolute z-30 bg-slate-900/95 backdrop-blur-md text-white p-1.5 rounded-xl shadow-2xl flex items-center gap-1.5 text-[11px] font-semibold border border-slate-700 select-none animate-in fade-in zoom-in-95 duration-100 max-w-full"
                            >
                                {/* 1. Ukuran */}
                                <div className="flex items-center gap-0.5">
                                    <span className="text-[10px] text-slate-400 px-1 border-r border-slate-700 hidden sm:inline">Ukuran:</span>
                                    <button type="button" onClick={() => setMediaPresetWidth('25%')} title="Ukuran 25%" className="px-1.5 py-0.5 hover:bg-white/20 rounded cursor-pointer">25%</button>
                                    <button type="button" onClick={() => setMediaPresetWidth('50%')} title="Ukuran 50%" className="px-1.5 py-0.5 hover:bg-white/20 rounded cursor-pointer">50%</button>
                                    <button type="button" onClick={() => setMediaPresetWidth('75%')} title="Ukuran 75%" className="px-1.5 py-0.5 hover:bg-white/20 rounded cursor-pointer">75%</button>
                                    <button type="button" onClick={() => setMediaPresetWidth('100%')} title="Ukuran 100%" className="px-1.5 py-0.5 hover:bg-white/20 rounded cursor-pointer">100%</button>
                                </div>

                                <div className="h-3 w-px bg-slate-700"></div>

                                {/* 2. Perataan (Align) */}
                                <div className="flex items-center gap-0.5">
                                    <button type="button" onClick={() => setMediaAlignment('left')} title="Rata Kiri (Teks di Kanan)" className="p-1 hover:bg-white/20 rounded cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" className="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2"><line x1="17" y1="10" x2="3" y2="10"></line><line x1="21" y1="6" x2="3" y2="6"></line><line x1="21" y1="14" x2="3" y2="14"></line><line x1="17" y1="18" x2="3" y2="18"></line></svg>
                                    </button>
                                    <button type="button" onClick={() => setMediaAlignment('center')} title="Rata Tengah (Teks di Atas & Bawah)" className="p-1 hover:bg-white/20 rounded cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" className="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2"><line x1="18" y1="10" x2="6" y2="10"></line><line x1="21" y1="6" x2="3" y2="6"></line><line x1="21" y1="14" x2="3" y2="14"></line><line x1="18" y1="18" x2="6" y2="18"></line></svg>
                                    </button>
                                    <button type="button" onClick={() => setMediaAlignment('right')} title="Rata Kanan (Teks di Kiri)" className="p-1 hover:bg-white/20 rounded cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" className="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2"><line x1="21" y1="10" x2="7" y2="10"></line><line x1="21" y1="6" x2="3" y2="6"></line><line x1="21" y1="14" x2="3" y2="14"></line><line x1="21" y1="18" x2="7" y2="18"></line></svg>
                                    </button>
                                </div>

                                <div className="h-3 w-px bg-slate-700"></div>

                                {/* 3. Geser Posisi: Atas, Bawah, Kiri, Kanan */}
                                <div className="flex items-center gap-0.5">
                                    <button
                                        type="button"
                                        onClick={moveMediaUp}
                                        title="Geser Media ke Paragraf Atas"
                                        className="px-1.5 py-0.5 hover:bg-white/20 rounded cursor-pointer flex items-center gap-0.5 text-slate-200 hover:text-white"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg" className="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M5 15l7-7 7 7" /></svg>
                                        <span className="text-[10px]">Atas</span>
                                    </button>
                                    <button
                                        type="button"
                                        onClick={moveMediaDown}
                                        title="Geser Media ke Paragraf Bawah"
                                        className="px-1.5 py-0.5 hover:bg-white/20 rounded cursor-pointer flex items-center gap-0.5 text-slate-200 hover:text-white"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg" className="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M19 9l-7 7-7-7" /></svg>
                                        <span className="text-[10px]">Bawah</span>
                                    </button>
                                    <button
                                        type="button"
                                        onClick={moveMediaLeft}
                                        title="Geser Media ke Kiri (Text Wrap)"
                                        className="px-1.5 py-0.5 hover:bg-white/20 rounded cursor-pointer flex items-center gap-0.5 text-slate-200 hover:text-white"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg" className="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M15 19l-7-7 7-7" /></svg>
                                        <span className="text-[10px]">Kiri</span>
                                    </button>
                                    <button
                                        type="button"
                                        onClick={moveMediaRight}
                                        title="Geser Media ke Kanan (Text Wrap)"
                                        className="px-1.5 py-0.5 hover:bg-white/20 rounded cursor-pointer flex items-center gap-0.5 text-slate-200 hover:text-white"
                                    >
                                        <span className="text-[10px]">Kanan</span>
                                        <svg xmlns="http://www.w3.org/2000/svg" className="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M9 5l7 7-7 7" /></svg>
                                    </button>
                                </div>

                                <div className="h-3 w-px bg-slate-700"></div>

                                {/* 4. Hapus */}
                                <button
                                    type="button"
                                    onClick={deleteSelectedMedia}
                                    title="Hapus Media"
                                    className="px-1.5 py-0.5 text-rose-400 hover:bg-rose-500/20 hover:text-rose-300 rounded cursor-pointer flex items-center gap-1"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" className="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                    <span className="text-[10px]">Hapus</span>
                                </button>
                            </div>
                        )}

                        {/* Kotak Seleksi Bergaris & 8 Titik Resize Handle pada Media Terpilih */}
                        {selectedMedia && mediaBoxRect && (
                            <div
                                style={{
                                    top: `${mediaBoxRect.top}px`,
                                    left: `${mediaBoxRect.left}px`,
                                    width: `${mediaBoxRect.width}px`,
                                    height: `${mediaBoxRect.height}px`
                                }}
                                className="media-interactive-overlay absolute z-20 pointer-events-none border-2 border-blue-500 rounded-xl"
                            >
                                {/* Area Gambar: Klik untuk Pilih & Tahan-Seret Mulus */}
                                <div
                                    onPointerDown={handleMediaPointerDown}
                                    title="Klik untuk memilih atau tahan dan seret untuk memindahkan gambar"
                                    className="pointer-events-auto absolute inset-2 cursor-grab active:cursor-grabbing hover:bg-blue-500/10 transition-colors rounded-lg flex items-center justify-center group select-none"
                                >
                                    <div className="opacity-0 group-hover:opacity-100 transition-opacity bg-slate-900/80 backdrop-blur-sm text-white px-2 py-1 rounded-md text-[10px] font-medium flex items-center gap-1 shadow-sm select-none pointer-events-none">
                                        <svg xmlns="http://www.w3.org/2000/svg" className="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M4 8h16M4 16h16" /></svg>
                                        <span>Tahan & Seret Gambar</span>
                                    </div>
                                </div>
                                {/* Pojok Kiri Atas (NW) */}
                                <div
                                    onMouseDown={(e) => handleResizeMouseDown(e, 'nw')}
                                    title="Tarik sudut kiri-atas untuk mengubah ukuran"
                                    className="pointer-events-auto absolute -top-1.5 -left-1.5 w-3.5 h-3.5 bg-blue-600 border-2 border-white rounded-full shadow-md cursor-nwse-resize hover:scale-125 transition-transform"
                                />
                                {/* Sisi Atas Tengah (N) */}
                                <div
                                    onMouseDown={(e) => handleResizeMouseDown(e, 'n')}
                                    title="Tarik sisi atas untuk mengatur tinggi"
                                    className="pointer-events-auto absolute -top-1.5 left-1/2 -translate-x-1/2 w-4 h-2 bg-blue-600 border border-white rounded-xs shadow-md cursor-ns-resize hover:scale-125 transition-transform"
                                />
                                {/* Pojok Kanan Atas (NE) */}
                                <div
                                    onMouseDown={(e) => handleResizeMouseDown(e, 'ne')}
                                    title="Tarik sudut kanan-atas untuk mengubah ukuran"
                                    className="pointer-events-auto absolute -top-1.5 -right-1.5 w-3.5 h-3.5 bg-blue-600 border-2 border-white rounded-full shadow-md cursor-nesw-resize hover:scale-125 transition-transform"
                                />
                                {/* Sisi Kanan Tengah (E) */}
                                <div
                                    onMouseDown={(e) => handleResizeMouseDown(e, 'e')}
                                    title="Tarik sisi kanan untuk mengatur lebar"
                                    className="pointer-events-auto absolute top-1/2 -translate-y-1/2 -right-1.5 w-2 h-4 bg-blue-600 border border-white rounded-xs shadow-md cursor-ew-resize hover:scale-125 transition-transform"
                                />
                                {/* Pojok Kanan Bawah (SE) */}
                                <div
                                    onMouseDown={(e) => handleResizeMouseDown(e, 'se')}
                                    title="Tarik sudut kanan-bawah untuk mengubah ukuran"
                                    className="pointer-events-auto absolute -bottom-1.5 -right-1.5 w-3.5 h-3.5 bg-blue-600 border-2 border-white rounded-full shadow-md cursor-nwse-resize hover:scale-125 transition-transform"
                                />
                                {/* Sisi Bawah Tengah (S) */}
                                <div
                                    onMouseDown={(e) => handleResizeMouseDown(e, 's')}
                                    title="Tarik sisi bawah untuk mengatur tinggi"
                                    className="pointer-events-auto absolute -bottom-1.5 left-1/2 -translate-x-1/2 w-4 h-2 bg-blue-600 border border-white rounded-xs shadow-md cursor-ns-resize hover:scale-125 transition-transform"
                                />
                                {/* Pojok Kiri Bawah (SW) */}
                                <div
                                    onMouseDown={(e) => handleResizeMouseDown(e, 'sw')}
                                    title="Tarik sudut kiri-bawah untuk mengubah ukuran"
                                    className="pointer-events-auto absolute -bottom-1.5 -left-1.5 w-3.5 h-3.5 bg-blue-600 border-2 border-white rounded-full shadow-md cursor-nesw-resize hover:scale-125 transition-transform"
                                />
                                {/* Sisi Kiri Tengah (W) */}
                                <div
                                    onMouseDown={(e) => handleResizeMouseDown(e, 'w')}
                                    title="Tarik sisi kiri untuk mengatur lebar"
                                    className="pointer-events-auto absolute top-1/2 -translate-y-1/2 -left-1.5 w-2 h-4 bg-blue-600 border border-white rounded-xs shadow-md cursor-ew-resize hover:scale-125 transition-transform"
                                />
                            </div>
                        )}

                        {/* Floating Tooltip Link Terpilih */}
                        {selectedLink && (
                            <div
                                style={{ top: `${selectedLink.rect.top}px`, left: `${selectedLink.rect.left}px` }}
                                className="link-interactive-tooltip absolute z-30 bg-white border border-slate-200 rounded-xl shadow-xl p-2 flex items-center gap-2 text-xs select-none animate-in fade-in zoom-in-95 duration-100"
                            >
                                <a
                                    href={selectedLink.url}
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    className="text-blue-600 hover:text-blue-700 font-bold flex items-center gap-1 hover:underline max-w-[200px] truncate"
                                >
                                    <span>Buka Link</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" className="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2.5" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                    </svg>
                                </a>
                                <div className="h-3 w-px bg-slate-200"></div>
                                <button
                                    type="button"
                                    onClick={deleteSelectedLink}
                                    className="text-rose-500 hover:text-rose-700 font-semibold cursor-pointer"
                                >
                                    Hapus Link
                                </button>
                            </div>
                        )}
                    </div>
                ) : (
                    <textarea
                        value={value || ''}
                        onChange={(e) => onChange(e.target.value)}
                        className={`w-full p-4 text-xs font-mono bg-slate-950 text-emerald-400 focus:outline-none leading-relaxed resize-y ${isFullscreen ? 'flex-1 h-full min-h-[350px]' : 'min-h-[260px] max-h-[380px]'
                            }`}
                        placeholder="<!-- Tulis atau edit kode HTML materi di sini -->"
                    />
                )}
            </div>

            {/* Modal Sisipkan Media (2 Tab: Unggah dari Perangkat & Tautan/YouTube) */}
            {showMediaModal && (
                <div className="fixed inset-0 z-[60] bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
                    <div className="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-slate-100 animate-in fade-in zoom-in-95 duration-150">
                        <div className="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                            <div className="flex items-center gap-2.5">
                                <div className="w-8 h-8 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center font-bold text-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" className="w-4 h-4 text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <h4 className="text-sm font-extrabold text-slate-900">Sisipkan Media ke Materi</h4>
                            </div>
                            <button
                                type="button"
                                onClick={resetMediaModal}
                                className="w-7 h-7 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center cursor-pointer transition text-xs font-bold"
                            >
                                ✕
                            </button>
                        </div>

                        <div className="space-y-4">
                            {/* 2 Tab Switcher */}
                            <div className="flex rounded-xl bg-slate-100 p-1">
                                <button
                                    type="button"
                                    onClick={() => {
                                        setMediaTab('upload');
                                        setUploadError(null);
                                    }}
                                    className={`flex-1 py-1.5 text-xs font-bold rounded-lg transition cursor-pointer flex items-center justify-center gap-1.5 ${mediaTab === 'upload' ? 'bg-white text-blue-600 shadow-2xs' : 'text-slate-600 hover:text-slate-900'
                                        }`}
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" className="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                    </svg>
                                    <span>Unggah dari Perangkat</span>
                                </button>
                                <button
                                    type="button"
                                    onClick={() => {
                                        setMediaTab('url');
                                        setUploadError(null);
                                    }}
                                    className={`flex-1 py-1.5 text-xs font-bold rounded-lg transition cursor-pointer flex items-center justify-center gap-1.5 ${mediaTab === 'url' ? 'bg-white text-blue-600 shadow-2xs' : 'text-slate-600 hover:text-slate-900'
                                        }`}
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" className="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                                    </svg>
                                    <span>Tautan / YouTube</span>
                                </button>
                            </div>

                            {/* Error Message Box */}
                            {uploadError && (
                                <div className="p-3 bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold rounded-xl flex items-center gap-2">
                                    <span className="w-2 h-2 rounded-full bg-rose-500"></span>
                                    <span>{uploadError}</span>
                                </div>
                            )}

                            {/* TAB 1: UNGGAH DARI PERANGKAT */}
                            {mediaTab === 'upload' && (
                                <div className="space-y-3">
                                    <input
                                        type="file"
                                        ref={fileInputRef}
                                        accept="image/*,video/*"
                                        onChange={(e) => {
                                            if (e.target.files && e.target.files[0]) {
                                                handleFileSelect(e.target.files[0]);
                                            }
                                        }}
                                        className="hidden"
                                    />

                                    {!selectedFile ? (
                                        <div
                                            onClick={() => fileInputRef.current && fileInputRef.current.click()}
                                            onDragOver={handleDragOver}
                                            onDragLeave={handleDragLeave}
                                            onDrop={handleDrop}
                                            className={`border-2 border-dashed rounded-2xl p-6 text-center cursor-pointer transition select-none ${isDragging
                                                ? 'border-blue-500 bg-blue-50/60 scale-[1.01]'
                                                : 'border-slate-300 hover:border-blue-500 hover:bg-blue-50/40 bg-slate-50/50'
                                                }`}
                                        >
                                            <div className="w-12 h-12 rounded-2xl bg-blue-100 text-blue-600 flex items-center justify-center mx-auto mb-2">
                                                <svg xmlns="http://www.w3.org/2000/svg" className="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                                </svg>
                                            </div>
                                            <p className="text-xs font-bold text-slate-800">
                                                Klik untuk pilih Gambar/Video atau seret file ke sini
                                            </p>
                                            <p className="text-[11px] text-slate-400 mt-1">
                                                Mendukung JPG, PNG, WEBP, GIF, MP4, WebM (Maks. 25MB)
                                            </p>
                                        </div>
                                    ) : (
                                        <div className="border border-slate-200 rounded-2xl p-3 bg-slate-50/80 space-y-3">
                                            {/* Pratinjau Gambar atau Video */}
                                            <div className="relative rounded-xl overflow-hidden bg-slate-900/10 flex items-center justify-center">
                                                {fileType === 'image' ? (
                                                    <img
                                                        src={filePreviewUrl}
                                                        alt="Pratinjau"
                                                        className="max-h-48 mx-auto rounded-xl object-contain shadow-xs bg-white"
                                                    />
                                                ) : (
                                                    <video
                                                        controls
                                                        src={filePreviewUrl}
                                                        className="max-h-48 w-full rounded-xl bg-black"
                                                    />
                                                )}
                                            </div>

                                            <div className="flex items-center justify-between text-xs px-1">
                                                <div className="truncate max-w-[280px]">
                                                    <p className="font-bold text-slate-800 truncate">{selectedFile.name}</p>
                                                    <p className="text-[10px] text-slate-400">
                                                        {(selectedFile.size / (1024 * 1024)).toFixed(2)} MB • {fileType === 'image' ? 'Gambar' : 'Video'}
                                                    </p>
                                                </div>
                                                <div className="flex items-center gap-2">
                                                    <button
                                                        type="button"
                                                        onClick={() => fileInputRef.current && fileInputRef.current.click()}
                                                        className="px-2.5 py-1 text-slate-600 hover:text-slate-900 hover:bg-slate-200/60 rounded-lg font-semibold transition cursor-pointer"
                                                    >
                                                        Ganti Berkas
                                                    </button>
                                                    <button
                                                        type="button"
                                                        onClick={() => {
                                                            setSelectedFile(null);
                                                            setFilePreviewUrl(null);
                                                            setFileType(null);
                                                        }}
                                                        className="px-2.5 py-1 text-rose-600 hover:bg-rose-50 rounded-lg font-semibold transition cursor-pointer"
                                                    >
                                                        Hapus
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    )}

                                    <div>
                                        <label className="block text-xs font-bold text-slate-700 mb-1">
                                            Keterangan Media (Opsional)
                                        </label>
                                        <input
                                            type="text"
                                            value={mediaCaption}
                                            onChange={(e) => setMediaCaption(e.target.value)}
                                            placeholder="Contoh: Video demonstrasi instalasi XAMPP atau skema relasi database"
                                            className="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-blue-500"
                                        />
                                    </div>
                                </div>
                            )}

                            {/* TAB 2: TAUTAN / YOUTUBE */}
                            {mediaTab === 'url' && (
                                <div className="space-y-3">
                                    <div>
                                        <label className="block text-xs font-bold text-slate-700 mb-1">
                                            Tautan Gambar atau Video YouTube <span className="text-rose-500">*</span>
                                        </label>
                                        <input
                                            type="url"
                                            value={inputUrl}
                                            onChange={(e) => setInputUrl(e.target.value)}
                                            placeholder="Contoh: https://www.youtube.com/watch?v=... atau https://domain.com/gambar.png"
                                            className="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-blue-500"
                                            autoFocus
                                        />
                                        <p className="text-[11px] text-slate-400 mt-1">
                                            Sistem otomatis mengenali tautan YouTube dan mengubahnya menjadi pemutar video interaktif 16:9.
                                        </p>
                                    </div>

                                    <div>
                                        <label className="block text-xs font-bold text-slate-700 mb-1">
                                            Keterangan Media (Opsional)
                                        </label>
                                        <input
                                            type="text"
                                            value={mediaCaption}
                                            onChange={(e) => setMediaCaption(e.target.value)}
                                            placeholder="Contoh: Video penjelasan pengantar basis data relasional"
                                            className="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-blue-500"
                                        />
                                    </div>
                                </div>
                            )}

                            {/* Tombol Aksi Bawah */}
                            <div className="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                                <button
                                    type="button"
                                    onClick={resetMediaModal}
                                    className="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-bold cursor-pointer transition"
                                >
                                    Batal
                                </button>
                                <button
                                    type="button"
                                    onClick={handleInsertMedia}
                                    disabled={isUploading}
                                    className="px-5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 disabled:opacity-50 text-white text-xs font-bold shadow-xs cursor-pointer transition flex items-center gap-1.5"
                                >
                                    {isUploading ? (
                                        <>
                                            <span className="w-3.5 h-3.5 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
                                            <span>Mengunggah...</span>
                                        </>
                                    ) : (
                                        <span>Sisipkan ke Editor</span>
                                    )}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            )}
        </div>
    );
}

window.Icons = Icons;
window.RichTextEditor = RichTextEditor;

const defaultInitialCourses = [
    {
        id: 1,
        judul: 'Dasar-Dasar Database Kelas X',
        deskripsi: 'Mengenal database, tabel, kolom, baris, dan tipe data sebagai dasar menyimpan data aplikasi.',
        status: 'Terbit',
        kelasTarget: 'X RPL 1, XII RPL 2',
        totalSiswa: 71,
        modulCount: 2,
        itemCount: 7,
        updatedAt: '20 Nov 2026',
        modules: [
            {
                id: 'mod-1-1',
                title: 'Modul 1: Pengenalan Database',
                description: 'Kenapa Butuh Database?',
                lessons: [
                    { id: 'les-1-1-1', title: 'Pengenalan & Definisi Database', type: 'materi', duration: '15 Menit', content: 'Database atau basis data adalah kumpulan data yang terorganisir secara sistematis.', isHidden: false },
                    { id: 'les-1-1-2', title: 'KONSEP DASAR DATABASE', type: 'materi', duration: '20 Menit', content: 'Membahas entitas, atribut, relasi, dan tabel dalam arsitektur RDBMS.', isHidden: false },
                    { id: 'les-1-1-3', title: 'TIPE DATA: VARCHAR, INT, DATE & BOOLEAN', type: 'materi', duration: '25 Menit', content: 'Memahami perbedaan tipe data teks, bilangan bulat, tanggal, dan nilai kebenaran.', isHidden: false },
                    { id: 'les-1-1-4', title: 'PRIMARY KEY & FOREIGN KEY', type: 'materi', duration: '30 Menit', content: 'Integritas referensial dan kunci primer untuk mengidentifikasi baris data secara unik.', isHidden: false },
                    {
                        id: 'les-1-1-5',
                        title: 'Kuis: Dasar Database (5 soal)',
                        type: 'kuis',
                        duration: '20 Menit',
                        kkm: 75,
                        isHidden: false,
                        questions: [
                            { id: 1, question: 'Kunci unik utama dalam sebuah tabel database dinamakan...', optionA: 'Foreign Key', optionB: 'Primary Key', optionC: 'Candidate Key', optionD: 'Index Key', answer: 'B' },
                            { id: 2, question: 'Tipe data yang paling cocok untuk menyimpan tanggal lahir adalah...', optionA: 'INT', optionB: 'VARCHAR', optionC: 'DATE', optionD: 'BOOLEAN', answer: 'C' },
                            { id: 3, question: 'Perintah SQL yang digunakan untuk mengambil data dari tabel adalah...', optionA: 'INSERT', optionB: 'UPDATE', optionC: 'DELETE', optionD: 'SELECT', answer: 'D' }
                        ]
                    }
                ]
            },
            {
                id: 'mod-1-2',
                title: 'Modul 2: Membuat Database & Tabel Relasional',
                description: 'Praktik membuat database dan tabel dengan skema relasi di MySQL.',
                lessons: [
                    { id: 'les-1-2-1', title: 'Sintaks CREATE DATABASE & CREATE TABLE', type: 'materi', duration: '25 Menit', content: 'Langkah teknis membuat struktur tabel menggunakan MySQL Workbench / phpMyAdmin.', isHidden: false },
                    { id: 'les-1-2-2', title: 'Normalisasi Database (1NF sampai 3NF)', type: 'materi', duration: '35 Menit', content: 'Mencegah redundansi dan anomali data dengan teknik normalisasi tabel.', isHidden: false }
                ]
            }
        ]
    },
    {
        id: 2,
        judul: 'Dasar-Dasar CSS & Layout Flexbox',
        deskripsi: 'Panduan menyusun tata letak halaman web responsif dengan teknik modern CSS Flexbox.',
        status: 'Terbit',
        kelasTarget: 'X RPL 1',
        totalSiswa: 36,
        modulCount: 2,
        itemCount: 4,
        updatedAt: '18 Nov 2026',
        modules: [
            {
                id: 'mod-2-1',
                title: 'Modul 1: Konsep Dasar CSS Flexbox',
                description: 'Flex container vs Flex items',
                lessons: [
                    { id: 'les-2-1-1', title: 'Display Flex & Direction', type: 'materi', duration: '20 Menit', content: 'Mengenal sumbu utama (main axis) dan sumbu silang (cross axis).', isHidden: false },
                    { id: 'les-2-1-2', title: 'Justify-Content & Align-Items', type: 'materi', duration: '25 Menit', content: 'Mengatur perataan elemen secara horizontal dan vertikal secara instan.', isHidden: false }
                ]
            },
            {
                id: 'mod-2-2',
                title: 'Modul 2: Flexbox Grid Responsif',
                description: 'Membuat layout navbar dan card responsif',
                lessons: [
                    { id: 'les-2-2-1', title: 'Flex-Wrap & Gap Spacing', type: 'materi', duration: '25 Menit', content: 'Menangani pembungkusan elemen ke baris baru secara otomatis.', isHidden: false },
                    {
                        id: 'les-2-2-2', title: 'Kuis: Flexbox Master', type: 'kuis', duration: '15 Menit', kkm: 75, isHidden: false, questions: [
                            { id: 1, question: 'Properti untuk membuat elemen menjadi flex container adalah...', optionA: 'display: grid', optionB: 'display: flex', optionC: 'position: absolute', optionD: 'flex-direction: row', answer: 'B' }
                        ]
                    }
                ]
            }
        ]
    },
    {
        id: 3,
        judul: 'Struktur Semantik HTML5',
        deskripsi: 'Pengenalan elemen semantik header, nav, main, section, article, dan footer sesuai standar W3C.',
        status: 'Draf',
        kelasTarget: 'X RPL 1',
        totalSiswa: 36,
        modulCount: 1,
        itemCount: 2,
        updatedAt: '15 Nov 2026',
        modules: [
            {
                id: 'mod-3-1',
                title: 'Modul 1: Elemen Semantik Modern',
                description: 'Membangun struktur dokumen web yang ramah SEO dan aksesibilitas.',
                lessons: [
                    { id: 'les-3-1-1', title: 'Pengenalan Header, Main, dan Footer', type: 'materi', duration: '20 Menit', content: 'Struktur standar hierarki dokumen HTML5.', isHidden: false },
                    { id: 'les-3-1-2', title: 'Section vs Article vs Aside', type: 'materi', duration: '25 Menit', content: 'Kapan menggunakan tag section atau tag article untuk konten independen.', isHidden: false }
                ]
            }
        ]
    }
];

// Inisialisasi daftar pembelajaran dari localStorage jika ada (dengan auto-migration modul)
window.defaultInitialCourses = defaultInitialCourses;

function StructureGuideModal({
    show,
    onClose,
    onContinueImport,
    structureGuideTab,
    setStructureGuideTab,
    guideCopied,
    handleCopyWordGuide,
}) {
    if (!show) return null;
    const setShowStructureGuideModal = (val) => { if (!val) onClose(); };
    const setShowImportModal = (val) => { if (val) onContinueImport(); };
    return (
        <div data-lenis-prevent="true" className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
                            <div className="w-full max-w-4xl max-h-[88vh] flex flex-col overflow-hidden rounded-3xl bg-white shadow-2xl border border-slate-200">
                                {/* Sticky Header */}
                                <div className="shrink-0 px-7 pt-6 pb-4 border-b border-slate-100 flex items-center justify-between gap-4">
                                    <div className="flex items-center gap-3">
                                        <div className="w-10 h-10 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                                            <svg xmlns="http://www.w3.org/2000/svg" className="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                        </div>
                                        <div>
                                            <h3 className="text-lg font-black text-slate-900 tracking-tight">Tata Cara Struktur File Pembelajaran</h3>
                                            <p className="text-xs text-slate-500 font-medium">Panduan lengkap format impor PDF, Word (.docx), dan Excel (.xlsx/.csv)</p>
                                        </div>
                                    </div>
                                    <button
                                        type="button"
                                        onClick={() => setShowStructureGuideModal(false)}
                                        className="w-9 h-9 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center cursor-pointer transition shrink-0"
                                    >
                                        ✕
                                    </button>
                                </div>

                                {/* Scrollable Body */}
                                <div className="flex-1 overflow-y-auto px-7 py-5 space-y-5 text-xs teacher-modal-scroll">
                                    {/* Badge Info Batas File */}
                                    <div className="flex items-center gap-2.5 px-4 py-3 rounded-2xl bg-blue-50/80 border border-blue-200/80 text-blue-800 font-semibold">
                                        <svg xmlns="http://www.w3.org/2000/svg" className="w-4 h-4 text-blue-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth="2">
                                            <path strokeLinecap="round" strokeLinejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span>Format didukung: <strong>PDF (.pdf)</strong>, <strong>Word (.docx)</strong>, <strong>Excel (.xlsx / .csv)</strong> • Ukuran maksimal: <strong>2 MB</strong> • Mendukung Teks, Gambar, Blok Kode, &amp; Tabel</span>
                                    </div>

                                    {/* Tab Switcher Format Contoh File */}
                                    <div className="grid grid-cols-2 gap-2 p-1.5 rounded-2xl bg-slate-100 border border-slate-200/70">
                                        <button
                                            type="button"
                                            onClick={() => setStructureGuideTab('word_pdf')}
                                            className={`py-2.5 px-4 rounded-xl text-xs font-bold transition cursor-pointer flex items-center justify-center gap-2 ${
                                                structureGuideTab === 'word_pdf'
                                                    ? 'bg-white text-blue-600 shadow-2xs'
                                                    : 'text-slate-600 hover:text-slate-900'
                                            }`}
                                        >
                                            <span>Format Word (.docx) &amp; PDF (.pdf)</span>
                                        </button>
                                        <button
                                            type="button"
                                            onClick={() => setStructureGuideTab('excel_csv')}
                                            className={`py-2.5 px-4 rounded-xl text-xs font-bold transition cursor-pointer flex items-center justify-center gap-2 ${
                                                structureGuideTab === 'excel_csv'
                                                    ? 'bg-white text-emerald-700 shadow-2xs'
                                                    : 'text-slate-600 hover:text-slate-900'
                                            }`}
                                        >
                                            <span>Format Excel (.xlsx) &amp; CSV (.csv)</span>
                                        </button>
                                    </div>

                                    {structureGuideTab === 'word_pdf' ? (
                                        <div className="space-y-4">
                                            {/* Daftar Aturan Kata Kunci Wajib */}
                                            <div className="rounded-2xl border border-slate-200 overflow-hidden">
                                                <div className="px-4 py-2.5 bg-slate-50 border-b border-slate-200 font-extrabold text-slate-800">
                                                    Daftar Kata Kunci Penanda Struktur
                                                </div>
                                                <div className="divide-y divide-slate-100">
                                                    {[
                                                        { key: 'JUDUL: / DESKRIPSI: / KELAS:', desc: 'Identitas paket pembelajaran dan kelas target (opsional di bagian paling atas dokumen).' },
                                                        { key: 'MODUL: / MATERI: / DURASI: / ISI:', desc: 'Struktur bab, judul materi, estimasi durasi, dan isi teks pembelajaran.' },
                                                        { key: 'KUIS: / SOAL: / A.-D. / KUNCI:', desc: 'Blok kuis, butir soal, opsi pilihan ganda A-D, dan huruf kunci jawaban benar.' },
                                                        { key: 'TIPE: ESAI / POIN:', desc: 'Tambahkan di bawah SOAL: untuk soal uraian dan bobot poin soal.' },
                                                        { key: 'Gambar Materi / Soal', desc: 'Cukup sisipkan gambar langsung di dalam dokumen Word (Insert → Pictures) tepat di bawah paragraf ISI: atau di bawah SOAL:. Sistem otomatis mengekstrak gambar tersebut, menyimpannya ke server sekolah (storage/app/public/imports/images/), dan menampilkannya pada posisi yang sesuai.' },
                                                        { key: '[CODE: bahasa] ... [/CODE]', desc: 'Menyisipkan blok kode rapi (mendukung html, php, js, python, cpp, sql).' },
                                                        { key: '[TABEL] Kolom 1 | Kolom 2 [/TABEL]', desc: 'Menyisipkan tabel terstruktur (atau buat tabel asli di Microsoft Word).' },
                                                    ].map((row, idx) => (
                                                        <div key={idx} className="px-4 py-2.5 flex flex-col sm:flex-row sm:items-center gap-1.5 sm:gap-4 bg-white">
                                                            <code className="px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 font-bold text-[11px] w-fit shrink-0">{row.key}</code>
                                                            <span className="text-slate-600 leading-relaxed">{row.desc}</span>
                                                        </div>
                                                    ))}
                                                </div>
                                            </div>

                                            {/* Pratinjau Visual Dokumen Asli Word / PDF */}
                                            <div className="space-y-2">
                                                <div className="flex items-center justify-between">
                                                    <span className="font-extrabold text-slate-800">Pratinjau Visual Dokumen Word / PDF</span>
                                                </div>
                                                <div className="relative bg-white border border-slate-200 rounded-2xl p-6 shadow-xs space-y-4 text-slate-800">
                                                    <button
                                                        type="button"
                                                        onClick={handleCopyWordGuide}
                                                        className="absolute top-4 right-4 px-3 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-[11px] font-bold cursor-pointer transition"
                                                    >
                                                        {guideCopied ? '✓ Tersalin' : 'Salin Struktur Teks'}
                                                    </button>

                                                    {/* Metadata Dokumen */}
                                                    <div className="space-y-1.5 pr-36 text-xs">
                                                        <div>
                                                            <span className="font-mono font-bold text-blue-700 bg-blue-50 px-1.5 py-0.5 rounded mr-2">JUDUL:</span>
                                                            <span className="font-bold text-slate-900">Pemrograman Web Dasar - Kelas X</span>
                                                        </div>
                                                        <div>
                                                            <span className="font-mono font-bold text-blue-700 bg-blue-50 px-1.5 py-0.5 rounded mr-2">DESKRIPSI:</span>
                                                            <span className="text-slate-600">Pengenalan struktur HTML5, blok kode semantik, gambar ilustrasi, dan tabel perbandingan elemen.</span>
                                                        </div>
                                                        <div>
                                                            <span className="font-mono font-bold text-blue-700 bg-blue-50 px-1.5 py-0.5 rounded mr-2">KELAS:</span>
                                                            <span className="font-semibold text-slate-700">X RPL 1, X RPL 2</span>
                                                        </div>
                                                    </div>

                                                    <div className="border-t border-slate-100 pt-3 space-y-2.5 text-xs">
                                                        <div>
                                                            <span className="font-mono font-bold text-blue-700 bg-blue-50 px-1.5 py-0.5 rounded mr-2">MODUL:</span>
                                                            <span className="font-extrabold text-slate-900">Modul 1 - Pengenalan HTML5</span>
                                                        </div>
                                                        <div className="flex flex-wrap items-center gap-3">
                                                            <div>
                                                                <span className="font-mono font-bold text-blue-700 bg-blue-50 px-1.5 py-0.5 rounded mr-2">MATERI:</span>
                                                                <span className="font-bold text-slate-800">Struktur Dasar Dokumen HTML</span>
                                                            </div>
                                                            <div>
                                                                <span className="font-mono font-bold text-blue-700 bg-blue-50 px-1.5 py-0.5 rounded mr-2">DURASI:</span>
                                                                <span className="text-slate-600">20 Menit</span>
                                                            </div>
                                                        </div>
                                                        <div>
                                                            <span className="font-mono font-bold text-blue-700 bg-blue-50 px-1.5 py-0.5 rounded mr-2">ISI:</span>
                                                            <span className="text-slate-700 leading-relaxed">
                                                                HTML5 menggunakan elemen semantik agar struktur halaman mudah dibaca oleh browser dan mesin pencari.
                                                            </span>
                                                        </div>

                                                        {/* Render Gambar Langsung di ISI Materi */}
                                                        <div className="pl-2">
                                                            <img
                                                                src="/images/contoh-materi-123.jpg"
                                                                alt="Contoh gambar materi"
                                                                className="max-w-xs rounded-xl border border-slate-200 shadow-2xs my-2"
                                                            />
                                                            <p className="text-[11px] text-slate-500 italic">
                                                                Contoh gambar yang disisipkan langsung di Word via Insert → Pictures
                                                            </p>
                                                        </div>

                                                        {/* Render Blok Kode Visual */}
                                                        <div className="space-y-1">
                                                            <span className="font-mono font-bold text-indigo-700 bg-indigo-50 px-1.5 py-0.5 rounded text-[11px]">[CODE: html] ... [/CODE]</span>
                                                            <pre className="bg-slate-900 text-emerald-400 p-3.5 rounded-xl font-mono text-[11px] overflow-x-auto leading-relaxed">
{`<header>
  <h1>Portal Belajar SMK</h1>
  <nav><a href="#materi">Materi</a></nav>
</header>
<main>Konten Utama</main>`}
                                                            </pre>
                                                        </div>

                                                        {/* Render Tabel Visual */}
                                                        <div className="space-y-1">
                                                            <span className="font-mono font-bold text-indigo-700 bg-indigo-50 px-1.5 py-0.5 rounded text-[11px]">[TABEL] / Tabel Asli Word</span>
                                                            <div className="overflow-x-auto">
                                                                <table className="w-full border-collapse border border-slate-200 text-[11px]">
                                                                    <thead>
                                                                        <tr className="bg-slate-50 text-slate-700 font-bold">
                                                                            <th className="border border-slate-200 px-3 py-1.5 text-left">Elemen</th>
                                                                            <th className="border border-slate-200 px-3 py-1.5 text-left">Fungsi Utama</th>
                                                                            <th className="border border-slate-200 px-3 py-1.5 text-left">Contoh Penggunaan</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody className="text-slate-600">
                                                                        <tr>
                                                                            <td className="border border-slate-200 px-3 py-1.5 font-mono">header</td>
                                                                            <td className="border border-slate-200 px-3 py-1.5">Kepala halaman/bagian</td>
                                                                            <td className="border border-slate-200 px-3 py-1.5">Logo dan judul situs</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td className="border border-slate-200 px-3 py-1.5 font-mono">main</td>
                                                                            <td className="border border-slate-200 px-3 py-1.5">Konten inti halaman</td>
                                                                            <td className="border border-slate-200 px-3 py-1.5">Artikel atau modul belajar</td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    {/* Contoh Kuis dengan Gambar Soal Langsung */}
                                                    <div className="border-t border-slate-100 pt-3 space-y-2.5 text-xs">
                                                        <div className="flex flex-wrap items-center gap-3">
                                                            <div>
                                                                <span className="font-mono font-bold text-purple-700 bg-purple-50 px-1.5 py-0.5 rounded mr-2">KUIS:</span>
                                                                <span className="font-extrabold text-slate-900">Kuis 1 - Pemahaman HTML5</span>
                                                            </div>
                                                            <div>
                                                                <span className="font-mono font-bold text-blue-700 bg-blue-50 px-1.5 py-0.5 rounded mr-2">DURASI:</span>
                                                                <span className="text-slate-600">15 Menit</span>
                                                            </div>
                                                        </div>

                                                        <div className="p-3.5 rounded-xl bg-slate-50/80 border border-slate-200/80 space-y-2">
                                                            <div>
                                                                <span className="font-mono font-bold text-purple-700 bg-purple-50 px-1.5 py-0.5 rounded mr-2">SOAL:</span>
                                                                <span className="font-semibold text-slate-800">Perhatikan gambar ilustrasi di bawah ini. Tag semantik yang membungkus konten inti halaman adalah...</span>
                                                            </div>
                                                            <img
                                                                src="/images/contoh-soal-123.jpg"
                                                                alt="Contoh gambar soal kuis"
                                                                className="max-w-[200px] rounded-xl border border-slate-200 shadow-2xs my-2"
                                                            />
                                                            <div className="grid grid-cols-2 gap-1.5 text-[11px] text-slate-700">
                                                                <div><strong>A.</strong> &lt;section&gt;</div>
                                                                <div><strong>B.</strong> &lt;main&gt;</div>
                                                                <div><strong>C.</strong> &lt;aside&gt;</div>
                                                                <div><strong>D.</strong> &lt;footer&gt;</div>
                                                            </div>
                                                            <div className="flex items-center gap-3 pt-1 text-[11px]">
                                                                <span><span className="font-mono font-bold text-emerald-700 bg-emerald-50 px-1.5 py-0.5 rounded mr-1">KUNCI:</span> <strong>B</strong></span>
                                                                <span><span className="font-mono font-bold text-blue-700 bg-blue-50 px-1.5 py-0.5 rounded mr-1">POIN:</span> <strong>10</strong></span>
                                                            </div>
                                                        </div>

                                                        <div className="p-3.5 rounded-xl bg-slate-50/80 border border-slate-200/80 space-y-1.5">
                                                            <div>
                                                                <span className="font-mono font-bold text-purple-700 bg-purple-50 px-1.5 py-0.5 rounded mr-2">SOAL:</span>
                                                                <span className="font-semibold text-slate-800">Jelaskan perbedaan fungsi tag &lt;header&gt; dan &lt;nav&gt; pada struktur HTML5!</span>
                                                            </div>
                                                            <div className="flex flex-wrap items-center gap-3 text-[11px]">
                                                                <span><span className="font-mono font-bold text-amber-700 bg-amber-50 px-1.5 py-0.5 rounded mr-1">TIPE:</span> <strong>ESAI</strong></span>
                                                                <span><span className="font-mono font-bold text-blue-700 bg-blue-50 px-1.5 py-0.5 rounded mr-1">POIN:</span> <strong>20</strong></span>
                                                            </div>
                                                            <div className="text-[11px] text-slate-600">
                                                                <span className="font-mono font-bold text-emerald-700 bg-emerald-50 px-1.5 py-0.5 rounded mr-1">KUNCI:</span> &lt;header&gt; untuk bagian kepala halaman/judul, sedangkan &lt;nav&gt; untuk daftar tautan navigasi.
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    ) : (
                                        <div className="space-y-4">
                                            {/* Tabel Pratinjau Kolom Baku */}
                                            <div className="rounded-2xl border border-slate-200 overflow-hidden">
                                                <div className="px-4 py-2.5 bg-slate-50 border-b border-slate-200 flex items-center justify-between gap-2">
                                                    <span className="font-extrabold text-slate-800">Pratinjau Struktur Kolom Baku &amp; 3 Baris Contoh</span>
                                                    <span className="text-[11px] font-semibold text-emerald-700">Header Wajib Baris 1</span>
                                                </div>
                                                <div className="overflow-x-auto">
                                                    <table className="w-full text-left border-collapse text-[11px]">
                                                        <thead>
                                                            <tr className="bg-slate-100/80 border-b border-slate-200 text-slate-700 font-extrabold">
                                                                <th className="py-2 px-3 whitespace-nowrap">MODUL</th>
                                                                <th className="py-2 px-3 whitespace-nowrap">TIPE</th>
                                                                <th className="py-2 px-3 whitespace-nowrap">JUDUL_ITEM</th>
                                                                <th className="py-2 px-3 whitespace-nowrap">DURASI</th>
                                                                <th className="py-2 px-3 whitespace-nowrap">ISI_ATAU_PERTANYAAN</th>
                                                                <th className="py-2 px-3 whitespace-nowrap">GAMBAR (Sisip Langsung)</th>
                                                                <th className="py-2 px-3 whitespace-nowrap">KODE_PROGRAM</th>
                                                                <th className="py-2 px-3 whitespace-nowrap">TABEL_DATA</th>
                                                                <th className="py-2 px-3 whitespace-nowrap">OPSI_A</th>
                                                                <th className="py-2 px-3 whitespace-nowrap">OPSI_B</th>
                                                                <th className="py-2 px-3 whitespace-nowrap">OPSI_C</th>
                                                                <th className="py-2 px-3 whitespace-nowrap">OPSI_D</th>
                                                                <th className="py-2 px-3 whitespace-nowrap">KUNCI_JAWABAN</th>
                                                                <th className="py-2 px-3 whitespace-nowrap">POIN</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody className="divide-y divide-slate-100 bg-white text-slate-700">
                                                            <tr>
                                                                <td className="py-2 px-3 whitespace-nowrap font-semibold">Modul 1</td>
                                                                <td className="py-2 px-3 whitespace-nowrap"><span className="px-1.5 py-0.5 rounded bg-blue-50 text-blue-700 font-bold">MATERI</span></td>
                                                                <td className="py-2 px-3 whitespace-nowrap">Struktur HTML5</td>
                                                                <td className="py-2 px-3 whitespace-nowrap">20 Menit</td>
                                                                <td className="py-2 px-3 min-w-[180px]">HTML5 memiliki tag semantik seperti header, nav, dan main.</td>
                                                                <td className="py-2 px-3">
                                                                    <img src="/images/contoh-materi-123.jpg" alt="Contoh materi" className="w-16 h-11 object-cover rounded-lg border border-slate-200" />
                                                                </td>
                                                                <td className="py-2 px-3 whitespace-nowrap font-mono">&lt;header&gt;...&lt;/header&gt;</td>
                                                                <td className="py-2 px-3 min-w-[180px] font-mono">Header1|Header2;Baris1A|Baris1B</td>
                                                                <td className="py-2 px-3 text-slate-400">-</td>
                                                                <td className="py-2 px-3 text-slate-400">-</td>
                                                                <td className="py-2 px-3 text-slate-400">-</td>
                                                                <td className="py-2 px-3 text-slate-400">-</td>
                                                                <td className="py-2 px-3 text-slate-400">-</td>
                                                                <td className="py-2 px-3 text-slate-400">-</td>
                                                            </tr>
                                                            <tr>
                                                                <td className="py-2 px-3 whitespace-nowrap font-semibold">Modul 1</td>
                                                                <td className="py-2 px-3 whitespace-nowrap"><span className="px-1.5 py-0.5 rounded bg-purple-50 text-purple-700 font-bold">KUIS_PG</span></td>
                                                                <td className="py-2 px-3 whitespace-nowrap">Kuis 1 HTML5</td>
                                                                <td className="py-2 px-3 whitespace-nowrap">15 Menit</td>
                                                                <td className="py-2 px-3 min-w-[180px]">Tag pembungkus konten utama adalah...</td>
                                                                <td className="py-2 px-3">
                                                                    <img src="/images/contoh-soal-123.jpg" alt="Contoh soal" className="w-16 h-11 object-cover rounded-lg border border-slate-200" />
                                                                </td>
                                                                <td className="py-2 px-3 text-slate-400">-</td>
                                                                <td className="py-2 px-3 text-slate-400">-</td>
                                                                <td className="py-2 px-3 whitespace-nowrap">&lt;section&gt;</td>
                                                                <td className="py-2 px-3 whitespace-nowrap">&lt;main&gt;</td>
                                                                <td className="py-2 px-3 whitespace-nowrap">&lt;aside&gt;</td>
                                                                <td className="py-2 px-3 whitespace-nowrap">&lt;footer&gt;</td>
                                                                <td className="py-2 px-3 font-extrabold text-emerald-700">B</td>
                                                                <td className="py-2 px-3 font-bold">10</td>
                                                            </tr>
                                                            <tr>
                                                                <td className="py-2 px-3 whitespace-nowrap font-semibold">Modul 1</td>
                                                                <td className="py-2 px-3 whitespace-nowrap"><span className="px-1.5 py-0.5 rounded bg-amber-50 text-amber-700 font-bold">KUIS_ESAI</span></td>
                                                                <td className="py-2 px-3 whitespace-nowrap">Kuis 1 HTML5</td>
                                                                <td className="py-2 px-3 whitespace-nowrap">15 Menit</td>
                                                                <td className="py-2 px-3 min-w-[180px]">Jelaskan fungsi tag &lt;header&gt; dan &lt;nav&gt;!</td>
                                                                <td className="py-2 px-3 text-slate-400">-</td>
                                                                <td className="py-2 px-3 text-slate-400">-</td>
                                                                <td className="py-2 px-3 text-slate-400">-</td>
                                                                <td className="py-2 px-3 text-slate-400">-</td>
                                                                <td className="py-2 px-3 text-slate-400">-</td>
                                                                <td className="py-2 px-3 text-slate-400">-</td>
                                                                <td className="py-2 px-3 text-slate-400">-</td>
                                                                <td className="py-2 px-3 min-w-[180px]">header untuk judul, nav untuk tautan navigasi.</td>
                                                                <td className="py-2 px-3 font-bold">20</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>

                                            <div className="p-3.5 rounded-2xl bg-amber-50/70 border border-amber-200/80 text-amber-900 space-y-1.5">
                                                <p className="font-bold">Catatan Gambar &amp; Format CSV / Excel (.xlsx):</p>
                                                <p className="leading-relaxed">
                                                    Untuk <strong>Excel (.xlsx)</strong>, Anda dapat menempelkan gambar langsung (<em>Insert → Pictures</em>) pada baris materi/soal yang diinginkan, atau gunakan tombol <strong>&quot;+ Tambah Media&quot;</strong> di editor setelah file terimpor. Untuk file <strong>.csv</strong>, gunakan pemisah koma (<code>,</code>) atau titik koma (<code>;</code>) dengan nilai kolom <code>TIPE</code> berupa <code>MATERI</code>, <code>KUIS_PG</code>, atau <code>KUIS_ESAI</code>.
                                                </p>
                                            </div>
                                        </div>
                                    )}
                                </div>

                                {/* Sticky Footer */}
                                <div className="shrink-0 px-7 py-4 border-t border-slate-100 bg-slate-50/70 flex flex-wrap items-center justify-between gap-3">
                                    <div className="flex flex-wrap items-center gap-2">
                                        <a
                                            href="/guru/pembelajaran/template-excel"
                                            className="px-3.5 py-2 rounded-xl border border-emerald-200 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 text-xs font-bold cursor-pointer transition inline-block"
                                        >
                                            Unduh Template Excel (.xlsx)
                                        </a>
                                        <a
                                            href="/guru/pembelajaran/template-word"
                                            className="px-3.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-100 text-slate-700 text-xs font-bold cursor-pointer transition inline-block"
                                        >
                                            Unduh Contoh Format Word (.docx)
                                        </a>
                                    </div>
                                    <div className="flex flex-wrap items-center gap-2.5 ml-auto">
                                        <button
                                            type="button"
                                            onClick={() => setShowStructureGuideModal(false)}
                                            className="px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-100 text-slate-600 text-xs font-bold cursor-pointer transition"
                                        >
                                            Mengerti, Tutup Panduan
                                        </button>
                                        <button
                                            type="button"
                                            onClick={() => {
                                                setShowStructureGuideModal(false);
                                                setShowImportModal(true);
                                            }}
                                            className="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-xs cursor-pointer transition"
                                        >
                                            Lanjut Impor File →
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    
    );
}
window.StructureGuideModal = StructureGuideModal;

