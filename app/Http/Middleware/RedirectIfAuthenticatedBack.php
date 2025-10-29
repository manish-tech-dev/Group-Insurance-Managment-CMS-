<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

class RedirectIfAuthenticatedBack
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next)
    {
        // If user already logged in and tries to access login/register
        // dd($request->route()->getName());

        if (Auth::check() && 
        ($request->route()->getName() === 'login' || 
        $request->route()->getName() === 'home' ||
        (Auth::user()->is_temp_password == false && $request->route()->getName() === 'change.password'))) {
            return redirect('/dashboard');
        }
        // Prevent showing cached login page
        $response = $next($request);
        
        return $response->header('Cache-Control', 'no-cache, no-store, max-age=0, must-revalidate')
                        ->header('Pragma', 'no-cache')
                        ->header('Expires', 'Sat, 01 Jan 1990 00:00:00 GMT');
    }
}
