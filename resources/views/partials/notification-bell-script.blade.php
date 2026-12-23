{{-- Floating Notification Card & Bell Sync (Global across portals) --}}
<style>
  @keyframes smkNotifSlideIn {
    from { opacity: 0; transform: translateY(-10px) scale(0.98); }
    to   { opacity: 1; transform: translateY(0) scale(1); }
  }
  @keyframes smkNotifSlideOut {
    from { opacity: 1; transform: translateY(0) scale(1); }
    to   { opacity: 0; transform: translateY(-12px) scale(0.97); }
  }
  .smk-notif-enter { animation: smkNotifSlideIn 0.25s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
  .smk-notif-exit  { animation: smkNotifSlideOut 0.28s ease-in forwards; }
  .smk-notif-card {
    position: relative;
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 14px 36px 14px 14px;
    border-radius: 16px;
    background-color: #ffffff;
    border: 1px solid #f1f5f9;
    box-shadow: 0 10px 28px -6px rgba(15, 23, 42, 0.12), 0 4px 10px -4px rgba(15, 23, 42, 0.06);
    cursor: pointer;
    overflow: hidden;
    text-align: left;
    transition: transform 0.15s ease, box-shadow 0.15s ease;
  }
  .smk-notif-card:hover {
    transform: translateY(-1px);
    box-shadow: 0 14px 32px -6px rgba(15, 23, 42, 0.15), 0 6px 12px -4px rgba(15, 23, 42, 0.08);
  }
  .smk-notif-akademik         { background-image: radial-gradient(circle at 0% 50%, rgba(14, 165, 233, 0.18) 0%, rgba(224, 242, 254, 0.45) 38%, #ffffff 74%); }
  .smk-notif-kegiatan_sekolah { background-image: radial-gradient(circle at 0% 50%, rgba(34, 197, 94, 0.18) 0%, rgba(220, 252, 231, 0.45) 38%, #ffffff 74%); }
  .smk-notif-administrasi     { background-image: radial-gradient(circle at 0% 50%, rgba(245, 158, 11, 0.20) 0%, rgba(254, 243, 199, 0.48) 38%, #ffffff 74%); }
  .smk-notif-penting          { background-image: radial-gradient(circle at 0% 50%, rgba(239, 68, 68, 0.18) 0%, rgba(254, 226, 226, 0.48) 38%, #ffffff 74%); }
</style>
<div id="smkNotifToastStack" class="fixed top-24 right-4 sm:right-8 z-[120] flex flex-col gap-2.5 w-[calc(100vw-2rem)] max-w-[380px] pointer-events-none"></div>
<script>
(function () {
  if (window.__SMK_NOTIF_INIT__) return;
  window.__SMK_NOTIF_INIT__ = true;

  const CAT_META = {
    akademik: {
      label: 'Akademik',
      cls: 'smk-notif-akademik',
      color: '#0EA5E9',
      badge: 'bg-sky-50 text-sky-700 border-sky-200',
      icon: '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0EA5E9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><line x1="12" y1="11" x2="12" y2="16"/><circle cx="12" cy="8" r="0.6" fill="#0EA5E9"/></svg>',
    },
    kegiatan_sekolah: {
      label: 'Kegiatan Sekolah',
      cls: 'smk-notif-kegiatan_sekolah',
      color: '#22C55E',
      badge: 'bg-emerald-50 text-emerald-700 border-emerald-200',
      icon: '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M8.5 12.5l2.3 2.3 4.7-5"/></svg>',
    },
    administrasi: {
      label: 'Administrasi',
      cls: 'smk-notif-administrasi',
      color: '#F59E0B',
      badge: 'bg-amber-50 text-amber-700 border-amber-200',
      icon: '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#F59E0B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.3 3.9L1.8 18a2 2 0 001.7 3h17a2 2 0 001.7-3L13.7 3.9a2 2 0 00-3.4 0z"/><line x1="12" y1="9" x2="12" y2="13"/><circle cx="12" cy="16.5" r="0.6" fill="#F59E0B"/></svg>',
    },
    penting: {
      label: 'Penting',
      cls: 'smk-notif-penting',
      color: '#EF4444',
      badge: 'bg-rose-50 text-rose-700 border-rose-200',
      icon: '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#EF4444" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12" y2="12.5"/><circle cx="12" cy="16" r="0.6" fill="#EF4444"/></svg>',
    },
  };

  const SEEN_KEY = 'smk_notif_toast_seen_ids';
  function getSeenIds() {
    try { return new Set(JSON.parse(sessionStorage.getItem(SEEN_KEY) || '[]')); } catch (e) { return new Set(); }
  }
  function saveSeenIds(set) {
    try { sessionStorage.setItem(SEEN_KEY, JSON.stringify(Array.from(set).slice(-80))); } catch (e) {}
  }
  function escHtml(s) {
    return String(s || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
  }
  function getCsrf() {
    const m = document.querySelector('meta[name="csrf-token"]');
    return m ? m.getAttribute('content') : '';
  }

  let state = { unread_count: 0, items: [] };
  const listeners = new Set();

  function emit() {
    listeners.forEach(fn => { try { fn(state); } catch (e) {} });
  }

  function showFloatingToast(item) {
    const stack = document.getElementById('smkNotifToastStack');
    if (!stack) return;
    const meta = CAT_META[item.category] || CAT_META.akademik;

    const el = document.createElement('div');
    el.className = `smk-notif-card ${meta.cls} smk-notif-enter pointer-events-auto`;
    el.innerHTML = `
      <div style="width:40px;height:40px;border-radius:12px;background:#fff;box-shadow:0 2px 8px rgba(15,23,42,0.06);border:1px solid rgba(226,232,240,0.8);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
        ${meta.icon}
      </div>
      <div style="min-width:0;flex:1;">
        <div style="display:flex;align-items:center;gap:6px;margin-bottom:2px;">
          <span style="font-size:10px;font-weight:700;color:${meta.color};text-transform:uppercase;letter-spacing:0.04em;">${escHtml(meta.label)}</span>
        </div>
        <div style="font-size:13px;font-weight:700;color:#0f172a;line-height:1.3;">${escHtml(item.title)}</div>
        <div style="font-size:12px;color:#64748b;margin-top:2px;line-height:1.4;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">${escHtml(item.message)}</div>
      </div>
      <button type="button" data-close-toast aria-label="Tutup" style="position:absolute;top:10px;right:10px;width:24px;height:24px;border-radius:8px;border:none;background:transparent;color:#94a3b8;font-size:18px;line-height:1;cursor:pointer;display:flex;align-items:center;justify-content:center;">&times;</button>
    `;

    let dismissed = false;
    const dismiss = () => {
      if (dismissed) return;
      dismissed = true;
      el.classList.remove('smk-notif-enter');
      el.classList.add('smk-notif-exit');
      setTimeout(() => el.remove(), 300);
    };

    const closeBtn = el.querySelector('[data-close-toast]');
    closeBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      // Menutup toast tidak menandai dibaca (read_at tetap null)
      dismiss();
    });

    el.addEventListener('click', () => {
      dismiss();
      window.SmkNotifications.markRead(item.id, true);
    });

    stack.prepend(el);
    // Auto-dismiss setelah 5 detik (read_at tetap null)
    setTimeout(dismiss, 5000);
  }

  async function fetchNotifications() {
    try {
      const res = await fetch('/api/notifications', { headers: { Accept: 'application/json' }, credentials: 'same-origin' });
      if (!res.ok) return;
      const data = await res.json();
      if (!data.success) return;

      const items = Array.isArray(data.items) ? data.items : [];
      state = {
        unread_count: Number(data.unread_count || 0),
        items,
      };
      emit();

      // Munculkan floating toast untuk notifikasi unread yang belum pernah ditampilkan di sesi ini
      const seen = getSeenIds();
      const newlyArrived = items.filter(it => !it.is_read && !seen.has(it.id)).slice(0, 2);
      if (newlyArrived.length > 0) {
        newlyArrived.forEach((it, idx) => {
          seen.add(it.id);
          setTimeout(() => showFloatingToast(it), idx * 350);
        });
        saveSeenIds(seen);
      }
    } catch (e) {}
  }

  async function markRead(id, navigate) {
    try {
      const res = await fetch(`/api/notifications/${id}/read`, {
        method: 'POST',
        headers: { Accept: 'application/json', 'X-CSRF-TOKEN': getCsrf() },
        credentials: 'same-origin',
      });
      if (!res.ok) return;
      const data = await res.json();
      state = {
        unread_count: Number(data.unread_count ?? state.unread_count),
        items: state.items.map(it => it.id === id ? Object.assign({}, it, { is_read: true }) : it),
      };
      emit();
      if (navigate && data.action_url) {
        window.location.href = data.action_url;
      }
    } catch (e) {}
  }

  async function markAllRead() {
    try {
      const res = await fetch('/api/notifications/read-all', {
        method: 'POST',
        headers: { Accept: 'application/json', 'X-CSRF-TOKEN': getCsrf() },
        credentials: 'same-origin',
      });
      if (!res.ok) return;
      state = {
        unread_count: 0,
        items: state.items.map(it => Object.assign({}, it, { is_read: true })),
      };
      emit();
    } catch (e) {}
  }

  window.SmkNotifications = {
    getState: () => state,
    getMeta: (cat) => CAT_META[cat] || CAT_META.akademik,
    refresh: fetchNotifications,
    markRead,
    markAllRead,
    showToast: showFloatingToast,
    subscribe: (fn) => {
      listeners.add(fn);
      try { fn(state); } catch (e) {}
      return () => listeners.delete(fn);
    },
  };

  fetchNotifications();
  setInterval(fetchNotifications, 15000);
})();
</script>
