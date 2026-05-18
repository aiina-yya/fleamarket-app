<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Item;
use App\Models\User;
use App\Models\Category;
use App\Models\Favorite;

class MyListTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_favorite_items_are_displayed()
    {
        $user = User::factory()->create();

        $category = Category::factory()->create();

        $likedItem = Item::factory()->create([
            'name' => 'いいねした商品',
        ]);
        $likedItem->categories()->attach($category->id);

        $notLikedItem = Item::factory()->create([
            'name' => 'いいねしてない商品',
        ]);
        $notLikedItem->categories()->attach($category->id);

        Favorite::create([
            'user_id' => $user->id,
            'item_id' => $likedItem->id
        ]);

        $response = $this->actingAs($user)
        ->get('/?tab=mylist');

        $response->assertStatus(200);

        $response->assertSee('いいねした商品');

        $response->assertDontSee('いいねしてない商品');
    }

    public function test_sold_label_is_displayed_for_purchased_items()
    {
        $user = User::factory()->create();

        $category = Category::factory()->create();

        $item = Item::factory()->create([
            'name' => '購入済み商品',
            'is_sold' => 1,
        ]);
        $item->categories()->attach($category->id);

        Favorite::create([
            'user_id' => $user->id,
            'item_id' => $item->id,
        ]);

        $response = $this->actingAs($user)
        ->get('/?tab=mylist');

        $response->assertStatus(200);

        $response->assertSee('購入済み商品');

        $response->assertSee('SOLD');
    }

    public function test_guest_user_cannot_see_mylist_items()
    {
        $category = Category::factory()->create();

        $item = Item::factory()->create([
            'name' => 'テスト商品',
        ]);
        $item->categories()->attach($category->id);

        $response = $this->get('/?tab=mylist');

        $response->assertStatus(200);

        $response->assertDontSee('テスト商品');
    }
}
