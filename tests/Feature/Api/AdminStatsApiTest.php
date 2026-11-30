<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AdminStatsApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_dashboard_stats(): void
    {
        $admin = User::create([
            'name' => 'Admin Toko',
            'email' => 'admin@example.com',
            'password' => 'Admin12345!',
        ]);
        $admin->role = 'admin';
        $admin->save();

        Sanctum::actingAs($admin, ['admin']);

        $response = $this->getJson('/api/v1/admin/stats');

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'total_orders',
                    'pending_orders',
                    'confirmed_orders',
                    'completed_orders',
                    'total_products',
                    'low_stock_products',
                ],
            ]);
    }

    public function test_customer_cannot_view_admin_stats(): void
    {
        $customer = User::create([
            'name' => 'Customer Biasa',
            'email' => 'customer@example.com',
            'password' => 'password123',
        ]);
        $customer->role = 'customer';
        $customer->save();

        Sanctum::actingAs($customer, ['customer']);

        $response = $this->getJson('/api/v1/admin/stats');

        $response->assertForbidden();
    }
}