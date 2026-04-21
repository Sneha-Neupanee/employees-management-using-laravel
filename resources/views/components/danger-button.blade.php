<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center gap-2 rounded-lg bg-brand-950 px-4 py-2 text-sm font-semibold text-white shadow-sm transition duration-200 hover:bg-brand-900 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-brand-400/60 focus:ring-offset-2']) }}>
    {{ $slot }}
</button>
