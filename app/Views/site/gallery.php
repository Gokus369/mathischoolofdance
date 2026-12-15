<?= $this->extend('site/layout') ?>
<?= $this->section('content') ?>
<?= view('site/_page_hero', [
    'eyebrow' => 'Gallery',
    'heading' => 'Moments <em>in motion</em>',
    'lead'    => 'Performances, classes, workshops and the moments in between.',
    'crumbs'  => ['Gallery'],
    'bg'      => frame_url('desktop', 150),
]) ?>
<section class="block tight">
  <div class="wrap">
    <?php if (count($cats) > 1): ?>
      <div class="chips" role="navigation" aria-label="Filter photos">
        <a href="<?= site_url('gallery') ?>" class="<?= $cat ? '' : 'on' ?>">All</a>
        <?php foreach ($cats as $c): ?><a href="<?= site_url('gallery?c=' . rawurlencode($c)) ?>" class="<?= $cat === $c ? 'on' : '' ?>"><?= esc($c) ?></a><?php endforeach ?>
      </div>
    <?php endif ?>
    <?php if ($photos): ?>
      <div class="masonry" data-lightbox>
        <?php foreach ($photos as $i => $g): ?>
          <figure class="g reveal d<?= $i % 3 ?>" data-full="<?= esc(upload_url($g['image'])) ?>" data-cap="<?= esc(trim($g['title'] . ($g['caption'] ? ' — ' . $g['caption'] : ''))) ?>">
            <img src="<?= esc(upload_url($g['thumb'] ?: $g['image'])) ?>" alt="<?= esc($g['title'] ?: $g['category']) ?>" loading="lazy"<?= $g['width'] ? ' width="' . (int) $g['width'] . '" height="' . (int) $g['height'] . '"' : '' ?>>
            <?php if ($g['title']): ?><figcaption><?= esc($g['title']) ?><small><?= esc($g['category']) ?></small></figcaption><?php endif ?>
          </figure>
        <?php endforeach ?>
      </div>
    <?php else: ?>
      <div class="empty"><h3>Photos are on their way</h3><p>Follow us on Instagram for the latest pictures.</p></div>
    <?php endif ?>
  </div>
</section>
<?= $this->endSection() ?>
