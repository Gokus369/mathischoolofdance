<?php
/** @var array $p */
$fallback = ['founder-02', 'founder-04', 'founder-05', 'founder-06', 'founder-07', 'founder-08', 'founder-09', 'founder-03'][$p['id'] % 8];
$img      = $p['poster'] ? upload_url($p['poster']) : base_url("assets/img/founder/$fallback.jpg");
$up       = is_upcoming($p);
$ts       = strtotime($p['start_date']);
?>
<article class="group reveal <?= $delay ?? '' ?> relative flex flex-col border border-gold/20 bg-linear-170 from-ink-3 to-ink-2 transition duration-600 ease-silk hover:-translate-y-2 hover:border-gold/45 hover:shadow-[0_34px_60px_-28px_rgba(0,0,0,.9),0_0_0_1px_rgba(201,164,92,.08)]">
  <a href="<?= site_url('programs/' . $p['slug']) ?>" class="pcard-media relative block aspect-[4/3] overflow-hidden" tabindex="-1" aria-hidden="true">
    <img class="size-full object-cover transition duration-[1400ms] ease-silk group-hover:scale-[1.06] <?= $up ? 'saturate-[.9] group-hover:saturate-[1.05]' : 'grayscale-[.55] sepia-[.2] group-hover:grayscale-0 group-hover:sepia-0' ?>" src="<?= esc($img) ?>" alt="" loading="lazy">
    <span class="num-lining absolute top-[18px] left-[18px] z-[1] flex min-w-16 flex-col items-center border border-gold/50 bg-ink/80 px-2 pt-2.5 pb-[9px] leading-none backdrop-blur-[6px]"><b class="font-serif text-[2rem] font-medium text-gold-soft"><?= date('j', $ts) ?></b><small class="mt-[5px] text-[.6rem] uppercase tracking-[.3em]"><?= date('M', $ts) ?></small><small class="mt-[3px] text-[.6rem] tracking-[.2em] text-cream/50"><?= date('Y', $ts) ?></small></span>
    <span class="absolute right-4 bottom-3.5 z-[1] text-[.62rem] uppercase tracking-[.32em] text-gold-soft"><?= esc($p['category']) ?></span>
  </a>
  <div class="flex flex-1 flex-col px-[26px] pt-[26px] pb-7">
    <h4 class="pcard-title font-serif text-[1.7rem] leading-[1.1] font-medium"><a href="<?= site_url('programs/' . $p['slug']) ?>"><?= esc($p['title']) ?></a></h4>
    <ul class="pcard-meta mt-3 text-[.8rem] tracking-[.04em] text-cream/60">
      <li><?= esc(program_dates($p)) ?><?= $p['start_time'] ? ' · ' . esc($p['start_time']) : '' ?></li>
      <?php if ($p['venue'] || $p['city']): ?><li><?= esc(implode(', ', array_filter([$p['venue'], $p['city']]))) ?></li><?php endif ?>
    </ul>
    <?php if ($p['summary']): ?><p class="mt-3.5 text-[.9rem] text-cream/70"><?= esc(text_excerpt($p['summary'], 140)) ?></p><?php endif ?>
    <a class="mt-auto pt-[22px] text-[.68rem] uppercase tracking-[.28em] text-gold" href="<?= site_url('programs/' . $p['slug']) ?>"><?= $up ? 'Details &amp; booking' : 'Look back' ?> <span class="inline-block transition-transform duration-400 group-hover:translate-x-1.5" aria-hidden="true">→</span></a>
  </div>
</article>
