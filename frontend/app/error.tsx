"use client";

import Link from "next/link";
import { useEffect } from "react";

export default function ErrorPage({ error, reset }: { error: Error & { digest?: string }; reset: () => void }) {
  useEffect(() => {
    console.error(error);
  }, [error]);

  return (
    <section className="bg-mist">
      <div className="wrap py-20 lg:py-28">
        <p className="eyebrow">Temporary fault</p>
        <h1 className="mt-3 text-4xl">This page could not be loaded.</h1>
        <p className="mt-4 max-w-lg text-steel">
          Please retry. For anything urgent, call or WhatsApp the 24/7 port desk on +971-56 81 77 357.
          {error.digest && <span className="mt-2 block text-[13px]">Reference: {error.digest}</span>}
        </p>
        <div className="mt-8 flex flex-wrap gap-3">
          <button type="button" onClick={reset} className="btn btn-navy">
            Retry
          </button>
          <Link href="/" className="btn btn-outline">
            Home
          </Link>
        </div>
      </div>
    </section>
  );
}
