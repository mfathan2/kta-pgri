<?php

namespace App\Filament\Resources\ProfileCompletes\Pages;

use App\Filament\Resources\ProfileCompletes\ProfileCompleteResource;
use Filament\Resources\Pages\ListRecords;

class ListProfileCompletes extends ListRecords
{
    protected static string $resource = ProfileCompleteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            //
        ];
    }
}
