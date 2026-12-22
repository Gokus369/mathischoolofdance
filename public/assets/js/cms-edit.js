/* Mathi — in-page editing. Loaded only when a signed-in admin opens a page through Admin → Edit website.
   Text marked [data-cms] becomes editable in place; photos marked [data-cms-img] / [data-cms-bg] can be swapped.
   Every change is reported to the editor around this frame, which saves drafts and publishes. */
(() => {
  const P = window.parent;
  if (P === window) return;
  const ORIGIN = location.origin;
  const send = msg => P.postMessage(Object.assign({ cms: true }, msg), ORIGIN);

  /* ---- the same little format the server uses: *italic*, **bold**, new line ---- */
  const esc = s => s.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
  const fmt = s => esc(s).replace(/\*\*(.+?)\*\*/gs, '<strong>$1</strong>').replace(/\*(.+?)\*/gs, '<em>$1</em>').replace(/\n/g, '<br>');
  function unfmt(node) {
    let out = '';
    node.childNodes.forEach(n => {
      if (n.nodeType === 3) { out += n.nodeValue; return; }
      if (n.nodeType !== 1) return;
      const t = n.tagName;
      if (t === 'BR') out += '\n';
      else if (t === 'EM' || t === 'I') out += '*' + unfmt(n) + '*';
      else if (t === 'STRONG' || t === 'B') out += '**' + unfmt(n) + '**';
      else if (t === 'DIV' || t === 'P') out += (out && !out.endsWith('\n') ? '\n' : '') + unfmt(n);
      else out += unfmt(n);
    });
    return out.replace(/ /g, ' ');
  }

  const texts = [...document.querySelectorAll('[data-cms]')];
  const photos = [...document.querySelectorAll('[data-cms-img],[data-cms-bg]')];
  const keyOf = el => el.dataset.cms || el.dataset.cmsImg || el.dataset.cmsBg;
  const byKey = key => [...texts, ...photos].filter(el => keyOf(el) === key);

  /* ---- where each piece sits, so the editor can group the list by section ---- */
  function place(el) {
    const box = el.closest('section[id], header, footer, nav, dialog, [id]');
    if (!box) return '';
    if (box.tagName === 'DIALOG') return 'dialog:' + box.id;
    return box.id || box.tagName.toLowerCase();
  }

  /* ---- text ---- */
  texts.forEach(el => {
    el.contentEditable = 'true';
    el.spellcheck = true;
    el.classList.add('cms-t');
    el.addEventListener('input', () => {
      const v = unfmt(el);
      byKey(el.dataset.cms).forEach(o => { if (o !== el && o.dataset.cms) o.innerHTML = fmt(v); });
      send({ type: 'change', key: el.dataset.cms, value: v });
    });
    el.addEventListener('focus', () => send({ type: 'focus', key: el.dataset.cms }));
    // plain text only: pasted formatting from Word or a web page would break the design
    el.addEventListener('paste', e => {
      e.preventDefault();
      document.execCommand('insertText', false, (e.clipboardData || window.clipboardData).getData('text/plain'));
    });
    el.addEventListener('keydown', e => {
      if (e.key === 'Enter') { e.preventDefault(); if (e.shiftKey) document.execCommand('insertLineBreak'); else el.blur(); }
      if (e.key === 'Escape') el.blur();
    });
  });

  /* ---- photos: <img>, a <source> inside <picture>, or a background ---- */
  function photoKeyFor(img) {
    // inside <picture>, the photo on screen may come from a <source> (tablet or phone crop)
    const pic = img.closest('picture');
    if (pic) {
      const cur = img.currentSrc;
      const src = [...pic.querySelectorAll('source[data-cms-img]')].find(s => cur && cur.split('?')[0].endsWith((s.srcset || '').split('?')[0].replace(location.origin, '')));
      if (src) return src.dataset.cmsImg;
    }
    return img.dataset.cmsImg;
  }
  photos.forEach(el => {
    if (el.tagName === 'SOURCE') return;
    el.classList.add('cms-p');
    const badge = document.createElement('button');
    badge.type = 'button'; badge.className = 'cms-badge'; badge.textContent = 'Change photo';
    const host = (el.tagName === 'IMG' ? (el.closest('picture') || el) : el).parentElement;   // backgrounds are often darkened, so the button sits beside them
    if (getComputedStyle(host).position === 'static') host.style.position = 'relative';
    host.append(badge);
    const pick = e => { e.preventDefault(); e.stopPropagation(); send({ type: 'pick', key: el.tagName === 'IMG' ? photoKeyFor(el) : el.dataset.cmsBg }); };
    badge.addEventListener('click', pick, true);
    el.addEventListener('click', pick, true);
  });

  /* ---- editing must not open links, dialogs or send forms ---- */
  document.addEventListener('click', e => {
    if (e.target.closest('.cms-badge, .cms-p')) { e.preventDefault(); return; }   // let the photo button's own handler run
    const t = e.target.closest('[data-cms]');
    if (t) { e.preventDefault(); e.stopPropagation(); return; }
    const a = e.target.closest('a[href]');
    if (!a) return;
    const url = new URL(a.href, location.href);
    if (url.origin !== ORIGIN || a.target === '_blank') { e.preventDefault(); return; }   // stay inside the site while editing
    if (url.pathname === location.pathname && url.hash) return;                         // same-page anchors scroll as usual
    e.preventDefault();
    url.searchParams.set('cms', 'edit');
    location.href = url.toString();
  }, true);
  document.addEventListener('submit', e => { e.preventDefault(); send({ type: 'note', text: 'Forms are switched off while you edit.' }); }, true);

  /* ---- messages from the editor ---- */
  window.addEventListener('message', e => {
    if (e.origin !== ORIGIN || !e.data || !e.data.cms) return;
    const d = e.data;
    if (d.type === 'set') {
      byKey(d.key).forEach(el => {
        if (el.dataset.cms) { if (el !== document.activeElement) el.innerHTML = fmt(d.value); }
        else if (el.dataset.cmsBg) el.style.backgroundImage = `url("${d.url}")`;
        else if (el.tagName === 'SOURCE') el.srcset = d.url;
        else { el.src = d.url; const fig = el.closest('[data-full]'); if (fig) fig.dataset.full = d.url; }
      });
    }
    if (d.type === 'show') {
      const el = byKey(d.key)[0];
      if (!el) return;
      const dlg = el.closest('dialog');
      document.querySelectorAll('dialog[open]').forEach(x => { if (x !== dlg) x.close(); });   // a class pop-up opens only when its words are being edited
      if (dlg && !dlg.open) dlg.showModal();
      const target = el.tagName === 'SOURCE' ? el.closest('picture') : el;
      if (!target.closest('nav')) target.scrollIntoView({ behavior: 'smooth', block: 'center' });
      target.classList.add('cms-flash'); setTimeout(() => target.classList.remove('cms-flash'), 1400);
      if (el.dataset.cms && !d.noFocus) setTimeout(() => el.focus({ preventScroll: true }), 350);
    }
  });

  /* ---- a small "Click to edit" label follows the pointer over editable words ---- */
  const tip = document.createElement('div');
  tip.className = 'cms-tip'; tip.textContent = '✎ Click to edit'; tip.hidden = true;
  document.body.append(tip);
  texts.forEach(el => {
    el.addEventListener('mouseenter', () => {
      if (el === document.activeElement) return;
      const r = el.getBoundingClientRect();
      tip.style.left = Math.max(6, r.left) + 'px';
      tip.style.top = Math.max(6, r.top - 30) + 'px';
      tip.hidden = false;
    });
    el.addEventListener('mouseleave', () => { tip.hidden = true; });
    el.addEventListener('focus', () => { tip.hidden = true; });
  });
  addEventListener('scroll', () => { tip.hidden = true; }, { passive: true });

  /* ---- tell the editor which part of the page is on screen, so it can point to that section ---- */
  let hereRaf = 0, lastHere = '';
  function reportHere() {
    hereRaf = 0;
    const line = innerHeight * 0.4;
    let best = null, bestD = Infinity;
    texts.forEach(el => {
      if (el.closest('nav') || el.closest('dialog:not([open])') || el.closest('[hidden]')) return;
      const r = el.getBoundingClientRect();
      if (!r.height || r.bottom < 0 || r.top > innerHeight) return;
      const dd = Math.abs(r.top - line);
      if (dd < bestD) { bestD = dd; best = el; }
    });
    if (best && best.dataset.cms !== lastHere) { lastHere = best.dataset.cms; send({ type: 'here', key: lastHere }); }
  }
  addEventListener('scroll', () => { if (!hereRaf) hereRaf = requestAnimationFrame(reportHere); }, { passive: true });

  /* ---- tell the editor what can be edited on this page, in reading order ---- */
  const seen = new Set(), fields = [];
  [...document.querySelectorAll('[data-cms],[data-cms-img],[data-cms-bg]')].forEach(el => {
    const key = keyOf(el);
    if (seen.has(key)) return;
    seen.add(key);
    if (el.dataset.cms) fields.push({ key, type: 'text', value: unfmt(el), def: el.dataset.cmsDefault || '', place: place(el) });
    else {
      const url = el.dataset.cmsBg ? (getComputedStyle(el).backgroundImage.match(/url\("?(.*?)"?\)/) || [])[1] : (el.tagName === 'SOURCE' ? el.srcset : el.getAttribute('src'));
      fields.push({ key, type: 'photo', value: url || '', def: el.dataset.cmsDefault || '', place: place(el) });
    }
  });
  setTimeout(reportHere, 300);
  send({ type: 'fields', path: location.pathname + location.search.replace(/([?&])cms=edit&?/, '$1').replace(/[?&]$/, ''), title: document.title, fields });
})();
