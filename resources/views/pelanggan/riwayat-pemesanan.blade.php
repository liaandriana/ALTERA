<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Riwayat Pemesanan - ALTERA</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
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

            <div class="flex items-center gap-6 text-sm font-medium">

                <a href="{{ route('katalog.index') }}"
                   class="text-gray-600 transition hover:text-[#078B8B]">
                    Beranda
                </a>

                <a href="{{ route('riwayat.index') }}"
                   class="font-semibold text-[#078B8B]">
                    Riwayat Pemesanan
                </a>

                <span class="text-gray-600">
                    {{ Auth::user()->name }}
                </span>

                <form action="{{ route('pelanggan.logout') }}" method="POST">
                    @csrf

                    <button type="submit"
                            class="rounded-lg border border-red-300 px-4 py-2
                                   text-red-500 transition hover:bg-red-50">
                        Logout
                    </button>
                </form>

            </div>
        </nav>
    </header>


    <!-- KONTEN RIWAYAT PEMESANAN -->
    <main class="min-h-screen bg-[#F7FAF9] py-12">

        <div class="mx-auto max-w-7xl px-6">

            <!-- HEADER -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-[#174D59]">
                    Riwayat Pemesanan
                </h1>

                <p class="mt-2 text-gray-500">
                    Lihat daftar kegiatan wisata yang pernah kamu pesan.
                </p>
            </div>


            <!-- JIKA RIWAYAT KOSONG -->
            @if($riwayatPemesanan->isEmpty())

                <div class="rounded-2xl border border-gray-200 bg-white
                            p-10 text-center shadow-sm">

                    <div class="mb-4 text-5xl">📋</div>

                    <h2 class="text-xl font-semibold text-gray-800">
                        Belum Ada Pemesanan
                    </h2>

                    <p class="mt-2 text-gray-500">
                        Kamu belum memiliki riwayat pemesanan kegiatan wisata.
                    </p>

                    <a href="{{ route('katalog.index') }}"
                       class="mt-6 inline-flex rounded-lg bg-[#087F83]
                              px-6 py-3 font-semibold text-white
                              transition hover:bg-[#06696C]">
                        Jelajahi Wisata
                    </a>

                </div>

            @else

                <!-- DAFTAR RIWAYAT -->
                <div class="space-y-6">

                    @foreach($riwayatPemesanan as $pemesanan)

                        <div class="overflow-hidden rounded-2xl border
                                    border-gray-200 bg-white shadow-sm">

                            <!-- HEADER KARTU -->
                            <div class="flex flex-wrap items-center
                                        justify-between gap-3 border-b
                                        border-gray-100 bg-gray-50 px-6 py-4">

                                <div>
                                    <p class="text-sm text-gray-500">
                                        ID Pemesanan
                                    </p>

                                    <p class="font-semibold text-gray-800">
                                        #{{ $pemesanan->id_pemesanan }}
                                    </p>
                                </div>

                                <span class="rounded-full px-4 py-2 text-sm
                                    font-semibold
                                    {{ $pemesanan->status_pemesanan === 'dibayar'
                                        ? 'bg-green-100 text-green-700'
                                        : 'bg-yellow-100 text-yellow-700' }}">

                                    {{ ucfirst(str_replace(
                                        '_',
                                        ' ',
                                        $pemesanan->status_pemesanan
                                    )) }}

                                </span>

                            </div>


                            <!-- DETAIL PEMESANAN -->
                            <div class="p-6">

                                <div class="grid gap-6 md:grid-cols-2">

                                    <!-- INFORMASI KEGIATAN -->
                                    <div>

                                        <p class="text-sm text-gray-500">
                                            Nama Kegiatan
                                        </p>

                                        <h2 class="mt-1 text-xl font-bold
                                                   text-gray-800">

                                            {{ $pemesanan->jadwal->kegiatan->nama_kegiatan ?? '-' }}

                                        </h2>

                                        <div class="mt-4 space-y-2 text-sm
                                                    text-gray-600">

                                            <p>
                                                <span class="font-medium">
                                                    Tanggal:
                                                </span>

                                                {{ $pemesanan->jadwal->tanggal ?? '-' }}
                                            </p>

                                            <p>
                                                <span class="font-medium">
                                                    Jam:
                                                </span>

                                                {{ $pemesanan->jadwal->jam
                                                    ? substr($pemesanan->jadwal->jam, 0, 5) . ' WIB'
                                                    : '-' }}
                                            </p>

                                            <p>
                                                <span class="font-medium">
                                                    Jumlah Peserta:
                                                </span>

                                                {{ $pemesanan->jumlah_peserta }}
                                                orang
                                            </p>

                                        </div>

                                    </div>


                                    <!-- TOTAL PEMBAYARAN -->
                                    <div class="flex flex-col justify-center
                                                rounded-xl bg-[#EFF8F4] p-5">

                                        <p class="text-sm text-gray-500">
                                            Total Pemesanan
                                        </p>

                                        <p class="mt-2 text-2xl font-bold
                                                  text-[#087F83]">

                                            Rp{{ number_format(
                                                $pemesanan->total_harga,
                                                0,
                                                ',',
                                                '.'
                                            ) }}

                                        </p>

                                        <p class="mt-3 text-sm text-gray-600">

                                            Status pembayaran:

                                            <span class="font-semibold">

                                                {{ ucfirst(str_replace(
                                                    '_',
                                                    ' ',
                                                    $pemesanan->pembayaran->status_bayar
                                                        ?? 'belum tersedia'
                                                )) }}

                                            </span>

                                        </p>

                                    </div>

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

            @endif

        </div>

    </main>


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

</body>
</html>
