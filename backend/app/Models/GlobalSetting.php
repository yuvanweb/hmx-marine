<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\RevalidatesFrontend;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

#[Fillable(['key', 'value', 'type', 'group', 'label', 'help', 'sort_order'])]
class GlobalSetting extends Model
{
    use RevalidatesFrontend;

    public const CACHE_KEY = 'hmx.global_settings';

    /**
     * All settings as typed key => value, cached until any setting is saved.
     *
     * @return array<string, mixed>
     */
    public static function allTyped(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, function (): array {
            return static::query()->orderBy('sort_order')->get()
                ->mapWithKeys(fn (self $s) => [$s->key => $s->typedValue()])
                ->all();
        });
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return self::allTyped()[$key] ?? $default;
    }

    public static function flushCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    public function typedValue(): mixed
    {
        return match ($this->type) {
            'bool' => filter_var($this->value, FILTER_VALIDATE_BOOLEAN),
            'json' => $this->value === null ? null : json_decode($this->value, true),
            default => $this->value,
        };
    }

    protected static function booted(): void
    {
        static::saved(fn () => self::flushCache());
        static::deleted(fn () => self::flushCache());
    }

    /** @return list<string> */
    public function revalidationTags(): array
    {
        return ['settings'];
    }
}
