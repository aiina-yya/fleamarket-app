<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Item;

class ItemsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Item::create([
            'user_id' => 1,
            'name' => '腕時計',
            'price'=> 15000,
            'brand' => 'Rolax',
            'description' => 'スタイリッシュなデザインのメンズ腕時計',
            'image' => 'images/item/Rolax-clock.jpg',
            'condition' => '良好',
        ]);

        Item::create([
            'user_id' => 1,
            'name' => 'HDD',
            'price'=> 5000,
            'brand' => '西芝',
            'description' => '高速で信頼性の高いハードディスク',
            'image' => 'images/item/HDD.jpg',
            'condition' => '目立った傷や汚れなし',
        ]);

        Item::create([
            'user_id' => 1,
            'name' => '玉ねぎ３束',
            'price' => 300,
            'brand' => 'なし',
            'description' => '新鮮な玉ねぎ３束のセット',
            'image' => 'images/item/onion.jpg',
            'condition' => 'やや傷や汚れあり',
        ]);

        Item::create([
            'user_id' => 1,
            'name' => '革靴',
            'price' => 4000,
            'description' => 'クラシックなデザインの革靴',
            'image' => 'images/item/Leather-Shoes.jpg',
            'condition' => '状態が悪い',
        ]);

        Item::create([
            'user_id' => 1,
            'name' => 'ノートPC',
            'price' => 45000,
            'description' => '高性能なノートパソコン',
            'image' => 'images/item/PC.jpg',
            'condition' => '良好',
        ]);

        Item::create([
            'user_id' => 1,
            'name' => 'マイク',
            'price' => 8000,
            'brand' => 'なし',
            'description' => '高音質なレコーディング用マイク',
            'image' => 'images/item/Music-Mic.jpg',
            'condition' => '目立った傷や汚れなし',
        ]);

        Item::create([
            'user_id' => 1,
            'name' => 'ショルダーバッグ',
            'price' => 3500,
            'description' => 'おしゃれなショルダーバッグ',
            'image' => 'images/item/bag.jpg',
            'condition' => 'やや傷や汚れあり',
        ]);

        Item::create([
            'user_id' => 1,
            'name' => 'タンブラー',
            'price' => 500,
            'brand' => 'なし',
            'description' => '使いやすいタンブラー',
            'image' => 'images/item/Tumbler.jpg',
            'condition' => '状態が悪い',
        ]);

        Item::create([
            'user_id' => 1,
            'name' => 'コーヒーミル',
            'price'=> 4000,
            'brand' => 'Starbacks',
            'description' => '手動のコーヒーミル',
            'image' => 'images/item/Coffee-Grinder.jpg',
            'condition' =>'良好',
        ]);

        Item::create([
            'user_id' => 1,
            'name' => 'メイクセット',
            'price' => 2500,
            'description' => '便利なメイクアップセット',
            'image' => 'images/item/makeset.jpg',
            'condition' => '目立った傷や汚れなし',
        ]);

    }
}
