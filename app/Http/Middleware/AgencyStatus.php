<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AgencyStatus
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->hasRole('agency') ) {
            $user = Auth::user();
            if ($user->agency_name) {
                return $next($request);
            } else {
                return redirect('profile')->with('error', 'Please complete your profile.');
            }
        }
        return $next($request);
    }
}
