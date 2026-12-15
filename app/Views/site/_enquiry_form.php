<?php
use App\Controllers\Enquiry;

$errs = session('enquiry_errors') ?? [];
$err  = static fn (string $f) => isset($errs[$f]) ? '<small class="ferr">' . esc($errs[$f]) . '</small>' : '';
?>
<?php if (session('enquiry_ok')): ?>
  <div class="form-done" role="status">
    <svg viewBox="0 0 120 24" fill="none" stroke="currentColor" stroke-width="1"><path d="M0 12h44M76 12h44"/><path d="M60 2l10 10-10 10-10-10z"/><circle cx="60" cy="12" r="3" fill="currentColor"/></svg>
    <h4>Thank you, your message has reached us.</h4>
    <p>We usually reply within a day or two. For a quicker answer, message us on WhatsApp.</p>
  </div>
<?php else: ?>
<form class="enquiry" method="post" action="<?= site_url('enquiry') ?>" novalidate>
  <?= csrf_field() ?>
  <?php if (session('enquiry_error')): ?><div class="form-alert"><?= esc(session('enquiry_error')) ?></div><?php endif ?>
  <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
  <div class="fgrid">
    <label class="f full"><span>Your name *</span><input type="text" name="name" required maxlength="120" value="<?= esc(old('name')) ?>" autocomplete="name"><?= $err('name') ?></label>
    <label class="f"><span>Email</span><input type="email" name="email" maxlength="160" value="<?= esc(old('email')) ?>" autocomplete="email"><?= $err('email') ?></label>
    <label class="f"><span>Phone</span><input type="tel" name="phone" maxlength="40" value="<?= esc(old('phone')) ?>" autocomplete="tel"><?= $err('phone') ?></label>
    <label class="f"><span>Dance style</span>
      <select name="dance_style">
        <option value="">Choose…</option>
        <?php foreach (Enquiry::STYLES as $s): ?><option<?= old('dance_style') === $s ? ' selected' : '' ?>><?= esc($s) ?></option><?php endforeach ?>
      </select><?= $err('dance_style') ?></label>
    <label class="f"><span>Who is it for?</span>
      <select name="age_group">
        <option value="">Choose…</option>
        <?php foreach (Enquiry::AGES as $a): ?><option<?= old('age_group') === $a ? ' selected' : '' ?>><?= esc($a) ?></option><?php endforeach ?>
      </select><?= $err('age_group') ?></label>
    <label class="f full"><span>Message</span><textarea name="message" rows="4" maxlength="2000" placeholder="Experience, preferred days, questions…"><?= esc(old('message')) ?></textarea><?= $err('message') ?></label>
  </div>
  <div class="form-foot">
    <button class="btn fill" type="submit">Send enquiry</button>
    <span>or</span>
    <a href="<?= esc(wa_link("I'd like to book a trial class.")) ?>" class="btn wa" target="_blank" rel="noopener"><?= wa_icon() ?> WhatsApp us</a>
  </div>
</form>
<?php endif ?>
