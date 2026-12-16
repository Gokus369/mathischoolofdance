/* Mathi School of Dance — public site */
const nav = document.getElementById('nav');

/* ======================= Cinematic scroll sequence (home page) ======================= */
(() => {
  const seq = document.getElementById('sequence');
  if (!seq) return;
  const BASE = seq.dataset.frames.replace(/\/$/, '');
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
      img.src = `${S.dir}/frame_${String(i + 1).padStart(4, '0')}.jpg`;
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
  function onScroll() {
    targetP = seqProgress();
    nav.classList.toggle('solid', window.scrollY > seq.offsetHeight - stage.clientHeight - 10);
  }
  function tick() {
    const k = A && A.mobile ? 0.22 : 0.12;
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
    const items = [...box.querySelectorAll('.g')];
    items.forEach((g, i) => {
      g.setAttribute('tabindex', '0');
      g.setAttribute('role', 'button');
      g.addEventListener('click', () => open(items, i));
      g.addEventListener('keydown', e => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); open(items, i); } });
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
