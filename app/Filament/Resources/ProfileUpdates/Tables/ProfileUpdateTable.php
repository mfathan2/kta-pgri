<?php

namespace App\Filament\Resources\ProfileUpdates\Tables;

use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ProfileUpdateTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('submitter.name')
                    ->label('User')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('memberProfile.nama_lengkap')
                    ->label('Nama Anggota')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('type')
                    ->label('Jenis')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'profile_update' => 'Update Profil',
                        'profile_complete' => 'Profil Lengkap',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'profile_update' => 'info',
                        'profile_complete' => 'warning',
                        default => 'gray',
                    }),

                TextColumn::make('data')
                    ->label('Tipe Data')
                    ->badge()
                    ->formatStateUsing(fn ($state): string => match ($state) {
                        'work_data' => 'Data Pekerjaan',
                        'personal_data' => 'Data Pribadi',
                        'documents' => 'Dokumen',
                        default => $state ?? '-',
                    })
                    ->color(fn ($state): string => match ($state) {
                        'work_data' => 'warning',
                        'personal_data' => 'info',
                        'documents' => 'success',
                        default => 'gray',
                    }),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => 'Menunggu',
                        'approved' => 'Disetujui',
                        'rejected' => 'Ditolak',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'approved' => 'success',
                        'rejected' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),

                TextColumn::make('submitted_at')
                    ->label('Tanggal Pengajuan')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->placeholder('-'),

                TextColumn::make('processed_at')
                    ->label('Tanggal Diproses')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->placeholder('-')
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Menunggu',
                        'approved' => 'Disetujui',
                        'rejected' => 'Ditolak',
                    ]),

                SelectFilter::make('type')
                    ->label('Jenis Perubahan')
                    ->options([
                        'profile_update' => 'Data Profil',
                        'work_data_update' => 'Data Pekerjaan',
                    ]),

                Filter::make('submitted_at')
                    ->form([
                        DatePicker::make('from')
                            ->label('Dari Tanggal'),
                        DatePicker::make('until')
                            ->label('Sampai Tanggal'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('submitted_at', '>=', $date),
                            )
                            ->when(
                                $data['until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('submitted_at', '<=', $date),
                            );
                    }),
            ])
            ->actions([
                ViewAction::make()
                    ->label('Lihat')
                    ->icon(Heroicon::OutlinedEye),
            ])
            ->bulkActions([])
            ->defaultSort('submitted_at', 'desc');
    }
}
