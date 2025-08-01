<?php

namespace Tests\Unit\Models;

use App\Models\Order;
use App\Models\User;
use App\Models\OrderItem;
use App\Models\Payment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_order_belongs_to_user()
    {
        $order = new Order();
        
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class, $order->user());
        $this->assertEquals(User::class, $order->user()->getRelated()::class);
    }

    public function test_order_has_many_order_items()
    {
        $order = new Order();
        
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $order->orderItems());
        $this->assertEquals(OrderItem::class, $order->orderItems()->getRelated()::class);
    }

    public function test_order_has_one_payment()
    {
        $order = new Order();
        
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasOne::class, $order->payment());
        $this->assertEquals(Payment::class, $order->payment()->getRelated()::class);
    }

    public function test_order_can_check_if_pending()
    {
        $order = new Order(['status' => 'pending']);
        
        $this->assertTrue($order->isPending());
        $this->assertFalse($order->isProcessing());
    }

    public function test_order_can_check_if_processing()
    {
        $order = new Order(['status' => 'processing']);
        
        $this->assertTrue($order->isProcessing());
        $this->assertFalse($order->isPending());
    }

    public function test_order_can_check_if_shipped()
    {
        $order = new Order(['status' => 'shipped']);
        
        $this->assertTrue($order->isShipped());
        $this->assertFalse($order->isPending());
    }

    public function test_order_can_check_if_delivered()
    {
        $order = new Order(['status' => 'delivered']);
        
        $this->assertTrue($order->isDelivered());
        $this->assertFalse($order->isPending());
    }

    public function test_order_can_check_if_cancelled()
    {
        $order = new Order(['status' => 'cancelled']);
        
        $this->assertTrue($order->isCancelled());
        $this->assertFalse($order->isPending());
    }

    public function test_order_casts_amounts_to_decimal()
    {
        $order = new Order();
        $casts = $order->getCasts();
        
        $this->assertEquals('decimal:2', $casts['subtotal']);
        $this->assertEquals('decimal:2', $casts['total']);
        $this->assertEquals('decimal:2', $casts['tax_amount']);
        $this->assertEquals('decimal:2', $casts['shipping_amount']);
        $this->assertEquals('decimal:2', $casts['discount_amount']);
    }

    public function test_order_casts_addresses_to_array()
    {
        $order = new Order();
        $casts = $order->getCasts();
        
        $this->assertEquals('array', $casts['billing_address']);
        $this->assertEquals('array', $casts['shipping_address']);
    }

    public function test_order_casts_dates_properly()
    {
        $order = new Order();
        $casts = $order->getCasts();
        
        $this->assertEquals('datetime', $casts['shipped_at']);
        $this->assertEquals('datetime', $casts['delivered_at']);
    }

    public function test_order_scope_by_status()
    {
        User::factory()->create();
        Order::factory()->create(['status' => 'pending']);
        Order::factory()->create(['status' => 'processing']);
        Order::factory()->create(['status' => 'shipped']);
        
        $pendingOrders = Order::byStatus('pending')->get();
        $processingOrders = Order::byStatus('processing')->get();
        
        $this->assertEquals(1, $pendingOrders->count());
        $this->assertEquals(1, $processingOrders->count());
        $this->assertEquals('pending', $pendingOrders->first()->status);
        $this->assertEquals('processing', $processingOrders->first()->status);
    }

    public function test_order_total_items_attribute()
    {
        $user = User::factory()->create();
        $order = Order::factory()->create(['user_id' => $user->id]);
        
        OrderItem::factory()->create(['order_id' => $order->id, 'quantity' => 2]);
        OrderItem::factory()->create(['order_id' => $order->id, 'quantity' => 3]);
        
        $this->assertEquals(5, $order->fresh()->total_items);
    }
}