<?php
use App\Controllers\Enquiry;

$errs = session('enquiry_errors') ?? [];
$err  = static fn (string $f) => isset($errs[$f]) ? '<small class="ferr">' . esc($errs[$f]) . '</small>' : '';
?>
<?php if (session('enquiry_ok')): ?>
  <div class="py-5 text-center" role="status">
    <svg class="mx-auto mb-[22px] block h-6 w-[120px] text-gold" viewBox="0 0 120 24" fill="none" stroke="currentColor" stroke-width="1"><path d="M0 12h44M76 12h44"/><path d="M60 2l10 10-10 10-10-10z"/><circle cx="60" cy="12" r="3" fill="currentColor"/></svg>
    <h4 class="font-serif text-[1.9rem] leading-[1.15] font-normal">Thank you, your message has reached us.</h4>
    <p class="mt-3 text-cream/70">We usually reply within a day or two. For a quicker answer, message us on WhatsApp.</p>
  </div>
<?php else: ?>
<form class="enquiry" method="post" action="<?= site_url('enquiry') ?>" novalidate>
  <?= csrf_field() ?>
  <?php if (session('enquiry_error')): ?><div class="form-alert"><?= esc(session('enquiry_error')) ?></div><?php endif ?>
  <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
  <div class="mb-[26px] border-b border-gold/20 pb-[22px]">
    <span class="text-[.62rem] uppercase tracking-[.32em] text-gold">Free trial class</span>
    <h3 class="mt-2.5 font-serif text-[clamp(1.7rem,3vw,2.2rem)] leading-[1.1] font-normal">Book your <em class="text-gold-soft">first step</em></h3>
  </div>
  <div class="grid gap-x-[22px] gap-y-[26px] sm:grid-cols-2 [&_.ferr]:mt-1.5 [&_.ferr]:block">
    <label class="fl sm:col-span-2"><input type="text" name="name" required maxlength="120" value="<?= esc(old('name')) ?>" autocomplete="name" placeholder=" "><span>Your name *</span><?= $err('name') ?></label>
    <label class="fl"><input type="email" name="email" maxlength="160" value="<?= esc(old('email')) ?>" autocomplete="email" placeholder=" "><span>Email</span><?= $err('email') ?></label>
    <label class="fl"><input type="tel" name="phone" maxlength="40" value="<?= esc(old('phone')) ?>" autocomplete="tel" placeholder=" "><span>Phone</span><?= $err('phone') ?></label>
    <label class="fl sm:col-span-2"><select class="select-arrow" name="dance_style">
        <option value="">Choose a style…</option>
        <?php foreach (Enquiry::STYLES as $s): ?><option<?= old('dance_style') === $s ? ' selected' : '' ?>><?= esc($s) ?></option><?php endforeach ?>
      </select><span>Dance style</span><?= $err('dance_style') ?></label>
    <fieldset class="min-w-0 sm:col-span-2">
      <legend class="mb-3 text-[.6rem] uppercase tracking-[.3em] text-gold">Who is it for?</legend>
      <div class="flex flex-wrap gap-2">
        <?php foreach (Enquiry::AGES as $a): ?><label class="chip"><input type="radio" name="age_group" value="<?= esc($a) ?>"<?= old('age_group') === $a ? ' checked' : '' ?>><span><?= esc($a) ?></span></label><?php endforeach ?>
      </div><?= $err('age_group') ?>
    </fieldset>
    <label class="fl sm:col-span-2"><textarea name="message" rows="3" maxlength="2000" placeholder=" "><?= esc(old('message')) ?></textarea><span>Experience, preferred days or questions</span><?= $err('message') ?></label>
  </div>
  <div class="mt-7 flex flex-wrap items-center gap-4">
    <button class="btn btn-fill" type="submit">Send enquiry</button>
    <span class="font-serif text-cream/50 italic">or</span>
    <a href="<?= esc(wa_link("I'd like to book a trial class.")) ?>" class="btn btn-wa" target="_blank" rel="noopener"><?= wa_icon() ?> WhatsApp us</a>
  </div>
</form>
<?php endif ?>
