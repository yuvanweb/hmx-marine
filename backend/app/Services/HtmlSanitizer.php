<?php

declare(strict_types=1);

namespace App\Services;

use Mews\Purifier\Facades\Purifier;

/**
 * Single entry point for CMS rich text: everything is purified before it is saved.
 */
final class HtmlSanitizer
{
    public function clean(?string $html): ?string
    {
        if ($html === null || trim($html) === '') {
            return null;
        }

        $clean = trim((string) Purifier::clean($html, 'hmx'));

        return $clean === '' ? null : $clean;
    }

    /** Strip all markup — for plain-text fields that must never carry HTML. */
    public function plain(?string $text): ?string
    {
        if ($text === null) {
            return null;
        }

        $plain = trim(strip_tags($text));

        return $plain === '' ? null : $plain;
    }
}
