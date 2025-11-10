<?php

namespace App\Filament\Resources\KtaCards\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class KtaCardForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->label('Member')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->disabled()
                    ->dehydrated(false)
                    ->helperText('Pilih member yang sudah disetujui untuk dibuatkan KTA'),
                TextInput::make('card_number')
                    ->label('Nomor KTA')
                    ->required()
                    ->disabled()
                    ->dehydrated(false)
                    ->placeholder('KTA12345678')
                    ->helperText('Format: KTA + 8 digit angka'),
                DatePicker::make('issue_date')
                    ->label('Tanggal Terbit')
                    ->required()
                    ->disabled()
                    ->default(now())
                    ->native(false),
                DatePicker::make('expiry_date')
                    ->label('Tanggal Kadaluarsa')
                    ->required()
                    ->disabled()
                    ->default(now()->addYears(5))
                    ->native(false)
                    ->helperText('Default: 5 tahun dari tanggal terbit'),
                Select::make('status')
                    ->label('Status')
                    ->options([
                        'active' => 'Aktif',
                        'expired' => 'Kadaluarsa',
                        'suspended' => 'Ditangguhkan',
                    ])
                    ->default('active')
                    ->required(),
            ]);
    }
}
