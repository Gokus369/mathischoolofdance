<?php
$meta     = $meta ?? [];
$school   = setting('school_name', 'Mathi School of Dance');
$title    = $meta['title'] ?? setting('seo_title', $school);
$desc     = $meta['description'] ?? setting('seo_description');
$canon    = $meta['canonical'] ?? current_url();
$image    = $meta['image'] ?? base_url('og.jpg');
$isHome   = ! empty($meta['home']);
$ig       = setting('instagram');
$h        = $isHome ? '' : site_url('/'); // anchor prefix for links back to the home page

$org = [
    '@context'      => 'https://schema.org',
    '@type'         => ['DanceGroup', 'EducationalOrganization', 'LocalBusiness'],
    '@id'           => site_url('/') . '#school',
    'name'          => $school,
    'alternateName' => setting('alt_name'),
    'url'           => site_url('/'),
    'logo'          => base_url('icon-512.png'),
    'image'         => base_url('og.jpg'),
    'description'   => setting('seo_description'),
    'telephone'     => setting('phone_display') ?: null,
    'email'         => setting('email') ?: null,
    'address'       => array_filter(['@type' => 'PostalAddress', 'streetAddress' => setting('address') ?: null, 'addressCountry' => 'GB']),
    'areaServed'    => setting('location'),
    'founder'       => ['@type' => 'Person', 'name' => 'Nandini', 'jobTitle' => 'Founder and dance teacher'],
    'sameAs'        => array_values(array_filter([$ig, setting('founder_instagram')])),
];
$jsonld = array_merge([array_filter($org)], $meta['jsonld'] ?? []);
?><!DOCTYPE html>
<html lang="en-GB">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= esc($title) ?></title>
<meta name="description" content="<?= esc($desc) ?>">
<?php if (setting('seo_keywords')): ?><meta name="keywords" content="<?= esc(setting('seo_keywords')) ?>">
<?php endif ?>
<link rel="canonical" href="<?= esc($canon) ?>">
<meta name="theme-color" content="#0F0A08">
<link rel="icon" href="<?= base_url('assets/img/brand/favicon-32.png') ?>" sizes="32x32" type="image/png">
<link rel="icon" href="<?= base_url('icon-192.png') ?>" sizes="192x192" type="image/png">
<link rel="apple-touch-icon" href="<?= base_url('icon-192.png') ?>">
<meta property="og:site_name" content="<?= esc($school) ?>">
<meta property="og:locale" content="en_GB">
<meta property="og:type" content="<?= esc($meta['type'] ?? 'website') ?>">
<meta property="og:title" content="<?= esc($title) ?>">
<meta property="og:description" content="<?= esc($desc) ?>">
<meta property="og:url" content="<?= esc($canon) ?>">
<meta property="og:image" content="<?= esc($image) ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= esc($title) ?>">
<meta name="twitter:description" content="<?= esc($desc) ?>">
<meta name="twitter:image" content="<?= esc($image) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
<!-- Built with Tailwind CSS from resources/css/site.css (npm run build:css) -->
<link rel="stylesheet" href="<?= base_url('assets/css/site.css') ?>?v=<?= filemtime(FCPATH . 'assets/css/site.css') ?>">
<?php foreach ($jsonld as $ld): ?>
<script type="application/ld+json"><?= json_encode($ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
<?php endforeach ?>
</head>
<body class="<?= $isHome ? 'is-home' : 'is-inner' ?>">

<?php
$logo  = base_url('assets/img/brand/logo-gold.png');
$brand = static fn (string $h = 'h-[50px]') => '<img src="' . $logo . '" alt="" width="605" height="801" class="' . $h . ' w-auto shrink-0"><span class="flex flex-col leading-none"><b class="font-serif text-[1.65rem] font-medium tracking-[.12em] text-gold-soft">Mathi</b><small class="mt-[5px] text-[.6rem] uppercase tracking-[.45em] text-cream/60">School of Dance</small></span>';
$navLink = static fn (bool $cur) => 'nav-link' . ($cur ? ' cur' : '');
?>
<nav id="nav" class="fixed inset-x-0 top-0 z-50 flex items-center justify-between<?= $isHome ? '' : ' solid' ?>">
  <a href="<?= site_url('/') ?>" class="flex items-center gap-3" aria-label="<?= esc($school) ?> home"><?= $brand() ?></a>
  <button class="burger relative z-[2] hidden h-5 w-[30px] cursor-pointer max-md:block" id="burger" aria-label="Menu" aria-expanded="false"><span></span><span></span><span></span></button>
  <ul class="nav-links flex items-center gap-[clamp(18px,2.6vw,38px)]">
    <li><a class="<?= $navLink(false) ?>" href="<?= $h ?>#about"><?= ct('menu.about', 'About') ?></a></li>
    <li><a class="<?= $navLink(false) ?>" href="<?= $h ?>#courses"><?= ct('menu.classes', 'Classes') ?></a></li>
    <li><a class="<?= $navLink(url_is('programs*')) ?>" href="<?= site_url('programs') ?>"><?= ct('menu.programs', 'Programs') ?></a></li>
    <li><a class="<?= $navLink(url_is('gallery*')) ?>" href="<?= site_url('gallery') ?>"><?= ct('menu.gallery', 'Gallery') ?></a></li>
    <li><a class="<?= $navLink(false) ?>" href="<?= $h ?>#contact"><?= ct('menu.contact', 'Contact') ?></a></li>
    <li><a href="<?= site_url('register') ?>" class="btn px-[22px] py-2.5"><?= ct('menu.join', 'Join a Class') ?></a></li>
  </ul>
</nav>

<main id="main">
<?= $this->renderSection('content') ?>
</main>

<?php
$fig   = setting('founder_instagram');
$round = 'grid size-10 place-items-center rounded-full bg-cream/[.06] text-cream/80 transition duration-300 hover:bg-gold hover:text-ink [&_svg]:size-[17px]';
?>
<footer id="contact" class="border-t border-cream/[.06] bg-night px-[clamp(20px,6vw,90px)] pt-[clamp(44px,6vw,64px)] pb-8">
  <div class="wrap">
    <div class="flex flex-col gap-7 lg:flex-row lg:items-center lg:justify-between">
      <a href="<?= site_url('/') ?>" class="flex items-center gap-3 self-start lg:self-auto" aria-label="<?= esc($school) ?> home"><?= $brand('h-[52px]') ?></a>
      <nav aria-label="Footer">
        <ul class="flex flex-wrap gap-x-7 gap-y-3 text-[.95rem] text-cream/65 [&_a]:transition-colors [&_a:hover]:text-cream">
          <li><a href="<?= $h ?>#about"><?= ct('footer.about', 'About') ?></a></li>
          <li><a href="<?= $h ?>#courses"><?= ct('footer.classes', 'Classes') ?></a></li>
          <li><a href="<?= site_url('programs') ?>"><?= ct('footer.programs', 'Programs') ?></a></li>
          <li><a href="<?= site_url('gallery') ?>"><?= ct('footer.gallery', 'Gallery') ?></a></li>
          <li><a href="<?= $h ?>#reviews"><?= ct('footer.reviews', 'Reviews') ?></a></li>
          <li><a href="<?= site_url('register') ?>"><?= ct('footer.join', 'Join a class') ?></a></li>
        </ul>
      </nav>
      <div class="flex gap-2.5">
        <a href="<?= esc(wa_link()) ?>" class="<?= $round ?> hover:bg-wa hover:text-white" target="_blank" rel="noopener" aria-label="WhatsApp"><?= wa_icon() ?></a>
        <?php if ($ig): ?><a href="<?= esc($ig) ?>" class="<?= $round ?>" target="_blank" rel="noopener" aria-label="Instagram: <?= esc(trim((string) parse_url($ig, PHP_URL_PATH), '/')) ?>"><?= ig_icon() ?></a><?php endif ?>
        <?php if ($fig): ?><a href="<?= esc($fig) ?>" class="<?= $round ?>" target="_blank" rel="noopener" aria-label="Nandini's Instagram: <?= esc(trim((string) parse_url($fig, PHP_URL_PATH), '/')) ?>" title="Nandini on Instagram"><?= ig_icon() ?></a><?php endif ?>
        <?php if (setting('email')): ?><a href="mailto:<?= esc(setting('email')) ?>" class="<?= $round ?>" aria-label="Email"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3.5 6.5 8.5 6.5 8.5-6.5"/></svg></a><?php endif ?>
      </div>
    </div>
    <div class="mt-9 flex flex-col gap-3 border-t border-cream/[.08] pt-6 text-[.8rem] text-cream/40 lg:flex-row lg:justify-between">
      <span>© <?= date('Y') ?> <?= esc($school) ?>. <?= ct('footer.rights', 'All rights reserved.') ?></span>
      <span class="flex flex-wrap gap-x-4 gap-y-1 [&_a]:transition-colors [&_a:hover]:text-cream/80">
        <?php if (setting('location')): ?><span><?= esc(setting('location')) ?></span><?php endif ?>
        <?php if (setting('phone_display')): ?><a href="<?= esc(wa_link()) ?>" target="_blank" rel="noopener"><?= esc(setting('phone_display')) ?></a><?php endif ?>
        <?php if (setting('email')): ?><a href="mailto:<?= esc(setting('email')) ?>"><?= esc(setting('email')) ?></a><?php endif ?>
      </span>
    </div>
  </div>
</footer>

<a href="<?= esc(wa_link()) ?>" class="wa-float fixed right-[clamp(16px,2.4vw,30px)] bottom-[clamp(16px,2.4vw,30px)] z-[60] flex h-[58px] items-center overflow-hidden rounded-[40px] bg-wa px-[17px] text-white shadow-[0_12px_30px_rgba(0,0,0,.45)] transition-[gap,padding,transform] duration-300 [&_svg]:size-6 [&_svg]:flex-none" target="_blank" rel="noopener" aria-label="Chat on WhatsApp"><?= wa_icon() ?><span class="overflow-hidden whitespace-nowrap text-[.78rem] font-medium uppercase tracking-[.12em]">Chat with us</span></a>

<div id="lightbox" class="fixed inset-0 z-[90] flex cursor-zoom-out flex-col items-center justify-center bg-night/95 p-[4vw]" role="dialog" aria-modal="true" aria-label="Photo viewer">
  <button class="lb-close lb-btn top-[22px] right-[22px]" aria-label="Close">×</button>
  <button class="lb-nav lb-prev lb-btn left-[22px] top-1/2 -translate-y-1/2 max-md:top-auto max-md:bottom-[22px] max-md:translate-y-0" aria-label="Previous photo">‹</button>
  <figure class="flex max-w-full flex-col items-center gap-4"><img alt=""><figcaption class="text-center font-serif text-[1.15rem] italic text-gold-soft"></figcaption></figure>
  <button class="lb-nav lb-next lb-btn right-[22px] top-1/2 -translate-y-1/2 max-md:top-auto max-md:bottom-[22px] max-md:translate-y-0" aria-label="Next photo">›</button>
</div>

<script src="<?= base_url('assets/js/site.js') ?>?v=<?= filemtime(FCPATH . 'assets/js/site.js') ?>" defer></script>
<?php if (cms_editing()): ?>
<link rel="stylesheet" href="<?= base_url('assets/css/cms-edit.css') ?>?v=<?= @filemtime(FCPATH . 'assets/css/cms-edit.css') ?>">
<script src="<?= base_url('assets/js/cms-edit.js') ?>?v=<?= @filemtime(FCPATH . 'assets/js/cms-edit.js') ?>" defer></script>
<?php endif ?>
</body>
</html>
