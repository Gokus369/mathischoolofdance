<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<nav class="tabs">
  <a href="<?= site_url('admin/enquiries') ?>" class="<?= $filter === 'all' ? 'on' : '' ?>">All</a>
  <a href="<?= site_url('admin/enquiries?show=unread') ?>" class="<?= $filter === 'unread' ? 'on' : '' ?>">Unread <em><?= $unread ?></em></a>
</nav>
<?php if ($enquiries): ?>
  <div class="card flush">
    <ul class="inbox">
      <?php foreach ($enquiries as $e): ?>
        <li class="<?= $e['is_read'] ? '' : 'unread' ?>">
          <a href="<?= site_url('admin/enquiries/' . $e['id']) ?>">
            <span class="avatar"><?= esc(mb_strtoupper(mb_substr($e['name'], 0, 1))) ?></span>
            <span class="who"><b><?= esc($e['name']) ?></b><small><?= esc($e['email'] ?: $e['phone']) ?></small></span>
            <span class="what"><?php if ($e['dance_style']): ?><em class="tag"><?= esc($e['dance_style']) ?></em><?php endif ?><?php if ($e['age_group']): ?><em class="tag soft"><?= esc($e['age_group']) ?></em><?php endif ?><span class="muted"><?= esc(text_excerpt($e['message'] ?? '', 90)) ?></span></span>
            <time><?= date('j M', strtotime($e['created_at'])) ?><small><?= date('H:i', strtotime($e['created_at'])) ?></small></time>
          </a>
        </li>
      <?php endforeach ?>
    </ul>
  </div>
  <div class="pager-wrap"><?= $pager->links() ?></div>
<?php else: ?>
  <div class="card blank big"><span class="blank-icon"><?= admin_icon('mail') ?></span><h2><?= $filter === 'unread' ? 'All caught up' : 'No enquiries yet' ?></h2><p>Messages sent through the “Join a class” form on the website arrive here.</p></div>
<?php endif ?>
<?= $this->endSection() ?>
