import type { NextConfig } from "next";

const nextConfig: NextConfig = {
  output: "export",
  trailingSlash: true,
  poweredByHeader: false,
  images: {
    // CMS photos are already WebP-encoded at 480/960/1600/2400 by Laravel;
    // the loader picks the nearest variant instead of re-optimising.
    loader: "custom",
    loaderFile: "./lib/image-loader.ts",
  },
};

export default nextConfig;
