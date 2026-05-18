<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Item;
use App\Models\Category;
use App\Models\Purchase;


class AddressTest extends TestCase
{
    use RefreshDatabase;

    public function test_changed_address_is_displayed_on_purchase_page()
    {
        $user = User::factory()->create();

        $category = Category::factory()->create();

        $item = Item::factory()->create();

        $item->categories()->attach($category->id);

        $response = $this->actingAs($user)
        ->withSession([
            'purchase_post_code' => '111-1111',
            'purchase_address' => '東京都渋谷区',
            'purchase_building' => 'テストマンション',
        ])
        ->get('/purchase/' . $item->id);

        $response->assertStatus(200);

        $response->assertSee('111-1111');

        $response->assertSee('東京都渋谷区');

        $response->assertSee('テストマンション');
    }

    public function test_purchase_is_saved_with_shipping_address()
    {
        $seller = User::factory()->create();

        $buyer = User::factory()->create();

        $category = Category::factory()->create();

        $item = Item::factory()->create([
        'user_id' => $seller->id,
        ]);

        $item->categories()->attach($category->id);

        Purchase::create([
            'user_id' => $buyer->id,
            'item_id' => $item->id,
            'price' => $item->price,
            'payment_method' => 1,
            'post_code' => '111-1111',
            'address' => '東京都渋谷区',
            'building' => 'テストマンション',
        ]);

        $this->assertDatabaseHas('purchases', [
            'item_id' => $item->id,
            'post_code' => '111-1111',
            'address' => '東京都渋谷区',
            'building' => 'テストマンション',
        ]);
    }
}
