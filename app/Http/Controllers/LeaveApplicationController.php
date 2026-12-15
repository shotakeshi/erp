<?php

namespace App\Http\Controllers;

use App\Http\Requests\LeaveApplicationRequest;
use App\Http\Requests\RejectLeaveRequest;
use App\Models\LeaveApplication;
use App\Models\LeaveType;
use App\Queries\LeaveApplicationQuery;
use App\Queries\LeaveBalanceQuery;
use App\Services\LeaveService;
use App\Services\Shared\FormOptionService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LeaveApplicationController extends Controller
{
    private const FILTER_KEYS = [
        'search',
        'status',
        'pending_my_approval',
        'mine',
        'employee_id',
        'team_id',
        'leave_type_id',
        'start_date',
        'end_date',
    ];

    public function __construct(
        protected FormOptionService $formOptionService,
        protected LeaveApplicationQuery $leaveApplicationQuery,
        protected LeaveBalanceQuery $leaveBalanceQuery,
        protected LeaveService $leaveService,
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {

        $leaveTypes = LeaveType::query()->get();
        $user = $request->user();
        $employees = $this->formOptionService->employeeOptions();
        return view('leave-applications.index', [
            'leaveApplications' => $this->leaveApplicationQuery->paginate($request->only(self::FILTER_KEYS), $user),
            'statusCounts' => $this->leaveApplicationQuery->statusCounts($user),
            'pendingMyApprovalCount' => $this->leaveApplicationQuery->awaitingApprovalCount($user),
            'mineCount' => $this->leaveApplicationQuery->submittedCount($user),
            'employees' => $employees,
            'applicants' => $user->canApplyLeaveForOthers()
                ? $employees
                : $employees->where('id', $user->employee?->getKey())->values(),
            'teams' => $this->formOptionService->teamOptions(),
            'teamOptionsByEmployee' => $this->formOptionService->TeamOptionsByEmployee(),
            'leaveTypes' => $leaveTypes->where('is_active', true),
            'filterLeaveTypes' => $leaveTypes,
        ]);
    }

    public function store(LeaveApplicationRequest $request): RedirectResponse
    {
        $this->leaveService->create($request->validated(), $request->user());

        return redirect()
            ->route('leave-applications.index')
            ->with('success', __('site.leave_applications.submitted_message'));
    }

    public function show(LeaveApplication $leaveApplication): View
    {
        $leaveApplication->load([
            'employee',
            'employee.reportingManager',
            'employee.department',
            'employee.position',
            'employee.teams',
            'team',
            'leaveType',
            'approver',
            'canceller',
        ]);

        $balanceSummary = $leaveApplication->leaveType->deduct_from_balance
            ? $this->leaveBalanceQuery
                ->summariesFor($leaveApplication->employee, $leaveApplication->start_date->year)
                ->firstWhere('id', $leaveApplication->leave_type_id)
            : null;

        return view('leave-applications.show', [
            'leaveApplication' => $leaveApplication,
            'balanceSummary' => $balanceSummary,
        ]);
    }

    public function approve(Request $request, LeaveApplication $leaveApplication): RedirectResponse
    {
        $this->leaveService->approve(
            $leaveApplication,
            $request->user()
        );

        return back()->with('success', __('site.leave_applications.approved_message'));
    }

    public function reject(RejectLeaveRequest $request, LeaveApplication $leaveApplication): RedirectResponse
    {
        $this->leaveService->reject(
            $leaveApplication,
            $request->user(),
            $request->validated('rejection_reason'),
        );

        return back()->with('success', __('site.leave_applications.rejected_message'));
    }

    public function cancel(Request $request, LeaveApplication $leaveApplication): RedirectResponse
    {
        $this->leaveService->cancel($leaveApplication, $request->user());

        return back()->with('success', __('site.leave_applications.cancelled_message'));
    }
}
