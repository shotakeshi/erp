<?php

namespace Database\Seeders;

use App\Enums\ContractType;
use App\Enums\CoreRole;
use App\Enums\Gender;
use App\Enums\UserStatus;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ProductionSeeder extends Seeder
{
    private const DEPARTMENTS = ['DEV', 'ITCOM', 'QA/QC'];

    private const POSITIONS = ['HRM', 'PM', 'Team Leader', 'Tech Leader', 'Member', 'Sub Leader'];

    private const TEAMS = [
        'MENS-EST' => 'MensEst',
        'MENSQZIN' => 'MensQzin',
        'FUZOKU' => 'Fuzoku',
        'DELI-FUZOKU' => 'Deli-Fuzoku',
        'PROMOTALK' => 'PromoTalk',
        'QAQC' => 'QA/QC',
        'BRSE-ITCOMTOR' => 'BrSE / IT Comtor',
        'KHAC' => 'Khác',
    ];

    /**
     * phone, dob and date_of_joining are placeholders: replace them with each person's real data before seeding.
     */
    private const EMPLOYEES = [
        ['employee_id' => 'THK000', 'first_name' => 'System', 'last_name' => 'Administrator', 'email' => 'admin@erp.com', 'phone' => '0000000000', 'dob' => '2000-01-01', 'date_of_joining' => '2024-05-15', 'role' => CoreRole::ADMIN],
        ['employee_id' => 'THK001', 'first_name' => 'Phạm Quốc', 'last_name' => 'Thắng', 'email' => 'p_quocthang@thk-hd.vn', 'phone' => '0000000000', 'dob' => '2000-01-01', 'date_of_joining' => '2024-05-15', 'role' => CoreRole::LEADER],
        ['employee_id' => 'THK002', 'first_name' => 'Hà Anh', 'last_name' => 'Hiếu', 'email' => 'h_anhhieu@thk-hd.vn', 'phone' => '0000000000', 'dob' => '2000-01-01', 'date_of_joining' => '2024-05-15', 'role' => CoreRole::MANAGER],
        ['employee_id' => 'THK003', 'first_name' => 'Nguyễn Uyên Phương', 'last_name' => 'Anh', 'email' => 'n_phuonganh@thk-hd.vn', 'phone' => '0000000000', 'dob' => '2000-01-01', 'date_of_joining' => '2024-05-15', 'role' => CoreRole::HR_MANAGER],
        ['employee_id' => 'THK004', 'first_name' => 'Đặng Ngọc', 'last_name' => 'Thu', 'email' => 'd_ngocthu@thk-hd.vn', 'phone' => '0000000000', 'dob' => '2000-01-01', 'date_of_joining' => '2024-05-15', 'role' => CoreRole::HR_MANAGER],
        ['employee_id' => 'THK005', 'first_name' => 'Nguyễn Trường', 'last_name' => 'An', 'email' => 'n_truongan@thk-hd.vn', 'phone' => '0000000000', 'dob' => '2000-01-01', 'date_of_joining' => '2024-05-15', 'role' => CoreRole::EMPLOYEE],
    ];

    private const INITIAL_PASSWORD = '12345678';

    public function run(): void
    {
        $this->call(PermissionSeeder::class);

        Model::withoutEvents(fn () => DB::transaction(function (): void {
            $this->seedDepartmentsWithPositions();
            $this->seedTeams();
            $this->seedEmployees();
        }));
    }

    private function seedDepartmentsWithPositions(): void
    {
        foreach (self::DEPARTMENTS as $departmentName) {
            $department = Department::query()->firstOrCreate(['name' => $departmentName]);

            foreach (self::POSITIONS as $positionName) {
                Position::query()->firstOrCreate([
                    'name' => $positionName,
                    'department_id' => $department->getKey(),
                ]);
            }
        }
    }

    private function seedTeams(): void
    {
        foreach (self::TEAMS as $code => $name) {
            Team::query()->withTrashed()->firstOrCreate(['code' => $code], ['name' => $name]);
        }
    }

    private function seedEmployees(): void
    {
        foreach (self::EMPLOYEES as $employee) {
            $user = User::query()->firstOrCreate(
                ['email' => $employee['email']],
                [
                    'name' => "{$employee['first_name']} {$employee['last_name']}",
                    'password' => Hash::make(self::INITIAL_PASSWORD),
                    'status' => UserStatus::ACTIVE,
                    'email_verified_at' => now(),
                    'activated_at' => now(),
                ],
            );

            if ($user->wasRecentlyCreated) {
                $user->assignRole($employee['role']->value);
            }

            Employee::query()->withTrashed()->firstOrCreate(
                ['email' => $employee['email']],
                [
                    'user_id' => $user->getKey(),
                    'employee_id' => $employee['employee_id'],
                    'first_name' => $employee['first_name'],
                    'last_name' => $employee['last_name'],
                    'phone' => $employee['phone'],
                    'dob' => $employee['dob'],
                    'gender' => Gender::OTHER,
                    'date_of_joining' => $employee['date_of_joining'],
                    'contract_type' => ContractType::PERMANENT,
                    'salary' => 0,
                ],
            );
        }
    }
}
