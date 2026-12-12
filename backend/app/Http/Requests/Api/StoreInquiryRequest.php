<?php

declare(strict_types=1);

namespace App\Http\Requests\Api;

use App\Enums\ClientRole;
use App\Enums\Urgency;
use App\Models\Product;
use App\Models\Service;
use App\Rules\ImoNumber;
use App\Rules\SafeOfficeDocument;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Rule;

class StoreInquiryRequest extends FormRequest
{
    /** Honeypot: a visually hidden field humans never fill. */
    public const HONEYPOT = 'company_website';

    /** Forms filled faster than this (ms since render) are treated as bots. */
    private const MIN_FILL_MS = 2500;

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $clean = fn ($v) => is_string($v) ? trim(preg_replace('/[^\S\n]+/u', ' ', $v) ?? '') : $v;

        // Role "Other" = general enquiry: vessel / port-call / catalog / requisition data is never stored.
        if (! $this->submitsRfq()) {
            foreach (['vessel_name', 'imo_number', 'port_of_call', 'eta', 'items'] as $key) {
                $this->request->remove($key);
            }
            $this->files->remove('attachment');
            $this->request->set('urgency', Urgency::Standard->value);
        }

        $this->merge([
            'contact_name' => $clean($this->input('contact_name')),
            'company' => $clean($this->input('company')),
            'email' => is_string($this->input('email')) ? strtolower(trim($this->input('email'))) : $this->input('email'),
            'phone' => is_string($this->input('phone')) ? trim($this->input('phone')) : $this->input('phone'),
            'vessel_name' => $clean($this->input('vessel_name')),
            'imo_number' => ImoNumber::normalize(is_string($this->input('imo_number')) ? $this->input('imo_number') : null),
            'port_of_call' => $clean($this->input('port_of_call')),
            'urgency' => $this->input('urgency', Urgency::Standard->value),
        ]);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            self::HONEYPOT => ['nullable', 'max:0'],
            'rendered_at' => ['nullable', 'integer'],

            'contact_name' => ['required', 'string', 'min:2', 'max:120'],
            'role' => ['required', Rule::enum(ClientRole::class)],
            'company' => ['nullable', 'string', 'max:150'],
            'email' => ['required', 'string', 'email:rfc', 'max:190'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^\+?[0-9 ()\-]{7,25}$/'],

            'vessel_name' => [Rule::requiredIf($this->submitsRfq()), 'nullable', 'string', 'min:2', 'max:120'],
            'imo_number' => ['nullable', 'string', new ImoNumber],
            'port_of_call' => [Rule::requiredIf($this->submitsRfq()), 'nullable', 'string', 'min:2', 'max:120'],
            'eta' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:'.now()->subDays(2)->toDateString(), 'before:'.now()->addYears(2)->toDateString()],
            'urgency' => ['required', Rule::enum(Urgency::class)],

            'category' => ['required', 'string', Rule::in(config('hmx.rfq.categories'))],
            'service' => ['nullable', 'string', 'max:120', Rule::exists('services', 'slug')->where('is_active', true)],
            'items' => [Rule::excludeIf(! $this->submitsRfq()), 'nullable', 'array', 'max:50'],
            'items.*.product' => [Rule::excludeIf(! $this->submitsRfq()), 'required_with:items', 'string', Rule::exists('products', 'slug')->where('is_active', true)],
            'items.*.qty' => [Rule::excludeIf(! $this->submitsRfq()), 'nullable', 'integer', 'min:1', 'max:100000'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
            'attachment' => [Rule::excludeIf(! $this->submitsRfq()), 'bail', 'nullable', 'file', 'max:'.config('hmx.rfq.attachment_max_kb'), 'extensions:pdf,xlsx,docx', new SafeOfficeDocument],

            'source_page' => ['nullable', 'string', 'max:120', 'regex:#^/[a-z0-9\-/]*$#'],
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            'imo_number' => 'IMO number',
            'port_of_call' => 'port of call',
            'eta' => 'ETA',
            'items.*.product' => 'catalog item',
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Enter a phone / WhatsApp number in international format, e.g. +971 56 817 7357.',
            self::HONEYPOT.'.max' => 'Submission rejected.',
        ];
    }

    /** False for role "Other" (general enquiry) — also false while the role is missing or invalid. */
    public function submitsRfq(): bool
    {
        $role = is_string($this->input('role')) ? ClientRole::tryFrom($this->input('role')) : null;

        return $role?->submitsRfq() ?? true;
    }

    /** The requisition / BOM upload — never kept for a general enquiry. */
    public function requisitionFile(): ?UploadedFile
    {
        $file = $this->file('attachment');

        return $this->submitsRfq() && $file instanceof UploadedFile ? $file : null;
    }

    /** True when the honeypot or the fill-time check trips. */
    public function looksAutomated(): bool
    {
        if (filled($this->input(self::HONEYPOT))) {
            return true;
        }
        $renderedAt = (int) $this->input('rendered_at', 0);

        return $renderedAt > 0 && (now()->getTimestampMs() - $renderedAt) < self::MIN_FILL_MS;
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(response()->json([
            'message' => 'Please check the highlighted fields.',
            'errors' => $validator->errors(),
        ], 422));
    }

    /**
     * Data for InquiryService::submit — client-controlled fields only.
     *
     * @return array<string, mixed>
     */
    public function inquiryData(): array
    {
        $v = $this->validated();

        $items = null;
        if (! empty($v['items'])) {
            $products = Product::whereIn('slug', array_column($v['items'], 'product'))->get(['id', 'slug', 'name', 'part_number'])->keyBy('slug');
            $items = array_values(array_map(fn (array $row) => [
                'product_id' => $products[$row['product']]->id,
                'slug' => $row['product'],
                'name' => $products[$row['product']]->name,
                'part_number' => $products[$row['product']]->part_number,
                'qty' => (int) ($row['qty'] ?? 1),
            ], $v['items']));
        }

        return [
            'contact_name' => strip_tags($v['contact_name']),
            'role' => $v['role'],
            'company' => isset($v['company']) ? strip_tags($v['company']) : null,
            'email' => $v['email'],
            'phone' => $v['phone'],
            'vessel_name' => isset($v['vessel_name']) ? strip_tags($v['vessel_name']) : null,
            'imo_number' => $v['imo_number'] ?? null,
            'port_of_call' => isset($v['port_of_call']) ? strip_tags($v['port_of_call']) : null,
            'eta' => $v['eta'] ?? null,
            'urgency' => $v['urgency'],
            'category' => $v['category'],
            'service_id' => isset($v['service']) ? Service::where('slug', $v['service'])->value('id') : null,
            'items' => $items,
            'message' => strip_tags($v['message']),
            'source' => $items ? 'catalog' : 'website',
            'source_page' => $v['source_page'] ?? null,
        ];
    }
}
