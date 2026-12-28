
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ - ALTERA</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 text-gray-800">

    <!-- NAVBAR -->
    <nav class="bg-white shadow-sm">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">
            <a href="/" class="text-2xl font-bold text-[#087F83]">
                ALTERA
            </a>

            <div class="flex items-center gap-6 text-sm font-medium">
                <a href="/" class="text-gray-600 hover:text-[#087F83]">
                    Beranda
                </a>

                <a href="/katalog" class="text-gray-600 hover:text-[#087F83]">
                    Katalog Wisata
                </a>

                <a href="{{ route('faq.index') }}"
                   class="font-semibold text-[#087F83]">
                    FAQ
                </a>
            </div>
        </div>
    </nav>

    <!-- HEADER FAQ -->
    <section class="bg-gradient-to-r from-[#087F83] to-[#0D9B9B] px-6 py-16 text-center text-white">
        <h1 class="text-3xl font-bold md:text-4xl">
            Frequently Asked Questions
        </h1>

        <p class="mx-auto mt-4 max-w-2xl text-sm leading-relaxed text-white/90 md:text-base">
            Temukan jawaban atas pertanyaan yang sering diajukan
            seputar pengalaman wisata di ALTERA.
        </p>
    </section>

    <!-- CONTENT FAQ -->
    <main class="mx-auto max-w-4xl px-6 py-12">

        <div class="mb-8 text-center">
            <h2 class="text-2xl font-bold text-gray-800">
                Ada yang ingin kamu tanyakan?
            </h2>

            <p class="mt-2 text-sm text-gray-500">
                Berikut beberapa informasi yang mungkin kamu butuhkan.
            </p>
        </div>

        @if ($faq->isNotEmpty())

            <div class="space-y-4">
                @foreach ($faq as $item)

                    <details class="group rounded-2xl border border-gray-200 bg-white p-5 shadow-sm transition hover:border-[#087F83]/40">

                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4">
                            <span class="font-semibold text-gray-800">
                                {{ $item->pertanyaan }}
                            </span>

                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#E6F5F4] text-[#087F83] transition group-open:rotate-180">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="h-4 w-4"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="2">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M19 9l-7 7-7-7" />
                                </svg>
                            </span>
                        </summary>

                        <div class="mt-4 border-t border-gray-100 pt-4 text-sm leading-relaxed text-gray-600">
                            {{ $item->jawaban }}
                        </div>

                    </details>

                @endforeach
            </div>

        @else

            <div class="rounded-2xl border border-gray-200 bg-white px-6 py-12 text-center">
                <div class="mb-4 text-4xl">💬</div>

                <p class="font-semibold text-gray-700">
                    {{ $pesanKosong }}
                </p>

                <p class="mt-2 text-sm text-gray-500">
                    Silakan kembali lagi nanti untuk melihat informasi terbaru.
                </p>
            </div>

        @endif

    </main>

    <!-- FOOTER -->
    <footer class="mt-12 bg-[#075E61] px-6 py-6 text-center text-sm text-white">
        <p>
            © {{ date('Y') }} ALTERA. Explore Your Experience.
        </p>
    </footer>

</body>
</html>
