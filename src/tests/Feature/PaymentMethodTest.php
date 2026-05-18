<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Item;
use App\Models\Category;
use App\Models\Purchase;

class PaymentMethodTest extends TestCase
{
    use RefreshDatabase;

    public function test_selected_payment_method_is_displayed()
    {
        $user = User::factory()->create();

        $category = Category::factory()->create();

        $item = Item::factory()->create();

        $item->categories()->attach($category->id);

        $response = $this->actingAs($user)
        ->get('/purchase/' . $item->id . '?payment_method=1');

        $response->assertStatus(200);

        $response->assertSee('カード払い');
    }
}
