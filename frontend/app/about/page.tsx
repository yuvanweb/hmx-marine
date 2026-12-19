import type { Metadata } from "next";
import Link from "next/link";
import { ComplianceStrip, CtaBand, JsonLd, SectionHeading, WorkflowSteps } from "@/components/blocks";
import { Gallery } from "@/components/gallery";
import { CompassRose } from "@/components/graphics";
import { ArrowRightIcon, CheckIcon } from "@/components/icons";
import { MarineBackdrop } from "@/components/marine-backdrop";
import { PageHero } from "@/components/page-hero";
import { getPage, getSite } from "@/lib/api";
import { list, rows, section, text } from "@/lib/content";
import { breadcrumbLd, crumbsFor, pageMetadata } from "@/lib/seo";

export function generateMetadata(): Promise<Metadata> {
  return pageMetadata("about");
}

export default async function AboutPage() {
  const [{ data: page, related }, site] = await Promise.all([getPage("about"), getSite()]);
  const sec = page.sections;
  const crumbs = crumbsFor(page.nav_label, page.path);

  const pillars = (["objective", "vision", "mission"] as const)
    .map((key, i) => ({ key, n: `0${i + 1}`, title: text(section(sec, key), "title"), body: text(section(sec, key), "text") }))
    .filter((p) => p.title && p.body);

  const leadership = section(sec, "leadership");
  const roles = rows<{ role?: string; focus?: string }>(leadership, "roles");
  const quality = section(sec, "quality");
  const qaItems = list(quality, "items");
  const gallery = section(sec, "gallery");

  return (
    <>
      <PageHero page={page} crumbs={crumbs} marineVariant="compass" graphic={<CompassRose className="h-full max-h-80 w-full" />} />
      <JsonLd data={breadcrumbLd(site.settings, crumbs)} />

      {pillars.length > 0 && (
        <section aria-label="Objective, vision and mission" className="bg-white">
          <div className="wrap py-16 lg:py-20">
            <div data-reveal-stagger className="grid gap-px border border-line bg-line md:grid-cols-3">
              {pillars.map((p) => (
                <article key={p.key} className="bg-white p-7 lg:p-8">
                  <p className="font-display text-sm font-semibold text-ink tabular-nums">{p.n}</p>
                  <h2 className="mt-3 text-2xl">{p.title}</h2>
                  <p className="mt-3 text-steel">{p.body}</p>
                </article>
              ))}
            </div>
            {page.body && <div className="prose-cms mt-12 max-w-3xl" dangerouslySetInnerHTML={{ __html: page.body }} />}
          </div>
        </section>
      )}

      {(text(leadership, "title") || roles.length > 0) && (
        <section aria-labelledby="leadership-title" className="relative overflow-hidden border-t border-line bg-mist">
          <MarineBackdrop variant="compass" tone="light" />
          <div className="wrap relative grid gap-10 py-16 lg:grid-cols-[minmax(0,0.9fr)_minmax(0,1.1fr)] lg:py-20">
            <SectionHeading id="leadership-title" eyebrow="Leadership" title={text(leadership, "title", "Leadership")} text={text(leadership, "text")} />
            {roles.length > 0 && (
              <div data-reveal className="overflow-x-auto border border-line-strong bg-white">
                <table className="w-full min-w-[26rem] border-collapse text-left text-sm">
                <caption className="sr-only">Technical leadership roles and focus areas</caption>
                <thead className="bg-navy text-white">
                  <tr>
                    <th scope="col" className="px-5 py-3 font-display font-semibold tracking-wide">
                      Role
                    </th>
                    <th scope="col" className="px-5 py-3 font-display font-semibold tracking-wide">
                      Technical focus
                    </th>
                  </tr>
                </thead>
                <tbody>
                  {roles.map((r, i) => (
                    <tr key={i} className="border-t border-line">
                      <th scope="row" className="w-2/5 px-5 py-4 align-top font-display text-base font-semibold text-navy">
                        {r.role}
                      </th>
                      <td className="px-5 py-4 align-top text-slate">{r.focus}</td>
                    </tr>
                  ))}
                </tbody>
                </table>
              </div>
            )}
          </div>
        </section>
      )}

      {qaItems.length > 0 && (
        <section aria-labelledby="qa-title" className="border-t border-line bg-white">
          <div className="wrap grid gap-10 py-16 lg:grid-cols-[minmax(0,0.9fr)_minmax(0,1.1fr)] lg:py-20">
            <SectionHeading id="qa-title" eyebrow="Quality" title={text(quality, "title", "Quality Assurance")} />
            <ul data-reveal-stagger className="divide-y divide-line border-y border-line">
              {qaItems.map((item) => (
                <li key={item} className="flex gap-4 py-4">
                  <span className="flex size-7 shrink-0 items-center justify-center border border-hull text-hull">
                    <CheckIcon size={16} />
                  </span>
                  <span className="pt-0.5 text-slate">{item}</span>
                </li>
              ))}
            </ul>
          </div>
        </section>
      )}

      <div className="border-t border-line">
        <WorkflowSteps steps={related.workflow ?? []} title="Assessment to handover" />
      </div>

      <ComplianceStrip items={related.compliance ?? []} title="Frameworks we work to" />

      {(related.divisions ?? []).length > 0 && (
        <section aria-labelledby="about-divisions" className="bg-white">
          <div className="wrap py-16">
            <SectionHeading id="about-divisions" eyebrow="What we do" title="Three divisions" />
            <ul data-reveal-stagger className="mt-8 grid gap-px border border-line bg-line md:grid-cols-3">
              {related.divisions!.map((d) => (
                <li key={d.slug} className="bg-white">
                  <Link href={`/${d.page_slug}`} className="group flex h-full flex-col p-6 hover:bg-mist">
                    <span className="font-display text-sm font-semibold text-ink tabular-nums">{d.code}</span>
                    <span className="mt-2 font-display text-xl font-semibold text-navy">{d.name}</span>
                    {d.tagline && <span className="mt-2 text-sm text-steel">{d.tagline}</span>}
                    <span className="link mt-auto inline-flex items-center gap-1.5 pt-4 text-sm">
                      View division <ArrowRightIcon size={16} />
                    </span>
                  </Link>
                </li>
              ))}
            </ul>
          </div>
        </section>
      )}

      {page.gallery.length > 0 && (
        <section aria-labelledby="gallery-title" className="border-t border-line bg-mist">
          <div className="wrap py-16 lg:py-20">
            <SectionHeading id="gallery-title" eyebrow="Gallery" title={text(gallery, "title", "Onboard & facility")} />
            <div data-reveal className="mt-10">
              <Gallery images={page.gallery} label={text(gallery, "title", "Onboard & facility photos")} />
            </div>
          </div>
        </section>
      )}

      <CtaBand settings={site.settings} background={page.backgrounds?.[1]} title="Talk to a marine engineer" text="Tell us the vessel, port and ETA — the port desk assigns an engineer and confirms attendance." />
    </>
  );
}
