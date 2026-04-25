<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle($request, Closure $next, ...$roles)
{
    // kalau belum login
    if (!auth()->check()) {
        return redirect('/login');
    }

    // cek role
    if (!in_array(auth()->user()->role, $roles)) {

        // kirim balik + pesan error
        return redirect()->back()->with('error', 'Hanya admin yang dapat insert buku baru');
    }

    return $next($request);
}
}
