<?php

namespace App\Models;

use App\Enums\ActivityModule;
use App\Enums\ContractType;
use App\Enums\Gender;
use App\Enums\UserStatus;
use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employee extends Model
{
    use SoftDeletes, LogsActivity;

    public const ACTIVITY_MODULE = ActivityModule::EMPLOYEE;
    protected array $activityIgnore = ['salary'];

    protected $fillable = [
        'user_id', 'employee_id', 'first_name', 'last_name', 'email', 'phone',
        'dob', 'gender', 'nationality', 'address', 'city', 'state', 'country', 'postal_code',
        'department_id', 'position_id', 'reporting_manager_id', 'date_of_joining',
        'contract_type', 'salary', 'avatar',
    ];

    protected $casts = [
        'dob' => 'date',
        'date_of_joining' => 'date',
        'salary' => 'decimal:2',
        'gender' => Gender::class,
        'contract_type' => ContractType::class,
    ];

    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function getEmployeeIdFullNameAttribute(): string
    {
        return "{$this->employee_id} | {$this->first_name} {$this->last_name}";
    }

    public function getDateAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Activities performed by this employee's account.
     */
    public function activities(): HasMany
    {
        return $this->hasMany(ActivityLog::class, 'user_id', 'user_id');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }

    public function reportingManager(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'reporting_manager_id');
    }

    public function teamAssignments(): HasMany
    {
        return $this->hasMany(TeamAssignment::class);
    }

    public function projectAssignments(): HasMany
    {
        return $this->hasMany(ProjectAssignment::class);
    }

    public function leaveApplications(): HasMany
    {
        return $this->hasMany(LeaveApplication::class);
    }

    public function leaveBalances(): HasMany
    {
        return $this->hasMany(LeaveBalance::class);
    }

    public function leaveTransactions(): HasMany
    {
        return $this->hasMany(LeaveTransaction::class);
    }

    public function teams(): BelongsToMany
    {
        return $this->belongsToMany(Team::class, 'team_assignments')
            ->withPivot(['role', 'start_date', 'end_date', 'is_current', 'end_reason', 'end_reason_note', 'created_by', 'ended_by'])
            ->withTimestamps()
            ->wherePivotNull('end_date')
            ->wherePivot('is_current', true);
    }

    public function scopeActive($query)
    {
        return $query->whereHas('user', function ($query) {
            $query->where('status', UserStatus::ACTIVE);
        });
    }

    /**
     * Exclude employees linked to a hidden system account
     */
    public function scopeVisible($query)
    {
        return $query->whereDoesntHave('user', function ($query) {
            $query->whereIn('email', config('app.hidden_account_emails', []));
        });
    }
}
