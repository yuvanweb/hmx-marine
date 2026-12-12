"use client";

import { useEffect, useSyncExternalStore } from "react";

/** Catalog items collected for an RFQ — persisted in localStorage, synced across tabs. */
export type CartItem = { slug: string; name: string; qty: number; unit: string | null };

const KEY = "hmx-rfq-cart";
const MAX_ITEMS = 50;
const EMPTY: CartItem[] = [];
const listeners = new Set<() => void>();

let cacheRaw: string | null = null;
let cacheItems: CartItem[] = EMPTY;

/**
 * React 19 validates that getSnapshot() agrees with getServerSnapshot() during hydration.
 * Keep this false until the first useEffect fires (post-hydration), so getSnapshot returns
 * EMPTY during both SSR and hydration — matching the server snapshot exactly.
 */
let hydrated = false;

function read(): CartItem[] {
  if (!hydrated) return EMPTY;
  let raw: string | null = null;
  try {
    raw = window.localStorage.getItem(KEY);
  } catch {
    return EMPTY;
  }
  if (raw === cacheRaw) return cacheItems;

  cacheRaw = raw;
  try {
    const parsed: unknown = raw ? JSON.parse(raw) : [];
    cacheItems = Array.isArray(parsed)
      ? parsed
          .filter((i): i is CartItem => !!i && typeof i.slug === "string" && typeof i.name === "string")
          .map((i) => ({ slug: i.slug, name: i.name, unit: typeof i.unit === "string" ? i.unit : null, qty: clampQty(i.qty) }))
          .slice(0, MAX_ITEMS)
      : EMPTY;
  } catch {
    cacheItems = EMPTY;
  }
  return cacheItems;
}

function write(items: CartItem[]) {
  try {
    window.localStorage.setItem(KEY, JSON.stringify(items.slice(0, MAX_ITEMS)));
  } catch {
    /* storage full or disabled — cart stays in-memory for this render only */
  }
  listeners.forEach((l) => l());
}

function clampQty(n: unknown): number {
  const q = Math.floor(Number(n));
  return Number.isFinite(q) ? Math.min(Math.max(q, 1), 100000) : 1;
}

function subscribe(listener: () => void) {
  listeners.add(listener);
  const onStorage = (e: StorageEvent) => {
    if (e.key === KEY) listener();
  };
  window.addEventListener("storage", onStorage);
  return () => {
    listeners.delete(listener);
    window.removeEventListener("storage", onStorage);
  };
}

export function useRfqCart(): CartItem[] {
  useEffect(() => {
    if (!hydrated) {
      hydrated = true;
      listeners.forEach((l) => l()); // Re-render all subscribers with real localStorage data
    }
  }, []);
  return useSyncExternalStore(subscribe, read, () => EMPTY);
}

export function addToCart(item: Omit<CartItem, "qty">, qty = 1) {
  const items = read();
  if (items.some((i) => i.slug === item.slug)) return;
  write([...items, { ...item, qty: clampQty(qty) }]);
}

export function setCartQty(slug: string, qty: number) {
  write(read().map((i) => (i.slug === slug ? { ...i, qty: clampQty(qty) } : i)));
}

export function removeFromCart(slug: string) {
  write(read().filter((i) => i.slug !== slug));
}

export function clearCart() {
  write([]);
}
