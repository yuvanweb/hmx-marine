"use client";

import type { ReactNode } from "react";
import { useEffect, useRef, useState } from "react";
import type { Page } from "@/lib/types";

const TOTAL_FRAMES = 240;
const LERP_FACTOR = 0.06;
const PRELOAD_CONCURRENCY = 6;
// Scrub all 240 frames across the first 82% of sticky travel, then hold frame 240
// for the final 18% before the hero unsticks and moves into the rest of the page.
const FRAME_PORTION = 0.82;

function frameSrc(index: number): string {
  const num = String(index + 1).padStart(4, "0");
  return `/frames/frame_${num}.webp`;
}

function buildPriorityOrder(total: number): number[] {
  const seen = new Set<number>([0]);
  const order: number[] = [];

  const push = (idx: number) => {
    if (idx >= 0 && idx < total && !seen.has(idx)) {
      seen.add(idx);
      order.push(idx);
    }
  };

  push(total - 1);
  for (let i = 10; i < total; i += 10) push(i);
  for (let i = 2; i < total; i += 2) push(i);
  for (let i = 1; i < total; i += 1) push(i);

  return order;
}

function findNearestLoaded(frames: (HTMLImageElement | null)[], target: number): HTMLImageElement | null {
  const exact = frames[target];
  if (exact && exact.complete && exact.naturalWidth > 0) return exact;

  for (let offset = 1; offset < frames.length; offset += 1) {
    const prev = target - offset;
    if (prev >= 0) {
      const img = frames[prev];
      if (img && img.complete && img.naturalWidth > 0) return img;
    }
    const next = target + offset;
    if (next < frames.length) {
      const img = frames[next];
      if (img && img.complete && img.naturalWidth > 0) return img;
    }
  }

  return null;
}

function drawCover(
  ctx: CanvasRenderingContext2D,
  img: HTMLImageElement,
  cw: number,
  ch: number,
  focalX = 0.5,
): void {
  const iw = img.naturalWidth;
  const ih = img.naturalHeight;
  if (!iw || !ih || !cw || !ch) return;

  const scale = Math.max(cw / iw, ch / ih);
  const dw = iw * scale;
  const dh = ih * scale;
  const dx = (cw - dw) * focalX;
  const dy = (ch - dh) / 2;

  ctx.drawImage(img, dx, dy, dw, dh);
}

type Props = {
  page: Page;
  actions?: ReactNode;
  footer?: ReactNode;
};

/**
 * Sticky scroll-scrubbed 240-frame WebP hero for the HMX Marine home page.
 * Keeps frame 1 painted immediately for instant LCP, preloads remaining frames
 * in priority waves, and interpolates scroll progress at 60fps on a canvas.
 */
export function HomeScrollHero({ page, actions, footer }: Props) {
  const trackRef = useRef<HTMLDivElement>(null);
  const stageRef = useRef<HTMLDivElement>(null);
  const canvasRef = useRef<HTMLCanvasElement>(null);
  const progressBarRef = useRef<HTMLDivElement>(null);
  const scrollCueRef = useRef<HTMLDivElement>(null);

  const [canvasReady, setCanvasReady] = useState(false);
  const [reducedMotion, setReducedMotion] = useState(false);

  useEffect(() => {
    const mq = window.matchMedia("(prefers-reduced-motion: reduce)");
    const sync = () => setReducedMotion(mq.matches);
    sync();
    mq.addEventListener("change", sync);
    return () => mq.removeEventListener("change", sync);
  }, []);

  useEffect(() => {
    if (reducedMotion) return;

    const track = trackRef.current;
    const stage = stageRef.current;
    const canvas = canvasRef.current;
    if (!track || !stage || !canvas) return;

    const ctx = canvas.getContext("2d", { alpha: false });
    if (!ctx) return;

    let cancelled = false;
    const frames: (HTMLImageElement | null)[] = new Array(TOTAL_FRAMES).fill(null);

    let targetFrame = 0;
    let currentFrame = 0;
    let lastDrawnIdx = -1;
    let needsRedraw = true;
    let rafId = 0;

    const resizeCanvas = () => {
      const rect = stage.getBoundingClientRect();
      const dpr = Math.min(window.devicePixelRatio || 1, 2);
      const width = Math.max(1, Math.round(rect.width * dpr));
      const height = Math.max(1, Math.round(rect.height * dpr));

      if (canvas.width !== width || canvas.height !== height) {
        canvas.width = width;
        canvas.height = height;
        needsRedraw = true;
      }
    };

    const updateTargetFromScroll = () => {
      const rect = track.getBoundingClientRect();
      const stageHeight = stage.offsetHeight || window.innerHeight;
      const stickyTop = parseFloat(window.getComputedStyle(stage).top) || 0;
      const scrollable = Math.max(1, rect.height - stageHeight);
      const scrolled = Math.min(scrollable, Math.max(0, stickyTop - rect.top));
      const progress = scrolled / scrollable;
      const frameProgress = Math.min(1, progress / FRAME_PORTION);

      targetFrame = frameProgress * (TOTAL_FRAMES - 1);

      if (progressBarRef.current) {
        progressBarRef.current.style.transform = `scaleX(${frameProgress})`;
      }
      if (scrollCueRef.current) {
        scrollCueRef.current.style.opacity = progress > 0.04 ? "0" : "1";
      }
    };

    const renderFrame = (idx: number) => {
      const img = findNearestLoaded(frames, idx);
      if (!img) return;
      const vw = window.innerWidth;
      const focalX = vw >= 1024 ? 0.5 : vw >= 640 ? 0.55 : 0.58;
      drawCover(ctx, img, canvas.width, canvas.height, focalX);
      lastDrawnIdx = idx;
      needsRedraw = false;
    };

    const tick = () => {
      if (cancelled) return;

      const diff = targetFrame - currentFrame;
      if (Math.abs(diff) > 0.01) {
        currentFrame += diff * LERP_FACTOR;
      } else {
        currentFrame = targetFrame;
      }

      const rounded = Math.min(TOTAL_FRAMES - 1, Math.max(0, Math.round(currentFrame)));
      if (rounded !== lastDrawnIdx || needsRedraw) {
        renderFrame(rounded);
      }

      rafId = window.requestAnimationFrame(tick);
    };

    const loadFrame = (idx: number): Promise<void> =>
      new Promise((resolve) => {
        if (cancelled) {
          resolve();
          return;
        }
        const img = new Image();
        img.decoding = "async";
        img.src = frameSrc(idx);
        const done = () => {
          if (!cancelled) {
            frames[idx] = img;
            if (idx === 0) {
              needsRedraw = true;
              setCanvasReady(true);
            } else if (Math.round(currentFrame) === idx) {
              needsRedraw = true;
            }
          }
          resolve();
        };
        img.onload = () => {
          if (typeof img.decode === "function") {
            img.decode().then(done, done);
          } else {
            done();
          }
        };
        img.onerror = () => resolve();
      });

    resizeCanvas();
    updateTargetFromScroll();

    const ro = new ResizeObserver(() => {
      resizeCanvas();
      updateTargetFromScroll();
    });
    ro.observe(stage);

    window.addEventListener("scroll", updateTargetFromScroll, { passive: true });
    window.addEventListener("resize", updateTargetFromScroll, { passive: true });

    // Load frame 1 immediately, then stream remaining frames in priority waves.
    const queue = buildPriorityOrder(TOTAL_FRAMES);
    let cursor = 0;

    loadFrame(0).then(() => {
      if (cancelled) return;
      const runWorker = async () => {
        while (!cancelled && cursor < queue.length) {
          const nextIdx = queue[cursor];
          cursor += 1;
          await loadFrame(nextIdx);
        }
      };
      for (let w = 0; w < PRELOAD_CONCURRENCY; w += 1) {
        void runWorker();
      }
    });

    rafId = window.requestAnimationFrame(tick);

    return () => {
      cancelled = true;
      window.cancelAnimationFrame(rafId);
      ro.disconnect();
      window.removeEventListener("scroll", updateTargetFromScroll);
      window.removeEventListener("resize", updateTargetFromScroll);
    };
  }, [reducedMotion]);

  return (
    <section className="relative bg-navy text-white" aria-labelledby="page-title">
      <div
        ref={trackRef}
        className={reducedMotion ? "relative" : "relative min-h-[260vh] sm:min-h-[360vh] lg:min-h-[500vh]"}
      >
        <div
          ref={stageRef}
          className={
            reducedMotion
              ? "relative isolate overflow-hidden py-10 sm:py-14 lg:min-h-[34rem] lg:py-20"
              : "sticky top-[var(--header-h)] isolate flex h-[calc(100svh-var(--header-h))] min-h-[28rem] max-h-[42rem] items-center overflow-hidden sm:max-h-[48rem] lg:min-h-[34rem] lg:max-h-none"
          }
        >
          {/* Instant first-frame paint for LCP before canvas finishes decoding frame 1 */}
          {/* eslint-disable-next-line @next/next/no-img-element -- 240-frame canvas pre-paint requires raw img sync decode */}
          <img
            src="/frames/frame_0001.webp"
            alt=""
            aria-hidden="true"
            fetchPriority="high"
            decoding="sync"
            className={`pointer-events-none absolute inset-0 size-full object-cover object-[58%_center] brightness-[1.06] contrast-[1.03] transition-opacity duration-200 sm:object-[55%_center] lg:object-center ${
              canvasReady && !reducedMotion ? "opacity-0" : "opacity-100"
            }`}
          />

          {!reducedMotion && (
            <canvas
              ref={canvasRef}
              aria-hidden="true"
              className="pointer-events-none absolute inset-0 size-full brightness-[1.06] contrast-[1.03]"
            />
          )}

          {/* Responsive navy scrim: vertical on mobile for narrow viewports, directional on tablet & desktop */}
          <div
            aria-hidden="true"
            className="pointer-events-none absolute inset-0 bg-[linear-gradient(180deg,rgb(10_66_34/0.78)_0%,rgb(10_66_34/0.68)_65%,rgb(10_66_34/0.82)_100%)] sm:bg-[linear-gradient(90deg,rgb(10_66_34/0.82)_0%,rgb(10_66_34/0.60)_58%,rgb(10_66_34/0.22)_100%)] lg:bg-[linear-gradient(90deg,rgb(10_66_34/0.76)_0%,rgb(10_66_34/0.42)_38%,rgb(10_66_34/0.06)_74%,transparent_100%)]"
          />
          <div aria-hidden="true" className="grid-lines pointer-events-none absolute inset-0 opacity-25" />
          <div aria-hidden="true" className="pointer-events-none absolute inset-y-0 left-0 w-1.5 bg-signal" />

          <div className="wrap relative z-10 py-8 pb-14 sm:py-12 lg:py-16">
            <div className="hmx-hero-enter max-w-2xl">
              {page.eyebrow && <p className="eyebrow-dark">{page.eyebrow}</p>}
              <h1
                id="page-title"
                className="mt-3 text-[1.85rem] leading-[1.12] text-white drop-shadow-[0_2px_10px_rgb(6_43_22/0.55)] sm:text-5xl lg:text-[3.4rem]"
              >
                {page.title}
              </h1>
              {page.lead && (
                <p className="mt-4 max-w-xl text-sm leading-relaxed text-steel-light drop-shadow-[0_1px_6px_rgb(6_43_22/0.55)] sm:mt-5 sm:text-lg">
                  {page.lead}
                </p>
              )}
              {actions && <div className="mt-6 flex flex-wrap gap-3 sm:mt-8">{actions}</div>}
            </div>
          </div>

          {!reducedMotion && (
            <>
              <div
                ref={scrollCueRef}
                aria-hidden="true"
                className="pointer-events-none absolute right-3 bottom-3 z-10 flex items-center gap-2.5 bg-navy-deep/85 px-3 py-1.5 text-[10px] font-medium tracking-[0.16em] text-steel-light uppercase transition-opacity duration-300 sm:right-6 sm:bottom-6 sm:gap-3 sm:px-3.5 sm:py-2 sm:text-[11px]"
              >
                <span className="inline-block size-1.5 bg-signal" />
                Scroll to inspect
              </div>

              <div
                aria-hidden="true"
                className="pointer-events-none absolute inset-x-0 bottom-0 z-10 h-0.5 bg-white/15"
              >
                <div
                  ref={progressBarRef}
                  className="h-full origin-left bg-signal"
                  style={{ transform: "scaleX(0)" }}
                />
              </div>
            </>
          )}
        </div>
      </div>

      {footer && <div className="relative border-t border-white/10 bg-navy-deep">{footer}</div>}
    </section>
  );
}

