<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Item;
use App\Models\Category;
use App\Models\User;

class ItemFactory extends Factory
{
    protected $model = Item::class;

    public function definition()
    {
        return [
            'name' => $this->faker->word(),
            'price' => 1000,
            'description' => $this->faker->sentence(),
            'image' => 'test.jpg',
            'condition' => '良好',
            'is_sold' => 0,

            'user_id' => User::factory(),
        ];
    }
}
