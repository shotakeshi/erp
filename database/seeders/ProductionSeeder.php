<?php

namespace Database\Seeders;

use App\Enums\ContractType;
use App\Enums\LeaveAccrualFrequency;
use App\Enums\UserStatus;
use App\Models\Department;
use App\Models\Employee;
use App\Models\LeavePolicy;
use App\Models\LeaveType;
use App\Models\Position;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class ProductionSeeder extends Seeder
{
    /**
     * Positions of each department, keyed by department name.
     */
    private const DEPARTMENTS = [
        'Development' => ['Project Manager', 'Team Leader', 'Tech Leader', 'Sub Leader', 'Member'],
        'IT Communication' => ['Team Leader', 'Sub Leader', 'Member'],
        'Quality Assurance / Quality Control' => ['Team Leader', 'Sub Leader', 'Member'],
        'Human Resources' => ['HRM'],
    ];

    private const TEAMS = [
        'HR' => 'HR',
        'DELI-FUZOKU' => 'Deli-Fuzoku',
        'FUZOKU' => 'Fuzoku',
        'MENS-EST' => 'MensEst',
        'MENSQZIN' => 'MensQzin',
        'PROMOTALK' => 'PromoTalk',
        'QAQC' => 'QA/QC',
        'ITCOMTOR' => 'IT Comtor',
        'OTHER' => 'Other',
    ];

    private const LEAVE_TYPES = [
        [
            'code' => 'AL',
            'name' => 'Nghỉ phép năm',
            'is_paid' => true,
            'allow_half_day' => true,
            'deduct_from_balance' => true,
            'is_carry_forward' => true,
            'max_carry_forward' => 3,
            'max_days_per_year' => 12,
            'is_active' => true,
        ],
        [
            'code' => 'UL',
            'name' => 'Nghỉ không lương',
            'is_paid' => false,
            'allow_half_day' => true,
            'deduct_from_balance' => false,
            'is_carry_forward' => false,
            'max_carry_forward' => 0,
            'max_days_per_year' => null,
            'is_active' => true,
        ],
        [
            'code' => 'WAL', // Wedding Anniversary Leave
            'name' => 'Nghỉ phép kỷ niệm kết hôn',
            'is_paid' => true,
            'allow_half_day' => false,
            'deduct_from_balance' => false,
            'is_carry_forward' => false,
            'max_carry_forward' => 0,
            'max_days_per_year' => 1,
            'is_active' => true,
        ],
        [
            'code' => 'BL', // Birthday Leave
            'name' => 'Nghỉ phép sinh nhật',
            'is_paid' => true,
            'allow_half_day' => false,
            'deduct_from_balance' => false,
            'is_carry_forward' => false,
            'max_carry_forward' => 0,
            'max_days_per_year' => 1,
            'is_active' => true,
        ],
    ];

    /**
     * Accrual policy of each leave type, keyed by leave type code.
     */
    private const LEAVE_POLICIES = [
        'AL' => [
            'name' => 'cộng phép hàng tháng',
            'description' => 'cộng phép',
            'is_accrual_enabled' => true,
            'accrual_days' => 1,
            'accrual_frequency' => LeaveAccrualFrequency::MONTHLY,
            'effective_from' => '2027-01-01',
            'effective_to' => null,
        ],
    ];

    /**
     * Employee records hold personal data, so the file stays out of Git.
     */
    private const EMPLOYEES_FILE = 'app/private/seed/employees.json';

    private const INITIAL_PASSWORD = '12345678';

    private const TEAM_ROLE = 'member';

    public function run(): void
    {
        $this->call(PermissionSeeder::class);

        Model::withoutEvents(fn () => DB::transaction(function (): void {
            $this->seedDepartmentsWithPositions();
            $this->seedTeams();
            $this->seedLeaveTypes();
            $this->seedLeavePolicies();
            $this->seedEmployees();
        }));
    }

    private function seedDepartmentsWithPositions(): void
    {
        foreach (self::DEPARTMENTS as $departmentName => $positionNames) {
            $department = Department::query()->firstOrCreate(['name' => $departmentName]);

            foreach ($positionNames as $positionName) {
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

    private function seedLeaveTypes(): void
    {
        foreach (self::LEAVE_TYPES as $leaveType) {
            LeaveType::query()->firstOrCreate(['code' => $leaveType['code']], $leaveType);
        }
    }

    private function seedLeavePolicies(): void
    {
        foreach (self::LEAVE_POLICIES as $leaveTypeCode => $leavePolicy) {
            $leaveType = LeaveType::query()->where('code', $leaveTypeCode)->firstOrFail();

            LeavePolicy::query()->firstOrCreate(['leave_type_id' => $leaveType->getKey()], $leavePolicy);
        }
    }

    private function seedEmployees(): void
    {
        $departmentIds = Department::query()->pluck('id', 'name');
        $positionIds = Position::query()->get()->mapWithKeys(
            fn (Position $position): array => ["{$position->department_id}|{$position->name}" => $position->getKey()],
        );
        $teamIds = Team::query()->withTrashed()->pluck('id', 'code');
        $employees = File::json(storage_path(self::EMPLOYEES_FILE), JSON_THROW_ON_ERROR);
        $newEmployees = [];

        foreach ($employees as $employee) {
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
                $user->assignRole($employee['role']);
            }

            $departmentId = $employee['department'] ? $departmentIds[$employee['department']] : null;

            $employeeRecord = Employee::query()->withTrashed()->firstOrCreate(
                ['email' => $employee['email']],
                [
                    'user_id' => $user->getKey(),
                    'employee_id' => $employee['employee_id'],
                    'first_name' => $employee['first_name'],
                    'last_name' => $employee['last_name'],
                    'phone' => $employee['phone'],
                    'dob' => $employee['dob'],
                    'gender' => $employee['gender'],
                    'department_id' => $departmentId,
                    'position_id' => $employee['position'] ? $positionIds["{$departmentId}|{$employee['position']}"] : null,
                    'date_of_joining' => $employee['date_of_joining'],
                    'contract_type' => ContractType::PERMANENT,
                    'salary' => 0,
                ],
            );

            if (! $employeeRecord->wasRecentlyCreated) {
                continue;
            }

            $newEmployees[] = [$employeeRecord, $employee['manager_email']];

            if ($employee['team']) {
                $employeeRecord->teamAssignments()->create([
                    'team_id' => $teamIds[$employee['team']],
                    'role' => self::TEAM_ROLE,
                    'start_date' => today()->toDateString(),
                    'is_current' => true,
                ]);
            }
        }

        $this->assignManagers($newEmployees);
    }

    private function assignManagers(array $newEmployees): void
    {
        $employeeIds = Employee::query()->pluck('id', 'email');

        foreach ($newEmployees as [$employee, $managerEmail]) {
            if ($managerEmail) {
                $employee->update(['reporting_manager_id' => $employeeIds[$managerEmail]]);
            }
        }
    }
}
