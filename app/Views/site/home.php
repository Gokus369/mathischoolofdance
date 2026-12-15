<?= $this->extend('site/layout') ?>
<?= $this->section('content') ?>
<?php $ig = setting('instagram'); ?>

<!-- ================= CINEMATIC SCROLL SEQUENCE ================= -->
<section id="sequence" data-frames="<?= base_url('frames') ?>">
  <div class="stage" id="top">
    <div class="film" id="film">
      <canvas id="frames" aria-label="A Bharatanatyam dancer performs, from the first step to namaskaram" role="img"></canvas>
      <div class="vignette"></div>
      <div class="dim" id="dim"></div>
      <div class="grain"></div>
    </div>
    <div class="shade" id="shade"></div>
    <div class="hero-title" id="heroTitle">
      <svg viewBox="0 0 140 40" fill="none" stroke="#E6CF9C" stroke-width="1.2" aria-hidden="true"><path d="M0 20h46M94 20h46"/><path d="M70 4l16 16-16 16-16-16z"/><path d="M70 12l8 8-8 8-8-8z" fill="#C9A45C"/><circle cx="50" cy="20" r="2.5" fill="#E6CF9C"/><circle cx="90" cy="20" r="2.5" fill="#E6CF9C"/></svg>
      <div class="eyebrow">School of Dance · UK</div>
      <h1 class="big"><span class="sr-only"><?= esc(setting('school_name')) ?> — </span>Mathi</h1>
      <?php $tl = explode(' ', setting('tagline', 'The art of Bharatanatyam')); $last = array_pop($tl); ?>
      <div class="mid"><?= esc(implode(' ', $tl)) ?> <em><?= esc($last) ?></em></div>
      <div class="hint"><span>Scroll to begin</span><i></i></div>
    </div>

    <div class="chapter c-2" data-start="0.12" data-end="0.33" data-dir="-1">
      <span class="roman" aria-hidden="true">I</span>
      <div class="eyebrow">Salangai</div>
      <h2>Every journey begins <em>with a single step</em></h2>
      <p>Bells at the ankle, alta on the feet. The first beat of the foot on stone is a prayer to the earth that carries us.</p>
    </div>
    <div class="chapter c-3" data-start="0.35" data-end="0.505" data-dir="1">
      <span class="roman" aria-hidden="true">II</span>
      <div class="eyebrow">Aaharya</div>
      <h2>Woven in silk, <em>bound by tradition</em></h2>
      <p>Pleats that bloom like a fan, temple jewellery that catches the light. Each detail has been carried down through generations.</p>
    </div>
    <div class="chapter c-4" data-start="0.52" data-end="0.665" data-dir="-1">
      <span class="roman" aria-hidden="true">III</span>
      <div class="eyebrow">Abhinaya</div>
      <h2>The eyes speak <em>what words cannot</em></h2>
      <p>A glance, a mudra, a quiet smile. Abhinaya turns a story into something you feel.</p>
    </div>
    <div class="chapter c-5" data-start="0.68" data-end="0.83" data-dir="1">
      <span class="roman" aria-hidden="true">IV</span>
      <div class="eyebrow">Nritta</div>
      <h2>Geometry in <em>motion</em></h2>
      <p>Araimandi, adavus and the lines of the body traced against the temple pillars. Discipline lets the dancer move freely.</p>
    </div>

    <div class="side l outro"><div class="mv">
      <div class="eyebrow">V · Namaskaram</div>
      <h2 class="mid">Welcome to</h2>
      <div class="big">Mathi</div>
    </div></div>
    <div class="side r outro"><div class="mv">
      <p style="margin-top:0">Bharatanatyam · Mohiniyattam · Semi-classical · Bollywood. Anyone can dance, so come and learn with us.</p>
      <div class="btns">
        <a href="#about" class="btn fill">Begin</a>
        <a href="<?= esc(wa_link("I'd like to book a trial class.")) ?>" class="btn wa" target="_blank" rel="noopener"><?= wa_icon() ?> Book a trial</a>
      </div>
    </div></div>

    <div class="rail" id="rail">
      <button data-go="0"><span>Begin</span><i></i></button>
      <button data-go="0.22"><span>Salangai</span><i></i></button>
      <button data-go="0.43"><span>Aaharya</span><i></i></button>
      <button data-go="0.59"><span>Abhinaya</span><i></i></button>
      <button data-go="0.755"><span>Nritta</span><i></i></button>
      <button data-go="1"><span>Namaskaram</span><i></i></button>
    </div>
    <div class="counter"><b id="fnum">001</b> / 360</div>
    <div class="progress"><i id="prog"></i></div>
  </div>
</section>

<!-- ================= ABOUT ================= -->
<section class="block" id="about">
  <div class="wrap about-grid">
    <div class="about-img reveal">
      <div class="frame-img"><img src="<?= frame_url('desktop', 130) ?>" alt="Bharatanatyam dancer in abhinaya" loading="lazy" style="object-position:55% center"></div>
      <div class="frame-img small reveal d2"><img src="<?= frame_url('desktop', 10) ?>" alt="Salangai, the dancer's ankle bells" loading="lazy"></div>
    </div>
    <div>
      <div class="label reveal">Welcome to Mathi</div>
      <h2 class="title reveal d1"><?= esc(explode(' ', setting('alt_name'), 2)[0]) ?> <em><?= esc(explode(' ', setting('alt_name'), 2)[1] ?? '') ?></em></h2>
      <p class="lead reveal d2"><?= esc(setting('school_name')) ?> is a home for Indian classical and semi-classical dance in the UK. Students of every age learn the discipline, grace and storytelling of the tradition, from their first adavu to the stage.</p>
      <p class="lead reveal d3">Alongside regular classes, Mathi creates <strong>productions, workshops and choreography</strong> for festivals, events and seasonal celebrations such as Margazhi.</p>
      <div class="pillars reveal d3">
        <div><b>Nritta</b><span>Pure dance &amp; rhythm</span></div>
        <div><b>Nritya</b><span>Expressive storytelling</span></div>
        <div><b>Natya</b><span>Dramatic performance</span></div>
      </div>
      <div style="margin-top:40px" class="reveal d3"><a href="#courses" class="btn">Explore classes</a></div>
    </div>
  </div>
</section>

<div class="marquee" aria-hidden="true">
  <div class="marquee-track">
    <?php for ($i = 0; $i < 2; $i++): ?><span>Alarippu</span><span>Jathiswaram</span><span>Shabdam</span><span>Varnam</span><span>Padam</span><span>Thillana</span><span>Mangalam</span><?php endfor ?>
  </div>
</div>

<!-- ================= UPCOMING PROGRAMS ================= -->
<section class="block" id="upcoming">
  <div class="wrap">
    <div class="sec-head">
      <div>
        <div class="label reveal">On the calendar</div>
        <h2 class="title reveal d1">Upcoming <em>programs</em></h2>
      </div>
      <?php if ($upcoming): ?><a href="<?= site_url('programs') ?>" class="link-arrow reveal d2">All programs <span aria-hidden="true">→</span></a><?php endif ?>
    </div>
    <?php if ($upcoming): ?>
      <div class="pgrid">
        <?php foreach ($upcoming as $i => $p): ?><?= view('site/_program_card', ['p' => $p, 'delay' => 'd' . $i]) ?><?php endforeach ?>
      </div>
    <?php else: ?>
      <div class="empty reveal d2">
        <svg viewBox="0 0 120 24" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true"><path d="M0 12h44M76 12h44"/><path d="M60 2l10 10-10 10-10-10z"/><circle cx="60" cy="12" r="3" fill="currentColor"/></svg>
        <h3>New dates are being choreographed</h3>
        <p>Performances, workshops and productions are announced here first. Message us to hear about the next one.</p>
        <div class="cta-row" style="margin-top:26px">
          <?php if ($ig): ?><a href="<?= esc($ig) ?>" class="btn" target="_blank" rel="noopener"><?= ig_icon() ?> Follow on Instagram</a><?php endif ?>
          <a href="<?= esc(wa_link('Please let me know about your upcoming programs.')) ?>" class="btn wa" target="_blank" rel="noopener"><?= wa_icon() ?> Notify me</a>
        </div>
      </div>
    <?php endif ?>
  </div>
</section>

<!-- ================= FOUNDER ================= -->
<section class="block" id="guru">
  <span id="founder" class="anchor"></span>
  <div class="wrap guru-grid">
    <div>
      <div class="label reveal">The Founder</div>
      <h2 class="title reveal d1">Rooted in <em>tradition</em>, made for the stage</h2>
      <blockquote class="guru-quote reveal d2">Anyone can dance. Every class is about finding the rhythm that already lives inside each student.</blockquote>
      <div class="guru-name reveal d3">Founder · <?= esc(setting('school_name')) ?><?php if (setting('founder_instagram')): ?> &amp; <a href="<?= esc(setting('founder_instagram')) ?>" target="_blank" rel="noopener" style="border-bottom:1px solid">Sirène Dansante</a><?php endif ?></div>
      <p class="lead reveal d3">Mathi brings classical technique, musicality and abhinaya together with a love of performance. Students take part in stage shows, productions and community events throughout the year.</p>
    </div>
    <div class="frame-img reveal parallax" data-speed="0.08"><img src="<?= frame_url('desktop', 200) ?>" alt="Dancer performing in a temple mandapam" loading="lazy" style="object-position:50% center"></div>
  </div>
</section>

<!-- ================= COURSES ================= -->
<section class="block" id="courses">
  <div class="wrap">
    <div class="sec-head">
      <div>
        <div class="label reveal">It's time!</div>
        <h2 class="title reveal d1">Offers more than <em>just training</em></h2>
      </div>
      <p class="lead reveal d2" style="max-width:44ch">Four dance styles for every age and level, plus workshops and bespoke choreography for events throughout the year.</p>
    </div>
    <div class="courses">
      <article class="course reveal"><div class="num">01</div><h3>Bharatanatyam</h3><p>Classical training from the first adavu to the complete margam.</p><ul><li>Adavus &amp; foundations</li><li>Margam repertoire</li><li>Stage preparation</li></ul><a class="course-cta" href="<?= site_url('register?class=bharatanatyam') ?>">Register</a></article>
      <article class="course reveal d1"><div class="num">02</div><h3>Mohiniyattam</h3><p>The dance of the enchantress from Kerala, with swaying movement and lyrical grace.</p><ul><li>Basic steps &amp; chuzhippu</li><li>Hastas &amp; expression</li><li>Traditional items</li></ul><a class="course-cta" href="<?= site_url('register?class=mohiniyattam') ?>">Register</a></article>
      <article class="course reveal d2"><div class="num">03</div><h3>Semi-classical</h3><p>Classical grammar in a freer style, choreographed for the stage and for joy.</p><ul><li>Stage choreography</li><li>Group performances</li><li>Festival programmes</li></ul><a class="course-cta" href="<?= site_url('register?class=semi-classical') ?>">Register</a></article>
      <article class="course reveal d3"><div class="num">04</div><h3>Bollywood</h3><p>High-energy, expressive and fun. Film dance for celebrations, events and fitness.</p><ul><li>Fun choreography</li><li>Events &amp; weddings</li><li>Kids &amp; adult groups</li></ul><a class="course-cta" href="<?= site_url('register?class=bollywood') ?>">Register</a></article>
    </div>
  </div>
</section>

<!-- ================= MARGAM ================= -->
<section class="block" id="journey">
  <div class="wrap">
    <div class="label reveal">The Margam</div>
    <h2 class="title reveal d1">A recital in <em>six movements</em></h2>
    <p class="lead reveal d2">The traditional Bharatanatyam repertoire moves from invocation to celebration. It takes the dancer from pure rhythm to deep emotion and back again.</p>
    <div class="steps">
      <div class="step reveal"><i></i><b>Alarippu</b><span>The blossoming. An invocation in pure rhythm.</span></div>
      <div class="step reveal d1"><i></i><b>Jathiswaram</b><span>Intricate footwork woven with melody.</span></div>
      <div class="step reveal d2"><i></i><b>Shabdam</b><span>The first touch of story and expression.</span></div>
      <div class="step reveal d3"><i></i><b>Varnam</b><span>The centrepiece of nritta and abhinaya.</span></div>
      <div class="step reveal d2"><i></i><b>Padam</b><span>Slow, lyrical, deeply emotive.</span></div>
      <div class="step reveal d3"><i></i><b>Thillana</b><span>A joyous, rhythmic finale.</span></div>
    </div>
  </div>
</section>

<?php if ($past): ?>
<!-- ================= PREVIOUS PROGRAMS ================= -->
<section class="block" id="previous">
  <div class="wrap">
    <div class="sec-head">
      <div>
        <div class="label reveal">From the archive</div>
        <h2 class="title reveal d1">Previous <em>programs</em></h2>
      </div>
      <a href="<?= site_url('programs?show=previous') ?>" class="link-arrow reveal d2">See all <span aria-hidden="true">→</span></a>
    </div>
    <ol class="plist">
      <?php foreach ($past as $i => $p): ?>
        <li class="reveal d<?= min($i, 3) ?>">
          <a href="<?= site_url('programs/' . $p['slug']) ?>">
            <time datetime="<?= esc($p['start_date']) ?>"><b><?= date('j M', strtotime($p['start_date'])) ?></b><small><?= date('Y', strtotime($p['start_date'])) ?></small></time>
            <span class="pl-title"><?= esc($p['title']) ?><small><?= esc(implode(' · ', array_filter([$p['category'], $p['venue'], $p['city']]))) ?></small></span>
            <span class="pl-go" aria-hidden="true">→</span>
          </a>
        </li>
      <?php endforeach ?>
    </ol>
  </div>
</section>
<?php endif ?>

<!-- ================= GALLERY PREVIEW ================= -->
<?php if ($photos): ?>
<section class="block" id="gallery">
  <div class="wrap">
    <div class="sec-head">
      <div>
        <div class="label reveal">See the Performances</div>
        <h2 class="title reveal d1">Workshops &amp; <em>Events</em></h2>
      </div>
      <a href="<?= site_url('gallery') ?>" class="link-arrow reveal d2">Full gallery <span aria-hidden="true">→</span></a>
    </div>
    <div class="gallery<?= count($photos) === 7 ? '' : ' even' ?>" data-lightbox>
      <?php foreach ($photos as $i => $g): ?>
        <figure class="g g<?= $i + 1 ?> reveal d<?= $i % 3 ?>" data-cap="<?= esc($g['title'] ?: $g['category']) ?>" data-full="<?= esc(upload_url($g['image'])) ?>">
          <img src="<?= esc(upload_url($g['thumb'] ?: $g['image'])) ?>" alt="<?= esc($g['title'] ?: $g['category']) ?>" loading="lazy">
        </figure>
      <?php endforeach ?>
    </div>
  </div>
</section>
<?php endif ?>

<!-- ================= BEYOND THE CLASSROOM ================= -->
<section class="block" id="board">
  <div class="wrap">
    <div class="label reveal">Beyond the Classroom</div>
    <h2 class="title reveal d1">Stages, productions <em>&amp; celebrations</em></h2>
    <p class="lead reveal d2">Dance at Mathi doesn't stay in the studio. Students perform, collaborate and celebrate the art form together.</p>
    <div class="board">
      <div class="member reveal"><div class="avatar">✦</div><div><h3>Workshops &amp; Choreography</h3><small>For schools, festivals &amp; events</small><p>Bespoke choreography and dance workshops for cultural events, celebrations, festivals and community groups.</p></div></div>
      <div class="member reveal d1"><div class="avatar">❋</div><div><h3>Productions &amp; Events</h3><small>Margazhi · Seasonal showcases</small><p>Seasonal showcases and productions where students of all levels share the stage, from little ones to seniors.</p></div></div>
    </div>
  </div>
</section>

<!-- ================= ENQUIRE ================= -->
<section id="register">
  <span id="enquire" class="anchor"></span>
  <div class="bg parallax" data-speed="0.15"></div>
  <div class="wrap register-grid">
    <div class="register-copy">
      <svg class="motif reveal" viewBox="0 0 120 24" fill="none" stroke="#C9A45C" stroke-width="1" aria-hidden="true"><path d="M0 12h44M76 12h44"/><path d="M60 2l10 10-10 10-10-10z"/><circle cx="60" cy="12" r="3" fill="#C9A45C"/></svg>
      <div class="label reveal" style="margin-top:28px">Come learn with us</div>
      <h2 class="title reveal d1">It's time to <em>dance</em></h2>
      <p class="lead reveal d2">Classes are open for Bharatanatyam, Mohiniyattam, Semi-classical and Bollywood. Tell us a little about yourself and we'll find the right class for you.</p>
      <ul class="contact-list reveal d3">
        <li><a href="<?= esc(wa_link()) ?>" target="_blank" rel="noopener"><?= wa_icon() ?> <?= esc(setting('phone_display')) ?></a></li>
        <?php if ($ig): ?><li><a href="<?= esc($ig) ?>" target="_blank" rel="noopener"><?= ig_icon() ?> @<?= esc(trim((string) parse_url($ig, PHP_URL_PATH), '/')) ?></a></li><?php endif ?>
        <?php if (setting('email')): ?><li><a href="mailto:<?= esc(setting('email')) ?>">✉ <?= esc(setting('email')) ?></a></li><?php endif ?>
      </ul>
    </div>
    <div class="register-form reveal d2">
      <?= view('site/_enquiry_form') ?>
    </div>
  </div>
</section>

<?= $this->endSection() ?>
