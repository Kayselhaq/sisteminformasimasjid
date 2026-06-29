<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use App\Models\Kegiatan;
use App\Models\Pengumuman;
use App\Models\JadwalSholat;
use App\Models\Kas;
use App\Models\Galeri;
use Illuminate\Http\Request;
use App\Models\Pengurus; 
use Carbon\Carbon;


class PageController extends Controller
{
   public function home()
{
    $kegiatan = Kegiatan::latest()->take(3)->get();
$pengumuman = Pengumuman::latest()->take(3)->get();

    $jadwal = [
        'Fajr' => '-',
        'Dhuhr' => '-',
        'Asr' => '-',
        'Maghrib' => '-',
        'Isha' => '-',
    ];

    try {
        $response = Http::get('https://api.aladhan.com/v1/timingsByCity', [
            'city' => 'Jakarta',
            'country' => 'Indonesia',
            'method' => 2
        ]);

        if ($response->successful()) {
            $data = $response->json();

            if (isset($data['data']['timings'])) {
                $jadwal = $data['data']['timings'];
            }
        }
    } catch (\Exception $e) {
        // biarin fallback
    }

    return view('pages.home', compact('kegiatan','pengumuman','jadwal'));
}

       public function profil()
{
    $ketua = Pengurus::where('jabatan', 'Ketua')->first();

    $penasihat = Pengurus::where('jabatan', 'Penasihat')->get();

    $sekretaris = Pengurus::where('jabatan', 'like', '%Sekretaris%')->get();

    $bendahara = Pengurus::where('jabatan', 'like', '%Bendahara%')->get();
    
    $humas = Pengurus::where('jabatan', 'Humas')->get();

    $bidang = Pengurus::whereNotIn('id',
        collect([
            optional($ketua)->id
        ])
        ->merge($penasihat->pluck('id'))
        ->merge($sekretaris->pluck('id'))
        ->merge($bendahara->pluck('id'))
        ->merge($humas->pluck('id'))
    )
    ->get()
    ->groupBy('jabatan');

    return view('pages.profil', compact(
        'ketua',
        'penasihat',
        'sekretaris',
        'bendahara',
        'humas',
        'bidang'
    ));
}

    public function kegiatan()
    {
        return view('pages.kegiatan', [
            'kegiatan' => Kegiatan::all()
        ]);
    }

    public function kegiatanKategori($kategori)
    {
        $kegiatan = Kegiatan::where(
            'kategori',
            strtolower($kategori)
    )->latest()->get();

    return view('pages.kegiatan', compact('kegiatan'));
    }
    public function detailKegiatan($id)
    {
        $kegiatan = Kegiatan::findOrFail($id);
        return view('pages.detail-kegiatan', compact('kegiatan'));
    }
    public function pengumuman()
    {
        $allPengumuman = Pengumuman::latest()->get();

    $pengumuman = Pengumuman::latest()->paginate(3);

    return view('pages.pengumuman', compact(
        'pengumuman',
        'allPengumuman'
    ));
    }

   public function keuangan(Request $request)
{
    /*
    |--------------------------------------------------------------------------
    | DAFTAR TAHUN
    |--------------------------------------------------------------------------
    */

    $tahunTersedia = Kas::query()
        ->whereNotNull('tanggal')
        ->selectRaw('YEAR(tanggal) as tahun')
        ->distinct()
        ->orderByDesc('tahun')
        ->pluck('tahun')
        ->map(fn ($tahun) => (int) $tahun)
        ->values();

    $tahunRequest = $request->query('tahun', 'semua');

    $tahun = $tahunRequest === 'semua'
        ? 'semua'
        : (int) $tahunRequest;

    if (
        $tahun !== 'semua'
        && !$tahunTersedia->contains($tahun)
    ) {
        $tahun = 'semua';
    }

    /*
    |--------------------------------------------------------------------------
    | SEARCH DAN PAGINATION
    |--------------------------------------------------------------------------
    */

    $keyword = trim((string) $request->query('q', ''));

    $perPage = (int) $request->query('per_page', 10);

    if (!in_array($perPage, [5, 10, 20, 50], true)) {
        $perPage = 10;
    }

    $kas = Kas::query()
        ->when(
            $tahun !== 'semua',
            fn ($query) => $query->whereYear('tanggal', $tahun)
        )
        ->when($keyword !== '', function ($query) use ($keyword) {
            $query->where(function ($subQuery) use ($keyword) {
                $subQuery
                    ->where('keterangan', 'like', '%' . $keyword . '%')
                    ->orWhere('jenis', 'like', '%' . $keyword . '%')
                    ->orWhere('kategori', 'like', '%' . $keyword . '%')
                    ->orWhere('nominal', 'like', '%' . $keyword . '%');
            });
        })
        ->orderByDesc('tanggal')
        ->orderByDesc('id')
        ->paginate($perPage)
        ->withQueryString();

    /*
    |--------------------------------------------------------------------------
    | RINGKASAN KEUANGAN
    |--------------------------------------------------------------------------
    */

    $totalMasuk = Kas::query()
        ->when(
            $tahun !== 'semua',
            fn ($query) => $query->whereYear('tanggal', $tahun)
        )
        ->where('jenis', 'masuk')
        ->sum('nominal');

    $totalKeluar = Kas::query()
        ->when(
            $tahun !== 'semua',
            fn ($query) => $query->whereYear('tanggal', $tahun)
        )
        ->where('jenis', 'keluar')
        ->sum('nominal');

    $saldo = $totalMasuk - $totalKeluar;
    $surplus = $saldo;

    /*
    |--------------------------------------------------------------------------
    | DOUGHNUT CHART
    |--------------------------------------------------------------------------
    */

    $kategoriAlokasi = collect([
        'operasional' => [
            'label' => 'Operasional',
            'warna' => '#166534',
        ],
        'kegiatan' => [
            'label' => 'Kegiatan',
            'warna' => '#16A34A',
        ],
        'pemeliharaan' => [
            'label' => 'Pemeliharaan',
            'warna' => '#86EFAC',
        ],
        'lain_lain' => [
            'label' => 'Lain-lain',
            'warna' => '#9CA3AF',
        ],
    ]);

    $totalPerKategori = Kas::query()
        ->when(
            $tahun !== 'semua',
            fn ($query) => $query->whereYear('tanggal', $tahun)
        )
        ->where('jenis', 'keluar')
        ->whereIn('kategori', $kategoriAlokasi->keys())
        ->selectRaw('kategori, SUM(nominal) as total')
        ->groupBy('kategori')
        ->pluck('total', 'kategori');

    $alokasiDana = $kategoriAlokasi
        ->map(function (
            array $meta,
            string $kategori
        ) use ($totalPerKategori) {
            return [
                'kategori' => $kategori,
                'label' => $meta['label'],
                'warna' => $meta['warna'],
                'nominal' => (float) (
                    $totalPerKategori[$kategori] ?? 0
                ),
            ];
        })
        ->filter(
            fn (array $item): bool =>
                $item['nominal'] > 0
        )
        ->values();

    $totalAlokasi = $alokasiDana->sum('nominal');

    $alokasiDana = $alokasiDana
        ->map(function (array $item) use ($totalAlokasi) {
            $item['persentase'] = $totalAlokasi > 0
                ? round(
                    ($item['nominal'] / $totalAlokasi) * 100,
                    1
                )
                : 0;

            return $item;
        })
        ->values();

    /*
    |--------------------------------------------------------------------------
    | BAR CHART
    |--------------------------------------------------------------------------
    */

    $chartBulanan = Kas::query()
        ->when(
            $tahun !== 'semua',
            fn ($query) => $query->whereYear('tanggal', $tahun)
        )
        ->selectRaw("
            DATE_FORMAT(tanggal, '%Y-%m') as bulan_key,
            DATE_FORMAT(tanggal, '%b %Y') as bulan,
            SUM(
                CASE
                    WHEN jenis = 'masuk'
                    THEN nominal
                    ELSE 0
                END
            ) as masuk,
            SUM(
                CASE
                    WHEN jenis = 'keluar'
                    THEN nominal
                    ELSE 0
                END
            ) as keluar
        ")
        ->groupBy('bulan_key', 'bulan')
        ->orderBy('bulan_key')
        ->get();

    return view('pages.keuangan', compact(
        'kas',
        'totalMasuk',
        'totalKeluar',
        'saldo',
        'surplus',
        'alokasiDana',
        'totalAlokasi',
        'chartBulanan',
        'tahun',
        'tahunTersedia',
        'perPage'
    ));
}
    public function storeKas(Request $request)
{
    Kas::create([
        'tanggal' => $request->tanggal,
        'keterangan' => $request->keterangan,
        'jenis' => $request->jenis,
        'nominal' => $request->nominal,
        'kategori' => $request->kategori,
    ]);

    return redirect('/keuangan');
}
    public function updateKas(Request $request, $id)
{
    $kas = Kas::findOrFail($id);

    $kas->update([
        'tanggal' => $request->tanggal,
        'keterangan' => $request->keterangan,
        'jenis' => $request->jenis,
        'kategori' => $request->kategori,
        'nominal' => $request->nominal,
    ]);

    return redirect('/keuangan');
}
public function exportKeuangan()
{
    $data = Kas::latest()->get();

    $filename = "laporan_keuangan.csv";

    $headers = [
        "Content-Type" => "text/csv",
        "Content-Disposition" => "attachment; filename={$filename}",
    ];

    $callback = function () use ($data) {

        $file = fopen('php://output', 'w');

        fputcsv($file, [
            'Tanggal',
            'Keterangan',
            'Jenis',
            'Kategori',
            'Nominal'
        ]);

        foreach ($data as $row) {

            fputcsv($file, [
                $row->tanggal,
                $row->keterangan,
                $row->jenis,
                $row->kategori,
                $row->nominal,
            ]);

        }

        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
}

    public function donasi()
{
    $kas = \App\Models\Kas::latest()->take(5)->get();

    $totalMasuk = \App\Models\Kas::where('jenis', 'masuk')->sum('nominal');
    $totalKeluar = \App\Models\Kas::where('jenis', 'keluar')->sum('nominal');
    $saldo = $totalMasuk - $totalKeluar;

    return view('pages.donasi', compact('kas','totalMasuk','totalKeluar','saldo'));
}
    public function galeri(\Illuminate\Http\Request $request)
{
    $query = \App\Models\Galeri::latest();

    if ($request->kategori) {
        $query->where('kategori', $request->kategori);
    }

    $galeri = $query->paginate(6);

    return view('pages.galeri', compact('galeri'));
}

    public function detailPengumuman($id)
    {
         $pengumuman = Pengumuman::findOrFail($id);

        return view('pages.detail-pengumuman', compact('pengumuman'));
    }
}

