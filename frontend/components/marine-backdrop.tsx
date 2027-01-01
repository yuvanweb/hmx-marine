"use client";

import { useEffect, useRef } from "react";

export type MarineVariant = "chart" | "compass" | "telemetry" | "sonar" | "shipping" | "harbor";

type Props = {
  variant: MarineVariant;
  tone?: "light" | "navy";
  className?: string;
};

type WakeParticle = {
  x: number;
  y: number;
  vx: number;
  vy: number;
  r: number;
  alpha: number;
};

type Packet = {
  pathIdx: number;
  t: number;
  speed: number;
};

function waveY(x: number, baseY: number, time: number, amp: number, freq: number, speed: number): number {
  return baseY + Math.sin(x * freq + time * speed) * amp + Math.cos(x * freq * 0.55 - time * speed * 0.7) * (amp * 0.45);
}

/**
 * Clean, 60fps HTML5 Canvas 2D maritime simulation.
 * Keeps text zones clear by anchoring waves/ships to the bottom horizon and
 * placing wiring/sonar/compass telemetry softly in the outer margins.
 */
export function MarineBackdrop({ variant, tone = "light", className = "" }: Props) {
  const canvasRef = useRef<HTMLCanvasElement>(null);

  useEffect(() => {
    if (tone === "light") return;
    const canvas = canvasRef.current;
    if (!canvas) return;
    const ctx = canvas.getContext("2d");
    if (!ctx) return;

    const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    let isVisible = true;
    let rafId = 0;
    let width = 0;
    let height = 0;
    let dpr = 1;
    let pointerX = 0.5;
    let pointerY = 0.5;

    const startTime = performance.now();
    const wake: WakeParticle[] = [];
    const packets: Packet[] = Array.from({ length: 6 }, (_, i) => ({
      pathIdx: i % 3,
      t: (i * 0.23) % 1,
      speed: 0.14 + (i % 3) * 0.04,
    }));

    let shipX = -140;
    let farShipX = 320;
    const spray: WakeParticle[] = [];

    const getColors = () => {
      const darkActive = tone === "navy" || document.documentElement.classList.contains("dark");
      return darkActive
        ? {
            base: "255, 255, 255",
            accent: "237, 153, 54",
            waveAlpha1: 0.06,
            waveAlpha2: 0.1,
            strokeAlpha: 0.1,
            accentAlpha: 0.24,
          }
        : {
            base: "10, 66, 34",
            accent: "154, 82, 8",
            waveAlpha1: 0.045,
            waveAlpha2: 0.075,
            strokeAlpha: 0.07,
            accentAlpha: 0.16,
          };
    };

    let colors = getColors();

    const resize = () => {
      const parent = canvas.parentElement;
      if (!parent) return;
      const rect = parent.getBoundingClientRect();
      dpr = Math.min(window.devicePixelRatio || 1, 2);
      width = Math.max(1, Math.floor(rect.width));
      height = Math.max(1, Math.floor(rect.height));
      canvas.width = Math.floor(width * dpr);
      canvas.height = Math.floor(height * dpr);
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    };

    const drawWaves = (t: number) => {
      const base1 = height - 68;
      const base2 = height - 54;
      const base3 = height - 42;

      // Deep back swell
      ctx.beginPath();
      ctx.moveTo(0, height);
      for (let x = 0; x <= width; x += 18) {
        ctx.lineTo(x, waveY(x, base1, t, 18, 0.006, 0.85));
      }
      ctx.lineTo(width, height);
      ctx.closePath();
      ctx.fillStyle = `rgba(${colors.base}, ${colors.waveAlpha1})`;
      ctx.fill();

      // Mid swell
      ctx.beginPath();
      ctx.moveTo(0, height);
      for (let x = 0; x <= width; x += 16) {
        ctx.lineTo(x, waveY(x, base2, t, 14, 0.0085, 1.15));
      }
      ctx.lineTo(width, height);
      ctx.closePath();
      ctx.fillStyle = `rgba(${colors.base}, ${colors.waveAlpha1 * 1.25})`;
      ctx.fill();

      // Front wave crest fill & accent stroke
      ctx.beginPath();
      ctx.moveTo(0, height);
      for (let x = 0; x <= width; x += 14) {
        ctx.lineTo(x, waveY(x, base3, t, 13, 0.01, 1.4));
      }
      ctx.lineTo(width, height);
      ctx.closePath();
      ctx.fillStyle = `rgba(${colors.base}, ${colors.waveAlpha2})`;
      ctx.fill();

      ctx.beginPath();
      for (let x = 0; x <= width; x += 14) {
        const y = waveY(x, base3, t, 13, 0.01, 1.4);
        if (x === 0) ctx.moveTo(x, y);
        else ctx.lineTo(x, y);
      }
      ctx.strokeStyle = `rgba(${colors.accent}, ${colors.accentAlpha})`;
      ctx.lineWidth = 1.75;
      ctx.stroke();
    };

    const drawFarShip = (t: number, dt: number) => {
      if (!reducedMotion) {
        farShipX += 17 * dt;
        if (farShipX > width + 140) farShipX = -140;
      } else {
        farShipX = width * 0.25;
      }

      const base2 = height - 54;
      const y = waveY(farShipX, base2, t, 14, 0.0085, 1.15);
      const yAhead = waveY(farShipX + 20, base2, t, 14, 0.0085, 1.15);
      const angle = Math.atan2(yAhead - y, 20) * 0.6;

      ctx.save();
      ctx.translate(farShipX, y - 3);
      ctx.rotate(angle);
      ctx.scale(0.68, 0.68);
      ctx.globalAlpha = 0.5;

      ctx.beginPath();
      ctx.moveTo(-54, 4);
      ctx.lineTo(44, 4);
      ctx.lineTo(58, -8);
      ctx.lineTo(24, -8);
      ctx.lineTo(18, -14);
      ctx.lineTo(-42, -14);
      ctx.lineTo(-50, -8);
      ctx.closePath();
      ctx.fillStyle = `rgba(${colors.base}, ${tone === "navy" ? 0.22 : 0.12})`;
      ctx.fill();

      ctx.strokeStyle = `rgba(${colors.base}, ${tone === "navy" ? 0.28 : 0.16})`;
      ctx.lineWidth = 1.25;
      ctx.strokeRect(-38, -26, 22, 12);
      ctx.beginPath();
      ctx.moveTo(28, -8);
      ctx.lineTo(28, -26);
      ctx.stroke();

      ctx.restore();
    };

    const drawSpray = (dt: number, t: number) => {
      if (!reducedMotion && spray.length < 28 && Math.random() < 0.45) {
        const sx = Math.random() * width;
        const sy = waveY(sx, height - 42, t, 13, 0.01, 1.4);
        spray.push({
          x: sx,
          y: sy,
          vx: (Math.random() - 0.5) * 18,
          vy: -14 - Math.random() * 18,
          r: 1 + Math.random() * 1.6,
          alpha: 0.22,
        });
      }

      for (let i = spray.length - 1; i >= 0; i -= 1) {
        const p = spray[i];
        p.x += p.vx * dt;
        p.y += p.vy * dt;
        p.vy += 12 * dt;
        p.alpha -= 0.14 * dt;
        if (p.alpha <= 0) {
          spray.splice(i, 1);
          continue;
        }
        ctx.beginPath();
        ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
        ctx.fillStyle = `rgba(${colors.accent}, ${p.alpha})`;
        ctx.fill();
      }
    };

    const drawShip = (t: number, dt: number) => {
      if (!reducedMotion) {
        shipX += 36 * dt;
        if (shipX > width + 180) shipX = -180;
      } else {
        shipX = width * 0.72;
      }

      const base3 = height - 42;
      const y = waveY(shipX, base3, t, 13, 0.01, 1.4);
      const yAhead = waveY(shipX + 26, base3, t, 13, 0.01, 1.4);
      const angle = Math.atan2(yAhead - y, 26) * 0.75;

      // Spawn subtle wake bubbles
      if (!reducedMotion && Math.random() < 0.4) {
        wake.push({
          x: shipX - 62,
          y: y + 2,
          vx: -20 - Math.random() * 14,
          vy: (Math.random() - 0.5) * 7,
          r: 1.6 + Math.random() * 2.2,
          alpha: 0.28,
        });
      }

      for (let i = wake.length - 1; i >= 0; i -= 1) {
        const p = wake[i];
        p.x += p.vx * dt;
        p.y += p.vy * dt;
        p.alpha -= 0.16 * dt;
        if (p.alpha <= 0) {
          wake.splice(i, 1);
          continue;
        }
        ctx.beginPath();
        ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
        ctx.fillStyle = `rgba(${colors.accent}, ${p.alpha})`;
        ctx.fill();
      }

      ctx.save();
      ctx.translate(shipX, y - 4);
      ctx.rotate(angle);
      ctx.scale(1.18, 1.18);

      // Hull
      ctx.beginPath();
      ctx.moveTo(-54, 4);
      ctx.lineTo(44, 4);
      ctx.lineTo(58, -8);
      ctx.lineTo(24, -8);
      ctx.lineTo(18, -14);
      ctx.lineTo(-42, -14);
      ctx.lineTo(-50, -8);
      ctx.closePath();
      ctx.fillStyle = `rgba(${colors.base}, ${tone === "navy" ? 0.24 : 0.14})`;
      ctx.fill();

      // Bridge & funnel
      ctx.strokeStyle = `rgba(${colors.base}, ${tone === "navy" ? 0.3 : 0.18})`;
      ctx.lineWidth = 1.25;
      ctx.strokeRect(-38, -26, 22, 12);
      ctx.strokeRect(-32, -33, 12, 7);
      // Mast
      ctx.beginPath();
      ctx.moveTo(28, -8);
      ctx.lineTo(28, -28);
      ctx.moveTo(22, -22);
      ctx.lineTo(34, -22);
      ctx.stroke();

      // Masthead beacon
      const blink = 0.35 + 0.5 * Math.abs(Math.sin(t * 2.2));
      ctx.beginPath();
      ctx.arc(28, -30, 2.5, 0, Math.PI * 2);
      ctx.fillStyle = `rgba(${colors.accent}, ${blink})`;
      ctx.fill();

      ctx.restore();
    };

    const drawTelemetry = (t: number, dt: number) => {
      // Perimeter-only marine bus traces so center text stays 100% clean
      const marginX = Math.max(24, width * 0.04);
      const rightX = width - marginX;
      const topY = 26;
      const botY = height - 26;

      const paths: [number, number][][] = [
        [
          [marginX, topY],
          [width * 0.42, topY],
          [width * 0.45, topY + 14],
          [rightX, topY + 14],
        ],
        [
          [rightX, topY + 14],
          [rightX, height * 0.55],
          [rightX - 18, height * 0.58],
          [rightX - 18, botY],
        ],
        [
          [width - marginX, botY],
          [width * 0.55, botY],
          [width * 0.52, botY - 12],
          [marginX, botY - 12],
        ],
      ];

      ctx.lineWidth = 1.25;
      ctx.strokeStyle = `rgba(${colors.base}, ${colors.strokeAlpha})`;
      for (const pts of paths) {
        ctx.beginPath();
        pts.forEach(([x, y], idx) => (idx === 0 ? ctx.moveTo(x, y) : ctx.lineTo(x, y)));
        ctx.stroke();
      }

      // Traveling energy packets along perimeter wiring
      for (const pkt of packets) {
        if (!reducedMotion) {
          pkt.t = (pkt.t + pkt.speed * dt) % 1;
        }
        const pts = paths[pkt.pathIdx];
        const segCount = pts.length - 1;
        const scaled = pkt.t * segCount;
        const seg = Math.max(0, Math.min(segCount - 1, Math.floor(scaled)));
        const localT = Math.max(0, Math.min(1, scaled - seg));
        const p1 = pts[seg];
        const p2 = pts[seg + 1];
        if (!p1 || !p2) continue;
        const [x1, y1] = p1;
        const [x2, y2] = p2;
        const px = x1 + (x2 - x1) * localT;
        const py = y1 + (y2 - y1) * localT;

        ctx.beginPath();
        ctx.arc(px, py, 3, 0, Math.PI * 2);
        ctx.fillStyle = `rgba(${colors.accent}, ${colors.accentAlpha * 1.6})`;
        ctx.fill();

        ctx.beginPath();
        ctx.arc(px, py, 7, 0, Math.PI * 2);
        ctx.fillStyle = `rgba(${colors.accent}, ${colors.accentAlpha * 0.4})`;
        ctx.fill();
      }

      // Subtle corner terminal nodes
      const pulse = 0.4 + 0.4 * Math.sin(t * 3);
      for (const [nx, ny] of [
        [marginX, topY],
        [rightX, topY + 14],
        [rightX - 18, botY],
        [marginX, botY - 12],
      ]) {
        ctx.fillStyle = `rgba(${colors.accent}, ${colors.accentAlpha * pulse})`;
        ctx.fillRect(nx - 3, ny - 3, 6, 6);
      }
    };

    const drawRadar = (t: number) => {
      const cx = width - Math.min(180, width * 0.18) + (pointerX - 0.5) * 10;
      const cy = Math.min(180, height * 0.35) + (pointerY - 0.5) * 10;
      const maxR = Math.min(150, width * 0.22);

      ctx.strokeStyle = `rgba(${colors.base}, ${colors.strokeAlpha})`;
      ctx.lineWidth = 1;
      for (const r of [maxR * 0.35, maxR * 0.68, maxR]) {
        ctx.beginPath();
        ctx.arc(cx, cy, r, 0, Math.PI * 2);
        ctx.stroke();
      }

      // Rotating sweep wedge
      const angle = reducedMotion ? 0.6 : (t * 0.85) % (Math.PI * 2);
      ctx.save();
      ctx.translate(cx, cy);
      ctx.rotate(angle);
      ctx.beginPath();
      ctx.moveTo(0, 0);
      ctx.arc(0, 0, maxR, -0.45, 0);
      ctx.closePath();
      ctx.fillStyle = `rgba(${colors.accent}, ${colors.accentAlpha * 0.45})`;
      ctx.fill();
      ctx.beginPath();
      ctx.moveTo(0, 0);
      ctx.lineTo(maxR, 0);
      ctx.strokeStyle = `rgba(${colors.accent}, ${colors.accentAlpha * 1.2})`;
      ctx.lineWidth = 1.5;
      ctx.stroke();
      ctx.restore();
    };

    const drawCompass = (t: number) => {
      const cx = width - Math.min(190, width * 0.18) + (pointerX - 0.5) * 8;
      const cy = height * 0.48 + (pointerY - 0.5) * 8;
      const r = Math.min(145, width * 0.2);

      ctx.save();
      ctx.translate(cx, cy);
      ctx.rotate(reducedMotion ? 0 : t * 0.05);
      ctx.strokeStyle = `rgba(${colors.base}, ${colors.strokeAlpha})`;
      ctx.lineWidth = 1.1;
      ctx.beginPath();
      ctx.arc(0, 0, r, 0, Math.PI * 2);
      ctx.stroke();

      for (let i = 0; i < 36; i += 1) {
        const a = (i * 10 * Math.PI) / 180;
        const inner = i % 3 === 0 ? r - 12 : r - 6;
        ctx.beginPath();
        ctx.moveTo(Math.sin(a) * inner, -Math.cos(a) * inner);
        ctx.lineTo(Math.sin(a) * r, -Math.cos(a) * r);
        ctx.stroke();
      }
      ctx.restore();
    };

    const drawHarborBeacon = (t: number) => {
      const bx = width - Math.min(120, width * 0.12);
      const by = Math.min(130, height * 0.28);
      for (let i = 0; i < 3; i += 1) {
        const phase = ((t * 0.35 + i * 0.33) % 1);
        const r = 18 + phase * 95;
        ctx.beginPath();
        ctx.arc(bx, by, r, Math.PI * 0.6, Math.PI * 1.45);
        ctx.strokeStyle = `rgba(${colors.accent}, ${(1 - phase) * colors.accentAlpha})`;
        ctx.lineWidth = 1.5;
        ctx.stroke();
      }
    };

    let lastTime = performance.now();

    const frame = (now: number) => {
      const dt = Math.max(0, Math.min(0.05, (now - lastTime) / 1000));
      lastTime = now;
      const t = (now - startTime) / 1000;

      ctx.clearRect(0, 0, width, height);

      if (variant === "compass") {
        drawCompass(t);
      } else if (variant === "telemetry") {
        drawTelemetry(t, dt);
      } else if (variant === "sonar") {
        drawRadar(t);
      } else if (variant === "harbor") {
        drawHarborBeacon(t);
      }

      drawWaves(t);
      drawFarShip(t, dt);
      drawSpray(dt, t);
      drawShip(t, dt);

      if (!reducedMotion && isVisible) {
        rafId = window.requestAnimationFrame(frame);
      }
    };

    const onPointerMove = (e: PointerEvent) => {
      pointerX = e.clientX / Math.max(1, window.innerWidth);
      pointerY = e.clientY / Math.max(1, window.innerHeight);
    };

    resize();
    const ro = new ResizeObserver(resize);
    if (canvas.parentElement) ro.observe(canvas.parentElement);

    const io = new IntersectionObserver(
      (entries) => {
        isVisible = entries[0]?.isIntersecting ?? true;
        if (isVisible && !reducedMotion && !rafId) {
          lastTime = performance.now();
          rafId = window.requestAnimationFrame(frame);
        } else if (!isVisible && rafId) {
          window.cancelAnimationFrame(rafId);
          rafId = 0;
        }
      },
      { threshold: 0.01 },
    );
    io.observe(canvas);

    const mo = new MutationObserver(() => {
      colors = getColors();
      if (reducedMotion) rafId = window.requestAnimationFrame(frame);
    });
    mo.observe(document.documentElement, { attributes: true, attributeFilter: ["class"] });

    window.addEventListener("pointermove", onPointerMove, { passive: true });
    rafId = window.requestAnimationFrame(frame);

    return () => {
      if (rafId) window.cancelAnimationFrame(rafId);
      ro.disconnect();
      io.disconnect();
      mo.disconnect();
      window.removeEventListener("pointermove", onPointerMove);
    };
  }, [variant, tone]);

  if (tone === "light") return null;

  return <canvas ref={canvasRef} aria-hidden="true" className={`pointer-events-none absolute inset-0 size-full ${className}`} />;
}
