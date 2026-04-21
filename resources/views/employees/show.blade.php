<x-app-layout>
    <x-slot name="header">
        <div class="flex items-start justify-between gap-6">
            <div>
                <div class="text-sm text-brand-900/70">Employee</div>
                <h2 class="mt-1 font-semibold text-xl tracking-tight text-brand-950 leading-tight">
                    {{ $employee->user->name }}
                </h2>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('employees.edit', $employee) }}" class="btn-secondary">Edit</a>
                <a href="{{ route('employees.index') }}" class="btn-secondary">Back to list</a>
            </div>
        </div>
    </x-slot>

    @if (session('status'))
        <div class="mb-4 card-surface px-5 py-4 text-sm text-brand-950">
            {{ session('status') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="card-surface p-6 lg:col-span-2">
            <div class="text-sm font-semibold text-brand-950">Profile</div>
            <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div>
                    <div class="text-xs text-brand-900/70">Email</div>
                    <div class="mt-1 font-semibold text-brand-950">{{ $employee->user->email }}</div>
                </div>
                <div>
                    <div class="text-xs text-brand-900/70">Role</div>
                    <div class="mt-1 font-semibold text-brand-950">{{ ucfirst($employee->user->role) }}</div>
                </div>
                <div>
                    <div class="text-xs text-brand-900/70">Department</div>
                    <div class="mt-1 font-semibold text-brand-950">{{ $employee->department?->name ?? 'Unassigned' }}</div>
                </div>
                <div>
                    <div class="text-xs text-brand-900/70">Position</div>
                    <div class="mt-1 font-semibold text-brand-950">{{ $employee->position ?: '—' }}</div>
                </div>
                <div>
                    <div class="text-xs text-brand-900/70">Phone</div>
                    <div class="mt-1 font-semibold text-brand-950">{{ $employee->phone ?: '—' }}</div>
                </div>
                <div>
                    <div class="text-xs text-brand-900/70">Join date</div>
                    <div class="mt-1 font-semibold text-brand-950">{{ $employee->join_date?->format('M j, Y') ?? '—' }}</div>
                </div>
                <div class="md:col-span-2">
                    <div class="text-xs text-brand-900/70">Address</div>
                    <div class="mt-1 text-brand-950 leading-relaxed">{{ $employee->address ?: '—' }}</div>
                </div>
            </div>
        </div>

        <div class="card-surface p-6">
            <div class="text-sm font-semibold text-brand-950">Status</div>
            <div class="mt-3">
                <span class="inline-flex items-center rounded-full px-3 py-1.5 text-xs font-semibold
                    {{ $employee->status === 'active' ? 'bg-brand-50 text-brand-900 border border-brand-200/70' : 'bg-surface-100 text-brand-900/80 border border-surface-200' }}">
                    {{ ucfirst($employee->status) }}
                </span>
            </div>

            <div class="mt-6 text-sm font-semibold text-brand-950">Actions</div>
            <div class="mt-3 flex flex-col gap-2">
                <a href="{{ route('employees.edit', $employee) }}" class="btn-primary">Edit employee</a>
                <form method="POST" action="{{ route('employees.destroy', $employee) }}">
                    @csrf
                    @method('DELETE')
                    <x-danger-button class="w-full justify-center">Delete employee</x-danger-button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

