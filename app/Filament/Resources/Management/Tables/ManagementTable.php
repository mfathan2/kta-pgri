<?php

namespace App\Filament\Resources\Management\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ManagementTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('User')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('user.email')
                    ->label('Email')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('role.name')
                    ->label('Role')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'super_admin' => 'danger',
                        'admin_provinsi' => 'success',
                        'admin_kabupaten' => 'warning',
                        'admin_kecamatan' => 'info',
                        default => 'gray',
                    })
                    ->sortable(),
                TextColumn::make('wilayah_type')
                    ->label('Tipe Wilayah')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'provinsi' => 'Provinsi',
                        'kabupaten' => 'Kabupaten/Kota',
                        'kecamatan' => 'Kecamatan',
                        'desa' => 'Desa/Kelurahan',
                        default => $state,
                    }),
                TextColumn::make('wilayah_name')
                    ->label('Nama Wilayah')
                    ->getStateUsing(function ($record) {
                        return match ($record->wilayah_type) {
                            'provinsi' => $record->province?->name ?? '-',
                            'kabupaten' => $record->regency?->name ?? '-',
                            'kecamatan' => $record->district?->name ?? '-',
                            'desa' => $record->village?->name ?? '-',
                            default => '-',
                        };
                    })
                    ->searchable(),
                TextColumn::make('periode')
                    ->label('Periode')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
