<x-app-layout>
    <x-slot name="header">
        <div class="flex items-start justify-between gap-6">
            <div>
                <div class="text-sm text-brand-900/70">Leave</div>
                <h2 class="mt-1 font-semibold text-xl tracking-tight text-brand-950 leading-tight">
                    Requests
                </h2>
            </div>
            @if (! $viewerCanReview)
                <a href="{{ route('leaves.create') }}" class="btn-primary">Request leave</a>
            @endif
        </div>
    </x-slot>

    @if (session('status'))
        <div class="mb-4 card-surface px-5 py-4 text-sm text-brand-950">
            {{ session('status') }}
        </div>
    @endif

    <div class="mb-4 card-surface p-5">
        <div class="text-sm font-semibold text-brand-950">Leave Management</div>
        <div class="mt-1 text-sm text-brand-900/80">
            {{ $viewerCanReview ? 'Review, approve, or reject team leave requests.' : 'Create and monitor your leave requests.' }}
        </div>
        <div class="mt-3 text-xs text-brand-900/70">
            {{ $viewerCanReview ? 'Primary actions: review requests, open details, and make approval decisions.' : 'Primary actions: request leave and track request status.' }}
        </div>
    </div>

    <div class="table-shell">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-surface-50/70 text-brand-900/80">
                    <tr>
                        @if ($viewerCanReview)
                            <th class="text-left font-semibold px-5 py-3">Employee</th>
                        @endif
                        <th class="text-left font-semibold px-5 py-3">Type</th>
                        <th class="text-left font-semibold px-5 py-3">Dates</th>
                        <th class="text-left font-semibold px-5 py-3">Status</th>
                        <th class="text-right font-semibold px-5 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-200/70">
                    @forelse ($leaves as $leave)
                        <tr class="hover:bg-brand-50/40 transition duration-200">
                            @if ($viewerCanReview)
                                <td class="px-5 py-3">
                                    <div class="font-semibold text-brand-950">{{ $leave->employee->user->name }}</div>
                                    <div class="text-xs text-brand-900/70 mt-0.5">{{ $leave->employee->department?->name ?? 'Unassigned' }}</div>
                                </td>
                            @endif
                            <td class="px-5 py-3 text-brand-900/80">
                                {{ str_replace('_', ' ', ucfirst($leave->leave_type)) }}
                            </td>
                            <td class="px-5 py-3 text-brand-900/80">
                                {{ $leave->from_date->format('M j') }} to {{ $leave->to_date->format('M j, Y') }}
                            </td>
                            <td class="px-5 py-3">
                                <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold
                                    {{ $leave->status === 'pending' ? 'bg-surface-100 text-brand-900 border border-surface-200' : 'bg-brand-50 text-brand-900 border border-brand-200/70' }}">
                                    {{ ucfirst($leave->status) }}
                                </span>
                            </td>
                            <td class="px-5 py-3">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('leaves.show', $leave) }}" class="btn-secondary">View</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="px-5 py-10 text-brand-900/70" colspan="{{ $viewerCanReview ? 5 : 4 }}">
                                No leave requests yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $leaves->links() }}
    </div>
</x-app-layout>

