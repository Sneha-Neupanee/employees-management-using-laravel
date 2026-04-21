@auth
<x-app-layout>
    <x-slot name="header">
        <div>
            <div class="text-sm text-brand-900/70">Access control</div>
            <h2 class="mt-1 font-semibold text-xl tracking-tight text-brand-950 leading-tight">
                Not authorized
            </h2>
        </div>
    </x-slot>

    <div class="card-surface p-8 max-w-xl">
        <div class="text-base font-semibold text-brand-950">You are not authorized to access this module.</div>
        <div class="mt-2 text-sm text-brand-900/70">
            Please go back to your dashboard and use modules available for your role.
        </div>
        <div class="mt-5">
            <a href="{{ route('dashboard') }}" class="btn-primary">Back to dashboard</a>
        </div>
    </div>
</x-app-layout>
@else
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Not authorized</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-surface-50 text-brand-950 flex items-center justify-center p-6">
    <div class="card-surface p-8 max-w-lg w-full">
        <div class="text-base font-semibold">You are not authorized to access this module.</div>
        <div class="mt-2 text-sm text-brand-900/70">Please sign in with an account that has access.</div>
        <div class="mt-5"><a href="{{ route('login') }}" class="btn-primary">Go to login</a></div>
    </div>
</body>
</html>
@endauth
