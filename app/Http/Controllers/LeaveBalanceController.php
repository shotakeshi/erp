<?php

namespace App\Http\Controllers;

use App\Enums\LeaveTransactionType;
use App\Http\Requests\LeaveBalanceRequest;
use App\Models\Employee;
use App\Models\LeaveType;
use App\Queries\LeaveBalanceQuery;
use App\Services\LeaveBalanceService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LeaveBalanceController extends Controller
{
    public function __construct(
        protected LeaveBalanceQuery $leaveBalanceQuery,
        protected LeaveBalanceService $leaveBalanceService,
    ) {}

    public function index(Request $request): View
    {
        $leaveTypes = $this->leaveBalanceQuery->leaveTypeOptions();
        $leaveType = $this->selectedLeaveType($leaveTypes, $request->query('leave_type_id'));
        $employees = $leaveType ? $this->leaveBalanceQuery->paginate($leaveType, $request->only('search')) : null;

        return view('leave-balances.index', [
            'leaveTypes' => $leaveTypes,
            'leaveType' => $leaveType,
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
        $this->leaveBalanceService->adjust($employee, $request->validated(), $request->user());

        return redirect()
            ->route('leave-balances.edit', [$employee, 'leave_type_id' => $request->validated('leave_type_id')])
            ->with('success', __('site.leave_balances.adjusted_message'));
    }

    private function balanceView(Request $request, Employee $employee, bool $isEditing): View
    {
        $leaveTypes = $this->leaveBalanceQuery->leaveTypeOptions();

        return view('leave-balances.show', [
            'employee' => $employee,
            'leaveTypes' => $leaveTypes,
            'selectedLeaveType' => $this->selectedLeaveType($leaveTypes, $request->query('leave_type_id')),
            'summaries' => $this->leaveBalanceQuery->summariesFor($employee),
            'transactions' => $this->leaveBalanceQuery->transactions($employee),
            'transactionTypes' => LeaveTransactionType::manualOptions(),
            'isEditing' => $isEditing,
        ]);
    }

    /**
     * Use the requested leave type when it has a balance, otherwise the first active one.
     */
    private function selectedLeaveType(EloquentCollection $leaveTypes, $leaveTypeId): ?LeaveType
    {
        return $leaveTypes->firstWhere('id', (int) $leaveTypeId) ?? $leaveTypes->first();
    }
}
