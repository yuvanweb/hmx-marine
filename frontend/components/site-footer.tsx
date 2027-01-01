import Image from "next/image";
import Link from "next/link";
import { telHref, whatsappUrl } from "@/lib/content";
import type { SiteData } from "@/lib/types";
import { ClockIcon, MailIcon, PhoneIcon, PinIcon, WhatsAppIcon } from "./icons";
import { MarineBackdrop } from "./marine-backdrop";

const EXTRA_FOOTER_LINKS = [
  { slug: "career", path: "/career", label: "Career" },
  { slug: "partners", path: "/partners", label: "Partners" },
  { slug: "certificates", path: "/certificates", label: "Certificates" },
] as const;

export function SiteFooter({ site }: { site: SiteData }) {
  const s = site.settings;
  const offices = site.offices ?? [];
  const filteredNav = site.navigation.filter((n) => n.path !== "/ai-solutions");
  const navWithProducts = filteredNav.some((n) => n.path === "/products")
    ? filteredNav
    : filteredNav.flatMap((n) => (n.path === "/services" ? [n, { slug: "products", path: "/products", label: "Products" }] : [n]));
  const siteLinks = [
    ...navWithProducts,
    ...EXTRA_FOOTER_LINKS.filter((extra) => !navWithProducts.some((n) => n.path === extra.path)),
  ];

  return (
    <footer className="relative isolate overflow-hidden bg-[#0a4222] text-white/85">
      <MarineBackdrop variant="shipping" tone="navy" className="opacity-70" />
      <div className="wrap relative z-10 py-7 lg:py-8">
        <div className="grid gap-6 md:grid-cols-2 lg:grid-cols-[1.25fr_1.45fr_1fr] lg:items-start">
          <div>
            <div className="flex flex-wrap items-center gap-4">
              <Image src="/brand/hmx-marine-logo-reversed.png" alt={s.company_brand} width={772} height={353} className="h-10 w-auto" unoptimized />
              {s.website_url && (
                <a href={s.website_url} target="_blank" rel="noopener noreferrer" className="text-xs text-signal hover:underline">
                  {s.website_url.replace(/^https?:\/\//, "")}
                </a>
              )}
            </div>
            <p className="mt-3 max-w-sm text-[13px] leading-relaxed">
              {s.company_name} — marine &amp; industrial electrical engineering, automation, instrumentation, and AI solutions worldwide.
            </p>
          </div>

          <div>
            <h2 className="font-display text-xs font-semibold tracking-[0.14em] text-white uppercase">Site</h2>
            <ul className="mt-2.5 grid grid-cols-2 gap-x-4 gap-y-1.5 text-[13px] sm:grid-cols-3">
              {siteLinks.map((n) => (
                <li key={n.slug}>
                  <Link href={n.path} className="transition-colors hover:text-white">
                    {n.label}
                  </Link>
                </li>
              ))}
            </ul>
          </div>

          <div>
            <h2 className="font-display text-xs font-semibold tracking-[0.14em] text-white uppercase">Contact</h2>
            <ul className="mt-2.5 grid gap-y-1.5 text-[13px] sm:grid-cols-2 sm:gap-x-4 lg:grid-cols-1">
              <li className="flex items-center gap-2">
                <ClockIcon size={14} className="shrink-0 text-signal" />
                {s.port_desk_hours}
              </li>
              <li>
                <a href={telHref(s.company_phone)} className="flex items-center gap-2 transition-colors hover:text-white">
                  <PhoneIcon size={14} className="shrink-0 text-signal" />
                  {s.company_phone_display}
                </a>
              </li>
              {s.whatsapp_enabled && (
                <li>
                  <a
                    href={whatsappUrl(s.whatsapp_phone_number, s.whatsapp_default_message)}
                    target="_blank"
                    rel="noopener noreferrer"
                    className="flex items-center gap-2 transition-colors hover:text-white"
                  >
                    <WhatsAppIcon size={14} className="shrink-0 text-signal" />
                    WhatsApp
                  </a>
                </li>
              )}
              <li>
                <a href={`mailto:${s.company_email}`} className="flex items-center gap-2 break-all transition-colors hover:text-white">
                  <MailIcon size={14} className="shrink-0 text-signal" />
                  {s.company_email}
                </a>
              </li>
            </ul>
          </div>
        </div>

        {offices.length > 0 && (
          <div className="mt-5 border-t border-white/10 pt-4">
            <h2 className="font-display text-xs font-semibold tracking-[0.14em] text-white uppercase">Office Addresses</h2>
            <ul className="mt-2.5 grid gap-4 text-xs leading-snug sm:grid-cols-3">
              {offices.map((office) => (
                <li key={office.slug} className="flex gap-2">
                  <PinIcon size={14} className="mt-0.5 shrink-0 text-signal" />
                  <div className="min-w-0">
                    <p className="font-semibold text-white">{office.name}</p>
                    <p className="text-white/80">
                      {office.entity_name && !office.is_head_office ? `${office.entity_name} · ` : ""}
                      {office.address.replace(/\s*\n+\s*/g, ", ")}
                    </p>
                  </div>
                </li>
              ))}
            </ul>
          </div>
        )}
      </div>

      <div className="relative z-10 border-t border-white/10">
        <div className="wrap flex flex-col gap-1.5 py-3 pb-20 text-xs sm:flex-row sm:items-center sm:justify-between sm:pb-3">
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
