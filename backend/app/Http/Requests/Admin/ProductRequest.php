<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'slug' => Str::slug((string) ($this->input('slug') ?: $this->input('name'))),
            'is_featured' => $this->boolean('is_featured'),
            'is_active' => $this->boolean('is_active'),
            'specs' => collect((array) $this->input('specs'))
                ->map(fn ($row) => [
                    'label' => trim(strip_tags((string) ($row['label'] ?? ''))),
                    'value' => trim(strip_tags((string) ($row['value'] ?? ''))),
                ])
                ->filter(fn ($row) => $row['label'] !== '' && $row['value'] !== '')->values()->all(),
        ]);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'product_category_id' => ['required', 'integer', 'exists:product_categories,id'],
            'name' => ['required', 'string', 'max:180'],
            'slug' => ['required', 'string', 'max:150', 'regex:/^[a-z0-9\-]+$/', Rule::unique('products', 'slug')->ignore($this->route('product'))],
            'part_number' => ['nullable', 'string', 'max:80'],
            'manufacturer' => ['nullable', 'string', 'max:120'],
            'summary' => ['required', 'string', 'max:2000'],
            'description' => ['nullable', 'string', 'max:50000'],
            'specs' => ['array', 'max:40'],
            'specs.*.label' => ['required', 'string', 'max:80'],
            'specs.*.value' => ['required', 'string', 'max:300'],
            'unit' => ['nullable', 'string', 'max:30'],
            'is_featured' => ['boolean'],
            'is_active' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65000'],
            'meta_title' => ['nullable', 'string', 'max:70'],
            'meta_description' => ['nullable', 'string', 'max:170'],
        ];
    }
}
