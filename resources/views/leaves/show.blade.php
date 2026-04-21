<x-app-layout>
    <x-slot name="header">
        <div class="flex items-start justify-between gap-6">
            <div>
                <div class="text-sm text-brand-900/70">Leave request</div>
                <h2 class="mt-1 font-semibold text-xl tracking-tight text-brand-950 leading-tight">
                    {{ str_replace('_', ' ', ucfirst($leave->leave_type)) }}
                </h2>
                <div class="mt-1 text-sm text-brand-900/70">
                    {{ $leave->from_date->format('M j, Y') }} to {{ $leave->to_date->format('M j, Y') }}
                </div>
            </div>
            <a href="{{ route('leaves.index') }}" class="btn-secondary">Back</a>
        </div>
    </x-slot>

    @if (session('status'))
        <div class="mb-4 card-surface px-5 py-4 text-sm text-brand-950">
            {{ session('status') }}
        </div>
    @endif

    <div class="mb-4 card-surface p-5">
        <div class="text-sm font-semibold text-brand-950">Leave Request Details</div>
        <div class="mt-1 text-sm text-brand-900/80">
            {{ $viewerCanReview ? 'Review all leave context and complete an approval decision.' : 'Review your submitted leave details and current status.' }}
        </div>
        <div class="mt-3 text-xs text-brand-900/70">Primary actions: verify request data and use the action panel for next steps.</div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="card-surface p-6 lg:col-span-2">
            <div class="text-sm font-semibold text-brand-950">Details</div>
            <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div>
                    <div class="text-xs text-brand-900/70">Status</div>
                    <div class="mt-1 font-semibold text-brand-950">{{ ucfirst($leave->status) }}</div>
                </div>
                <div>
                    <div class="text-xs text-brand-900/70">Requested</div>
                    <div class="mt-1 font-semibold text-brand-950">{{ $leave->created_at->format('M j, Y') }}</div>
                </div>

                @if ($viewerCanReview)
                    <div class="md:col-span-2">
                        <div class="text-xs text-brand-900/70">Employee</div>
                        <div class="mt-1 font-semibold text-brand-950">
                            {{ $leave->employee->user->name }}
                            <span class="text-brand-900/70 font-medium">· {{ $leave->employee->department?->name ?? 'Unassigned' }}</span>
                        </div>
                    </div>
                @endif

                <div class="md:col-span-2">
                    <div class="text-xs text-brand-900/70">Reason</div>
                    <div class="mt-1 text-brand-950 leading-relaxed">
                        {{ $leave->reason ?: '—' }}
                    </div>
                </div>
            </div>
        </div>

        <div class="card-surface p-6">
            <div class="text-sm font-semibold text-brand-950">Actions</div>

            @if ($viewerCanReview)
                <div class="mt-4 space-y-2">
                    <form method="POST" action="{{ route('leaves.status', $leave) }}">
                        @csrf
                        <input type="hidden" name="status" value="approved">
                        <button type="submit" class="btn-primary w-full justify-center" @disabled($leave->status !== 'pending')>Approve</button>
                    </form>

                    <form method="POST" action="{{ route('leaves.status', $leave) }}">
                        @csrf
                        <input type="hidden" name="status" value="rejected">
                        <button type="submit" class="btn-secondary w-full justify-center" @disabled($leave->status !== 'pending')>Reject</button>
                    </form>
                </div>
            @else
                <div class="mt-4 text-sm text-brand-900/70">
                    Your request will appear here once it’s reviewed.
                </div>
            @endif
        </div>
    </div>
</x-app-layout>

