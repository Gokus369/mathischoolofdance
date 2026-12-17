<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<?php use App\Models\ReviewModel; $v = static fn (string $k) => old($k, (string) ($r[$k] ?? '')); $new = ! $r['id']; ?>
<form method="post" action="<?= site_url($new ? 'admin/reviews' : 'admin/reviews/' . $r['id']) ?>" class="form-layout">
  <?= csrf_field() ?>
  <div class="form-main">
    <section class="card">
      <h2 class="card-title">Review</h2>
      <?php if ($new): ?><p class="hint" style="margin-bottom:16px">Only add reviews that someone really gave you, in their own words, and with their permission to show their name.</p><?php endif ?>
      <div class="cols">
        <label class="field"><span>Name</span><input type="text" name="name" value="<?= esc($v('name')) ?>" maxlength="80" required><?= field_error('name') ?></label>
        <label class="field"><span>Who they are <i>(optional)</i></span><input type="text" name="relation" value="<?= esc($v('relation')) ?>" maxlength="60" list="relations" placeholder="e.g. Parent of a student"><?= field_error('relation') ?></label>
      </div>
      <datalist id="relations"><?php foreach (ReviewModel::RELATIONS as $rel): ?><option value="<?= esc($rel) ?>"><?php endforeach ?></datalist>
      <fieldset class="field"><span>Rating</span>
        <div class="star-input"><?php for ($n = 5; $n >= 1; $n--): ?><input type="radio" name="rating" value="<?= $n ?>" id="st<?= $n ?>"<?= (int) $v('rating') === $n ? ' checked' : '' ?>><label for="st<?= $n ?>" title="<?= $n ?> star<?= $n > 1 ? 's' : '' ?>">★</label><?php endfor ?></div>
        <?= field_error('rating') ?>
      </fieldset>
      <label class="field"><span>What they said</span><textarea name="body" rows="7" maxlength="2000" required><?= esc($v('body')) ?></textarea><?= field_error('body') ?></label>
      <?php if (! $new && $r['source'] === 'website'): ?>
        <p class="hint">Sent from the website on <?= date('j M Y, H:i', strtotime($r['created_at'])) ?><?php if ($r['email']): ?> · <a href="mailto:<?= esc($r['email']) ?>"><?= esc($r['email']) ?></a> (not shown on the site)<?php endif ?></p>
      <?php endif ?>
    </section>
  </div>
  <aside class="form-side">
    <section class="card">
      <h2 class="card-title">Details</h2>
      <label class="field"><span>Where it was given</span><select name="source"><?php foreach (ReviewModel::SOURCES as $k => $label): ?><option value="<?= $k ?>"<?= $v('source') === $k ? ' selected' : '' ?>><?= $label ?></option><?php endforeach ?></select><?= field_error('source') ?></label>
      <label class="field"><span>Date</span><input type="date" name="review_date" value="<?= esc($v('review_date')) ?>"><?= field_error('review_date') ?></label>
      <label class="switch"><input type="checkbox" name="is_published" value="1"<?= old('is_published', $r['is_published'] ?? 0) ? ' checked' : '' ?>><i></i><span>Show on website</span></label>
      <label class="switch"><input type="checkbox" name="is_featured" value="1"<?= old('is_featured', $r['is_featured'] ?? 0) ? ' checked' : '' ?>><i></i><span>Feature it (large dark card, shown first)</span></label>
      <button class="btn primary wide" type="submit"><?= $new ? 'Add review' : 'Save review' ?></button>
    </section>
    <a href="<?= site_url('admin/reviews') ?>" class="btn ghost wide">← Back to reviews</a>
    <?php if (! $new): ?><button type="submit" form="del" class="btn danger-ghost wide"><?= admin_icon('trash') ?> Delete review</button><?php endif ?>
  </aside>
</form>
<?php if (! $new): ?><form id="del" method="post" action="<?= site_url('admin/reviews/' . $r['id'] . '/delete') ?>" data-confirm="Delete this review? This can’t be undone."><?= csrf_field() ?></form><?php endif ?>
<?= $this->endSection() ?>
