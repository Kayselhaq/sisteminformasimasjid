<?php

namespace App\Filament\Resources\Kas\Pages;

use App\Filament\Resources\Kas\KasResource;
use App\Imports\KasImport;
use Filament\Actions;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Maatwebsite\Excel\Facades\Excel;

class ListKas extends ListRecords
{
    protected static string $resource = KasResource::class;

    protected function getHeaderActions(): array
    {
        return [

            Actions\Action::make('import')
    ->label('Import Excel')
    ->icon('heroicon-o-arrow-up-tray')
    ->form([
        FileUpload::make('file')
            ->disk('public')
            ->directory('imports')
            ->required()
            ->acceptedFileTypes([
                'application/vnd.ms-excel',
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ]),
    ])
    ->action(function (array $data) {

    Excel::import(
        new KasImport,
        storage_path('app/public/' . $data['file'])
    );

    Notification::make()
        ->title('Import berhasil')
        ->success()
        ->send();
}),
                

            Actions\Action::make('export')
                ->label('Export CSV')
                ->icon('heroicon-o-arrow-down-tray')
                ->url(url('/export-keuangan'))
                ->openUrlInNewTab(),

            Actions\CreateAction::make(),
        ];
    }
}