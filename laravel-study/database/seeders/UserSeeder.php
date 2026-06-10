<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User; // 💡 Userモデルをインポート
use Illuminate\Support\Facades\Hash; // 💡 パスワード暗号化用

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'id' => 1,
                'name' => 'Cy',
                'name_kanji' => '山田太郎',
                'name_kana' => 'ヤマダタロウ',
                'email' => 'cy@com',
                'password' => Hash::make('password'),
                'company_id' => 1,
            ],
            [
                'id' => 2,
                'name' => 'hiroshi.nohara',
                'name_kanji' => '野原ひろし',
                'name_kana' => 'ノハラヒロシ',
                'email' => 'hiroshi@com',
                'password' => Hash::make('password'),
                'company_id' => 1,
            ],
        ];

        foreach ($users as $user) {
            User::create([
                'id' => $user['id'],
                'name' => $user['name'],
                'name_kanji' => $user['name_kanji'],
                'name_kana' => $user['name_kana'],
                'email' => $user['email'],
                'password' => $user['password'],
                'company_id' => $user['company_id'],
            ]);
        }
    }
}