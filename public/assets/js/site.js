/* Mathi School of Dance — public site */
const nav = document.getElementById('nav');

/* ======================= Cinematic scroll sequence (home page) ======================= */
(() => {
  const seq = document.getElementById('sequence');
  if (!seq) return;
  const BASE = seq.dataset.frames.replace(/\/$/, '');
  const VER = seq.dataset.framesV ? '?v=' + seq.dataset.framesV : '';   // new frames get new URLs, so browsers never reuse old copies
  const FRAME_COUNT = 240;
  const stage = document.querySelector('.stage');
  const film = document.getElementById('film');
  const canvas = document.getElementById('frames');
  const ctx = canvas.getContext('2d');
  const heroTitle = document.getElementById('heroTitle');
  const dim = document.getElementById('dim'), shade = document.getElementById('shade');
  const outro_els = [...document.querySelectorAll('.side.outro')];
  const chapters = [...document.querySelectorAll('.chapter')];
  const rail = document.getElementById('rail');
  const railBtns = [...rail.querySelectorAll('button')];
  const fnum = document.getElementById('fnum');
  const prog = document.getElementById('prog');
  const counter = document.querySelector('.counter');

  /* ---------- Three frame sets: landscape for desktop, 3:4 for tablets, 9:16 for phones ---------- */
  const SETS = {
    desktop: { dir: BASE + '/desktop', steps: [12, 6, 3, 1] },
    tablet:  { dir: BASE + '/tablet',  steps: [12, 6, 3, 1] },
    mobile:  { dir: BASE + '/mobile',  steps: [12, 6, 3, 1] }
  };
  for (const k in SETS) Object.assign(SETS[k], { images: new Array(FRAME_COUNT), loaded: new Uint8Array(FRAME_COUNT), count: 0, started: false });
  // portrait screens: tall phones get the 9:16 set, squarer tablets the 3:4 set
  const pickSet = () => {
    const w = window.innerWidth, h = window.innerHeight;
    if (h <= w * 1.05) return 'desktop';
    return w / h > 0.66 ? 'tablet' : 'mobile';
  };
  let active = pickSet();

  const loaderEl = document.getElementById('loader');
  const loadBar = document.getElementById('loadBar');
  const loadPct = document.getElementById('loadPct');
  let revealed = false;
  const FIRST_PASS = Math.ceil(FRAME_COUNT / 12) + 1;

  function startLoading(name) {
    const S = SETS[name]; if (S.started) return; S.started = true;
    const order = [], seen = new Set();
    S.steps.forEach((step, n) => {
      for (let i = 0; i < FRAME_COUNT; i += step) if (!seen.has(i)) { seen.add(i); order.push(i); }
      if (n === 0) { seen.add(FRAME_COUNT - 1); order.push(FRAME_COUNT - 1); }
    });
    let cursor = 0;
    const next = () => {
      if (cursor >= order.length) return;
      const i = order[cursor++];
      const img = new Image();
      img.decoding = 'async';
      img.onload = () => { S.images[i] = img; S.loaded[i] = 1; S.count++; onLoad(name, i); next(); };
      img.onerror = next;
      img.src = `${S.dir}/frame_${String(i + 1).padStart(4, '0')}.jpg${VER}`;
    };
    for (let k = 0; k < 6; k++) next();
  }
  function onLoad(name, i) {
    if (name !== active) return;
    const S = SETS[name];
    if (!revealed) {
      const pct = Math.min(100, Math.round(S.count / FIRST_PASS * 100));
      loadBar.style.transform = `scaleX(${pct / 100})`;
      loadPct.textContent = `PREPARING THE STAGE · ${pct}%`;
      if (S.count >= FIRST_PASS) { revealed = true; loaderEl.classList.add('done'); }
    }
    if (Math.abs(i - Math.round(curFrame)) < 14) needsDraw = true;
  }
  startLoading(active);
  setTimeout(() => { if (!revealed) { revealed = true; loaderEl.classList.add('done'); } }, 9000);

  function nearestLoaded(i) {
    const L = SETS[active].loaded;
    if (L[i]) return i;
    for (let d = 1; d < FRAME_COUNT; d++) {
      if (i - d >= 0 && L[i - d]) return i - d;
      if (i + d < FRAME_COUNT && L[i + d]) return i + d;
    }
    return -1;
  }

  /* ---------- Canvas ---------- */
  let W = 0, H = 0, dpr = 1;
  function resize() {
    const set = pickSet();
    if (set !== active) { active = set; startLoading(set); needsDraw = true; }
    const w = stage.clientWidth, h = stage.clientHeight;
    const d = Math.min(window.devicePixelRatio || 1, 2);
    if (w === W && h === H && d === dpr) return;        // ignore mobile URL-bar jitter
    W = w; H = h; dpr = d;
    canvas.width = Math.round(W * dpr);
    canvas.height = Math.round(H * dpr);
    layoutArch();
    needsDraw = true;
  }

  function draw(frame, zoom) {
    const idx = nearestLoaded(frame);
    if (idx < 0) return;
    const img = SETS[active].images[idx];
    const cw = canvas.width, ch = canvas.height;
    const ir = img.naturalWidth / img.naturalHeight, cr = cw / ch;
    let dw, dh;
    if (cr > ir) { dw = cw; dh = cw / ir; } else { dh = ch; dw = ch * ir; }
    dw *= zoom; dh *= zoom;
    ctx.drawImage(img, (cw - dw) / 2, (ch - dh) / 2, dw, dh);
  }

  /* ---------- Layout ---------- */
  let A = { mobile: false };
  function layoutArch() { A = { mobile: W <= 820 }; }

  /* ---------- Timeline ---------- */
  const clamp = (v, a = 0, b = 1) => Math.min(b, Math.max(a, v));
  const ease = t => t < .5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2;
  const INTRO_END = 0.09, OUTRO_START = 0.86, OUTRO_END = 0.95;
  // scroll position -> video frame, so each chapter lands on the right shot
  const KEYS = [[0, 0], [0.12, 10], [0.33, 45], [0.505, 88], [0.665, 118], [0.85, 182], [1, 239]];
  function frameAt(p) {
    for (let k = 1; k < KEYS.length; k++) {
      if (p <= KEYS[k][0]) {
        const [p0, f0] = KEYS[k - 1], [p1, f1] = KEYS[k];
        return f0 + (f1 - f0) * ((p - p0) / (p1 - p0));
      }
    }
    return FRAME_COUNT - 1;
  }

  function sideAnim(els, show, enterFromCenter) {
    els.forEach(el => {
      const dir = el.classList.contains('l') ? -1 : 1;
      const mv = el.firstElementChild;
      const off = (1 - show) * (A.mobile ? 40 : W * 0.05);
      mv.style.transform = A.mobile ? `translateY(${dir * off}px)` : `translateX(${dir * off}px)`;
      mv.style.opacity = show;
      mv.style.filter = show < 1 ? `blur(${(1 - show) * 8}px)` : 'none';
      el.style.setProperty('--o', show);
      el.classList.toggle('on', show > .6);
    });
  }

  function render(p) {
    const intro = ease(clamp(p / INTRO_END));          // 0 = title showing, 1 = title gone
    const outro = ease(clamp((p - OUTRO_START) / (OUTRO_END - OUTRO_START)));
    const m = intro * (1 - outro);

    heroTitle.style.opacity = 1 - intro;
    heroTitle.style.transform = `translateY(${-intro * 60}px) scale(${1 + intro * 0.06})`;
    heroTitle.style.filter = intro > 0 ? `blur(${intro * 6}px)` : 'none';
    dim.style.opacity = 0.42 * (1 - intro);
    shade.style.opacity = outro;
    sideAnim(outro_els, outro, true);

    // chapters
    chapters.forEach(el => {
      const s = +el.dataset.start, e = +el.dataset.end, dir = +el.dataset.dir, fade = 0.04;
      let o = (p >= s && p <= e) ? Math.min(1, (p - s) / fade, (e - p) / fade) : 0;
      o = ease(clamp(o));
      const leaving = (p - s) / (e - s) > .5;
      el.style.opacity = o;
      el.style.transform = `translateX(${(leaving ? -dir : dir) * (1 - o) * 90}px)`;
      el.style.filter = o < 1 ? `blur(${(1 - o) * 8}px)` : 'none';
      el.style.setProperty('--o', o);
      el.classList.toggle('on', o > .5);
    });

    rail.style.opacity = counter.style.opacity = clamp(m * 1.4);
    prog.style.transform = `scaleX(${p})`;
    // last stretch: the bottom of the scene melts into the page colour so it flows into the next section
    const seam = ease(clamp((p - 0.88) / 0.12));
    stage.style.setProperty('--seam', seam.toFixed(3));
    prog.parentElement.style.opacity = 1 - seam;
    let act = 0;
    railBtns.forEach((btn, k) => { if (p >= +btn.dataset.go - 0.08) act = k; });
    railBtns.forEach((btn, k) => btn.classList.toggle('active', k === act));

    return { frame: frameAt(p), zoom: 1 + 0.03 * (1 - intro) };
  }

  /* ---------- Loop ---------- */
  let targetP = 0, curP = -1, curFrame = 0, lastFrame = -1, lastZoom = 0, needsDraw = true;
  const seqProgress = () => {
    const total = seq.offsetHeight - stage.clientHeight;
    return clamp(-seq.getBoundingClientRect().top / total);
  };
  // after the last frame the scene drifts up slower than the page, shrinks a touch and dims,
  // so the next section seems to rise over it (CSS reads --exit; translate/scale leave transform free)
  let lastExit = -1;
  function exitFlow() {
    const total = seq.offsetHeight - stage.clientHeight;
    const e = clamp((-seq.getBoundingClientRect().top - total) / stage.clientHeight);
    if (Math.abs(e - lastExit) < 0.001) return;
    lastExit = e;
    stage.style.setProperty('--exit', e.toFixed(3));
  }
  function onScroll() {
    exitFlow();
    targetP = seqProgress();
    nav.classList.toggle('solid', window.scrollY > seq.offsetHeight - stage.clientHeight - 10);
  }
  function tick() {
    const k = A && A.mobile ? 0.3 : 0.12;
    const diff = targetP - curP;
    if (curP < 0) curP = targetP; else curP += diff * k;
    if (Math.abs(diff) < 0.0002) curP = targetP;
    if (Math.abs(diff) > 0 || needsDraw) {
      const { frame, zoom } = render(curP);
      curFrame = frame;
      const f = Math.round(frame);
      if (f !== lastFrame || Math.abs(zoom - lastZoom) > 0.0005 || needsDraw) {
        draw(f, zoom);
        lastFrame = f; lastZoom = zoom; needsDraw = false;
        fnum.textContent = String(f + 1).padStart(3, '0');
      }
    }
    requestAnimationFrame(tick);
  }

  railBtns.forEach(btn => btn.addEventListener('click', () => {
    const total = seq.offsetHeight - stage.clientHeight;
    const go = +btn.dataset.go;
    window.scrollTo({ top: seq.offsetTop + total * (go === 1 ? 0.99 : go), behavior: 'smooth' });
  }));

  window.addEventListener('resize', () => { resize(); onScroll(); needsDraw = true; });
  window.addEventListener('scroll', onScroll, { passive: true });
  resize(); onScroll(); tick();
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

  /* ---- Scroll films further down the page (the photo album): frames load only as the section approaches,
         coarse frames first, then the gaps are filled. Scrolling scrubs through them. ---- */
  document.querySelectorAll('[data-film]').forEach(sec => {
    const COUNT = +sec.dataset.count, BASE = sec.dataset.film.replace(/\/$/, ''), VER = '?v=' + (sec.dataset.v || 1);
    const stage = sec.querySelector('.duet-stage'), canvas = stage.querySelector('canvas'), ctx = canvas.getContext('2d');
    const caps = [...sec.querySelectorAll('.duet-cap')], bar = sec.querySelector('.duet-prog i');
    const EXT = sec.dataset.ext || 'jpg', HAS = (sec.dataset.sets || 'desktop,tablet').split(','), PHONE = HAS.includes('mobile');
    // landscape screens use the wide frames, portrait screens the 3:4 frames, phones the tall frames when the film has them
    const pick = () => (innerHeight <= innerWidth * 1.05 ? 'desktop' : (!PHONE || innerWidth / innerHeight > 0.66 ? 'tablet' : 'mobile'));
    // without tall frames, phones show the whole 3:4 frame at full width below the text
    const narrow = () => !PHONE && stage.clientWidth / stage.clientHeight < 0.7;
    const sets = {};
    let set = pick(), started = false, cur = -1, target = 0, shown = -1, raf = 0;

    function load(name) {
      if (sets[name]) return;
      const S = sets[name] = { imgs: new Array(COUNT), ok: new Uint8Array(COUNT) };
      const order = [], seen = new Set();
      [8, 4, 2, 1].forEach(step => { for (let i = 0; i < COUNT; i += step) if (!seen.has(i)) { seen.add(i); order.push(i); } });
      let k = 0;
      const next = () => {
        if (k >= order.length) return;
        const i = order[k++], img = new Image();
        img.decoding = 'async';
        img.onload = () => {
          S.imgs[i] = img; S.ok[i] = 1;
          if (name === set && Math.abs(i - Math.round(cur)) < 10) { shown = -1; if (!raf) raf = requestAnimationFrame(tick); }   // a closer frame arrived: redraw
          next();
        };
        img.onerror = next;
        img.src = `${BASE}/${name}/frame_${String(i + 1).padStart(4, '0')}.${EXT}${VER}`;
      };
      for (let n = 0; n < 4; n++) next();
    }
    function nearest(i) {
      const ok = sets[set] && sets[set].ok; if (!ok) return -1;
      for (let d = 0; d < COUNT; d++) { if (i - d >= 0 && ok[i - d]) return i - d; if (i + d < COUNT && ok[i + d]) return i + d; }
      return -1;
    }
    function size() {
      const d = Math.min(devicePixelRatio || 1, 2), w = Math.round(stage.clientWidth * d), h = Math.round(stage.clientHeight * d);
      if (canvas.width !== w || canvas.height !== h) { canvas.width = w; canvas.height = h; shown = -1; }
      const s = pick(); if (s !== set) { set = s; if (started) load(set); shown = -1; }
    }
    function draw(i) {
      const n = nearest(i); if (n < 0) return;
      const img = sets[set].imgs[n], cw = canvas.width, ch = canvas.height;
      if (narrow()) {
        // phones: the whole stage at full width, in the lower part of the screen below the text
        const dh = img.naturalHeight * cw / img.naturalWidth;
        ctx.clearRect(0, 0, cw, ch);
        ctx.drawImage(img, 0, Math.min(ch - dh, ch * 0.64 - dh / 2), cw, dh);
      } else {
        const r = Math.max(cw / img.naturalWidth, ch / img.naturalHeight), dw = img.naturalWidth * r, dh = img.naturalHeight * r;
        ctx.drawImage(img, (cw - dw) / 2, (ch - dh) / 2, dw, dh);
      }
      shown = Math.round(i);
    }
    const progress = () => { const r = sec.getBoundingClientRect(), total = sec.offsetHeight - stage.clientHeight; return Math.min(1, Math.max(0, -r.top / total)); };
    function tick() {
      raf = 0;
      if (cur < 0) cur = target; else cur += (target - cur) * 0.18;
      if (Math.abs(target - cur) < 0.05) cur = target;
      if (Math.round(cur) !== shown) draw(Math.round(cur));
      if (cur !== target) raf = requestAnimationFrame(tick);
    }
    function onScroll() {
      const p = progress();
      target = p * (COUNT - 1);
      bar.style.transform = `scaleX(${p})`;
      sec.classList.toggle('end', p > 0.86);   // the closing frames (the album's text steps aside on phones)
      caps.forEach(c => c.classList.toggle('on', p >= +c.dataset.from && (p < +c.dataset.to || +c.dataset.to === 1)));
      if (!raf) raf = requestAnimationFrame(tick);
    }
    // start loading about one screen before the section arrives
    new IntersectionObserver(es => {
      if (es[0].isIntersecting && !started) { started = true; load(set); size(); onScroll(); }
    }, { rootMargin: '120% 0px' }).observe(sec);
    addEventListener('scroll', () => { if (started) onScroll(); }, { passive: true });
    addEventListener('resize', () => { if (started) { size(); onScroll(); } });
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
