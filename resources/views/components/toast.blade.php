@props(['message' => null])

<div
    x-data="{ show: false, text: @js($message) }"
    x-init="
        if (text) {
            show = true;
            setTimeout(() => show = false, 3200);
        }
        window.addEventListener('toast', (e) => {
            text = e.detail?.message ?? '';
            if (! text) return;
            show = true;
            setTimeout(() => show = false, 3200);
        });
    "
    x-show="show"
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0 translate-y-2"
    x-transition:enter-end="opacity-100 translate-y-0"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100 translate-y-0"
    x-transition:leave-end="opacity-0 translate-y-2"
    class="fixed bottom-5 right-5 z-50"
    style="display: none;"
>
    <div class="card-surface px-4 py-3 bg-white/80">
        <div class="text-sm font-semibold text-brand-950" x-text="text"></div>
    </div>
</div>

