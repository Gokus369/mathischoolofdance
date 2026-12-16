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
<?php if ($isHome): ?>
<link rel="preload" as="image" href="<?= frame_url('desktop', 1) ?>" media="(orientation: landscape)">
<link rel="preload" as="image" href="<?= frame_url('mobile', 1) ?>" media="(orientation: portrait)">
<?php endif ?>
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

<?php if ($isHome): ?>
<div id="loader">
  <img src="<?= base_url('assets/img/brand/logo-gold.png') ?>" alt="Mathi" width="605" height="801" class="h-auto w-[clamp(92px,12vw,128px)]">
  <div class="relative h-px w-[min(260px,60vw)] overflow-hidden bg-gold/20"><i id="loadBar"></i></div>
  <div class="text-[.72rem] tracking-[.4em] text-cream/50" id="loadPct">PREPARING THE STAGE · 0%</div>
</div>
<?php endif ?>

<?php
$logo  = base_url('assets/img/brand/logo-gold.png');
$brand = static fn (string $h = 'h-[50px]') => '<img src="' . $logo . '" alt="" width="605" height="801" class="' . $h . ' w-auto shrink-0"><span class="flex flex-col leading-none"><b class="font-serif text-[1.65rem] font-medium tracking-[.12em] text-gold-soft">Mathi</b><small class="mt-[5px] text-[.6rem] uppercase tracking-[.45em] text-cream/60">School of Dance</small></span>';
$navLink = static fn (bool $cur) => 'nav-link' . ($cur ? ' cur' : '');
?>
<nav id="nav" class="fixed inset-x-0 top-0 z-50 flex items-center justify-between<?= $isHome ? '' : ' solid' ?>">
  <a href="<?= site_url('/') ?>" class="flex items-center gap-3" aria-label="<?= esc($school) ?> home"><?= $brand() ?></a>
  <button class="burger relative z-[2] hidden h-5 w-[30px] cursor-pointer max-md:block" id="burger" aria-label="Menu" aria-expanded="false"><span></span><span></span><span></span></button>
  <ul class="nav-links flex items-center gap-[clamp(18px,2.6vw,38px)]">
    <li><a class="<?= $navLink(false) ?>" href="<?= $h ?>#about">About</a></li>
    <li><a class="<?= $navLink(false) ?>" href="<?= $h ?>#courses">Classes</a></li>
    <li><a class="<?= $navLink(url_is('programs*')) ?>" href="<?= site_url('programs') ?>">Programs</a></li>
    <li><a class="<?= $navLink(url_is('gallery*')) ?>" href="<?= site_url('gallery') ?>">Gallery</a></li>
    <li><a class="<?= $navLink(false) ?>" href="<?= $h ?>#contact">Contact</a></li>
    <li><a href="<?= site_url('register') ?>" class="btn px-[22px] py-2.5">Join a Class</a></li>
  </ul>
</nav>

<main id="main">
<?= $this->renderSection('content') ?>
</main>

<footer id="contact" class="border-t border-gold/15 bg-night px-[clamp(20px,6vw,90px)] pt-[90px] pb-[34px]">
  <div class="wrap">
    <div class="grid grid-cols-1 gap-[50px] text-[.9rem] text-cream/60 sm:grid-cols-2 lg:grid-cols-[1.4fr_1fr_1fr_1fr]">
      <div>
        <a href="<?= site_url('/') ?>" class="flex items-center gap-4" aria-label="<?= esc($school) ?> home"><?= $brand('h-[78px]') ?></a>
        <p class="mt-[22px] max-w-[34ch]"><?= esc(setting('alt_name')) ?>: Bharatanatyam, Mohiniyattam, Semi-classical &amp; Bollywood in the UK.</p>
        <div class="mt-6 flex gap-3 text-cream">
          <a href="<?= esc(wa_link()) ?>" class="flex size-[42px] items-center justify-center rounded-full border border-gold/40 transition duration-400 hover:border-wa hover:bg-wa hover:text-white [&_svg]:size-[17px]" target="_blank" rel="noopener" aria-label="WhatsApp"><?= wa_icon() ?></a>
          <?php if ($ig): ?><a href="<?= esc($ig) ?>" class="flex size-[42px] items-center justify-center rounded-full border border-gold/40 transition duration-400 hover:bg-gold hover:text-ink [&_svg]:size-[17px]" target="_blank" rel="noopener" aria-label="Instagram"><?= ig_icon() ?></a><?php endif ?>
        </div>
      </div>
      <div>
        <h5 class="mb-5 text-[.7rem] font-normal uppercase tracking-[.35em] text-gold">Find us</h5>
        <p class="[&_a:hover]:text-gold-soft">
          <?= setting('address') ? nl2br(esc(setting('address'))) . '<br>' : '' ?><?= esc(setting('location')) ?><br><br>
          <?php if ($ig): ?><a href="<?= esc($ig) ?>" target="_blank" rel="noopener">@<?= esc(trim((string) parse_url($ig, PHP_URL_PATH), '/')) ?></a><br><?php endif ?>
          <?php if (setting('phone_display')): ?><a href="<?= esc(wa_link()) ?>" target="_blank" rel="noopener"><?= esc(setting('phone_display')) ?></a><br><?php endif ?>
          <?php if (setting('email')): ?><a href="mailto:<?= esc(setting('email')) ?>"><?= esc(setting('email')) ?></a><?php endif ?>
        </p>
      </div>
      <div>
        <h5 class="mb-5 text-[.7rem] font-normal uppercase tracking-[.35em] text-gold">Classes</h5>
        <p>Bharatanatyam<br>Mohiniyattam<br>Semi-classical<br>Bollywood<br>Workshops &amp; Choreography</p>
      </div>
      <div>
        <h5 class="mb-5 text-[.7rem] font-normal uppercase tracking-[.35em] text-gold">Explore</h5>
        <ul class="space-y-[9px] [&_a:hover]:text-gold-soft">
          <li><a href="<?= $h ?>#about">About Mathi</a></li>
          <li><a href="<?= site_url('programs') ?>">Upcoming programs</a></li>
          <li><a href="<?= site_url('programs?show=previous') ?>">Previous programs</a></li>
          <li><a href="<?= site_url('gallery') ?>">Gallery</a></li>
          <li><a href="<?= site_url('register') ?>">Join a class</a></li>
        </ul>
      </div>
    </div>
    <div class="mt-[70px] flex flex-wrap justify-between gap-3 border-t border-gold/10 pt-[26px] text-[.75rem] tracking-[.06em] text-cream/40"><span>© <?= date('Y') ?> <?= esc($school) ?>. All rights reserved.</span><span>Bhava · Raga · Tala</span></div>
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
</body>
</html>
