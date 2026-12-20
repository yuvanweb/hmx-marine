<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MediaUploadRequest;
use App\Models\Media;
use App\Services\MediaService;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class MediaController extends Controller
{
    public function __construct(private readonly MediaService $media) {}

    /** Works for both drag-and-drop (fetch, JSON) and the no-JS form fallback. */
    public function store(MediaUploadRequest $request): JsonResponse|RedirectResponse
    {
        $owner = $request->owner();
        $collection = $request->input('collection');
        $userId = $request->user()->id;
        $stored = [];
        $errors = [];

        $isSingleImage = $collection === 'hero' || str_starts_with((string) $collection, 'section_');

        foreach ($request->file('files') as $i => $file) {
            try {
                $stored[] = match (true) {
                    $request->kind() === 'document' => $this->media->storeDocument($file, $owner, $collection, $request->input('alt'), $userId),
                    $isSingleImage => $this->media->replaceSingleImage($file, $owner, $collection, $request->input('alt'), $userId),
                    default => $this->media->storeImage($file, $owner, $collection, $request->input('alt'), $request->input('caption'), $userId),
                };
            } catch (ValidationException $e) {
                $errors[] = $file->getClientOriginalName().': '.collect($e->errors())->flatten()->first();
            }
        }

        $message = count($stored).' file(s) uploaded'.($isSingleImage || $request->kind() === 'image' ? ' and converted to WebP' : '').'.';

        if ($request->expectsJson()) {
            return response()->json(['message' => $message, 'errors' => $errors, 'ids' => array_map(fn (Media $m) => $m->id, $stored)], $stored === [] ? 422 : 201);
        }

        return back()->with('status', $message)->withErrors($errors === [] ? [] : ['files' => implode(' ', $errors)]);
    }

    public function update(Request $request, Media $media): RedirectResponse
    {
        $data = $request->validate([
            'alt' => ['nullable', 'string', 'max:250'],
            'caption' => ['nullable', 'string', 'max:250'],
        ]);

        $media->update([
            'alt' => isset($data['alt']) ? strip_tags($data['alt']) : null,
            'caption' => isset($data['caption']) ? strip_tags($data['caption']) : null,
        ]);

        return back()->with('status', 'Photo details saved.');
    }

    public function reorder(Request $request): JsonResponse
    {
        $data = $request->validate([
            'owner_type' => ['required', Rule::in(array_keys(MediaUploadRequest::OWNER_COLLECTIONS))],
            'owner_id' => ['required', 'integer'],
            'ids' => ['required', 'array', 'max:200'],
            'ids.*' => ['integer'],
        ]);

        $class = Relation::getMorphedModel($data['owner_type']);
        $owner = $class::findOrFail($data['owner_id']);
        $this->media->reorder($owner, $data['ids']);

        return response()->json(['message' => 'Order saved.']);
    }

    public function destroy(Media $media): RedirectResponse
    {
        $this->media->delete($media);

        return back()->with('status', 'File deleted.');
    }
}
