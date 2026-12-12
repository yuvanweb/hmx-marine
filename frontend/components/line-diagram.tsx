/**
 * Single-line diagram (generators → main switchboard → consumers) with animated
 * power flow. Pure SVG + CSS (see .hmx-* in globals.css); motion stops under
 * prefers-reduced-motion. aria-hidden — decorative.
 */
export function LineDiagram({ className = "" }: { className?: string }) {
  const gens = [70, 190, 310];
  const feeders = [40, 110, 180, 250, 320, 390];

  return (
    <svg viewBox="0 0 440 340" className={className} fill="none" aria-hidden focusable={false}>
      <g stroke="currentColor" strokeWidth="1.5" className="text-white/35">
        {gens.map((x, i) => (
          <g key={x}>
            <circle cx={x} cy={40} r={22} />
            {/* rotor marker */}
            <line x1={x} y1={40} x2={x} y2={24} className="hmx-spin text-signal/80" stroke="currentColor" style={{ animationDelay: `${i * -0.4}s` }} />
            <text x={x + 30} y={30} fill="currentColor" stroke="none" fontSize="12" fontFamily="var(--font-barlow)" fontWeight="600">
              G{i + 1}
            </text>
            <line x1={x} y1={62} x2={x} y2={96} />
            <rect x={x - 9} y={96} width={18} height={18} />
            <line x1={x - 9} y1={114} x2={x + 9} y2={96} />
            <line x1={x} y1={114} x2={x} y2={140} />
            <line x1={x} y1={62} x2={x} y2={140} className="hmx-flow text-signal" stroke="currentColor" strokeWidth="2" />
          </g>
        ))}
        <line x1={20} y1={140} x2={420} y2={140} strokeWidth="4" className="text-white/60" stroke="currentColor" />
        <line x1={20} y1={140} x2={420} y2={140} strokeWidth="2" className="hmx-flow-bus text-signal/70" stroke="currentColor" />
        <text x={436} y={130} textAnchor="end" fill="currentColor" stroke="none" fontSize="9" letterSpacing="1.5" fontFamily="var(--font-inter)">
          MSB 440V / 60HZ
        </text>
        {feeders.map((x, i) => (
          <g key={x}>
            <line x1={x} y1={140} x2={x} y2={176} />
            <circle cx={x} cy={184} r={5} />
            <circle cx={x} cy={184} r={2.5} fill="#ED9936" stroke="none" className="hmx-blink" style={{ animationDelay: `${i * 0.35}s` }} />
            <line x1={x} y1={189} x2={x} y2={230} />
            <line x1={x} y1={140} x2={x} y2={230} className="hmx-flow text-signal" stroke="currentColor" strokeWidth="2" style={{ animationDelay: `${i * -0.25}s` }} />
          </g>
        ))}
        <rect x={20} y={230} width={160} height={46} strokeDasharray="4 4" />
        <rect x={230} y={230} width={190} height={46} strokeDasharray="4 4" />
        <text x={100} y={258} textAnchor="middle" fill="currentColor" stroke="none" fontSize="10" letterSpacing="2" fontFamily="var(--font-inter)">
          IAS / AMS
        </text>
        <text x={325} y={258} textAnchor="middle" fill="currentColor" stroke="none" fontSize="10" letterSpacing="2" fontFamily="var(--font-inter)">
          ESB · VAMS · ICCP
        </text>
        <line x1={100} y1={276} x2={100} y2={310} />
        <line x1={325} y1={276} x2={325} y2={310} />
        <line x1={100} y1={310} x2={325} y2={310} strokeDasharray="2 5" />
      </g>
      <circle cx={190} cy={140} r={6} fill="#ED9936" />
      <circle cx={190} cy={140} r={12} stroke="#ED9936" strokeOpacity="0.45" className="hmx-ping" />
    </svg>
  );
}
