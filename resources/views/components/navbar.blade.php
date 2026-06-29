@php
$kategoriGaleri = \App\Models\Galeri::select('kategori')
    ->distinct()
    ->orderBy('kategori')
    ->pluck('kategori');
@endphp

<header class="fixed top-0 left-0 w-full z-[99999] bg-white/80 backdrop-blur-md shadow-sm border-b">

    <nav class="flex items-center justify-between px-6 lg:px-12 py-4 max-w-7xl mx-auto">

        {{-- LOGO --}}
        <div class="flex items-center gap-3">

            <img src="{{ asset('images/logo-masjid.jpeg') }}"
                alt="Logo Masjid"
                class="w-14 h-14 md:w-16 md:h-16 object-contain">

            <div>
                <h1 class="font-bold text-base md:text-2xl text-green-700 leading-tight">
                    Masjid Abu Bakar Ash Shidiq
                </h1>

                <p class="text-xs md:text-sm text-slate-500">
                    Kavling UI Timur, Depok
                </p>
            </div>

        </div>

        {{-- MENU DESKTOP --}}
        <div class="hidden md:flex items-center gap-8">

            <a href="/"
                class="{{ request()->is('/') ? 'text-primary font-semibold' : 'text-slate-700' }}">
                Home
            </a>

            <a href="/profil"
                class="{{ request()->is('profil') ? 'text-primary font-semibold' : 'text-slate-700' }}">
                Profil
            </a>

            <div class="relative group">

                <a href="/kegiatan"
                    class="{{ request()->is('kegiatan*') ? 'text-primary font-semibold' : 'text-slate-700' }}">
                    Kegiatan
                </a>

                <div class="absolute left-0 top-full mt-2 w-52 bg-white rounded-xl shadow-lg border opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50">

                    <a href="/kegiatan/kategori/kajian" class="block px-4 py-3 hover:bg-slate-100">
                        Kajian
                    </a>

                    <a href="/kegiatan/kategori/pendidikan" class="block px-4 py-3 hover:bg-slate-100">
                        Pendidikan
                    </a>

                    <a href="/kegiatan/kategori/sosial" class="block px-4 py-3 hover:bg-slate-100">
                        Sosial
                    </a>

                    <a href="/kegiatan/kategori/ramadan" class="block px-4 py-3 hover:bg-slate-100">
                        Ramadhan
                    </a>

                    <a href="/kegiatan/kategori/kurban" class="block px-4 py-3 hover:bg-slate-100">
                        Kurban
                    </a>

                    <a href="/kegiatan" class="block px-4 py-3 text-green-600 font-semibold hover:bg-slate-100">
                        Semua Kegiatan
                    </a>

                </div>

            </div>

            <a href="/pengumuman"
                class="{{ request()->is('pengumuman*') ? 'text-primary font-semibold' : 'text-slate-700' }}">
                Pengumuman
            </a>

            <a href="/keuangan"
                class="{{ request()->is('keuangan') ? 'text-primary font-semibold' : 'text-slate-700' }}">
                Keuangan
            </a>

            <div class="relative group">

                <a href="/galeri"
                    class="{{ request()->is('galeri*') ? 'text-primary font-semibold' : 'text-slate-700' }}">
                    Galeri
                </a>

                <div class="absolute left-0 top-full mt-2 w-52 bg-white rounded-xl shadow-lg border opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50">

                    @foreach($kategoriGaleri as $kategori)

                        <a href="/galeri?kategori={{ urlencode($kategori) }}"
                            class="block px-4 py-3 hover:bg-slate-100">

                            {{ $kategori }}

                        </a>

                    @endforeach

                    <a href="/galeri"
                        class="block px-4 py-3 text-green-600 font-semibold hover:bg-slate-100">

                        Semua Galeri

                    </a>

                </div>

            </div>

        </div>

        {{-- KONTAK DESKTOP --}}
        <a href="https://wa.me/6281380009991"
            target="_blank"
            class="hidden md:block bg-primary text-white px-6 py-3 rounded-full">

            Kontak Kami

        </a>

        {{-- HAMBURGER MOBILE --}}
        <button id="menuBtn"
            class="md:hidden text-3xl text-green-600">

            ☰

        </button>

    </nav>

    {{-- MOBILE MENU --}}
    <div id="mobileMenu"
        class="hidden md:hidden bg-white border-t shadow-lg">

        <div class="flex flex-col px-6 py-4 gap-4">

            <a href="/">Home</a>

            <a href="/profil">Profil</a>

            <a href="/kegiatan">Kegiatan</a>

            <a href="/pengumuman">Pengumuman</a>

            <a href="/keuangan">Keuangan</a>

            <a href="/galeri">Galeri</a>

            <a href="https://wa.me/6281380009991"
                target="_blank"
                class="bg-primary text-white text-center py-3 rounded-full">

                Kontak Kami

            </a>

        </div>

    </div>

</header>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const btn = document.getElementById('menuBtn');
    const menu = document.getElementById('mobileMenu');

    btn.addEventListener('click', function () {
        menu.classList.toggle('hidden');
    });

});
</script>