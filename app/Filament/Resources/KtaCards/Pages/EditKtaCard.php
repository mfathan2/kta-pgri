<?php

namespace App\Filament\Resources\KtaCards\Pages;

use App\Filament\Resources\KtaCards\KtaCardResource;
use Filament\Resources\Pages\EditRecord;

class EditKtaCard extends EditRecord
{
    protected static string $resource = KtaCardResource::class;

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
