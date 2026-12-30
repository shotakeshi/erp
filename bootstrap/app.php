<?php
    use App\Exceptions\ServiceException;
    use App\Http\Middleware\EnsureActiveAccount;
    use App\Http\Middleware\SetLocale;
    use Illuminate\Foundation\Application;
    use Illuminate\Foundation\Configuration\Exceptions;
    use Illuminate\Foundation\Configuration\Middleware;
    use Illuminate\Http\Request;
    use Spatie\Permission\Middleware\PermissionMiddleware;
    use Symfony\Component\HttpFoundation\Response;
    
    return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectUsersTo('/dashboard');
        $middleware->authenticateSessions();
        $middleware->web(append: [
            SetLocale::class,
            EnsureActiveAccount::class,
        ]);
        $middleware->alias([
            'permission' => PermissionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->dontReportDuplicates();
        $exceptions->dontReport([
            ServiceException::class,
        ]);
        $exceptions->render(function (ServiceException $e, Request $request) {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => $e->getMessage(),
                ], Response::HTTP_CONFLICT);
            }
            
            return back()->withInput()->with('error', $e->getMessage());
        });
    })
    ->withEvents(discover: [
        app_path('Listeners'),
    ])->create();
