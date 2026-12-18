<?= $this->extend('site/layout') ?>
<?= $this->section('content') ?>
<?php $up = is_upcoming($p); $ts = strtotime($p['start_date']); ?>
<article>
  <header class="relative overflow-hidden border-b border-gold/20 px-[clamp(20px,6vw,90px)] pt-[clamp(150px,18vw,220px)] pb-[clamp(60px,8vw,100px)]">
    <div class="ph-bg" style="background-image:url('<?= esc($p['poster'] ? upload_url($p['poster']) : base_url('assets/img/founder/founder-08.jpg')) ?>')"></div>
    <div class="wrap relative grid items-end gap-[clamp(30px,6vw,80px)] md:grid-cols-[1fr_minmax(220px,340px)]">
      <div>
        <nav class="mb-[30px] flex flex-wrap gap-2.5 text-[.7rem] uppercase tracking-[.18em] text-cream/50 [&_a:hover]:text-gold-soft" aria-label="Breadcrumb"><a href="<?= site_url('/') ?>">Home</a><span>/</span><a href="<?= site_url('programs' . ($up ? '' : '?show=previous')) ?>">Programs</a><span>/</span><span aria-current="page"><?= esc($p['title']) ?></span></nav>
        <div class="label"><?= $up ? 'Upcoming' : 'Previous' ?> · <?= esc($p['category']) ?></div>
        <h1 class="title text-[clamp(2.6rem,6vw,5rem)]"><?= esc($p['title']) ?></h1>
        <?php if ($p['summary']): ?><p class="lead"><?= esc($p['summary']) ?></p><?php endif ?>
      </div>
      <?php if ($p['poster']): ?>
        <figure class="max-w-[300px] md:max-w-none" data-lightbox><span class="g block cursor-zoom-in border border-gold/40 bg-ink/60 p-2.5 shadow-[0_40px_70px_-30px_#000]" data-full="<?= esc(upload_url($p['poster'])) ?>" data-cap="<?= esc($p['title']) ?>"><img class="w-full" src="<?= esc(upload_url($p['poster'])) ?>" alt="Poster: <?= esc($p['title']) ?>"></span></figure>
      <?php endif ?>
    </div>
  </header>

  <section class="sec tight">
    <div class="wrap grid items-start gap-[clamp(40px,6vw,90px)] lg:grid-cols-[1fr_340px]">
      <div class="prose-dance">
        <?php if ($p['description']): ?>
          <?= paragraphs($p['description']) ?>
        <?php else: ?>
          <p>More details about <?= esc($p['title']) ?> will be shared soon. Message us on WhatsApp for anything you'd like to know.</p>
        <?php endif ?>

        <?php if ($photos): ?>
          <h2 class="mt-[50px] mb-6 font-serif text-[2rem] font-normal">Moments</h2>
          <div class="masonry columns-[2_220px] gap-4" data-lightbox>
            <?php foreach ($photos as $g): ?>
              <figure class="g group relative mb-4 block cursor-zoom-in break-inside-avoid overflow-hidden" data-full="<?= esc(upload_url($g['image'])) ?>" data-cap="<?= esc($g['title']) ?>"><img class="w-full transition duration-[1200ms] ease-silk group-hover:scale-[1.07]" src="<?= esc(upload_url($g['thumb'] ?: $g['image'])) ?>" alt="<?= esc($g['title'] ?: $p['title']) ?>" loading="lazy"<?= $g['width'] ? ' width="' . (int) $g['width'] . '" height="' . (int) $g['height'] . '"' : '' ?>></figure>
            <?php endforeach ?>
          </div>
        <?php endif ?>
      </div>

      <aside class="border border-gold/20 bg-linear-170 from-ink-3 to-ink-2 px-7 py-8 lg:sticky lg:top-[110px]">
        <div class="flex items-baseline gap-3.5 border-b border-gold/20 pb-[22px]"><b class="num-lining font-serif text-[4rem] leading-[.8] font-medium text-gold-soft"><?= date('j', $ts) ?></b><span class="text-[.72rem] uppercase tracking-[.3em] text-cream/70"><?= date('F Y', $ts) ?></span></div>
        <dl class="mt-[22px] mb-[26px] grid grid-cols-[70px_1fr] gap-x-3 gap-y-3.5 text-[.92rem] [&_dd]:text-cream/85 [&_dt]:pt-1 [&_dt]:text-[.62rem] [&_dt]:uppercase [&_dt]:tracking-[.3em] [&_dt]:text-gold">
          <dt>When</dt><dd><?= esc(program_dates($p)) ?><?= $p['start_time'] ? '<br>' . esc($p['start_time']) : '' ?></dd>
          <?php if ($p['venue'] || $p['city']): ?><dt>Where</dt><dd><?= esc($p['venue']) ?><?= $p['venue'] && $p['city'] ? '<br>' : '' ?><?= esc($p['city']) ?></dd><?php endif ?>
          <dt>Type</dt><dd><?= esc($p['category']) ?></dd>
        </dl>
        <div class="grid gap-3">
        <?php if ($up): ?>
          <?php if ($p['booking_url']): ?><a href="<?= esc($p['booking_url']) ?>" class="btn btn-fill btn-block" target="_blank" rel="noopener">Book tickets</a><?php endif ?>
          <a href="<?= esc(wa_link('I have a question about "' . $p['title'] . '" on ' . program_dates($p) . '.')) ?>" class="btn btn-wa btn-block" target="_blank" rel="noopener"><?= wa_icon() ?> Ask on WhatsApp</a>
        <?php else: ?>
          <p class="mb-1.5 text-[.88rem] text-cream/60">This program has taken place. Thank you to everyone who joined us.</p>
          <a href="<?= site_url('programs') ?>" class="btn btn-block">See upcoming programs</a>
        <?php endif ?>
        </div>
      </aside>
    </div>
  </section>

  <?php if ($more): ?>
  <section class="sec tight bg-ink-2">
    <div class="wrap">
      <div><div class="label">Also coming up</div><h2 class="title">More <em>programs</em></h2></div>
      <div class="mt-[60px] grid gap-7 sm:grid-cols-[repeat(auto-fill,minmax(300px,1fr))]">
        <?php foreach ($more as $i => $m): ?><?= view('site/_program_card', ['p' => $m, 'delay' => 'd' . $i]) ?><?php endforeach ?>
      </div>
    </div>
  </section>
  <?php endif ?>
</article>
<?= $this->endSection() ?>
