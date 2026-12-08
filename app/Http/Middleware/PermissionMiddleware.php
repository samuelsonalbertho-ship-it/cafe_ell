<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\RolePermission;

class PermissionMiddleware
{
    public function handle(Request $request, Closure $next, string $permission): mixed
    {
        $user = Auth::user();
        if (!$user) return redirect()->route('login');
        if ($user->role === 'admin') return $next($request);

        $perms = RolePermission::getFor($user->role);

        if (!in_array($permission, $perms)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Akses ditolak.'], 403);
            }
            return redirect()->back()->with('error', 'Anda tidak memiliki izin untuk fitur ini.');
        }

        return $next($request);
    }
}