<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Notification;
use Midtrans\Transaction;
use App\Services\MidtransService;

class MidtransController extends Controller
{
    public function __construct()
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = config('services.midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    public function notification(Request $request)
    {
        try {
            $notif = new Notification();

            $transaction = $notif->transaction_status;
            $type = $notif->payment_type;
            $order_id = $notif->order_id;
            $fraud = $notif->fraud_status ?? 'accept';
            $transaction_id = $notif->transaction_id;

            \Log::info('Midtrans Notification Received', [
                'order_id' => $order_id,
                'transaction_status' => $transaction,
                'payment_type' => $type,
                'fraud_status' => $fraud,
                'transaction_id' => $transaction_id,
            ]);

            $order_id = str_replace('ORDER-', '', $order_id);
            $order = Order::find($order_id);

            if (!$order) {
                \Log::error('Order not found for order_id: ' . $order_id);
                return response()->json([
                    'status' => 'error',
                    'message' => 'Order not found'
                ], 404);
            }

            if ($transaction == 'capture' && $fraud == 'accept') {
                $order->payment_status = 'paid';
                $order->status = 'processing';
            } elseif ($transaction == 'settlement') {
                $order->payment_status = 'paid';
                $order->status = 'processing';
            } elseif ($transaction == 'pending') {
                $order->payment_status = 'pending';
                $order->status = 'pending';
            } elseif (in_array($transaction, ['deny', 'cancel', 'expire'])) {
                $order->payment_status = 'failed';
                $order->status = 'cancelled';
            }

            $order->transaction_id = $transaction_id;
            $order->payment_method = $type;
            $order->save();

            return response()->json([
                'status' => 'success',
                'message' => 'Notification handled successfully'
            ], 200);
        } catch (\Exception $e) {
            \Log::error('Midtrans Notification Error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function finish(Request $request)
    {
        \Log::info('Midtrans Finish Called', $request->all());

        $order_id = $request->order_id ? str_replace('ORDER-', '', $request->order_id) : null;
        $order = $order_id ? Order::find($order_id) : null;

        if (!$order) {
            $order = Order::where('user_id', auth()->id())->orderBy('created_at', 'desc')->first();
            if (!$order) {
                \Log::error('Order not found for finish', [
                    'order_id' => $request->order_id,
                    'raw_request' => $request->all(),
                ]);
                return redirect()->route('home')->with('error', 'Pesanan tidak ditemukan.');
            }
            $order_id = $order->id;
        }

        try {
            $status = Transaction::status('ORDER-' . $order_id);
            \Log::info('Midtrans Status Check in Finish', [
                'order_id' => 'ORDER-' . $order_id,
                'transaction_status' => $status->transaction_status,
                'fraud_status' => $status->fraud_status ?? 'none',
            ]);

            if ($status->transaction_status == 'capture' && ($status->fraud_status ?? 'accept') == 'accept') {
                $order->payment_status = 'paid';
                $order->status = 'processing';
            } elseif ($status->transaction_status == 'settlement') {
                $order->payment_status = 'paid';
                $order->status = 'processing';
            } elseif ($status->transaction_status == 'pending') {
                $order->payment_status = 'pending';
                $order->status = 'pending';
            } elseif (in_array($status->transaction_status, ['deny', 'cancel', 'expire'])) {
                $order->payment_status = 'failed';
                $order->status = 'cancelled';
            }

            $order->transaction_id = $status->transaction_id;
            $order->payment_method = $status->payment_type;
            $order->save();
        } catch (\Exception $e) {
            \Log::error('Midtrans Status Check Error in Finish: ' . $e->getMessage());
        }

        return redirect()->route('order.success', $order->id)->with('success', 'Pembayaran selesai.');
    }

    public function unfinish(Request $request)
    {
        \Log::info('Midtrans Unfinish Called', $request->all());
        return redirect()->route('home')->with('error', 'Pembayaran belum selesai. Silakan coba lagi.');
    }

    public function error(Request $request)
    {
        \Log::info('Midtrans Error Called', $request->all());
        return redirect()->route('home')->with('error', 'Terjadi kesalahan saat pembayaran. Silakan coba lagi.');
    }

    public function syncStatus($orderId)
    {
        try {
            \Log::info('Attempting to sync status for order_id: ORDER-' . $orderId);

            $order = Order::findOrFail($orderId);
            \Log::info('Order found in database', ['order_id' => $orderId]);

            $status = Transaction::status('ORDER-' . $orderId);

            \Log::info('Midtrans Status Check', [
                'order_id' => 'ORDER-' . $orderId,
                'transaction_status' => $status->transaction_status,
                'fraud_status' => $status->fraud_status ?? 'none',
                'payment_type' => $status->payment_type,
                'transaction_id' => $status->transaction_id,
            ]);

            if ($status->transaction_status == 'capture' && ($status->fraud_status ?? 'accept') == 'accept') {
                $order->payment_status = 'paid';
                $order->status = 'processing';
            } elseif ($status->transaction_status == 'settlement') {
                $order->payment_status = 'paid';
                $order->status = 'processing';
            } elseif ($status->transaction_status == 'pending') {
                $order->payment_status = 'pending';
                $order->status = 'pending';
            } elseif (in_array($status->transaction_status, ['deny', 'cancel', 'expire'])) {
                $order->payment_status = 'failed';
                $order->status = 'cancelled';
            }

            $order->transaction_id = $status->transaction_id;
            $order->payment_method = $status->payment_type;
            $order->save();

            return redirect()->route('my.orders')->with('success', 'Status pesanan #' . $orderId . ' telah disinkronkan.');
        } catch (\Midtrans\Exceptions\ApiException $e) {
            \Log::error('Midtrans API Error for ORDER-' . $orderId . ': ' . $e->getMessage(), [
                'order_id' => $orderId,
                'response' => $e->getResponse() ? json_encode($e->getResponse()) : 'No response',
            ]);
            return redirect()->route('my.orders')->with('error', 'Gagal menyinkronkan status pesanan #' . $orderId . ': Transaksi tidak ditemukan di Midtrans.');
        } catch (\Exception $e) {
            \Log::error('Midtrans Sync Status Error for ORDER-' . $orderId . ': ' . $e->getMessage(), [
                'order_id' => $orderId,
                'exception' => $e->getTraceAsString(),
            ]);
            return redirect()->route('my.orders')->with('error', 'Gagal menyinkronkan status pesanan #' . $orderId . ': ' . $e->getMessage());
        }
    }

    public function recreateSnapToken($orderId)
    {
        try {
            $order = Order::findOrFail($orderId);
            $midtransService = new MidtransService();
            $snapToken = $midtransService->createTransaction($order);

            if (!$snapToken) {
                \Log::error('Failed to recreate snap token for ORDER-' . $orderId);
                return redirect()->route('my.orders')->with('error', 'Gagal membuat ulang token pembayaran untuk pesanan #' . $orderId);
            }

            \Log::info('Snap Token Recreated', [
                'order_id' => 'ORDER-' . $orderId,
                'snap_token' => $snapToken,
            ]);

            return redirect()->route('payment', ['order_id' => $orderId, 'snap_token' => $snapToken])
                ->with('success', 'Token pembayaran untuk pesanan #' . $orderId . ' telah dibuat ulang.');
        } catch (\Exception $e) {
            \Log::error('Recreate Snap Token Error for ORDER-' . $orderId . ': ' . $e->getMessage());
            return redirect()->route('my.orders')->with('error', 'Gagal membuat ulang token pembayaran: ' . $e->getMessage());
        }
    }
}
