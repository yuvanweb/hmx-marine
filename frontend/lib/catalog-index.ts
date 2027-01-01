import type { Product } from "./types";

export type CatalogIndexEntry = { slug: string; category: string | null; text: string };

/** Compact search index for the catalog toolbar — only what filtering needs crosses to the client. */
export function catalogIndex(products: Product[]): CatalogIndexEntry[] {
  return products.map((p) => {
    const specs = Array.isArray(p.specs) ? p.specs : [];
    return {
      slug: p.slug,
      category: p.category?.slug ?? null,
      text: [p.name, p.summary, p.part_number, p.manufacturer, p.category?.name, ...specs.map((s) => `${s.label} ${s.value}`)]
        .filter(Boolean)
        .join(" ")
        .toLowerCase(),
    };
  });
}
