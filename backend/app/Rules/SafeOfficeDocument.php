<?php

declare(strict_types=1);

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;
use ZipArchive;

/**
 * Requisition / BOM upload: PDF, XLSX or DOCX verified by content, not extension.
 * - PDF must start with "%PDF-".
 * - XLSX/DOCX must be a real OOXML zip with the matching part (xl/ or word/)
 *   and no VBA macro project (rejects renamed .xlsm/.docm).
 */
class SafeOfficeDocument implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! $value instanceof UploadedFile || ! $value->isValid()) {
            $fail('The requisition file could not be uploaded.');

            return;
        }

        $ext = strtolower($value->getClientOriginalExtension());
        $path = $value->getRealPath();
        if ($path === false || ! is_readable($path)) {
            $fail('The requisition file could not be read.');

            return;
        }
        // Fail closed: a file that cannot be read (e.g. locked by antivirus) is rejected.
        $sniffed = (string) @(new \finfo(FILEINFO_MIME_TYPE))->file($path);
        $allowed = config('hmx.rfq.attachment_mimes');

        if (! isset($allowed[$ext]) || ! in_array($sniffed, $allowed[$ext], true)) {
            $fail('Requisition files must be PDF, XLSX or DOCX.');

            return;
        }

        $ok = match ($ext) {
            'pdf' => $this->isPdf($path),
            'xlsx' => $this->isOoxml($path, 'xl/'),
            'docx' => $this->isOoxml($path, 'word/'),
            default => false,
        };

        if (! $ok) {
            $fail('The requisition file is not a valid '.strtoupper($ext).' document (macro-enabled files are not accepted).');
        }
    }

    private function isPdf(string $path): bool
    {
        $h = @fopen($path, 'rb');
        $head = $h ? (string) fread($h, 5) : '';
        if ($h) {
            fclose($h);
        }

        return $head === '%PDF-';
    }

    private function isOoxml(string $path, string $partPrefix): bool
    {
        $zip = new ZipArchive;
        if ($zip->open($path, ZipArchive::RDONLY) !== true) {
            return false;
        }

        try {
            if ($zip->locateName('[Content_Types].xml') === false) {
                return false;
            }
            $hasPart = false;
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $name = (string) $zip->getNameIndex($i);
                if (stripos($name, 'vbaProject.bin') !== false) {
                    return false;
                }
                if (str_starts_with($name, $partPrefix)) {
                    $hasPart = true;
                }
            }

            return $hasPart;
        } finally {
            $zip->close();
        }
    }
}
