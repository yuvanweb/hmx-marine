"use client";

import { useDeferredValue, useEffect, useMemo, useState } from "react";
import { productImage } from "@/lib/topic-images";
import type { Product, ProductCategory } from "@/lib/types";
import { CmsImage } from "./cms-image";
import { CloseIcon, DownloadIcon, SearchIcon } from "./icons";
import { ProductCard } from "./product-card";

const ALL = "all";

/**
 * 4-column desktop / mobile-portable catalog with sticky search & category filters,
 * mobile 2-up / compact-list toggle, and a Quick-View specs modal/sheet.
 */
export function Catalog({ products, categories }: { products: Product[]; categories: ProductCategory[] }) {
  const [category, setCategory] = useState(ALL);
  const [query, setQuery] = useState("");
  const [mobileView, setMobileView] = useState<"grid" | "list">("grid");
  const [selected, setSelected] = useState<Product | null>(null);
  const q = useDeferredValue(query.trim().toLowerCase());

  const terms = q === "" ? [] : q.split(/\s+/);

  const filtered = useMemo(() => {
    return products.filter((p) => {
      if (category !== ALL && p.category?.slug !== category) return false;
      if (terms.length === 0) return true;
      const specsText = (Array.isArray(p.specs) ? p.specs : []).map((s) => `${s.label} ${s.value}`).join(" ");
      const hay = [p.name, p.summary, p.part_number, p.manufacturer, p.category?.name, specsText]
        .filter(Boolean)
        .join(" ")
        .toLowerCase();
      return terms.every((t) => hay.includes(t));
    });
  }, [products, category, terms]);

  const tabs = [
    { slug: ALL, name: "All items", product_count: products.length },
    ...categories.filter((c) => c.product_count > 0),
  ];
  const activeCategory = categories.find((c) => c.slug === category);

  const reset = () => {
    setQuery("");
    setCategory(ALL);
  };

  useEffect(() => {
    if (!selected) return;
    const onKey = (e: KeyboardEvent) => {
      if (e.key === "Escape") setSelected(null);
    };
    window.addEventListener("keydown", onKey);
    return () => window.removeEventListener("keydown", onKey);
  }, [selected]);

  return (
    <div>
      {/* Sticky Filter Bar — compact on mobile, full pill strip on desktop */}
      <div className="sticky top-[var(--header-h)] z-30 -mx-4 border-b border-line bg-white/95 px-4 py-3 backdrop-blur-sm sm:-mx-6 sm:px-6 lg:-mx-8 lg:px-8">
        <div className="flex flex-col gap-2.5 lg:flex-row lg:items-center lg:justify-between">
          {/* Mobile: dropdown + 2-up/list toggle */}
          <div className="flex items-center gap-2 lg:hidden">
            <label htmlFor="mobile-category-select" className="sr-only">
              Filter by category
            </label>
            <select
              id="mobile-category-select"
              value={category}
              onChange={(e) => setCategory(e.target.value)}
              className="field min-h-10 flex-1 py-1.5 text-sm font-semibold text-navy"
            >
              {tabs.map((t) => (
                <option key={t.slug} value={t.slug}>
                  {t.name} ({t.product_count})
                </option>
              ))}
            </select>

            <div className="flex shrink-0 overflow-hidden rounded-lg border border-line-strong bg-white" role="group" aria-label="Mobile layout">
              <button
                type="button"
                aria-pressed={mobileView === "grid"}
                onClick={() => setMobileView("grid")}
                className={`px-2.5 py-2 text-xs font-semibold ${
                  mobileView === "grid" ? "bg-navy text-white" : "text-navy hover:bg-mist"
                }`}
                title="2-column grid"
              >
                2-Up
              </button>
              <button
                type="button"
                aria-pressed={mobileView === "list"}
                onClick={() => setMobileView("list")}
                className={`border-l border-line-strong px-2.5 py-2 text-xs font-semibold ${
                  mobileView === "list" ? "bg-navy text-white" : "text-navy hover:bg-mist"
                }`}
                title="Compact list"
              >
                List
              </button>
            </div>
          </div>

          {/* Desktop: horizontal category pills */}
          <div
            role="group"
            aria-label="Filter by category"
            className="hidden flex-wrap gap-1.5 lg:flex lg:flex-1"
          >
            {tabs.map((t) => {
              const active = t.slug === category;
              return (
                <button
                  key={t.slug}
                  type="button"
                  aria-pressed={active}
                  onClick={() => setCategory(t.slug)}
                  className={`flex items-center gap-1.5 rounded-lg border px-3 py-1.5 text-xs font-semibold whitespace-nowrap transition-colors ${
                    active ? "border-navy bg-navy text-white" : "border-line-strong bg-white text-navy hover:border-navy"
                  }`}
                >
                  {t.name}
                  <span className={`tabular-nums ${active ? "text-signal" : "text-steel"}`}>{t.product_count}</span>
                </button>
              );
            })}
          </div>

          {/* Search input */}
          <div className="relative w-full lg:w-72 lg:shrink-0">
            <label htmlFor="catalog-search" className="sr-only">
              Search catalog
            </label>
            <SearchIcon size={17} className="pointer-events-none absolute top-1/2 left-3 -translate-y-1/2 text-steel" />
            <input
              id="catalog-search"
              type="search"
              value={query}
              onChange={(e) => setQuery(e.target.value)}
              placeholder="Part number, maker, system…"
              className="field min-h-10 py-1.5 pl-9 text-sm"
              autoComplete="off"
            />
          </div>
        </div>
      </div>

      {/* Status Line */}
      <div className="mt-5 flex flex-wrap items-center justify-between gap-2 text-sm text-steel" aria-live="polite">
        <p>
          <span className="font-semibold text-navy">{filtered.length}</span> {filtered.length === 1 ? "product" : "products"}
          {activeCategory && (
            <>
              {" "}
              in <span className="font-semibold text-navy">{activeCategory.name}</span>
              {activeCategory.description && <span className="hidden sm:inline"> — {activeCategory.description}</span>}
            </>
          )}
        </p>
        {(category !== ALL || query !== "") && (
          <button type="button" onClick={reset} className="text-xs font-semibold text-signal hover:underline">
            Reset filters
          </button>
        )}
      </div>

      {/* Product Grid: 4-up on desktop, 3-up on md, 2-up (or 1-up list) on mobile */}
      {filtered.length > 0 ? (
        <ul
          id="catalog-grid"
          className={`mt-5 grid ${
            mobileView === "list"
              ? "grid-cols-1 gap-3 sm:grid-cols-2 sm:gap-4 md:grid-cols-3 lg:grid-cols-4 lg:gap-5"
              : "grid-cols-2 gap-3 sm:gap-4 md:grid-cols-3 lg:grid-cols-4 lg:gap-5"
          }`}
        >
          {filtered.map((product) => (
            <li key={product.slug} data-slug={product.slug}>
              <ProductCard
                product={product}
                headingLevel="h2"
                layout={mobileView === "list" ? "list" : "grid"}
                onSelect={() => setSelected(product)}
              />
            </li>
          ))}
        </ul>
      ) : (
        <div className="mt-6 border border-dashed border-line-strong p-8 text-center sm:p-10">
          <p className="font-display text-lg font-semibold text-navy">No catalog items match “{query}”.</p>
          <p className="mt-2 text-sm text-steel">
            We source against maker part numbers beyond this list — send the requisition and we will quote it.
          </p>
          <button type="button" onClick={reset} className="btn btn-outline mt-5">
            <CloseIcon size={16} /> Clear filters
          </button>
        </div>
      )}

      {/* Quick-View Specs Modal (Desktop) / Portable Bottom Sheet (Mobile) */}
      {selected && (
        <div
          className="fixed inset-0 z-50 flex items-end justify-center bg-navy-deep/65 p-0 backdrop-blur-[2px] sm:items-center sm:p-6"
          role="dialog"
          aria-modal="true"
          aria-labelledby="quickview-title"
          onClick={() => setSelected(null)}
        >
          <div
            className="relative max-h-[88dvh] w-full overflow-y-auto rounded-t-2xl border border-line-strong bg-white shadow-2xl sm:max-w-2xl sm:rounded-2xl"
            onClick={(e) => e.stopPropagation()}
          >
            <button
              type="button"
              onClick={() => setSelected(null)}
              aria-label="Close product details"
              className="absolute top-3 right-3 z-10 inline-flex h-9 w-9 items-center justify-center rounded-lg border border-line-strong bg-white text-navy hover:border-navy hover:bg-mist"
            >
              <CloseIcon size={18} />
            </button>

            <div className="grid sm:grid-cols-12">
              <div className="relative aspect-[4/3] border-b border-line bg-white sm:col-span-5 sm:aspect-auto sm:min-h-64 sm:border-r sm:border-b-0">
                <CmsImage
                  image={selected.hero ?? productImage(selected)}
                  fill
                  sizes="(min-width: 640px) 280px, 95vw"
                  className="object-contain p-4"
                />
              </div>

              <div className="p-5 sm:col-span-7 sm:p-6">
                {selected.category && <p className="eyebrow">{selected.category.name}</p>}
                <h3 id="quickview-title" className="mt-1.5 pr-8 font-display text-xl font-bold leading-snug text-navy">
                  {selected.name}
                </h3>
                {(selected.manufacturer || selected.part_number) && (
                  <p className="mt-1 text-xs font-semibold tracking-wide text-steel uppercase">
                    {[selected.manufacturer, selected.part_number].filter(Boolean).join(" · ")}
                  </p>
                )}

                {selected.summary && (
                  <p className="mt-3 text-sm leading-relaxed text-navy/85">{selected.summary}</p>
                )}

                {Array.isArray(selected.specs) && selected.specs.length > 0 && (
                  <table className="spec-table mt-4">
                    <tbody>
                      {selected.specs.map((s) => (
                        <tr key={s.label}>
                          <th scope="row">{s.label}</th>
                          <td>{s.value}</td>
                        </tr>
                      ))}
                    </tbody>
                  </table>
                )}

                {selected.datasheets && selected.datasheets.length > 0 && (
                  <ul className="mt-4 space-y-1.5">
                    {selected.datasheets.map((d) => (
                      <li key={d.id}>
                        <a
                          href={d.url}
                          target="_blank"
                          rel="noopener noreferrer"
                          className="link inline-flex items-center gap-1.5 text-sm"
                        >
                          <DownloadIcon size={15} /> {d.title}
                        </a>
                      </li>
                    ))}
                  </ul>
                )}
              </div>
            </div>
          </div>
        </div>
      )}
    </div>
  );
}
