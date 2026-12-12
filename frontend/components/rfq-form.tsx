"use client";

import { useSearchParams } from "next/navigation";
import { useEffect, useId, useRef, useState, type FormEvent, type ReactNode } from "react";
import { clearCart, removeFromCart, setCartQty, useRfqCart } from "@/lib/rfq-cart";
import type { RfqOptions } from "@/lib/types";
import { CheckIcon, CloseIcon, FileIcon, WhatsAppIcon } from "./icons";

const API = (process.env.NEXT_PUBLIC_HMX_API_URL ?? "http://localhost:8001/api/v1").replace(/\/$/, "");

type Errors = Record<string, string>;
type Success = { ticket_id: string; kind?: string; status: string; urgency: string; vessel_name: string | null; port_of_call: string | null; whatsapp_url: string };

/** Role "other" sends a general enquiry: no vessel / port call, urgency, catalog items or requisition file. */
const GENERAL_ROLE = "other";

const DIVISION_CATEGORY: Record<string, string> = {
  "Marine Electricals & Automation": "Marine Electrical & Automation",
  "Vessel Inspection & Survey": "Vessel Inspection & Survey",
  "Marine Spare Parts & Ship Stores": "Marine Spare Parts",
};

function groupServices(services: RfqOptions["services"]): [string, RfqOptions["services"]][] {
  const groups = new Map<string, RfqOptions["services"]>();
  for (const s of services) {
    const key = s.track === "newbuild" ? "Newbuild projects" : s.division;
    groups.set(key, [...(groups.get(key) ?? []), s]);
  }
  return [...groups.entries()];
}

function clip(v: string | null, max = 120): string {
  return (v ?? "").slice(0, max);
}

export function RfqForm({ options, fallbackWhatsapp }: { options: RfqOptions; fallbackWhatsapp: string | null }) {
  const params = useSearchParams();
  const cart = useRfqCart();
  const formRef = useRef<HTMLFormElement>(null);
  const resultRef = useRef<HTMLHeadingElement>(null);
  const renderedAt = useRef(0);
  const [errors, setErrors] = useState<Errors>({});
  const [formError, setFormError] = useState<string | null>(null);
  const [submitting, setSubmitting] = useState(false);
  const [success, setSuccess] = useState<Success | null>(null);
  const [fileName, setFileName] = useState<string | null>(null);
  const [role, setRole] = useState("");
  const general = role === GENERAL_ROLE;
  const kind = general ? "enquiry" : "RFQ";

  // Prefill from links such as /contact?service=…&category=…&vessel=…&port=…
  const serviceParam = params.get("service") ?? "";
  const service = options.services.find((s) => s.slug === serviceParam);
  const categoryParam = params.get("category") ?? "";
  const category = options.categories.includes(categoryParam)
    ? categoryParam
    : service
      ? service.track === "newbuild"
        ? "Newbuild Electrical & Automation"
        : (DIVISION_CATEGORY[service.division] ?? "")
      : cart.length > 0
        ? "Marine Spare Parts"
        : "";
  const urgencyParam = params.get("urgency");
  const urgency = options.urgencies.some((u) => u.value === urgencyParam) ? urgencyParam! : options.urgencies[0]?.value;
  const prefilled = params.size > 0;

  useEffect(() => {
    renderedAt.current = Date.now();
  }, []);

  useEffect(() => {
    if (prefilled && window.location.hash !== "#rfq") {
      document.getElementById("rfq")?.scrollIntoView({ block: "start" });
    }
  }, [prefilled]);

  useEffect(() => {
    if (success) resultRef.current?.focus();
  }, [success]);

  async function onSubmit(e: FormEvent<HTMLFormElement>) {
    e.preventDefault();
    const form = e.currentTarget;
    setErrors({});
    setFormError(null);

    const data = new FormData(form);
    data.set("rendered_at", String(renderedAt.current));
    data.set("source_page", "/contact");
    for (const key of ["imo_number", "eta", "company", "service"]) {
      if (data.get(key) === "") data.delete(key);
    }
    const file = data.get("attachment");
    if (file instanceof File && file.size === 0) data.delete("attachment");
    if (!general) {
      cart.forEach((item, i) => {
        data.set(`items[${i}][product]`, item.slug);
        data.set(`items[${i}][qty]`, String(item.qty));
      });
    }

    setSubmitting(true);
    try {
      const res = await fetch(`${API}/inquiries`, { method: "POST", body: data, headers: { Accept: "application/json" } });
      const json = await res.json().catch(() => ({}));

      if (res.status === 201 && json?.data?.ticket_id) {
        setSuccess(json.data as Success);
        if (!general) clearCart();
        form.reset();
        setRole("");
        setFileName(null);
        return;
      }
      if (res.status === 422 && json?.errors) {
        const next: Errors = {};
        for (const [key, msgs] of Object.entries(json.errors as Record<string, string[]>)) {
          const field = key.startsWith("items.") ? "items" : key;
          next[field] ??= msgs[0];
        }
        setErrors(next);
        setFormError("Please check the highlighted fields.");
        const first = form.querySelector<HTMLElement>(`[name="${Object.keys(next)[0]}"]`);
        first?.focus();
        return;
      }
      if (res.status === 429) {
        setFormError("Too many submissions from this connection. Please wait a minute, or contact the port desk on WhatsApp.");
        return;
      }
      setFormError(json?.message ?? `The ${kind} could not be sent. Please try again or contact the port desk on WhatsApp.`);
    } catch {
      setFormError(`Network error — the ${kind} was not sent. Please try again or contact the port desk on WhatsApp.`);
    } finally {
      setSubmitting(false);
    }
  }

  if (success) {
    return (
      <div className="border border-line-strong bg-white" role="status">
        <div className="border-b-4 border-hull bg-mist p-6 sm:p-8">
          <p className="flex items-center gap-2 text-sm font-semibold text-hull">
            <CheckIcon size={18} /> {success.kind ?? "RFQ"} received
          </p>
          <h2 ref={resultRef} tabIndex={-1} className="mt-2 text-3xl focus:outline-none">
            Ticket <span className="tabular-nums">{success.ticket_id}</span>
          </h2>
          <p className="mt-2 text-steel">
            {success.vessel_name ? `${success.vessel_name} · ${success.port_of_call} · ${success.urgency}` : "General enquiry"}
          </p>
        </div>
        <div className="space-y-5 p-6 sm:p-8">
          <p className="text-slate">
            {success.vessel_name
              ? "A confirmation with your ticket ID has been emailed to you. The port desk will assign an engineer and reply — quote the ticket ID in any follow-up."
              : "A confirmation with your ticket ID has been emailed to you. The relevant team will reply by email or phone — quote the ticket ID in any follow-up."}
          </p>
          <div className="flex flex-wrap gap-3">
            <a href={success.whatsapp_url} target="_blank" rel="noopener noreferrer" className="btn btn-wa">
              <WhatsAppIcon size={18} /> Send ticket on WhatsApp
            </a>
            <button type="button" className="btn btn-outline" onClick={() => setSuccess(null)}>
              Submit another request
            </button>
          </div>
        </div>
      </div>
    );
  }

  const honeypot = options.honeypot_field || "company_website";

  return (
    <form ref={formRef} onSubmit={onSubmit} className="border border-line-strong bg-white" aria-describedby="rfq-required-note">
      <div className="hidden" aria-hidden="true">
        <label>
          Company website
          <input type="text" name={honeypot} tabIndex={-1} autoComplete="off" defaultValue="" />
        </label>
      </div>

      <Fieldset legend="Contact" n="01">
        <Field name="contact_name" label="Full name" required errors={errors}>
          {(p) => <input {...p} autoComplete="name" maxLength={120} minLength={2} />}
        </Field>
        <Field name="role" label="Role" required errors={errors} hint="Not about a vessel? Choose Other to send a general enquiry.">
          {(p) => (
            <select {...p} value={role} onChange={(e) => setRole(e.target.value)}>
              <option value="" disabled>
                Select role
              </option>
              {options.roles.map((r) => (
                <option key={r.value} value={r.value}>
                  {r.label}
                </option>
              ))}
            </select>
          )}
        </Field>
        <Field name="company" label="Company" errors={errors}>
          {(p) => <input {...p} autoComplete="organization" maxLength={150} />}
        </Field>
        <Field name="email" label="Email" required errors={errors}>
          {(p) => <input {...p} type="email" autoComplete="email" maxLength={190} />}
        </Field>
        <Field name="phone" label="Phone / WhatsApp" required errors={errors} hint="With country code, e.g. +971 56 …" wide>
          {(p) => <input {...p} type="tel" autoComplete="tel" maxLength={30} />}
        </Field>
      </Fieldset>

      {!general && (
        <Fieldset legend="Vessel & port call" n="02">
          <Field name="vessel_name" label="Vessel name" required errors={errors}>
            {(p) => <input {...p} defaultValue={clip(params.get("vessel"))} maxLength={120} minLength={2} autoComplete="off" />}
          </Field>
          <Field name="imo_number" label="IMO number" errors={errors} hint="7 digits">
            {(p) => <input {...p} defaultValue={clip(params.get("imo"), 10)} inputMode="numeric" maxLength={10} autoComplete="off" placeholder="IMO 9xxxxxx" />}
          </Field>
          <Field name="port_of_call" label="Port of call" required errors={errors}>
            {(p) => <input {...p} defaultValue={clip(params.get("port"))} maxLength={120} minLength={2} autoComplete="off" />}
          </Field>
          <Field name="eta" label="ETA" errors={errors}>
            {(p) => <input {...p} type="date" />}
          </Field>
          <div className="sm:col-span-2">
            <fieldset aria-describedby={errors.urgency ? "urgency-error" : undefined}>
              <legend className="label">
                Urgency <span className="text-ink">*</span>
              </legend>
              <div className="grid gap-3 sm:grid-cols-2">
                {options.urgencies.map((u) => (
                  <label
                    key={u.value}
                    className="flex cursor-pointer items-center gap-3 border border-line-strong p-3.5 has-[:checked]:border-navy has-[:checked]:bg-mist has-[:focus-visible]:outline-2 has-[:focus-visible]:outline-signal"
                  >
                    <input type="radio" name="urgency" value={u.value} defaultChecked={u.value === urgency} required className="size-4 accent-navy" />
                    <span className="font-semibold text-navy">{u.label}</span>
                    {u.value === "urgent_port_call" && <span className="ml-auto size-2 bg-signal" aria-hidden />}
                  </label>
                ))}
              </div>
              {errors.urgency && (
                <p id="urgency-error" className="mt-1.5 text-[13px] text-red-700">
                  {errors.urgency}
                </p>
              )}
            </fieldset>
          </div>
        </Fieldset>
      )}

      <Fieldset legend={general ? "Enquiry" : "Requirement"} n={general ? "02" : "03"}>
        <Field name="category" label="Category" required errors={errors}>
          {(p) => (
            <select {...p} defaultValue={category}>
              <option value="" disabled>
                Select category
              </option>
              {options.categories.map((c) => (
                <option key={c}>{c}</option>
              ))}
            </select>
          )}
        </Field>
        <Field name="service" label="Service (optional)" errors={errors}>
          {(p) => (
            <select {...p} defaultValue={service?.slug ?? ""}>
              <option value="">Not specified</option>
              {groupServices(options.services).map(([group, items]) => (
                <optgroup key={group} label={group}>
                  {items.map((s) => (
                    <option key={s.slug} value={s.slug}>
                      {s.name}
                    </option>
                  ))}
                </optgroup>
              ))}
            </select>
          )}
        </Field>

        {general && cart.length > 0 && (
          <p className="border-l-4 border-signal bg-mist px-3 py-2.5 text-sm text-slate sm:col-span-2">
            Your {cart.length} catalog item{cart.length === 1 ? " is" : "s are"} kept for later — items are only sent with a vessel RFQ.
          </p>
        )}

        {!general && cart.length > 0 && (
          <div className="sm:col-span-2">
            <p className="label">Catalog items in this RFQ</p>
            <ul className="divide-y divide-line border border-line">
              {cart.map((item) => (
                <li key={item.slug} className="flex items-center gap-3 px-3 py-2.5">
                  <span className="min-w-0 flex-1 text-sm font-medium text-navy">{item.name}</span>
                  <label className="sr-only" htmlFor={`qty-${item.slug}`}>
                    Quantity for {item.name}
                  </label>
                  <input
                    id={`qty-${item.slug}`}
                    type="number"
                    min={1}
                    max={100000}
                    value={item.qty}
                    onChange={(e) => setCartQty(item.slug, Number(e.target.value))}
                    className="field w-20 px-2 py-1.5 text-right tabular-nums"
                  />
                  <span className="w-8 text-xs text-steel">{item.unit}</span>
                  <button type="button" onClick={() => removeFromCart(item.slug)} className="p-1.5 text-steel hover:text-navy" aria-label={`Remove ${item.name}`}>
                    <CloseIcon size={16} />
                  </button>
                </li>
              ))}
            </ul>
            {errors.items && <p className="mt-1.5 text-[13px] text-red-700">{errors.items}</p>}
          </div>
        )}

        <Field
          name="message"
          label={general ? "Message" : "Scope / message"}
          required
          errors={errors}
          wide
          hint={general ? "How can we help? Include any reference numbers or documents you mention." : "Fault symptoms, system make & model, part numbers, quantities, attendance window."}
        >
          {(p) => <textarea {...p} rows={6} minLength={10} maxLength={5000} />}
        </Field>

        {!general && (
          <div className="sm:col-span-2">
            <label htmlFor="rfq-attachment" className="label">
              Requisition / BOM file (optional)
            </label>
            <label
              htmlFor="rfq-attachment"
              className={`flex cursor-pointer items-center gap-4 border border-dashed p-4 hover:border-navy has-[:focus-visible]:outline-2 has-[:focus-visible]:outline-signal ${
                errors.attachment ? "border-red-600" : "border-line-strong"
              }`}
            >
              <span className="flex size-10 shrink-0 items-center justify-center bg-mist text-navy">
                <FileIcon size={20} />
              </span>
              <span className="min-w-0 flex-1 text-sm">
                <span className="block truncate font-semibold text-navy">{fileName ?? "Choose file"}</span>
                <span className="text-steel">
                  {options.attachment.extensions.map((x) => x.toUpperCase()).join(", ")} · max {Math.round(options.attachment.max_kb / 1024)} MB
                </span>
              </span>
              <input
                id="rfq-attachment"
                name="attachment"
                type="file"
                accept={options.attachment.extensions.map((x) => `.${x}`).join(",")}
                className="sr-only"
                aria-invalid={errors.attachment ? true : undefined}
                aria-describedby={errors.attachment ? "attachment-error" : undefined}
                onChange={(e) => {
                  const f = e.target.files?.[0];
                  if (f && f.size > options.attachment.max_kb * 1024) {
                    setErrors((er) => ({ ...er, attachment: `File is larger than ${Math.round(options.attachment.max_kb / 1024)} MB.` }));
                    e.target.value = "";
                    setFileName(null);
                    return;
                  }
                  setErrors((er) => Object.fromEntries(Object.entries(er).filter(([k]) => k !== "attachment")));
                  setFileName(f?.name ?? null);
                }}
              />
            </label>
            {errors.attachment && (
              <p id="attachment-error" className="mt-1.5 text-[13px] text-red-700">
                {errors.attachment}
              </p>
            )}
          </div>
        )}
      </Fieldset>

      <div className="flex flex-col gap-4 border-t border-line bg-mist p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">
        <div className="text-[13px] text-steel" id="rfq-required-note">
          <span className="text-ink">*</span> Required. Details are used only to respond to this {kind}.
          {formError && (
            <p role="alert" className="mt-2 text-sm font-semibold text-red-700">
              {formError}{" "}
              {fallbackWhatsapp && (
                <a href={fallbackWhatsapp} target="_blank" rel="noopener noreferrer" className="link">
                  Open WhatsApp
                </a>
              )}
            </p>
          )}
        </div>
        <button type="submit" disabled={submitting} className="btn btn-signal shrink-0">
          {submitting ? "Sending…" : general ? "Send enquiry" : "Send RFQ"}
        </button>
      </div>
    </form>
  );
}

function Fieldset({ legend, n, children }: { legend: string; n: string; children: ReactNode }) {
  return (
    <fieldset className="border-b border-line p-5 sm:p-6">
      <legend className="sr-only">{legend}</legend>
      <p aria-hidden className="mb-5 flex items-center gap-3 font-display text-sm font-semibold tracking-[0.14em] text-navy uppercase">
        <span className="text-ink tabular-nums">{n}</span>
        {legend}
      </p>
      <div className="grid gap-5 sm:grid-cols-2">{children}</div>
    </fieldset>
  );
}

type ControlProps = {
  id: string;
  name: string;
  required?: boolean;
  className: string;
  "aria-invalid"?: boolean;
  "aria-describedby"?: string;
};

function Field({
  name,
  label,
  required = false,
  hint,
  wide = false,
  errors,
  children,
}: {
  name: string;
  label: string;
  required?: boolean;
  hint?: string;
  wide?: boolean;
  errors: Errors;
  children: (props: ControlProps) => ReactNode;
}) {
  const id = useId();
  const error = errors[name];
  const describedBy = [hint ? `${id}-hint` : null, error ? `${id}-error` : null].filter(Boolean).join(" ") || undefined;

  return (
    <div className={wide ? "sm:col-span-2" : undefined}>
      <label htmlFor={id} className="label">
        {label} {required && <span className="text-ink">*</span>}
      </label>
      {children({ id, name, required, className: "field", "aria-invalid": error ? true : undefined, "aria-describedby": describedBy })}
      {hint && (
        <p id={`${id}-hint`} className="mt-1.5 text-[13px] text-steel">
          {hint}
        </p>
      )}
      {error && (
        <p id={`${id}-error`} className="mt-1.5 text-[13px] text-red-700">
          {error}
        </p>
      )}
    </div>
  );
}

export function RfqFormFallback({ phoneHref, phoneDisplay, email }: { phoneHref: string; phoneDisplay: string; email: string }) {
  return (
    <div className="flex min-h-[48rem] flex-col items-start border border-line-strong bg-white p-6 sm:p-8">
      <p className="font-display text-lg font-semibold text-navy">Loading the RFQ form…</p>
      <p className="mt-2 text-sm text-steel">
        If it does not load, call{" "}
        <a href={phoneHref} className="link">
          {phoneDisplay}
        </a>{" "}
        or email{" "}
        <a href={`mailto:${email}`} className="link">
          {email}
        </a>
        .
      </p>
    </div>
  );
}
