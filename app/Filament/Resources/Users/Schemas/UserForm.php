<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                TextInput::make('password')
                    ->password()
                    ->required(fn ($operation) => $operation === 'create')
                    ->dehydrated(fn ($state) => filled($state)),
                TextInput::make('npa'),
                \Filament\Forms\Components\Select::make('roles')
                    ->label('Roles')
                    ->multiple()
                    ->relationship(
                        'roles',
                        'name',
                        fn ($query) => $query->where(function ($q) {
                            $authUser = \Illuminate\Support\Facades\Auth::user();

                            if ($authUser->hasRole('super_admin')) {
                                // Super admin bisa assign semua role
                                return $q;
                            }

                            if ($authUser->hasRole('admin_provinsi')) {
                                // Admin provinsi bisa assign admin_provinsi, admin_kabupaten, dan anggota
                                return $q->whereIn('name', ['admin_provinsi', 'admin_kabupaten', 'anggota']);
                            }

                            if ($authUser->hasRole('admin_kabupaten')) {
                                // Admin kabupaten bisa assign admin_kecamatan dan anggota
                                return $q->whereIn('name', ['admin_kecamatan', 'anggota']);
                            }

                            if ($authUser->hasRole('admin_kecamatan')) {
                                // Admin kecamatan hanya bisa assign anggota
                                return $q->where('name', 'anggota');
                            }

                            // Default: no roles available
                            return $q->whereRaw('1 = 0');
                        })
                    )
                    ->preload()
                    ->searchable(),
            ]);
    }
}
