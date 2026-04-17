<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::create([
            'name' => 'aaaa',
            'email' => 'aaaa@aaa.com',
            'password' => bcrypt('password'),
            'post_code' => '123-4567',
            'address' => '大阪府大阪市',
            'building' => '駅前ビル101',
            'profile_image' => 'images/profile/A.png'
        ]);

        User::create([
            'name' => 'bbbb',
            'email' => 'bbbb@bbb.com',
            'password' => bcrypt('password'),
            'post_code' => '234-5678',
            'address' => '愛知県名古屋市',
            'building' => '栄ビル101',
            'profile_image' => 'images/profile/B.png',
        ]);
    }
}
