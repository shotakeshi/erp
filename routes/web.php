<?php

use App\Http\Controllers\Auth\AccountController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\LeaveApplicationController;
use App\Http\Controllers\LeaveBalanceController;
use App\Http\Controllers\LeavePolicyController;
use App\Http\Controllers\LeaveTypeController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectAssignmentController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\TeamAssignmentController;
use App\Http\Controllers\TeamController;
use App\Models\LeaveApplication;
use App\Services\LocationService;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('login');
});

Route::get('/language/{language}', [LanguageController::class, 'update'])->name('language.update');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])
        ->name('login');
    Route::post('/sign-in', [LoginController::class, 'store'])
        ->name('login.store');
    Route::get('/account/activate/{token}', [AccountController::class, 'activate'])->name('account.activate');
    Route::post('/account/activate/{token}', [AccountController::class, 'completeActivation'])->name('account.activate.complete');
    Route::get('forgot', [AccountController::class, 'forgotPassword'])->name('account.forgot-password');
    Route::post('send-reset-link', [AccountController::class, 'sendResetLink'])->name('account.send-reset-link');
    Route::get('reset/{token}', [AccountController::class, 'resetPassword'])->name('password.reset');
    Route::post('reset', [AccountController::class, 'updatePassword'])->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('employees')->name('employees.')->group(function () {
        Route::middleware('permission:employees.view')->group(function () {
            Route::get('trash', [EmployeeController::class, 'trash'])->name('trash');
        });

        Route::middleware(['permission:employees.edit', 'can:manageAccount,employee'])->group(function () {
            Route::post('{employee}/resend-activation', [EmployeeController::class, 'resendActivation'])
                ->withTrashed()
                ->name('resend-activation');
            Route::post('{employee}/reset-password', [EmployeeController::class, 'resetAccountPassword'])
                ->name('reset-password');

            Route::put('{employee}/status', [EmployeeController::class, 'updateStatus'])
                ->name('status.update');
        });

        Route::middleware(['permission:employees.delete', 'can:manageAccount,employee'])->group(function () {
            Route::post('{employee}/restore', [EmployeeController::class, 'restore'])
                ->withTrashed()
                ->name('restore');
        });

        Route::put('{employee}/role', [EmployeeController::class, 'updateRole'])
            ->middleware(['permission:roles.edit', 'can:manageAccount,employee'])
            ->name('role.update');
    });

    Route::resource('employees', EmployeeController::class)
        ->middlewareFor('index', 'permission:employees.view')
        ->middlewareFor('show', 'can:view,employee')
        ->middlewareFor(['create', 'store'], 'permission:employees.create')
        ->middlewareFor(['edit', 'update'], ['permission:employees.edit', 'can:manageAccount,employee'])
        ->middlewareFor('destroy', ['permission:employees.delete', 'can:manageAccount,employee']);



//    Route::prefix('projects')->name('projects.')->group(function () {
//        Route::get('employee-options', [ProjectAssignmentController::class, 'employeeOptions'])->name('employee-options');
//        Route::get('trash', [ProjectController::class, 'trash'])->name('trash');
//        Route::post('{project}/restore', [ProjectController::class, 'restore'])->withTrashed()->name('restore');
//    });

//    Route::resource('projects', ProjectController::class);
//
//    Route::prefix('projects/{project}')->name('projects.')->group(function () {
//        Route::get('employee-options', [ProjectAssignmentController::class, 'employeeOptions'])->name('assignments.employee-options');
//        Route::post('assignments', [ProjectAssignmentController::class, 'store'])->name('assignments.store');
//        Route::put('assignments/{employee}', [ProjectAssignmentController::class, 'update'])->name('assignments.update');
//        Route::delete('assignments/{employee}', [ProjectAssignmentController::class, 'destroy'])->withTrashed()->name('assignments.destroy');
//    });

    Route::prefix('teams')->name('teams.')->group(function () {
        Route::get('employee-options', [TeamAssignmentController::class, 'employeeOptions'])
            ->middleware('permission:teams.create')
            ->name('employee-options');
        Route::get('trash', [TeamController::class, 'trash'])
            ->middleware('permission:teams.view')
            ->name('trash');
        Route::post('{team}/restore', [TeamController::class, 'restore'])
            ->withTrashed()
            ->middleware('permission:teams.delete')
            ->name('restore');
    });

    Route::resource('teams', TeamController::class)
        ->withTrashed(['show'])
        ->middlewareFor(['index', 'show'], 'permission:teams.view')
        ->middlewareFor(['create', 'store'], 'permission:teams.create')
        ->middlewareFor(['edit', 'update'], 'permission:teams.edit')
        ->middlewareFor('destroy', 'permission:teams.delete');

    Route::prefix('teams/{team}')->name('teams.')->middleware('permission:teams.members.manage')->group(function () {
        Route::get('employee-options', [TeamAssignmentController::class, 'employeeOptions'])->name('assignments.employee-options');
        Route::post('assignments', [TeamAssignmentController::class, 'store'])->name('assignments.store');
        Route::put('assignments/{employee}', [TeamAssignmentController::class, 'update'])->name('assignments.update');
        Route::delete('assignments/{employee}', [TeamAssignmentController::class, 'destroy'])->withTrashed()->name('assignments.destroy');
    });

    Route::resource('departments', DepartmentController::class)
        ->middlewareFor(['index', 'show'], 'permission:departments.view')
        ->middlewareFor(['create', 'store'], 'permission:departments.create')
        ->middlewareFor(['edit', 'update'], 'permission:departments.edit')
        ->middlewareFor('destroy', 'permission:departments.delete');

    Route::resource('positions', PositionController::class)
        ->middlewareFor(['index', 'show'], 'permission:positions.view')
        ->middlewareFor(['create', 'store'], 'permission:positions.create')
        ->middlewareFor(['edit', 'update'], 'permission:positions.edit')
        ->middlewareFor('destroy', 'permission:positions.delete');

    Route::resource('leave-types', LeaveTypeController::class)
        ->except(['create', 'show'])
        ->middlewareFor('index', 'permission:leave_types.view')
        ->middlewareFor('store', 'permission:leave_types.create')
        ->middlewareFor(['edit', 'update'], 'permission:leave_types.edit')
        ->middlewareFor('destroy', 'permission:leave_types.delete');

    Route::resource('leave-policies', LeavePolicyController::class)
        ->except(['create', 'show'])
        ->middlewareFor('index', 'permission:leave_policies.view')
        ->middlewareFor('store', 'permission:leave_policies.create')
        ->middlewareFor(['edit', 'update'], 'permission:leave_policies.edit')
        ->middlewareFor('destroy', 'permission:leave_policies.delete');

    Route::resource('leave-applications', LeaveApplicationController::class)
        ->only(['index', 'create', 'store', 'show'])
        ->middlewareFor('index', 'can:viewAny,'.LeaveApplication::class)
        ->middlewareFor(['create', 'store'], 'can:create,'.LeaveApplication::class)
        ->middlewareFor('show', 'can:view,leave_application');

    Route::patch('leave-applications/{leaveApplication}/approve', [LeaveApplicationController::class, 'approve'])
        ->name('leave-applications.approve');

    Route::patch('leave-applications/{leaveApplication}/reject', [LeaveApplicationController::class, 'reject'])
        ->name('leave-applications.reject');

    Route::patch('leave-applications/{leaveApplication}/cancel', [LeaveApplicationController::class, 'cancel'])
        ->name('leave-applications.cancel');

    Route::resource('leave-balances', LeaveBalanceController::class)
        ->only(['index', 'show', 'edit', 'update'])
        ->parameters(['leave-balances' => 'employee'])
        ->middlewareFor('index', 'permission:leave_balances.view')
        ->middlewareFor('show', ['permission:leave_balances.view', 'can:viewLeaveBalances,employee'])
        ->middlewareFor(['edit', 'update'], ['permission:leave_balances.edit', 'can:viewLeaveBalances,employee']);

    Route::resource('roles', RoleController::class)
        ->except(['show'])
        ->middlewareFor('index', 'permission:roles.view')
        ->middlewareFor(['create', 'store'], 'permission:roles.create')
        ->middlewareFor(['edit', 'update'], 'permission:roles.edit')
        ->middlewareFor('destroy', 'permission:roles.delete');

    Route::prefix('profiles')->name('profiles.')->group(function () {
        Route::get('/change-password', [ProfileController::class, 'changePassword'])->name('change-password');
        Route::put('/profile/change-password', [ProfileController::class, 'updatePassword'])->name('update-password');
    });

    Route::get('/locations/wards/{province}', function (
        string $province,
        LocationService $locationService
    ) {
        return response()->json(
            $locationService->wardsByProvince($province)
        );
    });

    Route::post('/logout', [LoginController::class, 'destroy'])
        ->name('logout');
});
