
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pelanggan | ALTERA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#f7faf8]">

    <main class="min-h-screen bg-white flex flex-col">

        <!-- HEADER -->
         <img src="{{ Storage::disk('s3')->url('logo-altera.png') }}"
            alt="Logo ALTERA"
            class="h-10 w-auto object-contain">

            <a href="{{ route('kegiatan.detail', ['id_kegiatan' => $detail->id_kegiatan]) }}"
               class="text-xs md:text-sm text-gray-500 hover:text-[#286b55] transition">
                ← Kembali ke Detail Kegiatan
            </a>
        </header>

        <!-- KONTEN UTAMA -->
        <section class="flex-1 bg-[#f7faf8] flex items-center justify-center px-5 py-12 md:px-10">

            <div class="w-full max-w-5xl grid grid-cols-1 md:grid-cols-[1.4fr_0.9fr] gap-6 md:gap-7 items-center">

                <!-- KARTU LOGIN -->
                <div class="bg-white border border-[#e7ece8] rounded-xl p-6 md:p-8 shadow-sm">

                    <!-- BADGE -->
                    <div class="inline-flex items-center gap-2 bg-[#eaf5f0] text-[#286b55] px-3 py-1.5 rounded-full text-[11px] mb-4">

                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 15v2m-6 4h12a2 2 0 002-2v-7a2 2 0 00-2-2H6a2 2 0 00-2 2v7a2 2 0 002 2zm10-11V7a4 4 0 00-8 0v3h8z"/>
                        </svg>

                        Autentikasi Akun Google
                    </div>

                    <h1 class="text-2xl font-bold text-[#252d29]">
                        Login Pelanggan
                    </h1>

                    <p class="text-sm text-gray-500 mt-2 leading-relaxed">
                        Anda harus masuk terlebih dahulu menggunakan akun Google
                        sebelum melanjutkan pemesanan kegiatan wisata.
                    </p>

                    <!-- TOMBOL GOOGLE -->
                    <a href="{{ route('google.redirect') }}"
                       class="mt-6 w-full min-h-[48px] border border-gray-300 rounded-lg flex items-center justify-center gap-3 text-sm font-medium text-gray-700 hover:bg-gray-50 hover:border-gray-400 transition">

                        <img
                            src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg"
                            class="w-5 h-5"
                            alt="Google"
                        >

                        Lanjutkan dengan Google
                    </a>

                   <a href="{{ route('katalog.index') }}"
                    class="mt-3 flex w-full items-center justify-center rounded-lg
                            border border-red-500 bg-white px-4 py-3
                            text-sm font-medium text-red-500
                            transition hover:bg-red-50">
                        Batalkan
                    </a>

                    <!-- INFORMASI -->
                    <div class="mt-5 bg-[#f7faf8] border border-[#e2ebe5] rounded-lg p-4 flex items-start gap-3">

                        <svg class="w-4 h-4 text-[#286b55] shrink-0 mt-0.5"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M13 16h-1v-4h-1m1-4h.01M12 22a10 10 0 110-20 10 10 0 010 20z"/>
                        </svg>

                        <p class="text-xs text-gray-600 leading-relaxed">
                            Data akun Google Anda akan digunakan untuk mengisi
                            informasi pemesanan secara otomatis pada tahap berikutnya.
                        </p>

                    </div>
                </div>

                <!-- KARTU RINGKASAN -->
                <div class="bg-white border border-[#e7ece8] rounded-xl overflow-hidden shadow-sm">

                    <!-- FOTO KEGIATAN -->
                    <div class="h-48 md:h-44 overflow-hidden bg-[#eaf5f0]">

                        <img
                            src="{{ Storage::disk('s3')->url($detail->gambar) }}"
                            alt="{{ $detail->nama_kegiatan }}"
                            class="w-full h-full object-cover"
                        >

                    </div>

                    <!-- INFORMASI KEGIATAN -->
                    <div class="p-5">

                        <p class="text-[11px] font-medium text-[#286b55]">
                            Ringkasan Pilihan Anda
                        </p>

                        <h2 class="font-semibold text-lg text-[#252d29] mt-1">
                            {{ $detail->nama_kegiatan }}
                        </h2>

                        <div class="border-t border-gray-100 my-4"></div>

                        <!-- JADWAL -->
                        <div class="flex justify-between items-start gap-4 text-sm mb-4">

                            <div class="flex items-center gap-2 text-gray-500 shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                          d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14H4V6a1 1 0 011-1z"/>
                                </svg>
                                Jadwal
                            </div>

                            <span class="text-gray-700 text-right text-xs leading-relaxed">
                                {{ \Carbon\Carbon::parse($jadwalTerpilih->tanggal)->translatedFormat('d M Y') }}
                                •
                                {{ \Carbon\Carbon::parse($jadwalTerpilih->jam)->format('H:i') }} WIB
                            </span>

                        </div>

                        <!-- JUMLAH PESERTA -->
                        <div class="flex justify-between items-center gap-4 text-sm">

                            <div class="flex items-center gap-2 text-gray-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                          d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m12-13a4 4 0 11-8 0 4 4 0 018 0zm5 13v-2a4 4 0 00-3-3.87"/>
                                </svg>
                                Jumlah Peserta
                            </div>

                            <span class="text-gray-700 text-sm">
                                {{ $jumlahPeserta }} Peserta
                            </span>

                        </div>

                        <div class="border-t border-gray-100 my-4"></div>

                        <!-- TOTAL HARGA -->
                        <div class="flex justify-between items-center gap-3">

                            <span class="text-xs text-gray-500">
                                Estimasi Total Harga
                            </span>

                            <span class="font-bold text-[#286b55] text-base whitespace-nowrap">
                                Rp{{ number_format($detail->harga * $jumlahPeserta, 0, ',', '.') }}
                            </span>

                        </div>

                    </div>
                </div>

            </div>

        </section>

        <!-- FOOTER -->
        <footer class="border-t border-gray-100 bg-white px-6 md:px-12 py-5 flex flex-col md:flex-row justify-between items-center gap-2 text-[11px] text-gray-500">

            <span>
                © 2026 ALTERA. Seluruh Hak Cipta Dilindungi.
            </span>

            <span>
                Butuh bantuan? Hubungi kami.
            </span>

        </footer>

    </main>

</body>
</html>
