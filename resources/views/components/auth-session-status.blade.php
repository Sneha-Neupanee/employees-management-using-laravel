@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'card-surface px-4 py-3 text-sm text-brand-950']) }}>
        {{ $status }}
    </div>
@endif
