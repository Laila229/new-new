<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckEmployeePermission
{
    public function handle(Request $request, Closure $next, $permission)
    {
        $user = Auth::user();

        if (!$user->is_active) {
            Auth::logout();
            return redirect()->route('login')->with('error', 'Your account is inactive.');
        }

        // تحقق من الصلاحية
        if ($permission === 'create' && !$user->can_create) {
            abort(403);
        }

        if ($permission === 'print' && !$user->can_print) {
            abort(403);
        }

        return $next($request);
    }
}
