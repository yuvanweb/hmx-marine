import type { Metadata } from "next";
import { CtaBand, JsonLd, WorkflowSteps } from "@/components/blocks";
import { CmsImage } from "@/components/cms-image";
import { Gallery } from "@/components/gallery";
import { CompassRose } from "@/components/graphics";
import { MarineBackdrop } from "@/components/marine-backdrop";
import { PageHero } from "@/components/page-hero";
import { VisionMissionCards } from "@/components/vision-mission-cards";
import { getPage, getSite } from "@/lib/api";
import { section, text } from "@/lib/content";
import { breadcrumbLd, crumbsFor, pageMetadata } from "@/lib/seo";
import { pageBackground, SECTION_IMAGES } from "@/lib/topic-images";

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
      <PageHero
        page={{ ...page, title: "Our Story", lead: null }}
        crumbs={crumbs}
        marineVariant="compass"
        graphic={<CompassRose className="h-full max-h-80 w-full" />}
      />
      <JsonLd data={breadcrumbLd(site.settings, crumbs)} />

      {(page.lead || page.body) && (
        <section aria-label="Company overview" className="bg-white">
          <div className="wrap grid items-center gap-10 py-14 lg:grid-cols-[minmax(0,1.2fr)_minmax(0,0.8fr)] lg:py-16">
            <div className="max-w-4xl space-y-4">
              {page.lead && <p className="text-justify text-lg font-medium leading-relaxed text-navy">{page.lead}</p>}
              {page.body && (
                <div className="prose-cms text-lg font-medium leading-relaxed text-navy" dangerouslySetInnerHTML={{ __html: page.body }} />
              )}
            </div>
            <figure className="relative aspect-[4/3] overflow-hidden rounded-xl border border-line-strong bg-navy-deep shadow-sm">
              <CmsImage
                image={page.section_images?.overview ?? SECTION_IMAGES.aboutOverview}
                fill
                sizes="(min-width: 1024px) 36vw, 92vw"
                className="object-cover"
              />
            </figure>
          </div>
        </section>
      )}

      <section aria-label="Our Vision and Our Mission" className="relative overflow-hidden border-t border-line bg-mist">
        <MarineBackdrop variant="compass" tone="light" />
        <div className="wrap relative py-16 lg:py-20">
          <VisionMissionCards
            visionTitle={text(vision, "title", "Our Vision")}
            visionText={text(vision, "text")}
            missionTitle={text(mission, "title", "Our Mission")}
            missionText={text(mission, "text")}
            missionNote={aiNote || undefined}
          />
        </div>
      </section>

      <div className="border-t border-line">
        <WorkflowSteps steps={related.workflow ?? []} title="Execution Workflow" />
      </div>

      {page.gallery.length > 0 && (
        <section aria-label="Gallery" className="border-t border-line bg-mist">
          <div className="wrap py-16">
            <Gallery images={page.gallery} label="HMX Marine gallery" />
          </div>
        </section>
      )}

      <CtaBand
        settings={site.settings}
        background={page.backgrounds?.[1] ?? page.backgrounds?.[0] ?? pageBackground("about", 1)}
        title="Discuss your project or vessel requirement"
        text="Our engineering team supports new installations, retrofits, troubleshooting, AI monitoring, and spare parts supply worldwide."
        rfqHref="/contact"
        rfqLabel="Contact Us"
      />
    </>
  );
}
