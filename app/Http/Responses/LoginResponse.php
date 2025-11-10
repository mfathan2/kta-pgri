<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    /**
     * Create an HTTP response that represents the object.
     */
    public function toResponse($request): RedirectResponse|JsonResponse
    {
        $user = $request->user();

        // Jika admin, redirect ke Filament admin panel
        if ($user && $user->hasRole('super_admin')) {
            return redirect()->intended('/admin');
        }

        // Jika member, cek status profil
        // Middleware CheckProfileStatus akan handle redirect ke:
        // - /profile/complete jika belum lengkap
        // - /profile/status/pending jika pending
        // - /dashboard jika approved

        return redirect()->intended(config('fortify.home', '/dashboard'));
    }
}
