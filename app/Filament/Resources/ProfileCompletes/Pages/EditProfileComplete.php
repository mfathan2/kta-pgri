<?php

namespace App\Filament\Resources\ProfileCompletes\Pages;

use App\Filament\Resources\ProfileCompletes\ProfileCompleteResource;
use Filament\Resources\Pages\EditRecord;

class EditProfileComplete extends EditRecord
{
    protected static string $resource = ProfileCompleteResource::class;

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
