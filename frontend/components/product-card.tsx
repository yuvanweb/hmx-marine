import { whatsappUrl } from "@/lib/content";
import type { Product } from "@/lib/types";
import { AddToRfqButton } from "./add-to-rfq";
import { CmsImage } from "./cms-image";
import { DownloadIcon, WhatsAppIcon } from "./icons";

export type WhatsAppTarget = { phone: string } | null;

/** Catalog item — plain component so both the server home page and the client catalog can render it. */
export function ProductCard({ product, whatsapp, headingLevel = "h3" }: { product: Product; whatsapp: WhatsAppTarget; headingLevel?: "h2" | "h3" }) {
  const H = headingLevel;
  const specs = product.specs.filter((s) => s.label !== "Category").slice(0, 4);
  const ref = [product.manufacturer, product.part_number].filter(Boolean).join(" · ");
  const waMessage = `Hello HMX Marine, please quote: ${product.name}${product.part_number ? ` (P/N ${product.part_number})` : ""}. Vessel: ___ / Port: ___ / Qty: ___`;

  return (
    <article id={product.slug} className="hmx-card group flex h-full scroll-mt-28 flex-col border border-line bg-white">
      {product.hero ? (
        <div className="relative aspect-[16/10] overflow-hidden border-b border-line bg-mist">
          <CmsImage image={product.hero} fill sizes="(min-width: 1024px) 30vw, (min-width: 640px) 45vw, 92vw" className="object-cover transition-transform duration-300 group-hover:scale-[1.03]" />
        </div>
      ) : (
        <div aria-hidden className="h-1 bg-navy" />
      )}

      <div className="flex flex-1 flex-col p-5">
        {product.category && <p className="eyebrow">{product.category.name}</p>}
        <H className="mt-1.5 text-lg leading-snug">{product.name}</H>
        {ref && <p className="mt-1 text-[13px] font-medium text-steel">{ref}</p>}
        {product.summary && <p className="mt-2 text-sm text-steel">{product.summary}</p>}

        {specs.length > 0 && (
          <table className="spec-table mt-4">
            <tbody>
              {specs.map((s) => (
                <tr key={s.label}>
                  <th scope="row">{s.label}</th>
                  <td>{s.value}</td>
                </tr>
              ))}
            </tbody>
          </table>
        )}

        {product.datasheets && product.datasheets.length > 0 && (
          <ul className="mt-3 space-y-1">
            {product.datasheets.map((d) => (
              <li key={d.id}>
                <a href={d.url} target="_blank" rel="noopener noreferrer" className="link inline-flex items-center gap-1.5 text-sm">
                  <DownloadIcon size={15} /> {d.title}
                </a>
              </li>
            ))}
          </ul>
        )}

        <div className="mt-auto flex flex-wrap gap-2 pt-5">
          <AddToRfqButton slug={product.slug} name={product.name} unit={product.unit} className="flex-1" />
          {whatsapp && (
            <a
              href={whatsappUrl(whatsapp.phone, waMessage)}
              target="_blank"
              rel="noopener noreferrer"
              className="btn btn-wa px-3.5 text-sm"
              aria-label={`WhatsApp quote request for ${product.name}`}
            >
              <WhatsAppIcon size={17} /> WhatsApp
            </a>
          )}
        </div>
      </div>
    </article>
  );
}
