<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Item;
use App\Models\Category;
use App\Models\Purchase;


class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_exhibited_items_are_displayed_on_profile()
    {
        $user = User::factory()->create([
            'name' => 'テストユーザー',
            'profile_image' => 'test.jpg',
        ]);

        $category = Category::factory()->create();

        $item = Item::factory()->create([
            'name' => '出品商品',
            'user_id' => $user->id,
        ]);

        $item->categories()->attach($category->id);

        $response = $this->actingAs($user)
        ->get('/mypage');

        $response->assertStatus(200);

        $response->assertSee('テストユーザー');

        $response->assertSee('test.jpg');

        $response->assertSee('出品商品');
    }

    public function test_purchased_items_are_displayed_on_profile()
    {
        $user = User::factory()->create([
            'name' => 'テストユーザー',
        ]);

        $seller = User::factory()->create();

        $category = Category::factory()->create();

        $item = Item::factory()->create([
            'name' => '購入商品',
            'user_id' => $seller->id,
        ]);

        $item->categories()->attach($category->id);

        Purchase::create([
            'user_id' => $user->id,
            'item_id' => $item->id,
            'price' => $item->price,
            'payment_method' => 1,
            'post_code' => '123-4567',
            'address' => '大阪府大阪市',
            'building' => 'テストビル',
        ]);

        $response = $this->actingAs($user)
        ->get('/mypage?tab=buy');

        $response->assertStatus(200);

        $response->assertSee('購入商品');
    }
}
