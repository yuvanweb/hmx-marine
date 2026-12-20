import type { Metadata } from "next";
import { CtaBand, JsonLd, SectionHeading } from "@/components/blocks";
import { RadarSweep } from "@/components/graphics";
import { ShieldIcon } from "@/components/icons";
import { MarineBackdrop } from "@/components/marine-backdrop";
import { PageHero } from "@/components/page-hero";
import { getSite } from "@/lib/api";
import { breadcrumbLd, crumbsFor } from "@/lib/seo";
import type { Page } from "@/lib/types";

export const metadata: Metadata = {
  title: "Certificates & Compliance",
  description: "Quality assurance, maritime safety standards, and regulatory compliance frameworks followed by HMX Marine.",
};

const CERTIFICATES_PAGE: Page = {
  slug: "certificates",
  path: "/certificates",
  nav_label: "Certificates",
  eyebrow: "Quality & Compliance",
  title: "Certificates & Marine Standards",
  lead: "All engineering, electrical retrofits, calibration, and vessel inspections align with international maritime and classification standards.",
  body: null,
  sections: {},
  hero: null,
  backgrounds: [],
  gallery: [],
  documents: [],
  seo: { meta_title: "Certificates | HMX Marine", meta_description: null },
  updated_at: null,
};

const STANDARDS = [
  {
    code: "SOLAS / IMO",
    title: "International Maritime Safety Standards",
    text: "Compliance with SOLAS Chapter II-1 (Electrical Installations), Chapter V (Navigation), and MARPOL MEPC requirements.",
  },
  {
    code: "PSC / AMSA / USCG",
    title: "Port State Control Readiness",
    text: "Pre-vetting, alarm testing, emergency power checks, and safety system verification for AMSA, USCG, and Paris MoU ports.",
  },
  {
    code: "ISM / IACS",
    title: "Safety Management & Class Alignment",
    text: "Traceable calibration certificates, schematic documentation, and test reports aligned with classification society rules.",
  },
  {
    code: "ISO / HSE",
    title: "Quality & Onboard Safety Procedures",
    text: "Structured assessment, lockout/tagout electrical safety, and PPE compliance across every vessel and industrial site.",
  },
];

export default async function CertificatesPage() {
  const site = await getSite();
  const crumbs = crumbsFor("Certificates", "/certificates");

  return (
    <>
      <PageHero
        page={CERTIFICATES_PAGE}
        crumbs={crumbs}
        marineVariant="sonar"
        graphic={<RadarSweep className="h-full max-h-80 w-full" />}
      />
      <JsonLd data={breadcrumbLd(site.settings, crumbs)} />

      <section aria-labelledby="certificates-title" className="relative overflow-hidden bg-white">
        <MarineBackdrop variant="sonar" tone="light" />
        <div className="wrap relative py-16 lg:py-20">
          <SectionHeading
            id="certificates-title"
            eyebrow="Standards"
            title="Compliance & Documentation"
          />
          <div className="mt-10 grid gap-6 md:grid-cols-2">
            {STANDARDS.map((item) => (
              <article key={item.code} className="hmx-card border border-line-strong bg-white p-6 lg:p-8">
                <div className="flex items-center gap-2.5 text-hull">
                  <ShieldIcon size={20} />
                  <span className="font-display text-sm font-bold tracking-wider uppercase">{item.code}</span>
                </div>
                <h3 className="mt-3 text-xl">{item.title}</h3>
                <p className="mt-2 text-base font-medium leading-relaxed text-navy/85">{item.text}</p>
              </article>
            ))}
          </div>
        </div>
      </section>

      <CtaBand
        settings={site.settings}
        title="Need calibration certificates or compliance documentation?"
        text="Request copies of our company profile, calibration traceability, or inspection checklists."
        rfqHref="/contact"
        rfqLabel="Request Documentation"
      />
    </>
  );
}

