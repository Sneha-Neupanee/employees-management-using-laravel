<x-app-layout>
    <x-slot name="header">
        <div class="flex items-start justify-between gap-6">
            <div>
                <div class="text-sm text-brand-900/70">Attendance</div>
                <h2 class="mt-1 font-semibold text-xl tracking-tight text-brand-950 leading-tight">
                    {{ $employee->user->name }}
                </h2>
                <div class="mt-1 text-sm text-brand-900/70">
                    {{ $start->format('F Y') }} · {{ $employee->department?->name ?? 'Unassigned' }}
                </div>
            </div>
            <a href="{{ route('attendance.index', ['employee_id' => request('employee_id')]) }}" class="btn-secondary">
                Back to today
            </a>
        </div>
    </x-slot>

    <div class="card-surface p-4 mb-4">
        <form method="GET" action="{{ route('attendance.monthly') }}" class="flex flex-wrap items-end gap-3">
            @if (request('employee_id'))
                <input type="hidden" name="employee_id" value="{{ request('employee_id') }}">
            @endif
            <div>
                <x-input-label for="month" value="Month" />
                <input id="month" name="month" type="month" value="{{ request('month', $start->format('Y-m')) }}" class="input mt-2" />
            </div>
            <button type="submit" class="btn-secondary">Go</button>
        </form>
    </div>

    <div class="table-shell">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-surface-50/70 text-brand-900/80">
                    <tr>
                        <th class="text-left font-semibold px-5 py-3">Date</th>
                        <th class="text-left font-semibold px-5 py-3">Check-in</th>
                        <th class="text-left font-semibold px-5 py-3">Check-out</th>
                        <th class="text-left font-semibold px-5 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-200/70">
                    @foreach ($days as $day)
                        @php($row = $day['row'])
                        <tr class="hover:bg-brand-50/40 transition duration-200">
                            <td class="px-5 py-3 font-semibold text-brand-950">
                                {{ $day['date']->format('D, M j') }}
                            </td>
                            <td class="px-5 py-3 text-brand-900/80">{{ $row?->check_in_time ?? '—' }}</td>
                            <td class="px-5 py-3 text-brand-900/80">{{ $row?->check_out_time ?? '—' }}</td>
                            <td class="px-5 py-3 text-brand-900/80">{{ $row?->status ? ucfirst($row->status) : '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>

