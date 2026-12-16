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
      <h1 class="big gold-type"><span class="sr-only"><?= esc(setting('school_name')) ?> — </span>Mathi</h1>
      <?php $tl = explode(' ', setting('tagline', 'The art of Bharatanatyam')); $last = array_pop($tl); ?>
      <div class="mid"><?= esc(implode(' ', $tl)) ?> <em><?= esc($last) ?></em></div>
      <div class="mt-[34px] flex flex-col items-center gap-2.5 text-[.62rem] uppercase tracking-[.4em] text-cream/75"><span>Scroll to begin</span><i class="drip-line h-10"></i></div>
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
      <div class="big gold-type">Mathi</div>
    </div></div>
    <div class="side r outro"><div class="mv">
      <p>Bharatanatyam · Mohiniyattam · Semi-classical · Bollywood. Anyone can dance, so come and learn with us.</p>
      <div class="btns">
        <a href="#about" class="btn btn-fill">Begin</a>
        <a href="<?= esc(wa_link("I'd like to book a trial class.")) ?>" class="btn btn-wa" target="_blank" rel="noopener"><?= wa_icon() ?> Book a trial</a>
      </div>
    </div></div>

    <div class="rail absolute top-1/2 right-[clamp(14px,2.4vw,34px)] z-[4] flex -translate-y-1/2 flex-col items-end gap-3.5 max-md:hidden" id="rail">
      <button data-go="0"><span>Begin</span><i></i></button>
      <button data-go="0.22"><span>Salangai</span><i></i></button>
      <button data-go="0.43"><span>Aaharya</span><i></i></button>
      <button data-go="0.59"><span>Abhinaya</span><i></i></button>
      <button data-go="0.755"><span>Nritta</span><i></i></button>
      <button data-go="1"><span>Namaskaram</span><i></i></button>
    </div>
    <div class="counter num-lining absolute bottom-[30px] left-[clamp(20px,4vw,56px)] z-[4] font-serif text-[.95rem] tracking-[.15em] text-cream/55 max-md:bottom-[18px] max-md:text-[.8rem]"><b id="fnum" class="font-medium text-gold-soft">001</b> / 360</div>
    <div class="absolute bottom-0 left-0 z-[4] h-0.5 w-full bg-gold/10"><i id="prog"></i></div>
  </div>
</section>

<!-- ================= ABOUT ================= -->
<section class="sec bg-linear-to-b from-ink to-ink-2" id="about">
  <div class="wrap grid items-center gap-[clamp(40px,7vw,110px)] md:grid-cols-[1.05fr_1fr]">
    <div class="relative reveal">
      <div class="frame-img"><img src="<?= frame_url('desktop', 130) ?>" alt="Bharatanatyam dancer in abhinaya" loading="lazy" class="object-[55%_center]"></div>
      <div class="frame-img reveal d2 absolute! -right-[2%] -bottom-[10%] w-[44%] aspect-square! shadow-[0_30px_60px_rgba(0,0,0,.6)] md:-right-[8%]"><img src="<?= frame_url('desktop', 10) ?>" alt="Salangai, the dancer's ankle bells" loading="lazy"></div>
    </div>
    <div>
      <div class="label reveal">Welcome to Mathi</div>
      <h2 class="title reveal d1"><?= esc(explode(' ', setting('alt_name'), 2)[0]) ?> <em><?= esc(explode(' ', setting('alt_name'), 2)[1] ?? '') ?></em></h2>
      <p class="lead reveal d2"><?= esc(setting('school_name')) ?> is a home for Indian classical and semi-classical dance in the UK. Students of every age learn the discipline, grace and storytelling of the tradition, from their first adavu to the stage.</p>
      <p class="lead reveal d3">Alongside regular classes, Mathi creates <strong>productions, workshops and choreography</strong> for festivals, events and seasonal celebrations such as Margazhi.</p>
      <div class="reveal d3 mt-[46px] grid gap-px border border-gold/20 bg-gold/20 sm:grid-cols-3">
        <?php foreach (['Nritta' => 'Pure dance &amp; rhythm', 'Nritya' => 'Expressive storytelling', 'Natya' => 'Dramatic performance'] as $k => $v): ?>
          <div class="bg-ink-2 px-[18px] py-[22px]"><b class="block font-serif text-2xl font-medium text-gold-soft"><?= $k ?></b><span class="text-[.78rem] tracking-[.04em] text-cream/60"><?= $v ?></span></div>
        <?php endforeach ?>
      </div>
      <div class="reveal d3 mt-10"><a href="#courses" class="btn">Explore classes</a></div>
    </div>
  </div>
</section>

<div class="overflow-hidden border-y border-gold/20 bg-maroon-deep py-[26px]" aria-hidden="true">
  <div class="marquee-track flex w-max animate-marquee gap-14">
    <?php for ($i = 0; $i < 2; $i++): ?><?php foreach (['Alarippu', 'Jathiswaram', 'Shabdam', 'Varnam', 'Padam', 'Thillana', 'Mangalam'] as $m): ?><span class="marquee-item"><?= $m ?></span><?php endforeach ?><?php endfor ?>
  </div>
</div>

<!-- ================= UPCOMING PROGRAMS ================= -->
<section class="sec bg-linear-to-b from-ink-2 from-0% to-ink to-70%" id="upcoming">
  <div class="wrap">
    <div class="flex flex-wrap items-end justify-between gap-x-10 gap-y-[30px]">
      <div>
        <div class="label reveal">On the calendar</div>
        <h2 class="title reveal d1">Upcoming <em>programs</em></h2>
      </div>
      <?php if ($upcoming): ?><a href="<?= site_url('programs') ?>" class="link-arrow reveal d2">All programs <span aria-hidden="true">→</span></a><?php endif ?>
    </div>
    <?php if ($upcoming): ?>
      <div class="mt-[60px] grid gap-7 sm:grid-cols-[repeat(auto-fill,minmax(300px,1fr))]">
        <?php foreach ($upcoming as $i => $p): ?><?= view('site/_program_card', ['p' => $p, 'delay' => 'd' . $i]) ?><?php endforeach ?>
      </div>
    <?php else: ?>
      <?= view('site/_empty', ['title' => 'New dates are being choreographed', 'text' => 'Performances, workshops and productions are announced here first. Message us to hear about the next one.', 'ig' => $ig, 'notify' => true]) ?>
    <?php endif ?>
  </div>
</section>

<!-- ================= FOUNDER ================= -->
<section class="sec overflow-hidden bg-ink-2" id="guru">
  <span id="founder" class="anchor"></span>
  <div class="wrap grid items-center gap-[clamp(40px,7vw,110px)] md:grid-cols-2">
    <div>
      <div class="label reveal">The Founder</div>
      <h2 class="title reveal d1">Rooted in <em>tradition</em>, made for the stage</h2>
      <blockquote class="reveal d2 mt-[30px] border-l border-gold pl-7 font-serif text-[clamp(1.6rem,2.8vw,2.4rem)] leading-[1.3] italic">Anyone can dance. Every class is about finding the rhythm that already lives inside each student.</blockquote>
      <div class="reveal d3 mt-7 text-[.78rem] uppercase tracking-[.35em] text-gold">Founder · <?= esc(setting('school_name')) ?><?php if (setting('founder_instagram')): ?> &amp; <a href="<?= esc(setting('founder_instagram')) ?>" target="_blank" rel="noopener" class="border-b">Sirène Dansante</a><?php endif ?></div>
      <p class="lead reveal d3">Mathi brings classical technique, musicality and abhinaya together with a love of performance. Students take part in stage shows, productions and community events throughout the year.</p>
    </div>
    <div class="relative mb-[8%] md:mb-0">
      <div class="frame-img reveal parallax" data-speed="0.08"><img src="<?= base_url('assets/img/founder/founder-01.jpg') ?>" alt="The founder of Mathi in an orange Bharatanatyam costume" loading="lazy" class="object-[50%_25%]"></div>
      <div class="frame-img reveal d2 absolute! -bottom-[8%] -left-[4%] w-[40%] shadow-[0_30px_60px_rgba(0,0,0,.6)] md:-left-[10%]"><img src="<?= base_url('assets/img/founder/founder-03.jpg') ?>" alt="The founder in a cream and pink costume" loading="lazy" class="object-[50%_20%]"></div>
    </div>
  </div>

  <?php $moments = [
      ['founder-02', 'Dancing under the arch'],
      ['founder-05', 'Mudra'],
      ['founder-04', 'At the Geethanjali festival'],
      ['founder-06', 'In the garden'],
  ]; ?>
  <div class="wrap mt-[clamp(70px,9vw,120px)]">
    <div class="label reveal">Moments with the founder</div>
    <div class="mt-6 grid grid-cols-2 gap-3 md:grid-cols-4 md:gap-4" data-lightbox>
      <?php foreach ($moments as $i => [$f, $cap]): ?>
        <figure class="g reveal d<?= $i % 3 ?> group relative aspect-[4/5] cursor-zoom-in overflow-hidden" data-cap="<?= esc($cap) ?>" data-full="<?= base_url("assets/img/founder/$f.jpg") ?>">
          <img class="size-full object-cover object-[50%_25%] saturate-[.9] transition duration-[1200ms] ease-silk group-hover:scale-[1.06] group-hover:saturate-[1.1]" src="<?= base_url("assets/img/founder/$f.jpg") ?>" alt="<?= esc($cap) ?>" loading="lazy">
        </figure>
      <?php endforeach ?>
    </div>
  </div>
</section>

<!-- ================= WATCH (performance video) ================= -->
<section class="relative isolate overflow-hidden bg-night" id="watch">
  <video class="absolute inset-0 -z-20 size-full object-cover" src="<?= base_url('media/mathi-loop.mp4') ?>" poster="<?= base_url('media/mathi-loop.jpg') ?>" autoplay muted loop playsinline preload="metadata" aria-hidden="true" data-loop></video>
  <div class="absolute inset-0 -z-10 bg-linear-to-b from-night/85 via-night/35 to-night/90"></div>
  <div class="wrap flex min-h-[min(82vh,760px)] flex-col items-center justify-center py-[clamp(90px,12vw,150px)] text-center">
    <div class="label reveal justify-center">On Stage</div>
    <h2 class="title reveal d1">Watch the founder <em>perform</em></h2>
    <p class="lead reveal d2 mx-auto">A complete Bharatanatyam solo, filmed live on the Mathi stage.</p>
    <button type="button" class="reveal d3 group mt-10 flex items-center gap-5 text-left" data-video="<?= base_url('media/mathi-performance.mp4') ?>" data-poster="<?= base_url('media/mathi-performance.jpg') ?>" aria-label="Play the full performance video, 9 minutes">
      <span class="flex size-[84px] items-center justify-center rounded-full border border-gold/60 bg-night/40 text-gold-soft backdrop-blur-sm transition duration-500 ease-silk group-hover:scale-110 group-hover:border-gold group-hover:bg-gold group-hover:text-ink">
        <svg viewBox="0 0 24 24" class="ml-1 size-7" fill="currentColor" aria-hidden="true"><path d="M7 4.5v15l13-7.5z"/></svg>
      </span>
      <span class="flex flex-col gap-1.5">
        <span class="text-[.78rem] uppercase tracking-[.35em] text-gold">Play performance</span>
        <span class="text-[.85rem] text-cream/60">9 minutes · sound on</span>
      </span>
    </button>
  </div>
</section>

<div id="vmodal" class="fixed inset-0 z-[95] flex items-center justify-center bg-night/95 p-[4vw]" role="dialog" aria-modal="true" aria-label="Performance video">
  <button type="button" class="vm-close lb-btn top-[22px] right-[22px]" aria-label="Close video">×</button>
  <video controls playsinline preload="none" class="aspect-video max-h-[82vh] w-full max-w-[1200px] bg-black shadow-[0_40px_80px_rgba(0,0,0,.7)]"></video>
</div>

<!-- ================= COURSES ================= -->
<?php $courses = [
    ['01', 'Bharatanatyam', 'bharatanatyam', 'Classical training from the first adavu to the complete margam.', ['Adavus &amp; foundations', 'Margam repertoire', 'Stage preparation']],
    ['02', 'Mohiniyattam', 'mohiniyattam', 'The dance of the enchantress from Kerala, with swaying movement and lyrical grace.', ['Basic steps &amp; chuzhippu', 'Hastas &amp; expression', 'Traditional items']],
    ['03', 'Semi-classical', 'semi-classical', 'Classical grammar in a freer style, choreographed for the stage and for joy.', ['Stage choreography', 'Group performances', 'Festival programmes']],
    ['04', 'Bollywood', 'bollywood', 'High-energy, expressive and fun. Film dance for celebrations, events and fitness.', ['Fun choreography', 'Events &amp; weddings', 'Kids &amp; adult groups']],
]; ?>
<section class="sec bg-cream text-ink" id="courses">
  <div class="wrap">
    <div class="flex flex-wrap items-end justify-between gap-x-10 gap-y-[30px]">
      <div>
        <div class="label reveal text-maroon before:bg-maroon">It's time!</div>
        <h2 class="title reveal d1 [&_em]:text-maroon">Offers more than <em>just training</em></h2>
      </div>
      <p class="lead reveal d2 max-w-[44ch] text-ink/70">Four dance styles for every age and level, plus workshops and bespoke choreography for events throughout the year.</p>
    </div>
    <div class="mt-[70px] grid gap-[22px] sm:grid-cols-2 lg:grid-cols-4">
      <?php foreach ($courses as $i => [$num, $name, $slug, $blurb, $items]): ?>
        <article class="course reveal<?= $i ? ' d' . $i : '' ?> relative flex flex-col overflow-hidden border border-maroon/15 bg-paper px-7 pt-9 pb-[34px] transition duration-600 ease-silk hover:-translate-y-2.5 hover:shadow-[0_30px_60px_-20px_rgba(140,28,46,.35)]">
          <div class="num-lining font-serif text-[3.4rem] leading-none font-medium text-maroon/15"><?= $num ?></div>
          <h3 class="mt-[18px] mb-2.5 font-serif text-[1.75rem] font-medium text-maroon"><?= $name ?></h3>
          <p class="text-[.92rem] text-ink/70"><?= $blurb ?></p>
          <ul class="mt-[18px] flex-1 text-[.8rem] tracking-[.06em] text-ink/60"><?php foreach ($items as $it): ?><li><?= $it ?></li><?php endforeach ?></ul>
          <a class="course-cta mt-[22px] inline-flex items-center gap-2.5 self-start border-b border-maroon/35 pb-1.5 text-[.68rem] uppercase tracking-[.28em] text-maroon transition-all duration-300 hover:gap-4 hover:border-maroon hover:text-maroon-deep" href="<?= site_url('register?class=' . $slug) ?>">Register</a>
        </article>
      <?php endforeach ?>
    </div>
  </div>
</section>

<!-- ================= MARGAM ================= -->
<section class="sec bg-linear-to-b from-ink-2 to-ink" id="journey">
  <div class="wrap">
    <div class="label reveal">The Margam</div>
    <h2 class="title reveal d1">A recital in <em>six movements</em></h2>
    <p class="lead reveal d2">The traditional Bharatanatyam repertoire moves from invocation to celebration. It takes the dancer from pure rhythm to deep emotion and back again.</p>
    <div class="steps relative mt-[70px] grid grid-cols-2 gap-y-[46px] sm:grid-cols-3 lg:grid-cols-6 lg:gap-y-0">
      <?php foreach ([['Alarippu', 'The blossoming. An invocation in pure rhythm.', ''], ['Jathiswaram', 'Intricate footwork woven with melody.', ' d1'], ['Shabdam', 'The first touch of story and expression.', ' d2'], ['Varnam', 'The centrepiece of nritta and abhinaya.', ' d3'], ['Padam', 'Slow, lyrical, deeply emotive.', ' d2'], ['Thillana', 'A joyous, rhythmic finale.', ' d3']] as [$t, $d, $dl]): ?>
        <div class="group reveal<?= $dl ?> relative pr-5"><i class="mb-7 block size-[19px] rotate-45 border border-gold bg-ink transition-colors duration-500 group-hover:bg-gold"></i><b class="block font-serif text-[1.45rem] font-medium text-gold-soft"><?= $t ?></b><span class="text-[.84rem] text-cream/60"><?= $d ?></span></div>
      <?php endforeach ?>
    </div>
  </div>
</section>

<?php if ($past): ?>
<!-- ================= PREVIOUS PROGRAMS ================= -->
<section class="sec bg-ink" id="previous">
  <div class="wrap">
    <div class="flex flex-wrap items-end justify-between gap-x-10 gap-y-[30px]">
      <div>
        <div class="label reveal">From the archive</div>
        <h2 class="title reveal d1">Previous <em>programs</em></h2>
      </div>
      <a href="<?= site_url('programs?show=previous') ?>" class="link-arrow reveal d2">See all <span aria-hidden="true">→</span></a>
    </div>
    <ol class="mt-[50px] border-t border-gold/20">
      <?php foreach ($past as $i => $p): ?>
        <li class="reveal d<?= min($i, 3) ?> border-b border-gold/20">
          <a class="plist-row group grid grid-cols-[84px_1fr_24px] items-center gap-3.5 px-2 py-6 transition-all duration-500 md:grid-cols-[120px_1fr_40px] md:gap-6" href="<?= site_url('programs/' . $p['slug']) ?>">
            <time datetime="<?= esc($p['start_date']) ?>"><b class="num-lining block font-serif text-2xl leading-none font-medium text-gold-soft"><?= date('j M', strtotime($p['start_date'])) ?></b><small class="text-[.7rem] tracking-[.3em] text-cream/45"><?= date('Y', strtotime($p['start_date'])) ?></small></time>
            <span class="font-serif text-[clamp(1.3rem,2.2vw,1.8rem)] leading-[1.15]"><?= esc($p['title']) ?><small class="mt-1.5 block font-sans text-[.72rem] uppercase tracking-[.2em] text-gold/75"><?= esc(implode(' · ', array_filter([$p['category'], $p['venue'], $p['city']]))) ?></small></span>
            <span class="text-xl text-gold transition-transform duration-400 group-hover:translate-x-1.5" aria-hidden="true">→</span>
          </a>
        </li>
      <?php endforeach ?>
    </ol>
  </div>
</section>
<?php endif ?>

<!-- ================= GALLERY PREVIEW ================= -->
<?php if ($photos): ?>
<section class="sec bg-ink" id="gallery">
  <div class="wrap">
    <div class="flex flex-wrap items-end justify-between gap-x-10 gap-y-[30px]">
      <div>
        <div class="label reveal">See the Performances</div>
        <h2 class="title reveal d1">Workshops &amp; <em>Events</em></h2>
      </div>
      <a href="<?= site_url('gallery') ?>" class="link-arrow reveal d2">Full gallery <span aria-hidden="true">→</span></a>
    </div>
    <div class="collage<?= count($photos) === 7 ? '' : ' even' ?>" data-lightbox>
      <?php foreach ($photos as $i => $g): ?>
        <figure class="g g<?= $i + 1 ?> reveal d<?= $i % 3 ?> group relative cursor-zoom-in overflow-hidden" data-cap="<?= esc($g['title'] ?: $g['category']) ?>" data-full="<?= esc(upload_url($g['image'])) ?>">
          <img class="size-full object-cover saturate-[.85] transition duration-[1200ms] ease-silk group-hover:scale-[1.07] group-hover:saturate-[1.1]" src="<?= esc(upload_url($g['thumb'] ?: $g['image'])) ?>" alt="<?= esc($g['title'] ?: $g['category']) ?>" loading="lazy">
        </figure>
      <?php endforeach ?>
    </div>
  </div>
</section>
<?php endif ?>

<!-- ================= BEYOND THE CLASSROOM ================= -->
<section class="sec bg-ink-2" id="board">
  <div class="wrap">
    <div class="label reveal">Beyond the Classroom</div>
    <h2 class="title reveal d1">Stages, productions <em>&amp; celebrations</em></h2>
    <p class="lead reveal d2">Dance at Mathi doesn't stay in the studio. Students perform, collaborate and celebrate the art form together.</p>
    <div class="mt-16 grid gap-7 md:grid-cols-2">
      <?php foreach ([['✦', 'Workshops &amp; Choreography', 'For schools, festivals &amp; events', 'Bespoke choreography and dance workshops for cultural events, celebrations, festivals and community groups.', ''], ['❋', 'Productions &amp; Events', 'Margazhi · Seasonal showcases', 'Seasonal showcases and productions where students of all levels share the stage, from little ones to seniors.', ' d1']] as [$ico, $h3, $sub, $txt, $dl]): ?>
        <div class="reveal<?= $dl ?> flex flex-col items-start gap-7 border border-gold/20 bg-linear-140 from-maroon/20 to-transparent to-70% p-7 md:flex-row md:p-9">
          <div class="flex size-[86px] flex-none items-center justify-center rounded-full border border-gold bg-maroon-deep font-serif text-[2rem] text-gold-soft"><?= $ico ?></div>
          <div><h3 class="font-serif text-[1.7rem] font-medium"><?= $h3 ?></h3><small class="mt-1 mb-3.5 block text-[.68rem] uppercase tracking-[.3em] text-gold"><?= $sub ?></small><p class="text-[.94rem] text-cream/70"><?= $txt ?></p></div>
        </div>
      <?php endforeach ?>
    </div>
  </div>
</section>

<!-- ================= ENQUIRE ================= -->
<section id="register" class="relative overflow-hidden px-5 py-[clamp(120px,16vw,220px)]">
  <span id="enquire" class="anchor"></span>
  <div class="parallax absolute inset-x-0 -inset-y-[12%] bg-cover bg-center brightness-[.38] saturate-[.9] after:absolute after:inset-0 after:bg-radial after:from-oxblood/35 after:to-ink/90 after:content-['']" data-speed="0.15" style="background-image:url('<?= frame_url('desktop', 340) ?>')"></div>
  <div class="wrap relative grid items-center gap-[clamp(40px,7vw,100px)] lg:grid-cols-[1fr_minmax(320px,520px)]">
    <div>
      <svg class="motif reveal" viewBox="0 0 120 24" fill="none" stroke="#C9A45C" stroke-width="1" aria-hidden="true"><path d="M0 12h44M76 12h44"/><path d="M60 2l10 10-10 10-10-10z"/><circle cx="60" cy="12" r="3" fill="#C9A45C"/></svg>
      <div class="label reveal mt-7">Come learn with us</div>
      <h2 class="title reveal d1 text-[clamp(2.8rem,7vw,6rem)]">It's time to <em>dance</em></h2>
      <p class="lead reveal d2">Classes are open for Bharatanatyam, Mohiniyattam, Semi-classical and Bollywood. Tell us a little about yourself and we'll find the right class for you.</p>
      <ul class="reveal d3 mt-[34px] grid gap-3 [&_a]:inline-flex [&_a]:items-center [&_a]:gap-3 [&_a]:text-[.95rem] [&_a]:text-cream/85 [&_a]:transition-colors [&_a:hover]:text-gold-soft [&_svg]:size-[18px] [&_svg]:text-gold">
        <li><a href="<?= esc(wa_link()) ?>" target="_blank" rel="noopener"><?= wa_icon() ?> <?= esc(setting('phone_display')) ?></a></li>
        <?php if ($ig): ?><li><a href="<?= esc($ig) ?>" target="_blank" rel="noopener"><?= ig_icon() ?> @<?= esc(trim((string) parse_url($ig, PHP_URL_PATH), '/')) ?></a></li><?php endif ?>
        <?php if (setting('email')): ?><li><a href="mailto:<?= esc(setting('email')) ?>">✉ <?= esc(setting('email')) ?></a></li><?php endif ?>
      </ul>
    </div>
    <div class="form-card reveal d2">
      <?= view('site/_enquiry_form') ?>
    </div>
  </div>
</section>

<?= $this->endSection() ?>
