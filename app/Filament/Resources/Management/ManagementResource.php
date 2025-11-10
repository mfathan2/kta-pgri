<?php

namespace App\Filament\Resources\Management;

use App\Filament\Resources\Management\Pages\CreateManagement;
use App\Filament\Resources\Management\Pages\EditManagement;
use App\Filament\Resources\Management\Pages\ListManagement;
use App\Filament\Resources\Management\Schemas\ManagementForm;
use App\Filament\Resources\Management\Tables\ManagementTable;
use App\Models\Management;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ManagementResource extends Resource
{
    protected static ?string $model = Management::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserCircle;

    public static function getNavigationLabel(): string
    {
        return 'Daftar Admin';
    }

    protected static ?string $recordTitleAttribute = 'periode';

    protected static ?int $navigationSort = 7;

    public static function form(Schema $schema): Schema
    {
        return ManagementForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ManagementTable::configure($table);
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
            'index' => ListManagement::route('/'),
            'create' => CreateManagement::route('/create'),
            'edit' => EditManagement::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        $query = parent::getEloquentQuery();
        $user = \Illuminate\Support\Facades\Auth::user();

        // Super admin bisa lihat semua
        if ($user->hasRole('super_admin')) {
            return $query;
        }

        // Get user's management data
        $authManagement = Management::where('user_id', $user->id)->first();

        if (! $authManagement) {
            return $query->whereRaw('1 = 0');
        }

        // Filter management records berdasarkan wilayah
        return match ($authManagement->wilayah_type) {
            'provinsi' => $query->where(function ($q) use ($authManagement) {
                // Admin provinsi bisa lihat managements di provinsinya
                $q->where('wilayah_type', 'provinsi')
                    ->where('wilayah_id', $authManagement->wilayah_id)
                    ->orWhere(function ($subQ) use ($authManagement) {
                        // Atau managements kabupaten di provinsinya
                        $subQ->where('wilayah_type', 'kabupaten')
                            ->whereIn('wilayah_id', function ($query) use ($authManagement) {
                                $query->select('id')
                                    ->from('ref_wilayah_regencies')
                                    ->where('province_id', $authManagement->wilayah_id);
                            });
                    })
                    ->orWhere(function ($subQ) use ($authManagement) {
                        // Atau managements kecamatan di provinsinya
                        $subQ->where('wilayah_type', 'kecamatan')
                            ->whereIn('wilayah_id', function ($query) use ($authManagement) {
                                $query->select('id')
                                    ->from('ref_wilayah_districts')
                                    ->whereIn('regency_id', function ($regQuery) use ($authManagement) {
                                        $regQuery->select('id')
                                            ->from('ref_wilayah_regencies')
                                            ->where('province_id', $authManagement->wilayah_id);
                                    });
                            });
                    });
            }),
            'kabupaten' => $query->where(function ($q) use ($authManagement) {
                // Admin kabupaten bisa lihat managements di kabupatennya
                $q->where('wilayah_type', 'kabupaten')
                    ->where('wilayah_id', $authManagement->wilayah_id)
                    ->orWhere(function ($subQ) use ($authManagement) {
                        // Atau managements kecamatan di kabupatennya
                        $subQ->where('wilayah_type', 'kecamatan')
                            ->whereIn('wilayah_id', function ($query) use ($authManagement) {
                                $query->select('id')
                                    ->from('ref_wilayah_districts')
                                    ->where('regency_id', $authManagement->wilayah_id);
                            });
                    });
            }),
            'kecamatan' => $query->where('wilayah_type', 'kecamatan')
                ->where('wilayah_id', $authManagement->wilayah_id),
            default => $query->whereRaw('1 = 0'),
        };
    }
}
