<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckUserLevel
{
    /**
     * Memeriksa hak akses berdasarkan kolom user_level pada tabel users.
     * Level 1 = Superadmin (akses penuh), Level 2 = Admin, Level 3 = Operator.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (!$user) {
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }

            return redirect()->route('login');
        }

        if ($user->isSuperadmin()) {
            return $next($request);
        }

        foreach ($roles as $role) {
            if ($user->hasRole((int) $role)) {
                return $next($request);
            }
        }

        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json(['message' => 'Anda tidak memiliki hak akses untuk fitur ini.'], 403);
        }

        abort(403, 'Anda tidak memiliki hak akses untuk fitur ini.');
    }
}
