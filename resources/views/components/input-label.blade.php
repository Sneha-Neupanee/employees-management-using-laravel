@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-medium text-sm text-brand-950/90']) }}>
    {{ $value ?? $slot }}
</label>
