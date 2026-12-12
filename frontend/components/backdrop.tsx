import type { ImageMedia } from "@/lib/types";
import { CmsImage } from "./cms-image";

type Tone = "hero" | "band" | "solid";

const OVERLAY: Record<Tone, string> = {
  // Text sits on the left: keep it near-solid there, let the photo show to the right.
  hero: "bg-navy/88 lg:bg-transparent lg:bg-[linear-gradient(90deg,#0B1F3A_0%,rgb(11_31_58/0.93)_42%,rgb(11_31_58/0.62)_100%)]",
  band: "bg-[linear-gradient(90deg,rgb(7_22_42/0.95)_0%,rgb(7_22_42/0.86)_55%,rgb(7_22_42/0.7)_100%)]",
  solid: "bg-navy-deep/90",
};

/**
 * Full-bleed decorative CMS background under a navy overlay (white text stays ≥ AA).
 * Renders nothing when the slot is empty, so bands fall back to the plain navy grid.
 */
export function Backdrop({ image, tone = "band", preload = false, position = "object-center" }: { image?: ImageMedia | null; tone?: Tone; preload?: boolean; position?: string }) {
  if (!image) return null;

  return (
    <div aria-hidden className="pointer-events-none absolute inset-0 overflow-hidden">
      <CmsImage image={image} fill decorative preload={preload} sizes="100vw" className={`hmx-drift object-cover ${position} saturate-[0.85]`} />
      <div className={`absolute inset-0 ${OVERLAY[tone]}`} />
      {image.caption && (
        <span className="absolute right-3 bottom-2 z-[1] bg-navy-deep/80 px-1.5 py-0.5 text-[10px] tracking-wider text-white/85 uppercase">{image.caption}</span>
      )}
    </div>
  );
}
