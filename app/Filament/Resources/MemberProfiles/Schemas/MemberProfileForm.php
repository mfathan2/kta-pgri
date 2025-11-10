<?php

namespace App\Filament\Resources\MemberProfiles\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MemberProfileForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('user_id')
                    ->label('User ID')
                    ->required()
                    ->numeric()
                    ->disabled(fn ($context) => $context === 'edit')
                    ->dehydrated(fn ($context) => $context === 'edit'),
                TextInput::make('nik')
                    ->label('NIK')
                    ->maxLength(16),
                TextInput::make('nama_lengkap')
                    ->label('Nama Lengkap')
                    ->required()
                    ->maxLength(255),
                TextInput::make('tmp_lhr')
                    ->label('Tempat Lahir')
                    ->maxLength(100),
                DatePicker::make('tgl_lhr')
                    ->label('Tanggal Lahir'),
                TextInput::make('jenis_kelamin')
                    ->label('Jenis Kelamin')
                    ->maxLength(50),
                TextInput::make('agama')
                    ->label('Agama')
                    ->maxLength(50),
                TextInput::make('gol_darah')
                    ->label('Golongan Darah')
                    ->maxLength(5),
                TextInput::make('alamat')
                    ->label('Alamat')
                    ->maxLength(255),
                TextInput::make('kode_pos')
                    ->label('Kode Pos')
                    ->maxLength(10),
                TextInput::make('no_hp')
                    ->label('No. HP')
                    ->maxLength(15),
            ]);
    }
}
