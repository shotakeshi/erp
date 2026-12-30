<?php

namespace App\Http\Controllers;

use App\Queries\DashboardQuery;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly DashboardQuery $dashboardQuery,
    ) {}

    public function index(): View
    {
        $today = today()->toDateString();
        $leaveWeek = $this->dashboardQuery->leaveInWeekOf(today());

        return view('dashboard.index', [
            'employeeOverview' => $this->dashboardQuery->employeeOverview(),
            'leaveWeek' => $leaveWeek,
            'activeDate' => $leaveWeek->has($today) ? $today : $leaveWeek->keys()->last(),
        ]);
    }
}
