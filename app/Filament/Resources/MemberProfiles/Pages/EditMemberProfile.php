<?php

namespace App\Filament\Resources\MemberProfiles\Pages;

use App\Filament\Resources\MemberProfiles\MemberProfileResource;
use App\Models\UserDocument;
use App\Models\WorkData;
use Filament\Resources\Pages\EditRecord;

class EditMemberProfile extends EditRecord
{
    use EditRecord\Concerns\HasWizard;

    protected static string $resource = MemberProfileResource::class;

    protected array $workDataFields = [];

    protected array $documentsFields = [];

    protected function getSteps(): array
    {
        return MemberProfileResource::getWizardSteps();
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Load work data
        $workData = $this->record->workData;
        if ($workData) {
            $data['workData'] = $workData->toArray();
        }

        // Load documents
        $documents = $this->record->documents;
        if ($documents->isNotEmpty()) {
            $data['documents'] = [];
            foreach ($documents as $doc) {
                $data['documents'][$doc->document_type] = $doc->file_path;
            }
        }

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Extract work data and documents
        $this->workDataFields = $data['workData'] ?? [];
        $this->documentsFields = $data['documents'] ?? [];

        // Remove them from main data
        unset($data['workData'], $data['documents']);

        return $data;
    }

    protected function afterSave(): void
    {
        // Update or create work data
        WorkData::updateOrCreate(
            ['user_id' => $this->record->user_id],
            $this->workDataFields
        );

        // Handle document uploads
        if (! empty($this->documentsFields)) {
            foreach ($this->documentsFields as $type => $filePath) {
                if ($filePath) {
                    // Check if document already exists
                    $existingDoc = UserDocument::where('user_id', $this->record->user_id)
                        ->where('document_type', $type)
                        ->first();

                    if ($existingDoc) {
                        // Update existing document
                        $existingDoc->update([
                            'file_path' => $filePath,
                            'file_name' => basename($filePath),
                            'uploaded_at' => now(),
                        ]);
                    } else {
                        // Create new document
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
    }

    protected function getHeaderActions(): array
    {
        return [
            // Delete action removed for data protection
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
