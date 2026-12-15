<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<?php $v = static fn (string $k) => old($k, (string) ($s[$k] ?? '')); ?>
<form method="post" action="<?= site_url('admin/settings') ?>" class="form-layout">
  <?= csrf_field() ?>
  <div class="form-main">
    <section class="card">
      <h2 class="card-title">School</h2>
      <div class="grid-2">
        <label class="field"><span>School name *</span><input name="school_name" value="<?= esc($v('school_name')) ?>" required maxlength="120"><?= field_error('school_name') ?></label>
        <label class="field"><span>Also known as</span><input name="alt_name" value="<?= esc($v('alt_name')) ?>" maxlength="120"><?= field_error('alt_name') ?></label>
        <label class="field"><span>Tagline</span><input name="tagline" value="<?= esc($v('tagline')) ?>" maxlength="160"><?= field_error('tagline') ?></label>
        <label class="field"><span>Area / location</span><input name="location" value="<?= esc($v('location')) ?>" maxlength="120"><?= field_error('location') ?></label>
      </div>
      <label class="field"><span>Studio address <i>shown in the footer, leave empty to hide</i></span><textarea name="address" rows="2" maxlength="400"><?= esc($v('address')) ?></textarea><?= field_error('address') ?></label>
    </section>
    <section class="card">
      <h2 class="card-title">Contact</h2>
      <div class="grid-2">
        <label class="field"><span>WhatsApp number * <i>with country code</i></span><input name="whatsapp" value="<?= esc($v('whatsapp')) ?>" required placeholder="447471215003"><?= field_error('whatsapp') ?></label>
        <label class="field"><span>Phone as shown on the site</span><input name="phone_display" value="<?= esc($v('phone_display')) ?>" maxlength="40"><?= field_error('phone_display') ?></label>
        <label class="field"><span>Email <i>leave empty to hide</i></span><input type="email" name="email" value="<?= esc($v('email')) ?>" maxlength="160"><?= field_error('email') ?></label>
        <label class="field"><span>Instagram link</span><input type="url" name="instagram" value="<?= esc($v('instagram')) ?>"><?= field_error('instagram') ?></label>
        <label class="field"><span>Founder's Instagram</span><input type="url" name="founder_instagram" value="<?= esc($v('founder_instagram')) ?>"><?= field_error('founder_instagram') ?></label>
      </div>
    </section>
    <section class="card">
      <h2 class="card-title">Search engines &amp; sharing</h2>
      <label class="field"><span>Home page title * <i>about 50–60 characters</i></span><input name="seo_title" value="<?= esc($v('seo_title')) ?>" maxlength="120" data-count><?= field_error('seo_title') ?></label>
      <label class="field"><span>Description * <i>about 140–160 characters</i></span><textarea name="seo_description" rows="3" maxlength="320" data-count><?= esc($v('seo_description')) ?></textarea><?= field_error('seo_description') ?></label>
      <label class="field"><span>Keywords</span><textarea name="seo_keywords" rows="2" maxlength="500"><?= esc($v('seo_keywords')) ?></textarea><?= field_error('seo_keywords') ?></label>
      <div class="serp">
        <small><?= esc(site_url('/')) ?></small>
        <b data-mirror="seo_title"><?= esc($v('seo_title')) ?></b>
        <p data-mirror="seo_description"><?= esc($v('seo_description')) ?></p>
      </div>
    </section>
  </div>
  <aside class="form-side">
    <section class="card sticky">
      <h2 class="card-title">Save</h2>
      <p class="hint">Changes show on the website as soon as you save.</p>
      <button class="btn primary wide" type="submit">Save settings</button>
    </section>
  </aside>
</form>
<?= $this->endSection() ?>
