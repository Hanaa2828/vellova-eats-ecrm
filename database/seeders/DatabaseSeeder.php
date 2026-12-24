<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@vellovaeats.test'],
            [
                'name' => 'Admin Vellova Eats',
                'phone' => '081234567890',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'points' => 0,
                'member_level' => 'Reguler',
            ]
        );

        User::firstOrCreate(
            ['email' => 'owner@vellovaeats.test'],
            [
                'name' => 'Owner Vellova Eats',
                'phone' => '081234567891',
                'password' => Hash::make('password'),
                'role' => 'owner',
                'points' => 0,
                'member_level' => 'Reguler',
            ]
        );

        $menus = [
            [
                'name' => 'Es Pisang Ijo Original',
                'description' => 'Pisang raja manis dibalut adonan pandan lembut dengan bubur sumsum, sirup merah segar, dan susu kental manis.',
                'price' => 18000,
                'image' => 'images/original.jpg',
                'topping_options' => 'Original, Es Krim (+Rp5.000), Durian (+Rp5.000)',
                'is_new_menu' => false,
                'is_available' => true,
            ],
            [
                'name' => 'Es Pisang Ijo Topping Durian',
                'description' => 'Es pisang ijo khas Vellova Eats ditambah topping daging durian segar yang creamy.',
                'price' => 23000,
                'image' => 'images/durian.jpg',
                'topping_options' => 'Durian',
                'is_new_menu' => false,
                'is_available' => true,
            ],
            [
                'name' => 'Es Pisang Ijo Topping Es Krim',
                'description' => 'Es pisang ijo dingin dipadukan scoop es krim lembut untuk sensasi lebih segar di siang/sore hari.',
                'price' => 23000,
                'image' => 'images/eskrim.jpg',
                'topping_options' => 'Es Krim',
                'is_new_menu' => false,
                'is_available' => true,
            ],
            [
                'name' => 'Es Pisang Ijo Spesial Mix',
                'description' => 'Varian pengembangan menu baru dengan perpaduan porsi segar dan topping pilihan.',
                'price' => 25000,
                'image' => 'images/mix.jpg',
                'topping_options' => 'Mix Durian & Es Krim',
                'is_new_menu' => true,
                'is_available' => true,
            ],
        ];

        foreach ($menus as $menu) {
            Product::firstOrCreate(['name' => $menu['name']], $menu);
        }
    }
}
