<?php

declare(strict_types=1);

namespace App\Enums;

enum ClientRole: string
{
    case Superintendent = 'superintendent';
    case ChiefEngineer = 'chief_engineer';
    case ShipOwner = 'ship_owner';
    case VesselAgent = 'vessel_agent';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Superintendent => 'Superintendent',
            self::ChiefEngineer => 'Chief Engineer',
            self::ShipOwner => 'Ship Owner',
            self::VesselAgent => 'Vessel Agent',
            self::Other => 'Other',
        };
    }

    /** "Other" sends a general enquiry: no vessel, port call, urgency, catalog items or requisition file. */
    public function submitsRfq(): bool
    {
        return $this !== self::Other;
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
