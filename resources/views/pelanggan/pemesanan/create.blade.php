
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pemesanan | ALTERA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#f7faf8] text-[#29332e]">

    @php
        $jumlahTambahanAwal = max(0, $jumlahPeserta - 1);
        $maksimalTambahan = max(0, (int) $jadwal->kuota - 1);
        $harga = (int) $jadwal->kegiatan->harga;
    @endphp

    <!-- HEADER -->
    <header class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-5 md:px-8 h-16 flex items-center justify-between">

            <img src="{{ Storage::disk('s3')->url('logo-altera.png') }}"
            alt="Logo ALTERA"
            class="h-10 w-auto object-contain">

            <div class="flex items-center gap-4">

                <div class="hidden sm:flex items-center gap-2 bg-[#eaf5f0] text-[#286b55] rounded-full px-3 py-2 text-xs">
                    {{ auth()->user()->email }}
                </div>

                <a href="{{ route('kegiatan.detail', ['id_kegiatan' => $jadwal->id_kegiatan]) }}"
                   class="text-sm text-gray-500 hover:text-[#286b55]">
                    ← Ubah Jadwal
                </a>

            </div>
        </div>
    </header>

    <!-- MAIN -->
    <main class="max-w-7xl mx-auto px-5 md:px-8 py-8 md:py-10">
       <!-- PROGRESS PEMESANAN -->
        <div class="mb-8 rounded-xl border border-gray-200 bg-white px-5 py-5 shadow-sm sm:px-6">

            <div class="flex items-center justify-between gap-2 sm:gap-3">

                <!-- TAHAP 1: DATA PEMESAN (AKTIF) -->
                <div class="flex min-w-0 shrink-0 items-center gap-2 sm:gap-3">

                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#286b55] text-sm font-semibold text-white">
                        1
                    </div>

                    <div class="min-w-0">
                        <h3 class="whitespace-nowrap text-xs font-semibold text-[#174D59] sm:text-sm">
                            Data Pemesan
                        </h3>

                        <p class="mt-0.5 whitespace-nowrap text-[10px] text-gray-500 sm:text-xs">
                            Pilih jadwal & peserta
                        </p>
                    </div>

                </div>


                <!-- GARIS PENGHUBUNG 1 -->
                <div class="h-px min-w-3 flex-1 bg-gray-300"></div>


                <!-- TAHAP 2: PEMBAYARAN -->
                <div class="flex min-w-0 shrink-0 items-center gap-2 sm:gap-3">

                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gray-200 text-sm font-semibold text-gray-500">
                        2
                    </div>

                    <div class="min-w-0">
                        <h3 class="whitespace-nowrap text-xs font-medium text-gray-600 sm:text-sm">
                            Pembayaran
                        </h3>

                        <p class="mt-0.5 whitespace-nowrap text-[10px] text-gray-400 sm:text-xs">
                            Menunggu
                        </p>
                    </div>

                </div>


                <!-- GARIS PENGHUBUNG 2 -->
                <div class="h-px min-w-3 flex-1 bg-gray-300"></div>


                <!-- TAHAP 3: SELESAI -->
                <div class="flex min-w-0 shrink-0 items-center gap-2 sm:gap-3">

                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gray-200 text-sm font-semibold text-gray-500">
                        3
                    </div>

                    <div class="min-w-0">
                        <h3 class="whitespace-nowrap text-xs font-medium text-gray-600 sm:text-sm">
                            Selesai
                        </h3>

                        <p class="mt-0.5 whitespace-nowrap text-[10px] text-gray-400 sm:text-xs">
                            Konfirmasi mitra
                        </p>
                    </div>

                </div>

            </div>

        </div>



        <!-- JUDUL -->
        <div class="mb-7">
           <h1 class="text-2xl font-bold text-gray-800 mt-6">
                Formulir Pemesanan
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Lengkapi data pemesan dan informasi peserta sebelum melanjutkan ke pembayaran.
            </p>
        </div>

        <!-- CONTENT -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

            <!-- KOLOM KIRI: FORMULIR -->
            <div class="lg:col-span-2 min-w-0">

                <form id="formPemesanan"
                    action="{{ route('pemesanan.store', ['id_jadwal' => $jadwal->id_jadwal]) }}"
                    method="POST"
                    data-maksimal-tambahan="{{ $maksimalTambahan }}"
                    data-harga="{{ $harga }}">

                    @csrf

                    <!-- BAGIAN A -->
                    <section class="bg-white border border-gray-200 rounded-xl p-5 md:p-6 shadow-sm">

                        <div class="flex items-center justify-between gap-3 mb-5">
                            <div>
                                <h2 class="text-lg font-semibold mt-1">
                                    Informasi Kegiatan
                                </h2>
                            </div>

                            <span class="bg-[#eaf5f0] text-[#286b55] px-3 py-1.5 rounded-full text-[10px] md:text-xs whitespace-nowrap">
                                Sisa kuota:
                                <span id="sisaKuota">
                                    {{ $jadwal->kuota - $jumlahPeserta }}
                                </span>
                                orang
                            </span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">

                            <div class="bg-[#f7faf8] border border-gray-200 rounded-lg p-4">
                                <p class="text-[10px] text-gray-500 mb-2">
                                    Nama kegiatan
                                </p>
                                <p class="text-sm font-semibold">
                                    {{ $jadwal->kegiatan->nama_kegiatan }}
                                </p>
                            </div>

                            <div class="bg-[#f7faf8] border border-gray-200 rounded-lg p-4">
                                <p class="text-[10px] text-gray-500 mb-2">
                                    Tanggal & waktu jadwal
                                </p>
                                <p class="text-sm font-semibold">
                                    {{ \Carbon\Carbon::parse($jadwal->tanggal)->translatedFormat('d M Y') }}
                                    •
                                    {{ \Carbon\Carbon::parse($jadwal->jam)->format('H:i') }} WIB
                                </p>
                            </div>

                            <div class="bg-[#f7faf8] border border-gray-200 rounded-lg p-4">
                                <p class="text-[10px] text-gray-500 mb-2">
                                    Harga kegiatan
                                </p>
                                <p class="text-sm font-semibold text-[#286b55]">
                                    Rp{{ number_format($harga, 0, ',', '.') }} / orang
                                </p>
                            </div>

                        </div>
                    </section>

                    <!-- BAGIAN B -->
                    <section class="bg-white border border-gray-200 rounded-xl p-5 md:p-6 shadow-sm mt-5">

                        <div class="mb-5">
                            <h2 class="text-lg font-semibold mt-1">
                                Data Pemesan
                            </h2>
                            <p class="text-xs text-gray-500 mt-1">
                                Data pemesan wajib diisi dan terhitung sebagai peserta pertama.
                            </p>
                        </div>

                        <div class="inline-flex items-center gap-2 bg-[#eaf5f0] text-[#286b55] px-3 py-1.5 rounded-full text-[10px] mb-5">
                            Akun Google: {{ auth()->user()->email }}
                        </div>

                        <div class="border-t border-gray-100 pt-5 grid grid-cols-1 sm:grid-cols-3 gap-4">

                            <div>
                                <label class="block text-xs font-semibold mb-2">
                                    Nama Pemesan
                                </label>
                                <input
                                    type="text"
                                    name="nama_pelanggan"
                                    value="{{ auth()->user()->name }}"
                                    required
                                    maxlength="100"
                                    class="w-full border border-gray-200 rounded-lg px-3 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#286b55]"
                                    placeholder="Nama lengkap">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold mb-2">
                                    Nomor Telepon / WhatsApp
                                </label>
                                <input
                                    type="tel"
                                    name="no_telepon"
                                    required
                                    maxlength="15"
                                    pattern="[0-9]{10,15}"
                                    class="w-full border border-gray-200 rounded-lg px-3 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#286b55]"
                                    placeholder="081234567890">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold mb-2">
                                    Ukuran Sepatu (cm)
                                </label>
                                <input
                                    type="number"
                                    name="ukuran_sepatu_pemesan"
                                    min="20"
                                    max="35"
                                    step="0.5"
                                    required
                                    class="w-full border border-gray-200 rounded-lg px-3 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#286b55]"
                                    placeholder="Contoh: 26">
                            </div>

                        </div>
                    </section>

                    <!-- BAGIAN C -->
                    <section class="bg-white border border-gray-200 rounded-xl p-5 md:p-6 shadow-sm mt-5">

                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">

                            <div>
                                <h2 class="text-lg font-semibold mt-1">
                                    Peserta Tambahan
                                </h2>
                                <p class="text-xs text-gray-500 mt-1">
                                    Masukkan 0 jika hanya pemesan yang mengikuti kegiatan.
                                </p>
                            </div>

                            <div class="flex items-center justify-between sm:justify-end gap-3">
                                <span class="text-xs font-semibold">
                                    Jumlah peserta tambahan
                                </span>

                                <div class="flex items-center border border-gray-200 rounded-lg p-1 gap-3">

                                    <button
                                        type="button"
                                        id="kurangiPeserta"
                                        class="w-8 h-8 rounded-md border border-gray-200 hover:bg-gray-100 disabled:opacity-40">
                                        −
                                    </button>

                                    <span id="jumlahTambahan"
                                          class="text-sm font-semibold w-4 text-center">
                                        {{ $jumlahTambahanAwal }}
                                    </span>

                                    <button
                                        type="button"
                                        id="tambahPeserta"
                                        class="w-8 h-8 rounded-md border border-gray-200 hover:bg-gray-100 disabled:opacity-40">
                                        +
                                    </button>

                                </div>
                            </div>
                        </div>

                        <div class="border-t border-gray-100 pt-5">

                            <div id="daftarPeserta" class="space-y-4"></div>

                            <p id="pesanPesertaKosong"
                               class="text-xs text-gray-400 text-center py-5 hidden">
                                Tidak ada peserta tambahan.
                            </p>

                        </div>
                    </section>

                </form>
            </div>

            <!-- KOLOM KANAN: RINGKASAN PESANAN -->
            <aside class="lg:col-span-1 w-full min-w-0 bg-white border border-gray-200 rounded-xl overflow-hidden shadow-sm lg:sticky lg:top-6">

                <!-- FOTO KEGIATAN -->
                <div class="h-40 bg-[#eaf5f0] overflow-hidden">
                    <img
                        src="{{ Storage::disk('s3')->url($jadwal->kegiatan->gambar) }}"
                        alt="{{ $jadwal->kegiatan->nama_kegiatan }}"
                        class="w-full h-full object-cover">
                </div>

                <div class="p-5">

                    <p class="text-[10px] text-[#286b55] font-medium">
                        Ringkasan Pesanan
                    </p>

                    <h2 class="font-semibold text-base mt-1">
                        {{ $jadwal->kegiatan->nama_kegiatan }}
                    </h2>

                    <div class="border-t border-gray-100 my-4"></div>

                    <div class="space-y-3 text-xs">

                        <div class="flex justify-between gap-3">
                            <span class="text-gray-500">Jadwal</span>
                            <span class="font-medium text-right">
                                {{ \Carbon\Carbon::parse($jadwal->tanggal)->translatedFormat('d M Y') }}
                                •
                                {{ \Carbon\Carbon::parse($jadwal->jam)->format('H:i') }} WIB
                            </span>
                        </div>

                        <div class="flex justify-between">
                            <span class="text-gray-500">Jumlah peserta</span>
                            <span id="ringkasanPeserta" class="font-medium">
                                {{ $jumlahPeserta }} Peserta
                            </span>
                        </div>

                        <div class="flex justify-between gap-3">
                            <span class="text-gray-500">Rincian harga</span>
                            <span id="rincianHarga" class="font-medium text-right">
                                {{ $jumlahPeserta }} x Rp{{ number_format($harga, 0, ',', '.') }}
                            </span>
                        </div>

                    </div>

                    <div class="bg-[#eaf5f0] rounded-lg p-3 mt-5 flex justify-between items-center gap-2">
                        <span class="text-[10px] text-[#286b55]">
                            Estimasi Total Bayar
                        </span>

                        <span id="totalHarga"
                              class="text-base font-bold text-[#286b55] whitespace-nowrap">
                            Rp{{ number_format($harga * $jumlahPeserta, 0, ',', '.') }}
                        </span>
                    </div>

                    
                <!-- TOMBOL LANJUT PEMBAYARAN -->
                <button
                type="submit"
                form="formPemesanan"
                id="tombolLanjut"
                style="display: block; width: 100%; background-color: #286b55; color: white; padding: 13px; border-radius: 9px; font-size: 12px; font-weight: 600; margin-top: 16px; cursor: pointer;">
                    Lanjut ke Pembayaran
                </button>

                <!-- TOMBOL KEMBALI -->
                <a href="{{ route('kegiatan.detail', ['id_kegiatan' => $jadwal->id_kegiatan]) }}"
                class="block text-center w-full mt-2 border border-gray-300 hover:bg-gray-50 text-gray-700 text-xs font-medium py-3 rounded-lg transition">
                    Kembali
                </a>


                </div>
            </aside>

        </div>
    </main>

    <!-- FOOTER -->
    <footer class="bg-white border-t border-gray-200 mt-8">
        <div class="max-w-7xl mx-auto px-5 md:px-8 py-5 flex flex-col sm:flex-row justify-between gap-2 text-[10px] text-gray-500">
            <span>© 2026 ALTERA. Seluruh hak cipta dilindungi.</span>
            <span>Butuh bantuan? Hubungi kami.</span>
        </div>
    </footer>

    <!-- JAVASCRIPT -->
    <script>
    document.addEventListener('DOMContentLoaded', function () {

        const form = document.getElementById('formPemesanan');

        // Mengambil nilai dari atribut HTML
        const maksimalTambahan = Number(form.dataset.maksimalTambahan);
        const harga = Number(form.dataset.harga);

        let jumlahTambahan = Number(
            document.getElementById('jumlahTambahan').textContent
        );

        const daftarPeserta = document.getElementById('daftarPeserta');
        const jumlahTampilan = document.getElementById('jumlahTambahan');
        const ringkasanPeserta = document.getElementById('ringkasanPeserta');
        const rincianHarga = document.getElementById('rincianHarga');
        const totalHarga = document.getElementById('totalHarga');
        const sisaKuota = document.getElementById('sisaKuota');
        const pesanKosong = document.getElementById('pesanPesertaKosong');

        const tombolKurang = document.getElementById('kurangiPeserta');
        const tombolTambah = document.getElementById('tambahPeserta');
        const tombolLanjut = document.getElementById('tombolLanjut');

        function rupiah(angka) {
            return 'Rp' + angka.toLocaleString('id-ID');
        }

        function tampilkanPeserta() {

            daftarPeserta.innerHTML = '';

            for (let i = 1; i <= jumlahTambahan; i++) {

                const kartu = document.createElement('div');

                kartu.className = 'bg-[#f7faf8] border border-gray-200 rounded-lg p-4';

                kartu.innerHTML = `
                    <h3 class="text-xs font-semibold text-[#286b55] mb-4">
                        Peserta Tambahan ${i}
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-[1.5fr_0.7fr] gap-3">

                        <div>
                            <label class="block text-xs font-medium mb-2">
                                Nama Peserta
                            </label>

                            <input
                                type="text"
                                name="peserta[${i}][nama_peserta]"
                                required
                                maxlength="100"
                                placeholder="Masukkan nama lengkap peserta"
                                class="w-full border border-gray-200 bg-white rounded-lg px-3 py-3 text-xs focus:outline-none focus:ring-2 focus:ring-[#286b55]"
                            >
                        </div>

                        <div>
                            <label class="block text-xs font-medium mb-2">
                                Ukuran Sepatu (cm)
                            </label>

                            <input
                                type="number"
                                name="peserta[${i}][ukuran_sepatu]"
                                min="20"
                                max="35"
                                step="0.5"
                                required
                                placeholder="Contoh: 25"
                                class="w-full border border-gray-200 bg-white rounded-lg px-3 py-3 text-xs focus:outline-none focus:ring-2 focus:ring-[#286b55]"
                            >
                        </div>

                    </div>
                `;

                daftarPeserta.appendChild(kartu);
            }

            pesanKosong.classList.toggle('hidden', jumlahTambahan > 0);

            perbaruiRingkasan();
        }

        function perbaruiRingkasan() {

            const totalPeserta = jumlahTambahan + 1;
            const total = totalPeserta * harga;

            jumlahTampilan.textContent = jumlahTambahan;

            ringkasanPeserta.textContent = totalPeserta + ' Peserta';

            rincianHarga.textContent =
                totalPeserta + ' x ' + rupiah(harga);

            totalHarga.textContent = rupiah(total);

            sisaKuota.textContent =
                maksimalTambahan - jumlahTambahan;

            tombolKurang.disabled = jumlahTambahan <= 0;

            tombolTambah.disabled =
                jumlahTambahan >= maksimalTambahan;
        }

        tombolKurang.addEventListener('click', function () {

            if (jumlahTambahan > 0) {
                jumlahTambahan--;
                tampilkanPeserta();
            }

        });

        tombolTambah.addEventListener('click', function () {

            if (jumlahTambahan < maksimalTambahan) {
                jumlahTambahan++;
                tampilkanPeserta();
            }

        });

        tampilkanPeserta();

    });
    </script>

</body>
</html>
