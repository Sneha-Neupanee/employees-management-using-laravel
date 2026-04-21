<x-guest-layout>
    <div class="mb-6">
        <div class="text-sm text-brand-900/70">Password reset</div>
        <div class="mt-1 text-xl font-semibold tracking-tight text-brand-950">Get a reset link</div>
        <div class="mt-2 text-sm text-brand-900/70 leading-relaxed">
            Enter your email and we’ll send a reset link.
        </div>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('Email Password Reset Link') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
