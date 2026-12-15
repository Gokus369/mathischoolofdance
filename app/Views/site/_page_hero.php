<header class="relative overflow-hidden border-b border-gold/20 px-[clamp(20px,6vw,90px)] pt-[clamp(150px,18vw,220px)] pb-[clamp(60px,8vw,100px)]">
  <div class="ph-bg" style="background-image:url('<?= esc($bg ?? frame_url('desktop', 300)) ?>')"></div>
  <div class="wrap relative">
    <?php if (! empty($crumbs)): ?>
      <nav class="mb-[30px] flex flex-wrap gap-2.5 text-[.7rem] uppercase tracking-[.18em] text-cream/50 [&_a:hover]:text-gold-soft" aria-label="Breadcrumb"><a href="<?= site_url('/') ?>">Home</a><?php foreach ($crumbs as $url => $label): ?><span>/</span><?= is_string($url) ? '<a href="' . esc($url) . '">' . esc($label) . '</a>' : '<span aria-current="page">' . esc($label) . '</span>' ?><?php endforeach ?></nav>
    <?php endif ?>
    <div class="label"><?= esc($eyebrow) ?></div>
    <h1 class="title text-[clamp(2.8rem,7vw,5.6rem)]"><?= $heading /* trusted markup from views */ ?></h1>
    <?php if (! empty($lead)): ?><p class="lead"><?= esc($lead) ?></p><?php endif ?>
  </div>
</header>
