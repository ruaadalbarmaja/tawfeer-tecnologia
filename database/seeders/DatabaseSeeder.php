<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            CompanyInfoSeeder::class,
            // ServiceSeeder::class,
            // CategorySeeder::class,
            // ProjectSeeder::class,
            // ContactMessageSeeder::class,
            // StatisticSeeder::class,
            // TestimonialSeeder::class,
            // PartnerSeeder::class,
        ]);
    }
}
