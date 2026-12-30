<?php

namespace App\Models;

use App\Enums\ActivityModule;
use App\Enums\UserStatus;
use App\Notifications\AccountPasswordResetLinkNotification;
use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, HasUuids, LogsActivity, Notifiable;

    public const ACTIVITY_MODULE = ActivityModule::USER;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'uuid',
        'status',
        'last_login_at',
        'last_login_ip',
        'activated_at',
        'created_by',
        'updated_by',
        'last_login_browser',
        'last_login_platform',
        'login_count',
        'activation_token',
        'activation_expires_at',
        'email_verified_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $appends = [
        'full_name',
    ];

    /**
     * @var list<string>
     */
    protected array $activityIgnore = [
        'activation_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'status' => UserStatus::class,
            'last_login_at' => 'datetime',
        ];
    }

    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    public function loginHistories()
    {
        return $this->hasMany(LoginHistory::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    // User.php
    public function employee()
    {
        return $this->hasOne(Employee::class);
    }

    public function canApproveAllLeave(): bool
    {
        return in_array($this->email, config('leave.approve_all_emails'), true);
    }

    public function isSuperAdmin(): bool
    {
        return in_array($this->email, config('permission.super_admin_emails', []), true);
    }

    public function canAccessSystem(): bool
    {
        return $this->status === UserStatus::ACTIVE
            && $this->employee()->onlyTrashed()->doesntExist();
    }

    public function canApplyLeaveForOthers(): bool
    {
        return $this->isSuperAdmin() || $this->canApproveAllLeave();
    }

    /**
     * @param  string  $token
     */
    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new AccountPasswordResetLinkNotification($token));
    }

    protected static function booted(): void
    {
        static::creating(callback: function (User $user) {
            if (empty($user->password)) {
                $user->password = Hash::make(
                    Str::password(16)
                );
            }
            if (auth()->check() && empty($user->created_by)) {
                $user->created_by = auth()->id();
            }
        });

        static::updating(function (User $user) {

        });
    }
}
