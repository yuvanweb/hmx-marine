"use client";

import { useSyncExternalStore } from "react";

const fmt = new Intl.DateTimeFormat("en-GB", { timeZone: "Asia/Dubai", hour: "2-digit", minute: "2-digit", hour12: false });

function subscribe(onChange: () => void) {
  // Tick on the minute boundary, then every 60 s.
  let interval: ReturnType<typeof setInterval> | undefined;
  const timeout = setTimeout(
    () => {
      onChange();
      interval = setInterval(onChange, 60_000);
    },
    60_000 - (Date.now() % 60_000),
  );
  return () => {
    clearTimeout(timeout);
    if (interval) clearInterval(interval);
  };
}

const snapshot = () => fmt.format(Date.now());
const serverSnapshot = () => null;

/** Live UAE (GST, UTC+4) time for the 24/7 port desk. Fixed-width, so no layout shift on hydration. */
export function PortClock({ className = "" }: { className?: string }) {
  const time = useSyncExternalStore(subscribe, snapshot, serverSnapshot);

  return (
    <span className={`inline-flex items-center gap-2 tabular-nums ${className}`}>
      <span aria-hidden className="relative flex size-2">
        <span className="hmx-ping absolute inline-flex size-full bg-emerald-400" />
        <span className="relative inline-flex size-2 bg-emerald-400" />
      </span>
      <span>
        Desk online · UAE <time className="inline-block w-[5ch] font-semibold text-white">{time ?? "--:--"}</time> GST
      </span>
    </span>
  );
}
