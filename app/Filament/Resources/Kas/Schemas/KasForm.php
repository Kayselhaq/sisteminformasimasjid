<?php

namespace App\Filament\Resources\Kas\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class KasForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                DatePicker::make('tanggal')
                    ->required(),

                TextInput::make('keterangan')
                    ->required()
                    ->maxLength(255),

                Select::make('jenis')
                    ->options([
                        'masuk' => 'Kas Masuk',
                        'keluar' => 'Kas Keluar',
                    ])
                    ->required(),

                TextInput::make('nominal')
                    ->numeric()
                    ->prefix('Rp')
                    ->required(),

                Select::make('kategori')
    ->options([
        'saldo_awal' => 'Saldo Awal',
        'infak_warga' => 'Infak Warga',
        'kotak_masjid' => 'Kotak Masjid',
        'kafalah' => 'Kafalah',
        'konsumsi' => 'Konsumsi',
        'operasional' => 'Operasional',
        'sarana_prasarana' => 'Sarana Prasarana',
        'gaji_petugas' => 'Gaji Petugas Masjid',
        'acara_hari_besar' => 'Acara Hari Besar',
        'pajak_bagi_hasil' => 'Pajak Bagi Hasil',
        'lain_lain' => 'Lain-lain',
    ])
    ->searchable()
    ->required()
            ]);
    }
}