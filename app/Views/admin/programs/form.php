<?= $this->extend('admin/layout') ?>
<?= $this->section('actions') ?>
<?php if ($p['id'] && $p['is_published']): ?><a href="<?= site_url('programs/' . $p['slug']) ?>" class="btn ghost" target="_blank" rel="noopener"><?= admin_icon('external') ?> View on site</a><?php endif ?>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
<?php $v = static fn (string $k) => old($k, (string) ($p[$k] ?? '')); ?>
<form method="post" enctype="multipart/form-data" action="<?= site_url($p['id'] ? 'admin/programs/' . $p['id'] : 'admin/programs') ?>" class="form-layout">
  <?= csrf_field() ?>
  <div class="form-main">
    <section class="card">
      <h2 class="card-title">Details</h2>
      <label class="field"><span>Title *</span><input type="text" name="title" value="<?= esc($v('title')) ?>" required maxlength="160" placeholder="e.g. Margazhi Utsavam 2027"><?= field_error('title') ?></label>
      <div class="grid-2">
        <label class="field"><span>Type *</span>
          <select name="category"><?php foreach (\App\Models\ProgramModel::CATEGORIES as $c): ?><option<?= $v('category') === $c ? ' selected' : '' ?>><?= $c ?></option><?php endforeach ?></select><?= field_error('category') ?></label>
        <label class="field"><span>Time</span><input type="text" name="start_time" value="<?= esc($v('start_time')) ?>" maxlength="40" placeholder="e.g. 6:30 pm"><?= field_error('start_time') ?></label>
        <label class="field"><span>Date *</span><input type="date" name="start_date" value="<?= esc($v('start_date')) ?>" required><?= field_error('start_date') ?></label>
        <label class="field"><span>End date <i>for multi-day programs</i></span><input type="date" name="end_date" value="<?= esc($v('end_date')) ?>"><?= field_error('end_date') ?></label>
        <label class="field"><span>Venue</span><input type="text" name="venue" value="<?= esc($v('venue')) ?>" maxlength="160" placeholder="Hall or theatre"><?= field_error('venue') ?></label>
        <label class="field"><span>Town / city</span><input type="text" name="city" value="<?= esc($v('city')) ?>" maxlength="120"><?= field_error('city') ?></label>
      </div>
      <label class="field"><span>Short summary <i>shown on cards and in search results, up to 300 characters</i></span><textarea name="summary" rows="2" maxlength="300" data-count><?= esc($v('summary')) ?></textarea><?= field_error('summary') ?></label>
      <label class="field"><span>Full description <i>leave a blank line between paragraphs</i></span><textarea name="description" rows="9"><?= esc($v('description')) ?></textarea><?= field_error('description') ?></label>
      <label class="field"><span>Ticket / booking link</span><input type="url" name="booking_url" value="<?= esc($v('booking_url')) ?>" placeholder="https://…"><?= field_error('booking_url') ?></label>
    </section>
  </div>

  <aside class="form-side">
    <section class="card">
      <h2 class="card-title">Publish</h2>
      <label class="switch"><input type="checkbox" name="is_published" value="1"<?= old('is_published', $p['is_published'] ? '1' : '') ? ' checked' : '' ?>><i></i><span>Show on website</span></label>
      <label class="switch"><input type="checkbox" name="is_featured" value="1"<?= old('is_featured', $p['is_featured'] ? '1' : '') ? ' checked' : '' ?>><i></i><span>Featured</span></label>
      <p class="hint">Programs list as <b>Upcoming</b> until their last day, then move to <b>Previous</b> on their own.</p>
      <button type="submit" class="btn primary wide"><?= $p['id'] ? 'Save changes' : 'Create program' ?></button>
    </section>

    <section class="card">
      <h2 class="card-title">Poster</h2>
      <div class="drop" data-preview>
        <img src="<?= $p['poster'] ? esc(upload_url($p['poster'])) : '' ?>" alt=""<?= $p['poster'] ? '' : ' hidden' ?>>
        <div class="drop-empty"<?= $p['poster'] ? ' hidden' : '' ?>><?= admin_icon('upload') ?><span>Drop an image or <u>browse</u></span><small>JPG, PNG or WebP · up to 15 MB</small></div>
        <input type="file" name="poster" accept="image/jpeg,image/png,image/webp">
        <button type="button" class="drop-x" title="Remove image" aria-label="Remove image"<?= $p['poster'] ? '' : ' hidden' ?>>×</button>
      </div>
      <?= field_error('poster') ?>
      <?php if ($p['poster']): ?><label class="check"><input type="checkbox" name="remove_poster" value="1"> Remove the current poster</label><?php endif ?>
    </section>

    <section class="card">
      <h2 class="card-title">Web address</h2>
      <label class="field"><span>Slug</span><input type="text" name="slug" value="<?= esc($v('slug')) ?>" maxlength="180" placeholder="made from the title"></label>
      <p class="hint mono"><?= esc(site_url('programs/')) ?><b><?= esc($p['slug'] ?: '…') ?></b></p>
    </section>

    <?php if ($p['id']): ?>
      <button type="submit" form="del" class="btn danger-ghost wide"><?= admin_icon('trash') ?> Delete program</button>
    <?php endif ?>
  </aside>
</form>
<?php if ($p['id']): ?>
<form id="del" method="post" action="<?= site_url('admin/programs/' . $p['id'] . '/delete') ?>" data-confirm="Delete “<?= esc($p['title']) ?>”? This can’t be undone."><?= csrf_field() ?></form>
<?php endif ?>
<?= $this->endSection() ?>
