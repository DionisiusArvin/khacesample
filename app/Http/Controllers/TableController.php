<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Table;
use Illuminate\Http\Request;

class TableController extends Controller
{
    /**
     * List all tables with real-time availability for a given date/time
     */
    public function index(Request $request)
    {
        $tables = Table::active()->get();

        $date = $request->query('date');
        $startTime = $request->query('start_time');
        $endTime = $request->query('end_time');

        if ($date && $startTime && $endTime) {
            // Get IDs of tables that have conflicting reservations
            $occupiedTableIds = Reservation::active()
                ->where('date', $date)
                ->where(function ($q) use ($startTime, $endTime) {
                    $q->where(function ($inner) use ($startTime, $endTime) {
                        $inner->where('start_time', '<', $endTime)
                              ->where('end_time', '>', $startTime);
                    });
                })
                ->pluck('table_id')
                ->toArray();

            $tables->each(function ($table) use ($occupiedTableIds) {
                $table->availability = in_array($table->id, $occupiedTableIds)
                    ? 'occupied'
                    : 'available';
            });
        } else {
            $tables->each(fn ($table) => $table->availability = 'available');
        }

        return response()->json($tables);
    }

    /**
     * Check specific table availability
     */
    public function availability(Request $request, Table $table)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ]);

        $hasConflict = Reservation::active()
            ->where('table_id', $table->id)
            ->where('date', $validated['date'])
            ->where('start_time', '<', $validated['end_time'])
            ->where('end_time', '>', $validated['start_time'])
            ->exists();

        return response()->json([
            'table_id' => $table->id,
            'available' => !$hasConflict,
        ]);
    }
}
