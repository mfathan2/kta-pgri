<?php

namespace App\Filament\Resources\MemberProfiles\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class MemberProfilesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nik')
                    ->label('NIK')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('nama_lengkap')
                    ->label('Nama Lengkap')
                    ->searchable()
                    ->sortable(),
                ToggleColumn::make('status')
                    ->label('Status Aktif')
                    ->onColor('success')
                    ->offColor('danger')
                    ->onIcon('heroicon-o-check-circle')
                    ->offIcon('heroicon-o-x-circle')
                    ->sortable()
                    ->beforeStateUpdated(function ($record, $state) {
                        // Toggle between active and inactive
                        return $state ? 'active' : 'inactive';
                    })
                    ->afterStateUpdated(function ($record, $state) {
                        $record->update(['status' => $state ? 'active' : 'inactive']);
                    })
                    ->getStateUsing(fn ($record) => $record->status === 'active'),
                TextColumn::make('tmp_lhr')
                    ->label('Tempat Lahir')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('tgl_lhr')
                    ->label('Tanggal Lahir')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('jenis_kelamin')
                    ->label('Jenis Kelamin')
                    ->sortable(),
                TextColumn::make('agama')
                    ->label('Agama')
                    ->sortable(),
                TextColumn::make('gol_darah')
                    ->label('Golongan Darah')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('no_hp')
                    ->label('No. HP')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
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
                // Bulk delete removed for data protection
            ])
            ->defaultSort('created_at', 'desc');
    }
}
