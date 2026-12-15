<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<?php
$phoneDigits = preg_replace('/\D+/', '', (string) $e['phone']);
if (str_starts_with($phoneDigits, '0')) {
    $phoneDigits = '44' . substr($phoneDigits, 1); // UK local number -> international for WhatsApp
}
$reply = 'Hi ' . explode(' ', $e['name'])[0] . ', thank you for contacting ' . setting('school_name') . '!';
?>
<div class="form-layout">
  <div class="form-main">
    <section class="card">
      <div class="msg-head">
        <span class="avatar lg"><?= esc(mb_strtoupper(mb_substr($e['name'], 0, 1))) ?></span>
        <div><h2><?= esc($e['name']) ?></h2><small class="muted">Received <?= date('l j F Y, H:i', strtotime($e['created_at'])) ?></small></div>
      </div>
      <dl class="kv">
        <?php if ($e['email']): ?><dt>Email</dt><dd><a href="mailto:<?= esc($e['email']) ?>"><?= esc($e['email']) ?></a></dd><?php endif ?>
        <?php if ($e['phone']): ?><dt>Phone</dt><dd><a href="tel:<?= esc($e['phone']) ?>"><?= esc($e['phone']) ?></a></dd><?php endif ?>
        <dt>Dance style</dt><dd><?= esc($e['dance_style'] ?: '—') ?></dd>
        <dt>For</dt><dd><?= esc($e['age_group'] ?: '—') ?></dd>
      </dl>
      <div class="message"><?= $e['message'] ? nl2br(esc($e['message'])) : '<span class="muted">No message.</span>' ?></div>
    </section>
  </div>
  <aside class="form-side">
    <section class="card">
      <h2 class="card-title">Reply</h2>
      <?php if ($phoneDigits): ?><a class="btn wa wide" href="https://wa.me/<?= esc($phoneDigits) ?>?text=<?= rawurlencode($reply) ?>" target="_blank" rel="noopener">Reply on WhatsApp</a><?php endif ?>
      <?php if ($e['email']): ?><a class="btn ghost wide" href="mailto:<?= esc($e['email']) ?>?subject=<?= rawurlencode('Your enquiry to ' . setting('school_name')) ?>&body=<?= rawurlencode($reply . "\n\n") ?>">Reply by email</a><?php endif ?>
    </section>
    <form method="post" action="<?= site_url('admin/enquiries/' . $e['id'] . '/toggle') ?>"><?= csrf_field() ?><button class="btn ghost wide">Mark as unread</button></form>
    <form method="post" action="<?= site_url('admin/enquiries/' . $e['id'] . '/delete') ?>" data-confirm="Delete this enquiry from <?= esc($e['name']) ?>?"><?= csrf_field() ?><button class="btn danger-ghost wide"><?= admin_icon('trash') ?> Delete</button></form>
    <a href="<?= site_url('admin/enquiries') ?>" class="btn ghost wide">← Back to inbox</a>
  </aside>
</div>
<?= $this->endSection() ?>
