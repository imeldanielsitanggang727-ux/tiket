<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Pembayaran Ditolak</title>
</head>
<body style="margin:0; padding:0; background:#f8fafc; font-family: 'Helvetica Neue', Arial, sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="background:#f8fafc; padding: 40px 20px;">
    <tr>
        <td align="center">
            <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff; border-radius:20px; overflow:hidden; box-shadow: 0 10px 40px rgba(0,0,0,0.08); max-width:600px; width:100%;">

                {{-- Header --}}
                <tr>
                    <td style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); padding: 40px 40px 30px; text-align:center;">
                        <div style="font-size:42px; margin-bottom:12px;">⚠️</div>
                        <h1 style="margin:0; color:#ffffff; font-size:24px; font-weight:800; letter-spacing:-0.5px;">Bukti Pembayaran Ditolak</h1>
                        <p style="margin:10px 0 0; color:rgba(255,255,255,0.85); font-size:14px;">Silakan upload ulang bukti transfer yang valid.</p>
                    </td>
                </tr>

                {{-- Greeting --}}
                <tr>
                    <td style="padding: 32px 40px 8px;">
                        <p style="margin:0; font-size:16px; color:#334155; font-weight:600;">Halo, <span style="color:#ef4444;">{{ $order->user->name }}</span>! 👋</p>
                        <p style="margin:12px 0 0; font-size:14px; color:#64748b; line-height:1.7;">
                            Kami mohon maaf, bukti pembayaran yang kamu upload untuk pesanan tiket di bawah ini
                            <strong style="color:#dc2626;">tidak dapat diverifikasi</strong> oleh panitia.
                            <br><br>
                            Silakan upload ulang bukti transfer yang jelas dan sesuai dengan jumlah tagihan.
                        </p>
                    </td>
                </tr>

                {{-- Info Card --}}
                <tr>
                    <td style="padding: 20px 40px;">
                        <table width="100%" cellpadding="0" cellspacing="0" style="background: #fef2f2; border-radius:14px; border:1.5px solid #fecaca;">
                            <tr>
                                <td style="padding: 24px 28px;">
                                    <p style="margin:0 0 4px; font-size:11px; font-weight:800; color:#ef4444; text-transform:uppercase; letter-spacing:1px;">Detail Pesanan</p>
                                    <h2 style="margin:0 0 16px; font-size:18px; font-weight:800; color:#0f172a;">{{ $order->event->nama_event }}</h2>

                                    <table width="100%" cellpadding="0" cellspacing="0">
                                        <tr>
                                            <td width="50%" style="padding-bottom:10px;">
                                                <p style="margin:0 0 2px; font-size:11px; font-weight:700; color:#94a3b8; text-transform:uppercase;">📅 Tanggal Event</p>
                                                <p style="margin:0; font-size:13px; font-weight:700; color:#334155;">{{ $order->event->tanggal_event->format('d F Y') }}</p>
                                            </td>
                                            <td width="50%" style="padding-bottom:10px;">
                                                <p style="margin:0 0 2px; font-size:11px; font-weight:700; color:#94a3b8; text-transform:uppercase;">🎫 Jumlah Tiket</p>
                                                <p style="margin:0; font-size:13px; font-weight:700; color:#334155;">{{ $order->jumlah_tiket }} Tiket ({{ $order->tipe_tiket ?? 'Reguler' }})</p>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="2">
                                                <p style="margin:0 0 2px; font-size:11px; font-weight:700; color:#94a3b8; text-transform:uppercase;">💰 Total Tagihan</p>
                                                <p style="margin:0; font-size:18px; font-weight:800; color:#dc2626;">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</p>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                {{-- Tips --}}
                <tr>
                    <td style="padding: 0 40px 20px;">
                        <div style="background:#fefce8; border:1px solid #fde68a; border-radius:12px; padding:16px 20px;">
                            <p style="margin:0 0 8px; font-size:13px; font-weight:800; color:#92400e;">💡 Tips agar bukti diterima:</p>
                            <ul style="margin:0; padding-left:18px; font-size:13px; color:#78350f; line-height:1.8;">
                                <li>Pastikan nama pengirim dan penerima terlihat jelas</li>
                                <li>Nominal transfer harus sesuai dengan total tagihan</li>
                                <li>Tanggal dan waktu transfer harus terlihat</li>
                                <li>Gunakan format foto JPG atau PNG yang jelas (maks. 2MB)</li>
                            </ul>
                        </div>
                    </td>
                </tr>

                {{-- CTA Button --}}
                <tr>
                    <td style="padding: 0 40px 32px; text-align:center;">
                        <a href="{{ url('/peserta/history') }}" style="display:inline-block; background:linear-gradient(135deg, #ef4444, #dc2626); color:#ffffff; text-decoration:none; font-weight:700; font-size:15px; padding:14px 36px; border-radius:999px; box-shadow:0 4px 15px rgba(239,68,68,0.3);">
                            📤 Upload Ulang Bukti Pembayaran
                        </a>
                    </td>
                </tr>

                {{-- Footer --}}
                <tr>
                    <td style="background:#f8fafc; border-top:1px solid #e2e8f0; padding:24px 40px; text-align:center;">
                        <p style="margin:0 0 4px; font-size:14px; font-weight:700; color:#334155;">🎟️ TixEvent</p>
                        <p style="margin:0; font-size:12px; color:#94a3b8;">Email ini dikirim otomatis, harap tidak membalas.</p>
                    </td>
                </tr>

            </table>
        </td>
    </tr>
</table>

</body>
</html>
