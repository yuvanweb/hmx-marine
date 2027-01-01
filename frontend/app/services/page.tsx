import type { Metadata } from "next";
import { CtaBand, JsonLd, SectionHeading } from "@/components/blocks";
import { MarineBackdrop } from "@/components/marine-backdrop";
import { PageHero } from "@/components/page-hero";
import { ServiceRow } from "@/components/service-row";
import { getPage, getSite } from "@/lib/api";
import { EXCLUDED_SERVICE_SLUGS, section, text } from "@/lib/content";
import { serviceListLd } from "@/lib/schema";
import { breadcrumbLd, crumbsFor, pageMetadata } from "@/lib/seo";
import { pageBackground } from "@/lib/topic-images";

export function generateMetadata(): Promise<Metadata> {
  return pageMetadata("services");
}

const DIVISION_HEADING_OVERRIDE: Record<string, string> = {
  "logistics-transportation-uae": "Road Transportation",
};

function divisionHeading(slug: string, name: string): string {
  return DIVISION_HEADING_OVERRIDE[slug] ?? name;
}

export default async function ServicesPage() {
  const [{ data: page, related }, site] = await Promise.all([getPage("services"), getSite()]);
  const s = site.settings;
  const sec = page.sections;
  const crumbs = crumbsFor(page.nav_label, page.path);

  const divisions = related.divisions ?? [];
  const allServices = divisions.flatMap((d) => (d.services ?? []).filter((svc) => !EXCLUDED_SERVICE_SLUGS.has(svc.slug)));
  const requestLabel = text(section(sec, "request"), "label", "Request Support");

  return (
    <>
      <PageHero
        page={{ ...page, lead: null }}
        crumbs={crumbs}
        marineVariant="telemetry"
      />
      <JsonLd data={breadcrumbLd(s, crumbs)} />
      {allServices.length > 0 && <JsonLd data={serviceListLd(s, page.path, allServices)} />}

      <section id="service-divisions" aria-labelledby="services-overview-title" className="relative overflow-hidden bg-white">
        <MarineBackdrop variant="telemetry" tone="light" />
        <div className="wrap relative py-16 lg:py-20">
          <SectionHeading
            id="services-overview-title"
            eyebrow="5 Core Divisions"
            title={text(section(sec, "overview"), "title", "Service Divisions")}
            text={page.lead ?? undefined}
          />

          <nav aria-label="Service divisions" className="-mx-5 mt-8 flex flex-nowrap gap-2 overflow-x-auto px-5 pb-2 sm:mx-0 sm:flex-wrap sm:overflow-visible sm:px-0 sm:pb-0">
            {divisions.map((div) => (
              <a
                key={div.slug}
                href={`#${div.slug}`}
                className="shrink-0 whitespace-nowrap border border-line-strong px-3 py-1.5 text-[13px] font-medium text-navy transition-colors hover:border-navy hover:bg-mist"
              >
                {div.code} · {divisionHeading(div.slug, div.name)}
              </a>
            ))}
          </nav>

          {divisions.map((div) => {
            const services = (div.services ?? []).filter((svc) => !EXCLUDED_SERVICE_SLUGS.has(svc.slug));
            if (services.length === 0) return null;

            const heading = divisionHeading(div.slug, div.name);
            return (
              <div key={div.slug} id={div.slug} data-reveal className="mt-14 scroll-mt-24">
                <div className="border-b-2 border-navy pb-4">
                  <p className="eyebrow">Division {div.code}</p>
                  <h2 className="mt-1 text-2xl sm:text-3xl">{heading}</h2>
                  {div.summary && <p className="mt-2 max-w-3xl text-base font-medium leading-relaxed text-navy/85">{div.summary}</p>}
                </div>
                <div>
                  {services.map((svc) => (
                    <ServiceRow
                      key={svc.slug}
                      service={svc}
                      settings={s}
                      category={heading}
                      requestLabel={requestLabel}
                      showSummary={false}
                      showActions={false}
                    />
                  ))}
                </div>
              </div>
            );
          })}
        </div>
      </section>

      <CtaBand
        settings={s}
        background={page.backgrounds?.[1] ?? page.backgrounds?.[0] ?? pageBackground("services", 1)}
        title="Need engineering, automation, spares, or UAE logistics?"
        text="Send your project scope, vessel details, or spare parts inquiry to our technical desk."
        rfqHref="/contact"
        rfqLabel="Send Inquiry"
      />
    </>
  );
}

