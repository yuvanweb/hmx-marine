"use client";

import { useDeferredValue, useState, type ReactNode } from "react";
import type { ProductCategory } from "@/lib/types";
import { RfqCartLink } from "./add-to-rfq";
import { CloseIcon, SearchIcon } from "./icons";

const ALL = "all";
const SAFE_SLUG = /^[a-z0-9-]+$/;

/** Search index row built on the server (lib/catalog-index.ts). */
export type CatalogIndexEntry = { slug: string; category: string | null; text: string };

/**
 * Catalog toolbar island. Product cards are server-rendered as `children`
 * (`<li data-slug>`); this component only decides which slugs are visible and hides
 * the rest with a generated CSS rule — so hydration stays tiny and the full catalog
 * is still visible without JavaScript.
 */
export function Catalog({ index, categories, children }: { index: CatalogIndexEntry[]; categories: ProductCategory[]; children: ReactNode }) {
  const [category, setCategory] = useState(ALL);
  const [query, setQuery] = useState("");
  const q = useDeferredValue(query.trim().toLowerCase());

  const terms = q === "" ? [] : q.split(/\s+/);
  const visible = index.filter((e) => (category === ALL || e.category === category) && terms.every((t) => e.text.includes(t)));
  const hidden = index.filter((e) => !visible.includes(e) && SAFE_SLUG.test(e.slug));
  const hideRule = hidden.length ? `${hidden.map((e) => `#catalog-grid>[data-slug="${e.slug}"]`).join(",")}{display:none}` : "";

  const tabs = [{ slug: ALL, name: "All items", product_count: index.length }, ...categories.filter((c) => c.product_count > 0)];
  const activeCategory = categories.find((c) => c.slug === category);
  const reset = () => {
    setQuery("");
    setCategory(ALL);
  };

  return (
    <div>
      {hideRule && <style>{hideRule}</style>}
      <div className="sticky top-[var(--header-h)] z-30 -mx-5 border-b border-line bg-white px-5 py-4 sm:-mx-8 sm:px-8">
        <div className="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
          <div role="group" aria-label="Filter by category" className="-mx-1 flex gap-1 overflow-x-auto px-1 pb-1 lg:pb-0">
            {tabs.map((t) => {
              const active = t.slug === category;
              return (
                <button
                  key={t.slug}
                  type="button"
                  aria-pressed={active}
                  onClick={() => setCategory(t.slug)}
                  className={`flex shrink-0 items-center gap-2 border px-3.5 py-2 text-sm font-semibold whitespace-nowrap transition-colors ${
                    active ? "border-navy bg-navy text-white" : "border-line-strong bg-white text-navy hover:border-navy"
                  }`}
                >
                  {t.name}
                  <span className={`text-xs tabular-nums ${active ? "text-signal" : "text-steel"}`}>{t.product_count}</span>
                </button>
              );
            })}
          </div>

          <div className="flex items-center gap-3">
            <div className="relative flex-1 lg:w-72 lg:flex-none">
              <label htmlFor="catalog-search" className="sr-only">
                Search catalog
              </label>
              <SearchIcon size={18} className="pointer-events-none absolute top-1/2 left-3 -translate-y-1/2 text-steel" />
              <input
                id="catalog-search"
                type="search"
                value={query}
                onChange={(e) => setQuery(e.target.value)}
                placeholder="Part, maker, system…"
                className="field pl-10"
                autoComplete="off"
              />
            </div>
            <RfqCartLink className="shrink-0" />
          </div>
        </div>
      </div>

      <p className="mt-6 text-sm text-steel" aria-live="polite">
        {visible.length} {visible.length === 1 ? "item" : "items"}
        {activeCategory && (
          <>
            {" "}
            in <span className="font-semibold text-navy">{activeCategory.name}</span>
            {activeCategory.description && <> — {activeCategory.description}</>}
          </>
        )}
      </p>

      <ul id="catalog-grid" className="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        {children}
      </ul>

      {visible.length === 0 && (
        <div className="mt-6 border border-dashed border-line-strong p-10 text-center">
          <p className="font-display text-lg font-semibold text-navy">No catalog items match “{query}”.</p>
          <p className="mt-2 text-sm text-steel">We source against maker part numbers beyond this list — send the requisition and we will quote it.</p>
          <button type="button" onClick={reset} className="btn btn-outline mt-5">
            <CloseIcon size={16} /> Clear filters
          </button>
        </div>
      )}
    </div>
  );
}
