<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use App\Services\NextRevalidationService;

/**
 * Any save/delete queues the model's Next.js cache tags for on-demand ISR revalidation.
 * Models implement revalidationTags(); the Next.js fetch layer tags each request with
 * every tag whose data it embeds, so invalidation stays granular.
 */
trait RevalidatesFrontend
{
    public static function bootRevalidatesFrontend(): void
    {
        $queue = static function ($model): void {
            app(NextRevalidationService::class)->queue($model->revalidationTags());
        };

        static::saved($queue);
        static::deleted($queue);
    }

    /** @return list<string> */
    abstract public function revalidationTags(): array;
}
