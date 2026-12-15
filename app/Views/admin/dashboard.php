<?= $this->extend('admin/layout') ?>
<?= $this->section('actions') ?>
<a href="<?= site_url('admin/programs/new') ?>" class="btn primary"><?= admin_icon('plus') ?> New program</a>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
<p class="hello">Namaskaram, <?= esc(explode(' ', (string) $adminName)[0]) ?>. Here is what's happening at Mathi.</p>

<div class="stats">
  <a href="<?= site_url('admin/programs') ?>" class="stat"><span>Upcoming programs</span><b><?= $counts['upcoming'] ?></b><small><?= $counts['past'] ?> previous · <?= $counts['drafts'] ?> draft<?= $counts['drafts'] === 1 ? '' : 's' ?></small></a>
  <a href="<?= site_url('admin/registrations?status=new') ?>" class="stat accent"><span>New registrations</span><b><?= $newRegs ?></b><small><?= $regTotal ?> in total</small></a>
  <a href="<?= site_url('admin/gallery') ?>" class="stat"><span>Gallery photos</span><b><?= $photoCount ?></b><small>across all categories</small></a>
  <a href="<?= site_url('admin/enquiries?show=unread') ?>" class="stat"><span>New enquiries</span><b><?= $unread ?></b><small><?= $enqTotal ?> in total</small></a>
</div>

<div class="cols">
  <section class="card">
    <header class="card-head"><h2>Coming up</h2><a href="<?= site_url('admin/programs') ?>" class="link">All programs →</a></header>
    <?php if ($next): ?>
      <ul class="rows">
        <?php foreach ($next as $p): ?>
          <li>
            <span class="datechip"><b><?= date('j', strtotime($p['start_date'])) ?></b><small><?= date('M', strtotime($p['start_date'])) ?></small></span>
            <div class="grow"><a href="<?= site_url('admin/programs/' . $p['id'] . '/edit') ?>" class="strong"><?= esc($p['title']) ?></a><small class="muted"><?= esc(implode(' · ', array_filter([$p['category'], $p['venue'], $p['city']]))) ?></small></div>
            <span class="days"><?php $d = (int) floor((strtotime($p['start_date']) - strtotime(date('Y-m-d'))) / 86400); echo $d <= 0 ? 'Now on' : ($d === 1 ? 'Tomorrow' : "in {$d} days"); ?></span>
          </li>
        <?php endforeach ?>
      </ul>
    <?php else: ?>
      <div class="blank"><p>No upcoming programs yet.</p><a href="<?= site_url('admin/programs/new') ?>" class="btn ghost sm"><?= admin_icon('plus') ?> Add one</a></div>
    <?php endif ?>
  </section>

  <section class="card">
    <header class="card-head"><h2>Latest enquiries</h2><a href="<?= site_url('admin/enquiries') ?>" class="link">Inbox →</a></header>
    <?php if ($enquiries): ?>
      <ul class="rows">
        <?php foreach ($enquiries as $e): ?>
          <li class="<?= $e['is_read'] ? '' : 'unread' ?>">
            <span class="avatar"><?= esc(mb_strtoupper(mb_substr($e['name'], 0, 1))) ?></span>
            <div class="grow"><a href="<?= site_url('admin/enquiries/' . $e['id']) ?>" class="strong"><?= esc($e['name']) ?></a><small class="muted"><?= esc($e['dance_style'] ?: 'General enquiry') ?> · <?= esc(text_excerpt($e['message'] ?? '', 50)) ?></small></div>
            <time class="muted sm"><?= date('j M', strtotime($e['created_at'])) ?></time>
          </li>
        <?php endforeach ?>
      </ul>
    <?php else: ?>
      <div class="blank"><p>No enquiries yet. Messages from the website's form will appear here.</p></div>
    <?php endif ?>
  </section>
</div>

<section class="card">
  <header class="card-head"><h2>Latest registrations</h2><a href="<?= site_url('admin/registrations') ?>" class="link">All registrations →</a></header>
  <?php if ($regs): ?>
    <ul class="rows">
      <?php foreach ($regs as $r): ?>
        <li class="<?= $r['status'] === 'new' ? 'unread' : '' ?>">
          <span class="avatar"><?= esc(mb_strtoupper(mb_substr($r['student_name'], 0, 1))) ?></span>
          <div class="grow"><a href="<?= site_url('admin/registrations/' . $r['id']) ?>" class="strong"><?= esc($r['student_name']) ?></a><small class="muted"><?= esc($r['class_name']) ?> · <?= esc($r['level']) ?> · <?= \App\Models\RegistrationModel::age($r['date_of_birth']) ?> yrs</small></div>
          <span class="st st-<?= esc($r['status']) ?>"><?= esc(\App\Models\RegistrationModel::STATUSES[$r['status']] ?? $r['status']) ?></span>
          <time class="muted sm"><?= date('j M', strtotime($r['created_at'])) ?></time>
        </li>
      <?php endforeach ?>
    </ul>
  <?php else: ?>
    <div class="blank"><p>No registrations yet. Sign-ups from the website's “Join a class” form will appear here.</p></div>
  <?php endif ?>
</section>

<section class="card">
  <header class="card-head"><h2>Recently added photos</h2><a href="<?= site_url('admin/gallery') ?>" class="link">Manage gallery →</a></header>
  <?php if ($photos): ?>
    <div class="thumbs">
      <?php foreach ($photos as $g): ?><a href="<?= site_url('admin/gallery/' . $g['id'] . '/edit') ?>"><img src="<?= esc(upload_url($g['thumb'] ?: $g['image'])) ?>" alt="<?= esc($g['title']) ?>" loading="lazy"></a><?php endforeach ?>
    </div>
  <?php else: ?>
    <div class="blank"><p>No photos yet.</p></div>
  <?php endif ?>
</section>
<?= $this->endSection() ?>
