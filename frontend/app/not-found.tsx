import type { Metadata } from "next";
import Link from "next/link";
import { ArrowRightIcon } from "@/components/icons";
import { LineDiagram } from "@/components/line-diagram";

export const metadata: Metadata = {
  title: "Page not found",
  robots: { index: false, follow: true },
};

export default function NotFound() {
  return (
    <section className="relative overflow-hidden bg-navy text-white">
      <div aria-hidden className="grid-lines absolute inset-0" />
      <div className="wrap relative grid items-center gap-10 py-20 lg:grid-cols-2 lg:py-28">
        <div>
          <p className="eyebrow-dark">Error 404 · Open circuit</p>
          <h1 className="mt-3 text-4xl text-white sm:text-5xl">This page is not on the drawing.</h1>
          <p className="mt-4 max-w-lg text-steel-light">
            The link may be outdated. Use the main sections below, or send the port desk an RFQ directly.
          </p>
          <div className="mt-8 flex flex-wrap gap-3">
            <Link href="/" className="btn btn-signal">
              Home <ArrowRightIcon size={18} />
            </Link>
            <Link href="/contact" className="btn btn-ghost-dark">
              Contact the port desk
            </Link>
          </div>
        </div>
        <LineDiagram className="hidden max-h-80 w-full lg:block" />
      </div>
    </section>
  );
}
