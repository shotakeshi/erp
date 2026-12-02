<?php

namespace App\Http\Middleware;

use App\Enums\Language;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{

    public function handle(Request $request, Closure $next): Response
    {
        $language = Language::tryFrom($request->cookie(Language::LOCALE));
        if ($language) {
            App::setLocale($language->value);
        }

        return $next($request);
    }
}
