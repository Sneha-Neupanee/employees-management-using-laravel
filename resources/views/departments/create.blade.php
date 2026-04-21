<x-app-layout>
    <x-slot name="header">
        <div>
            <div class="text-sm text-brand-900/70">Departments</div>
            <h2 class="mt-1 font-semibold text-xl tracking-tight text-brand-950 leading-tight">
                New department
            </h2>
        </div>
    </x-slot>

    <div class="card-surface p-6 max-w-xl">
        <form method="POST" action="{{ route('departments.store') }}" class="space-y-5">
            @csrf

            <div>
                <x-input-label for="name" value="Department name" />
                <input id="name" name="name" value="{{ old('name') }}" class="input mt-2" placeholder="e.g. Design, Engineering, Operations" />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div class="flex items-center gap-3">
                <x-primary-button>Save</x-primary-button>
                <a href="{{ route('departments.index') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</x-app-layout>

