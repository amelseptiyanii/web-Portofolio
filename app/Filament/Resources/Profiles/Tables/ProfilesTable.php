<?php

namespace App\Filament\Resources\Profiles\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;

class ProfilesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                
                TextColumn::make('user.name')
                    ->label('User')
                    ->searchable()
                    ->sortable(),

            
                TextColumn::make('username')
                    ->searchable(),

            
                ImageColumn::make('foto_profil')
                    ->label('Foto')
                    ->circular() 
                    ->size(60),

            
                TextColumn::make('ringkasan_bio')
                    ->limit(30)
                    ->searchable(),

            
                TextColumn::make('visi_profesional')
                    ->limit(30)
                    ->searchable(),

            
                TextColumn::make('misi_profesional')
                    ->limit(30)
                    ->searchable(),

            
                TextColumn::make('location')
                    ->searchable(),

                
                TextColumn::make('date_of_birth')
                    ->date()
                    ->sortable(),

                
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
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}