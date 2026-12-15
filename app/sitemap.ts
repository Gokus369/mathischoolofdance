import type { MetadataRoute } from "next";
import { absolute } from "@/lib/site";

export const dynamic = "force-static";

export default function sitemap(): MetadataRoute.Sitemap {
  return [
    {
      url: absolute("/"),
      lastModified: new Date(),
      changeFrequency: "monthly",
      priority: 1,
      images: [absolute("/og.jpg"), absolute("/frames/desktop/frame_0180.jpg")],
    },
  ];
}
