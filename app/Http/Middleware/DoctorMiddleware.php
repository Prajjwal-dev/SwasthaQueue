<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DoctorMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check() || Auth::user()->role !== 'doctor') {
            abort(403, 'Access denied.');
        }

        if (!Auth::user()->is_active) {
            Auth::logout();
            return redirect()->route('login')->withErrors([
                'phone' => 'This doctor account is deactivated.',
            ]);
        }

        $doctor = \App\Models\Doctor::where('user_id', Auth::id())->with('department')->first();
        if ($doctor && !$doctor->department?->is_active) {
            return redirect()->route('login')->withErrors([
                'phone' => 'This doctor department is inactive.',
            ]);
        }

        return $next($request);
    }
}
