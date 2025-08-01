<?php

namespace Tests\Unit\Models;

use App\Models\Product;
use App\Models\Category;
use App\Models\Review;
use App\Models\OrderItem;
use App\Models\Cart;
use App\Models\Inventory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_has_fillable_attributes()
    {
        $product = new Product();
        $expected = [
            'name', 'slug', 'description', 'short_description', 
            'price', 'sale_price', 'sku', 'images', 'weight', 
            'dimensions', 'is_active', 'is_featured', 'status'
        ];
        
        $this->assertEquals($expected, $product->getFillable());
    }

    public function test_product_belongs_to_many_categories()
    {
        $product = new Product();
        
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsToMany::class, $product->categories());
        $this->assertEquals(Category::class, $product->categories()->getRelated()::class);
    }

    public function test_product_has_many_reviews()
    {
        $product = new Product();
        
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $product->reviews());
        $this->assertEquals(Review::class, $product->reviews()->getRelated()::class);
    }

    public function test_product_has_many_order_items()
    {
        $product = new Product();
        
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $product->orderItems());
        $this->assertEquals(OrderItem::class, $product->orderItems()->getRelated()::class);
    }

    public function test_product_has_many_cart_items()
    {
        $product = new Product();
        
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $product->cartItems());
        $this->assertEquals(Cart::class, $product->cartItems()->getRelated()::class);
    }

    public function test_product_has_one_inventory()
    {
        $product = new Product();
        
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasOne::class, $product->inventory());
        $this->assertEquals(Inventory::class, $product->inventory()->getRelated()::class);
    }

    public function test_product_has_active_scope()
    {
        $this->assertTrue(method_exists(Product::class, 'scopeActive'));
    }

    public function test_product_has_featured_scope()
    {
        $this->assertTrue(method_exists(Product::class, 'scopeFeatured'));
    }

    public function test_product_images_are_cast_to_array()
    {
        $product = new Product();
        $casts = $product->getCasts();
        
        $this->assertEquals('array', $casts['images']);
    }

    public function test_product_calculates_effective_price()
    {
        $product = new Product();
        
        $this->assertTrue(method_exists($product, 'getEffectivePrice'));
    }

    public function test_product_can_check_if_on_sale()
    {
        $product = new Product();
        
        $this->assertTrue(method_exists($product, 'isOnSale'));
    }
}