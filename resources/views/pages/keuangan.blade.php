<!DOCTYPE html>

@extends('layouts.app')
@section('content')
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            "colors": {
                    "on-secondary-fixed": "#00210b",
                    "inverse-surface": "#213145",
                    "on-secondary-fixed-variant": "#005226",
                    "surface-tint": "#006e2f",
                    "on-primary-container": "#004b1e",
                    "secondary-fixed": "#a6f4b5",
                    "surface-container": "#e5eeff",
                    "on-tertiary": "#ffffff",
                    "on-secondary-container": "#24703e",
                    "tertiary": "#55615a",
                    "on-primary-fixed-variant": "#005321",
                    "error-container": "#ffdad6",
                    "inverse-primary": "#4ae176",
                    "secondary-container": "#a4f1b2",
                    "on-error-container": "#93000a",
                    "background": "#f8f9ff",
                    "primary-fixed": "#6bff8f",
                    "outline": "#6d7b6c",
                    "secondary": "#1f6c3a",
                    "on-primary-fixed": "#002109",
                    "on-tertiary-fixed-variant": "#3e4943",
                    "on-background": "#0b1c30",
                    "surface-variant": "#d3e4fe",
                    "tertiary-container": "#a2afa7",
                    "surface-dim": "#cbdbf5",
                    "on-secondary": "#ffffff",
                    "tertiary-fixed-dim": "#bdcac1",
                    "on-primary": "#ffffff",
                    "surface-bright": "#f8f9ff",
                    "on-error": "#ffffff",
                    "primary-fixed-dim": "#4ae176",
                    "primary": "#006e2f",
                    "inverse-on-surface": "#eaf1ff",
                    "surface-container-highest": "#d3e4fe",
                    "surface-container-lowest": "#ffffff",
                    "outline-variant": "#bccbb9",
                    "on-surface-variant": "#3d4a3d",
                    "on-tertiary-fixed": "#131e19",
                    "error": "#ba1a1a",
                    "surface-container-low": "#eff4ff",
                    "on-tertiary-container": "#37433c",
                    "surface-container-high": "#dce9ff",
                    "secondary-fixed-dim": "#8bd79b",
                    "surface": "#f8f9ff",
                    "tertiary-fixed": "#d9e6dd",
                    "on-surface": "#0b1c30",
                    "primary-container": "#22c55e"
            },
            "borderRadius": {
                    "DEFAULT": "0.25rem",
                    "lg": "0.5rem",
                    "xl": "0.75rem",
                    "full": "9999px"
            },
            "spacing": {
                    "base": "8px",
                    "lg": "48px",
                    "gutter": "24px",
                    "sm": "12px",
                    "md": "24px",
                    "xs": "4px",
                    "xl": "80px",
                    "container-max": "1200px"
            },
            "fontFamily": {
                    "h3": ["Manrope"],
                    "h1": ["Manrope"],
                    "label-sm": ["Manrope"],
                    "body-md": ["Manrope"],
                    "body-lg": ["Manrope"],
                    "h2": ["Manrope"]
            },
            "fontSize": {
                    "h3": ["24px", {"lineHeight": "1.3", "fontWeight": "600"}],
                    "h1": ["40px", {"lineHeight": "1.2", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                    "label-sm": ["14px", {"lineHeight": "1.4", "letterSpacing": "0.02em", "fontWeight": "500"}],
                    "body-md": ["16px", {"lineHeight": "1.6", "fontWeight": "400"}],
                    "body-lg": ["18px", {"lineHeight": "1.6", "fontWeight": "400"}],
                    "h2": ["32px", {"lineHeight": "1.25", "letterSpacing": "-0.01em", "fontWeight": "600"}]
            }
          },
        },
      }
    </script>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        body { font-family: 'Manrope', sans-serif; background-color: #f8f9ff; }
    </style>

<div class="absolute inset-0 h-[300px] -z-10">
        <img src="{{ asset('images/masjid.jpg') }}"
             class="w-full h-full object-cover opacity-30">
    </div>
<!-- Top Navigation Bar -->

<main class="pt-24 pb-lg px-6 lg:px-12 max-w-7xl mx-auto">
<!-- Hero Section -->
<section class="mb-lg">
<div class="relative h-[240px] rounded-2xl overflow-hidden mb-10">

    <!-- Background -->
    
         <class="absolute inset-0 w-full h-full object-cover object-center">

    <!-- Overlay (dibikin lebih gelap biar teks kebaca) -->
    <div class="absolute inset-0 bg-black/60"></div>

    <!-- Content -->
    <div class="relative z-10 h-full flex items-end px-8 pb-6 text-white">
        <div>
            <h1 class="text-3xl font-bold text-white">Laporan Keuangan</h1>
            <p class="text-sm opacity-90">
                Transparansi pengelolaan dana umat secara amanah dan profesional
            </p>
        </div>
    </div>

</div>
</section>
<!-- Summary Cards Grid -->
<section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-md mb-lg">
<div class="bg-white/80 backdrop-blur-md rounded-xl shadow-md hover:shadow-lg transition-all border border-transparent hover:border-primary/30">
<div class="flex items-center justify-between mb-sm">
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Total Kas</span>
<span class="material-symbols-outlined text-primary" data-icon="account_balance_wallet">account_balance_wallet</span>
</div>
<div class="font-h3 text-h3 text-on-surface">Rp {{ number_format($saldo) }}</div>
<div class="mt-xs text-xs text-green-600 flex items-center gap-1 font-medium">
<span class="material-symbols-outlined text-sm" data-icon="trending_up">trending_up</span> +2.4% bln ini
                </div>
</div>
<div class="bg-white/80 backdrop-blur-md rounded-xl shadow-md hover:shadow-lg transition">
<div class="flex items-center justify-between mb-sm">
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Total Income</span>
<span class="material-symbols-outlined text-primary" data-icon="arrow_downward">arrow_downward</span>
</div>
<div class="font-h3 text-h3 text-on-surface">Rp {{ number_format($totalMasuk) }}</div>
<div class="mt-xs text-xs text-slate-500 font-medium">Periode: Maret 2024</div>
</div>
<div class="bg-white/80 backdrop-blur-md rounded-xl shadow-md hover:shadow-lg transition">
<div class="flex items-center justify-between mb-sm">
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Total Expenses</span>
<span class="material-symbols-outlined text-error" data-icon="arrow_upward">arrow_upward</span>
</div>
<div class="font-h3 text-h3 text-on-surface">Rp {{ number_format($totalKeluar) }}</div>
<div class="mt-xs text-xs text-slate-500 font-medium">Operasional &amp; Sosial</div>
</div>
<div class="bg-white/80 backdrop-blur-md rounded-xl shadow-md hover:shadow-lg transition"">
<div class="flex items-center justify-between mb-sm">
<span class="font-label-sm text-label-sm text-on-secondary-container uppercase tracking-wider">Net Surplus</span>
<span class="material-symbols-outlined text-secondary">
    volunteer_activism
</span>
</div>
<div class="font-h3 text-h3 text-secondary">Rp {{ number_format($saldo) }}</div>
<div class="mt-xs text-xs text-secondary-container font-medium">Surplus Bulan Berjalan</div>
</div>
</section>


{{-- =========================================================
    CHART KEUANGAN
========================================================= --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-8 items-start">

    {{-- BAR CHART --}}
    <section class="lg:col-span-2 min-w-0 bg-white rounded-2xl shadow-sm p-6">

        {{-- Header --}}
        <div class="flex flex-col gap-4 mb-6">

            <div class="flex flex-col xl:flex-row xl:items-start xl:justify-between gap-4">

                {{-- Judul --}}
                <div class="min-w-0">
                    <h2 class="text-xl font-semibold text-slate-800">
                        Income vs Expenses
                    </h2>

                    <p class="text-sm text-slate-500 mt-1">
                        @if ($tahun === 'semua')
                            Perbandingan seluruh pemasukan dan pengeluaran.
                        @else
                            Perbandingan pemasukan dan pengeluaran tahun {{ $tahun }}.
                        @endif
                    </p>
                </div>

                {{-- Filter dan Donasi --}}
                <div class="flex flex-wrap items-center gap-3 shrink-0">

                    <form
                        method="GET"
                        action="{{ url('/keuangan') }}"
                        class="flex items-center gap-2"
                    >
                        <input
                            type="hidden"
                            name="per_page"
                            value="{{ $perPage }}"
                        >

                        @if (request()->filled('q'))
                            <input
                                type="hidden"
                                name="q"
                                value="{{ request('q') }}"
                            >
                        @endif

                        <label
                            for="tahun"
                            class="text-sm text-slate-600 whitespace-nowrap"
                        >
                            Periode
                        </label>

                        <select
                            id="tahun"
                            name="tahun"
                            onchange="this.form.submit()"
                            class="h-11 w-[175px] px-4 bg-slate-100 border border-transparent rounded-xl text-sm text-slate-700 focus:ring-2 focus:ring-green-600 focus:border-green-600"
                        >
                            <option
                                value="semua"
                                @selected($tahun === 'semua')
                            >
                                Semua Tahun
                            </option>

                            @foreach ($tahunTersedia as $itemTahun)
                                <option
                                    value="{{ $itemTahun }}"
                                    @selected($tahun === $itemTahun)
                                >
                                    Tahun {{ $itemTahun }}
                                </option>
                            @endforeach
                        </select>
                    </form>

                    <a
                        href="{{ url('/donasi') }}"
                        class="h-11 px-5 inline-flex items-center justify-center whitespace-nowrap rounded-xl bg-green-600 text-white text-sm font-semibold hover:bg-green-700 transition-colors"
                    >
                        Donasi Sekarang
                    </a>

                </div>

            </div>

        </div>

        {{-- Canvas bar chart --}}
        <div class="relative w-full h-[360px]">
            <canvas id="chartKas"></canvas>
        </div>

    </section>


    {{-- DOUGHNUT CHART --}}
    <section class="min-w-0 bg-white rounded-2xl shadow-sm p-6">

        <div class="mb-5">
            <h2 class="text-xl font-semibold text-slate-800">
                Alokasi Dana
            </h2>

            <p class="text-sm text-slate-500 mt-1">
                @if ($tahun === 'semua')
                    Alokasi seluruh pengeluaran.
                @else
                    Alokasi pengeluaran tahun {{ $tahun }}.
                @endif
            </p>
        </div>

        @if ($alokasiDana->isNotEmpty())

            {{-- Chart --}}
            <div class="relative w-full h-[280px] mb-6">
                <canvas id="chartAlokasi"></canvas>
            </div>

            {{-- Legend --}}
            <div class="space-y-4">

                @foreach ($alokasiDana as $item)
                    <div class="flex items-center justify-between gap-4">

                        <div class="flex items-center gap-3 min-w-0">
                            <span
                                class="w-3 h-3 rounded-full shrink-0"
                                style="background-color: {{ $item['warna'] }}"
                            ></span>

                            <span class="text-sm text-slate-600 truncate">
                                {{ $item['label'] }}
                            </span>
                        </div>

                        <div class="text-right shrink-0">
                            <p class="text-sm font-medium text-slate-800">
                                Rp {{ number_format($item['nominal'], 0, ',', '.') }}
                            </p>

                            <p class="text-xs text-slate-500">
                                {{ number_format($item['persentase'], 1, ',', '.') }}%
                            </p>
                        </div>

                    </div>
                @endforeach

            </div>

            {{-- Total --}}
            <div class="border-t border-slate-200 mt-5 pt-4 flex items-center justify-between gap-4">

                <span class="font-medium text-slate-600">
                    Total Pengeluaran
                </span>

                <span class="font-semibold text-slate-900 text-right">
                    Rp {{ number_format($totalAlokasi, 0, ',', '.') }}
                </span>

            </div>

        @else

            <div class="min-h-[280px] flex flex-col items-center justify-center text-center">
                <span class="material-symbols-outlined text-4xl text-slate-300 mb-3">
                    donut_large
                </span>

                <p class="font-medium text-slate-700">
                    Belum ada alokasi dana
                </p>

                <p class="text-sm text-slate-500 mt-1">
                    Tidak ada data pengeluaran pada periode ini.
                </p>
            </div>

        @endif

    </section>

</div>
<!-- Transactions Table -->
<section class="mt-8 bg-white rounded-2xl overflow-hidden card-shadow">
{{-- Header --}}
<div class="px-6 py-6 flex flex-col xl:flex-row xl:items-center xl:justify-between gap-5 border-b border-slate-100">

    <div class="shrink-0">
        <h2 class="font-h3 text-h3 text-on-surface">
            Transaksi Terkini
        </h2>

        <p class="text-sm text-slate-500 mt-1">
            Daftar pemasukan dan pengeluaran masjid.
        </p>
    </div>

    <form
        method="GET"
        action="{{ url('/keuangan') }}"
        class="flex flex-col sm:flex-row sm:items-center gap-3 w-full xl:w-auto"
    >

       {{-- Pertahankan filter tahun --}}
        <input
            type="hidden"
            name="tahun"
            value="{{ $tahun }}"
        >

        {{-- Search --}}
        <div class="relative w-full sm:w-[360px] lg:w-[420px]">

            <span
                class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"
            >
                search
            </span>

            <input
                type="text"
                name="q"
                value="{{ request('q') }}"
                placeholder="Cari transaksi berdasarkan keterangan..."
                class="w-full h-12 pl-12 pr-4 bg-slate-100 border border-transparent rounded-xl focus:ring-2 focus:ring-primary focus:border-primary focus:bg-white transition-all text-sm"
            >

        </div>

        {{-- Jumlah data --}}
        <select
            name="per_page"
            onchange="this.form.submit()"
            class="w-full sm:w-[130px] h-12 px-4 bg-slate-100 border border-transparent rounded-xl focus:ring-2 focus:ring-primary focus:border-primary text-sm text-on-surface"
        >
            @foreach ([5, 10, 20, 50] as $jumlah)
                <option
                    value="{{ $jumlah }}"
                    @selected($perPage === $jumlah)
                >
                    {{ $jumlah }} data
                </option>
            @endforeach
        </select>

        {{-- Tombol cari --}}
        <button
            type="submit"
            class="h-12 px-6 bg-primary text-white rounded-xl hover:opacity-90 transition-colors flex items-center justify-center gap-2 shrink-0"
        >
            <span class="material-symbols-outlined text-xl">
                search
            </span>

            <span class="text-sm font-semibold">
                Cari
            </span>
        </button>

        {{-- Reset --}}
        @if (request()->filled('q'))
            <a
                href="{{ url('/keuangan') . '?' . http_build_query([
                'tahun' => $tahun,
                'per_page' => $perPage,
            ]) }}"
                class="h-12 w-12 bg-slate-100 text-slate-600 rounded-xl hover:bg-slate-200 transition-colors flex items-center justify-center shrink-0"
                title="Hapus pencarian"
            >
                <span class="material-symbols-outlined">
                    close
                </span>
            </a>
        @endif

    </form>

</div>


    {{-- Table --}}
    <div class="overflow-x-auto">

        <table class="w-full min-w-[850px] text-left border-collapse">

            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th class="px-md py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">
                        Tanggal
                    </th>

                    <th class="px-md py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">
                        Keterangan
                    </th>

                    <th class="px-md py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">
                        Jenis
                    </th>

                    <th class="px-md py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">
                        Nominal
                    </th>

                    <th class="px-md py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">
                        Status
                    </th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">

                @forelse ($kas as $item)

                    <tr class="hover:bg-slate-50/70 transition-colors">

                        {{-- Tanggal --}}
                        <td class="px-md py-4 whitespace-nowrap font-body-md text-on-surface">
                            {{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}
                        </td>

                        {{-- Keterangan --}}
                        <td class="px-md py-4 font-body-md text-on-surface">

                            <p class="font-medium">
                                {{ $item->keterangan }}
                            </p>

                            <p class="text-xs text-slate-400 mt-1 capitalize">
                                {{ str_replace('_', ' ', $item->kategori) }}
                            </p>

                        </td>

                        {{-- Jenis --}}
                        <td class="px-md py-4 whitespace-nowrap">

                            @if ($item->jenis === 'masuk')

                                <span class="inline-flex items-center bg-green-50 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">
                                    Pemasukan
                                </span>

                            @else

                                <span class="inline-flex items-center bg-red-50 text-red-700 px-3 py-1 rounded-full text-xs font-semibold">
                                    Pengeluaran
                                </span>

                            @endif

                        </td>

                        {{-- Nominal --}}
                        <td class="px-md py-4 whitespace-nowrap font-bold">

                            @if ($item->jenis === 'masuk')

                                <span class="text-green-600">
                                    + Rp {{ number_format($item->nominal, 0, ',', '.') }}
                                </span>

                            @else

                                <span class="text-red-600">
                                    - Rp {{ number_format($item->nominal, 0, ',', '.') }}
                                </span>

                            @endif

                        </td>

                        {{-- Status --}}
                        <td class="px-md py-4 whitespace-nowrap">

                            <div class="inline-flex items-center gap-1 text-green-600 text-xs font-medium">

                                <span
                                    class="material-symbols-outlined text-base"
                                    data-icon="check_circle"
                                >
                                    check_circle
                                </span>

                                Terverifikasi

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td
                            colspan="5"
                            class="px-6 py-16 text-center"
                        >

                            <div class="flex flex-col items-center justify-center">

                                <div class="w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center mb-3">

                                    <span
                                        class="material-symbols-outlined text-slate-400"
                                        data-icon="receipt_long"
                                    >
                                        receipt_long
                                    </span>

                                </div>

                                <p class="font-medium text-slate-700">
                                    Tidak ada transaksi
                                </p>

                                <p class="text-sm text-slate-500 mt-1">
                                    @if (request()->filled('q'))
                                        Tidak ditemukan transaksi untuk pencarian
                                        “{{ request('q') }}”.
                                    @else
                                        Belum ada data keuangan yang tersedia.
                                    @endif
                                </p>

                            </div>

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>


    {{-- Footer dan Pagination --}}
    <div class="p-md bg-slate-50 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 border-t border-slate-100">

        {{-- Informasi jumlah data --}}
        <p class="text-sm text-gray-600">

            @if ($kas->total() > 0)

                Menampilkan

                <span class="font-semibold text-slate-700">
                    {{ $kas->firstItem() }}
                </span>

                sampai

                <span class="font-semibold text-slate-700">
                    {{ $kas->lastItem() }}
                </span>

                dari

                <span class="font-semibold text-slate-700">
                    {{ $kas->total() }}
                </span>

                transaksi

            @else

                Belum ada transaksi

            @endif

        </p>


        {{-- Pagination --}}
        @if ($kas->hasPages())

            @php
                $currentPage = $kas->currentPage();
                $lastPage = $kas->lastPage();

                $startPage = max(1, $currentPage - 1);
                $endPage = min($lastPage, $currentPage + 1);
            @endphp

            <nav
                class="flex items-center gap-2"
                aria-label="Pagination"
            >

                {{-- Previous --}}
                @if ($kas->onFirstPage())

                    <span class="w-9 h-9 flex items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-300 cursor-not-allowed">

                        <span
                            class="material-symbols-outlined text-sm"
                            data-icon="chevron_left"
                        >
                            chevron_left
                        </span>

                    </span>

                @else

                    <a
                        href="{{ $kas->previousPageUrl() }}"
                        class="w-9 h-9 flex items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-100 transition-colors"
                        aria-label="Halaman sebelumnya"
                    >
                        <span
                            class="material-symbols-outlined text-sm"
                            data-icon="chevron_left"
                        >
                            chevron_left
                        </span>
                    </a>

                @endif


                {{-- Halaman pertama --}}
                @if ($startPage > 1)

                    <a
                        href="{{ $kas->url(1) }}"
                        class="w-9 h-9 flex items-center justify-center rounded-lg border border-slate-200 bg-white text-on-surface-variant hover:bg-slate-100 font-bold text-xs transition-colors"
                    >
                        1
                    </a>

                    @if ($startPage > 2)
                        <span class="px-1 text-slate-400">
                            ...
                        </span>
                    @endif

                @endif


                {{-- Nomor halaman --}}
                @for ($page = $startPage; $page <= $endPage; $page++)

                    @if ($page === $currentPage)

                        <span class="w-9 h-9 flex items-center justify-center rounded-lg bg-primary text-white font-bold text-xs">
                            {{ $page }}
                        </span>

                    @else

                        <a
                            href="{{ $kas->url($page) }}"
                            class="w-9 h-9 flex items-center justify-center rounded-lg border border-slate-200 bg-white text-on-surface-variant hover:bg-slate-100 font-bold text-xs transition-colors"
                        >
                            {{ $page }}
                        </a>

                    @endif

                @endfor


                {{-- Halaman terakhir --}}
                @if ($endPage < $lastPage)

                    @if ($endPage < $lastPage - 1)
                        <span class="px-1 text-slate-400">
                            ...
                        </span>
                    @endif

                    <a
                        href="{{ $kas->url($lastPage) }}"
                        class="w-9 h-9 flex items-center justify-center rounded-lg border border-slate-200 bg-white text-on-surface-variant hover:bg-slate-100 font-bold text-xs transition-colors"
                    >
                        {{ $lastPage }}
                    </a>

                @endif


                {{-- Next --}}
                @if ($kas->hasMorePages())

                    <a
                        href="{{ $kas->nextPageUrl() }}"
                        class="w-9 h-9 flex items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-100 transition-colors"
                        aria-label="Halaman berikutnya"
                    >
                        <span
                            class="material-symbols-outlined text-sm"
                            data-icon="chevron_right"
                        >
                            chevron_right
                        </span>
                    </a>

                @else

                    <span class="w-9 h-9 flex items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-300 cursor-not-allowed">

                        <span
                            class="material-symbols-outlined text-sm"
                            data-icon="chevron_right"
                        >
                            chevron_right
                        </span>

                    </span>

                @endif

            </nav>

        @endif

    </div>

</section>
</main>
<!-- Footer Section -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | BAR CHART: PEMASUKAN VS PENGELUARAN
    |--------------------------------------------------------------------------
    */
    const ctxKas = document.getElementById('chartKas');

    if (ctxKas) {
        new Chart(ctxKas, {
            type: 'bar',

            data: {
                labels: @json($chartBulanan->pluck('bulan')->values()),

                datasets: [
                    {
                        label: 'Pemasukan',
                        data: @json($chartBulanan->pluck('masuk')->values()),
                        backgroundColor: '#16a34a',
                        borderRadius: 4,
                    },
                    {
                        label: 'Pengeluaran',
                        data: @json($chartBulanan->pluck('keluar')->values()),
                        backgroundColor: '#ef4444',
                        borderRadius: 4,
                    }
                ]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                animation: {
                    duration: 900,
                    easing: 'easeOutQuart',
                },

                plugins: {
                    legend: {
                        position: 'top',
                    },

                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                const nominal = Number(context.raw) || 0;

                                return context.dataset.label + ': ' +
                                    new Intl.NumberFormat('id-ID', {
                                        style: 'currency',
                                        currency: 'IDR',
                                        maximumFractionDigits: 0,
                                    }).format(nominal);
                            }
                        }
                    }
                },

                scales: {
                    y: {
                        beginAtZero: true,

                        ticks: {
                            callback: function (value) {
                                return new Intl.NumberFormat('id-ID', {
                                    notation: 'compact',
                                    compactDisplay: 'short',
                                }).format(value);
                            }
                        }
                    }
                }
            }
        });
    }


    /*
    |--------------------------------------------------------------------------
    | DOUGHNUT CHART: ALOKASI DANA
    |--------------------------------------------------------------------------
    */
    const ctxAlokasi = document.getElementById('chartAlokasi');

    /*
     * Canvas hanya tersedia jika ada kategori
     * pengeluaran dengan nominal lebih dari 0.
     */
    if (ctxAlokasi) {
        const alokasiDana = @json($alokasiDana->values());

        const labels = alokasiDana.map(function (item) {
            return item.label;
        });

        const dataNominal = alokasiDana.map(function (item) {
            return Number(item.nominal);
        });

        const warna = alokasiDana.map(function (item) {
            return item.warna;
        });

        const formatRupiah = new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0,
        });

        new Chart(ctxAlokasi, {
            type: 'doughnut',

            data: {
                labels: labels,

                datasets: [{
                    data: dataNominal,
                    backgroundColor: warna,
                    borderColor: '#ffffff',
                    borderWidth: 3,
                    hoverOffset: 8,
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',

                animation: {
                    duration: 900,
                    easing: 'easeOutQuart',
                },

                plugins: {
                    /*
                     * Legend bawaan dimatikan karena daftar kategori
                     * sudah ditampilkan secara dinamis di bawah chart.
                     */
                    legend: {
                        display: false,
                    },

                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                const nominal = Number(context.raw) || 0;

                                const total = context.dataset.data.reduce(
                                    function (jumlah, nilai) {
                                        return jumlah + Number(nilai);
                                    },
                                    0
                                );

                                const persentase = total > 0
                                    ? ((nominal / total) * 100)
                                        .toFixed(1)
                                        .replace('.', ',')
                                    : '0,0';

                                return context.label
                                    + ': '
                                    + formatRupiah.format(nominal)
                                    + ' ('
                                    + persentase
                                    + '%)';
                            }
                        }
                    }
                }
            }
        });
    }

});
</script>

</body>
@endsection