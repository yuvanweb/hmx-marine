import type { Metadata } from "next";
import Link from "next/link";
import { ComplianceStrip, rfqHref, SectionHeading, WorkflowSteps } from "@/components/blocks";
import { Backdrop } from "@/components/backdrop";
import { CmsImage } from "@/components/cms-image";
import { DivisionIcon } from "@/components/graphics";
import { ArrowRightIcon, PhoneIcon, WhatsAppIcon } from "@/components/icons";
import { PageHero } from "@/components/page-hero";
import { ProductCard } from "@/components/product-card";
import { getPage, getSite } from "@/lib/api";
import { RFQ_CATEGORIES, section, telHref, text, whatsappUrl } from "@/lib/content";
import { pageMetadata } from "@/lib/seo";

export function generateMetadata(): Promise<Metadata> {
  return pageMetadata("home");
}

export default async function HomePage() {
  const [{ data: page, related }, site] = await Promise.all([getPage("home"), getSite()]);
  const s = site.settings;
  const sec = page.sections;
  const hero = section(sec, "hero");
  const urgent = section(sec, "urgent");
  const quick = section(sec, "quick_rfq");
  const wa = s.whatsapp_enabled ? s.whatsapp_phone_number : null;

  const divisions = related.divisions ?? [];
  const services = related.featured_services ?? [];
  const products = related.featured_products ?? [];
  const categories = related.rfq?.categories ?? RFQ_CATEGORIES;

  return (
    <>
      <PageHero
        page={page}
        actions={
          <>
            <Link href={rfqHref({})} className="btn btn-signal">
              {text(hero, "primary_cta", "Request an Engineer")} <ArrowRightIcon size={18} />
            </Link>
            <Link href={rfqHref({ category: "Marine Spare Parts" })} className="btn btn-ghost-dark">
              {text(hero, "secondary_cta", "Send Requisition")}
            </Link>
          </>
        }
        footer={
          <div className="wrap flex flex-col gap-5 py-6 lg:flex-row lg:items-center lg:justify-between">
            <div className="flex items-start gap-4">
              <span className="relative mt-1.5 flex size-3 shrink-0">
                <span className="absolute inline-flex size-full animate-ping bg-signal opacity-60 motion-reduce:hidden" />
                <span className="relative inline-flex size-3 bg-signal" />
              </span>
              <div>
                <h2 className="font-display text-lg font-semibold text-white">{text(urgent, "title", "24/7 Urgent Port Call")}</h2>
                <p className="mt-1 max-w-2xl text-sm text-steel-light">{text(urgent, "text")}</p>
              </div>
            </div>
            <div className="flex shrink-0 flex-wrap gap-3">
              <a href={telHref(s.company_phone)} className="btn btn-signal">
                <PhoneIcon size={18} /> {s.company_phone_display}
              </a>
              {wa && (
                <a
                  href={whatsappUrl(wa, "URGENT port call — Vessel: ___ / IMO: ___ / Port: ___ / ETA: ___ / Fault: ___")}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="btn btn-wa"
                >
                  <WhatsAppIcon size={18} /> WhatsApp
                </a>
              )}
            </div>
          </div>
        }
      />

      <ComplianceStrip items={related.compliance ?? []} title={text(section(sec, "compliance"), "title", "Regulatory frameworks")} />

      {divisions.length > 0 && (
        <section aria-labelledby="divisions-title" className="bg-white">
          <div className="wrap py-16 lg:py-20">
            <SectionHeading id="divisions-title" eyebrow="Core divisions" title={text(section(sec, "divisions"), "title", "Our divisions")} />
            <ul data-reveal-stagger className="mt-10 grid gap-6 lg:grid-cols-3">
              {divisions.map((d) => (
                <li key={d.slug}>
                  <Link
                    href={`/${d.page_slug}`}
                    className="group flex h-full flex-col border border-line bg-white transition-colors hover:border-navy"
                  >
                    {d.hero && (
                      <div className="relative aspect-[16/9] border-b border-line">
                        <CmsImage image={d.hero} fill sizes="(min-width: 1024px) 30vw, 92vw" className="object-cover" />
                      </div>
                    )}
                    <div className="flex flex-1 flex-col p-6">
                      <div className="flex items-baseline justify-between border-b border-line pb-4">
                        <span className="flex items-center gap-4">
                          <span className="font-display text-4xl font-bold text-ink tabular-nums">{d.code}</span>
                          <DivisionIcon slug={d.slug} className="text-navy transition-colors group-hover:text-ink" />
                        </span>
                        <ArrowRightIcon size={22} className="text-steel transition-transform group-hover:translate-x-1 group-hover:text-navy" />
                      </div>
                      <h3 className="mt-5 text-2xl">{d.name}</h3>
                      {d.tagline && <p className="mt-2 font-medium text-navy">{d.tagline}</p>}
                      {d.summary && <p className="mt-3 text-sm text-steel">{d.summary}</p>}
                    </div>
                  </Link>
                </li>
              ))}
            </ul>
          </div>
        </section>
      )}

      <div className="border-t border-line">
        <WorkflowSteps steps={related.workflow ?? []} title={text(section(sec, "workflow"), "title", "Execution methodology")} />
      </div>

      {services.length > 0 && (
        <section aria-labelledby="featured-title" className="border-t border-line bg-mist">
          <div className="wrap py-16 lg:py-20">
            <SectionHeading id="featured-title" eyebrow="Featured services" title={text(section(sec, "featured"), "title", "Frequently requested systems")} />
            <ul data-reveal-stagger className="mt-10 grid gap-px border border-line bg-line sm:grid-cols-2 lg:grid-cols-3">
              {services.map((svc) => (
                <li key={svc.slug} className="flex flex-col bg-white p-6">
                  <p className="eyebrow">{svc.system_group ?? svc.division?.name}</p>
                  <h3 className="mt-2 text-xl">
                    <Link href={`/${svc.division?.page_slug ?? "electrical-automation"}#${svc.slug}`} className="hover:text-ink">
                      {svc.name}
                    </Link>
                  </h3>
                  {svc.summary && <p className="mt-2 text-sm text-steel">{svc.summary}</p>}
                  {svc.scope.length > 0 && (
                    <ul className="mt-4 space-y-1.5 text-sm text-slate">
                      {svc.scope.slice(0, 3).map((sc, i) => (
                        <li key={i} className="flex gap-2.5">
                          <span aria-hidden className="mt-2 size-1.5 shrink-0 bg-signal" />
                          {sc.title ?? sc.text}
                        </li>
                      ))}
                    </ul>
                  )}
                  <Link
                    href={rfqHref({ service: svc.slug })}
                    className="link mt-auto inline-flex items-center gap-1.5 pt-5 text-sm"
                  >
                    Request engineer <ArrowRightIcon size={16} />
                  </Link>
                </li>
              ))}
            </ul>
          </div>
        </section>
      )}

      {products.length > 0 && (
        <section aria-labelledby="equipment-title" className="border-t border-line bg-white">
          <div className="wrap py-16 lg:py-20">
            <SectionHeading
              id="equipment-title"
              eyebrow="Spare parts & ship stores"
              title="Supply lines in demand"
              action={
                <Link href="/spare-parts-stores" className="btn btn-outline">
                  Full catalog <ArrowRightIcon size={18} />
                </Link>
              }
            />
            <ul data-reveal-stagger className="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
              {products.slice(0, 6).map((p) => (
                <li key={p.slug}>
                  <ProductCard product={p} whatsapp={wa ? { phone: wa } : null} />
                </li>
              ))}
            </ul>
          </div>
        </section>
      )}

      <section aria-labelledby="quick-rfq-title" className="relative isolate overflow-hidden border-t-4 border-signal bg-navy-deep text-white">
        <Backdrop image={page.backgrounds?.[1]} tone="band" />
        <div data-reveal className="wrap relative grid gap-8 py-14 lg:py-16 lg:grid-cols-[minmax(0,0.8fr)_minmax(0,1.6fr)] lg:items-end">
          <div>
            <h2 id="quick-rfq-title" className="text-3xl text-white">
              {text(quick, "title", "Quick RFQ")}
            </h2>
            <p className="mt-2 text-steel-light">{text(quick, "text")}</p>
          </div>
          <form action="/contact" method="get" className="grid gap-3 sm:grid-cols-2 lg:grid-cols-[1fr_1fr_1.2fr_auto]">
            <div>
              <label htmlFor="q-vessel" className="mb-1.5 block text-[13px] font-semibold text-white">
                Vessel name
              </label>
              <input id="q-vessel" name="vessel" required maxLength={120} autoComplete="off" className="field" placeholder="e.g. MV Ocean Star" />
            </div>
            <div>
              <label htmlFor="q-port" className="mb-1.5 block text-[13px] font-semibold text-white">
                Port of call
              </label>
              <input id="q-port" name="port" required maxLength={120} autoComplete="off" className="field" placeholder="e.g. Jebel Ali" />
            </div>
            <div>
              <label htmlFor="q-category" className="mb-1.5 block text-[13px] font-semibold text-white">
                Requirement
              </label>
              <select id="q-category" name="category" className="field">
                {categories.map((c) => (
                  <option key={c}>{c}</option>
                ))}
              </select>
            </div>
            <button type="submit" className="btn btn-signal self-end">
              Continue <ArrowRightIcon size={18} />
            </button>
          </form>
        </div>
      </section>
    </>
  );
}
