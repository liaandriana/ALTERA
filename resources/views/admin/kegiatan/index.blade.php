
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Wisata - ALTERA</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F5FAF9] text-[#14566A]">

<div class="min-h-screen">

    <!-- SIDEBAR -->
    <aside class="fixed inset-y-0 left-0 z-20 flex w-64 flex-col border-r border-[#E3EEEB] bg-white px-5 py-7">

        <!-- LOGO -->
        <div class="mb-10 flex justify-center px-2">
         <img
            src="{{ Storage::disk('s3')->url('logo-altera.png') }}"
            alt="Logo ALTERA"
            class="h-auto w-44 object-contain"
          >
        </div>

       
<nav class="flex flex-col gap-2">

    <!-- Katalog Wisata -->
    <a href="{{ route('admin.kegiatan.index') }}"
       class="flex items-center gap-3 rounded-lg bg-[#087F83] px-4 py-3 text-sm font-semibold text-white shadow-sm">
        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <rect x="3" y="3" width="7" height="7" rx="1"/>
            <rect x="14" y="3" width="7" height="7" rx="1"/>
            <rect x="3" y="14" width="7" height="7" rx="1"/>
            <rect x="14" y="14" width="7" height="7" rx="1"/>
        </svg>
        Katalog Wisata
    </a>

    <!-- Jadwal & Kuota -->
    <a href="{{ route('admin.jadwal.index') }}"
   class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm text-[#52666A] transition hover:bg-[#EAF5F2] hover:text-[#087F83]">
        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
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

   <!-- Data Pemesanan -->
<a href="{{ route('admin.pemesanan.index') }}"
   class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm text-[#52666A] transition hover:bg-[#EAF5F2] hover:text-[#087F83]">

    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M8 4h8l4 4v12H4V4h4z"/>
        <path stroke-linecap="round" d="M8 11h8M8 15h8M8 8h3"/>
    </svg>

    Data Pemesanan
</a>
       

    <!-- Laporan -->
    <a href="#"
       class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm text-[#52666A] transition hover:bg-[#EAF5F2] hover:text-[#087F83]">
        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 19V5M4 19h17"/>
            <rect x="7" y="11" width="3" height="6" rx="0.5"/>
            <rect x="13" y="7" width="3" height="10" rx="0.5"/>
            <rect x="19" y="3" width="2" height="14" rx="0.5"/>
        </svg>
        Laporan
    </a>

</nav>

</nav>

<!-- TOMBOL LOGOUT -->
<div class="mt-auto border-t border-[#E3EEEB] pt-5">
    <form action="{{ route('admin.logout') }}" method="POST">
        @csrf

        <button
            type="submit"
            onclick="return confirm('Apakah Anda yakin ingin logout?')"
            class="flex w-full items-center gap-3 rounded-lg px-4 py-3 text-sm font-medium text-red-600 transition hover:bg-red-50">

            <svg class="h-5 w-5" fill="none" stroke="currentColor"
                stroke-width="1.7" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5m5 5H3"/>
            </svg>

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
                    Katalog Wisata
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Kelola kegiatan yang tampil di beranda.
                </p>
            </div>

            <a href="{{ route('admin.kegiatan.create') }}"
               class="rounded-lg bg-[#087F83] px-5 py-3 text-sm 
               font-semibold text-white shadow-sm transition hover:bg-[#14566A]">
                + Tambah Kegiatan
            </a>

        </div>


        <!-- NOTIFIKASI -->
        @if (session('success'))
            <div class="mb-6 rounded-lg border border-[#65CDBB] bg-[#EAF8F4] px-5 py-3 text-sm text-[#087F83]">
                {{ session('success') }}
            </div>
        @endif


        <!-- TABEL KATALOG -->
        <div class="overflow-hidden rounded-xl border border-[#E3EEEB] bg-white shadow-sm">

            <div class="overflow-x-auto">

                <table class="w-full text-left">

                    <thead class="bg-[#EAF5F2] text-xs font-semibold uppercase tracking-wide text-[#14566A]">

                        <tr>
                            <th class="px-6 py-4">Gambar</th>
                            <th class="px-6 py-4">Nama Kegiatan</th>
                            <th class="px-6 py-4">Harga</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>

                    </thead>

                    <tbody class="divide-y divide-[#E3EEEB]">

                        @forelse ($kegiatan as $item)

                            <tr class="transition hover:bg-[#F5FBF9]">

                                <!-- GAMBAR -->
                                <td class="px-6 py-4">

                                    @if ($item->gambar)

                                        <img
                                            src="{{ Storage::disk('s3')->url($item->gambar) }}"
                                            alt="{{ $item->nama_kegiatan }}"
                                            class="h-14 w-14 rounded-lg object-cover">

                                    @else

                                        <div class="flex h-14 w-14 items-center justify-center 
                                        rounded-lg bg-[#EAF5F2] text-xs text-gray-400">
                                            No Image
                                        </div>

                                    @endif

                                </td>
                                <!-- NAMA KEGIATAN -->
                                <td class="px-6 py-4">
                                    <span class="text-sm font-semibold text-[#14566A]">
                                        {{ $item->nama_kegiatan }}
                                    </span>
                                </td>
                                <!-- HARGA -->
                                <td class="px-6 py-4">
                                    <span class="text-sm text-gray-600">
                                        Rp{{ number_format($item->harga, 0, ',', '.') }}
                                    </span>
                                </td>
                                <!-- STATUS -->
                                <td class="px-6 py-4">

                                    @if ($item->status_kegiatan == 'aktif')

                                        <span class="rounded-full border border-[#65CDBB] 
                                        bg-[#EAF8F4] px-3 py-1 text-xs font-medium text-[#087F83]">
                                            Aktif
                                        </span>

                                    @else

                                        <span class="rounded-full border border-gray-300 
                                        bg-gray-50 px-3 py-1 text-xs font-medium text-gray-500">
                                            Nonaktif
                                        </span>

                                    @endif

                                </td>
                                <!-- AKSI -->
                                <td class="px-6 py-4">

                                    <div class="flex items-center justify-center gap-2">

                                        <a href="{{ route('admin.kegiatan.edit', $item->id_kegiatan) }}"
                                           class="rounded-md border border-[#65CDBB] px-3 py-2 text-xs font-medium text-[#087F83] transition hover:bg-[#EAF8F4]">
                                            Edit
                                        </a>


                                        <form
                                            action="{{ route('admin.kegiatan.destroy', $item->id_kegiatan) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus kegiatan ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="rounded-md border border-red-200 px-3 py-2 text-xs 
                                                font-medium text-red-600 transition hover:bg-red-50">
                                                Hapus
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-sm text-gray-400">
                                    Belum ada data kegiatan wisata.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            <!-- FOOTER TABEL -->
            <div class="border-t border-[#E3EEEB] px-6 py-4">
                <p class="text-xs text-gray-500">
                    Menampilkan {{ $kegiatan->count() }} kegiatan wisata.
                </p>
            </div>

        </div>

    </main>

</div>

</body>
</html>
