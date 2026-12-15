# mathischoolofdance

Website for **Mathi School of Dance** (Nandini's Art Space, UK): Bharatanatyam, Mohiniyattam, Semi-classical and Bollywood.

Built with **Next.js** (App Router, static export) and deployed to GitHub Pages by `.github/workflows/deploy.yml` on every push to `main`.

Live: https://gokus369.github.io/mathischoolofdance/

## Run locally

```bash
npm install
npm run dev        # http://localhost:3000
npm run build      # static site in ./out
```

## Where things are

| What | File |
| --- | --- |
| School name, description, keywords, WhatsApp number, Instagram, site URL | `lib/site.ts` |
| Page content (about, founder, courses, gallery, contact) | `app/page.tsx` |
| Scroll-driven dance animation | `components/ScrollSequence.tsx` |
| SEO: title, description, Open Graph, Twitter, canonical | `app/layout.tsx` |
| Structured data (JSON-LD) for Google | `JsonLd` in `app/page.tsx` |
| `robots.txt`, `sitemap.xml`, web manifest | `app/robots.ts`, `app/sitemap.ts`, `app/manifest.ts` |
| Social share image (1200×630) | `public/og.jpg` |
| Styles | `app/globals.css` |
| Animation frames (desktop 1920×1080, mobile 1080×1920) | `public/frames/` |

Moving to a custom domain? Set `NEXT_PUBLIC_SITE_URL` (and clear `NEXT_PUBLIC_BASE_PATH`) in the workflow, so the canonical URL, sitemap and share tags point to the new address.

The 4K source frames are not part of this repo (see `.gitignore`).
