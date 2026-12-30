
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengelolaan FAQ - ALTERA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F5FAF9] text-[#14566A]">

<div class="min-h-screen">

    <!-- SIDEBAR -->
    <aside class="fixed inset-y-0 left-0 z-20 flex w-64 flex-col border-r border-[#E3EEEB] bg-white px-5 py-7">

        <!-- LOGO -->
        <div class="mb-10 flex justify-center px-2">
            <img src="{{ Storage::disk('s3')->url('logo-altera.png') }}"
                 alt="Logo ALTERA"
                 class="h-auto w-44 object-contain">
        </div>

        <!-- MENU -->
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

            <!-- FAQ AKTIF -->
            <a href="{{ route('admin.faq.index') }}"
               class="flex items-center gap-3 rounded-lg bg-[#087F83] px-4 py-3 text-sm font-semibold text-white shadow-sm">
                <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="9"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 9a2.5 2.5 0 1 1 4.3 1.7c-1 .9-1.8 1.3-1.8 2.8M12 17h.01"/>
                </svg>
                FAQ
            </a>

            <!-- DATA PEMESANAN -->
            <a href="{{ route('admin.pemesanan.index') }}"
               class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm text-[#52666A] transition hover:bg-[#EAF5F2] hover:text-[#087F83]">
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
                Pengelolaan FAQ
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Kelola pertanyaan dan jawaban yang akan ditampilkan pada halaman FAQ pelanggan.
            </p>
        </div>

        <!-- NOTIFIKASI SUKSES -->
        @if (session('success'))
            <div class="mb-6 rounded-lg border border-[#65CDBB] bg-[#EAF8F4] px-5 py-3 text-sm text-[#087F83]">
                {{ session('success') }}
            </div>
        @endif

        <!-- NOTIFIKASI VALIDASI -->
        @if ($errors->any())
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-5 py-3 text-sm text-red-600">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- KARTU DAFTAR FAQ -->
        <div class="overflow-hidden rounded-xl border border-[#E3EEEB] bg-white shadow-sm">

            <!-- HEADER TABEL -->
            <div class="flex flex-col gap-4 border-b border-[#E3EEEB] px-6 py-5 sm:flex-row sm:items-center sm:justify-between">

                <div>
                    <h3 class="text-lg font-semibold text-[#14566A]">
                        Daftar Pertanyaan
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Berikut daftar FAQ yang telah tersimpan.
                    </p>
                </div>

                <!-- TAMBAH FAQ -->
                <a href="{{ route('admin.faq.create') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#087F83] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#14566A]">

                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"/>
                    </svg>

                    Tambah FAQ
                </a>

            </div>

            <!-- TABEL FAQ -->
            <div class="overflow-x-auto">

                <table class="w-full text-left">

                    <thead class="bg-[#EAF5F2] text-xs font-semibold uppercase tracking-wide text-[#14566A]">
                        <tr>
                            <th class="px-5 py-4">No.</th>
                            <th class="px-5 py-4">Pertanyaan</th>
                            <th class="px-5 py-4">Jawaban</th>
                            <th class="px-5 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#E3EEEB]">

                        @forelse ($faq as $item)

                            <tr class="transition hover:bg-[#F5FBF9]">

                                <!-- NOMOR -->
                                <td class="px-5 py-4 text-sm text-gray-600">
                                    {{ $faq->firstItem() + $loop->index }}
                                </td>

                                <!-- PERTANYAAN -->
                                <td class="px-5 py-4">
                                    <p class="max-w-xs text-sm font-semibold text-[#14566A]">
                                        {{ $item->pertanyaan }}
                                    </p>
                                </td>

                                <!-- JAWABAN -->
                                <td class="px-5 py-4">
                                    <p class="max-w-md text-sm leading-relaxed text-gray-600">
                                        {{ \Illuminate\Support\Str::limit($item->jawaban, 120) }}
                                    </p>
                                </td>

                                <!-- AKSI -->
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-center gap-2">

                                        <!-- EDIT -->
                                        <a href="{{ route('admin.faq.edit', $item->id_faq) }}"
                                           class="rounded-lg bg-[#EAF5F2] px-3 py-2 text-xs font-semibold text-[#087F83] transition hover:bg-[#D5EEE7]">
                                            Edit
                                        </a>

                                        <!-- HAPUS -->
                                        <form action="{{ route('admin.faq.destroy', $item->id_faq) }}"
                                              method="POST"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus FAQ ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="rounded-lg bg-red-50 px-3 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-100">
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="4"
                                    class="px-6 py-12 text-center text-sm text-gray-400">

                                    <div class="flex flex-col items-center gap-3">

                                        <svg class="h-12 w-12 text-[#B7D8D0]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                            <circle cx="12" cy="12" r="9"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 9a2.5 2.5 0 1 1 4.3 1.7c-1 .9-1.8 1.3-1.8 2.8M12 17h.01"/>
                                        </svg>

                                        <p>
                                            Belum ada FAQ yang tersedia.
                                        </p>

                                        <p class="text-xs">
                                            Klik tombol Tambah FAQ untuk membuat pertanyaan baru.
                                        </p>

                                    </div>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <!-- FOOTER TABEL -->
            <div class="flex flex-col gap-3 border-t border-[#E3EEEB] px-6 py-4 sm:flex-row sm:items-center sm:justify-between">

                <p class="text-xs text-gray-500">
                    Menampilkan {{ $faq->count() }} dari
                    {{ $faq->total() }} data FAQ.
                </p>

                <div class="text-sm">
                    {{ $faq->links() }}
                </div>

            </div>

        </div>

    </main>

</div>

</body>
</html>
