<!DOCTYPE html>
<html lang="en-GB">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Sign in · Mathi Admin</title>
<link rel="icon" href="<?= base_url('icon-192.png') ?>" type="image/png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/css/admin.css') ?>?v=<?= filemtime(FCPATH . 'assets/css/admin.css') ?>">
</head>
<body class="login-page">
  <div class="login-art" style="background-image:url('<?= base_url('assets/img/founder/founder-05.jpg') ?>')">
    <div class="login-quote">
      <svg viewBox="0 0 120 24" fill="none" stroke="currentColor" stroke-width="1"><path d="M0 12h44M76 12h44"/><path d="M60 2l10 10-10 10-10-10z"/><circle cx="60" cy="12" r="3" fill="currentColor"/></svg>
      <p>Bhava · Raga · Tala</p>
    </div>
  </div>
  <div class="login-panel">
    <form method="post" action="<?= site_url('admin/login') ?>" class="login-card">
      <?= csrf_field() ?>
      <div class="side-brand dark"><b>Mathi</b><small>Studio admin</small></div>
      <h1>Welcome back</h1>
      <p class="muted">Sign in to manage programs, the gallery and enquiries.</p>
      <?php if (session('error')): ?><div class="flash err"><?= esc(session('error')) ?></div><?php endif ?>
      <?php if (session('message')): ?><div class="flash ok"><?= esc(session('message')) ?></div><?php endif ?>
      <label class="field"><span>Email</span><input type="email" name="email" value="<?= esc(old('email')) ?>" required autofocus autocomplete="username"></label>
      <label class="field"><span>Password</span><input type="password" name="password" required autocomplete="current-password"></label>
      <button class="btn primary wide" type="submit">Sign in</button>
      <a href="<?= site_url('/') ?>" class="back-link">← Back to the website</a>
    </form>
  </div>
</body>
</html>
