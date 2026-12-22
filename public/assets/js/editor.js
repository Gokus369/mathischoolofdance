/* Mathi admin — Edit website.
   Right: the page itself, editable in place (see cms-edit.js). Left: the page's sections; open one to see its words
   and photos. Changes save themselves as drafts a moment after you stop typing; "Publish" makes them live. */
(() => {
  const ed = document.querySelector('.ed');
  if (!ed) return;
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];

  const frame = $('#edFrame'), stage = $('#edStage'), device = $('#edDevice');
  const list = $('#edList'), statusEl = $('#edStatus'), pageSel = $('#edPage'), fileIn = $('#edFile'), find = $('#edFind');
  const btnSave = $('#edSave'), btnPub = $('#edPublish'), btnDiscard = $('#edDiscard'), openLink = $('#edOpen'), countEl = $('#edCount');
  const BASE = ed.dataset.base, ORIGIN = location.origin;

  /* ---------- CSRF: the token changes after every request ---------- */
  const csrfName = $('meta[name=csrf-name]').content;
  const csrfMeta = $('meta[name=csrf-hash]');
  const takeCsrf = d => { if (d && d.csrf) { csrfMeta.content = d.csrf; $$(`input[name="${csrfName}"]`).forEach(i => i.value = d.csrf); } };
  async function post(url, body, json) {
    const headers = { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': csrfMeta.content };
    let payload = body;
    if (json) { headers['Content-Type'] = 'application/json'; payload = JSON.stringify(body); }
    else { payload.append(csrfName, csrfMeta.content); }
    let res, data = null;
    try { res = await fetch(url, { method: 'POST', headers, body: payload, credentials: 'same-origin' }); data = await res.json(); }
    catch { throw new Error(res && (res.status === 403 || res.redirected) ? 'You have been signed out. Please reload this page and sign in again.' : 'Could not reach the website. Check your internet and try again.'); }
    takeCsrf(data);
    if (!res.ok) throw new Error(data.error || 'Something went wrong. Please try again.');
    return data;
  }

  /* ---------- state ---------- */
  const fields = new Map();          // key -> {type, value, def, row, group}
  const groups = new Map();          // group name -> {keys: [], box, card}
  const dirty = new Map();           // key -> text typed but not saved yet
  let pending = +ed.dataset.pending; // saved drafts, not live yet
  let busy = false, curPath = pageSel.value, openGroup = null, saveTimer = 0, flashTimer = 0;

  function status(msg, kind, ms) {
    clearTimeout(flashTimer);
    if (msg) {
      statusEl.textContent = msg; statusEl.dataset.kind = kind || '';
      if (ms) flashTimer = setTimeout(() => status(), ms);
    } else if (busy) { /* keep the current message */ }
    else if (dirty.size) { statusEl.textContent = 'Typing…'; statusEl.dataset.kind = 'busy'; }
    else if (pending) { statusEl.textContent = `✓ Saved · not on the website yet`; statusEl.dataset.kind = 'draft'; }
    else { statusEl.textContent = '✓ Your website is up to date'; statusEl.dataset.kind = 'ok'; }
    const waiting = pending + [...dirty.keys()].length;
    btnSave.textContent = dirty.size ? 'Save' : 'Saved';
    btnSave.disabled = busy || !dirty.size;
    btnPub.disabled = busy || !waiting;
    btnDiscard.disabled = busy || !waiting;
    countEl.hidden = !waiting; countEl.textContent = waiting;
    btnPub.title = waiting ? `Put ${waiting} change${waiting > 1 ? 's' : ''} on the website for everyone` : 'Nothing new to publish';
    const pill = $('.side-nav a[href$="admin/editor"] .pill');
    if (pill) { pill.textContent = pending; pill.hidden = !pending; }
  }

  /* ---------- names people understand ---------- */
  const GROUPS = {
    hero: ['Opening picture', 'The first screen: picture, tagline and buttons'], about: ['About the school', 'Welcome text and two photos'],
    ribbon: ['Moving ribbon', 'The words that scroll across the red band'], upcoming: ['Upcoming programs', 'Heading above your events'],
    founder: ['Founder', 'Nandini’s section: quote, text and photos'], moments: ['Moments with Nandini', 'Four photos under the founder section'],
    watch: ['Performance video', 'Text over the video'], courses: ['Classes (heading)', 'The words above the four class cards'],
    coursebox: ['Class pop-ups (all)', 'Headings and buttons used in every class pop-up'], margam: ['The Margam', 'Six steps of a recital'],
    previous: ['Previous programs', 'Heading above past events'], gallery: ['Gallery', 'Heading above the photo reel'],
    board: ['Beyond the classroom', 'Two cards about workshops and productions'], reviews: ['Reviews', 'Heading and button (the reviews themselves are under Reviews)'],
    enquire: ['Enquiry', 'The “It’s time to dance” section and its photo'], menu: ['Top menu', 'The links at the top of every page'],
    footer: ['Footer', 'The links at the bottom of every page'], page_programs: ['Page header', 'The big title at the top'],
    page_gallery: ['Page header', 'The big title at the top'], page_register: ['Registration page', 'Title, steps and help text']
  };
  const NAMES = {
    title: 'Heading', label: 'Small heading', eyebrow: 'Small heading', text: 'Text', photo: 'Photo', button: 'Button', link: 'Link',
    quote: 'Quote', signature: 'Signature', tagline: 'Tagline', scroll: 'Scroll hint', note: 'Note under the button', empty: 'Text when there are none',
    lovedby: 'Line beside the stars', discover: '“Discover” link', name: 'Name', tag: 'Tag', brief: 'At a glance', glance: '“At a glance” heading',
    history: '“History” heading', learn: '“What you’ll learn” heading', register: 'Register button', whatsapp: 'WhatsApp button',
    rights: 'Copyright line', question: 'Question above the button', steps_label: 'Steps heading', photo_alt: 'Photo description (for blind visitors)',
    about: 'About', classes: 'Classes', programs: 'Programs', gallery: 'Gallery', contact: 'Contact', join: 'Join a class', reviews: 'Reviews'
  };
  const cap = s => s.charAt(0).toUpperCase() + s.slice(1);
  function groupOf(key) {
    const p = key.split('.');
    if (p[0] === 'course' && p.length > 2) return 'Class: ' + cap(p[1].replace(/-/g, ' '));
    return (GROUPS[p[0]] || [cap(p[0].replace(/_/g, ' '))])[0];
  }
  function groupHint(key) {
    const p = key.split('.');
    if (p[0] === 'course' && p.length > 2) return 'Card and pop-up: name, text, photo, history';
    return (GROUPS[p[0]] || [, ''])[1] || '';
  }
  function nameOf(key) {
    const last = key.split('.').pop();
    if (NAMES[last]) return NAMES[last];
    let m = last.match(/^photo_(tablet|phone)$/);
    if (m) return `Photo on a ${m[1]}`;
    m = last.match(/^([a-z]+?)(\d+)(?:_([a-z]+))?$/);
    if (m) {
      const base = { step: 'Step', pillar: 'Box', card: 'Card', fact: 'Fact', history: 'History paragraph', learn: 'Skill', photo: 'Photo', word: 'Word', text: 'Text', button: 'Button', caption: 'Caption' }[m[1]] || cap(m[1]);
      const suf = { text: 'text', sub: 'subtitle', label: 'label' }[m[3]] || '';
      return `${base} ${m[2]}${suf ? ' ' + suf : ''}`;
    }
    return cap(last.replace(/_/g, ' '));
  }

  /* ---------- talking to the preview ---------- */
  let quietUntil = 0;   // after the panel moves the preview, don't let the preview move the panel back
  const toFrame = msg => {
    if (msg.type === 'show') quietUntil = Date.now() + 1500;
    frame.contentWindow && frame.contentWindow.postMessage(Object.assign({ cms: true }, msg), ORIGIN);
  };
  function frameUrl(path) {
    const u = new URL(BASE + '/' + (path === '/' ? '' : path.replace(/^\//, '')), location.href);
    u.searchParams.set('cms', 'edit');
    return u.toString();
  }
  window.addEventListener('message', e => {
    if (e.origin !== ORIGIN || e.source !== frame.contentWindow || !e.data || !e.data.cms) return;
    const d = e.data;
    if (d.type === 'fields') build(d);
    else if (d.type === 'change') setText(d.key, d.value, 'frame');
    else if (d.type === 'focus') focusField(d.key);
    else if (d.type === 'here') here(d.key);
    else if (d.type === 'pick') choosePhoto(d.key);
    else if (d.type === 'note') status(d.text, 'warn', 3500);
  });

  /* ---------- left side: sections, then the boxes of one section ---------- */
  function autosize(t) { t.style.height = 'auto'; t.style.height = (t.scrollHeight + 2) + 'px'; }
  function changedCount(g) { return g.keys.filter(k => fields.get(k).row.classList.contains('changed')).length; }
  function refreshCard(name) {
    const g = groups.get(name); if (!g) return;
    const c = changedCount(g);
    $('.ed-sec-n', g.card).textContent = `${g.keys.length} item${g.keys.length > 1 ? 's' : ''}${c ? ` · ${c} changed` : ''}`;
    g.card.classList.toggle('changed', c > 0);
  }
  function showSections() {
    openGroup = null;
    list.dataset.mode = 'sections';
    groups.forEach(g => { g.box.hidden = true; });
    $('.ed-secs', list).hidden = false;
    list.scrollTop = 0;
  }
  function openSection(name, scrollFrame = true) {
    const g = groups.get(name); if (!g) return;
    openGroup = name;
    list.dataset.mode = 'fields';
    $('.ed-secs', list).hidden = true;
    groups.forEach((x, n) => { x.box.hidden = n !== name; });
    $$('textarea', g.box).forEach(autosize);
    if (scrollFrame) toFrame({ type: 'show', key: g.keys[0], noFocus: true });
    list.scrollTop = 0;
  }
  function focusField(key) {
    const f = fields.get(key); if (!f) return;
    if (openGroup !== f.group && !find.value) openSection(f.group, false);
    $$('.ed-f.on', list).forEach(r => r.classList.remove('on'));
    f.row.classList.add('on');
    f.row.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
  }
  // scroll the panel so that `el` sits a third of the way down, without moving the rest of the page
  function panelTo(el) {
    const top = el.getBoundingClientRect().top - list.getBoundingClientRect().top + list.scrollTop - list.clientHeight / 3;
    list.scrollTo({ top: Math.max(0, top), behavior: 'smooth' });
  }
  // the preview was scrolled: make the panel follow it
  function here(key) {
    const f = fields.get(key); if (!f) return;
    groups.forEach((g, n) => g.card.classList.toggle('here', n === f.group));
    if (Date.now() < quietUntil || find.value.trim()) return;
    const a = document.activeElement;
    if (a && list.contains(a) && a.tagName === 'TEXTAREA') return;   // typing in the panel: leave it alone
    if (!openGroup) { panelTo(groups.get(f.group).card); return; }
    if (openGroup !== f.group) openSection(f.group, false);
    $$('.ed-f.near', list).forEach(r => r.classList.toggle('near', false));
    f.row.classList.add('near');
    panelTo(f.row);
  }
  function markChanged(f) {
    const changed = f.type === 'text' ? f.value !== f.def : !String(f.value).includes(String(f.def).replace(location.origin, '').split('?')[0]);
    f.row.classList.toggle('changed', changed);
    refreshCard(f.group);
  }

  function build(d) {
    curPath = (d.path || '/').replace(BASE.replace(location.origin, ''), '') || '/';
    const opt = [...pageSel.options].find(o => '/' + o.value.replace(/^\//, '') === curPath || (o.value === '/' && curPath === '/'));
    if (opt) pageSel.value = opt.value;
    openLink.href = BASE + curPath;
    fields.clear(); groups.clear();
    list.innerHTML = '';
    if (!d.fields.length) { list.innerHTML = '<p class="ed-empty">Nothing on this page can be changed here. Programs, gallery photos and reviews have their own pages in the menu on the left.</p>'; status(); return; }

    const secs = document.createElement('div');
    secs.className = 'ed-secs';
    secs.innerHTML = '<p class="ed-secs-h">Choose a part of the page to edit, or click words in the preview.</p>';
    list.append(secs);
    d.fields.forEach(f => {
      const name = groupOf(f.key);
      if (!groups.has(name)) {
        const card = document.createElement('button');
        card.type = 'button'; card.className = 'ed-sec';
        card.innerHTML = `<span class="ed-sec-t"><b></b><small></small><span class="ed-sec-n"></span></span><i aria-hidden="true">›</i>`;
        $('b', card).textContent = name; $('small', card).textContent = groupHint(f.key);
        card.addEventListener('click', () => openSection(name));
        secs.append(card);
        const box = document.createElement('div');
        box.className = 'ed-grp'; box.hidden = true;
        box.innerHTML = `<div class="ed-grp-h"><button type="button" class="ed-back">‹ All sections</button><b></b></div>`;
        $('b', box).textContent = name;
        $('.ed-back', box).addEventListener('click', () => { find.value = ''; filter(); showSections(); });
        list.append(box);
        groups.set(name, { keys: [], box, card });
      }
      const g = groups.get(name);
      g.keys.push(f.key);
      g.box.append(row(f, name));
    });
    groups.forEach((g, n) => refreshCard(n));
    // words typed on another page but not saved yet (menu and footer appear on every page)
    dirty.forEach((v, k) => { if (fields.has(k)) { setText(k, v, 'restore'); toFrame({ type: 'set', key: k, value: v }); } });
    if (openGroup && groups.has(openGroup)) openSection(openGroup, false); else showSections();
    filter();
    status();
  }

  function row(f, group) {
    const r = document.createElement('div');
    r.className = 'ed-f ed-' + f.type;
    const label = nameOf(f.key);
    if (f.type === 'text') {
      r.innerHTML = `<div class="ed-f-h"><label></label><button type="button" class="ed-undo" title="Put back the original words">↺ Original</button></div><textarea rows="1" spellcheck="true"></textarea>`;
      const t = $('textarea', r), id = 'f-' + f.key.replace(/[^a-z0-9]/gi, '-');
      t.id = id; $('label', r).htmlFor = id; $('label', r).textContent = label;
      t.value = f.value;
      t.addEventListener('input', () => { setText(f.key, t.value, 'panel'); toFrame({ type: 'set', key: f.key, value: t.value }); autosize(t); });
      t.addEventListener('focus', () => { $$('.ed-f.on', list).forEach(x => x.classList.remove('on')); r.classList.add('on'); toFrame({ type: 'show', key: f.key, noFocus: true }); });
      $('.ed-undo', r).addEventListener('click', () => { t.value = f.def; t.dispatchEvent(new Event('input')); });
    } else {
      r.innerHTML = `<button type="button" class="ed-thumb" title="See it on the page"><img alt=""></button><div><span class="ed-ph-l"></span><div class="ed-ph-btns"><button type="button" class="btn ghost sm ed-pick">Change photo</button><button type="button" class="ed-undo" title="Put back the original photo">↺ Original</button></div></div>`;
      $('.ed-ph-l', r).textContent = label;
      $('img', r).src = f.value;
      $('.ed-pick', r).addEventListener('click', () => choosePhoto(f.key));
      $('.ed-thumb', r).addEventListener('click', () => toFrame({ type: 'show', key: f.key, noFocus: true }));
      $('.ed-undo', r).addEventListener('click', () => resetPhoto(f.key));
    }
    r.dataset.find = (label + ' ' + group + ' ' + (f.type === 'text' ? f.value : '')).toLowerCase();
    const rec = Object.assign({}, f, { row: r, group });
    fields.set(f.key, rec);
    markChanged(rec);
    return r;
  }

  function setText(key, value, from) {
    const f = fields.get(key);
    if (f) {
      f.value = value;
      const t = $('textarea', f.row);
      if (from !== 'panel' && t && t.value !== value) { t.value = value; autosize(t); }
      if (from === 'frame') focusField(key);
      markChanged(f);
      f.row.dataset.find = (nameOf(key) + ' ' + f.group + ' ' + value).toLowerCase();
    }
    if (from === 'restore') return;
    dirty.set(key, value);
    status();
    // save by itself a moment after typing stops
    clearTimeout(saveTimer);
    saveTimer = setTimeout(() => save(true), 1500);
  }

  function filter() {
    const q = find.value.trim().toLowerCase();
    if (!q) { if (list.dataset.mode === 'search') showSections(); return; }
    list.dataset.mode = 'search';
    $('.ed-secs', list).hidden = true;
    groups.forEach(g => {
      let any = false;
      $$('.ed-f', g.box).forEach(r => { const hit = r.dataset.find.includes(q); r.hidden = !hit; any ||= hit; });
      g.box.hidden = !any;
    });
  }
  find.addEventListener('input', () => {
    if (!find.value.trim()) { $$('.ed-f', list).forEach(r => r.hidden = false); if (openGroup) openSection(openGroup, false); else showSections(); return; }
    filter();
  });

  /* ---------- photos ---------- */
  function choosePhoto(key) { fileIn.dataset.key = key; fileIn.value = ''; fileIn.click(); }
  fileIn.addEventListener('change', async () => {
    const file = fileIn.files[0], key = fileIn.dataset.key;
    if (!file || !key) return;
    if (file.size > 15 * 1024 * 1024) { status('That photo is too big (over 15 MB). Please choose a smaller one.', 'err', 6000); return; }
    const fd = new FormData(); fd.append('key', key); fd.append('photo', file);
    busy = true; status('Uploading your photo…', 'busy');
    try { photoDone(key, await post(ed.dataset.upload, fd), 'New photo added'); }
    catch (err) { busy = false; status(err.message, 'err', 8000); }
  });
  async function resetPhoto(key) {
    const f = fields.get(key); if (!f) return;
    const fd = new FormData(); fd.append('key', key); fd.append('default', f.def);
    busy = true; status('Putting the original photo back…', 'busy');
    try { photoDone(key, await post(ed.dataset.reset, fd), 'Original photo is back'); }
    catch (err) { busy = false; status(err.message, 'err', 8000); }
  }
  function photoDone(key, d, msg) {
    busy = false;
    pending = d.pending;
    const f = fields.get(key);
    if (f) { f.value = d.url; $('img', f.row).src = d.url; markChanged(f); focusField(key); }
    toFrame({ type: 'set', key, url: d.url });
    status(`✓ ${msg} · press Publish to show it on the website`, 'draft', 4000);
  }

  /* ---------- save, publish, undo ---------- */
  async function save(quiet) {
    clearTimeout(saveTimer);
    if (!dirty.size) return true;
    if (busy) { saveTimer = setTimeout(() => save(true), 800); return false; }
    busy = true; if (!quiet) status('Saving…', 'busy');
    const sent = new Map(dirty);
    try {
      const d = await post(ed.dataset.save, { fields: Object.fromEntries(sent) }, true);
      sent.forEach((v, k) => { if (dirty.get(k) === v) dirty.delete(k); });
      pending = d.pending; busy = false;
      status();
      return true;
    } catch (err) { busy = false; status(err.message, 'err', 8000); return false; }
  }
  async function publish() {
    if (busy) return;
    if (dirty.size && !(await save())) return;
    busy = true; status('Publishing…', 'busy');
    try {
      const d = await post(ed.dataset.publish, new FormData());
      pending = 0; busy = false;
      status(d.published ? '🎉 Published! Your changes are on the website now' : '✓ Your website is up to date', 'ok', 5000);
    } catch (err) { busy = false; status(err.message, 'err', 8000); }
  }
  async function discard() {
    const dlg = $('#confirm');
    $('#confirmText').textContent = 'Undo every change you haven’t published yet? Your website stays exactly as visitors see it now.';
    $('#confirmOk').textContent = 'Undo changes';
    dlg.returnValue = '';
    dlg.showModal();
    await new Promise(r => dlg.addEventListener('close', r, { once: true }));
    $('#confirmOk').textContent = 'Delete';
    if (dlg.returnValue !== 'ok') return;
    clearTimeout(saveTimer);
    busy = true; status('Undoing…', 'busy');
    try {
      await post(ed.dataset.discard, new FormData());
      dirty.clear(); pending = 0; busy = false;
      frame.src = frameUrl(curPath);
      status('↺ Changes undone', 'ok', 3000);
    } catch (err) { busy = false; status(err.message, 'err', 8000); }
  }
  btnSave.addEventListener('click', () => save());
  btnPub.addEventListener('click', publish);
  btnDiscard.addEventListener('click', discard);
  document.addEventListener('keydown', e => { if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 's') { e.preventDefault(); save(); } });
  window.addEventListener('beforeunload', e => { if (dirty.size) { save(true); e.preventDefault(); e.returnValue = ''; } });

  /* ---------- first-time help ---------- */
  const tip = $('#edTip');
  if (!localStorage.getItem('mathi-ed-tip')) tip.hidden = false;
  $('#edTipOk').addEventListener('click', () => { tip.hidden = true; localStorage.setItem('mathi-ed-tip', '1'); });

  /* ---------- pages, preview size, layout ---------- */
  pageSel.addEventListener('change', async () => { await save(true); openGroup = null; frame.src = frameUrl(pageSel.value); });

  let width = +(localStorage.getItem('mathi-pv-width') || (innerWidth < 700 ? 390 : innerWidth < 1100 ? 820 : 1440));
  function fit() {
    const avail = stage.clientWidth - 2;
    // a computer preview uses the room available (between 1280 and 1680 wide) so there are no empty bars
    const w = width >= 1000 ? Math.max(1280, Math.min(1680, avail)) : width;
    const scale = Math.min(1, avail / w);
    const h = Math.max(stage.clientHeight - (width < 1000 ? 30 : 2), 360);
    device.style.width = w + 'px';
    device.style.height = (h / scale) + 'px';
    device.style.transform = `scale(${scale})`;
    device.style.marginLeft = Math.max(0, (avail - w * scale) / 2) + 'px';
    $$('.pv-devices button', ed).forEach(b => b.classList.toggle('on', +b.dataset.w === width));
    ed.dataset.device = width < 600 ? 'phone' : width < 1000 ? 'tablet' : 'desktop';
  }
  $$('.pv-devices button', ed).forEach(b => b.addEventListener('click', () => { width = +b.dataset.w; localStorage.setItem('mathi-pv-width', width); fit(); }));
  $$('.ed-tabs button', ed).forEach(b => b.addEventListener('click', () => {
    ed.dataset.view = b.dataset.show;
    $$('.ed-tabs button', ed).forEach(x => x.setAttribute('aria-selected', String(x === b)));
    requestAnimationFrame(fit);
  }));
  new ResizeObserver(fit).observe(stage);
  window.addEventListener('resize', fit);

  frame.src = frameUrl(pageSel.value);
  fit();
  status();
})();
