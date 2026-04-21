<x-app-layout>
    <x-slot name="header">
        <div>
            <div class="text-sm text-brand-900/70">Employees</div>
            <h2 class="mt-1 font-semibold text-xl tracking-tight text-brand-950 leading-tight">
                New employee
            </h2>
        </div>
    </x-slot>

    <div class="card-surface p-6">
        <form method="POST" action="{{ route('employees.store') }}" class="grid grid-cols-1 lg:grid-cols-2 gap-5">
            @csrf

            <div class="lg:col-span-2 grid grid-cols-1 lg:grid-cols-2 gap-5">
                <div>
                    <x-input-label for="name" value="Full name" />
                    <input id="name" name="name" value="{{ old('name') }}" class="input mt-2" placeholder="e.g. Darshan Patel" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="email" value="Email" />
                    <input id="email" name="email" type="email" value="{{ old('email') }}" class="input mt-2" placeholder="name@company.com" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>
            </div>

            @if ($canSetRole)
                <div>
                    <x-input-label for="role" value="Role" />
                    <select id="role" name="role" class="input mt-2">
                        <option value="employee" @selected(old('role', 'employee') === 'employee')>Employee</option>
                        <option value="manager" @selected(old('role') === 'manager')>Manager</option>
                        <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                    </select>
                    <x-input-error :messages="$errors->get('role')" class="mt-2" />
                </div>
            @endif

            <div>
                <x-input-label for="department_id" value="Department" />
                <select id="department_id" name="department_id" class="input mt-2">
                    <option value="">Unassigned</option>
                    @foreach ($departments as $d)
                        <option value="{{ $d->id }}" @selected((string) old('department_id') === (string) $d->id)>{{ $d->name }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('department_id')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="position" value="Position" />
                <input id="position" name="position" value="{{ old('position') }}" class="input mt-2" placeholder="e.g. Frontend Developer" />
                <x-input-error :messages="$errors->get('position')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="phone" value="Phone" />
                <input id="phone" name="phone" value="{{ old('phone') }}" class="input mt-2" placeholder="Optional" />
                <x-input-error :messages="$errors->get('phone')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="join_date" value="Join date" />
                <input id="join_date" name="join_date" type="date" value="{{ old('join_date') }}" class="input mt-2" />
                <x-input-error :messages="$errors->get('join_date')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="status" value="Status" />
                <select id="status" name="status" class="input mt-2">
                    <option value="active" @selected(old('status', 'active') === 'active')>Active</option>
                    <option value="inactive" @selected(old('status') === 'inactive')>Inactive</option>
                </select>
                <x-input-error :messages="$errors->get('status')" class="mt-2" />
            </div>

            <div class="lg:col-span-2">
                <x-input-label for="address" value="Address" />
                <textarea id="address" name="address" rows="3" class="input mt-2">{{ old('address') }}</textarea>
                <x-input-error :messages="$errors->get('address')" class="mt-2" />
            </div>

            <div class="lg:col-span-2">
                <x-input-label for="temp_password" value="Temporary password (optional)" />
                <input id="temp_password" name="temp_password" type="text" value="{{ old('temp_password') }}" class="input mt-2" placeholder="Leave blank to auto-generate" />
                <x-input-error :messages="$errors->get('temp_password')" class="mt-2" />
                <div class="mt-2 text-xs text-brand-900/70">
                    If left blank, we generate a secure password and show it once after saving.
                </div>
            </div>

            <div class="lg:col-span-2 flex items-center gap-3 pt-2">
                <x-primary-button>Save</x-primary-button>
                <a href="{{ route('employees.index') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</x-app-layout>

