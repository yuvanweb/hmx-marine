/**
 * Decorative, page-specific motion graphics (pure SVG + CSS, aria-hidden).
 * Animation classes live in globals.css and are disabled under prefers-reduced-motion.
 */

const LABEL = { fill: "currentColor", stroke: "none", fontFamily: "var(--font-inter)", fontSize: 10, letterSpacing: 2 } as const;

/** Vessel inspection: radar sweep with inspection findings appearing as contacts. */
export function RadarSweep({ className = "" }: { className?: string }) {
  const blips = [
    { x: 268, y: 118, label: "PSC", d: "0s" },
    { x: 150, y: 96, label: "ISM", d: "1.2s" },
    { x: 118, y: 228, label: "AMSA", d: "2.4s" },
    { x: 262, y: 246, label: "USCG", d: "3.6s" },
  ];

  return (
    <svg viewBox="0 0 400 340" className={className} fill="none" aria-hidden focusable={false}>
      <defs>
        <linearGradient id="sweep" x1="0" y1="0" x2="1" y2="0">
          <stop offset="0" stopColor="#ED9936" stopOpacity="0" />
          <stop offset="1" stopColor="#ED9936" stopOpacity="0.45" />
        </linearGradient>
      </defs>
      <g stroke="currentColor" className="text-white/30" strokeWidth="1.25">
        {[40, 80, 120, 150].map((r) => (
          <circle key={r} cx={200} cy={170} r={r} />
        ))}
        <line x1={50} y1={170} x2={350} y2={170} strokeDasharray="3 5" />
        <line x1={200} y1={20} x2={200} y2={320} strokeDasharray="3 5" />
        {Array.from({ length: 36 }, (_, i) => {
          const a = (i * 10 * Math.PI) / 180;
          const r1 = i % 9 === 0 ? 140 : 145;
          return <line key={i} x1={200 + r1 * Math.sin(a)} y1={170 - r1 * Math.cos(a)} x2={200 + 150 * Math.sin(a)} y2={170 - 150 * Math.cos(a)} />;
        })}
        <text x={200} y={14} textAnchor="middle" {...LABEL}>
          000
        </text>
        <text x={362} y={174} {...LABEL}>
          090
        </text>
      </g>
      <g className="hmx-sweep">
        <path d="M200 170 L350 170 A150 150 0 0 0 306 64 Z" fill="url(#sweep)" />
        <line x1={200} y1={170} x2={350} y2={170} stroke="#ED9936" strokeWidth="1.5" />
      </g>
      {blips.map((b) => (
        <g key={b.label} className="hmx-blip" style={{ animationDelay: b.d }}>
          <circle cx={b.x} cy={b.y} r={4} fill="#ED9936" />
          <circle cx={b.x} cy={b.y} r={9} stroke="#ED9936" strokeOpacity="0.5" />
          <text x={b.x + 14} y={b.y + 4} className="text-white" {...LABEL} fontWeight="600">
            {b.label}
          </text>
        </g>
      ))}
      <circle cx={200} cy={170} r={4} fill="#fff" />
    </svg>
  );
}

/** Spare parts: warehouse → customs → vessel route with a moving consignment. */
export function SupplyRoute({ className = "" }: { className?: string }) {
  const path = "M50 250 C 120 250, 130 150, 200 150 S 300 70, 352 86";
  const nodes = [
    { x: 50, y: 250, label: "WAREHOUSE", anchor: "start" as const, dy: 26 },
    { x: 200, y: 150, label: "CUSTOMS", anchor: "middle" as const, dy: 28 },
    { x: 352, y: 86, label: "VESSEL", anchor: "end" as const, dy: 28 },
  ];

  return (
    <svg viewBox="0 0 400 320" className={className} fill="none" aria-hidden focusable={false}>
      <g stroke="currentColor" className="text-white/12" strokeWidth="1">
        {Array.from({ length: 9 }, (_, i) => (
          <line key={`h${i}`} x1={0} y1={20 + i * 36} x2={400} y2={20 + i * 36} />
        ))}
        {Array.from({ length: 11 }, (_, i) => (
          <line key={`v${i}`} x1={20 + i * 36} y1={0} x2={20 + i * 36} y2={320} />
        ))}
      </g>
      {/* coastline + water hatching */}
      <path d="M0 300 C 60 280, 90 300, 140 290 S 230 300, 260 250 S 300 190, 400 180" stroke="currentColor" className="text-white/30" strokeWidth="1.5" />
      <g className="hmx-waves text-white/20" stroke="currentColor" strokeWidth="1.25">
        <path d="M250 120 q 10 -6 20 0 t 20 0 t 20 0" />
        <path d="M300 150 q 10 -6 20 0 t 20 0 t 20 0" />
        <path d="M230 60 q 10 -6 20 0 t 20 0" />
      </g>
      <path d={path} stroke="currentColor" className="text-white/40" strokeWidth="1.5" strokeDasharray="5 6" />
      <path d={path} stroke="#ED9936" strokeWidth="2" className="hmx-route" pathLength={100} />
      {nodes.map((n) => (
        <g key={n.label}>
          <circle cx={n.x} cy={n.y} r={7} fill="#0A4222" stroke="#ED9936" strokeWidth="2" />
          <text x={n.x} y={n.y + n.dy} textAnchor={n.anchor} className="text-white/80" {...LABEL} fontWeight="600">
            {n.label}
          </text>
        </g>
      ))}
      {/* vessel silhouette */}
      <path d="M330 70 h 44 l -6 10 h -34 z M342 70 v -8 h 12 v 8" fill="currentColor" className="text-white/70" />
      {/* consignment travelling the route */}
      <g className="hmx-cargo" style={{ offsetPath: `path("${path}")` }}>
        <rect x={-7} y={-7} width={14} height={14} fill="#ED9936" />
        <path d="M-7 -1 h14 M0 -7 v14" stroke="#0A4222" strokeWidth="1.5" />
      </g>
    </svg>
  );
}

/** Products: animated marine equipment & OEM spare parts schematic. */
export function ProductCatalogDiagram({ className = "" }: { className?: string }) {
  const modules = [
    { x: 76, y: 74, label: "AUTOMATION", sub: "PLC · HMI · PCB" },
    { x: 324, y: 74, label: "PUMPS & VALVES", sub: "DIN · JIS · OEM" },
    { x: 76, y: 246, label: "NAVIGATION", sub: "COMPASS · FLOW" },
    { x: 324, y: 246, label: "DIESEL SPARES", sub: "IACS CERTIFIED" },
  ];

  const links = [
    "M120 74 H168 L184 128",
    "M280 74 H232 L216 128",
    "M120 246 H168 L184 192",
    "M280 246 H232 L216 192",
  ];

  return (
    <svg viewBox="0 0 400 320" className={className} fill="none" aria-hidden focusable={false}>
      {/* Blueprint grid */}
      <g stroke="currentColor" className="text-white/12" strokeWidth="1">
        {Array.from({ length: 9 }, (_, i) => (
          <line key={`ph${i}`} x1={0} y1={20 + i * 36} x2={400} y2={20 + i * 36} />
        ))}
        {Array.from({ length: 11 }, (_, i) => (
          <line key={`pv${i}`} x1={20 + i * 36} y1={0} x2={20 + i * 36} y2={320} />
        ))}
      </g>

      {/* Connection buses */}
      {links.map((d, i) => (
        <g key={d}>
          <path d={d} stroke="currentColor" className="text-white/30" strokeWidth="1.5" strokeDasharray="4 5" />
          <path d={d} stroke="#ED9936" strokeWidth="1.8" className="hmx-route" pathLength={100} />
          <circle r="3.5" fill="#ED9936">
            <animateMotion dur={`${2.4 + i * 0.35}s`} repeatCount="indefinite" path={d} />
          </circle>
        </g>
      ))}

      {/* Central rotating OEM gear / impeller hub */}
      <g transform="translate(200 160)">
        <circle r="44" fill="#0A4222" stroke="currentColor" className="text-white/25" strokeWidth="1.5" />
        <g stroke="#ED9936" strokeWidth="2" strokeDasharray="6 6">
          <circle r="36" />
          <animateTransform attributeName="transform" type="rotate" from="0" to="360" dur="18s" repeatCount="indefinite" />
        </g>
        <circle r="26" fill="#0A4222" stroke="currentColor" className="text-white/60" strokeWidth="1.25" />
        <text x="0" y="-3" textAnchor="middle" className="text-white" {...LABEL} fontWeight="700">
          HMX OEM
        </text>
        <text x="0" y="11" textAnchor="middle" fill="#ED9936" fontSize="8" fontFamily="var(--font-barlow), sans-serif" letterSpacing="0.16em" fontWeight="600">
          CATALOG
        </text>
      </g>

      {/* 4 Equipment category nodes */}
      {modules.map((m) => (
        <g key={m.label} transform={`translate(${m.x} ${m.y})`}>
          <rect x="-56" y="-28" width="112" height="56" fill="#0A4222" stroke="currentColor" className="text-white/35" strokeWidth="1.25" />
          <rect x="-56" y="-28" width="4" height="56" fill="#ED9936" />
          <text x="4" y="-4" textAnchor="middle" className="text-white/95" {...LABEL} fontWeight="700">
            {m.label}
          </text>
          <text x="4" y="12" textAnchor="middle" className="text-white/60" fontSize="8" fontFamily="var(--font-barlow), sans-serif" letterSpacing="0.14em">
            {m.sub}
          </text>
        </g>
      ))}
    </svg>
  );
}

/** About: compass rose with a settling needle. */
export function CompassRose({ className = "" }: { className?: string }) {
  return (
    <svg viewBox="0 0 340 340" className={className} fill="none" aria-hidden focusable={false}>
      <g stroke="currentColor" className="hmx-compass-ring text-white/30" strokeWidth="1.25">
        <circle cx={170} cy={170} r={150} />
        <circle cx={170} cy={170} r={118} strokeDasharray="2 6" />
        {Array.from({ length: 72 }, (_, i) => {
          const a = (i * 5 * Math.PI) / 180;
          const long = i % 18 === 0 ? 18 : i % 2 === 0 ? 10 : 5;
          return <line key={i} x1={170 + (150 - long) * Math.sin(a)} y1={170 - (150 - long) * Math.cos(a)} x2={170 + 150 * Math.sin(a)} y2={170 - 150 * Math.cos(a)} />;
        })}
      </g>
      <g className="text-white/80" fill="currentColor" fontFamily="var(--font-barlow)" fontWeight="600" fontSize="16" textAnchor="middle">
        <text x={170} y={48}>N</text>
        <text x={298} y={176}>E</text>
        <text x={170} y={304}>S</text>
        <text x={42} y={176}>W</text>
      </g>
      <path d="M170 70 L184 170 L170 270 L156 170 Z" fill="currentColor" className="text-white/12" />
      <path d="M70 170 L170 156 L270 170 L170 184 Z" fill="currentColor" className="text-white/12" />
      <g className="hmx-needle">
        <path d="M170 80 L180 170 L160 170 Z" fill="#ED9936" />
        <path d="M170 260 L180 170 L160 170 Z" fill="currentColor" className="text-white/60" />
      </g>
      <circle cx={170} cy={170} r={7} fill="#0A4222" stroke="#ED9936" strokeWidth="2" />
    </svg>
  );
}

/** Small line icons for the three divisions. */
export function DivisionIcon({ slug, className = "" }: { slug: string; className?: string }) {
  const common = { width: 40, height: 40, viewBox: "0 0 40 40", fill: "none", stroke: "currentColor", strokeWidth: 1.6, className, "aria-hidden": true, focusable: false } as const;

  if (slug.includes("inspection")) {
    return (
      <svg {...common}>
        <path d="M9 5h16l6 6v24H9z" />
        <path d="M25 5v6h6M14 17h8M14 22h6" />
        <circle cx="25" cy="27" r="5" />
        <path d="m29 31 5 5" />
      </svg>
    );
  }
  if (slug.includes("spare") || slug.includes("stores")) {
    return (
      <svg {...common}>
        <path d="M5 13 20 6l15 7v16l-15 7-15-7z" />
        <path d="m5 13 15 7 15-7M20 20v16M12.5 9.5 27.5 16.5" />
      </svg>
    );
  }
  return (
    <svg {...common}>
      <rect x="6" y="5" width="28" height="30" />
      <path d="M6 14h28M6 24h28M12 9h3M12 19h3M12 29h3" />
      <path d="m24 16-3 4h4l-3 4" className="text-signal" stroke="currentColor" />
    </svg>
  );
}
