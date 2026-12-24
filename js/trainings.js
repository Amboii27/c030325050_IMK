/* =========================================================
   TRAININGS MODULE — Beranda Featured, Katalog, Detail
   ========================================================= */

function trainingCardHTML(t) {
  const modeLabel = MODE_LABELS[t.delivery_mode] || t.delivery_mode;
  const imgSrc = t.image || 'assets/images/training-btcls.jpg';
  const quotaText = `${Number(t.registered) || 0} / ${Number(t.quota) || 0} Peserta`;

  return `
    <article class="card card--hover">
      <div class="card__media">
        <img src="${escapeHTML(imgSrc)}" alt="${escapeHTML(t.title)}" loading="lazy">
        <div class="card__media-badge">
          ${statusBadgeHTML(t.status)}
        </div>
      </div>
      <div class="card__body">
        <div>
          <span class="badge badge--category">${escapeHTML(t.category)}</span>
        </div>
        <h3 class="card__title">
          <a href="detail-pelatihan.html?slug=${encodeURIComponent(t.slug)}">${escapeHTML(t.title)}</a>
        </h3>
        <p class="card__desc">${escapeHTML(t.summary)}</p>
        <ul class="card__meta">
          <li class="card__meta-item">
            <span class="material-symbols-outlined" aria-hidden="true">calendar_today</span>
            <span>${escapeHTML(formatDateRange(t.start_date, t.end_date))}</span>
          </li>
          <li class="card__meta-item">
            <span class="material-symbols-outlined" aria-hidden="true">location_on</span>
            <span>${escapeHTML(modeLabel)} · ${escapeHTML(t.location)}</span>
          </li>
          <li class="card__meta-item">
            <span class="material-symbols-outlined" aria-hidden="true">payments</span>
            <span class="mono">${escapeHTML(formatRupiah(t.fee))}</span>
          </li>
        </ul>
      </div>
      <div class="card__footer">
        <span class="card__quota">${escapeHTML(quotaText)}</span>
        <a href="detail-pelatihan.html?slug=${encodeURIComponent(t.slug)}" class="btn btn--primary btn--sm">
          Lihat Detail
        </a>
      </div>
    </article>
  `;
}

// 1. Featured trainings on Beranda
function initHomeFeaturedTrainings() {
  const container = document.getElementById('home-trainings-grid');
  if (!container) return;
  const all = getTrainings().filter((t) => t.status !== 'draft');
  const featured = all.filter((t) => t.is_featured).slice(0, 3);
  const items = featured.length ? featured : all.slice(0, 3);
  container.innerHTML = items.map(trainingCardHTML).join('');
  const statCount = document.getElementById('hero-training-count');
  if (statCount) statCount.textContent = String(all.length);
  const statOpen = document.getElementById('hero-open-count');
  if (statOpen) statOpen.textContent = String(all.filter((t) => t.status === 'buka').length);
}

// 2. Full catalog page (pelatihan.html)
function initTrainingCatalog() {
  const grid = document.getElementById('catalog-grid');
  if (!grid) return;

  const searchInput = document.getElementById('filter-search');
  const categorySelect = document.getElementById('filter-category');
  const statusSelect = document.getElementById('filter-status');
  const resetBtn = document.getElementById('filter-reset');
  const resultInfo = document.getElementById('catalog-result-info');
  const emptyBox = document.getElementById('catalog-empty');
  const emptyReset = document.getElementById('empty-reset-btn');
  const paginationEl = document.getElementById('catalog-pagination');

  const PER_PAGE = 6;
  let currentPage = 1;

  function applyFilters(page = 1) {
    currentPage = page;
    const q = (searchInput?.value || '').trim().toLowerCase();
    const cat = categorySelect?.value || '';
    const st = statusSelect?.value || '';

    const allPublic = getTrainings().filter((t) => t.status !== 'draft');
    const filtered = allPublic.filter((t) => {
      const matchQ =
        !q ||
        t.title.toLowerCase().includes(q) ||
        t.summary.toLowerCase().includes(q) ||
        (t.instructor || '').toLowerCase().includes(q) ||
        (t.category || '').toLowerCase().includes(q);
      const matchCat = !cat || t.category === cat;
      const matchSt = !st || t.status === st;
      return matchQ && matchCat && matchSt;
    });

    if (resultInfo) {
      resultInfo.textContent = `Menampilkan ${filtered.length} dari ${allPublic.length} jadwal pelatihan & sertifikasi`;
    }

    if (filtered.length === 0) {
      grid.innerHTML = '';
      grid.classList.add('hidden');
      if (emptyBox) emptyBox.classList.remove('hidden');
      if (paginationEl) paginationEl.innerHTML = '';
      return;
    }

    grid.classList.remove('hidden');
    if (emptyBox) emptyBox.classList.add('hidden');

    const totalPages = Math.max(1, Math.ceil(filtered.length / PER_PAGE));
    if (currentPage > totalPages) currentPage = totalPages;
    const startIdx = (currentPage - 1) * PER_PAGE;
    const slice = filtered.slice(startIdx, startIdx + PER_PAGE);
    grid.innerHTML = slice.map(trainingCardHTML).join('');

    if (paginationEl) {
      if (totalPages <= 1) {
        paginationEl.innerHTML = '';
      } else {
        let html = `<button class="pagination__btn" ${currentPage === 1 ? 'disabled' : ''} data-page="${currentPage - 1}">Sebelumnya</button>`;
        for (let i = 1; i <= totalPages; i++) {
          html += `<button class="pagination__btn ${i === currentPage ? 'is-active' : ''}" data-page="${i}">${i}</button>`;
        }
        html += `<button class="pagination__btn" ${currentPage === totalPages ? 'disabled' : ''} data-page="${currentPage + 1}">Berikutnya</button>`;
        paginationEl.innerHTML = html;
        paginationEl.querySelectorAll('[data-page]').forEach((btn) => {
          btn.addEventListener('click', () => {
            const p = Number(btn.getAttribute('data-page'));
            if (!btn.disabled && p >= 1 && p <= totalPages) {
              applyFilters(p);
              grid.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
          });
        });
      }
    }
  }

  function resetFilters() {
    if (searchInput) searchInput.value = '';
    if (categorySelect) categorySelect.value = '';
    if (statusSelect) statusSelect.value = '';
    applyFilters(1);
  }

  searchInput?.addEventListener('input', () => applyFilters(1));
  categorySelect?.addEventListener('change', () => applyFilters(1));
  statusSelect?.addEventListener('change', () => applyFilters(1));
  resetBtn?.addEventListener('click', resetFilters);
  emptyReset?.addEventListener('click', resetFilters);

  // Support initial query param ?status=buka or ?kategori=...
  const params = new URLSearchParams(window.location.search);
  if (params.get('status') && statusSelect) statusSelect.value = params.get('status');
  if (params.get('kategori') && categorySelect) categorySelect.value = params.get('kategori');
  if (params.get('q') && searchInput) searchInput.value = params.get('q');

  applyFilters(1);
}

// 3. Detail Pelatihan page (detail-pelatihan.html)
function initTrainingDetail() {
  const root = document.getElementById('training-detail-root');
  if (!root) return;

  const params = new URLSearchParams(window.location.search);
  const slug = params.get('slug');
  const id = params.get('id');

  const all = getTrainings().filter((t) => t.status !== 'draft');
  const item =
    (slug && all.find((t) => t.slug === slug)) ||
    (id && all.find((t) => t.id === id)) ||
    all[0];

  if (!item) {
    root.innerHTML = `
      <div class="empty-state">
        <div class="empty-state__icon"><span class="material-symbols-outlined">event_busy</span></div>
        <h2 class="empty-state__title">Pelatihan Tidak Ditemukan</h2>
        <p class="empty-state__desc">Data jadwal pelatihan yang Anda cari belum tersedia atau telah dihapus.</p>
        <a href="pelatihan.html" class="btn btn--primary">Kembali ke Katalog</a>
      </div>
    `;
    return;
  }

  document.title = `${item.title} — Portal Akademi Keperawatan`;

  const bcTitle = document.getElementById('detail-breadcrumb-title');
  if (bcTitle) bcTitle.textContent = item.title;

  const bannerTitle = document.getElementById('detail-banner-title');
  if (bannerTitle) bannerTitle.textContent = item.title;

  const bannerMeta = document.getElementById('detail-banner-meta');
  if (bannerMeta) {
    bannerMeta.innerHTML = `${statusBadgeHTML(item.status)} <span class="badge badge--category">${escapeHTML(item.category)}</span> <span class="mono" style="color:rgba(255,255,255,0.85);font-size:12.5px;">Kode: ${escapeHTML(item.id)}</span>`;
  }

  const reqs = Array.isArray(item.requirements)
    ? item.requirements
    : String(item.requirements || '')
        .split('\n')
        .map((s) => s.trim())
        .filter(Boolean);

  const reqHTML = reqs.length
    ? reqs
        .map(
          (r) => `<li><span class="material-symbols-outlined" aria-hidden="true">check_circle</span><span>${escapeHTML(r)}</span></li>`
        )
        .join('')
    : '<li><span>Informasi persyaratan akan diperbarui oleh panitia.</span></li>';

  const canRegister = item.status === 'buka';
  const ctaBtn = canRegister
    ? `<button type="button" class="btn btn--teal btn--lg" style="width:100%;" id="btn-register-info">
         <span class="material-symbols-outlined" aria-hidden="true">how_to_reg</span>
         Informasi Pendaftaran
       </button>`
    : `<button type="button" class="btn btn--primary btn--lg" style="width:100%;" disabled>
         ${item.status === 'segera' ? 'Pendaftaran Segera Dibuka' : item.status === 'tutup' ? 'Pendaftaran Ditutup' : 'Pelatihan Telah Selesai'}
       </button>`;

  root.innerHTML = `
    <div class="detail-layout">
      <div>
        <div class="detail-cover">
          <img src="${escapeHTML(item.image || 'assets/images/training-btcls.jpg')}" alt="${escapeHTML(item.title)}">
        </div>

        <section class="detail-block">
          <h2>Deskripsi Program</h2>
          <p class="text-secondary">${escapeHTML(item.description || item.summary)}</p>
        </section>

        <section class="detail-block">
          <h2>Persyaratan Peserta</h2>
          <ul class="detail-req-list">${reqHTML}</ul>
        </section>

        <section class="detail-block">
          <h2>Narasumber / Instruktur &amp; Sertifikasi</h2>
          <div class="form-grid form-grid--2">
            <div class="dev-info-item">
              <div class="dev-info-item__lbl">Narasumber / Lembaga</div>
              <div class="dev-info-item__val">${escapeHTML(item.instructor || '[Nama Instruktur Placeholder]')}</div>
            </div>
            <div class="dev-info-item">
              <div class="dev-info-item__lbl">Sertifikat yang Diperoleh</div>
              <div class="dev-info-item__val">${escapeHTML(item.certificate_name || '[Nama Sertifikat Placeholder]')}</div>
            </div>
          </div>
        </section>

        <div class="mt-4">
          <a href="pelatihan.html" class="btn btn--outline">
            <span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>
            Kembali ke Katalog Pelatihan
          </a>
        </div>
      </div>

      <aside class="detail-summary" aria-label="Ringkasan jadwal pelatihan">
        <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;flex-wrap:wrap;">
          <h2 style="font-size:18px;">Ringkasan Jadwal</h2>
          ${statusBadgeHTML(item.status)}
        </div>

        <div class="summary-list">
          <div class="summary-row">
            <span class="material-symbols-outlined" aria-hidden="true">calendar_month</span>
            <div>
              <div class="summary-row__lbl">Tanggal Pelaksanaan</div>
              <div class="summary-row__val">${escapeHTML(formatDateRange(item.start_date, item.end_date))}</div>
            </div>
          </div>
          <div class="summary-row">
            <span class="material-symbols-outlined" aria-hidden="true">schedule</span>
            <div>
              <div class="summary-row__lbl">Waktu</div>
              <div class="summary-row__val mono">${escapeHTML(item.schedule_time || '-')}</div>
            </div>
          </div>
          <div class="summary-row">
            <span class="material-symbols-outlined" aria-hidden="true">devices</span>
            <div>
              <div class="summary-row__lbl">Metode</div>
              <div class="summary-row__val">${escapeHTML(MODE_LABELS[item.delivery_mode] || item.delivery_mode)}</div>
            </div>
          </div>
          <div class="summary-row">
            <span class="material-symbols-outlined" aria-hidden="true">location_on</span>
            <div>
              <div class="summary-row__lbl">Lokasi / Media</div>
              <div class="summary-row__val">${escapeHTML(item.location)}</div>
            </div>
          </div>
          <div class="summary-row">
            <span class="material-symbols-outlined" aria-hidden="true">groups</span>
            <div>
              <div class="summary-row__lbl">Kuota Peserta</div>
              <div class="summary-row__val mono">${Number(item.registered) || 0} / ${Number(item.quota) || 0} Peserta</div>
            </div>
          </div>
          <div class="summary-row">
            <span class="material-symbols-outlined" aria-hidden="true">payments</span>
            <div>
              <div class="summary-row__lbl">Biaya</div>
              <div class="summary-row__val mono">${escapeHTML(formatRupiah(item.fee))}</div>
            </div>
          </div>
          <div class="summary-row">
            <span class="material-symbols-outlined" aria-hidden="true">call</span>
            <div>
              <div class="summary-row__lbl">Kontak Narahubung</div>
              <div class="summary-row__val">${escapeHTML(item.contact_info || '[Kontak Panitia Placeholder]')}</div>
            </div>
          </div>
        </div>

        ${ctaBtn}
        <p class="form-help mt-2" style="text-align:center;">
          Portal ini tidak memproses pembayaran online. Pendaftaran dilakukan melalui kontak atau tautan resmi panitia.
        </p>
      </aside>
    </div>
  `;

  document.getElementById('btn-register-info')?.addEventListener('click', () => {
    showToast(`Silakan hubungi ${item.contact_info || 'panitia pelatihan'} untuk pendaftaran.`, 'success');
  });

  // Related trainings
  const relatedGrid = document.getElementById('related-trainings-grid');
  if (relatedGrid) {
    const related = all.filter((t) => t.id !== item.id).slice(0, 3);
    relatedGrid.innerHTML = related.map(trainingCardHTML).join('');
  }
}

document.addEventListener('DOMContentLoaded', () => {
  initHomeFeaturedTrainings();
  initTrainingCatalog();
  initTrainingDetail();
});
