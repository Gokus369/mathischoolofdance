<?php
use App\Models\RegistrationModel as R;

$q = static fn (array $over) => site_url('admin/registrations') . (($p = http_build_query(array_filter(array_merge(['status' => $status, 'class' => $class], $over), 'strlen'))) ? '?' . $p : '');
$total = array_sum($statusCounts);
?>
<?= $this->extend('admin/layout') ?>
<?= $this->section('actions') ?>
<a href="<?= esc(str_replace(site_url('admin/registrations'), site_url('admin/registrations/export'), $q([]))) ?>" class="btn ghost"><?= admin_icon('download') ?> Export CSV</a>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
<nav class="tabs">
  <a href="<?= esc($q(['status' => ''])) ?>" class="<?= $status === '' ? 'on' : '' ?>">All <em><?= $total ?></em></a>
  <?php foreach (R::STATUSES as $key => $label): ?>
    <a href="<?= esc($q(['status' => $key])) ?>" class="<?= $status === $key ? 'on' : '' ?>"><?= esc($label) ?> <em><?= $statusCounts[$key] ?></em></a>
  <?php endforeach ?>
</nav>
<div class="chips reg-chips">
  <a href="<?= esc($q(['class' => ''])) ?>" class="<?= $class === '' ? 'on' : '' ?>">All classes</a>
  <?php foreach (R::CLASSES as $name): ?><a href="<?= esc($q(['class' => $name])) ?>" class="<?= $class === $name ? 'on' : '' ?>"><?= esc($name) ?></a><?php endforeach ?>
</div>
<?php if ($registrations): ?>
  <div class="card flush">
    <ul class="inbox regs">
      <?php foreach ($registrations as $r): $age = R::age($r['date_of_birth']); ?>
        <li class="<?= $r['status'] === 'new' ? 'unread' : '' ?>">
          <a href="<?= site_url('admin/registrations/' . $r['id']) ?>">
            <span class="avatar"><?= esc(mb_strtoupper(mb_substr($r['student_name'], 0, 1))) ?></span>
            <span class="who"><b><?= esc($r['student_name']) ?></b><small><?= $age ?> yrs<?= $r['guardian_name'] ? ' · parent: ' . esc($r['guardian_name']) : '' ?></small></span>
            <span class="what"><em class="tag"><?= esc($r['class_name']) ?></em><em class="tag soft"><?= esc($r['level']) ?></em><em class="tag soft"><?= esc($r['format']) ?></em><span class="muted"><?= esc($r['phone']) ?></span></span>
            <span class="st st-<?= esc($r['status']) ?>"><?= esc(R::STATUSES[$r['status']] ?? $r['status']) ?></span>
            <time><?= date('j M', strtotime($r['created_at'])) ?><small><?= date('H:i', strtotime($r['created_at'])) ?></small></time>
          </a>
        </li>
      <?php endforeach ?>
    </ul>
  </div>
  <div class="pager-wrap"><?= $pager->links() ?></div>
<?php else: ?>
  <div class="card blank big"><span class="blank-icon"><?= admin_icon('clipboard') ?></span><h2><?= $total ? 'Nothing here' : 'No registrations yet' ?></h2><p><?= $total ? 'No registrations match this filter.' : 'Registrations from the “Join a class” form on the website arrive here.' ?></p><a href="<?= site_url('register') ?>" class="btn ghost" target="_blank" rel="noopener"><?= admin_icon('external') ?> Open the form</a></div>
<?php endif ?>
<?= $this->endSection() ?>
