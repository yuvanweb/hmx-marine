"use client";

import { usePathname } from "next/navigation";
import { useLayoutEffect } from "react";

const SELECTOR = "[data-reveal], [data-reveal-stagger]";

/**
 * ~1 KB scroll reveal: marks [data-reveal] / [data-reveal-stagger] elements
 * `.is-visible` as they enter the viewport. Elements already on screen are marked
 * before the page is flagged `reveal-ready`, so nothing above the fold ever flashes
 * hidden — and without JS nothing is hidden at all.
 */
export function ScrollReveal() {
  const pathname = usePathname();

  useLayoutEffect(() => {
    const root = document.documentElement;
    const els = Array.from(document.querySelectorAll<HTMLElement>(SELECTOR)).filter((el) => !el.classList.contains("is-visible"));

    if (!("IntersectionObserver" in window) || window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
      els.forEach((el) => el.classList.add("is-visible"));
      return;
    }

    const vh = window.innerHeight;
    els.forEach((el) => {
      if (el.getBoundingClientRect().top < vh * 0.95) el.classList.add("is-visible");
    });
    root.classList.add("reveal-ready");

    const io = new IntersectionObserver(
      (entries) => {
        for (const entry of entries) {
          if (entry.isIntersecting) {
            entry.target.classList.add("is-visible");
            io.unobserve(entry.target);
          }
        }
      },
      { rootMargin: "0px 0px -8% 0px", threshold: 0.08 },
    );
    els.filter((el) => !el.classList.contains("is-visible")).forEach((el) => io.observe(el));

    return () => io.disconnect();
  }, [pathname]);

  return null;
}
