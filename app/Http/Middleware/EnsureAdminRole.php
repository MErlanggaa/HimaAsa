<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Autentikasi diperlukan.'], 401);
            }

            return redirect()->route('admin.login')
                ->withErrors(['email' => 'Silakan masuk menggunakan akun admin yang aktif.']);
        }

        if (! $user->isAdmin()) {
            abort(403, 'Akun Anda tidak memiliki hak akses ke panel admin.');
        }

        if ($roles !== []) {
            $userRoleValue = $user->role?->value;
            if (! in_array($userRoleValue, $roles, true)) {
                abort(403, 'Anda tidak memiliki izin untuk mengakses modul ini.');
            }
        }

        return $next($request);
    }
}
