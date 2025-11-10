<?php

namespace App\Filament\Resources\Users\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('roles.name')
                    ->label('Role')
                    ->badge()
                    ->colors([
                        'danger' => 'super_admin',
                        'warning' => 'admin_provinsi',
                        'success' => 'admin_kabupaten',
                        'info' => 'admin_kecamatan',
                        'gray' => 'anggota',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'super_admin' => 'Super Admin',
                        'admin_provinsi' => 'Admin Provinsi',
                        'admin_kabupaten' => 'Admin Kabupaten',
                        'admin_kecamatan' => 'Admin Kecamatan',
                        'anggota' => 'Anggota',
                        default => $state,
                    })
                    ->searchable(),
                TextColumn::make('memberProfile.workData.workProvince.name')
                    ->label('Provinsi Tugas')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('memberProfile.workData.workRegency.name')
                    ->label('Kabupaten Tugas')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('memberProfile.workData.workDistrict.name')
                    ->label('Kecamatan Tugas')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('email_verified_at')
                    ->label('Email Verified')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('Diupdate')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('roles')
                    ->label('Role')
                    ->relationship('roles', 'name')
                    ->preload()
                    ->multiple(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
