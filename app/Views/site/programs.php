<?= $this->extend('site/layout') ?>
<?= $this->section('content') ?>
<?= view('site/_page_hero', [
    'eyebrow' => 'Programs & Events',
    'heading' => 'On stage *with Mathi*',
    'lead'    => 'Performances, workshops, productions and festival programmes, past and to come.',
    'crumbs'  => ['Programs'],
    'k'       => 'page_programs',
    'bgDefault' => 'assets/img/founder/founder-04.jpg',
]) ?>

<section class="sec tight">
  <div class="wrap">
    <div class="flex gap-1.5 border-b border-gold/20" role="tablist">
      <a role="tab" href="<?= site_url('programs') ?>" aria-selected="<?= $tab === 'upcoming' ? 'true' : 'false' ?>" class="tab<?= $tab === 'upcoming' ? ' on' : '' ?>">Upcoming <sup class="ml-1 text-[.6rem] tracking-normal text-gold"><?= count($upcoming) ?></sup></a>
      <a role="tab" href="<?= site_url('programs?show=previous') ?>" aria-selected="<?= $tab === 'previous' ? 'true' : 'false' ?>" class="tab<?= $tab === 'previous' ? ' on' : '' ?>">Previous <sup class="ml-1 text-[.6rem] tracking-normal text-gold"><?= count($past) ?></sup></a>
    </div>

    <?php $list = $tab === 'upcoming' ? $upcoming : $past; ?>
    <?php if ($list): ?>
      <div class="mt-11 grid gap-7 sm:grid-cols-[repeat(auto-fill,minmax(300px,1fr))]">
        <?php foreach ($list as $i => $p): ?><?= view('site/_program_card', ['p' => $p, 'delay' => 'd' . ($i % 3)]) ?><?php endforeach ?>
      </div>
    <?php elseif ($tab === 'upcoming'): ?>
      <?= view('site/_empty', ['title' => 'New dates are being choreographed', 'text' => "Nothing is announced just yet. Message us and we'll tell you about the next performance or workshop.", 'notify' => true]) ?>
    <?php else: ?>
      <?= view('site/_empty', ['title' => 'The archive is being written', 'text' => 'Past performances and workshops will appear here.']) ?>
    <?php endif ?>
  </div>
</section>
<?= $this->endSection() ?>
