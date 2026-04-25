<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if(isRole('admin')){
            return $next($request);
        }

        if(isRole('pimpinan')){
            return redirect()->route('dashboard')
                             ->with('error', 'Hanya Admin yang berhak tambah/edit/hapus buku.');
        }

        // anggota atau belum login
        return redirect()->route('dashboard')
                         ->with('error', 'Anda tidak berhak akses halaman ini.');
    }
}