<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Item;
use App\Models\User;
use App\Models\Category;
use App\Models\Comment;

class CommentTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_post_comment()
    {
        $user = User::factory()->create();

        $category = Category::factory()->create();

        $item = Item::factory()->create();

        $item->categories()->attach($category->id);

        $response = $this->actingAs($user)
        ->post('/item/' . $item->id . '/comments',[
            'content' => 'テストコメント',
        ]);

        $response->assertStatus(302);

        $this->assertDatabaseHas('comments' , [
            'user_id' => $user->id,
            'item_id' => $item->id,
            'content' => 'テストコメント',
        ]);
    }

    public function test_guest_user_cannot_post_comment()
    {
        $category = Category::factory()->create();

        $item = Item::factory()->create();

        $item->categories()->attach($category->id);

        $response = $this->post('/item/' . $item->id . '/comments', [
            'content' => 'テストコメント',
        ]);

        $response->assertRedirect('/login');

        $this->assertDatabaseMissing('comments', [
            'item_id' => $item->id,
            'content' => 'テストコメント',
        ]);
    }

    public function test_comment_is_required()
    {
        $user = User::factory()->create();

        $category = Category::factory()->create();

        $item = Item::factory()->create();

        $item->categories()->attach($category->id);

        $response = $this->actingAs($user)
        ->from('/item/' . $item->id)
        ->post('/item/' . $item->id . '/comments', [
            'content' => '',
        ]);

        $response->assertSessionHasErrors(['content']);
    }

    public function test_comment_cannot_exceed_255_characters()
    {
        $user = User::factory()->create();

        $category = Category::factory()->create();

        $item = Item::factory()->create();

        $item->categories()->attach($category->id);

        $longComment = str_repeat('あ', 256);

        $response = $this->actingAs($user)
        ->from('/item/' . $item->id)
        ->post('/item/' . $item->id . '/comments', [
            'content' => $longComment,
        ]);

        $response->assertSessionHasErrors(['content']);
    }
}
