
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Pemesanan ALTERA</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            color: #333;
        }

        h2 {
            text-align: center;
            color: #087F83;
            margin-bottom: 5px;
        }

        p {
            text-align: center;
            margin-top: 0;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #999;
            padding: 6px;
            text-align: center;
        }

        th {
            background-color: #087F83;
            color: white;
        }

        td {
            vertical-align: middle;
        }

        .footer {
            margin-top: 15px;
            text-align: right;
        }
    </style>
</head>
<body>

    <h2>LAPORAN DATA PEMESANAN ALTERA</h2>
    <p>Marketplace Pengalaman Wisata</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ID Pemesanan</th>
                <th>Nama Pelanggan</th>
                <th>Nama Kegiatan</th>
                <th>Tanggal Jadwal</th>
                <th>Jumlah Peserta</th>
                <th>Total Harga</th>
                <th>Status Pemesanan</th>
                <th>Status Pembayaran</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($pemesanan as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $item->id_pemesanan }}</td>

                    <td>
                        {{ $item->pelanggan->nama_pelanggan ?? '-' }}
                    </td>

                    <td>
                        {{ $item->jadwal->kegiatan->nama_kegiatan ?? '-' }}
                    </td>

                    <td>
                        {{ $item->jadwal->tanggal ?? '-' }}
                    </td>

                    <td>
                        {{ $item->jumlah_peserta }}
                    </td>

                    <td>
                        Rp{{ number_format($item->total_harga, 0, ',', '.') }}
                    </td>

                    <td>
                        {{ $item->status_pemesanan }}
                    </td>

                    <td>
                        {{ $item->pembayaran->status_bayar ?? '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9">
                        Tidak ada data pemesanan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Total data pemesanan: {{ $pemesanan->count() }}
    </div>

</body>
</html>
