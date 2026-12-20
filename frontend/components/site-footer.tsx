import Image from "next/image";
import Link from "next/link";
import { telHref, whatsappUrl } from "@/lib/content";
import type { SiteData } from "@/lib/types";
import { ClockIcon, MailIcon, PhoneIcon, PinIcon, WhatsAppIcon } from "./icons";

export function SiteFooter({ site }: { site: SiteData }) {
  const s = site.settings;
  const offices = site.offices ?? [];

  return (
    <footer className="bg-navy text-steel-light">
      <div className="wrap grid gap-10 py-14 md:grid-cols-2 lg:grid-cols-[1.15fr_1.45fr_0.85fr_1.15fr]">
        <div>
          <Image src="/brand/hmx-marine-logo-reversed.png" alt={s.company_brand} width={772} height={353} className="h-14 w-auto" unoptimized />
          <p className="mt-5 max-w-xs text-sm leading-relaxed">
            {s.company_name} — electrical engineering, automation, instrumentation, and AI solutions for vessels and industrial facilities worldwide.
          </p>
          {s.website_url && (
            <p className="mt-3 text-xs">
              <a href={s.website_url} target="_blank" rel="noopener noreferrer" className="text-signal hover:underline">
                {s.website_url.replace(/^https?:\/\//, "")}
              </a>
            </p>
          )}
        </div>

        <div>
          <h2 className="font-display text-sm font-semibold tracking-[0.14em] text-white uppercase">Office Addresses</h2>
          <ul className="mt-4 space-y-4 text-xs leading-relaxed">
            {offices.map((office) => (
              <li key={office.slug} className="flex gap-2.5">
                <PinIcon size={16} className="mt-0.5 shrink-0 text-signal" />
                <div>
                  <p className="font-semibold text-white">{office.name}</p>
                  {office.entity_name && !office.is_head_office && (
                    <p className="text-steel-light">{office.entity_name}</p>
                  )}
                  <p className="whitespace-pre-line text-steel-light/90">{office.address}</p>
                </div>
              </li>
            ))}
          </ul>
        </div>

        <div>
          <h2 className="font-display text-sm font-semibold tracking-[0.14em] text-white uppercase">Site</h2>
          <ul className="mt-4 space-y-2.5 text-sm">
            {site.navigation.map((n) => (
              <li key={n.slug}>
                <Link href={n.path} className="transition-colors hover:text-white">
                  {n.label}
                </Link>
              </li>
            ))}
          </ul>
        </div>

        <div>
          <h2 className="font-display text-sm font-semibold tracking-[0.14em] text-white uppercase">Contact</h2>
          <ul className="mt-4 space-y-3 text-sm">
            <li className="flex gap-3">
              <ClockIcon size={18} className="mt-0.5 shrink-0 text-signal" />
              {s.port_desk_hours}
            </li>
            <li>
              <a href={telHref(s.company_phone)} className="flex gap-3 transition-colors hover:text-white">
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
                  className="flex gap-3 transition-colors hover:text-white"
                >
                  <WhatsAppIcon size={18} className="mt-0.5 shrink-0 text-signal" />
                  WhatsApp
                </a>
              </li>
            )}
            <li>
              <a href={`mailto:${s.company_email}`} className="flex gap-3 break-all transition-colors hover:text-white">
                <MailIcon size={18} className="mt-0.5 shrink-0 text-signal" />
                {s.company_email}
              </a>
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
            Dubai · Chennai · Colombo
          </p>
        </div>
      </div>
    </footer>
  );
}
