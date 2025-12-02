<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            PromocodeSeeder::class,
        ]);
        // 1. Пользователи с разными ролями
        $users = [
            [
                'name' => 'Администратор',
                'email' => 'admin@test.ru',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ],
            [
                'name' => 'Продавец',
                'email' => 'seller@test.ru',
                'password' => Hash::make('seller123'),
                'role' => 'seller',
            ],
            [
                'name' => 'Покупатель',
                'email' => 'user@test.ru',
                'password' => Hash::make('user123'),
                'role' => 'user',
            ],
        ];

        foreach ($users as $userData) {
            User::create($userData);
        }

        // 2. Категории
        $categories = [
            ['name' => 'Смартфоны'],
            ['name' => 'Ноутбуки'],
            ['name' => 'Наушники'],
            ['name' => 'Аксессуары'],
        ];
        
        foreach ($categories as $cat) {
            Category::create($cat);
        }
        
        // 3. Товары
        $products = [
            [
                'name' => 'iPhone 15 Pro',
                'description' => 'Флагманский смартфон Apple с камерой 48 МП',
                'price' => 99990,
                'quantity' => 10,
                'category_id' => 1,
                'image' => 'https://avatars.mds.yandex.net/get-mpic/1926093/2a00000195fbc9b5ba439962d634b8ead6b2/orig',
            ],
            [
                'name' => 'Samsung Galaxy S24',
                'description' => 'Смартфон Samsung с искусственным интеллектом',
                'price' => 79990,
                'quantity' => 15,
                'category_id' => 1,
                'image' => 'https://avatars.mds.yandex.net/get-mpic/11918242/2a000001933034524b9ca7583ae13539a3e8/orig',
            ],
            [
                'name' => 'MacBook Air M2',
                'description' => 'Легкий и мощный ноутбук от Apple',
                'price' => 129990,
                'quantity' => 5,
                'category_id' => 2,
                'image' => 'https://p.turbosquid.com/ts-thumb/nL/VG9av1/sn/macbookairm2spacegray0001/png/1659026997/1920x1080/fit_q87/3521d30aa6695fd26b399be115ccadb0dfd65fcf/macbookairm2spacegray0001.jpg'
            ],
            [
                'name' => 'AirPods Pro 2',
                'description' => 'Наушники с активным шумоподавлением',
                'price' => 24990,
                'quantity' => 20,
                'category_id' => 3,
                'image' => 'https://static.baza.farpost.ru/v/1748402129169_bulletin'
            ],
            [
                'name' => 'Чехол для iPhone 15',
                'description' => 'Силиконовый чехол с защитой',
                'price' => 2990,
                'quantity' => 50,
                'category_id' => 4,
                'image' => 'https://cdn1.ozone.ru/s3/multimedia-1-t/6990687245.jpg'
            ],
            
        ];
        
        foreach ($products as $product) {
            Product::create($product);
        }

        

    }
}