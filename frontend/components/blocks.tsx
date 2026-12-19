import Link from "next/link";
import type { ReactNode } from "react";
import { formatBytes, jsonLd, telHref, whatsappUrl } from "@/lib/content";
import type { Compliance, DocumentMedia, ImageMedia, Settings, WorkflowStep } from "@/lib/types";
import { Backdrop } from "./backdrop";
import { ArrowRightIcon, DownloadIcon, FileIcon, PhoneIcon, ShieldIcon, WhatsAppIcon } from "./icons";

export function SectionHeading({
  eyebrow,
  title,
  text,
  id,
  dark = false,
  action,
}: {
  eyebrow?: string;
  title: string;
  text?: string;
  id?: string;
  dark?: boolean;
  action?: ReactNode;
}) {
  return (
    <div data-reveal className="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
      <div className="max-w-2xl">
        {eyebrow && <p className={dark ? "eyebrow-dark" : "eyebrow"}>{eyebrow}</p>}
        <h2 id={id} className={`mt-2 text-3xl sm:text-[2.1rem] ${dark ? "text-white" : ""}`}>
          {title}
        </h2>
        {text && <p className={`mt-3 text-base ${dark ? "text-steel-light" : "text-steel"}`}>{text}</p>}
      </div>
      {action}
    </div>
  );
}

export function JsonLd({ data }: { data: unknown }) {
  return <script type="application/ld+json" dangerouslySetInnerHTML={{ __html: jsonLd(data) }} />;
}

export function ComplianceStrip({ items, title }: { items: Compliance[]; title: string }) {
  if (items.length === 0) return null;

  return (
    <section aria-labelledby="compliance-title" className="border-b border-line bg-mist">
      <div className="wrap py-12">
        <div className="flex items-center gap-3">
          <ShieldIcon size={22} className="text-hull" />
          <h2 id="compliance-title" className="font-display text-sm font-semibold tracking-[0.14em] text-navy uppercase">
            {title}
          </h2>
        </div>
        <ul data-reveal-stagger className="mt-6 grid border-t border-l border-line-strong sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6">
          {items.map((c) => (
            <li key={c.code} className="border-r border-b border-line-strong bg-white p-5 transition-colors duration-200 hover:bg-mist">
              <p className="font-display text-2xl font-bold tracking-wide text-navy">{c.code.replace("-", " ")}</p>
              <p className="mt-1 text-[13px] font-semibold text-hull">{c.name}</p>
              {c.description && <p className="mt-2 text-[13px] leading-snug text-steel">{c.description}</p>}
            </li>
          ))}
        </ul>
      </div>
    </section>
  );
}

export function WorkflowSteps({ steps, title, eyebrow = "Methodology" }: { steps: WorkflowStep[]; title: string; eyebrow?: string }) {
  if (steps.length === 0) return null;

  return (
    <section aria-labelledby="workflow-title" className="bg-white">
      <div className="wrap py-16 lg:py-20">
        <SectionHeading id="workflow-title" eyebrow={eyebrow} title={title} />
        <ol data-reveal-stagger className="mt-10 grid gap-px border border-line bg-line sm:grid-cols-2 lg:grid-cols-4">
          {steps.map((s, i) => (
            <li key={s.number} className="group relative bg-white p-6 transition-colors duration-200 hover:bg-mist/70">
              <div className="flex items-center gap-3">
                <span className="font-display text-4xl font-bold text-ink tabular-nums">{s.number}</span>
                {i < steps.length - 1 && <span aria-hidden className="workflow-line hidden h-0.5 flex-1 bg-signal/50 lg:block" />}
              </div>
              <h3 className="mt-4 text-xl">{s.title}</h3>
              {s.description && <p className="mt-2 text-sm text-steel">{s.description}</p>}
            </li>
          ))}
        </ol>
      </div>
    </section>
  );
}

export function DocumentLink({ doc, label }: { doc: DocumentMedia; label?: string }) {
  const ext = doc.mime_type === "application/pdf" ? "PDF" : (doc.url.split(".").pop() ?? "").toUpperCase();

  return (
    <a
      href={doc.url}
      target="_blank"
      rel="noopener noreferrer"
      className="group flex items-center gap-4 border border-line-strong bg-white p-4 text-navy transition-colors hover:border-navy"
    >
      <span className="flex size-11 shrink-0 items-center justify-center bg-navy text-white">
        <FileIcon size={20} />
      </span>
      <span className="min-w-0 flex-1">
        <span className="block font-display font-semibold leading-snug">{label ?? doc.title}</span>
        <span className="text-[13px] text-steel">
          {ext} · {formatBytes(doc.size_bytes)}
        </span>
      </span>
      <DownloadIcon size={20} className="shrink-0 text-ink" />
    </a>
  );
}

/** Navy call-to-action band with phone + WhatsApp + RFQ link. */
export function CtaBand({
  settings,
  title,
  text,
  rfqHref = "/contact",
  rfqLabel = "Send RFQ",
  whatsappMessage,
  background,
}: {
  settings: Settings;
  /** CMS background slot [1] of the page; plain navy grid when empty. */
  background?: ImageMedia | null;
  title: string;
  text?: string;
  rfqHref?: string;
  rfqLabel?: string;
  whatsappMessage?: string;
}) {
  return (
    <section className="relative isolate overflow-hidden bg-navy text-white">
      <Backdrop image={background} tone="band" />
      <div aria-hidden className="grid-lines absolute inset-0" />
      <div data-reveal className="wrap relative flex flex-col gap-8 py-14 lg:flex-row lg:items-center lg:justify-between">
        <div className="max-w-2xl">
          <p className="eyebrow-dark">{settings.port_desk_hours}</p>
          <h2 className="mt-2 text-3xl text-white">{title}</h2>
          {text && <p className="mt-3 text-steel-light">{text}</p>}
        </div>
        <div className="flex flex-wrap gap-3">
          <a href={telHref(settings.company_phone)} className="btn btn-signal">
            <PhoneIcon size={18} /> {settings.company_phone_display}
          </a>
          {settings.whatsapp_enabled && (
            <a
              href={whatsappUrl(settings.whatsapp_phone_number, whatsappMessage ?? settings.whatsapp_default_message)}
              target="_blank"
              rel="noopener noreferrer"
              className="btn btn-wa"
            >
              <WhatsAppIcon size={18} /> WhatsApp
            </a>
          )}
          <Link href={rfqHref} className="btn btn-ghost-dark">
            {rfqLabel} <ArrowRightIcon size={18} />
          </Link>
        </div>
      </div>
    </section>
  );
}

export function rfqHref(params: Record<string, string | undefined>): string {
  const q = new URLSearchParams();
  for (const [k, v] of Object.entries(params)) if (v) q.set(k, v);
  const s = q.toString();
  return s ? `/contact?${s}#rfq` : "/contact#rfq";
}
