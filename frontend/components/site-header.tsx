import Image from "next/image";
import Link from "next/link";
import { telHref, whatsappUrl } from "@/lib/content";
import type { SiteData } from "@/lib/types";
import { ClockIcon, MailIcon, PhoneIcon } from "./icons";
import { DesktopNav, MobileNav } from "./nav-links";
import { PortClock } from "./port-clock";
import { ThemeToggle } from "./theme-toggle";

export function SiteHeader({ site }: { site: SiteData }) {
  const s = site.settings;
  const phone = telHref(s.company_phone);
  const wa = s.whatsapp_enabled ? whatsappUrl(s.whatsapp_phone_number, s.whatsapp_default_message) : null;

  return (
    <>
      <a href="#main" className="sr-only z-[60] bg-signal px-4 py-2 font-semibold text-navy focus:not-sr-only focus:fixed focus:top-2 focus:left-2">
        Skip to content
      </a>

      <aside aria-label="Port desk contact" className="hidden bg-navy-deep text-[13px] text-steel-light lg:block">
        <div className="wrap flex h-9 items-center justify-between">
          <p>
            {s.company_name} · {s.service_area}
          </p>
          <ul className="flex items-center gap-6">
            <li className="flex items-center gap-2">
              <ClockIcon size={14} className="text-signal" />
              {s.port_desk_hours}
            </li>
            <li>
              <PortClock />
            </li>
            <li>
              <a href={`mailto:${s.company_email}`} className="flex items-center gap-2 hover:text-white">
                <MailIcon size={14} />
                {s.company_email}
              </a>
            </li>
          </ul>
        </div>
      </aside>

      <header className="sticky top-0 z-50 border-b border-line bg-white">
        <nav aria-label="Main" className="wrap flex h-[var(--header-h)] items-stretch justify-between gap-4">
          <Link href="/" className="flex shrink-0 items-center" aria-label={`${s.company_brand} — home`}>
            <Image src="/brand/hmx-marine-logo.png" alt={s.company_brand} width={772} height={353} className="hmx-logo-light h-11 w-auto" preload unoptimized />
            <Image src="/brand/hmx-marine-logo-reversed.png" alt={s.company_brand} width={772} height={353} className="hmx-logo-dark hidden h-11 w-auto" preload unoptimized />
          </Link>

          <DesktopNav items={site.navigation} />

          <div className="flex items-center gap-2 sm:gap-3">
            <ThemeToggle />
            <a href={phone} className="btn btn-signal hidden px-4 sm:inline-flex">
              <PhoneIcon size={18} />
              <span className="hidden xl:inline">24/7</span> {s.company_phone_display}
            </a>
            <a href={phone} className="flex size-11 items-center justify-center bg-signal text-navy sm:hidden" aria-label={`Call ${s.company_phone_display}`}>
              <PhoneIcon size={20} />
            </a>
            <MobileNav items={site.navigation} phoneHref={phone} phoneDisplay={s.company_phone_display} whatsappHref={wa} />
          </div>
        </nav>
      </header>
    </>
  );
}
