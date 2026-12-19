import type { Metadata } from "next";
import Link from "next/link";
import { CtaBand, JsonLd, rfqHref, SectionHeading } from "@/components/blocks";
import { Catalog } from "@/components/catalog";
import { SupplyRoute } from "@/components/graphics";
import { ArrowRightIcon } from "@/components/icons";
import { MarineBackdrop } from "@/components/marine-backdrop";
import { PageHero } from "@/components/page-hero";
import { ProductCard } from "@/components/product-card";
import { getPage, getSite } from "@/lib/api";
import { catalogIndex } from "@/lib/catalog-index";
import { section, text } from "@/lib/content";
import { productListLd } from "@/lib/schema";
import { breadcrumbLd, crumbsFor, pageMetadata } from "@/lib/seo";

export function generateMetadata(): Promise<Metadata> {
  return pageMetadata("spare-parts-stores");
}

export default async function SparePartsPage() {
  const [{ data: page, related }, site] = await Promise.all([getPage("spare-parts-stores"), getSite()]);
  const s = site.settings;
  const sec = page.sections;
  const crumbs = crumbsFor(page.nav_label, page.path);
  const products = related.products ?? [];
  const categories = related.categories ?? [];
  const delivery = section(sec, "delivery");
  const supply = related.division?.services ?? [];

  return (
    <>
      <PageHero
        page={page}
        crumbs={crumbs}
        marineVariant="shipping"
        graphic={<SupplyRoute className="h-full max-h-80 w-full" />}
        actions={
          <>
            <a href="#catalog" className="btn btn-signal">
              Browse catalog
            </a>
            <Link href={rfqHref({ category: "Marine Spare Parts" })} className="btn btn-ghost-dark">
              Upload requisition <ArrowRightIcon size={18} />
            </Link>
          </>
        }
      />
      <JsonLd data={breadcrumbLd(s, crumbs)} />
      {products.length > 0 && <JsonLd data={productListLd(s, page.path, products)} />}

      <section id="catalog" aria-labelledby="catalog-title" className="scroll-mt-20 bg-white">
        <div className="wrap pt-14 pb-16 lg:pb-20">
          <SectionHeading
            id="catalog-title"
            eyebrow="Engine · Electrical · Navigation · Safety · Stores"
            title={text(section(sec, "catalog"), "title", "Supply catalog")}
            text="Add items to an RFQ list, then send the list with vessel and port details — or WhatsApp a single item."
          />
          <div data-reveal className="mt-8">
            <Catalog index={catalogIndex(products)} categories={categories}>
              {products.map((p) => (
                <li key={p.slug} data-slug={p.slug}>
                  <ProductCard product={p} whatsapp={s.whatsapp_enabled ? { phone: s.whatsapp_phone_number } : null} />
                </li>
              ))}
            </Catalog>
          </div>
        </div>
      </section>

      {(text(delivery, "title") || supply.length > 0) && (
        <section aria-labelledby="delivery-title" className="relative overflow-hidden border-t border-line bg-mist">
          <MarineBackdrop variant="shipping" tone="light" />
          <div className="wrap relative grid gap-10 py-16 lg:grid-cols-[minmax(0,0.8fr)_minmax(0,1.2fr)] lg:py-20">
            <SectionHeading id="delivery-title" eyebrow="Logistics" title={text(delivery, "title", "Port delivery")} text={text(delivery, "text")} />
            {supply.length > 0 && (
              <ul data-reveal-stagger className="grid gap-px border border-line bg-line sm:grid-cols-2">
                {supply.map((svc) => (
                  <li key={svc.slug} id={svc.slug} className="scroll-mt-28 bg-white p-5">
                    <h3 className="text-lg">{svc.name}</h3>
                    {svc.summary && <p className="mt-1.5 text-sm text-steel">{svc.summary}</p>}
                  </li>
                ))}
              </ul>
            )}
          </div>
        </section>
      )}

      <CtaBand
        settings={s}
        background={page.backgrounds?.[1]}
        title="Have a requisition already?"
        text="Upload the BOM or requisition (PDF, XLSX, DOCX) with the vessel’s port and ETA — we quote against maker part numbers."
        rfqHref={rfqHref({ category: "Marine Spare Parts" })}
        rfqLabel="Upload requisition"
        whatsappMessage="Spare parts / stores requisition — Vessel: ___ / Port: ___ / ETA: ___"
      />
    </>
  );
}
