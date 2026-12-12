import type { ImageMedia } from "./types";

/** Builds the `?hmxw=` src understood by lib/image-loader.ts (largest variant + available widths). */
export function cmsSrc(image: ImageMedia): string {
  const widths = image.srcset.map((s) => s.width).filter((w) => w > 0);
  if (widths.length === 0) return image.url;
  const largest = image.srcset.reduce((a, b) => (b.width > a.width ? b : a));
  return `${largest.url}?hmxw=${widths.sort((a, b) => a - b).join(",")}`;
}
