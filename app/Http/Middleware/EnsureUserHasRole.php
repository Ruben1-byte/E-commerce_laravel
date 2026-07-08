<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if ($request->user() === null || $request->user()->role !== $role) {
            abort(Response::HTTP_FORBIDDEN, 'Anda tidak memiliki hak akses.');
        }

        return $next($request);
    }
}