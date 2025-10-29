<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Auth;
class PasswordController extends Controller
{
    /**
     * Update the user's password.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);
        $dataArr = [
            'password' => Hash::make($validated['password']),
            'user_password' => $validated['password'],
        ];
        if(Auth::user()->is_temp_password){
            $request->session()->forget('is_temp_password');
            $dataArr['is_temp_password'] = false;
        }
        $request->user()->update($dataArr);
        return redirect()->route('dashboard')->with('status', 'password-updated');
    }
}
