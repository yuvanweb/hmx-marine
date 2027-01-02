"use client";

import Image from "next/image";
import { useState } from "react";

type CardProps = {
  title: string;
  body: string;
  note?: string;
  imageSrc: string;
};

function InteractiveCard({ title, body, note, imageSrc }: CardProps) {
  const [active, setActive] = useState(false);

  return (
    <article
      tabIndex={0}
      onMouseEnter={() => setActive(true)}
      onMouseLeave={() => setActive(false)}
      onFocus={() => setActive(true)}
      onBlur={() => setActive(false)}
      onClick={() => setActive((prev) => !prev)}
      className="hmx-card relative isolate flex min-h-[17rem] cursor-pointer flex-col justify-center overflow-hidden border border-line-strong bg-white p-6 focus-visible:outline-2 focus-visible:outline-signal sm:min-h-[19rem] sm:p-8 lg:min-h-[21rem] lg:p-10"
    >
      <div
        aria-hidden
        className={`pointer-events-none absolute inset-0 flex items-center justify-center p-6 transition-all duration-500 ease-out ${
          active ? "scale-110 opacity-[0.11]" : "scale-100 opacity-100"
        }`}
      >
        <Image
          src={imageSrc}
          alt={title}
          width={420}
          height={420}
          unoptimized
          className="h-full max-h-64 w-auto object-contain sm:max-h-72"
        />
      </div>

      <div
        className={`relative z-10 transition-all duration-500 ease-out ${
          active ? "translate-y-0 opacity-100" : "pointer-events-none translate-y-3 opacity-0"
        }`}
      >
        <h2 className="text-2xl sm:text-3xl">{title}</h2>
        <p className="mt-4 text-justify text-base font-medium leading-relaxed text-navy sm:text-lg">{body}</p>
        {note && (
          <p className="mt-4 border-t border-line pt-4 text-justify text-sm font-medium leading-relaxed text-navy/85 sm:text-base">
            {note}
          </p>
        )}
      </div>
    </article>
  );
}

export function VisionMissionCards({
  visionTitle,
  visionText,
  missionTitle,
  missionText,
  missionNote,
}: {
  visionTitle: string;
  visionText: string;
  missionTitle: string;
  missionText: string;
  missionNote?: string;
}) {
  return (
    <div className="grid gap-6 md:grid-cols-2">
      <InteractiveCard
        title={visionTitle}
        body={visionText}
        imageSrc="/images/about-vision-bg.png"
      />
      <InteractiveCard
        title={missionTitle}
        body={missionText}
        note={missionNote}
        imageSrc="/images/about-mission-bg.png"
      />
    </div>
  );
}
