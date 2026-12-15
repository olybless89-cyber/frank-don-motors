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

  // body-type slider: snap scroll + autoplay with progress, pause on hover/focus/touch
  const slider = document.querySelector('[data-slider]');
  if (slider) {
    const section = slider.closest('section'), track = slider.querySelector('[data-track]');
    const slides = [...track.querySelectorAll('[data-slide]')], dots = [...section.querySelectorAll('[data-dot]')];
    const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const DUR = 6000; let idx = 0, timer = null, paused = false;
    section.style.setProperty('--dur', DUR + 'ms');
    const setActive = (n) => {
      idx = n;
      slides.forEach((s, k) => s.classList.toggle('is-active', k === n));
      dots.forEach((d, k) => { d.classList.toggle('is-done', k < n); d.classList.remove('is-active'); });
      void dots[n].offsetWidth; dots[n].classList.add('is-active');
      schedule();
    };
    const go = (n) => {
      n = (n + slides.length) % slides.length;
      const pad = parseFloat(getComputedStyle(track).scrollPaddingLeft) || 0;
      track.scrollTo({ left: slides[n].offsetLeft - pad, behavior: reduce ? 'auto' : 'smooth' });
      setActive(n);
    };
    const schedule = () => { clearTimeout(timer); if (!reduce && !paused) timer = setTimeout(() => go(idx + 1), DUR); };
    section.querySelector('[data-slide-prev]')?.addEventListener('click', () => go(idx - 1));
    section.querySelector('[data-slide-next]')?.addEventListener('click', () => go(idx + 1));
    dots.forEach((d, k) => d.addEventListener('click', () => go(k)));
    const pause = (p) => { paused = p; section.classList.toggle('is-paused', p); p ? clearTimeout(timer) : schedule(); };
    slider.addEventListener('mouseenter', () => pause(true));
    slider.addEventListener('mouseleave', () => pause(false));
    slider.addEventListener('focusin', () => pause(true));
    slider.addEventListener('focusout', () => pause(false));
    track.addEventListener('keydown', (e) => { if (e.key === 'ArrowRight') { e.preventDefault(); go(idx + 1); } if (e.key === 'ArrowLeft') { e.preventDefault(); go(idx - 1); } });
    // sync when the user swipes/scrolls manually
    let st;
    track.addEventListener('scroll', () => {
      clearTimeout(st);
      st = setTimeout(() => {
        const pad = parseFloat(getComputedStyle(track).scrollPaddingLeft) || 0;
        let best = 0, dist = Infinity;
        slides.forEach((s, k) => { const d = Math.abs(s.offsetLeft - pad - track.scrollLeft); if (d < dist) { dist = d; best = k; } });
        if (best !== idx) setActive(best);
      }, 120);
    }, { passive: true });
    // only run autoplay while visible
    new IntersectionObserver(([en]) => { if (en.isIntersecting) { if (!paused) schedule(); } else clearTimeout(timer); }, { threshold: .3 }).observe(slider);
    setActive(0);
  }

  // gallery viewer (photos, uploaded videos, YouTube/TikTok/Instagram/Facebook)
  const gModal = document.querySelector('[data-g-modal]');
  if (gModal) {
    const stage = gModal.querySelector('[data-g-stage]'), info = gModal.querySelector('[data-g-info]');
    const esc = (t) => String(t ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    const WA = '<svg class="ic" width="18" height="18" viewBox="0 0 32 32" fill="currentColor" aria-hidden="true"><path d="M16 3C9 3 3.3 8.6 3.3 15.6c0 2.2.6 4.4 1.7 6.3L3 29l7.3-1.9c1.8 1 3.8 1.5 5.8 1.5 7 0 12.7-5.6 12.7-12.6S23 3 16 3zm5.8 15.2c-.3-.2-1.9-.9-2.2-1s-.5-.2-.7.2-.8 1-1 1.2-.4.2-.7.1c-.3-.2-1.3-.5-2.5-1.5-.9-.8-1.6-1.9-1.7-2.2s0-.5.1-.6l.5-.6c.2-.2.2-.3.3-.6.1-.2 0-.4 0-.6l-1-2.4c-.3-.6-.5-.5-.7-.5h-.6c-.2 0-.6.1-.9.4s-1.2 1.1-1.2 2.7 1.2 3.1 1.4 3.4c.2.2 2.4 3.6 5.7 5 .8.3 1.4.5 1.9.7.8.2 1.5.2 2.1.1.6-.1 1.9-.8 2.2-1.5s.3-1.4.2-1.5c-.1-.2-.3-.3-.6-.4z"/></svg>';
    let items = [], idx = 0;
    const waNumber = (document.querySelector('.wa-float')?.getAttribute('href') || '').split('?')[0];
    const show = (n) => {
      idx = (n + items.length) % items.length;
      const it = items[idx];
      stage.innerHTML = '';
      if (it.kind === 'image') stage.innerHTML = `<img src="${esc(it.url)}" alt="${esc(it.title || 'Gallery photo')}">`;
      else if (it.kind === 'video') stage.innerHTML = `<video src="${esc(it.url)}" ${it.poster ? `poster="${esc(it.poster)}"` : ''} controls autoplay playsinline></video>`;
      else stage.innerHTML = `<iframe src="${esc(it.embed)}" class="${/youtube|facebook/.test(it.embed) ? 'wide' : ''}" allow="autoplay; encrypted-media; picture-in-picture; fullscreen" allowfullscreen title="${esc(it.title || 'Video')}"></iframe>`;
      const car = it.car;
      const enquire = waNumber + '?text=' + encodeURIComponent('Hello FDGLM, I saw this in your gallery and I am interested: ' + (it.title || '') + ' ' + location.href);
      info.innerHTML = `<div><h3>${esc(it.title || (car ? car.title : ''))}</h3>${it.caption ? `<p>${esc(it.caption)}</p>` : ''}${car ? `<p><b style="color:#FFD45A">${esc(car.price)}</b></p>` : ''}<span class="g-pos">${idx + 1} of ${items.length}</span></div>
        <div class="g-actions">${car ? `<a class="btn btn-buy" href="${esc(car.buy)}" target="_blank" rel="noopener">${WA}Buy on WhatsApp</a><a class="btn btn-ghost" href="/cars/${esc(car.slug)}">View car</a>` : `<a class="btn btn-buy" href="${esc(enquire)}" target="_blank" rel="noopener">${WA}Enquire on WhatsApp</a>`}</div>`;
      gModal.querySelectorAll('.g-nav').forEach(b => b.hidden = items.length < 2);
    };
    const close = () => { stage.innerHTML = ''; gModal.hidden = true; document.body.style.overflow = ''; };
    document.querySelectorAll('[data-gallery-grid]').forEach(grid => {
      const data = JSON.parse(grid.dataset.galleryGrid || '[]');
      grid.querySelectorAll('[data-open]').forEach(btn => btn.addEventListener('click', () => {
        items = data; gModal.hidden = false; document.body.style.overflow = 'hidden'; show(+btn.dataset.open);
        gModal.querySelector('[data-g-close]').focus();
      }));
    });
    gModal.querySelector('[data-g-close]').addEventListener('click', close);
    gModal.querySelector('[data-g-prev]').addEventListener('click', () => show(idx - 1));
    gModal.querySelector('[data-g-next]').addEventListener('click', () => show(idx + 1));
    gModal.addEventListener('click', (e) => { if (e.target === gModal || e.target === stage) close(); });
    document.addEventListener('keydown', (e) => {
      if (gModal.hidden) return;
      if (e.key === 'Escape') close(); else if (e.key === 'ArrowRight') show(idx + 1); else if (e.key === 'ArrowLeft') show(idx - 1);
    });
    let x0 = null;
    stage.addEventListener('touchstart', e => x0 = e.touches[0].clientX, { passive: true });
    stage.addEventListener('touchend', e => { if (x0 === null) return; const d = e.changedTouches[0].clientX - x0; if (Math.abs(d) > 50 && items[idx].kind === 'image') show(idx + (d < 0 ? 1 : -1)); x0 = null; });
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
