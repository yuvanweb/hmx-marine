import type { Metadata } from "next";
import { CtaBand, JsonLd, SectionHeading } from "@/components/blocks";
import { SupplyRoute } from "@/components/graphics";
import { MarineBackdrop } from "@/components/marine-backdrop";
import { PageHero } from "@/components/page-hero";
import { getSite } from "@/lib/api";
import { breadcrumbLd, crumbsFor } from "@/lib/seo";
import type { Page } from "@/lib/types";

export const metadata: Metadata = {
  title: "Partners",
  description: "Technology, marine OEM, shipyard, and regional logistics partners working with HMX Marine across UAE, India, and Sri Lanka.",
};

const PARTNERS_PAGE: Page = {
  slug: "partners",
  path: "/partners",
  nav_label: "Partners",
  eyebrow: "Global Ecosystem",
  title: "Technology & Operations Partners",
  lead: "Collaborating with marine equipment manufacturers, shipyards, classification societies, and regional port logistics networks.",
  body: null,
  sections: {},
  hero: null,
  backgrounds: [],
  gallery: [],
  documents: [],
  seo: { meta_title: "Partners | HMX Marine", meta_description: null },
  updated_at: null,
};

const PARTNER_GROUPS = [
  {
    code: "01",
    title: "Automation & Control OEMs",
    text: "PLC, HMI, SCADA, power management, and marine alarm monitoring hardware and software ecosystems.",
  },
  {
    code: "02",
    title: "Switchgear & Marine Electrical Suppliers",
    text: "Type-approved circuit breakers, protection relays, motor starters, transformers, and marine cabling.",
  },
  {
    code: "03",
    title: "Regional Engineering & AI Entities",
    text: "Joint execution across Humaex Shipping Services LLC (Dubai), HMX Marine Services (Chennai), and Zendex Technologies Private Limited (Colombo).",
  },
  {
    code: "04",
    title: "UAE Port & Customs Logistics Network",
    text: "Bonded warehouse, port-gate clearance, and vessel launch delivery across Jebel Ali, Fujairah, Sharjah, and Abu Dhabi.",
  },
];

export default async function PartnersPage() {
  const site = await getSite();
  const crumbs = crumbsFor("Partners", "/partners");

  return (
    <>
      <PageHero
        page={PARTNERS_PAGE}
        crumbs={crumbs}
        marineVariant="shipping"
        graphic={<SupplyRoute className="h-full max-h-80 w-full" />}
      />
      <JsonLd data={breadcrumbLd(site.settings, crumbs)} />

      <section aria-labelledby="partners-title" className="relative overflow-hidden bg-white">
        <MarineBackdrop variant="shipping" tone="light" />
        <div className="wrap relative py-16 lg:py-20">
          <SectionHeading
            id="partners-title"
            eyebrow="Alliances"
            title="How We Partner Worldwide"
          />
          <div className="mt-10 grid gap-6 md:grid-cols-2">
            {PARTNER_GROUPS.map((item) => (
              <article key={item.code} className="hmx-card border border-line-strong bg-white p-6 lg:p-8">
                <p className="font-display text-2xl font-bold text-ink tabular-nums">{item.code}</p>
                <h3 className="mt-3 text-xl">{item.title}</h3>
                <p className="mt-2 text-base font-medium leading-relaxed text-navy/85">{item.text}</p>
              </article>
            ))}
          </div>
        </div>
      </section>

      <CtaBand
        settings={site.settings}
        title="Interested in partnering with HMX Marine?"
        text="Connect with our commercial & technical desk for OEM representation, shipyard projects, or port logistics."
        rfqHref="/contact"
        rfqLabel="Partner With Us"
      />
    </>
  );
}

