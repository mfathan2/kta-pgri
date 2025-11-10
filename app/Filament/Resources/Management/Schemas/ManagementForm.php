<?php

namespace App\Filament\Resources\Management\Schemas;

use App\Models\District;
use App\Models\Management;
use App\Models\Province;
use App\Models\Regency;
use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class ManagementForm
{
    public static function configure(Schema $schema): Schema
    {
        $authUser = Auth::user();
        $authManagement = Management::where('user_id', $authUser->id)->first();
        $isSuperAdmin = $authUser->hasRole('super_admin');

        return $schema
            ->components([
                Select::make('role_name')
                    ->label('Role')
                    ->options(function () use ($authUser, $isSuperAdmin) {
                        // Tentukan role yang bisa di-assign berdasarkan role user yang login
                        if ($isSuperAdmin) {
                            return [
                                'super_admin' => 'Super Admin',
                                'admin_provinsi' => 'Admin Provinsi',
                                'admin_kabupaten' => 'Admin Kabupaten/Kota',
                                'admin_kecamatan' => 'Admin Kecamatan',
                                'anggota' => 'Anggota',
                            ];
                        }

                        if ($authUser->hasRole('admin_provinsi')) {
                            return [
                                'admin_provinsi' => 'Admin Provinsi',
                                'admin_kabupaten' => 'Admin Kabupaten/Kota',
                                'anggota' => 'Anggota',
                            ];
                        }

                        if ($authUser->hasRole('admin_kabupaten')) {
                            return [
                                'admin_kecamatan' => 'Admin Kecamatan',
                                'anggota' => 'Anggota',
                            ];
                        }

                        if ($authUser->hasRole('admin_kecamatan')) {
                            return [
                                'anggota' => 'Anggota',
                            ];
                        }

                        return [];
                    })
                    ->required()
                    ->live()
                    ->afterStateUpdated(function ($state, $set) {
                        // Auto-set wilayah_type berdasarkan role
                        if ($state) {
                            $defaultType = match ($state) {
                                'admin_provinsi' => 'provinsi',
                                'admin_kabupaten' => 'kabupaten',
                                'admin_kecamatan' => 'kecamatan',
                                'anggota' => null, // Anggota tidak perlu wilayah_type khusus
                                'super_admin' => null, // Super admin bisa pilih sendiri
                                default => null,
                            };
                            if ($defaultType) {
                                $set('wilayah_type', $defaultType);
                            }
                        }
                    }),

                Select::make('user_id')
                    ->label('User')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->options(function () use ($authManagement, $isSuperAdmin) {
                        $query = User::query();

                        if ($isSuperAdmin) {
                            // Super admin bisa pilih semua user yang belum ada di managements atau yang punya work data
                            $query->where(function ($q) {
                                $q->whereDoesntHave('managements')
                                    ->orWhereHas('memberProfile.workData');
                            });
                        } else {
                            if (! $authManagement) {
                                return [];
                            }

                            // Admin wilayah: user belum di managements DAN (tidak punya work data ATAU work data sesuai wilayah)
                            $query->whereDoesntHave('managements')
                                ->where(function ($q) use ($authManagement) {
                                    $q->whereDoesntHave('memberProfile.workData')
                                        ->orWhereHas('memberProfile.workData', function ($workQuery) use ($authManagement) {
                                            match ($authManagement->wilayah_type) {
                                                'provinsi' => $workQuery->where('work_province_id', $authManagement->wilayah_id),
                                                'kabupaten' => $workQuery->where('work_regency_id', $authManagement->wilayah_id),
                                                'kecamatan' => $workQuery->where('work_district_id', $authManagement->wilayah_id),
                                                default => $workQuery->whereRaw('1 = 0'),
                                            };
                                        });
                                });
                        }

                        return $query->get()->mapWithKeys(function ($user) {
                            return [$user->id => $user->name.' - '.$user->email];
                        });
                    })
                    ->getSearchResultsUsing(function (string $search) use ($authManagement, $isSuperAdmin) {
                        $query = User::where(function ($q) use ($search) {
                            $q->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        });

                        if ($isSuperAdmin) {
                            $query->where(function ($q) {
                                $q->whereDoesntHave('managements')
                                    ->orWhereHas('memberProfile.workData');
                            });
                        } else {
                            if (! $authManagement) {
                                return [];
                            }

                            $query->whereDoesntHave('managements')
                                ->where(function ($q) use ($authManagement) {
                                    $q->whereDoesntHave('memberProfile.workData')
                                        ->orWhereHas('memberProfile.workData', function ($workQuery) use ($authManagement) {
                                            match ($authManagement->wilayah_type) {
                                                'provinsi' => $workQuery->where('work_province_id', $authManagement->wilayah_id),
                                                'kabupaten' => $workQuery->where('work_regency_id', $authManagement->wilayah_id),
                                                'kecamatan' => $workQuery->where('work_district_id', $authManagement->wilayah_id),
                                                default => $workQuery->whereRaw('1 = 0'),
                                            };
                                        });
                                });
                        }

                        return $query->limit(50)->get()->mapWithKeys(function ($user) {
                            return [$user->id => $user->name.' - '.$user->email];
                        });
                    })
                    ->getOptionLabelUsing(function ($value): ?string {
                        $user = User::find($value);

                        return $user ? $user->name.' - '.$user->email : null;
                    }),

                Select::make('wilayah_type')
                    ->label('Tipe Wilayah')
                    ->options(function ($get) {
                        $roleName = $get('role_name');

                        if (! $roleName) {
                            return [];
                        }

                        // Auto-set wilayah_type berdasarkan role
                        return match ($roleName) {
                            'super_admin' => [
                                'provinsi' => 'Provinsi',
                                'kabupaten' => 'Kabupaten/Kota',
                                'kecamatan' => 'Kecamatan',
                            ],
                            'admin_provinsi' => [
                                'provinsi' => 'Provinsi',
                            ],
                            'admin_kabupaten' => [
                                'kabupaten' => 'Kabupaten/Kota',
                            ],
                            'admin_kecamatan' => [
                                'kecamatan' => 'Kecamatan',
                            ],
                            default => [],
                        };
                    })
                    ->required()
                    ->live()
                    ->afterStateUpdated(function ($state, $set, $get) {
                        // Auto-set wilayah_type based on role if not manually changed
                        $roleName = $get('role_name');
                        if (! $state && $roleName) {
                            $defaultType = match ($roleName) {
                                'admin_provinsi' => 'provinsi',
                                'admin_kabupaten' => 'kabupaten',
                                'admin_kecamatan' => 'kecamatan',
                                default => null,
                            };
                            if ($defaultType) {
                                $set('wilayah_type', $defaultType);
                            }
                        }
                    }),

                Select::make('wilayah_id')
                    ->label('Wilayah')
                    ->required()
                    ->options(function ($get) use ($authManagement, $isSuperAdmin) {
                        $wilayahType = $get('wilayah_type');

                        if (! $wilayahType) {
                            return [];
                        }

                        return match ($wilayahType) {
                            'provinsi' => Province::query()
                                ->when(! $isSuperAdmin && $authManagement && $authManagement->wilayah_type === 'provinsi', function ($q) use ($authManagement) {
                                    $q->where('id', $authManagement->wilayah_id);
                                })
                                ->pluck('name', 'id'),

                            'kabupaten' => Regency::query()
                                ->when(! $isSuperAdmin && $authManagement, function ($q) use ($authManagement) {
                                    if ($authManagement->wilayah_type === 'provinsi') {
                                        // Admin provinsi bisa pilih kabupaten di provinsinya
                                        $q->where('province_id', $authManagement->wilayah_id);
                                    } elseif ($authManagement->wilayah_type === 'kabupaten') {
                                        // Admin kabupaten hanya bisa pilih kabupatennya sendiri
                                        $q->where('id', $authManagement->wilayah_id);
                                    }
                                })
                                ->pluck('name', 'id'),

                            'kecamatan' => District::query()
                                ->when(! $isSuperAdmin && $authManagement, function ($q) use ($authManagement) {
                                    if ($authManagement->wilayah_type === 'provinsi') {
                                        // Admin provinsi bisa pilih kecamatan di provinsinya
                                        $q->whereHas('regency', function ($regQ) use ($authManagement) {
                                            $regQ->where('province_id', $authManagement->wilayah_id);
                                        });
                                    } elseif ($authManagement->wilayah_type === 'kabupaten') {
                                        // Admin kabupaten bisa pilih kecamatan di kabupatennya
                                        $q->where('regency_id', $authManagement->wilayah_id);
                                    } elseif ($authManagement->wilayah_type === 'kecamatan') {
                                        // Admin kecamatan hanya bisa pilih kecamatannya sendiri
                                        $q->where('id', $authManagement->wilayah_id);
                                    }
                                })
                                ->pluck('name', 'id'),

                            default => [],
                        };
                    })
                    ->searchable()
                    ->preload(),

                TextInput::make('periode')
                    ->label('Periode')
                    ->placeholder('contoh: 2025-2030')
                    ->maxLength(255),
            ]);
    }
}
