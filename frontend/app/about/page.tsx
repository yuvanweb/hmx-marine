import type { Metadata } from "next";
import Link from "next/link";
import { CtaBand, JsonLd, SectionHeading, WorkflowSteps } from "@/components/blocks";
import { Gallery } from "@/components/gallery";
import { CompassRose } from "@/components/graphics";
import { ArrowRightIcon } from "@/components/icons";
import { MarineBackdrop } from "@/components/marine-backdrop";
import { PageHero } from "@/components/page-hero";
import { getPage, getSite } from "@/lib/api";
import { section, text } from "@/lib/content";
import { breadcrumbLd, crumbsFor, pageMetadata } from "@/lib/seo";

export function generateMetadata(): Promise<Metadata> {
  return pageMetadata("about");
}

export default async function AboutPage() {
  const [{ data: page, related }, site] = await Promise.all([getPage("about"), getSite()]);
  const sec = page.sections;
  const crumbs = crumbsFor(page.nav_label, page.path);

  const vision = section(sec, "vision");
  const mission = section(sec, "mission");
  const aiNote = text(mission, "ai_note");

  return (
    <>
      <PageHero page={page} crumbs={crumbs} marineVariant="compass" graphic={<CompassRose className="h-full max-h-80 w-full" />} />
      <JsonLd data={breadcrumbLd(site.settings, crumbs)} />

      {page.body && (
        <section aria-label="Company overview" className="bg-white">
          <div className="wrap py-14 lg:py-16">
            <div className="prose-cms max-w-4xl text-base leading-relaxed text-slate" dangerouslySetInnerHTML={{ __html: page.body }} />
          </div>
        </section>
      )}

      <section aria-label="Our Vision and Our Mission" className="relative overflow-hidden border-t border-line bg-mist">
        <MarineBackdrop variant="compass" tone="light" />
        <div className="wrap relative py-16 lg:py-20">
          <div className="grid gap-6 md:grid-cols-2">
            <article data-reveal="left" className="hmx-card border border-line-strong bg-white p-8 lg:p-10">
              <p className="font-display text-sm font-semibold text-ink tabular-nums">01</p>
              <h2 className="mt-3 text-3xl">{text(vision, "title", "Our Vision")}</h2>
              <p className="mt-4 leading-relaxed text-steel">{text(vision, "text")}</p>
            </article>

            <article data-reveal="right" className="hmx-card border border-line-strong bg-white p-8 lg:p-10">
              <p className="font-display text-sm font-semibold text-ink tabular-nums">02</p>
              <h2 className="mt-3 text-3xl">{text(mission, "title", "Our Mission")}</h2>
              <p className="mt-4 leading-relaxed text-steel">{text(mission, "text")}</p>
              {aiNote && <p className="mt-4 border-t border-line pt-4 text-sm leading-relaxed text-slate">{aiNote}</p>}
            </article>
          </div>
        </div>
      </section>

      <div className="border-t border-line">
        <WorkflowSteps steps={related.workflow ?? []} title="Execution Workflow" />
      </div>

      {(related.divisions ?? []).length > 0 && (
        <section aria-labelledby="about-divisions" className="border-t border-line bg-white">
          <div className="wrap py-16">
            <SectionHeading id="about-divisions" eyebrow="Capabilities" title="Our Services" />
            <ul data-reveal-stagger className="mt-8 grid gap-px border border-line bg-line md:grid-cols-2 lg:grid-cols-3">
              {related.divisions!.map((d) => (
                <li key={d.slug} className="hmx-card bg-white">
                  <Link href={`/${d.page_slug}`} className="group flex h-full flex-col p-6 hover:bg-mist">
                    <span className="font-display text-2xl font-bold text-ink tabular-nums">{d.code}</span>
                    <h3 className="mt-3 text-xl group-hover:text-ink">{d.name}</h3>
                    {d.summary && <p className="mt-2 text-sm text-steel">{d.summary}</p>}
                    <span className="link mt-auto inline-flex items-center gap-1.5 pt-4 text-sm">
                      Explore <ArrowRightIcon size={16} />
                    </span>
                  </Link>
                </li>
              ))}
            </ul>
          </div>
        </section>
      )}

      {page.gallery.length > 0 && (
        <section aria-label="Gallery" className="border-t border-line bg-mist">
          <div className="wrap py-16">
            <Gallery images={page.gallery} label="HMX Marine gallery" />
          </div>
        </section>
      )}

      <CtaBand
        settings={site.settings}
        background={page.backgrounds?.[1]}
        title="Discuss your project or vessel requirement"
        text="Our engineering team supports new installations, retrofits, troubleshooting, AI monitoring, and spare parts supply worldwide."
        rfqHref="/contact"
        rfqLabel="Contact Us"
      />
    </>
  );
}
