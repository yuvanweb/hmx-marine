<?php

declare(strict_types=1);

namespace App\Services;

use App\Jobs\RevalidateFrontendJob;
use Illuminate\Support\Facades\Cache;

/**
 * Collects Next.js cache tags touched during a request / command and dispatches
 * one signed revalidation job when the app terminates (or on explicit flush()).
 *
 * Signature contract (verified by Next.js POST /api/revalidate):
 *   X-HMX-Timestamp: unix seconds
 *   X-HMX-Signature: hex(HMAC-SHA256(secret, "{timestamp}.{raw body}"))
 */
final class NextRevalidationService
{
    /** @var array<string, true> */
    private array $pending = [];

    private bool $hooked = false;

    /** @param  list<string>  $tags */
    public function queue(array $tags): void
    {
        foreach ($tags as $tag) {
            $this->pending[$tag] = true;
        }

        if (! $this->hooked) {
            $this->hooked = true;
            app()->terminating(fn () => $this->flush());
        }
    }

    /** @return list<string> */
    public function pending(): array
    {
        return array_keys($this->pending);
    }

    public function flush(): void
    {
        if ($this->pending === []) {
            return;
        }

        $tags = array_keys($this->pending);
        $this->pending = [];

        $this->flushLocalCache($tags);

        if (! $this->isConfigured()) {
            return;
        }

        RevalidateFrontendJob::dispatch($tags);
    }

    /** Clear Laravel-level API payload caches that overlap with the given Next.js tags. */
    private function flushLocalCache(array $tags): void
    {
        $siteKeys = ['settings', 'pages', 'divisions', 'compliance', 'workflow', 'media'];
        if (array_intersect($tags, $siteKeys) !== []) {
            Cache::forget('api.site.v1');
        }

        $pageKeys = ['pages', 'services', 'catalog', 'media', 'workflow', 'compliance'];
        if (array_intersect($tags, $pageKeys) !== []) {
            foreach (['home', 'about', 'electrical-automation', 'vessel-inspection', 'spare-parts-stores', 'contact'] as $slug) {
                Cache::forget("api.related.{$slug}.v1");
            }
        }
    }

    public function isConfigured(): bool
    {
        return filled(config('hmx.revalidate.url')) && filled(config('hmx.revalidate.secret'));
    }

    /** @return array{body: string, headers: array<string, string>} */
    public static function sign(array $payload, string $secret, ?int $timestamp = null): array
    {
        $timestamp ??= time();
        $body = json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);

        return [
            'body' => $body,
            'headers' => [
                'X-HMX-Timestamp' => (string) $timestamp,
                'X-HMX-Signature' => hash_hmac('sha256', $timestamp.'.'.$body, $secret),
            ],
        ];
    }
}
