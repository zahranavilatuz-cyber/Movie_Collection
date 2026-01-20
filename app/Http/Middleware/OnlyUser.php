<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class OnlyUser
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
{
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    $role = strtolower(trim((string) auth()->user()->role));

    // admin tidak boleh masuk area user
    if ($role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    // kalau bukan user (misal null/role lain), paksa tolak/redirect
    if ($role !== 'user') {
        return redirect()->route('login');
    }

    return $next($request);
}

}
