<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Models\GlobalSetting;
use Illuminate\Foundation\Http\FormRequest;

class SettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    protected function prepareForValidation(): void
    {
        $settings = (array) $this->input('settings');
        foreach (GlobalSetting::where('type', 'bool')->pluck('key') as $key) {
            $settings[$key] = ! empty($settings[$key]) ? '1' : '0';
        }
        foreach (GlobalSetting::where('type', 'phone')->pluck('key') as $key) {
            if (isset($settings[$key])) {
                $settings[$key] = preg_replace('/\D+/', '', (string) $settings[$key]);
            }
        }
        $this->merge(['settings' => $settings]);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $rules = ['settings' => ['required', 'array']];

        foreach (GlobalSetting::all(['key', 'type']) as $s) {
            $rules['settings.'.$s->key] = match ($s->type) {
                'bool' => ['required', 'in:0,1'],
                'email' => ['required', 'email:rfc', 'max:190'],
                'phone' => ['required', 'digits_between:7,15'],
                'url' => ['required', 'url:https,http', 'max:255'],
                'text' => ['nullable', 'string', 'max:1000'],
                'color' => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
                default => ['nullable', 'string', 'max:255'],
            };
        }

        return $rules;
    }

    public function attributes(): array
    {
        return GlobalSetting::pluck('label', 'key')->mapWithKeys(fn ($label, $key) => ['settings.'.$key => $label])->all();
    }
}
