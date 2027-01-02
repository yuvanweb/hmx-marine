import Link from "next/link";
import type { Service, Settings } from "@/lib/types";
import { whatsappUrl } from "@/lib/content";
import { serviceImage } from "@/lib/topic-images";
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
  showSummary = true,
  showActions = true,
}: {
  service: Service;
  settings: Settings;
  category: string;
  requestLabel?: string;
  showSummary?: boolean;
  showActions?: boolean;
}) {
  const scope = service.scope.filter((s) => s.title || s.text);
  const cmsPhotos = [...(service.hero ? [service.hero] : []), ...(service.gallery ?? []).filter((g) => g.id !== service.hero?.id)];
  const primaryPhoto = cmsPhotos[0] ?? serviceImage(service);

  return (
    <article
      data-reveal
      id={service.slug}
      className={`group grid scroll-mt-28 gap-6 border-b border-line py-8 transition-colors hover:bg-mist/50 lg:gap-8 ${
        showActions
          ? "lg:grid-cols-[14rem_minmax(0,1fr)_minmax(0,1fr)_auto] lg:items-start"
          : "lg:grid-cols-[15rem_minmax(0,1.1fr)_minmax(0,1fr)] lg:items-center"
      }`}
    >
      <figure className="relative aspect-[16/10] w-full max-w-sm overflow-hidden rounded-xl border border-line bg-navy-deep lg:max-w-none">
        <CmsImage
          image={primaryPhoto}
          fill
          sizes="(min-width: 1024px) 14rem, (min-width: 640px) 24rem, 92vw"
          className="object-cover transition-transform duration-500 group-hover:scale-[1.03]"
        />
        {primaryPhoto.caption && <figcaption className="sr-only">{primaryPhoto.caption}</figcaption>}
      </figure>

      <div>
        <h3 className="text-xl leading-snug">{service.name}</h3>
        {service.headline && <p className="mt-1 text-justify font-medium text-navy">{service.headline}</p>}
        {showSummary && service.summary && <p className="mt-2 text-justify text-sm text-steel">{service.summary}</p>}
        {service.standards.length > 0 && (
          <ul className="mt-3 flex flex-wrap gap-1.5" aria-label="Applicable frameworks">
            {service.standards.map((code) => (
              <li key={code} className="border border-hull/40 bg-white px-2 py-0.5 font-display text-xs font-semibold tracking-wider text-hull">
                {code.replace("-", " ")}
              </li>
            ))}
          </ul>
        )}
        {showSummary && service.body && <div className="prose-cms mt-3 text-sm" dangerouslySetInnerHTML={{ __html: service.body }} />}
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

      {showActions && (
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
      )}

      {cmsPhotos.length > 1 && (
        <div className={showActions ? "lg:col-span-4" : "lg:col-span-3"}>
          <Gallery images={cmsPhotos} label={`${service.name} photos`} columns="grid-cols-2 sm:grid-cols-3 lg:grid-cols-5" />
        </div>
      )}
    </article>
  );
}
