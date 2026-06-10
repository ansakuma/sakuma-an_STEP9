<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{

    public function run(): void
    {
        // 🛒 画像の商品一覧データをループで回して登録
        $products = [
            [
                'id' => 1,
                'user_id' => 1,
                'company_id' => 1,
                'product_name' => '鉛筆',
                'description' => '描きやすい鉛筆です',
                'price' => 200,
                'stock' => 100,
                'img_path' => 'images/pencil.png',
            ],
            [
                'id' => 2,
                'user_id' => 1,
                'company_id' => 1,
                'product_name' => 'イヤホン',
                'description' => 'ワイヤレスです',
                'price' => 1000,
                'stock' => 50,
                'img_path' => 'images/earphone.png',
            ],
            [
                'id' => 3,
                'user_id' => 1,
                'company_id' => 1,
                'product_name' => 'タブレット',
                'description' => '軽量です',
                'price' => 25000,
                'stock' => 20,
                'img_path' => 'images/tablet.png',
            ],
            [
                'id' => 4,
                'user_id' => 1,
                'company_id' => 1,
                'product_name' => 'デスク',
                'description' => '昇降できます',
                'price' => 30000,
                'stock' => 10,
                'img_path' => 'images/desk.png',
            ],
            [
                'id' => 5,
                'user_id' => 2,
                'company_id' => 1,
                'product_name' => '靴下',
                'description' => '五本指の靴下です。',
                'price' => 200,
                'stock' => 10,
                'img_path' => 'images/socks.png'
            ]
        ];

        // 💡 修正後：$products（複数形）から $product（単数形）を取り出す
        foreach ($products as $product) {
            Product::create([
                'id' => $product['id'],
                'user_id' => $product['user_id'],
                'company_id' => $product['company_id'],
                'product_name' => $product['product_name'],
                'price' => $product['price'],
                'stock' => $product['stock'],
                'description' => $product['description'],
                'img_path' => $product['img_path'],
            ]);
        }
    }
}