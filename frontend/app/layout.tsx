import type { Metadata, Viewport } from "next";
import { Barlow, Inter } from "next/font/google";
import { JsonLd } from "@/components/blocks";
import { SiteFooter } from "@/components/site-footer";
import { SiteHeader } from "@/components/site-header";
import { ScrollReveal } from "@/components/scroll-reveal";
import { WhatsAppFloat } from "@/components/whatsapp-float";
import { getSite } from "@/lib/api";
import { organizationLd } from "@/lib/seo";
import "./globals.css";

const barlow = Barlow({
  variable: "--font-barlow",
  subsets: ["latin"],
  weight: ["600", "700"],
  display: "swap",
});

const inter = Inter({
  variable: "--font-inter",
  subsets: ["latin"],
  weight: ["400", "500", "600"],
  display: "swap",
});

export const metadata: Metadata = {
  metadataBase: new URL(process.env.NEXT_PUBLIC_SITE_URL ?? "https://hmxmarine.com"),
  applicationName: "HMX Marine",
  title: { default: "HMX Marine", template: "%s | HMX Marine" },
  formatDetection: { telephone: false },
};

export const viewport: Viewport = {
  themeColor: "#0B1F3A",
};

export default async function RootLayout({ children }: LayoutProps<"/">) {
  const site = await getSite();

  return (
    <html lang="en" className={`${barlow.variable} ${inter.variable}`}>
      <body className="flex min-h-dvh flex-col" suppressHydrationWarning>
        <SiteHeader site={site} />
        <main id="main" className="flex-1">
          {children}
        </main>
        <SiteFooter site={site} />
        <WhatsAppFloat settings={site.settings} />
        <JsonLd data={organizationLd(site.settings)} />
        <ScrollReveal />
      </body>
    </html>
  );
}
