import { createHmac, timingSafeEqual } from "node:crypto";
import { revalidateTag } from "next/cache";

/**
 * On-demand revalidation webhook called by Laravel (NextRevalidationService).
 *   Headers: X-HMX-Timestamp (unix s), X-HMX-Signature = hex HMAC-SHA256(secret, "{ts}.{rawBody}")
 *   Body:    {"tags": ["page:home", "settings", ...]}
 */

const MAX_SKEW_SECONDS = 300;
const MAX_BODY_BYTES = 16 * 1024;
const MAX_TAGS = 100;
const TAG_PATTERN = /^[a-z][a-z0-9_-]{0,40}(:[a-z0-9][a-z0-9._-]{0,120})?$/i;

function reply(status: number, body: Record<string, unknown>) {
  return Response.json(body, { status, headers: { "Cache-Control": "no-store" } });
}

function validSignature(secret: string, timestamp: string, raw: string, signature: string): boolean {
  const expected = createHmac("sha256", secret).update(`${timestamp}.${raw}`).digest();
  if (!/^[0-9a-f]{64}$/i.test(signature)) return false;
  const given = Buffer.from(signature, "hex");
  return given.length === expected.length && timingSafeEqual(given, expected);
}

export async function POST(request: Request) {
  const secret = process.env.NEXT_REVALIDATE_SECRET;
  if (!secret || secret.length < 32) {
    return reply(503, { message: "Revalidation is not configured." });
  }

  const timestamp = request.headers.get("x-hmx-timestamp") ?? "";
  const signature = request.headers.get("x-hmx-signature") ?? "";
  if (!/^\d{9,11}$/.test(timestamp) || Math.abs(Date.now() / 1000 - Number(timestamp)) > MAX_SKEW_SECONDS) {
    return reply(401, { message: "Invalid or expired timestamp." });
  }

  const declared = Number(request.headers.get("content-length") ?? 0);
  if (declared > MAX_BODY_BYTES) {
    return reply(413, { message: "Payload too large." });
  }
  const raw = await request.text();
  if (raw.length > MAX_BODY_BYTES) {
    return reply(413, { message: "Payload too large." });
  }

  if (!validSignature(secret, timestamp, raw, signature)) {
    return reply(401, { message: "Invalid signature." });
  }

  let tags: unknown;
  try {
    tags = (JSON.parse(raw) as { tags?: unknown }).tags;
  } catch {
    return reply(400, { message: "Body must be JSON." });
  }
  if (!Array.isArray(tags) || tags.length === 0 || tags.length > MAX_TAGS || !tags.every((t) => typeof t === "string" && TAG_PATTERN.test(t))) {
    return reply(422, { message: "tags must be a non-empty array of valid cache tags." });
  }

  const unique = [...new Set(tags as string[])];
  for (const tag of unique) {
    // Webhook semantics: expire immediately so the next request fetches fresh CMS data.
    revalidateTag(tag, { expire: 0 });
  }

  return reply(200, { revalidated: unique, at: Math.floor(Date.now() / 1000) });
}
