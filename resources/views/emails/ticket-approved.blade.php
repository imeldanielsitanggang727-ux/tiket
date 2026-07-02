<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket Dikonfirmasi</title>
</head>
<body style="margin:0; padding:0; background:#f0f4ff; font-family: 'Helvetica Neue', Arial, sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="background:#f0f4ff; padding: 40px 20px;">
    <tr>
        <td align="center">
            <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff; border-radius:20px; overflow:hidden; box-shadow: 0 10px 40px rgba(0,0,0,0.08); max-width:600px; width:100%;">

                {{-- Header --}}
                <tr>
                    <td style="background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); padding: 40px 40px 30px; text-align:center;">
                        <div style="font-size:36px; margin-bottom:12px;">🎟️</div>
                        <h1 style="margin:0; color:#ffffff; font-size:26px; font-weight:800; letter-spacing:-0.5px;">Tiket Anda Dikonfirmasi!</h1>
                        <p style="margin:10px 0 0; color:rgba(255,255,255,0.8); font-size:15px;">Selamat, pembayaran Anda telah berhasil diverifikasi.</p>
                    </td>
                </tr>

                {{-- Greeting --}}
                <tr>
                    <td style="padding: 32px 40px 8px;">
                        <p style="margin:0; font-size:16px; color:#334155; font-weight:600;">Halo, <span style="color:#4f46e5;">{{ $order->user->name }}</span>! 👋</p>
                        <p style="margin:10px 0 0; font-size:14px; color:#64748b; line-height:1.6;">Kabar baik! Pembayaran tiket Anda untuk event di bawah ini telah <strong style="color:#16a34a;">dikonfirmasi</strong> oleh panitia. Silakan tunjukkan E-Ticket atau QR Code Anda saat memasuki venue.</p>
                    </td>
                </tr>

                {{-- Event Card --}}
                <tr>
                    <td style="padding: 20px 40px;">
                        <table width="100%" cellpadding="0" cellspacing="0" style="background: linear-gradient(135deg, #f8fafc, #eef2ff); border-radius:14px; border:1.5px solid #c7d2fe;">
                            <tr>
                                <td style="padding: 24px 28px;">
                                    <p style="margin:0 0 4px; font-size:11px; font-weight:800; color:#64748b; text-transform:uppercase; letter-spacing:1px;">Nama Event</p>
                                    <h2 style="margin:0 0 16px; font-size:20px; font-weight:800; color:#0f172a;">{{ $order->event->nama_event }}</h2>

                                    <table width="100%" cellpadding="0" cellspacing="0">
                                        <tr>
                                            <td width="50%" style="padding-bottom:12px;">
                                                <p style="margin:0 0 2px; font-size:11px; font-weight:700; color:#94a3b8; text-transform:uppercase;">📅 Tanggal</p>
                                                <p style="margin:0; font-size:14px; font-weight:700; color:#334155;">{{ $order->event->tanggal_event->format('d F Y') }}</p>
                                            </td>
                                            <td width="50%" style="padding-bottom:12px;">
                                                <p style="margin:0 0 2px; font-size:11px; font-weight:700; color:#94a3b8; text-transform:uppercase;">📍 Lokasi</p>
                                                <p style="margin:0; font-size:14px; font-weight:700; color:#334155;">{{ $order->event->lokasi }}</p>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td width="50%">
                                                <p style="margin:0 0 2px; font-size:11px; font-weight:700; color:#94a3b8; text-transform:uppercase;">🎫 Jumlah Tiket</p>
                                                <p style="margin:0; font-size:14px; font-weight:700; color:#334155;">{{ $order->jumlah_tiket }} Tiket</p>
                                            </td>
                                            <td width="50%">
                                                <p style="margin:0 0 2px; font-size:11px; font-weight:700; color:#94a3b8; text-transform:uppercase;">🏷️ Tipe Tiket</p>
                                                @if($order->tipe_tiket === 'VIP')
                                                <p style="margin:0; font-size:14px; font-weight:700; color:#d97706; background:#fef3c7; display:inline-block; padding:2px 10px; border-radius:6px;">VIP</p>
                                                @else
                                                <p style="margin:0; font-size:14px; font-weight:700; color:#4f46e5; background:#eef2ff; display:inline-block; padding:2px 10px; border-radius:6px;">Reguler</p>
                                                @endif
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                {{-- Kode Tiket --}}
                <tr>
                    <td style="padding: 0 40px 20px;">
                        <table width="100%" cellpadding="0" cellspacing="0" style="background:#f8fafc; border-radius:12px; border:1px solid #e2e8f0;">
                            <tr>
                                <td style="padding:16px 20px;">
                                    <p style="margin:0 0 4px; font-size:11px; font-weight:700; color:#94a3b8; text-transform:uppercase;">Kode Tiket Anda</p>
                                    <p style="margin:0; font-size:22px; font-weight:800; color:#4f46e5; font-family:monospace; letter-spacing:2px;">{{ $order->kode_tiket }}</p>
                                </td>
                                <td style="padding:16px 20px; text-align:right;">
                                    <p style="margin:0 0 4px; font-size:11px; font-weight:700; color:#94a3b8; text-transform:uppercase;">Total Dibayar</p>
                                    <p style="margin:0; font-size:18px; font-weight:800; color:#16a34a;">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</p>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                {{-- CTA Button --}}
                <tr>
                    <td style="padding: 0 40px 32px; text-align:center;">
                        <a href="{{ url('/peserta/history') }}" style="display:inline-block; background:linear-gradient(135deg, #4f46e5, #6366f1); color:#ffffff; text-decoration:none; font-weight:700; font-size:15px; padding:14px 32px; border-radius:999px; box-shadow:0 4px 15px rgba(79,70,229,0.3);">
                            ⬇️ Lihat & Download E-Ticket
                        </a>
                    </td>
                </tr>

                {{-- Note --}}
                <tr>
                    <td style="padding: 0 40px 32px;">
                        <div style="background:#fefce8; border:1px solid #fde68a; border-radius:10px; padding:14px 18px;">
                            <p style="margin:0; font-size:13px; color:#92400e; line-height:1.6;">
                                💡 <strong>Catatan:</strong> Harap tunjukkan E-Ticket ini beserta identitas asli Anda di pintu masuk acara. Tiket ini hanya berlaku satu kali pakai.
                            </p>
                        </div>
                    </td>
                </tr>

                {{-- Footer --}}
                <tr>
                    <td style="background:#f8fafc; border-top:1px solid #e2e8f0; padding:24px 40px; text-align:center;">
                        <p style="margin:0 0 4px; font-size:14px; font-weight:700; color:#334155;">🎟️ E-Ticketing Event</p>
                        <p style="margin:0; font-size:12px; color:#94a3b8;">Email ini dikirim otomatis, harap tidak membalas.</p>
                    </td>
                </tr>

            </table>
        </td>
    </tr>
</table>

</body>
</html>
