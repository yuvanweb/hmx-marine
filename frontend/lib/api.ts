import "server-only";

import { cacheLife, cacheTag } from "next/cache";
import { notFound } from "next/navigation";
import type { PagePayload, SiteData, SitemapData } from "./types";

const API = (process.env.HMX_API_URL ?? "http://127.0.0.1:8001/api/v1").replace(/\/$/, "");

/** Every page embeds these; a change to any of them must refresh it. */
const PAGE_TAGS: Record<string, string[]> = {
  home: ["divisions", "services", "catalog", "workflow", "compliance"],
  about: ["divisions", "workflow", "compliance"],
  "electrical-automation": ["divisions", "services"],
  "vessel-inspection": ["divisions", "services", "workflow", "compliance"],
  "spare-parts-stores": ["divisions", "services", "catalog"],
  contact: ["services"],
};

class ApiNotFound extends Error {}

async function getJson<T>(path: string): Promise<T> {
  const res = await fetch(`${API}${path}`, {
    headers: { Accept: "application/json" },
  });

  if (res.status === 404) {
    throw new ApiNotFound(path);
  }
  if (!res.ok) {
    throw new Error(`HMX API ${res.status} for ${path}`);
  }

  return (await res.json()) as T;
}

export async function getSite(): Promise<SiteData> {
  "use cache";
  cacheTag("settings", "pages", "divisions", "compliance");
  cacheLife("hours");

  return (await getJson<{ data: SiteData }>("/site")).data;
}

async function fetchPage(slug: string): Promise<PagePayload | null> {
  "use cache";
  cacheTag("pages", `page:${slug}`, "media", "settings", ...(PAGE_TAGS[slug] ?? []));
  cacheLife("hours");

  try {
    return await getJson<PagePayload>(`/pages/${encodeURIComponent(slug)}`);
  } catch (e) {
    if (e instanceof ApiNotFound) {
      return null;
    }
    throw e;
  }
}

export async function getPage(slug: string): Promise<PagePayload> {
  const page = await fetchPage(slug);
  if (!page) {
    notFound();
  }
  return page;
}

export async function getSitemap(): Promise<SitemapData> {
  "use cache";
  cacheTag("pages", "services", "catalog");
  cacheLife("hours");

  return (await getJson<{ data: SitemapData }>("/sitemap")).data;
}
