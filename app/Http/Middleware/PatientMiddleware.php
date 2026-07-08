<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PatientMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check() || Auth::user()->role !== 'patient') {
            abort(403, 'Access denied.');
        }
        if (!Auth::user()->is_active) {
            Auth::logout();
            return redirect()->route('login')->withErrors([
                'phone' => 'This patient account is deactivated.',
            ]);
        }
        return $next($request);
    }
}
