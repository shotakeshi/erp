<?php

namespace App\Models;

use App\Enums\LeaveSourceType;
use App\Enums\LeaveTransactionType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeaveTransaction extends Model
{
    protected $fillable = [
        'employee_id',
        'leave_type_id',
        'year',
        'application_id',
        'reversal_of_id',
        'transaction_type',
        'source_type',
        'days',
        'period',
        'note',
        'created_by',
    ];

    protected $casts = [
        'year' => 'integer',
        'transaction_type' => LeaveTransactionType::class,
        'source_type' => LeaveSourceType::class,
        'days' => 'decimal:2',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class)->withTrashed();
    }

    public function leaveType(): BelongsTo
    {
        return $this->belongsTo(LeaveType::class);
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(LeaveApplication::class, 'application_id');
    }

    public function reversalOf(): BelongsTo
    {
        return $this->belongsTo(self::class, 'reversal_of_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
