import type { Metadata } from "next";
import Link from "next/link";
import { SectionHeading } from "@/components/blocks";
import { CmsImage } from "@/components/cms-image";
import { ArrowRightIcon, PhoneIcon, WhatsAppIcon } from "@/components/icons";
import { HomeScrollHero } from "@/components/home-scroll-hero";
import { MarineBackdrop } from "@/components/marine-backdrop";
import { getPage, getSite } from "@/lib/api";
import { EXCLUDED_SERVICE_SLUGS, section, telHref, text, whatsappUrl } from "@/lib/content";
import { pageMetadata } from "@/lib/seo";
import { divisionImage, serviceImage } from "@/lib/topic-images";

export function generateMetadata(): Promise<Metadata> {
  return pageMetadata("home");
}

export default async function HomePage() {
  const [{ data: page, related }, site] = await Promise.all([getPage("home"), getSite()]);
  const s = site.settings;
  const sec = page.sections;
  const humaex = section(sec, "humaex");
  const wa = s.whatsapp_enabled ? s.whatsapp_phone_number : null;

  const divisions = related.divisions ?? [];
  const services = (related.featured_services ?? []).filter((svc) => !EXCLUDED_SERVICE_SLUGS.has(svc.slug));

  return (
    <>
      <HomeScrollHero
        page={page}
        footer={
          <div className="wrap flex flex-col gap-5 py-6 lg:flex-row lg:items-center lg:justify-between">
            <div className="flex items-start gap-4">
              <span aria-hidden className="mt-2 size-2.5 shrink-0 bg-signal" />
              <div>
                <h2 className="font-display text-lg font-semibold text-white">
                  {text(humaex, "title", "Humaex Shipping Services")}
                </h2>
                <p className="mt-1 max-w-2xl text-sm text-steel-light">{text(humaex, "text")}</p>
              </div>
            </div>
            <div className="flex shrink-0 flex-wrap gap-3">
              <a href={telHref(s.company_phone)} className="btn btn-signal">
                <PhoneIcon size={18} /> {s.company_phone_display}
              </a>
              {wa && (
                <a
                  href={whatsappUrl(wa, s.whatsapp_default_message)}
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

      {divisions.length > 0 && (
        <section aria-labelledby="divisions-title" className="relative overflow-hidden bg-white">
          <MarineBackdrop variant="chart" tone="light" />
          <div className="wrap relative py-16 lg:py-20">
            <SectionHeading
              id="divisions-title"
              eyebrow="Core Capabilities"
              title={text(section(sec, "services"), "title", "Our Services")}
            />
            <ul data-reveal-stagger className="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
              {divisions.map((d) => {
                const divImg = d.hero ?? divisionImage(d.slug);
                const divHref = d.page_slug === "ai-solutions" ? `/services#${d.slug}` : `/${d.page_slug}`;
                return (
                <li key={d.slug}>
                  <Link
                    href={divHref}
                    className="hmx-card group flex h-full flex-col border border-line bg-white"
                  >
                    <div className="relative aspect-[16/9] overflow-hidden border-b border-line bg-navy-deep">
                      <CmsImage
                        image={divImg}
                        fill
                        sizes="(min-width: 1024px) 30vw, (min-width: 768px) 46vw, 92vw"
                        className="object-cover transition-transform duration-500 group-hover:scale-[1.03]"
                      />
                    </div>
                    <div className="flex flex-1 items-center justify-between gap-3 p-5">
                      <h3 className="text-xl leading-snug text-navy transition-colors group-hover:text-ink">{d.name}</h3>
                      <ArrowRightIcon size={20} className="shrink-0 text-steel transition-transform group-hover:translate-x-1 group-hover:text-navy" />
                    </div>
                  </Link>
                </li>
                );
              })}
            </ul>
          </div>
        </section>
      )}

      {services.length > 0 && (
        <section aria-labelledby="featured-title" className="border-t border-line bg-mist">
          <div className="wrap py-16 lg:py-20">
            <SectionHeading
              id="featured-title"
              eyebrow="Scope & Execution"
              title={text(section(sec, "featured"), "title", "Detailed Service Capabilities")}
              action={
                <Link href="/services" className="btn btn-outline">
                  View all services <ArrowRightIcon size={18} />
                </Link>
              }
            />
            <ul data-reveal-stagger className="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
              {services.map((svc) => {
                const baseHref = "/services";
                const svcImg = svc.hero ?? serviceImage(svc);
                return (
                  <li key={svc.slug} className="hmx-card group flex flex-col border border-line bg-white">
                    <Link href={`${baseHref}#${svc.slug}`} className="relative aspect-[16/9] overflow-hidden border-b border-line bg-navy-deep">
                      <CmsImage
                        image={svcImg}
                        fill
                        sizes="(min-width: 1024px) 30vw, (min-width: 640px) 46vw, 92vw"
                        className="object-cover transition-transform duration-500 group-hover:scale-[1.03]"
                      />
                    </Link>
                    <div className="flex flex-1 flex-col p-5">
                      <p className="eyebrow">{svc.system_group ?? svc.division?.name}</p>
                      <h3 className="mt-2 text-xl">
                        <Link href={`${baseHref}#${svc.slug}`} className="hover:text-ink">
                          {svc.name}
                        </Link>
                      </h3>
                    </div>
                  </li>
                );
              })}
            </ul>
          </div>
        </section>
      )}
    </>
  );
}
