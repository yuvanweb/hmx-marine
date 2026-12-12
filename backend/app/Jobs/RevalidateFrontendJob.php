<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Services\NextRevalidationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;

class RevalidateFrontendJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 5;

    /** @param  list<string>  $tags */
    public function __construct(public array $tags) {}

    /** @return list<int> */
    public function backoff(): array
    {
        return [10, 30, 60, 180];
    }

    public function handle(): void
    {
        $url = (string) config('hmx.revalidate.url');
        $secret = (string) config('hmx.revalidate.secret');
        if ($url === '' || $secret === '') {
            return;
        }

        $signed = NextRevalidationService::sign(['tags' => $this->tags], $secret);

        Http::timeout((int) config('hmx.revalidate.timeout', 5))
            ->withHeaders($signed['headers'])
            ->withBody($signed['body'], 'application/json')
            ->post($url)
            ->throw();
    }
}
