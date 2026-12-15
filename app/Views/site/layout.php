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
<link rel="icon" href="<?= base_url('icon-192.png') ?>" type="image/png">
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
<link rel="stylesheet" href="<?= base_url('assets/css/site.css') ?>?v=<?= filemtime(FCPATH . 'assets/css/site.css') ?>">
<?php foreach ($jsonld as $ld): ?>
<script type="application/ld+json"><?= json_encode($ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
<?php endforeach ?>
</head>
<body class="<?= $isHome ? 'is-home' : 'is-inner' ?>">

<?php if ($isHome): ?>
<div id="loader">
  <div class="loader-mark">MATHI</div>
  <div class="loader-bar"><i id="loadBar"></i></div>
  <div class="loader-pct" id="loadPct">PREPARING THE STAGE · 0%</div>
</div>
<?php endif ?>

<nav id="nav" class="<?= $isHome ? '' : 'solid' ?>">
  <a href="<?= site_url('/') ?>" class="brand" aria-label="<?= esc($school) ?> home"><b>Mathi</b><small>School of Dance</small></a>
  <button class="burger" id="burger" aria-label="Menu" aria-expanded="false"><span></span><span></span><span></span></button>
  <ul class="nav-links">
    <li><a href="<?= $h ?>#about">About</a></li>
    <li><a href="<?= $h ?>#courses">Classes</a></li>
    <li><a href="<?= site_url('programs') ?>"<?= url_is('programs*') ? ' class="cur"' : '' ?>>Programs</a></li>
    <li><a href="<?= site_url('gallery') ?>"<?= url_is('gallery*') ? ' class="cur"' : '' ?>>Gallery</a></li>
    <li><a href="<?= $h ?>#contact">Contact</a></li>
    <li><a href="<?= site_url('register') ?>" class="btn<?= url_is('register*') ? ' cur' : '' ?>">Join a Class</a></li>
  </ul>
</nav>

<main id="main">
<?= $this->renderSection('content') ?>
</main>

<footer id="contact">
  <div class="wrap">
    <div class="foot">
      <div>
        <a href="<?= site_url('/') ?>" class="brand"><b>Mathi</b><small>School of Dance</small></a>
        <p style="margin-top:22px;max-width:34ch"><?= esc(setting('alt_name')) ?>: Bharatanatyam, Mohiniyattam, Semi-classical &amp; Bollywood in the UK.</p>
        <div class="social">
          <a href="<?= esc(wa_link()) ?>" class="wa-ico" target="_blank" rel="noopener" aria-label="WhatsApp"><?= wa_icon() ?></a>
          <?php if ($ig): ?><a href="<?= esc($ig) ?>" target="_blank" rel="noopener" aria-label="Instagram"><?= ig_icon() ?></a><?php endif ?>
        </div>
      </div>
      <div>
        <h5>Find us</h5>
        <p>
          <?= setting('address') ? nl2br(esc(setting('address'))) . '<br>' : '' ?><?= esc(setting('location')) ?><br><br>
          <?php if ($ig): ?><a href="<?= esc($ig) ?>" target="_blank" rel="noopener">@<?= esc(trim((string) parse_url($ig, PHP_URL_PATH), '/')) ?></a><br><?php endif ?>
          <?php if (setting('phone_display')): ?><a href="<?= esc(wa_link()) ?>" target="_blank" rel="noopener"><?= esc(setting('phone_display')) ?></a><br><?php endif ?>
          <?php if (setting('email')): ?><a href="mailto:<?= esc(setting('email')) ?>"><?= esc(setting('email')) ?></a><?php endif ?>
        </p>
      </div>
      <div>
        <h5>Classes</h5>
        <p>Bharatanatyam<br>Mohiniyattam<br>Semi-classical<br>Bollywood<br>Workshops &amp; Choreography</p>
      </div>
      <div>
        <h5>Explore</h5>
        <ul>
          <li><a href="<?= $h ?>#about">About Mathi</a></li>
          <li><a href="<?= site_url('programs') ?>">Upcoming programs</a></li>
          <li><a href="<?= site_url('programs?show=previous') ?>">Previous programs</a></li>
          <li><a href="<?= site_url('gallery') ?>">Gallery</a></li>
          <li><a href="<?= site_url('register') ?>">Join a class</a></li>
        </ul>
      </div>
    </div>
    <div class="copy"><span>© <?= date('Y') ?> <?= esc($school) ?>. All rights reserved.</span><span>Bhava · Raga · Tala</span></div>
  </div>
</footer>

<a href="<?= esc(wa_link()) ?>" class="wa-float" target="_blank" rel="noopener" aria-label="Chat on WhatsApp"><?= wa_icon() ?><span>Chat with us</span></a>

<div id="lightbox" role="dialog" aria-modal="true" aria-label="Photo viewer">
  <button class="lb-close" aria-label="Close">×</button>
  <button class="lb-nav lb-prev" aria-label="Previous photo">‹</button>
  <figure><img alt=""><figcaption></figcaption></figure>
  <button class="lb-nav lb-next" aria-label="Next photo">›</button>
</div>

<script src="<?= base_url('assets/js/site.js') ?>?v=<?= filemtime(FCPATH . 'assets/js/site.js') ?>" defer></script>
</body>
</html>
