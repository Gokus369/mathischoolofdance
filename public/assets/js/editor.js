/* Mathi admin — Edit website.
   Left: every text and photo on the page. Right: the page itself, editable in place (see cms-edit.js).
   Changes are kept here until "Save draft"; "Publish" makes saved drafts live. */
(() => {
  const ed = document.querySelector('.ed');
  if (!ed) return;
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];

  const frame = $('#edFrame'), stage = $('#edStage'), device = $('#edDevice');
  const list = $('#edList'), statusEl = $('#edStatus'), pageSel = $('#edPage'), fileIn = $('#edFile'), find = $('#edFind');
  const btnSave = $('#edSave'), btnPub = $('#edPublish'), btnDiscard = $('#edDiscard'), openLink = $('#edOpen');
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
    catch { throw new Error(res && (res.status === 403 || res.redirected) ? 'Your session has ended. Please reload this page and sign in again. Unsaved text is still shown here.' : 'Could not reach the website. Check your connection and try again.'); }
    takeCsrf(data);
    if (!res.ok) throw new Error(data.error || 'Something went wrong. Please try again.');
    return data;
  }

  /* ---------- state ---------- */
  const fields = new Map();          // key -> {type, value, def, place, row}
  const dirty = new Map();           // key -> text not saved yet
  let pending = +ed.dataset.pending; // drafts saved on the server, not live yet
  let busy = false, curPath = pageSel.value;

  function status(msg, kind) {
    if (msg) { statusEl.textContent = msg; statusEl.dataset.kind = kind || ''; }
    else if (dirty.size) { statusEl.textContent = `${dirty.size} unsaved change${dirty.size > 1 ? 's' : ''}`; statusEl.dataset.kind = 'warn'; }
    else if (pending) { statusEl.textContent = `Draft saved · ${pending} change${pending > 1 ? 's' : ''} not live yet`; statusEl.dataset.kind = 'draft'; }
    else { statusEl.textContent = 'Everything is live'; statusEl.dataset.kind = 'ok'; }
    btnSave.disabled = busy || !dirty.size;
    btnPub.disabled = busy || (!dirty.size && !pending);
    btnDiscard.disabled = busy || (!dirty.size && !pending);
    const pill = $('.side-nav a[href$="admin/editor"] .pill');
    if (pill) { pill.textContent = pending; pill.hidden = !pending; }
  }

  /* ---------- names people understand ---------- */
  const GROUPS = {
    hero: 'Opening picture', about: 'About', ribbon: 'Moving ribbon of words', upcoming: 'Upcoming programs', founder: 'Founder',
    moments: 'Moments with Nandini', watch: 'Performance video', courses: 'Classes', coursebox: 'Class pop-ups (all classes)',
    margam: 'The Margam', previous: 'Previous programs', gallery: 'Gallery', board: 'Beyond the classroom', reviews: 'Reviews',
    enquire: 'Enquiry', menu: 'Top menu', footer: 'Footer', page_programs: 'Page header', page_gallery: 'Page header', page_register: 'Registration page'
  };
  const NAMES = {
    title: 'Heading', label: 'Small heading', eyebrow: 'Small heading', text: 'Text', photo: 'Photo', button: 'Button', link: 'Link',
    quote: 'Quote', signature: 'Signature', tagline: 'Tagline', scroll: 'Scroll hint', note: 'Note under the button', empty: 'Text when there are none',
    lovedby: 'Line beside the stars', discover: '“Discover” link', name: 'Name', tag: 'Tag', brief: 'At a glance', glance: '“At a glance” heading',
    history: '“History” heading', learn: '“What you’ll learn” heading', register: 'Register button', whatsapp: 'WhatsApp button',
    rights: 'Copyright line', question: 'Question above the button', steps_label: 'Steps heading', photo_alt: 'Photo description (for screen readers)',
    about: 'About', classes: 'Classes', programs: 'Programs', gallery: 'Gallery', contact: 'Contact', join: 'Join a class', reviews: 'Reviews'
  };
  const cap = s => s.charAt(0).toUpperCase() + s.slice(1);
  function groupOf(key) {
    const p = key.split('.');
    if (p[0] === 'course' && p.length > 2) return 'Class: ' + cap(p[1].replace(/-/g, ' '));
    return GROUPS[p[0]] || cap(p[0].replace(/_/g, ' '));
  }
  function nameOf(key) {
    const last = key.split('.').pop();
    if (NAMES[last]) return NAMES[last];
    let m = last.match(/^photo_(tablet|phone)$/);
    if (m) return `Photo on a ${m[1]}`;
    m = last.match(/^([a-z]+?)(\d+)(?:_([a-z]+))?$/);
    if (m) {
      const base = { step: 'Step', pillar: 'Pillar', card: 'Card', fact: 'Fact', history: 'History paragraph', learn: 'Learn item', photo: 'Photo', word: 'Word', text: 'Text', button: 'Button', caption: 'Caption' }[m[1]] || cap(m[1]);
      const suf = { text: 'description', sub: 'subtitle', label: 'label' }[m[3]] || '';
      return `${base} ${m[2]}${suf ? ' ' + suf : ''}`;
    }
    return cap(last.replace(/_/g, ' '));
  }

  /* ---------- talking to the preview ---------- */
  const toFrame = msg => frame.contentWindow && frame.contentWindow.postMessage(Object.assign({ cms: true }, msg), ORIGIN);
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
    else if (d.type === 'focus') { const f = fields.get(d.key); if (f) highlight(f.row); }
    else if (d.type === 'pick') choosePhoto(d.key);
    else if (d.type === 'note') status(d.text, 'warn');
  });

  /* ---------- the list on the left ---------- */
  function autosize(t) { t.style.height = 'auto'; t.style.height = (t.scrollHeight + 2) + 'px'; }
  function highlight(row) {
    $$('.ed-f.on', list).forEach(r => r.classList.remove('on'));
    row.classList.add('on');
    const g = row.closest('details'); if (g) g.open = true;
    row.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
  }
  function markChanged(f) { f.row.classList.toggle('changed', f.type === 'text' ? f.value !== f.def : !f.value.includes(f.def.replace(location.origin, '').split('?')[0])); }

  function build(d) {
    curPath = (d.path || '/').replace(BASE.replace(location.origin, ''), '') || '/';
    const opt = [...pageSel.options].find(o => '/' + o.value.replace(/^\//, '') === curPath || (o.value === '/' && curPath === '/'));
    if (opt) pageSel.value = opt.value;
    openLink.href = BASE + curPath;
    fields.clear();
    list.innerHTML = '';
    if (!d.fields.length) { list.innerHTML = '<p class="ed-empty">Nothing on this page can be edited here. Programs, photos and reviews have their own pages in the menu.</p>'; status(); return; }
    const groups = new Map();
    d.fields.forEach(f => { const g = groupOf(f.key); if (!groups.has(g)) groups.set(g, []); groups.get(g).push(f); });
    let first = true;
    groups.forEach((items, g) => {
      const box = document.createElement('details');
      box.className = 'ed-g'; box.open = first; first = false;
      box.innerHTML = `<summary>${g}<small>${items.length}</small></summary>`;
      items.forEach(f => box.append(row(f)));
      list.append(box);
    });
    // text typed on another page but not saved yet (menu and footer appear on every page)
    dirty.forEach((v, k) => { if (fields.has(k)) { setText(k, v, 'restore'); toFrame({ type: 'set', key: k, value: v }); } });
    filter();
    status();
  }

  function row(f) {
    const r = document.createElement('div');
    r.className = 'ed-f ed-' + f.type;
    const label = nameOf(f.key);
    if (f.type === 'text') {
      r.innerHTML = `<div class="ed-f-h"><span>${label}</span><button type="button" class="ed-undo" title="Put back the original words">Original</button></div><textarea rows="1" spellcheck="true"></textarea>`;
      const t = $('textarea', r);
      t.value = f.value;
      t.addEventListener('input', () => { setText(f.key, t.value, 'panel'); toFrame({ type: 'set', key: f.key, value: t.value }); autosize(t); });
      t.addEventListener('focus', () => { highlight(r); toFrame({ type: 'show', key: f.key }); });
      t.addEventListener('keydown', e => { if ((e.ctrlKey || e.metaKey) && e.key === 's') { e.preventDefault(); save(); } });
      $('.ed-undo', r).addEventListener('click', () => { t.value = f.def; t.dispatchEvent(new Event('input')); });
      requestAnimationFrame(() => autosize(t));
    } else {
      r.innerHTML = `<img alt="" loading="lazy"><div><span>${label}</span><div class="ed-ph-btns"><button type="button" class="btn ghost sm ed-pick">Change photo</button><button type="button" class="ed-undo" title="Put back the original photo">Original</button></div></div>`;
      $('img', r).src = f.value;
      $('.ed-pick', r).addEventListener('click', () => choosePhoto(f.key));
      $('img', r).addEventListener('click', () => toFrame({ type: 'show', key: f.key }));
      $('.ed-undo', r).addEventListener('click', () => resetPhoto(f.key));
    }
    r.dataset.find = (label + ' ' + groupOf(f.key) + ' ' + (f.type === 'text' ? f.value : '')).toLowerCase();
    fields.set(f.key, Object.assign({}, f, { row: r }));
    markChanged(fields.get(f.key));
    return r;
  }

  function setText(key, value, from) {
    const f = fields.get(key);
    if (f) {
      f.value = value;
      const t = $('textarea', f.row);
      if (from !== 'panel' && t && t.value !== value) { t.value = value; autosize(t); }
      if (from === 'frame') highlight(f.row);
      markChanged(f);
      f.row.dataset.find = (nameOf(key) + ' ' + groupOf(key) + ' ' + value).toLowerCase();
    }
    if (from !== 'restore') dirty.set(key, value);
    status();
  }

  function filter() {
    const q = find.value.trim().toLowerCase();
    $$('.ed-g', list).forEach(g => {
      let any = false;
      $$('.ed-f', g).forEach(r => { const hit = !q || r.dataset.find.includes(q); r.hidden = !hit; any ||= hit; });
      g.hidden = !any;
      if (q && any) g.open = true;
    });
  }
  find.addEventListener('input', filter);

  /* ---------- photos ---------- */
  function choosePhoto(key) { fileIn.dataset.key = key; fileIn.value = ''; fileIn.click(); }
  fileIn.addEventListener('change', async () => {
    const file = fileIn.files[0], key = fileIn.dataset.key;
    if (!file || !key) return;
    if (file.size > 15 * 1024 * 1024) { status('That photo is over 15 MB. Please choose a smaller one.', 'err'); return; }
    const fd = new FormData(); fd.append('key', key); fd.append('photo', file);
    busy = true; status('Uploading photo…', 'busy');
    try { photoDone(key, await post(ed.dataset.upload, fd)); }
    catch (err) { busy = false; status(err.message, 'err'); }
  });
  async function resetPhoto(key) {
    const f = fields.get(key); if (!f) return;
    const fd = new FormData(); fd.append('key', key); fd.append('default', f.def);
    busy = true; status('Putting the original photo back…', 'busy');
    try { photoDone(key, await post(ed.dataset.reset, fd)); }
    catch (err) { busy = false; status(err.message, 'err'); }
  }
  function photoDone(key, d) {
    busy = false;
    pending = d.pending;
    const f = fields.get(key);
    if (f) { f.value = d.url; $('img', f.row).src = d.url; markChanged(f); }
    toFrame({ type: 'set', key, url: d.url });
    status('Photo changed · saved as a draft', 'draft');
    setTimeout(() => status(), 2500);
  }

  /* ---------- save, publish, discard ---------- */
  async function save() {
    if (!dirty.size || busy) return true;
    busy = true; status('Saving…', 'busy');
    const sent = new Map(dirty);
    try {
      const d = await post(ed.dataset.save, { fields: Object.fromEntries(sent) }, true);
      sent.forEach((v, k) => { if (dirty.get(k) === v) dirty.delete(k); });
      pending = d.pending; busy = false;
      status('Draft saved · visitors still see the old version until you publish', 'draft');
      setTimeout(() => status(), 3000);
      return true;
    } catch (err) { busy = false; status(err.message, 'err'); return false; }
  }
  async function publish() {
    if (busy) return;
    if (dirty.size && !(await save())) return;
    busy = true; status('Publishing…', 'busy');
    try {
      const d = await post(ed.dataset.publish, new FormData());
      pending = 0; busy = false;
      status(d.published ? `Published · ${d.published} change${d.published > 1 ? 's are' : ' is'} live now` : 'Everything is already live', 'ok');
      setTimeout(() => status(), 4000);
    } catch (err) { busy = false; status(err.message, 'err'); }
  }
  async function discard() {
    const dlg = $('#confirm');
    $('#confirmText').textContent = 'Throw away every change that is not published yet? The website stays as visitors see it now.';
    $('#confirmOk').textContent = 'Discard changes';
    dlg.returnValue = '';
    dlg.showModal();
    await new Promise(r => dlg.addEventListener('close', r, { once: true }));
    $('#confirmOk').textContent = 'Delete';
    if (dlg.returnValue !== 'ok') return;
    busy = true; status('Discarding…', 'busy');
    try {
      await post(ed.dataset.discard, new FormData());
      dirty.clear(); pending = 0; busy = false;
      frame.src = frameUrl(curPath);
      status('Changes discarded', 'ok'); setTimeout(() => status(), 2500);
    } catch (err) { busy = false; status(err.message, 'err'); }
  }
  btnSave.addEventListener('click', save);
  btnPub.addEventListener('click', publish);
  btnDiscard.addEventListener('click', discard);
  document.addEventListener('keydown', e => { if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 's') { e.preventDefault(); save(); } });
  window.addEventListener('beforeunload', e => { if (dirty.size) { e.preventDefault(); e.returnValue = ''; } });

  /* ---------- pages, screen sizes, layout ---------- */
  pageSel.addEventListener('change', async () => { await save(); frame.src = frameUrl(pageSel.value); });
  frame.addEventListener('load', () => { if (!fields.size) status(); });

  // start with the preview the size of the screen being used (phone shows the phone layout), unless chosen before
  let width = +(localStorage.getItem('mathi-pv-width') || (innerWidth < 700 ? 390 : innerWidth < 1100 ? 820 : 1440));
  function fit() {
    const avail = stage.clientWidth - 2;
    const scale = Math.min(1, avail / width);
    const h = Math.max(stage.clientHeight - 2, 360);
    device.style.width = width + 'px';
    device.style.height = (h / scale) + 'px';
    device.style.transform = `scale(${scale})`;
    device.style.marginLeft = Math.max(0, (avail - width * scale) / 2) + 'px';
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
