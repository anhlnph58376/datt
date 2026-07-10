<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            InitialSeeder::class,
            ProductSeeder::class,
        ]);

        // Gọi thêm các seeder khác nếu muốn
        $this->call(CustomerSeeder::class);
        $this->call(OrderSeeder::class);
    }
}
