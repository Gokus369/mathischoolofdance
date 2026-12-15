<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<form method="post" action="<?= site_url('admin/account') ?>" class="narrow">
  <?= csrf_field() ?>
  <section class="card">
    <h2 class="card-title">Profile</h2>
    <label class="field"><span>Name</span><input name="name" value="<?= esc(old('name', $u['name'])) ?>" required maxlength="120" autocomplete="name"><?= field_error('name') ?></label>
    <label class="field"><span>Email (used to sign in)</span><input type="email" name="email" value="<?= esc(old('email', $u['email'])) ?>" required autocomplete="username"><?= field_error('email') ?></label>
    <?php if ($u['last_login_at']): ?><p class="hint">Last sign-in: <?= date('j M Y, H:i', strtotime($u['last_login_at'])) ?></p><?php endif ?>
  </section>
  <section class="card">
    <h2 class="card-title">Change password</h2>
    <div class="grid-2">
      <label class="field"><span>New password <i>10+ characters, leave empty to keep</i></span><input type="password" name="new_password" autocomplete="new-password" minlength="10"><?= field_error('new_password') ?></label>
      <label class="field"><span>Confirm new password</span><input type="password" name="confirm_password" autocomplete="new-password"><?= field_error('confirm_password') ?></label>
    </div>
  </section>
  <section class="card">
    <label class="field"><span>Current password * <i>needed to save any change</i></span><input type="password" name="current_password" required autocomplete="current-password"><?= field_error('current_password') ?></label>
    <button class="btn primary" type="submit">Save account</button>
  </section>
</form>
<?= $this->endSection() ?>
