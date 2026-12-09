<?php

namespace App\Http\Requests;

use App\Enums\LeaveTransactionType;
use App\Queries\LeaveBalanceQuery;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LeaveBalanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(LeaveBalanceQuery $leaveBalanceQuery): array
    {
        $isAdjustment = $this->input('transaction_type') === LeaveTransactionType::ADJUSTMENT->value;

        return [
            'leave_type_id' => ['required', 'integer', 'exists:leave_types,id'],
            'year' => ['required', 'integer', Rule::in($leaveBalanceQuery->yearOptions())],
            'transaction_type' => [
                'required',
                Rule::in(LeaveTransactionType::values(LeaveTransactionType::manualTypes())),
            ],
            'days' => [
                'required',
                'decimal:0,2',
                'min:-99',
                'max:99',
                $isAdjustment ? 'not_in:0' : 'gt:0',
            ],
            'note' => [
                Rule::requiredIf($isAdjustment),
                'nullable',
                'string',
                'max:1000',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'days.not_in' => __('site.leave_balances.days_not_zero'),
        ];
    }

    public function attributes(): array
    {
        return [
            'leave_type_id' => __('site.leave_balances.leave_type'),
            'year' => __('site.leave_balances.year'),
            'transaction_type' => __('site.leave_balances.transaction_type'),
            'days' => __('site.leave_balances.days'),
            'note' => __('site.leave_balances.note'),
        ];
    }
}
