<x-app-layout>
    <x-slot name="header">
        <div>
            <div class="text-sm text-brand-900/70">Departments</div>
            <h2 class="mt-1 font-semibold text-xl tracking-tight text-brand-950 leading-tight">
                Edit department
            </h2>
        </div>
    </x-slot>

    <div class="card-surface p-6 max-w-xl">
        <form method="POST" action="{{ route('departments.update', $department) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <x-input-label for="name" value="Department name" />
                <input id="name" name="name" value="{{ old('name', $department->name) }}" class="input mt-2" />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div class="flex items-center gap-3">
                <x-primary-button>Update</x-primary-button>
                <a href="{{ route('departments.index') }}" class="btn-secondary">Back</a>
            </div>
        </form>
    </div>
</x-app-layout>

