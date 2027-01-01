import { productImage } from "@/lib/topic-images";
import type { Product } from "@/lib/types";
import { CmsImage } from "./cms-image";

type ProductCardProps = {
  product: Product;
  headingLevel?: "h2" | "h3";
  layout?: "grid" | "list";
  onSelect?: () => void;
};

/** Compact, uniform-height catalog card — 4-up on desktop, 2-up or horizontal list on mobile. */
export function ProductCard({ product, headingLevel = "h3", layout = "grid", onSelect }: ProductCardProps) {
  const H = headingLevel;
  const specs = (Array.isArray(product.specs) ? product.specs : []).filter((s) => s.label !== "Category").slice(0, 2);
  const ref = [product.manufacturer, product.part_number].filter(Boolean).join(" · ");
  const hero = product.hero ?? productImage(product);

  if (layout === "list") {
    return (
      <article
        id={product.slug}
        onClick={onSelect}
        className="hmx-card group flex cursor-pointer items-stretch overflow-hidden border border-line-strong bg-white"
      >
        <div className="relative w-28 shrink-0 overflow-hidden border-r border-line bg-white p-2 sm:w-36">
          <CmsImage
            image={hero}
            fill
            sizes="144px"
            className="object-contain p-1.5 transition-transform duration-300 group-hover:scale-[1.04]"
          />
        </div>
        <div className="flex min-w-0 flex-1 flex-col justify-between p-3">
          <div>
            {product.category && (
              <p className="truncate text-[10px] font-semibold tracking-[0.14em] text-signal uppercase">
                {product.category.name}
              </p>
            )}
            <H className="mt-0.5 line-clamp-2 text-sm font-bold leading-snug text-navy">{product.name}</H>
            {ref && <p className="mt-0.5 truncate text-[11px] font-semibold tracking-wide text-steel uppercase">{ref}</p>}
          </div>
        </div>
      </article>
    );
  }

  return (
    <article
      id={product.slug}
      onClick={onSelect}
      className="hmx-card group flex h-full cursor-pointer scroll-mt-28 flex-col border border-line-strong bg-white"
    >
      <div className="relative aspect-[4/3] overflow-hidden border-b border-line bg-white">
        <CmsImage
          image={hero}
          fill
          sizes="(min-width: 1024px) 23vw, (min-width: 768px) 31vw, 46vw"
          className="object-contain p-2 transition-transform duration-500 group-hover:scale-[1.04] sm:p-3"
        />
      </div>

      <div className="flex flex-1 flex-col p-3 sm:p-4">
        {product.category && (
          <p className="truncate text-[10px] font-semibold tracking-[0.14em] text-signal uppercase sm:text-[11px]">
            {product.category.name}
          </p>
        )}
        <H className="mt-1 line-clamp-2 min-h-[2.3rem] text-[13px] font-bold leading-snug text-navy sm:min-h-[2.65rem] sm:text-[15px]">
          {product.name}
        </H>
        {ref && (
          <p className="mt-1 truncate text-[10px] font-semibold tracking-wide text-steel uppercase sm:text-[11px]">
            {ref}
          </p>
        )}

        {specs.length > 0 && (
          <dl className="mt-auto hidden space-y-1 border-t border-line pt-2.5 text-xs sm:block">
            {specs.map((s) => (
              <div key={s.label} className="flex items-baseline justify-between gap-2">
                <dt className="shrink-0 font-medium text-steel">{s.label}</dt>
                <dd className="truncate text-right font-semibold text-navy">{s.value}</dd>
              </div>
            ))}
          </dl>
        )}
      </div>
    </article>
  );
}
