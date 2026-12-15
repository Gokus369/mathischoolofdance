import type { MetadataRoute } from "next";
import { SITE, asset } from "@/lib/site";

export const dynamic = "force-static";

export default function manifest(): MetadataRoute.Manifest {
  return {
    name: SITE.name,
    short_name: SITE.shortName,
    description: SITE.description,
    start_url: asset("/"),
    scope: asset("/"),
    display: "standalone",
    background_color: "#120806",
    theme_color: "#120806",
    icons: [
      { src: asset("/icon-192.png"), sizes: "192x192", type: "image/png" },
      { src: asset("/icon-512.png"), sizes: "512x512", type: "image/png", purpose: "any" },
    ],
  };
}
