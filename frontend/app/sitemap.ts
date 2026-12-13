import type { MetadataRoute } from "next";
import { getSite, getSitemap } from "@/lib/api";

export const dynamic = "force-static";

const PRIORITY: Record<string, number> = {
  "/": 1,
  "/electrical-automation": 0.9,
  "/vessel-inspection": 0.9,
  "/spare-parts-stores": 0.9,
  "/contact": 0.8,
  "/about": 0.6,
};

export default async function sitemap(): Promise<MetadataRoute.Sitemap> {
  const [map, site] = await Promise.all([getSitemap(), getSite()]);
  const base = site.settings.site_url.replace(/\/$/, "");

  const latest = (...dates: (string | null | undefined)[]) =>
    dates
      .filter((d): d is string => !!d)
      .map((d) => new Date(d.includes("T") ? d : d.replace(" ", "T") + "Z"))
      .filter((d) => !Number.isNaN(d.getTime()))
      .sort((a, b) => b.getTime() - a.getTime())[0];

  return map.pages.map((p) => ({
    url: `${base}${p.path === "/" ? "" : p.path}`,
    lastModified:
      p.path === "/spare-parts-stores"
        ? latest(p.updated_at, map.catalog_updated_at)
        : p.path === "/electrical-automation" || p.path === "/vessel-inspection"
          ? latest(p.updated_at, map.services_updated_at)
          : latest(p.updated_at),
    changeFrequency: p.path === "/spare-parts-stores" ? "weekly" : "monthly",
    priority: PRIORITY[p.path] ?? 0.5,
  }));
}
