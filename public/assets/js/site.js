/* Mathi School of Dance — public site */
const nav = document.getElementById('nav');

/* ======================= Home hero: a still picture; the nav turns solid once you scroll past it ======================= */
(() => {
  const hero = document.getElementById('hero');
  if (!hero) return;
  const onScroll = () => nav.classList.toggle('solid', window.scrollY > hero.offsetHeight - 90);
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
})();

/* ======================= Shared page behaviour ======================= */
(() => {
  /* ---- Parallax ---- */
  const pEls = [...document.querySelectorAll('.parallax')];
  function parallax() {
    const vh = window.innerHeight;
    pEls.forEach(el => {
      const r = el.parentElement.getBoundingClientRect();
      if (r.bottom < 0 || r.top > vh) return;
      const c = (r.top + r.height / 2 - vh / 2);
      el.style.transform = `translateY(${-c * (+el.dataset.speed)}px)`;
    });
  }
  if (pEls.length) { window.addEventListener('scroll', parallax, { passive: true }); parallax(); }

  /* ---- Reveal on scroll ---- */
  const io = new IntersectionObserver(entries => {
    entries.forEach(en => { if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); } });
  }, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' });
  document.querySelectorAll('.reveal, .frame-img').forEach(el => io.observe(el));

  /* ---- Mobile nav ---- */
  const burger = document.getElementById('burger');
  burger.addEventListener('click', () => {
    const open = nav.classList.toggle('open');
    burger.setAttribute('aria-expanded', open ? 'true' : 'false');
    document.body.classList.toggle('menu-open', open);
  });
  document.querySelectorAll('.nav-links a').forEach(a => a.addEventListener('click', () => {
    nav.classList.remove('open');
    burger.setAttribute('aria-expanded', 'false');
    document.body.classList.remove('menu-open');
  }));

  /* ---- Lightbox: every [data-lightbox] container is a group of .g[data-full] items ---- */
  const lb = document.getElementById('lightbox');
  const lbImg = lb.querySelector('img'), lbCap = lb.querySelector('figcaption');
  let group = [], idx = 0;
  function show(i) {
    idx = (i + group.length) % group.length;
    const g = group[idx], im = g.querySelector('img');
    lbImg.src = g.dataset.full || im.src;
    lbImg.alt = im ? im.alt : '';
    lbCap.textContent = g.dataset.cap || '';
  }
  function open(items, i) {
    group = items; show(i);
    lb.classList.toggle('single', items.length < 2);
    lb.classList.add('open');
    document.body.style.overflow = 'hidden';
  }
  function close() { lb.classList.remove('open'); document.body.style.overflow = ''; }
  document.querySelectorAll('[data-lightbox]').forEach(box => {
    const all = [...box.querySelectorAll('.g')];
    const list = () => (box._items ? box._items() : all);   // the gallery reel shows only the chosen tab
    all.forEach(g => {
      g.setAttribute('tabindex', '0');
      g.setAttribute('role', 'button');
      g.addEventListener('click', () => open(list(), list().indexOf(g)));
      g.addEventListener('keydown', e => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); open(list(), list().indexOf(g)); } });
    });
  });
  lb.addEventListener('click', e => { if (e.target === lb || e.target.closest('.lb-close')) close(); });
  lb.querySelector('.lb-prev').addEventListener('click', e => { e.stopPropagation(); show(idx - 1); });
  lb.querySelector('.lb-next').addEventListener('click', e => { e.stopPropagation(); show(idx + 1); });
  document.addEventListener('keydown', e => {
    if (!lb.classList.contains('open')) return;
    if (e.key === 'Escape') close();
    if (e.key === 'ArrowLeft') show(idx - 1);
    if (e.key === 'ArrowRight') show(idx + 1);
  });
  let sx = null;
  lb.addEventListener('touchstart', e => { sx = e.touches[0].clientX; }, { passive: true });
  lb.addEventListener('touchend', e => {
    if (sx === null) return;
    const dx = e.changedTouches[0].clientX - sx; sx = null;
    if (Math.abs(dx) > 50) show(idx + (dx < 0 ? 1 : -1));
  });

  /* ---- Class cards: open the style's overview and history (the link still works without JS) ---- */
  document.querySelectorAll("[data-course]").forEach(card => {
    const dlg = document.getElementById("course-" + card.dataset.course);
    if (!dlg) return;
    card.addEventListener("click", e => {
      if (e.metaKey || e.ctrlKey || e.shiftKey || e.button > 0) return;   // let new-tab clicks through
      e.preventDefault(); dlg.showModal(); dlg.scrollTop = 0; document.body.style.overflow = "hidden";
    });
    dlg.addEventListener("close", () => { document.body.style.overflow = ""; card.focus(); });
    dlg.querySelector("[data-course-close]").addEventListener("click", () => dlg.close());
    dlg.addEventListener("click", e => { if (e.target === dlg) dlg.close(); });
  });

  /* ---- Reviews: "Read more" on long quotes, and the write-a-review dialog ---- */
  document.querySelectorAll(".rv").forEach(card => {
    const body = card.querySelector(".rv-body"), more = card.querySelector(".rv-more");
    if (!body || !more) return;
    const check = () => { if (!card.classList.contains("open")) more.hidden = body.scrollHeight <= body.clientHeight + 2; };
    more.addEventListener("click", () => {
      const open = card.classList.toggle("open");
      more.firstChild.textContent = open ? "Show less " : "Read more ";
      more.setAttribute("aria-expanded", open);
    });
    check(); addEventListener("resize", check);
  });
  const rvm = document.getElementById("rvmodal");
  if (rvm) {
    let opener = null;
    const openRv = () => { opener = document.activeElement; rvm.showModal(); document.body.style.overflow = "hidden"; };
    rvm.addEventListener("close", () => { document.body.style.overflow = ""; if (opener) opener.focus(); });
    document.querySelectorAll("[data-review-open]").forEach(b => b.addEventListener("click", openRv));
    rvm.querySelector("[data-review-close]").addEventListener("click", () => rvm.close());
    rvm.addEventListener("click", e => { if (e.target === rvm) rvm.close(); });
    if (rvm.hasAttribute("data-open")) { openRv(); const bad = rvm.querySelector(".ferr"); if (bad) bad.closest("label, fieldset")?.querySelector("input, textarea, select")?.focus(); }
  }

  /* ---- Home gallery reel: two endless rows drifting in opposite directions (top left, bottom right).
         Each row repeats its photos so it never runs out. Drag (mouse, touch, pen) with inertia,
         trackpad / shift+wheel, arrow buttons and arrow keys move both rows together.
         Rows move only with translate3d, written straight to the element each frame. ---- */
  document.querySelectorAll('[data-reel]').forEach(reel => {
    const view = reel.querySelector('.reel-view'), track = reel.querySelector('.reel-track');
    const rows = [...reel.querySelectorAll('[data-row]')];
    const pool = [...reel.querySelectorAll('[data-reel-pool] .reel-card')];
    const prev = reel.querySelector('[data-reel-go="-1"]'), next = reel.querySelector('[data-reel-go="1"]');
    const tabs = [...reel.querySelectorAll('[role="tab"]')];
    const reduce = matchMedia('(prefers-reduced-motion: reduce)');
    let shown = [];                        // cards in the current tab, in gallery order
    reel._items = () => shown;             // the lightbox steps through these
    const R = rows.map(el => ({ el, set: [], w: 0, o: 0 }));   // o = offset, w = width of one set
    const DIRS = [-1, 1];                  // auto-drift: top row left, bottom row right

    const wrap = r => (r.w ? (((r.o % r.w) + r.w) % r.w) - r.w : 0);
    const apply = () => R.forEach(r => { r.el.style.transform = `translate3d(${wrap(r).toFixed(2)}px,0,0)`; });
    const moveAll = d => { R.forEach(r => { r.o += d; }); apply(); };

    /* fill each row with its photos, then enough copies to cover the view on both sides */
    function layout() {
      const vw = view.clientWidth;
      R.forEach(r => {
        r.el.querySelectorAll('[data-clone]').forEach(c => c.remove());
        if (!r.set.length) { r.w = 0; return; }
        const gap = parseFloat(getComputedStyle(r.el).columnGap) || 0;
        r.w = r.set.reduce((s, c) => s + c.offsetWidth + gap, 0);
        const copies = Math.ceil((vw + r.w) / r.w);
        for (let k = 0; k < copies; k++) r.set.forEach(c => {
          const cl = c.cloneNode(true);
          cl.setAttribute('data-clone', ''); cl.setAttribute('aria-hidden', 'true'); cl.tabIndex = -1; cl.removeAttribute('role');
          cl.addEventListener('click', () => c.click());       // a copy opens the original photo
          r.el.appendChild(cl);
        });
      });
      apply();
    }
    function fill(cat) {
      shown = pool.filter(c => !cat || c.dataset.cat === cat);
      R.forEach(r => { r.set = []; r.el.replaceChildren(); });
      shown.forEach((c, i) => { R[i % 2].set.push(c); R[i % 2].el.appendChild(c); });
      // start lined up with the heading above, the second row half a photo further in (brick pattern)
      const head = reel.closest('section')?.querySelector('.wrap');
      const pad = head ? head.getBoundingClientRect().left - view.getBoundingClientRect().left : 0;
      const half = shown.length ? (shown[0].offsetWidth + (parseFloat(getComputedStyle(rows[0]).columnGap) || 0)) / 2 : 0;
      stop(); R.forEach((r, i) => { r.o = pad + i * half; }); layout();
    }

    let raf = 0, mode = '';                 // '', 'inertia' or 'glide'
    const stop = () => { cancelAnimationFrame(raf); mode = ''; };

    /* arrows and keys: glide both rows by 80% of the view, easeOutCubic over 600ms */
    function glideBy(delta) {
      stop();
      if (reduce.matches) { moveAll(delta); return; }
      const t0 = performance.now(); let done = 0; mode = 'glide';
      const step = now => {
        const t = Math.min(1, (now - t0) / 600), want = delta * (1 - Math.pow(1 - t, 3));
        moveAll(want - done); done = want;
        if (t < 1) raf = requestAnimationFrame(step); else mode = '';
      };
      raf = requestAnimationFrame(step);
    }
    const page = d => glideBy(-d * view.clientWidth * 0.8);
    prev.addEventListener('click', () => page(-1));
    next.addEventListener('click', () => page(1));
    view.addEventListener('keydown', e => {
      if (e.target !== view) return;
      if (e.key === 'ArrowLeft') { e.preventDefault(); page(-1); }
      if (e.key === 'ArrowRight') { e.preventDefault(); page(1); }
    });

    /* fling: keep moving after release and slow down with friction */
    function coast(v) {
      stop(); if (reduce.matches) return; mode = 'inertia';
      const step = () => {
        v *= 0.94; moveAll(v);
        if (Math.abs(v) > 0.05) raf = requestAnimationFrame(step); else mode = '';
      };
      raf = requestAnimationFrame(step);
    }

    /* drag: both rows follow the pointer 1:1 */
    let down = null, moved = false, samples = [], lastX = 0;
    view.addEventListener('pointerdown', e => {
      if (e.button !== 0 || e.target.closest('.reel-btn')) return;
      stop(); down = { id: e.pointerId, px: e.clientX, py: e.clientY }; moved = false; lastX = e.clientX;
      samples = [{ t: e.timeStamp, x: e.clientX }];
    });
    view.addEventListener('pointermove', e => {
      if (!down || e.pointerId !== down.id) return;
      const dx = e.clientX - down.px;
      if (!moved) {
        if (Math.abs(dx) < 5) return;
        if (e.pointerType !== 'mouse' && Math.abs(e.clientY - down.py) > Math.abs(dx)) { down = null; return; } // vertical swipe: let the page scroll
        moved = true; view.setPointerCapture(e.pointerId); view.classList.add('dragging');
      }
      moveAll(e.clientX - lastX); lastX = e.clientX;
      samples.push({ t: e.timeStamp, x: e.clientX });
      while (samples.length > 2 && e.timeStamp - samples[0].t > 80) samples.shift();
    });
    const release = e => {
      if (!down || e.pointerId !== down.id) return;
      down = null; view.classList.remove('dragging');
      if (!moved) return;
      const a = samples[0], b = samples[samples.length - 1];
      coast(b.t > a.t ? (b.x - a.x) / (b.t - a.t) * 16.7 : 0);   // px per frame
    };
    view.addEventListener('pointerup', release);
    view.addEventListener('pointercancel', release);
    // a click that ends a drag must not open the photo
    view.addEventListener('click', e => { if (moved) { e.stopPropagation(); e.preventDefault(); moved = false; } }, true);

    /* trackpad sideways scrolling, or shift + mouse wheel */
    view.addEventListener('wheel', e => {
      const d = Math.abs(e.deltaX) > Math.abs(e.deltaY) ? e.deltaX : e.shiftKey ? e.deltaY : 0;
      if (!d) return;
      e.preventDefault(); stop(); moveAll(-d);
    }, { passive: false });

    /* keep a keyboard-focused photo in view (the browser would otherwise scroll the clipped view) */
    view.addEventListener('scroll', () => { view.scrollLeft = 0; });
    view.addEventListener('focusin', e => {
      const card = e.target.closest('.reel-card'); if (!card) return;
      view.scrollLeft = 0;
      const vr = view.getBoundingClientRect(), cr = card.getBoundingClientRect(), pad = 60;
      if (cr.left < vr.left + pad) glideBy(vr.left + pad - cr.left);
      else if (cr.right > vr.right - pad) glideBy(-(cr.right - vr.right + pad));
    });

    /* tabs: fade + slide the new set in */
    tabs.forEach(tab => tab.addEventListener('click', () => {
      if (tab.getAttribute('aria-selected') === 'true') return;
      tabs.forEach(t => t.setAttribute('aria-selected', t === tab));
      if (reduce.matches) { fill(tab.dataset.cat); return; }
      track.classList.add('swap');
      setTimeout(() => { fill(tab.dataset.cat); requestAnimationFrame(() => track.classList.remove('swap')); }, 250);
    }));

    /* auto-drift, slower under the mouse or when the visitor asks for less motion;
       pauses while dragging, using arrows/keys/tabs, with a photo open, or off-screen */
    let hover = false, visible = false, resumeAt = 0, last = 0, running = false;
    const SPEED = () => (innerWidth < 768 ? 28 : 40) * (reduce.matches ? 0.5 : 1) * (hover ? 0.25 : 1);   // px per second
    const hold = (ms = 3000) => { resumeAt = performance.now() + ms; };
    // someone moving through the photos with the keyboard (a clicked tab or arrow keeps focus, so ignore those)
    const kbFocus = () => { const a = document.activeElement; return !!a && view.contains(a) && !a.closest('.reel-btn') && a.matches(':focus-visible'); };
    const lbOpen = () => document.getElementById('lightbox')?.classList.contains('open');
    view.addEventListener('pointerenter', e => { if (e.pointerType === 'mouse') hover = true; });
    view.addEventListener('pointerleave', e => { if (e.pointerType === 'mouse') hover = false; });
    ['pointerdown', 'wheel', 'keydown'].forEach(t => view.addEventListener(t, () => hold(), { passive: true }));
    [prev, next, ...tabs].forEach(b => b.addEventListener('click', () => hold(4000)));
    function drift(now) {
      const dt = last ? Math.min(64, now - last) / 1000 : 0; last = now;
      const busy = down || mode || now < resumeAt || kbFocus() || lbOpen() || track.classList.contains('swap');
      if (!busy) { const s = SPEED() * dt; R.forEach((r, i) => { r.o += DIRS[i] * s; }); apply(); }
      if (visible && !document.hidden) requestAnimationFrame(drift); else { last = 0; running = false; }
    }
    const startDrift = () => { if (visible && !document.hidden && !running) { running = true; requestAnimationFrame(drift); } };
    new IntersectionObserver(es => { visible = es[0].isIntersecting; startDrift(); }, { threshold: 0.15 }).observe(view);
    document.addEventListener('visibilitychange', startDrift);

    let rw = 0;
    addEventListener('resize', () => { if (view.clientWidth !== rw) { rw = view.clientWidth; layout(); } });
    fill(''); rw = view.clientWidth; hold(1500);   // card widths come from CSS, so late images never shift the layout
  });


  /* ---- Performance video: silent background loop + full video in a viewer ---- */
  const loop = document.querySelector('[data-loop]');
  if (loop) {
    if (matchMedia('(prefers-reduced-motion: reduce)').matches) { loop.removeAttribute('autoplay'); loop.setAttribute('data-still', ''); loop.pause(); }
    else if ('IntersectionObserver' in window) {
      // only play while it's on screen (saves battery and data)
      new IntersectionObserver(([e]) => { if (e.isIntersecting) loop.play().catch(() => {}); else loop.pause(); }).observe(loop);
    }
  }
  const vm = document.getElementById('vmodal');
  if (vm) {
    const v = vm.querySelector('video'), closeBtn = vm.querySelector('.vm-close');
    let opener = null;
    const openVideo = btn => {
      opener = btn;
      if (v.getAttribute('src') !== btn.dataset.video) { v.src = btn.dataset.video; v.poster = btn.dataset.poster || ''; }
      vm.classList.add('open'); document.body.style.overflow = 'hidden';
      if (loop) loop.pause();
      v.play().catch(() => {});
      closeBtn.focus();
    };
    const closeVideo = () => {
      if (!vm.classList.contains('open')) return;
      v.pause(); vm.classList.remove('open'); document.body.style.overflow = '';
      if (loop && !loop.hasAttribute('data-still')) loop.play().catch(() => {});
      if (opener) opener.focus();
    };
    document.querySelectorAll('[data-video]').forEach(b => b.addEventListener('click', () => openVideo(b)));
    vm.addEventListener('click', e => { if (e.target === vm || e.target.closest('.vm-close')) closeVideo(); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeVideo(); });
  }

  /* ---- Scroll to the enquiry form after a submit ---- */
  if (location.hash === '#enquire') {
    const t = document.getElementById('enquire');
    if (t) setTimeout(() => t.scrollIntoView(), 50);
  }
})();

/* ---------- Registration form: highlight the guardian field for under-18s ---------- */
(() => {
  const dob = document.querySelector('[data-dob]');
  const box = document.querySelector('[data-guardian]');
  if (!dob || !box) return;
  const input = box.querySelector('input');
  const update = () => {
    let minor = false;
    if (dob.value) {
      const b = new Date(dob.value + 'T00:00:00'), t = new Date();
      let age = t.getFullYear() - b.getFullYear();
      if (t.getMonth() < b.getMonth() || (t.getMonth() === b.getMonth() && t.getDate() < b.getDate())) age--;
      minor = age < 18;
    }
    box.classList.toggle('need', minor);
    input.required = minor;
  };
  dob.addEventListener('change', update);
  dob.addEventListener('input', update);
  update();
})();
