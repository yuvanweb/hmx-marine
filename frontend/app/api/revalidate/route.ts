import { createHmac, timingSafeEqual } from "node:crypto";
import { revalidatePath, revalidateTag } from "next/cache";
import { NextResponse } from "next/server";

const MAX_AGE_SECONDS = 300; // 5 minutes

export async function POST(request: Request) {
  const secret = process.env.NEXT_REVALIDATE_SECRET;
  if (!secret) {
    return NextResponse.json({ message: "Revalidation secret not configured." }, { status: 500 });
  }

  const timestampHeader = request.headers.get("X-HMX-Timestamp") ?? "";
  const signatureHeader = request.headers.get("X-HMX-Signature") ?? "";
  const timestamp = Number.parseInt(timestampHeader, 10);

  if (!Number.isFinite(timestamp) || Math.abs(Math.floor(Date.now() / 1000) - timestamp) > MAX_AGE_SECONDS) {
    return NextResponse.json({ message: "Expired or invalid timestamp." }, { status: 401 });
  }

  const rawBody = await request.text();
  const expected = createHmac("sha256", secret).update(`${timestamp}.${rawBody}`).digest("hex");

  const sigBuf = Buffer.from(signatureHeader, "utf8");
  const expBuf = Buffer.from(expected, "utf8");
  if (sigBuf.length !== expBuf.length || !timingSafeEqual(sigBuf, expBuf)) {
    return NextResponse.json({ message: "Invalid signature." }, { status: 401 });
  }

  let tags: string[] = [];
  try {
    const parsed = JSON.parse(rawBody) as { tags?: unknown };
    if (Array.isArray(parsed.tags)) {
      tags = parsed.tags.filter((t): t is string => typeof t === "string" && t.trim() !== "");
    }
  } catch {
    return NextResponse.json({ message: "Invalid JSON body." }, { status: 400 });
  }

  for (const tag of tags) {
    revalidateTag(tag, { expire: 0 });
  }
  revalidatePath("/", "layout");

  return NextResponse.json({ revalidated: true, tags });
}

