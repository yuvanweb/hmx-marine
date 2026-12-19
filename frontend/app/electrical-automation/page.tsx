import type { Metadata } from "next";
import Link from "next/link";
import { CtaBand, DocumentLink, JsonLd, rfqHref, SectionHeading } from "@/components/blocks";
import { Backdrop } from "@/components/backdrop";
import { CmsImage } from "@/components/cms-image";
import { ArrowRightIcon, CheckIcon } from "@/components/icons";
import { MarineBackdrop } from "@/components/marine-backdrop";
import { PageHero } from "@/components/page-hero";
import { ServiceRow } from "@/components/service-row";
import { getPage, getSite } from "@/lib/api";
import { list, section, text } from "@/lib/content";
import { serviceListLd } from "@/lib/schema";
import { breadcrumbLd, crumbsFor, pageMetadata } from "@/lib/seo";
import type { Service } from "@/lib/types";

export function generateMetadata(): Promise<Metadata> {
  return pageMetadata("electrical-automation");
}

const IN_SERVICE_CATEGORY = "Marine Electrical & Automation";
const NEWBUILD_CATEGORY = "Newbuild Electrical & Automation";

function groupBySystem(services: Service[]): [string, Service[]][] {
  const groups = new Map<string, Service[]>();
  for (const s of services) {
    const key = s.system_group ?? "Other systems";
    groups.set(key, [...(groups.get(key) ?? []), s]);
  }
  return [...groups.entries()];
}

export default async function ElectricalAutomationPage() {
  const [{ data: page, related }, site] = await Promise.all([getPage("electrical-automation"), getSite()]);
  const s = site.settings;
  const sec = page.sections;
  const crumbs = crumbsFor(page.nav_label, page.path);
  const tracks = related.tracks ?? { in_service: "Vessels in Service", newbuild: "Newbuild Projects" };

  const all = related.division?.services ?? [];
  const inService = all.filter((x) => x.track === "in_service");
  const newbuild = all.filter((x) => x.track === "newbuild");

  const ins = section(sec, "in_service");
  const nb = section(sec, "newbuild");
  const requestLabel = text(section(sec, "request"), "label", "Request Engineer");
  const briefItems = list(nb, "brief_items");
  const brochure = page.documents.find((d) => d.mime_type === "application/pdf") ?? page.documents[0];

  return (
    <>
      <PageHero
        page={page}
        crumbs={crumbs}
        marineVariant="telemetry"
        actions={
          <>
            <a href="#in-service" className="btn btn-signal">
              {tracks.in_service}
            </a>
            <a href="#newbuild" className="btn btn-ghost-dark">
              {tracks.newbuild}
            </a>
          </>
        }
      />
      <JsonLd data={breadcrumbLd(s, crumbs)} />
      {all.length > 0 && <JsonLd data={serviceListLd(s, page.path, all)} />}

      {inService.length > 0 && (
        <section id="in-service" aria-labelledby="in-service-title" className="relative scroll-mt-24 overflow-hidden bg-white">
          <MarineBackdrop variant="telemetry" tone="light" />
          <div className="wrap relative py-16 lg:py-20">
            <SectionHeading
              id="in-service-title"
              eyebrow={`Track 01 · ${inService.length} systems`}
              title={text(ins, "title", tracks.in_service)}
              text={text(ins, "text")}
            />

            <nav aria-label="Shipboard systems" className="-mx-5 mt-8 flex flex-nowrap gap-2 overflow-x-auto px-5 pb-2 sm:mx-0 sm:flex-wrap sm:overflow-visible sm:px-0 sm:pb-0">
              {groupBySystem(inService).map(([group, items]) => (
                <a
                  key={group}
                  href={`#${items[0].slug}`}
                  className="shrink-0 whitespace-nowrap border border-line-strong px-3 py-1.5 text-[13px] font-medium text-navy transition-colors hover:border-navy hover:bg-mist"
                >
                  {group}
                </a>
              ))}
            </nav>

            {groupBySystem(inService).map(([group, items]) => (
              <div key={group} className="mt-12">
                <h3 className="flex items-center gap-3 border-b-2 border-navy pb-3 font-display text-sm font-semibold tracking-[0.16em] text-navy uppercase">
                  <span aria-hidden className="size-2 bg-signal" />
                  {group}
                </h3>
                {items.map((svc) => (
                  <ServiceRow key={svc.slug} service={svc} settings={s} category={IN_SERVICE_CATEGORY} requestLabel={requestLabel} />
                ))}
              </div>
            ))}
          </div>
        </section>
      )}

      {newbuild.length > 0 && (
        <section id="newbuild" aria-labelledby="newbuild-title" className="scroll-mt-24 border-t border-line bg-mist">
          <div className="wrap py-16 lg:py-20">
            <SectionHeading
              id="newbuild-title"
              eyebrow={`Track 02 · ${text(nb, "audience", "Newbuild")}`}
              title={text(nb, "title", tracks.newbuild)}
              text={text(nb, "text")}
              action={
                brochure ? (
                  <a href={brochure.url} target="_blank" rel="noopener noreferrer" className="btn btn-outline">
                    Brochure (PDF)
                  </a>
                ) : undefined
              }
            />

            <ol data-reveal-stagger className="mt-10 grid gap-6 md:grid-cols-2">
              {newbuild.map((svc, i) => (
                <li key={svc.slug} id={svc.slug} className="flex scroll-mt-28 flex-col border border-line bg-white">
                  {svc.hero && (
                    <div className="relative aspect-[16/7] border-b border-line">
                      <CmsImage image={svc.hero} fill sizes="(min-width: 768px) 45vw, 92vw" className="object-cover" />
                    </div>
                  )}
                  <div className="flex flex-1 flex-col p-6 lg:p-7">
                    <div className="flex items-baseline gap-3">
                      <span className="font-display text-sm font-semibold text-ink tabular-nums">{String(i + 1).padStart(2, "0")}</span>
                      <p className="eyebrow">{svc.system_group}</p>
                    </div>
                    <h3 className="mt-2 text-2xl">{svc.name}</h3>
                    {svc.headline && <p className="mt-1 font-medium text-navy">{svc.headline}</p>}
                    {svc.summary && <p className="mt-2 text-sm text-steel">{svc.summary}</p>}
                    {svc.scope.length > 0 && (
                      <dl className="mt-5 divide-y divide-line border-t border-line text-sm">
                        {svc.scope.map((sc, j) => (
                          <div key={j} className="py-3">
                            {sc.title && <dt className="font-semibold text-navy">{sc.title}</dt>}
                            {sc.text && <dd className="mt-0.5 text-steel">{sc.text}</dd>}
                          </div>
                        ))}
                      </dl>
                    )}
                    <Link href={rfqHref({ service: svc.slug, category: NEWBUILD_CATEGORY })} className="link mt-auto inline-flex items-center gap-1.5 pt-5 text-sm">
                      Discuss this scope <ArrowRightIcon size={16} />
                    </Link>
                  </div>
                </li>
              ))}
            </ol>
          </div>
        </section>
      )}

      <section aria-labelledby="brief-title" className="relative isolate overflow-hidden bg-navy text-white">
        <Backdrop image={page.backgrounds?.[2]} tone="band" />
        <MarineBackdrop variant="telemetry" tone="navy" />
        <div aria-hidden className="grid-lines absolute inset-0" />
        <div data-reveal className="wrap relative grid gap-10 py-16 lg:grid-cols-2 lg:py-20">
          <div>
            <p className="eyebrow-dark">{text(nb, "audience", "Newbuild projects")}</p>
            <h2 id="brief-title" className="mt-2 text-3xl text-white sm:text-4xl">
              {text(nb, "brief_title", "Scope your newbuild")}
            </h2>
            <p className="mt-4 text-steel-light">{text(nb, "brief_text")}</p>
            <div className="mt-8 flex flex-wrap gap-3">
              <Link href={rfqHref({ category: NEWBUILD_CATEGORY })} className="btn btn-signal">
                {text(nb, "cta", "Scope a Newbuild")} <ArrowRightIcon size={18} />
              </Link>
            </div>
          </div>
          <div className="space-y-6">
            {briefItems.length > 0 && (
              <div className="border border-white/15 bg-navy-deep/60 p-6">
                <h3 className="font-display text-sm font-semibold tracking-[0.14em] text-white uppercase">Send us with the brief</h3>
                <ul data-reveal-stagger className="mt-4 grid gap-3 sm:grid-cols-2">
                  {briefItems.map((item) => (
                    <li key={item} className="flex gap-3 text-sm text-steel-light">
                      <CheckIcon size={18} className="shrink-0 text-signal" />
                      {item}
                    </li>
                  ))}
                </ul>
              </div>
            )}
            {brochure && <DocumentLink doc={brochure} label={text(nb, "brochure_label", brochure.title)} />}
          </div>
        </div>
      </section>

      <CtaBand
        settings={s}
        background={page.backgrounds?.[1]}
        title="Fault onboard before sailing?"
        text="Switchboard, VAMS, fire detection, ODME or tank gauging — tell us the vessel, port and symptoms."
        rfqHref={rfqHref({ category: IN_SERVICE_CATEGORY })}
        rfqLabel={requestLabel}
        whatsappMessage="Electrical / automation fault — Vessel: ___ / Port: ___ / ETA: ___ / System: ___"
      />
    </>
  );
}
