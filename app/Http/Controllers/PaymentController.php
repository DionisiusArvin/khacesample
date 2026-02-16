<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(
        protected PaymentService $paymentService
    ) {}

    /**
     * Create a payment (Snap token) for a reservation
     */
    public function create(Request $request)
    {
        $validated = $request->validate([
            'reservation_id' => 'required|exists:reservations,id',
            'amount' => 'required|integer|min:1',
        ]);

        $reservation = Reservation::findOrFail($validated['reservation_id']);

        if ($reservation->payment && $reservation->payment->status === 'paid') {
            return response()->json(['message' => 'Reservasi sudah dibayar'], 400);
        }

        $payment = $this->paymentService->createSnapTransaction($reservation, $validated['amount']);

        return response()->json([
            'payment' => $payment,
            'snap_token' => $payment->snap_token,
        ]);
    }

    /**
     * Handle Midtrans webhook callback
     */
    public function webhook(Request $request)
    {
        $payload = $request->all();

        // Verify Midtrans signature
        $serverKey = config('services.midtrans.server_key');
        if ($serverKey) {
            $signatureKey = hash('sha512',
                ($payload['order_id'] ?? '') .
                ($payload['status_code'] ?? '') .
                ($payload['gross_amount'] ?? '') .
                $serverKey
            );

            if (($payload['signature_key'] ?? '') !== $signatureKey) {
                return response()->json(['message' => 'Invalid signature'], 403);
            }
        }

        try {
            $this->paymentService->handleNotification($payload);
            return response()->json(['message' => 'OK']);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
