<?php

namespace App\Filament\Resources\Skills\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SkillForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('user_id')
                    ->required()
                    ->numeric(),
                TextInput::make('nama_skill')
                    ->required(),
                Select::make('tingkat_kemampuan')
                    ->options([
            'BEGINNER' => 'B e g i n n e r',
            'INTERMEDIATE' => 'I n t e r m e d i a t e',
            'ADVANCED' => 'A d v a n c e d',
            'EXPERT' => 'E x p e r t',
        ])
                    ->required(),
                TextInput::make('kategori')
                    ->required(),
            ]);
    }
}
