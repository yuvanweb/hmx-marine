import { siteUrl } from "./seo";
import type { Product, Service, Settings } from "./types";

export function serviceListLd(settings: Settings, pagePath: string, services: Service[]) {
  const org = { "@id": `${siteUrl(settings)}/#organization` };

  return {
    "@context": "https://schema.org",
    "@type": "ItemList",
    itemListElement: services.map((s, i) => ({
      "@type": "ListItem",
      position: i + 1,
      item: {
        "@type": "Service",
        "@id": `${siteUrl(settings, pagePath)}#${s.slug}`,
        name: s.name,
        description: s.summary ?? undefined,
        serviceType: s.system_group ?? undefined,
        provider: org,
        areaServed: settings.service_area,
        url: `${siteUrl(settings, pagePath)}#${s.slug}`,
        image: s.hero?.url,
      },
    })),
  };
}

export function productListLd(settings: Settings, pagePath: string, products: Product[]) {
  return {
    "@context": "https://schema.org",
    "@type": "ItemList",
    itemListElement: products.map((p, i) => ({
      "@type": "ListItem",
      position: i + 1,
      item: {
        "@type": "Product",
        "@id": `${siteUrl(settings, pagePath)}#${p.slug}`,
        name: p.name,
        description: p.summary ?? undefined,
        sku: p.part_number ?? undefined,
        mpn: p.part_number ?? undefined,
        brand: p.manufacturer ? { "@type": "Brand", name: p.manufacturer } : undefined,
        category: p.category?.name,
        image: p.hero?.url,
        url: `${siteUrl(settings, pagePath)}#${p.slug}`,
      },
    })),
  };
}
