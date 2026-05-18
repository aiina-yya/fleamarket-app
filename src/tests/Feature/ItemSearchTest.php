<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Item;
use App\Models\User;
use App\Models\Category;
use App\Models\Favorite;

class ItemSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_items_can_be_searched_by_partial_match()
    {
        $category = Category::factory()->create();

        $item1 = Item::factory()->create([
            'name' => '黒いバッグ',
        ]);
        $item1->categories()->attach($category->id);

        $item2 = Item::factory()->create([
            'name' => 'サンダル'
        ]);
        $item2->categories()->attach($category->id);

        $response = $this->get('/?keyword=バッグ');

        $response->assertStatus(200);

        $response->assertSee('黒いバッグ');

        $response->assertDontSee('サンダル');
    }

    public function test_search_keyword_is_applied_in_mylist()
    {
        $user = User::factory()->create();

        $category = Category::factory()->create();

        $item1 = Item::factory()->create([
            'name' => '黒いバッグ',
        ]);
        $item1->categories()->attach($category->id);

        $item2 = Item::factory()->create([
            'name' => 'サンダル',
        ]);
        $item2->categories()->attach($category->id);

        Favorite::create([
            'user_id' => $user->id,
            'item_id' => $item1->id,
        ]);

        Favorite::create([
            'user_id' => $user->id,
            'item_id' => $item2->id,
        ]);

        $response = $this->actingAs($user)
        ->get('/?tab=mylist&keyword=バッグ');

        $response->assertStatus(200);

        $response->assertSee('黒いバッグ');

        $response->assertDontSee('サンダル');
    }
}
