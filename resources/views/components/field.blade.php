@props(['name', 'label', 'value' => null, 'prefix' => null])

@php
    $invalid = $errors->has($name);
@endphp

<div class="field">
    <label for="{{ $name }}">
        {{ $label }}
        @unless ($attributes->has('required'))
            <span class="optional">opsional</span>
        @endunless
    </label>

    <div @class(['control', 'has-prefix' => $prefix])>
        @if ($prefix)
            <span class="prefix" aria-hidden="true">{{ $prefix }}</span>
        @endif
        <input id="{{ $name }}" name="{{ $name }}" value="{{ old($name, $value) }}"
            @if ($invalid) aria-invalid="true" aria-describedby="{{ $name }}-error" @endif
            {{ $attributes->merge(['type' => 'text']) }}>
    </div>

    @error($name)
        <p class="error" id="{{ $name }}-error">{{ $message }}</p>
    @enderror
</div>
