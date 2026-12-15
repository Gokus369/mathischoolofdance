<?php
use App\Models\RegistrationModel as R;

$age = R::age($r['date_of_birth']);
$phoneDigits = preg_replace('/\D+/', '', (string) $r['phone']);
if (str_starts_with($phoneDigits, '0')) {
    $phoneDigits = '44' . substr($phoneDigits, 1); // UK local number -> international for WhatsApp
}
$contact = $r['guardian_name'] ?: $r['student_name'];
$reply = 'Hi ' . explode(' ', $contact)[0] . ', thank you for registering for ' . $r['class_name'] . ' classes at ' . setting('school_name') . '!';
$fmt = static fn (?string $v) => $v !== null && $v !== '' ? esc($v) : '<span class="muted">—</span>';
?>
<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<div class="form-layout">
  <div class="form-main">
    <section class="card">
      <div class="msg-head">
        <span class="avatar lg"><?= esc(mb_strtoupper(mb_substr($r['student_name'], 0, 1))) ?></span>
        <div><h2><?= esc($r['student_name']) ?></h2><small class="muted">Registered <?= date('l j F Y, H:i', strtotime($r['created_at'])) ?></small></div>
        <span class="st st-<?= esc($r['status']) ?>" style="margin-left:auto"><?= esc(R::STATUSES[$r['status']] ?? $r['status']) ?></span>
      </div>
      <h3 class="kv-title">Class</h3>
      <dl class="kv">
        <dt>Class</dt><dd><b><?= esc($r['class_name']) ?></b></dd>
        <dt>Level</dt><dd><?= $fmt($r['level']) ?></dd>
        <dt>Attend</dt><dd><?= $fmt($r['format']) ?></dd>
        <dt>Days</dt><dd><?= $fmt($r['preferred_days']) ?></dd>
        <dt>Time</dt><dd><?= $fmt($r['preferred_time']) ?></dd>
      </dl>
      <h3 class="kv-title">Student &amp; contact</h3>
      <dl class="kv">
        <dt>Date of birth</dt><dd><?= date('j F Y', strtotime($r['date_of_birth'])) ?> <span class="muted">(<?= $age ?> years)</span></dd>
        <dt>Parent / guardian</dt><dd><?= $fmt($r['guardian_name']) ?></dd>
        <dt>Email</dt><dd><a href="mailto:<?= esc($r['email']) ?>"><?= esc($r['email']) ?></a></dd>
        <dt>Phone</dt><dd><a href="tel:<?= esc($r['phone']) ?>"><?= esc($r['phone']) ?></a></dd>
        <dt>Town / postcode</dt><dd><?= $fmt($r['location']) ?></dd>
        <dt>Heard from</dt><dd><?= $fmt($r['heard_from']) ?></dd>
        <dt>Photo consent</dt><dd><?= $r['photo_consent'] ? '<span class="yes">Yes</span>' : '<span class="no">No</span>' ?></dd>
      </dl>
      <div class="message"><?= $r['notes'] ? nl2br(esc($r['notes'])) : '<span class="muted">No notes from the student.</span>' ?></div>
    </section>
  </div>
  <aside class="form-side">
    <section class="card">
      <h2 class="card-title">Contact</h2>
      <?php if ($phoneDigits): ?><a class="btn wa wide" href="https://wa.me/<?= esc($phoneDigits) ?>?text=<?= rawurlencode($reply) ?>" target="_blank" rel="noopener">Message on WhatsApp</a><?php endif ?>
      <a class="btn ghost wide" style="margin-top:10px" href="mailto:<?= esc($r['email']) ?>?subject=<?= rawurlencode('Your ' . $r['class_name'] . ' registration – ' . setting('school_name')) ?>&body=<?= rawurlencode($reply . "\n\n") ?>">Reply by email</a>
    </section>
    <form class="card" method="post" action="<?= site_url('admin/registrations/' . $r['id']) ?>">
      <?= csrf_field() ?>
      <h2 class="card-title">Progress</h2>
      <label class="field"><span>Status</span>
        <select name="status">
          <?php foreach (R::STATUSES as $key => $label): ?><option value="<?= $key ?>"<?= $r['status'] === $key ? ' selected' : '' ?>><?= esc($label) ?></option><?php endforeach ?>
        </select>
      </label>
      <label class="field"><span>Private notes <i>(only admins see these)</i></span>
        <textarea name="admin_notes" rows="4" maxlength="5000" placeholder="Trial booked for…, fees discussed…"><?= esc($r['admin_notes'] ?? '') ?></textarea>
      </label>
      <button class="btn primary wide">Save</button>
    </form>
    <form method="post" action="<?= site_url('admin/registrations/' . $r['id'] . '/delete') ?>" data-confirm="Delete the registration from <?= esc($r['student_name']) ?>? This can't be undone."><?= csrf_field() ?><button class="btn danger-ghost wide"><?= admin_icon('trash') ?> Delete</button></form>
    <a href="<?= site_url('admin/registrations') ?>" class="btn ghost wide">← All registrations</a>
  </aside>
</div>
<?= $this->endSection() ?>
