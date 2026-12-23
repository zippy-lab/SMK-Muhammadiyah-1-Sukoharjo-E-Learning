import fs from 'fs';

// 1. Update teacher-portal-app.blade.php
let portalApp = fs.readFileSync('smk-mutuharjo-learning/resources/views/pages/teacher-portal-app.blade.php', 'utf8');

// Add Icons.User if not present
if (!portalApp.includes('User: ({ className = "w-4 h-4" }) =>')) {
    const iconsTarget = 'const Icons = {';
    const userIcon = `const Icons = {
            User: ({ className = "w-4 h-4" }) => (
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
                    <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                </svg>
            ),`;
    portalApp = portalApp.replace(iconsTarget, userIcon);
}

// Add "Profil Saya" to sidebar
const sidebarTarget = `<button type="button" className="w-full flex items-center gap-3 px-3.5 py-3 rounded-2xl text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition-colors text-sm font-semibold cursor-pointer">
                                        <Icons.Settings className="w-4 h-4 text-slate-400" />
                                        <span>Pengaturan</span>
                                    </button>`;

const sidebarReplacement = `<a href="/guru/profil" className="w-full flex items-center gap-3 px-3.5 py-3 rounded-2xl text-slate-600 hover:text-blue-600 hover:bg-blue-50 transition-colors text-sm font-semibold cursor-pointer">
                                        <Icons.User className="w-4 h-4 text-slate-400" />
                                        <span>Profil Saya</span>
                                    </a>
                                    <button type="button" className="w-full flex items-center gap-3 px-3.5 py-3 rounded-2xl text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition-colors text-sm font-semibold cursor-pointer">
                                        <Icons.Settings className="w-4 h-4 text-slate-400" />
                                        <span>Pengaturan</span>
                                    </button>`;

if (portalApp.includes(sidebarTarget)) {
    portalApp = portalApp.replace(sidebarTarget, sidebarReplacement);
}

// Update bottom card to be clickable to /guru/profil
const bottomCardTarget = `<div className="bg-slate-900 text-white rounded-2xl p-3.5 shadow-sm border border-slate-800 flex items-center gap-3">`;
const bottomCardReplacement = `<a href="/guru/profil" className="bg-slate-900 hover:bg-slate-800 text-white rounded-2xl p-3.5 shadow-sm border border-slate-800 flex items-center gap-3 transition-colors cursor-pointer group">`;
if (portalApp.includes(bottomCardTarget)) {
    portalApp = portalApp.replace(bottomCardTarget, bottomCardReplacement);
    portalApp = portalApp.replace(/<\/div>\s*<\/div>\s*<\/aside>/, '</a>\n                        </div>\n                    </aside>');
}

// Update header profile to link to /guru/profil
const headerProfileTarget = `<div className="flex items-center gap-2 pl-2 border-l border-slate-200">
                                            <div className="w-9 h-9 rounded-full bg-blue-600 text-white font-bold text-xs flex items-center justify-center shadow-xs">
                                                HG
                                            </div>
                                            <div className="hidden lg:block text-left">
                                                <p className="text-xs font-bold text-slate-800 leading-tight">Hendra Gunawan</p>
                                                <p className="text-[10px] text-slate-400">Guru Pengampu</p>
                                            </div>
                                        </div>`;

const headerProfileReplacement = `<a href="/guru/profil" className="flex items-center gap-2 pl-2 border-l border-slate-200 hover:opacity-80 transition-opacity cursor-pointer" title="Buka Profil Guru">
                                            <div className="w-9 h-9 rounded-full bg-blue-600 text-white font-bold text-xs flex items-center justify-center shadow-xs">
                                                HG
                                            </div>
                                            <div className="hidden lg:block text-left">
                                                <p className="text-xs font-bold text-slate-800 leading-tight">Hendra Gunawan</p>
                                                <p className="text-[10px] text-slate-400">Guru Pengampu • Profil</p>
                                            </div>
                                        </a>`;

if (portalApp.includes(headerProfileTarget)) {
    portalApp = portalApp.replace(headerProfileTarget, headerProfileReplacement);
}

fs.writeFileSync('smk-mutuharjo-learning/resources/views/pages/teacher-portal-app.blade.php', portalApp, 'utf8');
console.log('teacher-portal-app updated successfully');

// 2. Update teacher-schedule-app.blade.php
let scheduleApp = fs.readFileSync('smk-mutuharjo-learning/resources/views/pages/teacher-schedule-app.blade.php', 'utf8');

if (!scheduleApp.includes('User: ({ className = "w-4 h-4" }) =>')) {
    const iconsTarget = 'const Icons = {';
    const userIcon = `const Icons = {
            User: ({ className = "w-4 h-4" }) => (
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
                    <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                </svg>
            ),`;
    scheduleApp = scheduleApp.replace(iconsTarget, userIcon);
}

const scheduleSidebarTarget = `<button type="button" className="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition-colors text-xs font-semibold cursor-pointer">
                                    <Icons.Settings className="w-4 h-4 text-slate-400" />
                                    <span>Pengaturan Kelas</span>
                                </button>`;

const scheduleSidebarReplacement = `<a href="/guru/profil" className="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-slate-600 hover:text-blue-600 hover:bg-blue-50 transition-colors text-xs font-semibold cursor-pointer">
                                    <Icons.User className="w-4 h-4 text-slate-400" />
                                    <span>Profil Saya</span>
                                </a>
                                <button type="button" className="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition-colors text-xs font-semibold cursor-pointer">
                                    <Icons.Settings className="w-4 h-4 text-slate-400" />
                                    <span>Pengaturan Kelas</span>
                                </button>`;

if (scheduleApp.includes(scheduleSidebarTarget)) {
    scheduleApp = scheduleApp.replace(scheduleSidebarTarget, scheduleSidebarReplacement);
}

const schedBottomCardTarget = `<div className="bg-slate-900 text-white rounded-2xl p-3.5 shadow-sm border border-slate-800 flex items-center gap-3">`;
const schedBottomCardReplacement = `<a href="/guru/profil" className="bg-slate-900 hover:bg-slate-800 text-white rounded-2xl p-3.5 shadow-sm border border-slate-800 flex items-center gap-3 transition-colors cursor-pointer group">`;

if (scheduleApp.includes(schedBottomCardTarget)) {
    scheduleApp = scheduleApp.replace(schedBottomCardTarget, schedBottomCardReplacement);
    scheduleApp = scheduleApp.replace(/<\/div>\s*<\/div>\s*<\/aside>/, '</a>\n                        </div>\n                    </aside>');
}

fs.writeFileSync('smk-mutuharjo-learning/resources/views/pages/teacher-schedule-app.blade.php', scheduleApp, 'utf8');
console.log('teacher-schedule-app updated successfully');
