<!DOCTYPE html>

@extends('layouts.app')
@section('content')
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Profil - Masjid Modern</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&amp;family=Manrope:wght@600;700;800&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "tertiary": "#a72d51",
                        "primary-fixed": "#7ffc97",
                        "on-secondary-fixed": "#251a00",
                        "on-tertiary-fixed-variant": "#8a143c",
                        "error-container": "#ffdad6",
                        "surface-container-lowest": "#ffffff",
                        "surface-bright": "#f8f9ff",
                        "on-secondary-container": "#6d5200",
                        "on-secondary": "#ffffff",
                        "surface-container-low": "#eff4ff",
                        "surface": "#f8f9ff",
                        "secondary-fixed": "#ffdf9a",
                        "secondary-container": "#fdc425",
                        "on-tertiary-container": "#fffbff",
                        "on-surface-variant": "#3e4a3d",
                        "primary-fixed-dim": "#62df7d",
                        "primary-container": "#00873a",
                        "on-primary": "#ffffff",
                        "on-surface": "#0b1c30",
                        "primary": "#006b2c",
                        "on-primary-fixed-variant": "#005320",
                        "inverse-on-surface": "#eaf1ff",
                        "surface-variant": "#d3e4fe",
                        "on-background": "#0b1c30",
                        "tertiary-fixed": "#ffd9de",
                        "surface-container-high": "#dce9ff",
                        "inverse-surface": "#213145",
                        "on-error": "#ffffff",
                        "error": "#ba1a1a",
                        "secondary": "#785a00",
                        "tertiary-fixed-dim": "#ffb2bf",
                        "tertiary-container": "#c74668",
                        "background": "#f8f9ff",
                        "surface-container-highest": "#d3e4fe",
                        "surface-dim": "#cbdbf5",
                        "surface-tint": "#006e2d",
                        "secondary-fixed-dim": "#f7be1d",
                        "surface-container": "#e5eeff",
                        "outline-variant": "#bdcaba",
                        "outline": "#6e7b6c",
                        "on-tertiary": "#ffffff",
                        "inverse-primary": "#62df7d",
                        "on-primary-container": "#f7fff2",
                        "on-error-container": "#93000a",
                        "on-tertiary-fixed": "#3f0016",
                        "on-primary-fixed": "#002109",
                        "on-secondary-fixed-variant": "#5a4300"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "stack-sm": "12px",
                        "stack-md": "24px",
                        "gutter": "24px",
                        "container-max": "1200px",
                        "stack-lg": "48px",
                        "section-padding": "80px",
                        "unit": "8px"
                    },
                    "fontFamily": {
                        "label-md": ["Inter"],
                        "headline-lg": ["Manrope"],
                        "display-lg": ["Manrope"],
                        "body-lg": ["Inter"],
                        "headline-md": ["Manrope"],
                        "body-md": ["Inter"]
                    },
                    "fontSize": {
                        "label-md": ["14px", {"lineHeight": "1", "letterSpacing": "0.05em", "fontWeight": "600"}],
                        "headline-lg": ["32px", {"lineHeight": "1.2", "fontWeight": "700"}],
                        "display-lg": ["48px", {"lineHeight": "1.1", "letterSpacing": "-0.02em", "fontWeight": "800"}],
                        "body-lg": ["18px", {"lineHeight": "1.6", "fontWeight": "400"}],
                        "headline-md": ["24px", {"lineHeight": "1.3", "fontWeight": "600"}],
                        "body-md": ["16px", {"lineHeight": "1.5", "fontWeight": "400"}]
                    }
                }
            }
        }
    </script>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .glass-effect {
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }
    </style>

<body class="bg-background text-on-background font-body-md antialiased">
<!-- TopNavBar -->

<main>
<!-- Hero Section -->
<section class="relative h-[614px] flex items-center justify-center overflow-hidden">
<img class="absolute inset-0 w-full h-full object-cover" data-alt="Modern architectural mosque with intricate geometric patterns under a clear soft blue sky at sunrise" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBIWobtsFBtsaWAC3zSfO5JWwRx2IlHHk7SwUUJsYur591tJ-LRVKZtqiO6Rww0taAb_yfK2NGW6xRdyZCLCHOrWJogrfOnIARzSVdYVeFDl6D_CvCdqdGr8U2JGpAldO8VCwoPgsYGfzDH_yR3V4lLDzu2W-wxC7qVd9tLwpaucOhP54MDE38ESaic7BlT0aVlumeJ1m5EiKjy36OMvl7BpvnP9rA-Bwp2wuNamaY6Lexyssq2I19eT7Jlk_R7r0EE74roiRE8eJ0G"/>
<div class="absolute inset-0 bg-gradient-to-t from-background via-on-background/20 to-transparent"></div>
<div class="relative z-10 text-center px-6">
<h1 class="font-display-lg text-display-lg text-white mb-4">Masjid Abu Bakar Ash-Shiddiq</h1>
<p class="font-body-lg text-body-lg text-white/90 max-w-2xl mx-auto">Membangun peradaban Islam yang berkelanjutan melalui integrasi nilai spiritual dan teknologi modern.</p>
</div>
</section>
<!-- Sejarah Section -->
<section class="py-section-padding bg-surface">
<div class="max-w-4xl mx-auto px-6">
<div class="flex items-center gap-4 mb-stack-md text-primary">
<span class="material-symbols-outlined" data-icon="history">history</span>
<h2 class="font-headline-md text-headline-md uppercase tracking-wider">Sejarah Panjang</h2>
</div>
<div class="space-y-stack-md text-on-surface-variant font-body-lg leading-relaxed">
<p class="text-slate-700 leading-9 text-justify">
                        Masjid Abu Bakar Ash Shidiq merupakan salah satu pusat kegiatan ibadah dan sosial keagamaan yang berada di Perumahan Kavling UI Timur, Kelurahan Tanah Baru, Kecamatan Beji, Kota Depok. Masjid ini berdiri pada tahun 2011 sebagai hasil inisiatif dan semangat gotong royong warga yang menginginkan hadirnya sarana ibadah yang representatif di lingkungan tempat tinggal mereka.
                    </p>
<p class="text-slate-700 leading-9 text-justify">
                        Pembangunan masjid diawali dengan pembentukan kepanitiaan yang bertugas menyusun perencanaan, penggalangan dana, hingga proses pembelian lahan. Melalui kontribusi dan partisipasi aktif masyarakat, berhasil diperoleh lahan seluas 452 meter persegi yang kemudian menjadi lokasi berdirinya Masjid Abu Bakar Ash Shidiq. Dalam proses pengembangannya, masjid juga memperoleh dukungan kemitraan dari World Assembly of Muslim Youth (WAMY) sehingga pembangunan dapat berjalan dengan lebih baik.
                    </p>
<p class="text-slate-700 leading-9 text-justify">
                        Nama Masjid Abu Bakar Ash Shidiq diambil dari sosok sahabat Nabi Muhammad SAW sekaligus khalifah pertama dalam sejarah Islam, yaitu Sayyidina Abu Bakar Ash Shidiq RA. Nama tersebut dipilih sebagai harapan agar nilai-nilai kejujuran, amanah, dan kepemimpinan yang beliau teladankan dapat menjadi inspirasi bagi seluruh jamaah dan pengurus masjid.
                    </p>
<p class="text-slate-700 leading-9 text-justify">
                        Hingga saat ini, Masjid Abu Bakar Ash Shidiq tidak hanya berfungsi sebagai tempat ibadah, tetapi juga menjadi pusat kegiatan keagamaan dan sosial masyarakat. Berbagai program seperti kajian rutin, santunan, Jumat Berkah, kegiatan Ramadhan, pengelolaan zakat, serta ibadah kurban secara aktif diselenggarakan untuk memperkuat ukhuwah dan memberikan manfaat bagi lingkungan sekitar.
                    </p>

</div>
</div>
</section>
<!-- Visi & Misi Section -->
<section class="py-section-padding bg-white relative overflow-hidden">
<div class="absolute top-0 right-0 w-64 h-64 opacity-5 pointer-events-none">
<svg viewbox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
<path d="M45.7,-78C58.1,-70.2,66.4,-55.8,72.3,-41.2C78.3,-26.7,82,-12,81.1,2.5C80.2,17.1,74.7,31.6,66.1,44.2C57.6,56.8,46,67.6,32.7,73.5C19.5,79.4,4.5,80.5,-10.8,78.2C-26.1,75.9,-41.7,70.2,-54.6,60.1C-67.5,50,-77.7,35.4,-82.1,19.6C-86.4,3.8,-84.9,-13.2,-78.2,-28.4C-71.5,-43.5,-59.6,-56.8,-45.5,-64.1C-31.4,-71.4,-15.2,-72.7,0.7,-74C16.5,-75.2,33.2,-85.7,45.7,-78Z" fill="#006b2c" transform="translate(100 100)"></path>
</svg>
</div>
<div class="max-w-7xl mx-auto px-6">
<div class="grid grid-cols-1 md:grid-cols-2 gap-stack-lg">
<!-- Visi Card -->
<div class="p-stack-lg bg-surface-container-low rounded-[24px] border border-outline-variant shadow-sm hover:shadow-md transition-all">
<div class="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center mb-stack-md">
<span class="material-symbols-outlined text-primary text-4xl" data-icon="visibility">visibility</span>
</div>
<h3 class="font-headline-lg text-headline-lg text-on-surface mb-stack-sm">Visi</h3>
<p class="font-body-lg text-on-surface-variant italic">
                            "Melayani dan Bersahabat"
                        </p>
</div>
<!-- Misi Card -->
<div class="p-stack-lg bg-surface-container-low rounded-[24px] border border-outline-variant shadow-sm hover:shadow-md transition-all">
<div class="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center mb-stack-md">
<span class="material-symbols-outlined text-primary text-4xl" data-icon="task_alt">task_alt</span>
</div>
<h3 class="font-headline-lg text-headline-lg text-on-surface mb-stack-sm">Misi</h3>
<ul class="space-y-stack-sm text-on-surface-variant font-body-md">
<li class="flex items-start gap-3">
<span class="material-symbols-outlined text-secondary text-xl mt-1" data-icon="check_circle">check_circle</span>
<span>Memberikan pelayanan terbaik untuk ummat.</span>
</li>
<li class="flex items-start gap-3">
<span class="material-symbols-outlined text-secondary text-xl mt-1" data-icon="check_circle">check_circle</span>
<span>Mensyiarkan dakwah islam dengan bersahabat.</span>
</li>
<li class="flex items-start gap-3">
<span class="material-symbols-outlined text-secondary text-xl mt-1" data-icon="check_circle">check_circle</span>
<span>Mencetak generasi muda yang berakhlak mulia.</span>
</li>
</ul>
</div>
</div>
</div>
</section>

<!--struktur pengurus-->
<section class="py-16 md:py-24 max-w-7xl mx-auto px-4">

    <h2 class="text-3xl md:text-5xl font-bold text-center mb-4">
        Struktur Pengurus DKM
    </h2>

    <p class="text-center text-slate-400">
    Pengurus Masjid Abu Bakar Ash Shidiq
</p>

<p class="text-center text-green-500 font-semibold mb-16">
    Periode Oktober 2023 - September 2026
</p>

    {{-- PENASIHAT --}}
    @if($penasihat->count())

    <div class="mb-20">

        <h3 class="text-2xl md:text-3xl font-bold text-center mb-10">
            Penasihat
        </h3>

        <div class="flex flex-wrap justify-center gap-6">

            @foreach($penasihat as $item)

            <div class="bg-slate-900 rounded-3xl overflow-hidden shadow-lg w-64">

                <img src="{{ asset('storage/' . $item->foto) }}"
                    class="w-full h-56 md:h-64 object-cover transition duration-500 hover:scale-110">

                <div class="p-5 text-center">

                    <h4 class="text-lg font-bold text-white">
                        {{ $item->nama }}
                    </h4>

                    <p class="text-green-400">
                        {{ $item->jabatan }}
                    </p>

                </div>

            </div>

            @endforeach

        </div>

    </div>

    @endif



    {{-- KETUA --}}
    @if($ketua)

    <div class="mb-20">

        <h3 class="text-2xl md:text-3xl font-bold text-center mb-10">
            Ketua DKM
        </h3>

        <div class="flex justify-center">

            <div class="bg-slate-900 rounded-3xl overflow-hidden shadow-xl w-64">

                <img src="{{ asset('storage/' . $ketua->foto) }}"
                    class="w-full h-64 md:h-72 object-cover transition duration-500 hover:scale-110">

                <div class="p-5 text-center">

                    <h4 class="text-xl font-bold text-white">
                        {{ $ketua->nama }}
                    </h4>

                    <p class="text-green-400">
                        Ketua DKM
                    </p>

                </div>

            </div>

        </div>

    </div>

    @endif



    {{-- SEKRETARIS --}}
    @if($sekretaris->count())

    <div class="mb-20">

        <h3 class="text-2xl md:text-3xl font-bold text-center mb-10">
            Sekretaris
        </h3>

        <div class="flex flex-wrap justify-center gap-6">

            @foreach($sekretaris as $item)

            <div class="bg-slate-900 rounded-3xl overflow-hidden shadow-lg w-64">

                <img src="{{ asset('storage/' . $item->foto) }}"
                    class="w-full h-56 md:h-64 object-cover transition duration-500 hover:scale-110">

                <div class="p-5 text-center">

                    <h4 class="font-bold text-white">
                        {{ $item->nama }}
                    </h4>

                    <p class="text-green-400">
                        {{ $item->jabatan }}
                    </p>

                </div>

            </div>

            @endforeach

        </div>

    </div>

    @endif



    {{-- BENDAHARA --}}
    @if($bendahara->count())

    <div class="mb-20">

        <h3 class="text-2xl md:text-3xl font-bold text-center mb-10">
            Bendahara
        </h3>

        <div class="flex flex-wrap justify-center gap-6">

            @foreach($bendahara as $item)

            <div class="bg-slate-900 rounded-3xl overflow-hidden shadow-lg w-64">

                <img src="{{ asset('storage/' . $item->foto) }}"
                    class="w-full h-56 md:h-64 object-cover transition duration-500 hover:scale-110">

                <div class="p-5 text-center">

                    <h4 class="font-bold text-white">
                        {{ $item->nama }}
                    </h4>

                    <p class="text-green-400">
                        {{ $item->jabatan }}
                    </p>

                </div>

            </div>

            @endforeach

        </div>

    </div>

    @endif

@if($humas->count())

<div class="mb-20">

    <h3 class="text-2xl md:text-3xl font-bold text-center mb-10">
        Humas
    </h3>

    <div class="flex flex-wrap justify-center gap-6">

        @foreach($humas as $item)

        <div class="bg-slate-900 rounded-3xl overflow-hidden shadow-lg w-64">

            <img src="{{ asset('storage/' . $item->foto) }}"
                class="w-full h-56 md:h-64 object-cover">

            <div class="p-5 text-center">

                <h4 class="font-bold text-white">
                    {{ $item->nama }}
                </h4>

                <p class="text-green-400">
                    {{ $item->jabatan }}
                </p>

            </div>

        </div>

        @endforeach

    </div>

</div>

@endif

    {{-- BIDANG --}}
    @foreach($bidang as $namaBidang => $anggota)

    <div class="mb-20">

        <h3 class="text-2xl md:text-3xl font-bold text-center mb-10">
            {{ $namaBidang }}
        </h3>

        <div class="flex flex-wrap justify-center gap-6">

            @foreach($anggota as $item)

            <div class="bg-slate-900 rounded-3xl overflow-hidden shadow-lg w-64">

                <img src="{{ asset('storage/' . $item->foto) }}"
                    class="w-full h-56 md:h-64 object-cover transition duration-500 hover:scale-110">

                <div class="p-5 text-center">

                    <h4 class="font-bold text-white">
                        {{ $item->nama }}
                    </h4>

                    <p class="text-green-400">
                        {{ $item->jabatan }}
                    </p>

                </div>

            </div>

            @endforeach

        </div>

    </div>

    @endforeach

</section>
<!-- Informasi Kontak & Map -->
<section class="py-section-padding bg-surface-bright">
<div class="max-w-7xl mx-auto px-6">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-stack-lg items-stretch">
<!-- Contact Column -->
<div class="lg:col-span-4 flex flex-col justify-center">
<h2 class="font-headline-lg text-headline-lg mb-stack-md text-on-surface">Hubungi Kami</h2>
<div class="space-y-stack-md">
<div class="flex items-center gap-4 p-4 bg-white rounded-xl shadow-sm border border-slate-100">
<div class="w-10 h-10 bg-primary/10 flex items-center justify-center rounded-full text-primary">
<span class="material-symbols-outlined" data-icon="location_on">location_on</span>
</div>
<div>
<p class="text-label-md font-label-md text-slate-400">Alamat</p>
<p class="font-body-md text-on-surface">Jl. Kavling UI Timur blok.J no.2 Tanah Baru, Beji, Depok</p>
</div>
</div>
<div class="flex items-center gap-4 p-4 bg-white rounded-xl shadow-sm border border-slate-100">
<div class="w-10 h-10 bg-primary/10 flex items-center justify-center rounded-full text-primary">
<span class="material-symbols-outlined" data-icon="phone">phone</span>
</div>
<div>
<p class="text-label-md font-label-md text-slate-400">Telepon</p>
<a href="https://wa.me/6281380009991"
   target="_blank"
   class="text-green-500 hover:text-green-400">

    0813-8000-9991

</a>
</div>
</div>
<div class="flex items-center gap-4 p-4 bg-white rounded-xl shadow-sm border border-slate-100">
<div class="w-10 h-10 bg-primary/10 flex items-center justify-center rounded-full text-primary">
<span class="material-symbols-outlined" data-icon="mail">mail</span>
</div>
<div>
<p class="text-label-md font-label-md text-slate-400">Email</p>
<p class="font-body-md text-on-surface">dkm.abas.kuit@gmail.com</p>
</div>
</div>
</div>
</div>
<!-- Map Column -->
<div class="lg:col-span-8">
<div class="w-full h-[450px] rounded-[32px] overflow-hidden shadow-lg border-4 border-white">

    <iframe
        src="https://www.google.com/maps?q=-6.380933709300458, 106.80710674990162&output=embed"
        width="100%"
        height="100%"
        style="border:0;"
        allowfullscreen=""
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade">
    </iframe>
<div class="text-center mt-8">

    <a href="https://maps.google.com/?q=Masjid+Abu+Bakar+Ash+Shidiq+Depok"
       target="_blank"
       class="inline-flex items-center gap-2 px-8 py-4 bg-green-600 text-white rounded-full hover:bg-green-700 transition">

        📍 Buka di Google Maps

    </a>

</div>
</div>
</div>
</div>
</div>
</div>
</div>
</section>
</main>
<!-- Footer -->

</body>
@endsection