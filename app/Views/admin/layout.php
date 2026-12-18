<?php
$nav = [
    ['admin', 'Dashboard', 'home', 'admin'],
    ['admin/editor', 'Edit website', 'eye', 'admin/editor*'],
    ['admin/programs', 'Programs', 'calendar', 'admin/programs*'],
    ['admin/gallery', 'Gallery', 'image', 'admin/gallery*'],
    ['admin/registrations', 'Registrations', 'clipboard', 'admin/registrations*'],
    ['admin/enquiries', 'Enquiries', 'mail', 'admin/enquiries*'],
    ['admin/reviews', 'Reviews', 'star', 'admin/reviews*'],
    ['admin/settings', 'Site settings', 'settings', 'admin/settings*'],

];
$flash = session('flash');
?><!DOCTYPE html>
<html lang="en-GB">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<meta name="csrf-name" content="<?= csrf_token() ?>">
<meta name="csrf-hash" content="<?= csrf_hash() ?>">
<title><?= esc($title ?? 'Admin') ?> · Mathi Admin</title>
<link rel="icon" href="<?= base_url('icon-192.png') ?>" type="image/png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/css/admin.css') ?>?v=<?= filemtime(FCPATH . 'assets/css/admin.css') ?>">
</head>
<body<?= ($flash[0] ?? '') === 'ok' ? ' data-saved' : '' ?><?= url_is('admin/editor*') ? ' class="is-preview is-editor"' : '' ?>>
<div class="shell">
  <aside class="side" id="side">
    <a href="<?= site_url('admin') ?>" class="side-brand"><b>Mathi</b><small>Studio admin</small></a>
    <nav class="side-nav">
      <?php foreach ($nav as [$url, $label, $icon, $match]): ?>
        <a href="<?= site_url($url) ?>" class="<?= url_is($match) ? 'on' : '' ?>"><?= admin_icon($icon) ?><span><?= $label ?></span><?php if ($icon === 'mail' && ($unread ?? 0) > 0): ?><em class="pill"><?= (int) $unread ?></em><?php endif ?><?php if ($icon === 'clipboard' && ($newRegs ?? 0) > 0): ?><em class="pill"><?= (int) $newRegs ?></em><?php endif ?><?php if ($icon === 'star' && ($newReviews ?? 0) > 0): ?><em class="pill"><?= (int) $newReviews ?></em><?php endif ?><?php if ($icon === 'eye'): ?><em class="pill" title="Unpublished changes"<?= ($cmsPending ?? 0) > 0 ? '' : ' hidden' ?>><?= (int) ($cmsPending ?? 0) ?></em><?php endif ?></a>
      <?php endforeach ?>
    </nav>
    <div class="side-foot">
      <a href="<?= site_url('/') ?>" target="_blank" rel="noopener"><?= admin_icon('external') ?><span>View website</span></a>
      <a href="<?= site_url('admin/account') ?>" class="<?= url_is('admin/account*') ? 'on' : '' ?>"><?= admin_icon('user') ?><span><?= esc($adminName ?? 'Account') ?></span></a>
      <form method="post" action="<?= site_url('admin/logout') ?>"><?= csrf_field() ?><button type="submit"><?= admin_icon('logout') ?><span>Sign out</span></button></form>
    </div>
  </aside>
  <div class="side-scrim" id="scrim"></div>

  <main class="main">
    <header class="topbar">
      <button class="menu-btn" id="menuBtn" aria-label="Open menu"><?= admin_icon('menu') ?></button>
      <div>
        <?php if (! empty($crumb)): ?><div class="crumb"><?= $crumb ?></div><?php endif ?>
        <h1><?= esc($title ?? '') ?></h1>
      </div>
      <div class="top-actions"><?= $this->renderSection('actions') ?></div>
    </header>

    <?php if ($flash): ?>
      <div class="flash <?= esc($flash[0]) ?>" role="status"><?= $flash[1] /* app-generated, user parts escaped */ ?><button class="x" aria-label="Dismiss">×</button></div>
    <?php endif ?>
    <?php if (($errs = session('errors')) && is_array($errs)): ?>
      <div class="flash err" role="alert">Please check the highlighted fields.<button class="x" aria-label="Dismiss">×</button></div>
    <?php endif ?>

    <div class="content">
      <?= $this->renderSection('content') ?>
    </div>
  </main>
</div>

<dialog class="confirm" id="confirm">
  <form method="dialog">
    <h3>Are you sure?</h3>
    <p id="confirmText">This can't be undone.</p>
    <div class="row-end">
      <button value="cancel" class="btn ghost">Cancel</button>
      <button value="ok" class="btn danger" id="confirmOk">Delete</button>
    </div>
  </form>
</dialog>
<script src="<?= base_url('assets/js/admin.js') ?>?v=<?= filemtime(FCPATH . 'assets/js/admin.js') ?>" defer></script>
</body>
</html>
