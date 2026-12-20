<?php

namespace App\Http\Middleware;

class Active
{
    public function handle($request, $next, $role = null)
    {
        if ($request->user()?->is_blocked && $request->hasSession()) {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            abort(403);
        }
        abort_if($request->user()?->is_blocked || ($role === 'admin' && ! $request->user()?->is_admin), 403);

        return $next($request);
    }
}
