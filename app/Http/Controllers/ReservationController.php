<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Services\ReservationService;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function __construct(
        protected ReservationService $reservationService
    ) {}

    /**
     * Create a new reservation
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'table_id' => 'required|exists:tables,id',
            'guest_name' => 'required|string|max:255',
            'guest_phone' => 'required|string|max:20',
            'guest_email' => 'nullable|email|max:255',
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'guest_count' => 'required|integer|min:1|max:20',
            'pre_order' => 'nullable|array',
            'pre_order.*.menu_item_id' => 'required_with:pre_order|exists:menu_items,id',
            'pre_order.*.quantity' => 'required_with:pre_order|integer|min:1',
        ]);

        // Attach user_id if authenticated
        $validated['user_id'] = $request->user()?->id;

        try {
            $reservation = $this->reservationService->createReservation($validated);

            // Attach pre-order items if any
            if (!empty($validated['pre_order'])) {
                foreach ($validated['pre_order'] as $item) {
                    $menuItem = \App\Models\MenuItem::findOrFail($item['menu_item_id']);
                    $reservation->menuItems()->attach($item['menu_item_id'], [
                        'quantity' => $item['quantity'],
                        'price_at_order' => $menuItem->price,
                    ]);
                }
            }

            $reservation->load(['table', 'menuItems', 'payment']);

            return response()->json([
                'message' => 'Reservasi berhasil dibuat!',
                'reservation' => $reservation,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 409);
        }
    }

    /**
     * Show reservation by booking code
     */
    public function show(string $bookingCode)
    {
        $reservation = Reservation::with(['table', 'menuItems', 'payment'])
            ->where('booking_code', $bookingCode)
            ->firstOrFail();

        return response()->json($reservation);
    }

    /**
     * Cancel a reservation
     */
    public function cancel(Request $request, Reservation $reservation)
    {
        // Only the owner or an admin can cancel
        if ($request->user() && $request->user()->id !== $reservation->user_id && !$request->user()->isAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if ($reservation->status === 'cancelled') {
            return response()->json(['message' => 'Reservasi sudah dibatalkan'], 400);
        }

        $reservation = $this->reservationService->cancelReservation($reservation);

        return response()->json([
            'message' => 'Reservasi berhasil dibatalkan',
            'reservation' => $reservation,
        ]);
    }

    /**
     * List reservations for authenticated user
     */
    public function myReservations(Request $request)
    {
        $reservations = $request->user()
            ->reservations()
            ->with(['table', 'payment'])
            ->orderByDesc('date')
            ->get();

        return response()->json($reservations);
    }
}
