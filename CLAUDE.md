# CLAUDE.md — HMX Marine CMS & Vessel RFQ CRM

## 1. Project Overview
- **Client:** Humaex Shipping Services LLC (**HMX Marine** — `hmxmarine.com`)
- **Domain:** Marine Electricals & Automation, Pre-AMSA/USCG/PSC/ISM Vessel Inspection & Survey, Marine Spare Parts & Ship Stores (UAE & Global Ports).
- **Primary Contact Data (Seed Defaults):**
  - Email: `Info@hmxmarine.com`
  - Phone / WhatsApp: `971568177357` (`+971-56 81 77 357`)
  - Service Methodology: `01. Assessment` → `02. Planning` → `03. Repairing` → `04. Testing`
- **Repository Structure:**
  - `/backend` — Laravel 13 Headless CMS, Admin Panel (`/admin`), Vessel RFQ CRM & Versioned REST API (`/api/v1`)
  - `/frontend` — Next.js (App Router) + TypeScript + Tailwind CSS public 6-page application
  - `/docs/brand-assets` — Source brochure PDF and official HMX Marine logo

---

## 2. Tech Stack & Runtime Versions
- **Backend:** PHP 8.3+, Laravel 13 (`PreventRequestForgery` middleware, native PHP Attributes, JSON:API / API Resources), MySQL 8.4
- **Frontend:** Next.js (App Router), React Server Components (RSC), TypeScript (strict mode), Tailwind CSS
- **Fonts (`next/font/google`):** `Barlow` (headings, weights 600/700) + `Inter` (body & technical spec tables, weights 400/500/600) with `display: 'swap'`

---

## 3. UI & Design Rules (Zero AI Clichés)
- **Strict Aesthetic:** Industrial maritime engineering precision. Clean architectural grids, sharp borders, structured technical tables, and high-contrast readability.
- **Color Palette (Semantic Tailwind Tokens)** — navy structure from the brochure, accent from the HMX logo:
  - Primary Navy: `#0B1F3A` (deep variant `#07162A`)
  - Slate Surface / Secondary: `#1E293B`
  - Steel Gray (Muted Text / Borders): `#64748B` on light (AA 4.76:1); `#94A3B8` for muted text on navy
  - Crisp White / Light Surface: `#FFFFFF` / `#F8FAFC`; hairlines `#E2E8F0` / `#CBD5E1`
  - HMX Signal Orange (logo orange — accents & urgent port CTAs): `#ED9936`
  - Orange Ink (orange *text/links on white*): `#9A5208` (5.86:1)
  - HMX Hull Green (logo green): `#0A4222` — logo and "compliance / verified" marks on **light** surfaces only
- **Contrast rules (WCAG AA, measured):** orange buttons use **navy text** (7.24:1) — never white on orange (2.28:1). Never put Hull Green on navy (1.43:1).
- **Logo:** `docs/brand-assets/hmx-marine-logo.png` (transparent, native colours — white header) and `hmx-marine-logo-reversed.png` (white lettering — navy footer/dark bands). Source: `hmx-marine-logo.jpeg`.
- **Brochure:** `docs/brand-assets/HMX_Marine_Shipbuilding_Brochure_Updated.pdf` covers **Newbuild** electrical & automation. Its photos are marked "Illustrative imagery" — do not present them as HMX project photos.
- **Forbidden Patterns:**
  - NO neon/purple gradients, floating decorative blobs, heavy glassmorphism, or generic stock-template hero layouts.
  - NO robotic AI copy (*"elevate your journey"*, *"delve into"*, *"seamless synergy"*, *"cutting-edge solutions"*). Use authentic maritime engineering terminology (e.g., *VAMS, ICCP, MGPS, ODME MEPC 108, Pre-AMSA/USCG, Switchboard Retrofit, Port State Control*).

---

## 4. Exact 6-Page Public Architecture (`/frontend`)
Every page must render via React Server Components + Incremental Static Regeneration (ISR), pulling live content, photos, and SEO metadata from `/api/v1`:
1. `/` (**Home**) — Hero banner (dynamic photo), 24/7 Urgent Port Call CTA, 3 Core Divisions, 4-Step Execution Workflow, Regulatory Compliance Strip (`AMSA`, `USCG`, `Paris MoU`, `PSC`, `ISM`), Featured Services/Equipment, Quick RFQ bar.
2. `/about` (**About Us**) — Objective, Vision, Mission, Chief Engineers & Master Mariners leadership, Quality Assurance standards, uploaded facility/onboard photo gallery.
3. `/electrical-automation` (**Marine Electrical & Automation**) — two tracks (`services.track`):
   - **Vessels in Service:** Wheel House, Engine Room, Cargo Control Room, Main/Emergency Switchboards, VAMS, ICCP, MGPS, Transmitter Calibration, with photo galleries and per-service RFQ triggers.
   - **Newbuild Projects** (from the brochure, for shipyards / owners / naval architects): Engineering & Design, Power & Distribution, Integrated Automation (IAS/AMS/PMS), Instrumentation & Fluid Systems, Bridge/Safety/Networks, Procurement & Installation, Commissioning & Handover, optional AI CCTV Fire Monitoring; newbuild brief CTA + brochure PDF download. Stays inside this page — the site remains exactly 6 pages.
4. `/vessel-inspection` (**Vessel Inspection & Survey**) — Pre-AMSA, Pre-USCG, Safety/ISM Surveys, Machinery Troubleshooting Reports, downloadable inspection checklist PDF, urgent survey booking CTA.
5. `/spare-parts-stores` (**Spare Parts & Ship Stores**) — Filterable catalog (Engine Parts, Electrical, Navigation, Safety/FFE/LFA, Ship Stores) with photos, specs, datasheets, and 1-click **"Add to RFQ / WhatsApp"** per item.
6. `/contact` (**Contact & 24/7 Port Desk**) — Maritime RFQ Form (with Vessel Name, IMO Number, Port of Call, ETA, Urgency, Requisition file upload), office details, and instant WhatsApp trigger.

---

## 5. Core CMS & Maritime CRM Modules (`/backend`)
1. **Dynamic Photo & Media Uploader:**
   - Single hero image + drag-and-drop multi-photo galleries per page, service, and catalog item.
   - Server-side validation (allowlist + magic-byte MIME check), EXIF stripping, responsive resizing, and automatic **WebP** conversion.
   - Manage `alt` text, `caption`, and `sort_order`.
2. **Global Floating Quick WhatsApp Widget:**
   - Rendered bottom-right across all 6 pages with zero CLS.
   - Controlled via CMS `global_settings`: `whatsapp_enabled`, `whatsapp_phone_number` (default `971568177357`), `whatsapp_default_message`, `whatsapp_button_label`.
   - Opens `https://wa.me/{whatsapp_phone_number}?text={encoded_message}` in a new tab (`rel="noopener noreferrer"`).
3. **Vessel & Port-Call RFQ CRM (`/admin/inquiries`):**
   - Captures: Contact Name, Role (`Superintendent` | `Chief Engineer` | `Ship Owner` | `Vessel Agent`), Company, Email, Phone/WhatsApp, **Vessel Name**, **IMO Number**, **Port of Call**, **ETA**, **Urgency** (`Standard` | `24/7 Urgent Port Call`), Category, Message, and optional BOM/Requisition file (`pdf, xlsx, docx`).
   - **7-Stage Status Pipeline:** `New RFQ` → `Engineer Assigned` → `Assessment / Survey` → `Quotation Sent` → `PO Confirmed` → `Completed` → `Closed`.
   - **Notifications:**
     - Laravel Queue jobs dispatch instant confirmation email (with Ticket ID `HMX-YYYY-XXXX`) to client and alert email to `Info@hmxmarine.com`.
     - Client post-submit screen + Admin Inquiry Detail include 1-click **WhatsApp pre-filled dispatch links** (`wa.me`) and optional Status Update email triggers + internal audit trail.

---

## 6. SEO, Performance & Security Standards
- **Technical SEO (Google Indexing):**
  - Dynamic `generateMetadata()` on all routes from Laravel SEO fields (`meta_title`, `meta_description`, `canonical_url`, `og_image`, `robots_index`).
  - Dynamic `app/sitemap.ts` and `app/robots.ts`.
  - JSON-LD Structured Data (`Organization`, `Service`, `Product`, `BreadcrumbList`).
  - Strict single `<h1>` per page, semantic HTML5 landmarks, and `next/image` with `priority` on LCP hero images.
- **On-Demand Cache Revalidation:**
  - Laravel fires an HMAC-signed webhook (`POST /api/revalidate`) to Next.js whenever CMS pages, photos, catalog items, or Global Settings (including WhatsApp number) are saved.
- **Security Hardening (OWASP Top 10):**
  - Laravel 13 `PreventRequestForgery` middleware (do NOT reference deprecated `VerifyCsrfToken`).
  - Rate-limited `/admin/login` and `/api/v1/inquiries` + hidden honeypot anti-spam field.
  - Sanitize all rich-text CMS HTML with `HTMLPurifier` before saving.
  - Eloquent parameterized queries only; strict CORS locked to Next.js domain; `CSP`, `X-Frame-Options: DENY`, and `X-Content-Type-Options: nosniff` headers enabled.

---

## 7. Coding Conventions & Workflow Commands
- **Backend Conventions:** Thin controllers, `FormRequest` validation classes, Service classes (`app/Services/MediaService.php`, `app/Services/InquiryNotificationService.php`, `app/Services/NextRevalidationService.php`), API Resources, and strict PHP 8.3+ return types. Do NOT instantiate models inside Eloquent `boot()` methods (throws `LogicException` in Laravel 13).
- **Frontend Conventions:** Server Components by default; isolate `'use client'` strictly to interactive islands (nav drawer, catalog filters, lightbox, RFQ form, floating WhatsApp widget).
- **Common Commands:**
  - Backend: `php artisan migrate --seed` | `php artisan queue:work` | `php artisan test`
  - Frontend: `npm run dev` | `npm run build` | `npm run lint`
- **Local environment:** MySQL in `portfolio_mysql` (root `docker-compose.yml`) on **127.0.0.1:3310** — dev DB `hmx_marine`, test DB `hmx_marine_test` (phpunit.xml). Backend dev server: `php artisan serve --port=8001`. Admin assets: `npm run build` in `/backend` (Tailwind v4 via Vite; CSP allows same-origin scripts/styles only — no inline `<script>`/`style=` in admin views).
- **Before Finishing Any Task:** Verify zero TypeScript/PHP errors, confirm image paths resolve cleanly, ensure no placeholder copy remains, and verify responsive layout on mobile and desktop viewports.

---

## 8. Backend ↔ Frontend Contracts (implemented in Phase 2)
- **API (`/api/v1`, JSON, rate-limited):** `GET site` (public settings incl. WhatsApp widget, navigation, divisions, compliance) · `GET pages/{slug}` → `{data, related}` (everything one page needs) · `GET services[?track=in_service|newbuild]` · `GET services/{slug}` · `GET catalog/categories` · `GET catalog/products[?category=&q=&featured=1]` · `GET catalog/products/{slug}` · `GET sitemap` · `GET rfq/options` · `POST inquiries` (multipart; `throttle:rfq` 3/min + 20/day per IP).
- **RFQ form must send:** hidden honeypot `company_website` (empty) and `rendered_at` (ms timestamp when the form rendered; < 2.5 s ⇒ rejected). Catalog cart as `items[n][product]=<slug>` + `items[n][qty]`. Response: `ticket_id`, `whatsapp_url` (pre-filled for the post-submit screen).
- **Cache tags (Next `fetch(..., { next: { tags } })`):** `settings`, `pages`, `page:{slug}`, `divisions`, `services`, `service:{slug}`, `catalog`, `product:{slug}`, `compliance`, `workflow`, `media`. Tag each fetch with every tag whose data it embeds (e.g. home = `page:home`, `divisions`, `services`, `catalog`, `workflow`, `compliance`, `media`).
- **Revalidation webhook:** Laravel `POST {NEXT_REVALIDATE_URL}` body `{"tags":[...]}` with headers `X-HMX-Timestamp` (unix s) and `X-HMX-Signature` = hex HMAC-SHA256(`NEXT_REVALIDATE_SECRET`, `"{timestamp}.{rawBody}"`). Next must verify with constant-time compare and reject timestamps older than 5 minutes.
- **Media:** images arrive as `{url, alt, width, height, srcset:[{width,url}]}` (WebP 480/960/1600/2400); documents as `{url, title, mime_type, size_bytes}`. Page downloads (brochure / inspection checklist) are `data.documents` of the page.
