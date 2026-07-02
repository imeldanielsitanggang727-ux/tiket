<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>E-Ticket Resmi - Order #{{ $order->id }}</title>
    <style>
        @page { margin: 0; }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            background-color: #f8fafc;
            color: #334155;
            padding: 40px;
        }
        .ticket-wrapper {
            background-color: #ffffff;
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
        }
        .ticket-header {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            padding: 30px 40px;
            color: #ffffff;
            text-align: center;
        }
        .ticket-header h1 { margin: 0 0 5px 0; font-size: 28px; font-weight: bold; letter-spacing: 1px; text-transform: uppercase; }
        .ticket-header p { margin: 0; font-size: 14px; opacity: 0.9; }
        
        .ticket-body { 
            padding: 40px; 
            background-image: radial-gradient(#e2e8f0 1px, transparent 1px);
            background-size: 20px 20px;
            position: relative;
        }
        .ticket-title-row { border-bottom: 2px dashed #cbd5e1; padding-bottom: 20px; margin-bottom: 20px; text-align: center; }
        .ticket-title-row h2 { margin: 0; font-size: 26px; color: #1e293b; font-weight: 900; letter-spacing: -0.5px; text-transform: uppercase; }
        
        .info-grid { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .info-grid td { padding: 12px 10px; font-size: 14px; border-bottom: 1px solid #f1f5f9; vertical-align: top; }
        .info-label { width: 35%; color: #64748b; font-weight: bold; text-transform: uppercase; font-size: 11px; letter-spacing: 1px; }
        .info-value { width: 65%; color: #0f172a; font-weight: bold; font-size: 15px; }
        
        .status-badge {
            display: inline-block;
            background-color: #10b981;
            color: #ffffff;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
            letter-spacing: 1px;
        }
        
        .ticket-footer {
            background-color: #f8fafc;
            border-top: 2px dashed #cbd5e1;
            padding: 20px 40px;
            text-align: center;
        }
        .barcode-placeholder {
            margin: 0 auto 15px;
            font-family: monospace;
            font-size: 16px;
            letter-spacing: 2px;
            color: #4f46e5;
            padding: 10px;
            display: inline-block;
        }
        .qr-code {
            margin-bottom: 10px;
        }
        .ticket-list {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            margin-bottom: 20px;
        }
        .single-ticket {
            text-align: center;
            border: 1px dashed #cbd5e1;
            padding: 10px;
            border-radius: 10px;
            background: #ffffff;
            page-break-inside: avoid;
        }
        .disclaimer { font-size: 11px; color: #94a3b8; line-height: 1.5; margin: 0; }
    </style>
</head>
<body>

    <div class="ticket-wrapper">
        <div class="ticket-header">
            <h1>E-TICKETING</h1>
            <p>Official Event Entry Pass</p>
        </div>
        
        <div class="ticket-body">
            <div class="ticket-title-row">
                <h2>{{ $order->event->nama_event }}</h2>
                <div style="color: #64748b; margin-top: 8px; font-size: 14px;">
                    <strong>{{ $order->event->tanggal_event->format('d F Y') }}</strong> &bull; {{ $order->event->lokasi }}
                </div>
            </div>

            <table class="info-grid">
                <tr>
                    <td class="info-label">Nama Peserta</td>
                    <td class="info-value">{{ strtoupper($order->user->name) }}</td>
                </tr>
                <tr>
                    <td class="info-label">Jumlah Tiket</td>
                    <td class="info-value">{{ $order->jumlah_tiket }} Ticket(s)</td>
                </tr>
                <tr>
                    <td class="info-label">Tipe Tiket</td>
                    <td class="info-value">
                        @if($order->tipe_tiket === 'VIP')
                            <span style="color: #b45309; font-weight: bold; background: #fef3c7; padding: 4px 10px; border-radius: 6px; border: 1px solid #f59e0b;">VIP</span>
                        @else
                            <span style="color: #4338ca; font-weight: bold; background: #eef2ff; padding: 4px 10px; border-radius: 6px; border: 1px solid #818cf8;">REGULER</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="info-label">Fasilitas / Add-ons</td>
                    <td class="info-value" style="color: #4f46e5;">
                        @if(!empty($order->opsi_tambahan))
                            @foreach($order->opsi_tambahan as $addon)
                                &bull; {{ $addon['nama'] }}<br>
                            @endforeach
                        @else
                            <span style="color:#94a3b8;">- Tidak ada tambahan -</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="info-label">Total Pembayaran</td>
                    <td class="info-value">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td class="info-label">Status Verifikasi</td>
                    <td class="info-value">
                        <span class="status-badge">LUNAS / VERIFIED</span>
                    </td>
                </tr>
            </table>
        </div>
        
        <div class="ticket-footer">
            <div class="ticket-list">
                @foreach($order->tickets as $ticket)
                <div class="single-ticket">
                    <div class="qr-code">
                        <img src="{{ (new \chillerlan\QRCode\QRCode)->render($ticket->kode_tiket) }}" alt="QR Code" width="100">
                    </div>
                    <strong>{{ $ticket->kode_tiket }}</strong>
                </div>
                @endforeach
            </div>
            <p class="disclaimer">
                Harap tunjukkan E-Ticket ini (digital atau cetak) beserta identitas asli Anda di pintu masuk acara.<br>
                Tiket ini diterbitkan oleh Sistem E-Ticketing secara sah dan tidak dapat dipindahtangankan.
            </p>
        </div>
    </div>

</body>
</html>
