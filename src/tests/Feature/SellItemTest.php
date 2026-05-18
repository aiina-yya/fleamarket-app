<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;
use App\Models\User;
use App\Models\Item;
use App\Models\Category;

class SellItemTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_sell_item_with_required_information()
{
    $user = User::factory()->create();

    $category = Category::factory()->create();

    $response = $this->actingAs($user)
        ->post('/sell', [
            'name' => 'テスト商品',
            'brand' => 'テストブランド',
            'description' => 'テスト説明',
            'price' => 3000,
            'condition' => '良好',
            'categories' => [(string)$category->id],
            'image' => UploadedFile::fake()->create('test.jpg'),
        ]);

    $response->assertStatus(302);

    $this->assertDatabaseHas('items', [
        'name' => 'テスト商品',
        'brand' => 'テストブランド',
        'description' => 'テスト説明',
        'price' => 3000,
        'condition' => '良好',
        'user_id' => $user->id,
    ]);

    $item = Item::where('name', 'テスト商品')->first();

    $this->assertDatabaseHas('category_item', [
        'item_id' => $item->id,
        'category_id' => $category->id,
    ]);
}
}
