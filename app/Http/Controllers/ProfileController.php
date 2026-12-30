<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChangePasswordRequest;
use App\Services\AccountSessionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function changePassword(){
        return view('profiles.change-password');
    }
    public function updatePassword( ChangePasswordRequest $request, AccountSessionService $accountSessionService ): RedirectResponse
    {
        DB::transaction(function () use ($request, $accountSessionService) {
            $request->user()->update([
                'password' => Hash::make($request->password),
            ]);
            $accountSessionService->revoke($request->user());
        });
        return redirect()
            ->back()
            ->with(
                'success',
                __('common.messages.password_changed')
            );
    }
}
