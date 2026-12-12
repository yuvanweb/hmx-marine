<?php

declare(strict_types=1);

namespace App\Enums;

enum Urgency: string
{
    case Standard = 'standard';
    case UrgentPortCall = 'urgent_port_call';

    public function label(): string
    {
        return match ($this) {
            self::Standard => 'Standard Quote',
            self::UrgentPortCall => '24/7 Urgent Port Call',
        };
    }

    /** @return array<string, string> */
    public static function options(): array
    {
        return array_combine(
            array_map(fn (self $c) => $c->value, self::cases()),
            array_map(fn (self $c) => $c->label(), self::cases()),
        );
    }
}
