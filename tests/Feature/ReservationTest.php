<?php

namespace Tests\Feature;

use App\Models\Reservation;
use App\Models\Table;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReservationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed a table for testing
        Table::create([
            'table_number' => 'T1',
            'capacity' => 4,
            'x_pos' => 100,
            'y_pos' => 150,
            'zone' => 'Indoor',
        ]);
    }

    public function test_can_create_reservation(): void
    {
        $table = Table::first();

        $response = $this->postJson('/api/reservations', [
            'table_id' => $table->id,
            'guest_name' => 'John Doe',
            'guest_phone' => '081234567890',
            'guest_email' => 'john@example.com',
            'date' => now()->addDay()->format('Y-m-d'),
            'start_time' => '14:00',
            'end_time' => '16:00',
            'guest_count' => 2,
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'reservation' => ['id', 'booking_code', 'table_id', 'guest_name'],
            ]);

        $this->assertDatabaseCount('reservations', 1);
    }

    public function test_double_booking_is_prevented(): void
    {
        $table = Table::first();
        $date = now()->addDay()->format('Y-m-d');

        // First booking
        $first = $this->postJson('/api/reservations', [
            'table_id' => $table->id,
            'guest_name' => 'John Doe',
            'guest_phone' => '081234567890',
            'date' => $date,
            'start_time' => '14:00',
            'end_time' => '16:00',
            'guest_count' => 2,
        ]);

        $first->assertStatus(201);

        // Second booking (same table, overlapping time) → should fail
        $second = $this->postJson('/api/reservations', [
            'table_id' => $table->id,
            'guest_name' => 'Jane Doe',
            'guest_phone' => '081298765432',
            'date' => $date,
            'start_time' => '15:00',
            'end_time' => '17:00',
            'guest_count' => 2,
        ]);

        $second->assertStatus(409);
        $this->assertDatabaseCount('reservations', 1);
    }

    public function test_can_cancel_reservation(): void
    {
        $user = User::create([
            'name' => 'Test',
            'email' => 'test@khace.id',
            'password' => bcrypt('password'),
            'role' => 'admin', // Admin can cancel any
        ]);

        $table = Table::first();

        // Create reservation
        $this->actingAs($user, 'sanctum')
            ->postJson('/api/reservations', [
                'table_id' => $table->id,
                'guest_name' => 'John',
                'guest_phone' => '081234567890',
                'date' => now()->addDay()->format('Y-m-d'),
                'start_time' => '14:00',
                'end_time' => '16:00',
                'guest_count' => 2,
            ])
            ->assertStatus(201);

        $reservation = Reservation::first();

        // Cancel it
        $response = $this->actingAs($user, 'sanctum')
            ->postJson("/api/reservations/{$reservation->id}/cancel");

        $response->assertOk();
        $this->assertEquals('cancelled', $reservation->fresh()->status);
    }
}
