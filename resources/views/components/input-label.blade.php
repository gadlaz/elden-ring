@props(['value'])

<label {{ $attributes->merge(['class' => 'er-label']) }}>
    {{ $value ?? $slot }}
</label>