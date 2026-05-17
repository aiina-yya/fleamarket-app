<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Item;
use App\Models\Category;
use App\Models\Favorite;

class FavoriteTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_favorite_item()
    {
        $user = User::factory()->create();

        $category = Category::factory()->create();

        $item = Item::factory()->create();

        $item->categories()->attach($category->id);

        $response = $this->actingAs($user)
        ->post('/items/' .$item->id .'/favorite');
        $response->assertStatus(302);

        $this->assertDatabaseHas('favorites', [
            'user_id' => $user->id,
            'item_id' => $item->id,
        ]);
    }

    public function test_favorited_item_icon_changes()
    {
        $user = User::factory()->create();

        $category = Category::factory()->create();

        $item = Item::factory()->create();
        $item->categories()->attach($category->id);

        Favorite::create([
            'user_id' => $user->id,
            'item_id' => $item->id,
        ]);

        $response = $this->actingAs($user)
        ->get('/item/' .$item->id);

        $response->assertStatus(200);

        $response->assertSee('ハートロゴ_ピンク.png');
    }

    public function test_user_can_un_favorite_item()
    {
        $user = User::factory()->create();

        $category = Category::factory()->create();

        $item = Item::factory()->create();

        $item->categories()->attach($category->id);

        Favorite::create([
            'user_id' => $user->id,
            'item_id' => $item->id,
        ]);

        $response = $this->actingAs($user)
        ->post('/items/' .$item->id. '/favorite');

        $response->assertStatus(302);

        $this->assertDatabaseMissing('favorites', [
            'user_id' => $user->id,
            'item_id' => $item->id,
        ]);
    }
}
