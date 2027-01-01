import type React from "react";
import type { Metadata, Viewport } from "next";
import Script from "next/script";
import { Barlow, Inter } from "next/font/google";
import { JsonLd } from "@/components/blocks";
import { SiteFooter } from "@/components/site-footer";
import { SiteHeader } from "@/components/site-header";
import { ScrollProgress } from "@/components/scroll-progress";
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

export const dynamic = "force-dynamic";

export const viewport: Viewport = {
  themeColor: "#0A4222",
};

export default async function RootLayout({ children }: LayoutProps<"/">) {
  const site = await getSite();

  const { theme_primary_navy, theme_accent_orange, theme_hull_green } = site.settings;
  const themeVars = {
    ...(theme_primary_navy ? { "--color-navy": theme_primary_navy, "--color-navy-deep": theme_primary_navy } : {}),
    ...(theme_accent_orange ? { "--color-signal": theme_accent_orange } : {}),
    ...(theme_hull_green ? { "--color-hull": theme_hull_green } : {}),
  } as React.CSSProperties;

  return (
    <html lang="en" className={`${barlow.variable} ${inter.variable}`} style={themeVars} suppressHydrationWarning>
      <body className="flex min-h-dvh flex-col" suppressHydrationWarning>
        <Script id="hmx-theme-init" strategy="beforeInteractive">
          {`(function(){try{var t=localStorage.getItem("hmx-theme");var d=t==="dark"||(!t&&window.matchMedia("(prefers-color-scheme: dark)").matches);if(d){document.documentElement.classList.add("dark");document.documentElement.style.colorScheme="dark";}else{document.documentElement.style.colorScheme="light";}}catch(e){}})();`}
        </Script>
        <ScrollProgress />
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
