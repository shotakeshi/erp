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
        $today = today();
        return view('dashboard.index', [
            'today' => $today,
            'employeeOverview' => $this->dashboardQuery->employeeOverview(),
            'leaveToday' => $this->dashboardQuery->leaveOn($today),
        ]);
    }
}
