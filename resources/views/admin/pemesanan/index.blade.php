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
            <img src="{{ Storage::disk('s3')->url('logo-altera.png') }}"
                 alt="Logo ALTERA"
                 class="h-auto w-44 object-contain">
        </div>

       
<nav class="flex flex-col gap-2">

    <!-- KATALOG WISATA -->
    <a href="{{ route('admin.kegiatan.index') }}"
       class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm text-[#52666A] transition hover:bg-[#EAF5F2] hover:text-[#087F83]">
        <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
            <rect x="3" y="3" width="7" height="7" rx="1"/>
            <rect x="14" y="3" width="7" height="7" rx="1"/>
            <rect x="3" y="14" width="7" height="7" rx="1"/>
            <rect x="14" y="14" width="7" height="7" rx="1"/>
        </svg>
        Katalog Wisata
    </a>

    <!-- JADWAL & KUOTA -->
    <a href="{{ route('admin.jadwal.index') }}"
       class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm text-[#52666A] transition hover:bg-[#EAF5F2] hover:text-[#087F83]">
        <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
            <rect x="3" y="5" width="18" height="16" rx="2"/>
            <path stroke-linecap="round" d="M16 3v4M8 3v4M3 10h18M8 14h2M14 14h2M8 17h2"/>
        </svg>
        Jadwal & Kuota
    </a>

    <!-- FAQ -->
<a href="{{ route('admin.faq.index') }}"
   class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm text-[#52666A] transition hover:bg-[#EAF5F2] hover:text-[#087F83]">
    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
        <circle cx="12" cy="12" r="9"/>
        <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 9a2.5 2.5 0 1 1 4.3 1.7c-1 .9-1.8 1.3-1.8 2.8M12 17h.01"/>
    </svg>
    FAQ
</a>

    <!-- DATA PEMESANAN (AKTIF) -->
    <a href="{{ route('admin.pemesanan.index') }}"
       class="flex items-center gap-3 rounded-lg bg-[#087F83] px-4 py-3 text-sm font-semibold text-white shadow-sm">
        <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8 4h8l4 4v12H4V4h4z"/>
            <path stroke-linecap="round" d="M8 11h8M8 15h8M8 8h3"/>
        </svg>
        Data Pemesanan
    </a>

    <!-- LAPORAN -->
    <a href="#"
       class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm text-[#52666A] transition hover:bg-[#EAF5F2] hover:text-[#087F83]">
        <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 19V5M4 19h17"/>
            <rect x="7" y="11" width="3" height="6" rx="0.5"/>
            <rect x="13" y="7" width="3" height="10" rx="0.5"/>
            <rect x="19" y="3" width="2" height="14" rx="0.5"/>
        </svg>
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

            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5m5 5H3"/>
            </svg>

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
        
<!-- FILTER PENCARIAN -->
<div class="mb-6 rounded-xl border border-[#E3EEEB] bg-white p-6 shadow-sm">

    <form action="{{ route('admin.pemesanan.index') }}" method="GET">

        <div class="grid grid-cols-1 gap-4 md:grid-cols-4">

            <!-- NAMA PELANGGAN -->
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

            <!-- TANGGAL AWAL -->
            <div>
                <label for="tanggal_awal"
                       class="mb-2 block text-sm font-medium text-[#14566A]">
                    Tanggal Awal Pemesanan
                </label>

                <input
                    type="date"
                    id="tanggal_awal"
                    name="tanggal_awal"
                    value="{{ request('tanggal_awal') }}"
                    class="w-full rounded-lg border border-[#D7E5E1] px-4 py-3 text-sm outline-none transition focus:border-[#087F83] focus:ring-2 focus:ring-[#087F83]/10">
            </div>

            <!-- TANGGAL AKHIR -->
            <div>
                <label for="tanggal_akhir"
                       class="mb-2 block text-sm font-medium text-[#14566A]">
                    Tanggal Akhir Pemesanan
                </label>

                <input
                    type="date"
                    id="tanggal_akhir"
                    name="tanggal_akhir"
                    value="{{ request('tanggal_akhir') }}"
                    class="w-full rounded-lg border border-[#D7E5E1] px-4 py-3 text-sm outline-none transition focus:border-[#087F83] focus:ring-2 focus:ring-[#087F83]/10">
            </div>

            <!-- TOMBOL -->
            <div class="flex flex-wrap items-end gap-2">

                <!-- CARI -->
                <button type="submit"
                    class="rounded-lg bg-[#087F83] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#14566A]">
                    Cari
                </button>

                <!-- RESET -->
                <a href="{{ route('admin.pemesanan.index') }}"
                   class="rounded-lg border border-[#D7E5E1] px-5 py-3 text-sm font-medium text-gray-600 transition hover:bg-gray-50">
                    Reset
                </a>

            </div>

        </div>

    </form>

    <!-- EXPORT PDF -->
    <div class="mt-4 border-t border-[#E3EEEB] pt-4">

        <form action="{{ route('admin.pemesanan.exportPdf') }}" method="GET">

            <input type="hidden" name="nama_pelanggan"
                   value="{{ request('nama_pelanggan') }}">

            <input type="hidden" name="tanggal_awal"
                   value="{{ request('tanggal_awal') }}">

            <input type="hidden" name="tanggal_akhir"
                   value="{{ request('tanggal_akhir') }}">

            <button type="submit"
                class="inline-flex items-center gap-2 rounded-lg bg-red-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-red-700">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="h-5 w-5"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M12 16V4m0 12l-4-4m4 4l4-4M4 20h16"/>
                </svg>

                Export PDF

            </button>

        </form>

    </div>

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