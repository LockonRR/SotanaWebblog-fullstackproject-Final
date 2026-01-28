<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * รันทุก seeder ในไฟล์เดียว
     */
    public function run(): void
    {
        // รันทั้งหมดในลำดับนี้
        $this->call([
            AdminUserSeeder::class,
            CategorySeeder::class,
            PostsSeeder::class,
            CommentsSeeder::class,
            LikesSeeder::class,
            ReportsSeeder::class,
            UserSeeder::class,
        ]);
    }
}
