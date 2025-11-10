<?php

namespace App\Filament\Resources\ProfileUpdates\Pages;

use App\Filament\Resources\ProfileUpdates\ProfileUpdateResource;
use Filament\Resources\Pages\EditRecord;

class EditProfileUpdate extends EditRecord
{
    protected static string $resource = ProfileUpdateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            //
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
