<?= $this->extend('admin/layout') ?>
<?= $this->section('actions') ?>
<a href="<?= site_url($start === '/' ? '' : $start) ?>" class="btn ghost" target="_blank" rel="noopener" id="pvOpen"><?= admin_icon('external') ?> Open in new tab</a>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="pv" data-base="<?= esc(rtrim(site_url('/'), '/')) ?>">
  <div class="pv-bar">
    <label class="pv-page">
      <span class="sr-only">Page</span>
      <select id="pvPage">
        <?php foreach ($pages as $path => $label): ?>
          <option value="<?= esc($path) ?>"<?= $path === $start ? ' selected' : '' ?>><?= esc($label) ?></option>
        <?php endforeach ?>
      </select>
    </label>

    <div class="pv-devices" role="group" aria-label="Screen size">
      <button type="button" data-w="1440" class="on" title="Desktop (1440px)"><?= admin_icon('monitor') ?><span>Desktop</span></button>
      <button type="button" data-w="820" title="Tablet (820px)"><?= admin_icon('tablet') ?><span>Tablet</span></button>
      <button type="button" data-w="390" title="Phone (390px)"><?= admin_icon('phone') ?><span>Phone</span></button>
    </div>

    <button type="button" class="btn ghost sm" id="pvReload"><?= admin_icon('refresh') ?> Refresh</button>
    <span class="pv-status" id="pvStatus" aria-live="polite">Updates by itself when you save in another admin tab</span>
  </div>

  <div class="pv-stage" id="pvStage">
    <div class="pv-device" id="pvDevice">
      <iframe id="pvFrame" title="Website preview" src="<?= site_url($start === '/' ? '' : $start) ?>"></iframe>
    </div>
  </div>
  <p class="pv-tip">Tip: open this page in a second window next to the editor. Each time you save a program, photo or setting, the preview reloads on the same page.</p>
</div>
<?= $this->endSection() ?>
