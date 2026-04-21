<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Leave;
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

        // Give the dashboard some life: a few attendance rows and a pending leave.
        $someEmployees = Employee::query()->inRandomOrder()->limit(5)->get();
        foreach ($someEmployees as $e) {
            for ($i = 0; $i < 6; $i++) {
                $date = now()->subDays($i)->toDateString();
                Attendance::firstOrCreate(
                    ['employee_id' => $e->id, 'date' => $date],
                    [
                        'check_in_time' => '10:05:00',
                        'check_out_time' => $i === 0 ? null : '18:15:00',
                        'status' => $i === 2 ? 'late' : 'present',
                    ],
                );
            }
        }

        $pendingFor = Employee::query()->inRandomOrder()->first();
        if ($pendingFor) {
            Leave::firstOrCreate(
                [
                    'employee_id' => $pendingFor->id,
                    'from_date' => now()->addDays(3)->toDateString(),
                    'to_date' => now()->addDays(4)->toDateString(),
                ],
                [
                    'leave_type' => 'casual',
                    'reason' => 'Family function.',
                    'status' => 'pending',
                ],
            );
        }
    }
}
