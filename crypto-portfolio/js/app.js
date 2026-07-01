// js/app.js - Auto refresh 30 detik dengan countdown timer

const IDR = new Intl.NumberFormat('id-ID', { style:'currency', currency:'IDR', maximumFractionDigits:0 });
const SHORT = (n) => n>=1e12 ? 'Rp '+(n/1e12).toFixed(2)+' T' : n>=1e9 ? 'Rp '+(n/1e9).toFixed(2)+' M' : n>=1e6 ? 'Rp '+(n/1e6).toFixed(2)+' Jt' : IDR.format(n);
const CACHE_KEY = 'cryptoMarketCache';
const REFRESH_INTERVAL = 10; // detik

const API_ENDPOINTS = [
  'https://api.coingecko.com/api/v3/coins/markets?vs_currency=idr&order=market_cap_desc&per_page=10&page=1&sparkline=false&price_change_percentage=24h',
  'https://api.coingecko.com/api/v3/coins/markets?vs_currency=idr&order=market_cap_desc&per_page=10&page=1&sparkline=false',
];

// ── COUNTDOWN TIMER ──
let countdownVal   = REFRESH_INTERVAL;
let countdownTimer = null;
let lastUpdateText = '';

function startCountdown() {
  clearInterval(countdownTimer);
  countdownVal = REFRESH_INTERVAL;
  updateCountdownDisplay();

  countdownTimer = setInterval(() => {
    countdownVal--;
    updateCountdownDisplay();
    if (countdownVal <= 0) {
      clearInterval(countdownTimer);
      if (navigator.onLine) fetchCryptoData();
    }
  }, 1000);
}

function updateCountdownDisplay() {
  const el = document.getElementById('lastUpdate');
  if (!el) return;
  if (countdownVal > 0) {
    el.textContent = lastUpdateText + (lastUpdateText ? ' | ' : '') + '↻ ' + countdownVal + 's';
  }
}

function stopCountdown() {
  clearInterval(countdownTimer);
  countdownTimer = null;
}

// ── FETCH DATA ──
async function fetchCryptoData() {
  stopCountdown();

  const loadEl = document.getElementById('loadingState');
  const errEl  = document.getElementById('errorState');
  const offEl  = document.getElementById('offlineState');
  const tabEl  = document.getElementById('cryptoTableWrapper');
  const staEl  = document.getElementById('statsBar');

  // Hanya tampil loading jika belum ada data
  if (tabEl.style.display === 'none') {
    loadEl.style.display = 'flex';
  }
  errEl.style.display = 'none';
  offEl.style.display = 'none';

  // Tampil cache dulu
  const cached = localStorage.getItem(CACHE_KEY);
  if (cached) {
    try {
      const p = JSON.parse(cached);
      if (p.data && p.data.length > 0) {
        renderData(p.data, false); // false = jangan start countdown dulu
        loadEl.style.display = 'none';
      }
    } catch {}
  }

  // Offline check
  if (!navigator.onLine) {
    loadEl.style.display = 'none';
    offEl.style.display  = 'block';
    startCountdown();
    return;
  }

  // Fetch dari API
  let data    = null;
  let lastErr = '';

  for (const url of API_ENDPOINTS) {
    try {
      const ctrl = new AbortController();
      const tout = setTimeout(() => ctrl.abort(), 8000);
      const res  = await fetch(url, {
        signal: ctrl.signal,
        headers: { 'Accept': 'application/json' }
      });
      clearTimeout(tout);

      if (res.status === 429) { lastErr = 'Rate limit'; continue; }
      if (!res.ok) { lastErr = 'HTTP ' + res.status; continue; }

      const json = await res.json();
      if (Array.isArray(json) && json.length > 0) { data = json; break; }
    } catch (e) {
      lastErr = e.name === 'AbortError' ? 'Timeout' : e.message;
    }
  }

  loadEl.style.display = 'none';

  if (data) {
    localStorage.setItem(CACHE_KEY, JSON.stringify({ ts: Date.now(), data }));
    const ban = document.getElementById('apiBanner');
    if (ban) ban.remove();
    renderData(data, true); // true = start countdown
  } else {
    if (cached) {
      showApiBanner(lastErr);
    } else {
      errEl.style.display = 'block';
      const det = document.getElementById('errorDetail');
      if (det) det.textContent = lastErr ? 'Detail: ' + lastErr : 'Periksa koneksi internet.';
    }
    startCountdown(); // tetap countdown meski gagal
  }
}

function showApiBanner(detail) {
  let ban = document.getElementById('apiBanner');
  if (!ban) {
    ban = document.createElement('div');
    ban.id = 'apiBanner';
    ban.style.cssText = 'background:rgba(245,158,11,0.1);border:1px solid rgba(245,158,11,0.3);color:#f59e0b;padding:12px 20px;border-radius:10px;margin-bottom:16px;font-size:0.82rem;font-family:var(--font-mono);';
    document.getElementById('cryptoTableWrapper').insertAdjacentElement('beforebegin', ban);
  }
  ban.innerHTML = `⚠ Data cache (API lambat${detail ? ': '+detail : ''}). <button onclick="fetchCryptoData()" style="margin-left:12px;background:none;border:1px solid #f59e0b;color:#f59e0b;padding:3px 10px;border-radius:6px;cursor:pointer;font-size:0.8rem;font-family:inherit">↻ Coba Lagi</button>`;
}

// ── RENDER DATA ──
function renderData(data, doCountdown = true) {
  document.getElementById('loadingState').style.display = 'none';
  document.getElementById('cryptoTableWrapper').style.display = 'block';

  const esc = s => String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');

  document.getElementById('cryptoTableBody').innerHTML = data.map((c, i) => {
    const pct = c.price_change_percentage_24h || 0;
    const cls = pct >= 0 ? 'positive' : 'negative';
    const str = (pct >= 0 ? '+' : '') + pct.toFixed(2) + '%';
    return `<tr>
      <td class="rank-num">${i+1}</td>
      <td><div class="coin-cell">
        <img class="coin-img" src="${esc(c.image)}" alt="${esc(c.name)}" loading="lazy"
          onerror="this.style.display='none'">
        <div><div class="coin-name">${esc(c.name)}</div>
             <div class="coin-symbol">${esc(c.symbol.toUpperCase())}</div></div>
      </div></td>
      <td class="price-cell">${IDR.format(c.current_price)}</td>
      <td class="change-cell ${cls}">${str}</td>
      <td class="mcap-cell">${SHORT(c.market_cap)}</td>
      <td class="vol-cell">${SHORT(c.total_volume)}</td>
    </tr>`;
  }).join('');

  // Stats bar
  const staEl = document.getElementById('statsBar');
  if (staEl) {
    const s = [...data].sort((a,b) => (b.price_change_percentage_24h||0)-(a.price_change_percentage_24h||0));
    document.getElementById('topMarketCap').textContent = data[0].name+' — '+SHORT(data[0].market_cap);
    document.getElementById('topGainer').textContent    = s[0].name+' +'+(s[0].price_change_percentage_24h||0).toFixed(2)+'%';
    document.getElementById('topLoser').textContent     = s[s.length-1].name+' '+(s[s.length-1].price_change_percentage_24h||0).toFixed(2)+'%';
    staEl.style.display = 'block';
  }

  // Set lastUpdate text
  lastUpdateText = 'Update: ' + new Date().toLocaleTimeString('id-ID');
  const el = document.getElementById('lastUpdate');
  if (el) el.textContent = lastUpdateText;

  // Mulai countdown
  if (doCountdown) startCountdown();
}

// ── ONLINE / OFFLINE ──
window.addEventListener('online', () => {
  document.getElementById('offlineState').style.display = 'none';
  fetchCryptoData();
});
window.addEventListener('offline', () => {
  document.getElementById('offlineState').style.display = 'block';
  stopCountdown();
});

// ── INIT ──
document.addEventListener('DOMContentLoaded', fetchCryptoData);
