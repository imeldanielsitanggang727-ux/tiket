<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Pembayaran Baru</title>
</head>
<body style="margin:0; padding:0; background:#f0f4ff; font-family: 'Helvetica Neue', Arial, sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="background:#f0f4ff; padding: 40px 20px;">
    <tr>
        <td align="center">
            <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff; border-radius:20px; overflow:hidden; box-shadow: 0 10px 40px rgba(0,0,0,0.08); max-width:600px; width:100%;">

                {{-- Header --}}
                <tr>
                    <td style="background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%); padding: 40px 40px 30px; text-align:center;">
                        <div style="font-size:42px; margin-bottom:12px;">🔔</div>
                        <h1 style="margin:0; color:#ffffff; font-size:24px; font-weight:800; letter-spacing:-0.5px;">Ada Bukti Pembayaran Baru!</h1>
                        <p style="margin:10px 0 0; color:rgba(255,255,255,0.85); font-size:14px;">Segera verifikasi untuk memproses tiket peserta.</p>
                    </td>
                </tr>

                {{-- Body --}}
                <tr>
                    <td style="padding: 32px 40px 8px;">
                        <p style="margin:0; font-size:15px; color:#334155; font-weight:600;">Halo, <span style="color:#0284c7;">Panitia</span>! 👋</p>
                        <p style="margin:12px 0 0; font-size:14px; color:#64748b; line-height:1.7;">
                            Peserta <strong style="color:#0f172a;">{{ $order->user->name }}</strong> baru saja mengupload bukti pembayaran
                            untuk pesanan tiket berikut. Silakan verifikasi secepatnya.
                        </p>
                    </td>
                </tr>

                {{-- Order Card --}}
                <tr>
                    <td style="padding: 20px 40px;">
                        <table width="100%" cellpadding="0" cellspacing="0" style="background: linear-gradient(135deg, #f0f9ff, #e0f2fe); border-radius:14px; border:1.5px solid #bae6fd;">
                            <tr>
                                <td style="padding: 24px 28px;">
                                    <p style="margin:0 0 4px; font-size:11px; font-weight:800; color:#0284c7; text-transform:uppercase; letter-spacing:1px;">Detail Pesanan</p>
                                    <h2 style="margin:0 0 16px; font-size:18px; font-weight:800; color:#0f172a;">{{ $order->event->nama_event }}</h2>

                                    <table width="100%" cellpadding="0" cellspacing="0">
                                        <tr>
                                            <td width="50%" style="padding-bottom:10px;">
                                                <p style="margin:0 0 2px; font-size:11px; font-weight:700; color:#94a3b8; text-transform:uppercase;">👤 Peserta</p>
                                                <p style="margin:0; font-size:13px; font-weight:700; color:#334155;">{{ $order->user->name }}</p>
                                                <p style="margin:2px 0 0; font-size:12px; color:#64748b;">{{ $order->user->email }}</p>
                                            </td>
                                            <td width="50%" style="padding-bottom:10px;">
                                                <p style="margin:0 0 2px; font-size:11px; font-weight:700; color:#94a3b8; text-transform:uppercase;">📅 Tanggal Event</p>
                                                <p style="margin:0; font-size:13px; font-weight:700; color:#334155;">{{ $order->event->tanggal_event->format('d F Y') }}</p>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td width="50%">
                                                <p style="margin:0 0 2px; font-size:11px; font-weight:700; color:#94a3b8; text-transform:uppercase;">🎫 Tiket</p>
                                                <p style="margin:0; font-size:13px; font-weight:700; color:#334155;">{{ $order->jumlah_tiket }} × {{ $order->tipe_tiket ?? 'Reguler' }}</p>
                                            </td>
                                            <td width="50%">
                                                <p style="margin:0 0 2px; font-size:11px; font-weight:700; color:#94a3b8; text-transform:uppercase;">💰 Total</p>
                                                <p style="margin:0; font-size:16px; font-weight:800; color:#0284c7;">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</p>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                {{-- CTA --}}
                <tr>
                    <td style="padding: 0 40px 32px; text-align:center;">
                        <a href="{{ url('/panitia/tickets') }}" style="display:inline-block; background:linear-gradient(135deg, #0ea5e9, #0284c7); color:#ffffff; text-decoration:none; font-weight:700; font-size:15px; padding:14px 36px; border-radius:999px; box-shadow:0 4px 15px rgba(14,165,233,0.3);">
                            ✅ Verifikasi Sekarang
                        </a>
                    </td>
                </tr>

                {{-- Footer --}}
                <tr>
                    <td style="background:#f8fafc; border-top:1px solid #e2e8f0; padding:24px 40px; text-align:center;">
                        <p style="margin:0 0 4px; font-size:14px; font-weight:700; color:#334155;">🎟️ TixEvent — Admin Panel</p>
                        <p style="margin:0; font-size:12px; color:#94a3b8;">Email ini dikirim otomatis ke akun panitia terdaftar.</p>
                    </td>
                </tr>

            </table>
        </td>
    </tr>
</table>

</body>
</html>
