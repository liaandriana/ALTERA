<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pemesanan - ALTERA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F5FAF9] text-[#14566A]">

<div class="min-h-screen">

    <!-- SIDEBAR -->
    <aside class="fixed inset-y-0 left-0 z-20 flex w-64 flex-col border-r border-[#E3EEEB] bg-white px-5 py-7">

        <div class="mb-10 flex justify-center px-2">
            <img src="{{ asset('image/logo-altera.png') }}"
                 alt="Logo ALTERA"
                 class="h-auto w-44 object-contain">
        </div>

        <nav class="flex flex-col gap-2">

            <a href="{{ route('admin.kegiatan.index') }}"
               class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm text-[#52666A] transition hover:bg-[#EAF5F2] hover:text-[#087F83]">
                Katalog Wisata
            </a>

            <a href="{{ route('admin.jadwal.index') }}"
               class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm text-[#52666A] transition hover:bg-[#EAF5F2] hover:text-[#087F83]">
                Jadwal & Kuota
            </a>

            <a href="#"
               class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm text-[#52666A] transition hover:bg-[#EAF5F2] hover:text-[#087F83]">
                FAQ
            </a>

            <a href="{{ route('admin.pemesanan.index') }}"
               class="flex items-center gap-3 rounded-lg bg-[#087F83] px-4 py-3 text-sm font-semibold text-white shadow-sm">
                Data Pemesanan
            </a>

            <a href="#"
               class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm text-[#52666A] transition hover:bg-[#EAF5F2] hover:text-[#087F83]">
                Laporan
            </a>

        </nav>

        <!-- LOGOUT -->
        <div class="mt-auto border-t border-[#E3EEEB] pt-5">
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf

                <button type="submit"
                    onclick="return confirm('Apakah Anda yakin ingin logout?')"
                    class="flex w-full items-center gap-3 rounded-lg px-4 py-3 text-sm font-medium text-red-600 transition hover:bg-red-50">
                    Logout
                </button>
            </form>
        </div>

    </aside>

    <!-- KONTEN UTAMA -->
    <main class="ml-64 min-h-screen px-10 py-9">

        <!-- HEADER -->
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-[#14566A]">
                Data Pemesanan
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Pantau data pemesanan serta status pembayaran pelanggan.
            </p>
        </div>

        <!-- NOTIFIKASI -->
        @if (session('success'))
            <div class="mb-6 rounded-lg border border-[#65CDBB] bg-[#EAF8F4] px-5 py-3 text-sm text-[#087F83]">
                {{ session('success') }}
            </div>
        @endif

        <!-- FILTER PENCARIAN -->
        <div class="mb-6 rounded-xl border border-[#E3EEEB] bg-white p-6 shadow-sm">

            <form action="{{ route('admin.pemesanan.index') }}"
                  method="GET">

                <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

                    <div>
                        <label for="nama_pelanggan"
                               class="mb-2 block text-sm font-medium text-[#14566A]">
                            Nama Pelanggan
                        </label>

                        <input
                            type="text"
                            id="nama_pelanggan"
                            name="nama_pelanggan"
                            value="{{ request('nama_pelanggan') }}"
                            placeholder="Cari nama pelanggan..."
                            class="w-full rounded-lg border border-[#D7E5E1] px-4 py-3 text-sm outline-none transition focus:border-[#087F83] focus:ring-2 focus:ring-[#087F83]/10">
                    </div>

                    <div>
                        <label for="tanggal"
                               class="mb-2 block text-sm font-medium text-[#14566A]">
                            Tanggal Kegiatan
                        </label>

                        <input
                            type="date"
                            id="tanggal"
                            name="tanggal"
                            value="{{ request('tanggal') }}"
                            class="w-full rounded-lg border border-[#D7E5E1] px-4 py-3 text-sm outline-none transition focus:border-[#087F83] focus:ring-2 focus:ring-[#087F83]/10">
                    </div>

                    <div class="flex items-end gap-2">

                        <button type="submit"
                            class="rounded-lg bg-[#087F83] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#14566A]">
                            Cari
                        </button>

                        <a href="{{ route('admin.pemesanan.index') }}"
                           class="rounded-lg border border-[#D7E5E1] px-5 py-3 text-sm font-medium text-gray-600 transition hover:bg-gray-50">
                            Reset
                        </a>

                    </div>

                </div>

            </form>

        </div>

        <!-- TABEL PEMESANAN -->
        <div class="overflow-hidden rounded-xl border border-[#E3EEEB] bg-white shadow-sm">

            <div class="overflow-x-auto">

                <table class="w-full text-left">

                    <thead class="bg-[#EAF5F2] text-xs font-semibold uppercase tracking-wide text-[#14566A]">
                        <tr>
                            <th class="px-5 py-4">No.</th>
                            <th class="px-5 py-4">Nama Pelanggan</th>
                            <th class="px-5 py-4">Kegiatan Wisata</th>
                            <th class="px-5 py-4">Tanggal</th>
                            <th class="px-5 py-4">Jumlah Peserta</th>
                            <th class="px-5 py-4">Total Harga</th>
                            <th class="px-5 py-4">Status Pemesanan</th>
                            <th class="px-5 py-4">Status Pembayaran</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#E3EEEB]">

                        @forelse ($pemesanan as $item)

                            <tr class="transition hover:bg-[#F5FBF9]">

                                <td class="px-5 py-4 text-sm text-gray-600">
                                    {{ $pemesanan->firstItem() + $loop->index }}
                                </td>

                                <td class="px-5 py-4">
                                    <p class="text-sm font-semibold text-[#14566A]">
                                        {{ $item->pelanggan->nama_pelanggan ?? '-' }}
                                    </p>

                                    <p class="mt-1 text-xs text-gray-500">
                                        {{ $item->pelanggan->email ?? '-' }}
                                    </p>
                                </td>

                                <td class="px-5 py-4 text-sm text-gray-600">
                                    {{ $item->jadwal->kegiatan->nama_kegiatan ?? '-' }}
                                </td>

                                <td class="px-5 py-4 text-sm text-gray-600">
                                    @if ($item->jadwal && $item->jadwal->tanggal)
                                        {{ \Carbon\Carbon::parse($item->jadwal->tanggal)->format('d/m/Y') }}
                                    @else
                                        -
                                    @endif
                                </td>

                                <td class="px-5 py-4 text-sm text-gray-600">
                                    {{ $item->jumlah_peserta }} orang
                                </td>

                                <td class="px-5 py-4 text-sm font-medium text-[#14566A]">
                                    Rp{{ number_format($item->total_harga, 0, ',', '.') }}
                                </td>

                                <!-- STATUS PEMESANAN -->
                                <td class="px-5 py-4">
                                    @if ($item->status_pemesanan === 'dibayar')
                                        <span class="inline-flex rounded-full bg-[#EAF8F4] px-3 py-1 text-xs font-semibold text-[#087F83]">
                                            Dibayar
                                        </span>
                                    @else
                                        <span class="inline-flex rounded-full bg-yellow-50 px-3 py-1 text-xs font-semibold text-yellow-700">
                                            Menunggu Pembayaran
                                        </span>
                                    @endif
                                </td>

                                <!-- STATUS PEMBAYARAN -->
                                <td class="px-5 py-4">
                                    @php
                                        $statusBayar = $item->pembayaran->status_bayar ?? '-';
                                    @endphp

                                    @if ($statusBayar === 'berhasil')
                                        <span class="inline-flex rounded-full bg-[#EAF8F4] px-3 py-1 text-xs font-semibold text-[#087F83]">
                                            Berhasil
                                        </span>

                                    @elseif ($statusBayar === 'gagal')
                                        <span class="inline-flex rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-600">
                                            Gagal
                                        </span>

                                    @elseif ($statusBayar === 'proses')
                                        <span class="inline-flex rounded-full bg-yellow-50 px-3 py-1 text-xs font-semibold text-yellow-700">
                                            Proses
                                        </span>

                                    @else
                                        <span class="text-xs text-gray-400">
                                            -
                                        </span>
                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8"
                                    class="px-6 py-12 text-center text-sm text-gray-400">
                                    Data pemesanan tidak tersedia.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <!-- FOOTER TABEL -->
            <div class="flex flex-col gap-3 border-t border-[#E3EEEB] px-6 py-4 sm:flex-row sm:items-center sm:justify-between">

                <p class="text-xs text-gray-500">
                    Menampilkan {{ $pemesanan->count() }} dari
                    {{ $pemesanan->total() }} data pemesanan.
                </p>

                <div class="text-sm">
                    {{ $pemesanan->links() }}
                </div>

            </div>

        </div>

    </main>

</div>

</body>
</html>