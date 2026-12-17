<?= $this->extend('admin/layout') ?>
<?= $this->section('actions') ?>
<a href="<?= site_url('admin/reviews/new') ?>" class="btn primary"><?= admin_icon('plus') ?> Add a review</a>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
<?php use App\Models\ReviewModel; ?>
<nav class="tabs">
  <?php foreach (['pending' => 'Waiting for approval', 'published' => 'On the website', 'all' => 'All'] as $k => $label): ?>
    <a href="<?= site_url('admin/reviews?tab=' . $k) ?>" class="<?= $tab === $k ? 'on' : '' ?>"><?= $label ?> <em><?= $counts[$k] ?></em></a>
  <?php endforeach ?>
</nav>
<?php if ($reviews): ?>
  <div class="card flush">
    <ul class="inbox reviews-list">
      <?php foreach ($reviews as $r): ?>
        <li class="<?= $r['is_published'] ? '' : 'unread' ?>">
          <a href="<?= site_url('admin/reviews/' . $r['id'] . '/edit') ?>">
            <span class="avatar"><?= esc(mb_strtoupper(mb_substr($r['name'], 0, 1))) ?></span>
            <span class="who"><b><?= esc($r['name']) ?></b><small><span class="rv-stars" aria-label="<?= (int) $r['rating'] ?> out of 5 stars"><?= str_repeat('★', (int) $r['rating']) ?><i><?= str_repeat('★', 5 - (int) $r['rating']) ?></i></span></small></span>
            <span class="what"><em class="tag"><?= esc(ReviewModel::SOURCES[$r['source']] ?? $r['source']) ?></em><?php if ($r['is_featured']): ?><em class="tag soft">Featured</em><?php endif ?><?php if (! $r['is_published']): ?><em class="tag soft">Hidden</em><?php endif ?><span class="muted"><?= esc(text_excerpt($r['body'], 110)) ?></span></span>
            <time><?= date('j M', strtotime($r['review_date'] ?: $r['created_at'])) ?><small><?= date('Y', strtotime($r['review_date'] ?: $r['created_at'])) ?></small></time>
          </a>
          <form method="post" action="<?= site_url('admin/reviews/' . $r['id'] . '/toggle') ?>" class="rv-act"><?= csrf_field() ?><button type="submit" class="btn sm <?= $r['is_published'] ? 'ghost' : 'primary' ?>"><?= $r['is_published'] ? 'Hide' : 'Approve' ?></button></form>
        </li>
      <?php endforeach ?>
    </ul>
  </div>
  <div class="pager-wrap"><?= $pager->links() ?></div>
<?php else: ?>
  <div class="card blank big"><span class="blank-icon"><?= admin_icon('star') ?></span>
    <h2><?= $tab === 'pending' ? 'Nothing waiting' : 'No reviews yet' ?></h2>
    <p>Reviews written on the website wait here until you approve them. You can also add reviews people gave you on Google, Facebook, Instagram or WhatsApp.</p>
    <a href="<?= site_url('admin/reviews/new') ?>" class="btn primary" style="margin-top:16px"><?= admin_icon('plus') ?> Add a review</a>
  </div>
<?php endif ?>
<?= $this->endSection() ?>
