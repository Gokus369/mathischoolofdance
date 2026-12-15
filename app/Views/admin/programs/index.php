<?= $this->extend('admin/layout') ?>
<?= $this->section('actions') ?>
<a href="<?= site_url('admin/programs/new') ?>" class="btn primary"><?= admin_icon('plus') ?> New program</a>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
<nav class="tabs">
  <?php foreach (['upcoming' => 'Upcoming', 'past' => 'Previous', 'drafts' => 'Drafts', 'all' => 'All'] as $k => $label): ?>
    <a href="<?= site_url('admin/programs?tab=' . $k) ?>" class="<?= $tab === $k ? 'on' : '' ?>"><?= $label ?> <em><?= $counts[$k] ?></em></a>
  <?php endforeach ?>
</nav>

<?php if ($programs): ?>
<div class="card flush">
  <table class="table">
    <thead><tr><th></th><th>Program</th><th>Date</th><th>Where</th><th>Status</th><th class="r">Actions</th></tr></thead>
    <tbody>
    <?php foreach ($programs as $p): $up = is_upcoming($p); ?>
      <tr>
        <td class="poster-cell"><?php if ($p['poster']): ?><img src="<?= esc(upload_url(preg_replace('/\.jpg$/', '-thumb.jpg', $p['poster']))) ?>" alt=""><?php else: ?><span class="noposter"><?= admin_icon('calendar') ?></span><?php endif ?></td>
        <td><a href="<?= site_url('admin/programs/' . $p['id'] . '/edit') ?>" class="strong"><?= esc($p['title']) ?></a><small class="muted block"><?= esc($p['category']) ?><?= $p['is_featured'] ? ' · ★ Featured' : '' ?></small></td>
        <td class="nowrap"><?= esc(program_dates($p)) ?><?= $p['start_time'] ? '<small class="muted block">' . esc($p['start_time']) . '</small>' : '' ?></td>
        <td><?= esc(implode(', ', array_filter([$p['venue'], $p['city']]))) ?: '<span class="muted">—</span>' ?></td>
        <td><?php if (! $p['is_published']): ?><span class="badge draft">Draft</span><?php elseif ($up): ?><span class="badge up">Upcoming</span><?php else: ?><span class="badge past">Previous</span><?php endif ?></td>
        <td class="r nowrap">
          <?php if ($p['is_published']): ?><a href="<?= site_url('programs/' . $p['slug']) ?>" class="icon-btn" target="_blank" rel="noopener" title="View on site"><?= admin_icon('eye') ?></a><?php endif ?>
          <a href="<?= site_url('admin/programs/' . $p['id'] . '/edit') ?>" class="icon-btn" title="Edit"><?= admin_icon('edit') ?></a>
          <form method="post" action="<?= site_url('admin/programs/' . $p['id'] . '/delete') ?>" class="inline" data-confirm="Delete “<?= esc($p['title']) ?>”? Its poster is deleted too. Photos linked to it stay in the gallery."><?= csrf_field() ?><button class="icon-btn danger" title="Delete"><?= admin_icon('trash') ?></button></form>
        </td>
      </tr>
    <?php endforeach ?>
    </tbody>
  </table>
</div>
<?php else: ?>
  <div class="card blank big">
    <span class="blank-icon"><?= admin_icon('calendar') ?></span>
    <h2><?= ['upcoming' => 'No upcoming programs', 'past' => 'No previous programs yet', 'drafts' => 'No drafts', 'all' => 'No programs yet'][$tab] ?></h2>
    <p>Add performances, workshops and productions. A program moves from “Upcoming” to “Previous” automatically once its date has passed.</p>
    <a href="<?= site_url('admin/programs/new') ?>" class="btn primary"><?= admin_icon('plus') ?> New program</a>
  </div>
<?php endif ?>
<?= $this->endSection() ?>
