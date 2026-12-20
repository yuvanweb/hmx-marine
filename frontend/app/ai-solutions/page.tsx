import type { Metadata } from "next";
import Link from "next/link";
import { CtaBand, JsonLd, SectionHeading } from "@/components/blocks";
import { CmsImage } from "@/components/cms-image";
import { RadarSweep } from "@/components/graphics";
import { ArrowRightIcon } from "@/components/icons";
import { MarineBackdrop } from "@/components/marine-backdrop";
import { PageHero } from "@/components/page-hero";
import { ServiceRow } from "@/components/service-row";
import { getPage, getSite } from "@/lib/api";
import { section, text } from "@/lib/content";
import { serviceListLd } from "@/lib/schema";
import { breadcrumbLd, crumbsFor, pageMetadata } from "@/lib/seo";
import { pageBackground, pageHeroImage, SECTION_IMAGES } from "@/lib/topic-images";

export function generateMetadata(): Promise<Metadata> {
  return pageMetadata("ai-solutions");
}

const CATEGORY = "AI Solutions for Marine & Industrial Operations";

export default async function AiSolutionsPage() {
  const [{ data: page, related }, site] = await Promise.all([getPage("ai-solutions"), getSite()]);
  const s = site.settings;
  const sec = page.sections;
  const crumbs = crumbsFor(page.nav_label, page.path);
  const services = related.division?.services ?? [];
  const cta = section(sec, "cta");

  return (
    <>
      <PageHero
        page={page}
        crumbs={crumbs}
        marineVariant="sonar"
        heroFallback={pageHeroImage("ai-solutions")}
        backgroundFallback={pageBackground("ai-solutions", 0)}
        graphic={<RadarSweep className="h-full max-h-80 w-full" />}
        actions={
          <Link href="/contact?category=AI+Solutions+for+Marine+%26+Industrial+Operations" className="btn btn-signal">
            Scope an AI Solution <ArrowRightIcon size={18} />
          </Link>
        }
      />
      <JsonLd data={breadcrumbLd(s, crumbs)} />
      {services.length > 0 && <JsonLd data={serviceListLd(s, page.path, services)} />}

      <section aria-labelledby="ai-capabilities-title" className="relative overflow-hidden bg-white">
        <div aria-hidden className="hmx-scanline pointer-events-none absolute inset-x-0 top-0 h-24 bg-gradient-to-b from-signal/10 to-transparent" />
        <MarineBackdrop variant="sonar" tone="light" />
        <div className="wrap relative py-16 lg:py-20">
          <div className="flex flex-wrap items-center justify-between gap-4">
            <SectionHeading
              id="ai-capabilities-title"
              eyebrow="In-House AI Development"
              title={text(section(sec, "capabilities"), "title", "AI Applications")}
            />
            <span className="inline-flex items-center gap-2 border border-line-strong bg-mist px-3 py-1.5 text-xs font-semibold tracking-wider text-navy uppercase">
              <span className="relative flex size-2">
                <span className="hmx-ping absolute inline-flex size-full rounded-full bg-signal" />
                <span className="relative inline-flex size-2 rounded-full bg-signal" />
              </span>
              Real-time Telemetry &amp; Vision
            </span>
          </div>
          {page.body && (
            <div data-reveal className="mt-8 grid items-center gap-8 border border-line bg-mist p-6 sm:p-8 lg:grid-cols-[minmax(0,1.2fr)_minmax(0,0.8fr)]">
              <div className="prose-cms max-w-3xl text-steel" dangerouslySetInnerHTML={{ __html: page.body }} />
              <figure className="relative aspect-[16/9] overflow-hidden border border-line-strong bg-navy-deep">
                <CmsImage
                  image={SECTION_IMAGES.aiShowcase}
                  fill
                  sizes="(min-width: 1024px) 34vw, 92vw"
                  className="object-cover"
                />
              </figure>
            </div>
          )}

          {services.length > 0 && (
            <div data-reveal-stagger className="mt-8 border-t-2 border-navy">
              {services.map((svc) => (
                <ServiceRow
                  key={svc.slug}
                  service={svc}
                  settings={s}
                  category={CATEGORY}
                  requestLabel="Discuss AI scope"
                />
              ))}
            </div>
          )}
        </div>
      </section>

      <CtaBand
        settings={s}
        background={page.backgrounds?.[1] ?? pageBackground("ai-solutions", 1)}
        title={text(cta, "title", "Scope an AI Solution")}
        text={text(cta, "text")}
        rfqHref="/contact?category=AI+Solutions+for+Marine+%26+Industrial+Operations"
        rfqLabel="Contact Engineering Team"
      />
    </>
  );
}

