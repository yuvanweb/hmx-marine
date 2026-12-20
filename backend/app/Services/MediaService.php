<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Media;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Intervention\Image\ImageManager;
use Throwable;

/**
 * Upload pipeline for CMS photos and documents.
 *
 * Images: magic-byte MIME check → dimension sanity check → decode (auto-orient) →
 * re-encode to WebP at several widths. Re-encoding discards EXIF/GPS metadata and any
 * payload appended to the file; the original upload is never stored.
 * Documents: PDF only, magic-byte verified. All names are random UUIDs with a fixed,
 * non-executable extension.
 */
final class MediaService
{
    private const MAX_PIXELS = 40_000_000; // ~ 8000 × 5000; guards decompression bombs

    public function __construct(private readonly ImageManager $images) {}

    public static function make(): self
    {
        return new self(ImageManager::gd());
    }

    public function storeImage(
        UploadedFile $file,
        Model $owner,
        string $collection = 'gallery',
        ?string $alt = null,
        ?string $caption = null,
        ?int $userId = null,
    ): Media {
        $mime = $this->sniff($file);
        if (! in_array($mime, config('hmx.media.image_mimes'), true)) {
            throw ValidationException::withMessages(['file' => 'Only JPEG, PNG or WebP photos are accepted.']);
        }

        $info = @getimagesize($file->getRealPath());
        if ($info === false || $info[0] < 1 || $info[1] < 1 || $info[0] * $info[1] > self::MAX_PIXELS) {
            throw ValidationException::withMessages(['file' => 'The photo could not be read or is too large (max 40 megapixels).']);
        }

        try {
            $image = $this->images->read($file->getRealPath());
        } catch (Throwable) {
            throw ValidationException::withMessages(['file' => 'The photo file is damaged or not a real image.']);
        }

        $disk = Storage::disk(config('hmx.media.disk'));
        $base = 'media/'.now()->format('Y/m').'/'.Str::uuid()->toString();
        $quality = (int) config('hmx.media.webp_quality', 80);
        $sourceWidth = $image->width();

        $widths = array_values(array_filter(config('hmx.media.image_widths'), fn (int $w) => $w < $sourceWidth));
        $widths[] = min($sourceWidth, max(config('hmx.media.image_widths')));
        $widths = array_values(array_unique($widths));
        sort($widths);

        $variants = [];
        $primary = null;
        $written = [];

        try {
            foreach ($widths as $width) {
                $variant = (clone $image)->scaleDown(width: $width);
                $path = "{$base}-{$width}.webp";
                $disk->put($path, (string) $variant->toWebp($quality), ['visibility' => 'public']);
                $written[] = $path;
                $variants[(string) $width] = $path;

                if ($width <= 1600 || $primary === null) {
                    $primary = ['path' => $path, 'w' => $variant->width(), 'h' => $variant->height()];
                }
            }

            return DB::transaction(fn () => $owner->media()->create([
                'collection' => $collection,
                'kind' => 'image',
                'disk' => config('hmx.media.disk'),
                'path' => $primary['path'],
                'variants' => $variants,
                'original_name' => $this->safeOriginalName($file),
                'mime_type' => 'image/webp',
                'size_bytes' => $disk->size($primary['path']),
                'width' => $primary['w'],
                'height' => $primary['h'],
                'alt' => $alt !== null ? Str::limit(strip_tags($alt), 250, '') : null,
                'caption' => $caption !== null ? Str::limit(strip_tags($caption), 250, '') : null,
                'sort_order' => $this->nextSortOrder($owner, $collection),
                'uploaded_by' => $userId,
            ]));
        } catch (Throwable $e) {
            $disk->delete($written);
            throw $e;
        }
    }

    public function storeDocument(
        UploadedFile $file,
        Model $owner,
        string $collection = 'datasheet',
        ?string $title = null,
        ?int $userId = null,
    ): Media {
        $mime = $this->sniff($file);
        if (! in_array($mime, config('hmx.media.document_mimes'), true) || ! $this->hasPdfSignature($file)) {
            throw ValidationException::withMessages(['file' => 'Only PDF documents are accepted.']);
        }

        $disk = Storage::disk(config('hmx.media.disk'));
        $path = 'documents/'.now()->format('Y/m').'/'.Str::uuid()->toString().'.pdf';
        $disk->putFileAs(dirname($path), $file, basename($path), ['visibility' => 'public']);

        return $owner->media()->create([
            'collection' => $collection,
            'kind' => 'document',
            'disk' => config('hmx.media.disk'),
            'path' => $path,
            'original_name' => $this->safeOriginalName($file),
            'mime_type' => 'application/pdf',
            'size_bytes' => $file->getSize() ?: 0,
            'alt' => $title !== null ? Str::limit(strip_tags($title), 250, '') : null,
            'sort_order' => $this->nextSortOrder($owner, $collection),
            'uploaded_by' => $userId,
        ]);
    }

    /** Hero is single: uploading a new one replaces the old one. */
    public function replaceHero(UploadedFile $file, Model $owner, ?string $alt, ?int $userId): Media
    {
        return $this->replaceSingleImage($file, $owner, 'hero', $alt, $userId);
    }

    public function replaceSingleImage(UploadedFile $file, Model $owner, string $collection, ?string $alt, ?int $userId): Media
    {
        $previous = $owner->media()->where('collection', $collection)->get();
        $media = $this->storeImage($file, $owner, $collection, $alt, null, $userId);
        $previous->each(fn (Media $m) => $this->delete($m));

        return $media;
    }

    public function delete(Media $media): void
    {
        $paths = array_values(array_unique([$media->path, ...array_values($media->variants ?? [])]));
        $media->delete();
        Storage::disk($media->disk)->delete($paths);
    }

    /**
     * @param  list<int>  $orderedIds
     */
    public function reorder(Model $owner, array $orderedIds): void
    {
        DB::transaction(function () use ($owner, $orderedIds): void {
            foreach (array_values($orderedIds) as $position => $id) {
                $owner->media()->whereKey($id)->update(['sort_order' => $position + 1]);
            }
        });

        // Bulk update skips model events; revalidate the owner explicitly.
        if (method_exists($owner, 'revalidationTags')) {
            app(NextRevalidationService::class)->queue([...$owner->revalidationTags(), 'media']);
        }
    }

    /** MIME from file content (magic bytes), ignoring the client-supplied type and extension. */
    private function sniff(UploadedFile $file): string
    {
        $finfo = new \finfo(FILEINFO_MIME_TYPE);

        // Fail closed: unreadable files (e.g. locked by antivirus) sniff as "" and are rejected.
        return (string) @$finfo->file((string) $file->getRealPath());
    }

    private function hasPdfSignature(UploadedFile $file): bool
    {
        $handle = @fopen((string) $file->getRealPath(), 'rb');
        $head = $handle ? (string) fread($handle, 5) : '';
        if ($handle) {
            fclose($handle);
        }

        return $head === '%PDF-';
    }

    private function safeOriginalName(UploadedFile $file): string
    {
        $name = preg_replace('/[^\w.\- ()]+/u', '_', $file->getClientOriginalName()) ?? 'upload';

        return Str::limit($name, 180, '');
    }

    private function nextSortOrder(Model $owner, string $collection): int
    {
        return (int) $owner->media()->where('collection', $collection)->max('sort_order') + 1;
    }
}
