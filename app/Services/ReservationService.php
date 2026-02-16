<?php

namespace App\Services;

use App\Models\Reservation;
use App\Models\Table;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;

class ReservationService
{
    /**
     * Check if a table is available for a given time slot
     */
    public function checkAvailability(int $tableId, string $date, string $startTime, string $endTime): bool
    {
        return !Reservation::active()
            ->where('table_id', $tableId)
            ->where('date', $date)
            ->where('start_time', '<', $endTime)
            ->where('end_time', '>', $startTime)
            ->exists();
    }

    /**
     * Create a reservation with pessimistic locking to prevent double booking
     */
    public function createReservation(array $data): Reservation
    {
        return DB::transaction(function () use ($data) {
            // Pessimistic lock: lock existing reservations for this table+date
            // to prevent concurrent inserts
            $conflicting = Reservation::active()
                ->where('table_id', $data['table_id'])
                ->where('date', $data['date'])
                ->where('start_time', '<', $data['end_time'])
                ->where('end_time', '>', $data['start_time'])
                ->lockForUpdate()
                ->exists();

            if ($conflicting) {
                throw new \Exception('Meja sudah dipesan pada waktu tersebut. Silakan pilih waktu lain.');
            }

            // Also lock the table row itself to prevent race conditions
            Table::where('id', $data['table_id'])->lockForUpdate()->firstOrFail();

            // Generate booking code: KH-YYMMDD-XXXX
            $dateStr = Carbon::parse($data['date'])->format('ymd');
            $todayCount = Reservation::whereDate('created_at', today())->count() + 1;
            $data['booking_code'] = sprintf('KH-%s-%04d', $dateStr, $todayCount);

            $reservation = Reservation::create($data);

            // Publish to Redis for real-time updates (Express.js will pick this up)
            try {
                Redis::publish('reservation:created', json_encode([
                    'reservation_id' => $reservation->id,
                    'table_id' => $reservation->table_id,
                    'date' => $reservation->date->format('Y-m-d'),
                    'start_time' => $reservation->start_time,
                    'end_time' => $reservation->end_time,
                    'status' => $reservation->status,
                ]));
            } catch (\Throwable $e) {
                // Redis not available — log but don't fail the reservation
                \Log::warning('Redis publish failed: ' . $e->getMessage());
            }

            return $reservation;
        });
    }

    /**
     * Cancel a reservation
     */
    public function cancelReservation(Reservation $reservation): Reservation
    {
        $reservation->update(['status' => 'cancelled']);

        // Notify real-time service
        try {
            Redis::publish('reservation:cancelled', json_encode([
                'reservation_id' => $reservation->id,
                'table_id' => $reservation->table_id,
                'date' => $reservation->date->format('Y-m-d'),
            ]));
        } catch (\Throwable $e) {
            \Log::warning('Redis publish failed: ' . $e->getMessage());
        }

        return $reservation;
    }
}
