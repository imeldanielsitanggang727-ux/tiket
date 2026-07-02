<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TicketOrder;
use Midtrans\Config;
use Midtrans\Notification;

class MidtransWebhookController extends Controller
{
    public function handler(Request $request)
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = config('services.midtrans.is_production');
        
        try {
            $notification = new Notification();
        } catch (\Exception $e) {
            return response()->json(['message' => 'Invalid signature'], 400);
        }

        $transactionStatus = $notification->transaction_status;
        $orderIdParts = explode('-', $notification->order_id);
        $orderId = $orderIdParts[1] ?? null;

        if (!$orderId) {
            return response()->json(['message' => 'Invalid order ID'], 400);
        }

        $order = TicketOrder::find($orderId);

        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        if ($transactionStatus == 'capture' || $transactionStatus == 'settlement') {
            $order->update(['status_pembayaran' => 'Lunas']);
        } else if ($transactionStatus == 'cancel' || $transactionStatus == 'deny' || $transactionStatus == 'expire') {
            \Illuminate\Support\Facades\DB::transaction(function () use ($order) {
                if ($order->status_pembayaran !== 'Dibatalkan') {
                    $event = \App\Models\Event::lockForUpdate()->find($order->event_id);
                    if ($event) {
                        if ($order->tipe_tiket === 'VIP') {
                            $event->increment('kuota_tiket_vip', $order->jumlah_tiket);
                        } else {
                            $event->increment('kuota_tiket', $order->jumlah_tiket);
                        }
                    }
                    $order->update(['status_pembayaran' => 'Dibatalkan']);
                    \App\Models\Ticket::where('ticket_order_id', $order->id)->delete();
                }
            });
        } else if ($transactionStatus == 'pending') {
            $order->update(['status_pembayaran' => 'Belum Bayar']);
        }

        return response()->json(['message' => 'Success']);
    }
}
