<?php

namespace App\Http\Controllers;

use App\Models\ModelJadwal;
use App\Models\ModelPelanggan;
use App\Models\ModelPemesanan;
use App\Models\ModelPeserta;
use App\Models\ModelPembayaran;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PemesananController extends Controller
{
    // Menampilkan halaman login pelanggan beserta ringkasan pilihan
    public function login(Request $request)
    {
        $urlTujuan = session('url.intended');

        if (!$urlTujuan) {
            return redirect()->route('katalog.index');
        }

        $path = parse_url($urlTujuan, PHP_URL_PATH);

        if (!preg_match('#/pemesanan/(\d+)#', $path, $matches)) {
            return redirect()->route('katalog.index');
        }

        $id_jadwal = (int) $matches[1];

        parse_str(parse_url($urlTujuan, PHP_URL_QUERY) ?? '', $query);

        $jumlahPeserta = (int) ($query['jumlah_peserta'] ?? 1);

        $jadwalTerpilih = ModelJadwal::with('kegiatan')
            ->findOrFail($id_jadwal);

        $detail = $jadwalTerpilih->kegiatan;

        if (
            !$detail ||
            $detail->status_kegiatan !== 'aktif' ||
            $jumlahPeserta < 1 ||
            $jumlahPeserta > $jadwalTerpilih->kuota
        ) {
            return redirect()
                ->route('katalog.index')
                ->with('error', 'Pilihan jadwal atau jumlah peserta tidak valid.');
        }

        return view('Pelanggan.login', compact(
            'detail',
            'jadwalTerpilih',
            'jumlahPeserta'
        ));
    }

    // Menampilkan formulir pemesanan
    public function create(Request $request, int $id_jadwal)
    {
        $jadwal = ModelJadwal::with('kegiatan')
            ->findOrFail($id_jadwal);

        if (
            !$jadwal->kegiatan ||
            $jadwal->kegiatan->status_kegiatan !== 'aktif'
        ) {
            abort(404);
        }

        $jumlahPeserta = (int) $request->query('jumlah_peserta', 1);

        if (
            $jumlahPeserta < 1 ||
            $jumlahPeserta > $jadwal->kuota
        ) {
            return redirect()
                ->route('kegiatan.detail', [
                    'id_kegiatan' => $jadwal->id_kegiatan
                ])
                ->with('error', 'Jumlah peserta melebihi kuota tersedia.');
        }

        return view('pelanggan.pemesanan.create', compact(
            'jadwal',
            'jumlahPeserta'
        ));
    }

    // Memproses dan menyimpan pemesanan
    public function store(
        Request $request,
        int $id_jadwal,
        MidtransService $midtrans
    ) {
        $data = $request->validate([
            'nama_pelanggan' => 'required|string|max:100',
            'no_telepon' => ['required', 'regex:/^[0-9]{10,15}$/'],
            'ukuran_sepatu_pemesan' => 'required|numeric|min:20|max:35',

            'peserta' => 'nullable|array',
            'peserta.*.nama_peserta' => 'required|string|max:100',
            'peserta.*.ukuran_sepatu' => 'required|numeric|min:20|max:35',
        ]);

        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Simpan data pemesanan ke database
        $hasil = DB::transaction(function () use ($data, $id_jadwal, $user) {

            $jadwal = ModelJadwal::with('kegiatan')
                ->lockForUpdate()
                ->findOrFail($id_jadwal);

            if (
                !$jadwal->kegiatan ||
                $jadwal->kegiatan->status_kegiatan !== 'aktif'
            ) {
                abort(404);
            }

            $pesertaTambahan = $data['peserta'] ?? [];
            $jumlahPeserta = count($pesertaTambahan) + 1;

            if ($jumlahPeserta > $jadwal->kuota) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'peserta' => 'Jumlah peserta melebihi kuota yang tersedia.'
                ]);
            }

            // Harga dihitung dari database, bukan dari input browser
            $harga = (int) $jadwal->kegiatan->harga;
            $totalHarga = $harga * $jumlahPeserta;

            // Simpan atau perbarui data pelanggan berdasarkan email Google
            $pelanggan = ModelPelanggan::updateOrCreate(
                ['email' => $user->email],
                [
                    'nama_pelanggan' => $data['nama_pelanggan'],
                    'no_telepon' => $data['no_telepon'],
                ]
            );

            // Simpan pemesanan
            $pemesanan = ModelPemesanan::create([
                'id_pelanggan' => $pelanggan->id_pelanggan,
                'id_jadwal' => $jadwal->id_jadwal,
                'jumlah_peserta' => $jumlahPeserta,
                'total_harga' => $totalHarga,
                'status_pemesanan' => 'menunggu_pembayaran',
            ]);

            // Simpan pemesan sebagai peserta pertama
            ModelPeserta::create([
                'id_pemesanan' => $pemesanan->id_pemesanan,
                'nama_peserta' => $data['nama_pelanggan'],
                'ukuran_sepatu' => $data['ukuran_sepatu_pemesan'],
            ]);

            // Simpan peserta tambahan
            foreach ($pesertaTambahan as $peserta) {
                ModelPeserta::create([
                    'id_pemesanan' => $pemesanan->id_pemesanan,
                    'nama_peserta' => $peserta['nama_peserta'],
                    'ukuran_sepatu' => $peserta['ukuran_sepatu'],
                ]);
            }

            // Simpan data pembayaran awal
            $pembayaran = ModelPembayaran::create([
                'id_pemesanan' => $pemesanan->id_pemesanan,
                'metode_bayar' => 'Midtrans Snap',
                'jumlah_bayar' => $totalHarga,
                'status_bayar' => 'proses',
                'tanggal_bayar' => null,
            ]);

            return [
                'pemesanan' => $pemesanan,
                'pembayaran' => $pembayaran,
                'jadwal' => $jadwal,
                'pelanggan' => $pelanggan,
            ];
        });

        // Membuat transaksi Midtrans setelah data tersimpan
        $orderId = 'ALTERA-' . $hasil['pemesanan']->id_pemesanan;

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $hasil['pemesanan']->total_harga,
            ],
            'customer_details' => [
                'first_name' => $hasil['pelanggan']->nama_pelanggan,
                'email' => $user->email,
                'phone' => $hasil['pelanggan']->no_telepon,
            ],
            'item_details' => [
                [
                    'id' => (string) $hasil['jadwal']->id_kegiatan,
                    'price' => (int) $hasil['jadwal']->kegiatan->harga,
                    'quantity' => $hasil['pemesanan']->jumlah_peserta,
                    'name' => $hasil['jadwal']->kegiatan->nama_kegiatan,
                ],
            ],
        ];

        $transaksi = $midtrans->createTransaction($params);

        return view('Pelanggan.pemesanan.pembayaran', [
            'snapToken' => $transaksi->token,
            'clientKey' => config('midtrans.client_key'),
            'pemesanan' => $hasil['pemesanan'],
        ]);
    }
}
