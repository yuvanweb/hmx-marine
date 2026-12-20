import type { Metadata } from "next";
import Image from "next/image";
import { CtaBand, JsonLd, SectionHeading, WorkflowSteps } from "@/components/blocks";
import { CmsImage } from "@/components/cms-image";
import { Gallery } from "@/components/gallery";
import { CompassRose } from "@/components/graphics";
import { MarineBackdrop } from "@/components/marine-backdrop";
import { PageHero } from "@/components/page-hero";
import { getPage, getSite } from "@/lib/api";
import { section, text } from "@/lib/content";
import { breadcrumbLd, crumbsFor, pageMetadata } from "@/lib/seo";
import { pageBackground, SECTION_IMAGES } from "@/lib/topic-images";

export function generateMetadata(): Promise<Metadata> {
  return pageMetadata("about");
}

const TEAM_MEMBERS = [
  {
    name: "Capt. Rajesh Nair",
    designation: "Managing Director & Principal Consultant",
    degree: "M.Sc. Maritime Operations · Master Mariner (FG)",
    photo: "/images/team/member-1.svg",
  },
  {
    name: "Arvind Krishnan",
    designation: "Head of Marine Automation & PLC",
    degree: "M.Tech. Control & Instrumentation Engineering",
    photo: "/images/team/member-2.svg",
  },
  {
    name: "Vikram Menon",
    designation: "Chief Electrical & Switchboard Engineer",
    degree: "B.E. Electrical & Electronics Engineering",
    photo: "/images/team/member-3.svg",
  },
  {
    name: "Faisal Al-Mansoori",
    designation: "Lead Commissioning & Sea-Trial Engineer",
    degree: "B.Sc. Marine Engineering · Class 1 CoC",
    photo: "/images/team/member-4.svg",
  },
  {
    name: "Suresh Babu",
    designation: "Senior Instrumentation & Calibration Lead",
    degree: "B.Tech. Electronics & Instrumentation",
    photo: "/images/team/member-5.svg",
  },
  {
    name: "Nadeesha Perera",
    designation: "AI & Computer Vision Systems Lead",
    degree: "M.Sc. Computer Science & AI Systems",
    photo: "/images/team/member-6.svg",
  },
  {
    name: "Tariq Al-Hashimi",
    designation: "UAE Port Logistics & Operations Manager",
    degree: "BBA Maritime Logistics & Supply Chain",
    photo: "/images/team/member-7.svg",
  },
] as const;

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
              {page.lead && <p className="text-lg font-medium leading-relaxed text-navy">{page.lead}</p>}
              {page.body && (
                <div className="prose-cms text-lg font-medium leading-relaxed text-navy" dangerouslySetInnerHTML={{ __html: page.body }} />
              )}
            </div>
            <figure className="relative aspect-[4/3] overflow-hidden border border-line-strong bg-navy-deep">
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
          <div className="grid gap-6 md:grid-cols-2">
            <article data-reveal="left" className="hmx-card border border-line-strong bg-white p-8 lg:p-10">
              <h2 className="text-2xl sm:text-3xl">{text(vision, "title", "Our Vision")}</h2>
              <p className="mt-4 text-lg font-medium leading-relaxed text-navy">{text(vision, "text")}</p>
            </article>

            <article data-reveal="right" className="hmx-card border border-line-strong bg-white p-8 lg:p-10">
              <h2 className="text-2xl sm:text-3xl">{text(mission, "title", "Our Mission")}</h2>
              <p className="mt-4 text-lg font-medium leading-relaxed text-navy">{text(mission, "text")}</p>
              {aiNote && <p className="mt-4 border-t border-line pt-4 text-base font-medium leading-relaxed text-navy/85">{aiNote}</p>}
            </article>
          </div>
        </div>
      </section>

      <div className="border-t border-line">
        <WorkflowSteps steps={related.workflow ?? []} title="Execution Workflow" />
      </div>

      <section aria-labelledby="our-team-title" className="border-t border-line bg-mist">
        <div className="wrap py-16 lg:py-20">
          <SectionHeading
            id="our-team-title"
            eyebrow="Leadership & Engineers"
            title="Our Team"
            text="Marine engineers, automation specialists, and AI technologists supporting vessels and industrial operations worldwide."
          />

          <ul data-reveal-stagger className="mt-10 grid gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
            {TEAM_MEMBERS.map((member) => (
              <li key={member.name} className="hmx-card group flex flex-col border border-line-strong bg-white">
                <div className="relative aspect-square overflow-hidden border-b border-line bg-navy-deep">
                  <Image
                    src={member.photo}
                    alt={`${member.name} — ${member.designation}`}
                    fill
                    unoptimized
                    sizes="(min-width: 1024px) 22vw, (min-width: 768px) 30vw, (min-width: 640px) 46vw, 92vw"
                    className="object-cover object-top transition-transform duration-500 group-hover:scale-[1.03]"
                  />
                </div>
                <div className="flex flex-1 flex-col p-5">
                  <h3 className="text-lg font-semibold text-navy">{member.name}</h3>
                  <p className="mt-1 text-sm font-medium text-ink">{member.designation}</p>
                  <p className="mt-auto border-t border-line pt-3 text-xs text-steel">{member.degree}</p>
                </div>
              </li>
            ))}
          </ul>
        </div>
      </section>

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
