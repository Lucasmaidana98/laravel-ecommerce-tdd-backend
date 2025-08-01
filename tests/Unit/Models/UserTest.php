<?php

namespace Tests\Unit\Models;

use App\Models\User;
use App\Models\Order;
use App\Models\Cart;
use App\Models\Review;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_has_fillable_attributes()
    {
        $user = new User();
        $expected = ['name', 'email', 'password'];
        
        $this->assertEquals($expected, $user->getFillable());
    }

    public function test_user_has_hidden_attributes()
    {
        $user = new User();
        $expected = ['password', 'remember_token'];
        
        $this->assertEquals($expected, $user->getHidden());
    }

    public function test_user_can_have_many_orders()
    {
        $user = User::factory()->create();
        
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $user->orders());
        $this->assertEquals(Order::class, $user->orders()->getRelated()::class);
    }

    public function test_user_can_have_many_cart_items()
    {
        $user = User::factory()->create();
        
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $user->cart());
        $this->assertEquals(Cart::class, $user->cart()->getRelated()::class);
    }

    public function test_user_can_have_many_reviews()
    {
        $user = User::factory()->create();
        
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $user->reviews());
        $this->assertEquals(Review::class, $user->reviews()->getRelated()::class);
    }

    public function test_user_password_is_hashed()
    {
        $user = User::factory()->create(['password' => 'password']);
        
        $this->assertTrue(\Hash::check('password', $user->password));
    }

    public function test_user_has_api_tokens_trait()
    {
        $user = User::factory()->create();
        
        $this->assertTrue(method_exists($user, 'createToken'));
        $this->assertTrue(method_exists($user, 'tokens'));
    }
}