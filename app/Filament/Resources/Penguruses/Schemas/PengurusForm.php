<?php

namespace App\Filament\Resources\Penguruses\Schemas;

use Filament\Schemas\Schema;

class PengurusForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
    ->components([

    \Filament\Forms\Components\FileUpload::make('foto')
        ->image()
        ->directory('pengurus')
        ->disk('public')
        ->label('Foto Pengurus'),

    \Filament\Forms\Components\TextInput::make('nama')
        ->required()
        ->maxLength(255),
    
    \Filament\Forms\Components\TextInput::make('jabatan')
    ->label('Jabatan / Bidang')
    ->required()
    ->maxLength(255)
    ->placeholder('Contoh: Ketua, Humas, Bendahara, Bidang Kajian'),
    ]);
    } 
}
