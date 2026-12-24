/* =========================================================
   CONTENT MODULE — Berita, Pengumuman, Program, Fasilitas
   ========================================================= */

function renderHomeNews() {
  const el = document.getElementById('home-news-grid');
  if (!el) return;
  el.innerHTML = DEFAULT_NEWS.slice(0, 3)
    .map(
      (n) => `
      <article class="card card--hover">
        <div class="card__media">
          <img src="${escapeHTML(n.image)}" alt="${escapeHTML(n.title)}" loading="lazy">
          <div class="card__media-badge">
            <span class="badge badge--neutral">${escapeHTML(n.category)}</span>
          </div>
        </div>
        <div class="card__body">
          <div class="mono text-muted" style="font-size:12px;">${escapeHTML(formatDateID(n.date))}</div>
          <h3 class="card__title"><a href="berita.html?id=${encodeURIComponent(n.id)}">${escapeHTML(n.title)}</a></h3>
          <p class="card__desc">${escapeHTML(n.summary)}</p>
        </div>
        <div class="card__footer">
          <span class="text-muted" style="font-size:12.5px;">Berita Akademik</span>
          <a href="berita.html?id=${encodeURIComponent(n.id)}" class="btn btn--outline btn--sm">Baca Selengkapnya</a>
        </div>
      </article>
    `
    )
    .join('');
}

function renderHomeAnnouncements() {
  const el = document.getElementById('home-announcements-list');
  if (!el) return;
  el.innerHTML = DEFAULT_ANNOUNCEMENTS.slice(0, 3)
    .map(
      (a) => `
      <article class="announcement-item">
        <div>
          <div class="announcement-item__top">
            ${a.priority === 'penting'
              ? '<span class="badge badge--important badge--dot">Penting</span>'
              : '<span class="badge badge--neutral">Informasi</span>'}
            <span class="mono text-muted" style="font-size:12.5px;">${escapeHTML(formatDateID(a.date))}</span>
          </div>
          <h3 class="card__title" style="font-size:16px;">${escapeHTML(a.title)}</h3>
          <p class="card__desc mt-2">${escapeHTML(a.summary)}</p>
        </div>
        <a href="pengumuman.html?id=${encodeURIComponent(a.id)}" class="btn btn--outline btn--sm">Lihat Detail</a>
      </article>
    `
    )
    .join('');
}

function initNewsPage() {
  const grid = document.getElementById('news-grid');
  if (!grid) return;

  const searchInput = document.getElementById('news-search');
  const categorySelect = document.getElementById('news-category');
  const emptyBox = document.getElementById('news-empty');

  function render() {
    const q = (searchInput?.value || '').trim().toLowerCase();
    const cat = categorySelect?.value || '';
    const filtered = DEFAULT_NEWS.filter((n) => {
      const mQ = !q || n.title.toLowerCase().includes(q) || n.summary.toLowerCase().includes(q);
      const mC = !cat || n.category === cat;
      return mQ && mC;
    });

    if (filtered.length === 0) {
      grid.innerHTML = '';
      emptyBox?.classList.remove('hidden');
      return;
    }
    emptyBox?.classList.add('hidden');
    grid.innerHTML = filtered
      .map(
        (n) => `
        <article class="card card--hover">
          <div class="card__media">
            <img src="${escapeHTML(n.image)}" alt="${escapeHTML(n.title)}" loading="lazy">
            <div class="card__media-badge">
              <span class="badge badge--neutral">${escapeHTML(n.category)}</span>
            </div>
          </div>
          <div class="card__body">
            <div class="mono text-muted" style="font-size:12px;">${escapeHTML(formatDateID(n.date))}</div>
            <h3 class="card__title">${escapeHTML(n.title)}</h3>
            <p class="card__desc">${escapeHTML(n.summary)}</p>
          </div>
          <div class="card__footer">
            <span class="text-muted" style="font-size:12.5px;">Kategori: ${escapeHTML(n.category)}</span>
            <button type="button" class="btn btn--primary btn--sm" data-read-news="${escapeHTML(n.id)}">Baca Artikel</button>
          </div>
        </article>
      `
      )
      .join('');

    grid.querySelectorAll('[data-read-news]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const item = DEFAULT_NEWS.find((x) => x.id === btn.getAttribute('data-read-news'));
        if (!item) return;
        document.getElementById('news-modal-title').textContent = item.title;
        document.getElementById('news-modal-meta').textContent = `${item.category} · ${formatDateID(item.date)}`;
        document.getElementById('news-modal-img').src = item.image;
        document.getElementById('news-modal-img').alt = item.title;
        document.getElementById('news-modal-content').textContent = item.content;
        openModal('news-detail-modal');
      });
    });
  }

  searchInput?.addEventListener('input', render);
  categorySelect?.addEventListener('change', render);
  render();

  const id = new URLSearchParams(window.location.search).get('id');
  if (id) {
    const item = DEFAULT_NEWS.find((x) => x.id === id);
    if (item) {
      document.getElementById('news-modal-title').textContent = item.title;
      document.getElementById('news-modal-meta').textContent = `${item.category} · ${formatDateID(item.date)}`;
      document.getElementById('news-modal-img').src = item.image;
      document.getElementById('news-modal-content').textContent = item.content;
      openModal('news-detail-modal');
    }
  }
}

function initAnnouncementsPage() {
  const list = document.getElementById('announcements-list');
  if (!list) return;

  const searchInput = document.getElementById('ann-search');
  const prioritySelect = document.getElementById('ann-priority');
  const emptyBox = document.getElementById('ann-empty');

  function render() {
    const q = (searchInput?.value || '').trim().toLowerCase();
    const prio = prioritySelect?.value || '';
    const filtered = DEFAULT_ANNOUNCEMENTS.filter((a) => {
      const mQ = !q || a.title.toLowerCase().includes(q) || a.summary.toLowerCase().includes(q);
      const mP = !prio || a.priority === prio;
      return mQ && mP;
    });

    if (filtered.length === 0) {
      list.innerHTML = '';
      emptyBox?.classList.remove('hidden');
      return;
    }
    emptyBox?.classList.add('hidden');
    list.innerHTML = filtered
      .map(
        (a) => `
        <article class="announcement-item">
          <div>
            <div class="announcement-item__top">
              ${a.priority === 'penting'
                ? '<span class="badge badge--important badge--dot">Penting</span>'
                : '<span class="badge badge--neutral">Informasi</span>'}
              <span class="mono text-muted" style="font-size:12.5px;">${escapeHTML(formatDateID(a.date))}</span>
            </div>
            <h3 class="card__title" style="font-size:17px;">${escapeHTML(a.title)}</h3>
            <p class="card__desc mt-2">${escapeHTML(a.summary)}</p>
          </div>
          <button type="button" class="btn btn--primary btn--sm" data-read-ann="${escapeHTML(a.id)}">Baca Detail</button>
        </article>
      `
      )
      .join('');

    list.querySelectorAll('[data-read-ann]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const item = DEFAULT_ANNOUNCEMENTS.find((x) => x.id === btn.getAttribute('data-read-ann'));
        if (!item) return;
        document.getElementById('ann-modal-title').textContent = item.title;
        document.getElementById('ann-modal-meta').innerHTML = `${item.priority === 'penting' ? '<span class="badge badge--important badge--dot">Penting</span>' : '<span class="badge badge--neutral">Informasi</span>'} <span class="mono text-muted" style="font-size:12.5px;">${escapeHTML(formatDateID(item.date))}</span>`;
        document.getElementById('ann-modal-content').textContent = item.content;
        openModal('ann-detail-modal');
      });
    });
  }

  searchInput?.addEventListener('input', render);
  prioritySelect?.addEventListener('change', render);
  render();

  const id = new URLSearchParams(window.location.search).get('id');
  if (id) {
    const item = DEFAULT_ANNOUNCEMENTS.find((x) => x.id === id);
    if (item) {
      document.getElementById('ann-modal-title').textContent = item.title;
      document.getElementById('ann-modal-meta').innerHTML = `${item.priority === 'penting' ? '<span class="badge badge--important badge--dot">Penting</span>' : '<span class="badge badge--neutral">Informasi</span>'} <span class="mono text-muted" style="font-size:12.5px;">${escapeHTML(formatDateID(item.date))}</span>`;
      document.getElementById('ann-modal-content').textContent = item.content;
      openModal('ann-detail-modal');
    }
  }
}

document.addEventListener('DOMContentLoaded', () => {
  renderHomeNews();
  renderHomeAnnouncements();
  initNewsPage();
  initAnnouncementsPage();
});
