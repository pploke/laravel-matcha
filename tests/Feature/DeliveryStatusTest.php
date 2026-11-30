<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeliveryStatusTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'ADMIN']);
    }

    public function test_admin_can_advance_delivery_status(): void
    {
        $order = Order::factory()->create([
            'delivery_type' => 'antar',
            'delivery_status' => Order::DELIVERY_STATUS_WAITING,
        ]);

        $this->actingAs($this->admin())
            ->patch(route('admin.orders.delivery', $order), [
                'delivery_status' => Order::DELIVERY_STATUS_ON_THE_WAY,
            ])
            ->assertRedirect();

        $order->refresh();
        $this->assertSame(Order::DELIVERY_STATUS_ON_THE_WAY, $order->delivery_status);
        $this->assertNotNull($order->delivery_status_updated_at);

        $this->actingAs($this->admin())
            ->patch(route('admin.orders.delivery', $order), [
                'delivery_status' => Order::DELIVERY_STATUS_DELIVERED,
            ])
            ->assertRedirect();

        $this->assertSame(Order::DELIVERY_STATUS_DELIVERED, $order->fresh()->delivery_status);
    }

    public function test_admin_cannot_set_invalid_delivery_status(): void
    {
        $order = Order::factory()->create([
            'delivery_type' => 'antar',
            'delivery_status' => Order::DELIVERY_STATUS_WAITING,
        ]);

        $this->actingAs($this->admin())
            ->from(route('admin.orders.show', $order))
            ->patch(route('admin.orders.delivery', $order), [
                'delivery_status' => 'tidak_valid',
            ])
            ->assertRedirect(route('admin.orders.show', $order))
            ->assertSessionHasErrors(['delivery_status']);

        $this->assertSame(Order::DELIVERY_STATUS_WAITING, $order->fresh()->delivery_status);
    }

    public function test_delivery_status_is_rejected_for_pickup_order(): void
    {
        $order = Order::factory()->create([
            'delivery_type' => 'ambil',
            'delivery_status' => null,
        ]);

        $this->actingAs($this->admin())
            ->patch(route('admin.orders.delivery', $order), [
                'delivery_status' => Order::DELIVERY_STATUS_ON_THE_WAY,
            ])
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertNull($order->fresh()->delivery_status);
    }

    public function test_customer_cannot_change_delivery_status(): void
    {
        $order = Order::factory()->create([
            'delivery_type' => 'antar',
            'delivery_status' => Order::DELIVERY_STATUS_WAITING,
        ]);
        $customer = User::factory()->create(['role' => 'CUSTOMER']);

        $this->actingAs($customer)
            ->patch(route('admin.orders.delivery', $order), [
                'delivery_status' => Order::DELIVERY_STATUS_DELIVERED,
            ])
            ->assertForbidden();

        $this->assertSame(Order::DELIVERY_STATUS_WAITING, $order->fresh()->delivery_status);
    }
}
