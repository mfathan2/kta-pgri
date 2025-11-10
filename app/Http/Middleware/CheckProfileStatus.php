<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckProfileStatus
{
    /**
     * Handle an incoming request.
     *
     * Middleware ini mengecek status profile submission user setelah login:
     * - Jika belum ada submission atau rejected -> redirect ke form lengkapi data
     * - Jika pending/partial -> redirect ke halaman menunggu verifikasi
     * - Jika approved -> lanjut ke dashboard
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        // Skip check jika user adalah admin (super_admin)
        if ($user && $user->hasRole('super_admin')) {
            return $next($request);
        }

        // Skip check untuk route-route tertentu
        $allowedRoutes = [
            'logout',
        ];

        if ($request->routeIs($allowedRoutes)) {
            return $next($request);
        }

        // Validasi akses ke halaman profile.complete
        if ($request->routeIs('profile.complete')) {
            $latestSubmission = $user->latestProfileSubmission;

            // Jika ada submission profile_complete pending, redirect ke halaman pending
            if ($user->hasProfileCompletePending()) {
                return redirect()->route('profile.status.pending');
            }

            // Jika ada submission approved, redirect ke dashboard
            if ($latestSubmission && $latestSubmission->status === 'approved') {
                return redirect()->route('dashboard');
            }

            // Jika rejected atau belum ada submission, allow akses
            return $next($request);
        }

        // Validasi akses ke halaman status
        if ($request->routeIs('profile.status.pending')) {
            // Hanya user dengan status pending PROFILE_COMPLETE yang bisa akses halaman pending
            if (! $user->hasProfileCompletePending()) {
                $latestSubmission = $user->latestProfileSubmission;

                // Jika rejected, redirect ke halaman rejected
                if ($latestSubmission && $latestSubmission->status === 'rejected') {
                    return redirect()->route('profile.status.rejected');
                }

                // Jika approved atau tidak ada submission
                if ($latestSubmission && $latestSubmission->status === 'approved') {
                    return redirect()->route('dashboard');
                }

                // Belum ada submission
                return redirect()->route('profile.complete');
            }

            return $next($request);
        }

        if ($request->routeIs('profile.status.rejected')) {
            // Hanya user yang profile_complete rejected yang bisa akses halaman rejected
            $latestSubmission = $user->latestProfileSubmission;

            if (! $latestSubmission || $latestSubmission->type !== 'profile_complete' || $latestSubmission->status !== 'rejected') {
                // Jika pending profile_complete, redirect ke halaman pending
                if ($user->hasProfileCompletePending()) {
                    return redirect()->route('profile.status.pending');
                }

                // Jika approved atau tidak ada submission profile_complete
                if ($latestSubmission && $latestSubmission->status === 'approved') {
                    return redirect()->route('dashboard');
                }

                return redirect()->route('profile.complete');
            }

            return $next($request);
        }

        // Cek apakah user perlu melengkapi profil
        if ($user && $user->needsProfileCompletion()) {
            $latestSubmission = $user->latestProfileSubmission;

            // Jika ada submission yang rejected
            if ($latestSubmission && $latestSubmission->status === 'rejected') {
                // Jika mencoba akses dashboard atau settings, izinkan (agar bisa update data)
                if ($request->routeIs(['dashboard', 'settings'])) {
                    return $next($request);
                }

                // Untuk route lain, arahkan ke halaman rejected
                return redirect()->route('profile.status.rejected');
            }

            // Jika belum pernah submit, langsung ke form
            return redirect()->route('profile.complete');
        }


        // Cek apakah submission profile_complete masih pending (bukan profile_update)
        if ($user && $user->hasProfileCompletePending()) {
            // Tidak izinkan akses ke dashboard maupun settings jika pending
            return redirect()->route('profile.status.pending');
        }

        // Jika approved atau profile_update pending, lanjutkan ke halaman yang dituju
        return $next($request);
    }
}
