<?= $this->extend('site/layout') ?>
<?= $this->section('content') ?>
<?= view('site/_page_hero', [
    'eyebrow' => 'Programs & Events',
    'heading' => 'On stage <em>with Mathi</em>',
    'lead'    => 'Performances, workshops, productions and festival programmes, past and to come.',
    'crumbs'  => ['Programs'],
    'bg'      => frame_url('desktop', 270),
]) ?>

<section class="block tight">
  <div class="wrap">
    <div class="tabs" role="tablist">
      <a role="tab" href="<?= site_url('programs') ?>" aria-selected="<?= $tab === 'upcoming' ? 'true' : 'false' ?>" class="<?= $tab === 'upcoming' ? 'on' : '' ?>">Upcoming <sup><?= count($upcoming) ?></sup></a>
      <a role="tab" href="<?= site_url('programs?show=previous') ?>" aria-selected="<?= $tab === 'previous' ? 'true' : 'false' ?>" class="<?= $tab === 'previous' ? 'on' : '' ?>">Previous <sup><?= count($past) ?></sup></a>
    </div>

    <?php $list = $tab === 'upcoming' ? $upcoming : $past; ?>
    <?php if ($list): ?>
      <div class="pgrid">
        <?php foreach ($list as $i => $p): ?><?= view('site/_program_card', ['p' => $p, 'delay' => 'd' . ($i % 3)]) ?><?php endforeach ?>
      </div>
    <?php else: ?>
      <div class="empty">
        <svg viewBox="0 0 120 24" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true"><path d="M0 12h44M76 12h44"/><path d="M60 2l10 10-10 10-10-10z"/><circle cx="60" cy="12" r="3" fill="currentColor"/></svg>
        <?php if ($tab === 'upcoming'): ?>
          <h3>New dates are being choreographed</h3>
          <p>Nothing is announced just yet. Message us and we'll tell you about the next performance or workshop.</p>
          <div class="cta-row" style="margin-top:26px"><a href="<?= esc(wa_link('Please let me know about your upcoming programs.')) ?>" class="btn wa" target="_blank" rel="noopener"><?= wa_icon() ?> Notify me</a></div>
        <?php else: ?>
          <h3>The archive is being written</h3>
          <p>Past performances and workshops will appear here.</p>
        <?php endif ?>
      </div>
    <?php endif ?>
  </div>
</section>
<?= $this->endSection() ?>
