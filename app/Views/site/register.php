<?php
use App\Models\RegistrationModel as R;

$errs = session('reg_errors') ?? [];
$err  = static fn (string $f) => isset($errs[$f]) ? '<small class="ferr">' . esc($errs[$f]) . '</small>' : '';
$done = session('reg_done');
$oldDays = (array) (old('preferred_days') ?? []);
$blurbs = [
    'Bharatanatyam'  => 'Classical training from the first adavu to the complete margam.',
    'Mohiniyattam'   => 'The dance of the enchantress from Kerala, with swaying movement and lyrical grace.',
    'Semi-classical' => 'Classical grammar in a freer style, choreographed for the stage and for joy.',
    'Bollywood'      => 'High-energy, expressive and fun. Film dance for celebrations, events and fitness.',
];
?>
<?= $this->extend('site/layout') ?>
<?= $this->section('content') ?>
<?= view('site/_page_hero', [
    'eyebrow' => 'Class registration',
    'heading' => 'Begin your <em>journey</em>',
    'lead'    => 'Register for Bharatanatyam, Mohiniyattam, Semi-classical or Bollywood. Children, teens and adults are all welcome.',
    'crumbs'  => ['Register'],
    'bg'      => frame_url('desktop', 340),
]) ?>

<section class="block tight reg" id="form">
  <div class="wrap reg-grid">
    <aside class="reg-side">
      <div class="label">How it works</div>
      <ol class="reg-steps">
        <li><b>Register</b><span>Fill in this form. It takes about two minutes.</span></li>
        <li><b>We get in touch</b><span>We'll call or message you within a few days to talk about the right class and level.</span></li>
        <li><b>Trial class</b><span>Come along to a trial class before you commit.</span></li>
      </ol>
      <div class="reg-help">
        <p>Questions first? Message us on WhatsApp.</p>
        <a href="<?= esc(wa_link("Hi! I have a question about registering for classes.")) ?>" class="btn wa" target="_blank" rel="noopener"><?= wa_icon() ?> WhatsApp us</a>
      </div>
    </aside>

    <div class="register-form reg-card">
      <?php if ($done): ?>
        <div class="form-done" role="status">
          <svg viewBox="0 0 120 24" fill="none" stroke="currentColor" stroke-width="1"><path d="M0 12h44M76 12h44"/><path d="M60 2l10 10-10 10-10-10z"/><circle cx="60" cy="12" r="3" fill="currentColor"/></svg>
          <h4>Thank you<?= $done['name'] !== '' ? ', ' . esc(explode(' ', $done['name'])[0]) : '' ?>. Your registration has reached us.</h4>
          <p><?php if ($done['class'] !== ''): ?>You've registered for <b><?= esc($done['class']) ?></b>. <?php endif ?>We'll be in touch within a few days to arrange a trial class.</p>
          <div class="form-foot center">
            <a href="<?= site_url('/') ?>" class="btn">Back to home</a>
            <a href="<?= esc(wa_link("Hi! I've just registered for a class.")) ?>" class="btn wa" target="_blank" rel="noopener"><?= wa_icon() ?> WhatsApp us</a>
          </div>
        </div>
      <?php else: ?>
      <form class="enquiry reg-form" method="post" action="<?= site_url('register') ?>" novalidate>
        <?= csrf_field() ?>
        <?php if (session('reg_error')): ?><div class="form-alert"><?= esc(session('reg_error')) ?></div><?php endif ?>
        <?php if ($errs): ?><div class="form-alert" role="alert">Please check the highlighted fields below.</div><?php endif ?>
        <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

        <fieldset>
          <legend><i>01</i> Choose a class</legend>
          <div class="class-pick" role="radiogroup" aria-label="Class">
            <?php foreach (R::CLASSES as $slug => $name): ?>
              <label class="pick">
                <input type="radio" name="class_name" value="<?= esc($name) ?>"<?= $selected === $name ? ' checked' : '' ?> required>
                <span><b><?= esc($name) ?></b><small><?= esc($blurbs[$name]) ?></small></span>
              </label>
            <?php endforeach ?>
          </div>
          <?= $err('class_name') ?>
          <div class="fgrid" style="margin-top:22px">
            <label class="f"><span>Level *</span>
              <select name="level" required>
                <option value="">Choose…</option>
                <?php foreach (R::LEVELS as $v): ?><option<?= old('level') === $v ? ' selected' : '' ?>><?= esc($v) ?></option><?php endforeach ?>
              </select><?= $err('level') ?></label>
            <label class="f"><span>Attend *</span>
              <select name="format" required>
                <option value="">Choose…</option>
                <?php foreach (R::FORMATS as $v): ?><option<?= old('format') === $v ? ' selected' : '' ?>><?= esc($v) ?></option><?php endforeach ?>
              </select><?= $err('format') ?></label>
          </div>
        </fieldset>

        <fieldset>
          <legend><i>02</i> About the student</legend>
          <div class="fgrid">
            <label class="f full"><span>Student's full name *</span><input type="text" name="student_name" required maxlength="120" value="<?= esc(old('student_name')) ?>" autocomplete="name"><?= $err('student_name') ?></label>
            <label class="f"><span>Date of birth *</span><input type="date" name="date_of_birth" required max="<?= date('Y-m-d') ?>" value="<?= esc(old('date_of_birth')) ?>" data-dob><?= $err('date_of_birth') ?></label>
            <label class="f" data-guardian><span>Parent / guardian name <em class="req-note">(under 18s)</em></span><input type="text" name="guardian_name" maxlength="120" value="<?= esc(old('guardian_name')) ?>"><?= $err('guardian_name') ?></label>
          </div>
        </fieldset>

        <fieldset>
          <legend><i>03</i> Contact details</legend>
          <div class="fgrid">
            <label class="f"><span>Email *</span><input type="email" name="email" required maxlength="160" value="<?= esc(old('email')) ?>" autocomplete="email"><?= $err('email') ?></label>
            <label class="f"><span>Phone / WhatsApp *</span><input type="tel" name="phone" required maxlength="40" value="<?= esc(old('phone')) ?>" autocomplete="tel"><?= $err('phone') ?></label>
            <label class="f full"><span>Town or postcode</span><input type="text" name="location" maxlength="120" value="<?= esc(old('location')) ?>" autocomplete="address-level2"><?= $err('location') ?></label>
          </div>
        </fieldset>

        <fieldset>
          <legend><i>04</i> Preferences</legend>
          <div class="f full"><span>Preferred days</span>
            <div class="day-pick">
              <?php foreach (R::DAYS as $day): ?><label><input type="checkbox" name="preferred_days[]" value="<?= $day ?>"<?= in_array($day, $oldDays, true) ? ' checked' : '' ?>><span><?= $day ?></span></label><?php endforeach ?>
            </div>
          </div>
          <div class="fgrid" style="margin-top:18px">
            <label class="f"><span>Preferred time</span>
              <select name="preferred_time">
                <option value="">Choose…</option>
                <?php foreach (R::TIMES as $v): ?><option<?= old('preferred_time') === $v ? ' selected' : '' ?>><?= esc($v) ?></option><?php endforeach ?>
              </select><?= $err('preferred_time') ?></label>
            <label class="f"><span>How did you hear about us?</span>
              <select name="heard_from">
                <option value="">Choose…</option>
                <?php foreach (R::HEARD as $v): ?><option<?= old('heard_from') === $v ? ' selected' : '' ?>><?= esc($v) ?></option><?php endforeach ?>
              </select><?= $err('heard_from') ?></label>
            <label class="f full"><span>Anything we should know?</span><textarea name="notes" rows="4" maxlength="2000" placeholder="Previous training, health conditions or injuries, questions…"><?= esc(old('notes')) ?></textarea><?= $err('notes') ?></label>
          </div>
        </fieldset>

        <div class="consents">
          <label class="check"><input type="checkbox" name="consent" value="1"<?= old('consent') ? ' checked' : '' ?> required><span>I agree that <?= esc(setting('school_name')) ?> may contact me by phone, WhatsApp or email about this registration. *</span></label>
          <?= $err('consent') ?>
          <label class="check"><input type="checkbox" name="photo_consent" value="1"<?= old('photo_consent') ? ' checked' : '' ?>><span>I'm happy for photos and videos from classes and performances to be shared on the website and social media.</span></label>
        </div>

        <div class="form-foot">
          <button class="btn fill" type="submit">Submit registration</button>
          <small class="muted-note">* required</small>
        </div>
      </form>
      <?php endif ?>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
