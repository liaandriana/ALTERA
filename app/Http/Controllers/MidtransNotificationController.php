<?php

namespace App\Http\Controllers;

use App\Models\ModelPembayaran;
use App\Models\ModelPemesanan;
use App\Models\ModelJadwal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MidtransNotificationController extends Controller
{
    public function handle(Request $request)
    {
        $data = $request->all();

        // Memastikan data notifikasi tersedia
        if (
            empty($data['order_id']) ||
            empty($data['status_code']) ||
            empty($data['gross_amount']) ||
            empty($data['signature_key'])
        ) {
            return response()->json([
                'message' => 'Data notifikasi tidak lengkap.'
            ], 400);
        }

        // Verifikasi Signature Key Midtrans
        $signatureKey = config('midtrans.signature_key');

        if (empty($signatureKey)) {
            Log::error('Midtrans Signature Key belum dikonfigurasi.');

            return response()->json([
                'message' => 'Konfigurasi signature belum tersedia.'
            ], 500);
        }

        $expectedSignature = hash(
            'sha512',
            $data['order_id'] .
            $data['status_code'] .
            $data['gross_amount'] .
            $signatureKey
        );

        if (!hash_equals($expectedSignature, $data['signature_key'])) {
            Log::warning('Signature Midtrans tidak valid.');

            return response()->json([
                'message' => 'Signature tidak valid.'
            ], 403);
        }

        // Memastikan format order ID ALTERA
        if (!preg_match('/^ALTERA-(\d+)$/', $data['order_id'], $matches)) {
            return response()->json([
                'message' => 'Kode pemesanan tidak valid.'
            ], 400);
        }

        $idPemesanan = (int) $matches[1];

        try {
            DB::transaction(function () use ($data, $idPemesanan) {

                // Mengunci data pemesanan agar tidak diproses bersamaan
                $pemesanan = ModelPemesanan::where(
                    'id_pemesanan',
                    $idPemesanan
                )->lockForUpdate()->firstOrFail();

                $pembayaran = ModelPembayaran::where(
                    'id_pemesanan',
                    $idPemesanan
                )->lockForUpdate()->firstOrFail();

                // Memastikan nominal pembayaran sesuai database
                $nominalNotifikasi = (float) $data['gross_amount'];
                $nominalDatabase = (float) $pembayaran->jumlah_bayar;

                if (abs($nominalNotifikasi - $nominalDatabase) > 0.001) {
                    throw new \RuntimeException(
                        'Nominal pembayaran tidak sesuai.'
                    );
                }

                $statusTransaksi = $data['transaction_status'];
                $fraudStatus = $data['fraud_status'] ?? null;

                // Menentukan status berdasarkan notifikasi Midtrans
              $berhasil =
    in_array($statusTransaksi, ['settlement', 'capture']) &&
    (string) $data['status_code'] === '200' &&
    (
        $fraudStatus === null ||
        $fraudStatus === 'accept'
    );

                $gagal = in_array(
                    $statusTransaksi,
                    ['deny', 'cancel', 'expire', 'failure']
                );

                // Jika pembayaran berhasil
                if ($berhasil) {

                    // Kurangi kuota hanya jika sebelumnya belum berhasil
                    if ($pembayaran->status_bayar !== 'berhasil') {

                        $jadwal = ModelJadwal::where(
                            'id_jadwal',
                            $pemesanan->id_jadwal
                        )->lockForUpdate()->firstOrFail();

                        if ($jadwal->kuota < $pemesanan->jumlah_peserta) {
                            throw new \RuntimeException(
                                'Kuota tidak mencukupi untuk pemesanan ini.'
                            );
                        }

                        $jadwal->decrement(
                            'kuota',
                            $pemesanan->jumlah_peserta
                        );
                    }

                    $pembayaran->status_bayar = 'berhasil';
                    $pembayaran->tanggal_bayar =
                        $data['settlement_time'] ??
                        $data['transaction_time'] ??
                        now();

                    $pemesanan->status_pemesanan = 'dibayar';
                }

                // Jika pembayaran gagal atau kedaluwarsa
                elseif ($gagal) {

                    // Jika sebelumnya sudah dibayar lalu terjadi reversal,
                    // kuota dikembalikan.
                    if ($pembayaran->status_bayar === 'berhasil') {

                        $jadwal = ModelJadwal::where(
                            'id_jadwal',
                            $pemesanan->id_jadwal
                        )->lockForUpdate()->firstOrFail();

                        $jadwal->increment(
                            'kuota',
                            $pemesanan->jumlah_peserta
                        );
                    }

                    $pembayaran->status_bayar = 'gagal';
                    $pembayaran->tanggal_bayar = null;

                    $pemesanan->status_pemesanan = 'menunggu_pembayaran';
                }

                // Jika transaksi masih menunggu pembayaran
                elseif ($statusTransaksi === 'pending') {

                    // Jangan menurunkan status transaksi yang sudah berhasil
                    if ($pembayaran->status_bayar !== 'berhasil') {
                        $pembayaran->status_bayar = 'proses';
                        $pemesanan->status_pemesanan = 'menunggu_pembayaran';
                    }
                }

                $pembayaran->save();
                $pemesanan->save();
            });

            return response()->json([
                'message' => 'Notifikasi Midtrans berhasil diproses.'
            ], 200);

        } catch (\RuntimeException $e) {

            Log::error('Gagal memproses notifikasi Midtrans: ' . $e->getMessage());

            return response()->json([
                'message' => 'Notifikasi tidak dapat diproses.'
            ], 422);

        } catch (\Throwable $e) {

            Log::error('Kesalahan webhook Midtrans: ' . $e->getMessage());

            return response()->json([
                'message' => 'Terjadi kesalahan pada server.'
            ], 500);
        }
    }
}
