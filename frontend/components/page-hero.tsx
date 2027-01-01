import Link from "next/link";
import type { ReactNode } from "react";
import type { Page } from "@/lib/types";
import { Backdrop } from "./backdrop";
import { CmsImage } from "./cms-image";
import { MarineBackdrop, type MarineVariant } from "./marine-backdrop";

export type Crumb = { label: string; path: string };

type Props = {
  page: Page;
  crumbs?: Crumb[];
  actions?: ReactNode;
  /** Extra content rendered under the hero inside the navy band (e.g. urgent strip). */
  footer?: ReactNode;
  /** Page-specific animated graphic, shown when the CMS has no foreground hero photo. */
  graphic?: ReactNode;
  marineVariant?: MarineVariant;
  compact?: boolean;
};

export function PageHero({ page, crumbs, actions, footer, graphic, marineVariant = "chart", compact = false }: Props) {
  const background = page.backgrounds?.[0] ?? null;
  const hasVisual = !compact && Boolean(page.hero || graphic);

  return (
    <section className="relative isolate overflow-hidden bg-navy text-white" aria-labelledby="page-title">
      <Backdrop image={background} tone="hero" preload />
      <MarineBackdrop variant={marineVariant} tone="navy" className="opacity-55" />

      <div
        className={`wrap relative grid items-center gap-10 ${compact ? "py-10 lg:py-12" : "py-12 lg:py-16"} ${
          hasVisual ? "lg:grid-cols-[minmax(0,1.15fr)_minmax(0,0.85fr)]" : ""
        }`}
      >
        <div className="hmx-hero-enter max-w-2xl">
          {crumbs && crumbs.length > 0 && (
            <nav aria-label="Breadcrumb" className="mb-6">
              <ol className="flex flex-wrap items-center gap-2 text-[13px] text-steel-light">
                {crumbs.map((c, i) => (
                  <li key={c.path} className="flex items-center gap-2">
                    {i > 0 && <span aria-hidden>/</span>}
                    {i === crumbs.length - 1 ? (
                      <span aria-current="page" className="text-white">
                        {c.label}
                      </span>
                    ) : (
                      <Link href={c.path} className="hover:text-white">
                        {c.label}
                      </Link>
                    )}
                  </li>
                ))}
              </ol>
            </nav>
          )}

          {page.eyebrow && <p className="eyebrow-dark">{page.eyebrow}</p>}
          {page.title && (
            <h1 id="page-title" className={`mt-3 text-white ${compact ? "text-3xl sm:text-4xl" : "text-[2.1rem] leading-[1.1] sm:text-5xl lg:text-[3.4rem]"}`}>
              {page.title}
            </h1>
          )}
          {page.lead && <p className="mt-5 max-w-xl text-base leading-relaxed text-steel-light sm:text-lg">{page.lead}</p>}
          {actions && <div className="mt-8 flex flex-wrap gap-3">{actions}</div>}
        </div>

        {hasVisual && (
          <div className="hmx-hero-enter-delay relative aspect-[16/9] max-h-56 w-full sm:aspect-[4/3] sm:max-h-none lg:aspect-auto lg:h-full lg:min-h-[20rem]">
            {page.hero ? (
              <figure className="absolute inset-0 overflow-hidden rounded-xl border border-white/15 bg-navy-deep">
                <CmsImage image={page.hero} fill preload sizes="(min-width: 1024px) 40vw, 90vw" className="object-cover" />
                {page.hero.caption && (
                  <figcaption className="absolute inset-x-0 bottom-0 bg-navy-deep/85 px-4 py-2 text-xs text-steel-light">{page.hero.caption}</figcaption>
                )}
              </figure>
            ) : (
              <div className="absolute inset-0 flex items-center justify-center rounded-xl border border-white/10 bg-navy-deep/60 p-6">
                {graphic}
              </div>
            )}
          </div>
        )}
      </div>

      {footer && <div className="relative border-t border-white/10 bg-navy-deep">{footer}</div>}
    </section>
  );
}
