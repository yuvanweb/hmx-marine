import type { Metadata } from "next";
import { Suspense } from "react";
import { JsonLd } from "@/components/blocks";
import { ClockIcon, MailIcon, PhoneIcon, PinIcon, WhatsAppIcon } from "@/components/icons";
import { MarineBackdrop } from "@/components/marine-backdrop";
import { PageHero } from "@/components/page-hero";
import { PortClock } from "@/components/port-clock";
import { RfqForm, RfqFormFallback } from "@/components/rfq-form";
import { getPage, getSite } from "@/lib/api";
import { rows, section, telHref, text, whatsappUrl } from "@/lib/content";
import { breadcrumbLd, crumbsFor, pageMetadata } from "@/lib/seo";

export function generateMetadata(): Promise<Metadata> {
  return pageMetadata("contact");
}

export default async function ContactPage() {
  const [{ data: page, related }, site] = await Promise.all([getPage("contact"), getSite()]);
  const s = site.settings;
  const sec = page.sections;
  const crumbs = crumbsFor(page.nav_label, page.path);
  const coverage = section(sec, "coverage");
  const coverageItems = rows<{ label?: string; text?: string }>(coverage, "items");
  const wa = s.whatsapp_enabled ? whatsappUrl(s.whatsapp_phone_number, s.whatsapp_default_message) : null;
  const options = related.rfq;

  return (
    <>
      <PageHero page={page} crumbs={crumbs} marineVariant="harbor" compact />
      <JsonLd data={breadcrumbLd(s, crumbs)} />

      <section className="relative overflow-hidden bg-mist">
        <MarineBackdrop variant="harbor" tone="light" />
        <div className="wrap relative grid gap-8 py-12 lg:grid-cols-[minmax(0,1fr)_22rem] lg:py-16">
          <div data-reveal id="rfq" className="scroll-mt-24">
            <h2 className="mb-5 text-3xl">{text(section(sec, "form"), "title", "Maritime RFQ")}</h2>
            {options ? (
              <Suspense fallback={<RfqFormFallback phoneHref={telHref(s.company_phone)} phoneDisplay={s.company_phone_display} email={s.company_email} />}>
                <RfqForm options={options} fallbackWhatsapp={wa} />
              </Suspense>
            ) : (
              <RfqFormFallback phoneHref={telHref(s.company_phone)} phoneDisplay={s.company_phone_display} email={s.company_email} />
            )}
          </div>

          <aside data-reveal-stagger aria-labelledby="desk-title" className="space-y-6 lg:pt-14">
            <div className="border border-line-strong bg-navy text-white">
              <div className="border-b border-white/10 p-6">
                <p className="eyebrow-dark">{s.port_desk_hours}</p>
                <h2 id="desk-title" className="mt-1 text-2xl text-white">
                  Port desk
                </h2>
                <PortClock className="mt-3 text-[13px] text-steel-light" />
              </div>
              <ul className="space-y-4 p-6 text-sm text-steel-light">
                <li>
                  <a href={telHref(s.company_phone)} className="flex gap-3 hover:text-white">
                    <PhoneIcon size={18} className="mt-0.5 shrink-0 text-signal" />
                    <span>
                      <span className="block font-semibold text-white">{s.company_phone_display}</span>
                      Call — 24/7
                    </span>
                  </a>
                </li>
                <li>
                  <a href={`mailto:${s.company_email}`} className="flex gap-3 break-all hover:text-white">
                    <MailIcon size={18} className="mt-0.5 shrink-0 text-signal" />
                    <span>
                      <span className="block font-semibold text-white">{s.company_email}</span>
                      Requisitions & quotations
                    </span>
                  </a>
                </li>
                <li className="flex gap-3">
                  <PinIcon size={18} className="mt-0.5 shrink-0 text-signal" />
                  <span>
                    <span className="block font-semibold text-white">{s.office_location}</span>
                    {s.service_area}
                  </span>
                </li>
                <li className="flex gap-3">
                  <ClockIcon size={18} className="mt-0.5 shrink-0 text-signal" />
                  <span>
                    <span className="block font-semibold text-white">{s.port_desk_hours}</span>
                    Urgent port calls answered round the clock
                  </span>
                </li>
              </ul>
              {wa && (
                <div className="p-6 pt-0">
                  <a href={wa} target="_blank" rel="noopener noreferrer" className="btn btn-wa w-full">
                    <WhatsAppIcon size={18} /> WhatsApp the port desk
                  </a>
                </div>
              )}
            </div>

            {coverageItems.length > 0 && (
              <div className="border border-line-strong bg-white p-6">
                <h2 className="font-display text-sm font-semibold tracking-[0.14em] text-navy uppercase">{text(coverage, "title", "Port coverage")}</h2>
                <dl className="mt-4 divide-y divide-line">
                  {coverageItems.map((c, i) => (
                    <div key={i} className="py-3 first:pt-0 last:pb-0">
                      <dt className="font-semibold text-navy">{c.label}</dt>
                      <dd className="mt-0.5 text-sm text-steel">{c.text}</dd>
                    </div>
                  ))}
                </dl>
              </div>
            )}

            {page.body && <div className="prose-cms border border-line-strong bg-white p-6 text-sm" dangerouslySetInnerHTML={{ __html: page.body }} />}
          </aside>
        </div>
      </section>
    </>
  );
}
