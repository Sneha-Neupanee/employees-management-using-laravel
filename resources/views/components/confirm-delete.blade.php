@props([
    'name',
    'title' => 'Delete item',
    'message' => 'This action can’t be undone.',
    'confirmText' => 'Delete',
])

<x-modal :name="$name" :show="false" maxWidth="md">
    <div class="p-6">
        <div class="text-sm font-semibold text-brand-950">{{ $title }}</div>
        <div class="mt-2 text-sm text-brand-900/70 leading-relaxed">
            {{ $message }}
        </div>

        <div class="mt-5 flex justify-end gap-2">
            <button type="button" class="btn-secondary" x-on:click="$dispatch('close-modal', '{{ $name }}')">
                Cancel
            </button>
            <button type="button" class="btn-primary" x-on:click="$dispatch('confirm-delete')">
                {{ $confirmText }}
            </button>
        </div>
    </div>
</x-modal>

