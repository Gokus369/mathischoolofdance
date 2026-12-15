"use client";

import { useEffect, useRef } from "react";
import { frame, waLink } from "@/lib/site";
import { Motif, WhatsAppIcon } from "./icons";

const FRAME_COUNT = 360;

const CHAPTERS = [
  { cls: "c-2", start: 0.12, end: 0.33, dir: -1, roman: "I", eyebrow: "Salangai",
    title: <>Every journey begins <em>with a single step</em></>,
    text: "Bells at the ankle, alta on the feet. The first beat of the foot on stone is a prayer to the earth that carries us." },
  { cls: "c-3", start: 0.35, end: 0.505, dir: 1, roman: "II", eyebrow: "Aaharya",
    title: <>Woven in silk, <em>bound by tradition</em></>,
    text: "Pleats that bloom like a fan, temple jewellery that catches the light. Each detail has been carried down through generations." },
  { cls: "c-4", start: 0.52, end: 0.665, dir: -1, roman: "III", eyebrow: "Abhinaya",
    title: <>The eyes speak <em>what words cannot</em></>,
    text: "A glance, a mudra, a quiet smile. Abhinaya turns a story into something you feel." },
  { cls: "c-5", start: 0.68, end: 0.83, dir: 1, roman: "IV", eyebrow: "Nritta",
    title: <>Geometry in <em>motion</em></>,
    text: "Araimandi, adavus and the lines of the body traced against the temple pillars. Discipline lets the dancer move freely." },
];

const RAIL = [
  { go: 0, label: "Begin" }, { go: 0.22, label: "Salangai" }, { go: 0.43, label: "Aaharya" },
  { go: 0.59, label: "Abhinaya" }, { go: 0.755, label: "Nritta" }, { go: 1, label: "Namaskaram" },
];

// scroll position -> video frame, so each chapter lands on the right shot
const KEYS: [number, number][] = [[0, 0], [0.12, 22], [0.33, 68], [0.505, 125], [0.665, 195], [0.85, 292], [1, 359]];
const INTRO_END = 0.09, OUTRO_START = 0.86, OUTRO_END = 0.95;

const clamp = (v: number, a = 0, b = 1) => Math.min(b, Math.max(a, v));
const ease = (t: number) => (t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2);
function frameAt(p: number) {
  for (let k = 1; k < KEYS.length; k++) {
    if (p <= KEYS[k][0]) {
      const [p0, f0] = KEYS[k - 1], [p1, f1] = KEYS[k];
      return f0 + (f1 - f0) * ((p - p0) / (p1 - p0));
    }
  }
  return FRAME_COUNT - 1;
}

type FrameSet = { dir: string; steps: number[]; images: HTMLImageElement[]; loaded: Uint8Array; count: number; started: boolean };

export default function ScrollSequence() {
  const rootRef = useRef<HTMLDivElement>(null);

  useEffect(() => {
    const root = rootRef.current!;
    const $ = <T extends Element = HTMLElement>(s: string) => root.querySelector(s) as T;
    const $$ = <T extends Element = HTMLElement>(s: string) => [...root.querySelectorAll<T & Element>(s)] as T[];

    const seq = $("#sequence"), stage = $(".stage");
    const canvas = $<HTMLCanvasElement>("#frames");
    const ctx = canvas.getContext("2d")!;
    const heroTitle = $("#heroTitle"), dim = $("#dim"), shade = $("#shade");
    const outroEls = $$(".side.outro"), chapters = $$(".chapter");
    const rail = $("#rail"), railBtns = $$<HTMLButtonElement>("#rail button");
    const fnum = $("#fnum"), prog = $("#prog"), counter = $(".counter");
    const loaderEl = $("#loader"), loadBar = $("#loadBar"), loadPct = $("#loadPct");

    let alive = true;

    /* ---------- Two frame sets: landscape for desktop, portrait for phones ---------- */
    const mk = (dir: string, steps: number[]): FrameSet =>
      ({ dir, steps, images: new Array(FRAME_COUNT), loaded: new Uint8Array(FRAME_COUNT), count: 0, started: false });
    const SETS: Record<"desktop" | "mobile", FrameSet> = {
      desktop: mk("desktop", [12, 6, 3, 1]),
      mobile: mk("mobile", [12, 6, 2]), // every 2nd frame on phones to save data
    };
    const pickSet = () => (window.innerHeight > window.innerWidth * 1.05 ? "mobile" : "desktop") as "desktop" | "mobile";
    let active = pickSet();
    let revealed = false;
    const FIRST_PASS = Math.ceil(FRAME_COUNT / 12) + 1;

    let curFrame = 0, needsDraw = true;

    const reveal = () => { if (!revealed) { revealed = true; loaderEl.classList.add("done"); } };

    function startLoading(name: "desktop" | "mobile") {
      const S = SETS[name]; if (S.started) return; S.started = true;
      const order: number[] = [], seen = new Set<number>();
      S.steps.forEach((step, n) => {
        for (let i = 0; i < FRAME_COUNT; i += step) if (!seen.has(i)) { seen.add(i); order.push(i); }
        if (n === 0) { seen.add(FRAME_COUNT - 1); order.push(FRAME_COUNT - 1); }
      });
      let cursor = 0;
      const next = () => {
        if (!alive || cursor >= order.length) return;
        const i = order[cursor++];
        const img = new Image();
        img.decoding = "async";
        img.onload = () => { if (!alive) return; S.images[i] = img; S.loaded[i] = 1; S.count++; onLoad(name, i); next(); };
        img.onerror = next;
        img.src = frame(S.dir as "desktop" | "mobile", i + 1);
      };
      for (let k = 0; k < 6; k++) next();
    }
    function onLoad(name: string, i: number) {
      if (name !== active) return;
      const S = SETS[active];
      if (!revealed) {
        const pct = Math.min(100, Math.round((S.count / FIRST_PASS) * 100));
        loadBar.style.transform = `scaleX(${pct / 100})`;
        loadPct.textContent = `PREPARING THE STAGE · ${pct}%`;
        if (S.count >= FIRST_PASS) reveal();
      }
      if (Math.abs(i - Math.round(curFrame)) < 14) needsDraw = true;
    }
    startLoading(active);
    const fallback = window.setTimeout(reveal, 9000);

    function nearestLoaded(i: number) {
      const L = SETS[active].loaded;
      if (L[i]) return i;
      for (let d = 1; d < FRAME_COUNT; d++) {
        if (i - d >= 0 && L[i - d]) return i - d;
        if (i + d < FRAME_COUNT && L[i + d]) return i + d;
      }
      return -1;
    }

    /* ---------- Canvas ---------- */
    let W = 0, H = 0, dpr = 1, mobile = false;
    function resize() {
      const set = pickSet();
      if (set !== active) { active = set; startLoading(set); needsDraw = true; }
      const w = stage.clientWidth, h = stage.clientHeight;
      const d = Math.min(window.devicePixelRatio || 1, 2);
      if (w === W && h === H && d === dpr) return; // ignore mobile URL-bar jitter
      W = w; H = h; dpr = d; mobile = W <= 820;
      canvas.width = Math.round(W * dpr);
      canvas.height = Math.round(H * dpr);
      needsDraw = true;
    }

    function draw(f: number, zoom: number) {
      const idx = nearestLoaded(f);
      if (idx < 0) return;
      const img = SETS[active].images[idx];
      const cw = canvas.width, ch = canvas.height;
      const ir = img.naturalWidth / img.naturalHeight, cr = cw / ch;
      let dw: number, dh: number;
      if (cr > ir) { dw = cw; dh = cw / ir; } else { dh = ch; dw = ch * ir; }
      dw *= zoom; dh *= zoom;
      ctx.drawImage(img, (cw - dw) / 2, (ch - dh) / 2, dw, dh);
    }

    function sideAnim(show: number) {
      outroEls.forEach(el => {
        const dir = el.classList.contains("l") ? -1 : 1;
        const mv = el.firstElementChild as HTMLElement;
        const off = (1 - show) * (mobile ? 40 : W * 0.05);
        mv.style.transform = mobile ? `translateY(${dir * off}px)` : `translateX(${dir * off}px)`;
        mv.style.opacity = String(show);
        mv.style.filter = show < 1 ? `blur(${(1 - show) * 8}px)` : "none";
        el.style.setProperty("--o", String(show));
        el.classList.toggle("on", show > 0.6);
      });
    }

    function render(p: number) {
      const intro = ease(clamp(p / INTRO_END)); // 0 = title showing, 1 = title gone
      const outro = ease(clamp((p - OUTRO_START) / (OUTRO_END - OUTRO_START)));
      const m = intro * (1 - outro);

      heroTitle.style.opacity = String(1 - intro);
      heroTitle.style.transform = `translateY(${-intro * 60}px) scale(${1 + intro * 0.06})`;
      heroTitle.style.filter = intro > 0 ? `blur(${intro * 6}px)` : "none";
      dim.style.opacity = String(0.42 * (1 - intro));
      shade.style.opacity = String(outro);
      sideAnim(outro);

      chapters.forEach(el => {
        const s = Number(el.dataset.start), e = Number(el.dataset.end), dir = Number(el.dataset.dir), fade = 0.04;
        let o = p >= s && p <= e ? Math.min(1, (p - s) / fade, (e - p) / fade) : 0;
        o = ease(clamp(o));
        const leaving = (p - s) / (e - s) > 0.5;
        el.style.opacity = String(o);
        el.style.transform = `translateX(${(leaving ? -dir : dir) * (1 - o) * 90}px)`;
        el.style.filter = o < 1 ? `blur(${(1 - o) * 8}px)` : "none";
        el.style.setProperty("--o", String(o));
        el.classList.toggle("on", o > 0.5);
      });

      rail.style.opacity = counter.style.opacity = String(clamp(m * 1.4));
      prog.style.transform = `scaleX(${p})`;
      let act = 0;
      railBtns.forEach((btn, k) => { if (p >= Number(btn.dataset.go) - 0.08) act = k; });
      railBtns.forEach((btn, k) => btn.classList.toggle("active", k === act));

      return { f: frameAt(p), zoom: 1 + 0.03 * (1 - intro) };
    }

    /* ---------- Loop ---------- */
    let targetP = 0, curP = -1, lastFrame = -1, lastZoom = 0, raf = 0;
    const onScroll = () => {
      const total = seq.offsetHeight - stage.clientHeight;
      targetP = clamp(-seq.getBoundingClientRect().top / total);
    };
    function tick() {
      const k = mobile ? 0.22 : 0.12;
      const diff = targetP - curP;
      if (curP < 0) curP = targetP; else curP += diff * k;
      if (Math.abs(diff) < 0.0002) curP = targetP;
      if (Math.abs(diff) > 0 || needsDraw) {
        const { f: fr, zoom } = render(curP);
        curFrame = fr;
        const f = Math.round(fr);
        if (f !== lastFrame || Math.abs(zoom - lastZoom) > 0.0005 || needsDraw) {
          draw(f, zoom);
          lastFrame = f; lastZoom = zoom; needsDraw = false;
          fnum.textContent = String(f + 1).padStart(3, "0");
        }
      }
      raf = requestAnimationFrame(tick);
    }

    const railClicks = railBtns.map(btn => {
      const fn = () => {
        const total = seq.offsetHeight - stage.clientHeight;
        const go = Number(btn.dataset.go);
        window.scrollTo({ top: seq.offsetTop + total * (go === 1 ? 0.99 : go), behavior: "smooth" });
      };
      btn.addEventListener("click", fn);
      return fn;
    });

    const onResize = () => { resize(); onScroll(); needsDraw = true; };
    window.addEventListener("resize", onResize);
    window.addEventListener("scroll", onScroll, { passive: true });
    resize(); onScroll(); tick();

    return () => {
      alive = false;
      cancelAnimationFrame(raf);
      window.clearTimeout(fallback);
      window.removeEventListener("resize", onResize);
      window.removeEventListener("scroll", onScroll);
      railBtns.forEach((btn, k) => btn.removeEventListener("click", railClicks[k]));
    };
  }, []);

  return (
    <div ref={rootRef}>
      <div id="loader" aria-hidden="true">
        <div className="loader-mark">MATHI</div>
        <div className="loader-bar"><i id="loadBar"></i></div>
        <div className="loader-pct" id="loadPct">PREPARING THE STAGE · 0%</div>
      </div>

      <section id="sequence" aria-label="Bharatanatyam dance film: from the first step to the namaskaram">
        <div className="stage" id="top">
          <div className="film" id="film">
            <picture className="poster">
              <source media="(orientation: portrait)" srcSet={frame("mobile", 1)} />
              <img src={frame("desktop", 1)} alt="A Bharatanatyam dancer's feet with salangai ankle bells on a temple floor" fetchPriority="high" width={1920} height={1080} />
            </picture>
            <canvas id="frames" aria-hidden="true"></canvas>
            <div className="vignette"></div>
            <div className="dim" id="dim"></div>
            <div className="grain"></div>
          </div>
          <div className="shade" id="shade"></div>

          <div className="hero-title" id="heroTitle">
            <Motif />
            <div className="eyebrow">School of Dance · UK</div>
            <h1 className="big">
              Mathi<span className="sr-only"> School of Dance: Bharatanatyam, Mohiniyattam, Semi-classical and Bollywood classes in the UK</span>
            </h1>
            <p className="mid">The art of <em>Bharatanatyam</em></p>
            <div className="hint" aria-hidden="true"><span>Scroll to begin</span><i></i></div>
          </div>

          {CHAPTERS.map(c => (
            <div key={c.cls} className={`chapter ${c.cls}`} data-start={c.start} data-end={c.end} data-dir={c.dir}>
              <span className="roman" aria-hidden="true">{c.roman}</span>
              <div className="eyebrow">{c.eyebrow}</div>
              <h2>{c.title}</h2>
              <p>{c.text}</p>
            </div>
          ))}

          <div className="side l outro">
            <div className="mv">
              <div className="eyebrow">V · Namaskaram</div>
              <div className="mid">Welcome to</div>
              <div className="big">Mathi</div>
            </div>
          </div>
          <div className="side r outro">
            <div className="mv">
              <p>Bharatanatyam · Mohiniyattam · Semi-classical · Bollywood. Anyone can dance, so come and learn with us.</p>
              <div className="btns">
                <a href="#about" className="btn fill">Begin</a>
                <a href={waLink("I'd like to book a trial class at Mathi School of Dance.")} className="btn wa" target="_blank" rel="noopener">
                  <WhatsAppIcon /> Book a trial
                </a>
              </div>
            </div>
          </div>

          <div className="rail" id="rail">
            {RAIL.map(r => (
              <button key={r.label} data-go={r.go} aria-label={`Jump to ${r.label}`}><span>{r.label}</span><i></i></button>
            ))}
          </div>
          <div className="counter" aria-hidden="true"><b id="fnum">001</b> / 360</div>
          <div className="progress" aria-hidden="true"><i id="prog"></i></div>
        </div>
      </section>
    </div>
  );
}
