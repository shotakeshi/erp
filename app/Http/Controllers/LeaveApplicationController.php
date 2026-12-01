<?php

namespace App\Http\Controllers;

use App\Http\Requests\LeaveApplicationRequest;
use App\Http\Requests\RejectLeaveRequest;
use App\Models\LeaveApplication;
use App\Models\LeaveType;
use App\Queries\LeaveApplicationQuery;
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
        'employee_id',
        'team_id',
        'leave_type_id',
        'start_date',
        'end_date',
    ];

    public function __construct(
        protected FormOptionService     $formOptionService,
        protected LeaveApplicationQuery $leaveApplicationQuery,
        protected LeaveService          $leaveService,
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {

        $leaveTypes = LeaveType::query()->get();
        return view('leave-applications.index', [
            'leaveApplications' => $this->leaveApplicationQuery->paginate($request->only(self::FILTER_KEYS)),
            'statusCounts' => $this->leaveApplicationQuery->statusCounts(),
            'employees' => $this->formOptionService->employeeOptions(),
            'teams' => $this->formOptionService->teamOptions(),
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
