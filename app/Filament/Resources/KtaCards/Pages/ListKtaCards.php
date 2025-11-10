<?php

namespace App\Filament\Resources\KtaCards\Pages;

use App\Filament\Resources\KtaCards\KtaCardResource;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListKtaCards extends ListRecords
{
    protected static string $resource = KtaCardResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Create action removed - use Generate KTA action instead
        ];
    }

    protected function getTableQuery(): ?Builder
    {
        // Load member profiles dengan eager loading user, kta card, dan work data
        return parent::getTableQuery()
            ->with(['user', 'ktaCard', 'workData']);
    }
}
