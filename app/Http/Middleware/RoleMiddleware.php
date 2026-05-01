<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $role): Response
{
    $user = Auth::user();

    $map = [
        'admin'    => 0,
        'customer' => 1,
    ];

    if (!isset($map[$role])) {
        abort(403, 'Role tidak dikenali');
    }

    if ($user->role_id != $map[$role]) {
        abort(403, 'Unauthorized access.');
    }

    return $next($request);
}
}
