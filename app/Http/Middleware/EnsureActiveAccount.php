<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveAccount
{
    /**
     * Sign out a session whose account was blocked, deactivated or deleted after it signed in.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null || $user->canAccessSystem()) {
            return $next($request);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $message = __('common.messages.account_no_longer_active');

        if ($request->expectsJson()) {
            throw new AuthenticationException($message);
        }

        return redirect()->route('login')->withErrors(['email' => $message]);
    }
}
