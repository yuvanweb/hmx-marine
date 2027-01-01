import type { BlogPost, ImageMedia, Product, Service } from "./types";

function localImage(id: number, filename: string, alt: string, width = 1600, height = 900): ImageMedia {
  const url = `/images/${filename}`;
  return {
    id,
    kind: "image",
    collection: "topic-fallback",
    url,
    alt,
    caption: null,
    width,
    height,
    srcset: [{ width, url }],
  };
}

const IMAGES = {
  switchboard: localImage(9001, "switchboard-room.jpg", "Main marine switchboard and electrical distribution room"),
  controlRoom: localImage(9002, "engine-control-room.jpg", "Vessel engine control room and alarm monitoring consoles"),
  bridge: localImage(9003, "bridge-console.jpg", "Ship navigation bridge console and integrated marine electronics"),
  cableTray: localImage(9004, "engineer-cable-tray.jpg", "Marine electrical engineer installing and routing vessel cabling"),
  inspection: localImage(9005, "engineer-inspection.jpg", "Marine automation engineer performing onboard system troubleshooting"),
  cctv: localImage(9006, "cctv-monitoring.jpg", "Shipboard CCTV monitoring for fire, smoke, and PPE safety alerts"),
  drawings: localImage(9007, "design-drawings.jpg", "Marine electrical engineering schematics and system design plans"),
  dryDock: localImage(9008, "newbuild-dry-dock.jpg", "Vessel in dry dock for electrical retrofit and commissioning"),
  pipework: localImage(9009, "pipework-valves.jpg", "Engine room instrumentation, sensors, and fluid control pipework"),
  shipAtSea: localImage(9010, "ship-at-sea.jpg", "Commercial vessel underway at sea supported by HMX Marine"),
  uaeLogistics: localImage(9011, "uae-port-logistics.jpg", "UAE port terminal and marine spare parts logistics operations"),
  aiTelemetry: localImage(9012, "ai-energy-telemetry.jpg", "Digital shipboard energy efficiency and automated fault telemetry"),
  aboutTeam: localImage(9013, "engineer-inspection.jpg", "HMX Marine electrical engineers inspecting vessel automation panels"),
} as const;

const DIVISION_MAP: Record<string, ImageMedia> = {
  "marine-industrial-automation": IMAGES.controlRoom,
  "electrical-engineering-project-execution": IMAGES.switchboard,
  "troubleshooting-technical-support": IMAGES.inspection,
  "ai-solutions-marine-industrial": IMAGES.cctv,
  "logistics-transportation-uae": IMAGES.uaeLogistics,
  // Legacy division slugs
  "marine-electrical-automation": IMAGES.switchboard,
  "vessel-inspection-survey": IMAGES.inspection,
  "marine-spare-parts-ship-stores": IMAGES.uaeLogistics,
};

const PAGE_HERO_MAP: Record<string, ImageMedia> = {
  about: IMAGES.aboutTeam,
  services: IMAGES.switchboard,
  "ai-solutions": IMAGES.cctv,
  blog: IMAGES.bridge,
  contact: IMAGES.uaeLogistics,
};

const PAGE_BACKGROUND_MAP: Record<string, ImageMedia[]> = {
  home: [IMAGES.controlRoom, IMAGES.shipAtSea],
  about: [IMAGES.shipAtSea, IMAGES.dryDock],
  services: [IMAGES.controlRoom, IMAGES.cableTray],
  "ai-solutions": [IMAGES.aiTelemetry, IMAGES.cctv],
  blog: [IMAGES.bridge, IMAGES.shipAtSea],
  contact: [IMAGES.uaeLogistics, IMAGES.shipAtSea],
};

export function divisionImage(slug: string): ImageMedia {
  return DIVISION_MAP[slug] ?? IMAGES.shipAtSea;
}

export function pageHeroImage(slug: string): ImageMedia | null {
  return PAGE_HERO_MAP[slug] ?? null;
}

export function pageBackground(slug: string, index = 0): ImageMedia | null {
  const list = PAGE_BACKGROUND_MAP[slug];
  if (!list || list.length === 0) return null;
  return list[index] ?? list[0];
}

export function serviceImage(service: Pick<Service, "slug" | "name" | "system_group" | "track" | "division">): ImageMedia {
  const key = `${service.slug} ${service.name} ${service.system_group ?? ""}`.toLowerCase();

  if (key.includes("cctv") || key.includes("fire") || key.includes("smoke") || key.includes("ppe")) {
    return IMAGES.cctv;
  }
  if (key.includes("energy") || key.includes("efficiency")) {
    return IMAGES.aiTelemetry;
  }
  if (key.includes("fault") || key.includes("diagnosis") || key.includes("ai")) {
    return service.track === "ai" ? IMAGES.aiTelemetry : IMAGES.cctv;
  }
  if (key.includes("switchboard") || key.includes("power") || key.includes("distribution") || key.includes("ups")) {
    return IMAGES.switchboard;
  }
  if (key.includes("plc") || key.includes("scada") || key.includes("ams") || key.includes("ias") || key.includes("vams")) {
    return IMAGES.controlRoom;
  }
  if (key.includes("bridge") || key.includes("navigation") || key.includes("gmdss") || key.includes("radar")) {
    return IMAGES.bridge;
  }
  if (key.includes("cable") || key.includes("retrofit") || key.includes("installation") || key.includes("execution")) {
    return IMAGES.cableTray;
  }
  if (key.includes("calibrat") || key.includes("sensor") || key.includes("instrument") || key.includes("valve") || key.includes("boiler")) {
    return IMAGES.pipework;
  }
  if (key.includes("troubleshoot") || key.includes("inspection") || key.includes("survey") || key.includes("commission")) {
    return IMAGES.inspection;
  }
  if (key.includes("design") || key.includes("engineering") || key.includes("schematic")) {
    return IMAGES.drawings;
  }
  if (key.includes("logistic") || key.includes("transport") || key.includes("spare") || key.includes("supply")) {
    return IMAGES.uaeLogistics;
  }

  return service.division?.slug ? divisionImage(service.division.slug) : IMAGES.shipAtSea;
}

export function blogImage(post: Pick<BlogPost, "slug" | "category" | "title">): ImageMedia {
  const key = `${post.slug} ${post.category ?? ""} ${post.title}`.toLowerCase();

  if (key.includes("cctv") || key.includes("fire") || key.includes("smoke") || key.includes("ai")) {
    return IMAGES.cctv;
  }
  if (key.includes("ams") || key.includes("plc") || key.includes("scada") || key.includes("automation")) {
    return IMAGES.controlRoom;
  }
  if (key.includes("switchboard") || key.includes("electrical")) {
    return IMAGES.switchboard;
  }
  if (key.includes("logistic") || key.includes("uae") || key.includes("port")) {
    return IMAGES.uaeLogistics;
  }

  return IMAGES.bridge;
}

const PRODUCT_IMAGE_SLUGS = new Set([
  "tsuruga-tme-45a-valve-indicator",
  "volvo-yanmar-engine-control-units",
  "wartsila-iom-20-ccm-30-modules",
  "damcos-danfoss-remote-valve-control",
  "marine-fire-flame-detectors",
  "detector-test-calibration-kit",
  "intrinsically-safe-marine-cameras",
  "cgf-165-projection-compass",
  "cpt-130b-table-compass-repeater",
  "karl-marine-fuel-flow-meter",
  "marine-purifiers-separators",
  "gydy-oil-supply-hydrophores",
  "plate-heat-exchanger-fwg-spares",
  "marine-compressors-spares",
  "marine-boiler-burner-spares",
  "marine-centrifugal-screw-pumps",
  "marine-ship-valves-strainers",
  "daihatsu-yanmar-engine-spares",
  "man-bw-wartsila-engine-spares",
  "marine-engine-crankshaft-valves",
  "iccp-cathodic-protection",
  "mgps-marine-growth-prevention",
  "marine-deck-machinery",
]);

export function productImage(product: Pick<Product, "slug" | "name" | "category">): ImageMedia {
  if (PRODUCT_IMAGE_SLUGS.has(product.slug)) {
    return localImage(9100, `products/${product.slug}.webp`, product.name, 800, 500);
  }

  const key = `${product.slug} ${product.name} ${product.category?.slug ?? ""}`.toLowerCase();

  if (key.includes("cctv") || key.includes("camera") || key.includes("fire") || key.includes("smoke")) {
    return IMAGES.cctv;
  }
  if (key.includes("plc") || key.includes("hmi") || key.includes("automation")) {
    return IMAGES.controlRoom;
  }
  if (key.includes("breaker") || key.includes("acb") || key.includes("avr") || key.includes("switchgear") || key.includes("ups")) {
    return IMAGES.switchboard;
  }
  if (key.includes("level") || key.includes("transmitter") || key.includes("sensor") || key.includes("thermocouple") || key.includes("temperature")) {
    return IMAGES.pipework;
  }

  return IMAGES.uaeLogistics;
}

export const SECTION_IMAGES = {
  aboutOverview: IMAGES.aboutTeam,
  vision: IMAGES.drawings,
  mission: IMAGES.dryDock,
  aiShowcase: IMAGES.aiTelemetry,
  portDesk: IMAGES.uaeLogistics,
} as const;
