<?php

namespace App\Http\Requests;

use App\Enums\LeaveAccrualFrequency;
use App\Http\Requests\Concerns\ConvertsDisplayDates;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class LeavePolicyRequest extends FormRequest
{
    use ConvertsDisplayDates;

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (! $this->boolean('is_accrual_enabled')) {
            $this->merge([
                'accrual_days' => 0,
                'accrual_frequency' => null,
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'leave_type_id' => [
                'required',
                'integer',
                'exists:leave_types,id',
            ],
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'description' => [
                'nullable',
                'string',
                'max:5000',
            ],
            'is_accrual_enabled' => [
                'required',
                'boolean',
            ],
            'accrual_days' => [
                'required_if_accepted:is_accrual_enabled',
                'decimal:0,2',
                'min:0',
                'max:99',
            ],
            'accrual_frequency' => [
                'nullable',
                'required_if_accepted:is_accrual_enabled',
                new Enum(LeaveAccrualFrequency::class),
            ],
            'effective_from' => ['required', 'date_format:d/m/Y'],
            'effective_to' => ['nullable', 'date_format:d/m/Y', 'after_or_equal:effective_from'],
        ];
    }

    protected function displayDateAttributes(): array
    {
        return ['effective_from', 'effective_to'];
    }

    public function attributes(): array
    {
        return [
            'leave_type_id' => __('site.leave_policies.leave_type'),
            'name' => __('site.leave_policies.name'),
            'description' => __('site.leave_policies.description'),
            'is_accrual_enabled' => __('site.leave_policies.is_accrual_enabled'),
            'accrual_days' => __('site.leave_policies.accrual_days'),
            'accrual_frequency' => __('site.leave_policies.accrual_frequency'),
            'effective_from' => __('site.leave_policies.effective_from'),
            'effective_to' => __('site.leave_policies.effective_to'),
        ];
    }
}
