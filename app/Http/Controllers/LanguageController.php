<?php

namespace App\Http\Controllers;

use App\Enums\Language;
use Illuminate\Http\RedirectResponse;

class LanguageController extends Controller
{
    public function update(Language $language): RedirectResponse
    {
        return back()->withCookie(cookie()->forever(Language::LOCALE, $language->value));
    }
}
