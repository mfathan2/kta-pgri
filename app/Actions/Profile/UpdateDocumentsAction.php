<?php

namespace App\Actions\Profile;

use App\Models\ProfileSubmission;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UpdateDocumentsAction
{
    /**
     * Update documents and create submission for approval
     */
    public function execute($foto, $ktpFile, $ijazahFile, $member, $workData): array
    {
        DB::beginTransaction();
        try {
            // Check if this is first time submission (no approved submission yet)
            $hasApprovedSubmission = ProfileSubmission::where('user_id', Auth::id())
                ->where('type', 'profile_update')
                ->where('data', 'documents')
                ->where('status', 'approved')
                ->exists();

            $changedFields = [];
            $updateData = [];

            // IMPORTANT: Save old values BEFORE uploading new files
            $oldFoto = $member->foto;
            $oldKtpFile = $member->ktp_file;
            $oldIjazahFile = $member->ijazah_file;

            if ($foto) {
                $path = $foto->store('documents/photos'); // Private storage (default)

                $changedFields['foto'] = [
                    'old' => $oldFoto,
                    'new' => $path,
                ];
                $updateData['foto'] = $path;
            }

            if ($ktpFile) {
                $path = $ktpFile->store('documents/ktp'); // Private storage (default)

                $changedFields['ktp_file'] = [
                    'old' => $oldKtpFile,
                    'new' => $path,
                ];
                $updateData['ktp_file'] = $path;
            }

            if ($ijazahFile) {
                $path = $ijazahFile->store('documents/ijazah'); // Private storage (default)

                $changedFields['ijazah_file'] = [
                    'old' => $oldIjazahFile,
                    'new' => $path,
                ];
                $updateData['ijazah_file'] = $path;
            }

            // Only create submission if there are changes (documents uploaded)
            if (! empty($changedFields)) {
                // First time submission - auto approve and update database immediately
                if (! $hasApprovedSubmission) {
                    $member->update($updateData);

                    $this->createSubmission($member, $workData, $changedFields, 'approved');
                    $message = 'Dokumen berhasil disimpan';
                } else {
                    // Subsequent submissions - DON'T update member_profiles yet, wait for approval
                    // Files are already stored, but only update database after admin approval
                    $this->createSubmission($member, $workData, $changedFields, 'pending');
                    $message = 'Dokumen berhasil diperbarui dan dikirim untuk verifikasi';
                }
            } else {
                // No changes - don't create submission
                $message = 'Tidak ada dokumen yang diupload';
            }

            DB::commit();

            return ['success' => true, 'message' => $message];
        } catch (\Exception $e) {
            DB::rollBack();

            return ['success' => false, 'message' => 'Terjadi kesalahan: '.$e->getMessage()];
        }
    }

    /**
     * Create or update submission for document updates
     */
    protected function createSubmission($member, $workData, array $changedFields, string $status = 'pending'): void
    {
        // Check if there's existing pending submission for this update type
        $existingPending = ProfileSubmission::where('user_id', Auth::id())
            ->where('type', 'profile_update')
            ->where('data', 'documents')
            ->where('status', 'pending')
            ->first();

        $submissionData = [
            'member_profile_id' => $member->id,
            'user_id' => Auth::id(),
            'type' => 'profile_update',
            'data' => 'documents',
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
