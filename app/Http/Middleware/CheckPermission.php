<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    public function handle(
        Request $request,
        Closure $next,
        string $module,
        string $permission
    ): Response {
        $user = $request->user();

        if (! $user || ! $user->hasPermission($module, $permission)) {
            abort(403, 'You are not authorized to perform this action.');
        }

        return $next($request);
    }
}
