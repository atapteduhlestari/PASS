<?php
// app/Http/Middleware/RoleMiddleware.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            abort(403);
        }

        $user = Auth::user();

        // Mapping role string ke method di User model
        $roleMethodMap = [
            'admin_pusat' => 'isAdmin',
            'sbu_koordinator' => 'isSbu',
            'partner' => 'isPartner',
            'admin_proyek'=>'isAdminProyek'
        ];

        // Flatten roles
        $allowedRoles = [];
        foreach ($roles as $role) {
            if (str_contains($role, '|')) {
                foreach (explode('|', $role) as $r) {
                    $allowedRoles[] = $r;
                }
            } else {
                $allowedRoles[] = $role;
            }
        }

        // Cek apakah user memiliki salah satu role yang diizinkan
        foreach ($allowedRoles as $role) {
            if (isset($roleMethodMap[$role]) && $user->{$roleMethodMap[$role]}()) {
                return $next($request);
            }
        }

        // Jika tidak ada yang cocok
        abort(403, 'ANDA TIDAK PUNYA AKSES');
    }
}
