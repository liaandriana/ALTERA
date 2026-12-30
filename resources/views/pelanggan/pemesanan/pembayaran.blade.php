
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pembayaran | ALTERA</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Midtrans Snap Sandbox -->
    <script
        src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ $clientKey }}">
    </script>
</head>

<body
    class="min-h-screen bg-[#f7faf8] text-[#29332e]"
    data-snap-token="{{ $snapToken }}"
    data-status-url="{{ route('pemesanan.status', $pemesanan->id_pemesanan) }}"
    data-sudah-dibayar="{{ $pemesanan->status_pemesanan === 'dibayar' ? '1' : '0' }}">

    @php
        $sudahDibayar = $pemesanan->status_pemesanan === 'dibayar';

        $namaPelanggan = $pemesanan->pelanggan->nama_pelanggan ?? '-';
        $namaKegiatan = $pemesanan->jadwal->kegiatan->nama_kegiatan ?? '-';

        $tanggalJadwal = \Carbon\Carbon::parse(
            $pemesanan->jadwal->tanggal
        )->translatedFormat('d M Y');

        $jamJadwal = substr($pemesanan->jadwal->jam, 0, 5);

        $pesanWhatsapp =
            "Halo Mitra ALTERA, saya ingin mengonfirmasi pemesanan kegiatan wisata.\n\n" .
            "Kode Pemesanan: ALTERA-" . $pemesanan->id_pemesanan . "\n" .
            "Nama Pemesan: " . $namaPelanggan . "\n" .
            "Kegiatan: " . $namaKegiatan . "\n" .
            "Jadwal: " . $tanggalJadwal . " - " . $jamJadwal . " WIB\n" .
            "Jumlah Peserta: " . $pemesanan->jumlah_peserta . " orang\n" .
            "Total Pembayaran: Rp" . number_format($pemesanan->total_harga, 0, ',', '.') . "\n" .
            "Status Pembayaran: Berhasil\n\n" .
            "Mohon konfirmasi pemesanan saya dan bantu masukkan peserta ke grup WhatsApp open trip. Terima kasih.";

        $linkWhatsapp = 'https://wa.me/6281228393015?text=' . rawurlencode($pesanWhatsapp);
    @endphp

    <!-- HEADER -->
    <header class="bg-white border-b border-gray-200">
        <div class="max-w-5xl mx-auto px-5 h-16 flex items-center justify-between">

            <img
                src="{{ Storage::disk('s3')->url('logo-altera.png') }}"
                alt="Logo ALTERA"
                class="h-10 w-auto object-contain">

            <span class="text-xs text-gray-500">
                Pembayaran Aman
            </span>

        </div>
    </header>

    <main class="max-w-2xl mx-auto px-5 py-12">

        <!-- PROGRESS PEMESANAN -->
        <div class="mb-6 rounded-xl border border-gray-200 bg-white px-5 py-5 shadow-sm">

            <div class="flex items-center justify-between gap-2">

                <!-- DATA PEMESAN -->
                <div class="flex items-center gap-2 min-w-0">

                    <div class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#EAF5F0] text-[#286b55]">
                        ✓
                    </div>

                    <div class="min-w-0">
                        <p class="text-xs font-semibold text-gray-800">
                            Data Pemesan
                        </p>

                        <p class="text-[10px] text-gray-500">
                            Selesai
                        </p>
                    </div>

                </div>

                <!-- GARIS 1 -->
                <div
                    id="garisProgress1"
                    class="h-0.5 flex-1 min-w-3 {{ $sudahDibayar ? 'bg-[#286b55]' : 'bg-gray-200' }}">
                </div>

                <!-- PEMBAYARAN -->
                <div class="flex items-center gap-2 min-w-0">

                    <div
                        id="ikonPembayaran"
                        class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full
                        {{ $sudahDibayar ? 'bg-[#EAF5F0] text-[#286b55]' : 'bg-[#286b55] text-white' }}">

                        {{ $sudahDibayar ? '✓' : '2' }}

                    </div>

                    <div class="min-w-0">
                        <p class="text-xs font-semibold text-gray-800">
                            Pembayaran
                        </p>

                        <p id="teksPembayaran" class="text-[10px] text-gray-500">
                            {{ $sudahDibayar ? 'Terverifikasi' : 'Menunggu' }}
                        </p>
                    </div>

                </div>

                <!-- GARIS 2 -->
                <div
                    id="garisProgress2"
                    class="h-0.5 flex-1 min-w-3 {{ $sudahDibayar ? 'bg-[#286b55]' : 'bg-gray-200' }}">
                </div>

                <!-- SELESAI -->
                <div class="flex items-center gap-2 min-w-0">

                    <div
                        id="ikonSelesai"
                        class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full
                        {{ $sudahDibayar ? 'bg-[#286b55] text-white' : 'bg-gray-200 text-gray-500' }}">

                        {{ $sudahDibayar ? '✓' : '3' }}

                    </div>

                    <div class="min-w-0">
                        <p class="text-xs font-semibold text-gray-800">
                            Selesai
                        </p>

                        <p class="text-[10px] text-gray-500">
                            Konfirmasi mitra
                        </p>
                    </div>

                </div>

            </div>
        </div>

        <!-- KARTU PEMBAYARAN -->
        <div class="bg-white border border-gray-200 rounded-xl p-6 md:p-8 shadow-sm">

            <!-- JUDUL -->
            <div class="text-center mb-7">

                <div class="w-14 h-14 rounded-full bg-[#eaf5f0] text-[#286b55] flex items-center justify-center mx-auto mb-4">
                    <span class="text-2xl font-bold">✓</span>
                </div>

                <h1 class="text-2xl font-bold text-gray-800">
                    Pemesanan Berhasil Dibuat
                </h1>

                <p class="text-sm text-gray-500 mt-2">
                    Silakan lanjutkan pembayaran untuk menyelesaikan pemesanan kegiatan.
                </p>

            </div>

            <!-- RINGKASAN PEMESANAN -->
            <div class="bg-[#f7faf8] rounded-lg p-5 space-y-4">

                <div class="flex justify-between gap-3 text-sm">
                    <span class="text-gray-500">Kode Pemesanan</span>

                    <span class="font-semibold">
                        ALTERA-{{ $pemesanan->id_pemesanan }}
                    </span>
                </div>

                <div class="flex justify-between gap-3 text-sm">
                    <span class="text-gray-500">Jumlah Peserta</span>

                    <span class="font-semibold">
                        {{ $pemesanan->jumlah_peserta }} orang
                    </span>
                </div>

                <div class="flex justify-between gap-3 text-sm">
                    <span class="text-gray-500">Status Pemesanan</span>

                    <span
                        id="statusPemesanan"
                        class="font-semibold {{ $sudahDibayar ? 'text-green-600' : 'text-orange-600' }}">

                        {{ $sudahDibayar ? 'Dibayar' : 'Menunggu Pembayaran' }}

                    </span>
                </div>

                <div class="border-t border-gray-200 pt-4 flex justify-between items-center gap-3">

                    <span class="text-sm text-gray-600">
                        Total Pembayaran
                    </span>

                    <span class="text-xl font-bold text-[#286b55]">
                        Rp{{ number_format($pemesanan->total_harga, 0, ',', '.') }}
                    </span>

                </div>

            </div>

            <!-- TOMBOL PEMBAYARAN -->
            <div class="mt-6">

                <button
                    type="button"
                    id="tombolBayar"
                    {{ $sudahDibayar ? 'disabled' : '' }}
                    class="w-full bg-[#286b55] hover:bg-[#205541] disabled:opacity-50 disabled:cursor-not-allowed text-white font-semibold text-sm py-3.5 rounded-lg transition">

                    {{ $sudahDibayar ? 'Pembayaran Berhasil' : 'Bayar Sekarang' }}

                </button>

                <p
                    id="statusPembayaran"
                    class="text-sm text-center text-gray-500 mt-4">

                    {{ $sudahDibayar
                        ? 'Pembayaran telah berhasil dikonfirmasi.'
                        : 'Klik tombol di atas untuk membuka halaman pembayaran Midtrans.' }}

                </p>

            </div>

            <!-- KONFIRMASI PEMESANAN MELALUI WHATSAPP -->
            <div
                id="bagianKonfirmasiWhatsapp"
                class="{{ $sudahDibayar ? '' : 'hidden' }} mt-6">

                <div class="rounded-lg border border-green-200 bg-green-50 p-4">

                    <h3 class="text-sm font-semibold text-[#286b55]">
                        Pembayaran Berhasil!
                    </h3>

                    <p class="mt-1 text-xs leading-5 text-gray-600">
                        Silakan konfirmasi pemesanan kepada mitra melalui WhatsApp
                        agar kamu dapat dimasukkan ke grup WhatsApp open trip.
                    </p>

                    <a
                        href="{{ $linkWhatsapp }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="mt-4 flex w-full items-center justify-center gap-2 rounded-lg bg-[#25D366] px-4 py-3 text-sm font-semibold text-white transition hover:bg-[#1DA851]">

                        <span>Konfirmasi Pemesanan melalui WhatsApp</span>

                    </a>

                    <p class="mt-3 text-center text-xs text-gray-500">
                        Nomor tujuan: 6281228393015
                    </p>

                </div>

            </div>

            <!-- INFORMASI -->
            <div class="mt-6 border-t border-gray-100 pt-5">

                <p class="text-xs text-gray-500 leading-relaxed text-center">
                    Pastikan pembayaran diselesaikan sebelum batas waktu yang ditentukan oleh Midtrans.
                    Status pemesanan akan diperbarui setelah sistem menerima konfirmasi pembayaran.
                </p>

            </div>

        </div>

        <!-- KEMBALI -->
        <div class="text-center mt-6">

            <a
                href="{{ route('katalog.index') }}"
                class="text-sm text-gray-500 hover:text-[#286b55]">

                Kembali ke Katalog

            </a>

        </div>

    </main>

    <!-- FOOTER -->
    <footer class="mt-8 bg-white border-t border-gray-200">

        <div class="max-w-5xl mx-auto px-5 py-5 text-center text-xs text-gray-500">
            © 2026 ALTERA. Seluruh hak cipta dilindungi.
        </div>

    </footer>

    <!-- JAVASCRIPT MIDTRANS DAN PEMANTAUAN STATUS -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const tombolBayar = document.getElementById('tombolBayar');
            const statusPembayaran = document.getElementById('statusPembayaran');
            const statusPemesanan = document.getElementById('statusPemesanan');

            const ikonPembayaran = document.getElementById('ikonPembayaran');
            const ikonSelesai = document.getElementById('ikonSelesai');

            const teksPembayaran = document.getElementById('teksPembayaran');

            const garisProgress1 = document.getElementById('garisProgress1');
            const garisProgress2 = document.getElementById('garisProgress2');

            const bagianKonfirmasiWhatsapp =
                document.getElementById('bagianKonfirmasiWhatsapp');

            const snapToken = document.body.dataset.snapToken;
            const urlStatus = document.body.dataset.statusUrl;

            let sudahDibayar = document.body.dataset.sudahDibayar === '1';

            let sedangMemeriksa = false;

            // TAMPILKAN STATUS PEMBAYARAN BERHASIL
            function tampilkanPembayaranBerhasil() {

                if (sudahDibayar) {
                    return;
                }

                sudahDibayar = true;

                statusPemesanan.textContent = 'Dibayar';

                statusPemesanan.classList.remove('text-orange-600');
                statusPemesanan.classList.add('text-green-600');

                ikonPembayaran.textContent = '✓';

                ikonPembayaran.classList.remove(
                    'bg-[#286b55]',
                    'text-white'
                );

                ikonPembayaran.classList.add(
                    'bg-[#EAF5F0]',
                    'text-[#286b55]'
                );

                teksPembayaran.textContent = 'Terverifikasi';

                garisProgress1.classList.remove('bg-gray-200');
                garisProgress1.classList.add('bg-[#286b55]');

                garisProgress2.classList.remove('bg-gray-200');
                garisProgress2.classList.add('bg-[#286b55]');

                ikonSelesai.textContent = '✓';

                ikonSelesai.classList.remove(
                    'bg-gray-200',
                    'text-gray-500'
                );

                ikonSelesai.classList.add(
                    'bg-[#286b55]',
                    'text-white'
                );

                statusPembayaran.textContent =
                    'Pembayaran telah berhasil dikonfirmasi.';

                statusPembayaran.classList.remove('text-gray-500');
                statusPembayaran.classList.add('text-green-700');

                tombolBayar.disabled = true;
                tombolBayar.textContent = 'Pembayaran Berhasil';

                // TAMPILKAN TOMBOL WHATSAPP
                bagianKonfirmasiWhatsapp.classList.remove('hidden');
            }

            // MEMERIKSA STATUS TERBARU DARI DATABASE
            async function periksaStatusPemesanan() {

                if (sedangMemeriksa || sudahDibayar) {
                    return;
                }

                sedangMemeriksa = true;

                try {

                    const response = await fetch(urlStatus, {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json'
                        }
                    });

                    if (!response.ok) {
                        return;
                    }

                    const data = await response.json();

                    if (data.status === 'dibayar') {
                        tampilkanPembayaranBerhasil();
                    }

                } catch (error) {

                    console.error(
                        'Gagal memeriksa status pemesanan:',
                        error
                    );

                } finally {

                    sedangMemeriksa = false;

                }
            }

            // JIKA STATUS AWAL SUDAH DIBAYAR
            if (sudahDibayar) {
                bagianKonfirmasiWhatsapp.classList.remove('hidden');
                tombolBayar.disabled = true;
                tombolBayar.textContent = 'Pembayaran Berhasil';
            }

            // PERIKSA STATUS SAAT HALAMAN DIBUKA
            periksaStatusPemesanan();

            // PERIKSA STATUS SETIAP 5 DETIK
            const intervalStatus = setInterval(function () {

                if (sudahDibayar) {
                    clearInterval(intervalStatus);
                    return;
                }

                periksaStatusPemesanan();

            }, 5000);

            // TOMBOL PEMBAYARAN MIDTRANS
            tombolBayar.addEventListener('click', function () {

                if (sudahDibayar) {
                    return;
                }

                if (!snapToken || !window.snap) {

                    statusPembayaran.textContent =
                        'Layanan pembayaran belum berhasil dimuat. Silakan muat ulang halaman.';

                    statusPembayaran.classList.remove('text-gray-500');
                    statusPembayaran.classList.add('text-red-600');

                    return;
                }

                tombolBayar.disabled = true;
                tombolBayar.textContent = 'Membuka Pembayaran...';

                window.snap.pay(snapToken, {

                    onSuccess: function () {

                        statusPembayaran.textContent =
                            'Pembayaran berhasil diproses. Menunggu konfirmasi sistem.';

                        statusPembayaran.classList.remove('text-gray-500');
                        statusPembayaran.classList.add('text-green-700');

                        tombolBayar.textContent = 'Menunggu Konfirmasi';

                        periksaStatusPemesanan();

                    },

                    onPending: function () {

                        statusPembayaran.textContent =
                            'Pembayaran masih menunggu penyelesaian.';

                        tombolBayar.disabled = false;
                        tombolBayar.textContent = 'Lanjutkan Pembayaran';

                    },

                    onError: function () {

                        statusPembayaran.textContent =
                            'Pembayaran mengalami kendala. Silakan coba kembali.';

                        tombolBayar.disabled = false;
                        tombolBayar.textContent = 'Coba Bayar Lagi';

                    },

                    onClose: function () {

                        statusPembayaran.textContent =
                            'Halaman pembayaran ditutup. Pemesanan masih menunggu pembayaran.';

                        tombolBayar.disabled = false;
                        tombolBayar.textContent = 'Bayar Sekarang';

                    }

                });

            });

        });
    </script>

</body>
</html>
