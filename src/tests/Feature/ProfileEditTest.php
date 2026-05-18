<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;

class ProfileEditTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_edit_form_displays_current_user_information()
    {
        $user = User::factory()->create([
            'name' => 'テストユーザー',
            'profile_image' => 'test.jpg',
            'post_code' => '123-4567',
            'address' => '大阪府大阪市',
        ]);

        $response = $this->actingAs($user)
        ->get('/mypage/profile');

        $response->assertStatus(200);

        $response->assertSee('テストユーザー');

        $response->assertSee('storage/test.jpg');

        $response->assertSee('123-4567');

        $response->assertSee('大阪府大阪市');
    }
}
