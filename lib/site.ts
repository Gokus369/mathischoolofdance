/** Everything about the school in one place: edit here, the whole site and its SEO update. */

const BASE_PATH = process.env.NEXT_PUBLIC_BASE_PATH ?? "";

export const SITE = {
  name: "Mathi School of Dance",
  shortName: "Mathi",
  alternateName: "Nandini's Art Space",
  // Public address of the site. Change this if you move to a custom domain.
  url: (process.env.NEXT_PUBLIC_SITE_URL ?? "https://gokus369.github.io/mathischoolofdance").replace(/\/$/, ""),
  title: "Mathi School of Dance | Bharatanatyam & Mohiniyattam Classes in the UK",
  description:
    "Mathi School of Dance (Nandini's Art Space) teaches Bharatanatyam, Mohiniyattam, Semi-classical and Bollywood dance in the UK, for children and adults. Classes, workshops, choreography and stage productions. Book a trial class on WhatsApp.",
  keywords: [
    "Bharatanatyam classes UK",
    "Bharatanatyam dance school",
    "Mohiniyattam classes UK",
    "Indian classical dance classes",
    "semi-classical dance classes",
    "Bollywood dance classes UK",
    "Indian dance classes for kids",
    "dance workshops and choreography",
    "Mathi School of Dance",
    "Nandini's Art Space",
  ],
  locale: "en_GB",
  country: "GB",
  whatsapp: "447471215003", // country code + number, digits only
  phoneDisplay: "+44 7471 215003",
  instagram: "https://www.instagram.com/nandinis_artspace.uk/",
  instagramHandle: "@nandinis_artspace.uk",
  founderInstagram: "https://www.instagram.com/sirene_dansante/",
  styles: [
    { name: "Bharatanatyam", text: "Classical training from the first adavu to the complete margam." },
    { name: "Mohiniyattam", text: "The dance of the enchantress from Kerala, with swaying movement and lyrical grace." },
    { name: "Semi-classical", text: "Classical grammar in a freer style, choreographed for the stage and for joy." },
    { name: "Bollywood", text: "High-energy, expressive and fun. Film dance for celebrations, events and fitness." },
  ],
};

/** Prefix a file in /public with the base path (needed on GitHub Pages). */
export const asset = (path: string) => `${BASE_PATH}${path}`;

/** Absolute URL, for SEO tags and structured data. */
export const absolute = (path = "/") => `${SITE.url}${path}`;

const DEFAULT_MSG =
  "Hi Mathi School of Dance! I found you through your website and would like to know more about your dance classes (Bharatanatyam / Mohiniyattam / Semi-classical / Bollywood).";

/** WhatsApp chat link with a ready-typed message. */
export const waLink = (msg?: string) =>
  `https://wa.me/${SITE.whatsapp}?text=${encodeURIComponent(msg ? `Hi Mathi School of Dance! ${msg}` : DEFAULT_MSG)}`;

export const frame = (set: "desktop" | "mobile", n: number) =>
  asset(`/frames/${set}/frame_${String(n).padStart(4, "0")}.jpg`);
