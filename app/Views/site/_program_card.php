<?php
/** @var array $p */
$fallback = [130, 200, 270, 60, 150, 340, 95, 230][$p['id'] % 8];
$img      = $p['poster'] ? upload_url($p['poster']) : frame_url('desktop', $fallback);
$up       = is_upcoming($p);
$ts       = strtotime($p['start_date']);
?>
<article class="pcard<?= $up ? '' : ' is-past' ?> reveal <?= $delay ?? '' ?>">
  <a href="<?= site_url('programs/' . $p['slug']) ?>" class="pcard-media" tabindex="-1" aria-hidden="true">
    <img src="<?= esc($img) ?>" alt="" loading="lazy">
    <span class="pcard-date"><b><?= date('j', $ts) ?></b><small><?= date('M', $ts) ?></small><small class="yr"><?= date('Y', $ts) ?></small></span>
    <span class="pcard-cat"><?= esc($p['category']) ?></span>
  </a>
  <div class="pcard-body">
    <h4><a href="<?= site_url('programs/' . $p['slug']) ?>"><?= esc($p['title']) ?></a></h4>
    <ul class="pcard-meta">
      <li><?= esc(program_dates($p)) ?><?= $p['start_time'] ? ' · ' . esc($p['start_time']) : '' ?></li>
      <?php if ($p['venue'] || $p['city']): ?><li><?= esc(implode(', ', array_filter([$p['venue'], $p['city']]))) ?></li><?php endif ?>
    </ul>
    <?php if ($p['summary']): ?><p><?= esc(text_excerpt($p['summary'], 140)) ?></p><?php endif ?>
    <a class="pcard-more" href="<?= site_url('programs/' . $p['slug']) ?>"><?= $up ? 'Details &amp; booking' : 'Look back' ?> <span aria-hidden="true">→</span></a>
  </div>
</article>
