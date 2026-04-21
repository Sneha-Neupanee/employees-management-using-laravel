<x-app-layout>
    <x-slot name="header">
        <div class="flex items-start justify-between gap-6">
            <div>
                <div class="text-sm text-brand-900/70">Directory</div>
                <h2 class="mt-1 font-semibold text-xl tracking-tight text-brand-950 leading-tight">
                    Departments
                </h2>
            </div>
            <a href="{{ route('departments.create') }}" class="btn-primary">New department</a>
        </div>
    </x-slot>

    @if (session('status'))
        <div class="mb-4 card-surface px-5 py-4 text-sm text-brand-950">
            {{ session('status') }}
        </div>
    @endif

    <div class="mb-4 card-surface p-5">
        <div class="text-sm font-semibold text-brand-950">Department Management</div>
        <div class="mt-1 text-sm text-brand-900/80">Organize the company by creating and maintaining department structures.</div>
        <div class="mt-3 text-xs text-brand-900/70">Primary actions: create, rename, and remove departments after reassignment checks.</div>
    </div>

    <div class="table-shell">
        <div class="px-5 py-4 border-b border-surface-200/70 flex items-center justify-between gap-4">
            <div class="text-sm font-semibold text-brand-950">All departments</div>
            <div class="text-sm text-brand-900/70">{{ $departments->total() }} total</div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-surface-50/70 text-brand-900/80">
                    <tr>
                        <th class="text-left font-semibold px-5 py-3">Name</th>
                        <th class="text-left font-semibold px-5 py-3">Employees</th>
                        <th class="text-right font-semibold px-5 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-200/70">
                    @forelse ($departments as $department)
                        <tr class="hover:bg-brand-50/40 transition duration-200">
                            <td class="px-5 py-3">
                                <div class="font-semibold text-brand-950">{{ $department->name }}</div>
                            </td>
                            <td class="px-5 py-3 text-brand-900/80">
                                {{ $department->employees_count }}
                            </td>
                            <td class="px-5 py-3">
                                <div class="flex justify-end gap-2" x-data="{ open() { $dispatch('open-modal', 'delete-dept-{{ $department->id }}') }, submit() { $refs.form.submit() } }">
                                    <a href="{{ route('departments.edit', $department) }}" class="btn-secondary">Edit</a>
                                    <form x-ref="form" x-on:submit.prevent="open()" method="POST" action="{{ route('departments.destroy', $department) }}">
                                        @csrf
                                        @method('DELETE')
                                        <x-danger-button>Delete</x-danger-button>
                                    </form>

                                    <x-modal :name="'delete-dept-'.$department->id" :show="false" maxWidth="md">
                                        <div class="p-6">
                                            <div class="text-sm font-semibold text-brand-950">Delete department</div>
                                            <div class="mt-2 text-sm text-brand-900/70 leading-relaxed">
                                                Delete {{ $department->name }}? If employees are assigned, move them first.
                                            </div>
                                            <div class="mt-5 flex justify-end gap-2">
                                                <button type="button" class="btn-secondary" x-on:click="$dispatch('close-modal', 'delete-dept-{{ $department->id }}')">Cancel</button>
                                                <button type="button" class="btn-primary" x-on:click="$dispatch('close-modal', 'delete-dept-{{ $department->id }}'); submit();">Delete</button>
                                            </div>
                                        </div>
                                    </x-modal>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="px-5 py-10 text-brand-900/70" colspan="3">
                                No departments yet. Create the first one to start organizing employees.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $departments->links() }}
    </div>
</x-app-layout>

