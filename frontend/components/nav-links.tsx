"use client";

import Link from "next/link";
import { usePathname } from "next/navigation";
import { useEffect, useRef, useState } from "react";
import { createPortal } from "react-dom";
import type { NavItem } from "@/lib/types";
import { ArrowRightIcon, CloseIcon, MenuIcon, PhoneIcon, WhatsAppIcon } from "./icons";

function useIsActive() {
  const pathname = usePathname();
  return (path: string) => (path === "/" ? pathname === "/" : pathname === path || pathname.startsWith(`${path}/`));
}

export function DesktopNav({ items }: { items: NavItem[] }) {
  const isActive = useIsActive();

  return (
    <ul className="hidden items-center gap-1 rounded-full border border-line bg-mist/80 p-1 lg:flex">
      {items.map((item) => {
        const active = isActive(item.path);
        return (
          <li key={item.slug} className="flex">
            <Link
              href={item.path}
              aria-current={active ? "page" : undefined}
              className={`relative flex items-center rounded-full px-4 py-1.5 font-display text-[14px] font-semibold tracking-wide transition-all duration-200 xl:px-5 ${
                active
                  ? "bg-navy text-white shadow-sm"
                  : "text-navy/75 hover:bg-white hover:text-navy hover:shadow-xs"
              }`}
            >
              {item.label}
              {active && <span aria-hidden className="ml-2 size-1.5 rounded-full bg-signal" />}
            </Link>
          </li>
        );
      })}
    </ul>
  );
}

type MobileProps = {
  items: NavItem[];
  phoneHref: string;
  phoneDisplay: string;
  whatsappHref: string | null;
};

export function MobileNav({ items, phoneHref, phoneDisplay, whatsappHref }: MobileProps) {
  const [open, setOpen] = useState(false);
  const pathname = usePathname();
  const isActive = useIsActive();
  const button = useRef<HTMLButtonElement>(null);
  const [lastPath, setLastPath] = useState(pathname);

  // Close the drawer after navigation (state adjustment during render, no effect).
  if (lastPath !== pathname) {
    setLastPath(pathname);
    setOpen(false);
  }

  useEffect(() => {
    if (!open) return;
    const onKey = (e: KeyboardEvent) => {
      if (e.key === "Escape") {
        setOpen(false);
        button.current?.focus();
      }
    };
    document.addEventListener("keydown", onKey);
    document.documentElement.style.overflow = "hidden";
    return () => {
      document.removeEventListener("keydown", onKey);
      document.documentElement.style.overflow = "";
    };
  }, [open]);

  return (
    <div className="lg:hidden">
      <button
        ref={button}
        type="button"
        className="flex size-11 items-center justify-center border border-line-strong text-navy"
        aria-expanded={open}
        aria-controls="mobile-nav"
        aria-label={open ? "Close menu" : "Open menu"}
        onClick={() => setOpen((v) => !v)}
      >
        {open ? <CloseIcon size={22} /> : <MenuIcon size={22} />}
      </button>

      {open &&
        typeof document !== "undefined" &&
        createPortal(
          <div
            id="mobile-nav"
            className="fixed inset-x-0 top-[var(--header-h)] bottom-0 z-50 overflow-y-auto border-t border-line bg-white"
          >
            <nav aria-label="Mobile" className="wrap py-4 pb-24">
              <ul className="divide-y divide-line border-b border-line">
                {items.map((item) => {
                  const active = isActive(item.path);
                  return (
                    <li key={item.slug}>
                      <Link
                        href={item.path}
                        aria-current={active ? "page" : undefined}
                        onClick={() => setOpen(false)}
                        className={`flex items-center justify-between py-4 font-display text-lg font-semibold ${active ? "text-navy" : "text-slate"}`}
                      >
                        {item.label}
                        {active && <span aria-hidden className="h-2 w-2 bg-signal" />}
                      </Link>
                    </li>
                  );
                })}
              </ul>
              <div className="mt-6 grid gap-3">
                <Link href="/contact" onClick={() => setOpen(false)} className="btn btn-navy">
                  Send Inquiry <ArrowRightIcon size={18} />
                </Link>
                <a href={phoneHref} className="btn btn-signal">
                  <PhoneIcon size={18} /> Call {phoneDisplay}
                </a>
                {whatsappHref && (
                  <a href={whatsappHref} target="_blank" rel="noopener noreferrer" className="btn btn-wa">
                    <WhatsAppIcon size={18} /> WhatsApp the port desk
                  </a>
                )}
              </div>
            </nav>
          </div>,
          document.body,
        )}
    </div>
  );
}
