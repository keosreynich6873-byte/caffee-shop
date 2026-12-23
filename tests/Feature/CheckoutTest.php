<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_calculates_prices_and_saves_the_promo_code(): void
    {
        $product = Product::create([
            'name' => 'Test Coffee',
            'category' => 'coffee',
            'price' => 2.00,
            'is_popular' => false,
        ]);

        $response = $this->postJson(route('shop.checkout'), [
            'customer_name' => 'Test Customer',
            'customer_phone' => '012345678',
            'delivery_address' => 'Test address',
            'order_type' => 'delivery',
            'payment_method' => 'cash',
            'promo_code' => 'coffee10',
            'cart' => [
                [
                    'id' => $product->id,
                    'size' => 'L',
                    'sugar' => '100%',
                    'ice' => 'ធម្មតា',
                    'toppings' => ['គុជខ្មៅ'],
                    'qty' => 2,
                    'unitPrice' => 0,
                ],
            ],
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('total_usd', '5.40');

        $this->assertDatabaseHas('orders', [
            'promo_code' => 'COFFEE10',
            'subtotal' => 6,
            'discount' => 0.6,
            'total' => 5.4,
        ]);
    }

    public function test_product_used_in_an_order_cannot_be_deleted(): void
    {
        $product = Product::create([
            'name' => 'Test Coffee',
            'category' => 'coffee',
            'price' => 2.00,
            'is_popular' => false,
        ]);
        $order = Order::create([
            'order_number' => 'INV-TEST-001',
            'customer_name' => 'Test Customer',
            'customer_phone' => '012345678',
            'order_type' => 'pickup',
            'payment_method' => 'cash',
            'subtotal' => 2,
            'discount' => 0,
            'total' => 2,
            'status' => 'pending',
        ]);
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'size' => 'M',
            'sugar_level' => '100%',
            'ice_level' => 'ធម្មតា',
            'quantity' => 1,
            'unit_price' => 2,
        ]);

        $response = $this->withSession(['is_admin' => true])
            ->delete(route('shop.products.destroy', $product));

        $response->assertRedirect(route('shop.products'));
        $response->assertSessionHasErrors('product');
        $this->assertDatabaseHas('products', ['id' => $product->id]);
    }
}
