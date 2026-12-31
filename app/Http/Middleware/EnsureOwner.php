<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureOwner
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {
        $user = $request->user();

        if (! $user || ! $user->isActive() || ! $user->isOwner()) {
            abort(403, 'Only active Owners can access this section.');
        }

        return $next($request);
    }
}
