import "server-only";

import { notFound } from "next/navigation";
import type { BlogPost, PagePayload, Product, ProductCategory, SiteData, SitemapData } from "./types";

const DEFAULT_API =
  process.env.NODE_ENV === "production"
    ? "https://apihmx1.blackraventechnologies.in/api/v1"
    : "http://127.0.0.1:8001/api/v1";

const rawApi = (process.env.HMX_API_URL?.trim() || process.env.NEXT_PUBLIC_HMX_API_URL?.trim() || DEFAULT_API).replace(/\/$/, "");
const API = rawApi.endsWith("/api/v1") ? rawApi : `${rawApi}/api/v1`;

class ApiNotFound extends Error {}

async function getJson<T>(path: string, tags: string[]): Promise<T> {
  const res = await fetch(`${API}${path}`, {
    headers: { Accept: "application/json" },
    next: { tags, revalidate: 60 },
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
  return (await getJson<{ data: SiteData }>("/site", ["settings", "pages", "divisions", "blog"])).data;
}

async function fetchPage(slug: string): Promise<PagePayload | null> {
  const tags = ["pages", `page:${slug}`, "settings", "divisions", "services", "workflow", "media", "blog"];
  try {
    return await getJson<PagePayload>(`/pages/${encodeURIComponent(slug)}`, tags);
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
  return (await getJson<{ data: SitemapData }>("/sitemap", ["pages", "services", "blog"])).data;
}

export async function getBlogPosts(): Promise<{ data: BlogPost[]; categories: string[] } | null> {
  try {
    return await getJson<{ data: BlogPost[]; categories: string[] }>("/blog", ["blog", "page:blog", "settings"]);
  } catch (e) {
    if (e instanceof ApiNotFound) {
      return null;
    }
    throw e;
  }
}

export async function getBlogPost(slug: string): Promise<{ data: BlogPost; related: BlogPost[] } | null> {
  try {
    return await getJson<{ data: BlogPost; related: BlogPost[] }>(
      `/blog/${encodeURIComponent(slug)}`,
      ["blog", `blog:${slug}`, "settings"],
    );
  } catch (e) {
    if (e instanceof ApiNotFound) {
      return null;
    }
    throw e;
  }
}

export async function getCatalogCategories(): Promise<ProductCategory[] | null> {
  try {
    return (await getJson<{ data: ProductCategory[] }>("/catalog/categories", ["catalog", "settings"])).data;
  } catch {
    return null;
  }
}

export async function getCatalogProducts(): Promise<Product[] | null> {
  try {
    return (await getJson<{ data: Product[] }>("/catalog/products", ["catalog", "settings"])).data;
  } catch {
    return null;
  }
}
