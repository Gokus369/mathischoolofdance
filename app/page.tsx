import Nav from "@/components/Nav";
import ScrollSequence from "@/components/ScrollSequence";
import Effects from "@/components/Effects";
import Gallery, { type Shot } from "@/components/Gallery";
import { InstagramIcon, WhatsAppIcon } from "@/components/icons";
import { SITE, absolute, frame, waLink } from "@/lib/site";

const COURSES = [
  { name: "Bharatanatyam", text: SITE.styles[0].text, items: ["Adavus & foundations", "Margam repertoire", "Stage preparation"] },
  { name: "Mohiniyattam", text: SITE.styles[1].text, items: ["Basic steps & chuzhippu", "Hastas & expression", "Traditional items"] },
  { name: "Semi-classical", text: SITE.styles[2].text, items: ["Stage choreography", "Group performances", "Festival programmes"] },
  { name: "Bollywood", text: SITE.styles[3].text, items: ["Fun choreography", "Events & weddings", "Kids & adult groups"] },
];

const MARGAM = [
  ["Alarippu", "The blossoming. An invocation in pure rhythm."],
  ["Jathiswaram", "Intricate footwork woven with melody."],
  ["Shabdam", "The first touch of story and expression."],
  ["Varnam", "The centrepiece of nritta and abhinaya."],
  ["Padam", "Slow, lyrical, deeply emotive."],
  ["Thillana", "A joyous, rhythmic finale."],
];
const MARQUEE = ["Alarippu", "Jathiswaram", "Shabdam", "Varnam", "Padam", "Thillana", "Mangalam"];
const D = ["", "d1", "d2", "d3", "d2", "d3"];

const SHOTS: Shot[] = [
  { src: frame("desktop", 270), alt: "Bharatanatyam dancer in namaskaram in a temple mandapam", cap: "Stages", cls: "g1" },
  { src: frame("desktop", 120), alt: "Close-up of a Bharatanatyam dancer's expression (abhinaya)", cap: "Devi", cls: "g2", delay: "d1" },
  { src: frame("desktop", 1), alt: "Salangai ankle bells and alta-painted feet", cap: "Salangai", cls: "g3", delay: "d2" },
  { src: frame("desktop", 60), alt: "Pleated silk Bharatanatyam costume with gold zari", cap: "Aaharya", cls: "g4", delay: "d1" },
  { src: frame("desktop", 150), alt: "Dancer showing a hand gesture (mudra)", cap: "Workshops", cls: "g5", delay: "d2" },
  { src: frame("desktop", 180), alt: "Bharatanatyam dancer performing in a stone temple hall", cap: "Productions", cls: "g6" },
  { src: frame("desktop", 360), alt: "Temple mandapam lit with brass lamps", cap: "Margazhi", cls: "g7", delay: "d1" },
];

/** Structured data: tells Google this is a dance school, what it teaches and how to reach it. */
function JsonLd() {
  const org = absolute("/#organization");
  const data = {
    "@context": "https://schema.org",
    "@graph": [
      {
        "@type": ["DanceGroup", "EducationalOrganization", "LocalBusiness"],
        "@id": org,
        name: SITE.name,
        alternateName: SITE.alternateName,
        url: absolute("/"),
        description: SITE.description,
        image: absolute("/og.jpg"),
        logo: absolute("/icon.svg"),
        telephone: `+${SITE.whatsapp}`,
        address: { "@type": "PostalAddress", addressCountry: SITE.country },
        areaServed: { "@type": "Country", name: "United Kingdom" },
        sameAs: [SITE.instagram],
        knowsAbout: ["Bharatanatyam", "Mohiniyattam", "Semi-classical dance", "Bollywood dance", "Indian classical dance", "Choreography"],
        contactPoint: {
          "@type": "ContactPoint",
          contactType: "enquiries",
          telephone: `+${SITE.whatsapp}`,
          url: waLink(),
          availableLanguage: ["English"],
        },
        hasOfferCatalog: {
          "@type": "OfferCatalog",
          name: "Dance classes",
          itemListElement: SITE.styles.map(s => ({
            "@type": "Offer",
            itemOffered: {
              "@type": "Course",
              name: `${s.name} dance classes`,
              description: s.text,
              provider: { "@id": org },
            },
          })),
        },
      },
      {
        "@type": "WebSite",
        "@id": absolute("/#website"),
        url: absolute("/"),
        name: SITE.name,
        inLanguage: "en-GB",
        publisher: { "@id": org },
      },
      {
        "@type": "WebPage",
        "@id": absolute("/#webpage"),
        url: absolute("/"),
        name: SITE.title,
        description: SITE.description,
        isPartOf: { "@id": absolute("/#website") },
        about: { "@id": org },
        primaryImageOfPage: { "@type": "ImageObject", url: absolute("/og.jpg") },
        inLanguage: "en-GB",
      },
    ],
  };
  return <script type="application/ld+json" dangerouslySetInnerHTML={{ __html: JSON.stringify(data).replace(/</g, "\\u003c") }} />;
}

export default function Home() {
  const year = new Date().getFullYear();
  return (
    <>
      <JsonLd />
      <Nav />
      <main>
        <ScrollSequence />

        {/* ================= ABOUT ================= */}
        <section className="block" id="about" aria-labelledby="about-title">
          <div className="wrap about-grid">
            <div className="about-img reveal">
              <div className="frame-img">
                <img src={frame("desktop", 130)} alt="Bharatanatyam dancer performing abhinaya" loading="lazy" decoding="async" width={1920} height={1080} style={{ objectPosition: "55% center" }} />
              </div>
              <div className="frame-img small reveal d2">
                <img src={frame("desktop", 10)} alt="Salangai: a Bharatanatyam dancer's ankle bells" loading="lazy" decoding="async" width={1920} height={1080} />
              </div>
            </div>
            <div>
              <div className="label reveal">Welcome to Mathi</div>
              <h2 className="title reveal d1" id="about-title">Nandini&apos;s <em>Art Space</em></h2>
              <p className="lead reveal d2">
                Mathi School of Dance is a home for Indian classical and semi-classical dance in the UK. Students of every age learn the
                discipline, grace and storytelling of the tradition, from their first adavu to the stage.
              </p>
              <p className="lead reveal d3">
                Alongside regular classes, Mathi creates <strong>productions, workshops and choreography</strong> for festivals, events and
                seasonal celebrations such as Margazhi.
              </p>
              <div className="pillars reveal d3">
                <div><b>Nritta</b><span>Pure dance &amp; rhythm</span></div>
                <div><b>Nritya</b><span>Expressive storytelling</span></div>
                <div><b>Natya</b><span>Dramatic performance</span></div>
              </div>
              <div style={{ marginTop: 40 }} className="reveal d3"><a href="#courses" className="btn">Explore classes</a></div>
            </div>
          </div>
        </section>

        <div className="marquee" aria-hidden="true">
          <div className="marquee-track">
            {[...MARQUEE, ...MARQUEE].map((m, i) => <span key={i}>{m}</span>)}
          </div>
        </div>

        {/* ================= FOUNDER ================= */}
        <section className="block" id="guru" aria-labelledby="founder-title">
          <span id="founder" style={{ position: "absolute", top: 0 }}></span>
          <div className="wrap guru-grid">
            <div>
              <div className="label reveal">The Founder</div>
              <h2 className="title reveal d1" id="founder-title">Rooted in <em>tradition</em>, made for the stage</h2>
              <blockquote className="guru-quote reveal d2">
                Anyone can dance. Every class is about finding the rhythm that already lives inside each student.
              </blockquote>
              <div className="guru-name reveal d3">
                Founder · Mathi School of Dance &amp;{" "}
                <a href={SITE.founderInstagram} target="_blank" rel="noopener" style={{ borderBottom: "1px solid" }}>Sirène Dansante</a>
              </div>
              <p className="lead reveal d3">
                Mathi brings classical technique, musicality and abhinaya together with a love of performance. Students take part in stage
                shows, productions and community events throughout the year.
              </p>
            </div>
            <div className="frame-img reveal parallax" data-speed="0.08">
              <img src={frame("desktop", 200)} alt="Bharatanatyam dancer performing in a temple mandapam" loading="lazy" decoding="async" width={1920} height={1080} />
            </div>
          </div>
        </section>

        {/* ================= COURSES ================= */}
        <section className="block" id="courses" aria-labelledby="courses-title">
          <div className="wrap">
            <div className="course-head">
              <div>
                <div className="label reveal">Dance classes</div>
                <h2 className="title reveal d1" id="courses-title">Offers more than <em>just training</em></h2>
              </div>
              <p className="lead reveal d2" style={{ maxWidth: "44ch" }}>
                Bharatanatyam, Mohiniyattam, Semi-classical and Bollywood classes for every age and level, plus workshops and bespoke
                choreography for events throughout the year.
              </p>
            </div>
            <div className="courses">
              {COURSES.map((c, i) => (
                <article key={c.name} className={`course reveal ${["", "d1", "d2", "d3"][i]}`}>
                  <div className="num" aria-hidden="true">{String(i + 1).padStart(2, "0")}</div>
                  <h3>{c.name}</h3>
                  <p>{c.text}</p>
                  <ul>{c.items.map(it => <li key={it}>{it}</li>)}</ul>
                </article>
              ))}
            </div>
          </div>
        </section>

        {/* ================= MARGAM ================= */}
        <section className="block" id="journey" aria-labelledby="margam-title">
          <div className="wrap">
            <div className="label reveal">The Margam</div>
            <h2 className="title reveal d1" id="margam-title">A recital in <em>six movements</em></h2>
            <p className="lead reveal d2">
              The traditional Bharatanatyam repertoire moves from invocation to celebration. It takes the dancer from pure rhythm to deep
              emotion and back again.
            </p>
            <ol className="steps" style={{ listStyle: "none" }}>
              {MARGAM.map(([n, t], i) => (
                <li key={n} className={`step reveal ${D[i]}`}><i></i><b>{n}</b><span>{t}</span></li>
              ))}
            </ol>
          </div>
        </section>

        {/* ================= GALLERY ================= */}
        <section className="block" id="gallery" aria-labelledby="gallery-title">
          <div className="wrap">
            <div className="label reveal">See the Performances</div>
            <h2 className="title reveal d1" id="gallery-title">Workshops &amp; <em>Events</em></h2>
            <Gallery shots={SHOTS} />
          </div>
        </section>

        {/* ================= BEYOND THE CLASSROOM ================= */}
        <section className="block" id="board" aria-labelledby="beyond-title">
          <div className="wrap">
            <div className="label reveal">Beyond the Classroom</div>
            <h2 className="title reveal d1" id="beyond-title">Stages, productions <em>&amp; celebrations</em></h2>
            <p className="lead reveal d2">Dance at Mathi doesn&apos;t stay in the studio. Students perform, collaborate and celebrate the art form together.</p>
            <div className="board">
              <div className="member reveal">
                <div className="avatar" aria-hidden="true">✦</div>
                <div>
                  <h3>Workshops &amp; Choreography</h3>
                  <small>For schools, festivals &amp; events</small>
                  <p>Bespoke choreography and dance workshops for cultural events, celebrations, festivals and community groups.</p>
                </div>
              </div>
              <div className="member reveal d1">
                <div className="avatar" aria-hidden="true">❋</div>
                <div>
                  <h3>Productions &amp; Events</h3>
                  <small>Margazhi · Geethanjali &apos;26</small>
                  <p>Seasonal showcases and productions where students of all levels share the stage, from little ones to seniors.</p>
                </div>
              </div>
            </div>
          </div>
        </section>

        {/* ================= JOIN ================= */}
        <section id="register" aria-labelledby="join-title">
          <div className="bg parallax" data-speed="0.15" style={{ backgroundImage: `url(${frame("desktop", 340)})` }}></div>
          <div className="wrap">
            <svg className="motif reveal" viewBox="0 0 120 24" fill="none" stroke="#d4a54a" strokeWidth="1" aria-hidden="true">
              <path d="M0 12h44M76 12h44" /><path d="M60 2l10 10-10 10-10-10z" /><circle cx="60" cy="12" r="3" fill="#d4a54a" />
            </svg>
            <div className="label reveal" style={{ marginTop: 28 }}>Come learn with us</div>
            <h2 className="title reveal d1" id="join-title">It&apos;s time to <em>dance</em></h2>
            <p className="lead reveal d2">
              Classes are open for Bharatanatyam, Mohiniyattam, Semi-classical and Bollywood. Message us on WhatsApp or Instagram to book a
              trial class or ask about workshops.
            </p>
            <div className="cta-row reveal d3">
              <a href={SITE.instagram} target="_blank" rel="noopener" className="btn fill">Message us on Instagram</a>
              <a href={waLink("I'd like to book a trial class at Mathi School of Dance.")} className="btn wa" target="_blank" rel="noopener">
                <WhatsAppIcon /> WhatsApp us
              </a>
            </div>
          </div>
        </section>
      </main>

      {/* ================= FOOTER ================= */}
      <footer id="contact">
        <div className="wrap">
          <div className="foot">
            <div>
              <a href="#top" className="brand"><b>Mathi</b><small>School of Dance</small></a>
              <p style={{ marginTop: 22, maxWidth: "34ch" }}>Nandini&apos;s Art Space: Bharatanatyam, Mohiniyattam, Semi-classical &amp; Bollywood in the UK.</p>
              <div className="social">
                <a href={waLink()} className="wa-ico" target="_blank" rel="noopener" aria-label="WhatsApp"><WhatsAppIcon /></a>
                <a href={SITE.instagram} target="_blank" rel="noopener" aria-label="Instagram"><InstagramIcon /></a>
              </div>
            </div>
            <div>
              <h2 className="foot-h">Find us</h2>
              <address style={{ fontStyle: "normal" }}>
                <p>
                  United Kingdom<br /><br />
                  <a href={SITE.instagram} target="_blank" rel="noopener">{SITE.instagramHandle}</a><br />
                  <a href={waLink()} target="_blank" rel="noopener">WhatsApp {SITE.phoneDisplay}</a>
                </p>
              </address>
            </div>
            <div>
              <h2 className="foot-h">Classes</h2>
              <p>Bharatanatyam<br />Mohiniyattam<br />Semi-classical<br />Bollywood<br />Workshops &amp; Choreos</p>
            </div>
            <div>
              <h2 className="foot-h">Explore</h2>
              <ul>
                <li><a href="#about">About Mathi</a></li>
                <li><a href="#founder">Founder</a></li>
                <li><a href="#courses">Courses</a></li>
                <li><a href="#gallery">Gallery</a></li>
                <li><a href="#register">Join a class</a></li>
              </ul>
            </div>
          </div>
          <div className="copy"><span>© {year} {SITE.name}. All rights reserved.</span><span>Bhava · Raga · Tala</span></div>
        </div>
      </footer>

      <a href={waLink()} className="wa-float" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">
        <WhatsAppIcon /><span>Chat with us</span>
      </a>

      <Effects />
    </>
  );
}
