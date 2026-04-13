<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckUserStatus
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check()) {
            $user = auth()->user();
            
            if ($user->status === 'suspended' || $user->status === 'inactive') {
                auth()->logout();
                return redirect('/login')->with('error', 'Your account is not active. Please contact admin.');
            }
        }
        
        return $next($request);
    }
}