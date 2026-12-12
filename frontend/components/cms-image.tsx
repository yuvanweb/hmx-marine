import Image from "next/image";
import { cmsSrc } from "@/lib/cms-src";
import type { ImageMedia } from "@/lib/types";

type Props = {
  image: ImageMedia;
  sizes: string;
  className?: string;
  /** Set on the LCP hero image only. */
  preload?: boolean;
  /** Fill the positioned parent instead of using intrinsic dimensions. */
  fill?: boolean;
  /** Purely decorative (backgrounds): empty alt so screen readers skip it. */
  decorative?: boolean;
};

export function CmsImage({ image, sizes, className, preload = false, fill = false, decorative = false }: Props) {
  const src = cmsSrc(image);
  const alt = decorative ? "" : (image.alt ?? "");

  if (fill || !image.width || !image.height) {
    return <Image src={src} alt={alt} sizes={sizes} fill className={className} preload={preload} />;
  }

  return (
    <Image src={src} alt={alt} sizes={sizes} width={image.width} height={image.height} className={className} preload={preload} />
  );
}
