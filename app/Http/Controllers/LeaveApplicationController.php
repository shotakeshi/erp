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
        return view('leave-applications.index', [
            'leaveApplications' => $this->leaveApplicationQuery->paginate(
                $request->only(self::FILTER_KEYS),
                $user,
            ),
            'statusCounts' => $this->leaveApplicationQuery->statusCounts(),
            'pendingMyApprovalCount' => $this->leaveApplicationQuery->awaitingApprovalCount($user),
            'mineCount' => $this->leaveApplicationQuery->submittedCount($user),
            'employees' => $this->formOptionService->employeeOptions(),
            'teams' => $this->formOptionService->teamOptions(),
            'teamOptionsByEmployee' => $this->formOptionService->TeamOptionsByEmployee(),
            'leaveTypes' => $leaveTypes->where('is_active', true),
            'filterLeaveTypes' => $leaveTypes,
        ]);
    }

    public function store(LeaveApplicationRequest $request): RedirectResponse
    {
        $this->leaveService->create($request->validated());

        return redirect()
            ->route('leave-applications.index')
            ->with('success', __('site.leave_applications.submitted_message'));
    }

    public function show(LeaveApplication $leaveApplication): View
    {
        $leaveApplication->load([
            'employee:id,employee_id,first_name,last_name,avatar,email,department_id,position_id,reporting_manager_id',
            'employee.reportingManager' => fn ($query) => $query->active()->select(['id', 'first_name', 'last_name']),
            'employee.department:id,name',
            'employee.position:id,name',
            'employee.teams:teams.id,teams.name',
            'team:id,name',
            'leaveType:id,name,is_paid,deduct_from_balance',
            'approver:id,first_name,last_name',
            'canceller:id,first_name,last_name',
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
