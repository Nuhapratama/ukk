<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;

class SiswaMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check() || auth()->user()->role !== UserRole::Siswa) {
            return redirect()->route('login');
        }

        if (!auth()->user()->siswa) {
            abort(403, 'Data siswa tidak ditemukan.');
        }

        return $next($request);
    }
}
