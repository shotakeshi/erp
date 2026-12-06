<?php

namespace App\Models;

use App\Enums\ActivityModule;
use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Position extends Model
{
    use LogsActivity;

    public const ACTIVITY_MODULE = ActivityModule::POSITION;

    protected $fillable = ['name', 'description', 'department_id', 'level', 'salary_min', 'salary_max'];

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class);
    }
}
