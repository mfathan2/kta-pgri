<?php

namespace App\Filament\Resources\ProfileCompletes\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProfileCompleteForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Informasi Pengajuan')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('submitter.name')
                                    ->label('User')
                                    ->disabled(),

                                TextInput::make('memberProfile.nama_lengkap')
                                    ->label('Nama Anggota')
                                    ->disabled(),

                                Select::make('data')
                                    ->label('Jenis Data')
                                    ->options([
                                        'personal_data' => 'Data Pribadi',
                                        'work_data' => 'Data Pekerjaan',
                                    ])
                                    ->disabled(),

                                Select::make('status')
                                    ->label('Status')
                                    ->options([
                                        'pending' => 'Menunggu',
                                        'approved' => 'Disetujui',
                                        'rejected' => 'Ditolak',
                                    ])
                                    ->disabled(),

                                DateTimePicker::make('submitted_at')
                                    ->label('Tanggal Pengajuan')
                                    ->disabled(),

                                DateTimePicker::make('processed_at')
                                    ->label('Tanggal Diproses')
                                    ->disabled()
                                    ->visible(fn ($record) => $record && $record->processed_at),
                            ]),
                    ]),

                Section::make('Data Lengkap')
                    ->schema([
                        Textarea::make('payload')
                            ->label('Detail Data')
                            ->disabled()
                            ->rows(15)
                            ->formatStateUsing(function ($state) {
                                if (is_string($state)) {
                                    $state = json_decode($state, true);
                                }

                                return json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
                            }),
                    ]),
            ]);
    }
}
