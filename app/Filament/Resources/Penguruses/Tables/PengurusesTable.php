<?php

namespace App\Filament\Resources\Penguruses\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;

class PengurusesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

\Filament\Tables\Columns\ImageColumn::make('foto')
    ->circular(),

\Filament\Tables\Columns\TextColumn::make('nama')
    ->searchable()
    ->sortable(),

\Filament\Tables\Columns\TextColumn::make('jabatan')
    ->searchable(),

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
