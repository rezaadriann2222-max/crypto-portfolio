// js/admin.js - FINAL v3 (dengan format helper & preview harga)

const API = '../api/portfolio.php';
const CACHE_KEY = 'portfolioOfflineCache';

let deleteTargetId  = null;
let deleteTargetSim = '';
let isSubmitting    = false;

const IDR = new Intl.NumberFormat('id-ID', {
  style: 'currency', currency: 'IDR', maximumFractionDigits: 0
});
const fNum = (n) => parseFloat(n).toFixed(8).replace(/\.?0+$/, '');

// ── PREVIEW HARGA ──
function updateHargaPreview() {
  const val  = document.getElementById('hargaBeli').value.trim();
  const prev = document.getElementById('hargaPreview');
  if (!prev) return;
  prev.textContent = (!val || isNaN(val) || parseInt(val) <= 0)
    ? '' : '= ' + IDR.format(parseInt(val));
}
function updateJumlahPreview() {
  const jumlah = parseFloat(document.getElementById('jumlahKoin').value) || 0;
  const harga  = parseInt(document.getElementById('hargaBeli').value)    || 0;
  const prev   = document.getElementById('totalPreview');
  if (!prev) return;
  prev.textContent = (jumlah > 0 && harga > 0)
    ? 'Total Nilai = ' + IDR.format(jumlah * harga) : '';
}

// ── ONLINE / OFFLINE ──
window.addEventListener('online',  () => { hideOfflineBanner(); reloadTable(); });
window.addEventListener('offline', () => { showOfflineBanner(); });

function showOfflineBanner() {
  if (document.getElementById('offlineBanner')) return;
  const b = document.createElement('div');
  b.id = 'offlineBanner';
  b.className = 'alert alert-error';
  b.innerHTML = '📵 Anda sedang <strong>offline</strong>. Data dari cache lokal.';
  document.getElementById('alertBox').insertAdjacentElement('beforebegin', b);
}
function hideOfflineBanner() {
  const b = document.getElementById('offlineBanner');
  if (b) b.remove();
}

// ── VALIDASI ──
function validateForm() {
  let ok = true;
  const simbol = document.getElementById('simbolKoin').value.trim();
  const jumlah = document.getElementById('jumlahKoin').value.trim();
  const harga  = document.getElementById('hargaBeli').value.trim();
  clearErrors();

  if (!simbol) {
    setError('errSimbol', 'simbolKoin', 'Simbol koin tidak boleh kosong'); ok = false;
  } else if (!/^[A-Za-z0-9]{1,20}$/.test(simbol)) {
    setError('errSimbol', 'simbolKoin', 'Hanya huruf/angka, maks 20 karakter'); ok = false;
  }
  if (!jumlah) {
    setError('errJumlah', 'jumlahKoin', 'Jumlah koin tidak boleh kosong'); ok = false;
  } else if (isNaN(jumlah) || parseFloat(jumlah) <= 0) {
    setError('errJumlah', 'jumlahKoin', 'Harus angka lebih dari 0'); ok = false;
  }
  if (!harga) {
    setError('errHarga', 'hargaBeli', 'Harga beli tidak boleh kosong'); ok = false;
  } else if (isNaN(harga) || parseInt(harga) <= 0) {
    setError('errHarga', 'hargaBeli', 'Harus angka lebih dari 0'); ok = false;
  } else if (parseInt(harga) < 100) {
    if (!confirm(`Harga beli = ${IDR.format(parseInt(harga))}\n\nApakah ini benar? Klik OK jika ya, Cancel untuk ubah.`)) {
      document.getElementById('hargaBeli').focus();
      ok = false;
    }
  }
  return ok;
}
function setError(errId, inputId, msg) {
  document.getElementById(errId).textContent = msg;
  document.getElementById(inputId).classList.add('error');
}
function clearErrors() {
  ['errSimbol','errJumlah','errHarga'].forEach(id => {
    const el = document.getElementById(id); if (el) el.textContent = '';
  });
  ['simbolKoin','jumlahKoin','hargaBeli'].forEach(id => {
    const el = document.getElementById(id); if (el) el.classList.remove('error');
  });
}

// ── SUBMIT ──
async function submitForm() {
  if (isSubmitting) return;
  if (!validateForm()) return;

  const editId = document.getElementById('editId').value.trim();
  const isEdit = editId !== '';
  const payload = {
    simbol_koin: document.getElementById('simbolKoin').value.trim().toUpperCase(),
    jumlah_koin: parseFloat(document.getElementById('jumlahKoin').value),
    harga_beli:  parseInt(document.getElementById('hargaBeli').value)
  };

  isSubmitting = true;
  const btn = document.getElementById('submitBtn');
  btn.disabled = true;
  btn.textContent = 'Menyimpan...';

  try {
    const res  = await fetch(isEdit ? `${API}?id=${encodeURIComponent(editId)}` : API, {
      method: isEdit ? 'PUT' : 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    });
    if (!res.ok) throw new Error('HTTP ' + res.status);
    const data = await res.json();
    if (data.success) {
      showAlert(data.message, 'success');
      resetForm();
      hideOfflineBanner();
      await reloadTable();
    } else {
      showAlert(data.message || 'Gagal menyimpan.', 'error');
    }
  } catch (err) {
    showAlert('Gagal terhubung ke server. Pastikan XAMPP aktif.', 'error');
  } finally {
    isSubmitting = false;
    btn.disabled = false;
    btn.innerHTML = isEdit ? '💾 &nbsp;Update' : '✚ &nbsp;Simpan';
  }
}

// ── EDIT ──
function openEdit(id, simbol, jumlah, harga) {
  document.getElementById('editId').value     = id;
  document.getElementById('simbolKoin').value = simbol;
  document.getElementById('jumlahKoin').value = jumlah;
  document.getElementById('hargaBeli').value  = harga;
  document.getElementById('formTitle').textContent   = `✏ Edit Koin ${simbol}`;
  document.getElementById('submitBtn').innerHTML     = '💾 &nbsp;Update';
  document.getElementById('cancelBtn').style.display = 'inline-flex';
  clearErrors();
  updateHargaPreview();
  updateJumlahPreview();
  document.getElementById('formCard').scrollIntoView({ behavior: 'smooth' });
  document.getElementById('hargaBeli').focus();
}
function cancelEdit() { resetForm(); }
function resetForm() {
  ['editId','simbolKoin','jumlahKoin','hargaBeli'].forEach(id => {
    const el = document.getElementById(id); if (el) el.value = '';
  });
  document.getElementById('formTitle').textContent   = '+ Tambah Koin Baru';
  document.getElementById('submitBtn').innerHTML     = '✚ &nbsp;Simpan';
  document.getElementById('cancelBtn').style.display = 'none';
  isSubmitting = false;
  clearErrors();
  ['hargaPreview','totalPreview'].forEach(id => {
    const el = document.getElementById(id); if (el) el.textContent = '';
  });
}

// ── HAPUS ──
function openDeleteModal(id, simbol) {
  deleteTargetId = id; deleteTargetSim = simbol;
  document.getElementById('deleteSimbol').textContent = simbol;
  document.getElementById('deleteModal').classList.add('open');
}
function closeModal() {
  document.getElementById('deleteModal').classList.remove('open');
  deleteTargetId = null; deleteTargetSim = '';
}
async function execDelete() {
  if (!deleteTargetId) { closeModal(); return; }
  const idDel = deleteTargetId;
  closeModal();
  try {
    const res  = await fetch(`${API}?id=${encodeURIComponent(idDel)}`, { method: 'DELETE' });
    if (!res.ok) throw new Error('HTTP ' + res.status);
    const data = await res.json();
    if (data.success) { showAlert(data.message, 'success'); await reloadTable(); }
    else showAlert(data.message || 'Gagal menghapus.', 'error');
  } catch { showAlert('Gagal terhubung ke server.', 'error'); }
}

// ── RELOAD TABLE ──
async function reloadTable() {
  try {
    const res  = await fetch(`${API}?t=${Date.now()}`, { cache: 'no-store' });
    if (!res.ok) throw new Error('HTTP ' + res.status);
    const data = await res.json();
    if (!data.success) throw new Error('API error');
    localStorage.setItem(CACHE_KEY, JSON.stringify({ ts: Date.now(), data: data.data, summary: data.summary }));
    hideOfflineBanner();
    renderTable(data.data);
    updateSummary(data.summary);
  } catch (err) {
    console.warn('[reloadTable]', err.message);
    const raw = localStorage.getItem(CACHE_KEY);
    if (raw) {
      const p = JSON.parse(raw);
      renderTable(p.data || []);
      updateSummary(p.summary || {});
      showOfflineBanner();
    }
  }
}

// ── RENDER TABLE ──
function renderTable(rows) {
  const tbody = document.getElementById('portfolioTableBody');
  const count = document.getElementById('rowCount');
  if (count) count.textContent = (rows ? rows.length : 0) + ' entri';

  if (!rows || rows.length === 0) {
    tbody.innerHTML = `<tr><td colspan="7"><div class="empty-state">
      <div class="empty-icon">💼</div><p>Belum ada data portofolio.</p>
      <p style="margin-top:6px;font-size:0.78rem;color:var(--text-dim)">Tambahkan koin pertama Anda di atas.</p>
    </div></td></tr>`;
    return;
  }

  tbody.innerHTML = rows.map(r => {
    const id    = parseInt(r.id);
    const total = parseFloat(r.jumlah_koin) * parseFloat(r.harga_beli);
    const d     = new Date(r.created_at);
    const tgl   = isNaN(d.getTime()) ? '-'
      : `${String(d.getDate()).padStart(2,'0')}/${String(d.getMonth()+1).padStart(2,'0')}/${d.getFullYear()}`;
    return `<tr id="row-${id}">
      <td class="mono" style="color:var(--text-dim)">#${id}</td>
      <td><span class="tag-simbol">${escHtml(r.simbol_koin)}</span></td>
      <td class="mono">${fNum(r.jumlah_koin)}</td>
      <td class="mono">${IDR.format(r.harga_beli)}</td>
      <td class="mono" style="color:var(--accent2)">${IDR.format(total)}</td>
      <td class="mono" style="color:var(--text-dim);font-size:0.75rem">${tgl}</td>
      <td><div class="actions-cell">
        <button class="btn btn-secondary btn-sm" type="button"
          data-action="edit" data-id="${id}" data-simbol="${escAttr(r.simbol_koin)}"
          data-jumlah="${r.jumlah_koin}" data-harga="${r.harga_beli}">✏ Edit</button>
        <button class="btn btn-danger btn-sm" type="button"
          data-action="delete" data-id="${id}" data-simbol="${escAttr(r.simbol_koin)}">🗑 Hapus</button>
      </div></td>
    </tr>`;
  }).join('');
}

function updateSummary(s) {
  const cnt = parseInt(s?.total_koin || 0);
  const inv = parseFloat(s?.total_investasi || 0);
  const el1 = document.getElementById('totalAset');
  const el2 = document.getElementById('totalInvestasi');
  const el3 = document.getElementById('rataRata');
  if (el1) el1.textContent = cnt + ' Koin';
  if (el2) el2.textContent = IDR.format(inv);
  if (el3) el3.textContent = cnt > 0 ? IDR.format(inv / cnt) : 'Rp 0';
}

// ── ALERT ──
function showAlert(msg, type) {
  const box = document.getElementById('alertBox');
  if (!box) return;
  box.className = `alert alert-${type}`;
  box.innerHTML = (type === 'success' ? '✅ ' : '❌ ') + escHtml(String(msg));
  box.style.display = 'block';
  clearTimeout(box._timer);
  box._timer = setTimeout(() => { box.style.display = 'none'; }, 5000);
}

function escHtml(s) {
  return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}
function escAttr(s) {
  return String(s).replace(/"/g,'&quot;').replace(/'/g,'&#39;');
}

// ── INIT ──
document.addEventListener('DOMContentLoaded', () => {
  reloadTable();

  document.getElementById('hargaBeli')?.addEventListener('input', () => { updateHargaPreview(); updateJumlahPreview(); });
  document.getElementById('jumlahKoin')?.addEventListener('input', updateJumlahPreview);

  document.getElementById('portfolioTableBody')?.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-action]');
    if (!btn) return;
    const id     = parseInt(btn.dataset.id);
    const simbol = btn.dataset.simbol || '';
    if (!id || isNaN(id)) { showAlert('ID tidak valid.', 'error'); return; }
    if (btn.dataset.action === 'edit')   openEdit(id, simbol, btn.dataset.jumlah, btn.dataset.harga);
    if (btn.dataset.action === 'delete') openDeleteModal(id, simbol);
  });

  document.getElementById('submitBtn')?.addEventListener('click', submitForm);
  document.getElementById('cancelBtn')?.addEventListener('click', cancelEdit);
  document.getElementById('modalCancelBtn')?.addEventListener('click', closeModal);
  document.getElementById('modalDeleteBtn')?.addEventListener('click', execDelete);
  document.getElementById('deleteModal')?.addEventListener('click', (e) => { if (e.target.id === 'deleteModal') closeModal(); });

  ['simbolKoin','jumlahKoin','hargaBeli'].forEach(id => {
    document.getElementById(id)?.addEventListener('keydown', e => {
      if (e.key === 'Enter') { e.preventDefault(); submitForm(); }
    });
  });
});
