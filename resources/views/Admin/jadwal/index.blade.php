
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal & Kuota - ALTERA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F5FAF9] text-[#14566A]">

<div class="min-h-screen">

    <!-- SIDEBAR -->
    <aside class="fixed inset-y-0 left-0 z-20 flex w-64 flex-col border-r border-[#E3EEEB] bg-white px-5 py-7">

        <!-- LOGO -->
        <div class="mb-10 flex justify-center px-2">
            <img src="{{ asset('image/logo-altera.png') }}"
                 alt="Logo ALTERA"
                 class="h-auto w-44 object-contain">
        </div>

        <nav class="flex flex-col gap-2">

            <!-- KATALOG WISATA -->
            <a href="{{ route('admin.kegiatan.index') }}"
               class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm text-[#52666A] transition hover:bg-[#EAF5F2] hover:text-[#087F83]">
                Katalog Wisata
            </a>

            <!-- JADWAL & KUOTA -->
            <a href="{{ route('admin.jadwal.index') }}"
               class="flex items-center gap-3 rounded-lg bg-[#087F83] px-4 py-3 text-sm font-semibold text-white shadow-sm">
                Jadwal & Kuota
            </a>

            <!-- FAQ -->
            <a href="#"
               class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm text-[#52666A] transition hover:bg-[#EAF5F2] hover:text-[#087F83]">
                FAQ
            </a>

            <!-- DATA PEMESANAN -->
            <a href="{{ route('admin.pemesanan.index') }}"
            class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm text-[#52666A] transition hover:bg-[#EAF5F2] hover:text-[#087F83]">
                Data Pemesanan
            </a>

            <!-- LAPORAN -->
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
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-[#14566A]">
                    Jadwal & Kuota Wisata
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Kelola jadwal dan kuota setiap kegiatan wisata.
                </p>
            </div>

            <a href="{{ route('admin.jadwal.create') }}"
               class="rounded-lg bg-[#087F83] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#14566A]">
                + Tambah Jadwal
            </a>
        </div>

        <!-- NOTIFIKASI -->
        @if (session('success'))
            <div class="mb-6 rounded-lg border border-[#65CDBB] bg-[#EAF8F4] px-5 py-3 text-sm text-[#087F83]">
                {{ session('success') }}
            </div>
        @endif

        <!-- TABEL JADWAL -->
        <div class="overflow-hidden rounded-xl border border-[#E3EEEB] bg-white shadow-sm">

            <div class="overflow-x-auto">
                <table class="w-full text-left">

                    <thead class="bg-[#EAF5F2] text-xs font-semibold uppercase tracking-wide text-[#14566A]">
                        <tr>
                            <th class="px-6 py-4">No.</th>
                            <th class="px-6 py-4">Nama Kegiatan</th>
                            <th class="px-6 py-4">Tanggal</th>
                            <th class="px-6 py-4">Jam</th>
                            <th class="px-6 py-4">Kuota</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#E3EEEB]">

                        @forelse ($jadwal as $item)
                            <tr class="transition hover:bg-[#F5FBF9]">

                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-6 py-4 text-sm font-semibold text-[#14566A]">
                                    {{ $item->kegiatan->nama_kegiatan ?? 'Kegiatan tidak ditemukan' }}
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ substr($item->jam, 0, 5) }}
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $item->kuota }} peserta
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center gap-2">

                                        <a href="{{ route('admin.jadwal.edit', $item->id_jadwal) }}"
                                           class="rounded-md border border-[#65CDBB] px-3 py-2 text-xs font-medium text-[#087F83] transition hover:bg-[#EAF8F4]">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.jadwal.destroy', $item->id_jadwal) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="rounded-md border border-red-200 px-3 py-2 text-xs font-medium text-red-600 transition hover:bg-red-50">
                                                Hapus
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-sm text-gray-400">
                                    Belum ada data jadwal wisata.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>
            </div>

            <!-- FOOTER TABEL -->
            <div class="border-t border-[#E3EEEB] px-6 py-4">
                <p class="text-xs text-gray-500">
                    Menampilkan {{ $jadwal->count() }} jadwal wisata.
                </p>
            </div>

        </div>

    </main>

</div>

</body>
</html>
