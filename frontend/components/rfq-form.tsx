"use client";

import { useSearchParams } from "next/navigation";
import { useEffect, useId, useRef, useState, type FormEvent, type ReactNode } from "react";
import { EXCLUDED_SERVICE_SLUGS } from "@/lib/content";
import type { RfqOptions } from "@/lib/types";
import { CheckIcon, WhatsAppIcon } from "./icons";

const API = (process.env.NEXT_PUBLIC_HMX_API_URL ?? "http://localhost:8001/api/v1").replace(/\/$/, "");

type Errors = Record<string, string>;
type Success = { ticket_id: string; kind?: string; status: string; urgency: string; vessel_name: string | null; port_of_call: string | null; whatsapp_url: string };

const DIVISION_CATEGORY: Record<string, string> = {
  "Marine Electricals & Automation": "Marine Electrical & Automation",
  "Vessel Inspection & Survey": "Vessel Inspection & Survey",
  "Marine Spare Parts & Ship Stores": "Marine Spare Parts",
};

function groupServices(services: RfqOptions["services"]): [string, RfqOptions["services"]][] {
  const groups = new Map<string, RfqOptions["services"]>();
  for (const s of services) {
    if (EXCLUDED_SERVICE_SLUGS.has(s.slug)) continue;
    const key =
      s.track === "newbuild"
        ? "Newbuild projects"
        : s.division === "Logistics & Transportation in the UAE"
          ? "Road Transportation"
          : s.division;
    groups.set(key, [...(groups.get(key) ?? []), s]);
  }
  return [...groups.entries()];
}

export function RfqForm({ options, fallbackWhatsapp }: { options: RfqOptions; fallbackWhatsapp: string | null }) {
  const params = useSearchParams();
  const formRef = useRef<HTMLFormElement>(null);
  const resultRef = useRef<HTMLHeadingElement>(null);
  const renderedAt = useRef(0);
  const [errors, setErrors] = useState<Errors>({});
  const [formError, setFormError] = useState<string | null>(null);
  const [submitting, setSubmitting] = useState(false);
  const [success, setSuccess] = useState<Success | null>(null);
  const kind = "enquiry";

  // Prefill from links such as /contact?service=…&category=…
  const serviceParam = params.get("service") ?? "";
  const service = options.services.find((s) => s.slug === serviceParam);
  const categoryParam = params.get("category") ?? "";
  const category = options.categories.includes(categoryParam)
    ? categoryParam
    : service
      ? service.track === "newbuild"
        ? "Newbuild Electrical & Automation"
        : (DIVISION_CATEGORY[service.division] ?? "")
      : "";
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
    data.set("role", "other");
    if (data.get("service") === "") data.delete("service");

    setSubmitting(true);
    try {
      const res = await fetch(`${API}/inquiries`, { method: "POST", body: data, headers: { Accept: "application/json" } });
      const json = await res.json().catch(() => ({}));

      if (res.status === 201 && json?.data?.ticket_id) {
        setSuccess(json.data as Success);
        form.reset();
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
        <Field name="company" label="Company" required errors={errors}>
          {(p) => <input {...p} autoComplete="organization" maxLength={150} />}
        </Field>
        <Field name="email" label="Email" required errors={errors}>
          {(p) => <input {...p} type="email" autoComplete="email" maxLength={190} />}
        </Field>
        <Field name="phone" label="Phone / WhatsApp" required errors={errors} hint="With country code, e.g. +971 56 …">
          {(p) => <input {...p} type="tel" autoComplete="tel" maxLength={30} />}
        </Field>
      </Fieldset>

      <Fieldset legend="Enquiry" n="02">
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

        <Field
          name="message"
          label="Message"
          required
          errors={errors}
          wide
          hint="How can we help? Include any reference numbers or project details."
        >
          {(p) => <textarea {...p} rows={6} minLength={10} maxLength={5000} />}
        </Field>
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
          {submitting ? "Sending…" : "Send enquiry"}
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
