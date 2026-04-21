<x-app-layout>
    <x-slot name="header">
        <div class="flex items-start justify-between gap-6">
            <div>
                <div class="text-sm text-brand-900/70">Attendance</div>
                <h2 class="mt-1 font-semibold text-xl tracking-tight text-brand-950 leading-tight">
                    Today
                </h2>
            </div>
            <a href="{{ route('attendance.monthly', ['employee_id' => request('employee_id')]) }}" class="btn-secondary">
                Monthly view
            </a>
        </div>
    </x-slot>

    @if (session('status'))
        <div class="mb-4 card-surface px-5 py-4 text-sm text-brand-950">
            {{ session('status') }}
        </div>
    @endif

    <div class="mb-4 card-surface p-5">
        <div class="text-sm font-semibold text-brand-950">Attendance Workspace</div>
        <div class="mt-1 text-sm text-brand-900/80">Track check-ins and check-outs for daily attendance accountability.</div>
        <div class="mt-3 text-xs text-brand-900/70">Primary actions: mark attendance, review current status, and inspect recent logs.</div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="card-surface p-6 lg:col-span-2">
            <div class="flex items-start justify-between gap-6">
                <div>
                    <div class="text-sm font-semibold text-brand-950">Check-in and check-out</div>
                    <div class="mt-1 text-sm text-brand-900/70">
                        {{ $employee->user->name }} · {{ $employee->department?->name ?? 'Unassigned' }}
                    </div>
                </div>
                <div class="text-sm text-brand-900/70">
                    {{ $today->format('D, M j') }}
                </div>
            </div>

            <div class="mt-5 grid grid-cols-1 md:grid-cols-3 gap-3">
                <div class="card-surface p-4 bg-white/60">
                    <div class="text-xs text-brand-900/70">Check-in</div>
                    <div class="mt-2 text-lg font-semibold text-brand-950">
                        {{ $todayRow?->check_in_time ? \Carbon\Carbon::createFromFormat('H:i:s', $todayRow->check_in_time)->format('g:i A') : '—' }}
                    </div>
                </div>
                <div class="card-surface p-4 bg-white/60">
                    <div class="text-xs text-brand-900/70">Check-out</div>
                    <div class="mt-2 text-lg font-semibold text-brand-950">
                        {{ $todayRow?->check_out_time ? \Carbon\Carbon::createFromFormat('H:i:s', $todayRow->check_out_time)->format('g:i A') : '—' }}
                    </div>
                </div>
                <div class="card-surface p-4 bg-white/60">
                    <div class="text-xs text-brand-900/70">Status</div>
                    <div class="mt-2 text-lg font-semibold text-brand-950">
                        {{ $todayRow?->status ? ucfirst($todayRow->status) : 'Not marked' }}
                    </div>
                </div>
            </div>

            <div class="mt-5 flex flex-wrap gap-2">
                <form method="POST" action="{{ route('attendance.checkin') }}">
                    @csrf
                    <button class="btn-primary" type="submit" @disabled($todayRow?->check_in_time)>
                        Check in
                    </button>
                </form>
                <form method="POST" action="{{ route('attendance.checkout') }}">
                    @csrf
                    <button class="btn-secondary" type="submit" @disabled(! $todayRow?->check_in_time || $todayRow?->check_out_time)>
                        Check out
                    </button>
                </form>
            </div>

            @if ($viewerCanSwitch)
                <div class="mt-6">
                    <div class="text-xs font-semibold text-brand-900/80">View another employee</div>
                    <form method="GET" action="{{ route('attendance.index') }}" class="mt-2 flex gap-2">
                        <select name="employee_id" class="input">
                            @foreach ($employeesForSwitch as $e)
                                <option value="{{ $e->id }}" @selected((string) request('employee_id', $employee->id) === (string) $e->id)>
                                    {{ $e->user->name }}
                                </option>
                            @endforeach
                        </select>
                        <button class="btn-secondary" type="submit">View</button>
                    </form>
                </div>
            @endif
        </div>

        <div class="card-surface p-6">
            <div class="text-sm font-semibold text-brand-950">Recent days</div>
            <div class="mt-4 space-y-3">
                @forelse ($logs as $row)
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <div class="text-sm font-semibold text-brand-950">{{ $row->date->format('D, M j') }}</div>
                            <div class="text-xs text-brand-900/70">
                                In: {{ $row->check_in_time ?? '—' }} · Out: {{ $row->check_out_time ?? '—' }}
                            </div>
                        </div>
                        <div class="text-xs font-semibold text-brand-900/80">
                            {{ ucfirst($row->status) }}
                        </div>
                    </div>
                @empty
                    <div class="text-sm text-brand-900/70">No attendance records yet.</div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>

