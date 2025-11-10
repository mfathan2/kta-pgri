<?php

namespace App\Filament\Resources\MemberProfiles\Pages;

use App\Filament\Resources\MemberProfiles\MemberProfileResource;
use App\Models\UserDocument;
use App\Models\WorkData;
use Filament\Resources\Pages\CreateRecord;

class CreateMemberProfile extends CreateRecord
{
    use CreateRecord\Concerns\HasWizard;

    protected static string $resource = MemberProfileResource::class;

    protected array $workDataFields = [];

    protected array $documentsFields = [];

    protected function getSteps(): array
    {
        return MemberProfileResource::getWizardSteps();
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Extract work data and documents
        $this->workDataFields = $data['workData'] ?? [];
        $this->documentsFields = $data['documents'] ?? [];

        // Remove them from main data
        unset($data['workData'], $data['documents']);

        return $data;
    }

    protected function afterCreate(): void
    {
        // Create or update work data
        WorkData::updateOrCreate(
            ['user_id' => $this->record->user_id],
            $this->workDataFields ?? []
        );

        // Handle document uploads
        if (! empty($this->documentsFields)) {
            foreach ($this->documentsFields as $type => $filePath) {
                if ($filePath) {
                    UserDocument::create([
                        'user_id' => $this->record->user_id,
                        'document_type' => $type,
                        'file_path' => $filePath,
                        'file_name' => basename($filePath),
                        'uploaded_at' => now(),
                    ]);
                }
            }
        }
    }

    protected function getRedirectUrl(): string
    {
        // Redirect to list after create to avoid 404 on edit page
        // (member might not have work data yet so won't pass wilayah filter)
        return $this->getResource()::getUrl('index');
    }
}
