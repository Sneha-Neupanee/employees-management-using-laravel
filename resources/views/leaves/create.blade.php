<x-app-layout>
    <x-slot name="header">
        <div>
            <div class="text-sm text-brand-900/70">Leave</div>
            <h2 class="mt-1 font-semibold text-xl tracking-tight text-brand-950 leading-tight">
                Request leave
            </h2>
        </div>
    </x-slot>

    <div class="card-surface p-6 max-w-2xl">
        <form method="POST" action="{{ route('leaves.store') }}" class="grid grid-cols-1 md:grid-cols-2 gap-5">
            @csrf

            <div class="md:col-span-2">
                <x-input-label for="leave_type" value="Leave type" />
                <select id="leave_type" name="leave_type" class="input mt-2">
                    <option value="casual" @selected(old('leave_type') === 'casual')>Casual</option>
                    <option value="sick" @selected(old('leave_type') === 'sick')>Sick</option>
                    <option value="work_from_home" @selected(old('leave_type') === 'work_from_home')>Work from home</option>
                    <option value="unpaid" @selected(old('leave_type') === 'unpaid')>Unpaid</option>
                    <option value="other" @selected(old('leave_type') === 'other')>Other</option>
                </select>
                <x-input-error :messages="$errors->get('leave_type')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="from_date" value="From" />
                <input id="from_date" name="from_date" type="date" value="{{ old('from_date') }}" class="input mt-2" />
                <x-input-error :messages="$errors->get('from_date')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="to_date" value="To" />
                <input id="to_date" name="to_date" type="date" value="{{ old('to_date') }}" class="input mt-2" />
                <x-input-error :messages="$errors->get('to_date')" class="mt-2" />
            </div>

            <div class="md:col-span-2">
                <x-input-label for="reason" value="Reason (optional)" />
                <textarea id="reason" name="reason" rows="4" class="input mt-2" placeholder="Keep it short and clear.">{{ old('reason') }}</textarea>
                <x-input-error :messages="$errors->get('reason')" class="mt-2" />
            </div>

            <div class="md:col-span-2 flex items-center gap-3 pt-2">
                <x-primary-button>Submit</x-primary-button>
                <a href="{{ route('leaves.index') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</x-app-layout>

