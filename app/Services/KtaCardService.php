<?php

namespace App\Services;

use App\Models\KtaCard;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class KtaCardService
{
    /**
     * Generate unique KTA card number
     */
    public function generateCardNumber(): string
    {
        do {
            // Format: KTA + 8 digit angka random
            $number = 'KTA'.str_pad(random_int(0, 99999999), 8, '0', STR_PAD_LEFT);
        } while (KtaCard::where('card_number', $number)->exists());

        return $number;
    }

    /**
     * Create KTA card for user after profile_complete approved
     */
    public function createCard(User $user): KtaCard
    {
        // Check if user already has active KTA
        $existingCard = KtaCard::where('user_id', $user->id)
            ->where('status', 'active')
            ->first();

        if ($existingCard) {
            return $existingCard;
        }

        DB::beginTransaction();
        try {
            $cardNumber = $this->generateCardNumber();
            $issueDate = Carbon::now();
            $expiryDate = Carbon::now()->addYears(5); // Berlaku 5 tahun

            $ktaCard = KtaCard::create([
                'user_id' => $user->id,
                'card_number' => $cardNumber,
                'issue_date' => $issueDate,
                'expiry_date' => $expiryDate,
                'status' => 'active',
            ]);

            DB::commit();

            return $ktaCard;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Check if KTA is expired
     */
    public function isExpired(KtaCard $card): bool
    {
        return Carbon::parse($card->expiry_date)->isPast();
    }

    /**
     * Update status to expired if expiry date passed
     */
    public function updateExpiredStatus(KtaCard $card): void
    {
        if ($this->isExpired($card) && $card->status === 'active') {
            $card->update(['status' => 'expired']);
        }
    }
}
