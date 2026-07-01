<?php
require_once __DIR__ . '/../models/Portfolio.php';
$portfolio = new Portfolio();
$rows      = $portfolio->getAll();
$summary   = $portfolio->getSummary();
$ver       = '20260617';

function fIdr(float $n): string {
  return 'Rp ' . number_format($n, 0, ',', '.');
}
function fNum(float $n): string {
  return rtrim(rtrim(number_format($n, 8, '.', ''), '0'), '.');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#070c1a">
  <title>CryptoWatch | Portfolio Admin</title>
  <link rel="manifest" href="../manifest.json">
  <link rel="icon" href="../icons/icon-192.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=Syne:wght@400;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../css/style.css?v=<?php echo $ver; ?>">
</head>
<body>

<div class="admin-layout">
  <aside class="sidebar">
    <div class="sidebar-logo">
      <div class="nav-logo" style="font-size:1rem">
        <span class="logo-icon">◈</span>
        <span class="logo-text">CryptoWatch</span>
      </div>
    </div>
    <nav class="sidebar-nav">
      <a href="../index.php" class="sidebar-link">📈 &nbsp;Market Live</a>
      <a href="index.php"    class="sidebar-link active">💼 &nbsp;Portfolio</a>
    </nav>
  </aside>

  <main class="main-content">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:12px;margin-bottom:8px">
      <div>
        <h1 class="page-title">Portfolio Saya</h1>
        <p class="page-sub">Reza Adrian N. &nbsp;·&nbsp; NIM 2407016</p>
      </div>
      <button id="installBtn" class="install-btn" style="display:none">⬇ Install App</button>
    </div>

    <div id="alertBox" style="display:none"></div>

    <div class="summary-grid">
      <div class="summary-card">
        <div class="summary-label">Total Aset</div>
        <div class="summary-value" id="totalAset"><?php echo (int)$summary['total_koin']; ?> Koin</div>
      </div>
      <div class="summary-card">
        <div class="summary-label">Total Investasi</div>
        <div class="summary-value" id="totalInvestasi"><?php echo fIdr((float)($summary['total_investasi'] ?? 0)); ?></div>
      </div>
      <div class="summary-card">
        <div class="summary-label">Rata-rata per Aset</div>
        <div class="summary-value" id="rataRata">
          <?php
            $cnt = (int)$summary['total_koin'];
            $inv = (float)($summary['total_investasi'] ?? 0);
            echo $cnt > 0 ? fIdr($inv / $cnt) : 'Rp 0';
          ?>
        </div>
      </div>
    </div>

    <!-- FORM -->
    <div class="form-card" id="formCard">
      <div class="form-card-title" id="formTitle">+ Tambah Koin Baru</div>
      <input type="hidden" id="editId" value="">
      <div class="form-grid">
        <div class="form-group">
          <label class="form-label" for="simbolKoin">Simbol Koin *</label>
          <input class="form-input" id="simbolKoin" type="text"
                 placeholder="BTC, ETH, SOL..."
                 maxlength="20" autocomplete="off" autocapitalize="characters">
          <span class="field-error" id="errSimbol"></span>
        </div>
        <div class="form-group">
          <label class="form-label" for="jumlahKoin">Jumlah Koin *</label>
          <input class="form-input" id="jumlahKoin" type="number"
                 placeholder="Contoh: 0.05"
                 step="0.00000001" min="0.00000001">
          <span class="field-error" id="errJumlah"></span>
        </div>
        <div class="form-group">
          <label class="form-label" for="hargaBeli">Harga Beli (IDR) *</label>
          <input class="form-input" id="hargaBeli" type="number"
                 placeholder="Contoh: 1500000000"
                 step="1" min="1">
          <span class="field-error" id="errHarga"></span>
          <!-- Preview harga otomatis saat mengetik -->
          <span id="hargaPreview" style="font-family:var(--font-mono);font-size:0.78rem;
                color:#00e5a0;min-height:18px;display:block;margin-top:4px"></span>
        </div>
      </div>
      <!-- Preview total nilai -->
      <div id="totalPreview" style="font-family:var(--font-mono);font-size:0.82rem;
           color:#7eb8ff;margin-bottom:14px;min-height:18px"></div>
      <div class="form-actions">
        <button class="btn btn-primary" id="submitBtn" type="button">✚ &nbsp;Simpan</button>
        <button class="btn btn-secondary" id="cancelBtn" type="button" style="display:none">Batal</button>
      </div>
    </div>

    <!-- TABEL -->
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;flex-wrap:wrap;gap:8px">
      <h2 style="font-size:1.1rem;font-weight:800">Data Portofolio</h2>
      <span style="font-family:var(--font-mono);font-size:0.75rem;color:var(--text-dim)" id="rowCount">
        <?php echo count($rows); ?> entri
      </span>
    </div>

    <div class="portfolio-table-wrap">
      <table class="portfolio-table">
        <thead>
          <tr>
            <th>ID</th><th>Simbol</th><th>Jumlah Koin</th>
            <th>Harga Beli</th><th>Total Nilai</th><th>Tanggal</th><th>Aksi</th>
          </tr>
        </thead>
        <tbody id="portfolioTableBody">
          <?php if (empty($rows)): ?>
            <tr><td colspan="7">
              <div class="empty-state">
                <div class="empty-icon">💼</div>
                <p>Belum ada data portofolio.</p>
                <p style="margin-top:6px;font-size:0.78rem;color:var(--text-dim)">Tambahkan koin pertama Anda di atas.</p>
              </div>
            </td></tr>
          <?php else: ?>
            <?php foreach ($rows as $r): ?>
              <tr id="row-<?php echo (int)$r['id']; ?>">
                <td class="mono" style="color:var(--text-dim)">#<?php echo (int)$r['id']; ?></td>
                <td><span class="tag-simbol"><?php echo htmlspecialchars($r['simbol_koin'], ENT_QUOTES, 'UTF-8'); ?></span></td>
                <td class="mono"><?php echo fNum((float)$r['jumlah_koin']); ?></td>
                <td class="mono"><?php echo fIdr((float)$r['harga_beli']); ?></td>
                <td class="mono" style="color:var(--accent2)"><?php echo fIdr((float)$r['jumlah_koin'] * (float)$r['harga_beli']); ?></td>
                <td class="mono" style="color:var(--text-dim);font-size:0.75rem"><?php echo date('d/m/Y', strtotime($r['created_at'])); ?></td>
                <td>
                  <div class="actions-cell">
                    <button class="btn btn-secondary btn-sm" type="button"
                      data-action="edit"
                      data-id="<?php echo (int)$r['id']; ?>"
                      data-simbol="<?php echo htmlspecialchars($r['simbol_koin'], ENT_QUOTES, 'UTF-8'); ?>"
                      data-jumlah="<?php echo $r['jumlah_koin']; ?>"
                      data-harga="<?php echo $r['harga_beli']; ?>">✏ Edit</button>
                    <button class="btn btn-danger btn-sm" type="button"
                      data-action="delete"
                      data-id="<?php echo (int)$r['id']; ?>"
                      data-simbol="<?php echo htmlspecialchars($r['simbol_koin'], ENT_QUOTES, 'UTF-8'); ?>">🗑 Hapus</button>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </main>
</div>

<!-- MODAL HAPUS -->
<div class="modal-overlay" id="deleteModal">
  <div class="modal">
    <h3 class="modal-title">Konfirmasi Hapus</h3>
    <p style="color:var(--text-muted);font-size:0.9rem;line-height:1.6">
      Yakin ingin menghapus koin
      <strong id="deleteSimbol" style="color:var(--red)"></strong>?
      Tindakan ini tidak bisa dibatalkan.
    </p>
    <div class="modal-actions">
      <button class="btn btn-secondary" id="modalCancelBtn" type="button">Batal</button>
      <button class="btn btn-danger"    id="modalDeleteBtn" type="button">🗑 Ya, Hapus</button>
    </div>
  </div>
</div>

<script src="../js/admin.js?v=<?php echo $ver; ?>"></script>
<script src="../js/pwa.js?v=<?php echo $ver; ?>"></script>
</body>
</html>
