// js/pwa.js - PWA Install Handler

// ── Registrasi Service Worker ──
if ('serviceWorker' in navigator) {
  window.addEventListener('load', () => {
    // Deteksi base path otomatis
    const scripts = document.querySelectorAll('script[src*="pwa.js"]');
    let base = './';
    if (scripts.length > 0) {
      const src = scripts[scripts.length-1].getAttribute('src');
      base = src.replace('js/pwa.js', '').replace(/\?.*/, '');
    }
    navigator.serviceWorker.register(base + 'service-worker.js', { scope: base })
      .then(r => { console.log('[SW] OK scope:', r.scope); r.update(); })
      .catch(e => console.warn('[SW] Fail:', e));
  });
}

// ── Install Prompt ──
let deferredPrompt = null;

window.addEventListener('beforeinstallprompt', (e) => {
  e.preventDefault();
  deferredPrompt = e;
  const btn = document.getElementById('installBtn');
  if (btn) {
    btn.style.display = 'flex';
    btn.style.alignItems = 'center';
  }
  console.log('[PWA] Install prompt siap ✅');
});

document.addEventListener('DOMContentLoaded', () => {
  const btn = document.getElementById('installBtn');
  if (!btn) return;

  btn.addEventListener('click', async (e) => {
    if (deferredPrompt) {
      e.preventDefault();
      deferredPrompt.prompt();
      const { outcome } = await deferredPrompt.userChoice;
      console.log('[PWA] User choice:', outcome);
      if (outcome === 'accepted') {
        btn.style.display = 'none';
        showToast('✅ CryptoWatch berhasil diinstall sebagai aplikasi!');
      }
      deferredPrompt = null;
    }
    // Jika tidak ada prompt, biarkan link ke install.php
  });
});

window.addEventListener('appinstalled', () => {
  console.log('[PWA] App installed!');
  const btn = document.getElementById('installBtn');
  if (btn) btn.style.display = 'none';
  deferredPrompt = null;
  showToast('✅ CryptoWatch berhasil diinstall!');
});

// Sembunyikan tombol jika sudah standalone
if (window.matchMedia('(display-mode: standalone)').matches ||
    window.navigator.standalone === true) {
  document.addEventListener('DOMContentLoaded', () => {
    const btn = document.getElementById('installBtn');
    if (btn) btn.style.display = 'none';
  });
}

// ── Toast Notification ──
function showToast(msg) {
  const old = document.getElementById('pwaToast');
  if (old) old.remove();
  const t = document.createElement('div');
  t.id = 'pwaToast';
  t.textContent = msg;
  t.style.cssText = `
    position:fixed; bottom:28px; left:50%; transform:translateX(-50%);
    background:#131e35; border:1px solid rgba(79,159,255,0.4);
    color:#e8f0ff; padding:14px 28px; border-radius:14px;
    font-family:'Syne',sans-serif; font-weight:700; font-size:0.9rem;
    z-index:9999; box-shadow:0 8px 32px rgba(0,0,0,0.6);
    white-space:nowrap; animation:toastIn 0.3s ease;
  `;
  document.body.appendChild(t);
  setTimeout(() => t.remove(), 4000);
}

// CSS
const s = document.createElement('style');
s.textContent = `@keyframes toastIn {
  from { opacity:0; transform:translate(-50%, 12px); }
  to   { opacity:1; transform:translate(-50%, 0); }
}`;
document.head.appendChild(s);
