import type { Metadata } from "next";
import { JsonLd } from "@/components/blocks";
import { CmsImage } from "@/components/cms-image";
import { SupplyRoute } from "@/components/graphics";
import { ClockIcon, GlobeIcon, MailIcon, PhoneIcon, PinIcon, WhatsAppIcon } from "@/components/icons";
import { MarineBackdrop } from "@/components/marine-backdrop";
import { PageHero } from "@/components/page-hero";
import { PortClock } from "@/components/port-clock";
import { RfqForm, RfqFormFallback } from "@/components/rfq-form";
import { Suspense } from "react";
import { getPage, getSite } from "@/lib/api";
import { section, telHref, text, whatsappUrl } from "@/lib/content";
import { breadcrumbLd, crumbsFor, pageMetadata } from "@/lib/seo";
import { SECTION_IMAGES } from "@/lib/topic-images";

export function generateMetadata(): Promise<Metadata> {
  return pageMetadata("contact");
}

export default async function ContactPage() {
  const [{ data: page, related }, site] = await Promise.all([getPage("contact"), getSite()]);
  const s = site.settings;
  const sec = page.sections;
  const crumbs = crumbsFor(page.nav_label, page.path);
  const offices = related.offices ?? site.offices ?? [];
  const wa = s.whatsapp_enabled ? whatsappUrl(s.whatsapp_phone_number, s.whatsapp_default_message) : null;
  const options = related.rfq;

  return (
    <>
      <PageHero
        page={page}
        crumbs={crumbs}
        marineVariant="harbor"
        graphic={<SupplyRoute className="h-full max-h-80 w-full" />}
      />
      <JsonLd data={breadcrumbLd(s, crumbs)} />

      <section className="relative overflow-hidden bg-mist">
        <MarineBackdrop variant="harbor" tone="light" />
        <div className="wrap relative grid gap-8 py-12 lg:grid-cols-[minmax(0,1fr)_24rem] lg:py-16">
          <div data-reveal="left" id="rfq" className="scroll-mt-24">
            <h2 className="mb-5 text-3xl">{text(section(sec, "form"), "title", "Send an Inquiry / RFQ")}</h2>
            {options ? (
              <Suspense fallback={<RfqFormFallback phoneHref={telHref(s.company_phone)} phoneDisplay={s.company_phone_display} email={s.company_email} />}>
                <RfqForm options={options} fallbackWhatsapp={wa} />
              </Suspense>
            ) : (
              <RfqFormFallback phoneHref={telHref(s.company_phone)} phoneDisplay={s.company_phone_display} email={s.company_email} />
            )}
          </div>

          <aside data-reveal="right" aria-labelledby="desk-title" className="space-y-6 lg:pt-14">
            <div className="border border-line-strong bg-navy text-white">
              <div className="relative aspect-[16/9] overflow-hidden border-b border-white/10 bg-navy-deep">
                <CmsImage
                  image={page.section_images?.port_desk ?? SECTION_IMAGES.portDesk}
                  fill
                  sizes="(min-width: 1024px) 24rem, 92vw"
                  className="object-cover"
                />
                <div aria-hidden className="absolute inset-0 bg-[linear-gradient(180deg,transparent_25%,rgb(11_31_58/0.82)_100%)]" />
                <span className="absolute bottom-3 left-4 bg-signal px-2 py-0.5 text-[10px] font-bold tracking-[0.14em] text-navy uppercase">
                  UAE &amp; Global Ports
                </span>
              </div>
              <div className="border-b border-white/10 p-6">
                <p className="eyebrow-dark">{s.port_desk_hours}</p>
                <h2 id="desk-title" className="mt-1 text-2xl text-white">
                  Direct Contact
                </h2>
                <PortClock className="mt-3 text-[13px] text-steel-light" />
              </div>
              <ul className="space-y-4 p-6 text-sm text-steel-light">
                <li>
                  <a href={telHref(s.company_phone)} className="flex gap-3 hover:text-white">
                    <PhoneIcon size={18} className="mt-0.5 shrink-0 text-signal" />
                    <span>
                      <span className="block font-semibold text-white">{s.company_phone_display}</span>
                      Phone / WhatsApp
                    </span>
                  </a>
                </li>
                <li>
                  <a href={`mailto:${s.company_email}`} className="flex gap-3 break-all hover:text-white">
                    <MailIcon size={18} className="mt-0.5 shrink-0 text-signal" />
                    <span>
                      <span className="block font-semibold text-white">{s.company_email}</span>
                      Technical &amp; commercial inquiries
                    </span>
                  </a>
                </li>
                {s.website_url && (
                  <li>
                    <a href={s.website_url} target="_blank" rel="noopener noreferrer" className="flex gap-3 hover:text-white">
                      <GlobeIcon size={18} className="mt-0.5 shrink-0 text-signal" />
                      <span>
                        <span className="block font-semibold text-white">{s.website_url.replace(/^https?:\/\//, "")}</span>
                        Official Website
                      </span>
                    </a>
                  </li>
                )}
                <li className="flex gap-3">
                  <ClockIcon size={18} className="mt-0.5 shrink-0 text-signal" />
                  <span>
                    <span className="block font-semibold text-white">{s.port_desk_hours}</span>
                    {s.service_area}
                  </span>
                </li>
              </ul>
              {wa && (
                <div className="p-6 pt-0">
                  <a href={wa} target="_blank" rel="noopener noreferrer" className="btn btn-wa w-full">
                    <WhatsAppIcon size={18} /> WhatsApp Us
                  </a>
                </div>
              )}
            </div>
          </aside>
        </div>

        {offices.length > 0 && (
          <div className="wrap relative pb-14 lg:pb-16">
            <div className="border-t border-line-strong pt-10">
              <h2 className="font-display text-sm font-semibold tracking-[0.14em] text-navy uppercase">
                {text(section(sec, "offices"), "title", "Office Addresses")}
              </h2>
              <ul className="mt-5 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                {offices.map((office) => {
                  const mapQuery = [office.entity_name, office.address.replace(/\s*\n+\s*/g, ", ")].filter(Boolean).join(", ");
                  const embedSrc = `https://maps.google.com/maps?q=${encodeURIComponent(mapQuery)}&t=&z=14&ie=UTF8&iwloc=&output=embed`;
                  const mapsHref = `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(mapQuery)}`;
                  return (
                    <li key={office.slug} className="hmx-card flex flex-col border border-line-strong bg-white md:last:col-span-2 lg:last:col-span-1">
                      <div className="flex flex-1 flex-col p-5">
                        <div className="flex items-start justify-between gap-2">
                          <div className="flex items-start gap-2">
                            <PinIcon size={16} className="mt-1 shrink-0 text-signal" />
                            <h3 className="text-base font-semibold text-navy">{office.name}</h3>
                          </div>
                          {office.is_head_office && (
                            <span className="shrink-0 bg-signal px-2 py-0.5 text-[10px] font-bold tracking-wider text-navy uppercase">
                              Head Office
                            </span>
                          )}
                        </div>
                        {office.entity_name && !office.is_head_office && (
                          <p className="mt-1.5 pl-6 text-xs font-semibold text-navy">{office.entity_name}</p>
                        )}
                        <p className="mt-1.5 pl-6 whitespace-pre-line text-sm leading-relaxed text-steel">{office.address}</p>
                        <a
                          href={mapsHref}
                          target="_blank"
                          rel="noopener noreferrer"
                          className="link mt-auto inline-block pl-6 pt-3 text-xs"
                        >
                          Open in Google Maps →
                        </a>
                      </div>
                      <div className="relative aspect-[16/10] border-t border-line bg-mist">
                        <iframe
                          title={`Map of ${office.name}`}
                          src={embedSrc}
                          loading="lazy"
                          referrerPolicy="no-referrer-when-downgrade"
                          className="size-full border-0"
                        />
                      </div>
                    </li>
                  );
                })}
              </ul>
            </div>
          </div>
        )}
      </section>
    </>
  );
}
