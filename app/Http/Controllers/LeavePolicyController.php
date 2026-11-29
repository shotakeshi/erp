<?php

namespace App\Http\Controllers;

use App\Http\Requests\LeavePolicyRequest;
use App\Models\LeavePolicy;
use App\Models\LeaveType;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Throwable;

class LeavePolicyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return $this->formView(new LeavePolicy);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(LeavePolicyRequest $request): RedirectResponse
    {
        try {
            LeavePolicy::create($request->validated());

            return redirect()
                ->route('leave-policies.index')
                ->with('success', __('common.messages.created'));
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', __('common.messages.create_failed'));
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(LeavePolicy $leavePolicy): View
    {
        return $this->formView($leavePolicy);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(LeavePolicyRequest $request, LeavePolicy $leavePolicy): RedirectResponse
    {
        try {
            $leavePolicy->update($request->validated());

            return redirect()
                ->route('leave-policies.index')
                ->with('success', __('common.messages.updated'));
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', __('common.messages.update_failed'));
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(LeavePolicy $leavePolicy): RedirectResponse
    {
        try {
            $leavePolicy->delete();

            return redirect()
                ->route('leave-policies.index')
                ->with('success', __('common.messages.deleted'));
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', __('common.messages.delete_failed'));
        }
    }

    private function formView(LeavePolicy $leavePolicy): View
    {
        return view('leave-policies.index', [
            'leavePolicies' => LeavePolicy::query()
                ->with('leaveType:id,name,code')
                ->latest('effective_from')
                ->get(),
            'leaveTypes' => LeaveType::query()
                ->where(fn ($query) => $query
                    ->where('is_active', true)
                    ->orWhere('id', $leavePolicy->leave_type_id))
                ->get(['id', 'name']),
            'leavePolicy' => $leavePolicy,
        ]);
    }
}
