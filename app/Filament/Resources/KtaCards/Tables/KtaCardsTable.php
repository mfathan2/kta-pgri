<?php

namespace App\Filament\Resources\KtaCards\Tables;

use App\Services\KtaCardService;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class KtaCardsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_lengkap')
                    ->label('Nama Lengkap')
                    ->searchable()
                    ->sortable()
                    ->description(fn ($record) => $record->user->email ?? '-'),
                TextColumn::make('nik')
                    ->label('NIK')
                    ->searchable()
                    ->copyable()
                    ->toggleable(),
                TextColumn::make('ktaCard.card_number')
                    ->label('Nomor KTA')
                    ->searchable()
                    ->copyable()
                    ->copyMessage('Nomor KTA disalin!')
                    ->weight('bold')
                    ->color('primary')
                    ->placeholder('Belum Terbit'),
                TextColumn::make('kta_status')
                    ->label('Status KTA')
                    ->badge()
                    ->state(function ($record) {
                        return $record->ktaCard ? 'Sudah Terbit' : 'Belum Terbit';
                    })
                    ->color(fn ($state) => $state === 'Sudah Terbit' ? 'success' : 'warning'),
                TextColumn::make('ktaCard.issue_date')
                    ->label('Tanggal Terbit')
                    ->date('d M Y')
                    ->sortable()
                    ->placeholder('-')
                    ->toggleable(),
                TextColumn::make('ktaCard.expiry_date')
                    ->label('Tanggal Kadaluarsa')
                    ->date('d M Y')
                    ->sortable()
                    ->color(fn ($record) => $record->ktaCard && $record->ktaCard->expiry_date->isPast() ? 'danger' : 'success')
                    ->placeholder('-')
                    ->toggleable(),
                TextColumn::make('ktaCard.status')
                    ->label('Status Kartu')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'active' => 'success',
                        'expired' => 'danger',
                        'suspended' => 'warning',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'active' => 'Aktif',
                        'expired' => 'Kadaluarsa',
                        'suspended' => 'Ditangguhkan',
                        default => '-',
                    })
                    ->placeholder('-')
                    ->toggleable(),
                TextColumn::make('workData.nama_instansi')
                    ->label('Instansi')
                    ->placeholder('-')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('workData.jenjang_mengajar')
                    ->label('Jenjang')
                    ->badge()
                    ->placeholder('-')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('workData.status_kepegawaian')
                    ->label('Status Kepegawaian')
                    ->badge()
                    ->placeholder('-')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->label('Terdaftar')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('kta_status')
                    ->label('Status KTA')
                    ->options([
                        'issued' => 'Sudah Terbit',
                        'not_issued' => 'Belum Terbit',
                    ])
                    ->query(function ($query, $state) {
                        if ($state['value'] === 'issued') {
                            return $query->whereHas('ktaCard');
                        } elseif ($state['value'] === 'not_issued') {
                            return $query->whereDoesntHave('ktaCard');
                        }
                    }),
                SelectFilter::make('status')
                    ->label('Status Kartu')
                    ->options([
                        'active' => 'Aktif',
                        'expired' => 'Kadaluarsa',
                        'suspended' => 'Ditangguhkan',
                    ])
                    ->query(function ($query, $state) {
                        if ($state['value']) {
                            return $query->whereHas('ktaCard', function ($q) use ($state) {
                                $q->where('status', $state['value']);
                            });
                        }
                    }),
            ])
            ->recordActions([
                Action::make('download')
                    ->label('Download')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('info')
                    ->visible(fn ($record) => $record->ktaCard !== null)
                    ->url(fn ($record) => route('kta.download', ['ktaCard' => $record->ktaCard->id]))
                    ->openUrlInNewTab(),
                Action::make('generate')
                    ->label('Generate KTA')
                    ->icon('heroicon-o-sparkles')
                    ->color('success')
                    ->visible(fn ($record) => ! $record->ktaCard)
                    ->requiresConfirmation()
                    ->modalHeading('Generate KTA Card')
                    ->modalDescription(fn ($record) => 'Generate KTA untuk '.$record->nama_lengkap.'?')
                    ->action(function ($record) {
                        $service = new KtaCardService;
                        $ktaCard = $service->createCard($record->user);

                        Notification::make()
                            ->title('KTA Card Berhasil Dibuat')
                            ->body("Nomor KTA: {$ktaCard->card_number}")
                            ->success()
                            ->send();
                    }),
                Action::make('edit_status')
                    ->label('Ubah Status')
                    ->icon('heroicon-o-pencil-square')
                    ->color('warning')
                    ->visible(fn ($record) => $record->ktaCard !== null)
                    ->form([
                        Select::make('status')
                            ->label('Status KTA')
                            ->options([
                                'active' => 'Aktif',
                                'expired' => 'Kadaluarsa',
                                'suspended' => 'Ditangguhkan',
                            ])
                            ->required()
                            ->default(fn ($record) => $record->ktaCard->status),
                    ])
                    ->fillForm(fn ($record) => [
                        'status' => $record->ktaCard->status,
                    ])
                    ->action(function ($record, array $data) {
                        $record->ktaCard->update([
                            'status' => $data['status'],
                        ]);

                        Notification::make()
                            ->title('Status KTA Berhasil Diubah')
                            ->body('Status: '.match ($data['status']) {
                                'active' => 'Aktif',
                                'expired' => 'Kadaluarsa',
                                'suspended' => 'Ditangguhkan',
                            })
                            ->success()
                            ->send();
                    }),
            ]);
    }
}
