<?php $ver = '20260622'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#070c1a">
  <meta name="mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
  <meta name="apple-mobile-web-app-title" content="CryptoWatch">
  <title>Install CryptoWatch</title>
  <link rel="manifest" href="manifest.json">
  <link rel="apple-touch-icon" href="icons/icon-192.png">
  <link rel="icon" href="icons/icon-192.png">
  <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=Syne:wght@400;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg:#070c1a; --surface:#131e35; --surface2:#1a2744;
      --border:rgba(99,165,255,0.15); --accent:#4f9fff;
      --green:#00e5a0; --red:#ff4d6d; --text:#e8f0ff; --muted:#6b82a8; --dim:#3a4f72;
    }
    *{box-sizing:border-box;margin:0;padding:0;}
    body{font-family:'Syne',sans-serif;background:var(--bg);color:var(--text);
         min-height:100vh;display:flex;flex-direction:column;align-items:center;
         justify-content:center;padding:20px;}
    .card{background:var(--surface);border:1px solid var(--border);border-radius:24px;
          padding:36px 28px;max-width:400px;width:100%;text-align:center;}
    .app-icon{width:96px;height:96px;border-radius:22px;margin:0 auto 20px;
              background:var(--surface2);border:2px solid rgba(79,159,255,0.3);
              display:flex;align-items:center;justify-content:center;font-size:3rem;}
    .app-name{font-size:1.6rem;font-weight:800;margin-bottom:6px;}
    .app-sub{color:var(--muted);font-size:0.85rem;margin-bottom:28px;line-height:1.5;}
    /* Tombol install utama - besar dan jelas */
    .btn-install{width:100%;padding:18px;background:var(--accent);border:none;
                 border-radius:14px;color:#fff;font-family:'Syne',sans-serif;
                 font-weight:800;font-size:1.1rem;cursor:pointer;margin-bottom:12px;
                 transition:all 0.2s;-webkit-tap-highlight-color:transparent;
                 display:flex;align-items:center;justify-content:center;gap:10px;}
    .btn-install:active{transform:scale(0.97);}
    .btn-install:disabled{background:#2a3d5e;color:var(--muted);cursor:not-allowed;}
    .btn-back{width:100%;padding:14px;background:transparent;border:1px solid var(--border);
              border-radius:14px;color:var(--muted);font-family:'Syne',sans-serif;
              font-weight:700;font-size:0.9rem;cursor:pointer;text-decoration:none;
              display:block;text-align:center;transition:all 0.2s;}
    .btn-back:hover{border-color:var(--accent);color:var(--accent);}
    /* Status badge */
    .status-badge{display:inline-flex;align-items:center;gap:6px;padding:6px 14px;
                  border-radius:100px;font-family:'Space Mono',monospace;font-size:0.72rem;
                  margin-bottom:24px;}
    .badge-ready{background:rgba(0,229,160,0.1);border:1px solid rgba(0,229,160,0.3);color:var(--green);}
    .badge-wait{background:rgba(245,158,11,0.1);border:1px solid rgba(245,158,11,0.3);color:#f59e0b;}
    .badge-done{background:rgba(79,159,255,0.1);border:1px solid rgba(79,159,255,0.3);color:var(--accent);}
    .dot{width:7px;height:7px;border-radius:50%;background:currentColor;animation:pulse 1.5s infinite;}
    @keyframes pulse{0%,100%{opacity:1}50%{opacity:0.3}}

    /* Manual guide */
    .manual{background:var(--surface2);border-radius:14px;padding:16px;margin-top:12px;text-align:left;display:none;}
    .manual-title{font-weight:800;font-size:0.85rem;margin-bottom:10px;color:var(--accent);}
    .manual-step{font-size:0.8rem;color:var(--muted);line-height:1.8;font-family:'Space Mono',monospace;}
    .manual-step strong{color:var(--text);}
    #statusMsg{font-family:'Space Mono',monospace;font-size:0.72rem;color:var(--dim);margin-top:12px;min-height:18px;}
  </style>
</head>
<body>
<div class="card">
  <!-- App Icon -->
  <div class="app-icon">◈</div>
  <h1 class="app-name">CryptoWatch</h1>
  <p class="app-sub">Pantau harga kripto & kelola portofolio kapan saja, termasuk saat offline.</p>

  <!-- Status Badge -->
  <div class="status-badge badge-wait" id="statusBadge">
    <span class="dot"></span>
    <span id="statusText">Mendeteksi...</span>
  </div>

  <!-- Tombol Install Utama -->
  <button class="btn-install" id="installBtn" disabled>
    <span id="btnIcon">⏳</span>
    <span id="btnText">Mempersiapkan...</span>
  </button>

  <a href="index.php" class="btn-back">← Kembali ke Homepage</a>

  <p id="statusMsg"></p>

  <!-- Panduan Manual (muncul jika prompt gagal) -->
  <div class="manual" id="manualGuide">
    <div class="manual-title">📱 Cara Install Manual</div>
    <div class="manual-step" id="manualSteps"></div>
  </div>
</div>

<script>
const installBtn  = document.getElementById('installBtn');
const btnIcon     = document.getElementById('btnIcon');
const btnText     = document.getElementById('btnText');
const statusBadge = document.getElementById('statusBadge');
const statusText  = document.getElementById('statusText');
const statusMsg   = document.getElementById('statusMsg');
const manualGuide = document.getElementById('manualGuide');
const manualSteps = document.getElementById('manualSteps');

let deferredPrompt = null;

// Deteksi OS/Browser untuk panduan manual
const ua = navigator.userAgent;
const isIOS     = /iphone|ipad|ipod/i.test(ua);
const isSamsung = /SamsungBrowser/i.test(ua);
const isChrome  = /Chrome/i.test(ua) && !/Edge/i.test(ua);
const isEdge    = /Edge|Edg/i.test(ua);

function setReady() {
  statusBadge.className = 'status-badge badge-ready';
  statusText.textContent = 'Siap Diinstall';
  installBtn.disabled = false;
  btnIcon.textContent = '⬇';
  btnText.textContent = 'Install Aplikasi Sekarang';
  statusMsg.textContent = '';
}

function setDone() {
  statusBadge.className = 'status-badge badge-done';
  statusText.textContent = 'Sudah Terinstall';
  installBtn.disabled = true;
  btnIcon.textContent = '✅';
  btnText.textContent = 'Aplikasi Sudah Terinstall';
}

function setManual() {
  statusBadge.className = 'status-badge badge-wait';
  statusText.textContent = 'Gunakan Cara Manual';
  installBtn.disabled = false;
  btnIcon.textContent = '📲';
  btnText.textContent = 'Lihat Cara Install Manual';
  statusMsg.textContent = '';
  installBtn.onclick = showManual;
}

function showManual() {
  manualGuide.style.display = 'block';
  installBtn.style.display  = 'none';

  let steps = '';
  if (isIOS) {
    steps = `1. Tap ikon <strong>□↑ Share</strong> di bawah Safari\n2. Scroll, pilih <strong>"Add to Home Screen"</strong>\n3. Tap <strong>Add</strong> di pojok kanan atas`;
  } else if (isSamsung) {
    steps = `1. Tap menu <strong>☰</strong> di Samsung Internet\n2. Pilih <strong>"Add page to"</strong>\n3. Pilih <strong>"Home screen"</strong>`;
  } else {
    steps = `Chrome Android:\n1. Tap menu <strong>⋮</strong> pojok kanan atas\n2. Pilih <strong>"Add to Home screen"</strong>\n3. Tap <strong>Add / Install</strong>\n\nChrome PC/Laptop:\n1. Klik ikon <strong>⊕</strong> di address bar kanan\n2. Atau menu <strong>⋮ → Install CryptoWatch</strong>`;
  }
  manualSteps.innerHTML = steps.replace(/\n/g, '<br>');
}

// Cek apakah sudah standalone
if (window.matchMedia('(display-mode: standalone)').matches || navigator.standalone) {
  setDone();
} else {
  // Tunggu beforeinstallprompt
  window.addEventListener('beforeinstallprompt', (e) => {
    e.preventDefault();
    deferredPrompt = e;
    setReady();
    console.log('[PWA] Install prompt siap ✅');
  });

  // Timeout: jika 4 detik tidak ada prompt, tampilkan manual
  setTimeout(() => {
    if (!deferredPrompt && !window.matchMedia('(display-mode: standalone)').matches) {
      setManual();
    }
  }, 4000);
}

// Tombol install utama
installBtn.onclick = async () => {
  if (!deferredPrompt) { showManual(); return; }

  try {
    deferredPrompt.prompt();
    const { outcome } = await deferredPrompt.userChoice;
    console.log('[PWA] outcome:', outcome);

    if (outcome === 'accepted') {
      setDone();
      setTimeout(() => { window.location.href = 'index.php'; }, 1500);
    } else {
      statusMsg.textContent = 'Install dibatalkan. Tap tombol lagi untuk coba.';
    }
    deferredPrompt = null;
  } catch (err) {
    console.warn('[PWA] Error:', err);
    showManual();
  }
};

window.addEventListener('appinstalled', () => {
  setDone();
  setTimeout(() => { window.location.href = 'index.php'; }, 1500);
});

// Register SW
if ('serviceWorker' in navigator) {
  navigator.serviceWorker.register('./service-worker.js', { scope: './' })
    .then(r => { console.log('[SW] OK'); r.update(); })
    .catch(e => console.warn('[SW]', e));
}
</script>
</body>
</html>
