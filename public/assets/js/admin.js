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
    input.addEventListener('change', () => {
      const f = input.files[0]; if (!f) return;
      img.src = URL.createObjectURL(f); img.hidden = false; empty.hidden = true;
    });
  });

  /* ---- Multiple image preview (gallery upload) ---- */
  $$('[data-preview-multi]').forEach(box => {
    const input = $('input[type=file]', box), list = $('.drop-list', box), empty = $('.drop-empty', box);
    input.addEventListener('change', () => {
      list.innerHTML = '';
      [...input.files].forEach(f => { const i = new Image(); i.src = URL.createObjectURL(f); list.append(i); });
      list.hidden = !input.files.length; empty.hidden = !!input.files.length;
    });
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
})();
