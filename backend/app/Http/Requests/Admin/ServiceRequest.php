<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Models\Service;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ServiceRequest extends FormRequest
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
            'standards' => collect(explode(',', (string) $this->input('standards_text')))
                ->map(fn ($s) => trim(strip_tags($s)))->filter()->values()->all(),
            'scope' => collect((array) $this->input('scope'))
                ->map(fn ($row) => [
                    'title' => trim(strip_tags((string) ($row['title'] ?? ''))),
                    'text' => ($t = trim(strip_tags((string) ($row['text'] ?? '')))) === '' ? null : $t,
                ])
                ->filter(fn ($row) => $row['title'] !== '')->values()->all(),
        ]);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $service = $this->route('service');

        return [
            'division_id' => ['required', 'integer', 'exists:divisions,id'],
            'track' => ['required', Rule::in(array_keys(Service::TRACKS))],
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['required', 'string', 'max:120', 'regex:/^[a-z0-9\-]+$/', Rule::unique('services', 'slug')->ignore($service)],
            'headline' => ['nullable', 'string', 'max:150'],
            'system_group' => ['nullable', 'string', 'max:80'],
            'summary' => ['required', 'string', 'max:2000'],
            'body' => ['nullable', 'string', 'max:50000'],
            'scope' => ['array', 'max:30'],
            'scope.*.title' => ['required', 'string', 'max:200'],
            'scope.*.text' => ['nullable', 'string', 'max:1000'],
            'standards' => ['array', 'max:20'],
            'standards.*' => ['string', 'max:60'],
            'is_featured' => ['boolean'],
            'is_active' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65000'],
            'meta_title' => ['nullable', 'string', 'max:70'],
            'meta_description' => ['nullable', 'string', 'max:170'],
        ];
    }
}
