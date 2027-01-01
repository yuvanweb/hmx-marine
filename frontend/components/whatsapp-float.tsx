import { whatsappUrl } from "@/lib/content";
import type { Settings } from "@/lib/types";
import { WhatsAppIcon } from "./icons";

/**
 * Global floating WhatsApp button. Server-rendered plain link, `position: fixed`
 * so it never shifts layout (zero CLS) and ships no client JavaScript.
 */
export function WhatsAppFloat({ settings }: { settings: Settings }) {
  if (!settings.whatsapp_enabled || !settings.whatsapp_phone_number) return null;

  const label = settings.whatsapp_button_label || "WhatsApp";

  return (
    <aside aria-label="WhatsApp port desk">
      <a
        href={whatsappUrl(settings.whatsapp_phone_number, settings.whatsapp_default_message)}
        target="_blank"
        rel="noopener noreferrer"
        title={label}
        aria-label={`${label} — chat on WhatsApp (opens in a new tab)`}
        className="group fixed right-4 bottom-4 z-40 flex h-14 w-14 items-center justify-center rounded-full bg-signal text-navy shadow-[0_8px_24px_rgb(6_43_22/0.35)] transition-all duration-200 hover:scale-105 hover:bg-signal-hover sm:right-6 sm:bottom-6"
      >
        <WhatsAppIcon size={28} />
      </a>
    </aside>
  );
}
