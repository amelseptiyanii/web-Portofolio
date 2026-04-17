<?php

namespace App\Filament\Resources\Experiences\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ExperienceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('user_id')
                    ->required()
                    ->numeric(),
                TextInput::make('posisi')
                    ->required(),
                TextInput::make('nama_organisasi')
                    ->required(),
                DatePicker::make('tanggal_mulai')
                    ->required(),
                DatePicker::make('tanggal_akhir')
                    ->required(),
                TextInput::make('status')
                    ->required(),
                TextInput::make('deskripsi')
                    ->required(),
            ]);
    }
}
