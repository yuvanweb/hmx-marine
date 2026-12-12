<?php

declare(strict_types=1);

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * IMO ship identification number: 7 digits where the last is a check digit —
 * (d1×7 + d2×6 + d3×5 + d4×4 + d5×3 + d6×2) mod 10 = d7.
 * Accepts an optional "IMO" prefix; pass normalize() output to storage.
 */
class ImoNumber implements ValidationRule
{
    public static function normalize(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }
        $digits = preg_replace('/^\s*IMO\s*/i', '', trim($value)) ?? '';
        $digits = preg_replace('/\s+/', '', $digits) ?? '';

        return $digits === '' ? null : $digits;
    }

    public static function isValid(string $digits): bool
    {
        if (! preg_match('/^\d{7}$/', $digits)) {
            return false;
        }
        $sum = 0;
        for ($i = 0; $i < 6; $i++) {
            $sum += (int) $digits[$i] * (7 - $i);
        }

        return $sum % 10 === (int) $digits[6];
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $digits = self::normalize(is_string($value) ? $value : null);
        if ($digits !== null && ! self::isValid($digits)) {
            $fail('Enter a valid 7-digit IMO number (check digit does not match).');
        }
    }
}
