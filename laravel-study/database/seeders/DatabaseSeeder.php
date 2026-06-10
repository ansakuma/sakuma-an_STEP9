<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 💡 順番に呼び出します（会社が先、ユーザーが後！）
        $this->call([
            CompanySeeder::class,
            UserSeeder::class,
            ProductSeeder::class,
        ]);
    }
}
