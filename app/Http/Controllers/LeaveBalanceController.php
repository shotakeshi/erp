<?php

namespace App\Http\Controllers;

use App\Enums\LeaveTransactionType;
use App\Http\Requests\LeaveBalanceRequest;
use App\Models\Employee;
use App\Models\LeaveType;
use App\Queries\LeaveBalanceQuery;
use App\Services\LeaveService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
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
        $leaveType = $this->selectedLeaveType($leaveTypes, $request->query('leave_type_id'));
        $years = $this->leaveBalanceQuery->yearOptions();
        $year = $this->selectedYear($years, $request->query('year'));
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
        $year = $this->selectedYear($years, $request->query('year'));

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

    /**
     * Use the requested leave type when it is available, otherwise the first option, with active types listed first.
     */
    private function selectedLeaveType(EloquentCollection $leaveTypes, $leaveTypeId): ?LeaveType
    {
        return $leaveTypes->firstWhere('id', (int) $leaveTypeId) ?? $leaveTypes->first();
    }

    /**
     * Use the requested year when it is available, otherwise the current one.
     */
    private function selectedYear(array $years, $year): int
    {
        return $years[(int) $year] ?? now()->year;
    }
}
