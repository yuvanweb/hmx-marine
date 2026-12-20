import type { Metadata } from "next";
import Link from "next/link";
import { CtaBand, JsonLd, SectionHeading } from "@/components/blocks";
import { CompassRose } from "@/components/graphics";
import { ArrowRightIcon } from "@/components/icons";
import { MarineBackdrop } from "@/components/marine-backdrop";
import { PageHero } from "@/components/page-hero";
import { getSite } from "@/lib/api";
import { breadcrumbLd, crumbsFor } from "@/lib/seo";
import type { Page } from "@/lib/types";

export const metadata: Metadata = {
  title: "Careers",
  description: "Join HMX Marine — marine electrical engineers, PLC/SCADA automation specialists, and field commissioning technicians.",
};

const CAREER_PAGE: Page = {
  slug: "career",
  path: "/career",
  nav_label: "Career",
  eyebrow: "Join Our Engineering Team",
  title: "Careers at HMX Marine",
  lead: "We build and support marine automation, electrical switchboards, instrumentation, and AI monitoring across UAE and global ports.",
  body: null,
  sections: {},
  hero: null,
  backgrounds: [],
  gallery: [],
  documents: [],
  seo: { meta_title: "Careers | HMX Marine", meta_description: null },
  updated_at: null,
};

const ROLES = [
  {
    code: "01",
    title: "Marine Automation & PLC Engineer",
    location: "Dubai, UAE / Global Riding Squads",
    summary: "PLC/HMI/SCADA programming, AMS retrofits, power management systems (PMS), and onboard fault diagnosis.",
  },
  {
    code: "02",
    title: "Marine Electrical Commissioning Engineer",
    location: "Dubai, UAE / Dry-Dock Projects",
    summary: "Main & emergency switchboard testing, protection relay calibration, cable routing supervision, and sea trials.",
  },
  {
    code: "03",
    title: "Instrumentation & Calibration Technician",
    location: "UAE Ports & Offshore",
    summary: "Pressure, temperature, level, and tank gauging transmitter calibration, boiler controls, and ODME/bilge checks.",
  },
  {
    code: "04",
    title: "Computer Vision & Industrial AI Engineer",
    location: "Dubai / Chennai / Colombo",
    summary: "Shipboard CCTV fire/smoke/PPE detection, energy efficiency analytics, and automated telemetry diagnostics.",
  },
];

export default async function CareerPage() {
  const site = await getSite();
  const crumbs = crumbsFor("Career", "/career");

  return (
    <>
      <PageHero
        page={CAREER_PAGE}
        crumbs={crumbs}
        marineVariant="compass"
        graphic={<CompassRose className="h-full max-h-80 w-full" />}
      />
      <JsonLd data={breadcrumbLd(site.settings, crumbs)} />

      <section aria-labelledby="open-roles-title" className="relative overflow-hidden bg-white">
        <MarineBackdrop variant="compass" tone="light" />
        <div className="wrap relative py-16 lg:py-20">
          <SectionHeading
            id="open-roles-title"
            eyebrow="Opportunities"
            title="Engineering & Field Roles"
            text="Send your CV and sea-service or commissioning experience to our technical recruitment desk."
          />

          <div className="mt-10 grid gap-6 md:grid-cols-2">
            {ROLES.map((role) => (
              <article key={role.code} className="hmx-card flex flex-col border border-line-strong bg-white p-6 lg:p-8">
                <div className="flex items-center justify-between border-b border-line pb-3">
                  <span className="font-display text-2xl font-bold text-ink tabular-nums">{role.code}</span>
                  <span className="text-xs font-semibold tracking-wider text-steel uppercase">{role.location}</span>
                </div>
                <h3 className="mt-4 text-xl">{role.title}</h3>
                <p className="mt-2 text-base font-medium leading-relaxed text-navy/85">{role.summary}</p>
                <Link href="/contact?category=General+Inquiry" className="link mt-auto inline-flex items-center gap-1.5 pt-5 text-sm">
                  Apply via Contact Desk <ArrowRightIcon size={16} />
                </Link>
              </article>
            ))}
          </div>
        </div>
      </section>

      <CtaBand
        settings={site.settings}
        title="Don't see your exact role?"
        text="Share your profile with our Dubai, Chennai, or Colombo engineering offices."
        rfqHref="/contact"
        rfqLabel="Send Your CV"
      />
    </>
  );
}

