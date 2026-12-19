import Link from "next/link";
import type { Service, Settings } from "@/lib/types";
import { whatsappUrl } from "@/lib/content";
import { rfqHref } from "./blocks";
import { CmsImage } from "./cms-image";
import { Gallery } from "./gallery";
import { ArrowRightIcon, WhatsAppIcon } from "./icons";

/** One in-service system: summary, scope list, standards, photos and per-service RFQ triggers. */
export function ServiceRow({
  service,
  settings,
  category,
  requestLabel = "Request Engineer",
}: {
  service: Service;
  settings: Settings;
  category: string;
  requestLabel?: string;
}) {
  const scope = service.scope.filter((s) => s.title || s.text);
  const photos = [...(service.hero ? [service.hero] : []), ...(service.gallery ?? []).filter((g) => g.id !== service.hero?.id)];

  return (
    <article data-reveal id={service.slug} className="grid scroll-mt-28 gap-6 border-b border-line py-8 transition-colors hover:bg-mist/50 lg:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_auto] lg:gap-10">
      <div>
        <h3 className="text-xl leading-snug">{service.name}</h3>
        {service.headline && <p className="mt-1 font-medium text-navy">{service.headline}</p>}
        {service.summary && <p className="mt-2 text-sm text-steel">{service.summary}</p>}
        {service.standards.length > 0 && (
          <ul className="mt-3 flex flex-wrap gap-1.5" aria-label="Applicable frameworks">
            {service.standards.map((code) => (
              <li key={code} className="border border-hull/40 bg-white px-2 py-0.5 font-display text-xs font-semibold tracking-wider text-hull">
                {code.replace("-", " ")}
              </li>
            ))}
          </ul>
        )}
        {service.body && <div className="prose-cms mt-3 text-sm" dangerouslySetInnerHTML={{ __html: service.body }} />}
      </div>

      {scope.length > 0 ? (
        <ul className="space-y-2 text-sm text-slate">
          {scope.map((sc, i) => (
            <li key={i} className="flex gap-2.5">
              <span aria-hidden className="mt-2 size-1.5 shrink-0 bg-signal" />
              <span>
                {sc.title && <span className={sc.text ? "font-semibold text-navy" : ""}>{sc.title}</span>}
                {sc.title && sc.text && " — "}
                {sc.text}
              </span>
            </li>
          ))}
        </ul>
      ) : (
        <div className="hidden lg:block" />
      )}

      <div className="grid grid-cols-1 gap-2 sm:flex sm:flex-row sm:flex-wrap lg:w-48 lg:flex-col">
        <Link href={rfqHref({ service: service.slug, category })} className="btn btn-navy px-4 text-sm">
          {requestLabel} <ArrowRightIcon size={16} />
        </Link>
        {settings.whatsapp_enabled && (
          <a
            href={whatsappUrl(settings.whatsapp_phone_number, `Hello HMX Marine, I need ${service.name}. Vessel: ___ / Port: ___ / ETA: ___`)}
            target="_blank"
            rel="noopener noreferrer"
            className="btn btn-outline px-4 text-sm"
            aria-label={`WhatsApp the port desk about ${service.name}`}
          >
            <WhatsAppIcon size={16} className="text-wa" /> WhatsApp
          </a>
        )}
      </div>

      {photos.length > 0 && (
        <div className="lg:col-span-3">
          {photos.length === 1 ? (
            <figure className="relative aspect-[21/9] max-w-3xl border border-line">
              <CmsImage image={photos[0]} fill sizes="(min-width: 1024px) 48rem, 92vw" className="object-cover" />
              {photos[0].caption && <figcaption className="sr-only">{photos[0].caption}</figcaption>}
            </figure>
          ) : (
            <Gallery images={photos} label={`${service.name} photos`} columns="grid-cols-2 sm:grid-cols-3 lg:grid-cols-5" />
          )}
        </div>
      )}
    </article>
  );
}
