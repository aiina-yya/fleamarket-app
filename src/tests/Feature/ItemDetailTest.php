<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Item;
use App\Models\User;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Favorite;


class ItemDetailTest extends TestCase
{
    use RefreshDatabase;

    public function test_item_detail_displays_all_information()
    {
        $user = User::factory()->create();

        $category = Category::factory()->create([
            'name' => 'ファッション'
        ]);

        $item = Item::factory()->create([
            'name' => 'テスト商品',
            'brand' => 'テストブランド',
            'price' => 3000,
            'description' => 'テスト説明',
            'condition' => '良好',
            'image' => 'test.jpg',
        ]);

        $item->categories()->attach($category->id);

        Favorite::create([
            'user_id' => $user->id,
            'item_id' => $item->id,
        ]);

        Comment::create([
            'user_id' => $user->id,
            'item_id' => $item->id,
            'content' => 'テストコメント',
        ]);

        $response = $this->get('/item/' .$item->id);

        $response->assertStatus(200);

        $response->assertSee('テスト商品');

        $response->assertSee('テストブランド');

        $response->assertSee('¥3,000');

        $response->assertSee('テスト説明');

        $response->assertSee('良好');

        $response->assertSee('ファッション');

        $response->assertSee('テストコメント');

        $response->assertSee($user->name);

        $response->assertSee('1');
    }

    public function test_multiple_categories_are_displayed()
    {
        $category1 = Category::factory()->create([
            'name' => 'ファッション',
        ]);

        $category2 = Category::factory()->create([
            'name' => 'メンズ',
        ]);

        $item = Item::factory()->create([
            'name' => 'テスト商品',
        ]);

        $item->categories()->attach([
            $category1->id,
            $category2->id,
        ]);

        $response = $this->get('/item/' .$item->id);

        $response->assertStatus(200);

        $response->assertSee('ファッション');

        $response->assertSee('メンズ');
    }
}
