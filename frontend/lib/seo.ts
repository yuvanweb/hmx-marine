import type { Metadata } from "next";
import { getPage, getSite } from "./api";
import type { Crumb } from "@/components/page-hero";
import type { Settings } from "./types";

const FALLBACK_OG = "/brand/hmx-marine-logo.png";

/** generateMetadata() body shared by all six routes — every field comes from the Laravel SEO columns. */
export async function pageMetadata(slug: string): Promise<Metadata> {
  const [{ data: page }, site] = await Promise.all([getPage(slug), getSite()]);
  const s = site.settings;

  const title = page.seo.meta_title || `${page.title} | ${s.site_name}`;
  const description = page.seo.meta_description || page.lead || s.default_meta_description;
  const canonical = page.seo.canonical_url || `${s.site_url.replace(/\/$/, "")}${page.path === "/" ? "" : page.path}`;
  const index = page.seo.robots_index !== false;
  const image = page.seo.og_image || page.hero?.url || FALLBACK_OG;

  return {
    title: { absolute: title },
    description,
    alternates: { canonical },
    robots: { index, follow: index, googleBot: { index, follow: index } },
    openGraph: {
      type: "website",
      siteName: s.site_name,
      locale: "en_AE",
      title,
      description,
      url: canonical,
      images: [{ url: image, alt: page.hero?.alt || s.company_brand }],
    },
    twitter: { card: "summary_large_image", title, description, images: [image] },
  };
}

export function siteUrl(settings: Settings, path = "/"): string {
  return `${settings.site_url.replace(/\/$/, "")}${path === "/" ? "" : path}`;
}

export function organizationLd(settings: Settings) {
  return {
    "@context": "https://schema.org",
    "@type": "Organization",
    "@id": `${siteUrl(settings)}/#organization`,
    name: settings.company_name,
    alternateName: settings.company_brand,
    url: siteUrl(settings),
    logo: `${siteUrl(settings)}/brand/hmx-marine-logo.png`,
    email: settings.company_email,
    telephone: `+${settings.company_phone.replace(/\D/g, "")}`,
    areaServed: settings.service_area,
    address: { "@type": "PostalAddress", addressCountry: "AE" },
    contactPoint: [
      {
        "@type": "ContactPoint",
        contactType: "customer service",
        telephone: `+${settings.company_phone.replace(/\D/g, "")}`,
        email: settings.company_email,
        availableLanguage: ["en"],
        hoursAvailable: {
          "@type": "OpeningHoursSpecification",
          dayOfWeek: ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"],
          opens: "00:00",
          closes: "23:59",
        },
      },
    ],
  };
}

export function breadcrumbLd(settings: Settings, crumbs: Crumb[]) {
  return {
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    itemListElement: crumbs.map((c, i) => ({
      "@type": "ListItem",
      position: i + 1,
      name: c.label,
      item: siteUrl(settings, c.path),
    })),
  };
}

export function crumbsFor(label: string, path: string): Crumb[] {
  return [
    { label: "Home", path: "/" },
    { label, path },
  ];
}
