(() => {
  const KEY = 'fdglm_saved';
  const read = () => { try { return JSON.parse(localStorage.getItem(KEY) || '[]'); } catch { return []; } };
  const write = (v) => { try { localStorage.setItem(KEY, JSON.stringify(v)); } catch {} };
  const HEART = '<svg class="ic" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8z"/></svg>';
  const naira = (n) => '₦' + Math.round(n).toLocaleString('en-NG');

  function syncSaved() {
    const s = read().map(String);
    document.querySelectorAll('[data-saved-count]').forEach(el => el.textContent = s.length || '');
    document.querySelectorAll('[data-save]').forEach(b => {
      const on = s.includes(b.dataset.save);
      b.classList.toggle('saved', on);
      b.setAttribute('aria-pressed', on ? 'true' : 'false');
      if (b.hasAttribute('data-save-label')) b.innerHTML = HEART + (on ? 'Saved' : 'Save');
    });
  }
  document.addEventListener('click', (e) => {
    const b = e.target.closest('[data-save]');
    if (!b) return;
    e.preventDefault();
    let s = read().map(String); const id = b.dataset.save;
    s = s.includes(id) ? s.filter(x => x !== id) : [...s, id];
    write(s); syncSaved();
    if (document.querySelector('[data-saved-list]') && !s.includes(id)) b.closest('.card')?.remove(), emptyCheck();
  });
  syncSaved();

  // transparent header over the home hero turns solid on scroll
  const hdr = document.querySelector('[data-header]');
  if (hdr && document.body.classList.contains('is-home')) {
    const onScroll = () => hdr.classList.toggle('solid', window.scrollY > 40 || document.body.classList.contains('nav-open'));
    window.addEventListener('scroll', onScroll, { passive: true }); onScroll();
    document.querySelector('.menu-btn')?.addEventListener('click', () => setTimeout(onScroll, 0));
  }

  // saved page
  const list = document.querySelector('[data-saved-list]');
  const emptyCheck = () => { const e = document.querySelector('[data-saved-empty]'); if (e) e.hidden = !!(list && list.children.length); };
  if (list) {
    const ids = read();
    if (!ids.length) emptyCheck();
    else fetch('/saved/list?ids=' + ids.join(',')).then(r => r.text()).then(h => { list.innerHTML = h; syncSaved(); emptyCheck(); });
  }

  // gallery + lightbox
  const g = document.querySelector('[data-gallery]');
  if (g) {
    const imgs = JSON.parse(g.dataset.gallery); let i = 0;
    const main = g.querySelector('[data-main]'), idx = g.querySelector('[data-idx]');
    const lb = document.querySelector('[data-lightbox]'), lbImg = lb.querySelector('[data-lb-img]');
    const show = (n) => {
      i = (n + imgs.length) % imgs.length; main.src = imgs[i]; main.parentElement.style.setProperty('--bg', `url('${imgs[i]}')`); idx.textContent = i + 1; lbImg.src = imgs[i];
      g.querySelectorAll('[data-thumb]').forEach(t => t.classList.toggle('active', +t.dataset.thumb === i));
    };
    g.querySelector('[data-prev]')?.addEventListener('click', () => show(i - 1));
    g.querySelector('[data-next]')?.addEventListener('click', () => show(i + 1));
    g.querySelectorAll('[data-thumb]').forEach(t => t.addEventListener('click', () => show(+t.dataset.thumb)));
    const open = () => { lbImg.src = imgs[i]; lb.hidden = false; document.body.style.overflow = 'hidden'; };
    const close = () => { lb.hidden = true; document.body.style.overflow = ''; };
    main.addEventListener('click', open); g.querySelector('[data-zoom]').addEventListener('click', open);
    lb.querySelector('[data-lb-close]').addEventListener('click', close);
    lb.querySelector('[data-lb-prev]').addEventListener('click', () => show(i - 1));
    lb.querySelector('[data-lb-next]').addEventListener('click', () => show(i + 1));
    lb.addEventListener('click', (e) => { if (e.target === lb) close(); });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'ArrowLeft') show(i - 1); else if (e.key === 'ArrowRight') show(i + 1); else if (e.key === 'Escape') close();
    });
    let x0 = null;
    g.addEventListener('touchstart', e => x0 = e.touches[0].clientX, { passive: true });
    g.addEventListener('touchend', e => { if (x0 === null) return; const d = e.changedTouches[0].clientX - x0; if (Math.abs(d) > 40) show(i + (d < 0 ? 1 : -1)); x0 = null; });
    if (imgs.length < 2) lb.querySelectorAll('.g-nav').forEach(b => b.hidden = true);
  }

  // payment estimator
  const c = document.querySelector('[data-calc]');
  if (c) {
    const price = +c.dataset.price, d = c.querySelector('[data-down]'), m = c.querySelector('[data-months]');
    const upd = () => {
      const down = price * d.value / 100;
      c.querySelector('[data-down-out]').textContent = d.value + '% (' + naira(down) + ')';
      c.querySelector('[data-months-out]').textContent = m.value + ' months';
      c.querySelector('[data-monthly]').textContent = naira((price - down) / m.value);
    };
    d.addEventListener('input', upd); m.addEventListener('input', upd); upd();
  }

  // share
  document.querySelectorAll('[data-share]').forEach(b => b.addEventListener('click', async () => {
    const data = { title: b.dataset.title, url: location.href };
    if (navigator.share) { try { await navigator.share(data); } catch {} }
    else { try { await navigator.clipboard.writeText(location.href); b.lastChild.textContent = 'Link copied'; } catch {} }
  }));

  // contact tabs
  const tabs = document.querySelector('[data-tabs]');
  if (tabs) {
    const sel = (name) => {
      tabs.querySelectorAll('[data-tab]').forEach(t => t.classList.toggle('active', t.dataset.tab === name));
      document.querySelectorAll('[data-pane]').forEach(p => p.hidden = p.dataset.pane !== name);
    };
    tabs.querySelectorAll('[data-tab]').forEach(t => t.addEventListener('click', () => sel(t.dataset.tab)));
    if (location.hash === '#inspection') sel('inspection');
  }
})();
