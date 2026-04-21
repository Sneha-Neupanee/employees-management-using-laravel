<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = collect([
            'Engineering',
            'Design',
            'Operations',
            'Client Success',
            'People',
        ])->map(fn ($name) => Department::firstOrCreate(['name' => $name]));

        $admin = User::firstOrCreate(
            ['email' => 'admin@hrdesk.test'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ],
        );

        $manager = User::firstOrCreate(
            ['email' => 'manager@hrdesk.test'],
            [
                'name' => 'Manager',
                'password' => Hash::make('password'),
                'role' => 'manager',
            ],
        );

        User::firstOrCreate(
            ['email' => 'employee@hrdesk.test'],
            [
                'name' => 'Employee',
                'password' => Hash::make('password'),
                'role' => 'employee',
            ],
        );

        foreach ([$admin, $manager] as $user) {
            Employee::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'department_id' => $departments->random()->id,
                    'position' => $user->role === 'admin' ? 'HR Administrator' : 'Team Lead',
                    'phone' => null,
                    'address' => null,
                    'join_date' => now()->subMonths(10)->toDateString(),
                    'status' => 'active',
                ],
            );
        }

        // Create a small directory of employees.
        $seedNames = [
            ['Aarav Shah', 'aarav@hrdesk.test', 'Engineering', 'Backend Developer'],
            ['Meera Joshi', 'meera@hrdesk.test', 'Design', 'Product Designer'],
            ['Kabir Patel', 'kabir@hrdesk.test', 'Operations', 'Operations Associate'],
            ['Isha Mehta', 'isha@hrdesk.test', 'Client Success', 'Account Manager'],
            ['Riya Singh', 'riya@hrdesk.test', 'People', 'HR Executive'],
        ];

        foreach ($seedNames as [$name, $email, $deptName, $position]) {
            $user = User::firstOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'password' => Hash::make('password'),
                    'role' => 'employee',
                ],
            );

            $dept = $departments->firstWhere('name', $deptName);

            Employee::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'department_id' => $dept?->id,
                    'position' => $position,
                    'phone' => null,
                    'address' => null,
                    'join_date' => now()->subMonths(rand(1, 24))->toDateString(),
                    'status' => 'active',
                ],
            );
        }
    }
}
