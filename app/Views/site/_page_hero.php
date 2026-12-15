<header class="page-hero">
  <div class="ph-bg" style="background-image:url('<?= esc($bg ?? frame_url('desktop', 300)) ?>')"></div>
  <div class="wrap">
    <?php if (! empty($crumbs)): ?>
      <nav class="crumbs" aria-label="Breadcrumb"><a href="<?= site_url('/') ?>">Home</a><?php foreach ($crumbs as $url => $label): ?><span>/</span><?= is_string($url) ? '<a href="' . esc($url) . '">' . esc($label) . '</a>' : '<span aria-current="page">' . esc($label) . '</span>' ?><?php endforeach ?></nav>
    <?php endif ?>
    <div class="label"><?= esc($eyebrow) ?></div>
    <h1 class="title"><?= $heading /* trusted markup from views */ ?></h1>
    <?php if (! empty($lead)): ?><p class="lead"><?= esc($lead) ?></p><?php endif ?>
  </div>
</header>
