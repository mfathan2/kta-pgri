<?php

namespace App\Actions\Profile;

use App\Models\ProfileSubmission;
use App\Models\WorkData;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UpdateWorkDataAction
{
    /**
     * Update work data and create submission for approval
     */
    public function execute(array $workDataForm, $workData, $member): array
    {
        DB::beginTransaction();
        try {
            // Always get old values from current work_data (approved data in database)
            $oldValues = $workData ? $workData->only(array_keys($workDataForm)) : [];

            // Check if this is first time submission (no approved submission yet)
            $hasApprovedSubmission = ProfileSubmission::where('user_id', Auth::id())
                ->where('type', 'profile_update')
                ->where('data', 'work_data')
                ->where('status', 'approved')
                ->exists();

            $changedFields = [];

            // Collect only changed fields with old and new values
            foreach ($workDataForm as $key => $value) {
                // Normalize values for comparison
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
                $dateFields = ['tmt_cpns', 'created_at', 'updated_at'];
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

            // Only process if there are changes or it's a new record
            if (! empty($changedFields) || ! $workData) {
                // First time submission - auto approve and save directly
                if (! $hasApprovedSubmission) {
                    if ($workData) {
                        $workData->update($workDataForm);
                        $workData->refresh();
                    } else {
                        $workData = WorkData::create(array_merge($workDataForm, [
                            'user_id' => Auth::id(),
                        ]));
                    }

                    $this->createSubmission($member, $workData, $changedFields, 'approved');
                    $message = 'Data pekerjaan berhasil disimpan';
                } else {
                    // Subsequent submissions - DON'T update work_data yet, wait for approval
                    // Just create submission with pending status
                    $this->createSubmission($member, $workData, $changedFields, 'pending');
                    $message = 'Perubahan data berhasil dikirim. Menunggu persetujuan admin untuk diproses.';
                }
            } else {
                // No changes - don't update anything
                $message = 'Tidak ada perubahan data';
            }

            DB::commit();

            return ['success' => true, 'message' => $message, 'workData' => $workData];
        } catch (\Exception $e) {
            DB::rollBack();

            return ['success' => false, 'message' => 'Terjadi kesalahan: '.$e->getMessage()];
        }
    }

    /**
     * Create or update submission for work data update
     */
    protected function createSubmission($member, $workData, array $changedFields, string $status = 'pending'): void
    {
        // Check if there's existing pending submission for this update type
        $existingPending = ProfileSubmission::where('user_id', Auth::id())
            ->where('type', 'profile_update')
            ->where('data', 'work_data')
            ->where('status', 'pending')
            ->first();

        $submissionData = [
            'member_profile_id' => $member->id,
            'user_id' => Auth::id(),
            'type' => 'profile_update',
            'data' => 'work_data',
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
