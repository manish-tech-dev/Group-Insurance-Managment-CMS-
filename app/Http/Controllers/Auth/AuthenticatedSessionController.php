<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Session;
class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(Request $request): RedirectResponse
    {
        $password = $request->password;
        $inputLogin = $request->inputLogin;

        $request->validate([
            'inputLogin'    => 'required|string',
            'password' => 'required|string',
        ]);
        
   
        $isEmail = filter_var($inputLogin, FILTER_VALIDATE_EMAIL);
        $isMobile = preg_match('/^(?:\+91[\-\s]?|0)?[6-9]\d{9}$/', $inputLogin);
        if (!$isEmail && !$isMobile) {
            return back()->withErrors(['inputLogin' => 'Please enter a valid email or mobile number.']);
        }
 
        $user = $isEmail  ? User::where('email', $inputLogin)->first() : User::where('contact_no', $inputLogin)->first();
        if (!$user) {
            return back()->withErrors(['inputLogin' => 'Invalid mobile number or email address.']);
        }

        if ($isMobile && $isEmail == false){
            $userOtp = Session::get('user-otp');
            if($userOtp != $password){
                return back()->withErrors(['password' => 'Invalid OTP.'])->withInput();
            }
            $expiry = Session::get('user-otp-expiry');
            if (!$expiry || now()->gt($expiry)) {
                return back()->withErrors(['password' => 'OTP expired.'])->withInput();
            }
            Session::forget('user-otp');
            Session::forget('user-mobile');
            Session::forget('user-otp-expiry');
            Auth::login($user);
        }else{
            if (! Auth::attempt(['email' => $inputLogin, 'password' => $password])) {
                throw ValidationException::withMessages([
                    'password' => ['Invalid Credentials.'],
                ]);
            }
        }
        $request->session()->regenerate();
        if($user->is_temp_password){
            Session::put('is_temp_password', true);
            return redirect()->route('change.password');
        }else{
            return redirect('/dashboard');
        }
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
