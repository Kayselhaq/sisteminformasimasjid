<?php

namespace App\Imports;

use App\Models\Kas;
use Carbon\Carbon;
use DateTimeInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use RuntimeException;
use Throwable;

class KasImport implements ToCollection, WithCalculatedFormulas
{
    public function collection(Collection $rows): void
    {
        if ($rows->isEmpty()) {
            return;
        }

        DB::transaction(function () use ($rows) {
            if ($this->isFormatTransaksiDetail($rows)) {
                $this->importTransaksiDetail($rows);

                return;
            }

            if ($this->isFormatRekapBulanan($rows)) {
                $this->importRekapBulanan($rows);

                return;
            }

            throw new RuntimeException(
                'Format Excel tidak dikenali. Gunakan format transaksi detail atau rekap bulanan.'
            );
        });
    }

    /*
    |--------------------------------------------------------------------------
    | DETEKSI FORMAT EXCEL
    |--------------------------------------------------------------------------
    */

    private function isFormatTransaksiDetail(Collection $rows): bool
    {
        return $this->normalizedCell($rows, 0, 0) === 'no'
            && $this->normalizedCell($rows, 0, 1) === 'tanggal'
            && $this->normalizedCell($rows, 0, 2) === 'keterangan'
            && $this->normalizedCell($rows, 0, 3) === 'debet'
            && $this->normalizedCell($rows, 0, 4) === 'kredit';
    }

    private function isFormatRekapBulanan(Collection $rows): bool
    {
        return $this->normalizedCell($rows, 1, 1) === 'saldo akhir'
            && $this->normalizedCell($rows, 2, 1) === 'pemasukan'
            && $this->parseTanggal(
                $this->cell($rows, 0, 2)
            ) !== null;
    }

    /*
    |--------------------------------------------------------------------------
    | IMPORT FORMAT TRANSAKSI DETAIL
    |--------------------------------------------------------------------------
    */

    private function importTransaksiDetail(Collection $rows): void
    {
        foreach ($rows as $index => $row) {
            // Lewati header.
            if ($index === 0) {
                continue;
            }

            $tanggal = $this->parseTanggal(
                $this->rowValue($row, 1)
            );

            $keterangan = trim(
                (string) $this->rowValue($row, 2)
            );

            $debet = $this->parseNominal(
                $this->rowValue($row, 3)
            );

            $kredit = $this->parseNominal(
                $this->rowValue($row, 4)
            );

            if (!$tanggal || $keterangan === '') {
                continue;
            }

            /*
             * Format Excel:
             * DEBET  = pengeluaran
             * KREDIT = pemasukan
             */
            if ($debet > 0 && $kredit <= 0) {
                $jenis = 'keluar';
                $nominal = $debet;
            } elseif ($kredit > 0 && $debet <= 0) {
                $jenis = 'masuk';
                $nominal = $kredit;
            } else {
                // Kosong, nol, atau kedua kolom terisi.
                continue;
            }

            $kategori = $this->mapKategoriDetail(
                $keterangan,
                $jenis
            );

            /*
             * Saldo awal periode berikutnya tidak dimasukkan
             * apabila transaksi periode sebelumnya sudah ada.
             *
             * Ini mencegah saldo dihitung dua kali.
             */
            if (
                $kategori === 'saldo_awal'
                && Kas::whereDate(
                    'tanggal',
                    '<',
                    $tanggal->toDateString()
                )->exists()
            ) {
                continue;
            }

            /*
             * Mencegah file yang sama terimpor dua kali.
             */
            Kas::firstOrCreate([
                'tanggal' => $tanggal->toDateString(),
                'keterangan' => $keterangan,
                'jenis' => $jenis,
                'kategori' => $kategori,
                'nominal' => $nominal,
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | IMPORT FORMAT REKAP BULANAN
    |--------------------------------------------------------------------------
    */

    private function importRekapBulanan(Collection $rows): void
    {
        /*
         * Mapping sesuai kategori final website.
         */
        $mapping = [
            // PEMASUKAN
            'infak warga' => [
                'jenis' => 'masuk',
                'kategori' => 'infak_warga',
                'label' => 'Infak Warga',
            ],

            'kotak masjid' => [
                'jenis' => 'masuk',
                'kategori' => 'kotak_masjid',
                'label' => 'Kotak Masjid',
            ],

            'bagi hasil' => [
                'jenis' => 'masuk',
                'kategori' => 'lain_lain',
                'label' => 'Bagi Hasil',
            ],

            'infak warga via rt' => [
                'jenis' => 'masuk',
                'kategori' => 'infak_warga',
                'label' => 'Infak Warga via RT',
            ],

            'pemasukan lain' => [
                'jenis' => 'masuk',
                'kategori' => 'lain_lain',
                'label' => 'Pemasukan Lain',
            ],

            // PENGELUARAN
            'kafalah rutin' => [
                'jenis' => 'keluar',
                'kategori' => 'kegiatan',
                'label' => 'Kafalah Rutin',
            ],

            'konsumsi' => [
                'jenis' => 'keluar',
                'kategori' => 'kegiatan',
                'label' => 'Konsumsi',
            ],

            'operasional' => [
                'jenis' => 'keluar',
                'kategori' => 'operasional',
                'label' => 'Operasional',
            ],

            'sarana prasarana' => [
                'jenis' => 'keluar',
                'kategori' => 'pemeliharaan',
                'label' => 'Sarana Prasarana',
            ],

            'gajian petugas masjid' => [
                'jenis' => 'keluar',
                'kategori' => 'operasional',
                'label' => 'Gajian Petugas Masjid',
            ],

            'yasinan' => [
                'jenis' => 'keluar',
                'kategori' => 'kegiatan',
                'label' => 'Yasinan',
            ],

            'acara hari besar' => [
                'jenis' => 'keluar',
                'kategori' => 'kegiatan',
                'label' => 'Acara Hari Besar',
            ],

            'biaya-biaya' => [
                'jenis' => 'keluar',
                'kategori' => 'operasional',
                'label' => 'Biaya-biaya',
            ],

            'lain-lain' => [
                'jenis' => 'keluar',
                'kategori' => 'lain_lain',
                'label' => 'Lain-lain',
            ],
        ];

        /*
         * Cari semua kolom bulan dari baris pertama.
         *
         * Pada file:
         * C = Oktober 2023
         * D = November 2023
         * ...
         * N = September 2024
         *
         * Kolom Total dan Rata-rata otomatis dilewati.
         */
        $kolomBulan = [];

        $headerRow = $rows->get(0);

        if ($headerRow instanceof Collection) {
            foreach ($headerRow as $columnIndex => $value) {
                $tanggal = $this->parseTanggal($value);

                if ($tanggal) {
                    $kolomBulan[$columnIndex] = $tanggal
                        ->copy()
                        ->startOfMonth();
                }
            }
        } elseif (is_array($headerRow)) {
            foreach ($headerRow as $columnIndex => $value) {
                $tanggal = $this->parseTanggal($value);

                if ($tanggal) {
                    $kolomBulan[$columnIndex] = $tanggal
                        ->copy()
                        ->startOfMonth();
                }
            }
        }

        foreach ($rows as $rowIndex => $row) {
            if ($rowIndex === 0) {
                continue;
            }

            $namaBaris = trim(
                (string) $this->rowValue($row, 1)
            );

            $key = $this->normalizeText($namaBaris);

            /*
             * Baris Saldo Akhir, Pemasukan, Pengeluaran,
             * Pemasukan-Pengeluaran, Grand Total, dan lainnya
             * otomatis dilewati karena tidak ada di mapping.
             */
            if (!isset($mapping[$key])) {
                continue;
            }

            $meta = $mapping[$key];

            foreach ($kolomBulan as $columnIndex => $tanggal) {
                $nominal = $this->parseNominal(
                    $this->rowValue($row, $columnIndex)
                );

                if ($nominal <= 0) {
                    continue;
                }

                $keterangan = $meta['label']
                    . ' - '
                    . $this->formatBulanIndonesia($tanggal);

                Kas::firstOrCreate([
                    'tanggal' => $tanggal->toDateString(),
                    'keterangan' => $keterangan,
                    'jenis' => $meta['jenis'],
                    'kategori' => $meta['kategori'],
                    'nominal' => $nominal,
                ]);
            }
        }
    }

    /*
    |--------------------------------------------------------------------------
    | MAPPING KATEGORI TRANSAKSI DETAIL
    |--------------------------------------------------------------------------
    */

    private function mapKategoriDetail(
        string $keterangan,
        string $jenis
    ): string {
        $ket = $this->normalizeText($keterangan);

        /*
         * PEMASUKAN
         */
        if ($jenis === 'masuk') {
            if ($this->containsAny($ket, [
                'saldo awal',
            ])) {
                return 'saldo_awal';
            }

            if ($this->containsAny($ket, [
                'infak',
                'infaq',
                'qris',
                'qr',
            ])) {
                return 'infak_warga';
            }

            if ($this->containsAny($ket, [
                'kotak',
                'kotak masjid',
                'kotak jumat',
                'kotak amal',
            ])) {
                return 'kotak_masjid';
            }

            if ($this->containsAny($ket, [
                'kafalah',
            ])) {
                return 'kafalah';
            }

            return 'lain_lain';
        }

        /*
         * PENGELUARAN: PEMELIHARAAN
         */
        if ($this->containsAny($ket, [
            'cat',
            'renovasi',
            'bangunan',
            'lampu',
            'bohlam',
            'karpet',
            'sound',
            'speaker',
            'ac',
            'kipas',
            'proyektor',
            'toilet',
            'pintu',
            'perbaikan',
            'service',
            'servis',
            'maintenance',
            'pemeliharaan',
            'cuci',
            'laundry',
            'gorden',
            'hordeng',
            'parfum karpet',
            'mic imam',
            'kawat nyamuk',
            'steker',
            'sarana masjid',
        ])) {
            return 'pemeliharaan';
        }

        /*
         * PENGELUARAN: OPERASIONAL
         */
        if ($this->containsAny($ket, [
            'listrik',
            'air',
            'internet',
            'wifi',
            'wi-fi',
            'pln',
            'atk',
            'kebersihan',
            'operasional',
            'admin',
            'administrasi',
            'adm',
            'bsmnet',
            'bsi net',
            'bsinet',
            'rekening',
            'rafala',
            'transport',
            'transportasi',
            'gaji',
            'marbot',
            'asisten marbot',
            'thr',
            'pajak',
            'bagi hasil',
            'biaya transfer',
        ])) {
            return 'operasional';
        }

        /*
         * PENGELUARAN: KEGIATAN
         */
        if ($this->containsAny($ket, [
            'kafalah',
            'konsumsi',
            'kajian',
            'taklim',
            'majlis taklim',
            'majelis taklim',
            'divisi pendidikan',
            'ramadhan',
            'ramadan',
            'iftar',
            'buka puasa',
            'sahur',
            'qurban',
            'kurban',
            'idul fitri',
            'idul adha',
            'shalat id',
            'maulid',
            'pengajian',
            'yasinan',
            'dzikir',
            'doa malam',
            'panitia',
            'santunan',
            'bingkisan',
            'hadiah',
            'quiz',
            'qiyamullail',
            'tahsin',
            'halal bihalal',
            'wisata rohani',
            'kegiatan',
        ])) {
            return 'kegiatan';
        }

        return 'lain_lain';
    }

    /*
    |--------------------------------------------------------------------------
    | PARSER NOMINAL
    |--------------------------------------------------------------------------
    */

    private function parseNominal(mixed $value): int
    {
        if ($value === null || $value === '') {
            return 0;
        }

        if (is_int($value) || is_float($value)) {
            return max(0, (int) round($value));
        }

        $value = trim((string) $value);

        if (
            $value === ''
            || $value === '-'
            || $value === '0'
        ) {
            return 0;
        }

        /*
         * Cadangan untuk formula sederhana:
         * =35000+88000
         */
        if (str_starts_with($value, '=')) {
            $formula = str_replace(
                [' ', ','],
                '',
                substr($value, 1)
            );

            if (
                preg_match(
                    '/^\d+(?:\.\d+)?(?:\+\d+(?:\.\d+)?)*$/',
                    $formula
                ) === 1
            ) {
                return max(
                    0,
                    (int) round(
                        array_sum(
                            array_map(
                                'floatval',
                                explode('+', $formula)
                            )
                        )
                    )
                );
            }

            return 0;
        }

        $value = preg_replace(
            '/[^\d,.\-]/u',
            '',
            $value
        );

        if (
            $value === null
            || $value === ''
            || $value === '-'
        ) {
            return 0;
        }

        if (
            str_contains($value, ',')
            && str_contains($value, '.')
        ) {
            $lastComma = strrpos($value, ',');
            $lastDot = strrpos($value, '.');

            if ($lastComma > $lastDot) {
                // Format Indonesia: 35.000.880,00
                $value = str_replace('.', '', $value);
                $value = str_replace(',', '.', $value);
            } else {
                // Format internasional: 35,000,880.00
                $value = str_replace(',', '', $value);
            }
        } elseif (str_contains($value, ',')) {
            if (preg_match('/,\d{1,2}$/', $value) === 1) {
                $value = str_replace(',', '.', $value);
            } else {
                $value = str_replace(',', '', $value);
            }
        } elseif (str_contains($value, '.')) {
            if (preg_match('/\.\d{1,2}$/', $value) !== 1) {
                $value = str_replace('.', '', $value);
            }
        }

        if (!is_numeric($value)) {
            return 0;
        }

        return max(
            0,
            (int) round((float) $value)
        );
    }

    /*
    |--------------------------------------------------------------------------
    | PARSER TANGGAL
    |--------------------------------------------------------------------------
    */

    private function parseTanggal(mixed $value): ?Carbon
    {
        try {
            if ($value === null || $value === '') {
                return null;
            }

            if ($value instanceof DateTimeInterface) {
                return Carbon::instance($value)
                    ->startOfDay();
            }

            if (is_numeric($value)) {
                return Carbon::instance(
                    Date::excelToDateTimeObject($value)
                )->startOfDay();
            }

            $value = trim((string) $value);

            foreach ([
                'd/m/Y',
                'd-m-Y',
                'Y-m-d',
                'm/d/Y',
            ] as $format) {
                try {
                    return Carbon::createFromFormat(
                        $format,
                        $value
                    )->startOfDay();
                } catch (Throwable $e) {
                    // Coba format berikutnya.
                }
            }

            return Carbon::parse($value)
                ->startOfDay();
        } catch (Throwable $e) {
            return null;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER
    |--------------------------------------------------------------------------
    */

    private function containsAny(
        string $text,
        array $keywords
    ): bool {
        foreach ($keywords as $keyword) {
            $pattern = '/(?<![\p{L}\p{N}])'
                . preg_quote($keyword, '/')
                . '(?![\p{L}\p{N}])/u';

            if (preg_match($pattern, $text) === 1) {
                return true;
            }
        }

        return false;
    }

    private function normalizeText(string $text): string
    {
        $text = mb_strtolower(trim($text));

        return preg_replace(
            '/\s+/u',
            ' ',
            $text
        ) ?? $text;
    }

    private function formatBulanIndonesia(Carbon $tanggal): string
    {
        $bulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        return $bulan[$tanggal->month]
            . ' '
            . $tanggal->year;
    }

    private function normalizedCell(
        Collection $rows,
        int $rowIndex,
        int $columnIndex
    ): string {
        return $this->normalizeText(
            (string) $this->cell(
                $rows,
                $rowIndex,
                $columnIndex
            )
        );
    }

    private function cell(
        Collection $rows,
        int $rowIndex,
        int $columnIndex
    ): mixed {
        $row = $rows->get($rowIndex);

        return $this->rowValue(
            $row,
            $columnIndex
        );
    }

    private function rowValue(
        mixed $row,
        int $columnIndex
    ): mixed {
        if ($row instanceof Collection) {
            return $row->get($columnIndex);
        }

        if (is_array($row)) {
            return $row[$columnIndex] ?? null;
        }

        return null;
    }
}