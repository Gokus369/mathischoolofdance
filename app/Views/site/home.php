<?= $this->extend('site/layout') ?>
<?= $this->section('content') ?>
<?php $ig = setting('instagram'); ?>

<!-- ================= CINEMATIC SCROLL SEQUENCE ================= -->
<section id="sequence" data-frames="<?= base_url('frames') ?>" data-frames-v="<?= frames_version() ?>">
  <div class="stage" id="top">
    <div class="film" id="film">
      <canvas id="frames" aria-label="A Bharatanatyam dancer performs, from the first step to namaskaram" role="img"></canvas>
      <div class="vignette"></div>
      <div class="dim" id="dim"></div>
      <div class="grain"></div>
    </div>
    <div class="shade" id="shade"></div>
    <div class="hero-title" id="heroTitle">
      <h1 class="hero-logo"><img src="<?= base_url('assets/img/brand/logo-gold.png') ?>" alt="<?= esc(setting('school_name')) ?>" width="605" height="801" fetchpriority="high"></h1>
      <div class="eyebrow">School of Dance · UK</div>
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
    <div class="counter num-lining absolute bottom-[30px] left-[clamp(20px,4vw,56px)] z-[4] font-serif text-[.95rem] tracking-[.15em] text-cream/55 max-md:bottom-[18px] max-md:text-[.8rem]"><b id="fnum" class="font-medium text-gold-soft">001</b> / 240</div>
    <div class="absolute bottom-0 left-0 z-[4] h-0.5 w-full bg-gold/10"><i id="prog"></i></div>
  </div>
</section>

<!-- ================= ABOUT ================= -->
<section class="sec bg-linear-to-b from-ink to-ink-2" id="about">
  <div class="wrap grid items-center gap-[clamp(40px,7vw,110px)] md:grid-cols-[1.05fr_1fr]">
    <div class="relative reveal">
      <div class="frame-img"><img src="<?= base_url('assets/img/founder/founder-08.jpg') ?>" alt="Nandini in abhinaya, in an orange Bharatanatyam costume" loading="lazy" class="object-[50%_30%]"></div>
      <div class="frame-img reveal d2 absolute! -right-[2%] -bottom-[10%] w-[44%] aspect-square! shadow-[0_30px_60px_rgba(0,0,0,.6)] md:-right-[8%]"><img src="<?= base_url('assets/img/founder/founder-09.jpg') ?>" alt="Nandini and students in blue Bharatanatyam costumes" loading="lazy" class="object-[50%_35%]"></div>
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
      <div class="label reveal">Meet the founder · Nandini</div>
      <h2 class="title reveal d1">Rooted in <em>tradition</em>, made for the stage</h2>
      <blockquote class="reveal d2 mt-[30px] border-l border-gold pl-7 font-serif text-[clamp(1.6rem,2.8vw,2.4rem)] leading-[1.3] italic">Anyone can dance. Every class is about finding the rhythm that already lives inside each student.</blockquote>
      <div class="reveal d3 mt-7 text-[.78rem] uppercase tracking-[.35em] text-gold">Nandini · Founder, <?= esc(setting('school_name')) ?><?php if (setting('founder_instagram')): ?> &amp; <a href="<?= esc(setting('founder_instagram')) ?>" target="_blank" rel="noopener" class="border-b">Sirène Dansante</a><?php endif ?></div>
      <p class="lead reveal d3">Mathi brings classical technique, musicality and abhinaya together with a love of performance. Students take part in stage shows, productions and community events throughout the year.</p>
    </div>
    <div class="relative mb-[8%] md:mb-0">
      <div class="frame-img reveal parallax" data-speed="0.08"><img src="<?= base_url('assets/img/founder/founder-05.jpg') ?>" alt="Nandini, founder of Mathi, in an orange Bharatanatyam costume" loading="lazy" class="object-[42%_center]"></div>
      <div class="frame-img reveal d2 absolute! -bottom-[8%] -left-[4%] w-[40%] shadow-[0_30px_60px_rgba(0,0,0,.6)] md:-left-[10%]"><img src="<?= base_url('assets/img/founder/founder-03.jpg') ?>" alt="Nandini in a cream and pink costume" loading="lazy" class="object-[50%_20%]"></div>
    </div>
  </div>

  <?php $moments = [
      ['founder-02', 'Nandini dancing under the arch'],
      ['founder-07', 'Nandini in white and gold'],
      ['founder-04', 'Nandini at the Geethanjali festival'],
      ['founder-06', 'Nandini in the garden'],
  ]; ?>
  <div class="wrap mt-[clamp(70px,9vw,120px)]">
    <div class="label reveal">Moments with Nandini</div>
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
    <h2 class="title reveal d1">Watch Nandini <em>perform</em></h2>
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
    ['Bharatanatyam', 'bharatanatyam', 'Classical', 'Classical training from the first adavu to the complete margam.', 'A Mathi dancer in a red and green Bharatanatyam costume on stage', 'object-[50%_35%]'],
    ['Mohiniyattam', 'mohiniyattam', 'From Kerala', 'The dance of the enchantress, with swaying movement and lyrical grace.', 'Nandini in a white and gold costume, holding a graceful pose', 'object-[50%_30%]'],
    ['Semi-classical', 'semi-classical', 'On stage', 'Classical grammar in a freer style, choreographed for the stage and for joy.', 'Two dancers in orange costumes performing a duet on stage', 'object-center'],
    ['Bollywood', 'bollywood', 'Fun &amp; fitness', 'High-energy, expressive and fun. Film dance for celebrations, events, weddings and fitness, for kids and adults.', 'Nandini dancing in a bright pink costume on a garden lawn', 'object-[50%_30%]'],
];
$arrow = '<span aria-hidden="true" class="absolute top-4 right-4 z-[2] grid size-10 place-items-center rounded-full bg-white/20 text-cream backdrop-blur-md transition duration-300 group-hover:bg-gold group-hover:text-ink">&rarr;</span>';
$pill = 'inline-block whitespace-nowrap rounded-full px-3.5 py-1 text-[.68rem] tracking-[.12em] uppercase backdrop-blur-md';
?>
<section class="sec bg-cream text-ink" id="courses">
  <div class="wrap">
    <div class="flex flex-wrap items-end justify-between gap-x-10 gap-y-[30px]">
      <div>
        <div class="label reveal text-maroon before:bg-maroon">It's time!</div>
        <h2 class="title reveal d1 [&_em]:text-maroon">Offers more than <em>just training</em></h2>
      </div>
      <p class="lead reveal d2 max-w-[44ch] text-ink/70">Four dance styles for every age and level, plus workshops and bespoke choreography for events throughout the year.</p>
    </div>
    <div class="mt-[60px] grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4 lg:grid-rows-[300px_300px]">
      <?php foreach ($courses as $i => [$name, $slug, $tag, $blurb, $alt, $pos]): $img = base_url('assets/img/courses/' . $slug . '.jpg'); $href = site_url('register?class=' . $slug); ?>
        <?php if ($i < 3): $big = $i === 0; ?>
        <a href="<?= $href ?>" data-course="<?= $slug ?>" class="group reveal<?= $i ? ' d' . $i : '' ?> relative isolate block overflow-hidden rounded-[20px] bg-ink shadow-[0_24px_50px_-28px_rgba(58,10,20,.55)] <?= $big ? 'col-span-2 aspect-[4/3.4] sm:aspect-[16/10] lg:row-span-2 lg:aspect-auto' : 'aspect-[3/4] sm:aspect-[4/3] lg:aspect-auto' ?>">
          <img src="<?= $img ?>" alt="<?= $alt ?>" loading="lazy" class="absolute inset-0 -z-[1] size-full object-cover <?= $pos ?> transition duration-[900ms] ease-silk group-hover:scale-105">
          <span aria-hidden="true" class="absolute inset-0 -z-[1] bg-linear-to-t from-night/90 via-night/30 to-transparent"></span>
          <?= $arrow ?>
          <div class="absolute inset-x-0 bottom-0 <?= $big ? 'p-6 sm:p-8 lg:p-10' : 'p-4 sm:p-6' ?>">
            <span class="<?= $pill ?> bg-white/20 text-cream"><?= $tag ?></span>
            <h3 class="mt-3 font-serif font-medium leading-[1.05] text-cream <?= $big ? 'text-[2rem] sm:text-[2.6rem] lg:text-[3.2rem]' : 'text-[1.35rem] sm:text-[1.7rem]' ?>"><?= $name ?></h3>
            <p class="mt-2 max-w-[40ch] font-serif text-cream/80 italic <?= $big ? 'text-[1.05rem] sm:text-[1.2rem]' : 'hidden text-[.98rem] sm:block' ?>"><?= $blurb ?></p>
            <span class="sr-only">About <?= $name ?> classes</span>
          </div>
        </a>
        <?php else: ?>
        <a href="<?= $href ?>" data-course="<?= $slug ?>" class="group reveal d3 relative col-span-2 grid grid-cols-[1.05fr_1fr] overflow-hidden rounded-[20px] bg-[#F4C3CB] shadow-[0_24px_50px_-28px_rgba(58,10,20,.45)] lg:col-start-3 lg:row-start-2">
          <div class="flex flex-col justify-center p-5 sm:p-7">
            <span class="<?= $pill ?> self-start bg-white/60 text-maroon"><?= $tag ?></span>
            <h3 class="mt-3 font-serif text-[1.5rem] font-medium leading-[1.05] text-maroon sm:text-[2rem]"><?= $name ?></h3>
            <p class="mt-2 font-serif text-[.95rem] text-maroon-deep/75 italic sm:text-[1.05rem]"><?= $blurb ?></p>
            <span class="mt-4 inline-flex items-center gap-2 self-start text-[.68rem] tracking-[.24em] text-maroon uppercase transition-all duration-300 group-hover:gap-3.5">Discover <span aria-hidden="true">&rarr;</span><span class="sr-only"> <?= $name ?> classes</span></span>
          </div>
          <div class="relative min-h-[220px] overflow-hidden rounded-l-[20px]">
            <img src="<?= $img ?>" alt="<?= $alt ?>" loading="lazy" class="absolute inset-0 size-full object-cover <?= $pos ?> transition duration-[900ms] ease-silk group-hover:scale-105">
          </div>
        </a>
        <?php endif ?>
      <?php endforeach ?>
    </div>
  </div>
</section>

<?php $info = include APPPATH . 'Views/site/_course_info.php'; ?>
<?php foreach ($courses as [$name, $slug, $tag, $blurb, $alt, $pos]): if (! isset($info[$slug])) continue; $c = $info[$slug]; ?>
<dialog class="course-modal" id="course-<?= $slug ?>" aria-labelledby="course-<?= $slug ?>-title">
  <article class="relative">
    <button type="button" class="cm-close" data-course-close aria-label="Close">&times;</button>
    <div class="relative h-[clamp(200px,34vh,320px)] overflow-hidden">
      <img src="<?= base_url('assets/img/courses/' . $slug . '.jpg') ?>" alt="<?= $alt ?>" loading="lazy" class="size-full object-cover <?= $pos ?>">
      <span aria-hidden="true" class="absolute inset-0 bg-linear-to-t from-paper via-paper/10 to-transparent"></span>
    </div>
    <div class="relative -mt-16 px-[clamp(22px,5vw,48px)] pb-[clamp(26px,5vw,44px)]">
      <span class="inline-block rounded-full bg-maroon px-3.5 py-1 text-[.66rem] tracking-[.14em] text-cream uppercase"><?= $tag ?></span>
      <h3 id="course-<?= $slug ?>-title" class="mt-3 font-serif text-[clamp(2.2rem,6vw,3.2rem)] leading-none font-medium text-maroon"><?= $name ?></h3>
      <dl class="mt-5 grid grid-cols-3 gap-3 border-y border-maroon/10 py-4 text-[.8rem]">
        <?php foreach ($c['facts'] as $k => $val): ?><div><dt class="text-[.6rem] tracking-[.22em] text-maroon/70 uppercase"><?= $k ?></dt><dd class="mt-1 text-ink/80"><?= esc($val) ?></dd></div><?php endforeach ?>
      </dl>
      <h4 class="cm-h">At a glance</h4>
      <p class="text-[1rem] leading-[1.75] text-ink/80"><?= esc($c['brief']) ?></p>
      <h4 class="cm-h">History</h4>
      <div class="space-y-3 text-[.97rem] leading-[1.75] text-ink/75"><?php foreach ($c['history'] as $para): ?><p><?= esc($para) ?></p><?php endforeach ?></div>
      <h4 class="cm-h">What you'll learn</h4>
      <ul class="flex flex-wrap gap-2"><?php foreach ($c['learn'] as $it): ?><li class="rounded-full border border-maroon/20 bg-white/60 px-3.5 py-1.5 text-[.82rem] text-maroon"><?= esc($it) ?></li><?php endforeach ?></ul>
      <div class="mt-8 flex flex-wrap gap-3">
        <a href="<?= site_url('register?class=' . $slug) ?>" class="btn border-maroon bg-maroon text-cream hover:bg-maroon-deep hover:text-cream">Register for <?= $name ?></a>
        <a href="<?= esc(wa_link('I would like to know more about ' . strip_tags($name) . ' classes.')) ?>" target="_blank" rel="noopener" class="btn border-maroon/40 text-maroon hover:bg-maroon/5 hover:text-maroon"><?= wa_icon() ?> Ask on WhatsApp</a>
      </div>
    </div>
  </article>
</dialog>
<?php endforeach ?>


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

<!-- ================= ALBUM (third scroll animation) ================= -->
<section id="album" class="duet film-album" data-film="<?= base_url('frames/album') ?>" data-count="240" data-sets="desktop,tablet,mobile" data-ext="webp" data-v="<?= @filemtime(FCPATH . 'frames/album/desktop/frame_0001.webp') ?: 1 ?>">
  <div class="duet-stage">
    <canvas role="img" aria-label="Pages of Nandini's photo album turn, showing her Bharatanatyam portraits, and end on a close-up of her smile"></canvas>
    <div class="duet-shade" aria-hidden="true"></div>
    <div class="duet-text">
      <div class="label">Nandini's album</div>
      <h2 class="title">Turn the <em>pages</em></h2>
      <div class="duet-caps">
        <p class="duet-cap" data-from="0" data-to="0.5">Every photograph holds a performance: a glance, a mudra, a moment of abhinaya caught mid-story.</p>
        <p class="duet-cap" data-from="0.5" data-to="1">Years of practice, costume and stage, and still the same joy in every frame.</p>
      </div>
      <a href="<?= site_url('gallery') ?>" class="link-arrow mt-7 inline-block">See the gallery <span aria-hidden="true">→</span></a>
    </div>
    <div class="duet-prog" aria-hidden="true"><i></i></div>
  </div>
</section>

<!-- ================= GALLERY PREVIEW ================= -->
<?php if ($photos): $cats = array_count_values(array_column($photos, 'category')); ksort($cats); ?>
<section class="sec overflow-hidden bg-ink" id="gallery">
  <div class="wrap">
    <div class="flex flex-wrap items-end justify-between gap-x-10 gap-y-[30px]">
      <div>
        <div class="label reveal">See the Performances</div>
        <h2 class="title reveal d1">Workshops &amp; <em>Events</em></h2>
      </div>
      <a href="<?= site_url('gallery') ?>" class="link-arrow reveal d2">Full gallery <span aria-hidden="true">→</span></a>
    </div>
  </div>
  <div class="reel reveal mt-12" data-reel data-lightbox>
    <?php if (count($cats) > 1): ?>
      <div class="flex justify-center px-5">
        <div class="reel-tabs" role="tablist" aria-label="Filter photos">
          <button type="button" role="tab" aria-selected="true" data-cat="">All</button>
          <?php foreach ($cats as $c => $n): ?><button type="button" role="tab" aria-selected="false" data-cat="<?= esc($c) ?>"><?= esc($c) ?></button><?php endforeach ?>
        </div>
      </div>
    <?php endif ?>
    <div class="reel-view mt-9" tabindex="0" role="region" aria-roledescription="carousel" aria-label="Gallery photos. Use the left and right arrow keys to scroll.">
      <div class="reel-track">
        <div class="reel-row" data-row></div>
        <div class="reel-row reel-row-2" data-row></div>
      </div>
      <button type="button" class="reel-btn left-[clamp(12px,3vw,44px)]" data-reel-go="-1" aria-label="Scroll photos left" tabindex="-1">&larr;</button>
      <button type="button" class="reel-btn right-[clamp(12px,3vw,44px)]" data-reel-go="1" aria-label="Scroll photos right" tabindex="-1">&rarr;</button>
    </div>
    <div hidden data-reel-pool>
      <?php foreach ($photos as $g): $cap = $g['title'] ?: $g['category']; ?>
        <figure class="g reel-card group" data-cat="<?= esc($g['category']) ?>" data-cap="<?= esc($cap) ?>" data-full="<?= esc(upload_url($g['image'])) ?>">
          <img src="<?= esc(upload_url($g['image'])) ?>" alt="<?= esc($cap) ?>" loading="lazy" decoding="async" draggable="false">
          <span aria-hidden="true" class="absolute inset-0 bg-linear-to-t from-night/85 via-night/5 to-transparent"></span>
          <span aria-hidden="true" class="reel-zoom"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><path d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7"/></svg></span>
          <figcaption class="absolute inset-x-0 bottom-0 p-3 sm:p-4">
            <span class="block text-[.56rem] tracking-[.24em] text-gold uppercase"><?= esc($g['category']) ?></span>
            <span class="mt-1 block font-serif text-[.98rem] leading-tight text-cream sm:text-[1.12rem]"><?= esc($cap) ?></span>
          </figcaption>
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

<!-- ================= REVIEWS ================= -->
<?php use App\Models\ReviewModel; $rvOpen = session('review_errors') || session('review_error'); ?>
<section class="sec bg-cream text-ink" id="reviews">
  <div class="wrap">
    <div class="text-center">
      <div class="label reveal justify-center text-maroon before:bg-maroon">Kind words</div>
      <h2 class="title reveal d1 [&_em]:text-maroon">Reviews &amp; <em>feedback</em></h2>
      <?php if ($reviewStats['count']): ?>
        <div class="reveal d2 mt-8 inline-flex flex-wrap items-center justify-center gap-x-6 gap-y-4">
          <div class="flex items-center gap-3">
            <span class="num-lining font-serif text-[2.6rem] leading-none font-medium text-maroon"><?= number_format($reviewStats['avg'], 1) ?></span>
            <span class="text-left"><?= review_stars($reviewStats['avg'], 'text-[1.15rem]') ?><small class="mt-1 block text-[.78rem] text-ink/60">from <?= $reviewStats['count'] ?> review<?= $reviewStats['count'] === 1 ? '' : 's' ?></small></span>
          </div>
          <span class="hidden h-10 w-px bg-maroon/20 sm:block" aria-hidden="true"></span>
          <div class="flex items-center gap-3">
            <span class="flex" aria-hidden="true"><?php foreach (array_slice($reviews, 0, 3) as $k => $r): ?><span class="grid size-9 place-items-center rounded-full border-2 border-cream bg-maroon font-serif text-[1rem] text-cream <?= $k ? '-ml-2.5' : '' ?>" style="filter:hue-rotate(<?= $k * 18 ?>deg)"><?= esc(mb_strtoupper(mb_substr($r['name'], 0, 1))) ?></span><?php endforeach ?></span>
            <span class="text-[.9rem] text-ink/70">Loved by our students &amp; families</span>
          </div>
        </div>
      <?php endif ?>
    </div>

    <?php if (session('review_ok')): ?>
      <div class="mx-auto mt-10 max-w-[560px] rounded-2xl border border-maroon/15 bg-paper px-6 py-5 text-center" role="status">
        <p class="font-serif text-[1.35rem] text-maroon">Thank you for your review!</p>
        <p class="mt-1 text-[.92rem] text-ink/70">It will appear here once Nandini has read it.</p>
      </div>
    <?php endif ?>

    <?php if ($reviews): ?>
      <div class="mt-12 gap-4 columns-1 sm:columns-2 lg:columns-3 sm:gap-5" data-reviews>
        <?php foreach ($reviews as $r): $src = ReviewModel::SOURCES[$r['source']] ?? 'Website'; $date = $r['review_date'] ?: $r['created_at']; ?>
          <?php if ($r['is_featured']): ?>
            <figure class="rv reveal mb-4 break-inside-avoid rounded-[20px] bg-ink-2 p-7 text-cream shadow-[0_24px_50px_-30px_rgba(15,10,8,.8)] sm:mb-5 sm:p-8">
              <span aria-hidden="true" class="block font-serif text-[3rem] leading-[.6] text-gold">&ldquo;</span>
              <blockquote class="mt-4 font-serif text-[1.45rem] leading-[1.3] italic sm:text-[1.6rem]"><p class="rv-body"><?= esc($r['body']) ?></p></blockquote>
              <button type="button" class="rv-more text-cream/70" hidden>Read more <span aria-hidden="true">&#8599;</span></button>
              <figcaption class="mt-6 flex items-center justify-between gap-3 border-t border-cream/10 pt-5">
                <span><b class="block font-medium"><?= esc($r['name']) ?></b><?php if ($r['relation']): ?><small class="text-cream/55"><?= esc($r['relation']) ?></small><?php endif ?></span>
                <?= review_stars((float) $r['rating'], 'text-[.95rem]') ?>
              </figcaption>
            </figure>
          <?php else: ?>
            <figure class="rv reveal mb-4 break-inside-avoid rounded-[20px] border border-maroon/10 bg-paper p-6 shadow-[0_18px_40px_-30px_rgba(58,10,20,.45)] sm:mb-5">
              <figcaption class="flex items-center gap-3">
                <span aria-hidden="true" class="grid size-11 shrink-0 place-items-center rounded-full bg-maroon/10 font-serif text-[1.25rem] text-maroon"><?= esc(mb_strtoupper(mb_substr($r['name'], 0, 1))) ?></span>
                <span class="min-w-0"><b class="block truncate font-medium text-ink"><?= esc($r['name']) ?></b><?= review_stars((float) $r['rating'], 'text-[.9rem]') ?></span>
              </figcaption>
              <div class="mt-3.5 flex flex-wrap gap-2 text-[.72rem]">
                <span class="rounded-full bg-maroon/[.07] px-3 py-1 text-maroon"><?= esc($src) ?></span>
                <?php if ($r['relation']): ?><span class="rounded-full bg-ink/[.05] px-3 py-1 text-ink/65"><?= esc($r['relation']) ?></span><?php endif ?>
              </div>
              <blockquote class="mt-4 text-[1.02rem] leading-[1.65] text-ink/85"><p class="rv-body">&ldquo;<?= esc($r['body']) ?>&rdquo;</p></blockquote>
              <button type="button" class="rv-more text-ink" hidden>Read more <span aria-hidden="true">&#8599;</span></button>
              <p class="mt-4 text-[.76rem] text-ink/50"><?= $r['source'] === 'website' ? 'Review' : esc($src) . ' review' ?> · <?= date('j M Y', strtotime($date)) ?></p>
            </figure>
          <?php endif ?>
        <?php endforeach ?>
      </div>
    <?php else: ?>
      <p class="reveal d2 mx-auto mt-8 max-w-[46ch] text-center text-ink/65">No reviews yet. If you've danced with us, watched a show or brought your child to class, we'd love to hear from you.</p>
    <?php endif ?>

    <div class="reveal mt-12 text-center">
      <button type="button" class="btn border-maroon text-maroon hover:bg-maroon hover:text-cream" data-review-open>Write a review</button>
    </div>
  </div>
</section>

<dialog id="rvmodal" class="m-auto w-[min(560px,calc(100%-24px))] bg-transparent p-0 text-cream backdrop:bg-night/80 backdrop:backdrop-blur-sm"<?= $rvOpen ? ' data-open' : '' ?> aria-labelledby="rvTitle">
  <div class="form-card relative max-h-[calc(100dvh-24px)] overflow-y-auto">
    <button type="button" class="absolute top-3 right-3 grid size-10 place-items-center text-[1.5rem] text-cream/60 hover:text-cream" data-review-close aria-label="Close">&times;</button>
    <?php $errs = session('review_errors') ?? []; $err = static fn (string $f) => isset($errs[$f]) ? '<small class="ferr mt-1.5 block">' . esc($errs[$f]) . '</small>' : ''; ?>
    <form method="post" action="<?= site_url('review') ?>" novalidate>
      <?= csrf_field() ?>
      <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
      <span class="text-[.62rem] uppercase tracking-[.32em] text-gold">Your feedback</span>
      <h3 id="rvTitle" class="mt-2.5 font-serif text-[clamp(1.7rem,3vw,2.2rem)] leading-[1.1] font-normal">Write a <em class="text-gold-soft">review</em></h3>
      <?php if (session('review_error')): ?><div class="form-alert mt-4"><?= esc(session('review_error')) ?></div><?php endif ?>
      <fieldset class="mt-6">
        <legend class="text-[.6rem] uppercase tracking-[.3em] text-gold">Your rating *</legend>
        <div class="star-pick mt-2">
          <?php for ($n = 5; $n >= 1; $n--): ?><input type="radio" name="rating" value="<?= $n ?>" id="rv<?= $n ?>"<?= old('rating') == $n ? ' checked' : '' ?>><label for="rv<?= $n ?>" title="<?= $n ?> star<?= $n > 1 ? 's' : '' ?>"><span class="sr-only"><?= $n ?> star<?= $n > 1 ? 's' : '' ?></span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.6l2.9 6 6.5.8-4.8 4.5 1.2 6.5L12 17.3l-5.8 3.1 1.2-6.5L2.6 9.4l6.5-.8z"/></svg></label><?php endfor ?>
        </div>
        <?= $err('rating') ?>
      </fieldset>
      <div class="mt-6 grid gap-x-[22px] gap-y-[26px] sm:grid-cols-2">
        <label class="fl"><input type="text" name="name" required maxlength="80" value="<?= esc(old('name')) ?>" autocomplete="name" placeholder=" "><span>Your name *</span><?= $err('name') ?></label>
        <label class="fl"><select class="select-arrow" name="relation"><option value="">Choose…</option><?php foreach (ReviewModel::RELATIONS as $rel): ?><option<?= old('relation') === $rel ? ' selected' : '' ?>><?= esc($rel) ?></option><?php endforeach ?></select><span>You are</span><?= $err('relation') ?></label>
        <label class="fl sm:col-span-2"><textarea name="body" required maxlength="1200" rows="4" placeholder=" "><?= esc(old('body')) ?></textarea><span>Your review *</span><?= $err('body') ?></label>
        <label class="fl sm:col-span-2"><input type="email" name="email" maxlength="190" value="<?= esc(old('email')) ?>" autocomplete="email" placeholder=" "><span>Email (optional, never shown)</span><?= $err('email') ?></label>
      </div>
      <label class="mt-6 flex items-start gap-3 text-[.86rem] text-cream/75"><input type="checkbox" name="consent" value="1" class="mt-1 size-4 accent-gold"<?= old('consent') ? ' checked' : '' ?>><span>I'm happy for my first name and review to be shown on this website.<?= $err('consent') ?></span></label>
      <button type="submit" class="btn mt-7 w-full justify-center">Send review</button>
      <p class="mt-3 text-center text-[.76rem] text-cream/45">Reviews appear once they've been read by the school.</p>
    </form>
  </div>
</dialog>

<!-- ================= ENQUIRE ================= -->
<section id="register" class="relative overflow-hidden px-5 py-[clamp(120px,16vw,220px)]">
  <span id="enquire" class="anchor"></span>
  <div class="parallax absolute inset-x-0 -inset-y-[12%] bg-cover bg-center brightness-[.38] saturate-[.9] after:absolute after:inset-0 after:bg-radial after:from-oxblood/35 after:to-ink/90 after:content-['']" data-speed="0.15" style="background-image:url('<?= base_url('assets/img/founder/enquire-bg.jpg') ?>')"></div>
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
