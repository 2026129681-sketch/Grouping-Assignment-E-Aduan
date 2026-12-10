<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    // Usage in routes: role:user (student/staff), role:admin, role:head (head admin only)
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();

        $allowed = match ($role) {
            'user'  => $user && ! $user->isAdmin(),
            'admin' => $user && $user->isAdmin(),
            'head'  => $user && $user->isHeadAdmin(),
            default => false,
        };

        abort_unless($allowed, 403, 'Anda tidak mempunyai akses ke halaman ini.');

        return $next($request);
    }
}
