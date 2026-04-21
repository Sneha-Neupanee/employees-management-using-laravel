<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'HR Desk') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-brand-950 bg-surface-50">
        @php
            $user = auth()->user();
            $role = $user->role;
            $roleMap = [
                'admin' => [
                    'label' => 'Admin',
                    'description' => 'You have full control of the system.',
                ],
                'manager' => [
                    'label' => 'Manager',
                    'description' => 'You can manage employees and approvals for your team.',
                ],
                'employee' => [
                    'label' => 'Employee',
                    'description' => 'You can manage your attendance and leave requests.',
                ],
            ];
            $identity = $roleMap[$role] ?? $roleMap['employee'];
        @endphp
        <div class="min-h-screen lg:grid lg:grid-cols-[260px_1fr]">
            <aside class="border-r border-surface-200/70 bg-white/70 backdrop-blur px-4 py-6">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-2">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-brand-900 text-white text-sm font-semibold">HR</span>
                    <div class="leading-tight">
                        <div class="text-sm font-semibold tracking-tight text-brand-950">HR Desk</div>
                        <div class="text-[11px] text-brand-900/70">People operations</div>
                    </div>
                </a>

                <nav class="mt-8 space-y-1">
                    <a href="{{ route('dashboard') }}" class="block rounded-lg px-3 py-2 text-sm font-medium transition duration-200 {{ request()->routeIs('dashboard') ? 'bg-brand-100/70 text-brand-950' : 'text-brand-900/80 hover:bg-surface-100' }}">Dashboard</a>

                    @if (in_array($role, ['admin', 'manager'], true))
                        <a href="{{ route('employees.index') }}" class="block rounded-lg px-3 py-2 text-sm font-medium transition duration-200 {{ request()->routeIs('employees.*') ? 'bg-brand-100/70 text-brand-950' : 'text-brand-900/80 hover:bg-surface-100' }}">Employees</a>
                    @endif

                    @if ($role === 'admin')
                        <a href="{{ route('departments.index') }}" class="block rounded-lg px-3 py-2 text-sm font-medium transition duration-200 {{ request()->routeIs('departments.*') ? 'bg-brand-100/70 text-brand-950' : 'text-brand-900/80 hover:bg-surface-100' }}">Departments</a>
                    @endif

                    <a href="{{ route('attendance.index') }}" class="block rounded-lg px-3 py-2 text-sm font-medium transition duration-200 {{ request()->routeIs('attendance.*') ? 'bg-brand-100/70 text-brand-950' : 'text-brand-900/80 hover:bg-surface-100' }}">{{ $role === 'employee' ? 'My Attendance' : 'Attendance' }}</a>
                    <a href="{{ route('leaves.index') }}" class="block rounded-lg px-3 py-2 text-sm font-medium transition duration-200 {{ request()->routeIs('leaves.*') ? 'bg-brand-100/70 text-brand-950' : 'text-brand-900/80 hover:bg-surface-100' }}">{{ $role === 'employee' ? 'My Leaves' : 'Leaves' }}</a>
                </nav>

                <div class="mt-8 card-surface p-3">
                    <div class="text-sm font-semibold text-brand-950">Welcome, {{ $identity['label'] }}</div>
                    <div class="mt-1 inline-flex items-center rounded-full border border-brand-200 bg-brand-50 px-2.5 py-1 text-xs font-semibold text-brand-900">
                        {{ $identity['label'] }}
                    </div>
                    <div class="text-xs text-brand-900/70 mt-2">{{ $identity['description'] }}</div>
                    <div class="mt-3 text-sm font-semibold text-brand-950">{{ $user->name }}</div>
                    <div class="text-xs text-brand-900/70 mt-0.5">{{ $user->email }}</div>
                    <div class="mt-3 flex flex-wrap gap-2">
                        <a href="{{ route('profile.edit') }}" class="btn-secondary">Profile</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn-primary">Logout</button>
                        </form>
                    </div>
                </div>
            </aside>

            <div class="px-4 sm:px-6 lg:px-8 py-8">
                @isset($header)
                    <header class="mb-6">
                        <div class="card-surface px-6 py-5">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <main>
                    {{ $slot }}
                </main>
            </div>
        </div>

        <x-toast :message="session('status')" />
    </body>
</html>
