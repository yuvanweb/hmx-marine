{{--
    Recursive editor for a page's structured sections.
    $data: the current value at this level; $prefix: input name prefix; $depth: nesting level.
    Shape rules mirror App\Services\SectionsNormalizer.
--}}
@php
    $humanize = fn ($key) => \Illuminate\Support\Str::headline((string) $key);
    $isLong = fn ($key, $value) => in_array($key, ['text', 'description', 'focus', 'brief_text'], true) || mb_strlen((string) $value) > 90;
@endphp
@foreach ($data as $key => $value)
    @php $name = $prefix.'['.$key.']'; @endphp
    @if (is_array($value) && array_is_list($value) && ! is_array($value[0] ?? null))
        {{-- list of strings --}}
        <div>
            <label class="label" for="{{ md5($name) }}">{{ $humanize($key) }}</label>
            <textarea id="{{ md5($name) }}" name="{{ $name }}[__lines]" rows="{{ max(3, count($value) + 1) }}" class="input">{{ implode("\n", $value) }}</textarea>
            <p class="help">One item per line.</p>
        </div>
    @elseif (is_array($value) && array_is_list($value))
        {{-- list of rows: existing rows + one blank row --}}
        <fieldset class="border border-hairline p-4">
            <legend class="px-1 text-[12px] font-semibold uppercase tracking-wide text-steel">{{ $humanize($key) }}</legend>
            <div class="space-y-4">
                @foreach ([...$value, array_map(fn () => '', $value[0])] as $index => $row)
                    <div class="grid gap-3 {{ count($row) > 1 ? 'sm:grid-cols-2' : '' }} {{ $loop->last ? 'border-t border-dashed border-rule pt-4' : '' }}">
                        @if ($loop->last)<p class="text-[12px] text-steel sm:col-span-2">Add a new row (leave blank to skip). Clear all fields of a row to remove it.</p>@endif
                        @foreach ($row as $rowKey => $rowValue)
                            @php $rowName = $name.'['.$index.']['.$rowKey.']'; @endphp
                            <div>
                                <label class="label" for="{{ md5($rowName) }}">{{ $humanize($rowKey) }}</label>
                                @if ($isLong($rowKey, $rowValue))
                                    <textarea id="{{ md5($rowName) }}" name="{{ $rowName }}" rows="2" class="input">{{ $rowValue }}</textarea>
                                @else
                                    <input id="{{ md5($rowName) }}" name="{{ $rowName }}" value="{{ $rowValue }}" class="input">
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </fieldset>
    @elseif (is_array($value))
        {{-- nested group --}}
        <fieldset class="{{ $depth === 0 ? 'card' : 'border border-hairline p-4' }}">
            <legend class="{{ $depth === 0 ? 'sr-only' : 'px-1 text-[12px] font-semibold uppercase tracking-wide text-steel' }}">{{ $humanize($key) }}</legend>
            @if ($depth === 0)<div class="card-head"><h3 class="text-[15px]">{{ $humanize($key) }}</h3><code class="text-[11px] text-steel">{{ $key }}</code></div>@endif
            <div class="{{ $depth === 0 ? 'card-body' : '' }} space-y-4">
                @include('admin.pages._section-fields', ['data' => $value, 'prefix' => $name, 'depth' => $depth + 1])
            </div>
        </fieldset>
    @else
        <div>
            <label class="label" for="{{ md5($name) }}">{{ $humanize($key) }}</label>
            @if ($isLong($key, $value))
                <textarea id="{{ md5($name) }}" name="{{ $name }}" rows="3" class="input">{{ $value }}</textarea>
            @else
                <input id="{{ md5($name) }}" name="{{ $name }}" value="{{ $value }}" class="input">
            @endif
        </div>
    @endif
@endforeach
