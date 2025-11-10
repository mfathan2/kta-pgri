<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class FilamentAdminAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Jika user tidak login, biarkan middleware Authenticate yang handle
        if (! $user) {
            return $next($request);
        }

        // Allowed roles untuk akses Filament admin panel (selain anggota)
        $allowedRoles = [
            'admin_kecamatan',
            'admin_kabupaten',
            'admin_provinsi',
            'super_admin',
        ];

        // Check apakah user punya salah satu role yang diizinkan (bukan anggota)
        if (! $user->hasAnyRole($allowedRoles)) {
            abort(403, 'Anda tidak memiliki akses ke halaman admin.');
        }

        // Super admin tidak perlu dicek di tabel managements
        if ($user->hasRole('super_admin')) {
            return $next($request);
        }

        // Check apakah user terdaftar di tabel managements (untuk admin lainnya)
        $isManagement = \App\Models\Management::where('user_id', $user->id)->exists();

        if (! $isManagement) {
            abort(403, 'Anda tidak terdaftar sebagai admin. Silakan hubungi administrator.');
        }

        return $next($request);
    }
}
