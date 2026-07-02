<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan Tiket</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .status-lunas {
            color: green;
            font-weight: bold;
        }
        .status-belum {
            color: orange;
        }
        .status-tolak {
            color: red;
        }
    </style>
</head>
<body>

    <h2>Laporan Penjualan Tiket</h2>
    <p>Tanggal Cetak: {{ \Carbon\Carbon::now()->format('d M Y H:i:s') }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Tiket</th>
                <th>Nama Peserta</th>
                <th>Event</th>
                <th>Tipe</th>
                <th class="text-center">Jml</th>
                <th class="text-right">Total Harga</th>
                <th>Status Pembayaran</th>
                <th>Tgl Beli</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $index => $order)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $order->kode_tiket }}</td>
                    <td>{{ $order->user->name }}</td>
                    <td>{{ $order->event->nama_event }}</td>
                    <td>{{ $order->tipe_tiket }}</td>
                    <td class="text-center">{{ $order->jumlah_tiket }}</td>
                    <td class="text-right">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                    <td>
                        @if($order->status_pembayaran == 'Lunas')
                            <span class="status-lunas">Lunas</span>
                        @elseif($order->status_pembayaran == 'Ditolak')
                            <span class="status-tolak">Ditolak</span>
                        @else
                            <span class="status-belum">{{ $order->status_pembayaran }}</span>
                        @endif
                    </td>
                    <td>{{ $order->created_at->format('d M Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
