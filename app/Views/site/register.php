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
    'heading' => 'Begin your *journey*',
    'lead'    => 'Register for Bharatanatyam, Mohiniyattam, Semi-classical or Bollywood. Children, teens and adults are all welcome.',
    'crumbs'  => ['Register'],
    'k'       => 'page_register',
    'bgDefault' => 'assets/img/founder/founder-03.jpg',
]) ?>

<section class="sec tight bg-linear-to-b from-ink to-ink-2" id="form">
  <div class="wrap grid items-start gap-[clamp(36px,6vw,90px)] lg:grid-cols-[minmax(240px,340px)_1fr]">
    <aside class="lg:sticky lg:top-[120px]">
      <div class="label"><?= ct('page_register.steps_label', 'How it works') ?></div>
      <ol class="reg-steps mt-1.5 [&_b]:block [&_b]:font-serif [&_b]:text-[1.3rem] [&_b]:font-medium [&_span]:mt-1 [&_span]:block [&_span]:text-[.9rem] [&_span]:text-cream/65">
        <li><b><?= ct('page_register.step1', 'Register') ?></b><span><?= ct('page_register.step1_text', 'Fill in this form. It takes about two minutes.') ?></span></li>
        <li><b><?= ct('page_register.step2', 'We get in touch') ?></b><span><?= ct('page_register.step2_text', "We'll call or message you within a few days to talk about the right class and level.") ?></span></li>
        <li><b><?= ct('page_register.step3', 'Trial class') ?></b><span><?= ct('page_register.step3_text', 'Come along to a trial class before you commit.') ?></span></li>
      </ol>
      <div class="mt-4 border-t border-gold/20 pt-[26px]">
        <p class="mb-4 text-[.92rem] text-cream/70"><?= ct('page_register.question', 'Questions first? Message us on WhatsApp.') ?></p>
        <a href="<?= esc(wa_link("Hi! I have a question about registering for classes.")) ?>" class="btn btn-wa" target="_blank" rel="noopener"><?= wa_icon() ?> WhatsApp us</a>
      </div>
    </aside>

    <div class="form-card p-[clamp(26px,4vw,50px)]">
      <?php if ($done): ?>
        <div class="py-5 text-center" role="status">
          <svg class="mx-auto mb-[22px] block h-6 w-[120px] text-gold" viewBox="0 0 120 24" fill="none" stroke="currentColor" stroke-width="1"><path d="M0 12h44M76 12h44"/><path d="M60 2l10 10-10 10-10-10z"/><circle cx="60" cy="12" r="3" fill="currentColor"/></svg>
          <h4 class="font-serif text-[1.9rem] leading-[1.15] font-normal">Thank you<?= $done['name'] !== '' ? ', ' . esc(explode(' ', $done['name'])[0]) : '' ?>. Your registration has reached us.</h4>
          <p class="mt-3 text-cream/70"><?php if ($done['class'] !== ''): ?>You've registered for <b class="font-normal text-gold-soft"><?= esc($done['class']) ?></b>. <?php endif ?>We'll be in touch within a few days to arrange a trial class.</p>
          <div class="mt-7 flex flex-wrap items-center justify-center gap-4">
            <a href="<?= site_url('/') ?>" class="btn">Back to home</a>
            <a href="<?= esc(wa_link("Hi! I've just registered for a class.")) ?>" class="btn btn-wa" target="_blank" rel="noopener"><?= wa_icon() ?> WhatsApp us</a>
          </div>
        </div>
      <?php else: ?>
      <form class="reg-form [&_fieldset]:mb-[38px] [&_fieldset]:min-w-0" method="post" action="<?= site_url('register') ?>" novalidate>
        <?= csrf_field() ?>
        <?php if (session('reg_error')): ?><div class="form-alert"><?= esc(session('reg_error')) ?></div><?php endif ?>
        <?php if ($errs): ?><div class="form-alert" role="alert">Please check the highlighted fields below.</div><?php endif ?>
        <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

        <fieldset>
          <legend class="mb-[22px] flex w-full items-center gap-3.5 border-b border-gold/20 pb-3 font-serif text-[1.3rem] sm:text-[1.55rem]"><i class="num-lining text-[.95rem] not-italic tracking-[.12em] text-gold">01</i> Choose a class</legend>
          <div class="grid gap-3 sm:grid-cols-2" role="radiogroup" aria-label="Class">
            <?php foreach (R::CLASSES as $slug => $name): ?>
              <label class="pick">
                <input type="radio" name="class_name" value="<?= esc($name) ?>"<?= $selected === $name ? ' checked' : '' ?> required>
                <span><b class="block font-serif text-[1.25rem] font-medium"><?= esc($name) ?></b><small class="mt-1 block text-[.8rem] leading-normal text-cream/60"><?= esc($blurbs[$name]) ?></small></span>
              </label>
            <?php endforeach ?>
          </div>
          <?= $err('class_name') ?>
          <div class="mt-[22px] grid gap-[18px] sm:grid-cols-2">
            <label class="f"><span>Level *</span>
              <select class="select-arrow" name="level" required>
                <option value="">Choose…</option>
                <?php foreach (R::LEVELS as $v): ?><option<?= old('level') === $v ? ' selected' : '' ?>><?= esc($v) ?></option><?php endforeach ?>
              </select><?= $err('level') ?></label>
            <label class="f"><span>Attend *</span>
              <select class="select-arrow" name="format" required>
                <option value="">Choose…</option>
                <?php foreach (R::FORMATS as $v): ?><option<?= old('format') === $v ? ' selected' : '' ?>><?= esc($v) ?></option><?php endforeach ?>
              </select><?= $err('format') ?></label>
          </div>
        </fieldset>

        <fieldset>
          <legend class="mb-[22px] flex w-full items-center gap-3.5 border-b border-gold/20 pb-3 font-serif text-[1.3rem] sm:text-[1.55rem]"><i class="num-lining text-[.95rem] not-italic tracking-[.12em] text-gold">02</i> About the student</legend>
          <div class="grid gap-[18px] sm:grid-cols-2">
            <label class="f sm:col-span-2"><span>Student's full name *</span><input type="text" name="student_name" required maxlength="120" value="<?= esc(old('student_name')) ?>" autocomplete="name"><?= $err('student_name') ?></label>
            <label class="f"><span>Date of birth *</span><input type="date" name="date_of_birth" required max="<?= date('Y-m-d') ?>" value="<?= esc(old('date_of_birth')) ?>" data-dob><?= $err('date_of_birth') ?></label>
            <label class="f" data-guardian><span>Parent / guardian name <em class="req-note not-italic normal-case tracking-[.1em] text-cream/45">(under 18s)</em></span><input type="text" name="guardian_name" maxlength="120" value="<?= esc(old('guardian_name')) ?>"><?= $err('guardian_name') ?></label>
          </div>
        </fieldset>

        <fieldset>
          <legend class="mb-[22px] flex w-full items-center gap-3.5 border-b border-gold/20 pb-3 font-serif text-[1.3rem] sm:text-[1.55rem]"><i class="num-lining text-[.95rem] not-italic tracking-[.12em] text-gold">03</i> Contact details</legend>
          <div class="grid gap-[18px] sm:grid-cols-2">
            <label class="f"><span>Email *</span><input type="email" name="email" required maxlength="160" value="<?= esc(old('email')) ?>" autocomplete="email"><?= $err('email') ?></label>
            <label class="f"><span>Phone / WhatsApp *</span><input type="tel" name="phone" required maxlength="40" value="<?= esc(old('phone')) ?>" autocomplete="tel"><?= $err('phone') ?></label>
            <label class="f sm:col-span-2"><span>Town or postcode</span><input type="text" name="location" maxlength="120" value="<?= esc(old('location')) ?>" autocomplete="address-level2"><?= $err('location') ?></label>
          </div>
        </fieldset>

        <fieldset>
          <legend class="mb-[22px] flex w-full items-center gap-3.5 border-b border-gold/20 pb-3 font-serif text-[1.3rem] sm:text-[1.55rem]"><i class="num-lining text-[.95rem] not-italic tracking-[.12em] text-gold">04</i> Preferences</legend>
          <div class="f"><span>Preferred days</span>
            <div class="flex flex-wrap gap-2">
              <?php foreach (R::DAYS as $day): ?><label class="day"><input type="checkbox" name="preferred_days[]" value="<?= $day ?>"<?= in_array($day, $oldDays, true) ? ' checked' : '' ?>><span><?= $day ?></span></label><?php endforeach ?>
            </div>
          </div>
          <div class="mt-[18px] grid gap-[18px] sm:grid-cols-2">
            <label class="f"><span>Preferred time</span>
              <select class="select-arrow" name="preferred_time">
                <option value="">Choose…</option>
                <?php foreach (R::TIMES as $v): ?><option<?= old('preferred_time') === $v ? ' selected' : '' ?>><?= esc($v) ?></option><?php endforeach ?>
              </select><?= $err('preferred_time') ?></label>
            <label class="f"><span>How did you hear about us?</span>
              <select class="select-arrow" name="heard_from">
                <option value="">Choose…</option>
                <?php foreach (R::HEARD as $v): ?><option<?= old('heard_from') === $v ? ' selected' : '' ?>><?= esc($v) ?></option><?php endforeach ?>
              </select><?= $err('heard_from') ?></label>
            <label class="f sm:col-span-2"><span>Anything we should know?</span><textarea name="notes" rows="4" maxlength="2000" placeholder="Previous training, health conditions or injuries, questions…"><?= esc(old('notes')) ?></textarea><?= $err('notes') ?></label>
          </div>
        </fieldset>

        <div class="grid gap-3.5 pt-1.5">
          <label class="check"><input type="checkbox" name="consent" value="1"<?= old('consent') ? ' checked' : '' ?> required><span>I agree that <?= esc(setting('school_name')) ?> may contact me by phone, WhatsApp or email about this registration. *</span></label>
          <?= $err('consent') ?>
          <label class="check"><input type="checkbox" name="photo_consent" value="1"<?= old('photo_consent') ? ' checked' : '' ?>><span>I'm happy for photos and videos from classes and performances to be shared on the website and social media.</span></label>
        </div>

        <div class="mt-7 flex flex-wrap items-center gap-4">
          <button class="btn btn-fill" type="submit">Submit registration</button>
          <small class="text-[.78rem] tracking-[.1em] text-cream/45">* required</small>
        </div>
      </form>
      <?php endif ?>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
