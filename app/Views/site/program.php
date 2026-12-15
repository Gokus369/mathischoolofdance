<?= $this->extend('site/layout') ?>
<?= $this->section('content') ?>
<?php $up = is_upcoming($p); $ts = strtotime($p['start_date']); ?>
<article class="program">
  <header class="program-hero">
    <div class="ph-bg" style="background-image:url('<?= esc($p['poster'] ? upload_url($p['poster']) : frame_url('desktop', 200)) ?>')"></div>
    <div class="wrap program-head">
      <div>
        <nav class="crumbs" aria-label="Breadcrumb"><a href="<?= site_url('/') ?>">Home</a><span>/</span><a href="<?= site_url('programs' . ($up ? '' : '?show=previous')) ?>">Programs</a><span>/</span><span aria-current="page"><?= esc($p['title']) ?></span></nav>
        <div class="label"><?= $up ? 'Upcoming' : 'Previous' ?> · <?= esc($p['category']) ?></div>
        <h1 class="title"><?= esc($p['title']) ?></h1>
        <?php if ($p['summary']): ?><p class="lead"><?= esc($p['summary']) ?></p><?php endif ?>
      </div>
      <?php if ($p['poster']): ?>
        <figure class="poster" data-lightbox><span class="g" data-full="<?= esc(upload_url($p['poster'])) ?>" data-cap="<?= esc($p['title']) ?>"><img src="<?= esc(upload_url($p['poster'])) ?>" alt="Poster: <?= esc($p['title']) ?>"></span></figure>
      <?php endif ?>
    </div>
  </header>

  <section class="block tight">
    <div class="wrap program-grid">
      <div class="prose">
        <?php if ($p['description']): ?>
          <?= paragraphs($p['description']) ?>
        <?php else: ?>
          <p>More details about <?= esc($p['title']) ?> will be shared soon. Message us on WhatsApp for anything you'd like to know.</p>
        <?php endif ?>

        <?php if ($photos): ?>
          <h2 class="sub">Moments</h2>
          <div class="masonry" data-lightbox>
            <?php foreach ($photos as $g): ?>
              <figure class="g" data-full="<?= esc(upload_url($g['image'])) ?>" data-cap="<?= esc($g['title']) ?>"><img src="<?= esc(upload_url($g['thumb'] ?: $g['image'])) ?>" alt="<?= esc($g['title'] ?: $p['title']) ?>" loading="lazy"<?= $g['width'] ? ' width="' . (int) $g['width'] . '" height="' . (int) $g['height'] . '"' : '' ?>></figure>
            <?php endforeach ?>
          </div>
        <?php endif ?>
      </div>

      <aside class="facts">
        <div class="fact-date"><b><?= date('j', $ts) ?></b><span><?= date('F Y', $ts) ?></span></div>
        <dl>
          <dt>When</dt><dd><?= esc(program_dates($p)) ?><?= $p['start_time'] ? '<br>' . esc($p['start_time']) : '' ?></dd>
          <?php if ($p['venue'] || $p['city']): ?><dt>Where</dt><dd><?= esc($p['venue']) ?><?= $p['venue'] && $p['city'] ? '<br>' : '' ?><?= esc($p['city']) ?></dd><?php endif ?>
          <dt>Type</dt><dd><?= esc($p['category']) ?></dd>
        </dl>
        <?php if ($up): ?>
          <?php if ($p['booking_url']): ?><a href="<?= esc($p['booking_url']) ?>" class="btn fill block" target="_blank" rel="noopener">Book tickets</a><?php endif ?>
          <a href="<?= esc(wa_link('I have a question about "' . $p['title'] . '" on ' . program_dates($p) . '.')) ?>" class="btn wa block" target="_blank" rel="noopener"><?= wa_icon() ?> Ask on WhatsApp</a>
        <?php else: ?>
          <p class="facts-note">This program has taken place. Thank you to everyone who joined us.</p>
          <a href="<?= site_url('programs') ?>" class="btn block">See upcoming programs</a>
        <?php endif ?>
      </aside>
    </div>
  </section>

  <?php if ($more): ?>
  <section class="block tight alt">
    <div class="wrap">
      <div class="sec-head"><div><div class="label">Also coming up</div><h2 class="title">More <em>programs</em></h2></div></div>
      <div class="pgrid">
        <?php foreach ($more as $i => $m): ?><?= view('site/_program_card', ['p' => $m, 'delay' => 'd' . $i]) ?><?php endforeach ?>
      </div>
    </div>
  </section>
  <?php endif ?>
</article>
<?= $this->endSection() ?>
