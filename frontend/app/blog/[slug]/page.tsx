import type { Metadata } from "next";
import Link from "next/link";
import { notFound } from "next/navigation";
import { Backdrop } from "@/components/backdrop";
import { CtaBand, JsonLd } from "@/components/blocks";
import { CmsImage } from "@/components/cms-image";
import { Gallery } from "@/components/gallery";
import { ArrowRightIcon, ClockIcon } from "@/components/icons";
import { MarineBackdrop } from "@/components/marine-backdrop";
import { getBlogPost, getSite } from "@/lib/api";
import { breadcrumbLd, crumbsFor } from "@/lib/seo";
import { blogImage } from "@/lib/topic-images";

type Props = {
  params: Promise<{ slug: string }>;
};

export async function generateStaticParams(): Promise<{ slug: string }[]> {
  return [];
}

export async function generateMetadata({ params }: Props): Promise<Metadata> {
  const { slug } = await params;
  const res = await getBlogPost(slug);
  if (!res) return { title: "Article Not Found" };
  return {
    title: res.data.seo.meta_title ?? res.data.title,
    description: res.data.seo.meta_description ?? res.data.excerpt ?? undefined,
  };
}

export default async function BlogPostPage({ params }: Props) {
  const { slug } = await params;
  const [site, res] = await Promise.all([getSite(), getBlogPost(slug)]);
  if (site.settings.blog_enabled === false || !res) {
    notFound();
  }

  const { data: post, related } = res;
  const postHero = post.hero ?? blogImage(post);
  const crumbs = [
    ...crumbsFor("Blog", "/blog"),
    { label: post.title, path: `/blog/${post.slug}` },
  ];

  return (
    <>
      <JsonLd data={breadcrumbLd(site.settings, crumbs)} />

      <article className="bg-white">
        <header className="relative isolate overflow-hidden border-b border-line bg-navy text-white">
          <Backdrop image={postHero} tone="hero" preload />
          <MarineBackdrop variant="chart" tone="navy" className="opacity-65" />
          <div aria-hidden className="grid-lines absolute inset-0" />
          <div aria-hidden className="absolute inset-y-0 left-0 w-1.5 bg-signal" />
          <div className="wrap hmx-hero-enter relative py-12 lg:py-16">
            <nav aria-label="Breadcrumb" className="mb-4 flex flex-wrap items-center gap-2 text-xs text-steel-light">
              <Link href="/" className="hover:text-white">Home</Link>
              <span>/</span>
              <Link href="/blog" className="hover:text-white">Blog</Link>
              <span>/</span>
              <span className="text-white">{post.title}</span>
            </nav>
            <div className="flex flex-wrap items-center gap-3 text-xs text-steel-light">
              {post.category && (
                <span className="bg-signal px-2.5 py-0.5 font-semibold tracking-wider text-navy uppercase">
                  {post.category}
                </span>
              )}
              <span className="inline-flex items-center gap-1.5">
                <ClockIcon size={14} /> {post.reading_minutes} min read
              </span>
              {post.author_name && <span>By {post.author_name}</span>}
              {post.published_at && (
                <time dateTime={post.published_at}>
                  {new Date(post.published_at).toLocaleDateString("en-GB", { day: "numeric", month: "short", year: "numeric" })}
                </time>
              )}
            </div>
            <h1 className="mt-4 max-w-4xl text-3xl text-white sm:text-4xl lg:text-5xl">{post.title}</h1>
            {post.excerpt && <p className="mt-4 max-w-3xl text-base leading-relaxed text-steel-light">{post.excerpt}</p>}
          </div>
        </header>

        <div className="wrap py-12 lg:py-16">
          <div data-reveal="zoom" className="relative mb-10 aspect-[16/9] max-w-4xl overflow-hidden border border-line bg-navy-deep">
            <CmsImage image={postHero} fill preload sizes="(min-width: 1024px) 60vw, 95vw" className="object-cover" />
          </div>

          {post.body && (
            <div data-reveal className="prose-cms max-w-3xl text-base leading-relaxed text-slate" dangerouslySetInnerHTML={{ __html: post.body }} />
          )}

          {post.gallery && post.gallery.length > 0 && (
            <div className="mt-12 max-w-4xl">
              <Gallery images={post.gallery} label="Article gallery" />
            </div>
          )}

          <div className="mt-12 border-t border-line pt-6">
            <Link href="/blog" className="link inline-flex items-center gap-2 text-sm">
              ← Back to all articles
            </Link>
          </div>
        </div>
      </article>

      {related.length > 0 && (
        <section aria-labelledby="related-posts" className="border-t border-line bg-mist">
          <div className="wrap py-14">
            <h2 id="related-posts" className="text-2xl">More Articles</h2>
            <ul data-reveal-stagger className="mt-6 grid gap-6 md:grid-cols-3">
              {related.map((item) => (
                <li key={item.slug}>
                  <Link href={`/blog/${item.slug}`} className="hmx-card flex h-full flex-col border border-line-strong bg-white p-6">
                    <span className="text-xs font-semibold tracking-wider text-ink uppercase">{item.category ?? "Article"}</span>
                    <h3 className="mt-2 text-lg font-semibold text-navy">{item.title}</h3>
                    <span className="link mt-auto inline-flex items-center gap-1 pt-4 text-sm">
                      Read <ArrowRightIcon size={15} />
                    </span>
                  </Link>
                </li>
              ))}
            </ul>
          </div>
        </section>
      )}

      <CtaBand
        settings={site.settings}
        title="Discuss your project or technical requirement"
        text="Our engineering team supports new installations, retrofits, troubleshooting, and AI monitoring worldwide."
        rfqHref="/contact"
        rfqLabel="Contact Us"
      />
    </>
  );
}
