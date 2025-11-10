<?php

namespace App\Http\Controllers;

use App\Models\KtaCard;

class KtaController extends Controller
{
    /**
     * Download/Print user's KTA digital card
     */
    public function download($ktaCardId = null)
    {
        $user = auth()->user();

        // If ktaCardId provided (from admin), load that card
        if ($ktaCardId) {
            $ktaCard = KtaCard::with(['user.memberProfile.documents', 'user.memberProfile.workData'])
                ->findOrFail($ktaCardId);

            // Check authorization - admin can print all, user can only print their own
            if (! $user->hasAnyRole(['super_admin', 'admin_provinsi', 'admin_kabupaten', 'admin_kecamatan'])) {
                if ($ktaCard->user_id !== $user->id) {
                    abort(403, 'Anda tidak memiliki akses untuk mencetak KTA ini.');
                }
            }
        } else {
            // User downloading their own KTA
            $ktaCard = KtaCard::where('user_id', $user->id)
                ->where('status', 'active')
                ->with(['user.memberProfile.documents', 'user.memberProfile.workData'])
                ->latest()
                ->first();
        }

        if (! $ktaCard) {
            return back()->with('error', 'KTA Digital belum tersedia.');
        }

        $memberProfile = $ktaCard->user->memberProfile;

        if (! $memberProfile) {
            return back()->with('error', 'Data profil anggota tidak ditemukan.');
        }

        return view('kta.print', compact('ktaCard', 'memberProfile'));
    }
}
