import type { Metadata } from "next";
import Link from "next/link";
import { notFound } from "next/navigation";
import { CtaBand, JsonLd, SectionHeading } from "@/components/blocks";
import { CmsImage } from "@/components/cms-image";
import { ArrowRightIcon, ClockIcon } from "@/components/icons";
import { MarineBackdrop } from "@/components/marine-backdrop";
import { PageHero } from "@/components/page-hero";
import { getBlogPosts, getPage, getSite } from "@/lib/api";
import { section, text } from "@/lib/content";
import { breadcrumbLd, crumbsFor, pageMetadata } from "@/lib/seo";
import { blogImage, pageBackground, pageHeroImage } from "@/lib/topic-images";

export function generateMetadata(): Promise<Metadata> {
  return pageMetadata("blog");
}

export default async function BlogIndexPage() {
  const [site, blogRes] = await Promise.all([getSite(), getBlogPosts()]);
  if (site.settings.blog_enabled === false || !blogRes) {
    notFound();
  }

  const { data: page } = await getPage("blog");
  const crumbs = crumbsFor(page.nav_label, page.path);
  const posts = blogRes.data ?? [];

  return (
    <>
      <PageHero
        page={page}
        crumbs={crumbs}
        marineVariant="chart"
        heroFallback={pageHeroImage("blog")}
        backgroundFallback={pageBackground("blog", 0)}
      />
      <JsonLd data={breadcrumbLd(site.settings, crumbs)} />

      <section aria-labelledby="blog-list-title" className="relative overflow-hidden bg-white">
        <MarineBackdrop variant="chart" tone="light" />
        <div className="wrap relative py-16 lg:py-20">
          <SectionHeading
            id="blog-list-title"
            eyebrow="Technical Journal"
            title={text(section(page.sections, "list"), "title", "Latest Articles")}
          />

          {posts.length === 0 ? (
            <p className="mt-8 border border-line bg-mist p-8 text-steel">No articles published yet.</p>
          ) : (
            <ul data-reveal-stagger className="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
              {posts.map((post) => {
                const postHero = post.hero ?? blogImage(post);
                return (
                <li key={post.slug}>
                  <Link
                    href={`/blog/${post.slug}`}
                    className="hmx-card group flex h-full flex-col border border-line-strong bg-white"
                  >
                    <div className="relative aspect-[16/9] overflow-hidden border-b border-line bg-navy-deep">
                      <CmsImage
                        image={postHero}
                        fill
                        sizes="(min-width: 1024px) 30vw, (min-width: 768px) 46vw, 92vw"
                        className="object-cover transition-transform duration-500 group-hover:scale-[1.03]"
                      />
                    </div>
                    <div className="flex flex-1 flex-col p-6">
                      <div className="flex items-center justify-between gap-2 text-xs text-steel">
                        <span className="font-semibold tracking-wider text-ink uppercase">{post.category ?? "Article"}</span>
                        <span className="inline-flex items-center gap-1 tabular-nums">
                          <ClockIcon size={13} /> {post.reading_minutes} min read
                        </span>
                      </div>
                      <h3 className="mt-3 text-xl font-semibold text-navy group-hover:text-ink">{post.title}</h3>
                      {post.excerpt && <p className="mt-2.5 line-clamp-3 text-sm text-steel">{post.excerpt}</p>}
                      <div className="mt-auto flex items-center justify-between pt-5 text-xs text-steel">
                        <span>{post.author_name ?? "HMX Engineering Team"}</span>
                        <span className="link inline-flex items-center gap-1 text-sm">
                          Read <ArrowRightIcon size={15} />
                        </span>
                      </div>
                    </div>
                  </Link>
                </li>
                );
              })}
            </ul>
          )}
        </div>
      </section>

      <CtaBand
        settings={site.settings}
        background={page.backgrounds?.[0] ?? pageBackground("blog", 1)}
        title="Have an engineering or AI question?"
        text="Reach our technical team for vessel retrofits, automation, instrumentation, AI monitoring, or spare parts."
        rfqHref="/contact"
        rfqLabel="Contact Us"
      />
    </>
  );
}

