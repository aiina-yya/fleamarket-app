<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Item;
use App\Models\User;
use App\Models\Category;

class ItemIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_items_are_displayed()
    {
        $user = User::factory()->create();

        $category = Category::factory()->create();

        $item1 = Item::factory()->create([
            'name' => '商品1',
        ]);
        $item1->categories()->attach($category->id);

        $item2 = Item::factory()->create([
            'name' => '商品2',
        ]);
        $item2->categories()->attach($category->id);

        $response = $this->get('/');

        $response ->assertStatus(200);

        $response->assertSee('商品1');
        $response->assertSee('商品2');
    }

    public function test_sold_label_is_displayed_for_purchased_items()
    {
        $user = User::factory()->create();

        $category = Category::factory()->create();

        $item = Item::factory()->create([
            'name' => '商品1',
            'is_sold' => 1,
        ]);
        $item->categories()->attach($category->id);

        $response =$this->get('/');

        $response->assertStatus(200);

        $response->assertSee('SOLD');
    }

    public function test_user_cannot_see_own_items_in_index()
    {
        $user = User::factory()->create();

        $category = Category::factory()->create();

        $myItem = Item::factory()->create([
            'name' => '自分の商品',
            'user_id' => $user->id,
        ]);
        $myItem->categories()->attach($category->id);

        $otherItem = Item::factory()->create([
            'name' => '他人の商品',
        ]);

        $otherItem->categories()->attach($category->id);

        $response = $this->actingAs($user)->get('/');

        $response->assertStatus(200);

        $response->assertDontSee('自分の商品');

        $response->assertSee('他人の商品');
    }
}
