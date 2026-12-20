/** Shapes returned by the Laravel `/api/v1` endpoints (see CLAUDE.md §8). */

export interface ImageMedia {
  id: number;
  kind: "image";
  collection: string;
  url: string;
  alt: string;
  caption: string | null;
  width: number | null;
  height: number | null;
  srcset: { width: number; url: string }[];
}

export interface DocumentMedia {
  id: number;
  kind: "document";
  collection: string;
  url: string;
  alt: string;
  caption: string | null;
  title: string;
  mime_type: string;
  size_bytes: number;
}

export interface Seo {
  meta_title: string | null;
  meta_description: string | null;
  canonical_url?: string | null;
  robots_index?: boolean;
  og_image?: string | null;
}

export interface Settings {
  company_name: string;
  company_brand: string;
  company_email: string;
  company_phone: string;
  company_phone_display: string;
  office_location: string;
  service_area: string;
  port_desk_hours: string;
  website_url?: string | null;
  blog_enabled?: boolean;
  show_top_bar?: boolean;
  show_port_clock?: boolean;
  show_quick_rfq?: boolean;
  header_cta_enabled?: boolean;
  header_cta_label?: string;
  whatsapp_enabled: boolean;
  whatsapp_phone_number: string;
  whatsapp_default_message: string;
  whatsapp_button_label: string;
  site_url: string;
  site_name: string;
  default_meta_description: string;
  theme_primary_navy?: string | null;
  theme_accent_orange?: string | null;
  theme_hull_green?: string | null;
}

export interface NavItem {
  slug: string;
  path: string;
  label: string;
}

export interface Compliance {
  code: string;
  name: string;
  description: string | null;
}

export interface WorkflowStep {
  number: string;
  title: string;
  description: string | null;
}

export interface ScopeItem {
  title: string | null;
  text: string | null;
}

export type Track = "in_service" | "ai" | "logistics" | "newbuild";

export interface Service {
  slug: string;
  name: string;
  headline: string | null;
  track: Track;
  system_group: string | null;
  summary: string | null;
  body: string | null;
  scope: ScopeItem[];
  standards: string[];
  is_featured: boolean;
  division?: { slug: string; code: string; name: string; page_slug: string };
  hero: ImageMedia | null;
  gallery?: ImageMedia[];
  seo: Seo;
  updated_at: string | null;
}

export interface Division {
  slug: string;
  code: string;
  name: string;
  tagline: string | null;
  summary: string | null;
  page_slug: string;
  hero: ImageMedia | null;
  services?: Service[];
}

export interface Spec {
  label: string;
  value: string;
}

export interface Product {
  slug: string;
  name: string;
  part_number: string | null;
  manufacturer: string | null;
  summary: string | null;
  description: string | null;
  specs: Spec[];
  unit: string | null;
  is_featured: boolean;
  category?: { slug: string; name: string };
  hero: ImageMedia | null;
  gallery?: ImageMedia[];
  datasheets?: DocumentMedia[];
  seo: Seo;
  updated_at: string | null;
}

export interface ProductCategory {
  slug: string;
  name: string;
  description: string | null;
  product_count: number;
}

export interface Option {
  value: string;
  label: string;
}

export interface RfqOptions {
  roles: Option[];
  urgencies: Option[];
  categories: string[];
  services: { slug: string; name: string; division: string; track: Track }[];
  attachment: { extensions: string[]; max_kb: number };
  honeypot_field: string;
}

/** Page sections are free-form CMS JSON; components read them defensively. */
export type Sections = Record<string, Record<string, unknown>>;

export interface Page {
  slug: string;
  path: string;
  nav_label: string;
  eyebrow: string | null;
  title: string;
  lead: string | null;
  body: string | null;
  sections: Sections;
  hero: ImageMedia | null;
  /** Decorative CMS backgrounds: [0] header band, [1] call-to-action band, [2] feature band. */
  backgrounds?: ImageMedia[];
  gallery: ImageMedia[];
  documents: DocumentMedia[];
  section_images?: Record<string, ImageMedia>;
  seo: Seo;
  updated_at: string | null;
}

export interface Office {
  id: number;
  slug: string;
  name: string;
  entity_name: string | null;
  city: string;
  country: string;
  address: string;
  is_head_office: boolean;
  sort_order: number;
}

export interface SiteData {
  settings: Settings;
  navigation: NavItem[];
  divisions: Pick<Division, "slug" | "code" | "name" | "page_slug">[];
  offices?: Office[];
  compliance: Compliance[];
}

export interface BlogPost {
  id: number;
  slug: string;
  title: string;
  category: string | null;
  excerpt: string | null;
  body: string | null;
  author_name: string | null;
  reading_minutes: number;
  is_featured: boolean;
  published_at: string | null;
  hero: ImageMedia | null;
  gallery?: ImageMedia[];
  seo: Seo;
  updated_at: string | null;
}

export interface PageRelated {
  divisions?: Division[];
  division?: Division;
  offices?: Office[];
  posts?: BlogPost[];
  workflow?: WorkflowStep[];
  compliance?: Compliance[];
  featured_services?: Service[];
  featured_products?: Product[];
  tracks?: Record<Track, string>;
  categories?: ProductCategory[];
  products?: Product[];
  rfq?: RfqOptions;
}

export interface PagePayload {
  data: Page;
  related: PageRelated;
}

export interface SitemapData {
  pages: { path: string; updated_at: string | null }[];
  catalog_updated_at: string | null;
  services_updated_at: string | null;
}
