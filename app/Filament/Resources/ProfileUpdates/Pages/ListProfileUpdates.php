<?php

namespace App\Filament\Resources\ProfileUpdates\Pages;

use App\Filament\Resources\ProfileUpdates\ProfileUpdateResource;
use Filament\Resources\Pages\ListRecords;

class ListProfileUpdates extends ListRecords
{
    protected static string $resource = ProfileUpdateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            //
        ];
    }
}
