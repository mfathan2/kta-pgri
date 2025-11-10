<?php

namespace App\Filament\Resources\ProfileCompletes;

use App\Filament\Resources\ProfileCompletes\Pages\EditProfileComplete;
use App\Filament\Resources\ProfileCompletes\Pages\ListProfileCompletes;
use App\Filament\Resources\ProfileCompletes\Pages\ViewProfileComplete;
use App\Filament\Resources\ProfileCompletes\Schemas\ProfileCompleteForm;
use App\Filament\Resources\ProfileCompletes\Tables\ProfileCompleteTable;
use App\Models\ProfileSubmission;
use BackedEnum;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ProfileCompleteResource extends Resource
{
    protected static ?string $model = ProfileSubmission::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserPlus;

    protected static ?string $navigationLabel = 'Approve Agggota';

    protected static ?string $modelLabel = 'Profil Lengkap';

    protected static ?string $pluralModelLabel = 'Approve Agggota';

    protected static ?int $navigationSort = 5;

    public static function form(Schema $schema): Schema
    {
        return ProfileCompleteForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProfileCompleteTable::configure($table);
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery()
            ->with(['memberProfile.user']) // Eager load relasi untuk hindari N+1
            ->where('type', 'profile_complete');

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
            'index' => ListProfileCompletes::route('/'),
            'edit' => EditProfileComplete::route('/{record}/edit'),
            'view' => ViewProfileComplete::route('/{record}'),
        ];
    }

    public static function canCreate(): bool
    {
        return false; // Disable create - submissions come from frontend
    }
}
