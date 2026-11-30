<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        if (! $user || ! $user->is_admin) {
            return redirect()->route('admin.login');
        }
        if ($user->must_change_password && ! $request->routeIs('admin.password*', 'admin.logout')) {
            return redirect()->route('admin.password')->with('warning', 'Güvenliğiniz için ilk girişte şifrenizi değiştirmeniz gerekiyor.');
        }

        return $next($request);
    }
}
