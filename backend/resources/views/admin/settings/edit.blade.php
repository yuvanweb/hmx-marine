@php
    $wa = $groups->get('whatsapp', collect())->keyBy('key');
    $waNumber = $wa['whatsapp_phone_number']->value ?? '';
    $waMessage = $wa['whatsapp_default_message']->value ?? '';
@endphp
<x-admin.layout title="Global Settings" eyebrow="Administration">
    <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6">
        @csrf @method('PUT')

        @foreach ($groupLabels as $group => $groupLabel)
            @continue(! $groups->has($group))
            <section class="card {{ $group === 'whatsapp' ? 'border-t-4 border-t-signal' : '' }}" aria-labelledby="g-{{ $group }}">
                <div class="card-head">
                    <h2 id="g-{{ $group }}">{{ $groupLabel }}</h2>
                    @if ($group === 'whatsapp' && $waNumber)
                        <a href="https://wa.me/{{ $waNumber }}?text={{ rawurlencode($waMessage) }}" target="_blank" rel="noopener noreferrer" class="text-[13px] font-semibold text-ink hover:underline">Test current link</a>
                    @endif
                </div>
                <div class="card-body grid gap-4 md:grid-cols-2">
                    @foreach ($groups[$group] as $s)
                        @php $name = 'settings['.$s->key.']'; @endphp
                        @switch($s->type)
                            @case('bool')
                                <x-admin.field class="md:col-span-2" :name="$name" :label="$s->label" type="checkbox" :value="$s->typedValue()" />
                                @break
                            @case('text')
                                <x-admin.field class="md:col-span-2" :name="$name" :label="$s->label" type="textarea" rows="2" :value="$s->value" max="1000" :help="$s->help" />
                                @break
                            @case('phone')
                                <x-admin.field :name="$name" :label="$s->label" :value="$s->value" :help="$s->help ?? 'International format, digits only — e.g. 971568177357. Spaces and + are removed on save.'" />
                                @break
                            @case('color')
                                @php
                                    $colorId = 'f_'.preg_replace('/[^a-z0-9_]+/i', '_', $name);
                                    $colorDotted = trim(str_replace(['[', ']'], ['.', ''], $name), '.');
                                    $colorCurrent = old($colorDotted, $s->value) ?? '#000000';
                                    $colorHasError = $errors->has($colorDotted);
                                @endphp
                                <div>
                                    <label class="label" for="{{ $colorId }}">{{ $s->label }}</label>
                                    <div class="color-picker-wrap" data-color-picker>
                                        <input type="color"
                                               id="{{ $colorId }}"
                                               name="{{ $name }}"
                                               value="{{ $colorCurrent }}"
                                               class="color-swatch @if ($colorHasError) ring-2 ring-alert @endif"
                                               aria-label="{{ $s->label }} colour picker">
                                        <input type="text"
                                               class="color-hex @if ($colorHasError) input-error @endif"
                                               value="{{ $colorCurrent }}"
                                               placeholder="#rrggbb"
                                               maxlength="7"
                                               aria-label="{{ $s->label }} hex value"
                                               data-hex-mirror>
                                        <span class="color-preview" data-color-preview style="background:{{ $colorCurrent }}"></span>
                                    </div>
                                    @if ($s->help)<p class="help">{{ $s->help }}</p>@endif
                                    @error($colorDotted)<p class="error">{{ $message }}</p>@enderror
                                </div>
                                @break
                            @default
                                <x-admin.field :name="$name" :label="$s->label" :type="in_array($s->type, ['email', 'url'], true) ? $s->type : 'text'" :value="$s->value" :help="$s->help" />
                        @endswitch
                    @endforeach
                </div>
            </section>
        @endforeach

        <div class="sticky bottom-0 -mx-4 flex justify-end border-t border-rule bg-white/95 px-4 py-3 sm:-mx-8 sm:px-8">
            <button class="btn btn-signal">Save settings</button>
        </div>
    </form>
</x-admin.layout>
