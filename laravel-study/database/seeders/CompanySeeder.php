<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Company; // 💡 Companyモデルをインポートするのを忘れずに！

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 🏢 実験用の会社データを1件登録する
        Company::create([
            'id' => 1, // 💡 IDを 1 で固定して作ります！
            'company_name' => 'テスト株式会社',
        ]);
    }
}