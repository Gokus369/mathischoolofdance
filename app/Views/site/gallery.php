<?= $this->extend('site/layout') ?>
<?= $this->section('content') ?>
<?= view('site/_page_hero', [
    'eyebrow' => 'Gallery',
    'heading' => 'Moments *in motion*',
    'lead'    => 'Performances, classes, workshops and the moments in between.',
    'crumbs'  => ['Gallery'],
    'k'       => 'page_gallery',
    'bgDefault' => 'assets/img/founder/founder-09.jpg',
]) ?>
<section class="sec tight">
  <div class="wrap">
    <?php if (count($cats) > 1): ?>
      <div class="mb-10 flex flex-wrap gap-2.5" role="navigation" aria-label="Filter photos">
        <a href="<?= site_url('gallery') ?>" class="filter-chip<?= $cat ? '' : ' on' ?>">All</a>
        <?php foreach ($cats as $c): ?><a href="<?= site_url('gallery?c=' . rawurlencode($c)) ?>" class="filter-chip<?= $cat === $c ? ' on' : '' ?>"><?= esc($c) ?></a><?php endforeach ?>
      </div>
    <?php endif ?>
    <?php if ($photos): ?>
      <div class="masonry columns-2 gap-2.5 sm:columns-[3_300px] sm:gap-4" data-lightbox>
        <?php foreach ($photos as $i => $g): ?>
          <figure class="g reveal d<?= $i % 3 ?> group relative mb-2.5 block cursor-zoom-in break-inside-avoid overflow-hidden sm:mb-4" data-full="<?= esc(upload_url($g['image'])) ?>" data-cap="<?= esc(trim($g['title'] . ($g['caption'] ? ' — ' . $g['caption'] : ''))) ?>">
            <img class="w-full saturate-[.85] transition duration-[1200ms] ease-silk group-hover:scale-[1.07] group-hover:saturate-[1.1]" src="<?= esc(upload_url($g['thumb'] ?: $g['image'])) ?>" alt="<?= esc($g['title'] ?: $g['category']) ?>" loading="lazy"<?= $g['width'] ? ' width="' . (int) $g['width'] . '" height="' . (int) $g['height'] . '"' : '' ?>>
            <?php if ($g['title']): ?><figcaption><?= esc($g['title']) ?><small class="mt-0.5 block font-sans text-[.6rem] not-italic uppercase tracking-[.3em] text-gold"><?= esc($g['category']) ?></small></figcaption><?php endif ?>
          </figure>
        <?php endforeach ?>
      </div>
    <?php else: ?>
      <?= view('site/_empty', ['title' => 'Photos are on their way', 'text' => 'Follow us on Instagram for the latest pictures.', 'ig' => setting('instagram')]) ?>
    <?php endif ?>
  </div>
</section>
<?= $this->endSection() ?>
