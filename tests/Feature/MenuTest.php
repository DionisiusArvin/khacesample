<?php

namespace Tests\Feature;

use App\Models\MenuItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MenuTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_menu_items(): void
    {
        MenuItem::create([
            'name' => 'Test Latte',
            'price' => 45000,
            'category' => 'kopi',
            'description' => 'A test latte',
        ]);

        $response = $this->getJson('/api/menu');

        $response->assertOk();
        $response->assertJsonCount(1);
        $response->assertJsonFragment(['name' => 'Test Latte']);
    }

    public function test_admin_can_create_menu_item(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@khace.id',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin, 'sanctum')
            ->postJson('/api/menu', [
                'name' => 'New Coffee',
                'price' => 35000,
                'category' => 'kopi',
                'description' => 'A new coffee',
            ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('menu_items', ['name' => 'New Coffee']);
    }

    public function test_non_admin_cannot_create_menu_item(): void
    {
        $user = User::create([
            'name' => 'Customer',
            'email' => 'customer@khace.id',
            'password' => bcrypt('password'),
            'role' => 'customer',
        ]);

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/menu', [
                'name' => 'New Coffee',
                'price' => 35000,
                'category' => 'kopi',
            ]);

        $response->assertStatus(403);
    }
}
