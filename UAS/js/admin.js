/* =========================================================
   ADMIN MODULE — Sidebar Drawer, Dashboard Stats, CRUD Pelatihan
   Data tersimpan pada localStorage browser (prototipe frontend)
   ========================================================= */

function initAdminSidebar() {
  const toggle = document.getElementById('sidebar-toggle');
  const sidebar = document.getElementById('admin-sidebar');
  const backdrop = document.getElementById('sidebar-backdrop');
  if (!toggle || !sidebar) return;

  function setOpen(open) {
    sidebar.classList.toggle('is-open', open);
    backdrop?.classList.toggle('is-open', open);
    toggle.setAttribute('aria-expanded', String(open));
  }

  toggle.addEventListener('click', () => {
    setOpen(!sidebar.classList.contains('is-open'));
  });

  backdrop?.addEventListener('click', () => setOpen(false));
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') setOpen(false);
  });
}

function updateSidebarCounts() {
  const trainings = getTrainings();
  const badgeTrain = document.getElementById('sidebar-count-trainings');
  if (badgeTrain) badgeTrain.textContent = String(trainings.length);
  const badgeNews = document.getElementById('sidebar-count-news');
  if (badgeNews) badgeNews.textContent = String(DEFAULT_NEWS.length);
  const badgeAnn = document.getElementById('sidebar-count-ann');
  if (badgeAnn) badgeAnn.textContent = String(DEFAULT_ANNOUNCEMENTS.length);
}

// 1. Dashboard Admin (admin/dashboard.html)
function initAdminDashboard() {
  const tbody = document.getElementById('dashboard-recent-body');
  if (!tbody) return;

  const trainings = getTrainings();
  const openCount = trainings.filter((t) => t.status === 'buka').length;

  const elTotal = document.getElementById('stat-total-trainings');
  const elOpen = document.getElementById('stat-open-trainings');
  const elNews = document.getElementById('stat-total-news');
  const elAnn = document.getElementById('stat-total-ann');

  if (elTotal) elTotal.textContent = String(trainings.length);
  if (elOpen) elOpen.textContent = String(openCount);
  if (elNews) elNews.textContent = String(DEFAULT_NEWS.length);
  if (elAnn) elAnn.textContent = String(DEFAULT_ANNOUNCEMENTS.length);

  const recent = trainings.slice(0, 5);
  tbody.innerHTML = recent
    .map(
      (t) => `
      <tr>
        <td class="mono" style="font-weight:600;color:var(--color-navy);">${escapeHTML(t.id)}</td>
        <td>
          <div style="font-weight:700;color:var(--color-navy);">${escapeHTML(t.title)}</div>
          <div class="text-muted" style="font-size:12.5px;">${escapeHTML(t.category)} · ${escapeHTML(MODE_LABELS[t.delivery_mode] || t.delivery_mode)}</div>
        </td>
        <td>${escapeHTML(formatDateID(t.start_date))}</td>
        <td class="mono">${Number(t.registered) || 0} / ${Number(t.quota) || 0}</td>
        <td>${statusBadgeHTML(t.status)}</td>
        <td>
          <div class="table-actions">
            <a href="../detail-pelatihan.html?slug=${encodeURIComponent(t.slug)}" class="btn btn--outline btn--sm" title="Lihat Publik">
              <span class="material-symbols-outlined" aria-hidden="true" style="font-size:17px;">visibility</span>
            </a>
            <a href="pelatihan.html?edit=${encodeURIComponent(t.id)}" class="btn btn--primary btn--sm" title="Kelola">
              <span class="material-symbols-outlined" aria-hidden="true" style="font-size:17px;">edit</span>
            </a>
          </div>
        </td>
      </tr>
    `
    )
    .join('');
}

// 2. Manajemen Pelatihan (admin/pelatihan.html)
function initAdminTrainingsCRUD() {
  const tbody = document.getElementById('admin-trainings-body');
  if (!tbody) return;

  const form = document.getElementById('training-form');
  const formHeading = document.getElementById('form-heading');
  const submitBtn = document.getElementById('btn-submit-training');
  const cancelEditBtn = document.getElementById('btn-cancel-edit');
  const searchInput = document.getElementById('admin-search');
  const statusFilter = document.getElementById('admin-filter-status');
  const resetDataBtn = document.getElementById('btn-reset-demo-data');
  const confirmDeleteBtn = document.getElementById('btn-confirm-delete');
  const deleteTargetName = document.getElementById('delete-target-name');

  let editingId = null;
  let pendingDeleteId = null;

  function clearForm() {
    editingId = null;
    form?.reset();
    if (formHeading) formHeading.textContent = 'Tambah Data Pelatihan & Sertifikasi';
    if (submitBtn) submitBtn.innerHTML = '<span class="material-symbols-outlined" aria-hidden="true">add_circle</span> Simpan Pelatihan';
    cancelEditBtn?.classList.add('hidden');
  }

  function populateForm(t) {
    editingId = t.id;
    document.getElementById('f-title').value = t.title || '';
    document.getElementById('f-category').value = t.category || 'Sertifikasi';
    document.getElementById('f-status').value = t.status || 'buka';
    document.getElementById('f-mode').value = t.delivery_mode || 'offline';
    document.getElementById('f-start').value = t.start_date || '';
    document.getElementById('f-end').value = t.end_date || '';
    document.getElementById('f-time').value = t.schedule_time || '';
    document.getElementById('f-location').value = t.location || '';
    document.getElementById('f-quota').value = t.quota ?? 30;
    document.getElementById('f-fee').value = t.fee ?? 0;
    document.getElementById('f-instructor').value = t.instructor || '';
    document.getElementById('f-certificate').value = t.certificate_name || '';
    document.getElementById('f-summary').value = t.summary || '';
    document.getElementById('f-contact').value = t.contact_info || '';
    if (formHeading) formHeading.textContent = `Edit Pelatihan (${t.id})`;
    if (submitBtn) submitBtn.innerHTML = '<span class="material-symbols-outlined" aria-hidden="true">save</span> Perbarui Pelatihan';
    cancelEditBtn?.classList.remove('hidden');
    form?.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }

  function renderTable() {
    const q = (searchInput?.value || '').trim().toLowerCase();
    const st = statusFilter?.value || '';
    const all = getTrainings();

    const filtered = all.filter((t) => {
      const mQ = !q || t.title.toLowerCase().includes(q) || t.id.toLowerCase().includes(q) || (t.category || '').toLowerCase().includes(q);
      const mS = !st || t.status === st;
      return mQ && mS;
    });

    const countEl = document.getElementById('admin-table-count');
    if (countEl) countEl.textContent = `${filtered.length} data ditampilkan`;

    if (filtered.length === 0) {
      tbody.innerHTML = `<tr><td colspan="6" style="text-align:center;padding:32px;color:var(--color-text-muted);">Tidak ada data pelatihan yang sesuai dengan filter.</td></tr>`;
      return;
    }

    tbody.innerHTML = filtered
      .map(
        (t) => `
        <tr>
          <td class="mono" style="font-weight:600;color:var(--color-navy);">${escapeHTML(t.id)}</td>
          <td>
            <div style="font-weight:700;color:var(--color-navy);">${escapeHTML(t.title)}</div>
            <div class="text-muted" style="font-size:12.5px;">${escapeHTML(t.category)} · ${escapeHTML(formatRupiah(t.fee))}</div>
          </td>
          <td>
            <div>${escapeHTML(formatDateID(t.start_date))}</div>
            <div class="text-muted" style="font-size:12px;">${escapeHTML(MODE_LABELS[t.delivery_mode] || t.delivery_mode)}</div>
          </td>
          <td class="mono">${Number(t.registered) || 0} / ${Number(t.quota) || 0}</td>
          <td>${statusBadgeHTML(t.status)}</td>
          <td>
            <div class="table-actions">
              <button type="button" class="btn btn--outline btn--sm" data-edit-id="${escapeHTML(t.id)}" title="Edit">
                <span class="material-symbols-outlined" aria-hidden="true" style="font-size:17px;">edit</span>
                Edit
              </button>
              <button type="button" class="btn btn--danger-outline btn--sm" data-delete-id="${escapeHTML(t.id)}" title="Hapus">
                <span class="material-symbols-outlined" aria-hidden="true" style="font-size:17px;">delete</span>
                Hapus
              </button>
            </div>
          </td>
        </tr>
      `
      )
      .join('');

    tbody.querySelectorAll('[data-edit-id]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const target = getTrainings().find((x) => x.id === btn.getAttribute('data-edit-id'));
        if (target) populateForm(target);
      });
    });

    tbody.querySelectorAll('[data-delete-id]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const target = getTrainings().find((x) => x.id === btn.getAttribute('data-delete-id'));
        if (!target) return;
        pendingDeleteId = target.id;
        if (deleteTargetName) deleteTargetName.textContent = target.title;
        openModal('delete-confirm-modal');
      });
    });

    updateSidebarCounts();
  }

  form?.addEventListener('submit', (e) => {
    e.preventDefault();
    const title = document.getElementById('f-title').value.trim();
    const startDate = document.getElementById('f-start').value;
    const location = document.getElementById('f-location').value.trim();

    if (!title || !startDate || !location) {
      showToast('Mohon lengkapi judul, tanggal mulai, dan lokasi pelatihan.', 'error');
      return;
    }

    const list = getTrainings();
    const payload = {
      title,
      slug: slugify(title) + '-' + Date.now().toString().slice(-4),
      category: document.getElementById('f-category').value,
      status: document.getElementById('f-status').value,
      delivery_mode: document.getElementById('f-mode').value,
      start_date: startDate,
      end_date: document.getElementById('f-end').value || startDate,
      schedule_time: document.getElementById('f-time').value.trim() || '08.00 - 15.00 WITA',
      location,
      quota: Math.max(1, Number(document.getElementById('f-quota').value) || 30),
      fee: Math.max(0, Number(document.getElementById('f-fee').value) || 0),
      instructor: document.getElementById('f-instructor').value.trim() || '[Nama Instruktur Placeholder]',
      certificate_name: document.getElementById('f-certificate').value.trim() || '[Nama Sertifikat Placeholder]',
      summary: document.getElementById('f-summary').value.trim() || 'Ringkasan jadwal pelatihan dan sertifikasi.',
      description: document.getElementById('f-summary').value.trim() || 'Deskripsi lengkap jadwal pelatihan dan sertifikasi.',
      contact_info: document.getElementById('f-contact').value.trim() || '[Kontak Panitia Placeholder]',
      requirements: ['Persyaratan lengkap dapat dikonfirmasi kepada panitia pelatihan.'],
      is_featured: false
    };

    if (editingId) {
      const idx = list.findIndex((x) => x.id === editingId);
      if (idx !== -1) {
        list[idx] = { ...list[idx], ...payload, slug: list[idx].slug, image: list[idx].image };
        saveTrainings(list);
        showToast('Data pelatihan berhasil diperbarui.', 'success');
      }
    } else {
      const nextNum = list.length + 1;
      const newItem = {
        id: `TRN-${String(nextNum).padStart(3, '0')}`,
        registered: 0,
        image: 'assets/images/training-btcls.jpg',
        ...payload
      };
      list.unshift(newItem);
      saveTrainings(list);
      showToast('Data pelatihan baru berhasil ditambahkan.', 'success');
    }

    clearForm();
    renderTable();
  });

  cancelEditBtn?.addEventListener('click', clearForm);
  searchInput?.addEventListener('input', renderTable);
  statusFilter?.addEventListener('change', renderTable);

  confirmDeleteBtn?.addEventListener('click', () => {
    if (!pendingDeleteId) return;
    const next = getTrainings().filter((x) => x.id !== pendingDeleteId);
    saveTrainings(next);
    pendingDeleteId = null;
    closeModal('delete-confirm-modal');
    if (editingId && !next.find((x) => x.id === editingId)) clearForm();
    renderTable();
    showToast('Data pelatihan berhasil dihapus.', 'success');
  });

  resetDataBtn?.addEventListener('click', () => {
    resetTrainingsData();
    clearForm();
    renderTable();
    showToast('Data contoh berhasil dikembalikan ke kondisi awal.', 'success');
  });

  renderTable();

  // Check ?edit=ID query param
  const editParam = new URLSearchParams(window.location.search).get('edit');
  if (editParam) {
    const target = getTrainings().find((x) => x.id === editParam);
    if (target) populateForm(target);
  }
}

document.addEventListener('DOMContentLoaded', () => {
  initAdminSidebar();
  updateSidebarCounts();
  initAdminDashboard();
  initAdminTrainingsCRUD();
});
