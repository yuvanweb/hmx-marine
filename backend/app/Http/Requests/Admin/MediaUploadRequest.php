<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class MediaUploadRequest extends FormRequest
{
    /** collection => kind */
    public const COLLECTIONS = [
        'hero' => 'image',
        'background' => 'image',
        'gallery' => 'image',
        'section_overview' => 'image',
        'section_vision' => 'image',
        'section_mission' => 'image',
        'section_ai_showcase' => 'image',
        'section_port_desk' => 'image',
        'downloads' => 'document',
        'datasheet' => 'document',
    ];

    /** owner alias => allowed collections */
    public const OWNER_COLLECTIONS = [
        'page' => [
            'hero',
            'background',
            'gallery',
            'downloads',
            'section_overview',
            'section_vision',
            'section_mission',
            'section_ai_showcase',
            'section_port_desk',
        ],
        'division' => ['hero'],
        'service' => ['hero', 'gallery'],
        'post' => ['hero', 'gallery'],
        'product' => ['hero', 'gallery', 'datasheet'],
    ];

    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $kind = self::COLLECTIONS[$this->input('collection')] ?? 'image';
        $maxKb = $kind === 'image' ? config('hmx.media.image_max_kb') : config('hmx.media.document_max_kb');
        $ext = $kind === 'image' ? 'jpg,jpeg,png,webp' : 'pdf';

        return [
            'owner_type' => ['required', Rule::in(array_keys(self::OWNER_COLLECTIONS))],
            'owner_id' => ['required', 'integer', 'min:1'],
            'collection' => ['required', Rule::in(array_keys(self::COLLECTIONS))],
            'files' => ['required', 'array', 'min:1', 'max:20'],
            'files.*' => ['required', 'file', 'max:'.$maxKb, 'extensions:'.$ext],
            'alt' => ['nullable', 'string', 'max:250'],
            'caption' => ['nullable', 'string', 'max:250'],
        ];
    }

    public function after(): array
    {
        return [function (Validator $v): void {
            $type = $this->input('owner_type');
            if (isset(self::OWNER_COLLECTIONS[$type]) && ! in_array($this->input('collection'), self::OWNER_COLLECTIONS[$type], true)) {
                $v->errors()->add('collection', 'This upload slot is not available here.');
            }
            if ($this->owner() === null) {
                $v->errors()->add('owner_id', 'The item to attach this file to no longer exists.');
            }
        }];
    }

    public function owner(): ?Model
    {
        $class = Relation::getMorphedModel((string) $this->input('owner_type'));

        return $class ? $class::find((int) $this->input('owner_id')) : null;
    }

    public function kind(): string
    {
        return self::COLLECTIONS[$this->input('collection')];
    }
}
