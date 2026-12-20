import type { Sections } from "./types";

/** Defensive readers for CMS `sections` JSON — editors may leave fields empty. */
export function section(sections: Sections | undefined, key: string): Record<string, unknown> {
  const s = sections?.[key];
  return s && typeof s === "object" && !Array.isArray(s) ? s : {};
}

export function text(obj: Record<string, unknown>, key: string, fallback = ""): string {
  const v = obj[key];
  return typeof v === "string" && v.trim() !== "" ? v : fallback;
}

export function list(obj: Record<string, unknown>, key: string): string[] {
  const v = obj[key];
  return Array.isArray(v) ? v.filter((x): x is string => typeof x === "string" && x.trim() !== "") : [];
}

export function rows<T extends Record<string, unknown>>(obj: Record<string, unknown>, key: string): T[] {
  const v = obj[key];
  return Array.isArray(v) ? v.filter((x): x is T => !!x && typeof x === "object" && Object.values(x).some((y) => typeof y === "string" && y.trim() !== "")) : [];
}

export function whatsappUrl(phone: string, message: string): string {
  return `https://wa.me/${phone.replace(/\D/g, "")}?text=${encodeURIComponent(message)}`;
}

export function telHref(phone: string): string {
  return `tel:+${phone.replace(/\D/g, "")}`;
}

export function formatBytes(bytes: number): string {
  if (bytes >= 1024 * 1024) return `${(bytes / 1024 / 1024).toFixed(1)} MB`;
  return `${Math.max(1, Math.round(bytes / 1024))} KB`;
}

/** Escape JSON for safe embedding in <script type="application/ld+json">. */
export function jsonLd(data: unknown): string {
  return JSON.stringify(data).replace(/</g, "\\u003c");
}

/** Mirrors backend config('hmx.rfq.categories'); the contact form uses the live list from /rfq/options. */
export const RFQ_CATEGORIES = [
  "Marine & Industrial Automation",
  "Electrical Engineering & Project Execution",
  "Troubleshooting & Technical Support",
  "AI Solutions for Marine & Industrial Operations",
  "Marine Spare Parts Supply",
  "Road Transportation in the UAE",
  "Other",
];

export const EXCLUDED_SERVICE_SLUGS = new Set([
  "bilge-alarm-systems",
  "marine-industrial-automation-projects",
]);
