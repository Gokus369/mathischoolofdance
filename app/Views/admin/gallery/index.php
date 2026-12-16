<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<?php use App\Models\GalleryModel; ?>
<section class="card">
  <h2 class="card-title">Add photos</h2>
  <form method="post" enctype="multipart/form-data" action="<?= site_url('admin/gallery') ?>" class="upload-form">
    <?= csrf_field() ?>
    <div class="drop multi" data-preview-multi>
      <div class="drop-empty"><?= admin_icon('upload') ?><span>Drop photos here or <u>browse</u></span><small>Select several at once · JPG, PNG or WebP · up to 15 MB each · resized automatically</small></div>
      <div class="drop-list" hidden></div>
      <input type="file" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple required>
      <button type="button" class="drop-clear" hidden>Remove all</button>
    </div>
    <?= field_error('photos') ?>
    <div class="grid-3">
      <label class="field"><span>Category *</span><select name="category"><?php foreach (GalleryModel::CATEGORIES as $c): ?><option<?= old('category', $cat ?? 'Performances') === $c ? ' selected' : '' ?>><?= $c ?></option><?php endforeach ?></select></label>
      <label class="field"><span>Link to a program <i>optional</i></span><select name="program_id"><option value="">None</option><?php foreach ($programs as $pr): ?><option value="<?= $pr['id'] ?>"<?= old('program_id') == $pr['id'] ? ' selected' : '' ?>><?= esc($pr['title']) ?> (<?= date('M Y', strtotime($pr['start_date'])) ?>)</option><?php endforeach ?></select></label>
      <label class="field"><span>Title <i>optional, applied to all</i></span><input type="text" name="title" maxlength="160" value="<?= esc(old('title')) ?>"></label>
    </div>
    <div class="row-end"><button class="btn primary" type="submit"><?= admin_icon('upload') ?> Upload</button></div>
  </form>
</section>

<div class="toolbar">
  <nav class="chips">
    <a href="<?= site_url('admin/gallery') ?>" class="<?= $cat ? '' : 'on' ?>">All</a>
    <?php foreach (GalleryModel::CATEGORIES as $c): ?><a href="<?= site_url('admin/gallery?c=' . rawurlencode($c)) ?>" class="<?= $cat === $c ? 'on' : '' ?>"><?= $c ?></a><?php endforeach ?>
  </nav>
  <?php if (! $cat && count($photos) > 1): ?><span class="hint"><?= admin_icon('grip') ?> Drag photos to change their order on the website</span><?php endif ?>
</div>

<?php if ($photos): ?>
  <ul class="pgrid-admin" <?= $cat ? '' : 'data-sortable="' . site_url('admin/gallery/sort') . '"' ?>>
    <?php foreach ($photos as $g): ?>
      <li data-id="<?= $g['id'] ?>" class="<?= $g['is_published'] ? '' : 'hidden-item' ?>"<?= $cat ? '' : ' draggable="true"' ?>>
        <a href="<?= site_url('admin/gallery/' . $g['id'] . '/edit') ?>" class="ph"><img src="<?= esc(upload_url($g['thumb'] ?: $g['image'])) ?>" alt="<?= esc($g['title']) ?>" loading="lazy" draggable="false"></a>
        <div class="ph-meta">
          <div class="grow"><b><?= esc($g['title'] ?: 'Untitled') ?></b><small><?= esc($g['category']) ?><?= $g['is_published'] ? '' : ' · Hidden' ?></small></div>
          <a href="<?= site_url('admin/gallery/' . $g['id'] . '/edit') ?>" class="icon-btn sm" title="Edit"><?= admin_icon('edit') ?></a>
          <form method="post" action="<?= site_url('admin/gallery/' . $g['id'] . '/delete') ?>" class="inline" data-confirm="Delete this photo from the gallery?"><?= csrf_field() ?><button class="icon-btn sm danger" title="Delete"><?= admin_icon('trash') ?></button></form>
        </div>
      </li>
    <?php endforeach ?>
  </ul>
<?php else: ?>
  <div class="card blank big"><span class="blank-icon"><?= admin_icon('image') ?></span><h2>No photos<?= $cat ? ' in ' . esc($cat) : '' ?></h2><p>Upload photos above. They appear on the website straight away.</p></div>
<?php endif ?>
<?= $this->endSection() ?>
