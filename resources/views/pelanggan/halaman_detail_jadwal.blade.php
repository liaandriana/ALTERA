<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Kegiatan - ALTERA</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#F7FAF9] text-[#174D59]">

    <!-- NAVBAR -->
    <header class="sticky top-0 z-50 border-b border-gray-100 bg-white">
        <nav class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">

            <a href="{{ url('/') }}">
                <img src="{{ Storage::disk('s3')->url('logo-altera.png') }}"
                     alt="ALTERA"
                     class="h-12 w-auto object-contain">
            </a>

            <div class="hidden items-center gap-8 text-sm font-medium text-gray-600 md:flex">
                <a href="{{ url('/') }}" class="transition hover:text-[#078B8B]">
                    Beranda
                </a>

                <a href="{{ url('/#kegiatan') }}" class="transition hover:text-[#078B8B]">
                    Katalog Wisata
                </a>

                <a href="{{ url('/#tentang') }}" class="transition hover:text-[#078B8B]">
                    Tentang Kami
                </a>
</div>

        </nav>
    </header>


    <!-- KONTEN DETAIL -->
    <main class="mx-auto max-w-7xl px-6 py-8">

        <!-- BREADCRUMB -->
        <div class="mb-6 text-sm text-gray-500">
            <a href="{{ url('/') }}" class="hover:text-[#087F83]">
                Beranda
            </a>

            <span class="mx-2">›</span>

            <a href="{{ url('/#kegiatan') }}" class="hover:text-[#087F83]">
                Katalog Wisata
            </a>

            <span class="mx-2">›</span>

            <span class="font-semibold text-[#174D59]">
                Detail Kegiatan
            </span>
        </div>

        <!-- GAMBAR KEGIATAN -->
        <div class="mb-8 h-[250px] overflow-hidden rounded-2xl bg-[#EAF5F2] shadow-sm md:h-[400px]">

            @if ($detail->gambar)
                <img src="{{ Storage::disk('s3')->url($detail->gambar) }}"
                     alt="{{ $detail->nama_kegiatan }}"
                     class="h-full w-full object-cover">
            @else
                <div class="flex h-full items-center justify-center text-gray-400">
                    Gambar kegiatan belum tersedia
                </div>
            @endif

        </div>


        <!-- INFORMASI DAN PEMESANAN -->
        <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-3">

            <!-- INFORMASI KEGIATAN -->
            <section class="lg:col-span-2">

                <p class="text-sm font-medium text-[#078B8B]">
                    {{ $detail->lokasi }}
                </p>

                <h1 class="mt-2 text-3xl font-bold text-[#174D59]">
                    {{ $detail->nama_kegiatan }}
                </h1>

                <div class="mt-4 border-b border-gray-200 pb-6">
                    <p class="text-sm leading-7 text-gray-600">
                        {{ $detail->deskripsi }}
                    </p>
                </div>


                <!-- TENTANG KEGIATAN -->
                <div class="py-7">
                    <h2 class="text-xl font-bold text-[#174D59]">
                        Tentang Kegiatan
                    </h2>

                    <p class="mt-4 whitespace-pre-line text-sm leading-7 text-gray-600">
                        {{ $detail->deskripsi }}
                    </p>
                </div>


                <!-- RENCANA KEGIATAN -->
                @if ($detail->rencana_kegiatan)
                    <div class="border-b border-gray-200 py-7">
                        <h2 class="text-xl font-bold text-[#174D59]">
                            Rencana Kegiatan
                        </h2>

                        <p class="mt-4 whitespace-pre-line text-sm leading-7 text-gray-600">{{ $detail->rencana_kegiatan }}</p>
                    </div>
                @endif


                <!-- FASILITAS -->
                @if ($detail->fasilitas)
                    <div class="border-b border-gray-200 py-7">
                        <h2 class="text-xl font-bold text-[#174D59]">
                            Fasilitas
                        </h2>

                        <p class="mt-4 whitespace-pre-line text-sm leading-7 text-gray-600">{{ $detail->fasilitas }}</p>
                    </div>
                @endif


                <!-- JADWAL TERSEDIA -->
                <div id="jadwal" class="py-6">

                    <h2 class="text-xl font-bold text-[#174D59]">
                        Jadwal Tersedia
                    </h2>

                    <p class="mt-2 text-sm text-gray-500">
                        Pilihan tanggal dan ketersediaan kuota kegiatan wisata.
                    </p>

                    <div class="mt-5 overflow-x-auto rounded-xl border border-gray-200 bg-white">

                        <table class="w-full text-left text-sm">

                            <thead class="bg-[#EAF5F2] text-[#174D59]">
                                <tr>
                                    <th class="px-5 py-4 font-semibold">Tanggal</th>
                                    <th class="px-5 py-4 font-semibold">Jam</th>
                                    <th class="px-5 py-4 font-semibold">Sisa Kuota</th>
                                    <th class="px-5 py-4 font-semibold">Status</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-100">

                                @forelse ($jadwal as $item)

                                    <tr class="transition hover:bg-gray-50">

                                        <td class="whitespace-nowrap px-5 py-4 text-gray-600">
                                            {{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4 text-gray-600">
                                            {{ $item->jam ? substr($item->jam, 0, 5) . ' WIB' : '-' }}
                                        </td>

                                        <td class="px-5 py-4 text-gray-600">
                                            {{ $item->kuota }} orang
                                        </td>

                                        <td class="px-5 py-4">

                                            @if ($item->kuota > 0)
                                                <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-medium text-green-700">
                                                    Tersedia
                                                </span>
                                            @else
                                                <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-medium text-red-700">
                                                    Penuh
                                                </span>
                                            @endif

                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="4" class="px-5 py-10 text-center text-gray-400">
                                            Belum ada jadwal tersedia untuk kegiatan ini.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </section>


            <!-- KARTU PEMESANAN -->
            <aside class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm lg:sticky lg:top-28">

                <!-- HARGA -->
                <p class="text-sm text-gray-500">
                    Harga mulai dari
                </p>

                <h2 class="mt-1 text-2xl font-bold text-[#087F83]">
                    Rp{{ number_format($detail->harga, 0, ',', '.') }}
                    <span class="text-sm font-normal text-gray-500">/orang</span>
                </h2>

                <div class="my-5 border-t border-gray-100"></div>


                <!-- FORM PEMESANAN -->
                <form id="formPemesanan"
                      data-harga="{{ $detail->harga }}">

                    <!-- PILIH JADWAL -->
                    <div class="mb-5">
                        <label for="id_jadwal"
                               class="mb-2 block text-sm font-semibold text-gray-700">
                            Pilih Jadwal
                        </label>

                        <select id="id_jadwal"
                                class="w-full rounded-lg border border-gray-200 px-4 py-3 text-sm 
                                text-gray-700 focus:border-[#087F83] focus:outline-none"
                                required>

                            <option value="">Pilih tanggal dan jam</option>

                            @foreach ($jadwal as $item)
                                @if ($item->kuota > 0)
                                    <option
                                        value="{{ $item->id_jadwal }}"
                                        data-kuota="{{ $item->kuota }}">
                                        {{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}
                                        - {{ $item->jam ? substr($item->jam, 0, 5) : '-' }}
                                        (Sisa {{ $item->kuota }} kuota)
                                    </option>
                                @endif
                            @endforeach

                        </select>

                        <p id="infoKuota" class="mt-2 text-xs text-gray-500">
                            Silakan pilih jadwal terlebih dahulu.
                        </p>
                    </div>


                    <!-- JUMLAH PESERTA -->
                    <div class="mb-5">

                        <label class="mb-2 block text-sm font-semibold text-gray-700">
                            Jumlah Peserta
                        </label>

                        <div class="flex items-center justify-between rounded-xl border border-gray-200 px-4 py-3">

                            <button type="button"
                                    id="kurangiPeserta"
                                    class="flex h-8 w-8 items-center justify-center rounded-full bg-gray-100 text-lg 
                                    font-semibold text-gray-600 hover:bg-gray-200">
                                −
                            </button>

                            <span id="jumlahPeserta"
                                  class="font-semibold text-gray-700">
                                1 Peserta
                            </span>

                            <button type="button"
                                    id="tambahPeserta"
                                    class="flex h-8 w-8 items-center justify-center rounded-full 
                                    bg-gray-100 text-lg font-semibold text-gray-600 hover:bg-gray-200">
                                +
                            </button>

                        </div>

                        <p class="mt-2 text-xs text-gray-400">
                            Jumlah peserta sudah termasuk pemesan.
                        </p>

                    </div>


                    <!-- ESTIMASI TOTAL HARGA -->
                    <div class="mb-5 rounded-xl bg-[#EFF8F4] p-4">

                        <div class="flex items-center justify-between gap-3">

                            <div>
                                <p class="text-sm font-semibold text-[#14566A]">
                                    Estimasi Total Harga
                                </p>

                                <p id="rincianHarga" class="mt-1 text-xs text-gray-500">
                                    1 × Rp{{ number_format($detail->harga, 0, ',', '.') }}
                                </p>
                            </div>

                            <p id="totalHarga"
                               class="whitespace-nowrap text-lg font-bold text-[#14566A]">
                                Rp{{ number_format($detail->harga, 0, ',', '.') }}
                            </p>

                        </div>

                    </div>


                    <!-- TOMBOL PESAN -->
                    <button type="submit"
                            id="tombolPesan"
                            class="mb-4 w-full rounded-lg bg-[#087F83] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#06696D] disabled:cursor-not-allowed disabled:bg-gray-300">
                        Pesan Sekarang
                    </button>


                    <!-- TOMBOL KONSULTASI WHATSAPP -->
                    <a href="https://wa.me/6281228393015?text={{ urlencode('Halo, saya ingin konsultasi mengenai kegiatan wisata ' . $detail->nama_kegiatan . ' di ALTERA.') }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="flex w-full items-center justify-center gap-2 rounded-xl border border-green-500 bg-white px-5 py-3 font-semibold text-green-600 transition hover:bg-green-50">

                        <!-- ICON WHATSAPP -->
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5"
                            viewBox="0 0 24 24"
                            fill="currentColor">
                            <path d="M20.52 3.48A11.8 11.8 0 0 0 12.1 0C5.56 0 .24 5.32.24 11.86c0 2.09.55 4.13 1.6 5.93L0 24l6.38-1.67a11.84 11.84 0 0 0 5.72 1.46h.01c6.54 0 11.86-5.32 11.86-11.86 0-3.17-1.23-6.15-3.45-8.45ZM12.1 21.77a9.9 9.9 0 0 1-5.05-1.38l-.36-.21-3.79.99 1.01-3.69-.23-.38a9.85 9.85 0 0 1-1.51-5.24c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.12 1.03 6.99 2.9a9.84 9.84 0 0 1 2.9 6.99c0 5.46-4.44 9.9-9.9 9.9Zm5.43-7.41c-.3-.15-1.77-.87-2.04-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.27-.47-2.42-1.5-.9-.8-1.5-1.79-1.67-2.09-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.49s1.07 2.89 1.22 3.09c.15.2 2.1 3.2 5.08 4.49.71.31 1.27.5 1.7.64.71.23 1.36.2 1.87.12.57-.08 1.77-.72 2.02-1.42.25-.7.25-1.3.17-1.42-.07-.12-.27-.2-.57-.35Z"/>
                        </svg>

                        Konsultasi via WhatsApp
                    </a>


                </form>

                <p class="mt-4 text-center text-xs text-gray-400">
                    Pilih jadwal dan jumlah peserta sebelum melanjutkan pemesanan.
                </p>

            </aside>

        </div>

    </main>


    <!-- FOOTER -->
    <footer class="mt-16 bg-[#14566A] px-6 py-10 text-white">

        <div class="mx-auto grid max-w-7xl gap-8 md:grid-cols-3">

            <div>
                <img src="{{ Storage::disk('s3')->url('logo-altera.png') }}"
                     alt="ALTERA"
                     class="mb-4 h-12 w-auto object-contain">

                <p class="max-w-sm text-sm leading-6 text-white/70">
                    Platform terpadu untuk menemukan dan menikmati
                    berbagai pengalaman wisata alam serta petualangan
                    luar ruang yang ada di Indonesia.
                </p>
            </div>

            <div>
                <h3 class="font-semibold">Navigasi</h3>

                <div class="mt-4 flex flex-col gap-3 text-sm text-white/70">
                    <a href="{{ url('/') }}" class="hover:text-white">Beranda</a>
                    <a href="{{ url('/#kegiatan') }}" class="hover:text-white">Katalog Wisata</a>
                    <a href="{{ url('/#tentang') }}" class="hover:text-white">Tentang Kami</a>
                </div>
            </div>

            <div>
                <h3 class="font-semibold">Hubungi Kami</h3>

                <p class="mt-4 text-sm text-white/70">
                    Informasi kegiatan wisata dan pemesanan dapat
                    diperoleh melalui kontak mitra wisata.
                </p>
            </div>

        </div>

        <div class="mx-auto mt-8 max-w-7xl border-t border-white/20 pt-5 text-center text-xs text-white/50">
            © {{ date('Y') }} ALTERA. All rights reserved.
        </div>

    </footer>


    <!-- JAVASCRIPT -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // Mengambil elemen dari halaman
            const formPemesanan = document.getElementById('formPemesanan');

            const hargaKegiatan = Number(formPemesanan.dataset.harga);

            const pilihanJadwal = document.getElementById('id_jadwal');
            const infoKuota = document.getElementById('infoKuota');

            const jumlahPeserta = document.getElementById('jumlahPeserta');
            const rincianHarga = document.getElementById('rincianHarga');
            const totalHarga = document.getElementById('totalHarga');

            const tombolKurang = document.getElementById('kurangiPeserta');
            const tombolTambah = document.getElementById('tambahPeserta');
            const tombolPesan = document.getElementById('tombolPesan');

            // Nilai awal
            let jumlah = 1;
            let kuotaMaksimal = 0;

            // Format harga ke Rupiah
            function formatRupiah(angka) {
                return 'Rp' + angka.toLocaleString('id-ID');
            }

            // Memperbarui tampilan jumlah dan harga
            function updateTampilan() {

                const total = hargaKegiatan * jumlah;

                jumlahPeserta.textContent = jumlah + ' Peserta';

                rincianHarga.textContent =
                    jumlah + ' × ' + formatRupiah(hargaKegiatan);

                totalHarga.textContent = formatRupiah(total);

                tombolKurang.disabled = jumlah <= 1;

                tombolTambah.disabled =
                    kuotaMaksimal <= 0 || jumlah >= kuotaMaksimal;

                tombolPesan.disabled =
                    kuotaMaksimal <= 0 || !pilihanJadwal.value;
            }

            // Ketika pelanggan memilih jadwal
            pilihanJadwal.addEventListener('change', function () {

                const pilihan = pilihanJadwal.selectedOptions[0];

                if (!pilihan.value) {

                    kuotaMaksimal = 0;

                    infoKuota.textContent =
                        'Silakan pilih jadwal terlebih dahulu.';

                } else {

                    kuotaMaksimal = Number(pilihan.dataset.kuota);

                    infoKuota.textContent =
                        'Tersedia ' + kuotaMaksimal + ' kuota peserta.';

                    if (jumlah > kuotaMaksimal) {
                        jumlah = Math.max(1, kuotaMaksimal);
                    }
                }

                updateTampilan();
            });

            // Mengurangi jumlah peserta
            tombolKurang.addEventListener('click', function () {

                if (jumlah > 1) {
                    jumlah--;
                    updateTampilan();
                }

            });

            // Menambah jumlah peserta
            tombolTambah.addEventListener('click', function () {

                if (jumlah < kuotaMaksimal) {
                    jumlah++;
                    updateTampilan();
                }

            });

            // Memproses tombol Pesan Sekarang
            formPemesanan.addEventListener('submit', function (event) {

                event.preventDefault();

                const idJadwal = pilihanJadwal.value;

                if (!idJadwal) {
                    alert('Silakan pilih jadwal kegiatan terlebih dahulu.');
                    return;
                }

                if (jumlah > kuotaMaksimal || jumlah < 1) {
                    alert('Jumlah peserta melebihi kuota yang tersedia.');
                    return;
                }

                window.location.href =
                    '/pemesanan/' + idJadwal +
                    '?jumlah_peserta=' + jumlah;

            });

            // Tampilan awal
            updateTampilan();

        });
    </script>

</body>
</html>
