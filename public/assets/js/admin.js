/* Mathi admin */
(() => {
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];

  /* ---- Mobile sidebar ---- */
  $('#menuBtn')?.addEventListener('click', () => document.body.classList.add('nav-open'));
  $('#scrim')?.addEventListener('click', () => document.body.classList.remove('nav-open'));

  /* ---- Flash messages ---- */
  $$('.flash .x').forEach(b => b.addEventListener('click', () => b.parentElement.remove()));
  $$('.main > .flash.ok').forEach(f => setTimeout(() => {
    f.style.transition = 'opacity .6s'; f.style.opacity = '0';
    setTimeout(() => f.remove(), 700);
  }, 7000));

  /* ---- Confirm before destructive forms ---- */
  const dlg = $('#confirm');
  $$('form[data-confirm]').forEach(form => {
    form.addEventListener('submit', e => {
      if (form.dataset.ok === '1' || !dlg) return;
      e.preventDefault();
      $('#confirmText').textContent = form.dataset.confirm;
      dlg.showModal();
      dlg.addEventListener('close', function once() {
        dlg.removeEventListener('close', once);
        if (dlg.returnValue === 'ok') { form.dataset.ok = '1'; form.requestSubmit ? form.requestSubmit() : form.submit(); }
      });
    });
  });

  /* ---- Character counters ---- */
  $$('[data-count]').forEach(el => {
    const max = +el.getAttribute('maxlength');
    const c = document.createElement('div'); c.className = 'count';
    el.after(c);
    const upd = () => { c.textContent = `${el.value.length} / ${max}`; c.classList.toggle('over', el.value.length > max * .95); };
    el.addEventListener('input', upd); upd();
  });

  /* ---- Live search-preview ---- */
  $$('[data-mirror]').forEach(out => {
    const src = document.querySelector(`[name="${out.dataset.mirror}"]`);
    src?.addEventListener('input', () => { out.textContent = src.value; });
  });

  /* ---- Single image preview (poster) ---- */
  $$('[data-preview]').forEach(box => {
    const input = $('input[type=file]', box), img = $('img', box), empty = $('.drop-empty', box);
    const x = $('.drop-x', box);
    const original = img.getAttribute('src') || '';
    const removeBox = $('[name=remove_poster]', box.closest('.card'));
    const show = (src) => {
      img.hidden = !src; empty.hidden = !!src; if (src) img.src = src;
      if (x) x.hidden = !src;
    };
    input.addEventListener('change', () => {
      const f = input.files[0]; if (!f) return;
      if (removeBox) removeBox.checked = false;
      show(URL.createObjectURL(f));
    });
    x?.addEventListener('click', e => {
      e.preventDefault(); e.stopPropagation();
      if (input.files.length) {          // undo the newly chosen file, back to the saved poster
        input.value = '';
        show(removeBox?.checked ? '' : original);
      } else if (original && removeBox) { // remove the saved poster (applied on Save)
        removeBox.checked = true; show('');
      }
    });
    removeBox?.addEventListener('change', () => { if (!input.files.length) show(removeBox.checked ? '' : original); });
  });

  /* ---- Multiple image preview (gallery upload), each removable ---- */
  $$('[data-preview-multi]').forEach(box => {
    const input = $('input[type=file]', box), list = $('.drop-list', box), empty = $('.drop-empty', box);
    const clearAll = $('.drop-clear', box);
    let files = [];
    const xBtn = (label, onClick) => {
      const b = document.createElement('button');
      b.type = 'button'; b.className = 'drop-x'; b.title = label; b.setAttribute('aria-label', label); b.textContent = '×';
      b.addEventListener('click', e => { e.preventDefault(); e.stopPropagation(); onClick(); });
      return b;
    };
    function render() {
      $$('img', list).forEach(i => URL.revokeObjectURL(i.src));
      list.innerHTML = '';
      files.forEach((f, n) => {
        const t = document.createElement('div'); t.className = 'drop-thumb';
        const i = new Image(); i.src = URL.createObjectURL(f); i.alt = '';
        t.append(i, xBtn('Remove ' + f.name, () => { files.splice(n, 1); sync(); }));
        list.append(t);
      });
      list.hidden = !files.length; empty.hidden = !!files.length;
      if (clearAll) clearAll.hidden = files.length < 2;
    }
    function sync() {
      const dt = new DataTransfer(); files.forEach(f => dt.items.add(f));
      input.files = dt.files; render();
    }
    input.addEventListener('change', () => { files = [...input.files]; render(); });
    clearAll?.addEventListener('click', e => { e.preventDefault(); e.stopPropagation(); files = []; sync(); });
  });
  $$('.drop').forEach(d => {
    ['dragenter', 'dragover'].forEach(ev => d.addEventListener(ev, () => d.classList.add('over')));
    ['dragleave', 'drop'].forEach(ev => d.addEventListener(ev, () => d.classList.remove('over')));
  });

  /* ---- Drag-and-drop ordering of gallery photos ---- */
  const grid = $('[data-sortable]');
  if (grid) {
    let dragEl = null;
    const csrfName = $('meta[name=csrf-name]').content;
    const csrfMeta = $('meta[name=csrf-hash]');
    grid.addEventListener('dragstart', e => {
      dragEl = e.target.closest('li'); if (!dragEl) return;
      dragEl.classList.add('dragging'); e.dataTransfer.effectAllowed = 'move';
    });
    grid.addEventListener('dragover', e => {
      e.preventDefault();
      const over = e.target.closest('li');
      if (!over || over === dragEl) return;
      const r = over.getBoundingClientRect();
      const after = (e.clientX - r.left) > r.width / 2;
      over.parentNode.insertBefore(dragEl, after ? over.nextSibling : over);
    });
    grid.addEventListener('dragend', async () => {
      if (!dragEl) return;
      dragEl.classList.remove('dragging'); dragEl = null;
      const body = new URLSearchParams();
      $$('li', grid).forEach(li => body.append('ids[]', li.dataset.id));
      body.append(csrfName, csrfMeta.content);
      try {
        const res = await fetch(grid.dataset.sortable, { method: 'POST', body, headers: { 'X-Requested-With': 'XMLHttpRequest' } });
        const data = await res.json();
        if (data.csrf) { csrfMeta.content = data.csrf; $$(`input[name="${csrfName}"]`).forEach(i => i.value = data.csrf); }
        toast(data.ok ? 'Order saved' : 'Could not save the order');
        if (data.ok) siteChanged();
      } catch { toast('Could not save the order'); }
    });
  }

  function toast(msg) {
    const t = document.createElement('div');
    t.className = 'flash ok'; t.textContent = msg;
    Object.assign(t.style, { position: 'fixed', right: '24px', bottom: '24px', margin: 0, zIndex: 50, paddingRight: '18px' });
    document.body.append(t);
    setTimeout(() => t.remove(), 2200);
  }

  /* ---------- Live preview ---------- */
  // Every successful save tells open preview tabs to reload.
  const channel = 'BroadcastChannel' in window ? new BroadcastChannel('mathi-site') : null;
  function siteChanged() {
    if (channel) channel.postMessage({ type: 'changed', at: Date.now() });
    try { localStorage.setItem('mathi-site-changed', String(Date.now())); } catch {}
  }
  if (document.body.hasAttribute('data-saved')) siteChanged();

  const pv = $('.pv');
  if (pv) {
    const base = pv.dataset.base;
    const frame = $('#pvFrame'), stage = $('#pvStage'), device = $('#pvDevice');
    const pageSel = $('#pvPage'), status = $('#pvStatus'), openBtn = $('#pvOpen');
    let width = +(localStorage.getItem('mathi-pv-width') || 1440);

    const urlFor = path => base + '/' + (path === '/' ? '' : path);
    // The page inside the frame (same site), e.g. "/gallery?c=Classes"
    const framePath = () => { try { const l = frame.contentWindow.location; return l.pathname + l.search + l.hash; } catch { return null; } };

    function fit() {
      const avail = stage.clientWidth - 2;
      const scale = Math.min(1, avail / width);
      const h = Math.max(stage.clientHeight - 2, 400);
      device.style.width = width + 'px';
      device.style.height = (h / scale) + 'px';
      device.style.transform = `scale(${scale})`;
      device.style.marginLeft = Math.max(0, (avail - width * scale) / 2) + 'px';
      $$('.pv-devices button').forEach(b => b.classList.toggle('on', +b.dataset.w === width));
      pv.dataset.device = width < 600 ? 'phone' : width < 1000 ? 'tablet' : 'desktop';
    }
    function reload(note) {
      // reload whichever page is showing in the preview
      try { frame.contentWindow.location.reload(); } catch { frame.src = frame.src; }
      if (note) { status.textContent = note; status.classList.add('flash-in'); setTimeout(() => status.classList.remove('flash-in'), 1600); }
    }

    $$('.pv-devices button').forEach(b => b.addEventListener('click', () => {
      width = +b.dataset.w; localStorage.setItem('mathi-pv-width', width); fit();
    }));
    pageSel.addEventListener('change', () => { frame.src = urlFor(pageSel.value); });
    $('#pvReload').addEventListener('click', () => reload('Refreshed'));
    frame.addEventListener('load', () => {
      const path = framePath();
      if (path) openBtn.href = location.origin + path;
    });
    if (channel) channel.addEventListener('message', e => { if (e.data && e.data.type === 'changed') reload('Saved changes shown · ' + new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })); });
    window.addEventListener('storage', e => { if (!channel && e.key === 'mathi-site-changed') reload('Saved changes shown'); });
    window.addEventListener('resize', fit);
    fit();
  }
})();
