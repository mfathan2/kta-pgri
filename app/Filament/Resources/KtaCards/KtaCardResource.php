<?php

namespace App\Filament\Resources\KtaCards;

use App\Filament\Resources\KtaCards\Pages\ListKtaCards;
use App\Filament\Resources\KtaCards\Schemas\KtaCardForm;
use App\Filament\Resources\KtaCards\Tables\KtaCardsTable;
use App\Models\MemberProfile;
use BackedEnum;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class KtaCardResource extends Resource
{
    protected static ?string $model = MemberProfile::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedIdentification;

    protected static ?string $navigationLabel = 'KTA Cards';

    protected static ?string $modelLabel = 'KTA Card';

    protected static ?string $pluralModelLabel = 'KTA Cards';

    protected static ?int $navigationSort = 7;

    public static function form(Schema $schema): Schema
    {
        return KtaCardForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KtaCardsTable::configure($table);
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery()
            ->with(['user', 'workData', 'ktaCard']); // Eager load relasi untuk hindari N+1

        $user = Filament::auth()->user();

        // Super admin sees all
        if ($user->hasRole('super_admin')) {
            return $query;
        }

        // Get admin's management/wilayah with cache to avoid duplicate queries
        $management = cache()->remember(
            "user.{$user->id}.management",
            now()->addMinutes(5),
            fn () => $user->managements()->first()
        );

        if (! $management) {
            return $query->whereRaw('1 = 0'); // Return empty if no management
        }

        // Filter based on wilayah_type - using HasWilayahScope trait method
        return $query->where(function ($q) use ($management) {
            match ($management->wilayah_type) {
                'provinsi' => $q->whereHas('workData', fn ($query) => $query->where('work_province_id', $management->wilayah_id)),
                'kabupaten' => $q->whereHas('workData', fn ($query) => $query->where('work_regency_id', $management->wilayah_id)),
                'kecamatan' => $q->whereHas('workData', fn ($query) => $query->where('work_district_id', $management->wilayah_id)),
                'desa' => $q->whereHas('workData', fn ($query) => $query->where('work_village_id', $management->wilayah_id)),
                default => null,
            };
        });
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListKtaCards::route('/'),
            // Create & Edit disabled - KTA generated through action, status changed via table action
        ];
    }
}
