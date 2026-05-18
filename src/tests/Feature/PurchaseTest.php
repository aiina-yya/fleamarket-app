<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Item;
use App\Models\Category;
use App\Models\Purchase;

class PurchaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_purchase_item()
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
            'post_code' => '123-4567',
            'address' => '大阪府',
            'building' => 'テストビル',
        ]);

        $response = $this->actingAs($buyer)
        ->post('/purchase/' . $item->id, [
            'payment_method' => 1,
        ]);

        $response->assertStatus(302);

        $this->assertDatabaseHas('purchases' , [
            'user_id' => $buyer->id,
            'item_id' => $item->id,
        ]);
    }

    public function test_purchased_item_displays_sold()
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
            'post_code' => '123-4567',
            'address' => '大阪府',
            'building' => 'テストビル',
        ]);

        $item->update([
            'is_sold' => true,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);

        $response->assertSee('SOLD');
    }

    public function test_purchased_items_are_displayed_in_profile()
    {
        $seller = User::factory()->create();

        $buyer = User::factory()->create();

        $category = Category::factory()->create();

        $item = Item::factory()->create([
            'name' => '購入商品',
            'user_id' => $seller->id,
        ]);

        $item->categories()->attach($category->id);

        Purchase::create([
            'user_id' => $buyer->id,
            'item_id' => $item->id,
            'price' => $item->price,
            'payment_method' => 1,
            'post_code' => '123-4567',
            'address' => '大阪府',
            'building' => 'テストビル',
        ]);

        $response = $this->actingAs($buyer)
        ->get('/mypage?tab=buy');

        $response->assertStatus(200);

        $response->assertSee('購入商品');
    }
}
