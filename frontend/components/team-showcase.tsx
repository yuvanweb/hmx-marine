"use client";

import Image from "next/image";
import { useState } from "react";

export type TeamMember = {
  name: string;
  designation: string;
  degree: string;
  photo: string;
  focus?: string;
};

/**
 * Editorial "Our Team" showcase with smooth hover/tap spotlight,
 * credential slide-up overlay, and staggered entrance animation.
 */
export function TeamShowcase({ members }: { members: readonly TeamMember[] }) {
  const [activeName, setActiveName] = useState<string | null>(null);

  return (
    <ul data-reveal-stagger className="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
      {members.map((member, index) => {
        const isActive = activeName === member.name;
        const isLead = index === 0;

        return (
          <li
            key={member.name}
            onClick={() => setActiveName(isActive ? null : member.name)}
            className={`group relative flex cursor-pointer flex-col overflow-hidden rounded-2xl border bg-white shadow-sm transition-all duration-300 ease-out hover:-translate-y-1.5 hover:shadow-xl ${
              isActive ? "border-signal ring-2 ring-signal/25" : "border-slate-200/90 hover:border-navy/40"
            }`}
          >
            {/* Portrait Stage */}
            <div className="relative aspect-[4/4.3] overflow-hidden bg-gradient-to-b from-[#0A4222] to-[#062b16]">
              <Image
                src={member.photo}
                alt={`${member.name} — ${member.designation}`}
                fill
                unoptimized
                sizes="(min-width: 1280px) 23vw, (min-width: 1024px) 30vw, (min-width: 640px) 46vw, 92vw"
                className="object-cover object-top transition-transform duration-700 ease-out group-hover:scale-[1.06]"
              />

              {/* Subtle bottom vignette */}
              <div
                aria-hidden
                className="pointer-events-none absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-[#062b16]/90 via-[#062b16]/35 to-transparent"
              />

              {/* Leadership badge on first card */}
              {isLead && (
                <span className="absolute top-3 left-3 rounded-full bg-signal px-2.5 py-0.5 text-[11px] font-semibold tracking-wide text-navy shadow-sm">
                  Leadership
                </span>
              )}

              {/* Animated Credential Slide-Up Pill on Hover / Tap */}
              <div
                className={`absolute inset-x-3 bottom-3 rounded-xl border border-white/15 bg-[#0A4222]/85 px-3.5 py-2.5 text-white backdrop-blur-md transition-all duration-300 ease-out ${
                  isActive
                    ? "translate-y-0 opacity-100"
                    : "translate-y-3 opacity-0 group-hover:translate-y-0 group-hover:opacity-100"
                }`}
              >
                <p className="text-[11px] font-semibold tracking-wider text-signal uppercase">Credentials</p>
                <p className="mt-0.5 text-xs leading-snug text-white/95">{member.degree}</p>
              </div>
            </div>

            {/* Card Content */}
            <div className="relative flex flex-1 flex-col p-5">
              {/* Animated top accent line */}
              <span
                aria-hidden
                className={`absolute top-0 left-0 h-0.5 bg-signal transition-all duration-500 ease-out ${
                  isActive ? "w-full" : "w-0 group-hover:w-full"
                }`}
              />
              <h3 className="font-display text-lg font-bold tracking-tight text-navy transition-colors group-hover:text-[#0A4222]">
                {member.name}
              </h3>
              <p className="mt-1 text-sm font-medium leading-snug text-ink">{member.designation}</p>
              <p className="mt-3 line-clamp-1 text-xs text-steel sm:hidden">{member.degree}</p>
            </div>
          </li>
        );
      })}
    </ul>
  );
}

