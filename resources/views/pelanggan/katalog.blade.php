<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Wisata - ALTERA</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        html {
            scroll-behavior: smooth;
            scroll-padding-top: 90px;
        }
    </style>
</head>

<body class="bg-[#F7FAF9] text-[#174D59]">

    <!-- NAVBAR -->
    <header class="sticky top-0 z-50 border-b border-gray-100 bg-white">
        <nav class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">

            <a href="{{ route('katalog.index') }}">
                <img src="{{ Storage::disk('s3')->url('logo-altera.png') }}"
                     alt="ALTERA"
                     class="h-12 w-auto object-contain">
            </a>

            
<div class="hidden items-center gap-8 text-sm font-medium text-gray-600 md:flex">

    <a href="{{ route('katalog.index') }}"
       class="text-[#078B8B]">
        Beranda
    </a>

    <a href="#kegiatan" class="transition hover:text-[#078B8B]">
        Katalog Wisata
    </a>

    <a href="#tentang" class="transition hover:text-[#078B8B]">
        Tentang Kami
    </a>

    <a href="{{ route('faq.index') }}"
       class="transition hover:text-[#078B8B]">
        FAQ
    </a>


</div>


<div class="flex items-center gap-4">

    <!-- TOMBOL JELAJAHI WISATA -->
    <a href="#kegiatan"
       class="rounded-lg bg-[#087F83] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#06696D]">
        Jelajahi Wisata
    </a>

    @guest
        <!-- TOMBOL LOGIN -->
        <a href="{{ route('google.redirect') }}"
           class="rounded-lg border border-[#087F83] px-5 py-2.5 text-sm font-semibold text-[#087F83] transition hover:bg-[#EAF5F2]">
            Login
        </a>
    @endguest

    @auth
        <!-- RIWAYAT PEMESANAN -->
        <a href="{{ route('riwayat.index') }}"
           class="text-sm font-semibold text-[#087F83] transition hover:text-[#06696D]">
            Riwayat Pemesanan
        </a>

        <!-- NAMA PELANGGAN -->
        <span class="text-sm font-medium text-gray-600">
            {{ Auth::user()->name }}
        </span>

        <!-- LOGOUT -->
        <form action="{{ route('pelanggan.logout') }}" method="POST">
            @csrf

            <button type="submit"
                    class="rounded-lg border border-red-300 px-4 py-2.5 text-sm font-semibold text-red-500 transition hover:bg-red-50">
                Logout
            </button>
        </form>
    @endauth

</div>

</nav>
    </header>


    <!-- HERO SECTION -->
    <section class="bg-[#F5FAF8]">
        <div class="mx-auto max-w-7xl px-6 py-16 lg:py-24">
            <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-2">

                <!-- HERO TEXT -->
                <div>
                    <span class="mb-5 inline-block rounded-full bg-teal-100 px-4 py-2 text-sm font-semibold text-teal-700">
                        Explore Your Experience
                    </span>

                    <h1 class="mb-6 text-4xl font-bold leading-tight text-gray-800 lg:text-5xl">
                        Temukan Petualangan,
                        <span class="text-teal-600">Ciptakan Pengalaman.</span>
                    </h1>

                    <p class="mb-8 text-lg leading-relaxed text-gray-600">
                        Jelajahi berbagai aktivitas wisata alam yang seru dan
                        menantang. Temukan pengalaman baru dan ciptakan
                        cerita petualanganmu bersama ALTERA.
                    </p>

                    <!-- TOMBOL JELAJAHI WISATA -->
                    <a href="#kegiatan"
                       class="inline-block rounded-full bg-teal-600 px-7 py-3 font-semibold text-white transition hover:bg-teal-700">
                        Jelajahi Wisata
                    </a>
                </div>


                <!-- HERO SLIDER -->
                <div class="relative h-[350px] overflow-hidden rounded-3xl shadow-xl lg:h-[450px]">

                    <img src="{{ Storage::disk('s3')->url('hero-canyoning.jpg') }}"
                         alt="Canyoning"
                         class="hero-slide absolute inset-0 h-full w-full object-cover opacity-100 transition-opacity duration-1000">

                    <img src="{{ Storage::disk('s3')->url('hero-kayaking.jpg') }}"
                         alt="Kayaking"
                         class="hero-slide absolute inset-0 h-full w-full object-cover opacity-0 transition-opacity duration-1000">

                    <img src="{{ Storage::disk('s3')->url('hero-viaferrata.jpg') }}"
                         alt="Via Ferrata"
                         class="hero-slide absolute inset-0 h-full w-full object-cover opacity-0 transition-opacity duration-1000">

                    <img src="{{ Storage::disk('s3')->url('hero-rope.jpg') }}"
                         alt="Rope"
                         class="hero-slide absolute inset-0 h-full w-full object-cover opacity-0 transition-opacity duration-1000">

                    <!-- OVERLAY -->
                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>

                    <!-- PREVIOUS BUTTON -->
                    <button id="prevSlide"
                            type="button"
                            aria-label="Gambar sebelumnya"
                            class="absolute left-4 top-1/2 h-10 w-10 -translate-y-1/2 rounded-full bg-white/80 text-gray-800 shadow transition hover:bg-white">
                        &#10094;
                    </button>

                    <!-- NEXT BUTTON -->
                    <button id="nextSlide"
                            type="button"
                            aria-label="Gambar selanjutnya"
                            class="absolute right-4 top-1/2 h-10 w-10 -translate-y-1/2 rounded-full bg-white/80 text-gray-800 shadow transition hover:bg-white">
                        &#10095;
                    </button>

                    <!-- INDICATORS -->
                    <div class="absolute bottom-5 left-0 right-0 flex justify-center gap-2">
                        <button type="button" aria-label="Slide 1" class="slide-dot h-2.5 w-7 rounded-full bg-white"></button>
                        <button type="button" aria-label="Slide 2" class="slide-dot h-2.5 w-2.5 rounded-full bg-white/50"></button>
                        <button type="button" aria-label="Slide 3" class="slide-dot h-2.5 w-2.5 rounded-full bg-white/50"></button>
                        <button type="button" aria-label="Slide 4" class="slide-dot h-2.5 w-2.5 rounded-full bg-white/50"></button>
                    </div>

                </div>

            </div>
        </div>
    </section>


    <!-- KATALOG KEGIATAN -->
    <section id="kegiatan" class="mx-auto max-w-7xl px-6 py-20">

        <div class="mb-10 text-center">
            <span class="text-sm font-semibold uppercase tracking-widest text-[#078B8B]">
                Explore with ALTERA
            </span>

            <h2 class="mt-3 text-3xl font-bold text-[#174D59]">
                Pilihan Kegiatan Wisata
            </h2>

            <p class="mx-auto mt-3 max-w-xl text-sm leading-6 text-gray-500">
                Temukan berbagai kegiatan menarik dan pilih petualangan
                yang ingin kamu coba.
            </p>
        </div>


        <!-- DAFTAR CARD -->
        <div class="grid grid-cols-1 gap-7 sm:grid-cols-2 lg:grid-cols-3">

            @forelse ($kegiatan as $item)

                <div class="group overflow-hidden rounded-2xl 
                border border-gray-100 bg-white shadow-sm transition 
                duration-300 hover:-translate-y-1 hover:shadow-lg">

                    <!-- GAMBAR -->
                    <div class="relative h-52 overflow-hidden bg-[#EAF5F2]">

                        @if ($item->gambar)
                            <img src="{{ Storage::disk('s3')->url($item->gambar) }}"
                                 alt="{{ $item->nama_kegiatan }}"
                                 class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        @else
                            <div class="flex h-full items-center justify-center text-sm text-gray-400">
                                Gambar belum tersedia
                            </div>
                        @endif

                    </div>


                    <!-- INFORMASI -->
                    <div class="p-5">

                        <p class="text-xs font-medium text-[#078B8B]">
                            {{ $item->lokasi }}
                        </p>

                        <h3 class="mt-2 text-lg font-bold text-[#174D59]">
                            {{ $item->nama_kegiatan }}
                        </h3>

                        <p class="mt-2 line-clamp-2 text-sm leading-6 text-gray-500">
                            {{ $item->deskripsi }}
                        </p>

                        <div class="mt-5 flex items-center justify-between border-t border-gray-100 pt-4">

                            <div>
                                <p class="text-xs text-gray-400">
                                    Mulai dari
                                </p>

                                <p class="mt-1 font-bold text-[#087F83]">
                                    Rp{{ number_format($item->harga, 0, ',', '.') }}
                                </p>
                            </div>

                            <a href="{{ route('kegiatan.detail', $item->id_kegiatan) }}"
                                class="rounded-lg bg-[#087F83] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#14566A]">
                                Lihat Detail
                            </a>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-span-full rounded-xl border border-dashed border-gray-300 bg-white py-16 text-center">
                    <p class="font-semibold text-gray-600">
                        Belum ada kegiatan wisata tersedia.
                    </p>

                    <p class="mt-2 text-sm text-gray-400">
                        Silakan kunjungi kembali nanti.
                    </p>
                </div>

            @endforelse

        </div>

    </section>


    <!-- TENTANG ALTERA -->
    <section id="tentang" class="bg-[#EAF5F2] px-6 py-16">

        <div class="mx-auto max-w-4xl text-center">

            <h2 class="text-2xl font-bold text-[#174D59]">
                Jelajahi Pengalaman Bersama ALTERA
            </h2>

            <p class="mt-4 text-sm leading-7 text-gray-600">
                ALTERA hadir untuk membantu kamu menemukan dan menikmati
                berbagai pengalaman wisata alam melalui satu platform.
                Temukan kegiatan favoritmu dan mulai petualanganmu bersama kami.
            </p>

        </div>

    </section>


    <!-- FOOTER -->
    <footer class="bg-[#14566A] px-6 py-8 text-center text-white">

        <img src="{{ Storage::disk('s3')->url('logo-altera.png') }}"
             alt="ALTERA"
             class="mx-auto mb-4 h-12 w-auto object-contain">

        <p class="text-xs text-white/70">
            Explore Your Experience
        </p>

        <p class="mt-5 text-xs text-white/50">
            © {{ date('Y') }} ALTERA. All rights reserved.
        </p>

    </footer>


    <!-- JAVASCRIPT HERO SLIDER -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const slides = document.querySelectorAll('.hero-slide');
            const dots = document.querySelectorAll('.slide-dot');

            const prevButton = document.getElementById('prevSlide');
            const nextButton = document.getElementById('nextSlide');

            let currentSlide = 0;
            let slideInterval;

            function showSlide(index) {

                slides.forEach((slide, i) => {
                    slide.classList.toggle('opacity-100', i === index);
                    slide.classList.toggle('opacity-0', i !== index);
                });

                dots.forEach((dot, i) => {
                    dot.classList.toggle('w-7', i === index);
                    dot.classList.toggle('w-2.5', i !== index);
                    dot.classList.toggle('bg-white', i === index);
                    dot.classList.toggle('bg-white/50', i !== index);
                });

                currentSlide = index;
            }

            function nextSlide() {
                showSlide((currentSlide + 1) % slides.length);
            }

            function prevSlide() {
                showSlide((currentSlide - 1 + slides.length) % slides.length);
            }

            function startSlider() {
                clearInterval(slideInterval);
                slideInterval = setInterval(nextSlide, 5000);
            }

            nextButton.addEventListener('click', function () {
                nextSlide();
                startSlider();
            });

            prevButton.addEventListener('click', function () {
                prevSlide();
                startSlider();
            });

            dots.forEach((dot, index) => {
                dot.addEventListener('click', function () {
                    showSlide(index);
                    startSlider();
                });
            });

            startSlider();

        });
    </script>

</body>
</html>