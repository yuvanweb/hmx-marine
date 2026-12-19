import type { Metadata } from "next";
import Link from "next/link";
import { ComplianceStrip, CtaBand, DocumentLink, JsonLd, rfqHref, SectionHeading, WorkflowSteps } from "@/components/blocks";
import { RadarSweep } from "@/components/graphics";
import { ArrowRightIcon, DownloadIcon } from "@/components/icons";
import { MarineBackdrop } from "@/components/marine-backdrop";
import { PageHero } from "@/components/page-hero";
import { ServiceRow } from "@/components/service-row";
import { getPage, getSite } from "@/lib/api";
import { section, text } from "@/lib/content";
import { serviceListLd } from "@/lib/schema";
import { breadcrumbLd, crumbsFor, pageMetadata } from "@/lib/seo";

export function generateMetadata(): Promise<Metadata> {
  return pageMetadata("vessel-inspection");
}

const CATEGORY = "Vessel Inspection & Survey";

export default async function VesselInspectionPage() {
  const [{ data: page, related }, site] = await Promise.all([getPage("vessel-inspection"), getSite()]);
  const s = site.settings;
  const sec = page.sections;
  const crumbs = crumbsFor(page.nav_label, page.path);
  const services = related.division?.services ?? [];

  const checklistSec = section(sec, "checklist");
  const booking = section(sec, "booking");
  const checklist = page.documents.find((d) => d.mime_type === "application/pdf") ?? page.documents[0];
  const urgentHref = rfqHref({ category: CATEGORY, urgency: "urgent_port_call" });

  return (
    <>
      <PageHero
        page={page}
        crumbs={crumbs}
        marineVariant="sonar"
        graphic={<RadarSweep className="h-full max-h-80 w-full" />}
        actions={
          <>
            <Link href={urgentHref} className="btn btn-signal">
              {text(booking, "title", "Book an urgent survey")} <ArrowRightIcon size={18} />
            </Link>
            {checklist && (
              <a href={checklist.url} target="_blank" rel="noopener noreferrer" className="btn btn-ghost-dark">
                <DownloadIcon size={18} /> Checklist (PDF)
              </a>
            )}
          </>
        }
      />
      <JsonLd data={breadcrumbLd(s, crumbs)} />
      {services.length > 0 && <JsonLd data={serviceListLd(s, page.path, services)} />}

      {services.length > 0 && (
        <section aria-labelledby="inspection-services" className="relative overflow-hidden bg-white">
          <MarineBackdrop variant="sonar" tone="light" />
          <div className="wrap relative py-16 lg:py-20">
            <SectionHeading
              id="inspection-services"
              eyebrow={related.division?.name ?? "Inspection & survey"}
              title={text(section(sec, "services"), "title", "Inspection & survey services")}
              text={related.division?.summary ?? undefined}
            />
            <div className="mt-8 border-t-2 border-navy">
              {services.map((svc) => (
                <ServiceRow key={svc.slug} service={svc} settings={s} category={CATEGORY} requestLabel="Book inspection" />
              ))}
            </div>
            {page.body && <div className="prose-cms mt-10 max-w-3xl" dangerouslySetInnerHTML={{ __html: page.body }} />}
          </div>
        </section>
      )}

      {checklist && (
        <section aria-labelledby="checklist-title" className="border-t border-line bg-mist">
          <div data-reveal className="wrap grid gap-8 py-14 lg:grid-cols-[minmax(0,1fr)_minmax(0,1fr)] lg:items-center">
            <div>
              <p className="eyebrow">Before arrival</p>
              <h2 id="checklist-title" className="mt-2 text-3xl">
                {text(checklistSec, "title", "Pre-inspection checklist")}
              </h2>
              {text(checklistSec, "text") && <p className="mt-3 text-steel">{text(checklistSec, "text")}</p>}
            </div>
            <div data-reveal-stagger className="space-y-3">
              {page.documents.map((d) => (
                <DocumentLink key={d.id} doc={d} />
              ))}
            </div>
          </div>
        </section>
      )}

      <ComplianceStrip items={related.compliance ?? []} title="Port state & safety management regimes" />

      <WorkflowSteps steps={related.workflow ?? []} title="How an inspection runs" />

      <CtaBand
        settings={s}
        background={page.backgrounds?.[1]}
        title={text(booking, "title", "Book an urgent survey")}
        text={text(booking, "text")}
        rfqHref={urgentHref}
        rfqLabel="Booking form"
        whatsappMessage="Survey booking — Vessel: ___ / IMO: ___ / Port: ___ / ETA: ___ / Inspection: Pre-AMSA / Pre-USCG / ISM"
      />
    </>
  );
}
