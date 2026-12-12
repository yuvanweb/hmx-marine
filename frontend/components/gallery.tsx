"use client";

import Image from "next/image";
import { useCallback, useEffect, useRef, useState } from "react";
import type { ImageMedia } from "@/lib/types";
import { cmsSrc } from "@/lib/cms-src";
import { ArrowRightIcon, CloseIcon } from "./icons";

/** Thumbnail grid + keyboard-accessible lightbox built on <dialog>. */
export function Gallery({ images, label, columns = "sm:grid-cols-2 lg:grid-cols-3" }: { images: ImageMedia[]; label: string; columns?: string }) {
  const dialog = useRef<HTMLDialogElement>(null);
  const [index, setIndex] = useState<number | null>(null);

  const open = (i: number) => {
    setIndex(i);
    dialog.current?.showModal();
  };
  const close = useCallback(() => dialog.current?.close(), []);
  const step = useCallback((d: number) => setIndex((i) => (i === null ? i : (i + d + images.length) % images.length)), [images.length]);

  useEffect(() => {
    const el = dialog.current;
    if (!el) return;
    const onKey = (e: KeyboardEvent) => {
      if (e.key === "ArrowRight") step(1);
      if (e.key === "ArrowLeft") step(-1);
    };
    const onClose = () => setIndex(null);
    el.addEventListener("keydown", onKey);
    el.addEventListener("close", onClose);
    return () => {
      el.removeEventListener("keydown", onKey);
      el.removeEventListener("close", onClose);
    };
  }, [step]);

  if (images.length === 0) return null;
  const current = index === null ? null : images[index];

  return (
    <>
      <ul className={`grid gap-3 ${columns}`} aria-label={label}>
        {images.map((img, i) => (
          <li key={img.id}>
            <button
              type="button"
              onClick={() => open(i)}
              className="group relative block aspect-[4/3] w-full overflow-hidden border border-line bg-mist"
              aria-label={`Enlarge photo: ${img.alt || img.caption || `${i + 1} of ${images.length}`}`}
            >
              <Image
                src={cmsSrc(img)}
                alt={img.alt}
                fill
                sizes="(min-width: 1024px) 30vw, (min-width: 640px) 45vw, 92vw"
                className="object-cover transition-transform duration-300 group-hover:scale-[1.03]"
              />
            </button>
            {img.caption && <p className="mt-2 text-[13px] text-steel">{img.caption}</p>}
          </li>
        ))}
      </ul>

      <dialog
        ref={dialog}
        aria-label={label}
        className="m-auto h-full max-h-none w-full max-w-none bg-transparent p-0 backdrop:bg-navy-deep/95"
        onClick={(e) => {
          if (e.target === e.currentTarget) close();
        }}
      >
        {current && (
          <div className="flex h-full flex-col items-center justify-center gap-4 p-4 sm:p-10">
            <div className="relative h-[75vh] w-full max-w-6xl">
              <Image src={cmsSrc(current)} alt={current.alt} fill sizes="100vw" className="object-contain" />
            </div>
            <div className="flex w-full max-w-6xl items-center justify-between gap-4 text-sm text-steel-light">
              <p>
                <span className="font-semibold text-white tabular-nums">
                  {index! + 1} / {images.length}
                </span>
                {current.caption && <span className="ml-3">{current.caption}</span>}
              </p>
              <div className="flex gap-2">
                {images.length > 1 && (
                  <>
                    <button type="button" onClick={() => step(-1)} className="btn btn-ghost-dark px-3" aria-label="Previous photo">
                      <ArrowRightIcon size={18} className="rotate-180" />
                    </button>
                    <button type="button" onClick={() => step(1)} className="btn btn-ghost-dark px-3" aria-label="Next photo">
                      <ArrowRightIcon size={18} />
                    </button>
                  </>
                )}
                <button type="button" onClick={close} className="btn btn-ghost-dark px-3" aria-label="Close" autoFocus>
                  <CloseIcon size={18} />
                </button>
              </div>
            </div>
          </div>
        )}
      </dialog>
    </>
  );
}
