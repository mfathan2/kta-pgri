<?php

namespace App\Filament\Resources\MemberProfiles\Pages;

use App\Enums\JenjangMengajarEnum;
use App\Filament\Resources\MemberProfiles\MemberProfileResource;
use App\Models\MemberProfile;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListMemberProfiles extends ListRecords
{
    protected static string $resource = MemberProfileResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'semua' => Tab::make('Semua')
                ->badge(fn () => MemberProfile::count()),

            'paud' => Tab::make('PAUD')
                ->modifyQueryUsing(fn (Builder $query) => $query->whereHas('workData', fn ($q) => $q->where('jenjang_mengajar', JenjangMengajarEnum::PAUD->value)))
                ->badge(fn () => MemberProfile::whereHas('workData', fn ($q) => $q->where('jenjang_mengajar', JenjangMengajarEnum::PAUD->value))->count()),

            'tk' => Tab::make('TK/RA')
                ->modifyQueryUsing(fn (Builder $query) => $query->whereHas('workData', fn ($q) => $q->where('jenjang_mengajar', JenjangMengajarEnum::TK_RA->value)))
                ->badge(fn () => MemberProfile::whereHas('workData', fn ($q) => $q->where('jenjang_mengajar', JenjangMengajarEnum::TK_RA->value))->count()),

            'sd' => Tab::make('SD/MI')
                ->modifyQueryUsing(fn (Builder $query) => $query->whereHas('workData', fn ($q) => $q->where('jenjang_mengajar', JenjangMengajarEnum::SD_MI->value)))
                ->badge(fn () => MemberProfile::whereHas('workData', fn ($q) => $q->where('jenjang_mengajar', JenjangMengajarEnum::SD_MI->value))->count()),

            'smp' => Tab::make('SMP/MTS')
                ->modifyQueryUsing(fn (Builder $query) => $query->whereHas('workData', fn ($q) => $q->where('jenjang_mengajar', JenjangMengajarEnum::SMP_MTS->value)))
                ->badge(fn () => MemberProfile::whereHas('workData', fn ($q) => $q->where('jenjang_mengajar', JenjangMengajarEnum::SMP_MTS->value))->count()),

            'sma' => Tab::make('SMA/MA')
                ->modifyQueryUsing(fn (Builder $query) => $query->whereHas('workData', fn ($q) => $q->where('jenjang_mengajar', JenjangMengajarEnum::SMA_MA->value)))
                ->badge(fn () => MemberProfile::whereHas('workData', fn ($q) => $q->where('jenjang_mengajar', JenjangMengajarEnum::SMA_MA->value))->count()),

            'smk' => Tab::make('SMK')
                ->modifyQueryUsing(fn (Builder $query) => $query->whereHas('workData', fn ($q) => $q->where('jenjang_mengajar', JenjangMengajarEnum::SMK->value)))
                ->badge(fn () => MemberProfile::whereHas('workData', fn ($q) => $q->where('jenjang_mengajar', JenjangMengajarEnum::SMK->value))->count()),
        ];
    }
}
