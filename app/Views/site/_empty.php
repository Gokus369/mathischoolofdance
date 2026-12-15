<?php
/**
 * Empty-state panel.
 * @var string      $title
 * @var string|null $text
 * @var string|null $ig      Instagram URL: adds a "Follow on Instagram" button
 * @var bool|null   $notify  adds a WhatsApp "Notify me" button
 */
?>
<div class="reveal d2 mt-[60px] border border-gold/20 bg-radial-[at_top] from-maroon/20 to-transparent to-70% px-6 py-[clamp(40px,6vw,70px)] text-center">
  <svg class="mx-auto mb-[22px] block h-6 w-[120px] text-gold" viewBox="0 0 120 24" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true"><path d="M0 12h44M76 12h44"/><path d="M60 2l10 10-10 10-10-10z"/><circle cx="60" cy="12" r="3" fill="currentColor"/></svg>
  <h3 class="font-serif text-[clamp(1.6rem,3vw,2.3rem)] font-normal"><?= esc($title) ?></h3>
  <?php if (! empty($text)): ?><p class="mx-auto mt-3 max-w-[52ch] text-cream/70"><?= esc($text) ?></p><?php endif ?>
  <?php if (! empty($ig) || ! empty($notify)): ?>
    <div class="mt-[26px] flex flex-wrap justify-center gap-4">
      <?php if (! empty($ig)): ?><a href="<?= esc($ig) ?>" class="btn" target="_blank" rel="noopener"><?= ig_icon() ?> Follow on Instagram</a><?php endif ?>
      <?php if (! empty($notify)): ?><a href="<?= esc(wa_link('Please let me know about your upcoming programs.')) ?>" class="btn btn-wa" target="_blank" rel="noopener"><?= wa_icon() ?> Notify me</a><?php endif ?>
    </div>
  <?php endif ?>
</div>
