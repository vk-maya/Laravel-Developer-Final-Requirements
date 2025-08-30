<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;

class OrderPlacementTest extends TestCase
{
    // use RefreshDatabase;

    /** @test */
    public function customer_can_place_an_order()
    {
        // Create a customer
        $customer = \App\Models\Customer::factory()->create();

        // Create a product
        $product = \App\Models\Product::factory()->create([
            'stock' => 10,
            'price' => 100,
        ]);

        // Act as logged in customer
        $response = $this->actingAs($customer, 'customer')
            ->post(route('customer.orders.store'), [
                'products' => [
                    [
                        'id'       => $product->id,
                        'quantity' => 2,
                    ],
                ],
            ]);

        $response->assertRedirect(); // Redirect to confirmation page

        // Assert order exists in database
        $this->assertDatabaseHas('orders', [
            'customer_id' => $customer->id,
        ]);

        // Assert product stock reduced
        $this->assertEquals(8, $product->fresh()->stock);
    }
}
