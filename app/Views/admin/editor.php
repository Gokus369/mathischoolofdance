<?= $this->extend('admin/layout') ?>
<?= $this->section('actions') ?>
<a href="<?= site_url('admin/settings') ?>" class="btn ghost sm" title="Phone, email, address, social links"><?= admin_icon('settings') ?> Contact details</a>
<a href="<?= site_url($start === '/' ? '' : $start) ?>" class="btn ghost sm" target="_blank" rel="noopener" id="edOpen"><?= admin_icon('external') ?> View live site</a>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="ed" data-view="panel"
     data-base="<?= esc(rtrim(site_url('/'), '/')) ?>"
     data-save="<?= site_url('admin/editor/save') ?>"
     data-upload="<?= site_url('admin/editor/upload') ?>"
     data-reset="<?= site_url('admin/editor/reset-photo') ?>"
     data-publish="<?= site_url('admin/editor/publish') ?>"
     data-discard="<?= site_url('admin/editor/discard') ?>"
     data-pending="<?= (int) $pending ?>">

  <div class="ed-bar">
    <label class="pv-page">
      <span class="sr-only">Page</span>
      <select id="edPage">
        <?php foreach ($pages as $path => $label): ?>
          <option value="<?= esc($path) ?>"<?= $path === $start ? ' selected' : '' ?>><?= esc($label) ?></option>
        <?php endforeach ?>
      </select>
    </label>
    <div class="pv-devices" role="group" aria-label="Screen size">
      <button type="button" data-w="1440" class="on" title="Computer"><?= admin_icon('monitor') ?><span>Desktop</span></button>
      <button type="button" data-w="820" title="Tablet"><?= admin_icon('tablet') ?><span>Tablet</span></button>
      <button type="button" data-w="390" title="Phone"><?= admin_icon('phone') ?><span>Phone</span></button>
    </div>
    <span class="ed-status" id="edStatus" aria-live="polite"></span>
    <div class="ed-actions">
      <button type="button" class="btn ghost sm" id="edDiscard" title="Throw away changes that are not published yet">Discard</button>
      <button type="button" class="btn ghost sm" id="edSave" title="Save as a draft (Ctrl+S). Visitors don't see drafts.">Save draft</button>
      <button type="button" class="btn primary sm" id="edPublish" title="Make your changes live on the website">Publish</button>
    </div>
  </div>

  <div class="ed-tabs" role="tablist" aria-label="Editor view">
    <button type="button" role="tab" data-show="panel" aria-selected="true">Edit</button>
    <button type="button" role="tab" data-show="preview" aria-selected="false">Preview</button>
  </div>

  <div class="ed-body">
    <aside class="ed-panel" aria-label="Text and photos on this page">
      <div class="ed-find"><input type="search" id="edFind" placeholder="Find text on this page…" aria-label="Find text on this page"></div>
      <div class="ed-list" id="edList"><p class="ed-empty">Loading the page…</p></div>
      <p class="ed-help">Click any words in the preview and type, or edit them here. Write <b>*word*</b> for <em>italics</em> and <b>**word**</b> for <strong>bold</strong>. Press <b>Shift + Enter</b> in the preview for a new line.</p>
    </aside>
    <div class="ed-stage" id="edStage">
      <div class="ed-device" id="edDevice">
        <iframe id="edFrame" title="Website preview (editable)"></iframe>
      </div>
    </div>
  </div>
  <input type="file" id="edFile" accept="image/jpeg,image/png,image/webp" hidden>
</div>
<script src="<?= base_url('assets/js/editor.js') ?>?v=<?= @filemtime(FCPATH . 'assets/js/editor.js') ?>" defer></script>
<?= $this->endSection() ?>
