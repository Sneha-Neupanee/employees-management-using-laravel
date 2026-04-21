<x-app-layout>
    <x-slot name="header">
        <div class="flex items-start justify-between gap-6">
            <div>
                <div class="text-sm text-brand-900/70">Directory</div>
                <h2 class="mt-1 font-semibold text-xl tracking-tight text-brand-950 leading-tight">
                    Employees
                </h2>
            </div>
            @if (auth()->user()->role === 'admin')
                <a href="{{ route('employees.create') }}" class="btn-primary">New employee</a>
            @endif
        </div>
    </x-slot>

    @if (session('status'))
        <div class="mb-4 card-surface px-5 py-4 text-sm text-brand-950">
            {{ session('status') }}
        </div>
    @endif

    <div class="mb-4 card-surface p-5">
        <div class="text-sm font-semibold text-brand-950">Employee Directory</div>
        <div class="mt-1 text-sm text-brand-900/80">Review employee records, filter by team or status, and open a profile for updates.</div>
        <div class="mt-3 text-xs text-brand-900/70">Primary actions: search, filter, view profile, and edit employee data.</div>
    </div>

    <div class="card-surface p-4 mb-4">
        <form method="GET" action="{{ route('employees.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
            <div class="md:col-span-2">
                <x-input-label for="q" value="Search" />
                <input id="q" name="q" value="{{ $filters['q'] }}" class="input mt-2" placeholder="Name, email, position, phone" />
            </div>

            <div>
                <x-input-label for="department_id" value="Department" />
                <select id="department_id" name="department_id" class="input mt-2">
                    <option value="">All</option>
                    @foreach ($departments as $d)
                        <option value="{{ $d->id }}" @selected((string) $filters['department_id'] === (string) $d->id)>{{ $d->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <x-input-label for="status" value="Status" />
                <select id="status" name="status" class="input mt-2">
                    <option value="">All</option>
                    <option value="active" @selected($filters['status'] === 'active')>Active</option>
                    <option value="inactive" @selected($filters['status'] === 'inactive')>Inactive</option>
                </select>
            </div>

            <div class="md:col-span-4 flex flex-wrap gap-2 pt-1">
                <button class="btn-primary" type="submit">Apply</button>
                <a class="btn-secondary" href="{{ route('employees.index') }}">Reset</a>
                <div class="ms-auto text-sm text-brand-900/70 self-center">
                    {{ $employees->total() }} results
                </div>
            </div>
        </form>
    </div>

    <div class="table-shell">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-surface-50/70 text-brand-900/80">
                    <tr>
                        <th class="text-left font-semibold px-5 py-3">Employee</th>
                        <th class="text-left font-semibold px-5 py-3">Department</th>
                        <th class="text-left font-semibold px-5 py-3">Position</th>
                        <th class="text-left font-semibold px-5 py-3">Status</th>
                        <th class="text-right font-semibold px-5 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-200/70">
                    @forelse ($employees as $employee)
                        <tr class="hover:bg-brand-50/40 transition duration-200">
                            <td class="px-5 py-3">
                                <div class="font-semibold text-brand-950">{{ $employee->user->name }}</div>
                                <div class="text-xs text-brand-900/70 mt-0.5">{{ $employee->user->email }}</div>
                            </td>
                            <td class="px-5 py-3 text-brand-900/80">
                                {{ $employee->department?->name ?? '—' }}
                            </td>
                            <td class="px-5 py-3 text-brand-900/80">
                                {{ $employee->position ?: '—' }}
                            </td>
                            <td class="px-5 py-3">
                                <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold
                                    {{ $employee->status === 'active' ? 'bg-brand-50 text-brand-900 border border-brand-200/70' : 'bg-surface-100 text-brand-900/80 border border-surface-200' }}">
                                    {{ ucfirst($employee->status) }}
                                </span>
                            </td>
                            <td class="px-5 py-3">
                                <div class="flex justify-end gap-2" x-data="{ open() { $dispatch('open-modal', 'delete-employee-{{ $employee->id }}') }, submit() { $refs.form.submit() } }">
                                    <a href="{{ route('employees.show', $employee) }}" class="btn-secondary">View</a>
                                    <a href="{{ route('employees.edit', $employee) }}" class="btn-secondary">Edit</a>
                                    @if (auth()->user()->role === 'admin')
                                        <form x-ref="form" x-on:submit.prevent="open()" method="POST" action="{{ route('employees.destroy', $employee) }}">
                                            @csrf
                                            @method('DELETE')
                                            <x-danger-button>Delete</x-danger-button>
                                        </form>

                                        <x-modal :name="'delete-employee-'.$employee->id" :show="false" maxWidth="md">
                                            <div class="p-6">
                                                <div class="text-sm font-semibold text-brand-950">Delete employee</div>
                                                <div class="mt-2 text-sm text-brand-900/70 leading-relaxed">
                                                    Delete {{ $employee->user->name }} from the directory? This can’t be undone.
                                                </div>
                                                <div class="mt-5 flex justify-end gap-2">
                                                    <button type="button" class="btn-secondary" x-on:click="$dispatch('close-modal', 'delete-employee-{{ $employee->id }}')">Cancel</button>
                                                    <button type="button" class="btn-primary" x-on:click="$dispatch('close-modal', 'delete-employee-{{ $employee->id }}'); submit();">Delete</button>
                                                </div>
                                            </div>
                                        </x-modal>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="px-5 py-10 text-brand-900/70" colspan="5">
                                No employees found. Create the first profile to get started.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $employees->links() }}
    </div>
</x-app-layout>

