<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<?php use App\Models\GalleryModel; $v = static fn (string $k) => old($k, (string) ($g[$k] ?? '')); ?>
<form method="post" action="<?= site_url('admin/gallery/' . $g['id']) ?>" class="form-layout">
  <?= csrf_field() ?>
  <div class="form-main">
    <section class="card photo-big"><img src="<?= esc(upload_url($g['image'])) ?>" alt="<?= esc($g['title']) ?>"><p class="hint"><?= (int) $g['width'] ?> × <?= (int) $g['height'] ?> px · added <?= date('j M Y', strtotime($g['created_at'])) ?></p></section>
  </div>
  <aside class="form-side">
    <section class="card">
      <h2 class="card-title">Photo details</h2>
      <label class="field"><span>Title</span><input type="text" name="title" value="<?= esc($v('title')) ?>" maxlength="160"><?= field_error('title') ?></label>
      <label class="field"><span>Caption</span><textarea name="caption" rows="3" maxlength="500"><?= esc($v('caption')) ?></textarea><?= field_error('caption') ?></label>
      <label class="field"><span>Category</span><select name="category"><?php foreach (GalleryModel::CATEGORIES as $c): ?><option<?= $v('category') === $c ? ' selected' : '' ?>><?= $c ?></option><?php endforeach ?></select></label>
      <label class="field"><span>Program</span><select name="program_id"><option value="">None</option><?php foreach ($programs as $pr): ?><option value="<?= $pr['id'] ?>"<?= $v('program_id') == $pr['id'] ? ' selected' : '' ?>><?= esc($pr['title']) ?> (<?= date('M Y', strtotime($pr['start_date'])) ?>)</option><?php endforeach ?></select></label>
      <label class="switch"><input type="checkbox" name="is_published" value="1"<?= $g['is_published'] ? ' checked' : '' ?>><i></i><span>Show on website</span></label>
      <button class="btn primary wide" type="submit">Save photo</button>
    </section>
    <a href="<?= site_url('admin/gallery') ?>" class="btn ghost wide">← Back to gallery</a>
    <button type="submit" form="del" class="btn danger-ghost wide"><?= admin_icon('trash') ?> Delete photo</button>
  </aside>
</form>
<form id="del" method="post" action="<?= site_url('admin/gallery/' . $g['id'] . '/delete') ?>" data-confirm="Delete this photo? This can’t be undone."><?= csrf_field() ?></form>
<?= $this->endSection() ?>
