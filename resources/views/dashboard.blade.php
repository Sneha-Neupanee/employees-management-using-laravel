<x-app-layout>
    <x-slot name="header">
        <div class="flex items-start justify-between gap-6">
            <div>
                <div class="text-sm text-brand-900/70">Workspace</div>
                <h2 class="mt-1 font-semibold text-xl tracking-tight text-brand-950 leading-tight">
                    Welcome, {{ $roleLabel }}
                </h2>
                <p class="mt-1 text-sm text-brand-900/80">{{ $roleDescription }}</p>
            </div>
            <div class="text-sm text-brand-900/70">
                {{ $today->format('D, M j') }}
            </div>
        </div>
    </x-slot>

    <div class="card-surface p-6">
        <div class="text-sm font-semibold text-brand-950">About HR Desk</div>
        <div class="mt-2 text-sm text-brand-900/80 leading-relaxed">{{ $dashboardOverview }}</div>
        <div class="mt-4">
            <div class="text-xs font-semibold uppercase tracking-wide text-brand-900/70">Primary actions</div>
            <div class="mt-2 flex flex-wrap gap-2">
                @foreach ($primaryActions as $action)
                    <a href="{{ $action['route'] }}" class="btn-primary">{{ $action['label'] }}</a>
                @endforeach
            </div>
        </div>
    </div>

    <div class="mt-6 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-4">
        <div class="card-surface p-5 group transition duration-200 hover:-translate-y-0.5 hover:shadow-md">
            <div class="flex items-center justify-between">
                <div class="text-sm font-medium text-brand-900/70">Employees</div>
                <svg class="w-5 h-5 text-brand-700/70" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                    <circle cx="8.5" cy="7" r="4" />
                    <path d="M20 8v6" />
                    <path d="M23 11h-6" />
                </svg>
            </div>
            <div class="mt-3 text-3xl font-semibold tracking-tight text-brand-950">{{ number_format($totalEmployees) }}</div>
            <div class="mt-1 text-xs text-brand-900/70">Total employees on record</div>
        </div>

        <div class="card-surface p-5 group transition duration-200 hover:-translate-y-0.5 hover:shadow-md">
            <div class="flex items-center justify-between">
                <div class="text-sm font-medium text-brand-900/70">Active</div>
                <svg class="w-5 h-5 text-brand-700/70" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 6 9 17l-5-5" />
                </svg>
            </div>
            <div class="mt-3 text-3xl font-semibold tracking-tight text-brand-950">{{ number_format($activeEmployees) }}</div>
            <div class="mt-1 text-xs text-brand-900/70">Currently active profiles</div>
        </div>

        <div class="card-surface p-5 group transition duration-200 hover:-translate-y-0.5 hover:shadow-md">
            <div class="flex items-center justify-between">
                <div class="text-sm font-medium text-brand-900/70">Departments</div>
                <svg class="w-5 h-5 text-brand-700/70" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 21h18" />
                    <path d="M5 21V7l8-4 8 4v14" />
                    <path d="M9 21v-8h6v8" />
                </svg>
            </div>
            <div class="mt-3 text-3xl font-semibold tracking-tight text-brand-950">{{ number_format($departmentsCount) }}</div>
            <div class="mt-1 text-xs text-brand-900/70">Teams and functions</div>
        </div>

        <div class="card-surface p-5 group transition duration-200 hover:-translate-y-0.5 hover:shadow-md">
            <div class="flex items-center justify-between">
                <div class="text-sm font-medium text-brand-900/70">Today’s attendance</div>
                <svg class="w-5 h-5 text-brand-700/70" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M8 2v4" />
                    <path d="M16 2v4" />
                    <path d="M3 10h18" />
                    <path d="M4 6h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2z" />
                </svg>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <div class="text-3xl font-semibold tracking-tight text-brand-950">{{ (int) ($todayAttendance['present'] ?? 0) }}</div>
                <div class="text-sm text-brand-900/70">present</div>
            </div>
            <div class="mt-2 text-xs text-brand-900/70">
                Late: {{ (int) ($todayAttendance['late'] ?? 0) }} · Absent: {{ (int) ($todayAttendance['absent'] ?? 0) }}
            </div>
        </div>

        <div class="card-surface p-5 group transition duration-200 hover:-translate-y-0.5 hover:shadow-md">
            <div class="flex items-center justify-between">
                <div class="text-sm font-medium text-brand-900/70">Leave requests</div>
                <svg class="w-5 h-5 text-brand-700/70" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 18l6-6-6-6" />
                    <path d="M3 12h12" />
                    <path d="M19 5v14" />
                </svg>
            </div>
            <div class="mt-3 text-3xl font-semibold tracking-tight text-brand-950">{{ number_format($pendingLeaves) }}</div>
            <div class="mt-1 text-xs text-brand-900/70">Pending approval</div>
        </div>
    </div>

    <div class="mt-6 grid grid-cols-1 lg:grid-cols-2 gap-4">
        <div class="card-surface p-6">
            <div class="text-sm font-semibold text-brand-950">Quick actions</div>
            <div class="mt-3 flex flex-wrap gap-2">
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('employees.create') }}" class="btn-primary">Add employee</a>
                @endif

                @if (in_array(auth()->user()->role, ['admin', 'manager'], true))
                    <a href="{{ route('employees.index') }}" class="btn-secondary">Employees</a>
                @endif

                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('departments.index') }}" class="btn-secondary">Departments</a>
                @endif

                <a href="{{ route('attendance.index') }}" class="btn-secondary">Mark attendance</a>
                <a href="{{ route('leaves.create') }}" class="btn-secondary">Request leave</a>
            </div>
            <div class="mt-3 text-xs text-brand-900/70">Choose an action to continue your HR tasks.</div>
        </div>

        <div class="card-surface p-6">
            <div class="text-sm font-semibold text-brand-950">Recent activity</div>
            <div class="mt-3 space-y-3">
                @forelse ($recentActivity as $item)
                    <a href="{{ $item['route'] }}" class="flex items-center justify-between gap-4 rounded-lg border border-surface-200/70 px-3 py-2 hover:bg-surface-50 transition duration-200">
                        <div class="text-sm text-brand-950">{{ $item['title'] }}</div>
                        <div class="text-xs text-brand-900/70">{{ $item['meta'] }}</div>
                    </a>
                @empty
                    <div class="text-sm text-brand-900/70">No recent activity yet.</div>
                @endforelse
            </div>
        </div>
    </div>

    @if ($totalEmployees === 0 && $departmentsCount === 0)
        <div class="mt-6 card-surface p-6 text-sm text-brand-900/80">No data available yet. Add departments and employees to get started.</div>
    @endif
</x-app-layout>
