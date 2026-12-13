<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\ConvertsDisplayDates;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LeaveApplicationRequest extends FormRequest
{
    use ConvertsDisplayDates;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'employee_id' => ['required', 'integer', 'exists:employees,id'],
            'team_id' => ['required', 'integer', 'exists:teams,id'],
            'leave_type_id' => ['required', 'integer', 'exists:leave_types,id'],
            'start_date' => ['required', 'date_format:d/m/Y', 'before_or_equal:end_date','after_or_equal:today',],
            'end_date' => [
                'required',
                'date_format:d/m/Y',
                'after_or_equal:start_date',

                Rule::when($this->boolean('is_half_day'), ['same:start_date']),
            ],
            'is_half_day' => ['required', 'boolean'],
            'half_day_session' => [
                'exclude_unless:is_half_day,true',
                'required',
                Rule::in(['morning', 'afternoon']),
            ],
            'reason' => ['required', 'string', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return [
            'employee_id' => __('site.leave_applications.employee'),
            'team_id' => __('site.leave_applications.team'),
            'leave_type_id' => __('site.leave_applications.leave_type'),
            'start_date' => __('site.leave_applications.start_date'),
            'end_date' => __('site.leave_applications.end_date'),
            'is_half_day' => __('site.leave_applications.half_day'),
            'half_day_session' => __('site.leave_applications.half_day_session'),
            'reason' => __('site.leave_applications.reason'),
        ];
    }

    protected function displayDateAttributes(): array
    {
        return ['start_date', 'end_date'];
    }
}
