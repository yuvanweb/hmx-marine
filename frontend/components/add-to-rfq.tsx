"use client";

import Link from "next/link";
import { addToCart, removeFromCart, useRfqCart } from "@/lib/rfq-cart";
import { CheckIcon, PlusIcon } from "./icons";

export function AddToRfqButton({ slug, name, unit, className = "" }: { slug: string; name: string; unit: string | null; className?: string }) {
  const cart = useRfqCart();
  const inCart = cart.some((i) => i.slug === slug);

  return (
    <button
      type="button"
      aria-pressed={inCart}
      onClick={() => (inCart ? removeFromCart(slug) : addToCart({ slug, name, unit }))}
      className={`btn px-3.5 text-sm ${inCart ? "border-hull bg-white text-hull hover:border-navy" : "btn-navy"} ${className}`}
    >
      {inCart ? <CheckIcon size={16} /> : <PlusIcon size={16} />}
      {inCart ? "In RFQ" : "Add to RFQ"}
    </button>
  );
}

/** Compact "RFQ list (n) → send" link; hidden when the cart is empty. */
export function RfqCartLink({ className = "" }: { className?: string }) {
  const cart = useRfqCart();
  if (cart.length === 0) return null;

  return (
    <Link href="/contact?category=Marine+Spare+Parts#rfq" className={`btn btn-signal ${className}`}>
      Send RFQ list
      <span className="flex h-6 min-w-6 items-center justify-center bg-navy px-1.5 text-xs text-white tabular-nums">{cart.length}</span>
    </Link>
  );
}
