<?php $ver = '20260617'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#070c1a">
  <meta name="description" content="Crypto Market & Portfolio - Reza Adrian N. NIM 2407016">
  <title>CryptoWatch | Market</title>
  <link rel="manifest" href="manifest.json">
  <link rel="apple-touch-icon" href="icons/icon-192.png">
  <link rel="icon" type="image/png" href="icons/icon-192.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=Syne:wght@400;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css?v=<?php echo $ver; ?>">
</head>
<body>
<nav class="navbar">
  <div class="nav-inner">
    <div class="nav-logo"><span class="logo-icon">◈</span><span class="logo-text">CryptoWatch</span></div>
    <div class="nav-links">
      <a href="index.php" class="nav-link active">Market</a>
      <a href="admin/index.php" class="nav-link">Portfolio Admin</a>
    </div>
    <a href="install.php" class="install-btn" id="installBtn" style="display:flex;align-items:center;text-decoration:none">⬇ Install App</a>
  </div>
</nav>

<section class="hero">
  <div class="hero-bg"><div class="grid-overlay"></div></div>
  <div class="hero-content">
    <p class="hero-tag">LIVE MARKET DATA</p>
    <h1 class="hero-title">Crypto<br><span class="accent">Market</span></h1>
    <p class="hero-sub">10 Aset kripto teratas secara real-time dari CoinGecko API</p>
    <div class="hero-meta">
      <span class="meta-pill"><span class="pulse-dot"></span>Live Update</span>
      <span class="meta-pill">IDR · Rupiah</span>
    </div>
  </div>
  <div class="hero-deco">
    <div class="deco-ring r1"></div>
    <div class="deco-ring r2"></div>
    <div class="deco-ring r3"></div>
  </div>
</section>

<section class="market-section">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">Top 10 Cryptocurrency</h2>
      <div class="refresh-area">
        <span id="lastUpdate" class="last-update">Memuat data...</span>
        <button id="refreshBtn" class="refresh-btn" onclick="fetchCryptoData()">↻ Refresh</button>
      </div>
    </div>
    <div id="loadingState" class="loading-state">
      <div class="loading-spinner"></div><p>Mengambil data dari CoinGecko...</p>
    </div>
    <div id="errorState" class="error-state" style="display:none">
      <p class="error-icon">⚠</p>
      <p>Gagal memuat data dari CoinGecko API.</p>
      <p id="errorDetail" style="font-size:0.75rem;color:var(--text-dim);margin-top:6px;font-family:var(--font-mono)"></p>
      <button onclick="fetchCryptoData()" class="retry-btn" style="margin-top:16px">↻ Coba Lagi</button>
    </div>
    <div id="offlineState" class="offline-state" style="display:none">
      <p class="offline-icon">📵</p>
      <p>Tidak ada koneksi internet. Menampilkan data cache terakhir.</p>
    </div>
    <div id="cryptoTableWrapper" class="table-wrapper" style="display:none">
      <table class="crypto-table">
        <thead>
          <tr><th>#</th><th>Koin</th><th>Harga (IDR)</th><th>24h %</th><th>Market Cap</th><th>Volume 24h</th></tr>
        </thead>
        <tbody id="cryptoTableBody"></tbody>
      </table>
    </div>
  </div>
</section>

<section class="stats-bar" id="statsBar" style="display:none">
  <div class="container stats-inner">
    <div class="stat-item"><span class="stat-label">Market Cap Terbesar</span><span class="stat-value" id="topMarketCap">-</span></div>
    <div class="stat-divider">|</div>
    <div class="stat-item"><span class="stat-label">Kenaikan Terbesar 24h</span><span class="stat-value positive" id="topGainer">-</span></div>
    <div class="stat-divider">|</div>
    <div class="stat-item"><span class="stat-label">Penurunan Terbesar 24h</span><span class="stat-value negative" id="topLoser">-</span></div>
  </div>
</section>

<footer class="footer">
  <div class="container footer-inner">
    <div class="footer-brand"><span class="logo-icon">◈</span><span>CryptoWatch</span></div>
    <div class="footer-info">
      <p>Reza Adrian N. &nbsp;·&nbsp; NIM 2407016</p>
      <p class="footer-sub">Data dari CoinGecko API &nbsp;·&nbsp; Edukasi</p>
    </div>
  </div>
</footer>

<script src="js/app.js?v=<?php echo $ver; ?>"></script>
<script src="js/pwa.js?v=<?php echo $ver; ?>"></script>
</body>
</html>
