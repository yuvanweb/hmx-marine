import "server-only";

import { notFound } from "next/navigation";
import type { BlogPost, PagePayload, SiteData, SitemapData } from "./types";

const API = (process.env.HMX_API_URL ?? "http://127.0.0.1:8001/api/v1").replace(/\/$/, "");

class ApiNotFound extends Error {}

async function getJson<T>(path: string): Promise<T> {
  const res = await fetch(`${API}${path}`, {
    headers: { Accept: "application/json" },
    cache: "force-cache",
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
  return (await getJson<{ data: SiteData }>("/site")).data;
}

async function fetchPage(slug: string): Promise<PagePayload | null> {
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
  return (await getJson<{ data: SitemapData }>("/sitemap")).data;
}

export async function getBlogPosts(): Promise<{ data: BlogPost[]; categories: string[] } | null> {
  try {
    return await getJson<{ data: BlogPost[]; categories: string[] }>("/blog");
  } catch (e) {
    if (e instanceof ApiNotFound) {
      return null;
    }
    throw e;
  }
}

export async function getBlogPost(slug: string): Promise<{ data: BlogPost; related: BlogPost[] } | null> {
  try {
    return await getJson<{ data: BlogPost; related: BlogPost[] }>(`/blog/${encodeURIComponent(slug)}`);
  } catch (e) {
    if (e instanceof ApiNotFound) {
      return null;
    }
    throw e;
  }
}
