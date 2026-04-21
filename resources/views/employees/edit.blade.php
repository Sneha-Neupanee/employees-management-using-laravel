<x-app-layout>
    <x-slot name="header">
        <div>
            <div class="text-sm text-brand-900/70">Employees</div>
            <h2 class="mt-1 font-semibold text-xl tracking-tight text-brand-950 leading-tight">
                Edit employee
            </h2>
        </div>
    </x-slot>

    <div class="card-surface p-6">
        <form method="POST" action="{{ route('employees.update', $employee) }}" class="grid grid-cols-1 lg:grid-cols-2 gap-5">
            @csrf
            @method('PUT')

            <div class="lg:col-span-2 grid grid-cols-1 lg:grid-cols-2 gap-5">
                <div>
                    <x-input-label for="name" value="Full name" />
                    <input id="name" name="name" value="{{ old('name', $employee->user->name) }}" class="input mt-2" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="email" value="Email" />
                    <input id="email" name="email" type="email" value="{{ old('email', $employee->user->email) }}" class="input mt-2" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>
            </div>

            @if ($canSetRole)
                <div>
                    <x-input-label for="role" value="Role" />
                    <select id="role" name="role" class="input mt-2">
                        <option value="employee" @selected(old('role', $employee->user->role) === 'employee')>Employee</option>
                        <option value="manager" @selected(old('role', $employee->user->role) === 'manager')>Manager</option>
                        <option value="admin" @selected(old('role', $employee->user->role) === 'admin')>Admin</option>
                    </select>
                    <x-input-error :messages="$errors->get('role')" class="mt-2" />
                </div>
            @endif

            <div>
                <x-input-label for="department_id" value="Department" />
                <select id="department_id" name="department_id" class="input mt-2">
                    <option value="">Unassigned</option>
                    @foreach ($departments as $d)
                        <option value="{{ $d->id }}" @selected((string) old('department_id', $employee->department_id) === (string) $d->id)>{{ $d->name }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('department_id')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="position" value="Position" />
                <input id="position" name="position" value="{{ old('position', $employee->position) }}" class="input mt-2" />
                <x-input-error :messages="$errors->get('position')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="phone" value="Phone" />
                <input id="phone" name="phone" value="{{ old('phone', $employee->phone) }}" class="input mt-2" />
                <x-input-error :messages="$errors->get('phone')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="join_date" value="Join date" />
                <input id="join_date" name="join_date" type="date" value="{{ old('join_date', optional($employee->join_date)->format('Y-m-d')) }}" class="input mt-2" />
                <x-input-error :messages="$errors->get('join_date')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="status" value="Status" />
                <select id="status" name="status" class="input mt-2">
                    <option value="active" @selected(old('status', $employee->status) === 'active')>Active</option>
                    <option value="inactive" @selected(old('status', $employee->status) === 'inactive')>Inactive</option>
                </select>
                <x-input-error :messages="$errors->get('status')" class="mt-2" />
            </div>

            <div class="lg:col-span-2">
                <x-input-label for="address" value="Address" />
                <textarea id="address" name="address" rows="3" class="input mt-2">{{ old('address', $employee->address) }}</textarea>
                <x-input-error :messages="$errors->get('address')" class="mt-2" />
            </div>

            <div class="lg:col-span-2 flex items-center gap-3 pt-2">
                <x-primary-button>Update</x-primary-button>
                <a href="{{ route('employees.show', $employee) }}" class="btn-secondary">Back</a>
            </div>
        </form>
    </div>
</x-app-layout>

