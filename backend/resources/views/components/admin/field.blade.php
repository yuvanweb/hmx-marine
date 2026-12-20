@props([
    'name',
    'label',
    'value' => null,
    'type' => 'text',
    'rows' => null,
    'help' => null,
    'max' => null,
    'required' => false,
    'options' => null,
    'placeholder' => null,
])
@php
    $id = 'f_'.preg_replace('/[^a-z0-9_]+/i', '_', $name);
    $dotted = trim(str_replace(['[', ']'], ['.', ''], $name), '.');
    $current = old($dotted, $value);
    $hasError = $errors->has($dotted);
@endphp
<div {{ $attributes->merge(['class' => '']) }}>
    @if ($type === 'checkbox')
        <label class="inline-flex items-center gap-2 text-[13px] font-medium text-navy" for="{{ $id }}">
            <input type="hidden" name="{{ $name }}" value="0">
            <input type="checkbox" id="{{ $id }}" name="{{ $name }}" value="1" class="check" @checked((bool) $current)>
            {{ $label }}
        </label>
    @else
        <div class="flex items-baseline justify-between">
            <label class="label" for="{{ $id }}">{{ $label }}@if ($required)<span class="text-alert"> *</span>@endif</label>
            @if ($max)<span class="text-[11px] text-steel" data-count-for="{{ $id }}"></span>@endif
        </div>
        @if ($type === 'textarea' || $type === 'richtext')
            <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $rows ?? 4 }}" class="input @if ($hasError) input-error @endif"
                @if ($type === 'richtext') data-rich-editor @endif
                @if ($max) data-maxcount="{{ $max }}" @endif @if ($required) required @endif
                @if ($placeholder) placeholder="{{ $placeholder }}" @endif>{{ $current }}</textarea>
        @elseif ($type === 'select')
            <select id="{{ $id }}" name="{{ $name }}" class="input @if ($hasError) input-error @endif" @if ($required) required @endif>
                @foreach ($options as $optValue => $optLabel)
                    <option value="{{ $optValue }}" @selected((string) $current === (string) $optValue)>{{ $optLabel }}</option>
                @endforeach
            </select>
        @else
            <input id="{{ $id }}" type="{{ $type }}" name="{{ $name }}" value="{{ $current }}" class="input @if ($hasError) input-error @endif"
                @if ($max) data-maxcount="{{ $max }}" @endif @if ($required) required @endif
                @if ($placeholder) placeholder="{{ $placeholder }}" @endif>
        @endif
    @endif
    @if ($help)<p class="help">{{ $help }}</p>@endif
    @error($dotted)<p class="error">{{ $message }}</p>@enderror
</div>
