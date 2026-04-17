<?php

namespace App\Filament\Resources\Profiles\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\DatePicker;

class ProfileForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required(),

                
                TextInput::make('username')
                    ->required(),

        
                FileUpload::make('foto_profil')
                    ->label('Foto Profil')
                    ->image() 
                    ->directory('profiles')
                    ->imagePreviewHeight('150')
                    ->required(),

                Textarea::make('ringkasan_bio')
                    ->rows(3)
                    ->required(),

                
                Textarea::make('visi_profesional')
                    ->rows(3)
                    ->required(),

        
                Textarea::make('misi_profesional')
                    ->rows(3)
                    ->required(),

                TextInput::make('location')
                    ->required(),

                
                DatePicker::make('date_of_birth')
                    ->required(),
            ]);
    }
}