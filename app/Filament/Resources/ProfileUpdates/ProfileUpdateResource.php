<?php

namespace App\Filament\Resources\ProfileUpdates;

use App\Filament\Resources\ProfileUpdates\Pages\EditProfileUpdate;
use App\Filament\Resources\ProfileUpdates\Pages\ListProfileUpdates;
use App\Filament\Resources\ProfileUpdates\Pages\ViewProfileUpdate;
use App\Filament\Resources\ProfileUpdates\Schemas\ProfileUpdateForm;
use App\Filament\Resources\ProfileUpdates\Tables\ProfileUpdateTable;
use App\Models\ProfileSubmission;
use BackedEnum;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ProfileUpdateResource extends Resource
{
    protected static ?string $model = ProfileSubmission::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPencilSquare;

    protected static ?string $navigationLabel = 'Perubahan Data';

    protected static ?string $modelLabel = 'Perubahan Data';

    protected static ?string $pluralModelLabel = 'Perubahan Data';

    protected static ?int $navigationSort = 6;

    public static function form(Schema $schema): Schema
    {
        return ProfileUpdateForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProfileUpdateTable::configure($table);
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery()
            ->with(['memberProfile.user']) // Eager load relasi untuk hindari N+1
            ->where('type', 'profile_update');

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

        // Filter based on wilayah_type
        return $query->whereHas('memberProfile.workData', function ($q) use ($management) {
            match ($management->wilayah_type) {
                'provinsi' => $q->where('work_province_id', $management->wilayah_id),
                'kabupaten' => $q->where('work_regency_id', $management->wilayah_id),
                'kecamatan' => $q->where('work_district_id', $management->wilayah_id),
                'desa' => $q->where('work_village_id', $management->wilayah_id),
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
            'index' => ListProfileUpdates::route('/'),
            'edit' => EditProfileUpdate::route('/{record}/edit'),
            'view' => ViewProfileUpdate::route('/{record}'),
        ];
    }

    public static function canCreate(): bool
    {
        return false; // Disable create - submissions come from frontend
    }
}
