<?php

namespace App\Http\Controllers;

use App\Enums\LeaveTransactionType;
use App\Http\Requests\LeaveBalanceRequest;
use App\Models\Employee;
use App\Queries\LeaveBalanceQuery;
use App\Services\LeaveService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LeaveBalanceController extends Controller
{
    public function __construct(
        protected LeaveBalanceQuery $leaveBalanceQuery,
        protected LeaveService $leaveService,
    ) {}

    public function index(Request $request): View
    {
        $leaveTypes = $this->leaveBalanceQuery->leaveTypeOptions();
        $leaveType = $leaveTypes->firstWhere('id', $request->integer('leave_type_id')) ?? $leaveTypes->first();
        $years = $this->leaveBalanceQuery->yearOptions();
        $year = $years[$request->integer('year')] ?? now()->year;
        $employees = $leaveType ? $this->leaveBalanceQuery->paginate($leaveType, $year, $request->only('search')) : null;

        return view('leave-balances.index', [
            'leaveTypes' => $leaveTypes,
            'leaveType' => $leaveType,
            'years' => $years,
            'year' => $year,
            'employees' => $employees,
        ]);
    }

    public function show(Request $request, Employee $employee): View
    {
        return $this->balanceView($request, $employee, false);
    }

    public function edit(Request $request, Employee $employee): View
    {
        return $this->balanceView($request, $employee, true);
    }

    public function update(LeaveBalanceRequest $request, Employee $employee): RedirectResponse
    {
        $this->leaveService->adjust($employee, $request->validated(), $request->user());

        return redirect()
            ->route('leave-balances.edit', [
                $employee,
                'leave_type_id' => $request->validated('leave_type_id'),
                'year' => $request->validated('year'),
            ])
            ->with('success', __('site.leave_balances.adjusted_message'));
    }

    private function balanceView(Request $request, Employee $employee, bool $isEditing): View
    {
        $leaveTypes = $this->leaveBalanceQuery->leaveTypeOptions();
        $years = $this->leaveBalanceQuery->yearOptions();
        $year = $years[$request->integer('year')] ?? now()->year;

        return view('leave-balances.show', [
            'employee' => $employee,
            'leaveTypes' => $leaveTypes,
            'years' => $years,
            'year' => $year,
            'summaries' => $this->leaveBalanceQuery->summariesFor($employee, $year),
            'transactions' => $this->leaveBalanceQuery->transactions($employee, $year),
            'transactionTypes' => LeaveTransactionType::manualOptions(),
            'isEditing' => $isEditing,
        ]);
    }
}
