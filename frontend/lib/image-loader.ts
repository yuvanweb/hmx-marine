"use client";

/**
 * next/image loader for CMS media.
 *
 * Laravel stores every photo as `<uuid>-<width>.webp` at several widths. Image
 * components pass the primary URL with `?hmxw=480,960,1600` listing the widths
 * that exist; the loader returns the smallest variant ≥ the requested width.
 * Local/static assets (no `hmxw`) are returned untouched.
 */
export default function hmxImageLoader({ src, width }: { src: string; width: number; quality?: number }): string {
  const q = src.indexOf("?hmxw=");
  if (q === -1) {
    return src;
  }

  const base = src.slice(0, q);
  const widths = src
    .slice(q + 6)
    .split(",")
    .map(Number)
    .filter((n) => Number.isFinite(n) && n > 0)
    .sort((a, b) => a - b);

  if (widths.length === 0) {
    return base;
  }

  const pick = widths.find((w) => w >= width) ?? widths[widths.length - 1];

  return base.replace(/-\d+\.webp$/, `-${pick}.webp`);
}
