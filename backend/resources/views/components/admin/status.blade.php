@props(['status'])
@php
    /** @var \App\Enums\InquiryStatus $status */
    $class = match ($status) {
        \App\Enums\InquiryStatus::NewRfq => 'border-signal bg-signal text-navy',
        \App\Enums\InquiryStatus::Completed => 'border-hull/30 bg-white text-hull',
        \App\Enums\InquiryStatus::Closed => 'border-rule bg-surface text-steel',
        default => 'border-navy/30 bg-white text-navy',
    };
@endphp
<span {{ $attributes->merge(['class' => "badge {$class}"]) }}>
    <span class="tabular-nums">{{ str_pad((string) $status->stage(), 2, '0', STR_PAD_LEFT) }}</span> {{ $status->label() }}
</span>
