import Image from "next/image";
import Link from "next/link";
import { telHref, whatsappUrl } from "@/lib/content";
import type { SiteData } from "@/lib/types";
import { ClockIcon, MailIcon, PhoneIcon, PinIcon, WhatsAppIcon } from "./icons";

export function SiteFooter({ site }: { site: SiteData }) {
  const s = site.settings;

  return (
    <footer className="bg-navy text-steel-light">
      <div className="wrap grid gap-10 py-14 md:grid-cols-2 lg:grid-cols-[1.3fr_1fr_1fr_1.2fr]">
        <div>
          <Image src="/brand/hmx-marine-logo-reversed.png" alt={s.company_brand} width={772} height={353} className="h-14 w-auto" unoptimized />
          <p className="mt-5 max-w-xs text-sm leading-relaxed">
            {s.company_name} — marine electrical &amp; automation, vessel inspection &amp; survey, and spare parts &amp; ship stores for {s.service_area}.
          </p>
        </div>

        <div>
          <h2 className="font-display text-sm font-semibold tracking-[0.14em] text-white uppercase">Divisions</h2>
          <ul className="mt-4 space-y-2.5 text-sm">
            {site.divisions.map((d) => (
              <li key={d.slug}>
                <Link href={`/${d.page_slug}`} className="flex gap-3 hover:text-white">
                  <span className="font-display font-semibold text-signal tabular-nums">{d.code}</span>
                  {d.name}
                </Link>
              </li>
            ))}
          </ul>
        </div>

        <div>
          <h2 className="font-display text-sm font-semibold tracking-[0.14em] text-white uppercase">Site</h2>
          <ul className="mt-4 space-y-2.5 text-sm">
            {site.navigation.map((n) => (
              <li key={n.slug}>
                <Link href={n.path} className="hover:text-white">
                  {n.label}
                </Link>
              </li>
            ))}
          </ul>
        </div>

        <div>
          <h2 className="font-display text-sm font-semibold tracking-[0.14em] text-white uppercase">Port desk</h2>
          <ul className="mt-4 space-y-3 text-sm">
            <li className="flex gap-3">
              <ClockIcon size={18} className="mt-0.5 shrink-0 text-signal" />
              {s.port_desk_hours}
            </li>
            <li>
              <a href={telHref(s.company_phone)} className="flex gap-3 hover:text-white">
                <PhoneIcon size={18} className="mt-0.5 shrink-0 text-signal" />
                {s.company_phone_display}
              </a>
            </li>
            {s.whatsapp_enabled && (
              <li>
                <a
                  href={whatsappUrl(s.whatsapp_phone_number, s.whatsapp_default_message)}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="flex gap-3 hover:text-white"
                >
                  <WhatsAppIcon size={18} className="mt-0.5 shrink-0 text-signal" />
                  WhatsApp
                </a>
              </li>
            )}
            <li>
              <a href={`mailto:${s.company_email}`} className="flex gap-3 break-all hover:text-white">
                <MailIcon size={18} className="mt-0.5 shrink-0 text-signal" />
                {s.company_email}
              </a>
            </li>
            <li className="flex gap-3">
              <PinIcon size={18} className="mt-0.5 shrink-0 text-signal" />
              {s.office_location}
            </li>
          </ul>
        </div>
      </div>

      <div className="border-t border-white/10">
        <div className="wrap flex flex-col gap-2 pt-5 pb-24 text-xs sm:flex-row sm:items-center sm:justify-between sm:pb-5">
          <p>
            © {s.company_name}. All rights reserved.
          </p>
          <p className="flex flex-wrap gap-x-3">
            {site.compliance.map((c) => c.code.replace("-", " ")).join(" · ")}
          </p>
        </div>
      </div>
    </footer>
  );
}
