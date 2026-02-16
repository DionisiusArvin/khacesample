<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Reservation;
use Illuminate\Support\Facades\Log;

class PaymentService
{
    /**
     * Create a Midtrans Snap transaction
     */
    public function createSnapTransaction(Reservation $reservation, int $amount): Payment
    {
        $payment = Payment::create([
            'reservation_id' => $reservation->id,
            'amount' => $amount,
            'status' => 'pending',
        ]);

        // Midtrans Snap integration
        $serverKey = config('services.midtrans.server_key');

        if ($serverKey) {
            \Midtrans\Config::$serverKey = $serverKey;
            \Midtrans\Config::$isProduction = config('services.midtrans.is_production', false);
            \Midtrans\Config::$isSanitized = true;
            \Midtrans\Config::$is3ds = true;

            $params = [
                'transaction_details' => [
                    'order_id' => $reservation->booking_code,
                    'gross_amount' => $amount,
                ],
                'customer_details' => [
                    'first_name' => $reservation->guest_name,
                    'email' => $reservation->guest_email ?? 'guest@khace.id',
                    'phone' => $reservation->guest_phone,
                ],
            ];

            try {
                $snapToken = \Midtrans\Snap::getSnapToken($params);
                $payment->update(['snap_token' => $snapToken]);
            } catch (\Exception $e) {
                Log::error('Midtrans Snap error: ' . $e->getMessage());
            }
        } else {
            // No Midtrans key configured — generate a stub token for development
            $payment->update(['snap_token' => 'dev-stub-' . $reservation->booking_code]);
            Log::info('Midtrans not configured — using stub token for ' . $reservation->booking_code);
        }

        return $payment;
    }

    /**
     * Handle Midtrans webhook notification
     */
    public function handleNotification(array $payload): Payment
    {
        $orderId = $payload['order_id'] ?? null;
        $transactionStatus = $payload['transaction_status'] ?? null;
        $fraudStatus = $payload['fraud_status'] ?? null;

        $reservation = Reservation::where('booking_code', $orderId)->firstOrFail();
        $payment = $reservation->payment;

        if (!$payment) {
            throw new \Exception('Payment not found for booking: ' . $orderId);
        }

        $payment->gateway_ref = $payload['transaction_id'] ?? null;
        $payment->method = $payload['payment_type'] ?? null;

        if ($transactionStatus === 'capture' || $transactionStatus === 'settlement') {
            if ($fraudStatus === 'accept' || !$fraudStatus) {
                $payment->status = 'paid';
                $reservation->update(['status' => 'confirmed']);

                // Trigger notification to Express.js for WhatsApp
                try {
                    \Illuminate\Support\Facades\Redis::publish('payment:confirmed', json_encode([
                        'reservation_id' => $reservation->id,
                        'booking_code' => $reservation->booking_code,
                        'guest_name' => $reservation->guest_name,
                        'guest_phone' => $reservation->guest_phone,
                        'date' => $reservation->date->format('Y-m-d'),
                        'start_time' => $reservation->start_time,
                        'end_time' => $reservation->end_time,
                        'table_number' => $reservation->table->table_number,
                        'amount' => $payment->amount,
                    ]));
                } catch (\Throwable $e) {
                    Log::warning('Redis publish failed: ' . $e->getMessage());
                }
            }
        } elseif (in_array($transactionStatus, ['deny', 'cancel', 'expire'])) {
            $payment->status = 'failed';
            $reservation->update(['status' => 'cancelled']);
        } elseif ($transactionStatus === 'refund') {
            $payment->status = 'refunded';
        }

        $payment->save();

        return $payment;
    }
}
