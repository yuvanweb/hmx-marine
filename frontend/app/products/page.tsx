import type { Metadata } from "next";
import { CtaBand, JsonLd } from "@/components/blocks";
import { Catalog } from "@/components/catalog";
import { ProductCatalogDiagram } from "@/components/graphics";
import { PageHero } from "@/components/page-hero";
import { getCatalogCategories, getCatalogProducts, getPage, getSite } from "@/lib/api";
import { FALLBACK_CATEGORIES, FALLBACK_PRODUCTS, FALLBACK_PRODUCTS_PAGE } from "@/lib/catalog-fallback";
import { breadcrumbLd, crumbsFor, pageMetadata } from "@/lib/seo";
import { pageBackground } from "@/lib/topic-images";

export async function generateMetadata(): Promise<Metadata> {
  try {
    return await pageMetadata("products");
  } catch {
    return {
      title: FALLBACK_PRODUCTS_PAGE.seo.meta_title ?? "Products",
      description: FALLBACK_PRODUCTS_PAGE.seo.meta_description ?? undefined,
    };
  }
}

export default async function ProductsPage() {
  const [pageRes, site, rawCategories, rawProducts] = await Promise.all([
    getPage("products").catch(() => null),
    getSite(),
    getCatalogCategories(),
    getCatalogProducts(),
  ]);

  const page = pageRes?.data ?? FALLBACK_PRODUCTS_PAGE;
  const categories = rawCategories ?? FALLBACK_CATEGORIES;
  const products = rawProducts ?? FALLBACK_PRODUCTS;

  const s = site.settings;
  const crumbs = crumbsFor(page.nav_label, page.path);

  return (
    <>
      <PageHero
        page={{ ...page, lead: null }}
        crumbs={crumbs}
        marineVariant="shipping"
        graphic={<ProductCatalogDiagram className="h-full max-h-80 w-full" />}
      />
      <JsonLd data={breadcrumbLd(s, crumbs)} />

      <section aria-label="Product catalog" className="relative bg-white">
        <div className="relative mx-auto w-full max-w-[1440px] px-4 pb-16 pt-8 sm:px-6 lg:px-8 lg:pb-20 lg:pt-10">
          {page.lead && (
            <p className="mb-6 max-w-3xl text-base font-medium leading-relaxed text-navy sm:text-lg">{page.lead}</p>
          )}

          <Catalog products={products} categories={categories} />
        </div>
      </section>

      <CtaBand
        settings={s}
        background={page.backgrounds?.[1] ?? page.backgrounds?.[0] ?? pageBackground("contact", 1)}
        title="Need a specific marine spare or OEM part?"
        text="Send your part number, equipment model, or vessel requirement to our technical supply desk."
        rfqHref="/contact?category=Marine+Spare+Parts+Supply"
        rfqLabel="Send Inquiry"
      />
    </>
  );
}
