<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TestStaffSeeder extends Seeder
{
    public function run(): void
    {
        // ស្វែងរក Role របស់ staff
        $staffRole = Role::where('name', 'staff')->first();
        $dept = Department::first();

        $testStaffs = [
            [
                'employee_code' => 'FLC-ST-010',
                'name' => 'កែវ វិសាល',
                'email' => 'visal@flc.org.kh',
            ],
            [
                'employee_code' => 'FLC-ST-011',
                'name' => 'លី ម៉ាលី',
                'email' => 'maly@flc.org.kh',
            ],
            [
                'employee_code' => 'FLC-ST-012',
                'name' => 'សេង បូណ៌មី',
                'email' => 'bormey@flc.org.kh',
            ],
        ];

        foreach ($testStaffs as $data) {
            User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'role_id' => $staffRole->id,
                    'department_id' => $dept?->id,
                    'employee_code' => $data['employee_code'],
                    'name' => $data['name'],
                    'password' => Hash::make('password123'),
                    'is_active' => true,
                ]
            );
        }
    }
}
