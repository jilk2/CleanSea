@props([
    'name',
    'label',
    'as' => 'input',
    'type' => 'text',
    'value' => null,
    'options' => [],
    'placeholder' => null,
    'hint' => null,
    'optional' => false,
    'currentImage' => null,
])

{{--
    One field of an admin form: the label, the control, an optional hint and the validation error,
    so every admin form looks and behaves the same. Extra attributes (min, maxlength, x-model, ...) go on the control.

    as: input, textarea, select (options: value => label) or image (currentImage: URL of the image to replace).
--}}
@php
    $currentValue = old($name, $value);
    $errorMessage = $errors->first($name);
    $describedBy = collect([
        $hint ? $name.'-hint' : null,
        $errorMessage ? $name.'-error' : null,
    ])->filter()->implode(' ');

    $controlAttributes = $attributes->merge([
        'id' => $name,
        'name' => $name,
        'required' => ! $optional,
        'aria-describedby' => $describedBy ?: null,
        'aria-invalid' => $errorMessage ? 'true' : null,
    ]);
@endphp

<div class="grid content-start gap-2">
    <label class="form-label" for="{{ $name }}">
        <span>
            {{ $label }}
            @if ($optional)
                <span class="font-normal text-ink-muted">(optional)</span>
            @endif
        </span>

        @if ($as === 'image' && $currentImage)
            <span class="panel flex items-center gap-4 p-3">
                <img src="{{ $currentImage }}" alt="" class="h-16 w-16 shrink-0 rounded border border-ocean/15 bg-white object-cover">
                <span class="form-hint">Current image. Upload a new one to replace it.</span>
            </span>
        @endif

        @switch($as)
            @case('textarea')
                <textarea {{ $controlAttributes->class('form-textarea')->merge(['rows' => 4]) }}>{{ $currentValue }}</textarea>
                @break

            @case('select')
                <select {{ $controlAttributes->class('form-input') }}>
                    @if ($placeholder)
                        <option value="" disabled @selected(blank($currentValue))>{{ $placeholder }}</option>
                    @endif
                    @foreach ($options as $optionValue => $optionLabel)
                        <option value="{{ $optionValue }}" @selected((string) $currentValue === (string) $optionValue)>{{ $optionLabel }}</option>
                    @endforeach
                </select>
                @break

            @case('image')
                <input {{ $controlAttributes->class('form-file')->merge(['type' => 'file', 'accept' => 'image/jpeg,image/png,image/webp']) }}>
                @break

            @default
                <input {{ $controlAttributes->class('form-input')->merge(['type' => $type, 'value' => $currentValue, 'placeholder' => $placeholder]) }}>
        @endswitch
    </label>

    @if ($hint)
        <p class="form-hint" id="{{ $name }}-hint">{{ $hint }}</p>
    @endif

    @if ($errorMessage)
        <p class="form-error" id="{{ $name }}-error">{{ $errorMessage }}</p>
    @endif
</div>
