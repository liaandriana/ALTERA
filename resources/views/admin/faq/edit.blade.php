
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit FAQ - ALTERA</title>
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
                Edit FAQ
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Perbarui pertanyaan dan jawaban FAQ yang telah tersimpan.
            </p>
        </div>

        <!-- FORM EDIT FAQ -->
        <div class="max-w-3xl rounded-xl border border-[#E3EEEB] bg-white p-8 shadow-sm">

            <form action="{{ route('admin.faq.update', $faq->id_faq) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- PERTANYAAN -->
                <div class="mb-6">
                    <label for="pertanyaan"
                           class="mb-2 block text-sm font-semibold text-[#14566A]">
                        Pertanyaan
                    </label>

                    <input
                        type="text"
                        id="pertanyaan"
                        name="pertanyaan"
                        value="{{ old('pertanyaan', $faq->pertanyaan) }}"
                        placeholder="Masukkan pertanyaan FAQ..."
                        required
                        class="w-full rounded-lg border border-[#D7E5E1] px-4 py-3 text-sm text-[#14566A] outline-none transition focus:border-[#087F83] focus:ring-2 focus:ring-[#087F83]/10">

                    @error('pertanyaan')
                        <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- JAWABAN -->
                <div class="mb-8">
                    <label for="jawaban"
                           class="mb-2 block text-sm font-semibold text-[#14566A]">
                        Jawaban
                    </label>

                    <textarea
                        id="jawaban"
                        name="jawaban"
                        rows="6"
                        placeholder="Masukkan jawaban FAQ..."
                        required
                        class="w-full resize-y rounded-lg border border-[#D7E5E1] px-4 py-3 text-sm text-[#14566A] outline-none transition focus:border-[#087F83] focus:ring-2 focus:ring-[#087F83]/10">{{ old('jawaban', $faq->jawaban) }}</textarea>

                    @error('jawaban')
                        <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- TOMBOL -->
                <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">

                    <a href="{{ route('admin.faq.index') }}"
                       class="rounded-lg border border-[#D7E5E1] px-5 py-3 text-center text-sm font-medium text-gray-600 transition hover:bg-gray-50">
                        Batal
                    </a>

                    <button type="submit"
                        class="rounded-lg bg-[#087F83] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#14566A]">
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>

    </main>

</div>

</body>
</html>
