<?php

declare(strict_types=1);

namespace App\Services;

/**
 * Normalises the admin "page sections" form against the page's existing structure.
 *
 * The seeded structure is the schema: editors change values, never keys, so a
 * crafted request cannot inject arbitrary JSON. All values are plain text.
 *  - string            → text input / textarea
 *  - list<string>      → textarea, one item per line   (input key "__lines")
 *  - list<array>       → repeatable rows, shaped like the first row; empty rows dropped
 *  - assoc array       → nested group
 */
final class SectionsNormalizer
{
    public function normalize(mixed $schema, mixed $input): mixed
    {
        if (is_array($schema) && array_is_list($schema)) {
            return $this->normalizeList($schema, $input);
        }

        if (is_array($schema)) {
            $out = [];
            foreach ($schema as $key => $value) {
                $out[$key] = $this->normalize($value, is_array($input) ? ($input[$key] ?? null) : null);
            }

            return $out;
        }

        return $this->text($input);
    }

    private function normalizeList(array $schema, mixed $input): array
    {
        $first = $schema[0] ?? '';

        if (! is_array($first)) {
            $lines = is_array($input) ? (string) ($input['__lines'] ?? '') : '';

            return array_values(array_filter(array_map(
                fn (string $l) => $this->text($l),
                preg_split('/\R/', $lines) ?: [],
            ), fn (string $l) => $l !== ''));
        }

        $rows = [];
        foreach (is_array($input) ? $input : [] as $row) {
            $normalized = $this->normalize($first, is_array($row) ? $row : []);
            if (array_filter($normalized, fn ($v) => $v !== '' && $v !== []) !== []) {
                $rows[] = $normalized;
            }
        }

        // A repeatable group keeps at least one row: the row shape is the schema.
        return $rows === [] ? $schema : $rows;
    }

    private function text(mixed $value): string
    {
        return is_scalar($value) ? trim(strip_tags((string) $value)) : '';
    }
}
