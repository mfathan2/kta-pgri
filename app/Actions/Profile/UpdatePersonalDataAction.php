<?php

namespace App\Actions\Profile;

use App\Models\ProfileSubmission;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UpdatePersonalDataAction
{
    /**
     * Update personal data and create submission for approval
     */
    public function execute(array $personalData, $member, $workData): array
    {
        DB::beginTransaction();
        try {
            // Always get old values from current member_profile (approved data in database)
            $oldValues = $member->only(array_keys($personalData));

            // Check if this is first time submission (no approved submission yet)
            $hasApprovedSubmission = ProfileSubmission::where('user_id', Auth::id())
                ->where('type', 'profile_update')
                ->where('data', 'personal_data')
                ->where('status', 'approved')
                ->exists();

            $changedFields = [];

            // Collect only changed fields with old and new values
            foreach ($personalData as $key => $value) {
                // Normalize values for comparison (null == '' should be same)
                $oldValue = $oldValues[$key] ?? null;
                $newValue = $value;

                // Convert empty string to null for fair comparison
                if ($oldValue === '') {
                    $oldValue = null;
                }
                if ($newValue === '') {
                    $newValue = null;
                }

                // Special handling for date fields
                $dateFields = ['tgl_lhr', 'created_at', 'updated_at'];
                if (in_array($key, $dateFields)) {
                    try {
                        // Normalize both to Y-m-d format for comparison
                        if ($oldValue) {
                            $oldValue = \Carbon\Carbon::parse($oldValue)->format('Y-m-d');
                        }
                        if ($newValue) {
                            $newValue = \Carbon\Carbon::parse($newValue)->format('Y-m-d');
                        }
                    } catch (\Exception $e) {
                        // If parsing fails, use original values
                    }
                }

                if ($oldValue != $newValue) {
                    $changedFields[$key] = [
                        'old' => $oldValues[$key] ?? null,
                        'new' => $value,
                    ];
                }
            }

            // Only process if there are changes
            if (! empty($changedFields)) {
                // First time submission - auto approve and update database
                if (! $hasApprovedSubmission) {
                    // Update member profile immediately
                    $member->update($personalData);
                    $member->refresh();

                    // Create approved submission record
                    $this->createSubmission($member, $workData, $changedFields, 'approved');
                    $message = 'Data pribadi berhasil disimpan';
                } else {
                    // Subsequent update - DON'T update member_profiles yet!
                    // Only create pending submission, wait for admin approval
                    $this->createSubmission($member, $workData, $changedFields, 'pending');
                    $message = 'Data pribadi berhasil diperbarui dan dikirim untuk verifikasi';
                }
            } else {
                // No changes - don't update anything
                $message = 'Tidak ada perubahan data';
            }

            DB::commit();

            return ['success' => true, 'message' => $message];
        } catch (\Exception $e) {
            DB::rollBack();

            return ['success' => false, 'message' => 'Terjadi kesalahan: '.$e->getMessage()];
        }
    }

    /**
     * Create or update submission for personal data update
     */
    protected function createSubmission($member, $workData, array $changedFields, string $status = 'pending'): void
    {
        // Check if there's existing pending submission for this update type
        $existingPending = ProfileSubmission::where('user_id', Auth::id())
            ->where('type', 'profile_update')
            ->where('data', 'personal_data')
            ->where('status', 'pending')
            ->first();

        $submissionData = [
            'member_profile_id' => $member->id,
            'user_id' => Auth::id(),
            'type' => 'profile_update',
            'data' => 'personal_data',
            'payload' => $changedFields,
            'status' => $status,
            'submitted_at' => now(),
            'processed_at' => $status === 'approved' ? now() : null,
        ];

        if ($existingPending) {
            // Update existing pending submission (don't create duplicate)
            $existingPending->update($submissionData);
        } else {
            // No pending submission, create new one
            ProfileSubmission::create($submissionData);
        }
    }
}
